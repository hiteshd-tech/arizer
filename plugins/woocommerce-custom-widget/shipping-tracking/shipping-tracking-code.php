<?php
function add_wc_menu_item() {
	add_submenu_page(
		'woocommerce',
		'Track Shipping',
		'Track Shipping',
		'manage_woocommerce',
		'tracking-code',
		'tracking_code_callback' 
	);
	add_submenu_page(
		'',
		'Track Shipping',
		'Track Shipping',
		'manage_options',
		'tracking-addon-email-settings',
		'tracking_addon_email_settings_callback'
	);
	add_action( 'admin_init', 'register_cws_settings' );
	//add_submenu_page( '', esc_html__( 'Email Text', 'woocommerce-memberships-addons' ), esc_html__( 'Email Text', 'woocommerce-memberships-addons' ), 'manage_options', 'tracking-addon-email-settings', array( $this, 'cws_email_text' ) );
	// add_theme_page("Theme Customization", "Arizer Settings", "manage_woocommerce", "theme-options", "theme_option_page", null, 99);
}
add_action("admin_menu", "add_wc_menu_item");

function register_cws_settings() {
    register_setting( 'cws-email-settings', 'cws_email_setting' );
}

function tracking_code_callback() {
	require_once 'shipping-tracking-code-browse.php';
}

function tracking_addon_email_settings_callback() {
	require_once 'shipping-tracking-email.php';
}

