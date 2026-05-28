<?php
/*
 * Plugin Name:       herb.co-tracking
 * Plugin URI:        https://herb.co/
 * Description:       Track advertising events and conversion for Herb.co clients: Herb Universal tag and IPred tags
 * Version:           1.3.1
 * Author:            Herb.co
 * Author URI:        https://herb.co/
 * Text Domain:       herb-co-tracking
 */

// ========= Herb Tags Start=========
//universal tag

if ( ! function_exists( 'PIXELID_herb_universal_main' ) ) {
    function PIXELID_herb_universal_main() {
        echo '<script type="text/javascript" src="https://aggle.net/js?publisher=herb.co&pid=JHRI81IM" async=""></script>';
    }
}
add_action( 'wp_head', 'PIXELID_herb_universal_main' );
// ========= Herb Tags End =========



// ========= Herb ExtIpred Tag Start =========
// conversion tag

if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

    add_action( 'woocommerce_thankyou', 'PIXELID_extipred_conversion_main' );

    function PIXELID_extipred_conversion_main($order_id) {
        global $wp;
        $order = wc_get_order( $order_id );
        if ($order !== false) {
            $current_url = home_url(add_query_arg(array(), $wp->request));
            $timestamp = time();
            $order_data = $order->get_data();
            $order_total = $order_data['total'];
            echo '<script src="https://js.ipredictive.com/adelphic_universal_pixel.js" type="text/javascript"></script>';
            echo '<script type="text/javascript">
                new AdelphicUniversalPixel(111143, \'https://ad.ipredictive.com/d/track/event\',
                {
                  "val": "'.$order_total.'",
                  "tn": "'.$order_id.'",
                  "ps": "0"
                }).fire();
                </script>
                <noscript>
                    <img src="https://ad.ipredictive.com/d/track/event?upid=111143&url='.$current_url.'&val='.$order_total.'&tn='.$order_id.'&cache_buster='.$timestamp.'&ps=1" height="1" width="1" style="display:none" />
                </noscript>';
        }
    }
}

//universal tag
if ( ! function_exists( 'PIXELID_extipred_universal_main' ) ) {
    function PIXELID_extipred_universal_main() {
        echo '<script src="https://js.ipredictive.com/adelphic_universal_pixel.js" type="text/javascript"></script>';
        echo '<script type="text/javascript">
            new AdelphicUniversalPixel(111143, \'https://ad.ipredictive.com/d/track/event\',
            {
              "ps": "0"
            }).fire();
            </script>';
    }
}
add_action( 'wp_head', 'PIXELID_extipred_universal_main' );


// ========= Herb ExtIpred Tag End =========
?>