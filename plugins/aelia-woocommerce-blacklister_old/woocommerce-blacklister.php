<?php if(!defined('ABSPATH')) exit; // Exit if accessed directly
/*
Plugin Name: WooCommerce Blacklister
Plugin URI: https://aelia.co/shop/blacklister-for-woocommerce/
Description: Prevents visitors from placing orders, based on blacklisting criteria.
Author: Aelia
Author URI: https://aelia.co
Version: 1.0.5.200727
Text Domain: wc-aelia-blacklister
Domain Path: /languages
WC requires at least: 2.6.0
WC tested up to: 4.3
*/

require_once dirname(__FILE__) . '/src/lib/classes/install/aelia-wc-blacklister-requirementscheck.php';
// If requirements are not met, deactivate the plugin
if(Aelia_WC_Blacklister_RequirementsChecks::factory()->check_requirements()) {
	require_once dirname(__FILE__) . '/src/plugin-main.php';

	// Set the path and name of the main plugin file (i.e. this file), for update
	// checks. This is needed because this is the main plugin file, but the updates
	// will be checked from within plugin-main.php
	$GLOBALS['wc-aelia-blacklister']->set_main_plugin_file(__FILE__);
}
