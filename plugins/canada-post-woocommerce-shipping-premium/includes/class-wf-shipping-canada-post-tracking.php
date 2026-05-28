<?php
class wf_shipping_canada_post_tracking{
	
	public $settings, $username, $password, $customerId, $contractId, $mailedBy, $mobo, $groupId, $production, $serviceUrl, $add_trackingpin_shipmentid, $tracking_url;

	public function __construct()
	{
		$this->settings = get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', null );

		$this->username = $this->settings['merchant_username']; 
		$this->password = $this->settings['merchant_password'];
		$this->customerId = $this->settings['customer_number'];
		$this->contractId = $this->settings['contract_number'];
		$this->mailedBy = $this->customerId;
		$this->mobo = $this->customerId;
		$this->groupId = '4326432';
		
		// $this->serviceUrl = $this->settings['service_url'];
		$this->production = isset($this->settings['production']) && $this->settings['production'] == 'yes' ? true : false;
		$this->serviceUrl = ($this->production) ? "https://soa-gw.canadapost.ca/rs/" : "https://ct.soa-gw.canadapost.ca/rs/";	
		
		$this->add_trackingpin_shipmentid = isset($this->settings['add_trackingpin_shipmentid']) ? $this->settings['add_trackingpin_shipmentid'] : 'no';
		if($this->add_trackingpin_shipmentid == 'yes'){
			add_action( 'woocommerce_order_details_after_order_table', array( $this, 'woocommerce_order_display_track_shipment' ) );	
			add_action( 'woocommerce_email_order_meta', array( $this, 'woocommerce_email_display_track_shipment' ), 10, 3 );
		}
		$this->tracking_url = 'https://www.canadapost.ca/track-reperage/en#/details/';
	}
	
	public function woocommerce_email_display_track_shipment ( $order ,$sent_to_admin = false, $plain_text = false ) {
		$this->woocommerce_order_display_track_shipment($order ,$sent_to_admin, $plain_text, true);
	}

	public function woocommerce_order_display_track_shipment ( $order ,$sent_to_admin = false, $plain_text = false, $from_email = false) {

		$order_id 		= $order->get_id();
		$tracking_ids	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_trackingPin', false);
		
		if( empty( $tracking_ids ) ) {
			return;
		}		

		$shipment_infos = $this->ph_cp_trackv2_response( $tracking_ids,$order_id);
		
		if( empty ( $shipment_infos ) || false == $shipment_infos ) {
			return;
		}
		if(!$from_email){
			echo '<h3>';
			echo __( 'Canada Post Shipment Tracking', 'wf-shipping-canada-post' );
			echo '</h3>';
			echo '<table class="shop_table wooforce_tracking_details">
				<thead>
					<tr>
						<th class="product-name">'. __( 'Shipment #:', 'wf-shipping-canada-post' ).'<br/>('. __( 'Follow link for detailed status', 'wf-shipping-canada-post' ).'.)</th>
						<th class="product-total">'. __( 'Tracking #:', 'wf-shipping-canada-post' ).'</th>
						<th class="product-total">'. __( 'Status:', 'wf-shipping-canada-post' ).'</th>
					</tr>
				</thead>
				<tfoot>';

				foreach ( $shipment_infos as $info_id => $message ) {
					$shipment_details= explode('||',$info_id);
					if(isset($shipment_details[1])){
						$shipment_id = $shipment_details[0];
						$tracking_id = $shipment_details[1];
					}
					else{
						//To support legacy
						$shipment_id = $shipment_details[0];
						$tracking_id = $shipment_details[0];
					}	
					echo '<tr>';
					echo '<th scope="row">'.'<a href="'.$this->tracking_url.$tracking_id.'" target="_blank">'.$shipment_id.'</a></th>';
					echo '<th scope="row">'.$tracking_id.'</th>';
					echo '<td><span>'.$message.'</span></td>';
					echo '</tr>';
				}
				echo '</tfoot>
			</table>';
		}
		else{
			if($plain_text){  
				echo "\n****************************************************\n\n";
				echo __( 'Canada Post Shipment Tracking', 'wf-shipping-canada-post' ) . "\n\n";
			}
			else{
				echo '<h2>' . __( 'Canada Post Shipment Tracking', 'wf-shipping-canada-post' ) . '</h2>';				
			}
			foreach ( $shipment_infos as $info_id => $message ) {
				$shipment_details= explode('||',$info_id);
				$shipment_id = $shipment_details[0];
				$tracking_id = $shipment_details[1];					
					
				if($plain_text){
					echo __( 'Shipment #:', 'wf-shipping-canada-post' ) . $shipment_id . "\n";
					echo __( 'Tracking #:', 'wf-shipping-canada-post' ) . $tracking_id . "\n";
					echo __( 'Tracking link for detailed status:', 'wf-shipping-canada-post' ) . $this->tracking_url.$tracking_id . "\n\n";					
				}
				else{
					echo '<p><strong>' . __( 'Shipment #:', 'wf-shipping-canada-post' ) . '</strong>' . $shipment_id . '</p>';
					echo '<p><strong>' . __( 'Tracking #:', 'wf-shipping-canada-post' ) . '</strong>' . $tracking_id . '</p>';
					echo '<p><strong>' . __( 'Tracking link for detailed status:', 'wf-shipping-canada-post' ) . '</strong>' . '<a href="'.$this->tracking_url.$tracking_id.'" target="_blank">'.$shipment_id.'</a></p>';				
				}				
			}			
			if($plain_text){  
				echo "\n****************************************************\n\n";
			}
		}
	}
	
