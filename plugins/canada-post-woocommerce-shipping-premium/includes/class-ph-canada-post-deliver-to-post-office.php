<?php

if( ! defined('ABSPATH') )	exit;

if( ! class_exists('Ph_Canada_Post_Deliver_To_Post_Office') ) {
	class Ph_Canada_Post_Deliver_To_Post_Office {

	/**
	 * Settings Variable.
	 *
	 * @var array
	 */
	public $settings;

		/**
		 * Constructor
		 */
		public function __construct($settings = array() ) {
			$this->settings = $settings;
			add_filter( 'woocommerce_checkout_fields', array( $this, 'add_fields_to_checkout' ) );
			
			// Giving options to access point select box while calling ajax
			add_filter( 'woocommerce_update_order_review_fragments', array($this,'update_deliver_to_po_select_options'), 90, 1);
			// Updating Selected Deliver to Post Office
			add_action( 'woocommerce_checkout_update_order_review', array($this,'update_selected_deliver_to_post_office'), 1, 1 );
			// Add selected Post Office Delivery location to package
			add_filter( 'woocommerce_cart_shipping_packages', array( $this, 'add_selcted_po_delivery_location_to_packages') );
			// Update the data in order
			add_action( 'woocommerce_checkout_update_order_meta', array( $this, 'update_order_meta') );

			// To DIsplay on Account Page
			add_filter( 'woocommerce_order_formatted_shipping_address', array($this,'formatted_shipping_address'), 10, 2 );
			add_filter( 'woocommerce_formatted_address_replacements', array( $this, 'address_replacement'), 10, 2 );
			add_filter('woocommerce_localisation_address_formats', array($this,'localized_display_address'));
		}

		/**
		 * Add to Formatted Shipping Address.
		 * @param array $shipping_address Shipping Address.
		 * @param object $order WC_Order Object.
		 * @return array
		 */
		public function formatted_shipping_address( $shipping_address, $order ) {
			$po_detail = $order->get_meta('_ph_canada_post_deliver_to_po');
			if( ! empty($po_detail) ) {
				$po_detail_as_string = $po_detail['name'].' ('.$po_detail['address']['office-address'].', '.$po_detail['address']['city'].', '.$po_detail['address']['postal-code'].')';
				$shipping_address['ph_canada_post_deliver_to_po'] = $po_detail_as_string;
			}
			return $shipping_address;
		}

		/**
		 * Add to Address.
		 */
		public function address_replacement( $formatted_address, $address ) {
			$formatted_address['{ph_canada_post_deliver_to_po}'] = ! empty($address['ph_canada_post_deliver_to_po']) ? __( 'Post Office Delivery Location:', '' ).' '. $address['ph_canada_post_deliver_to_po'] : null;
			return $formatted_address;
		}

		/**
		 * Localize the post office option.
		 */
		public function localized_display_address( $formats ) {
			foreach ($formats as $key => $format) {
				$formats[$key]=$format."\n{ph_canada_post_deliver_to_po}";
			}
			return $formats;
		}
		/**
		 * Add fields to checkout page.
		 * @param array $fields Array of Checkout Fields
		 * @return array
		 */
		public function add_fields_to_checkout( $fields ) {
			
			$deliver_to_PO_field = array(
				'label'		=>	__( 'Select Deliver to Post Office', '' ),
				'required'	=>	false,
				'clear'		=> false,
				'type'		=> 'select',
				'class'		=>	array( 'form-row-wide', 'address-field', 'update_totals_on_change' ),
				'priority'	=>	200,
				'options'     => array(
					'' => __('Select Deliver To Post Office Location', 'wf-shipping-canada-post' )
				)
			);
			$fields['billing']['ph_canada_post_deliver_to_po'] = $deliver_to_PO_field;
			return $fields;
		}

		/**
		 * Add Deliver to Post Office Select options
		 * @param array $array
		 * @return array
		 */
		public function update_deliver_to_po_select_options( $array ){

			$deliver_to_po_data		= WC()->session->__get('ph_canada_post_deliver_to_post_office');
			$selected_po			= WC()->session->get( 'ph_canada_post_selected_po_delivery_loc' );		// Selected

			if( ! empty($deliver_to_po_data) && is_array($deliver_to_po_data) ) {
				$data = '<select id="ph_canada_post_deliver_to_po" name="ph_canada_post_deliver_to_po" class="select">';
				$data .= "<option value=''>". __('Select Deliver To Post Office Location', 'wf-shipping-canada-post') ."</option>";
				foreach( $deliver_to_po_data as $deliver_to_po ) {
					$selected	= null;
					$details	= $deliver_to_po['name'].', '.$deliver_to_po['address']['city'].', '.$deliver_to_po['address']['postal-code'].' ('.$deliver_to_po['distance'].' km)';
					
					if( $selected_po == $deliver_to_po['office-id'] )	$selected = "selected='selected'";		// Check for selected
					$data .= "<option value='".$deliver_to_po['office-id']."' $selected>".$details."</option>";
				}
				$data .= "</select>";
				$array["#ph_canada_post_deliver_to_po"] = $data;
			}
			return $array;
		}

		/**
		 * Update Selected PO Delivery Location.
		 */
		public function update_selected_deliver_to_post_office( $updated_data ) {
			parse_str($updated_data, $data );
			if( isset($data['ph_canada_post_deliver_to_po']) ) {
				WC()->session->set( 'ph_canada_post_selected_po_delivery_loc', $data['ph_canada_post_deliver_to_po'] );
			}
		}

		/**
		 * Add Selected Delivery Location to Packages.
		 */
		public function add_selcted_po_delivery_location_to_packages( $packages ) {
			$po_location = WC()->session->get( 'ph_canada_post_selected_po_delivery_loc' );
			if( ! empty($po_location) ) {
				foreach( $packages as &$package ) {
					if( ! empty($package['contents']) ) {
						$package['ph_canada_post_deliver_to_po'] = $po_location;
					}
				}
			}
			return $packages;
		}

		/**
		 * Add Post Office Details to Order.
		 * @param int $order_id Order Id.
		 */
		public function update_order_meta( $order_id ) {
			$eligible_shipping_methods_po_delivery = array( 'wf_shipping_canada_post:DOM.XP', 'wf_shipping_canada_post:DOM.EP' );	// Only these two shipping methods eligible for Deliver to Post Office
			$matched_shipping_method = array_intersect( $eligible_shipping_methods_po_delivery, $_POST['shipping_method']);
			if( ! empty($_POST['ph_canada_post_deliver_to_po']) && ! empty($matched_shipping_method) ) {
				$selected_office_id = $_POST['ph_canada_post_deliver_to_po'];
				$post_office_details = WC()->session->get('ph_canada_post_deliver_to_post_office');
				foreach( $post_office_details as $post_office_detail ) {
					if( $post_office_detail['office-id'] == $selected_office_id ) {
						PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data($order_id, '_ph_canada_post_deliver_to_po', $post_office_detail);
					}
				}
			}
			WC()->session->__unset('ph_canada_post_deliver_to_post_office');
			WC()->session->__unset('ph_canada_post_selected_po_delivery_loc');
		}

		/**
		 * Get Nearest Post Office.
		 * @param array $address Address.
		 * @param boolean $production True for Production Mode.
		 * @param array $canada_post_settings Canada Post settings.
		 * @return mixed
		 */
		public function get_nearest_post_office( $address, $production, $canada_post_settings = array() ){
			$postcode	=	$address['postcode'];
			$province	=	$address['state'];
			$city		=	$address['city'];
			$address1	=	isset($address['address_1'])?$address['address_1']:(isset($address['address'])?$address['address']:'');
			$street		=	$address1.' '.$address['address_2'];
			$d2po		=	true;							// Deliver to Post Office
			$max_limit	=	! empty($this->settings['d2po_max_limit']) ? (int) $this->settings['d2po_max_limit'] : 50;								// Nummber of Post Office in response

			if( $production ) {
				$username	= PH_CANADAPOST_PROD_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_PROD_PLATFORM_PASSWORD;
			}
			else{
				$username	= PH_CANADAPOST_DEV_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_DEV_PLATFORM_PASSWORD;
			}

			$link = $production ? "soa-gw.canadapost.ca" : "ct.soa-gw.canadapost.ca";

			$url = "https://$link/rs/postoffice?d2po=$d2po&postalCode=$postcode&province=$province&city=$city&streetName=$street&maximum=$max_limit";
			$transient = 'ph_canada_post'.md5($url);
			$cached_data = get_transient($transient);
			if( ! empty($cached_data) ) {
				WC()->session->set( 'ph_canada_post_deliver_to_post_office', $cached_data );
				return;
			}
			$response = wp_remote_get( $url, array(
				'headers'	=> array(
					'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ),
				),
				'timeout'	=>	20
			));
			// Check for WP Error
			if( is_wp_error($response) ) {
				if( $canada_post_settings['debug'] == 'yes' && ! is_admin() )	wc_add_notice( 'CandaPost Deliver to Post Office'. $response->get_error_message() );
				WC()->session->__unset('ph_canada_post_deliver_to_post_office');
				return false;
			}

			$error_message = null;
			if( $response['response']['code'] == 200 ){
				libxml_use_internal_errors(true);
				$xml = simplexml_load_string($response['body']);
				if (!$xml) {
					$error_message = "Failed loading XML : ".print_r( $response['body'], true ).PHP_EOL;
					foreach(libxml_get_errors() as $error) {
						$error_message = $error_message . $error->message . PHP_EOL;
					}
					if( $canada_post_settings['debug'] == 'yes' && ! is_admin() )	wc_add_notice( $error_message );			// Add the Notice
					WC()->session->__unset('ph_canada_post_deliver_to_post_office');
					return false;
				} else {
						
					$postofficelist = $xml->children('http://www.canadapost.ca/ws/postoffice');
					if ( $postofficelist->{'post-office'} ) {
						$data = array();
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
						WC()->session->set( 'ph_canada_post_deliver_to_post_office', $data );
					} else {
						$messages = $xml->children('http://www.canadapost.ca/ws/messages');
						foreach ( $messages as $message ) {
							$error_message = $error_message . "Error Code : ". $message->code . "Error Message : ". $message->description . PHP_EOL;
						}
						if( $canada_post_settings['debug'] == 'yes' && ! is_admin() )	wc_add_notice( $error_message );
					}
				}
			}
			elseif( $canada_post_settings['debug'] == 'yes' ){
				wc_add_notice( "Error Code: ".$response['response']['code'].". Error Message: ".$response['response']['message'] );
				WC()->session->__unset('ph_canada_post_deliver_to_post_office');
				return false;
			}

		}

	}
}