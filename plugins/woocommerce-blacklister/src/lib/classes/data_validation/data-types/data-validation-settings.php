<?php
namespace Aelia\WC\Blacklister\Data_Validation;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Base_Data_Object;

/**
 * Describes the arguments to be passed by instances of the REST API class.
 *
 * @since 2.2.0.230714
 */
class Data_Validation_Settings extends Base_Data_Object {
	/**
	 * An order object to validate.
	 *
	 * @var \WC_Order|null
	 */
	protected $order = null;

	/**
	 * A checkout object to validate.
	 *
	 * @var \WC_Checkout|null
	 */
	protected $checkout = null;
}
