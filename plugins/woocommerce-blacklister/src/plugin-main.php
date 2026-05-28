<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

require_once 'lib/classes/definitions/wc-aelia-blacklister-definitions.php';

use Aelia\WC\Aelia_Plugin;
use Aelia\WC\Blacklister\Data_Validation\Checkout\Checkout_Validator;
use Aelia\WC\Blacklister\Data_Validation\Data_Validation_Settings;
use Aelia\WC\Blacklister\Data_Validation\Order\Order_Validator;
use Aelia\WC\Blacklister\Settings;
use Aelia\WC\Blacklister\Settings_Renderer;
use Aelia\WC\Blacklister\Messages;
use Aelia\WC\Integrations\Freemius\Freemius_Plugin_Integration;
use Automattic\WooCommerce\StoreApi\Exceptions\RouteException;

/**
 * Main plugin class.
 **/
class WC_Aelia_Blacklister extends Aelia_Plugin {
	public static $version = '2.2.24.251024';

	public static $plugin_slug = Definitions::PLUGIN_SLUG;
	public static $text_domain = Definitions::TEXT_DOMAIN;
	public static $plugin_name = 'WooCommerce Blacklister';

	// Legacy Licensing feature removed

	/**
	 * Factory method.
	 */
	public static function factory() {
		// Load Composer autoloader
		require_once __DIR__ . '/vendor/autoload.php';

		$settings_page_renderer = new Settings_Renderer();
		$settings_controller = new Settings(Settings::SETTINGS_KEY,
																				self::$text_domain,
																				$settings_page_renderer);
		$messages_controller = new Messages(self::$text_domain);

		$class = get_called_class();
		return new $class($settings_controller, $messages_controller);
	}

	/**
	 * Constructor.
	 *
	 * @param \Aelia\WC\Settings settings_controller The controller that will handle
	 * the plugin settings.
	 * @param \Aelia\WC\Messages messages_controller The controller that will handle
	 * the messages produced by the plugin.
	 */
	public function __construct($settings_controller = null,
															$messages_controller = null) {
		// Load Composer autoloader
		require_once __DIR__ . '/vendor/autoload.php';

		parent::__construct($settings_controller, $messages_controller);
	}

	/**
	 * Performs additional checks before the checkout process is initiated.
	 */
	public function woocommerce_after_checkout_validation() {
		// Check if user is blacklisted. If he is, prevent him from completing the order
		$this->validate_checkout();
	}

	/**
	 * Intercepts the checkout process from the Checkout block.
	 *
	 * @param WC_Order $order
	 * @return void
	 * @throws RouteException
	 * @since 2.2.0.230714
	 */
	public function woocommerce_store_api_checkout_order_processed($order): void {
		if($order instanceof \WC_Order) {
			// Initialise the order validator and validate the data posted using the checkout block
			$validation_result = Order_Validator::factory($this->_settings_controller, $this->get_logger())->run_validation(new Data_Validation_Settings([
				'order' => $order,
			]));

			$blacklist_matches = $validation_result->get_rule_validation_results(true);
			if(!empty($blacklist_matches)) {
				$blocking_message = $blacklist_matches[0]->get_blocking_message();

				// Throw an exception if the data matches one or more blacklist rules. This will interrupt the
				// flow of the checkout block and show the error to the user
				throw new RouteException('woocommerce_rest_checkout_blacklister_blocked', $blocking_message);
			}
		}
	}

	/**
	 * Validates the data entered at checkout against the configured blacklists.
	 *
	 * @return void
	 */
	protected function validate_checkout(): void {
		// Initialise the checkout validator
		// @since 2.0.0.221209
		Checkout_Validator::factory($this->_settings_controller, $this->get_logger())->run_validation(new Data_Validation_Settings([
			'checkout' => WC()->checkout(),
		]));
	}

	/**
	 * Sets the hooks required by the plugin.
	 */
	protected function set_hooks() {
		parent::set_hooks();

		// Validate the data created by the standard checkout process
		// @since 2.2.0.230714
		add_action('woocommerce_after_checkout_validation', [$this, 'woocommerce_after_checkout_validation']);

		// Validates the data created by the checkout block
		// @since 2.2.0.230714
		add_action('woocommerce_store_api_checkout_order_processed', [$this, 'woocommerce_store_api_checkout_order_processed']);
	}

	/**
	 * Determines if one of plugin's admin pages is being rendered. Override it
	 * if plugin implements pages in the Admin section.
	 *
	 * @return bool
	 */
	protected function rendering_plugin_admin_page() {
		$screen = get_current_screen();
		$page_id = $screen->id;

		return $page_id === 'woocommerce_page_' . Definitions::MENU_SLUG;
	}

	/**
	 * Registers the script and style files needed by the admin pages of the
	 * plugin. Extend in descendant plugins.
	 */
	protected function register_plugin_admin_scripts() {
		// Scripts
		wp_register_script('jquery-ui',
											 '//code.jquery.com/ui/1.10.3/jquery-ui.js',
											 array('jquery'),
											 null,
											 true);
		wp_register_script('chosen',
											 '//cdnjs.cloudflare.com/ajax/libs/chosen/1.1.0/chosen.jquery.min.js',
											 array('jquery'),
											 null,
											 true);

		// Styles
		wp_register_style('chosen',
												'//cdnjs.cloudflare.com/ajax/libs/chosen/1.1.0/chosen.min.css',
												array(),
												null,
												'all');
		wp_register_style('jquery-ui',
											'//code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css',
											array(),
											null,
											'all');

		wp_enqueue_style('jquery-ui');
		wp_enqueue_style('chosen');

		wp_enqueue_script('jquery-ui');
		wp_enqueue_script('chosen');

		parent::register_plugin_admin_scripts();
	}

	/**
	 * Indicates if debug mode is active.
	 *
	 * @return bool
	 * @since 2.0.0.221209
	 */
	public function debug_mode() {
		return $this->_settings_controller->debug_mode();
	}

	
	/**
	 * Initializes the Freemius library.
	 *
	 * @since 1.1.0.210531
	 */
	public function init_freemius() {
		$base_freemius_slug = static::$plugin_slug . '-core';
		$fs = Freemius_Plugin_Integration::init_freemius(static::$plugin_slug, $this->main_plugin_file, array(
			'id' => '8438',
			'slug' => $base_freemius_slug,
			'premium_slug' => static::$plugin_slug,
			'type' => 'plugin',
			'public_key' => 'pk_b690ff80299c006ce085ac4c9bc44',
			'is_premium' => true,
			'is_premium_only' => true,
			'has_addons' => false,
			'has_paid_plans' => true,
			'is_org_compliant' => false,
			'trial' => array(
				'days' => 14,
				'is_require_payment' => true,
			),
			'menu' => array(
				'first-path' => 'plugins.php',
				'contact' => false,
				'support' => false,
			),
		));
		$fs->set_basename(true, $this->main_plugin_file);

		// Override the URL where the user is redirected after activating or deactivating a licence
		// TODO Refactor this logic to share it across the plugins that have a settings page
		$fs->add_filter('after_connect_url', function() {
			return admin_url('admin.php?page=' . Definitions::MENU_SLUG);
		});

		// Set the URL to the plugin icon
		$fs->add_filter('plugin_icon', function() {
			return $this->path('design') . '/images/plugin_icon.png';
		});

		return $fs;
	}
	

	// Legacy Licensing feature removed
}

$GLOBALS[WC_Aelia_Blacklister::$plugin_slug] = WC_Aelia_Blacklister::factory();
