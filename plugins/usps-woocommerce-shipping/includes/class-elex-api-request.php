<?php

require_once 'class-wf-shipping-usps.php';

class ELEX_Shipping_API_Request extends WF_Shipping_USPS {

	public $rates;

	
	public function Elex_USPS_evs_test_request() {
		if ( ! get_transient( 'my_setting_saved' ) ) {
			set_transient( 'my_setting_saved', 1, 1 );

			if ( isset( $_POST['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) ) ) {
				$settings = 0;
			}
			if ( ! ( isset( $_POST['woocommerce_elex_shipping_usps_user_id'] ) && isset( $_POST['woocommerce_elex_shipping_usps_password'] ) ) ) {
				return;
			}
			$example_xml  = '<RateV4Request USERID="' . sanitize_text_field( wp_unslash( $_POST['woocommerce_elex_shipping_usps_user_id'] ) ) . '" PASSWORD="' . sanitize_text_field( wp_unslash( $_POST['woocommerce_elex_shipping_usps_password'] ) ) . '">';
				$example_xml .= '<Revision>2</Revision>';
				$example_xml .= '<Package ID="1">';
				$example_xml .= '<Service>PRIORITY</Service>';
				$example_xml .= '<ZipOrigination>97201</ZipOrigination>';
				$example_xml .= '<ZipDestination>44101</ZipDestination>';
				$example_xml .= '<Pounds>1</Pounds>';
				$example_xml .= '<Ounces>0</Ounces>';
				$example_xml .= '<Container />';
				$example_xml .= '<Size>REGULAR</Size>';
				$example_xml .= '</Package>';
				$example_xml .= '</RateV4Request>';

				$response = wp_remote_post(
					$this->endpoint,
					array(
						'body' => 'API=RateV4&XML=' . $example_xml,
					)
				);

			if ( is_wp_error( $response ) ) {
				return;
			}
				$xml = $this->get_parsed_xml( $response['body'] );
			if ( ! ( $xml ) ) {
				return;
			}
			if ( ! is_object( $xml ) && ! is_a( $xml, 'SimpleXMLElement' ) ) {
				return;
			}

				// 80040B1A is an Authorization failure
			if ( '80040B1A' !== $xml->Number->__toString() ) {
				return;
			}

				echo wp_kses_post(
					'<div class="error">
					<p>' . __( 'The USPS User ID you entered is invalid. Please make sure you entered a valid ID (<a href="https://www.usps.com/business/web-tools-apis/welcome.htm">which can be obtained here</a>). Our User ID will be used instead.', 'wf-usps-woocommerce-shipping' ) . '</p>
				</div>'
				);
		}
	}

	public function Elex_USPS_Auth_test_request() {

		if ( ! get_transient( 'my_setting_saved' ) ) {
			set_transient( 'my_setting_saved', 1, 1 );

			if ( isset( $_POST['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) ) ) {
				$setting = 0;
			}

		
			if ( ! ( isset( $_POST['woocommerce_wf_shipping_usps_client_id'] ) && ! isset( $_POST['woocommerce_wf_shipping_usps_client_secret'] ) ) ) {
				return;
			}

				$example_request = array(
					'client_id' => sanitize_text_field( wp_unslash( $_POST['woocommerce_wf_shipping_usps_client_id'] ) ),
			

					'client_secret' => sanitize_text_field( wp_unslash( $_POST['woocommerce_wf_shipping_usps_client_secret'] ) ),
					'response_type' => 'code',
					'grant_type' => 'client_credentials',
				);
				$example_request_encode = wp_json_encode( $example_request );
				if ( 'LIVE' == $this->intergration ) {
					$Auth_Validation_endpoint = 'https://apis.usps.com/oauth2/v3/token';
				} else {
					$Auth_Validation_endpoint = 'https://apis-tem.usps.com/oauth2/v3/token';
				}
				
				$response = wp_remote_post( 
					$Auth_Validation_endpoint,
					array(
						'method' => 'POST',
						'timeout' => 40,
						'blocking' => true,
						'body' => $example_request_encode,
						'headers' => array(
							'Content-Type' => 'application/json',
						),
					)
				);

			if ( is_wp_error( $response ) ) {
				return;
			}

				$response_body = json_decode( $response['body'] );
			if ( ! ( isset( $response_body->error ) ) ) {
				return;
			}

			if ( isset( $response_body->status ) && 'approved' === $response_body->status ) {
				return;
			}

				echo wp_kses_post(
					'<div class="error">
					<p>' . __( 'The USPS Client_ID or Client_secret you entered is invalid. Please make sure you entered a valid Credentials (<a href="https://www.usps.com/business/web-tools-apis/welcome.htm">which can be obtained here</a>). Our Credentials will be used instead.', 'wf-usps-woocommerce-shipping' ) . '</p>
				</div>'
				);
			
		}
	}

	public function Elex_USPS_evs_Calculate_shipping( $package ) {
		
		global $woocommerce;
		$valid_response = true;
		$adjusted = false;
		$debug_message = '';
		/*Returns 0 if the destination country not belongs to the countries with no zip-codes*/
			/** 
			 * Fire a filter hook for validate countries with no zipcode
			 *
			 * @since 2002
			 * @param $package['destination ']
			 */
		$package_destination_country_postcode = apply_filters( 'filter_to_skip_postcode_validation_for_countries_with_no_zipcodes', $package['destination']['country'], $package['destination']['postcode'] );

		if ( '0' == $package_destination_country_postcode ) {
			$package['destination']['postcode'] = '0';
		} elseif ( empty( $package['destination']['postcode'] ) && 'yes' == $this->settings['enable_haszip'] ) {
			return;
		}

		$this->rates               = array();
		$this->unpacked_item_costs = 0;
		$this->package_for         = 'rate';
		$domestic                  = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		WC()->session->set( 'domestic', $domestic );
		$debug_message .= sprintf( 'USPS debug mode is on - to hide these messages, turn debug mode off in the settings.' );
		$debug_message .= "\n";
		wc()->session->set( 'elex_usps_debug_message', $debug_message );

		if ( $this->enable_standard_services ) {

			$package_requests = $this->get_package_requests( $package );

	
			$api              = $domestic ? 'RateV4' : 'IntlRateV2';
			libxml_use_internal_errors( true );

			if ( is_array( $package_requests ) && ! empty( $package_requests ) ) {
				$user_id  = $this->user_id;
				$password = $this->password;
				/** 
			 * Fire a filter hook for shipping user id
			 *
			 * @since 2002
			 * @param $user_id,$package
			 */
				$user_id  = apply_filters( 'elex_usps_shipping_user_id', $this->user_id, $package );
				$request  = '<' . $api . 'Request USERID="' . $user_id . '" PASSWORD="' . $password . '">' . "\n";
				$request .= '<Revision>2</Revision>' . "\n";

				foreach ( $package_requests as $key => $package_request ) {
					$request .= $package_request['request_data'];
				}

				$request .= '</' . $api . 'Request>' . "\n";
				$request  = 'API=' . $api . '&XML=' . str_replace( array( "\n", "\r" ), '', $request );

				$transient       = 'usps_quote_' . md5( $request );
				$cached_response = get_transient( $transient );
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'USPS REQUEST:' );
					$debug_message .= "\n";
					$debug_message .= print_r( $request , true );
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}

				$cached_response = false;

				if ( false !== $cached_response ) {
					$response = $cached_response;
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'USPS CACHED RESPONSE:' );
						$debug_message .= "\n";
						$debug_message .= print_r( $response , true );
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
				} else {
					$response = wp_remote_post(
						$this->endpoint,
						array(
							'timeout'   => 70,
							'sslverify' => 0,
							'body'      => $request,
						)
					);
					if ( is_wp_error( $response ) ) {
						$valid_response = false;
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'USPS REQUEST FAILED' );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
						if ( $this->fallback ) {
							$this->add_rate(
								array(
									'id'    => $this->id . '_fallback',
									'label' => $this->title,
									'cost'  => $this->fallback,

									'sort'  => 0,
								)
							);
						}

						$response = false;
					} else {
						$response = $response['body'];
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'USPS RESPONSE:' );
							$debug_message .= "\n";
							$debug_message .= print_r( ( $response ), true );
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
						set_transient( $transient, $response, DAY_IN_SECONDS * 30 );
					}
				}

				if ( $response ) {
					$xml = $this->get_parsed_xml( $response );



					if ( ! $xml ) {
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'Failed loading XML' );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
					}

					if ( ! is_object( $xml ) && ! is_a( $xml, 'SimpleXMLElement' ) ) {
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'Invalid XML response format' );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
					}

					// Our XML response is as we like it. Begin parsing.
					$usps_packages = $xml;
					if ( ! empty( $usps_packages ) ) {
						foreach ( $usps_packages as $usps_package ) {
							
							if ( ! $usps_package || ! is_object( $usps_package ) ) {
								continue;
							}
							// Get package data
							if ( null == $usps_package->attributes()->ID ) {
								continue;
							}
		
							$data_parts = preg_split( '/:/', $usps_package->attributes()->ID );
						

							if ( count( $data_parts ) < 6 ) {
								$valid_response = false; // when the request has invalid ID or no valid address was found.
								continue;
							}
							list($package_item_id, $cart_item_qty, $package_length, $package_width, $package_height, $package_weight) = $data_parts;


							$quotes           = $usps_package->children();
							$postage_services = array();

							if ( in_array( $package['destination']['country'], $this->domestic ) ) {
								$postage_services = $quotes->Postage;
							} else {
								$postage_services = $quotes->Service;
							}

							if ( $this->debug ) {
								$found_quotes = array();

								foreach ( $postage_services as $postage_service ) {
									if ( $domestic ) {
										$code = strval( $postage_service->attributes()->CLASSID );
										$name = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'MailService'} ) );
									} else {
										$code = strval( $postage_service->attributes()->ID );
										$name = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'SvcDescription'} ) );
									}

									if ( $name && $code ) {
										$found_quotes[ $code ] = $name;
									} elseif ( $name ) {
										$found_quotes[ $code . '-' . sanitize_title( $name ) ] = $name;
									}
								}

								if ( $found_quotes ) {
									ksort( $found_quotes );
									$found_quotes_html = '';
									foreach ( $found_quotes as $code => $name ) {
										if ( ! strstr( $name, 'Flat Rate' ) ) {
											$found_quotes_html .= '<li>' . $code . ' - ' . $name . '</li>';
										}
									}
									if ( null !== wc()->session ) {
										$debug_message = wc()->session->get( 'elex_usps_debug_message' );
										$debug_message .= "\n";
										$debug_message .= sprintf( 'The following quotes were returned by USPS:' );
										$debug_message .= "\n";
										$debug_message .= print_r( $found_quotes_html  , true );
										$debug_message .= "\n";
										$debug_message .= sprintf( 'If any of these do not display, they may not be enabled in USPS settings.' );
										wc()->session->set( 'elex_usps_debug_message', $debug_message );
									}
								}
							}

							// Loop our known services
							foreach ( $this->services as $service => $values ) {
								if ( $domestic && strpos( $service, 'D_' ) !== 0 ) {
									continue;
								}

								if ( ! $domestic && strpos( $service, 'I_' ) !== 0 ) {
									continue;
								}

								$rate_code                       = (string) $service;
								$rate_id                         = $this->id . ':' . $rate_code;
								$rate_name                       = (string) $values['name'] . '(USPS)';
								$rate_cost                       = null;
								$svc_commitment                  = null;
								$service_id = null;
								$selected_rate_adjustment_status = false;
								foreach ( $postage_services as $postage_service ) {
									if ( $domestic ) {
										$code = strval( $postage_service->attributes()->CLASSID );
							
									} else {
										$code = strval( $postage_service->attributes()->ID );
										
									}
							
									if ( isset( $this->settings['priority_flat_rate'] ) && 'yes' === $this->settings['priority_flat_rate'] ) {
										$non_flate_rate = array( '0', '15', '78', '1058', '2058', '2', '3', '23', '6', '88', '7', '1', '33' );
										if ( in_array( $code, $non_flate_rate ) ) {
											continue;
										}                                   
									}
									if ( '' !== $code && in_array( $code, array_keys( $values['services'] ) ) ) {
										if ( $domestic ) {
											if ( 'yes' == $this->settings['disable_commercial_rates'] ) {
												if ( ( (float) $postage_service->{'Rate'} ) > 0.0 ) {
													$cost = (float) $postage_service->{'Rate'} * $cart_item_qty;
												} else {
													continue;
												}
											} else {
												if ( ! empty( $postage_service->{'CommercialRate'} ) ) {
													$cost = (float) $postage_service->{'CommercialRate'} * $cart_item_qty;
												} else {
													$cost = (float) $postage_service->{'Rate'} * $cart_item_qty;
												}
											}
										} else {
											if ( ! empty( $postage_service->{'CommercialPostage'} ) ) {
												$cost = (float) $postage_service->{'CommercialPostage'} * $cart_item_qty;
											} else {
												$cost = (float) $postage_service->{'Postage'} * $cart_item_qty;
											}
										}

										$delivery = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'CommitmentDate'} ) );
										if ( 0 == $code ) {
											$first_class_services_settings    = array();
											$first_class_mail_retail_services = $values['services']['0'];
											if ( $domestic && isset( $this->custom_services['D_FIRST_CLASS'][0] ) ) {
												$first_class_services_settings = $this->custom_services['D_FIRST_CLASS'][0];
												$service_name                  = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'MailService'} ) );
												foreach ( $first_class_services_settings as $first_class_services_settings_key => $first_class_services_settings_value ) {
													if ( 'enabled' !== $first_class_services_settings_key ) {
														if ( $service_name == $first_class_mail_retail_services[ $first_class_services_settings_key ] ) {
															if ( $first_class_services_settings_value['adjustment_percent'] ) {
																$cost = round( $cost + ( $cost * ( floatval( $first_class_services_settings_value['adjustment_percent'] ) / 100 ) ), wc_get_price_decimals() );

																$adjusted = true;
															}
															if ( $first_class_services_settings_value['adjustment'] ) {
																$cost = round( $cost + floatval( $first_class_services_settings_value['adjustment'] ), wc_get_price_decimals() );

																$adjusted = true;
															}
														}
													}
												}
											}
										} else {

											// Cost adjustment %
											$adjusted = false;
											if ( ! empty( $this->custom_services[ $rate_code ][ $code ]['adjustment_percent'] ) ) {
												$cost = round( $cost + ( $cost * ( floatval( $this->custom_services[ $rate_code ][ $code ]['adjustment_percent'] ) / 100 ) ), wc_get_price_decimals() );

												$adjusted = true;
											}

											// Cost adjustment
											if ( ! empty( $this->custom_services[ $rate_code ][ $code ]['adjustment'] ) ) {
												$cost = round( $cost + floatval( $this->custom_services[ $rate_code ][ $code ]['adjustment'] ), wc_get_price_decimals() );

												$adjusted = true;
											}
										}
										// Enabled check
										if ( isset( $this->custom_services[ $rate_code ][ $code ] ) && empty( $this->custom_services[ $rate_code ][ $code ]['enabled'] ) ) {
											continue;
										}

										if ( $domestic ) {
											$handling_result = $this->handling_first_class_and_media_mail_services( $code, $postage_service, $package );
											if ( ! $handling_result ) {
												continue;
											}
										}

										if ( $domestic && $package_length && $package_width && $package_height ) {
											$processing_result = $this->process_domestic_shipping_rates( $code, $data_parts, $values, $postage_service );
											if ( ! $processing_result ) {
												continue;
											}
										}

										if ( $this->elex_usps_insurance ) {
											$cart_contents_total = WC()->cart->get_cart_contents_total();
											$insurance_cost      = $this->elex_usps_insurance_cost( $cart_contents_total, $domestic );
											$cost                = round( $cost + $insurance_cost, wc_get_price_decimals() );
											$adjusted            = true;
										}


										if ( 0 == $code ) {
											$first_class_services_settings    = array();
											$first_class_mail_retail_services = $values['services']['0'];
											if ( $domestic && isset( $this->custom_services['D_FIRST_CLASS'][0] ) ) {
												$first_class_services_settings = $this->custom_services['D_FIRST_CLASS'][0];
												$service_name                  = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'MailService'} ) );
												foreach ( $first_class_services_settings as $first_class_services_settings_key => $first_class_services_settings_value ) {
													if ( 'enabled' !== $first_class_services_settings_key ) {
														if ( $service_name == $first_class_mail_retail_services[ $first_class_services_settings_key ] ) {
															if ( $first_class_services_settings_value['enabled'] ) {
																if ( is_null( $rate_cost ) ) {
																	$rate_cost                       = $cost;
																	$service_id = $code;
																	$svc_commitment                  = $postage_service->SvcCommitments;
																	$selected_rate_adjustment_status = $adjusted;
																} elseif ( $cost < $rate_cost ) {
																	$rate_cost                       = $cost;
																	$service_id = $code;
																	$svc_commitment                  = $postage_service->SvcCommitments;
																	$selected_rate_adjustment_status = $adjusted;
																}
															}
														}
													}
												}
											}
										} else {
											if ( is_null( $rate_cost ) ) {
												$rate_cost                       = $cost;
												$service_id = $code;
												$svc_commitment                  = $postage_service->SvcCommitments;
												$selected_rate_adjustment_status = $adjusted;
											} elseif ( $cost < $rate_cost ) {
												$rate_cost                       = $cost;
												$service_id = $code;
												$svc_commitment                  = $postage_service->SvcCommitments;
												$selected_rate_adjustment_status = $adjusted;
											}
										}
									}
								}

								if ( $rate_cost || ( 0 == $rate_cost && ! empty( $selected_rate_adjustment_status ) ) ) {
									if ( ! empty( $svc_commitment ) && strstr( $svc_commitment, 'days' ) ) {
										$rate_name .= ' (' . current( explode( 'days', $svc_commitment ) ) . ' days)';
									}
									$this->prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost, $service_id, $delivery );
									// $codee=null;
								}
							}
						}
					} else {
						// No rates
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'Invalid request; no rates returned' );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
					}
				}
			}
			// Ensure rates were found for all packages
			if ( $this->found_rates ) {
				foreach ( $this->found_rates as $key => $value ) {

					if ( $value['packages'] < count( $package_requests ) ) {
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'Unsetting {' );
							$debug_message .= print_r( $key  , true );
							$debug_message .= sprintf( '} - too few packages.' );
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
						unset( $this->found_rates[ $key ] );
					}

					if ( $this->unpacked_item_costs && ! empty( $this->found_rates[ $key ] ) ) {
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'Adding unpacked item costs to rate %s', $key );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
						$this->found_rates[ $key ]['cost'] += $this->unpacked_item_costs;
					}
				}
			}
		}

	
		// Add rates
		if ( $this->found_rates ) {

			// Only offer one priority rate
			if ( isset( $this->found_rates['usps:D_PRIORITY_MAIL'] ) && isset( $this->found_rates['usps:flat_rate_box_priority'] ) ) {
				if ( $this->found_rates['usps:flat_rate_box_priority']['cost'] < $this->found_rates['usps:D_PRIORITY_MAIL']['cost'] ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL api rate - flat rate box is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:D_PRIORITY_MAIL'] );
				} else {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL flat rate - api rate is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:flat_rate_box_priority'] );
				}
			}

			if ( isset( $this->found_rates['usps:D_EXPRESS_MAIL'] ) && isset( $this->found_rates['usps:flat_rate_box_express'] ) ) {
				if ( $this->found_rates['usps:flat_rate_box_express']['cost'] < $this->found_rates['usps:D_EXPRESS_MAIL']['cost'] ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->secassion->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL EXPRESS api rate - flat rate box is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:D_EXPRESS_MAIL'] );
				} else {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL EXPRESS flat rate - api rate is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:flat_rate_box_express'] );
				}
			}

			if ( isset( $this->found_rates['usps:I_PRIORITY_MAIL'] ) && isset( $this->found_rates['usps:flat_rate_box_priority'] ) ) {
				if ( $this->found_rates['usps:flat_rate_box_priority']['cost'] < $this->found_rates['usps:I_PRIORITY_MAIL']['cost'] ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL api rate - flat rate box is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:I_PRIORITY_MAIL'] );
				} else {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL flat rate - api rate is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:flat_rate_box_priority'] );
				}
			}

			if ( isset( $this->found_rates['usps:I_EXPRESS_MAIL'] ) && isset( $this->found_rates['usps:flat_rate_box_express'] ) ) {
				if ( $this->found_rates['usps:flat_rate_box_express']['cost'] < $this->found_rates['usps:I_EXPRESS_MAIL']['cost'] ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL EXPRESS api rate - flat rate box is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:I_EXPRESS_MAIL'] );
				} else {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting PRIORITY MAIL EXPRESS flat rate - api rate is cheaper.' );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates['usps:flat_rate_box_express'] );
				}
			}

			// Remove invalid rates/with zero value
			foreach ( $this->found_rates as $key => $rate ) {
				if ( $rate['cost'] < 0 ) {
					unset( $this->found_rates[ $key ] );
				}
			}
			return $this->found_rates; 
		}
	   
	}

	public function Elex_USPS_Auth_Calculate_shipping( $package ) {
		global $woocommerce;
		$valid_response = true;
		$adjusted = false;
		$debug_message = '';
		$this->rates = array();
		$this->unpacked_item_costs = 0;
		$this->package_for         = 'rate';
			/** 
			 * Fire a filter hook for filter_to_skip_postcode_validation_for_countries_with_no_zipcodes
			 *
			 * @since 2002
			 * @param $package['destination']['country'],$package['destination']['postcode']
			 */
		$package_destination_country_postcode = apply_filters( 'filter_to_skip_postcode_validation_for_countries_with_no_zipcodes', $package['destination']['country'], $package['destination']['postcode'] );

		if ( '0' == $package_destination_country_postcode || empty( $package['destination']['postcode'] ) ) {
			return;
		}
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
			WC()->session->set( 'domestic', $domestic );
		$debug_message .= sprintf( 'USPS debug mode is on - to hide these messages, turn debug mode off in the settings.' );
		$debug_message .= "\n";
		wc()->session->set( 'elex_usps_debug_message', $debug_message );
			$package_requests = $this->get_auth_package_request( $package );

			$stored_access_token = get_transient( 'usps_auth_token' );

		if ( false === $stored_access_token ) {
			$this->Elex_USPS_Auth_Token_generator( $this->client_id, $this->client_secret );
		}
			$stored_access_token = get_transient( 'usps_auth_token' );

		if ( 'LIVE' == $this->intergration ) {
			$rates_endpoint_api = $domestic ? 'https://apis.usps.com/prices/v3/total-rates/search' : 'https://apis.usps.com/international-prices/v3/total-rates/search';
		} else {
			$rates_endpoint_api = $domestic ? 'https://apis-tem.usps.com/prices/v3/total-rates/search' : 'https://apis-tem.usps.com/international-prices/v3/total-rates/search';
		}

			$usps_package_total_weight = 0;
		if ( $package_requests ) {
			foreach ( $package_requests as $key => $package_request ) {
				$usps_package_total_weight += $package_request['request_data']['weight'];
				try {
			
					
					$send_usps_request_encode = wp_json_encode( $package_request['request_data'] );
					$debug_request = json_encode( $package_request['request_data'], JSON_PRETTY_PRINT );
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'USPS REQUEST:' );
						$debug_message .= "\n";
						$debug_message .= print_r( $debug_request , true );
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					$response = wp_remote_post( 
						$rates_endpoint_api,
						array(
							'method'   => 'POST',
							'timeout'  => 70,
							'blocking' => true,
							'body'     => $send_usps_request_encode,
							'headers'  => array(
									
								'Authorization' => 'Bearer ' . $stored_access_token,
								'Content-Type'  => 'application/json',
							),
						) 
					);
					
					if ( is_wp_error( $response ) ) {
						$error_string = $response->get_error_message();
						if ( null !== wc()->session ) {
							$debug_message = wc()->session->get( 'elex_usps_debug_message' );
							$debug_message .= "\n";
							$debug_message .= sprintf( 'USPS REQUEST FAILED' . $error_string );
							$debug_message .= "\n";
							wc()->session->set( 'elex_usps_debug_message', $debug_message );
						}
						if ( $this->fallback && ! empty( $this->auth_custom_services ) ) {
							$this->add_rate(
								array(
									'id' => $this->id . '_fallback',
									'label' => $this->title,
									'cost' => $this->fallback,
									'sort' => 0,
								)
							);
						}
						$response = false;
						throw new Exception( 'USPS response Failed' );
					}
					$response_body = json_decode( $response['body'] );
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'USPS RESPONSE:' );
						$debug_message .= "\n";
						$debug_message .= print_r( $response_body , true );
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					if ( isset( $response_body->fault ) ) {
						throw new Exception( $response_body->fault->faultstring );
					}
					if ( isset( $response_body->error ) ) {
						throw new Exception( $response_body->error->message );
					}
						
					$responses_ele[] = array(
						'rates_response' => $response_body,
						'product_info' => $package_request['package_info'],

					);          
				} catch ( Exception $e ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'USPS - Unable to Get Rates: ' );
						$debug_message .= "\n";
						$debug_message .= print_r( $e->getMessage(), true );
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					return false;
				}
			}
			$delivery_response = null;
			if ( $domestic && isset( $this->settings['usps_est_delivery'] ) && 'yes' === $this->settings['usps_est_delivery'] ) {
				$delivery_response = $this->Auth_estimated_deliverydate_request( $package, $usps_package_total_weight );
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'USPS - Estimated Delivery Response: ' );
					$debug_message .= "\n";
					$debug_message .= print_r( $delivery_response, true );
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
			}
			
			if ( ! empty( $responses_ele ) ) {
				$usps_packages = $responses_ele;
				$index = 0;
				foreach ( $usps_packages as $usps_package ) {
					$index++;
				
					$quotes = $usps_package['rates_response']->rateOptions;
					
					
					
					foreach ( $this->auth_services as $service => $values ) {
						if ( $domestic && strpos( $service, 'D_' ) !== 0 ) {
							continue;
						}

						if ( ! $domestic && strpos( $service, 'I_' ) !== 0 ) {
							continue;
						}
						$pro_details = array();
						$extra_ids = array();
						$rate_code      = (string) $service;
						$rate_id        = $this->id . ':' . $rate_code;
						$rate_name      = (string) $values['name'] . ' (' . $this->title . ')';
						$rate_cost      = null;
						$svc_commitment = null;
						$rate_delivery = null;
						$package_sku = null;
						
						$pro_details['product_ids'] = $usps_package['product_info']['items']['product_id'];
						$cart_item_qty = $usps_package['product_info']['items']['qty'];

						foreach ( $quotes as $quote ) {
								
							$code_zone = $quote->rates[0]->SKU;
							$code = substr( $code_zone, 0, 9 );
							if ( 'DUXR0XXXX' === $code || 'DPXR0XXXX' === $code || 'DEXR0XXXX' === $code ) {
								$description = $quote->rates[0]->description;
								if ( strpos( $description, 'Nonrectangular' ) > 0 ) {
									$code .= '_1';
								} else {
									$code .= '_2';
								}
							}
							if ( 'DUXP0XXXU' === $code ) {
								$code = 'DUXP0XXXX';
							}

							if ( isset( $this->settings['priority_flat_rate'] ) && 'yes' === $this->settings['priority_flat_rate'] ) {
								$non_flate_rate = array(
									'DUXP0XXXX',
									'DUXP0XXXU', 
									'DFXL0XXXX', 
									'DFLL0XXXX', 
									'DFLL0XXXX', 
									'DFXC0XXXX', 
									'DDXF0XXNS', 
									'DDXF0XXNS', 
									'DEXX0XXXX', 
									'DMXX0XXXB', 
									'DMXX0XXX5', 
									'DMXX0XXXU',
									'DVXP0XOCX', 
									'DVXP0XOBX', 
									'DVXP0XOUX', 
									'DVXP0XXUX',
									'DVGXXXXUX', 
									'DFOFXXXUX', 
									'DBPP0XXCX', 
									'DBPP0XXUX', 
									'DBPP0XXNX', 
									'DBPP0XXFX', 
									'DLXX0XXXB', 
									'DLXX0XXX5',
									'DLXX0XXXU', 
									'DPXX0XXXX', 
									'DOXX0XXXX',
									'DOXI0XXXX',
									'DOXI0XXUX',
									'DOXH0XXXX',
									'DOXH0XXUX',
									'DOXJ0XXXX',
									'DOXJ0XXUX',
									'DOXK0XXXX',
									'DOXK0XXUX',
									'IEXX0XXXX', 
									'IPXX0XXXX', 
									'IFXP0XXXX', 
									'IGXX0XXXX',
								);
								if ( in_array( $code, $non_flate_rate ) ) {
									continue;
								}                           
							}
							
							if ( '' !== $code && in_array( $code, array_keys( $values['services'] ) ) ) {
								
								if ( isset( $quote->totalPrice ) ) {
									$cost = (float) $quote->totalPrice * $cart_item_qty;
									foreach ( $quote->extraServices as $key => $extra_serve ) {
										$extra_ids[] = $extra_serve->extraService;
									}
								} else {
									$cost = (float) $quote->totalBasePrice * $cart_item_qty;
								}
								
								$mailClass = $quote->rates[0]->mailClass;
								
								$delivery_mailclasses = array( 'BOUND_PRINTED_MATTER', 'FIRST-CLASS_PACKAGE_SERVICE', 'LIBRARY_MAIL', 'MEDIA_MAIL', 'PARCEL_SELECT', 'PARCEL_SELECT_LIGHTWEIGHT', 'PRIORITY_MAIL', 'PRIORITY_MAIL_EXPRESS', 'USPS_GROUND_ADVANTAGE' );
								if ( ! empty( $delivery_response ) ) {
									if ( in_array( $mailClass, $delivery_mailclasses ) ) {
											
										foreach ( $delivery_response as $delivery_data ) {
											if ( $mailClass === $delivery_data->mailClass ) {
												$rate_delivery = $delivery_data->delivery->scheduledDeliveryDateTime;
											}
										}
									}                                   
								}

								$adjusted = false;
								if ( ! empty( $this->auth_custom_services[ $rate_code ][ $code ]['adjustment_percent'] ) ) {
								$cost = round( $cost + ( $cost * ( floatval( $this->auth_custom_services[ $rate_code ][ $code ]['adjustment_percent'] ) / 100 ) ), wc_get_price_decimals() );

								$adjusted = true;
								}

										// Cost adjustment
								if ( ! empty( $this->auth_custom_services[ $rate_code ][ $code ]['adjustment'] ) ) {
									$cost = round( $cost + floatval( $this->auth_custom_services[ $rate_code ][ $code ]['adjustment'] ), wc_get_price_decimals() );

									$adjusted = true;
								}
								if ( isset( $this->auth_custom_services[ $rate_code ][ $code ] ) && empty( $this->auth_custom_services[ $rate_code ][ $code ]['enabled'] ) ) {
									continue;
								}

								if ( $domestic ) {
									if ( 'DMXX0XXXU' == $code || 'DMXX0XXX5' == $code || 'DMXX0XXXB' == $code ) {
										if ( count( $this->mediamail_restriction ) > 0 ) {
											$invalid = false;

											foreach ( $package['contents'] as $package_item ) {
												if ( ! in_array( $package_item['data']->get_shipping_class_id(), $this->mediamail_restriction ) ) {
													// Checking if product is virutal. If it is,
													// then don't skip media mail.
													if ( ! $package_item['data']->is_virtual() ) {
														$invalid = true;
													}
												}
											}

											if ( $invalid ) {
												if ( null !== wc()->session ) {
													$debug_message = wc()->session->get( 'elex_usps_debug_message' );
													$debug_message .= "\n";
													$debug_message .= sprintf( 'Skipping media mail' );
													$debug_message .= "\n";
													wc()->session->set( 'elex_usps_debug_message', $debug_message );
												}
											}

											if ( $invalid ) {
												continue 2;
											}
										}
									}
								}
									
								if ( is_null( $rate_cost ) ) {
									$rate_cost      = $cost;
									$package_sku = $code;
									$pro_details['extra_ids'] = $extra_ids;
										
								} elseif ( $cost < $rate_cost ) {
									$rate_cost      = $cost;
									$package_sku = $code;
									$pro_details['extra_ids'] = $extra_ids;
								}
							}
						}
						if ( $rate_cost ) {
		
							$this->prepare_rate_auth_api( $rate_code, $package_sku, $rate_id, $rate_name, $rate_cost, $rate_delivery, $pro_details, $index );
							
							
						}                       
					} 
				}               
			} else {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Invalid request; no rates returned' );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
			} 
		}
		
		if ( $this->found_rates ) {
			foreach ( $this->found_rates as $key => $value ) {
				if ( $value['packages'] < count( $package_requests ) ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Unsetting {' );
						$debug_message .= print_r( $key  , true );
						$debug_message .= sprintf( '} - too few packages.' );
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					unset( $this->found_rates[ $key ] );
				}

				if ( $this->unpacked_item_costs && ! empty( $this->found_rates[ $key ] ) ) {
					if ( null !== wc()->session ) {
						$debug_message = wc()->session->get( 'elex_usps_debug_message' );
						$debug_message .= "\n";
						$debug_message .= sprintf( 'Adding unpacked item costs to rate %s', $key );
						$debug_message .= "\n";
						wc()->session->set( 'elex_usps_debug_message', $debug_message );
					}
					$this->found_rates[ $key ]['cost'] += $this->unpacked_item_costs;
				}
			}
		}
		
		if ( $this->found_rates ) { 
			
			// Only offer one priority rate
			return $this->found_rates;     
		}
			


	}

	protected function prepare_rate_auth_api( $rate_code, $package_sku, $rate_id, $rate_name, $rate_cost, $delivery_date, $pro_details, $index ) {


		
		// Name adjustment
		if ( ! empty( $this->auth_custom_services[ $rate_code ]['name'] ) ) {
			$rate_name = $this->auth_custom_services[ $rate_code ]['name'];
		}
		
		// Merging
		if ( isset( $this->found_rates[ $rate_id ] ) ) {
			$rate_cost = $rate_cost + $this->found_rates[ $rate_id ]['cost'];
			$packages  = 1 + $this->found_rates[ $rate_id ]['packages'];
			
		} else {
			$packages = 1;
		}

		// Sort
		if ( isset( $this->auth_custom_services[ $rate_code ]['order'] ) ) {
			$sort = $this->auth_custom_services[ $rate_code ]['order'];
		} else {
			$sort = 999;
		}

	
		$package_data = array();
		if ( empty( $this->found_rates[ $rate_id ]['meta_data']['package_data'] ) ) {
			$this->found_rates[ $rate_id ]['meta_data']['package_data'][] = array( 'package_' . $index => $pro_details );
		} else if ( ! isset( $this->found_rates[ $rate_id ]['meta_data']['package_data'][ 'package_' . $index ] ) ) {
			$package_data = array_merge( $this->found_rates[ $rate_id ]['meta_data']['package_data'], array( 'package_' . $index => $pro_details ) );
		}

		$package_data[ 'package_' . $index ] = $pro_details;
		$this->found_rates[ $rate_id ] = array(
			'id' => $rate_id,
			'label' => $rate_name,
			'cost' => $rate_cost,
			'sort' => $sort,
			'meta_data' => array(
				'usps_est_delivery_time' => $delivery_date,
				'package_sku' => $package_sku,
				'package_data' => $package_data,
				
			),
			'packages' => $packages,
		);
		 
		
	
	}

	public function Auth_estimated_deliverydate_request( $package, $weight ) {

		$stored_access_token = get_transient( 'usps_auth_token' );

		if ( false === $stored_access_token ) {
			$this->Elex_USPS_Auth_Token_generator( $this->client_id, $this->client_secret );
		}
			$stored_access_token = get_transient( 'usps_auth_token' );
			$mailing_date = $this->get_auth_estimated_shipping_date();

			$delivery_request_body = array(
				'originZIPCode' => str_replace( ' ', '', strtoupper( $this->origin ) ),
				'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
				'acceptanceDate' => $mailing_date,
				'mailClass' => 'ALL',
				'destinationType' => 'STREET',
				'destinationEntryFacilityType' => 'NONE',
				'weight' => $weight,

			);
			$delivery_usps_request_encode = http_build_query( $delivery_request_body );
			if ( 'LIVE' == $this->intergration ) {
				$delivery_endpoint_api = 'https://apis.usps.com/service-standards/v3/estimates?' . $delivery_usps_request_encode ;
			} else {
				$delivery_endpoint_api = 'https://apis-tem.usps.com/service-standards/v3/estimates?' . $delivery_usps_request_encode;
			}
				$response = wp_remote_post( 
					$delivery_endpoint_api,
					array(
						'method'   => 'GET',
						'timeout'  => 70,
						'blocking' => true,
						'headers'  => array(    
							'Authorization' => 'Bearer ' . $stored_access_token,
							'Content-Type'  => 'application/json',
						),
					) 
				);
		if ( is_wp_error( $response ) ) {
			return null;
		}
						
		return json_decode( $response['body'] );
	
	}

	public function get_auth_package_request( $package, $packing_method = '', $package_for = 'rate' ) {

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
					$requests = $this->auth_box_shipping( $package );
					break;
				case 'weight_based':
					$requests = $this->auth_weight_based_shipping( $package );
					break;
				case 'weight_based_improve':
					$requests = $this->auth_new_weight_based_shipping( $package );
					break;
				case 'per_item':
				default:
					$requests = $this->auth_per_item_shipping( $package );
					break;
			}
		} else {
			//  Compatibility with Multivendor Addon
			$requests = array();
			foreach ( $package as $item ) {
				switch ( $packing_method ) {
					case 'box_packing':
						$requests = array_merge( $requests, $this->auth_box_shipping( $item ) );
						break;
					case 'weight_based':
						$requests = array_merge( $requests, $this->auth_weight_based_shipping( $item ) );
						break;
					case 'weight_based_improve':
						$requests = array_merge( $requests, $this->auth_new_weight_based_shipping( $item ) );
						break;
					case 'per_item':
					default:
						$requests = array_merge( $requests, $this->auth_per_item_shipping( $item ) );
						
						break;
				}
			}
		}


		return $requests;
	}

	public function auth_new_weight_based_shipping( $package ) {
		global $woocommerce;
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$pre_packed_contents = array();
		if ( ! class_exists( 'WeightPack' ) ) {
			include_once 'weight_pack/class-wf-weight-packing.php';

		}
		$weight_pack = new WeightPack( $this->weight_packing_process );
		$weight_pack->set_max_weight( wc_get_weight( $this->box_max_weight, $this->weight_unit ) );

		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$ctr = 0;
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
				$pre_packed_contents[ $values['product_id'] ] = $values;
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
				/** 
				 * Fire a filter hook for elex_usps_shipping_origin_zip
				 *
				 * @since 2002
				 * @param $package,$this->origin
				 */
				$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
				if ( $domestic ) {
					$request_body = array(
						'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
						'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
						'weight' => (float) $weight,
						'length' => 0,
						'width' => 0,
						'height' => 0,
						'mailClasses' => [ 'ALL' ],
						'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
						'mailingDate' => $this->get_auth_estimated_shipping_date(),
				
	
	
					);
				} else {
					$request_body = array(
						'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
						'foreignPostalCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
						'destinationCountryCode' => strtoupper( $package['destination']['country'] ),
						'mailingDate' => $this->get_auth_estimated_shipping_date(),
						'weight' => (float) $weight,
						'mailClass' => 'ALL',
						'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
						'length' => 0,
						'width' => 0,
						'height' => 0,
	
	
						
					);
				}
				$packed_items = array(
					'product_name' => 'weightBasedPacking',
					'product_id' => 0,
					'qty' => $values['quantity'],
				);
				
				$package_info = array(
					'items' => $packed_items,
					'dimension' => array(
						'length' => $dimensions[2],
						'width'  => $dimensions[1],
						'height' => $dimensions[0],
						'weight' => wc_get_weight( $pkg['weight'], $this->weight_unit ),
					),
					'units' => array(
						'dimension' => 'in',
						'weight' => 'lbs',
					),
				);
				if ( $domestic ) {
					foreach ( $pkg['items'] as $key => $product_data ) {
						$item_data = wc_get_product( $product_data->id );
						$package_info['product_ids'][] = $product_data->id;
						$USPS_Label_Delivery_Service = $item_data->get_meta( '_USPS_Label_Delivery_Service' );
						$USPS_Tracking_Electronic = $item_data->get_meta( '_USPS_Tracking_Electronic' );
						$Sunday_Delivery = $item_data->get_meta( '_Sunday_Delivery' );
						$Tracking_Service = $item_data->get_meta( '_Tracking_Service' );
						$Certified_Mail_Service = $item_data->get_meta( '_Certified_Mail_Service' );
						$Signature_Service = $item_data->get_meta( '_Signature_Service' );
						$Insurance_Service = $item_data->get_meta( '_Insurance_Service' );
						$Return_Receipt_Service = $item_data->get_meta( '_Return_Receipt_Service' );
						if ( 'yes' == $usps_settings['extra_label_delivery'] || 'yes' == $USPS_Label_Delivery_Service ) {
							$request_body['extraServices'][] = 415;
							$package_info['extraservice'][] = 415;
						}
						if ( 'yes' == $usps_settings['extra_tracking_electronic'] || 'yes' == $USPS_Tracking_Electronic ) {
							$request_body['extraServices'][] = 920;
							$package_info['extraservice'][] = 920;
						}
						if ( 'yes' == $usps_settings['extra_sunday_delivery'] || 'yes' == $Sunday_Delivery ) {
							$request_body['extraServices'][] = 991;
							$package_info['extraservice'][] = 991;
						}
						if ( 'no' != $usps_settings['extra_tracking'] || 'no' != $Tracking_Service ) {
							if ( '480' == $usps_settings['extra_tracking'] || '480' == $Tracking_Service ) {
								$request_body['extraServices'][] = 480;
							$package_info['extraservice'][] = 480;
							}
							if ( '481' == $usps_settings['extra_tracking'] || '481' == $Tracking_Service ) {
								$request_body['extraServices'][] = 481;
							$package_info['extraservice'][] = 481;
							}
							if ( '482' == $usps_settings['extra_tracking'] || '482' == $Tracking_Service ) {
								$request_body['extraServices'][] = 482;
							$package_info['extraservice'][] = 482;
							}
							if ( '483' == $usps_settings['extra_tracking'] || '483' == $Tracking_Service ) {
								$request_body['extraServices'][] = 483;
							$package_info['extraservice'][] = 483;
							}
							if ( '484' == $usps_settings['extra_tracking'] || '484' == $Tracking_Service ) {
								$request_body['extraServices'][] = 484;
							$package_info['extraservice'][] = 484;
							}
							if ( '485' == $usps_settings['extra_tracking'] || '485' == $Tracking_Service ) {
								$request_body['extraServices'][] = 485;
							$package_info['extraservice'][] = 485;
							}
							if ( '486' == $usps_settings['extra_tracking'] || '486' == $Tracking_Service ) {
								$request_body['extraServices'][] = 486;
							$package_info['extraservice'][] = 486;
							}
							if ( '487' == $usps_settings['extra_tracking'] || '487' == $Tracking_Service ) {
								$request_body['extraServices'][] = 487;
							$package_info['extraservice'][] = 487;
							}
							if ( '488' == $usps_settings['extra_tracking'] || '488' == $Tracking_Service ) {
								$request_body['extraServices'][] = 488;
							$package_info['extraservice'][] = 488;
							}
							if ( '489' == $usps_settings['extra_tracking'] || '489' == $Tracking_Service ) {
								$request_body['extraServices'][] = 489;
							$package_info['extraservice'][] = 489;
							}
						}
						if ( 'no' != $usps_settings['extra_certified'] || 'no' != $Certified_Mail_Service ) {
							if ( '910' == $usps_settings['extra_certified'] || '910' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 910;
							$package_info['extraservice'][] = 910;
							}
							if ( '911' == $usps_settings['extra_certified'] || '911' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 911;
							$package_info['extraservice'][] = 911;
							}
							if ( '912' == $usps_settings['extra_certified'] || '912' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 912;
							$package_info['extraservice'][] = 912;
							}                       
						}
						if ( 'no' != $usps_settings['extra_sign'] || 'no' != $Signature_Service ) {
							if ( '921' == $usps_settings['extra_sign'] || '921' == $Signature_Service ) {
								$request_body['extraServices'][] = 921;
							$package_info['extraservice'][] = 921;
							}
							if ( '922' == $usps_settings['extra_sign'] || '922' == $Signature_Service ) {
								$request_body['extraServices'][] = 922;
							$package_info['extraservice'][] = 922;
							}
							if ( '923' == $usps_settings['extra_sign'] || '923' == $Signature_Service ) {
								$request_body['extraServices'][] = 923;
							$package_info['extraservice'][] = 923;
							}
							if ( '924' == $usps_settings['extra_sign'] || '924' == $Signature_Service ) {
								$request_body['extraServices'][] = 924;
							$package_info['extraservice'][] = 924;
							}                       
						}
						if ( 'no' != $usps_settings['extra_insurance'] || 'no' != $Insurance_Service ) {
							if ( '930' == $usps_settings['extra_insurance'] || '930' == $Insurance_Service ) {
								$request_body['extraServices'][] = 930;
							$package_info['extraservice'][] = 930;
							}
							if ( '934' == $usps_settings['extra_insurance'] || '934' == $Insurance_Service ) {
								$request_body['extraServices'][] = 934;
							$package_info['extraservice'][] = 934;
							}
						}
						if ( 'no' != $usps_settings['extra_return_receipt'] || 'no' != $Return_Receipt_Service ) {
							if ( '955' == $usps_settings['extra_return_receipt'] || '955' == $Return_Receipt_Service ) {
								$request_body['extraServices'][] = 955;
							$package_info['extraservice'][] = 955;
							}
							if ( '957' == $usps_settings['extra_return_receipt'] || '957' == $Return_Receipt_Service ) {
								$request_body['extraServices'][] = 957;
							$package_info['extraservice'][] = 957;
							}
						}
					}
					if ( ! empty( $request_body['extraServices'] ) && ! empty( $package_info['extraservice'] ) ) {
						$request_body['extraServices'] = array_unique( $request_body['extraServices'] );
						$package_info['extraservice'] = array_unique( $package_info['extraservice'] );
					}               
				}
				if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
					// Multivendor Addon Codes  
	
					$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
					$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
						'seller_id'    => $seller_id,
						'origin'       => $origin,
					);
				} else {
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
					);
				}
			}
		}

		update_option( 'wf_usps_shipping_service', '' );
		return $requests;

	}

	public function auth_weight_based_shipping( $package ) {
		global $woocommerce;
		$requests                  = array();
		$domestic                  = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$total_regular_item_weight = 0;
		$items_lengths_array       = array();
		$items_widths_array        = array();
		$items_heights_array       = array();
		$packed_items              = array();
		$extraservice = array();
		$product_ids = array();
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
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
			 * Fire a filter hook for elex_usps_shipping_origin_zip
			 *
			 * @since 2002
			 * @param $package,$this->origin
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
			$length = wc_get_dimension( $values['data']->length, 'in' );
			$width = wc_get_dimension( $values['data']->width, 'in' );
			$height = wc_get_dimension( $values['data']->height, 'in' );
			sort( $dimensions );

			if ( max( $dimensions ) <= 12 ) {
				$item_data = wc_get_product( $values['product_id'] );   
				if ( $domestic ) {
					$product_ids[] = $values['product_id'];
					$USPS_Label_Delivery_Service = $item_data->get_meta( '_USPS_Label_Delivery_Service' );
					$USPS_Tracking_Electronic = $item_data->get_meta( '_USPS_Tracking_Electronic' );
					$Sunday_Delivery = $item_data->get_meta( '_Sunday_Delivery' );
					$Tracking_Service = $item_data->get_meta( '_Tracking_Service' );
					$Certified_Mail_Service = $item_data->get_meta( '_Certified_Mail_Service' );
					$Signature_Service = $item_data->get_meta( '_Signature_Service' );
					$Insurance_Service = $item_data->get_meta( '_Insurance_Service' );
					$Return_Receipt_Service = $item_data->get_meta( '_Return_Receipt_Service' );

					if ( 'yes' == $usps_settings['extra_label_delivery'] || 'yes' == $USPS_Label_Delivery_Service ) {
						$extraservice[] = 415;
						
					}
					if ( 'yes' == $usps_settings['extra_tracking_electronic'] || 'yes' == $USPS_Tracking_Electronic ) {
						$extraservice[] = 920;
						
					}
					if ( 'yes' == $usps_settings['extra_sunday_delivery'] || 'yes' == $Sunday_Delivery ) {
						$extraservice[] = 991;
						
					}
					if ( 'no' != $usps_settings['extra_tracking'] || 'no' != $Tracking_Service ) {
						if ( '480' == $usps_settings['extra_tracking'] || '480' == $Tracking_Service ) {
							$extraservice[] = 480;
						
						}
						if ( '481' == $usps_settings['extra_tracking'] || '481' == $Tracking_Service ) {
							$extraservice[] = 481;
						
						}
						if ( '482' == $usps_settings['extra_tracking'] || '482' == $Tracking_Service ) {
							$extraservice[] = 482;
						
						}
						if ( '483' == $usps_settings['extra_tracking'] || '483' == $Tracking_Service ) {
							$extraservice[] = 483;
						
						}
						if ( '484' == $usps_settings['extra_tracking'] || '484' == $Tracking_Service ) {
							$extraservice[] = 484;
						
						}
						if ( '485' == $usps_settings['extra_tracking'] || '485' == $Tracking_Service ) {
							$extraservice[] = 485;
						
						}
						if ( '486' == $usps_settings['extra_tracking'] || '486' == $Tracking_Service ) {
							$extraservice[] = 486;
						
						}
						if ( '487' == $usps_settings['extra_tracking'] || '487' == $Tracking_Service ) {
							$extraservice[] = 487;
						
						}
						if ( '488' == $usps_settings['extra_tracking'] || '488' == $Tracking_Service ) {
							$extraservice[] = 488;
						
						}
						if ( '489' == $usps_settings['extra_tracking'] || '489' == $Tracking_Service ) {
							$extraservice[] = 489;
						
						}
					}
					if ( 'no' != $usps_settings['extra_certified'] || 'no' != $Certified_Mail_Service ) {
						if ( '910' == $usps_settings['extra_certified'] || '910' == $Certified_Mail_Service ) {
							$extraservice[] = 910;
						
						}
						if ( '911' == $usps_settings['extra_certified'] || '911' == $Certified_Mail_Service ) {
							$extraservice[] = 911;
						
						}
						if ( '912' == $usps_settings['extra_certified'] || '912' == $Certified_Mail_Service ) {
							$extraservice[] = 912;
						
						}                   
					}
					if ( 'no' != $usps_settings['extra_sign'] || 'no' != $Signature_Service ) {
						if ( '921' == $usps_settings['extra_sign'] || '921' == $Signature_Service ) {
							$extraservice[] = 921;
						
						}
						if ( '922' == $usps_settings['extra_sign'] || '922' == $Signature_Service ) {
							$extraservice[] = 922;
						
						}
						if ( '923' == $usps_settings['extra_sign'] || '923' == $Signature_Service ) {
							$extraservice[] = 923;
						
						}
						if ( '924' == $usps_settings['extra_sign'] || '924' == $Signature_Service ) {
							$extraservice[] = 924;
						
						}                   
					}
					if ( 'no' != $usps_settings['extra_insurance'] || 'no' != $Insurance_Service ) {
						if ( '930' == $usps_settings['extra_insurance'] || '930' == $Insurance_Service ) {
							$extraservice[] = 930;
						
						}
						if ( '934' == $usps_settings['extra_insurance'] || '934' == $Insurance_Service ) {
							$extraservice[] = 934;
						
						}
					}
					if ( 'no' != $usps_settings['extra_return_receipt'] || 'no' != $Return_Receipt_Service ) {
						if ( '955' == $usps_settings['extra_return_receipt'] || '955' == $Return_Receipt_Service ) {
							$extraservice[] = 955;
						
						}
						if ( '957' == $usps_settings['extra_return_receipt'] || '957' == $Return_Receipt_Service ) {
							$extraservice[] = 957;
						
						}
					}
					if ( ! empty( $extraservice ) ) {
						$extraservice = array_unique( $extraservice );
					}               
				}
				$total_regular_item_weight += ( $weight * $values['quantity'] );
				continue;
			}
			/** 
			 * Fire a filter hook for elex_usps_shipping_origin_zip
			 *
			 * @since 2002
			 * @param $package,$this->origin
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			if ( $domestic ) {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClasses' => [ 'ALL' ],
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),
			


				);
			} else {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'foreignPostalCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'destinationCountryCode' => strtoupper( $package['destination']['country'] ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClass' => 'ALL',
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
					'height' => $height,


					
				);
			}
			$item_data = wc_get_product( $values['product_id'] );     
				$packed_items = array(
					'product_name' => $item_data->get_title(),
					'product_id' => $values['product_id'],
					'qty' => $values['quantity'],
				);
		
				$package_info = array(
					'items' => $packed_items,
					'dimension' => array(
						'length' => $length,
						'width' => $width,
						'height' => $height,
						'weight' => round( wc_get_weight( $weight, $this->weight_unit, 'lbs' ) ),
					),
					'units' => array(
						'dimension' => 'in',
						'weight' => $this->weight_unit,
					),
				);
				if ( $domestic ) {
					$package_info['product_ids'][] = $values['product_id'];
					$USPS_Label_Delivery_Service = $item_data->get_meta( '_USPS_Label_Delivery_Service' );
					$USPS_Tracking_Electronic = $item_data->get_meta( '_USPS_Tracking_Electronic' );
					$Sunday_Delivery = $item_data->get_meta( '_Sunday_Delivery' );
					$Tracking_Service = $item_data->get_meta( '_Tracking_Service' );
					$Certified_Mail_Service = $item_data->get_meta( '_Certified_Mail_Service' );
					$Signature_Service = $item_data->get_meta( '_Signature_Service' );
					$Insurance_Service = $item_data->get_meta( '_Insurance_Service' );
					$Return_Receipt_Service = $item_data->get_meta( '_Return_Receipt_Service' );

					if ( 'yes' == $usps_settings['extra_label_delivery'] || 'yes' == $USPS_Label_Delivery_Service ) {
						$request_body['extraServices'][] = 415;
						$package_info['extraservice'][] = 415;
					}
					if ( 'yes' == $usps_settings['extra_tracking_electronic'] || 'yes' == $USPS_Tracking_Electronic ) {
						$request_body['extraServices'][] = 920;
						$package_info['extraservice'][] = 920;
					}
					if ( 'yes' == $usps_settings['extra_sunday_delivery'] || 'yes' == $Sunday_Delivery ) {
						$request_body['extraServices'][] = 991;
						$package_info['extraservice'][] = 991;
					}
					if ( 'no' != $usps_settings['extra_tracking'] || 'no' != $Tracking_Service ) {
						if ( '480' == $usps_settings['extra_tracking'] || '480' == $Tracking_Service ) {
							$request_body['extraServices'][] = 480;
						$package_info['extraservice'][] = 480;
						}
						if ( '481' == $usps_settings['extra_tracking'] || '481' == $Tracking_Service ) {
							$request_body['extraServices'][] = 481;
						$package_info['extraservice'][] = 481;
						}
						if ( '482' == $usps_settings['extra_tracking'] || '482' == $Tracking_Service ) {
							$request_body['extraServices'][] = 482;
						$package_info['extraservice'][] = 482;
						}
						if ( '483' == $usps_settings['extra_tracking'] || '483' == $Tracking_Service ) {
							$request_body['extraServices'][] = 483;
						$package_info['extraservice'][] = 483;
						}
						if ( '484' == $usps_settings['extra_tracking'] || '484' == $Tracking_Service ) {
							$request_body['extraServices'][] = 484;
						$package_info['extraservice'][] = 484;
						}
						if ( '485' == $usps_settings['extra_tracking'] || '485' == $Tracking_Service ) {
							$request_body['extraServices'][] = 485;
						$package_info['extraservice'][] = 485;
						}
						if ( '486' == $usps_settings['extra_tracking'] || '486' == $Tracking_Service ) {
							$request_body['extraServices'][] = 486;
						$package_info['extraservice'][] = 486;
						}
						if ( '487' == $usps_settings['extra_tracking'] || '487' == $Tracking_Service ) {
							$request_body['extraServices'][] = 487;
						$package_info['extraservice'][] = 487;
						}
						if ( '488' == $usps_settings['extra_tracking'] || '488' == $Tracking_Service ) {
							$request_body['extraServices'][] = 488;
						$package_info['extraservice'][] = 488;
						}
						if ( '489' == $usps_settings['extra_tracking'] || '489' == $Tracking_Service ) {
							$request_body['extraServices'][] = 489;
						$package_info['extraservice'][] = 489;
						}
					}
					if ( 'no' != $usps_settings['extra_certified'] || 'no' != $Certified_Mail_Service ) {
						if ( '910' == $usps_settings['extra_certified'] || '910' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 910;
						$package_info['extraservice'][] = 910;
						}
						if ( '911' == $usps_settings['extra_certified'] || '911' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 911;
						$package_info['extraservice'][] = 911;
						}
						if ( '912' == $usps_settings['extra_certified'] || '912' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 912;
						$package_info['extraservice'][] = 912;
						}                   
					}
					if ( 'no' != $usps_settings['extra_sign'] || 'no' != $Signature_Service ) {
						if ( '921' == $usps_settings['extra_sign'] || '921' == $Signature_Service ) {
							$request_body['extraServices'][] = 921;
						$package_info['extraservice'][] = 921;
						}
						if ( '922' == $usps_settings['extra_sign'] || '922' == $Signature_Service ) {
							$request_body['extraServices'][] = 922;
						$package_info['extraservice'][] = 922;
						}
						if ( '923' == $usps_settings['extra_sign'] || '923' == $Signature_Service ) {
							$request_body['extraServices'][] = 923;
						$package_info['extraservice'][] = 923;
						}
						if ( '924' == $usps_settings['extra_sign'] || '924' == $Signature_Service ) {
							$request_body['extraServices'][] = 924;
						$package_info['extraservice'][] = 924;
						}                   
					}
					if ( 'no' != $usps_settings['extra_insurance'] || 'no' != $Insurance_Service ) {
						if ( '930' == $usps_settings['extra_insurance'] || '930' == $Insurance_Service ) {
							$request_body['extraServices'][] = 930;
						$package_info['extraservice'][] = 930;
						}
						if ( '934' == $usps_settings['extra_insurance'] || '934' == $Insurance_Service ) {
							$request_body['extraServices'][] = 934;
						$package_info['extraservice'][] = 934;
						}
					}
					if ( 'no' != $usps_settings['extra_return_receipt'] || 'no' != $Return_Receipt_Service ) {
						if ( '955' == $usps_settings['extra_return_receipt'] || '955' == $Return_Receipt_Service ) {
							$request_body['extraServices'][] = 955;
						$package_info['extraservice'][] = 955;
						}
						if ( '957' == $usps_settings['extra_return_receipt'] || '957' == $Return_Receipt_Service ) {
							$request_body['extraServices'][] = 957;
						$package_info['extraservice'][] = 957;
						}
					}
				}
				if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
					// Multivendor Addon Codes  
	
					$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
					$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
						'seller_id'    => $seller_id,
						'origin'       => $origin,
					);
				} else {
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
					);
				}
		}

		//Regular package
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
			 * Fire a filter hook for elex_usps_shipping_origin_zip
			 *
			 * @since 2002
			 * @param $package,$this->origin
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			foreach ( $package_weights as $key => $weight ) {
				if ( $domestic ) {
					$request_body = array(
						'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
						'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
						'weight' => (float) $weight,
						'length' => 0,
						'width' => 0,
						'height' => 0,
						'mailClasses' => [ 'ALL' ],
						'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
						'mailingDate' => $this->get_auth_estimated_shipping_date(),
						
				
	
	
					);
				} else {
					$request_body = array(
						'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
						'foreignPostalCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
						'destinationCountryCode' => strtoupper( $package['destination']['country'] ),
						'mailingDate' => $this->get_auth_estimated_shipping_date(),
						'weight' => (float) $weight,
						'mailClass' => 'ALL',
						'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
						'length' => 0,
						'width' => 0,
						'height' => 0,
	
	
						
					);
				}
				if ( ! empty( $extraservice ) ) {
					$request_body['extraServices'] = $extraservice;
				}
				$packed_items                = array();
				$package_weight_based_length = 0;
				$package_weight_based_width  = 0;
				$package_weight_based_height = 0;
				foreach ( $package['contents'] as $item_id => $values ) {
					$item_data = wc_get_product( $values['product_id'] );
					array_push( $items_lengths_array, $item_data->get_length() );
						array_push( $items_widths_array, $item_data->get_width() );
						array_push( $items_heights_array, $item_data->get_height() );
						$packed_items = array(

							'product_name' => $item_data->get_title(),
							'product_id' => $values['product_id'],
							'qty' => 1,
						);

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
					'items' => $packed_items,
					'dimension' => array(
						'length' => $package_dimensions[2],
						'width'  => $package_dimensions[1],
						'height' => $package_dimensions[0],
						'weight' => $weight,
					),
					'extraservices' => $extraservice,
					'product_ids' => $product_ids,
					'units' => array(
						'dimension' => 'in',
						'weight' => 'lbs',
					),
				);
				if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
					// Multivendor Addon Codes  
	
					$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
					$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
						'seller_id'    => $seller_id,
						'origin'       => $origin,
					);
				} else {
					$requests[] = array(
						'request_data' => $request_body,
						'package_info' => $package_info,
					);
				}           
			}
		}
	
		return $requests;
	}

	public function auth_per_item_shipping( $package ) {
		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		foreach ( $package['contents']as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			$packed_items = array();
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
			 * Fire a filter hook for wf_shipping_skip_product
			 *
			 * @since 2002
			 * @param $values,$package['contents'],$this->package_for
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
			
			if ( $values['data']->length || $values['data']->height || $values['data']->width ) {

				$length = wc_get_dimension( $values['data']->length, 'in' );
				$height = wc_get_dimension( $values['data']->height, 'in' );
				$width = wc_get_dimension( $values['data']->width, 'in' );

				
		  
			} else {
				$length = 0;
				$height = 0;
				$width = 0;
			}
			/** 
			 * Fire a filter hook for elex_usps_shipping_origin_zip
			 *
			 * @since 2002
			 * @param $package,$this->origin
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			if ( $domestic ) {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClasses' => [ 'ALL' ],
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),

				);
			} else {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'foreignPostalCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'destinationCountryCode' => strtoupper( $package['destination']['country'] ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClass' => 'ALL',
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),

					
				);
			}

			$item_data = wc_get_product( $values['product_id'] );
					$packed_items = array(

						'product_name' => $item_data->get_title(),
						'product_id' => $values['product_id'],
						'qty' => $values['quantity'],
					);
				
			$package_info = array(
				'items' => $packed_items,
				'dimension' => array(
					'length' => $length,
					'width' => $width,
					'height' => $height,
					'weight' => $weight,
				),
				'units' => array(
					'dimension' => 'in',
					'weight' => 'lbs',
				),
			);
					if ( $domestic ) {
						$package_info['product_ids'][] = $values['product_id'];
							$USPS_Label_Delivery_Service = $item_data->get_meta( '_USPS_Label_Delivery_Service' );
							$USPS_Tracking_Electronic = $item_data->get_meta( '_USPS_Tracking_Electronic' );
							$Sunday_Delivery = $item_data->get_meta( '_Sunday_Delivery' );
							$Tracking_Service = $item_data->get_meta( '_Tracking_Service' );
							$Certified_Mail_Service = $item_data->get_meta( '_Certified_Mail_Service' );
							$Signature_Service = $item_data->get_meta( '_Signature_Service' );
							$Insurance_Service = $item_data->get_meta( '_Insurance_Service' );
							$Return_Receipt_Service = $item_data->get_meta( '_Return_Receipt_Service' );

						if ( 'yes' == $usps_settings['extra_label_delivery'] || 'yes' == $USPS_Label_Delivery_Service ) {
						$request_body['extraServices'][] = 415;
						$package_info['extraservice'][] = 415;
						}
						if ( 'yes' == $usps_settings['extra_tracking_electronic'] || 'yes' == $USPS_Tracking_Electronic ) {
							$request_body['extraServices'][] = 920;
							$package_info['extraservice'][] = 920;
						}
						if ( 'yes' == $usps_settings['extra_sunday_delivery'] || 'yes' == $Sunday_Delivery ) {
							$request_body['extraServices'][] = 991;
							$package_info['extraservice'][] = 991;
						}
						if ( 'no' != $usps_settings['extra_tracking'] || 'no' != $Tracking_Service ) {
							if ( '480' == $usps_settings['extra_tracking'] || '480' == $Tracking_Service ) {
								$request_body['extraServices'][] = 480;
								$package_info['extraservice'][] = 480;
							}
							if ( '481' == $usps_settings['extra_tracking'] || '481' == $Tracking_Service ) {
								$request_body['extraServices'][] = 481;
								$package_info['extraservice'][] = 481;
							}
							if ( '482' == $usps_settings['extra_tracking'] || '482' == $Tracking_Service ) {
								$request_body['extraServices'][] = 482;
								$package_info['extraservice'][] = 482;
							}
							if ( '483' == $usps_settings['extra_tracking'] || '483' == $Tracking_Service ) {
								$request_body['extraServices'][] = 483;
								$package_info['extraservice'][] = 483;
							}
							if ( '484' == $usps_settings['extra_tracking'] || '484' == $Tracking_Service ) {
								$request_body['extraServices'][] = 484;
								$package_info['extraservice'][] = 484;
							}
							if ( '485' == $usps_settings['extra_tracking'] || '485' == $Tracking_Service ) {
								$request_body['extraServices'][] = 485;
								$package_info['extraservice'][] = 485;
							}
							if ( '486' == $usps_settings['extra_tracking'] || '486' == $Tracking_Service ) {
								$request_body['extraServices'][] = 486;
								$package_info['extraservice'][] = 486;
							}
							if ( '487' == $usps_settings['extra_tracking'] || '487' == $Tracking_Service ) {
								$request_body['extraServices'][] = 487;
								$package_info['extraservice'][] = 487;
							}
							if ( '488' == $usps_settings['extra_tracking'] || '488' == $Tracking_Service ) {
								$request_body['extraServices'][] = 488;
								$package_info['extraservice'][] = 488;
							}
							if ( '489' == $usps_settings['extra_tracking'] || '489' == $Tracking_Service ) {
								$request_body['extraServices'][] = 489;
								$package_info['extraservice'][] = 489;
							}
						}
						if ( 'no' != $usps_settings['extra_certified'] || 'no' != $Certified_Mail_Service ) {
							if ( '910' == $usps_settings['extra_certified'] || '910' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 910;
								$package_info['extraservice'][] = 910;
							}
							if ( '911' == $usps_settings['extra_certified'] || '911' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 911;
								$package_info['extraservice'][] = 911;
							}
							if ( '912' == $usps_settings['extra_certified'] || '912' == $Certified_Mail_Service ) {
								$request_body['extraServices'][] = 912;
								$package_info['extraservice'][] = 912;
							}               
						}
						if ( 'no' != $usps_settings['extra_sign'] || 'no' != $Signature_Service ) {
							if ( '921' == $usps_settings['extra_sign'] || '921' == $Signature_Service ) {
								$request_body['extraServices'][] = 921;
								$package_info['extraservice'][] = 921;
							}
							if ( '922' == $usps_settings['extra_sign'] || '922' == $Signature_Service ) {
								$request_body['extraServices'][] = 922;
								$package_info['extraservice'][] = 922;
							}
							if ( '923' == $usps_settings['extra_sign'] || '923' == $Signature_Service ) {
								$request_body['extraServices'][] = 923;
								$package_info['extraservice'][] = 923;
							}
							if ( '924' == $usps_settings['extra_sign'] || '924' == $Signature_Service ) {
								$request_body['extraServices'][] = 924;
								$package_info['extraservice'][] = 924;
							}               
						}
						if ( 'no' != $usps_settings['extra_insurance'] || 'no' != $Insurance_Service ) {
							if ( '930' == $usps_settings['extra_insurance'] || '930' == $Insurance_Service ) {
								$request_body['extraServices'][] = 930;
								$package_info['extraservice'][] = 930;
							}
							if ( '934' == $usps_settings['extra_insurance'] || '934' == $Insurance_Service ) {
								$request_body['extraServices'][] = 934;
								$package_info['extraservice'][] = 934;
							}
						}
						if ( 'no' != $usps_settings['extra_return_receipt'] || 'no' != $Return_Receipt_Service ) {
							if ( '955' == $usps_settings['extra_return_receipt'] || '955' == $Return_Receipt_Service ) {
								$request_body['extraServices'][] = 955;
								$package_info['extraservice'][] = 955;
							}
							if ( '957' == $usps_settings['extra_return_receipt'] || '957' == $Return_Receipt_Service ) {
								$request_body['extraServices'][] = 957;
								$package_info['extraservice'][] = 957;
							}
						}
					}
			


					if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
						// Multivendor Addon Codes  

						$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
						$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
						$requests[] = array(
							'request_data' => $request_body,
							'package_info' => $package_info,
							'seller_id'    => $seller_id,
							'origin'       => $origin,
						);
					} else {
						$requests[] = array(
							'request_data' => $request_body,
							'package_info' => $package_info,
						);
					}       
		}
		return $requests;
	}
	public function auth_box_shipping( $package ) {
		$requests = array();
		$domestic = in_array( $package['destination']['country'], $this->domestic ) ? true : false;
		$box_packages = array();
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );

		if ( ! class_exists( 'WF_Boxpack' ) ) {
			include_once 'class-wf-packing.php';
		}

		$boxpack = new WF_Boxpack();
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
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product( $values['data'] );
			if ( ! $values['data']->needs_shipping() ) {
				continue;
			}
			/** 
			 * Fire a filter hook for wf_shipping_skip_product
			 *
			 * @since 2002
			 * @param $values,$package['contents'],$this->package_for
			 */
			$skip_product = apply_filters( 'wf_shipping_skip_product', false, $values, $package['contents'], $this->package_for );
			if ( $skip_product ) {
				continue;
			}
			if ( $values['data']->length && $values['data']->height && $values['data']->width ) {

				$length = wc_get_dimension( $values['data']->length, 'in' );
				$height = wc_get_dimension( $values['data']->height, 'in' );
				$width = wc_get_dimension( $values['data']->width, 'in' );

				
		  
			} else {
				if ( null !== wc()->session ) {
					$debug_message = wc()->session->get( 'elex_usps_debug_message' );
					$debug_message .= "\n";
					$debug_message .= sprintf( 'Product #%d is missing dimensions. Using 1x1x1.', $item_id );
					$debug_message .= "\n";
					wc()->session->set( 'elex_usps_debug_message', $debug_message );
				}
				$length = 1;
				$height = 1;
				$width = 1;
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
					$width,
					$height,
					$length,
					$weight,
					$values['data']->get_price(),
					$values['product_id'] //WF: Adding Item Id and Quantity as meta.
				);
			}
		}
		$boxpack->pack();

		$box_packages = $boxpack->get_packages();

		$i = 0;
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
			$length = $box_package->length;
			$width = $box_package->width;
			$height = $box_package->height;
			if ( 'lbs' == $this->weight_unit ) {
				$weight = $box_package->weight;
			} else {
				$weight = wc_get_weight( $box_package->weight, 'lbs' );
			}

			$package_info = array();
			$packed_items = array();
			if ( ! empty( $box_package->packed ) && is_array( $box_package->packed ) ) {
				foreach ( $box_package->packed as $item ) {
	
					$item_data = wc_get_product( $item->meta );
					if ( $item_data ) {
						if ( ! array_key_exists( $values['product_id'], $packed_items ) ) {
							$packed_items = array(

								'product_name' => $item_data->get_title(),
								'product_id' => $values['product_id'],
								'qty' => 1,
							);
						} else {
							$packed_items[ $values['product_id'] ]['qty'] += 1;
						}                   
					}
				}
				$pack_length = $box_package->length;
				$pack_height = $box_package->height;
				$pack_width = $box_package->width;
				$package_info = array(
					'pack_id'   => $this->get_box_name( $box_package->id ),
					'items'     => $packed_items,
					'dimension' => array(
						'length' => $pack_length,
						'width'  => $pack_width,
						'height' => $pack_height,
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
			if ( ! empty( $box_package ) && ! isset( $box_package->packed ) ) {
				
	
					
							$packed_items = array(

								'product_name' => 'unpacked',
								'product_id' => 'unpacked',
								'qty' => 1,
							);
						
				
				$pack_length = $box_package->length;
				$pack_height = $box_package->height;
				$pack_width = $box_package->width;
				$package_info = array(
					'pack_id'   => $this->get_box_name( $box_package->id ),
					'items'     => $packed_items,
					'dimension' => array(
						'length' => $pack_length,
						'width'  => $pack_width,
						'height' => $pack_height,
						// 'weight' => $box_package->weight,
						'weight' => wc_get_weight( $box_package->weight, $this->weight_unit ),
					),
					'units'     => array(
						// 'dimension' => 'in',
						'dimension' => $this->dimension_unit,
						'weight'    => $this->weight_unit,
					),
				);
			}
			
			/** 
			 * Fire a filter hook for elex_usps_shipping_origin_zip
			 *
			 * @since 2002
			 * @param $package,$this->origin
			 */
			$shipping_origin = apply_filters( 'elex_usps_shipping_origin_zip', $this->origin, $package );
			if ( $domestic ) {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'destinationZIPCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClasses' => [ 'ALL' ],
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),


				);
			} else {
				$request_body = array(
					'originZIPCode' => str_replace( ' ', '', strtoupper( $shipping_origin ) ),
					'foreignPostalCode' => strtoupper( substr( $package['destination']['postcode'], 0, 5 ) ),
					'destinationCountryCode' => strtoupper( $package['destination']['country'] ),
					'mailingDate' => $this->get_auth_estimated_shipping_date(),
					'weight' => (float) $weight,
					'length' => (float) $length,
					'width' => (float) $width,
					'height' => (float) $height,
					'mailClass' => 'ALL',
					'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),


					
				);
			}
			if ( $domestic && isset( $box_package->packed ) ) {
				foreach ( $box_package->packed as $key => $product_data ) {
					$item_data = wc_get_product( $product_data->meta );
					$package_info['product_ids'][] = $product_data->meta;
					$USPS_Label_Delivery_Service = $item_data->get_meta( '_USPS_Label_Delivery_Service' );
					$USPS_Tracking_Electronic = $item_data->get_meta( '_USPS_Tracking_Electronic' );
					$Sunday_Delivery = $item_data->get_meta( '_Sunday_Delivery' );
					$Tracking_Service = $item_data->get_meta( '_Tracking_Service' );
					$Certified_Mail_Service = $item_data->get_meta( '_Certified_Mail_Service' );
					$Signature_Service = $item_data->get_meta( '_Signature_Service' );
					$Insurance_Service = $item_data->get_meta( '_Insurance_Service' );
					$Return_Receipt_Service = $item_data->get_meta( '_Return_Receipt_Service' );
					if ( 'yes' == $usps_settings['extra_label_delivery'] || 'yes' == $USPS_Label_Delivery_Service ) {
						$request_body['extraServices'][] = 415;
						$package_info['extraservice'][] = 415;
					}
					if ( 'yes' == $usps_settings['extra_tracking_electronic'] || 'yes' == $USPS_Tracking_Electronic ) {
						$request_body['extraServices'][] = 920;
						$package_info['extraservice'][] = 920;
					}
					if ( 'yes' == $usps_settings['extra_sunday_delivery'] || 'yes' == $Sunday_Delivery ) {
						$request_body['extraServices'][] = 991;
						$package_info['extraservice'][] = 991;
					}
					if ( 'no' != $usps_settings['extra_tracking'] || 'no' != $Tracking_Service ) {
						if ( '480' == $usps_settings['extra_tracking'] || '480' == $Tracking_Service ) {
							$request_body['extraServices'][] = 480;
						$package_info['extraservice'][] = 480;
						}
						if ( '481' == $usps_settings['extra_tracking'] || '481' == $Tracking_Service ) {
							$request_body['extraServices'][] = 481;
						$package_info['extraservice'][] = 481;
						}
						if ( '482' == $usps_settings['extra_tracking'] || '482' == $Tracking_Service ) {
							$request_body['extraServices'][] = 482;
						$package_info['extraservice'][] = 482;
						}
						if ( '483' == $usps_settings['extra_tracking'] || '483' == $Tracking_Service ) {
							$request_body['extraServices'][] = 483;
						$package_info['extraservice'][] = 483;
						}
						if ( '484' == $usps_settings['extra_tracking'] || '484' == $Tracking_Service ) {
							$request_body['extraServices'][] = 484;
						$package_info['extraservice'][] = 484;
						}
						if ( '485' == $usps_settings['extra_tracking'] || '485' == $Tracking_Service ) {
							$request_body['extraServices'][] = 485;
						$package_info['extraservice'][] = 485;
						}
						if ( '486' == $usps_settings['extra_tracking'] || '486' == $Tracking_Service ) {
							$request_body['extraServices'][] = 486;
						$package_info['extraservice'][] = 486;
						}
						if ( '487' == $usps_settings['extra_tracking'] || '487' == $Tracking_Service ) {
							$request_body['extraServices'][] = 487;
						$package_info['extraservice'][] = 487;
						}
						if ( '488' == $usps_settings['extra_tracking'] || '488' == $Tracking_Service ) {
							$request_body['extraServices'][] = 488;
						$package_info['extraservice'][] = 488;
						}
						if ( '489' == $usps_settings['extra_tracking'] || '489' == $Tracking_Service ) {
							$request_body['extraServices'][] = 489;
						$package_info['extraservice'][] = 489;
						}
					}
					if ( 'no' != $usps_settings['extra_certified'] || 'no' != $Certified_Mail_Service ) {
						if ( '910' == $usps_settings['extra_certified'] || '910' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 910;
						$package_info['extraservice'][] = 910;
						}
						if ( '911' == $usps_settings['extra_certified'] || '911' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 911;
						$package_info['extraservice'][] = 911;
						}
						if ( '912' == $usps_settings['extra_certified'] || '912' == $Certified_Mail_Service ) {
							$request_body['extraServices'][] = 912;
						$package_info['extraservice'][] = 912;
						}                   
					}
					if ( 'no' != $usps_settings['extra_sign'] || 'no' != $Signature_Service ) {
						if ( '921' == $usps_settings['extra_sign'] || '921' == $Signature_Service ) {
							$request_body['extraServices'][] = 921;
						$package_info['extraservice'][] = 921;
						}
						if ( '922' == $usps_settings['extra_sign'] || '922' == $Signature_Service ) {
							$request_body['extraServices'][] = 922;
						$package_info['extraservice'][] = 922;
						}
						if ( '923' == $usps_settings['extra_sign'] || '923' == $Signature_Service ) {
							$request_body['extraServices'][] = 923;
						$package_info['extraservice'][] = 923;
						}
						if ( '924' == $usps_settings['extra_sign'] || '924' == $Signature_Service ) {
							$request_body['extraServices'][] = 924;
						$package_info['extraservice'][] = 924;
						}                   
					}
					if ( 'no' != $usps_settings['extra_insurance'] || 'no' != $Insurance_Service ) {
						if ( '930' == $usps_settings['extra_insurance'] || '930' == $Insurance_Service ) {
							$request_body['extraServices'][] = 930;
						$package_info['extraservice'][] = 930;
						}
						if ( '934' == $usps_settings['extra_insurance'] || '934' == $Insurance_Service ) {
							$request_body['extraServices'][] = 934;
						$package_info['extraservice'][] = 934;
						}
					}
					if ( 'no' != $usps_settings['extra_return_receipt'] || 'no' != $Return_Receipt_Service ) {
						if ( '955' == $usps_settings['extra_return_receipt'] || '955' == $Return_Receipt_Service ) {
							$request_body['extraServices'][] = 955;
						$package_info['extraservice'][] = 955;
						}
						if ( '957' == $usps_settings['extra_return_receipt'] || '957' == $Return_Receipt_Service ) {
							$request_body['extraServices'][] = 957;
						$package_info['extraservice'][] = 957;
						}
					}
				}
				if ( ! empty( $request_body['extraServices'] ) && ! empty( $package_info['extraservice'] ) ) {
					$request_body['extraServices'] = array_unique( $request_body['extraServices'] );
					$package_info['extraservice'] = array_unique( $package_info['extraservice'] );
				}           
			}
			
		
			
			if ( isset( $package['seller_id'] ) || isset( $package['origin'] ) ) {
				// Multivendor Addon Codes  

				$seller_id  = isset( $package['seller_id'] ) ? $package['seller_id'] : '';
				$origin     = isset( $package['origin'] ) ? $package['origin'] : '';
				$requests[] = array(
					'request_data' => $request_body,
					'package_info' => $package_info,
					'seller_id'    => $seller_id,
					'origin'       => $origin,
				);
			} else {
				$requests[] = array(
					'request_data' => $request_body,
					'package_info' => $package_info,
				);
			}
		}

		return $requests;
	} 
	public function get_auth_estimated_shipping_date() {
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
		
		if ( isset( $this->settings['usps_lead_time'] ) ) {
				
			$date_added += (int) $this->settings['usps_lead_time'];
			if ( $date_added > 30 ) {
				$date_added = 30;
			}
		}
		
		if ( 0 != $date_added ) {
			$request_shipdate = gmdate( 'Y-m-d', strtotime( wp_date( 'Y-m-d', null, $timezone ) . $date_added . 'days' ) );
		} else {
			$request_shipdate = wp_date( 'Y-m-d', null, $timezone );
		}
	
			return $request_shipdate;
	}

	public function Elex_USPS_Auth_Token_generator( $client_id, $client_secret ) {
		if ( ! ( isset( $client_id ) && isset( $client_secret ) ) ) {
			return;
		}
		$example_request = array(
			'client_id' => $client_id,
			'client_secret' => $client_secret,
			'response_type' => 'code',
			'grant_type' => 'client_credentials',
		);
		$example_request_encode = wp_json_encode( $example_request );
		if ( 'LIVE' == $this->intergration ) {
			$Auth_Validation_endpoint = 'https://apis.usps.com/oauth2/v3/token';
		} else {
			$Auth_Validation_endpoint = 'https://apis-tem.usps.com/oauth2/v3/token';
		}
		$response = wp_remote_post( 
			$Auth_Validation_endpoint,
			array(
				'method' => 'POST',
				'timeout' => 40,
				'blocking' => true,
				'body' => $example_request_encode,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			return;
		}

		$response_body = json_decode( $response['body'] );
		if ( ( isset( $response_body->error ) ) ) {
			if ( null !== wc()->session ) {
				$debug_message = wc()->session->get( 'elex_usps_debug_message' );
				$debug_message .= "\n";
				$debug_message .= sprintf( 'USPS Auth Failed:The USPS Client_ID or Client_secret you entered is invalid.' );
				$debug_message .= "\n";
				wc()->session->set( 'elex_usps_debug_message', $debug_message );
			}
		}

		if ( isset( $response_body->status ) && 'approved' === $response_body->status && isset( $response_body->access_token ) ) {
			$token = $response_body->access_token;
			set_transient( 'usps_auth_token', $token, 21600 );

		}


	}

	

	
}

new ELEX_Shipping_API_Request();


