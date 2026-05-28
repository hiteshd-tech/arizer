<?php
/**
 * Settings options
 *
 * @package YITH\GiftCards\PluginOptions
 */

defined( 'ABSPATH' ) || exit();

$sub_tabs = array(
	'ioss-settings'              => array(
		'title'              => _x( 'Settings', 'Tab title in plugin settings panel', 'yith-woocommerce-eu-vat' ),
		'yith-ywev-priority' => 20,
		'description'        => _x( 'Configure the Import One-Stop Shop (IOSS) module.', 'Tab description in plugin settings panel', 'yith-woocommerce-eu-vat' ),
	),
	'ioss-report'               => array(
		'title'              => _x( 'Report', 'Tab title in plugin settings panel', 'yith-woocommerce-eu-vat' ),
		'yith-ywev-priority' => 20,
		'description'        => _x( 'The report will show all the orders exported to customers inside the EU that have not exceeded €150.', 'Tab description in plugin settings panel', 'yith-woocommerce-eu-vat' ),
	),
);
$sub_tabs = apply_filters( 'yith_ywev_ioss_panel_settings_sub_tabs', $sub_tabs );
$sub_tabs = yith_ywev_filter_options(
	$sub_tabs,
	array(
		'sort'             => true,
		'default_priority' => 10,
	)
);

$options = array(
	'ioss' => array(
		'ioss-tabs' => array(
			'type'     => 'multi_tab',
			'nav-layout' => 'horizontal',
			'sub-tabs' => $sub_tabs,
		),
	),
);

return apply_filters( 'yith_ywev_ioss_options', $options );
