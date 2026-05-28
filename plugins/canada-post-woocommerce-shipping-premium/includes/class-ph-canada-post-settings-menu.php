<?php

if (!defined('ABSPATH')) {
	exit;
}

class PH_Canada_Post_Settings_Menu {

	public static $ph_shedule_event_notice;

	/**
	 * Constructor
	**/
	public function __construct() {

		add_action( 'admin_menu', array($this, 'ph_canada_post_settings_menu') );
	}

	/**
	 * Canada post Menu
	**/
	public function ph_canada_post_settings_menu(){	

		// Add Menu Page for Settings
		add_menu_page(
			__('Canada Post', 'wf-shipping-canada-post'),
			__('Canada Post', 'wf-shipping-canada-post'),
			'manage_options',
			'ph_canada_post',
			array($this, 'ph_canada_post_settings'),
			plugin_dir_url(__DIR__) . 'resources/images/truck-icon.svg',
			56
		);

		add_submenu_page(
			'ph_canada_post',
			__('Settings', 'wf-shipping-canada-post'),
			__('Settings', 'wf-shipping-canada-post'),
			'manage_woocommerce',
			'ph_canada_post',
			array($this, 'ph_canada_post_settings')
		);

		$settings_helper = new PH_WC_CP_Settings_Helper();

		if ( !empty($settings_helper->settings['contract_number']) ) {

			add_submenu_page(
				'ph_canada_post',
				__('Manifest', 'wf-shipping-canada-post'),
				__('Manifest', 'wf-shipping-canada-post'),
				'manage_woocommerce',
				'ph_canada_post_manifest',
				array($this, 'ph_canada_post_manifest')
			);
		}

		add_submenu_page(
			'ph_canada_post',
			__('Advanced', 'wf-shipping-canada-post'),
			__('Advanced', 'wf-shipping-canada-post'),
			'manage_woocommerce',
			'ph-cleanup',
			array($this, 'ph_canada_post_clean_up')
		);
	}

	/**
	 * API Key Activation
	**/
	public function ph_canada_post_api_key_activation() {

		// Redirect to API Key Activation page
		wp_safe_redirect(admin_url('options-general.php?page=wc_am_client_canada_post_woocommerce_shipping_premium_dashboard'));
		exit;
	}

	/**
	 * Settings Screen Output
	**/
	public function ph_canada_post_settings() {

		// Redirect to Add Product page
		wp_safe_redirect(admin_url('admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post'));
		exit;
	}

	/**
	 * Manifest Screen Output
	**/
	public function ph_canada_post_manifest() {

		$tab = 'store_orders';

		if ( isset($_GET['tab']) && $_GET['tab'] == 'api_orders' ) {

			$tab = 'api_orders';
		}

		?><div class='ph_canada_post_manifest_dashboard'><?php

		printf( '<div class="wrap"><h3>%s</h3></div>', __( 'Manifest Dashboard', 'wf-shipping-canada-post' ) );
		printf( '<div class="wrap"><p>%s</p></div>', __( 'Print Settings for the WooCommerce Canada Post shipments', 'wf-shipping-canada-post' ) );

		?>
		<style type="text/css">
			
			.notice {
				display: none;
			}
		</style>

		<div class="wrap woocommerce">

			<div class="icon32" id="icon-woocommerce-importer"><br></div>

			<h2 class="nav-tab-wrapper woo-nav-tab-wrapper">

				<a href="<?php echo admin_url('admin.php?page=ph_canada_post_manifest&tab=store_orders') ?>" class="nav-tab <?php echo ($tab == 'store_orders') ? 'nav-tab-active' : ''; ?>">
					<?php _e('WooCommerce Orders', 'wf-shipping-canada-post'); ?>
				</a>

				<a href="<?php echo admin_url('admin.php?page=ph_canada_post_manifest&tab=api_orders') ?>" class="nav-tab <?php echo ($tab == 'api_orders') ? 'nav-tab-active' : ''; ?>">
					<?php _e('Canada Post Shipments', 'wf-shipping-canada-post'); ?>
				</a>
			</h2>

			<?php
			switch ($tab) {

				case "api_orders" :
				$this->load_api_manifest_settings();
				break;
				case "store_orders" :
				default :
				$this->load_store_manifest_settings();
				break;

			}
			?>
		</div>
		</div>
		<?php
	}

	/**
	 * Cleanup Screen Output
	**/
	public function ph_canada_post_clean_up() {

		include_once( 'cleanup/ph-canada-post-cleanup-html.php' );
	}

	/**
	 * Load Store Manifest Settings
	**/
	public function load_store_manifest_settings() {

		include_once( 'manifest/ph-canada-post-store-manifest.php' );
	}

	/**
	 * Load API Manifest Settings
	**/
	public function load_api_manifest_settings() {

		include_once( 'manifest/ph-canada-post-api-manifest.php' );
	}
}

new PH_Canada_Post_Settings_Menu();