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

	'oss-settings' => array(
		array(
			'name' => __( 'Settings', 'yith-woocommerce-eu-vat' ),
			'type' => 'title',
			'desc' => '',
		),
		'ywev_oss_force'                         => array(
			'id'        => 'ywev_oss_force',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Force OSS procedure', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Enable to force the application of the OSS procedure in your cross-border sales to other EU countries, automatically applying the local VAT of the buyer\'s country.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
		),
		'ywev_monitor_oss_threshold'              => array(
			'id'        => 'ywev_monitor_oss_threshold',
			'type'      => 'yith-field',
			'yith-type' => 'onoff',
			'name'      => __( 'Monitor OSS threshold', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Enable to see the sales threshold for current and preceding calendar year.', 'yith-woocommerce-eu-vat' ),
			'default'   => 'no',
		),
		'ywev_oss_threshold'                      => array(
			'id'        => 'ywev_oss_threshold',
			'type'      => 'yith-field',
			'yith-type' => 'custom',
//			'name'      => __( 'OSS Threshold', 'yith-woocommerce-eu-vat' ),
			'action'    => 'yith_ywev_print_threshold_field',
		),
		'ywev_get_oss_report_type'                => array(
			'id'        => 'ywev_get_oss_report_type',
			'type'      => 'yith-field',
			'yith-type' => 'radio',
			'name'      => __( 'OSS report format', 'yith-woocommerce-eu-vat' ),
			'desc'      => __( 'Select if you want to display the OSS report grouped by country, or if you prefer to display each order where the OSS is applied.', 'yith-woocommerce-eu-vat' ),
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
