<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;

/**
 * Validator for phone numberes.
 *
 * @since 2.2.0.230714
 */
class Phone_Number_Validator extends \Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts\Phone_Number_Validator {
		/**
	 * Given a set of data, it returns the phone number from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the phone number.
	 * @return string
	 * @since 2.2.0.230714
	 */
	protected function get_phone_number(Data_Validation_Settings $data): string {
		return trim(strval($data->checkout->get_value('billing_phone')));
	}
}
