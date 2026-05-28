<?php
/**
 * Order details table shown in emails.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-order-details.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 10.1.0
 */

defined('ABSPATH') || exit;

global $admin_arr, $email_heading_admin;

$text_align = is_rtl() ? 'right' : 'left';

do_action('woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email); ?>
<section style="padding: 0 35px;">
    <?php
    if ($email_heading_admin && $email_heading_admin != 'New customer order' && in_array($email_heading_admin, $admin_arr)) {
        ?>
        <div class="order_number" style="color: #000;font-size: 25px;font-weight: 600;"><p><?php printf('Order #%s', wp_kses_post($order->get_order_number())); ?> (<?php printf('<time datetime="%s">%s</time>', wp_kses_post($order->get_date_created()->format('c')), wp_kses_post(wc_format_datetime($order->get_date_created()))); ?>)</p>
        </div>
        <?php
    } elseif (! $sent_to_admin) { ?>
        <h2 style="color: #000;margin-top: 25px;font-size:25px;"><?php printf('Order <span style="color: #FBAE17;">#%s</span>', wp_kses_post($order->get_order_number())); ?> (<?php printf('<time datetime="%s">%s</time>', wp_kses_post($order->get_date_created()->format('c')), wp_kses_post(wc_format_datetime($order->get_date_created()))); ?>)</h2>
        <p style="font-size:18px;color:#000;font-weight:normal;">All transactions are in <span style="font-weight:600;"><?php echo get_woocommerce_currency(); ?></span></p>
    <?php } ?>
        
    <div style="margin-bottom: 40px;">
        <table class="td" cellspacing="0" cellpadding="6" width="100%" style="font-family: 'Manrope', sans-serif;border:0;"  border="0">
            <thead>
                <tr>
                    <th width="70%" style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php esc_html_e('Product', 'woocommerce'); ?></th>
                    <th style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php _e('Item Price', 'woocommerce'); ?></th>
                    <th style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php _e('You Saved', 'woocommerce'); ?></th>
                    <?php
                    if (! $sent_to_admin) {
                        ?>
                    <th style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php _e('Net Price', 'woocommerce'); ?></th>
                    <?php } ?>
                    <th style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php esc_html_e('Qty', 'woocommerce'); ?></th>
                    <th style="border: none;font-size:13px;font-weight:600;" class="td" scope="col" style="text-align:<?php echo esc_attr($text_align); ?>;"><?php esc_html_e('Amount', 'woocommerce'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                echo wc_get_email_order_items( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    $order,
                    array(
                        'show_sku'      => $sent_to_admin,
                        'show_image'    => false,
                        'image_size'    => array( 32, 32 ),
                        'plain_text'    => $plain_text,
                        'sent_to_admin' => $sent_to_admin,
                    )
                );
                ?>
            </tbody>
            <tfoot>
                <?php
                $item_totals = $order->get_order_item_totals();

                if ($item_totals) {
                    end($item_totals);
                    
                    global $saved;
                    $item_totals["saved"] = array(
                        "label" => "You Saved:",
                        "value" => wc_price($saved)
                    );
                    /*echo '<pre>';
                    print_r($item_totals);
                    echo '</pre>';*/
                    
                    $i = 0;
                    if ($sent_to_admin) {
                        foreach ($item_totals as $total) {
                            $i++;
                            if ($total['label']=='Subtotal:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } elseif ($total['label']=='Total:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#225FAC;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;color:#225FAC;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } elseif ($total['label']=='You Saved:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#FBAE17;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;color:#FBAE17;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } else { ?>
                                <tr style="border: none;">
                                    <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                    <td class="td" colspan="3" style="text-transform: uppercase;border: none;font-family: 'Montserrat', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                                </tr>
                            <?php }
                        }
                    } else{
                        foreach ($item_totals as $total) {
                            $i++;
                            if ($total['label']=='Subtotal:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;font-weight: 600;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } elseif ($total['label']=='Total:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#225FAC;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#225FAC;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } elseif ($total['label']=='You Saved:') {
                                ?>
                            <tr>
                                <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#FBAE17;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                <td class="td" colspan="3" style="text-transform: uppercase;font-weight: 600;color:#FBAE17;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                            </tr>
                                <?php
                            } else { ?>
                                <tr>
                                    <th class="td" scope="row" colspan="3" style="text-transform: uppercase;font-weight: 600;border: none;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>; <?php echo ( 1 === $i ) ? : ''; ?>"><?php echo wp_kses_post($total['label']); ?></th>
                                    <td class="td" colspan="3" style="text-transform: uppercase;line-height:20px;font-weight: 600;border: none;font-family: 'Manrope', sans-serif;font-size:16px;text-align:right; <?php echo ( 1 === $i ) ? 'border-top-width: 1px solid #333333;' : ''; ?>"><?php echo wp_kses_post($total['value']); ?></td>
                                </tr>
                            <?php }
                        }
                    }
                }
                if ($order->get_customer_note()) {
                    if ($sent_to_admin) { ?>
                        <tr>
                            <th class="td" scope="row" colspan="1" style="text-transform: uppercase;font-weight: 600;border-right:0px;font-family: 'Manrope', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>;"><?php esc_html_e('Note:', 'woocommerce'); ?></th>
                            <td class="td" colspan="4" style="text-transform: uppercase;font-weight: 600;font-family: 'Manrope', sans-serif;font-size:16px;text-align:<?php echo esc_attr($text_align); ?>;"><?php echo wp_kses_post(nl2br(wptexturize($order->get_customer_note()))); ?></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tfoot>
        </table>
    </div>
</section>

<?php do_action('woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email); ?>
