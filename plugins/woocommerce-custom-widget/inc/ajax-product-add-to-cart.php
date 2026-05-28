<?php
/*----------------------------------------------
	Function file for add product to cart
----------------------------------------------*/

add_action( 'wp_ajax_bodycommerce_ajax_add_to_cart_woo_single', 'bodycommerce_ajax_add_to_cart_woo_single_callback' );
add_action( 'wp_ajax_nopriv_bodycommerce_ajax_add_to_cart_woo_single', 'bodycommerce_ajax_add_to_cart_woo_single_callback' );
function bodycommerce_ajax_add_to_cart_woo_single_callback()
{
	ob_start();
	$product_id = apply_filters( 'woocommerce_add_to_cart_product_id', absint( $_POST['product_id'] ) );
	$quantity = empty( $_POST['quantity'] ) ? 1 : apply_filters( 'woocommerce_stock_amount', $_POST['quantity'] );
	$passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity );
	if ( $passed_validation && WC()->cart->add_to_cart( $product_id, $quantity  ) )
	{
		do_action( 'woocommerce_ajax_added_to_cart', $product_id );
		if ( get_option( 'woocommerce_cart_redirect_after_add' ) == 'yes' )
		{
			wc_add_to_cart_message( $product_id );
		}
		WC_AJAX::get_refreshed_fragments();
	}
	else {
		wc_nocache_headers(); // :white_check_mark: instead of $this->json_headers()
        $data = array(
            'error' => true,
            'product_url' => apply_filters( 'woocommerce_cart_redirect_after_error', get_permalink( $product_id ), $product_id ));
        echo json_encode( $data );
	}
	die();
}

add_action( 'wp_ajax_bodycommerce_ajax_add_to_cart_woo', 'bodycommerce_ajax_add_to_cart_woo_callback' );
add_action( 'wp_ajax_nopriv_bodycommerce_ajax_add_to_cart_woo', 'bodycommerce_ajax_add_to_cart_woo_callback' );
function bodycommerce_ajax_add_to_cart_woo_callback()
{
    ob_start();
    $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
    $quantity = empty($_POST['quantity']) ? 1 : apply_filters('woocommerce_stock_amount', $_POST['quantity']);
    $variation_id1 = $_POST['variation_id'];
    $variation  = $_POST['variation'];
    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
    if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id1, $variation)) {
        do_action('woocommerce_ajax_added_to_cart', $product_id);
        // Bogo
        if (class_exists('BOGO_Plugin')) {
            $bogo_items = BOGO_Plugin::get_bogo_products($product_id);//BOGO
            if (!empty($bogo_items['products'])) {
                $product_to_add = array_shift(array_keys($bogo_items['products']));
                $free_gift=true;
                $product = wc_get_product($product_to_add);

                if ($product->is_type('variable')) {
                    $default_attributes = $product->get_default_attributes();
                    foreach ($product->get_available_variations() as $variation_values) {
                        foreach ($variation_values['attributes'] as $key => $attribute_value) {
                            $attribute_name = str_replace('attribute_', '', $key);
                            $default_value = $product->get_variation_default_attribute($attribute_name);
                            if ($default_value == $attribute_value) {
                                $is_default_variation = true;
                            } else {
                                $is_default_variation = false;
                                break; // Stop this loop to start next main lopp
                            }
                        }
                        if ($is_default_variation) {
                            $variation_id = $variation_values['variation_id'];
                            break; // Stop the main loop
                        }
                    }
                    $productid = $variation_id;
                } else {
                    $productid = $product_to_add;
                }
                $final_parent_id = ( isset($variation_id1) && !empty($variation_id1) ) ? $variation_id1 : $product_id;
                WC()->cart->add_to_cart(absint($productid), $quantity, '', array(), array('free-gift' => $free_gift, 'parent_id'=> $final_parent_id ));
            }
        }
        //Bogo
        if (get_option('woocommerce_cart_redirect_after_add') == 'yes') {
            wc_add_to_cart_message($product_id);
        }
        WC_AJAX::get_refreshed_fragments();
    } else {
        //$this->json_headers();
        $data = array(
            'error' => true,
            'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id));
        echo json_encode($data);
    }
    echo '1';
    exit();
}