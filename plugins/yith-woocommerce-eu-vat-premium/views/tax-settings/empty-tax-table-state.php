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

?>

<div class="ywev-empty-table">
	<div class="ywev-empty-table-icon">
		<!--xml version="1.0" encoding="UTF-8"?-->
		<svg width="46px" height="40px" viewBox="0 0 46 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
			<title>Group 3</title>
			<g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
				<g id="Countries-reports---Empty-State" transform="translate(-703.000000, -408.000000)" stroke="#333333">
					<g id="Group-3" transform="translate(704.000000, 409.000000)">
						<g id="Group-2" stroke-width="1.44">
							<g id="Group">
								<rect id="Rectangle" x="0" y="0" width="44" height="29.6068477"></rect>
								<polygon id="Path" points="29.3488372 36.6977568 14.5581395 36.6977568 16.3255814 29.6068477 27.5348837 29.6068477"></polygon>
								<line x1="11.0232558" y1="36.6977568" x2="32.8372093" y2="36.6977568" id="Path"></line>
							</g>
						</g>
						<g id="mondo" transform="translate(15.000000, 7.500000)">
							<path d="M13.9997559,6.94214938 C14.031704,10.8079464 10.9238038,13.9677176 7.05800893,13.9997545 C3.192214,14.0317914 0.0323724948,10.9239627 0.000246839781,7.05816722 C-0.0318788153,3.19237171 3.0758763,0.0324577767 6.94166975,0.000243365758 C8.79820289,-0.0152274871 10.5848363,0.707473531 11.9084981,2.00934719 C13.23216,3.31122084 13.9844129,5.08561454 13.9997559,6.94214938 Z" id="Path"></path>
							<path d="M11,6.94190871 C11,10.8630705 9.20377358,14 6.93962264,14 C4.6754717,14 3,10.8630705 3,6.94190871 C3,3.02074689 4.79622642,0 6.93962264,0 C9.08301887,0 11,3.13692946 11,6.94190871 Z" id="Path"></path>
							<line x1="6.5" y1="14" x2="6.5" y2="0" id="Path"></line>
							<line x1="0" y1="6.5" x2="14" y2="6.5" id="Path"></line>
							<g id="Group" transform="translate(1.000000, 2.000000)">
								<line x1="11" y1="0.748502994" x2="0" y2="0.748502994" id="Path"></line>
								<line x1="11" y1="9.25149701" x2="0" y2="9.25149701" id="Path"></line>
							</g>
						</g>
					</g>
				</g>
			</g>
		</svg>
	</div>

	<div class="ywev-empty-table-message">
		<p><?php esc_html_e( 'There are currently no tax rates set for EU countries.', 'yith-woocommerce-eu-vat' ); ?></p>
		<p><?php esc_html_e( 'Click on the import button to configure the EU standard rates.', 'yith-woocommerce-eu-vat' ); ?></p>
	</div>

	<div class="ywev-empty-table-cta">

		<div class="ywev-import-tax-rates" style="margin-top: 2em;">
			<a class='button yith-plugin-fw__button--primary yith-ywev-import-tax-rates' href='#'><?php echo esc_html_x( 'Import tax rates', '[ADMIN] Import tax rates button in the tax table', 'yith-woocommerce-eu-vat' ); ?></a>
		</div>

	</div>
</div>


