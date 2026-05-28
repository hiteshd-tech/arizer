<style>
	.scan_input{
		width: 200px;
	}
</style>
<script>
	jQuery(document).ready(function(){

					jQuery('.shipdate').show();
					jQuery('.order_id').show();

		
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
<h1><?php
require_once   USPS_PLUGIN_PATH . '/vendor/autoload.php';
use setasign\Fpdi\Fpdi;

esc_html_e( 'USPS SCAN Form', 'wf-usps-woocommerce-shipping' ); ?></h1>
<?php wp_nonce_field( 'elex_woocommerce_usps_nonce', 'elex_auth_usps_nonce' ); ?>
<form method="POST" >
	<table>
			<td>
				<h3><?php esc_html_e( 'Form', 'wf-usps-woocommerce-shipping' ); ?></h3>
			</td>
			<td>
				<h2>5630</h2>
			</td>
		</tr>
		<tr>
			<td colspan="2" id="form_number" style="display: none;">
				<?php esc_html_e( 'Designates desired label option selected by customer. Enter one of the valid entries.<br>‘3152’ generates PS Form 3152.<br>‘5630’ generates PS Form 5630.', 'wf-usps-woocommerce-shipping' ); ?>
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
if ( isset( $_POST['elex_auth_usps_nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elex_auth_usps_nonce'] ) ) ) ) {
	return;
}
if ( ! empty( $_POST ) && isset( $_POST['generate'] ) ) {
			$form        = '5630';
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
		$ship_tracking_id = array();
	foreach ( $order_id as $key => $order_data ) {
		$order_details = wc_get_order( $order_data );
		$shipment_id = $order_details->get_meta( 'usps_evs_label_details_array' );
		if ( ! $shipment_id ) {
			echo "<script>alert('" . esc_html_e( 'Label should be generated before scanform', 'wf-usps-woocommerce-shipping' ) . "');</script>";
		}
		foreach ( $shipment_id as $key => $values ) {
			$ship_tracking_id[] = strval( $values['ShipmentId'] );
		}   
	}
	
		
			generate_scan_form_auth(
				'order_id',
				$form,
				array(
					'order_id' => $order_id,
					'shipdate' => $shipdate,
					'tracking_ids' => $ship_tracking_id,
				) 
			);
	
}

