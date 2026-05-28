<?php
/*-----------------------------------------------------------
	Function for displau bundle products using shortcode
-----------------------------------------------------------*/

function get_arizer_product_shortcode_callback( $atts ) {
	global $comments_closed;
	global $post;
	$args = array(
		'posts_per_page'      => 1,
		'post_type'           => 'product',
		'post_status'         => ( ! empty( $atts['status'] ) ) ? $atts['status'] : 'publish',
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => 1,
	);
	if ( isset( $atts['sku'] ) ) {
		$args['meta_query'][] = array(
			'key'     => '_sku',
			'value'   => sanitize_text_field( $atts['sku'] ),
			'compare' => '=',
		);

		$args['post_type'] = array( 'product', 'product_variation' );
	}
	if ( isset( $atts['id'] ) ) {
		$args['p'] = absint( $atts['id'] );
	}
	
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	add_filter('woocommerce_product_related_posts_query', '__return_empty_array', 100);

	// Don't render titles if desired.
	if ( isset( $atts['show_title'] ) && ! $atts['show_title'] ) {
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	}
	// Change form action to avoid redirect.
	add_filter( 'woocommerce_add_to_cart_form_action', '__return_empty_string' );

	$single_product = new WP_Query( $args );

	$preselected_id = '0';

	// Check if sku is a variation.
	if ( isset( $atts['sku'] ) && $single_product->have_posts() && 'product_variation' === $single_product->post->post_type ) {

		$variation  = new WC_Product_Variation( $single_product->post->ID );
		$attributes = $variation->get_attributes();

		// Set preselected id to be used by JS to provide context.
		$preselected_id = $single_product->post->ID;

		// Get the parent product object.
		$args = array(
			'posts_per_page'      => 1,
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => 1,
			'p'                   => $single_product->post->post_parent,
		);

		$single_product = new WP_Query( $args );
		?>
		<script type="text/javascript">
			jQuery( document ).ready( function( $ ) {
				var $variations_form = $( '[data-product-page-preselected-id="<?php echo esc_attr( $preselected_id ); ?>"]' ).find( 'form.variations_form' );

				<?php foreach ( $attributes as $attr => $value ) { ?>
					$variations_form.find( 'select[name="<?php echo esc_attr( $attr ); ?>"]' ).val( '<?php echo esc_js( $value ); ?>' );
				<?php } ?>
			});
		</script>
	<?php
	}
	// For "is_single" to always make load comments_template() for reviews.
	$single_product->is_single = true;

	ob_start();

	global $wp_query;

	// Backup query object so following loops think this is a product page.
	$previous_wp_query = $wp_query;
	// @codingStandardsIgnoreStart
	$wp_query          = $single_product;
	// @codingStandardsIgnoreEnd

	wp_enqueue_script( 'wc-single-product' );

	while ( $single_product->have_posts() ) {
		$single_product->the_post()
		?>
		<div class="single-product" data-product-page-preselected-id="<?php echo esc_attr( $preselected_id ); ?>">
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		</div>
		<?php
	} ?>
		<?php /*
	<div class="remodal2" style="clear:both; float:left; display:none;">
		$product_id = absint($atts['id']);
		$post = get_post( $product_id );
		setup_postdata( $post );
		$product = wc_get_product( $product_id );
		do_action( 'woocommerce_single_product_summary' );
	</div>
		*/?>
	<?php
	global $product;
	echo '<div class="product_title_mobile">'.$product->get_name().$product->get_price_html().'<span class="open_cart_mobile"><i class="fas fa-shopping-cart"></i></span></div>';
		echo '<div class="fixedElement"><span class="close_cart_mobile"><i class="fas fa-caret-down"></i></span>';
        echo '<div class="cart_full_section">';
    		echo '<div class="product_title">'.$product->get_name().'</div>';
    		echo $product->get_price_html();
    	    if ( ! $product->is_type( 'variable' ) ) {
    	        // woocommerce_template_loop_add_to_cart();
    	        // return;
    	    }
            woocommerce_template_single_add_to_cart();
        echo '</div></div>';
        
	// Restore $previous_wp_query and reset post data.
	// @codingStandardsIgnoreStart
	$wp_query = $previous_wp_query;
	// @codingStandardsIgnoreEnd
	wp_reset_postdata();

	// Re-enable titles if they were removed.
	if ( isset( $atts['show_title'] ) && ! $atts['show_title'] ) {
		add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	}
	remove_filter( 'woocommerce_add_to_cart_form_action', '__return_empty_string' );
	return  '<div class="woocommerce">' . ob_get_clean() . '</div><br>';?>
	<?php
}//End function
add_shortcode( 'get_arizer_product', 'get_arizer_product_shortcode_callback' );