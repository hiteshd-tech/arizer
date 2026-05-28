<?php
/**
 * YITH WooCommerce EU VAT, OSS & IOSS
 *
 * Show country confirmation field
 *
 * @package       YITH\yith-woocommerce-eu-vat\templates\yith-eu-vat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} ?>

<p class="form-row ywev-country-confirmation terms" style="display: flex">
	<input type="checkbox" name="ywev-country-confirmation" id="ywev-country-confirmation">
	<?php /* translators: %s: country */ ?>
	<label for="ywev-country-confirmation" class="checkbox"><?php printf( esc_html__( 'I confirm that my base location is %s', 'yith-woocommerce-eu-vat' ), esc_attr( $country ) ); ?><span class="required">*</span></label>
</p>
