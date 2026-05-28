<?php
use Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController;


class WF_Tracking_Admin_Usps {

	const SHIPPING_METHOD_DISPLAY = 'Tracking';
	const TRACKING_TITLE_DISPLAY  = 'USPS Shipment Tracking';

	const TRACK_SHIPMENT_KEY   = 'wf_usps_shipment'; //Note: If this key is getting changed, do the same change in JS code below.
	const SHIPMENT_SOURCE_KEY  = 'wf_usps_shipment_source';
	const SHIPMENT_RESULT_KEY  = 'wf_usps_shipment_result';
	const TRACKING_MESSAGE_KEY = 'wfuspsmsg';
	const TRACKING_METABOX_KEY = 'WF_Tracking_Metabox_usps';

	private $tracking_data;
	private function wf_init() {
		if ( ! class_exists( 'WfTrackingFactory' ) ) {
			include_once  'track/class-wf-tracking-factory.php' ;
		}
		if ( ! class_exists( 'WfTrackingUtil' ) ) {
			include_once  'track/class-wf-tracking-util.php' ;
		}

		// Sorted tracking data.
		$this->tracking_data = WfTrackingUtil::load_tracking_data( true );
	}


	public function __construct() {
		$this->wf_init();

		if ( is_admin() ) { 
			
			add_action( 'add_meta_boxes', array( $this, 'wf_add_tracking_metabox' ), 15 );
			if ( isset( $_GET[ self::TRACK_SHIPMENT_KEY ] ) ) {
				add_action( 'init', array( $this, 'wf_display_admin_track_shipment' ), 15 );
			}
		}
		// Shipment Tracking - Customer Order Details Page.
		add_action( 'woocommerce_view_order', array( $this, 'wf_display_tracking_info_for_customer' ), 6 );
		add_action( 'woocommerce_view_order', array( $this, 'wf_display_tracking_api_info_for_customer' ), 20 );
		add_action( 'woocommerce_email_order_meta', array( $this, 'wf_add_tracking_info_to_email' ), 20 );
	}

	public function wf_add_tracking_info_to_email( $order, $sent_to_admin = false, $plain_text = false ) {
		global $woocommerce;
		$order_id = ( version_compare( WC()->version, '2.7.0', '<' ) ) ? $order->id : $order->get_id();
		$order_data = wc_get_order( $order_id );

		$shipment_result_array = $order_data->get_meta( self::SHIPMENT_RESULT_KEY, true );

		if ( ! empty( $shipment_result_array ) ) {
			// Simplior edit - START
			//echo '<h3>' . esc_attr( 'Shipping Detail', 'wf-usps-woocommerce-shipping' ) . '</h3>';
			//echo '<h3 style="padding:0px 35px;color:#000;font-size:16px;">'.__( 'Shipping Details', 'wf-usps-woocommerce-shipping' ).'</h3>';
			$shipment_source_data = $this->get_shipment_source_data( $order_id );
			$order_notice         = WfTrackingUtil::get_shipment_display_message( $shipment_result_array, $shipment_source_data );
			//echo '<p>' . esc_attr_e( $order_notice ) . '</p></br>';
			//echo '<p>' . wp_kses_post( $order_notice ) . '</p></br>';
			// Simplior edit - END
		}
	}
 
	public function wf_display_tracking_info_for_customer( $order_id ) {
		
		$order_data = wc_get_order( $order_id );
		$shipment_result_array = $order_data->get_meta( self::SHIPMENT_RESULT_KEY, true );

		if ( ! empty( $shipment_result_array ) ) {
			// Note: There is a bug in wc_add_notice which gives inconstancy while displaying messages.
			// Uncomment after it gets resolved.
			// $this->display_notice_message( $order_notice );
			$shipment_source_data = $this->get_shipment_source_data( $order_id );
			$order_notice         = WfTrackingUtil::get_shipment_display_message( $shipment_result_array, $shipment_source_data );
			echo esc_attr( $order_notice );
		}
	}

