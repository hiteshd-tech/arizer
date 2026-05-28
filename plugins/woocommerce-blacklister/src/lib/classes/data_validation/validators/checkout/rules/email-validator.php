<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;

/**
 * Validator for email addresses.
 *
 * @since 2.2.0.230714
 */
class Email_Validator extends \Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts\Email_Validator {
	/**
	 * Given a set of data, it returns the email address from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return string
	 * @since 2.2.0.230714
	 */
	protected function get_email(Data_Validation_Settings $data): string {
		return trim(strval($data->checkout->get_value('billing_email')));
	}
}
