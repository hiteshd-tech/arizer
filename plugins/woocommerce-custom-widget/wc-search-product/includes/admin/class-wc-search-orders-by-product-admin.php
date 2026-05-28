<?php
defined( 'ABSPATH' ) || exit;

class Woocommerce_Order_Search_By_Product {

	public function __construct() {
		add_action( 'restrict_manage_posts', array( &$this, 'products_search_dropdown_fun' ) );
		add_filter( 'request', array( &$this, 'wc_admin_filter_orders_data' ), PHP_INT_MAX );
	}

	public function products_search_dropdown_fun() {
		global $WC_Search_Orders_By_Product;

		$product_name = '';
		$product_id = '';
		if ( ! empty( $_GET['product_id'] ) ) {
			$product_id = absint( $_GET['product_id'] );
			$product = wc_get_product( $product_id );
			if ( $product ) {
				$product_name = $product->get_title();
			}
		}
		?>
		<select class="wc-product-search" id="product_id" name="product_id" data-placeholder="<?php esc_attr_e( 'Search for a product&hellip;', $WC_Search_Orders_By_Product->text_domain ); ?>" data-allow_clear="true">
			<option value="<?php echo esc_attr( $product_id ); ?>" selected="selected"><?php echo htmlspecialchars( wp_kses_post( $product_name ) );?><option>
		</select>
		<?php
	}

	private static function get_order_ids() {
		$default_order_statuses = array_keys( (array) wc_get_order_statuses() );

		$query_args = array(
			'fields'         => 'ids',
			'post_type'      => 'shop_order',
			'post_status'    => $default_order_statuses,
			'posts_per_page' => -1,
		);

		$order_query = new WP_Query( $query_args );
		$order_ids   = $order_query->posts;

		return $order_ids;
	}

	private static function get_sanitized_id_list( $ids ) {
		return implode( ',', array_map( 'absint', is_string( $ids ) ? explode( ',', $ids ) : $ids ) );
	}

	private static function filter_wc_admin_orders_of_products( $order_ids, $product_ids ) {
		global $wpdb;
		$order_id_list   = self::get_sanitized_id_list( $order_ids );
		$product_id_list = self::get_sanitized_id_list( $product_ids );

		return $wpdb->get_col(
			"SELECT DISTINCT order_id
			FROM {$wpdb->prefix}woocommerce_order_items items
			LEFT JOIN {$wpdb->prefix}woocommerce_order_itemmeta im ON items.order_item_id = im.order_item_id
			WHERE items.order_id IN ( {$order_id_list} )
			AND items.order_item_type = 'line_item'
			AND im.meta_key IN ( '_product_id', '_variation_id' )
			AND im.meta_value IN ( {$product_id_list} )
		"
		);
	}

	public function wc_admin_filter_orders_data( $query_vars ) {
		global $typenow;
		if ( in_array( $typenow, wc_get_order_types( 'order-meta-boxes' ), true ) ) {
			$order_ids = self::get_order_ids();
			
			if ( ! empty( $order_ids ) && ! empty( $_GET['product_id'] ) ) {
				$order_ids = self::filter_wc_admin_orders_of_products( $order_ids, $_GET['product_id'] );
			}
			if ( empty( $order_ids ) ) {
				$query_vars['post__in'] = array( 0 );
			} else {
				$final_order_ids = array_unique( $order_ids );
				$query_vars['post__in'] = $final_order_ids;
			}
		}
		return $query_vars;
	}
}
new Woocommerce_Order_Search_By_Product();
