<?php
/**
 * Email Addresses
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-addresses.php.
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

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$text_align = is_rtl() ? 'right' : 'left';
$address    = $order->get_formatted_billing_address();
$shipping   = $order->get_formatted_shipping_address();

?>
<div style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></div>
<section style="padding: 0 35px;">
	<table id="addresses" cellspacing="0" cellpadding="0" style="width: 100%; vertical-align: top; margin-bottom: 40px; padding:0;padding-top:15px;" border="0">
		<tr>
			<td style="text-align:<?php echo esc_attr( $text_align ); ?>; border:0; padding:0;" valign="top" width="50%">
				<h2 style="color: #000;font-family: 'Manrope', sans-serif;font-size: 25px;margin-left:12px;margin-bottom: 0px;font-weight: 700;"><?php esc_html_e( 'Billing address', 'woocommerce' ); ?></h2>

				<address class="address" style="border: none;font-size: 16px;font-family: 'Manrope', sans-serif;font-weight:normal;">
					<?php echo wp_kses_post( $address ? $address : esc_html__( 'N/A', 'woocommerce' ) ); ?>
					<?php if ( $order->get_billing_phone() ) : ?>
						<br/><?php echo esc_html( $order->get_billing_phone() ); ?>
					<?php endif; ?>
					<?php if ( $order->get_billing_email() ) : ?>
						<br/><?php echo esc_html( $order->get_billing_email() ); ?>
					
					<?php endif; ?>
				</address>
			</td>
			<?php if ( ! wc_ship_to_billing_address_only() && $order->needs_shipping_address() && $shipping ) : ?>
				<td style="padding-left: 10px!important;border-top:none;border-right:none;border-bottom:none;text-align:<?php echo esc_attr( $text_align ); ?>; padding:0;" valign="top" width="50%">
					<h2 style="color: #000;font-family: 'Manrope', sans-serif;font-size: 25px;margin-left:12px;margin-bottom: 0px;font-weight: 700;"><?php esc_html_e( 'Shipping address', 'woocommerce' ); ?></h2>

					<address class="address" style="font-size: 16px;font-family: 'Manrope', sans-serif;border: none;font-weight:normal;"><?php echo wp_kses_post( $shipping ); ?></address>
				</td>
			<?php endif; ?>
		</tr>
	</table>
</section>
