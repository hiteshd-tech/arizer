<?php


if (! defined('WPINC')) {
    die;
}

define('AGE_LIMIT_VERSION', '1.0.0');

/*Add Plugin Menu under the woocommerce main menu in side panel*/
add_action('admin_menu', 'agelimit_register_submenu_page');
function agelimit_register_submenu_page()
{
    add_submenu_page(
        'woocommerce',
        'Age Limit',
        'Age Limit',
        'manage_woocommerce',
        'age-limit-options',
        'age_limit_options_callback'
    );
}

function age_limit_options_callback()
{
    require_once 'age-limit-options.php';
}
/*Enqueue Admin Script and Style*/
add_action('admin_enqueue_scripts', 'age_limit_admin_enqueue_script_style');
function age_limit_admin_enqueue_script_style($page)
{
    if ($page == 'woocommerce_page_age-limit-options') {
        wp_enqueue_script('age_limit_script', plugins_url('js/agelimit.js', __FILE__));
        wp_localize_script('age_limit_script', 'agelimit_ajaxurl', admin_url('admin-ajax.php'));
        wp_enqueue_style('age_limit_style', plugins_url('css/agelimit.css', __FILE__));
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-form');
    }
}
/*Enqueue Front Script and Style*/
add_action('wp_enqueue_scripts', 'add_custom_style_script');
function add_custom_style_script()
{
    $options = get_option('agc_options');
    if ( ! is_array($options) ) {
        $options = array(
            'age' => 18, // fallback default
        );
    }

    $preview = 1;
    ob_start();
    include "verify_age-limit.php";
    $screen = ob_get_clean();
    wp_enqueue_script('initialize_script_front', plugins_url('/js/initialize.js', __FILE__), array('jquery'), 20181205, true);
    wp_localize_script('initialize_script_front', 'agc', array( 'url' => __FILE__, 'admin_ajax' => admin_url('admin-ajax.php'), 'age' => $options['age'], 'preview' => $preview, 'screen' => $screen ));
    

    wp_enqueue_script('custom_script_front', plugins_url('/js/agelimit-front.js', __FILE__), array('jquery'), 20181205, true);
    wp_localize_script('custom_script_front', 'agelimit', array('ajaxurl' => admin_url('admin-ajax.php')));
    if (is_checkout()) {
        wp_enqueue_script('datepicker_script_front', plugins_url('/js/jquery-ui.js', __FILE__), array('jquery'), null, true);
        wp_enqueue_script('inputmask_script_front', plugins_url('/js/jquery.mask.min.js', __FILE__), array('jquery'), null, true);
        wp_enqueue_style('datepicker_style_front', plugins_url('/css/jquery-ui.css', __FILE__));
    }
    wp_enqueue_style('agelimit_style_front', plugins_url('/css/agelimit-front.css', __FILE__));
}

add_action('admin_init', 'add_country_states');
function add_country_states()
{
    
    /*add_filter( 'woocommerce_states', 'custom_woocommerce_states');
    function custom_woocommerce_states( $states ) {
        $states['allcountries'] = array('allstates' => 'All States');
        return $states;
    }*/

    /*add_filter('woocommerce_countries',  'woo_add_my_country');
    function woo_add_my_country($country ) {
        $country["allcountries"] = 'All Countries';
        return $country;
    }*/
}

