<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for customer names.
 *
 * @since 2.2.0.230714
 */
class Customer_Name_Validator extends \Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts\Customer_Name_Validator {
	/**
	 * Given an address type and the data from which to extract it, it returns an array with
	 * the following address elements:
	 * - First Name
	 * - Last Name
	 *
	 * @param string $address_type It can be "billing" or "shipping".
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return array
	 * @since 2.2.0.230714
	 */
	protected function get_customer_name(string $address_type, Data_Validation_Settings $data): array {
		switch($address_type) {
			case 'billing':
				// Fetch the customer address from the billing fields
				$address = array_map('strval', [
					'first_name' => $data->checkout->get_value('billing_first_name'),
					'last_name' => $data->checkout->get_value('billing_last_name'),
				]);
				break;
			case 'shipping':
				// Fetch the customer address from the shipping fields
				$address = array_map('strval', [
					'first_name' => $data->checkout->get_value('shipping_first_name'),
					'last_name' => $data->checkout->get_value('shipping_last_name'),
				]);
				break;
			default:
				$this->logger->warning(__('Invalid address type specified.', Definitions::TEXT_DOMAIN), [
					'Validator Type' => $this->get_validator_type(),
					'Address Type' => $address_type,
					'Validation Data' => $data,
				]);

				// If an invalid address type was specified, return an empty address
				$address = [
					'first_name' => '',
					'last_name' => '',
				];
		}

		return array_map('trim', $address);
	}
}
