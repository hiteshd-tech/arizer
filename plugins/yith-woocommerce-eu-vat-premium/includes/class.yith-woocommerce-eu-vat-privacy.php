<?php // phpcs:ignore WordPress.NamingConventions
/**
 * Privacy
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Implements features of PREMIUM version of YWEV plugin
 *
 * @class   YITH_WooCommerce_EU_VAT_Privacy
 * @package Yithemes
 * @since   1.3.3
 */
if ( ! class_exists( 'YITH_WooCommerce_EU_VAT_Privacy' ) ) {

	/**
	 * YITH_WooCommerce_EU_VAT_Privacy
	 */
	class YITH_WooCommerce_EU_VAT_Privacy extends YITH_Privacy_Plugin_Abstract {


		/**
		 * Init - hook into events.
		 */
		public function __construct() {

			/**
			 * GDRP privacy policy content
			 */
			parent::__construct( _x( 'YITH WooCommerce EU VAT, OSS & IOSS Premium', 'Privacy Policy Content', 'yith-woocommerce-advanced-reviews' ) );

			/**
			 * GDRP to export customer data
			 */

			add_filter( 'woocommerce_privacy_export_customer_personal_data_props', array( $this, 'woocommerce_privacy_export_customer_personal_data_props_call_back' ), 10, 1 );

			add_filter( 'woocommerce_privacy_export_customer_personal_data_prop_value', array( $this, 'woocommerce_privacy_export_customer_personal_data_prop_value_call_back' ), 10, 3 );

			/**
			 * GDRP to erase customer data
			 */

			add_filter( 'woocommerce_privacy_erase_customer_personal_data_props', array( $this, 'woocommerce_privacy_erase_customer_personal_data_props_call_back' ), 10, 1 );

			add_filter( 'woocommerce_privacy_erase_customer_personal_data_prop', array( $this, 'woocommerce_privacy_erase_customer_personal_data_prop_call_back' ), 10, 3 );

			/**
			 * GDRP to export order personal data
			 */

			add_filter( 'woocommerce_privacy_export_order_personal_data_props', array( $this, 'woocommerce_privacy_export_order_personal_data_props_call_back' ), 10, 1 );

			add_filter( 'woocommerce_privacy_export_order_personal_data_prop', array( $this, 'woocommerce_privacy_export_order_personal_data_prop_call_back' ), 10, 3 );

			/**
			 * GDRP to erase order personal data
			 */

			add_filter( 'woocommerce_privacy_erase_order_personal_data', array( $this, 'woocommerce_privacy_erase_order_personal_data_call_back' ), 10, 2 );

		}

		/**
		 * Get_privacy_message
		 * Add privacy policy content for the privacy policy page.
		 *
		 * @param section mixed $section section.
		 * @return string void
		 */
		public function get_privacy_message( $section ) {

			$privacy_content_path = YITH_YWEV_VIEWS_PATH . '/privacy/html-policy-content-' . $section . '.php';

			if ( file_exists( $privacy_content_path ) ) {

				ob_start();

				include $privacy_content_path;

				return ob_get_clean();

			}

			return '';

		}

		/**
		 * Woocommerce_privacy_erase_order_personal_data_call_back
		 * GDPR erase order_metas to the filter hook of WooCommerce to erase personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param erasure_enabled mixed $erasure_enabled erasure_enabled.
		 * @param order mixed           $order order.
		 * @return boolean
		 */
		public function woocommerce_privacy_erase_order_personal_data_call_back( $erasure_enabled, $order ) {

			if ( $erasure_enabled ) {

				$order->update_meta_data( 'yweu_billing_vat', wp_privacy_anonymize_data( 'text', $order->get_meta( 'yweu_billing_vat', true ) ) );
				$order->update_meta_data( 'ywev_vat_exemption_amount', wp_privacy_anonymize_data( 'text', $order->get_meta( 'ywev_vat_exemption_amount', true ) ) );

				$order->update_meta_data( 'ywev_COUNTRY', wp_privacy_anonymize_data( 'address_country', $order->get_meta( 'ywev_COUNTRY', true ) ) );
				$order->update_meta_data( 'ywev_STATE', wp_privacy_anonymize_data( 'address_state', $order->get_meta( 'ywev_STATE', true ) ) );
				$order->update_meta_data( 'ywev_CITY', wp_privacy_anonymize_data( 'address_city', $order->get_meta( 'ywev_CITY', true ) ) );
				$order->update_meta_data( 'ywev_POST_CODE', wp_privacy_anonymize_data( 'text', $order->get_meta( 'ywev_POST_CODE', true ) ) );
				$order->update_meta_data( 'ywev_GEO_COUNTRY', wp_privacy_anonymize_data( 'address_country', $order->get_meta( 'ywev_GEO_COUNTRY', true ) ) );
				$order->update_meta_data( 'ywev_IP_ADDRESS', wp_privacy_anonymize_data( 'ip', $order->get_meta( 'ywev_IP_ADDRESS', true ) ) );

				$order->update_meta_data( 'ywev_country_confirmed', wp_privacy_anonymize_data( 'text', $order->get_meta( 'ywev_country_confirmed', true ) ) );

			}

			return $erasure_enabled;

		}
		/**
		 * Woocommerce_privacy_erase_customer_personal_data_props_call_back
		 * GDPR add user_meta to the filter hook of WooCommerce to erase personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 * @param array_meta_to_export mixed $array_meta_to_export user_meta.
		 * @return array_meta_to_export
		 */
		public function woocommerce_privacy_erase_customer_personal_data_props_call_back( $array_meta_to_export ) {

			$array_meta_to_export['billing_yweu_vat'] = esc_html__( 'VAT number', 'yith-woocommerce-eu-vat' );

			return $array_meta_to_export;

		}

		/**
		 * GDPR erase the value user_meta to add to the filer hook of WooCommerce to erase personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param erased boolean  $erased erased.
		 * @param prop string     $prop meta_user.
		 * @param customer object $customer customer.
		 * @return string
		 */
		public function woocommerce_privacy_erase_customer_personal_data_prop_call_back( $erased, $prop, $customer ) {

			$array_props = array(
				'billing_yweu_vat',
			);

			if ( in_array( $prop, $array_props, true ) ) {

				if ( get_user_meta( $customer->get_id(), $prop, true ) ) {
					update_user_meta( $customer->get_id(), $prop, '' );
					$erased = true;
				} else {
					$erased = false;
				}
			}

			return $erased;

		}


		/**
		 * GDPR add user_meta to the filter hook of WooCommerce to export personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param  array $array_meta_to_export user_meta.
		 * @return array
		 */
		public function woocommerce_privacy_export_customer_personal_data_props_call_back( $array_meta_to_export ) {

			$array_meta_to_export['billing_yweu_vat'] = esc_html__( 'VAT number', 'yith-woocommerce-eu-vat' );

			return $array_meta_to_export;

		}

		/**
		 * GDPR retrieve the value user_meta to add to the filer hook of WooCommerce to export personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param value string    $value value of meta_user.
		 * @param prop string     $prop meta_user.
		 * @param customer object $customer customer.
		 * @return string
		 */
		public function woocommerce_privacy_export_customer_personal_data_prop_value_call_back( $value, $prop, $customer ) {

			$array_props = array(
				'billing_yweu_vat',
			);

			return ( in_array( $prop, $array_props, true ) ? get_user_meta( $customer->get_id(), $prop, true ) : $value );

		}

		/**
		 * GDPR add order_meta to the filter hook of WooCommerce to export personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param  array $array_meta_to_export meta_orders.
		 * @return array
		 */
		public function woocommerce_privacy_export_order_personal_data_props_call_back( $array_meta_to_export ) {

			$array_meta_to_export['yweu_billing_vat']          = esc_html__( 'VAT number', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_vat_exemption_amount'] = esc_html__( 'Reverse charge amount', 'yith-woocommerce-eu-vat' );

			$array_meta_to_export['ywev_COUNTRY']     = esc_html__( 'Customer country', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_STATE']       = esc_html__( 'Customer state', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_CITY']        = esc_html__( 'Customer city', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_POST_CODE']   = esc_html__( 'Customer post code', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_GEO_COUNTRY'] = esc_html__( 'Geolocalized country:', 'yith-woocommerce-eu-vat' );
			$array_meta_to_export['ywev_IP_ADDRESS']  = esc_html__( 'Customer ip address', 'yith-woocommerce-eu-vat' );

			$array_meta_to_export['ywev_country_confirmed'] = esc_html__( 'Country confirmation', 'yith-woocommerce-eu-vat' );

			return $array_meta_to_export;

		}

		/**
		 * GDPR retrieve the value order_meta to add to the filer hook of WooCommerce to export personal order data associated with an email address.
		 *
		 * @since 1.3.3
		 *
		 * @param value string $value value of meta_order.
		 * @param prop string  $prop meta_order.
		 * @param order object $order order.
		 * @return string
		 */
		public function woocommerce_privacy_export_order_personal_data_prop_call_back( $value, $prop, $order ) {

			$array_props = array(
				'yweu_billing_vat',
				'ywev_vat_exemption_amount',
				'ywev_COUNTRY',
				'ywev_STATE',
				'ywev_CITY',
				'ywev_POST_CODE',
				'ywev_GEO_COUNTRY',
				'ywev_IP_ADDRESS',
				'ywev_country_confirmed',
			);

			return ( in_array( $prop, $array_props, true ) ? $order->get_meta( $prop, true ) : $value );

		}

	}

}

new YITH_WooCommerce_EU_VAT_Privacy();