function generate_scan_form_auth( $type, $form, $data = null ) {
  $usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null ); 

  $usps_senderName         = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
	$usps_senderCompanyName  = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
	$usps_senderAddressLine1 = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
	$usps_senderAddressLine2 = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
	$usps_senderCity         = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
	$usps_senderState        = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
	$usps_origin             = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
	$usps_printLabelType     = isset( $usps_settings['auth_printLabelType'] ) ? $usps_settings['auth_printLabelType'] : 'PDF';
	$usps_intergration = isset( $usps_settings['integration_mode'] ) ? $usps_settings['integration_mode'] : 'TEST';
	$usps_mid = isset( $usps_settings['accountmid'] ) ? $usps_settings['accountmid'] : '';
	$request_body = array();
	require_once 'class-elex-backend-api-request.php';
	$object = new ELEX_Shipping_Backend_API_Request();
	$authtoken = get_transient( 'usps_auth_token' );

	if ( false == $authtoken ) {
		$object->Elex_USPS_Auth_Token_generator_backend();
	}
	$authtoken = get_transient( 'usps_auth_token' );
	if ( 'LIVE' == $usps_intergration ) {
		$scan_api_endpoint = 'https://apis.usps.com/scan-forms/v3/scan-form';
	} else {
		$scan_api_endpoint = 'https://apis-tem.usps.com/scan-forms/v3/scan-form';
	}

	
	$request_body = array(
		'form' => $form,
		'imageType' => 'PDF',
		'labelType' => '8.5x11LABEL',
		'entryFacilityZIPCode' => $usps_origin,
		'destinationEntryFacilityType' => 'NONE',
		'shipment' => array(
			'trackingNumbers' => $data['tracking_ids'],
		),
		'fromAddress' => array(
			'streetAddress' => $usps_senderAddressLine1,
			'secondaryAddress' => $usps_senderAddressLine2,
			'city' => $usps_senderCity,
			'state' => $usps_senderState,
			'ZIPCode' => $usps_origin,
			'firstName' => $usps_senderName,
			'firm' => $usps_senderCompanyName,
		),
	);
	if ( 'order_id' == $type ) {
		$request_body['mailingDate'] = gmdate( 'Y-m-d', strtotime( $data['shipdate'] ) );
	} elseif ( 'shipdate' == $type ) {
		$request_body['mailingDate'] = gmdate( 'Y-m-d', strtotime( $data ) );
	}
	
	$enocode_request_body = wp_json_encode( $request_body );



	$response = wp_remote_post( 
		$scan_api_endpoint,
		array(
			'method'   => 'POST',
			'timeout'  => 70,
			'blocking' => true,
			'body'     => $enocode_request_body,
			'headers'  => array(
							
				'Authorization' => 'Bearer ' . $authtoken,
				'Content-Type'  => 'application/json',
			),
		)
	);
	$response_body = $response['body'];
	$response_body_er = json_decode( $response['body'] );
	
	if ( isset( $response_body_er ) && isset( $response_body_er->error->errors[0]->detail ) ) {
		$msg = $response_body_er->error->errors[0]->detail;
		print_r( $msg );
	}
	if ( isset( $response_body_er ) && isset( $response_body_er->error ) ) {
		$msg = $response_body_er->error->message;
		print_r( $msg );
	}
	$imageData = null;
	$text         = 'pic-' . implode( '-', $data['order_id'] );
	if ( $response_body && empty( $response_body_er ) ) {
		

		$parts = explode( '--', $response_body );
		foreach ( $parts as $part ) {
			$splited_array = explode( "\r\n\r\n", $part, 2 );
			if ( count( $splited_array ) >= 2 ) {
						
				list($rawHeaders,$content) = $splited_array;
			}
					
			$headers = [];

			if ( isset( $rawHeaders ) ) {
				foreach ( explode( "\r\n", $rawHeaders ) as $header ) {
					$splited_array_2 = explode( ': ', $header );
					if ( count( $splited_array_2 ) >= 2 ) {
						list($name,$value) = $splited_array_2;
						$headers[ $name ] = $value;
					}                       
				}
			}

			$contentDisposition = isset( $headers['Content-Disposition'] ) ? $headers['Content-Disposition'] : '';
			if ( strpos( $contentDisposition, 'name="SCANFormMetaData"' ) !== false ) {
						
				$metadata = json_decode( $content, true );
			} elseif ( strpos( $contentDisposition, 'name="SCANFormImage"' ) !== false ) {
						
				$imageData = trim( $content );
			}
		}
		

		
		
		// Decode the base64 data to binary data
		$pdf_content = base64_decode( $imageData );

		// Save the binary data to a temporary file
		$temp_pdf_path = tempnam( sys_get_temp_dir(), 'pdf_' ) . '.pdf';
		file_put_contents( $temp_pdf_path, $pdf_content );

		// Use FPDI to manipulate the PDF if needed
		// Example: Add a watermark
		// use setasign\Fpdi\Fpdi;

		$pdf = new Fpdi();
		$page_count = $pdf->setSourceFile( $temp_pdf_path );
		for ( $page_no = 1; $page_no <= $page_count; $page_no++ ) {
			$pdf->AddPage();
			$tpl_idx = $pdf->importPage( $page_no );
			$pdf->useTemplate( $tpl_idx );
			// Add a watermark or other manipulations here
		}
		// Save the manipulated PDF to a new temporary file
		$manipulated_pdf_path = tempnam( sys_get_temp_dir(), 'pdf_' ) . '.pdf';
		$pdf->Output( 'F', $manipulated_pdf_path );

		// Serve the PDF for download
		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: attachment; filename="USPS-SCAN_FORM-' . $text . '".pdf"' );
		readfile( $manipulated_pdf_path );

		// Clean up temporary files
		unlink( $temp_pdf_path );
		unlink( $manipulated_pdf_path );
				

		
	}
	
	

}
