<?php
/**
 * Customer refunded order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-refunded-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<div style="padding: 20px 0px 0px 0px;">
<section style="padding: 0 35px;">
<?php /* translators: %s: Customer first name */ ?>
<div style="color: #000;font-size: 40px;font-weight: 600;line-height:normal;"><p><?php printf( esc_html__( 'Hi %s,', 'woocommerce' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p>

<?php
if ( $partial_refund ) { 
	/* translators: %s: Site title */
	//printf( esc_html__( 'Your order on %s has been partially refunded. There are more details below for your reference:', 'woocommerce' ), wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ) ); // phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped
    ?>
    <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your partial refund has been processed</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span> has been fully refunded and will be rembursed using the same payment method used to complete this transaction.</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Please be aware it can take up to 5 business days for the funds to show up in your account. </p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
	<p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
<?php
} else {
	/* translators: %s: Site title */
	?><p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;"><?php printf( esc_html__( 'Your order on %s has been refunded.', 'woocommerce' ), wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ) );  // phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped ?> </p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span> has been fully refunded and will be rembursed using the same payment method used to complete this transaction.</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Please be aware it can take up to 5 business days for the funds to show up in your account. </p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
	<p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
	<p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
<?php
}
?>
</p></div>
</section>
<?php

/*
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
?>

<?php
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}?>
</div>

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

<?php
/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email );
