<?php
/**
 * Pre Packed Product packaging for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class PH_WC_CP_Pre_Packed
 *
 * Generates pre-packed product packaging for Canada Post Shipping.
 */
class PH_WC_CP_Pre_Packed {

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
	 * Constructor method for PH_WC_CP_Pre_Packed Class.
	 */
	public function __construct( $settings ) {
	
		$this->settings = $settings;
	}

	/**
	 * Generates the request payload for pre-packed products for shipping calculations.
	 *
	 * @param array  $pre_packed_contents An array of pre-packed product contents.
	 * @param string $destination_country  Optional. The destination country code. Default is an empty string.
	 * @param object $order                Optional. The order object for which shipping is being calculated.
	 * @param array  $package              Optional. The package array containing package details. Default is an empty array.
	 * @param string $service_code         Optional. The service code for the shipping method. Default is an empty string.
	 *
	 * @return array The array of request payloads for each pre-packed product.
	 */
	public function ph_add_pre_packed_product( $pre_packed_contents, $destination_country = '', $order = null, $package = array(), $service_code = '' ) {

		$requests = array();

		if( !empty( $order )) {

			// getting CAD to USD conversion rate.
			$this->custom_currency	= !empty( $this->settings['usd_conversion_rate'] ) && $this->settings['enable_usd_conversion'] ? 'USD' : 'CAD';
		}
		
		// Get weight of order
		foreach ( $pre_packed_contents as $item_id => $values ) {

			// Initialize default dimensions.
			$dimensions = array(0, 0, 0);

			// Edit order part.
			if( empty( $order )) {

				// Validating products before packaging.
				$product_validation = PH_WC_CP_Common_Utils::ph_validate_product( $values, $this->settings, '', 'pre_packed' );

				if ( false === $product_validation ) {
					continue;
				}
				// When product weight is missing.
				elseif( 'abort' === $product_validation ) {

					// Needed in case of edit order/bulk order shipment creation.
					if( !empty( $order )) {
						$this->shipment_error_msg = sprintf( 'Pre-Packed Product #%d is missing the weight.', $values['data']->get_id() );
					}

					return;
				}
			}

			$parcel  	 = '	<parcel-characteristics>' . "\n";
			$weight  	 = $values['data']->get_weight();
			$item_weight = round( wc_get_weight( $weight, 'kg' ), PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT );
			
			if( 0 == $item_weight ){
				$item_weight = 0.001;
			}

			$parcel .= '		<weight>' . $item_weight . '</weight>' . "\n";

			if ( 'weight' !== $this->settings['packing_method']  && $values['data']->get_length() && $values['data']->get_height() && $values['data']->get_width() ) {

				$dimensions = array( $values['data']->get_length(), $values['data']->get_height(), $values['data']->get_width() );

				sort( $dimensions );

				$ph_length 	= round( wc_get_dimension( $dimensions[2], 'cm' ), 1 );
				$ph_width 	= round( wc_get_dimension( $dimensions[1], 'cm' ), 1 );
				$ph_height 	= round( wc_get_dimension( $dimensions[0], 'cm' ), 1 );
				
				$ph_length 	= $ph_length > 0.1 ? $ph_length : 0.1 ;
				$ph_width 	= $ph_width > 0.1 ? $ph_width : 0.1 ;
				$ph_height 	= $ph_height > 0.1 ? $ph_height : 0.1 ;

				$parcel .= '		<dimensions>' . "\n";
				$parcel .= '			<height>' . $ph_height . '</height>' . "\n";
				$parcel .= '			<width>' . $ph_width . '</width>' . "\n";
				$parcel .= '			<length>' . $ph_length . '</length>' . "\n";
				$parcel .= '		</dimensions>' . "\n";
			}

			$parcel .= '	</parcel-characteristics>' . "\n";

			// Package options
			$per_item_price = $values['data']->get_price();

			// Get Age proof from product
			$age_proof = PH_WC_CP_Common_Utils::xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);

			if( ! empty($age_proof) && ! in_array( $age_proof, $this->settings['options']) ) {
				$this->settings['options']['age_proof'] = $age_proof;
			}

			// Edit order part.
			if( !empty( $order )) {

				$parcel .= PH_WC_CP_Common_Utils::ph_get_additional_options_for_edit_order( $this->settings, $package, $service_code, $per_item_price );
				
				if( ! empty($this->settings['options']['age_proof']) ) {
					unset($this->settings['options']['age_proof']);
				}

				if( 'CA' !== $package['destination']['country'] ){

					$customs = PH_WC_CP_Common_Utils::ph_get_customs_per_item( $this->settings, $order, $values['data'] );
	
					if (!empty($customs)) {
	
						// When shipping country is not US then conversion rate should 1
						if ( 'US' === $package['destination']['country'] ) {
	
							$usd_conversion_rate = $this->settings['usd_conversion_rate'];
							$custom_currency	 = $this->custom_currency;
						} else {
	
							$usd_conversion_rate = 1;
							$custom_currency	 = 'CAD';
						}
	
						$parcel .= "<customs>" . "\n";
						$parcel .= "	<currency>".$custom_currency."</currency>" . "\n";
						$parcel .= "	<conversion-from-cad>".$usd_conversion_rate."</conversion-from-cad>" . "\n";
						$parcel .= '	<reason-for-export>'.$this->settings['reason_for_export'].'</reason-for-export>' . "\n";
						if($this->settings['reason_for_export'] =='OTH')
							{
						$parcel .= '	<other-reason>'.$this->settings['other_reason'].'</other-reason>' . "\n";
							}
						$parcel .= "	<sku-list>{$customs}</sku-list>" . "\n";
						$parcel .= "</customs>" . "\n";
					}
				}
	
				$boxName = null;
	
				if( 'box_packing' === $this->settings['packing_method'] ) {
					$boxName = "Pre packed";
				}

				// Sorting it in descending order for displaying length value as the greatest one in edit order.
				rsort( $dimensions );

				$product_id = $values['data']->get_id();

				// Multi Part Addon Compatibility.
				$ph_multipart_addon = get_post_meta( $product_id, '_ph_canada_post_multi_part_product', true );

				if( $ph_multipart_addon ) {
					$product_id = isset( $values['sub_product_id'] ) ? $values['sub_product_id'] : $product_id;
				}

				$product_array 	 = array();
				$product_array[ $product_id ][] = array( 
					'item_obj' 			=> $values['data'],
					'sub_product_id' 	=> $product_id
				);
				// Quantity of the product.
				$product_array[ $product_id ][] = 1;
	
				for ( $i = 0; $i < $values['quantity']; $i ++ )
					$requests[] = array(
						$parcel,
						$boxName,
						$product_array,
						array(
							'dimensions' 	=> $dimensions,
							'weight'		=> $weight
						),
					);

			} else {

				$parcel .= PH_WC_CP_Common_Utils::ph_get_additional_options_request( $this->settings, $per_item_price, null, array(), $destination_country );
				
				if( ! empty($this->settings['options']['age_proof']) ) {
					unset($this->settings['options']['age_proof']);
				}
	
				for ( $i = 0; $i < $values['quantity']; $i ++ )
					$requests[] = $parcel;

			}
		}

		return $requests;
	}

}