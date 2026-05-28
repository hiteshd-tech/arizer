<tr valign="top" id="ph_lettermail_boxes" class="ph_canadapost_letter_mail_post_tab">
	<td class="titledesc" colspan="2" style="padding: 0 15px">
		<p class="ph_canada_post_lettermail_boxes" style="cursor:pointer;"><strong><?php _e('Lettermail Boxes: ', 'wf-shipping-canada-post'); ?>&nbsp;&nbsp;</strong><span class="canada_post_toggle_symbol" aria-hidden="true"></span></p>
		<ul class="ph-lettermail-boxes-info" hidden>
			<li style="color:red;">&#9728;&nbsp;<?php _e('For Registered Lettermail price will add extra ' . PH_WC_CP_Constants::LETTER_MAIL_REGISTERED_MAIL_PRICE, 'wf-shipping-canada-post'); ?></li>
			<li style="color:red;">&#9728;&nbsp;<?php _e('All boxes are default, and the weight and dimensions are fixed and cannot be changed.', 'wf-shipping-canada-post'); ?></li>
		</ul>
		<table class="ph-lettermail-boxes widefat" hidden>
			<thead>
				<th style="width: 15%;"><?php _e('Box Name', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 5%;"><?php _e('Weight(KG)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 5%;"><?php _e('Length(CM)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 5%;"><?php _e('Width(CM)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 5%;"><?php _e('Height(CM)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 10%;"><?php _e('Max Weight(KG)', 'wf-shipping-canada-post'); ?></th>
				<th style="width: 15%;" ><?php _e('Cost', 'wf-shipping-canada-post'); ?></th>
				<th>
					<?php printf(__('Handling Charge(%s)', 'wf-shipping-canada-post'), get_woocommerce_currency_symbol()); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide an amount you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -25.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
				<th>
					<?php _e('Handling Charge(%)', 'wf-shipping-canada-post'); ?>
					<img class="help_tip" data-tip="<?php _e('Please provide a percentage you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -3.', 'wf-shipping-canada-post'); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
				</th>
			</thead>
			<tbody>
				<?php
				$this->lettermail_boxes = PH_WC_CP_Constants::LETTER_MAIL_BOXES;

				$ph_saved_lettermail_boxes = $this->settings['lettermail_boxes'] ?? [];

				$box_count = 0;

				foreach ($this->lettermail_boxes as $key => $value) {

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

					$cost_count = count($value['costs']);

					$price_adjustment   = $ph_saved_lettermail_boxes[$key]['adjustment'] ?? [];
					$percent_adjustment = $ph_saved_lettermail_boxes[$key]['adjustment_percent'] ?? [];

				?>
					<tr style="<?php echo $baclground_color ?>">
						<td style="text-align: left;" rowspan="<?php echo $cost_count ?>">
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
						foreach ($value['costs'] as $weight => $value) {

							if ($i != 0) {
								echo '</tr><tr style="' . $baclground_color . '">';
							}
						?>
							<td>
								<?php echo  __('upto', 'wf-shipping-canada-post') . ' ' . $weight;?>
							</td>
							<td>
								<?php echo '<b>' . get_woocommerce_currency_symbol() . $value . '</b>'; ?>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 40%;" name="ph_lettermail_box[<?php echo $key; ?>][adjustment][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $price_adjustment[$weight] ?? '' ?>"/>
							</td>
							<td>
								<input type="number" step="0.01" style="width: 40%;" name="ph_lettermail_box[<?php echo $key; ?>][adjustment_percent][<?php echo $weight; ?>]" placeholder="N/A" value="<?php echo $percent_adjustment[$weight] ?? '' ?>"/>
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
<tr style="height: 20px;">
    <td colspan="2" style="border: none;"></td>
</tr>