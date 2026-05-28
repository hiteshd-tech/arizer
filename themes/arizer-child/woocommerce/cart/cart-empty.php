<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
global $sitepress;
/*
 * @hooked wc_empty_cart_message - 10
 */
do_action( 'woocommerce_cart_is_empty' ); ?>

<div class="cws-cart">

	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<p class="return-to-shop">
			<a class="button wc-backward<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
				<?php
					/**
					 * Filter "Return To Shop" text.
					 *
					 * @since 4.6.0
					 * @param string $default_text Default text.
					 */
					$site_id = get_current_blog_id();
					if($site_id==8){
						$current_language = $sitepress->get_current_language();
						if($current_language == 'fr'){
							echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Retour à la boutique', 'woocommerce' ) ) );
						}
						elseif($current_language == 'de'){
							echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Zurück zum Shop', 'woocommerce' ) ) );
						}
						elseif($current_language == 'it'){
							echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Ritorna al negozio', 'woocommerce' ) ) );
						}
						elseif($current_language == 'es'){
							echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Volver a la tienda', 'woocommerce' ) ) );
						}
						else{
							?><h3 id="order_review_heading"><?php esc_html_e('Return to shop', 'woocommerce'); ?></h3><?php
						}
					} else {
						echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Return to shop', 'woocommerce' ) ) );
					}
				?>
			</a>
		</p>
	<?php endif; ?>
</div>
