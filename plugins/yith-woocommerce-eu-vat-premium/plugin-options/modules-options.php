<?php
/**
 * Modules options
 *
 */

defined( 'ABSPATH' ) || exit(); // Exit if accessed directly.

return array(
	'modules' => array(
		'modules-tab' => array(
			'type'   => 'custom_tab',
			'action' => 'yith_ywev_print_modules_tab',
		),
	),
);