	public function wf_display_tracking_api_info_for_customer( $order_id ) {
		$turn_off_api = get_option( WfTrackingUtil::TRACKING_SETTINGS_TAB_KEY . WfTrackingUtil::TRACKING_TURN_OFF_API_KEY );
		if ( 'yes' == $turn_off_api ) {
			return;
		}
		$order_data = wc_get_order( $order_id );

		
		$shipment_result_array    = $order_data->get_meta( self::SHIPMENT_RESULT_KEY, true );
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		if ( ! is_array( $usps_label_details_array ) ) {
			return;
		}
		$key = 0;
		foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
			if ( isset( $shipment_result_array['tracking_info_api'][ $key ]['tracking_id'] ) ) {
				if ( $shipment_result_array['tracking_info_api'][ $key ]['tracking_id'] != $shipment_id ) {

				  $shipment_result_array['tracking_info_api'][] = array(
					  'tracking_link' => 'https://tools.usps.com/go/TrackConfirmAction_input?qtc_tLabels1=', 
					  'tracking_id'   => $shipment_id,
				  );
				}
				$key++;
			} else {
				if ( isset( $shipment_result_array['tracking_info_api'] ) ) {
				  $shipment_result_array['tracking_info_api'][] = array(
					  'tracking_link' => 'https://tools.usps.com/go/TrackConfirmAction_input?qtc_tLabels1=', 
					  'tracking_id'   => $shipment_id,
				  );
				} 
			}
		}
		
