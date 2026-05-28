<?php
/*
	Plugin Name: WooCommerce Canada Post Shipping Plugin with Print Label
	Plugin URI: https://www.pluginhive.com/product/woocommerce-canada-post-shipping-plugin-with-print-label/
	Description: The ultimate Canada Post WooCommerce Shipping plugin. Real time shipping rates, Shipment Creation, Label & Invoice/Manifest Printing and Auto Tracking.
	Version: 2.7.7
	Author: PluginHive
	Author URI: https://www.pluginhive.com/about/
	Copyright: 2014-2017 PluginHive.
	WC requires at least: 3.0.0
	WC tested up to: 6.5.1
	Text Domain: wf-shipping-canada-post
*/
if( !defined('WF_CANADAPOST_ID') ){
	define("WF_CANADAPOST_ID", "wf_shipping_canada_post");
}

// Define PH_CANADA_POST_PLUGIN_VERSION
if ( ! defined( 'PH_CANADA_POST_PLUGIN_VERSION' ) )
	define( 'PH_CANADA_POST_PLUGIN_VERSION', '2.7.7' );

// Include API Manager
if ( !class_exists( 'PH_Canada_Post_API_Manager' ) ) {

	include_once( 'ph-api-manager/ph_api_manager_canada_post.php' );
}

if ( class_exists( 'PH_Canada_Post_API_Manager' ) ) {

	$canada_post_api_obj 	= new PH_Canada_Post_API_Manager( __FILE__, '', PH_CANADA_POST_PLUGIN_VERSION, 'plugin', 'https://www.pluginhive.com/', 'Canada Post' );
}

/**
 * Plugin activation check
 */
function wf_canada_post_pre_activation_check(){
	//check if basic version is there
	if ( is_plugin_active('canada-post-woocommerce-shipping/canada-post-woocommerce-shipping.php') ){
		deactivate_plugins( basename( __FILE__ ) );
		wp_die( __("Oops! You tried installing the premium version without deactivating and deleting the basic version. Kindly deactivate and delete Basic version of the plugin and then try again", "wf-shipping-canada-post" ), "", array('back_link' => 1 ));
	}
}

register_activation_hook( __FILE__, 'wf_canada_post_pre_activation_check' );

/**
 * To check if any plugin is active site wide
 */
if( ! function_exists('ph_active_sitewide_plugin_test') ) {
	function ph_active_sitewide_plugin_test($plugin_to_test) {
		$plugins = get_site_option( 'active_sitewide_plugins');
		if( isset($plugins[$plugin_to_test]) ) {
			return true;
		}
		return false;
	}
}

/**
 * Platform Details Development API keys link : https://www.canadapost.ca/cpotools/apps/drc/registered?execution=e1s1
 */
if( ! defined('PH_CANADAPOST_DEV_PLATFORM_USER_ID') )		define( 'PH_CANADAPOST_DEV_PLATFORM_USER_ID', '42786a4c08f06c41' );
if( ! defined('PH_CANADAPOST_DEV_PLATFORM_PASSWORD') )		define( 'PH_CANADAPOST_DEV_PLATFORM_PASSWORD', '072270f3f6b72ab219d757' );
//Production API Keys
if( ! defined('PH_CANADAPOST_PROD_PLATFORM_USER_ID') )		define( 'PH_CANADAPOST_PROD_PLATFORM_USER_ID', '14dfd1c0bcb994ae' );
if( ! defined('PH_CANADAPOST_PROD_PLATFORM_PASSWORD') )		define( 'PH_CANADAPOST_PROD_PLATFORM_PASSWORD', 'ac35f7f8081c272c93b66e' );
// Customer Number
if( ! defined('PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER') )	define( 'PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER', '0008789159' );		// Platform ID
if( ! defined( 'PH_CANADAPOST_LOG_FILE_NAME' ) )			define( 'PH_CANADAPOST_LOG_FILE_NAME', 'Ph_CanadaPost_Shipping');		// Log File Name



/**
 * Check if WooCommerce is active
 */
