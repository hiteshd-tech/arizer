<?php
/**
 * Plugin informational banner details for WooCommerce UPS Shipping Plugin.
 *
 * @package ups-woocommerce-shipping
 */

defined( 'ABSPATH' ) || exit();

// Array holding informational banner section details.
$promo_banner_sections = array(

	'review'           => array(
		'link'         => 'https://www.pluginhive.com/product/woocommerce-ups-shipping-plugin-with-print-label/?utm_source=ups&utm_medium=plugin_settings#reviews',
		'image_url'    => 'https://www.pluginhive.com/wp-content/uploads/2025/01/ph_img_ph_review.svg',
		'alt_img_text' => __( 'Review', 'ups-woocommerce-shipping' ),
		'text'         => __( 'Love our plugin? <br> Leave a review!', 'ups-woocommerce-shipping' ),
	),
	'documentation'    => array(
		'link'         => 'https://www.pluginhive.com/knowledge-base/setting-woocommerce-ups-shipping-plugin/?utm_source=ups&utm_medium=plugin_settings',
		'image_url'    => 'https://www.pluginhive.com/wp-content/uploads/2022/02/DOCUMENTATION_icon.svg',
		'alt_img_text' => __( 'Documentation', 'ups-woocommerce-shipping' ),
		'text'         => __( 'Need help? <br> Check out our documentation.', 'ups-woocommerce-shipping' ),
	),
	'support'          => array(
		'link'         => 'https://www.pluginhive.com/support/?utm_source=ups&utm_medium=plugin_settings',
		'image_url'    => 'https://www.pluginhive.com/wp-content/uploads/2025/01/ph_img_ph_support.svg',
		'alt_img_text' => __( 'Support', 'ups-woocommerce-shipping' ),
		'text'         => __( 'Have questions? <br> Contact our support team.', 'ups-woocommerce-shipping' ),
	),
	'discover_plugins' => array(
		'link'         => admin_url( '/admin.php?page=ph-ups-plugin-extensions' ),
		'image_url'    => 'https://www.pluginhive.com/wp-content/uploads/2025/01/ph_img_ph_plugins.svg',
		'alt_img_text' => __( 'Extensions', 'ups-woocommerce-shipping' ),
		'text'         => __( 'Discover our other <br> amazing plugins!', 'ups-woocommerce-shipping' ),
	),
);
