<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 9.4.0
 */

if (! defined('ABSPATH')) {
    exit;
}
$enable_checkout_login_reminder = 'yes' == get_option('woocommerce_enable_checkout_login_reminder', 'yes');
$is_user_logged_in = is_user_logged_in();
$show_login_step = ! $is_user_logged_in && $enable_checkout_login_reminder;
do_action('woocommerce_before_checkout_form', $checkout);

// If checkout registration is disabled and not logged in, the user cannot checkout.
if (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in()) {
    echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
    return;
}

$site_id = get_current_blog_id();
$diff_country = '';
if ($site_id==1 || $site_id==2) {
    $diff_country = '<span class="checkout-diff-country 123">( Billing from different country then <a href="javascript:void(0)">Click here</a> )</span>';
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
<div class="checkout-wrp">
    <div class="left_side_section">
    <?php if ($checkout->get_checkout_fields()) : ?>
        <?php do_action('woocommerce_checkout_before_customer_details'); ?>
        <div class="col2-set" id="customer_details">
            
                <div class="checkout_billing new_checkout active" id="section_1">
                    <!-- <h3> BILLING INFORMATION <?php echo $diff_country; ?></h3> -->
                     <?php 
                     $site_id = get_current_blog_id();
                     global $sitepress; 
                     if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'fr'){ ?>
                            <h3> INFORMATIONS DE FACTURATION </h3>
                        <?php } elseif($current_language == 'de'){ ?>
                            <h3> RECHNUNGSINFORMATIONEN </h3>
                        <?php } elseif($current_language == 'it'){ ?>
                            <h3> INFORMAZIONI DI FATTURAZIONE </h3>
                        <?php } elseif($current_language == 'es'){ ?>
                            <h3> INFORMACIÓN DE FACTURACIÓN </h3>
                        <?php } else { ?>
                            <h3> BILLING INFORMATION </h3>
                        <?php }
                    } else { ?>
                        <h3> BILLING INFORMATION </h3>
                    <?php } ?>
                    <div class="checkout-accordion">
                        <?php
                        do_action('woocommerce_before_checkout_billing_form', $checkout);
                        do_action('woocommerce_checkout_billing');
                        ?>
                        
                    </div>
                    <?php 
                    if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'fr'){ ?>
                            <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="SUIVANT" data-action="next"></div>
                        <?php } elseif($current_language == 'de'){ ?>
                            <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="WEITER" data-action="next"></div>
                        <?php } elseif($current_language == 'it'){ ?>
                            <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="PROSSIMO" data-action="next"></div>
                        <?php } elseif($current_language == 'es'){ ?>
                            <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="SIGUIENTE" data-action="next"></div>
                        <?php } 
                        else { ?>
                            <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="Next" data-action="next"></div>
                        <?php }
                    } else { ?>
                       <div class="form_actions"><input type="button" class="next_step1" name="checkout_next_step" value="Next" data-action="next"></div>
                    <?php } ?>
                    
                </div>
            
                <div class="new_checkout" id="section_2">
                    <?php 
                    if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'fr'){ ?>
                            <h3> INFORMATIONS SUR L'EXPÉDITION</h3>
                        <?php } elseif($current_language == 'de'){ ?>
                            <h3> VERSANDINFORMATIONEN</h3>
                        <?php } elseif($current_language == 'it'){ ?>
                            <h3> INFORMAZIONI SULLA SPEDIZIONE</h3>
                        <?php } elseif($current_language == 'es'){ ?>
                            <h3> INFORMACIÓN DE ENVÍO</h3>
                        <?php } 
                        else { ?>
                            <h3> SHIPPING INFORMATION</h3>
                        <?php }
                    } else { ?>
                        <h3> SHIPPING INFORMATION</h3>
                    <?php } ?>
                    
                    <p class="form-row my-css1" id="billing_options_field" data-priority="3" style="padding:0px 20px;">
                        <?php 
                        if($site_id == 8) {
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){ ?>
                                <label for="billing_options" class="">*Veuillez noter que nous ne sommes pas en mesure d'expédier à des boîtes postales&nbsp;
                                    <span class="optional">(optional)</span>
                                </label>
                            <?php }  elseif($current_language == 'de'){ ?>
                                <label for="billing_options" class="">*Bitte beachten Sie, dass wir nicht an Postfächer liefern können&nbsp;
                                    <span class="optional">(optional)</span>
                                </label>
                            <?php } elseif($current_language == 'it'){ ?>
                                <label for="billing_options" class="">*Si prega di notare che non siamo in grado di spedire a caselle postali&nbsp;
                                    <span class="optional">(optional)</span>
                                </label>
                            <?php } elseif($current_language == 'es'){ ?>
                                <label for="billing_options" class="">*Por favor, tenga en cuenta que no podemos enviar a apartados de correos&nbsp;
                                    <span class="optional">(optional)</span>
                                </label>
                            <?php } 
                            else { ?>
                                <label for="billing_options" class="">*Please note we are unable to ship to PO Boxes&nbsp;
                                    <span class="optional">(optional)</span>
                                </label>
                            <?php }
                        } elseif($site_id == 1){ ?>
                            <label for="billing_options" class="" style="color:#fff;">We are currently unable to ship to PO Boxes as well as the following states: Iowa, Maine, Massachusetts, Nevada. Please contact our support team (<a href="mailto:service@arizer.com">service@arizer.com</a>) and we can refer you to an Arizer Authorized Retailer.
                                    <span class="optional">(optional)</span>
                                </label>
                                <?php
                        } 
                        elseif($site_id == 2 || $site_id == 5){  ?>
                            <label for="billing_options" class="">*Please note we are unable to ship to PO Boxes&nbsp;
                                <span class="optional">(optional)</span>
                            </label>
                        <?php } else{}?>
                        
                        <span class="woocommerce-input-wrapper"><input type="text" class="input-text " name="billing_options" id="billing_options" placeholder="" value=""></span>
                    </p>
                    <div class="checkout-accordion">
                        <?php
                        do_action('woocommerce_before_checkout_shipping_form', $checkout);
                        do_action('woocommerce_checkout_shipping');
                        do_action('woocommerce_checkout_after_customer_details');
                        ?>
                        <div class="shipping-method">
                            <?php 
                            if($site_id == 8) {
                                $current_language = $sitepress->get_current_language();
                                
                                if($current_language == 'fr'){ ?>
                                    <div class="shipping-method-title">Méthode d'expédition <span>*</span></div>
                                <?php } elseif($current_language == 'de'){ ?>
                                    <div class="shipping-method-title">Versandart <span>*</span></div>
                                <?php } elseif($current_language == 'it'){ ?>
                                    <div class="shipping-method-title">Metodo di spedizione <span>*</span></div>
                                <?php } elseif($current_language == 'es'){ ?>
                                    <div class="shipping-method-title">Método de envío <span>*</span></div>
                                <?php } 
                                else { ?>
                                    <div class="shipping-method-title">Shipping Method <span>*</span></div>
                                <?php }
                            } else { ?>
                               <div class="shipping-method-title">Shipping Method <span>*</span></div>
                            <?php } ?>
                            
                            <table class="my-custom-shipping-table">
                                <?php do_action('woocommerce_review_order_before_shipping'); ?>
                                    <?php wc_cart_totals_shipping_html(); ?>
                                <?php do_action('woocommerce_review_order_after_shipping'); ?>
                            </table>
                            <?php
                            $site_id = get_current_blog_id();
                            if ($site_id==1) {
                                $chosen = WC()->session->get( 'radio_chosen' );
                                $chosen = empty( $chosen ) ? WC()->checkout->get_value( 'radio_choice' ) : $chosen;
                                $chosen = empty( $chosen ) ? '0' : $chosen;
                                $signature_price = get_option('shipping_signature_required_price', true);
                            
                                $signature_authentication_amount = "Confirmation With Signature - USD$" .$signature_price;
                                
                                $args = array(
                                'type' => 'radio',
                                'class' => array( 'form-row-wide', 'update_totals_on_change' ),
                                'options' => array(
                                   '0' => 'Confirmation Not Required',
                                   //$signature_price => $signature_authentication_amount,
                                ),
                                'default' => '0'
                                );
                                  
                                /*echo '<div id="checkout-radio" class="custom-shipping-authenticate-choice">';
                                echo '<p class="shipping-method-title">Signature Authentication</p>';
                                woocommerce_form_field( 'radio_choice', $args, $chosen );
                                 echo '</div>';*/
                            }
                            ?>
                        </div>
                    </div>
                    <div class="form_actions">
                        <?php 
                        if($site_id == 8) {
                            $current_language = $sitepress->get_current_language();
                            //echo "current_language".$current_language;
                            //echo "site_id".$site_id;
                            if($current_language == 'fr'){ ?>
                                <input type="button" class="prev_step2" name="checkout_prev_step" value="PRÉCÉDENT" data-action="prev"><span></span>
                                <input type="button" class="next_step2" name="checkout_next_step" value="SUIVANT" data-action="next">
                            <?php } elseif($current_language == 'de'){ ?>
                                <input type="button" class="prev_step2" name="checkout_prev_step" value="ZURÜCK" data-action="prev"><span></span>
                                <input type="button" class="next_step2" name="checkout_next_step" value="WEITER" data-action="next">
                            <?php } elseif($current_language == 'it'){ ?>
                                <input type="button" class="prev_step2" name="checkout_prev_step" value="PRECEDENTE" data-action="prev"><span></span>
                                <input type="button" class="next_step2" name="checkout_next_step" value="PROSSIMO" data-action="next">
                            <?php } elseif($current_language == 'es'){ ?>
                                <input type="button" class="prev_step2" name="checkout_prev_step" value="ANTERIOR" data-action="prev"><span></span>
                                <input type="button" class="next_step2" name="checkout_next_step" value="SIGUIENTE" data-action="next">
                            <?php } 
                            else { ?>
                                <input type="button" class="prev_step2" name="checkout_prev_step" value="Prev" data-action="prev"><span></span>
                                <input type="button" class="next_step2" name="checkout_next_step" value="NexT" data-action="next">
                            <?php }
                        } else { ?>
                            <input type="button" class="prev_step2" name="checkout_prev_step" value="Prev" data-action="prev"><span></span>
                            <input type="button" class="next_step2" name="checkout_next_step" value="Next" data-action="next">
                        <?php } ?>
                            
                        </div>
                </div>

                

                <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>
                <div class="new_checkout" id="section_4">
                    <?php 
                    if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'fr'){ ?>
                            <h3> INFORMATIONS SUR LE PAIEMENT</h3>
                        <?php } elseif($current_language == 'de'){ ?>
                            <h3> ZAHLUNGSINFORMATIONEN</h3>
                        <?php } elseif($current_language == 'it'){ ?>
                            <h3> INFORMAZIONI SUL PAGAMENTO</h3>
                        <?php } elseif($current_language == 'es'){ ?>
                            <h3> INFORMACIÓN DE PAGO</h3>
                        <?php } 
                        else { ?>
                            <h3> PAYMENT INFORMATION</h3>
                        <?php }
                    } else { ?>
                        <h3> PAYMENT INFORMATION</h3>
                    <?php } ?>
                    
                    

                    <div class="checkout-accordion">
                    <?php 
                    if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'de'){ ?>
                            <div class="pay-with-title">Bezahlen Sie mit <span>*</span></div>
                        <?php } 
                        else { ?>
                            <div class="pay-with-title">Pay with <span>*</span></div>
                        <?php }
                    } else { ?>
                        <div class="pay-with-title">Pay with <span>*</span></div>
                    <?php } ?>
                    
                        <?php do_action('cws_woocommerce_checkout_payment'); ?>

                        
                    </div>
                    <div class="form_actions">
                        <?php 
                        if($site_id == 8) {
                            $current_language = $sitepress->get_current_language();
                            if($current_language == 'fr'){ ?>
                                <input type="button" class="prev_step4" name="checkout_prev_step" value="PRÉCÉDENT" data-action="prev">
                            <?php } 
                            elseif($current_language == 'de'){ ?>
                                <input type="button" class="prev_step4" name="checkout_prev_step" value="ZURÜCK" data-action="prev">
                            <?php } elseif($current_language == 'it'){ ?>
                                <input type="button" class="prev_step4" name="checkout_prev_step" value="PRECEDENTE" data-action="prev">
                            <?php } elseif($current_language == 'es'){ ?>
                                <input type="button" class="prev_step4" name="checkout_prev_step" value="ANTERIOR" data-action="prev">
                            <?php } 
                            else { ?>
                                <input type="button" class="prev_step4" name="checkout_prev_step" value="Prev" data-action="prev">
                            <?php }
                        } else { ?>
                            <input type="button" class="prev_step4" name="checkout_prev_step" value="Prev" data-action="prev">
                        <?php } ?>
                        
                    </div>
                </div>
                <?php do_action('woocommerce_checkout_after_order_review'); ?>
            
        </div>
        <?php do_action('woocommerce_checkout_after_customer_details'); ?>
    <?php endif; ?>
    </div>
    <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>
    <div class="right_side_section">
        <div class="right_side_containt">
        <h3 id="order_review_heading"><?php esc_html_e('YOUR CART', 'woocommerce'); ?></h3>
        
        <?php do_action('woocommerce_checkout_before_order_review'); ?>

        <div id="order_review" class="woocommerce-checkout-review-order">
            <?php do_action('cws_woocommerce_checkout_order_review'); ?>
        </div>
        </div>
    </div>
    <?php do_action('woocommerce_checkout_after_order_review'); ?>
    </div>
</form>
<div class="footer_sticky"></div>
<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
