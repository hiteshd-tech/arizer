<?php
/**
 * Fired during plugin activation
 *
 * @link       https://wpswings.com/
 * @since      1.0.0
 *
 * @package    Ultimate Woocommerce Gift Cards
 * @subpackage Ultimate Woocommerce Gift Cards/package/rest-api/version1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! class_exists( 'Giftcard_For_Woocommerce_Rest_Api_Process' ) ) {

	/**
	 * The plugin API class.
	 *
	 * This is used to define the functions and data manipulation for custom endpoints.
	 *
	 * @since      1.0.0
	 * @package    Ultimate Woocommerce Gift Cards
	 * @subpackage Ultimate Woocommerce Gift Cards/package/rest-api/version1
	 * @author     WP Swings <webmaster@wpswings.com>
	 */
	class Giftcard_For_Woocommerce_Rest_Api_Process {

		/**
		 * Initialize the class and set its properties.
		 *
		 * @since    1.0.0
		 */
		public function __construct() {

		}

        /**
         * Fetch the Gift Card Coupon details
         *
         * @param string $coupon_code coupon code.
         * @global object $woocommerce WooCommerce object.
         * @return array
         */
		public function wps_uwgc_giftcard_fetch_details( $coupon_code ) {
            global $woocommerce;
            $coupon_code = strtolower( $coupon_code );

            $coupon_details = new WC_Coupon( $coupon_code );
            $coupon_id = $coupon_details->get_id();
            if ( '' !== $coupon_id && 0 !== $coupon_id ) {

                $woo_ver = WC()->version;
                if ( version_compare( $woo_ver, '3.6.0', '<' ) ) {

                    $coupon_expiry = get_post_meta( $coupon_id, 'expiry_date', true );

                } else {
                    $coupon_expiry = get_post_meta( $coupon_id, 'date_expires', true );
                }

                $response['status']  = 200;

                $data = array(
                    'code' => 'success',
                    'message' => 'There is Giftcard Coupon Details',
                    'remaining_amount' => $coupon_details->get_amount(),
                    'discount_type' => $coupon_details->get_discount_type(),
                    'usage_count' => $coupon_details->get_usage_count(),
                    'usage_limit' => $coupon_details->get_usage_limit(),
                    'description' => $coupon_details->get_description(),
                    'coupon_expiry' => ! empty( $coupon_expiry ) ? gmdate( "d/m/Y", $coupon_expiry ) : 'No Expiration',
                );
                $response['data'] = $data;
            } else {
                $response['code']    = 'error';
                $response['message'] = 'Coupon is not a valid Giftcard Coupon';
                $response['status']  = 404;
            }
            return $response;
		}

        /**
         * Redeem the Coupon code amount
         *
         * @param string $coupon_code Coupon code.
         * @param float $redeem_amount Redeem amount.
         * @global object $woocommerce WooCommerce object.
         * @return array
         */
		public function wps_uwgc_giftcard_redeem( $coupon_code, $redeem_amount ) {
			global $woocommerce;
            $coupon_code = strtolower( $coupon_code );

            $the_coupon = new WC_Coupon( $coupon_code );
            $coupon_id = $the_coupon->get_id();
            if ( '' !== $coupon_id && 0 !== $coupon_id ) {
                $coupon_amount      = get_post_meta( $coupon_id, 'coupon_amount', true );
                $coupon_usage_count = get_post_meta( $coupon_id, 'usage_count', true );
                $coupon_usage_limit = get_post_meta( $coupon_id, 'usage_limit', true );

                if ( 0 == $coupon_usage_limit || $coupon_usage_limit > $coupon_usage_count ) {

                    $woo_ver = WC()->version;

                    $coupon_expiry = '';
                    if ( version_compare( $woo_ver, '3.6.0', '<' ) ) {

                        $coupon_expiry = get_post_meta( $coupon_id, 'expiry_date', true );

                    } else {
                        $coupon_expiry = get_post_meta( $coupon_id, 'date_expires', true );
                    }

                    $giftcardcoupon_order_id = get_post_meta( $coupon_id, 'wps_wgm_giftcard_coupon', true );

                    if ( '' == $coupon_expiry || $coupon_expiry > current_time( 'timestamp' ) ) {

                        if ( isset( $redeem_amount ) && ! empty ( $redeem_amount ) && 0 != $redeem_amount && 0 < $redeem_amount ) {

                            if ( $coupon_amount >= $redeem_amount ) {

                                $remaining_amount = $coupon_amount - $redeem_amount;
            
                                update_post_meta( $coupon_id, 'coupon_amount', $remaining_amount );
                                $coupon_usage_count = ++$coupon_usage_count;
                                update_post_meta( $coupon_id, 'usage_count', $coupon_usage_count );
            
                                $response['status'] = 200;
            
                                $data = array(
                                    'code' => 'success',
                                    'message' => 'Coupon is successfully Redeemed',
                                    'remaining_amount' => $remaining_amount,
                                    'discount_type' => $the_coupon->get_discount_type(),
                                    'usage_count' => $coupon_usage_count,
                                    'usage_limit' => $the_coupon->get_usage_limit(),
                                    'description' => $the_coupon->get_description(),
                                    'coupon_expiry' => ! empty( $coupon_expiry ) ? gmdate( "d/m/Y", $coupon_expiry ) : 'No Expiration',
                                );
                                $response['data'] = $data;
        
                            } else {
                                $response['code'] = 'error';
                                $response['message'] = 'Redeem amount is greater than Coupon amount';
                                $response['status'] = 404;
                            }
                        } else {
                            $response['code'] = 'error';
                            $response['message'] = 'Redeem amount should be greater than 0';
                            $response['status'] = 404;
                        }
                    } else {
                        $response['code'] = 'error';
                        $response['message'] = 'Coupon is expired';
                        $response['status'] = 404;
                    }
                } else {
                    $response['code'] = 'error';
                    $response['message'] = 'Coupon Usage Limit Reached';
                    $response['status'] = 404;
                }
            } else {
                $response['code'] = 'error';
                $response['message'] = 'Coupon is not valid Giftcard Coupon';
                $response['status'] = 404;
            }
            return $response;
        }


		/**
         * Recharge the Coupon code amount
         *
         * @param string $coupon_code Coupon code.
         * @param float $recharge_amount Recharge amount.
         * @param string $coupon_expirys Coupon expiry date in timestamp format.
         * @param int $usage_count Usage count.
         * @param int $usage_limit Usage limit.
         * @global object $woocommerce WooCommerce object.
         * @return array
         */
		public function wps_uwgc_giftcard_recharge( $coupon_code, $recharge_amount, $coupon_expirys = '', $usage_count = '', $usage_limit = '' ) {
			global $woocommerce;
            $coupon_code = strtolower( $coupon_code );
            $the_coupon = new WC_Coupon( $coupon_code );
            $coupon_id = $the_coupon->get_id();

            if ( '' !== $coupon_id && 0 !== $coupon_id ) {
                $coupon_amount = get_post_meta( $coupon_id, 'coupon_amount', true );

                $coupon_expiry = '';
                $woo_ver = WC()->version;

                if ( version_compare( $woo_ver, '3.6.0', '<' ) ) {

                    $coupon_expiry = get_post_meta( $coupon_id, 'expiry_date', true );

                } else {
                    $coupon_expiry = get_post_meta( $coupon_id, 'date_expires', true );
                }

                $giftcardcoupon_order_id = get_post_meta( $coupon_id, 'wps_wgm_giftcard_coupon', true );

                if ( '' == $coupon_expiry || $coupon_expiry > current_time( 'timestamp' ) ) {

                    if ( isset( $recharge_amount ) && ! empty ( $recharge_amount ) && '0' != $recharge_amount && '0' < $recharge_amount ) {

                        $updated_amount = $coupon_amount + $recharge_amount;

                        update_post_meta( $coupon_id, 'coupon_amount', $updated_amount );

                        if ( ! empty ( $usage_count ) ) {
                            update_post_meta( $coupon_id, 'usage_count', $usage_count );
                        } else {
                            $usage_count = get_post_meta( $coupon_id, 'usage_count', true );
                        }

                        if ( ! empty ( $usage_limit ) ) {
                            update_post_meta( $coupon_id, 'usage_limit', $usage_limit );
                        } else {
                            $usage_limit = get_post_meta( $coupon_id, 'usage_limit', true );
                        }

                        if ( version_compare( $woo_ver, '3.6.0', '<' ) ) {
                            if ( $coupon_expirys > time() ) {
                                update_post_meta( $coupon_id, 'expiry_date', $coupon_expirys );
                                $coupon_expiry = $coupon_expirys;
                            }
                        } else {
                            if ( $coupon_expirys > time() ) {
                                update_post_meta( $coupon_id, 'date_expires', $coupon_expirys );
                                $coupon_expiry = $coupon_expirys;
                            }
                        }

                        $response['status'] = 200;

                        $data = array(
                            'code' => 'success',
                            'message' => 'Coupon is successfully Recharged',
                            'remaining_amount' => $updated_amount,
                            'discount_type' => $the_coupon->get_discount_type(),
                            'usage_count' => $usage_count,
                            'usage_limit' => $usage_limit,
                            'description' => $the_coupon->get_description(),
                            'coupon_expiry' => ! empty( $coupon_expiry ) ? gmdate( "d/m/Y", $coupon_expiry ) : 'No Expiration',
                        );
                        $response['data'] = $data;
                    } else {
                        $response['code'] = 'error';
                        $response['message'] = 'Recharge amount should be greater than 0';
                        $response['status'] = 404;
                    }
                } else {
                    $response['code'] = 'error';
                    $response['message'] = 'Coupon is expired';
                    $response['status'] = 404;
                }
            } else {
                $response['code'] = 'error';
                $response['message'] = 'Coupon is not valid Giftcard Coupon';
                $response['status'] = 404;
            }
            return $response;
        }

        /**
         * Create Gift Card Coupon
         *
         * @param string $coupon_code Coupon code.
         * @param float $coupon_amount Coupon amount.
         * @param string $coupon_exp Coupon expiry date in timestamp format.
         * @param int $usage_limit Usage limit.
         * @param string $coupon_type Coupon type (online/offline).
         * @param string $product_id Product ID (optional).
         * @global object $woocommerce WooCommerce object.
         * @return array
         */
        public function wps_uwgc_creating_giftcards( $coupon_code, $coupon_amount = 0, $coupon_exp, $usage_limit, $coupon_type, $product_id = '' ) {
            $the_coupon = new WC_Coupon( $coupon_code );
            $coupon_id = $the_coupon->get_id();

            if ( isset( $coupon_id ) && 0 == $coupon_id ) {

                if ( empty( $coupon_type ) || 'online' == $coupon_type ) {
                    $coupon_description = 'Imported Coupon';
                } else if( 'offline' == $coupon_type ) {
                    $coupon_description = 'Imported Offline Coupon';
                } else {
                    $response['code'] = 'error';
                    $response['message'] = "Coupon Type is not valid";
                    $response['status'] = 404;
                    return $response;
                }
                $coupon = array(
                    'post_title' => $coupon_code,
                    'post_content' => $coupon_description,
                    'post_excerpt' => $coupon_description,
                    'post_status' => 'publish',
                    'post_author' => get_current_user_id(),
                    'post_type'     => 'shop_coupon',
                );

                $new_coupon_id = wp_insert_post( $coupon );

                update_post_meta( $new_coupon_id, 'discount_type', 'fixed_cart' );
                update_post_meta( $new_coupon_id, 'coupon_amount', $coupon_amount );
                update_post_meta( $new_coupon_id, 'date_expires', $coupon_exp );
                update_post_meta( $new_coupon_id, 'usage_limit', $usage_limit );

                if ( 'online' == $coupon_type ) {
		            update_post_meta( $new_coupon_id, 'wps_wgm_imported_coupon', 'yes' );
                    if ( isset( $product_id ) && ! empty( $product_id ) ) {
                        update_post_meta( $new_coupon_id, 'wps_wgm_coupon_product_id', $product_id );
                    }
                } else {
                    update_post_meta( $new_coupon_id, 'wps_wgm_imported_offline', 'yes' );
                    update_post_meta( $new_coupon_id, 'wps_wgm_coupon_amount', $coupon_amount );
                }

                $data = array(
                    'code' => 'success',
                    'message' => 'Gift Card Coupon is Created Successfully',
                    'coupon_id' => $new_coupon_id,
                    'coupon_expiry' => ! empty( $coupon_exp ) ? gmdate( "d/m/Y", $coupon_exp ) : 'No Expiration'
                );
                $response['data'] = $data;
                $response['code'] = 'success';
                $response['message'] = 'Gift Card Coupon is Created Successfully';
                $response['status'] = 200;
            } else {
                $response['code'] = 'error';
                $response['message'] = "Coupon Can't be Created. It already exists";
                $response['status'] = 404;
            }
            return $response;
        }

        /**
         * Add offline data to the table
         *
         * @param array $posted_values Posted values.
         * @global object $wpdb WordPress database object.
         * @return array
         */
        public function wps_uwgc_sending_giftcards( $posted_values ) {

            global $wpdb;
            $table_name = $wpdb->prefix . 'offline_giftcard';
            if ( isset( $posted_values ) && ! empty( $posted_values ) ) {
                if ( (isset( $posted_values['template'] ) && null != $posted_values['template'] && '' != $posted_values['template'] ) && (isset( $posted_values['to'] ) && null != $posted_values['to'] && '' != $posted_values['to'] ) && (isset( $posted_values['from'] ) && null != $posted_values['from'] && '' != $posted_values['from'] ) ) {
                    $wps_obj = new Woocommerce_Gift_Cards_Common_Function();
                    require_once WPS_UWGC_DIRPATH . 'includes/class-wps-uwgc-giftcard-common-function.php';
                    $general_settings = get_option( 'wps_wgm_general_settings', array() );
                    $giftcard_coupon_length = $wps_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_giftcard_coupon_length' );
                    if ( empty( $giftcard_coupon_length ) ) {
                        $giftcard_coupon_length = 5;
                    }
                    $gift_couponnumber = wps_wgm_coupon_generator( $giftcard_coupon_length );
                    $posted_values['coupon'] = $gift_couponnumber;
                    $posted_values['date'] = date_i18n( 'Y-m-d h:i:s' );
                    $posted_values['mail'] = false;
                    $wpdb->insert( $table_name, $posted_values );
                    $insert_id = $wpdb->insert_id;

                    $plugin_admin = new Ultimate_Woocommerce_Gift_Card_Admin( WPS_WGC_ONBOARD_PLUGIN_NAME, WPS_WGC_VERSION );
                    $plugin_admin->wps_uwgc_offline_resend_mail( $insert_id, 'import' );
                    $response['code'] = 'success';
                    $response['message'] = "Gift Card Coupon is Created and Sending Successfully";
                    $response['status'] = 200;
                    $data = array(
                        'code'    => 'success',
                        'message' => 'Gift Card Coupon is Created and Sending Successfully',
                        'coupon'  => $gift_couponnumber,
                    );
                    $response['data'] = $data;

                } else {
                    $response['code'] = 'error';
                    $response['message'] = "Please provide all the required fields";
                    $response['status'] = 404;
                }
            } else {
                $response['code'] = 'error';
                $response['message'] = "Please provide all the required fields";
                $response['status'] = 404;
            }
            return $response;
        }
	}
}
