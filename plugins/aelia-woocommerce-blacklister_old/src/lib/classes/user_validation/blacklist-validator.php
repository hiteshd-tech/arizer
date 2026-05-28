<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) exit; // Exit ifaccessed directly

/**
 * Handles the settings for the Blacklister plugin and provides convenience
 * methods to read and write them.
 */
class Blacklist_Validator extends \Aelia\WC\Base_Class {
	protected $log_id = Definitions::PLUGIN_SLUG;
	protected $text_domain = Definitions::TEXT_DOMAIN;

	/**
	 * The instance of the class used to process the checkout.
	 *
	 * @var WC_Checkout
	 * @since 0.9.5.170424
	 */
	protected $checkout;

	/**
	 * The data POSTed during checkout. Used for caching.
	 *
	 * @var array
	 * @since 0.9.5.170424
	 */
	protected $posted_data;

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->logger = WC_Aelia_Blacklister::instance()->get_logger();
	}

	/**
	 * Adds an error to WooCommerce, so that it can be displayed to the customer.
	 *
	 * @param string error_message The error message to display.
	 * @param string blacklisted_element The element that triggered the blacklist error.
	 */
	protected function add_woocommerce_error($error_message, $blacklisted_element) {
		// Allow 3rd parties to alter the error message
		// @since 1.0.1.190129
		$error_message = apply_filters('wc_aelia_blacklister_error_message', $error_message, $blacklisted_element);

		if(!empty($error_message)) {
			wc_add_notice($error_message, 'error');
		}
	}

	/**
	 * Remove comment lines from the list of patterns.
	 *
	 * @param array patterns
	 * @return array
	 * @since 0.9.8.170525
	 */
	protected function remove_comments($patterns) {
		foreach($patterns as $idx => $pattern) {
			if(strpos(trim($pattern), '#') === 0) {
				unset($patterns[$idx]);
			}
		}
		return $patterns;
	}

	/*
	 * Determines if an IP is located in a specific range as specified via several
	 * alternative formats.
	 *
	 * @param string ip The IP address to check against the range.
	 * Network ranges can be specified as:
	 * 1. Wildcard format: 1.2.3.*
	 * 2. CIDR format: 1.2.3/24  OR  1.2.3.4/255.255.255.0
	 * 3. Start-End IP format: 1.2.3.0-1.2.3.255
	 *
	 * @author Paul Gregg <pgregg@pgregg.com>
	 * @link http://www.pgregg.com/projects/php/ip_in_range/
	 */
	protected function ip_in_range($ip, $range) {
		if(strpos($range, '/') !== false) {
			// $Range is in IP/NETMASK format
			list($range, $netmask) = explode('/', $range, 2);
			if(strpos($netmask, '.') !== false) {
				// $netmask is a 255.255.0.0 format
				$netmask = str_replace('*', '0', $netmask);
				$netmask_dec = ip2long($netmask);

				return ((ip2long($ip) & $netmask_dec) == (ip2long($range) & $netmask_dec));
			}
			else {
				// $netmask is a CIDR size block
				// fix the range argument
				$x = explode('.', $range);
				while(count($x)<4) $x[] = '0';
				list($a,$b,$c,$d) = $x;
				$range = sprintf("%u.%u.%u.%u",
												 empty($a) ? '0' : $a,
												 empty($b) ? '0' : $b,
												 empty($c) ? '0' : $c,
												 empty($d) ? '0' : $d);
				$range_dec = ip2long($range);
				$ip_dec = ip2long($ip);

				// Use math to create the netmask
				$wildcard_dec = pow(2, (32-$netmask)) - 1;
				$netmask_dec = ~ $wildcard_dec;

				return (($ip_dec & $netmask_dec) == ($range_dec & $netmask_dec));
			}
		}
		else {
			// range might be 255.255.*.* or 1.2.3.0-1.2.3.255
			if(strpos($range, '*') !== false) {
				// a.b.*.* format
				// Just convert to A-B format by setting * to 0 for A and 255 for B
				$lower = str_replace('*', '0', $range);
				$upper = str_replace('*', '255', $range);
				$range = "$lower-$upper";
			}

			if(strpos($range, '-')!== false) {
				// A-B format
				list($lower, $upper) = explode('-', $range, 2);
				$lower_dec = (float)sprintf("%u",ip2long($lower));
				$upper_dec = (float)sprintf("%u",ip2long($upper));
				$ip_dec = (float)sprintf("%u",ip2long($ip));

				return (($ip_dec>=$lower_dec) && ($ip_dec<=$upper_dec));
			}
		}

		$e = new Exception(sprintf(__('Invalid IP range specified: "%s".',
																	$this->text_domain),
															 $range));
		throw $e;
	}

	/**
	 * Returns the settings contoller used by the blacklisted plugin.
	 *
	 * @return WC_Aelia_Settings
	 */
	protected function settings() {
		return WC_Aelia_Blacklister::settings();
	}

	/**
	 * Returns a value indicating if the email address used to place an order has
	 * been blacklisted.
	 *
	 * @param string email The email address to validate.
	 * @return bool
	 */
	protected function email_blacklisted($email) {
		$this->log(sprintf(__('Checking email address "%s" against blacklist...',
													$this->text_domain),
											 $email));

		$email_is_blacklisted = false;
		$blacklisted_emails = $this->remove_comments(explode("\n", $this->settings()->get_blacklisted_emails()));

		foreach($blacklisted_emails as $blacklisted_email) {
			// Remove trailing comment and spaces, if any
			$blacklisted_email = trim(preg_replace('~//.*$~', '', $blacklisted_email));

			if(strpos($blacklisted_email, '/') === false) {
				$this->log(sprintf(__('Checking against blacklisted email address "%s"...',
															$this->text_domain),
													 $blacklisted_email),
									 true);

				// If email address does not contain slashes, it's considered full address,
				// to compare as is
				$email_is_blacklisted = (strcasecmp($email, $blacklisted_email) == 0);
			}
			else {
				$this->log(sprintf(__('Checking against regular expression "%s"...',
															$this->text_domain),
													 $blacklisted_email),
									 true);

				// If email address contains slashes, it's considered a regular expression
				$regex_result = preg_match($blacklisted_email, $email);

				// A result of FALSE indicates that the regular expression is not valid
				if($regex_result === false) {
					$this->log(sprintf(__('An error occurred while checking email address ' .
																'against regular expression "%s". Please make sure ' .
																'that the regular expression is valid.',
																$this->text_domain),
														 $blacklisted_email));
				}
				else {
					$email_is_blacklisted = $regex_result;
				}
			}

			if($email_is_blacklisted) {
				break;
			}
		}

		$result_msg = $email_is_blacklisted ? 'Blacklisted.' : 'Passed.' ;
		$this->log(__($result_msg, $this->text_domain));

		return $email_is_blacklisted;
	}

	/**
	 * Returns a value indicating if the phone number used to place an
	 * order has been blacklisted.
	 *
	 * @param string email The phone number to validate.
	 * @return bool
	 */
	protected function phone_number_blacklisted($phone_number) {
		$this->log(sprintf(__('Checking phone number "%s" against blacklist...',
													$this->text_domain),
											 $phone_number));

		$phone_number_is_blacklisted = false;
		$blacklisted_phone_numbers = $this->remove_comments(explode("\n", $this->settings()->get_blacklisted_phone_numbers()));

		foreach($blacklisted_phone_numbers as $blacklisted_phone_number) {
			$phone_number_is_blacklisted = $this->value_matches($phone_number, $blacklisted_phone_number);

			if($phone_number_is_blacklisted) {
				break;
			}
		}

		$result_msg = $phone_number_is_blacklisted ? 'Blacklisted.' : 'Passed.';
		$this->log(__($result_msg, $this->text_domain));

		// Debug
		//var_dump($result_msg);die();

		return $phone_number_is_blacklisted;
	}

	protected function value_matches($input_value, $compare_to_value) {
		$matching = false;
		// Remove trailing comment and spaces, if any
		$compare_to_value = trim(preg_replace('~//.*$~', '', $compare_to_value));

		if(strpos($compare_to_value, '/') === false) {
			$this->log(sprintf(__('Checking against value "%s"...',
														$this->text_domain),
												 $compare_to_value),
								 true);

			// If the "compare to" value does not contain slashes, it's a
			// simple text, and we can compare as it is
			$matching = (strcasecmp($input_value, $compare_to_value) == 0);
		}
		else {
			$this->log(sprintf(__('Checking against regular expression "%s"...',
														$this->text_domain),
												 $compare_to_value),
								 true);

			// If the "compare to" contains slashes, it's considered a regular expression
			$regex_result = preg_match($compare_to_value, $input_value);

			// Debug
			//var_dump("COMPARING", $compare_to_value, $input_value, $regex_result);

			// A result of FALSE indicates that the regular expression is not valid
			if($regex_result === false) {
				$this->log(sprintf(__('An error occurred while checking input value ' .
															'against regular expression "%s". Please make sure ' .
															'that the regular expression is valid.',
															$this->text_domain),
													 $compare_to_value));
			}
			else {
				$matching = $regex_result;
			}
		}
		return $matching;
	}

	/**
	 * Returns a value indicating if the customer name used to place an
	 * order has been blacklisted.
	 *
	 * @param string email The phone number address to validate.
	 * @return bool
	 */
	protected function customer_name_blacklisted($first_name, $last_name) {
		$this->log(sprintf(__('Checking customer name "%s %s" against blacklist...',
													$this->text_domain),
											 $first_name,
											 $last_name));

		$blacklisted = false;
		$blacklisted_names = $this->remove_comments(explode("\n", $this->settings()->get_blacklisted_customer_names()));

		foreach($blacklisted_names as $blacklisted_name_elements) {
			$blacklisted_name_elements = explode('||', $blacklisted_name_elements);

			// Debug
			//var_dump($blacklisted_name_elements);

			// Check the blacklisting of customer's first name
			$blacklisted_first_name = trim(array_shift($blacklisted_name_elements));
			if(!empty($blacklisted_first_name)) {
				$blacklisted = $this->value_matches($first_name, $blacklisted_first_name);
			}

			// Debug
			//var_dump($first_name, $blacklisted_first_name, $blacklisted);die();

			// If customer's first name is blacklisted and a surname to be blacklisted
			// was also specified, check that one as well
			$blacklisted_last_name = trim(array_shift($blacklisted_name_elements));
			if($blacklisted && !empty($blacklisted_last_name)) {
				$blacklisted = $this->value_matches($last_name, $blacklisted_last_name);
			}
			// Debug
			//var_dump($last_name, $blacklisted_last_name, $blacklisted);die();

			if($blacklisted) {
				break;
			}
		}

		$result_msg = $blacklisted ? 'Blacklisted.' : 'Passed.';
		$this->log(__($result_msg, $this->text_domain));

		// Debug
		//var_dump($result_msg);die();

		return $blacklisted;
	}

	/**
	 * Returns a value indicating if the address used to place an
	 * order has been blacklisted.
	 *
	 * @param string email The phone number address to validate.
	 * @return bool
	 */
	protected function address_blacklisted($address) {
		$blacklisted = false;
		$this->log(sprintf(__('Checking customer name "%s" against blacklist...',
													$this->text_domain),
											 implode(', ', array_values($address))));

		$blacklisted_addresses = $this->remove_comments(explode("\n", $this->settings()->get_blacklisted_addresses()));

		foreach($blacklisted_addresses as $blacklisted_address_elements) {
			// Skip empty rows
			if(trim($blacklisted_address_elements) == '') {
				continue;
			}

			$blacklisted_address_elements = explode('||', $blacklisted_address_elements);

			/* Extract the values to blacklist, in the following order:
			 * - ADDRESS 1
			 * - ADDRESS 2
			 * - CITY
			 * - COUNTY/PROVINCE/STATE CODE
			 * - COUNTRY
			 * - POSTCODE
			 */
			$blacklisted_address_elements = array(
				'address_1' => array_shift($blacklisted_address_elements),
				'address_2' => array_shift($blacklisted_address_elements),
				'city' => array_shift($blacklisted_address_elements),
				'province' => array_shift($blacklisted_address_elements),
				'country' => array_shift($blacklisted_address_elements),
				'postcode' => array_shift($blacklisted_address_elements),
			);

			// Debug
			//var_dump($blacklisted_address_elements);

			$blacklisted = true;
			foreach($blacklisted_address_elements as $key => $value) {
				$value = trim($value);
				if(!empty($value)) {
					// All elements in the blacklist rule must match
					$blacklisted = $blacklisted && $this->value_matches($address[$key], $value);
				}
			}

			// Debug
			//var_dump($blacklisted_address_elements, $address, $blacklisted);die();

			if($blacklisted) {
				break;
			}
		}

		$result_msg = $blacklisted ? 'Blacklisted.' : 'Passed.';
		$this->log(__($result_msg, $this->text_domain));

		// Debug
		//var_dump($result_msg);die();

		return $blacklisted;
	}

	/**
	 * Returns the visitor's IP address, handling the case in which a standard
	 * reverse proxy is used.
	 *
	 * @return string
	 */
	protected function get_visitor_ip_address() {
		$visitor_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
		$visitor_ip = apply_filters('wc_aelia_blacklister_visitor_ip', $visitor_ip);
		return $visitor_ip;
	}

	/**
	 * Returns a value indicating if the IP address used to place an order has
	 * been blacklisted.
	 *
	 * @param string ip_address The IP address to validate.
	 * @return bool
	 */
	protected function ip_address_blacklisted($ip_address) {
		$this->log(sprintf(__('Checking IP address "%s" against blacklist...',
													$this->text_domain),
											 $ip_address));

		$ip_is_blacklisted = false;
		$blacklisted_ip_addresses = $this->remove_comments(explode("\n", $this->settings()->get_blacklisted_ip_addresses()));

		foreach($blacklisted_ip_addresses as $blacklisted_ip) {
			// Remove trailing comment and spaces, if any
			$blacklisted_ip = trim(preg_replace('~//.*$~', '', $blacklisted_ip));

			// TODO Handle IPv6
			if(preg_match('~[\*|\-|/]~', $blacklisted_ip) == 1) {
				// Blacklisted IP is a range
				try {
					$this->log(sprintf(__('Checking against blacklisted IP range "%s"...',
																$this->text_domain),
														 $blacklisted_ip),
										 true);

					$ip_is_blacklisted = $this->ip_in_range($ip_address, $blacklisted_ip);
				}
				catch(Exception $e) {
					$this->log($e->getMessage());
				}
			}
			else {
				$this->log(sprintf(__('Checking against blacklisted IP address "%s"...',
															$this->text_domain),
													 $blacklisted_ip),
									 true);
				// Blacklisted IP is a single address
				$ip_is_blacklisted = ($ip_address == $blacklisted_ip);
			}

			if($ip_is_blacklisted) {
				break;
			}
		}

		$result_msg = $ip_is_blacklisted ? 'Blacklisted.' : 'Passed.';
		$this->log(__($result_msg, $this->text_domain));

		return $ip_is_blacklisted;
	}

	/**
	 * Returns the error message to display to the visitor when the checkout is
	 * blocked by a blacklist.
	 *
	 * @param int error_code The error code indicating the reason why the checkout
	 * has been blocked.
	 * @return string
	 */
	protected function get_blocking_message($error_code) {
		$code_field_map = array(
			Messages::ERR_EMAIL_BLACKLISTED => Settings::FIELD_BLACKLISTED_EMAIL_MESSAGE,
			Messages::ERR_IP_BLACKLISTED => Settings::FIELD_BLACKLISTED_IP_MESSAGE,
			Messages::ERR_PHONE_NUMBER_BLACKLISTED => Settings::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE,
			Messages::ERR_CUSTOMER_NAME_BLACKLISTED => Settings::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE,
			Messages::ERR_ADDRESS_BLACKLISTED => Settings::FIELD_BLACKLISTED_ADDRESS_MESSAGE,
		);

		$settings_field_id = get_value($error_code, $code_field_map);
		// If no valid message has been configured, take the default one
		$message = trim($this->settings()->get($settings_field_id));
		if(empty($message)) {
			$message = WC_Aelia_Blacklister::messages()->get_message($error_code);
		}

		return $message;
	}

	protected function is_email_valid($checkout) {
		// Check if email is blacklisted
		$billing_email = $this->get_checkout_data('billing_email');
		if(!empty($billing_email) &&
			 $this->email_blacklisted($billing_email)) {

			$error_message = $this->get_blocking_message(Messages::ERR_EMAIL_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_EMAIL,
																	 $billing_email,
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'email');
			return false;
		}
		return true;
	}

	protected function is_ip_address_valid($checkout) {
		// Check if IP address is blacklisted
		$visitor_ip_address = $this->get_visitor_ip_address();

		if($this->ip_address_blacklisted($visitor_ip_address)) {
			$error_message = $this->get_blocking_message(Messages::ERR_IP_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_IP_ADDR,
																	 $visitor_ip_address,
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'ip_address');
			return false;
		}
		return true;
	}

	protected function is_phone_number_valid($checkout) {
		// Check if phone number is blacklisted
		$billing_phone = $this->get_checkout_data('billing_phone');
		if(!empty($billing_phone) &&
			 $this->phone_number_blacklisted($billing_phone)) {

			$error_message = $this->get_blocking_message(Messages::ERR_PHONE_NUMBER_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_PHONE_NUMBER,
																	 $billing_phone,
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'phone_number');
			return false;
		}
		return true;
	}

	protected function is_customer_name_valid($checkout) {
		// Check if customer name from billing section is blacklisted
		$first_name = $this->get_checkout_data('billing_first_name');
		$last_name = $this->get_checkout_data('billing_last_name');
		if($this->customer_name_blacklisted($first_name, $last_name)) {
			$error_message = $this->get_blocking_message(Messages::ERR_CUSTOMER_NAME_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_CUSTOMER_NAME,
																	 $first_name . ' ' . $last_name,
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'billing_customer_name');
			return false;
		}

		// Check if customer name from shipping section is blacklisted
		$first_name = $this->get_checkout_data('shipping_first_name');
		$last_name = $this->get_checkout_data('shipping_last_name');
		if($this->customer_name_blacklisted($first_name, $last_name)) {
			$error_message = $this->get_blocking_message(Messages::ERR_CUSTOMER_NAME_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_CUSTOMER_NAME,
																	 $first_name . ' ' . $last_name,
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'shipping_customer_name');
			return false;
		}
		return true;
	}

	/**
	 * Returns the value of data posted at checkout.
	 *
	 * @param string key The key of the data to look for.
	 * @param mixed default The default value to return if the key is not found
	 * in the posted data.
	 * @return mixed
	 * @since 0.9.3.170306
	 */
	protected function get_checkout_data($key, $default = '') {
		if(empty($this->checkout)) {
			return false;
		}

		if(empty($this->posted_data)) {
			$this->posted_data = is_callable($this->checkout, 'get_posted_data') ? $this->checkout->get_posted_data() : $_POST;
		}

		return isset($this->posted_data[$key]) ? $this->posted_data[$key] : $default;
	}

	/**
	 * Checks current address against the configured blacklisting rules.
	 *
	 * @param WC_Checkout checkout A checkout object.
	 * @return bool
	 */
	protected function is_customer_address_valid($checkout) {
		// Check if customer name from billing section is blacklisted
		$address = array(
			'address_1' => $this->get_checkout_data('billing_address_1'),
			'address_2' => $this->get_checkout_data('billing_address_2'),
			'city' => $this->get_checkout_data('billing_city'),
			'country' => $this->get_checkout_data('billing_country'),
			'province' => $this->get_checkout_data('billing_state'),
			'postcode' => $this->get_checkout_data('billing_postcode'),
		);
		if($this->address_blacklisted($address)) {
			$error_message = $this->get_blocking_message(Messages::ERR_ADDRESS_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_ADDRESS,
																	 implode(', ', array_filter(array_values($address))),
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'customer_billing_address');
			return false;
		}

		// Check if customer name from shipping section is blacklisted
		$address = array(
			'address_1' => $this->get_checkout_data('shipping_address_1'),
			'address_2' => $this->get_checkout_data('shipping_address_2'),
			'city' => $this->get_checkout_data('shipping_city'),
			'country' => $this->get_checkout_data('shipping_country'),
			'province' => $this->get_checkout_data('shipping_state'),
			'postcode' => $this->get_checkout_data('shipping_postcode'),
		);
		if($this->address_blacklisted($address)) {
			$error_message = $this->get_blocking_message(Messages::ERR_ADDRESS_BLACKLISTED);
			$error_message = str_replace(Definitions::PLACEHOLDER_ADDRESS,
																	 implode(', ', array_filter(array_values($address))),
																	 $error_message);

			$this->add_woocommerce_error($error_message, 'customer_shipping_address');
			return false;
		}
		return true;
	}

	/**
	 * Validates the checkout to ensure that the visitor is not blacklisted.
	 *
	 * @param WC_Checkout checkout The instance of WC_Checkout passed by WooCommerce.
	 * @return bool
	 */
	public function validate_checkout(\WC_Checkout $checkout) {
		$this->checkout = $checkout;
		$result = true;

		// Check if customer's email is blacklisted
		$result = $this->is_email_valid($checkout);

		if($result) {
			// Check if customer's IP address is blacklisted
			$result = $this->is_ip_address_valid($checkout);
		}

		if($result) {
			// Check if customer's phone number is blacklisted
			$result = $this->is_phone_number_valid($checkout);
		}

		if($result) {
			// Check if customer's name is blacklisted
			$result = $this->is_customer_name_valid($checkout);
		}

		if($result) {
			// Check if customer's address is blacklisted
			$result = $this->is_customer_address_valid($checkout);
		}

		return $result;
	}
}
