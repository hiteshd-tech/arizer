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

            $currentDir = getcwd();
            $uploadDirectory = plugin_dir_path( __FILE__ ) . "uploads/";

            $errors = []; // Store all foreseen and unforseen errors here

            $fileExtensions = ['csv','xml','xlsx','xls']; // Get all the file extensions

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
                    $errors[] = '<p style="color:red">Please upload a XLSX, XLS, CSV or XML file only.</p>';
                }

                if ($fileSize > 2000000) {
                    $errors[] = '<p>This file is more than 2MB. Sorry, it has to be less than or equal to 2MB</p>';
                }
                $errorMessage=0;
                $is_file_upload=0;
                if (empty($errors)) {
                    if(($handle = fopen($fileTmpName, 'r')) !== FALSE) {

                        if($fileExtension=='xlsx') {
                            $is_file_upload=0;
                            $row = 0;
                            $csv=array();
                            $trackingidErr=array();
                            $orderidErr=array();

                            require_once plugin_dir_path( __FILE__ ).'src/SimpleXLSX.php';
                            $uploads_dir = plugin_dir_path( __FILE__ ).'uploads';

                            $fileName = $_FILES['myfile']['name'];
                            $fileSize = $_FILES['myfile']['size'];
                            $fileTmpName  = $_FILES['myfile']['tmp_name'];
                            $fileType = $_FILES['myfile']['type'];

                            move_uploaded_file($fileTmpName, "$uploads_dir/$fileName");
                            if ( $xlsx = SimpleXLSX::parse($uploads_dir.'/'.$fileName) ) {
                                $arr = $xlsx->rows();
                                if(!empty($arr)) {
                                    foreach($arr as $k=>$v) {
                                        if($row>0) {
                                            if($v[1] != '') {
                                                $tracking_code = str_replace('=', '', $v[1]);
                                                $tracking_code = str_replace('"', '', $tracking_code);
                                                $csv[$row]['order_id'] = $v[0];
                                                $csv[$row]['tracking_code'] = $tracking_code;

                                                //Check order id exist in order master or not
                                                $order = wc_get_order($v[0]);
                                                if(empty($order)) {
                                                    $orderidErr[] = $v[0];
                                                }
                                            } else {
                                                $trackingidErr[] = $v[0];
                                            }
                                        }
                                        $row++;
                                    }
                                    $csv = array_values($csv);
                                }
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
                            } else {
                                $errorMessage=1;
                                $ordIds = implode(' | ', $trackingidErr);
                                echo '<p style="color:red">Please upload sheet with data!</p>';
                            }

                        } else if($fileExtension=='xls') {
                            $is_file_upload=0;
                            $row = 0;
                            $csv=array();
                            $trackingidErr=array();
                            $orderidErr=array();

                            require_once plugin_dir_path( __FILE__ ).'src/php-excel-reader/excel_reader2.php';
                            require_once plugin_dir_path( __FILE__ ).'src/SpreadsheetReader.php';
                            $uploads_dir = plugin_dir_path( __FILE__ ).'uploads';

                            $fileName = $_FILES['myfile']['name'];
                            $fileSize = $_FILES['myfile']['size'];
                            $fileTmpName  = $_FILES['myfile']['tmp_name'];
                            $fileType = $_FILES['myfile']['type'];

                            move_uploaded_file($fileTmpName, "$uploads_dir/$fileName");
                            $arr = new SpreadsheetReader($uploads_dir.'/'.$fileName);
                            if(!empty($arr)) {
                                foreach($arr as $k=>$v) {
                                    if($row>0) {
                                        if($v[1] != '') {
                                            $tracking_code = str_replace('=', '', $v[1]);
                                            $tracking_code = str_replace('"', '', $tracking_code);
                                            $csv[$row]['order_id'] = $v[0];
                                            $csv[$row]['tracking_code'] = $tracking_code;

                                            //Check order id exist in order master or not
                                            $order = wc_get_order($v[0]);
                                            if(empty($order)) {
                                                $orderidErr[] = $v[0];
                                            }
                                        } else {
                                            $trackingidErr[] = $v[0];
                                        }
                                    }
                                    $row++;
                                }
                                $csv = array_values($csv);
                            }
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
                            //echo '<pre>'; print_r($csv); die;
                        } else if($fileExtension=='csv') {//If uploaded file is CSV
                            $is_file_upload=1;
                            $row = 0;
                            $csv=array();
                            $trackingidErr=array();
                            $orderidErr=array();
                            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                                if($row==0)
                                {

                                } else {
                                    $col_count = count($data);
                                    $tracking_code = str_replace('=', '', $data[1]);
                                    $tracking_code = str_replace('"', '', $tracking_code);
                                    $csv[$row]['order_id'] = $data[0];
                                    $csv[$row]['tracking_code'] = $tracking_code;
                                    
                                    //Check if any tracking code not define in sheet
                                    if($tracking_code=='') {
                                        $trackingidErr[] = $data[0];
                                    }
                                    
                                    //Check order id exist in order master or not
                                    $order = wc_get_order($data[0]);
                                    if(empty($order)) {
                                        $orderidErr[] = $data[0];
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

                        } else if($fileExtension=='xml') {
                            $is_file_upload=1;
                            $xml=simplexml_load_file($_FILES['myfile']['tmp_name']) or die("Error: Cannot create object");
                            if(!empty($xml->row)) {
                                $row = 0;
                                $csv=array();
                                $trackingidErr=array();
                                $orderidErr=array();
                                foreach($xml->row as $child) {
                                    //$col_count = count($xml->row);
                                    $orderID = (int) $child->OrderID[0];
                                    $trackID = (int) $child->Tracking;
                                    $csv[$row]['order_id'] = $orderID;
                                    $csv[$row]['tracking_code'] = $trackID;
                                    //Check if any tracking code not define in sheet
                                    if($trackID=='') {
                                        $trackingidErr[] = $orderID;
                                    }
                                    //Check order id exist in order master or not
                                    $order = wc_get_order($orderID);
                                    if(empty($order)) {
                                        $orderidErr[] = $orderID;
                                    }
                                    $row++;
                                }//End foreach
                            }//End if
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
                                $wpdb->insert($table, array("order_id" => $orderID, "tracking_code" => $tracking_code, "file_name" => $file_name, "shipping_type" => $shipping_type, "created_date" => $date ));
                            }
                        }
                        
                        //echo 'Last query: '.var_export($wpdb->last_query, TRUE);
                    } else {
                        echo '<p style="color:red">Please upload file again</p>';
                        return;
                    }

                    if($is_file_upload==1) {
                        $didUpload = move_uploaded_file($fileTmpName, $uploadPath);
                        if ($didUpload) {
                            echo '<p>The file ' . basename($fileName) . ' has been uploaded</p>';
                        } else {
                            echo '<p>An error occurred somewhere. Try again or contact the admin</p>';
                        }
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

        if(isset($_POST['deletedata'])) {
            global $wpdb;
            $f_name = $_POST['f_name'];
            $table = $wpdb->prefix.'shipping_tracking_code';
            $row = $wpdb->get_results("UPDATE $table SET is_accept=1 WHERE file_name='".$f_name."' ", OBJECT);
        }
        ?>
        <form method="post" action="?page=tracking-code" enctype="multipart/form-data">
            <table class="form-table">
                <tbody>
                    <tr valign="top">
                        <th><lable>Shipping Type:</lable></th>
                        <td scop="row">
                            <?php if(get_current_blog_id()==1 || get_current_blog_id()==5) { ?>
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
                        <td scop="row"><input type="file" name="myfile"/><p class="description">Please upload XLSX, XLS, CSV or XML file.</p></td>
                    </tr>
                    <tr valign="top">
                        <th><lable>&nbsp;</lable></th>
                        <td scop="row">
                            <a target="_balnk" class="button" href="<?php echo $uploadDirectory = plugin_dir_url(__FILE__). "/tracking_file.csv";?>">Download CSV Samlpe File</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <a target="_balnk" class="button" href="<?php echo $uploadDirectory = plugin_dir_url(__FILE__). "/tracking_file.xml";?>">Download XML Sample File</a>
                        </td>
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

        <div id="order-tracking-code" style="display:none;">
            <form method="post" id="acceptfrm" action="?page=tracking-code" enctype="multipart/form-data">
                <div id="success_html">
                    <div class="conform_message">
                        <h3 class="success_message">Please confirm uploaded tracking code before run this file.</h3>
                        <div class="count_down2">
                            <input type="submit" class="button" name="deletedata" value="Accept" id="accept_now_button" />
                            <a class="button" id="accept_run_now_button" href="javascript:;">Accept & Run</a>
                            <a class="button" id="denite_button" href="javascript:;">Denied</a>
                            <input type="hidden" id="f_name" name="f_name" value="">
                        </div>
                    </div>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th class="manage-column column-primary">Order ID</th>
                                <th class="manage-column">Tracking Code</th>
                            </tr>
                        </thead>
                        <tbody id="tracking_list">
                            <tr><td colspan="2">No data found.</td></tr>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
        <a id="tracking_dialog" href="#TB_inline?width=783&height=550&inlineId=order-tracking-code" 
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
                $result = "SELECT COUNT(ID) cnt, file_name, shipping_type, csv_file, is_accept, (SELECT GROUP_CONCAT(ID) FROM $table WHERE status=0 AND file_name=ship.file_name) AS id, (SELECT COUNT(ID) FROM $table WHERE status=0 AND file_name=ship.file_name) as pend, (SELECT COUNT(ID) FROM $table WHERE status IN (1,2) AND file_name=ship.file_name) as run FROM $table as ship GROUP BY file_name ORDER BY ship.created_date DESC";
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
                        <?php if($post->is_accept==0) { ?>
                            <td data-colname="Actions" class="action_<?php echo $cnt;?>">
                                <a class="button tracking_view_file" file_data="<?php echo $post->file_name; ?>" href="javascript:;">View</a>
                                <input type="submit" class="button delete_button_<?php echo $post->file_name; ?> delete_now_button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="" />
                                <a class="button tracking_run_now_<?php echo $post->file_name; ?> tracking_run_now" file_count="<?php echo $post->cnt; ?>" file_no="<?php echo $cnt;?>" file_data="<?php echo $post->file_name; ?>" id="" href="javascript:;" style="display: none;">Run Now</a>
                            </td>
                        <?php } else if($post->pend==0) { ?>
                            <td data-colname="Actions">
                            <span class="completed_msg"><a class="button" target="_blanck" href="<?php echo $uploadDirectory.$post->csv_file; ?>">Download File</a></span>
                            <input type="submit" class="button delete_button_<?php echo $post->file_name; ?> delete_now_button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="" />
                            </td>
                        <?php } else { ?>
                            <td data-colname="Actions" class="action_<?php echo $cnt;?>">
                            <span class="process_msg process_msg_<?php echo $cnt;?>" style="display:none;">Processing...</span>
                            <a class="button tracking_view_file" file_data="<?php echo $post->file_name; ?>"  href="javascript:;">View</a>
                            <?php if($post->pend>0 && $post->run>0) { ?>
                                <a class="button tracking_run_now_<?php echo $post->file_name; ?> tracking_run_now" file_count="<?php echo $post->pend; ?>" file_no="<?php echo $cnt;?>" file_data="<?php echo $post->file_name; ?>" id="" href="javascript:;">Resume</a>
                                <input type="submit" class="button delete_button_<?php echo $post->file_name; ?> delete_now_button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="" />
                            <?php } else { ?>
                                <a class="button tracking_run_now_<?php echo $post->file_name; ?> tracking_run_now" file_count="<?php echo $post->cnt; ?>" file_no="<?php echo $cnt;?>" file_data="<?php echo $post->file_name; ?>" id="" href="javascript:;">Run Now</a>
                                <input type="submit" class="button delete_button_<?php echo $post->file_name; ?> delete_now_button" file_name="<?php echo $post->file_name; ?>" file_no="<?php echo $cnt;?>" name="deletedata" value="Delete" id="" />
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

    .conform_message{
        width: 100%;
    }
    .conform_message .success_message{
        float: left;
        width: auto;
    }
    .conform_message .count_down2{
          float: right;
          width: auto;
          display: inline;
          float: right;
          padding: 10px 18px;
          border-radius: 3px;
          color: #FFF;
          margin: 1em 0;
          font-size: 18px;
    }
</style>