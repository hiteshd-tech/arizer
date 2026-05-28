<?php
require_once 'class-wf-shipping-usps-admin.php';
class ELEX_Shipping_Backend_API_Request extends WF_Shipping_USPS_Admin {


	public $user_id;

	public $password;

	public $method_title;
	public $title;

	public $id;
	public $client_id;
	public $client_secret;
	public $intergration;
	public $fallback;
	public $custom_services;
	public $services;
	public $auth_custom_services;

	
	public function elex_usps_evs_get_service( $package, $stored_package = array() ) {
		if ( 'oz' !== $this->weight_unit ) {
			$package['weight'] = wc_get_weight( $package['weight'] , 'oz' , $this->weight_unit );
		}
		$merged_request = array();
		$package_requests     = $this->get_package_requests( $package );
		$order_id             = $package['order_id'];
		$this->user_id        = ! empty( $this->settings['user_id'] ) ? $this->settings['user_id'] : '570CYDTE1766';
		$this->password        = ! empty( $this->settings['password'] ) ? $this->settings['password'] : '#cwCWRaJ2HH@';

		$user_id              = $this->user_id;
		$usps_password = $this->password;
		/** 
		 * Fire a filter hook for shipping user id
		 *
		 * @since 2002
		 * @param $user_id
		 */
		$user_id              = apply_filters( 'elex_usps_shipping_user_id', $this->user_id, $package );
		$get_service_endpoint = 'https://production.shippingapis.com/shippingapi.dll';
		$domestic             = $package_requests[0]['domestic'];
		$api                  = $domestic ? 'RateV4' : 'IntlRateV2';
		$request              = '<' . $api . 'Request USERID="' . $user_id . '" PASSWORD="' . $usps_password . '">' . "\n";
		$request             .= '<Revision>2</Revision>' . "\n";

		foreach ( $package_requests as $key => $package_request ) {
			$request .= $package_request['request_data'];
		}

		$request .= '</' . $api . 'Request>' . "\n";
		$request  = 'API=' . $api . '&XML=' . str_replace( array( "\n", "\r" ), '', $request );

		$transient = 'usps_quote_' . md5( $request );
		$response  = wp_remote_post(
			$get_service_endpoint,
			array(
				'timeout'   => 70,
				'sslverify' => 0,
				'body'      => $request,
			)
		);
		if ( is_wp_error( $response ) ) {
			$response = array(
				'status'  => 'failed',
				'message' => 'Something went wrong try again later.',
			);
			die( json_encode( $response ) );
		} else {
			$res       = simplexml_load_string( $response['body'] );
			$res       = json_encode( $res );
			$responses = json_decode( $res, true );
			if ( isset( $responses['Package'] ) && isset( $responses['Package']['Error'] ) ) {
				if ( isset( $responses['Package']['Error']['Description'] ) && ! empty( $responses['Package']['Error']['Description'] ) ) {
					$error_message = $responses['Package']['Error']['Description'];
				} else {
					$error_message = 'Something went wrong try again later.';
				}
				$response = array(
					'status'  => 'failed',
					'message' => $error_message,
				);
				die( json_encode( $response ) );
			}
			$response = $response['body'];
			set_transient( $transient, $response, DAY_IN_SECONDS * 30 );
		}
		$shipping_services = array();
		if ( $response ) {
			$xml = $this->get_parsed_xml( $response );
			if ( ! $xml ) {
				$response = array(
					'status'  => 'failed',
					'message' => 'Failed loading XML.',
				);
				die( json_encode( $response ) );
			}

			if ( ! is_object( $xml ) && ! is_a( $xml, 'SimpleXMLElement' ) ) {
				$response = array(
					'status'  => 'failed',
					'message' => 'Invalid XML response format',
				);
				die( json_encode( $response ) );
			}
			$usps_packages = $xml;
			if ( ! empty( $usps_packages ) ) {


				foreach ( $usps_packages as $usps_package ) {
					if ( ! $usps_package || ! is_object( $usps_package ) ) {
						continue;
					}

					$data_parts = explode( ':' , $usps_package->attributes()->ID );

					if ( count( $data_parts ) < 6 ) {
						$valid_response = false;
						continue;
					}

					list($package_item_id,$cart_item_qty,$package_length,$package_width,$package_height,$package_weight) = $data_parts;
					
					$quotes = $usps_package->children();

					$postage_services = array();

					if ( $domestic ) {

						$postage_services = $quotes->Postage;

					} else {

						$postage_services = $quotes->Service;

					}
					$this->method_title = __( 'USPS', 'ef-usps-woocommerce-shipping' );
					$this->title = isset( $this->settings['title'] ) ? $this->settings['title'] : $this->method_title;
					$this->id = WF_USPS_ID;
					include 'data-wf-get-service.php';
					
					$get_service = new WF_Get_Service_Data();
					//Code for the flat rate boxes.If the flat rate box is disabled in the settings we should not show the flatrate boxe service during shipment creation.
					
					foreach ( $postage_services as $postage_service ) {
						$rate_name = null;
						$rate_cost = null;
						$service = array();

						if ( $domestic ) {
							$code = strval( $postage_service->attributes()->CLASSID );
							$service = $get_service->get_service_domestic( $code );
						} else {
							$code = strval( $postage_service->attributes()->ID );
							$service = $get_service->get_service_international( $code );
						}
						if ( ! isset( $service ) ) {
							continue;
						}
						
						$rate_name = $service['name'];
						$rate_service_type = $service['service'];
						$rate_conatiner = $service['container'];
						
						if ( ( 'yes' === $this->settings['priority_flat_rate'] ) && 'VARIABLE' !== $service['container'] ) {
							continue;
						}


						if ( '' !== $code ) {
							if ( $domestic ) {
								if ( 'yes' == $this->settings['disable_commercial_rates'] ) {
									if ( ( (float) $postage_service->{'Rate'} ) > 0.0 ) {
										$cost = (float) $postage_service->{'Rate'} * $cart_item_qty;
									} else {
										continue;
									}
								} else {

									if ( ! empty( $postage_service->{'CommercialRate'} ) ) {
										$cost = (float) $postage_service->{'CommericalRate'} * $cart_item_qty;
										
									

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

							$delivery = strip_tags( htmlspecialchars_decode( (string) $postage_service->{'commitmentDate'} ) );

							if ( is_null( $rate_cost ) ) {
								$rate_cost = $cost;
							} elseif ( $cost < $rate_cost ) {
								$rate_cost = $cost;
							}
						}
						if ( $rate_cost > 0 && null != $rate_cost ) {
							$shipping_services[] = array(
								'name' => $rate_name,
								'service_type' => $rate_service_type,
								'container' => $rate_conatiner,
								'cost' => $rate_cost,
								'delivery' => $delivery,
								'code' => $code,
							);
						}
					}               
				}
			} else {
				// No rates
				$response = array(
					'status'  => 'failed',
					'message' => 'Invalid request; no rates returned.',
				);
				die( json_encode( $response ) );
			}
			if ( ! empty( $shipping_services ) ) {
				$response = array(
					'status'            => 'success',
					'shipping_services' => $shipping_services,
				);
				die( json_encode( $response ) );
			}
		}
		$response = array(
			'status'  => 'failed',
			'message' => 'Something went wrong try again later.',
		);
		die( json_encode( $response ) );
	}

	public function elex_usps_auth_get_service( $package, $stored_package = array() ) {
		
		if ( 'lbs' !== $this->weight_unit ) {
			$package['weight'] = wc_get_weight( $package['weight'], 'lbs', $this->weight_unit );
		}
		$this->client_id = ! empty( $this->settings['client_id'] ) ? $this->settings['client_id'] : '';
		$this->client_secret = ! empty( $this->settings['client_secret'] ) ? $this->settings['client_secret'] : '';
		$this->intergration = ! empty( $this->settings['integration_mode'] ) ? $this->settings['integration_mode'] : 'TEST';
		$this->fallback                     = ! empty( $this->settings['fallback'] ) ? $this->settings['fallback'] : 0;
		$this->auth_custom_services              = isset( $this->settings['services'] ) ? $this->settings['services'] : array();
		$order = $this->wf_load_order( $package['order_id'] );
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		$domestic = in_array( $order_shipping_country, $this->domestic ) ? true : false;

		$package_requests = $this->get_auth_package_request( $package );
		$stored_access_token = get_transient( 'usps_auth_token' );

		if ( false === $stored_access_token ) {
			$this->Elex_USPS_Auth_Token_generator_backend();
		}
		$stored_access_token = get_transient( 'usps_auth_token' );


		if ( 'LIVE' == $this->intergration ) {
			$rates_endpoint_api = $domestic ? 'https://apis.usps.com/prices/v3/total-rates/search' : 'https://apis.usps.com/international-prices/v3/total-rates/search';
		} else {
			$rates_endpoint_api = $domestic ? 'https://apis-tem.usps.com/prices/v3/total-rates/search' : 'https://apis-tem.usps.com/international-prices/v3/total-rates/search';
		}
 
		if ( $package_requests ) {
				$send_usps_request_encode = wp_json_encode( $package_requests['request_data'] );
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
				$response = array(
					'status'  => 'failed',
					'message' => 'Something went wrong try again later.',
				);
				die( json_encode( $response ) );
			}
				$response_body = json_decode( $response['body'] );
				
			if ( isset( $response_body->fault ) ) {
				if ( isset( $response_body->fault->faultstring ) && ! empty( $response_body->fault->faultstring ) ) {
					$error_msg = $response_body->fault->faultstring;
				} else {
					$error_msg = 'Something went wrong try again later.';
				}
				$response = array(
					'status'  => 'failed',
					'message' => $error_msg,
				);
				die( json_encode( $response ) );
				   
			}
			if ( isset( $response_body->error ) ) {
				if ( isset( $response_body->error->message ) && ! empty( $response_body->error->message ) ) {
					$error_msg = $response_body->error->message;
				} else {
					$error_msg = 'Something went wrong try again later.';
				}
				$response = array(
					'status'  => 'failed',
					'message' => $error_msg,
				);
				die( json_encode( $response ) );
			}
				
				$responses_ele = $response_body;         
		}
		if ( $response ) {
			if ( ! empty( $responses_ele ) ) {
				$this->method_title = __( 'USPS', 'ef-usps-woocommerce-shipping' );
						$this->title = isset( $this->settings['title'] ) ? $this->settings['title'] : $this->method_title;
						$this->id = WF_USPS_ID;
						$this->services = include  'data-wf-auth-services.php' ;
						include 'data-wf-get-service.php';
						$rate_name = null;
						$rate_cost = null;
						$service = array();
						$get_service = new WF_Get_Service_Data();
						  
						$quotes = $responses_ele->rateOptions;


				foreach ( $quotes as $quote ) {
					$code_zone = $quote->rates[0]->SKU;
					$code = substr( $code_zone, 0, 9 );
					if ( 'DUXP0XXXU' === $code ) {
								$code = 'DUXP0XXXX';
					}
					if ( '' !== $code ) {
						$service = $get_service->get_services_auth( $code );

						$rate_code      = $service['rate_code'];
						if ( isset( $this->auth_custom_services[ $rate_code ][ $code ] ) && empty( $this->auth_custom_services[ $rate_code ][ $code ]['enabled'] ) ) {
							continue;
						}
									
									
						$rate_name = $service['name'];
						$rate_service_type = $service['service'];
						$rate_conatiner = $service['container'];
						if ( '' !== $code ) {
							if ( isset( $quote->totalPrice ) ) {
								$cost = (float) $quote->totalPrice;
							} else {
								$cost = (float) $quote->totalBasePrice;
							}
						}
									
						$rate_cost = $cost;
						
					}
					if ( $rate_cost > 0 && null != $rate_cost ) {
						$shipping_services[] = array(
							'name' => $rate_name,
							'service_type' => $rate_service_type,
							'container' => $rate_conatiner,
							'cost' => $rate_cost,
							'code' => $code,
						);
					}               
				}           
			} else {
				$response = array(
					'status'  => 'failed',
					'message' => 'Invalid request; no rates returned.',
				);
				die( json_encode( $response ) );
			}
			
			if ( ! empty( $shipping_services ) ) {
				$response = array(
					'status'            => 'success',
					'shipping_services' => $shipping_services,
				);
				die( json_encode( $response ) );
			}
		}
		$response = array(
			'status'  => 'failed',
			'message' => 'Something went wrong try again later.',
		);
		die( json_encode( $response ) );
		
   
	 
	}

	public function get_auth_package_request( $package ) {
	
		$weight     = $package['weight'];
		$dimensions = array( $package['height'], $package['width'], $package['length'] );
		$extra_service = $package['exra_services'];
		$order                  = $this->wf_load_order( $package['order_id'] );
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		require_once 'class-elex-api-request.php';
		$frontend_auth_object = new ELEX_Shipping_API_Request();
		// To make it compatible with multivendor add on.
		
		$seller_id = $order->get_meta( 'elex_vendor_id' ) ? $order->get_meta( 'elex_vendor_id' ) : '';
		if ( '' != $seller_id ) {
			/** 
			 * Fire a filter hook for selex_get_vendor_address
			 *To make it compatible with multivendor add on.
			 * @since
			 * @param $seller_id
			 */
			$vendor_address = apply_filters( 'elex_get_vendor_address', $seller_id );
			$package['origin'] = isset( $vendor_address['vendor_zip'] ) ? $vendor_address['vendor_zip'] : '';    
		}

		$domestic = in_array( $order_shipping_country, $this->domestic ) ? true : false;
		if ( $domestic ) {
			$request_body = array(
				'originZIPCode' => ( isset( $package['origin'] ) && '' != $package['origin'] ) ? $package['origin'] : str_replace( ' ', '', strtoupper( $this->settings['origin'] ) ),
				'destinationZIPCode' => strtoupper( substr( $order->shipping_postcode, 0, 5 ) ),
				'weight' => (float) $weight,
				'length' => (float) $dimensions[2],
				'width' => (float) $dimensions[1],
				'height' => (float) $dimensions[0],
				'mailClass' => 'ALL',
				'priceType' => ( 'no' == $this->settings['disable_commercial_rates'] ? 'COMMERCIAL' : 'RETAIL' ),
				'mailingDate' => $frontend_auth_object->get_auth_estimated_shipping_date(),
				'extraServices' => $extra_service,
				


			);
		} else {
			$request_body = array(
				'originZIPCode' => ( isset( $package['origin'] ) && '' != $package['origin'] ) ? $package['origin'] : str_replace( ' ', '', strtoupper( $this->settings['origin'] ) ),
				'foreignPostalCode' => strtoupper( substr( $order->shipping_postcode, 0, 5 ) ),
				'destinationCountryCode' => strtoupper( $order_shipping_country ),
				'mailingDate' => $frontend_auth_object->get_auth_estimated_shipping_date(),
				'weight' => (float) $weight,
				'length' => (float) $dimensions[2],
				'width' => (float) $dimensions[1],
				'height' => (float) $dimensions[0],


				
			);
		}
		if ( isset( $package['seller_id'] ) && ! empty( $package['seller_id'] ) ) {
			$seller_id  = $package['seller_id'];
			$requests = array(
				'request_data' => $request_body,
				'domestic'     => $domestic,
				'seller_id'    => $seller_id, 
			);
		} else {                 
			$requests = array(
				'request_data' => $request_body,
				'domestic'     => $domestic,
			);
		}
		return $requests;
	}

	public function elex_evs_create_shipment( $post_id ) {

			// Load USPS Settings.
			$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
			$test_mode     = '';
			$stg           = '';


		// The printing of the shipping label using e-VS is not certified for our plug-in integration. So, we are redirecting all live mode
		// API calls to the test staging mode APIs. This will be revoked after obtaining the certification.
		if ( 'enable_certify' == $usps_settings['test_mode'] ) {
			$test_mode = 'Certify';
			$stg       = 'stg-';
		} elseif ( 'enable_no_certify' == $usps_settings['test_mode'] ) {
			$stg = 'stg-';
		}

		$usps_api_uri = 'https://' . $stg . 'secure.shippingapis.com/ShippingAPI.dll';

		$wfuspsmsg              = '';
		$order                  = $this->wf_load_order( $post_id );
		$order_data = wc_get_order( $post_id );

		
		$wf_usps_acting_service = isset( $_GET['wf_evs_usps_acting_service'] ) ? sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) : $order->get_shipping_method();
		$order_data->update_meta_data( 'wf_evs_usps_acting_service', (string) $wf_usps_acting_service );
		$order_data->save();
		$usps_printLabelType       = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';
		

		$this->debug( "<h3>Debug mode is ON. Please turn it off in the <a href='" . get_site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' target='_blank'>settings  page</a> to not see this.</h3>" );
		$requests = $this->generate_evs_shipping_requests( $order, $wf_usps_acting_service );

		$order_data->update_meta_data( 'USPS Label Requests', $requests );
		$order_data->save();
		
		if ( ! $requests ) {
			$wfuspsmsg = 0;
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		}

	

		$usps_label_details       = array();
		$usps_label_details_array = array();
		$label = array();
	
		foreach ( $requests as $request_arr ) {
			$request  = $request_arr['request_data'];
			$response = wp_remote_post(
				$usps_api_uri,
				array(
					'timeout'   => 70,
					'sslverify' => 0,
					'body'      => $request,
				)
			);
			if ( $this->bulk_label ) {
				if ( is_wp_error( $response ) ) {
					$wfuspsmsg = 2;

					$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
					$order_data->save();
					
					return;
				}
			} else {

				$this->debug( 'USPS REQUEST: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . htmlspecialchars( print_r( $request, true ), ENT_IGNORE ) . '</xmp></pre>' );

				$this->debug( 'USPS RESPONSE: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response, true ), ENT_IGNORE ) . '</pre>' );
				if ( is_wp_error( $response ) ) {
					$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
					$order_data->save();
				
					return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
					exit;
				}
			}

			$api_name                           = $this->get_api_name( $request );
			$xml_response                       = simplexml_load_string( $response['body'] );
			$shipment_id                        = '';
			$usps_label_details['ApiName']      = $api_name;
			//$usps_label_details['LabelImage']   = '';
			$usps_label_details['LabelType']    = $usps_printLabelType;
			$usps_label_details['package_info'] = isset( $request_arr['package_info'] ) ? $request_arr['package_info'] : '';

			switch ( $api_name ) {
				case 'eVSExpressMailIntlCertify':
				case 'eVSExpressMailIntl':
				case 'eVSPriorityMailIntlCertify':
				case 'eVSPriorityMailIntl':
				case 'eVSFirstClassMailIntlCertify':
				case 'eVSFirstClassMailIntl':
				case 'eVSBPM':
					if ( '' == $xml_response->LabelImage ) {
						$api_message = (string) $xml_response->Description . ' [' . (string) $xml_response->Number . ', ' . (string) $xml_response->Source . ']';

						$wfuspsmsg = 2;
						$order_data->update_meta_data( 'wfuspsmsg', $api_message );
						$order_data->save();
						if ( ! $this->bulk_label ) {
							return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
						}
					} else {
						// $usps_label_details['LabelImage'] = (string) $xml_response->LabelImage;
						$shipment_id                      = (string) $xml_response->BarcodeNumber;
						$usps_label_details['ShipmentId'] = $shipment_id;
						$label['LabelImage'] = (string) $xml_response->LabelImage;
						$label['ShipmentId'] = $shipment_id;
						

					}
					break;
				case 'eVSGXGGetLabelCertify':
				case 'eVSGXGGetLabel':
					if ( empty( $xml_response->USPSBarcodeNumber ) ) {
						$api_message = (string) $xml_response->Description . ' [' . (string) $xml_response->Number . ', ' . (string) $xml_response->Source . ']';

						$wfuspsmsg = 2;
						$order_data->update_meta_data( 'wfuspsmsg', $api_message );
						$order_data->save();

						if ( ! $this->bulk_label ) {
							return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
						}
					} else {
						include_once  'picqer/BarcodeGenerator.php' ;
						include_once  'picqer/BarcodeGeneratorPNG.php' ;
						include_once  'picqer/BarcodeGeneratorSVG.php' ;
						include_once  'picqer/BarcodeGeneratorJPG.php' ;
						include_once  'picqer/BarcodeGeneratorHTML.php' ;
						$generator                                = new BarcodeGeneratorPNG();
						$barcode_data                             = base64_encode( $generator->getBarcode( $xml_response->USPSBarcodeNumber, $generator::TYPE_CODE_128 ) );
						$label                                    = $this->wf_create_gxg_label( $barcode_data );
						$usps_label_details['barcode_data']       = $barcode_data;
						$usps_label_details['USPSBarcodeNumber']  = (string) $xml_response->USPSBarcodeNumber;
						$usps_label_details['FedExBarcodeNumber'] = (string) $xml_response->FedExBarcodeNumber;
						$usps_label_details['LabelImage']         = $label;
						if ( isset( $xml_response->CIImage ) && ! empty( $xml_response->CIImage ) ) {
							$usps_label_details['CIImage'] = (string) $xml_response->CIImage;
						}
						if ( isset( $xml_response->CIImagePage4 ) && ! empty( $xml_response->CIImagePage4 ) ) {
							$usps_label_details['CIImagePage4'] = (string) $xml_response->CIImagePage4;
						}
						$shipment_id                      = (string) $xml_response->USPSBarcodeNumber;
						$usps_label_details['ShipmentId'] = $shipment_id;
					}
					break;
				case 'DelivConfirmCertifyV4':
				case 'DeliveryConfirmationV4':
					if ( '' == $xml_response->DeliveryConfirmationLabel ) {
						$api_message = (string) $xml_response->Description . ' [' . (string) $xml_response->Number . ', ' . (string) $xml_response->Source . ']';

						$wfuspsmsg = 2;
						$order_data->update_meta_data( 'wfuspsmsg', $api_message );
						$order_data->save();
						if ( ! $this->bulk_label ) {
							return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
						}
					} else {
						$usps_label_details['LabelImage'] = (string) $xml_response->DeliveryConfirmationLabel;
						$shipment_id                      = (string) $xml_response->DeliveryConfirmationNumber;
						// Seems like first 8 characters are additional details (xxx + location) other than actual tracking id.
						$shipment_id                      = substr( $shipment_id, 8 );
						$usps_label_details['ShipmentId'] = $shipment_id;
					}
					break;
				case 'eVS' . $test_mode:
					if ( '' == $xml_response->LabelImage ) {
						$api_message = (string) $xml_response->Description . ' [' . (string) $xml_response->Number . ', ' . (string) $xml_response->Source . ']';

						$wfuspsmsg = 2;
						$order_data->update_meta_data( 'wfuspsmsg', $api_message );
						$order_data->save();

						if ( ! $this->bulk_label ) {
							return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
						}
					} else {
						// $usps_label_details['LabelImage'] = (string) $xml_response->LabelImage;
						$label['LabelImage'] = (string) $xml_response->LabelImage;
						$shipment_id                      = (string) $xml_response->BarcodeNumber;
						// Seems like first 8 characters are additional details (xxx + location) other than actual tracking id.
						$shipment_id                      = substr( $shipment_id, 8 );
						$usps_label_details['ShipmentId'] = $shipment_id;
						$label['ShipmentId'] = $shipment_id;

					}
					break;
				default:
					$wfuspsmsg = 0;

					if ( ! $this->bulk_label ) {
						return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
					}
			}

			if ( '' == $shipment_id ) {
				$wfuspsmsg = 0;

				if ( ! $this->bulk_label ) {
					return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
				}
			}

			$existing_labels = $order_data->get_meta( 'usps_evs_label_details_array', true );
			// Compatibility with Multivendor Addon.
			if ( isset( $request_arr['seller_id'] ) && ! empty( $request_arr['seller_id'] ) ) {
				$usps_label_details['seller_id'] = $request_arr['seller_id'];
			}
			if ( ! is_array( $existing_labels ) ) {
			$existing_labels = array();
			}
			if ( ! empty( $shipment_id ) ) {

				$existing_labels[ $shipment_id ] = $usps_label_details;

				$order_data = wc_get_order( intval( $post_id ) );
				$order_data->delete_meta_data( 'usps_evs_label_details_array' );
				$order_data->save();
				$order_data = wc_get_order( intval( $post_id ) );
				$order_data->add_meta_data( 'usps_evs_label_details_array', $existing_labels );
				$order_data->save();
				$stored_labels = get_option( 'usps_evs_label_image', array() );
				$stored_labels[ $shipment_id ] = $label;
				update_option( 'usps_evs_label_image', $stored_labels );

				$usps_label_details_array[ $shipment_id ] = $usps_label_details;
			}       
		}
		if ( empty( $usps_label_details_array ) ) {
			$wfuspsmsg = 8;

			if ( ! $this->bulk_label ) {
				return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			}
		}

		
		
		$shipment_id_cs = '';

		$wfuspsmsg = 7;
		
		if ( 'DelivConfirmCertifyV4' == $api_name || 'DeliveryConfirmationV4' == $api_name || 'eVS' . $test_mode == $api_name || 'eVSExpressMailIntlCertify' == $api_name || 'eVSExpressMailIntl' == $api_name || 'eVSPriorityMailIntl' == $api_name || 'eVSFirstClassMailIntlCertify' == $api_name || 'eVSFirstClassMailIntl' == $api_name ) {
			foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
				$shipment_id_cs .= $shipment_id . ',';
			}
			$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
		}


		try {
			$admin_notice = WfTrackingUtil::update_tracking_data( $post_id, $shipment_id_cs, 'united-states-postal-service-usps', 'wf_usps_shipment_source', 'wf_usps_shipment_result' );
		} catch ( Exception $e ) {
			$admin_notice = '';
			// Do nothing.
		}

			// Shipment Tracking (Auto)
		if ( '' != $admin_notice ) {
			WF_Tracking_Admin_Usps::display_admin_notification_message( $post_id, $admin_notice );
		} //else {
			// 	//Do your plugin's desired redirect.
			// 	//exit;
			// }

			$this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			return true;

		return true;
	}

	public function elex_auth_create_shipment( $post_id ) {
	
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$this->intergration = ! empty( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'TEST';
		$wfuspsmsg = '';
		$order = $this->wf_load_order( $post_id );
		$order_data = wc_get_order( $post_id );
		
		$wf_usps_acting_service = isset( $_GET['wf_evs_usps_acting_service'] ) ? sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) : $order->get_shipping_method();
		$order_data->update_meta_data( 'wf_evs_usps_acting_service', (string) $wf_usps_acting_service );
		$order_data->save();
		$usps_printLabelType       = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';
	
		$this->debug( "<h3>Debug mode is ON. Please turn it off in the <a href='" . get_site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' target='_blank'>settings  page</a> to not see this.</h3>" );

		$stored_access_token = get_transient( 'usps_auth_token' );


		if ( false === $stored_access_token ) {
			$this->Elex_USPS_Auth_Token_generator_backend();
		}
		$stored_access_token = get_transient( 'usps_auth_token' );

		$stored_payment_token = get_transient( 'usps_payment_token' );
		if ( false === $stored_payment_token ) {
			$this->Elex_USPS_Payment_Token_generator( $usps_settings );
		}
		$stored_payment_token = get_transient( 'usps_payment_token' );

		

		$label_request_body = $this->generate_auth_label_shipping_requests( $order );
		$order_data->update_meta_data( 'USPS Label Requests', $label_request_body );
		$order_data->save();
		if ( 'error_extra_service' == $label_request_body ) {
			$wfuspsmsg = 2;
			$this->debug( 'REQUEST FAILED - Extra Service Should not be more than 5 ' );
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		}
		if ( ! $label_request_body ) {
			$wfuspsmsg = 0;
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		}

		$usps_label_details       = array();
		$usps_label_details_array = array();
		$label = array();
		foreach ( $label_request_body as $request_arr ) {
	

			$enocoded_request = wp_json_encode( $request_arr['request_data'] );
			$response = wp_remote_post( 
				$request_arr['api_endpoint'],
				array(
					'method' => 'POST',
					'timeout' => 40,
					'blocking' => true,
					'body' => $enocoded_request,
					'headers' => array(
						'Authorization' => 'Bearer ' . $stored_access_token,
						'X-Payment-Authorization-Token' => $stored_payment_token,
						'Content-Type' => 'application/json',
					),
				)
			);
			if ( $this->bulk_label ) {
				if ( is_wp_error( $response ) ) {
					$wfuspsmsg = 2;

					$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
					$order_data->save();

					return;
				}
			} else {

				$this->debug( 'USPS REQUEST: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . htmlspecialchars( print_r( json_encode( $request_arr['request_data'], JSON_PRETTY_PRINT ), true ), ENT_IGNORE ) . '</xmp></pre>' );

				$this->debug( 'USPS RESPONSE: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response['body'], true ), ENT_IGNORE ) . '</pre>' );

				if ( is_wp_error( $response ) ) {

					$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
					$order_data->save();
				
					return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
					exit;
				}
			}
				$shipment_id                        = '';
				$usps_label_details['ApiName']      = 'auth';
				//$usps_label_details['LabelImage']   = '';
				$usps_label_details['LabelType']    = $usps_printLabelType;
				$usps_label_details['package_info'] = isset( $request_arr['package_info'] ) ? $request_arr['package_info'] : '';

					$response_body = $response['body'];
					$response_body_er = json_decode( $response['body'] );
				
			if ( empty( $response_body ) ) {
				$wfuspsmsg = 0;
				if ( ! $this->bulk_label ) {
					return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
				}
			}
			if ( isset( $response_body_er ) && isset( $response_body_er->error->errors[0]->detail ) ) {
				$msg = $response_body_er->error->errors[0]->detail;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', $msg );
					$order_data->save();

				if ( ! $this->bulk_label ) {
						return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
				}
			}
			if ( isset( $response_body_er ) && isset( $response_body_er->error ) ) {
				$msg = $response_body_er->error->message;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', $msg );
					$order_data->save();

				if ( ! $this->bulk_label ) {
							return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
				}
			}
					$metadata = null;
					$metaimage = null;
		
			if ( $response_body && empty( $response_body_er ) ) {
							$parts = explode( '--', $response_body );
						
					
				foreach ( $parts as $part ) {
					$splited_array = explode( "\r\n\r\n", $part, 2 );
					if ( count( $splited_array ) >= 2 ) {
								
						list($rawHeaders,$content) = $splited_array;
					}
							
					$headers = [];

					if ( isset( $rawHeaders ) ) {
						foreach ( explode( "\r\n", $rawHeaders ) as $header ) {
							$splited_array_2 = explode( ': ', $header );
							if ( count( $splited_array_2 ) >= 2 ) {
								list($name,$value) = $splited_array_2;
								$headers[ $name ] = $value;
							}                       
						}
					}

					$contentDisposition = isset( $headers['Content-Disposition'] ) ? $headers['Content-Disposition'] : '';
					if ( strpos( $contentDisposition, 'name="labelMetadata"' ) !== false ) {
								
						$metadata = json_decode( $content, true );
					} elseif ( strpos( $contentDisposition, 'name="labelImage"' ) !== false ) {
								
						$imageData = $content;
					}
				}
			}
			$label['LabelImage'] = $imageData;
			if ( isset( $metadata['trackingNumber'] ) ) {
				$shipment_id = $metadata['trackingNumber'];
			}
			if ( isset( $metadata['internationalTrackingNumber'] ) ) {
				$shipment_id = $metadata['internationalTrackingNumber'];
			}
			$usps_label_details['ShipmentId'] = $shipment_id;
			$label['ShipmentId'] = $shipment_id;

			if ( '' == $shipment_id ) {
				$wfuspsmsg = 0;

				if ( ! $this->bulk_label ) {
					return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
				}
			}

			$existing_labels = $order_data->get_meta( 'usps_evs_label_details_array', true );
			// Compatibility with Multivendor Addon.
			if ( isset( $request_arr['seller_id'] ) && ! empty( $request_arr['seller_id'] ) ) {
				$usps_label_details['seller_id'] = $request_arr['seller_id'];
			}
			if ( ! is_array( $existing_labels ) ) {
			$existing_labels = array();
			}
			if ( ! empty( $shipment_id ) ) {

				$existing_labels[ $shipment_id ] = $usps_label_details;

				$order_data = wc_get_order( intval( $post_id ) );
				$order_data->delete_meta_data( 'usps_evs_label_details_array' );
				$order_data->save();
				$order_data = wc_get_order( intval( $post_id ) );
				$order_data->add_meta_data( 'usps_evs_label_details_array', $existing_labels );
				$order_data->save();
				$stored_labels = get_option( 'usps_evs_label_image', array() );
				$stored_labels[ $shipment_id ] = $label;
				update_option( 'usps_evs_label_image', $stored_labels );

				$usps_label_details_array[ $shipment_id ] = $usps_label_details;
			}       
		}
		if ( empty( $usps_label_details_array ) ) {
			$wfuspsmsg = 8;

			if ( ! $this->bulk_label ) {
				return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			}
		}

		
		
		$shipment_id_cs = '';

		$wfuspsmsg = 7;
		
		
		foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
			$shipment_id_cs .= $shipment_id . ',';
		}
				$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
			


		try {
			$admin_notice = WfTrackingUtil::update_tracking_data( $post_id, $shipment_id_cs, 'united-states-postal-service-usps', 'wf_usps_shipment_source', 'wf_usps_shipment_result' );
		} catch ( Exception $e ) {
			$admin_notice = '';
			// Do nothing.
		}

			// Shipment Tracking (Auto)
		if ( '' != $admin_notice ) {
			WF_Tracking_Auth_Admin_Usps::display_admin_notification_message( $post_id, $admin_notice );
		} 
			$this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			return true;
		
		return true;

	}

	public function generate_auth_label_shipping_requests( $order ) {
	
		$order_shipping_country = $order->shipping_country;

		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}

		if ( 'US' == $order_shipping_country ) {
			$requests = $this->elex_auth_domestic_label_request( $order );
		} else {
			if ( in_array( $order_shipping_country, $this->us_territories_code ) || in_array( $order_shipping_country, $this->us_associated_states ) ) {
				$requests = $this->elex_auth_domestic_label_request( $order );
			} else {
				$requests = $this->elex_auth_international_label_request( $order );
			}
		}
		
		return $requests;

	}

	public function elex_auth_international_label_request( $order ) {
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$test_mode              = '';
		$stg                    = '';
		$order_items            = $order->get_items();
		$order_shipping_country = $order->shipping_country;
		$order_id = $order->get_id();
		$shipping_method        = $order->get_shipping_method();

		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}

		$gross_weight        = 0;
		$shipping_first_name = $order->shipping_first_name;
		$shipping_last_name  = $order->shipping_last_name;
		$shipping_company    = $order->shipping_company;
		$shipping_address_1  = $order->shipping_address_1;
		$shipping_address_2  = $order->shipping_address_2;
		$shipping_city       = $order->shipping_city;
		$shipping_postcode   = $order->shipping_postcode;
		$shipping_country    = $order_shipping_country;
		$shipping_state      = $order->shipping_state;
		$billing_email       = $order->billing_email;
		$billing_phone       = $order->billing_phone;

		if ( ! class_exists( 'WF_Shipping_USPS' ) ) {
			include_once 'class-wf-shipping-usps.php';
		}

		$wfsusps                     = new WF_Shipping_USPS();
		$shipping_country_name       = $wfsusps->get_country_name( $order_shipping_country );

		$usps_auth_api_mode = isset( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'LIVE';
		if ( 'LIVE' === $usps_auth_api_mode ) {
			$api_endpoint = 'https://apis.usps.com/international-labels/v3/international-label';
			
		} else {
			$api_endpoint = 'https://apis-tem.usps.com/international-labels/v3/international-label';
		}
		$usps_origin                 = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
		$usps_auth_label_size = isset( $usps_settings['auth_printLabelSize'] ) ? $usps_settings['auth_printLabelSize'] : '4X6LABEL';
		$usps_auth_label_type = isset( $usps_settings['auth_printLabelType'] ) ? $usps_settings['auth_printLabelType'] : 'PDF';

		$usps_senderName             = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
		$usps_processingCategory = isset( $usps_settings['processingCategory'] ) ? $usps_settings['processingCategory'] : 'MACHINABLE';
		$usps_senderCompanyName      = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
		$usps_senderAddressLine1     = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
		$usps_senderAddressLine2     = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
		$usps_senderCity             = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
		$usps_senderState            = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
		$usps_senderEmail            = isset( $usps_settings['senderEmail'] ) ? $usps_settings['senderEmail'] : '';
		$usps_senderPhone            = isset( $usps_settings['senderPhone'] ) ? $usps_settings['senderPhone'] : '';
		$usps_packing_method         = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';
		$usps_hold_for_manifest      = isset( $usps_settings['hold_for_manifest'] ) ? $usps_settings['hold_for_manifest'] : 'N';
		$usps_auth_content = isset( $usps_settings['customs_content_type_auth'] ) ? $usps_settings['customs_content_type_auth'] : 'OTHER';
		$usps_aestin = isset( $usps_settings['sender_AESITN'] ) ? $usps_settings['sender_AESITN'] : '';
		$usps_invoice = isset( $usps_settings['sender_invoice'] ) ? $usps_settings['sender_invoice'] : '';
		$usps_license = isset( $usps_settings['sender_license'] ) ? $usps_settings['sender_license'] : '';
		$usps_certificate = isset( $usps_settings['sender_certificate'] ) ? $usps_settings['sender_certificate'] : '';
		$usps_importers_refernce_type = isset( $usps_settings['importers_refernce_type'] ) ? $usps_settings['importers_refernce_type'] : 'VAT_NUMBER';
		$usps_importers_reference = isset( $usps_settings['importers_reference_auth'] ) ? $usps_settings['importers_reference_auth'] : '';
		$usps_importers_phone_number = isset( $usps_settings['importers_phone_number_auth'] ) ? $usps_settings['importers_phone_number_auth'] : '';




		$sendername_parts     = explode( ' ', $usps_senderName );
		$sender_lastname      = array_pop( $sendername_parts );
		$sender_firstname     = implode( ' ', $sendername_parts );
		$shipmentErrorMessage = '';
		$request_type         = '';
		// This api call is for international (outside US) shipping.
		if ( 'US' == $order_shipping_country ) {
			return false;
		}

		
		$package_data_array = $this->wf_get_package_data( $order );
		$package_data_array = $this->manual_packages( $package_data_array );    // Override by posted values (dimensions and weight)
		if ( empty( $package_data_array ) ) {
			return false;
		}
		$requests = array();
		
		$address1 = isset( $shipping_address_1 ) && ! empty( $shipping_address_1 ) ? $shipping_address_1 : $shipping_address_2;
		$address2 = isset( $shipping_address_2 ) && ! empty( $shipping_address_2 ) ? $shipping_address_2 : $shipping_address_1;

		
		require_once 'data-wf-get-service.php';
		$get_service_data = new WF_Get_Service_Data();
		require_once 'class-elex-api-request.php';
		$frontend_auth_object = new ELEX_Shipping_API_Request();
		foreach ( $package_data_array as &$pack ) {
			
			if ( empty( $pack['Service_code'] ) ) :
				$service_id = null;
				$package_extra = null;
				foreach ( $order->get_items( 'shipping' ) as $shipping ) {
					
					$service_id = ( empty( $service_id ) ) ? $shipping->get_meta( 'package_sku' , true ) : false;
				}

				if ( ! empty( $service_id ) && isset( $service_id ) ) {

					$pack['Service_code'] = $service_id;
				} else {
					$service_id = $this->wf_get_usps_auth_int_shipping_service_type( $shipping_method, $order_id );
					$pack['Service_code'] = $service_id;
				}
				
			endif;
			
		}
		
		foreach ( $package_data_array as $package_data ) {
			if ( isset( $package_data['origin'] ) && ! empty( $package_data['origin'] ) ) {
				$usps_origin             = isset( $package_data['origin']['postcode'] ) ? $package_data['origin']['postcode'] : '';            
				$usps_senderName         = isset( $package_data['origin']['first_name'] ) ? $package_data['origin']['first_name'] : '';
				$usps_senderCompanyName  = isset( $package_data['origin']['company'] ) ? $package_data['origin']['company'] : '';
				$usps_senderAddressLine1 = isset( $package_data['origin']['address_1'] ) ? $package_data['origin']['address_1'] : '';
				$usps_senderAddressLine2 = isset( $package_data['origin']['address_2'] ) ? $package_data['origin']['address_2'] : '';
				$usps_senderCity         = isset( $package_data['origin']['city'] ) ? $package_data['origin']['city'] : '';
				$usps_senderState        = isset( $package_data['origin']['state'] ) ? $package_data['origin']['state'] : '';
				$usps_senderEmail        = isset( $package_data['origin']['email'] ) ? $package_data['origin']['email'] : '';
				$usps_senderPhone        = isset( $package_data['origin']['phone'] ) ? $package_data['origin']['phone'] : '';
			}
			if ( 'IREGULAR' == $usps_processingCategory ) {
				$usps_processingCategory = 'MACHINABLE';
			}
			$package_total_value = 0;
			if ( isset( $package_data['Items'] ) ) {
						
				$item_quantity_map = $package_data['Items'];
				foreach ( $item_quantity_map as $item_id => $quantity ) {
						
					if ( 'per_item' == $usps_packing_method ) {
						$quantity = 1;
					}
					$product_data         = wc_get_product( $item_id );
					$item_description     = $product_data->post->post_excerpt ? $product_data->post->post_excerpt : $product_data->post->post_title;
						
					$item_price           = $product_data->get_price();
					$package_total_value += ( $item_price * $quantity );
					if ( 'lbs' === $this->weight_unit ) {
						$item_weight_lbs      = $product_data->get_weight();

					} else {
						$item_weight_lbs      = wc_get_weight( $product_data->get_weight(), 'lbs' );

					}
					// $item_net_ounces      = wc_get_weight( $product_data->get_weight(), 'oz' );
					$gross_weight         = $gross_weight + $item_net_ounces;
					$product_parent_id    = $product_data->get_parent_id();
					if ( $product_parent_id ) {
						$parent_product_data = wc_get_product( $product_parent_id );
						$hst                    = $parent_product_data->get_meta( '_elex_usps_hs_code', true );
						$country_of_manufacture = $parent_product_data->get_meta( '_elex_usps_manufacture_country', true );
						$commodity              = $parent_product_data->get_meta( '_elex_usps_commodity', true );
					} else {

						$hst                    = $product_data->get_meta( '_elex_usps_hs_code', true );
						$country_of_manufacture = $product_data->get_meta( '_elex_usps_manufacture_country', true );
						$commodity              = $product_data->get_meta( '_elex_usps_commodity', true );
					}
				}
			} else {
				// TODO: All items will be part of show in case of API.
				$orderItems = $order->get_items();
				$item_desc_value = array();
				foreach ( $orderItems as $orderItem ) {
					$package_data_info       = $package_data['PackageInfo'];
					$package_data_info_items = $package_data_info['items'];
					
					foreach ( $package_data_info_items as $package_data_info_items_key => $package_data_info_item ) {
						if ( ( $orderItem['product_id'] == $package_data_info_items_key ) || ( $orderItem['variation_id'] == $package_data_info_items_key ) ) {

							$item_id = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
							if ( 'per_item' == $usps_packing_method ) {
								$quantity = 1;
							} else {
								$quantity = $orderItem['qty'];
							}
							$product_data         = wc_get_product( $item_id );
							$item_description     = $product_data->get_title();
							$item_description     = str_replace( '&', '', $item_description );
							$item_price           = $product_data->get_price();
							$package_total_value += $item_price ;
							$item_weight_lbs      = wc_get_weight( $product_data->get_weight(), 'lbs' );
							

							$product_parent_id = $product_data->get_parent_id();
							if ( $product_parent_id ) {

								$parent_product_data = wc_get_product( $product_parent_id );
								$hst                    = $parent_product_data->get_meta( '_elex_usps_hs_code', true );
								$country_of_manufacture = $parent_product_data->get_meta( '_elex_usps_manufacture_country', true );
								$commodity              = $parent_product_data->get_meta( '_elex_usps_commodity', true );
								
							} else {
								$hst                    = $product_data->get_meta( '_elex_usps_hs_code', true );
								$country_of_manufacture = $product_data->get_meta( '_elex_usps_manufacture_country', true );
								$commodity              = $product_data->get_meta( '_elex_usps_commodity', true );
							}
							$temp_array = array(
								'itemDescription' => $item_description,
								'itemQuantity' => $quantity,
								'itemTotalValue' => (int) $item_price,
								'itemTotalWeight' => $item_weight_lbs,
								'countryofOrigin' => $country_of_manufacture,
							);
							$gross_weight = $gross_weight + $package_data['WeightInOunces'];
								array_push( $item_desc_value, $temp_array );
						}
					}
				}
			}

			$service_data = $get_service_data->get_services_auth( $package_data['Service_code'] );
			$flat_rate_dim = $get_service_data->get_dimension_data( $service_data['container_code'] );
			if ( ! empty( $flat_rate_dim ) ) {
				$package_data['Width'] = $flat_rate_dim['width'];
				$package_data['Length'] = $flat_rate_dim['length'];
				$package_data['Height'] = $flat_rate_dim['height'];
			}
			if ( 'lbs' !== $package_data['PackageInfo']['units']['weight'] ) {
				$package_data['Weight'] = wc_get_weight( $package_data['Weight'], 'lbs', $package_data['PackageInfo']['units']['weight'] );
			}
			$item_value = '';
			if ( ! empty( $package_data['PackageInfo']['items'] ) ) {
				$item_quantity_map = $package_data['PackageInfo']['items'];
				
				foreach ( $item_quantity_map as $item_id => $item_details ) {
					$product_data  = wc_get_product( $item_id );
					$product_title = $product_data->get_data();
					
					if ( is_array( $product_title ) ) {
						$item_description = $product_title['name'];
						$item_description     = str_replace( '&', '', $item_description );
						$item_price       = $product_data->get_price();
					}

					if ( is_object( $product_title ) ) {
						$item_description = $item_details->get_name();
						$item_description     = str_replace( '&', '', $item_description );
						$item_price       = $item_details->get_price();
					}
					if ( is_array( $item_details ) ) {
							
						$item_value = $item_price * $item_details['qty'] ;
					}

					if ( is_object( $item_details ) ) {
						
						$item_value = $item_price * $item_details->quantity ;
					}               
				}
			}
			$li = array(
				'invoiceNumber' => '',
			);
			for ( $i = 0; $i < $package_data['BoxCount']; $i++ ) {
				$request_body = array(
					'imageInfo' => array(
						'imageType' => $usps_auth_label_type,
						'labelType' => '4X6LABEL',
						'holdForManifest' => ( 'N' == $usps_hold_for_manifest ) ? false : true,
					),
					'toAddress' => array(
						'firstName' => $shipping_first_name,
						'lastName' => $shipping_last_name,
						'streetAddress' => $address1,
						'secondaryAddress' => $address2,
						'city' => $shipping_city,
						'postalCode' => $shipping_postcode,
						'country' => $shipping_country_name,
						'countryISOAlpha2Code' => $shipping_country,
						'phone' => $billing_phone,
						'firm' => $shipping_company,
					),
					'fromAddress' => array(
						'firstName' => $usps_senderName,
						'streetAddress' => $usps_senderAddressLine1,
						'secondaryAddress' => $usps_senderAddressLine2,
						'city' => $usps_senderCity,
						'state' => $usps_senderState,
						'ZIPCode' => $usps_origin,
						'phone' => $usps_senderPhone,
						'email' => is_email( $usps_senderEmail ) ? $usps_senderEmail : '',
						'firm' => $usps_senderCompanyName,
					),
					'packageDescription' => array(
						'mailClass' => $service_data['mail_class'],
						'rateIndicator' => $service_data['container_code'],
						'weightUOM' => 'lb',
						'weight' => (float) ceil( $package_data['Weight'] ),
						'dimensionsUOM' => 'in',
						'length' => (float) $package_data['Length'],
						'width' => (float) $package_data['Width'],
						'height' => (float) $package_data['Height'],
						'shape' => 'RECTANGLE',
						'processingCategory' => $usps_processingCategory,
						'mailingDate' => $frontend_auth_object->get_auth_estimated_shipping_date(),
						// "extraServices"=> [
							
						// ],
						'destinationEntryFacilityType' => 'NONE',
						'packageOptions' => array(
							'packageValue' => $item_value,
						),
					),
					'customsForm' => array(
						'AESITN' => $usps_aestin,
						'customsContentType' => $usps_auth_content,
						'importersReference' => array(
							'referenceType' => $usps_importers_refernce_type,
							'reference' => $usps_importers_reference,
							'contact' => array(
								'phone' => $usps_importers_phone_number,
							),

						),
						'contents' => $item_desc_value,
					),

				);
				if ( isset( $usps_invoice ) && ! empty( $usps_invoice ) ) {
					$request_body['customsForm']['invoiceNumber'] = $usps_invoice;
				}
				if ( isset( $usps_license ) && ! empty( $usps_license ) ) {
					$request_body['customsForm']['licenseNumber'] = $usps_license;
				}
				if ( isset( $usps_certificate ) && ! empty( $usps_certificate ) ) {
					$request_body['customsForm']['certificateNumber'] = $usps_certificate;
				}
				if ( isset( $hst ) && ! empty( $hst ) ) {
					$request_body['customsForm']['contents'][0]['HSTariffNumber'] = $hst;
				}
				$package_data['PackageInfo']['dimension']['width']  = (string) $package_data['Width'];
				$package_data['PackageInfo']['dimension']['length'] = (string) $package_data['Length'];
				$package_data['PackageInfo']['dimension']['height'] = (string) $package_data['Height'];
				$package_data['PackageInfo']['dimension']['weight'] = (string) $package_data['Weight'];
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'api_endpoint' => $api_endpoint,
						'request_data' => $request_body,
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
						'seller_id'    => $seller_id,
					);
				} else {                   
					$requests[] = array(
						'api_endpoint' => $api_endpoint,
						'request_data' => $request_body,
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
					);
				}
			}
		}

		return $requests;

	}

	public function elex_auth_domestic_label_request( $order ) {
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$test_mode              = '';
		$stg                    = '';
		$order_id = $order->get_id();
		$shipping_method        = $order->get_shipping_method();
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		


		$shipping_first_name         = $order->shipping_first_name;
		$shipping_last_name          = $order->shipping_last_name;
		$shipping_company            = $order->shipping_company;
		$shipping_address_1          = $order->shipping_address_1;
		$shipping_address_2          = $order->shipping_address_2;
		$shipping_city               = $order->shipping_city;
		$shipping_postcode           = $this->getZip4and5( $order->shipping_postcode );
		$shipping_country            = $order_shipping_country;
		$shipping_state              = $order->shipping_state;
		$billing_email               = $order->billing_email;
		$billing_phone               = $order->billing_phone;
		$order_total                 = $order->get_subtotal();
		$shipmentErrorMessage        = '';

		$usps_auth_api_mode = isset( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'LIVE';
		if ( 'LIVE' === $usps_auth_api_mode ) {
			$api_endpoint = 'https://apis.usps.com/labels/v3/label';
		} else {
			$api_endpoint = 'https://apis-tem.usps.com/labels/v3/label';
		}
		$usps_origin                 = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
		$usps_auth_label_size = isset( $usps_settings['auth_printLabelSize'] ) ? $usps_settings['auth_printLabelSize'] : '4X6LABEL';
		$usps_auth_label_type = isset( $usps_settings['auth_printLabelType'] ) ? $usps_settings['auth_printLabelType'] : 'PDF';
		$usps_senderName             = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
		$usps_processingCategory = isset( $usps_settings['processingCategory'] ) ? $usps_settings['processingCategory'] : 'MACHINABLE';
		$usps_senderCompanyName      = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
		$usps_senderAddressLine1     = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
		$usps_senderAddressLine2     = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
		$usps_senderCity             = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
		$usps_senderState            = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
		$usps_senderEmail            = isset( $usps_settings['senderEmail'] ) ? $usps_settings['senderEmail'] : '';
		$usps_senderPhone            = isset( $usps_settings['senderPhone'] ) ? $usps_settings['senderPhone'] : '';
		$usps_hide_postage = isset( $usps_settings['hide_postage'] ) && 'yes' == $usps_settings['hide_postage'] ? true : false;
		$usps_hide_mail_date = isset( $usps_settings['hide_maildate'] ) && 'yes' == $usps_settings['hide_maildate'] ? true : false;



		$shipping_method = $order->get_shipping_method();
		$package_data_array = $this->wf_get_package_data( $order );
		$package_data_array = $this->manual_packages( $package_data_array );  // Override by posted values (dimensions and weight)
		if ( empty( $package_data_array ) ) {
			return false;
		}

		$address1 = isset( $shipping_address_1 ) && ! empty( $shipping_address_1 ) ? $shipping_address_1 : $shipping_address_2;
		$address2 = isset( $shipping_address_2 ) && ! empty( $shipping_address_2 ) ? $shipping_address_2 : $shipping_address_1;

		$requests = array();
		$index = 0;
		require_once 'data-wf-get-service.php';
		$get_service_data = new WF_Get_Service_Data();
		require_once 'class-elex-api-request.php';
		$frontend_auth_object = new ELEX_Shipping_API_Request();
	
		foreach ( $package_data_array as &$pack ) {
			
			$i = 1;
			if ( empty( $pack['Service_code'] ) ) :
				$service_id = null;
				$package_extra = null;
				foreach ( $order->get_items( 'shipping' ) as $shipping ) {
					$service_id = ( empty( $service_id ) ) ? $shipping->get_meta( 'package_sku' , true ) : false;
					$package_extra = ( empty( $package_extra ) ) ? $shipping->get_meta( 'package_data', true ) : false; 
				}
				if ( ! empty( $service_id ) && isset( $service_id ) ) {
					$pack['Service_code'] = $service_id;
					$pack['Extra_service_code'] = $package_extra[ 'package_' . $i ]['extra_ids'];
				} else {
					$service_id = $this->wf_get_usps_auth_shipping_service_type( $shipping_method, $order_id );
					$pack['Service_code'] = $service_id;
					$pack['Extra_service_code'] = null;
				}
				
				$i++;
			endif;
			
		}

		foreach ( $package_data_array as $package_data ) {
			$extra_service = null;
			if ( $package_data['Extra_service_code'] && ! empty( $package_data['Extra_service_code'] ) && is_object( $package_data['Extra_service_code'] ) ) {
				$extra_service = get_object_vars( $package_data['Extra_service_code'] );
				$extra_service = array_map( 'intval', $extra_service );
			}
			
			if ( isset( $package_data['origin'] ) && ! empty( $package_data['origin'] ) ) {
				$usps_origin             = isset( $package_data['origin']['postcode'] ) ? $package_data['origin']['postcode'] : '';            
				$usps_senderName         = isset( $package_data['origin']['first_name'] ) ? $package_data['origin']['first_name'] : '';
				$usps_senderCompanyName  = isset( $package_data['origin']['company'] ) ? $package_data['origin']['company'] : '';
				$usps_senderAddressLine1 = isset( $package_data['origin']['address_1'] ) ? $package_data['origin']['address_1'] : '';
				$usps_senderAddressLine2 = isset( $package_data['origin']['address_2'] ) ? $package_data['origin']['address_2'] : '';
				$usps_senderCity         = isset( $package_data['origin']['city'] ) ? $package_data['origin']['city'] : '';
				$usps_senderState        = isset( $package_data['origin']['state'] ) ? $package_data['origin']['state'] : '';
				$usps_senderEmail        = isset( $package_data['origin']['email'] ) ? $package_data['origin']['email'] : '';
				$usps_senderPhone        = isset( $package_data['origin']['phone'] ) ? $package_data['origin']['phone'] : '';
			}


			$service_data = $get_service_data->get_services_auth( $package_data['Service_code'] );
			if ( ( 'MEDIA_MAIL' === $service_data['mail_class'] || 'LIBRARY_MAIL' === $service_data['mail_class'] || 'BOUND_PRINTED_MATTER' === $service_data['mail_class'] ) && ( 'MACHINABLE' === $usps_processingCategory || 'NON_MACHINABLE' === $usps_processingCategory ) ) {
				$usps_processingCategory = 'IRREGULAR';
			}
			$flat_rate_dim = $get_service_data->get_dimension_data( $service_data['container_code'] );
			if ( ! empty( $flat_rate_dim ) ) {
				$package_data['Width'] = $flat_rate_dim['width'];
				$package_data['Length'] = $flat_rate_dim['length'];
				$package_data['Height'] = $flat_rate_dim['height'];
			}
			if ( isset( $package_data['PackageInfo']['units']['weight'] ) && 'lbs' !== $package_data['PackageInfo']['units']['weight'] ) {
				$package_data['Weight'] = wc_get_weight( $package_data['Weight'], 'lbs', $package_data['PackageInfo']['units']['weight'] );
			}
			$item_value = '';
			if ( ! empty( $package_data['PackageInfo']['items'] ) ) {
				$item_quantity_map = $package_data['PackageInfo']['items'];
				foreach ( $item_quantity_map as $item_id => $item_details ) {
					$product_data  = wc_get_product( $item_id );
					$product_title = $product_data->get_data();
					if ( is_array( $product_title ) ) {
						$item_description = $product_title['name'];
						$item_description     = str_replace( '&', '', $item_description );
						$item_price       = $product_data->get_price();
					}

					if ( is_object( $product_title ) ) {
						$item_description = $item_details->get_name();
						$item_description     = str_replace( '&', '', $item_description );
						$item_price       = $item_details->get_price();
					}
					if ( is_array( $item_details ) ) {
							
						$item_value = $item_price * $item_details['qty'] ;
					}

					if ( is_object( $item_details ) ) {
						
						$item_value = $item_price * $item_details->quantity ;
					}               
				}
			}
			for ( $i = 0; $i < $package_data['BoxCount']; $i++ ) {
				if ( isset( $extra_service ) && count( $extra_service ) > 5 ) {
					

					$order->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - Extra Service Should not be more than 5' );
					$order->save();

					return 'error_extra_service';
				}
				$request_body = array(
					'imageInfo' => array(
						'imageType' => $usps_auth_label_type,
						'labelType' => $usps_auth_label_size,
						'shipInfo' => true,
						'receiptOption' => 'NONE',
						'suppressPostage' => $usps_hide_postage,
						'suppressMailDate' => $usps_hide_mail_date,
						'returnLabel' => false,
					),
					'toAddress' => array(
						'firstName' => $shipping_first_name,
						'lastName' => $shipping_last_name,
						'streetAddress' => $address1,
						'secondaryAddress' => $address2,
						'city' => $shipping_city,
						'state' => $shipping_state,
						'ZIPCode' => $shipping_postcode[0],
						'ZIPPlus4' => ( ! empty( $shipping_postcode[1] ) ) ? $shipping_postcode[1] : null,
						'phone' => $billing_phone,
						'email' => $billing_email,
						'firm' => $shipping_company,
					),
					'fromAddress' => array(
						'firstName' => $usps_senderName,
						'streetAddress' => $usps_senderAddressLine1,
						'secondaryAddress' => $usps_senderAddressLine2,
						'city' => $usps_senderCity,
						'state' => $usps_senderState,
						'ZIPCode' => $usps_origin,
						'phone' => $usps_senderPhone,
						'email' => is_email( $usps_senderEmail ) ? $usps_senderEmail : '',
						'firm' => $usps_senderCompanyName,
					),
					'packageDescription' => array(
						'mailClass' => $service_data['mail_class'],
						'rateIndicator' => $service_data['container_code'],
						'weightUOM' => 'lb',
						'weight' => (float) ceil( $package_data['Weight'] ),
						'dimensionsUOM' => 'in',
						'length' => (float) $package_data['Length'],
						'width' => (float) $package_data['Width'],
						'height' => (float) $package_data['Height'],
						'processingCategory' => $usps_processingCategory,
						'mailingDate' => $frontend_auth_object->get_auth_estimated_shipping_date(),
						'destinationEntryFacilityType' => 'NONE',
					),

				);
				if ( isset( $item_value ) && ! empty( $item_value ) ) {
					$request_body['packageDescription']['packageOptions']['packageValue'] = $item_value;
				}
				if ( null != $extra_service ) {
					$request_body['packageDescription']['extraServices'] = $extra_service;
				}
				$package_data['PackageInfo']['dimension']['width']  = (string) $package_data['Width'];
				$package_data['PackageInfo']['dimension']['length'] = (string) $package_data['Length'];
				$package_data['PackageInfo']['dimension']['height'] = (string) $package_data['Height'];
				$package_data['PackageInfo']['dimension']['weight'] = (string) $package_data['Weight'];
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'api_endpoint' => $api_endpoint,
						'request_data' => $request_body,
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
						'seller_id'    => $seller_id,
					);
				} else {                   
					$requests[] = array(
						'api_endpoint' => $api_endpoint,
						'request_data' => $request_body,
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
					);
				}
			}       
		}

		return $requests;
	}

	public function Elex_USPS_Payment_Token_generator( $usps_settings ) {
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );

		$stored_access_token = get_transient( 'usps_auth_token' );
		if ( ! ( isset( $usps_settings['client_id'] ) && isset( $usps_settings['client_secret'] ) ) ) {
			return;
		}
		if ( false === $stored_access_token ) {
			$this->Elex_USPS_Auth_Token_generator_backend();
		}
	
		$stored_access_token = get_transient( 'usps_auth_token' );
		$account_type = isset( $usps_settings['accountType'] ) ? $usps_settings['accountType'] : 'EPS';
		$account_number = isset( $usps_settings['accountNumber'] ) ? $usps_settings['accountNumber'] : '';
		$account_crid = isset( $usps_settings['accountcrid'] ) ? $usps_settings['accountcrid'] : '';
		$account_mid = isset( $usps_settings['accountmid'] ) ? $usps_settings['accountmid'] : '';
		$account_manifest = isset( $usps_settings['accountmanifest'] ) ? $usps_settings['accountmanifest'] : '';
		$payment_request_body = array(
			'roles' => array( 
				array(
					'roleName' => 'SHIPPER',
					'CRID' => $account_crid,
					'MID' => $account_mid,
					'manifestMID' => $account_manifest,
					'accountType' => $account_type,
					'accountNumber' => $account_number,
				),
				array(
					'roleName' => 'PAYER',
					'CRID' => $account_crid,
					'MID' => $account_mid,
					'manifestMID' => $account_manifest,
					'accountType' => $account_type,
					'accountNumber' => $account_number,
				),
				array(
					'roleName' => 'LABEL_OWNER',
					'CRID' => $account_crid,
					'MID' => $account_mid,
					'manifestMID' => $account_manifest,
					'accountType' => $account_type,
					'accountNumber' => $account_number,
				),
			
			),
		);
		$payment_request_encode = wp_json_encode( $payment_request_body );

		$usps_auth_api_mode = ! empty( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'TEST';
		if ( 'LIVE' == $usps_auth_api_mode ) {
			$payment_token_endpoint = 'https://apis.usps.com/payments/v3/payment-authorization';
		} else {
			$payment_token_endpoint = 'https://apis-tem.usps.com/payments/v3/payment-authorization';
		}
		$response = wp_remote_post( 
			$payment_token_endpoint,
			array(
				'method' => 'POST',
				'timeout' => 40,
				'blocking' => true,
				'body' => $payment_request_encode,
				'headers' => array(
					'Authorization' => 'Bearer ' . $stored_access_token,
					'Content-Type' => 'application/json',
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			echo '<div class="error"><p>Something Went Wrong Please Try Again</p></div>';
		}
		$response_body = json_decode( $response['body'] );
		if ( ( isset( $response_body->error ) ) ) {

			echo '<div class="error"><p>' . wp_kses_post( $response_body->error->message ) . '</p></div>';
			return;
		}
	
		$payment_token = $response_body->paymentAuthorizationToken;
		set_transient( 'usps_payment_token', $payment_token, 18000 );
	}

	public function Elex_USPS_Auth_Token_generator_backend() {
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		if ( ! ( isset( $usps_settings['client_id'] ) && isset( $usps_settings['client_secret'] ) ) ) {
			return;
		}

		$example_request = array(
			'client_id' => $usps_settings['client_id'],
			'client_secret' => $usps_settings['client_secret'],
			'response_type' => 'code',
			'grant_type' => 'client_credentials',
		);
		$example_request_encode = wp_json_encode( $example_request );
		$usps_auth_api_mode = ! empty( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'TEST';
		if ( 'LIVE' == $usps_auth_api_mode ) {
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
			echo '<div class="error"><p>USPS Auth Failed:The USPS Client_ID or Client_secret you entered is invalid.</p></div>';
		}

		if ( isset( $response_body->status ) && 'approved' === $response_body->status && isset( $response_body->access_token ) ) {
			$token = $response_body->access_token;
			set_transient( 'usps_auth_token', $token, 21600 );

		}
	}

	public function elex_evs_cancel_shipment() {
		$query_string  = isset( $_GET['wf_usps_evs_cancelshipment'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_cancelshipment'] ) ) ) ) : '';
		$post_id       = $query_string[0];
		$shipment_id   = $query_string[1];
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$order_data = wc_get_order( $post_id );
		
		$usps_user_id             = ! empty( $usps_settings['user_id'] ) ? $usps_settings['user_id'] : '570CYDTE1766';
		$usps_password            = ! empty( $usps_settings['password'] ) ? $usps_settings['password'] : '#cwCWRaJ2HH@';

		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		if ( ! is_array( $usps_label_details_array ) ) {
			return;
		} 
		// Compatibility with Multivendor Addon.  
		/** 
		 * Fire a filter hook for shipping user id
		 *
		 * @since 2002
		 * @param $label_details and user id
		 */   
		$usps_user_id = apply_filters( 'elex_usps_shipping_user_id', $usps_user_id, $usps_label_details_array[ $shipment_id ] );  

		$stg = '';

		if ( 'enable_no_certify' == $usps_settings['test_mode'] ) {
			$stg = 'stg-';
		}
		if ( isset( $usps_label_details_array[ $shipment_id ] ) && ( 'eVSGXGGetLabel' == $usps_label_details_array[ $shipment_id ]['ApiName'] || 'eVSGXGGetLabelCertify' == $usps_label_details_array[ $shipment_id ]['ApiName'] ) ) {
			$I = 'I';           
		} else {           
			$I = is_numeric( $shipment_id ) ? '' : 'I';
		}
		$usps_api_uri = 'https://' . $stg . 'secure.shippingapis.com/ShippingAPI.dll?API=eVS' . $I . 'Cancel';
		$request      = '<?xml version="1.0" encoding="UTF-8" ?>';
		$request     .= '<eVS' . $I . 'CancelRequest USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
		$request     .= '<BarcodeNumber>' . $shipment_id . '</BarcodeNumber>';
		$request     .= '</eVS' . $I . 'CancelRequest>';
		$request      = $usps_api_uri . '?API=eVS' . $I . 'Cancel&XML=' . $request;
		


		$response = wp_remote_post(
			$usps_api_uri,
			array(
				'timeout'   => 70,
				'sslverify' => 0,
				'body'      => $request,
			)
		);

		if ( is_wp_error( $response ) && ! $this->debug ) {
			$wfuspsmsg = 2;
			$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
			$order_data->save();
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}
		$shipment_id_cs = '';
		if ( is_array( $response ) && isset( $response['body'] ) ) {
			$xml_response = simplexml_load_string( $response['body'] );
			if ( 'Cancelled' == $xml_response->Status ) {
				$wfuspsmsg = 3;

				unset( $usps_label_details_array[ $shipment_id ] );
				$order_data = wc_get_order( $post_id );

				$order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );

				$order_data->save();
				//remove the label image and shipment from the option'usps_evs_label_image' as well.
				$stored_labels = get_option( 'usps_evs_label_image', array() );
				unset( $stored_labels[ $shipment_id ] );

				update_option( 'usps_evs_label_image', $stored_labels );
				//To remove the tracking id associated with the shipment from the metabox after canceling the shipment.
				$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' );
				foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
					$shipment_id_cs .= $shipment_id . ',';
				}
				$shipment_data = array();
				$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
				$shipment_data = $order_data->get_meta( 'wf_usps_shipment_source', true );
			
					$shipment_data['shipment_id_cs'] = $shipment_id_cs;
					$order_data->update_meta_data( WF_Tracking_Admin_Usps::SHIPMENT_SOURCE_KEY  , $shipment_data );
					$order_data->save();
	
						  
			} else {
				$wfuspsmsg = 2;
			}

			$order_data->update_meta_data( 'wfuspsmsg', $xml_response->Status . '(' . $shipment_id . '): ' . $xml_response->Reason );
			$order_data->save();
		} else {
			$wfuspsmsg = 2;
		}
		$this->debug( "<h3>Debug mode is ON. Please turn it off in the <a href='" . get_site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' target='_blank'>settings  page</a> to not see this.</h3>" );

		$this->debug( 'USPS REQUEST: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . print_r( $request, true ) . '</xmp></pre>' );
		$this->debug( 'USPS RESPONSE: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response, true ), ENT_IGNORE ) . '</pre>' );
		if ( $this->debug ) {
			exit;
		}
		return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		exit;
	}

	public function elex_auth_cancel_shipment() {
		$query_string  = isset( $_GET['wf_usps_evs_cancelshipment'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_cancelshipment'] ) ) ) ) : '';
		$post_id       = $query_string[0];
		$shipment_id   = $query_string[1];
		$order = $this->wf_load_order( $post_id );
		$order_shipping_country = '';
		
		$order_shipping_country = $order->shipping_country;
		
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}

		if ( 'US' === $order_shipping_country ) {
		
			$this->elex_auth_cancel_domestic_shipment();
		} else {
		
			if ( in_array( $order_shipping_country, $this->us_territories_code ) || in_array( $order_shipping_country, $this->us_associated_states ) ) {
				$this->elex_auth_cancel_domestic_shipment();
			} else {
				$this->elex_auth_cancel_international_shipment();
			}
		}
	}

	public function elex_auth_cancel_international_shipment() {
		$query_string  = isset( $_GET['wf_usps_evs_cancelshipment'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_cancelshipment'] ) ) ) ) : '';
		$post_id       = $query_string[0];
		$shipment_id   = $query_string[1];
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$order_data = wc_get_order( $post_id );
		
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		if ( ! is_array( $usps_label_details_array ) ) {
			return;
		}
		$usps_auth_api_mode = isset( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'LIVE';
		if ( 'LIVE' === $usps_auth_api_mode ) {
			$api_endpoint = 'https://apis.usps.com/international-labels/v3/international-label/';
		} else {
			$api_endpoint = 'https://apis-tem.usps.com/international-labels/v3/international-label/';
		}

		$cancel_shipment_url = $api_endpoint . $shipment_id;

		$stored_access_token = get_transient( 'usps_auth_token' );
	

		
		if ( false === $stored_access_token ) {
		
			$this->Elex_USPS_Auth_Token_generator_backend();
		}
		$stored_access_token = get_transient( 'usps_auth_token' );

		$stored_payment_token = get_transient( 'usps_payment_token' );
		if ( false === $stored_payment_token ) {
			$this->Elex_USPS_Payment_Token_generator( $usps_settings );
		}
		$stored_payment_token = get_transient( 'usps_payment_token' );

		$response = wp_remote_post( 
			$cancel_shipment_url,
			array(
				'method' => 'DELETE',
				'timeout' => 40,
				'blocking' => true,
				'headers' => array(
					'Authorization' => 'Bearer ' . $stored_access_token,
					'X-Payment-Authorization-Token' => $stored_payment_token,
				),
			)
		);


		if ( is_wp_error( $response ) && ! $this->debug ) {
			$wfuspsmsg = 2;
			$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
			$order_data->save();
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}
		$shipment_id_cs = '';
		if ( is_array( $response ) && isset( $response['response'] ) ) {
			if ( 'OK' == $response['response']['message'] ) {
				$wfuspsmsg = 3;
				$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): Cancelled Sucessfully' );
				$order_data->save();  
				unset( $usps_label_details_array[ $shipment_id ] );
				$order_data = wc_get_order( $post_id );

				$order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );

				$order_data->save();
				//remove the label image and shipment from the option'usps_evs_label_image' as well.
				$stored_labels = get_option( 'usps_evs_label_image', array() );
				unset( $stored_labels[ $shipment_id ] );

				update_option( 'usps_evs_label_image', $stored_labels );
				//To remove the tracking id associated with the shipment from the metabox after canceling the shipment.
				$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' );
				foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
					$shipment_id_cs .= $shipment_id . ',';
				}
				$shipment_data = [];
				$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
				$shipment_data = $order_data->get_meta( 'wf_usps_shipment_source', true );
				
					$shipment_data['shipment_id_cs'] = $shipment_id_cs;
					$order_data->update_meta_data( WF_Tracking_Auth_Admin_Usps::SHIPMENT_SOURCE_KEY  , $shipment_data );
					$order_data->save();
	
				
			} else {
				$wfuspsmsg = 2;
			}
			$response_body_er = json_decode( $response['body'] );
			if ( isset( $response_body_er ) && isset( $response_body_er->error->errors[0]->detail ) ) {
				$msg = $response_body_er->error->errors[0]->detail;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): ' . $msg );
					$order_data->save();
			}
			if ( isset( $response_body_er ) && isset( $response_body_er->error ) ) {
				$msg = $response_body_er->error->message;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): ' . $msg );
					$order_data->save();    
			}
		} else {
			$wfuspsmsg = 2;
		}
		$this->debug( "<h3>Debug mode is ON. Please turn it off in the <a href='" . get_site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' target='_blank'>settings  page</a> to not see this.</h3>" );

		$this->debug( 'USPS REQUEST: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . print_r( $cancel_shipment_url, true ) . '</xmp></pre>' );
		$this->debug( 'USPS RESPONSE: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response, true ), ENT_IGNORE ) . '</pre>' );
		if ( $this->debug ) {
			exit;
		}
		return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		exit;

	}

	public function elex_auth_cancel_domestic_shipment() {
		$query_string  = isset( $_GET['wf_usps_evs_cancelshipment'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_cancelshipment'] ) ) ) ) : '';
		$post_id       = $query_string[0];
		$shipment_id   = $query_string[1];
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$order_data = wc_get_order( $post_id );
		
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		if ( ! is_array( $usps_label_details_array ) ) {
			return;
		}
		$usps_auth_api_mode = isset( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'LIVE';
		if ( 'LIVE' === $usps_auth_api_mode ) {
			$api_endpoint = 'https://apis.usps.com/labels/v3/label/';
		} else {
			$api_endpoint = 'https://apis-tem.usps.com/labels/v3/label/';
		}

		$cancel_shipment_url = $api_endpoint . $shipment_id;

		$stored_access_token = get_transient( 'usps_auth_token' );
	

		
		if ( false === $stored_access_token ) {
		
			$this->Elex_USPS_Auth_Token_generator_backend();
		}
		$stored_access_token = get_transient( 'usps_auth_token' );

		$stored_payment_token = get_transient( 'usps_payment_token' );
		if ( false === $stored_payment_token ) {
			$this->Elex_USPS_Payment_Token_generator( $usps_settings );
		}
		$stored_payment_token = get_transient( 'usps_payment_token' );

		$response = wp_remote_post( 
			$cancel_shipment_url,
			array(
				'method' => 'DELETE',
				'timeout' => 40,
				'blocking' => true,
				'headers' => array(
					'Authorization' => 'Bearer ' . $stored_access_token,
					'X-Payment-Authorization-Token' => $stored_payment_token,
				),
			)
		);


		if ( is_wp_error( $response ) && ! $this->debug ) {
			$wfuspsmsg = 2;
			$order_data->update_meta_data( 'wfuspsmsg', 'REQUEST FAILED - ' . $response->get_error_message() );
			$order_data->save();
			return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}
		$shipment_id_cs = '';
		if ( is_array( $response ) && isset( $response['response'] ) ) {
			if ( 'OK' == $response['response']['message'] ) {
				$wfuspsmsg = 3;
				$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): Cancelled Sucessfully' );
				$order_data->save();  
				unset( $usps_label_details_array[ $shipment_id ] );
				$order_data = wc_get_order( $post_id );

				$order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );

				$order_data->save();
				//remove the label image and shipment from the option'usps_evs_label_image' as well.
				$stored_labels = get_option( 'usps_evs_label_image', array() );
				unset( $stored_labels[ $shipment_id ] );

				update_option( 'usps_evs_label_image', $stored_labels );
				//To remove the tracking id associated with the shipment from the metabox after canceling the shipment.
				$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' );
				foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
					$shipment_id_cs .= $shipment_id . ',';
				}
				$shipment_data = [];
				$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
				$shipment_data = $order_data->get_meta( 'wf_usps_shipment_source', true );
				
					$shipment_data['shipment_id_cs'] = $shipment_id_cs;
					$order_data->update_meta_data( WF_Tracking_Auth_Admin_Usps::SHIPMENT_SOURCE_KEY  , $shipment_data );
					$order_data->save();
	
				 
			} else {
				$wfuspsmsg = 2;
			}
			$response_body_er = json_decode( $response['body'] );
			if ( isset( $response_body_er ) && isset( $response_body_er->error->errors[0]->detail ) ) {
				$msg = $response_body_er->error->errors[0]->detail;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): ' . $msg );
					$order_data->save();
			}
			if ( isset( $response_body_er ) && isset( $response_body_er->error ) ) {
				$msg = $response_body_er->error->message;
				$wfuspsmsg = 2;
					$order_data->update_meta_data( 'wfuspsmsg', '(' . $shipment_id . '): ' . $msg );
					$order_data->save();    
			}
		} else {
			$wfuspsmsg = 2;
		}
		$this->debug( "<h3>Debug mode is ON. Please turn it off in the <a href='" . get_site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' target='_blank'>settings  page</a> to not see this.</h3>" );

		$this->debug( 'USPS REQUEST: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . print_r( $cancel_shipment_url, true ) . '</xmp></pre>' );
		$this->debug( 'USPS RESPONSE: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response, true ), ENT_IGNORE ) . '</pre>' );
		if ( $this->debug ) {
			exit;
		}
		return $this->wf_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		exit;


	}

	public function elex_evs_live_tracking() {
		global $post;
		if ( $post ) {
			$post_data = $post;
		}
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( sanitize_text_field( wp_unslash( $_GET['id'] ) ) );
		}
		$tracking_nonce = wp_create_nonce( 'usps_tracking_nonce' );
		$order_data = wc_get_order( $post_data->ID );

		$stored_packages          = $order_data->get_meta( '_wf_usps_evs_stored_packages', true );
		$key                      = 0;
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );



		//wp_register_script("usps_bootstrap", EH_CRM_MAIN_CSS_USPS . "bootstrap.js");
		// wp_enqueue_style("usps_bootstrap", EH_CRM_MAIN_CSS_USPS . "bootstrap.css");


		?>
		<form method="post">
			<div class="container" style="color: black !important;">
				<h1 class="">Tracking ID</h1>
				<p class="" style="width: 65% !important;">
				<input type="hidden" name="tracking_nonce" value="<?php echo esc_attr( $tracking_nonce ); ?>">
					<input type="text" name="elex_usps_track" class="form-control input-lg" tabindex="0" id="usps_live_tracking_number">
					Enter the shipment tracking id(s) to view the live tracking of the shipment. Use comma separator for multiple tracking ids.
				</p>
				<button type="submit" class="button button-primary tips usps_add_live_tracking" data-tip="<?php esc_html_e( 'Add Shipment Id', 'wf-usps-woocommerce-shipping' ); ?>">
					<?php esc_html_e( 'Add Shipment Id', 'wf-usps-woocommerce-shipping' ); ?>

				</button></br></br> Find live tracking information below:
				</br></br>
				<div class="container">
					<div class="row">
						<table class="table table-hover table-responsive" style="width: 50% !important;">
							<thead style="color: white; background-color:#1c2331;">
								<tr>
									<th>Tracking Number</th>
									<th>Live Tracking</th>
									<th>Remove</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ( $usps_label_details_array ) {
									foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
										$key++;
										if ( ! isset( $usps_label_details['ShipmentId'] ) ) {
											continue;
										}
										$download_url = admin_url( '/?wf_usps_evs_printlabel=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
										$cancel_url   = admin_url( '/?wf_usps_evs_cancelshipment=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
										?>
										<tr>
											<?php
											$url        = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_tracking.jpg';
											$url_map    = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/mapp.png';
											$url_delete = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/delete.png'; 
											?>

											<td><a target="_blank" href=<?php echo esc_url( 'https://tools.usps.com/go/TrackConfirmAction_input?qtc_tLabels1=' . $shipment_id ); ?>><span style="color: green;font-style: bold"><?php echo ( esc_attr( $shipment_id ) ); ?></span></a></td>
											<td><a href="<?php echo ( '#elex-stamps-pickup-popup' . esc_attr( $key ) ); ?>" class="usps_tracking_view delete btn btn-warning btn-sm">
													<img src="<?php echo esc_url( $url_map ); ?>" style="height: 15px;" /></a></td>
											<td><button type="submit" data-toggle="modal" data-target="<?php echo ( '#delete' . esc_attr_e( $shipment_id ) ); ?>" data-uid="1" class="delete btn btn-warning btn-sm delete_usps" name="delete" value="<?php echo ( esc_attr_e( $shipment_id ) ); ?>"><img src="<?php echo esc_url( $url_delete ); ?>" style="height: 15px;" /></button></td>
										</tr>
								<?php
									}
								}
								?>
							</tbody>
							<script type="text/javascript">
								jQuery(".delete_usps").click(function() {
									var result = confirm("Are you sure want to delete ?");
									if (result) {
										location.reload();
									} else {
										jQuery(".delete").val('');
										location.reload();
									}
								});
								jQuery(".usps_tracking_view").click(function() {
									jQuery(".elex-stamps-pickup-overlay").css('display', 'block');
								});
							</script>

						</table>
					</div>
				</div>
			</div>
		</form>


		<?php
		if ( $usps_label_details_array ) {
			$key = 0;
			foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
				$key++; 
				?>
				<div id="<?php echo ( 'elex-stamps-pickup-popup' . esc_attr( $key ) ); ?>" class="elex-stamps-pickup-overlay" style="z-index:999;">
					<div class="elex-stamps-pickup-popup">
						<?php $url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_log.png'; ?>
						<div style="width: 500px !important;">
							<img src="<?php echo esc_url( $url ); ?>" />
						</div>

						<div class="close">&times;</div>

						<div class="content" style="text-align: left">

							<?php
							$api_uri      = 'https://production.shippingapis.com/ShippingAPI.dll';
							$xml_request  = '<?xml version="1.0" encoding="UTF-8" ?>';
							$xml_request .= '<TrackFieldRequest USERID = "570CYDTE1766" PASSWORD="592PG80EY428">';
							$xml_request .= '<Revision>1</Revision>';
							$xml_request .= '<ClientIp>127.0.0.1</ClientIp>';
							$xml_request .= '<SourceId>Apple</SourceId>';
							$xml_request .= '<TrackID ID = ';
							$xml_request .= '"';
							$xml_request .= $shipment_id;
							$xml_request .= '"';
							$xml_request .= '></TrackID>';
							$xml_request .= '</TrackFieldRequest>';
							$request      = $api_uri . '&API=TrackV2&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request );
							$response     = wp_remote_post(
								$api_uri,
								array(
									'timeout'   => 70,
									'sslverify' => 0,
									'body'      => $request,
								)
							);
							$val          = 0;
							if ( is_array( $response ) && isset( $response['body'] ) && ! empty( $response['body'] ) ) {
								$res       = simplexml_load_string( $response['body'] );
								$response  = json_encode( $res );
								$responses = json_decode( $response, true );
								
								if ( isset( $responses['TrackInfo']['StatusSummary'] ) ) {
									?>
										<style type="text/css">
											.progress-bar {
												position: absolute;
												height: 10px;
												width: 25%;
												top: 20px;
												left: 10%;
												background: #bbb;
											}

											.usps_first {
												background: #0C84D9;
											}

											.second {
												left: 37%;
												background: #0C84D9;
											}
												
											.third {
												left: 60%;
												background: #0C84D9;
											}
										</style>
									<?php  
								} elseif ( ! isset( $responses['TrackInfo']['StatusSummary'] ) ) { 
									?>

									<?php  
								} elseif ( isset( $responses['TrackInfo']['StatusSummary'] ) && 'Package in transit' == $responses['TrackInfo']['StatusSummary']['Event'] ) { 
									?>
									<style type="text/css">
										.progress-bar {
											position: absolute;
											height: 10px;
											width: 25%;
											top: 20px;
											left: 10%;
											background: #bbb;
										}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;

										}

										.third {
											left: 60%;
										}
									</style>
									<?php  
								} elseif ( isset( $responses['TrackInfo']['StatusSummary'] ) && 'Out for delivery' == $responses['TrackInfo']['StatusSummary']['Event'] ) { 
									?>
									<style type="text/css">
										.progress-bar {
											position: absolute;
											height: 10px;
											width: 25%;
											top: 20px;
											left: 10%;
											background: #bbb;
										}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;
											background: #0C84D9;

										}

										.third {
											left: 60%;

										}
									</style>
									<?php  
								}
								if ( isset( $responses['TrackInfo'] ) ) {
									?>
									<style type="text/css">
										.progress-bar {}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;
											background: #0C84D9;

										}

										.third {
											left: 60%;

										}
									</style>
									<div style="color: green">
										</br><strong>
										<?php 
										esc_html_e( 'Tracking ID : ' );
														print_r( $responses['TrackInfo']['@attributes']['ID'] ); 
										?>
														</strong></br></br>
									</div>
									<?php if ( isset( $responses['TrackInfo']['Error']['Description'] ) ) { ?>
										<span style="color:red;"> <?php echo wp_kses_post( $responses['TrackInfo']['Error']['Description'] ); ?></span>

									<?php } else { ?>
										<div class="usps_wrapper">
											<div class="margin-area">
												<div class="dot one">1</div>
												<div class="dot two">2</div>
												<div class="dot three">3</div>
												<div class="dot four">4</div>
												<div class="progress-bar usps_first"></div>
												<div class="progress-bar second"></div>
												<div class="progress-bar third"></div>
												<div class="message message-1">
													Picked up
												</div>
												<div class="message message-2">Package in transit</div>
												<div class="message message-3">Out for delivery</div>
												<div class="message message-4">Delivered</div>
											</div>
										</div>
										</br></br>
										<span><?php esc_html_e( $responses['TrackInfo']['StatusSummary'], 'usps-woocommerce-shipping' ); ?></span>
										<table style=" width:100%; font-size:small !important; margin-bottom:5px;">
											<thead align="center">
												<tr bgcolor="white" class="elex-stamps-pickup-header-row" style="height: 40px;">
													<th>
														<strong><?php esc_html_e( 'Date&Time', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php esc_html_e( 'Status', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php esc_html_e( 'City', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php esc_html_e( 'State', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php esc_html_e( 'Country', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
												</tr>
											</thead>
											<?php 
											foreach ( $responses['TrackInfo'] as $key => $value ) {
												if ( 'TrackDetail' == $key ) {
													?>
													<tr bgcolor="white" class="elex-stamps-pickup-row" align="center">
														<th>
															<strong><?php echo esc_html_e( $responses['TrackInfo'][ $key ]['EventTime'] . $responses['TrackInfo'][ $key ]['EventDate'] ); ?></strong>
														</th>
														<th style="color:green;">
															<strong><?php echo esc_html_e( $responses['TrackInfo'][ $key ]['Event'] ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $responses['TrackInfo'][ $key ]['EventCity'] ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $responses['TrackInfo'][ $key ]['EventState'] ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $responses['TrackInfo'][ $key ]['EventCountry'] ); ?></strong>
														</th>
													</tr> 
													<?php 
												}
											} 
											?>
										</table>

									<?php 
									}
								} 
							}
							?>
						</div>
					</div>
				</div>
				<script type="text/javascript">
					jQuery(".close").click(function() {
						jQuery(this).closest(".elex-stamps-pickup-overlay").css('display', 'none');
					});
				</script>
			<?php
			}
		}
	}

	public function elex_auth_live_tracking() {
		global $post;
		if ( $post ) {
			$post_data = $post;
		}
		$tracking_nonce = wp_create_nonce( 'usps_tracking_nonce' );
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( sanitize_text_field( wp_unslash( $_GET['id'] ) ) );
		}
		$order_data = wc_get_order( $post_data->ID );
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );

		$key                      = 0;
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		?>
		<form method="post">
			<div class="container" style="color: black !important;">
				<h1>Tracking ID</h1>
				<p style="width: 65% !important;">
					<input type="hidden" name="tracking_nonce" value="<?php echo esc_attr( $tracking_nonce ); ?>">
					<input type="text" name="elex_usps_track" class="form-control input-lg" tabindex="0" id="usps_live_tracking_number">
					Enter the shipment tracking id(s) to view the live tracking of the shipment. Use comma separator for multiple tracking ids. 
				</p>
				<button type="submit" class="button button-primary tips usps_add_live_tracking" data-tip="<?php esc_html_e( 'Add Shipment Id', 'wf-usps-woocommerce-shipping' ); ?>">
					<?php esc_html_e( 'Add Shipment Id', 'wf-usps-woocommerce-shipping' ); ?>

				</button></br></br> Find live tracking information below:
				</br></br>
				<div class="container">
					<div class="row">
						<table class="table table-hover table-responsive" style="width: 50% !important;">
							<thead style="color: white; background-color: #1c2331;">
								<tr>
									<th>Tracking Number</th>
									<th>Live Tracking</th>
									<th>Remove</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ( $usps_label_details_array ) {
									foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
										$key++;
										if ( ! isset( $usps_label_details['ShipmentId'] ) ) {
											continue;
										}
										?>
											<tr>
											<?php
											$url        = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_tracking.jpg';
											$url_map    = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/mapp.png';
											$url_delete = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/delete.png'; 
											?>

												<td><a target="_blank" href=<?php echo esc_url( 'https://tools.usps.com/go/TrackConfirmAction_input?qtc_tLabels1=' . $shipment_id ); ?>><span style="color: green;font-style: bold"><?php echo ( esc_attr( $shipment_id ) ); ?></span></a></td>
												<td><a href="<?php echo ( '#elex-stamps-pickup-popup' . esc_attr( $key ) ); ?>" class="usps_tracking_view delete btn btn-warning btn-sm">
														<img src="<?php echo esc_url( $url_map ); ?>" style="height: 15px;" /></a></td>
												<td><button type="submit" data-toggle="modal" data-target="<?php echo ( '#delete' . esc_attr_e( $shipment_id ) ); ?>" data-uid="1" class="delete btn btn-warning btn-sm delete_usps" name="delete" value="<?php echo ( esc_attr_e( $shipment_id ) ); ?>"><img src="<?php echo esc_url( $url_delete ); ?>" style="height: 15px;" /></button></td>
											</tr>
											<?php
									}
								}
								?>
							</tbody>
							<script type="text/javascript">
								jQuery(".delete_usps").click(function() {
									var result = confirm("Are you sure want to delete ?");
									if (result) {
										location.reload();
									} else {
										jQuery(".delete").val('');
										location.reload();
									}
								});
								jQuery(".usps_tracking_view").click(function() {
									jQuery(".elex-stamps-pickup-overlay").css('display', 'block');
								});
								
							</script>

						</table>

					</div>

				</div>

			</div>

		</form>
		<?php
		if ( $usps_label_details_array ) {
			$key = 0;
			foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
				$key++;
				?>
				<div id="<?php echo ( 'elex-stamps-pickup-popup' . esc_attr( $key ) ); ?>" class="elex-stamps-pickup-overlay" style="z-index:999;" >
					<div class="elex-stamps-pickup-popup">
						<?php $url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_log.png'; ?>
						<div style="width: 500px !important;">
							<img src="<?php echo esc_url( $url ); ?>" />
						</div>

						<div class="close">&times;</div>
						<div class="content" style="text-align: left;">
							<?php
								$stored_access_token = get_transient( 'usps_auth_token' );

							if ( false === $stored_access_token ) {
								$this->Elex_USPS_Auth_Token_generator_backend();
							}
								$stored_access_token = get_transient( 'usps_auth_token' );
								$usps_auth_api_mode = ! empty( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'TEST';

							if ( 'LIVE' == $usps_auth_api_mode ) {
								$auth_tracking_endpoint = 'https://apis.usps.com/tracking/v3/tracking/' . $shipment_id . '?expand=DETAIL';
							} else {
								$auth_tracking_endpoint = 'https://apis-tem.usps.com/tracking/v3/tracking/' . $shipment_id . '?expand=DETAIL';
							}
								$response = wp_remote_post( 
									$auth_tracking_endpoint,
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
							if ( isset( $response['body'] ) && ! empty( $response['body'] ) ) {
								$response_body = json_decode( $response['body'] );
									
								if ( isset( $response_body->statusSummary ) ) {
									?>
										<style type="text/css">
											.progress-bar {
												position: absolute;
												height: 10px;
												width: 25%;
												top: 20px;
												left: 10%;
												background: #bbb;
											}

											.usps_first {
												background: #0C84D9;
											}

											.second {
												left: 37%;
												background: #0C84D9;
											}
												
											.third {
												left: 60%;
												background: #0C84D9;
											}
										</style>
									<?php
								} elseif ( isset( $response_body->status ) && 'Out for delivery' == $response_body->status ) {
									?>
										<style type="text/css">
										.progress-bar {
											position: absolute;
											height: 10px;
											width: 25%;
											top: 20px;
											left: 10%;
											background: #bbb;
										}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;
											background: #0C84D9;

										}

										.third {
											left: 60%;

										}
									</style>
									<?php
								} elseif ( isset( $response_body->status ) && 'Package in transit' == $response_body->status ) {
									?>
										<style type="text/css">
										.progress-bar {
											position: absolute;
											height: 10px;
											width: 25%;
											top: 20px;
											left: 10%;
											background: #bbb;
										}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;

										}

										.third {
											left: 60%;
										}
									</style>
									<?php
								}


								if ( isset( $response_body->error->message ) ) {
									?>
										<span style="color:red;"> <?php echo wp_kses_post( $response_body->error->message ); ?></span>
										<?php
								}
								if ( isset( $response_body->trackingEvents ) ) {
									?>
										<style type="text/css">
										.progress-bar {}

										.usps_first {
											background: #0C84D9;
										}

										.second {
											left: 37%;
											background: #0C84D9;

										}

										.third {
											left: 60%;

										}
									</style>
									<div style="color: green">
										</br><strong>
									<?php 
									echo esc_html_e( 'Tracking ID : ' );
													print_r( $response_body->trackingNumber ); 
									?>
														</strong></br></br>
									</div>
										
											<div class="usps_wrapper">
											<div class="margin-area">
												<div class="dot one">1</div>
												<div class="dot two">2</div>
												<div class="dot three">3</div>
												<div class="dot four">4</div>
												<div class="progress-bar usps_first"></div>
												<div class="progress-bar second"></div>
												<div class="progress-bar third"></div>
												<div class="message message-1">
													Picked up
												</div>
												<div class="message message-2">Package in transit</div>
												<div class="message message-3">Out for delivery</div>
												<div class="message message-4">Delivered</div>
											</div>
										</div>
										</br></br>
										<span><?php echo esc_html_e( $response_body->statusSummary, 'usps-woocommerce-shipping' ); ?></span>
										<table>
										<thead align="center">
												<tr bgcolor="white" class="elex-stamps-pickup-header-row" style="height: 40px;">
													<th>
														<strong><?php echo  esc_html_e( 'Date&Time', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php echo esc_html_e( 'Status', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php echo esc_html_e( 'City', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php echo esc_html_e( 'State', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
													<th>
														<strong><?php echo esc_html_e( 'Country', 'usps-woocommerce-shipping' ); ?></strong>
													</th>
												</tr>
											</thead>
										<?php
										foreach ( $response_body->trackingEvents as $key => $value ) {
											?>
													<tr bgcolor="white" class="elex-stamps-pickup-row" align="center">
														<th>
														<strong>
														<?php 
															$date_formated = new DateTime( $response_body->trackingEvents[ $key ]->eventTimestamp );
															echo esc_html_e( $date_formated->format( 'Y-m-d H:i:s' ) ); 
														?>
															</strong>
														</th>
														<th style="color:green;">
															<strong><?php echo esc_html_e( $response_body->status ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $response_body->trackingEvents[ $key ]->eventCity ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $response_body->trackingEvents[ $key ]->eventState ); ?></strong>
														</th>
														<th>
															<strong><?php echo esc_html_e( $response_body->trackingEvents[ $key ]->eventCountry ); ?></strong>
														</th>
													</tr> 
												<?php
										}
										?>
										</table>
											<?php
										
								}
							}
			}
						
			?>

						</div>

					</div>
				</div>
				<script type="text/javascript">
					jQuery(".close").click(function() {
						jQuery(this).closest(".elex-stamps-pickup-overlay").css('display', 'none');
					});
				</script>
				<?php
		}
	}
}
new ELEX_Shipping_Backend_API_Request();
