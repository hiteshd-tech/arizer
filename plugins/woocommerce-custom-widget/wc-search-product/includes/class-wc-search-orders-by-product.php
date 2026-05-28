<?php
final class WC_Search_Orders_By_Product {
	protected static $_instance = null;


	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct() {
		$this->define_constants();
		if ( $this->is_request( 'admin' ) ) {
			include_once WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_ABSPATH . 'includes/admin/class-wc-search-orders-by-product-admin.php';
		}
	}

	private function define_constants() {
		$this->define( 'WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_ABSPATH', dirname( WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_FILE ) . '/' );		
	}

	private function define( $name, $value ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	private function is_request( $type ) {
		switch ( $type ) {
			case 'admin':
				return is_admin();
			case 'ajax':
				return defined( 'DOING_AJAX' );
			case 'cron':
				return defined( 'DOING_CRON' );
			case 'frontend':
				return ( ! is_admin() || defined( 'DOING_AJAX' ) ) && ! defined( 'DOING_CRON' ) && ! defined( 'REST_REQUEST' );
		}
	}

	public function includes() {

		// Include admin class.
		// if ( $this->is_request( 'admin' ) ) {
		// 	include_once WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_ABSPATH . 'includes/admin/class-wc-search-orders-by-product-admin.php';
		// }

	}

}
