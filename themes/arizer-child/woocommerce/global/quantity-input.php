<?php
/**
 * Product quantity inputs
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/global/quantity-input.php.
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
 *
 * @var bool   $readonly If the input should be set to readonly mode.
 * @var string $type     The input type attribute.
 */

defined('ABSPATH') || exit;

global $product, $wpdb, $wocoommerce;
//echo $product->product_type;
//echo "<pre>";print_r($product);
if(!empty($product)){    
    $product_id = $product->get_id();
}
if ($max_value && $min_value === $max_value) {
    ?>
    <div class="quantity hidden">
        <input type="hidden" id="<?php echo esc_attr($input_id); ?>" class="qty" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($min_value); ?>" />
    </div>
    <?php
} else {
    /* translators: %s: Quantity. */
    $label = ! empty($args['product_name']) ? sprintf(esc_html__('Qty.', 'woocommerce'), wp_strip_all_tags($args['product_name'])) : esc_html__('Quantity', 'woocommerce');
    $readonly='';
    $fre_product=0;
    if (isset($args['free_product']) && $args['free_product']==1) {
        $readonly='disabled';
        $fre_product=1;
    }//BOGO
    ?>
    <div class="quantity">
        <?php do_action('woocommerce_before_quantity_input_field'); ?>
        <!-- CWS Edit -->
        <?php //if ( (is_product() && is_single()) || is_page(88) ) { ?>
            <label class="screen-reader-text1" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_attr($label); ?></label>
        <?php //} ?>
        <!-- CWS Edit -->
        <!-- BOGO -->
        <?php $site_id = get_current_blog_id();
        if($site_id != 5 && !empty($product) ){
            if($product_id != 20210139211){
                if($product_id != 20210481016){
                    if($product->get_type() == 'bundle'){
                        $bundled_items = $product->get_bundled_items();
                        if ( ! empty( $bundled_items ) ) { ?>
                            <div class="bundle_child_item">
                                <ul>
                                <?php foreach ( $bundled_items as $bundled_item ) {
                                    $bundle_id = $bundled_item->product_id;
                                    $bundle_item_table =  $wpdb->prefix.'woocommerce_bundled_items';
                                    $bundle_itemmeta_table =  $wpdb->prefix.'woocommerce_bundled_itemmeta';
                                    $raw_bundled_item = $wpdb->get_results( "SELECT bundled_item_id
                                    FROM $bundle_item_table
                                    WHERE product_id = $bundle_id" );
                                    
                                    $bundled_item_id = $raw_bundled_item[0]->bundled_item_id;

                                    $raw_bundled_itemmeta = $wpdb->get_results( "SELECT meta_value
                                    FROM $bundle_itemmeta_table
                                    WHERE bundled_item_id = $bundled_item_id AND meta_key ='quantity_default'" );
                                    
                                    $bundle_item_meta = $raw_bundled_itemmeta[0]->meta_value;
                                ?>
                                    <li>
                                        <a href="javascript:void(0);" class="<?php echo 'bundle_child_'.$bundle_id;?> bundle_items" data-id="<?php echo $bundle_id?>"><?php echo get_the_title($bundle_id).' x '.$bundle_item_meta; ?></a>
                                    </li>
                                    <?php 
                                }?>
                                </ul>
                            </div>
                    <?php  
                        }
                    }
                }
            } 
        }?>
        <input type="button" value="-" class="qty_button minus" freeid="<?php echo esc_attr($fre_product); ?>" proid="<?php echo esc_attr($product_id); ?>" c_key="<?php echo ( isset($c_key) && !empty($c_key) && $fre_product==0 ) ? $c_key : '' ; ?>" <?php echo $readonly?> />
        <input
            type="number"
            id="<?php echo esc_attr($input_id); ?>"
            class="<?php echo esc_attr(join(' ', (array) $classes)); ?>"
            step="<?php echo esc_attr($step); ?>"
            min="<?php echo esc_attr($min_value); ?>"
            max="<?php echo esc_attr(0 < $max_value ? $max_value : ''); ?>"
            name="<?php echo esc_attr($input_name); ?>"
            value="<?php echo esc_attr($input_value); ?>"
            title="<?php echo esc_attr_x('Qty', 'Product quantity input tooltip', 'woocommerce'); ?>"
            size="4"
            inputmode="<?php echo esc_attr($inputmode); ?>" readonly="readonly" />

        <input type="button" value="+" class="qty_button plus" freeid="<?php echo esc_attr($fre_product); ?>" proid="<?php echo esc_attr($product_id); ?>" c_key="<?php echo ( isset($c_key) && !empty($c_key) && $fre_product==0 ) ? $c_key : '' ; ?>" <?php echo $readonly?> />
        
        <!-- BOGO -->
        <?php do_action('woocommerce_after_quantity_input_field'); ?>
    </div>
    <?php
}
