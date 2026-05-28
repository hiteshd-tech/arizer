<?php
/**
 * Plugin Name: YITH WooCommerce EU VAT, OSS & IOSS Premium
 * Plugin URI: https://yithemes.com/themes/plugins/yith-woocommerce-eu-vat/
 * Description: <code><strong>YITH WooCommerce EU VAT, OSS & IOSS</strong></code> allows you to be fully compliance with EU VAT laws, storing checkout data and filling the EU VAT OSS report for your goods. <a href="https://yithemes.com/" target="_blank">Get more plugins for your e-commerce shop on <strong>YITH</strong></a>.
 * Version: 2.41.0
 * Author: YITH
 * Author URI: https://yithemes.com/
 * Text Domain: yith-woocommerce-eu-vat
 * Domain Path: /languages/
 * WC requires at least: 9.4
 * WC tested up to: 9.6
 * Requires Plugins: woocommerce
 *
 * @package YITH\yith-woocommerce-eu-vat
 **/

/*
	Copyright 2013-2024  Your Inspiration Themes  (email : plugins@yithemes.com)

	This program is free software; you can redistribute it and/or modify
	it under the terms of the GNU General Public License, version 2, as
	published by the Free Software Foundation.

	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.

	You should have received a copy of the GNU General Public License
	along with this program; if not, write to the Free Software
	Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

// region    ****    Check if prerequisites are satisfied before enabling and using current plugin.
if ( ! function_exists( 'is_plugin_active' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

if ( ! function_exists( 'yith_ywev_premium_install_woocommerce_admin_notice' ) ) {

	/**
	 * Show a notice if WooCommerce is not enabled
	 *
	 * @author YITH <plugins@yithemes.com>
	 * @since  1.0.0
	 */
	function yith_ywev_premium_install_woocommerce_admin_notice() {
		?>
		<div class="error">
			<p><?php esc_html_e( 'YITH WooCommerce EU VAT & OSS is enabled but not effective. It requires WooCommerce in order to work.', 'yith-woocommerce-eu-vat' ); ?></p>
		</div>
		<?php
	}
}

if ( ! function_exists( 'yith_plugin_registration_hook' ) ) {
	require_once 'plugin-fw/yit-plugin-registration-hook.php';
}
register_activation_hook( __FILE__, 'yith_plugin_registration_hook' );

// endregion.

// region    ****    Define constants.
defined( 'YITH_YWEV_INIT' ) || define( 'YITH_YWEV_INIT', plugin_basename( __FILE__ ) );
defined( 'YITH_YWEV_PREMIUM' ) || define( 'YITH_YWEV_PREMIUM', '1' );
defined( 'YITH_YWEV_SLUG' ) || define( 'YITH_YWEV_SLUG', 'yith-woocommerce-eu-vat' );
defined( 'YITH_YWEV_SECRET_KEY' ) || define( 'YITH_YWEV_SECRET_KEY', 'GErfQG1E8vlj5Jx0nZ8s' );
defined( 'YITH_YWEV_VERSION' ) || define( 'YITH_YWEV_VERSION', '2.41.0' );
defined( 'YITH_YWEV_FILE' ) || define( 'YITH_YWEV_FILE', __FILE__ );
defined( 'YITH_YWEV_DIR' ) || define( 'YITH_YWEV_DIR', plugin_dir_path( __FILE__ ) );
defined( 'YITH_YWEV_URL' ) || define( 'YITH_YWEV_URL', plugins_url( '/', __FILE__ ) );
defined( 'YITH_YWEV_ASSETS_URL' ) || define( 'YITH_YWEV_ASSETS_URL', YITH_YWEV_URL . 'assets' );
defined( 'YITH_YWEV_SCRIPT_URL' ) || define( 'YITH_YWEV_SCRIPT_URL', YITH_YWEV_ASSETS_URL . '/js/' );

defined( 'YITH_YWEV_TEMPLATE_DIR' ) || define( 'YITH_YWEV_TEMPLATE_DIR', YITH_YWEV_DIR . 'templates' );
defined( 'YITH_YWEV_ASSETS_IMAGES_URL' ) || define( 'YITH_YWEV_ASSETS_IMAGES_URL', YITH_YWEV_ASSETS_URL . '/images/' );
defined( 'YITH_YWEV_VIEWS_PATH' ) || define( 'YITH_YWEV_VIEWS_PATH', YITH_YWEV_DIR . 'views/' );
defined( 'YITH_YWEV_MODULES_PATH' ) || define( 'YITH_YWEV_MODULES_PATH', YITH_YWEV_DIR . 'modules/' );
defined( 'YITH_YWEV_MODULES_URL' ) || define( 'YITH_YWEV_MODULES_URL', YITH_YWEV_DIR . 'modules/' );

// endregion.

// Plugin Framework Loader.
if ( file_exists( plugin_dir_path( __FILE__ ) . 'plugin-fw/init.php' ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'plugin-fw/init.php';
}

if ( ! function_exists( 'yith_ywev_premium_init' ) ) {
	/**
	 * Init the plugin.
	 *
	 * @since  1.0.0
	 */
	function yith_ywev_premium_init() {

		/**
		 * Load text domain and start plugin
		 */
		if ( function_exists( 'yith_plugin_fw_load_plugin_textdomain' ) ) {
			yith_plugin_fw_load_plugin_textdomain( 'yith-woocommerce-eu-vat', dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
		}

		// Load required classes and functions.
		require_once YITH_YWEV_DIR . 'includes/class.yith-ywev-plugin-fw-loader.php';
		require_once YITH_YWEV_DIR . 'includes/class.yith-woocommerce-eu-vat.php';
		require_once YITH_YWEV_DIR . 'includes/class-yith-ywev-module.php';
		require_once YITH_YWEV_DIR . 'includes/class-yith-ywev-modules.php';

		// Let's start the game!
		YITH_YWEV();

		do_action( 'yith_ywev_loaded' );
	}

	add_action( 'yith_ywev_premium_init', 'yith_ywev_premium_init' );
}


if ( ! function_exists( 'YITH_YWEV' ) ) {
	/**
	 * Retrieve YITH WooCommerce EU VAT & OSS instance
	 *
	 * @return YITH_WooCommerce_EU_VAT
	 */
	function YITH_YWEV() { // phpcs:ignore WordPress.NamingConventions
		return YITH_WooCommerce_EU_VAT::get_instance();
	}
}

if ( ! function_exists( 'yith_ywev_premium_install' ) ) {
	/**
	 * Install the plugin
	 *
	 * @since  1.0.0
	 */
	function yith_ywev_premium_install() {

		if ( ! function_exists( 'WC' ) ) {
			add_action( 'admin_notices', 'yith_ywev_premium_install_woocommerce_admin_notice' );
		} else {
			/**
			 * DO_ACTION: yith_ywev_premium_init
			 *
			 * Performed when plugin install and WooCommerce is active.
			 */
			do_action( 'yith_ywev_premium_init' );
		}
	}

	add_action( 'plugins_loaded', 'yith_ywev_premium_install', 11 );
}



if ( ! function_exists( 'yith_plugin_onboarding_registration_hook' ) ) {
	include_once 'plugin-upgrade/functions-yith-licence.php';
}
register_activation_hook( __FILE__, 'yith_plugin_onboarding_registration_hook' );
