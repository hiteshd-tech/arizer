<?php
/**
 * WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package                   PHCanadaPostShipping
 * @author                    PluginHive
 * @copyright                 2025 PluginHive
 * @wordpress-plugin        
 * Plugin Name:               WooCommerce Canada Post Shipping Plugin with Print Label
 * Plugin URI:                https://www.pluginhive.com/product/woocommerce-canada-post-shipping-plugin-with-print-label/
 * Description:               The ultimate Canada Post WooCommerce Shipping plugin. Real time shipping rates, Shipment Creation, Label & Invoice/Manifest Printing and Auto Tracking.
 * Version:                   3.3.1
 * Author:                    PluginHive
 * Author URI:                https://www.pluginhive.com/about/
 * WC requires at least:      5.6.0
 * WC tested up to:           10.1.2
 * Text Domain:               wf-shipping-canada-post
 * Requires Plugins:          woocommerce
 */


// Define PH_CANADA_POST_PLUGIN_VERSION.
if (!defined('PH_CANADA_POST_PLUGIN_VERSION')) {
    define('PH_CANADA_POST_PLUGIN_VERSION', '3.3.1');
}

// Define PH_CANADA_POST_API_SERVER_URL.
if (!defined('PH_CANADA_POST_API_SERVER_URL')) {
    define('PH_CANADA_POST_API_SERVER_URL', 'https://www.pluginhive.com/');
}

// Canada Post Global ID.
if (!defined('WF_CANADAPOST_ID')) {
    define("WF_CANADAPOST_ID", "wf_shipping_canada_post");
}

// Canada Post Shipping Zone ID.
if( !defined('PH_WC_CP_SHIPPING_ZONE') ) {
	define("PH_WC_CP_SHIPPING_ZONE", "ph_wc_canada_post_shipping_zone");
}

// Define plugin directory path.
if( !defined( 'PH_WC_CP_PLUGIN_DIR_PATH' )) {
	define( 'PH_WC_CP_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ));
}

defined('PH_CANADA_POST_DEBUG_LOG_FILE_NAME') || define('PH_CANADA_POST_DEBUG_LOG_FILE_NAME', 'PluginHive-Canada-Post-Error-Debug-Log');

// WooCommerce HPOS Compatibility declaration
add_action(
    'before_woocommerce_init', function () {
        if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        }
    }
);

/**
 * Plugin activation check
 */
function ph_canada_post_pre_activation_check()
{
    //check if basic version is there
    if (is_plugin_active('canada-post-woocommerce-shipping/canada-post-woocommerce-shipping.php')) {
        deactivate_plugins(basename(__FILE__));
        wp_die(__("Oops! You tried installing the premium version without deactivating and deleting the basic version. Kindly deactivate and delete Basic version of the plugin and then try again", "wf-shipping-canada-post"), "", array('back_link' => 1));
    }
}

register_activation_hook(__FILE__, 'ph_canada_post_pre_activation_check');

// Required dependency functions
if (!class_exists('PH_WC_CP_Dependencies')) {
	require_once( 'dependency/class-ph-wc-cp-dependencies.php');
}

// WC active check
if ( !PH_WC_CP_Dependencies::ph_is_woocommerce_active()) return;

/**
 * Platform Details Development API keys link : https://www.canadapost.ca/cpotools/apps/drc/registered?execution=e1s1
 */
if (!defined('PH_CANADAPOST_DEV_PLATFORM_USER_ID')) {        define('PH_CANADAPOST_DEV_PLATFORM_USER_ID', '42786a4c08f06c41');
}
if (!defined('PH_CANADAPOST_DEV_PLATFORM_PASSWORD')) {        define('PH_CANADAPOST_DEV_PLATFORM_PASSWORD', '072270f3f6b72ab219d757');
}
//Production API Keys
if (!defined('PH_CANADAPOST_PROD_PLATFORM_USER_ID')) {        define('PH_CANADAPOST_PROD_PLATFORM_USER_ID', '14dfd1c0bcb994ae');
}
if (!defined('PH_CANADAPOST_PROD_PLATFORM_PASSWORD')) {        define('PH_CANADAPOST_PROD_PLATFORM_PASSWORD', 'ac35f7f8081c272c93b66e');
}
// Customer Number
if (!defined('PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER')) {    define('PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER', '0008789159');        // Platform ID
}
if (!defined('PH_CANADAPOST_LOG_FILE_NAME')) {            define('PH_CANADAPOST_LOG_FILE_NAME', 'Ph_CanadaPost_Shipping');        // Log File Name
}

