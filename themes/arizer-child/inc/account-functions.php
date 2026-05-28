<?php
/* Start Ajax login function */
function ajax_login()
{

    // First check the nonce, if it fails the function will break
    check_ajax_referer('woocommerce-login', 'woocommerce-login-nonce');
    if (! empty($_POST['username']) && ! empty($_POST['password'])) {
        // Nonce is checked, get the POST data and sign user on
        $info = array();
        $info['user_login'] = isset($_POST['username']) ? wc_clean(sanitize_text_field($_POST['username'])) : '';
        $info['user_password'] = isset($_POST['password']) ? sanitize_text_field($_POST['password']) : '';
        $info['remember'] = false;
        if (isset($_POST['rememberme'])) {
            $info['remember'] = true;
        }
    
        $user_signon = wp_signon($info, false);
        if (is_wp_error($user_signon)) {
            $invalid_username = isset($user_signon->errors['invalid_username']) ? $user_signon->errors['invalid_username'] : '';
            $incorrect_password = isset($user_signon->errors['incorrect_password']) ? $user_signon->errors['incorrect_password'] : '' ;
            if ($invalid_username) {
                $username_error = true;
            } else {
                $username_error = false;
            }
            if ($incorrect_password) {
                $password_error = true;
            } else {
                $password_error = false;
            }
            $error_string = $user_signon->get_error_message();
            echo wp_json_encode(array(
                            'loggedin'=>false,
                            'message'=>__($error_string, 'woocommerce-ajax-login-register'),
                            'invalid_username'=>$username_error,
                            'incorrect_password'=>$password_error,
                            ));
        } else {
            // hook after successfull login
            do_action("wcalr_after_login", $user_signon);
            
            $args = array(
                'loggedin'  => true,
                'message'   => __('Login successful, redirecting...', 'woocommerce-ajax-login-register'),
                'redirect'  => apply_filters("wcalr_login_redirect", false)
            );
            echo wp_json_encode($args);
        }
        die();
    } else {
        echo wp_json_encode(array('loggedin'=>false, 'message'=>__('Please fill all required fields.', 'woocommerce-ajax-login-register')));
        die();
    }
}
//ajax login function
add_action('wp_ajax_ajaxlogin', 'ajax_login');
add_action('wp_ajax_nopriv_ajaxlogin', 'ajax_login');

add_action("woocommerce_login_form_end", 'zorem_login_message');
function zorem_login_message()
{
    global $woocommerce;
    ?>
    <input type="hidden" name="action" value="ajaxlogin">
    <div class="login_msg success" style="display:none"></div>
    <div class="login_msg fail" style="display:none"></div>
    <div class="login_loader" style="display:none"><img src="<?php echo esc_url($woocommerce->plugin_url())?>/assets/images/wpspin.gif"><?php esc_html_e('Loading...', 'woocommerce-ajax-login-register'); ?></div>
    <?php
}
/* End Ajax login function */


