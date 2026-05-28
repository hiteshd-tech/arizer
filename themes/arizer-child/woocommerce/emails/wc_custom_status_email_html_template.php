<?php
/**
 * Custom status email
 *
 * @author
 */

if (! defined('ABSPATH')) {
    exit;
} // Exit if accessed directly ?>

<?php
    do_action('woocommerce_email_header', $email_heading, $email);
    
    $emailObjectToArray = (array)$email; // WC_SA_Email Object to array
    
    foreach ($emailObjectToArray as $email_data) {
        $emailObjectArray = (array)$email_data; // Email data Object to array
        if($email_data){
            $emailSlug[] = $email_data->label;
        }
    }
    //echo "<pre>";print_r($emailSlug)
    if ($emailSlug[0]) {
        $emailSlug = $emailSlug[0];
    }

    $emailSlug; // return email slug
?>

<?php
    // if($email_heading == 'Canada-Warranty-Post-Express') {
    if($emailSlug[20] == 'can-war-post-exp') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the warranty and shipped via <span style="font-weight:600;">Canada Post Express</span> with delivery in 4-8 business days (pending Customs).</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your Canada Post Express tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }

    // if($email_heading == 'USPS-Warranty') {
    if($emailSlug[20] == 'usps-warranty') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with USPS. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your <span style="font-weight:600;">USPS</span> tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }
    if($emailSlug[20] == 'wty-shpd' || $emailSlug[20] == 'wty-shpd-intl') {
        
        /*$order_id = $order->get_order_number();
        $str2 = substr($order_id,2);
        $key_1_value = get_post_meta( $str2, 'wf_usps_shipment_source', true );
        $shipment_id_cs = $key_1_value['shipment_id_cs'];*/
        
        
        $order_id = $order->get_id();
        $key_1_value = get_post_meta( $order_id, 'wf_usps_shipment_source', true );
        $ups_key__value = get_post_meta( $order_id, 'ups_shipment_ids', true );

        $shipment_id_cs = '';

        if ( is_array($key_1_value) && isset($key_1_value['shipment_id_cs']) ) {
            $shipment_id_cs = $key_1_value['shipment_id_cs'];
        } if ( $ups_key__value) {
            $shipment_id_cs = $ups_key__value;
        }?>

        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 18px;font-weight: 700;line-height:normal;margin-bottom: 5px;">Hi <?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color:#000;vertical-align:middle;border:none;font-size:13px;font-weight:600">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with USPS. </p>
            <p style="color:#000;vertical-align:middle;border:none;font-size:13px;font-weight:600">Your <span style="font-weight:600;">USPS</span> Tracking Number is: <a href="https://tools.usps.com/go/TrackConfirmAction_input?qtc_tLabels1=<?php echo $shipment_id_cs;?>" target="_blank"><?php echo $shipment_id_cs;?></a></p>
            <p style="color:#000;vertical-align:middle;border:none;font-size:13px;font-weight:600">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 18px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 18px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 18px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php } 
    if($emailSlug[20] == 'solo2-rc-shp'){
        $order_id = $order->get_order_number();
        $str2 = substr($order_id,2);
        $key_1_value = get_post_meta( $str2, 'ups_shipment_ids', true );
        //$shipment_id_cs = $key_1_value['shipment_id_cs'];  ?>
        
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 20px;font-weight: 700;line-height:normal;margin-bottom: 5px;">Hi <?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;">We're happy to let you know that your complete Solo II MAX has been shipped via UPS tracking number: <a href="http://wwwapps.ups.com/WebTracking/track?track=yes&trackNums=<?php echo $key_1_value;?>" target="_blank"><?php echo $key_1_value;?></a></p>

            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;">Inside the package, you will find wax and detailed instructions for disabling your unit. Please follow these instructions immediately to disable your device and dispose of it in accordance with your local regulations.</p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;">We're confident that you'll love the Solo II MAX - it brings enhanced features, improved performance, and some of the latest innovations in dry herb vaporization technology. To help you get started, please check out our Support Page for a complete walkthrough: <a href="https://arizer.com/support/">https://arizer.com/support/</a></p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">If you have any questions or need assistance, don't hesitate to reach out. </p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;">We truly appreciate your continued support and hope you enjoy your new Solo II MAX!</p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Warm regards,</p>
            <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-bottom:0px;">The Arizer Team</p>
        </section>
    <?php }
    /*if($email_heading == 'EU-Warranty-No Charge') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with DPD. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }
    if($email_heading == 'AU-Warranty-No Charge') { ?>
        <section style="padding: 20px 35px 0 35px;">
            <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
            <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your item under warranty has shipped</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with Australia Post. </p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0;">Your <span style="font-weight:600;">Australia Post</span> tracking number can be found below.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask.</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;margin-bottom:0px;">Best Regards,</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;">Arizer Service</p>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-bottom:0px;"><a style="color:#225FAC;text-declaration:none;" href="mailto:service@arizer.com">service@arizer.com</a></p>
            <p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>
        </section>
    <?php
    }*/
