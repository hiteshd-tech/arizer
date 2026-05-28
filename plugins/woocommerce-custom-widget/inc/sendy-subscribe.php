<?php
add_shortcode('wp_newsletter_form', 'wp_newsletter_form_view');
function wp_newsletter_form_view() {
    $site_id = get_current_blog_id();
    if ($site_id==8) {
        global $sitepress;
        $current_language = $sitepress->get_current_language();
        if($current_language == 'fr'){
            $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
            $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NOM" class="field-name swp-field" >';
            $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="E-MAIL" class="field-email swp-field" >';
            $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
            $html .= '<input type="submit" value="Chantez" class="field-submit swp-field-3" >';
            $html .='<div class="swp-error" style="display:none;"></div>';
            $html .='<div class="swp-success" style="display:none;"></div>';
            $html .= '</div></form>';
            return $html;
        }
        elseif($current_language == 'de'){
            $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
            $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NAME" class="field-name swp-field" >';
            $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="E-MAIL" class="field-email swp-field" >';
            $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
            $html .= '<input type="submit" value="anmelden" class="field-submit swp-field-3" >';
            $html .='<div class="swp-error" style="display:none;"></div>';
            $html .='<div class="swp-success" style="display:none;"></div>';
            $html .= '</div></form>';
            return $html;
        }
        elseif($current_language == 'it'){
            $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
            $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NOME" class="field-name swp-field" >';
            $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="E-MAIL" class="field-email swp-field" >';
            $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
            $html .= '<input type="submit" value="Canta" class="field-submit swp-field-3" >';
            $html .='<div class="swp-error" style="display:none;"></div>';
            $html .='<div class="swp-success" style="display:none;"></div>';
            $html .= '</div></form>';
            return $html;
        }
        elseif($current_language == 'es'){
            $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
            $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NOMBRE" class="field-name swp-field" >';
            $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="CORREO ELECTRÓNICO" class="field-email swp-field" >';
            $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
            $html .= '<input type="submit" value="Cantar más fuerte" class="field-submit swp-field-3" >';
            $html .='<div class="swp-error" style="display:none;"></div>';
            $html .='<div class="swp-success" style="display:none;"></div>';
            $html .= '</div></form>';
            return $html;
        }
        else{
            $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
            $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NAME" class="field-name swp-field" >';
            $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="EMAIL" class="field-email swp-field" >';
            $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
            $html .= '<input type="submit" value="SIGN UP" class="field-submit swp-field-3" >';
            $html .='<div class="swp-error" style="display:none;"></div>';
            $html .='<div class="swp-success" style="display:none;"></div>';
            $html .= '</div></form>';
            return $html;
        }
    }
    else{
    $html = '<form class="swp-form mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
    $html .= '<input type="text" name="swp_name" id="swp_name" placeholder="NAME" class="field-name swp-field" >';
    $html .= '<input type="text" name="swp_email" id="swp_email" placeholder="EMAIL" class="field-email swp-field" >';
    $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
    $html .= '<input type="submit" value="SIGN UP" class="field-submit swp-field-3" >';
    $html .='<div class="swp-error" style="display:none;"></div>';
    $html .='<div class="swp-success" style="display:none;"></div>';
    $html .= '</div></form>';
    return $html;
    }
}


add_action( 'wp_ajax_swp_form_submit', 'swp_ajax_form_submit' );
add_action( 'wp_ajax_nopriv_swp_form_submit', 'swp_ajax_form_submit' );

function custom_debug_log($message) {
    $log_file = '/var/www/arizer.com/htdocs/wp-content/custom.log'; // Replace with the actual path to your custom log file.
    
    // Create or append to the log file
    $log_data = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
    file_put_contents($log_file, $log_data, FILE_APPEND);
}

