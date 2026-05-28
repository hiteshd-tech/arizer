<?php

use Automattic\WooCommerce\Blocks\Utils\CartCheckoutUtils;

if( ! function_exists('ph_canada_post_get_estimated_delivery_html') ) {

	function ph_canada_post_get_estimated_delivery_html($label, $estimated_delivery) {

		// In case of classic cart and block checkout or vice versa
		if ( (is_cart() && !CartCheckoutUtils::is_cart_block_default()) || (is_checkout() && !CartCheckoutUtils::is_checkout_block_default()) ) {
			return $label;
		}

		/* translators: %s: estimated delivery details */
		$est_delivery_html 	= sprintf( __(' ( Est delivery: %s )', 'wf-shipping-canada-post'), $estimated_delivery );

		$label .= $est_delivery_html;

		return $label;
	}
}
add_filter( 'ph_canada_post_estimated_delivery_html', 'ph_canada_post_get_estimated_delivery_html' ,10,3);