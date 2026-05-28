<table class="form-table" >
	<tbody>
		<tr>
			<th>
				<label for="bogo-from" >Campaign Start Date</label>
			</th>
			<td>
				<input name="from" id="bogo-from" class="regular-text" value="<?php echo esc_attr( get_post_meta( $post->ID, "from", true ) ); ?>" />
			</td>
		</tr>
		<tr>
			<th>
				<label for="bogo-to" >Campaign End Date</label>
			</th>
			<td>
				<input name="to" id="bogo-to" class="regular-text" value="<?php echo esc_attr( get_post_meta( $post->ID, "to", true ) ); ?>" />
			</td>
		</tr>
	</tbody>
</table>
<input type="hidden" name="bogo_metabox" value="yes" />