<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

/**
 * Handles the settings for the Blacklister plugin and provides convenience
 * methods to read and write them.
 */
class Settings extends \Aelia\WC\Settings {
	/*** Settings Key ***/
	// @var string The key to identify plugin settings amongst WP options.
	const SETTINGS_KEY = 'wc_aelia_blacklister';

	/*** Settings fields ***/
	const FIELD_BLACKLISTED_EMAILS = 'blacklisted_emails';
	const FIELD_BLACKLISTED_IP_ADDRESSES = 'blacklisted_ip_addresses';
	const FIELD_BLACKLISTED_PHONE_NUMBERS = 'blacklisted_phone_numbers';
	const FIELD_BLACKLISTED_CUSTOMER_NAMES = 'blacklisted_customer_names';
	const FIELD_BLACKLISTED_ADDRESSES = 'blacklisted_addresses';

	const FIELD_BLACKLISTED_EMAIL_MESSAGE = 'blacklisted_email_message';
	const FIELD_BLACKLISTED_IP_MESSAGE = 'blacklisted_ip_message';
	const FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE = 'blacklisted_phone_number_message';
	const FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE = 'blacklisted_customer_name_message';
	const FIELD_BLACKLISTED_ADDRESS_MESSAGE = 'blacklisted_address_message';

	// @since 2.0.0.221209
	const FIELD_DEBUG_MODE_ENABLED = 'debug_mode';

	/**
	 * Returns the default settings for the plugin. Used mainly at first
	 * installation.
	 *
	 * @param string key If specified, method will return only the setting identified
	 * by the key.
	 * @param mixed default The default value to return if the setting requested
	 * via the "key" argument is not found.
	 * @return array|mixed The default settings, or the value of the specified
	 * setting.
	 *
	 * @see WC_Aelia_Settings:default_settings().
	 */
	public function default_settings($key = null, $default = null) {
		$default_options = array(
			self::FIELD_BLACKLISTED_EMAILS => '',
			self::FIELD_BLACKLISTED_IP_ADDRESSES => '',
			self::FIELD_BLACKLISTED_EMAIL_MESSAGE => __('Email address "' . Definitions::PLACEHOLDER_EMAIL . '" is blacklisted.', $this->textdomain),
			self::FIELD_BLACKLISTED_IP_MESSAGE => __('IP address "' . Definitions::PLACEHOLDER_IP_ADDR . '" is blacklisted.', $this->textdomain),

			self::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE => __('Phone number "' . Definitions::PLACEHOLDER_PHONE_NUMBER . '" is blacklisted.', $this->textdomain),
			self::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE => __('Customer name "' . Definitions::PLACEHOLDER_CUSTOMER_NAME . '" is blacklisted.', $this->textdomain),
			self::FIELD_BLACKLISTED_ADDRESS_MESSAGE => __('Address "' . Definitions::PLACEHOLDER_ADDRESS . '" is blacklisted.', $this->textdomain),

			// @since 2.0.0.221209
			self::FIELD_DEBUG_MODE_ENABLED => false,
		);

		if(empty($key)) {
			return $default_options;
		}
		else {
			return $default_options[$key] ?? $default;
		}
	}

	/**
	 * Returns an array containing the email addresses that have been blacklisted.
	 *
	 * @return array
	 */
	public function get_blacklisted_emails(): array {
		// Allow 3rd parties to filter the list of blacklisted emails
		// @since 1.1.15.220804
		return array_filter(explode("\n", apply_filters('wc_aelia_blacklister_get_blacklisted_emails', $this->current_settings(self::FIELD_BLACKLISTED_EMAILS))));
	}

	/**
	 * Returns an array containing the IP addresses that have been blacklisted.
	 *
	 * @return array
	 */
	public function get_blacklisted_ip_addresses(): array {
		// Allow 3rd parties to filter the list of blacklisted IP addresses
		// @since 1.1.15.220804
		return array_filter(explode("\n", apply_filters('wc_aelia_blacklister_get_blacklisted_ip_addresses', $this->current_settings(self::FIELD_BLACKLISTED_IP_ADDRESSES))));
	}

	/**
	 * Returns an array containing the phone numbers that have been blacklisted.
	 *
	 * @return array
	 */
	public function get_blacklisted_phone_numbers(): array {
		// Allow 3rd parties to filter the list of blacklisted phone numbers
		// @since 1.1.15.220804
		return array_filter(explode("\n", apply_filters('wc_aelia_blacklister_get_blacklisted_phone_numbers', $this->current_settings(self::FIELD_BLACKLISTED_PHONE_NUMBERS))));
	}

	/**
	 * Returns an array containing the customer names that have been blacklisted.
	 *
	 * @return array
	 */
	public function get_blacklisted_customer_names(): array {
		// Allow 3rd parties to filter the list of blacklisted customer names
		// @since 1.1.15.220804
		return array_filter(explode("\n", apply_filters('wc_aelia_blacklister_get_blacklisted_customer_names', $this->current_settings(self::FIELD_BLACKLISTED_CUSTOMER_NAMES))));
	}

	/**
	 * Returns an array containing the addresses that have been blacklisted.
	 *
	 * @return array
	 */
	public function get_blacklisted_addresses(): array {
		// Allow 3rd parties to filter the list of blacklisted addresses
		// @since 1.1.15.220804
		return array_filter(explode("\n", apply_filters('wc_aelia_blacklister_get_blacklisted_addresses', $this->current_settings(self::FIELD_BLACKLISTED_ADDRESSES))));
	}

	/**
	 * Indicates if debug mode is active.
	 *
	 * @return bool
	 * @since 2.0.0.221209
	 */
	public function debug_mode(): bool {
		return ($this->current_settings(self::FIELD_DEBUG_MODE_ENABLED, false) == '1');
	}

