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

	'ioss-settings' => array(
		array(
			'name' => __( 'Settings', 'yith-woocommerce-eu-vat' ),
			'type' => 'title',
			'desc' => '',
		),
		'ywev_ioss_threshold'                     => array(
			'id'        => 'ywev_ioss_threshold',
			'type'      => 'yith-field',
			'yith-type' => 'number',
			'name'      => __( 'IOSS threshold', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Change the IOSS threshold value based on your currency. By default, the value is 150€ but if you are using a different currency, you have to add the converted value.', 'yith-woocommerce-eu-vat' ),
			'default'   => '150',
		),
		'ywev_ioss_shipping_tax_exemption'        => array(
			'id'        => 'ywev_ioss_shipping_tax_exemption',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Apply the VAT exemption to the shipping', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'If the order is above the IOSS threshold, do not charge the VAT from the shipping cost.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'yes',
		),
		'ywev_ioss_message'                       => array(
			'id'        => 'ywev_ioss_message',
			'type'      => 'yith-field',
			'yith-type' => 'textarea',
			'name'      => __( 'IOSS exemption message', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Set the message to show in the checkout when the VAT is exempted due to the IOSS.', 'yith-woocommerce-eu-vat' ),
			'default'   => __( 'Above IOSS limit (VAT & duties will be collected by delivery service)', 'yith-woocommerce-eu-vat' ),
		),
		'ywev_get_ioss_report_type'               => array(
			'id'        => 'ywev_get_ioss_report_type',
			'type'      => 'yith-field',
			'yith-type' => 'radio',
			'name'      => __( 'IOSS report format', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Select if you want to display the IOSS report grouped by country, or if you prefer to display each order where the IOSS is applied.', 'yith-woocommerce-eu-vat' ),
			'options'   => array(
				'by_order'   => __( 'By order', 'yith-woocommerce-eu-vat' ),
				'by_country' => __( 'By country', 'yith-woocommerce-eu-vat' ),
			),
			'default'   => 'by_order',
		),
		array(
			'type' => 'sectionend',
		),
	),
);


return apply_filters( 'yith_ywev_tab_options', $general_settings );
