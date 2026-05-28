<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Definitions;
use Aelia\WC\Blacklister\Settings;
use Aelia\WC\Blacklister\WC_Aelia_Blacklister;

/**
 * Describes the result of a validation.
 *
 * @since 2.2.0.230714
 */
class Rule_Validation_Result extends \WP_Error {
	/**
	 * Stores an arrays of "child" validation results. This allows to use a single
	 * instance of this class to pass around the result returned by multiple validation
	 * rules.
	 *
	 * @var array
	 * @since 2.2.0.230714
	 */
	protected $rule_validation_results = [];

	/**
	 * Stores an arrays of "child" validation results whose result is not PASS, nor
	 * SKIPPED.
	 *
	 * @var array
	 * @since 2.2.0.230714
	 */
	protected $rule_validation_blacklist_matches = [];

	/**
	 * Returns the instance of the settings controller used by the Blacklister.
	 *
	 * @return Settings
	 */
	protected static function settings() {
		return WC_Aelia_Blacklister::settings();
	}

	/**
	 * Returns the error message to display to the visitor when the checkout is
	 * blocked by a blacklist.
	 *
	 * @param int error_code The error code indicating the reason why the checkout has been blocked.
	 * @param array $error_data Additional data that can be used to generate the error code. This can be
	 * passed as a key/value array, where the key is the placeholder and the value is the value to replace it with.
	 * @return string
	 * @since 2.2.0.230714
	 */
	public function get_blocking_message(string $error_code = '', array $error_data = []): string {
		if(empty($error_code)) {
			$error_code = $this->get_error_code();
		}

		if(empty($error_data)) {
			$error_data = $this->get_error_data();
		}

		$code_field_map = array(
			Definitions::ERR_EMAIL_BLACKLISTED => Settings::FIELD_BLACKLISTED_EMAIL_MESSAGE,
			Definitions::ERR_IP_BLACKLISTED => Settings::FIELD_BLACKLISTED_IP_MESSAGE,
			Definitions::ERR_PHONE_NUMBER_BLACKLISTED => Settings::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE,
			Definitions::ERR_CUSTOMER_NAME_BLACKLISTED => Settings::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE,
			Definitions::ERR_ADDRESS_BLACKLISTED => Settings::FIELD_BLACKLISTED_ADDRESS_MESSAGE,
		);

		$settings_field_id = $code_field_map[$error_code] ?? '';

		// Fetch the message matchin the field ID
		$message = trim(static::settings()->get($settings_field_id));

		// If no valid message has been configured, take the default one
		if(empty($message)) {
			$message = WC_Aelia_Blacklister::messages()->get_message($error_code);
		}

		// Replace the placeholders in the error message with the matching value
		// @since 2.0.0.221209
		foreach($error_data as $placeholder => $value) {
			$message = str_replace($placeholder, $value, $message);
		}

		return (string)$message;
	}

	/**
	 * Adds a validation result to the list store by this class.
	 *
	 * @param Rule_Validation_Result $rule_validation_result
	 * @return void
	 * @since 2.2.0.230714
	 */
	public function add_rule_validation_result(Rule_Validation_Result $rule_validation_result): void {
		$this->rule_validation_results[] = $rule_validation_result;

		// If the result indicates a blacklist match (i.e. not a PASS or a SKIP), add it to the list
		// of blacklist matches
		if(!in_array($rule_validation_result->get_error_code(), [Definitions::RES_VALIDATION_PASS, Definitions::RES_VALIDATION_SKIPPED])) {
			$this->rule_validation_blacklist_matches[] = $rule_validation_result;
		}
	}

	/**
	 * Returns the list of validation results stored by this class.
	 *
	 * @param bool $only_blacklist_matches If set to true, the method will only return the validation
	 * results that indicate a match with a blacklist rule.
	 * @return array
	 * @since x,x
	 */
	public function get_rule_validation_results(bool $only_blacklist_matches = true): array {
		return $only_blacklist_matches ? $this->rule_validation_blacklist_matches : $this->rule_validation_results;
	}

	/**
	 * Returns a code that indicates the result of the validation.
	 *
	 * @return string
	 */
	public function get_rule_validation_code(): string {
		// If an error code was set against this validation result, return it as it is
		$error_code = (string)$this->get_error_code();

		// If the error code is empty, it most likely means that this result is used as a wrapper for
		// a list of rule results. In this case, we can determine an error code on the fly with a simple
		// check:
		// - If the instance contains one or more validation results that indicate a blacklist match,
		//   then the validatin code should be BLACKLISTED.
		// - If the instance does not contain ANY validation results that indicate a blacklist match,
		//   then the validatin code should be PASS.
		if(empty($error_code)) {
			$error_code = empty($this->get_rule_validation_results(true)) ? Definitions::RES_VALIDATION_PASS : Definitions::RES_VALIDATION_BLACKLISTED;
		}

		return $error_code;
	}
}