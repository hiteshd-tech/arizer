<?php
/**
 * Shipping method for WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class wf_shipping_canada_post extending WC_Shipping_Method
 */
class wf_shipping_canada_post extends WC_Shipping_Method {

	public $settings, $rates_enabled, $origin;
	
	public $boxes, $manual_boxes, $merchant_password;
	
	public $custom_services, $ordered_services, $dim_unit, $weight_unit, $debug, $silent_debug;

	public $show_delivery_time, $endpoint, $age_of_proof, $wp_date_format, $adjustment_code;

	public $lettermail_boxes, $letterpost_boxes;

	/**
	 * Constructor for the Canada Post shipping method.
	 */
	public function __construct() {

		$plugin_config 			  = ph_wc_cp_global_configuration();

		$this->id				  = $plugin_config['id'];
		$this->method_title	   	  = $plugin_config['method_title'];
		$this->method_description = $plugin_config['method_description'];

		// To avoid conflict with third-party plugins
		if (!class_exists('PH_WC_CP_Settings_Helper')) {
			require_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/settings/class-ph-wc-cp-settings-helper.php';
		}

		// Initialize form fields and settings.
		$this->init();

		// Show Estimated Delivery.
		if( $this->show_delivery_time ) {

			add_filter( 'woocommerce_cart_shipping_method_full_label', array('PH_WC_CP_Common_Utils', 'ph_add_est_delivery_time'), 10, 2 );
		}
	}

