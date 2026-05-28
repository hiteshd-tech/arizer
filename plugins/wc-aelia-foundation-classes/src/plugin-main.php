<?php
namespace Aelia\WC;
if(!defined('ABSPATH')) { exit; } // Exit if accessed directly

require_once __DIR__ . '/lib/classes/base/plugin/aelia-plugin.php';
require_once __DIR__ . '/lib/classes/definitions/definitions.php';

use Aelia\WC\AFC\Settings;
use Aelia\WC\AFC\Messages;

use Aelia\WC\Integrations\Freemius\Freemius_Plugin_Integration;


/**
 * Aelia Foundation Classes for WooCommerce.
 **/
class WC_AeliaFoundationClasses extends Aelia_Plugin {
	public static $version = '2.6.9.250918';

	public static $plugin_slug = Definitions::PLUGIN_SLUG;
	public static $text_domain = Definitions::TEXT_DOMAIN;
	public static $plugin_name = 'Aelia Foundation Classes for WooCommerce';

	/**
	 * The action used to route ajax calls to this plugin.
	 *
	 * @var string
	 */
	protected static $ajax_action = 'wc_aelia_afc_ajax';

	public static function factory() {
		// Load Composer autoloader
		require_once __DIR__ . '/vendor/autoload.php';

		$settings_controller = new Settings(self::$text_domain);
		$messages_controller = new Messages(self::$text_domain);

		return new self($settings_controller, $messages_controller);
	}

	/**
	 * Constructor.
	 *
	 * @param Aelia\WC\Settings settings_controller The controller that will handle
	 * the plugin settings.
	 * @param Aelia\WC\AFC\Messages messages_controller The controller that will handle
	 * the messages produced by the plugin.
	 */
	public function __construct($settings_controller,
															$messages_controller) {
		// Load Composer autoloader
		require_once __DIR__ . '/vendor/autoload.php';
		require_once __DIR__ . '/lib/wc-core-aux-functions.php';

		parent::__construct($settings_controller, $messages_controller);

		
		// Initialise the Freemius Integration that will be used to manage the plugin licences
		// @since 2.1.8.210518
		Freemius_Plugin_Integration::init();
		
	}

	/**
	 * Initializes the components that handle background tasks. These must be initialised
	 * whether the integration is active or not, as they can perform operations such as
	 * cleanups upon deactivation.
	 *
	 * @return void
	 * @since 2.4.9.230616
	 */
	protected function init_background_components(): void {
		// Initialise the task scheduler
		// @since 2.4.9.230616
		$queue = \Aelia\WC\AFC\Scheduler\Queues\Action_Scheduler_Queue::instance(
			new \Aelia\WC\AFC\Scheduler\Queues\Queue_Settings([
				'logger_instance' => $this->get_logger(),
				'debug_mode' => $this->debug_mode(),
			])
		);

		\Aelia\WC\AFC\Scheduler\Task_Scheduler::init(
			new \Aelia\WC\AFC\Scheduler\Task_Scheduler_Settings([
				'queue' => $queue,
				'logger_instance' => $this->get_logger(),
				'debug_mode' => $this->debug_mode(),
			])
		);
	}

	/**
	 * Sets the hooks required by the plugin.
	 *
	 * @since 1.6.0.150724
	 */
	protected function set_hooks() {
		parent::set_hooks();

		// Admin init
		add_action('admin_init', array($this, 'admin_init'), 5);

		// Initialize the updaters on "init"
		// @since 2.1.8.210518
		add_action('init', array($this, 'initialize_updaters'), 5);

		add_action('wp_login', array($this, 'wp_login'), 10, 2);
	}

	/**
	 * Adds more scheduling options to WordPress Cron.
	 *
	 * @param array schedules Existing Cron scheduling options.
	 * @return array The schedules, with "weekly" and "monthly" added to the list.
	 * @since 1.6.0.150724
	 */
	public function cron_schedules($schedules) {
		if(empty($schedules['weekly'])) {
			// Adds "weekly" to the existing schedules
			$schedules['weekly'] = array(
				'interval' => 604800,
				'display' => __('Weekly', self::$text_domain),
			);
		}

		if(empty($schedules['monthly'])) {
			// Adds "monthly" to the existing schedules
			$schedules['monthly'] = array(
				'interval' => 2592000,
				'display' => __('Monthly (every 30 days)', self::$text_domain),
			);
		}
		return $schedules;
	}

