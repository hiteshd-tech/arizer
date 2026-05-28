<?php

$help_img_url = WC()->plugin_url() . "/assets/images/help.png";

?>
<tr valign="top" id="packing_options" class="ph_canadapost_packaging_tab">
	<td class="titledesc" colspan="2">
		<strong><?php _e( 'Box Sizes', 'wf-shipping-canada-post' ); ?></strong><br><br>
		<table class="canada_post_boxes widefat">
			<thead>
				<tr>
					<th class="bulk-select-box check-column"><input type="checkbox" /></th>
					<th><?php _e( 'Box name', 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Only alphanumeric characters are allowed for Box Name.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Outer Length ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Box length.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Outer Width ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Box width.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Outer Height ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Box height.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Inner Length ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Inner Length = Outer Length - filler length.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Inner Width ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Inner width = Outer width - filler width.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Inner Height ($this->dim_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Inner height = Outer height - filler height.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Box Weight ($this->weight_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Weight of the box. This weight will be added the product(s) weight to calculate the total weight', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
					<th><?php _e( "Max Weight ($this->weight_unit)", 'wf-shipping-canada-post' ); ?>
					<img class="help_tip" data-tip="<?php _e( 'Maximum weight allowed inside this box.', 'wf-shipping-canada-post' ); ?>" src= <?= $help_img_url ?> height="16" width="16" /> 
					</th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<th colspan="3">
						<a href="#" class="button plus insert"><?php _e( 'Add Box', 'wf-shipping-canada-post' ); ?></a>
						<a href="#" class="button minus remove"><?php _e( 'Remove selected box(es)', 'wf-shipping-canada-post' ); ?></a>
					</th>
					<th colspan="7">
						<small class="description"><?php _e( 'Please fill the Item dimensions and weight correctly as the Items will be packed inside the box based on dimensions and volume. Canada Post will use Outer dimensions, whereas inner dimensions will be used to determine the right box. Items not fitting into boxes will be packed individually.', 'wf-shipping-canada-post' ); ?></small>
					</th>
				</tr>
			</tfoot>
			<tbody id="rates">
				<?php

					$this->boxes = isset( $this->settings['boxes'] ) ? $this->settings['boxes'] : array();

					if ( $this->boxes ) {
						foreach ( $this->boxes as $key => $box ) {
							?>
							<tr>
								<td class="select-check-box check-column"><input type="checkbox" /></td>
								<td><input type="text" size="10" maxlength="20" name="boxes_name[<?php echo $key; ?>]" value="<?php echo isset( $box['name'] ) ? esc_attr( $box['name'] ) : ''; ?>" /></td>
								<td><input type="text" size="5" name="boxes_outer_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_length'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_outer_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_width'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_outer_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_height'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_inner_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_length'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_inner_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_width'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_inner_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_height'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_box_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['box_weight'] ); ?>" /></td>
								<td><input type="text" size="5" name="boxes_max_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['max_weight'] ); ?>" /></td>
							</tr>
							<?php
						}
					}
				?>
			</tbody>
		</table>
	</td>
</tr>