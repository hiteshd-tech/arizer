<?php
/*
Plugin Name: WooCommerce Order Export and More PRO
Plugin URI: http://www.jem-products.com
Description: Pro Version of WooCommerce Order Export and More
Version: 1.4.3
Author: JEM Plugins
Author URI: http://www.jem-products.com
*/


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


//Globals
global $jem_export_pro_globals;


$entities = array();
$entities[] = "Product";
$entities[] = "Order";
$entities[] = "Customer";
$entities[] = "Shipping";
$entities[] = "Coupon";
$entities[] = "Categories";
$entities[] = "Tags";
$jem_export_pro_globals['entities'] = $entities;


define ( 'JEM_XPRO_PLUGIN_PATH' , plugin_dir_path( __FILE__ ) );
define('JEM_XPRO_DOMAIN', 'jem-woo-export-pro');
define('JEM_XPRO_ARCHIVE_DIR', WP_CONTENT_DIR . '/uploads/jemexportpro');


/**
 * This gets called by WordPress with args which should be an entity
 * @param string $ent
 */

add_action( 'jemexp_run_scheduled_event', 'run_scheduled_event' );
function run_scheduled_event($ent){
	
	global $jem_export_pro_globals;
	
	
	include_once(JEM_XPRO_PLUGIN_PATH . 'inc/Scheduler.php');
	include_once(JEM_XPRO_PLUGIN_PATH . 'inc/BaseEntity.php');
	
	//include the entities
	foreach($jem_export_pro_globals['entities'] as $entity){
		include_once(JEM_XPRO_PLUGIN_PATH . 'inc/' . $entity . '.php');
		
	}
	
	//include_once(JEM_XPRO_PLUGIN_PATH . 'inc/Product.php');
	//include_once(JEM_XPRO_PLUGIN_PATH . 'inc/Order.php');
	//include_once(JEM_XPRO_PLUGIN_PATH . 'inc/Customer.php');
	
	
	$jem_scheduler = new JEM_export_pro_scheduler;
	
	
	$jem_scheduler->run_query_for_entiity($ent);
	
	
}

// Add our specific intervals that the user has defined
add_filter( 'cron_schedules', 'jemxp_cron_schedule' );
function jemxp_cron_schedule( $schedules ) {
	
	global $jem_export_pro_globals;



	//This adds the weekly option
	$schedules['weekly'] = array(
		'interval' => 604800,
		'display' => __( 'Once Weekly' )
	);

	$entities = $jem_export_pro_globals['entities'];
	
	foreach($entities as $ent){
		
		//get the schedule from the options
		$sett = get_option(JEM_XPRO_DOMAIN .'_' . $ent . '_schedule');
		
		if(!isset($sett['enabled']) || $sett['enabled'] != 1){
			//there is nothing scheduled for this entity so continue
			continue;
		}
		
		//Only add a new schedule if it is custom
		
		if($sett['freq'] == 'custom'){
			$int = $sett['custom_time'] * 60;
			$schedules[$ent] = array(
					'interval' => $int, 
					'display'  => __( $ent ),
			);
				
		} 
	}

	return $schedules;
}


//only proceed if we are in admin mode!
if( ! is_admin() ){
	return;
}

//Handles the test email button
add_action('wp_ajax_jemex_test_email', 'jemex_test_email');
function jemex_test_email() {

	$mime = stripslashes( $_POST['mime'] );
	$toAddr = $_POST['toaddr'];
	$fromAddr = $_POST['fromaddr'];
	$contentType = stripslashes($_POST['contenttype'] );
	$lineBreak =stripslashes($_POST['linebreak']);

	//craft the email
	$headers = $mime . $lineBreak .
		"From: " . $fromAddr . $lineBreak .
		"Content-Type: " . $contentType . $lineBreak;


	//error_log($headers);
	//error_log($toAddr);

	$ret = wp_mail( $toAddr, 'WooCommerce Export Test Email', 'The test worked!!', $headers );


	//return the headers & result
	$result = array(
		"headers" => $headers,
		"result"  => $ret
	);

	wp_send_json($result);
//	if($ret == true){
//		$result = array(
//			"headers" => $headers,
//			"result"  => true
//		);
//
//		wp_send_json($result);
//
//		//echo 'Email sent successfully please check your inbox and/or SPAM folder';
//
//	} else {
//		$result = array(
//			"headers" => $headers,
//			"result"  => false
//		);
//		wp_send_json($result);
//		//echo 'Send failed - please check your settings';
//
//	}

}



//Deactivate the free one!
include_once( ABSPATH . 'wp-admin' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'plugin.php' );

if (is_plugin_active('woo-order-export-and-more/main.php') ) {

	deactivate_plugins('woo-order-export-and-more/main.php');

	activate_plugin('woo-order-export-pro/main.php', $redirect = 'plugins.php?activate=true');

	return;
}




include_once(JEM_XPRO_PLUGIN_PATH . 'inc/jem-exporter.php');
include_once(JEM_XPRO_PLUGIN_PATH . 'inc/BaseEntity.php');		//Uppercase indicates Entity, lc = helper
include_once(JEM_XPRO_PLUGIN_PATH . 'inc/category.php');		//Uppercase indicates Entity, lc = helper


//include the entities
foreach($jem_export_pro_globals['entities'] as $entity){
	include_once(JEM_XPRO_PLUGIN_PATH . 'inc/' . $entity . '.php');

}




/**
 * Loads the right js & css assets
*/
function load_jem_pro_scripts(){



	wp_enqueue_script('jquery');
	wp_enqueue_script('jquery-ui-core');
	wp_enqueue_script('jquery-ui-datepicker');
	//wp_enqueue_script('jquery-ui-tabs');
	
 	//Need the jquery CSS files
	global $wp_scripts;
	$jquery_version = isset( $wp_scripts->registered['jquery-ui-core']->ver ) ? $wp_scripts->registered['jquery-ui-core']->ver : '1.9.2';
	// Admin styles for WC pages only
	wp_enqueue_style( 'woocommerce_admin_styles', WC()->plugin_url() . '/assets/css/admin.css', array(), WC_VERSION );
	wp_enqueue_style( 'jquery-ui-style', '//code.jquery.com/ui/' . $jquery_version . '/themes/smoothness/jquery-ui.css', array(), $jquery_version );
	
	
	wp_enqueue_style('dashicons');
		
	wp_enqueue_script( 'jem-main',  plugin_dir_url( __FILE__ ). 'js/main.js' );
	
	wp_enqueue_script( 'timepicker',  plugin_dir_url( __FILE__ ). 'js/jquery-ui-timepicker-addon.js', array('jquery', 'jquery-ui-datepicker') );
	//wp_enqueue_script( 'select2',  plugin_dir_url( __FILE__ ). 'js/select2.js', array('jquery') );
	wp_enqueue_style( 'jem-css',  plugin_dir_url( __FILE__ ). 'css/jem-export-pro.css' );
	wp_enqueue_style( 'jem-css2',  plugin_dir_url( __FILE__ ). 'css/jquery-ui-timepicker-addon.css' );
}


add_action('admin_enqueue_scripts', 'load_jem_pro_scripts');

add_action('woocommerce_init', 'jem_instantiate_export');

function jem_instantiate_export(){
	$jem_exporter_lite = new JEM_export_pro();

}

?>