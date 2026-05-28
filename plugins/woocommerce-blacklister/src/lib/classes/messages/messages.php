<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) exit; // Exit if accessed directly

use \WP_Error;

/**
 * Implements a base class to store and handle the messages returned by the
 * plugin. This class is used to extend the basic functionalities provided by
 * standard WP_Error class.
 */
class Messages extends \Aelia\WC\Messages {
	// @var string The text domain used by the class
	protected $_text_domain = Definitions::TEXT_DOMAIN;

	/**
	 * Loads all the error message used by the plugin. This class should be
	 * extended during implementation, to add all error messages used by
	 * the plugin.
	 */
	public function load_error_messages() {
		parent::load_error_messages();

		$msg_suffix = __('It cannot be used to place an order.', $this->_text_domain);
		$this->add_error_message(Definitions::ERR_EMAIL_BLACKLISTED,
														 __('Email address "' . Definitions::PLACEHOLDER_EMAIL . '" is blacklisted.', $this->_text_domain) . ' ' .
														 $msg_suffix);
		$this->add_error_message(Definitions::ERR_IP_BLACKLISTED,
														 __('IP address "' . Definitions::PLACEHOLDER_IP_ADDR . '" is blacklisted.', $this->_text_domain) . ' ' .
														 $msg_suffix);
		$this->add_error_message(Definitions::ERR_PHONE_NUMBER_BLACKLISTED,
														 __('Phone number "' . Definitions::PLACEHOLDER_PHONE_NUMBER . '" is blacklisted.', $this->_text_domain) . ' ' .
														 $msg_suffix);
		$this->add_error_message(Definitions::ERR_CUSTOMER_NAME_BLACKLISTED,
														 __('Name "' . Definitions::PLACEHOLDER_CUSTOMER_NAME . '" is blacklisted.', $this->_text_domain) . ' ' .
														 $msg_suffix);
		$this->add_error_message(Definitions::ERR_ADDRESS_BLACKLISTED,
														 __('Address "' . Definitions::PLACEHOLDER_ADDRESS . '" is blacklisted.', $this->_text_domain) . ' ' .
														 $msg_suffix);

		// TODO Add here all the error messages used by the plugin
	}
}
