<?php // phpcs:ignore WordPress.NamingConventions
/**
 * YITH_YWEV_Custom_Types Class
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'YITH_YWEV_Custom_Types' ) ) {

	/**
	 * Custom types fields
	 *
	 * @class   YITH_YWZM_Custom_Types
	 * @package Yithemes
	 * @since   1.0.0
	 */
	class YITH_YWEV_Custom_Types {

		/**
		 * Single instance of the class
		 *
		 * @var instance
		 * @since 1.0.0
		 */
		protected static $instance;

		/**
		 * Returns single instance of the class
		 *
		 * @since 1.0.0
		 */
		public static function get_instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}
		/**
		 * __construct
		 *
		 * @return void
		 */
		public function __construct() {
			/**
			 * Register actions and filters for custom types used on the current plugin
			 */

			/** Custom types : ywev_eu_vat_tax_list */
			add_action( 'woocommerce_update_option', array( $this, 'admin_update_ywev_eu_vat_tax_list', ) );

			add_action( 'woocommerce_admin_field_ywev_eu_vat_tax_list', array( $this, 'show_eu_vat_tax_list' ) );

		}

		/**
		 * Show_eu_vat_tax_list
		 *
		 * @param value mixed $value value.
		 * @return void
		 */
		public function show_eu_vat_tax_list( $value ) {
			yith_ywev_get_view( 'tax-settings/eu-vat-tax-list.php', compact( 'value' ) );
		}

		/**
		 * Save the tax classes to use
		 *
		 * @param option array $option option.
		 *
		 * @since  1.0.0
		 */
		public function admin_update_ywev_eu_vat_tax_list( $option ) {

			if ( ! isset( $option['type'] ) ) {
				return;
			}

			if ( 'ywev_eu_vat_tax_list' !== $option['type'] ) {
				return;
			}

			if ( ! isset( $_POST['ywev_eu_vat_tax_list'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				return;
			}

			$options = array(
				$option['id'] => isset( $_POST[ $option['id'] ] ) ? stripslashes_deep( sanitize_text_field( wp_unslash( $_POST[ $option['id'] ] ) ) ) : false, //phpcs:ignore WordPress.Security.NonceVerification

			);

			update_option( $option['id'], $options );
		}


	}
}
