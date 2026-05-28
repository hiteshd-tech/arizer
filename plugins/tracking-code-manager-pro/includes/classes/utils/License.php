<?php

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

define('TCMP_LICENSE_SERVER', 'https://intellywp.com/');
define('TCMP_EDD_NAME', 'Tracking Code Manager PRO');
//if(!class_exists('TCMP_EDD_SL_Plugin_Updater')) {
//    include(dirname(__FILE__) . '/TCMP_EDD_SL_Plugin_Updater.php');
//}

class TCMP_License {

    public function __construct() {
    }
    public function init() {
        //add_filter( 'cron_schedules', array( $this, 'add_schedules'   ) );
        //add_action( 'wp',             array( $this, 'schedule_Events' ) );
        add_action('admin_init', array($this, 'pluginUpdater'));
        //add_action('tcmp_daily_scheduled_events', array($this, 'checkLicense'));
    }

    function pluginUpdater() {
        global $tcmp;

		if ( $tcmp->Options->getExpiredLicense() == true )
			return;
		
        $args=array(
            'version' =>TCMP_PLUGIN_VERSION
            , 'license'=>$tcmp->Options->getLicenseKey()
            , 'item_name' =>TCMP_EDD_NAME
            , 'author' 	=>TCMP_PLUGIN_AUTHOR
        );
        $tcmpUpdater=new TCMP_EDD_SL_Plugin_Updater(TCMP_LICENSE_SERVER, TCMP_PLUGIN_FILE, $args);
    }

    //activate the new license key
    function activate($key) {
        global $tcmp;

        $old=$tcmp->Options->getLicenseKey();
        if($old!==FALSE && $old!='') {
            $this->deactivate();
        }

        $options=array(
            'edd_action'=>'activate_license'
            , 'license'=>$key
            , 'item_name'=>urlencode(TCMP_EDD_NAME)
            , 'url'=>home_url()
        );
        $result=FALSE;
        $data=$tcmp->Utils->remoteGet(TCMP_LICENSE_SERVER, $options);
        $tcmp->Options->setLicense(FALSE);
        if($data!==FALSE && isset($data->license)) {
            $result=strtolower($data->license)=='valid';
            $tcmp->Options->setLicense($data);
            $v=$tcmp->Utils->iget($data, 'license_limit', 0);
            $tcmp->Options->setLicenseSiteCount($v);
            $tcmp->Options->setLicenseSuccess($result);
            $tcmp->Options->setExpiredLicense(FALSE);
            if($result) {
                $tcmp->Options->setLicenseKey($key);
            }
        }
        return $result;
    }

    //deactivate the installed license
    function deactivate() {
        global $tcmp;

        // data to send in our API request
        $options=array(
            'edd_action'=>'deactivate_license'
            , 'license'=>$tcmp->Options->getLicenseKey()
            , 'item_name' =>urlencode(TCMP_EDD_NAME) // the name of our product in EDD
            , 'url' =>home_url()
        );
        $result=FALSE;
        $data=$tcmp->Utils->remoteGet(TCMP_LICENSE_SERVER, $options);
        $tcmp->Options->setLicense(FALSE);
        if($data!==FALSE && isset($data->license)) {
            $tcmp->Options->setLicense($data);
            $tcmp->Options->setLicenseSiteCount(FALSE);
            $tcmp->Options->setLicenseKey('');
            $tcmp->Options->setLicenseSuccess(FALSE);
            $tcmp->Options->setExpiredLicense(FALSE);
            $result=TRUE;
        }
        return $result;
    }

    //retrieve if the current license used is stil valid or not
    public function hasPremium($override = FALSE)
    {
        global $tcmp;

        $result = FALSE;
        if ($tcmp->Options->getLicenseKey() == '') {
            $result = FALSE;
        } else {
            $success = $tcmp->Options->isLicenseSuccess();
            $lastCheck = $tcmp->Options->getLicenseLastCheck();

            if (!$success && $lastCheck < strtotime('-5 minutes')) {
                $override = TRUE;
            }

            if (!$override && $lastCheck > strtotime('-1 day')) {
                $result = $success;
            } else {
                $result = $this->check();
            }
        }
        return $result;
    }

    public function check()
    {
        global $tcmp;

        $result = FALSE;
        if ($tcmp->Options->getLicenseKey() == '') {
            $result = FALSE;
        } else {
            $options = array(
                'edd_action' => 'check_license'
                , 'license' => $tcmp->Options->getLicenseKey()
                , 'item_name' => urlencode(TCMP_EDD_NAME)
                , 'url' => home_url()
            );
            $data = $tcmp->Utils->remoteGet(TCMP_LICENSE_SERVER, $options);
            $gracePeriod = strtotime('-5 days'); // 5 day grace period
            $lastCheck = $tcmp->Options->getLicenseLastCheck();

            if ($data !== FALSE && isset($data->license)) {
                $tcmp->Options->setExpiredLicense(FALSE);
                $tcmp->Options->setLicense($data);

                if ($data->license == 'valid' || $data->license == 'expired') {
                    if ($data->license == 'expired') {
                        $tcmp->Options->setExpiredLicense(TRUE);
                    }

                    $tcmp->Options->setLicenseSuccess(TRUE);
                    $tcmp->Options->setLicenseLastCheck(time());
                    $result = TRUE;
                } elseif ($lastCheck > $gracePeriod) {
                    // provide a 5 day grace period
                    $result = TRUE;
                } else {
                    $tcmp->Options->setLicense(FALSE);
                    $tcmp->Options->setExpiredLicense(FALSE);
                    $tcmp->Options->setLicenseSuccess(FALSE);
                    $tcmp->Options->setLicenseLastCheck(time());
                }
            } elseif ($lastCheck > $gracePeriod) {
                // provide a 5 day grace period
                $result = TRUE;
            }
        }
        return $result;
    }
}