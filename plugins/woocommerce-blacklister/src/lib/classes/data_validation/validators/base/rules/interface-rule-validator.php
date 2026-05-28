<?php
namespace Aelia\WC\Blacklister\Data_Validation\Rules;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;

interface IRule_Validator {
	public function get_validator_type(): string;
	public function __construct(array $validation_rules, \Aelia\WC\Logger $logger);
	public function validate(Data_Validation_Settings $data): Rule_Validation_Result;
}