<?php

/**
 * WC_Shipping_Purolator class.
 *
 * @extends WC_Shipping_Method
 */
class WC_Shipping_Purolator extends WC_Shipping_Method {


	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $soap_dev_location The URL for the SOAP development location.
	 */
	public $soap_dev_location = 'https://devwebservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $soap_prod_location The URL for the SOAP development location.
	 */
	public $soap_prod_location = 'https://webservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $wsdl_dev_path The URL for the SOAP development location.
	 */
	public $wsdl_dev_path = 'https://devwebservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx?wsdl';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $wsdl_prod_path The URL for the SOAP development location.
	 */
	public $wsdl_prod_path = 'https://webservices.purolator.com/EWS/V2/Estimating/EstimatingService.asmx?wsdl';

	/**
	 * Availability WSDL and URL's.
	 *
	 * @var string $soap_availability_dev_location The URL for the SOAP development location.
	 */
	public $soap_availability_dev_location = 'https://devwebservices.purolator.com/EWS/V2/ServiceAvailability/ServiceAvailabilityService.asmx';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $soap_availability_prod_location The URL for the SOAP development location.
	 */
	public $soap_availability_prod_location = 'https://webservices.purolator.com/EWS/V2/ServiceAvailability/ServiceAvailabilityService.asmx';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $wsdl_availability_dev_path The URL for the SOAP development location.
	 */
	public $wsdl_availability_dev_path = 'https://devwebservices.purolator.com/EWS/V2/ServiceAvailability/ServiceAvailabilityService.asmx?wsdl';

	/**
	 * Estimating WSDL and URL's.
	 *
	 * @var string $wsdl_availability_prod_path The URL for the SOAP development location.
	 */
	public $wsdl_availability_prod_path = 'https://webservices.purolator.com/EWS/V2/ServiceAvailability/ServiceAvailabilityService.asmx?wsdl';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $soap_shipment_dev_location The URL for the SOAP development location.
	 */
	public $soap_shipment_dev_location = 'https://devwebservices.purolator.com/EWS/V2/Shipping/ShippingService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $soap_shipment_prod_location The URL for the SOAP development location.
	 */
	public $soap_shipment_prod_location = 'https://webservices.purolator.com/EWS/V2/Shipping/ShippingService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_shipment_dev_path The URL for the SOAP development location.
	 */
	public $wsdl_shipment_dev_path = 'https://devwebservices.purolator.com/EWS/V2/Shipping/ShippingService.asmx?wsdl';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_shipment_prod_path The URL for the SOAP development location.
	 */
	public $wsdl_shipment_prod_path = 'https://webservices.purolator.com/EWS/V2/Shipping/ShippingService.asmx?wsdl';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $soap_getdocuments_dev_location The URL for the SOAP development location.
	 */
	public $soap_getdocuments_dev_location = 'https://devwebservices.purolator.com/PWS/V1/ShippingDocuments/ShippingDocumentsService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $soap_getdocuments_prod_location The URL for the SOAP development location.
	 */
	public $soap_getdocuments_prod_location = 'https://webservices.purolator.com/PWS/V1/ShippingDocuments/ShippingDocumentsService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_getdocuments_dev_path The URL for the SOAP development location.
	 */
	public $wsdl_getdocuments_dev_path = 'wsdl/ws_getdocuments/Development/ShippingDocumentsService.wsdl';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_getdocuments_prod_path The URL for the SOAP development location.
	 */
	public $wsdl_getdocuments_prod_path = 'wsdl/ws_getdocuments/Production/ShippingDocumentsService.wsdl';

	/**
	 * Tracking WSDL and URL's
	 *
	 * @var string $soap_tracking_dev_location The URL for the SOAP development location.
	 */
	public $soap_tracking_dev_location = 'https://devwebservices.purolator.com/PWS/V1/Tracking/TrackingService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $soap_tracking_prod_location The URL for the SOAP development location.
	 */
	public $soap_tracking_prod_location = 'https://webservices.purolator.com/PWS/V1/Tracking/TrackingService.asmx';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_tracking_dev_path The URL for the SOAP development location.
	 */
	public $wsdl_tracking_dev_path = 'wsdl/ws_tracking/Development/TrackingService.wsdl';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $wsdl_tracking_prod_path The URL for the SOAP development location.
	 */
	public $wsdl_tracking_prod_path = 'wsdl/ws_tracking/Production/TrackingService.wsdl';

	/**
	 * Purolator URL.
	 *
	 * @var string $uri The URL for the SOAP development location.
	 */
	public $uri = 'http://purolator.com/pws/datatypes/v2';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $uri_v1 The URL for the SOAP development location.
	 */
	public $uri_v1 = 'http://purolator.com/pws/datatypes/v1';

	/**
	 * Shipment WSDL and URL's.
	 *
	 * @var string $uriTracking The URL for the SOAP development location.
	 */
	public $uriTracking = 'http://purolator.com/pws/datatypes/v1';

	public $class_path;

	private $key = '';
	private $pass = '';

	private $request;

	private $soap_extension = false;

	private $boxes;

	private $total_weight = 0;
	private $total_count = 0;
	private $pieces_information;
	private $shipping_type;
	private $debug;
	private $custom_services;
	private $services;
	private $billing_account;
	private $contact_name;
	private $origin_street_number;
	private $origin_street_name;
	private $origin_city;
	private $origin_province;
	private $origin_postalcode;
	private $origin_country;
	private $area_code;
	private $phone_number;
	public $fee;
	private $fee_to_ship;
	private $pay_shipping_amount;
	private $soap_method;
	private $show_date;
	private $declare_value;
	private $need_signature;
	private $adult_signature;
	private $handling_time;
	private $printer_type;
	private $auto_create_label;
	private $delivery_date_sprint;
	private $delivery_date_format;
	private $button_added;

	public function __construct( $instance_id = 0 ) {
		$this->id = 'purolator';
		$this->instance_id = absint( $instance_id );
		$this->method_title = __( 'Purolator', 'woocommerce-shipping-purolator' );
		$this->supports           = array(
			'shipping-zones',
			'instance-settings',
			'settings',
		);

		$this->wsdl_dev_path = $this->wsdl_dev_path;
		$this->wsdl_prod_path = $this->wsdl_prod_path;

		$this->wsdl_availability_dev_path = $this->wsdl_availability_dev_path;
		$this->wsdl_availability_prod_path = $this->wsdl_availability_prod_path;

		// Used for weight based packing only
		$this->max_weight = '150';

		$this->class_path = plugin_dir_path( __FILE__ );

		global $wpdb;

		$wpdb->query( "DELETE FROM `$wpdb->options` WHERE `option_name` LIKE ('_transient_shipping_" . $this->id . "_%') OR `option_name` LIKE ('_transient_wc_ship_%')" );

		if ( class_exists( 'SoapClient' ) && class_exists( 'SoapHeader' ) && $this->soap_method != 'nusoap' ) {
			$this->soap_extension = true;
			$this->add_notice( 'Use native SoapHeader extension.<br />' );
		} else {
			require_once 'nusoap/lib/nusoap.php';
			$this->add_notice( 'Use nusoap extension.<br />' );
		}

		$this->services = include 'data/data-services.php';
		$this->init();
	}

	/**
	 * is_available function.
	 *
	 * @param array $package
	 * @return bool
	 */
	public function is_available( $package ) {
		if ( empty( $package['destination']['country'] ) ) {
			return false;
		}

		return apply_filters( 'woocommerce_shipping_purolator_is_available', true, $package );
	}

	/**
	 * Initialize settings
	 *
	 * @version 2.4.0
	 * @since 2.4.0
	 * @return bool
	 */
	private function set_settings() {
		$this->title                = $this->get_option( 'title', $this->method_title );
		$this->contact_name         = substr( $this->get_option( 'contact_name', '' ), 0, 30 );

		$this->company_name = $this->get_option( 'company_name', '' );
		$this->department = $this->get_option( 'department', '' );
		$this->origin_street_number = $this->get_option( 'origin_street_number', '' );
		$this->origin_street_name   = $this->get_option( 'origin_street_name', '' );
		$this->origin_city          = $this->get_option( 'origin_city', '' );
		$this->origin_province      = $this->get_option( 'origin_province', WC()->countries->get_base_state() );
		$this->origin_postalcode    = $this->get_option( 'origin_postalcode', '' );
		$this->country_code         = $this->get_option( 'country_code', '1' );
		$this->area_code            = $this->get_option( 'area_code', '877' );
		$this->phone_number         = $this->get_option( 'phone_number', '222-2222' );
		$this->fee                  = $this->get_option( 'fee', '' );
		$this->fee_to_ship          = 'yes' === $this->get_option( 'fee_to_ship', 'no' );
		$this->production_key       = $this->get_option( 'production_key', '' );
		$this->pay_shipping_amount  = $this->get_option( 'pay_shipping_amount', '' );
		$this->production_pass      = $this->get_option( 'production_pass', '' );
		$this->development_key      = $this->get_option( 'development_key', '' );
		$this->development_pass     = $this->get_option( 'development_pass', '' );
		$this->billing_account      = $this->get_option( 'billing_account', '' );
		$this->multiple_rates       = true;
		$this->rates                = array();
		$this->debug                = 'yes' === $this->get_option( 'debug', 'no' );
		$this->soap_method          = $this->get_option( 'soap_method', 'auto' );
		$this->test_mode            = 'yes' === $this->get_option( 'test_mode', 'no' );
		$this->show_date            = 'yes' === $this->get_option( 'show_date', 'no' );
		$this->declare_value        = 'yes' === $this->get_option( 'declare_value', 'yes' );
		$this->need_signature       = 'yes' === $this->get_option( 'need_signature', 'no' );
		$this->adult_signature      = 'yes' === $this->get_option( 'adult_signature', 'no' );
		$this->handling_time        = $this->get_option( 'handling_time', '' );
		$this->delivery_date_sprint = $this->get_option( 'delivery_date_sprint', '' );
		$this->delivery_date_format = $this->get_option( 'delivery_date_format', '' );
		$this->packing_method       = $this->get_option( 'packing_method', 'per_item' );
		$this->printer_type         = $this->get_option( 'printer_type', 'Regular' );
		$this->auto_create_label    = 'yes' === $this->get_option( 'auto_create_label', 'no' );
		$this->boxes                = $this->get_option( 'boxes', array() );
		$this->custom_services      = $this->get_option( 'services', array() );
		$this->button_added      	= false;

		if ( $this->test_mode ) {
			$this->key                          = $this->development_key;
			$this->pass                         = $this->development_pass;
			$this->soap_location                = $this->soap_dev_location;
			$this->wsdl_path                    = $this->wsdl_dev_path;
			$this->soap_availability_location   = $this->soap_availability_dev_location;
			$this->wsdl_availability_path       = $this->wsdl_availability_dev_path;
			$this->soap_shipment_location       = $this->soap_shipment_dev_location;
			$this->wsdl_shipment_path           = $this->wsdl_shipment_dev_path;
			$this->soap_getdocuments_location   = $this->soap_getdocuments_dev_location;
			$this->wsdl_getdocuments_path       = $this->wsdl_getdocuments_dev_path;
			$this->soap_tracking_location       = $this->soap_tracking_dev_location;
			$this->wsdl_tracking_path           = $this->wsdl_tracking_dev_path;
		} else {
			$this->key                          = $this->production_key;
			$this->pass                         = $this->production_pass;
			$this->soap_location                = $this->soap_prod_location;
			$this->wsdl_path                    = $this->wsdl_prod_path;
			$this->availability_location   = $this->soap_availability_prod_location;
			$this->wsdl_availability_path       = $this->wsdl_availability_prod_path;
			$this->soap_shipment_location       = $this->soap_shipment_prod_location;
			$this->wsdl_shipment_path           = $this->wsdl_shipment_prod_path;
			$this->soap_getdocuments_location   = $this->soap_getdocuments_prod_location;
			$this->wsdl_getdocuments_path       = $this->wsdl_getdocuments_prod_path;
			$this->soap_tracking_location       = $this->soap_tracking_prod_location;
			$this->wsdl_tracking_path           = $this->wsdl_tracking_prod_path;
		}

		return true;
	}

