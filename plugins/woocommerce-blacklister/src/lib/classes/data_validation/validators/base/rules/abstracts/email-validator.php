<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Base_Rule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\IRule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for email addresses.
 *
 * @since 2.2.0.230714
 */
abstract class Email_Validator extends Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	public function get_validator_type(): string {
		return 'email';
	}

	/**
	 * Given a set of data, it returns the email address from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return string
	 * @since 2.2.0.230714
	 */
	abstract protected function get_email(Data_Validation_Settings $data): string;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result {
		$validation_result = Definitions::RES_VALIDATION_PASS;

		// Check if the billing email address is blacklisted
		$billing_email = $this->get_email($data);

		if(!empty($billing_email) && $this->is_email_blacklisted($billing_email)) {
			$validation_result = Definitions::ERR_EMAIL_BLACKLISTED;
		}

		return new Rule_Validation_Result($validation_result, '', [
			Definitions::PLACEHOLDER_EMAIL => $billing_email,
		]);
	}

/**
	 * Returns a value indicating if the email address used to place an order has
	 * been blacklisted.
	 *
	 * @param string email The email address to validate.
	 * @return bool
	 */
	protected function is_email_blacklisted(string $email): bool {
		$this->logger->info(__('Checking email address against blacklist rules...', Definitions::TEXT_DOMAIN), [
			'Email' => $email,
		]);

		$value_is_blacklisted = false;

		// Process each rule until a match is found
		foreach($this->validation_rules as $current_rule) {
			$value_is_blacklisted = $this->value_matches_target($email, $current_rule);

			if($value_is_blacklisted) {
				break;
			}
		}

		if($value_is_blacklisted) {
			// Add a "notice" log entry when a value matching a blacklist rule is found. This will allow
			// to always generate a log of blacklisting events, even when the debug mode is disabled
			$this->logger->notice(__('Blacklisted value found, checkout blocked.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $email,
				'Matching Rule' => $current_rule,
			]);
		}
		else {
			$this->logger->debug(__('Blacklist rules processed without a match, no action taken.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $email,
			]);
		}

		return $value_is_blacklisted;
	}
}
