<?php
class wf_shipping_canada_post_admin
{

	const ROUND_PROD_WEIGHT_DECIMAL_POINT = '3';

	public function __construct(){

		$this->services = array(
			'DOM.RP'		 => __( 'Regular Parcel', 'wf-shipping-canada-post' ),
			'DOM.EP'		 => __( 'Expedited Parcel', 'wf-shipping-canada-post' ),
			'DOM.XP'		 => __( 'Xpresspost', 'wf-shipping-canada-post' ),
			'DOM.PC'		 => __( 'Priority', 'wf-shipping-canada-post' ),
			'DOM.XP.CERT'	=> __( 'Xpresspost Certified', 'wf-shipping-canada-post' ),
			'USA.EP'		 => __( 'Expedited Parcel USA', 'wf-shipping-canada-post' ),
			'USA.TP'		 => __( 'Tracked Packet USA', 'wf-shipping-canada-post' ),
			'USA.TP.LVM'	 => __( 'Tracked Packet USA (LVM)', 'wf-shipping-canada-post' ),
			'USA.PW.ENV'	 => __( 'Priority Worldwide Envelope USA', 'wf-shipping-canada-post' ),
			'USA.PW.PAK'	 => __( 'Priority Worldwide pak USA', 'wf-shipping-canada-post' ),
			'USA.PW.PARCEL'  => __( 'Priority Worldwide Parcel USA', 'wf-shipping-canada-post' ),
			'USA.SP.AIR'	 => __( 'Small Packet USA Air', 'wf-shipping-canada-post' ),
			'USA.SP.AIR.LVM' => __( 'Small Packet USA Air (LVM)', 'wf-shipping-canada-post' ),
			'USA.SP.AIR.LVM' => __( 'Tracked Packet USA (LVM)', 'wf-shipping-canada-post' ),
			'USA.SP.SURF'	=> __( 'Small Packet USA Surface', 'wf-shipping-canada-post' ),
			'USA.XP'		 => __( 'Xpresspost USA', 'wf-shipping-canada-post' ),
			'INT.XP'		 => __( 'Xpresspost International', 'wf-shipping-canada-post' ),
			'INT.TP'		 => __( 'International Tracked Packet', 'wf-shipping-canada-post' ),
			'INT.IP.AIR'	 => __( 'International Parcel Air', 'wf-shipping-canada-post' ),
			'INT.IP.SURF'	=> __( 'International Parcel Surface', 'wf-shipping-canada-post' ),
			'INT.PW.ENV'	 => __( 'Priority Worldwide Envelope International', 'wf-shipping-canada-post' ),
			'INT.PW.PAK'	 => __( 'Priority Worldwide pak International', 'wf-shipping-canada-post' ),
			'INT.PW.PARCEL'  => __( 'Priority Worldwide parcel International', 'wf-shipping-canada-post' ),
			'INT.SP.AIR'	 => __( 'Small Packet International Air', 'wf-shipping-canada-post' ),
			'INT.SP.SURF'	=> __( 'Small Packet International Surface', 'wf-shipping-canada-post' )
		);

		$this->settings = get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', array() );

		$this->username 	= isset($this->settings['merchant_username']) ? $this->settings['merchant_username'] : '';
		$this->password 	= isset($this->settings['merchant_password']) ? $this->settings['merchant_password'] : '';
		$this->customerId 	= isset($this->settings['customer_number']) ? $this->settings['customer_number'] : '';
		$this->contractId 	= isset($this->settings['contract_number']) ? $this->settings['contract_number'] : '';
		$this->payment_method = ! empty($this->settings['payment_method']) ? $this->settings['payment_method'] : 'Account';
		$this->mailedBy 	= $this->customerId;
		$this->mobo 		= $this->customerId;
		$this->groupId 		= '4326432';

		$this->serviceType 	= ! empty($this->settings['contract_number']) ?  'contract' : 'non_contract';
		// $this->namespace 	= ( $this->serviceType == 'contract' ) ? 'http://www.canadapost.ca/ws/shipment-v7' : 'http://www.canadapost.ca/ws/ncshipment-v4';
		// Non-Contract Shipment is also using Contract Namespace
		$this->namespace 	= 'http://www.canadapost.ca/ws/shipment-v7';
		
		$this->production 	= isset($this->settings['production']) && $this->settings['production'] == 'yes' ? true : false;
		$this->serviceUrl 	= ($this->production) ? "https://soa-gw.canadapost.ca/rs/" : "https://ct.soa-gw.canadapost.ca/rs/";
		
		$this->DefaultShippingMethodForUSA = isset($this->settings['forced_shipping_usa']) ? $this->settings['forced_shipping_usa'] : '';
		$this->DefaultShippingMethodForCANADA = isset($this->settings['forced_shipping_canada']) ? $this->settings['forced_shipping_canada'] : '';	
		$this->DefaultShippingMethodForInternational = isset($this->settings['forced_international']) ? $this->settings['forced_international'] : 'INT.XP';	

		$this->package_encryption		= ( isset($this->settings['package_encryption']) && !empty($this->settings['package_encryption']) && $this->settings['package_encryption'] == 'yes') ? true : false;
		$this->bulkCommercialInvoice	= ( isset($this->settings['bulk_commercial_invoice']) && !empty($this->settings['bulk_commercial_invoice']) && $this->settings['bulk_commercial_invoice'] == 'yes') ? true : false;

		$this->on_shipment	= ( isset($this->settings['on_shipment']) && !empty($this->settings['on_shipment']) && $this->settings['on_shipment'] == 'yes') ? 'true' : 'false';
		$this->on_exception	= ( isset($this->settings['on_exception']) && !empty($this->settings['on_exception']) && $this->settings['on_exception'] == 'yes') ? 'true' : 'false';
		$this->on_delivery	= ( isset($this->settings['on_delivery']) && !empty($this->settings['on_delivery']) && $this->settings['on_delivery'] == 'yes') ? 'true' : 'false';
		
		$this->senderName			= isset($this->settings['sender_name']) ? $this->settings['sender_name'] : '';
		$this->senderCompanyName 	= ! empty($this->settings['sender_company_name']) ? htmlspecialchars($this->settings['sender_company_name']) : '-';
		$this->senderContactPhone 	= isset($this->settings['sender_contact_phone']) ? $this->settings['sender_contact_phone'] : '';
		$this->senderAddressLine1 	= isset($this->settings['sender_address_line1']) ? htmlspecialchars($this->settings['sender_address_line1']) : '';
		$this->senderCity 			= isset($this->settings['sender_city']) ? htmlspecialchars($this->settings['sender_city']) : '';
		$this->senderState 			= isset($this->settings['sender_state']) ? htmlspecialchars($this->settings['sender_state']) : '';
		$this->senderPostalCode		= isset($this->settings['origin']) ? $this->settings['origin'] : '';
		$this->output_format 		= isset($this->settings['output_format']) ? $this->settings['output_format'] : '8.5x11';
		$this->weight_dimensions_manual = isset($this->settings['weight_dimensions_manual']) ? $this->settings['weight_dimensions_manual'] : 'no';
		$this->add_trackingpin_shipmentid = isset($this->settings['add_trackingpin_shipmentid']) ? $this->settings['add_trackingpin_shipmentid'] : 'no';
		$this->custom_services 		= isset($this->settings['services']) ? $this->settings['services'] : '';
		$this->conversion_rate 		= isset($this->settings['conversion_rate']) ? $this->settings['conversion_rate'] : 1;
		$this->wf_debug 			= isset($this->settings['debug']) && $this->settings['debug'] == 'yes' ? true : false;
		$this->pickup 				= isset($this->settings['pickup']) && $this->settings['pickup'] == 'no' ? false : true;
		$this->pickup_point_id 		= isset($this->settings['pickup_point_id']) ? $this->settings['pickup_point_id'] : '';
		$this->show_est_delivery	= (isset($this->settings['show_delivery_time']) && $this->settings['show_delivery_time'] == 'yes') ? true : false;
		$this->options				= isset($this->settings['options']) ? $this->settings['options'] : array();
		$this->max_limit 			= isset($this->settings['d2po_max_limit']) && !empty($this->settings['d2po_max_limit']) ? (int) $this->settings['d2po_max_limit'] : 50;
		$this->enable_manual_packages = isset($this->settings['enable_manual_packages']) && ($this->settings['enable_manual_packages'] == 'yes') ? true : false;
		$this->manual_packages 		= isset($this->settings['manual_packages']) && !empty($this->settings['manual_packages']) ? $this->settings['manual_packages'] : array();
		
		$this->non_trackable_services = array('USA.SP.AIR.LVM', 'USA.SP.AIR', 'USA.SP.AIR.LVM', 'USA.SP.SURF', 'INT.IP.AIR', 'INT.IP.SURF', 'INT.SP.AIR', 'INT.SP.SURF');
		
		$this->storeWtUnit 	=  get_option( 'woocommerce_weight_unit' );
		$this->storeDimUnit =  get_option( 'woocommerce_dimension_unit' );

		//legacy support
		$automated_registration_status=get_option('ph_canada_post_automatic_account_registration', false);
		if(!$automated_registration_status && empty($this->settings['legacy_merchant_username']))
		{
			$this->settings['legacy_merchant_username']=isset($this->settings['merchant_username'])?$this->settings['merchant_username']:'';
			$this->settings['legacy_merchant_password']=isset($this->settings['merchant_password'])?$this->settings['merchant_password']:'';
			update_option('woocommerce_wf_shipping_canada_post_settings',$this->settings);
		}

		if (is_admin()) {

			$this->init_bulk_printing();

			add_action('add_meta_boxes', array($this, 'wf_add_canada_post_metabox'));

			//add a custome field in product page
			add_action( 'woocommerce_product_options_shipping', array($this,'wf_custome_product_page')  );
			add_action( 'woocommerce_process_product_meta', array( $this, 'wf_save_custome_product_fields' ) );
			//Generate Packages
			if ( isset( $_GET['ph_canada_post_generate_packages'] ) ) {
				add_action('init', array($this, 'ph_canada_post_generate_packages'));
			}
			// Create Return Shipment
			if ( isset( $_GET['ph_canadapost_create_return_shipment'] ) ) {
				add_action('init', array($this, 'ph_canadapost_create_return_shipment'));
			}
			// Print Return Label 
			if ( isset( $_GET['ph_canadapost_print_return_shipment'] ) ) {
				add_action('init', array($this, 'ph_canadapost_print_return_shipment'));
			}
			// Get Rates on Order page
			if( ! empty($_GET['ph_canada_post_generate_packages_rates']) ) {
				add_action('init', array($this, 'ph_canada_post_generate_packages_rates'));
			}

			// D2PO
			if ( !empty($this->options) && is_array($this->options) && in_array('D2PO', $this->options) ) {
				add_action( 'woocommerce_admin_order_data_after_shipping_address', array($this, 'ph_editable_d2po_locations'), 15 );
				add_action( 'woocommerce_process_shop_order_meta', array($this, 'ph_save_d2po_location'), 15 );
			}
		}
		if (isset($_GET['wf_canadapost_createshipment'])) {
			add_action('init', array($this, 'wf_canadapost_createshipment'));
		}
		if (isset($_GET['wf_canadapost_viewlabel'])) {
			add_action('init', array($this, 'wf_canadapost_viewlabel'));
		}
		if (isset($_GET['wf_canadapost_transmitshipment'])) {
			add_action('init', array($this, 'wf_canadapost_transmitshipment'));
		}
		
		if (isset($_GET['wf_canadapost_viewmanifest'])) {
			add_action('init', array($this, 'wf_canadapost_viewmanifest'));
		}

		if (isset($_GET['wf_canadapost_getmanifest'])) {
			add_action('init', array($this, 'wf_canadapost_getmanifest'));
		}
		
		if (isset($_GET['wf_canadapost_void_shipment'])) {
			add_action('init', array($this, 'wf_canadapost_void_shipment'));
		}
		
		if (isset($_GET['wf_canadapost_refund_shipment'])) {
			add_action('init', array($this, 'wf_canadapost_refund_shipment'));
		}
		
		if (isset($_GET['wf_clear_history'])) {
			add_action('init', array($this, 'wf_clear_history'));
		}

		add_action('admin_notices',array(new ph_canadapost_admin_notice, 'throw_notices'), 15); // New Notice System
	}

	public function ph_editable_d2po_locations( $order ) {

		$selectedD2PO 			= get_post_meta( $order->get_id(), '_ph_canada_post_deliver_to_po', true );
		$selectedOfficeId 		= ( !empty($selectedD2PO) && isset($selectedD2PO['office-id']) ) ? $selectedD2PO['office-id'] : '';
		$address1 				= $order->get_shipping_address_1();
		$address2 				= $order->get_shipping_address_2();
		$street 				= $address1.' '.$address2;
		$city 					= $order->get_shipping_city();
		$postcode 				= $order->get_shipping_postcode();
		$province 				= $order->get_shipping_state();
		$country 				= $order->get_shipping_country();
		$max_limit 				= $this->max_limit;
		$d2po					= true;

		if ( $country != 'CA' ) {

			return;
		}

		if ( $this->production ) {
			$username	= PH_CANADAPOST_PROD_PLATFORM_USER_ID;
			$password	= PH_CANADAPOST_PROD_PLATFORM_PASSWORD;
		} else {
			$username	= PH_CANADAPOST_DEV_PLATFORM_USER_ID;
			$password	= PH_CANADAPOST_DEV_PLATFORM_PASSWORD;
		}

		$link 	= $this->production ? "soa-gw.canadapost.ca" : "ct.soa-gw.canadapost.ca";
		$url 	= "https://$link/rs/postoffice?d2po=$d2po&postalCode=$postcode&province=$province&city=$city&streetName=$street&maximum=$max_limit";

		$transient 		= 'ph_canada_post_d2po'.md5($url);
		$cached_data 	= get_transient($transient);
		$data 			= array();
		$error_message 	= null;

		if ( empty($cached_data) ) {
			
			$response = wp_remote_get( $url, array(
				'headers'	=> array(
					'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ),
				),
				'timeout'	=>	20
			));

			// Check for WP Error
			if ( is_wp_error($response) ) {

				if ( $this->settings['debug'] == 'yes' ) {
				
					$this->admin_diagnostic_report( 'CandaPost Deliver to Post Office'. $response->get_error_message() );
					return;
				}
			}

			if ( $response['response']['code'] == 200 ) {

				libxml_use_internal_errors(true);

				$xml = simplexml_load_string($response['body']);

				if (!$xml) {

					$error_message = "Failed loading XML : ".print_r( $response['body'], true ).PHP_EOL;

					foreach (libxml_get_errors() as $error) {

						$error_message = $error_message . $error->message . PHP_EOL;
					}

					$this->admin_diagnostic_report( $error_message );
					return;

				} else {
						
					$postofficelist = $xml->children('http://www.canadapost.ca/ws/postoffice');

					if ( $postofficelist->{'post-office'} ) {

						foreach ( $postofficelist as $postOffice ) {
							$data[] = array(
								'address'				=>	(array) $postOffice->address,
								'distance'				=>	(float) $postOffice->{'distance'},
								'location'				=>	(string) $postOffice->{'location'},
								'name'					=>	(string) $postOffice->{'name'},
								'office-id'				=>	(string) $postOffice->{'office-id'},
								'bilingual-designation'	=>	(string) $postOffice->{'bilingual-designation'},
								'link'					=>	(array) $postOffice->link,
							);
						}

						set_transient( $transient, $data, 7*24*60*60 );
						
					} else {

						$messages = $xml->children('http://www.canadapost.ca/ws/messages');

						foreach ( $messages as $message ) {

							$error_message = $error_message . "Error Code : ". $message->code . "Error Message : ". $message->description . PHP_EOL;
						}

						$this->admin_diagnostic_report( $error_message );
						return;
					}
				}

			} else {
				
				$error_message 	= "Error Code: ".$response['response']['code'].". Error Message: ".$response['response']['message'];
				
				$this->admin_diagnostic_report( $error_message );
				return;
			}

		} else {
			$data = $cached_data;
		}

		if ( ! empty($data) && is_array($data) ) {

			update_post_meta( $order->get_id(), 'ph_available_d2po_locations', $data );

			$deliver_to_po_data 	= '<div class="edit_address"><p class="form-field form-field-wide"><label>Canada Post Deliver to Post Office</label><select id="ph_canada_post_deliver_to_po" name="ph_canada_post_deliver_to_po" class="select first">';
			$deliver_to_po_data 	.= "<option value=''>". __('Select Deliver To Post Office Location', 'wf-shipping-canada-post') ."</option>";

			foreach ( $data as $deliver_to_po ) {

				$selected	= null;
				$details	= $deliver_to_po['name'].', '.$deliver_to_po['address']['city'].', '.$deliver_to_po['address']['postal-code'].' ('.$deliver_to_po['distance'].' km)';

				if ( $selectedOfficeId == $deliver_to_po['office-id'] )	$selected = "selected='selected'";

				$deliver_to_po_data .= "<option value='".$deliver_to_po['office-id']."' $selected>".$details."</option>";
			}

			$deliver_to_po_data .= "</select></p></div>";
			
			$array['#ph_canada_post_deliver_to_po'] = $deliver_to_po_data;

			echo $array['#ph_canada_post_deliver_to_po'];
		}

	}

	function ph_save_d2po_location( $post_id ) {

		$d2po_locations 		= get_post_meta( $post_id, 'ph_available_d2po_locations', true );
		$selected_location 		= isset($_POST['ph_canada_post_deliver_to_po']) ? $_POST['ph_canada_post_deliver_to_po'] : '';

		if ( !empty($d2po_locations) && !empty($selected_location) ) {

			foreach ($d2po_locations as $key => $location) {
				
				if ( isset($location['office-id'])  && !empty($location['office-id']) && $selected_location == $location['office-id'] ) {

					update_post_meta( $post_id, '_ph_canada_post_deliver_to_po', $d2po_locations[$key] );
				}
			}
		} else {

			update_post_meta( $post_id, '_ph_canada_post_deliver_to_po', '' );
		}
		
	}
	
