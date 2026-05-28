<div class="wrap woocommerce">
    <h1>Track Shipping Code</h1>
    <h2 class="nav-tab-wrapper woo-nav-tab-wrapper">
        <a class="nav-tab nav-tab-active" title="General" href="<?php echo admin_url( 'admin.php?page=tracking-code' ); ?>"><?php _e('General','woo-veritiv') ?></a>
        <a class="nav-tab" title="Email Settings" href="<?php echo admin_url( 'admin.php?page=tracking-addon-email-settings' );?>"><?php _e('Email Settings','woo-veritiv') ?></a>
    </h2>
    
    <div id="options-group-1" class="group basicsettings" >
        <?php
        if (isset($_POST['submit'])){
            //echo '<p>File upload button was clicked!</p>';
            file_upload_action();
        }
        function file_upload_action() {
            global $wpdb;
            global $post;
            $enableimport = true; 

            //echo "<p>File upload function is now running!</p>";

            $currentDir = getcwd();
            $uploadDirectory = plugin_dir_path( __FILE__ ) . "uploads/";

            //echo $uploadDirectory;

            $errors = []; // Store all foreseen and unforseen errors here

            $fileExtensions = ['csv']; // Get all the file extensions

            $fileName = $_FILES['myfile']['name'];
            $fileSize = $_FILES['myfile']['size'];
            $fileTmpName  = $_FILES['myfile']['tmp_name'];
            $fileType = $_FILES['myfile']['type'];
            $fileExtension = strtolower(end(explode('.',$fileName)));

            $uploadPath = $uploadDirectory . basename($fileName);

            //var_dump($fileTmpName);
            //var_dump($uploadPath);

            if (isset($_POST['submit'])) {

                if(!isset($_POST['shipping_type']) || $_POST['shipping_type']=='') {
                    $errors[] = '<p style="color:red">Please select shipping type</p>';
                }
                if (! in_array($fileExtension,$fileExtensions)) {
                    $errors[] = '<p style="color:red">Please upload a CSV file</p>';
                }

                if ($fileSize > 2000000) {
                    $errors[] = '<p>This file is more than 2MB. Sorry, it has to be less than or equal to 2MB</p>';
                }
                $errorMessage=0;
                if (empty($errors)) {
                    if(($handle = fopen($fileTmpName, 'r')) !== FALSE) {
                        $row = 0;
                        $csv=array();
                        $trackingidErr=array();
                        $orderidErr=array();
                        while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                            if($row==0)
                            {

                            } else {
                                $col_count = count($data);
                                $csv[$row]['order_id'] = $data[0];
                                $csv[$row]['tracking_code'] = $data[1];
                                //$csv[$row]['shipping_type'] = $_POST['shipping_type'];
                                
                                //Check if any tracking code not define in sheet
                                if($data[1]=='') {
                                    $trackingidErr[] = $data[0];
                                    //echo $errorMessage='<p style="color:red">Error: There are some tracking code missing!</p>'; return;
                                }
                                
                                //Check order id exist in order master or not
                                $order = wc_get_order($data[0]);
                                if(empty($order)) {
                                    $orderidErr[] = $data[0];
                                    //echo $errorMessage='<p style="color:red">Error: '.$data[0].' this order id not matched!</p>'; return;
                                }

                            }
                            $row++;
                        }
                        fclose($handle);
                        //Error messages
                        if(!empty($trackingidErr)) {
                            $errorMessage=1;
                            $ordIds = implode(' | ', $trackingidErr);
                            echo '<p style="color:red">Tracking code missing for this order ID: '.$ordIds.'</p>';
                        }
                        if(!empty($orderidErr)) {
                            $errorMessage=1;
                            $ordIds = implode(' | ', $orderidErr);
                            echo '<p style="color:red">This order ID not matched: '.$ordIds.'</p>';
                        }
                    }
                    
                    if($errorMessage==0) {
                        if(!empty($csv)){
                            $table = $wpdb->prefix.'shipping_tracking_code';
                            foreach($csv as $k=>$v) {
                                $orderID = $v['order_id'];
                                $tracking_code = $v['tracking_code'];
                                $date = date('Y-m-d');
                                $file_name = 'tracking_file_'.date('Y_m_d_h_i_s');
                                $shipping_type = $_POST['shipping_type'];
                                $wpdb->insert($table, array("order_id" => $orderID, "tracking_code" => "$tracking_code", "created_date" => $date, "file_name" => $file_name, "shipping_type" => $shipping_type ), array('%s', '%d', '%s', '%s') );
                            }
                        }
                        
                        //echo 'Last query: '.var_export($wpdb->last_query, TRUE);
                    } else {
                        echo '<p style="color:red">Please upload file again</p>';
                        return;
                    }

                    $didUpload = move_uploaded_file($fileTmpName, $uploadPath);
                    if ($didUpload) {
                        echo '<p>The file ' . basename($fileName) . ' has been uploaded</p>';
                    } else {
                        echo '<p>An error occurred somewhere. Try again or contact the admin</p>';
                    }
                } else {
                    foreach ($errors as $error) {
                        echo $error;
                    }
                }
            }
            //var_dump($didUpload);
            return;
        }

        /*if(isset($_POST['rundata'])) {
            global $wpdb;
            $url=array();
            $file_name = $_POST['file_name'];
            //Create csv file
            $uploadDirectory = plugin_dir_path( __FILE__ ) . "csv/";
            $outstream = fopen($uploadDirectory."/".$file_name.".csv", "w");
            $fields = array('Order ID', 'Previous Status', 'New Status', 'Note');
            fputcsv($outstream, $fields);
            //$url['filename']=$file_name.'.csv';

            $table = $wpdb->prefix.'shipping_tracking_code';
            $row = $wpdb->get_results("SELECT * FROM $table WHERE file_name='".$file_name."' AND status=0 ORDER BY ID ASC ", OBJECT);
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
                    //$url['url'][$orderID] = $admin_url.'post='.$orderID.'&'.$wf_shipping.'='.$tracking_code.'&shipping_service='.$shipping_type.'&order_date='.$created_date;

                    $order = new WC_Order($orderID);
                    $order_status = $order->get_status();

                    if($order_status!='cancelled' && $order_status!='failed' && $order_status!='refunded' && $order_status!='processing') {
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

                        $wpdb->update($table, array('status'=>1,'csv_file'=>$file_name.'.csv'), array('file_name'=>$file_name));
                        
                        //Update order status
                        if (!empty($order)) {
                            $order->update_status( 'wc-shipped' );
                        }
                        $fields = array($orderID, $order_status, 'Shipped', 'Successful');
                    } else {
                        $wpdb->update($table, array('status'=>2,'csv_file'=>$file_name.'.csv'), array('file_name'=>$file_name));
                        $fields = array($orderID, $order_status, '', 'Because this order status is '.$order_status);
                    }
                    fputcsv($outstream, $fields);
                }
                fclose($outstream);
                //After successfully run campain send email
                $fullpath = $uploadDirectory.$file_name.".csv";
                $cws_setting = get_option('cws_email_setting');
                $email    = ( isset( $cws_setting['from_email'] ) && !empty( $cws_setting['from_email'] ) ) ? $cws_setting['from_email'] : '';
                $admin_email = 'service@arizer.com';
                $on_request_subject    = ( isset( $cws_setting['on_request_subject'] ) && !empty( $cws_setting['on_request_subject'] ) ) ? $cws_setting['on_request_subject'] : '';
                $to             = $email;
                $subject        = $on_request_subject;
                // $attachments    = '<a href="'.$fullpath.'" target="_blank">Download File</a>';
                $attachments    = array($fullpath);
                $headers        = "MIME-Version: 1.0" . "\r\n";
                $headers        .= "Content-type: text/html; charset=".get_bloginfo('charset')."" . "\r\n";
                $headers        .= "From: Arizer <".$admin_email.">" . "\r\n";
                $message        = ( isset( $cws_setting['on_request'] ) && !empty( $cws_setting['on_request'] ) ) ? $cws_setting['on_request'] : '';
                //$message        = str_replace('{FILE}', $attachments, $message);
                wp_mail( $to, $subject, $message, $headers, $attachments );

            }
        }*/

        if(isset($_POST['deletedata'])) {
            global $wpdb;
            $uploadDirectory = plugin_dir_path( __FILE__ ) . "csv/";
            $file_name = $_POST['file_name'];
            if(isset($_POST['file_name']) && $_POST['file_name']!='') {
                $table = $wpdb->prefix.'shipping_tracking_code';
                $row = $wpdb->get_results("DELETE FROM $table WHERE file_name='".$file_name."' ", OBJECT);
                wp_delete_file($uploadDirectory.$file_name.".csv");
            }
        }
        ?>
        <form method="post" action="?page=tracking-code" enctype="multipart/form-data">
            <table class="form-table">
                <tbody>
                    <tr valign="top">
                        <th><lable>Shipping Type:</lable></th>
                        <td scop="row">
                            <?php if(get_current_blog_id()==1) { ?>
                            <select name="shipping_type">
                                <option selected="" value="united-states-postal-service-usps">USPS</option>
                            </select>
                            <?php } else if(get_current_blog_id()==2) { ?>
                            <select name="shipping_type">
                                <option value="">- Select Type -</option>
                                <option value="fedex">FedEx</option>
                                <option value="canada-post">Canada Post</option>
                            </select>
                            <?php } ?>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th><lable>Browse File:</lable></th>
                        <td scop="row"><input type="file" name="myfile"/></td>
                    </tr>
                    <tr valign="top">
                        <th><lable>&nbsp;</lable></th>
                        <td scop="row"><a target="_balnk" class="button" href="<?php echo $uploadDirectory = plugin_dir_url(__FILE__). "/tracking_file.csv";?>">Download Sample File</a></td>
                    </tr>
                </tbody>
            </table>
            <p class="form-row"><input type="submit" class="button-primary" name="submit" value="submit"/></p>
        </form>

        <h1>Shipping Tracking Code</h1>
        <hr class="wp-header-end"> <br>

        <?php add_thickbox(); ?>
        <div id="my-content-id" style="display:none;">
            <div id="success_html">
                <div class="count_message">
                    <h3 class="success_message">Please don't close window untill process complete....</h3>
                    <span class="count_down"></span>
                </div>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th class="manage-column column-primary">Order ID</th>
                            <th class="manage-column">Status</th>
                            <th class="manage-column">Mail Sent</th>
                        </tr>
                    </thead>
                    <tbody id="status_list">
                        <tr><td colspan="3">No data found.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <a id="message_dialog" href="#TB_inline?width=783&height=550&inlineId=my-content-id" 
        class="thickbox"></a>

        <form method="post" id="target" action="?page=tracking-code" enctype="multipart/form-data">
            <input type="hidden" name="file_name" id="file_name" value="" />
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th class="manage-column column-primary">#</th>
                        <th class="manage-column">File Name</th>
                        <th class="manage-column">Shipping Type</th>
                        <th class="manage-column">Total (Pending vs Run)</th>
                        <th class="manage-column">Action</th>
                    </tr>
                </thead>
                <tbody id="the-list">
                <?php
                global $wpdb;
                $table = $wpdb->prefix.'shipping_tracking_code';
                $result = "SELECT COUNT(ID) cnt, file_name, shipping_type, csv_file, (SELECT GROUP_CONCAT(ID) FROM $table WHERE status=0 AND file_name=ship.file_name) AS id, (SELECT COUNT(ID) FROM $table WHERE status=0 AND file_name=ship.file_name) as pend, (SELECT COUNT(ID) FROM $table WHERE status IN (1,2) AND file_name=ship.file_name) as run FROM $table as ship GROUP BY file_name ORDER BY ship.created_date DESC";
                $row = $wpdb->get_results($result, OBJECT);
                $cnt=1;
                if ($row){
                    foreach($row as $post){ $uploadDirectory = plugin_dir_url(__FILE__). "csv/"; ?>
                    <tr class="is-expanded">
                        <td class="column-primary" data-colname="Movie Title"><?php echo $cnt;?></td>
                        <td data-colname="Release"><?php echo $post->file_name; ?></td>
                        <td data-colname="Release"><?php echo $post->shipping_type; ?></td>
                        <td data-colname="Language">
                            <?php echo $post->cnt; ?> (<?php echo $post->pend; ?> vs <?php echo $post->run; ?>)
                            <input type="hidden" name="order_ids" id="order_id_<?php echo $cnt; ?>" value="<?php echo $post->id;?>">
                        </td>
                        <?php if($post->pend==0) { ?>
                            <td data-colname="Actions">
                            <span class="completed_msg"><a class="button" target="_blanck" href="<?php echo $uploadDirectory.$post->csv_file; ?>">Download File</a></span>
                            <input type="submit" class="button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="delete_now_button" />
                            </td>
                        <?php } else { ?>
                            <td data-colname="Actions" class="action_<?php echo $cnt;?>">
                            <span class="process_msg process_msg_<?php echo $cnt;?>" style="display:none;">Processing...</span>
                            <?php if($post->pend>0 && $post->run>0) { ?>
                                <a class="button" file_count="<?php echo $post->pend; ?>" file_no="<?php echo $cnt;?>" file_data="<?php echo $post->file_name; ?>" id="tracking_run_now" href="javascript:;">Resume</a>
                            <?php } else { ?>
                                <a class="button" file_count="<?php echo $post->cnt; ?>" file_no="<?php echo $cnt;?>" file_data="<?php echo $post->file_name; ?>" id="tracking_run_now" href="javascript:;">Run Now</a>
                                <input type="submit" class="button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="delete_now_button" />
                            <?php } ?>
                                <!-- <input type="submit" class="button" file_name="<?php //echo $post->file_name; ?>" file_no="<?php //echo $cnt;?>" name="rundata" value="Run Now" id="run_now_button" /> -->
                                
                            </td>
                        <?php } ?>
                    </tr>
                <?php $cnt++; }
                } else {
                    echo '<tr><td colspan="4">No data found.</td></tr>';
                } ?>
                </tbody>
            </table>
        </form>
    </div>
</div>
<style type="text/css">
    .process_msg{ color: #d4b624; }
    .completed_msg{ color: #179e41; }
    #TB_ajaxContent{ width: 783px !important; box-sizing:border-box; }

    .count_message{
        width: 100%;
    }
    .count_message .success_message{
        float: left;
        width: auto;
    }
    .count_message .count_down{
          float: right;
          width: auto;
          display: inline;
          float: right;
          background: #165BAD;
          padding: 10px 18px;
          border-radius: 3px;
          color: #FFF;
          margin: 1em 0;
          font-size: 18px;
    }
</style>