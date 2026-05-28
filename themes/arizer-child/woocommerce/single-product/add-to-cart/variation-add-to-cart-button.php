<?php
/**
 * Single variation cart button
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>
<div class="woocommerce-variation-add-to-cart variations_button">
	<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

	<?php
	do_action( 'woocommerce_before_add_to_cart_quantity' );

	woocommerce_quantity_input( array(
		'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
		'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
		'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
		'c_key'		  => '',
		'product_id'  => '',
	) );

	do_action( 'woocommerce_after_add_to_cart_quantity' );
	?>

	<!-- Solo2 Max > Coming soon -->
	<?php /*if($product->get_id() == 20210540113 || $product->get_id() == 20210163673 || $product->get_id() == 20211042239 || $product->get_id() == 20210549632 || $product->get_id() == 20210166202 || $product->get_id() == 20211042876): ?>
		<button type="submit" title="Add to cart" class="single_add_to_cart_button button alt"><?php echo esc_html( 'Coming Soon' ); ?></button>
	<?php else:*/ 
	$product_id = $product->get_ID();
	$product = wc_get_product( $product_id ); // parent variable product ID
	?>
		<button type="submit" title="Add to cart 000" class="single_add_to_cart_button button 1234567890 alt"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
	<?php 
	//endif; ?>
	
	<?php /* Compare product btn start */ ?>
	<input type="hidden" name="p_id" class="pid" value="<?php echo $product->get_ID();?>">
	<?php 
		$site_url = site_url();
		if ($site_url == "https://arizer.com") {
			$compare_page = get_permalink(20210288748).'?compare='.$product->get_ID().'';
		} elseif($site_url == "https://arizer.ca"){
			$compare_page = get_permalink(20210092940).'?compare='.$product->get_ID().'';
		} elseif($site_url == "https://arizer.net"){
			$compare_page = get_permalink(20211020900).'?compare='.$product->get_ID().'';
		} elseif($site_url == "https://arizer.eu"){
			$compare_page = get_permalink(20211020900).'?compare='.$product->get_ID().'';
		} 	
		$get_product_option = get_option('compare_product_list', true);
		$pro_id = $product->get_ID();
		
		$supportitle = get_post_meta($product->get_ID(), '_support_link_title', true);
		$supporurl = get_post_meta($product->get_ID(), '_support_link_url', true);

		if (in_array($pro_id, $get_product_option)){
			echo "<a href='".$compare_page."' class='compare_btn compare_vaporizer_btn'>COMPARE ARIZER VAPORIZERS</a>";
		}
		if($supportitle && $supporurl){
			echo "<a href='".$supporurl."' class='support_btn support_vaporizer_btn'>$supportitle</a>";
		}
		
		// if($product->get_ID() == 20210175602 || $product->get_ID() == 20211046767 || $product->get_ID() == 20210580077){
		// 	echo "<label class='shipping_late_april'>Pre Order Now - Shipping Late April</label>";
		// } 
	/* Compare product btn end */ 
	?>
	<script>
		var Compare_URL = localStorage.getItem("Compare_URL");
		if (Compare_URL){
			var separatedArray = Compare_URL.split(',');
		}
		
		var Product_ID = [];
		i = 0;
		jQuery.each( separatedArray, function( i, val ) {
			var vars = [], hash;
			Product_ID[i++] = val.slice(val.indexOf('?') + 9);
		});

		var SecondLast_Val = Product_ID[Product_ID.length-2];
		var Last_Val = Product_ID[Product_ID.length-1];  
		var pid = jQuery(".pid").val();
		
		if(SecondLast_Val == pid  || Last_Val == pid){
			jQuery(".compare_btn").addClass("disable_compare");
		}
	</script>
	<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>

	<input type="hidden" name="add-to-cart" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="product_id" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="variation_id" class="variation_id" value="0" />
</div>