	/**
	 * Check Order contains Deleted Products or not
	 * @param $order object WC_Order
	 * @return $status bool Order Item Validation
	**/
	public function pre_check_order_items( $order ) {

		$status 	= false;
		if( $order instanceof WC_Order ) {

			$orderItems 		= $order->get_items();
			$deleted_products 	= array();

			foreach( $orderItems as $orderItem ) {

				$item_id 		= $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
				$product_data 	= wc_get_product( $item_id );

				if( empty($product_data) ){
					$deleted_products[] = $orderItem->get_name();
					continue;
				}
				
			}

			if( !empty($deleted_products) ) {

				$products = implode( ', ', $deleted_products );
				ph_canadapost_admin_notice::add_notice(__('CanadaPost: One or more Ordered Products have been deleted from the Store for the Order #'.$order->get_id().'. Please check these Products - '.$products, 'wf-shipping-canada-post'), 'error');
				$this->admin_diagnostic_report( 'One or more Ordered Products have been deleted from the Store for the Order #'.$order->get_id().'. Please check these Products - '.$products );
			} else {
				$status = true;
			}
		}
		
		return $status;
	}
	
	/**
	 * Generate Packages.
	 */
	public function ph_canada_post_generate_packages() {

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) ) {

			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		}

		$woocanadapostwrapper = new wf_shipping_canada_post_admin_helper();

		$post_id		= base64_decode($_GET['ph_canada_post_generate_packages']);
		$order 			= wc_get_order($post_id);

		$result			= $this->pre_check_order_items( $order );

		if( !$result ) {

			update_post_meta( $post_id, '_ph_canada_post_stored_packages', array() );

			if( ! headers_sent() ) {
				wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit#wfCanadaPost_metabox') );
			}
			exit;
		}

		// Case of Multiple Shipping Address
		$multiship 			= get_post_meta( $post_id, '_multiple_shipping', true);
		$parcelContents 	= array();

		if( $multiship == 'yes' ) {

			$multi_ship_packages  = get_post_meta( $post_id, '_wcms_packages', true );

			foreach ($multi_ship_packages as $package_key => $package) {
				
				$serviceCode 	= $this->wf_get_shipping_service( $order, false, $package_key );

				$package = $woocanadapostwrapper->wf_get_package_request_wrapper( $order, $serviceCode, $package_key );

				$parcelContents 	= array_merge($parcelContents, $package);
			}

		} else {

			$serviceCode 	= $this->wf_get_shipping_service($order,false);

			$parcelContents = $woocanadapostwrapper->wf_get_package_request_wrapper($order,$serviceCode);
		}

		if( ! isset($this->package_to_store) ) {
			$this->package_to_store = array();
		}

		if( ! empty($parcelContents) ) {
			foreach( $parcelContents as $parcel ) {
				// In case of weight based coming as string not array
				if( gettype($parcel) == 'string' ) {
					$parcel = array($parcel);
				}
				foreach( $parcel as $content ) {
					if( gettype($content) == 'string' && strstr( $content, '<parcel-characteristics>') !== false ) {
						$parcel_details = strstr( $content, '</parcel-characteristics>', true).'</parcel-characteristics>';
						$parcel_details = simplexml_load_string($parcel_details);
						$weight = (string) $parcel_details->weight;
						$length = isset($parcel_details->dimensions->length) ? (string) $parcel_details->dimensions->length : null;
						$width 	= isset($parcel_details->dimensions->width) ? (string) $parcel_details->dimensions->width : null ;
						$height = isset($parcel_details->dimensions->height) ? (string) $parcel_details->dimensions->height : null;
						$box_name = isset( $parcel[1] ) ? (string) $parcel[1] : null;
						//PDS-123
						$coverage = 0;
						if( strstr( $content, '<options>') !== false ) {
							$option_details = strstr( $content, '<options>' ).'<options>';
							$option_details = strstr( $option_details, '</options>', true ).'</options>';
							$option_details = simplexml_load_string($option_details);
							foreach ($option_details as $key => $option_detail) {
								if((string)$option_detail->{'option-code'}== 'COV'){
								//PDS-243
								$coverage_convert = isset($option_detail->{'option-amount'}) ? (string)$option_detail->{'option-amount'} : null;
								$coverage  = $coverage_convert? wf_convert_rate($coverage_convert, $this->conversion_rate, true) : 0;
							 }
							}
						   }
						$this->package_to_store[] = array(
							'Weight'	=>	array(
								'Value'		=>	$weight,
							),
							'Dimensions'	=>	array(
								'Length'	=>	$length,
								'Width'		=>	$width,
								'Height'	=>	$height,
							),
							'Coverage'   	=>	$coverage,
							'box-name'		=> $box_name,
							'Package_request'	=>	$parcel,
						);
					}
				}
			}
		} else {

			$parcel_items 	= array();
			$order_items 	= $order->get_items();
			$coverage       =0;

			if( !empty($order_items) ) {

				foreach ($order_items as $key => $item) {

					$order_item_id = $item->get_variation_id();

					if( empty($order_item_id) ) {

						$order_item_id = $item->get_product_id();
					}

					$order_item 		= $this->wf_load_product($order_item_id);
					$order_item_qty 	= $item->get_quantity();
					//PDS-123
					$product_price      = $order_item->get_price();
					$coverage           += $product_price * $order_item_qty;

					if( ! $order_item->needs_shipping() ) {

						continue;
					}

					$data 	= array(
						"0" => $order_item,
						"1" => $order_item_qty
					);

					$parcel_items[] = $data;

				}
			}
			
			$parcel 	= array(
				"0" 	=> null,
				"1" 	=> null,
				"2" 	=> $parcel_items,
			);

			$this->package_to_store[] = array(
				'Weight'	=>	array(
					'Value'		=>	0,
				),
				'Dimensions'	=>	array(
					'Length'	=>	null,
					'Width'		=>	null,
					'Height'	=>	null,
				),
				'Coverage'   	=>	$coverage ,
				'box-name'			=> null,
				'Package_request'	=> $parcel,
			);

			$this->admin_diagnostic_report( 'No Packages Generated from Parcel Packing Method. Manually added Packages' );
		}

		update_post_meta( $post_id, '_ph_canada_post_stored_packages', $this->package_to_store );
		if( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit#wfCanadaPost_metabox') );
		}
		exit;
	}

	/**
	 * Create Return Shipment.
	 */
	public function ph_canadapost_create_return_shipment(){

		$returnTrackingPin = '';
		
		list( $shipmentId, $orderId ) = explode( '||', base64_decode($_GET['ph_canadapost_create_return_shipment']) );

		$request = $this->get_return_shipment_request( $shipmentId, $orderId );

		if( ! empty($request) ) {

			$wsdl = plugin_dir_path(dirname( __FILE__ )).'includes/wsdl/authreturn.wsdl';
			$hostName = ($this->production) ? 'soa-gw.canadapost.ca' : 'ct.soa-gw.canadapost.ca';
			// SOAP URI
			$location = 'https://' . $hostName . '/rs/soap/authreturn/v2';
			// Set WS Security UsernameToken
			$client = new SoapClient($wsdl,array(
				'location' => $location,
				'trace'		=>	true,
			));
			$WSSENS = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
			$usernameToken = new stdClass(); 
			$usernameToken->Username = new SoapVar( $this->username, XSD_STRING, null, null, null, $WSSENS);
			$usernameToken->Password = new SoapVar( $this->password, XSD_STRING, null, null, null, $WSSENS);
			$content = new stdClass(); 
			$content->UsernameToken = new SoapVar($usernameToken, SOAP_ENC_OBJECT, null, null, null, $WSSENS);
			$header = new SOAPHeader($WSSENS, 'Security', $content);
			$client->__setSoapHeaders($header);
			try {
				$result = $client->__soapCall('CreateAuthorizedReturn', $request );
				// Parse Response
				if ( isset($result->{'authorized-return-info'}) ) {

					$returnTrackingPin = isset( $result->{'authorized-return-info'}->{'tracking-pin'} ) ? $result->{'authorized-return-info'}->{'tracking-pin'} : '';
					update_post_meta( $orderId, 'ph_canada_post_return_tracking_id_'. $shipmentId, $returnTrackingPin );
					
					foreach ( $result->{'authorized-return-info'}->{'artifacts'} as $artifact ) {
						$update_status = update_post_meta( $orderId, 'ph_canadapost_return_shippingLabel_artifact_'.$shipmentId, $artifact->{'artifact-id'} );
						if( $update_status === false ) {
							$this->wf_debug( 'Database Update Error : Unable to update Return Label Artifact Id.' );
						}
					}
				} else {
					foreach ( $result->{'messages'}->{'message'} as $message ) {
						$this->wf_debug( 'Error Code : <pre>' . print_r( $message->code . "<br/>", true ) . '</pre>' );
						$this->wf_debug( 'Error Msg : <pre>' . print_r( $message->description . "<br/>", true ) . '</pre>' );

						$this->admin_diagnostic_report('-------------------- Return Shipment Error --------------------');
						$this->admin_diagnostic_report($message->code);
						$this->admin_diagnostic_report($message->description);
					}
				}
			}
			catch( Exception $exception ){
				$this->wf_debug( 'Fault Code : <pre>' . print_r( trim($exception->faultcode) . "<br/>", true ) . '</pre>' );
				$this->wf_debug( 'Fault Reason : <pre>' . print_r( trim($exception->getMessage()) . "<br/>", true ) . '</pre>' );

				$this->admin_diagnostic_report('-------------------- Return Shipment Fault --------------------');
				$this->admin_diagnostic_report($exception->faultcode);
				$this->admin_diagnostic_report($exception->getMessage());
			}

			$this->wf_debug( 'Return Shipment Request : <pre>' . print_r( htmlspecialchars($client->__getLastRequest()), true ) . '</pre>' );
			$this->wf_debug( 'Return Shipment Response : <pre>' . print_r( htmlspecialchars($client->__getLastResponse()), true ) . '</pre>' );

			if( $this->wf_debug ) {

				$this->admin_diagnostic_report('-------------------- Return Shipment Request --------------------');
				$this->admin_diagnostic_report( htmlspecialchars($client->__getLastRequest()) );
				$this->admin_diagnostic_report('-------------------- Return Shipment Response --------------------');
				$this->admin_diagnostic_report( htmlspecialchars($client->__getLastResponse()) );
			}

		} else {

			$this->admin_diagnostic_report('Return Shipment Request Error: Request is empty.');
		}

		// Hook to get Canada Post Return Trakcing Ids
		do_action('ph_canada_post_shipment_tracking_ids', $returnTrackingPin, $orderId );

		if( ! $this->wf_debug && ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$orderId.'&action=edit'));
		}
		exit();
	}

	/**
	 * Get Return Shipment Request.
	 */
	public function get_return_shipment_request( $shipmentId, $orderId ) {

		if( empty($shipmentId) ) {
			return;
		}

		if( empty($orderId) ) {
			return;
		}

		$package_details 	= get_post_meta($orderId, 'wf_woo_canadapost_packageDetails_'.$shipmentId, true);
		$shipping_service 	= get_post_meta($orderId, 'ph_canadapost_service_code_'.$shipmentId, true);

		if( empty($shipping_service) ) {

			$shipping_service 	= $this->wf_get_shipping_service(wc_get_order($orderId),false);
		}

		$request 			= null;

		if( ! empty($package_details['Weight']) ) {

			$order 				= wc_get_order($orderId);
			$shipping_address 	= $order->get_address('shipping');
			$multiship 			= get_post_meta( $orderId, '_multiple_shipping', true);

			if( $multiship == 'yes' ) {

				$shipping_address 	= get_post_meta( $orderId, 'ph_canada_post_multiple_shipping_address_'.$shipmentId, true );
			}

			$request 			= array(

				'create-authorized-return-request' => array(

					'locale'				=> 'EN',
					'mailed-by'				=> $this->mailedBy,
					'authorized-return' 	=> array(

						'service-code'			=> $shipping_service,
						'returner'				=> array(

							'name'					=> $shipping_address['first_name'].' '.$shipping_address['last_name'],
							'company'				=> ! empty($shipping_address['company']) ? $shipping_address['company'] : '-',
							'domestic-address'		=> array(
								'address-line-1'		=> $shipping_address['address_1'],	
								'city'					=> $shipping_address['city'],
								'province'				=> $shipping_address['state'],
								'postal-code'			=> str_replace( ' ', '', $shipping_address['postcode'] ),
							)
						),
						'receiver'			=> array(

							'name'				=> $this->senderName,	
							'company'			=> $this->senderCompanyName,	
							'domestic-address'	=> array(

								'address-line-1'	=> $this->senderAddressLine1,
								'city'				=> $this->senderCity,	
								'province'			=> $this->senderState,	
								'postal-code'		=> str_replace( ' ', '', $this->senderPostalCode )
							)					
						),
						'parcel-characteristics'	=> array(

							'weight'		=> $package_details['Weight']
						),
						'print-preferences' 		=> array(
							'encoding'		=> 'PDF'
						),
						'settlement-info' 		=> array(
							'contract-id'	=> $this->contractId
						)
					)
				)
			);

			if( wf_canada_post_woocommerce_shipping_setup::$automated_registration )
				$request['create-authorized-return-request']['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;
			
			// For Non Cotract shipment Contract Id node must not be available in request
			if( $this->serviceType == 'non_contract' ) {
				unset($request['create-authorized-return-request']['authorized-return']['settlement-info']['contract-id']);
			}

			// DImension of Package
			if( ! empty($package_details['Length']) && ! empty($package_details['Width']) && ! empty($package_details['Height']) ) {
				$request['create-authorized-return-request']['authorized-return']['parcel-characteristics']['dimensions'] = array(
					'length'	=>	$package_details['Length'],
					'width'		=>	$package_details['Width'],
					'height'	=>	$package_details['Height']
				);
			}
		}

		return apply_filters( 'ph_canada_post_return_shipment', $request, $shipmentId, $orderId );
	}

	/**
	 * Print Return Label.
	 */
	public function ph_canadapost_print_return_shipment(){
		list( $shipmentId, $artifactId, $orderId ) = explode( '||', base64_decode($_GET['ph_canadapost_print_return_shipment']) );

		// Soap require artifactid not the link to the label
		if( strpos( $artifactId, 'http') !== false ) {
			$artifactId = explode( "/", $artifactId);
			$artifactId = $artifactId[ count($artifactId) - 2 ];
		}
		
		
		$wsdl = plugin_dir_path(dirname( __FILE__ )).'includes/wsdl/artifact.wsdl';
		$hostName = ($this->production) ? 'soa-gw.canadapost.ca' : 'ct.soa-gw.canadapost.ca';
		// SOAP URI
		$location = 'https://' . $hostName . '/rs/soap/artifact';
		// Set WS Security UsernameToken
		$client = new SoapClient( $wsdl, array( 
			'location' => $location,
			'trace'		=>	true,
			'stream_context' => stream_context_create(array('http' => array('protocol_version' => 1.0) ) )
		));
		$WSSENS = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
		$usernameToken = new stdClass(); 
		$usernameToken->Username = new SoapVar( $this->username, XSD_STRING, null, null, null, $WSSENS);
		$usernameToken->Password = new SoapVar( $this->password, XSD_STRING, null, null, null, $WSSENS);
		$content = new stdClass(); 
		$content->UsernameToken = new SoapVar($usernameToken, SOAP_ENC_OBJECT, null, null, null, $WSSENS);
		$header = new SOAPHeader($WSSENS, 'Security', $content);
		$client->__setSoapHeaders($header);
		try {
			// Execute Request
			$result = $client->__soapCall('GetArtifact', array(
				'get-artifact-request' => array(
					'artifact-id'		=> $artifactId,
					'platform-id'		=>	PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER
				)
			), NULL, NULL);

			if( $this->wf_debug ) {

				$this->admin_diagnostic_report('-------------------- Print Return Shipment Request --------------------');
				$this->admin_diagnostic_report( htmlspecialchars($client->__getLastRequest()) );
				$this->admin_diagnostic_report('-------------------- Print Return Shipment Response --------------------');
				$this->admin_diagnostic_report( htmlspecialchars($client->__getLastResponse()) );
			}

			// Parse Response
			if ( isset($result->{'artifact-data'}) ) {
				if ( strpos($result->{'artifact-data'}->{'mime-type'}, 'application/pdf' ) !== FALSE ) {
					$exten = 'pdf';
				} else {
					$exten = 'zpl';
				}
				header('Content-Type: image/pdf');
				header('Content-disposition: attachment; filename="Canadapost-ReturnLabel-'.$artifactId.'.'.$exten);
				echo base64_decode($result->{'artifact-data'}->{'image'});
				exit;
				
			} else {
				foreach ( $result->{'messages'}->{'message'} as $message ) {
					if(!empty($message)){
						$code        = is_object($message) ? $message->code : $message;
						$description = is_object($message) ? $message->description : '';
						$this->wf_debug( 'Error Code : <pre>' . print_r( trim($code) . "<br/>", true ) . '</pre>' );
						$this->wf_debug( 'Error Message : <pre>' . print_r( trim($description) . "<br/>", true ) . '</pre>' );

						$this->admin_diagnostic_report('-------------------- Print Return Shipment Error --------------------');
						$this->admin_diagnostic_report( $code );
						$this->admin_diagnostic_report( $description );
					}
				}
			}
		} catch (SoapFault $exception) {
			$this->wf_debug( 'Fault Code : <pre>' . print_r( trim($exception->faultcode) . "<br/>", true ) . '</pre>' );
			$this->wf_debug( 'Fault Reason : <pre>' . print_r( trim($exception->getMessage()) . "<br/>", true ) . '</pre>' );

			$this->admin_diagnostic_report('-------------------- Print Return Shipment Fault --------------------');
			$this->admin_diagnostic_report( $exception->faultcode );
			$this->admin_diagnostic_report( $exception->getMessage() );
		}

		$this->wf_debug( 'Return Shipment Print Request : <pre>' . print_r( htmlspecialchars($client->__getLastRequest()), true ) . '</pre>' );
		$this->wf_debug( 'Return Shipment Print Response : <pre>' . print_r( htmlspecialchars($client->__getLastResponse()), true ) . '</pre>' );

		if( ! $this->wf_debug && ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$orderId.'&action=edit'));
		}
		exit();
	}
	
	public function wf_custome_product_page() {
		woocommerce_wp_checkbox( array(
			'id' => '_wf_pre_packed_product',
			'label' => 'Pre packed product',
			'description' => __('Check this if the item comes in boxes. It will consider as a separate package and ship in its own box.'),
			'desc_tip' => 'true',
		) );
	}

	public function wf_save_custome_product_fields( $post_id ) {
		$is_pre_packed = ( isset($_POST['_wf_pre_packed_product']) && esc_attr( $_POST['_wf_pre_packed_product'] ) == 'yes') ? 'yes' : false;
		update_post_meta( $post_id, '_wf_pre_packed_product',  $is_pre_packed );
	}

	public function wf_clear_history(){
		$user_ok = $this->wf_user_permission();
		if (!$user_ok) 			
			return;
			
		$order_id = base64_decode($_GET['wf_clear_history']);
		
		if(empty($order_id))
			return;
		
		if( $this->serviceType == 'contract' ){
			$manifestLink = get_post_meta($order_id, 'wf_woo_canadapost_manifestLink', false);
			$manifestArtifactLinkList = get_post_meta( $order_id, 'wf_woo_canadapost_manifestArtifactLink', false );
			
			if(!empty($manifestLink) || !empty($manifestArtifactLinkList))
			return;
		}
		
		$void_shipments = get_post_meta($order_id, 'wf_woo_canadapost_shipment_void',false);
		if(empty($void_shipments))
			return;
		
		foreach($void_shipments as $void_shipment_id){
			delete_post_meta($order_id, 'wf_woo_canadapost_refund_link_'.$void_shipment_id);

			delete_post_meta($order_id, 'wf_woo_canadapost_packageDetails_'.$void_shipment_id);
			delete_post_meta($order_id, 'wf_woo_canadapost_boxid_'.$void_shipment_id);
			delete_post_meta($order_id, 'wf_woo_canadapost_shippingLabel_'.$void_shipment_id);
			delete_post_meta($order_id, 'wf_woo_canadapost_shippingLabel_accept_'.$void_shipment_id);
			delete_post_meta($order_id, 'wf_woo_canadapost_commercial_Label_'.$void_shipment_id);
			delete_post_meta($order_id, 'wf_woo_canadapost_shipmentId',$void_shipment_id);		
			delete_post_meta($order_id, 'wf_woo_canadapost_shipment_void',$void_shipment_id);	
			delete_post_meta($order_id, 'ph_canadapost_service_code_'.$void_shipment_id);		
		}
		
		delete_post_meta($order_id, 'wf_woo_canadapost_shipment_void_errormessage');		
		delete_post_meta($order_id, 'wf_woo_canadapost_printLabelErrorMessage');		
		delete_post_meta($order_id, 'wf_woo_canadapost_service_code');
		delete_post_meta($order_id, 'wf_woo_canadapost_shipmentErrorMessage');		
		delete_post_meta($order_id, 'wf_woo_canadapost_shipmentStatus');
		delete_post_meta($order_id, 'wf_woo_canadapost_trackingPin');
		if( ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
		}
		exit;		
	}
	
	/**
	 * Get Refund for Non-Contract Shipment.
	 */
	public function wf_canadapost_refund_shipment(){
		$refund_params = explode('||', base64_decode($_GET['wf_canadapost_refund_shipment']));
		
		$shipment_id 	= $refund_params[0]; 
		$refund_link 	= $refund_params[1]; 
		$order_id 		=  $refund_params[2];

		$order 			= $this->wf_load_order( $order_id );
		$billing_email 	= $order->billing_email;

		// Non Contract Shipment Refund using Contract API
$xmlRequest = <<<XML
<?xml version="1.0" encoding="utf-8"?>
<shipment-refund-request xmlns="http://www.canadapost.ca/ws/shipment-v7">
	<email>{$billing_email}</email>
</shipment-refund-request>
XML;
		$response = wp_remote_post( $refund_link,
					array(
						'method'		   => 'POST',
						'timeout'		  => 70,
						'sslverify'		=> 0,
						'headers'		  => $this->wf_get_request_header( 'application/vnd.cpc.shipment-v7+xml', 'application/vnd.cpc.shipment-v7+xml' ),
						'body'			 => $xmlRequest
					)
				);
		
		$refund_error_message="";
		$refund_success = false;

		if ( is_wp_error( $response ) ) {
			$response = '';
		}
		if ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response = '';
		}

		libxml_use_internal_errors(true);
		$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );

		if (!$xml) {
			$refund_error_message .=  'Failed loading XML;' ;
			$refund_error_message .=  $response . ";";
			foreach( libxml_get_errors() as $error ) {
				$refund_error_message .=  $error->message;
			}
		}elseif( $xml->{'messages'} ){
			$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');		
			foreach ( $messages as $message ) {
				$refund_error_message .=  'Error Code: ' . $message->code . "\n";
				$refund_error_message .=  'Error Msg: ' . $message->description . "\n\n";

				$this->admin_diagnostic_report('-------------------- Refund Shipment Error --------------------');
				$this->admin_diagnostic_report( $message->code );
				$this->admin_diagnostic_report( $message->description );
			}
		}elseif( $xml->{'shipment-refund-request-info'} ){
			$refund_success = true;
			$service_ticket_id = $xml->{'shipment-refund-request-info'}->{'service-ticket-id'};
			
			add_post_meta($order_id, 'wf_woo_canadapost_shipment_void', $shipment_id, false);
			add_post_meta( $order_id, 'wf_woo_canadapost_shipment_refund_id_'.$shipment_id, (string)$service_ticket_id, true );

			update_post_meta($order_id, 'wf_woo_canadapost_shipment_void_errormessage', $refund_error_message);
			if( ! headers_sent() )	{
				wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
			}
			exit;
		}
		update_post_meta($order_id, 'wf_woo_canadapost_shipment_void_errormessage', $refund_error_message);

		if( $this->wf_debug ) {

			$this->admin_diagnostic_report('-------------------- Refund Link --------------------');
			$this->admin_diagnostic_report( $refund_link );
			$this->admin_diagnostic_report('-------------------- Refund Shipment Request --------------------');
			$this->admin_diagnostic_report( $xmlRequest );
			$this->admin_diagnostic_report('-------------------- Refund Shipment Response --------------------');
			$this->admin_diagnostic_report( print_r($response,1) );
		}

		if( ! headers_sent() )	{
			wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
		}
		exit;

	}
	
	public function wf_canadapost_void_shipment(){
		$user_ok = $this->wf_user_permission();
		if (!$user_ok)
			return;
			
		$void_params = explode('||', base64_decode($_GET['wf_canadapost_void_shipment']));
		
		if(empty($void_params) || !is_array($void_params) || count($void_params) != 2)
			return;
		
		$shipment_id = $void_params[0]; 
		$order_id =  $void_params[1];			
		
		$platform_id = wf_canada_post_woocommerce_shipping_setup::$automated_registration ? '-'.PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;
		$endpoint = ( $this->serviceType == 'contract' ) ? $this->serviceUrl . $this->mailedBy .$platform_id. '/' . $this->mobo . '/shipment/'. $shipment_id : $this->serviceUrl.$this->mailedBy.$platform_id."/ncshipment/". $shipment_id;
		
		$response = wp_remote_post( $endpoint,
					array(
						'method'		   => 'DELETE',
						'timeout'		  => 70,
						'sslverify'		=> 0,
						'headers'		  => $this->wf_get_request_header('application/vnd.cpc.shipment-v7+xml','application/vnd.cpc.shipment-v7+xml')		
					)
				);
			
		$void_error_message="";
		$void_success = false;
		if ( is_wp_error( $response ) ) {
			$response = '';
		}
		else if ( !empty( $response['response']['code']) && $response['response']['code'] == "204") {
			$void_success = true;
		} elseif ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response = '';
		}
		
		
		if($void_success == false){
			$void_error_message="void shipment failed.";
			libxml_use_internal_errors(true);
			$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );
			if (!$xml) {
				$void_error_message .=  'Failed loading XML;' ;
				$void_error_message .=  $response . ";";
				foreach(libxml_get_errors() as $error) {
					$void_error_message .=  $error->message;
				}
			} else {
				if ($xml->{'messages'} ) {					
					$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');		
					foreach ( $messages as $message ) {
						$void_error_message .=  'Error Code: ' . $message->code . "\n";
						$void_error_message .=  'Error Msg: ' . $message->description . "\n\n";

						$this->admin_diagnostic_report('-------------------- Void Shipment Error --------------------');
						$this->admin_diagnostic_report( $message->code );
						$this->admin_diagnostic_report( $message->description );
			
					}
				}						
			}			
		}
		elseif($void_success == true){
			add_post_meta($order_id, 'wf_woo_canadapost_shipment_void', $shipment_id, false);
		}
		
		if( $this->wf_debug ) {

			$this->admin_diagnostic_report('-------------------- Void Shipment Endpoint --------------------');
			$this->admin_diagnostic_report( $endpoint );
			$this->admin_diagnostic_report('-------------------- Void Shipment Response --------------------');
			$this->admin_diagnostic_report( print_r($response,1) );
		}

		update_post_meta($order_id, 'wf_woo_canadapost_shipment_void_errormessage', $void_error_message);
		if( ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
		}
		exit;
	}
	
	public function wf_canadapost_getmanifest(){
		$user_ok = $this->wf_user_permission();
		if (!$user_ok) 			
			return;
			
		$order = $this->wf_load_order($_GET['wf_canadapost_getmanifest']);
		if (!$order) 
			return;
			
		$manifestLinkList = get_post_meta($order->id, 'wf_woo_canadapost_manifestLink', false);						
		if(!empty($manifestLinkList))
		{
			foreach($manifestLinkList as $manifestLink)
			{
				$this->wf_get_manifest($manifestLink,$order);
			}
		}

		// Redirect back to order page
		if( ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$_GET['wf_canadapost_getmanifest'].'&action=edit'));
		}
		exit;
	}

	private function wf_load_order( $order ){
		if(!$order)return;
		if ( ! class_exists( 'wf_order' ) ) {
			include_once('class-wf-legacy.php');
		}
		
		if( WC()->version < '2.7.0' ){
			if( is_object($order) ){
				return $order;
			}elseif( class_exists('WC_Order') ){
				return new WC_Order( $order );
			}else{
				return false;
			}
		}elseif( class_exists('wf_order') ) {
			return new wf_order( $order );
		}else{
			return new wf_order( $order );
		}
	}

	private function wf_load_product( $product ){
		if( !$product ){
			return false;
		}
		if( $product instanceof wf_product ){
			return $product;
		}
		if( !class_exists('wf_product') ){
			include_once('class-wf-legacy.php');
		}

		if( WC()->version < '2.7.0' ){
			if( is_object($product) ){
				return $product;
			}elseif( class_exists('WC_Product') ){
				return new WC_Product( $product );
			}
			else return false;
		}else{
			return new wf_product( $product );
		}
	}
	
	private function wf_user_permission(){

		// Check if user has rights to generate invoices
		$current_user 	= wp_get_current_user();
		$allowed_user 	= false;

		if ($current_user instanceof WP_User) {

			// if (in_array('administrator', $current_user->roles) || in_array('shop_manager', $current_user->roles)) {
			// 	$user_ok = true;
			// }

			if(  (isset($current_user->allcaps['edit_shop_order']) && $current_user->allcaps['edit_shop_order']) || (isset($current_user->allcaps['edit_shop_orders']) && $current_user->allcaps['edit_shop_orders']) ) {

				$allowed_user = true;
			}
		}
		return $allowed_user;
	}
	
	public function wf_canadapost_transmitshipment(){
		$user_ok = $this->wf_user_permission();
		if (!$user_ok) 			
			return;

		$order = $this->wf_load_order($_GET['wf_canadapost_transmitshipment']);
		if (!$order) 
			return;
		
		$this->wf_transmit_shipment($order);
		if( ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$_GET['wf_canadapost_transmitshipment'].'&action=edit'));
		}
		exit;
	}

	public function wf_canadapost_viewmanifest(){
		$manifestUrlAndID = explode('||', base64_decode($_GET['wf_canadapost_viewmanifest']));
		$service_url = $manifestUrlAndID[0]; 
		$accept = $manifestUrlAndID[1]; 
		$orderId =  $manifestUrlAndID[2];	

		$response = wp_remote_post( $service_url,
					array(
						'method'		   => 'GET',
						'timeout'		  => 70,
						'sslverify'		=> 0,
						'headers'		  => $this->wf_get_request_header($accept)
					)
				);
		
		header('Content-Type: application/pdf');
		header('Content-disposition: attachment; filename="Artifact_PO_' . $orderId  . '.pdf"');
		print($response['body'] );
		exit;
	}

	public function wf_canadapost_createshipment(){
		$user_ok = $this->wf_user_permission();
		if (!$user_ok) 			
			return;
		
		$order = $this->wf_load_order($_GET['wf_canadapost_createshipment']);
		if (!$order) 
			return;
		
		$create_shipment_ok = $this->wf_create_shipment($order);

		// $serviceCode = $this->wf_get_shipping_service($order,false);
		//some services are not eligible for tracking
		// if( $create_shipment_ok && !in_array($serviceCode, $this->non_trackable_services ) ){
		
		if( $create_shipment_ok ) {
			$this->add_tracking_details($order);
		}

		if( ! $this->wf_debug && ! headers_sent() ) {
			wp_redirect(admin_url('/post.php?post='.$_GET['wf_canadapost_createshipment'].'&action=edit'));
		}else{
			echo '<a href="'.admin_url('/post.php?post='.$_GET['wf_canadapost_createshipment'].'&action=edit').'">Go Back</a>';
		}		
		exit;
	}

	private function add_tracking_details( $order, $bulk_label = false ){

		$tracking_pins = get_post_meta($order->id, 'wf_woo_canadapost_trackingPin', false);

		$tracking_pins_array 	= array();
		$tracking_pins_cs 		= '';

		if( !empty($tracking_pins) && is_array($tracking_pins) ) {

			foreach ($tracking_pins as $key => $value) {

				$tracking_num 	= explode("||", $value );

				if( isset($tracking_num[1]) && !empty($tracking_num[1]) ) {
					$tracking_pins_array[$key] = $tracking_num[1];
				}
			}
		}
		
		if( !empty( $tracking_pins_array ) ) {
			$tracking_pins_cs = implode( ",", $tracking_pins_array );
		}

		// Hook to get Canada Post Tracking Ids
		do_action('ph_canada_post_shipment_tracking_ids', $tracking_pins_cs, $order->id );

		// Shipment Tracking (Auto)
		$admin_notice = '';
		try {
			$admin_notice = WfTrackingUtil::update_tracking_data( $order->id, $tracking_pins_cs, 'canada-post', WF_Tracking_Admin_CanadaPost::SHIPMENT_SOURCE_KEY, WF_Tracking_Admin_CanadaPost::SHIPMENT_RESULT_KEY );
		} catch ( Exception $e ) {
			$admin_notice = '';
			// Do nothing.
		}
		// Shipment Tracking (Auto)
		if( '' != $admin_notice && !$bulk_label ) {
		// if(!$this->wf_debug)
			WF_Tracking_Admin_CanadaPost::display_admin_notification_message( $order->id, $admin_notice );
		}
	}
	
	public function wf_canadapost_viewlabel(){
		$shipmentDetails = explode('|', base64_decode($_GET['wf_canadapost_viewlabel']));
		if (count($shipmentDetails) != 4) {
			exit;
		}
		
		$service_url = $shipmentDetails[1]; 
		$accept = $shipmentDetails[2]; 
		$order_id = $shipmentDetails[3]; 
		$service_url_array=explode('/', $service_url);
		if(isset($service_url_array[5]) && $service_url_array[5]==$this->settings['legacy_merchant_username'])
		{
			$this->username=$this->settings['legacy_merchant_username'];
			$this->password=$this->settings['legacy_merchant_password'];
			wf_canada_post_woocommerce_shipping_setup::$automated_registration=false;
		}
		$response = $this->get_artifact_response( $service_url, $accept);
		if ( is_wp_error( $response ) ) {
		   $response = '';
		}
		if( !empty($response['response']['code']) && (string)$response['response']['code']=='400' ){
			
			$printLabelErrorMessage = $response['response']['message'];
			update_post_meta($order_id, 'wf_woo_canadapost_printLabelErrorMessage', $printLabelErrorMessage);
			if( ! headers_sent() ) {
				wp_redirect(admin_url('/post.php?post='.$order_id.'&action=edit'));
			}
			exit();

		}else{
			delete_post_meta($order_id, 'wf_woo_canadapost_printLabelErrorMessage');
			header('Content-Type: application/pdf');
			header('Content-disposition: attachment; filename="ShipmentArtifact-' . $shipmentDetails[0] . '.pdf"');
			print($response['body'] );
			exit;
		}
		
		/* 
		TODO Capture the error message if any ["response"]=> array(2) { ["code"]=> int(200) ["message"]=> string(2) "OK" }
		 */
		
	}

	public function get_artifact_response( $service_url, $accept ){

		$response = wp_remote_post( $service_url,
			array(
				'method'		   => 'GET',
				'timeout'		  => 70,
				'sslverify'		=> 0,
				'headers'		  => $this->wf_get_request_header($accept)
			)
		);
		return $response;
	}
	
	public function wf_transmit_shipment($order){
		$platform_id = wf_canada_post_woocommerce_shipping_setup::$automated_registration ? '-'.PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;
		$service_url = $this->serviceUrl . $this->mailedBy .$platform_id. '/' . $this->mobo . '/manifest';

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) )
			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		$woocanadapostwrapper = new wf_shipping_canada_post_admin_helper();
		
		$requestedShippingPoint = str_replace( ' ', '', strtoupper( $woocanadapostwrapper->origin ));
		$shippingPoint 			= $this->pickup == true ? "<requested-shipping-point>".$requestedShippingPoint."</requested-shipping-point>" : "";
		$pickupIndicator 		= $this->pickup == true ? "<cpc-pickup-indicator>true</cpc-pickup-indicator>" : "<shipping-point-id>".$this->pickup_point_id."</shipping-point-id>";
		$xmlRequestArray 		= array();
