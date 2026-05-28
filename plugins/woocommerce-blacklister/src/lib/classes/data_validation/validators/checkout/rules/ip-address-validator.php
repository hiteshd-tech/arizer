<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\IP2Location;

/**
 * Validator for IP addresses.
 *
 * @since 2.2.0.230714
 */
class IP_Address_Validator extends \Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts\IP_Address_Validator {
	/**
	 * Given a set of data, it returns the customer's IP address from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return string
	 * @since 2.2.0.230714
	 */
	protected function get_customer_ip_address(Data_Validation_Settings $data): string {
		return (string)IP2Location::factory()->get_visitor_ip_address();
	}
}
