<?php
/**
 * Email Order Items
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-order-items.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 3.7.0
 */

defined('ABSPATH') || exit;

$text_align = is_rtl() ? 'right' : 'left';
$total_items_count = count($items);
$i = 0;
global $saved;
$saved = 0;
if ($order->get_total_discount()> 0) {
    $saved += $order->get_total_discount();
}
foreach ($items as $item_id => $item) :
    $product = $item->get_product();
    $i++;
    $has_sale_price = get_post_meta($product->get_id(), "_sale_price", true) !== "";
    $regular_price = get_post_meta($product->get_id(), "_regular_price", true);
    $sale_price = get_post_meta($product->get_id(), "_sale_price", true);
    $discount=0;
    $discount = $regular_price - ( $has_sale_price ? $sale_price : $regular_price );

    $unitcost = $order->get_item_meta($item_id, '_line_subtotal', true) / $item->get_quantity() ;

    $price_diff = ( $regular_price - $sale_price );//Get regular and sale price different
    if (wc_pb_is_bundled_order_item($item, $order)) :
    else :
        $discount = (number_format($regular_price, 2) - number_format($unitcost, 2));
        $saved += $discount * $item->get_quantity();
    endif;
 // $discount;
    $borderRadiousBottomRight = $borderRadiousBottomLeft = $borderRadiousTopRight = $borderRadiousTopLeft = '';
    if (apply_filters('woocommerce_order_item_visible', true, $item)) {
        $borderBottom = $total_items_count == $i ? 'border-bottom: 0px solid #ddd;' : 'border-bottom: 0px;';
        
        if ($sent_to_admin) { ?>
            <tr class="<?php echo esc_attr(apply_filters('woocommerce_order_item_class', 'order_item', $item, $order)); ?>">
            <td width="70%" class="td" style="text-align:<?php echo esc_attr($text_align); ?>; <?php echo wp_kses_post($borderBottom.$borderRadiousBottomLeft.$borderRadiousTopLeft); ?> vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;border-right: medium none; background-color: #fff; word-wrap:break-word;font-size:16px;font-weight:normal;border-bottom: 1px solid #000 !important;"><?php

                // Show title/image etc
            if ($show_image) {
                echo wp_kses_post(apply_filters('woocommerce_order_item_thumbnail', '<div style="margin-bottom: 5px"><img src="' . ( $product->get_image_id() ? current(wp_get_attachment_image_src($product->get_image_id(), 'thumbnail')) : wc_placeholder_img_src() ) . '" alt="' . esc_attr__('Product image', 'woocommerce') . '" height="' . esc_attr($image_size[1]) . '" width="' . esc_attr($image_size[0]) . '" style="vertical-align:middle; margin-' . ( is_rtl() ? 'left' : 'right' ) . ': 10px;" /></div>', $item));
            }

                // Product name
                echo wp_kses_post(apply_filters('woocommerce_order_item_name', $item->get_name(), $item, false));

                // SKU
            if ($show_sku && is_object($product) && $product->get_sku()) {
                echo ' (#' . esc_attr($product->get_sku()) . ')';
            }

                // allow other plugins to add additional product information here
                do_action('woocommerce_order_item_meta_start', $item_id, $item, $order, $plain_text);

                wc_display_item_meta($item);

                // allow other plugins to add additional product information here
                do_action('woocommerce_order_item_meta_end', $item_id, $item, $order, $plain_text);

            ?></td>
            <?php $unitcost = $order->get_item_meta($item_id, '_line_subtotal', true) / $item->get_quantity();?>

            <?php $linecost = $order->get_item_meta($item_id, '_line_total', true) / $item->get_quantity();?>

            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($product->get_regular_price($regular_price, 2))); ?></td>
            
            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
            <?php
            if (! $sent_to_admin) {
                ?>
            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price((number_format($regular_price, 2) - $discount))); ?></td>
            <?php } ?>
            
            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(apply_filters('woocommerce_email_order_item_quantity', $item->get_quantity(), $item)); ?></td>

            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td>

        </tr>
        <?php
        }
        else{
            ?>
            <tr class="<?php echo esc_attr(apply_filters('woocommerce_order_item_class', 'order_item', $item, $order)); ?>">
            <td width="70%" class="td" style="text-align:<?php echo esc_attr($text_align); ?>; <?php echo wp_kses_post($borderBottom.$borderRadiousBottomLeft.$borderRadiousTopLeft); ?> vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;border-right: medium none; background-color: #fff; word-wrap:break-word;font-size:16px;line-height:20px;font-weight:normal;border-bottom: 1px solid #ddd !important;"><?php

                // Show title/image etc
            if ($show_image) {
                echo wp_kses_post(apply_filters('woocommerce_order_item_thumbnail', '<div style="margin-bottom: 5px"><img src="' . ( $product->get_image_id() ? current(wp_get_attachment_image_src($product->get_image_id(), 'thumbnail')) : wc_placeholder_img_src() ) . '" alt="' . esc_attr__('Product image', 'woocommerce') . '" height="' . esc_attr($image_size[1]) . '" width="' . esc_attr($image_size[0]) . '" style="vertical-align:middle; margin-' . ( is_rtl() ? 'left' : 'right' ) . ': 10px;" /></div>', $item));
            }

                // Product name
                echo wp_kses_post(apply_filters('woocommerce_order_item_name', $item->get_name(), $item, false));

                // SKU
            if ($show_sku && is_object($product) && $product->get_sku()) {
                echo ' (#' . esc_attr($product->get_sku()) . ')';
            }

                // allow other plugins to add additional product information here
                do_action('woocommerce_order_item_meta_start', $item_id, $item, $order, $plain_text);

                wc_display_item_meta($item);

                // allow other plugins to add additional product information here
                do_action('woocommerce_order_item_meta_end', $item_id, $item, $order, $plain_text);

            ?></td>
            <?php $unitcost = $order->get_item_meta($item_id, '_line_subtotal', true) / $item->get_quantity();?>

            <?php $linecost = $order->get_item_meta($item_id, '_line_total', true) / $item->get_quantity();?>

            <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($product->get_regular_price($regular_price, 2))); ?></td>
            
            <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
            <?php
            if (! $sent_to_admin) {
                ?>
            <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price((number_format($regular_price, 2) - $discount))); ?></td>
            <?php } ?>
            
            <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(apply_filters('woocommerce_email_order_item_quantity', $item->get_quantity(), $item)); ?></td>

            <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td>

        </tr>
        <?php
        } 
    }
    
    if ($show_purchase_note && is_object($product) && ( $purchase_note = $product->get_purchase_note() )) : ?>
        <tr>
            <td colspan="3" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-bottom:  0px solid #333333;border-left: none;font-size:13px;font-weight:normal;"><?php echo wp_kses_post(wpautop(do_shortcode($purchase_note))); ?></td>
        </tr>
    <?php endif; ?>

<?php endforeach; ?>
