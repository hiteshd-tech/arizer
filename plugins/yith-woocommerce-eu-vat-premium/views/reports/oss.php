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

global $wpdb;

$date_filter_value = isset( $_GET['report_date_filter'] ) ? $_GET['report_date_filter'] : 'current_year'; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput

switch ( $date_filter_value ) {
	case 'current_year':
		$start_date = gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) );
		$end_date   = gmdate( 'Y-m-d', strtotime( 'today' ) );
		break;
	case 'current_month':
		$start_date = gmdate( 'Y-m-d', strtotime( 'first day of this month' ) );

		$end_date = gmdate( 'Y-m-d', strtotime( 'today' ) );
		break;
	case 'last_month':
		$start_date = gmdate( 'Y-m-d', strtotime( 'first day of last month' ) );
		$end_date   = gmdate( 'Y-m-d', strtotime( 'last day of last month' ) );
		break;
	case 'last_3_month':
		$name_of_month_start = date( 'M', strtotime( '-3 month' ) );
		$start_date          = gmdate( 'Y-m-d', strtotime( 'first day of' . $name_of_month_start ) );
		$name_of_month_end   = date( 'M', strtotime( '-1 month' ) );
		$end_date            = gmdate( 'Y-m-d', strtotime( 'last day of' . $name_of_month_end ) );
		break;
	case 'last_6_month':
		$name_of_month_start = date( 'M', strtotime( '-6 month' ) );
		$start_date          = gmdate( 'Y-m-d', strtotime( 'first day of' . $name_of_month_start ) );
		$name_of_month_end   = date( 'M', strtotime( '-1 month' ) );
		$end_date            = gmdate( 'Y-m-d', strtotime( 'last day of' . $name_of_month_end ) );
		break;
	case 'last_year':
		$start_date = gmdate( 'Y-m-d', strtotime( 'first day of january last year' ) );
		$end_date   = gmdate( 'Y-m-d', strtotime( 'last day of december last year' ) );
		break;
	case 'custom':
		$start_date = isset( $_GET['start_date_custom'] ) ? $_GET['start_date_custom'] : gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		$end_date   = isset( $_GET['end_date_custom'] ) ? $_GET['end_date_custom'] : gmdate( 'Y-m-d', strtotime( 'today' ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		break;
}


$oss_orders = yith_ywev_get_oss_orders( $start_date, $end_date );

$taxes_by_countries  = array();
$orders_by_countries = array();

$action = 'by_order' === get_option( 'ywev_get_oss_report_type', 'by_order' ) ? 'ywev_export_oss_report_by_order' : 'ywev_export_oss_report';

$export_csv_url = esc_url(
	add_query_arg(
		array(
			'action'     => $action,
			'start_date' => $start_date,
			'end_date'   => $end_date,
		),
		admin_url( 'admin.php' )
	)
);

?>

<div class="yith-plugin-ui">
	<div id="ywev-tax-exemption-settings-container" class="yith-plugin-fw yit-admin-panel-container">

		<div class="yit-admin-panel-content-wrap has-subnav">

			<?php yith_ywev_get_view( 'reports/report-filters.php', compact( array() ) ); ?>

			<?php if ( $oss_orders ) : ?>
				<a class="button-primary ywev-tax-exemption-report-export-csv-button" href="<?php echo esc_url( $export_csv_url ); ?>"><?php echo esc_html__( 'Export CSV', 'yith-woocommerce-eu-vat' ); ?></a>
			<?php endif; ?>

		</div>

		<?php if ( $oss_orders ) : ?>
			<table class="wp-list-table striped table-view-list posts form-table yith-plugin-ui__wp-list-auto-h-scroll ywev-oss-report-table">
				<thead>
				<tr>
					<th class="oss_table_header"><?php esc_html_e( 'Country', 'yith-woocommerce-eu-vat' ); ?></th>
					<th class="oss_table_header"><?php esc_html_e( 'Order ID', 'yith-woocommerce-eu-vat' ); ?></th>
					<th class="oss_table_header"><?php esc_html_e( 'Order total', 'yith-woocommerce-eu-vat' ); ?></th>
					<th class="oss_table_header"><?php esc_html_e( 'Tax rate', 'yith-woocommerce-eu-vat' ); ?></th>
					<th class="oss_table_header"><?php esc_html_e( 'Tax amount', 'yith-woocommerce-eu-vat' ); ?></th>
				</tr>
				</thead>

				<tbody id="the-list">
				<?php
				foreach ( $oss_orders as $key => $order_id ) {
					$order   = wc_get_order( $order_id );

					$rate_percent = '-';
					if ( is_object( $order ) ) {
						foreach ( $order->get_items( 'tax' ) as $item ) {
							$rate_percent = $item->get_rate_percent();
						}

						if ( 0 == $rate_percent ) {
							$base_amount  = $order->get_total() - $order->get_total_tax();
							$rate_percent = ( $order->get_total_tax() / $base_amount ) * 100;
						}
					}

					?>
					<tr class="type-yith-pft-classic">
						<td class="oss_row_value"><?php echo esc_attr( $order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country() ); ?></td>
						<td class="oss_row_value"><a style="text-decoration: none;" href="<?php echo $order->get_edit_order_url(); ?>"><?php echo '#' . esc_attr( $order->get_id() ); ?></a></td>
						<td class="oss_row_value"><?php echo wc_price( $order->get_total() - $order->get_total_refunded() ); ?></td>
						<td class="oss_row_value"><?php echo round ( $rate_percent, 1 ) . ' %'; ?></td>
						<td class="oss_row_value"><?php echo wc_price( $order->get_total_tax() - $order->get_total_tax_refunded() ); ?></td>
					</tr>
					<?php
				}
				?>
				</tbody>
			</table>

		<?php else : ?>
			<?php do_action( 'ywev_empty_table_state_action' ); ?>
		<?php endif; ?>
	</div>
</div>
</div>
