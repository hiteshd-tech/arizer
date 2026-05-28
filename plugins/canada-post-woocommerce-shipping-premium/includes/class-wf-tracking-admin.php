<?php

use Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController;

defined('ABSPATH') || exit;

class WF_Tracking_Admin_CanadaPost
{
	const SHIPPING_METHOD_DISPLAY	= "Tracking";
	const TRACKING_TITLE_DISPLAY	= "CanadaPost Shipment Tracking";

	const TRACK_SHIPMENT_KEY		= "wf_canadapost_shipment"; //Note: If this key is getting changed, do the same change in JS code below.
	const SHIPMENT_SOURCE_KEY		= "wf_canadapost_shipment_source";
	const SHIPMENT_RESULT_KEY		= "wf_canadapost_shipment_result";
	const TRACKING_MESSAGE_KEY 		= "wfcanadaposttrackingmsg";
	const TRACKING_METABOX_KEY		= "WF_Tracking_Metabox_CanadaPost";

	public $tracking_data;

	private function ph_init() {
		if ( ! class_exists( 'PHCanadaPostTrackingFactory' ) )
			include_once ( 'track/class-wf-tracking-factory.php' );
		if ( ! class_exists( 'PHCanadaPostTrackingUtil' ) )
			include_once ( 'track/class-wf-tracking-util.php' );

		// Sorted tracking data.
		$this->tracking_data	= PHCanadaPostTrackingUtil::ph_cp_load_tracking_data( true );
	}

	function __construct(){
		$this->ph_init();

		if ( is_admin() ) {

			add_action('add_meta_boxes', array( $this, 'ph_add_tracking_metabox' ), 15, 2);
			add_action('admin_notices', array( $this, 'ph_admin_notice'), 15);

			if ( isset( $_GET[self::TRACK_SHIPMENT_KEY] ) ) {
				add_action( 'wp_loaded', array( $this, 'ph_display_admin_track_shipment' ) );
			}
		}
		

		// Shipment Tracking - Customer Order Details Page.
		add_action( 'woocommerce_view_order', array( $this, 'ph_display_tracking_info_for_customer' ), 6 );
		add_action( 'woocommerce_view_order', array( $this, 'ph_display_tracking_api_info_for_customer' ), 20 );
		add_action( 'woocommerce_email_order_meta', array( $this, 'ph_add_tracking_info_to_email'), 20 );
		// To get shipment tracking details outside
		add_action( 'ph_add_canadapost_tracking_info_to_email_action', array( $this, 'ph_add_tracking_info_to_email'));
	}

	function ph_add_tracking_info_to_email( $order, $sent_to_admin = false, $plain_text = false ) {
        
		$ordertype=$order->get_type();
		//To check whether it is shop order
       	if ( $ordertype!='shop_order' ) return false;

		$order_id = $order->get_id();
		$shipment_result_array 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id , self::SHIPMENT_RESULT_KEY);

