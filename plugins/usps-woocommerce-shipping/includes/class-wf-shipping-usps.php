<?php

/**
 * WF_Shipping_USPS class.
 *
 * @extends WC_Shipping_Method
 */
class WF_Shipping_USPS extends WC_Shipping_Method {


	protected $endpoint = 'https://production.shippingapis.com/shippingapi.dll';
	//protected $endpoint        = 'https://stg-production.shippingapis.com/ShippingApi.dll';
	protected $default_user_id = '570CYDTE1766';
	protected $domestic        = array( 'US', 'PR', 'MP', 'VI', 'GU', 'AS' );
	protected $found_rates;
	protected $package_info;

	public $disable_commercial_rates;
	public $box_max_weight;
	public $optional;
	public $elex_usps_insurance_contents;
	public $elex_usps_insurance;
	public $weight_unit;
	public $dimension_unit;
	public $test_mode;
	public $weight_packing_process;
	public $method_title;
	 public $services;
	 public $auth_services;
	 public $flat_rate_boxes;
	 public $unpacked_item_costs;
	 public $id;
	public $availability;
	public $countries;
	public $origin;


	public $disblePrintLabel;
	public $defaultPrintService;
	public $defaultPrintInternationalService;
	public $printLabelSize;
	public $printLabelType;
	public $senderName;
	public $senderCompanyName;
	public $api_mode;
	public $intergration;
	public $password;
	public $client_id;
	public $client_secret;
	public $auth_custom_services;
	public $account_type;
	public $account_number;
	public $account_crid;
	public $account_mid;
	public $account_manifest_mid;



	public $mediamail_restriction;
	public $unpacked_item_handling;
	public $enable_standard_services;
	public $senderCountry;
	public $senderEmail;

	public $senderAddressLine1;
	public $senderAddressLine2;
	public $senderCity;
	public $senderState;

	public $debug;
	public $senderPhone;
	public $user_id;
	public $packing_method;
	public $boxes;
	public $custom_services;
	public $offer_rates;
	public $fallback;
	public $ordered_services;
	public $ordered_services_auth;
	public $box_name;
	public $package_for;

	/**
	 * Constructor
	 */
	public function __construct() {
		 $this->id                  = WF_USPS_ID;
		$this->method_title        = __( 'USPS', 'wf-usps-woocommerce-shipping' );
		$this->flat_rate_boxes     = include  'data-wf-flat-rate-boxes.php';
		$this->unpacked_item_costs = 0;
		$this->auth_services           = include  'data-wf-auth-services.php' ;
		$this->services           = include  'data-wf-services.php' ;
		$this->init();
	}




	/**
	 * Is_available function.
	 *
	 * @param array $package
	 * @return bool
	 */
	public function is_available( $package ) {
		if ( 'no' === $this->enabled ) {
			return false;
		}

		if ( 'specific' === $this->availability ) {
			if ( is_array( $this->countries ) && ! in_array( $package['destination']['country'], $this->countries ) ) {
				return false;
			}
		} elseif ( 'excluding' === $this->availability ) {
			if ( is_array( $this->countries ) && ( in_array( $package['destination']['country'], $this->countries ) || ! $package['destination']['country'] ) ) {
				return false;
			}
		}
			/** 
			 * Fire a filter hook to check id is available
			 *
			 * @since 2002
			 * @param $package
			 */
		return apply_filters( 'woocommerce_shipping_' . $this->id . '_is_available', true, $package );
	}