		if ( ! empty( $shipment_result_array ) ) {
			if ( ! empty( $shipment_result_array['tracking_info_api'] ) ) {
				$this->display_api_message_table( $shipment_result_array['tracking_info_api'] );
			}
		}
	}


	public function wf_add_tracking_metabox() {

			
		global $post;
		$post_data = $post;
		$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		if ( ! $post && '' == $id ) {
			return;
		}
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( $id );
		}
		if ( ! in_array( $post_data->post_type, array( 'shop_order' ) ) ) {
			return;
		}
			
		$order = $this->wf_load_order( $post_data->ID );
		if ( ! $order ) {
			return;
		} 

			$screen = wc_get_container()->get( CustomOrdersTableController::class )->custom_orders_table_usage_is_enabled() ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
			add_meta_box( self::TRACKING_METABOX_KEY, __( self::TRACKING_TITLE_DISPLAY, 'wf-usps-woocommerce-shipping' ), array( $this, 'wf_tracking_metabox_content' ), $screen, 'side', 'default' );

	}

	public function wf_tracking_metabox_content() {
		global $post;
		$post_data = $post;
		$shipmentId = '';
		
		$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		if ( ! $post && '' == $id ) {
			return;
		}
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( $id );
		}
		$order        = $this->wf_load_order( $post_data->ID );
		$tracking_url = admin_url( '/post.php?post=' . ( $post_data->ID ) );
		$shipment_source_data = $this->get_shipment_source_data( $post_data->ID );
		?>
		<ul class="order_actions submitbox">
			<li id="actions" class="wide">
				<select name="shipping_service_usps" id="shipping_service_usps">
	<?php
				echo "<option value=''>" . esc_attr( 'None', 'wf-usps-woocommerce-shipping' ) . '</option>';
			   
					echo '<option value=' . 'united-states-postal-service-usps' . selected( $shipment_source_data['shipping_service'], 'united-states-postal-service-usps' ) . ' >' . esc_attr( 'USPS', 'wf-usps-woocommerce-shipping' ) . '</option>';
				
		?>
				</select><br>
				<strong><?php echo wp_kses_post( 'Enter Tracking IDs', 'wf-usps-woocommerce-shipping' ); ?></strong>
				<img class="help_tip" style="float:none;" data-tip="<?php echo wp_kses_post( 'Comma separated, in case of multiple shipment ids for this order.', 'wf-usps-woocommerce-shipping' ); ?>" src="<?php echo esc_url( WC()->plugin_url() ); ?>/assets/images/help.png" height="16" width="16" /><br>
				<textarea id="tracking_usps_shipment_ids" class="input-text" type="text" name="tracking_usps_shipment_ids" ><?php echo wp_kses_post( $shipment_source_data['shipment_id_cs'] ); ?></textarea><br>
				<strong>Shipment Date</strong>
				<img class="help_tip" style="float:none;" data-tip="<?php echo wp_kses_post( 'This field is Optional.', 'wf-usps-woocommerce-shipping' ); ?>" src="<?php echo esc_url( WC()->plugin_url() ); ?>/assets/images/help.png" height="16" width="16" /><br>
				<input type="text" id="order_date_usps" class="date-picker" value="<?php echo wp_kses_post( $shipment_source_data['order_date'] ); ?>"></p>
			</li>
			<li id="" class="wide">
				<a class="button button-primary woocommerce_shipment_usps_tracking tips" href="<?php echo wp_kses_post( $tracking_url ); ?>" data-tip="<?php echo esc_html( 'Save/Show Tracking Info', 'wf-usps-woocommerce-shipping' ); ?>"><?php echo esc_html( 'Save/Show Tracking Info', 'wf-usps-woocommerce-shipping' ); ?></a>
			</li>
		</ul>
		<script>
			jQuery(document).ready(function($) {
				$( ".date-picker" ).datepicker();
			});
			
			jQuery("a.woocommerce_shipment_usps_tracking").on("click", function() {
			   location.href = this.href + '&wf_usps_shipment=' + jQuery('#tracking_usps_shipment_ids').val().replace(/ /g,'')+'&shipping_service='+ jQuery( "#shipping_service_usps" ).val()+'&order_date='+ jQuery( "#order_date_usps" ).val();
			   return false;
			});
		</script>
	<?php
	}

	public  function display_api_message_table( $tracking_info_api_array ) {
		echo '<h3>' . wp_kses_post( self::TRACKING_TITLE_DISPLAY, 'wf-usps-woocommerce-shipping' ) . '</h3>';
		echo '<table class="shop_table wooforce_tracking_details">
            <thead>
                <tr>
                    <th class="product-name">' . wp_kses_post( 'Shipment ID', 'wf-usps-woocommerce-shipping' ) . '<br/>(' . wp_kses_post( 'Follow link for detailed status.', 'wf-usps-woocommerce-shipping' ) . ')</th>
                    <th class="product-total">' . wp_kses_post( 'Status', 'wf-usps-woocommerce-shipping' ) . '</th>
                </tr>
            </thead>
            <tfoot>';
			$key = 0;

		foreach ( $tracking_info_api_array as $tracking_info_api ) {
			$key++;
			$url = esc_url( untrailingslashit( plugins_url() ) ) . '/usps-woocommerce-shipping/resources/images/usps_tracking.jpg';
			echo '<tr>';

			echo '<th scope="row">' . '<a href="' . wp_kses_post( $tracking_info_api['tracking_link'] ) . '" target="_blank">' . wp_kses_post( $tracking_info_api['tracking_id'] ) . '</a></th>';
			echo '<th scope="row">';
			?>

			<a href="<?php echo( '#elex-stamps-pickup-popup' . wp_kses_post( $key ) ); ?>" class="usps_tracking_view">
		  <img src="<?php echo esc_url_raw( $url ); ?>" style="height: 30px;width: 30px;"/></a>
		  <div id="<?php echo( 'elex-stamps-pickup-popup' . wp_kses_post( $key ) ); ?>" class="elex-stamps-pickup-overlay">
			   <div class="elex-stamps-pickup-popup">
						<?php $url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_log.png'; ?>
						<div style="width: 500px !important;">
							<img src="<?php echo wp_kses_post( $url ); ?>"/>
						</div>
						<a class="close">&times;</a>
						<div class="content" style="text-align: left">
							
						   <?php
						   $api_uri       = 'https://production.shippingapis.com/ShippingAPI.dll';
							$xml_request  = '<?xml version="1.0" encoding="UTF-8" ?>';
							$xml_request .= '<TrackFieldRequest USERID = "570CYDTE1766" PASSWORD="592PG80EY428">';
							$xml_request .= '<Revision>1</Revision>';
							$xml_request .= '<ClientIp>127.0.0.1</ClientIp>';
							$xml_request .= '<SourceId>Apple</SourceId>'; 
							$xml_request .= '<TrackID ID = ';
							$xml_request .= '"';
							$xml_request .= $tracking_info_api['tracking_id'];
							$xml_request .= '"';
							$xml_request .= '></TrackID>';
							$xml_request .= '</TrackFieldRequest>';
							$request      = $api_uri . '&API=TrackV2&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request );
							$response     = wp_remote_post(
								$api_uri,
								array(
									'timeout'   => 70,
									'sslverify' => 0,
									'body'      => $request,
								)
							);
							$val          = 0;
							$res          = simplexml_load_string( $response['body'] );
							$response     = json_encode( $res );
							$responses    = json_decode( $response, true );
						   if ( isset( $responses['TrackInfo'] ) && isset( $responses['TrackInfo']['StatusSummary']['Event'] ) && 'Delivered' == $responses['TrackInfo']['StatusSummary']['Event'] ) {
								?>
								<style type="text/css">
									.progress-bar {
										  position: absolute;
										  height: 10px;
										  width: 25%;
										  top: 20px;
										  left: 10%;
										  background: #bbb;
									}
								  .usps_first {
									background: #0C84D9;
								  }
								  .second {
									left: 37%;
									background: #0C84D9;
								  }
								  .third {
									left: 60%;
									background: #0C84D9;
								  }
								</style>
							 <?php } elseif ( isset( $responses['TrackInfo'] ) && isset( $responses['TrackInfo']['StatusSummary']['Event'] ) && 'Acceptance' == $responses['TrackInfo']['StatusSummary']['Event'] ) { ?>
									<style type="text/css">
									.progress-bar {
										  position: absolute;
										  height: 10px;
										  width: 25%;
										  top: 20px;
										  left: 10%;
										  background: #bbb;
									}
								  .usps_first {
									background: #0C84D9;
								  }
								  .second {
									left: 37%;
									
								  }
								  .third {
									left: 60%;
									
								  }
								</style>
							<?php } elseif ( isset( $responses['TrackInfo'] ) && isset( $responses['TrackInfo']['StatusSummary']['Event'] ) && 'Package in transit' == $responses['TrackInfo']['StatusSummary']['Event'] ) { ?>
									<style type="text/css">
									.progress-bar {
										  position: absolute;
										  height: 10px;
										  width: 25%;
										  top: 20px;
										  left: 10%;
										  background: #bbb;
									}
								  .usps_first {
									background: #0C84D9;
								  }
								  .second {
									left: 37%;
									
								  }
								  .third {
									left: 60%;
									
								  }
								</style>
							<?php } elseif ( isset( $responses['TrackInfo'] ) && isset( $responses['TrackInfo']['StatusSummary']['Event'] ) && 'Out for delivery' == $responses['TrackInfo']['StatusSummary']['Event'] ) { ?>
									<style type="text/css">
									.progress-bar {
										  position: absolute;
										  height: 10px;
										  width: 25%;
										  top: 20px;
										  left: 10%;
										  background: #bbb;
									}
								  .usps_first {
									background: #0C84D9;
								  }
								  .second {
									left: 37%;
									background: #0C84D9;
									
								  }
								  .third {
									left: 60%;
									
								  }
								</style>
						<?php 
							}
							?>
						   
							<div style="color: green">
								<?php 
								if ( isset( $responses['TrackInfo'] ) ) {
									?>
											</br><strong>
											<?php 
											echo wp_kses_post( 'Tracking ID : ' );
											print_r( $responses['TrackInfo']['@attributes']['ID'] ); 
											?>
											</strong></br></br>
										<?php
								}
								?>
							</div>

							<?php if ( isset( $responses['TrackInfo']['Error']['Description'] ) ) { ?>
								   <span style="color:red;"> <?php echo wp_kses_post( $responses['TrackInfo']['Error']['Description'] ); ?></span>
									
								<?php 
							} else { 
								?>
									<div class="usps_wrapper">
									  <div class="margin-area">
										<div class="dot one">1</div>
										<div class="dot two">2</div>
										<div class="dot three">3</div>
										<div class="dot four">4</div>
										<div class="progress-bar usps_first"></div>
										<div class="progress-bar second"></div>
										<div class="progress-bar third"></div>
										<div class="message message-1">
										 Picked up 
										</div>
										<div class="message message-2">Package in transit</div>
										<div class="message message-3">Out for delivery</div>
										<div class="message message-4">Delivered</div>
									  </div>
									</div>
								</br></br>
									<span><?php echo wp_kses_post( $responses['TrackInfo']['StatusSummary'], 'usps-woocommerce-shipping' ); ?></span>
							<table style=" width:100%; font-size:small !important; margin-bottom:5px;">
							<thead align="center">
								<tr bgcolor="white" class="elex-stamps-pickup-header-row" style="height: 40px;">
									<th>
										<strong><?php echo  wp_kses_post( 'Date&Time', 'usps-woocommerce-shipping' ); ?></strong>
									</th>
									<th>
										<strong><?php echo wp_kses_post( 'Status', 'usps-woocommerce-shipping' ); ?></strong>
									</th>
									<th>
										<strong><?php echo wp_kses_post( 'City', 'usps-woocommerce-shipping' ); ?></strong>
									</th>
									<th>
										<strong><?php echo wp_kses_post( 'State', 'usps-woocommerce-shipping' ); ?></strong>
									</th>
									<th>
										<strong><?php echo wp_kses_post( 'Country', 'usps-woocommerce-shipping' ); ?></strong>
									</th>
								</tr>
							</thead> 
							<?php 
								if ( isset( $responses['TrackInfo'] ) ) {
									foreach ( $responses['TrackInfo'] as $key => $value ) {
										if ( 'TrackDetail' == $key ) {
											?>
								<tr bgcolor="white" class="elex-stamps-pickup-row" align="center">
										<th>
											<strong><?php echo wp_kses_post( $responses['TrackInfo'][ $key ]['EventTime'] . $responses['TrackInfo'][ $key ]['EventDate'] ); ?></strong>
										</th>
										<th style="color:green;">
											<strong><?php echo wp_kses_post( $responses['TrackInfo'][ $key ]['Event'] ); ?></strong>
										</th>
										<th>
											<strong><?php echo wp_kses_post( $responses['TrackInfo'][ $key ]['EventCity'] ); ?></strong>
										</th>
										<th>
											<strong><?php echo wp_kses_post( $responses['TrackInfo'][ $key ]['EventState'] ); ?></strong>
										</th>
										<th>
											<strong><?php echo wp_kses_post( $responses['TrackInfo'][ $key ]['EventCountry'] ); ?></strong>
										</th>
								</tr>   
								<?php 
										}
									}
								} 
								?>
						</table>

							<?php } ?>   
						</div>
						<script type="text/javascript">
						  jQuery(".close").click(function(){
							  jQuery(".elex-stamps-pickup-overlay").css('display','none');
						  });
						  jQuery(".usps_tracking_view").click(function(){
							  jQuery(".elex-stamps-pickup-overlay").css('display','block');
						  });
					  </script>
					</div>
		  </div><?php
		  echo '</th>';
			
			if ( ! isset( $tracking_info_api['api_tracking_status'] ) ) {
				$message = wp_kses_post( 'Unable to update real time status at this point of time. Please follow the link on shipment id to check status.', 'wf-usps-woocommerce-shipping' );
			} else {
				$message = $tracking_info_api['api_tracking_status'];
			}
			echo '<td><span>' . wp_kses_post( $message, 'wf-usps-woocommerce-shipping' ) . '</span></td>';
			echo '</tr>';
		}
		echo '</tfoot>
        </table>';
	}

	public function display_notice_message( $message, $type = 'notice' ) {
		if ( version_compare( WOOCOMMERCE_VERSION, '2.1', '>=' ) ) {
			wc_add_notice( $message, $type );
		} else {
			global $woocommerce;
			$woocommerce->add_message( $message );
		}
	}

	

	public function get_shipment_source_data( $post_id ) {
		$order_data = wc_get_order( $post_id );
		$shipment_source_data = $order_data->get_meta( self::SHIPMENT_SOURCE_KEY, true );
		
		if ( empty( $shipment_source_data ) || ! is_array( $shipment_source_data ) ) {
			$shipment_source_data                     = array();
			$shipment_source_data['shipment_id_cs']   = '';
			$shipment_source_data['shipping_service'] = '';
			$shipment_source_data['order_date']       = '';
		}
		return $shipment_source_data;
	}

	public function wf_display_admin_track_shipment() {


		if ( ! $this->wf_user_check() ) {
			wp_kses_post( "You don't have admin privileges to view this page.", 'wf-usps-woocommerce-shipping' );
			exit;
		}

		$post_id = isset( $_GET['post'] ) ? sanitize_text_field( wp_unslash( $_GET['post'] ) ) : '';
		if ( '' === $post_id ) {
			return;
		}
		$order_data = wc_get_order( $post_id );
		$shipment_id_cs   = isset( $_GET[ self::TRACK_SHIPMENT_KEY ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::TRACK_SHIPMENT_KEY ] ) ) : '';
		$shipping_service = isset( $_GET['shipping_service'] ) ? sanitize_text_field( wp_unslash( $_GET['shipping_service'] ) ) : '';
		$order_date       = isset( $_GET['order_date'] ) ? sanitize_text_field( wp_unslash( $_GET['order_date'] ) ) : '';
		// Setting up custom message option.
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null ); 
		if ( ! empty( $usps_settings['custom_message'] ) ) {
			update_option( WfTrackingUtil::TRACKING_SETTINGS_TAB_KEY . WfTrackingUtil::TRACKING_MESSAGE_KEY, $usps_settings['custom_message'] );
		}
		$shipment_source_data = WfTrackingUtil::prepare_shipment_source_data( $post_id, $shipment_id_cs, $shipping_service, $order_date );
		$shipment_result      = $this->get_shipment_info( $post_id, $shipment_source_data );
		
		if ( null != $shipment_result && is_object( $shipment_result ) ) {
			$shipment_result_array = WfTrackingUtil::convert_shipment_result_obj_to_array( $shipment_result );
			
			$order_data->update_meta_data( self::SHIPMENT_RESULT_KEY, $shipment_result_array );
			$order_data->save();

			$admin_notice = WfTrackingUtil::get_shipment_display_message( $shipment_result_array, $shipment_source_data );

		} else {

			$admin_notice = __( 'Unable to update tracking info.', 'wf-usps-woocommerce-shipping' );
			$order_data->update_meta_data( self::SHIPMENT_RESULT_KEY, '' );
			$order_data->save();

		}

		self::display_admin_notification_message( $post_id, $admin_notice );
		
		$wftrackingmsg = 5;
		wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&' . self::TRACKING_MESSAGE_KEY . '=' . $wftrackingmsg ) );
		exit;
	}

	public static function display_admin_notification_message( $post_id, $admin_notice ) {
		$order_data = wc_get_order( $post_id );

		$order_data->update_meta_data( self::TRACKING_MESSAGE_KEY, $admin_notice );
		$order_data->save();
	}
	
	public static function get_admin_notification_message_var() {
		$wftrackingmsg = 5;
		return self::TRACKING_MESSAGE_KEY . '=' . $wftrackingmsg;
	}

	public function get_shipment_info( $post_id, $shipment_source_data ) {

		if ( empty( $post_id ) ) {
			$wftrackingmsg = 0;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&' . self::TRACKING_MESSAGE_KEY . '=' . $wftrackingmsg ) );
			exit;
		}
		$order_data = wc_get_order( $post_id );

		
		if ( '' == $shipment_source_data['shipping_service'] ) {
			$order_data->update_meta_data( self::SHIPMENT_SOURCE_KEY, $shipment_source_data );
			$order_data->update_meta_data( self::SHIPMENT_RESULT_KEY, '' );
			$order_data->save();
			$wftrackingmsg = 6;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&' . self::TRACKING_MESSAGE_KEY . '=' . $wftrackingmsg ) );
			exit;
		}
		
		$order_data->update_meta_data( self::SHIPMENT_SOURCE_KEY, $shipment_source_data );
		$order_data->save();
		try {
			$shipment_result = WfTrackingUtil::get_shipment_result( $shipment_source_data );
		} catch ( Exception $e ) {
			$wftrackingmsg = 0;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&' . self::TRACKING_MESSAGE_KEY . '=' . $wftrackingmsg ) );
			exit;
		}

		return $shipment_result;
	}

	public function wf_load_order( $orderId ) {
		if ( ! class_exists( 'WC_Order' ) ) {
			return false;
		}
		return new WC_Order( $orderId );      
	}

	public function wf_user_check() {
		if ( is_admin() ) {
			return true;
		}
		return false;
	}
}

new WF_Tracking_Admin_Usps();

?>