		if( !empty( $shipment_result_array ) ) {
			echo '<h3>'.__( 'Shipping Detail', 'wf-shipping-canada-post' ).'</h3>';
			$shipment_source_data 	= $this->get_shipment_source_data( $order_id );
			$order_notice 	= PHCanadaPostTrackingUtil::ph_cp_get_shipment_display_message ( $shipment_result_array, $shipment_source_data );
			echo '<p>'.$order_notice.'</p></br>';
		}
	}
 
	public function ph_display_tracking_info_for_customer( $order_id ) {
		
		$shipment_result_array 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id , self::SHIPMENT_RESULT_KEY);

		if( !empty( $shipment_result_array ) ) {
			// Note: There is a bug in wc_add_notice which gives inconstancy while displaying messages.
			// Uncomment after it gets resolved.
			// $this->display_notice_message( $order_notice );
			$shipment_source_data 	= $this->get_shipment_source_data( $order_id );
			$order_notice 	= PHCanadaPostTrackingUtil::ph_cp_get_shipment_display_message ( $shipment_result_array, $shipment_source_data );
			echo $order_notice;
		}
	}

	public function ph_display_tracking_api_info_for_customer( $order_id ) {
		$turn_off_api = get_option( PHCanadaPostTrackingUtil::TRACKING_SETTINGS_TAB_KEY.PHCanadaPostTrackingUtil::TRACKING_TURN_OFF_API_KEY );
		if( 'yes' == $turn_off_api ) {
			return;
		}
		
		$shipment_result_array 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id , self::SHIPMENT_RESULT_KEY);

		if( !empty( $shipment_result_array ) ) {
			if( !empty( $shipment_result_array['tracking_info_api'] ) ) {
				$this->display_api_message_table( $shipment_result_array['tracking_info_api'] );
			}
		}
	}

	function display_api_message_table ( $tracking_info_api_array ) {
		
		echo '<h3>'.__( self::TRACKING_TITLE_DISPLAY, 'wf-shipping-canada-post' ).'</h3>';
		echo '<table class="shop_table wooforce_tracking_details">
			<thead>
				<tr>
					<th class="product-name">'.__( 'Shipment ID', 'wf-shipping-canada-post' ).'<br/>('.__( 'Follow link for detailed status.', 'wf-shipping-canada-post' ).')</th>
					<th class="product-total">'.__( 'Status', 'wf-shipping-canada-post' ).'</th>
				</tr>
			</thead>
			<tfoot>';

		foreach ( $tracking_info_api_array as $tracking_info_api ) {
			echo '<tr>';
			echo '<th scope="row">'.'<a href="'.$tracking_info_api['tracking_link'].'" target="_blank">'.$tracking_info_api['tracking_id'].'</a></th>';
			
			if( '' == $tracking_info_api['api_tracking_status'] ) {
				$message = __( 'Unable to update real time status at this point of time. Please follow the link on shipment id to check status.', 'wf-shipping-canada-post' );
			}
			else {
				$message = $tracking_info_api['api_tracking_status'];
			}
			echo '<td><span>'.__( $message, 'wf-shipping-canada-post' ).'</span></td>';
			echo '</tr>';
		}
		echo '</tfoot>
		</table>';
	}

	function display_notice_message( $message, $type = 'notice' ) {
		if ( version_compare( WOOCOMMERCE_VERSION, '2.1', '>=' ) ) {
			wc_add_notice( $message, $type );
		} else {
			global $woocommerce;
			$woocommerce->add_message( $message );
		}
	}

	function ph_admin_notice(){
				
		if( !isset( $_GET[ self::TRACKING_MESSAGE_KEY ] ) && empty( $_GET[ self::TRACKING_MESSAGE_KEY ] ) ) {
			return;
		}

		$is_hpo_enabled = class_exists('\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController') ? wc_get_container()->get(CustomOrdersTableController::class)->custom_orders_table_usage_is_enabled() : false;
		$order_id		= $is_hpo_enabled ? $_GET['id'] : $_GET['post'];

		$wftrackingmsg = $_GET[ self::TRACKING_MESSAGE_KEY ];

		switch ( $wftrackingmsg ) {
			case "0":
				echo '<div class="error"><p>'.self::SHIPPING_METHOD_DISPLAY.': '.__( 'Sorry, Unable to proceed.', 'wf-shipping-canada-post' ).'</p></div>';
				break;
			case "4":
				echo '<div class="error"><p>'.self::SHIPPING_METHOD_DISPLAY.': '.__( 'Unable to track the shipment. Please cross check shipment id or try after some time.', 'wf-shipping-canada-post' ).'</p></div>';
				break;
			case "5":
				$wftrackingmsg = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, self::TRACKING_MESSAGE_KEY);
				if( '' != trim( $wftrackingmsg )) {
					echo '<div class="updated"><p>'.__( $wftrackingmsg, 'wf-shipping-canada-post' ).'</p></div>';
				}
				break;
			case "6":
				echo '<div class="updated"><p>'.__( 'Tracking is unset.', 'wf-shipping-canada-post' ).'</p></div>';
				break;
			case "7":
				echo '<div class="updated"><p>'.__( 'Tracking Data is reset to default.', 'wf-shipping-canada-post' ).'</p></div>';
				break;
			default:
				break;
		}
	}

	function ph_add_tracking_metabox($post_type, $order)
	{
		$is_hpo_enabled = class_exists('\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController') ? wc_get_container()->get(CustomOrdersTableController::class)->custom_orders_table_usage_is_enabled() : false;
		$screen_type 	= $is_hpo_enabled ? wc_get_page_screen_id('shop-order') : 'shop_order';
		$order_object 	= ($order instanceof WP_Post) ? wc_get_order($order->ID) : (($order instanceof WC_Order) ? $order : '');

		if (!$order_object instanceof WC_Order ) {
			return; 
		}

		// Shipping method is available. 
		add_meta_box(
			self::TRACKING_METABOX_KEY,
			__( self::TRACKING_TITLE_DISPLAY, 'wf-shipping-canada-post' ), 
			[$this, 'ph_tracking_metabox_content'],
			$screen_type,
			'side', 
			'default'
		);
	}

	function get_shipment_source_data( $post_id ) {
		$shipment_source_data 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($post_id, self::SHIPMENT_SOURCE_KEY);
		
		if ( empty( $shipment_source_data ) || !is_array( $shipment_source_data ) ) {
			$shipment_source_data	= array();
			$shipment_source_data['shipment_id_cs']		= '';
			$shipment_source_data['shipping_service']	= '';
			$shipment_source_data['order_date']			= '';
		}
		return $shipment_source_data;
	}
	
	function ph_tracking_metabox_content($order)
	{

		$order = ($order instanceof WP_Post) ? wc_get_order($order->ID) : $order;
		$order_id = $order->get_id();
		$shipmentId 	= '';
		
		$tracking_url 	= admin_url( '/?post='.( $order_id ) );
		
		$shipment_source_data 	= $this->get_shipment_source_data( $order_id );

	?>
		<ul class="order_actions submitbox">
			<li id="actions" class="wide">
				<select name="shipping_service_canadapost" id="shipping_service_canadapost">
	<?php
				echo "<option value=''>".__( 'None', 'wf-shipping-canada-post' )."</option>";
				//foreach ( $this->tracking_data as $key => $details ) {
					//echo '<option value='.$key.' '.selected($shipment_source_data['shipping_service'], $key).' >'.__( $details[ "name" ], 'wf-shipping-canada-post' ).'</option>';
					echo '<option value='.'canada-post'.' '.selected($shipment_source_data['shipping_service'], 'canada-post').' >'.__( 'Canada Post', 'wf-shipping-canada-post' ).'</option>';
				//}
	?>
				</select><br>
				<strong><?php _e( 'Enter Tracking IDs', 'wf-shipping-canada-post' ) ?></strong>
				<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Comma separated, in case of multiple shipment ids for this order.', 'wf-shipping-canada-post' ); ?>" src="<?php echo WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /><br>
				<textarea id="tracking_canadapost_shipment_ids" class="input-text" type="text" name="tracking_canadapost_shipment_ids" ><?php echo $shipment_source_data['shipment_id_cs']; ?></textarea><br>
				<strong>Shipment Date</strong>
				<img class="help_tip" style="float:none;" data-tip="<?php _e( 'This field is Optional.', 'wf-shipping-canada-post' ); ?>" src="<?php echo WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /><br>
				<input type="text" id="order_date_canadapost" class="date-picker" value="<?php echo $shipment_source_data['order_date']; ?>"></p>
			</li>
			<li id="" class="wide">
				<a class="button button-primary woocommerce_shipment_canadapost_tracking tips" href="<?php echo $tracking_url; ?>" data-tip="<?php _e( 'Save/Show Tracking Info', 'wf-shipping-canada-post' ); ?>"><?php _e('Save/Show Tracking Info', 'wf-shipping-canada-post'); ?></a>
			</li>
		</ul>
		<script>
			jQuery(document).ready(function($) {
				$( "date-picker" ).datepicker();
			});
			
			jQuery("a.woocommerce_shipment_canadapost_tracking").on("click", function() {
			   location.href = this.href + '&wf_canadapost_shipment=' + jQuery('#tracking_canadapost_shipment_ids').val().replace(/ /g,'')+'&shipping_service='+ jQuery( "#shipping_service_canadapost" ).val()+'&order_date='+ jQuery( "#order_date_canadapost" ).val();
			   return false;
			});
		</script>
	<?php
	}

	function ph_display_admin_track_shipment() {
		if( !$this->ph_user_check() ) {
			_e( "You don't have admin privileges to view this page.", 'wf-shipping-canada-post' );
			exit;
		}

		$post_id 			= isset( $_GET['post'] ) ? $_GET['post'] : '';
		$shipment_id_cs		= isset( $_GET[ self::TRACK_SHIPMENT_KEY ] ) ? $_GET[ self::TRACK_SHIPMENT_KEY ] : '';
		$shipping_service	= isset( $_GET[ 'shipping_service' ] ) ? $_GET[ 'shipping_service' ] : '';
		$order_date			= isset( $_GET[ 'order_date' ] ) ? $_GET[ 'order_date' ] : '';

		$shipment_source_data	= PHCanadaPostTrackingUtil::ph_cp_prepare_shipment_source_data( $post_id, $shipment_id_cs, $shipping_service, $order_date );
		$shipment_result 		= $this->ph_cp_get_shipment_info( $post_id, $shipment_source_data );

		if ( null != $shipment_result && is_object( $shipment_result ) ) {
			$shipment_result_array = PHCanadaPostTrackingUtil::ph_cp_convert_shipment_result_obj_to_array ( $shipment_result );
			
			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data($post_id, self::SHIPMENT_RESULT_KEY, $shipment_result_array);
			$admin_notice = PHCanadaPostTrackingUtil::ph_cp_get_shipment_display_message ( $shipment_result_array, $shipment_source_data );
		}
		else {
			$admin_notice = __( 'Unable to update tracking info.', 'wf-shipping-canada-post' );
			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data($post_id, self::SHIPMENT_RESULT_KEY, '');
		}

		self::display_admin_notification_message( $post_id, $admin_notice );
	}

	public static function display_admin_notification_message( $post_id, $admin_notice ) {
		
		$wftrackingmsg = 5;
		PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data($post_id, self::TRACKING_MESSAGE_KEY, $admin_notice);
		
		if( ! headers_sent() ){
			wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit&'.self::TRACKING_MESSAGE_KEY.'='.$wftrackingmsg ) );
		}

		exit;
	}

	function ph_cp_get_shipment_info( $post_id, $shipment_source_data ) {

		if( empty( $post_id ) ) {
			$wftrackingmsg = 0;
			if( ! headers_sent() ){
				wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit&'.self::TRACKING_MESSAGE_KEY.'='.$wftrackingmsg ) );
			}
			exit;
		}

		$order = wc_get_order($post_id);
		$wc_order_storage = new PH_WC_Canada_Post_Storage_Handler($order);
		
 		if( '' == $shipment_source_data['shipping_service'] ) {
			
			$wc_order_storage->ph_update_meta_data(self::SHIPMENT_SOURCE_KEY, $shipment_source_data);
			$wc_order_storage->ph_update_meta_data(self::SHIPMENT_RESULT_KEY, '');

			$wftrackingmsg = 6;
			if( ! headers_sent() ){
				wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit&'.self::TRACKING_MESSAGE_KEY.'='.$wftrackingmsg ) );
			}
			exit;
		}
		
		$wc_order_storage->ph_update_meta_data(self::SHIPMENT_SOURCE_KEY, $shipment_source_data);

		$wc_order_storage->ph_save_meta_data();
		
		try {
			$shipment_result 	= PHCanadaPostTrackingUtil::ph_cp_get_shipment_result( $shipment_source_data );
		}catch( Exception $e ) {
			$wftrackingmsg = 0;
			if( ! headers_sent() ){
				wp_redirect( admin_url( '/post.php?post='.$post_id.'&action=edit&'.self::TRACKING_MESSAGE_KEY.'='.$wftrackingmsg ) );
			}
			exit;
		}

		return $shipment_result;
	}

	function ph_user_check() {
		if ( is_admin() ) {
			return true;
		}
		return false;
	}
}

new WF_Tracking_Admin_CanadaPost();

?>
