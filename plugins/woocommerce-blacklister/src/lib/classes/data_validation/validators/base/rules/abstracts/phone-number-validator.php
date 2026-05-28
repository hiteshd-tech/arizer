<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Base_Rule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\IRule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for phone numberes.
 *
 * @since 2.2.0.230714
 */
abstract class Phone_Number_Validator extends Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	public function get_validator_type(): string {
		return 'phone_number';
	}

	/**
	 * Given a set of data, it returns the phone number from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return string
	 * @since 2.2.0.230714
	 */
	abstract protected function get_phone_number(Data_Validation_Settings $data): string;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result {
		// Check if the billing phone number is blacklisted
		$billing_phone_number = $this->get_phone_number($data);

		$validation_result = Definitions::RES_VALIDATION_PASS;
		if(!empty($billing_phone_number) && $this->is_phone_number_blacklisted($billing_phone_number)) {
			$validation_result = Definitions::ERR_PHONE_NUMBER_BLACKLISTED;
		}

		return new Rule_Validation_Result($validation_result, '', [
			Definitions::PLACEHOLDER_PHONE_NUMBER => $billing_phone_number,
		]);
	}

/**
	 * Returns a value indicating if the phone number used to place an order has
	 * been blacklisted.
	 *
	 * @param string phone_number The phone number to validate.
	 * @return bool
	 */
	protected function is_phone_number_blacklisted(string $phone_number): bool {
		$this->logger->info(__('Checking phone number against blacklist rules...', Definitions::TEXT_DOMAIN), [
			'Phone Number' => $phone_number,
		]);

		$value_is_blacklisted = false;

		// Process each rule until a match is found
		foreach($this->validation_rules as $current_rule) {
			$value_is_blacklisted = $this->value_matches_target($phone_number, $current_rule);

			if($value_is_blacklisted) {
				break;
			}
		}

		if($value_is_blacklisted) {
			// Add a "notice" log entry when a value matching a blacklist rule is found. This will allow
			// to always generate a log of blacklisting events, even when the debug mode is disabled
			$this->logger->notice(__('Blacklisted value found, checkout blocked.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $phone_number,
				'Matching Rule' => $current_rule,
			]);
		}
		else {
			$this->logger->debug(__('Blacklist rules processed without a match, no action taken.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $phone_number,
			]);
		}

		return $value_is_blacklisted;
	}
}
