<style>
	.elex_browse {
		background-color: #337ab7;
		padding: 10px 15px;
		font-weight: 600 !important;
		font-size: 15px !important;
		color: white;
		text-decoration: none !important;
		border-radius: 5px;
		display: inline-block;
	}
	.elex_browse:hover {
		background-color: #0071FF;
		color: white;
	}
	.pro-name{
		font-size :15px !important;
	}
</style>
<tr valign="top" id="service_options" class="license_tab_field">
	<?php $url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/'; ?>
	<td>
		<strong><div style="background-color:#337ab7; color:white; padding:10px 0;"><center><?php esc_html_e( 'ELEX Plugins You May Be Interested In', 'wf-usps-woocommerce-shipping' ); ?></center></div></strong>
		<br>
		<table class="usps_services widefat">
			<th>
				<div>
						<div>
							<center><img src="<?php echo esc_url_raw( $url ) . 'Hide WooCommerce.png'; ?>" class="marketing_logos" style="border-radius: 8px;height:200px;"></center>
						</div>
						<div>
							<h5><a href="https://elextensions.com/plugin/conditionally-hide-woocommerce-shipping-methods-plugin/" data-wpel-link="internal" target="_blank"><center class="pro-name"><?php esc_html_e( 'ELEX Hide WooCommerce Shipping Methods Plugin', 'wf-usps-woocommerce-shipping' ); ?></center></a> </h5>
						</div>
				</div>
			</th>

			<th>
				<div>
						<div>
							<center><img src="<?php echo esc_url_raw( $url ) . 'Advanced Bulk Edit.png'; ?>" class="marketing_logos" style="border-radius: 8px;height:200px;"></center>
						</div>
						<div>
							<h5><a href="https://elextensions.com/plugin/bulk-edit-products-prices-attributes-for-woocommerce/" data-wpel-link="internal" target="_blank"><center class="pro-name"><?php esc_html_e( 'ELEX WooCommerce Bulk Edit Products, Prices & Attributes', 'wf-usps-woocommerce-shipping' ); ?></center></a> </h5>
						</div>
				</div>
			</th>
			<th>
				<div>
						<div>
							<center><img src="<?php echo esc_url_raw( $url ) . 'Catalog Mode.png'; ?>" class="marketing_logos" style="border-radius: 8px;height:200px;"></center>
						</div>
						<div>
							<h5><a href="https://elextensions.com/plugin/woocommerce-catalog-mode-wholesale-role-based-pricing/" data-wpel-link="internal" target="_blank"><center class="pro-name"><?php esc_html_e( 'ELEX WooCommerce Catalog Mode, Wholesale & Role Based Pricing', 'wf-usps-woocommerce-shipping' ); ?></center></a> </h5>
						</div>
				</div>
			</th>
			<tr>
				<td colspan="3" style="margin-bottom:10px">
					<center>
					<div>
						<a class="elex_browse" href='https://elextensions.com/products/?filter_product_cat=plugins' target="_blank">
							<?php esc_html_e( 'Browse All ELEXtensions Plugins', 'wf-usps-woocommerce-shipping' ); ?>
						</a>
					</div>
					</center>
				</td>
			</tr>
		</table>
	</td>
</tr>
