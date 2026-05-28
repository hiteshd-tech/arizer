<style>
	.scan_input{
		width: 200px;
	}
</style>
<script>
	jQuery(document).ready(function(){
		jQuery('.scan_method').change(function(){
			var method = jQuery('.scan_method').val();
			switch(method)
			{
				case 'order_id':
					jQuery('.shipdate').show();
					jQuery('.order_id').show();
					break;
				case 'shipdate':
					jQuery('.order_id').hide();
					jQuery('.shipdate').show();
					break;
				default:
					jQuery('.order_id').hide();
					jQuery('.shipdate').hide();
			}
		});
		jQuery('#more_scan_method').click(function(){
			jQuery('#more_scan_method').closest('td').hide();
			jQuery('#less_scan_method').closest('td').show();
			jQuery('#scan_method_info').show();
		});
		jQuery('#less_scan_method').click(function(){
			jQuery('#more_scan_method').closest('td').show();
			jQuery('#less_scan_method').closest('td').hide();
			jQuery('#scan_method_info').hide();
		});
		jQuery('#more_form_number').click(function(){
			jQuery('#more_form_number').closest('td').hide();
			jQuery('#less_form_number').closest('td').show();
			jQuery('#form_number').show();
		});
		jQuery('#less_form_number').click(function(){
			jQuery('#more_form_number').closest('td').show();
			jQuery('#less_form_number').closest('td').hide();
			jQuery('#form_number').hide();
		});
		jQuery('#more_mail_time').click(function(){
			jQuery('#more_mail_time').closest('td').hide();
			jQuery('#less_mail_time').closest('td').show();
			jQuery('#mail_time').show();
		});
		jQuery('#less_mail_time').click(function(){
			jQuery('#more_mail_time').closest('td').show();
			jQuery('#less_mail_time').closest('td').hide();
			jQuery('#mail_time').hide();
		});
		jQuery('#more_order_id').click(function(){
			jQuery('#more_order_id').closest('td').hide();
			jQuery('#less_order_id').closest('td').show();
			jQuery('#order_id').show();
		});
		jQuery('#less_order_id').click(function(){
			jQuery('#more_order_id').closest('td').show();
			jQuery('#less_order_id').closest('td').hide();
			jQuery('#order_id').hide();
		});
	});