if (in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) || ph_active_sitewide_plugin_test('woocommerce/woocommerce.php') ) {

	if( !class_exists('wf_canada_post_woocommerce_shipping_setup') ){
		
		class wf_canada_post_woocommerce_shipping_setup {

			public static $automated_registration;
			/**
			 * Constructor
			 */
			public function __construct() {
				$this->settings = get_option('woocommerce_wf_shipping_canada_post_settings');
				self::$automated_registration = get_option( 'ph_canada_post_automatic_account_registration', false );
				$this->wf_init();
				$this->third_party_plugin_support();
				add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'plugin_action_links' ) );
				add_action( 'woocommerce_shipping_init', array( $this, 'init' ) );
				add_filter( 'woocommerce_shipping_methods', array( $this, 'add_method' ) );
				add_action( 'admin_enqueue_scripts', array( $this, 'scripts' ) );
				add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts') );
				add_action( 'init', array( $this, 'load_plugin_textdomain' ) );

				if( is_admin() ){
					include_once 'includes/class-xa-admin-options-canada-post.php';
					include_once 'includes/class-ph-canada-post-account-registration.php';
					new Ph_Canada_Post_Account_Registration($this->settings);
					add_action( 'woocommerce_product_options_shipping', array($this,'wf_additional_product_shipping_options')  );
					add_action( 'woocommerce_process_product_meta', array( $this, 'wf_save_additional_product_shipping_options' ) );
					// Add a custom field in product page variation level
					add_action( 'woocommerce_product_after_variable_attributes', array($this, 'phAddCustomProductFieldsAtVariation'), 10, 3 );
					// Save a custom field in product page variation level
					add_action( 'woocommerce_save_product_variation', array( $this, 'phSaveCustomProductFieldsAtVariation'), 10, 2 );
				}
				add_action( 'woocommerce_init', array( $this, 'woocommerce_loaded' ) );
			}

			public function woocommerce_loaded() {
				// Print Label option in Customer Myaccount order page
				if( ! class_exists('Ph_Canada_Post_Print_Label_On_Customer_Account') ) {
					require_once 'includes/class-ph-canada-post-print-label-on-customer-account.php';
				}
				
				// Deliver to Post Office
				if( ! empty($this->settings['options']) && in_array( 'D2PO', $this->settings['options'] ) ) {
					if( ! class_exists('Ph_Canada_Post_Deliver_To_Post_Office') )
						require_once 'includes/class-ph-canada-post-deliver-to-post-office.php';
					new Ph_Canada_Post_Deliver_To_Post_Office($this->settings);
				}
			}

			/**
			 * It will decide that which third party plugin support file has to be included depending on active plugins.
			 */
			public function third_party_plugin_support() {

				if( empty($this->active_plugins) )	$this->active_plugins = apply_filters( 'active_plugins', get_option( 'active_plugins' ) );
				
				// To Support Woocommerce Bundle Product Plugin
				if( in_array( 'woocommerce-product-bundles/woocommerce-product-bundles.php', $this->active_plugins) ) {
					require_once 'includes/third-party-plugin-support/func-ph-canada-post-woocommerce-bundle-product-support.php';
				}

				// For woocommerce currency switcher
				if( in_array( 'woocommerce-multicurrency/woocommerce-multicurrency.php', $this->active_plugins) ) {
					require_once 'includes/third-party-plugin-support/ph-canada-post-woocommerce-currency-switcher.php';
				}

				//	WOOCS - WooCommerce Currency Switcher Plugin support
				if( in_array( 'woocommerce-currency-switcher/index.php', $this->active_plugins) ) {
					require_once 'includes/third-party-plugin-support/ph-canada-post-woocs-currency-switcher.php';
				}

				// For WooCommerce Ship to Multiple Addresses
				if( in_array( 'woocommerce-shipping-multiple-addresses/woocommerce-shipping-multiple-address.php', $this->active_plugins) || in_array( 'woocommerce-shipping-multiple-addresses/woocommerce-shipping-multiple-addresses.php', $this->active_plugins) ) {
					require_once 'includes/third-party-plugin-support/ph-canada-post-woocommerce-shipping-multiple-address.php';
				}

				// For Woocommerce Blocks plugin
				if( in_array( 'woo-gutenberg-products-block/woocommerce-gutenberg-products-block.php', $this->active_plugins) ) {
					require_once 'includes/third-party-plugin-support/func-ph-canada-post-woocommerce-blocks.php';
				}
			}

			private function get_product_option($opt_name){
				switch ($opt_name) {
					case 'costoms_title':
						return array(
							'id' => '_wf_canadapost_costoms_title',
							'label' => __('Customs Title (Canadapost)', 'wf-shipping-canada-post'),
							'description' => __('This title will take for customs description on international shipment', 'wf-shipping-canada-post' ),
							'desc_tip' => 'true',
							'placeholder' => 'Customs title'
						);
						break;
					case 'hst':
						return array(
							'id' => '_wf_canadapost_hs_code',
							'label' => __('HS Tariff Number (Canadapost)', 'wf-shipping-canada-post'),
							'description' => __('HS is a standardized system of names and numbers to classify products.'),
							'desc_tip' => 'true',
							'placeholder' => 'HTS Code for canadapost'
						);
						break;
					case 'made_in_country':
						return array(
							'id' => '_wf_canadapost_manufacture_country',
							'label' => __('Country of manufacture (Canadapost)', 'wf-shipping-canada-post'),
							'description' => __('Country of manufacture (Enter 2-character valid country code)'),
							'desc_tip' => 'true',
							'placeholder' => 'Country of manufacture for canadapost'
						);
						break;
					case 'made_in_province':
						return array(
							'id' => '_wf_canadapost_manufacture_province',
							'label' => __('Province of manufacture (Canadapost)', 'wf-shipping-canada-post'),
							'description' => __('Province of manufacture (Enter 2-character valid province code)'),
							'desc_tip' => 'true',
							'placeholder' => 'Province of manufacture for canadapost'
						);
						break;
					default:
						return false;
						break;
				}
			}

			public function wf_additional_product_shipping_options(){
				woocommerce_wp_text_input( $this->get_product_option('costoms_title') );
				woocommerce_wp_text_input( $this->get_product_option('hst') );
				woocommerce_wp_text_input( $this->get_product_option('made_in_country') );
				woocommerce_wp_text_input( $this->get_product_option('made_in_province') );
			}


			public function wf_save_additional_product_shipping_options($post_id){
				if ( isset( $_POST['_wf_canadapost_costoms_title'] ) ) {
					update_post_meta( $post_id, '_wf_canadapost_costoms_title', esc_attr( $_POST['_wf_canadapost_costoms_title'] ) );
				}
				
				if ( isset( $_POST['_wf_canadapost_hs_code'] ) ) {
					update_post_meta( $post_id, '_wf_canadapost_hs_code', esc_attr( $_POST['_wf_canadapost_hs_code'] ) );
				}

				if ( isset( $_POST['_wf_canadapost_manufacture_country'] ) ) {
					update_post_meta( $post_id, '_wf_canadapost_manufacture_country', esc_attr( $_POST['_wf_canadapost_manufacture_country'] ) );
				}

				if ( isset( $_POST['_wf_canadapost_manufacture_province'] ) ) {
					update_post_meta( $post_id, '_wf_canadapost_manufacture_province', esc_attr( $_POST['_wf_canadapost_manufacture_province'] ) );
				}
			}

			/**
			 * Function to add option in products at variation level
			 * 
			 * $loop, $variationData, $variation, from hook
			 */
			public function phAddCustomProductFieldsAtVariation( $loop, $variationData, $variation ){

				woocommerce_wp_text_input( 
					array( 
						'id'        	=> '_ph_canadapost_customs_title[' . $variation->ID . ']',
						'class'     	=> 'ph_canadapost_variation_text_input',
						'label'     	=> __( 'Customs Title (Canadapost) ', 'wf-shipping-canada-post' ), 
						'value'     	=> get_post_meta( $variation->ID, '_ph_canadapost_customs_title', true ),
						'description' 	=> __('This title will take for customs description on international shipment', 'wf-shipping-canada-post'),
						'desc_tip'  	=> 'true',
						'placeholder' 	=> 'Customs title'
					)
				);
			}

			/**
			 * Save a custom field in product page variation level
			 * 
			 * $postId, from hook
			 */
			public function phSaveCustomProductFieldsAtVariation( $postId ) {

				if ( isset( $_POST['_ph_canadapost_customs_title'][$postId] ) ) {
					update_post_meta( $postId, '_ph_canadapost_customs_title', esc_attr( $_POST['_ph_canadapost_customs_title'][$postId] ) );
				}
			}

			public function activation_check() {
				if ( ! function_exists( 'simplexml_load_string' ) ) {
					deactivate_plugins( basename( __FILE__ ) );
					wp_die( "Sorry, but you cannot run this plugin, it requires the SimpleXML library installed on your server/hosting to function." );
				}
			}
			
			/**
			 * Handle localisation
			 */
			public function load_plugin_textdomain() {
				load_plugin_textdomain( 'wf-shipping-canada-post', false, dirname( plugin_basename( __FILE__ ) ) . '/i18n/' );
			}

			public function wf_init() {

				include_once( 'includes/class-ph-canada-post-help-and-support.php' );

				include_once ( 'includes/class-wf-tracking-admin.php' );

				// Add Notice Class
				include_once ( 'includes/class-ph-admin-notice.php' );

				if ( is_admin() ) {
					// WF Print Shipping Label.
					include_once ( 'includes/class-wf-shipping-canada-post-admin.php' );
					//include_once ( 'includes/class-wf-shipping-canada-post-tracking.php' ); 

					// Get generated Manifest
					include_once ( 'includes/class-ph-canada-post-manifest-page.php' );		

				}
			}

			/**
			 * Plugin page links
			 */
			public function plugin_action_links( $links ) {
				$plugin_links = array(
					'<a href="' . admin_url( 'admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post' ) . '">' . __( 'Settings', 'wf-shipping-canada-post' ) . '</a>',
					'<a href="https://www.pluginhive.com/knowledge-base/category/woocommerce-canada-post-shipping-plugin-with-print-label/" target="_blank">' . __('Documentation', 'wf-shipping-canada-post') . '</a>',
				'<a href="https://www.pluginhive.com/support/" target="_blank">' . __('Support', 'wf-shipping-canada-post') . '</a>'
				);
				return array_merge( $plugin_links, $links );
			}

			/**
			 * Load gateway class
			 */
			public function init() {
				include_once( 'includes/class-wf-shipping-canada-post.php' );
				$shipping_obj = new wf_shipping_canada_post();
				if ( ! class_exists( 'wf_order' ) ) {
					include_once 'includes/class-wf-legacy.php';
				}
			}

			/**
			 * Add method to WC
			 */
			public function add_method( $methods ) {
				$methods[] = 'wf_shipping_canada_post';
				return $methods;
			}

			/**
			 * Enqueue scripts
			 */
			public function scripts() {
				wp_enqueue_script( 'jquery' );
				wp_enqueue_script( 'jquery-ui' );
				wp_enqueue_script( 'jquery-ui-dialog' );
				wp_enqueue_script( 'jquery-ui-sortable' );
				wp_enqueue_style( 'ph-canada-post-common-style', plugins_url( '/resources/css/ph_canada_post_common_style.css', __FILE__ ));
				wp_enqueue_script( 'wf-common-script', plugins_url( '/resources/js/common.js', __FILE__ ), array( 'jquery' ) );

				wp_register_script( 'ph-cp-package-admin', plugins_url( '/resources/js/ph-package-admin.js', __FILE__ ) );

				wp_enqueue_script( 'ph-canada-post-admin', plugins_url( '/resources/js/admin.js', __FILE__ ), array( 'jquery' ) );
				$admin_url = admin_url();
				$canada_post_platform = array(
					'PH_CANADAPOST_DEV_PLATFORM_USER_ID'		=>	PH_CANADAPOST_DEV_PLATFORM_USER_ID,
					'PH_CANADAPOST_DEV_PLATFORM_PASSWORD'		=>	PH_CANADAPOST_DEV_PLATFORM_PASSWORD,
					'PH_CANADAPOST_PROD_PLATFORM_USER_ID'		=>	PH_CANADAPOST_PROD_PLATFORM_USER_ID,
					'PH_CANADAPOST_PROD_PLATFORM_PASSWORD'		=>	PH_CANADAPOST_PROD_PLATFORM_PASSWORD,
					'PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER'	=>	PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER,				// Customer number
					'AdminUrl'									=>	$admin_url,											// Admin Url
					'RedirectUrl'								=>	$admin_url.'admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post',		// Link to redirect after registration
					'Prod_Account_Registration_Link'			=>	'https://www.canadapost.ca/cpotools/apps/drc/merchant',			// CanadaPost Prod Account Registration Link
					'Dev_Account_Registration_Link'				=>	'https://www.canadapost.ca/cpotools/apps/drc/testMerchant'		// CanadaPost Test Account Registration Link
				);
				wp_localize_script( 'ph-canada-post-admin', 'Ph_Canada_Post_Platform', $canada_post_platform);

				wp_enqueue_script( 'ph-canada-post-bulk-action', plugins_url( '/resources/js/canadapost-jquery-block.js', __FILE__ ), array( 'jquery' ) );
			}

			/**
			 * Enqueue Scripts in front end.
			 */
			public function frontend_scripts() {
				wp_enqueue_script( 'ph-canada-post-front-end', plugins_url( '/resources/js/front-end.js', __FILE__ ), array( 'jquery' ));
			}
		}
		new wf_canada_post_woocommerce_shipping_setup();
	}
	
	if (!function_exists('wf_convert_rate')){
		function wf_convert_rate($actual_rate, $conversion_rate,$convert_to_base = true){

			if( empty($conversion_rate) )
				$conversion_rate = 1; //Default conversion rate is 1;
			
			
			$conversion_rate	= apply_filters('ph_canada_post_currency_conversion_rate',$conversion_rate);   //currency switcher
			

			if($convert_to_base){
				return round( $actual_rate * $conversion_rate, absint( get_option( 'woocommerce_price_num_decimals' ) ) );
			}
			else{
				return round( $actual_rate / $conversion_rate, absint( get_option( 'woocommerce_price_num_decimals' ) ) );
			}
		}
	}
}