	/**
	 * Validates the settings specified via the Options page.
	 *
	 * @param array settings An array of settings.
	 */
	public function validate_settings($settings) {
		$processed_settings = $this->current_settings();

		$blacklisted_emails = isset($settings[self::FIELD_BLACKLISTED_EMAILS]) ? $settings[self::FIELD_BLACKLISTED_EMAILS] : array();
		$processed_settings[self::FIELD_BLACKLISTED_EMAILS] = $this->cleanup_entries($blacklisted_emails);

		$blacklisted_ip_addresses = isset($settings[self::FIELD_BLACKLISTED_IP_ADDRESSES]) ? $settings[self::FIELD_BLACKLISTED_IP_ADDRESSES] : array();
		$processed_settings[self::FIELD_BLACKLISTED_IP_ADDRESSES] = $this->cleanup_entries($blacklisted_ip_addresses);

		$blacklisted_phone_numbers = isset($settings[self::FIELD_BLACKLISTED_PHONE_NUMBERS]) ? $settings[self::FIELD_BLACKLISTED_PHONE_NUMBERS] : array();
		$processed_settings[self::FIELD_BLACKLISTED_PHONE_NUMBERS] = $this->cleanup_entries($blacklisted_phone_numbers);

		$blacklisted_customer_names = isset($settings[self::FIELD_BLACKLISTED_CUSTOMER_NAMES]) ? $settings[self::FIELD_BLACKLISTED_CUSTOMER_NAMES] : array();
		$processed_settings[self::FIELD_BLACKLISTED_CUSTOMER_NAMES] = $this->cleanup_entries($blacklisted_customer_names);

		$blacklisted_addresses = isset($settings[self::FIELD_BLACKLISTED_ADDRESSES]) ? $settings[self::FIELD_BLACKLISTED_ADDRESSES] : array();
		$processed_settings[self::FIELD_BLACKLISTED_ADDRESSES] = $this->cleanup_entries($blacklisted_addresses);

		// Validate messages to display when a user is blocked
		if($this->validate_messages($settings) === true) {
			$processed_settings[self::FIELD_BLACKLISTED_EMAIL_MESSAGE] = $settings[self::FIELD_BLACKLISTED_EMAIL_MESSAGE];
			$processed_settings[self::FIELD_BLACKLISTED_IP_MESSAGE] = $settings[self::FIELD_BLACKLISTED_IP_MESSAGE];
			$processed_settings[self::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE] = $settings[self::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE];
			$processed_settings[self::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE] = $settings[self::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE];
			$processed_settings[self::FIELD_BLACKLISTED_ADDRESS_MESSAGE] = $settings[self::FIELD_BLACKLISTED_ADDRESS_MESSAGE];
		}

		// Debug mode
		// @since 2.0.0.221209
		$processed_settings[self::FIELD_DEBUG_MODE_ENABLED] = $settings[self::FIELD_DEBUG_MODE_ENABLED] ?? 0;

		// Return the array processing any additional functions filtered by this action.
		return apply_filters('wc_aelia_blacklister_validate_settings', $processed_settings, $settings);
	}

	/**
	 * Class constructor.
	 */
	public function __construct($settings_key = self::SETTINGS_KEY,
															$textdomain = '',
															\Aelia\WC\Settings_Renderer $renderer = null) {
		if(empty($renderer)) {
			// Instantiate the render to be used to generate the settings page
			$renderer = new \Aelia\WC\Settings_Renderer();
		}
		parent::__construct($settings_key, $textdomain, $renderer);

		add_action('admin_init', array($this, 'init_settings'));

		// If no settings are registered, save the default ones
		if($this->load() === null) {
			$this->save();
		}
	}

	/**
	 * Cleans up the list of blacklist rules, removing duplicates and empty ones.
	 *
	 * @param string $entries The list of rules entered by the user.
	 * @return string
	 */
	protected function cleanup_entries($entries): string {
		$entries_list = explode("\n", str_replace("\r", '', $entries));
		$entries_list = array_unique(array_filter($entries_list, 'strlen'));

		return implode("\n", $entries_list);
	}

	/*** Validation methods ***/
	protected function validate_messages($settings) {
		$result = true;

		$field_error_messages = array(
			self::FIELD_BLACKLISTED_EMAIL_MESSAGE => __('Please enter an error message to be displayed when ' .
																									'visitor is blocked due to a blacklisted email address.',
																									$this->textdomain),
			self::FIELD_BLACKLISTED_IP_MESSAGE => __('Please enter an error message to be displayed when ' .
																							 'visitor is blocked due to a blacklisted IP address.',
																							 $this->textdomain),
			self::FIELD_BLACKLISTED_PHONE_NUMBERS => __('Please enter an error message to be displayed when ' .
																									'visitor is blocked due to a blacklisted phone number.',
																									$this->textdomain),
			self::FIELD_BLACKLISTED_CUSTOMER_NAMES => __('Please enter an error message to be displayed when ' .
																									 'visitor is blocked due to a blacklisted customer name.',
																									 $this->textdomain),
			self::FIELD_BLACKLISTED_ADDRESSES => __('Please enter an error message to be displayed when ' .
																							'visitor is blocked due to a blacklisted address.',
																							$this->textdomain),
		);

		foreach($field_error_messages as $field_id => $error_message) {
			$settings_message = trim(get_value($field_id, $settings));
			if(empty($settings_message)) {
				add_settings_error($this->_settings_key,
													 'invalid-' . $field_id,
													 $error_message);
				$result = false;
			}

			return $result;
		}
	}
}
