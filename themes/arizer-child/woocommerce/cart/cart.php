<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined('ABSPATH') || exit; 
global $sitepress;
$site_id = get_current_blog_id();?>

<div class="cws-cart">
    <div class="elementor-element.elementor-widget elementor-widget-woocommerce-menu-cart">
        <div class="elementor-menu-cart__wrapper">
            <!-- <p>Solo III Can Only Be Pre-Ordered Individually</p> -->
            <?php do_action('woocommerce_before_cart'); ?>
            <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                <?php do_action('woocommerce_before_cart_table'); ?>
                <div class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
                    <?php do_action('woocommerce_before_cart_contents'); ?>
                    <?php
                    $bundleCate = array( 61 );//Define BUNDLE category id
                    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                        $isBundleDiscount='';//Define variable
                        $isBundleProduct=false;//Define variable

                        // echo '<pre>'.print_r($cart_item, true).'</pre>';
                        
                        $pro_id = ( isset($cart_item['variation_id']) && !empty($cart_item['variation_id'])) ? $cart_item['variation_id'] : $cart_item['product_id'];

                        //echo "<pre>".print_r(get_post_meta( $pro_id, '_wcct_product_taxonomy_term_ids', true ), true)."</pre>";

                        $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                        $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
                        if (has_term($bundleCate, 'product_cat', $cart_item['product_id'])) {
                            $isBundleDiscount='bundle_pro';
                            $isBundleProduct=true;
                        }

                        $original_product = wc_get_product( $_product->get_id() );
                        $has_sale_price   = get_post_meta( $_product->get_id(), "_sale_price", true ) !== "";

                        $subtotal_price_html = apply_filters(
                            'woocommerce_cart_item_subtotal',
                            WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),
                            $cart_item,
                            $cart_item_key
                        );
                        preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);
                        
                        if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                            $subtotal_price = floatval($matches[0][0]);
                        else :
                            $subtotal_price = floatval($matches[0][1]);
                        endif;

                        $discount = ( $cart_item['quantity'] * $_product->get_regular_price() ) - $subtotal_price;




                        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                            if (isset($cart_item["bundled_by"])) { ?>
                                <div class="cart-right-section bundle-product-price">
                                    <!-- Product name and quantity -->
                                    <div class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
                                        <?php
                                        $pro_name = wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('%s', $_product->get_name()), $cart_item, $cart_item_key));
                                        
                                        $product_quantity = woocommerce_quantity_input(
                                            array(
                                                        'input_id'     => "quantity_".$cart_item_key,
                                                        'input_name'   => "cart[{$cart_item_key}][qty]",
                                                        'input_value'  => $cart_item['quantity'],
                                                        'max_value'    => $_product->get_max_purchase_quantity(),
                                                        'min_value'    => '0',
                                                        'product_name' => $_product->get_name(),
                                                        'c_key'        => $cart_item_key,
                                                        'product_id'   => $cart_item['product_id'],//BOGO
                                                        'free_product' => $cart_item['free-gift'],//BOGO
                                                    ),
                                            $_product,
                                            false
                                        );
                                        $pro_qty = apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item);
                                        echo esc_html($pro_name.' x '.$pro_qty); ?>
                                        <div class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
                                            <?php if (! $product_permalink) {
                                                if (isset($cart_item["bundled_by"])) :
                                                    echo wp_kses_post(wc_get_formatted_cart_item_data($cart_item));
                                                endif;
                                            } ?>
                                        </div>
                                    </div>
                                    <!-- Product name and quantity -->
                                    <!-- Product price -->
                                    <div class="product-price" data-title="<?php esc_attr_e('Price', 'woocommerce'); ?>">
                                        <?php

                                        if ($_product->get_type() == 'variation') {
                                            $current_product = new  WC_Product_Variable($product_id);
                                            //get the variations of this product
                                            $variations = $current_product->get_available_variations();
                                            $price      = $variations[0]['display_regular_price'];
                                            $sale       = $variations[0]['display_price'];

                                            if($price == $sale) {
                                                $price = $variations[0]['display_regular_price'];
                                                $sale = '';
                                            } else {
                                                $price = $variations[0]['display_regular_price'];
                                                $sale = $variations[0]['display_price'];
                                            }
                                            
                                        } else {
                                            $price      = get_post_meta($product_id, '_regular_price', true);
                                            $sale       = get_post_meta($product_id, '_sale_price', true);
                                        }
                                        ?>
                                        <?php #if ($sale || $sale==0) : ?>
                                        <?php //if ($sale && $sale !== 0) : 
                                        if ($sale || $sale == 0) :?>
                                            <p class="product-price-tickr"><del><?php echo wp_kses_post(wc_price($price)); ?></del><ins><?php echo wp_kses_post(wc_price($sale)); ?></ins></p>
                                        <?php else : ?>
                                            <p class="product-price-tickr"><?php echo wp_kses_post(wc_price($price)); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <!-- Product price -->
                                </div><!-- cart-right-section -->
                                <?php
                            } else {
                                $product_id = apply_filters('woocommerce_cart_item_product_id', $pro_id, $cart_item, $cart_item_key);
                                ?>
                                <div class="woocommerce-cart-form__cart-item <?php echo esc_html($isBundleDiscount);?>" id="cart_item_<?php echo esc_html($product_id);?>">
                                    <!-- Product Image -->
                                    <div class="cart-left-section">
                                        <div class="product-thumbnail">
                                            <?php
                                            $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                                            if (! $product_permalink) {
                                                echo wp_kses_post($thumbnail);
                                            } else {
                                                echo wp_kses_post($thumbnail);
                                            } ?>
                                        </div>
                                    </div>
                                    <!-- Product Image -->
                                    <div class="cart-right-section">
                                        <!-- Product remove icon -->
                                        <div class="product-remove-sidebar main">
                                        <?php
                                        $readonly="enable";
                                        if (isset($args['free_product']) && $args['free_product']==1) {
                                            $readonly='disabled';
                                            $fre_product=1;
                                        }
                                            echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                'woocommerce_cart_item_remove_link',
                                                sprintf(
                                                    '<a href="javascript:;" class="woo_remove_item '.$readonly.'" data-item_key="'.$cart_item_key.'" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                                    esc_url(wc_get_cart_remove_url($cart_item_key)),
                                                    esc_attr($product_id),
                                                    esc_attr($_product->get_sku())
                                                ),
                                                $cart_item_key
                                            );
                                        
                                        ?>
                                        </div>
                                        <!-- Product remove icon -->
                                        <!-- Product name -->
                                        <div class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
                                            <?php if (! $product_permalink) {
                                                if (!isset($cart_item["bundled_by"])) :
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('%s', $_product->get_name()), $cart_item, $cart_item_key));
                                                else :
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('%s', $_product->get_name()), $cart_item, $cart_item_key));
                                                endif;
                                            } else {
                                                echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('%s', $_product->get_name()), $cart_item, $cart_item_key));
                                            }
                                            do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);
                                            echo wp_kses_post(wc_get_formatted_cart_item_data($cart_item));
                                            if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                                                echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">'.esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
                                            } ?>
                                        </div>
                                        <!-- Product name -->
                                        <!-- Product price -->
                                        
                                        <div class="product-price" data-title="<?php esc_attr_e('Price', 'woocommerce'); ?>">
                                            <?php $is_on_sale = $_product->is_on_sale();

                                            if ($discount > 0) {
                                                if ($is_on_sale) {
                                                    if ($_product->get_sale_price() > 0) {
                                                        // echo '<del>'.wp_kses_post(wc_price($original_product->get_regular_price())).'</del>';
                                                        // echo '<ins>'.wp_kses_post(wc_price($_product->get_sale_price())).'</ins>';
                                                        //echo $_product->get_price_html();
                                                        echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                                    //echo apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key);
                                                    $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                                    preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);

                                                    if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                                        $subtotal_price = floatval($matches[0][0]);
                                                    else :
                                                        $subtotal_price = floatval($matches[0][1]);
                                                    endif;
                                                        $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                                    
                                                    ?>
                                                    
                                                     <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency(); ?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo ($new_val * 100) / 100; ?></bdi></ins>
                                                     
                                                    <?php
                                                         //echo "123";
                                                    } else {
                                                        $include_text_price = wc_get_price_including_tax( $_product );
                                                        echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                                        $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                                        preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);

                                                        if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                                            $subtotal_price = floatval($matches[0][0]);
                                                        else :
                                                            $subtotal_price = floatval($matches[0][1]);
                                                        endif;
                                                            $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                                    
                                                    if($site_id == 8){ ?>
                                                        <ins class="with-coupon-discount-price"><?php echo wc_price(($include_text_price) * ($cart_item["quantity"]));?></ins>
                                                    <?php } else { ?>
                                                    <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency(); ?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo ($new_val * 100) / 100; ?></bdi></ins>
                                                     
                                                    <?php }
                                                    }
                                                } else {
                                                    if($site_id == 8){
                                                        /* with coupon code price display for eu */
                                                        $include_text_price = (wc_get_price_including_tax( $_product ) * $cart_item['quantity']); 
                                                        $vat_price = $cart_item['line_tax_data']['total']; 
                                                        foreach( $vat_price as $vatprice){
                                                            $vatprice;
                                                        }
                                                        $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                                        preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);
                                                        if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                                            $subtotal_price = floatval($matches[0][0]);
                                                        else :
                                                            $subtotal_price = floatval($matches[0][1]);
                                                        endif;
                                                            $new_val = floatval($subtotal_price);
                                                            $dicountedpricewithtax = $new_val + $vatprice;
                                                        $dicountedpricewithtaxfinal = round($dicountedpricewithtax, 2);
                                                        if($include_text_price > $dicountedpricewithtaxfinal){
                                                            echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                                            echo wc_price($dicountedpricewithtaxfinal); // with coupon code price display for eu
                                                        }
                                                        else{
                                                            echo wc_price($original_product->get_regular_price()); // without coupon applied price display for eu.
                                                        }
                                                    /* with coupon code price display for eu */
                                                    } else {
                                                    echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                                    //echo apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key);
                                                    $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                                    preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);

                                                    if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                                        $subtotal_price = floatval($matches[0][0]);
                                                    else :
                                                        $subtotal_price = floatval($matches[0][1]);
                                                    endif;
                                                        $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                                    
                                                    ?>
                                                    
                                                     <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency(); ?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo ($new_val * 100) / 100; ?></bdi></ins>
                                                     
                                                    <?php
                                                    //echo "754";
                                                    //echo '<ins>'.wp_kses_post(wc_price($_product->get_sale_price())).'</ins>';
                                                    }
                                                }
                                            } else {
                                                echo wp_kses_post(apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key));
                                                //echo "235";
                                            }
                                            ?>
                                        </div>
                                        <?php
                                        $terms = get_the_terms($cart_item['product_id'], 'product_cat');
                                        $product_cat = array();
                                        foreach ($terms as $term) {
                                            $product_cat[] = $term->slug;
                                        }
                                         ?>
                                        <!-- Product price -->
                                        <!-- Product quantity -->
                                        <div class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
                                            <?php
                                            if ($_product->is_sold_individually()) {
                                                $product_quantity = sprintf('1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key);
                                            } else {
                                                $product_quantity = woocommerce_quantity_input(
                                                    array(
                                                        'input_id'     => "quantity_".$cart_item_key,
                                                        'input_name'   => "cart[{$cart_item_key}][qty]",
                                                        'input_value'  => $cart_item['quantity'],
                                                        'max_value'    => $_product->get_max_purchase_quantity(),
                                                        'min_value'    => '0',
                                                        'product_name' => $_product->get_name(),
                                                        'c_key'        => $cart_item_key,
                                                        'product_id'   => $pro_id,//BOGO
                                                        'free_product' => isset($cart_item['free-gift']) ? $cart_item['free-gift'] : '',//BOGO
                                                    ),
                                                    $_product,
                                                    false
                                                );
                                            }
                                            echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // @codingStandardsIgnoreLine ?>
                                        </div>
                                        <!-- Product quantity -->
                                        <!-- Display pricer after multiply qty -->
                                        <div class="final_price">
                                        <?php
                                            //echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, 1), $cart_item, $cart_item_key); // @codingStandardsIgnoreLine
                                            if ($site_id == 8){
                                                $include_text_price = (wc_get_price_including_tax( $_product ) * $cart_item['quantity']);
                                                if($include_text_price > 0){
                                                /* with coupon code price display for eu */
                                                    $vat_price = $cart_item['line_tax_data']['total']; 
                                                    foreach( $vat_price as $vatprice){
                                                        $vatprice;
                                                    }
                                                    $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                                    preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);
                                                    if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                                        $subtotal_price = floatval($matches[0][0]);
                                                    else :
                                                        $subtotal_price = floatval($matches[0][1]);
                                                    endif;
                                                        $new_val = floatval($subtotal_price);
                                                        $dicountedpricewithtax = $new_val + $vatprice;
                                                    $dicountedpricewithtaxfinal = round($dicountedpricewithtax, 2);
                                                    if($include_text_price > $dicountedpricewithtaxfinal){
                                                        echo wc_price($dicountedpricewithtaxfinal); // with coupon code price display for eu
                                                    }
                                                    else{
                                                        echo wc_price(($include_text_price)); // without coupon applied price display for eu.
                                                    }
                                                    /* with coupon code price display for eu */
                                                } else {
                                                    echo wc_price(($original_product->get_regular_price()) * ($cart_item["quantity"]));
                                                }
                                            } else{
                                                echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, 1), $cart_item, $cart_item_key);
                
                                            }
                                        ?>
                                        </div>
                                        <!-- Display pricer after multiply qty -->
                                    </div><!-- cart-right-section -->
                                    
                                </div><!-- woocommerce-cart-form__cart-item -->
                                <?php
                            }//End if
                        }//End if
                    }//End foreach ?>
                <?php do_action('woocommerce_cart_contents'); ?>
                <button class="sidebar_update_cart" type="submit" class="button" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>
                <?php do_action('woocommerce_cart_actions'); ?>
                <?php do_action('woocommerce_after_cart_contents'); ?>
                <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?> </div>
                <?php do_action('woocommerce_after_cart_table'); ?>
            </form>

            <div class="cart-coupon-shipping">
                <div class="apply-shipping">
                    <?php if (wc_coupons_enabled()) {
                        $site_id = get_current_blog_id();
                        if($site_id==8){
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){?> 
                                <a class="woo-wsc-coupon-trigger active">Appliquer un code promo</a>
                            <?php }
                            elseif($current_language == 'de'){?>
                                <a class="woo-wsc-coupon-trigger active">Wenden Sie einen Promo-Code an</a>
                            <?php }
                            elseif($current_language == 'it'){?> 
                                <a class="woo-wsc-coupon-trigger active">Applica un codice promozionale</a>
                            <?php }
                            elseif($current_language == 'es'){ ?>
                                <a class="woo-wsc-coupon-trigger active">Aplicar un código de promoción</a>
                            <?php  }
                            else{
                                ?><a class="woo-wsc-coupon-trigger active">Apply a promo code</a><?php
                            }
                        } else {?>
                        <a class="woo-wsc-coupon-trigger active">Apply a promo code</a><?php
                        }
                    } ?>
                </div>
                <?php if (wc_coupons_enabled()) { ?>
                    <div class="woo-wsc-coupon" style="display: none;">
                        <div class="coupon">
                            
                            <?php $site_id = get_current_blog_id();
                            if($site_id==8){
                                $current_language = $sitepress->get_current_language();
                                if($current_language == 'fr'){?> 
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Code promo', 'woocommerce'); ?>" />
                                    <span class="woo-wsc-coupon-submit button">Appliquer</span>
                                <?php }
                                elseif($current_language == 'de'){?> 
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Gutscheincode', 'woocommerce'); ?>" />
                                    <span class="woo-wsc-coupon-submit button">Anwenden</span>
                                <?php }
                                elseif($current_language == 'it'){?> 
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Codice coupon', 'woocommerce'); ?>" />
                                    <span class="woo-wsc-coupon-submit button">Applica</span>
                                <?php }
                                elseif($current_language == 'es'){?> 
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('código de cupón', 'woocommerce'); ?>" />
                                    <span class="woo-wsc-coupon-submit button">Aplicar</span>
                                <?php }
                                else{ ?>
                                    <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" />
                                    <span class="woo-wsc-coupon-submit button">APPLY</span>
                                <?php }
                            } else {?>
                            <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" />
                            <span class="woo-wsc-coupon-submit button">APPLY</span>
                            <?php } ?>
                            <!-- <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_attr_e('Apply coupon', 'woocommerce'); ?></button> -->
                            <?php do_action('woocommerce_cart_coupon'); ?>
                        </div>
                    </div>
                <?php } ?>
                <?php do_action('woocommerce_before_cart_collaterals'); ?>
            </div>

            <div class="cart-collaterals">
                <!-- Checkout button -->
                <div class="cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">
                    <?php do_action('woocommerce_before_cart_totals'); ?>

                    <?php
                    $saved = 0;
                    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);

                        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
                            $original_product = wc_get_product($_product->get_id());
                            $has_sale_price = get_post_meta($_product->get_id(), "_sale_price", true) !== "";
                            $subtotal_price_html = apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key );
                            preg_match_all( "#\d+(\.+\d+)?#", $subtotal_price_html, $matches );
                            if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                $subtotal_price = floatval($matches[0][0]);
                            else :
                                //$subtotal_price = ( $has_sale_price ? $original_product->get_sale_price() : $original_product->get_regular_price()  ) * $cart_item['quantity'];
                                $subtotal_price = floatval($matches[0][1]);
                            endif;

                            // CWS edit gift card
                            if ($_product->get_type() == 'wgm_gift_card') {
                                $discount = 0;
                                // CWS edit gift card
                            } else {
                                $discount = ( $cart_item['quantity'] * $original_product->get_regular_price() ) - $subtotal_price;
                            }

                            if (!isset($cart_item["bundled_by"])) {
                                if($site_id == 8){
                                    $include_text_price = (wc_get_price_including_tax( $_product ) * $cart_item['quantity']);
                                    $original_price = ($original_product->get_regular_price() * $cart_item['quantity']);
                                    if($include_text_price > 0){
                                        $vat_price = $cart_item['line_tax_data']['total']; 
                                    foreach( $vat_price as $vatprice){
                                        $vatprice;
                                    }
                                    $subtotal_price_html = apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),$cart_item,$cart_item_key);
                                    preg_match_all("#\d+(\.+\d+)?#", $subtotal_price_html, $matches);
                                    if ($matches && isset($matches[0]) && $matches[0] && !isset($matches[0][1])) :
                                        $subtotal_price = floatval($matches[0][0]);
                                    else :
                                        $subtotal_price = floatval($matches[0][1]);
                                    endif;
                                        $new_val = floatval($subtotal_price);
                                        $dicountedpricewithtax = $new_val + $vatprice;
                                        $dicountedpricewithtaxfinal = round($dicountedpricewithtax, 2);
                                    if($include_text_price > $dicountedpricewithtaxfinal){
                                        $sale_p = ($original_price - $dicountedpricewithtaxfinal);
                                        $saved += ($sale_p);  // with coupon code price display for eu
                                    }
                                    else{
                                        $sale_p = ($original_price - $include_text_price);
                                        $saved += ($sale_p); // without coupon applied price display for eu.
                                    }
                                    } else {
                                        $saved = 0;
                                    }
                                } else {
                                    $saved += $discount;
                                }
                            }
                        }
                    }
                    remove_action('woocommerce_price_format', 'addPriceSuffix', 1, 2);
                    ?>
                    <!-- CWS edit start -->
                    <div class="total-saved">
                        <span class="saved-val"><?php echo wc_price($saved); ?></span>
                        <?php 
                        $site_id = get_current_blog_id();
                        if($site_id==8){
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){?>
                                <span class="saved-text"><?php _e('dans les économies', 'woocommerce'); ?></span>
                            <?php }
                            elseif($current_language == 'de'){?>
                                <span class="saved-text"><?php _e('en ahorros', 'woocommerce'); ?></span>
                            <?php }
                            elseif($current_language == 'it'){?> 
                                <span class="saved-text"><?php _e('nei risparmi', 'woocommerce'); ?></span>
                            <?php }
                            elseif($current_language == 'es'){?>
                                <span class="saved-text"><?php _e('en ahorros', 'woocommerce'); ?></span>
                            <?php }
                            else{
                                ?><span class="saved-text"><?php _e('In Savings', 'woocommerce'); ?></span><?php
                            }
                        } else {?> 
                            <span class="saved-text"><?php _e('In Savings', 'woocommerce'); ?></span>
                        <?php }?>
                        
                    </div>
                    <!-- CWS edit end -->
                    <?php add_action('woocommerce_price_format', 'addPriceSuffix', 1, 2); ?>
                    <div class="cart-subtotal low-highlight">
                    <?php 
                        $site_id = get_current_blog_id();
                        if($site_id==8){
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){
                                $subtotal_label = 'Sous-total:'; 
                                $total_label = 'Total:'; 
                            }
                            elseif($current_language == 'de'){ 
                                $subtotal_label = 'Gesamt:'; 
                                $total_label = 'Insgesamt:'; 
                            }
                            elseif($current_language == 'it'){ 
                                $subtotal_label = 'Subtotale:'; 
                                $total_label = 'Totale:'; 
                            }
                            elseif($current_language == 'es'){ 
                                $subtotal_label = 'Subtotal:';
                                $total_label = 'Total:';
                            }
                            else{ 
                                $subtotal_label = ' Subtotal: ';
                                $total_label = ' Total: ';
                            } ?>
                            <span class="label-subtotal"><?php echo $subtotal_label; ?></span>
                        <?php } else {?> 
                            <span class="label-subtotal">Subtotal:</span>
                        <?php }?>
                        
                        <?php wc_cart_totals_subtotal_html(); ?>
                    </div>  
                    <?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
                        <?php //echo "<pre>".print_r(WC()->cart->get_coupons(), true)."</pre>";?>
                        <div class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
                            <?php
                            if (is_string($coupon)) {
                                $coupon = new WC_Coupon($coupon);
                            }
                            //echo '<pre>'.print_r(WC()->cart->get_coupons(), true).'</pre>';
                            echo '<span class="label-coupon">Coupon: '.wp_kses_post(apply_filters('woocommerce_cart_totals_coupon_label', sprintf(esc_html__('%s', 'woocommerce'), $coupon->get_code()), $coupon)).'</span>';
                            $discount_amount_html = '';
                            $amount               = WC()->cart->get_coupon_discount_amount($coupon->get_code(), WC()->cart->display_cart_ex_tax);
                            $discount_amount_html = '<span class="cart-coupon-amount">-' . wc_price($amount).'</span>';

                            if ($coupon->get_free_shipping() && empty($amount)) {
                                $discount_amount_html = __('Free shipping coupon', 'woocommerce');
                            }

                            $discount_amount_html = apply_filters('woocommerce_coupon_discount_amount_html', $discount_amount_html, $coupon);
                            $coupon_html          = $discount_amount_html . ' <a href="#" class="xoo-wsc-remove-coupon" data-coupon="' . esc_attr($coupon->get_code()) . '">' . __('<i class="far fa-trash-alt"></i>', 'woocommerce') . '</a>';

                            echo wp_kses( apply_filters( 'woocommerce_cart_totals_coupon_html', $coupon_html, $coupon, $discount_amount_html ), array_replace_recursive( wp_kses_allowed_html( 'post' ), array( 'a' => array( 'data-coupon' => true ) ) ) ); // phpcs:ignore 
                            ?>
                        </div>
                    <?php endforeach; ?>
                    <?php  $site_id = get_current_blog_id(); 
                        if ($site_id==2) {
                            echo '<p>Please proceed to checkout for shipping costs, taxes, and order total.</p>';
                        }
                        elseif($site_id==8){
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){
                                echo "<p>Veuillez procéder au paiement pour connaître les frais d'expédition et le total de la commande.</p>";
                            }
                            elseif($current_language == 'de'){ 
                                echo "<p>Für Versandkosten und Bestellsumme gehen Sie bitte zur Kasse.</p>";
                            }
                            elseif($current_language == 'it'){ 
                                echo "<p>Procedi al checkout per conoscere le spese di spedizione e il totale dell'ordine.</p>";
                            }
                            elseif($current_language == 'es'){ 
                                echo "<p>Continúe con el pago para conocer los costos de envío y el total del pedido.</p>";
                            }
                            else{ 
                                echo '<p>Please proceed to checkout for shipping costs and order total.</p>';
                            }
                        } elseif($site_id==1){
                            //echo '<p>Please proceed to checkout for shipping costs and order total.</p>';
                        } 
                        else {
                            echo '<p>Please proceed to checkout for shipping costs and order total.</p>';
                            }
                        
                    ?>
                    <div class="cart_shipping_details">
                        <?php wc_cart_totals_shipping_html(); ?>
                    </div>
                    <div class="cart-subtotal">
                        <?php $site_id = get_current_blog_id();
                        if($site_id==8){ ?>
                            <span class="label-subtotal final-total-info"><?php echo $total_label;?></span>
                        <?php } else { ?>
                        <span class="label-subtotal final-total-info">Total:</span>
                        <?php } ?>
                        <?php wc_cart_totals_order_total_html(); ?>
                    </div>
                </div>
                <!-- Checkout button -->
                <div class="wc-proceed-to-checkout">
                    <?php do_action('woocommerce_proceed_to_checkout'); ?>
                </div>
            </div><!-- cart-collaterals -->
            <?php do_action('woocommerce_after_cart'); ?>
        </div>
    </div>
</div>
