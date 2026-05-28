<?php
/*-----------------------------------------------------------
	Function for displau bundle products using shortcode
-----------------------------------------------------------*/
function wp_bundles_single_product_view( $atts ) {
	// global $comments_closed;
	// global $post;

	/*//
	if(!empty($atts['proids']))
	{
		$proArr = explode(',', $atts['proids']);
		$dynamicHtml = '<div class="top_section"><label>Bundle Options</label><select class="bundle_option_new">';
		foreach($proArr as $key=>$val)
		{
			$sel="";
			if($val == $atts['id'])
			{
				$sel="selected";
			}
			$product = wc_get_product( $val );
			$dynamicHtml .= '<option '.$sel.' value='.$val.'>'.$product->get_name().'</option>';
			
		}//End foreach
		$dynamicHtml .= '</select></div>';
		// echo $dynamicHtml;
	}
	//*/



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
	$single_product->is_single = false;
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
		<div class="single-product single-product-bundle" data-product-page-preselected-id="<?php echo esc_attr( $preselected_id ); ?>">
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		</div>
		<?php
	}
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
	return '<div class="woocommerce">' . ob_get_clean() . '</div><br style="clear:both;">';
}
add_shortcode('wp_bundles_single_product', 'wp_bundles_single_product_view');

function bundles_product_shortcode_callback( $atts ) {
	if(!empty($atts)) {
		$proArr = explode(',', $atts['id']);
		//
		if( !empty($proArr) )
		{
			$dynamicHtml = '<div class="top_bundle_section">';
			foreach($proArr as $key=>$val)
			{
				$sel="";
				if($key == 0)
				{
					$sel="checked";
				}
				$product = wc_get_product( $val );
				
				$dynamicHtml .= '<div class="bundle_name_option"><label for="bundle_'.$val.'">'.$product->get_name().'<input type="radio" '.$sel.' value='.$val.' id="bundle_'.$val.'" name="bundle_option" class="bundle_option_new" /><span class="checkmark"></span></label></div>';
				
			}//End foreach
			$dynamicHtml .= '</div>';
			echo $dynamicHtml;
		}
		//

		//
		foreach ($proArr as $key => $value) {
			# code...
			$product_title = get_the_title( $value );//Get product title
			$product_id = intval( $value );//Get product id
			$display = 'block';
			if( $key == count($proArr) -1 ) { $display = 'none'; }
			echo '<div class="bundle_product" id="single_line_product_view_'.$product_id.'" style="display:'.$display.';">'.do_shortcode('[wp_bundles_single_product id="'.$product_id.'" proIds="'.$atts['id'].'"]').'</div>';
		}
		//
	}
}
add_shortcode( 'bundles_product', 'bundles_product_shortcode_callback' );

function bundle_sub_product_shortcode_callback( $atts ) {
	global $comments_closed;
	global $post;
	$old_post = $post;
	$bundleTitle = $atts["title"];
	ob_start();
	$proArr = explode(',',$atts["id"]);
	if(!empty($proArr)) {
		if( !$comments_closed ){ add_filter( "comments_open", "close_comments" ); }
		foreach($proArr as $k=>$v)
		{
			$product_id = (int)$v;
			$type='';
			$_product='';
			$post = get_post( $product_id );
			setup_postdata( $post );
			$_product = wc_get_product( $product_id ); ?>
			<div class="woocommerce single-line-product" id="single_line_product_view_<?php echo $product_id;?>" style="display:<?=($k>0)?'none':'';?>">
				<?php echo $bundleTitle; ?>
				<div class="top_section"><label>Bundle Options</label><?php echo do_shortcode('[bundle_product_drop_down proarr='.implode(',',$proArr).']'); ?></div>
				<p class="price"><?php echo $_product->get_price_html(); ?></p>
				<a href='javascript:;' class='viewSubBundleProductModal' data-id="<?php echo $product_id; ?>">Add to cart</a>
				<div id="modal_bundle_product_<?php echo $product_id;?>" style="display:none;" aria-hidden="true">
			    	<div class="modal-dialog">
			      		<div class="modal-content">
			        		<div class="modal-header">
			          			<h4 class="modal-title" id="modalTitle"><?php echo $bundleTitle;?></h4>
			        		</div>
			        		<div class="modal-body" id="modalBody"><?php do_action( 'woocommerce_single_product_summary' ); ?></div>
			      		</div>
			    	</div>
			  	</div>
		  	</div>
		<?php wp_reset_postdata();
		}//End foreach
	}//End if
}//End function
//add_shortcode( 'bundles_sub_product', 'bundle_sub_product_shortcode_callback' );

//add_shortcode( 'bundle_product_drop_down', 'callback_bundle_product_drop_down');
function callback_bundle_product_drop_down( $atts ) {
	$proArr = explode(',',$atts['proarr']);
	$dynamicHtml = '<select class="bundle_option">';
	foreach($proArr as $key=>$val)
	{
		$sel="";
		if($key == 0)
		{
			$sel="selected";
		}
		$product = wc_get_product( $val );
		$dynamicHtml .= '<option '.$sel.' value='.$val.'>'.$product->get_name().'</option>';
		// $dynamicHtmlModal .= '<option '.$sel.' value='.$val.'>'.$product->get_name().'</option>';
	}//End foreach
	$dynamicHtml .= '</select>';
	echo $dynamicHtml;
}