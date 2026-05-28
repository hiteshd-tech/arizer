<?php
/**
 * Cart totals
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-totals.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.3.6
 */

defined('ABSPATH') || exit;
global $sitepress;
?>
<div class="cart_totals aas <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">

    <?php do_action('woocommerce_before_cart_totals'); ?>

    <?php
    $saved = 0;
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);

        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) {
            $original_product = wc_get_product($_product->get_id());
            $has_sale_price = get_post_meta($_product->get_id(), "_sale_price", true) !== "";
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
                //$subtotal_price = ( $has_sale_price ? $original_product->get_sale_price() : $original_product->get_regular_price()  ) * $cart_item['quantity'];
                $subtotal_price = floatval($matches[0][1]);
            endif;

            $discount = ( $cart_item['quantity'] * $original_product->get_regular_price() ) - $subtotal_price;
            if (!isset($cart_item["bundled_by"])) {
                $saved += $discount;
            }
        }
    }
    ?>
    <div class="total-saved">
        <span class="saved-val"><?php echo wc_price($saved); ?></span>
        <!--<span class="saved-text"><?php _e('In Savings', 'woocommerce'); ?></span>-->
        <?php $site_id = get_current_blog_id();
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
    
    <div class="cart-subtotal">
        <span class="label-subtotal aaa">Subtotal:</span>
        <?php wc_cart_totals_subtotal_html(); ?>
    </div>
    <?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
        <div class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
            <?php wc_cart_totals_coupon_label($coupon); ?>
            <?php wc_cart_totals_coupon_html($coupon); ?>
        </div>
    <?php endforeach; ?>

    <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>
        <?php do_action('woocommerce_cart_totals_before_shipping'); ?>
        <?php wc_cart_totals_shipping_html(); ?>
        <?php do_action('woocommerce_cart_totals_after_shipping'); ?>
    <?php elseif (WC()->cart->needs_shipping() && 'yes' === get_option('woocommerce_enable_shipping_calc')) : ?>
        <div class="shipping">
            <?php esc_html_e('Shipping', 'woocommerce'); ?>
            <div data-title="<?php esc_attr_e('Shipping', 'woocommerce'); ?>"><?php woocommerce_shipping_calculator(); ?></div>
        </div>
    <?php endif; ?>

    <div class="order-total">
        <span class="label-total">Total:</span>
        <?php wc_cart_totals_order_total_html(); ?>
    </div>
    <?php do_action('woocommerce_cart_totals_after_order_total'); ?>
    <?php do_action('woocommerce_after_cart_totals'); ?>
</div>