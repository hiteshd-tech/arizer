<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

/**
 * Implements a base class to store and handle the messages returned by the
 * plugin. This class is used to extend the basic functionalities provided by
 * standard WP_Error class.
 */
class Definitions {
	// @var string The menu slug for plugin's settings page.
	const MENU_SLUG = 'aelia_woocommerce_blacklister';
	// @var string The plugin slug
	const PLUGIN_SLUG = 'aelia-woocommerce-blacklister';
	// @var string The plugin text domain
	const TEXT_DOMAIN = 'aelia-woocommerce-blacklister';

	// Legacy Licensing feature removed

	const PLACEHOLDER_EMAIL = '{email_address}';
	const PLACEHOLDER_IP_ADDR = '{ip_address}';
	const PLACEHOLDER_PHONE_NUMBER = '{phone_number}';
	const PLACEHOLDER_CUSTOMER_NAME = '{customer_name}';
	const PLACEHOLDER_ADDRESS = '{address}';

	// Error codes
	const RES_VALIDATION_PASS = 'PASS';

	// @since 2.2.0.230714
	const RES_VALIDATION_SKIPPED = 'SKIP';
	const RES_VALIDATION_BLACKLISTED = 'BLACKLISTED';

	const ERR_EMAIL_BLACKLISTED = 1000;
	const ERR_IP_BLACKLISTED = 1001;
	const ERR_USER_BLACKLISTED = 1002;
	const ERR_PHONE_NUMBER_BLACKLISTED = 1003;
	const ERR_CUSTOMER_NAME_BLACKLISTED = 1004;
	const ERR_ADDRESS_BLACKLISTED = 1005;

	// Checkout validation error codes
	// @since 2.2.0.230714
	const ERR_INVALID_CHECKOUT_OBJECT = 3001;
}
