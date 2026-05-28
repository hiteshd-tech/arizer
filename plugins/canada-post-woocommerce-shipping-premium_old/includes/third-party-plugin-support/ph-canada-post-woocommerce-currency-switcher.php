<?php

if( ! function_exists('ph_canada_post_get_currency_conversion_rate') ) {
	function ph_canada_post_get_currency_conversion_rate($conversion_rate) {
        $canada_post_currency = "CAD";
		$wc_store_currency		= get_woocommerce_currency();
		$woocommerce_currency_conversion_rate=get_option('woocommerce_multicurrency_rates');
		if($canada_post_currency!=$wc_store_currency && !empty($woocommerce_currency_conversion_rate) && isset($woocommerce_currency_conversion_rate[$wc_store_currency]) && $wc_store_currency!='USD')
		{
            $canada_currency_rate = $woocommerce_currency_conversion_rate[$canada_post_currency];

            $new_currency_conversion_rate=$woocommerce_currency_conversion_rate[$wc_store_currency];

			$conversion_rate = $new_currency_conversion_rate / $canada_currency_rate;
		}
		return $conversion_rate;
	}

}
add_filter( 'ph_canada_post_currency_conversion_rate', 'ph_canada_post_get_currency_conversion_rate' ,10,1);

