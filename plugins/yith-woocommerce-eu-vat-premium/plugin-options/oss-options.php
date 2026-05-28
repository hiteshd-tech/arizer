<?php
/**
 * Settings options
 *
 * @package YITH\GiftCards\PluginOptions
 */

defined( 'ABSPATH' ) || exit();

$sub_tabs = array(
	'oss-settings'              => array(
		'title'              => _x( 'Settings', 'Tab title in plugin settings panel', 'yith-woocommerce-eu-vat' ),
		'yith-ywev-priority' => 20,
		'description'        => _x( 'Configure the One-Stop Shop (OSS) module.', 'Tab description in plugin settings panel', 'yith-woocommerce-eu-vat' ),
	),
	'oss-report'               => array(
		'title'              => _x( 'Report', 'Tab title in plugin settings panel', 'yith-woocommerce-eu-vat' ),
		'yith-ywev-priority' => 20,
		'description'        => _x( 'The report will show all the B2C orders placed in an EU Member State where the local VAT of the buyer was applied.', 'Tab description in plugin settings panel', 'yith-woocommerce-eu-vat' ),
	),
);
$sub_tabs = apply_filters( 'yith_ywev_oss_panel_settings_sub_tabs', $sub_tabs );
$sub_tabs = yith_ywev_filter_options(
	$sub_tabs,
	array(
		'sort'             => true,
		'default_priority' => 10,
	)
);

$options = array(
	'oss' => array(
		'oss-tabs' => array(
			'type'     => 'multi_tab',
			'nav-layout' => 'horizontal',
			'sub-tabs' => $sub_tabs,
		),
	),
);

return apply_filters( 'yith_ywev_oss_options', $options );
