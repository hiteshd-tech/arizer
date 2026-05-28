<?php
/**
 * Package generator for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PH_WC_CP_Package_Generator
 *
 * Generates packages for Canada Post Shipping.
 */
class PH_WC_CP_Package_Generator {

	/**
	 * The package being generated.
	 *
	 * @var array
	 */
	public $package;

	/**
	 * Settings for package generation.
	 *
	 * @var array
	 */
	public $settings;

	/**
	 * Context from which the package generation is invoked.
	 *
	 * @var string
	 */
	public $invoked_from;

	/**
	 * Debug and silent debug mode flag and other variables.
	 *
	 * @var bool
	 */
	public $debug, $silent_debug, $shipment_error_msg;

	/**
	 * PH_WC_CP_Package_Generator constructor.
	 *
	 * @param array  $settings      Settings for package generation.
	 * @param string $invoked_from  Context from which the package generation is invoked.
	 */
	public function __construct( $settings, $invoked_from = '' ) {
	
		$this->settings    	   = $settings;
		$this->invoked_from	   = $invoked_from;

		$this->debug		   = $this->settings['debug'];
		$this->silent_debug    = $this->settings['silent_debug'];
	}
	
	/**
	 * get_package_requests
	 *
	 * @access private
	 * @return array
	 */
	public function ph_get_package_requests( $package, $order = null, $service_code = '', $params = array() ) {
		
		// Choose selected packing
		switch ( $this->settings['packing_method'] ) {

			case 'box_packing' :

				if( !class_exists( 'PH_WC_CP_Box_Shipping' )) {
					include_once 'box-pack/class-ph-wc-cp-box-shipping.php';
				}

				$box_shipping_obj = new PH_WC_CP_Box_Shipping( $this->settings );

				$package_request = $box_shipping_obj->ph_box_shipping($package, $order, $service_code, $params);

				$this->shipment_error_msg = $box_shipping_obj->shipment_error_msg;
				break;

			case 'weight' :

				if( !class_exists( 'PH_WC_CP_Weight_Based_Shipping' )) {
					include_once 'weight-pack/class-ph-wc-cp-weight-based-shipping.php';
				}

				$weight_based_obj = new PH_WC_CP_Weight_Based_Shipping( $this->settings );

				$package_request = $weight_based_obj->ph_weight_based_shipping($package, $order, $service_code, $params);

				$this->shipment_error_msg = $weight_based_obj->shipment_error_msg;
				break;

			case 'per_item' :
			default :

				if( !class_exists( 'PH_WC_CP_Per_Item_Shipping' )) {
					include_once 'per-item/class-ph-wc-cp-per-item-shipping.php';
				}

				$per_item_obj = new PH_WC_CP_Per_Item_Shipping( $this->settings );

				$package_request = $per_item_obj->ph_per_item_shipping($package, $order, $service_code, $params);

				$this->shipment_error_msg = $per_item_obj->shipment_error_msg;
				break;
		}

		return $package_request;
	}
}