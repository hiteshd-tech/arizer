<?php
/**
 * Common utils for WooCommerce Canada Post Shipping Plugin with Print Label.
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'PH_WC_CP_Common_Utils' ) ) {

	/**
	 * Common Utils Class.
	 */
	class PH_WC_CP_Common_Utils {

		/**
		 * Generate a request header array for the Canada Post API.
		 *
		 * @param string $username    The username for Basic Authentication.
		 * @param string $password    The password for Basic Authentication.
		 * @param string $accept      The Accept header value.
		 * @param string $content_type Optional. The Content-Type header value. Default is false.
		 * @param string $zonos_id    Optional. The Zonos API key for shipments to the U.S. Default is an empty string.
		 *
		 * @return array The array of request headers.
		 */
		public static function ph_cp_get_request_header( $username, $password, $accept, $content_type = false, $zonos_id = '' ) {

			$header_array['Accept']          = $accept;
			$header_array['Authorization']   = 'Basic ' . base64_encode( $username . ':' . $password );
			$header_array['Accept-language'] = 'en-CA';
	
			if ( $content_type ) {
				$header_array['Content-Type'] = $content_type;
			}
			if ( ph_canada_post_woocommerce_shipping_setup::$automated_registration ) {
				$header_array['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;        // Platform Id is not required for manual entered credentials
			}

			// Added Zonos API Key if shipping to US.
			if ( !empty($zonos_id) ) {
				$header_array['X-CPC-Zonos-Key'] = $zonos_id;
			}

			return $header_array;
		}

		/**
		 * Get meta key .
		 * @param $item obj WC_Product or WC_Order object.
		 * @param $key string Meta key to retreive.
		 * @param $single boolean True to retreive single value or false to retreive array of values.
		 * @return mixed Single meta key values array of meta key values.
		 */
		public static function xa_get_meta_key( $item, $key, $single = false ) {

			return get_post_meta( $item->get_id(), $key, $single );
		}
		
		/**
		 * To get maximum priority data .
		 * @param $array array Array of values
		 * @param $key string To identify against which the maxinmum has to be returned.
		 * @return mixed Maximum of the given array.
		 */
		public static function xa_get_max_value( $array, $key='' ) {
			
			switch($key) {
				case 'age_of_proof' : 	$result 		= null;
										$array_to_comp 	= array_flip( PH_WC_CP_Constants::AGE_OF_PROOF );
										$array 			= array_unique($array);
										foreach( $array as $value ) {
											if( ! empty($value) && ( empty($result) || ( $array_to_comp[$value] > $array_to_comp[$result] ) ) ) {
												$result = $value;
											}
										}
										return $result;

				default 			:	break;
			}
		}


		/**
		 * Get additional options for a parcel request.
		 *
		 * This function generates XML for additional parcel options based on provided settings and options.
		 *
		 * Priority List: [COV, COD, SO, D2PO, DNS, HFP, PA18, PA19]
		 *
		 * @param array  $settings            Array of settings.
		 * @param float  $option_price        Optional. The price of the option. Default false.
		 * @param float  $coverage            Optional. The coverage amount. Default null.
		 * @param array  $add_options         Optional. Array of additional options. Default empty array.
		 * @param string $destination_country Optional. The destination country code. Default empty string.
		 *
		 * @return string The generated XML string for additional options.
		 */
		public static function ph_get_additional_options_request( $settings, $option_price = false, $coverage = null, $add_options = array(), $destination_country = '' ) {
			
			/**
			 * Priority List [COV,COD,SO,D2PO,DNS,HFP,PA18,PA19]
			 * Following Flags to check whether particular option is blocked by an 	 **/
			$hfp_blocked 	= false;
			$d2po_blocked 	= false;
			$dns_blocked 	= false;
			$pal18_blocked 	= false;
			$pal19_blocked 	= false;
			$soflag 		= false;

			$parcel 			= '';
			$addition_options 	= array();

			if (isset($_GET['ph_canada_post_generate_packages_rates']) && !empty($_GET['ph_canada_post_generate_packages_rates'])) {

				if (!empty($add_options) && is_array($add_options)) {

					if (isset($add_options['cov']) && $add_options['cov']) {

						$addition_options[] = 'COV';
					}

					if (isset($add_options['cod']) && $add_options['cod']) {

						$addition_options[] = 'COD';
					}

					if (isset($add_options['sign']) && $add_options['sign']) {

						$addition_options[] = 'SO';
					}

					if (isset($add_options['d2po']) && $add_options['d2po']) {

						$addition_options[] = 'D2PO';
					}

					if (isset($add_options['dns']) && $add_options['dns']) {

						$addition_options[] = 'DNS';
					}

					if (isset($add_options['hfp']) && $add_options['hfp']) {

						$addition_options[] = 'HFP';
					}

					if (isset($add_options['pa18']) && $add_options['pa18']) {

						$addition_options[] = 'PA18';
					}

					if (isset($add_options['pa19']) && $add_options['pa19']) {

						$addition_options[] = 'PA19';
					}
				}

				if (!empty($addition_options)) {

					$addition_options = array_intersect(array('COV', 'COD', 'SO', 'D2PO', 'DNS', 'HFP', 'PA18', 'PA19'), $addition_options);
				}
			} else if (!empty($settings['options'])) {

				$addition_options = array_intersect(array('COV', 'COD', 'SO', 'D2PO', 'DNS', 'HFP', 'PA18', 'PA19'), $settings['options']);
			}

			if (!empty($addition_options)) {

				$parcel_option = '';

				foreach ($addition_options as $option) {

					if ($option == 'COV') {

						if (isset($coverage)) {
							$converted_option_rate = $coverage ? PH_WC_CP_Common::ph_convert_rate($coverage, $settings['conversion_rate'], false) : 0;
						} else {
							$converted_option_rate = $option_price ? PH_WC_CP_Common::ph_convert_rate($option_price, $settings['conversion_rate'], false) : 0;
						}

						// Destination Canada supports Coverage upto 5000 only and other countries supports upto 1000
						$converted_option_rate = ( ( 'CA' == $destination_country ) && ( $converted_option_rate > 5000 ) ) ? 5000 : $converted_option_rate;
						$converted_option_rate = ( ( 'CA' != $destination_country ) && ( $converted_option_rate > 1000 ) ) ? 1000 : $converted_option_rate;

						if ($converted_option_rate > 0) {
							$parcel_option .= '		<option>' . "\n";
							$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
							$parcel_option .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
							$parcel_option .= '		</option>' . "\n";
						}
					} elseif ($option == 'COD') {

						$converted_option_rate = $option_price ? PH_WC_CP_Common::ph_convert_rate($option_price, $settings['conversion_rate'], false) : 0;
						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
						$parcel_option .= '		</option>' . "\n";

						$dns_blocked = true;
						$d2po_blocked = true;
					} elseif ($option == 'SO') {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";

						$soflag = true;
					} elseif ($option == 'D2PO' && !$d2po_blocked) {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";

						$dns_blocked = true;
						$hfp_blocked = true;
					} elseif ($option == 'DNS' && !$dns_blocked) {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";

						$hfp_blocked = true;
						$pal18_blocked = true;
						$pal19_blocked = true;
					} elseif ($option == 'HFP' && !$hfp_blocked) {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";
					} elseif ($option == 'PA18' && $soflag && !$pal18_blocked) {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";

						$pal19_blocked = true;
					} elseif ($option == 'PA19' && $soflag && !$pal19_blocked ) {

						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '		</option>' . "\n";
					}
				}

				if (!empty($parcel_option)) {

					$parcel = '	<options>' . "\n";
					$parcel .= $parcel_option;
					$parcel .= '	</options>' . "\n";
				}
			}

			return $parcel;
		}

		/**
		 * Generate additional options XML for editing an order.
		 *
		 * This function creates an XML request string for additional parcel options based on provided settings,
		 * cart package, service code, option amount, and coverage.
		 *
		 * @param array  $settings       Array of settings.
		 * @param array  $cart_package   Array containing cart package details including destination country.
		 * @param string $service_code   Service code for the shipment.
		 * @param float  $option_amount  Optional. The amount for the option. Default false.
		 * @param array  $add_options    Optional. Array of additional options. Default empty array.
		 * @param float  $coverage       Optional. Coverage amount. Default null.
		 *
		 * @return string The generated XML string for additional options.
		 */
		public static function ph_get_additional_options_for_edit_order( $settings, $cart_package, $sevice_code, $option_amount = false, $add_options = array(), $coverage = null ){

			$request = '<options>';
	
			if( in_array( $cart_package['destination']['country'], ['US', 'PR'] ) ) {
	
				switch($sevice_code){
					case 'USA.SP.AIR':
					case 'USA.TP':
					case 'USA.TP.LVM':
					case 'USA.SP.AIR.LVM':				
					$request .= '<option><option-code>RTS</option-code></option>';
					break;
					default:
					$request .= '<option><option-code>RASE</option-code></option>';
					break;					
				}			
			} elseif($cart_package['destination']['country'] == 'CA') {
	
				$request .= '<option><option-code>RASE</option-code></option>';
			} else{
	
				switch($sevice_code){
					case 'INT.XP':
					case 'INT.IP.AIR':				
					case 'INT.IP.SURF':
					$request .= '<option><option-code>RASE</option-code></option>';
					break;
					default:
					$request .= '<option><option-code>RTS</option-code></option>';
					break;			
				}			
			}
	
			$additional_options = $settings['options'];
	
			if( !empty($add_options) && is_array($add_options) ) {
	
				$additional_options = array_diff( $additional_options, array( 'SO', 'PA18', 'PA19','COD','COV','HFP','DNS' ) );
	
				if ( isset($add_options['sign']) && $add_options['sign'] ) {
	
					$additional_options[] = 'SO';
				}
	
				if ( isset($add_options['pa18']) && $add_options['pa18'] ) {
	
					$additional_options[] = 'PA18';
				}
	
				if ( isset($add_options['pa19']) && $add_options['pa19'] ) {
	
					$additional_options[] = 'PA19';
				}
				if ( isset($add_options['cod']) && $add_options['cod'] ) {
	
					$additional_options[] = 'COD';
				}
				if ( isset($add_options['cov']) && $add_options['cov'] ) {
	
					$additional_options[] = 'COV';
				}
				if ( isset($add_options['hfp']) && $add_options['hfp'] ) {
	
					$additional_options[] = 'HFP';
				}
				if ( isset($add_options['dns']) && $add_options['dns'] ) {
	
					$additional_options[] = 'DNS';
				}
			}
	
			// Package options
			if ( ! empty( $additional_options ) ) {
	
				// Outside Canada only Signature (SO) and Coverage (COV) options are available
				if( $cart_package['destination']['country'] != 'CA' ) {
	
					$additional_options = array_intersect( $additional_options, array( 'SO', 'COV' ) );
				}
	
				foreach ( $additional_options as $option ) {
					if ( $option == 'COV' ){
						if(isset($coverage))
						{
						$converted_option_rate= $coverage? PH_WC_CP_Common::ph_convert_rate($coverage, $settings['conversion_rate'], false) : 0;
						}
						else{
						$converted_option_rate = $option_amount ? PH_WC_CP_Common::ph_convert_rate($option_amount, $settings['conversion_rate'], false) : 0;
						}
	
						// Destination Canada supports Coverage upto 5000 only and other countries supports upto 1000
						$converted_option_rate = ( ( $cart_package['destination']['country'] == 'CA' ) && ( $converted_option_rate > 5000 ) ) ? 5000 : $converted_option_rate;
						$converted_option_rate = ( ( $cart_package['destination']['country'] != 'CA' ) && ( $converted_option_rate > 1000 ) ) ? 1000 : $converted_option_rate;
	
						if( $converted_option_rate > 0 ){
							$request .= '		<option>' . "\n";
							$request .= '			<option-code>' . $option . '</option-code>' . "\n";
							$request .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
							$request .= '		</option>' . "\n";
						}
					}
					 
					elseif ( $option == 'COD' ){
						$converted_option_rate = $option_amount ? PH_WC_CP_Common::ph_convert_rate($option_amount, $settings['conversion_rate'], false) : 0;
						if( $converted_option_rate > 0 ){
							$request .= '		<option>' . "\n";
							$request .= '			<option-code>' . $option . '</option-code>' . "\n";
							$request .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
							$request .= '			<option-qualifier-1>false</option-qualifier-1>' . "\n";
	
							$request .= '		</option>' . "\n";
						}
					}
					elseif ( $option == 'HFP' || $option == 'DNS' ){
						
							$request .= '		<option>' . "\n";
							$request .= '			<option-code>' . $option . '</option-code>' . "\n";
	
							$request .= '		</option>' . "\n";
						
					}
					elseif( $option == 'D2PO') {
	
						// Deliver to Post Office Eligible within Canada only, Eligible Services are DOM.EP and DOM.XP
						if( ! empty($_GET['ph_canadapost_create_shipment']) && in_array( $sevice_code, array( 'DOM.EP', 'DOM.XP') ) ) {
	
							$po_detail = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($_GET['ph_canadapost_create_shipment'], '_ph_canada_post_deliver_to_po');
	
							if( ! empty($po_detail) ) {
								$request .= '		<option>' . "\n";
								$request .= '			<option-code>' . $option . '</option-code>' . "\n";
								$request .= '<option-qualifier-2>'.$po_detail['office-id'].'</option-qualifier-2>';
								$request .= '		</option>' . "\n";
							}
						}
	
					}else{
						$request .= '		<option>' . "\n";
						$request .= '			<option-code>' . $option . '</option-code>' . "\n";
						$request .= '		</option>' . "\n";
					}
				}			
			}
	
			$request .= '	</options>' . "\n";
	
			return $request;
		}


		/**
		 * Generate customs information per item for an order.
		 *
		 * This function creates an XML string containing customs information for a single item
		 * in an order based on provided settings, the order, the item, and other optional parameters.
		 *
		 * @param array  $settings           Array of settings.
		 * @param WC_Order $order            WooCommerce order object.
		 * @param WC_Order_Item_Product $item Order item object.
		 * @param int    $item_count         Optional. Number of items. Default false.
		 * @param string $equal_item_weight  Optional. Equal item weight. Default empty string.
		 *
		 * @return string The generated XML string for customs information per item.
		 */
		public static function ph_get_customs_per_item( $settings, $order, $item, $item_count = false, $equal_item_weight = '') {

			$weight 	= self::ph_get_weight($item, $item_count, $equal_item_weight);
	
			// Multipart addon compatibility
			$item_id    = explode("-", $item->get_id());
			$item_id    = $item_id[0];
			$par_id     = wp_get_post_parent_id($item_id);
			$post_id    = $par_id ? $par_id : $item_id;
			
			$customs_title 	= get_post_meta( $item_id, '_ph_canadapost_customs_title', 1);
	
			if ( empty($customs_title) ) {
	
				$customs_title 	= get_post_meta( $post_id, '_wf_canadapost_costoms_title', 1);
			}
	
			$description 	= !empty( $customs_title ) ? $customs_title :  $item->get_title();
			
			$description 	= apply_filters('wf_shipping_product_customs_description', $description , $item);
			
			// mb_substr ensures proper handling of multibyte characters
			$description 	= mb_substr(htmlspecialchars( $description ),0,45);
	
			if( $settings['discounted_rate'] && isset($order) && $order instanceof WC_Order ) {
	
				$order_items = $order->get_items();
	
				if( !empty($order_items) ) {
	
					foreach ( $order_items as  $item_key => $item_values ) {
	
						$order_item_product = new WC_Order_Item_Product( $item_values->get_id() );
	
						$order_item_id = $order_item_product->get_variation_id();
	
						if( empty($order_item_id) ) {
							$order_item_id = $order_item_product->get_product_id();
						}
	
						// Only check for requested item price in order line items
						// Compare with Parent Id and Variation Id
						if( $order_item_id == $par_id || $order_item_id == $item->get_id() ) {
	
							$product_unit_price 	= round( $item_values->get_total() / $item_values->get_quantity(), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT );
	
							$value 					= PH_WC_CP_Common::ph_convert_rate($product_unit_price, $settings['conversion_rate'], false);
	
							break;
						}
					}
	
					if( empty($value) ) {
	
						$value 	= !empty($settings['zero_discount_rate']) ? $settings['zero_discount_rate'] : '1';
					}
				}
	
			} elseif ( !empty($settings['fixed_commercial_invoice']) ) {
	
				$value 			= $settings['fixed_commercial_invoice'];
	
			} else {
	
				$value 			= PH_WC_CP_Common::ph_convert_rate($item->get_price(), $settings['conversion_rate'], false);
			}
			
			$value 			= apply_filters( 'ph_canadapost_shipping_customs_value_per_unit_for_product', $value, $item );
			// Multipart addon compatibility
			$ph_multipart_addon 		= get_post_meta( $item_id, '_ph_canada_post_multi_part_product', true );
			$ph_multipart_addon_count 	= get_post_meta( $item_id, '_ph_canada_post_multi_part_addon_count', true);	
			if( $ph_multipart_addon ) {
				
				$value = round($value / $ph_multipart_addon_count, 2);
			}
			
			$wf_hs_code 	= get_post_meta( $post_id, '_wf_canadapost_hs_code', 1); 

			// Filter to support the PH HS Codes Based on Destination Countries addon for modifying the HS code based on the destination country.
			$wf_hs_code 	= apply_filters('ph_canadapost_hs_code_based_on_destination', $wf_hs_code, $post_id, $order);

			$made_country 	= get_post_meta( $post_id, '_wf_canadapost_manufacture_country', 1);
			$made_province 	= get_post_meta( $post_id, '_wf_canadapost_manufacture_province', 1);
			
			$number_of_unit 	= $item_count ? $item_count : 1;
			$customs_per_item 	= "<item>" . "\n";
	
			if( !empty($wf_hs_code) ) {
	
				$customs_per_item 	.= "	<hs-tariff-code>{$wf_hs_code}</hs-tariff-code>" . "\n";
				$customs_per_item 	.= !empty($made_country) ? "	<country-of-origin>{$made_country}</country-of-origin>" . "\n" : '';
				$customs_per_item 	.= !empty($made_province) ? "	<province-of-origin>{$made_province}</province-of-origin>" . "\n" : '';
			}
	
			if( $weight == 0 ) {
				$weight = 0.001;
			}
	
			$customs_per_item 	.= "	<customs-number-of-units>{$number_of_unit}</customs-number-of-units>" . "\n";
			$customs_per_item 	.= "	<customs-description>{$description}</customs-description>" . "\n";
			$customs_per_item 	.= "	<unit-weight>{$weight}</unit-weight>" . "\n";
			$customs_per_item 	.= "	<customs-value-per-unit>{$value}</customs-value-per-unit>" . "\n";				
			$customs_per_item 	.= "</item>" . "\n";
	
			return $customs_per_item;
		}

		/**
		 * Returns the Item Weight upto 3 Decimal Points
		 * 
		 * @param object $item
		 * @param int $item_count
		 * @param int $equal_item_weight
		 * @return float $weight
		 */
		public static function ph_get_weight($item, $item_count, $equal_item_weight) {
			
			if( !empty($equal_item_weight) ) {

				$weight =  wc_get_weight($equal_item_weight, 'kg');
			} else {

				$item_weight 	= !empty($item->get_weight()) ? $item->get_weight() : 0;
				$weight 		=  wc_get_weight($item_weight, 'kg');
			}

			// Here floor is used to take 3 decimal place exact value
			return floor($weight * 1000) / 1000;
		}

		/**
		 * Sort shipping rates by their sort order.
		 *
		 * @param array $a The first shipping rate to compare. Must include a 'sort' key.
		 * @param array $b The second shipping rate to compare. Must include a 'sort' key.
		 * 
		 * @return int Returns 0 if the 'sort' values are equal, -1 if $a's 'sort' value is less than $b's, and 1 if $a's 'sort' value is greater than $b's.
		 */
		public static function ph_sort_rates( $a, $b ) {
		
			if ( $a['sort'] == $b['sort'] ) return 0;
			return ( $a['sort'] < $b['sort'] ) ? -1 : 1;
		}

		/**
		 * Validates a product for shipping calculations.
		 *
		 * @param array  $product  The product array containing product data.
		 * @param array  $settings The settings array containing shipping method and debug options.
		 * @param array  $package  Optional. The package array containing package contents. Default is an empty array.
		 * @param string $invoker  Optional. The invoker of the function, used to determine specific conditions. Default is an empty string.
		 *
		 * @return mixed Returns true if the product is valid for shipping calculations, false if the product is virtual or skipped,
		 *               and 'abort' if the product is missing weight and the packing method is not 'box_packing'.
		 */
		public static function ph_validate_product( $product, $settings, $package = array(), $invoker = '' ) {

			$product_id = $product['data']->get_id();
				
			if ( ! $product['data']->needs_shipping() ) {
				
				PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'], $settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is virtual. Skipping from Rate Calculation', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'] );
				return false;
			}

			// Not needed when packing method is box packaging.
			if( 'box_packing' !== $settings['packing_method'] || 'pre_packed' === $invoker ) {

				if ( ! $product['data']->get_weight() ) {

					PH_WC_CP_Common::ph_add_notice( sprintf(__( 'Canada Post - Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'], $settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is missing weight. Aborting Rate Calculation', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'] );
					return 'abort';
				}
			}

			if( 'pre_packed' !== $invoker ) {

				$skip_product = apply_filters('wf_shipping_skip_product',false, $product, $package['contents']);

				if( $skip_product )
				{
					PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is Skipped', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'], $settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is Skipped. Skipping from Rate Calculation', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'] );
					return false;
				}
			}

			return true;
		}

		/**
		 * Validate if a product can be considered for Lettermail rate calculation.
		 *
		 * @param array $product   The product array containing product data.
		 * @param array $settings  The settings array for Canada Post shipping.
		 * @param array $package   The package array containing the contents to be shipped.
		 *
		 * @return mixed Returns true if the product is valid for Lettermail rate calculation, false if it should be skipped, 
		 *               and 'abort' if the product is missing weight information.
		 */
		public static function ph_validate_for_letter_mail_and_post( $product, $settings, $package ) {

			$product_id = $product['data']->get_id();
	
			if ( ! $product['data']->needs_shipping() )
				return false;

			$skip_product = apply_filters('wf_shipping_skip_product',false, $product, $package['contents']);

			if( $skip_product ) {

				PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Skipping the Product #%d from Lettermail Rate Calculation.', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'] );
				return false;
			}

			$weight = $product['data']->get_weight();

			if (empty( $weight )) {

				PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is missing weight. Aborting Lettermail Rate Calculation.', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'], $settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is missing weight. Aborting Lettermail Rate Calculation.', 'wf-shipping-canada-post' ), $product_id ), $settings['debug'] );
				return 'abort';
			}

			return true;
		}

		/**
		 * Adds estimated delivery time to the shipping method label.
		 *
		 * @param string $label  The current shipping method label.
		 * @param object $method The shipping method object.
		 *
		 * @return string The updated shipping method label with the estimated delivery time.
		 */
		public static function ph_add_est_delivery_time( $label, $method ) {

			//Older versoin of WC is not supporting get_meta_data() on method.
			if( !is_object($method) || !method_exists($method,'get_meta_data') ) return $label;

			$shipping_method_id = $method->get_method_id();

			// Check if Shipping method ID matches with global or zone ID.
			if( WF_CANADAPOST_ID === $shipping_method_id || PH_WC_CP_SHIPPING_ZONE === $shipping_method_id ) {

				$shipping_method_meta_data = $method->get_meta_data();
				
				if( ! empty($shipping_method_meta_data['phive_shipping_method']['est_delivery']) && strpos( $label, __('Est delivery: ', 'wf-shipping-canada-post') ) == false ){
					
					$label_est = __('Est delivery: ', 'wf-shipping-canada-post');
					do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$label_est, $label_est );
					$label_est = apply_filters('wpml_translate_single_string', $label_est, 'wf-shipping-canada-post', 'shipping-method-title_'.$label_est );

					$label .= "<br /><small>".__($label_est, 'wf-shipping-canada-post'). $shipping_method_meta_data['phive_shipping_method']['est_delivery'].'</small>';
				}
			}
			
			return $label;
		}
	}
}