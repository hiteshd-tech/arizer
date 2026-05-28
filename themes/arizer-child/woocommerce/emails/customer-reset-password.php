<?php
/**
 * Customer Reset Password email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-reset-password.php.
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

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>

<?php do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php /* translators: %s: Customer first name */ ?>
<div style="padding: 20px 0px 0px 0px;color: #000;font-size: 16px;font-weight: 600;  font-family: 'Manrope'; "> 
<section style="padding: 0 35px;">
    <p style="color: #000;font-size: 25px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><span style="font-size:35px;color:#000;"></span><?php printf( esc_html__( '%s', 'woocommerce' ), esc_html( $user_login ) ); ?></p>
    <?php /* translators: %s: Store name */ ?>
    <p style="color: #000;font-size: 30px;font-weight: 500;line-height:normal;margin-top:5px;">A password reset has been requested</p>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">A request has been made to reset your Arizer Account password.If this was a mistake, ignore this email and no changes will occur.</p>
    <?php /* translators: %s Customer username */ ?>
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;"><?php printf( esc_html__( 'Username: %s', 'woocommerce' ), esc_html( $user_login ) ); ?></p> 
    <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">To complete your password reset please click below.</p>
        <p style="font-family:'Manrope',sans-serif;margin:0 0 16px;padding-bottom: 20px;padding-top: 5px;"><a style="font-weight:normal;font-family:'Manrope',sans-serif;text-decoration: none;color:#fff;background-color:#225fac;padding:20px;text-transform:uppercase;width: 100%;border-radius: 9px;font-weight: 600;display: block;max-width: 250px;text-align: center;" class="link" href="<?php echo esc_url( add_query_arg( array( 'key' => $reset_key, 'id' => $user_id ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) ) ); ?>"><?php // phpcs:ignore ?>
            <?php esc_html_e( 'RESET PASSWORD', 'woocommerce' ); ?>
        </a>

    </p>
</section>
</div>
<div style="padding: padding: 20px 35px 0px 35px;">
    <?php
if ( $additional_content ) {
    echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}?>
<?php
/**
 * Show user-defined additional content - this is set in each email's settings.
 */
?>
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
</div>
<?php

do_action( 'woocommerce_email_footer', $email );
