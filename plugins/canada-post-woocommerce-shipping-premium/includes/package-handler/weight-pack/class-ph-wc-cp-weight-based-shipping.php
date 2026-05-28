<?php
/**
 * Weight Based Shipping for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class PH_WC_CP_Weight_Based_Shipping
 *
 * Generates weight based packages for Canada Post Shipping.
 */
class PH_WC_CP_Weight_Based_Shipping {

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
	 * Constructor method for PH_WC_CP_Weight_Based_Shipping Class.
	 */
	public function __construct( $settings ) {
		
		$this->settings = $settings;
	}

	/**
	 * Calculate weight-based shipping requests based on the provided package and order details.
	 *
	 * @param array  $cart_package       The package data containing cart contents and destination details.
	 * @param object $order              The order object for which shipping is being calculated.
	 * @param string $service_code       (Optional) The service code for the shipping method.
	 * @param array  $params             (Optional) Additional parameters for shipping calculation.
	 *
	 * @return array                     An array of weight-based shipping requests.
	 *
	 * @global object $woocommerce       The WooCommerce global object.
	 */
	public function ph_weight_based_shipping( $cart_package, $order, $service_code = '', $params = array() ) {

		global $woocommerce;

		if( !empty( $order )) {

			// getting CAD to USD conversion rate.
			$this->custom_currency	= !empty( $this->settings['usd_conversion_rate'] ) && $this->settings['enable_usd_conversion'] ? 'USD' : 'CAD';
		}

		$destination_country    = ( isset( $cart_package['destination'] ) && isset( $cart_package['destination']['country'] ) && !empty( $cart_package['destination']['country'] ) ) ? $cart_package['destination']['country'] : '';

		$store_weight_unit 	=  get_option( 'woocommerce_weight_unit' );

		// Return if Package maximum weight set to zero in settings
		if( empty($this->settings['max_weight']) ) {

			// Needed in case of edit order/bulk order shipment creation.
			if( !empty( $order )) {
				$this->shipment_error_msg = 'Package maximum weight set to 0, It must be greater than 0.';
			}

			PH_WC_CP_Common::ph_add_notice( __( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.', 'wf-shipping-canada-post' ), $this->settings['debug'], $this->settings['silent_debug'] );
			PH_WC_CP_Common::ph_add_debug_log( __( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.', 'wf-shipping-canada-post' ), $this->settings['debug'] );
			return;
		}

		if( ! class_exists( 'Ph_CanadaPost_WeightPack' ) ) {
			include_once 'class-ph-weight-packing.php';
		}

		$pre_packed_contents 	= array();
		$requests 				= array();
		$weight   				= 0;
		$value					= 0;
		$age_proof 				= array();
		
		$weight_pack 	= new Ph_CanadaPost_WeightPack($this->settings['weight_packing_process']);
		$weight_pack->set_max_weight($this->settings['max_weight']);

		// Get weight of order
		foreach ( $cart_package['contents'] as $item_id => $values ) {

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {

				// Validating products before packaging.
				$product_validation = PH_WC_CP_Common_Utils::ph_validate_product( $values, $this->settings, $cart_package );
				
				if ( false === $product_validation ) {
					continue;
				}
				// When product weight is missing.
				elseif( 'abort' === $product_validation ) {

					// Needed in case of edit order/bulk order shipment creation.
					if( !empty( $order )) {
						$this->shipment_error_msg = sprintf( 'Product #%d is missing the weight.', $values['data']->get_id() );
					}

					return;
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

				// Convert to KG.
				$weight			 	= $this->ph_get_volumetric_products_weight($values['data']);
				
				$converted_weight  	= ! PH_WC_CP_Common::ph_is_box_migrated() ? wc_get_weight( $weight, 'kg' ) : $weight;

				// Multipart addon compatibility.
				$ph_multipart_addon = get_post_meta( $product_id, '_ph_canada_post_multi_part_product', true );

				if( $ph_multipart_addon ) {
					$product_id = !empty( $values['sub_product_id'] ) ? $values['sub_product_id'] : $product_id;
				}
				
				$product_data = array(
					'data'			=> $values['data'],
					'sub_product_id'=> $product_id
				);

				$weight_pack->add_item( $converted_weight, $product_data, $values['quantity'] );

				// $weight += wc_get_weight( $values['data']->get_weight(), 'kg' ) * $values['quantity'];

				$value  += $values['data']->get_price() * $values['quantity'];
				$age_proof[] = PH_WC_CP_Common_Utils::xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
		    }
		}

		$age_proof = PH_WC_CP_Common_Utils::xa_get_max_value( $age_proof, 'age_of_proof' );

		// Age of proof
		if( ! empty($age_proof) && ! in_array( $age_proof , $this->settings['options']) ) {
			$this->settings['addtional_options']['age_proof'] = $age_proof;
		}

		// Edit Order part
		if( !empty( $order )) {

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
				
				foreach( $packages as $package ){

					$customs_per_item		=	'';
					$item_data 				=	array();
					$customs				=	null;
					$total_value			=	0;
					$packed_products 		= array();

					if( isset($package['items']) && !empty($package['items']) ) {
						
						foreach ($package['items'] as $key => $line_item) {

							$item_id = $line_item['item_obj']->get_id();

							// Multi-part Addon Compatibility.
							$ph_multipart_addon = get_post_meta( $item_id, '_ph_canada_post_multi_part_product', true );

							// Switch product_id based on Multi-part Addon.
							$product_id = $ph_multipart_addon ? $line_item['sub_product_id'] : $item_id;

							if( isset( $packed_products[ $product_id ] ) ) {
								$packed_products[ $product_id ][1]++;

							} else {

								if( $ph_multipart_addon ) {
									$packed_products[ $product_id ][0] = $line_item;
								} else {
									$packed_products[ $product_id ][0] = wc_get_product( $item_id );
								}

								$packed_products[ $product_id ][1] = 1;
							}

							if( isset( $item_data[ $product_id ] ) ) {
								$item_data[ $product_id ]['quantity']++;
							} else {

								$item_data[ $product_id ] = array(
									'quantity'	=> 1,
									'price'		=> $line_item['item_obj']->get_price(),
									'data'		=> $line_item
								);
							}
						}

						foreach ( $item_data as $id => $value ) {

							$total_value	+= $value['quantity'] * $value['price'];

							if( 'CA' !== $cart_package['destination']['country'] ) {

								$customs_per_item .= PH_WC_CP_Common_Utils::ph_get_customs_per_item( $this->settings, $order, $value['data']['item_obj'], $value['quantity'] );
							}
						}

						// Package options
						$options_request = PH_WC_CP_Common_Utils::ph_get_additional_options_for_edit_order( $this->settings, $cart_package, $service_code, $total_value);

						if( !empty($customs_per_item) ) {
							// When shipping country is not US then conversion rate should 1
							if ( 'US' === $cart_package['destination']['country'] ) {

								$usd_conversion_rate = $this->settings['usd_conversion_rate'];
								$custom_currency	 = $this->custom_currency;
							} else {

								$usd_conversion_rate = 1;
								$custom_currency	 = 'CAD';
							}
							
							$customs = "<customs>" . "\n";
							$customs .= "	<currency>".$custom_currency."</currency>" . "\n";
							$customs .= "	<conversion-from-cad>".$usd_conversion_rate."</conversion-from-cad>" . "\n";
							$customs .= '	<reason-for-export>'.$this->settings['reason_for_export'].'</reason-for-export>' . "\n";
							
							if( 'OTH' === $this->settings['reason_for_export'] ) {
								$customs .= '	<other-reason>'.$this->settings['other_reason'].'</other-reason>' . "\n";
							}

							$customs .= "	<sku-list>{$customs_per_item}</sku-list>" . "\n";
							$customs .= "</customs>" . "\n";
						}
					}

					$current_weight = ! PH_WC_CP_Common::ph_is_box_migrated() ? round( $package['weight'], PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : round( wc_get_weight($package['weight'], 'kg'), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT );
					
					if( $current_weight == 0 ) {
						$current_weight = 0.001;
					}
					
					// For displaying on edit order according to store units.
					$package_weight = !PH_WC_CP_Common::ph_is_box_migrated() ? round( wc_get_weight( $package['weight'], $store_weight_unit, 'kg' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : $package['weight'];
					
					$request 		 =	'<parcel-characteristics>' . "\n";
					$request 		.=	'	<weight>' . $current_weight . '</weight>' . "\n";
					$request 		.=	'</parcel-characteristics>' . "\n";
					$request 		.=	$options_request;
					$request 		.=	$customs;		
					
					$requests[]		 =	array(
						$request,
						null,
						$packed_products,
						array(
							'weight'		=> $package_weight,
						)
					);
				}
			}

			if( !empty($this->settings['addtional_options']['age_proof']) ) {
				unset($this->settings['addtional_options']['age_proof']);
			}

		} else {

			// Package options
			$options_request 	 = '';
			$options_request 	.= PH_WC_CP_Common_Utils::ph_get_additional_options_request( $this->settings, $value, null, array(), $destination_country );

			if( !empty($this->settings['addtional_options']['age_proof']) ) {
				unset($this->settings['addtional_options']['age_proof']);
			}

			$pack		=	$weight_pack->pack_items();
			$errors		=	$pack->get_errors();

			if( !empty($errors) ) {
				//do nothing
				return;
			} else {

				$boxes			=	$pack->get_packed_boxes();
				$unpacked_items	=	$pack->get_unpacked_items();
				
				$request  				= 	array();
				$current_weight			= 	0;
				
				$packages	=	array_merge( $boxes, $unpacked_items ); // merge items if unpacked are allowed.
				
				foreach($packages as $package){

					$current_weight = ! PH_WC_CP_Common::ph_is_box_migrated() ? round( $package['weight'], PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) : round( wc_get_weight($package['weight'], 'kg'), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT );

					if( $current_weight == 0 ) {
						$current_weight = 0.001;
					}

					$request 	 =	'	<parcel-characteristics>' . "\n";
					$request 	.=	'		<weight>' . $current_weight . '</weight>' . "\n";
					$request 	.=	'	</parcel-characteristics>' . "\n";

					$request 	.=	$options_request;

					$requests[]  = $request;
				}
			}
		}

		// Add Pre-packed item with the Package
		if( !empty($pre_packed_contents) ) {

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
				$requests 	= array_merge($requests, $prepacked_requests);
			}
		}

		return $requests;
	}

	/**
	 * Get Volumetric weight .
	 * @param object wf_product | wc_product object .
	 * @return float Volumetric weight if it is higher than product weight else actual product weight.
	 */
	private function ph_get_volumetric_products_weight($values)
	{
		$weight = !empty($values->get_weight()) ? $values->get_weight() : 0;

		if ( !$this->settings['volumetric_weight']) {

			return $weight;
		}
		
		$length = wc_get_dimension((float) $values->get_length(), 'cm');
		$width 	= wc_get_dimension((float) $values->get_width(), 'cm');
		$height = wc_get_dimension((float) $values->get_height(), 'cm');

		if ($length != 0 && $width != 0 && $height != 0) {

			$volumetric_weight = $length * $width * $height /  5000; // Divide by 5000 as per Canada Post standard
		}
		
		$weight = !empty($values->get_weight()) ? $values->get_weight() : 0;
		
		if (!empty($volumetric_weight)) {
			
			$wc_weight_unit 	= get_option('woocommerce_weight_unit');

			$volumetric_weight = wc_get_weight($volumetric_weight, $wc_weight_unit, 'kg');

			if ($volumetric_weight > $weight) {

				$weight = $volumetric_weight;
			}
		}
		
		return $weight;
	}
}