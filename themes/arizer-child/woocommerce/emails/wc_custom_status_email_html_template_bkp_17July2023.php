<?php
/**
 * Custom status email
 *
 * @author
 */

if (! defined('ABSPATH')) {
    exit;
} // Exit if accessed directly ?>

<?php do_action('woocommerce_email_header', $email_heading, $email); ?>

<?php
    if($email_heading == 'Canada-Warranty-Post-Express') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the warranty and shipped via <span style="font-weight:600;">Canada Post Express</span> with delivery in 4-8 business days (pending Customs).</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your Canada Post Express tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }

    if($email_heading == 'USPS-Warranty') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with USPS. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your <span style="font-weight:600;">USPS</span> tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }
    /*if($email_heading == 'EU-Warranty-No Charge') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with DPD. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }
    if($email_heading == 'AU-Warranty-No Charge') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with Australia Post. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your <span style="font-weight:600;">Australia Post</span> tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }*/
?>

<?php 
if($email_heading == 'Order Shipped' ) { ?>
<section style="padding: 20px 35px 0 35px;">
    <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
    <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your order has shipped</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just a heads up, we have shipped order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span></p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your carrier tracking number can be found below.</p>
</section>
<?php
}
if( $email_heading == 'Shipped - Eshipper - USA'){ ?>
<section style="padding: 20px 35px 0 35px;">
    <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
    <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your order has shipped</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just a heads up, we have shipped order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span></p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your carrier tracking number can be found below.</p>
</section>
<?php }

if ($custom_info != '' && $email_heading != 'Order Shipped') {
    ?> 

<div style="padding: 20px 35px 0px 35px;">

  <div style="color: #000;font-size: 18px;font-weight: 500;"><?php echo wp_kses_post($custom_info); ?></div>

</div>
<?php }  ?>



<?php
$post = get_page_by_path($order->get_status(), OBJECT, 'wc_custom_statuses');
$recipients = get_post_meta($post->ID, '_email_recipients', true);
if ($recipients == 'custom') {
    $sent_to_admin = true;
}
?>
<?php if ($order_info) { ?>
    <?php  /**
  * @hooked WC_Emails::order_details() Shows the order details table.
  * @hooked WC_Emails::order_schema_markup() Adds Schema.org markup.
  * @since 2.5.0
  */
    ?>
<div style="padding: 20px 0px 0px 0px;">
    <?php do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);?>
</div>
    <?php
 /**
  * @hooked WC_Emails::order_meta() Shows order meta data.
  */
  //echo "sent_to_admin".$sent_to_admin;
    if (!$sent_to_admin) {
        ?>
 <div style="padding: 20px 0px 0px 0px;">
        <?php do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);?>
</div>
        <?php
    }
    if ($custom_info != '' && $email_heading == 'Order Shipped') {
        ?> 
<div style="padding: 0px 35px 0px 35px;">
  <div style="color: #000;font-size: 18px;font-weight: 500;"><?php echo wp_kses_post($custom_info); ?></div>

</div>
    <?php }
 /**
  * @hooked WC_Emails::customer_details() Shows customer details
  * @hooked WC_Emails::email_address() Shows email address
  */
    ?>
 <div style="padding: 20px 0px 0px 0px;">
    <?php do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email); ?>
</div>
<?php } ?>

<?php
if ($email_heading == 'Order Shipped' || $email_heading == 'Canada-Warranty-Post-Express' || $email_heading == 'USPS-Warranty') { ?>
<table border="0" cellpadding="0" cellspacing="0" class="templateContainer" width="100%" style="max-width:640px !important;">
            <tbody>
                <tr>
                    <td id="templateBody" valign="top" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;background-image:none;background-repeat:no-repeat;background-position:center;background-size:auto;border-top-width:0;border-bottom-width:0;padding-top:0px;padding-bottom:0px;background-color:#DDDCDB;">
                        <table border="0" cellpadding="0" cellspacing="0" class="mcnImageGroupBlock" width="100%" style="border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                            <tbody class="mcnImageGroupBlockOuter">
                                <tr>
                                    <td class="mcnImageGroupBlockInner" valign="top" style="padding-top:9px;padding-bottom:9px;padding-right:9px;padding-left:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                        <table align="left" border="0" cellpadding="0" cellspacing="0" class="mcnImageGroupContentContainer" width="100%" style="border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="mcnTextContent" valign="top" style="padding-top:0;padding-bottom:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:9px;line-height:100%;text-align:center;">
                                                        <table align="center" border="0" cellpadding="0" cellspacing="0" class="mcnTextContentContainer" width="100%" style="width:550px;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <table border="0" cellpadding="0" cellspacing="0" class="mcnTextContentContainer" width="100%" style="width:550px;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;margin-top:25px;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td class="mcnTextContent" valign="top" style="vertical-align: middle;padding-top:0;width:40%;padding-bottom:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:18px;line-height:125%;text-align:left;">
                                                                                        <div class="account-side" style="margin-right:20px;">
                                                                                            <div class="Shipping-box" style="text-align:left;padding:15px 0px 15px 0px;border-width:0px;border-style:solid;border-color: #165bad;border-radius: 10px;color:#000;margin-bottom:15px;width: 160px;float: left;">
                                                                                                <div class="shipping-text"><a href="mailto:service@arizer.com" target="_blank" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;font-family: 'Manrope', sans-serif;font-size:25px;color:#000;font-weight:500;text-decoration:none;line-height: normal;">Service</a>
                                                                                                </div>
                                                                                                <div class="account-email-text"><a href="mailto:service@arizer.com" target="_blank" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;font-family: 'Manrope', sans-serif;font-size:16px;color: #000;line-height: normal;font-weight:normal;text-decoration:none;">service@arizer.com</a>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="mcnTextContent" valign="top" style="padding-top:0;width:60%;padding-bottom:16px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:18px;line-height:125%;text-align:right;vertical-align: middle;">
                                                                                        <div id="award-text" style="font-size:18px;letter-spacing:0.5px;line-height:18px;margin-left: 0px;">
                                                                                            <p style="margin:10px 0px;padding:0px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#000;font-family: 'Manrope', sans-serif;font-size:16px;text-align:left;">Have questions about our products, website, or an order you placed? <br><span style="font-weight:600;">We're here to help!</span></p>
                                                                                            <br>
                                                                                            <p style="margin:0px 0 0px 0;padding:0;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#000;font-family: 'Manrope', sans-serif;font-size:16px;text-align:left;">Email Us, or Visit our <a href="https://arizer.com/support" style="text-decoration: underline;color: #165bad;" target="_blank">Support</a> page for product information, quick-start tutorial videos, and more!</p>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
<?php } ?>
<?php do_action('woocommerce_email_footer'); ?>