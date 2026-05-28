<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for customer address.
 *
 * @since 2.2.0.230714
 */
class Customer_Address_Validator extends \Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts\Customer_Address_Validator {
	/**
	 * Given an address type and the data from which to extract it, it returns an array with
	 * the following address elements:
	 * - Address 1
	 * - Address 2
	 * - City
	 * - Country
	 * - Province
	 * - Post Code
	 *
	 * @param string $address_type It can be "billing" or "shipping".
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return array
	 * @since 2.2.0.230714
	 */
	protected function get_customer_address(string $address_type, Data_Validation_Settings $data): array {
		switch($address_type) {
			case 'billing':
				// Fetch the customer address from the billing fields
				$address = array_map('strval', [
					'address_1' => $data->checkout->get_value('billing_address_1'),
					'address_2' => $data->checkout->get_value('billing_address_2'),
					'city' => $data->checkout->get_value('billing_city'),
					'country' => $data->checkout->get_value('billing_country'),
					'province' => $data->checkout->get_value('billing_state'),
					'postcode' => $data->checkout->get_value('billing_postcode'),
				]);
				break;
			case 'shipping':
				// Fetch the customer address from the shipping fields
				$address = array_map('strval', [
					'address_1' => $data->checkout->get_value('shipping_address_1'),
					'address_2' => $data->checkout->get_value('shipping_address_2'),
					'city' => $data->checkout->get_value('shipping_city'),
					'country' => $data->checkout->get_value('shipping_country'),
					'province' => $data->checkout->get_value('shipping_state'),
					'postcode' => $data->checkout->get_value('shipping_postcode'),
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
					'address_1' => '',
					'address_2' => '',
					'city' => '',
					'country' => '',
					'province' => '',
					'postcode' => '',
				];
		}

		return $address;
	}
}
