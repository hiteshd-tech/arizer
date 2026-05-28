<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Base_Rule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\IRule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for customer address.
 *
 * @since 2.2.0.230714
 */
abstract class Customer_Address_Validator extends Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	public function get_validator_type(): string {
		return 'customer_address';
	}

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
	abstract protected function get_customer_address(string $address_type, Data_Validation_Settings $data): array;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result {
		$validation_result = Definitions::RES_VALIDATION_PASS;

		// Check if the customer address from the billing section is blacklisted
		$address = $this->get_customer_address('billing', $data);

		$this->logger->info(__('Checking customer address (billing data) against blacklist rules...', Definitions::TEXT_DOMAIN), [
			'Address 1' => $address['address_1'],
			'Address 2' => $address['address_2'],
			'City' => $address['city'],
			'Country' => $address['country'],
			'Province' => $address['province'],
			'Post Code' => $address['postcode'],
		]);

		if($this->is_customer_address_blacklisted($address)) {
			$validation_result = Definitions::ERR_ADDRESS_BLACKLISTED;
		}

		// If the customer name in the billing address passes the checks, repeat them for the
		// name in the shipping address
		if($validation_result === Definitions::RES_VALIDATION_PASS){
			// Check if the customer address from the shipping section is blacklisted
			$address = $this->get_customer_address('shipping', $data);

			$this->logger->info(__('Checking customer address (shipping data) against blacklist rules...', Definitions::TEXT_DOMAIN), [
				'Address 1' => $address['address_1'],
				'Address 2' => $address['address_2'],
				'City' => $address['city'],
				'Country' => $address['country'],
				'Province' => $address['province'],
				'Post Code' => $address['postcode'],
			]);

			if($this->is_customer_address_blacklisted($address)) {
				$validation_result = Definitions::ERR_ADDRESS_BLACKLISTED;
			}
		}

		return new Rule_Validation_Result($validation_result, '', [
			Definitions::PLACEHOLDER_ADDRESS => implode(', ', array_filter(array_values($address))),
		]);
	}

/**
	 * Returns a value indicating if the customer address used to place an order has
	 * been blacklisted.
	 *
	 * @param string phone_number The customer address to validate.
	 * @return bool
	 */
	protected function is_customer_address_blacklisted(array $address): bool {
		$value_is_blacklisted = false;

		// Process each rule until a match is found
		foreach($this->validation_rules as $current_rule) {
			$blacklisted_address_elements = explode('||', $current_rule);

			/* Extract the values to blacklist, in the following order:
			 * - ADDRESS 1
			 * - ADDRESS 2
			 * - CITY
			 * - COUNTY/PROVINCE/STATE CODE
			 * - COUNTRY
			 * - POSTCODE
			 */
			$blacklisted_address_elements = array_map('trim', [
				'address_1' => array_shift($blacklisted_address_elements),
				'address_2' => array_shift($blacklisted_address_elements),
				'city' => array_shift($blacklisted_address_elements),
				'province' => array_shift($blacklisted_address_elements),
				'country' => array_shift($blacklisted_address_elements),
				'postcode' => array_shift($blacklisted_address_elements),
			]);

			// We start with a blacklisted status of "true" for each rule, because it will allow us to
			// stop at the first NON-MATCHING element in the rule
			$value_is_blacklisted = true;
			foreach($blacklisted_address_elements as $key => $value) {
				if(!empty($value)) {
					// All the elements in the blacklist rule must match
					$value_is_blacklisted = $value_is_blacklisted && $this->value_matches_target($address[$key], $value);
				}

				// Stop the processing of the rule as soon as one of the elements in the blacklist
				// rule DOESN'T match the input address. All the elements MUST match for a positive blacklisting.
				if(!$value_is_blacklisted) {
					break;
				}
			}

			// Stop the processing of further rules as soon as a matching rule is found
			if($value_is_blacklisted) {
				break;
			}
		}

		if($value_is_blacklisted) {
			// Add a "notice" log entry when a value matching a blacklist rule is found. This will allow
			// to always generate a log of blacklisting events, even when the debug mode is disabled
			$this->logger->notice(__('Blacklisted value found, checkout blocked.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $address,
				'Matching Rule' => $current_rule,
			]);
		}
		else {
			$this->logger->debug(__('Blacklist rules processed without a match, no action taken.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $address,
			]);
		}

		return $value_is_blacklisted;
	}
}
