<?php
/**
 * Shipping zone method for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PH_WC_CP_Shipping_Zone_Method extending WC_Shipping_Method
 */
class PH_WC_CP_Shipping_Zone_Method extends WC_Shipping_Method {

	public $settings, $instance_settings, $rates_enabled, $origin;
	
	public $custom_services, $ordered_services, $debug, $silent_debug, $show_delivery_time;

	/**
	 * Constructor for the shipping method class.
	 *
	 * @param int   $instance_id The instance ID for the shipping method. Default is 0.
	 * @param mixed $order       The order object or null. Default is null.
	 */
	public function __construct( $instance_id = 0, $order = null ) {

		$plugin_config = ph_wc_cp_zone_configuration();

		$this->id                 = $plugin_config['id'];
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = $plugin_config['method_title'];
		$this->method_description = $plugin_config['method_description'];

		$this->supports = array(
			'shipping-zones',
			'instance-settings',
			// 'instance-settings-modal',   // For Pop-up Modal
		);

		// To avoid conflict with third-party plugins
		if (!class_exists('PH_WC_CP_Settings_Helper')) {
			require_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/settings/class-ph-wc-cp-settings-helper.php';
		}

		$settings_helper = new PH_WC_CP_Settings_Helper();
		$this->settings  = $settings_helper->settings;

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
	function init() {

		$this->init_form_fields();
		$this->init_instance_settings();

		$this->title 				= isset( $this->instance_settings['title'] ) && ! empty( $this->instance_settings['title'] ) ? $this->instance_settings['title'] : $this->method_title;
		$this->origin				= isset($this->instance_settings['origin_postcode']) && !empty($this->instance_settings['origin_postcode']) ? $this->instance_settings['origin_postcode'] : '';
		$this->show_delivery_time  	= (isset($this->instance_settings['show_delivery_time']) && !empty($this->instance_settings['show_delivery_time']) && 'yes' === $this->instance_settings['show_delivery_time']) ? true : false;
		$this->debug 				= (isset($this->instance_settings['debug']) && !empty($this->instance_settings['debug']) && 'yes' === $this->instance_settings['debug']) ? true : false;
		$this->silent_debug			= (isset($this->instance_settings['silent_debug']) && !empty($this->instance_settings['silent_debug']) && 'yes' === $this->instance_settings['silent_debug']) ? true : false;
		
		// Save settings in admin.
		add_action( 'woocommerce_update_options_shipping_' . $this->id . '_' . $this->instance_id, array( $this, 'process_admin_options' ) );
	}

	/**
	 * Initialize form fields for Canada Post settings.
	 */
	public function init_form_fields() {
		$this->instance_form_fields  = include PH_WC_CP_PLUGIN_DIR_PATH . 'includes/settings/data-ph-wc-cp-settings.php';
	}

	/**
	 * admin_options function.
	 *
	 * @access public
	 * @return void
	 */
	function admin_options() {
		?>
		<h2><?php _e( $this->method_title, 'wf-shipping-canada-post' ); ?></h2>
		<?php echo $this->method_description; ?>
		<div class="clear"></div>
		<br/>
		<table class="form-table">
			<?php $this->generate_settings_html( $this->instance_form_fields ); ?>
		</table>
		<?php
	}

	/**
	 * Generate Canada Post Service List.
	 */
	public function generate_services_html() {
		ob_start();
			include PH_WC_CP_PLUGIN_DIR_PATH . 'includes/admin-views/ph-wc-cp-service-list-html.php';
		return ob_get_clean();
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
	 * Calculating rates based on matching zones.
	 */
	public function calculate_shipping( $package = array() ) {

		if ( empty($package) ) return;

		$settings_helper = new PH_WC_CP_Settings_Helper();
		$this->settings  = $settings_helper->settings;

		if ( !class_exists('PH_WC_CP_Shipping_Controller' ) ) {
			require_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/utils/class-ph-wc-cp-shipping-controller.php';
		}

		$shipping_controller = new PH_WC_CP_Shipping_Controller( $this->settings, $this->instance_id );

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
	function ph_add_rates( $found_rates ) {
		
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
			PH_WC_CP_Common::ph_add_notice( __('Canada Post Shipping Zone: Using Fallback setting.', 'wf-shipping-canada-post'), $this->settings['debug'], $this->settings['silent_debug'] );
		}
	}
}
