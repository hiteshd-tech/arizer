<?php
/**
 * Dependency Checker for WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package wf-shipping-canada-post
 */
class PH_WC_CP_Dependencies {

	/**
	 * Holds the list of active plugins.
	 *
	 * @var array
	 */
	private static $active_plugins;

	/**
	 * Initialize the active plugins list.
	 *
	 * @return void
	 */
	public static function init() {

		self::$active_plugins = (array) get_option( 'active_plugins', array() );

		if ( is_multisite() )
			self::$active_plugins = array_merge( self::$active_plugins, get_site_option( 'active_sitewide_plugins', array() ) );
	}

	/**
	 * Check if WooCommerce is active.
	 *
	 * @return bool True if WooCommerce is active, false otherwise.
	 */
	public static function ph_is_woocommerce_active() {

		if ( ! self::$active_plugins ) self::init();

		return in_array( 'woocommerce/woocommerce.php', self::$active_plugins ) || array_key_exists( 'woocommerce/woocommerce.php', self::$active_plugins );
	}

	/**
	 * Check if a specific plugin is active.
	 *
	 * @param string $plugin_path The plugin file path to check.
	 * 
	 * @return bool True if the specified plugin is active, false otherwise.
	 */
	public static function ph_plugin_active_check( $plugin_path ) {

		if ( ! self::$active_plugins ) self::init();

		return in_array( $plugin_path, self::$active_plugins ) || array_key_exists( $plugin_path, self::$active_plugins );
	}
}