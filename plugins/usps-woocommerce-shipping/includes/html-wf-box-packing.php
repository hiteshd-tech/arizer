<tr valign="top" id="packing_options" class='package_tab_field'>
	<td class="forminp" colspan="2" style="padding-left:0px">
		<strong><?php esc_attr_e( 'Box Dimensions', 'wf-usps-woocommerce-shipping' ); ?></strong><br/>
		<style type="text/css">
			.usps_boxes td, .usps_services td, .usps_boxes th, .usps_services th {
				vertical-align: middle;
				padding: 4px 7px;
			}
			.usps_boxes td input {
				margin-right: 4px;
			}
			.usps_boxes .check-column {
				vertical-align: middle;
				text-align: left;
				padding: 0 7px;
			}
			.usps_services th.sort {
				width: 16px;
			}
			.name_head{
				width: 200px !important;
				   min-width: 200px;
			}
			.usps_boxes .name_body{
				width: 100% !important;
				min-width: 100%;
			}
			.usps_services td.sort {
				cursor: move;
				width: 16px;
				padding: 0;
				cursor: move;
				background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAgAAAAICAYAAADED76LAAAAHUlEQVQYV2O8f//+fwY8gJGgAny6QXKETRgEVgAAXxAVsa5Xr3QAAAAASUVORK5CYII=) no-repeat center;					}
		</style>
		<table class="usps_boxes widefat">
			<thead>
				<tr>
					<th class="check-column"><input type="checkbox" /></th>
					<th class="name_head"><?php esc_attr_e( 'Name', 'wf-usps-woocommerce-shipping' ); ?></th>
					<th><?php esc_attr_e( 'Length', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Width', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Height', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Inner Length', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Inner Width', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Inner Height', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( 'in' ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Box Weight', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( get_option( 'woocommerce_weight_unit' ) ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Max Weight', 'wf-usps-woocommerce-shipping' ); ?> (<?php esc_attr_e( strtolower( get_option( 'woocommerce_weight_unit' ) ), 'wf-usps-woocommerce-shipping' ); ?>)</th>
					<th><?php esc_attr_e( 'Enabled', 'wf-usps-woocommerce-shipping' ); ?></th>
					<th><?php esc_attr_e( 'Letter', 'wf-usps-woocommerce-shipping' ); ?></th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<th colspan="3">
						<a href="#" class="button plus insert"><?php esc_attr_e( 'Add Box', 'wf-usps-woocommerce-shipping' ); ?></a>
						<a href="#" class="button minus remove"><?php esc_attr_e( 'Remove selected box(es)', 'wf-usps-woocommerce-shipping' ); ?></a>
					</th>
					<th colspan="8">
						<small class="description"><?php esc_attr_e( 'Items will be packed into these boxes based on item dimensions and volume. Outer dimensions will be passed to USPS, whereas inner dimensions will be used for packing. Items not fitting into boxes will be packed individually.', 'wf-usps-woocommerce-shipping' ); ?></small>
					</th>
				</tr>
			</tfoot>
			<tbody id="rates">
				<?php
				if ( isset( $this->settings['boxes'] ) && is_array( $this->settings['boxes'] ) ) {
					foreach ( $this->settings['boxes'] as $key => $box ) {
						?>
							<tr>
								<?php

								if ( isset( $box['box_type'] ) && 'pre' == $box['box_type'] ) {
									?>
										<td class="check-column"><input type="checkbox" disabled /><input type="hidden" name="boxes_type[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['box_type'] ); ?>"/><input type="hidden" name="type[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['type'] ); ?>"/></td>
										<td><input type="text" class="name_body" size="10" name="boxes_name[<?php echo esc_attr( $key ); ?>]" value="<?php echo isset( $box['name'] ) ? esc_attr( $box['name'] ) : ''; ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_outer_length[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_length'] ); ?>"  readonly /></td>
										<td><input type="text" size="5" name="boxes_outer_width[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_width'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_outer_height[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_height'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_inner_length[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_length'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_inner_width[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_width'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_inner_height[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_height'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_box_weight[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['box_weight'] ); ?>" readonly /></td>
										<td><input type="text" size="5" name="boxes_max_weight[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['max_weight'] ); ?>" readonly /></td>
										<?php
								} else {
									?>
										<td class="check-column"><input type="checkbox" /><input type="hidden" name="boxes_type[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['box_type'] ); ?>"/><input type="hidden" name="type[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['type'] ); ?>"/></td>
										<td><input type="text" class="name_body" size="10" name="boxes_name[<?php echo esc_attr( $key ); ?>]" value="<?php echo isset( $box['name'] ) ? esc_attr( $box['name'] ) : ''; ?>" /></td>
										<td><input type="text" size="5" name="boxes_outer_length[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_length'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_outer_width[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_width'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_outer_height[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['outer_height'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_inner_length[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_length'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_inner_width[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_width'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_inner_height[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['inner_height'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_box_weight[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['box_weight'] ); ?>" /></td>
										<td><input type="text" size="5" name="boxes_max_weight[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $box['max_weight'] ); ?>" /></td>
										<?php
								}
								?>
								
								
								<td><input type="checkbox" name="boxes_is_enabled[<?php echo esc_attr( $key ); ?>]" <?php checked( isset( $box['is_enabled'] ) && true == $box['is_enabled'] , true ); ?> /></td>
								<td><input type="checkbox" name="boxes_is_letter[<?php echo esc_attr( $key ); ?>]" <?php checked( isset( $box['is_letter'] ) && true == $box['is_letter'] , true ); ?> /></td>
								
							</tr>
							<?php
					}
				}
				?>
			</tbody>
		</table>
		<script type="text/javascript">

			jQuery(window).load(function(){

				jQuery('#woocommerce_usps_enable_standard_services').change(function(){
					if ( jQuery(this).is(':checked') ) {
						jQuery('#woocommerce_usps_mediamail_restriction').closest('tr').show();
						jQuery('#service_options, #packing_options').show();
						jQuery('#woocommerce_usps_packing_method, #woocommerce_usps_offer_rates').closest('tr').show();
						jQuery('#woocommerce_usps_packing_method').change();
					} else {
						jQuery('#woocommerce_usps_mediamail_restriction').closest('tr').hide();
						jQuery('#service_options, #packing_options').hide();
						jQuery('#woocommerce_usps_packing_method, #woocommerce_usps_offer_rates').closest('tr').hide();
					}
				}).change();

				jQuery('#woocommerce_usps_packing_method').change(function(){

					if ( jQuery('#woocommerce_usps_enable_standard_services').is(':checked') ) {

						if ( jQuery(this).val() == 'box_packing' ) {
							jQuery('#packing_options').show();
							jQuery('#woocommerce_usps_unpacked_item_handling').closest('tr').show();
						} else {
							jQuery('#packing_options').hide();
							jQuery('#woocommerce_usps_unpacked_item_handling').closest('tr').hide();
						}

						if ( jQuery(this).val() == 'weight' )
							jQuery('#woocommerce_usps_max_weight').closest('tr').show();
						else
							jQuery('#woocommerce_usps_max_weight').closest('tr').hide();

					}

				}).change();



				jQuery('.usps_boxes .insert').click( function() {
					var $tbody = jQuery('.usps_boxes').find('tbody');
					var size = $tbody.find('tr').size();
					var code = '<tr class="new">\
							<td class="check-column"><input type="checkbox" /><input type="hidden" name="boxes_type['+size+']" value="user_define"/><input type="hidden" name="type['+size+']" value="none"/></td>\
							<td><input type="text" size="10" name="boxes_name[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_outer_length[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_outer_width[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_outer_height[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_inner_length[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_inner_width[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_inner_height[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_box_weight[' + size + ']" /></td>\
							<td><input type="text" size="5" name="boxes_max_weight[' + size + ']" /></td>\
							<td><input type="checkbox" name="boxes_is_enabled[' + size + ']" /></td>\
							<td><input type="checkbox" name="boxes_is_letter[' + size + ']" /></td>\
						</tr>';

					$tbody.append( code );

					return false;
				} );

				jQuery('.usps_boxes .remove').click(function() {
					var $tbody = jQuery('.usps_boxes').find('tbody');

					$tbody.find('.check-column input:checked').each(function() {
						jQuery(this).closest('tr').hide().find('input').val('');
					});

					return false;
				});

				// Ordering
				jQuery('.usps_services tbody').sortable({
					items:'tr',
					cursor:'move',
					axis:'y',
					handle: '.sort',
					scrollSensitivity:40,
					forcePlaceholderSize: true,
					helper: 'clone',
					opacity: 0.65,
					placeholder: 'wc-metabox-sortable-placeholder',
					start:function(event,ui){
						ui.item.css('baclbsround-color','#f6f6f6');
					},
					stop:function(event,ui){
						ui.item.removeAttr('style');
						usps_services_row_indexes();
					}
				});

				function usps_services_row_indexes() {
					jQuery('.usps_services tbody tr').each(function(index, el){
						jQuery('input.order', el).val( parseInt( jQuery(el).index('.usps_services tr') ) );
					});
				};

			});

		</script>
	</td>
</tr>
