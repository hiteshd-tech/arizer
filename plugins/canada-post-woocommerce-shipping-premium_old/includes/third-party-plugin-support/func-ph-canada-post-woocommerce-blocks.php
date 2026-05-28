<?php

if( ! function_exists('ph_canada_post_get_estimated_delivery_html') ) {

	function ph_canada_post_get_estimated_delivery_html($label, $estimated_delivery) {
		
		$est_delivery_html 	= "<br /><small>".__(' ( Est delivery: ', 'ups-woocommerce-shipping'). $estimated_delivery.')</small>';

		$label .= $est_delivery_html;

		return $label;
	}
}
add_filter( 'ph_canada_post_estimated_delivery_html', 'ph_canada_post_get_estimated_delivery_html' ,10,3);