/* Add the field to the checkout */
add_action('woocommerce_billing_fields', 'birth_date_checkout_field', 20, 1);
function birth_date_checkout_field($fields)
{
    $site_id = get_current_blog_id();
    global $sitepress;
   
    if($site_id==8){
        $current_language = $sitepress->get_current_language();
        if($current_language == 'fr'){
            $label = __('Veuillez saisir la date de naissance (achat limité <span class="age_response"></span> à et plus)', 'woocommerce');
        } elseif($current_language == 'de'){
            $label = __('Bitte geben Sie Ihr Geburtsdatum ein (Kaufbeschränkung für Personen <span class="age_response"></span> ab diesem Alter)', 'woocommerce');
        } elseif($current_language == 'it'){
            $label = __('Si prega di inserire la data di nascita (acquisto limitato a <span class="age_response"></span> e più anziani)', 'woocommerce');
        } elseif($current_language == 'es'){
            $label = __('Por favor, introduzca la Fecha de Nacimiento(Compra restringida <span class="age_response"></span> a y Mayores)', 'woocommerce');
        } else {
            $label = __('Please enter Birth Date(Purchase restricted to <span class="age_response"></span> and Older)', 'woocommerce');
        }
    } else {
        $label = __('Please enter Birth Date(Purchase restricted to <span class="age_response"></span> and Older)', 'woocommerce');
    }

    $fields['date_of_birth'] = array(
        'id'          => 'date_of_birth',
        'type'        => 'text',
        'label'       => $label,
        'placeholder' => _x('dd/mm/yyyy', 'placeholder', 'woocommerce'),
        'class'       => array('birth-date form-row-last datepicker'),
        'required'    => true,
        'clear'       => true,
        // 'autocomplete'=> off
     );
    return $fields;
}

add_action('woocommerce_checkout_create_order', function ($order, $data) {

    $custom_fields = array(
        'date_of_birth',
    );

    foreach ($custom_fields as $field_name) {
        if (isset($data[ $field_name ])) {
            $meta_key = '_' . $field_name;
            $field_value = $data[ $field_name ];
            $order->update_meta_data($meta_key, $field_value);
        }
    }
}, 10, 999);


/*Display Error Message for Date of birth field if is empty */
add_action('woocommerce_checkout_process', 'date_of_birth_checkout_field_process');

function date_of_birth_checkout_field_process()
{

    if (!$_POST['date_of_birth']) {
        wc_add_notice(__('Please enter your date of birth'), 'error');
    }

    $birthdate = $_POST['date_of_birth'];
    $country = $_POST['billing_country'];
    $state = $_POST['billing_state'];

    $option_name = 'age_limit' ;
    $agelimitObject = get_option($option_name);
    $agelimitObject = @unserialize($agelimitObject);
    if (!empty($agelimitObject)) {
        $agelimit ='';
        $st = '';
        foreach ($agelimitObject as $limitcountry => $stateValue) {
            foreach ($stateValue as $limitstate => $ageObject) {
                if ($state == $limitstate && $country == $limitcountry) {
                    $agelimit = (int) $ageObject['age'];
                } elseif (isset($agelimit) && $agelimit =='' && $country == $limitcountry && $limitstate == 'reststates') {
                     $agelimit = (int) $ageObject['age'];
                } elseif (isset($agelimit) && $agelimit =='' && $country == $limitcountry && $limitstate == 'allstates') {
                    $agelimit = (int) $ageObject['age'];
                }
                if (isset($agelimit) && $agelimit =='' &&  $limitcountry == 'allcountries' && $limitstate == 'allstates') {
                    $agelimit = (int) $ageObject['age'];
                }
            }
        }
       
        /***Age calculator **/
        $dateofbirth = date('Y-m-d', strtotime($birthdate));
        $from = new DateTime($dateofbirth);
        $to   = new DateTime('today');
        $difference = $from->diff($to)->y;

        if ($difference < $agelimit) {
            wc_add_notice(
                __("Oops! You should be at least <strong> ".$agelimit." years</strong> old to proceed the order.", 'agelimit'),
                'error'
            );
        }
    } else {
         wc_add_notice(__("No data found", 'agelimit'), 'success');
    }
}

/*Display Date of Birth Field in Admin order's billing section*/
add_action('woocommerce_admin_order_data_after_billing_address', 'display_order_data_in_admin');

function display_order_data_in_admin($order)
{

    echo '<p class="date-of-birth"><strong>' .__('Date of Birth'). ': </strong>'.$order->get_meta('_date_of_birth').'</p>';
}

