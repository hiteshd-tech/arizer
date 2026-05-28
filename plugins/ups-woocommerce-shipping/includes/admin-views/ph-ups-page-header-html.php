<?php
/**
 * Page header for WooCommerce UPS Shipping Plugin.
 *
 * @package ups-woocommerce-shipping
 */

defined( 'ABSPATH' ) || exit;

$header_name = __('WooCommerce UPS Shipping Plugin with Print Label', 'ups-woocommerce-shipping');
$logo_url    = plugins_url( 'ups-woocommerce-shipping' ) . '/resources/images/PH_Logo.png';

?>
<div class="ph_ups_logo_header">
	<img src="<?php echo esc_url( $logo_url ); ?>" class="ph_logo">
		<h2 class="plugin_name">
			<?php esc_html_e( $header_name ); ?>
		</h2>
	<hr/>
</div>