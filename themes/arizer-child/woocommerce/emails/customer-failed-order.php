<?php
/**
 * Customer failed order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-failed-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 9.8.0
 */

use Automattic\WooCommerce\Utilities\FeaturesUtil;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$email_improvements_enabled = FeaturesUtil::feature_is_enabled( 'email_improvements' );

/**
 * Hook for the woocommerce_email_header.
 *
 * @hooked WC_Emails::email_header() Output the email header
 * @since 3.7.0
 */
do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php echo $email_improvements_enabled ? '<div class="email-introduction">' : ''; ?>
<div class="failorder_content" style="padding:35px 35px 0px 35px;">
<p style="font-size: 20px; font-weight:bold;">
<?php
if ( ! empty( $order->get_billing_first_name() ) ) {
	/* translators: %s: Customer first name */
	printf( esc_html__( 'Hi %s,', 'woocommerce' ), esc_html( $order->get_billing_first_name() ) );
} else {
	printf( esc_html__( 'Hi,', 'woocommerce' ) );
}
?>
</p>
<p><?php esc_html_e( "Unfortunately, we couldn't complete your order due to an issue with your payment method.", 'woocommerce' ); ?></p>
<?php /* translators: %s: Site title */ ?>
<p><?php //printf( esc_html__( "If you'd like to continue with your purchase, please return to %s and try a different method of payment.", 'woocommerce' ), esc_html( $blogname ) ); ?></p>
<p><strong>If you're receiving an error message at checkout it could be due to one of the following issues:</strong></p>

<p><strong>Missing or Incorrect Information</strong></p>
<p>If the billing address/information you entered on our website does not match the billing address/information your credit card provider has on file, this can cause transactions to be declined.  Double check to make sure you've entered all of your billing address/information correctly, the exact same as it is listed on file with your payment provider.
Payment Method Not Accepted</p>

<p><strong>Payment Method Not Accepted</strong></p>
<p>If you are trying to pay using a method of payment we do not accept, this can cause transactions to be declined.  Please let us know what payment method you're trying to use (i.e. Visa, MasterCard, American Express, PayPal, etc), so we can confirm if we accept it or not.</p>

<p><strong>International Restrictions</strong></p>
<p>If you're ordering from outside of Canada some payment providers place restrictions on international purchases which can cause transactions to be declined.  You may need to contact your payment provider to ensure your card can be used for international purchases.</p>

<p><strong>Insufficient Funds</strong></p>
<p>If your payment method does not have sufficient funds available for the purchase, this can cause transactions to be declined.  You may need to contact your payment provider to ensure you have sufficient funds available for the purchase you're trying to make.</p>

<p><strong>Security Measures</strong></p>
<p>To protect ourselves against fraudulent transactions, after a number of failed payment attempts our website automatically blocks your credit card purchases for 24 hours.  If your order has been declined multiple times, you may need to wait 24 hours before you can try again</p>

<p><i>Completing the transaction with a free PayPal account, even if with the same card, usually bypasses any issues.</i></p>
<p>Please note that if your transaction was declined for any reason you have not been charged by Arizer, but it is possible a temporary hold has been placed. Any charges you see will be reconciled within a few business days.</p>
<p>For further support please simply reply to this email.</p>

<p><?php esc_html_e( 'Your order details are as follows:', 'woocommerce' ); ?></p>
<?php echo $email_improvements_enabled ? '</div>' : ''; ?>
</div>
<?php
/**
 * Hook for the woocommerce_email_order_details.
 *
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Hook for the woocommerce_email_order_meta.
 *
 * @hooked WC_Emails::order_meta() Shows order meta data.
 * @since 1.0.0
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );

/**
 * Hook for woocommerce_email_customer_details.
 *
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 * @since 1.0.0
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo $email_improvements_enabled ? '<table border="0" cellpadding="0" cellspacing="0" width="100%"><tr><td class="email-additional-content">' : '';
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
	echo $email_improvements_enabled ? '</td></tr></table>' : '';
}

/**
 * Hook for the woocommerce_email_footer.
 *
 * @hooked WC_Emails::email_footer() Output the email footer
 * @since 3.7.0
 */
do_action( 'woocommerce_email_footer', $email );