	/**
	 * Init function.
	 *
	 * @access private
	 * @return void
	 */
	private function init() {
		// Load the settings.
		$this->init_form_fields();
		$this->set_settings();

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );

		add_action( 'woocommerce_email_order_meta_keys', array( $this, 'email_order_meta_keys' ), 10, 2 );

		add_action( 'woocommerce_order_status_on-hold', array( $this, 'order_status_onhold' ) );

		add_action( 'woocommerce_product_data_panels', array( $this, 'product_data_panels' ) );

		add_filter( 'woocommerce_product_data_tabs', array( $this, 'product_data_tabs' ), 1 );

		add_action( 'wp_ajax_wc_cart', 'force_shipping_update_ajax' );
		add_action( 'wp_ajax_nopriv_wc_cart', 'force_shipping_update_ajax' );

		$this->type = $this->get_option( 'type', 'class' );
		$this->cost = $this->get_option( 'cost' );
		$this->ship_cost = array();
	}

	public function force_shipping_update_ajax( $cart_item_key, $quantity ) {
		$shipping_class = new WC_Shipping_Purolator();
	
		if ( method_exists( $shipping_class, 'get_shipping_request' ) ) {
			$packages = WC()->cart->get_shipping_packages();
			if ( ! empty( $packages ) ) {
				$shipping_class->get_shipping_request( $packages[0] );
			}
		}
	}
	/**
	 * Process settings on save
	 *
	 * @access public
	 * @return void
	 */
	public function process_admin_options() {
		parent::process_admin_options();

		$this->set_settings();
	}

	/**
	 * Initialise Gateway Settings Form Fields
	 */
	public function init_form_fields() {

		$this->instance_form_fields = array(
			'title'            => array(
				'title'       => __( 'Method Title', 'woocommerce-shipping-purolator' ),
				'type'        => 'text',
				'description' => __( 'This controls the title which the user sees during checkout.', 'woocommerce-shipping-purolator' ),
				'default'     => __( 'Purolator', 'woocommerce-shipping-purolator' ),
				'desc_tip'    => true,
			),
			'packing_section_title' => array(
				'title' => __( 'Packing Information', 'woocommerce-shipping-purolator' ),
				'type' => 'title',
				'description' => __( 'Fill in your desired packing information.', 'woocommerce-shipping-purolator' ),
				'id' => 'packing_section_title',
			),
			'packing_method'  => array(
				'title'           => __( 'Parcel Packing Method', 'woocommerce-shipping-purolator' ),
				'type'            => 'select',
				'default'         => '',
				'class'           => 'packing_method',
				'options'         => array(
					'per_item'       => __( 'Default: Pack items individually', 'woocommerce-shipping-purolator' ),
					'weight'         => __( 'Weight of all items', 'woocommerce-shipping-purolator' ),
					'box_packing'    => __( 'Recommended: Pack into boxes with weights and dimensions', 'woocommerce-shipping-purolator' ),
				),
			),
			'boxes'  => array(
				'type'            => 'box_packing',
			),
			'services'  => array(
				'type'            => 'services',
			),
			'declare_value' => array(
				'title' => __( 'Declare cart total', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable the declaration of the cart total', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Enabling this feature will send the cart total to Purolator, it will increase the shipping cost if the total is more than 100$ CAD', 'woocommerce-shipping-purolator' ),
				'default' => 'yes',
			),
			'need_signature' => array(
				'title' => __( 'Need signature', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable signature requirements', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Enabling this feature will tell Purolator to calculate the cost with a signature', 'woocommerce-shipping-purolator' ),
				'default' => 'no',
			),
			'adult_signature' => array(
				'title' => __( 'Adult signature', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable adult signature requirements', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Enabling this feature will tell Purolator if the request is to have somebody 19+ sign for the shipment', 'woocommerce-shipping-purolator' ),
				'default' => 'no',
			),
			'handling_time' => array(
				'title' => __( 'Handling time', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Handling time in days. Enter a number of days.', 'woocommerce-shipping-purolator' ),
				'default' => '0',
			),
			'show_date' => array(
				'title' => __( 'Delivery date', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable display delivery date', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Show the approximately delivery date based on handling time and purolator', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'delivery_date_sprint' => array(
				'title' => __( 'Delivery date display', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'How to show the delivery date. Ex.: Delivery date: %s', 'woocommerce-shipping-purolator' ),
				'default' => '(Delivery date: %s)',
			),
			'delivery_date_format' => array(
				'title' => __( 'Delivery date format', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Format of the delivery date. Ex.: j F Y', 'woocommerce-shipping-purolator' ),
				'default' => get_option( 'date_format' ),
			),
			'fee' => array(
				'title' => __( 'Handling Fee', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Fee excluding tax. Enter an amount, e.g. 2.50, or a percentage, e.g. 5%.', 'woocommerce-shipping-purolator' ),
				'default' => '0',
			),
			'fee_to_ship' => array(
				'title' => __( 'Apply handling fee to shipping rate.', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Instead of applying handling fee to product value, apply it to shipping rate.', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'pay_shipping_amount' => array(
				'title' => __( 'Pay part of the shipping costs', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter a percentage here, it will be use to calculate what part of the shipping you pay.', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'auto_create_label' => array(
				'title' => __( 'Auto create label', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable Auto Create Label mode', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'By enabling this, each time an order is received a Purolator label will be created and a link will added in the order email. Please note that the label created will be available for printing only for 48 hours due to a limitation by Purolator.', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'soap_method' => array(
				'title' => __( 'SOAP Method', 'woocommerce-shipping-purolator' ),
				'type' => 'select',
				'default' => 'auto',
				'description' => __( 'Do not touch this if you don\'t know what you are doing', 'woocommerce-shipping-purolator' ),
				'options' => array(
					'auto' => __( 'Automatic (Native SOAP first, NuSOAP fallback)', 'woocommerce-shipping-purolator' ),
					'nusoap' => __( 'NuSOAP', 'woocommerce-shipping-purolator' ),
				),
			),
		);

		/* Shipping class costs fields */

		$shipping_classes = WC()->shipping()->get_shipping_classes();
		$cost_desc = __( 'Enter a cost (excl. tax) or sum, e.g. <code>10.00 * [qty]</code>.', 'woocommerce' ) . '<br/><br/>' . __( 'Use <code>[qty]</code> for the number of items, <br/><code>[cost]</code> for the total cost of items, and <code>[fee percent="10" min_fee="20" max_fee=""]</code> for percentage based fees.', 'woocommerce' );
		if ( ! empty( $shipping_classes ) ) {
			$this->instance_form_fields['class_costs'] = array(
				'title'       => __( 'Shipping class costs', 'woocommerce' ),
				'type'        => 'title',
				'default'     => '',
				/* translators: %s: URL for link. */
				'description' => sprintf( __( 'These costs can optionally be added based on the <a href="%s">product shipping class</a>.', 'woocommerce' ), admin_url( 'admin.php?page=wc-settings&tab=shipping&section=classes' ) ),
			);
			foreach ( $shipping_classes as $shipping_class ) {
				if ( ! isset( $shipping_class->term_id ) ) {
					continue;
				}
				$this->instance_form_fields[ 'class_cost_' . $shipping_class->term_id ] = array(
					/* translators: %s: shipping class name */
					'title'             => sprintf( __( '"%s" shipping class cost', 'woocommerce' ), esc_html( $shipping_class->name ) ),
					'type'              => 'text',
					'placeholder'       => __( 'N/A', 'woocommerce' ),
					'description'       => $cost_desc,
					'default'           => $this->get_option( 'class_cost_' . $shipping_class->slug ), // Before 2.5.0, we used slug here which caused issues with long setting names.
					'desc_tip'          => true,
					'sanitize_callback' => array( $this, 'sanitize_cost' ),
				);
			}

			$this->instance_form_fields['no_class_cost'] = array(
				'title'             => __( 'No shipping class cost', 'woocommerce' ),
				'type'              => 'text',
				'placeholder'       => __( 'N/A', 'woocommerce' ),
				'description'       => $cost_desc,
				'default'           => '',
				'desc_tip'          => true,
				'sanitize_callback' => array( $this, 'sanitize_cost' ),
			);

			$this->instance_form_fields['type'] = array(
				'title'   => __( 'Calculation type', 'woocommerce' ),
				'type'    => 'select',
				'class'   => 'wc-enhanced-select',
				'default' => 'class',
				'options' => array(
					'class' => __( 'Per class: Charge shipping for each shipping class individually', 'woocommerce' ),
					'order' => __( 'Per order: Charge shipping for the most expensive shipping class', 'woocommerce' ),
				),
			);
		} // end

		$this->form_fields = array(
			'notice'        => array(
				'type'        => 'title',
				'description' => sprintf( __( 'You must have a Production Key and Password to calculate Purolator Shipping, <a href="%s" target="_blank">click here</a> to register an account with Purolator.', 'woocommerce-shipping-purolator' ), 'https://eship.purolator.com/site/en/createnewuser.aspx?sfopl=true' ),
			),
			'api'           => array(
				'title'           => __( 'API Settings', 'woocommerce-shipping-purolator' ),
				'type'            => 'title',
				'description'     => __( 'Your API access details. Please contact Purolator if you have yet to receive these details from them.', 'woocommerce-shipping-purolator' ),
			),
			'development_key' => array(
				'title' => __( 'Development Key', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'css' => 'width: 250px;',
				'description' => __( 'Your Development Key to retrieve shipping rates', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'development_pass' => array(
				'title' => __( 'Development Password', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Your Development Password to retrieve shipping rates', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'production_key' => array(
				'title' => __( 'Production Key', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'css' => 'width: 250px;',
				'description' => __( 'Your Production Key to retrieve shipping rates', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'production_pass' => array(
				'title' => __( 'Production Password', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Your Production Password to retrieve shipping rates', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'billing_account' => array(
				'title' => __( 'Billing Account Number', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Your Billing Account Number to retrieve shipping rates', 'woocommerce-shipping-purolator' ),
				'default' => '9999999999',
			),
			'contact_section_title' => array(
				'title' => __( 'Contact Information', 'woocommerce-shipping-purolator' ),
				'type' => 'title',
				'description' => __( 'Fill in your store owner contact information.', 'woocommerce-shipping-purolator' ),
				'id' => 'contact_section_title',
			),
			'contact_name' => array(
				'title' => __( 'Contact name', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'custom_attributes' => array(
					'maxlength' => '30',
					'required' => true,
				),
				'description' => __( 'Will be used as Contact name when creating / printing Purolator shipping label (30 chars max.)', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'company_name' => array(
				'title' => __( 'Company name', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your company name.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'department' => array(
				'title' => __( 'Department', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your department.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'origin_street_number' => array(
				'title' => __( 'Origin street number', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your origin street number.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'origin_street_name' => array(
				'title' => __( 'Origin street name', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your origin street name.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'origin_city' => array(
				'title' => __( 'Origin city name', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your origin city name.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'origin_province' => array(
				'title' => __( 'Origin province/state', 'woocommerce-shipping-purolator' ),
				'type' => 'select',
				'default' => WC()->countries->get_base_state(),
				'options' => WC()->countries->states['CA'],
			),
			'origin_postalcode' => array(
				'title' => __( 'Origin Postal code', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your origin postal code.', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'country_code' => array(
				'title' => __( 'Country code', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your country code. Ex.: 1', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'area_code' => array(
				'title' => __( 'Area code', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your area code. Ex.: 877', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'phone_number' => array(
				'title' => __( 'Phone number', 'woocommerce-shipping-purolator' ),
				'type' => 'text',
				'description' => __( 'Enter your phone number. Ex.: 1234567', 'woocommerce-shipping-purolator' ),
				'default' => __( '', 'woocommerce-shipping-purolator' ),
			),
			'shipment' => array(
				'title'           => __( 'Printer Settings', 'woocommerce-shipping-purolator' ),
				'type'            => 'title',
				'description'     => __( 'Set your printer settings', 'woocommerce-shipping-purolator' ),
			),
			'printer_type'  => array(
				'title'           => __( 'Printer type', 'woocommerce-shipping-purolator' ),
				'type'            => 'select',
				'default'         => '',
				'class'           => 'printer_type',
				'options'         => array(
					'Regular'   => __( 'Default: Regular', 'woocommerce-shipping-purolator' ),
					'Thermal'   => __( 'Thermal', 'woocommerce-shipping-purolator' ),
				),
			),
			'advanced_settings_title' => array(
				'title' => __( 'Developer Settings', 'woocommerce-shipping-purolator' ),
				'type' => 'title',
				'description' => __( 'Settings for developers, which assist with testing and optimising for your server.', 'woocommerce-shipping-purolator' ),
				'id' => 'advanced_settings_title',
			),
			'test_mode' => array(
				'title' => __( 'Development Mode', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable Development Mode', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Use of development variable for Purolator, must be enable to use your development Key and Password', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'debug' => array(
				'title' => __( 'Debug Mode', 'woocommerce-shipping-purolator' ),
				'label' => __( 'Enable Debug Mode', 'woocommerce-shipping-purolator' ),
				'type' => 'checkbox',
				'description' => __( 'Output the response from Purolator on the cart/checkout for debugging purposes.', 'woocommerce-shipping-purolator' ),
				'default' => '',
			),
			'download_xml' => array(
				'title'       => __( 'Download XML Log', 'woocommerce-shipping-purolator' ),
				'default'     => __( 'Download', 'woocommerce-shipping-purolator' ),
				'type'        => 'button',
				'class'       => 'button button-primary',
				'description' => __( 'Click the button below to download the XML log of API errors.', 'woocommerce-shipping-purolator' ),
			),
		);
	}

	/**
	 * generate_services_html function.
	 */
	public function generate_services_html() {
		ob_start();
		include 'views/html-services.php';
		return ob_get_clean();
	}

	/**
	 * validate_services_field function.
	 *
	 * @access public
	 * @param mixed $key
	 * @return array
	 */
	public function validate_services_field( $key ) {
		$posted_services  = ! empty( $_POST['wc_purolator_services'] ) ? array_map( 'wc_clean', $_POST['wc_purolator_services'] ) : array();

		return $posted_services;
	}

	private function add_notice( $message, $notice_type = 'notice' ) {
		if ( ! $this->debug || 'yes' !== $this->enabled || is_admin() ) {
			return false;
		}

		wc_add_notice( $message, $notice_type );
	}

	public function email_order_meta_keys( $show_fields, $sent_to_admin ) {

		if ( ! $sent_to_admin ) {
			return $show_fields;
		}

		$show_fields[] = 'Purolator Label Link';

		return $show_fields;
	}

	public function order_status_onhold( $order_id ) {

		$order = wc_get_order( $order_id );

		if ( method_exists( $order, 'has_shipping_method' ) ) {

			$shipping_methods = $order->get_shipping_methods();

			$is_purolator = false;

			if ( ! $shipping_methods ) {
				return;
			}

			foreach ( $shipping_methods as $shipping_method ) {
				if ( strpos( $shipping_method['method_id'], $this->id ) !== false ) {
					$is_purolator = true;
				}
			}
		} else {
			$is_purolator = strpos( ( version_compare( WC_VERSION, '3.0', '<' ) ? $order->shipping_method : $order->get_shipping_method() ), $this->id ) !== false;
		}

		if ( $this->auto_create_label && $is_purolator ) {
			$purolator_ajax = new WC_Shipping_Purolator_Ajax();

			$return = $purolator_ajax->process_label( $order_id );
		}
	}

	public function product_data_panels() {

		global $post;
		$post_id = $post->ID;

		// Export data
		$export_informations = get_post_meta( $post_id, '_export_informations', true );

		echo '<div id="export_product_data" class="panel woocommerce_options_panel">';

		echo '<div class="options_group">';

		woocommerce_wp_checkbox(
			array(
				'id' => '_export_is_documents',
				'wrapper_class' => 'show_if_simple show_if_variable',
				'label' => __( 'Documents only', 'woocommerce-shipping-purolator' ),
				'description' => __(
					'Enable this if this product is only documents.',
					'woocommerce-shipping-purolator'
				),
			)
		);

		woocommerce_wp_text_input(
			array(
				'id' => '_export_description',
				'label' => __( 'Description', 'woocommerce-shipping-purolator' ),
				'placeholder' => '',
				'description' => __( 'Small description of the product.', 'woocommerce-shipping-purolator' ),
				'class' => 'long',
			)
		);

		woocommerce_wp_select(
			array(
				'id' => '_export_country_of_manufacture',
				'label' => __( 'Country of manufacture', 'woocommerce-shipping-purolator' ),
				'description' => __( 'Select where the product was manufactured.', 'woocommerce-shipping-purolator' ),
				'class' => 'short',
				'options' => WC()->countries->countries,
			)
		);

		echo '</div>';

		echo '</div>';
	}

	public function product_data_tabs( $tabs ) {

		$tabs['export'] = array(
			'label'  => __( 'Export', 'woocommerce-shipping-purolator' ),
			'target' => 'export_product_data',
			'class'  => array( 'hide_if_virtual', 'hide_if_grouped', 'hide_if_external' ),
		);

		return $tabs;
	}

	function create_soap_client( $wsdl, $location, $ref = 'Shipping', $version = '2.0' ) {
		if ( $this->soap_extension ) {
			$client = new SoapClient(
				$wsdl,
				array(
					'trace'         => true,
					'location'      => $location,
					'uri'           => $this->uri,
					'login'         => $this->key,
					'password'      => html_entity_decode( $this->pass ),
					'exceptions'    => false,
				)
			);
			// Define the SOAP Envelope Headers
			$headers[] = new SoapHeader(
				$this->uri,
				'RequestContext',
				array(
					'Version'           => $version,
					'Language'          => 'en',
					'GroupID'           => 'xxx',
					'RequestReference'  => $ref,
				)
			);
			// Apply the SOAP Header to your client
			$client->__setSoapHeaders( $headers );
		} else {
			$client = new nusoap_client(
				$wsdl,
				true,
				array(
					'trace'     => true,
					'location'  => $location,
					'uri'       => $this->uri,
					'login'     => $this->key,
					'password'  => html_entity_decode( $this->pass ),
				)
			);
			$client->soap_defencoding = 'UTF-8';
			$client->setCredentials( $this->key, $this->pass );
			$client->setHeaders( '<ns2:RequestContext><ns2:Version>' . $version . '</ns2:Version><ns2:Language>fr</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>' . $ref . '</ns2:RequestReference></ns2:RequestContext>' );
		}
		return ( $client );
	}

	function create_soap_client_document( $wsdl, $location, $ref = 'Shipping', $version = '2.0' ) {
		if ( $this->soap_extension ) {
			$client = new SoapClient(
				$wsdl,
				array(
					'trace'         => true,
					'location'      => $location,
					'uri'           => 'http://purolator.com/pws/datatypes/v1',
					'login'         => $this->key,
					'password'      => html_entity_decode( $this->pass ),
					'exceptions'    => false,
				)
			);

			// Define the SOAP Envelope Headers
			$headers[] = new SoapHeader(
				'http://purolator.com/pws/datatypes/v1',
				'RequestContext',
				array(
					'Version'           => $version,
					'Language'          => 'en',
					'GroupID'           => 'xxx',
					'RequestReference'  => $ref,
				)
			);
			// Apply the SOAP Header to your client
			$client->__setSoapHeaders( $headers );
		} else {
			$client = new nusoap_client(
				$wsdl,
				true,
				array(
					'trace'     => true,
					'location'  => $location,
					'uri'       => $this->uri,
					'login'     => $this->key,
					'password'  => html_entity_decode( $this->pass ),
				)
			);
			$client->soap_defencoding = 'UTF-8';
			$client->setCredentials( $this->key, $this->pass );
			$client->setHeaders( '<ns2:RequestContext><ns2:Version>' . $version . '</ns2:Version><ns2:Language>fr</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>' . $ref . '</ns2:RequestReference></ns2:RequestContext>' );
		}

		return ( $client );
	}

	function create_soap_client_tracking( $wsdl, $location, $ref = 'Shipping', $version = '2.0' ) {
		if ( $this->soap_extension ) {
			$client = new SoapClient(
				$wsdl,
				array(
					'trace'         => true,
					'location'      => $location,
					'uri'           => $this->uriTracking,
					'login'         => $this->key,
					'password'      => html_entity_decode( $this->pass ),
				)
			);

			// Define the SOAP Envelope Headers
			$headers[] = new SoapHeader(
				$this->uriTracking,
				'RequestContext',
				array(
					'Version'           => $version,
					'Language'          => 'en',
					'GroupID'           => 'xxx',
					'RequestReference'  => $ref,
				)
			);
			// Apply the SOAP Header to your client
			$client->__setSoapHeaders( $headers );
		} else {
			$client = new nusoap_client(
				$wsdl,
				true,
				array(
					'trace'     => true,
					'location'  => $location,
					'uri'       => $this->uri,
					'login'     => $this->key,
					'password'  => html_entity_decode( $this->pass ),
				)
			);
			$client->soap_defencoding = 'UTF-8';
			$client->setCredentials( $this->key, $this->pass );
			$client->setHeaders( '<ns2:RequestContext><ns2:Version>' . $version . '</ns2:Version><ns2:Language>fr</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>' . $ref . '</ns2:RequestReference></ns2:RequestContext>' );
		}

		return ( $client );
	}



	function create_soap_client_v1( $wsdl, $location, $ref = 'Shipping', $version = '1.0' ) {
		if ( $this->soap_extension ) {
			$client = new SoapClient(
				$wsdl,
				array(
					'trace'         => true,
					'location'      => $location,
					'uri'           => $this->uri_v1,
					'login'         => $this->key,
					'password'      => html_entity_decode( $this->pass ),
					'exceptions'    => false,
				)
			);

			// Define the SOAP Envelope Headers
			$headers[] = new SoapHeader(
				$this->uri_v1,
				'RequestContext',
				array(
					'Version'           => $version,
					'Language'          => 'en',
					'GroupID'           => 'xxx',
					'RequestReference'  => $ref,
				)
			);
			// Apply the SOAP Header to your client
			$client->__setSoapHeaders( $headers );
		} else {
			$client = new nusoap_client(
				$wsdl,
				true,
				array(
					'trace'     => true,
					'location'  => $location,
					'uri'       => $this->uri_v1,
					'login'     => $this->key,
					'password'  => html_entity_decode( $this->pass ),
				)
			);
			$client->soap_defencoding = 'UTF-8';
			$client->setCredentials( $this->key, $this->pass );
			$client->setHeaders( '<ns2:RequestContext><ns2:Version>' . $version . '</ns2:Version><ns2:Language>fr</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>' . $ref . '</ns2:RequestReference></ns2:RequestContext>' );
		}
		return ( $client );
	}


	/**
	 * Get shipping quotes based on change of shipping address
	 *
	 * @method calculate_shipping
	 * @abstract setup shipping rate for each selected shipping option
	 */
	function calculate_shipping( $package = array() ) {

		/* Related to Shipping class costs code */
		global $woocommerce;
		$this->add_notice( 'Enter calculate shipping function.<br />' );

		$this->add_notice( 'Checking the Product Shipping Class.<br />' );

		$rate = array(
			'cost'    => 0,
		);

		// Calculate the costs.
		$has_costs = false; // True when a cost is set. False if all costs are blank strings.
		$cost      = $this->get_option( 'cost' );

		if ( '' !== $cost ) {
			$has_costs    = true;
			$rate['cost'] = $this->evaluate_cost(
				$cost,
				array(
					'qty'  => $this->get_package_item_qty( $package ),
					'cost' => $package['contents_cost'],
				)
			);
		}

		// Add shipping class costs.
		$shipping_classes = WC()->shipping()->get_shipping_classes();

		if ( ! empty( $shipping_classes ) ) {
			$found_shipping_classes = $this->find_shipping_classes( $package );
			$highest_class_cost     = 0;

			foreach ( $found_shipping_classes as $shipping_class => $products ) {
				// Also handles BW compatibility when slugs were used instead of ids.
				$shipping_class_term = get_term_by( 'slug', $shipping_class, 'product_shipping_class' );
				$class_cost_string   = $shipping_class_term && $shipping_class_term->term_id ? $this->get_option( 'class_cost_' . $shipping_class_term->term_id, $this->get_option( 'class_cost_' . $shipping_class, '' ) ) : $this->get_option( 'no_class_cost', '' );

				if ( '' === $class_cost_string ) {
					continue;
				}

				$has_costs  = true;
				$class_cost = $this->evaluate_cost(
					$class_cost_string,
					array(
						'qty'  => array_sum( wp_list_pluck( $products, 'quantity' ) ),
						'cost' => array_sum( wp_list_pluck( $products, 'line_total' ) ),
					)
				);

				if ( 'class' === $this->type ) {
					$rate['cost'] += $class_cost;
				} else {
					$highest_class_cost = $class_cost > $highest_class_cost ? $class_cost : $highest_class_cost;
				}
			}

			if ( 'order' === $this->type && $highest_class_cost ) {
				$rate['cost'] += $highest_class_cost;
			}
		}

		if ( $has_costs ) {
			$this->ship_cost = $rate;
		} // end

		$update_rates = false;
		$cart_items = WC()->cart->get_cart();
		foreach ( $cart_items as $id => $cart_item ) {
			$cart_temp[] = $id . $cart_item['quantity'];
		}
		$cart_hash = hash( 'MD5', serialize( $cart_temp ) );

		if ( ! $this->debug ) {
			$cache_data = get_transient( get_class( $this ) );
		} else {
			$cache_data = '';
		}

		if ( $cache_data ) {
			if ( $cache_data['cart_hash'] == $cart_hash && $cache_data['shipping_data']['postalcode'] == $package['destination']['postcode'] && $cache_data['shipping_data']['State'] == $package['destination']['state'] && $cache_data['shipping_data']['Country'] == $package['destination']['country'] ) {
				$this->rates = $cache_data['rates'];
				$this->ship_cost = $rate['cost'];
				$this->add_notice( 'Shipping update not required.<br />' );
			} else {
				$this->add_notice( 'Shipping update required.<br />' );
				$update_rates = true;
			}
		} else {
			$this->add_notice( 'Shipping update required.<br />' );
			$update_rates = true;
		}

		$is_cart_action = isset( $_REQUEST['update_cart'] ) ? true : false;
		
		// only update rates when needed
		if ( $update_rates ) {
			if ( is_checkout() || is_cart() || wp_doing_ajax() || $is_cart_action ) {
				$this->add_notice( 'Processing shipping request...<br />' );
		
				if ( $this->get_shipping_request( $package ) ) {
					$cache_data['shipping_data'] = array(
						'postalcode' => $package['destination']['postcode'],
						'State'      => $package['destination']['state'],
						'Country'    => $package['destination']['country'],
					);
					$cache_data['cart_hash'] = $cart_hash;
					$cache_data['rates']     = $this->rates;
		
					set_transient( get_class( $this ), $cache_data );
		
					$this->add_notice( 'Shipping rates updated and cached.<br />' );
				}
			} else {
				$this->add_notice( 'No shipping request triggered.<br />' );
			}
		}
	}

	/* Start */
	/**
	 * Evaluate a cost from a sum/string.
	 *
	 * @param  string $sum Sum of shipping.
	 * @param  array  $args Args, must contain `cost` and `qty` keys. Having `array()` as default is for back compat reasons.
	 * @return string
	 */
	protected function evaluate_cost( $sum, $args = array() ) {
		// Add warning for subclasses.
		if ( ! is_array( $args ) || ! array_key_exists( 'qty', $args ) || ! array_key_exists( 'cost', $args ) ) {
			wc_doing_it_wrong( __FUNCTION__, '$args must contain `cost` and `qty` keys.', '4.0.1' );
		}

		include_once WC()->plugin_path() . '/includes/libraries/class-wc-eval-math.php';

		// Allow 3rd parties to process shipping cost arguments.
		$args           = apply_filters( 'woocommerce_evaluate_shipping_cost_args', $args, $sum, $this );
		$locale         = localeconv();
		$decimals       = array( wc_get_price_decimal_separator(), $locale['decimal_point'], $locale['mon_decimal_point'], ',' );
		$this->fee_cost = $args['cost'];

		// Expand shortcodes.
		add_shortcode( 'fee', array( $this, 'fee' ) );

		$sum = do_shortcode(
			str_replace(
				array(
					'[qty]',
					'[cost]',
				),
				array(
					$args['qty'],
					$args['cost'],
				),
				$sum
			)
		);

		remove_shortcode( 'fee', array( $this, 'fee' ) );

		// Remove whitespace from string.
		$sum = preg_replace( '/\s+/', '', $sum );

		// Remove locale from string.
		$sum = str_replace( $decimals, '.', $sum );

		// Trim invalid start/end characters.
		$sum = rtrim( ltrim( $sum, "\t\n\r\0\x0B+*/" ), "\t\n\r\0\x0B+-*/" );

		// Do the math.
		return $sum ? WC_Eval_Math::evaluate( $sum ) : 0;
	}


	/**
	 * Get items in package.
	 *
	 * @param  array $package Package of items from cart.
	 * @return int
	 */
	public function get_package_item_qty( $package ) {
		$total_quantity = 0;
		foreach ( $package['contents'] as $item_id => $values ) {
			if ( $values['quantity'] > 0 && $values['data']->needs_shipping() ) {
				$total_quantity += $values['quantity'];
			}
		}
		return $total_quantity;
	}

	/**
	 * Finds and returns shipping classes and the products with said class.
	 *
	 * @param mixed $package Package of items from cart.
	 * @return array
	 */
	public function find_shipping_classes( $package ) {
		$found_shipping_classes = array();

		foreach ( $package['contents'] as $item_id => $values ) {
			if ( $values['data']->needs_shipping() ) {
				$found_class = $values['data']->get_shipping_class();

				if ( ! isset( $found_shipping_classes[ $found_class ] ) ) {
					$found_shipping_classes[ $found_class ] = array();
				}

				$found_shipping_classes[ $found_class ][ $item_id ] = $values;
			}
		}

		return $found_shipping_classes;
	}

	/* End */

	private function insert_ns( $request ) {

		if ( ! is_array( $request ) ) {
			return $request;
		}

		$ns_request = array();

		foreach ( $request as $key => $req ) {

			if ( is_array( $req ) ) {

				$req = $this->insert_ns( $req );
			}

			$ns_request[ 'ns2:' . $key ] = $req;
		}

		return $ns_request;
	}

	/**
	 * validate_address function. Used Purolator address verification
	 *
	 * @access public
	 * @param mixed $address
	 * @return $address
	 */
	public function validate_address( $address ) {
		$client = $this->create_soap_client( $this->wsdl_availability_path, $this->soap_availability_location, 'Purolator address validation', '2.0' );

		$address['postalcode'] = str_replace( ' ', '', $address['postalcode'] );

		$request = new stdClass();
		$request->Addresses = new stdClass();
		$request->Addresses->ShortAddress = new stdClass();
		$request->Addresses->ShortAddress->City = $address['city'];
		$request->Addresses->ShortAddress->Province = $address['province'];
		$request->Addresses->ShortAddress->Country = $address['country'];
		$request->Addresses->ShortAddress->PostalCode = $address['postalcode'];

		if ( $this->soap_extension ) {

			$response = $client->ValidateCityPostalCodeZip( $request );
			$response = json_decode( json_encode( $response ), true );

			$response_header = $client->__getLastResponseHeaders();
			if ( strpos( $response_header, 'HTTP/1.1 401 Unauthorized' ) !== false ) {
				$this->add_notice( 'Unauthorized access to Purolator API, you must call Purolator to enable the ValidateAddress API. Contact Purolator Web Services: WebServices@purolator.com', 'error' );
			}
		} else {
			$client->custom_payload = '<?xml version="2.0" encoding="UTF-8"?><SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:ns2="' . $this->uri . '"><SOAP-ENV:Header><ns2:RequestContext><ns2:Version>2.0</ns2:Version><ns2:Language>fr</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>Address validation</ns2:RequestReference></ns2:RequestContext></SOAP-ENV:Header><SOAP-ENV:Body><ns2:ValidateCityPostalCodeZipRequest><ns2:Addresses><ns2:ShortAddress><ns2:City>' . $address['city'] . '</ns2:City><ns2:Province>' . $address['province'] . '</ns2:Province><ns2:Country>' . $address['country'] . '</ns2:Country><ns2:PostalCode>' . $address['postalcode'] . '</ns2:PostalCode></ns2:ShortAddress></ns2:Addresses></ns2:ValidateCityPostalCodeZipRequest></SOAP-ENV:Body></SOAP-ENV:Envelope>';

			// $request = json_decode( json_encode( array( 'ValidateCityPostalCodeZipRequest' => $request ) ), true );

			// $request = $this->insert_ns( json_decode( json_encode( array( 'ValidateCityPostalCodeZipRequest' => $request ) ), true ) );

			$response = $client->call( 'ValidateCityPostalCodeZip', $request );
			/*
			echo '<strong>Request:</strong>';
			echo '<pre>'; print_r($client->request); echo '</pre>';
			echo '<strong>Response:</strong>';
			echo '<pre>'; print_r($client->response); echo '</pre>';
			die();
			*/
			$response = json_decode( json_encode( $response ), true );
		}

		if ( isset( $response['SuggestedAddresses']['SuggestedAddress'] ) ) {
			$address['city'] = $response['SuggestedAddresses']['SuggestedAddress']['Address']['City'];
			$address['province'] = $response['SuggestedAddresses']['SuggestedAddress']['Address']['Province'];
			$address['country'] = $response['SuggestedAddresses']['SuggestedAddress']['Address']['Country'];
			$address['postalcode'] = $response['SuggestedAddresses']['SuggestedAddress']['Address']['PostalCode'];
		}
		$client = $request = null;
		return ( $address );
	}

	/**
	 * Send request and retrieve the result.
	 */
	public function get_shipping_request( $package ) {
		$this->add_notice( 'Enter shipping request function.<br />' );

		$client = $this->create_soap_client( $this->wsdl_path, $this->soap_location, 'Purolator Shipping for WooCommerce' );

		$address = $this->validate_address(
			array(
				'city' => $package['destination']['city'],
				'province' => $package['destination']['state'],
				'country' => $package['destination']['country'],
				'postalcode' => $package['destination']['postcode'],
			)
		);

		/* Declare new object first */
		$request = new stdClass();

		/*
		 $request->Shipment->PackageType = "CustomerPackaging"; */
		// Populate the sender's informations
		$request->Shipment = new stdClass();
		$request->Shipment->SenderInformation = new stdClass();
		$request->Shipment->SenderInformation->Address = new stdClass();
		$request->Shipment->SenderInformation->Address->Name = $this->contact_name;
		$request->Shipment->SenderInformation->Address->StreetNumber = $this->origin_street_number;
		$request->Shipment->SenderInformation->Address->StreetName = $this->origin_street_name;
		$request->Shipment->SenderInformation->Address->City = $this->origin_city;
		$request->Shipment->SenderInformation->Address->Company = $this->company_name;
		$request->Shipment->SenderInformation->Address->Department = $this->department;
		$request->Shipment->SenderInformation->Address->Province = $this->origin_province;
		$request->Shipment->SenderInformation->Address->Country = 'CA';
		$request->Shipment->SenderInformation->Address->PostalCode = str_replace( ' ', '', $this->origin_postalcode );

		$request->Shipment->SenderInformation->Address->PhoneNumber = new stdClass();
		$request->Shipment->SenderInformation->Address->PhoneNumber->CountryCode = $this->country_code;
		$request->Shipment->SenderInformation->Address->PhoneNumber->AreaCode = $this->area_code;
		$request->Shipment->SenderInformation->Address->PhoneNumber->Phone = $this->phone_number;

		// Populate the Destination Information
		$request->Shipment->ReceiverInformation = new stdClass();
		$request->Shipment->ReceiverInformation->Address = new stdClass();
		$request->Shipment->ReceiverInformation->Address->Name = 'John Doe';
		$request->Shipment->ReceiverInformation->Address->StreetNumber = '123';
		$request->Shipment->ReceiverInformation->Address->StreetName = 'Lorem Ipsum';
		$request->Shipment->ReceiverInformation->Address->City = $address['city'];
		$request->Shipment->ReceiverInformation->Address->Province = $address['province'];
		$request->Shipment->ReceiverInformation->Address->Country = $address['country'];
		$request->Shipment->ReceiverInformation->Address->PostalCode = $address['postalcode'];

		$request->Shipment->ReceiverInformation->Address->PhoneNumber = new stdClass();
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->CountryCode = '1';
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->AreaCode = '555';
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->Phone = '2222222';
		$request->Shipment->ReceiverInformation->Address->Company = $this->company_name;

		$request->Shipment->ReceiverInformation->Address->Department = $this->department;

		// Future Dated Shipments - YYYY-MM-DD format
		// $request->Shipment->ShipmentDate = date('Y-m-d');

		$request->Shipment->PackageInformation = new stdClass();
		// Populate the Package Information
		if ( strtolower( $address['country'] ) == 'ca' ) {

			$request->Shipment->PackageInformation->ServiceID = 'PurolatorExpress';
		} else if ( strtolower( $address['country'] ) == 'us' ) {

			$request->Shipment->PackageInformation->ServiceID = 'PurolatorExpressU.S.';
		} else {

			$request->Shipment->PackageInformation->ServiceID = 'PurolatorExpressInternational';
		}

		$request = $this->set_package_requests( $package, $request );

		$request->Shipment->PackageInformation->TotalWeight = new stdClass();
		$request->Shipment->PackageInformation->TotalWeight->Value = floor( $this->total_weight );
		if ( $request->Shipment->PackageInformation->TotalWeight->Value < 1 ) {
			$request->Shipment->PackageInformation->TotalWeight->Value = 0;
		}

		$request->Shipment->PackageInformation->TotalWeight->WeightUnit = 'lb';
		$request->Shipment->PackageInformation->TotalPieces = 0 === $this->total_count ? 1 : $this->total_count;

		$request->Shipment->PackageInformation->PiecesInformation = new stdClass();
		if ( is_array( $this->pieces_information ) ) {
			// $request->Shipment->PackageInformation->PiecesInformation = $this->pieces_information;
			$request->Shipment->PackageInformation->PiecesInformation->Piece = $this->pieces_information;
		}

		$i = -1;
		if ( strtolower( $address['country'] ) == 'ca' ) {
			if ( ! isset( $request->Shipment->PackageInformation->OptionsInformation ) ) {
				$request->Shipment->PackageInformation->OptionsInformation = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair = array();
			}
			$need_signature = $this->need_signature;
			if ( $this->adult_signature ) {
				$need_signature = true;
			}
			$i++;
			// OriginSignatureNotRequired
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'OriginSignatureNotRequired';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = $this->need_signature ? 'false' : 'true';

			$i++;
			// Residential Signature
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'ResidentialSignatureDomestic';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = $this->need_signature ? 'true' : 'false';

			// Adult Signature
			$i++;
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'AdultSignatureRequired';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = ( $need_signature ) ? ( $this->adult_signature ? 'true' : 'false' ) : 'false';
		}

		// Populate the Payment Information
		$request->Shipment->PaymentInformation = new stdClass();
		$request->Shipment->PaymentInformation->PaymentType = 'Sender';
		$request->Shipment->PaymentInformation->RegisteredAccountNumber = $this->billing_account;
		$request->Shipment->PaymentInformation->BillingAccountNumber = $this->billing_account;

		// Populate the Pickup Information
		$request->Shipment->PickupInformation = new stdClass();
		$request->Shipment->PickupInformation->PickupType = 'DropOff';
		$request->ShowAlternativeServicesIndicator = 'true';

		// Check to see if Declared value is selected
		if ( $this->declare_value ) {
			if ( ! isset( $request->Shipment->PackageInformation->OptionsInformation ) ) {
				$request->Shipment->PackageInformation->OptionsInformation = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair = array();
			}

			$i++;
			// Declared value
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'DeclaredValue';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = round( WC()->cart->subtotal, 2 );
		}

		$this->add_notice( 'Send Request: <pre class="syn-debug">' . print_r( $request, true ) . '</pre>' );

		$this->make_the_call( $client, $request );

		return false;
	}

	public function make_the_call($client, $request, $i = 1) {
		// Fetch the response from the API or cache
		$response = $this->fetch_api_response($client, $request);

		// Validate the response
		if (!$response) {
			$this->add_notice('Error fetching API response.', 'error');
			return false;
		}

		// Process the response
		return $this->process_response($response, $request, $i);
	}

	private function fetch_api_response($client, $request) {
		// Normalize the request to avoid dynamic fields affecting caching
		$normalized_request = clone $request;
		if (isset($normalized_request->timestamp)) {
			unset($normalized_request->timestamp);
		}

		// Generate cache key
		$cache_key = md5(json_encode($normalized_request));

		// Check if response is cached
		$cached_response = $this->get_cache($cache_key);
		if ($cached_response) {
			$this->add_notice('Using cached response.');
			return $cached_response;
		}

		// Call the API
		if ($this->soap_extension) {
			$response = $client->GetFullEstimate($request);
			$response_header = $client->__getLastResponseHeaders();
			if (strpos($response_header, 'HTTP/1.1 401 Unauthorized') !== false) {
				$this->add_notice(
					'Unauthorized access to Purolator API. You must enable the GetFullEstimate API. Contact WebServices@purolator.com.',
					'error'
				);
				return false;
			}
		} else {
			$client->custom_payload = $this->object_to_xml($request, $this->uri);
			$response = $client->call('GetFullEstimate', '', $this->uri);
		}

		// Check for SOAP faults
		if (is_soap_fault($response)) {
			$this->add_notice('Error communicating with Purolator. <pre class="syn-debug">' . print_r($response->faultstring, true) . '</pre>');
			return false;
		}

		// Convert to array and cache the response
		$response = $this->object_to_array($response);
		$this->set_cache($cache_key, $response);

		return $response;
	}

	private function process_response($response, $request, $i) {
		// Debug the response
		$this->add_notice('Send response: <pre class="syn-debug">' . print_r($response, true) . '</pre>');

		// Handle no response or invalid response
		if (!$response) {
			$this->add_notice('Error communicating with Purolator. <pre class="syn-debug">' . print_r($response, true) . '</pre>');
			return false;
		}

		// Process valid shipment estimates
		if ( isset( $response['ShipmentEstimates'] ) && count( $response['ShipmentEstimates'] ) > 0 ) {
			foreach ( $response['ShipmentEstimates'] as $estimate ) {
				if ( isset( $estimate['ServiceID'] ) && ( empty( $this->custom_services ) || in_array( $estimate['ServiceID'], $this->custom_services ) ) ) {
					$this->add_this_estimate( $estimate );
				} elseif ( count( $estimate ) > 0 ) {
					foreach ( $estimate as $est ) {
						if ( empty( $this->custom_services ) || in_array( $est['ServiceID'], $this->custom_services ) ) {
							$this->add_this_estimate( $est );
						}
					}
				}
			}
			$this->add_notice('All was good! <pre class="syn-debug">' . print_r($response, true) . '</pre>');
			return true;
		}

		// Handle errors in the response
		if (isset($response['ResponseInformation']['Errors'])) {
			return $this->handle_response_errors($response['ResponseInformation']['Errors'], $request, $i);
		}

		// Handle cases where no rates are returned
		$this->add_notice('Purolator returned no rates - ensure you have defined product dimensions and weights.<br />' . print_r($response, true));
		return false;
	}

	private function handle_response_errors( $errors, $request, $i ) {
		if ( isset( $errors['Error']['Code'] ) ) {
			$errors = array( $errors['Error'] );
		}

		// Define the path to the XML file in the plugin directory.
		$log_file_path = plugin_dir_path( __DIR__ ) . 'purolator_errors.xml';

		// Load the XML file where errors will be logged.
		if ( file_exists( $log_file_path ) ) {
			$xml = simplexml_load_file( $log_file_path );
		} else {
			// If the file does not exist, create a new XML structure.
			$xml = new SimpleXMLElement( '<?xml version="1.0" encoding="UTF-8"?><errors></errors>' );
		}

		foreach ( $errors as $error ) {
			switch ( $error['Code'] ) {
				case '1100510':
					// Retry logic for specific error
					if ( $i < 2 && isset( $request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair ) ) {
						foreach ( $request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair as &$option ) {
							if ( $option->ID === 'OriginSignatureNotRequired' ) {
								$option->Value = 'true';
							}
							if ( $option->ID === 'ResidentialSignatureDomestic' ) {
								$option->Value = 'false';
							}
						}
						return $this->make_the_call( $client, $request, $i + 1 );
					}
					break;

				default:
					$error_entry = $xml->addChild('error');
					$error_entry->addChild( 'code', $error['Code'] );
					$error_entry->addChild( 'description', $error['Description'] );
					$error_entry->addChild( 'timestamp', date('Y-m-d H:i:s') );

					// Save the updated XML file
					$dom = new DOMDocument( '1.0', 'UTF-8' );
					$dom->preserveWhiteSpace = false;
					$dom->formatOutput = true;
					$dom->loadXML($xml->asXML());

					// Save the formatted XML to the file.
					$dom->save( $log_file_path );

					$error_message = 'Purolator error #' . $error['Code'] . ' Description: ' . $error['Description'];
					$this->add_notice( $error_message, 'error' );
					break;
			}
		}
		return false;
	}
 
	// Example cache methods
	private function get_cache( $key ) {
		return get_transient( $key );
	}

	private function set_cache( $key, $value, $expiration = 3600 * 24 ) {
		set_transient( $key, $value, $expiration );
	}

	/**
	 * Send request and retrieve the result.
	 */
	public function create_shipment( $order ) {
		$client = $this->create_soap_client( $this->wsdl_shipment_path, $this->soap_shipment_location, 'Purolator Shipping for WooCommerce', '2.0' );

		$address = $this->validate_address(
			array(
				'city'       => self::get_order_prop( $order, 'shipping_city' ),
				'province'   => self::get_order_prop( $order, 'shipping_state' ),
				'country'    => self::get_order_prop( $order, 'shipping_country' ),
				'postalcode' => self::get_order_prop( $order, 'shipping_postcode' ),
			)
		);

		/* Declare new object first */
		$request = new stdClass();

		// Populate the sender's informations
		$request->Shipment = new stdClass();
		$request->Shipment->SenderInformation = new stdClass();
		$request->Shipment->SenderInformation->Address = new stdClass();
		$request->Shipment->SenderInformation->Address->Name = $this->contact_name;
		$request->Shipment->SenderInformation->Address->Company = $this->company_name;
		$request->Shipment->SenderInformation->Address->Department = $this->department;
		$request->Shipment->SenderInformation->Address->StreetNumber = $this->origin_street_number;
		$request->Shipment->SenderInformation->Address->StreetName = $this->origin_street_name;
		$request->Shipment->SenderInformation->Address->StreetType = 'Street';
		$request->Shipment->SenderInformation->Address->City = $this->origin_city;
		$request->Shipment->SenderInformation->Address->Province = $this->origin_province;
		$request->Shipment->SenderInformation->Address->Country = 'CA';
		$request->Shipment->SenderInformation->Address->PostalCode = str_replace( ' ', '', $this->origin_postalcode );

		$request->Shipment->SenderInformation->Address->PhoneNumber = new stdClass();
		$request->Shipment->SenderInformation->Address->PhoneNumber->CountryCode = $this->country_code;
		$request->Shipment->SenderInformation->Address->PhoneNumber->AreaCode = $this->area_code;
		$request->Shipment->SenderInformation->Address->PhoneNumber->Phone = $this->phone_number;

		$street_name = self::get_order_prop( $order, 'shipping_address_1' ) . ' ' . self::get_order_prop( $order, 'shipping_address_2' );

		preg_match_all( '!\d+!', $street_name, $matches );

		$street_number = '';

		if ( ! empty( $matches[0] ) ) {
			$street_number = $matches[0][0];
		}
		$street_number = $matches[0][0];

		$phone = preg_replace( '/[^0-9]/', '', self::get_order_prop( $order, 'billing_phone' ) );

		if ( strlen( $phone ) < 10 ) {

			for ( $i = strlen( $phone ); $i < 10; $i++ ) {

				$phone .= '0';
			}
		}

		if ( strlen( $phone ) == 10 ) {

			$phone = '1' . $phone;
		}

		$country_code = substr( $phone, 0, 1 );
		$area_code = substr( $phone, 1, 3 );
		$phone_number = substr( $phone, 4, 7 );

		// Populate the Destination Information
		$request->Shipment->ReceiverInformation = new stdClass();
		$request->Shipment->ReceiverInformation->Address = new stdClass();
		$request->Shipment->ReceiverInformation->Address->Name = htmlspecialchars( substr( self::get_order_prop( $order, 'shipping_first_name' ) . ' ' . self::get_order_prop( $order, 'shipping_last_name' ), 0, 30 ) );

		// if( ! empty( self::get_order_prop( $order, 'shipping_company' ) ) ) {
		$shipping_company = self::get_order_prop( $order, 'shipping_company' );
		if ( ! empty( $shipping_company ) ) {
			$request->Shipment->ReceiverInformation->Address->Company = htmlspecialchars( substr( self::get_order_prop( $order, 'shipping_company' ), 0, 30 ) );
		} else {
			// $request->Shipment->ReceiverInformation->Address->Company = $this->company_name;
			$request->Shipment->ReceiverInformation->Address->Company = '';
		}
		$request->Shipment->ReceiverInformation->Address->Department = $this->department;

		$request->Shipment->ReceiverInformation->Address->StreetNumber = $street_number;
		$request->Shipment->ReceiverInformation->Address->StreetName = htmlspecialchars( $street_name );
		$request->Shipment->ReceiverInformation->Address->StreetType = 'Street';
		$request->Shipment->ReceiverInformation->Address->City = htmlspecialchars( $address['city'] );
		$request->Shipment->ReceiverInformation->Address->Province = htmlspecialchars( $address['province'] );
		$request->Shipment->ReceiverInformation->Address->Country = htmlspecialchars( $address['country'] );
		$request->Shipment->ReceiverInformation->Address->PostalCode = $address['postalcode'];

		$request->Shipment->ReceiverInformation->Address->PhoneNumber = new stdClass();
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->CountryCode = $country_code;
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->AreaCode = $area_code;
		$request->Shipment->ReceiverInformation->Address->PhoneNumber->Phone = $phone_number;

		// Future Dated Shipments - YYYY-MM-DD format
		$request->Shipment->ShipmentDate = date( 'Y-m-d' );

		$request->Shipment->PackageInformation = new stdClass();

		$shipping_methods = $order->get_shipping_methods();

		if ( $shipping_methods ) {
			foreach ( $shipping_methods as $shipping_method ) {
				$request->Shipment->PackageInformation->ServiceID = str_replace( ':', '', strstr( $shipping_method['method_id'], ':' ) );
				break;
			}
		}

		$package = array();
		$package['contents'] = array();
		$items = $order->get_items();

		if ( count( $items ) > 0 ) {

			foreach ( $items as $item_id => $item ) {

				$package['contents'][ $item['product_id'] ] = array();
				$package['contents'][ $item['product_id'] ]['quantity'] = $item['qty'];
				$package['contents'][ $item['product_id'] ]['data'] = wc_get_product( $item['product_id'] );
			}
		}

		$request = $this->set_package_requests( $package, $request );

		$request->Shipment->PackageInformation->TotalWeight = new stdClass();
		$request->Shipment->PackageInformation->TotalWeight->Value = floor( $this->total_weight );
		if ( $request->Shipment->PackageInformation->TotalWeight->Value < 1 ) {
			$request->Shipment->PackageInformation->TotalWeight->Value = 0;
		}

		// $weight_unit = strtolower( get_option( 'woocommerce_weight_unit' ) );

		// $weight = strtolower( get_option( 'woocommerce_weight_unit' ) );
		// if($weight == 'lbs'){
		// $weight_unit = 'lb';
		// }else {
		// $weight_unit = strtolower( get_option( 'woocommerce_weight_unit' ) );
		// }

		// echo 'Unit:'. $weight_unit;exit;

		$request->Shipment->PackageInformation->TotalWeight->WeightUnit = 'lb';
		$request->Shipment->PackageInformation->TotalPieces = 0 === $this->total_count ? 1 : $this->total_count;
		$request->Shipment->PackageInformation->PiecesInformation = new stdClass();
		if ( is_array( $this->pieces_information ) ) {
			// $request->Shipment->PackageInformation->PiecesInformation = $this->pieces_information;
			$request->Shipment->PackageInformation->PiecesInformation->Piece = $this->pieces_information;
		}

		$i = -1;
		if ( strtolower( $address['country'] ) == 'ca' ) {
			if ( ! isset( $request->Shipment->PackageInformation->OptionsInformation ) ) {
				$request->Shipment->PackageInformation->OptionsInformation = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options = new stdClass();
				$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair = array();
			}
			$need_signature = $this->need_signature;
			if ( $this->adult_signature ) {
				$need_signature = true;
			}

			$i++;
			// OriginSignatureNotRequired
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'OriginSignatureNotRequired';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = $this->need_signature ? 'false' : 'true';

			$i++;
			// Residential Signature
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'ResidentialSignatureDomestic';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = $this->need_signature ? 'true' : 'false';

			// Adult Signature
			$i++;
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ] = new stdClass();
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->ID = 'AdultSignatureRequired';
			$request->Shipment->PackageInformation->OptionsInformation->Options->OptionIDValuePair[ $i ]->Value = ( $need_signature ) ? ( $this->adult_signature ? 'true' : 'false' ) : 'false';
		}

		if ( self::get_order_prop( $order, 'shipping_country' ) != 'CA' ) {
			$request->Shipment->InternationalInformation = new stdClass();
			$request->Shipment->InternationalInformation->DocumentsOnlyIndicator = 'false';

			$request->Shipment->InternationalInformation->ContentDetails = new stdClass();
		}

		// Populate the Payment Information
		$request->Shipment->PaymentInformation = new stdClass();
		$request->Shipment->PaymentInformation->PaymentType = 'Sender';
		$request->Shipment->PaymentInformation->RegisteredAccountNumber = $this->billing_account;
		$request->Shipment->PaymentInformation->BillingAccountNumber = $this->billing_account;

		// Populate the Pickup Information
		$request->Shipment->PickupInformation = new stdClass();
		$request->Shipment->PickupInformation->PickupType = 'DropOff';

		$request->Shipment->TrackingReferenceInformation = new stdClass();
		$request->Shipment->TrackingReferenceInformation->Reference1 = 'Order #' . self::get_order_prop( $order, 'id' );

		// Define the Shipment Document Type
		$request->PrinterType = $this->printer_type;

		// Execute the request and capture the response
		if ( $this->soap_extension ) {
			$response = $client->CreateShipment( $request );
			$response = $this->object_to_array( $response );
		} else {
			$client->custom_payload = $this->object_to_xml( $request, $this->uri, 'CreateShipmentRequest', '2.0' );
			$response = $client->call( 'CreateShipment', '', $this->uri );
		}

		$client = $request = null;

		$return = array();
		$return['shipment_pin'] = '';
		$return['pins'] = array();
		$return['errors'] = array();

		if ( $response ) {

			if ( isset( $response['ResponseInformation'] ) && isset( $response['ResponseInformation']['Errors'] ) && empty( $response['ResponseInformation']['Errors'] ) && isset( $response['ShipmentPIN'] ) && isset( $response['ShipmentPIN']['Value'] ) && isset( $response['PiecePINs'] ) ) {

				$return['shipment_pin'] = $response['ShipmentPIN']['Value'];

				foreach ( $response['PiecePINs']['PIN'] as $pin ) {
					if ( isset( $pin['Value'] ) ) {
						$return['pins'][] = $pin['Value'];
					}
				}
			} else if ( isset( $response['ResponseInformation'] ) && ! empty( $response['ResponseInformation']['Errors'] ) ) {

				foreach ( $response['ResponseInformation']['Errors'] as $puro_error ) {
					if ( ! is_array( $puro_error ) ) {
						continue;
					}

					if ( ! empty( $puro_error['Code'] ) ) {
						$error = $puro_error['Code'];

						if ( ! empty( $puro_error['Description'] ) ) {
							$error .= ': ' . $puro_error['Description'];
						}

						if ( ! empty( $puro_error['AdditionalInformation'] ) ) {
							$error .= ' (' . $puro_error['AdditionalInformation'] . ')';
						}

						$return['errors'][] = $error;
					} else {
						// Puralator may returns Errors in following format:
						//
						// [Errors] => Array
						// (
						// [Error] => Array
						// (
						// [0] => Array
						// (
						// [Code] => 1100219
						// [Description] => Street Number is invalid.
						// [AdditionalInformation] => Shipping Error
						// )
						//
						// [1] => Array
						// (
						// [Code] => 1100576
						// [Description] => Street Name is a mandatory field.
						// [AdditionalInformation] => Shipping Error
						// )
						//
						// [2] => Array
						// (
						// [Code] => 1000000
						// [Description] =>
						// [AdditionalInformation] => Shipping Error
						// )
						//
						// )
						//
						// )
						foreach ( $puro_error as $err ) {
							if ( ! empty( $err['Code'] ) ) {
								$error = $err['Code'];

								if ( ! empty( $err['Description'] ) ) {
									$error .= ': ' . $err['Description'];
								}

								if ( ! empty( $err['AdditionalInformation'] ) ) {
									$error .= ' (' . $err['AdditionalInformation'] . ')';
								}

								$return['errors'][] = $error;
							}
						}
					}
				}
			}
		} else {
			return $return;
		}

		return $return;
	}

	public function get_documents( $shipment_pin ) {
		$client = $this->create_soap_client_v1( $this->class_path . $this->wsdl_getdocuments_path, $this->soap_getdocuments_location, 'Purolator Shipping for WooCommerce', '1.3' );

		/* Declare new object first */
		$request = new stdClass();
		$request->DocumentCriterium = new stdClass();
		$request->DocumentCriterium->DocumentCriteria = new stdClass();
		$request->DocumentCriterium->DocumentCriteria->PIN = new stdClass();
		$request->DocumentCriterium->DocumentCriteria->PIN->Value = $shipment_pin;

		$request->DocumentCriterium->DocumentCriteria->DocumentTypes = new stdClass();
		// $request->DocumentCriterium->DocumentCriteria->DocumentTypes->DocumentType = 'DomesticBillOfLading';

		$woocommerce_purolator_settings = get_option( 'woocommerce_purolator_settings' );
		if ( $woocommerce_purolator_settings && isset( $woocommerce_purolator_settings['printer_type'] ) ) {
			$printer_type = $woocommerce_purolator_settings['printer_type'];

			if ( $printer_type === 'Thermal' ) {
				$request->DocumentCriterium->DocumentCriteria->DocumentTypes->DocumentType = 'DomesticBillOfLadingThermal';
			} else {
				$request->DocumentCriterium->DocumentCriteria->DocumentTypes->DocumentType = 'DomesticBillOfLading';
			}
		}

		// Execute the request and capture the response
		if ( $this->soap_extension ) {
			$response = $client->GetDocuments( $request );
			$response = $this->object_to_array( $response );
		} else {
			$client->custom_payload = $this->object_to_xml( $request, $this->uri, 'GetDocumentsRequest', '1.3' );
			$response = $client->call( 'GetDocuments', '', $this->uri );
		}
		$client = $request = null;

		$label_url = '';

		if ( $response ) {

			if ( empty( $response['ResponseInformation']['Errors'] ) ) {

				$label_url = $response['Documents']['Document']['DocumentDetails']['DocumentDetail']['URL'];
			}
		}

		return $label_url;
	}

	public function void_shipment( $tracking_number ) {
		$client = $this->create_soap_client( $this->wsdl_shipment_path, $this->soap_shipment_location, 'Purolator Shipping for WooCommerce', '2.0' );

		/* Declare new object first */
		$request = new stdClass();
		$request->PIN = new stdClass();
		$request->PIN->Value = $tracking_number;

		// Execute the request and capture the response
		if ( $this->soap_extension ) {
			$response = $client->VoidShipment( $request );
			$response = $this->object_to_array( $response );
		} else {
			$client->custom_payload = $this->object_to_xml( $request, $this->uri, 'VoidShipmentRequest', '2.0' );
			$response = $client->call( 'VoidShipment', '', $this->uri );
		}
		$client  = $request = null;

		$label_url = '';

		$shipment_voided = array();

		if ( $response ) {

			if ( isset( $response['ResponseInformation'] ) && isset( $response['ResponseInformation']['Errors'] ) && empty( $response['ResponseInformation']['Errors'] ) ) {

				$shipment_voided = array(
					'voided' => true,
					'errors' => array(),
				);
			} else {

				$shipment_voided = array(
					'voided' => false,
					'errors' => array(),
				);

				foreach ( $response['ResponseInformation']['Errors'] as $error ) {

					$shipment_voided['errors'][] = $error['Description'];
				}
			}
		} else {
		}

		return $shipment_voided;
	}

	public function get_tracking( $tracking_number ) {
		$client = $this->create_soap_client_v1( $this->class_path . $this->wsdl_tracking_path, $this->soap_tracking_location, 'Purolator Shipping for WooCommerce', '1.2' );

		/* Declare new object first */
		$request = new stdClass();
		$request->PINs = new stdClass();
		$request->PINs->PIN = new stdClass();
		$request->PINs->PIN->Value = $tracking_number;

		// Execute the request and capture the response
		if ( $this->soap_extension ) {
			$response = $client->TrackPackagesByPin( $request );
			$response = $this->object_to_array( $response );
		} else {
			$client->custom_payload = $this->object_to_xml( $request, $this->uri_v1, 'TrackPackagesByPinRequest', '1.2' );
			$response = $client->call( 'TrackPackagesByPin', '', $this->uri_v1 );
		}
		$client = $request = null;
		// echo '<pre>'; print_r($response); exit;
		$label_url = '';

		$scans = array();

		if ( $response ) {

			if ( isset( $response['ResponseInformation'] ) && isset( $response['ResponseInformation']['Errors'] ) && count( $response['ResponseInformation']['Errors'] ) <= 0 ) {

				$scans = $response['TrackingInformationList']['TrackingInformation']['Scans']['Scan'];
			} else {
			}
		} else {
		}

		return $scans;
	}

	public function add_this_estimate( $estimate ) {
		$delivery_date = '';

		if ( is_array( $this->services ) && array_key_exists( $estimate['ServiceID'], $this->services ) !== false ) {
			$cost = 0;
			/* Related to Shipping class cost code */
			$ship_class_cost = 0;
			if ( $this->ship_cost ) {
				$ship_class_cost = $this->ship_cost['cost'];
			}

			if ( $this->fee_to_ship ) {
				$cost = $estimate['TotalPrice'] + $ship_class_cost + $this->get_fee( $this->fee, $estimate['TotalPrice'] );
			} else {
				$cost = $estimate['TotalPrice'] + $ship_class_cost + $this->get_fee( $this->fee, WC()->cart->cart_contents_total );
			} //end

			if ( ! empty( $this->pay_shipping_amount ) ) {

				$cost -= ( ( intval( $this->pay_shipping_amount ) / 100 ) * $cost );

				if ( $cost < 0 ) {
					$cost = 0;
				}
			}

			if ( $this->show_date ) {
				if ( empty( $this->delivery_date_format ) ) {
					$this->delivery_date_format = get_option( 'date_format' );
				}

				// Calculate the difference between shipment and expected delivery date in days
				$days_diff     = ( strtotime( $estimate['ShipmentDate'] ) - strtotime( $estimate['ExpectedDeliveryDate'] ) ) / 86400;
				$days_diff     = intval( abs( $days_diff ) );

				// $delivery_date = strtotime( sprintf( 'now + %d days', $days_diff + $this->handling_time ) );

				// $delivery_date = strtotime(sprintf('now + %d days', strval($days_diff) . $this->handling_time));

				$days_total = $days_diff + intval( $this->handling_time );
				$delivery_date = strtotime( sprintf( 'now + %d days', $days_total ) );

				$delivery_date = mysql2date( $this->delivery_date_format, date( 'Y-m-d', $delivery_date ) );

				if ( empty( $this->delivery_date_sprint ) ) {
					$delivery_date = ' ' . $delivery_date;
				} else {
					$delivery_date = ' ' . sprintf( $this->delivery_date_sprint, $delivery_date );
				}
			}

			$rate = array(
				'id' => $this->id . ':' . $estimate['ServiceID'],
				'label' => $this->services[ $estimate['ServiceID'] ] . $delivery_date,
				'cost' => $cost,
			);

			$this->add_rate( $rate );
			if ( isset( $this->rates[ $rate['id'] ] ) && is_callable( array( $this->rates[ $rate['id'] ], 'set_method_id' ) ) ) {
				$this->rates[ $rate['id'] ]->set_method_id( $rate['id'] );
			}
		}
	}

	/**
	 * get_request function.
	 *
	 * @access private
	 * @return void
	 */
	private function set_package_requests( $package, $request ) {

		// Choose selected packing
		switch ( $this->packing_method ) {
			case 'weight':
				$request = $this->weight_only_shipping( $package, $request );
				break;
			case 'box_packing':
				$request = $this->box_shipping( $package, $request );
				break;
			case 'per_item':
			default:
				$request = $this->per_item_shipping( $package, $request );
				break;
		}

		return $request;
	}

	/**
	 * per_item_shipping function.
	 *
	 * @access private
	 * @param mixed $package
	 * @return void
	 */
	private function per_item_shipping( $package, $request ) {
		// Get weight of order
		foreach ( $package['contents'] as $item_id => $values ) {

			if ( ! $values['data']->needs_shipping() ) {
				$this->add_notice( sprintf( __( 'Product # is virtual. Skipping.', 'woocommerce-shipping-purolator' ), $item_id ) );
				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				$this->add_notice( sprintf( __( 'Product # is missing weight. Aborting.', 'woocommerce-shipping-purolator' ), $item_id ), 'error' );
				return $request;
			}

			if ( $values['data']->get_length() && $values['data']->get_height() && $values['data']->get_width() ) {

				$dimensions = array( $values['data']->get_length(), $values['data']->get_height(), $values['data']->get_width() );

				sort( $dimensions );

				$piece = new stdClass();

				$piece->Weight = new stdClass();
				$piece->Weight->Value = round( wc_get_weight( $values['data']->get_weight(), 'lbs' ), 2 );

				// $weight_unit = strtolower( get_option( 'woocommerce_weight_unit' ) );

				// $weight = strtolower( get_option( 'woocommerce_weight_unit' ) );
				// if($weight == 'lbs'){
				// $weight_unit = 'lb';
				// }else {
				// $weight_unit = strtolower( get_option( 'woocommerce_weight_unit' ) );
				// }
				// echo 'Unit:'. $weight_unit;exit;

				$piece->Weight->WeightUnit = 'lb';

				if ( $piece->Weight->Value < 1 ) {
					$piece->Weight->Value = 0;
				}

				$this->total_weight += $piece->Weight->Value * $values['quantity'];
				$from_unit = strtolower( get_option( 'woocommerce_dimension_unit' ) );

				$piece->Length = new stdClass();
				$piece->Length->Value = number_format( wc_get_dimension( $dimensions[2], 'in', $from_unit ), 2, '.', '' );
				$piece->Length->DimensionUnit = 'in';

				$piece->Width = new stdClass();
				$piece->Width->Value = number_format( wc_get_dimension( $dimensions[1], 'in', $from_unit ), 2, '.', '' );
				$piece->Width->DimensionUnit = 'in';

				$piece->Height = new stdClass();
				$piece->Height->Value = number_format( wc_get_dimension( $dimensions[0], 'in', $from_unit ), 2, '.', '' );
				$piece->Height->DimensionUnit = 'in';

				if ( ! is_array( $this->pieces_information ) ) {
					$this->pieces_information = array();
				}

				for ( $i = 0; $i < $values['quantity']; $i++ ) {

					$nPiece = unserialize( serialize( $piece ) );
					$this->pieces_information[] = $nPiece;
				}

				$this->total_count += $values['quantity'];
			}
		}

		return $request;
	}

	/**
	 * Box_shipping function.
	 *
	 * @since 1.0.0
	 * @version 2.4.1
	 * @param mixed $package Packge of items.
	 * @param mixed $request Resuest Packge of items.
	 * @return statement
	 */
	private function box_shipping( $package, $request ) {

		$requests = array();

		if ( ! class_exists( 'WC_Boxpack' ) ) {
			require_once 'box-packer/class-wc-boxpack.php';
		}

		$boxpack = new WC_Boxpack();

		// Define boxes.
		foreach ( $this->boxes as $box ) {

			$newbox = $boxpack->add_box( $box['outer_length'], $box['outer_width'], $box['outer_height'], $box['box_weight'] );

			$newbox->set_inner_dimensions( $box['inner_length'], $box['inner_width'], $box['inner_height'] );

			if ( $box['max_weight'] ) {
				$newbox->set_max_weight( $box['max_weight'] );
			}
		}

		$from_unit = strtolower( get_option( 'woocommerce_dimension_unit' ) );

		// Get WooCommerce settings for weight and dimension units
		$dimension_unit = get_option( 'woocommerce_dimension_unit' );
		$weight_unit = get_option( 'woocommerce_weight_unit' );

		// Add items.
		foreach ( $package['contents'] as $item_id => $values ) {

			if ( $values['data']->get_length() && $values['data']->get_height() && $values['data']->get_width() && $values['data']->get_weight() ) {

				$dimensions = array( $values['data']->get_length(), $values['data']->get_height(), $values['data']->get_width() );

				for ( $i = 0; $i < $values['quantity']; $i++ ) {
					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], $dimension_unit, $from_unit ),
						wc_get_dimension( $dimensions[1], $dimension_unit, $from_unit ),
						wc_get_dimension( $dimensions[0], $dimension_unit, $from_unit ),
						wc_get_weight( $values['data']->get_weight(), $weight_unit ),
						$values['data']->get_price()
					);
				}
			} else {
				$this->add_notice( sprintf( __( 'Product # is missing dimensions. Aborting.', 'woocommerce-shipping-purolator' ), $item_id ), 'error' );
				return $request;
			}
		}

		// Pack it.

		$boxpack->pack();

		// Get packages.
		$packages = $boxpack->get_packages();

		foreach ( $packages as $package ) {
			$dimensions = array( $package->length, $package->width, $package->height );

			sort( $dimensions );

			$piece = new stdClass();

			$piece->Weight = new stdClass();
			$piece->Weight->Value = round( $package->weight, 2 );
			$piece->Weight->WeightUnit = 'lb';

			if ( $piece->Weight->Value < 1 ) {
				$piece->Weight->Value = 0;
			}

			$this->total_weight += $piece->Weight->Value;

			$piece->Length = new stdClass();
			$piece->Length->Value = number_format( wc_get_dimension( $dimensions[2], 'in', $from_unit ), 2, '.', '' );
			$piece->Length->DimensionUnit = 'in';

			$piece->Width = new stdClass();
			$piece->Width->Value = number_format( wc_get_dimension( $dimensions[1], 'in', $from_unit ), 2, '.', '' );
			$piece->Width->DimensionUnit = 'in';

			$piece->Height = new stdClass();
			$piece->Height->Value = number_format( wc_get_dimension( $dimensions[0], 'in', $from_unit ), 2, '.', '' );
			$piece->Height->DimensionUnit = 'in';

			if ( ! is_array( $this->pieces_information ) ) {
				$this->pieces_information = array();
			}

			$this->pieces_information[] = $piece;
			$this->total_count++;
		}

		return $request;
	}


	/**
	 *
	 * Request $request
	 */
	/**
	 * Weight_only_shipping function.
	 *
	 * @access privatemail
	 * @param mixed $package Packge of items.
	 * @param mixed $request Resuest Packge of items.
	 * @return statement
	 */
	private function weight_only_shipping( $package, $request ) {
		// Get weight of order.
		foreach ( $package['contents'] as $item_id => $values ) {

			if ( ! $values['data']->needs_shipping() ) {
				$this->add_notice( sprintf( __( 'Product # is virtual. Skipping.', 'woocommerce-shipping-purolator' ), $item_id ) );
				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				$this->add_notice( sprintf( __( 'Product # is missing weight. Aborting.', 'woocommerce-shipping-purolator' ), $item_id ), 'error' );
				return $request;
			}

			$this->total_weight += wc_get_weight( $values['data']->get_weight(), 'lbs' ) * $values['quantity'];
		}

		$this->total_weight = max( round( $this->total_weight ), 1 );
		$this->total_count = 1;

		return $request;
	}

	/**
	 * Generate Multiselect HTML.
	 *
	 * @access public
	 * @param mixed $key Key for item.
	 * @param mixed $data Data for Item.
	 * @since 1.0.0
	 * @return string
	 */
	public function generate_multiselect_html( $key, $data ) {
		$html = '';

		if ( isset( $data['title'] ) && '' != $data['title'] ) {
			$title = $data['title'];
		} else {
			$title = '';
		}
		$data['options'] = ( isset( $data['options'] ) ) ? (array) $data['options'] : array();
		$data['class'] = ( isset( $data['class'] ) ) ? $data['class'] : '';
		$data['css'] = ( isset( $data['css'] ) ) ? $data['css'] : '';

		$html .= '<tr valign="top">' . "\n";
		$html .= '<th scope="row" class="titledesc">';
		$html .= '<label for="' . $this->plugin_id . $this->id . '_' . $key . '">' . $title . '</label>';
		$html .= '</th>' . "\n";
		$html .= '<td class="forminp">' . "\n";
		$html .= '<fieldset><legend class="screen-reader-text"><span>' . $title . '</span></legend>' . "\n";
		$html .= '<select multiple="multiple" style="' . $data['css'] . '" class="multiselect ' . $data['class'] . '" name="' . $this->plugin_id . $this->id . '_' . $key . '[]" id="' . $this->plugin_id . $this->id . '_' . $key . '">';

		foreach ( $data['options'] as $option_key => $option_value ) :
			$html .= '<option value="' . $option_key . '" ';
			if ( isset( $this->settings[ $key ] ) && in_array( $option_key, (array) $this->settings[ $key ] ) ) {
				$html .= 'selected="selected"';
			}
			$html .= '>' . $option_value . '</option>';
		endforeach;

		$html .= '</select>';
		if ( ! empty( $data['description'] ) ) {
			$html .= '<span class="description">' . esc_html( $data['description'] ) . '</span>' . "\n";
		}
		if ( ! empty( $data['allbuttons'] ) ) {
			$html .= '<br ><a class="select_all button" href="#">' . __( 'Select all', 'woocommerce-shipping-purolator' ) . '</a> <a class="select_none button" href="#">' . __( 'Select none', 'woocommerce-shipping-purolator' ) . '</a>';
		}
		$html .= '</fieldset>';
		$html .= '</td>' . "\n";
		$html .= '</tr>' . "\n";

		return $html;
	}

	/**
	 * generate_box_packing_html function.
	 *
	 * @access public
	 * @return void
	 */
	public function generate_box_packing_html() {
		// Get WooCommerce settings for weight and dimension units
		$dimension_unit = get_option( 'woocommerce_dimension_unit' );
		$weight_unit = get_option( 'woocommerce_weight_unit' );

		ob_start();
		?>
		<tr valign="top" id="packing_options">
			<th scope="row" class="titledesc"><?php _e( 'Box Sizes', 'woocommerce-shipping-purolator' ); ?></th>
			<td class="forminp">
				<style type="text/css">
					.purolator_post_boxes td {
						vertical-align: middle;
						padding: 4px 7px;
					}

					.purolator_post_boxes td input {
						margin-right: 4px;
					}

					.purolator_post_boxes .check-column {
						vertical-align: middle;
						text-align: left;
						padding: 0 7px;
					}
				</style>
				<table class="purolator_post_boxes widefat">
					<thead>
						<tr>
							<th class="check-column"><input type="checkbox" /></th>
							<th><?php _e( 'Outer Length', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Outer Width', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Outer Height', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Inner Length', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Inner Width', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Inner Height', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Box Weight', 'woocommerce-shipping-purolator' ); ?></th>
							<th><?php _e( 'Max Weight', 'woocommerce-shipping-purolator' ); ?></th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<th colspan="3">
								<a href="#" class="button plus insert"><?php _e( 'Add Box', 'woocommerce-shipping-purolator' ); ?></a>
								<a href="#" class="button minus remove"><?php _e( 'Remove selected box(es)', 'woocommerce-shipping-purolator' ); ?></a>
							</th>
							<th colspan="6">
								<small class="description"><?php _e( 'Items will be packed into these boxes depending based on item dimensions and volume. Outer dimensions will be passed to Purolator, whereas inner dimensions will be used for packing. Items not fitting into boxes will be packed individually.', 'woocommerce-shipping-purolator' ); ?></small>
							</th>
						</tr>
					</tfoot>
					<tbody id="rates">
						<?php
						if ( $this->boxes ) {
							foreach ( $this->boxes as $key => $box ) {
								?>
								<tr>
									<td class="check-column"><input type="checkbox" /></td>
									<td><input type="text" size="5" name="boxes_outer_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_length'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_outer_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_width'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_outer_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_height'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_inner_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_length'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_inner_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_width'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_inner_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_height'] ); ?>" /><?php echo esc_html( $dimension_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_box_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['box_weight'] ); ?>" /><?php echo esc_html( $weight_unit ); ?></td>
									<td><input type="text" size="5" name="boxes_max_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['max_weight'] ); ?>" /><?php echo esc_html( $weight_unit ); ?></td>
								</tr>
								<?php
							}
						}
						?>
					</tbody>
				</table>
				<script type="text/javascript">
					jQuery(window).load(function() {

						jQuery('#woocommerce_purolator_packing_method').change(function() {

							if (jQuery(this).val() == 'box_packing')
								jQuery('#packing_options').show();
							else
								jQuery('#packing_options').hide();

						}).change();

						jQuery('.purolator_post_boxes .insert').click(function() {
							var $tbody = jQuery('.purolator_post_boxes').find('tbody');
							var size = $tbody.find('tr').size();
							var code = '<tr class="new">\
									<td class="check-column"><input type="checkbox" /></td>\
									<td><input type="text" size="5" name="boxes_outer_length[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_outer_width[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_outer_height[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_inner_length[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_inner_width[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_inner_height[' + size + ']" /><?php echo esc_html( $dimension_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_box_weight[' + size + ']" /><?php echo esc_html( $weight_unit ); ?></td>\
									<td><input type="text" size="5" name="boxes_max_weight[' + size + ']" /><?php echo esc_html( $weight_unit ); ?></td>\
								</tr>';

							$tbody.append(code);

							return false;
						});

						jQuery('.purolator_post_boxes .remove').click(function() {
							var $tbody = jQuery('.purolator_post_boxes').find('tbody');

							$tbody.find('.check-column input:checked').each(function() {
								jQuery(this).closest('tr').hide().find('input').val('');
							});

							return false;
						});

					});
				</script>
			</td>
		</tr>
		<?php
		return ob_get_clean();
	}

	/**
	 * validate_box_packing_field function.
	 *
	 * @access public
	 * @param mixed $key
	 * @return void
	 */
	public function validate_box_packing_field( $key ) {

		if ( ! isset( $_POST['boxes_outer_length'] ) ) {
			return array();
		}

		$boxes_outer_length = $_POST['boxes_outer_length'];
		$boxes_outer_width  = $_POST['boxes_outer_width'];
		$boxes_outer_height = $_POST['boxes_outer_height'];
		$boxes_inner_length = $_POST['boxes_inner_length'];
		$boxes_inner_width  = $_POST['boxes_inner_width'];
		$boxes_inner_height = $_POST['boxes_inner_height'];
		$boxes_box_weight   = $_POST['boxes_box_weight'];
		$boxes_max_weight   = $_POST['boxes_max_weight'];

		$boxes = array();

		for ( $i = 0; $i < sizeof( $boxes_outer_length ); $i++ ) {

			if ( $boxes_outer_length[ $i ] && $boxes_outer_width[ $i ] && $boxes_outer_height[ $i ] && $boxes_inner_length[ $i ] && $boxes_inner_width[ $i ] && $boxes_inner_height[ $i ] ) {

				$boxes[] = array(
					'outer_length' => floatval( $boxes_outer_length[ $i ] ),
					'outer_width'  => floatval( $boxes_outer_width[ $i ] ),
					'outer_height' => floatval( $boxes_outer_height[ $i ] ),
					'inner_length' => floatval( $boxes_inner_length[ $i ] ),
					'inner_width'  => floatval( $boxes_inner_width[ $i ] ),
					'inner_height' => floatval( $boxes_inner_height[ $i ] ),
					'box_weight'   => floatval( $boxes_box_weight[ $i ] ),
					'max_weight'   => floatval( $boxes_max_weight[ $i ] ),
				);
			}
		}

		return $boxes;
	}

	public function object_to_xml( $obj, $uri, $request = 'GetFullEstimateRequest', $version = '2.0' ) {
		$xml = '<?xml version="2.0" encoding="UTF-8"?>';

		$xml .= '<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns2="' . $uri . '"><SOAP-ENV:Header><ns2:RequestContext><ns2:Version>' . $version . '</ns2:Version><ns2:Language>en</ns2:Language><ns2:GroupID>xxx</ns2:GroupID><ns2:RequestReference>Purolator Shipping for WooCommerce</ns2:RequestReference></ns2:RequestContext></SOAP-ENV:Header><SOAP-ENV:Body><ns2:' . $request . '>';
		$xml .= $this->generate_xml_from_array( $obj );
		$xml .= '</ns2:' . $request . '></SOAP-ENV:Body></SOAP-ENV:Envelope>';

		return $xml;
	}

	public function generate_xml_from_array( $obj, $node_name = '' ) {
		$xml = '';
		$arr_names = array(
			'piecesinformation' => 'Piece',
		);
		if ( is_array( $obj ) || is_object( $obj ) ) {
			foreach ( $obj as $key => $value ) {
				if ( is_numeric( $key ) ) {
					$key = $node_name;
				}
				if ( is_array( $obj ) && isset( $arr_names[ strtolower( $key ) ] ) ) {
					$key = $arr_names[ strtolower( $key ) ];
				}

				$xml .= ( ( is_array( $value ) && strtolower( $key ) == 'optionidvaluepair' ) ? '' : '<ns2:' . $key . '>' ) . $this->generate_xml_from_array( $value, $key ) . ( ( is_array( $value ) && strtolower( $key ) == 'optionidvaluepair' ) ? '' : '</ns2:' . $key . '>' );
			}
		} else {
			$xml = htmlspecialchars( $obj, ENT_QUOTES );
		}

		return $xml;
	}

	/**
	 * Recursively converts object to array
	 *
	 * @version 2.4.0
	 * @since 1.0.0
	 * @param object $obj
	 */
	public function object_to_array( $obj ) {
		if ( is_object( $obj ) ) {
			$obj = (array) $obj;
		}

		if ( is_array( $obj ) ) {
			$new = array();

			foreach ( $obj as $key => $val ) {
				$new[ $key ] = $this->object_to_array( $val );
			}
		} else {
			$new = $obj;
		}

		return $new;
	}

	/**
	 * Get order property with compatibility check on order getter introduced
	 * in WC 3.0.
	 *
	 * @since 2.4.0
	 *
	 * @param WC_Order $order Order object.
	 * @param string   $prop  Property name.
	 *
	 * @return mixed Property value
	 */
	public static function get_order_prop( $order, $prop ) {
		$modifier = function ( $a ) {
			return $a;
		};
		switch ( $prop ) {
			case 'order_date':
				$getter = array( $order, 'get_date_created' );
				$modifier = function ( $a ) {
					return date( 'Y-m-d H:i:s', $a );
				};
				break;
			default:
				$getter = array( $order, 'get_' . $prop );
				break;
		}
		return is_callable( $getter ) ? $modifier( call_user_func( $getter ) ) : $order->{$prop};
	}
}
