<?php
/**
 * Customer invoice email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-invoice.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 9.8.0
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Executes the e-mail header.
 *
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action('woocommerce_email_header', $email_heading, $email); ?>


<div style="padding: 20px 35px 0px 35px;">
<div style="font-size: 16px;font-weight: 600;"><p><span><?php printf('#%s', wp_kses_post($order->get_order_number())); ?></span><span> (<?php printf('<time datetime="%s">%s</time>', wp_kses_post($order->get_date_created()->format('c')), wp_kses_post(wc_format_datetime($order->get_date_created()))); ?>)</span></p>


<?php /* translators: %s: Customer first name */ ?>

<p style="color: #000;"><?php printf(esc_html__('Hi %s,', 'woocommerce'), esc_html($order->get_billing_first_name())); ?>
<?php if ($order->has_status('pending')) { ?>
    <?php
    printf(
        wp_kses(
            /* translators: %1$s Site title, %2$s Order pay link */
            // __('An order has been created for you on %1$s. Your invoice is below, with a link to make payment when you’re ready: %2$s', 'woocommerce'),
            __('Your order has been created on %1$s. Below is your invoice, including a link to make payment when you are ready: %2$s', 'woocommerce'),
            array(
                'a' => array(
                    'href' => array(),
                ),
            )
        ),
        esc_html(get_bloginfo('name', 'display')),
        '<a href="' . esc_url($order->get_checkout_payment_url()) . '">' . esc_html__('Pay for this order', 'woocommerce') . '</a>'
    );
    ?>
    

<?php } else { ?>
    <?php
    /* translators: %s Order date */
    printf(esc_html__('Here are the details of your order placed on %s:', 'woocommerce'), esc_html(wc_format_datetime($order->get_date_created())));
    ?>
    </p>
    <?php
}
?></div>
<?php
/**
 * Hook for the woocommerce_email_order_details.
 *
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);

/**
 * Hook for the woocommerce_email_order_meta.
 *
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);

/**
 * Hook for woocommerce_email_customer_details.
 *
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

/**
 * Show user-defined additional content - this is set in each email's settings.
 */?>
 <?php
    if ($additional_content) {
        echo wp_kses_post(wpautop(wptexturize($additional_content)));
    }
    ?></div>
<?php
/**
 * Executes the email footer.
 *
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action('woocommerce_email_footer', $email);