/*function agelimit_email_order_meta_fields( $fields, $sent_to_admin, $order ) {
    $fields['date_of_birth'] = array(
        'label' => __( 'Date of birth ' ),
        'value' => get_post_meta( $order->id, '_date_of_birth', true ),
    );
    return $fields;
}
add_filter('woocommerce_email_order_meta_fields', 'agelimit_email_order_meta_fields', 10, 3 );*/

/*add_action('woocommerce_email_customer_details','add_custom_checkout_field_to_emails_notifications', 25, 4 );
function add_custom_checkout_field_to_emails_notifications( $order, $sent_to_admin, $plain_text, $email ) {

    $output = '';
    $dob = get_post_meta( $order->id, '_date_of_birth', true );

    if ( !empty($dob) )
        $output .= '<div style="margin-bottom:20px">
    <strong>' . __( "Date of Birth : ", "woocommerce" ) . '</strong> <span class="text">' . $dob . '</span></div>';

    echo $output;
}

*/
/***STates Ajax code on Country code ***/
add_action('wp_ajax_getstates', 'getstates_callback_func');
function getstates_callback_func()
{
    $data = $_POST;
    extract($data);
    global $woocommerce;
    $countries_obj   = new WC_Countries();
    $default_country = $country;
   
    $option_name = 'age_limit' ;
    $agelimitObject = get_option($option_name);
    $agelimitObject = @unserialize($agelimitObject);
    $country_arr = array();
    foreach ($agelimitObject as $countrykey => $stateValue) {
            $country_arr[] = $countrykey;
    }

    //print_r($country_arr);
    if (in_array($default_country, $country_arr)) {
        $states['reststates'] = 'Rest of the states';
    } else {
        $states['allstates'] = 'All states';
    }
    $default_county_states = $countries_obj->get_states($default_country);
    if ($default_county_states) {
        $states += $default_county_states;
    }
    ob_start();
    woocommerce_form_field('age_limit_state', array('type' => 'select','class' => array( 'chzn-drop' ,'select2'  ),
    'options' => $states));
    $content = ob_get_contents();
    ob_clean();
    echo json_encode(array('status' => true, 'states' => $content));
    die;
}

add_action('wp_ajax_agelimitsave', 'agelimitsave_callback_func', 99);

function agelimitsave_callback_func()
{
    $data = $_POST;
    extract($data);
    global $woocommerce;
    $update  = false;
    $countries_obj   = new WC_Countries();
    $countries   = $countries_obj->__get('countries');

    $insert[$age_limit_country] = array($age_limit_country => array(array('state' => $age_limit_state, 'age' => $age)));

    $option_name = 'age_limit' ;
    if (get_option($option_name) !== false) {
        $pre_details = get_option($option_name);
        $pre_details = @unserialize("$pre_details");

        foreach ($pre_details as $countrykey => $stateValue) :
            if ($age_limit_country == $countrykey) {
                foreach ($stateValue as $key => $value) {
                    if ($key == $age_limit_state) {
                         $update  = true;
                    }
                }
            }
        endforeach;

        $pre_details[$age_limit_country][$age_limit_state] = array('age' => $age);
        $new_value = serialize($pre_details);
        update_option($option_name, $new_value);
    } else {
        $deprecated = null;
        $autoload = 'no';
        $pre_details[$age_limit_country][$age_limit_state] = array('age' => $age);
        $new_value = serialize($pre_details);
        add_option($option_name, $new_value, $deprecated, $autoload);
    }
  

    if ($pre_details) {
        $html = '';
        foreach ($pre_details as $key => $value) {
            foreach ($value as $skey => $svalue) {
                $html .='<tr><td>';
                if ($key == 'allcountries') {
                    $html .= 'All Countries';
                } else {
                    $html .= WC()->countries->countries[$key];
                }
                $html .='</td><td>';
                if ($skey == 'allstates') {
                    $html .= 'All States';
                } elseif ($skey == 'reststates') {
                    $html .= 'Rest of the states';
                } else {
                    $html .= WC()->countries->states[$key][$skey];
                }
               
                $html .='</td><td>'.$svalue['age'].'</td><td><form id="agelimit'.$key.$skey.'"><input type="hidden" name="action" value="agelimitdelete">
                        <input type="hidden" name="country" value="'.$key.'"><input type="hidden" name="state" value="'.$skey.'"><button class="agelimit_delete button" type="button" >Delete</button></form></td></tr>';
            }
        }
    }
    echo json_encode(array('status' => true, 'update_flag' => $update, 'html' => $html));
    die;
}
add_action('wp_ajax_agelimitdelete', 'agelimitdelete_callback_func');
function agelimitdelete_callback_func()
{
    $data = $_POST;
    extract($data);

    $option_name = 'age_limit' ;
    if (get_option($option_name) !== false) {
        $pre_details = get_option($option_name);
        $pre_details = @unserialize("$pre_details");
        unset($pre_details[$country][$state]);
        if (empty($pre_details[$country])) {
             unset($pre_details[$country]);
        }
        $new_value = serialize($pre_details);
        update_option($option_name, $new_value);
    }
    echo json_encode(array('status' => true));
    die;
}

