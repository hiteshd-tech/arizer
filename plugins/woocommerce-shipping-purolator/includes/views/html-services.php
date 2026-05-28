<tr valign="top" id="service_options">
	<th scope="row" class="titledesc"><?php esc_html_e( 'Services', 'woocommerce-shipping-purolator' ); ?></th>
	<td class="forminp">
		<p>
			<select multiple="multiple" name="wc_purolator_services[]" class="wc-enhanced-select">
				<?php
				foreach ( $this->services as $service => $label ) {
					$selected = '';

					if ( in_array( $service, $this->custom_services ) ) {
						$selected = 'selected';
					}
					?>
					<option value="<?php echo esc_attr( $service ); ?>" <?php echo $selected; ?>><?php echo esc_html( $label ); ?></option>
					<?php
				}
				?>
			</select>
		</p>
	</td>
</tr>
