<?php
namespace Aelia\WC\Blacklister\Data_Validation;

use Aelia\WC\Blacklister\Definitions;
use Aelia\WC\Blacklister\Settings;
use Aelia\WC\Blacklister\WC_Aelia_Blacklister;

if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

/**
 * Compares the data of a checkout, or an order, to see if it matches some of
 * the blacklist rules.
 *
 * @since 2.2.0.230714
 */
abstract class Base_Validator {
	/**
	 * The instance of a settings controller.
	 *
	 * @var Aelia\WC\Blacklister\Settings
	 */
	protected $settings;

	/**
	 * The instance of a logger class.
	 *
	 * @var Aelia\WC\Logger
	 */
	protected $logger;

	/**
	 * Factory method.
	 *
	 * @param \Aelia\WC\Blacklister\Settings $settings
	 * @param \Aelia\WC\Logger $logger
	 * @return Checkout_Validator
	 */
	public static function factory(\Aelia\WC\Blacklister\Settings $settings, \Aelia\WC\Logger $logger): Base_Validator {
		return new static($settings, $logger);
	}

	/**
	 * Class constructor.
	 */
	public function __construct(\Aelia\WC\Blacklister\Settings $settings, \Aelia\WC\Logger $logger) {
		$this->settings = $settings;
		$this->logger = $logger;
	}

	/**
	 * Runs the validation process, returning the result.
	 *
	 * @param Data_Validation_Settings $data
	 * @return Rule_Validation_Result
	 */
	abstract public function run_validation(Data_Validation_Settings $data);
}