add_action('wp_ajax_agelimitcheck', 'agelimitcheck_callback_func');
add_action('wp_ajax_nopriv_agelimitcheck', 'agelimitcheck_callback_func');
function agelimitcheck_callback_func()
{
    $birthdate = isset($_POST['birthdate']) ? $_POST['birthdate'] : '';
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    $state = isset($_POST['state']) ? $_POST['state'] : '';
    
    $option_name = 'age_limit' ;
    $agelimitObject = get_option($option_name);
    $agelimitObject = @unserialize($agelimitObject);

    global $woocommerce;
    $countries_obj   = new WC_Countries();
    $countries   = $countries_obj->__get('countries');

    if (!empty($agelimitObject)) {
        $agelimit = '';

        foreach ($agelimitObject as $limitcountry => $stateValue) {
            foreach ($stateValue as $limitstate => $ageObject) {
                if ($state == $limitstate && $country == $limitcountry) {
                    $agelimit = (int) $ageObject['age'];
                } elseif ($agelimit =='' && $country == $limitcountry && $limitstate == 'reststates') {
                    $agelimit = (int) $ageObject['age'];
                } elseif ($agelimit =='' && $country == $limitcountry && $limitstate == 'allstates') {
                    $agelimit = (int) $ageObject['age'];
                }
                if ($agelimit =='' &&  $limitcountry == 'allcountries' && $limitstate == 'allstates') {
                    $agelimit = (int) $ageObject['age'];
                }
            }
        }

        if ($agelimit != '') {
            //echo json_encode( array('status' => true, 'age' => $agelimit )  );
        }
       
        /***Age calculator **/
        $dob = strtr($birthdate, '/', '-');
        $dateofbirth = date('Y-m-d', strtotime($dob));
        
        $from = new DateTime($dateofbirth);
        $to   = new DateTime('today');
        $difference = $from->diff($to)->y;
 
        if (!empty($birthdate)) {
            if ($difference < $agelimit) {
                echo json_encode(array('status' => false, 'age' => $agelimit,'message' => ' You should be at least '.$agelimit.' years old to proceed the order.'));
                 /*wc_add_notice(
                    __( "Oops! You should be at least <strong> ".$agelimit." years</strong> old to proceed the order.",
                    'agelimit' ),
                    'error'
                );*/
            } else {
                echo json_encode(array('status' => true,'age' => $agelimit));
            }
        }
    } else {
        echo json_encode(array('status' => true, 'message' => 'no data found'));
    }
    die();
}


