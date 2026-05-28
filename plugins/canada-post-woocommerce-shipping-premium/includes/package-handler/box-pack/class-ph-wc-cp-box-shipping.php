<?php
/**
 * Package generator for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class PH_WC_CP_Box_Shipping
 *
 * Generates box packages for Canada Post Shipping.
 */
class PH_WC_CP_Box_Shipping {

	/**
	 * Settings for package generation.
	 *
	 * @var array
	 */
	public $settings;
	
	/**
	 * General variables for package generation.
	 *
	 * @var string
	 */
	public $custom_currency, $shipment_error_msg;

	/**
	 * Constructor method for PH_WC_CP_Box_Shipping Class.
	 */
	public function __construct( $settings ) {

		$this->settings = $settings;
	}

	/**
	 * Calculate shipping rates using box packing algorithm for Canada Post.
	 *
	 * @param array  $cart_package      The package data containing cart contents and destination details.
	 * @param object $order             (Optional) The order object for which shipping is being calculated.
	 * @param string $service_code      (Optional) The service code for the shipping method.
	 * @param array  $params            (Optional) Additional parameters for shipping calculation.
	 *
	 * @return array                    An array of shipping requests.
	 *
	 * @global object $woocommerce      The WooCommerce global object.
	 */
	public function ph_box_shipping( $cart_package, $order = null, $service_code = '', $params = array() ) {
		
		global $woocommerce;
		
		$pre_packed_contents = array();
		$requests = array();

		$store_weight_unit 	=  get_option( 'woocommerce_weight_unit' );
		$store_dim_unit 	=  get_option( 'woocommerce_dimension_unit' );

		if( !empty( $order )) {

			// getting CAD to USD conversion rate.
			$this->custom_currency	= !empty( $this->settings['usd_conversion_rate'] ) && $this->settings['enable_usd_conversion'] ? 'USD' : 'CAD';
		}

		$destination_country	= ( isset( $cart_package['destination'] ) && isset( $cart_package['destination']['country'] ) && !empty( $cart_package['destination']['country'] ) ) ? $cart_package['destination']['country'] : '';

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) ) {
			include_once 'class-ph-wc-cp-volume-packing.php';
		}

		if (!class_exists('PH_CanadaPost_Boxpack_Stack')) {
			include_once 'class-ph-wc-cp-stack-packing.php';
		}

		volume_based:
		if ( isset( $this->settings['packing_algorithm']) && 'stack_first' === $this->settings['packing_algorithm'] ) {
			$boxpack = new PH_CanadaPost_Boxpack_Stack();
		} else {
			$boxpack = new PH_CanadaPost_Boxpack( $this->settings['packing_algorithm'] );
		}

		// Define boxes
		foreach ( $this->settings['boxes'] as $box ) {

			$newbox = $boxpack->add_box( $box['outer_length'], $box['outer_width'], $box['outer_height'], $box['box_weight'] );
			$newbox->set_inner_dimensions( $box['inner_length'], $box['inner_width'], $box['inner_height'] );

			if ( $box['max_weight'] )
				$newbox->set_max_weight( $box['max_weight'] );

			if ( $box['name'] )
				$newbox->set_id( $box['name'] );

			// Stack first packing algorithm.
			if (isset($this->settings['packing_algorithm']) && 'stack_first' === $this->settings['packing_algorithm']) {

				$newbox = $boxpack->add_box($box['outer_height'], $box['outer_width'], $box['outer_length'], $box['box_weight']);
				$newbox->set_inner_dimensions($box['inner_height'], $box['inner_width'], $box['inner_length']);

				if ($box['max_weight']) {
					$newbox->set_max_weight($box['max_weight']);
				}

				if ( $box['name'] )
					$newbox->set_id( $box['name'] );
			}
		}

		// Add items
		foreach ( $cart_package['contents'] as $item_id => $values ) {

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {

				// Validating products before packaging.
				if ( ! PH_WC_CP_Common_Utils::ph_validate_product( $values, $this->settings, $cart_package ) ) {
					continue;
				}

				$product_id = $values['data']->get_id();

				// Pre packed products check.
				$pre_packed = get_post_meta( $product_id , '_wf_pre_packed_product_var', 1);

				if( empty( $pre_packed ) || 'no' === $pre_packed ) {
					$parent_product_id = wp_get_post_parent_id( $product_id );
					$pre_packed = get_post_meta( !empty( $parent_product_id ) ? $parent_product_id : $product_id , '_wf_pre_packed_product', 1 );
				}

				$pre_packed = apply_filters( 'ph_canada_post_is_pre_packed', $pre_packed, $values );

				if( !empty( $pre_packed ) && 'yes' === $pre_packed ) {
					$pre_packed_contents[] = $values;
					
					PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Pre Packed product. Skipping the product #%d.', 'wf-shipping-canada-post' ), $product_id ), $this->settings['debug'], $this->settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Pre Packed product. Skipping the product #%d.', 'wf-shipping-canada-post' ), $product_id ), $this->settings['debug'] );
					continue;
				}

				// Multipart addon compatibility.
				$ph_multipart_addon = get_post_meta( $product_id, '_ph_canada_post_multi_part_product', true );

				if( $ph_multipart_addon ) {
					$product_id = !empty( $values['sub_product_id'] ) ? $values['sub_product_id'] : $product_id;
				}

				if ( $values['data']->get_length() && $values['data']->get_height() && $values['data']->get_width() && $values['data']->get_weight() ) {

					$dimensions = array( $values['data']->get_length(), $values['data']->get_height(), $values['data']->get_width() );
					$weight 	= $values['data']->get_weight();

					for ( $i = 0; $i < $values['quantity']; $i ++ ) {

						if ( !PH_WC_CP_Common::ph_is_box_migrated() ) {

							$boxpack->add_item(
								wc_get_dimension( $dimensions[2], 'cm' ),
								wc_get_dimension( $dimensions[1], 'cm' ),
								wc_get_dimension( $dimensions[0], 'cm' ),
								wc_get_weight( $weight, 'kg' ),
								$values['data']->get_price(),
								array(
									'data' 			 => $values['data'],
									'sub_product_id' => $product_id
								)
							);
						} else {
							$boxpack->add_item(
								$dimensions[2],
								$dimensions[1],
								$dimensions[0],
								$weight,
								$values['data']->get_price(),
								array(
									'data' 			 => $values['data'],
									'sub_product_id' => $product_id
								)
							);
						}
					}

				} else {

					// Needed in case of edit order/bulk order shipment creation.
					if( !empty( $order )) {
						$this->shipment_error_msg = sprintf( 'Product #%d is missing dimensions / weight.', $values['data']->get_id() );
					}

					PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is missing dimensions / weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->get_id() ), $this->settings['debug'], $this->settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is missing dimensions / weight. Aborting Rate Calculation', 'wf-shipping-canada-post' ), $values['data']->get_id() ), $this->settings['debug'] );
					return;
				}
		  	}
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$packages = $boxpack->get_packages();

		foreach ( $packages as $package ) {

			$dimensions = array( $package->length, $package->width, $package->height );
			sort( $dimensions );
			
			$current_weight = !PH_WC_CP_Common::ph_is_box_migrated() ? round( $package->weight, PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : round( wc_get_weight( $package->weight, 'kg'), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT );

			if( $current_weight == 0 ) {
				$current_weight = 0.001;
			}

			$ph_length 	= !PH_WC_CP_Common::ph_is_box_migrated() ? round( $dimensions[2], 1) : round( wc_get_dimension( $dimensions[2], 'cm' ), 1 );
			$ph_width 	= !PH_WC_CP_Common::ph_is_box_migrated() ? round( $dimensions[1], 1) : round( wc_get_dimension( $dimensions[1], 'cm' ), 1 );
			$ph_height 	= !PH_WC_CP_Common::ph_is_box_migrated() ? round( $dimensions[0], 1) : round( wc_get_dimension( $dimensions[0], 'cm' ), 1 );
			
			$ph_length 	= $ph_length > 0.1 ? $ph_length : 0.1 ;
			$ph_width 	= $ph_width > 0.1 ? $ph_width : 0.1 ;
			$ph_height 	= $ph_height > 0.1 ? $ph_height : 0.1 ;

			$request  = '	<parcel-characteristics>' . "\n";
			$request .= '		<weight>' . $current_weight . '</weight>' . "\n";
			$request .= '		<dimensions>' . "\n";
			$request .= '			<height>' . $ph_height . '</height>' . "\n";
			$request .= '			<width>' . $ph_width . '</width>' . "\n";
			$request .= '			<length>' . $ph_length . '</length>' . "\n";
			$request .= '		</dimensions>' . "\n";
			$request .= '	</parcel-characteristics>' . "\n";
			// Package options
			$wf_box_price = $package->value;

			$age_proof = array();

			if( isset($package->packed) && !empty($package->packed) && is_array($package->packed) ) {

				foreach ( $package->packed as $packed ) {

					$wf_product 	= $packed->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->get_id()) ? $wf_product->get_id() : $wf_product->get_id());
					$age_proof[] 	= PH_WC_CP_Common_Utils::xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	// age proof
				}

			} elseif( isset($package->unpacked_product) && !empty($package->unpacked_product) && is_array($package->unpacked_product) ) {
				
				PH_WC_CP_Common::ph_add_debug_log( __( 'Unpacked Package', 'wf-shipping-canada-post' ), $this->settings['debug'] );

				foreach ( $package->unpacked_product as $unpacked ) {

					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Package Details - Length: %1$s ,Width: %2$s ,Height: %3$s and Weight: %4$s', 'wf-shipping-canada-post' ), $unpacked->length, $unpacked->width, $unpacked->height, $unpacked->weight ), $this->settings['debug'] );

					$wf_product 	= $unpacked->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->get_id()) ? $wf_product->get_id() : $wf_product->get_id());
					$age_proof[] 	= PH_WC_CP_Common_Utils::xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	//age proof
				}
			}

			$age_proof = PH_WC_CP_Common_Utils::xa_get_max_value( $age_proof, 'age_of_proof' );

			// Age of proof
			if( ! empty($age_proof) && ! in_array( $age_proof , $this->settings['options']) ) {
				$this->settings['options']['age_proof'] = $age_proof;
			}

			// Edit order part.
			if( !empty( $order )) {

				$request .= PH_WC_CP_Common_Utils::ph_get_additional_options_for_edit_order( $this->settings, $cart_package, $service_code, $package->value);

				if( ! empty($this->settings['options']['age_proof']) ) {
					unset($this->settings['options']['age_proof']);
				}

				$packed_products 	= array();
				$unpacked_products 	= array();

				if ( isset($package->packed) && !empty($package->packed) && is_array($package->packed) ) {

					foreach ( $package->packed as $packed ) {

						$product_id			= $packed->get_meta( 'sub_product_id' );
						$product_in_pack 	= array(
							'item_obj' 			=> $packed->get_meta( 'data' ),
							'sub_product_id'	=> $product_id
						);

						if( isset($packed_products[ $product_id ]) ) {

							$packed_products[ $product_id ] = array($product_in_pack, $packed_products[ $product_id ][1]+1);  
						}else{
							$packed_products[ $product_id ] = array( $product_in_pack , 1 );	
						}
					}
				}

				if ( isset($package->unpacked_product) && !empty($package->unpacked_product) && is_array($package->unpacked_product) ) {


					foreach ( $package->unpacked_product as $unpacked ) {

						$product_id			= $unpacked->get_meta( 'sub_product_id' );
						$product_in_pack 	= array(
							'item_obj' 			=> $unpacked->get_meta( 'data' ),
							'sub_product_id'	=> $product_id
						);

						if( isset($unpacked_products[ $product_id ]) ) {

							$unpacked_products[ $product_id ] = array($product_in_pack,$unpacked_products[ $product_id ][1]+1);  
						}else{
							$unpacked_products[ $product_id ] = array( $product_in_pack, 1 );	
						}
					}
				}

				// Merge all products, packed products will be empty in case of unpacked product. Using custom function since array_merge() func doesn't preserve the indexes.
				$packed_products = $this->ph_custom_array_merge( $packed_products, $unpacked_products );

				// Include Customs Details for International Shipment
				if( 'CA' !== $cart_package['destination']['country'] ) {
					$customs_per_item ='';

					if( !empty($packed_products) ) {

						foreach ($packed_products as $item) {
							$customs_per_item .= PH_WC_CP_Common_Utils::ph_get_customs_per_item( $this->settings, $order, $item[0]['item_obj'], $item[1] );
						}
					}
					
					if( !empty($customs_per_item) ){

						// When shipping country is not US then conversion rate should 1
						if ($cart_package['destination']['country'] == 'US') {

							$usd_conversion_rate = $this->settings['usd_conversion_rate'];
							$custom_currency	 = $this->custom_currency;
						} else {

							$usd_conversion_rate = 1;
							$custom_currency	 = 'CAD';
						}

						$request .= "<customs>". "\n";
						$request .= "	<currency>".$custom_currency."</currency>". "\n";
						$request .= "	<conversion-from-cad>".$usd_conversion_rate."</conversion-from-cad>". "\n";
						$request .= '	<reason-for-export>'.$this->settings['reason_for_export'].'</reason-for-export>' . "\n";
						
						if( 'OTH' === $this->settings['reason_for_export'] ) {
							$request .= '	<other-reason>'.$this->settings['other_reason'].'</other-reason>' . "\n";
						}

						$request .= "	<sku-list>{$customs_per_item}</sku-list>". "\n";
						$request .= "</customs>". "\n";
					}
				}

				// For displaying on edit order according to store units.
				$dimensions = array( 
					!PH_WC_CP_Common::ph_is_box_migrated() ? round( wc_get_dimension( $package->length, $store_dim_unit, 'cm' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : $package->length,
					!PH_WC_CP_Common::ph_is_box_migrated() ? round( wc_get_dimension( $package->width, $store_dim_unit, 'cm' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : $package->width,
					!PH_WC_CP_Common::ph_is_box_migrated() ? round( wc_get_dimension( $package->height, $store_dim_unit, 'cm' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : $package->height,
				);

				// Sorting it in descending order for displaying length value as the greatest one in edit order.
				rsort( $dimensions );

				$package_weight = !PH_WC_CP_Common::ph_is_box_migrated() ? round( wc_get_weight( $package->weight, $store_weight_unit, 'kg' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : $package->weight;
				
				$requests[] = array(
					$request,
					$package->id,
					$packed_products,
					array(
						'dimensions' 	=> $dimensions,
						'weight'		=> $package_weight
					)
				);
			} else {

				$request .= PH_WC_CP_Common_Utils::ph_get_additional_options_request( $this->settings, $wf_box_price, null, array(), $destination_country );
			
				if( ! empty($this->settings['options']['age_proof']) ) {
					unset($this->settings['options']['age_proof']);
				}

				$requests[] = $request;
			}
		}

		//add pre packed item with the package
		if( !empty($pre_packed_contents) ){

			if( !class_exists( 'PH_WC_CP_Pre_Packed' )) {
				include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/package-handler/pre-packed/class-ph-wc-cp-pre-packed.php';
			}

			$pre_packed_obj = new PH_WC_CP_Pre_Packed( $this->settings );

			// Edit order part.
			if( !empty( $order )) {

				$prepacked_requests = $pre_packed_obj->ph_add_pre_packed_product( $pre_packed_contents, '', $order, $cart_package, $service_code );
			} else {

				$prepacked_requests = $pre_packed_obj->ph_add_pre_packed_product( $pre_packed_contents, $destination_country );
			}
			
			if( is_array( $prepacked_requests ) ) {
				$requests = array_merge($requests, $prepacked_requests);
			}
		}

		return $requests;
	}

	/**
	 * Merges two arrays without overwriting the keys in the first array.
	 *
	 * @param array $array1 The base array to which new elements will be added.
	 * @param array $array2 The array containing elements to merge into the base array.
	 *
	 * @return array The merged array with keys from the second array added only if they 
	 *               do not exist in the first array.
	 */
	public function ph_custom_array_merge( $array1, $array2 ) {
		foreach ( $array2 as $key => $value ) {
			if ( !array_key_exists( $key, $array1 ) ) {
				$array1[ $key ] = $value;
			}
		}
		return $array1;
	}

}