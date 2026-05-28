<?php
/**
 * Shipping Controller for WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'PH_WC_CP_Shipping_Controller' ) ) {

	/**
	 * Common Utils Class.
	 */
	class PH_WC_CP_Shipping_Controller {

		/**
		 * General variables
		 */
		public $settings, $id, $instance_id, $instance_settings, $endpoint, $found_rates;

		/**
		 * Wordpress setting variables
		 */
		public $wp_date_format;

		/**
		 * Common Utils Class Constructor.
		 */
		public function __construct( $settings, $instance_id = '' ) {

			$this->settings  	= $settings;
			$this->instance_id  = $instance_id;
			$this->endpoint	 	= ($this->settings['production']) ? "https://soa-gw.canadapost.ca/rs/" : "https://ct.soa-gw.canadapost.ca/rs/";

			// Show Estimated Delivery.
			if( $this->settings['show_delivery_time'] ) {
				
				$this->wp_date_format = get_option( 'date_format' );
			}
		}

		/**
		 * Calculates the shipping rates for Canada Post based on the provided package details.
		 *
		 * @param array $package The package details including contents and destination.
		 * @param array $package_requests Optional. The package requests to use. If not provided, they will be generated.
		 * @param bool $ph_show_all_shipping_methods Optional. Whether to show all shipping methods. Default false.
		 *
		 * @return array The calculated shipping rates.
		 */
		public function calculate_canadapost_shipping_rates( $package = array(), $order_id = '', $package_requests = array(), $ph_show_all_shipping_methods = false ) {
			
			global $woocommerce;

			$shipping_method_instance_id = false;
			$total_quantity = 0;
			$invoker		= '';
			$this->id		= WF_CANADAPOST_ID;

			if( !empty( $this->instance_id ) ) {

				$this->id	= PH_WC_CP_SHIPPING_ZONE;
				$invoker 	= ' Shipping Zone ';

				$settings_helper = new PH_WC_CP_Settings_Helper( $this->instance_id );
				$this->instance_settings = $settings_helper->settings;

				// If instance_id is present. Then take services from respective zone instances.
				$this->settings['services'] = $this->instance_settings['services'];

				// Instance setting value to add instance id along with shipping method meta.
				$shipping_method_instance_id = $this->instance_settings['shipping_method_instance_id'];
			}
			
			foreach( $package['contents'] as $key => $content ) {
				$total_quantity += $content['quantity'];
			}

			// Check for Postal Code for US & CA before triggering Calculate Shipping
			if( in_array( $package['destination']['country'], PH_WC_CP_Constants::POSTAL_CODE_COUNTRIES ) && empty($package['destination']['postcode']) ) {
				return;
			}
			
			// Outside Canada only Signature (SO) and Coverage (COV) options are available
			if( 'CA' !== $package['destination']['country'] ) {
				$this->settings['options'] = array_intersect( $this->settings['options'], array( 'SO', 'COV' ) );
			}

			// Deliver to Post Office is available within Canada
			if(  'CA' === $package['destination']['country'] && ! is_admin() ) {
				
				if( in_array( 'D2PO', $this->settings['options'] ) ) {
					$deliver_to_PO_obj = new Ph_Canada_Post_Deliver_To_Post_Office( $this->settings );
					$deliver_to_PO_obj->get_nearest_post_office( $package['destination'], $this->settings['production'], $this->settings );
				}
			}

			// If customer selects for Deliver to PO option then only send D2PO in rate request
			if( ! isset($package['ph_canada_post_deliver_to_po']) ){
				
				$d2po_key = array_search( 'D2PO', $this->settings['options'] );
				
				if( $d2po_key !== false ) {
					unset($this->settings['options'][$d2po_key]);
				}
			}

			$this->found_rates = array();
			$headers		   = PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.ship.rate+xml', 'application/vnd.cpc.ship.rate+xml' );

			if ( empty($package_requests) ) {

				$package_generator = new PH_WC_CP_Package_Generator( $this->settings );
				$package_requests  = $package_generator->ph_get_package_requests( $package );
			}

			libxml_use_internal_errors( true );

			PH_WC_CP_Common::ph_add_notice( 
				__('Canada Post is in Development mode or WP DEBUG is on - note, returned services may not match those set in settings. Production mode will not have this problem. To hide these messages, turn off debug mode in the settings.', 'wf-shipping-canada-post'), 
				$this->settings['debug'], 
				$this->settings['silent_debug']
			);

			if ( $package_requests ) {

				foreach ( $package_requests as $key => $package_request ) {

					$request  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
					$request .= '<mailing-scenario xmlns="http://www.canadapost.ca/ws/ship/rate">' . "\n";
					$request .= $package_request;
					$request .= $this->ph_get_request( $package );
					$request .= '</mailing-scenario>' . "\n";
					$request = apply_filters( 'xa_canadapost_rate_request', $request, $package );

					$transient	     = 'cp_quote_' . md5( $request );
					$cached_response = get_transient( $transient );
			
					if ( false !== $cached_response ) {

						$response = $cached_response;

						$this->ph_add_notice_and_debug_logs( $headers, $request, $response, $invoker, $order_id, ' CACHED ' );

					} else {
						$response = wp_remote_post( $this->endpoint.'/ship/price',
							array(
								'method'		=> 'POST',
								'timeout'		=> 70,
								'sslverify'		=> 0,
								'headers'		=> $headers,
								'body'			=> $request
							)
						);
						
						if ( is_wp_error( $response ) ) {
							
							PH_WC_CP_Common::ph_add_notice( __('Canada Post' . $invoker .  'RESPONSE ERROR: ','wf_shipping-canada-post') . '<pre>' . print_r( $response , true ) . '</pre>' );
							$response = '';
						}
						// Store result in case the request is made again
						else if ( ! empty( $response['body'] ) ) {
							$response = $response['body'];

							// Calculate transient expiration time (in seconds)
							$transient_time 	= ((int) $this->settings['canada_post_rate_caching']) * 60 * 60;

							set_transient($transient, $response, $transient_time);	
						} else {
							$response = '';
						}

						$this->ph_add_notice_and_debug_logs( $headers, $request, $response, $invoker, $order_id );
					}

					$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );

					if ( ! $xml ) {
						PH_WC_CP_Common::ph_add_notice( __('Canada Post' . $invoker . ': Failed loading XML','wf_shipping-canada-post') );
					}

					if ( $xml && $xml->{'price-quotes'} ) {
						$price_quotes = $xml->{'price-quotes'}->children( 'http://www.canadapost.ca/ws/ship/rate' );

						if ( $price_quotes->{'price-quote'} ) {
							foreach ( $price_quotes as $quote ) {

								$rate_code = strval( $quote->{'service-code'} );

								// Skipping INT.SP.AIR and INT.SP.SURF services when total cart quantity is greater than 8
								if( $total_quantity > 8 && in_array( $rate_code, array('INT.SP.AIR','INT.SP.SURF') ) ) {
									continue;
								}

								// When instance_id is present and add shipping instance id to shipping method setting is enabled.
								if( !empty( $this->instance_id ) && $shipping_method_instance_id ) {

									$rate_id   = $this->id . ':' . $rate_code . ':' . $this->instance_id;	
								} else {

									$rate_id   = $this->id . ':' . $rate_code;
								}
								
								$costType = ( 'new_base' === $this->settings['use_cost'] ) ? 'base' : ( ( 'excl_taxes' === $this->settings['use_cost'] ) ? 'due' : $this->settings['use_cost'] );

								$rate_cost = (float) $quote->{'price-details'}->{$costType};

								// Add any adjustments
								if ( 'base' === $costType && 'new_base' !== $this->settings['use_cost'] ) {
									$adjustments = (array) $quote->{'price-details'}->{'adjustments'};
									
									if ( $adjustments ) {
										foreach ( $adjustments as $adjustment ) {

											if( is_array( $adjustment) ) {

												foreach( $adjustment as $adjustmentItem ) {
													$adjustmentItem = (array) $adjustmentItem;
													if ( ! empty( $adjustmentItem['adjustment-cost'] && in_array( $adjustmentItem['adjustment-code'], $this->settings['adjustment_code'] )) ) {
														$rate_cost += $adjustmentItem['adjustment-cost'];
													}
												}

											} else {

												$adjustment = (array) $adjustment;
												if ( ! empty( $adjustment['adjustment-cost'] ) && in_array( $adjustment['adjustment-code'], $this->settings['adjustment_code'] ) ) {
													$rate_cost += $adjustment['adjustment-cost'];
												}
											}
										}
									}

								}

								// Deducting tax if rate cost is set as due and exclude tax is enabled
								$taxes = (array) $quote->{'price-details'}->{'taxes'};
								
								if( ( 'excl_taxes' === $this->settings['use_cost'] ) && !empty( $taxes ) ) {

									foreach( $taxes as $taxAmount ) {
										$rate_cost -= $taxAmount;
									}
								}
								
								if ( ! empty( PH_WC_CP_Constants::CANADA_POST_SERVICES[ $rate_code ] ) ) {
									$rate_name = (string) PH_WC_CP_Constants::CANADA_POST_SERVICES[ $rate_code ];
								} else {
									$rate_name = (string) $quote->{'service-name'};
								}

								// Custom name for the service
								if ( ! empty( $this->settings['services'][ $rate_code ]['name'] ) ) {
									$rate_name = $this->settings['services'][ $rate_code ]['name'];
								}
								$est_delivery = '';
								
								// Get time
								if ( $this->settings['show_delivery_time'] ) {

									$transmit_time = (string) $quote->{'service-standard'}->{'expected-delivery-date'};

									$delivery_time_delay = apply_filters('ph_canada_post_delivery_time_delay', $this->settings['delivery_time_delay'], $package);

									if ( $transmit_time ) {

										if ( $delivery_time_delay ) {

											$est_delivery =  sprintf( __( '%s - %s ', 'wf-shipping-canada-post' ), date_i18n( $this->wp_date_format, strtotime($transmit_time)), date_i18n($this->wp_date_format, strtotime("+$delivery_time_delay day", strtotime($transmit_time)) ));
										} else {
											$est_delivery =  sprintf( __( ' %s ', 'wf-shipping-canada-post'),  date_i18n( $this->wp_date_format, strtotime($transmit_time) ));
										}
									}
								}
								
								$this->ph_prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost, $ph_show_all_shipping_methods, $est_delivery );
							}
						}
					} else {
						
						// No rates
						if($xml && isset($xml->messages->message->description)){

							PH_WC_CP_Common::ph_add_notice( (string)$xml->messages->message->description, $this->settings['debug'], $this->settings['silent_debug'] );
							PH_WC_CP_Common::ph_add_debug_log( (string)$xml->messages->message->description, $this->settings['debug'] );

							if( is_admin() ) {

								ph_canadapost_admin_notice::add_notice( (string)$xml->messages->message->description, $this->settings['debug'] );

								PH_WC_CP_Common::ph_add_debug_log( __( '----------------- Canada Post Rate Error -----------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
								PH_WC_CP_Common::ph_add_debug_log( (string)$xml->messages->message->description, $this->settings['debug'] );
							}

						} else {
							PH_WC_CP_Common::ph_add_notice( __('Invalid request. Ensure a valid shipping destination has been chosen on the cart/checkout page.', 'wf-shipping-canada-post' ), $this->settings['debug'], $this->settings['silent_debug'] );
							PH_WC_CP_Common::ph_add_debug_log( __('Invalid request. Ensure a valid shipping destination has been chosen on the cart/checkout page.', 'wf-shipping-canada-post' ), $this->settings['debug'] );
						}
					}
				}
			}

			// Ensure rates were found for all packages.
			if ( $this->found_rates ) {
				
				foreach ( $this->found_rates as $key => $value ) {
					if ( $value['packages'] < sizeof( $package_requests ) )
						unset( $this->found_rates[ $key ] );
				}
			}

			// Letter mail for Canada Post Shipping Zone has to be implemented.
			if ( ! empty( $this->settings['lettermail'] ) && empty( $this->instance_id ) && !is_admin() ) {

				if( !class_exists( 'PH_WC_CP_Lettermail_Rate' )) {
					include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/letter-mail-and-post/class-ph-wc-cp-lettermail-rate.php';
				}

				// LetterMail Rate object.
				$lettermail_obj = new PH_WC_CP_Lettermail_Rate( $this->settings, $this->instance_id, $shipping_method_instance_id );

				if ( in_array( 'standard', $this->settings['lettermail'] ) ) {
					
					$lettermail_rate = $lettermail_obj->ph_calculate_lettermail_rate( $package );
					
					if ( $lettermail_rate )
						$this->found_rates[ $lettermail_rate['id'] ] = $lettermail_rate;

				}

				if ( in_array( 'registered', $this->settings['lettermail'] ) ) {
					
					$lettermail_rate = $lettermail_obj->ph_calculate_lettermail_rate( $package, true );
					
					if ( $lettermail_rate )
						$this->found_rates[ $lettermail_rate['id'] ] = $lettermail_rate;
				}
			}

			// Letter post for Canada Post Shipping Zone has to be implemented.
			if ( !empty( $this->settings['letterpost'] ) && empty( $this->instance_id ) && !is_admin() ) {

				if( !class_exists( 'PH_WC_CP_Letterpost_Rate' )) {
					include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/letter-mail-and-post/class-ph-wc-cp-letterpost-rate.php';
				}

				// LetterPost Rate object.
				$letterpost_obj = new PH_WC_CP_Letterpost_Rate( $this->settings, $this->instance_id, $shipping_method_instance_id );

				if ( in_array( 'usa_standard', $this->settings['letterpost'] ) && 'US' === $package['destination']['country'] ) {

					$letterpost_rate = $letterpost_obj->ph_calculate_letterpost_rate( $package, false, false );

					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;

				}

				if ( in_array( 'int_standard', $this->settings['letterpost'] ) && 'US' != $package['destination']['country'] ) {

					$letterpost_rate = $letterpost_obj->ph_calculate_letterpost_rate( $package, true, false );

					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;
				}

				if ( in_array( 'int_registered', $this->settings['letterpost'] ) && 'US' != $package['destination']['country'] ) {

					$letterpost_rate = $letterpost_obj->ph_calculate_letterpost_rate( $package, true, true );
					
					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;
				}
			}
			return $this->found_rates;
		}

		/**
		 * Generates the Canada Post request XML for the given package.
		 *
		 * @param array $package The package information.
		 *
		 * @return string The generated request XML.
		 */
		public function ph_get_request( $package ) {

			$request  = '	<origin-postal-code>' . apply_filters( 'wc_shipping_canada_post_origin', str_replace( ' ', '', strtoupper( $this->settings['origin'] ) ), $package, $this ) . '</origin-postal-code>' . "\n";
	
			if ( 'counter' === $this->settings['quote_type'] ) {	
				$request .= '	<quote-type>' . $this->settings['quote_type'] . '</quote-type>' . "\n";
			} else {
				$request .= '	<customer-number>' . $this->settings['customer_number'] . '</customer-number>' . "\n";
			
				if ( $this->settings['contract_number'] ) {
					$request .= '	<contract-id>' . $this->settings['contract_number'] . '</contract-id>' . "\n";
				}
			}
	
			$request .= '	<destination>' . "\n";
	
			// The destination
			switch ( $package['destination']['country'] ) {
				case "CA" :
					$request .= '		<domestic>' . "\n";
					$request .= '			<postal-code>' . str_replace( ' ', '', strtoupper( $package['destination']['postcode'] ) ) . '</postal-code>' . "\n";
					$request .= '		</domestic>' . "\n";
				break;
				case "US" :
				// Canada Post doesn't support Puerto Rico as a Country, US should be passed as country and PR as state
				case "PR" : 
					$request .= '		<united-states>' . "\n";
					$request .= '			<zip-code>' . str_replace( ' ', '', strtoupper( $package['destination']['postcode'] ) ) . '</zip-code>' . "\n";
					$request .= '		</united-states>' . "\n";
				break;
				default :
					$request .= '		<international>' . "\n";
					$request .= '			<country-code>' . $package['destination']['country'] . '</country-code>' . "\n";
					$request .= '		</international>' . "\n";
				break;
			}
	
			$request .= '	</destination>' . "\n";
			// End destination
	
			return $request;
		}

		/**
		 * Prepares and stores the shipping rate.
		 *
		 * @param string $rate_code The code of the rate.
		 * @param string $rate_id The ID of the rate.
		 * @param string $rate_name The name of the rate.
		 * @param float $rate_cost The cost of the rate.
		 * @param bool $ph_show_all_shipping_methods Whether to show all shipping methods.
		 * @param string $est_delivery Optional. The estimated delivery time.
		 *
		 * @return void
		 */
		public function ph_prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost, $ph_show_all_shipping_methods, $est_delivery = '' ) {

			// Cost adjustment % & Don't apply rate adjustment on back end rates
			if ( ! empty( $this->settings['services'][ $rate_code ]['adjustment_percent'] ) && ! isset($_GET['ph_canada_post_generate_packages_rates']) ) {

				$sign = substr( $this->settings['services'][ $rate_code ]['adjustment_percent'], 0, 1 );
	
				if ( $sign == '-' ) {
					$rate_cost = $rate_cost - ( $rate_cost * ( floatval( substr( $this->settings['services'][ $rate_code ]['adjustment_percent'], 1 ) ) / 100 ) );
				} else {
					$rate_cost = $rate_cost + ( $rate_cost * ( floatval( $this->settings['services'][ $rate_code ]['adjustment_percent'] ) / 100 ) );
				}
	
				if ( $rate_cost < 0 )
					$rate_cost = 0;
			}
	
			// Cost adjustment & Don't apply rate adjustment on back end rates
			if ( ! empty( $this->settings['services'][ $rate_code ]['adjustment'] ) && ! isset($_GET['ph_canada_post_generate_packages_rates']) ) {

				$sign = substr( $this->settings['services'][ $rate_code ]['adjustment'], 0, 1 );
	
				if ( $sign == '-' ) {
					$rate_cost = $rate_cost - floatval( substr( $this->settings['services'][ $rate_code ]['adjustment'], 1 ) );
				} else {
					$rate_cost = $rate_cost + floatval( $this->settings['services'][ $rate_code ]['adjustment'] );
				}
	
				if ( $rate_cost < 0 )
					$rate_cost = 0;
			}
	
			// Enabled check
			if ( !$ph_show_all_shipping_methods && isset( $this->settings['services'][ $rate_code ] ) && empty( $this->settings['services'][ $rate_code ]['enabled'] ) )
				return;
	
			// Merging
			if ( isset( $this->found_rates[ $rate_id ] ) ) {

				$rate_cost = $rate_cost + $this->found_rates[ $rate_id ]['cost'];
				$packages  = 1 + $this->found_rates[ $rate_id ]['packages'];

			} else {
				$packages = 1;
			}
	
			// Sort
			if ( isset( $this->settings['services'][ $rate_code ]['order'] ) ) {
				$sort = $this->settings['services'][ $rate_code ]['order'];
			} else {
				$sort = 999;
			}
	
			do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$rate_name, $rate_name );
	
			$label = apply_filters('wpml_translate_single_string', $rate_name, 'wf-shipping-canada-post', 'shipping-method-title_'.$rate_name );

			if( !is_admin() && !empty( $est_delivery )){
				$label = apply_filters('ph_canada_post_estimated_delivery_html',$label, $est_delivery);
			}
	
			$this->found_rates[ $rate_id ] = array(
				'id'	   => $rate_id,
				'label'	=> $label,
				'cost'	 => $rate_cost,
				'sort'	 => $sort,
				'packages' => $packages,
				'meta_data'	=>	array(
					'phive_shipping_method'	=>	array(
						'id'	=>	$rate_id,
						'est_delivery'=> $est_delivery,
					),
					__( 'Est. Delivery', 'wf-shipping-canada-post' ) => $est_delivery,
				)
			);
		}

		/**
		 * Adds notices and debug logs for Canada Post requests and responses.
		 *
		 * @param array  $headers  The headers of the request.
		 * @param string $request  The request body.
		 * @param string $response The response body.
		 * @param string $cached   Optional. The cached invoker of the request, default is an empty string.
		 * @param string $invoker  Optional. The invoker of the request, default is an empty string.
		 *
		 * @return void
		 */
		public function ph_add_notice_and_debug_logs( $headers, $request, $response, $invoker = '', $order_id = '', $cached = '' ) {

			// Just for formatting spaces when added to logs.
			if( !empty( $invoker) && !empty( $cached) ) $invoker = ' Shipping Zone';

			if( empty( $invoker ) && empty( $cached ) ) $invoker = ' ';

			$order_id = !empty( $order_id ) ? ' #' . $order_id . ' ' : '';

			if( !is_admin() ) {

				PH_WC_CP_Common::ph_add_notice( 'CANADA POST' . $invoker . $cached . 'HEADER REQUEST: <pre>' . print_r( $headers , true ) . '</pre>', $this->settings['debug'], $this->settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_notice( 'CANADA POST' . $invoker . $cached . 'REQUEST: <pre>' . print_r( htmlspecialchars( $request ), true ) . '</pre>', $this->settings['debug'], $this->settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_notice( 'CANADA POST' . $invoker . $cached . 'RESPONSE: <pre>' . print_r( htmlspecialchars( $response ), true ) . '</pre>', $this->settings['debug'], $this->settings['silent_debug'] );
			}

			PH_WC_CP_Common::ph_add_debug_log( __( '---------------------------------- CANADA POST' . $invoker . $cached . 'HEADER REQUEST ----------------------------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( print_r($headers,1), $this->settings['debug'] );

			if( is_admin() ) { 
				PH_WC_CP_Common::ph_add_debug_log( __( '---------------------------------- CANADA POST' . $invoker . $cached . 'ORDER' . $order_id .  'RATE REQUEST ----------------------------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			} else{
				PH_WC_CP_Common::ph_add_debug_log( __( '---------------------------------- CANADA POST' . $invoker . $cached . 'RATE REQUEST ----------------------------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			}

			PH_WC_CP_Common::ph_add_debug_log( $request, $this->settings['debug'] );

			if( is_admin() ) {
				PH_WC_CP_Common::ph_add_debug_log( __( '---------------------------------- CANADA POST' . $invoker . $cached . 'ORDER' . $order_id . 'RATE RESPONSE ----------------------------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			} else{
				PH_WC_CP_Common::ph_add_debug_log( __( '---------------------------------- CANADA POST' . $invoker . $cached . 'RATE RESPONSE ----------------------------------', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			}

			PH_WC_CP_Common::ph_add_debug_log( $response, $this->settings['debug'] );
		}

	}
}