</script>
<h1><?php esc_html_e( 'USPS SCAN Form', 'wf-usps-woocommerce-shipping' ); ?></h1>
<?php wp_nonce_field( 'elex_woocommerce_usps_nonce', 'elex_usps_nonce' ); ?>
<form method="POST" >
	<table>
		<tr>
			<td>
				<h3><?php esc_html_e( 'Scan Method', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<select name="scan_method" class="scan_method scan_input">
					<option value="all"><?php esc_html_e( 'ALL', 'wf-usps-woocommerce-shipping' ); ?></option>
					<option value="order_id"><?php esc_html_e( 'By Order ID', 'wf-usps-woocommerce-shipping' ); ?></option>
					<option value="shipdate"><?php esc_html_e( 'By Date of Label Generation', 'wf-usps-woocommerce-shipping' ); ?></option>
				</select>
			</td>
			<td>
				<a href='#' id='more_scan_method'><?php esc_html_e( 'More Info', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
			<td style="display: none;">
				<a href="#" id='less_scan_method'><?php esc_html_e( 'Less', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
		</tr>
		<tr>
			<td colspan="2" id='scan_method_info' style="display: none;">
				<p>	<?php esc_html_e( 'A SCAN API request is submitted. There are several ways the SCAN request may be submitted:', 'wf-usps-woocommerce-shipping' ); ?></p>
				<ul style="list-style: disc">
					<ol>
						<li><?php esc_html_e( '“ALL” – Include all PICs for the USERID submitted regardless of the SHIPDATE on the held PICs.', 'wf-usps-woocommerce-shipping' ); ?></li>
						<li><?php esc_html_e( '“Order ID” – Submits the specific PICs of the WooCommerce Order IDs that are entered.', 'wf-usps-woocommerce-shipping' ); ?></li>
						<li><?php esc_html_e( '“Date of Label Generation” – Include all PICS for the USERID submitted on the request for the specified date.', 'wf-usps-woocommerce-shipping' ); ?></li>
					</ol>
			</td>
		</tr>
		<tr>
			<td>
				<h3><?php esc_html_e( 'Form', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<select name="form" class="scan_input">
					<option value="3152">3152</option>
					<option value="5630">5630</option>
				</select>
			</td>
			<td>
				<a href='#' id='more_form_number'><?php esc_html_e( 'More Info', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
			<td style="display: none;">
				<a href="#" id='less_form_number'><?php esc_html_e( 'Less', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
		</tr>
		<tr>
			<td colspan="2" id="form_number" style="display: none;">
				<?php esc_html_e( 'Designates desired label option selected by customer. Enter one of the valid entries.<br>‘3152’ generates PS Form 3152.<br>‘5630’ generates PS Form 5630.', 'wf-usps-woocommerce-shipping' ); ?>
			</td>
		</tr>
		<tr>
			<td>
				<h3><?php esc_html_e( 'Mail Time', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<input type="text" name="mail_time" class="scan_input" placeholder="HHMMSS">
			</td>
			<td>
				<a href='#' id='more_mail_time'><?php esc_html_e( 'More Info', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
			<td style="display: none;">
				<a href="#" id='less_mail_time'><?php esc_html_e( 'Less', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
		</tr>
		<tr>
			<td colspan="2" id="mail_time" style="display: none;">
				<?php esc_html_e( 'Time of mailing/Carrier Pickup. This is an approximation. This denotes time of mail to be tendered to Postal Service.<br>For example: 02:30 PM should be entered as ‘143000’, HHMMSS (24 hour) format.', 'wf-usps-woocommerce-shipping' ); ?>
			</td>
		</tr> 
		<tr class="order_id" style="display: none">
			<td>
				<h3><?php esc_html_e( 'Order IDs', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<input type="text" name="order_id" class="scan_input">
			</td>
			<td>
				<a href='#' id='more_order_id'><?php esc_html_e( 'More Info', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
			<td style="display: none;">
				<a href="#" id='less_order_id'><?php esc_html_e( 'Less', 'wf-usps-woocommerce-shipping' ); ?></a>
			</td>
		</tr>
		<tr>
			<td colspan="2" id="order_id" style="display: none;">
				<?php esc_html_e( 'PICs of these WooCommerce Order IDs separated by comma (no spaces) will be used to generate the scan forms.', 'wf-usps-woocommerce-shipping' ); ?>
			</td>
		</tr>
		<tr class="shipdate" style="display: none;">
			<td>
				<h3><?php esc_html_e( 'Date of label generation', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<input type="date" name="shipdate" class="scan_input">
			</td>
		</tr>
		<tr>
			<td>
				<input type="submit" value="<?php esc_html_e( 'Generate', 'wf-usps-woocommerce-shipping' ); ?>" name="generate">
			</td>
		</tr>
	</table>
</form>
<?php
if ( isset( $_POST['elex_usps_nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elex_usps_nonce'] ) ) ) ) {
	return;
}
if ( ! empty( $_POST ) && isset( $_POST['generate'] ) ) {
	$scan_method = ( isset( $_POST['scan_method'] ) && ! empty( $_POST['scan_method'] ) ) ? sanitize_text_field( wp_unslash( $_POST['scan_method'] ) ) : die();
	$form        = ( isset( $_POST['form'] ) && ( '3152' == $_POST['form'] || '5630' == $_POST['form'] ) ) ? sanitize_text_field( wp_unslash( $_POST['form'] ) ) : false;
	$mail_time   = ( isset( $_POST['mail_time'] ) && is_numeric( $_POST['mail_time'] ) ) ? sanitize_text_field( wp_unslash( $_POST['mail_time'] ) ) : '000000';
	switch ( $scan_method ) {
		case 'all':
			wf_usps_generate_scan( 'all', $form, $mail_time );
			break;
		case 'order_id':
			$shipdate = ( isset( $_POST['shipdate'] ) && ! empty( $_POST['shipdate'] ) ) ? sanitize_text_field( wp_unslash( $_POST['shipdate'] ) ) : die();
			$shipdate = gmdate( 'Ymd', strtotime( $shipdate ) );
			$order_id = ( isset( $_POST['order_id'] ) && ! empty( $_POST['order_id'] ) ) ? sanitize_text_field( wp_unslash( $_POST['order_id'] ) ) : die();
		if ( strpos( $order_id, '.' ) > 0 ) {
			echo "<script>alert('" . wp_kses_post( 'Order IDs must be numeric values separated by comma(,) without any spaces.', 'wf-usps-woocommerce-shipping' ) . "');</script>";
			return;
		}
			$order_id = explode( ',', $order_id );
		foreach ( $order_id as $value ) {
			if ( ! is_numeric( $value ) ) {
				echo "<script>alert('" . wp_kses_post( 'Order IDs must be numeric values separated by comma(,) without any spaces.', 'wf-usps-woocommerce-shipping' ) . "');</script>";
				return;
			}
		}
			wf_usps_generate_scan(
				'order_id',
				$form,
				$mail_time,
				array(
					'order_id' => $order_id,
					'shipdate' => $shipdate,
				) 
			);
			break;
		case 'shipdate':
			$shipdate = ( isset( $_POST['shipdate'] ) && ! empty( $_POST['shipdate'] ) ) ? sanitize_text_field( wp_unslash( $_POST['shipdate'] ) ) : die();
			$shipdate = gmdate( 'Ymd', strtotime( $shipdate ) );
			wf_usps_generate_scan( 'shipdate', $form, $mail_time, $shipdate );
	}
}

function wf_usps_generate_scan( $type, $form, $mail_time, $data = null ) {

  $usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null ); 
	$test_mode   = '';
	$stg         = '';

	// The printing of the shipping label using e-VS is not certified for our plug-in integration. So, we are redirecting all live mode
	// API calls to the test staging mode APIs. This will be revoked after obtaining the certification.
	if ( 'enable_certify' === $usps_settings['test_mode'] ) {
		$test_mode = 'Certify';
		$stg       = 'stg-';
	} elseif ( ( 'enable_no_certify' === $usps_settings['test_mode'] ) || ( 'live' === $usps_settings['test_mode'] ) ) {
		$stg = 'stg-';
	}

	$usps_user_id            = ! empty( $usps_settings['user_id'] ) ? $usps_settings['user_id'] : '570CYDTE1766';
	$usps_password            = ! empty( $usps_settings['password'] ) ? $usps_settings['password'] : '#cwCWRaJ2HH@';

	$usps_senderName         = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
	$usps_senderCompanyName  = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
	$usps_senderAddressLine1 = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
	$usps_senderAddressLine2 = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
	$usps_senderCity         = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
	$usps_senderState        = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
	$usps_origin             = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
	$usps_printLabelType     = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';

	$usps_api_uri = 'https://' . $stg . 'secure.shippingapis.com/ShippingAPI.dll';
	$xml_request  = 'API=SCAN' . $test_mode . '&XML=';
	$xml_request .= '<SCAN' . $test_mode . 'Request USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
	if ( $form ) {
		$xml_request .= '<Option><Form>' . $form . '</Form></Option>';
	}
	$xml_request .= '<FromName>' . $usps_senderName . '</FromName>';
	$xml_request .= '<FromFirm>' . $usps_senderCompanyName . '</FromFirm>';
	$xml_request .= '<FromAddress1>' . $usps_senderAddressLine1 . '</FromAddress1>';
	$xml_request .= '<FromAddress2>' . $usps_senderAddressLine2 . '</FromAddress2>';
	$xml_request .= '<FromCity>' . $usps_senderCity . '</FromCity>';
	$xml_request .= '<FromState>' . $usps_senderState . '</FromState>';
	$xml_request .= '<FromZip5>' . $usps_origin . '</FromZip5>';
	$xml_request .= '<FromZip4/>';
	switch ( $type ) {
		case 'all':
			$xml_request .= '<CloseManifest>All</CloseManifest>';
			$xml_request .= '<MailDate>' . $data . '</MailDate>';
			$text         = 'all';
			break;
		case 'shipdate':
			$xml_request .= '<CloseManifest>SHIPDATE</CloseManifest>';
			$xml_request .= '<MailDate>' . $data . '</MailDate>';
			$text         = 'shipdate-' . $data;
			break;
		case 'order_id':
			$xml_request .= '<Shipment>';
			foreach ( $data['order_id'] as $value ) {
				$order_data = wc_get_order( $value );

				$post_meta = $order_data->get_meta( 'usps_evs_label_details_array', true );
				if ( ! $post_meta || empty( $post_meta ) ) {
					echo "<script>alert('" . esc_html_e( 'Atleast one of the order IDs did not have labels generated for them.', 'wf-usps-woocommerce-shipping' ) . "');</script>";
					exit();
				}
				$array_keys_post_meta = array_keys( $post_meta );
				
				$barcode              = $array_keys_post_meta[0];
				$xml_request         .= '<PackageDetail>';
				$xml_request         .= '<PkgBarcode>' . $barcode . '</PkgBarcode>';
				$xml_request         .= '</PackageDetail>';
			}
			$xml_request .= '</Shipment>';
			$xml_request .= '<MailDate>' . $data['shipdate'] . '</MailDate>';
			$text         = 'pic-' . implode( '-', $data['order_id'] );
			break;
	}
	$xml_request .= '<MailTime>' . $mail_time . '</MailTime>';
	$xml_request .= '<EntryFacility/>';
	$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';
	$xml_request .= '<CustomerRefNo/>';
	$xml_request .= '</SCAN' . $test_mode . 'Request>';

	$response     = wp_remote_post(
		$usps_api_uri,
		array(
			'timeout'   => 70,
			'sslverify' => 0,
			'body'      => $xml_request,
		) 
	);

	$xml_response = simplexml_load_string( $response['body'] );
	$scan_image   = (array) $xml_response->SCANFormImage;
	if ( isset( $scan_image[0] ) ) {
		$scan_image_label = base64_encode( base64_decode( $scan_image[0] ) );
		$binary_label     = base64_decode( $scan_image_label );

		if ( 'TIF' === $usps_printLabelType ) {
			$my_file = '../USPS-SCAN_FORM-' . $text . '-' . time() . '.tif';
		} else {
			$my_file = '../USPS-SCAN_FORM-' . $text . '-' . time() . '.pdf';
		}

		$handle = fopen( $my_file, 'w+' );
		fwrite( $handle, $binary_label );
		echo "<a href='" . wp_kses_post( $my_file ) . "' target='_blank'>Download</a>";
	} else {
		print_r( $response['body'] );
	}
}
