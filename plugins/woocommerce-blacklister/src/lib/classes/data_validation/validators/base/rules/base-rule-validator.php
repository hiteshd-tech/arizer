<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Definitions;

/**
 * Base rule validator class.
 */
abstract class Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	abstract public function get_validator_type(): string;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	abstract public function validate(Data_Validation_Settings $data): Rule_Validation_Result;

	/**
	 * A list of rules that will be used to validate the checkout.
	 *
	 * @var array
	 */
	protected $validation_rules = [];

	/**
	 * The instance of a logger class.
	 *
	 * @var Aelia\WC\Logger
	 */
	protected $logger;

	/**
	 * Class constructor.
	 *
	 * @param array $validation_rules
	 * @param Aelia\WC\Logger $logger
	 */
	public function __construct(array $validation_rules, \Aelia\WC\Logger $logger) {
		$this->validation_rules = $this->remove_rule_comments($validation_rules);
		$this->logger = $logger;
	}

	/**
	 * Remove comment lines from the list of patterns.
	 *
	 * @param array patterns
	 * @return array
	 * @since 0.9.8.170525
	 */
	protected function remove_rule_comments(array $rules): array {
		foreach($rules as $idx => $rule) {
			if(strpos(trim($rule), '#') === 0) {
				unset($rules[$idx]);
			}
		}
		// Also remove all empty rules, as they could be misinterpreted as a "catch all" rule
		// @since 2.0.1.221218
		return array_filter($rules);
	}

	/**
	 * Indicates if an input value matches the one passed as a parameter.
	 *
	 * @param string $input_value
	 * @param string $compare_to_value A value to which the input will be compared, or
	 * a regular expression.
	 * @return boolean
	 */
	protected function value_matches_target(string $input_value, string $compare_to_value): bool {
		$value_matches_target = false;

		// Remove trailing comment and spaces, if any
		$compare_to_value = trim(preg_replace('~//.*$~', '', $compare_to_value));

		if(strpos($compare_to_value, '/') === false) {
			// If the "compare to" value does not contain slashes, it's a simple text, and we can compare as it is

			$this->logger->info(__('Comparing input value with target value (plain match)...', Definitions::TEXT_DOMAIN), [
				'Input Value' => $input_value,
				'Comparison Value' => $compare_to_value,
			]);

			$value_matches_target = (strcasecmp($input_value, $compare_to_value) === 0);
		}
		else {
			// If the "compare to" contains slashes, it's considered a regular expression
			$this->logger->info(__('Comparing input value with regular expression...', Definitions::TEXT_DOMAIN), [
				'Input Value' => $input_value,
				'Comparison Regex' => $compare_to_value,
			]);

			// If the Regex ends with a slash, append an "i" to make it case-insensitive
			// @since 2.1.0.230704
			if(mb_substr($compare_to_value, -1) === '/') {
				$compare_to_value .= 'i';
			}

			// IMPORTANT
			// This should suppress the warnings raised by invalid regular expressions. This is done deliberately, as the
			// method already takes care of intercepting an invalid regex and adding a log entry to inform the administrators
			$regex_result = @preg_match($compare_to_value, $input_value);

			// A result of FALSE indicates that the regular expression is not valid
			if($regex_result === false) {
				$this->logger->alert(implode(' ', [
						__('An error occurred while processing the regular expression.', Definitions::TEXT_DOMAIN),
						__('Please check that the regular expression is valid.', Definitions::TEXT_DOMAIN),
				]), [
					'Comparison Regex' => $compare_to_value,
				]);
			}
			else {
				$value_matches_target = (bool)$regex_result;
			}
		}
		return $value_matches_target;
	}
}
