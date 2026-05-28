<?php
/**
 * Review order table
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/review-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 5.2.0
 */

defined('ABSPATH') || exit;
$site_id = get_current_blog_id();
global $sitepress;
?>
<table class="shop_table woocommerce-checkout-review-order-table">
    <!-- <thead>
        <tr>
            <th class="product-name"><?php esc_html_e('Product', 'woocommerce'); ?></th>
            <th class="product-total"><?php esc_html_e('Amount', 'woocommerce'); ?></th>
        </tr>
    </thead> -->
    <tbody>
        <?php
        do_action('woocommerce_review_order_before_cart_contents');
        $site_id = get_current_blog_id();
        $saved = 0;
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
            // echo '<pre>'.$cart_item.</pre>;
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
                    $subtotal_price = floatval($matches[0][1]);
                endif;

                // CWS edit gift card
                if ($_product->get_type() == 'wgm_gift_card') {
                    $discount = 0;
                // CWS edit gift card
                } else {
                    $discount = ( $cart_item['quantity'] * $original_product->get_regular_price() ) - $subtotal_price;
                }

                if (isset($cart_item["bundled_by"])) { ?>
                    <!-- Start --->
                    <tr class="cart_item">
                        <td class="cart-left-section"></td>
                        <td class="cart-right-section" colspan="2">
                            <div class="product-name" data-title="Product">
                                <?php echo apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key) . '&nbsp;';  ?>
                                <?php echo apply_filters('woocommerce_checkout_cart_item_quantity', ' <strong class="product-quantity">' . sprintf('&times;&nbsp;%s', $cart_item['quantity']) . '</strong>', $cart_item, $cart_item_key);?>

                                <?php if (! $product_permalink) {
                                    if (isset($cart_item["bundled_by"])) :
                                        echo wp_kses_post(wc_get_formatted_cart_item_data($cart_item));
                                    endif;
                                }?>
                            </div>
                            <div class="product-price" data-title="Price">
                                <?php echo '<del>'.wp_kses_post(wc_price($original_product->get_regular_price() * $cart_item["quantity"])).'</del>'; ?>
                                <?php
                                $price = get_post_meta($_product->get_id(), '_regular_price', true);
                                $sale  = get_post_meta($_product->get_id(), '_sale_price', true);
                                if (empty(WC()->cart->get_coupons())) {
                                    echo wp_kses_post(wc_price(( $has_sale_price ? $original_product->get_sale_price() : $original_product->get_regular_price() ) * $cart_item["quantity"]));
                                } else {
                                    echo wp_kses_post(wc_price($sale));
                                } ?>
                            </div>
                        </td>
                    </tr>
                    <!-- End --->
                <?php } else { ?>
                    <tr class="<?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                        <td class="cart-left-section">
                            <div class="product-thumbnail">
                                <?php
                                $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                                $product_permalink = "";
                                if (! $product_permalink) {
                                    echo $thumbnail;
                                } else {
                                    echo $thumbnail;
                                } ?>
                            </div>
                        </td>
                        <td class="cart-right-section">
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
                                echo wc_get_formatted_cart_item_data($cart_item);
                                if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">'.esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
                                } ?>
                            </div>
                            <div class="product-price" data-title="<?php esc_attr_e('Price', 'woocommerce'); ?>">
                                <?php $is_on_sale = $_product->is_on_sale();

                                if ($discount > 0) {
                                    if ($is_on_sale) {
                                        if ($_product->get_sale_price() > 0) {
                                             //echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                            //echo '<ins>'.wc_price($_product->get_sale_price()).'</ins>';
                                             //echo $_product->get_price_html();
                                             //echo apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key);
                                            echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
                                            //echo apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key);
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
                                            
                                            $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                            
                                            ?>
                                            
                                            <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency();?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo intval(($new_val*100))/100; ?></bdi></ins>
                                            <?php
                                        } else {
                                            $include_text_price = wc_get_price_including_tax( $_product );
                                            echo '<del>'.wc_price($original_product->get_regular_price()).'</del>';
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
                                            
                                            $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                            
                                            if($site_id == 8 ){ ?>
                                                <ins class="with-coupon-discount-price"><?php echo wc_price(($include_text_price) * ($cart_item["quantity"]));?></ins>
                                            <?php } else { ?>
                                                <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency();?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo intval(($new_val*100))/100; ?></bdi></ins>
                                            <?php
                                            }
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
                                        
                                        $new_val = floatval($subtotal_price/$cart_item['quantity']);
                                        
                                        ?>
                                        
                                        <ins class="with-coupon-discount-price"><bdi><?php echo get_woocommerce_currency();?><span><?php echo get_woocommerce_currency_symbol();?></span><?php echo intval(($new_val*100))/100; ?></bdi></ins>
                                        <?php
                                        }
                                    }
                                } else {
                                    echo apply_filters('woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key);
                                }
                                ?>
                                <?php if($site_id == 8){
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
                                }?>
                            </div>
                            <?php
                            $terms = get_the_terms($cart_item['product_id'], 'product_cat');
                            $product_cat = array();
                            foreach ($terms as $term) {
                                $product_cat[] = $term->slug;
                            }
                            /*if (in_array('xq2', $product_cat)) {
                                ?>
                                <div class="product-notice shipping"><strong>Note:</strong> Item ships in approximately 1-2 weeks</div>
                                <?php
                            }*/ ?>
                            <div class="product-quantity">
                                <?php if($site_id == 8) {
                                    $current_language = $sitepress->get_current_language();
                                    if($current_language == 'fr'){
                                        echo 'Qtà. : '.$cart_item['quantity'];
                                    } elseif($current_language == 'de'){
                                        echo 'Menge : '.$cart_item['quantity'];
                                    } elseif($current_language == 'it'){
                                        echo 'Qtà. : '.$cart_item['quantity'];
                                    } elseif($current_language == 'es'){
                                        echo 'Cant. : '.$cart_item['quantity'];
                                    } else {
                                        echo 'Qty : '.$cart_item['quantity'];
                                    }
                                } else {
                                    echo 'Qty : '.$cart_item['quantity'];
                                }
                                ?>
                            </div>
                            <div>
                            </div>
                        </td>
                        <td class="final_price">
                            <?php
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
                        </td>
                    </tr>

                <?php }//End if
            }//End if
        }//End foreach

        do_action('woocommerce_review_order_after_cart_contents');
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">
                <?php remove_action('woocommerce_price_format', 'addPriceSuffix', 1, 2); ?>
                <div class="total-saved">
                    <span class="saved-val"><?php echo wc_price($saved); ?></span>
                    <?php if($site_id == 8) {
                    $current_language = $sitepress->get_current_language();
                    if($current_language == 'fr'){ ?>
                        <span class="saved-text"><?php _e('dans les économies', 'woocommerce'); ?></span>
                    <?php } elseif($current_language == 'de'){ ?>
                        <span class="saved-text"><?php _e('en ahorros', 'woocommerce'); ?></span>
                    <?php } elseif($current_language == 'it'){ ?>
                        <span class="saved-text"><?php _e('nei risparmi', 'woocommerce'); ?></span>
                    <?php } elseif($current_language == 'es'){ ?>
                        <span class="saved-text"><?php _e('en ahorros', 'woocommerce'); ?></span>
                    <?php } else {?> 
                        <span class="saved-text"><?php _e('In Savings', 'woocommerce'); ?></span>
                    <?php }
                    } else {?>
                        <span class="saved-text"><?php _e('In Savings', 'woocommerce'); ?></span>
                    <?php }?>
                </div>
                <?php add_action('woocommerce_price_format', 'addPriceSuffix', 1, 2); ?>
            </td>
        </tr>
        <tr class="cart-subtotal">
            <?php 
            if($site_id == 8) {
                $current_language = $sitepress->get_current_language();
                if($current_language == 'de'){ ?>
                    <th><?php esc_html_e('Gesamt', 'woocommerce'); ?></th>
                <?php } else { ?>
                    <th><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
                <?php }
            } else {?>
               <th><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
            <?php }?>
            
            <td></td>
            <td colspan="2"><?php wc_cart_totals_subtotal_html(); ?></td>
        </tr>

        <?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
            <tr class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
                <th colspan="2"><?php wc_cart_totals_coupon_label($coupon); ?></th>
                <td></td>
                <td><?php wc_cart_totals_coupon_html($coupon); ?></td>
            </tr>
        <?php endforeach; ?>

        <?php
        global $woocommerce;
        $billing_add = $woocommerce->customer->get_billing_address();
        ?>
        <tr class="woocommerce-shipping-totals shipping">
            <?php 
            if($site_id == 8) {
                $current_language = $sitepress->get_current_language();
                if($current_language == 'de'){ ?>
                    <th><?php _e('Versand', 'woocommerce'); ?></th>
                <?php } else { ?>
                    <th><?php _e('Shipping', 'woocommerce'); ?></th>
                <?php }
            } else {?>
                <th><?php _e('Shipping', 'woocommerce'); ?></th>
            <?php }?>
            
            <td></td>
            <?php if (WC()->cart->get_shipping_total() > 0 || $billing_add != '') { ?>
                <td colspan="2"><?php 
                     if ($site_id==2){
                        echo get_cart_shipping_total_free($total);
                     }
                     else{
                        echo wp_kses_post(WC()->cart->get_cart_shipping_total());
                     }
                     ?></td>
            <?php } else { ?>
                <td >Not Calculated Yet</td>
            <?php } ?>
        </tr>

        <?php foreach (WC()->cart->get_fees() as $fee) : ?>
            <tr class="fee">
                <th colspan="2"><?php echo esc_html($fee->name); ?></th>
                <td></td>
                <td><?php wc_cart_totals_fee_html($fee); ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (wc_tax_enabled() && ! WC()->cart->display_prices_including_tax()) : ?>
            <?php if ('itemized' === get_option('woocommerce_tax_total_display')) : ?>
                <?php foreach (WC()->cart->get_tax_totals() as $code => $tax) : // @codingStandardsIgnoreLine ?>
                    <tr class="tax-rate tax-rate-<?php echo esc_attr(sanitize_title($code)); ?>">
                        <th><?php echo esc_html($tax->label); ?></th>
                        <td></td>
                        <td colspan="2"><?php echo wp_kses_post($tax->formatted_amount); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr class="tax-total">
                    <th><?php echo esc_html(WC()->countries->tax_or_vat()); ?></th>
                    <td></td>
                    <td colspan="2"><?php wc_cart_totals_taxes_total_html(); ?></td>
                </tr>
            <?php endif; ?>
        <?php endif; ?>

        <?php do_action('woocommerce_review_order_before_order_total'); ?>

        <tr class="order-total">
        <?php 
            if($site_id == 8) {
                $current_language = $sitepress->get_current_language();
                if($current_language == 'de'){ ?>
                    <th><?php esc_html_e('Insgesamt', 'woocommerce'); ?></th>
                <?php } else { ?>
                    <th><?php esc_html_e('Total', 'woocommerce'); ?></th>
                <?php }
            } else {?>
                <th><?php esc_html_e('Total', 'woocommerce'); ?></th>
            <?php }?>
            
            <td></td>
            <td colspan="2"><?php wc_cart_totals_order_total_html(); ?></td>
        </tr>

        <?php do_action('woocommerce_review_order_after_order_total'); ?>

    </tfoot>
</table>