$xmlRequestArray[] = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<transmit-set xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns="http://www.canadapost.ca/ws/manifest-v7" >
  <group-ids>
	<group-id>{$this->groupId}</group-id>
  </group-ids>
  {$shippingPoint}
  {$pickupIndicator}
  <detailed-manifests>true</detailed-manifests>
  <method-of-payment>$this->payment_method</method-of-payment>
  <manifest-address>
	<manifest-company>{$this->senderCompanyName}</manifest-company>
	<phone-number>{$this->senderContactPhone}</phone-number>
	<address-details>
	  <address-line-1>{$this->senderAddressLine1}</address-line-1>
	  <city>{$this->senderCity}</city>
	  <prov-state>{$this->senderState}</prov-state>
	  <country-code>CA</country-code>
	  <postal-zip-code>{$requestedShippingPoint}</postal-zip-code>
	</address-details>
  </manifest-address>
</transmit-set>
XML;
		
		// To support Multi-Warehouse Shipping Addon
		$xmlRequestArray = apply_filters('ph_canadapost_transmit_shipment', $xmlRequestArray, $order);
		
		foreach ($xmlRequestArray as $xmlRequest) {

			$response = wp_remote_post( $service_url,
				array(
					'method'		   => 'POST',
					'timeout'		  => 70,
					'sslverify'		=> 0,
					'headers'		  => $this->wf_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml'),
					'body'			 => $xmlRequest
				)
			);

			usleep(500000);

			$wp_error_message = '';
			$response_status  = '';

			if ( is_wp_error( $response ) ) {
				$wp_error_message	= $response->get_error_message();
				$response = '';
			}
			else if ( ! empty( $response['body'] ) ) {
				$response = $response['body'];
			} else {
				$response_status	= "Response Code : ". $response['response']['code']. PHP_EOL ."Response Message : ". $response['response']['message'];
				$response = '';
			} 

			// Add the logs to WC Logger
			if( $this->wf_debug ) {

				$this->admin_diagnostic_report('-------------------- Transmit Shipment for Order #'.$order->get_order_number().' --------------------');
				$this->admin_diagnostic_report('-------------------- CanadaPost Transmit Header Request --------------------');
				$this->admin_diagnostic_report( print_r( $this->wf_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml'), true ) );
				$this->admin_diagnostic_report('-------------------- CanadaPost Transmit XML Request --------------------');
				$this->admin_diagnostic_report( htmlspecialchars( $xmlRequest ) );

				if( ! empty($response) ) {

					$this->admin_diagnostic_report('-------------------- CanadaPost Transmit XML Response --------------------');
					$this->admin_diagnostic_report( htmlspecialchars( $response ) );

				}else{

					$this->admin_diagnostic_report('-------------------- CanadaPost Transmit Response Status --------------------');
					$this->admin_diagnostic_report( $response_status );
				}
			}

			libxml_use_internal_errors(true);
			$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );
			$transmitErrorMessage="";
			if (!$xml) {
				$transmitErrorMessage .=  'Failed loading XML;' ;
				$transmitErrorMessage .=  $response . ";";
				foreach(libxml_get_errors() as $error) {
					$transmitErrorMessage .=  $error->message;
				}
			} else {
				if ($xml->{'manifests'} ) {
					$manifest = $xml->{'manifests'}->children('http://www.canadapost.ca/ws/manifest-v7');
					$manifestLinkList = array();
					if ( $manifest->{'link'} ) {
						foreach ( $manifest->{'link'} as $link ) {  
							if($link->attributes()->{'rel'} ==  "manifest")
							{
								$manifestLinkList[] = (string)$link->attributes()->{'href'};
							}						
						}
					}
				}
				if ($xml->{'messages'} ) {					
					$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');		
					foreach ( $messages as $message ) {
						$transmitErrorMessage .=  'Error Code: ' . $message->code . "\n";
						$transmitErrorMessage .=  'Error Msg: ' . $message->description . "\n\n";

						$this->admin_diagnostic_report('-------------------- CanadaPost Transmit Error --------------------');
						$this->admin_diagnostic_report( $message->code );
						$this->admin_diagnostic_report( $message->description );
					}
				}
			} 

			if(!empty($transmitErrorMessage))
			{
				update_post_meta($order->id, 'wf_woo_canadapost_transmitErrorMessage', $transmitErrorMessage);
			}

			if(!empty($manifestLinkList) )
			{
				//	A Get Manifest request was made too soon after Transmit Shipment will give - The transmit process has not completed yet error. A sleep time of 350 ms per shipment is recommended.

				sleep(0.5);	// In Seconds - 500 Milliseconds
				
				foreach($manifestLinkList as $manifestLink)
				{
					add_post_meta($order->id, 'wf_woo_canadapost_manifestLink', $manifestLink, false);

					$this->wf_get_manifest($manifestLink,$order);			
				}
			}
		}		
	}
	
	public function wf_get_manifest($manifestLink,$order){
		// REST URL
		$service_url = $manifestLink;

		// Create CreateShipment request xml
		$response = wp_remote_post( $service_url,
					array(
						'method'		   => 'GET',
						'timeout'		  => 70,
						'sslverify'		=> 0,
						'headers'		  => $this->wf_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml')
					)
				);
		
		$wp_error_message = '';
		$response_status  = '';

		if ( is_wp_error( $response ) ) {
			$wp_error_message	= $response->get_error_message();
			$response = '';
		}
		else if ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response_status	= "Response Code : ". $response['response']['code']. PHP_EOL ."Response Message : ". $response['response']['message'];
			$response = '';
		} 
		
		// Add the logs to WC Logger
		if( $this->wf_debug ) {
			
			$this->admin_diagnostic_report('-------------------- CanadaPost Manifest for Order #'.$order->get_order_number().' --------------------');
			$this->admin_diagnostic_report('-------------------- CanadaPost Manifest Header Request --------------------');
			$this->admin_diagnostic_report( print_r( $this->wf_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml'), true ) );
			$this->admin_diagnostic_report('-------------------- CanadaPost Manifest Service URL --------------------');
			$this->admin_diagnostic_report( $service_url );

			if( ! empty($response) ){

				$this->admin_diagnostic_report('-------------------- CanadaPost Manifest XML Response --------------------');
				$this->admin_diagnostic_report( htmlspecialchars( $response ) );
			}else{

				$this->admin_diagnostic_report('-------------------- CanadaPost Manifest Response Status --------------------');
				$this->admin_diagnostic_report( htmlspecialchars( $response_status ) );
			}
		}

		libxml_use_internal_errors(true);
		$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );

		$manifestErrorMessage="";
		if (!$xml) {
			$manifestErrorMessage .= 'Failed loading XML' . "\n";
			$manifestErrorMessage .= $response . "\n";
			foreach(libxml_get_errors() as $error) {
				$manifestErrorMessage .= "\t" . $error->message;
			}
		} else {
			if ($xml->{'manifest'} ) {
				$manifest = $xml->{'manifest'}->children('http://www.canadapost.ca/ws/manifest-v7');
				if ( $manifest->{'po-number'} ) {
					$poNumber =  (string)$manifest->{'po-number'} ;
					foreach ( $manifest->{'links'}->{'link'} as $link ) { 
						if($link->attributes()->{'rel'} == 'artifact'){
							$manifestArtifactLink = (string)$link->attributes()->{'href'};						
							$manifestArtifactMediaType = (string)$link->attributes()->{'media-type'};						
						}
					}
				}
			}			
			if ($xml->{'messages'} ) {					
				$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');		
				foreach ( $messages as $message ) {
					$manifestErrorMessage .=  'Error Code: ' . $message->code . "\n";
					$manifestErrorMessage .=  'Error Msg: ' . $message->description . "\n\n";

					$this->admin_diagnostic_report('-------------------- CanadaPost Manifest Error --------------------');
					$this->admin_diagnostic_report( $message->code );
					$this->admin_diagnostic_report( $message->description );
				}
			}
		}
		if(!empty($manifestArtifactLink))
		{
			$existing_list = get_post_meta($order->id, 'wf_woo_canadapost_manifestArtifactLink', false);
			if(!in_array($manifestArtifactLink,$existing_list)){
				add_post_meta($order->id, 'wf_woo_canadapost_manifestArtifactLink', $manifestArtifactLink, false);	
				add_post_meta($order->id, 'wf_woo_canadapost_manifestArtifactAccept', $manifestArtifactMediaType, false);	
			}			
		}
		if(!empty($manifestErrorMessage) )
		{
			update_post_meta($order->id, 'wf_woo_canadapost_manifestErrorMessage', $manifestErrorMessage);						
		}
	}
	
	private function wf_is_service_valid_for_country( $order, $service_code, $package_key = false ) {
		
		$service_valid 		= false;
		$shipping_address 	= $order->get_address('shipping');
		$multiship 			= get_post_meta( $order->id, '_multiple_shipping', true);

		if( $multiship == 'yes' ) {

			$multi_ship_packages  = get_post_meta( $order->id, '_wcms_packages', true );

			if( isset($multi_ship_packages[$package_key]) && isset($multi_ship_packages[$package_key]['destination']) ) {

				$shipping_address 	= $multi_ship_packages[$package_key]['destination'];
			}
		}

		if ($shipping_address['country'] == 'CA') {

			return strpos($service_code, 'DOM.') !== false;

		} elseif ($shipping_address['country'] == 'US') {

			return strpos($service_code, 'USA.') !== false;

		} else {

			return strpos($service_code, 'INT.') !== false;
		}

		return $service_valid;
	}

	private function wf_get_shipping_service( $order, $retrive_from_order = false, $package_key = false ) {
		
		$selected_sevice = null;

		if( $retrive_from_order == true ) {

			$service_code = get_post_meta($order->id, 'wf_woo_canadapost_service_code', true);

			if(!empty($service_code)) return $service_code;
		}

		$shipping_address = $order->get_address('shipping');

		$shipping_methods = $order->get_shipping_methods();

		foreach( $shipping_methods as $shipping_method ) {

			$shipping_method_id = $shipping_method->get_method_id();

			if( strpos( $shipping_method_id, WF_CANADAPOST_ID ) !== false ) {

				$selected_shipping_method = apply_filters( 'ph_canada_post_modify_shipping_method_service', $shipping_method , $order, $package_key );

				break;
			}
		}

		if( ! empty($selected_shipping_method) ) {
			// For Older version of Woocommerce less than 3.4
			if( strpos( $shipping_method_id, ':' ) ) {
				$selected_sevice = str_replace( WF_CANADAPOST_ID.':', '',$shipping_method_id );
			}
			else{	// For version above 3.4
				$selected_shipping_method_meta	=	$selected_shipping_method->get_meta('phive_shipping_method');
				if( ! empty($selected_shipping_method_meta) ) {
					$selected_sevice = str_replace( WF_CANADAPOST_ID.':', '', $selected_shipping_method_meta['id'] );
				}
			}
		} else {

			$shipping_address = apply_filters( 'ph_canada_post_filter_multiple_address', $shipping_address, $order->get_id(), $package_key );

			// Default Shipping Methods
			if($shipping_address['country'] == 'CA') {

				return $this->DefaultShippingMethodForCANADA;

			} elseif($shipping_address['country'] == 'US') {

				return $this->DefaultShippingMethodForUSA;
			
			} else {

				return $this->DefaultShippingMethodForInternational;		
			}				
		}

		return $selected_sevice;
	}
	
	public function wf_create_shipment( $order, $auto = false ) {

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) ) {

			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		}
		
		$woocanadapostwrapper = new wf_shipping_canada_post_admin_helper();

		$mailingDate 			= date('Y-m-d');
		$order_id 				= $order->get_order_number();

		$shipping_first_name 	= htmlspecialchars($order->shipping_first_name);
		$shipping_last_name 	= htmlspecialchars($order->shipping_last_name);
		$shipping_company 		= ! empty($order->shipping_company) ? htmlspecialchars($order->shipping_company) : '-';
		$shipping_address_1 	= htmlspecialchars($order->shipping_address_1);
		$shipping_address_2 	= htmlspecialchars($order->shipping_address_2);
		$shipping_city 			= htmlspecialchars($order->shipping_city);
		$shipping_postcode 		= $order->shipping_postcode;
		$shipping_country 		= $order->shipping_country;
		$shipping_state 		= htmlspecialchars($order->shipping_state);

		$billing_email 			= $order->billing_email;
		$billing_phone 			= $order->billing_phone;
		
		$result			= $this->pre_check_order_items( $order );

		if( !$result ) {
			return false;
		}
		
		// Case of Multiple Shipping Address
		$multiship 			= get_post_meta( $order_id, '_multiple_shipping', true);
		$parcelContents 	= array();
		$shipping_address 	= array();

		$serviceCode 		= $this->wf_get_shipping_service($order,false);

		if( $multiship == 'yes' ) {

			$multi_ship_packages  = get_post_meta( $order_id, '_wcms_packages', true );

			foreach ($multi_ship_packages as $package_key => $package) {

				$shipping_address[$package_key] = apply_filters( 'ph_canada_post_filter_multiple_address', $order->get_address('shipping'), $order_id, $package_key );

				$serviceCode 	= $this->wf_get_shipping_service( $order, false, $package_key );

				if( $auto ) {
					
					$package 		= $woocanadapostwrapper->wf_get_package_request_wrapper( $order, $serviceCode, $package_key );
					$parcelContents = array_merge($parcelContents, $package);
				}
			}

			if( !$auto ) {
				
				$parcelContents = $woocanadapostwrapper->wf_get_package_manual($order,$serviceCode);
			}

		} else {

			if( $auto ) {

				$parcelContents = $woocanadapostwrapper->wf_get_package_request_wrapper($order,$serviceCode);

			}else{

				$parcelContents = $woocanadapostwrapper->wf_get_package_manual($order,$serviceCode);
			}
		}

		$shipmentErrorMessage="";
		
		$shipmentErrorMessage .= $woocanadapostwrapper->shipmentErrorMessage;

		if( $shipmentErrorMessage != "" ){
			update_post_meta($order->id, 'wf_woo_canadapost_shipmentErrorMessage', $shipmentErrorMessage); 
			return false;
		}
		
		if( empty($parcelContents) ) {

			$shipment_success 		 = false;
			$shipmentErrorMessage 	.= "Unable to Create Shipment - Enable the Package Encryption option and try again.";

		} else {

			foreach($parcelContents as $parcelKey => $parcelContent) {

				if(  $multiship == 'yes' && isset($shipping_address[$parcelKey]) && !empty($shipping_address[$parcelKey]) ) {

					$shipping_first_name 	= htmlspecialchars($shipping_address[$parcelKey]['first_name']);
					$shipping_last_name 	= htmlspecialchars($shipping_address[$parcelKey]['last_name']);
					$shipping_company 		= ! empty($shipping_address[$parcelKey]['company']) ? htmlspecialchars($shipping_address[$parcelKey]['company']) : '-';
					$shipping_address_1 	= htmlspecialchars($shipping_address[$parcelKey]['address_1']);
					$shipping_address_2 	= htmlspecialchars($shipping_address[$parcelKey]['address_2']);
					$shipping_city 			= htmlspecialchars($shipping_address[$parcelKey]['city']);
					$shipping_postcode 		= $shipping_address[$parcelKey]['postcode'];
					$shipping_country 		= $shipping_address[$parcelKey]['country'];
					$shipping_state 		= htmlspecialchars($shipping_address[$parcelKey]['state']);
				}

				$packed_products = null;

				if (is_array($parcelContent)) {

					$parcel_characteristics = $parcelContent[0];
					$boxID 					= isset($parcelContent[1]) ? $parcelContent[1] : '';
					$packed_products 		= isset($parcelContent[2]) ? $parcelContent[2] : null;
					$serviceCode 			= isset($parcelContent[3]) ? $parcelContent[3] : $serviceCode;
				}else{

					$parcel_characteristics = $parcelContent;
					$packed_products = null;
					$boxID 	= '';
				}

				if( $auto && $multiship == 'yes' ) {

					$serviceCode 	= $this->wf_get_shipping_service( $order, false, $parcelKey );
				}

				$customs 		= '';
				$platform_id 	= wf_canada_post_woocommerce_shipping_setup::$automated_registration ? '-'.PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;

				if ( strstr($parcel_characteristics, 'D2PO') ) {

					$this->on_shipment = 'true';
					$this->on_exception = 'true';
					$this->on_delivery = 'true';
				}
				
				if ( $this->serviceType == 'contract' ){

					$endpoint 					= $this->serviceUrl . $this->mailedBy .$platform_id. '/' . $this->mobo . '/shipment';
					$accept 					= 'application/vnd.cpc.shipment-v7+xml';
					$contentType 				= 'application/vnd.cpc.shipment-v7+xml';

					$xml_namespaceTagOpen		= "<shipment xmlns='" . $this->namespace . "'>";
					$xml_namespaceTagClose 		= "</shipment>";
					$xml_groupId 				= "<group-id>".$this->groupId."</group-id>";
					$xml_pickupIndicator 		= ( $this->pickup == true ) ? "<cpc-pickup-indicator>true</cpc-pickup-indicator>" : ( !empty($this->pickup_point_id) ? "<shipping-point-id>".$this->pickup_point_id."</shipping-point-id>" : "" );
					$xml_expMailDate 			= "<expected-mailing-date>".$mailingDate."</expected-mailing-date>";
					$xml_deliverySpecAddrExtras = "<country-code>CA</country-code>"; 
					$xml_deliverySpecExtras 	= "<notification>
													<email>".$billing_email."</email>
													<on-shipment>".$this->on_shipment."</on-shipment>
													<on-exception>".$this->on_exception."</on-exception>
													<on-delivery>".$this->on_delivery."</on-delivery>
												  </notification>
												  <print-preferences>
													<output-format>".$this->output_format."</output-format>
												  </print-preferences>
												  <preferences>
													<show-packing-instructions>true</show-packing-instructions>
													<show-postage-rate>false</show-postage-rate>
													<show-insured-value>true</show-insured-value>
												  </preferences>
												  <references>
													<customer-ref-1>".$order_id."</customer-ref-1>
												  </references>
												  <settlement-info>
													<contract-id>".$this->contractId."</contract-id>
													<intended-method-of-payment>".$this->payment_method."</intended-method-of-payment>
												  </settlement-info>"; 
				} else {

					$endpoint 					= $this->serviceUrl . $this->mailedBy .$platform_id. '/' . $this->mobo . '/shipment';
					$accept 					= 'application/vnd.cpc.shipment-v7+xml';
					$contentType 				= 'application/vnd.cpc.shipment-v7+xml';

					$xml_namespaceTagOpen		= "<shipment xmlns='" . $this->namespace . "'>";
					$xml_namespaceTagClose 		= "</shipment>";

					// For Non-Contract Shipment use Transmit Shipment Node as true
					$xml_groupId 				= "<transmit-shipment>true</transmit-shipment>";

					$xml_pickupIndicator 		= ( $this->pickup == true ) ? "<cpc-pickup-indicator>true</cpc-pickup-indicator>" : ( !empty($this->pickup_point_id) ? "<shipping-point-id>".$this->pickup_point_id."</shipping-point-id>" : "" );
					$xml_expMailDate 			= "<expected-mailing-date>".$mailingDate."</expected-mailing-date>";
					$xml_deliverySpecAddrExtras = "<country-code>CA</country-code>"; 
					$xml_deliverySpecExtras 	= "<notification>
													<email>".$billing_email."</email>
													<on-shipment>".$this->on_shipment."</on-shipment>
													<on-exception>".$this->on_exception."</on-exception>
													<on-delivery>".$this->on_delivery."</on-delivery>
												  </notification>
												  <print-preferences>
													<output-format>".$this->output_format."</output-format>
												  </print-preferences>
												  <preferences>
													<show-packing-instructions>true</show-packing-instructions>
													<show-postage-rate>false</show-postage-rate>
													<show-insured-value>true</show-insured-value>
												  </preferences>
												  <references>
													<customer-ref-1>".$order_id."</customer-ref-1>
												  </references>
												  <settlement-info>
													<intended-method-of-payment>CreditCard</intended-method-of-payment>
												  </settlement-info>";

					// $endpoint 					= $this->serviceUrl.$this->mailedBy.$platform_id."/ncshipment";
					// $accept 					= 'application/vnd.cpc.ncshipment-v4+xml';
					// $contentType 				= 'application/vnd.cpc.ncshipment-v4+xml';
					// $xml_namespaceTagOpen 		= "<non-contract-shipment xmlns='" . $this->namespace . "'>";
					// $xml_namespaceTagClose 		= '</non-contract-shipment>';
					// $xml_groupId 				= "";
					// $xml_pickupIndicator 		= "";
					// $xml_expMailDate 			= "";
					// $xml_deliverySpecAddrExtras ="";
					// $xml_deliverySpecExtras 	= "<notification>
					// 								<email>".$billing_email."</email>
					// 								<on-shipment>true</on-shipment>
					// 								<on-exception>false</on-exception>
					// 								<on-delivery>true</on-delivery>
					// 							  </notification>
					// 								<preferences>
					// 								<show-packing-instructions>true</show-packing-instructions>
					// 								<show-postage-rate>false</show-postage-rate>
					// 								<show-insured-value>true</show-insured-value>
					// 							  </preferences>
					// 							  <references>
					// 								<customer-ref-1>".$order_id."</customer-ref-1>
					// 							  </references>";
				}

				$requestedShippingPoint = str_replace( ' ', '', strtoupper( $woocanadapostwrapper->origin ));
				$shippingPoint = ( $this->pickup == true || empty($this->pickup_point_id) ) ? "<requested-shipping-point>".$requestedShippingPoint."</requested-shipping-point>" : "";
				$state = !empty($shipping_state) ? '<prov-state>'.$shipping_state.'</prov-state>': '';

$xmlRequest = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
{$xml_namespaceTagOpen}			
	{$xml_groupId}
	{$xml_pickupIndicator}
	{$xml_expMailDate}
	{$shippingPoint}
	<delivery-spec>
		<service-code>{$serviceCode}</service-code>
		<sender>
			<company>{$this->senderCompanyName}</company>
			<contact-phone>{$this->senderContactPhone}</contact-phone>
			<address-details>
				<address-line-1>{$this->senderAddressLine1}</address-line-1>
				<city>{$this->senderCity}</city>
				<prov-state>{$this->senderState}</prov-state>
				<postal-zip-code>{$requestedShippingPoint}</postal-zip-code>
				{$xml_deliverySpecAddrExtras}
			</address-details>
		</sender>
		<destination>
			<name>{$shipping_first_name} {$shipping_last_name}</name>
			<company>{$shipping_company}</company>
			<client-voice-number>{$billing_phone}</client-voice-number>
			<address-details>
				<address-line-1>{$shipping_address_1}</address-line-1>
				<address-line-2>{$shipping_address_2}</address-line-2>
				<city>{$shipping_city}</city>
				{$state}
				<country-code>{$shipping_country}</country-code>
				<postal-zip-code>{$shipping_postcode}</postal-zip-code>
			</address-details>
		</destination>
		{$parcel_characteristics}
		{$xml_deliverySpecExtras}
		{$customs}
	</delivery-spec>
{$xml_namespaceTagClose}
XML;

				// Return Label is applicable for Domestic only
				if( $this->serviceType == 'contract' && ! empty($this->settings['create_return_label_automatically']) && $this->settings['create_return_label_automatically'] == 'yes' && in_array( $serviceCode, array( 'DOM.RP', 'DOM.EP', 'DOM.XP', 'DOM.PC', 'DOM.LIB') ) ) {

					$origin = str_replace( ' ', '', strtoupper( $this->settings['origin'] ));

					$return_request = "<return-spec>
										<service-code>".$serviceCode."</service-code>
										<return-recipient>
											<name>".$this->settings['sender_name']."</name>
											<company>".$this->settings['sender_company_name']."</company>
											<address-details>
												<address-line-1>".$this->settings['sender_address_line1']."</address-line-1>
												<city>".$this->settings['sender_city']."</city>
												<prov-state>".$this->settings['sender_state']."</prov-state>
												<postal-zip-code>".$origin."</postal-zip-code>
											</address-details>
										</return-recipient>
										<return-notification>".$this->settings['sender_contact_email']."</return-notification>
									</return-spec>
									";
					$xmlRequest = str_replace( '</shipment>', $return_request, $xmlRequest ).'</shipment>';
				}
				
				$xmlRequest = apply_filters('wf_canadapost_request',$xmlRequest,$order_id);

				$response = wp_remote_post( $endpoint,
					array(
						'method'		   => 'POST',
						'timeout'		  => 70,
						'sslverify'		=> 0,
						'headers'		  => $this->wf_get_request_header( $accept, $contentType ),
						'body'			 => $xmlRequest
					)
				);
				
				$wp_error_message = '';
				$response_status  = '';
				
				if ( is_wp_error( $response ) ) {
					$wp_error_message	= $response->get_error_message();
					$response		= '';
				}
				else if ( ! empty( $response['body'] ) ) {
					$response = $response['body'];
				} else {
					$response_status	= "Response Code : ". $response['response']['code']. PHP_EOL ."Response Message : ". $response['response']['message'];
					$response = '';
				}
				
				// Add the logs to WC Logger
				if( $this->wf_debug ) {

					$this->admin_diagnostic_report('-------------------- Create Shipment for Order #'.$order->get_order_number().' --------------------');
					$this->admin_diagnostic_report('-------------------- Create Shipment Header Request --------------------');
					$this->admin_diagnostic_report( print_r( $this->wf_get_request_header( $accept, $contentType ), true ) );
					$this->admin_diagnostic_report('-------------------- Create Shipment XML Request --------------------');
					$this->admin_diagnostic_report( htmlspecialchars( $xmlRequest ) );

					if( ! empty($response) ) {

						$this->admin_diagnostic_report('-------------------- Create Shipment XML Response --------------------');
						$this->admin_diagnostic_report( htmlspecialchars( $response ) );
					}else{

						$this->admin_diagnostic_report('-------------------- Create Shipment Response Status --------------------');
						$this->admin_diagnostic_report( $response_status );
					}
				}
				
				$this->wf_debug( '<br/>Canada Post HEADER REQUEST: <pre>' . print_r( $this->wf_get_request_header( $accept, $contentType ), true ) . '</pre>' );
				$this->wf_debug( 'Canada Post REQUEST: <pre>' . print_r( htmlspecialchars( $xmlRequest ), true ) . '</pre>' );
				$this->wf_debug( 'Canada Post RESPONSE: <pre>' . print_r( htmlspecialchars( $response ), true ) . '</pre>' );
				
				$shipmentId = null;
				$shipmentStatus = null;
				$trackingPin = null;		
				$shippingLabel = null;
				$commercial_Label = null;			

				libxml_use_internal_errors(true);
				$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );

				if (!$xml) {
					$shipmentErrorMessage .= 'Failed loading XML' . "\n";
					$shipmentErrorMessage .= $response . "\n";
					foreach(libxml_get_errors() as $error) {
						$shipmentErrorMessage .= "\t" . $error->message;
					}
				} else {
					if( $xml->{'shipment-info'} || $xml->{'non-contract-shipment-info'} ){
						if ( $xml->{'shipment-info'} ) {
							$shipment = $xml->{'shipment-info'}->children( $this->namespace );
						}
						else if ( $xml->{'non-contract-shipment-info'} ) {
							$shipment = $xml->{'non-contract-shipment-info'}->children( $this->namespace );
						}

						if ($shipment->{'shipment-id'} ) {
							$shipmentStatus = (string)$shipment->{'shipment-status'};
							$shipmentId = (string)$shipment->{'shipment-id'};
							
							$shipmentStatus = ( $shipment->{'shipment-status'} ) ? (string)$shipment->{'shipment-status'} : null ;
							
							$trackingPin = (string)$shipment->{'tracking-pin'};		
							foreach ( $shipment->{'links'}->{'link'} as $link ) { 
								if($link->attributes()->{'rel'} == "label"){
									$shippingLabel = (string)$link->attributes()->{'href'};
									$shippingLabelAccept = (string)$link->attributes()->{'media-type'};
								}

								if($link->attributes()->{'rel'} == "commercialInvoice")
									$commercial_Label = (string)$link->attributes()->{'href'};

								if($link->attributes()->{'rel'} == "refund")
									$refund_link = (string)$link->attributes()->{'href'};
								
								if($link->attributes()->{'rel'} == "returnLabel")
									$return_link = (string)$link->attributes()->{'href'};
							}
						}
					}

					if ($xml->{'messages'} ) {					
						$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');		
						foreach ( $messages as $message ) {
							$shipmentErrorMessage .=  'Error Code: ' . $message->code . "\n";
							$shipmentErrorMessage .=  'Error Msg: ' . $message->description . "\n\n";

							$this->admin_diagnostic_report('-------------------- Create Shipment Error --------------------');
							$this->admin_diagnostic_report( $message->code );
							$this->admin_diagnostic_report( $message->description );
						}
					}
				}

				if(!empty($shipmentId) && !empty($shippingLabel)){
					$shipment_success = true;
					add_post_meta($order->id, 'wf_woo_canadapost_shipmentId', $shipmentId, false);
					add_post_meta($order->id, 'wf_woo_canadapost_shippingLabel_'.$shipmentId, $shippingLabel, true);
					add_post_meta($order->id, 'wf_woo_canadapost_shippingLabel_accept_'.$shipmentId, $shippingLabelAccept, true);
					
					if(!empty($commercial_Label)){
						add_post_meta($order->id, 'wf_woo_canadapost_commercial_Label_'.$shipmentId, $commercial_Label, true);
					}

					if( !empty($refund_link) ){
						add_post_meta($order->id, 'wf_woo_canadapost_refund_link_'.$shipmentId, $refund_link, true);
					}

					if( ! empty($return_link) ) {
						add_post_meta( $order->id, 'ph_canadapost_return_shippingLabel_artifact_'.$shipmentId, $return_link );
					}

					add_post_meta($order->id, 'wf_woo_canadapost_shipmentStatus', $shipmentStatus, false);
					
					if(!empty($trackingPin)){
						add_post_meta($order->id, 'wf_woo_canadapost_trackingPin', $shipmentId.'||'.$trackingPin, false);	
					}
					
					add_post_meta($order->id, 'wf_woo_canadapost_packageDetails_'.$shipmentId, $this->wf_get_parcel_details($parcel_characteristics) , true);	
					if(!empty($boxID)){
						add_post_meta($order->id, 'wf_woo_canadapost_boxid_'.$shipmentId, $boxID  , true);
					}
					
					/* if($this->add_trackingpin_shipmentid == 'yes' && !empty($shipmentId) && !empty($trackingPin)){
						$order->add_order_note( sprintf( __( 'Canada Post Shipment #: %s & Tracking-pin #: %s.', 'wf-shipping-canada-post' ), $shipmentId, $trackingPin) , true);
					}*/
					
					if(!empty($serviceCode)) {

						add_post_meta($order->id, 'wf_woo_canadapost_service_code', $serviceCode, true);
						add_post_meta($order->id, 'ph_canadapost_service_code_'.$shipmentId, $serviceCode, true);
					}

					if( $packed_products ) {

						add_post_meta($order->id, 'ph_canadapost_packed_products_'.$shipmentId, $packed_products, false);
					}
					// Send Label Via Email
					$this->email_shipping_label( $order, $shipmentId, $shippingLabel, $shippingLabelAccept, 'pdf' );
				}else{
					$shipment_success = false;
				}			
			}
		}		
		update_post_meta($order->id, 'wf_woo_canadapost_shipmentErrorMessage', $shipmentErrorMessage);

		return $shipment_success;
	}
	
	private function wf_get_request_header( $accept, $contentType=false ) {

		$header_array['Accept'] = $accept;
		$header_array['Authorization'] = 'Basic ' . base64_encode( $this->username . ':' . $this->password );
		$header_array['Accept-language'] = 'en-CA';
		
		if( $contentType )
			$header_array['Content-Type'] = $contentType;
		if( wf_canada_post_woocommerce_shipping_setup::$automated_registration )
			$header_array['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;		// Platform Id is not required for manual entered credentials

		return $header_array;
	}

	public function wf_add_canada_post_metabox(){
		global $post;
		if (!$post) {
			return;
		}
		if ( !in_array( $post->post_type, array('shop_order') ) ) return false;
		
		$this->editingPost 	= $post;

		$order = $this->wf_load_order($this->editingPost->ID);

		if (!$order) {
			return;
		}
		
		add_meta_box('wfCanadaPost_metabox', __('Canada Post', 'wf-shipping-canada-post'), array($this, 'wf_canada_post_metabox_content'), 'shop_order', 'advanced', 'default');
	}

	public function wf_canada_post_metabox_content(){
		
		$post = isset($this->editingPost) ? $this->editingPost : '';
		
		if (!$post) {
			return;
		}

		if ( !in_array( $post->post_type, array('shop_order') ) ) return;

		$order = $this->wf_load_order($post->ID);

		if (!$order) {
			return;			
		}

		// Hiding INT.SP.AIR and INT.SP.SURF services when total cart quantity is greater than 8
		$items = $order->get_items();
		$order_quantity = 0;
		foreach( $items as $item ) {
			$order_quantity += $item->get_quantity();
		}

		if( $order_quantity > 8 ) {
			foreach( $this->custom_services as $key => $value ) {
				if( in_array( $key, array('INT.SP.AIR','INT.SP.SURF') ) ) {
					$this->custom_services[$key]['enabled'] = false;
				}
			}
		}

		$shipmentIds 		= get_post_meta($order->id, 'wf_woo_canadapost_shipmentId', false);
		$shipment_void_ids 	= get_post_meta($order->id, 'wf_woo_canadapost_shipment_void', false);
		
		$manifestLink 	= get_post_meta($order->id, 'wf_woo_canadapost_manifestLink', false);
		
		$manifestArtifactLinkList 	= get_post_meta($order->id, 'wf_woo_canadapost_manifestArtifactLink', false);				
		$manifestArtifactAcceptList = get_post_meta($order->id, 'wf_woo_canadapost_manifestArtifactAccept', false);				
		
		$shipmentErrorMessage = get_post_meta($order->id, 'wf_woo_canadapost_shipmentErrorMessage',true);
		$manifestErrorMessage = get_post_meta($order->id, 'wf_woo_canadapost_manifestErrorMessage',true);
		$transmitErrorMessage = get_post_meta($order->id, 'wf_woo_canadapost_transmitErrorMessage',true);
		$shipment_void_error_message = get_post_meta($order->id, 'wf_woo_canadapost_shipment_void_errormessage',true);
		$printLabelErrorMessage = get_post_meta($order->id, 'wf_woo_canadapost_printLabelErrorMessage',true);
		
		// Remove Duplicate Links
		$manifestLink 				= array_unique($manifestLink);
		$manifestArtifactLinkList 	= array_unique($manifestArtifactLinkList);
		
		$shipping_country 	= '';

		if( method_exists($order, 'get_shipping_country') )
		{
			$shipping_country 	= $order->get_shipping_country();
		}

		// Ship To Multiple Address
		$multiship 		= get_post_meta( $order->id, '_multiple_shipping', true);

		//Only Display error message if the process is not complete. If the Invoice link available then Error Message is unnecessary
		
		if(empty($manifestArtifactLinkList))
		{
			if(!empty($transmitErrorMessage))
			{
				echo '<div class="error"><p>' . sprintf( __( 'Canada Post Transmitting Error :%s', 'wf-shipping-canada-post' ), $transmitErrorMessage) . '</p></div>';
			}
			
			if(!empty($manifestErrorMessage))
			{
				if (!empty($manifestLink))
				{
					//Common Error. User just need to Process again by clicking on Fetch Manifest Button.
					echo '<div class="error"><p>' . sprintf( __( 'Canada Post Fetching Manifest failed, Please click on Fetch Manifest :%s', 'wf-shipping-canada-post' ), $manifestErrorMessage) . '</p></div>';
				}
				else
				{
					echo '<div class="error"><p>' . sprintf( __( 'Canada Post Fetching Manifest Error:%s', 'wf-shipping-canada-post' ), $manifestErrorMessage) . '</p></div>';
				}
			}
			
			if(!empty($shipmentErrorMessage))
			{
				echo '<div class="error"><p>' . sprintf( __( 'Canada Post Create Shipment Error:%s', 'wf-shipping-canada-post' ), $shipmentErrorMessage) . '</p></div>';
			}
		}
		elseif(!empty($manifestLink) && !empty($manifestArtifactLinkList) &&  count($manifestArtifactLinkList) != count($manifestLink))
		{
			echo '<div class="error"><p>' . __( 'All fetching Manifest not completed, Please click on Fetch Manifest.', 'wf-shipping-canada-post' ) . '</p></div>';
		}
		
		if(!empty($shipment_void_error_message)){
			echo '<div class="error"><p>' . sprintf( __( 'Void Shipment Error: %s', 'wf-shipping-canada-post' ), $shipment_void_error_message) . '</p></div>';
		}

		if(!empty($printLabelErrorMessage)){
			echo '<div class="error"><p>' . sprintf( __( 'Print label Error: %s', 'wf-shipping-canada-post' ), $printLabelErrorMessage) . '</p></div>';
		}			
		echo '<ul>';

		$selected_sevice = $this->wf_get_shipping_service($order,true);

		if (!empty($shipmentIds)) {

			$transmit_url = admin_url('/post.php?wf_canadapost_transmitshipment='.$post->ID);
			$manifestLink_url = admin_url('/post.php?wf_canadapost_getmanifest='.$post->ID);
			
			foreach($shipmentIds as $package_key => $shipmentId) {

				$shipping_service 	= get_post_meta($order->id, 'ph_canadapost_service_code_'.$shipmentId, true);

				$selected_sevice 	= !empty($shipping_service) ? $shipping_service : $selected_sevice;
				$service_name		= $selected_sevice;

				foreach ($this->custom_services as $service_code => $service) {

					if( $selected_sevice == $service_code ) {

						$service_name  = !empty($service['name']) ? $service_code .' - '.$service['name'] : $service_code .' - '. $this->services[$service_code];

						break;
					}
				}

				$packageDetailForTheshipment 	= get_post_meta($order->id, 'wf_woo_canadapost_packageDetails_'.$shipmentId, true);
				$packageBoxName 				= get_post_meta($order->id, 'wf_woo_canadapost_boxid_'.$shipmentId, true);
				$package_products 				= get_post_meta($order->id, 'ph_canadapost_packed_products_'.$shipmentId, true);

				?>
				<table class="ph_canadapost_shipment_box_table" style="border:1px solid lightgray;margin: 5px;margin-top: 5px;box-shadow:.5px .5px 5px lightgrey; width:100%; text-align: center;">
					<tr>

						<?php 

						if (!empty($packageBoxName)) {
							echo "<th style = 'font-size:16px; font-weight: 500;'>Box Name</th>";
						}

						?>
						<th style = "font-size:16px; font-weight: 500;">Weight</th>
						<th style = "font-size:16px; font-weight: 500;">Length</th>
						<th style = "font-size:16px; font-weight: 500;">Width</th>
						<th style = "font-size:16px; font-weight: 500;">Height</th>
						<th style = "font-size:16px; font-weight: 500;">Products ( Name x Quantity )</th>
					</tr>


					<?php

					if(!empty($packageDetailForTheshipment))
					{

						echo '<tr>';

						if (!empty($packageBoxName)) {
							echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>".$packageBoxName."</td>";
						}

						foreach($packageDetailForTheshipment as $dimentionKey => $dimentionValue)
						{
							if( empty($dimentionValue) ) {
								$dimentionValue = 0;
							}

							if( $dimentionKey == 'Weight' ) {
								 $unit = 'KG';
								 echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>".$dimentionValue." ".$unit."</td>";
							}else{
								$unit = 'CM';
							

							echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>".$dimentionValue." ".$unit."</td>";
						}
					}

						$products_in_package 	= null;						

						if( !empty($package_products) ) {

							foreach( $package_products as $product_data) {

								$product 			= $product_data[0];
								$product_id 		= $product->get_id();
								$product_name 		= $product->get_name();
								$product_quantity 	= $product_data[1];

								if( ! empty($products_in_package) ) {

									$next_product_in_package = '<a style ="text-decoration:none;" href = "'.admin_url("post.php?post=$product_id&action=edit").'" >'.$product_name.'</a> x '.$product_quantity;
									$products_in_package = $products_in_package.', '.$next_product_in_package;
								}
								else {
									$products_in_package = '<a style ="text-decoration:none;" href = "'.admin_url("post.php?post=$product_id&action=edit").'" >'.$product_name.'</a> x '.$product_quantity;
								}
							}

							echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>".$products_in_package."</td>";
						}else{
							echo "<td></td>";
						}

						echo '</tr>';
					}

				echo '</table><br/>';
					
				if( !empty($service_name) ) {

					echo "<li><b>Shipping Service:</b> $service_name</li>";
				}

				echo '<li><b>Shipment Id:</b> #'.$shipmentId;

				if((is_array($shipment_void_ids) && in_array($shipmentId,$shipment_void_ids))){
					
					$shipment_void_ids = get_post_meta($order->id, 'wf_woo_canadapost_shipment_void', false);
					$refund_id = get_post_meta( $order->id, 'wf_woo_canadapost_shipment_refund_id_'.$shipmentId, true );
					if( !empty($refund_id) ){
						echo "<br> This shipment is <b>cancelled</b> and requested to refund.";
						echo "<br> <strong>Refund refference id:</strong> $refund_id";
					}
					else
						echo "<br> This shipment is <b>terminated</b>.";
				}

				echo '<br/><br/>';			

				$shipping_label = get_post_meta($post->ID, 'wf_woo_canadapost_shippingLabel_'.$shipmentId, true);
				$shipping_label_accept = get_post_meta($post->ID, 'wf_woo_canadapost_shippingLabel_accept_'.$shipmentId, true);
				if(!empty($shipping_label)){
					$download_url = admin_url( '/post.php?wf_canadapost_viewlabel='.base64_encode($shipmentId.'|'.$shipping_label.'|'.$shipping_label_accept.'|'.$post->ID) );?>
					<a class="button button-primary tips" href="<?php echo $download_url; ?>" data-tip="<?php _e('Print Label', 'wf-shipping-canada-post'); ?>"><?php _e('Print Label', 'wf-shipping-canada-post'); ?></a>
					<?php 
				}

				$commercial_label = get_post_meta($post->ID, 'wf_woo_canadapost_commercial_Label_'.$shipmentId, true);
				if(!empty($commercial_label)){
					$commercial_url = admin_url('/post.php?wf_canadapost_viewlabel='.base64_encode($shipmentId.'|'.$commercial_label.'|'.$shipping_label_accept.'|'.$post->ID));?>
					<a class="button button-primary tips" href="<?php echo $commercial_url; ?>" data-tip="<?php _e('Commercial Invoice', 'wf-shipping-canada-post'); ?>"><?php _e('Commercial Invoice', 'wf-shipping-canada-post'); ?></a>
					<?php 
				}
				
				if(empty($manifestArtifactLinkList) && empty($manifestLink) && (!is_array($shipment_void_ids) || !in_array($shipmentId,$shipment_void_ids))){
					if( $this->serviceType == 'contract' ){
						$void_shipment_link = admin_url('/post.php?wf_canadapost_void_shipment=' . base64_encode($shipmentId.'||'.$post->ID));
						?>
						<a class="button tips" href="<?php echo $void_shipment_link; ?>" data-tip="<?php _e('Void Shipment', 'wf-shipping-canada-post'); ?>"><?php _e('Void Shipment', 'wf-shipping-canada-post'); ?></a>
						<?php
					}
					else{
						$refund_link = get_post_meta($post->ID, 'wf_woo_canadapost_refund_link_'.$shipmentId, true);
						$refund_shipment_link = admin_url('/post.php?wf_canadapost_refund_shipment=' . base64_encode($shipmentId.'||'.$refund_link.'||'.$post->ID));?>
						<a class="button tips" href="<?php echo $refund_shipment_link; ?>" data-tip="<?php _e('Request refund Shipment', 'wf-shipping-canada-post'); ?>"><?php _e('Refund Shipment', 'wf-shipping-canada-post'); ?></a><?php
					}
				}

					if( $multiship == 'yes' ) {

						$shipping_address = apply_filters( 'ph_canada_post_filter_multiple_address', $order->get_address('shipping'), $order->id, $package_key );

						if( !empty($shipping_address) ) {

							update_post_meta( $order->id, 'ph_canada_post_multiple_shipping_address_'.$shipmentId, $shipping_address );

							$shipping_country = $shipping_address['country'];
						}
					}

					// Return Shipment Only Allowed for Canada
					if( $shipping_country == 'CA' ) {

						// Return Shipment Button
						$return_shipment_label_artifact = get_post_meta( $post->ID, 'ph_canadapost_return_shippingLabel_artifact_'.$shipmentId, true );
						if( empty($return_shipment_label_artifact) ) {
							$create_return_shipment_link = admin_url('/post.php?ph_canadapost_create_return_shipment=' . base64_encode($shipmentId.'||'.$post->ID) );
							?>
							<a class="button button-primary tips" href="<?php echo $create_return_shipment_link; ?>" data-tip="<?php _e('Create Return Shipment', 'wf-shipping-canada-post'); ?>"><?php _e('Create Return Shipment', 'wf-shipping-canada-post'); ?></a>
							<?php
						}else{
							$return_shipment_label_artifact_link = admin_url('/post.php?ph_canadapost_print_return_shipment=' . base64_encode($shipmentId.'||'.$return_shipment_label_artifact.'||'.$post->ID));
							?>
							<a class="button tips" href="<?php echo $return_shipment_label_artifact_link; ?>" data-tip="<?php _e('Print Return Label', 'wf-shipping-canada-post'); ?>"><?php _e('Print Return Label', 'wf-shipping-canada-post'); ?></a>
							<?php
						}
					}
								
				echo '<hr style="border-color:#3f9dbc; margin:15px 0;"></li>';
			} ?>		
			<?php 

			if((empty($manifestArtifactLinkList) || empty($manifestLink)) && count($shipmentIds) == count($shipment_void_ids)) {
				$clear_history_link = admin_url('/post.php?wf_clear_history=' . base64_encode($post->ID));?>				
				<a class="button button-primary tips" href="<?php echo $clear_history_link; ?>" data-tip="<?php _e('Clear History', 'wf-shipping-canada-post'); ?>"><?php _e('Clear History', 'wf-shipping-canada-post'); ?></a>
				<?php 
			}	
			elseif( $this->serviceType == 'contract' )
			{
				if( !empty($manifestArtifactLinkList) ) { 
					$i=0;
					foreach($manifestArtifactLinkList as $manifestArtifactLink)
					{
						$manifestArtifactdownloadLink = admin_url('/post.php?wf_canadapost_viewmanifest=' . base64_encode($manifestArtifactLink.'||'.$manifestArtifactAcceptList[$i].'||'.$post->ID));?>
					<li>
						<a class="button button-primary tips" href="<?php echo $manifestArtifactdownloadLink; ?>" data-tip="<?php _e('Print Manifest', 'wf-shipping-canada-post'); ?>"><?php _e('Print Manifest', 'wf-shipping-canada-post'); ?></a>
					</li>	
					<?php 
						$i++;
					}
					?>
					<li style="margin-top: 20px">
						Or, visit Manifest Dashboard to print manifest for all the orders&nbsp;&nbsp;
						<?php $dashboard_url 		= admin_url( '/admin.php?page=ph_canada_post' );?>
						<a href="<?php echo $dashboard_url; ?>"  target="_blank"><b>Click here</b></a>
					</li>
					<?php
				} 
				elseif ( !empty($manifestLink)  ) { ?>
					<li><a class="button tips" href="<?php echo $manifestLink_url; ?>" data-tip="<?php _e('Fetch Manifest', 'wf-shipping-canada-post'); ?>"><?php _e('Fetch Manifest', 'wf-shipping-canada-post'); ?></a></li>
					<?php 
				} 
				else { ?>
					<li><a class="button button-primary tips transmit-button" href="<?php echo $transmit_url; ?>" data-tip="<?php _e('Transmit Shipment', 'wf-shipping-canada-post'); ?>"><?php _e('Transmit Shipment', 'wf-shipping-canada-post'); ?></a></li>
					<?php 
				}
			}

			if ( $this->serviceType == 'contract' && !empty($manifestLink) && !empty($manifestArtifactLinkList) && count($manifestArtifactLinkList) != count($manifestLink)) { ?>
				<li><a class="button tips" href="<?php echo $manifestLink_url; ?>" data-tip="<?php _e('Fetch Manifest', 'wf-shipping-canada-post'); ?>"><?php _e('Fetch Manifest', 'wf-shipping-canada-post'); ?></a></li>
				<?php 
			}
						
		} else {			 
			$generate_url = admin_url('/post.php?wf_canadapost_createshipment='.$post->ID);

			$stored_packages 	= get_post_meta( $order->id, '_ph_canada_post_stored_packages', true );
			$enabled_options    = get_post_meta( $order->id, '_ph_canada_post_enabled_options', true );
			$weight_unit 		= strtoupper( $this->storeWtUnit );
			$dimension_unit 	= strtoupper( $this->storeDimUnit );

			if( ! empty($stored_packages) ) {

				echo '<li>';

					echo '<h4>'.__( 'Package(s)' , 'wf-shipping-canada-post').': </h4>';

					echo "<p><a class='button' href='javascript:void(0)'>+</a> To add more package(s) to the shipment. <a class='button' href='javascript:void(0)'>-</a> To remove package(s) from the shipment.</p>";

					echo '<div style="overflow: scroll; padding: 0 10px 15px 0;">';

					echo '<table id="ph_canada_post_package_list" class="ph-canada-post-shipment-package-meta-table woocommerce_order_items">';

						echo '<tr style="line-height: 2;">';

							if (isset($stored_packages[0]) && isset($stored_packages[0]['box-name'])) {
								echo '<th id="ph_canada_post_manual_box_name" class="ph_canada_post_package_box_name">'.__('Box Name', 'wf-shipping-canada-post').'</th>';
							}

							echo '<th>'.__('Weight', 'wf-shipping-canada-post').'('.$weight_unit.')</th>';
							
							echo '<th style="text-align:center;" colspan="3" scope="colgroup"">';
								echo __('Dimensions', 'wf-shipping-canada-post').'('.$dimension_unit.')';
								echo '<img class="help_tip" style="float:none;" data-tip="'.__( 'Largest dimension will be taken as length of the package.', 'wf-shipping-canada-post' ).'" src="'.WC()->plugin_url().'/assets/images/help.png" height="16" width="16" />';
							echo '</th>';
							//TODO PDS-243
							echo '<th style="width: 11%">';
                                echo __('Coverage (', 'wf-shipping-canada-post').get_woocommerce_currency().__(')', 'wf-shipping-canada-post');
                                echo '<img class="help_tip" style="float:none;" data-tip="'.__( 'Please  enter coverage value in Store Currency ', 'wf-shipping-canada-post' ).'" src="'.WC()->plugin_url().'/assets/images/help.png" height="16" width="15" />';
                            echo '</th>';
							
							echo '<th style="width: 10% !important; padding: 0px 0px 0px 14px;">';
								echo __('Products', 'wf-shipping-canada-post');
							echo '</th>';

							echo '<th style="width: 25%">';
								echo __('Service Name', 'wf-shipping-canada-post');
							echo '</th>';

							echo '<th style="width: 10% !important">';
								echo __('Actions', 'wf-shipping-canada-post');
							echo '</th>';

						echo '</tr>';

						$ph_cp_stored_packages 	= array();
						$ph_cp_all_products 	= array();
						$proofOfAge				= [];

						foreach ($stored_packages as $stored_package_key => $stored_package) {

							$ph_cp_stored_packages[$stored_package_key] = [];

							if( isset($stored_package['Package_request'][2]) && !empty($stored_package['Package_request'][2])) {

								foreach ($stored_package['Package_request'][2] as $key => $product) {
									
									$product_obj 	= $product[0];
									$product_qty 	= $product[1];
									$product_id 	= $product_obj->id;

									// Get parent ID in case of variable product
									$parentId = $product_obj->get_parent_id();
									$pid = ! empty($parentId) ? $parentId : $product_id;

									$proofOfAge[] 	= get_post_meta( $pid, '_xa_canada_post_age_of_proof', true );


									// Multipart addon compatibility
									$custom_pid = explode("-", $product_id);
									$custom_pid = $custom_pid[0];
									
									if( isset($ph_cp_stored_packages[$stored_package_key][$product_id])) {

										$ph_cp_stored_packages[$stored_package_key][$product_id]['quantity'] += $product_qty;

									} else {

										// Multipart addon compatibility
										$ph_multipart_addon = get_post_meta( $custom_pid, '_ph_canada_post_multi_part_product', true );

										if( $ph_multipart_addon ) {

											$custom_name = $product_obj->get_name();
											$custom_name = $custom_name.'-'.$product_id;
										}

										$ph_cp_stored_packages[$stored_package_key][$product_id] = array(

											'productId'		=> $product_obj->id,
											'productName'	=> isset($custom_name) ? $custom_name : $product_obj->get_name(),
											'quantity'		=> $product_qty,
										);

										$ph_cp_all_products[$product_id] = [];
										$ph_cp_all_products[$product_id] = array(

											'productId'		=> $product_obj->id,
											'productName'	=> isset($custom_name) ? $custom_name : $product_obj->get_name(),
											'quantity'		=> 0,
										);

									}
									
								}
							}
						}

						if( $this->wf_debug ) {

							$this->admin_diagnostic_report('-------------------- Localized Stored Packages #'.$order->id.' --------------------');
							$this->admin_diagnostic_report( print_r($ph_cp_stored_packages, 1) );
							$this->admin_diagnostic_report('-------------------- Localized All Products List #'.$order->id.' --------------------');
							$this->admin_diagnostic_report( print_r($ph_cp_all_products, 1) );
						}

						$tempname = null;

						if($this->enable_manual_packages && !empty($this->manual_packages)) {
							?>

							<div style="margin-bottom: 1em;">

								<?php

								foreach ($this->manual_packages as $manual_package_key => $manual_package) {

									if (empty($manual_package['name']) || !isset($manual_package['name'])) {

										$index 					= $manual_package_key+1;
										$manual_package['name']	= 'Template'.' '.$index;
										$tempname 				= $manual_package['name'];
										$this->manual_packages[$manual_package_key]['name'] = $tempname;
									}

									?>

									<a class="button package_action_button ph_canadapost_package_template" data-id="<?php echo $manual_package_key; ?>"><?php _e($manual_package['name'], 'wf-shipping-canada-post'); ?></a>
									<?php
								}
								?>
							</div >

							<?php
						}

						wp_localize_script('ph-cp-package-admin', 'ph_cp_stored_packages', array( 'storedPackage' =>$ph_cp_stored_packages, 'allProducts' => $ph_cp_all_products, 'packageEncryption' => $this->package_encryption,'manual_package'=>$this->manual_packages,'temp'=>$tempname, ) );
						wp_enqueue_script( 'ph-cp-package-admin', plugins_url( '/resources/js/ph-package-admin.js', __FILE__ ), array( 'jquery' ) );

						foreach ($stored_packages as $stored_package_key => $stored_package) {

							$multiship = get_post_meta( $order->id, '_multiple_shipping', true);

							if( $multiship == 'yes' ) {

								$selected_sevice = $this->wf_get_shipping_service( $order, false, $stored_package_key );
							}
							
							$package_items = isset($stored_package['Package_request'][2]) ? $stored_package['Package_request'][2] : array();

							$dimensions	= $this->get_dimension_from_package($stored_package);
							 //PDS-123
							 $package_coverage=  isset($stored_package['Coverage']) ? $stored_package['Coverage']: 0;

							if (is_array($dimensions)) {
								?>
								<tr>
									<?php

									if (isset($stored_package['box-name'])) {

										$box_name 	= !empty($stored_package['box-name']) ? $stored_package['box-name'] : 'Manual Box';
										
										?>

										<td><input type="text" id="phCanadaPostManualBoxName_<?php echo $stored_package_key; ?>" class="ph_canada_post_package_box_name" size="10" value="<?php echo $box_name;?>" readonly /></td>

									<?php } ?>

									<td><input type="text" id="phCanadaPostPackageWeight_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_weight" size="5" value="<?php echo $dimensions['Weight'];?>" /></td>	 
									<td><input type="text" id="phCanadaPostPackageLength_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_length" size="3" value="<?php echo $dimensions['Length'];?>" /></td>
									<td><input type="text" id="phCanadaPostPackageWidth_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_width" size="3" value="<?php echo $dimensions['Width'];?>" /></td>
									<td><input type="text" id="phCanadaPostPackageHeight_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_height" size="3" value="<?php echo $dimensions['Height'];?>" /></td>
									<td><input type="text" id="phCanadaPostPackageCoverage_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_coverage" size="3" value="<?php echo $package_coverage;?>" /></td>

									<td>
											<a href="javascript:void(0)" class="button package_product" data-id="<?php echo $stored_package_key; ?>"><?php _e( 'Products', 'wf-shipping-canada-post' ); ?></a>
									</td>

									<td>
										<select class="select ph_canadapost_package_service" id="phCanadaPostPackageService_<?php echo $stored_package_key; ?>" style="width: 50%"> 

											<?php 

											foreach ($this->custom_services as $service_code => $service) {

												$service_name  = !empty($service['name']) ? $service_code .' - '.$service['name'] : $service_code .' - '. $this->services[$service_code];

												if($service['enabled'] == true && $this->wf_is_service_valid_for_country($order,$service_code,$stored_package_key) == true) {
													echo '<option value="'.$service_code.'" ' . selected($selected_sevice,$service_code) . ' >'.$service_name.'</option>';
												}
											}

											?>									

										</select>
									</td>

									<td style="text-align: center;display: flex;">
										<a class="button package_action_button ph_canadapost_package_line_add"><b>+</b></a>
										<a class="button package_action_button ph_canadapost_package_line_remove" data-id="<?php echo $stored_package_key; ?>"><b>-</b></a>
									</td>

								</tr>
								<?php

							}
						}

					echo '</table>';

					echo '</div>';

				echo '</li>';

				?>
				
				<li><a class="button tips ph_canada_post_generate_packages" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages='.base64_encode($post->ID) ); ?>" data-tip="<?php _e( 'Re-generate all the Packages', 'wf-shipping-canada-post' ); ?>"><?php _e( '<b>Re-generate Package(s)</b>', 'wf-shipping-canada-post' ); ?></a><li/>
				<?php

				// Display the Rates on Backend
				$calculated_rates = get_post_meta( $post->ID, 'ph_canada_post_generate_packages_rates_response', true );

				$this->display_rates_on_admin_order_page( $post->ID, $calculated_rates );

				$sign = "";
				$pa18 = "";
				$pa19 = "";
				$cod  = "";
				$cov  = "";
				$hfp  = "";
				$dns  = "";

				if ( !empty($this->options) && is_array($this->options) ) {

					if ( in_array('SO', $this->options) ) {
						$sign = "checked";
					}

					if ( in_array('PA18', $this->options) ) {
						$pa18 = "checked";
					}

					if ( in_array('PA19', $this->options) ) {
						$pa18 = "";
						$pa19 = "checked";
					}

					if ( in_array('COV', $this->options) ) {
						$cov = "checked";
					}
					if ( in_array('HFP', $this->options) ) {
						
						$hfp = "checked";
					}
					if ( in_array('DNS', $this->options) ) {
					
						$dns = "checked";
					}


					if ( in_array('COD', $this->options) ) {

						$cod = "checked";
					}

					$order_payment_method 	= get_post_meta( $post->ID, '_payment_method', true );

					if ( empty($cod) && $order_payment_method == 'cod' ) {

						$cod = "checked";
					}
				}

				//Checking if options are modified from edit order page
				if( !empty($enabled_options) && is_array($enabled_options) )
				{						
					if( in_array( 'sign', $enabled_options ) && $enabled_options['sign'] ){
						$sign = "checked";
					}
					else{
						$sign = "";
					}

					if( in_array( 'pa18', $enabled_options ) && $enabled_options['pa18'] ){
						$pa18 = "checked";
					}
					else{
						$pa18 = "";
					}

					if( in_array( 'pa19', $enabled_options ) && $enabled_options['pa19'] ){
						$pa19 = "checked";
					}
					else{
						$pa19 = "";
					}

					if( in_array( 'cod', $enabled_options ) && $enabled_options['cod'] ){
						$cod = "checked";
					}
					else{
						$cod = "";
					}

					if( in_array( 'cov', $enabled_options ) && $enabled_options['cov'] ){
						$cov = "checked";
					}
					else{
						$cov = "";
					}

					if( in_array( 'hfp', $enabled_options ) && $enabled_options['hfp'] ){
						$hfp = "checked";
					}
					else{
						$hfp = "";
					}

					if( in_array( 'dns', $enabled_options ) && $enabled_options['dns'] ){
						$dns = "checked";
					}
					else{
						$dns = "";
					}
				}

				// Enable Proof of Age along with Signature if its setup in product level settings
				if( !empty( $proofOfAge ) && ( in_array( 'PA18', $proofOfAge ) || in_array( 'PA19', $proofOfAge ) ) ) {
					$pa19 = in_array( 'PA19', $proofOfAge ) ? 'checked' : '';
					$pa18 = ( in_array( 'PA18', $proofOfAge ) && $pa19 != 'checked' ) ? 'checked' : '';
					$sign = 'checked';
				}
				
				?>

				<!-- Button to Calculate Shipping Cost on Order Page -->
				<li><a class="button tips ph_canada_post_generate_packages_rates" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages_rates='.base64_encode($post->ID) ); ?>" data-tip="<?php _e( 'Calculate Shipping Cost.', 'wf-shipping-canada-post' ); ?>"><b><?php _e( 'Calculate Shipping Cost', 'wf-shipping-canada-post' ); ?></b></a></li>

				<br/>
				<li>
					<label for="ph_canadapost_cov">
						<input type="checkbox" style="" id="ph_canadapost_cov" <?php echo $cov; ?> name="ph_canadapost_cov" class="">
						<?php _e( 'Coverage', 'wf-shipping-canada-post' ); ?>
					</label>
				</li>
				<?php if( !empty($shipping_country) && $shipping_country == 'CA' ) { ?>
					<li>
						<label for="ph_canadapost_cod">
							<input type="checkbox" style="" id="ph_canadapost_cod" <?php echo $cod; ?> name="ph_canadapost_cod" class="">
							<?php _e( 'Collect on Delivery(COD)', 'wf-shipping-canada-post' ); ?>
						</label>
					</li>
				<?php } ?>
				<li>
					<label for="ph_canadapost_sign">
						<input type="checkbox" style="" id="ph_canadapost_sign" <?php echo $sign; ?> name="ph_canadapost_sign" class="">
						<?php _e( 'Signature', 'wf-shipping-canada-post' ); ?>
					</label>
				</li>
				<?php if( !empty($shipping_country) && $shipping_country == 'CA' ) { ?>
					<li>
						<label for="ph_canadapost_18_proof">
							<input type="checkbox" style="" id="ph_canadapost_18_proof" <?php echo $pa18; ?> name="ph_canadapost_18_proof" class="">
							<?php _e( 'Proof of Age Required - 18 years(PA18)', 'wf-shipping-canada-post' ); ?>
						</label>
					</li>
					<li>
						<label for="ph_canadapost_19_proof">
							<input type="checkbox" style="" id="ph_canadapost_19_proof" <?php echo $pa19; ?> name="ph_canadapost_19_proof" class="">
							<?php _e( 'Proof of Age Required - 19 years(PA19)', 'wf-shipping-canada-post' ); ?>
						</label>
					</li>
					<li>
						<label for="ph_canadapost_dns">
							<input type="checkbox" style="" id="ph_canadapost_dns" <?php echo $dns; ?> name="ph_canadapost_dns" class="">
							<?php _e( 'Do not safe drop(DNS)', 'wf-shipping-canada-post' ); ?>
						</label>
					</li>
					<li>
						<label for="ph_canadapost_hfp">
							<input type="checkbox" style="" id="ph_canadapost_hfp" <?php echo $hfp; ?> name="ph_canadapost_hfp" class="">
							<?php _e( 'Card for pickup(HFP)', 'wf-shipping-canada-post' ); ?>
						</label>
					</li>
				<?php } ?>
				<br/>
				<li><a class="button button-primary tips onclickdisable canadapost_create_shipment" href="<?php echo $generate_url; ?>" data-tip="<?php _e('Create Shipment', 'wf-shipping-canada-post'); ?>"><?php _e('Create Shipment', 'wf-shipping-canada-post'); ?></a></li>
				<?php
			} else {
				?>
				<a class="button tips ph_canada_post_generate_packages" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages='.base64_encode($post->ID) ); ?>" data-tip="<?php _e( 'Generate All The Packages', 'wf-shipping-canada-post' ); ?>"><?php _e( '<b>Generate Package(s)</b>', 'wf-shipping-canada-post' ); ?></a><li/>
				<?php
			}

			?>

			<script type="text/javascript">

				jQuery(document).ready(function() {

					var dataId 	= 1000;

					jQuery(document).on('click','.ph_canadapost_package_line_add',function() {

						var new_row  = '<tr>';
						dataId 		+= 1;

						console.log( jQuery('#ph_canada_post_package_list .ph_canada_post_package_box_name').length );

						if( jQuery('#ph_canada_post_package_list .ph_canada_post_package_box_name').length > 0 )
						{
							new_row 	+= '<td><input type="text" id="phCanadaPostManualBoxName_'+dataId+'" class="ph_canada_post_package_box_name" size="10" value="Manual Box" readonly /></td>';
						}
						new_row 	+= '<td><input type="text" id="phCanadaPostPackageWeight_'+dataId+'" class="ph_canadapost_package_weight" size="5" value="0"></td>';
						new_row 	+= '<td><input type="text" id="phCanadaPostPackageLength_'+dataId+'" class="ph_canadapost_package_length" size="3" value="0"></td>';								
						new_row 	+= '<td><input type="text" id="phCanadaPostPackageWidth_'+dataId+'" class="ph_canadapost_package_width" size="3" value="0"></td>';
						new_row 	+= '<td><input type="text" id="phCanadaPostPackageHeight_'+dataId+'" class="ph_canadapost_package_height" size="3" value="0"></td>';
						new_row 	+= '<td><input type="text" id="phCanadaPostPackageCoverage_'+dataId+'" class="ph_canadapost_package_coverage" size="3" value="0"></td>';
						new_row 	+= '<td><a class="button package_product" href="javascript:void(0)" data-id="'+dataId+'">Products</td>';
						new_row 	+= '<td>';
						new_row 	+= '<select class="select ph_canadapost_package_service" id="phCanadaPostPackageService_'+dataId+'">';

						<?php 						
						foreach ($this->custom_services as $service_code => $service) {

							$service_name  = !empty($service['name']) ? $service_code .' - '.$service['name'] : $service_code .' - '. $this->services[$service_code];

							if($service['enabled'] == true && $this->wf_is_service_valid_for_country($order,$service_code) == true) {

								?>
								new_row 	+= '<option value="<?php echo $service_code;?>"><?php echo $service_name;?></option>';
								<?php
							}	
						} ?>

						new_row 	+= '</select>';
						new_row 	+= '</td>';
						new_row 	+= '<td style="text-align: center; display: flex;"><a class="button package_action_button ph_canadapost_package_line_add"><b>+</b></a>';
						new_row 	+= '<a class="button package_action_button ph_canadapost_package_line_remove" data-id="'+dataId+'"><b>-</b></a></td>';
						new_row 	+= '</tr>';

						jQuery(this).closest('tr').after(new_row);

						jQuery('.ph_no_package_message').remove();

						jQuery(".ph_canada_post_generate_packages_rates").attr("disabled", false);
						jQuery(".canadapost_create_shipment").attr("disabled", false);

					});
				});
			</script>

			<?php
		}
		echo '</ul>';
	}

	/**
	 * Display the rates on Admin Order Page.
	 * @param $order_id integer Order Id.
	 * @param $calculated_rates array Array of Calculated rates.
	 */
	public function display_rates_on_admin_order_page( $order_id, $calculated_rates = array() ) {

		echo '<li>';

			echo '<hr style="margin-top:15px"/>';

			echo '<h4> Rate(s): </h4>';

			echo "<p>Click on Calculate Shipping Cost to get shipping rates for the packages generated.<br/>If the shipping rates are not displayed, you can check the logs here <i>(WooCommerce -> Status -> Logs -> PluginHive-Canada-Post-Order-Rate-Log)</i>.</p>";

			echo '<table id="ph_canadapost_service_select" class="ph-canada-post-shipment-package-table">';

				echo '<tr>';
					echo '<th style="width: 15%;">Select Service</th>';
					echo '<th>'.__('Service Name', 'wf-shipping-canada-post').'</th>';

					if( $this->show_est_delivery ) echo '<th>'.__('Delivery Time', 'wf-shipping-canada-post').' </th>';
					echo '<th>'.__('Cost (', 'wf-shipping-canada-post').get_woocommerce_currency_symbol().__(')', 'wf-shipping-canada-post').' </th>';
				echo '</tr>';

				echo '<tr>';
					echo "<td><input name='ph_canadapost_service_choosing_radio' class='ph_canadapost_service_choosing_radio' value='ph_canadapost_individual_service' type='radio' checked='true'></td>";

					if( $this->show_est_delivery ) {
						echo "<td colspan='3'><b>Choose Shipping Methods</b> - Select Canada Post Service for every Package.</td>";
					} else {
						echo "<td colspan='2'><b>Choose Shipping Methods</b> - Select Canada Post Service for every Package.</td>";
					}
		
				echo "</tr>";

				if( !empty($calculated_rates) ) {

					foreach( $calculated_rates as $key => $rates ) {
                        
                        $order_object 			= wc_get_order($order_id);
						$canadapost_service 	= explode( ':', $rates['id']);
						$shipping_cost 			= wf_convert_rate( $rates['cost'], $this->conversion_rate );
						$shipping_cost 			= apply_filters( 'ph_canadapost_change_currency_to_order_currency', $shipping_cost, $order_object );

						echo '<tr>';
							echo "<td><input name='ph_canadapost_service_choosing_radio' class='ph_canadapost_service_choosing_radio' value='".end($canadapost_service)."' type='radio' ></td>";
							echo "<td>".$rates['label']."</td>";

							if ( $this->show_est_delivery ) {

								if ( isset($rates['meta_data']['Est. Delivery']) ) {
									echo "<td>".$rates['meta_data']['Est. Delivery']."</td>";
								} else {
									echo "<td></td>";
								}

							}
							echo "<td>".$shipping_cost."</td>";
						echo "</tr>";
					}
				}
			echo '</table>';
		echo '</li>';
	}

	/**
	 * Get dimension from packages.
	 */
	public function get_dimension_from_package($package){
		$dimensions	=	array(
			'Length'	=>	'',
			'Width'		=>	'',
			'Height'	=>	'',
			'Weight'	=>	'',
		);
		
		if(!is_array($package)){ // Package is not valid
			return $dimensions;
		}
		if(isset($package['Dimensions'])){
			// To Convert to Store Unit - Package Display
			$dimensions['Length']	=	round( wc_get_dimension( $package['Dimensions']['Length'], $this->storeDimUnit, 'cm' ), 4 );
			$dimensions['Width']	=	round( wc_get_dimension( $package['Dimensions']['Width'], $this->storeDimUnit, 'cm' ), 4 );
			$dimensions['Height']	=	round( wc_get_dimension( $package['Dimensions']['Height'], $this->storeDimUnit, 'cm' ), 4 );
		}
		
		// To Convert to Store Unit - Package Display
		$dimensions['Weight']	=	round( wc_get_weight( $package['Weight']['Value'], $this->storeWtUnit, 'kg' ), 4 );

		return $dimensions;
	}
	
	private function wf_get_parcel_details($package){
		$weight = $this->wf_get_string_between($package,'<weight>','</weight>');
		$height = $this->wf_get_string_between($package,'<height>','</height>');
		$width = $this->wf_get_string_between($package,'<width>','</width>');
		$length = $this->wf_get_string_between($package,'<length>','</length>');
		return array( 'Weight' => $weight, 'Length' => $length, 'Width' => $width, 'Height' => $height );
	}
	
	private function wf_get_string_between($string, $start, $end){
		$string = " ".$string;
		$ini = strpos($string,$start);
		if ($ini == 0) return "";
		$ini += strlen($start);   
		$len = strpos($string,$end,$ini) - $ini;
		return substr($string,$ini,$len);
	}
	
	private function wf_debug( $message, $type = 'notice' ) {
		if ( $this->wf_debug ) {
			echo($message);		
		}
	}

	public function admin_diagnostic_report( $data ) {
	
		if( function_exists("wc_get_logger") ) {

			$log = wc_get_logger();
			$log->debug( ($data).PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Error-Debug-Log'));
		}
	}

	/**
	 * Calculate rates on Order Page
	 */
	public function ph_canada_post_generate_packages_rates() {

		$post_id			= base64_decode($_GET['ph_canada_post_generate_packages_rates']);
		$order 				= wc_get_order($post_id);

		$package = $this->get_package_from_order($order);

		if( ! empty($package['contents']) ) {
			if( ! class_exists('wf_shipping_canada_post') ) {
				require_once 'class-wf-shipping-canada-post.php';
			}
			$wf_shipping_canada_post_obj	= new wf_shipping_canada_post();

			if( $this->package_encryption ) {

				$packages		= isset($_GET['packages']) ? base64_decode($_GET['packages']) : array();
			} else {

				$packages		= isset($_GET['packages']) ? json_decode(stripslashes($_GET['packages'])) : array();
				$packages 		= json_encode($packages);
			}
			
			// Convert into Array
			$packages		= json_decode($packages, TRUE);

			if( $this->wf_debug ) {

				$this->admin_diagnostic_report('-------------------- Manual Packages for Rate Request --------------------');
				$this->admin_diagnostic_report( print_r($packages, 1) );
			}

			$package_requests = $this->ph_manual_package_generation_for_rate( $post_id, $packages );

			$found_rates 					= $wf_shipping_canada_post_obj->calculate_canadapost_shipping_rates($package, $package_requests);

			// Update the found rates in order meta to display further.
			update_post_meta( $post_id, 'ph_canada_post_generate_packages_rates_response', $found_rates );
		}
		else{
			WC_Admin_Meta_Boxes::add_error( __( "Canada Post - No Shippable product found.", 'wf-shipping-canada-post' ) );
		}
		// If no headers sent then redirect back to the order page
		if( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit#wfCanadaPost_metabox') );
			exit;
		}
	}

	public function ph_manual_package_generation_for_rate( $post_id, $packages ) {

		$package_to_store 	= array();
		$return_package 	= array();

		if( !empty($post_id) && !empty($packages) ) {

			$order 				= wc_get_order( $post_id );
			$destinationCountry = $order->get_shipping_country();

			foreach ($packages as $package_key => $package_data) {
				
				$parcel 			= array();
				$product_array 		= array();
				$package_price 		= 0;

				$current_weight 	= $package_data['weight'];
				$current_length 	= !empty($package_data['length']) ? $package_data['length'] : null;
				$current_width 		= !empty($package_data['width']) ? $package_data['width'] : null;
				$current_height 	= !empty($package_data['height']) ? $package_data['height'] : null;
				$current_box_name 	= ( isset( $package_data['boxName'] ) && !empty($package_data['boxName']) ) ? $package_data['boxName'] : null;
                //PDS-243
				$current_coverage   =( isset( $package_data['coverage_value'] ) && !empty($package_data['coverage_value']) ) ? $package_data['coverage_value'] : 0;
				$addOptions			= isset( $package_data['addOptions'] ) && !empty($package_data['addOptions']) ? $package_data['addOptions'] : array();
				update_post_meta( $post_id, '_ph_canada_post_enabled_options', $addOptions );
				
				if($current_coverage > 0)
				{
				  $current_coverage = round($current_coverage,2);
				}
				if( $current_weight == 0 ) {
					$current_weight = 0.001;
				}

				// To Convert to KG - Rate Request
				$current_weight	=	wc_get_weight( $current_weight, 'kg', $this->storeWtUnit );

				$package_request 	 =	'<parcel-characteristics>' . "\n";
				$package_request 	.=	'	<weight>' . round( $current_weight, self::ROUND_PROD_WEIGHT_DECIMAL_POINT ) . '</weight>' . "\n";

				if( !empty($current_length) && !empty($current_width) && !empty($current_height) ) {

					// To Convert to CM - Rate Request
					$current_length	= wc_get_dimension( $current_length, 'cm', $this->storeDimUnit );
					$current_width	= wc_get_dimension( $current_width, 'cm', $this->storeDimUnit );
					$current_height	= wc_get_dimension( $current_height, 'cm', $this->storeDimUnit );

					$dimensions = array( $current_length, $current_width, $current_height );
					
					sort( $dimensions );

					$package_request .= '	<dimensions>' . "\n";
					$package_request .= '		<height>' . round( $dimensions[0], 1 ) . '</height>' . "\n";
					$package_request .= '		<width>' . round( $dimensions[1], 1 ) . '</width>' . "\n";
					$package_request .= '		<length>' . round( $dimensions[2], 1 ) . '</length>' . "\n";
					$package_request .= '	</dimensions>' . "\n";
				}
				
				$package_request 	.=	'</parcel-characteristics>' . "\n";				

				foreach ($package_data['products'] as $product_id => $product_data) {

					if( empty($product_data['quantity']) ) {
						continue;
					}

					// Multipart addon compatibility
					$custom_pid = $product_id;
					$product_id = explode("-", $product_id);
					$product_id = $product_id[0];

					$ph_multipart_addon = get_post_meta( $product_id, '_ph_canada_post_multi_part_product', true );

					if( $ph_multipart_addon ) {
						$values = array();
						
						if( !class_exists('wf_product') ){
							include_once('class-wf-legacy.php');
						}

						$values['data'] = new wf_product($product_id);
						$additional_products = apply_filters( 'ph_canada_post_alter_products_list', array( $values ) );

						foreach ($additional_products as $key => $additional_product) {

							if ( $additional_product['data']->id === $custom_pid) {
								$product_obj = $additional_product['data'];
								break;
							}
						}

						$product 		= $product_obj;
						$product_price 	= $product->get_price();
						$product_array[$custom_pid][] = $product;
						$product_array[$custom_pid][] = $product_data['quantity'];
						$ph_multipart_addon_count 		= get_post_meta( $product_id, '_ph_canada_post_multi_part_addon_count', true);
						$product_price 					= round($product_price / $ph_multipart_addon_count, 2);

					}else {

						$product 		= $this->wf_load_product($product_id);
						$product_price 	= $product->get_price();

						$product_array[$product_id][] = $product;
						$product_array[$product_id][] = $product_data['quantity'];

					}
					
					$package_price 	+= !empty($product_price) ? ($product_price * $product_data['quantity']) : 0;
				}

				if( ! class_exists('wf_shipping_canada_post') ) {
					require_once 'class-wf-shipping-canada-post.php';
				}

				$wf_shipping_canada_post_obj	= new wf_shipping_canada_post();

				$po_detail 		= get_post_meta( $post_id, '_ph_canada_post_deliver_to_po', true );

				if( ! empty($po_detail) ) {

					$addOptions['d2po'] = true;
				}
                
				//PDS-243
				$package_request .= $wf_shipping_canada_post_obj->get_additional_options_request( $package_price, $current_coverage, $addOptions, $destinationCountry );

				$return_package[] 	= $package_request; 
				$parcel[]			= $package_request;
				$parcel[]			= $current_box_name;
				$parcel[]			= $product_array;

				$package_to_store[] = array(
					'Weight'	=>	array(
						'Value'		=>	$current_weight,
					),
					'Dimensions'	=>	array(
						'Length'	=>	$current_length,
						'Width'		=>	$current_width,
						'Height'	=>	$current_height,
					),
					'Coverage'   	=>	$current_coverage,
					'box-name'		=> $current_box_name,
					'Package_request'	=>	$parcel,
				);
			}

			update_post_meta( $post_id, '_ph_canada_post_stored_packages', $package_to_store );
		}

		return $return_package;
	}
	/**
	 * Get package from Order similar to cart package, it will contain only shippable items.
	 * @param $order object WC_Order Order object.
	 * @return array Package.
	 */
	public function get_package_from_order( $order ) {

		$destination 		= $order->get_address('shipping');
		$order_items 		= $order->get_items();
		$subtotal_cost 		= null;
		$total_cost 		= null;
		$package_contents	= array();

		foreach( $order_items as $order_item ) {
			$product = $order_item->get_product();
			if( $product->needs_shipping() ) {
				$package_contents[] = array(
					'product_id'	=>	$order_item->get_product_id(),
					'variation_id'	=>	$order_item->get_variation_id(),
					'quantity'		=>	$order_item->get_quantity(),
					'data'			=>	$product
				);
				$subtotal_cost 	+= $order_item->get_subtotal();
				$total_cost 	+= $order_item->get_total();
			}
		}

		$package = array(
			'contents'			=>	$package_contents,
			'contents_cost'		=>	$total_cost,
			'applied_coupons'	=>	array(),
			'user'				=>	array(
				'ID'			=>	get_current_user_id()
			),
			'destination'		=>	$destination,
			'cart_subtotal'		=>	$subtotal_cost,
			'rates'				=>	array()
		);

		return $package;

	}

	/**
	 * Send Label Via Email
	 * @param object $order WC_Order
	 * @param string $shipment_id Shipment Id.
	 * @param string $shippingLabelUrl Label link
	 * @param string $shippingLabelAccept
	 * @param string $label_extn_code Extension of label.
	 */
	public function email_shipping_label( $order, $shipment_id, $shippingLabelUrl, $shippingLabelAccept, $label_extn_code ) {

		$this->label_recipients 	= ! empty($this->settings['auto_email_label']) ? $this->settings['auto_email_label'] : array();
		// Return if no recipients
		if( empty($this->label_recipients) )	return;

		$billing_address 	= $order->get_address();
		$to_emails			= array();

		foreach( $this->label_recipients as $recipient ) {
			if( $recipient == 'shipper'	&& ! empty($this->settings['sender_contact_email']) )
				$to_emails[] = $this->settings['sender_contact_email'];
			elseif( $recipient == 'recipient' && $billing_address['email'] )
				$to_emails[] = $billing_address['email'];
		}

		$to_emails = apply_filters( 'ph_canada_post_shipping_label_email_recipients', $to_emails );

		// Return if no recipient email has been provided or not array
		if( empty($to_emails) || ! is_array($to_emails) )
			return;
		// Get Label
		$response					= $this->get_artifact_response( $shippingLabelUrl, $shippingLabelAccept );
		$label = null;
		if ( is_wp_error( $response ) ) {
			return;
		}
		elseif( !empty($response['response']['code']) && (string)$response['response']['code']=='400' ){
			return;
		}
		else{
			$label = $response['body'];
		}

		$subject			= ! empty( $this->settings['email_subject']) ? $this->settings['email_subject'] : "Shipment Label For Your Order";
		$body 				= ! empty( $this->settings['email_content']) ? $this->settings['email_content'] : "<div>Please Download the Label</div>";
		$tags_to_replace	= array( '[ORDER_NO]', '[ORDER_AMOUNT]' );
		$tags_replacement	= array( $order->get_order_number(), $order->get_total() );
		$body				= str_replace( $tags_to_replace, $tags_replacement, $body );

		$headers	= array('Content-Type: text/html; charset=UTF-8');
		$file_name	= WP_CONTENT_DIR."/uploads/canadapost_label_$shipment_id.".strtolower($label_extn_code);
		file_put_contents( $file_name, $label);		// Save the label to wp-content/uploads
		$attachments = array( $file_name );			// Attach the label to mail
		foreach($to_emails as $to)
		{
			wp_mail( $to, $subject, $body, $headers, $attachments );
		}
		unlink($file_name);			// Delete the label
	}

	// Bulk Label Printing
	function init_bulk_printing() {

		add_action('admin_footer', 	array($this, 'ph_add_bulk_print_option'));
		add_action('load-edit.php',	array($this, 'ph_perform_bulk_label_actions'));
	}

	function ph_add_bulk_print_option() {

		global $post_type;

		if( $this->bulkCommercialInvoice ) {
			$printLabelName 	= "Print Canada Post Label with Invoice";
		} else {
			$printLabelName 	= "Print Canada Post Label";
		}

		if( $post_type == 'shop_order' ) {
			?>
			<script type="text/javascript">
				jQuery(document).ready(function() {

					// Generate Canada Post Label
					jQuery('<option>').val('canadapost_generate_label').text("<?php _e('Generate Canada Post Label', 'wf-shipping-canada-post');?>").appendTo("select[name='action']");
					jQuery('<option>').val('canadapost_generate_label').text("<?php _e('Generate Canada Post Label', 'wf-shipping-canada-post');?>").appendTo("select[name='action2']");

					// Bulk label printing in PDF
					jQuery('<option>').val('ph_canadapost_print_label_pdf').text("<?php _e($printLabelName, 'wf-shipping-canada-post');?>").appendTo("select[name='action']");
					jQuery('<option>').val('ph_canadapost_print_label_pdf').text("<?php _e($printLabelName, 'wf-shipping-canada-post');?>").appendTo("select[name='action2']");

				});

			</script>
			<?php
		}
	}


	function ph_perform_bulk_label_actions(){

		$wp_list_table 	= _get_list_table('WP_Posts_List_Table');
		$action 		= $wp_list_table->current_action();

		if( $action == 'canadapost_generate_label' ) {

			if( isset( $_REQUEST['post'] ) && is_array( $_REQUEST['post'] ) ) {

				$order_ids 			= '';
				$failed_ids			= '';
				$already_generated 	= '';

				foreach($_REQUEST['post'] as $order_id){

					$label_generated  	= get_post_meta($order_id, 'wf_woo_canadapost_shipmentId', true);

					if( !empty($label_generated) )
					{
						$already_generated .= $order_id.', ';
						continue;
					}

					$bulk_label 		= true;
					$order 				= $this->wf_load_order($order_id);
					$shipment_created 	= $this->wf_create_shipment($order,true);
					// $serviceCode 		= $this->wf_get_shipping_service($order,false);

					if( $shipment_created )
					{
						$order_ids .= $order_id.', ';
					}else{
						$failed_ids .= $order_id.', ';
					}

					// Some Services are not Eligible for Tracking
					// if( $shipment_created && !in_array($serviceCode, $this->non_trackable_services ) ){

					if( $shipment_created ) {
						$this->add_tracking_details($order, $bulk_label);
					}				
				}

				if( !empty($order_ids) )
				{
					$order_ids = rtrim($order_ids, ', ');
					ph_canadapost_admin_notice::add_notice(__('Label successfully generated for: '.$order_ids, 'wf-shipping-canada-post'), 'success');
				}

				if( !empty($already_generated) )
				{

					$already_generated = rtrim($already_generated, ', ');
					ph_canadapost_admin_notice::add_notice(__('Labels are already generated for: '.$already_generated, 'wf-shipping-canada-post'), 'error');
				}

				if( !empty($failed_ids) )
				{

					$failed_ids = rtrim($failed_ids, ', ');
					ph_canadapost_admin_notice::add_notice(__('Failed to generate labels for: '.$failed_ids. '.Please visit the Edit order page for more details', 'wf-shipping-canada-post'), 'error');
				}

			} else {
				ph_canadapost_admin_notice::add_notice(__('Please select atleast one order and try again.', 'wf-shipping-canada-post'), 'error');
			}

		} elseif ( $action == "ph_canadapost_print_label_pdf" ) { 	// Bulk Label Print as IMAGE

			if( is_array($_REQUEST['post']) ) {

				$canadapost_label_data 	 = $this->ph_create_canadapost_label_data($_REQUEST['post']);

				$this->ph_print_labels_in_bulk( $canadapost_label_data );
			}
		}
	}

	protected function ph_create_canadapost_label_data( $order_ids ) {

		$label_array 	= array();
		$empty_labels	= '';

		foreach( $order_ids as $order_id ) {

			$shipmentIds  			= get_post_meta($order_id, 'wf_woo_canadapost_shipmentId', false);

			if( empty($shipmentIds) )
			{
				$empty_labels .= $order_id.', ';
				continue;
			}

			if( !empty($shipmentIds) && is_array($shipmentIds) )
			{
				foreach ($shipmentIds as $shipmentId) {


					$shipping_label 		= get_post_meta($order_id, 'wf_woo_canadapost_shippingLabel_'.$shipmentId, true);
					$shipping_label_accept 	= get_post_meta($order_id, 'wf_woo_canadapost_shippingLabel_accept_'.$shipmentId, true);
					$commercial_invoice 	= get_post_meta($order_id, 'wf_woo_canadapost_commercial_Label_'.$shipmentId, true);

					$label_array[] = array(
						'order_id'				=> $order_id,
						'shipping_label' 		=> $shipping_label,
						'shipping_label_accept'	=> $shipping_label_accept,
						'shipment_id'			=> $shipmentId
					);

					if( $this->bulkCommercialInvoice && !empty($commercial_invoice) ) {

						$label_array[] = array(
							'order_id'				=> $order_id,
							'commercial_invoice' 	=> $commercial_invoice,
							'shipping_label_accept'	=> $shipping_label_accept,
							'shipment_id'			=> $shipmentId
						);
					}
				}
			}
		}

		if( !empty($empty_labels) )
		{
			$empty_labels = rtrim($empty_labels, ', ');
			ph_canadapost_admin_notice::add_notice(__('No shipping labels found for: '.$empty_labels. '. Please generate the labels and try again.', 'wf-shipping-canada-post'), 'error');
		}

		return !empty($label_array) ? $label_array : array();
	}


	function ph_print_labels_in_bulk( $labels ) {

		require_once("ph-merge-pdf-for-bulk-label/MergePdf.class.php");

		$path 		= wp_upload_dir();
		$files 		= [];

		if( ! empty($labels) ) {

			$failed_labels = [];

			foreach( $labels as $label ) {

				if( isset($label['commercial_invoice']) ) {
					
					$fileName 	= "Invoice";
					$response = $this->get_artifact_response( $label['commercial_invoice'], $label['shipping_label_accept'] );
				} else {
					
					$fileName 	= "Label";
					$response = $this->get_artifact_response( $label['shipping_label'], $label['shipping_label_accept'] );
				}

				if ( is_wp_error( $response ) ) {
					$response = '';
				}

				if( !empty($response['response']['code']) && (string)$response['response']['code']=='400' ){

					$printLabelErrorMessage = $response['response']['message'];

					update_post_meta( $label['order_id'], 'wf_woo_canadapost_printLabelErrorMessage', $printLabelErrorMessage );

				}else{

					delete_post_meta( $label['order_id'], 'wf_woo_canadapost_printLabelErrorMessage' );

					$shipment_id 	= $label['shipment_id'];
					$file 			= $path['path']."/ShipmentArtifact-$fileName-$shipment_id.pdf";
					
					file_put_contents($file, $response['body']);

					$files[] = $file;
					
				}
			}

			MergePdf::merge(
				$files,
				MergePdf::DESTINATION__DISK_INLINE
			);
			die;

			foreach ($files as $file) {
				unlink($file);
			}
		}
	}
	
}
new wf_shipping_canada_post_admin;