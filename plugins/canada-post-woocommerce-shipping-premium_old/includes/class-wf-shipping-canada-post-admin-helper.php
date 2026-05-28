<?php
class wf_shipping_canada_post_admin_helper {
	public function __construct() {		
		$this->method_title	   = __( 'Canada Post', 'wf-shipping-canada-post' );		
		$this->wf_init();
	}

	public function wf_format_settings( $value ) {
		return is_array( $value ) ? $value : $value;
	}
	
	private function wf_init() {

	include_once ('class-wf-shipping-canada-post.php');
		 // Load form_field settings
		$this->shipmentErrorMessage="";
		$this->settings = get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', null );

		if ( $this->settings && is_array( $this->settings ) ) {
			$this->settings = array_map( array( $this, 'wf_format_settings' ), $this->settings );
			$this->enabled  = isset( $this->settings['enabled'] ) && $this->settings['enabled'] == 'yes' ? 'yes' : 'no';
		}

		// Define user set variables
		$this->title			   = $this->settings['title'];
		$this->availability		= $this->settings['availability'];
		$this->countries		   = $this->settings['countries'];
		$this->origin			  = $this->settings['origin'];
		$this->packing_method	  = $this->settings['packing_method'];
		$this->boxes			   = $this->settings['boxes'];
		$this->custom_services	 = $this->settings['services'];
		$this->offer_rates		 = $this->settings['offer_rates'];
		$this->quote_type		  = $this->settings['quote_type'];
		$this->use_cost			= $this->settings['use_cost'];
		$this->lettermail		  = $this->settings['lettermail'];
		$this->lettermail_packing_method	  = isset($this->settings['lettermail_packing_method'])?$this->settings['lettermail_packing_method']:'';
		$this->options			 = $this->settings['options'];
		if( empty($this->options) ) {
			$this->options = array();
		}
		$this->wf_debug			= $this->settings['debug'] == 'yes' ? true : false;
		$this->show_delivery_time  = $this->settings['show_delivery_time'] == 'yes' ? true : false;
		$this->delivery_time_delay = $this->settings['delivery_time_delay'];
		$this->weight_dimensions_manual = isset($this->settings['weight_dimensions_manual']) ? $this->settings['weight_dimensions_manual'] : 'no';

		$this->package_encryption	= ( isset($this->settings['package_encryption']) && !empty($this->settings['package_encryption']) && $this->settings['package_encryption'] == 'yes') ? true : false;

		$this->conversion_rate = $this->settings['conversion_rate'];

		// Box Packing
		$this->mode 			= ( isset( $this->settings['packing_algorithm'] ) && !empty( $this->settings['packing_algorithm'] ) ) ? $this->settings['packing_algorithm'] : 'volume_based';
		
		// Weight Based
		$this->weight_packing_process = ( isset( $this->settings['weight_packing_process'] ) && !empty( $this->settings['weight_packing_process'] ) ) ? $this->settings['weight_packing_process'] : '';

		$this->discounted_rate 	= ( isset( $this->settings['discounted_rate'] ) && $this->settings['discounted_rate'] == 'yes' )  ? true : false;
		$this->zero_discount_rate = ( isset( $this->settings['zero_discount_rate'] ) && !empty( $this->settings['zero_discount_rate'] ) ) ? $this->settings['zero_discount_rate'] : '1';
		$this->fixed_commercial_invoice = ( isset( $this->settings['fixed_commercial_invoice'] ) && !empty( $this->settings['fixed_commercial_invoice'] ) ) ? $this->settings['fixed_commercial_invoice'] : '';

		// Used for weight based packing only
		$this->max_weight = ! empty($this->settings['max_weight']) ? (float)$this->settings['max_weight'] : 30;
		$this->age_of_proof = array( 'PA18', 'PA19' );	// Ascending order priority i.e. PA19 > PA18

		$this->reason_for_export   =( isset( $this->settings['reason_for_export'] ) && !empty( $this->settings['reason_for_export'] ) ) ? $this->settings['reason_for_export'] : 'SOG';
		$this->other_reason		   = ( isset( $this->settings['other_reason'] ) && !empty( $this->settings['other_reason'] ) ) ? $this->settings['other_reason'] : '';

	}
	
