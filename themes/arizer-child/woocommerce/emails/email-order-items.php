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
 * @version 9.9.0
 */

defined('ABSPATH') || exit;
$site_id = get_current_blog_id();
$text_align = is_rtl() ? 'right' : 'left';
$total_items_count = count($items);
$i = 0;
global $saved;
$saved = 0;
if ($order->get_total_discount()> 0) {
    $saved += $order->get_total_discount();
}
foreach ($items as $item_id => $item) :
    $term_ids = wp_get_post_terms( $item->get_product_id(), 'product_cat', array('fields' => 'ids') );
    $productcate = $term_ids[0];
    //echo "<pre>";print_r($term_ids);
    //echo "term_ids".$term_ids[0];
    $product = $item->get_product();
    $i++;
    //$has_sale_price = get_post_meta($product->get_id(), "_sale_price", true) !== "";
    if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
        $has_sale_price = false;
    } else {
        $has_sale_price = get_post_meta( $product->get_id(), "_sale_price", true ) !== "";
    }
    //$regular_price = get_post_meta($product->get_id(), "_regular_price", true);
    //$product_test = wc_get_product( $post_id );
    //$regular_price =  $product->get_regular_price();
    if ( $product && $product instanceof WC_Product ) {
        $regular_price = $product->get_regular_price();
        $sale_price = get_post_meta($product->get_id(), "_sale_price", true);
    } else {
        $regular_price = 0;
        $sale_price = 0;
    }
    
    
    //$discount = $regular_price - ( $has_sale_price ? $sale_price : $regular_price );
    //$discount = $regular_price - ( $sale_price ? 0 : $regular_price );
    $unitcost = $order->get_item_meta($item_id, '_line_subtotal', true) / $item->get_quantity() ;
    $item_text = $order->get_item_meta($item_id, '_line_subtotal_tax', true) / $item->get_quantity() ;
    //echo 'cost'.$unitcost;
    if($sale_price){
        $discount = $regular_price - $sale_price;
        $net_price = $sale_price;      
    }
    else {
        $discount = 0;
        if($site_id == 8){
            $include_text_price = wc_get_price_including_tax( $product );
            if($include_text_price > 0){
                if($unitcost){
                    $net_price = ($unitcost + $item_text);
                } else {
                    $net_price = $include_text_price;
                }
            } else {
                $net_price = $regular_price;
            }
        } else {
            $net_price = $unitcost;
        }
    }
    $itemqty = $item->get_quantity();
    $itemtotalprice = $itemqty * $net_price;
    
   
    if($site_id == 9){
        if( $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
        $bundlepricenosale = $regular_price * $itemqty;
        //$bundlepriceonsale = $sale_price * $itemqty;
        $bundlepriceonsale = (number_format((int)$sale_price, 2) * number_format((int)$itemqty, 2));
      
    }
    } else{
        if( $productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
        $bundlepricenosale = $regular_price * $itemqty;
        //$bundlepriceonsale = $sale_price * $itemqty;
        $bundlepriceonsale = (number_format((int)$sale_price, 2) * number_format((int)$itemqty, 2));
      
    }
    }
    
    
    //$price_diff = ( $regular_price - $sale_price );//Get regular and sale price different
    if (wc_pb_is_bundled_order_item($item, $order)) :
    else :
        //if( $productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
        if($site_id == 9){
            if( $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                $discount = (number_format((int)$regular_price, 2) - number_format((int)$sale_price, 2));    
            }
            else{
                if($site_id == 8){ // Eu site Condition
                    $include_text_price = wc_get_price_including_tax( $product );
                    if($include_text_price > 0){
                        /*$sale_p = ($regular_price - $include_text_price);
                        $discount += ($sale_p * $item->get_quantity());*/
                        if($unitcost){
                            $text_price = $unitcost + $item_text;
                            $discount += (($regular_price - $text_price) * $item->get_quantity());
                        } else {
                            $sale_p = ($regular_price - $include_text_price);
                            $discount += ($sale_p * $item->get_quantity());
                        }
                    } else {
                        $discount = 0;
                    }
                } else {
                    $discount = (number_format((int)$regular_price, 2) - number_format((int)$unitcost, 2));
                }
            }
        } else {
            if($productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                $discount = (number_format((int)$regular_price, 2) - number_format((int)$sale_price, 2));    
            }
            else{
                if($site_id == 8){ // Eu site Condition
                    $include_text_price = wc_get_price_including_tax( $product );
                    if($include_text_price > 0){
                        /*$sale_p = ($regular_price - $include_text_price);
                        $discount += ($sale_p * $item->get_quantity());*/
                        if($unitcost){
                            $text_price = $unitcost + $item_text;
                            $discount += (($regular_price - $text_price) * $item->get_quantity());
                        } else {
                            $sale_p = ($regular_price - $include_text_price);
                            $discount += ($sale_p * $item->get_quantity());
                        }
                    } else {
                        $discount = 0;
                    }
                } else {
                    $discount = (number_format((int)$regular_price, 2) - number_format((int)$unitcost, 2));
                }
            }
        }
        
        
       // $saved += $discount * $item->get_quantity();
        if ($product->product_type != 'wgm_gift_card') {
            if($site_id == 8){
                $saved += $discount * $item->get_quantity();
            }  else {
                $saved += $discount;
            }
        }
    endif;
 // $discount;
    $borderRadiousBottomRight = $borderRadiousBottomLeft = $borderRadiousTopRight = $borderRadiousTopLeft = '';
    if (apply_filters('woocommerce_order_item_visible', true, $item)) {
        $borderBottom = $total_items_count == $i ? 'border-bottom: 0px solid #ddd;' : 'border-bottom: 0px;';
        
        if ($sent_to_admin) { 
            if ( $product && $product instanceof WC_Product ) {
                $pro_type = $product->get_type();
            } else{
                $pro_type = "";
            }
            
            if( $pro_type != 'bundle' ) {
               ?>
            <tr class="<?php echo esc_attr(apply_filters('woocommerce_order_item_class', 'order_item', $item, $order)); ?>">
            <td width="70%" class="td" style="text-align:<?php echo esc_attr($text_align); ?>; <?php echo wp_kses_post($borderBottom.$borderRadiousBottomLeft.$borderRadiousTopLeft); ?> vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;border-right: medium none;padding-left:12px; background-color: #fff; word-wrap:break-word;font-size:16px;font-weight:normal;border-bottom: 1px solid #000 !important;"><?php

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
            <?php
                if ($product->product_type == 'wgm_gift_card') { 
                    $regular_price = $unitcost;
                    $discount = wp_kses_post(wc_price(0));
                }
            ?>
            <?php if($site_id == 8){ 
                $original_product = wc_get_product( $product->get_id() ); ?>
                <td class="td admin_regular_price" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wc_price($original_product->get_regular_price()) ?></td>
            <?php } else {?>
            <td class="td admin_regular_price" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td>
            <?php } ?>
            <?php  
            //echo 'product cate: '.$productcate;
            if($site_id == 9){
                if( $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                    if($sale_price == '' )  { ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price(0)); ?></td>
                            <?php } 
                            elseif ($sale_price == 0 ){ ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td>
                        <?php } 
                            else { ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                    <?php } 
                }
                else{ ?>
                    <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                <?php
                }
            } else {
                if( $productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                    if($sale_price == '' )  { ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price(0)); ?></td>
                            <?php } 
                            elseif ($sale_price == 0 ){ ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td>
                        <?php } 
                            else { ?>
                        <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                    <?php } 
                }
                else{ ?>
                    <td class="td admin_discount" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                <?php
                }
            }
            
            /*if (! $sent_to_admin) {
                ?>
            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price((number_format($regular_price, 2) - $discount))); ?></td>
            <?php }*/ ?>
            
            <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(apply_filters('woocommerce_email_order_item_quantity', $item->get_quantity(), $item)); ?></td>

            <!--<td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td>-->
            <?php 
            if($site_id == 9){
                if($productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25){ 
                    if ($sale_price == '' )  { ?>
                        <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepricenosale)); ?></td> <!-- Amount -->        
                <?php }
                else { ?>
                        <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepriceonsale)); ?></td> <!-- Amount -->           
                <?php }?>
                <?php }
                else{?>
                    <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($itemtotalprice)); ?></td> <!-- Amount -->
                <?php }
            } else {
                if($productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25){ 
                    if ($sale_price == '' )  { ?>
                        <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepricenosale)); ?></td> <!-- Amount -->        
                <?php }
                else { ?>
                        <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepriceonsale)); ?></td> <!-- Amount -->           
                <?php }?>
                <?php }
                else{?>
                    <td class="td" style="border-bottom: 1px solid #000 !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($itemtotalprice)); ?></td> <!-- Amount -->
                <?php }
            }
            ?>
        </tr>
        <?php
            }
        }
        else{
            $pro_type = $product->get_type();
            if( $pro_type != 'bundle' ) { ?>
            <tr class="<?php echo esc_attr(apply_filters('woocommerce_order_item_class', 'order_item', $item, $order)); ?>">
                <td width="70%" class="td" style="text-align:<?php echo esc_attr($text_align); ?>; <?php echo wp_kses_post($borderBottom.$borderRadiousBottomLeft.$borderRadiousTopLeft); ?> vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;border-right: medium none; background-color: #fff; word-wrap:break-word;font-size:16px;line-height:20px;font-weight:normal;padding-left:12px;border-bottom: 1px solid #ddd !important;"><?php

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

                ?></td> <!-- Product Name -->
                <?php $unitcost = $order->get_item_meta($item_id, '_line_subtotal', true) / $item->get_quantity();?>

                <?php $linecost = $order->get_item_meta($item_id, '_line_total', true) / $item->get_quantity();?>
                <?php if($site_id == 8){ 
                    $original_product = wc_get_product( $product->get_id() ); ?>
                    <td class="td notadmin_regular_price" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wc_price($original_product->get_regular_price()) ?></td> <!-- Item Price -->
                <?php } else {?>
                <td class="td notadmin_regular_price" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td> <!-- Item Price -->
                <?php } ?>
                <?php  
            if($site_id == 9){
                if( $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                    if($sale_price == '' )  { ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price(0)); ?></td>
                    <?php } elseif ($sale_price == 0 ){ ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td>
                    <?php } else { ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                    <?php } 
                }
                else{ ?>
                    <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                <?php
                }
            } else {
                if( $productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25 ) {
                    if($sale_price == '' )  { ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price(0)); ?></td>
                    <?php } elseif ($sale_price == 0 ){ ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($regular_price)); ?></td>
                    <?php } else { ?>
                        <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                    <?php } 
                }
                else{ ?>
                    <td class="td admin_discount" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(wc_price($discount)); ?></td>
                <?php
                }
            }
             ?>

                <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($net_price)); ?></td> <!-- Net Price -->

                <td class="td" style="border-bottom: 1px solid #ddd !important;text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom); ?>border-right: medium none;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo wp_kses_post(apply_filters('woocommerce_email_order_item_quantity', $item->get_quantity(), $item)); ?></td> <!-- QTY -->
                <?php 
                if($site_id == 9){
                    if($productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25){ 
                        if ($sale_price == '' )  { ?>
                            <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepricenosale)); ?></td> <!-- Amount -->        
                    <?php }
                    else { ?>
                            <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepriceonsale)); ?></td> <!-- Amount -->           
                    <?php }?>
                    <?php }
                    else{?>
                        <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($itemtotalprice)); ?></td> <!-- Amount -->
                    <?php }
                } else {
                    if($productcate == 379 || $productcate == 15 || $productcate == 407 || $productcate == 113 || $productcate == 25){ 
                        if ($sale_price == '' )  { ?>
                            <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepricenosale)); ?></td> <!-- Amount -->        
                    <?php }
                    else { ?>
                            <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($bundlepriceonsale)); ?></td> <!-- Amount -->           
                    <?php }?>
                    <?php }
                    else{?>
                        <td class="td" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-left: 0px solid #000;border-top: 0px solid #000;font-size:13px;<?php //echo wp_kses_post($borderBottom.$borderRadiousBottomRight.$borderRadiousTopRight); ?>border-right:0px solid #000;background-color: #fff;font-family: 'Manrope', sans-serif;font-weight:normal;"><?php echo (wc_price($itemtotalprice)); ?></td> <!-- Amount -->
                    <?php }
                }
                ?>
            </tr>
            <?php
            }
        } 
    }
    
    if ($show_purchase_note && is_object($product) && ( $purchase_note = $product->get_purchase_note() )) : ?>
        <tr>
            <td colspan="3" style="text-align:<?php echo esc_attr($text_align); ?>; vertical-align:middle; border-bottom:  0px solid #333333;border-left: none;font-size:13px;font-weight:normal;"><?php echo wp_kses_post(wpautop(do_shortcode($purchase_note))); ?></td>
        </tr>
    <?php endif; ?>

<?php endforeach; ?>
