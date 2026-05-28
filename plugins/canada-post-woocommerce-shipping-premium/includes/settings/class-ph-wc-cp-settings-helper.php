<?php
/**
 * Settings helper for WooCommerce Canada Post Shipping Plugin with Print Label.
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

/**
 * PH_WC_CP_Settings_Helper Class
 */
class PH_WC_CP_Settings_Helper {

	/**
	 * Plugin settings
	 *
	 * @var array
	 */
	public $settings;

	/**
	 * Constructor for the class.
	 *
	 * Initializes the class instance with the provided instance ID.
	 *
	 * @param string $instance_id Optional. The unique ID for the instance. Default is an empty string.
	 */
	public function __construct( $instance_id = '' ) {

		// Canada Post settings specifically zones.
		if ( ! empty( $instance_id ) ) {

			$settings         = get_option( 'woocommerce_' . PH_WC_CP_SHIPPING_ZONE . '_' . $instance_id . '_settings', null );
			$cp_configuration = ph_wc_cp_zone_configuration();

			$canada_post_zone_settings = array(

				'title'                       => ! empty( $settings['title'] ) ? $settings['title'] : $cp_configuration['method_title'],
				'services'                    => ! empty( $settings['services'] ) ? $settings['services'] : array(),
				'shipping_method_instance_id' => ! empty( $settings['shipping_method_instance_id'] ) && 'yes' === $settings['shipping_method_instance_id'] ? true : false,
			);

			$this->settings = $canada_post_zone_settings;

		} else {

			$settings         = get_option( 'woocommerce_' . WF_CANADAPOST_ID . '_settings', null );
			$cp_configuration = ph_wc_cp_global_configuration();

			$canada_post_settings = array(

				// General Tab Settings.
				'merchant_username'                    => ! empty( $settings['merchant_username'] ) ? $settings['merchant_username'] : '',
				'merchant_password'                    => ! empty( $settings['merchant_password'] ) ? $settings['merchant_password'] : '',
				'customer_number'                      => ! empty( $settings['customer_number'] ) ? $settings['customer_number'] : '',
				'zonos_id'                      	   => ! empty( $settings['zonos_id'] ) ? $settings['zonos_id'] : '',

				// True - Live and False - Test.
				'production'                           => ! empty( $settings['production'] ) && 'yes' === $settings['production'] ? true : false,
				'contract_number'                      => ! empty( $settings['contract_number'] ) ? $settings['contract_number'] : '',
				'payment_method'                       => ! empty( $settings['payment_method'] ) ? $settings['payment_method'] : 'Account',
				'debug'                                => ! empty( $settings['debug'] ) && 'yes' === $settings['debug'] ? true : false,
				'silent_debug'                         => ! empty( $settings['silent_debug'] ) && 'yes' === $settings['silent_debug'] ? true : false,
				'origin'                               => ! empty( $settings['origin'] ) ? $settings['origin'] : '',
				'sender_name'                          => ! empty( $settings['sender_name'] ) ? $settings['sender_name'] : '',
				'sender_company_name'                  => ! empty( $settings['sender_company_name'] ) ? htmlspecialchars( $settings['sender_company_name'] ) : '-',
				'sender_contact_phone'                 => ! empty( $settings['sender_contact_phone'] ) ? $settings['sender_contact_phone'] : '',
				'sender_contact_email'                 => ! empty( $settings['sender_contact_email'] ) ? $settings['sender_contact_email'] : '',
				'sender_address_line1'                 => ! empty( $settings['sender_address_line1'] ) ? htmlspecialchars( $settings['sender_address_line1'] ) : '',
				'sender_city'                          => ! empty( $settings['sender_city'] ) ? htmlspecialchars( $settings['sender_city'] ) : '',
				'sender_state'                         => ! empty( $settings['sender_state'] ) ? htmlspecialchars( $settings['sender_state'] ) : '',
				'package_encryption'                   => ! empty( $settings['package_encryption'] ) && 'yes' === $settings['package_encryption'] ? true : false,

				// Rates Tab Settings.
				'enabled'                              => ! empty( $settings['enabled'] ) && 'yes' === $settings['enabled'] ? true : false,
				'title'                                => ! empty( $settings['title'] ) ? $settings['title'] : $cp_configuration['method_title'],
				'availability'                         => ! empty( $settings['availability'] ) ? $settings['availability'] : 'all',
				'countries'                            => ! empty( $settings['countries'] ) ? $settings['countries'] : array(),
				'canada_post_rate_caching'             => $settings['canada_post_rate_caching'] ?? '24',
				'show_delivery_time'                   => ! empty( $settings['show_delivery_time'] ) && 'yes' === $settings['show_delivery_time'] ? true : false,
				'delivery_time_delay'                  => ! empty( $settings['delivery_time_delay'] ) ? $settings['delivery_time_delay'] : '',
				'options'                              => ! empty( $settings['options'] ) ? $settings['options'] : array(),
				'd2po_max_limit'                       => ! empty( $settings['d2po_max_limit'] ) ? (int) $settings['d2po_max_limit'] : 50,
				'quote_type'                           => ! empty( $settings['quote_type'] ) ? $settings['quote_type'] : array(),
				'use_cost'                             => ! empty( $settings['use_cost'] ) ? $settings['use_cost'] : 'due',
				'adjustment_code'                      => ! empty( $settings['adjustment_code'] ) ? $settings['adjustment_code'] : array( 'AUTDISC', 'FUELSC', 'NCNTGST', 'V1DISC', 'PROMODISC', 'PLATFMDISC', 'NEWREGDISC', 'SAADJ' ),
				'offer_rates'                          => ! empty( $settings['offer_rates'] ) ? $settings['offer_rates'] : 'all',
				'services'                             => ! empty( $settings['services'] ) ? $settings['services'] : array(),
				'conversion_rate'                      => ! empty( $settings['conversion_rate'] ) ? $settings['conversion_rate'] : '1',
				'fallback'                             => ! empty( $settings['fallback'] ) ? $settings['fallback'] : '',

				// Lettermail and Letterpost Tab Settings.
				'lettermail'                           => ! empty( $settings['lettermail'] ) ? $settings['lettermail'] : array(),
				'letterpost'                           => ! empty( $settings['letterpost'] ) ? $settings['letterpost'] : array(),
				'lettermail_packing_method'            => ! empty( $settings['lettermail_packing_method'] ) ? $settings['lettermail_packing_method'] : 'per_item',
				'lettermail_boxes'                     => $settings['lettermail_boxes'] ?? array(),
				'letterpost_boxes'                     => $settings['letterpost_boxes'] ?? array(),

				// Labels Tab Settings.
				'output_format'                        => ! empty( $settings['output_format'] ) ? $settings['output_format'] : '8.5x11',
				'create_qr_code'                       => ! empty( $settings['create_qr_code'] ) && 'yes' === $settings['create_qr_code'] ? true : false,
				'reason_for_export'                    => ! empty( $settings['reason_for_export'] ) ? $settings['reason_for_export'] : 'SOG',
				'other_reason'                         => ! empty( $settings['other_reason'] ) ? $settings['other_reason'] : '',
				'forced_shipping_canada'               => ! empty( $settings['forced_shipping_canada'] ) ? $settings['forced_shipping_canada'] : '',
				'forced_shipping_usa'                  => ! empty( $settings['forced_shipping_usa'] ) ? $settings['forced_shipping_usa'] : '',
				'forced_international'                 => ! empty( $settings['forced_international'] ) ? $settings['forced_international'] : '',
				'bulk_commercial_invoice'              => ! empty( $settings['bulk_commercial_invoice'] ) && 'yes' === $settings['bulk_commercial_invoice'] ? true : false,
				'on_shipment'                          => ! empty( $settings['on_shipment'] ) && 'yes' === $settings['on_shipment'] ? 'true' : 'false',
				'on_exception'                         => ! empty( $settings['on_exception'] ) && 'yes' === $settings['on_exception'] ? 'true' : 'false',
				'on_delivery'                          => ! empty( $settings['on_delivery'] ) && 'yes' === $settings['on_delivery'] ? 'true' : 'false',
				'create_return_label_automatically'    => ! empty( $settings['create_return_label_automatically'] ) && 'yes' === $settings['create_return_label_automatically'] ? true : false,
				'allow_print_return_label_on_customer_order_page' => ! empty( $settings['allow_print_return_label_on_customer_order_page'] ) && 'yes' === $settings['allow_print_return_label_on_customer_order_page'] ? true : false,
				'ph_show_all_shipping_methods'         => ! empty( $settings['ph_show_all_shipping_methods'] ) && 'yes' === $settings['ph_show_all_shipping_methods'] ? true : false,
				'add_trackingpin_shipmentid'           => ! empty( $settings['add_trackingpin_shipmentid'] ) && 'yes' === $settings['add_trackingpin_shipmentid'] ? true : false,
				'ph_custom_message'                    => ! empty( $settings['ph_custom_message'] ) ? $settings['ph_custom_message'] : '',
				'recipient_name_in_commercial_invoice' => ! empty( $settings['recipient_name_in_commercial_invoice'] ) && 'yes' === $settings['recipient_name_in_commercial_invoice'] ? true : false,
				'enable_usd_conversion'                => ! empty( $settings['enable_usd_conversion'] ) && 'yes' === $settings['enable_usd_conversion'] ? true : false,
				'usd_conversion_rate'                  => ! empty( $settings['usd_conversion_rate'] ) ? $settings['usd_conversion_rate'] : 1,
				'discounted_rate'                      => ! empty( $settings['discounted_rate'] ) && 'yes' === $settings['discounted_rate'] ? true : false,
				'zero_discount_rate'                   => ! empty( $settings['zero_discount_rate'] ) ? $settings['zero_discount_rate'] : '1',
				'fixed_commercial_invoice'             => ! empty( $settings['fixed_commercial_invoice'] ) ? $settings['fixed_commercial_invoice'] : '',
				'auto_email_label'                     => ! empty( $settings['auto_email_label'] ) ? $settings['auto_email_label'] : array(),
				'email_subject'                        => ! empty( $settings['email_subject'] ) ? $settings['email_subject'] : 'Shipment Label For Your Order',
				'email_content'                        => ! empty( $settings['email_content'] ) ? $settings['email_content'] : '<div>Please Download the Label</div>',

				// Packaging Tab Settings.
				'packing_method'                       => ! empty( $settings['packing_method'] ) ? $settings['packing_method'] : 'per_item',
				'packing_algorithm'                    => ! empty( $settings['packing_algorithm'] ) ? $settings['packing_algorithm'] : 'volume_based',
				'max_weight'                           => ! empty( $settings['max_weight'] ) ? $settings['max_weight'] : '',
				'weight_packing_process'               => ! empty( $settings['weight_packing_process'] ) ? $settings['weight_packing_process'] : 'pack_descending',
				'boxes'                                => ! empty( $settings['boxes'] ) ? $settings['boxes'] : array(),
				'volumetric_weight'                    => ! empty( $settings['volumetric_weight'] ) && 'yes' === $settings['volumetric_weight'] ? true : false,
				'default_manual_packing'               => ! empty( $settings['default_manual_packing'] ) && 'yes' === $settings['default_manual_packing'] ? true : false,

				// Package Templates Tab Settings.
				'enable_manual_packages'               => ! empty( $settings['enable_manual_packages'] ) && 'yes' === $settings['enable_manual_packages'] ? true : false,
				'manual_packages'                      => ! empty( $settings['manual_packages'] ) ? $settings['manual_packages'] : array(),

				// Pickup Tab Settings.
				'pickup'                               => ! empty( $settings['pickup'] ) && 'yes' === $settings['pickup'] ? true : false,
				'pickup_point_id'                      => ! empty( $settings['pickup_point_id'] ) ? $settings['pickup_point_id'] : '',
			);

			$this->settings = $canada_post_settings;
		}
	}
}