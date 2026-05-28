<?php // phpcs:ignore WordPress.NamingConventions
/**
 * EU VAT base class
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.1.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'YITH_WooCommerce_EU_VAT' ) ) {
	/**
	 * Admin class.
	 * The class manage all the Frontend behaviors.
	 *
	 * @since 1.0.0
	 */
	class YITH_WooCommerce_EU_VAT {


		/**
		 * Is_checkout_forbidden
		 *
		 * @var bool
		 */
		public $is_checkout_forbidden = false;

		/**
		 * Forbid_warning_message
		 *
		 * @var string
		 */
		public $forbid_warning_message = '';

		/**
		 * Forbid_error_message
		 *
		 * @var string
		 */
		public $forbid_error_message = '';

		/**
		 * Set if vat number is a mandatory field
		 *
		 * @var bool
		 */
		public $mandatory_vat_number = false;

		/**
		 * Country_confirmation_message
		 *
		 * @var string the message to prompt to the customer when the billing country do not match the geolocated country
		 */
		public $country_confirmation_message = '';

		/**
		 * Missing_mandatory_vat_number_message
		 *
		 * @var string the message to show to the customer when the mandatory VAT number is not submitted at checkout
		 */
		public $missing_mandatory_vat_number_message = '';

		/**
		 * Enable_vat_number_same_country
		 *
		 * @var bool enable VAT number field for customer of the same shop country
		 */
		public $enable_vat_number_same_country = false;

		/**
		 * Base_country
		 *
		 * @var string|array base country/countries code
		 */
		public $base_country = '';

		/**
		 * Disable_exception_in_same_country
		 *
		 * @var bool disable Vat exemption for same country
		 */
		public $disable_exception_in_same_country = false;

		/**
		 * Admin
		 *
		 * @var YITH_YWEV_Backend
		 */
		public $admin = null;

		/**
		 * Public
		 *
		 * @var YITH_YWEV_Frontend
		 */
		public $public = null;

		/**
		 * Single instance of the class
		 *
		 * @var instance
		 * @since 1.0.0
		 */
		protected static $instance;

		/**
		 * Panel_page
		 *
		 * @var string Plugin panel page
		 */
		protected $panel_page = 'yith_woocommerce_eu_vat';

		/**
		 * Returns single instance of the class
		 *
		 * @since 1.0.0
		 */
		public static function get_instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor
		 *
		 * @access public
		 * @since  1.0.0
		 */
		public function __construct() {
			$this->includes();

			add_action( 'init', array( $this, 'init' ) );

			/* === Show Plugin Information === */

			add_filter( 'plugin_action_links_' . plugin_basename( YITH_YWEV_DIR . '/' . basename( YITH_YWEV_FILE ) ), array( $this, 'action_links' ) );

			add_filter( 'yith_show_plugin_row_meta', array( $this, 'plugin_row_meta' ), 10, 5 );

			add_action( 'before_woocommerce_init', array( $this, 'declare_wc_features_support' ) );

			$this->remove_legacy_module_options();
		}

		/**
		 * Includes
		 *
		 * @return void
		 */
		public function includes() {
			require_once YITH_YWEV_DIR . 'includes/functions.php';

			if ( is_admin() ) {
				require_once YITH_YWEV_DIR . 'includes/class.yith-tax-rates.php';
				require_once YITH_YWEV_DIR . 'includes/class.yith-ywev-custom-types.php';
				require_once YITH_YWEV_DIR . 'includes/class.yith-ywev-backend.php';

				/**
				 * Including the GDPR
				 */
				add_action( 'plugins_loaded', array( $this, 'load_privacy' ), 20 );
			}

			if ( ! is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
				require_once YITH_YWEV_DIR . 'includes/class.yith-ywev-frontend.php';
			}

		}

		/**
		 * Init
		 *
		 * @return void
		 */
		public function init() {
			$this->modules();
			$this->init_plugin_options();

			if ( is_admin() ) {
				$this->load_backend();
			}

			if ( ! is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
				$this->load_frontend();
			}

			add_filter( 'woocommerce_billing_fields', array( $this, 'add_eu_vat_field' ), 10, 2 );
		}

		/**
		 * Start backend instance
		 */
		public function load_backend() {
			$this->admin = YITH_YWEV_Backend::get_instance();
		}

		/**
		 * Start frontend instance
		 */
		public function load_frontend() {
			$this->public = YITH_YWEV_Frontend::get_instance();
		}

		/**
		 * Return the Modules class instance.
		 *
		 * @return YITH_YWEV_Modules
		 */
		public function modules() {
			return YITH_YWEV_Modules::get_instance();
		}

		/**
		 * Including the GDRP
		 */
		public function load_privacy() {
			if ( class_exists( 'YITH_Privacy_Plugin_Abstract' ) ) {
				require_once YITH_YWEV_DIR . 'includes/class.yith-woocommerce-eu-vat-privacy.php';
			}
		}

		/**
		 * Init plugin options
		 */
		public function init_plugin_options() {
			$this->is_checkout_forbidden                = 'yes' === get_option( 'ywev_forbid_checkout', 'no' );
			$this->forbid_warning_message               = get_option( 'ywev_forbid_warning_message', '' );
			$this->forbid_error_message                 = get_option( 'ywev_forbid_error_message', '' );
			$this->mandatory_vat_number                 = ( 'yes' === get_option( 'ywev_mandatory_vat_number' ) ) ? true : false;
			$this->country_confirmation_message         = get_option( 'ywev_country_confirmation_message', '' );
			$this->missing_mandatory_vat_number_message = get_option( 'ywev_missing_vat_number_message', '' );
			$this->enable_vat_number_same_country       = 'yes' === get_option( 'ywev_enable_vat_number_same_country', 'no' );
			$this->disable_exception_in_same_country    = 'yes' === get_option( 'ywev_disable_vat_exception_same_country', 'no' );

			$custom_base_locations = get_option( 'ywev_custom_base_location', '' );
			$this->base_country    = $custom_base_locations ? explode( ',', $custom_base_locations ) : WC()->countries->get_base_country();

			/**
			 * APPLY_FILTER: ywev_change_customer_location_condition
			 *
			 * Filter the condition to change the default WooCommerce customer location option or not when using the plugin.
			 */
			if ( apply_filters( 'ywev_change_customer_location_condition', true ) ) {
				// Set the default customer address to be geolocation.
				update_option( 'woocommerce_default_customer_address', 'geolocation' );
			}
		}

		/**
		 * Use an external free service to check if a VAT number is a recognized EU
		 * VAT number for a specific country.
		 *
		 * @param string $vat_country the country of the customer.
		 * @param string $vat_number the VAT number of the customer.
		 *
		 * @return string return a response between :
		 * "valid" for VAT number recognized as EU VAT number,
		 * "busy" if the server who provide the response is currently busy
		 * "invalid" for VAT number not recognized as EU VAT number for the specific country
		 * "error" for general error during the verification request.
		 */
		public function check_eu_vat_number_validity( $vat_country, $vat_number ) {

			// before doing a request to an external service, see if a positive response was
			// received during a previous request.
			if ( WC()->session->get( $vat_country . $vat_number ) !== null ) {

				return 'valid';
			}

			try {
				$client = new SoapClient(
					'http://ec.europa.eu/taxation_customs/vies/checkVatService.wsdl',
					array(
						'exceptions' => true,
					)
				);
			} catch ( SoapFault $e ) { // Do NOT try and catch "Exception" here.
				$client = null;
			}

			if ( ! is_null( $client ) ) {
				try {
					$resp = $client->checkVat(
						array(
							'countryCode' => $vat_country,
							'vatNumber'   => $vat_number,
						)
					);

					if ( $resp->valid ) {
						WC()->session->set( $vat_country . $vat_number, 1 );

						return 'valid';
					}

					// VAT number not valid.

					return 'invalid';
				} catch ( SoapFault $e ) {

					return 'error';
				}
			} else {
				// Connection to host not possible.
				return 'busy';
			}
		}

		/**
		 * Check if the current customer is from the EU area
		 *
		 * @param string $country_code the customer country code.
		 *
		 * @return bool
		 */
		public function is_eu_country_code( $country_code ) {
			if ( ! isset( $country_code ) ) {
				return false;
			}

			// ...and check if it's part of european countries
			$eu_vat_countries = WC()->countries->get_european_union_countries( 'eu_vat' );

			// Include Northern Ireland codes.
			$eu_vat_countries[] = 'NI';
			$eu_vat_countries[] = 'XI';

			// If it's not a european customer, nothing should be done.
			if ( in_array( $country_code, $eu_vat_countries, true ) ) {
				return true;
			}

			return false;
		}

		/**
		 * Add_eu_vat_field
		 *
		 * @param address_fields mixed $address_fields address_fields.
		 * @param country mixed        $country country.
		 * @return address_fields void
		 */
		public function add_eu_vat_field( $address_fields, $country ) {
			$user = wp_get_current_user();

			if ( is_object( $user ) && $user->ID ) {
				$user_stored_vat_number = get_user_meta( $user->ID, 'billing_yweu_vat', true );
			} else {
				$user_stored_vat_number = '';
			}

			$address_fields['billing_yweu_vat'] = array(
				'type'        => 'text',
				'description' => get_option( 'ywev_eu_vat_field_description', esc_html__( 'European companies with valid EU VAT number will be exempt of VAT.', 'yith-woocommerce-eu-vat' ) ),
				'class'       => array( 'form-row-wide update_totals_on_change' ),
				'label'       => get_option( 'ywev_eu_vat_field_label', esc_html__( 'VAT number', 'yith-woocommerce-eu-vat' ) ),
				'placeholder' => get_option( 'ywev_eu_vat_field_placeholder', esc_html__( 'Enter your VAT number', 'yith-woocommerce-eu-vat' ) ),
				/**
				 * APPLY_FILTERS: yith_eu_vat_required_field
				 *
				 * Filters if the VAT field is mandatory.
				 *
				 * @param bool  $mandatory_vat_number VAT field mandatory.
				 * @param mixed $country              The country.
				 *
				 * @return bool
				 */
				'required'    => apply_filters( 'yith_eu_vat_required_field', YITH_YWEV()->mandatory_vat_number && YITH_YWEV()->is_eu_country_code( $country ), $country ),
				/**
				 * APPLY_FILTERS: yith_eu_vat_default_number
				 *
				 * Filters the default user VAT number.
				 *
				 * @param string $user_stored_vat_number User VAT number stored in the user_meta 'billing_yweu_vat'.
				 *
				 * @return string
				 */
				'default'     => apply_filters( 'yith_eu_vat_default_number', $user_stored_vat_number ),
				/**
				 * APPLY_FILTERS: yith_eu_vat_field_priority
				 *
				 * Filters the priority of the VAT field.
				 *
				 * @param int VAT field priority. Default value: 31.
				 *
				 * @return int
				 */
				'priority'    => apply_filters( 'yith_eu_vat_field_priority', 31 ),
			);
			return $address_fields;
		}

		/**
		 *  Remove the legacy options, nor managed with the modules
		 */
		public function remove_legacy_module_options() {
			if ( 'yes' === get_option( 'ywev_oss_option', 'no' ) && class_exists( 'YITH_YWEV_Modules' ) ) {
				$modules_class = YITH_YWEV_Modules::get_instance();
				$module        = 'oss';

				if ( ! $modules_class->is_module_active( $module ) ) {
					$modules_class->activate_module( $module );
				}
			}

			if ( 'yes' === get_option( 'ywev_ioss_option', 'no' ) && class_exists( 'YITH_YWEV_Modules' ) ) {
				$modules_class = YITH_YWEV_Modules::get_instance();
				$module        = 'ioss';

				if ( ! $modules_class->is_module_active( $module ) ) {
					$modules_class->activate_module( $module );
				}
			}

			delete_option( 'ywev_oss_option' );
			delete_option( 'ywev_ioss_option' );
		}

		/**
		 * Action links
		 *
		 * @param links mixed $links links.
		 * @return links void
		 * @since    1.3.5
		 */
		public function action_links( $links ) {
			$links = yith_add_action_links( $links, $this->panel_page, true, YITH_YWEV_SLUG );
			return $links;
		}

		/**
		 * Plugin_row_meta
		 *
		 * @param new_row_meta_args mixed $new_row_meta_args new_row_meta_args.
		 * @param plugin_meta mixed       $plugin_meta plugin_meta.
		 * @param plugin_file mixed       $plugin_file plugin_file.
		 * @param plugin_data mixed       $plugin_data plugin_data.
		 * @param status mixed            $status status.
		 * @param init_file mixed         $init_file init_file.
		 * @since    1.3.5
		 * @return new_row_meta_args
		 */
		public function plugin_row_meta( $new_row_meta_args, $plugin_meta, $plugin_file, $plugin_data, $status, $init_file = 'YITH_YWEV_INIT' ) {

			if ( defined( $init_file ) && constant( $init_file ) === $plugin_file ) {
				$new_row_meta_args['is_premium'] = true;
				$new_row_meta_args['slug'] = YITH_YWEV_SLUG;
			}

			return $new_row_meta_args;
		}

		/**
		 * Declare support for WooCommerce features.
		 */
		public function declare_wc_features_support() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', YITH_YWEV_INIT, true );
			}
		}
	}
}