	private function wf_get_package_from_order( $order, $package_key = false ) {
		
		$orderItems 		= $order->get_items();
		$shipping_address 	= $order->get_address('shipping');

		foreach($orderItems as $orderItem) {

			$product_data   = wc_get_product( $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'] );

			$items[] = array('data' => $product_data , 'quantity' => $orderItem['qty']);
		}

		$package['contents'] 				= apply_filters( 'ph_canada_post_get_customized_package_items_from_order', $items, $order );
		$package['destination']['country'] 	= $shipping_address['country'];

		$package = apply_filters( 'ph_canada_post_filter_label_packages', $package, $order->get_id(), $package_key );

		return $package;
	}
	
	public function wf_get_package_request_wrapper( $order, $sevice_code, $package_key = false ) {

		$this->order 	= $order;
		$requests 		= $this->wf_get_package_requests( $this->wf_get_package_from_order( $order, $package_key ), $sevice_code );

		return apply_filters( 'xa_canada_post_ship_request', $requests, $order);
	}
 
	private function wf_get_package_requests( $package,$sevice_code ) {		
		// Choose selected packing
	switch ( $this->packing_method ) {
		case 'weight' :
			$requests = $this->wf_weight_only_shipping( $package,$sevice_code );
		break;
		case 'box_packing' :
			$requests = $this->wf_box_shipping( $package ,$sevice_code);
		break;
		case 'per_item' :
		default :
			$requests = $this->wf_per_item_shipping( $package ,$sevice_code);
		break;
	}
	return $requests;
	}

	public function wf_get_package_manual( $order,$sevice_code ) {

		$requests			=	array();
		$this->order 		=	$order;
		$shipping_address 	=	$order->get_address('shipping');
		$multiship 			=	get_post_meta( $order->get_id(), '_multiple_shipping', true);

		if( $this->package_encryption ) {

			$packages		= isset($_GET['packages']) ? base64_decode($_GET['packages']) : '';
		} else {

			$packages		= isset($_GET['packages']) ? json_decode(stripslashes($_GET['packages'])) : array();
			$packages 		= json_encode($packages);
		}
			
		// Convert into Array
		$packages		= json_decode($packages, TRUE);

		if( $this->wf_debug ) {

			$this->admin_diagnostic_report('-------------------- Manual Packages for Label Generation #'.$order->get_id().' --------------------');
			$this->admin_diagnostic_report( print_r($packages, 1) );
		}
		
		if( !empty($packages) ) {

			foreach ($packages as $package_key => $package_data) {

				$order_packages = 	$this->wf_get_package_from_order( $order, $package_key );

				if(  $multiship == 'yes' ) {
					
					$shipping_address = apply_filters( 'ph_canada_post_filter_multiple_address', $shipping_address, $order->get_id(), $package_key );
				}
				
				$parcel 		= '';
				$customs 		= '';
				$package_price 	= 0;
				$product_array 	= array();

				$weight 		= $package_data['weight'];
				$length 		= !empty($package_data['length']) ? $package_data['length'] : null;
				$width 			= !empty($package_data['width']) ? $package_data['width'] : null;
				$height 		= !empty($package_data['height']) ? $package_data['height'] : null;
				$box_name 		= ( isset( $package_data['boxName'] ) && !empty($package_data['boxName']) ) ? $package_data['boxName'] : null;
				$service_name 	= ( isset( $package_data['serviceName'] ) && !empty($package_data['serviceName']) ) ? $package_data['serviceName'] : $sevice_code;
				$add_options 	= ( isset( $package_data['addOptions'] ) && !empty($package_data['addOptions']) ) ? $package_data['addOptions'] : array();
				$coverage     	= ( isset( $package_data['coverage_value'] ) && !empty($package_data['coverage_value']) ) ? $package_data['coverage_value'] : 0;
				if($coverage > 0){
					$coverage   = round($coverage,2);
				}
				if ($weight) {

					$this->storeWtUnit 	=  get_option( 'woocommerce_weight_unit' );
					$this->storeDimUnit =  get_option( 'woocommerce_dimension_unit' );

					// To Convert to KG - Shipment Request
					$weight 	= wc_get_weight( $weight, 'kg', $this->storeWtUnit );
					$weight 	= round(  $weight, wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );

					if( $weight == 0 ) {
						$weight = 0.001;
					}

					$parcel  = '<parcel-characteristics>' . "\n";
					$parcel .= '	<weight>' . $weight . '</weight>' . "\n";

					if ( $length && $height && $width ) {

						// To Convert to CM - Shipment Request
						$length	= wc_get_dimension( $length, 'cm', $this->storeDimUnit );
						$height	= wc_get_dimension( $height, 'cm', $this->storeDimUnit );
						$width	= wc_get_dimension( $width, 'cm', $this->storeDimUnit );
						
						$dimensions = array( $length, $height, $width );
						sort( $dimensions );

						$parcel .= '	<dimensions>' . "\n";
						$parcel .= '		<height>' . round( $dimensions[0], 1 ) . '</height>' . "\n";
						$parcel .= '		<width>' . round( $dimensions[1], 1 ) . '</width>' . "\n";
						$parcel .= '		<length>' . round( $dimensions[2], 1 ) . '</length>' . "\n";
						$parcel .= '	</dimensions>' . "\n";
					}

					$parcel .= '</parcel-characteristics>' . "\n";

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
							$values['data'] = new wf_product($product_id);
							$additional_products = apply_filters( 'ph_canada_post_alter_products_list', array( $values ) );

							foreach ($additional_products as $key => $additional_product) {

								if ( $additional_product['data']->id === $custom_pid) {
									$product_obj = $additional_product['data'];
									break;
								}
							}
						
							$product 						= $product_obj;
							$product_array[$product_id][] 	= $product;
							$product_array[$product_id][] 	= $product_data['quantity'];
							$product_price 					= $product->get_price();
							$ph_multipart_addon_count 		= get_post_meta( $product_id, '_ph_canada_post_multi_part_addon_count', true);
							$product_price 					= round($product_price / $ph_multipart_addon_count, 2);

						}else {

							$product 						= $this->wf_load_product($product_id);
							$product_price 					= $product->get_price();
							$product_array[$product_id][] 	= $product;
							$product_array[$product_id][] 	= $product_data['quantity'];
						
						}

						$package_price 	+= !empty($product_price) ? ($product_price * $product_data['quantity']) : 0;

						if( $shipping_address['country'] != 'CA' ) {

							$skip_product = apply_filters('wf_shipping_skip_product',false, array('data'=>$product), $order);

							if($skip_product) {
								continue;
							}

							$customs .= $this->wf_get_customs_per_item( $product, $product_data['quantity']);
						}
					}

					$parcel .= $this->wf_get_option( $order_packages, $service_name, $package_price, $add_options,$coverage );

					if( !empty($customs) ){
						$parcel .= "<customs>" . "\n";
						$parcel .= "	<currency>CAD</currency>" . "\n";
						$parcel .= "	<conversion-from-cad>1</conversion-from-cad>" . "\n";
						$parcel .= '	<reason-for-export>'.$this->reason_for_export.'</reason-for-export>' . "\n";
						if($this->reason_for_export=='OTH')
						{
                          $parcel .= '	<other-reason>'.$this->other_reason.'</other-reason>' . "\n";
						}
						$parcel .= "	<sku-list>{$customs}</sku-list>" . "\n";
						$parcel .= "</customs>" . "\n";
					}
					

					$requests[$package_key][] = $parcel;
					$requests[$package_key][] = $box_name;
					$requests[$package_key][] = $product_array;
					$requests[$package_key][] = $service_name;

				}
			}
		}