	/**
	 * Registers the script and style files required in the backend (even outside
	 * of plugin's pages).
	 *
	 * @since 1.6.1.150728
	 */
	protected function register_common_admin_scripts() {
		// Scripts
		wp_register_script(self::$plugin_slug . '-admin-common',
											 $this->url('plugin') . '/js/admin/admin-common.js',
											 array('jquery'),
											 self::$version,
											 true);
		wp_enqueue_script(static::$plugin_slug . '-admin-common');

		// Styles
		wp_register_style(self::$plugin_slug . '-admin',
											$this->url('plugin') . '/design/css/admin.css',
											array(),
											self::$version,
											'all');
		// Styles - Enqueue styles required for plugin Admin page
		wp_enqueue_style(static::$plugin_slug . '-admin');

		do_action('wc_aelia_afc_load_admin_scripts');

		$this->localize_admin_scripts();
	}

	/**
	 * Loads the settings that will be used by the admin scripts.
	 *
	 * @since 1.9.4.170410
	 */
	protected function localize_admin_scripts() {
		// Prepare parameters for common admin scripts
		$admin_scripts_params = array(
			'ajax_action' => $this->ajax_action(),
			'ajax_url' => admin_url('admin-ajax.php', 'relative'),
			'home_url' => home_url(),
			'wp_nonce' => wp_create_nonce($this->ajax_nonce_id()),
		);

		$admin_scripts_params = apply_filters('wc_aelia_afc_admin_script_params', $admin_scripts_params);

		wp_localize_script(static::$plugin_slug . '-admin-common',
											 'aelia_afc_admin_params',
											 $admin_scripts_params);
	}

	/**
	 * Loads Styles and JavaScript for the frontend. Extend as needed in
	 * descendant classes.
	 */
	public function load_frontend_scripts() {
		// JavaScript
		wp_enqueue_script(static::$plugin_slug . '-frontend');
	}

	/**
	 * Sets the Cron schedules required by the plugin.
	 *
	 * @since 1.6.0.150724
	 */
	protected function set_cron_schedules() {
		
		if(!wp_get_schedule('aelia_afc_geoip_updater')) {
			wp_clear_scheduled_hook('aelia_afc_geoip_updater');
			wp_schedule_event(time(), 'weekly', 'aelia_afc_geoip_updater');
		}

		// @since 2.6.0.241007
		if(!empty(apply_filters('wc_aelia_geoip_plugins', [])) || apply_filters('wc_aelia_always_update_geoip_datbase', false)) {
			// If there are plugins that need the GeoIP database, schedule the automatic update of it
			add_action('aelia_afc_geoip_updater', function() {
				// Fetch the licence key for the MaxMind service
				$wc_maxmind_geolocation = new \WC_Integration_MaxMind_Geolocation();
				$maxmind_license_key = trim(wc_clean($wc_maxmind_geolocation->get_option('license_key')));

				// Run the update
				\Aelia\WC\IP2Location::update_database($maxmind_license_key);
			});
		}
		else {
			// If there aren't any plugins that need the GeoIP database, use the automatic update hook to delete it
			add_action('aelia_afc_geoip_updater', array('\Aelia\WC\IP2Location', 'delete_database'));
		}
		
	}

	/**
	 * Triggers actions when the admin section is initialised.
	 *
	 * @since 1.9.10.171201
	 */
	public function admin_init() {
		$this->show_admin_messages();
	}

	/**
	 * Shows messages to the site administrators.
	 *
	 * @since 1.9.10.171201
	 */
	public function show_admin_messages() {
	}

	/**
	 * Indicates if the plugin updaters should be initialised.
	 *
	 * @return bool
	 * @since 1.9.12.180104
	 */
	protected function should_initialize_updaters() {
		// Disable updaters if the global DISABLE_AFC_UPDATERS is set
		// @since 2.0.2.181203
		if(defined('DISABLE_AFC_UPDATERS') && DISABLE_AFC_UPDATERS) {
			return false;
		}

		// Always initialise the updaters when the WP CLI tool is used
		// @since 2.1.8.210518
		if(defined('WP_CLI') && WP_CLI){
			return true;
		}

		// If current user cannot manage the plugins, don't load the updaters
		if(!current_user_can('update_plugins')) {
			return false;
		}

		// If we are handling an Ajax call, and it's not a plugin update or an AFC
		// call, don't load the updaters
		if(self::doing_ajax() && (empty($_REQUEST['action']) || !in_array($_REQUEST['action'], array('update-plugin', 'wc_aelia_afc_ajax')))) {
			return false;
		}

		return true;
	}

