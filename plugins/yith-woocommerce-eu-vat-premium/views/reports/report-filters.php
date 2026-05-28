<?php
/**
 * Admin View: Report EU VAT taxes
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\templates\report
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$date_filter_value = isset( $_GET['report_date_filter'] ) ? $_GET['report_date_filter'] : 'current_year'; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput

$tab     = $_GET['tab'] ?? '';
$sub_tab = $_GET['sub_tab'] ?? '';

?>
<form method="GET" enctype="multipart/form-data">
	<div class="ywev-tax-exemption-filter-section" style="display: inline-flex; margin-bottom: 3em;">
		<div class='yith-plugin-ui'>
			<?php
			yith_plugin_fw_get_field(
				array(
					'type'    => 'select',
					'id'      => 'ywev-tax-exemption-report-date-filter',
					'class'   => 'ywev-tax-exemption-report-date-filter',
					'options' => array(
						'current_year'  => __( 'Current year', 'yith-woocommerce-eu-vat' ),
						'current_month' => __( 'Current month', 'yith-woocommerce-eu-vat' ),
						'last_month'    => __( 'Last month', 'yith-woocommerce-eu-vat' ),
						'last_3_month'  => __( 'Last 3 months', 'yith-woocommerce-eu-vat' ),
						'last_6_month'  => __( 'Last 6 months', 'yith-woocommerce-eu-vat' ),
						'last_year'     => __( 'Last year', 'yith-woocommerce-eu-vat' ),
						'custom'        => __( 'Custom', 'yith-woocommerce-eu-vat' ),
					),
				),
				true,
			);
			?>
		</div>

		<input type="hidden" name="page" value="yith_woocommerce_eu_vat"/>
		<input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>"/>
		<input type="hidden" name="sub_tab" value="<?php echo esc_attr( $sub_tab ); ?>"/>

		<input type="hidden" id="report_date_filter" name="report_date_filter" value="<?php echo esc_attr( $date_filter_value ); ?>">

		<div class='yith-plugin-ui datepicker start_date_custom_field_container hidden'>
			<p class="start-date-custom-from"><?php echo esc_html__( 'From: ', 'yith-woocommerce-eu-vat' ); ?></p>
			<?php
			yith_plugin_fw_get_field(
				array(
					'type'    => 'datepicker',
					'id'      => 'start_date_custom',
					'name'    => 'start_date_custom',
					'value'   => ! empty( $_GET['start_date_custom'] ) ? esc_attr( $_GET['start_date_custom'] ) : '',
					'data'    => array(
						'date-format' => 'yy-mm-dd', //2024-07-18
					)
				),
				true,
			);
			?>
		</div>

		<div class='yith-plugin-ui datepicker end_date_custom_field_container hidden'>
			<p class="start-date-custom-to"><?php echo esc_html__( 'To: ', 'yith-woocommerce-eu-vat' ); ?></p>
			<?php
			yith_plugin_fw_get_field(
				array(
					'type'    => 'datepicker',
					'id'      => 'end_date_custom',
					'name'    => 'end_date_custom',
					'value'   => ! empty( $_GET['end_date_custom'] ) ? esc_attr( $_GET['end_date_custom'] ) : '',
					'data'    => array(
						'date-format' => 'yy-mm-dd', //2024-07-18
					)
				),
				true,
			);
			?>
		</div>
		<input type="submit" class="button ywev-date-filter-submit" id="ywev-date-filter-submit" value="<?php echo esc_attr__( 'Filter', 'yith-woocommerce-eu-vat' ); ?>">
</form>
