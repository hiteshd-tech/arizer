<tr valign="top" id="ph_letterpost_boxes" class="ph_canadapost_letter_mail_post_tab">
	<td class="titledesc" colspan="2" style="padding: 0 15px;">
		<p class="ph_canada_post_letterpost_boxes"><strong><?php _e('Letterpost Boxes: ', 'wf-shipping-canada-post'); ?>&nbsp;&nbsp;</strong><span class="canada_post_toggle_symbol" aria-hidden="true"></span></p>
		<ul class="ph-letterpost-boxes-info" hidden>
			<li style="color:red;">&#9728;&nbsp;<?php _e('For Registered Letterpost price will add extra ' . PH_WC_CP_Constants::LETTER_POST_REGISTERED_MAIL_PRICE, 'wf-shipping-canada-post'); ?></li>
			<li style="color:red;">&#9728;&nbsp;<?php _e('All boxes are default, and the weight and dimensions are fixed and cannot be changed.', 'wf-shipping-canada-post'); ?></li>
		</ul>
		<table class="ph-letterpost-boxes widefat" hidden>
			<thead>
				<th style="width: 15%;"><?php _e('Box Name', 'wf-shipping-canada-post'); ?></th>
				<th><?php _e('Weight(KG)', 'wf-shipping-canada-post'); ?></th>
				<th><?php _e('Length(CM)', 'wf-shipping-canada-post'); ?></th>
				<th><?php _e('Width(CM)', 'wf-shipping-canada-post'); ?></th>
				<th><?php _e('Height(CM)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 10%;"><?php _e('Max Weight(KG)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 10%;"><?php _e('USA Cost', 'wf-shipping-canada-post'); ?></th>
				<th>
					<?php printf(__('Adjustment(%s)', 'wf-shipping-canada-post'), get_woocommerce_currency_symbol()); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide an amount you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -25.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
				<th>
					<?php _e('Adjustment(%)', 'wf-shipping-canada-post'); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide a percentage you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -3.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
				<th style="width: 10%;"><?php _e('International Cost', 'wf-shipping-canada-post'); ?></th>
				<th>
					<?php printf(__('Adjustment(%s)', 'wf-shipping-canada-post'), get_woocommerce_currency_symbol()); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide an amount you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -25.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
				<th>
					<?php _e('Adjustment(%)', 'wf-shipping-canada-post'); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide a percentage you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -3.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
			</thead>
			<tbody>
				<?php

				$this->letterpost_boxes = PH_WC_CP_Constants::LETTER_POST_BOXES;

				$ph_saved_letterpost_boxes = $this->settings['letterpost_boxes'] ?? [];

				$box_count = 0;

				foreach ($this->letterpost_boxes as $key => $value) {

					if ($box_count % 2 == 0) {

						$baclground_color = 'background-color: #f2f2f2;';
					} else {

						$baclground_color = 'background-color: white;';
					}
					$name 	= $value['name'];
					$weight = $value['weight'];
					$length = $value['length'];
					$width 	= $value['width'];
					$height = $value['height'];

					$cost_count = count($value['usa_costs']);

					$usa_price_adjustment   = $ph_saved_letterpost_boxes[$key]['usa_adjustment'] ?? [];
					$usa_percent_adjustment = $ph_saved_letterpost_boxes[$key]['usa_adjustment_percent'] ?? [];

					$int_price_adjustment   = $ph_saved_letterpost_boxes[$key]['int_adjustment'] ?? [];
					$int_percent_adjustment = $ph_saved_letterpost_boxes[$key]['int_adjustment_percent'] ?? [];

				?>
					<tr style="<?php echo $baclground_color ?>">
						<td rowspan="<?php echo $cost_count ?>" style="text-align: left;">
							<strong><?php echo $name; ?></strong>
						</td>
						<td rowspan="<?php echo $cost_count ?>">
							<?php echo $weight; ?>
						</td>
						<td rowspan="<?php echo $cost_count ?>">
							<?php echo $length; ?>
						</td>
						<td rowspan="<?php echo $cost_count ?>">
							<?php echo $width; ?>
						</td>
						<td rowspan="<?php echo $cost_count ?>">
							<?php echo $height; ?>
						</td>
						<?php

						$i = 0;
						foreach ($value['usa_costs'] as $weight => $price) {

							if ($i != 0) {
								echo '</tr><tr style="' . $baclground_color . '">';
							}
						?>
							<td>
								<?php echo  __('upto', 'wf-shipping-canada-post') . ' ' . $weight; ?>
							</td>
							<td>
								<?php echo '<b>' . get_woocommerce_currency_symbol() . $price . '</b>'; ?>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 100%;" name="ph_letterpost_box[<?php echo $key; ?>][usa_adjustment][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $usa_price_adjustment[$weight] ?? '' ?>"/>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 100%;" name="ph_letterpost_box[<?php echo $key; ?>][usa_adjustment_percent][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $usa_percent_adjustment[$weight] ?? '' ?>"/>
							</td>

							<td>
								<?php echo '<b>' . get_woocommerce_currency_symbol() . $value['int_costs'][$weight] . '</b>'; ?>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 100%;" name="ph_letterpost_box[<?php echo $key; ?>][int_adjustment][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $int_price_adjustment[$weight] ?? '' ?>"/>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 100%;" name="ph_letterpost_box[<?php echo $key; ?>][int_adjustment_percent][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $int_percent_adjustment[$weight] ?? '' ?>"/>
							</td>
						<?php

							if ($i != 0) {
								echo '</tr>';
							}
							++$i;
						}
						?>
					</tr>
				<?php

					++$box_count;
				}

				?>
			</tbody>
		</table>
	</td>
</tr>