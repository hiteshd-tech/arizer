
<form method="post" action="<?php echo admin_url( "admin-post.php" ); ?>">
	<table class="form-table">
		<tbody>


			<tr id="general-settings">
				<td colspan="2" style="padding:0;">
					<h3><div class="dashicons dashicons-admin-settings"></div>&nbsp;<?php _e( 'General Settings', 'jem-woocommerce-exporter' ); ?></h3>
					<p class="description"><?php _e( 'Manage export options across Store Exporter from this screen.', 'jem-woocommerce-exporter' ); ?></p>
				</td>
			</tr>

			<tr valign="top">
				<th scope="row"><label for="jemex_export_filename"><?php _e( 'Export filename', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_export_filename" id="jemex_export_filename" value="<?php echo esc_attr( $this->settings['filename'] ); ?>" class="large-text code" />
					<p class="description"><?php _e( 'The filename of the exported data. ', 'jem-woocommerce-exporter' ); ?> 
					<p class="description"><?php _e( 'Use {{date}} to insert the date into the filename. ', 'jem-woocommerce-exporter' ); ?> 
					<p class="description"><?php _e( 'Use {{time}} to insert the time into the filename. ', 'jem-woocommerce-exporter' ); ?> 
					<p class="description"><?php _e( 'Use {{type}} to insert the type e.g. Product, Order etc into the filename. ', 'jem-woocommerce-exporter' ); ?> 
					</p>
				</td>
			</tr>

			<tr valign="top">
				<th scope="row"><label for="jemex_encoding"><?php _e( 'Character Encoding', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<select id="jemex_encoding" name="jemex_encoding">
						<option value="UTF-8"<?php selected( $this->settings['encoding'], 'UTF-8' ); ?>><?php _e( 'UTF-8', 'jem-woocommerce-exporter' ); ?></option>
						<option value="UTF-16"<?php selected( $this->settings['encoding'], 'UTF-16' ); ?>><?php _e( 'UTF-16', 'jem-woocommerce-exporter' ); ?></option>
					</select>
								</td>
			</tr>
			
			<tr valign="top">
				<th scope="row"><label for="jemex_date_format"><?php _e( 'Date Format', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<ul>
						<li><input type="radio" name="jemex_date_format" value="F j, Y"<?php checked( $this->settings['date_format'], 'F j, Y' ); ?>> <span><?php echo date( 'F j, Y' ); ?></span></li>
						<li><input type="radio" name="jemex_date_format" value="Y/m/d"<?php checked( $this->settings['date_format'], 'Y/m/d' ); ?>> <span><?php echo 'YYYY/MM/DD'; ?></span></li>
						<li><input type="radio" name="jemex_date_format" value="m/d/Y"<?php checked( $this->settings['date_format'], 'm/d/Y' ); ?>> <span><?php echo 'MM/DD/YYYY'; ?></span></li>
						<li><input type="radio" name="jemex_date_format" value="d/m/Y"<?php checked( $this->settings['date_format'], 'd/m/Y' ); ?>> <span><?php echo 'DD/MM/YYYY'; ?></span></li>
					</ul>
					<p class="description"><?php _e( 'This will determine the format of all dates in the file.', 'jem-woocommerce-exporter' ); ?></p>
				</td>
			</tr>

			<tr valign="top">
				<th scope="row"><label for="jemex_field_delimiter"><?php _e( 'Field Delimiter', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_field_delimiter" id="jemex_field_delimiter" size="5" maxlength="5" value="<?php echo esc_attr( $this->settings['delimiter'] ); ?>" class="text code" />
					<p class="description"><?php _e( 'The character used to separate fields in your file. Typically this is a comma ","', 'jem-woocommerce-exporter' ); ?> </p>
				</td>
			</tr>

			<tr valign="top">
				<th scope="row"><label for="jemex_time_limit"><?php _e( 'Execution Time Limit', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_time_limit" id="jemex_time_limit" size="5" maxlength="5" value="<?php echo esc_attr( $this->settings['time_limit'] ); ?>" class="text code" />
					<p class="description"><?php _e( 'The execution time limit (in seconds) - leave blank to use defaults', 'jem-woocommerce-exporter' ); ?> </p>
				</td>
			</tr>

			<tr id="general-settings">
				<td colspan="2" style="padding:0;">
					<h3><div class="dashicons dashicons-admin-settings"></div>&nbsp;<?php _e( 'Email Settings', 'jem-woocommerce-exporter' ); ?></h3>
					<p class="description"><?php _e( 'Manage the settings for email. <b>IF IN DOUBT DO NOT TOUCH THESE.</b>', 'jem-woocommerce-exporter' ); ?></p>
				</td>
			</tr>

			<tr valign="top" class="jemex-email-result">
				<th scope="row"><label><?php _e( 'Results', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<div class="spinner is-active jemex-email-spinner" style="float:none;width:auto;height:auto;padding:10px 0 10px 50px;background-position:20px 0;"></div>
					<p class="jemex-email-result-text"></p>
					<p class="jemex-email-headers"></p>

				</td>
			</tr>

			<tr valign="top">
				<th scope="row"><label><?php _e( 'Test Email', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="button" name="jemex_test_email" id="jemex_test_email" value="Test Email" class="jemex_test_email"/>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><label for="jemex_export_to_address"><?php _e( 'To Address', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_export_to_address" id="jemex_export_to_address" " class="jemex-med-text text" />
					<p class="description"><?php _e( 'The TO Email address to test sending to. ', 'jem-woocommerce-exporter' ); ?>
					</p>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><label for="jemex_export_mime_version"><?php _e( 'MIME Version', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_export_mime_version" id="jemex_export_mime_version" value="<?php echo esc_attr( $this->settings['mime_version'] ); ?>" class="jemex-med-text text" />
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><label for="jemex_export_content_type"><?php _e( 'Content Type', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_export_content_type" id="jemex_export_content_type" value="<?php echo esc_attr( $this->settings['content_type'] ); ?>" class="jemex-med-text text" />
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><label for="jemex_export_email_from"><?php _e( 'From', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="text" name="jemex_export_email_from" id="jemex_export_email_from" value="<?php echo esc_attr( $this->settings['email_from'] ); ?>" class="jemex-med-text text" />
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><label for="jemex_export_line_break"><?php _e( 'Line Break', 'jem-woocommerce-exporter' ); ?></label></th>
				<td>
					<input type="radio" name="jemex_export_line_break" id="jemex_export_line_break_n" value='\n' <?php checked( $this->settings['line_break'], '\n' ); ?> />\n
					<input type="radio" name="jemex_export_line_break" id="jemex_export_line_break_rn" value='\r\n' <?php checked( $this->settings['line_break'], '\r\n' ); ?> />\r\n

			</tr>


		</tbody>
	</table>
	<p class="submit">
		<input type="submit" name="submit" id="submit" class="button button-primary" value="Save Changes">
	</p>
		<input type="hidden" name="action" value="save_settings">
		<input type="hidden" name="_wp_http_referer" value="<?php echo urlencode( $_SERVER['REQUEST_URI'] ); ?>">
		 
	
</form>


