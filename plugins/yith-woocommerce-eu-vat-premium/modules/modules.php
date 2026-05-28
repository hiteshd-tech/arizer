<?php
/**
 * Modules list.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'oss' => array(
		'name'         => _x( 'One-Stop Shop (OSS)', 'Module name', 'yith-woocommerce-eu-vat' ),
		'description'  => __( 'If your cross-border sales to other EU Member States remain under €10,000 in the current and preceding calendar year, you can apply your store registered country’s VAT rules. If your sales are above this threshold, by enabling this module you can apply the local VAT of the buyer\'s country to accomplish with
 the OSS rules.', 'yith-woocommerce-eu-vat' ),
		'needs_reload' => true,
	),
	'ioss' => array(
		'name'         => _x( 'Import One-Stop Shop (IOSS) ', 'Module name', 'yith-woocommerce-eu-vat' ),
		'description'  => __( 'If your base country is outside the EU and you are registered in the IOSS procedure, enable this module to not charge the VAT to the customers inside the EU, when the sales are above 150€.', 'yith-woocommerce-eu-vat' ),
		'needs_reload' => true,
	),
);
