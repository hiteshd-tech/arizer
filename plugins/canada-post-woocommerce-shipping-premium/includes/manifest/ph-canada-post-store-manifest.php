<form method="post" action="<?php echo $_SERVER['REQUEST_URI']; ?>">
	<style type="text/css">
		p {
			display: block;
			margin-top: 1em;
			margin-bottom: 1em;
			margin-left: 0;
			margin-right: 0;
			font-size: 1.2em;
		}
		.store_manifest_from_date_error {
			color: red;
			font-size: small;
			vertical-align: sub;
			display: none;
		}
	</style>

	<div class="wrap"><p>Select WooCommerce orders based on the Order Status and print manifest</p></div>

	<table class="form-table ph_canada_post_manifest_table" style="width:90%;" >
		
		<?php

		?>
		<tbody>

			<tr valign="top" class="ph_canada_post_manifest_options">

				<td class="forminp forminp-text" >

					<label for="manifest_from_order_status" >
						<?php echo  __( 'Order Status', 'wf-shipping-canada-post' ); ?>
					</label>

					<select name="manifest_from_order_status" id="manifest_from_order_status" style="margin: 0px 10px;" >
						<option value=""><?php echo  __( 'Select', 'wf-shipping-canada-post'); ?></option>
						<?php
						
						$statuses 		= wc_get_order_statuses();
						$order_status   = isset($_POST['manifest_from_order_status']) ? $_POST['manifest_from_order_status'] : '';

						$excluded_statuses = array(
							'wc-cancelled',
							'wc-failed',
						);

						if (isset($_GET['paged'])) {

							$from_date_temp    = get_option( 'woocommerce_ph_canada_post_from_date', array() );
							$to_date_temp      = get_option( 'woocommerce_ph_canada_post_to_date', array() );

							if (empty($order_status)) {
								$order_status = get_option( 'woocommerce_ph_canada_post_manifest_from_order_status', array());
							}
						}

						foreach ( $statuses as $status => $status_name ) {

							if( !in_array( esc_attr( $status ), $excluded_statuses ) ) {

								if($order_status == $status){
									echo '<option selected value="' . esc_attr( $status ) . '" ' . '>' . __( esc_html( $status_name ), 'wf-shipping-canada-post' ) . '</option>';
								}else{
									echo '<option  value="' . esc_attr( $status ) . '" ' . '>' . __( esc_html( $status_name ), 'wf-shipping-canada-post' ) . '</option>';
								}
							}
						}

						$from_date 	= '';
						$to_date 	= '';

						if (isset($_POST['store_manifest_from_date'])) {

							$from_date 	= $_POST['store_manifest_from_date'];

						} elseif (!empty($from_date_temp)) {

							$from_date 	= $from_date_temp;
						}

						if (isset($_POST['store_manifest_to_date'])) {

							$to_date 	= $_POST['store_manifest_to_date'];

						} elseif (!empty($to_date_temp)) {

							$to_date 	= $to_date_temp;
						}
						
						?>

					</select>

					<label for="store_manifest_from_date" style="margin: 0px 10px;"><?php echo  __( 'between', 'wf-shipping-canada-post' ); ?></label>

					<input name="store_manifest_from_date" id="store_manifest_from_date" type="date" style="margin: 0px 10px;" class="store_manifest_from_date" placeholder="" value="<?php echo $from_date; ?>">


					<label for="store_manifest_to_date" style="margin: 0px 10px;"><?php echo  __( '&', 'wf-shipping-canada-post' ); ?></label>

					<input name="store_manifest_to_date" id="store_manifest_to_date" style="margin: 0px 10px;" type="date" class="store_manifest_to_date" placeholder="" value="<?php echo $to_date;?>">

					<button type="submit" class="button button-primary ph_get_store_manifests" id="ph_get_store_manifests" style="margin: 0px 10px;" > <?php echo  __( 'Get Manifests', 'wf-shipping-canada-post'); ?> </button>
				</td>
			</tr>
		</tbody>
	</table>
	<br/>
	<span class="store_manifest_from_date_error">Please select the Order Status & Date, and try again..!</span>
	<br/><br/>
</form>

<?php
$result 		= array();
$order_status   = isset($_POST['manifest_from_order_status']) ? $_POST['manifest_from_order_status'] : '';
$from_date      = isset($_POST['store_manifest_from_date']) ? $_POST['store_manifest_from_date'] : '';
$to_date        = isset($_POST['store_manifest_to_date']) ? $_POST['store_manifest_to_date'] : '';
$order_matrix 	= array();

