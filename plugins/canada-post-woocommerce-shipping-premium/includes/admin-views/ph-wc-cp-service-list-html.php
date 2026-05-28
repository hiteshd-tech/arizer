<?php

$instance_id =  ( isset( $this->instance_id ) && !empty( $this->instance_id ) ) ? $this->instance_id : '';
$this->custom_services = array();

// To update the frontend with recent changes on clicking Save Changes
if (!empty($instance_id) && isset($this->instance_settings['services'])) {
	$this->custom_services = $this->instance_settings['services'];

} elseif (isset($this->settings['services'])) {	
	$this->custom_services = $this->settings['services'];
}

?>
<tr valign="top" id="service_options" class="ph_canadapost_rates_tab">
	<td class="titledesc" colspan="2">
		<table class="canada_post_services widefat">
			<thead>
				<th class="sort">&nbsp;</th>
				<th><?php _e( 'Service', 'wf-shipping-canada-post' ); ?></th>
				<th><?php _e( 'Service Name', 'wf-shipping-canada-post' ); ?></th>
				<th>
					<label for="ckbCheckAll">
						<input type="checkbox" id="ckbCheckAll"/><?php _e( 'Enabled', 'wf-shipping-canada-post' ); ?>
					</label>
				</th>
				<th>
					<?php printf( __( 'Handling Charge(%s)', 'wf-shipping-canada-post' ), get_woocommerce_currency_symbol() ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Please provide an amount you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -25.', 'wf-shipping-canada-post' ); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" /> 
				</th>
				<th>
					<?php _e( 'Handling Charge(%)', 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Please provide a percentage you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -3.', 'wf-shipping-canada-post' ); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" /> 
				</th>
			</thead>
			<tbody>
				<?php
					$sort                   = 0;
					$this->ordered_services = array();

				foreach ( PH_WC_CP_Constants::CANADA_POST_SERVICES as $code => $name ) {

					if ( isset( $this->custom_services[ $code ]['order'] ) ) {
						$sort = (int) $this->custom_services[ $code ]['order'];
					}

					while ( isset( $this->ordered_services[ $sort ] ) ) {
						++$sort;
					}

					$this->ordered_services[ $sort ] = array( $code, $name );

					++$sort;
				}

					ksort( $this->ordered_services );

				foreach ( $this->ordered_services as $value ) {

					$code = $value[0];
					$name = $value[1];

					$service_order              = isset( $this->custom_services[ $code ]['order'] ) ? $this->custom_services[ $code ]['order'] : '';
					$service_name               = isset( $this->custom_services[ $code ]['name'] ) ? $this->custom_services[ $code ]['name'] : '';
					$service_enabled            = ( ! isset( $this->custom_services[ $code ]['enabled'] ) || ! empty( $this->custom_services[ $code ]['enabled'] ) ) ? 'checked' : '';
					$service_price_adjustment   = isset( $this->custom_services[ $code ]['adjustment'] ) ? $this->custom_services[ $code ]['adjustment'] : '';
					$service_percent_adjustment = isset( $this->custom_services[ $code ]['adjustment_percent'] ) ? $this->custom_services[ $code ]['adjustment_percent'] : '';
					?>
						<tr>
							<td class="sort">
								<input type="hidden" class="order" name="canada_post_service[<?php echo $code; ?>][order]" value="<?php echo $service_order; ?>" />
							</td>
							<td>
								<strong><?php echo $code; ?></strong>
							</td>
							<td>
								<input type="text" name="canada_post_service[<?php echo $code; ?>][name]" placeholder="<?php echo $name; ?>" value="<?php echo $service_name; ?>" size="50" />
							</td>
							<td>
								<input type="checkbox" class="checkBoxClass" name="canada_post_service[<?php echo $code; ?>][enabled]" <?php echo $service_enabled; ?> />
							</td>
							<td>
								<input type="text" name="canada_post_service[<?php echo $code; ?>][adjustment]" placeholder="N/A" value="<?php echo $service_price_adjustment; ?>" size="4" />
							</td>
							<td>
								<input type="text" name="canada_post_service[<?php echo $code; ?>][adjustment_percent]" placeholder="N/A" value="<?php echo $service_percent_adjustment; ?>" size="4" />
							</td>
						</tr>
						<?php
				}

				?>
			</tbody>
		</table>
	</td>
</tr>