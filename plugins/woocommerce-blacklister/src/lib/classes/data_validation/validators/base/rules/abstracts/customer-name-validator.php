<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Base_Rule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\IRule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for customer names.
 *
 * @since 2.2.0.230714
 */
abstract class Customer_Name_Validator extends Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	public function get_validator_type(): string {
		return 'customer_name';
	}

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
	abstract protected function get_customer_name(string $address_type, Data_Validation_Settings $data): array;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result {
		$validation_result = Definitions::RES_VALIDATION_PASS;

		// Check if the customer name from the billing section is blacklisted
		$customer_name = $this->get_customer_name('billing', $data);
		$first_name = $customer_name['first_name'];
		$last_name = $customer_name['last_name'];

		$this->logger->info(__('Checking customer name (billing data) against blacklist rules...', Definitions::TEXT_DOMAIN), [
			'First Name' => $first_name,
			'Last Name' => $last_name,
		]);

		if($this->is_customer_name_blacklisted($first_name, $last_name)) {
			$validation_result = Definitions::ERR_CUSTOMER_NAME_BLACKLISTED;
		}

		// If the customer name in the billing address passes the checks, repeat them for the
		// name in the shipping address
		if($validation_result === Definitions::RES_VALIDATION_PASS){
			// Check if the customer name from the shipping section is blacklisted
			$customer_name = $this->get_customer_name('shipping', $data);
			$first_name = $customer_name['first_name'];
			$last_name = $customer_name['last_name'];

			$validation_result = Definitions::RES_VALIDATION_PASS;

			$this->logger->info(__('Checking customer name (shipping data) against blacklist rules...', Definitions::TEXT_DOMAIN), [
				'First Name' => $first_name,
				'Last Name' => $last_name,
			]);

			if($this->is_customer_name_blacklisted($first_name, $last_name)) {
				$validation_result = Definitions::ERR_CUSTOMER_NAME_BLACKLISTED;
			}
		}

		return new Rule_Validation_Result($validation_result, '', [
			Definitions::PLACEHOLDER_CUSTOMER_NAME => "{$first_name} {$last_name}",
		]);
	}

	/**
	 * Returns a value indicating if the customer name used to place an order has
	 * been blacklisted.
	 *
	 * @param string phone_number The customer name to validate.
	 * @return bool
	 */
	protected function is_customer_name_blacklisted(string $first_name, string $last_name): bool {
		$value_is_blacklisted = false;

		// Process each rule until a match is found
		foreach($this->validation_rules as $current_rule) {
			$blacklisted_name_elements = explode('||', $current_rule);

			// Check the blacklisting of customer's first name
			$blacklisted_first_name = trim(array_shift($blacklisted_name_elements));
			if(!empty($blacklisted_first_name)) {
				$value_is_blacklisted = $this->value_matches_target($first_name, $blacklisted_first_name);
			}

			// If customer's first name is blacklisted and a surname to be blacklisted
			// was also specified, check that one as well
			$blacklisted_last_name = trim(array_shift($blacklisted_name_elements));
			if($value_is_blacklisted && !empty($blacklisted_last_name)) {
				$value_is_blacklisted = $this->value_matches_target($last_name, $blacklisted_last_name);
			}


			if($value_is_blacklisted) {
				break;
			}
		}

		if($value_is_blacklisted) {
			// Add a "notice" log entry when a value matching a blacklist rule is found. This will allow
			// to always generate a log of blacklisting events, even when the debug mode is disabled
			$this->logger->notice(__('Blacklisted value found, checkout blocked.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => [$first_name, $last_name],
				'Matching Rule' => $current_rule,
			]);
		}
		else {
			$this->logger->debug(__('Blacklist rules processed without a match, no action taken.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => [$first_name, $last_name],
			]);
		}

		return $value_is_blacklisted;
	}
}
