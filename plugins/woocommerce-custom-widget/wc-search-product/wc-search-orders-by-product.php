<?php
if ( ! defined( 'WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_FILE' ) ) {
	define( 'WC_SEARCH_ORDERS_BY_PRODUCT_PLUGIN_FILE', __FILE__ );
}

// Include the main WC_Search_Orders_By_Product class.
if ( ! class_exists( 'WC_Search_Orders_By_Product' ) ) {
	include_once dirname( __FILE__ ) . '/includes/class-wc-search-orders-by-product.php';
}

function wc_search_orders_by_product() {
	return WC_Search_Orders_By_Product::instance();
}

$GLOBALS['WC_Search_Orders_By_Product'] = wc_search_orders_by_product();