	/**
	 * init function.
	 *
	 * @access public
	 * @return void
	 */
	private function init() {

		global $woocommerce;

		// Load the settings.
		$this->init_form_fields();
		$this->init_settings();

		$this->rates_enabled		= (isset($this->settings['enabled']) && !empty($this->settings['enabled']) && 'yes' === $this->settings['enabled']) ? true : false;
		$this->origin				= isset($this->settings['origin']) && !empty($this->settings['origin']) ? $this->settings['origin'] : '';
		$this->show_delivery_time  	= (isset($this->settings['show_delivery_time']) && !empty($this->settings['show_delivery_time']) && 'yes' === $this->settings['show_delivery_time']) ? true : false;
		$this->debug 				= (isset($this->settings['debug']) && !empty($this->settings['debug']) && 'yes' === $this->settings['debug']) ? true : false;
		$this->silent_debug			= (isset($this->settings['silent_debug']) && !empty($this->settings['silent_debug']) && 'yes' === $this->settings['silent_debug']) ? true : false;

		// Set availability and specific countries applicable for rate calculations
		$this->availability			= $this->settings['availability'];
		$this->countries		   	= $this->settings['countries'];

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'ph_clear_transients' ) );

		$this->dim_unit 		= PH_WC_CP_Common::ph_is_box_migrated() ? get_option('woocommerce_dimension_unit') : 'cm';
		$this->weight_unit 		= PH_WC_CP_Common::ph_is_box_migrated() ? get_option('woocommerce_weight_unit') : 'kg';
	}

	/**
	 * Initialize form fields for Canada Post settings.
	 */
	public function init_form_fields() {
		$this->form_fields  = include( 'settings/data-ph-wc-cp-settings.php' );
	}

	/**
	 * admin_options function.
	 *
	 * @access public
	 * @return void
	 */
	public function admin_options() {
		
		echo '<h3>' . ( ! empty( $this->method_title ) ? $this->method_title : __( 'Settings', 'wf-shipping-canada-post' ) ) . '</h3>';
		echo ( ! empty( $this->method_description ) ) ? wpautop( $this->method_description ) : '';

		// Check users environment supports this method
		$this->ph_environment_check();
		?>
		<table class="form-table">
			<?php $this->generate_settings_html(); ?>
		</table>
		<?php
	}

	/**
	 * Checks the environment settings for the Canada Post shipping method.
	 *
	 * If any of these conditions are not met, a corresponding notice or error message is displayed
	 * in the WooCommerce admin area.
	 *
	 * @global object $woocommerce The WooCommerce global object.
	 */
	private function ph_environment_check() {

		global $woocommerce;

		if ( "CAD" !== get_woocommerce_currency() ) {
			echo '<div class="notice">
				<p>' . __( 'Canada Post - Please provide Conversion rate in the settings as it requires the currency in Canadian Dollars.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}

		if ( "CA" !== $woocommerce->countries->get_base_country() ) {
			echo '<div class="error">
				<p>' . __( 'Canada Post requires that the base country/region is set to Canada.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}
		
		if ( !$this->origin && $this->rates_enabled ) {
			echo '<div class="error">
				<p>' . __( 'Canada Post realtime rates is enabled, but the origin postcode has not been set.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}
	}

	/**
	 * Generate Canada Post Service List.
	 */
	public function generate_services_html() {
		ob_start();
			include 'admin-views/ph-wc-cp-service-list-html.php';
		return ob_get_clean();
	}

	/**
	 * Generate Canada Post Lettermail Box List.
	 */
	public function generate_lettermail_boxes_html() {

		ob_start();
		include 'letter-mail-and-post/ph-wc-cp-lettermail-boxes-html.php';
		return ob_get_clean();
	}


	/**
	 * Validate and sanitize Canada Post letterpost box fields.
	 *
	 * @param string $key The key identifier for the services field.
	 * @return array Sanitized array of Canada Post service settings.
	 */
	public function validate_lettermail_boxes_field() {

		return $_POST['ph_lettermail_box'];
	}

	/**
	 * Generate Canada Post Letterpost Box List.
	 */
	public function generate_letterpost_boxes_html() {

		ob_start();
		include 'letter-mail-and-post/ph-wc-cp-letterpost-boxes-html.php';
		return ob_get_clean();
	}

	/**
	 * Validate and sanitize Canada Post letterpost box fields.
	 *
	 * @param string $key The key identifier for the services field.
	 * @return array Sanitized array of Canada Post service settings.
	 */
	public function validate_letterpost_boxes_field() {

		return $_POST['ph_letterpost_box'];
	}

	/**
	 * Generate the box packing HTML.
	 */
	public function generate_box_packing_html() {
		ob_start();
			include 'admin-views/ph-wc-cp-box-packing-html.php';
		return ob_get_clean();
	}

	/**
	 * Generate the manual packages section HTML.
	 */
	public function generate_manual_packages_section_html() {
		
		ob_start();
			include 'admin-views/ph-wc-cp-manual-packages-html.php';
		return ob_get_clean();
	}

	/**
	 * Generate the help and support section HTML.
	 */
	public function generate_help_support_section_html() {

		ob_start();
			include( 'help-and-support/ph-wc-cp-help-and-support-html.php' );
		return ob_get_clean();
	}

	/**
	 * Generate the Settings For Canada Post Development Registration.
	 */
	public function generate_canada_post_dev_registration_html() {
		ob_start();
		
		$automated_registration_status = get_option( 'ph_canada_post_automatic_account_registration', false );

		if($automated_registration_status)
		{
			$button_text=__( "Resync Canada Post Account", "wf-shipping-canada-post");
		}
		else
		{
			$button_text=__( "Canada Post Account", "wf-shipping-canada-post");
		}
		?>
			<tr valign="top" id="canada_post_dev_registration" class="ph-canada-post-registration ph_canadapost_general_tab">
				<th scope="row" class="titledesc">
					<label for="canada_post_dev_registration"><?php _e( 'Registration', 'wf-shipping-canada-post' ); ?></label>
				</th>
				<td class="forminp">
					<button type="button" id="canada_post_prod_get_token" class="button-primary"><?php echo $button_text; ?> </button>
				</td>
			</tr>
		<?php
		return ob_get_clean();
	}

	/**
	 * Generate HTML for Canada Post settings tabs.
	 */
	public function generate_ph_canadapost_settings_tabs_html() {

		$current_tab = (!empty($_GET['subtab'])) ? esc_attr($_GET['subtab']) : 'general';

		echo '
		<div class="wrap">
		<style>
			.wrap {
				// min-height: 800px;
			}
			a.nav-tab {
				cursor: default;
			}
			.nav-tab-active {
				height: 24px;
			}
		</style>
		<hr class="wp-header-end">';

		$tabs = array(
			'general'			=> __("General", 'wf-shipping-canada-post'),
			'rates'				=> __("Rates & Services", 'wf-shipping-canada-post'),
			'letter_mail_post'	=> __("Letter Mail & Post", 'wf-shipping-canada-post'),
			'labels'			=> __("Shipping Labels", 'wf-shipping-canada-post'),
			'packaging'			=> __("Packaging", 'wf-shipping-canada-post'),
			'packages'      	=> __("Package Templates", 'wf-shipping-canada-post'),
			'pickup'			=> __("Pickup", 'wf-shipping-canada-post'),
			'help_support'		=> __("Help & Support", 'wf-shipping-canada-post'),
		);

		$html = '<h2 class="nav-tab-wrapper">';

		foreach ($tabs as $stab => $name) {
			$class = ($stab == $current_tab) ? 'nav-tab-active' : '';
			$html .= '<a style="text-decoration:none !important;" class="nav-tab ph-canadapost-tab ' . $class." tab_".$stab . '" >' . $name . '</a>';
		}

		$html .= '</h2>';

		echo $html;
	}

	/**
	 * Add box migration status
	 */
	public function generate_ph_canadapost_box_migration_banner_html() {

		$settings = get_option('woocommerce_wf_shipping_canada_post_settings');

		// Updating migration status as true for new installations and return to avoid banner from displaying.
		if (empty($settings)) {
			update_option('ph_canada_post_box_migration_status', true);
			return;
		}

		// Do not show banner once migration is completed
		if ( PH_WC_CP_Common::ph_is_box_migrated() ) {
			return;
		}

		$current_url = esc_url(add_query_arg('', '', $_SERVER['REQUEST_URI'])); // Get the current page URL
		$current_url = esc_url($current_url . '&ph-canada-post-migrate-boxes=yes');
		include_once plugin_dir_path(dirname( __FILE__ )) . 'includes/admin-views/ph-wc-cp-box-migration-banner.php';
	}

	/**
	 * Validate and sanitize Canada Post services field.
	 *
	 * @param string $key The key identifier for the services field.
	 * @return array Sanitized array of Canada Post service settings.
	 */
	public function validate_services_field( $key ) {

		$services 			= array();
		$posted_services 	= $_POST['canada_post_service'];

		foreach ( $posted_services as $code => $settings ) {

			do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$settings['name'], $settings['name'] );

			$services[ $code ] = array(
				'name' 				=> wc_clean( apply_filters('wpml_translate_single_string', $settings['name'], 'wf-shipping-canada-post', 'shipping-method-title_'.$settings['name'] ) ),
				'order' 			=> wc_clean( $settings['order'] ),
				'enabled' 			=> isset( $settings['enabled'] ) ? true : false,
				'adjustment' 		=> wc_clean( $settings['adjustment'] ),
				'adjustment_percent'=> str_replace( '%', '', wc_clean( $settings['adjustment_percent'] ) )
			);
		}

		return $services;
	}

	/**
	 * Validate and sanitize Canada Post box packing field.
	 *
	 * @param string $key The key identifier for the box packing field.
	 * @return array Sanitized array of Canada Post box packing settings.
	 */
	public function validate_box_packing_field( $key ) {

		$boxes_name		 	= isset( $_POST['boxes_name'] ) ? $_POST['boxes_name'] : array();
		$boxes_outer_length = isset( $_POST['boxes_outer_length'] ) ? $_POST['boxes_outer_length'] : array();
		$boxes_outer_width  = isset( $_POST['boxes_outer_width'] ) ? $_POST['boxes_outer_width']  : array();
		$boxes_outer_height = isset( $_POST['boxes_outer_height'] ) ? $_POST['boxes_outer_height'] : array();
		$boxes_inner_length = isset( $_POST['boxes_inner_length'] ) ? $_POST['boxes_inner_length'] : array();
		$boxes_inner_width  = isset( $_POST['boxes_inner_width'] ) ? $_POST['boxes_inner_width'] : array();
		$boxes_inner_height = isset( $_POST['boxes_inner_height'] ) ? $_POST['boxes_inner_height'] : array();
		$boxes_box_weight   = isset( $_POST['boxes_box_weight'] ) ? $_POST['boxes_box_weight'] : array();
		$boxes_max_weight   = isset( $_POST['boxes_max_weight'] ) ? $_POST['boxes_max_weight'] : array();

		$boxes = array();

		for ( $i = 0; $i < sizeof( $boxes_outer_length ); $i ++ ) {

			if ( $boxes_outer_length[ $i ] && $boxes_outer_width[ $i ] && $boxes_outer_height[ $i ] && $boxes_inner_length[ $i ] && $boxes_inner_width[ $i ] && $boxes_inner_height[ $i ] ) {

				$boxes_name[ $i ] 	= preg_replace('/[^A-Za-z0-9 ]/', '', $boxes_name[ $i ]);

				$boxes[] = array(
					'name'		 	=> wc_clean( $boxes_name[ $i ] ),
					'outer_length' 	=> round(floatval( $boxes_outer_length[ $i ] ),4),
					'outer_width'  	=> round(floatval( $boxes_outer_width[ $i ] ),4),
					'outer_height' 	=> round(floatval( $boxes_outer_height[ $i ] ),4),
					'inner_length' 	=> round(floatval( $boxes_inner_length[ $i ] ),4),
					'inner_width'  	=> round(floatval( $boxes_inner_width[ $i ] ),4),
					'inner_height' 	=> round(floatval( $boxes_inner_height[ $i ] ),4),
					'box_weight'   	=> round(floatval( $boxes_box_weight[ $i ] ),4),
					'max_weight'   	=> round(floatval( $boxes_max_weight[ $i ] ),4),
				);

			}
		}
		return $boxes;
	}

	/**
	 * Validate and sanitize manual packages section field.
	 *
	 * @param string $key The key identifier for the manual packages section field.
	 * @return array Sanitized array of manual box packing settings.
	 */
	public function validate_manual_packages_section_field( $key ) {

		$manual_boxes 	= array();
		$boxes_name 	= isset( $_POST['manual_boxes_name'] ) ? $_POST['manual_boxes_name'] : array();
		$boxes_weight 	= isset( $_POST['manual_boxes_weight'] ) ? $_POST['manual_boxes_weight'] : array();
		$boxes_length  	= isset( $_POST['manual_boxes_length'] ) ? $_POST['manual_boxes_length']  : array();
		$boxes_width 	= isset( $_POST['manual_boxes_width'] ) ? $_POST['manual_boxes_width'] : array();
		$boxes_height 	= isset( $_POST['manual_boxes_height'] ) ? $_POST['manual_boxes_height'] : array();

		for ( $i = 0; $i < sizeof( $boxes_weight ); $i ++ ) {

			if ( $boxes_weight[ $i ] && $boxes_length[ $i ] && $boxes_width[ $i ] && $boxes_height[ $i ] ) {

				$manual_boxes[] = array(
					'name' 		=> wc_clean( $boxes_name[ $i ] ),
					'Weight'	=> round(floatval( $boxes_weight[ $i ] ),4),
					'Length' 	=> round(floatval( $boxes_length[ $i ] ),4),
					'Width' 	=> round(floatval( $boxes_width[ $i ] ),4),
					'Height' 	=> round(floatval( $boxes_height[ $i ] ),4),
				);
			}
		}

		return $manual_boxes;
	}

	/**
	 * Clear transient data related to Canada Post shipping quotes.
	 *
	 * @global wpdb $wpdb WordPress database abstraction object.
	 */
	public function ph_clear_transients() {
		global $wpdb;

		$wpdb->query( "DELETE FROM `$wpdb->options` WHERE `option_name` LIKE ('_transient_cp_quote_%') OR `option_name` LIKE ('_transient_timeout_cp_quote_%')" );
	}

	/**
	 * Calculate Shipping - triggered by WooCommerce.
	 *
	 * @param array $package The package details for which shipping is being calculated.
	 */
	public function calculate_shipping( $package = array() ) {

		// Exit from fetching rates under global level when realtime rates is disabled.
		if( !$this->rates_enabled ) {

			PH_WC_CP_Common::ph_add_debug_log( __( 'Canada Post Global Rates: Please enable Realtime rates to get live rates on your cart/checkout page based on your global settings.', 'wf-shipping-canada-post' ), $this->debug );
			return;
		}
		
		if ( empty($package) ) return;

		$settings_helper = new PH_WC_CP_Settings_Helper();
		$this->settings  = $settings_helper->settings;

		if ( !class_exists('PH_WC_CP_Shipping_Controller' ) ) {
			require_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/utils/class-ph-wc-cp-shipping-controller.php';
		}

		$shipping_controller = new PH_WC_CP_Shipping_Controller( $this->settings );

		$found_rates = $shipping_controller->calculate_canadapost_shipping_rates( $package );

		$this->ph_add_rates( $found_rates );
	}

	/**
	 * ph_add_rates function.
	 *
	 * Adds Canada Post shipping rates to the WooCommerce shipping method.
	 *
	 * @param array $rates The array of Canada Post shipping rates.
	 * @return void
	 */
	public function ph_add_rates( $found_rates ) {

		// Add rates
		if ( !empty($found_rates) ) {

			// For Rate calculation on Order page
			if ( 'all' === $this->settings['offer_rates'] ) {

				uasort( $found_rates, array( 'PH_WC_CP_Common_Utils', 'ph_sort_rates' ) );

				foreach ( $found_rates as $key => $rate ) {
					$rate['cost'] = PH_WC_CP_Common::ph_convert_rate($rate['cost'],$this->settings['conversion_rate']);
					$this->add_rate( $rate );
				}

			} else {

				$cheapest_rate = '';

				foreach ( $found_rates as $key => $rate ) {
					if ( ! $cheapest_rate || $cheapest_rate['cost'] > $rate['cost'] )
						$cheapest_rate = $rate;
				}

				$cheapest_rate['label'] = $this->settings['title'];
				$cheapest_rate['cost'] = PH_WC_CP_Common::ph_convert_rate($cheapest_rate['cost'],$this->settings['conversion_rate']);
				$this->add_rate( $cheapest_rate );

			}
		} elseif ( $this->settings['fallback'] ) {
			$this->add_rate( array(
				'id' 	=> $this->id . '_fallback',
				'label' => $this->settings['title'],
				'cost' 	=> $this->settings['fallback'],
				'sort'  => 0
			) );
			PH_WC_CP_Common::ph_add_notice( __('Canada Post: Using Fallback setting.', 'wf-shipping-canada-post'), $this->settings['debug'], $this->settings['silent_debug'] );
		}
	}
}