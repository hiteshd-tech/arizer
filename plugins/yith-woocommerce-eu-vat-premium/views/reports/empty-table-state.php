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

$report_type = isset( $_GET['sub_tab'] ) && 'oss-report' === $_GET['sub_tab'] ? __( 'OSS', 'yith-woocommerce-eu-vat' ) : __( 'IOSS', 'yith-woocommerce-eu-vat' );

?>

<div class="ywev-empty-table">
	<div class="ywev-empty-table-icon">
		<!--xml version="1.0" encoding="UTF-8"?-->
		<svg width="46px" height="40px" viewBox="0 0 46 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
			<title>money</title>
			<g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
				<g id="OSS-Reports---Empty-State" transform="translate(-681.000000, -410.000000)" stroke="#333333">
					<g id="money" transform="translate(682.000000, 411.000000)">
						<g id="Group" stroke-width="1.44">
							<rect id="Rectangle" x="0" y="0" width="44" height="29.6068477"></rect>
							<polygon id="Path" points="29.3488372 36.6977568 14.5581395 36.6977568 16.3255814 29.6068477 27.5348837 29.6068477"></polygon>
							<line x1="11.0232558" y1="36.6977568" x2="32.8372093" y2="36.6977568" id="Path"></line>
						</g>
						<path d="M21.4375,21 L21.4375,19.3922261 C20.5758169,19.3864668 19.7324276,19.1480529 19,18.7031802 L19.375,17.6466431 C20.0624985,18.0710111 20.8593745,18.2941311 21.671875,18.2897527 C22.84375,18.2897527 23.59375,17.6466431 23.59375,16.7738516 C23.59375,15.9010601 22.984375,15.3498233 21.8125,14.8904594 C20.640625,14.4310954 19.140625,13.5123675 19.140625,12.1342756 C19.1614738,10.8000348 20.2199291,9.70293152 21.578125,9.60777385 L21.578125,8 L22.5625,8 L22.5625,9.56183746 C23.3045881,9.54707676 24.0358213,9.73816778 24.671875,10.1130742 L24.25,11.1236749 C23.6365067,10.7811903 22.9403278,10.606664 22.234375,10.6183746 C20.96875,10.6183746 20.5,11.3533569 20.5,11.95053 C20.5,12.5477032 21.109375,13.1908127 22.515625,13.7420495 C23.921875,14.2932862 25,15.2579505 25,16.6360424 C24.9833024,18.039197 23.8935043,19.2060602 22.46875,19.3462898 L22.46875,21 L21.4375,21 Z" id="Path" stroke-width="0.15" fill="#333333" fill-rule="nonzero"></path>
					</g>
				</g>
			</g>
		</svg>
	</div>

	<div class="ywev-empty-table-message">
		<p>
			<?php
				// translators: %s is the report type (OSS or IOSS).
				echo esc_html( sprintf( __( 'There are no %s reports yet.', 'yith-woocommerce-eu-vat' ), $report_type ) );
			?>
		</p>
		<p><?php esc_html_e( 'These will soon be generated, so please check back later or try another date range.', 'yith-woocommerce-eu-vat' ); ?></p>
	</div>
</div>
