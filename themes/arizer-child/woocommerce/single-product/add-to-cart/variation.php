<?php
/**
 * Single variation display
 *
 * This is a javascript-based template for single variations (see https://codex.wordpress.org/Javascript_Reference/wp.template).
 * The values will be dynamically replaced after selecting attributes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;
?>
<script type="text/template" id="tmpl-variation-template">
		<?php if(!is_single()){?>
		<div class="woocommerce-variation-description listing_page">{{{ data.variation.variation_description1 }}}{{{ data.variation.include_text_field }}}</div>
		<?php } else { ?>
			<div class="woocommerce-variation-description">{{{ data.variation.variation_description }}}{{{ data.variation.include_text_field }}}</div>
		<?php } ?>
	<# if ( data.variation.price_html  ) { #>
		<div class="woocommerce-variation-price has_var_price">{{{ data.variation.price_html }}}</div>
		<style>
		.summary.entry-summary.variabl_price.remove_price_range p.price{display:none;}
		</style>		
	<# } #>
	
	<div class="woocommerce-variation-availability">{{{ data.variation.availability_html }}}</div>
	<!-- <div class="woocommerce-variation-custom_field">
		<div class="360_img_folder_path">{{{ data.variation._360_img_folder_path}}}</div>
		<div class="360_start_image_name">{{{ data.variation._360_start_image_name}}}</div>
		<div class="new_arrival_img">{{{ data.variation._new_arrival_img}}}</div>
	</div> -->
</script>
<script type="text/template" id="tmpl-unavailable-variation-template">
	<p><?php esc_html_e( 'Sorry, this product is unavailable. Please choose a different combination.', 'woocommerce' ); ?></p>
</script>