/* Start Ajax registration function */
function ajax_register()
{
    // First check the nonce, if it fails the function will break
    check_ajax_referer('woocommerce-register', 'woocommerce-register-nonce');
    $generate_password = get_option('woocommerce_registration_generate_password');
    if (! empty($_POST['email']) && ! empty($_POST['password'])) {
        $username = 'no' === get_option('woocommerce_registration_generate_username') && isset($_POST['username']) ? sanitize_text_field($_POST['username']) : '';
        $password = 'no' === get_option('woocommerce_registration_generate_password') && isset($_POST['password']) ? sanitize_text_field($_POST['password']) : '';
        $email    = isset($_POST['email']) ? sanitize_text_field($_POST['email']): '';
    
        $validation_error = new WP_Error();
        $validation_error = apply_filters('woocommerce_process_registration_errors', $validation_error, $username, $password, $email);
    
        if ($validation_error->get_error_code()) {
            $error_array = array(
                'code' => $validation_error->get_error_code(),
                'message' => $validation_error->get_error_message()
            );
        } else {
            $new_customer = wc_create_new_customer(sanitize_email($email), wc_clean($username), $password);
            if (is_wp_error($new_customer)) {
                $error_array = array(
                    'code' => $new_customer->get_error_code(),
                    'message' => $new_customer->get_error_message()
                );
            } else {
                if (apply_filters('woocommerce_registration_auth_new_customer', true, $new_customer)) {
                    wc_set_customer_auth_cookie($new_customer);
                }
                $args = array(
                    'code'      => 200,
                    'message'   =>__('Account created successfully. redirecting...', 'woocommerce-ajax-login-register'),
                    'redirect'  => apply_filters("wcalr_register_redirect", false)
                );
                echo wp_json_encode($args);
                die();
            }
        }
    } elseif ($generate_password == 'yes') {
        if (empty($_POST['email'])) {
            $error_array = array(
                'code' => 'error',
                'message' => __('Please fill all required fields.', 'woocommerce-ajax-login-register')
            );
        } else {
            $username = 'no' === get_option('woocommerce_registration_generate_username') && isset($_POST['username']) ? sanitize_text_field($_POST['username']) : '';
            $email    = isset($_POST['email']) ? sanitize_text_field($_POST['email']): '';
            $validation_error = new WP_Error();
            $validation_error = apply_filters('woocommerce_process_registration_errors', $validation_error, $username, $password, $email);
    
            if ($validation_error->get_error_code()) {
                $error_array = array(
                    'code' => $validation_error->get_error_code(),
                    'message' => $validation_error->get_error_message()
                );
            } else {
                $new_customer = wc_create_new_customer(sanitize_email($email), wc_clean($username));
                if (is_wp_error($new_customer)) {
                    $error_array = array(
                        'code' => $new_customer->get_error_code(),
                        'message' => $new_customer->get_error_message()
                    );
                } else {
                    if (apply_filters('woocommerce_registration_auth_new_customer', true, $new_customer)) {
                        wc_set_customer_auth_cookie($new_customer);
                    }
                    
                    $args = array(
                        'code'      => 200,
                        'message'   => __('Account created successfully. redirecting...', 'woocommerce-ajax-login-register'),
                        'redirect'  => apply_filters("wcalr_register_redirect", false)
                    );
                    echo wp_json_encode($args);
                    die();
                }
            }
        }
    } else {
        $error_array = array(
            'code' => 'error',
            'message' => __('Please fill all required fields.', 'woocommerce-ajax-login-register')
        );
    }
    echo wp_json_encode($error_array);
    die();
}
add_action('wp_ajax_nopriv_ajaxregister', 'ajax_register');
add_action('wp_ajax_ajaxregister', 'ajax_register');

function zorem_register_message()
{
    global $woocommerce;
    ?>
        <input type="hidden" name="action" value="ajaxregister">
        <div class="register_msg success" style="display:none"></div>
        <div class="register_msg fail" style="display:none"></div>
        <div class="register_loader" style="display:none"><img src="<?php echo esc_url($woocommerce->plugin_url())?>/assets/images/wpspin.gif"><?php esc_html_e('Loading...', 'woocommerce-ajax-login-register'); ?></div>
    <?php
}
add_action("woocommerce_register_form_end", 'zorem_register_message');
/* End Ajax registration function */


/* Start Ajax reset password */
function zorem_reset_message()
{
    global $woocommerce;
    ?>
        <input type="hidden" name="action" value="ajaxresetpassword">
        <div class="login_msg success" style="display:none"></div>
        <div class="login_msg fail" style="display:none"></div>
        <div class="login_loader" style="display:none"><img src="<?php echo esc_url($woocommerce->plugin_url())?>/assets/images/wpspin.gif"><?php esc_html_e('Loading...', 'woocommerce-ajax-login-register'); ?></div>
    <?php
}
add_action("woocommerce_lostpassword_form", 'zorem_reset_message');

function process_lost_password()
{
    if (isset($_POST['wc_reset_password'], $_POST['user_login'])) {
        $nonce_value = wc_get_var( $_REQUEST['woocommerce-lost-password-nonce'], wc_get_var( $_REQUEST['_wpnonce'], '' ) ); // @codingStandardsIgnoreLine.
        if (! wp_verify_nonce($nonce_value, 'lost_password')) {
            return;
        }
        $success = WC_Shortcode_My_Account::retrieve_password();
        // If successful, redirect to my account with query arg set.
        if ($success) {
            echo wp_json_encode(array('lost_password'=>true, 'message'=>__('Check your inbox for instructions how to set new password.', 'woocommerce-ajax-login-register')));
            die();
        } else {
            echo wp_json_encode(array('lost_password'=>false, 'message'=>__('Invalid username or email.', 'woocommerce-ajax-login-register')));
            die();
        }
    }
}
add_action('wp_loaded', 'process_lost_password');
add_action('wp_ajax_nopriv_ajaxresetpassword', 'process_lost_password');
add_action('wp_ajax_ajaxresetpassword', 'process_lost_password');
/* End Ajax reset password */