if (!empty($from_date) && !empty($to_date) && !empty($order_status)) {
	update_option( 'woocommerce_ph_canada_post_from_date', $from_date );
	update_option( 'woocommerce_ph_canada_post_to_date', $to_date );
	update_option( 'woocommerce_ph_canada_post_manifest_from_order_status', $order_status );			
}

if (empty($order_status) && isset($_GET['paged'])) {
	
	//Taking from DB for pagination table
	$order_matrix   = get_option( 'woocommerce_ph_canada_post_order_matrix', array() );
}

if( (!empty($order_status) && !empty($from_date) && !empty($to_date)) || (isset($order_matrix) && !empty($order_matrix)) ) {

	if (empty($order_matrix)) {

		$args 	= array(
			'limit' 		=> -1,
			'type' 			=> 'shop_order',
			'status' 		=> $order_status,
			'date_created'  => $from_date .'...'. $to_date,
		);

		$orders = wc_get_orders($args);

		if( !empty($orders) && is_array($orders) ) {

			foreach ($orders as $order) {

				if($order instanceof WC_Order) {

					$order_id 		= $order->get_id();
					$order_name 	= $order->get_formatted_billing_full_name();
					$order_date 	= $order->get_date_created();
					$status 		= ucfirst( $order->get_status() );
					$wp_date_format = get_option('date_format');
					$order_date 	= $order_date->format($wp_date_format);
					$all_manifests 	= '';

					$manifestArtifactLinkList 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_manifestArtifactLink', false);				
					$manifestArtifactAcceptList = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_manifestArtifactAccept', false);
					$manifestArtifactLinkList 	= array_unique($manifestArtifactLinkList);

					if( !empty($manifestArtifactLinkList) ) {

						foreach($manifestArtifactLinkList as $i => $manifestArtifactLink) {

							$manifestArtifactdownloadLink = admin_url('/post.php?ph_canadapost_view_manifest=' . base64_encode($manifestArtifactLink.'||'.$manifestArtifactAcceptList[$i].'||'.$order_id));

							$manifest 	= "<a class='button button-primary tips' style='' href='".$manifestArtifactdownloadLink."'><span style='padding:3px' class='dashicons  dashicons-printer'></span></a>&nbsp;";
							$all_manifests .= $manifest;
						}

					} else {
						continue;
					}

					$order_matrix[]= array(
						'order_id'     => $order_id.' '.$order_name,
						'order_date'   => $order_date,
						'order_status' => $status,
						'cp_manifest'  => $all_manifests);
				}
			}
			//Update to DB for pagination table
			update_option( 'woocommerce_ph_canada_post_order_matrix', $order_matrix );
		}
	}
	echo "<style>#the-list{font-size:13px; } "		
	. ".wp-list-table .column-id { width: 30px; font-size: 13px;}"
	. ".wp-list-table .column-Oredr { width: 50px; font-size: 13px; padding: 8px 13px ; }"
	. ".wp-list-table .column-Dele { width: 50px; padding: 8px 13px ; font-size: 13px; margin-bottom:15px; }"
	. ".wp-list-table .column-Status { width: 50px; padding: 8px 13px; font-size: 13px; }"
	. ".wp-list-table .column-Manifest { width: 50px; padding: 8px 13px ; font-size: 13px; margin-bottom:15px; }"
	. ".select2-container{ !important;font-size: 13px;}"
	. ".xa_sp_label{  resize:none;  word-wrap: break-word;  word-break: break-all; display:table-cell !important; word-wrap:break-word !important; border-style:none !important;background:none !important;	 width: 100%;  margin: 0px;box-shadow: none !important;  padding: 0px;} "
	. "#doaction{display:none} #doaction2{display:none} "
	. "</style>";

	$default 			= array('order_id','order_date','order_status','cp_manifest');
	$displayed_columns 	= $default; 
	$all_col 			= array(
		'order_id',
		'order_date',
		'order_status',
		'cp_manifest',
	);

	if(!class_exists('ph-canada-post-store-manifest-table.php')){
		include_once('ph-canada-post-store-manifest-table.php');
	}
	$list_table = new ph_canadapost_store_manifest_table( array( 'data' => $order_matrix, 'displayed_columns' => $displayed_columns ) );
	$list_table->prepare_items(); 
	$list_table->display();
}