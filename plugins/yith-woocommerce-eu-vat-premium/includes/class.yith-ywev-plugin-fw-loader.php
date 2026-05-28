<?php // phpcs:ignore WordPress.NamingConventions
/**
 * YITH_YWEV_Plugin_FW_Loader Class
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'YITH_YWEV_Plugin_FW_Loader' ) ) {

	/**
	 * Load YITH plugin framework related functionalities
	 *
	 * @class   YITH_YWEV_Plugin_FW_Loader
	 * @package Yithemes
	 * @since   1.0.0
	 */
	class YITH_YWEV_Plugin_FW_Loader {

		/**
		 * Panel
		 *
		 * @var $panel Panel Object.
		 */
		protected $panel;

		/**
		 * Premium
		 *
		 * @var $premium string Premium tab template file name
		 */
		protected $premium = 'premium.php';

		/**
		 * Premium_landing
		 *
		 * @var string Premium version landing link
		 */
		protected $premium_landing = 'https://yithemes.com/themes/plugins/yith-woocommerce-eu-vat/';

		/**
		 * Official_documentation
		 *
		 * @var string Plugin official documentation
		 */
		protected $official_documentation = 'https://docs.yithemes.com/yith-woocommerce-eu-vat/';

		/**
		 * Premium_live
		 *
		 * @var string Official plugin landing page
		 */
		protected $premium_live = 'https://plugins.yithemes.com/yith-woocommerce-eu-vat/';

		/**
		 * Support
		 *
		 * @var string Official plugin support page
		 */
		protected $support = 'https://yithemes.com/my-account/support/dashboard/';

		/**
		 * Panel_page
		 *
		 * @var string Plugin panel page
		 */
		protected $panel_page = 'yith_woocommerce_eu_vat';

		/**
		 * Single instance of the class
		 *
		 * @var instance
		 * @since 1.0.0
		 */
		protected static $instance;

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
		 * __construct
		 *
		 * @return void
		 */
		public function __construct() {
			/**
			 * Register actions and filters to be used for creating an entry on YIT Plugin menu
			 */
			add_action( 'admin_init', array( $this, 'register_pointer' ) );

			// Add stylesheets and scripts files.
			add_action( 'admin_menu', array( $this, 'register_panel' ), 5 );

			/**
			 * Register plugin to licence/update system.
			 */
			$this->licence_activation();

		}

		/**
		 * Retrieve the admin panel tabs.
		 *
		 * @return array
		 */
		protected function get_admin_panel_tabs(): array {
			return apply_filters(
				'yith_ywev_admin_panel_tabs',
				array(
					'settings'  => array(
						'title' => _x( 'Settings', 'Settings tab name', 'yith-woocommerce-eu-vat' ),
						'icon'  => 'settings',
						'description' => __( 'Set the general options for the plugin behavior.', 'yith-woocommerce-eu-vat' ),
					),
					'tax'  => array(
						'title' => _x( 'Tax', 'Tax tab name', 'yith-woocommerce-eu-vat' ),
						'icon'  => '<svg data-slot="icon" aria-hidden="true" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
  <path d="m9 14.25 6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185ZM9.75 9h.008v.008H9.75V9Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm4.125 4.5h.008v.008h-.008V13.5Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>',
						'description' => __( 'Manage the taxes required by the plugin.', 'yith-woocommerce-eu-vat' ),
					),
					'modules'   => array(
						'title'       => _x( 'Modules', 'Modules tab name', 'yith-woocommerce-eu-vat' ),
						'description' => __( 'Enable the following modules to unlock additional features in the plugin.', 'yith-woocommerce-eu-vat' ),
						'icon'        => 'add-ons',
					),
				)
			);

		}

		/**
		 * Add a panel under YITH Plugins tab
		 *
		 * @return   void
		 * @since    1.0
		 * @use      /Yit_Plugin_Panel class
		 * @see      plugin-fw/lib/yit-plugin-panel.php
		 */
		public function register_panel() {

			if ( ! empty( $this->panel ) ) {
				return;
			}

			$admin_tabs = $this->get_admin_panel_tabs();

			if ( yith_ywev_is_module_active( 'oss' ) ){
				$admin_tabs['oss'] = array(
					'title'       => _x( 'OSS', 'Tab title in plugin panel', 'yith-woocommerce-eu-vat' ),
					'description' => __( 'Configure the OSS module.', 'yith-woocommerce-eu-vat' ),
					'icon'        => '<svg data-slot="icon" aria-hidden="true" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
  <path d="m20.893 13.393-1.135-1.135a2.252 2.252 0 0 1-.421-.585l-1.08-2.16a.414.414 0 0 0-.663-.107.827.827 0 0 1-.812.21l-1.273-.363a.89.89 0 0 0-.738 1.595l.587.39c.59.395.674 1.23.172 1.732l-.2.2c-.212.212-.33.498-.33.796v.41c0 .409-.11.809-.32 1.158l-1.315 2.191a2.11 2.11 0 0 1-1.81 1.025 1.055 1.055 0 0 1-1.055-1.055v-1.172c0-.92-.56-1.747-1.414-2.089l-.655-.261a2.25 2.25 0 0 1-1.383-2.46l.007-.042a2.25 2.25 0 0 1 .29-.787l.09-.15a2.25 2.25 0 0 1 2.37-1.048l1.178.236a1.125 1.125 0 0 0 1.302-.795l.208-.73a1.125 1.125 0 0 0-.578-1.315l-.665-.332-.091.091a2.25 2.25 0 0 1-1.591.659h-.18c-.249 0-.487.1-.662.274a.931.931 0 0 1-1.458-1.137l1.411-2.353a2.25 2.25 0 0 0 .286-.76m11.928 9.869A9 9 0 0 0 8.965 3.525m11.928 9.868A9 9 0 1 1 8.965 3.525" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>',
				);
			}

			if ( yith_ywev_is_module_active( 'ioss' ) ){
				$admin_tabs['ioss'] = array(
					'title'       => _x( 'IOSS', 'Tab title in plugin panel', 'yith-woocommerce-eu-vat' ),
					'description' => __( 'Configure the IOSS module.', 'yith-woocommerce-eu-vat' ),
					'icon'        => '<svg data-slot="icon" aria-hidden="true" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
  <path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>',
				);
			}

			$args = array(
				'ui_version'         => 2,
				'create_menu_page' => true,
				'parent_slug'      => '',
				'page_title'       => 'YITH WooCommerce EU VAT, OSS & IOSS',
				'menu_title'       => 'EU VAT, OSS & IOSS',
				'capability'       => 'manage_options',
				'parent'           => '',
				'parent_page'      => 'yit_plugin_panel',
				'page'             => $this->panel_page,
				'admin-tabs'       => $admin_tabs,
				'class'            => yith_set_wrapper_class(),
				'options-path'     => YITH_YWEV_DIR . '/plugin-options',
				'plugin_slug'      => YITH_YWEV_SLUG,
				'is_premium'       => defined( 'YITH_YWEV_PREMIUM' ),
				'help_tab'         => array(
					'hc_url' => 'https://support.yithemes.com/hc/en-us/categories/360003468717-YITH-WOOCOMMERCE-EU-VAT',
				),
				'your_store_tools' => $this->get_store_tools_tab(),
				'welcome_modals' => $this->get_welcome_modals(),
			);

			/* === Fixed: not updated theme  === */
			if ( ! class_exists( 'YIT_Plugin_Panel_WooCommerce' ) ) {

				require_once 'plugin-fw/lib/yit-plugin-panel-wc.php';
			}

			$this->panel = new YIT_Plugin_Panel_WooCommerce( $args );

			/** Add custom types actions and filters */
			YITH_YWEV_Custom_Types::get_instance();
		}

		/**
		 * Retrieve the store tools tab content.
		 *
		 * @return array
		 */
		protected function get_store_tools_tab(): array {
			return array(
				'items' => array(
					'wishlist'             => array(
						'name'           => 'Wishlist',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/wishlist.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-wishlist/',
						'description'    => _x(
							'Allow your customers to create lists of products they want and share them with family and friends.',
							'[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Wishlist',
							'yith-woocommerce-eu-vat'
						),
						'is_active'      => defined( 'YITH_WCWL_PREMIUM' ),
						'is_recommended' => true,
					),
					'gift-cards'           => array(
						'name'           => 'Gift Cards',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/gift-cards.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-gift-cards/',
						'description'    => _x(
							'Sell gift cards in your shop to increase your earnings and attract new customers.',
							'[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Gift Cards',
							'yith-woocommerce-eu-vat'
						),
						'is_active'      => defined( 'YITH_YWGC_PREMIUM' ),
						'is_recommended' => true,
					),
					'ajax-product-filter'  => array(
						'name'           => 'Ajax Product Filter',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/ajax-product-filter.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-ajax-product-filter/',
						'description'    => _x(
							'Help your customers to easily find the products they are looking for and improve the user experience of your shop.',
							'[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Ajax Product Filter',
							'yith-woocommerce-eu-vat'
						),
						'is_active'      => defined( 'YITH_WCAN_PREMIUM' ),
						'is_recommended' => false,
					),
					'product-addons'       => array(
						'name'           => 'Product Add-Ons & Extra Options',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/product-add-ons.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-product-add-ons/',
						'description'    => _x(
							'Add paid or free advanced options to your product pages using fields like radio buttons, checkboxes, drop-downs, custom text inputs, and more.',
							'[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Product Add-Ons',
							'yith-woocommerce-eu-vat'
						),
						'is_active'      => defined( 'YITH_WAPO_PREMIUM' ),
						'is_recommended' => false,
					),
					'dynamic-pricing'      => array(
						'name'           => 'Dynamic Pricing and Discounts',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/dynamic-pricing-and-discounts.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-dynamic-pricing-and-discounts/',
						'description'    => _x(
							'Increase conversions through dynamic discounts and price rules, and build powerful and targeted offers.',
							'[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Dynamic Pricing and Discounts',
							'yith-woocommerce-eu-vat'
						),
						'is_active'      => defined( 'YITH_YWDPD_PREMIUM' ),
						'is_recommended' => false,
					),
					'customize-my-account' => array(
						'name'           => 'Customize My Account Page',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/customize-myaccount-page.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-customize-my-account-page/',
						'description'    => _x( 'Customize the My Account page of your customers by creating custom sections with promotions and ad-hoc content based on your needs.', '[YOUR STORE TOOLS TAB] Description for plugin YITH WooCommerce Customize My Account', 'yith-woocommerce-eu-vat' ),
						'is_active'      => defined( 'YITH_WCMAP_PREMIUM' ),
						'is_recommended' => false,
					),
					'points'               => array(
						'name'        => 'Points and Rewards',
						'icon_url'    => YITH_YWEV_URL . 'assets/images/plugins/points.svg',
						'url'         => '//yithemes.com/themes/plugins/yith-woocommerce-points-and-rewards/',
						'description' => __( 'Loyalize your customers with an effective points-based loyalty program and instant rewards.', 'yith-woocommerce-eu-vat' ),
						'is_active'   => defined( 'YITH_YWPAR_PREMIUM' ),
					),
					'ajax-search'          => array(
						'name'           => 'Ajax Search',
						'icon_url'       => YITH_YWEV_URL . 'assets/images/plugins/ajax-search.svg',
						'url'            => '//yithemes.com/themes/plugins/yith-woocommerce-ajax-search/',
						'description'    => __( 'Add an instant search form to your e-commerce shop and help your customers quickly find the products they want to buy.', 'yith-woocommerce-eu-vat' ),
						'is_active'      => defined( 'YITH_WCAS_PREMIUM' ),
						'is_recommended' => false,
					),
				),
			);
		}

		/**
		 * Retrieve the content for the welcome modals.
		 *
		 * @return array
		 */
		protected function get_welcome_modals(): array {
			return array(
				'show_in'  => 'panel',
				'on_close' => function () {
					update_option( 'yith-ywev-welcome-modal', 'no' );
				},
				'modals'   => array(
					'welcome' => array(
						'type'        => 'welcome',
						'description' => __( 'Charge the correct VAT for your B2C transactions, allow VAT exemption for orders placed by B2B customers, and enable the OSS procedure.', 'yith-woocommerce-eu-vat' ),
						'show'        => get_option( 'yith-ywev-welcome-modal', 'welcome' ) === 'welcome',
						'items'       => array(
							'documentation'  => array(
								'url' => $this->official_documentation,
							),
							'tax-settings' => array(
								'title'       => __( 'Make sure tax calculation is enabled in your shop', 'yith-woocommerce-eu-vat' ),
								'description' => __( 'In WooCommerce > Settings > General', 'yith-woocommerce-eu-vat' ),
							),
							'import-taxes' => array(
								'title'       => __( 'Import the tax rates with just one click', 'yith-woocommerce-eu-vat' ),
								'description' => __( 'and embark on this new adventure!', 'yith-woocommerce-eu-vat' ),
							),
						),
					),
				),
			);
		}

		/**
		 * Register_pointer
		 *
		 * @return void
		 */
		public function register_pointer() {
			if ( ! class_exists( 'YIT_Pointers' ) ) {
				include_once 'plugin-fw/lib/yit-pointers.php';
			}

			$premium_message = defined( 'YITH_YWEV_PREMIUM' )
				? ''
				: esc_html__( 'YITH WooCommerce EU VAT, OSS & IOSS is available in an outstanding PREMIUM version with many new options, discover it now.', 'yith-woocommerce-eu-vat' ) .
				' <a href="' . $this->premium_landing . '">' . esc_html__( 'Premium version', 'yith-woocommerce-eu-vat' ) . '</a>';

			$args[] = array(
				'screen_id'  => 'plugins',
				'pointer_id' => 'yith_woocommerce_eu-vat',
				'target'     => '#toplevel_page_yit_plugin_panel',
				'content'    => sprintf(
					'<h3>YITH WooCommerce EU VAT, OSS & IOSS</h3> <p> %s </p>',
					esc_html__( 'In the YITH tab, you can find the YITH WooCommerce EU VAT, OSS & IOSS options.<br> From this menu you can have access to all settings of the activated YITH plugins.', 'yith-woocommerce-eu-vat' ) . '<br>' . $premium_message
				),
				'position'   => array(
					'edge'  => 'left',
					'align' => 'center',
				),
				'init'       => defined( 'YITH_YWEV_PREMIUM' ) ?? YITH_YWEV_INIT,
			);

			YIT_Pointers()->register( $args );
		}

		/**
		 * Get the premium landing uri
		 *
		 * @since   1.0.0
		 * @return  string The premium landing link
		 */
		public function get_premium_landing_uri() {
			return defined( 'YITH_REFER_ID' ) ? $this->premium_landing . '?refer_id=' . YITH_REFER_ID : $this->premium_landing;
		}

		// Region    ****    licence related methods ****.

		/**
		 * Add actions to manage licence activation and updates
		 */
		public function licence_activation() {
			if ( ! defined( 'YITH_YWEV_PREMIUM' ) ) {
				return;
			}

			add_action( 'wp_loaded', array( $this, 'register_plugin_for_activation' ), 99 );
			add_action( 'wp_loaded', array( $this, 'register_plugin_for_updates' ), 99 );
		}

		/**
		 * Register plugins for activation tab
		 *
		 * @return void
		 * @since    2.0.0
		 */
		public function register_plugin_for_activation() {
			if ( ! class_exists( 'YIT_Plugin_Licence' ) ) {
				require_once YITH_YWEV_DIR . '/plugin-fw/licence/lib/yit-licence.php';
				require_once YITH_YWEV_DIR . '/plugin-fw/licence/lib/yit-plugin-licence.php';
			}
			YIT_Plugin_Licence()->register( YITH_YWEV_INIT, YITH_YWEV_SECRET_KEY, YITH_YWEV_SLUG );
		}

		/**
		 * Register plugins for update tab
		 *
		 * @return void
		 * @since    2.0.0
		 */
		public function register_plugin_for_updates() {
			if ( ! class_exists( 'YIT_Upgrade' ) ) {
				require_once 'plugin-fw/lib/yit-upgrade.php';
			}
			YIT_Upgrade()->register( YITH_YWEV_SLUG, YITH_YWEV_INIT );
		}
		// endregion.
	}
}

YITH_YWEV_Plugin_FW_Loader::get_instance();
