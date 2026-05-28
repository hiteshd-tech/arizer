<?php
class wc_send_email_GlassHeaterCover
{
    public function __construct()
    {
       	//frontend order checkout thankyoupage hook
		add_action('woocommerce_thankyou', array($this, 'send_email_for_166173_product'), 10, 1);
		add_action( 'woocommerce_email_order_details', array($this, 'send_email_for_166173_shop_order'), 10, 4 );       
    }

    public function send_email_for_166173_product( $order_id ){

	    if ( ! $order_id ) return;

	    $site_id = get_current_blog_id();
	    $trigger_status = get_post_meta( $order_id, 'custom_hook_triggered_166174', true );
		if($trigger_status == 'sent_email_for_166174'){ return; }
		else {
		    $order = wc_get_order( $order_id );
		    $found = false;
		    $order_data = $order->get_data();
		    foreach ( $order->get_items() as $item_id=>$item ) {
		    	if( $item['variation_id'] == 4319 && $item['product_id'] == 4318 ){
		        	$found = true;
		        	break;
		        }
		    }
			//#166174
			if($found){
				$to = $order_data['billing']['email'];
				$firstname = $order_data['billing']['first_name'];
				$lastname = $order_data['billing']['last_name'];
			 	$to ? $this->sendEmail($to,$firstname,$lastname) : '';
			 	update_post_meta( $order_id, 'custom_hook_triggered_166174', 'sent_email_for_166174' );
			}
		}

		$trigger_status = get_post_meta($order_id, 'custom_triggered_xq2', true);
        if ($trigger_status == 'sent_email_for_xq2') {
            return;
        } else {
            $order = wc_get_order($order_id);
            $found = false;
            $order_data = $order->get_data();
            foreach ($order->get_items() as $item_id => $item) {
                if ( ($item['product_id'] == 20205296 && $site_id == '1') || ($item['product_id'] == 20210045535 && $site_id == '2') || ($item['product_id'] == 20211006780 && $site_id == '5') ) {
                    $found = true;
                    break;
                }
            }
            //#166174
            if ($found) {
                $to = $order_data['billing']['email'];
                $firstname = $order_data['billing']['first_name'];
                $lastname = $order_data['billing']['last_name'];
                $to ? $this->sendEmailXQ2($to, $firstname, $lastname) : '';
                update_post_meta($order_id, 'custom_triggered_xq2', 'sent_email_for_xq2');
            }
        }
	}

	public function send_email_for_166173_shop_order( $order, $sent_to_admin, $plain_text, $email){

		if( ! is_admin() ) return;

		$site_id = get_current_blog_id();

		$trigger_status = get_post_meta( $order->get_id(), 'custom_hook_triggered_166174', true );
		if($trigger_status == 'sent_email_for_166174'){ return; }
		else{
			$found = false;
			$order_data = $order->get_data();
			foreach ( $order->get_items() as $item_id=>$item ){
				if( $item['variation_id'] == 4319 && $item['product_id'] == 4318){
					$found = true;
					break;
				}
			}
			//#166174
			if($found){
				$to = $order_data['billing']['email'];
				$firstname = $order_data['billing']['first_name'];
				$lastname = $order_data['billing']['last_name'];
				if($to != ''){
					update_post_meta( $order->get_id(), 'custom_hook_triggered_166174', 'sent_email_for_166174' );
					$this->sendEmail($to,$firstname,$lastname);
				}
			}
		}

		$trigger_status = get_post_meta($order->get_id(), 'custom_triggered_xq2', true);
        if ($trigger_status == 'sent_email_for_xq2') {
            return;
        } else {
            $found = false;
            $order_data = $order->get_data();
            foreach ($order->get_items() as $item_id => $item) {
                if ( ($item['product_id'] == 20205296 && $site_id == '1') || ($item['product_id'] == 20210045535 && $site_id == '2') || ($item['product_id'] == 20211006780 && $site_id == '5') ) {
                    $found = true;
                    break;
                }
            }
            //#166174
            if ($found) {
                $to = $order_data['billing']['email'];
                $firstname = $order_data['billing']['first_name'];
                $lastname = $order_data['billing']['last_name'];
                if ($to != '') {
                    update_post_meta($order->get_id(), 'custom_triggered_xq2', 'sent_email_for_xq2');
                    $this->sendEmailXQ2($to, $firstname, $lastname);
                }
            }
        }
	}

