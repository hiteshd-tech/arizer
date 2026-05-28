<?php
/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;
$class = "";
if($product->get_type() == "variable"){
	$class="variation_list";
} else {

}
?>
<?php if(!is_single()){?>
<div class="product_meta listing_page <?php echo $class;?>">
<?php } else { ?>
	<div class="product_meta">
<?php } ?>
	<?php do_action( 'woocommerce_product_meta_start' ); ?>

	<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>

		<!-- <span class="sku_wrapper"><?php esc_html_e( 'SKU:', 'woocommerce' ); ?> <span class="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A', 'woocommerce' ); ?></span></span> -->

	<?php endif; ?>

	<?php //echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?>

	<?php


	$product_id = get_the_ID();
	$ordered_tags = get_post_meta($product_id, '_custom_tag_order', true);

	if (!empty($ordered_tags)) {
		$tags = get_the_terms($product_id, 'product_tag');
		
		if (!is_wp_error($tags) && $tags) {
			// Reorder tags based on saved order
			$tag_map = [];
			foreach ($tags as $tag) {
					$tag_map[$tag->slug] = $tag;
			}
			$site_id = get_current_blog_id();
			if($site_id==8){
				global $sitepress;
				$current_language = $sitepress->get_current_language();
				if($current_language == 'fr'){
					echo '<span class="tagged_as"><h6 class="comp-tag">Compatibility</h6>';
				}
				elseif($current_language == 'de'){
					echo '<span class="tagged_as"><h6 class="comp-tag">Kompatibilität</h6>';
				}
				elseif($current_language == 'it'){
					echo '<span class="tagged_as"><h6 class="comp-tag">Compatibility</h6>';
				}
				elseif($current_language == 'es'){
					echo '<span class="tagged_as"><h6 class="comp-tag">Compatibility</h6>';
				}
				else{
					echo '<span class="tagged_as"><h6 class="comp-tag">Compatibility</h6>';
				}
				//echo "<pre>";print_r($tags);
				$terms = wp_get_post_terms( $product_id, 'product_tag' );
				if ( !empty( $terms ) && !is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						echo '<span>' . $term->name . '</span>'; // Display tag name
					}
				}

			}else {
				echo '<span class="tagged_as"><h6 class="comp-tag">Compatibility</h6>';
				/*foreach ($ordered_tags as $slug) {
					if (isset($tag_map[$slug])) {
						echo '<span>' . esc_html($tag_map[$slug]->name) . '</span> ';
					}
				}*/
				$terms = wp_get_post_terms( $product_id, 'product_tag' );
				if ( !empty( $terms ) && !is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						echo '<span>' . $term->name . '</span>'; // Display tag name
					}
				}
			}
			
			echo '</span>';
		}
	}
	else{
		echo wc_get_product_tag_list( $product->get_id(), '  ', '<span class="tagged_as">' . _n( '<h6 class="comp-tag">Compatibility</h6>', '<h6 class="comp-tag">Compatibility</h6>', count( $product->get_tag_ids() ), 'woocommerce' ) . ' ', '</span>' ); 
	}
	 ?>
	<!-- $terms = get_the_terms( $product->get_id(), 'product_tag' ); -->
	<?php do_action( 'woocommerce_product_meta_end' ); ?>

</div>

