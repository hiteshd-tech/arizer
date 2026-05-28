<?php
/**
 * Customer processing order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-processing-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 9.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
//do_action( 'woocommerce_email_header', $email_heading, $email ); 
$site_id = get_current_blog_id();?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo('charset'); ?>" />
        <title><?php echo esc_html(get_bloginfo('name', 'display')); ?></title>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <style type="text/css">
            /*@import url('https://fonts.googleapis.com/css?family=Montserrat&display=swap');*/
            table,h1,h2,h3,h4,h5,h6,div,span,p,a{
                font-family: 'Manrope', sans-serif;
            }
            a{
                color: #225FAC;
                text-style: normal;
                text-decoration: underline;
            }
            #admin_wrapper #body_content_inner, #admin_wrapper th, #admin_wrapper tr ,#admin_wrapper #body_content td, #admin_wrapper #template_container{
                background-color: #fff !important;
            }
            #admin_wrapper th, #admin_wrapper td, #admin_wrapper h2, #admin_wrapper h3, #admin_wrapper address, #admin_wrapper .order_number, #admin_wrapper #body_content_inner{
                color: #000 !important;
            }
            #admin_wrapper td{
                border-width: 1px !important;
                border-color: #000 !important; 
            }
            #admin_wrapper h2 span {
                color: #225FAC !important;
            }
        </style>
    </head>
    <body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?>marginwidth="0" topmargin="0" marginheight="0" offset="0">
        <?php
        global $admin_arr, $email_heading_admin, $email;
        $arr_list = array('New customer order','Partial Refund - PayPal','Full Refund - Credit Card','Partial Refund  Credit Card','Partial Refund - Credit Card','Full Refund - Paypal','Repair Order - Coming In','Partial Refund','Warranty Repair / Replacement Coming In','Failed order','AU - Warranty Repair / Replacement Coming In','EU - Warranty Repair / Replacement Coming In','Solo II Recall - No Charge');
        if (isset($email) && !empty($email)) {
            $order = $email->object; // @codingStandardsIgnoreLine
            $arr_list[] = 'Payment for cancelled order <a class="link" href="' . esc_url($order->get_edit_order_url()) . '">' . $order->get_order_number() . '</a> received';
            $arr_list[] = 'Payment for order <a class="link" href="' . esc_url($order->get_edit_order_url()) . '">' . $order->get_order_number() . '</a> refunded';
            $arr_list[] = 'Payment for order <a class="link" href="' . esc_url($order->get_edit_order_url()) . '">' . $order->get_order_number() . '</a> reversed';
            $arr_list[] = 'Reversal cancelled for order '.$order->get_order_number();
        }
        $admin_arr = $arr_list;
        $email_heading_admin = '';
        if (in_array($email_heading, $admin_arr)) {
            $email_heading_admin = $email_heading;
            ?>
        <div id="admin_wrapper" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>" style="padding: 0px;" class="custom_admin_template">
        <?php } else { ?>
        <div id="wrapper" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>" style="padding: 0px;">
        <?php } ?>
            <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                <tr>
                    <td align="center" valign="top">
                        
                        <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container"  style="border:0px;">
                            <tr>
                                <td align="center" valign="top">
                                    <!-- Body -->
                                    <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_body" style="border:0px;">
                                        <tr>
                                            <td valign="top" id="body_content">
                                                <!-- Content -->
                                                <table border="0" cellpadding="20" cellspacing="0" width="100%">
                                                    <?php
                                                    if (in_array($email_heading, $admin_arr)) {
                                                        ?>
                                                        <tr style="height:100%;background-repeat:no-repeat;">
                                                        <?php
                                                    } else { ?>
                                                    <tr style="height:100%;background-repeat:no-repeat;background-color:#fff">
                                                    <?php } ?>
                                                        <td valign="top" align="center" style="padding: 0px 0px;">
                                                            <?php if($site_id ==1){ ?>
                                                            <div style="background-color: #EEEDED; opacity: 1; display: flex; padding: 15px 0px; align-items: center;">
                                                                <table style="max-width:970px; background-color: #EEEDED;">
                                                                    <tr style="background-color: #EEEDED;">
                                                                        <td style="width:30%; max-width:30%; backgound:#EEEDED;">
                                                                            <img width="150" height="150" src="https://arizer.com/wp-content/uploads/2025/06/Peace-Sign-Dark.png" style="border: none; vertical-align: middle; max-width: 100%;">	
                                                                        </td>
                                                                        <td style=" width:70%; backgound:#EEEDED;">
                                                                            <table>
                                                                                <tr style="color:#1E5CAD">
                                                                                    <h2 style="color:#1E5CAD; font-size:19px; text-align: left; font-family: 'Manrope', \'Manrope\', Sans-serif; letter-spacing: 0.6px; text-transform: uppercase;">PEACE OF MIND SHOPPING WITH OUR TARIFF FREE GUARANTEE</h2>
                                                                                </tr>
                                                                                <tr style="color:#000000">
                                                                                    <p style="color: #000000; font-size:16px;top: 160px; left: 0px; text-align: left; font-family:'Manrope', \'Manrope\', Sans-serif; letter-spacing: 0.6px;">We pay the tariffs so you don’t have to. No unexpected costs. Delivered to your door for the price you pay and not a penny more.&nbsp;</p>
                                                                                </tr>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div> 
                                                            <?php } ?>
                                                            <div id="body_content_inner">
                                                                <?php
                                                                    if (in_array($email_heading, $admin_arr)) {
                                                                        echo ' <div id="template_header_image" style="text-align: left;margin-bottom: 25px;margin-top:25px;"><p style="margin-top:0;text-align:center;"><img src="'.esc_url(get_stylesheet_directory_uri()).'/images/arizer-logo-black.png" alt="' . esc_html(get_bloginfo('name', 'display')) . '" /></p></div>';
                                                                    } else {
                                                                        if ($img = get_option('woocommerce_email_header_image')) {
                                                                            echo '<div id="template_header_image" style="text-align: left;margin-bottom: 25px;margin-top:25px;margin-left:25px;"><p style="margin-top:0;text-align:left;max-width:150px;"><img style="text-align:left;" src="' . esc_url($img) . '" alt="' . esc_html(get_bloginfo('name', 'display')) . '" /></p></div>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                <div class="header_wrapper">
                                                                    <?php
                                                                    if (in_array($email_heading, $admin_arr)) {
                                                                    ?>
                                                                          <h1 style="color: #ffffff;text-align: center;font-size: 20px;margin-bottom:15px;padding:10px 0px;background-color: #333333;font-weight: 600;"><?php echo sprintf('%s', $email_heading); ?></h1> 
                                                                         <?php
                                                                   } ?>
                                                                    
                                                                </div>

<?php /* translators: %s: Customer first name */ ?>
 <div style="padding: 20px 0px 0px 0px;"> 
    <section style="padding: 0 35px;">
        <p style="color: #000;font-size: 40px;font-weight: 700;line-height:normal;margin-bottom: 5px;"><?php printf( esc_html( $order->get_billing_first_name() ) ); ?>,<p>
        <p style="color: #000;font-size: 35px;font-weight: 500;line-height:normal;">Thanks for your order</p>
        <?php if($site_id == 1){?>
        <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just to let you know — we’ve received your order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span>, and it will be processed in 4-8 business days.</p>
        <p style="color: #000;font-size: 20px;font-weight: 600;line-height:normal;margin-top:30px;">Delivery times are approximate and not guaranteed.</p>
        <?php } else {?>
            <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">Just to let you know — we’ve received your order <span style="color: #FBAE17;font-weight:600;">#<?php echo $order->get_order_number(); ?></span>, and it will be processed in 2-5 business days.</p>
        <?php }?>
        <p style="color: #000;font-size: 20px;font-weight: 500;line-height:normal;margin-top:30px;">A notification email including tracking will be sent to you when your order has shipped.</p>
        <p style="color: #000;font-size: 14px;font-weight: 500;line-height:normal;margin-top:30px;">Note: additional accessories may be found packed safely inside your new vaporizer packaging. Large orders may be split into two shipments, at our discretion and no additional cost to you.</p>
    </section>
<p style="border-bottom:1px solid #ddd;width:100%;height:1px;margin:30px 0;"></p>

<?php /* translators: %s: Order number */


/*
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
?>
</div>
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
                                                                                            <p style="margin:10px 0px;padding:0px;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;color:#000;font-family: 'Manrope', sans-serif;font-size:16px;text-align:left;">Have questions about our products, website, or an order you placed?<br> <span style="font-weight:600;">We're here to help!</span></p>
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
<?php
/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email );
