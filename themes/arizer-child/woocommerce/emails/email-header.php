<?php
/**
 * Email Header
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-header.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 10.0.0
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
$site_id = get_current_blog_id();
?>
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
    <?php /*<body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?>marginwidth="0" topmargin="0" marginheight="0" offset="0">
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
        $email_heading_admin = '';*/ ?>
        <body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?> marginwidth="0" topmargin="0" marginheight="0" offset="0">
        <?php
        global $admin_arr, $email_heading_admin, $email;

        $arr_list = array(
            'New customer order',
            'Partial Refund - PayPal',
            'Full Refund - Credit Card',
            'Partial Refund  Credit Card',
            'Partial Refund - Credit Card',
            'Full Refund - Paypal',
            'Repair Order - Coming In',
            'Partial Refund',
            'Warranty Repair / Replacement Coming In',
            'Failed order',
            'AU - Warranty Repair / Replacement Coming In',
            'EU - Warranty Repair / Replacement Coming In',
            'Solo II Recall - No Charge'
        );

        if ( isset( $email ) && ! empty( $email ) ) {
            $order = $email->object; // @codingStandardsIgnoreLine

            if ( is_a( $order, 'WC_Order' ) ) {
                $arr_list[] = 'Payment for cancelled order <a class="link" href="' . esc_url( $order->get_edit_order_url() ) . '">' . $order->get_order_number() . '</a> received';
                $arr_list[] = 'Payment for order <a class="link" href="' . esc_url( $order->get_edit_order_url() ) . '">' . $order->get_order_number() . '</a> refunded';
                $arr_list[] = 'Payment for order <a class="link" href="' . esc_url( $order->get_edit_order_url() ) . '">' . $order->get_order_number() . '</a> reversed';
                $arr_list[] = 'Reversal cancelled for order ' . $order->get_order_number();
            }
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
                                                                