/*Enqueue Admin Script and Style*/
add_action('admin_enqueue_scripts', 'tracking_code_admin_enqueue_script_style');
function tracking_code_admin_enqueue_script_style($page){
	if($page == 'woocommerce_page_tracking-code'){
		wp_enqueue_script('tracking_code_script', plugins_url('js/trackingcode.js', __FILE__));
        wp_localize_script('tracking_code_script', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
        // wp_localize_script( 'sendyajax', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
		// wp_enqueue_script('jquery');
    }
}

add_action('wp_ajax_wc_run_tracking_code', 'wc_wc_run_tracking_code_callback');
function wc_wc_run_tracking_code_callback() {
	global $wpdb;
	$url=array();
	$file_name = $_POST['filename'];
	/*$uploadDirectory = plugin_dir_path( __FILE__ ) . "csv/";
	if(isset($_POST['file']) && $_POST['file']!='') {
		//Create csv file
		$file_name = $_POST['file'];
	    $outstream = fopen($uploadDirectory."/".$file_name.".csv", "w");
	    $fields = array('Order ID', 'Previous Status', 'New Status', 'Note');
	    fputcsv($outstream, $fields);
	    fclose($outstream);
	} else {
		//$file_name = $_POST['filename'];
	    //$outstream = fopen($uploadDirectory."/".$file_name.".csv", "w");
	}*/
	$id=$_POST['id'];
	$table = $wpdb->prefix.'shipping_tracking_code';
    $row = $wpdb->get_results("SELECT * FROM $table WHERE ID='".$id."' AND status=0 LIMIT 0, 1 ", OBJECT);
    if ($row){
        foreach($row as $val){
            $ID = $val->ID;
            $orderID = $val->order_id;
            $tracking_code = $val->tracking_code;
            $shipping_type = $val->shipping_type;
            $wf_shipping='';
            if($shipping_type=='united-states-postal-service-usps') {
                $admin_url = admin_url().'post.php?';
                $wf_shipping='wf_usps_shipment';
            } else if($shipping_type=='fedex') {
                $admin_url = admin_url().'?';
                $wf_shipping='wf_fedex_shipment';
            } else if($shipping_type=='canada-post') {
                $admin_url = admin_url().'?';
                $wf_shipping='wf_canadapost_shipment';
            }
            $created_date = date('Y-m-d');
            $order = new WC_Order($orderID);
            $order_status = $order->get_status();

            if($order_status!='cancelled' && $order_status!='failed' && $order_status!='refunded') {
                $url = $admin_url.'post='.$orderID.'&'.$wf_shipping.'='.$tracking_code.'&shipping_service='.$shipping_type.'&order_date='.$created_date;

                $curl = curl_init();
                // Set some options - we are passing in a useragent too here
                curl_setopt_array($curl, [
                    CURLOPT_RETURNTRANSFER => 1,
                    CURLOPT_URL => $url,
                    CURLOPT_USERAGENT => 'Codular Sample cURL Request'
                ]);
                // Send the request & save response to $resp
                $resp = curl_exec($curl);
                // Close request to clear up some resources
                curl_close($curl);

                $wpdb->update($table, array('status'=>1,'csv_file'=>$file_name.'.csv','previous_status'=>$order_status, 'is_accept'=>1), array('ID'=>$ID));
                
                //Update order status
                if (!empty($order)) {
                    $order->update_status( 'wc-shipped' );
                }
                //$fields = array($orderID, $order_status, 'Shipped', 'Successful');
                echo json_encode(array('status'=>'Success','msg'=>$orderID));
            } else {
                $wpdb->update($table, array('status'=>2,'csv_file'=>$file_name.'.csv','previous_status'=>$order_status, 'is_accept'=>1), array('ID'=>$ID));
                //$fields = array($orderID, $order_status, '', 'Because this order status is '.$order_status);
                echo json_encode(array('status'=>'Fail','msg'=>$orderID));
            }
            //fputcsv($outstream, $fields);
        }
        //fclose($outstream);
    } else {
    	echo json_encode(array('status'=>'Fail','msg'=>'No Order ID found.'));
    }
    die();
}


add_action('wp_ajax_wc_track_send_email','wp_ajax_wc_track_send_email_callback');
function wp_ajax_wc_track_send_email_callback(){
	global $wpdb;
	if(isset($_POST['file']) && $_POST['file']!='' ) {
		$file_name = $_POST['file'].'.csv';
		//Create csv file
		$uploadDirectory = plugin_dir_path( __FILE__ ) . "csv/";
	    $outstream = fopen($uploadDirectory."/".$file_name, "w");
	    $fields = array('Order ID', 'Previous Status', 'New Status', 'Note');
	    fputcsv($outstream, $fields);
	    //fclose($outstream);
	    $table = $wpdb->prefix.'shipping_tracking_code';
	    // echo "SELECT * FROM $table WHERE file_name='".$_POST['file']."' AND status!=0 ORDER BY ID ASC ";die;
		$row = $wpdb->get_results("SELECT * FROM $table WHERE file_name='".$_POST['file']."' AND status!=0 ORDER BY ID ASC ", OBJECT);
		if ($row){
			foreach($row as $val){
				$ID = $val->ID;
	        	$orderID = $val->order_id;
	        	$tracking_code = $val->tracking_code;
	        	$previous_status = $val->previous_status;
	        	//$order = new WC_Order($orderID);
				//$order_status = $order->get_status();
				if($val->status == 2) {
					$fields = array($orderID, $previous_status, '', 'Because this order status is '.$previous_status);
				} else {
					$fields = array($orderID, $previous_status, 'Shipped', 'Successful');
				}
	        	fputcsv($outstream, $fields);
			}
		}
		fclose($outstream);
		//After successfully run campain send email
		$cws_setting = get_option('cws_email_setting');
		$fullpath = $uploadDirectory.$file_name;
	    $email    = ( isset( $cws_setting['from_email'] ) && !empty( $cws_setting['from_email'] ) ) ? $cws_setting['from_email'] : '';
	    $admin_email = 'service@arizer.com';
	    $on_request_subject    = ( isset( $cws_setting['on_request_subject'] ) && !empty( $cws_setting['on_request_subject'] ) ) ? $cws_setting['on_request_subject'] : '';
	    $to             = $email;
	    $subject        = $on_request_subject;
	    $attachments    = array($fullpath);
	    $headers        = "MIME-Version: 1.0" . "\r\n";
	    $headers        .= "Content-type: text/html; charset=".get_bloginfo('charset')."" . "\r\n";
	    $headers        .= "From: Arizer <".$admin_email.">" . "\r\n";
	    $message        = ( isset( $cws_setting['on_request'] ) && !empty( $cws_setting['on_request'] ) ) ? $cws_setting['on_request'] : '';
	    $message		= str_replace('{FILE}', $attachments, $message);
	    wp_mail( $to, $subject, $message, $headers, $attachments );
	}
	echo 'Success';
	die();
}


//New
add_action('wp_ajax_nopriv_wc_get_order_id_by_filename', 'wc_wc_get_order_id_by_filename');
add_action('wp_ajax_wc_get_order_id_by_filename', 'wc_wc_get_order_id_by_filename');
function wc_wc_get_order_id_by_filename() {
	global $wpdb;
	
	$data = array();
	$filename = $_POST['filename'];
	$table = $wpdb->prefix.'shipping_tracking_code';
	$row = $wpdb->get_results("SELECT order_id,tracking_code FROM $table WHERE file_name='".$filename."' ", OBJECT);
    if ($row){
        $data['data']=$row;
        echo json_encode($data);
    } else {
    	echo json_encode($data);
    }
	
    die();
}
//New