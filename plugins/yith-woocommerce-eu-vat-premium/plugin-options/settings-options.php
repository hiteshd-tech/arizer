<?php
/**
 * This file belongs to the YIT Plugin Framework.
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\templates\plugin-options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly


$general_settings = array(

	'settings' => array(
		array(
			'name' => __( 'General settings', 'yith-woocommerce-eu-vat' ),
			'type' => 'title',
		),
		'ywev_eu_vat_field_label'                 => array(
			'name'      => __( 'EU VAT field label', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the text to use as label for the field EU VAT in checkout page', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_eu_vat_field_label',
			'default'   => __( 'VAT number', 'yith-woocommerce-eu-vat' ),
			'type'      => 'yith-field',
			'yith-type' => 'text',
		),
		'ywev_eu_vat_field_placeholder'           => array(
			'name'      => __( 'EU VAT field placeholder', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the text to use as placeholder for the field EU VAT in checkout page', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_eu_vat_field_placeholder',
			'default'   => __( 'Enter your VAT number', 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
		),
		'ywev_eu_vat_field_description'           => array(
			'name'      => __( 'EU VAT field description', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the text to use as description for the field EU VAT in checkout page', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_eu_vat_field_description',
			'default'   => __( 'European companies with valid EU VAT number will be exempt of VAT.', 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
		),
		'ywev_mandatory_vat_number'               => array(
			'id'        => 'ywev_mandatory_vat_number',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Set VAT as mandatory', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Enable to set VAT field as mandatory.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
		),
		'ywev_missing_vat_number_message'         => array(
			'id'        => 'ywev_missing_vat_number_message',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
			'name'      => __( 'Mandatory VAT notice', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the message to show when the mandatory VAT number is not provided', 'yith-woocommerce-eu-vat' ),
			'default'   => __( 'The VAT number is mandatory, please fill the VAT number field.', 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
			'deps'      => array(
				'id'    => 'ywev_mandatory_vat_number',
				'value' => 'yes',
			),
		),
		'ywev_busy_reponse'                       => array(
			'name'      => __( 'Hide VAT field if VIES server is down', 'yith-woocommerce-eu-vat' ),
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'id'        => 'ywev_busy_reponse',
			'desc'      => __( 'Enable to hide the VAT field in the checkout, if the VIES server used to validate the VAT, is not responding.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
		),
		'ywev_forbid_checkout'                    => array(
			'name'      => __( 'Prevent orders from EU customers', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Enable to prevent purchases from EU users.', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_forbid_checkout',
			'default'   => 'no',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
		),
		'ywev_forbid_warning_message'             => array(
			'name'      => __( 'EU customers warning in cart', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_forbid_warning_message',
			'default'   => __( 'For EU area customers.<br>Due to EU VAT law terms, some products may be not purchasable.', 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
			'desc'      => __( 'Set an alert to show on the cart page for EU customers.', 'yith-woocommerce-eu-vat' ),
			'deps'      => array(
				'id'    => 'ywev_forbid_checkout',
				'value' => 'yes',
			),
		),
		'ywev_forbid_error_message'               => array(
			'name'      => __( 'EU customers error message on the checkout page', 'yith-woocommerce-eu-vat' ),
			'id'        => 'ywev_forbid_error_message',
			'default'   => __( "This order can't be accepted due to EU VAT laws. This shop doesn't allow EU area customers to purchase.", 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
			'desc'      => __( 'Set the error message to show on the checkout page for EU customers.', 'yith-woocommerce-eu-vat' ),
			'deps'      => array(
				'id'    => 'ywev_forbid_checkout',
				'value' => 'yes',
			),
		),
		'ywev_custom_base_location'               => array(
			'id'        => 'ywev_custom_base_location',
			'type'      => 'yith-field',
			'yith-type' => 'text',
			'name'      => __( 'Custom base locations', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Add comma separated country codes that will be used as base location(s) instead of the base location(s) specified in the WooCommerce settings.', 'yith-woocommerce-eu-vat' ),
			'default'   => '',
		),
		'ywev_country_confirmation_message'       => array(
			'id'        => 'ywev_country_confirmation_message',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
			'name'      => __( 'Country confirmation message', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the message to show to EU customers when the IP address and the billing country do not match', 'yith-woocommerce-eu-vat' ),
			'default'   => __( 'Your IP Address does not match the billing country. In order to fit European VAT laws, you should confirm your billing country using the checkbox below.', 'yith-woocommerce-eu-vat' ),
			'css'       => 'width:80%; height: 90px;',
		),
		'ywev_enable_vat_number_same_country'     => array(
			'id'        => 'ywev_enable_vat_number_same_country',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Show the VAT number field to users of the store’s registered country', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Show the VAT number field to all EU customers even the ones coming from the same country as the shop base location.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
		),
		'ywev_disable_vat_exception_same_country' => array(
			'id'        => 'ywev_disable_vat_exception_same_country',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Disable VAT exemption in same country', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Disable the VAT exemption for companies from the shop-based country', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
			'deps'      => array(
				'id'    => 'ywev_enable_vat_number_same_country',
				'value' => 'yes',
			),
		),
		array(
			'type' => 'sectionend',
		),

	),
);


return apply_filters( 'yith_ywev_tab_options', $general_settings );
