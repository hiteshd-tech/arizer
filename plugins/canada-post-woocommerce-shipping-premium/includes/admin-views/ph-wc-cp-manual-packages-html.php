<?php

$dim_unit		= get_option( 'woocommerce_dimension_unit' );
$weight_unit	= get_option( 'woocommerce_weight_unit' );

?>
<tr valign="top" id="packages_options" class="ph_canadapost_packages_tab">
	<td class="titledesc" colspan="2">
		<strong><?php _e( 'Create Package Templates', 'wf-shipping-canada-post' ); ?></strong><br><br>

		<?php _e( 'Enter custom weight and dimensions to create package templates (Max 20 templates are supported)', 'wf-shipping-canada-post' ); ?>
		<br><br>

		<table class="canada_post_packages widefat">

			<thead>
				<tr>
					<th class="bulk-select-box check-column"><input type="checkbox" /></th>
					<th><?php _e( 'Template Name', 'wf-shipping-canada-post' ); ?></th>
					<th><?php _e( "Weight ($weight_unit)", 'wf-shipping-canada-post' ) ?></th>
					<th><?php _e( "Length ($dim_unit)", 'wf-shipping-canada-post' ); ?></th>
					<th><?php _e( "Width ($dim_unit)", 'wf-shipping-canada-post' ); ?></th>
					<th><?php _e( "Height ($dim_unit)", 'wf-shipping-canada-post' ); ?></th>
				</tr>
			</thead>

			<tfoot>
				<tr>
					<th colspan="6">
						<a href="#" class="button plus addnew"><?php _e( 'Add New', 'wf-shipping-canada-post' ); ?></a>
						<a href="#" class="button minus delete"><?php _e( 'Remove Selected Template(s)', 'wf-shipping-canada-post' ); ?></a>
					</th>
				</tr>
			</tfoot>

			<tbody id="packages">

				<?php
				$this->manual_boxes = isset( $this->settings['manual_packages'] ) ? $this->settings['manual_packages'] : array();

				if ( $this->manual_boxes ) {

					foreach ( $this->manual_boxes as $key => $manual_boxes ) {

						?>
						<tr>
							<td class="select-check-box check-column"><input type="checkbox" /></td>
							<td><input type="text" size="10" name="manual_boxes_name[<?php echo $key; ?>]" value="<?php echo isset( $manual_boxes['name'] ) ? esc_attr( $manual_boxes['name'] ) : ''; ?>" /></td>
							<td><input type="text" size="5" name="manual_boxes_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Weight'] ); ?>" /></td>
							<td><input type="text" size="5" name="manual_boxes_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Length'] ); ?>" /></td>
							<td><input type="text" size="5" name="manual_boxes_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Width'] ); ?>" /></td>
							<td><input type="text" size="5" name="manual_boxes_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Height'] ); ?>" /></td>
						</tr>
						<?php
					}
				}
				?>
			</tbody>
		</table>
	</td>
</tr>