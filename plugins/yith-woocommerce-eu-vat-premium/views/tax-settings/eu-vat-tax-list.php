<?php
/**
 * YWAR_Review_Report
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\templates\admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

$rates = [];
$tax_classes = WC_Tax::get_tax_classes(); // Retrieve all tax classes.
if ( !in_array( '', $tax_classes ) ) { // Make sure "Standard rate" (empty class name) is present.
	array_unshift( $tax_classes, '' );
}
foreach ( $tax_classes as $tax_class ) { // For each tax class, get all rates.

	$taxes = WC_Tax::get_rates_for_tax_class( $tax_class );

	$rates = array_merge( $rates, $taxes );
}
$eu_vat_tax_used_list = get_option( 'ywev_eu_vat_tax_list', array() );

$rates_formatted = array();

foreach ( $rates as $rate ) {

	if ( ! YITH_YWEV()->is_eu_country_code( $rate->tax_rate_country ) ){
		continue;
	}

	$rates_formatted[] = $rate;
}

?>
<tr valign="top">
	<td class="forminp plugin-option">
		<?php if ( $rates_formatted ) : ?>
			<div class="tax-class-table">
				<table id="eu_vat_selection" class="wp-list-table striped table-view-list posts yith-plugin-ui__wp-list-auto-h-scroll">
					<thead>
					<tr>
						<th class="country-code"><?php esc_html_e( 'Country Code', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="state-code"><?php esc_html_e( 'State Code', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="post-code"><?php esc_html_e( 'ZIP/Postcode', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="city"><?php esc_html_e( 'City', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="rate"><?php esc_html_e( 'Rate %', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="tax-class"><?php esc_html_e( 'Tax class', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="tax-name"><?php esc_html_e( 'Tax Name', 'yith-woocommerce-eu-vat' ); ?></th>
						<th class="select-tax"><?php esc_html_e( 'VAT Exemption', 'yith-woocommerce-eu-vat' ); ?></th>
					</tr>
					</thead>
					<tbody id="rates">
					<?php foreach ( $rates_formatted as $rate ) { ?>
						<tr>
							<td class="country-code">
								<?php echo esc_attr( $rate->tax_rate_country ); ?>
							</td>

							<td class="state-code">
								<?php echo esc_attr( $rate->tax_rate_state ); ?>
							</td>

							<td class="post-code">
								<?php
								$locations = $wpdb->get_col( $wpdb->prepare( "SELECT location_code FROM {$wpdb->prefix}woocommerce_tax_rate_locations WHERE location_type='postcode' AND tax_rate_id = %d ORDER BY location_code", $rate->tax_rate_id ) );//phpcs:ignore --Call directly database is discouraged

								echo esc_attr( implode( '; ', $locations ) );
								?>
							</td>

							<td class="city">
								<?php
								$locations = $wpdb->get_col( $wpdb->prepare( "SELECT location_code FROM {$wpdb->prefix}woocommerce_tax_rate_locations WHERE location_type='city' AND tax_rate_id = %d ORDER BY location_code", $rate->tax_rate_id ) );//phpcs:ignore --Call directly database is discouraged
								echo esc_attr( implode( '; ', $locations ) );
								?>
							</td>

							<td class="rate">
								<?php echo esc_attr( $rate->tax_rate ); ?>
							</td>
							<td class="tax-class">
								<?php echo $rate->tax_rate_class ? esc_html( $rate->tax_rate_class ) : esc_html__( 'Standard', 'yith-woocommerce-eu-vat' ); ?>
							</td>
							<td class="tax-name">
								<?php echo esc_attr( $rate->tax_rate_name ); ?>
							</td>

							<td class="select-tax">

								<?php $is_enabled = isset( $eu_vat_tax_used_list[ $rate->tax_rate_id ] ) ? 'yes' : 'no'; ?>

								<?php echo yith_plugin_fw_get_field( array(
									'type'  => 'onoff',
									'id'    => 'ywev-eu-vat-tax-list-on-off',
									'class' => 'ywev-eu-vat-tax-list-on-off',
									'name' => 'ywev_eu_vat_tax_list['. esc_attr( $rate->tax_rate_id ) . ']',
									'value' => $is_enabled,
									'default' => 'yes',
								)); ?>

							</td>
						</tr>
						<?php
					}
					?>
					</tbody>

				</table>
			</div>
		<?php else : ?>
			<?php do_action( 'ywev_empty_tax_table_state_action' ); ?>
		<?php endif; ?>
	</td>
</tr>

