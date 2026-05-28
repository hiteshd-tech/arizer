<?php 
if( !defined( "WC_DISCOUNT_ROUNDING_MODE" ) ) : 
define( 'WC_DISCOUNT_ROUNDING_MODE', 0 );
endif;
add_action( 'woocommerce_before_cart', 'bbloomer_find_product_in_cart' );
function bbloomer_find_product_in_cart() {
	global $product_in_cart;
	foreach( WC()->cart->get_cart() as $cart_item ) {
	$product_in_cart[] = $cart_item['data']->get_id();
	}
	WC()->session->set( 'product_in_cart', $product_in_cart );
 
}

add_action( 'woocommerce_before_calculate_totals', 'cart_call_global_var',9999);

function cart_call_global_var($cart){
	global $woocommerce, $totalwdotdiscount,$arizer_flag;
	$items = $woocommerce->cart->get_cart();
	$arizer_flag = true;
	if($items){
		$cartotal = $woocommerce->cart->subtotal;
		$widout_discount =0;
		foreach($items as $item => $values) {
			$i_product =  wc_get_product( $values['data']->get_id());
			$i_regular_price = $i_product->get_regular_price();
			$widout_discount +=$i_regular_price;
		}
		$totalwdotdiscount = (float)$widout_discount;
	}
}

function wc_arizer_get_sale_price( $sale_price, $product_global ) {
	return 6;
}

add_filter( 'woocommerce_add_error', function( $message ) {
	$valid = WC()->session->get( 'coupon_vaidate');
	if($valid){
    	if( $message == 'Coupon is not valid.' ) {$message = 'You current cart discount is more than coupon discount';}
    	WC()->session->set( 'coupon_vaidate', '' );
	}
    return $message;
});