	/**
	 * Initialises the updater classes, which will check for product updates.
	 *
	 * @since 1.7.0.150818
	 */
	public function initialize_updaters() {
		
		if(!$this->should_initialize_updaters()) {
			return;
		}
		$plugins_to_update = apply_filters('wc_aelia_afc_register_plugins_to_update', array(
			// Free plugins
			'free' => array(),
			// Free plugins (development versions)
			'free-dev' => array(),
			// Premium plugins
			'premium' => array(),
		));

		// Initialise the updater for both free and premium plugins
		foreach($plugins_to_update as $plugin_type => $plugin_list) {
			$updater = Updater::init_updater($plugin_type, $plugin_list);

			if($updater instanceof Updater) {
				$updater->check_for_updates();
			}
		}
		
	}

	/**
	 * Allows the plugin to register itself for automatic updates.
	 *
	 * @param array The array of the plugins to update, structured as follows:
	 * array(
	 *   'free' => <Array of free plugins>,
	 *   'free-dev' => <Array of free plugins (development versions)>,
	 *   'premium' => <Array of premium plugins, which require licence activation>,
	 * )
	 * @return array The array of plugins to update, with the details of this
	 * plugin added to it.
	 * @since 1.7.0.150818
	 */
	public function wc_aelia_afc_register_plugins_to_update(array $plugins_to_update) {
		// Set the following to "false" to stop using the development version of the
		// AFC
		$use_dev_updates = false;

		// If the "DEV" flag is enabled, use the updater for the development version
		// of the plugin
		if($use_dev_updates) {
			// Add this plugins to the list of the free plugins (development versions)
			// to update automatically
			$plugins_to_update['free-dev'][self::$plugin_slug] = $this;
		}
		else {
			// Add this plugins to the list of the free plugins to update automatically
			$plugins_to_update['free'][self::$plugin_slug] = $this;
		}

		return $plugins_to_update;
	}

	/**
	 * Setup function. Called when plugin is enabled.
	 *
	 * @since 1.6.0.150724
	 */
	public function setup() {
		// Keep track of the fact that we are in the setup phase
		$this->running_setup = true;

		// Register the deactivation hook
		register_deactivation_hook($this->main_plugin_file, array($GLOBALS['wc-aelia-foundation-classes'], 'deactivate'));
	}

	/**
	 * Performs cleanup operations when the plugin is uninstalled.
	 *
	 * @since 2.0.9.191108
	 */
	public function deactivate() {
		wp_clear_scheduled_hook('aelia_afc_geoip_updater');
	}

	/**
	 * Take care of anything that needs to be done as soon as WordPress finished loading.
	 *
	 * @since 2.6.6.250524
	 */
	public function wordpress_loaded() {
		parent::wordpress_loaded();

		// Register additional cron schedules.
		//
		// NOTE
		// Since WordPress 6.7, this must be done during the `init` event to prevent the conflict caused
		// by the Freemius initialisation logic.
		// @link https://bitbucket.org/businessdad/wc-aelia-foundation-classes/issues/28
		// @since 2.6.6.250524
		add_filter('cron_schedules', array($this, 'cron_schedules'));
	}