if (!class_exists('ph_canada_post_woocommerce_shipping_setup')) {

    class ph_canada_post_woocommerce_shipping_setup
    {
        public static $automated_registration;

        private $settings;
        /**
         * Constructor
         */
        public function __construct()
        {
            // Constants.
            if (!class_exists('PH_WC_CP_Constants')) {
                include_once 'includes/constants/class-ph-wc-cp-constants.php';
            }

            // Include Common Class.
            if (!class_exists('PH_WC_CP_Common')) {
                require_once 'class-ph-wc-cp-common.php';
            }

            // Include Common Utils Class.
            if (!class_exists('PH_WC_CP_Common_Utils')) {
                require_once 'includes/utils/class-ph-wc-cp-common-utils.php';
            }

            $this->settings = get_option('woocommerce_wf_shipping_canada_post_settings');

            // Auto migration for new stores.
            if (empty( $this->settings )) {
                update_option('ph_canada_post_box_migration_status', true);
            }

            self::$automated_registration = get_option('ph_canada_post_automatic_account_registration', false);

            add_action( 'init', array( $this, 'ph_init' ) );

            $this->third_party_plugin_support();
           
            add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'plugin_action_links'));
            add_action('woocommerce_shipping_init', array($this, 'init'));
            add_filter('woocommerce_shipping_methods', array($this, 'add_method'));
            add_action('admin_enqueue_scripts', array($this, 'scripts'));
            add_action('wp_enqueue_scripts', array($this, 'frontend_scripts'));
            
            if (is_admin()) {

                include_once 'includes/class-ph-canada-post-product-options.php';
                include_once 'includes/class-ph-canada-post-account-registration.php';
                new Ph_Canada_Post_Account_Registration($this->settings);
                // Add a custom field in product page variation level
                add_action('woocommerce_product_after_variable_attributes', array($this, 'phAddCustomProductFieldsAtVariation'), 10, 3);
                // Save a custom field in product page variation level
                add_action('woocommerce_save_product_variation', array($this, 'phSaveCustomProductFieldsAtVariation'), 10, 2);
            }
            add_action('woocommerce_init', array($this, 'woocommerce_loaded'));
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

            // Box migration
            if (isset($_GET['ph-canada-post-migrate-boxes']) && 'yes' == isset($_GET['ph-canada-post-migrate-boxes'])) {
                if (!class_exists('PH_Candapost_Box_Migration')) {
                    require_once 'includes/migrations/ph-canada-post-box-migration.php';
                }
                new PH_Candapost_Box_Migration();
            }
        }

        /**
         * It will decide that which third party plugin support file has to be included depending on active plugins.
         */
        public function third_party_plugin_support()
        {
            // To Support Woocommerce Bundle Product Plugin.
            if ( PH_WC_CP_Dependencies::ph_plugin_active_check('woocommerce-product-bundles/woocommerce-product-bundles.php') ) {
                include_once 'includes/third-party-plugin-support/func-ph-canada-post-woocommerce-bundle-product-support.php';
            }

            // For woocommerce currency switcher.
            if ( PH_WC_CP_Dependencies::ph_plugin_active_check('woocommerce-multicurrency/woocommerce-multicurrency.php') ) {
                include_once 'includes/third-party-plugin-support/ph-canada-post-woocommerce-currency-switcher.php';
            }

            // WOOCS - WooCommerce Currency Switcher Plugin support.
            if ( PH_WC_CP_Dependencies::ph_plugin_active_check('woocommerce-currency-switcher/index.php') ) {
                include_once 'includes/third-party-plugin-support/ph-canada-post-woocs-currency-switcher.php';
            }

            // For WooCommerce Ship to Multiple Addresses.
            if ( PH_WC_CP_Dependencies::ph_plugin_active_check('woocommerce-shipping-multiple-addresses/woocommerce-shipping-multiple-address.php') ||
                 PH_WC_CP_Dependencies::ph_plugin_active_check('woocommerce-shipping-multiple-addresses/woocommerce-shipping-multiple-addresses.php') 
               ) {

                include_once 'includes/third-party-plugin-support/ph-canada-post-woocommerce-shipping-multiple-address.php';
            }
        }

        /**
         * Function to add option in products at variation level
         * 
         * $loop, $variationData, $variation, from hook
         */
        public function phAddCustomProductFieldsAtVariation($loop, $variationData, $variation)
        {

            woocommerce_wp_text_input(
                array(
                'id'            => '_ph_canadapost_customs_title[' . $variation->ID . ']',
                'class'         => 'ph_canadapost_variation_text_input',
                'label'         => __('Customs Title (Canadapost) ', 'wf-shipping-canada-post'),
                'value'         => get_post_meta($variation->ID, '_ph_canadapost_customs_title', true),
                'description'     => __('This title will take for customs description on international shipment', 'wf-shipping-canada-post'),
                'desc_tip'      => 'true',
                'placeholder'     => 'Customs title'
                )
            );
        }

        /**
         * Save a custom field in product page variation level
         * 
         * $postId, from hook
         */
        public function phSaveCustomProductFieldsAtVariation($postId)
        {

            if (isset($_POST['_ph_canadapost_customs_title'][$postId])) {
                update_post_meta($postId, '_ph_canadapost_customs_title', esc_attr($_POST['_ph_canadapost_customs_title'][$postId]));
            }
        }

        public function activation_check()
        {
            if (!function_exists('simplexml_load_string')) {
                deactivate_plugins(basename(__FILE__));
                wp_die("Sorry, but you cannot run this plugin, it requires the SimpleXML library installed on your server/hosting to function.");
            }
        }
        
        /**
         * Initializes plugin components and admin features.
         *
         * @return void
         */
        public function ph_init() {

            load_plugin_textdomain('wf-shipping-canada-post', false, dirname(plugin_basename(__FILE__)) . '/i18n/');

            // Include API Manager.
            if ( ! class_exists( 'PH_Canada_Post_API_Manager' ) ) {
                include_once 'ph-api-manager/ph_api_manager_canada_post.php';
            }
        
            // License Activation.
            if ( class_exists( 'PH_Canada_Post_API_Manager' ) ) {

                $product_title = 'WooCommerce Canada Post Shipping Plugin with Print Label';
                $product_id    = '';
            
                $license_menu = array(
                    'menu_type'		=> 'add_submenu_page',
                    'parent_slug'	=> 'ph_canada_post',
                    'page_title' 	=> 'Manage your License',
                    'menu_title' 	=> 'License',
                    'capability'	=> 'manage_options',
                    'position'		=> 70,
                );
            
                new PH_Canada_Post_API_Manager(
                    __FILE__, 
                    $product_id, 
                    PH_CANADA_POST_PLUGIN_VERSION, 
                    'plugin', 
                    PH_CANADA_POST_API_SERVER_URL, 
                    $product_title, 
                    'wf-shipping-canada-post', 
                    $license_menu
                );
            }

            //Storage Handler.
            if (!class_exists('PH_WC_Canada_Post_Storage_Handler')) {
                include_once 'class-ph-wc-canada-post-storage-handler.php';
            }

            // Settings Helper.
            if( !class_exists( 'PH_WC_CP_Settings_Helper' )) {
                include_once 'includes/settings/class-ph-wc-cp-settings-helper.php';
            }
            
            // Package Generator.
            if( !class_exists( 'PH_WC_CP_Package_Generator' )) {
                include_once 'includes/package-handler/class-ph-wc-cp-package-generator.php';
            }

            // Menu
            include_once 'includes/class-ph-canada-post-settings-menu.php';
            // Cleanup
            include_once 'includes/cleanup/ph-canada-post-cleanup-meta-data.php';

            include_once 'includes/plugin-filters/ph-wc-canada-post-internal-filters.php';

            include_once 'includes/help-and-support/class-ph-wc-cp-help-and-support.php';

            include_once 'includes/class-wf-tracking-admin.php';

            // Add Notice Class
            include_once 'includes/class-ph-admin-notice.php';

            if (is_admin()) {
                // WF Print Shipping Label.
                include_once 'includes/class-wf-shipping-canada-post-admin.php';
                //include_once ( 'includes/class-wf-shipping-canada-post-tracking.php' ); 

                // Get generated Manifest
                include_once 'includes/class-ph-canada-post-manifest-page.php';
            }
        }

        /**
         * Plugin page links
         */
        public function plugin_action_links($links)
        {
            $plugin_links = array(
            '<a href="' . admin_url('admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post') . '">' . __('Settings', 'wf-shipping-canada-post') . '</a>',
            '<a href="https://www.pluginhive.com/knowledge-base/setting-woocommerce-canada-post-shipping-plugin/?utm_source=canada_post&utm_medium=plugin_settings" target="_blank">' . __('Documentation', 'wf-shipping-canada-post') . '</a>',
            '<a href="https://www.pluginhive.com/support/?utm_source=canada_post&utm_medium=plugin_settings" target="_blank">' . __('Support', 'wf-shipping-canada-post') . '</a>'
            );
            return array_merge($plugin_links, $links);
        }

        /**
         * Load gateway class
         */
        public function init()
        {
            if ( ! class_exists( 'wf_shipping_canada_post' ) ) {
                include_once 'includes/class-wf-shipping-canada-post.php';
            }

            if ( ! class_exists( 'PH_WC_CP_Shipping_Zone_Method' ) ) {
                include_once( 'includes/cp-shipping-zones/class-ph-wc-cp-shipping-zone-method.php' );
            }

                // For Woocommerce Blocks cart/checkout
            include_once 'includes/third-party-plugin-support/func-ph-canada-post-woocommerce-blocks.php';
        }

        /**
         * Add method to WC
         */
        public function add_method($methods)
        {
            // This method will be added under Shipping independent of Zone
            $methods[] = 'wf_shipping_canada_post';

            // This method will be added under Zone Shipping Methods
            $methods[PH_WC_CP_SHIPPING_ZONE] = PH_WC_CP_Shipping_Zone_Method::class;

            return $methods;
        }

        /**
         * Enqueue scripts
         */
        public function scripts()
        {
            wp_enqueue_script('jquery');
            wp_enqueue_script('jquery-ui');
            wp_enqueue_script('jquery-ui-dialog');
            wp_enqueue_script('jquery-ui-sortable');
            wp_enqueue_style('ph-canada-post-common-style', plugins_url('/resources/css/ph_canada_post_common_style.css', __FILE__));
            wp_enqueue_script('wf-common-script', plugins_url('/resources/js/common.js', __FILE__), array('jquery'));

            wp_register_script('ph-cp-package-admin', plugins_url('/resources/js/ph-package-admin.js', __FILE__));

            wp_enqueue_script('ph-canada-post-admin', plugins_url('/resources/js/admin.js', __FILE__), array('jquery'));
            $admin_url = admin_url();

            $canada_post_platform = array(
                
                'PH_CANADAPOST_DEV_PLATFORM_USER_ID'        => PH_CANADAPOST_DEV_PLATFORM_USER_ID,
                'PH_CANADAPOST_DEV_PLATFORM_PASSWORD'       => PH_CANADAPOST_DEV_PLATFORM_PASSWORD,
                'PH_CANADAPOST_PROD_PLATFORM_USER_ID'       => PH_CANADAPOST_PROD_PLATFORM_USER_ID,
                'PH_CANADAPOST_PROD_PLATFORM_PASSWORD'      => PH_CANADAPOST_PROD_PLATFORM_PASSWORD,
                'PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER'    => PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER,  // Customer number
                'AdminUrl'                                  => $admin_url,                              // Admin Url
                'RedirectUrl'                               => $admin_url . 'admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post',   // Link to redirect after registration
                'Prod_Account_Registration_Link'            => 'https://www.canadapost.ca/cpotools/apps/drc/merchant',        // CanadaPost Prod Account Registration Link
                'Dev_Account_Registration_Link'             => 'https://www.canadapost.ca/cpotools/apps/drc/testMerchant',    // CanadaPost Test Account Registration Link
                'custom_tracking_message_error'             => __('Please add [ID] to add the tracking details along with the custom tracking message.', 'wf-shipping-canada-post'),
            );

            wp_localize_script( 'ph-canada-post-admin', 'Ph_Canada_Post_Platform', $canada_post_platform );

            wp_enqueue_script('ph-canada-post-bulk-action', plugins_url('/resources/js/canadapost-jquery-block.js', __FILE__), array('jquery'));

            // Cleanup script and style
            if ( is_admin() && isset( $_GET['page'] ) && ( $_GET['page'] == 'ph-cleanup' ) ) {

                wp_enqueue_script( 'ph-canada-post-cleanup-script', plugins_url( '/resources/js/ph-canada-post-cleanup.js', __FILE__ ), array( 'jquery' ), PH_CANADA_POST_PLUGIN_VERSION );
                wp_enqueue_style( 'ph-canada-post-cleanup-style', plugins_url( '/resources/css/ph_cleanup_ui.css', __FILE__ ) );
            }
        }

        /**
         * Enqueue Scripts in front end.
         */
        public function frontend_scripts()
        {
            wp_enqueue_script('ph-canada-post-front-end', plugins_url('/resources/js/front-end.js', __FILE__), array('jquery'));
        }
    }

    if (!function_exists('ph_wc_cp_global_configuration')) {

        function ph_wc_cp_global_configuration() {

            return array(
                'id' 					=> WF_CANADAPOST_ID,
                'method_title' 			=> __("Canada Post", 'wf-shipping-canada-post' ),
                'method_description' 	=> __("WooCommerce Canada Post Shipping Plugin with Print Label by PluginHive", 'wf-shipping-canada-post' )
            );	
        }
    }
        
    if (!function_exists('ph_wc_cp_zone_configuration')) {
    
        function ph_wc_cp_zone_configuration() {

            return array(
                'id' 					=> PH_WC_CP_SHIPPING_ZONE,
                'method_title' 			=> __("Canada Post Shipping", 'wf-shipping-canada-post' ),
                'method_description' 	=> __("Please configure your services for calculating rates", 'wf-shipping-canada-post' )
            );
        }
    }
}

new ph_canada_post_woocommerce_shipping_setup();
