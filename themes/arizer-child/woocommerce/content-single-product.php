<?php
/**
* The template for displaying product content in the single-product.php template
*
* This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
*
* HOWEVER, on occasion WooCommerce will need to update template files and you
* (the theme developer) will need to copy the new files to your theme to
* maintain compatibility. We try to do this as little as possible, but it does
* happen. When this occurs the version of the template file will be bumped and
* the readme will list any important changes.
*
* @see     https://docs.woocommerce.com/document/template-structure/
* @package WooCommerce\Templates
* @version 3.6.0
*/

defined( 'ABSPATH' ) || exit;

global $product;

/**
* Hook: woocommerce_before_single_product.
*
* @hooked woocommerce_output_all_notices - 10
*/
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
<!-- Gift Card Start -->
<?php
	global $product;
	if ( $product->get_type() == 'wgm_gift_card' ) : ?>
		
		<section id="gift_card_banner" class="gift_card_banner">
			<div class="giftcard_loader" style="display:none;">
				<img src="<?php echo get_stylesheet_directory_uri().'/images/preloader.svg'?>">
			</div>
			<div class="gift_card_img_wrap">
				<?php $site_id = get_current_blog_id();
    			if ($site_id==1) {?>
				<img src="<?php echo get_the_post_thumbnail_url( '20210520204', 'full' ); ?>" class="tpl_featured_img"> 
				<!-- "Replace '20210520204' with another gift card template, current one is better by design -->
				<?php } elseif ($site_id==2) {?>
					<img src="<?php echo get_the_post_thumbnail_url( '20210157965', 'full' ); ?>" class="tpl_featured_img"> 
				<?php } elseif ($site_id==8) {?>
					<img src="<?php echo get_the_post_thumbnail_url( '20220678254', 'full' ); ?>" class="tpl_featured_img"> 
				<?php } else {?>
					<img src="<?php echo get_the_post_thumbnail_url( '20211040649', 'full' ); ?>" class="tpl_featured_img"> 
				<?php } ?>
			</div>
			<div class="gift_card_from_name">
				<p></p>
			</div>
			<div class="gift_card_to_name">
				<input type="hidden" name="hidden_to_name" class="hidden_to_name" value="">
				<p></p>
			</div>

			<div class="gift_card_message">
				<p></p>
			</div>
		</section>
	<?php endif; ?>
	<!-- Gift Card end -->
<?php 
	if(is_single()){
		/**
		* Hook: woocommerce_before_single_product_summary.
		*
		* @hooked woocommerce_show_product_sale_flash - 10
		* @hooked woocommerce_show_product_images - 20
		*/
		$pro_id = $product->get_id();;
		$desktop_img = get_post_meta($pro_id, '_desktop_top_banner_img', true);
		$mobile_img = get_post_meta($pro_id, '_mobile_top_banner_img', true);
		if(!empty($desktop_img) || !empty($desktop_img)){
			echo "<div class='banner_top_image_section'>";
				if($desktop_img){
					echo "<div class='desktop_top_banner_img'><img src='".$desktop_img."'></div>";
				} if($mobile_img){
					echo "<div class='mobile_top_banner_img'><img src='".$mobile_img."'></div>";
				}
			echo "</div>";
		}
		
		echo "<div id='main_product_section'>";
		do_action( 'woocommerce_before_single_product_summary' ); 
		echo "</div>";
		?>
		
		<div class="summary entry-summary">
			<?php
			/**
			* Hook: woocommerce_single_product_summary.
			*
			* @hooked woocommerce_template_single_title - 5
			* @hooked woocommerce_template_single_rating - 10
			* @hooked woocommerce_template_single_price - 10
			* @hooked woocommerce_template_single_excerpt - 20
			* @hooked woocommerce_template_single_add_to_cart - 30
			* @hooked woocommerce_template_single_meta - 40
			* @hooked woocommerce_template_single_sharing - 50
			* @hooked WC_Structured_Data::generate_product_data() - 60
			*/
			do_action( 'woocommerce_single_product_summary' );
			?>
		</div>
	
		<?php
		/**
		* Hook: woocommerce_after_single_product_summary.
		*
		* @hooked woocommerce_output_product_data_tabs - 10
		* @hooked woocommerce_upsell_display - 15
		* @hooked woocommerce_output_related_products - 20
		*/
		
		do_action( 'woocommerce_after_single_product_summary' );
	} else { ?>
		<div class="product-image-content-wrapper accessory-pro">
			<div class="product-image-wrapper">
				<?php global $product;
				$product_id = $product->get_id();
				woocommerce_show_product_images();
				$image = wp_get_attachment_image_src( get_post_thumbnail_id( $product_id ), 'single-post-thumbnail' );?>
               
				
			</div> 
			<?php global $product;
				if($product->get_type() == "variable")
				{ 
					$min_prices = array( $product->get_variation_price( 'min', true ), $product->get_variation_price( 'max', true ) );
					$max_prices = array( $product->get_variation_price( 'max', true ), $product->get_variation_price( 'min', true ) );
					
					if($min_prices[0] == $max_prices[0])
					{
						$loop_class= "variabl_price ";
					} else {
						$loop_class= "variabl_price remove_price_range";
					}
					
				} else {
					$loop_class= "simple_price"; 
				}
			?>
			<div class="summary entry-summary accessory-page <?php echo $loop_class;?>">
				<div class="accessory-title-price-detail">
					<?php
						woocommerce_template_single_title();
						woocommerce_template_single_price();
						?>
				</div>
					<?php
						if($product->get_type() != "variable"){
							woocommerce_template_single_excerpt();
						}
						woocommerce_template_single_meta();
					?>
			</div>
		</div>
		<div class="product-add-to-cart-wrapper">
			<?php woocommerce_template_single_add_to_cart(); ?>
		</div>
	<?php } ?>
</div>
	
<?php do_action( 'woocommerce_after_single_product' ); ?>
<script>
	jQuery( document ).ready(function() {
		jQuery(".product_meta .tagged_as a").removeAttr("href");
		jQuery('.tagged_as > a').replaceWith(function() {
			return jQuery('<span/>', {
				html: this.innerHTML
			});
		});
	});
	</script>