	public function ph_cp_trackv2_response( $shipment_ids, $order_id ) {
		foreach ( $shipment_ids as $shipment_info ) {
			$shipment_details = explode('||',$shipment_info);
			
			//To support legacy
			if(isset($shipment_details[1]))
				$tracking_id = $shipment_details[1];
			else
				$tracking_id = $shipment_details[0];
			
			$endpoint = str_replace("rs/" , "", $this->serviceUrl) . 'vis/track/pin/'.$tracking_id.'/summary';		
			$response	= wp_remote_post( $endpoint,
				array(
					'method'		   => 'GET',
					'timeout'   => 70,
					'sslverify' => 0,
					'headers' => $this->ph_cp_get_request_header('application/vnd.cpc.track+xml','application/vnd.cpc.track+xml')					
				)
			);
			
			if ( ! empty( $response['body'] ) ) {
				$response = $response['body'];
			} else {
				$response = '';
			} 
			
			libxml_use_internal_errors(true);
			$tracking_status[$shipment_info] = '';
			$xml = simplexml_load_string($response);
			if (!$xml) {
				$tracking_status[$shipment_info] .= 'Failed loading XML' . "</br>";
				foreach(libxml_get_errors() as $error) {
					$tracking_status[$shipment_info] .=  $error->message . "</br>";
				}
			} else {
					
				$trackingSummary = $xml->children('http://www.canadapost.ca/ws/track');
				if ( $trackingSummary->{'pin-summary'} ) {
					foreach ( $trackingSummary as $pinSummary ) {
						$tracking_status[$shipment_info] .= 'PIN Number: ' . $pinSummary->{'pin'} . "</br>";
						$tracking_status[$shipment_info] .=  'Mailed On Date: ' . $pinSummary->{'event-date-time'} . "</br>";
						$tracking_status[$shipment_info] .=  'Event Description: ' . $pinSummary->{'event-description'} . "</br></br>";
					}
				} else {
					$messages = $xml->children('http://www.canadapost.ca/ws/messages');		
					if(!empty($messages)){
						foreach ( $messages as $message ) {
							$tracking_status[$shipment_info] .=  'Error Code: ' . $message->code . "</br>";
							$tracking_status[$shipment_info] .=  'Error Msg: ' . $message->description . "</br></br>";
						}
					}
					else{
						$messages = $xml->children('http://www.canadapost.ca/ws/track');		
						if(!empty($messages)){
							foreach ( $messages as $message ) {
								$tracking_status[$shipment_info] .=  'Error Code: ' . $message->code . "</br>";
								$tracking_status[$shipment_info] .=  'Error Msg: ' . $message->description . "</br></br>";
							}
						}
					}
				}
			}						
		}
		return 	$tracking_status;
	}
	
	private function ph_cp_get_request_header($accept,$contentType) {
	   return array(
			'Accept'		  => $accept,
			'Content-Type'	=> $contentType,
			'Authorization'   => 'Basic ' . base64_encode( $this->username . ':' . $this->password ),
			'Accept-language' => 'en-CA'
		);
	}	
}
new wf_shipping_canada_post_tracking();