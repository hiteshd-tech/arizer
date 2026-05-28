<?php
namespace Aelia\WC\Blacklister\Data_Validation\Checkout;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Base_Validator;
use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Intercepts the checkout process to validate the data entered by the customer.
 *
 * @since 2.2.0.230714
 */
class Checkout_Validator extends Base_Validator {
	/**
	 * Adds an error to WooCommerce, so that it can be displayed to the customer during
	 * the checkout process.
	 *
	 * @param string $error_message The error message to display.
	 * @param string $blacklisted_element The element that triggered the blacklist error.
	 * @since 2.2.0.230714
	 */
	protected function add_woocommerce_checkout_error($error_message, $blacklisted_element): void {
		// Allow 3rd parties to alter the error message
		// @since 1.0.1.190129
		$error_message = wp_kses_post(apply_filters('wc_aelia_blacklister_error_message', $error_message, $blacklisted_element));

		if(!empty($error_message)) {
			wc_add_notice($error_message, 'error');
		}
	}

	/**
	 * Runs the validation process, returning the result.
	 *
	 * @param Data_Validation_Settings $data The checkout/order data to be validated.
	 * @return Rule_Validation_Result
	 */
	public function run_validation(Data_Validation_Settings $data): Rule_Validation_Result {
		// Ensure that the data received contains a valid checkout object. If not,
		// the validation cannot be performed
		if(!$data->checkout instanceof \WC_Checkout) {
			$this->logger->alert(esc_html(implode(' ', [
														__('The checkout validation logic was called with invalid data.', Definitions::TEXT_DOMAIN),
														__('The checkout property must be an instance of the "WC_Checkout" class.', Definitions::TEXT_DOMAIN),
														__('Validation skipped.', Definitions::TEXT_DOMAIN),
														])), [
				'Received Data' => $data,
			]);

			// Return a result stating that the validation was skipped. This will allow the
			// checkout to proceed, without throwing errors. The site administrators will have
			// to inspect the log to see that no validation actually occurred
			return new Rule_Validation_Result(Definitions::RES_VALIDATION_SKIPPED);
		}

		return $this->validate_checkout($data);
	}

	/**
	 * Validates the checkout to ensure that the visitor is not blacklisted.
	 *
	 * @param Data_Validation_Settings $data The checkout/order data to be validated.
	 * @return Rule_Validation_Result
	 */
	public function validate_checkout(Data_Validation_Settings $data): Rule_Validation_Result {
		// Initialise the validation result without a code. The code will depend on the actual
		// result of the rule validation
		$checkout_validation_result = new Rule_Validation_Result();

		$validators_rules = [
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Checkout\Email_Validator' => $this->settings->get_blacklisted_emails(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Checkout\IP_Address_Validator' => $this->settings->get_blacklisted_ip_addresses(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Checkout\Phone_Number_Validator' => $this->settings->get_blacklisted_phone_numbers(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Checkout\Customer_Name_Validator' => $this->settings->get_blacklisted_customer_names(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Checkout\Customer_Address_Validator' => $this->settings->get_blacklisted_addresses(),
		];

		foreach($validators_rules as $validator_class => $rules) {
			if(!class_exists($validator_class)) {
				$this->logger->alert(__('Invalid checkout validator class specified.', Definitions::TEXT_DOMAIN), [
					'Class' => $validator_class,
				]);
				continue;
			}

			// Initialise the current validator, passing the rules that belong to it
			$validator = new $validator_class($rules, $this->logger);
			// Run the validation logic
			$rule_validation_result = $validator->validate($data);

			// Intercept validation errors and use them to show a message on the frontend.
			//
			// If the rule returns either a "PASS" or a "SKIP" result, move on to the next rule.
			// @since 2.2.0.230714
			if(!in_array($rule_validation_result->get_error_code(), [Definitions::RES_VALIDATION_PASS, Definitions::RES_VALIDATION_SKIPPED])) {
				$this->add_woocommerce_checkout_error($rule_validation_result->get_blocking_message(), $validator->get_validator_type());

				// Add the result to the list of results that will be returned by this method
				// @since 2.2.0.230714
				$checkout_validation_result->add_rule_validation_result($rule_validation_result);

				// Trigger an action to allow 3rd parties to act when a match is found
				// @deprecated 2.2.0.230714
				do_action('wc_aelia_blacklister_rule_match', $rule_validation_result, $validator, $rules, $data->checkout);

				// Trigger an action to allow 3rd parties to act when a match is found
				// @since 2.2.0.230714
				do_action('wc_aelia_blacklister_checkout_validator_rule_match', $rule_validation_result, $validator, $rules, $data);

				// Stop at the first match by default. Allow 3rd party to change this
				if(apply_filters('wc_aelia_blacklister_stop_at_first_match', true)) {
					break;
				}
			}
		}

		return $checkout_validation_result;
	}
}
