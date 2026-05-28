<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules\Abstracts;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Rules\Base_Rule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\IRule_Validator;
use Aelia\WC\Blacklister\Data_Validation\Rules\Rule_Validation_Result;
use Aelia\WC\Blacklister\Definitions;

/**
 * Validator for IP addresses.
 *
 * @since 2.2.0.230714
 */
abstract class IP_Address_Validator extends Base_Rule_Validator implements IRule_Validator {
	/**
	 * Returns the validator type (e.g. email, ip address, etc). Used mainly for logging,
	 * to distinguish the log entries created by different validators.
	 *
	 * @return string
	 */
	public function get_validator_type(): string {
		return 'ip_address';
	}

	/**
	 * Given a set of data, it returns the customer's IP address from it.
	 *
	 * @param Data_Validation_Settings $data The data from which to extract the address.
	 * @return string
	 * @since 2.2.0.230714
	 */
	abstract protected function get_customer_ip_address(Data_Validation_Settings $data): string;

	/**
	 * Validates the data posted with the checkout and indicates if it passes the
	 * blacklist rules.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Validation_Result
	 */
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result {
		$validation_result = Definitions::RES_VALIDATION_PASS;

		$visitor_ip_address = $this->get_customer_ip_address($data);

		if(!empty($visitor_ip_address) && $this->is_ip_address_blacklisted($visitor_ip_address)) {
			$validation_result = Definitions::ERR_IP_BLACKLISTED;
		}

		return new Rule_Validation_Result($validation_result, '', [
			Definitions::PLACEHOLDER_IP_ADDR => $visitor_ip_address,
		]);
	}

	/**
	 * Returns a value indicating if the email address used to place an order has
	 * been blacklisted.
	 *
	 * NOTE
	 * This method doesn't use value_matches_target() because its rule matching logic is
	 * specific to IP addresses.
	 *
	 * @param string $ip_address The IP address to validate.
	 * @return bool
	 */
	protected function is_ip_address_blacklisted(string $ip_address): bool {
		$this->logger->info(__('Checking visitor IP address against blacklist rules...', Definitions::TEXT_DOMAIN), [
			'IP Address' => $ip_address,
		]);

		$value_is_blacklisted = false;

		// Process each rule until a match is found
		foreach($this->validation_rules as $current_rule) {
			// Remove trailing comment and spaces, if any
			$current_rule = trim(preg_replace('~//.*$~', '', $current_rule));

			// If the Regex ends with a slash, append an "i" to make it case-insensitive
			// @since 2.1.0.230704
			if(mb_substr($current_rule, -1) === '/') {
				$current_rule .= 'i';
			}

			// TODO Handle IPv6
			if(preg_match('~[\*|\-|/]~', $current_rule) === 1) { // NOSONAR The regex doesn't actually include duplicate characters. The pipe is a delimiter.
				// Blacklisted IP is a range
				try {
					$this->logger->info(__('Comparing input value with target value (IP address range)...', Definitions::TEXT_DOMAIN), [
						'Input Value' => $ip_address,
						'Comparison Value' => $current_rule,
					]);

					$value_is_blacklisted = $this->ip_in_range($ip_address, $current_rule);
				}
				catch(\Exception $e) {
					$this->logger->error(implode(' ', [
						__('An exception occurred while processing the current rule.', Definitions::TEXT_DOMAIN),
					]), [
						'Rule' => $current_rule,
						'Exception' => $e->getMessage(),
					]);
				}
			}
			else {
				$this->logger->info(__('Comparing input value with target value (plain match)...', Definitions::TEXT_DOMAIN), [
					'Input Value' => $ip_address,
					'Comparison Value' => $current_rule,
				]);

				// Blacklisted IP is a single address
				$value_is_blacklisted = ($ip_address === $current_rule);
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
				'Input Value' => $ip_address,
				'Matching Rule' => $current_rule,
			]);
		}
		else {
			$this->logger->debug(__('Blacklist rules processed without a match, no action taken.', Definitions::TEXT_DOMAIN), [
				'Validation Type' => $this->get_validator_type(),
				'Input Value' => $ip_address,
			]);
		}

		return $value_is_blacklisted;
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

				return ((ip2long($ip) & $netmask_dec) == (ip2long($range) & $netmask_dec)); // NOSONAR
			}
			else {
				// $netmask is a CIDR size block
				// fix the range argument
				$x = explode('.', $range);
				while(count($x)<4) {
					$x[] = '0';
				}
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

				return (($ip_dec & $netmask_dec) == ($range_dec & $netmask_dec)); // NOSONAR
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

				return (($ip_dec>=$lower_dec) && ($ip_dec<=$upper_dec)); // NOSONAR
			}
		}

		throw new \InvalidArgumentException(sprintf(__('Invalid IP range specified: "%s".', Definitions::TEXT_DOMAIN), $range));
	}
}