	public function sendEmail($to, $firstname,$lastname)
	{
	    $blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
	    $subject = sprintf('[%s] - %s', $blogname, __('Need Help Replacing your Glass Heater Cover?', 'Arizer'));
	    $headers = array('Content-Type: text/html; charset=UTF-8');
	    ob_start();
	    $mailer = WC()->mailer();
	    echo '<style >';
	    wc_get_template('emails/email-styles.php');
		// echo '.video-wrapper {display:none;}
		// @media (-webkit-min-device-pixel-ratio: 0) and (min-device-width:1024px)
		// {
		// .video-wrapper { display:block!important; }
		// .video-fallback { display:none!important; }
		// }
		// @supports (-webkit-overflow-scrolling:touch) and (color:#ffffffff) {
		// div[class^=video-wrapper] { display:block!important; }
		// div[class^=video-fallback] { display:none!important; }
		// }
		// #MessageViewBody .video-wrapper { display:block!important; }
		// #MessageViewBody .video-fallback { display:none!important; }';
	    echo '</style>';
	    $email_heading = __('Need Help Replacing your Glass Heater Cover?', 'Arizer');
	    $toEmail = $to;
	   $siteurl = get_site_url();
	   $theMessage = '
	   <p style="margin: 0 0 16px;color: #000;font-size: 40px;font-weight: 700;line-height: normal;margin-bottom: 5px;padding:0px 25px;">Dear '.$firstname.',<?p>
	   <p style="margin: 0 0 16px;color: #000;font-size: 35px;font-weight: 500;line-height: normal;padding:0px 25px;">Thank you for your purchase!</p>
	   <p style="padding:0px 25px;">We noticed you purchased a replacement Glass Heater Cover and we thought this video might help:</p>
	   <span class="video-wrapper" style="display:none;"><video width="600" height="400" controls="controls" poster="https://arizer.com/wp-content/themes/arizer-child/images/screen1.png" src="https://arizer.com/wp-content/themes/arizer-child/images/HeaterCoverVideoCompressed.mp4" > <!-- fallback 1 --> <a href="https://vimeo.com/179266879/555a2816d3" ><img height="400"src="https://arizer.com/wp-content/themes/arizer-child/images/screen1.png" width="600" /></a> </video> </span>
	   <!-- fallback section --><span class="video-fallback"> <a href="https://vimeo.com/179266879/555a2816d3" style="padding:0px 25px;"><img height="400" src="https://arizer.com/wp-content/themes/arizer-child/images/screen1.png" width="550" /></a> </span>
	   <p style="padding:0px 25px;">If you have any questions or need our assistance please feel free to ask.</p>
	   <p style="padding:0px 25px;">Best Regards,<br/>
	   Arizer Service</p>';
	    $message .= $mailer->wrap_message($email_heading,$theMessage);
	    $message .= ob_get_clean();
	    $attachment = '';
	    $email = new WC_Email();
	    $email->send($toEmail, $subject, $message, $headers, $attachment);
	}

	public function sendEmailXQ2($to, $firstname,$lastname)
	{
	    $blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
	    $subject = sprintf('[%s] - %s', $blogname, __('Need Help Replacing your Glass Heater Cover?', 'Arizer'));
	    $headers = array('Content-Type: text/html; charset=UTF-8');
	    ob_start();
	    $mailer = WC()->mailer();
	    echo '<style >';
	    wc_get_template('emails/email-styles.php');
		// echo '.video-wrapper {display:none;}
		// @media (-webkit-min-device-pixel-ratio: 0) and (min-device-width:1024px)
		// {
		// .video-wrapper { display:block!important; }
		// .video-fallback { display:none!important; }
		// }
		// @supports (-webkit-overflow-scrolling:touch) and (color:#ffffffff) {
		// div[class^=video-wrapper] { display:block!important; }
		// div[class^=video-fallback] { display:none!important; }
		// }
		// #MessageViewBody .video-wrapper { display:block!important; }
		// #MessageViewBody .video-fallback { display:none!important; }';
	    echo '</style>';
	    $email_heading = __('Need Help Replacing your Glass Heater Cover?', 'Arizer');
	    $toEmail = $to;
	   $siteurl = get_site_url();
	   $theMessage = '
	   <p style="margin: 0 0 16px;color: #000;font-size: 40px;font-weight: 700;line-height: normal;margin-bottom: 5px;padding:0px 25px;">Dear '.$firstname.',<?p>
	   <p style="margin: 0 0 16px;color: #000;font-size: 35px;font-weight: 500;line-height: normal;padding:0px 25px;">Thank you for your purchase!</p>
	   <p style="padding:0px 25px;">We noticed you purchased a replacement Glass Heater Cover and we thought this video might help:</p>
	   <span class="video-wrapper" style="display:none;"><video width="600" height="400" controls="controls" poster="https://arizer.com/wp-content/themes/arizer-child/images/arizer-xq2.png" src="https://arizer.com/wp-content/themes/arizer-child/images/XQ2GlassHeaterCoverReplacement.mp4" > <!-- fallback 1 --> <a href="https://vimeo.com/648841530" ><img height="400"src="https://arizer.com/wp-content/themes/arizer-child/images/arizer-xq2.png" width="600" /></a> </video> </span>
	   <!-- fallback section --><span class="video-fallback"> <a href="https://vimeo.com/648841530" style="padding:0px 25px;"><img height="400" src="https://arizer.com/wp-content/themes/arizer-child/images/arizer-xq2.png" width="550" /></a> </span>
	   <p style="padding:0px 25px;">If you have any questions or need our assistance please feel free to ask.</p>
	   <p style="padding:0px 25px;">Best Regards,<br/>
	   Arizer Service</p>';
	    $message .= $mailer->wrap_message($email_heading,$theMessage);
	    $message .= ob_get_clean();
	    $attachment = '';
	    $email = new WC_Email();
	    $email->send($toEmail, $subject, $message, $headers, $attachment);
	}
}

$obj = new wc_send_email_GlassHeaterCover();