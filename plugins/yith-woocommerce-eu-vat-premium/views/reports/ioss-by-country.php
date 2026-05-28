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

		$end_date = isset( $_GET['end_date_custom'] ) ? $_GET['end_date_custom'] : gmdate( 'Y-m-d', strtotime( 'today' ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		break;
}

$orders = yith_ywev_get_ioss_orders( $start_date, $end_date );

$taxes_by_countries  = array();
$orders_by_countries = array();

foreach ( $orders as $order_id ) {

	$order = wc_get_order( $order_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride

	if ( $order instanceof \Automattic\WooCommerce\Admin\Overrides\OrderRefund || $order instanceof WC_Order_Refund ) {
		continue;
	}

	$country = $order->get_shipping_country();

	$item_subtotals = 0;

	foreach ( $order->get_items() as $order_item ) {
		$item = wc_get_product( $order_item->get_product_id() );

		if ( ! $item || ! $item instanceof WC_Product ) {
			continue;
		}

		if ( ! $item->is_virtual() ) {
			$item_data       = $order_item->get_data();
			$item_subtotals += $item_data['subtotal'];
		}
	}

	if ( apply_filters( 'ywev_register_tax_ioss_condition', true, $order ) && $item_subtotals < '150' && $item_subtotals != 0 && $order->get_total_tax() > 0 ) {

		if ( isset( $orders_by_countries[ $country ] ) ) {
			$orders_by_countries[ $country ] = $orders_by_countries[ $country ] + 1;
		} else {
			$orders_by_countries[ $country ] = 1;
		}

		if ( ! isset( $taxes_by_countries[ $country ] ) ) {
			$taxes_by_countries[ $country ] = 0;
		}

		$taxes_by_countries[ $country ] += $order->get_total_tax();

		if ( count( $order->get_refunds() ) > 0 ) {
			$refund_orders_array = $order->get_refunds();

			foreach ( $refund_orders_array as $refund_item ) {
				$taxes_by_countries[ $country ] += $refund_item->get_total_tax() - $refund_item->get_shipping_tax();

			}
		}
	}
}

$action = 'by_order' === get_option( 'ywev_get_ioss_report_type', 'by_order' ) ? 'ywev_export_ioss_report_by_order' : 'ywev_export_ioss_report';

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

		<?php if ( $taxes_by_countries ) : ?>
		<a class="button-primary ywev-tax-exemption-report-export-csv-button" href="<?php echo esc_url( $export_csv_url ); ?>"><?php echo esc_html__( 'Export CSV', 'yith-woocommerce-eu-vat' ); ?></a>
		<?php endif; ?>

	</div>

	<?php if ( $taxes_by_countries ) : ?>
	<table class="wp-list-table striped table-view-list posts form-table yith-plugin-ui__wp-list-auto-h-scroll ywev-oss-report-table">
		<thead>
		<tr>
			<th><?php esc_html_e( 'Country', 'yith-woocommerce-eu-vat' ); ?></th>
			<th class="total_row"><?php esc_html_e( 'Number of orders', 'yith-woocommerce-eu-vat' ); ?></th>
			<th class="total_row"><?php esc_html_e( 'Total tax amount', 'yith-woocommerce-eu-vat' ); ?></th>
		</tr>
		</thead>

		<tbody id="the-list">
		<?php
		foreach ( $taxes_by_countries as $key => $value ) {
			?>
			<tr class="type-yith-pft-classic">
				<td scope="row"><?php echo esc_attr( $key ); ?></td>
				<td class="total_row"><?php echo wp_kses( $orders_by_countries[ $key ], 'post' ); ?></td>
				<td class="total_row"><?php echo wp_kses( wc_price( $value ), 'post' ); ?></td>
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
