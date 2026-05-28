<input type="hidden" name="_elex_ajax_nonce" value="<?php esc_html_e( wp_create_nonce( '_elex_usps_shipping_ajax_nonce' ) ); ?>">
<tr valign="top" id="service_option" class="rates_tab_field new_api_rates">
	<td class="forminp" colspan="2" style="padding-left:0px">
		<?php wp_nonce_field( 'elex_woocommerce_usps_nonce', 'elex_usps_nonce_auth' ); ?>
		<strong><?php esc_attr_e( 'Services', 'wf-usps-woocommerce-shipping' ); ?></strong><br/>

			<table class="usps_services widefat">
				<thead>
					<th class="sort">&nbsp;</th>
					<th><?php esc_attr_e( 'Name', 'wf-usps-woocommerce-shipping' ); ?></th>
					<th><?php esc_attr_e( 'Service(s)', 'wf-usps-woocommerce-shipping' ); ?></th>
					<th><?php esc_attr_e( 'Price Adjustment (' . get_woocommerce_currency_symbol() . ')', 'wf-usps-woocommerce-shipping' ); ?></th>
					<th><?php esc_attr_e( 'Price Adjustment (%)', 'wf-usps-woocommerce-shipping' ); ?></th>
				</thead>
				<tbody>
					<?php
						$sort = 0;
						$this->ordered_services_auth = array();
					if ( empty( $this->settings['auth_services'] ) ) {
						$this->settings['auth_services'] = array();
					}
					foreach ( $this->auth_services as $code => $values ) {
							
						if ( is_array( $code ) ) {
							foreach ( $code as $sub_code => $sub_service ) {
								if ( isset( $this->settings['auth_services'][ $code ]['order'] ) ) {
									$sort = $this->settings['auth_services'][ $code ]['order'];
								}
							}
						}
							
						if ( isset( $this->settings['auth_services'][ $code ]['order'] ) ) {
							$sort = $this->settings['auth_services'][ $code ]['order'];
						}

						while ( isset( $this->ordered_services_auth[ $sort ] ) ) {
							$sort++;
						}

						$this->ordered_services_auth[ $sort ] = array( $code, $values );

						$sort++;
					}

						ksort( $this->ordered_services_auth );
			
					foreach ( $this->ordered_services_auth as $value ) {
						$code = $value[0];
						$values = $value[1];
							
						if ( ! isset( $this->settings['auth_services'][ $code ] ) ) {
							$this->settings['auth_services'][ $code ] = array();
						}
						?>
								<tr>
									<td class="sort">
										<input type="hidden" class="order" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][order]" value="<?php echo isset( $this->settings['auth_services'][ $code ]['order'] ) ? esc_attr( $this->settings['auth_services'][ $code ]['order'] ) : ''; ?>"/>
									</td>
									<td>
										<input type="text" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][name]" placeholder="<?php echo esc_attr_e( $values['name'] ); ?>(<?php echo esc_attr_e( 'USPS' ); ?>)" value="<?php echo isset( $this->settings['auth_services'][ $code ]['name'] ) ? esc_attr_e( $this->settings['auth_services'][ $code ]['name'] ) : ''; ?>" size="35"/>
									</td>
									<td>
										<ul class="sub_services" style="font-size: 0.92em; color: #555;">
										<?php
										foreach ( $values['services'] as $key => $name ) :
											if ( is_array( $name ) ) {
												foreach ( $name as $sub_name => $sub_name_element ) {
													?>
																<li style="line-height: 23px;">
																	<label>
																		<input type="checkbox" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][<?php echo esc_attr_e( $key ); ?>][<?php echo esc_attr( $sub_name ); ?>][enabled]" <?php checked( ( ! isset( $this->settings['auth_services'][ $code ][ $key ][ $sub_name ]['enabled'] ) || ! empty( $this->settings['auth_services'][ $code ][ $key ][ $sub_name ]['enabled'] ) ), true ); ?>/>
																<?php echo esc_attr( $sub_name_element ); ?>
																	</label>
																</li>

														<?php
												}
											} else {
												?>
															<li style="line-height: 23px;">
																<label>
																	<input type="checkbox" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][<?php echo esc_attr_e( $key ); ?>][enabled]" <?php checked( ( ! isset( $this->settings['auth_services'][ $code ][ $key ]['enabled'] ) || ! empty( $this->settings['auth_services'][ $code ][ $key ]['enabled'] ) ), true ); ?> />
															<?php echo esc_attr_e( $name ); ?>
																</label>
															</li>
													<?php
											}
												endforeach;
										?>
										</ul>
									</td>
									<td>
										<ul class="sub_services" style="font-size: 0.92em; color: #555">
											<?php
											foreach ( $values['services'] as $key => $name ) :
												if ( is_array( $name ) && ! empty( $name ) ) {
													foreach ( $name as $sub_service_key => $sub_service_name ) {
														?>
																<li>																	
																<?php echo esc_attr( get_woocommerce_currency_symbol() ); ?><input type="text" name="usps_auth_service[<?php echo esc_attr( $code ); ?>][<?php echo esc_attr( $key ); ?>][<?php echo esc_attr_e( $sub_service_key ); ?>][adjustment]" placeholder="N/A" value="<?php echo isset( $this->settings['auth_services'][ $code ][ $key ][ $sub_service_key ]['adjustment'] ) ? esc_attr( $this->settings['auth_services'][ $code ][ $key ]['adjustment'] ) : ''; ?>" size="4"/>
																</li>
															<?php
													}
												} else {
													?>
															<li>
															<?php echo esc_attr_e( get_woocommerce_currency_symbol() ); ?><input type="text" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][<?php echo esc_attr_e( $key ); ?>][adjustment]" placeholder="N/A" value="<?php echo isset( $this->settings['auth_services'][ $code ][ $key ]['adjustment'] ) ? esc_attr( $this->settings['auth_services'][ $code ][ $key ]['adjustment'] ) : ''; ?>" size="4" />
															</li>
														<?php
												}
												endforeach;
											?>
										</ul>
									</td>
									<td>
										<ul class="sub_services" style="font-size: 0.92em; color: #555">
											<?php
											foreach ( $values['services'] as $key => $name ) :
												if ( is_array( $name ) && ! empty( $name ) ) {
													foreach ( $name as $sub_service_key => $sub_service_name ) {
														?>
																<li>
																	<input type="text" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][<?php echo esc_attr_e( $key ); ?>][<?php echo esc_attr_e( $sub_service_key ); ?>][adjustment_percent]" placeholder="N/A" value="<?php echo isset( $this->settings['auth_services'][ $code ][ $key ][ $sub_service_key ]['adjustment_percent'] ) ? esc_attr_e( $this->settings['auth_services'][ $code ][ $key ][ $sub_service_key ]['adjustment_percent'] ) : ''; ?>" size="4" />%
																</li>
															<?php
													}
												} else {
													?>
															<li>
																<input type="text" name="usps_auth_service[<?php echo esc_attr_e( $code ); ?>][<?php echo esc_attr_e( $key ); ?>][adjustment_percent]" placeholder="N/A" value="<?php echo isset( $this->settings['auth_services'][ $code ][ $key ]['adjustment_percent'] ) ? esc_attr_e( $this->settings['auth_services'][ $code ][ $key ]['adjustment_percent'] ) : ''; ?>" size="4" />%
															</li>
														<?php
												}
												endforeach;
											?>
										</ul>
									</td>
								</tr>
							<?php
					}
					?>
				</tbody>
			</table>
	</td>
</tr>



