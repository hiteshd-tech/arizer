<?php
/*
* Display bundle products using shortcode
*/
add_shortcode( 'bundles_sub_product', 'bundle_sub_product_shortcode_callback' );
function bundle_sub_product_shortcode_callback( $atts ) {
	global $comments_closed;
	global $post;
	$old_post = $post;
	$bundleTitle = $atts["title"];
	ob_start();
	$proArr = explode(',',$atts["id"]);
	$dynamicHtml='';
	$dynamicHtmlModal='';
	if( isset( $_GET["action"] ) && $_GET["action"] == "cs_render_element" ) return sprintf("[product_variables id=%d]",$product_id);

	if(!empty($proArr))
	{
		if(count($proArr)>1)
		{
			$dynamicHtml = '<div class="top_section"><label>Bundle Options</label><select class="bundle_option">';
			$dynamicHtmlModal = '<select class="bundle_option_modal">';
			//$dynamicHtml .= '<option>Select Option</option>';
			foreach($proArr as $key=>$val)
			{
				$sel="";
				if($key == 0)
				{
					$sel="selected";
				}
				$product = wc_get_product( $val );
				if( $product ) {
					$dynamicHtml .= '<option '.$sel.' value='.$val.'>'.$product->get_name().'</option>';
					$dynamicHtmlModal .= '<option '.$sel.' value='.$val.'>'.$product->get_name().'</option>';
				}
				
			}//End foreach
			$dynamicHtml .= '</select></div>';
			$dynamicHtmlModal .= '</select>';
			// echo $dynamicHtml;
		}
		echo '<div class="common_main_div fixedElement">';

		// if( !$comments_closed ){ add_filter( "comments_open", "close_comments" ); }

		foreach($proArr as $k=>$v)
		{
			$product_id = $v;
			$type='';
			$product='';
			$post = get_post( $product_id );
			setup_postdata( $post );
			$product = wc_get_product( $product_id );
			if( $product ) { ?>
			
			<div class="woocommerce single-line-product" id="single_line_product_view_<?php echo $product_id;?>" style="display:<?=($k > 0)?'none':'';?>" >
				<!-- <div class="expand-button-wc close-wc"><i class="x-icon x-icon-toggle-down" data-x-icon="" aria-hidden="true"></i></div> -->
				<span class="expand-button close_cart_mobile" style="display:none;"><i class="fas fa-caret-down"></i></span>
				<div id="product-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="summary1 entry-summary1 bundles_oneline" id="bundles_oneline_<?php echo $product_id;?>">
						<!-- <h1 class="product_title entry-title"><?php //echo $bundleTitle; ?><p class="price starting_from"><?php //echo $product->get_price_html(); ?></p></h1> -->
						<h2 class="product_title entry-title"><?php echo $bundleTitle; ?><p class="price starting_from"><?php echo $product->get_price_html(); ?></p></h2>
						<div class="popup_mobile_add_to_cart">
							<?php echo $dynamicHtml; ?>
							<p class="price"><?php echo $product->get_price_html(); ?></p>
							<!--<a href='javascript:;' class='viewSubBundleProductModal2' id="add_to_Cat_btn_<?php echo $product_id; ?>" data_pro_id="<?php echo $product_id; ?>"><i class="x-icon x-icon-shopping-cart" data-x-icon="" aria-hidden="true"></i> Add to cart</a>-->
							<?php do_action( 'woocommerce_' . $product->get_type() . '_add_to_cart' ); ?>
						</div>
						<span class="expand-button open_cart_mobile"><i class="fas fa-shopping-cart"></i></span>
						<!-- <div class="expand-button-wc open-wc"><i class="x-icon x-icon-shopping-cart" data-x-icon="" aria-hidden="true"></i> <span>Add to Cart</span></div> -->
						
						<div class="remodal2 remodal3_<?php echo $product_id; ?> remodal-is-initialized remodal-is-closed" data-remodal-id="modal2_<?php echo $product_id; ?>" id="modal2" role="dialog" tabindex="-1">
							<div id="wcqv_contend2" class="wcqv_contend2_<?php echo $product_id;?> scrollbar_div" style="display: none;">
						  	<button data-remodal-action="close" class="remodal-close" aria-label="Close"></button>
								<div class="scrollable">
								<?php do_action( 'wcqv_show_product_images' ); ?>
								   	<div class="popup-top-section">
										<h1 class="product_title entry-title"><?php echo $product->get_name(); ?></h1>
							  			<div class="price">
							  				<?php echo $product->get_price_html(); ?>
							  			</div>
							  			<?php if(count($proArr)>1) { ?>
							  			<label class="popup_bundle_option">Bundle Options <?php echo $dynamicHtmlModal; ?></label>
							  			<?php } ?>
							  			<?php add_action( 'woocommerce_before_bundled_items', 'add_content_after_addtocart_button_func' ); ?>
						  			</div>
									<div class="pro_summary"><?php wc_get_template_part( 'content', 'single-product' ); ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		<?php
			}//End if
			wp_reset_postdata();
		}//End foreach
			$post = $old_post;
		echo '</div>';
		// echo $headerDiv;
	}//End if
	return ob_get_clean();
}

function add_content_after_addtocart_button_func($product) {
	echo '<div class="popup_cart_button">';
	do_action( 'woocommerce_bundles_add_to_cart_button', $product );
	echo '</div>';
}
?>