		return $requests;
	}
	
	private function wf_add_pre_packed_product( $pre_packed_contents, $package, $sevice_code) {
		$requests = array();
		
	foreach ( $pre_packed_contents as $item_id => $values ) {

		$parcel  = '<parcel-characteristics>' . "\n";
			$current_weight = round( wc_get_weight( $values['data']->get_weight(), 'kg' ),  wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );
			if( $current_weight == 0 ) {
				$current_weight = 0.001;
			}
			$parcel .= '	<weight>' . $current_weight . '</weight>' . "\n";

			if ( $this->packing_method != 'weight' && $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				sort( $dimensions );

				$parcel .= '	<dimensions>' . "\n";
				$parcel .= '		<height>' . round( wc_get_dimension( $dimensions[0], 'cm' ), 1 ) . '</height>' . "\n";
				$parcel .= '		<width>' . round( wc_get_dimension( $dimensions[1], 'cm' ), 1 ) . '</width>' . "\n";
				$parcel .= '		<length>' . round( wc_get_dimension( $dimensions[2], 'cm' ), 1 ) . '</length>' . "\n";
				$parcel .= '	</dimensions>' . "\n";
			}

			$parcel .= '</parcel-characteristics>' . "\n";

			// Get Age proof from product
			$age_proof = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
			if( ! empty($age_proof) && ! in_array( $age_proof, $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}

			$parcel .= $this->wf_get_option($package, $sevice_code, $values['data']->get_price());
			if( ! empty($this->options['age_proof']) ) {
				unset($this->options['age_proof']);
			}

		if( $package['destination']['country'] != 'CA' ){
				$customs = $this->wf_get_customs_per_item( $values['data'] );
				if( !empty($customs) ){
					$parcel .= "<customs>" . "\n";
					$parcel .= "	<currency>CAD</currency>" . "\n";
					$parcel .= "	<conversion-from-cad>1</conversion-from-cad>" . "\n";
					$parcel .= '	<reason-for-export>'.$this->reason_for_export.'</reason-for-export>' . "\n";
					if($this->reason_for_export=='OTH')
						{
                    $parcel .= '	<other-reason>'.$this->other_reason.'</other-reason>' . "\n";
						}
					$parcel .= "	<sku-list>{$customs}</sku-list>" . "\n";
					$parcel .= "</customs>" . "\n";
				}
			}

			$boxName = null;

			if( $this->packing_method == 'box_packing' ) {
				$boxName = "Pre packed";
			}

			for ( $i = 0; $i < $values['quantity']; $i ++ )
				$requests[] = array($parcel,$boxName,array(array($values['data'],1)));
	}

		return $requests;
	}

	private function wf_get_weight($item, $item_count){
	/*$weight_per_item = false;
	if($this->weight_dimensions_manual == 'yes' && isset($_GET['weight'])){
		$total_weight = $_GET['weight'];
		$weight_per_item = $_GET['weight']/$item_count;
	}

	if($weight_per_item != false){
		$current_unit = get_option('woocommerce_weight_unit');
		if( $current_unit != 'kg' ){
			$weight_per_item = wc_get_weight( $weight_per_item, 'kg' );
		}
		//Round gives problem when total weight is .5 and 3 item. custom total weigh after round is .51
		$weight = ($pos = strpos($weight_per_item,'.')) ? substr($weight_per_item,0,$pos + 4) : number_format($weight_per_item);				
	}
	else{*/
	// Taking product weight even manual package. because above code will fail in the case of multiple quantity.
	// Also, the API will take care(throw error with proper message) if given package weight lesser than total weights of all products.
		$weight =  wc_get_weight( $item->get_weight(), 'kg' );

		// Trimming the decimal into 2 digit. (rounding  will throw weight mismatch error)
		return floor($weight*100)/100;
	// }
	return $weight;
	}

	private function wf_per_item_shipping( $cart_package ,$sevice_code) {
		global $woocommerce;

		$requests = array();
		
	// Get weight of order
	foreach ( $cart_package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product($values['data']);

	    // To support shipping modular products addon
		$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );
        
        foreach( $additional_products as $values ) {
		if ( ! $values['data']->needs_shipping() ) {
			$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $values['data']->id ), 'error' );

			$this->admin_diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Shipping Label Generation.', $values['data']->id ) );

			continue;
		}

		if ( ! $values['data']->get_weight() ) {
			$this->wf_debug( sprintf( __( 'Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'error' );

			$this->admin_diagnostic_report( sprintf( 'Product #%d is missing weight. Aborting Shipping Label Generation.', $values['data']->id ) );

			return;
		}

		$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $cart_package['contents']);
		if($skip_product){

			$this->admin_diagnostic_report( sprintf( 'Product #%d is Skipped. Skipped from Shipping Label Generation.', $values['data']->id ) );

			continue;
		}

		$parcel  = '<parcel-characteristics>' . "\n";
		$current_weight = round( wc_get_weight( $values['data']->get_weight(), 'kg' ),  wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );
		if( $current_weight == 0 ) {
			$current_weight = 0.001;
		}
			$parcel .= '	<weight>' . $current_weight . '</weight>' . "\n";

			if ( $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				sort( $dimensions );

				$parcel .= '	<dimensions>' . "\n";
				$parcel .= '		<height>' . round( wc_get_dimension( $dimensions[0], 'cm' ), 1 ) . '</height>' . "\n";
				$parcel .= '		<width>' . round( wc_get_dimension( $dimensions[1], 'cm' ), 1 ) . '</width>' . "\n";
				$parcel .= '		<length>' . round( wc_get_dimension( $dimensions[2], 'cm' ), 1 ) . '</length>' . "\n";
				$parcel .= '	</dimensions>' . "\n";
			}

			$parcel .= '</parcel-characteristics>' . "\n";

			// Get Age proof from product
			$age_proof = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
			if( ! empty($age_proof) && ! in_array( $age_proof, $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}
			$parcel .= $this->wf_get_option($cart_package,$sevice_code,$values['data']->get_price());
			if( ! empty($this->options['age_proof']) ) {
				unset( $this->options['age_proof'] );
			}

			if( $cart_package['destination']['country'] != 'CA' ){
				$customs = $this->wf_get_customs_per_item( $values['data'] );
				if( !empty($customs) ){
					$parcel .= "<customs>" . "\n";
					$parcel .= "	<currency>CAD</currency>" . "\n";
					$parcel .= "	<conversion-from-cad>1</conversion-from-cad>" . "\n";
					$parcel .= '	<reason-for-export>'.$this->reason_for_export.'</reason-for-export>' . "\n";
					if($this->reason_for_export=='OTH')
						{
                          $parcel .= '	<other-reason>'.$this->other_reason.'</other-reason>' . "\n";
						}
					$parcel .= "	<sku-list>{$customs}</sku-list>" . "\n";
					$parcel .= "</customs>" . "\n";
				}
			}

			for ( $i = 0; $i < $values['quantity']; $i ++ )
				$requests[] = array($parcel,null,array(array($values['data'],1)));
		}
	}

		return $requests;
	}

	/**
	 * Get meta key .
	 * @param $item obj WC_Product or WC_Order object.
	 * @param $key string Meta key to retreive.
	 * @param $single boolean True to retreive single value or false to retreive array of values.
	 * @return mixed Single meta key values array of meta key values.
	 */
	private function xa_get_meta_key( $item, $key, $single = false ) {
		return get_post_meta( $item->get_id(), $key, $single );
	}

	/**
	 * To get maximum priority data .
	 * @param $array array Array of values
	 * @param $key string To identify against which the maxinmum has to be returned.
	 * @return mixed Maximum of the given array.
	 */
	public function xa_get_max_value( $array, $key='' ) {
		
		switch($key) {
			case 'age_of_proof' : 	$result 		= null;
									$array_to_comp 	= array_flip($this->age_of_proof);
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


	public function wf_debug( $message, $type = 'notice' ) {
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

	private function wf_weight_only_shipping( $cart_package ,$sevice_code) {

		global $woocommerce;

		// Return if Package maimum weight set to zero in settings
		if( empty($this->max_weight) ) {

			$this->wf_debug( __( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.', 'wf-shipping-canada-post' ), 'error' );

			$this->admin_diagnostic_report( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.' );

			return;
		}

		if( !class_exists( 'Ph_CanadaPost_WeightPack' ) ) {
			include_once 'weight_pack/class-wf-weight-packing.php';
		}
		
		$pre_packed_contents 	= array();
		$requests 				= array();
		$weight 				= 0;
		$age_proof 				= array();
		
		$weight_pack 	= new Ph_CanadaPost_WeightPack($this->weight_packing_process);
		$weight_pack->set_max_weight($this->max_weight);

		foreach ( $cart_package['contents'] as $item_id => $values ) {

			$values['data'] = $this->wf_load_product($values['data']);

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {

			if ( ! $values['data']->needs_shipping() ) {

				$this->wf_debug( sprintf( __( 'Product #%d is missing virtual. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'error' );

				$this->admin_diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Shipping Label Generation.', $values['data']->id ) );

				continue;
			}

			if ( ! $values['data']->get_weight() ) {

				$this->wf_debug( sprintf( __( 'Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'error' );

				$this->admin_diagnostic_report( sprintf( 'Product #%d is missing weight. Aborting Shipping Label Generation.', $values['data']->id ) );

				return;
			}

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $cart_package['contents']);

			if($skip_product) {
				continue;
			}

			$pre_packed = get_post_meta($values['data']->id , '_wf_pre_packed_product_var', 1);

			if( empty( $pre_packed ) || $pre_packed == 'no' ) {
				$parent_product_id = wp_get_post_parent_id($values['data']->id);
				$pre_packed = get_post_meta( !empty( $parent_product_id ) ? $parent_product_id : $values['data']->id , '_wf_pre_packed_product', 1 );
			}

			$pre_packed = apply_filters( 'ph_canada_post_is_pre_packed', $pre_packed, $values );

			if( !empty( $pre_packed ) && $pre_packed == 'yes' ) {

				$pre_packed_contents[] = $values;

				$this->wf_debug( sprintf( __( 'Pre Packed product. Skipping the product '.$values['data']->id, 'wf-shipping-canada-post' ), $values['data']->id  ) );

				$this->admin_diagnostic_report( 'Pre Packed product. Skipping the product #'.$values['data']->id );

				continue;
			}

			// Convert to KG
			$weight 	= wc_get_weight( $values['data']->get_weight(), 'kg' );

			$weight_pack->add_item( $weight, $values['data'], $values['quantity'] );

			$age_proof[] = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);

		    }
		}

		// Age of proof
		$age_proof = $this->xa_get_max_value( $age_proof, 'age_of_proof' );

		if( ! empty($age_proof) && ! in_array( $age_proof , $this->options) ) {
			$this->options['age_proof'] = $age_proof;
		}

		$pack		=	$weight_pack->pack_items();
		$errors		=	$pack->get_errors();

		if( !empty($errors) ) {
			//do nothing
			return;
		} else {

			$boxes			=	$pack->get_packed_boxes();
			$unpacked_items	=	$pack->get_unpacked_items();
			
			$request  			= 	array();
			$current_weight		= 	0;
			
			$packages	=	array_merge( $boxes, $unpacked_items ); // merge items if unpacked are allowed
			
			foreach($packages as $package){

				$customs_per_item		=	'';
				$item_data 				=	array();
				$customs				=	null;
				$total_value			=	0;
				$packed_products 		= array();

				if( isset($package['items']) && !empty($package['items']) ) {
					
					foreach ($package['items'] as $key => $line_item) {

						$item_id 	= $line_item->get_id();
						$item_id_2 	= $line_item->id;

						// To get Packed Product & Quantity

						//canada_post_multipart_compatibility
						$ph_multipart_addon = get_post_meta( $item_id, '_ph_canada_post_multi_part_product', true );

						if( isset( $packed_products[$item_id] ) && !$ph_multipart_addon ) {

							$packed_products[$item_id][1]++;
						}else{

							if( $ph_multipart_addon ) {

								if ( isset($packed_products[$item_id_2]) ) {
									
									$packed_products[$item_id_2][1]++;
								}else {
									$packed_products[$item_id_2][0] = $line_item; 
									$packed_products[$item_id_2][1] = 1;
								}

							}else{

								$packed_products[$item_id][0] = $this->wf_load_product($item_id);
								$packed_products[$item_id][1] = 1;
							}
						}

						if( isset($item_data[$item_id]) )
						{
							$item_data[$item_id]['quantity']++;
							continue;
						}

						if( $ph_multipart_addon ) {
								
							$suffix	= '-PH'.($key + 1);
							$item_data[$item_id.$suffix]['quantity'] = 1;
							$item_data[$item_id.$suffix]['price']	 = $line_item->get_price();
							$item_data[$item_id.$suffix]['data']	 = $line_item;
							$i++;
						}
						else {

							$item_data[$item_id]['quantity'] = 1;
							$item_data[$item_id]['price']	 = $line_item->get_price();
							$item_data[$item_id]['data']	 = $line_item;
						}
						
					}

					foreach ($item_data as $id => $value) {

						$total_value	+= $value['quantity'] * $value['price'];

						if( $cart_package['destination']['country'] != 'CA' ) {

							$customs_per_item .= $this->wf_get_customs_per_item($value['data'], $value['quantity']);
						}
						
					}


					// Package options
					$options_request = $this->wf_get_option($cart_package,$sevice_code,$total_value);

					if( !empty($customs_per_item) )
					{
						$customs = "<customs>" . "\n";
						$customs .= "	<currency>CAD</currency>" . "\n";
						$customs .= "	<conversion-from-cad>1</conversion-from-cad>" . "\n";
						$customs .= '	<reason-for-export>'.$this->reason_for_export.'</reason-for-export>' . "\n";
						if($this->reason_for_export=='OTH')
						{
                          $customs .= '	<other-reason>'.$this->other_reason.'</other-reason>' . "\n";
						}
						$customs .= "	<sku-list>{$customs_per_item}</sku-list>" . "\n";
						$customs .= "</customs>" . "\n";
					}
				}

				$current_weight = round( $package['weight'],  wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );

				if( $current_weight == 0 ) {
					$current_weight = 0.001;
				}
				
				$request 		 =	'<parcel-characteristics>' . "\n";
				$request 		.=	'	<weight>' . $current_weight . '</weight>' . "\n";
				$request 		.=	'</parcel-characteristics>' . "\n";
				$request 		.=	$options_request;
				$request 		.=	$customs;				

				$requests[]		 =	array($request,null,$packed_products);
			}
		}

		if( ! empty($this->options['age_proof']) ) {
			unset($this->options['age_proof']);
		}

		// Add Pre-packed item with the Package
		if( !empty($pre_packed_contents) ) {

			$prepacked_requests 	= $this->wf_add_pre_packed_product( $pre_packed_contents, $cart_package, $sevice_code );
			if( is_array( $prepacked_requests ) ) {
				$requests 				= array_merge($requests, $prepacked_requests);
			}
		}

		return $requests;
	}
	
	/**
	 * Get parent id if it is variable product else get product id
	 * @param object $product wc_product object or wf_product object
	 * @return int Parent product id or product id
	 */
	public function get_parent_product_id( $product ) {
		if( WC()->version > 2.7 ) {
			$parent_id = $product->get_parent_id();
			$product_id = ! empty($parent_id) ? $parent_id : $product->get_id();
		}
		else {
			$product_id = ($product instanceof WC_Product_Variable) ? $product->parent->id : $product->id ;
		}
		return $product_id;
	}
	
	private function wf_box_shipping( $cart_package ,$sevice_code) {
		global $woocommerce;
		
		$pre_packed_contents = array();
		$requests = array();

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) )
			include_once 'class-wf-packing.php' ;

		$boxpack = new PH_CanadaPost_Boxpack($this->mode);

		// Define boxes
		foreach ( $this->boxes as $box ) {

			$newbox = $boxpack->add_box( $box['outer_length'], $box['outer_width'], $box['outer_height'], $box['box_weight'] );

			$newbox->set_inner_dimensions( $box['inner_length'], $box['inner_width'], $box['inner_height'] );

			if ( $box['max_weight'] )
				$newbox->set_max_weight( $box['max_weight'] );

			if ( $box['name'] )
				$newbox->set_id( $box['name'] );
		}

		// Add items
		foreach ( $cart_package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product($values['data']);

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {

			if ( ! $values['data']->needs_shipping() ) {
			$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ),  $values['data']->id ) );

			$this->admin_diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Shipping Label Generation.', $values['data']->id ) );

			continue;
		}

			$pre_packed = get_post_meta($values['data']->id , '_wf_pre_packed_product_var', 1);

			if( empty( $pre_packed ) || $pre_packed == 'no' ) {
				$parent_product_id = wp_get_post_parent_id($values['data']->id);
				$pre_packed = get_post_meta( !empty( $parent_product_id ) ? $parent_product_id : $values['data']->id , '_wf_pre_packed_product', 1 );
			}

			$pre_packed = apply_filters( 'ph_canada_post_is_pre_packed', $pre_packed, $values );

			if( !empty( $pre_packed ) && $pre_packed == 'yes' ) {
				$pre_packed_contents[] = $values;
				$this->wf_debug( sprintf( __( 'Pre Packed product. Skipping the product '.$values['data']->id, 'wf-shipping-canada-post' ), $values['data']->id  ) );

				$this->admin_diagnostic_report( 'Pre Packed product. Skipping the product #'.$values['data']->id );

				continue;
			}

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $cart_package['contents']);
			if($skip_product){
				continue;
			}

			if ( $values['data']->length && $values['data']->height && $values['data']->width && $values['data']->weight ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], 'cm' ),
						wc_get_dimension( $dimensions[1], 'cm' ),
						wc_get_dimension( $dimensions[0], 'cm' ),
						wc_get_weight( $values['data']->get_weight(), 'kg' ),
						$values['data']->get_price(),
						array(
							'data' => $values['data']
						)
					);
				}

			} else {
				if ( class_exists( 'WC_Admin_Meta_Boxes' ) ) {
					WC_Admin_Meta_Boxes::add_error( sprintf( __( 'Product #%d is missing dimensions. Aborting.', 'wf-shipping-canada-post' ), isset($values['data']->id) ? $values['data']->id : $item_id ) );
				}

				$this->admin_diagnostic_report( sprintf( 'Product #%d is missing dimensions. Aborting Shipping Label Generation.', $values['data']->get_id() ) );

				return;
			}
		  }
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$packages = $boxpack->get_packages();
		
		foreach ( $packages as $package ) {

			if ( !empty($package->unpacked) && ($package->unpacked === true) ) {
				
				$this->admin_diagnostic_report( "Unpacked Package" );

				$this->admin_diagnostic_report( sprintf( 'Package Details - Length: %s ,Width: %s ,Height: %s and Weight: %s>', $package->length, $package->width, $package->height, $package->weight ) );

			}
			
			$dimensions = array( $package->length, $package->width, $package->height );

			sort( $dimensions );

			$request  = '<parcel-characteristics>' . "\n";
			$current_weight = round( $package->weight,  wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );
			if( $current_weight == 0 ) {
				$current_weight = 0.001;
			}
			$request .= '	<weight>' . $current_weight . '</weight>' . "\n";
			$request .= '	<dimensions>' . "\n";
			$request .= '		<height>' . round( $dimensions[0], 1 ) . '</height>' . "\n";
			$request .= '		<width>' . round( $dimensions[1], 1 ) . '</width>' . "\n";
			$request .= '		<length>' . round( $dimensions[2], 1 ) . '</length>' . "\n";
			$request .= '	</dimensions>' . "\n";
			$request .= '</parcel-characteristics>' . "\n";

			// For age proof
			$age_proof = array();

			if( isset($package->packed) && !empty($package->packed) && is_array($package->packed) ) {

				foreach ( $package->packed as $packed ) {

					$wf_product 	= $packed->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->variation_id) ? $wf_product->variation_id : $wf_product->id);
					$age_proof[] 	= $this->xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	// age proof
				}

			}elseif( isset($package->unpacked_product) && !empty($package->unpacked_product) && is_array($package->unpacked_product) ) {

				foreach ( $package->unpacked_product as $unpacked ) {

					$wf_product 	= $unpacked->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->variation_id) ? $wf_product->variation_id : $wf_product->id);
					$age_proof[] 	= $this->xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	//age proof
				}
			}

			// Age of proof
			$age_proof = $this->xa_get_max_value( $age_proof, 'age_of_proof' );

			if( ! empty($age_proof) && ! in_array( $age_proof , $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}

			$request .= $this->wf_get_option($cart_package,$sevice_code,$package->value);

			if( ! empty($this->options['age_proof']) ) {
				unset($this->options['age_proof']);
			}

			$packed_products 	= array();
			$unpacked_products 	= array();

			if ( isset($package->packed) && !empty($package->packed) && is_array($package->packed) ) {

				foreach ( $package->packed as $packed ) {

					$product_in_pack 	= $packed->get_meta( 'data' );

					if( isset($packed_products[$product_in_pack->id]) ) {

						$packed_products[$product_in_pack->id] = array($product_in_pack,$packed_products[$product_in_pack->id][1]+1) ;  
					}else{
						$packed_products[$product_in_pack->id] = array($product_in_pack,1) ;	
					}
				}
			}

			if ( isset($package->unpacked_product) && !empty($package->unpacked_product) && is_array($package->unpacked_product) ) {

				foreach ( $package->unpacked_product as $unpacked ) {

					$product_in_pack 	= $unpacked->get_meta( 'data' );

					if( isset($unpacked_products[$product_in_pack->id]) ) {

						$unpacked_products[$product_in_pack->id] = array($product_in_pack,$unpacked_products[$product_in_pack->id][1]+1) ;  
					}else{
						$unpacked_products[$product_in_pack->id] = array($product_in_pack,1) ;	
					}
				}
			}

			// Merge all products, packaed products will be empty in case of unpacked product
			$packed_products = array_merge($packed_products, $unpacked_products);

			// Include Customs Details for International Shipment
			if( $cart_package['destination']['country'] != 'CA' ) {
				$customs_per_item ='';

				if( !empty($packed_products) ) {

					foreach ($packed_products as $item) {
						$customs_per_item .= $this->wf_get_customs_per_item( $item[0], $item[1] );
					}
				}
				
				if( !empty($customs_per_item) ){
					$request .= "<customs>". "\n";
					$request .= "	<currency>CAD</currency>". "\n";
					$request .= "	<conversion-from-cad>1</conversion-from-cad>". "\n";
					$request .= '	<reason-for-export>'.$this->reason_for_export.'</reason-for-export>' . "\n";
					if($this->reason_for_export=='OTH')
						{
                          $request .= '	<other-reason>'.$this->other_reason.'</other-reason>' . "\n";
						}
					$request .= "	<sku-list>{$customs_per_item}</sku-list>". "\n";
					$request .= "</customs>". "\n";
				}
			}
			
			$requests[] = array($request,$package->id,$packed_products);
		}
		
		//add pre packed item with the package
		if( !empty($pre_packed_contents) ){
			$prepacked_requests = $this->wf_add_pre_packed_product( $pre_packed_contents, $cart_package, $sevice_code );
			if( is_array( $prepacked_requests )) {
				$requests = array_merge($requests, $prepacked_requests);
			}
		}
		return $requests;
	}
	private function wf_get_customs_per_item( $item, $item_count=false ) {

		$item 		= $this->wf_load_product($item);
		$weight 	= $this->wf_get_weight( $item, $item_count );

		// Multipart addon compatibility
        $item_id    = explode("-", $item->id);
        $item_id    = $item_id[0];
        $par_id     = wp_get_post_parent_id($item_id);
        $post_id    = $par_id ? $par_id : $item_id;
		
		$costoms_title 	= get_post_meta( $item_id, '_ph_canadapost_customs_title', 1);

		if ( empty($costoms_title) ) {

			$costoms_title 	= get_post_meta( $post_id, '_wf_canadapost_costoms_title', 1);
		}

		$description 	= !empty( $costoms_title ) ? $costoms_title :  $item->get_title();
		
		$description 	= apply_filters('wf_shipping_product_customs_description', $description , $item);
		$description 	= substr(htmlspecialchars( $description ),0,45);

		if( $this->discounted_rate && isset($this->order) && $this->order instanceof WC_Order ) {

			$order_items = $this->order->get_items();

			if( !empty($order_items) ) {

				foreach ( $order_items as  $item_key => $item_values ) {

					$order_item_id = $item_values->get_variation_id();

					if( empty($order_item_id) ) {

						$order_item_id = $item_values->get_product_id();
					}

					// Only check for requested item price in order line items
					// Compare with Parent Id and Variation Id
					if( $order_item_id == $par_id || $order_item_id == $item->get_id() ) {

						$product_unit_price 	= round( $item_values->get_total() / $item_values->get_quantity(), wf_shipping_canada_post::ROUND_PROD_WEIGHT_DECIMAL_POINT );

						$value 					= wf_convert_rate($product_unit_price, $this->conversion_rate, false);

						break;
					}
				}

				if( empty($value) ) {

					$value 	= !empty($this->zero_discount_rate) ? $this->zero_discount_rate : '1';
				}
			}

		} elseif ( !empty($this->fixed_commercial_invoice) ) {

			$value 			= $this->fixed_commercial_invoice;

		} else {

			$value 			= wf_convert_rate($item->get_price(), $this->conversion_rate, false);
		}
        
        $value 			= apply_filters( 'ph_canadapost_shipping_customs_value_per_unit_for_product', $value, $item );
		// Multipart addon compatibility
		$ph_multipart_addon 		= get_post_meta( $item_id, '_ph_canada_post_multi_part_product', true );
		$ph_multipart_addon_count 	= get_post_meta( $item_id, '_ph_canada_post_multi_part_addon_count', true);	
		if( $ph_multipart_addon ) {
			
			$value = round($value / $ph_multipart_addon_count, 2);
		}
		
		$wf_hs_code 	= get_post_meta( $post_id, '_wf_canadapost_hs_code', 1); 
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

	private function wf_get_option($cart_package,$sevice_code,$option_amount=false,$add_options=array(),$coverage=null){

		$request = '<options>';

		if($cart_package['destination']['country'] == 'US') {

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
		}elseif($cart_package['destination']['country'] == 'CA') {

			$request .= '<option><option-code>RASE</option-code></option>';
		}else{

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

		$additional_options = $this->options;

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
					$converted_option_rate= $coverage? wf_convert_rate($coverage, $this->conversion_rate, false) : 0;
					}
					else{
					$converted_option_rate = $option_amount ? wf_convert_rate($option_amount, $this->conversion_rate, false) : 0;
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
					$converted_option_rate = $option_amount ? wf_convert_rate($option_amount, $this->conversion_rate, false) : 0;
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
					if( ! empty($_GET['wf_canadapost_createshipment']) && in_array( $sevice_code, array( 'DOM.EP', 'DOM.XP') ) ) {

						$po_detail = get_post_meta( $_GET['wf_canadapost_createshipment'], '_ph_canada_post_deliver_to_po', true );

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

}