//Start function for get states list from selected country
add_action('wp_ajax_get_states_list', 'get_states_list_callback_func');
add_action('wp_ajax_nopriv_get_states_list', 'get_states_list_callback_func');
function get_states_list_callback_func()
{
    $data = $_POST;
    extract($data);
    global $woocommerce;
    $countries_obj   = new WC_Countries();
    $default_country = $country;
   
    $option_name = 'age_limit' ;
    $agelimitObject = get_option($option_name);
    $agelimitObject = @unserialize($agelimitObject);
    // print_r($agelimitObject);
    $country_arr = array();
    foreach ($agelimitObject as $countrykey => $stateValue) {
        $country_arr[] = $countrykey;
    }
    //print_r($country_arr);
    if (in_array($default_country, $country_arr)) {
        $states['reststates'] = 'Rest of the states';
    } else {
        $states['allstates'] = 'All states';
    }

    $default_county_states = $countries_obj->get_states($default_country);
    if ($default_county_states) {
        $states += $default_county_states;
    }

    $option_name = 'age_limit' ;
    $stateData = get_option($option_name);
    $stateData = @unserialize("$stateData");
    // print_r($stateData[$default_country]);
    $statesArr = array();
    /*$statesArr['allstates'] = 'All states';
    if(!empty($stateData[$default_country]))
    {
        foreach($stateData[$default_country] as $k=>$v)
        {
            $statesArr[$k] = $states[$k];
            // echo $stateData[$default_country][$k]['age'];
        }
    }
    if(empty($statesArr['allstates'])) {
        $statesArr['allstates'] = 'All states';
    }*/
    ob_start();
    woocommerce_form_field('age_limit_state', array('type' => 'select','class' => array( 'chzn-drop' ,'select2'  ),
    'options' => $statesArr));
    $content = ob_get_contents();
    ob_clean();
    echo json_encode(array('status' => true, 'states' => $content));
    die;
}
//End function for get states list from selected country

// Age gate response start
add_action('wp_ajax_check_age_limit', 'check_age_limit');
add_action('wp_ajax_nopriv_check_age_limit', 'check_age_limit');
function check_age_limit()
{
    /*if ($_POST) {
        $selected_country = $_POST['selected_country'];
        $selected_state = $_POST['selected_state'];
        $site_id = $_POST['site_id'];
   
    

        $option_name = 'age_limit' ; 
        $stateData = get_option($option_name);
        $stateData = @unserialize("$stateData");

        if ($site_id == 2) {
            $age = $stateData[$_POST['selected_country']][$_POST['selected_state']]['age'];    
        } else {
            $age = $stateData[$_POST['selected_country']]['allstates']['age'];
        }

        echo $age;die;
     }*/

    if (empty($_POST)) {
        wp_send_json_error(['message' => 'No POST data received']);
    }

    // Debug: log all POST data
    //error_log('AJAX POST: ' . print_r($_POST, true));

    $site_id          = isset($_POST['site_id']) ? intval($_POST['site_id']) : 0;
    $selected_country = isset($_POST['selected_country']) ? sanitize_text_field($_POST['selected_country']) : '';
    $selected_state   = isset($_POST['selected_state']) ? sanitize_text_field($_POST['selected_state']) : '';

    $option_name = 'age_limit'; 
    $stateData   = get_option($option_name);

    // Check and unserialize
    if ($stateData && is_serialized($stateData)) {
        $stateData = @unserialize($stateData);
    }

    if (!is_array($stateData)) {
        wp_send_json_error(['message' => 'Invalid or empty age_limit option']);
    }

    $age = null;

    if ($site_id == 2 && $selected_country && $selected_state) {
        if (isset($stateData[$selected_country][$selected_state]['age'])) {
            $age = $stateData[$selected_country][$selected_state]['age'];
        }
    } elseif ($selected_country) {
        if (isset($stateData[$selected_country]['allstates']['age'])) {
            $age = $stateData[$selected_country]['allstates']['age'];
        }
    }

    if ($age !== null) {
        //wp_send_json_success(['age' => $age]);
         echo $age;die;
    } /*else {
        wp_send_json_error([
            'message' => 'No age data found',
            'debug'   => [
                'site_id' => $site_id,
                'country' => $selected_country,
                'state'   => $selected_state
            ]
        ]);
    }*/
}
// Age gate response end

