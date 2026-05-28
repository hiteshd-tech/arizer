<?php 
	$settings = get_post_meta( $post->ID, "settings", true ); 
	if( !$settings ) $settings = array(); 

	error_reporting( E_ALL );
	ini_set( "display_errors", "on" );

	$categories = BOGO_Plugin::get_objects( "category" );
	$condition_products = BOGO_Plugin::get_objects( "product" );
	$target_products = BOGO_Plugin::get_objects( "product" );

?>
<script type="text/javascript" >
	var categories = <?php echo json_encode( $categories ); ?>,
		condition_products = <?php echo json_encode( $condition_products ); ?>,
		target_products = <?php echo json_encode( $target_products ); ?>;
</script>
<div id="bogo-items" >
	<?php foreach( $settings as $i_index => $item ) : 
		$target = $item["target"];
	?>
	<div class="bogo-item" >
		<table class="form-table" >
			<tbody>
				<?php foreach( $item["condition"] as $c_index=>$condition ) : ?>
				<tr class="bogo-condition-tr">
					<th class="bogo-cell-label">
						<label>Purchase Type</label>
					</th>
					<td class="bogo-cell-type">
						<select name="settings[<?php echo $i_index; ?>][condition][<?php echo $c_index; ?>][type]" class='condition-type' >
							<option value="product" <?php selected(  $condition["type"], "product" ); ?> >Product</option>
							<option value="category" <?php selected(  $condition["type"], "category" ); ?> >Category</option>
						</select>
					</td>
					<th class="bogo-cell-label">
						<label>Purchase Unit</label>
					</th>
					<td class="bogo-cell-object">
						<select name="settings[<?php echo $i_index; ?>][condition][<?php echo $c_index; ?>][object]" class='condition-object' >
							<?php
								$objects = $condition["type"] == "product" ? $condition_products : $categories;
								foreach( $objects as $object ) : 
									printf( 
										"<option value='%d' %s >%s</option>",
										$object["id"],
										selected( $object["id"], $condition["object"], false ),
										$object["title"]
									);
								endforeach;
							?> 
						</select>
					</td>
					<td class="bogo-cell-button">
						<input type="button" class="button button-primary bogo-condition-delete" value="Delete" />
					</td>
				</tr>
				<?php endforeach; ?>
				<tr class="bogo-bottom-row">
					<td colspan="5" >
						<input type="button" class="button button-primary bogo-condition-add" value="OR" />
					</td>
				</tr>
				<tr class="bogo-target-tr">
					<th class="bogo-cell-label">
						<label>GiveAway Type</label>
					</th>
					<td class="bogo-cell-type">
						<select name="settings[<?php echo $i_index; ?>][target][type]" class='target-type' >
							<option value="product" <?php selected(  $target["type"], "product" ); ?> >Product</option>
							<option value="category" <?php selected(  $target["type"], "category" ); ?> >Category</option>
						</select>
					</td>
					<th class="bogo-cell-label">
						<label>GiveAway Unit</label>
					</th>
					<td class="bogo-cell-object">
						<select name="settings[<?php echo $i_index; ?>][target][object]" class='target-object'>
							<?php
								$objects = $target["type"] == "product" ? $target_products : $categories;
								foreach( $objects as $object ) : 
									printf( 
										"<option value='%d' %s >%s</option>",
										$object["id"],
										selected( $object["id"], $target["object"], false ),
										$object["title"]
									);
								endforeach;
							?>
						</select>
						<label>Max Quantity</label><input style="width:70px;" step="1" min="0" max="9999" type="number" class="input" name="settings[<?php echo $i_index; ?>][target][quantity]" value="<?php echo $target["quantity"] ? $target["quantity"] : '';?>" placeholder="Qty.">
					</td>
					<td class="bogo-cell-button">
						<input type="button" class="button button-primary bogo-discount-delete" value="Delete Discount" />
					</td>
				</tr>
				<tr class="bogo-popup-tr">
					<th class="bogo-cell-label" colspan="2">
						<label>BOGO Oneline Message</label>
					</th>
					<td class="bogo-cell-type" colspan="3">
						<input style="width:100%;" type="text" class="input" name="settings[<?php echo $i_index; ?>][target][bogopopup_olm]" value="<?php echo $target["bogopopup_olm"] ? $target["bogopopup_olm"] : '';?>" placeholder="Enter message for popup.">
					</td>
				</tr>
			</tbody>
		</table>
	</div>
	<?php endforeach; ?>
</div>
<input type="button" class="button button-primary" id="bogo-discount-add" value="Add Discount" />
<script type="text/template" id="bogo-item-template" >
	<div class="bogo-item" >
		<table class="form-table" >
			<tbody>
				<tr class="bogo-condition-tr">
					<th class="bogo-cell-label">
						<label>Purchase Type</label>
					</th>
					<td class="bogo-cell-type">
						<select name="settings[0][condition][0][type]" class='condition-type' >
							<option value="product" selected >Product</option>
							<option value="category" >Category</option>
						</select>
					</td>
					<th class="bogo-cell-label">
						<label>Purchase Unit</label>
					</th>
					<td class="bogo-cell-object">
						<select name="settings[0][condition][0][object]" class='condition-object' ></select>
					</td>
					<td class="bogo-cell-button">
						<input type="button" class="button button-primary bogo-condition-delete" value="Delete" />
					</td>
				</tr>
				<tr class="bogo-bottom-row">
					<td colspan="5" >
						<input type="button" class="button button-primary bogo-condition-add" value="OR" />
					</td>
				</tr>
				<tr class="bogo-target-tr">
					<th class="bogo-cell-label">
						<label>GiveAway Type</label>
					</th>
					<td class="bogo-cell-type">
						<select name="settings[0][target][type]" class='target-type' >
							<option value="product" selected >Product</option>
							<option value="category" >Category</option>
						</select>
					</td>
					<th class="bogo-cell-label">
						<label>GiveAway Unit</label>
					</th>
					<td class="bogo-cell-object">
						<select name="settings[0][target][object]" class='target-object'></select>
						<label>Max Quantity</label><input style="width:70px;" step="1" min="0" max="9999" type="number" class="input" name="settings[0][target][quantity]" value="" placeholder="Qty.">
					</td>
					<td class="bogo-cell-button">
						<input type="button" class="button button-primary bogo-discount-delete" value="Delete Discount" />
					</td>
				</tr>
				<tr class="bogo-popup-tr">
					<th class="bogo-cell-label" colspan="2">
						<label>BOGO Oneline Message</label>
					</th>
					<td class="bogo-cell-type" colspan="3">
						<input style="width:100%;" type="text" class="input" name="settings[0][target][bogopopup_olm]" value="" placeholder="Enter message for popup.">
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</script>
<script type="text/template" id="bogo-condition-template" >
	<tr class="bogo-condition-tr">
		<th class="bogo-cell-label">
			<label>Purchase Type</label>
		</th>
		<td class="bogo-cell-type">
			<select name="settings[0][condition][0][type]" class='condition-type' >
				<option value="product" selected >Product</option>
				<option value="category" >Category</option>
			</select>
		</td>
		<th class="bogo-cell-label">
			<label>Purchase Unit</label>
		</th>
		<td class="bogo-cell-object">
			<select name="settings[0][condition][0][object]" class='condition-object' ></select>
		</td>
		<td class="bogo-cell-button">
			<input type="button" class="button button-primary bogo-condition-delete" value="Delete" />
		</td>
	</tr>
</script>