	/**
	 * Init function.
	 *
	 * @return void
	 */
	protected function init() {
	   global $woocommerce;
		// Load the settings.
		$this->init_form_fields();
		$this->init_settings();



		// Define user set variables
		$this->enabled      = isset( $this->settings['enabled'] ) ? $this->settings['enabled'] : $this->enabled;
		$this->title        = isset( $this->settings['title'] ) ? $this->settings['title'] : $this->method_title;
		$this->availability = isset( $this->settings['availability'] ) ? $this->settings['availability'] : 'all';
		$this->countries    = isset( $this->settings['countries'] ) ? $this->settings['countries'] : array();
		$this->origin       = isset( $this->settings['origin'] ) ? $this->settings['origin'] : '';
		// WF Shipping Label: New fields - START
	
	
		$this->disblePrintLabel                 = isset( $this->settings['disblePrintLabel'] ) ? $this->settings['disblePrintLabel'] : '';
		$this->defaultPrintService              = isset( $this->settings['defaultPrintService'] ) ? $this->settings['defaultPrintService'] : 'PRIORITY';
		$this->defaultPrintInternationalService = isset( $this->settings['defaultPrintInternationalService'] ) ? $this->settings['defaultPrintInternationalService'] : 'ExpressMailIntl';
		$this->printLabelSize                   = isset( $this->settings['printLabelSize'] ) ? $this->settings['printLabelSize'] : 'Default';
		$this->printLabelType                   = isset( $this->settings['printLabelType'] ) ? $this->settings['printLabelType'] : 'PDF';
		$this->senderName                       = isset( $this->settings['senderName'] ) ? $this->settings['senderName'] : '';
		$this->senderCompanyName                = isset( $this->settings['senderCompanyName'] ) ? $this->settings['senderCompanyName'] : '';
		$this->senderAddressLine1               = isset( $this->settings['senderAddressLine1'] ) ? $this->settings['senderAddressLine1'] : ( isset( $this->settings['senderAddressLine2'] ) ? $this->settings['senderAddressLine2'] : '' );
		$this->senderAddressLine2               = isset( $this->settings['senderAddressLine2'] ) ? $this->settings['senderAddressLine2'] : ( isset( $this->settings['senderAddressLine1'] ) ? $this->settings['senderAddressLine1'] : '' );
		$this->senderCity                       = isset( $this->settings['senderCity'] ) ? $this->settings['senderCity'] : '';
		$this->senderState                      = isset( $this->settings['senderState'] ) ? $this->settings['senderState'] : '';
		$this->senderCountry                    = isset( $this->settings['senderCountry'] ) ? $this->settings['senderCountry'] : $woocommerce->countries->get_base_country();
		$this->senderEmail                      = isset( $this->settings['senderEmail'] ) ? $this->settings['senderEmail'] : '';
		$this->senderPhone                      = isset( $this->settings['senderPhone'] ) ? $this->settings['senderPhone'] : '';
		// WF Shipping Label: New fields - END.
		$this->user_id                      = ! empty( $this->settings['user_id'] ) ? $this->settings['user_id'] : $this->default_user_id;
		$this->password                     = ! empty( $this->settings['password'] ) ? $this->settings['password'] : '';
		$this->account_type                    = ! empty( $this->settings['accountType'] ) ? $this->settings['accountType'] : 'EPS';
		$this->account_number                     = ! empty( $this->settings['accountNumber'] ) ? $this->settings['accountNumber'] : '';
		$this->account_crid                     = ! empty( $this->settings['accountcrid'] ) ? $this->settings['accountcrid'] : '';
		$this->account_mid                    = ! empty( $this->settings['accountmid'] ) ? $this->settings['accountmid'] : '';
		$this->account_manifest_mid                     = ! empty( $this->settings['accountmanifest'] ) ? $this->settings['accountmanifest'] : '';

		$this->api_mode                 = isset( $this->settings['api_mode'] ) ? $this->settings['api_mode'] : 'new_api';
		$this->intergration          = isset( $this->settings['integration_mode'] ) ? $this->settings['integration_mode'] : 'LIVE';
		$this->client_id        = ! empty( $this->settings['client_id'] ) ? $this->settings['client_id'] : '';
		$this->client_secret        = ! empty( $this->settings['client_secret'] ) ? $this->settings['client_secret'] : '';

		$this->packing_method               = isset( $this->settings['packing_method'] ) ? $this->settings['packing_method'] : 'per_item';
		$this->boxes                        = isset( $this->settings['boxes'] ) ? $this->settings['boxes'] : array();
		$this->custom_services              = isset( $this->settings['services'] ) ? $this->settings['services'] : array();
		$this->auth_custom_services = isset( $this->settings['auth_services'] ) ? $this->settings['auth_services'] : array();
		$this->offer_rates                   = isset( $this->settings['offer_rates'] ) ? $this->settings['offer_rates'] : 'all';
		$this->fallback                     = ! empty( $this->settings['fallback'] ) ? $this->settings['fallback'] : 0;
		$this->mediamail_restriction        = isset( $this->settings['mediamail_restriction'] ) ? $this->settings['mediamail_restriction'] : array();
		$this->mediamail_restriction        = array_filter( (array) $this->mediamail_restriction );
		$this->unpacked_item_handling       = ! empty( $this->settings['unpacked_item_handling'] ) ? $this->settings['unpacked_item_handling'] : '';
		$this->enable_standard_services     = isset( $this->settings['enable_standard_services'] ) && 'yes' == $this->settings['enable_standard_services'] ? true : false;

		$this->debug                        = isset( $this->settings['debug_mode'] ) && 'yes' == $this->settings['debug_mode'] ? true : false;

			/** 
			 * Fire a filter hook for flat rate boxes
			 *
			 * @since 2002
			 * @param $flat_rate_boxes
			 */
		$this->flat_rate_boxes              = apply_filters( 'usps_flat_rate_boxes', $this->flat_rate_boxes );

		$this->disable_commercial_rates     = isset( $this->settings['disable_commercial_rates'] ) && 'yes' == $this->settings['disable_commercial_rates'] ? true : false;
		$this->box_max_weight               = $this->get_option( 'box_max_weight' );
		$this->weight_packing_process       = $this->get_option( 'weight_packing_process' );
		$this->test_mode                    = isset( $this->settings['test_mode'] ) ? $this->settings['test_mode'] : 'live';
		$this->elex_usps_insurance_contents = isset( $this->settings['elex_usps_insurance_contents'] ) ? $this->settings['elex_usps_insurance_contents'] : 'no';
		$this->dimension_unit               = strtolower( get_option( 'woocommerce_dimension_unit' ) );
		$this->weight_unit                  = strtolower( get_option( 'woocommerce_weight_unit' ) );
		$this->elex_usps_insurance          = ( 'yes' == $this->elex_usps_insurance_contents ) ? true : false;
		$this->optional = '';

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'test_user_id' ), -10 );
		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'clear_transients' ) );

		add_filter( 'woocommerce_cart_shipping_method_full_label', array( $this, 'wf_usps_add_delivery_time' ), 10, 2 );
		add_action( 'woocommerce_checkout_create_order', array( $this, 'get_total_cost' ), 10, 1 );
		add_action( 'woocommerce_checkout_update_order_meta', array( $this, 'elex_usps_checkout_update_order_meta' ) );
		// add_action( 'woocommerce_admin_field_usps_new_api_services', array( $this, 'generate_usps_new_api_services_html'));
		if ( 'optional' == $this->elex_usps_insurance_contents && 'old_api' == $this->api_mode ) {
			add_action( 'woocommerce_checkout_fields', array( $this, 'custom_override_checkout_fields' ) );
			add_filter( 'woocommerce_cart_shipping_packages', array( $this, 'filter_woocommerce_cart_shipping_packages' ) );


			wp_verify_nonce( 'elex_usps_ajax_nonce', 'security' );

			if ( isset( $_POST['post_data'] ) ) {
				$postdata = sanitize_text_field( wp_unslash( $_POST['post_data'] ) );

				parse_str( $postdata, $str );
			}

			if ( isset( $str['elex_usps_insurance'] ) ) {
				$this->elex_usps_insurance = true;
				$this->optional  = 'yes';
				WC()->session->set( 'optional_insurance', $this->optional );
				add_action( 'woocommerce_cart_calculate_fees', array( $this, 'add_insurance_fees' ), 10, 1 );
			} else {
				$this->optional = 'no';
				$this->elex_usps_insurance = false;
			}
		}
		if ( 'yes' == $this->elex_usps_insurance_contents && 'old_api' == $this->api_mode ) {
			add_filter( 'woocommerce_cart_shipping_packages', array( $this, 'filter_woocommerce_cart_shipping_packages' ) );
			add_action( 'woocommerce_cart_calculate_fees', array( $this, 'add_insurance_fees' ), 10, 1 );
		}
		return $this->optional;
	}


	public function add_insurance_fees( $cart ) {
		global $woocommerce;
		if ( true == $this->elex_usps_insurance ) {

			$domestic = isset( $domestic ) ? $domestic : false;
			$shipping_total = $cart->get_shipping_total();
			$cart_contents_total = WC()->cart->get_cart_contents_total();
			$insurance_cost      = $this->elex_usps_insurance_cost( $cart_contents_total, $domestic );
			WC()->session->set( 'insurance_cost', $insurance_cost );
			return $cart;
		}
	}

	public function get_total_cost( $order ) {
		// Get shipping total
		$domestic = WC()->session->get( 'domestic' );
		if ( 'yes' === WC()->session->get( 'optional_insurance' ) ) {
			$total = $order->get_total();
			$shipping_total = $order->get_shipping_total();
			$insurance_cost = 0;
			$cart_contents_total = WC()->cart->get_cart_contents_total();
			$insurance_cost      = $this->elex_usps_insurance_cost( $cart_contents_total, $domestic );
			$new_total               = round( $total + $insurance_cost, wc_get_price_decimals() );
			$new_shipping_total = $shipping_total + $insurance_cost;
			$order->set_shipping_total( $new_shipping_total );
			$order->set_total( $new_total );
			WC()->session->__unset( 'optional_insurance' );
			if ( isset( $insurance_cost ) ) {
				$order->update_meta_data( '_insurance', sanitize_text_field( $insurance_cost ) );
				$order->save();
			}
		}
	}
	public function elex_usps_checkout_update_order_meta( $order_id ) {
		wp_verify_nonce( 'elex_usps_ajax_nonce', 'security' );
		$order_details = wc_get_order( $order_id );
		if ( isset( $_POST['elex_usps_insurance'] ) ) {
			$elex_usps_insurance = sanitize_text_field( wp_unslash( $_POST['elex_usps_insurance'] ) );
			if ( ! empty( $elex_usps_insurance ) ) {
				$order_details->update_meta_data( 'elex_usps_insurance', true );
				
			}
		} else {
			
			if ( 'yes' == $this->elex_usps_insurance_contents ) {
				$order_details->update_meta_data( 'elex_usps_insurance', true );
			} else {
				$order_details->update_meta_data( 'elex_usps_insurance', false ); 
			}       
		}
		$order_details->save();
	}
	/**
	 *Function to add the Est delivery time.
	 */
	public function wf_usps_add_delivery_time( $label, $method ) {
		$delivery_date_for_shipping_methods = explode( 'Est delivery:', $label );
		if ( count( $delivery_date_for_shipping_methods ) <= 1 ) {

			if ( 'yes' == $this->settings['usps_est_delivery'] ) {
				if ( ! is_object( $method ) ) {
					return $label;
				}
				$est_delivery = $method->get_meta_data();
				if ( $this->settings['usps_cut_off_time'] ) {
					$cut_off_time = explode( ':', $this->settings['usps_cut_off_time'], 2 );
				}
				if ( isset( $est_delivery['usps_est_delivery_time'] ) && '' != $est_delivery['usps_est_delivery_time'] ) {
					$date              = gmdate( 'F j, Y ', strtotime( $est_delivery['usps_est_delivery_time'] ) );
					$est_delivery_html = '<br /><small>' . __( ' Est delivery: ', 'wf-usps-woocommerce-shipping' ) . $date . '</small>';
						/** 
			 * Fire a filter hook for estimated delivery
			 *
			 * @since 2002
			 */
					$est_delivery_html = apply_filters( 'wf_usps_estimated_delivery', $est_delivery_html, $est_delivery );
					$label            .= $est_delivery_html;
				}
			}
		}
		return $label;
	}
	/**
	 * Environment_check function.
	 *
	 * @return void
	 */
	protected function environment_check() { 
		$admin_page = version_compare( WOOCOMMERCE_VERSION, '2.1', '>=' ) ? 'wc-settings' : 'woocommerce_settings';

		if ( get_woocommerce_currency() != 'USD' ) {
			echo '<div class="error">
                <p>' . sprintf( 'USPS requires that the <a href="%s">currency</a> is set to US Dollars.', esc_url( admin_url( 'admin.php?page=' . $admin_page . '&tab=general' ) ) ) . '</p>
            </div>';
		} elseif ( ! in_array( WC()->countries->get_base_country(), $this->domestic ) ) {
			echo '<div class="error">
                <p>' . sprintf( 'USPS requires that the <a href="%s">base country/region</a> is the United States.', esc_url( admin_url( 'admin.php?page=' . $admin_page . '&tab=general' ) ) ) . '</p>
            </div>';
		} elseif ( ! $this->origin && 'yes' == $this->enabled ) {
			echo '<div class="error">
                <p>' . wp_kses_post( 'USPS is enabled, but the origin postcode has not been set.', 'wf-usps-woocommerce-shipping' ) . '</p>
            </div>';
		}
	}

	/**
	 * Admin_options function.
	 *
	 * @return void
	 */
	public function admin_options() {
	   // Check users environment supports this method
		$this->environment_check();

		// Show settings
		parent::admin_options();
	}

	/**
	 * Generate_services_html function.
	 */
	public function generate_services_html() {
	  ob_start();
		include  'html-wf-services.php';
		return ob_get_clean();
	}

	public function generate_auth_services_html() {
		ob_start();
		include 'html-wf-auth_services.php';
		return ob_get_clean();
	}
	/**
	 * Generate_box_packing_html function.
	 */
	public function generate_box_packing_html() {
	   ob_start();
		include  'html-wf-box-packing.php';
		return ob_get_clean();
	}

	/**
	 * Validate_box_packing_field function.
	 *
	 * @param mixed $key
	 * @return void
	 */
	public function validate_box_packing_field( $key ) {
		$boxes = array();

		if ( isset( $_POST['boxes_outer_length'] ) && ( ( isset( $_POST['elex_usps_nonce_auth'] ) && wp_verify_nonce( wp_kses_post( wp_unslash( $_POST['elex_usps_nonce_auth'] ) ), 'elex_woocommerce_usps_nonce' ) ) || ( isset( $_POST['elex_usps_nonce_legacy'] ) && wp_verify_nonce( wp_kses_post( wp_unslash( $_POST['elex_usps_nonce_legacy'] ) ), 'elex_woocommerce_usps_nonce' ) ) ) ) {

			$boxes_name         = isset( $_POST['boxes_name'] ) ? wc_clean( wp_unslash( $_POST['boxes_name'] ) ) : array();
			$boxes_outer_length = isset( $_POST['boxes_outer_length'] ) ? wc_clean( wp_unslash( $_POST['boxes_outer_length'] ) ) : '';
			$boxes_type = isset( $_POST['boxes_type'] ) ? wc_clean( wp_unslash( $_POST['boxes_type'] ) ) : array();
			$type  = isset( $_POST['type'] ) ? wc_clean( wp_unslash( $_POST['type'] ) ) : array();
			$boxes_outer_width  = isset( $_POST['boxes_outer_width'] ) ? wc_clean( wp_unslash( $_POST['boxes_outer_width'] ) ) : '';
			$boxes_outer_height = isset( $_POST['boxes_outer_height'] ) ? wc_clean( wp_unslash( $_POST['boxes_outer_height'] ) ) : '';
			$boxes_inner_length = isset( $_POST['boxes_inner_length'] ) ? wc_clean( wp_unslash( $_POST['boxes_inner_length'] ) ) : '';
			$boxes_inner_width  = isset( $_POST['boxes_inner_width'] ) ? wc_clean( wp_unslash( $_POST['boxes_inner_width'] ) ) : '';
			$boxes_inner_height = isset( $_POST['boxes_inner_height'] ) ? wc_clean( wp_unslash( $_POST['boxes_inner_height'] ) ) : '';
			$boxes_box_weight   = isset( $_POST['boxes_box_weight'] ) ? wc_clean( wp_unslash( $_POST['boxes_box_weight'] ) ) : '';
			$boxes_max_weight   = isset( $_POST['boxes_max_weight'] ) ? wc_clean( wp_unslash( $_POST['boxes_max_weight'] ) ) : '';
			$boxes_is_letter    = isset( $_POST['boxes_is_letter'] ) ? wc_clean( wp_unslash( $_POST['boxes_is_letter'] ) ) : array();
			$boxes_is_enabled    = isset( $_POST['boxes_is_enabled'] ) ? wc_clean( wp_unslash( $_POST['boxes_is_enabled'] ) ) : array();

			for ( $i = 0; $i < count( $boxes_outer_length ); $i++ ) {

				if ( $boxes_outer_length[ $i ] && $boxes_outer_width[ $i ] && $boxes_outer_height[ $i ] && $boxes_inner_length[ $i ] && $boxes_inner_width[ $i ] && $boxes_inner_height[ $i ] ) {

					$boxes[] = array(
						'name'         => wc_clean( $boxes_name[ $i ] ),
						'outer_length' => floatval( $boxes_outer_length[ $i ] ),
						'outer_width'  => floatval( $boxes_outer_width[ $i ] ),
						'outer_height' => floatval( $boxes_outer_height[ $i ] ),
						'inner_length' => floatval( $boxes_inner_length[ $i ] ),
						'inner_width'  => floatval( $boxes_inner_width[ $i ] ),
						'inner_height' => floatval( $boxes_inner_height[ $i ] ),
						'box_weight'   => floatval( $boxes_box_weight[ $i ] ),
						'max_weight'   => floatval( $boxes_max_weight[ $i ] ),
						'is_letter'    => isset( $boxes_is_letter[ $i ] ) ? true : false,
						'box_type'      => wc_clean( $boxes_type[ $i ] ),
						'is_enabled' => isset( $boxes_is_enabled[ $i ] ) ? true : false,
						'type' => $type[ $i ],
					);
				}
			}
		}
		return $boxes;
	}

	/**
	 * Validate_services_field function.
	 *
	 * @param mixed $key
	 * @return void
	 */


	public function validate_services_field( $key ) {
		check_admin_referer( 'elex_woocommerce_usps_nonce', 'elex_usps_nonce_legacy' );
		$usps_services   = array();
		$posted_services = isset( $_POST['usps_service'] ) ? map_deep( wp_unslash( $_POST['usps_service'] ), 'sanitize_text_field' ) : array();

		foreach ( $posted_services as $code => $settings ) {
			$usps_services[ $code ] = array(
				'name'  => wc_clean( $settings['name'] ),
				'order' => wc_clean( $settings['order'] ),
			);

			foreach ( $this->services[ $code ]['services'] as $key => $name ) {
				$first_class_service_status = false;
				$enabled_services_count     = 0;
				if ( is_array( $name ) ) {
					foreach ( $name as $sub_code => $sub_name ) {
						$usps_services[ $code ][ $key ][ $sub_code ]['enabled'] = isset( $settings[ $key ][ $sub_code ]['enabled'] ) ? true : false;
						if ( $usps_services[ $code ][ $key ][ $sub_code ]['enabled'] ) {
							$enabled_services_count++;
						}
						$usps_services[ $code ][ $key ][ $sub_code ]['adjustment']         = isset( $settings[ $key ][ $sub_code ]['adjustment'] ) ? wc_clean( $settings[ $key ][ $sub_code ]['adjustment'] ) : '';
						$usps_services[ $code ][ $key ][ $sub_code ]['adjustment_percent'] = isset( $settings[ $key ][ $sub_code ]['adjustment_percent'] ) ? wc_clean( $settings[ $key ][ $sub_code ]['adjustment_percent'] ) : '';
					}
					$usps_services[ $code ][ $key ]['enabled'] = $enabled_services_count > 0 ? true : false;
				} else {
					$usps_services[ $code ][ $key ]['enabled']            = isset( $settings[ $key ]['enabled'] ) ? true : false;
					$usps_services[ $code ][ $key ]['adjustment']         = isset( $settings[ $key ]['adjustment'] ) ? wc_clean( $settings[ $key ]['adjustment'] ) : '';
					$usps_services[ $code ][ $key ]['adjustment_percent'] = isset( $settings[ $key ]['adjustment_percent'] ) ? wc_clean( $settings[ $key ]['adjustment_percent'] ) : '';
				}
			}
		}
		return $usps_services;
	}

	public function validate_auth_services_field( $key ) {
		check_admin_referer( 'elex_woocommerce_usps_nonce', 'elex_usps_nonce_auth' );
		$usps_auth_services   = array();
		$posted_services = isset( $_POST['usps_auth_service'] ) ? map_deep( wp_unslash( $_POST['usps_auth_service'] ), 'sanitize_text_field' ) : array();

		foreach ( $posted_services as $code => $settings ) {
			$usps_auth_services[ $code ] = array(
				'name'  => wc_clean( $settings['name'] ),
				'order' => wc_clean( $settings['order'] ),
			);

			foreach ( $this->auth_services[ $code ]['services'] as $key => $name ) {
				$first_class_service_status = false;
				$enabled_services_count     = 0;
				if ( is_array( $name ) ) {
					foreach ( $name as $sub_code => $sub_name ) {
						$usps_auth_services[ $code ][ $key ][ $sub_code ]['enabled'] = isset( $settings[ $key ][ $sub_code ]['enabled'] ) ? true : false;
						if ( $usps_auth_services[ $code ][ $key ][ $sub_code ]['enabled'] ) {
							$enabled_services_count++;
						}
						$usps_auth_services[ $code ][ $key ][ $sub_code ]['adjustment']         = isset( $settings[ $key ][ $sub_code ]['adjustment'] ) ? wc_clean( $settings[ $key ][ $sub_code ]['adjustment'] ) : '';
						$usps_auth_services[ $code ][ $key ][ $sub_code ]['adjustment_percent'] = isset( $settings[ $key ][ $sub_code ]['adjustment_percent'] ) ? wc_clean( $settings[ $key ][ $sub_code ]['adjustment_percent'] ) : '';
					}
					$usps_auth_services[ $code ][ $key ]['enabled'] = $enabled_services_count > 0 ? true : false;
				} else {
					$usps_auth_services[ $code ][ $key ]['enabled']            = isset( $settings[ $key ]['enabled'] ) ? true : false;
					$usps_auth_services[ $code ][ $key ]['adjustment']         = isset( $settings[ $key ]['adjustment'] ) ? wc_clean( $settings[ $key ]['adjustment'] ) : '';
					$usps_auth_services[ $code ][ $key ]['adjustment_percent'] = isset( $settings[ $key ]['adjustment_percent'] ) ? wc_clean( $settings[ $key ]['adjustment_percent'] ) : '';
				}
			}
		}
		return $usps_auth_services;
	}
	/**
	 * Clear_transients function.
	 *
	 * @return void
	 */
	public function clear_transients() {
		global $wpdb;

		$wpdb->query( "DELETE FROM `$wpdb->options` WHERE `option_name` LIKE ('_transient_usps_quote_%') OR `option_name` LIKE ('_transient_timeout_usps_quote_%')" );
	}

	public function generate_activate_box_html() {
	  ob_start();
		$plugin_name = 'usps';
		include  'wf_api_manager/html/html-wf-activation-window.php';
		include 'html-wf-usps-more-products.php';
		return ob_get_clean();
	}
	/**
	 * Generate tabs function
	 *
	 * @return void
	 */
	public function generate_usps_tabs_html() {
		 $current_tab = ( ! empty( $_GET['subtab'] ) ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['subtab'] ) ) ) : 'general';
		echo '
                <div class="wrap">
                    <script>
                    jQuery(function($){
                    show_selected_tab($(".tab_general"),"general");
                    $(".tab_general").on("click",function(){
                                                return show_selected_tab($(this),"general");
                                        });
                    $(".tab_rates").on("click",function(){
                                                return show_selected_tab($(this),"rates");
                                        });
                    $(".tab_labels").on("click",function(){
                                                return show_selected_tab($(this),"label");
                                        });
                    $(".tab_packing").on("click",function(){
                                                return show_selected_tab($(this),"package");
                                        });
                    $(".tab_licence").on("click",function(){
                                                return show_selected_tab($(this),"license");
                                        });
   
                    function show_selected_tab($element,$tab)
                    {


                        $(".nav-tab").removeClass("nav-tab-active");
                        $element.addClass("nav-tab-active");
                        $(".rates_tab_field").closest("tr,h3").hide();
                        $(".rates_tab_field").next("p").hide();

                        $(".general_tab_field").closest("tr,h3").hide();
                        $(".general_tab_field").next("p").hide();

                        $(".package_tab_field").closest("tr,h3").hide();
                        $(".package_tab_field").next("p").hide();

                        $(".label_tab_field").closest("tr,h3").hide();
                        $(".label_tab_field").next("p").hide();

                        $(".license_tab_field").closest("tr,h3").hide();
                        $(".license_tab_field").next("p").hide();


                        $(".select2-search__field").closest("tr,h3").hide();
                        $(".select2-search__field").next("p").hide();
                        if($tab=="license")
                        {
                            $(".activation_window").show();
                        }else{
                            $(".activation_window").hide();
                        }

                        $("."+$tab+"_tab_field").closest("tr,h3").show();
                        $("."+$tab+"_tab_field").next("p").show();

                        if($tab=="rates"){
                            $("#woocommerce_wf_shipping_usps_availability").trigger("change");
                            jQuery("#woocommerce_wf_shipping_usps_usps_est_delivery").trigger("change");
							
                        }

                        if($tab=="package")
                            $(".packing_method").trigger("change");


                        if($tab=="license")
                        {
                            $(".woocommerce-save-button").hide();
                        }else
                        {
                            $(".woocommerce-save-button").show();
                        }
                        return false;
                    }

                    });
                    </script>
                    <style>
                    .wrap {
                                min-height: 800px;
                            }
                    a.nav-tab{
                                cursor: default;
                    }
                    </style>
                    <hr class="wp-header-end">';
		$tabs = array(
			'general'  => __( 'General', 'wf-usps-woocommerce-shipping' ),
			'rates'    => __( 'Rates & Services', 'wf-usps-woocommerce-shipping' ),
			'packing'  => __( 'Packaging', 'wf-usps-woocommerce-shipping' ),
			'labels'   => __( 'Label Generation & Tracking', 'wf-usps-woocommerce-shipping' ),
			'licence'  => __( 'License', 'wf-usps-woocommerce-shipping' ),
		);
		$html = '<h2 class="nav-tab-wrapper">';
		foreach ( $tabs as $stab => $name ) {
			$class = ( $stab == $current_tab ) ? 'nav-tab-active' : '';
			$style = ( $stab == $current_tab ) ? 'border-bottom: 1px solid transparent !important;' : '';
			$style = ( 'gopremium' == $stab ) ? $style . 'color:red; !important;' : '';
			$html .= '<a style="text-decoration:none !important;' . $style . '" class="nav-tab ' . $class . ' tab_' . $stab . '" >' . $name . '</a>';
		}
		$html .= '</h2>';
		echo wp_kses_post( $html );
	}
	/**
	 * The init_form_fields function.
	 *
	 * @return void
	 */
	public function init_form_fields() {
		global $woocommerce;
		$woo_countries    = new WC_Countries();
		$shipping_classes = array();
		$classes          = ( $classes = get_terms( 'product_shipping_class', array( 'hide_empty' => '0' ) ) ) ? $classes : array();
		if ( is_array( $classes ) ) {
			foreach ( $classes as $class ) {
				$shipping_classes[ $class->term_id ] = $class->name;
			}
		}

		$rate_boxes = include  'data-wf-flat-rate-boxes.php';
		foreach ( $rate_boxes as $rate_box_code => $rate_box ) {
			$rate_box_names[ $rate_box_code ] = $rate_box['name'];
		}

		$extra_services = array(
			'usps_tracking'                         => __( 'USPS Tracking', 'wf-usps-woocommerce-shipping' ),
			'signature_confirmation'                => __( 'Signature Confirmation', 'wf-usps-woocommerce-shipping' ),
			'signature_confirmation_with_insurance' => __( 'Signature Confirmation with Insurance', 'wf-usps-woocommerce-shipping' ),
			'signature_requested'                   => __( 'Signature Requested', 'wf-usps-woocommerce-shipping' ),
			'certified_mail'                        => __( 'Certified Mail', 'wf-usps-woocommerce-shipping' ),
			'certified_mail_rre'                    => __( 'Certified Mail RRE', 'wf-usps-woocommerce-shipping' ),
			'signature_waived'                      => __( 'Signature Waived', 'wf-usps-woocommerce-shipping' ),
			'10_30_am_delivery'                     => __( '10:30 AM Delivery', 'wf-usps-woocommerce-shipping' ),
			'adult_signature_required'              => __( 'Adult Signature Required', 'wf-usps-woocommerce-shipping' ),
			'adult_signature_restricted_delivery'   => __( 'Adult Signature Restricted Delivery', 'wf-usps-woocommerce-shipping' ),

		);
		$credentials_url = '';
		if ( 'old_api' === $this->api_mode ) {
			$credentials_url = 'https://www.usps.com/business/web-tools-apis/welcome.htm';
		} else {
			$credentials_url = 'https://developers.usps.com/getting-started';
		}

		$this->form_fields = array(
			'usps_wrapper'                              => array(
				'type' => 'usps_tabs',
			),
			'enabled'                                   => array(
				'title'       => __( 'Realtime Rates', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'description' => __( 'Enable realtime rates on Cart/Checkout page.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'class'       => 'general_tab_field',
			),
			
			'api'                                       => array(
				'title'       => __( 'Common API Settings:', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'title',
				'class'       => 'general_tab_field',
				'description' => sprintf( __( 'Obtain USPS credentials by signing up on %s.', 'wf-usps-woocommerce-shipping' ), '<a href="' . $credentials_url . '" target="_blank">' . __( 'the USPS website', 'wf-usps-woocommerce-shipping' ) . '</a>' ),
			),
			'api_mode'                                 => array(
				'title'       => __( 'API Mode', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'new_api',
				'class'       => 'general_tab_field',
				'description' => __( 'USPS API 3.0 supports the creation of both domestic and international shipment labels with postage. For eVS account holders, use USPS eVS API.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'options'     => array(
					'new_api' => __( 'USPS API 3.0', 'wf-usps-woocommerce-shipping' ),
					'old_api'              => __( 'USPS eVS', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'integration_mode' => array(
				'title' => __( 'API Environment', 'wf-usps-woocommerce-shipping' ),
				'type' => 'select',
				'default' => 'LIVE',
				'options' => array(
					'LIVE' => __( 'Production', 'wf-usps-woocommerce-shipping' ),
					'TEST' => __( 'Sandbox', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Switch between Sandbox and Live modes as needed. Sandbox is for testing purposes, while Live is for actual use. Ensure error-free operation by selecting the appropriate mode.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip' => true,
				'class' => 'general_tab_field new_api_field new_api_general',
			),
			'client_id'                                   => array(
				'title'       => __( 'Client ID', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'general_tab_field new_api_field new_api_general',
				'default'     => '',
			),
			'client_secret'                                   => array(
				'title'       => __( 'Client Secret', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'password',
				'class'       => 'general_tab_field new_api_field new_api_general',
				'default'     => '',
			),
			'user_id'                                   => array(
				'title'       => __( 'User ID', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'general_tab_field old_api_field',
				'placeholder' => $this->default_user_id,
			),
			'password'                                   => array(
				'title'       => __( 'Password', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'password',
				'class'       => 'general_tab_field old_api_field',

			),

			'origin'                                    => array(
				'title'       => __( 'Origin Postcode', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Enter the shipper postcode.', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'desc_tip'    => true,
				'class'       => 'general_tab_field',
			),
			'debug_mode'                                => array(
				'title'       => __( 'Debug Mode', 'wf-usps-woocommerce-shipping' ),
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'default'     => 'no',
				'class'       => 'general_tab_field',
				'description' => __( 'Enabling debug mode will let you troubleshoot the plugin, Request/Response information would be available in the browser console.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'test_mode'                                 => array(
				'title'       => __( 'Integration Mode', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'live',
				'class'       => 'general_tab_field old_api_field',
				'description' => __( 'Test Staging generates test labels in USPS staging servers, while Production Staging generates test labels in USPS production servers. Both stages return a label but do not generate or send a Shipping Services file to eVS.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'options'     => array(
					'enable_certify'    => __( 'Enable (Production Staging)', 'wf-usps-woocommerce-shipping' ),
					'enable_no_certify' => __( 'Enable (Test Staging)', 'wf-usps-woocommerce-shipping' ),
					'live'              => __( 'Live', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'elex_usps_insurance_contents'              => array(
				'title'       => __( 'Insurance', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'options'     => array(
					'optional' => __( 'Customer Choice', 'wf-usps-woocommerce-shipping' ),
					'yes'      => __( 'Mandatory', 'wf-usps-woocommerce-shipping' ),
					'no'       => __( 'No Insurance', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => esc_attr( "Selecting the 'Mandatory' option applies insurance to all orders. If 'Customer choice' is chosen, customers will have the option to opt-in or opt-out of insurance during checkout (as a checkout field). Choose 'No insurance' if you prefer orders not to be insured.", 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'class'       => 'general_tab_field old_api_field',
			),
			'mediamail_restriction'                     => array(
				'title'             => __( 'Allow Media Mail', 'wf-usps-woocommerce-shipping' ),
				'type'              => 'multiselect',
				'class'             => 'chosen_select general_tab_field',
				'css'               => 'width: 450px;',
				'default'           => '',
				'description'       => __( 'Select the shipping classes for which you want to include Media Mail Rate.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'          => true,
				'options'           => $shipping_classes,
				'custom_attributes' => array(
					'data-placeholder' => __( 'No restrictions', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'title'                                     => array(
				'title'       => __( 'Method Title', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Please specify the service name, which will be displayed on the cart/checkout page if the cheapest rate is enabled or if a fallback rate is available.', 'wf-usps-woocommerce-shipping' ),
				'default'     => __( 'USPS', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'class'       => 'rates_tab_field',
			),
			'availability'                              => array(
				'title'   => __( 'Method Available to', 'wf-usps-woocommerce-shipping' ),
				'type'    => 'select',
				'css'     => 'padding: 0px;',
				'default' => 'all',
				'class'   => 'rates_tab_field',
				'options' => array(
					'all'      => __( 'All Countries', 'wf-usps-woocommerce-shipping' ),
					'specific' => __( 'Specific Countries', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'countries'                                 => array(
				'title'   => __( 'Specific Countries', 'wf-usps-woocommerce-shipping' ),
				'type'    => 'multiselect',
				'class'   => 'chosen_select rates_tab_field',
				'css'     => 'width: 450px;',
				'default' => '',
				'options' => $woocommerce->countries->get_allowed_countries(),
			),
			'enable_haszip'                             => array(
				'title'       => __( 'Show Rates', 'wf-usps-woocommerce-shipping' ),
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'options'     => array(
					'no'  => __( 'Whenever available', 'wf-usps-woocommerce-shipping' ),
					'yes' => __( 'When destination zip is available.', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => esc_attr( 'If the chosen option is enabled, no rates will be displayed until a destination ZIP/Post code is entered on the cart page. To view available shipping options, click \'Calculate Shipping\' on the cart page and enter your ZIP code.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'class'       => 'rates_tab_field old_api_rates',
			),
			'shippingrates'                             => array(
				'title'       => __( 'Shipping Rates', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'css'         => 'padding: 0px;',
				'class'       => 'rates_tab_field old_api_rates',

				'default'     => 'ONLINE',
				'options'     => array(
					'ONLINE' => __( 'Use Click-N-Ship Rates', 'wf-usps-woocommerce-shipping' ),
					'ALL'    => __( 'Use OFFLINE rates', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Select the rates to display to your customers. Click-N-Ship (ONLINE) rates are typically lower than OFFLINE rates.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'estimated_title'                           => array(
				'title' => __( 'Estimated Delivery Date Settings', 'wf-usps-woocommerce-shipping' ),
				'type'  => 'title',
				'class' => 'rates_tab_field',
			),
			'usps_est_delivery'                         => array(
				'title'       => __( 'Estimated Delivery Date', 'wf-usps-woocommerce-shipping' ),
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'default'     => 'no',
				'description' => __( 'Enabling this option will display the estimated delivery date for each USPS service on the cart and checkout page.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'class'       => 'rates_tab_field',
			),
			'usps_working_days'                         => array(
				'title'       => __( 'Working Days', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'multiselect',
				'class'       => 'chosen_select  rates_tab_field',
				'description' => __( 'Set up your regular working days to calculate the estimated delivery date. Shipments are scheduled exclusively on these working days.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'options'     => array(
					'Sun' => 'Sunday',
					'Mon' => 'Monday',
					'Tue' => 'Tuesday',
					'Wed' => 'Wednesday',
					'Thu' => 'Thursday',
					'Fri' => 'Friday',
					'Sat' => 'Saturday',
				),
			),
			'usps_cut_off_time'                         => array(
				'title'       => __( 'Cut-off time', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'time',
				'class'       => 'rates_tab_field',
				'description' => esc_attr( 'Set your shipment\'s cut-off time. Orders placed after this time will be shipped on the next working day, with the estimated delivery date calculated accordingly.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'usps_lead_time'                         => array(
				'title'       => __( 'Lead Time', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'number',
				'class'       => 'rates_tab_field',
				'description' => __( 'Define the lead time for your shipment, with a maximum of 30 days. The estimated delivery date will be adjusted accordingly.', 'wf-usps-woocommerce-shipping' ),
				'placeholder' => 'Days',
				'desc_tip'    => true,
			),
			'product_page_shipping_calculator_title'    => array(
				'title' => __( 'Shipping Calculator', 'wf-usps-woocommerce-shipping' ),
				'type'  => 'title',
				'class' => 'rates_tab_field',
			),
			'product_page_shipping_calculator_position' => array(
				'title'       => __( 'Display on Product Page', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'none',
				'class'       => 'rates_tab_field',
				'options'     => array(
					'none'   => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'after'  => __( 'After add to cart button', 'wf-usps-woocommerce-shipping' ),
					'before' => __( 'Before add to cart button', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => esc_attr( 'Choose where to display the shipping calculator on the product page. If you prefer not to display it, select \'None\'.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'product_page_shipping_calculator_customize_header' => array(
				'title'       => __( 'Customize Header Text', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => 'Check Shipping Rates',
				'class'       => 'rates_tab_field',
				'description' => __( 'This setting allows you to customize the title for the shipping calculator, which is visible to users on the product page.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'extraService'                                     => array(
				'title'       => __( 'Extra Services:', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'title',
				'class'       => 'rates_tab_field new_api_rates',
			),
			'extra_label_delivery'                                   => array(
				'title'       => __( 'USPS Label Delivery Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
			),
			'extra_tracking_electronic'                                   => array(
				'title'       => __( 'USPS Tracking Electronic ', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
			),
			'extra_sunday_delivery'                                   => array(
				'title'       => __( 'Sunday Delivery', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
			),
			'extra_tracking'                  => array(
				'title'       => __( 'Tracking Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
				'options'     => array(
					'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'480' => __( 'Tracking Plus 6 months', 'wf-usps-woocommerce-shipping' ),
					'481'  => __( 'Tracking Plus 1 year', 'wf-usps-woocommerce-shipping' ),
					'482'  => __( 'Tracking Plus 3 year', 'wf-usps-woocommerce-shipping' ),
					'483'  => __( 'Tracking Plus 5 year', 'wf-usps-woocommerce-shipping' ),
					'484'  => __( 'Tracking Plus 7 year', 'wf-usps-woocommerce-shipping' ),
					'485'  => __( 'Tracking Plus 10 year', 'wf-usps-woocommerce-shipping' ),
					'486'  => __( 'Tracking Plus Signature 3 year', 'wf-usps-woocommerce-shipping' ),
					'487'  => __( 'Tracking Plus Signature 5 year', 'wf-usps-woocommerce-shipping' ),
					'488'  => __( 'Tracking Plus Signature 7 year', 'wf-usps-woocommerce-shipping' ),
					'489'  => __( 'Tracking Plus Signature 10 year', 'wf-usps-woocommerce-shipping' ),

				),
			),
			'extra_certified'                  => array(
				'title'       => __( 'Certified Mail Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
				'options'     => array(
					'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'910' => __( 'Certified Mail', 'wf-usps-woocommerce-shipping' ),
					'911'  => __( 'Certified Mail Restricted Delivery', 'wf-usps-woocommerce-shipping' ),
					'912'  => __( 'Certified Mail Adult Signature Required', 'wf-usps-woocommerce-shipping' ),

				),
			),
			'extra_sign'                  => array(
				'title'       => __( 'Signature Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
				'options'     => array(
					'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'921' => __( 'Signature Confirmation', 'wf-usps-woocommerce-shipping' ),
					'922'  => __( 'Adult Signature Required', 'wf-usps-woocommerce-shipping' ),
					'923'  => __( 'Adult Signature Required Delivery', 'wf-usps-woocommerce-shipping' ),
					'924'  => __( 'Signature Confirmation Restricted Delivery', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'extra_insurance'                  => array(
				'title'       => __( 'Insurance Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
				'options'     => array(
					'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'930' => __( 'Insurance', 'wf-usps-woocommerce-shipping' ),
					'934'  => __( 'Insurance Restricted Delivery', 'wf-usps-woocommerce-shipping' ),


				),
			),
			'extra_return_receipt'                  => array(
				'title'       => __( 'Return Receipt Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'rates_tab_field new_api_rates',
				'options'     => array(
					'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
					'955' => __( 'Return Receipt', 'wf-usps-woocommerce-shipping' ),
					'957'  => __( 'Return Receipt Electronic', 'wf-usps-woocommerce-shipping' ),

				),
			),
			'rates'                                     => array(
				'title'       => __( 'Rates API Settings:', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'title',
				'description' => __( 'These settings dictate the rates offered to your customers.', 'wf-usps-woocommerce-shipping' ),
				'class'       => 'rates_tab_field ',
			),
			'enable_standard_services'                  => array(
				'title'       => __( 'Standard API Services', 'wf-usps-woocommerce-shipping' ),
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'default'     => 'yes',
				'class'       => 'rates_tab_field old_api_rates',
				'description' => __( 'Activate this option to exclusively utilize non-flat rate USPS services.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'disable_commercial_rates'                  => array(
				'title'       => __( 'Rates Preference', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'yes',
				'class'       => 'rates_tab_field',
				'options'     => array(
					'yes' => __( 'Only Retail Rates', 'wf-usps-woocommerce-shipping' ),
					'no'  => __( 'Commercial Rates', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => esc_attr( 'To display only Retail Rates to customers, select \'Only Retail Rates\'. To show Commercial Rates when available for the shipping service, choose \'Commercial Rates\'. In the absence of Commercial Rates for the shipping service, Retail Rates will be displayed.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'fallback'                                  => array(
				'title'       => __( 'Fallback', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'If USPS returns no matching rates, offer this amount for shipping so that the user can still checkout. Leave blank to disable.', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'rates_tab_field',
				'desc_tip'    => true,
			),
			'offer_rates'                               => array(
				'title'       => __( 'Offer Rates', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'css'         => 'padding: 0px;',
				'description' => '',
				'class'       => 'rates_tab_field',
				'default'     => 'all',
				'options'     => array(
					'all'      => __( 'Offer the customer all returned rates', 'wf-usps-woocommerce-shipping' ),
					'cheapest' => __( 'Offer the customer the cheapest rate only', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'priority_flat_rate'                         => array(
				'title'       => __( 'Prioritize Flat Rate', 'wf-usps-woocommerce-shipping' ),
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'default'     => 'no',
				'class'       => 'rates_tab_field',
			),
			'services'                                  => array(
				'type'  => 'services',
				'class' => 'rates_tab_field old_api_rates',
			),
			'auth_services' => array(
				'type' => 'auth_services',
				'class' => 'rates_tab_field new_api_rates',
			),
			'standard_rates'                            => array(
				'title' => __( 'Packing:', 'wf-usps-woocommerce-shipping' ),
				'type'  => 'title',
				'class' => 'package_tab_field',
			),
			
			'packing_method'                            => array(
				'title'             => __( 'Parcel Packing', 'wf-usps-woocommerce-shipping' ),
				'type'              => 'select',
				'default'           => '',
				'class'             => 'packing_method package_tab_field',
				'options'           => array(
					'per_item'             => __( 'Default: Pack items individually', 'wf-usps-woocommerce-shipping' ),
					'box_packing'          => __( 'Recommended: Pack into boxes with weights and dimensions', 'wf-usps-woocommerce-shipping' ),
					'weight_based'         => __( 'Weight based: Regular sized items (< 12 inches) are Grouped.', 'wf-usps-woocommerce-shipping' ),
					'weight_based_improve' => __( 'Weight based (improved)', 'wf-usps-woocommerce-shipping' ),
				),
				'custom_attributes' => array( 'onchange' => 'wf_load_packing_method_options();' ),
			),
			'box_max_weight'                            => array(
				'title'       => __( 'Max Package Weight', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => '10',
				'class'       => 'weight_based_new_option package_tab_field',
				'desc_tip'    => true,
				'description' => __( 'Maximum weight allowed for single box.', 'wf-usps-woocommerce-shipping' ),
			),
			'weight_packing_process'                    => array(
				'title'       => __( 'Packing Process', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => '',
				'class'       => 'weight_based_new_option package_tab_field',
				'options'     => array(
					'pack_descending' => __( 'Pack heavier items first', 'wf-usps-woocommerce-shipping' ),
					'pack_ascending'  => __( 'Pack lighter items first.', 'wf-usps-woocommerce-shipping' ),
					'pack_simple'     => __( 'Pack purely divided by weight.', 'wf-usps-woocommerce-shipping' ),
				),
				'desc_tip'    => true,
				'description' => __( 'Select your packing order.', 'wf-usps-woocommerce-shipping' ),
			),
			'unpacked_item_handling'                    => array(
				'title'       => __( 'Unpacked items', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'description' => '',
				'default'     => 'all',
				'class'       => 'package_tab_field',
				'options'     => array(
					''         => __( 'Get a quote for the unpacked items by itself', 'wf-usps-woocommerce-shipping' ),
					'ingore'   => __( 'Ignore the items - do not quote', 'wf-usps-woocommerce-shipping' ),
					'fallback' => __( 'Use the fallback price', 'wf-usps-woocommerce-shipping' ),
					'abort'    => __( 'Abort - do not return any quotes for the standard services', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'boxes'                                     => array(
				'type'  => 'box_packing',
				'class' => 'package_tab_field',
			),
			'api_label'                                 => array(
				'title'       => __( 'Label API Settings:', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'title',
				'class'       => 'label_tab_field',
			),



			'disblePrintLabel'                          => array(
				'title'       => __( 'Shipping Label', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'no',
				'class'       => 'label_tab_field',
				'options'     => array(
					'no'  => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
					'yes' => __( 'Disable', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'hide_postage'                                   => array(
				'title'       => __( 'Hide Postage on Labels', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'class'       => 'label_tab_field new_api_label',
			),
			'hide_maildate'                                   => array(
				'title'       => __( 'Hide Mail Date on Labels', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable', 'wf-usps-woocommerce-shipping' ),
				'default'     => 'no',
				'class'       => 'label_tab_field new_api_label',
			),
			'importers_reference_number'                => array(
				'title'       => __( 'Importers Reference Number', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'If you have a VAT reference number or IOSS, enter it here. When filled, VAT details will be transmitted to customs and displayed on the labels.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'placeholder' => 'Importers Reference Number',
				'class'       => 'label_tab_field old_api_label',
			),
			'importers_telephone_number'                => array(
				'title'       => __( 'Importers Phone Number', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Enter the 10 digit phone number. ', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'placeholder' => 'Importers Phone Number',
				'class'       => 'label_tab_field old_api_label',
			),
			'importers_refernce_type'          => array(
				'title'       => __( 'Importer Reference Type', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field new_api_label',
				'default'     => 'VAT_NUMBER',
				'options'     => array(
					'TAX_CODE'    => __( 'TAX CODE', 'wf-usps-woocommerce-shipping' ),
					'VAT_NUMBER'   => __( 'VAT NUMBER', 'wf-usps-woocommerce-shipping' ),
					'IMPORTER_CODE' => __( 'IMPORTER CODE', 'wf-usps-woocommerce-shipping' ),

				),
			),
			'importers_reference_auth'                => array(
				'title'       => __( 'Importers Reference', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'placeholder' => 'Importers Reference Number',
				'class'       => 'label_tab_field new_api_label',
			),
			'importers_phone_number_auth'                => array(
				'title'       => __( 'Importers Phone Number', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Enter the 10 digit phone number. ', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'placeholder' => 'Importers phone Number',
				'class'       => 'label_tab_field new_api_label',
			),
			'defaultPrintService'                       => array(
				'title'       => __( 'Default Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field old_api_label',
				'default'     => 'PRIORITY',
				'options'     => array(
					'PRIORITY'             => __( 'Priority', 'wf-usps-woocommerce-shipping' ),
					'PRIORITY EXPRESS'     => __( 'Priority Mail Express', 'wf-usps-woocommerce-shipping' ),
					'GROUND ADVANTAGE'          => __( 'USPS Ground Advantage', 'wf-usps-woocommerce-shipping' ),
					'MEDIA'                => __( 'Media Mail', 'wf-usps-woocommerce-shipping' ),
					'LIBRARY'              => __( 'Library Mail', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Specify the default service for printing labels. If the order is placed using a third-party shipping method, the selected service will be automatically chosen as the default option for label printing.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'defaultPrintInternationalService'          => array(
				'title'       => __( 'Default International Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field old_api_label',
				'default'     => 'ExpressMailIntl',
				'options'     => array(
					'ExpressMailIntl'    => __( 'Priority Mail Express International', 'wf-usps-woocommerce-shipping' ),
					'PriorityMailIntl'   => __( 'Priority Mail International', 'wf-usps-woocommerce-shipping' ),
					'FirstClassMailIntl' => __( 'First-Class Mail&#0174; International', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Specify the default service for printing labels. If the order is placed using a third-party shipping method, the selected service will be automatically chosen as the default option for label printing.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'authDefaultPrintService'                       => array(
				'title'       => __( 'Default Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field new_api_label',
				'default'     => 'PRIORITY',
				'options'     => array(
					'DPXX0XXXX'             => __( 'Priority', 'wf-usps-woocommerce-shipping' ),
					'DEXX0XXXX'     => __( 'Priority Mail Express', 'wf-usps-woocommerce-shipping' ),
					'DUXP0XXXX'          => __( 'USPS Ground Advantage', 'wf-usps-woocommerce-shipping' ),
					'DMXX0XXX5'                => __( 'Media Mail', 'wf-usps-woocommerce-shipping' ),
					'DLXX0XXX5'              => __( 'Library Mail', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Specify the default service for printing labels. If the order is placed using a third-party shipping method, the selected service will be automatically chosen as the default option for label printing.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'authDefaultPrintInternationalService'          => array(
				'title'       => __( 'Default International Service', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field new_api_label',
				'default'     => 'ExpressMailIntl',
				'options'     => array(
					'IEXX0XXXX'    => __( 'Priority Mail Express International', 'wf-usps-woocommerce-shipping' ),
					'IPXX0XXXX'   => __( 'Priority Mail International', 'wf-usps-woocommerce-shipping' ),
					'IFXP0XXXX' => __( 'First-Class Mail&#0174; International', 'wf-usps-woocommerce-shipping' ),

				),
				'description' => __( 'Specify the default service for printing labels. If the order is placed using a third-party shipping method, the selected service will be automatically chosen as the default option for label printing.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'printLabelSize'                            => array(
				'title'    => __( 'Print Label Size', 'wf-usps-woocommerce-shipping' ),
				'type'     => 'select',
				'css'      => 'padding: 0px;',
				'class'    => 'label_tab_field old_api_label',
				'default'  => 'yes',
				'options'  => array(
					'Default'   => __( 'Default', 'wf-usps-woocommerce-shipping' ),
					'Compact'   => __( 'Compact', 'wf-usps-woocommerce-shipping' ),
					'4X6LABEL'  => __( '4X6LABEL', 'wf-usps-woocommerce-shipping' ),
					'4X6LABELL' => __( '4X6LABELL', 'wf-usps-woocommerce-shipping' ),
					'4X6LABELP' => __( '4X6LABELP', 'wf-usps-woocommerce-shipping' ),
				),
				'desc_tip' => __( 'Select an option to specify the label size. You can choose default, compact or select particular label size option.', 'wf-usps-woocommerce-shipping' ),
			),
			'printLabelType'                            => array(
				'title'       => __( 'Print Label Type', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'css'         => 'padding: 0px;',
				'default'     => 'yes',
				'class'       => 'label_tab_field old_api_label',
				'options'     => array(
					'PDF' => __( 'PDF', 'wf-usps-woocommerce-shipping' ),
					'TIFF' => __( 'TIFF', 'wf-usps-woocommerce-shipping' ),
				),
				'description' => __( 'Set print label file type.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
			),
			'auth_printLabelSize'                            => array(
				'title'    => __( 'Label Size', 'wf-usps-woocommerce-shipping' ),
				'type'     => 'select',
				'class'    => 'label_tab_field new_api_label',
				'default'  => 'yes',
				'options'  => array(
					'4X5LABEL'   => __( '4X5LABEL', 'wf-usps-woocommerce-shipping' ),
					'4X6LABEL'   => __( '4X6LABEL', 'wf-usps-woocommerce-shipping' ),
					'3X5FMB'  => __( '3X5FMB', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'auth_printLabelType'                            => array(
				'title'       => __( 'Label File Format', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'yes',
				'class'       => 'label_tab_field new_api_label',
				'options'     => array(
					'PDF' => __( 'PDF', 'wf-usps-woocommerce-shipping' ),
					'TIF' => __( 'TIF', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'extra_services'                            => array(
				'title'       => __( 'Extra Services', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'class'       => 'label_tab_field old_api_label',
				'description' => __( 'Please go through our <a href="https://elextensions.com/documentation/#elex-usps" target="_blank">documentation</a> to see which extra services we support.', 'wf-usps-woocommerce-shipping' ),
				'css'         => 'width: 450px;',
				'default'     => '',
				'options'     => $extra_services,
			),
			'processingCategory'                         => array(
				'title'       => __( 'Processing Category', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'enable',
				'class'       => 'label_tab_field new_api_label',
				'description' => __( 'USPS classifies parcels into three categories based on physical dimensions: machinable, irregular, or nonmachinable parcels. Please select the appropriate category for your parcel.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => true,
				'options'     => array(
					'MACHINABLE' => __( 'MACHINABLE', 'wf-usps-woocommerce-shipping' ),
					'NON_MACHINABLE' => __( 'NON MACHINABLE', 'wf-usps-woocommerce-shipping' ),
					'IRREGULAR' => __( 'IRREGULAR', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'hold_for_manifest'                         => array(
				'title'       => __( 'Hold For Manifest', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'enable',
				'class'       => 'label_tab_field',
				'options'     => array(
					'N' => __( 'No', 'wf-usps-woocommerce-shipping' ),

					'Y' => __( 'Yes', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'accountType'                                => array(
				'title'       => __( 'Account Type', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'select',
				'default'     => 'enable',
				'class'       => 'label_tab_field new_api_label',
				'options'     => array(
					'EPS' => __( 'EPS', 'wf-usps-woocommerce-shipping' ),
					'PERMIT' => __( 'PERMIT', 'wf-usps-woocommerce-shipping' ),
				),
			),
			'accountNumber'                                => array(
				'title'       => __( 'Account Number', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'label_tab_field new_api_label',
				'default'     => '',
			),
			'accountcrid'                                => array(
				'title'       => __( 'CRID', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'label_tab_field new_api_label',
				'default'     => '',
			),
			'accountmid'                                => array(
				'title'       => __( 'MID', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'label_tab_field new_api_label',
				'default'     => '',
			),
			'accountmanifest'                                => array(
				'title'       => __( 'Manifest MID', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'class'       => 'label_tab_field new_api_label',
				'default'     => '',
			),
			'senderName'                                => array(
				'title'       => __( 'Sender Name', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Name to be printed in the shipping label. To successfully create a label for International Shipping both First and Last Name are Mandatory. Separate names with Space.', 'wf-usps-woocommerce-shipping' ),
				'class'       => 'label_tab_field',
				'default'     => '',
				'desc_tip'    => true,
			),
			'senderCompanyName'                         => array(
				'title'       => __( 'Sender Company Name', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Company Name to be printed in the shipping label <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'class'       => 'label_tab_field',
				'default'     => '',
				'desc_tip'    => true,
			),
			'senderAddressLine1'                        => array(
				'title'       => __( 'Sender Address Line1', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Address Line1 to be printed in the shipping label <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			),
			'senderAddressLine2'                        => array(
				'title'       => __( 'Sender Address Line2', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Address Line2 to be printed in the shipping label <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			),
			'senderCity'                                => array(
				'title'       => __( 'Sender City', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'City to be printed in the shipping label <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			),
			'senderState'                               => array(
				'title'       => __( 'Sender State', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'State short code (Eg: CA) to be printed in the shipping label. <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			),
			'senderEmail'                               => array(
				'title'       => __( 'Sender Email', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'email',
				'description' => __( 'Enter Sender Email <strong>[ to trigger email notifications while creating Shipping Label. Optional Field. ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			),
			'senderPhone'                               => array(
				'title'       => __( 'Sender Phone', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Sender Phone <strong>[ Required for Print Label ]</strong>', 'wf-usps-woocommerce-shipping' ),
				'default'     => '',
				'class'       => 'label_tab_field',
				'desc_tip'    => true,
			), // WF Shipping Label: New fields - END.

			'advanced_options'                          => array(
				'title' => __( 'Advanced Options', 'wf-usps-woocommerce-shipping' ),
				'type'  => 'title',
				'class' => 'label_tab_field',
			),
			'customs_content_type'                      => array(
				'title'   => __( 'Customs Content Type', 'wf-usps-woocommerce-shipping' ),
				'type'    => 'select',
				'class'   => 'label_tab_field old_api_label',
				'default' => 'DOCUMENTS',
				'options' => array(
					'MERCHANDISE'    => 'MERCHANDISE',
					'GIFT'           => 'GIFT',
					'DOCUMENTS'      => 'DOCUMENTS',
					'SAMPLE'         => 'SAMPLE',
					'RETURN'         => 'RETURN',
					'HUMANITARIAN'   => 'HUMANITARIAN',
					'DANGEROUSGOODS' => 'DANGEROUSGOODS',
				),
			),
			'customs_content_type_auth'                      => array(
				'title'   => __( 'Customs Content Type', 'wf-usps-woocommerce-shipping' ),
				'type'    => 'select',
				'class'   => 'label_tab_field new_api_label',
				'default' => 'DOCUMENTS',
				'options' => array(
					'MERCHANDISE'    => 'MERCHANDISE',
					'GIFT'           => 'GIFT',
					'DOCUMENT'      => 'DOCUMENT',
					'COMMERCIAL_SAMPLE'         => 'COMMERCIAL SAMPLE',
					'RETURNED_GOODS'         => 'RETURNED GOODS',
					'HUMANITARIAN_DONATIONS' => 'HUMANITARIAN DONATIONS',
					'DANGEROUS_GOODS' => 'DANGEROUS GOODS',
					'CREMATED_REMAINS' => 'CREMATED REMAINS',
					'NON_NEGOTIABLE_DOCUMENT' => 'NON NEGOTIABLE DOCUMENT',
					'MEDICAL_SUPPLIES' => 'MEDICAL SUPPLIES',
					'PHARMACEUTICALS' => 'PHARMACEUTICALS',
					'OTHER'   => 'OTHER',


				),
			),
			'sender_AESITN'                               => array(
				'title'       => __( 'AESITN', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => '',
				'class'       => 'label_tab_field new_api_label',
			),
			'sender_invoice'                               => array(
				'title'       => __( 'Invoive Number (optional)', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => '',
				'class'       => 'label_tab_field new_api_label',
			),
			'sender_license'                               => array(
				'title'       => __( 'License Number (optional)', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => '',
				'class'       => 'label_tab_field new_api_label',
			),
			'sender_certificate'                               => array(
				'title'       => __( 'Certificate Number (optional)', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'default'     => '',
				'class'       => 'label_tab_field new_api_label',
			),

			'custom_message'                            => array(
				'title'       => __( 'Custom Shipment Message', 'wf-usps-woocommerce-shipping' ),
				'type'        => 'text',
				'description' => __( 'Define your own shipment message. Use the place holder tags [ID], [SERVICE] and [DATE] for Shipment Id, Shipment Service and Shipment Date respectively. Leave it empty for default message.<br>', 'wf-usps-woocommerce-shipping' ),
				'css'         => 'width:900px',
				'placeholder' => 'Your order was shipped on [DATE] via [SERVICE]. To track shipment, please follow the link of shipment ID(s) [ID]',
				'desc_tip'    => true,
				'class'       => 'label_tab_field',
			),
			'licence'                                   => array(
				'type' => 'activate_box',
			),
		);

		$activated_plugins = (array) get_option( 'active_plugins' );
		if ( is_multisite() ) {
			$activated_plugins = array_merge( $activated_plugins, get_site_option( 'active_sitewide_plugins' ), array() );
		}
		if ( in_array( 'elex-usps-for-woocommerce-bulk-printing-labels-addon/elex-usps-for-woocommerce-bulk-printing-labels-addon.php', $activated_plugins ) ||
		( array_key_exists( 'elex-usps-for-woocommerce-bulk-printing-labels-addon/elex-usps-for-woocommerce-bulk-printing-labels-addon.php', $activated_plugins ) ) ) {
			$bulk_printing_add_on_fields = array(
				'addon_bulk_printing_title'       => array(
					'title'       => __( 'ELEX USPS Bulk Label Printing Add-On Settings', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'title',
					'class'       => 'general_tab_field',
					'description' => __( 'Get your credentials by logging in to <a href="https://developer.ilovepdf.com/login" target="_blank">iLovePDF site</a>. Free subscription allows 250 files to be downloaded per month. For higher plans checkout their <a href="https://developer.ilovepdf.com/pricing" target="_blank">pricing page</a>.', 'wf-usps-woocommerce-shipping' ),
				),
				'addon_bulk_printing_project_key' => array(
					'title'       => __( 'Project Key', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'text',
					'class'       => 'general_tab_field',
					'description' => __( 'Enter the Project Key you received from iLovePDF\'s project page.', 'wf-usps-woocommerce-shipping' ),
					'desc_tip'    => true,
				),
				'addon_bulk_printing_secret_key'  => array(
					'title'       => __( 'Secret Key', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'text',
					'class'       => 'general_tab_field',
					'description' => __( 'Enter the Secret Key you received from iLovePDF\'s project page.', 'wf-usps-woocommerce-shipping' ),
					'desc_tip'    => true,
				),
			);
			$this->form_fields           = array_merge( $this->form_fields, $bulk_printing_add_on_fields );
		}
			/** 
			 * Fire a filter hook for shipping setting form fields
			 *
			 * @since 2002
			 */
		$this->form_fields = apply_filters( 'elex_usps_shipping_settings_form_fields', $this->form_fields );
	}

	public function test_user_id() {
		require_once 'class-elex-api-request.php';
		$request_object = new ELEX_Shipping_API_Request();
	
	
		if ( ( ! ( isset( $_POST ) && isset( $_POST['_elex_ajax_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_elex_ajax_nonce'] ) ), '_elex_usps_shipping_ajax_nonce' ) ) ) ) {
			
			return;
			
		}
	
	
		if ( ! ( isset( $_POST['woocommerce_wf_shipping_usps_api_mode'] ) ) ) {
			return;
		}
		if ( 'old_api' === sanitize_text_field( wp_unslash( $_POST['woocommerce_wf_shipping_usps_api_mode'] ) ) ) {
			$request_object->Elex_USPS_evs_test_request();
		} else {
			$request_object->Elex_USPS_Auth_test_request();
		}


		
	}

	/**
	 * Get Parsed XML response
	 *
	 * @param  string $xml
	 * @return string|bool
	 */
	protected function get_parsed_xml( $xml ) {
		if ( ! class_exists( 'Wf_Safe_DOMDocument' ) ) {
			include_once  'class-wf-safe-domdocument.php';
		}

		libxml_use_internal_errors( true );

		$dom     = new Wf_Safe_DOMDocument();
		$success = $dom->loadXML( $xml );

		if ( ! $success ) {
			if ( $this->debug ) {
				trigger_error( 'wpcom_safe_simplexml_load_string(): Error loading XML string', E_USER_WARNING );
			}
			return false;
		}

		if ( isset( $dom->doctype ) ) {
			if ( $this->debug ) {
				trigger_error( 'wpcom_safe_simplexml_import_dom(): Unsafe DOCTYPE Detected', E_USER_WARNING );
			}
			return false;
		}

		return simplexml_import_dom( $dom, 'SimpleXMLElement' );
	}

	/**
	 * Calculate_shipping function.

	 * @param mixed $package
	 * @return void
	 */
	public function calculate_shipping( $package = array() ) {
		require_once 'class-elex-api-request.php';
		$request_object = new ELEX_Shipping_API_Request();
	
		if ( ! ( isset( $this->api_mode ) ) ) {
			return;
		}
		if ( 'old_api' === sanitize_text_field( $this->api_mode ) ) {
			$found_rates_evs = $request_object->Elex_USPS_evs_Calculate_shipping( $package );
			if ( is_array( $found_rates_evs ) ) {
				if ( 'all' == $this->offer_rates ) {
					uasort( $found_rates_evs, array( $this, 'sort_rates' ) );
	
					foreach ( $found_rates_evs as $key => $rate ) {
					
						$this->add_rate( $rate );
	
					}
				} else {
	
					$cheapest_rate = '';
	
					foreach ( $found_rates_evs as $key => $rate ) {
						if ( ! $cheapest_rate || $cheapest_rate['cost'] > $rate['cost'] ) {
							$cheapest_rate = $rate;
						}
					}
	
					$cheapest_rate['label'] = $this->title;
	
					$this->add_rate( $cheapest_rate );
				} 
			}       
		} else {
			$auth_found_rates = $request_object->Elex_USPS_Auth_Calculate_shipping( $package );
			if ( is_array( $auth_found_rates ) ) {
				if ( 'all' == $this->offer_rates ) {
					uasort( $auth_found_rates, array( $this, 'sort_rates' ) );
	
					foreach ( $auth_found_rates as $key => $rate ) {
						$this->add_rate( $rate );
					}
				} else {
	
					$cheapest_rate = '';
	
					foreach ( $auth_found_rates as $key => $rate ) {
						if ( ! $cheapest_rate || $cheapest_rate['cost'] > $rate['cost'] ) {
							$cheapest_rate = $rate;
						}
					}
	
					$cheapest_rate['label'] = $this->title;
	
					$this->add_rate( $cheapest_rate );
				} 
			}       
		}
		
	}


	protected function handling_first_class_and_media_mail_services( $code, $postage_service, $package ) {
		switch ( $code ) {
				// Handle first class - there are multiple rates with CLASSID 0 rates and we need to handle size restrictions because the USPS API doesn't do this.
			case '0':
				$service_name = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'MailService'} ) );
				
				/** 
			 * Fire a filter hook to check whether first class rate is disabled
			 *
			 * @since 2002
			 * @param $service_name
			 */
				if ( apply_filters( 'usps_disable_first_class_rate_' . sanitize_title( $service_name ), false ) ) {
					return 0;
				}

				break;
				// Media mail has restrictions - check here
			case '6':
				if ( count( $this->mediamail_restriction ) > 0 ) {
					$invalid = false;

					foreach ( $package['contents'] as $package_item ) {
						if ( ! in_array( $package_item['data']->get_shipping_class_id(), $this->mediamail_restriction ) ) {

							// Checking if product is virutal. If it is,
							// then don't skip media mail.
							$package_item_arr = $package_item['data']->get_data();
							if (
								isset( $package_item_arr['virtual'] ) &&
								'yes' != $package_item_arr['virtual']
							) {
								$invalid = true;
							}
						}
					}

					if ( $invalid ) {
						return 0;
					}
				}
		}
		return 1;
	}

	protected function process_domestic_shipping_rates( $code, $data_parts, $values, $postage_service ) {
		list($package_item_id, $cart_item_qty, $package_length, $package_width, $package_height, $package_weight) = $data_parts;
		switch ( $code ) {
				// Regional rate boxes need additonal checks to deal with USPS's API

				// For USPS Retail Ground service
			case '4':
				$package_girth = ( $package_width + $package_height ) * 2;
				if ( $package_length > 130 || $package_girth > 130 ) {
					return 0;
				}
				break;

			case '47':
				if ( ( $package_length > 10 || $package_width > 7 || $package_height > 4.75 ) && ( $package_length > 12.875 || $package_width > 10.9375 || $package_height > 2.365 ) ) {
					return 0;
				}
				break;
			case '49':
				if ( ( $package_length > 12 || $package_width > 10.25 || $package_height > 5 ) && ( $package_length > 15.875 || $package_width > 14.375 || $package_height > 2.875 ) ) {
					return 0;
				}
				break;
			case '58':
				if ( $package_length > 14.75 || $package_width > 11.75 || $package_height > 11.5 ) {
					return 0;
				}
				break;
			case '53':
				if ( $package_length > 14.75 || $package_width > 11.75 || $package_height > 11.5 ) {
					return 0;
				}
				break;
			case '61':
				if ( 'ONLINE' == $this->settings['shippingrates'] ) {
					if ( 'oz' == $this->weight_unit ) {
						if ( $package_weight > 15.99 ) {
							return 0;
						}
					} else {
						$package_weight_in_oz = wc_get_weight( $package_weight, 'oz', $this->weight_unit );
						if ( $package_weight_in_oz > 15.99 ) {
							return 0;
						}
					}
				}
				break;
			case '78':
				if ( $package_length > 14.75 || $package_width > 11.75 || $package_height > 11.5 ) {
					return 0;
				}
				break;
			case '77':
				if ( $package_length > 14.75 || $package_width > 11.75 || $package_height > 11.5 ) {
					return 0;
				}
				break;
				// Handle first class - there are multiple d0 rates and we need to handle size retrictions because the API doesn't do this for us!
			case '0':
				$first_class_services_settings    = array();
				$first_class_mail_retail_services = $values['services']['0'];
				if ( isset( $this->custom_services['D_FIRST_CLASS'][0] ) ) {
					$first_class_services_settings = $this->custom_services['D_FIRST_CLASS'][0];
				}

				$service_name = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'MailService'} ) );
				if ( 'ONLINE' != $this->settings['shippingrates'] ) {
					if ( strstr( $service_name, 'Postcards' ) ) {
						if ( $package_length > 6 || $package_length < 5 ) {
							return 0;
						}
						if ( $package_width > 4.25 || $package_width < 3.5 ) {
							return 0;
						}
						if ( $package_height > 0.016 || $package_height < 0.007 ) {
							return 0;
						}
					} elseif ( strstr( $service_name, 'Large Envelope' ) ) {
						if ( $package_length > 15 || $package_length < 11.5 ) {
							return 0;
						}
						if ( $package_width > 12 || $package_width < 6 ) {
							return 0;
						}
						if ( $package_height > 0.75 || $package_height < 0.25 ) {
							return 0;
						}
					} elseif ( strstr( $service_name, 'Stamped Letter' ) ) {
						if ( $package_length > 11.5 || $package_length < 5 ) {
							return 0;
						}
						if ( $package_width > 6.125 || $package_width < 3.5 ) {
							return 0;
						}
						if ( $package_height > 0.25 || $package_height < 0.007 ) {
							return 0;
						}
					} elseif ( strstr( $service_name, 'Package Service - Retail' ) ) {
						if ( 'oz' == $this->weight_unit ) {
							if ( $package_weight > 13 ) {
								return 0;
							}
						} else {
							$package_weight_in_oz = wc_get_weight( $package_weight, 'oz', $this->weight_unit );
							if ( $package_weight_in_oz > 13 ) {
								return 0;
							}
						}
					}
				} else {
					return true;
				}
		}
		return 1;
	}

	/**
	 * Prepare_rate function.
	 *
	 * @param mixed $rate_code
	 * @param mixed $rate_id
	 * @param mixed $rate_name
	 * @param mixed $rate_cost
	 * @return void
	 */
	protected function prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost, $code, $delivery = '' ) {
		// Name adjustment
		if ( ! empty( $this->custom_services[ $rate_code ]['name'] ) ) {
			$rate_name = $this->custom_services[ $rate_code ]['name'];
		}

		// Merging
		if ( isset( $this->found_rates[ $rate_id ] ) ) {
			$rate_cost = $rate_cost + $this->found_rates[ $rate_id ]['cost'];
			$packages  = 1 + $this->found_rates[ $rate_id ]['packages'];
		} else {
			$packages = 1;
		}

		// Sort
		if ( isset( $this->custom_services[ $rate_code ]['order'] ) && ! empty( $this->custom_services[ $rate_code ]['order'] ) ) {
			$sort = $this->custom_services[ $rate_code ]['order'];
		} else {
			$sort = 999;
		}

		$this->found_rates[ $rate_id ] = array(
			'id'        => $rate_id,
			'label'     => $rate_name,
			'cost'      => $rate_cost,
			'meta_data' => array(
				'usps_est_delivery_time' => $delivery,
				'Service_ID' => $code,
			),
			'sort'      => $sort,
			'packages'  => $packages,
		);
	}

	/**
	 * Sort_rates function.
	 *
	 * @param mixed $a
	 * @param mixed $b
	 * @return void
	 */
	public function sort_rates( $a, $b ) {
		if ( $a['sort'] == $b['sort'] ) {
			return 0;
		}

		return ( $a['sort'] < $b['sort'] ) ? -1 : 1;
	}

	/**
	 *Get_request function.
	 *
	 * @return void
	 */
	public function get_package_requests( $package, $packing_method = '', $package_for = 'rate' ) {

		$this->package_for = $package_for; //for distinguishing betweeen label and rate, required for skip product hook
		if ( empty( $packing_method ) ) {
			$packing_method = $this->packing_method;
		}
		/** 
			 * Fire a filter hook for custom shipping package
			 *
			 * @since 2002
			 * @param $package
			 */
		$package = apply_filters( 'elex_custom_shipping_packages', $package );
		if ( isset( $package['contents'] ) && ! empty( $package['contents'] ) ) {
			// Choose selected packing
			switch ( $packing_method ) {
				case 'box_packing':
					$requests = $this->box_shipping( $package );
					break;
				case 'weight_based':
					$requests = $this->weight_based_shipping( $package );
					break;
				case 'weight_based_improve':
					$requests = $this->new_weight_based_shipping( $package );
					break;
				case 'per_item':
				default:
					$requests = $this->per_item_shipping( $package );
					break;
			}
		} else {
			//  Compatibility with Multivendor Addon
			$requests = array();
			foreach ( $package as $item ) {
				switch ( $packing_method ) {
					case 'box_packing':
						$requests = array_merge( $requests, $this->box_shipping( $item ) );
						break;
					case 'weight_based':
						$requests = array_merge( $requests, $this->weight_based_shipping( $item ) );
						break;
					case 'weight_based_improve':
						$requests = array_merge( $requests, $this->new_weight_based_shipping( $item ) );
						break;
					case 'per_item':
					default:
						$requests = array_merge( $requests, $this->per_item_shipping( $item ) );
						break;
				}
			}
		}


		return $requests;
	}

	/**
	 * Per_item_shipping function.
	 *
	 * @param mixed $package
	 * @return void
	 */
	protected function per_item_shipping( $package ) {
		global $woocommerce;

		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			$packed_items   = array();
			if ( ! $values['data']->needs_shipping() ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product %d is virtual. Skipping.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				continue;
			}

			/** 
			 * Fire a filter hook for shipping skip product
			 *
			 * @since 2002
			 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'], $this->package_for );
			if ( $skip_product ) {
				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing weight. Using 1lb.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}

				$weight = 1;
			} else {
				$weight = wc_get_weight( $values['data']->get_weight(), 'lbs' );
			}

			$size = 'REGULAR';

			if ( $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( wc_get_dimension( $values['data']->length, 'in' ), wc_get_dimension( $values['data']->height, 'in' ), wc_get_dimension( $values['data']->width, 'in' ) );

				sort( $dimensions );

				if ( max( $dimensions ) > 12 ) {
					$size = 'LARGE';
				}

				$girth = $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];
			} else {
				$dimensions = array( 0, 0, 0 );
				$girth      = 0;
			}
			$weight_in_ounce = ( 'oz' != $this->weight_unit ) ? number_format( wc_get_weight( $weight , 'oz' , $this->weight_unit ) , 2 ) : number_format( $weight , 2 );

			/** 
			 * Fire a filter hook for shipping origin zip
			 *
			 * @since 2002
			 * @param $origin,$package
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );

			if ( $domestic ) {
				$request  = '<Package ID="' . $this->generate_package_id( $item_id, $values['quantity'], $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
				$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</ZipOrigination>' . "\n";
				$request .= '   <ZipDestination>' . strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ) . '</ZipDestination>' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Container />' . "\n";
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= $this->get_estimated_shipping_date();
				$request .= '</Package>' . "\n";
			} else {

				$request  = '<Package ID="' . $this->generate_package_id( $item_id, $values['quantity'], $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= '   <MailType>PACKAGE</MailType>' . "\n";
				$request .= '   <ValueOfContents>' . $values['data']->get_price() . '</ValueOfContents>' . "\n";
				$request .= '   <Country>' . $this->get_country_name( $package['destination']['country'] ) . '</Country>' . "\n";
				$request .= '   <Container>RECTANGULAR</Container>' . "\n";
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</OriginZip>' . "\n";
				$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
				$request .= '</Package>' . "\n";
			}
			$item_data = wc_get_product( $item_id );
			if ( $item_data ) {
				// Front-end price call doesn't need this data
				$var_id = '';
				if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
					$var_id  = $item_data->variation_id;
					$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
				} else {
					$item_id = $item_data->get_id();
				}

				$packed_items[ $item_id ] = array(
					'product_name' => $item_data->get_title(),
					'qty'          => 1,
				);
				if ( $var_id ) {
					$packed_items[ $item_id ]['variation_text'] = $this->wf_get_variation_data_from_variation_id( $item_data->variation_id );
				}
			}

			$package_info = array(
				'items'     => $packed_items,
				'dimension' => array(
					'length' => $dimensions[2],
					'width'  => $dimensions[1],
					'height' => $dimensions[0],
					'weight' => wc_get_weight( $values['data']->get_weight(), $this->weight_unit ),
				),
				'units'     => array(
					'dimension' => 'in',
					'weight'    => $this->weight_unit,
				),
			);

			if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
				// Multivendor Addon Codes  

				$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
				$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
					'seller_id'    => $seller_id,
					'origin'       => $origin,
				);
			} else {
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
				);
			}
		}
		
		return $requests;
	}

	protected function get_estimated_shipping_date() {
		//Estimated day and cut off time.
		// $timezone   = new DateTimeZone( -5 ); // USPS is Working in central time (GMT-05:00)
		$timezone = wp_timezone();
		$h_m_d      = wp_date( 'H i D A', null, $timezone );
		$h_m_d      = explode( ' ', $h_m_d );
		$hour       = $h_m_d[0];
		$min        = $h_m_d[1];
		$day        = $h_m_d[2];
		$date_added = 0;

		if ( isset( $this->settings['usps_working_days'] ) && is_array( $this->settings['usps_working_days'] ) ) {
			while ( ( ! in_array( $day, $this->settings['usps_working_days'] ) ) ) {
				$date_added = ++$date_added;
				$add        = strtotime( wp_date( 'D', null, $timezone ) . $date_added . 'days' );
				$day        = gmdate( 'D', $add );
			}
		}
		if ( 0 == $date_added ) {
			if ( isset( $this->settings['usps_cut_off_time'] ) && is_array( $this->settings['usps_cut_off_time'] ) ) {
				$cut_off_time = explode( ':', $this->settings['usps_cut_off_time'], 2 );
				if ( $hour > $cut_off_time[0] ) {
					$date_added = 1;
				} elseif ( $hour == $cut_off_time[0] ) {
					if ( $min > $cut_off_time[1] ) {
						$date_added = 1;
					}
				}
			}
		}
		if ( 0 != $date_added ) {
			$request_shipdate = '   <ShipDate>' . gmdate( 'd-M-Y', strtotime( wp_date( 'd-M-Y', null, $timezone ) . $date_added . 'days' ) ) . '</ShipDate>' . "\n";
		} else {
			$request_shipdate = '   <ShipDate>' . wp_date( 'd-M-Y', null, $timezone ) . '</ShipDate>' . "\n";
		}
		return $request_shipdate;
	}
	/**
	 * Generate shipping request for weights only
	 *
	 * @param  array $package
	 * @return array
	 */
	protected function weight_based_shipping( $package ) {
		global $woocommerce;
		$requests                  = array();
		$domestic                  = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$total_regular_item_weight = 0;
		$items_lengths_array       = array();
		$items_widths_array        = array();
		$items_heights_array       = array();
		$packed_items              = array();
		// Add requests for larger items
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			if ( ! $values['data']->needs_shipping() ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is virtual. Skipping.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				continue;
			}

			/** 
			 * Fire a filter hook for shipping skip product
			 *
			 * @since 2002
			 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'], $this->package_for );
			if ( $skip_product ) {
				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing weight. Using 1lb.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				$weight = 1;
			} else {
				$weight = wc_get_weight( $values['data']->get_weight(), 'lbs' );
			}

			$dimensions = array( wc_get_dimension( $values['data']->length, 'in' ), wc_get_dimension( $values['data']->height, 'in' ), wc_get_dimension( $values['data']->width, 'in' ) );

			sort( $dimensions );

			if ( max( $dimensions ) <= 12 ) {
				$total_regular_item_weight += ( $weight * $values['quantity'] );
				continue;
			}

			/** 
			 * Fire a filter hook for shipping origin zip
			 *
			 * @since 2002
			 * @param $origin,$package
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			$girth           = $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];
			if ( $domestic ) {
				$request  = '<Package ID="' . $this->generate_package_id( $item_id, $values['quantity'], $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
				$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</ZipOrigination>' . "\n";
				$request .= '   <ZipDestination>' . strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ) . '</ZipDestination>' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
				$request .= '  <Container />' . "\n";
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= $this->get_estimated_shipping_date();
				$request .= '</Package>' . "\n";
			} else {
				$request  = '<Package ID="' . $this->generate_package_id( $item_id, $values['quantity'], $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= '   <MailType>FLATRATE</MailType>' . "\n";
				$request .= '   <ValueOfContents>' . $values['data']->get_price() . '</ValueOfContents>' . "\n";
				$request .= '   <Country>' . $this->get_country_name( $package['destination']['country'] ) . '</Country>' . "\n";
				$request .= '   <Container>RECTANGULAR</Container>' . "\n";
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</OriginZip>' . "\n";
				$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
				$request .= '</Package>' . "\n";
			}
		
	

			// Bigger items
			$item_data = wc_get_product( $item_id );

			if ( $item_data ) {
				// Front-end price call doesn't need this data
				$var_id = '';
				if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
					$var_id  = $item_data->variation_id;
					$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
				} else {
					$item_id = $item_data->get_id();
				}

				$packed_items[ $item_id ] = array(
					'product_name' => $item_data->get_title(),
					'qty'          => $values['quantity'],
				);

				if ( $var_id ) {
					$packed_items[ $item_id ]['variation_text'] = $this->wf_get_variation_data_from_variation_id( $item_data->variation_id );
				}
			}

			$package_info = array(
				'items'     => $packed_items,
				'dimension' => array(
					'length' => $dimensions[2],
					'width'  => $dimensions[1],
					'height' => $dimensions[0],
					'weight' => wc_get_weight( $values['data']->get_weight(), $this->weight_unit ),
				),
				'units'     => array(
					'dimension' => 'in',
					'weight'    => $this->weight_unit,
				),
			);

			if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
				// Multivendor Addon Codes  

				$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
				$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
					'seller_id'    => $seller_id,
					'origin'       => $origin,
				);
			} else {
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
				);
			}
		}

		// Regular package
		if ( $total_regular_item_weight > 0 ) {
			$max_package_weight = ( 'MX' == $domestic || $package['destination']['country'] ) ? 70 : 44;
			$package_weights    = array();
			$full_packages      = floor( $total_regular_item_weight / $max_package_weight );
			for ( $i = 0; $i < $full_packages; $i++ ) {
				$package_weights[] = $max_package_weight;
			}

			if ( $remainder = fmod( $total_regular_item_weight, $max_package_weight ) ) {
				$package_weights[] = $remainder;
			}

			/** 
			 * Fire a filter hook for shipping origin zip
			 *
			 * @since 2002
			 * @param $origin,$package
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			foreach ( $package_weights as $key => $weight ) {
				if ( $domestic ) {
					$request  = '<Package ID="' . $this->generate_package_id( 'regular_' . $key, 1, 0, 0, 0, 0 ) . '">' . "\n";
					$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
					$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</ZipOrigination>' . "\n";
					$request .= '   <ZipDestination>' . strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ) . '</ZipDestination>' . "\n";
					$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
					$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Container />' . "\n";
					$request .= '   <Machinable>true</Machinable> ' . "\n";
					$request .= $this->get_estimated_shipping_date();
					$request .= '</Package>' . "\n";
				} else {
					$request  = '<Package ID="' . $this->generate_package_id( 'regular_' . $key, 1, 0, 0, 0, 0 ) . '">' . "\n";
					$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
					$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Machinable>true</Machinable> ' . "\n";
					$request .= '   <MailType>PACKAGE</MailType>' . "\n";
					$request .= '   <ValueOfContents>' . $values['data']->get_price() . '</ValueOfContents>' . "\n";
					$request .= '   <Country>' . $this->get_country_name( $package['destination']['country'] ) . '</Country>' . "\n";
					$request .= '   <Container />' . "\n";
					$request .= '   <Width />' . "\n";
					$request .= '   <Length />' . "\n";
					$request .= '   <Height />' . "\n";
					$request .= '   <Girth />' . "\n";
					$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</OriginZip>' . "\n";
					$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
					$request .= '</Package>' . "\n";
				}
				
				


				$packed_items                = array();
				$package_weight_based_length = 0;
				$package_weight_based_width  = 0;
				$package_weight_based_height = 0;
				foreach ( $package['contents'] as $item_id => $values ) {
					$item_data = wc_get_product( $item_id );
					if ( $item_data ) {
						// Front-end price call doesn't need this data
						$var_id = '';
						if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
							$var_id  = ( isset( $item_data->variation_id ) && ! empty( $item_data->variation_id ) ) ? $item_data->variation_id : '';
							$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
						} else {
							$item_id = $item_data->get_id();
						}

						array_push( $items_lengths_array, $item_data->get_length() );
						array_push( $items_widths_array, $item_data->get_width() );
						array_push( $items_heights_array, $item_data->get_height() );

						$packed_items[ $item_id ] = array(
							'product_name' => $item_data->get_title(),
							'qty'          => $values['quantity'],
						);
						if ( $var_id ) {
							$packed_items[ $item_id ]['variation_text'] = $this->wf_get_variation_data_from_variation_id( $item_data->variation_id );
						}
					}
				}
				if ( ! empty( $items_lengths_array ) ) {
					$package_weight_based_length = max( $items_lengths_array );
				}

				if ( ! empty( $items_widths_array ) ) {
					$package_weight_based_width = max( $items_widths_array );
				}

				if ( ! empty( $items_heights_array ) ) {
					$package_weight_based_height = max( $items_heights_array );
				}

				$package_dimensions = array( $package_weight_based_length, $package_weight_based_width, $package_weight_based_height );
				sort( $package_dimensions );

				$shipping_service = get_option( 'wf_usps_shipping_service' );
				if ( ! empty( $shipping_service ) && ( 'PRIORITY' != $shipping_service || 'PRIORITY' != $shipping_service ) ) {
					$package_dimensions = array( 0, 0, 0 );
				}

				$package_info = array(
					'items'     => $packed_items,
					'dimension' => array(
						'length' => $package_dimensions[2],
						'width'  => $package_dimensions[1],
						'height' => $package_dimensions[0],
						'weight' => round( wc_get_weight( $weight, $this->weight_unit, 'lbs' ) ),
					),
					'units'     => array(
						'dimension' => 'in',
						'weight'    => $this->weight_unit,
					),
				);
				if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
					// Multivendor Addon Codes  

					$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
					$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
					$requests[] = array(
						'request_data' => $request,
						'package_info' => $package_info,
						'seller_id'    => $seller_id,
						'origin'       => $origin,
					);
				} else {
					$requests[] = array(
						'request_data' => $request,
						'package_info' => $package_info,
					);
				}
			}
		}

		return $requests;
	}

	/**
	 * The function to return merged array with keys from the given arrays
	 *
	 * @return array
	 */
	protected function array_merge_custom( $packed_items, $unpacked_items ) {

		$merged_boxes = array();
		foreach ( $packed_items as $packed_items_key => $packed_items_element ) {
			$merged_boxes[] = $packed_items_element;
		}

		foreach ( $unpacked_items as $unpacked_items_key => $unpacked_items_element ) {
			$merged_boxes[] = $unpacked_items_element;
		}

		
		return $merged_boxes;
	}

	protected function new_weight_based_shipping( $package ) {
		global $woocommerce;
		$pre_packed_contents = array();
		if ( ! class_exists( 'WeightPack' ) ) {
			include_once  'weight_pack/class-wf-weight-packing.php';
		}
		$weight_pack = new WeightPack( $this->weight_packing_process );
		$weight_pack->set_max_weight( wc_get_weight( $this->box_max_weight, $this->weight_unit ) );

		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$ctr      = 0;
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			$ctr++;

			/** 
			 * Fire a filter hook for shipping skip product
			 *
			 * @since 2002
			 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'] );
			if ( $skip_product ) {
				continue;
			}

			if ( ! ( $values['quantity'] > 0 && $values['data']->needs_shipping() ) ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is virtual. Skipping.', $ctr );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing weight. Aborting.', $ctr );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				return;
			}

			$product_data = wc_get_product( $values['data']->id );
			$pre_packed = $product_data->get_meta( '_wf_pre_packed_product_var', 1 );
			if ( empty( $pre_packed ) ) {
			$product_parent_data = wc_get_product( wp_get_post_parent_id( $values['data']->id ) );
			$pre_packed = '';
				if ( ! is_bool( $product_parent_data ) ) {
					$pre_packed = $product_parent_data->get_meta( '_wf_pre_packed_product', 1 );

				}
			}
			/** 
			 * Fire a filter hook for pre packed
			 *
			 * @since 2002
			 * @param $values,$pre_packed
			 */
			$pre_packed = apply_filters( 'wf_usps_is_pre_packed', $pre_packed, $values );
			if ( ! empty( $pre_packed ) && 'yes' == $pre_packed ) {
				$pre_packed_contents[ $item_id ] = $values;
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Pre Packed product. Skipping the product %d', $values['data']->id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				continue;
			}
			$weight_pack->add_item( $values['data']->get_weight(), $values['data'], $values['quantity'] );
		}

		$pack   = $weight_pack->pack_items();
		$errors = $pack->get_errors();
		if ( ! empty( $errors ) ) {
			//do nothing
			return;
		} else {
			$boxes          = $pack->get_packed_boxes();
			$unpacked_items = $pack->get_unpacked_items();
			$packages       = $this->array_merge_custom( $boxes, $unpacked_items ); // merge items if unpacked are allowed
			$package_count  = count( $packages );

			// get all items to pass if item info in box is not distinguished
			$packable_items = $weight_pack->get_packable_items();
			$all_items      = array();
			if ( is_array( $packable_items ) ) {
				foreach ( $packable_items as $packable_item ) {
					$all_items[] = $packable_item['data'];
				}
			}
			if ( '' == $values['data']->length || '' == $values['data']->height || '' == $values['data']->width ) {
				$dimensions = array( 0, 0, 0 );
			} else {
				$dimensions = array( wc_get_dimension( $values['data']->length, 'in' ), wc_get_dimension( $values['data']->height, 'in' ), wc_get_dimension( $values['data']->width, 'in' ) );
			}

			sort( $dimensions );
			foreach ( $packages as $key => $pkg ) {

				$packed_products = array();
				$packed_products = isset( $pkg['items'] ) ? $pkg['items'] : $all_items;
				// Creating package request
				$weight          = wc_get_weight( $pkg['weight'], 'lbs' );
				$size            = 'REGULAR'; //($weight>20?'LARGE':'REGULAR');  Always sending regular because we are not handling dimentions in weight based calculation
				/** 
				 * Fire a filter hook for shipping origin zip
				 *
				 * @since 2002
				 */
				$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
	
				if ( $domestic ) {
					$request  = '<Package ID="' . $this->generate_package_id( 'regular_' . $key, 1, 0, 0, 0, $weight ) . '">' . "\n";
					$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
					$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</ZipOrigination>' . "\n";
					$request .= '   <ZipDestination>' . strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ) . '</ZipDestination>' . "\n";
					$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
					$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Container />' . "\n";
					$request .= '   <Machinable>true</Machinable> ' . "\n";
					$request .= $this->get_estimated_shipping_date();
					$request .= '</Package>' . "\n";
				} else {
					$request  = '<Package ID="' . $this->generate_package_id( 'regular_' . $key, 1, 0, 0, 0, $weight ) . '">' . "\n";
					$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
					$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Machinable>true</Machinable> ' . "\n";
					$request .= '   <MailType>PACKAGE</MailType>' . "\n";
					$request .= '   <ValueOfContents/>' . "\n";
					$request .= '   <Country>' . $this->get_country_name( $package['destination']['country'] ) . '</Country>' . "\n";
					$request .= '   <Container/>' . "\n";
					$request .= '   <Width />' . "\n";
					$request .= '   <Length />' . "\n";
					$request .= '   <Height />' . "\n";
					$request .= '   <Girth />' . "\n";
					$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</OriginZip>' . "\n";
					$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
					$request .= '</Package>' . "\n";
				}
			
				

				$item_data = wc_get_product( $key );

				if ( $item_data ) {
					// Front-end price call doesn't need this data
					$var_id = '';
					if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
						$var_id  = $item_data->variation_id;
						$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
					} else {
						$item_id = $item_data->get_id();
					}

					$packed_products[ $item_id ] = array(
						'product_name' => $item_data->get_title(),
						'qty'          => $values['quantity'],
					);
					if ( $var_id ) {
						$packed_products[ $item_id ]['variation_text'] = $this->wf_get_variation_data_from_variation_id( $item_data->variation_id );
					}
				}

				$package_info = array(
					'items'     => $packed_products,
					'dimension' => array(
						'length' => $dimensions[2],
						'width'  => $dimensions[1],
						'height' => $dimensions[0],
						'weight' => wc_get_weight( $pkg['weight'], $this->weight_unit ),
					),
					'units'     => array(
						'dimension' => 'in',
						'weight'    => $this->weight_unit,
					),
				);

				if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
					// Multivendor Addon Codes  

					$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
					$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
					$requests[] = array(
						'request_data' => $request,
						'package_info' => $package_info,
						'seller_id'    => $seller_id,
						'origin'       => $origin,
					);
				} else {
					$requests[] = array(
						'request_data' => $request,
						'package_info' => $package_info,
					);
				}
			}
		}

		update_option( 'wf_usps_shipping_service', '' );
		return $requests;
	}

	/**
	 * Generate a package ID for the request
	 *
	 * Contains qty and dimension info so we can look at it again later when it comes back from USPS if needed
	 *
	 * @return string
	 */
	public function generate_package_id( $id, $qty, $length, $width, $height, $weight ) {
		return implode( ':', array( $id, $qty, $length, $width, $height, $weight ) );
	}

	/**
	 * Box_shipping function.
	 *
	 * @param mixed $package
	 * @return void
	 */
	protected function box_shipping( $package ) {
		global $woocommerce;
		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;

		if ( ! class_exists( 'WF_Boxpack' ) ) {
			include_once  'class-wf-packing.php';
		}

		$boxpack = new WF_Boxpack();

		// Define boxes
		foreach ( $this->boxes as $key => $box ) {
			if ( ! $box['is_enabled'] ) {
				continue;
			}
			if ( $domestic && isset( $box['type'] ) && 'int' === $box['type'] ) {
				continue;
			}
			$newbox = $boxpack->add_box( $box['outer_length'], $box['outer_width'], $box['outer_height'], $box['box_weight'] );

			$newbox->set_id( $key );

			if ( 'in' === $this->dimension_unit ) {
				$newbox->set_inner_dimensions( $box['inner_length'], $box['inner_width'], $box['inner_height'] );
			} else {
				$newbox->set_inner_dimensions( wc_get_dimension( $box['inner_length'], 'in' ), wc_get_dimension( $box['inner_width'], 'in' ), wc_get_dimension( $box['inner_height'], 'in' ) );
			}
			if ( $box['max_weight'] ) {
				$newbox->set_max_weight( wc_get_weight( $box['max_weight'], $this->weight_unit ) );
			}
		}


		// Add items
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			if ( ! $values['data']->needs_shipping() ) {
				continue;
			}
			
			/** 
		 * Fire a filter hook for shipping skip product
		 *
		 * @since 2002
		 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'], $this->package_for );
			if ( $skip_product ) {
				continue;
			}

			if ( $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( wc_get_dimension( $values['data']->length, 'in' ), wc_get_dimension( $values['data']->height, 'in' ), wc_get_dimension( $values['data']->width, 'in' ) );
			} else {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing dimensions. Using 1x1x1.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}

				$dimensions = array( 1, 1, 1 );
			}

			if ( $values['data']->weight ) {
				$weight = wc_get_weight( $values['data']->get_weight(), $this->weight_unit );
			} else {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing weight! Using 1lb.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				$weight = 1;
			}

			for ( $i = 0; $i < $values['quantity']; $i++ ) {
				$boxpack->add_item(
					$dimensions[2],
					$dimensions[1],
					$dimensions[0],
					$weight,
					$values['data']->get_price(),
					$item_id //WF: Adding Item Id and Quantity as meta.
				);
			}
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$box_packages = $boxpack->get_packages();
		foreach ( $box_packages as $key => $box_package ) {

			if ( ! empty( $box_package->unpacked ) ) {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Unpacked Item' );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}

				if ( 'fallback' == $this->unpacked_item_handling ) {
					// No request, just a fallback
					$this->unpacked_item_costs += $this->fallback;
					continue;
				} elseif ( 'ignore' == $this->unpacked_item_handling ) {
					// No request
					continue;
				} elseif ( 'abort' == $this->unpacked_item_handling ) {
					// No requests!
					return false;
				}
			} else {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Packed ' . $this->get_box_name( $box_package->id ) );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
			}

			if ( 'lbs' == $this->weight_unit ) {
				$weight = $box_package->weight;
			} else {
				$weight = wc_get_weight( $box_package->weight, 'lbs' );
			}

			$size       = 'REGULAR';
			$dimensions = array( $box_package->length, $box_package->width, $box_package->height );

			sort( $dimensions );

			if ( max( $dimensions ) > 12 ) {
				$size = 'LARGE';
			}

			$girth = $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];

			// Getting package info
			$package_info = array();
			$packed_items = array();
			if ( ! empty( $box_package->packed ) && is_array( $box_package->packed ) ) {
				foreach ( $box_package->packed as $item ) {
					$item_data = wc_get_product( $item->meta );
					if ( $item_data ) {
						// Front-end price call doesn't need this data

						$var_id = '';
						if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
							$var_id  = $item_data->variation_id;
							$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
						} else {
							$item_id = $item_data->get_id();
						}

						if ( ! array_key_exists( $item_id, $packed_items ) ) {
							$packed_items[ $item_id ] = array(
								'product_name' => $item_data->get_title(),
								'qty'          => 1,
							);
							if ( $var_id ) {
								$packed_items[ $item_id ]['variation_text'] = $this->wf_get_variation_data_from_variation_id( $item_data->variation_id );
							}
						} else {
							$packed_items[ $item_id ]['qty'] += 1;
						}
					}
				}
				$pack_dimensions = array( $box_package->length, $box_package->width, $box_package->height );
				sort( $pack_dimensions );
				$package_info = array(
					'pack_id'   => $this->get_box_name( $box_package->id ),
					'items'     => $packed_items,
					'dimension' => array(
						'length' => $pack_dimensions[2],
						'width'  => $pack_dimensions[1],
						'height' => $pack_dimensions[0],
						// 'weight' => $box_package->weight,
						'weight' => wc_get_weight( $box_package->weight, $this->weight_unit ),
					),
					'units'     => array(
						'dimension' => 'in',
						// 'dimension' => $this->dimension_unit,
						'weight'    => $this->weight_unit,
					),
				);
			}

			/** 
		 * Fire a filter hook for shipping origin zip
		 *
		 * @since 2002
		 * @param $origin,$package
		 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			// EOF package info

			if ( $domestic ) {

				$request  = '<Package ID="' . $this->generate_package_id( $key, 1, $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
				$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</ZipOrigination>' . "\n";
				$request .= '   <ZipDestination>' . strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ) . '</ZipDestination>' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
					$request .= '   <Container />' . "\n";
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= $this->get_estimated_shipping_date();
				$request .= '</Package>' . "\n";
			} else {
	
				$request  = '<Package ID="' . $this->generate_package_id( $key, 1, $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
				$request .= '   <Pounds>' . $weight . '</Pounds>' . "\n";
				$request .= '   <Ounces>0</Ounces>' . "\n";
				$request .= '   <Machinable>true</Machinable> ' . "\n";
				$request .= '   <MailType>' . ( empty( $this->boxes[ $box_package->id ]['is_letter'] ) ? 'PACKAGE' : 'ENVELOPE' ) . '</MailType>' . "\n";
				$request .= '   <GXG><POBoxFlag>N</POBoxFlag><GiftFlag>N</GiftFlag></GXG>' . "\n";
				$request .= '   <ValueOfContents>' . number_format( $box_package->value, 2, '.', '' ) . '</ValueOfContents>' . "\n";
				$request .= '   <Country>' . $this->get_country_name( $package['destination']['country'] ) . '</Country>' . "\n";
	
				$request .= '   <Container>RECTANGULAR</Container>' . "\n";
	
				$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
				$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
				$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
				$request .= '   <Girth></Girth>' . "\n";
				$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $shipping_origin ) ) . '</OriginZip>' . "\n";
				$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
				$request .= '</Package>' . "\n";
			}
		
			
			if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
				// Multivendor Addon Codes  

				$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
				$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
					'seller_id'    => $seller_id,
					'origin'       => $origin,
				);
			} else {
				$requests[] = array(
					'request_data' => $request,
					'package_info' => $package_info,
				);
			}
		}
		return $requests;
	}

	/**
	 * Get_country_name function.
	 *
	 * @return void
	 */
	public function get_country_name( $code ) {

		/** 
		 * Fire a filter hook for usps countries
		 *
		 * @since 2002
		 * @param array of country code 
		 */
		$countries = apply_filters(
			'usps_countries',
			array(
				'AF' => 'Afghanistan',
				'AX' => '&#197;land Islands',
				'AL' => 'Albania',
				'DZ' => 'Algeria',
				'AD' => 'Andorra',
				'AO' => 'Angola',
				'AI' => 'Anguilla',
				'AQ' => 'Antarctica',
				'AG' => 'Antigua and Barbuda',
				'AR' => 'Argentina',
				'AM' => 'Armenia',
				'AW' => 'Aruba',
				'AU' => 'Australia',
				'AT' => 'Austria',
				'AZ' => 'Azerbaijan',
				'BS' => 'Bahamas',
				'BH' => 'Bahrain',
				'BD' => 'Bangladesh',
				'BB' => 'Barbados',
				'BY' => 'Belarus',
				'BE' => 'Belgium',
				'PW' => 'Belau',
				'BZ' => 'Belize',
				'BJ' => 'Benin',
				'BM' => 'Bermuda',
				'BT' => 'Bhutan',
				'BO' => 'Bolivia',
				'BQ' => 'Bonaire, Saint Eustatius and Saba',
				'BA' => 'Bosnia and Herzegovina',
				'BW' => 'Botswana',
				'BV' => 'Bouvet Island',
				'BR' => 'Brazil',
				'IO' => 'British Indian Ocean Territory',
				'VG' => 'British Virgin Islands',
				'BN' => 'Brunei',
				'BG' => 'Bulgaria',
				'BF' => 'Burkina Faso',
				'BI' => 'Burundi',
				'KH' => 'Cambodia',
				'CM' => 'Cameroon',
				'CA' => 'Canada',
				'CV' => 'Cape Verde',
				'KY' => 'Cayman Islands',
				'CF' => 'Central African Republic',
				'TD' => 'Chad',
				'CL' => 'Chile',
				'CN' => 'China',
				'CX' => 'Christmas Island',
				'CC' => 'Cocos (Keeling) Islands',
				'CO' => 'Colombia',
				'KM' => 'Comoros',
				'CG' => 'Congo (Brazzaville)',
				'CD' => 'Congo (Kinshasa)',
				'CK' => 'Cook Islands',
				'CR' => 'Costa Rica',
				'HR' => 'Croatia',
				'CU' => 'Cuba',
				'CW' => 'Cura&Ccedil;ao',
				'CY' => 'Cyprus',
				'CZ' => 'Czech Republic',
				'DK' => 'Denmark',
				'DJ' => 'Djibouti',
				'DM' => 'Dominica',
				'DO' => 'Dominican Republic',
				'EC' => 'Ecuador',
				'EG' => 'Egypt',
				'SV' => 'El Salvador',
				'GQ' => 'Equatorial Guinea',
				'ER' => 'Eritrea',
				'EE' => 'Estonia',
				'ET' => 'Ethiopia',
				'FK' => 'Falkland Islands',
				'FO' => 'Faroe Islands',
				'FJ' => 'Fiji',
				'FI' => 'Finland',
				'FR' => 'France',
				'GF' => 'French Guiana',
				'PF' => 'French Polynesia',
				'TF' => 'French Southern Territories',
				'GA' => 'Gabon',
				'GM' => 'Gambia',
				'GE' => 'Georgia',
				'DE' => 'Germany',
				'GH' => 'Ghana',
				'GI' => 'Gibraltar',
				'GR' => 'Greece',
				'GL' => 'Greenland',
				'GD' => 'Grenada',
				'GP' => 'Guadeloupe',
				'GT' => 'Guatemala',
				'GG' => 'Guernsey',
				'GN' => 'Guinea',
				'GW' => 'Guinea-Bissau',
				'GY' => 'Guyana',
				'HT' => 'Haiti',
				'HM' => 'Heard Island and McDonald Islands',
				'HN' => 'Honduras',
				'HK' => 'Hong Kong',
				'HU' => 'Hungary',
				'IS' => 'Iceland',
				'IN' => 'India',
				'ID' => 'Indonesia',
				'IR' => 'Iran',
				'IQ' => 'Iraq',
				'IE' => 'Ireland',
				'IM' => 'Isle of Man',
				'IL' => 'Israel',
				'IT' => 'Italy',
				'CI' => 'Ivory Coast',
				'JM' => 'Jamaica',
				'JP' => 'Japan',
				'JE' => 'Jersey',
				'JO' => 'Jordan',
				'KZ' => 'Kazakhstan',
				'KE' => 'Kenya',
				'KI' => 'Kiribati',
				'KW' => 'Kuwait',
				'KG' => 'Kyrgyzstan',
				'LA' => 'Laos',
				'LV' => 'Latvia',
				'LB' => 'Lebanon',
				'LS' => 'Lesotho',
				'LR' => 'Liberia',
				'LY' => 'Libya',
				'LI' => 'Liechtenstein',
				'LT' => 'Lithuania',
				'LU' => 'Luxembourg',
				'MO' => 'Macao S.A.R., China',
				'MK' => 'Macedonia',
				'MG' => 'Madagascar',
				'MW' => 'Malawi',
				'MY' => 'Malaysia',
				'MV' => 'Maldives',
				'ML' => 'Mali',
				'MT' => 'Malta',
				'MH' => 'Marshall Islands',
				'MQ' => 'Martinique',
				'MR' => 'Mauritania',
				'MU' => 'Mauritius',
				'YT' => 'Mayotte',
				'MX' => 'Mexico',
				'FM' => 'Micronesia',
				'MD' => 'Moldova',
				'MC' => 'Monaco',
				'MN' => 'Mongolia',
				'ME' => 'Montenegro',
				'MS' => 'Montserrat',
				'MA' => 'Morocco',
				'MZ' => 'Mozambique',
				'MM' => 'Myanmar',
				'NA' => 'Namibia',
				'NR' => 'Nauru',
				'NP' => 'Nepal',
				'NL' => 'Netherlands',
				'AN' => 'Netherlands Antilles',
				'NC' => 'New Caledonia',
				'NZ' => 'New Zealand',
				'NI' => 'Nicaragua',
				'NE' => 'Niger',
				'NG' => 'Nigeria',
				'NU' => 'Niue',
				'NF' => 'Norfolk Island',
				'KP' => 'North Korea',
				'NO' => 'Norway',
				'OM' => 'Oman',
				'PK' => 'Pakistan',
				'PS' => 'Palestinian Territory',
				'PA' => 'Panama',
				'PG' => 'Papua New Guinea',
				'PY' => 'Paraguay',
				'PE' => 'Peru',
				'PH' => 'Philippines',
				'PN' => 'Pitcairn',
				'PL' => 'Poland',
				'PT' => 'Portugal',
				'QA' => 'Qatar',
				'RE' => 'Reunion',
				'RO' => 'Romania',
				'RU' => 'Russia',
				'RW' => 'Rwanda',
				'BL' => 'Saint Barth&eacute;lemy',
				'SH' => 'Saint Helena',
				'KN' => 'Saint Kitts and Nevis',
				'LC' => 'Saint Lucia',
				'MF' => 'Saint Martin (French part)',
				'SX' => 'Saint Martin (Dutch part)',
				'PM' => 'Saint Pierre and Miquelon',
				'VC' => 'Saint Vincent and the Grenadines',
				'SM' => 'San Marino',
				'ST' => 'S&atilde;o Tom&eacute; and Pr&iacute;ncipe',
				'SA' => 'Saudi Arabia',
				'SN' => 'Senegal',
				'RS' => 'Serbia',
				'SC' => 'Seychelles',
				'SL' => 'Sierra Leone',
				'SG' => 'Singapore',
				'SK' => 'Slovakia',
				'SI' => 'Slovenia',
				'SB' => 'Solomon Islands',
				'SO' => 'Somalia',
				'ZA' => 'South Africa',
				'GS' => 'South Georgia/Sandwich Islands',
				'KR' => 'South Korea',
				'SS' => 'South Sudan',
				'ES' => 'Spain',
				'LK' => 'Sri Lanka',
				'SD' => 'Sudan',
				'SR' => 'Suriname',
				'SJ' => 'Svalbard and Jan Mayen',
				'SZ' => 'Swaziland',
				'SE' => 'Sweden',
				'CH' => 'Switzerland',
				'SY' => 'Syria',
				'TW' => 'Taiwan',
				'TJ' => 'Tajikistan',
				'TZ' => 'Tanzania',
				'TH' => 'Thailand',
				'TL' => 'Timor-Leste',
				'TG' => 'Togo',
				'TK' => 'Tokelau',
				'TO' => 'Tonga',
				'TT' => 'Trinidad and Tobago',
				'TN' => 'Tunisia',
				'TR' => 'Turkey',
				'TM' => 'Turkmenistan',
				'TC' => 'Turks and Caicos Islands',
				'TV' => 'Tuvalu',
				'UG' => 'Uganda',
				'UA' => 'Ukraine',
				'AE' => 'United Arab Emirates',
				'GB' => 'United Kingdom',
				'US' => 'United States',
				'UY' => 'Uruguay',
				'UZ' => 'Uzbekistan',
				'VU' => 'Vanuatu',
				'VA' => 'Vatican',
				'VE' => 'Venezuela',
				'VN' => 'Vietnam',
				'WF' => 'Wallis and Futuna',
				'EH' => 'Western Sahara',
				'WS' => 'Western Samoa',
				'YE' => 'Yemen',
				'ZM' => 'Zambia',
				'ZW' => 'Zimbabwe',
			)
		);

		if ( isset( $countries[ $code ] ) ) {
			return strtoupper( $countries[ $code ] );
		} else {
			return false;
		}
	}

	protected function prepare_rate_for_flatrate( $rate_code, $rate_id, $rate_name, $rate_cost, $delivery = '' ) {
		// Name adjustment
		if ( ! empty( $this->custom_services[ $rate_code ]['name'] ) ) {
			$rate_name = $this->custom_services[ $rate_code ]['name'];
		}

		// Merging
		if ( isset( $this->found_rates[ $rate_id ] ) ) {
			$rate_cost = $rate_cost + $this->found_rates[ $rate_id ]['cost'];
			$packages  = 1 + $this->found_rates[ $rate_id ]['packages'];
		} else {
			$packages = 1;
		}

		// Sort
		if ( isset( $this->custom_services[ $rate_code ]['order'] ) && ! empty( $this->custom_services[ $rate_code ]['order'] ) ) {
			$sort = $this->custom_services[ $rate_code ]['order'];
		} else {
			$sort = 999;
		}

		$this->found_rates[ $rate_id ] = array(
			'id'        => $rate_id,
			'label'     => $rate_name,
			'cost'      => $rate_cost,
			'meta_data' => array( 'usps_est_delivery_time' => $delivery ),
			'sort'      => $sort,
			'packages'  => $packages,
		);
	}

	//Get the rates for flat rate boxes through api


	public function debug( $message, $type = 'notice' ) {
		if ( $this->debug && ! is_admin() ) {
			//WF: is_admin check added.
			if ( version_compare( WOOCOMMERCE_VERSION, '2.1', '>=' ) ) {
				wc_add_notice( $message, $type );
			} else {
				global $woocommerce;
				$woocommerce->add_message( $message );
			}
		}
	}

	/**
	 * The wf_get_package_requests function.

	 * @return requests
	 */
	public function wf_get_api_rate_box_data( $package, $packing_method ) {
		$this->packing_method = $packing_method;

		$requests = $this->get_package_requests( $package );


		
		$id = array();
		$package_data_array = array();
		if ( $requests ) {
			foreach ( $requests as $key => $request ) {
				$package_data          = array();
				$xml_usps_package_data = simplexml_load_string( $request['request_data'] );
				$package_data['ID']    = $xml_usps_package_data->attributes()->ID;

				if ( isset( $request['package_info']['items'] ) ) {
					$id = array_keys( $request['package_info']['items'] );
				}
				if ( count( $request['package_info'] ) !== 0 ) {

					// PS: Some of PHP versions doesn't allow to combining below two line of code as one.
					// id_array must have value at this point. Force setting it to 1 if it is not.
					$id_array                       = explode( ':', $xml_usps_package_data->attributes()->ID );
					$package_data['BoxCount']       = isset( $id_array[1] ) ? $id_array[1] : 1;
					$package_data['WeightInOunces'] = ( (float) $xml_usps_package_data->Pounds * 16 ) + (float) $xml_usps_package_data->Ounces;
					$package_data['POZipCode']      = $xml_usps_package_data->ZipDestination;
					$package_data['Container']      = $xml_usps_package_data->Container;
					$package_data['Width']          = $xml_usps_package_data->Width;
					$package_data['Length']         = $xml_usps_package_data->Length;
					$package_data['Height']         = $xml_usps_package_data->Height;
					$package_data['Weight']         = $request['package_info']['dimension']['weight'] ? $request['package_info']['dimension']['weight'] : '';
					$package_data['Girth']          = $xml_usps_package_data->Girth;
					$package_data['Size']           = $xml_usps_package_data->Size;
					$package_data['PackageInfo']    = $request['package_info'] ? $request['package_info'] : array();
					$package_data['Service_code']   = '';
					$package_data['Extra_service_code'] = '';
					$package_data['seller_id'] = isset( $request['seller_id'] ) ? $request['seller_id'] : '';

				} else {

					foreach ( $package['contents'] as $item_id => $values ) {
						$unpacked_items = array();
						if ( ! in_array( $item_id, $id ) ) {
							$wfsusps  = new WF_Shipping_USPS();

							$values['data'] = $wfsusps->wf_load_product( $values['data'] );
							

							$item_data = wc_get_product( $item_id );
							if ( $item_data ) {
								// Front-end price call doesn't need this data
								$var_id = '';
								if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
									$var_id  = $item_data->variation_id;
									$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
								} else {
									$item_id = $item_data->get_id();
								}

								$unpacked_items[ $item_id ] = array(
									'product_name' => $item_data->get_title(),
									'qty'          => 1,
								);
								if ( $var_id ) {
									$unpacked_items[ $item_id ]['variation_text'] = $wfsusps->wf_get_variation_data_from_variation_id( $item_data->variation_id );
								}
							}

							$package_info = array(
								'pack_id'  => $item_data->get_title(),
								'items'     => $unpacked_items,
								'dimension' => array(
									'length' => $values['data']->length,
									'width'  => $values['data']->width,
									'height' => $values['data']->height,
									'weight' => $values['data']->weight,
								),
								'units'     => array(
									'dimension' => $this->dimension_unit,
									'weight'    => $this->weight_unit,
								),
							);


							$id_array                       = explode( ':', $xml_usps_package_data->attributes()->ID );
							$package_data['BoxCount']       = isset( $id_array[1] ) ? $id_array[1] : 1;
							$package_data['WeightInOunces'] = ( (float) $xml_usps_package_data->Pounds * 16 ) + (float) $xml_usps_package_data->Ounces;
							$package_data['POZipCode']      = $xml_usps_package_data->ZipDestination;
							$package_data['Container']      = $xml_usps_package_data->Container;
							$package_data['Width']          = $xml_usps_package_data->Width;
							$package_data['Length']         = $xml_usps_package_data->Length;
							$package_data['Height']         = $xml_usps_package_data->Height;
							$package_data['Weight']         = $values['data']->weight;
							$package_data['Girth']          = $xml_usps_package_data->Girth;
							$package_data['Size']           = $xml_usps_package_data->Size;
							$package_data['PackageInfo'] = $package_info;
							$package_data['Service_code']   = '';
							$package_data['Extra_service_code'] = '';
							$package_data['seller_id'] = isset( $request['seller_id'] ) ? $request['seller_id'] : '';

							// $package_data_array[]        = $package_data;

						}
					}
				}
				// for multivendor addon
				if ( isset( $request['seller_id'] ) && ! empty( $request['seller_id'] ) ) {
					$package_data['seller_id'] = $request['seller_id'];
				}
				if ( isset( $request['origin'] ) && ! empty( $request['origin'] ) ) {
					$package_data['origin'] = $request['origin'];
				}
				$package_data_array[] = $package_data;
			}
		}
		return $package_data_array;
	}

	/**
	 * The wf_get_flat_rate_box_data function.
	 *
	 * @return package_data_array
	 */
	public function wf_get_flat_rate_box_data( $package, $flat_rate_boxes, $box_type = 'priority', $package_for = '' ) {
		global $woocommerce;

		if ( ! class_exists( 'WF_Boxpack' ) ) {
			include_once  'class-wf-packing.php';
		}

		$boxpack  = new WF_Boxpack();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$added    = array();

		// Define boxes
		foreach ( $flat_rate_boxes as $service_code => $box ) {
			
			if ( $box['box_type'] != $box_type ) {
				continue;
			}

			$domestic_service = substr( $service_code, 0, 1 ) == 'd' ? true : false;

			if ( $domestic && $domestic_service || ! $domestic && ! $domestic_service ) {
				$newbox = $boxpack->add_box( $box['length'], $box['width'], $box['height'] );

				$newbox->set_max_weight( $box['weight'] );
				$newbox->set_id( $service_code );

				if ( isset( $box['volume'] ) && method_exists( $newbox, 'set_volume' ) ) {
					$newbox->set_volume( $box['volume'] );
				}
				if ( isset( $box['type'] ) && method_exists( $newbox, 'set_type' ) ) {
					$newbox->set_type( $box['type'] );
				}

				$added[] = $service_code . ' - ' . $box['name'] . ' (' . $box['length'] . 'x' . $box['width'] . 'x' . $box['height'] . ')';
			}
		}

		// Add items
		foreach ( $package['contents'] as $item_id => $values ) {
			if ( ! $values['data']->needs_shipping() ) {
				continue;
			}
			/** 
		 * Fire a filter hook for shipping skip product
		 *
		 * @since 2002
		 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'], $package_for );
			if ( $skip_product ) {
				continue;
			}

			if ( $values['data']->length && $values['data']->height && $values['data']->width && $values['data']->weight ) {
				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );
			} else {
				//$this->debug( sprintf( __( 'Product #%d is missing dimensions! Using 1x1x1.', 'wf-usps-woocommerce-shipping' ), $item_id ), 'error' );
				$dimensions = array( 1, 1, 1 );
			}

			for ( $i = 0; $i < $values['quantity']; $i++ ) {
				$boxpack->add_item(
					wc_get_dimension( $dimensions[2], 'in' ),
					wc_get_dimension( $dimensions[1], 'in' ),
					wc_get_dimension( $dimensions[0], 'in' ),
					wc_get_weight( $values['data']->get_weight(), 'lbs' ),
					$values['data']->get_price(),
					$item_id //WF: Adding Item Id and Quantity as meta.
				);
			}
		}

		// Pack it
		$boxpack->pack();
		// Get packages
		$flat_packages      = $boxpack->get_packages();
		$package_data_array = array();

		if ( $flat_packages ) {
			//Prepare the result in an array and return.
			foreach ( $flat_packages as $flat_package ) {
				if ( isset( $this->flat_rate_boxes[ $flat_package->id ] ) ) {
					$package_data = array();

					// WF: Get weight of order.
					$size = 'REGULAR';
					if (
						$this->flat_rate_boxes[ $flat_package->id ]['width'] &&
						$this->flat_rate_boxes[ $flat_package->id ]['length'] &&
						$this->flat_rate_boxes[ $flat_package->id ]['height']
					) {
						$dimensions = array( wc_get_dimension( $this->flat_rate_boxes[ $flat_package->id ]['length'], 'in' ), wc_get_dimension( $this->flat_rate_boxes[ $flat_package->id ]['height'], 'in' ), wc_get_dimension( $this->flat_rate_boxes[ $flat_package->id ]['width'], 'in' ) );

						sort( $dimensions );
						if ( max( $dimensions ) > 12 ) {
							$size = 'LARGE';
						}
						$girth = $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];
					} else {
						$dimensions = array( 0, 0, 0 );
						$girth      = 0;
					}

					$boxpack_items = $flat_package->packed;

					$item_quantity_map = array();
					foreach ( $boxpack_items as $boxpack_item ) {
						$meta                       = $boxpack_item->meta;
						$item_quantity_map[ $meta ] = isset( $item_quantity_map[ $meta ] ) ? ( $item_quantity_map[ $meta ] + 1 ) : 1;
					}

					$package_data['ID']             = WF_USPS_ID . ':flat_rate_box_' . $box_type . ':' . $flat_package->id;
					$package_data['BoxCount']       = '1';
					$package_data['WeightInOunces'] = (float) wc_get_weight( $flat_package->weight, 'oz' );
					$package_data['POZipCode']      = $package['destination']['postcode'];
					$package_data['Container']      = '';
					$package_data['Width']          = $this->flat_rate_boxes[ $flat_package->id ]['width'];
					$package_data['Length']         = $this->flat_rate_boxes[ $flat_package->id ]['length'];
					$package_data['Height']         = $this->flat_rate_boxes[ $flat_package->id ]['height'];
					$package_data['Girth']          = $girth;
					$package_data['Size']           = $size;
					$package_data['Items']          = $item_quantity_map;
					$package_data_array[]           = $package_data;
				} else {
					return false; // no match
				}
			}
			return $package_data_array;
		}
		return false;
	}

	public function wf_get_variation_data_from_variation_id( $item_id ) {
		$_product         = new WC_Product_Variation( $item_id );
		$variation_data   = $_product->get_variation_attributes();
		$variation_detail = wc_get_formatted_variation( $variation_data, true ); // this will give all variation detail in one line
		// $variation_detail = woocommerce_get_formatted_variation( $variation_data, false);  // this will give all variation detail one by one
		return $variation_detail; // $variation_detail will return string containing variation detail which can be used to print on website
		// return $variation_data; // $variation_data will return only the data which can be used to store variation data
	}



	/*
		*   Get box name by box id
	*/
	protected function get_box_name( $package_id ) {
		// If the id is not present in boxes then package id will be treated as package name
		$package_name = $package_id;
		if ( ! empty( $this->boxes ) && is_array( $this->boxes ) ) {
			if ( array_key_exists( $package_id, $this->boxes ) ) {
				// If the id is present in boxes but name is not set then package id will be treated as name
				$package_name = isset( $this->boxes[ $package_id ]['name'] ) ? $this->boxes[ $package_id ]['name'] : $package_id;
			}
		}
		return $package_name;
	}

	public function wf_load_product( $product ) {
		if ( ! $product ) {
			return false;
		}
		return ( version_compare( WC()->version, '2.7.0', '<' ) ) ? $product : new Wf_Product( $product );
	}
	//function to get Shipping data.
	public function filter_woocommerce_cart_shipping_packages( $shipping_packages ) {

		foreach ( $shipping_packages as $key => $val ) {
			wp_verify_nonce( 'elex_usps_ajax_nonce', 'security' );
			if ( isset( $_POST['post_data'] ) ) {
				$postdata = sanitize_text_field( wp_unslash( $_POST['post_data'] ) );
				parse_str( $postdata, $str );
			}
			if ( isset( $str['elex_usps_insurance'] ) ) {
				$shipping_packages[ $key ]['elex_usps_insurance'] = true;
			} else {
				$shipping_packages[ $key ]['elex_usps_insurance'] = false;
			}
		}
		return $shipping_packages;
	}

	/**
	 * The function to add the custom field.
	 *USPS Insurance Field.
	 */
	public function custom_override_checkout_fields( $fields ) {
		$fields['billing']['elex_usps_insurance'] = array(
			'label'    => 'Enable USPS shipping insurance',
			'type'     => 'checkbox',
			'required' => 0,
			'default'  => false,
			'class'    => array( 'update_totals_on_change', 'address-field' ),
		);
		return $fields;
	}
	public function elex_usps_insurance_cost( $contents_total, $domestic = false ) {
		//For Details of USPS International and Domestic Insurance Rates  https://pe.usps.com/text/dmm300/Notice123.htm#_c191
		$insurance_cost = 0;
		if ( $domestic ) {
			switch ( true ) {
				case ( $contents_total <= 50 ):
					$insurance_cost = 2.45;
					break;
				case ( $contents_total <= 100 ):
					$insurance_cost = 3.15;
					break;
				case ( $contents_total <= 200 ):
					$insurance_cost = 3.85;
					break;
				case ( $contents_total <= 300 ):
					$insurance_cost = 5.05;
					break;
				case ( $contents_total <= 400 ):
					$insurance_cost = 6.40;
					break;
				case ( $contents_total <= 500 ):
					$insurance_cost = 7.65;
					break;
				case ( $contents_total <= 600 ):
					$insurance_cost = 10.35;
					break;
				case ( $contents_total <= 5000 ):
					$temp           = ceil( ( $contents_total - 600 ) / 100 );
					$insurance_cost = 10.35 + ( $temp * 1.55 );
					break;
				default:
					$insurance_cost = 0;
					break;
			}
		} else {
			switch ( true ) {

				case ( $contents_total <= 200 ):
					$insurance_cost = 0;
					break;
				case ( $contents_total <= 300 ):
					$insurance_cost = 7.15;
					break;
				case ( $contents_total <= 400 ):
					$insurance_cost = 9.05;
					break;
				case ( $contents_total <= 500 ):
					$insurance_cost = 10.95;
					break;
				case ( $contents_total <= 600 ):
					$insurance_cost = 12.85;
					break;
				case ( $contents_total <= 700 ):
					$insurance_cost = 14.75;
					break;
				case ( $contents_total <= 800 ):
					$insurance_cost = 16.60;
					break;
				case ( $contents_total <= 900 ):
					$insurance_cost = 18.50;
					break;
				case ( $contents_total <= 5000 ):
					$temp           = ceil( ( $contents_total - 900 ) / 100 );
					$insurance_cost = 18.50 + ( $temp * 1.90 );
					break;
				default:
					$insurance_cost = 0;
					break;
			}
		}
		return $insurance_cost;
	}
}
new WF_Shipping_USPS();
