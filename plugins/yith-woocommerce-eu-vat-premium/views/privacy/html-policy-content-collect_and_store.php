<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase
/**
 * Policy content view - collect and store.
 *
 * @package YITH\EUVAT
 */

?>

<p><?php echo wp_kses_post( _x( 'While you visit our site, we collect information about you during the checkout process on our store. We’ll track:', 'Privacy Policy Content', 'yith-woocommerce-advanced-reviews' ) ); ?></p>

<ul>
	<li><?php echo wp_kses_post( _x( 'EU VAT number:  we’ll use this to, for example, if a company has a valid VAT number, the purchase will not be charged by any VAT', 'Privacy Policy Content', 'yith-woocommerce-eu-vat' ) ); ?></li>
	<li><?php echo wp_kses_post( _x( 'Location and IP address: we’ll use this for purposes like estimating taxes', 'Privacy Policy Content', 'yith-woocommerce-eu-vat' ) ); ?></li>
</ul>

<p><?php echo wp_kses_post( _x( 'When you purchase from us, we’ll ask you to provide information including your location and eu vat. We’ll use this information for purposes, such as, to:', 'Privacy Policy Content', 'yith-woocommerce-eu-vat' ) ); ?></p>
<ul>
	<li><?php echo wp_kses_post( _x( 'Set up the reverse charge amount of the order in case your company has a valid VAT', 'Privacy Policy Content', 'yith-woocommerce-eu-vat' ) ); ?></li>
	<li><?php echo wp_kses_post( _x( 'Set up the confirmation country of the order in case the geolocalization does not match with the country selected', 'Privacy Policy Content', 'yith-woocommerce-eu-vat' ) ); ?></li>
</ul>