?>

    <?php 
        // if($email_heading == 'Order Shipped' ) {
            //echo "<pre>";print_r($emailSlug);
        if($emailSlug[20] == 'pf-t' || $emailSlug[20] == 'pf-f') { ?>
            <section style="padding: 20px 35px 0 35px;">
                <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
                <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your order has shipped</p>
                <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just a heads up, we have shipped order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span></p>
                <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your carrier tracking number can be found below.</p>
                <?php $order_id = $order->get_order_number();
                    $str2 = substr($order_id, 2);
                    $key_1_value = get_post_meta( $str2, 'ups_shipment_ids', true );
                    if($key_1_value){?>
                    <h3 style="color: #000;font-size: 20px;font-weight: bold;line-height: 130%;margin: 16px 0 8px;text-align: left;font-family: &quot;Manrope&quot;,sans-serif">Shipment Tracking Details</h3>
                    <p style="margin:0 0 16px;font-family:Manrope,sans-serif;color:#000;font-size:20px;line-height:130%;">Your order was shipped via UPS. To track your shipment, click the following tracking link:<a href="http://wwwapps.ups.com/WebTracking/track?track=yes&trackNums=<?php echo $key_1_value;?>" target="_blank"><?php echo $key_1_value;?></a></p>
                <?php } ?>
            </section> 
        <?php }

 
        // if($email_heading == 'Order Shipped' ) {
            //echo "<pre>";print_r($emailSlug);
        if($emailSlug[20] == 'au-wty-shpd') { ?>
            <section style="padding: 20px 35px 0 35px;">
                <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;">Hi <?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
                <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;">Your unit has been repaired or replaced as necessary under the Limited Warranty and shipped back with Australia Post.</p>
                <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;">Your Australia Post tracking number is below.</span></p>
                <p style="color: #000;font-size: 16px;font-weight: 500;line-height:normal;margin-top:30px;">If you have any questions please feel free to ask!</p>
                <?php $order_id = $order->get_order_number();
                    $str2 = substr($order_id, 3);
                    $key_1_value = get_post_meta( $str2, '_australia_tracking', true );
                    if($key_1_value){?>
                    <h3 style="color: #000;font-size: 20px;font-weight: bold;line-height: 130%;margin: 16px 0 8px;text-align: left;font-family: &quot;Manrope&quot;,sans-serif">Shipment Tracking Details</h3>
                    <p style="margin:0 0 16px;font-family:Manrope,sans-serif;color:#000;font-size:16px;line-height:130%;">Your order was shipped. To track your shipment, click the following tracking link:<a href="https://auspost.com.au/mypost/track/details/<?php echo $key_1_value;?>"><?php echo $key_1_value;?></a></p>
                <?php } ?>
            </section> 
        <?php }

        // if( $email_heading == 'Shipped - Eshipper - USA'){
        if( $emailSlug[20] == 'shpd-eshp'){ ?>
            <section style="padding: 20px 35px 0 35px;">
                <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
                <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Your order has shipped</p>
                <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just a heads up, we have shipped order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span></p>
                <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Your carrier tracking number can be found below.</p>
                
                <?php
                $order_id                = ( WC()->version < '2.7.0' ) ? $order->id : $order->get_id();
                $order                   = wc_get_order($order_id);
                $order_status            = $order->get_status();

                $order_notes = wc_get_order_notes( array(
                    'order_id'  => $order_id,
                    'order_by'  => 'date_created',
                    'order'     => 'ASC',
                ));
                if ( ! empty( $order_notes ) ) {
                    foreach ( $order_notes as $order_note ) {
                        if ( preg_match( '~\bThe tracking number is\b~',$order_note->content )) {
                            $order_comment_content[] = $order_note->content;
                        } 
                    }
                
                    if($order_comment_content[0]){
                        $shipped_order_comment = $order_comment_content[0];
                    } 
        
                    echo '<div style="padding: 0px 35px 0px 0px;">';
                    echo '<h3 style="font-family:Manrope,sans-serif; color: #000;font-size: 16px;font-weight: bold;line-height: 130%;margin: 16px 0 8px;text-align: left;">Shipment Tracking Details</h3>';
                    echo '<p style="font-family:Manrope,sans-serif; color: #000;font-size: 16px;font-waight:400;line-height: 130%">'. $shipped_order_comment.'</p>';
                    echo'<p style="margin:0 0 16px;font-family:Manrope,sans-serif;color:#000;font-size:13px;line-height:130%; font-style: italic;"><strong><sup>*</sup>Please allow up to 1-2 Business Days for Tracking to begin updating.</strong></p>';
                    echo '</div>';
                } 
                ?>
                
            </section>
        <?php }

        // if ($custom_info != '' && $email_heading != 'Order Shipped') {
        if ($custom_info != '' && $emailSlug[20] != 'pf-t' || $emailSlug[20] != 'pf-f') { ?>
            <div style="padding: 20px 35px 0px 35px;">
                <div style="color: #000;font-size: 18px;font-weight: 500;"><?php echo wp_kses_post($custom_info); ?></div>
            </div>
        <?php }

        $post = get_page_by_path($order->get_status(), OBJECT, 'wc_custom_statuses');
        $recipients = get_post_meta($post->ID, '_email_recipients', true);
        
        if ($recipients == 'custom') {
            $sent_to_admin = true;
        }
        
        if ($order_info) { ?>
            <div style="padding: 20px 0px 0px 0px;">
                <?php do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);?>
            </div>
        
            <?php if (!$sent_to_admin) { ?>
                <div style="padding: 20px 0px 0px 0px;">
                    <?php do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);?>
                </div>
            <?php }
            
            // if ($custom_info != '' && $email_heading == 'Order Shipped') {
            if ($custom_info != '' && $emailSlug[20] == 'pf-t' || $emailSlug[20] == 'pf-f') { ?>
                <div style="padding: 0px 35px 0px 35px;">
                    <div style="color: #000;font-size: 18px;font-weight: 500;"><?php echo wp_kses_post($custom_info); ?></div>
                </div>
            <?php } ?>
            
            <div style="padding: 20px 0px 0px 0px;">
                <?php do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email); ?>
            </div>
        <?php } ?>

