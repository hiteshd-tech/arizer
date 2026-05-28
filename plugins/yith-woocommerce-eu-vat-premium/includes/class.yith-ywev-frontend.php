<?php // phpcs:ignore WordPress.NamingConventions
/**
 * Premium version class
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'YITH_YWEV_Frontend' ) ) {
	/**
	 * Admin class.
	 * The class manage all the admin behaviors.
	 *
	 * @since 1.0.0
	 */
	class YITH_YWEV_Frontend {

		/**
		 * Single instance of the class
		 *
		 * @var instance
		 * @since 1.0.0
		 */
		protected static $instance;

		/**
		 * Returns single instance of the class
		 *
		 * @since 1.0.0
		 */
		public static function get_instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor
		 *
		 * @access public
		 * @since  1.0.0
		 */
		public function __construct() {
			$this->includes();
			$this->init_hooks();
		}

		/**
		 * Includes
		 *
		 * @return void
		 */
		public function includes() {

		}

		/**
		 * Init_hooks
		 *
		 * @return void
		 */
		public function init_hooks() {

			add_action( 'woocommerce_checkout_order_processed', array( $this, 'store_checkout_order_data' ), 10, 3 );

			add_action( 'woocommerce_check_cart_items', array( $this, 'check_eu_customer_cart' ) );

			add_action( 'woocommerce_checkout_process', array( $this, 'check_eu_customer_checkout' ) );

			/**
			 * Enqueue plugin scripts
			 */
			add_action( 'wp_footer', array( $this, 'enqueue_scripts' ) );

			/**
			 * Check EU VAT numbers validity during checkout
			 */
			add_action( 'wp_ajax_check_eu_vat_number', array( $this, 'check_eu_vat_number_callback' ) );
			add_action( 'wp_ajax_nopriv_check_eu_vat_number', array( $this, 'check_eu_vat_number_callback' ) );

			/**
			 * Check for goods on current cart that should be VAT exempt
			 */
			add_filter( 'woocommerce_after_calculate_totals', array( $this, 'calculate_taxes_exemption' ) );

			/**
			 * Store additional data on checkout
			 */
			add_filter( 'yith_ywev_storing_data', array( $this, 'store_geo_data' ) );

			/**
			 * Show the amount of VAT tax that is removed from checkout when a valid EU VAT number is entered by a european customer
			 */
			add_action( 'woocommerce_review_order_before_order_total', array( $this, 'show_eu_vat_amount_on_checkout' ), 35 );

			add_action( 'woocommerce_after_checkout_validation', array( $this, 'check_country_confirmation' ) );

			add_action( 'woocommerce_after_checkout_validation', array( $this, 'check_mandatory_vat_number' ) );

			add_action( 'woocommerce_review_order_before_submit', array( $this, 'show_country_confirmation_field' ) );

			add_action( 'ywcsb_after_calculate_totals', array( $this, 'ywcsb_after_calculate_totals_call_back_yith_ywev' ), 10, 1 );

			add_filter( 'woocommerce_cart_shipping_method_full_label', array( $this, 'cart_shipping_method_full_label' ), 10, 2 );

			add_filter( 'woocommerce_get_tax_location', array( $this, 'ywev_woocommerce_get_tax_location' ), 10, 3 );

			add_filter( 'woocommerce_checkout_fields', array( $this, 'billing_company_trigger_update_checkout_on_change' ), 10, 1 );
		}

		/**
		 * Show a warning for eu customer when they go to cart page
		 */
		public function check_eu_customer_cart() {

			if ( $this->cart_contains_product_not_purchasable() ) {
				wc_add_notice( YITH_YWEV()->forbid_warning_message, 'notice' );

				return;
			}
		}

		/**
		 * Check_eu_customer_checkout
		 *
		 * @return void
		 */
		public function check_eu_customer_checkout() {

			if ( $this->cart_contains_product_not_purchasable() && YITH_YWEV()->is_checkout_forbidden ) {
				wc_add_notice( YITH_YWEV()->forbid_error_message, 'error' );

				return;
			}
		}

		/**
		 * Store_checkout_order_data
		 *
		 * @param order_id mixed    $order_id order_id.
		 * @param posted_data mixed $posted_data posted_data.
		 * @param order mixed       $order order.
		 * @return void
		 */
		public function store_checkout_order_data( $order_id, $posted_data, $order ) {

			if ( isset( $posted_data['billing_yweu_vat'] ) && '' === $posted_data['billing_yweu_vat'] && ! yith_ywev_is_module_active( 'ioss' ) ) {
				return;
			}

			$order_storing_data          = array();
			$order_storing_data['taxes'] = array();
			$order_storing_data_taxes    = &$order_storing_data['taxes'];

			$eu_vat_tax_used_list = get_option( 'ywev_eu_vat_tax_list', array() );

			$order = wc_get_order( $order_id );

			$line_items = $order->get_items( 'line_item' );

			foreach ( $line_items as $item_id => $item ) {

				$_product = is_object( $item ) ? $item->get_product() : '';

				if ( ! isset( $_product ) ) {
					continue;
				}

				$line_tax_data = isset( $item['line_tax_data'] ) ? $item['line_tax_data'] : '';

				$tax_data = maybe_unserialize( $line_tax_data );

				if ( isset( $tax_data['total'] ) ) {
					$tax_data_total = $tax_data['total'];

					foreach ( $tax_data_total as $key => $value ) {

						// check if tax rate is on the list of selected tax rate to be recorded for EU VAT reporting.
						if ( isset( $eu_vat_tax_used_list[ $key ] ) ) {
							if ( isset( $order_storing_data_taxes[ $key ] ) ) {
								$order_storing_data_taxes[ $key ] += $value;
							} else {
								$order_storing_data_taxes[ $key ] = $value;
							}
						}
					}
				}
			}

			// ... add data about customer location
			$location = WC()->customer->get_taxable_address();
			// the result should be an array as follow :
			// of array( $country, $state, $postcode, $city ) );.
			if ( is_array( $location ) && ( 4 === count( $location ) ) ) {
				$taxable_location['COUNTRY']   = $location[0];
				$taxable_location['STATE']     = $location[1];
				$taxable_location['POST_CODE'] = $location[2];
				$taxable_location['CITY']      = $location[3];

				$order_storing_data['Localization'] = $taxable_location;
			}

			// storing the taxes of the old behaviour of the plugin before version 1.3.3
			// this meta '_ywev_order_vat_paid' will store only the taxes.
			/**
			 * APPLY_FILTERS: yith_ywev_storing_data_taxes
			 *
			 * Filters order metadata '_ywev_order_vat_paid' value of list of selected tax rate to be recorded for EU VAT reporting.
			 *
			 * @param array $order_storing_data['taxes'] The array list of tax rates.
			 *
			 * @return array
			 *
			 */
			$order->update_meta_data( '_ywev_order_vat_paid', apply_filters( 'yith_ywev_storing_data_taxes', $order_storing_data['taxes'] ) );
			$order->save();

			/**
			 * APPLY_FILTERS: yith_ywev_storing_data
			 *
			 * Filters order sorting data.
			 *
			 * @param array $order_storing_data The array containing taxes and localizations.
			 *
			 * @return array
			 *
			 */
			$order_storing_data = apply_filters( 'yith_ywev_storing_data', $order_storing_data );

			if ( $order_storing_data['ywev_vat_exemption_amount'] > 0 ) {
				$order->update_meta_data( 'is_vat_exempt', 'yes' );
				$order->save();
			}

			foreach ( $order_storing_data as $key => $value ) {
				$order->update_meta_data( $key, $value );
				$order->save();
			}

			// Fix to change the shipping tax value to 0.
			foreach ( $order->get_items( 'shipping' ) as $shipping_item_id => $shipping_item_obj ) {

				if ( $order_storing_data['ywev_vat_exemption_amount'] > 0 ) {
					wc_update_order_item_meta( $shipping_item_id, 'taxes', wc_price( 0 ) );
				}
			}

		}

		/**
		 * Tell if the customer is from an EU country
		 *
		 * @return bool
		 */
		public function cart_contains_product_not_purchasable() {

			$taxable_address = WC()->customer->get_taxable_address();
			$country_code    = $taxable_address[0];

			if ( YITH_YWEV()->is_eu_country_code( $country_code ) && YITH_YWEV()->is_checkout_forbidden ) {
				return true;
			}

			return false;
		}

		/**
		 * Ywcsb_after_calculate_totals_call_back_yith_ywev
		 *
		 * @param order mixed $order order.
		 * @return void
		 */
		public function ywcsb_after_calculate_totals_call_back_yith_ywev( $order ) {
			$post_data_array = array();
			// Need $_POST['post_data'] to be set in order to extract checkout data.
			if ( isset( $_POST['post_data'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				parse_str( sanitize_text_field( wp_unslash( $_POST['post_data'] ) ), $post_data_array ); //phpcs:ignore WordPress.Security.NonceVerification
				$billing_country = isset( $post_data_array['billing_country'] ) ? $post_data_array['billing_country'] : '';
				$ywev_vat_number = isset( $post_data_array['billing_yweu_vat'] ) ? $post_data_array['billing_yweu_vat'] : '';

			} else {
				$billing_country = isset( $_POST['billing_country'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_country'] ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification
				$ywev_vat_number = isset( $_POST['billing_yweu_vat'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_yweu_vat'] ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification
			}

			$ywev_vat_number = str_replace( ' ', '', $ywev_vat_number );

			// Without billing country and VAT number, no exemption can be calculated.
			if ( $billing_country && $ywev_vat_number ) {

				// If the billing country is not an EU country, nothing has to be calculated.
				if ( YITH_YWEV()->is_eu_country_code( $billing_country ) ) {

					// Check if there is a VAT number and if it was validated, if it is affirmative, remove the taxes.
					if ( WC()->session->get( 'ywev_validated' ) === $this->get_full_vat_number( $ywev_vat_number, $billing_country ) ) {

						$geo_country = $this->get_geolocated_country_code();
						/**
						 * APPLY_FILTERS: yith_ywev_customer_taxes_exemption
						 *
						 * Filters if the customer has tax exemption.
						 *
						 * @param bool                    Default value: true.
						 * @param string $geo_country     Geolocalization country.
						 * @param string $billing_country Billing country.
						 *
						 * @return bool
						 */
						$remove_tax = apply_filters( 'yith_ywev_customer_taxes_exemption', true, $geo_country, $billing_country );

						if ( $remove_tax ) {

							if ( $order instanceof WC_Order ) {
								$save_order      = false;
								$tax_total       = 0;
								$tax_total_array = array();
								$tax_data        = array(
									'total'    => 0,
									'subtotal' => 0,
								);

								foreach ( $order->get_items() as $order_item_id => $order_item_data ) {

									$product_id = $order_item_data['product_id'];
									$product    = wc_get_product( $product_id );

									if ( ! $product->is_taxable() ) {
										continue;
									}

									$item_taxes = $order_item_data->get_taxes();
									if ( ! empty( $item_taxes['total'] ) ) {
										$tax_total += array_sum( $item_taxes['total'] );
										foreach ( $item_taxes['total'] as $tax_rate_id => $tax_amount ) {
											if ( ! isset( $tax_total_array[ $tax_rate_id ] ) ) {
												$tax_total_array[ $tax_rate_id ] = 0;
											}

											$tax_total_array[ $tax_rate_id ] += $tax_amount;
										}
									}
									$order_item_data->set_taxes( $tax_data );
									$order_item_data->save();
									$save_order = true;

								}

								if ( $save_order ) {
									$order_total_tax = $order->get_tax_totals();

									if ( ! empty( $order_total_tax ) ) {
										$order_total_tax_temp = $order_total_tax;
										foreach ( $order_total_tax_temp as $tax_id => $tax_object ) {
											if ( ! empty( $tax_total_array[ $tax_object->rate_id ] ) ) {
												$order_total_tax[ $tax_object->rate_id ] = ( $order_total_tax[ $tax_id ]->amount - $tax_total_array[ $tax_object->rate_id ] );
											}
										}

										foreach ( $order->get_taxes() as $tax_item_id => $tax ) {
											if ( isset( $order_total_tax[ $tax->get_rate_id() ] ) ) {
												$tax->set_tax_total( $order_total_tax[ $tax->get_rate_id() ] );
												$tax->save();
											}
										}
									}

									$order->set_total( $order->get_total() - $tax_total );
									$order->save();

								}
							}
						}
					}
				}
			}
		}

		/**
		 * Show a field for manual confirmation of the customer base location if the billing country does not match the (EU) geolocated country
		 */
		public function show_country_confirmation_field() {

			if ( ! isset( $_POST['country'] ) || ! isset( $_POST['post_data'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				return;
			}

			$post_data_array = explode( '&', $_POST['post_data'] );

			$vat_number_field = array();

			foreach ( $post_data_array as $values ) {

				$aux_array = explode( '=', $values );

				if ( 'billing_yweu_vat' === $aux_array[0] ) {
					$vat_number_field = array( $aux_array[0] => $aux_array[1] );
				}
			}

			if ( ! $vat_number_field['billing_yweu_vat'] ) {
				return;
			}

			$customer_country = $_POST['country'];

			if ( YITH_YWEV()->disable_exception_in_same_country && ( ( is_array( YITH_YWEV()->base_country ) && in_array( $customer_country, YITH_YWEV()->base_country, true ) ) || YITH_YWEV()->base_country === $customer_country ) ) {
				return;
			}

			if ( $this->need_country_confirmation( $customer_country ) ) {
				$countries = WC()->countries->get_countries();
				$country   = $countries[ $customer_country ];
				wc_get_template(
					'yith-eu-vat/country-confirmation.php',
					array(
						'country' => $country,
					),
					'',
					trailingslashit( YITH_YWEV_TEMPLATE_DIR )
				);
			}
		}

		/**
		 * Add scripts for dealing with checkout page elements
		 */
		public function enqueue_scripts() {
			if ( ! is_checkout() ) {
				return;
			}

			// Register and enqueue ajax calls related script file.
			wp_register_script(
				'ywev-checkout',
				/**
				 * APPLY_FILTERS: yith_ywev_script_checkout_register_url
				 *
				 * Filters the ywev-checkout.js file path.
				 *
				 * @param string Default path to the file.
				 *
				 * @return string
				 */
				apply_filters( 'yith_ywev_script_checkout_register_url', YITH_YWEV_SCRIPT_URL . yit_load_js_file( 'ywev-checkout.js' ) ),
				array( 'jquery' ),
				YITH_YWEV_VERSION,
				true
			);

			wp_localize_script(
				'ywev-checkout',
				'ywev',
				array(
					'eu_vat_field_enabled_countries'     => '["' . implode( '","', $this->get_country_for_vat_number_field() ) . '"]',
					'base_countries'                     => YITH_YWEV()->base_country,
					'geo_country'                        => $this->get_geolocated_country_code(),
					'mandatory_vat_number'               => YITH_YWEV()->mandatory_vat_number,
					'eu_vat_input_add_hyphen'            => apply_filters( 'yith_yweu_add_input_hypen', true ),
					'disable_vat_exception_same_country' => YITH_YWEV()->disable_exception_in_same_country,
					/**
					 * APPLY_FILTERS: yith_ywev_loader_gif
					 *
					 * Filters the loading gif path.
					 *
					 * @param string Default path to the image.
					 *
					 * @return string
					 */
					'loader'                             => apply_filters( 'yith_ywev_loader_gif', YITH_YWEV_ASSETS_URL . '/images/loading.gif' ),
					'message_country_conflicted'         => __( 'I confirm I reside in {user_country}', 'yith-woocommerce-eu-vat' ),
					'message_confirm_option1'            => __( 'Calculate normal tax rates.', 'yith-woocommerce-eu-vat' ),
					'message_confirm_option2'            => __( "I'm from", 'yith-woocommerce-eu-vat' ),
					'message_confirm_option2b'           => __( 'apply the EU VAT reverse charge.', 'yith-woocommerce-eu-vat' ),
				)
			);

			wp_enqueue_script( 'ywev-checkout' );
		}

		/**
		 * Get EU countries for whose the EU VAT field should be shown
		 *
		 * @return array
		 */
		public function get_country_for_vat_number_field() {

			$enabled_countries              = WC()->countries->get_european_union_countries( 'eu_vat' );
			$enable_vat_number_same_country = 'yes' === get_option( 'ywev_enable_vat_number_same_country', 'no' );

			// Include Northern Ireland code.
			$enabled_countries[] = 'NI';
			$enabled_countries[] = 'XI';

			if ( ! $enable_vat_number_same_country ) {

				$shop_base_location = YITH_YWEV()->base_country;

				if ( is_array( $shop_base_location ) ) {
					foreach ( $shop_base_location as $location ) {
						$key = array_search( $location, $enabled_countries, true );

						if ( ( $key ) !== false ) {
							unset( $enabled_countries[ $key ] );
						}
					}
				} else {
					$key = array_search( $shop_base_location, $enabled_countries, true );
					if ( ( $key ) !== false ) {
						unset( $enabled_countries[ $key ] );
					}
				}
			}

			/**
			 * APPLY_FILTERS: ywev_enabled_countries_for_vat_field
			 *
			 * Filters the list of countries whose the EU VAT field should be shown.
			 *
			 * @param array $enabled_countries Default array of EU countries.
			 *
			 * @return array
			 */
			return apply_filters( 'ywev_enabled_countries_for_vat_field', $enabled_countries );
		}

		/**
		 * Retrieve a vat number in format [country_code][vat_number]. Additional country code used in VAT number will be removed
		 *
		 * @param string $vat_number the VAT number.
		 * @param string $country    the country code.
		 *
		 * @return string
		 */
		public function get_full_vat_number( $vat_number, $country ) {

			if ( 'NI' === $country ) {
				$country = 'XI';
			}

			// Fix a problem with the Greece country code and VAT code.
			if ( 'GR' === $country ) {
				$country = 'EL';
			}

			if ( 0 === strpos( $vat_number, $country ) ) {
				$vat_number = substr( $vat_number, strlen( $country ) );
			}

			return $country . $vat_number;
		}

		/**
		 * Verify the if a VAT number is a valid EU VAT number
		 *
		 * @since  1.0
		 */
		public function check_eu_vat_number_callback() {

			$vat_number = isset( $_POST['vat_number'] ) ? str_replace( ' ', '', sanitize_text_field( wp_unslash( $_POST['vat_number'] ) ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification

			$selected_country = isset( $_POST['selected_country'] ) ? sanitize_text_field( wp_unslash( $_POST['selected_country'] ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification

			$shipping_country = isset( $_POST['shipping_country'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_country'] ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification

			$billing_company = isset( $_POST['billing_company'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_company'] ) ) : ''; //phpcs:ignore WordPress.Security.NonceVerification

			if ( isset( $vat_number ) && isset( $selected_country ) ) {

				// Include Northern Ireland code from WC as the VIES one that is XI.
				if ( 'NI' === $selected_country ) {
					$selected_country = 'XI';
				}

				// Check if current country is on EU country list or return.
				if ( ! YITH_YWEV()->is_eu_country_code( $selected_country ) ) {
					wp_send_json( array( 'code' => 0 ) );
				}

				if ( YITH_YWEV()->disable_exception_in_same_country && ( ( is_array( YITH_YWEV()->base_country ) && in_array( $selected_country, YITH_YWEV()->base_country, true ) ) || YITH_YWEV()->base_country === $selected_country ) ) {
					wp_send_json( array( 'code' => 0 ) );
				}

				// Fix a problem with the Greece country code and VAT code.
				if ( 'GR' === $selected_country ) {
					$selected_country = 'EL';
				}

				if ( 0 === strpos( $vat_number, $selected_country ) ) {
					$vat_number = substr( $vat_number, strlen( $selected_country ) );
				}
				$vat_number_merged = $selected_country . $vat_number;

				// Do not do another call to VIES server if the EU VAT was previously validated.
				$last_valid_vat_number = WC()->session->get( 'ywev_validated' );

				$matching_vat = $last_valid_vat_number === $vat_number_merged;
				/**
				 * APPLY_FILTERS: ywev_vat_already_validated_and_valid
				 *
				 * Filters the ywev-checkout.js file path.
				 *
				 * @param bool   $matching_vat Comparison if last valid VAT number is equal to the VAT number.
				 * @param string $shipping_country Customer's shipping country.
				 * @param string $billing_company  Customer's billing company.
				 *
				 * @return bool
				 */
				$already_validated_and_valid = apply_filters( 'ywev_vat_already_validated_and_valid', $matching_vat, $shipping_country, $billing_company );

				if ( $already_validated_and_valid ) {
					wp_send_json(
						array(
							'code'  => 1,
							'value' => __( 'Valid EU VAT number.', 'yith-woocommerce-eu-vat' ),
						)
					);
				}

				// Call VIES system.
				/**
				 * APPLY_FILTERS: ywev_vat_validation_response
				 *
				 * Filters VAT validity.
				 *
				 * @param bool   Default value from function check_eu_vat_number_validity.
				 * @param string $selected_country Chosen country.
				 * @param string $vat_number       VAT number.
				 * @param string $shipping_country Customer's shipping company.
				 * @param string $billing_company  Customer's billing company.
				 *
				 * @return bool
				 */
				$response = apply_filters( 'ywev_vat_validation_response', YITH_YWEV()->check_eu_vat_number_validity( $selected_country, $vat_number ), $selected_country, $vat_number, $shipping_country, $billing_company );

				$busy_reponse_code = ( get_option( 'ywev_busy_reponse', 'no' ) === 'yes' ) ? -3 : -2;

				if ( 'valid' === $response ) {
					WC()->session->set( 'ywev_validated', $vat_number_merged );
					wp_send_json(
						array(
							'code'  => 1,
							'value' => __( 'Valid EU VAT number.', 'yith-woocommerce-eu-vat' ),
						)
					);

				} elseif ( ( 'busy' === $response ) ) {
					wp_send_json(
						array(
							'code'  => $busy_reponse_code,
							'value' => sprintf( __( "The VAT number can't be validated at the moment.", 'yith-woocommerce-eu-vat' ), $vat_number_merged ),
						)
					);
				} else {
					wp_send_json(
						array(
							'code'  => - 1,
							/**
							 * APPLY_FILTERS: ywev_invalid_vat_message
							 *
							 * Filters invalid VAT message.
							 *
							 * @param string                    Default text.
							 * @param string $vat_number_merged Selected country code + VAT number.
							 * @param string $vat_number        VAT number.
							 * @param string $selected_country  Selected country code.
							 * @param bool   $response          check_eu_vat_number_validity function return.
							 *
							 * @return string
							 */
							/* translators: %s: vat_number_merged */
							'value' => apply_filters( 'ywev_invalid_vat_message', sprintf( __( "%s is not a valid EU VAT number or the VAT number can't be validated at the moment.", 'yith-woocommerce-eu-vat' ), $vat_number_merged ), $vat_number_merged, $vat_number, $selected_country, $response ),
						)
					);
				}
			}

			wp_send_json( array( 'code' => 0 ) );
		}


		/**
		 * Get the customer country code.
		 *
		 * @return bool|array the country code or false if something goes wrong
		 */
		public function get_geolocated_country_code() {

			$data = WC_Geolocation::geolocate_ip( $this->get_client_ip_address() );
			if ( is_array( $data ) && isset( $data['country'] ) ) {
				return $data['country'];
			}

			return false;
		}


		/**
		 * Extract client ip address
		 *
		 * @return string   ip address
		 */
		private function get_client_ip_address() {

			return getenv( 'HTTP_CLIENT_IP' ) ?:
				getenv( 'HTTP_X_FORWARDED_FOR' ) ?:
					getenv( 'HTTP_X_FORWARDED' ) ?:
						getenv( 'HTTP_FORWARDED_FOR' ) ?:
							getenv( 'HTTP_FORWARDED' ) ?:
								getenv ( 'REMOTE_ADDR' ); //phpcs:ignore
		}

		/**
		 * Calculate the tax exemption for goods on current cart.
		 *
		 * @param WC_Cart $cart current cart object.
		 *
		 * @return object cart
		 */
		public function calculate_taxes_exemption( $cart ) {

			$eu_vat_exempt_amount = 0;

			if ( class_exists( 'Phive_Deposits_Addon_Frontend' ) ) {

				$ph_deposits_class  = new Phive_Deposits_Addon_Frontend();
				$deferred_tax       = $ph_deposits_class->calculate_deferred_taxes_from_cart();
				$deferred_tax_value = reset( $deferred_tax );

				if ( $deferred_tax > 0 ) {
					$eu_vat_exempt_amount -= $deferred_tax_value;
				}
			}

			$post_data_array = array();

			// Need $_POST['post_data'] to be set in order to extract checkout data.
			if ( isset( $_POST['post_data'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				parse_str( sanitize_text_field( wp_unslash( $_POST['post_data'] ) ), $post_data_array ); //phpcs:ignore WordPress.Security.NonceVerification
				$billing_country  = isset( $post_data_array['billing_country'] ) ? $post_data_array['billing_country'] : '';
				$shipping_country = isset( $post_data_array['shipping_country'] ) ? $post_data_array['shipping_country'] : '';
				$billing_yweu_vat = isset( $post_data_array['billing_yweu_vat'] ) ? $post_data_array['billing_yweu_vat'] : '';
			} else {
				$billing_country  = isset( $_POST['billing_country'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_country'] ) ) : '';//phpcs:ignore WordPress.Security.NonceVerification
				$shipping_country = isset( $_POST['shipping_country'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_country'] ) ) : '';//phpcs:ignore WordPress.Security.NonceVerification
				$billing_yweu_vat = isset( $_POST['billing_yweu_vat'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_yweu_vat'] ) ) : '';//phpcs:ignore WordPress.Security.NonceVerification
			}

			if ( isset( $billing_yweu_vat ) && '' !== $billing_yweu_vat ) {
				$billing_yweu_vat = str_replace( ' ', '', $billing_yweu_vat );
			} else {
				$billing_yweu_vat = '';
			}

			if ( YITH_YWEV()->disable_exception_in_same_country && ( ( is_array( YITH_YWEV()->base_country ) && in_array( $billing_country, YITH_YWEV()->base_country, true ) ) || YITH_YWEV()->base_country === $billing_country ) ) {
				return;
			}

			$cart_shipping_taxes = $cart->get_shipping_taxes();
			$cart_shipping_tax   = $cart->get_shipping_tax();
			$cart_fees_array     = $cart->get_fees();
			$cart_totals_array   = $cart->get_totals();

			$shipping_taxes_key = array();
			// Without billing country and VAT number, no exemption can be calculated.
			if ( $billing_country && $billing_yweu_vat ) {

				// If the billing country is not an EU country, nothing has to be calculated.
				if ( YITH_YWEV()->is_eu_country_code( $billing_country ) ) {

					// Check if there is a VAT number and if it was validated, if it is affirmative, remove the taxes for goods.
					if ( WC()->session->get( 'ywev_validated' ) === $this->get_full_vat_number( $billing_yweu_vat, $billing_country ) ) {

						$geo_country = $this->get_geolocated_country_code();

						/**
						 * APPLY_FILTERS: yith_ywev_customer_taxes_exemption
						 *
						 * Filters if customer should be exempt from taxes.
						 *
						 * @param bool                    Default value: true.
						 * @param string $geo_country     Geolocated country code.
						 * @param string $billing_country Customer's chosen billing country.
						 *
						 * @return bool
						 */
						$remove_tax = apply_filters( 'yith_ywev_customer_taxes_exemption', true, $geo_country, $billing_country );

						if ( $remove_tax ) {

							foreach ( $cart->cart_contents as $cart_item_key => $values ) {

								$_product = $values['data'];

								if ( ! $_product->is_taxable() && ! $_product->is_shipping_taxable() ) {
									continue;
								}

								$line_tax_data = $values['line_tax_data'];

								$line_tax_data_total = $line_tax_data['total'];

								foreach ( $line_tax_data_total as $line_tax_data_key => $line_tax_data_values ) {
									$line_tax_data_values = round( $line_tax_data_values, wc_get_price_decimals() );

									$eu_vat_exempt_amount += $line_tax_data_values;

									$cart->set_cart_contents_tax( 0 );
									$cart->set_cart_contents_taxes( array( $line_tax_data_key => 0 ) );

									$cart->set_total_tax( 0 );
									$cart->set_subtotal_tax( 0 );

									// Necessary to display a zero tax in the order page.
									$cart->cart_contents[ $cart_item_key ]['line_tax_data']['total'][ $line_tax_data_key ]    = 0;
									$cart->cart_contents[ $cart_item_key ]['line_tax_data']['subtotal'][ $line_tax_data_key ] = 0;
								}
								/**
								 * Add exempt amount of the shipping.
								 */
								foreach ( $cart_shipping_taxes as $cart_shipping_taxes_key => $cart_shipping_taxes_value ) {
									// If the shipping tax has been added, not add it again.
									if ( ! in_array( $cart_shipping_taxes_key, $shipping_taxes_key, true ) ) {

										$eu_vat_exempt_amount += $cart_shipping_tax;

										$shipping_taxes_key[] = $cart_shipping_taxes_key;

										$cart->set_shipping_tax( 0 );
										$cart->set_shipping_taxes( array( $cart_shipping_taxes_key => 0 ) );

									}
								}

								if ( isset( $cart_fees_array ) ) {

									foreach ( $cart_fees_array as $key_fee => $value_fee ) {

										$fee_tax               = $value_fee->tax;
										$eu_vat_exempt_amount += $fee_tax;

										$fee_object = $cart_fees_array[ $key_fee ];

										$fee_object->tax      = 0;
										$fee_object->taxable  = 0;
										$fee_object->tax_data = array_map(
											function ( $val ) {
												return 0;
											},
											$fee_object->tax_data
										);

										$cart->set_fee_tax( 0 );
										$cart->set_fee_taxes( array( $key_fee => 0 ) );
									}
								}
							}

							$cart_total_ex_tax = $cart_totals_array['total'] - $eu_vat_exempt_amount;

							$cart->set_total( $cart_total_ex_tax );

							$cart->set_session();

							// Update the VAT exemption amount for the current cart.
							WC()->session->set( 'ywev_vat_exemption_amount', $eu_vat_exempt_amount );
						}
					}
				}
			}

			/**
			 * IOSS exemption
			 */
			if ( yith_ywev_is_module_active( 'ioss' ) ) {

				$base_country = YITH_WooCommerce_EU_VAT::get_instance()->base_country;

				$shipping_country_ioss = isset( $_POST['s_country'] ) ? sanitize_text_field( wp_unslash( $_POST['s_country'] ) ) : $shipping_country;//phpcs:ignore WordPress.Security.NonceVerification

				/**
				 * If the customer is from EU and the base country is outside EU
				 */

				/**
				 * APPLY_FILTER: yith_yweu_ioss_shipping_country_on_exemption
				 *
				 * Filter the shipping country when calculating the IOSS exemption, to allow using the billing or another country.
				 *
				 * @param string $shipping_country the shipping country
				 * @param string $billing_country the billing country
				 * @param array  $post_data_array the checkout data
				 *
				 * @return string
				 */
				if ( apply_filters( 'yith_yweu_ioss_shipping_country_on_exemption', $shipping_country_ioss, $billing_country, $post_data_array ) && YITH_YWEV()->is_eu_country_code( apply_filters( 'yith_yweu_ioss_shipping_country_on_exemption', $shipping_country_ioss, $billing_country, $post_data_array ) ) && ! YITH_YWEV()->is_eu_country_code( $base_country['0'] ) ) {

					$cart_total_without_virtuals = 0;

					foreach ( $cart->cart_contents as $cart_item_key => $values ) {

						if ( ! $values['data']->is_virtual() ) {

							$cart_total_without_virtuals += $values['line_subtotal'];
						}
					}

					$cart_total = $cart_total_without_virtuals;

					/**
					 * If the cart total without the taxes and excluding the shipping is above 150€, only physical products
					 */
					if ( $cart_total > get_option( 'ywev_ioss_threshold', '150' ) ) {

						foreach ( $cart->cart_contents as $cart_item_key => $values ) {

							$_product = $values['data'];

							/**
							 * Check if the product is no taxable or virtual
							 */
							if ( ! $_product->is_taxable() || $_product->is_virtual() ) {
								continue;
							}

							$eu_vat_tax_used_list = get_option( 'ywev_eu_vat_tax_list', array() );

							$line_tax_data = $values['line_tax_data'];

							$line_tax_data_total = $line_tax_data['total'];

							foreach ( $line_tax_data_total as $line_tax_data_key => $line_tax_data_values ) {

								$line_tax_data_values = round( $line_tax_data_values, wc_get_price_decimals() );

								// Check if the tax rate is on the list of tax rate monitored by the plugin.
								if ( isset( $eu_vat_tax_used_list[ $line_tax_data_key ] ) ) {

									$eu_vat_exempt_amount += $line_tax_data_values;

									$cart->set_cart_contents_tax( 0 );
									$cart->set_cart_contents_taxes( array( $line_tax_data_key => 0 ) );

									$cart->set_total_tax( 0 );
									$cart->set_subtotal_tax( 0 );

									// Necessary to display a zero tax in the order page.
									$cart->cart_contents[ $cart_item_key ]['line_tax_data']['total'][ $line_tax_data_key ]    = 0;
									$cart->cart_contents[ $cart_item_key ]['line_tax_data']['subtotal'][ $line_tax_data_key ] = 0;
								}
							}

							/**
							 * Add exempt amount of the shipping.
							 *
							 * Note: in the IOSS, the VAT exemption is only applied in the goods, not in the shipping or fees
							 */

							if ( 'yes' === get_option( 'ywev_ioss_shipping_tax_exemption', 'yes' ) ) {

								foreach ( $cart_shipping_taxes as $cart_shipping_taxes_key => $cart_shipping_taxes_value ) {

									if ( isset( $eu_vat_tax_used_list[ $cart_shipping_taxes_key ] ) ) {
										// If the shipping tax has been added, not add it again.
										if ( ! in_array( $cart_shipping_taxes_key, $shipping_taxes_key, true ) ) {

											$eu_vat_exempt_amount += $cart_shipping_tax;

											$shipping_taxes_key[] = $cart_shipping_taxes_key;

											$cart->set_shipping_total( $cart->get_shipping_total() - $cart->get_shipping_tax() );
											$cart->set_shipping_tax( 0 );
											$cart->set_shipping_taxes( array( $cart_shipping_taxes_key => 0 ) );
										}
									}
								}

								if ( isset( $cart_fees_array ) ) {

									foreach ( $cart_fees_array as $key_fee => $value_fee ) {

										$fee_tax               = $value_fee->tax;
										$eu_vat_exempt_amount += $fee_tax;

										$cart->set_fee_taxes( array( $key_fee => 0 ) );
									}

									$cart->set_fee_tax( 0 );
								}
							}
						}

						$cart_total_ex_tax = $cart_totals_array['total'] - $eu_vat_exempt_amount;

						$cart->set_total( $cart_total_ex_tax );

						$cart->set_session();

						WC()->session->set( 'ywev_vat_ioss_exemption_amount', $eu_vat_exempt_amount );

					}
				}
			}

			// Update the VAT exemption amount for the current cart.
			WC()->session->set( 'ywev_vat_exemption_amount', $eu_vat_exempt_amount );

			return $cart;
		}


		/**
		 * Get customer tax location depending on the OSS option
		 *
		 * @param string $location  Location.
		 * @param string $tax_class Tax class.
		 * @param object $customer  Customer.
		 *
		 * @return string
		 */
		public function ywev_woocommerce_get_tax_location( $location, $tax_class, $customer ) {

			$post_data = isset( $_POST['post_data'] ) ? $_POST['post_data'] : ''; // phpcs:ignore

			parse_str( $post_data, $result );

			$billing_country  = $result['billing_country'] ?? '';
			$billing_state    = $result['billing_state'] ?? '';
			$billing_postcode = $result['billing_postcode'] ?? '';
			$billing_city     = $result['billing_city'] ?? '';
			$vat_number       = $result['billing_yweu_vat'] ?? '';
			$company_name     = $result['billing_company'] ?? '';

			$eu_vat_exempt_amount = isset( WC()->session ) && WC()->session->has_session() ? WC()->session->get( 'ywev_vat_exemption_amount' ) : 0;

			if ( '' !== $vat_number || '' !== $company_name || $eu_vat_exempt_amount > 0 ) {
				return $location;
			}

			// If the OSS threshold is less than 10k, use the default location for the taxes.
			/**
			 * APPLY_FILTERS: yith_ywev_oss_threshold_value
			 *
			 * Filters the amount needed to get the threshold order.
			 *
			 * @param int Threshold value. Default value: 10000.
			 *
			 * @return int
			 */
			if ( yith_ywev_is_module_active( 'oss' ) && 'no' === get_option( 'ywev_oss_force', 'no' ) && apply_filters( 'yith_yweu_allow_oss_tax_localization', true, $billing_country, $billing_state, $billing_city, $billing_postcode, $company_name ) && get_option( 'yith_ywev_oss_threshold' ) < apply_filters( 'yith_ywev_oss_threshold_value', 10000 ) && YITH_YWEV()->is_eu_country_code( $location['0'] ) ) {

				if ( get_option( 'woocommerce_tax_based_on' ) === 'base' ) {
					return $location;
				} else {

					$base_country  = WC()->countries->get_base_country();
					$base_state    = WC()->countries->get_base_state();
					$base_postcode = WC()->countries->get_base_postcode();
					$base_city     = WC()->countries->get_base_city();

					$location['0'] = $base_country;
					$location['1'] = $base_state;
					$location['2'] = $base_postcode;
					$location['3'] = $base_city;

					return $location;
				}
			}

			// If the OSS threshold is more than 10k, use the customer location for the taxes.
			/**
			 * APPLY_FILTERS: yith_ywev_oss_threshold_value
			 *
			 * Filters the amount needed to get the threshold order.
			 *
			 * @param int Threshold value. Default value: 10000.
			 *
			 * @return int
			 */
			if ( is_checkout() && yith_ywev_is_module_active( 'oss' ) && 'yes' === get_option( 'ywev_oss_force', 'no' ) ||  YITH_YWEV()->is_eu_country_code( $billing_country ) && yith_ywev_is_module_active( 'oss' ) && get_option( 'yith_ywev_oss_threshold' ) > apply_filters( 'yith_ywev_oss_threshold_value', 10000 ) && get_option( 'woocommerce_tax_based_on' ) === 'base' ) {

				$base_country = YITH_WooCommerce_EU_VAT::get_instance()->base_country;

				if ( get_option( 'woocommerce_tax_based_on' ) !== 'base' ) {
					return $location;
				} else {
					if ( '' === $billing_country && $base_country !== $billing_country ) {
						$location['0'] = $billing_country;
						$location['1'] = $billing_state;
						$location['2'] = $billing_postcode;
						$location['3'] = $billing_city;

						return $location;
					}
				}
			}

			return $location;
		}

		/**
		 * Update the order totals when the company field is updated
		 *
		 * @param array $fields Fields.
		 *
		 * @return array
		 */
		public function billing_company_trigger_update_checkout_on_change( $fields ) {

			$fields['billing']['billing_company']['class'][] = 'update_totals_on_change';

			return $fields;
		}

		/**
		 * Check if there is a need for asking a country confirmation
		 *
		 * @param string $customer_country_code the country code selected by the customer.
		 *
		 * @return bool
		 */
		public function need_country_confirmation( $customer_country_code ) {

			$ask_confirmation = false;

			$geo_located_country = $this->get_geolocated_country_code();

			if ( ( $geo_located_country !== $customer_country_code ) && ( YITH_YWEV()->is_eu_country_code( $customer_country_code ) || YITH_YWEV()->is_eu_country_code( $geo_located_country ) ) ) {
				$ask_confirmation = true;
			}

			/**
			 * APPLY_FILTERS: yith_ywev_need_country_confirmation
			 *
			 * Filters if is needed to ask a country confirmation.
			 *
			 * @param bool $ask_confirmation        Ask or not country confirmation.
			 * @param string $customer_country_code The country code selected by the customer.
			 *
			 * @return bool
			 */
			return apply_filters( 'yith_ywev_need_country_confirmation', $ask_confirmation, $customer_country_code );
		}

		/**
		 * Prevent the checkout processing if there are conflicts between the country geo located and the country the user set as billing country and one
		 * of them in an EU country
		 */
		public function check_country_confirmation() {

			if ( ! isset( $_POST['billing_country'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				return;
			}

			if ( ! isset( $_POST['billing_yweu_vat'] ) || empty( $_POST['billing_yweu_vat'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				return;
			}

			if ( YITH_YWEV()->disable_exception_in_same_country && ( ( is_array( YITH_YWEV()->base_country ) && in_array( $_POST['billing_country'], YITH_YWEV()->base_country, true ) ) || YITH_YWEV()->base_country === $_POST['billing_country'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return;
			}

			$billing_country     = sanitize_text_field( wp_unslash( $_POST['billing_country'] ) ); //phpcs:ignore WordPress.Security.NonceVerification
			$manual_confirmation = false;
			$country_conflict    = $this->need_country_confirmation( $billing_country );

			if ( $country_conflict ) {
				// Check for manual confirmation input.
				if ( isset( $_POST['ywev-country-confirmation'] ) && ( 'on' === $_POST['ywev-country-confirmation'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
					$manual_confirmation = true;
				} else {
					/**
					 * APPLY_FILTERS: yith_ywev_country_not_match_notification
					 *
					 * Filters country doesn't match notification message.
					 *
					 * @param string Country not matching notice message set by the admin in the plugin settings.
					 *
					 * @return string
					 */
					wc_add_notice( apply_filters( 'yith_ywev_country_not_match_notification', YITH_YWEV()->country_confirmation_message ), 'error' );

					return;
				}
			}

			WC()->session->set( 'ywev_country_conflicted', $country_conflict );
			WC()->session->set( 'billing_yweu_vat', isset( $_POST['billing_yweu_vat'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_yweu_vat'] ) ) : '' ); //phpcs:ignore WordPress.Security.NonceVerification
			WC()->session->set( 'ywev_country_confirmed', $manual_confirmation );
		}

		/**
		 * Check if a mandatory VAT number was submitted by the user at checkout, or stop it.
		 */
		public function check_mandatory_vat_number() {

			$billing_country = isset( $_POST['billing_country'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_country'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

			$enable_vat_number_same_country = 'yes' === get_option( 'ywev_enable_vat_number_same_country', 'no' );

			if ( ! YITH_YWEV()->mandatory_vat_number || ! YITH_YWEV()->is_eu_country_code( $billing_country ) ) {
				return;
			}

			if ( $billing_country === YITH_YWEV()->base_country && ! $enable_vat_number_same_country ){
				return;
			}

			if ( ! isset( $_POST['billing_yweu_vat'] ) || ! sanitize_text_field( wp_unslash( $_POST['billing_yweu_vat'] ) ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				/**
				 * APPLY_FILTERS: yith_ywev_missing_mandatory_vat_number_notification
				 *
				 * Filters missing mandatory VAT number notification message.
				 *
				 * @param string Missing mandatory VAT number notice message set by the admin in the plugin settings.
				 *
				 * @return string
				 */
				wc_add_notice( apply_filters( 'yith_ywev_missing_mandatory_vat_number_notification', YITH_YWEV()->missing_mandatory_vat_number_message ), 'error' );

				return;
			}
		}

		/**
		 * Store additional data related to EU VAT laws on checkout
		 *
		 * @param order_storing_data $order_storing_data order_storing_data.
		 */
		public function store_geo_data( $order_storing_data ) {

			$order_storing_data['eu_vat_amount']      = WC()->session->get( 'ywev_vat_exemption_amount' );
			$order_storing_data['eu_vat_ioss_amount'] = WC()->session->get( 'ywev_vat_ioss_exemption_amount' );
			$order_storing_data['vat_number']         = WC()->session->get( 'billing_yweu_vat' );
			$order_storing_data['country_confirmed']  = WC()->session->get( 'ywev_country_confirmed' );

			$taxable_location = &$order_storing_data['Localization'];

			if ( ! isset( $taxable_location ) ) {
				return;
			}

			$taxable_location['GEO_COUNTRY'] = $this->get_geolocated_country_code();
			$taxable_location['IP_ADDRESS']  = $this->get_client_ip_address();

			return $this->unserialize_order_storing_data( $order_storing_data );
		}

		/**
		 * Unserualize $order_storing_data
		 *
		 * @param order_storing_data_serialized $order_storing_data_serialized order_storing_data_serialized.
		 *
		 * @return array
		 */
		public function unserialize_order_storing_data( $order_storing_data_serialized ) {

			$order_storing_data['ywev_vat_exemption_amount']      = $order_storing_data_serialized['eu_vat_amount'];
			$order_storing_data['ywev_vat_ioss_exemption_amount'] = $order_storing_data_serialized['eu_vat_ioss_amount'];
			$order_storing_data['yweu_billing_vat']               = $order_storing_data_serialized['vat_number'];
			$order_storing_data['ywev_country_confirmed']         = $order_storing_data_serialized['country_confirmed'];

			$taxable_location = $order_storing_data_serialized['Localization'];

			$order_storing_data['ywev_COUNTRY']   = $taxable_location['COUNTRY'];
			$order_storing_data['ywev_STATE']     = $taxable_location['STATE'];
			$order_storing_data['ywev_POST_CODE'] = $taxable_location['POST_CODE'];
			$order_storing_data['ywev_CITY']      = $taxable_location['CITY'];

			$order_storing_data['ywev_GEO_COUNTRY'] = $taxable_location['GEO_COUNTRY'];
			$order_storing_data['ywev_IP_ADDRESS']  = $taxable_location['IP_ADDRESS'];

			return $order_storing_data;
		}

		/**
		 * Show the amount of VAT tax that is removed from checkout when a valid EU VAT number is entered by a european customer
		 */
		public function show_eu_vat_amount_on_checkout() {

			$eu_vat_exempt_amount      = WC()->session->get( 'ywev_vat_exemption_amount' );
			$eu_vat_ioss_exempt_amount = WC()->session->get( 'ywev_vat_ioss_exemption_amount' );

			if ( $eu_vat_exempt_amount > 0 ) :

				if ( yith_ywev_is_module_active( 'ioss' ) && $eu_vat_ioss_exempt_amount > 0 ) {

					$text = get_option( 'ywev_ioss_message', esc_html__( 'Above IOSS limit (VAT & duties will be collected by delivery service)', 'yith-woocommerce-eu-vat' ) )
					?>
					<tr class="eu-vat-amount">
						<th><?php echo wp_kses_post( $text ); ?></th>
						<td>
							<del><span class="amount"><?php echo wp_kses( wc_price( $eu_vat_exempt_amount ), 'post' ); ?></span></del>
						</td>
					</tr>
					<?php
				} else {
					?>
					<tr class="eu-vat-amount">
						<th><?php esc_html_e( 'EU VAT exempted', 'yith-woocommerce-eu-vat' ); ?></th>
						<td>
							<del><span class="amount"><?php echo wp_kses( wc_price( $eu_vat_exempt_amount ), 'post' ); ?></span></del>
						</td>
					</tr>
					<?php
				}

			endif;
		}

		/**
		 * Remove vat from shipping if the Vat number is correct
		 *
		 * @param String           $label lavel.
		 * @param WC_Shipping_Rate $method method.
		 *
		 * @return string
		 */
		public function cart_shipping_method_full_label( $label, $method ) {

			$value = WC()->session->get( 'ywev_vat_exemption_amount' );

			$eu_vat_ioss_exempt_amount = WC()->session->get( 'ywev_vat_ioss_exemption_amount' );

			if ( $value && ! $eu_vat_ioss_exempt_amount ) {
				$label = $method->get_label();
				if ( $method->cost > 0 ) {
					$label .= ': ' . wc_price( $method->cost );
				}
				/**
				 * APPLY_FILTERS: yith_ywev_add_label_shipping_tax
				 *
				 * Filters if should include the Ex Tax label when removing VAT from shipping.
				 *
				 * @param bool Default value: false.
				 *
				 * @return bool
				 */
				if ( apply_filters( 'yith_ywev_add_label_shipping_tax', false ) && $method->get_shipping_tax() > 0 && wc_prices_include_tax() ) {
					$label .= ' <small class="tax_label">' . WC()->countries->ex_tax_or_vat() . '</small>';
				}
			}

			return $label;
		}
	}
}
