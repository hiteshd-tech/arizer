<?php
/**
 * Canada Post constants for WooCommerce Canada Post Shipping Plugin with Print Label.
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

/**
 * PH_WC_CP_Constants
 */
class PH_WC_CP_Constants {

	public const LETTER_MAIL_REGISTERED_MAIL_PRICE = '13.15';
	public const LETTER_POST_REGISTERED_MAIL_PRICE = '26.25';

	public const ROUND_PROD_WEIGHT_DECIMAL_POINT = '3';

	public const POSTAL_CODE_COUNTRIES = array( 'CA', 'US' );

	public const AGE_OF_PROOF = array( 'PA18', 'PA19' );	// Ascending order priority i.e. PA19 > PA18.

	public const NON_TRACKABLE_SERVICES = array( 'USA.SP.AIR.LVM', 'USA.SP.AIR', 'USA.SP.AIR.LVM', 'USA.SP.SURF', 'INT.IP.AIR', 'INT.IP.SURF', 'INT.SP.AIR', 'INT.SP.SURF' );

	public const CANADA_POST_SERVICES = array(

		'DOM.RP'		 => 'Regular Parcel',
		'DOM.EP'		 => 'Expedited Parcel',
		'DOM.XP'		 => 'Xpresspost',
		'DOM.PC'		 => 'Priority',
		'DOM.XP.CERT'	 => 'Xpresspost Certified',
		'USA.EP'		 => 'Expedited Parcel USA',
		'USA.TP'		 => 'Tracked Packet USA',
		'USA.TP.LVM'	 => 'Tracked Packet USA (LVM)',
		'USA.PW.ENV'	 => 'Priority Worldwide Envelope USA',
		'USA.PW.PAK'	 => 'Priority Worldwide pak USA',
		'USA.PW.PARCEL'  => 'Priority Worldwide Parcel USA',
		'USA.SP.AIR'	 => 'Small Packet USA Air',
		'USA.SP.AIR.LVM' => 'Small Packet USA Air (LVM)',
		'USA.SP.AIR.LVM' => 'Tracked Packet USA (LVM)',
		'USA.SP.SURF'	 => 'Small Packet USA Surface',
		'USA.XP'		 => 'Xpresspost USA',
		'INT.XP'		 => 'Xpresspost International',
		'INT.TP'		 => 'International Tracked Packet',
		'INT.IP.AIR'	 => 'International Parcel Air',
		'INT.IP.SURF'	 => 'International Parcel Surface',
		'INT.PW.ENV'	 => 'Priority Worldwide Envelope International',
		'INT.PW.PAK'	 => 'Priority Worldwide pak International',
		'INT.PW.PARCEL'  => 'Priority Worldwide parcel International',
		'INT.SP.AIR'	 => 'Small Packet International Air',
		'INT.SP.SURF'	 => 'Small Packet International Surface'
	);

	public const CP_DOM_SERVICES = array(

		'DOM.RP'		 => 'Regular Parcel',
		'DOM.EP'		 => 'Expedited Parcel',
		'DOM.XP'		 => 'Xpresspost',
		'DOM.PC'		 => 'Priority',
		'DOM.XP.CERT'	 => 'Xpresspost Certified',
	);

	public const CP_USA_SERVICES = array(

		'USA.EP'		 => 'Expedited Parcel USA',
		'USA.TP'		 => 'Tracked Packet USA',
		'USA.TP.LVM'	 => 'Tracked Packet USA (LVM)',
		'USA.PW.ENV'	 => 'Priority Worldwide Envelope USA',
		'USA.PW.PAK'	 => 'Priority Worldwide pak USA',
		'USA.PW.PARCEL'  => 'Priority Worldwide Parcel USA',
		'USA.SP.AIR'	 => 'Small Packet USA Air',
		'USA.SP.AIR.LVM' => 'Small Packet USA Air (LVM)',
		'USA.SP.AIR.LVM' => 'Tracked Packet USA (LVM)',
		'USA.SP.SURF'	 => 'Small Packet USA Surface',
		'USA.XP'		 => 'Xpresspost USA',
	);

	public const CP_INT_SERVICES = array(

		'INT.XP'		 => 'Xpresspost International',
		'INT.TP'		 => 'International Tracked Packet',
		'INT.IP.AIR'	 => 'International Parcel Air',
		'INT.IP.SURF'	 => 'International Parcel Surface',
		'INT.PW.ENV'	 => 'Priority Worldwide Envelope International',
		'INT.PW.PAK'	 => 'Priority Worldwide pak International',
		'INT.PW.PARCEL'  => 'Priority Worldwide parcel International',
		'INT.SP.AIR'	 => 'Small Packet International Air',
		'INT.SP.SURF'	 => 'Small Packet International Surface'
	);
	
	public const LETTER_MAIL_BOXES = array(

		"standard"	 	=> array(
			"name"		=> "Standard Lettermail",
			"length"	=> "24.5",
			"width"	   	=> "15.6",
			"height"	=> "0.5",
			"weight"	=> "0.05",
			"costs"		=> array(
				"0.03" => '1.44',
				"0.05" => '1.75'
			)
		),
		"non-standard"	=> array(
			"name"		=> "Other (Non-standard and Oversize) Lettermail",
			"length"	=> "38",
			"width"	   	=> "27",
			"height"	=> "2",
			"weight"	=> "0.5",
			"costs"		=> array(
				"0.1" => '2.61',
				"0.2" => '4.29',
				"0.3" => '5.98',
				"0.4" => '6.85',
				"0.5" => '7.36'
			)
		)
	);

	public const LETTER_POST_BOXES = array(
		
		"envelopes"	 => array(
			"name" 			=> "Standard Letter-post Envelopes",
			"length"		=> "24.5",
			"width"	   		=> "15.6",
			"height"		=> "0.5",
			"weight" 		=> "0.05",
			"usa_costs"		=> array(
				"0.03"	=> '1.75',
				"0.05"	=> '2.61'
			),
			"int_costs"		=> array(
				"0.03"	=> '3.65',
				"0.05"	=> '5.21'
			)
		),
		"postcards"	 => array(
			"name"			=> "Standard Letter-post cards and postcards",
			"length"		=> "23.5",
			"width"			=> "16.5",
			"height"		=> "0.5",
			"weight"		=> "0.05",
			"usa_costs"		=> array(
				"0.03"	=> '1.75',
				"0.05"	=> '2.61'
			),
			"int_costs"		=> array(
				"0.03"	=> '3.65',
				"0.05"	=> '5.21'
			)
		),
		"non-standard"	 => array(
			"name"			=> "Other (Non-standard and Oversize) Letter-post",
			"length"		=> "38",
			"width"			=> "27",
			"height"		=> "2",
			"weight"		=> "0.5",
			"usa_costs"		=> array(
				"0.1" 	=> '4.29',
				"0.2" 	=> '7.49',
				"0.5" 	=> '14.99'
			),
			"int_costs"		=> array(
				"0.1" 	=> '8.60',
				"0.2" 	=> '14.99',
				"0.5" 	=> '29.96'
			),
		)
	);
}