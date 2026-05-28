<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $woocommerce;

$wc_country_obj = new WC_Countries;

$weight_unit 	= !PH_WC_CP_Common::ph_is_box_migrated() ? 'kg' : get_option('woocommerce_weight_unit');

$max_weight_title = 'Maximum Weight (' . $weight_unit . ')';

$forced_shipping_canada_options = array( 'none' => __('None', 'wf-shipping-canada-post')) + PH_WC_CP_Common::ph_get_translated_options( PH_WC_CP_Constants::CP_DOM_SERVICES );
$forced_shipping_usa_options = array( 'none' => __('None', 'wf-shipping-canada-post')) + PH_WC_CP_Common::ph_get_translated_options( PH_WC_CP_Constants::CP_USA_SERVICES );
$forced_international_options = array( 'none' => __('None', 'wf-shipping-canada-post')) + PH_WC_CP_Common::ph_get_translated_options( PH_WC_CP_Constants::CP_INT_SERVICES );

//General Settings.
$general_settings = array(
		
	//Canada Post Settings Tabs.
	'tabs_wrapper'	=> array(
		'type'			=>'ph_canadapost_settings_tabs'
	),

	// General Tab.
	'ph_canadapost_box_migration_banner' => array(
		'type' => 'ph_canadapost_box_migration_banner'
	),
	'api'					=> array(
		'title'			=> __( 'Canada Post Account & Address Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Register at Canada Post website and obtain Canada Post Account Credentials.', 'wf-shipping-canada-post' ),
		'class' 		=> 'ph_canadapost_general_tab',
	),
	'canada_post_dev_registration'	=>	array(
		'type'			=> 'canada_post_dev_registration'
	),
	'production'	  => array(
		'title'				=> __( 'API Mode', 'wf-shipping-canada-post' ),
		'type'				=> 'select',
		'default'			=> 'no',
		'options'			=> array(
			'yes' 	=> __( 'Live', 'wf-shipping-canada-post' ),
			'no' 	=> __( 'Test', 'wf-shipping-canada-post' ),
		),
		'description'		=> __( 'Set as Test to switch to Canada Post api test servers. Transaction will be treated as sample transactions by Canada Post.', 'wf-shipping-canada-post' ),
		'desc_tip'			=> true,
		'class' 			=> 'wc-enhanced-select ph_canadapost_general_tab'
	),
	'merchant_username' => array(
		'title'			=> __( 'Merchant User Name', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Canada Post API Merchant user name.', 'wf-shipping-canada-post' ),
		'default'		=> '6e93d53968881714',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'customer_number' => array(
		'title' 		=> __( 'Customer Number', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Canada Post API Customer number.', 'wf-shipping-canada-post' ),
		'default'		=> '2004381',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),			
	'contract_number' => array(
		'title'			=> __( 'Contract Number', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Canada POST API Contract Number (only for Contract service).', 'wf-shipping-canada-post' ),
		'default'		=> '42708517',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'payment_method'  => array(
		'title'			=> __( 'Payment Method', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'Account',
		'options'		=> array(
			'Account'		=> __( 'Account', 'wf-shipping-canada-post' ),
			'CreditCard'	=> __( 'Credit Card', 'wf-shipping-canada-post' ),
		),
		'desc_tip'		=> true,
		'class' 		=> 'wc-enhanced-select payment_method ph_canadapost_general_tab',
	),
	'zonos_id' => array(
		'title'			=> __( 'Zonos Account Key', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'This is the account key available in the Zonos platform (Settings → Integrations), that you obtained when you registered with Zonos. This is only required if you are planning to ship to the U.S. and want to submit shipments without pre-existing declaration IDs.', 'wf-shipping-canada-post' ),
		'default'		=> '',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'debug'	  => array(
		'title'			=> __( 'Debug Mode', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __( 'Enable debug mode to show debugging information.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab'
	),
	'silent_debug'	  => array(
		'title'			=> __( 'Silent Debug Mode', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __( 'Enable silent debug mode to create debug information without showing debugging information on the cart/checkout.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab'
	),
	'origin'		  => array(
		'title'			=> __( 'Origin Postcode', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Enter the postcode for the <strong>sender</strong>.', 'wf-shipping-canada-post' ),
		'default'		=> 'K6A 3H2',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'sender_name' => array(
		'title'			=> __( 'Sender Name', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Person Name to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
		'default'		=> 'Sender Name',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'sender_company_name' => array(
		'title'			=> __( 'Sender Company Name', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( "Company Name to be printed in the shipping label and invoice. If nothing provided '-' will be printed.", 'wf-shipping-canada-post' ),
		'default'		=> 'Sender Company Name',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
	'sender_contact_phone' => array(
		'title'			=> __( 'Sender Contact Phone', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Contact phone to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
		'default'		=> '1-222-333-4444',
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_general_tab',
	),
	'sender_contact_email' => array(
		'title'			=> __( 'Sender Email Id', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Email address to send the shipping label.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab'
	),
	'sender_address_line1' => array(
		'title'			=> __( 'Sender Address Line1', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Address line1 to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
		'default'		=> '077 First Street',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab'
	),
	'sender_city' => array(
		'title' 		=> __( 'Sender City', 'wf-shipping-canada-post' ),
		'type' 			=> 'text',
		'description' 	=> __( 'City to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
		'default' 		=> 'Hawkesbury',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab'
	),
	'sender_state' => array(
		'title' 		=> __( 'Sender State Code', 'wf-shipping-canada-post' ),
		'type' 			=> 'select',
		'description' 	=> __( 'State to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
		'default' 		=> 'ON',
		'options'		=>	$wc_country_obj->get_states('CA'),
		'desc_tip'		=> true,
		'class'			=> 'wc-enhanced-select ph_canadapost_general_tab',
	),

	'package_encryption' => array(
		'title' 		=> 	__( 'Package Encryption', 'wf-shipping-canada-post' ),
		'label' 		=> 	__( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'default'		=>	'no',
		'description'	=> __( 'Enable this option when Calculate Shipping Cost and Create Shipment option fails and redirect to other pages', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_general_tab',
	),
);

// Rates Tab
$rates_and_services_settings = array(

	'rates_title'		=> array(
		'title'			=> __( 'Shipping Rate Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Configure the shipping rate related settings. You can enable the desired Canada Post shipping services and other rate options.', 'wf-shipping-canada-post' ),
		'class' 		=> 'ph_canadapost_rates_tab',
	),
	'enabled'			=> array(
		'title'			=> __( 'Realtime Rates', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'default'		=> 'no',
		'description'	=> __( 'Enable realtime rates on Cart/Checkout page.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_rates_tab',
	),
	'title'			=> array(
		'title'			=> __( 'Method Title', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'This controls the title which the user sees during checkout.', 'wf-shipping-canada-post' ),
		'default'		=> __( 'Canada Post', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_rates_tab',
	),
	'availability'  => array(
		'title'			=> __( 'Method Availability', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'all',
		'class'			=> 'wc-enhanced-select availability ph_canadapost_rates_tab',
		'options'		=> array(
			'all'			=> __( 'All Countries', 'wf-shipping-canada-post' ),
			'specific'		=> __( 'Specific Countries', 'wf-shipping-canada-post' ),
		),
		'desc_tip'		=> true,
	),
	'countries'		=> array(
		'title'			=> __( 'Specific Countries', 'wf-shipping-canada-post' ),
		'type'			=> 'multiselect',
		'class'			=> 'chosen_select ph_canadapost_rates_tab',
		'default'		=> '',
		'options'		=> $woocommerce->countries->get_allowed_countries(),
	),
	'canada_post_rate_caching' => array(
		'title' 		=> __('Shipping Rates Cache Limit', 'wf-shipping-canada-post'),
		'desc_tip' 		=> true,
		'type' 			=> 'select',
		'options'		=>	array(
			'1'		=> __("1 Hour", 'wf-shipping-canada-post'),
			'2'		=> __("2 Hours", 'wf-shipping-canada-post'),
			'4'		=> __("4 Hours", 'wf-shipping-canada-post'),
			'6'		=> __("6 Hours", 'wf-shipping-canada-post'),
			'9'		=> __("9 Hours", 'wf-shipping-canada-post'),
			'12'	=> __("12 Hours", 'wf-shipping-canada-post'),
			'15'	=> __("15 Hours", 'wf-shipping-canada-post'),
			'18'	=> __("18 Hours", 'wf-shipping-canada-post'),
			'21'	=> __("21 Hours", 'wf-shipping-canada-post'),
			'24'	=> __("24 Hours", 'wf-shipping-canada-post'),
		),
		'default'		=> '24',
		'class' 		=> 'wc-enhanced-select ph_canadapost_rates_tab',
		'description' 	=> __('Select the Time Period you want to store the Rates.', 'wf-shipping-canada-post'),
	),
	'show_delivery_time'	  => array(
		'title'			=> __( 'Delivery Time', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Show estimated delivery time next to rate name.', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __( 'Rates will be labelled, for example, Rate Name - approx. 2 days.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_rates_tab',
	),
	'delivery_time_delay'  => array(
		'title'			=> __( 'Delivery Delay', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'default'		=> '1',
		'description'	=> __( 'If showing delivery time, allow for a delay. e.g. a delay of 1 day for a method which ships in 2 days would be labelled: approx. 2-3 days', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_rates_tab'
	),
	'options' => array(
		'title' 		=> __( 'Additional Options', 'wf-shipping-canada-post' ),
		'type' 			=> 'multiselect',
		'class' 		=> 'chosen_select ph_canadapost_rates_tab',
		'css' 			=> 'width: 400px;',
		'default'  		=> '',
		'options' 		=> array(
			'COV'	=> __(	'Coverage', 'wf-shipping-canada-post' ),
			'COD'   => __( 'Collect on delivery(COD)','wf-shipping-canada-post'),
			'SO' 	=> __(	'Signature', 'wf-shipping-canada-post' ),
			'D2PO'	=> __(	'Deliver to Post Office(D2PO)', 'wf-shipping-canada-post' ),
			'DNS'	=> __(	'Do not safe drop(DNS)', 'wf-shipping-canada-post' ),
			'HFP'   => __(  'Card for pickup(HFP)' , 'wf-shipping-canada-post'),
			'PA18'	=> __(	'Proof of Age Required - 18 years' ,'wf-shipping-canada-post' ),
			'PA19'	=> __(	'Proof of Age Required - 19 years', 'wf-shipping-canada-post' ),

		),
		'description'	=> __( 'Additional options affect all rates.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
	),
	'd2po_max_limit'	=>	array(
		'title'			=>	__( 'D2PO Max Limit', 'wf-shipping-canada-post' ),
		'type'			=>	'text',
		'description'	=> __( 'Limit the Number of Delivery to Post Office Option shown on checkout page.', 'wf-shipping-canada-post' ),
		'desc_tip'		=>	true,
		'class'			=> 'ph_canadapost_rates_tab',
	),
	'quote_type'  => array(
		'title'			=> __( 'Quote Type', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'commercial',
		'options'		=> array(
			'commercial'	=> __( 'Commercial', 'wf-shipping-canada-post' ),
			'counter'		=> __( 'Counter', 'wf-shipping-canada-post' ),
		),
		'description'	=> __( 'Commercial: Discounted rates & Counter: Regular rates', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'wc-enhanced-select ph_canadapost_rates_tab',
	),
	'use_cost' => array(
		'title'			=> __( 'Shipping Taxes & Surcharges', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'due',
		'options'		=> array( 
			// Version 2.7.7 Changes
			'new_base'	=> __( 'Shipping cost only', 'wf-shipping-canada-post' ), // New
			'base'		=> __( 'Shipping cost with adjustments only', 'wf-shipping-canada-post' ), // Existing
			'due'		=> __( 'Shipping cost with surcharges, taxes and additional charges', 'wf-shipping-canada-post' ), // Existing
			'excl_taxes'=> __( 'Shipping cost without tax only', 'wf-shipping-canada-post' ), // New
		),
		'description'	=> __( 'Select if you want to display the shipping rates with taxes and surcharges.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'wc-enhanced-select ph_canadapost_rates_tab',
	),
	'adjustment_code' => array(
		'title'			=> __( 'Adjustments', 'wf-shipping-canada-post' ),
		'type'			=> 'multiselect',
		'default'		=> array('AUTDISC','FUELSC','NCNTGST','V1DISC','PROMODISC','PLATFMDISC','NEWREGDISC','SAADJ'),
		'options'			=> array( 
			'AUTDISC'		=> __( 'Automation discount', 'wf-shipping-canada-post' ),
			'FUELSC'		=> __( 'Fuel surcharge', 'wf-shipping-canada-post' ),
			'NCNTGST'		=> __( 'Non-contiguous state fee', 'wf-shipping-canada-post' ),
			'V1DISC'		=> __( 'Solutions for Small Business savings', 'wf-shipping-canada-post' ),
			'PROMODISC'		=> __( 'Promotional discount', 'wf-shipping-canada-post' ),
			'PLATFMDISC'	=> __( 'Discount for using an e-commerce platform', 'wf-shipping-canada-post' ),
			'NEWREGDISC'	=> __( 'Discount for joining the Developer Program', 'wf-shipping-canada-post' ),
			'SAADJ'			=> __( 'Service area adjustment', 'wf-shipping-canada-post' ),
		),
		'description'	=> __( 'Select the type of adjustments you want to include in the shipping cost.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class' 		=> 'wc-enhanced-select ph_canadapost_rates_tab',
	),
	'offer_rates'   => array(
		'title'			=> __( 'Offer Rates', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'description'	=> '',
		'default'		=> 'all',
		'options'		=> array(
			'all'		=> __( 'Offer the customer all returned rates', 'wf-shipping-canada-post' ),
			'cheapest'	=> __( 'Offer the customer the cheapest rate only, anonymously', 'wf-shipping-canada-post' ),
		),
		'desc_tip'	=> true,
		'class'			=> 'wc-enhanced-select ph_canadapost_rates_tab',
	),
	'services_title' => array(
		'title'		    => __('Services', 'wf-shipping-canada-post'),
		'type'		    => 'title',
		'description'	=> '',
		'class'			=> 'ph_canadapost_rates_tab',
	),
	'services'  => array(
		'type'			=> 'services'
	),
	'conversion_rate' => array(
		'title'			=> __( 'Conversion Rate', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Please provide the conversion rate from CAD to base currency.', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'ex: Enter CAD to USD conversion rate 0.82 if your base currency is USD.', 'wf-shipping-canada-post' ),
		'default'		=> '1',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_rates_tab'
	),
	'fallback'			=> array(
		'title'			=> __( 'Fallback', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'If Canada Post returns no matching rates, offer this amount for shipping so that the user can still checkout. Leave blank to disable.', 'wf-shipping-canada-post' ),
		'default'		=> '',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_rates_tab',
	),
);

// Lettermail & Letterpost
$letter_mail_and_post = array(

	'letter_mail_post'		 => array(
		'title'			=> __( 'Canada Post Lettermail and Letterpost Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Configure the Canada Post shipping Lettermail and Letterpost related settings', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_letter_mail_post_tab'
	),
	'lettermail'  => array(
		'title'			=> __( 'Lettermail Rates', 'wf-shipping-canada-post' ),
		'type'			=> 'multiselect',
		'class'			=> 'chosen_select ph_canadapost_letter_mail_post_tab',
		'css'			=> 'width: 400px;',
		'default' 		=> '',
		'description'	=> __( 'Lettermail rates are defined in the plugin and not part of the Canada Post API. Printing Label and Invoice not possible for Lettermail', 'wf-shipping-canada-post' ),
		'options'		=> array(
			'standard'   => __( 'Standard Lettermail', 'wf-shipping-canada-post' ),
			'registered' => __( 'Registered Lettermail', 'wf-shipping-canada-post' )
		),
		'desc_tip'		=> true
	),
	'letterpost'  => array(
		'title' 		=> __( 'Letter-Post Rates', 'wf-shipping-canada-post' ),
		'type' 			=> 'multiselect',
		'class' 		=> 'chosen_select ph_canadapost_letter_mail_post_tab',
		'css' 			=> 'width: 400px;',
		'default' 		=> '',
		'description' 	=> __( 'Letter-Post rates are defined in the plugin and not part of the Canada Post API. Printing Label and Invoice not possible for Letter-Post', 'wf-shipping-canada-post' ),
		'options' 		=> array(
			'usa_standard' 		=> __( 'U.S.A. Standard Letter-Post', 'wf-shipping-canada-post' ),				
			'int_standard' 		=> __( 'International Standard Letter-Post', 'wf-shipping-canada-post' ),
			'int_registered' 	=> __( 'International Registered Letter-Post', 'wf-shipping-canada-post' )
		),
		'desc_tip' 		=> true
	),
	'lettermail_packing_method'  => array(
		'title' 		=> __( 'Lettermail/Letter-Post Packing Method', 'wf-shipping-canada-post' ),
		'type' 			=> 'select',
		'default' 		=> 'per_item',
		'class' 		=> 'wc-enhanced-select lettermail_packing_method ph_canadapost_letter_mail_post_tab',
		'options' 		=> array(
			'per_item' 			=> __( 'Default: Allow Multiple Packages', 'wf-shipping-canada-post' ),
			'combine_items' 	=> __( 'Pack all items into single package', 'wf-shipping-canada-post' ),
		),
	),
	'lettermail_boxes'  => array(
		'type'			=> 'lettermail_boxes'
	),
	'letterpost_boxes'  => array(
		'type'			=> 'letterpost_boxes'
	),
);

// Label Settings.
$shipping_labels_settings = array(
	
	'label-settings'		 => array(
		'title'			=> __( 'Canada Post Shipping Label Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Configure the Canada Post shipping label related settings', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_labels_tab'
	),
	'output_format'   => array(
		'title'				=> __( 'Label Print Size', 'wf-shipping-canada-post' ),
		'type'				=> 'select',
		'description'		=> '8.5x11 indicates paper and 4x6 indicates thermal.',
		'default'			=> '8.5x11',
		'options'			=> array(
			'8.5x11'			=> __( '8.5x11', 'wf-shipping-canada-post'),
			'4x6'				=> __( '4x6', 'wf-shipping-canada-post')),
		'desc_tip'			=> true,
		'class'				=> 'wc-enhanced-select ph_canadapost_labels_tab'
	),
	'create_qr_code' => array(
		'title' 		=> 	__( 'Create Shipment QR Code', 'wf-shipping-canada-post' ),
		'label' 		=> 	__( 'Enabling this will send customer QR code for printing out label in any CPC retail location. Expiry date indicates the date before which customers can retrieve the label.', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'default'		=> 'no',
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'reason_for_export'   => array(
		'title'				=> __( 'Reason for Export', 'wf-shipping-canada-post' ),
		'type'				=> 'select',
		'description'		=> 'Please provide reason for export, which will assists with border crossing.',
		'default'			=> 'SOG',
		'options'			=> array(
			'SOG'			=> __( 'Selling of goods', 'wf-shipping-canada-post'),
			'DOC'			=> __( 'Document', 'wf-shipping-canada-post'),
			'SAM'			=> __( 'Commercial sample', 'wf-shipping-canada-post'),
			'REP'			=> __( 'Repair of warranty', 'wf-shipping-canada-post'),
			'OTH'			=> __( 'Other', 'wf-shipping-canada-post')),
		'desc_tip'			=> true,
		'class'				=> 'wc-enhanced-select ph_canadapost_labels_tab'
	),	
	'other_reason'   => array(
		'title'				=> __( 'Other Reason', 'wf-shipping-canada-post' ),
		'type'				=> 'text',
		'description'		=> 'Specify the reason for export (word limit 4 - 44 letters).',
		'class'				=> 'ph_canadapost_other_reason ph_canadapost_labels_tab'
	),			
	'forced_shipping_canada'  => array(
		'title'			=> __( 'Default Service for Canada', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'none',
		'description'	=> __('Default shipping method for Canada. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'options'		=> $forced_shipping_canada_options,
		'class'			=> 'wc-enhanced-select ph_canadapost_labels_tab',
	),
	'forced_shipping_usa'  => array(
		'title'			=> __( 'Default Service for USA', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'none',
		'description'	=> __('Default shipping method for USA. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'options'		=> $forced_shipping_usa_options,
		'class'			=> 'wc-enhanced-select ph_canadapost_labels_tab',
	),
	'forced_international'  => array(
		'title'			=> __( 'Default Service for International', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'none',
		'description'	=> __('Default shipping method for International. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'options'		=> $forced_international_options,
		'class'			=> 'wc-enhanced-select ph_canadapost_labels_tab'
	),
	'bulk_commercial_invoice' => array(
		'title' 		=> 	__( 'Print Commercial Invoice with Labels in Bulk', 'wf-shipping-canada-post' ),
		'label' 		=> 	__( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'description'	=> __( 'Enabling this option will let you print Commercial Invoice with labels in Bulk Printing option on the orders page', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'default'		=> 'no',
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'on_shipment' => array(
		'title' 		=> 	__( 'Tracking Notifications for Customers', 'wf-shipping-canada-post' ),
		'label' 		=> 	__( 'On Shipment', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'description'	=> __( 'Indicates whether you wish to receive an email notification upon shipment of the parcel. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'default'		=> 'yes',
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'on_exception' => array(
		'label' 		=> 	__( 'On Exception', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'description'	=> __( 'Indicates whether you wish to receive an email notification on exceptions. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'default'		=> 'no',
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'on_delivery' => array(
		'label' 		=> 	__( 'On Delivery', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'description'	=> __( 'Indicates whether you wish to receive an email notification upon delivery of the parcel. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'default'		=> 'yes',
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'create_return_label_automatically' => array(
		'title' 		=> 	__( 'Create Return Label Automatically', 'wf-shipping-canada-post' ),
		'type'			=>	'checkbox',
		'description'	=> __( 'Create Return Label Automatically at the time of Shipment Creation. ( Applicable only for contract customers )', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'allow_print_return_label_on_customer_order_page' => array(
		'title'			=> __( 'Allow customers to print shipping labels', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Customers can print labels from My Account -> Orders page', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __('A button will be available for downloading the return label and printing on customer Myaccount Page.','wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab'
	),
	'ph_show_all_shipping_methods' => array(
		'title'		   => __( 'Display all services under Canada Post Service Selector', 'wf-shipping-canada-post' ),
		'label'		   => __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		 => 'no',
		'class'			=> 'ph_canadapost_labels_tab',
		'description'	 => __( 'Enabling this option will display all Canada Post services while generating packages so that merchants can select any service to print shipping labels.', 'wf-shipping-canada-post' ),
		'desc_tip'		   => true,
	),
	'add_trackingpin_shipmentid' => array(
		'title'			=> __( 'Shipment Tracking', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> 'Tracking & Shipment details will be added in Completed Order email. Also, Tracking & Shipment details will be added in the customer order view.',
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_labels_tab'
	),
	'ph_custom_message' => array(
		'title'		   	=> __( 'Tracking Message', 'wf-shipping-canada-post' ),
		'type'			=> 'textarea',
		'css' 			=> 'width:403px',
		'placeholder'	=>	__( 'Your order was shipped via Canada Post. To track shipment, please follow the shipment ID(s) ', 'wf-shipping-canada-post' ),
		'description'	=> __( 'Provide the Tracking Message that will be displayed on the WooCommerce order completion email. Tracking Id(s) will be appended at the end of the tracking message.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab'
	),
	'recipient_name_in_commercial_invoice' => array(
		'title'			=> __( 'Recipient Name in Commercial Invoice', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __('Enable this option to pass Recipient Name in Commercial Invoice.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_labels_tab'
	),
	'enable_usd_conversion' => array(
		'title'			=> __( 'CAD to USD Conversion for US Shipments in Commercial Invoice', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __(' Enable this option to provide CAD to USD conversion rate for US Shipments in Commercial Invoice.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'class' 		=> 'ph_canadapost_labels_tab'
	),
	'usd_conversion_rate' => array(
		'title' 		=> __( 'Conversion Rate', 'wf-shipping-canada-post' ),
		'type' 			=> 'text',
		'description' 	=> __( 'Enter the current CAD to USD Conversion rate.', 'wf-shipping-canada-post' ),
		'default'		=> '',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'discounted_rate'	  => array(
		'title' 		=> __( 'Discounted Price in Commercial Invoice', 'wf-shipping-canada-post' ),
		'label' 		=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type' 			=> 'checkbox',
		'default'		=> 'no',
		'description'	=> __( 'Enabling this option will display discounted product price (if any) in Commercial Invoice.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab'
	),
	'zero_discount_rate' => array(
		'title' 		=> __( 'Fixed Price for Zero Selling Price', 'wf-shipping-canada-post' ),
		'type' 			=> 'text',
		'description' 	=> __( 'Enter the Fixed Price to display on Commercial Invoice when Selling Price is Zero. Default value is 1', 'wf-shipping-canada-post' ),
		'default'		=> '1',
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'fixed_commercial_invoice' => array(
		'title' 		=> __( 'Fixed Product Price in Commercial Invoice', 'wf-shipping-canada-post' ),
		'type' 			=> 'text',
		'description'	=> __( 'Enter the Fixed Product Price to display on Commercial Invoice. Leave blank to take default Product Price', 'wf-shipping-canada-post' ),
		'default' 		=> 0,
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_labels_tab',
	),
	'auto_email_label'	=> array(
		'title'			=> __( 'Send Shipping Label via email', 'wf-shipping-canada-post' ),
		'type'			=> 'multiselect',
		'class'			=> 'chosen_select ph_canadapost_labels_tab',
		'description'	=> __( 'Send label to the selected recipients when the label is printed for the first time by Store Owner.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'options'		=> array(
			'shipper' 		=> 'To Shipper',
			'recipient'		=> 'To Recipient',
		)
	),
	'email_subject'		=> array(
		'title'			=> __( 'Email Subject', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( 'Subject of email for Shipping Label.', 'wf-shipping-canada-post' ),
		'placeholder'	=> 'Shipment Label For Your Order',
		'default'		=> 'Shipment Label For Your Order',
		'desc_tip'		=> true,
		'class'			=>	'ph_canada_post_send_email_related_details ph_canadapost_labels_tab'
	),
	'email_content'	=> array(
		'title'		   	=> __( 'Content of Email With Label', 'wf-shipping-canada-post' ),
		'type'			=> 'textarea',
		'placeholder'	=> "<div>Please Download the Label</div>",
		'default'		=> "<div>Please Download the Label</div>",
		'css' 			=> 'width:403px;height: 150px;',
		'description'	=>	__( 'Define your own email HTML here. <br/><br/> [ORDER_NO] - Inserts the order number. <br/><br/> [ORDER_AMOUNT] - Inserts the total order cost. <br/><br/> [QR_CODE_EXPIRY_DATE] - Prints and attaches QR CODE expiry date for the shipments.', 'wf-shipping-canada-post' ),
		'desc_tip'		=> true,
		'class'			=>	'ph_canada_post_send_email_related_details ph_canadapost_labels_tab'
	),
);

// Packaging Settings.
$packaging_settings = array(

	'services_packaging'  => array(
		'title'			=> __( 'Canada Post Package Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Choose the packing options suitable for your store', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_packaging_tab'
	),
	'packing_method'  => array(
		'title'			=> __( 'Parcel Packing Method', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'per_item',
		'options'		=> array(
			'per_item'		=> __( 'Individual Packaging: Separate box for each item in the cart', 'wf-shipping-canada-post' ),
			'weight'		=> __( 'Max Weight Limit: Pack products in same box until limit is reached', 'wf-shipping-canada-post' ),
			'box_packing'	=> __( 'Flexible Packaging: Use boxes with customisable weight & dimension limits', 'wf-shipping-canada-post' ),
		),
		'class'			=> 'wc-enhanced-select packing_method ph_canadapost_packaging_tab',
	),
	'packing_algorithm'  	=> array(
		'title'			=> __( 'Packing Algorithm', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'volume_based',
		'options'		=> array(
			'volume_based'		=> __('Volume Based Packing', 'wf-shipping-canada-post' ),
			'stack_first'		=> __('Stack First Packing', 'wf-shipping-canada-post'),
			'new_algorithm'		=> __('Based on Volume Used & Item Count', 'wf-shipping-canada-post' ),
		),
		'class'			=> 'wc-enhanced-select canada_post_boxes ph_canadapost_packaging_tab',
	),
	'volumetric_weight'	=> array(
		'title'   		=> __('Enable Volumetric weight', 'wf-shipping-canada-post'),
		'type'			=> 'checkbox',
		'class'			=> 'ph_canadapost_packaging_tab',
		'label'			=> __('This option will calculate the volumetric weight. Then a comparison is made on the total weight of cart to the volumetric weight.</br>The higher weight of the two will be sent in the request.', 'wf-shipping-canada-post'),
		'default' 		=> 'no',
	),
	'max_weight'  => array(
		'title'			=> __( $max_weight_title, 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'default'		=> '30',
		'description'	=> __('Maximum weight per package. Default - 30.', 'wf-shipping-canada-post'),
		'desc_tip'		=> true,
		'class'			=> 'ph_canadapost_packaging_tab'
	),
	'weight_packing_process'   => array(
		'title'			=> __( 'Packing Process', 'wf-shipping-canada-post' ),
		'type'			=> 'select',
		'default'		=> 'pack_descending',
		'options'		=> array(
			'pack_descending'	=> __( 'Pack Heavier Items First', 'wf-shipping-canada-post' ),
			'pack_ascending'	=> __( 'Pack Lighter Items First', 'wf-shipping-canada-post' ),
		),
		'desc_tip'		=> true,
		'description'	=> __( 'Select your Packing Process.', 'wf-shipping-canada-post' ),
		'class'			=> 'wc-enhanced-select ph_canadapost_packaging_tab',
	),
	'default_manual_packing'  => array(
		'title'			=> __( 'Customize Packages', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'class'			=> 'ph_canadapost_packaging_tab',
		'label'			=> __('Enabling this option will offer complete customization of package weight, dimensions, number of packages and products within the package.', 'wf-shipping-canada-post'),
		'default' 		=> 'no',
	),

	'boxes'  => array(
		'type'			=> 'box_packing'
	),
);

// Manual Package Templates Settings.
$package_templates_settings = array(
	
	'templates-settings'		 => array(
		'title'			=> __( 'Set Package Weight & Dimensions', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Set custom package weight & dimensions and choose from different package templates while generating Canada Post labels manually.', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_packages_tab'
	),
	'enable_manual_packages'	  => array(
		'title'			=> __( 'Enable Package Templates', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enabling this option will allow you to chose from different package templates while generating Canada Post labels manually', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'no',
		'class'			=> 'ph_canadapost_packages_tab',
	),
	'manual_packages'  => array(
		'type'			=> 'manual_packages_section'
	),
);
	
// Pickup Settings.
$pickup_settings = array(	
	
	'pickup-title'		=> array(
		'title'			=> __( 'Canada Post Pickup Settings', 'wf-shipping-canada-post' ),
		'type'			=> 'title',
		'description'	=> __( 'Configure the Canada Post Pickup related settings', 'wf-shipping-canada-post' ),
		'class' 		=> 'ph_canadapost_pickup_tab',
	),
	'pickup'	  => array(
		'title'			=> __( 'Pickup', 'wf-shipping-canada-post' ),
		'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
		'type'			=> 'checkbox',
		'default'		=> 'yes',
		'description'	=> __( 'Enable this option if you want Canada Post to pickup the shipments from your store. Disable if you deposit your items at a Post Office or other Canada Post shipping facility', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_pickup_tab',
	),
	'pickup_point_id'	  => array(
		'title'			=> __( 'Pickup Point Id', 'wf-shipping-canada-post' ),
		'type'			=> 'text',
		'description'	=> __( '* Enter the 4 character alphanumeric site number of the deposit location. <br/> * To find the site number for your  deposit location, please <a href=“https://www.canadapost.ca/cpotools/apps/fdl/business/findDepositLocation?execution=e1s1” target=“_blank”>click here</a> <br/> * If Pickup Point Id value is empty, origin postal-code will sent as requested shipping point where you can deposit your shipments.', 'wf-shipping-canada-post' ),
		'class'			=> 'ph_canadapost_pickup_tab'
	),
);
	
	// Help & Support
$help_and_support_settings = array(

	'help_and_support'  => array(
		'type'			=> 'help_support_section'
	),
);

// Checking if settings fields are requested from Canada Post Global or Canada Post Zone section.
if( isset( $this->instance_id ) && !empty( $this->instance_id )  ) {

	$canada_post_settings = array(

		'title' 		 => array(
			'title'			=> __('Canada Post Method Title', 'wf-shipping-canada-post'),
			'type'			=> 'text',
			'default'		=> __('Canada Post Shipping', 'wf-shipping-canada-post'),
		),
		'services_title' => array(
			'title'		    => __('Services', 'wf-shipping-canada-post'),
			'type'		    => 'title',
			'description'	=> '',
		),
		'services'		 => array(
			'type'			=> 'services'
		),
		'shipping_method_instance_id'	=> array(
			'title'			=>	__( "Add Instance ID to Shipping Method", 'wf-shipping-canada-post' ),
			'label'   		=> __( "Enable", 'wf-shipping-canada-post' ),
			'type'			=>	'checkbox',
			'default'		=>	'no',
			'description'	=>	__( "Enable this option to add Instance ID to the shipping method while placing an order", 'wf-shipping-canada-post'),
			'desc_tip'		=> true,
		),
	);

} else {

	$canada_post_settings = array_merge(
	
		$general_settings,
		$rates_and_services_settings,
		$letter_mail_and_post,
		$shipping_labels_settings,
		$packaging_settings,
		$package_templates_settings,
		$pickup_settings,
		$help_and_support_settings
	);
}

return $canada_post_settings;


