<?php
namespace Aelia\WC\Blacklister\Data_Validation\Order;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Base_Validator;
use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Processes an order to validate the data entered by the customer.
 *
 * @since 2.2.0.230714
 */
class Order_Validator extends Base_Validator {
	/**
	 * Runs the validation process, returning the result.
	 *
	 * @param Data_Validation_Settings $data The checkout/order data to be validated.
	 * @return Rule_Validation_Result
	 */
	public function run_validation(Data_Validation_Settings $data): Rule_Validation_Result {
		// Ensure that the data received contains a valid order object. If not,
		// the validation cannot be performed
		if(!$data->order instanceof \WC_Order) {
			$this->logger->alert(esc_html(implode(' ', [
														__('The order validation logic was called with invalid data.', Definitions::TEXT_DOMAIN),
														__('The order property must be an instance of the "WC_Order" class.', Definitions::TEXT_DOMAIN),
														__('Validation skipped.', Definitions::TEXT_DOMAIN),
														])), [
				'Received Data' => $data,
			]);

			// Return a result stating that the validation was skipped. This will allow the
			// order to proceed, without throwing errors. The site administrators will have
			// to inspect the log to see that no validation actually occurred
			return new Rule_Validation_Result(Definitions::RES_VALIDATION_SKIPPED);
		}

		return $this->validate_order($data);
	}

	/**
	 * Validates the order to ensure that the visitor is not blacklisted.
	 *
	 * @param Data_Validation_Settings $data The checkout/order data to be validated.
	 * @return Rule_Validation_Result
	 */
	public function validate_order(Data_Validation_Settings $data): Rule_Validation_Result {
		// Start with the assumption that the validation will pass. If not, the result will
		// change depending on the matching blacklist rule
		$order_validation_result = new Rule_Validation_Result();

		$validators_rules = [
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Order\Email_Validator' => $this->settings->get_blacklisted_emails(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Order\IP_Address_Validator' => $this->settings->get_blacklisted_ip_addresses(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Order\Phone_Number_Validator' => $this->settings->get_blacklisted_phone_numbers(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Order\Customer_Name_Validator' => $this->settings->get_blacklisted_customer_names(),
			'\Aelia\WC\Blacklister\Data_Validation\Rules\Order\Customer_Address_Validator' => $this->settings->get_blacklisted_addresses(),
		];

		foreach($validators_rules as $validator_class => $rules) {
			if(!class_exists($validator_class)) {
				$this->logger->alert(__('Invalid order validator class specified.', Definitions::TEXT_DOMAIN), [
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
				// Add the result to the list of results that will be returned by this method
				// @since 2.2.0.230714
				$order_validation_result->add_rule_validation_result($rule_validation_result);

				// Trigger an action to allow 3rd parties to act when a match is found
				// @since 2.2.0.230714
				do_action('wc_aelia_blacklister_order_validator_rule_match', $rule_validation_result, $validator, $rules, $data);

				// Stop at the first match by default. Allow 3rd party to change this
				if(apply_filters('wc_aelia_blacklister_stop_at_first_match', true)) {
					break;
				}
			}
		}

		return $order_validation_result;
	}
}