function swp_ajax_form_submit() {
    parse_str($_POST['formdata'], $fields);
    $email = sanitize_email($fields['swp_email']);
    $name = $fields['swp_name'];
    //$ip = $fields['swp_ip'];
	// Grab correct IP address
	$ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : (
          isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : $_SERVER['REMOTE_ADDR']
    );

    //------------------- Edit here --------------------//
    $sendy_url = 'https://arizer.com/sendy/';
    $site_id = get_current_blog_id();
    if ($site_id == 1) {
        $list = 'B64FLSGl7JprZGkc44T5EA'; // .com Arizer USA
    } else if ($site_id == 2) {
        $list = 'h3Mhz5JklMT4X1YiX6lVtg'; // .ca Arizer Canada
    } else if ($site_id == 5) {
        $list = 'xNr7wg8m892SaGN1oI1BxJKA'; // .net (site id 5) Arizer International
    } else {
        $list = 'H5gIaBqHe3m64TYFaOHWyw'; // .eu (site id 8) Arizer - EU
    }
    $api_key = 'xVGsrjMPNyDoFK75vMj3'; // Can be retrieved from your Sendy's main settings
    //------------------ /Edit here --------------------//

    $ipdat = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));
    $countrycode = $ipdat->geoplugin_countryCode;
    $regioncode = $ipdat->geoplugin_regionCode;

    // Prepare data for the POST request
    $postdata = array(
        'name' => $name,
        'email' => $email,
        'ipaddress' => $ip,
        'country' => $countrycode,
        'Region' => $regioncode,
        'list' => $list,
        'api_key' => $api_key,
        'referrer' => site_url(),
        'boolean' => 'true'
    );

    // $opts = array('http' => array('method'  => 'POST', 'header'  => 'Content-type: application/x-www-form-urlencoded', 'content' => $postdata));
    // $context  = stream_context_create($opts);
    // $result = file_get_contents($sendy_url.'/subscribe', false, $context);
    // echo $result;
    // wp_send_json_success($result);
    // die;


    // Initialize cURL session
    $ch = curl_init($sendy_url . 'subscribe');

    // Set cURL options
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postdata));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    // Execute the cURL session
    $result = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        $error_message = "cURL error: " . curl_error($ch);
		custom_debug_log($error_message);
        wp_send_json_error($error_message);
    } else {
        // Log the Sendy API response for debugging
        custom_debug_log("Sendy API Response: " . $result);

        // Check for Sendy API errors
        $response = json_decode($result);
        if ($response->status == true) {
            //wp_send_json_success('Subscription successful.');
            echo 'Subscription successful';
        } else {
            wp_send_json(array('success' => true, 'data' => $result));
        }
		// Log the Sendy API response for debugging
        //custom_debug_log("Sendy API Response: " . $result);

        // Send a custom JSON response with the Sendy API result
        //wp_send_json(array('success' => true, 'data' => $result));
    }

    // Close cURL session
    curl_close($ch);
}


// solo2 max subscription form
add_shortcode('solo2_max_subscription_form', 'solo2_max_subscription_form');
function solo2_max_subscription_form() {
    $html = '<form class="solo2-max-subscription mc4wp-form" action="" method="post"><div class="mc4wp-form-fields">';
    $html .= '<input type="text" name="solo2-max-name" id="solo2-max-name" placeholder="NAME" class="field-name swp-field" >';
    $html .= '<input type="text" name="solo2-max-email" id="solo2-max-email" placeholder="EMAIL" class="field-email swp-field" >';
    $html .= '<input type="hidden" name="swp_ip" id="swp_ip" placeholder="ip" value="'.$_SERVER['REMOTE_ADDR'].'" class="field-name swp-field" >';
    $html .= '<input type="submit" value="SIGN UP" class="field-submit swp-field-3" >';
    $html .='<div class="solo2-max-error"></div>';
    $html .='<div class="solo2-max-success"></div>';
    $html .= '</div></form>';
    return $html;
}

add_action( 'wp_ajax_solo2_max_subscription_form_submit', 'solo2_max_subscription_ajax_form_submit' );
add_action( 'wp_ajax_nopriv_solo2_max_subscription_form_submit', 'solo2_max_subscription_ajax_form_submit' );
function solo2_max_subscription_ajax_form_submit() {
    parse_str( $_POST['formdata'] , $fields );
    $email = sanitize_email( $fields['solo2-max-email'] );
    $name = $fields['solo2-max-name'];
    $ip = $fields['swp_ip'];

    //------------------- Edit here --------------------//
    $sendy_url = 'https://arizer.com/sendy/';
    $list = 'n5kmt5h6nJ7qcqy65Kg892Kw'; // solo2 max coming soon
    $api_key = 'xVGsrjMPNyDoFK75vMj3'; //Can be retrieved from your Sendy's main settings
    //------------------ /Edit here --------------------//

    $ipdat = @json_decode(file_get_contents(
    "http://www.geoplugin.net/json.gp?ip=" . $ip));
    $countrycode = $ipdat->geoplugin_countryCode;
    $regioncode = $ipdat->geoplugin_regionCode;

    //subscribe
    $postdata = http_build_query(
        array(
        'name'      => $name,
        'email'     => $email,
        'ipaddress' => $ip,
        'country'   => $countrycode,
        'Region'    => $regioncode,
        'list'      => $list,
        'api_key'   => $api_key,
        'referrer'  => site_url(),
        'boolean'   => 'true'
        )
    );
    
    $opts = array('http' => array('method'  => 'POST', 'header'  => 'Content-type: application/x-www-form-urlencoded', 'content' => $postdata));
    $context  = stream_context_create($opts);
    $result = file_get_contents($sendy_url.'/subscribe', false, $context);
    echo $result;
    die;
}