//Start function for compare selected DOB with state wise required age
add_action('wp_ajax_agc_verify', 'agc_verify');
add_action('wp_ajax_nopriv_agc_verify', 'agc_verify');
function agc_verify()
{
    // $options = stripslashes_deep( get_option( 'agc_options' ) );

    /*$option_name = 'age_limit' ;
    $stateData = get_option($option_name);
    $stateData = @unserialize("$stateData");
    $dt = $_POST['agc_day'].'/'.$_POST['agc_month'].'/'.$_POST['agc_year'];
    $fullBirthday = $dt;
    $current_blog_id = get_current_blog_id();

    if ($_POST['age_limit_country'] == 'US' || $_POST['age_limit_country'] == 'MX' || $_POST['age_limit_country'] == 'AU' || $_POST['age_limit_country'] == 'AT' || $_POST['age_limit_country'] == 'GB') {
        $age = $stateData[$_POST['age_limit_country']]['allstates']['age'];
    } else {
        $age = $stateData[$_POST['age_limit_country']][$_POST['age_limit_state']]['age'];
    }
    
    // Only set the cookie
    if (isset($_POST['agc_preview']) && $_POST['agc_preview']=='1') {
        //setcookie( 'agc_verified_'.$age, true, time() + ( 86400 * $options['cookie_life'] ), '/' );
        if (isset($_POST['remember_cookies']) && $_POST['remember_cookies'] == 'on') {//If remember cookies on for 30 days
            setcookie('agc_verified', true, time() + ( 86400 * 30 ), '/');
            setcookie('agc_birth_date', $fullBirthday, time() + ( 86400 * 30 ), '/');
        } else {//Else default one day cookie set
            setcookie('agc_verified', true, time() + ( 86400 ), '/');
            setcookie('agc_birth_date', $fullBirthday, time() + ( 86400 ), '/');
        }
    }
    die(json_encode(array(
        "result" => "success",
        "output" => ""
    )));*/

    $option_name = 'age_limit';
    $stateData   = get_option($option_name);
    $stateData   = maybe_unserialize($stateData); // safer than @unserialize

    // Safely get POST values with defaults
    $agc_day     = isset($_POST['agc_day']) ? intval($_POST['agc_day']) : 0;
    $agc_month   = isset($_POST['agc_month']) ? intval($_POST['agc_month']) : 0;
    $agc_year    = isset($_POST['agc_year']) ? intval($_POST['agc_year']) : 0;
    $country     = isset($_POST['age_limit_country']) ? sanitize_text_field($_POST['age_limit_country']) : '';
    $state       = isset($_POST['age_limit_state']) ? sanitize_text_field($_POST['age_limit_state']) : '';
    $preview     = isset($_POST['agc_preview']) ? sanitize_text_field($_POST['agc_preview']) : '';
    $remember    = isset($_POST['remember_cookies']) ? sanitize_text_field($_POST['remember_cookies']) : '';

    $dt           = ($agc_day && $agc_month && $agc_year) ? $agc_day . '/' . $agc_month . '/' . $agc_year : '';
    $fullBirthday = $dt;

    $current_blog_id = get_current_blog_id();

    // Determine age requirement safely
    $age = 0;
    if (!empty($country) && isset($stateData[$country])) {
        if (in_array($country, ['US','MX','AU','AT','GB'])) {
            $age = isset($stateData[$country]['allstates']['age']) ? intval($stateData[$country]['allstates']['age']) : 0;
        } elseif (!empty($state) && isset($stateData[$country][$state]['age'])) {
            $age = intval($stateData[$country][$state]['age']);
        }
    }

    // Set cookies only if preview
    if ($preview === '1') {
        $cookie_life = ($remember === 'on') ? (86400 * 30) : 86400; // 30 days or 1 day
        setcookie('agc_verified', true, time() + $cookie_life, '/');
        setcookie('agc_birth_date', $fullBirthday, time() + $cookie_life, '/');
    }

    // Always return JSON response
    die(json_encode([
        "result" => "success",
        "output" => ""
    ]));

}
//End function for compare selected DOB with state wise required age