	/**
	 * Performs operations required on WooCommerce load.
	 */
	public function woocommerce_loaded() {
		if(!$this->running_setup && current_user_can('manage_woocommerce')) {

			
			// Initialise the geolocation database
			$aelia_geoip_plugins = apply_filters('wc_aelia_geoip_plugins', []);

			// Check if there are plugins that require the GeoIP database, or if the forced installation of the
			// database was requested
			if(!empty($aelia_geoip_plugins) || !empty($_REQUEST[Definitions::ARG_INSTALL_GEOIP_DB])) {
				$wc_maxmind_geolocation = new \WC_Integration_MaxMind_Geolocation();
				$maxmind_license_key = trim(wc_clean($wc_maxmind_geolocation->get_option('license_key')));

				// Only show the MaxMind licence notice when we're on Aelia settings page, or the WC settings page,
				// but not on the MaxMind licence management page
				$current_page = ($_GET['page'] ?? '');
				$should_show_maxmind_licence_notice = (strpos($current_page, 'aelia') !== false) || (($current_page === 'wc-settings') && (($_GET['tab'] ?? '') != 'integration'));

				if(!empty($maxmind_license_key)) {
					$this->running_setup = true;

					// If a valid MaxMind License key is present, try to install the GeoIP database
					IP2Location::install_database($maxmind_license_key);
				}
				else {
					// Warn the administrator if the MaxMind licence key is empty
					// @since 2.6.0.241007
					if($should_show_maxmind_licence_notice) {

						Messages::admin_message(
							wp_kses_post(implode(' ', [
								'<strong>',
								'💡',
								__('Please enter a MaxMind licence key to enable the Aelia geolocation features', Definitions::TEXT_DOMAIN),
								'</strong>',
								'<br />',
								__('The following plugins require the geolocation feature provided by the Aelia Foundations Classes:', Definitions::TEXT_DOMAIN),
								'<ol>',
								'<li>',
								implode('</li><li>', $aelia_geoip_plugins),
								'</li>',
								'</ol>',
								__('The licence key needed to download the geolocation database has not been configured.', Definitions::TEXT_DOMAIN),
								__('Due to that, the geolocation features will not be available and the affected plugins may not work correctly.', Definitions::TEXT_DOMAIN),
								sprintf(
									__('Please go to <a href="%1$s">WooCommerce > Settings > Integration > MaxMind Geolocation</a> and enter your licence key.', WC_AeliaFoundationClasses::$text_domain),
									admin_url('admin.php?page=wc-settings&tab=integration')
								),
								sprintf(
									__('If you do not have a MaxMind licence key yet, please refer to <a href="%1$s" target="_blank">the instructions in WooCommerce documentation</a> to learn how to get one free of charge.', WC_AeliaFoundationClasses::$text_domain),
									Definitions::URL_MAXMIND_LICENCE_INSTRUCTIONS
								),
								__('After doing that, the Aelia geolocation features will become available automatically.', WC_AeliaFoundationClasses::$text_domain),
							])),
							[
								'level' => E_USER_WARNING,
								'code' => Definitions::NOTICE_MAXMIND_GEOIP_LICENSE_KEY,
								'dismissable' => false,
								'permissions' => 'manage_woocommerce',
								'message_header' => __('Important', Definitions::TEXT_DOMAIN),
							]
						);
					}
				}
			}
			
		}

		// Load the components that perform operations in the background
		// @since 2.4.9.230616
		$this->init_background_components();
	}

	/**
	 * Performs actions when the user logs in.
	 *
	 * @param string user_login The user's login.
	 * @param object user A user object.
	 * @since 1.8.2.161216
	 */
	public function wp_login($user_login, $user) {
		// Sets the cookie that indicates that cart fragments should be refreshed.
		// We store the cookie path in the cookie, to make it easier to retrieve that
		// information via JavaScript
		Aelia_SessionManager::set_cookie(Definitions::SESSION_USER_LOGGED_IN, COOKIEPATH);
	}

	/**
	 * Indicates if debug mode is active.
	 *
	 * @return bool
	 * @since 1.9.4.170410
	 */
	public function debug_mode() {
		return $this->_settings_controller->debug_mode();
	}

	/**
	 * Returns a list of valid Ajax commands and the callback associated to each.
	 *
	 * @return array A list of command => callback pairs.
	 * @since 1.9.4.170410
	 */
	protected function get_valid_ajax_commands() {
		return apply_filters('wc_aelia_afc_ajax_callbacks', array(
			// Add the Ajax commands provided by the plugin, in
			// command => callable format
		));
	}

	/**
	 * Returns the directory in which the plugin is stored. Only the base name of
	 * the directory is returned (i.e. without path).
	 *
	 * @return string
	 * @since
	 */
	public function plugin_dir() {
		// If a 3rd party specified a directory for the AFC
		// plugin, use it
		// @since 2.0.2.181203
		if(defined('AFC_PLUGIN_DIR')) {
			$this->plugin_directory = AFC_PLUGIN_DIR;
		}

		return parent::plugin_dir();
	}
}
class_alias('\Aelia\WC\WC_AeliaFoundationClasses', 'WC_AeliaFoundationClasses');

// Instantiate plugin and add it to the set of globals
$GLOBALS[WC_AeliaFoundationClasses::$plugin_slug] = WC_AeliaFoundationClasses::factory();
