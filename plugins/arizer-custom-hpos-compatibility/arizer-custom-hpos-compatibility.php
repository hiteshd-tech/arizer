<?php
/**
 * Plugin Name:       Arizer.com HPOS Compatibility
 * Description:       Declares WooCommerce HPOS compatibility for the unmaintained plugin 'Create Customer on Order' and few others
 * Version:           1.0
 * Author:            Alex
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

/**
 * Declares HPOS compatibility for the target plugin
 */
add_action( 'before_woocommerce_init', function() {
    // First, check if the FeaturesUtil class exists to avoid fatal errors.
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
	        // Define the full path to the plugin file we want to make compatible
		// Yet, keep it portable in case of migration
	        $wxcc_plugin_file_path = WP_PLUGIN_DIR . '/woocommerce-create-customer-on-order/create-user-order.php';

	        // Declare compatibility, but only if the file actually exists.
	        if ( file_exists( $wxcc_plugin_file_path ) ) {
			    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $wxcc_plugin_file_path, true );
	        }

		$aelia_blacklist_plugin_file_path = WP_PLUGIN_DIR . '/aelia-woocommerce-blacklister/woocommerce-blacklister.php';
	        if ( file_exists( $aelia_blacklist_plugin_file_path ) ) {
	                    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $aelia_blacklist_plugin_file_path, true );
	        }

		$be_wtrs_plugin_file_path = WP_PLUGIN_DIR . '/woocommerce-table-rate-shipping/woocommerce-table-rate-shipping.php';
	        if ( file_exists( $be_wtrs_plugin_file_path ) ) {
	                    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $be_wtrs_plugin_file_path, true );
	        }

	}

} );