<?php #if ($email_heading == 'Order Shipped' || $email_heading == 'Canada-Warranty-Post-Express' || $email_heading == 'USPS-Warranty') { ?>
<?php if ($emailSlug[20] == 'pf-t' || $emailSlug[20] == 'pf-f' || $emailSlug[20] == 'can-war-post-exp' || $emailSlug[20] == 'usps-warranty') { ?>
    <table border="0" cellpadding="0" cellspacing="0" class="templateContainer" width="100%" style="max-width:640px !important;">
        <tbody>
            <tr>
                <td id="templateBody" valign="top" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;background-image:none;background-repeat:no-repeat;background-position:center;background-size:auto;border-top-width:0;border-bottom-width:0;padding-top:0px;padding-bottom:0px;background-color:#DDDCDB;">
                    <table border="0" cellpadding="0" cellspacing="0" class="mcnImageGroupBlock" width="100%" style="border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                        <tbody class="mcnImageGroupBlockOuter">
                            <tr>
                                <td class="mcnImageGroupBlockInner" valign="top" style="padding-top:9px;padding-bottom:9px;padding-right:9px;padding-left:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                    <table align="left" border="0" cellpadding="0" cellspacing="0" class="mcnImageGroupContentContainer" width="100%" style="border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                        <tbody>
                                            <tr>
                                                <td class="mcnTextContent" valign="top" style="padding-top:0;padding-bottom:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:9px;line-height:100%;text-align:center;">
                                                    <table align="center" border="0" cellpadding="0" cellspacing="0" class="mcnTextContentContainer" width="100%" style="width:550px;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <table border="0" cellpadding="0" cellspacing="0" class="mcnTextContentContainer" width="100%" style="width:550px;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;margin-top:25px;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="mcnTextContent" valign="top" style="vertical-align: middle;padding-top:0;width:40%;padding-bottom:9px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:18px;line-height:125%;text-align:left;">
                                                                                    <div class="account-side" style="margin-right:20px;">
                                                                                        <div class="Shipping-box" style="text-align:left;padding:15px 0px 15px 0px;border-width:0px;border-style:solid;border-color: #165bad;border-radius: 10px;color:#000;margin-bottom:15px;width: 160px;float: left;">
                                                                                            <div class="shipping-text"><a href="mailto:service@arizer.com" target="_blank" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;font-family: 'Manrope', sans-serif;font-size:25px;color:#000;font-weight:500;text-decoration:none;line-height: normal;">Service</a>
                                                                                            </div>
                                                                                            <div class="account-email-text"><a href="mailto:service@arizer.com" target="_blank" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;font-family: 'Manrope', sans-serif;font-size:16px;color: #000;line-height: normal;font-weight:normal;text-decoration:none;">service@arizer.com</a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td class="mcnTextContent" valign="top" style="padding-top:0;width:60%;padding-bottom:16px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;word-break:break-word;color:#000;font-family: 'Manrope', sans-serif;font-size:18px;line-height:125%;text-align:right;vertical-align: middle;">
                                                                                    <div id="award-text" style="font-size:18px;letter-spacing:0.5px;line-height:18px;margin-left: 0px;">
                                                                                        <p style="margin:10px 0px;padding:0px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#000;font-family: 'Manrope', sans-serif;font-size:16px;text-align:left;">Have questions about our products, website, or an order you placed? <br><span style="font-weight:600;">We're here to help!</span></p>
                                                                                        <br>
                                                                                        <p style="margin:0px 0 0px 0;padding:0;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#000;font-family: 'Manrope', sans-serif;font-size:16px;text-align:left;">Email Us, or Visit our <a href="https://arizer.com/support" style="text-decoration: underline;color: #165bad;" target="_blank">Support</a> page for product information, quick-start tutorial videos, and more!</p>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
<?php } ?>
<?php do_action('woocommerce_email_footer'); ?>