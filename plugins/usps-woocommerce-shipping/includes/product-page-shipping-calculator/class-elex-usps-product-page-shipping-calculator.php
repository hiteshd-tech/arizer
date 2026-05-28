<?php
class ELEX_USPS_Product_Page_Shipping_Calculator {
	public $usps_settings;
	public function __construct() {
		$this->init();
	}
	public function init() {   
		$this->usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', true );
	
		add_action( 'wp', array( $this, 'elex_product_page_scripts' ) );

		if ( isset( $this->usps_settings['product_page_shipping_calculator_position'] ) && ! empty( $this->usps_settings['product_page_shipping_calculator_position'] ) && 'none' != $this->usps_settings['product_page_shipping_calculator_position'] ) {
			switch ( $this->usps_settings['product_page_shipping_calculator_position'] ) {
				case 'before':
					add_action( 'woocommerce_before_add_to_cart_form', array( $this, 'shipping_calculator_templete' ) );
					break;
				case 'after':
					add_action( 'woocommerce_after_add_to_cart_form', array( $this, 'shipping_calculator_templete' ) );
					break;
				default:                        
					break;
			}                
		}

		add_filter( 'woocommerce_quantity_input_args', array( $this, 'add_product_quantity' ), 10, 2 );
		add_action( 'wp_ajax_elex_product_page_calculate_shipping', array( $this, 'calculate_shipping' ) );
		add_action( 'wp_ajax_nopriv_elex_product_page_calculate_shipping', array( $this, 'calculate_shipping' ) );
		add_filter( 'woocommerce_notice_types', array( $this, 'notice_type' ) );
		add_action( 'elex_product_page_shipping_calculator_show_shipping_rates', array( $this, 'shipping_rates_container' ) );

	}
	public function elex_product_page_scripts() {

		if ( is_product() ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts_and_styles' ) );
		}

	}
	public function enqueue_scripts_and_styles() {

		wp_enqueue_script( 'elex-product-page-shipping-calculator-address-form-script', ELEX_USPS_MAIN_PLUGIN_JS . 'product-page-shipping-calculator/address-form.js' , array( 'jquery' ), time(), true );
		wp_enqueue_script( 'elex-product-page-shipping-calculator-common-script', ELEX_USPS_MAIN_PLUGIN_JS . 'product-page-shipping-calculator/elex-product-page-shipping-calculator-common.js' , array( 'jquery' ), time(), true );
		wp_enqueue_style( 'elex-product-page-shipping-calculator-common-style', ELEX_USPS_MAIN_PLUGIN_CSS . 'product-page-shipping-calculator/elex-product-page-shipping-calculator-common.css', false, true );
		wp_localize_script(
			'elex-product-page-shipping-calculator-common-script',
			'elex_product_page_shipping_calculator_common_script_obj',
			array(
				'select_variation' => 'Select variation',
			)
		);
		wp_localize_script(
			'elex-product-page-shipping-calculator-address-form-script',
			'elex_product_page_shipping_calculator_address_form_script_obj',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'loading' => 'Loading..',
			) 
		);

	}
	public function shipping_rates_container() {
		echo '<div id="elex-product-page-shipping-calculator-shipping-rates-container"></div>';
	}

	public function shipping_calculator_templete() {

		global $product;

		if ( is_object( $product ) && $product->is_virtual() ) {
			return;
		}

		if ( is_object( $product ) ) {
			$product_id = $product->get_id();
		} else {
			$product = '';
		}

		$show_rates_title = ( isset( $this->usps_settings['product_page_shipping_calculator_customize_header'] ) && ! empty( $this->usps_settings['product_page_shipping_calculator_customize_header'] ) ) ? $this->usps_settings['product_page_shipping_calculator_customize_header'] : 'Check Shipping Rates';
		$show_rates_btn   = 'Show Rates';

		include 'elex-usps-product-page-shipping-calculator-templete.php';
	}

	public function calculate_shipping() {

		$custom_package = $this->get_shipping_packages();
		$cart_items     = WC()->cart->get_cart_contents();
		if ( ! class_exists( 'WF_Shipping_USPS' ) ) {
			include_once  ELEX_USPS_MAIN_PLUGIN_DIR_PATH . 'includes/class-wf-shipping-usps.php' ;
		}
		$elex_shipping_usps_obj = new WF_Shipping_USPS();
		$elex_shipping_usps_obj->calculate_shipping( $custom_package );
		$shipping_rate              = $elex_shipping_usps_obj->rates;
		$return['error']            = wc_print_notices( true );
		$return['shipping_methods'] = $this->shipping_methods_templete( $shipping_rate );
		echo json_encode( $return );
		die;
		
	}

	public function no_shipping_location() {
		$country = WC()->customer->get_shipping_country();
		if ( empty( $country ) || 'default' == $country ) {
return true;
		}

		return false;
	}

	public function notice_type( $notice_type ) {
		if ( ! empty( $_POST['calc_shipping'] ) && isset( $_REQUEST['elex-product-page-shipping-calculator-request-nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['elex-product-page-shipping-calculator-request-nonce'] ) ), '_elex-product-page-shipping-calculator-request-nonce' ) ) {
			
			return array( 'error' );
		}
		return $notice_type;
	}

	public function get_shipping_packages() {

		if ( isset( $_POST ) && isset( $_POST['elex-product-page-shipping-calculator-request-nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elex-product-page-shipping-calculator-request-nonce'] ) ), '_elex-product-page-shipping-calculator-request-nonce' ) && isset( $_POST['calc_shipping_country'] ) && ! empty( $_POST['calc_shipping_country'] ) ) {
			$destination = array(
				'country'  => sanitize_text_field( wp_unslash( $_POST['calc_shipping_country'] ) ),
				'state'    => isset( $_POST['calc_shipping_state'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_state'] ) ) : '',
				'postcode' => isset( $_POST['calc_shipping_postcode'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_postcode'] ) ) : '',
				'city'     => isset( $_POST['calc_shipping_city'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_city'] ) ) : '',
				
			);
		} else {
			$destination = array(
				'country'  => sanitize_text_field( wp_unslash( $this->get_customer()->get_shipping_country() ) ),
				'state'    => isset( $_POST['calc_shipping_state'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_state'] ) ) : sanitize_text_field( wp_unslash( $this->get_customer()->get_shipping_state() ) ),
				'postcode' => isset( $_POST['calc_shipping_postcode'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_postcode'] ) ) : sanitize_text_field( wp_unslash( $this->get_customer()->get_shipping_postcode() ) ),
				'city'     => isset( $_POST['calc_shipping_city'] ) ? sanitize_text_field( wp_unslash( $_POST['calc_shipping_city'] ) ) : sanitize_text_field( wp_unslash( $this->get_customer()->get_shipping_city() ) ),
				
			);
		}

		$content      = array();
		$content_cost = 0;
		if ( isset( $_POST ) && isset( $_POST['elex-product-page-shipping-calculator-request-nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elex-product-page-shipping-calculator-request-nonce'] ) ), '_elex-product-page-shipping-calculator-request-nonce' ) && isset( $_POST['product_id'] ) && ! empty( $_POST['product_id'] ) ) {
			$product_id                = sanitize_text_field( wp_unslash( $_POST['product_id'] ) );
			$variation_id              = ( isset( $_POST['variation_id'] ) && ! empty( $_POST['variation_id'] ) ) ? sanitize_text_field( wp_unslash( $_POST['variation_id'] ) ) : 0;
			$quantity                  = ( isset( $_POST['quantity'] ) && ! empty( $_POST['quantity'] ) ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : 1 ;
			$product_data              = wc_get_product( $variation_id ? $variation_id : $product_id );
			$cart_item_key             = md5( '_' . $product_id );
			$content_cost              = $product_data->get_price() * $quantity;
			$content[ $cart_item_key ] = array(
				'key'          => $cart_item_key,
				'product_id'   => $product_id,
				'variation_id' => $variation_id,
				'quantity'     => $quantity,
				'data'         => $product_data,
				'data_hash'    => wc_get_cart_item_data_hash( $product_data ),
			);
		}
		$package = 
				array(
					'contents'        => $content,
					'contents_cost'   => $content_cost,
					'applied_coupons' => '',
					'user'            => array(
						'ID' => get_current_user_id(),
					),
					'destination'     => $destination,
					'cart_subtotal'   => $content_cost,
				);

		return $package;
	
	}

	public function get_customer() {
		return WC()->customer;
	}

	public function error_message() {

		if ( $this->no_shipping_location() ) {
			return 'Insert your location to get the shipping method';
		} else {
			return 'No shipping Method available for your area';
		}
	}

	public function shipping_methods_templete( $shipping_methods ) {

	
		$shipping_methods_title = 'Following shipping methods are available for your area: ';

		if ( is_array( $shipping_methods ) && ! empty( $shipping_methods ) ) {
			$html = '';
			foreach ( $shipping_methods as $id => $shipping_method ) {
				$method = $shipping_method->get_label() . ': ' . wc_price( $shipping_method->get_cost() );
				$html  .= sprintf( '<li id="%s">%s</li>', esc_attr( $id ), $method );
			}
			if ( ! empty( $html ) ) {
				$shipping_methods_ul = '<ul class="elex-product-page-shipping-calculator-shipping-methods">' . $html . '</ul>';
			} else {
				$shipping_methods_ul = '';
			}
		} else {
			$shipping_methods_ul = '';
		}

		$shipping_methods_html = $shipping_methods_title . '<br>' . $shipping_methods_ul ;

		$shipping_methods_content = is_array( $shipping_methods ) && ! empty( $shipping_methods ) ? $shipping_methods_html : $this->error_message();

		return sprintf( '<div class="elex-product-page-shipping-calculator-methods-content">%s</div>', $shipping_methods_content );
	}

	public function add_product_quantity( $arg, $product ) {

		if ( function_exists( 'is_product' ) && is_product() ) {
			$id              = 'quantity_' . $product->get_id();
			$arg['input_id'] = $id;
		}
		return $arg;
	}
	
}
new ELEX_USPS_Product_Page_Shipping_Calculator();
