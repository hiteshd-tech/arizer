<?php if(!defined('ABSPATH')) { exit; } // Exit if accessed directly
/*
Plugin Name: Aelia Blacklister for WooCommerce
Plugin URI: https://aelia.co/shop/blacklister-for-woocommerce/
Description: Prevents visitors from placing orders, based on blacklisting criteria.
Author: Aelia
Author URI: https://aelia.co
Version: 2.2.24.251024
Update URI: https://api.freemius.com
Text Domain: aelia-woocommerce-blacklister
Domain Path: /languages
WC requires at least: 3.6
WC tested up to: 10.3
Requires PHP: 7.1
*/

require_once dirname(__FILE__) . '/src/lib/classes/install/aelia-wc-blacklister-requirementscheck.php';

// If requirements are not met, deactivate the plugin
if(Aelia_WC_Blacklister_RequirementsChecks::factory()->check_requirements()) {
	require_once dirname(__FILE__) . '/src/plugin-main.php';

	// Set the path and name of the main plugin file (i.e. this file), for update
	// checks. This is needed because this is the main plugin file, but the updates
	// will be checked from within plugin-main.php
	$GLOBALS['aelia-woocommerce-blacklister']->set_main_plugin_file(__FILE__);

	
	// @since 1.1.0.210531
	$GLOBALS['aelia-woocommerce-blacklister']->init_freemius();
	
}

add_action('before_woocommerce_init', function() {
	if(class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
		// Declare compatibility with HPOS tables
		// @since 2.1.0.230704
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);

		// Declare compatibility with Cost of Goods
		// @since 2.2.21.250714
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cost_of_goods_sold', __FILE__, true);
	}
});

