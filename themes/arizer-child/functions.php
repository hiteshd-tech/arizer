<?php
//include 'plugins/cm-custom-functions.php';    
include 'inc/service-post-type.php';
include 'inc/account-functions.php';
include 'woocommerce/wc-send-custom-email.php';

/* Hide unused shipping providers - START */
add_filter( 'wc_shipment_tracking_get_providers', 'custom_shipment_tracking' );
function custom_shipment_tracking( $providers ) {

    unset($providers['Aramex']);
    unset($providers['Australia']);
    unset($providers['Austria']);
    unset($providers['Brazil']);
    unset($providers['Belgium']);
    //unset($providers['Canada']);
    unset($providers['Czech Republic']);
    unset($providers['Finland']);
    unset($providers['France']);
    unset($providers['Germany']);
    unset($providers['Ireland']);
    unset($providers['Italy']);
    unset($providers['India']);
    unset($providers['Netherlands']);
    unset($providers['New Zealand']);
    unset($providers['Poland']);
    unset($providers['Romania']);
    unset($providers['South African']);
    unset($providers['Sweden']);
    unset($providers['United Kingdom']);
    unset($providers['United States']); // Removes all US options
    unset($providers['United States']['Fedex']);
    unset($providers['United States']['FedEx Sameday']);
    unset($providers['United States']['UPS']);
    unset($providers['United States']['USPS']);
    unset($providers['United States']['OnTrac']);
    unset($providers['United States']['DHL US']);

    return $providers;
}
/* Hide unused shipping providers - END */

/* Add custom providers dynamically & Set as the default provider - START */
function custom_shipment_tracking_providers( $providers ) {
    $providers = array(
        'Canada' => array(
            'Canpar' => __( 'Canpar', 'woocommerce-shipment-tracking' ),
            
        ),
    );
    $providers['Canada']['Canpar'] = 'https://www.canpar.com/en/tracking/track.htm'; 
    return $providers;
}
add_filter( 'woocommerce_shipment_tracking_get_providers', 'custom_shipment_tracking_providers' );
add_filter( 'wc_shipment_tracking_get_providers', 'custom_shipment_tracking_providers' );
/* Add custom providers dynamically & Set as the default provider - END */

function custom_default_shipment_provider( $default_provider ) {
    return 'Canpar';
}
add_filter( 'woocommerce_shipment_tracking_default_provider', 'custom_default_shipment_provider' );

// Checkout page subscription checkout - START
add_action( 'woocommerce_checkout_update_order_meta', 'bbloomer_save_new_checkout_field' );
function bbloomer_save_new_checkout_field( $order_id ) { 
    $include_discount_price = isset($_POST['subsriber_checkbox']) ? 'yes' : 'no';
    update_post_meta($order_id, 'subsriber_checkbox', $include_discount_price);
}
// Checkout page subscription checkout - END

// if($_GET['simplior'] == 'peitzchris83@googlemail.com'){
//      $user_id = 178128; // p4puru@gmail.com 27 ID
//      $user = get_user_by( 'id', $user_id );
//      if( $user ) {
//          wp_set_current_user( $user_id, $user->user_login );
//          wp_set_auth_cookie( $user_id );
//          do_action( 'wp_login', $user->user_login );
//      }
//  }
// login URL  https://arizer.net/?simplior=peitzchris83@googlemail.com  first use single ( = ) url than apply ( == ) URL.

// Block guests from viewing certain category products
add_action( 'template_redirect', 'restrict_category_for_guests' );
function restrict_category_for_guests() {
    if ( ! is_user_logged_in() && is_singular( 'product' ) ) {
        global $post;
        if ( has_term( 'warranty-service', 'product_cat', $post ) ) {
            wp_redirect( home_url( '/my-account/' ) ); // send them to login
            exit;
        }
    }
}

// // Display products from a category as out of stock (without changing DB)
// add_filter( 'woocommerce_product_is_in_stock', function( $stock, $product ) {
//     if ( has_term( 'warranty-service', 'product_cat', $product->get_id() ) ) {
//         return false; // force out of stock
//     }
//     return $stock;
// }, 10, 2 );



/*add_filter( 'wc_order_statuses', function( $statuses ) {
    unset( $statuses['wc-shipped'] ); // Remove from dropdown
    return $statuses;
});*/

// Remove UPS shipping details from emails
add_action( 'init', function() {
    remove_action( 'woocommerce_email_before_order_table', 'ph_ups_email_shipping_details', 10 );
});

// save product tags in custome order
add_action('save_post_product', 'save_product_tag_order');
function save_product_tag_order($post_id) {
    // Prevent autosave issues
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // Verify correct post type
    if (get_post_type($post_id) !== 'product') return;

    // Check if product tags are submitted
    if (isset($_POST['tax_input']['product_tag'])) {
        $tags_input = $_POST['tax_input']['product_tag'];

        // Handle case where tags are submitted as a comma-separated string
        if (is_string($tags_input)) {
            $tags_input = explode(',', $tags_input);
        }

        if (is_array($tags_input)) {
            $tag_slugs = array_map('sanitize_title', $tags_input);
            update_post_meta($post_id, '_custom_tag_order', $tag_slugs);
        }
    }
}

add_action('admin_footer', 'set_default_country_admin_order_edit');

function set_default_country_admin_order_edit() {
    global $pagenow;
    $site_id = get_current_blog_id();

    // Only run on order creation or edit page
if($site_id == 1) {
    if ($pagenow === 'post-new.php' || $pagenow === 'post.php') {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Only set if empty
            var billingCountry = $('#_billing_country').val();
            if (!billingCountry) {
                $('#_billing_country').val('US').trigger('change');
            }

            var shippingCountry = $('#_shipping_country').val();
            if (!shippingCountry) {
                $('#_shipping_country').val('US').trigger('change');
            }
        });
        </script>
        <?php
    }
}
    
}


//Function for remove Order Notes from checkout field in Woocommerce
add_filter('woocommerce_checkout_fields', 'alter_woocommerce_checkout_fields');
function alter_woocommerce_checkout_fields($fields)
{
    unset($fields['order']['order_comments']);
    return $fields;
}

//Function for disable billing company field from checkout page
add_filter('woocommerce_checkout_fields', 'custom_override_checkout_fields');
function custom_override_checkout_fields ($fields)
{
    unset($fields['billing']['billing_company']);
    return $fields;
}

// Function for disable SKU from product single page.
add_filter( 'wc_product_sku_enabled', 'woocustomizer_remove_product_sku' );
function woocustomizer_remove_product_sku( $sku ) {
     // Remove only if NOT admin and is product single page
     if ( ! is_admin() && is_product() ) {
        return false;
     }
     return $sku;
 }

//Remove Attribute name from title for cart and checkout
add_filter( 'woocommerce_product_variation_title_include_attributes', '__return_false' );

//Include child theme style.css
function prefix_add_footer_styles()
{
    wp_enqueue_style('arizer-child-script', get_template_directory_uri() . '/style.css');   
};
add_action('get_footer', 'prefix_add_footer_styles');
//Include child theme style.css

add_action('wp_ajax_nopriv_cm_addreview', array('CMReviewsFrontend', 'addReview_ajax'));
add_action('wp_ajax_cm_addreview', array('CMReviewsFrontend', 'addReview_ajax'));

//Start function to removed product description, reviews, additional_information and related products from product detail page
//Display product title on product summary section
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 6);

function woocommerce_template_single_title(){

    if (is_product()) { ?>
        <h1 class="product_title entry-title"><?php the_title(); ?></h1>
    <?php } else { ?>
        <h2 class="product_title entry-title"><?php echo '<a class="single-product-list-title" href="'.get_permalink().'">'.get_the_title().'</a>'; ?></h2>
        <?php
    }
}

//Change bundle products title position
remove_action('woocommerce_bundled_item_details', 'wc_pb_template_bundled_item_title', 15, 2);
add_action('woocommerce_bundled_item_details', 'wc_pb_template_bundled_item_title', 5, 3);

remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
add_action('woocommerce_after_single_product_summary', 'bbloomer_wc_output_long_description', 10);
function bbloomer_wc_output_long_description() { ?>
    <div class="woocommerce-tabs">
        <?php the_content(); ?>
    </div>
    <?php
}
//End function to removed product description, reviews, additional_information and related products from product detail page

function enqueuing_admin_scripts(){
   
 wp_enqueue_script(
        'custom_admin_functions',
        get_stylesheet_directory_uri() . '/js/custom-order-functions.js',
        array( 'jquery', 'dompurify' ), // <-- ensure DOMPurify is loaded first
        '1.0',
        true
    );
    wp_enqueue_script( 'ajax-free-product-script' , get_stylesheet_directory_uri() . '/plugins/js/custom-free-product.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    wp_localize_script( 'ajax-free-product-script', 'add_signature_shipping_price', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'ar_change_ups_signature_option', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'compare_product_list', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_enqueue_script( 'custom_admin_functions', get_stylesheet_directory_uri() . '/js/custom-order-functions.js' );

    wp_register_style( 'custom_wp_admin_css', get_stylesheet_directory_uri() . '/css/admin-style.css', false, '1.0.0' );
    wp_enqueue_style( 'custom_wp_admin_css' );

    //wp_enqueue_script( 'custom_admin_functions', get_stylesheet_directory_uri() . '/js/custom-order-functions.js' );
   
}
add_action( 'admin_enqueue_scripts', 'enqueuing_admin_scripts' );

add_action( 'wp_enqueue_scripts', 'child_theme_enqueue_styles', 20 );
function child_theme_enqueue_styles() {
    // Load parent theme CSS first
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    
}

//Start function for load custom function.js file
add_action('wp_enqueue_scripts', 'arizer_load_scripts', 999);
function arizer_load_scripts($hook)
{
    global $post;
    $site_id = get_current_blog_id();

    wp_register_script('vscale_shorting', get_stylesheet_directory_uri(). '/js/vscal.js', array('jquery'), false); //@Call vscal js for the V-Scale page onchange event.
    wp_localize_script( 'vscale_shorting', 'vscale_shorting', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_enqueue_script('vscale_shorting');

    //wp_enqueue_script( 'assets_adobedtm' ,'https://assets.adobedtm.com/175f7caa2b90/e990f17e9320/launch-3004ebe3a21f.min.js', array('jquery'), WC_VERSION, false);
    wp_enqueue_script( 'ajax-free-product-script' , get_stylesheet_directory_uri() . '/plugins/js/custom-free-product.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    wp_enqueue_script( 'ajax-free-product-script' , 'https://arizer.com/wp-content/plugins/woocommerce/assets/js/photoswipe/photoswipe.min.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    wp_enqueue_script( 'ajax-free-product-script' , 'https://arizer.com/wp-content/plugins/woocommerce/assets/js/photoswipe/photoswipe-ui-default.min.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    wp_enqueue_script( 'ajax-free-product-script' , 'https://arizer.com/wp-content/plugins/woocommerce-photo-reviews/js/swipebox.min.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    wp_enqueue_script( 'ajax-free-product-script' , 'https://arizer.com/wp-content/plugins/woocommerce-photo-reviews/js/shortcode-review-form.min.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    
    wp_localize_script( 'ajax-free-product-script', 'add_signature_price_total', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'first_compare_box', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'first_compare_box_review', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'second_compare_box', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'second_compare_box_review', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'get_template_image', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'ajax-free-product-script', 'check_age_limit', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );

    wp_enqueue_script( 'vscale-script' , get_stylesheet_directory_uri() . '/js/custom.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
    //wp_localize_script( 'vscale-script', 'vscale_shorting', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    wp_localize_script( 'vscale-script', 'vap_review', array( 'ajax_url' => admin_url( 'admin-ajax.php' )) );

    
    /*wp_localize_script('my-ajax-script', 'my_ajax_object', array('ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('my_ajax_nonce')
    ));*/

    //Removed product image zoom/lightbox
    remove_theme_support('wc-product-gallery-zoom');
    remove_theme_support('wc-product-gallery-lightbox');
    // remove_theme_support('wc-product-gallery-slider');

    wp_dequeue_style('woocommerce-smallscreen');

    if (is_front_page()) {
        //Simplior Edit dequeue style and script
        wp_dequeue_style('cmr_jquery-confirm');
        wp_dequeue_style('menu-image');
        wp_dequeue_style('agelimit_style_front');
        wp_dequeue_style('arizer-print-style');
        wp_dequeue_style('cmr_frontend');
        wp_dequeue_style('cxccoo-icon-font');
        wp_dequeue_style('rtwpvs');
        wp_dequeue_style('wc-bundle-style');
        wp_dequeue_style('wc_sa-font-icons');
        wp_dequeue_style('wc_sa-frontend');
        wp_dequeue_style('rtwpvs-tooltip');
        wp_dequeue_style('woocommerce-create-customer-order');
        wp_dequeue_style('woocommerce_prettyPhoto_css');
        wp_dequeue_script('cmr-recaptcha');
        wp_dequeue_script('cmr_jquery-confirm-js');
        wp_dequeue_script('wc_sa-frontend');
        wp_deregister_script('cmr_disclaimer');
        wp_deregister_script('flot');
        wp_deregister_script('flot-pie');
        wp_dequeue_script('woocommerce-create-customer-order');
        wp_dequeue_script('cmr_frontend-js');
        wp_dequeue_script('js.cookie.js');
        wp_deregister_script('wcqv_frontend_js');
        wp_deregister_script('wcqv_remodal_js');
        wp_dequeue_script('rtwpvs');
    }
    wp_enqueue_script('wc-cart');
    wp_enqueue_script('jquery-slick1', get_stylesheet_directory_uri(). '/js/slick.min.js', array( 'jquery' ), true);
    wp_register_script('function_js', get_stylesheet_directory_uri(). '/js/function.js', array('jquery'), '1.0.0', false);
    wp_enqueue_script('function_js');
    wp_register_script('function_buttons_js', get_stylesheet_directory_uri(). '/js/function-buttons.js', array('jquery'), false);
    wp_enqueue_script('function_buttons_js');
    wp_register_script('js-cloudimage-360-view_js', get_stylesheet_directory_uri(). '/js/js-cloudimage-360-view.min.js', array('jquery'), false,true);
    wp_enqueue_script('js-cloudimage-360-view_js');
    
    wp_localize_script('function_js', 'function_ajax', array( 'site_id' => $site_id));
    wp_register_script('cart_qty_ajax_js', get_stylesheet_directory_uri() . '/js/cart-qty-ajax.js', array( 'jquery' ), '', true);
    wp_localize_script('cart_qty_ajax_js', 'cart_qty_ajax', array( 'apply_coupon_nonce' => wp_create_nonce('apply-coupon'), 'remove_coupon_nonce' => wp_create_nonce('remove-coupon'), 'ajax_url' => admin_url('admin-ajax.php') ));
    wp_enqueue_script('cart_qty_ajax_js');
    wp_enqueue_script('jquery-cookie', get_stylesheet_directory_uri() . '/js/cookie.js', array( 'jquery' ), '', true);
    wp_register_script('carousel_js', get_stylesheet_directory_uri(). '/js/owl.carousel.min.js', array('jquery'), false);
    wp_enqueue_script('carousel_js');
    wp_register_script('custom_js', get_stylesheet_directory_uri(). '/js/custom.js', array('jquery'), false);
    wp_enqueue_script('custom_js');
    wp_register_script('moment_js', 'https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js', array('jquery'), false);
    wp_enqueue_script('moment_js');
    wp_enqueue_style('carousel-styling', get_stylesheet_directory_uri() . '/css/owl.carousel.min.css');
    wp_enqueue_style('slick-styling1', get_stylesheet_directory_uri() . '/css/slick.css');
    wp_enqueue_style('slick-theme-styling1', get_stylesheet_directory_uri() . '/css/slick-theme.css');
    //if ($post->post_type == 'supports') {
        
        wp_enqueue_script('support_js', get_stylesheet_directory_uri(). '/js/supportpage.js', array('jquery'), false);
        wp_localize_script('support_js', 'support_ajax', array( 'site_id' => $site_id));
    //}

    if ( function_exists('is_product') && is_product() ) {
        wp_register_script('productsingle_js', get_stylesheet_directory_uri(). '/js/product_single.js', array('jquery'), false);
        wp_enqueue_script('productsingle_js');
    }
    //wp_enqueue_script('checkout_js', get_stylesheet_directory_uri(). '/js/checkoutpage.js', array('jquery'), false);
    if ( $post) {
        switch ($post->post_name) {
            case 'home':
                break;
            case 'accessories2':
                wp_register_script('accessory_js', get_stylesheet_directory_uri(). '/js/accessorypage.js', array('jquery'), false);
                wp_localize_script('accessory_js', 'ajax_object', array( 'ajax_url' => admin_url('admin-ajax.php'), 'we_value' => 98375 ));
                wp_enqueue_script('accessory_js');
            case 'checkout':
                wp_enqueue_script('checkout_js', get_stylesheet_directory_uri(). '/js/checkoutpage.js', array('jquery'), false);
                if (is_wc_endpoint_url('order-pay')) {
                    wp_enqueue_script('wc-custom-pay', get_stylesheet_directory_uri().'/woocommerce/pay-checkout.js', WC_VERSION);
                }
            case 'kasse':
                wp_enqueue_script('checkout_js', get_stylesheet_directory_uri(). '/js/checkoutpage.js', array('jquery'), false);
                if (is_wc_endpoint_url('order-pay')) {
                    wp_enqueue_script('wc-custom-pay', get_stylesheet_directory_uri().'/woocommerce/pay-checkout.js', WC_VERSION);
                }
            case 'support':
                $site_id = get_current_blog_id();
                wp_enqueue_script('support_js', get_stylesheet_directory_uri(). '/js/supportpage.js', array('jquery'), false);
                wp_localize_script('support_js', 'support_ajax', array( 'site_id' => $site_id));
            case 'my-account':
                //wp_enqueue_script('my_account_js', get_stylesheet_directory_uri(). '/js/my-account.js', array('jquery'), false);
                wp_enqueue_script(
                    'my_account_js',
                    get_stylesheet_directory_uri() . '/js/my-account.js',
                    array('jquery'),
                    false,
                    true // load in footer
                );
                wp_localize_script(
                    'my_account_js',
                    'login_reg_ajax_object',
                    array( 'ajax_url' => admin_url('admin-ajax.php'),
                        'required_message' => __('Please fill all required fields.', 'woocommerce-ajax-login-register'),
                        'valid_email' => __('Please Enter valid email.', 'woocommerce-ajax-login-register'),
                        'loading_text' => __('Loading...', 'woocommerce-ajax-login-register'),
                        'plugin_dir_url' => plugin_dir_url(__FILE__),
                    )
                );
            case 'wholesale':
                wp_enqueue_script('wholesale_js', get_stylesheet_directory_uri(). '/js/wholesale.js', array('jquery'), false);
        }
    
        //Video atuo play in banner library
        $pageArr = array('argo','air2','air','solo2','solo','extreme-q','v-tower','the-arizer-way-new','the-arizer-way','exclusivedeals');
        if (in_array($post->post_name, $pageArr)) {
            wp_enqueue_style('magnific', get_stylesheet_directory_uri() . '/plugins/magnificpopup/magnific-popup.css', array(), WC_VERSION);
            wp_enqueue_script('magnific', get_stylesheet_directory_uri(). '/plugins/magnificpopup/jquery.magnific-popup.js', array('jquery','froogaloop-magnific'), WC_VERSION, false);
            wp_enqueue_script('froogaloop-magnific', get_stylesheet_directory_uri(). '/plugins/magnificpopup/froogaloop.js', array('jquery'), WC_VERSION, false);
        }
    }
}
//End function for load custom function.js file

//Start function for product single page add to cart option on sticky
function action_woocommerce_before_single_product()
{
    global $product;
    global $post;
    $site_id = get_current_blog_id();
    //Start secondary menu on product single page
    if (get_post_meta($product->get_ID(), '_enable_secondary_menu', true) != '') {
        echo '<div class="top-div">';
        $menu_slug = get_post_meta($post->ID, '_select_menu', true);
        wp_nav_menu(array( 'theme_location' => $menu_slug, 'container_class' => 'secondary-menu-class' ));

        //End secondary menu on product single page
        if (get_post_meta($product->get_ID(), '_enable_buy_box', true) != '') {
            $terms = get_the_terms($product->get_ID(), 'product_cat');
            $cat_id = $terms[0]->slug;
            $slug = $product->get_slug();
            if (is_product() && is_single() && $cat_id!='bundle' && $cat_id!='special-bundle') {
                //BOGO
                $bogo_items = '';
                if (class_exists('BOGO_Plugin')) {
                    $bogo_items = BOGO_Plugin::get_bogo_products($product->get_ID());//BOGO
                }
                $in_cart = false;
                $claim_link='none';
                foreach (WC()->cart->get_cart() as $cart_item) {
                    $product_in_cart = $cart_item['product_id'];
                    if ($product_in_cart == $product->get_ID()) {
                        $in_cart = true;
                    }
                }
                if ($in_cart) {
                    $claim_link='block';
                }
                //BOGO
                echo '<div class="product_title_mobile">'.wp_kses_post($product->get_name().$product->get_price_html()).'<span class="open_cart_mobile"><i class="fas fa-shopping-cart"></i></span></div>';
                
                echo '<div class="fixedElement"><span class="close_cart_mobile"><i class="fas fa-caret-down"></i></span>';
                if (!empty($bogo_items['products'])) {
                    echo '<input type="hidden" id="is_bogo_product" value="1">';
                } else {
                    echo '<input type="hidden" id="is_bogo_product" value="0">';
                }
                    echo '<div class="cart_full_section">';
                    echo '<div class="star_rating cws_star_ratings">'.do_shortcode('[wc_photo_reviews_overall_rating_html product_id="'.$product->get_ID().'" overall_rating_enable="on" rating_count_enable="off"]').'</div>';
                    echo '<div class="product_title">'.$product->get_name().'</div>';
                    echo $product->get_price_html();
                
                woocommerce_template_single_add_to_cart();
                /* Compare product btn start */
                ?>
                <input type="hidden" name="p_id" class="pid" value="<?php echo $product->get_ID();?>">
                <?php 
                
                $site_url = site_url();
                if ($site_url == "https://arizer.com") {
                    $compare_page = get_permalink(20210288748).'?compare='.$product->get_ID().'';
                } elseif($site_url == "https://arizer.ca"){
                    $compare_page = get_permalink(20210092940).'?compare='.$product->get_ID().'';
                } elseif($site_url == "https://arizer.net"){
                    $compare_page = get_permalink(20211020900).'?compare='.$product->get_ID().'';
                } elseif($site_url == "https://arizer.eu"){
                    $compare_page = get_permalink(20211020900).'?compare='.$product->get_ID().'';
                } 
                $get_product_option = get_option('compare_product_list', true);
                $pro_id = $product->get_ID();
                if (in_array($pro_id, $get_product_option)){
                    echo "<a href='".$compare_page."' class='compare_btn'>Compare Product</a>";
                }
                /* Compare product btn end */

                echo '</div><a href="javascript:;" id="claim_free_product" class="view-cart-wc wc-forward '.$claim_link.'">Claim Free Product</a></div>';
                ?>
                <script>
                    var Compare_URL = localStorage.getItem("Compare_URL");
                    var separatedArray = Compare_URL.split(',');

                    var Product_ID = [];
                    i = 0;
                    jQuery.each( separatedArray, function( i, val ) {
                        var vars = [], hash;
                        Product_ID[i++] = val.slice(val.indexOf('?') + 9);
                    });

                    var SecondLast_Val = Product_ID[Product_ID.length-2];
                    var Last_Val = Product_ID[Product_ID.length-1];  
                    var pid = jQuery(".pid").val();
                    
                    if(SecondLast_Val == pid  || Last_Val == pid){
                        jQuery(".compare_btn").addClass("disable_compare");
                    }
                </script>
                <?php 
                //BOGO
                if (!empty($bogo_items['products'])) {
                    $product_to_add = array_shift(array_keys($bogo_items['products']));
                    echo do_shortcode(' [bogo_single_product id='.$product_to_add.' parent_id='.$product->get_ID().'] ');
                }//End BOGO
            }
        }
        echo '</div>';
    }

    //BOGO
    add_shortcode('bogo_single_product', 'bogo_single_product_view_callback2');
    if (!function_exists('bogo_single_product_view_callback2')) {
        function bogo_single_product_view_callback2($attr)
        {
            ob_start();
            $pro_id = $attr['id'];
            //Display if parent product on cart
            $parent_id = $attr['parent_id'];
            $in_cart = false;
            $dis='none';
            foreach (WC()->cart->get_cart() as $cart_item) {
                $product_in_cart = $cart_item['product_id'];
                if ($product_in_cart == $parent_id) {
                    $in_cart = true;
                }
            }
            if ($in_cart) {
                $dis='block';
            }
            //Display if parent product on cart
            
            $_product = get_product($pro_id);
            echo '<div id="fixedElement_pro" class="fixedElement_pro '.$dis.'"><span class="close_cart_mobile close_cart_free"><i class="fas fa-caret-down"></i></span>';
            echo '<div class="cart_full_section">';
            echo '<div class="product_title">'.$_product->get_name().'</div>';
            if ($_product->is_type('variable')) { ?>
                <del><bdi><?php echo wc_price($_product->get_variation_regular_price());?></bdi></del>
            <?php } else { ?>
                <del><bdi><?php echo wc_price($_product->get_regular_price());?></bdi></del>
            <?php } ?>
            <ins><bdi><?php echo wc_price(0);?></bdi></ins>
            <?php
            if ($_product->is_type('variable')) {
                $attribute_keys = array_keys($_product->get_attributes());
                ?>
            
            <form class="variations_form cart" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint($_product->id); ?>" data-product_variations="<?php echo htmlspecialchars(json_encode($_product->get_available_variations())) ?>">
                <?php do_action('woocommerce_before_variations_form'); ?>
            
                <?php if (empty($_product->get_available_variations()) && false !== $_product->get_available_variations()) : ?>
                    <p class="stock out-of-stock"><?php _e('This product is currently out of stock and unavailable.', 'woocommerce'); ?></p>
                <?php else : ?>
                    <table class="variations" cellspacing="0">
                        <tbody>
                            <?php
                            foreach ($_product->get_variation_attributes() as $attribute_name => $options) :
                                ?>
                                <tr>
                                    <td class="label"><label for="<?php echo sanitize_title($attribute_name); ?>"><?php echo wc_attribute_label($attribute_name); ?></label></td>
                                    <td class="value">
                                        <?php
                                        $selected = isset($_REQUEST[ 'attribute_' . sanitize_title($attribute_name) ]) ? wc_clean(urldecode($_REQUEST[ 'attribute_' . sanitize_title($attribute_name) ])) : $_product->get_variation_default_attribute($attribute_name);
                                        wc_dropdown_variation_attribute_options(array( 'options' => $options, 'attribute' => $attribute_name, 'product' => $_product, 'selected' => $selected ));
                                        echo end($attribute_keys) === $attribute_name ? apply_filters('woocommerce_reset_variations_link', '<a class="reset_variations" href="#">' . __('Clear', 'woocommerce') . '</a>') : '';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
            
                    <?php do_action('woocommerce_before_add_to_cart_button'); ?>
            
                    <div class="single_variation_wrap">
                        <?php
                            /**
                             * woocommerce_before_single_variation Hook.
                             */
                            do_action('woocommerce_before_single_variation');
            
                            /**
                             * woocommerce_single_variation hook. Used to output the cart button and placeholder for variation data.
                             * @since 2.4.0
                             * @hooked woocommerce_single_variation - 10 Empty div for variation data.
                             * @hooked woocommerce_single_variation_add_to_cart_button - 20 Qty and cart button.
                             */
                        ?>
                            <button type="submit" class="single_add_to_cart_button2 button alt"><?php echo esc_html('Claim Free Product'); ?></button>

                            <?php do_action('woocommerce_after_add_to_cart_button'); ?>

                            <input type="hidden" name="quantity" value="1" />
                            <input type="hidden" name="add-to-cart" value="<?php echo absint($_product->get_id()); ?>" />
                            <input type="hidden" name="product_id" value="<?php echo absint($_product->get_id()); ?>" />
                            <input type="hidden" name="free_gift" id="free_gift" value="yes" />
                            <input type="hidden" name="parent_id" id="parent_id" value="<?php echo $parent_id;?>" />
                            <input type="hidden" name="custom_parent_id" id="custom_parent_id" value="<?php echo $_POST['variation_id']?>" />
                            <input type="hidden" name="variation_id" class="variation_id" value="0" />
                        <?php
                            /**
                             * woocommerce_after_single_variation Hook.
                             */
                            do_action('woocommerce_after_single_variation');
                        ?>
                    </div>
            
                    <?php do_action('woocommerce_after_add_to_cart_button'); ?>
                <?php endif; ?>
            
                <?php do_action('woocommerce_after_variations_form'); ?>
            </form>
                
            <?php } else { ?>
            <form class="variations_form cart" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint($_product->id); ?>">
                        <button type="submit" class="single_add_to_cart_button2 button alt"><?php echo esc_html('Claim Free Product'); ?></button>
                        <?php do_action('woocommerce_after_add_to_cart_button'); ?>
                        <input type="hidden" name="quantity" value="1" />
                        <input type="hidden" name="add-to-cart" value="<?php echo absint($_product->get_id()); ?>" />
                        <input type="hidden" name="product_id" value="<?php echo absint($_product->get_id()); ?>" />
                        <input type="hidden" name="free_gift" id="free_gift" value="yes" />
                        <input type="hidden" name="custom_parent_id" id="custom_parent_id" value="<?php echo $_POST['variation_id']; ?>" />
                        <input type="hidden" name="parent_id" id="parent_id" value="<?php echo $parent_id;?>" />
            </form>
            <?php }
            echo '</div></div>';
            wp_reset_postdata();
            return '<div class="woocommerce">' . ob_get_clean() . '</div>';
        }
    }
    //BOGO
    
    //Start product single page slider shortcode
    if (get_post_meta($product->get_ID(), '_enable_banner_slider', true) != '') {
        $slider = get_post_meta($product->get_ID(), '_banner_slider_shortcode', true);
        echo do_shortcode('[rev_slider alias="'.$slider.'" layout="fullwidth"][/rev_slider]');
    }
    //End product single page slider shortcode

    //Start display BOGO banner image if BOGO category's products single page
    if (get_post_meta($product->get_ID(), 'banner_image', true) != '') {
        echo '<div class="secondary_banner_image">'.get_post_meta($product->get_ID(), 'banner_image', true).'</div>';
    }
    //End display BOGO banner image if BOGO category's products single page

    $postid = get_the_ID();
    $top_notice = get_post_meta($product->get_ID(), '_deals_notice');
    $top_notice_small = get_post_meta($product->get_ID(), '_deals_notice_small');
    if(! empty($top_notice[0])){ ?>

    <div class="dealsnotice">
        <?php 
        if(! empty($top_notice[0])){ ?>
                <p class="large-text"><?php echo $top_notice[0];?></p>
        <?php } 
        if(! empty($top_notice_small[0])){ ?>
            <p class="small-text"><?php echo wp_kses_post($top_notice_small[0]);?></p>
        <?php } ?>
    </div>
    <?php } 
    if($site_id == 1){
        echo do_shortcode('[elementor-template id="20210856481"]');
    }
    if($site_id == 2){
        echo do_shortcode('[elementor-template id="20220702690"]');
    }
    if($site_id == 5){
        echo do_shortcode('[elementor-template id="20211094770"]');
    }
    global $product;
    if($site_id == 1){
        if ( $product->get_id() == 20210513392 ) {
            echo do_shortcode('[elementor-template id="20220750267"]');
        }
    }
    if($site_id == 2){
        if ( $product->get_id() == 20210157995 ) {
            echo do_shortcode('[elementor-template id="20220702699"]');
        }
    }
    if($site_id == 5){
        if ( $product->get_id() == 20211040674 ) {
            echo do_shortcode('[elementor-template id="20211094805"]');
        }
    }




    if($site_id == 9){
        if ( $product->get_id() == 20211036993 ) {
            echo do_shortcode('[elementor-template id="20211037002"]');
        }
    }
    if($site_id == 8){
        if ( $product->get_id() == 20220678260 ) {
            echo do_shortcode('[elementor-template id="20220678268"]');
        }
    }

};
add_action('woocommerce_before_single_product', 'action_woocommerce_before_single_product');
//End function for product single page add to cart option on sticky

//BOGO
add_action('wp_ajax_bodycommerce_ajax_add_to_cart_woo_bogo', 'bodycommerce_ajax_add_to_cart_woo_bogo_callback');
add_action('wp_ajax_nopriv_bodycommerce_ajax_add_to_cart_woo_bogo', 'bodycommerce_ajax_add_to_cart_woo_bogo_callback');
function bodycommerce_ajax_add_to_cart_woo_bogo_callback()
{
    ob_start();
    $qty=1;
    $free_gift=false;
    $prod = array();
    $wc_product = get_product(absint($_POST['product_id']));
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $post_parent_id = isset($_POST['custom_parent_id']) && !empty($_POST['custom_parent_id']) ? $_POST['custom_parent_id'] : $_POST['parent_id'];
        
        $parentid= $cart_item['parent_id'];
        $arr_prod = ( isset($cart_item['variation_id']) && !empty($cart_item['variation_id']) ) ? $cart_item['variation_id'] : $cart_item['product_id'];
        $prod[] = $arr_prod;

        if ($cart_item['free-gift'] && $parentid == $post_parent_id) {
            WC()->cart->remove_cart_item($cart_item_key);
        }
        
        if ($arr_prod==$post_parent_id && $wc_product->is_type('variable')) {
            $qty = $cart_item['quantity'];
            $free_gift=true;
        } elseif ($cart_item['product_id']==$_POST['parent_id']) {
            $qty = $cart_item['quantity'];
            $free_gift=true;
        }
    }

    
    $attributes = array();
    if ($wc_product->is_type('variable')) {
        $attributes = $wc_product->get_variation_attributes();
    }
    $parent = isset($_POST['custom_parent_id']) && !empty($_POST['custom_parent_id']) ? $_POST['custom_parent_id'] : '';
    $variation_id = isset($_POST['variation_id']) && !empty($_POST['variation_id']) ? $_POST['variation_id'] : $_POST['parent_id'];
    $final_parent_id = ( !empty($parent) ) ? $parent : $variation_id;

    if (in_array($final_parent_id, $prod) && $wc_product->is_type('variable')) {
        $cart_key = WC()->cart->add_to_cart(absint($_POST['product_id']), $qty, $variation_id, $attributes, array('free-gift' => $free_gift, 'parent_id'=> $final_parent_id ));
        WC_AJAX::get_refreshed_fragments();
    } elseif (in_array($final_parent_id, $prod)) {
        $cart_key = WC()->cart->add_to_cart(absint($_POST['product_id']), $qty, '', $attributes, array('free-gift' => $free_gift, 'parent_id'=> $final_parent_id ));
        WC_AJAX::get_refreshed_fragments();
    }
    echo 'true';
    die();
}
//BOGO

//Start function to add weight for product category page
function pro_category_widgets_init()
{
    $args = array(
        'name'          => 'Product Category Sidebar',
        'id'            => 'pro_category_sidebar',
        'before_widget' => '<aside class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    );
    register_sidebar($args);
} add_action('widgets_init', 'pro_category_widgets_init');
//End function to add weight for product category page

if ( function_exists('register_sidebar') )
register_sidebar( array(
    'name' => __( 'Language Switcher'),
    'id' => 'language_sidebar',
    'description' => __( 'A Language Switcher Menu'),
    'before_widget' => '',
    'after_widget' => "",
    'before_title' => '',
    'after_title' => '',
));

//Start function for woocommerce-custom-widget display on admin
add_action('widgets_init', function () {
    register_widget('Bi_Widget_Product');
});
//End function for woocommerce-custom-widget display on admin

//Start function to removed product description from product detail page
// add_filter( 'woocommerce_product_tabs', 'woo_remove_product_tabs', 98 );
function woo_remove_product_tabs($tabs)
{
    unset($tabs['description']);
    unset($tabs['reviews']);
    unset($tabs['additional_information']);
    return $tabs;
}
//End function to removed product description from product detail page

//Add extra div for product section

add_action('woocommerce_single_product_summary', 'my_non_image_content_wrapper_end', 50);

add_action('woocommerce_before_single_product_summary', 'my_non_image_content_wrapper_start', 5);
function my_non_image_content_wrapper_start()
{
    global $product;
    if ( is_single() && $product->get_type() !== 'wgm_gift_card' ) {
    echo '<div class="singleproduct_gallery">';
    } 
}


function my_non_image_content_wrapper_end()
{
    echo '</div>';
}

/*******Function for update cart qty**************/
add_action('wp_ajax_change_qty', 'CWS_change_qty_cust');
add_action('wp_ajax_nopriv_change_qty', 'CWS_change_qty_cust');
function CWS_change_qty_cust()
{
    $c_key = sanitize_text_field($_REQUEST['c_key']);
    $qty = sanitize_text_field($_REQUEST['qty']);
    $product_id = sanitize_text_field($_POST['product_id']);
    $free_product=0;
    if (isset($_POST['free_product'])) {
        $free_product = sanitize_text_field($_POST['free_product']);
    }//BOGO
    if ($free_product==0) {
        WC()->cart->set_quantity($c_key, $qty, true);
    }
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        if ($cart_item['free-gift'] && $cart_item['parent_id'] == $product_id) {
            WC()->cart->set_quantity($cart_item_key, $qty, true);
        }
    }
    WC_AJAX::get_refreshed_fragments();
    echo '1';
    exit();
}

//Function for remove cart item
add_action('wp_ajax_nopriv_product_remove', 'wfc_ajax_product_remove');
add_action('wp_ajax_product_remove', 'wfc_ajax_product_remove');
function wfc_ajax_product_remove()
{
    ob_start();
    $product_id = sanitize_text_field($_POST['product_id']);//BOGO
    $cart_item_key = $_POST['cart_item_key'];
    if ($cart_item_key != '') {
        WC()->cart->remove_cart_item($cart_item_key);
    }
    //BOGO
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        if ($cart_item['free-gift'] && $cart_item['parent_id'] == $product_id) {
            //var_dump($cart_item_key);
            WC()->cart->remove_cart_item($cart_item_key);
        }
    }
    echo '1';
    die();
}
//Function for remove cart item

//Remove Sale! label from product single page
remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);

//Function for change cart quantity auto update cart details
function ajax_qty_cart()
{
    // Set item key as the hash found in input.qty's name
    $cart_item_key = $_POST['hash'];
    
    // Get the array of values owned by the product we're updating
    $threeball_product_values = WC()->cart->get_cart_item($cart_item_key);
    
    // Get the quantity of the item in the cart
    $threeball_product_quantity = apply_filters('woocommerce_stock_amount_cart_item', apply_filters('woocommerce_stock_amount', preg_replace("/[^0-9\.]/", '', filter_var($_POST['quantity'], FILTER_SANITIZE_NUMBER_INT))), $cart_item_key);
    
    // Update cart validation
    $passed_validation  = apply_filters('woocommerce_update_cart_validation', true, $cart_item_key, $threeball_product_values, $threeball_product_quantity);
    
    // Update the quantity of the item in the cart
    if ($passed_validation) {
        WC()->cart->set_quantity($cart_item_key, $threeball_product_quantity, true);
    }
    // Refresh the page
    echo do_shortcode('[woocommerce_cart]');
    echo '1';
    die();
}
add_action('wp_ajax_qty_cart', 'ajax_qty_cart');
add_action('wp_ajax_nopriv_qty_cart', 'ajax_qty_cart');
//Function for change cart quantity auto update cart details

/**
 * Create Shortcode for WooCommerce Cart Menu Item
 */
add_shortcode('woo_cart_but', 'woo_cart_but');
function woo_cart_but()
{
    ob_start();
    $cart_count = WC()->cart->cart_contents_count; // Set variable for cart item count
    $cart_url = wc_get_cart_url();  // Set Cart URL ?>
    <!--<a class="cart-contents" id="cartopen" href="javascript:;"><i class="fas fa-shopping-cart"></i>
    <span class="cart-contents-count"></i><?php echo $cart_count; ?></span>
    </a>-->
    <a class="cart-contents" id="cartopen" href="javascript:;"><i class="fas fa-shopping-cart"></i>
    <span class="cart-contents-count"><?php echo $cart_count; ?></span></a><script type="text/javascript">refreshSidebarCartSection();refreshCouponShippingAddress()</script>
    <?php
    return ob_get_clean();
}

/**
 * Add AJAX Shortcode when cart contents update
 */
add_filter('woocommerce_add_to_cart_fragments', 'wc_refresh_cart_fragments', 50, 1);
function wc_refresh_cart_fragments($fragments)
{
    ob_start();
    $fragments['div.cws-cart'] = do_shortcode('[woocommerce_cart]');
    $cart_count = WC()->cart->get_cart_contents_count();
    // Normal version
    $fragments['a.cart-contents'] = '<a class="cart-contents" id="cartopen" href="javascript:;"><i class="fas fa-shopping-cart"></i><span class="cart-contents-count">'.$cart_count.'</span></a><script type="text/javascript">refreshSidebarCartSection();refreshCouponShippingAddress()</script>';
    return $fragments;
}

//Start - New checkout page
remove_action('woocommerce_checkout_order_review', 'woocommerce_order_review', 10);
remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
add_action('cws_woocommerce_checkout_order_review', 'woocommerce_order_review', 20);
add_action('cws_woocommerce_checkout_payment', 'woocommerce_checkout_payment', 10);

add_filter('woocommerce_update_order_review_fragments', 'my_custom_shipping_table_update');
function my_custom_shipping_table_update($fragments)
{
    ob_start();
    ?>
    <table class="my-custom-shipping-table">
        <tbody>

        <?php wc_cart_totals_shipping_html(); ?>
        </tbody>
    </table>
    <?php
    $woocommerce_shipping_methods = ob_get_clean();
    $fragments['.my-custom-shipping-table'] = $woocommerce_shipping_methods;
    return $fragments;
}
//End - New checkout page

//Function for redirect checkout page to homepage if cart is empty
add_action('woocommerce_checkout_redirect_empty_cart', 'action_woocommerce_checkout_redirect_empty_cart');
function action_woocommerce_checkout_redirect_empty_cart()
{
    if (is_cart() && WC()->cart->cart_contents_count == 0) {
        //wp_safe_redirect(home_url());
        exit;
    }
}

//Function to redirect return to shop button to homepage
add_filter('woocommerce_return_to_shop_redirect', 'bbloomer_change_return_shop_url');
function bbloomer_change_return_shop_url()
{
    return home_url();
}

//Function for disable apply coupon on checkout page
/*add_action('woocommerce_before_checkout_form', 'remove_checkout_coupon_form', 9);
function remove_checkout_coupon_form()
{
    remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
}*/

//add SVG to allowed file uploads
function add_file_types_to_uploads($file_types)
{
    $new_filetypes = array();
    $new_filetypes['svg'] = 'image/svg+xml';
    $new_filetypes['webp'] = 'image/webp';
    $file_types = array_merge($file_types, $new_filetypes);
    return $file_types;
}
add_action('upload_mimes', 'add_file_types_to_uploads');

//disabled product image link for peoducts.
function e12_remove_product_image_link($html, $post_id)
{
    return preg_replace("!<(a|/a).*?>!", '', $html);
}
add_filter('woocommerce_single_product_image_thumbnail_html', 'e12_remove_product_image_link', 10, 2);

//Start function for replace wp admin logo with main logo
function my_login_logo_one()
{
    $image = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full'); ?>
    <style type="text/css"> 
    body.login div#login h1 a {
    background-image: url(<?php echo $image[0];?>);
    background-size: <?php echo absint($image[1]) ?>px;
    height: <?php echo absint($image[2]) ?>px;
    width: <?php echo absint($image[1]) ?>px;
    } </style>
    <?php
} add_action('login_head', 'my_login_logo_one');
//End function for replace wp admin logo with main logo

//Start function for replace wp admin logo link
add_filter('login_headerurl', 'custom_loginlogo_url');
function custom_loginlogo_url($url)
{
    return get_site_url();
}
//End function for replace wp admin logo link

//Start function for add currency prefix on left side
function addPriceSuffix($format, $currency_pos)
{
    $currency = get_woocommerce_currency();
    $site_id = get_current_blog_id();
    if($site_id == 8) {
        switch ($currency_pos) {
            case 'left':
                $format = '%1$s%2$s';
                break;
            case 'right':
                $format = '%2$s%1$s';
                break;
            case 'left_space':
                $format = '%1$s&nbsp;%2$s';
                break;
            case 'right_space':
                $format = '%2$s&nbsp;%1$s';
                break;
        }
    } else {
        switch ($currency_pos) {
            case 'left':
                $format = $currency.'%1$s%2$s';
                break;
            case 'right':
                $format = '%2$s%1$s'.$currency;
                break;
            case 'left_space':
                $format = $currency.'%1$s&nbsp;%2$s';
                break;
            case 'right_space':
                $format = '%2$s&nbsp;%1$s'.$currency;
                break;
        }
    }
    return $format;
}
add_action('woocommerce_price_format', 'addPriceSuffix', 1, 2);
//End function for add currency prefix on left side

//Start function to removed coupon code when cart empty
add_action("woocommerce_cart_loaded_from_session", "remove_coupons_on_empty_cart");
function remove_coupons_on_empty_cart($cart)
{

    if (empty($cart->cart_contents) && !empty($cart->get_applied_coupons())) :
        $cart->remove_coupons();
    endif;
}
//End function to removed coupon code when cart empty

//Start function to add secondary menu for product single page
function register_secondary_menu()
{
    
    register_nav_menu('argo-menu', __('Argo Secondary Menu'));
    register_nav_menu('argo2-menu', __('Argo 2 Secondary Menu'));
    register_nav_menu('air2-menu', __('Air II Secondary Menu'));
    register_nav_menu('air-menu', __('Air Secondary Menu'));
    register_nav_menu('solo2-menu', __('Solo II Secondary Menu'));
    register_nav_menu('solo-menu', __('Solo Secondary Menu'));
    register_nav_menu('extreme-q-menu', __('Extreme Q Secondary Menu'));
    register_nav_menu('home-away-menu', __('Home & Away Secondary Menu'));
    register_nav_menu('xq2-menu', __('XQ2 Secondary Menu'));
    register_nav_menu('airmax-menu', __('Air max Secondary Menu'));
    register_nav_menu('v-tower-menu', __('V-Tower Secondary Menu'));
    register_nav_menu('solo-limited-edition-menu', __('Solo Limited Edition Secondary Menu'));
    register_nav_menu('extreme-q-limited-edition-menu', __('Extreme-q Limited Edition Secondary Menu'));
}
add_action('init', 'register_secondary_menu');
//End function to add secondary menu for product single page

// Display cart item sub total price
add_filter('woocommerce_cart_item_subtotal', 'display_discounted_price', 10, 2);
function display_discounted_price($values, $item)
{
    if (!isset($item["bundled_by"])) {
        return wc_price($item[ 'line_total' ]);
    }
}
// Display cart item sub total price

//Start function for add payment method to admin order
add_action('woocommerce_email_after_order_table', 'add_payment_method_to_admin_new_order', 15, 2);
function add_payment_method_to_admin_new_order($order, $is_admin_email)
{
    if ($order->get_used_coupons()) {
        $coupons_count = count($order->get_used_coupons());
        $i = 1;
        $coupons_list = '';
        foreach ($order->get_used_coupons() as $coupon) {
            $coupons_list .=  $coupon;
            if ($i < $coupons_count) {
                $coupons_list .= ', ';
            }
            $i++;
        }
        echo '<p></p>';
        echo '<p><strong>Coupon(s) used (' . $coupons_count . ') :</strong> ' . $coupons_list . '</p>';
    } // endif get_used_coupons
}
//End function for add payment method to admin order

//Start function for save product basic cost
function general_woo_add_custom_variation_fields()
{
    global $post;
    echo '<div class="options_group form-row form-row-full">';
    woocommerce_wp_text_input(
        array(
            'id'                => '_pro_basic_price',
            'label'             => __('Cost', 'woocommerce') . ' (' . get_woocommerce_currency_symbol() . ')',
            'placeholder'       => '',
            'desc_tip'          => true,
            'type'              => 'number',
            'value'             => get_post_meta($post->ID, '_pro_basic_price', true),
            'custom_attributes' => array('step' => 'any','min' => '0')
        )
    );
    woocommerce_wp_text_input(
        array(
            'id'                => '_basic_price',
            'label'             => __('', 'woocommerce') . '',
            'placeholder'       => '',
            'desc_tip'          => true,
            'type'              => 'hidden',
            'value'             => get_post_meta($post->ID, '_basic_price', true),
            'custom_attributes' => array('step' => 'any','min' => '0')
        )
    );
    echo '</div>';

    //Slider shortcode
    $options[''] = __('Select a value', 'woocommerce'); // default value
    $value = get_post_meta($post->ID, '_select_menu', true);
    if (empty($value)) {
        $value = '';
    }
    $menus = get_registered_nav_menus();
    foreach ($menus as $key => $term) {
        $options[$key] = $term;
    }

    echo '<div class="options_group form-row form-row-full">';
        //Buy Box
        woocommerce_wp_checkbox(
            array(
                'id'            => '_enable_buy_box',
                'class'         => 'enable_buy_box',
                'label'         => __('Buy Box', 'woocommerce'),
                'description'   => __('Check this box if you want to enable buy box on this page', 'woocommerce'),
            )
        );
        //Secondary menu
        woocommerce_wp_checkbox(
            array(
                'id'            => '_enable_secondary_menu',
                'class'         => 'enable_secondary_menu',
                'label'         => __('Second Navigation', 'woocommerce'),
                'description'   => __('Check this box if you want to enable 2nd navigation bar on this page', 'woocommerce'),
            )
        );
        woocommerce_wp_select(
            array(
                'id'      => '_select_menu',
                'label'   => __('Second navigation menu', 'woocommerce'),
                'options' =>  $options, //this is where I am having trouble
                'value'   => $value,
            )
        );
        //Slider option
        woocommerce_wp_checkbox(
            array(
                'id'            => '_enable_banner_slider',
                'class'         => 'product_page_slider',
                'label'         => __('Hero image setting', 'woocommerce'),
                'description'   => __('Check this box if you want to enable hero image on this page!', 'woocommerce'),
            )
        );
        woocommerce_wp_text_input(
            array(
                'id'                => '_banner_slider_shortcode',
                'label'             => __('Hero image/slider shortcode (Desktop)', 'woocommerce'),
                'placeholder'       => '',
                'desc_tip'          => true,
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_banner_slider_shortcode', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        
    echo '</div>';
    echo '<div class="options_group form-row form-row-full">';
        // Show hide product main section
        woocommerce_wp_checkbox(
            array(
                'id'            => '_enable_product_main_section',
                'class'          => 'enable_product_main_section',
                'label'         => __('Display Product Main Section', 'woocommerce'),
                'description'   => __('Check this box if you want to display product main section on this page', 'woocommerce'),
                //'value'         => get_post_meta( $post->ID, '_enable_secondary_menu', true ),
            )
        );
        // Product Video section
        woocommerce_wp_text_input(
            array(
                'id'          => '_product_video_url',
                'label' => __('Add Video URL', 'woocommerce'),
                'placeholder' => 'https://vimeo.com/720727483',
                'desc_tip'    => true,
                'type'        => 'text',
                'value' => get_post_meta($post->ID, '_product_video_url', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        
        // Model Header Icons
        woocommerce_wp_text_input(
            array(
                'id'          => '_model_header_icon',
                'label' => __("Model Header Icons", 'woocommerce'),
                'placeholder' => '',
                'description'   => __('Upload the image in the "Media" tab and copy/paste the URL here.', 'woocommerce'),
                'type'        => 'text',
                'value' => get_post_meta($post->ID, '_model_header_icon', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );

        // What's Included Image
        woocommerce_wp_text_input(
            array(
                'id'                => '_simple_new_arrival_img',
                'label'             => __("What's Included Image", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Upload the image in the "Media" tab and copy/paste the URL here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_simple_new_arrival_img', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );

        // Desktop Top Banner Image
        woocommerce_wp_text_input(
            array(
                'id'                => '_desktop_top_banner_img',
                'label'             => __("Desktop Banner Top Image", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Upload the image in the "Media" tab and copy/paste the URL here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_desktop_top_banner_img', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );

        // Mobile Top Banner Image
        woocommerce_wp_text_input(
            array(
                'id'                => '_mobile_top_banner_img',
                'label'             => __("Mobile Banner Top Image", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Upload the image in the "Media" tab and copy/paste the URL here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_mobile_top_banner_img', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        // Accessories Btn title
        woocommerce_wp_text_input(
            array(
                'id'                => '_accessories_btn_title',
                'label'             => __("Accessories Btn title", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert the title here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_accessories_btn_title', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        // Accessories Btn URL
        woocommerce_wp_text_input(
            array(
                'id'                => '_accessories_btn_url',
                'label'             => __("Accessories Btn URL", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert Accessories page URL here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_accessories_btn_url', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
         // Support link title
         woocommerce_wp_text_input(
            array(
                'id'                => '_support_link_title',
                'label'             => __("Support Link Title", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert Support page title here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_support_link_title', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        // Support link URL
        woocommerce_wp_text_input(
            array(
                'id'                => '_support_link_url',
                'label'             => __("Support Link URL", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert Support page URL here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_support_link_url', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );
        // Remove add to cart button on product single page
        woocommerce_wp_checkbox(
            array(
                'id'            => '_remove_add_to_cart_button',
                'class'          => 'remove_add_to_cart_button',
                'label'         => __('Remove add to cart button', 'woocommerce'),
                'description'   => __('Check to remove the add to cart button on the product single page', 'woocommerce'),
            )
        );

        // Product Single page top notice text
        woocommerce_wp_text_input(
            array(
                'id'          => '_deals_notice_small',
                'label'       => __('Top Banner Small Text', 'woocommerce'),
                'placeholder' => __('Enter Yellow Banner Small Text', 'woocommerce'),
                'description' => __('You can insert yellow banner smalltext here content in this field.', 'woocommerce'),
                'desc_tip'    => true,
            )
        );
        /*woocommerce_wp_text_input(
            array(
                'id'                => '_deals_notice_small',
                'label'             => __("Top Banner Small Text", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert notice here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_deals_notice_small', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );*/

         woocommerce_wp_text_input(
            array(
                'id'                => '_deals_notice',
                'label'             => __("Top Banner Large Text", 'woocommerce'),
                'placeholder'       => '',
                'description'       => __('Insert notice here.', 'woocommerce'),
                'type'              => 'text',
                'value'             => get_post_meta($post->ID, '_deals_notice', true),
                'custom_attributes' => array('step' => 'any','min' => '0')
            )
        );

    echo '</div>';
}
add_action('woocommerce_product_options_general_product_data', 'general_woo_add_custom_variation_fields', 10, 3);

add_action('woocommerce_process_product_meta', 'save_custom_shipping_option_to_products');
function save_custom_shipping_option_to_products($post_id)
{

    $_pro_basic_price = $_POST['_pro_basic_price'];
    if (isset($_pro_basic_price)) {
        update_post_meta($post_id, '_pro_basic_price', esc_attr($_pro_basic_price));
    }

    //
    $_enable_buy_box = ( isset($_POST['_enable_buy_box']) && !empty($_POST['_enable_buy_box']) ) ? 'yes': '';
    if (isset($_enable_buy_box)) {
        update_post_meta($post_id, '_enable_buy_box', esc_attr($_enable_buy_box));
    }
    $_enable_secondary_menu = ( isset($_POST['_enable_secondary_menu']) && !empty($_POST['_enable_secondary_menu']) ) ? 'yes': '';
    if (isset($_enable_secondary_menu)) {
        update_post_meta($post_id, '_enable_secondary_menu', esc_attr($_enable_secondary_menu));
    }
    $_select_menu = $_POST['_select_menu'];
    if (isset($_select_menu)) {
        update_post_meta($post_id, '_select_menu', esc_attr($_select_menu));
    }
    $_enable_banner_slider = ( isset($_POST['_enable_banner_slider']) && !empty($_POST['_enable_banner_slider']) ) ? 'yes': '';
    if (isset($_enable_banner_slider)) {
        update_post_meta($post_id, '_enable_banner_slider', esc_attr($_enable_banner_slider));
    }
    $_banner_slider_shortcode = $_POST['_banner_slider_shortcode'];
    if (isset($_banner_slider_shortcode)) {
        update_post_meta($post_id, '_banner_slider_shortcode', esc_attr($_banner_slider_shortcode));
    }
    $_enable_product_main_section = ( isset($_POST['_enable_product_main_section']) && !empty($_POST['_enable_product_main_section']) ) ? 'yes': '';
    if (isset($_enable_product_main_section)) {
        update_post_meta($post_id, '_enable_product_main_section', esc_attr($_enable_product_main_section));
    }
    $_product_video_url = $_POST['_product_video_url'];
    if (isset($_product_video_url)) {
        update_post_meta($post_id, '_product_video_url', esc_attr($_product_video_url));
    }

    $_model_header_icon = $_POST['_model_header_icon'];
    if (isset($_model_header_icon)) {
        update_post_meta($post_id, '_model_header_icon', esc_attr($_model_header_icon));
    }

    $_simple_new_arrival_img = $_POST['_simple_new_arrival_img'];
    if (isset($_simple_new_arrival_img)) {
        update_post_meta($post_id, '_simple_new_arrival_img', esc_attr($_simple_new_arrival_img));
    }
    // Save Desktop Top Banner Image
    $_desktop_top_banner_img = $_POST['_desktop_top_banner_img'];
    if (isset($_desktop_top_banner_img)) {
        update_post_meta($post_id, '_desktop_top_banner_img', esc_attr($_desktop_top_banner_img));
    }
    // Save Mobile Top Banner Image
    $_mobile_top_banner_img = $_POST['_mobile_top_banner_img'];
    if (isset($_mobile_top_banner_img)) {
        update_post_meta($post_id, '_mobile_top_banner_img', esc_attr($_mobile_top_banner_img));
    }
     // Save Accessories Title
     $_accessories_btn_title = $_POST['_accessories_btn_title'];
     if (isset($_accessories_btn_title)) {
         update_post_meta($post_id, '_accessories_btn_title', esc_attr($_accessories_btn_title));
     }
     // Save accessories btn url
     $_accessories_btn_url = $_POST['_accessories_btn_url'];
     if (isset($_accessories_btn_url)) {
         update_post_meta($post_id, '_accessories_btn_url', esc_attr($_accessories_btn_url));
     }
     // Save Accessories Title
    $_support_link_title = $_POST['_support_link_title'];
    if (isset($_support_link_title)) {
        update_post_meta($post_id, '_support_link_title', esc_attr($_support_link_title));
    }
    // Save Accessories Title
    $_support_link_url = $_POST['_support_link_url'];
    if (isset($_support_link_url)) {
        update_post_meta($post_id, '_support_link_url', esc_attr($_support_link_url));
    }
     // Save Single page notice text
     $_deals_notice_small = $_POST['_deals_notice_small'];
    if (isset($_deals_notice_small)) {
        //update_post_meta($post_id, '_deals_notice_small', esc_attr($_deals_notice_small));
        update_post_meta($post_id, '_deals_notice_small', wp_kses_post($_deals_notice_small));
    }

    $_deals_notice = $_POST['_deals_notice'];
    if (isset($_deals_notice)) {
        update_post_meta($post_id, '_deals_notice', esc_attr($_deals_notice));
    }
    // Remove add to cart button on product single page
    $_remove_add_to_cart_button = ( isset($_POST['_remove_add_to_cart_button']) && !empty($_POST['_remove_add_to_cart_button']) ) ? 'yes': '';
    if (isset($_remove_add_to_cart_button)) {
        update_post_meta($post_id, '_remove_add_to_cart_button', esc_attr($_remove_add_to_cart_button));
    }
}
//End function for save product basic cost

// new vaporizer page design - variotion wise 360 image and whats new image - START
add_action( 'woocommerce_variation_options_pricing', 'woocommerce_360_image_whats_included', 10, 3 );
function woocommerce_360_image_whats_included( $loop, $variation_data, $variation ) {
    
    echo '<div class="options_group form-row form-row-full">';
    // 360 Image Folder path
    woocommerce_wp_text_input(
        array(
            'id'                => '_360_img_folder_path[' . $loop . ']',
            'label'             => __('360 Image Folder path', 'woocommerce'),
            'description'       => __(site_url('/').'wp-content/themes/theme name/images/360 folder name','woocommerce'),
            'type'              => 'text',
            'value'             => get_post_meta($variation->ID, '_360_img_folder_path', true),
            'custom_attributes' => array('step' => 'any','min' => '0')
        )
    );

    // 360 Start Index Image Name
    woocommerce_wp_text_input(
        array(
            'id'                => '_360_start_image_name[' . $loop . ']',
            'label'             => __('360 Start Index Image Name', 'woocommerce'),
            'placeholder'       => '',
            'description'       => __('If start image name (Air-MAX-360-Rot_RevA_0.png) then you have to add Air-MAX-360-Rot_RevA0{index}.png', 'woocommerce'),
            'type'              => 'text',
            'value'             => get_post_meta($variation->ID, '_360_start_image_name', true),
            'custom_attributes' => array('step' => 'any','min' => '0')
        )
    );

    // 360 total image count
    woocommerce_wp_text_input(
        array(
            'id'                => '_360_total_image[' . $loop . ']',
            'label'             => __('360 Image Count', 'woocommerce'),
            'placeholder'       => '',
            'description'       => __('360 total image count', 'woocommerce'),
            'type'              => 'text',
            'value'             => get_post_meta($variation->ID, '_360_total_image', true)
        )
    );

    // What's Included Image
    woocommerce_wp_text_input(
        array(
            'id'                => '_new_arrival_img[' . $loop . ']',
            'label'             => __("What's Included Image", 'woocommerce'),
            'placeholder'       => '',
            'description'       => __('Upload the image in the "Media" tab and copy/paste the URL here.', 'woocommerce'),
            'type'              => 'text',
            'value'             => get_post_meta($variation->ID, '_new_arrival_img', true),
            'custom_attributes' => array('step' => 'any','min' => '0')
        )
    );
    echo '</div>';
    
}

// Save Variation Settings
add_action( 'woocommerce_save_product_variation', 'woocommerce_360_image_whats_included_save', 10, 2 );

function woocommerce_360_image_whats_included_save( $variation_id, $i ) {

    $_360_img_folder_path = $_POST['_360_img_folder_path'][ $i ];
    if (isset($_360_img_folder_path)) {
        update_post_meta($variation_id, '_360_img_folder_path', wp_kses_post($_360_img_folder_path));
    }

    $_360_start_image_name = $_POST['_360_start_image_name'][ $i ];
    if (isset($_360_start_image_name)) {
        update_post_meta($variation_id, '_360_start_image_name', wp_kses_post($_360_start_image_name));
    }

    $_360_total_image = $_POST['_360_total_image'][ $i ];
    if (isset($_360_total_image)) {
        update_post_meta($variation_id, '_360_total_image', wp_kses_post($_360_total_image));
    }

    $_new_arrival_img = $_POST['_new_arrival_img'][ $i ];
    if (isset($_new_arrival_img)) {
        update_post_meta($variation_id, '_new_arrival_img', esc_attr($_new_arrival_img));
    }

}

add_filter( 'woocommerce_available_variation', 'woocommerce_360_image_whats_included_variation_data' );
 
function woocommerce_360_image_whats_included_variation_data( $variations ) {
   $variations['_360_img_folder_path']  = get_post_meta( $variations[ 'variation_id' ], '_360_img_folder_path', true ) ;
   $variations['_360_start_image_name'] = get_post_meta( $variations[ 'variation_id' ], '_360_start_image_name', true ) ;
   $variations['_360_total_image'] = get_post_meta( $variations[ 'variation_id' ], '_360_total_image', true ) ;
   $variations['_new_arrival_img']      = get_post_meta( $variations[ 'variation_id' ], '_new_arrival_img', true ) ;
   return $variations;
}

// new vaporizer page design - variotion wise 360 image and whats new image - END

//Save meta field when order place
add_action('woocommerce_checkout_create_order_line_item', 'save_file_type_as_order_item_meta', 20, 4);
function save_file_type_as_order_item_meta($item, $cart_item_key, $values, $order)
{
    if ($values['data']->product_type == 'bundle') {//If Bundle Products
        $item_id = $values['data']->id;
        $product = wc_get_product($item_id);
        $price = $product->get_price();
        $_cost_basic_price = get_post_meta($item_id, '_pro_basic_price', true);
        if ($_cost_basic_price > 0) {
            $_qty = $values['quantity'];
            $item->update_meta_data('_cost_basic_price', $_cost_basic_price); // Save as order item (visble on admin only)
            $_basic_price = $price - $_cost_basic_price;
            $item->update_meta_data('_basic_price', ($_basic_price*$_qty));
        }
    } else {//If normal products
        $itemArr = array('425182','494350','425128','494338','425099','356236','356191');
        $item_id = $values['product_id'];
        $product = wc_get_product($item_id);
        $price = $product->get_price();
        $price_html = strip_tags($product->get_price_html());
        if ($price_html) {
            $prices = explode(' ', $price_html);
            if (isset($prices[1])) {
                $sale_price = explode(";", $prices[1]);
                $price = $sale_price[1];
            }
        }
        if ($price == 0) {
            $price = $values['data']->price;
        }

        /*$_cost_basic_price = get_post_meta($item_id, '_pro_basic_price', true);
        if ($_cost_basic_price > 0 && !in_array($item_id, $itemArr)) {
            $_qty = $values['quantity'];
            $item->update_meta_data('_cost_basic_price', $_cost_basic_price); // Save as order item (visble on admin only)
            $_basic_price = $price - $_cost_basic_price;
            $item->update_meta_data('_basic_price', ($_basic_price*$_qty));
        } else {
            $item->update_meta_data('_cost_basic_price', 0);
            $item->update_meta_data('_basic_price', 0);
        }*/
        $_cost_basic_price = (float) get_post_meta($item_id, '_pro_basic_price', true);
        $price = (float) $price; // Ensure it's numeric

        if ($_cost_basic_price > 0 && !in_array($item_id, $itemArr)) {
            $_qty = (int) $values['quantity'];
            $item->update_meta_data('_cost_basic_price', $_cost_basic_price); // Save as order item (visible in admin only)
            $_basic_price = $price - $_cost_basic_price;
            $item->update_meta_data('_basic_price', ($_basic_price * $_qty));
        } else {
            $item->update_meta_data('_cost_basic_price', 0);
            $item->update_meta_data('_basic_price', 0);
        }

    }
}
//Save meta field when order place

//Hide meta fields from item
function custom_woocommerce_hidden_order_itemmeta($arr)
{
    $arr[] = '_cost_basic_price';
    $arr[] = '_basic_price';
    return $arr;
}
add_filter('woocommerce_hidden_order_itemmeta', 'custom_woocommerce_hidden_order_itemmeta', 10, 1);

//Function for remove cart item link
add_filter('woocommerce_cart_item_permalink', '__return_null');

function hook_css()
{
    $site_id = get_current_blog_id();
    if($site_id ==1 ){
        echo "<!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-T8Z825H');</script>
        <!-- End Google Tag Manager -->";
    }

    if ($_SERVER['HTTP_HOST']=='arizer.ca') {
        $page_url = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        echo '<link rel="canonical" href="'.$page_url.'" />';
    } else {
        $page_url = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        echo '<link rel="canonical" href="'.$page_url.'" />';
    }
    
    $args = array(
        'post_type'         =>'shop_order',
        'posts_per_page'    =>1,
        'orderby'           =>'ID',
        'orderby'           =>'DESC'
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        //CWS edit for add tracking code on header
        if (is_checkout() && !empty(is_wc_endpoint_url('order-received'))) {
            $get_last_order_id = $query->posts[0]->ID;
            if ($get_last_order_id > 0) {
                $order = wc_get_order($get_last_order_id);
                $order_details = $order->get_data();
                ?>
                    <script type="text/javascript">
                      var cntrData = {
                            'cntr_transactionId':'<?php echo $get_last_order_id?>',
                            'cntr_revenue':'<?php echo $order_details["total"]?>'
                            };
                    </script>
                    <script rel="preload" src="https://js.b1js.com/tagcontainer.js?id=5fa73e65db3a4a3f9d4d769f33b0385e&type=0&onload=false&order_id=<?php echo $get_last_order_id?>&value=<?php echo $order_details["total"]?>" as="script"></script>
                <?php
            }
        } 
    }
    if (is_store_notice_showing()) {
        $notice = get_option('woocommerce_demo_store_notice');
        if (empty($notice)) {
            $notice = __('This is a demo store for testing purposes &mdash; no orders shall be fulfilled.', 'woocommerce');
        }
        $notice_id = md5($notice);
        add_filter('woocommerce_demo_store', '__return_null');
        echo apply_filters('woocommerce_demo_store1', '<p class="woocommerce-store-notice demo_store" data-notice-id="' . esc_attr($notice_id) . '" style="display:none;">' . wp_kses_post($notice) . ' <a href="#" class="woocommerce-store-notice__dismiss-link">' . esc_html__('Dismiss', 'woocommerce') . '</a></p>', $notice); // WPCS: XSS ok.
    }
    echo '<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600&display=swap" rel="stylesheet">';
    
    if($site_id == 1){
        echo '<script src="https://stream.aidemsrv.com/lib/stream.js"
        data-key="clxsp1tq6001a0alb5aip7em2"
        data-init-only="false"
        defer></script>
        <script>window.aidemstream = window.aidemstream || (function(){(window.aidemstreamQ = window.aidemstreamQ || []).push(arguments);})</script>';
        
        echo '<script>
        (function() {
            var el = document.createElement("script");
            el.setAttribute("src", "https://stream.aidemsrv.com/lib/stream.js");
            el.setAttribute("data-key", clxsp1tq6001a0alb5aip7em2);
            el.setAttribute("data-init-only", "false");
            el.setAttribute("defer", "");
            document.body.appendChild(el);
        })();
        </script>
        <script>window.aidemstream = window.aidemstream || (function(){(window.aidemstreamQ = window.aidemstreamQ || []).push(arguments);})</script>';
        if ( is_front_page() ) {
            echo '<!-- START OBD ANALYTICS EMBED CODE -->
            <script src="https://api.fouanalytics.com/api/init-4794jqeee9wpcly9effj.js" data-cfasync="false" async></script>
            <!--<noscript><img src="https://api.fouanalytics.com/api/noscript-4794jqeee9wpcly9effj.gif"></noscript>-->
            <!-- END OBD ANALYTICS EMBED CODE -->';
        }
       
    
    }   
    //echo '<script nowprocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="6d52ef23-a88a-4c52-893f-7be4d65fba28" src="data:text/javascript;base64,dmFyIHNjcmlwdCA9IGRvY3VtZW50LmNyZWF0ZUVsZW1lbnQoInNjcmlwdCIpO3NjcmlwdC5zZXRBdHRyaWJ1dGUoIm5vd3Byb2NrZXQiLCAiIik7c2NyaXB0LnNldEF0dHJpYnV0ZSgibml0cm8tZXhjbHVkZSIsICIiKTtzY3JpcHQuc3JjID0gImh0dHBzOi8vZGFzaGJvYXJkLnNlYXJjaGF0bGFzLmNvbS9zY3JpcHRzL2R5bmFtaWNfb3B0aW1pemF0aW9uLmpzIjtzY3JpcHQuZGF0YXNldC51dWlkID0gIjZkNTJlZjIzLWE4OGEtNGM1Mi04OTNmLTdiZTRkNjVmYmEyOCI7c2NyaXB0LmlkID0gInNhLWR5bmFtaWMtb3B0aW1pemF0aW9uLWxvYWRlciI7ZG9jdW1lbnQuaGVhZC5hcHBlbmRDaGlsZChzY3JpcHQpOw=="></script>';
    
}
add_action('wp_head', 'hook_css', 9);
//add_filter("gform_field_value_timestamp", "gwiz_populate_timestamp");
function gwiz_populate_timestamp($value)
{
    global $wpdb;
    $site_id = get_current_blog_id();
    $time = time();
    if ($site_id==2) {
        $last_id = $wpdb->get_var('SELECT id FROM ' . $wpdb->prefix . '2_gf_entry' . ' ORDER BY id DESC LIMIT 1');
    } else {
        $last_id = $wpdb->get_var('SELECT id FROM ' . $wpdb->prefix . 'gf_entry' . ' ORDER BY id DESC LIMIT 1');
    }
    $last_id = $last_id+1;
    return $site_id.$last_id.substr($time, -4);
 //return rand(10000,99999);
}

add_filter('woocommerce_cart_needs_shipping_address', '__return_true');
function change_view_cart_link($params, $handle)
{
    switch ($handle) {
        case 'wc-add-to-cart':
            $params['cart_url'] = "JAVASCRIPT:;";
            break;
    }
    return $params;
}
add_filter('woocommerce_get_script_data', 'change_view_cart_link', 10, 2);

//Start function for hide WC report for shop manager role
function wooninja_remove_items()
{
    $remove = array( 'wc-reports' );
    $author = wp_get_current_user();
    if (isset($author->roles[0])) {
        if ($author->roles[0] == 'shop_manager') {
            foreach ($remove as $submenu_slug) {
                remove_submenu_page('woocommerce', $submenu_slug);
            }
        }
    }
}
add_action('admin_menu', 'wooninja_remove_items', 99, 0);

/*Start function for shop manager can't access WC dashboard and its redirect to order page*/
function ace_block_wp_admin()
{
    $author = wp_get_current_user();
    if (is_admin()) {
        if (isset($author->roles[0])) {
            if ($author->roles[0] == 'shop_manager' && ( isset($_GET['page']) && $_GET['page']=='wc-admin' )) {
                wp_safe_redirect(admin_url('edit.php?post_type=shop_order'));
                exit;
            }
        }
        $role = get_role('shop_manager');
        $role->add_cap('manage_options');
    }
}
add_action('admin_init', 'ace_block_wp_admin');

// fetch user details from order on pay for order page
add_action('wp_ajax_get_user_details_for_order', 'callback_get_user_details_for_order');
add_action('wp_ajax_nopriv_get_user_details_for_order', 'callback_get_user_details_for_order');
function callback_get_user_details_for_order()
{
    $order = wc_get_order($_POST['order_id']);
    if ($order) {
        $s = array(
            'billing_first_name'    => $order->get_billing_first_name(),
            'billing_last_name'     => $order->get_billing_last_name(),
            'billing_company'       => $order->get_billing_company(),
            'billing_address_1'     => $order->get_billing_address_1(),
            'billing_address_2'     => $order->get_billing_address_2(),
            'billing_city'          => $order->get_billing_city(),
            'billing_state'         => $order->get_billing_state(),
            'billing_postcode'      => $order->get_billing_postcode(),
            'billing_country'       => $order->get_billing_country(),
            'billing_email'         => $order->get_billing_email(),
            'billing_phone'         => $order->get_billing_phone(),
            'billing_birth_date'    => $order->get_meta('_date_of_birth'),
            'shipping_first_name'   => $order->get_shipping_first_name(),
            'shipping_last_name'    => $order->get_shipping_last_name(),
            'shipping_company'      => $order->get_shipping_company(),
            'shipping_address_1'    => $order->get_shipping_address_1(),
            'shipping_address_2'    => $order->get_shipping_address_2(),
            'shipping_city'         => $order->get_shipping_city(),
            'shipping_state'        => $order->get_shipping_state(),
            'shipping_postcode'     => $order->get_shipping_postcode(),
            'shipping_country'      => $order->get_shipping_country(),
        );
    }
    echo json_encode($s);
    die;
}

/*
* Remove /product/ or /shop/ ... support %product_cat%
*/
function devvn_remove_slug($post_link, $post)
{
    if (!in_array(get_post_type($post), array( 'product' )) || 'publish' != $post->post_status) {
        return $post_link;
    }
    if ('product' == $post->post_type) {
        $post_link = str_replace('/product/', '/', $post_link);
    } else {
        $post_link = str_replace('/' . $post->post_type . '/', '/', $post_link);
    }
    return $post_link;
}
add_filter('post_type_link', 'devvn_remove_slug', 10, 2);

function devvn_woo_product_rewrite_rules($flash = false)
{
    global $wp_post_types, $wpdb;
    $siteLink = esc_url(home_url('/'));
    foreach ($wp_post_types as $type => $custom_post) {
        if ($type == 'product') {
            if ($custom_post->_builtin == false) {
                $querystr = "SELECT {$wpdb->posts}.post_name, {$wpdb->posts}.ID
                            FROM {$wpdb->posts} 
                            WHERE {$wpdb->posts}.post_status = 'publish'
                            AND {$wpdb->posts}.post_type = '{$type}'";
                $posts = $wpdb->get_results($querystr, OBJECT);
                foreach ($posts as $post) {
                    $current_slug = get_permalink($post->ID);
                    $base_product = str_replace($siteLink, '', $current_slug);
                    add_rewrite_rule($base_product.'?$', "index.php?{$custom_post->query_var}={$post->post_name}", 'top');
                }
            }
        }
    }
    if ($flash == true) {
        flush_rewrite_rules(false);
    }
}
add_action('init', 'devvn_woo_product_rewrite_rules');
/*
* End Remove /product/ or /shop/ ... support %product_cat%
*/

/*Function for remove yoast plugin default Canonical tag*/
add_filter('wpseo_canonical', '__return_false');

add_filter( 'woocommerce_email_headers', 'change_reply_to_email_address', 10, 4 );
function change_reply_to_email_address( $header, $email_id, $order, $email ) {
    if ($email_id == 'new_order' || $email_id == 'failed_order') {
        $reply_to_email = 'service@arizer.com';
        $header = "Reply-to: Arizer <$reply_to_email>\r\n";
    }
      return $header;
}

add_action('woocommerce_email_header', 'email_header_before', 1, 2);
function email_header_before($email_heading, $email)
{
    $GLOBALS['email'] = $email;
}
add_filter('elementor/frontend/print_google_fonts', '__return_false');

//Function for stop autoupdate core, plugin and theme
add_filter('auto_update_core', '__return_false');
add_filter('auto_update_theme', '__return_false');
add_filter('auto_update_plugin', '__return_false');

//Add prefix before Order number
add_filter('woocommerce_order_number', 'change_woocommerce_order_number');
function change_woocommerce_order_number($order_id)
{
    if ($order_id > 20200000) {
        $site_id = get_current_blog_id();
        $prefix = 'US';
        if ($site_id==2) {
            $prefix = 'CA';
        } elseif ($site_id==5) {
            $prefix = 'INT';
        } elseif ($site_id==8) {
            $prefix = '';
        } elseif ($site_id==9) {
            $prefix = 'UK';
        }
        $order_id = $prefix . $order_id;
    }
    return $order_id;
}

add_action('woocommerce_cancelled_order', 'my_page_template_redirect');
function my_page_template_redirect()
{
    if (isset($_GET['cancel_order'])) {
        wp_redirect(home_url('/cancel-order/'));
        die;
    }
}

add_filter('woocommerce_registration_error_email_exists', 'wc_change_email_text', 999);
function wc_change_email_text()
{
    return 'An account is already registered with your email address. Please log in.';
}

function add_coupon_revenue_dropdown_checkbox()
{
    woocommerce_wp_checkbox(array( 'id' => 'include_discount_price', 'label' => __('Apply Coupon', 'woocommerce'), 'description' => sprintf(__('Enable to apply forcefully', 'woocommerce')) ));
}
add_action('woocommerce_coupon_options', 'add_coupon_revenue_dropdown_checkbox', 10, 0);

function save_coupon_revenue_dropdown_checkbox($post_id)
{
    $include_discount_price = isset($_POST['include_discount_price']) ? 'yes' : 'no';
    //$include_discount_price = isset($_POST['include_discount_price']) ? 'yes' : 'yes';
    update_post_meta($post_id, 'include_discount_price', $include_discount_price);
}
add_action('woocommerce_coupon_options_save', 'save_coupon_revenue_dropdown_checkbox');

// Finale apply coupon code forcefully
add_action('woocommerce_before_calculate_totals', 'wcct_trigger_before_calculate_totals_cart', 9);

function wcct_trigger_before_calculate_totals_cart($cart)
{
    global $woocommerce,$totalwdotdiscount;
    if (is_admin() && ! defined('DOING_AJAX')) {
        return;
    }

    // Avoiding hook repetition (when using price calculations for example)
    if (did_action('woocommerce_before_calculate_totals') >= 2) {
        return;
    }

    $coupon_codes = $woocommerce->cart->applied_coupons;

    if ($coupon_codes) {
        foreach ($coupon_codes as $key => $coupon_code) {
            $c = new WC_Coupon($coupon_code);
            $coupon_amount = $c->get_amount();
            $coupon_discount_type = $c->get_discount_type();
            $coupon_id = $c->get_id();
            $include_dis = get_post_meta($coupon_id, 'include_discount_price', true);
        }
    } else {
        return;
    }

    $sale_in_cart = array();
    foreach ($cart->get_cart() as $cart_item) {
        $price1 = 0;
        
        $_product =  wc_get_product($cart_item['data']->get_id());
        $product2 =  wc_get_product($cart_item['product_id']);

        if ($include_dis == 'yes') {
            $price_html = strip_tags($_product->get_price_html());
            if ($price_html) {
                $prices = explode(' ', $price_html);
                if (isset($prices[1])) {
                    $sale_price = explode(";", $prices[1]);
                    $price1 = $sale_price[1];
                }
            }
        }

        $prodcut_cat_id=347; //CWS Edit for defing BOGO category id

        $bundle_pro_cat_id=379; //CWS Edit for defing special bundle category id
        
        $site_id = get_current_blog_id();
        if ($site_id==2) {
            $bundle_pro_cat_id=407;
        }
        $proCatArr = $product2->get_category_ids(); //CWS Edit for get product category ids
        // $proCatArr = $_product->get_category_ids(); //CWS Edit for get product category ids
        if ($_product->is_on_sale()) {
            $sale_price = $_product->get_sale_price();
            $regular_price = floatval($_product->get_regular_price());
            $price_diff = number_format(floatval($regular_price - $sale_price), 2);

            if ($coupon_discount_type == 'percent') { //@ discount type fixed percent
                $applied_coupon_discount = number_format(($regular_price * $coupon_amount)/100, 2); //@price discount
                if ($include_dis == 'yes' && ! in_array($bundle_pro_cat_id, $proCatArr)) {
                    if ($price1) {
                        $cart_item['data']->set_price($price1);
                    } else {
                        $cart_item['data']->set_price($regular_price);
                    }
                } else {
                    if (($price_diff > $applied_coupon_discount || $price_diff == $applied_coupon_discount) || in_array($bundle_pro_cat_id, $proCatArr)) { //CWS Edit for ignore BOGO category products from coupon calculation
                        if (in_array($bundle_pro_cat_id, $proCatArr)) {//CWS edit
                            if ($price_diff > $applied_coupon_discount || $price_diff == $applied_coupon_discount) {
                            } else {
                                if (!isset($cart_item["bundled_by"])) {
                                    $cart_item['data']->set_price($regular_price);
                                }
                            }
                        } else {
                            $cart_item['data']->set_price($sale_price);
                            $sale_in_cart[$cart_item['data']->get_id()] = $sale_price;
                        }
                    } else {
                        $cart_item['data']->set_price($regular_price);
                    }
                }
            } else {
                $cartotal = $woocommerce->cart->subtotal;
                $widout_discount = 0;
                if ($include_dis == 'yes') {
                    if ($price1) {
                        $cart_item['data']->set_price($price1);
                    }
                } elseif ($totalwdotdiscount) {
                    if ($totalwdotdiscount >= $coupon_amount) {
                        $cart_wid_discount = $totalwdotdiscount - $coupon_amount ;
                        if ($cart_wid_discount < $cartotal) {
                            $cart_item['data']->set_price($regular_price);
                        } else {
                            $cart_item['data']->set_price($sale_price);
                            $sale_in_cart[$cart_item['data']->get_id()] = $sale_price;
                        }
                    }
                }
            }
        }//@is sale
    }

    WC()->session->set('sale_in_cart', $sale_in_cart);
}

// Check finale with coupon code valid or not
add_filter('woocommerce_coupon_is_valid_for_product', 'set_coupon_validity_for_excluded_products_cart', 999, 4);

function set_coupon_validity_for_excluded_products_cart($valid, $product, $coupon, $values)
{
    global $woocommerce, $totalwdotdiscount;

    $product_cats = wp_get_post_terms($product->id, 'product_cat', array( "fields" => "ids" ));

    //echo $totalwdotdiscount;
    /*$empty = array();
    $sale_in_cart = WC()->session->get('sale_in_cart', $empty);*/
    $empty = array();
    $sale_in_cart = $empty;

    if ( function_exists( 'WC' ) && WC()->session ) {
        $sale_in_cart = WC()->session->get( 'sale_in_cart', $empty );
    }

    $product_id = $product->get_id();
    $coupon_discount_type = $coupon->get_discount_type();
    $coupon_amount = $coupon->get_amount();
    $coupon_id = $coupon->get_id();
    $include_dis = get_post_meta($coupon_id, 'include_discount_price', true);
    
    if (sizeof($coupon->exclude_product_categories) > 0) {
        if (sizeof(array_intersect($product_cats, $coupon->exclude_product_categories)) > 0) {
            return $valid = false;
        }
    }

    // Specific product ID's excluded from the discount
    if (sizeof($coupon->exclude_product_ids) > 0) {
        if (in_array($product->id, $coupon->exclude_product_ids) || ( isset($product->variation_id) && in_array($product->variation_id, $coupon->exclude_product_ids) ) || in_array($product->get_parent(), $coupon->exclude_product_ids)) {
            return  $valid = false;
        }
    }

    if ($product->is_on_sale() || $sale_in_cart[$product_id]) {
        if ($include_dis == 'yes') {
            $valid = true;
        } else {
            $sale_price = $product->get_sale_price() ? $product->get_sale_price() : $sale_in_cart[$product_id];
            $regular_price = $product->get_regular_price();
            $price_diff = floatval($regular_price - $sale_price);
            if ($coupon_discount_type == 'percent') {//@ discount type percent
                $applied_coupon_discount = ($regular_price * $coupon_amount)/100;//@price discount
                if (trim($price_diff) >= trim($applied_coupon_discount)) {
                    $valid = false;
                } else {
                    $valid = true;
                }
                return $valid;//@price diff
            } else {//@ discount type fixed amount
                $cartotal = $woocommerce->cart->subtotal;
                    $widout_discount = 0;
                if ($totalwdotdiscount) {
                    if ($totalwdotdiscount >= $coupon_amount) {
                        $cart_wid_discount = $totalwdotdiscount - $coupon_amount ;
                        return $valid = ($cart_wid_discount < $cartotal) ? true : false;
                    }
                }
            }
        }
    }
    // Exclude discount from the bellow id start
    if ( 20210513392 == $product->get_id() || 20210157995 == $product->get_id() || 20211040674 == $product->get_id() ) {
        $valid = false;
    }
    // Exclude discount from the bellow id End
    return $valid;
}


//Start function for enable / disable payment gateway on customer payment page.
add_filter('woocommerce_available_payment_gateways', 'bbloomer_payment_gateway_disable_country');
function bbloomer_payment_gateway_disable_country($available_gateways)
{
    global $order;
    if (is_admin()) {
        return $available_gateways;
    }
    $url_arr = explode('/', $_SERVER['REQUEST_URI']);
    if ($url_arr[1] == 'checkout' && $url_arr[2] == 'order-pay' && isset($_GET['key']) && isset($_GET['pay_for_order'])) {
        $order_id = intval($url_arr[3]);
        $payment_method = get_post_meta($order_id, '_payment_method', true);

        if ($payment_method!='') {
            $installed_payment_methods = WC()->payment_gateways->payment_gateways();
            foreach ($installed_payment_methods as $k => $v) {
                if ($payment_method != $k) {
                    unset($available_gateways[$k]);
                }
            }
        }
    }
    return $available_gateways;
}

//BOGO
add_action('woocommerce_cart_updated', 'custom_total_item_quantity_message');
function custom_total_item_quantity_message()
{
    $pro_id='';
    $main_id='';
    $idArr = array();
    wc_clear_notices();

    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $bogo_items = '';
        if (class_exists('BOGO_Plugin')) {
            $bogo_items = BOGO_Plugin::get_bogo_products($cart_item['product_id']);
        }
        if (!isset($cart_item['free-gift']) && !empty($bogo_items['products'])) {
            $pro_id = ( isset($cart_item['variation_id']) && !empty($cart_item['variation_id'])) ? $cart_item['variation_id'] : $cart_item['product_id'];
            $idArr[$cart_item['product_id']] = $pro_id;
        } else {
            if (isset($cart_item['parent_id'])) {
                if (isset($idArr[$cart_item['parent_id']])) {
                    unset($idArr[$cart_item['parent_id']]);
                }
            }
        }
    }

}

//add_filter('wc_add_to_cart_message', 'handler_function_name', 10, 2);
function handler_function_name($message, $product_id)
{
    //return "Claim free product <a href='".get_permalink( $product_id )."'>click here</a>";
    $bogo_items = '';
    if (class_exists('BOGO_Plugin')) {
        $bogo_items = BOGO_Plugin::get_bogo_products($product_id);
    }

    if (!empty($bogo_items['products'])) {
        return "Claim free product <a href='".get_permalink($product_id)."'>click here</a>";
    }
}//BOGO


add_filter('woocommerce_loop_add_to_cart_args', 'remove_rel', 10, 2);
function remove_rel($args, $product)
{
    unset($args['attributes']['rel']);
    return $args;
}

add_filter('wp_get_attachment_image_attributes', 'attachment_add_img_title', 10, 2);
function attachment_add_img_title($attr, $attachment = null)
{
    $image_alt = get_post_meta($attachment->ID, '_wp_attachment_image_alt', true);
    $attr['title'] = $image_alt;
    return $attr;
}

// Convert pro replacement
add_action('admin_init', 'register_arizer_settings');
function register_arizer_settings()
{
    register_setting('arizer-settings', 'arizer_setting');
}

// welcome popup start
add_action('admin_menu', 'welcome_custom_popup_page');
function welcome_custom_popup_page()
{
    add_menu_page('Welcome Popup', 'Welcome Popup', 'manage_options', 'welcome-custom-popup', 'welcome_custom_popup_callback');
}

function welcome_custom_popup_callback()
{
    $arizer_setting = get_option('arizer_setting'); ?>
    <div class="wrap">              
        <form method="POST" id="arizer-welcome-popup-data" action="options.php">
            <?php
                // This prints out all hidden setting fields
                settings_fields('arizer-settings');
            ?>
            <h2><?php echo __('Welcome Popup Message', 'arizer'); ?></h2>
            <table class="form-table cws-setting-box"> 
                <tbody>
                <tr>
                    <th scope="row" style="width: 275px">
                        <label>
                            <?php echo esc_html__('Show Popup Message:', 'arizer') ?>
                        </label>
                    </th>
                    <td>
                        <input type="checkbox" id="togBtn" value="1" <?php if($arizer_setting['ispopup_enable'] == 1){?>checked="checked" <?php }?> name="arizer_setting[ispopup_enable]">
                        <small class="description"><?php _e('When checked, the welcome message popup will be displayed..', 'svg-support' ); ?></small>
                    </td>
                </tr>
                <tr>
                    <th scope="row" style="width: 275px">
                        <label>
                            <?php echo esc_html__('Welcome Popup Message:', 'arizer') ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="arizer_setting[welcome_popup_message]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['welcome_popup_message']) && !empty($arizer_setting['welcome_popup_message']) ) ? $arizer_setting['welcome_popup_message'] : '' ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row" style="width: 275px">
                        <label>
                            <?php echo esc_html__('Enter Coupon Code:', 'arizer') ?>
                        </label>
                    </th>
                    <td>
                        <input type="text" name="arizer_setting[coupon_code]" style="width:45%" value="<?php echo ( isset($arizer_setting['coupon_code']) && !empty($arizer_setting['coupon_code']) ) ? $arizer_setting['coupon_code'] : '' ?>">
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="padding-left: 0">
                        <p class="submit"><input type="submit" class="button-primary margin_button" name="arizer_save" value="Save Settings" /></p>
                    </td>
                </tr>
                </tbody>
            </table>
            
            <?php
            if (isset($_GET['settings-updated']) == 'true') {
                echo '<div style="color: green; border: 1px solid; width: auto; display: inline-block; padding: 10px 120px; font-weight: 600;">Settings successfully saved.</div>';
            }
            ?>
        </form>
    </div>
    <?php
}

add_action('get_footer', 'add_welcomme_popup_styles');
function add_welcomme_popup_styles()
{
    $arizer_setting = get_option('arizer_setting');
    $site_id = get_current_blog_id();
    $set_popup = isset($_COOKIE['welcome_custom_popup_'.$site_id]) ? ' popup-hide' : '';
    if (isset($arizer_setting['ispopup_enable'])) {
        if (!is_page( '666094' )) { ?>
            <div class="welcome_coupon_wrapper popup-wrp<?php echo $set_popup?>" style="display:none;">
                <div class="welcome_popup-content-wrp">
                    <div class="popup-content-col">
                        <div class="popup-content">
                            <?php //echo "<span class='welcome_popup_logo'><img src='".esc_url( wp_get_attachment_url( get_theme_mod( 'custom_logo' ) ) )."'</span>";
                            echo "<span class='welcome_popup_logo'><img src='".get_stylesheet_directory_uri()."/images/Arizer_welcome_popup_Logo.png'</span>";
                            echo $arizer_setting['welcome_popup_message'];
                            ?>
                            <?php if($site_id == 1){  // .Com site
                                echo do_shortcode('[gravityform id="13" title="false" description="false" ajax="true"]');
                            } elseif($site_id == 2 || $site_id == 9){ // .CA and UK.COM site
                            echo do_shortcode('[gravityform id="6" title="false" description="false" ajax="true"]');
                            } elseif($site_id == 5) { // .NET site
                            echo do_shortcode('[gravityform id="7" title="false" description="false" ajax="true"]');
                            } elseif($site_id == 8) { // .EU site
                            echo do_shortcode('[gravityform id="8" title="false" description="false" ajax="true"]');
                            }?>
                            <p>By signing up, you agree to Arizer's <a href="/privacy-policy/">Privacy Policy</a> and <a href="/terms-of-use/">Terms of Service</a>.</p>
                        </div>
                    </div>
                </div>
                <div class="popup-close"><img src="<?php echo get_stylesheet_directory_uri() ?>/images/close1.png" width="40" height="40" alt="Close" title="Close" /></div>
            </div>
            <script>
            // welcome popup setting start
            jQuery(document).ready(function ($) {
                var userAgentMobile = /Android|iphone|ipod|ipad|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(window.navigator.userAgent);
                
                function agregarEvento(obj, evt, fn) {
                    if(obj.addEventListener) {
                        obj.addEventListener(evt, fn, false);
                    }else if(obj.attachEvent) {
                        obj.attachEvent("on" + evt, fn);
                    }else {
                        obj["on" + evt] = fn;
                    }
                }

                function removerEvento(obj, evt, fn) {
                    if( obj.removeEventListener ) {
                        obj.removeEventListener(evt, fn);
                    } else if( obj.detachEvent ) {
                        obj.detachEvent("on" + evt, fn);
                    } else {
                        obj["on" + evt] = null;
                    }
                }

                function onMouseOut(evt) {
                    if(evt.clientY < 10 && !evt.toElement && !evt.relatedTarget && evt.target.nodeName.toLowerCase() !== 'select' ) {
                        jQuery('.welcome_coupon_wrapper').fadeIn(500);
                        jQuery('.blankPopup').fadeIn("slow");
                        jQuery('body').addClass('popupfixbody');
                        removerEvento(document, "mouseout", onMouseOut);
                    }
                }

                var popup_val = jQuery.cookie('welcome_custom_popup_' + function_ajax.site_id);
                if (popup_val && popup_val == 'yes') {
                    jQuery('.welcome_coupon_wrapper').addClass('popup-hide');
                    jQuery('.popup-hide').hide();
                } else { 
                    setTimeout(function () {
                        if(!userAgentMobile) {
                            agregarEvento(document, 'mouseout', onMouseOut);
                        }
                    }, 2000);

                    if (userAgentMobile) {
                        jQuery(window).on("touchmove", function () {
                            var after_touch =  jQuery.cookie('welcome_custom_popup_' + function_ajax.site_id);
                            if(after_touch != "yes"){
                                setTimeout(function () {
                                    jQuery('.welcome_coupon_wrapper').fadeIn("slow");
                                    jQuery('.blankPopup').fadeIn("slow");
                                    jQuery('body').addClass('popupfixbody');
                                }, 1500);
                            }
                        });
                    }
                }

                jQuery('.popup-close').on('click', function (e) {
                    e.preventDefault();
                    $.cookie('welcome_custom_popup_' + function_ajax.site_id, 'yes', { expires: 30, path: '/' });
                    jQuery('.popup-wrp').addClass('popup-hide');
                    jQuery('.popup-hide').hide();
                    jQuery('.blankPopup').remove();
                    jQuery('body').removeClass('popupfixbody');
                });
                setTimeout(function () { jQuery(".popup-wrp").addClass("animate"); }, 3000);

                // copy coupon code
                jQuery('#copyButton').click(function(){
                    var contentToCopy = jQuery('#copyClipboard').val();
                    navigator.clipboard.writeText(contentToCopy).then(function() {
                        jQuery('#copyButton').html('Copied');
                        setTimeout(function () {
                            jQuery('#copyButton').html('Copy');
                        }, 3500);
                    }, function(err) {
                        alert('Unable to copy! ', err);
                    }); 
                });

                // Show coupon code
                jQuery("button#reveal-code").click(function () {
                    jQuery('div.code-reveled').show();
                    jQuery(this).hide();
                });
            });
            // welcome popup setting end
            </script>
            <?php
        }
    }
}
// welcome popup end

// footer popup
add_action('admin_menu', 'my_custom_popup_page');
function my_custom_popup_page()
{
    add_menu_page('Popup', 'Popup', 'manage_options', 'custom-popup', 'custom_popup_callback');
}

function custom_popup_callback()
{
    $arizer_setting = get_option('arizer_setting');
    ?>
    <div class="wrap">              
        <form method="POST" id="arizer-data" action="options.php">
            <?php
                settings_fields('arizer-settings');
            ?>
            <h2><?php echo __('Popup Message', 'arizer'); ?></h2>
            <table class="form-table cws-setting-box"> 
                <tbody>
                    <tr>
                        <th scope="row" style="width: 75px">
                            <label>
                                <?php echo esc_html__('Message:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="arizer_setting[popup_message]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['popup_message']) && !empty($arizer_setting['popup_message']) ) ? $arizer_setting['popup_message'] : '' ?></textarea>
                        </td>
                    </tr>
                    <?php 
                    $site_id = get_current_blog_id();
                    if($site_id == 8) {?>
                    <tr>
                        <th scope="row" style="width: 75px">
                            <label>
                                <?php echo esc_html__('Message In German:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="arizer_setting[popup_message_de]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['popup_message_de']) && !empty($arizer_setting['popup_message_de']) ) ? $arizer_setting['popup_message_de'] : '' ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="width: 75px">
                            <label>
                                <?php echo esc_html__('Message In French:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="arizer_setting[popup_message_fr]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['popup_message_fr']) && !empty($arizer_setting['popup_message_fr']) ) ? $arizer_setting['popup_message_fr'] : '' ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="width: 75px">
                            <label>
                                <?php echo esc_html__('Message In Spanish:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="arizer_setting[popup_message_es]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['popup_message_es']) && !empty($arizer_setting['popup_message_es']) ) ? $arizer_setting['popup_message_es'] : '' ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="width: 75px">
                            <label>
                                <?php echo esc_html__('Message In Italian:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="arizer_setting[popup_message_it]" style="width:45%" rows="6"><?php echo ( isset($arizer_setting['popup_message_it']) && !empty($arizer_setting['popup_message_it']) ) ? $arizer_setting['popup_message_it'] : '' ?></textarea>
                        </td>
                    </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="3" style="padding-left: 0">
                            <p class="submit"><input type="submit" class="button-primary margin_button" name="arizer_save" value="Save Settings" /></p>
                        </td>
                    </tr>
            </table>
            
            <?php
            if (isset($_GET['settings-updated']) == 'true') {
                echo '<div style="color: green; border: 1px solid; width: auto; display: inline-block; padding: 10px 120px; font-weight: 600;">Settings successfully saved.</div>';
            }
            ?>
        </form>
    </div>
    <?php
}

function add_popup_styles()
{   
    global $woocommerce;
    global $product;
    $main_section_val = "";
    $arizer_setting = get_option('arizer_setting');
    $site_id = get_current_blog_id();
    global $sitepress;
    
    $set_popup = isset($_COOKIE['custom_popup_'.$site_id]) ? ' popup-hide' : '';
    if (isset($arizer_setting['popup_message']) && !empty($arizer_setting['popup_message'])) { ?>
        <div class="popup-wrp<?php echo $set_popup?>">
            <div class="popup-content-wrp">
                <div class="popup-content-col">
                <div class="popup-content">
                    <?php 
                    if($site_id == 8) {
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'de'){
                            echo $arizer_setting['popup_message_de']; 
                        } elseif($current_language == 'fr'){
                            echo $arizer_setting['popup_message_fr']; 
                        } elseif($current_language == 'it'){
                            echo $arizer_setting['popup_message_it']; 
                        } elseif($current_language == 'es'){
                            echo $arizer_setting['popup_message_es']; 
                        }  
                        else {
                            echo $arizer_setting['popup_message']; 
                        }
                    } else {
                        echo $arizer_setting['popup_message']; 
                    }?>
                </div>
                <div class="popup-close"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/close1.png" width="40" height="40" alt="Close" title="Close" /></div>
                </div>
            </div>
        </div>
    <?php } 
    global $post;
    if ( isset( $post ) && is_object( $post ) ) {
        $post_slug = $post->post_name;
    }
    
    //echo "post_slug".$post_slug;
    /*if(!empty($product) &&  $post_slug != 'product-compare'){
        $main_section_val = get_post_meta($product->get_id(), '_enable_product_main_section');
    }
        // new vaporizer design - custom script start
    if(!empty($product) && is_product()){    
        $main_section_val = get_post_meta($product->get_id(), '_enable_product_main_section');
        $enable_buy_box = get_post_meta($product->get_id(), '_enable_buy_box');
        
        if($main_section_val[0] == 'yes'){ ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('enableproductmainsection');
                var pid = '#product-'+<?php echo $product->get_id();?>;
                jQuery(pid+ ' #main_product_section').css('display','block');
                jQuery(pid+ ' #main_product_section .summary.entry-summary .woocommerce-product-rating').css('display','none');
                
                // Check price have sale price, if not then add class Start New Design
                if (jQuery(".enableproductmainsection .summary .price ins").length == 0) {
                    jQuery(".enableproductmainsection .summary .price").addClass("no_sale_price");
                }
                // Check price have sale price, if not then add class End New Design
            });
            </script>
        <?php } else if($main_section_val[0] != 'yes' && $enable_buy_box[0] != 'yes'){ ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('disableproductmainsection');
                var pid = '#product-'+<?php echo $product->get_id();?>;
                jQuery(pid+ ' #main_product_section').css('display','block');
            });
            </script>
        <?php } else { ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('max_productmainsection');
                var pid = '#product-'+<?php echo $product->get_id();?>;
                jQuery(pid+ ' #main_product_section').css('display','none');
            });
            </script>
        <?php }
    }*/

    if ( empty( $product ) || ! is_a( $product, 'WC_Product' ) ) {
        $product = wc_get_product( get_the_ID() );
    }

    if ( $product && $post_slug != 'product-compare' && is_product() ) {

        // Get meta values safely
        $main_section_val = get_post_meta( $product->get_id(), '_enable_product_main_section', true );
        $enable_buy_box   = get_post_meta( $product->get_id(), '_enable_buy_box', true );

        if ( $main_section_val === 'yes' ) { ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('enableproductmainsection');
                var pid = '#product-<?php echo $product->get_id(); ?>';
                jQuery(pid + ' #main_product_section').css('display','block');
                jQuery(pid + ' #main_product_section .summary.entry-summary .woocommerce-product-rating').css('display','none');
                
                // Check if product has a sale price
                if (jQuery(".enableproductmainsection .summary .price ins").length === 0) {
                    jQuery(".enableproductmainsection .summary .price").addClass("no_sale_price");
                }
            });
            </script>
        <?php } elseif ( $main_section_val !== 'yes' && $enable_buy_box !== 'yes' ) { ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('disableproductmainsection');
                var pid = '#product-<?php echo $product->get_id(); ?>';
                jQuery(pid + ' #main_product_section').css('display','block');
            });
            </script>
        <?php } else { ?>
            <script>
            jQuery(document).ready(function() {
                jQuery('body').addClass('max_productmainsection');
                var pid = '#product-<?php echo $product->get_id(); ?>';
                jQuery(pid + ' #main_product_section').css('display','none');
            });
            </script>
        <?php }
    }

    // scroll top button start  new vaporizer page design - buy now sticky button - START
    if($site_id==8){
        global $sitepress;
        if(!empty($product) && is_product()){    
            $main_section_val = get_post_meta($product->get_ID(), '_enable_product_main_section');
            if($main_section_val[0] == 'yes'){
                $current_language = $sitepress->get_current_language();
                if($current_language == 'fr'){
                    ?><a id="myTopBtn">Ajouter au panier</a><?php
                }
                elseif($current_language == 'de'){
                    ?><a id="myTopBtn">In den Warenkorb</a><?php
                }
                elseif($current_language == 'it'){
                    ?><a id="myTopBtn">Aggiungi al carrello</a><?php
                }
                elseif($current_language == 'es'){
                    ?><a id="myTopBtn">Añadir al carrito</a><?php
                }
                else{
                    ?><a id="myTopBtn">BUY NOW</a><?php
                }
            }
        }
    }
    else{
        if(!empty($product) && is_product()){
            ?><a id="myTopBtn">BUY NOW</a><?php
        } 
    }
    // scroll top button start  new vaporizer page design - buy now sticky button - END ?>
        <script>
            var btn = jQuery('#myTopBtn');
            jQuery(window).scroll(function() {
                if (jQuery(window).scrollTop() > 600) {
                    btn.addClass('show');
                } else {
                    btn.removeClass('show');
                }
            });

            btn.on('click', function(e) {
            e.preventDefault();
                jQuery('html, body').animate({scrollTop:0}, '300');
            });
        </script>
    <!-- new vaporizer design - custom script end -->
    <!-- scroll top button end new vaporizer page design - buy now sticky button - END -->
<?php }
add_action('get_footer', 'add_popup_styles');

// new vaporizer design - product gallery slider start
add_filter('woocommerce_single_product_carousel_options', 'ud_update_woo_flexslider_options');
function ud_update_woo_flexslider_options($options) {
    $options['smoothHeight'] = true; // Already "true" by default
    $options['controlNav'] = true; // Option 'thumbnails' by default
    $options['animation'] = "slide"; // Already "slide" by default
    $options['slideshow'] = true; // Already "false" by default
    $options['animationLoop'] = true; // infinite loop
    $options['directionNav'] = true;

      return $options;
  }
// new vaporizer design - product gallery slider END
  function add_custom_js(){
    
    $site_id = get_current_blog_id();
    if ($site_id==1) {
        ?>
            <!-- Hivewyre SA Universal Pixel - DO NOT MODIFY -->
            <script>!function(s,a,e,v,n,t,z){if(s.saq)return;n=s.saq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!s._saq)s._saq=n;n.push=n;n.loaded=!0;n.version='1.0';n.queue=[];t=a.createElement(e);t.async=!0;t.src=v;z=a.getElementsByTagName(e)[0];z.parentNode.insertBefore(t,z)}(window,document,'script','https://tags.srv.stackadapt.com/events.js');saq('ts', 'ycEEOIlwHlqoqxBd4PlD6g', {'orderID': 'Visitor'});</script>
            <img src="https://tags.srv.stackadapt.com/rt?sid=eSW9n52dcOG6dlNOm39qgP" width="1" height="1"/>
            <!-- End of Hivewyre SA Pixel -->
        <?php

        if (!is_wc_endpoint_url('order-received')) {
            ?>
            <!-- Conversion Pixel - Arizer -- Conversion (Visitor) - DO NOT MODIFY -->
            <script src="https://secure.adnxs.com/px?id=1181604&seg=19671947,2836663&order_id=Visitor&t=1" type="text/javascript"></script>
            <!-- End of Conversion Pixel -->
            <?php
        }
        $args = array(
            'post_type'         =>'shop_order',
            'posts_per_page'    =>1,
            'orderby'           =>'ID',
            'orderby'           =>'DESC'
        );
        $query = new WP_Query($args);
        if ($query->have_posts()) {
            //CWS edit for add tracking code on header
            if (is_checkout() && !empty(is_wc_endpoint_url('order-received'))) {
                $get_last_order_id = $query->posts[0]->ID;
                if ($get_last_order_id > 0) {
                    $order = wc_get_order($get_last_order_id);
                    $order_details = $order->get_data();
                    ?>
                        <script type="text/javascript">
                        var cntrData = {
                                'cntr_transactionId':'<?php echo $get_last_order_id?>',
                                'cntr_revenue':'<?php echo $order_details["total"]?>'
                                };
                        </script>
                        <img src="https://secure.adnxs.com/px?id=1181605&seg=19671948,20097173&order_id=<?php echo $get_last_order_id?>&value=<?php echo $order_details["total"]?>&t=2" width="1" height="1" />

                        <!-- Conversion Pixel - Arizer -- Conversion - DO NOT MODIFY -->
                            <img src="https://tags.srv.stackadapt.com/conv?cid=U8iUxnJSIpQx5C6QNC90hU&sa_conv_data_revenue=<?php echo $order_details["total"]?>&sa_conv_data_orderID=<?php echo $get_last_order_id?>" width="1" height="1"/>
                        <!-- End of Conversion Pixel -->
                    <?php
                }
            }
        }
        ?>
        <script>
        var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="https://arizer.matomo.cloud/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src='https://cdn.matomo.cloud/arizer.matomo.cloud/matomo.js'; s.parentNode.insertBefore(g,s);
  })();
    
    </script>
        <?php
    }
    
}
add_action( 'wp_footer', 'add_custom_js', 10 );

/* Select the default country site wise - START */
add_filter('default_checkout_billing_country', 'change_default_checkout_country');
function change_default_checkout_country()
{
    $site_id = get_current_blog_id();
    if ($site_id == 1) {
        return 'US';
    }
    elseif ($site_id == 2) {
        return 'CA';
    }
}
/* Select the default country site wise - END */

add_filter('woocommerce_email_classes', 'processmails', 99);
function processmails($emails)
{
    include __DIR__ . '/emails/class-wc-email-customer-refunded-order.php';
    remove_action('woocommerce_order_partially_refunded_notification', array($emails['WC_Email_Customer_Refunded_Order'], 'trigger_partial'));
    unset($emails['WC_Email_Customer_Refunded_Order']);
    $emails['WC_Email_Customer_Refunded_Order'] = new WC_Email_Customer_Refunded_Order1;
    return $emails;
}

function modify_gettext($translated_text, $text, $domain)
{
    switch ($translated_text) {
        case 'This product is currently out of stock and unavailable.':
            $translated_text = __('Out Of Stock', 'woocommerce');
            break;
    }
    return $translated_text;
}

add_filter('gettext', 'modify_gettext', 20, 3);

add_filter("woocommerce_checkout_fields", "custom_override_checkout_fields1", 999999);
function custom_override_checkout_fields1($fields)
{
    $fields['billing']['billing_first_name']['priority'] = 1;
    $fields['billing']['billing_last_name']['priority'] = 2;
    $fields['billing']['billing_address_1']['priority'] = 4;
    $fields['billing']['billing_address_2']['priority'] = 5;
    $fields['billing']['billing_country']['priority'] = 6;
    $fields['billing']['billing_state']['priority'] = 7;
    $fields['billing']['billing_city']['priority'] = 8;
    $fields['billing']['billing_postcode']['priority'] = 9;
    $fields['billing']['billing_email']['priority'] = 10;
    $fields['billing']['billing_phone']['priority'] = 11;

    $fields['shipping']['shipping_first_name']['priority'] = 1;
    $fields['shipping']['shipping_last_name']['priority'] = 2;
    $fields['shipping']['shipping_company']['priority'] = 3;
    $fields['shipping']['shipping_address_1']['priority'] = 4;
    $fields['shipping']['shipping_address_2']['priority'] = 5;
    $fields['shipping']['shipping_country']['priority'] = 6;
    $fields['shipping']['shipping_state']['priority'] = 7;
    $fields['shipping']['shipping_city']['priority'] = 8;
    $fields['shipping']['shipping_postcode']['priority'] = 9;
    $fields['billing']['billing_phone']['class'] = array('form-row-first');
    return $fields;
}

add_filter('woocommerce_default_address_fields', 'custom_override_default_locale_fields');
function custom_override_default_locale_fields($fields)
{
    $fields['company']['priority'] = 3;
    $fields['state']['priority'] = 7;
    $fields['address_1']['priority'] = 4;
    $fields['address_2']['priority'] = 5;
    $fields['country']['priority'] = 6;
    $fields['city']['priority'] = 8;
    $fields['postcode']['priority'] = 9;
    //$fields['email']['priority'] = 10;
    //$fields['phone']['priority'] = 11;

    $fields['country']['class'][0] = 'form-row-first';
    $fields['state']['class'][0] = 'form-row-last';
    $fields['city']['class'][0] = 'form-row-first';
    $fields['postcode']['class'][0] = 'form-row-last';
    //$fields['phone']['class'][0] = 'form-row-first';

    // Change Address Line 2 label in WooCommerce (Frontend)
    if ( isset( $fields['address_2'] ) ) {
        $fields['address_2']['label']       = 'Apartment # / Buzzer #';
        $fields['address_2']['placeholder'] = 'Apartment # / Buzzer #';
    }
    return $fields;
}

// Update Address Line 2 label for Admin  - START
add_filter( 'woocommerce_admin_billing_fields', 'update_admin_address_line_2_label' );
add_filter( 'woocommerce_admin_shipping_fields', 'update_admin_address_line_2_label' );
function update_admin_address_line_2_label( $fields ) {
    if ( isset( $fields['address_2'] ) ) {
        $fields['address_2']['label'] = 'Apartment # / Buzzer #';
    }
    return $fields;
}
// Update Address Line 2 label for Admin  - END

// Add Buzzer Code - START
/*add_action( 'woocommerce_admin_order_data_after_shipping_address', 'add_buzzer_code_backend_field' );
function add_buzzer_code_backend_field( $order ) {

    woocommerce_wp_text_input( array(
        'id'          => '_buzzer_code',
        'label'       => __('Buzzer Code', 'woocommerce'),
        'value'       => $order->get_meta('_buzzer_code'),
        'wrapper_class' => 'form-field-wide'
    ));
}

add_action( 'woocommerce_process_shop_order_meta', 'save_buzzer_code_backend_field' );
function save_buzzer_code_backend_field( $order_id ) {

    if ( isset( $_POST['_buzzer_code'] ) ) {
        update_post_meta(
            $order_id,
            '_buzzer_code',
            sanitize_text_field( $_POST['_buzzer_code'] )
        );
    }
}*/
// Add Buzzer Code - END


// Change Order Notes label in WooCommerce Admin Orders
add_action( 'admin_footer', 'change_admin_order_notes_label' );
function change_admin_order_notes_label() {
    global $post;
    if ( $post && $post->post_type === 'shop_order' ) : ?>
        <script type="text/javascript">
            jQuery(function($) {
                $('#order_notes h2').text('Customer notes / Buzzer #');
            });
        </script>
    <?php endif;
}



// Adding Meta container admin shop_order pages
add_action('add_meta_boxes', 'colissimo_add_meta_boxes');
if (! function_exists('colissimo_add_meta_boxes')) {
    function colissimo_add_meta_boxes()
    {
        $site_id = get_current_blog_id();
        if ($site_id == 5) {
            add_meta_box('colissimo_fields', __('Colissimo tracking number', 'woocommerce'), 'colissimo_fields_for_packaging', 'shop_order', 'side', 'core');
        }
    }
}

// Adding Meta field in the meta container admin shop_order pages
if (! function_exists('colissimo_fields_for_packaging')) {
    function colissimo_fields_for_packaging()
    {
        global $post;

        $meta_field_data = get_post_meta($post->ID, '_colissimo_tracking', true) ? get_post_meta($post->ID, '_colissimo_tracking', true) : '';

        echo '<input type="hidden" name="_colissimo_tracking_field_nonce" value="' . wp_create_nonce() . '">
        <p style="border-bottom:solid 1px #eee;padding-bottom:13px;">
            <label><strong>Enter Tracking Number:</strong></label>
            <input type="text" style="width:250px;";" name="colissimo_tracking" placeholder="' . $meta_field_data . '" value="' . $meta_field_data . '"></p>';
    }
}

// Save the data of the Meta field
add_action('save_post', 'save_colissimo_tracking_fields', 10, 1);
if (! function_exists('save_colissimo_tracking_fields')) {
    function save_colissimo_tracking_fields($post_id)
    {

        // Check if our nonce is set.
        if (! isset($_POST[ '_colissimo_tracking_field_nonce' ])) {
            return $post_id;
        }
        $nonce = $_REQUEST[ '_colissimo_tracking_field_nonce' ];

        //Verify that the nonce is valid.
        if (! wp_verify_nonce($nonce)) {
            return $post_id;
        }

        // If this is an autosave, our form has not been submitted, so we don't want to do anything.
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return $post_id;
        }

        // Check the user's permissions.
        if ('page' == $_POST[ 'post_type' ]) {
            if (! current_user_can('edit_page', $post_id)) {
                return $post_id;
            }
        } else {
            if (! current_user_can('edit_post', $post_id)) {
                return $post_id;
            }
        }
        
        if (isset($_POST[ 'colissimo_tracking' ]) && !empty($_POST[ 'colissimo_tracking' ])) {
            if( isset($_POST['post_ID'])){
                $post_id = $_POST['post_ID'];
            }
            update_post_meta($post_id, '_colissimo_tracking', $_POST[ 'colissimo_tracking' ]);
        }
    }
}

add_action('wp_head', 'add_viewport_meta_tag', '1');
function add_viewport_meta_tag()
{
    echo '<meta name="ahrefs-site-verification" content="5a89d62124bf8f03ca2891f60026c56e53ed6bf0dd5d313dd4ca2b3eb36d1b3d">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/>';

    if (is_admin()) {
        return;
    }

    // Get the current request path (no query string)
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    // Sanitize and normalize the path
    $path = sanitize_url($uri);

    // Normalise language-prefixed EU paths (strip /en, /fr, /de, /it, /es from the start)
    $path = preg_replace('#^/(en|fr|de|it|es)(/|$)#i', '/', $path);

    // Ensure trailing slash for consistency
    $path = trailingslashit($path);

    // Define hreflang URLs
    $urls = [
        'en-CA'     => 'https://arizer.ca' . $path,
        'en-US'     => 'https://arizer.com' . $path,
        'en-GB'     => 'https://arizeruk.com' . $path,
        'fr-FR'     => 'https://arizer.eu/fr' . $path,
        'de-DE'     => 'https://arizer.eu/de' . $path,
        'it-IT'     => 'https://arizer.eu/it' . $path,
        'es-ES'     => 'https://arizer.eu/es' . $path,
        'en-AU'        => 'https://arizer.net' . $path, // Global English fallback
        'x-default' => 'https://arizer.com' . $path, // Default fallback
    ];

    // Output hreflang tags
    foreach ($urls as $hreflang => $href) {
        printf(
            '<link rel="alternate" hreflang="%s" href="%s" />' . PHP_EOL,
            esc_attr($hreflang),
            esc_url($href)
        );
}
}


add_filter('woocommerce_billing_fields', 'custom_woocommerce_billing_fields');
function custom_woocommerce_billing_fields($fields)
{
    $site_id = get_current_blog_id();
    global $sitepress; 
    if ($site_id == 2 || $site_id == 5) {
        
        $fields['billing_options'] = array(
            'label'    => __('*Please note we are unable to ship to PO Boxes', 'woocommerce'), // Add custom field label
            'required' => false, // if field is required or not
            'clear'    => false, // add clear or not
            'type'     => 'text', // add field type
            'priority' => 3,
            'class'    => array('my-css')    // add class name
        );
    } elseif ($site_id == 8) {
        $current_language = $sitepress->get_current_language();
        if($current_language == 'fr'){ 
            $fields['billing_options'] = array(
                'label'    => __("*Veuillez noter que nous ne sommes pas en mesure d'expédier à des boîtes postales", 'woocommerce'), // Add custom field label
                'required' => false, // if field is required or not
                'clear'    => false, // add clear or not
                'type'     => 'text', // add field type
                'priority' => 3,
                'class'    => array('my-css')    // add class name
            );
        }
        elseif($current_language == 'de'){ 
            $fields['billing_options'] = array(
                'label'    => __("*Bitte beachten Sie, dass wir nicht an Postfächer liefern können.", 'woocommerce'), // Add custom field label
                'required' => false, // if field is required or not
                'clear'    => false, // add clear or not
                'type'     => 'text', // add field type
                'priority' => 3,
                'class'    => array('my-css')    // add class name
            );
        }
        elseif($current_language == 'it'){ 
            $fields['billing_options'] = array(
                'label'    => __("*Si prega di notare che non siamo in grado di spedire a caselle postali", 'woocommerce'), // Add custom field label
                'required' => false, // if field is required or not
                'clear'    => false, // add clear or not
                'type'     => 'text', // add field type
                'priority' => 3,
                'class'    => array('my-css')    // add class name
            );
        }
        elseif($current_language == 'es'){ 
            $fields['billing_options'] = array(
                'label'    => __("*Por favor, tenga en cuenta que no podemos enviar a apartados de correos", 'woocommerce'), // Add custom field label
                'required' => false, // if field is required or not
                'clear'    => false, // add clear or not
                'type'     => 'text', // add field type
                'priority' => 3,
                'class'    => array('my-css')    // add class name
            );
        } else {
            $fields['billing_options'] = array(
                'label'    => __('*Please note we are unable to ship to PO Boxes', 'woocommerce'), // Add custom field label
                'required' => false, // if field is required or not
                'clear'    => false, // add clear or not
                'type'     => 'text', // add field type
                'priority' => 3,
                'class'    => array('my-css')    // add class name
            );
        }
    } else{
        /*$fields['billing_options'] = array(
            'label'    => __('*Please note we are unable to ship to PO Boxes', 'woocommerce'), // Add custom field label
            'required' => false, // if field is required or not
            'clear'    => false, // add clear or not
            'type'     => 'text', // add field type
            'priority' => 3,
            'class'    => array('my-css')    // add class name
        );*/
    }
    
    return $fields;
}


add_action( 'admin_menu', 'admin_menu', 9999 );
function admin_menu() {
        add_submenu_page(
            'woocommerce',
            __('Products Compare Option', 'woocommerce-bebuzzd-digisparks'),
            __('Products Compare Option', 'woocommerce-bebuzzd-digisparks'),
            'manage_woocommerce',
            'product_compare_option',
            'product_compare_option',
        );
}
  
// Part 2 
// Add Fee and Calculate Total
   
add_action( 'woocommerce_cart_calculate_fees', 'bbloomer_checkout_radio_choice_fee', 20, 1 );
  
function bbloomer_checkout_radio_choice_fee( $cart ) {
   
   if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
   $radio = WC()->session->get( 'radio_chosen' );
   if ( $radio ) {
      $cart->add_fee( 'Signature Authentication', $radio );
   }
}
  
// Part 3 
// Add Radio Choice to Session
  
add_action( 'woocommerce_checkout_update_order_review', 'bbloomer_checkout_radio_choice_set_session' );
function bbloomer_checkout_radio_choice_set_session( $posted_data ) {
    parse_str( $posted_data, $output );
    if ( isset( $output['radio_choice'] ) ){
        WC()->session->set( 'radio_chosen', $output['radio_choice'] );
    }
}

add_filter( 'woocommerce_cart_shipping_total', 'get_cart_shipping_total_free' );
function get_cart_shipping_total_free($total) {
        if ( 0 < WC()->cart->get_shipping_total() ) {

            if ( WC()->cart->display_prices_including_tax() ) {
                $total = wc_price( WC()->cart->shipping_total + WC()->cart->shipping_tax_total );
    
                if ( WC()->cart->shipping_tax_total > 0 && ! wc_prices_include_tax() ) {
                    $total .= ' <small class="tax_label">' . WC()->countries->inc_tax_or_vat() . '</small>';
                }
            } else {
                $total = wc_price( WC()->cart->shipping_total );
    
                if ( WC()->cart->shipping_tax_total > 0 && wc_prices_include_tax() ) {
                    $total .= ' <small class="tax_label">' . WC()->countries->ex_tax_or_vat() . '</small>';
                }
            }
        }
        elseif ( 0 == WC()->cart->get_shipping_total() ){
            $total = wc_price(0);
        }
        return $total;
}

add_action( 'woocommerce_cart_shipping_method_full_label', 'show_zero_shipping_value', 10, 4 );
function show_zero_shipping_value( $label, $method ) {
        if($method->cost == 0) {
            $label .= '<span class="custom-shipping-discount-price">';
            //$label .= ':  USD$' . $method->cost;
            $label .= ': ' .get_woocommerce_currency(). '$' . $method->cost;
            $label .= '</span>';
        }
        return $label;

}


//Output a custom editable field in backend edit order pages under general section
//add_action('woocommerce_admin_order_data_after_order_details', 'ar_editable_order_custom_field', 10, 1 );
function ar_editable_order_custom_field( $order ){
        // Display the custom editable field
    woocommerce_wp_select( array(
        'id'            => 'ar_admin_order_ups_delivery_confirmation',
        'label'         => __("UPS Delivery Confirmation:", "woocommerce"),
        'type'          => 'select',
        'options'	=> array(
            0	=> __( 'Confirmation Not Required', 'ups-woocommerce-shipping' ),
            2	=> __( 'Confirmation With Signature', 'ups-woocommerce-shipping' ),
        ),
    ) );
}

add_action('save_post', 'save_order_item_assigned_value');
function save_order_item_assigned_value( $order_id ){
    if(isset($_POST['ar_admin_order_ups_delivery_confirmation'])){
        update_post_meta($order_id, 'ar_admin_order_ups_delivery_confirmation', $_POST['ar_admin_order_ups_delivery_confirmation']);
    }
}
 
// store admin meta from checkout
add_action('woocommerce_thankyou',function( $order_id ) { 
    $site_id = get_current_blog_id();
    if ( ! $order_id )
        return;

    if($site_id == 8){
        $order = wc_get_order( $order_id );
        $payment_method = $order->get_payment_method();
        // If order is "on-hold" update status to "processing"
        if($payment_method == 'bacs') {
            if( $order->has_status( 'on-hold' ) ) {
                $order->update_status( 'processing-unpaid' );
            }
        }   
    }

    $ups_radio = WC()->session->get( 'radio_chosen' );
    $subsriber_checkbox = get_post_meta($order_id, 'subsriber_checkbox', true);

    if($ups_radio == 0) {
        $order_ups_confirmation_value = 0;
        update_post_meta( $order_id, 'ar_admin_order_ups_delivery_confirmation', $order_ups_confirmation_value );
    } else {
        $order_ups_confirmation_value = 2;
        update_post_meta( $order_id, 'ar_admin_order_ups_delivery_confirmation', $order_ups_confirmation_value );
    }

    /* Add data in sendy after order placed START */
    

    $order = wc_get_order( $order_id );
    // Get the Order meta data in an unprotected array
    $data  = $order->get_data(); // The Order data
    $orderid        = $data['id'];

    $endpoint_url = 'https://arizer.com/sendy/';
    if($site_id == 1){
        $list = 'B64FLSGl7JprZGkc44T5EA'; // Arizer USA list    // .com
        $orderID = "US".$orderid;
    } else if($site_id ==2){
        $list = 'h3Mhz5JklMT4X1YiX6lVtg'; // Arizer Canada list    // .ca
        $orderID = "CA".$orderid;
    } else if($site_id == 8){
        $list = 'H5gIaBqHe3m64TYFaOHWyw'; // Arizer EU list    // .eu
        $orderID = "EU".$orderid;
    } else if($site_id == 5){
        $list = 'xNr7wg8m892SaGN1oI1BxJKA'; // Arizer International list    //.net(site id 5)
        $orderID = "INT".$orderid;
    } else if($site_id == 9){
        $list = 'ARmAeLqsbod55aQGB5W1kw'; // Arizer UK list - UK
        $orderID = "INT".$orderid;
    } 
    //$list = '1I7hdRSlt4CURt1EBPdFmQ'; // Arizer Wholesale list
    $api_key = 'xVGsrjMPNyDoFK75vMj3';

    
    
    $billing_email      = $data['billing']['email'];
    $billing_first_name = $data['billing']['first_name'];
    $billing_last_name  = $data['billing']['last_name'];

    $postdata = http_build_query(
        array(
        'name'      => $billing_first_name." ".$billing_last_name, // First and Last Name
        'email'     => $billing_email,
        'OrderID'   => $orderID,
        'list'      => $list,
        'api_key'   => $api_key,
        'referrer'  => site_url(),
        'boolean'   => 'true'
        )
    );

    if($subsriber_checkbox == 'yes'){
        $opts = array('http' => array('method'  => 'POST', 'header'  => 'Content-type: application/x-www-form-urlencoded', 'content' => $postdata));
        
        $context  = stream_context_create($opts);
        $result = file_get_contents($endpoint_url.'/subscribe', false, $context);
    }
    /* Add data in sendy after order placed END */
    

} , 10, 2);

//update order fee if ups signature required selection
//add_action( 'woocommerce_order_after_calculate_totals', "custom_order_after_calculate_totals", 10, 2 );
function custom_order_after_calculate_totals( $and_taxes, $order ) {
            $order_id = $order->get_id();
            $ups_conformation_meta_value = get_post_meta( $order_id, 'ar_admin_order_ups_delivery_confirmation', true);
    
            //Get signature price from meta
            $ups_setting_value = get_option( 'shipping_signature_required_price');
            if($ups_conformation_meta_value == 2) {
                $fee_data   = array(
                    'name'       => __('Signature Authentication'),
                    'amount'     => $ups_setting_value,
                    'tax_status' => 'none',
                    'tax_class'  => ''
                );
                $fee_items  = $order->get_fees(); // Get fees
            
                // Add fee
                if( empty($fee_items) ){
                    $item = new WC_Order_Item_Fee(); // Get an empty instance object
                    $item->set_name( $fee_data['name'] );
                    $item->set_amount( $fee_data['amount'] );
                    $item->set_tax_class($fee_data['tax_class']);
                    $item->set_tax_status($fee_data['tax_status']);
                    $item->set_total($fee_data['amount']);
                    $order->add_item( $item );
                    $item->save(); // (optional) to be sure
                }

            }
}

add_action( 'wp_ajax_ar_change_ups_signature_option', 'ar_change_ups_signature_option' );
add_action( 'wp_ajax_nopriv_ar_change_ups_signature_option', 'ar_change_ups_signature_option' );
function ar_change_ups_signature_option() {
            $value = $_POST['value'];
            $pass_order_id = $_POST['pass_order_id'];
            update_post_meta( $pass_order_id, 'ar_admin_order_ups_delivery_confirmation', $value );
            wp_send_json_success();
            wp_die();
}

//calculate admin order total with signature custom price
//add_action( 'woocommerce_process_shop_order_meta', 'change_order_item_prices', 12, 2 );
function change_order_item_prices( $post_id ) {
    $order = new WC_Order( $post_id );
    $custom_ups_field_value = $_POST['ar_admin_order_ups_delivery_confirmation'];
    
    //Get signature price from meta
    $ups_setting_value      = get_option( 'shipping_signature_required_price');
    
    if($custom_ups_field_value == 2) {
        $fee_data   = array(
            'name'       => __('Signature Authentication'),
            'amount'     => $ups_setting_value,
            'tax_status' => 'none',
            'tax_class'  => ''
        );
        $fee_items  = $order->get_fees(); // Get fees
        // Add fee
        if( empty($fee_items) ){
            $item = new WC_Order_Item_Fee(); // Get an empty instance object
            $item->set_name( $fee_data['name'] );
            $item->set_amount( $fee_data['amount'] );
            $item->set_tax_class($fee_data['tax_class']);
            $item->set_tax_status($fee_data['tax_status']);
            $item->set_total($fee_data['amount']);
            $order->add_item( $item );
            $item->save(); // (optional) to be sure
            
        }
    } 
    $order->calculate_totals();
}




add_action('add_meta_boxes', 'my_add_custom_box_product');
function my_add_custom_box_product($postType)
{
    $types = array('product');
    if (in_array($postType, $types)) {
        add_meta_box(
            'prid',
            __('Product Custom Information', 'Product Custom Information'),
            'product_company_name',
            $postType
        );
        add_meta_box(
            'diwp-wysiwyg-editor',
            'Reviews For Product Compare',
            'diwp_custom_html_code_editor',
            $postType
    );
    }
}
// Callback function for our custom metabox
function diwp_custom_html_code_editor(){ 
    // function that will add the wp editor in the metabox.
    wp_editor( $content, 'diwp_custom_editor', array() );
}

function product_company_name($meta_id){
    $outline      .= '<label for="device_type" style="width:150px; display:inline-block;">'. esc_html__('Device Type', 'text-domain') .'</label>';
    $device_type  = get_post_meta($meta_id->ID, 'device_type', true);
    $outline     .= '<input type="textarea" name="device_type" id="device_type" class="device_type" value="'. esc_attr($device_type) .'" style="width:100%;height:150px;"/>';

    $outline      .= '<label for="heat_mode" style="width:150px; display:inline-block;">'. esc_html__('Heat Mode', 'text-domain') .'</label>';
    $heat_mode  = get_post_meta($meta_id->ID, 'heat_mode', true);
    $outline     .= '<input type="textarea" name="heat_mode" id="heat_mode" class="heat_mode" value="'. esc_attr($heat_mode) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="compare_weight" style="width:150px; display:inline-block;">'. esc_html__('Device Weight', 'text-domain') .'</label>';
    $compare_weight  = get_post_meta($meta_id->ID, 'compare_weight', true);
    $outline       .= '<input type="textarea" name="compare_weight" id="compare_weight" class="compare_weight" value="'. esc_attr($compare_weight) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="compare_height" style="width:150px; display:inline-block;">'. esc_html__('Device Height', 'text-domain') .'</label>';
    $compare_height  = get_post_meta($meta_id->ID, 'compare_height', true);
    $outline        .= '<input type="textarea" name="compare_height" id="compare_height" class="compare_height" value="'. esc_attr($compare_height) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="device_runtime" style="width:150px; display:inline-block;">'. esc_html__('Device Runtime', 'text-domain') .'</label>';
    $device_runtime  = get_post_meta($meta_id->ID, 'device_runtime', true);
    $outline        .= '<input type="textarea" name="device_runtime" id="device_runtime" class="device_runtime" value="'. esc_attr($device_runtime) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="device_wpa" style="width:150px; display:inline-block;">'. esc_html__('WPA Compatibility', 'text-domain') .'</label>';
    $device_wpa      = get_post_meta($meta_id->ID, 'device_wpa', true);
    $outline        .= '<input type="textarea" name="device_wpa" id="device_wpa" class="device_wpa" value="'. esc_attr($device_wpa) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="glass_pod_system" style="width:150px; display:inline-block;">'. esc_html__('Glass POD System', 'text-domain') .'</label>';
    $glass_pod_system  = get_post_meta($meta_id->ID, 'glass_pod_system', true);
    $outline        .= '<input type="textarea" name="glass_pod_system" id="glass_pod_system" class="glass_pod_system" value="'. esc_attr($glass_pod_system) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="isolated_airpath" style="width:150px; display:inline-block;">'. esc_html__('Isolated Airpath', 'text-domain') .'</label>';
    $isolated_airpath  = get_post_meta($meta_id->ID, 'isolated_airpath', true);
    $outline        .= '<input type="textarea" name="isolated_airpath" id="isolated_airpath" class="isolated_airpath" value="'. esc_attr($isolated_airpath) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="oven" style="width:150px; display:inline-block;">'. esc_html__('Oven', 'text-domain') .'</label>';
    $oven  = get_post_meta($meta_id->ID, 'oven', true);
    $outline        .= '<input type="textarea" name="oven" id="oven" class="oven" value="'. esc_attr($oven) .'" style="width:100%;height:150px;"/>';

    $outline        .= '<label for="heating_element" style="width:150px; display:inline-block;">'. esc_html__('Heating Element', 'text-domain') .'</label>';
    $heating_element  = get_post_meta($meta_id->ID, 'heating_element', true);
    $outline        .= '<input type="textarea" name="heating_element" id="heating_element" class="heating_element" value="'. esc_attr($heating_element) .'" style="width:100%;height:150px;"/>';

    $outline         .= '<label for="heatup_time" style="width:150px; display:inline-block;">'. esc_html__('Heatup Time Element', 'text-domain') .'</label>';
    $heatup_time  = get_post_meta($meta_id->ID, 'heatup_time', true);
    $outline        .= '<input type="textarea" name="heatup_time" id="heatup_time" class="heatup_time" value="'. esc_attr($heatup_time) .'" style="width:100%;height:150px;"/>';

    $outline         .= '<label for="temprature_display" style="width:150px; display:inline-block;">'. esc_html__('Temprature Display', 'text-domain') .'</label>';
    $temprature_display  = get_post_meta($meta_id->ID, 'temprature_display', true);
    $outline        .= '<input type="textarea" name="temprature_display" id="temprature_display" class="temprature_display" value="'. esc_attr($temprature_display) .'" style="width:100%;height:150px;"/>';

    $outline         .= '<label for="temprature_control" style="width:150px; display:inline-block;">'. esc_html__('Temprature Control', 'text-domain') .'</label>';
    $temprature_control  = get_post_meta($meta_id->ID, 'temprature_control', true);
    $outline        .= '<input type="textarea" name="temprature_control" id="temprature_control" class="temprature_control" value="'. esc_attr($temprature_control) .'" style="width:100%;height:150px;"/>';

    $outline            .= '<label for="temprature_range" style="width:150px; display:inline-block;">'. esc_html__('Temprature Range', 'text-domain') .'</label>';
    $temprature_range    = get_post_meta($meta_id->ID, 'temprature_range', true);
    $outline            .= '<input type="textarea" name="temprature_range" id="temprature_range" class="temprature_range" value="'. esc_attr($temprature_range) .'" style="width:100%;height:150px;"/>';

    $outline            .= '<label for="power" style="width:150px; display:inline-block;">'. esc_html__('Power', 'text-domain') .'</label>';
    $power               = get_post_meta($meta_id->ID, 'power', true);
    $outline            .= '<input type="textarea" name="power" id="power" class="power" value="'. esc_attr($power) .'" style="width:100%;height:150px;"/>';

    $outline            .= '<label for="charging" style="width:150px; display:inline-block;">'. esc_html__('charging', 'text-domain') .'</label>';
    $charging            = get_post_meta($meta_id->ID, 'charging', true);
    $outline            .= '<input type="textarea" name="charging" id="charging" class="charging" value="'. esc_attr($charging) .'" style="width:100%;height:150px;"/>';

    $outline           .= '<label for="use_while_charging" style="width:150px; display:inline-block;">'. esc_html__('Use While Charging', 'text-domain') .'</label>';
    $use_while_charging = get_post_meta($meta_id->ID, 'use_while_charging', true);
    $outline           .= '<input type="textarea" name="use_while_charging" id="use_while_charging" class="use_while_charging" value="'. esc_attr($use_while_charging) .'" style="width:100%;height:150px;"/>';

    $outline          .= '<label for="power_on_delay" style="width:150px; display:inline-block;">'. esc_html__('Power On Delay', 'text-domain') .'</label>';
    $power_on_delay    = get_post_meta($meta_id->ID, 'power_on_delay', true);
    $outline          .= '<input type="textarea" name="power_on_delay" id="power_on_delay" class="power_on_delay" value="'. esc_attr($power_on_delay) .'" style="width:100%;height:150px;"/>';

    $outline                    .= '<label for="custom_session_settings" style="width:150px; display:inline-block;">'. esc_html__('Custom Session Settings', 'text-domain') .'</label>';
    $custom_session_settings    = get_post_meta($meta_id->ID, 'custom_session_settings', true);
    $outline                    .= '<input type="textarea" name="custom_session_settings" id="custom_session_settings" class="custom_session_settings" value="'. esc_attr($custom_session_settings) .'" style="width:100%;height:150px;"/>';

    $outline                    .= '<label for="automatic_screen_inversion" style="width:150px; display:inline-block;">'. esc_html__('Automatic Screen Inversion', 'text-domain') .'</label>';
    $automatic_screen_inversion    = get_post_meta($meta_id->ID, 'automatic_screen_inversion', true);
    $outline                    .= '<input type="textarea" name="automatic_screen_inversion" id="automatic_screen_inversion" class="automatic_screen_inversion" value="'. esc_attr($automatic_screen_inversion) .'" style="width:100%;height:150px;"/>';
    
    $outline          .= '<label for="dark_mode" style="width:150px; display:inline-block;">'. esc_html__('Dark Mode', 'text-domain') .'</label>';
    $dark_mode    = get_post_meta($meta_id->ID, 'dark_mode', true);
    $outline          .= '<input type="textarea" name="dark_mode" id="dark_mode" class="dark_mode" value="'. esc_attr($dark_mode) .'" style="width:100%;height:150px;"/>';

    $outline               .= '<label for="auto_shut_off_timer" style="width:150px; display:inline-block;">'. esc_html__('Auto Shut Off Timer', 'text-domain') .'</label>';
    $auto_shut_off_timer    = get_post_meta($meta_id->ID, 'auto_shut_off_timer', true);
    $outline               .= '<input type="textarea" name="auto_shut_off_timer" id="auto_shut_off_timer" class="auto_shut_off_timer" value="'. esc_attr($auto_shut_off_timer) .'" style="width:100%;height:150px;"/>';

    $outline               .= '<label for="charging_dock" style="width:150px; display:inline-block;">'. esc_html__('Charging Dock', 'text-domain') .'</label>';
    $charging_dock          = get_post_meta($meta_id->ID, 'charging_dock', true);
    $outline               .= '<input type="textarea" name="charging_dock" id="charging_dock" class="charging_dock" value="'. esc_attr($charging_dock) .'" style="width:100%;height:150px;"/>';

    $outline               .= '<label for="max_bowl_size" style="width:150px; display:inline-block;">'. esc_html__('Max Bowl Size', 'text-domain') .'</label>';
    $max_bowl_size          = get_post_meta($meta_id->ID, 'max_bowl_size', true);
    $outline               .= '<input type="textarea" name="max_bowl_size" id="max_bowl_size" class="max_bowl_size" value="'. esc_attr($max_bowl_size) .'" style="width:100%;height:150px;"/>';

    $outline               .= '<label for="push_top_protection" style="width:150px; display:inline-block;">'. esc_html__('Push-top Protection', 'text-domain') .'</label>';
    $push_top_protection    = get_post_meta($meta_id->ID, 'push_top_protection', true);
    $outline               .= '<input type="textarea" name="push_top_protection" id="push_top_protection" class="push_top_protection" value="'. esc_attr($push_top_protection) .'" style="width:100%;height:150px;"/>';

    // $outline               .= '<label for="arizer_cartridge_system(s)" style="width:150px; display:inline-block;">'. esc_html__('Arizer Cartridge System(s)', 'text-domain') .'</label>';
    // $arizer_cartridge_system    = get_post_meta($meta_id->ID, 'arizer_cartridge_system', true);
    // $outline               .= '<input type="textarea" name="arizer_cartridge_system" id="arizer_cartridge_system" class="arizer_cartridge_system" value="'. esc_attr($arizer_cartridge_system) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="leds" style="width:150px; display:inline-block;">'. esc_html__('LEDs', 'text-domain') .'</label>';
    $leds                    = get_post_meta($meta_id->ID, 'leds', true);
    $outline                .= '<input type="textarea" name="leds" id="leds" class="leds" value="'. esc_attr($leds) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="remote_control" style="width:150px; display:inline-block;">'. esc_html__('Remote Control', 'text-domain') .'</label>';
    $remote_control          = get_post_meta($meta_id->ID, 'remote_control', true);
    $outline                .= '<input type="textarea" name="remote_control" id="remote_control" class="remote_control" value="'. esc_attr($remote_control) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="quiet_speed_fan" style="width:150px; display:inline-block;">'. esc_html__('Quiet 3 Speed Fan', 'text-domain') .'</label>';
    $quiet_speed_fan         = get_post_meta($meta_id->ID, 'quiet_speed_fan', true);
    $outline                .= '<input type="textarea" name="quiet_speed_fan" id="quiet_speed_fan" class="quiet_speed_fan" value="'. esc_attr($quiet_speed_fan) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="air_filter" style="width:150px; display:inline-block;">'. esc_html__('Air Filter', 'text-domain') .'</label>';
    $air_filter              = get_post_meta($meta_id->ID, 'air_filter', true);
    $outline                .= '<input type="textarea" name="air_filter" id="air_filter" class="air_filter" value="'. esc_attr($air_filter) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="whip_attachment" style="width:150px; display:inline-block;">'. esc_html__('Whip Attachment', 'text-domain') .'</label>';
    $whip_attachment         = get_post_meta($meta_id->ID, 'whip_attachment', true);
    $outline                .= '<input type="textarea" name="whip_attachment" id="whip_attachment" class="whip_attachment" value="'. esc_attr($whip_attachment) .'" style="width:100%;height:150px;"/>';

    $outline                .= '<label for="bag_attachment" style="width:150px; display:inline-block;">'. esc_html__('Bag Attachment', 'text-domain') .'</label>';
    $bag_attachment          = get_post_meta($meta_id->ID, 'bag_attachment', true);
    $outline                .= '<input type="textarea" name="bag_attachment" id="bag_attachment" class="bag_attachment" value="'. esc_attr($bag_attachment) .'" style="width:100%;height:150px;"/>';

    echo $outline;

}


function save_global_notice_meta_box_data($post_id,$attachment){
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (isset($_POST['post_type']) && 'product' != $_POST['post_type']) {
        return;
    }
    if(isset($_POST['device_type'])){
        update_post_meta($post_id, 'device_type', $_POST['device_type']);
    }
    if(isset($_POST['heat_mode'])){
        update_post_meta($post_id, 'heat_mode', $_POST['heat_mode']);
    }
    if(isset($_POST['compare_weight'])){
        update_post_meta($post_id, 'compare_weight', $_POST['compare_weight']);
    }
    if(isset($_POST['compare_height'])){
        update_post_meta($post_id, 'compare_height', $_POST['compare_height']);
    }
    if(isset($_POST['device_runtime'])){
        update_post_meta($post_id, 'device_runtime', $_POST['device_runtime']);
    }
    if(isset($_POST['device_wpa'])){
        update_post_meta($post_id, 'device_wpa', $_POST['device_wpa']);
    }
    if(isset($_POST['glass_pod_system'])){
        update_post_meta($post_id, 'glass_pod_system', $_POST['glass_pod_system']);
    }
    if(isset($_POST['isolated_airpath'])){
        update_post_meta($post_id, 'isolated_airpath', $_POST['isolated_airpath']);
    }
    if(isset($_POST['oven'])){
        update_post_meta($post_id, 'oven', $_POST['oven']);
    }
    if(isset($_POST['heating_element'])){
        update_post_meta($post_id, 'heating_element', $_POST['heating_element']);
    }
    if(isset($_POST['heatup_time'])){
        update_post_meta($post_id, 'heatup_time', $_POST['heatup_time']);
    }
    if(isset($_POST['temprature_display'])){
        update_post_meta($post_id, 'temprature_display', $_POST['temprature_display']);
    }
    if(isset($_POST['temprature_control'])){
        update_post_meta($post_id, 'temprature_control', $_POST['temprature_control']);
    }
    if(isset($_POST['temprature_range'])){
        update_post_meta($post_id, 'temprature_range', $_POST['temprature_range']);
    }
    if(isset($_POST['power'])){
        update_post_meta($post_id, 'power', $_POST['power']);
    }
    if(isset($_POST['charging'])){
        update_post_meta($post_id, 'charging', $_POST['charging']);
    }
    if(isset($_POST['use_while_charging'])){
        update_post_meta($post_id, 'use_while_charging', $_POST['use_while_charging']);
    }
    if(isset($_POST['power_on_delay'])){
        update_post_meta($post_id, 'power_on_delay', $_POST['power_on_delay']);
    }
    if(isset($_POST['custom_session_settings'])){
        update_post_meta($post_id, 'custom_session_settings', $_POST['custom_session_settings']);
    }
    if(isset($_POST['automatic_screen_inversion'])){
        update_post_meta($post_id, 'automatic_screen_inversion', $_POST['automatic_screen_inversion']);    
    }
    if(isset($_POST['dark_mode'])){
        update_post_meta($post_id, 'dark_mode', $_POST['dark_mode']);
    }
    if(isset($_POST['auto_shut_off_timer'])){
        update_post_meta($post_id, 'auto_shut_off_timer', $_POST['auto_shut_off_timer']);
    }
    if(isset($_POST['charging_dock'])){
        update_post_meta($post_id, 'charging_dock', $_POST['charging_dock']);
    }
    if(isset($_POST['max_bowl_size'])){
        update_post_meta($post_id, 'max_bowl_size', $_POST['max_bowl_size']);
    }
    if(isset($_POST['push_top_protection'])){
        update_post_meta($post_id, 'push_top_protection', $_POST['push_top_protection']);
    }
    // if(isset($_POST['arizer_cartridge_system'])){
    //     update_post_meta($post_id, 'arizer_cartridge_system', $_POST['arizer_cartridge_system']);
    // }
    if(isset($_POST['leds'])){
        update_post_meta($post_id, 'leds', $_POST['leds']);
    }
    if(isset($_POST['remote_control'])){
        update_post_meta($post_id, 'remote_control', $_POST['remote_control']);
    }
    if(isset($_POST['quiet_speed_fan'])){
        update_post_meta($post_id, 'quiet_speed_fan', $_POST['quiet_speed_fan']);
    }
    if(isset($_POST['air_filter'])){
        update_post_meta($post_id, 'air_filter', $_POST['air_filter']);
    }
    if(isset($_POST['whip_attachment'])){
        update_post_meta($post_id, 'whip_attachment', $_POST['whip_attachment']);
    }
    if(isset($_POST['bag_attachment'])){
        update_post_meta($post_id, 'bag_attachment', $_POST['bag_attachment']);
    }
    if(isset($_POST['diwp_custom_editor'])){
        update_post_meta($post_id, 'diwp_custom_editor', $_POST['diwp_custom_editor']);
    }
}
add_action('save_post', 'save_global_notice_meta_box_data', 10 , 2);

add_action( 'wp_ajax_first_compare_box', 'first_compare_box' );
add_action( 'wp_ajax_nopriv_first_compare_box', 'first_compare_box' );
function first_compare_box() {
    global $product;
    if(isset($_POST['prod_id'])){
        $prod_id = $_POST['prod_id'];
        $product = wc_get_product( $prod_id );
        //if ($prod_id > 0) {
        if ( $product && is_a( $product, 'WC_Product' ) ) {

            //$product = wc_get_product( $prod_id );
            $data = array(
                'compare_product_id'          => $prod_id,
                'product_title'               => $product->get_name(),
                'product_price'               => $product->get_price_html(),
                'product_link'                => $product->get_permalink(),
                'product_image'               => $product->get_image('full'),
                'device_type'                 => get_post_meta($prod_id, 'device_type', true),
                'heat_mode'                   => get_post_meta($prod_id, 'heat_mode', true),
                'compare_weight'              => get_post_meta($prod_id, 'compare_weight', true),
                'compare_height'              => get_post_meta($prod_id, 'compare_height', true),
                'device_runtime'              => get_post_meta($prod_id, 'device_runtime', true),
                'device_wpa'                  => get_post_meta($prod_id, 'device_wpa', true),
                'glass_pod_system'            => get_post_meta($prod_id, 'glass_pod_system', true),
                'isolated_airpath'            => get_post_meta($prod_id, 'isolated_airpath', true),
                'oven'                        => get_post_meta($prod_id, 'oven', true),
                'heating_element'             => get_post_meta($prod_id, 'heating_element', true),
                'heatup_time'                 => get_post_meta($prod_id, 'heatup_time', true),
                'temprature_display'          => get_post_meta($prod_id, 'temprature_display', true),
                'temprature_control'          => get_post_meta($prod_id, 'temprature_control', true),
                'temprature_range'            => get_post_meta($prod_id, 'temprature_range', true),
                'power'                       => get_post_meta($prod_id, 'power', true),
                'charging'                    => get_post_meta($prod_id, 'charging', true),
                'use_while_charging'          => get_post_meta($prod_id, 'use_while_charging', true),
                'power_on_delay'              => get_post_meta($prod_id, 'power_on_delay', true),
                'custom_session_settings'     => get_post_meta($prod_id, 'custom_session_settings', true),
                'automatic_screen_inversion'  => get_post_meta($prod_id, 'automatic_screen_inversion', true),
                'dark_mode'                   => get_post_meta($prod_id, 'dark_mode', true),
                'auto_shut_off_timer'         => get_post_meta($prod_id, 'auto_shut_off_timer', true),
                'charging_dock'               => get_post_meta($prod_id, 'charging_dock', true),
                'max_bowl_size'               => get_post_meta($prod_id, 'max_bowl_size', true),
                'push_top_protection'         => get_post_meta($prod_id, 'push_top_protection', true),
                // 'arizer_cartridge_system'     => get_post_meta($prod_id, 'arizer_cartridge_system', true),
                'leds'                        => get_post_meta($prod_id, 'leds', true),
                'remote_control'              => get_post_meta($prod_id, 'remote_control', true),
                'quiet_speed_fan'             => get_post_meta($prod_id, 'quiet_speed_fan', true),
                'air_filter'                  => get_post_meta($prod_id, 'air_filter', true),
                'whip_attachment'             => get_post_meta($prod_id, 'whip_attachment', true),
                'bag_attachment'              => get_post_meta($prod_id, 'bag_attachment', true),
                'diwp_custom_editor'          => get_post_meta($prod_id, 'diwp_custom_editor', true),
                //'product_variation'           => $html,
            );
            return wp_send_json( $data );
            wp_die();
        } else {
            echo "error";
            wp_send_json_error();
            wp_die();
        }
    }
}

add_action( 'wp_ajax_second_compare_box', 'second_compare_box' );
add_action( 'wp_ajax_nopriv_second_compare_box', 'second_compare_box' );
function second_compare_box() {
    if(isset($_POST['prod_id'])){
        $prod_id = $_POST['prod_id'];
        if ($prod_id > 0) {
            $product         = wc_get_product( $prod_id );
            $data = array(
                'compare_product_id'             => $prod_id,
                'product_title'                  => $product->get_name(),
                'product_price'                  => $product->get_price_html(),
                'product_link'                   => $product->get_permalink(),
                'product_image'                  => $product->get_image('full'),
                'device_type'                    => get_post_meta($prod_id, 'device_type', true),
                'heat_mode'                      => get_post_meta($prod_id, 'heat_mode', true),
                'compare_weight'                 => get_post_meta($prod_id, 'compare_weight', true),
                'compare_height'                 => get_post_meta($prod_id, 'compare_height', true),
                'device_runtime'                 => get_post_meta($prod_id, 'device_runtime', true),
                'device_wpa'                     => get_post_meta($prod_id, 'device_wpa', true),
                'glass_pod_system'               => get_post_meta($prod_id, 'glass_pod_system', true),
                'isolated_airpath'               => get_post_meta($prod_id, 'isolated_airpath', true),
                'oven'                           => get_post_meta($prod_id, 'oven', true),
                'heating_element'                => get_post_meta($prod_id, 'heating_element', true),
                'heatup_time'                    => get_post_meta($prod_id, 'heatup_time', true),
                'temprature_display'             => get_post_meta($prod_id, 'temprature_display', true),
                'temprature_control'             => get_post_meta($prod_id, 'temprature_control', true),
                'temprature_range'               => get_post_meta($prod_id, 'temprature_range', true),
                'power'                          => get_post_meta($prod_id, 'power', true),
                'charging'                       => get_post_meta($prod_id, 'charging', true),
                'use_while_charging'             => get_post_meta($prod_id, 'use_while_charging', true),
                'power_on_delay'                 => get_post_meta($prod_id, 'power_on_delay', true),
                'custom_session_settings'        => get_post_meta($prod_id, 'custom_session_settings', true),
                'automatic_screen_inversion'     => get_post_meta($prod_id, 'automatic_screen_inversion', true),
                'dark_mode'                      => get_post_meta($prod_id, 'dark_mode', true),
                'auto_shut_off_timer'            => get_post_meta($prod_id, 'auto_shut_off_timer', true),
                'charging_dock'                  => get_post_meta($prod_id, 'charging_dock', true),
                'max_bowl_size'                  => get_post_meta($prod_id, 'max_bowl_size', true),
                'push_top_protection'            => get_post_meta($prod_id, 'push_top_protection', true),
                // 'arizer_cartridge_system'        => get_post_meta($prod_id, 'arizer_cartridge_system', true),
                'leds'                           => get_post_meta($prod_id, 'leds', true),
                'remote_control'                 => get_post_meta($prod_id, 'remote_control', true),
                'quiet_speed_fan'                => get_post_meta($prod_id, 'quiet_speed_fan', true),
                'air_filter'                     => get_post_meta($prod_id, 'air_filter', true),
                'whip_attachment'                => get_post_meta($prod_id, 'whip_attachment', true),
                'bag_attachment'                 => get_post_meta($prod_id, 'bag_attachment', true),
                'diwp_custom_editor'          => get_post_meta($prod_id, 'diwp_custom_editor', true),
            );
            return wp_send_json( $data );
            wp_die();
        } else {
            echo "error";
            wp_send_json_error();
            wp_die();
        }
    }
}

function product_compare_option() {
    $get_product_option = get_option('compare_product_list', true);
    $products = get_posts( array(
        'post_type'   => 'product',
        'numberposts' => -1,
        'post_status' => 'publish',
    ) ); ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php
    echo '<h1>Select products for comparision Option</h1>';
    echo '<form name="compare-product-list-form" id="compare-product-list-form" class="compare-product-list-form">';
        echo '<lable>Select Products:</lable>';
        echo '</br>';
        echo '<select class="js-example-basic-multiple" name="states[]" multiple="multiple" style="height:100px;min-height:100px;">';
            foreach ($products as $product) {
                    if (in_array($product->ID, $get_product_option)) {
                        echo '<option data-id="'.$product->ID.'" value="'.$product->ID.'" selected="selected">"'.$product->post_title.'"</option>';
                    } else {
                        echo '<option data-id="'.$product->ID.'" value="'.$product->ID.'">"'.$product->post_title.'"</option>';
                    }
            }
        echo '</select>';
        echo "</br>";
        echo '<input type="button" id="compare-product-list-btn" value="Submit">';
        echo '<p class="compare-product-success"></p>';
    echo '</form>';

    ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        jQuery(document).ready(function() {
            jQuery('.js-example-basic-multiple').select2({
                placeholder: 'Select an product',
                minimumResultsForSearch: 2
            });
        });
    </script>
    <style>
        form#compare-product-list-form .select2-container--default.select2-container--focus .select2-selection--multiple{min-height: 100px;padding: 15px;margin-bottom: 20px;}
        form#compare-product-list-form {max-width: 650px;width: 100%;background: #fff;padding: 20px;border-radius: 7px;margin-top:30px;}
        form#compare-product-list-form input#compare-product-list-btn {background: green;color: #fff;border: 1px solid #fff;padding: 8px 20px;font-weight: 600;letter-spacing: 1px;}
        form#compare-product-list-form lable {font-weight: 600;font-size: 18px;display:block;}
        form#compare-product-list-form .select2-container {width: 100% !important;}
        body.wp-admin.woocommerce_page_product_compare_option .select2-container .select2-selection--multiple {height: 100px;padding: 15px;margin-bottom: 20px;}
    </style>
<?php
}

add_action( 'wp_ajax_compare_product_list', 'compare_product_list' );
add_action( 'wp_ajax_nopriv_compare_product_list', 'compare_product_list' );
function compare_product_list() {
    $compare_product_list = $_POST['selected_product'];
    if(!empty($compare_product_list)) {
        update_option( 'compare_product_list', $compare_product_list );
    }
    wp_die();
}

//Start function for display product reviews on Product Compare page 
add_action( 'wp_ajax_first_compare_box_review', 'first_compare_box_review' );
add_action( 'wp_ajax_nopriv_first_compare_box_review', 'first_compare_box_review' );
function first_compare_box_review() {
    global $product;
    if(isset($_POST['prod_id'])){
        $prod_id = $_POST['prod_id'];
        $comparereviewsfirst = '';
            $dataArr = array();
            global $wpdb;
            $wp_comment = $wpdb->prefix.'comments';
            $wp_commentmeta = $wpdb->prefix.'commentmeta';
            
            $raw_reviews = $wpdb->get_results("SELECT *
            FROM $wp_comment
            WHERE comment_post_ID = $prod_id  AND comment_approved = '1' 
            ORDER BY comment_ID Desc limit 5");
            $comparereviewsfirst .= '<div id="reviews" class="review-carousel first">';
            foreach ($raw_reviews as $review) {
                
                $per_post = unserialize($review->meta_value);
                $newArray = array_slice($per_post, 0, 5, true);
                $comparereviewsfirst .= '<div class="item">';
                $comparereviewsfirst .= '<div class="review-containt">';
                $get_reviews_title = $wpdb->get_results("SELECT *
                FROM $wp_commentmeta
                WHERE comment_id = $review->comment_ID AND meta_key = 'wcpr_review_title'");
                foreach($get_reviews_title as $row){
                    $comparereviewsfirst .= '<h6>'.$row->meta_value.'</h6>';
                }
                $comparereviewsfirst .= '<p class="review-detail">'.wp_trim_words($review->comment_content, 50, null).'</p>';
                $comparereviewsfirst .=  '<p class="review-username">'.$review->comment_author.'</p>';
                $comparereviewsfirst .=  '</div>';
                $comparereviewsfirst .= '</div>';
            }
            $comparereviewsfirst .= '</div>';

            echo $comparereviewsfirst;
            exit();
    }
}
//End function for display product reviews on Product Compare page

//Start function for display product reviews on Product Compare page 
add_action( 'wp_ajax_second_compare_box_review', 'second_compare_box_review' );
add_action( 'wp_ajax_nopriv_second_compare_box_review', 'second_compare_box_review' );
function second_compare_box_review() {
    global $product;
    if(isset($_POST['prod_id'])){
        $prod_id = $_POST['prod_id'];
        $comparereviewssecond = '';
            $dataArr = array();
            global $wpdb;
            $wp_comment = $wpdb->prefix.'comments';
            $wp_commentmeta = $wpdb->prefix.'commentmeta';
            
            $raw_reviews = $wpdb->get_results("SELECT *
            FROM $wp_comment
            WHERE comment_post_ID = $prod_id  AND comment_approved = '1' 
            ORDER BY comment_ID Desc limit 5");
            $comparereviewssecond .= '<div id="reviews" class="review-carousel second">';
            foreach ($raw_reviews as $review) {
                
                $per_post = unserialize($review->meta_value);
                //$newArray = array_slice($per_post, 0, 5, true);
        
                
                //foreach ($newArray as $newArray) {
                    $comparereviewssecond .= '<div class="item">';
                    $comparereviewssecond .= '<div class="review-containt">';
                    $get_reviews_title = $wpdb->get_results("SELECT *
                    FROM $wp_commentmeta
                    WHERE comment_id = $review->comment_ID AND meta_key = 'wcpr_review_title'");
                    foreach($get_reviews_title as $row){
                        //echo "<pre>";print_r($row);
                    $comparereviewssecond .= '<h6>'.$row->meta_value.'</h6>';
                    }
                    //$comparereviewsfirst .= '<h6>'.$output.'</h6>';
                    //$comparereviewsfirst .= '<p>'.$newArray['rate'].'</p>';
                    $comparereviewssecond .= '<p class="review-detail">'.wp_trim_words($review->comment_content, 50, null).'</p>';
                    $comparereviewssecond .=  '<p class="review-username">'.$review->comment_author.'</p>';
                    $comparereviewssecond .=  '</div>';
                    $comparereviewssecond .= '</div>';
                //}
                
            } 
           $comparereviewssecond .= '</div>';
           echo $comparereviewssecond;
            exit();
    }
}
//End function for display product reviews on Product Compare page

add_action( 'woocommerce_before_calculate_totals', 'adjust_cart_coupon', 10, 1);
function adjust_cart_coupon( $cart_object) {
    global $woocommerce;

    if ( is_admin() && ! defined( 'DOING_AJAX' ) ){
        return;
    }

    $coupon = False;

    if ($coupons = WC()->cart->get_applied_coupons()  == False ) {
        $coupon = False;
    } else {
        foreach ( WC()->cart->get_applied_coupons() as $code ) {
            $coupons1 = new WC_Coupon( $code );
            if ($coupons1->type == 'fixed_product'){
                $coupon = True;
            }
        }
    }

    if ($coupon == True){
        foreach ( $cart_object->get_cart() as $cart_item ){
            $product_id   = $cart_item['product_id'];
            $product = wc_get_product($product_id );
            $terms = get_the_terms ( $product_id, 'product_cat' );
            
            if ( $product->is_type( 'variable' ) ) {
                $marks = array(641,628,17,117,54,55,151,57,62,61,63,137,678,663,665,86,104,116,122);
                foreach ( $terms as $term ) {
                    if (in_array($term->term_id, $marks)) {
                        $price = $cart_item['data']->regular_price;
                        $cart_item['data']->set_price( $price );
                    } 
                }
            }
        }
    }
}

add_action( 'woocommerce_thankyou', 'bbloomer_conversion_tracking_thank_you_page' );
function bbloomer_conversion_tracking_thank_you_page() {
   ?>
    <img src='https://ads.ecigmedia.com/convtrack.spark?MID=165395&BID=520729912' width='1' height='1' border='0' />
    <img src='https://ads.ecigmedia.com/convtrack.spark?MID=165395&BID=520729914' width='1' height='1' border='0' />
    <img src='https://ads.ecigmedia.com/convtrack.spark?MID=165395&BID=520729915' width='1' height='1' border='0' />
    <img src='https://ads.ecigmedia.com/convtrack.spark?MID=165395&BID=520729913' width='1' height='1' border='0' />
   <?php
}

/* Add body class in .com site start */
add_filter( 'body_class', 'webroom_add_body_class' );
function webroom_add_body_class( $classes ) {

    $user = wp_get_current_user();
    $site_url = site_url();
    if ($site_url == "https://arizer.com") {
        $classes[] = 'custom-popup-chat us-panel'; 
    }
    if( $site_url == "https://arizer.ca"){
        $classes[] = 'canada-panel'; 
    }
    if( $site_url == "https://arizer.net"){
        $classes[] = 'international-panel'; 
    }
    if( $site_url == "https://arizer.eu"){
        $classes[] = 'eu-panel'; 
    }
    if( $site_url == "https://arizeruk.com"){
        $classes[] = 'uk-panel'; 
    }
    return $classes;
} 
/* Add body class in .com site end */

add_action('wp_footer', function(){ ?>
<?php });

// disable add to cart for bundle item product when it is individual purchase
add_action('woocommerce_single_product_summary', 'remove_product_add_cart_button', 1 );
function remove_product_add_cart_button() {
    global $product;
    $_remove_add_to_cart_button = get_post_meta($product->get_ID(), '_remove_add_to_cart_button');
    if($_remove_add_to_cart_button[0] == 'yes'){
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
    }
}
/* Showing the current year start */
function current_year() {
    $year = date('Y');
    return $year;
}

add_shortcode('dt_year', 'current_year');
/* Showing the current year end */

//custom prices in single and variable products for commercial invoice - START
add_action('woocommerce_product_options_pricing', 'woocommerce_commercial_custom_price');
function woocommerce_commercial_custom_price()
{
    global $woocommerce, $post, $product;
    $product = get_product( $post->ID );
    if( $product->is_type( 'bundle' ) || $product->is_type( 'simple' ) ){
        woocommerce_wp_text_input(
            array(
                'id'                => '_commercial_invoice_price',
                'placeholder'       => 'Commercial Invoice Product Price',
                'label'             => __('Commercial Invoice Product Price', 'woocommerce'),
                'type'              => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );
    }
}
// Save Fields
add_action('woocommerce_process_product_meta', 'woocommerce_commercial_custom_price_save');
function woocommerce_commercial_custom_price_save($post_id)
{
    $_commercial_invoice_price = $_POST['_commercial_invoice_price'];
    $commercial_invoice_price = $_commercial_invoice_price ? $_commercial_invoice_price : 0;
    //if (!empty($_commercial_invoice_price))
    update_post_meta($post_id, '_commercial_invoice_price', esc_attr($commercial_invoice_price));
}
//custom prices in variable products

// Add Variation Settings
add_action( 'woocommerce_variation_options_pricing', 'woocommerce_commercial_custom_variable_price', 10, 3 );
function woocommerce_commercial_custom_variable_price( $loop, $variation_data, $variation ) {
	woocommerce_wp_text_input( 
		array( 
			'id'                => '_commercial_invoice_variable_price[' . $variation->ID . ']', 
			'label'             => __( 'Commercial Invoice Variable Product Price', 'woocommerce' ), 
			'type'              => 'number',
			'value'             => get_post_meta( $variation->ID, '_commercial_invoice_variable_price', true ),
			'custom_attributes' => array(
                'step' 	        => 'any',
                'min'	        => '0'
            )
		)
	);
}
// Save Variation Settings
add_action( 'woocommerce_save_product_variation', 'woocommerce_commercial_custom_variable_price_save', 10, 2 );
function woocommerce_commercial_custom_variable_price_save( $post_id ) {
	$_commercial_invoice_variable_price = $_POST['_commercial_invoice_variable_price'][ $post_id ];
    $commercial_invoice_price = $_commercial_invoice_variable_price ? $_commercial_invoice_variable_price : 0;
	//if( ! empty( $_commercial_invoice_variable_price ) ) {
		update_post_meta( $post_id, '_commercial_invoice_variable_price', esc_attr( $commercial_invoice_price ) );
	//}
}
//custom prices in single and variable products for commercial invoice - END

/* Set Dropdown for select product form Aromatherapy post */
add_action( 'add_meta_boxes', 'botanicals_dropdown_metabox' );
function botanicals_dropdown_metabox() {
    add_meta_box( 
        'botanicals_dropdown',
        __( 'Botanicals Dropdown', 'mytheme_textdomain' ),
        'botanicals_dropdown_display',
        'aromatherapy-post'
    );
}

// botanicals dropdown display
function botanicals_dropdown_display( $post ) {

    wp_nonce_field( basename( __FILE__ ), 'botanicals_dropdown_nonce' );
    $dropdown_value = get_post_meta( get_the_ID(), 'botanicals_dropdown', true ); ?>
    
    <select name="botanicals_dropdown" id="botanicals_dropdown">
        <option value="">Select Botanicals Product</option>
        <?php
        $prod_categories = array('botanicals', 'air-max-botanicals', 'air2-botanicals', 'arizer-air-botanicals', 'solo-botanicals', 'solo2-botanicals', 'xq2-botanicals', 'extreme-q-botanicals', 'v-tower-botanicals');

        $args = array( 
            'post_type' => 'product', 
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'tax_query' => array(
                'relation' => 'OR',
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => $prod_categories,
                    )
                ),
        );
        $loop = new WP_Query( $args );
        while ( $loop->have_posts() ) : $loop->the_post(); global $product;
            $botanical_product_id = $loop->post->ID;
            $botanical_product_name = $loop->post->post_title; ?>
        
        <option value="<?php echo $botanical_product_id; ?>" <?php if($dropdown_value == $botanical_product_id) echo 'selected'; ?>><?php the_title(); ?></option>
     
        <?php endwhile;  wp_reset_query(); ?>
    </select>
    <?php
  }

// action on saving post
add_action( 'save_post', 'botanicals_dropdown_save' );
function botanicals_dropdown_save( $post_id ) {
    
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return;

    if(isset($_POST['botanicals_dropdown_nonce'])){
        $nonce = $_POST['botanicals_dropdown_nonce'];
            if ( !wp_verify_nonce( $nonce, basename( __FILE__ ) ) )
                return;
    }
    
    if ( isset( $_POST['aromatherapy-post'] ) && 'page' === $_POST['aromatherapy-post'] ) {
        if ( !current_user_can( 'edit_page', $post_id ) )
            return;
    } else {
        if ( !current_user_can( 'edit_post', $post_id ) )
        return;
    }
    if(isset($_POST['botanicals_dropdown'])){
        $new_value = $_POST['botanicals_dropdown'];
        update_post_meta( $post_id, 'botanicals_dropdown',  $new_value);
    }
    
}

function footer_loading(){
    if (is_page('20210049624') ||  is_page('20210016012') || is_page('20211000404')){ ?>
    <script>
    jQuery(document).ready(function ($) {  
    var hashes = window.location.href.slice(window.location.href.indexOf('#'));
        if(hashes){
            var target = hashes;
            $target = jQuery(target);
            jQuery('html, body').stop().animate({
                'scrollTop': $target.offset().top-180
            }, 900, 'swing', function () {
                window.location.hash = target;
            });
        }    
    });
    </script>
<?php }
}
add_action( 'wp_footer', 'footer_loading' ); 

// Custom field for include text field in variable product - START
add_action( 'woocommerce_variation_options_pricing', 'woocommerce_include_text_field', 10, 3 );
function woocommerce_include_text_field( $loop, $variation_data, $variation ) {
    woocommerce_wp_textarea_input( 
        array( 
            'id'                => 'include_text_field[' . $loop . ']', 
            'label'             => __( 'Include Text Field', 'woocommerce' ), 
            'desc_tip'          => 'true',
            'value'             => get_post_meta( $variation->ID, 'include_text_field', true )
        )
    );
}

// Save Variation Settings
add_action( 'woocommerce_save_product_variation', 'woocommerce_include_text_field_save', 10, 2 );
function woocommerce_include_text_field_save( $variation_id, $i ) {
	$include_text_field = $_POST['include_text_field'][ $i ];
	if( isset( $include_text_field ) ) {
		update_post_meta( $variation_id, 'include_text_field', wp_kses_post( $include_text_field ) );
	}
}

// Filtered variable product's descirption
add_filter( 'woocommerce_available_variation', 'woocommerce_include_text_field_variation_data' );
function woocommerce_include_text_field_variation_data( $variations ) {
    $variations['include_text_field'] = '<p>'.get_post_meta( $variations[ 'variation_id' ], 'include_text_field', true ).'</p>';
    $text =  get_post_meta( $variations[ 'variation_id' ], '_variation_description', true );
    
    $words = 22;
    $more = ' ...';
    $variations1 = wp_trim_words( $text, $words, $more );
    
    // $variations['variation_description1'] = '<p>'.$variations1.'</p>';
    $variations['variation_description1'] = '<p>'.get_post_meta( $variations[ 'variation_id' ], '_variation_description', true ).'</p>';
    return $variations;
}
// Custom field for include text field in variable product - END

// defualt short description of product
add_action( 'woocommerce_before_add_to_cart_button', 'default_product_short_description' );
function default_product_short_description(){
    global $product;
    $variable_class ='';
    if(is_product()) {
        if ($product->get_type() == "variable") {
            $variable_class = 'on-clear-selection';
        }
        $product_desc = wp_kses_post($product->get_short_description());
        echo "<div class='woocommerce-product-description woocommerce-variation-description $variable_class'>".$product_desc."</div>";
    }
}


// Hide shipping rates when free shipping is available - start
function my_hide_shipping_when_free_is_available( $rates ) {
	$free = array();
	foreach ( $rates as $rate_id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$free[ $rate_id ] = $rate;
			break;
		}
	}
	return ! empty( $free ) ? $free : $rates;
}
add_filter( 'woocommerce_package_rates', 'my_hide_shipping_when_free_is_available', 100 );
// Hide shipping rates when free shipping is available - end

// description for free shipping - start
add_action( 'woocommerce_after_shipping_rate', 'smdfw_output_shipping_rate_description', 10 );
function smdfw_output_shipping_rate_description( $method ) {
    $site_id = get_current_blog_id();
	$meta_data = $method->get_meta_data();
	if ('free_shipping' === $method->method_id && $site_id == '1')  {
        $description = '<div class="betrs_option_desc">Processing: 4 - 8 business days Shipping: 3 - 7 business days Tracking Included</div>';
		$html        = '<div class="shipping_method_description"><small class="smdfw">' . wp_kses( $description, wp_kses_allowed_html( 'post' ) ) . '</small></div>';
		echo apply_filters( 'smdfw_description_output_html', $html, $description, $method );
	}
}
// description for free shipping - end

/* Australia shipping post for .net site start */
if ( is_admin() ) { 
    add_action('add_meta_boxes', 'australia_add_meta_boxes');

    if (! function_exists('australia_add_meta_boxes')) {
        function australia_add_meta_boxes()
        {
            $site_id = get_current_blog_id();
            if ($site_id == 5) {
                add_meta_box('australia_fields', __('Australia tracking number', 'woocommerce'), 'australia_fields_for_packaging', 'shop_order', 'side', 'core');
            }
        }
    }
}

// Adding Meta field in the meta container admin shop_order pages
if (! function_exists('australia_fields_for_packaging')) {
    function australia_fields_for_packaging()
    {
        global $post;
        $meta_field_data = get_post_meta($post->ID, '_australia_tracking', true) ? get_post_meta($post->ID, '_australia_tracking', true) : '';
        echo '<input type="hidden" name="_australia_tracking_field_nonce" value="' . wp_create_nonce() . '">
        <p style="border-bottom:solid 1px #eee;padding-bottom:13px;">
            <label><strong>Enter Tracking Number:</strong></label>
            <input type="text" style="width:250px;";" name="australia_tracking" placeholder="' . $meta_field_data . '" value="' . $meta_field_data . '"></p>';
    }
}

// Save the data of the Meta field
add_action('save_post', 'save_australia_tracking_fields', 10, 1);
if (! function_exists('save_australia_tracking_fields')) {
    function save_australia_tracking_fields($post_id)
    {
        // Check if our nonce is set.
        if (! isset($_POST[ '_australia_tracking_field_nonce' ])) {
            return $post_id;
        }
        $nonce = $_REQUEST[ '_australia_tracking_field_nonce' ];

        //Verify that the nonce is valid.
        if (! wp_verify_nonce($nonce)) {
            return $post_id;
        }

        // If this is an autosave, our form has not been submitted, so we don't want to do anything.
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return $post_id;
        }

        // Check the user's permissions.
        if ('page' == $_POST[ 'post_type' ]) {
            if (! current_user_can('edit_page', $post_id)) {
                return $post_id;
            }
        } else {
            if (! current_user_can('edit_post', $post_id)) {
                return $post_id;
            }
        }
        
        if (isset($_POST[ 'australia_tracking' ]) && !empty($_POST[ 'australia_tracking' ]) ) {
            if( isset($_POST['post_ID'])){
                $post_id = $_POST['post_ID'];
            }
            update_post_meta($post_id, '_australia_tracking', $_POST[ 'australia_tracking' ]);
            $australia_tracking     = get_post_meta($post_id, '_australia_tracking', true);
            
        }
    }
}

/* Create placeholder for the .net site shipping method email start  */
function wpa_filter_email_format_string( $string, $email ) {
    $method = "";
    $tracking_no = "";
    $tracking_btn = "";
    $order = $email->object;
    $order_status = ''; 

    $order_id                = ( WC()->version < '2.7.0' ) ? $order->id : $order->get_id();
    if ( $order ) {
        $order_status            = $order->get_status();
    }
    
    $colissimo_tracking      = get_post_meta($order_id, '_colissimo_tracking', true);
    $australia_tracking      = get_post_meta($order_id, '_australia_tracking', true);
    if($order_status == 'wty-shpd-intl'){ // Warranty - Shipped Order Status
        if ($colissimo_tracking != '') {
            $method = "Colissimo";
            $tracking_no =  '<span style="color: #225fac;">'.$colissimo_tracking.'</span>';
            $tracking_btn = '<p style="margin: 30px 0px !important;"><a href="https://track.aftership.com/trackings?courier=colissimo&tracking-numbers='.$colissimo_tracking.'" target="_blank" style="background: #225FAC;color: #fff;padding: 15px 30px;word-spacing: 2px;text-decoration: none;border-radius: 5px;">Track My Order</a></p>';
        } else {
            $method = "Australia Post";
            $tracking_no = '<span style="color: #225fac;">'.$australia_tracking.'</span>';
            $tracking_btn = '<p style="margin: 30px 0px !important;"><a href="https://auspost.com.au/mypost/track/#/details/'.$australia_tracking.'" target="_blank" style="background: #225FAC;color: #fff;padding: 15px 30px;word-spacing: 2px;text-decoration: none;border-radius: 5px;">Track My Order</a></p>';
        } 
    }
    // Add new placeholders
    $new_placeholders = array(
        '{_shipping_name}'       => $method,    
        '{_tracking_no}'       => $tracking_no,    
        '{_tracking_btn}'       => $tracking_btn,    
    );
    // return the string with new placeholder replacements
    return str_replace( array_keys( $new_placeholders ), array_values( $new_placeholders ), $string );
}
add_filter( 'woocommerce_email_format_string' , 'wpa_filter_email_format_string', 20, 2 );

/* Create placeholder for the .net site shipping method email end  */

/* HS Code start */
add_action('woocommerce_product_options_advanced', 'woocommerce_hs_code');
function woocommerce_hs_code()
{
    global $woocommerce, $post, $product;
    $product = get_product( $post->ID );
        woocommerce_wp_text_input(
            array(
                'id'                => 'hs_code',
                'placeholder'       => 'HS Code',
                'label'             => __('HS Code', 'woocommerce'),
                'type'              => 'text',
                'custom_attributes' => array(
                    'step'          => 'any',
                    'min'           => '0'
                )
            )
        );
}
// Save Fields
add_action('woocommerce_process_product_meta', 'woocommerce_hs_code_save');
function woocommerce_hs_code_save($post_id)
{
    $hs_code = $_POST['hs_code'];
    if (!empty($hs_code))
        update_post_meta($post_id, 'hs_code', esc_attr($hs_code));
}
/* HS Code start */

/* Commodity Name start */ 
add_action('woocommerce_product_options_advanced', 'woocomerce_country_of_origin');
function woocomerce_country_of_origin()
{
    global $woocommerce, $post, $product;
    $product = get_product( $post->ID );
        woocommerce_wp_textarea_input(
            array(
                'id'                => 'commodity_name',
                'placeholder'       => 'Commodity Name',
                'label'             => __('Commodity Name ', 'woocommerce'),
                'type'              => 'text',
                'custom_attributes' => array(
                    'step'          => 'any',
                    'maxlength'     => '400'
                )
            )
        );
}
// Save Fields
add_action('woocommerce_process_product_meta', 'woocommerce_country_of_origin_save');
function woocommerce_country_of_origin_save($post_id)
{
    // Save variable commercial product price
    $commodity_name = $_POST['commodity_name'] ? $_POST['commodity_name'] : 'Electrothermic Appliance / Domestic';
    if (!empty($commodity_name))
        update_post_meta($post_id, 'commodity_name', esc_attr($commodity_name));
}
/* Commodity Name end */ 


/* Country Of Origin  start */ 
add_action('woocommerce_product_options_advanced', 'woocomerce_commodity_name');
function woocomerce_commodity_name()
{
    global $woocommerce, $post, $product;
    $product = get_product( $post->ID );
        $countries_obj   = new WC_Countries();
        $countries   = $countries_obj->__get('countries');
        woocommerce_wp_select(
            array(
                'id'                => 'country_of_origin',
                'placeholder'       => 'Country Of Origin ',
                'label'             => __('Country Of Origin', 'woocommerce'),
                'options'           => $countries
            )
        );
}
// Save Fields
add_action('woocommerce_process_product_meta', 'woocommerce_commodity_name_save');
function woocommerce_commodity_name_save($post_id)
{
    $country_of_origin = $_POST['country_of_origin'];
    if (!empty($country_of_origin))
        update_post_meta($post_id, 'country_of_origin', esc_attr($country_of_origin));
}
/* Country Of Origin end */ 

// Sendy form submission of wholesale page
add_action('gform_after_submission_4', 'post_to_third_party', 10, 2); // Gravity Form ID .net site
add_action('gform_after_submission_3', 'post_to_third_party', 10, 2); // Gravity Form ID .ca site
add_action('gform_after_submission_5', 'post_to_third_party', 10, 2); // Gravity Form ID .com site
function post_to_third_party($entry, $form)
{
    $site_id = get_current_blog_id();

    $endpoint_url = 'https://arizer.com/sendy/';
    if($site_id == 1){
        $list = 'B64FLSGl7JprZGkc44T5EA'; // Arizer USA list - COM
    } else if($site_id ==2){
        $list = 'h3Mhz5JklMT4X1YiX6lVtg'; // Arizer Canada list - CA
    } else if($site_id ==8){
        $list = 'H5gIaBqHe3m64TYFaOHWyw'; // Arizer EU list - EU
    } else if($site_id == 5){
        $list = 'xNr7wg8m892SaGN1oI1BxJKA'; // Arizer International list - Internation
    } else if($site_id == 9){
        $list = 'ARmAeLqsbod55aQGB5W1kw'; // Arizer UK list - UK
    } 
    //$list = '1I7hdRSlt4CURt1EBPdFmQ'; // Arizer Wholesale list
    $api_key = 'xVGsrjMPNyDoFK75vMj3';
    
    if($site_id == 5){ // international site
        $postdata = http_build_query(
            array(
            'name'                          => $entry[3]." ".$entry[8], // First and Last Name
            'email'                         => $entry[4],
            'RegisteredBusinessName'        => $entry[5],
            'RegisteredBusinessNumber'      => $entry[14],
            'PhoneNumber'                   => $entry[9],
            'ShippingAddress'               => $entry[10],
            'Stock/CarryArizerProducts'     => $entry[11],
            'EstimatedqtyPurchasedp/m'      => $entry[12],
            'list'                          => $list,
            'api_key'                       => $api_key,
            'referrer'                      => site_url(),
            'boolean'                       => 'true'
            )
        );
    } else {
        $postdata = http_build_query(
            array(
            'name'                          => $entry[3]." ".$entry[8], // First and Last Name
            'email'                         => $entry[4],
            'RegisteredBusinessName'        => $entry[5],
            'RegisteredBusinessNumber'      => $entry[9],
            'PhoneNumber'                   => $entry[10],
            'ShippingAddress'               => $entry[12],
            'Stock/CarryArizerProducts'     => $entry[13],
            'EstimatedqtyPurchasedp/m'      => $entry[14],
            'list'                          => $list,
            'api_key'                       => $api_key,
            'referrer'                      => site_url(),
            'boolean'                       => 'true'
            )
        );
    }

    $opts = array('http' => array('method'  => 'POST', 'header'  => 'Content-type: application/x-www-form-urlencoded', 'content' => $postdata));
    
    $context  = stream_context_create($opts);
    $result = file_get_contents($endpoint_url.'/subscribe', false, $context);  
}

add_action('wp_footer', function(){ ?>
<div id="dialog" class="add_Cart_validation_msg"></div>
<?php 
    $site_id = get_current_blog_id();
    global $sitepress; 
    /*if($site_id == 8) {
        $current_language = $sitepress->get_current_language();
        if($current_language == 'de'){ ?>
            <script>
                jQuery(document).ready(function(){
                    // CWS edit - display error if no reviews
                    if (jQuery('#woocommerce-photo-reviews-shortcode-2').find('.cmr_reviews_list').length == 0){
                        jQuery('#woocommerce-photo-reviews-shortcode-2').append('<div class="no_reviews">Es sind noch keine Bewertungen vorhanden! <span>Seien Sie der Erste, der eine Bewertung abgibt.</span></div>');
                    }
                });
            </script>
        <?php } else { ?>
            <script>
                jQuery(document).ready(function(){
                    // CWS edit - display error if no reviews
                    if (jQuery('#woocommerce-photo-reviews-shortcode-2').find('.cmr_reviews_list').length == 0){
                        jQuery('#woocommerce-photo-reviews-shortcode-2').append('<div class="no_reviews">There are currently no reviews to display! <span>Be the first to leave a review.</span></div>');
                    }
                });
            </script>
        <?php }
    } elseif($site_id == 9) {
        
    } else { ?>
        <script>
                jQuery(document).ready(function(){
                    // CWS edit - display error if no reviews
                    if (jQuery('#woocommerce-photo-reviews-shortcode-2').find('.cmr_reviews_list').length == 0){
                        jQuery('#woocommerce-photo-reviews-shortcode-2').append('<div class="no_reviews 123123">There are currently no reviews to display! <span>Be the first to leave a review.</span></div>');
                    }
                });
            </script>
    <?php }*/ ?>
<script>
    jQuery(document).ready(function(){

        var selected_temp_id = jQuery('.wps_wgm_selected_temp').val();
        if( selected_temp_id == '20210520204' || selected_temp_id == '20210513388' || selected_temp_id == '20210157965' || selected_temp_id == '20210157957' || selected_temp_id == '20211040649' || selected_temp_id == '20211040641'){
            jQuery('.gift_card_banner').addClass('giftcard_top_msg');
        } else {
            jQuery('.gift_card_banner').removeClass('giftcard_top_msg');
        }
        // gift card start
            if (jQuery("body").hasClass("wgm_gift_card")) {
                jQuery('.single_add_to_cart_button').on('click', function(){
                    if(jQuery('#wps_wgm_error_notice ul').has("li").length >=0 ) {
                        jQuery('span.loader').hide();
                    } else {
                        jQuery('span.loader').show();
                    }
                });
            }
            
            jQuery('#wps_send_now').click(function() {
                if (jQuery(this).is(':checked')) {
                    jQuery('#wps_uwgc_send_date').datepicker('setDate', 'today');
                    jQuery( "#wps_uwgc_send_date" ).datepicker( "option", "disabled", true );
                    jQuery('#wps_uwgc_send_date').addClass('dp-disabled');
                    jQuery('.wps_select_date').addClass('dp-disabled');
                } else {
                    jQuery( "#wps_uwgc_send_date" ).datepicker( "disable" );
                    jQuery( "#wps_uwgc_send_date" ).datepicker( "option", "disabled", false );
                    jQuery('#wps_uwgc_send_date').removeClass('dp-disabled');
                    jQuery('.wps_select_date').removeClass('dp-disabled');
                }
            });

            jQuery( ".wps_gift_card_theme" ).on( "change", function() {
                //console.log("on change event fire");
                var select_temp = jQuery(this).val();
                var product_id = jQuery('.wps_wgm_hidden_pro_id').val();
                //if( select_temp == '20210520204' || select_temp == '20210513388'){
                if( select_temp == '20210520204' || select_temp == '20210513388' || select_temp == '20210157965' || select_temp == '20210157957' || select_temp == '20211040649' || select_temp == '20211040641'){
                    jQuery('.gift_card_banner').addClass('giftcard_top_msg');
                } else {
                    jQuery('.gift_card_banner').removeClass('giftcard_top_msg');
                }
                jQuery('input#wps_wgm_selected_temp').val(select_temp);
                jQuery('.giftcard_loader').show();
                jQuery('.gift_card_banner').addClass('gift_loader');
                jQuery('.selected_val').removeAttr('selected');
                jQuery('.selected_val').removeClass('selected_val');
                if ('#wps_gift_card_theme option[value="' + select_temp + '"]') {
                    jQuery('#wps_gift_card_theme option[value="' + select_temp + '"]').attr('selected', 'selected');
                    jQuery('#wps_gift_card_theme option[value="' + select_temp + '"]').addClass('selected_val');
                }

                jQuery.ajax({
                    url : get_template_image.ajax_url,
                    type: 'POST',
                    data: {
                        action  : 'get_template_image',
                        select_temp : select_temp,
                        product_id: product_id,
                    },
                    success : function( response ) {
                        jQuery(".tpl_featured_img").attr("src",response);
                        jQuery('.giftcard_loader').hide();
                        jQuery('.gift_card_banner').removeClass('gift_loader');
                    }
                });
            } );
            
            jQuery(".wps_wgm_to_name").keyup(function(){
                var sender_from_name = jQuery(this).val();
                var from_name = "<p>To "+sender_from_name+",</p>";
                jQuery('.gift_card_from_name p').replaceWith(from_name);
            });
            
            jQuery(".wps_wgm_from_name").keyup(function(){
                var conceptName = jQuery('#wps_from_salutation').find(":selected").val();
                var sender_to_name = jQuery(this).val();
                var to_name = "<p>"+ conceptName +"&nbsp;"+ sender_to_name+"</p>";
                jQuery('.gift_card_to_name p').replaceWith(to_name);
                jQuery('input.hidden_to_name').val(sender_to_name);
            });
            
            jQuery( ".wps_from_salutation" ).on( "change", function() {
                var from_salutation = jQuery(this).val();
                var sender_to_name = jQuery('input.hidden_to_name').val();
                var to_name = "<p>"+ from_salutation +"&nbsp;"+ sender_to_name+"</p>";
                jQuery('.gift_card_to_name p').replaceWith(to_name);
            });

            jQuery(".wps_wgm_message").keyup(function(){
                var sender_message = jQuery(this).val();
                var giftcard_message = "<p>"+ sender_message.substring(0,120) +"</p>";
                jQuery('.gift_card_message p').replaceWith(giftcard_message);
            });

            jQuery(".customer_input_price").keyup(function(){
                var input_price = jQuery(this).val();
                jQuery('input.wps_wgm_price').val(input_price);
            });

            jQuery('.customer_input_price').on("click", function(){
                //jQuery('.wps_uwgc_price_button').css('border', '1px solid #535353');
                jQuery('p.wps_wgm_section.selected_price_type').css('border', '1px solid #faaf00');
                jQuery('label.select_custom_amt').css('border', '1px solid #535353');
                jQuery('.wps_uwgc_price_button').css('color', '#8e8e8e');
            });
            
            jQuery('.wps_uwgc_price_button').on("click", function(){
                jQuery('input.customer_input_price').val(0);
                jQuery('p.wps_wgm_section.selected_price_type').css('border', '1px solid #535353');
            });
            // gift card end

        jQuery("#shipping_state option[value='AK']").hide();
        jQuery("#shipping_state option[value='HI']").hide();

        jQuery( "#billing_state" ).change(function() {
            //console.log("value"+this.value);
            if (this.value === 'HI' || this.value === 'AK') {
                jQuery('#ship-to-same-address-checkbox').prop("checked", false);
                jQuery('#ship-to-different-address-checkbox').prop("checked", true);
                jQuery(".next_step1").addClass('tmp');
                jQuery('.ship-different-address1').hide();
                
                jQuery("#shipping_state option[value='AK']").hide();
                jQuery("#shipping_state option[value='HI']").hide();
                
                jQuery(".tmp").click(function(){
                    jQuery('input[type=radio][name=ship_to_different_address]').filter('[value="1"]').trigger('click');
                });
                jQuery(".shipping_address").show();
            } else {
                jQuery(".next_step1").removeClass('tmp');
                jQuery('.ship-different-address1').show();
            }
        });

        jQuery(".prev_step2").click(function(){
            jQuery(".next_step1").removeClass('tmp');
        });

        jQuery("#section_1 .next_step1").click(function(){
            if (jQuery('input[type=radio][name=ship_to_different_address]').filter('[value="1"]').attr('checked', true)) {
                jQuery("#shipping_state option[value='AK']").hide();
                jQuery("#shipping_state option[value='HI']").hide();
            } else {
            // jQuery("#shipping_state option[value='AK']").show();
            // jQuery("#shipping_state option[value='HI']").show();
            }
        });
        
        // CWS edit - change position of element
        jQuery("#wcpr_comment_form > p.form-submit").wrap("<div class='cws_review_submit'></div>");
        jQuery('.woo-comment-captcha').addClass('woo-login-captcha');
        jQuery(".woo-login-captcha").insertBefore(".cws_review_submit");
        jQuery(".cws_msg_wrapper").insertBefore(".wcpr-comment-form-title");
        jQuery(".cws_review_submit_loader").insertAfter(".cws_review_submit");

        // CWS edit - display error if no reviews

        if (jQuery('#woocommerce-photo-reviews-shortcode-2').find('.cmr_reviews_list').length == 0){

            jQuery('#woocommerce-photo-reviews-shortcode-2').append('<div class="no_reviews">There are currently no reviews to display! <span>Be the first to leave a review.</span></div>');

        }

        // CWS edit - remove duplicate recptcha
        jQuery('.woo-login-captcha').not(':eq(0)').remove();
        
        // CWS edit - change active tab once review submitted
        setTimeout(function () {
            var successUrl = window.location.href.substring(window.location.href.lastIndexOf('#') + 1);
            console.log()
            if (successUrl == 'customer-reviews') {
                jQuery('.elementor-tabs-wrapper div:eq(1)').trigger( 'click' );
            }
        }, 1500);
        
        // Product Compare
        //jQuery('.cart_full_section > .compare_btn').on('click', function(){
        jQuery('.compare_btn').on('click', function(){
            //console.log("click");
            //var Compare_URL = jQuery('.cart_full_section > .compare_btn').attr('href');
            var Compare_URL = jQuery('.compare_btn').attr('href');
            var Current_URL = localStorage.getItem("Compare_URL");
            if (Current_URL != null) {
                var Merge_URL = Current_URL+ "," +Compare_URL;
            } else {
                var Merge_URL = Compare_URL;
            }
            localStorage.setItem("Compare_URL", Merge_URL);
        });

        // Welcome popup submit button click generate random coupon send to subscribe user start
        jQuery(".welcome_popup_form .gform_button.button").on('click', function(){
            var site_id = jQuery('.global_site_id').val();
            const characters ='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = ' ';
            const charactersLength = characters.length;
            for ( let i = 0; i < 10; i++ ) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }
            
            var rand_coupon = result;
            jQuery('input[name="input_2"]').val(rand_coupon);
        });
        // Welcome popup submit button click generate random coupon send to subscribe user end
        // Remove local storage on browser window/tab is closed Compare product
        /*window.addEventListener('beforeunload', function (e) {
            localStorage.removeItem('Compare_URL');
        });*/
        window.onbeforeunload = function (e) {
            window.onunload = function () {
                    window.localStorage.isMySessionActive = "false";
            }
            return undefined;
        };

        window.onload = function () {
                    window.localStorage.isMySessionActive = "true";
        };
    });
</script>

<?php });

// add subpage under the woocommerce photo review for adding multiple admin email metabox

add_action('admin_init', 'register_multi_admin_email_settings');
function register_multi_admin_email_settings()
{
    register_setting('multi_admin_email_settings', 'multi_admin_email_setting');
}

add_action( 'admin_menu', 'cws_admin_notification_menu', 9999 ); 
function cws_admin_notification_menu() {
    add_submenu_page(
        'woocommerce-photo-reviews',
        __('Admin Notification', 'arizer'),
        __('Admin Notification', 'arizer'),
        'manage_options',
        'cws_admin_notification',
        'cws_multi_email_submenu_page_callback',
    );
}
function cws_multi_email_submenu_page_callback()
{
    $multi_admin_email_setting = get_option('multi_admin_email_setting');
    ?>
    <div class="wrap">              
        <form method="POST" id="multi_admin_email" action="options.php">
            <?php
                settings_fields('multi_admin_email_settings');
            ?>
            <h2><?php echo __('Add Email Address', 'arizer'); ?></h2>
            <table class="form-table cws-setting-box"> 
                <tbody>
                    <tr>
                        <th scope="row" style="width: 150px">
                            <label>
                                <?php echo esc_html__('Add Email Address:', 'arizer') ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="multi_admin_email_setting[admin_emails]" style="width:45%" rows="6"><?php echo ( isset($multi_admin_email_setting['admin_emails']) && !empty($multi_admin_email_setting['admin_emails']) ) ? $multi_admin_email_setting['admin_emails'] : '' ?></textarea>
                            <div class="cleafix">
                            <span class="help-block">Please add one email per line.</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding-left: 0">
                            <p class="submit"><input type="submit" class="button-primary margin_button" name="multi_admin_email_save" value="Save" /></p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <?php
            if (isset($_GET['settings-updated']) == 'true') {
                echo '<div style="color: green; border: 1px solid; width: auto; display: inline-block; padding: 10px 120px; font-weight: 600;">Emails successfully saved.</div>';
            }
            ?>
        </form>
    </div>
    <?php
}

// CWS edit - filter the email list for admin
function cws_comment_moderation_recipients( $emails, $comment_id ) {

    $emails = array();
    $multi_admin_email_setting = get_option('multi_admin_email_setting');
    
    if (isset($multi_admin_email_setting['admin_emails']) && !empty($multi_admin_email_setting['admin_emails'])) {
        $email = $multi_admin_email_setting['admin_emails'];
        $emails = explode("\n", str_replace("\r", "", $email));
    }
    return $emails;
}
add_filter( 'comment_moderation_recipients', 'cws_comment_moderation_recipients', 11, 2 );

// CWS edit - filter comment email subject
function cws_comment_notification_subject_filter( $subject, $comment_id ){

	$subject = "There is a new review pending approval";
	return $subject;
}
add_filter( 'comment_moderation_subject', 'cws_comment_notification_subject_filter', 10, 2 );

// CWS edit - update comment email content
function cws_comment_moderation_recipients_filter(  $notify_message, $comment_id ){

    $comment = get_comment( $comment_id );
    $post    = get_post( $comment->comment_post_ID );

    $notify_message  = sprintf( __( 'A new comment on the post "%s" is waiting for your approval' ), $post->post_title ) . "\r\n";
    $notify_message .= site_url().'/wp-admin/edit.php?post_type=product&page=product-reviews'."\r\n\r\n";
    //$notify_message .= get_permalink( $comment->comment_post_ID ) . "\r\n\r\n";
	return $notify_message;
}
add_filter( 'comment_moderation_text', 'cws_comment_moderation_recipients_filter', 10, 2 );

// new vaporizer page design - re-order variation switches START
add_action('woocommerce_single_product_summary', 'cws_variation_switch_rearrange');
function cws_variation_switch_rearrange()
{
    global $product;
    if ( ! $product->is_type('variable') ) return;

    $main_section_val = get_post_meta($product->get_ID(), '_enable_product_main_section');
    
    if ($main_section_val[0] == 'yes') {
        
        // Change the short description location after the add-to-cart button
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
        add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 15 );

        // Removing the price range
        remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );

        // Change the price location above variation attribute select fields
        remove_action( 'woocommerce_single_variation', 'woocommerce_single_variation', 10 );
        add_action( 'woocommerce_before_variations_form', 'woocommerce_single_variation', 10 );

    }
}
// new vaporizer page design - re-order variation switches END

/* Conversion Tag: prevent downtime start */
add_action( 'woocommerce_thankyou', 'as_conv_tracking' );
function as_conv_tracking( $order_id ) {
    $order = wc_get_order( $order_id );
    $order_subtotal = $order->get_subtotal();
    $order_discount_total = $order->get_discount_total();
    $order_subtotal_after_discount = $order_subtotal - $order_discount_total;
    $currency = $order->get_currency();
    $email = $order->get_billing_email();
    $offer_code = $order->get_coupon_codes()[0];
    echo "<script type='text/javascript'>
    var AddShoppersWidgetOptions = { 'loadCss': false, 'pushResponse': false };
    AddShoppersConversion = {
    order_id: '" .$order_id. "',
    value: '" .$order_subtotal_after_discount. "',
    currency: '" .$currency. "',
    email: '" .$email. "',
    offer_code: '" .$offer_code. "'
    };
    var js = document.createElement('script'); js.type = 'text/javascript'; js.async = true; js.id = 'AddShoppers';
    js.src = ('https:' == document.location.protocol ? 'https://shop.pe/widget/' : 'http://d3rr3d0n31t48m.cloudfront.net/widget/') + 'widget_async.js#642a866800639f04212f478b';
    document.getElementsByTagName('head')[0].appendChild(js);
    </script>";
}
/* Conversion Tag: prevent downtime end */


// clone comment based on the other multisite
add_action( 'wp_insert_comment', 'cws_clone_comment', 99, 2);
function cws_clone_comment( $comment_id, $comment_object ) {
    
    global $wpdb;
    $current_user = wp_get_current_user();

    $postId                 = $comment_object->comment_post_ID;
    $comment_author         = $comment_object->comment_author;
    $comment_author_email   = $comment_object->comment_author_email;
    $comment_date           = $comment_object->comment_date;
    $comment_content        = $comment_object->comment_content;
    $comment_approved       = $comment_object->comment_approved;
    $comment_type           = $comment_object->comment_type;
    $user_id                = $current_user->ID;
    $comment_author_IP      = $comment_object->comment_author_IP;

    $blog_id = array();
    $current_blog_id = get_current_blog_id();
    if($current_blog_id != 8){ // Currently on copy the comment on eu site - START.
        $current_site_table = $wpdb->prefix."commentmeta";

        if( $current_blog_id == '1' ){
            $comment_table_ca = 'wp_2_comments';
            $comment_table_net = 'wp_5_comments';

            $commentmeta_table_ca = 'wp_2_commentmeta';
            $commentmeta_table_net = 'wp_5_commentmeta';

            $blog_id[] = '2';
            $blog_id[] = '5';
        } else if( $current_blog_id == '2' ) {
            $comment_table_com = 'wp_comments';
            $comment_table_net = 'wp_5_comments';

            $commentmeta_table_com = 'wp_commentmeta';
            $commentmeta_table_net = 'wp_5_commentmeta';

            $blog_id[] = '1';
            $blog_id[] = '5';
        } else {
            $comment_table_com = 'wp_comments';
            $comment_table_ca = 'wp_2_comments';

            $commentmeta_table_com = 'wp_commentmeta';
            $commentmeta_table_ca = 'wp_2_commentmeta';

            $blog_id[] = '1';
            $blog_id[] = '2';
        }

        $xq2page = false;
        if( $postId == '20210142217' || $postId == '20210045543' || $postId == '20211006767'){
            $xq2page = true;
        }
        
        $airmaxpage = false;
        if( $postId == '20210224684' || $postId == '20210071981' || $postId == '20211014368'){
            $airmaxpage = true;
        }

        $air_se = false;
        if( $postId == '20210437437' || $postId == '20210135129' || $postId == '20211033192'){
            $air_se = true;
        }

        $soloii_max = false;
        if( $postId == '20210549632' || $postId == '20210166202' || $postId == '20211042876'){
            $soloii_max = true;
        }

        $soloiii = false;
        if( $postId == '20210580077' || $postId == '20210175602' || $postId == '20211046767'){
            $soloiii = true;
        }

        // Insert review_id meta data for the review approve/unapproved funcationality
        $comment_metadata_current = array( 'comment_id' => $comment_id, 'meta_key' => 'wcpr_review_id', 'meta_value' => $comment_id );
        $format_current = array( '%d','%s','%d' );
        $wpdb->insert( $current_site_table, $comment_metadata_current, $format_current );

        foreach ( $blog_id as $b_id)  {

            if(  $b_id == 1  ){
                if(  $xq2page == true ){
                    $postId = 20210142217;
                } else if( $airmaxpage == true ){
                    $postId = 20210224684;
                } else if( $air_se == true ){
                    $postId = 20210437437;
                } else if( $soloii_max == true ){
                    $postId = 20210549632;
                } else if( $soloiii == true ){
                    $postId = 20210580077;
                } else {
                    $postId = $postId;
                }

                $comment_data_com = array ( 
                    'comment_post_ID'       => $postId,
                    'comment_author'        => $comment_author,
                    'comment_author_email'  => $comment_author_email,
                    'comment_content'       => $comment_content,
                    'user_id'               => $user_id,
                    'comment_date'          => $comment_date,
                    'comment_approved'      => $comment_approved,
                    'comment_type'          => $comment_type,
                    'comment_author_IP'     => $comment_author_IP,
                    'comment_date_gmt'      => $comment_date
                );

                // main query 
                $wpdb->insert( $comment_table_com,$comment_data_com );

                //$review_title = $_POST['wcpr_review_title'];
                $review_title = sanitize_text_field( $_POST['wcpr_review_title'] ?? '' );

                $last_comment_id = $wpdb->insert_id;

                $comment_metadata_com = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_title', 'meta_value' => $review_title );
                $format = array( '%d','%s','%s' );
                $wpdb->insert( $commentmeta_table_com, $comment_metadata_com, $format );

                // insert rating count in comment meta table
                if ( ( isset( $_POST['rating'] ) ) && ( '' !== $_POST['rating'] ) )  {
                    $rating = intval(  $_POST['rating']  );
                    $comment_rating_com = array( 'comment_id' => $last_comment_id, 'meta_key' => 'rating', 'meta_value' => $rating );
                    $format = array( '%d','%s','%d' );
                    $wpdb->insert( $commentmeta_table_com, $comment_rating_com, $format );
                }

                // insert varified label in comment meta table
                $verified_status = ( $user_id == 0 ) ? $verified_status = 0 : $verified_status = 1;
                $comment_userdata_com = array( 'comment_id' => $last_comment_id, 'meta_key' => 'verified', 'meta_value' => $verified_status );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_com, $comment_userdata_com, $format );

                // Insert review_id meta data for the review approve/unapproved funcationality
                $comment_metadata_com = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_id', 'meta_value' => $comment_id );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_com, $comment_metadata_com, $format );

            } else if(  $b_id == '2'  ){
            
                if( $xq2page == true ){
                    $postId = 20210045543;
                } else if( $airmaxpage == true ){
                    $postId = 20210071981;
                } else if( $air_se == true ){
                    $postId = 20210135129;
                } else if( $soloii_max == true ){
                    $postId = 20210166202;
                } else if( $soloiii == true ){
                    $postId = 20210175602;
                } else {
                    $postId = $postId;
                }

                $comment_data_ca = array ( 
                    'comment_post_ID'       => $postId,
                    'comment_author'        => $comment_author,
                    'comment_author_email'  => $comment_author_email,
                    'comment_content'       => $comment_content,
                    'user_id'               => $user_id,
                    'comment_date'          => $comment_date,
                    'comment_approved'      => $comment_approved,
                    'comment_type'          => $comment_type,
                    'comment_author_IP'     => $comment_author_IP,
                    'comment_date_gmt'      => $comment_date
                );

                // main query 
                $wpdb->insert( $comment_table_ca, $comment_data_ca );

                //$review_title = $_POST['wcpr_review_title'];
                $review_title = sanitize_text_field( $_POST['wcpr_review_title'] ?? '' );
                $last_comment_id = $wpdb->insert_id;

                $comment_metadata_ca = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_title', 'meta_value' => $review_title );
                $format = array( '%d','%s','%s' );
                $wpdb->insert( $commentmeta_table_ca, $comment_metadata_ca, $format );

                // insert rating count in comment meta table
                if ( ( isset( $_POST['rating'] ) ) && ( '' !== $_POST['rating'] ) )  {
                    $rating = intval( $_POST['rating'] );
                    $comment_rating_ca = array( 'comment_id' => $last_comment_id, 'meta_key' => 'rating', 'meta_value' => $rating );
                    $format = array( '%d','%s','%d' );
                    $wpdb->insert( $commentmeta_table_ca, $comment_rating_ca, $format );
                }

                // insert varified labe; in comment meta table
                $verified_status = ( $user_id == 0 ) ? $verified_status = 0 : $verified_status = 1;
                $comment_userdata_ca = array( 'comment_id' => $last_comment_id, 'meta_key' => 'verified', 'meta_value' => $verified_status );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_ca, $comment_userdata_ca, $format );

                // Insert review_id meta data for the review approve/unapproved funcationality
                $comment_metadata_ca = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_id', 'meta_value' => $comment_id );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_ca, $comment_metadata_ca, $format );

            } else if(  $b_id == '5'  ) {
                
                if( $xq2page == true ){
                    $postId = 20211006767;
                } else if( $airmaxpage == true ){
                    $postId = 20211014368;
                } else if( $air_se == true ){
                    $postId = 20211033192;
                } else if( $soloii_max == true ){
                    $postId = 20211042876;
                } else if( $soloiii == true ){
                    $postId = 20211046767;
                } else {
                    $postId = $postId;
                }
            
                $comment_data_net = array ( 
                    'comment_post_ID'       => $postId,
                    'comment_author'        => $comment_author,
                    'comment_author_email'  => $comment_author_email,
                    'comment_content'       => $comment_content,
                    'user_id'               => $user_id,
                    'comment_date'          => $comment_date,
                    'comment_approved'      => $comment_approved,
                    'comment_type'          => $comment_type,
                    'comment_author_IP'     => $comment_author_IP,
                    'comment_date_gmt'      => $comment_date
                );

                // main query 
                $wpdb->insert( $comment_table_net, $comment_data_net );

                //$review_title = $_POST['wcpr_review_title'];
                $review_title = sanitize_text_field( $_POST['wcpr_review_title'] ?? '' );
                $last_comment_id = $wpdb->insert_id;

                $comment_metadata_net = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_title', 'meta_value' => $review_title );
                $format = array( '%d','%s','%s' );
                $wpdb->insert( $commentmeta_table_net, $comment_metadata_net, $format );

                // insert rating count in comment meta table
                if ( ( isset( $_POST['rating'] ) ) && ( '' !== $_POST['rating'] ) )  {
                    $rating = intval(  $_POST['rating']  );
                    $comment_rating_net = array( 'comment_id' => $last_comment_id, 'meta_key' => 'rating', 'meta_value' => $rating );
                    $format = array( '%d','%s','%d' );
                    $wpdb->insert( $commentmeta_table_net, $comment_rating_net,$format );
                }

                // insert varified labe; in comment meta table
                $verified_status = ( $user_id == 0 ) ? $verified_status = 0 : $verified_status = 1;
                $comment_userdata_net = array( 'comment_id' => $last_comment_id, 'meta_key' => 'verified', 'meta_value' => $verified_status );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_net, $comment_userdata_net, $format );

                // Insert review_id meta data for the review approve/unapproved funcationality
                $comment_metadata_net = array( 'comment_id' => $last_comment_id, 'meta_key' => 'wcpr_review_id', 'meta_value' => $comment_id );
                $format = array( '%d','%s','%d' );
                $wpdb->insert( $commentmeta_table_net, $comment_metadata_net, $format );
            }
        }
    } // Currently on copy the comment on eu site - END
}


// backend approve/unapprove status change
add_action('wp_set_comment_status','cws_update_comment_status',10,2);
function cws_update_comment_status( $comment_id, $comment_status ) {

    global $wpdb;
    if ( $comment_status == 'comment_approved') {
        $new_comment_status = 1;
	} elseif ( $comment_status  == 'hold') {
		$new_comment_status = 0;
	} elseif ( $comment_status == 'approve') {
		$new_comment_status = 1;
	} else {
		$new_comment_status = $comment_status;
	}

    $blog_id = array();
    $current_blog_id = get_current_blog_id();
    if( $current_blog_id == '1' ){
        $blog_id[] = '2';
        $blog_id[] = '5';

    } else if( $current_blog_id == '2' ) {
        $blog_id[] = '1';
        $blog_id[] = '5';

    } else if( $b_id == '5' ){
        $blog_id[] = '1';
        $blog_id[] = '2';
    } else {
        $blog_id[] = '1';
        $blog_id[] = '2';
    }
    
    foreach ( $blog_id as $b_id ) {
        if( $b_id == 1 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];
            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_me = $raw_reviews[0]->comment_id;
            $comment_data_com = array(
                'comment_approved'      => $new_comment_status,
            );
            $result = $wpdb->update( 'wp_comments', $comment_data_com, array( 'comment_ID' => $comment_id_me ) );
        }
        else if( $b_id == 2 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_2_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_ca = $raw_reviews[0]->comment_id;
            $comment_data_ca = array(
                'comment_approved' => $new_comment_status,
            );
            
            $result = $wpdb->update( 'wp_2_comments', $comment_data_ca, array( 'comment_ID' => $comment_id_ca ) );
        } else {
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_5_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_net = $raw_reviews[0]->comment_id;
            $comment_data_net = array(
                'comment_approved' => $new_comment_status,
            );
            $result = $wpdb->update( 'wp_5_comments', $comment_data_net, array( 'comment_ID' => $comment_id_net ) );
        }
    } 
}

// backend approve/unapprove status change in edit comment screen
add_action('comment_unapproved_to_approved', 'cws_update_comment_status_edit');
add_action('comment_approved_to_unapproved', 'cws_update_comment_status_edit');
add_action('comment_spam_to_approved', 'cws_update_comment_status_edit');
add_action('comment_approved_to_spam', 'cws_update_comment_status_edit');
add_action('comment_approved_to_trash', 'cws_update_comment_status_edit');
add_action('comment_trash_to_approved', 'cws_update_comment_status_edit');

function cws_update_comment_status_edit( $comment ){
    global $wpdb;
    $updated_review_title = $_POST['wcpr_review_title'];
    $comment_content = $comment->comment_content;

    if ( !is_object( $comment ) )
    $comment = get_comment( $comment );
    
    $post_id = $comment->comment_post_ID;
    $comment_id = $comment->comment_ID;

    if ( $comment->comment_approved == 'comment_approved') {
        $new_comment_status = 1;
	} elseif ( $comment->comment_approved == 'hold') {
		$new_comment_status = 0;
	} elseif ( $comment->comment_approved == 'approve') {
		$new_comment_status = 1;
	} else {
		$new_comment_status = $comment->comment_approved;
	}

    $blog_id = array();
    $current_blog_id = get_current_blog_id();
    if( $current_blog_id == '1' ){
        $blog_id[] = '2';
        $blog_id[] = '5';

    } else if( $current_blog_id == '2' ) {
        $blog_id[] = '1';
        $blog_id[] = '5';

    } else if( $b_id == '5' ){
        $blog_id[] = '1';
        $blog_id[] = '2';
    } else {
        $blog_id[] = '1';
        $blog_id[] = '2';
    }

    foreach ( $blog_id as $b_id ) {
        if( $b_id == 1 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];
            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_me = $raw_reviews[0]->comment_id;
            $comment_data_com = array(
                'comment_content'       => $comment_content,
                'comment_approved'      => $new_comment_status
            );
            $result = $wpdb->update( 'wp_comments', $comment_data_com, array( 'comment_ID' => $comment_id_me ) );
        }
        else if( $b_id == 2 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_2_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_ca = $raw_reviews[0]->comment_id;
            $comment_data_ca = array(
                'comment_content'   => $comment_content,
                'comment_approved'  => $new_comment_status
            );
            
            $result = $wpdb->update( 'wp_2_comments', $comment_data_ca, array( 'comment_ID' => $comment_id_ca ) );
        } else {
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_5_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_net = $raw_reviews[0]->comment_id;
            $comment_data_net = array(
                'comment_content'   => $comment_content,
                'comment_approved'  => $new_comment_status
            );
            $result = $wpdb->update( 'wp_5_comments', $comment_data_net, array( 'comment_ID' => $comment_id_net ) );
        }
    } 
}

// Accessories Kit - START
add_shortcode('accessories_kits', 'accessories_kits_function');
function accessories_kits_function(){
    ob_start(); 
    $current_blog_id = get_current_blog_id();
    if( $current_blog_id == '1' ){
        $kit_id = 719;
    } if( $current_blog_id == '2' ){
        $kit_id = 754;
    } if( $current_blog_id == '5' ){
        $kit_id = 240;
    } if( $current_blog_id == '8' ){
        $kit_id = 400;
    } if( $current_blog_id == '9' ){
        $kit_id = 400;
    } ?>
    <form id="category-select" class="category-select" action="#" method="post">
        <?php $args = array('taxonomy'=> 'product_cat', 
            'show_option_none'=> 'Select Arizer Vaporizer', 
            'hide_empty' => 0, 
            'name' => 'accessories_kits',
            'class' => 'select_kit', 
            'value_field' => 'id',
            //'child_of' => 754 // Accessories kit category id.
            'child_of' => $kit_id // Accessories kit category id.
        ); 
        $select  = wp_dropdown_categories( $args ); 
        $replace = "<select$1>"; 
        $select  = preg_replace( '#<select([^>]*)></div>#', $replace, $select ); ?>

    </form>
    <div class="kit_loader" style="display:none;">
        <img src="<?php echo get_stylesheet_directory_uri().'/images/preloader.svg'?>">
    </div>
    <div class="kits_accessories"></div>
    <?php $output_string = ob_get_contents();
    ob_end_clean();
    return $output_string;
}


add_action( 'wp_ajax_select_accessory_kit_product', 'select_accessory_kit_product' );
add_action( 'wp_ajax_nopriv_select_accessory_kit_product', 'select_accessory_kit_product' );
function select_accessory_kit_product(){
    global $wpdb, $woocommerce;
    $cat_id = $_POST['kit_id'];
    
    $child_products = get_posts( array(
        'post_type' => 'product',
        'numberposts' => -1,
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'     =>  $cat_id, 
                'operator'  => 'IN'
                )
        ),
    ));
    foreach($child_products as $row){
        $product = wc_get_product($row->ID);
        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $row->ID ), 'single-post-thumbnail' );
        echo "<div class='accessories_kit_main'> 
        <div class='accessories_feature_img'><img src='".$image[0]."'></div>
        <div class='accessories_kit_pro_info'>
        <div class='accessory_kit_title'>
            <h3>".$row->post_title. " <span>- Save 15%</span></h3>
        </div>";
        
        
    }
    $product_id = $product->get_id();
    if($product->product_type == 'bundle'){
        $bundled_items = $product->get_bundled_items();
        if ( ! empty( $bundled_items ) ) { ?>
            <div class="accessories_child_item">
                <h3>INCLUDES</h3>
                <ul>
                <?php foreach ( $bundled_items as $bundled_item ) {
                    $bundle_id = $bundled_item->product_id; ?>
                    <li>
                        <?php $bundle_item_table =  $wpdb->prefix.'woocommerce_bundled_items';
                        $bundle_itemmeta_table =  $wpdb->prefix.'woocommerce_bundled_itemmeta';
                        $raw_bundled_item = $wpdb->get_results( "SELECT bundled_item_id
                        FROM $bundle_item_table
                        WHERE product_id = $bundle_id" );
                        
                        $bundled_item_id = $raw_bundled_item[0]->bundled_item_id;

                        $raw_bundled_itemmeta = $wpdb->get_results( "SELECT meta_value
                        FROM $bundle_itemmeta_table
                        WHERE bundled_item_id = $bundled_item_id AND meta_key ='quantity_default'" );
                        
                        $bundle_item_meta = $raw_bundled_itemmeta[0]->meta_value;
                        ?>
                    <?php echo $bundle_item_meta." x ".get_the_title($bundle_id); ?></li>
                    <?php 
                }?>
                </ul>
            </div>
       <?php  }
       echo do_shortcode('[add_to_cart id="'.$product_id.'"]');
       echo "</div></div>";
    }
    die;
}

// Update comment from backend - START
add_action( "edit_comment", "execute_on_edit_comment_event" , 10, 2);
function execute_on_edit_comment_event($comment_id, $data){
    global $wpdb;
    $comment_content = $data['comment_content'];
    $blog_id = array();
    $current_blog_id = get_current_blog_id();
    if( $current_blog_id == '1' ){
        $blog_id[] = '2';
        $blog_id[] = '5';

    } else if( $current_blog_id == '2' ) {
        $blog_id[] = '1';
        $blog_id[] = '5';

    } else if( $b_id == '5' ){
        $blog_id[] = '1';
        $blog_id[] = '2';
    } else {
        $blog_id[] = '1';
        $blog_id[] = '2';
    }

    foreach ( $blog_id as $b_id ) {
        if( $b_id == 1 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];
            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_me = $raw_reviews[0]->comment_id;
            $comment_data_com = array(
                'comment_content'      => $comment_content,
            );
            $result = $wpdb->update( 'wp_comments', $comment_data_com, array( 'comment_ID' => $comment_id_me ) );
        }
        else if( $b_id == 2 ){
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id FROM wp_2_commentmeta WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_ca = $raw_reviews[0]->comment_id;
            $comment_data_ca = array(
                'comment_content' => $comment_content,
            );
            
            $result = $wpdb->update( 'wp_2_comments', $comment_data_ca, array( 'comment_ID' => $comment_id_ca ) );
        } else {
            $comment_review = get_comment_meta( $comment_id, 'wcpr_review_id', false );
            $comment_rev_id = $comment_review[0];

            $raw_reviews = $wpdb->get_results( "SELECT comment_id
            FROM wp_5_commentmeta
            WHERE meta_key = 'wcpr_review_id' AND meta_value = $comment_rev_id" );
            
            $comment_id_net = $raw_reviews[0]->comment_id;
            $comment_data_net = array(
                'comment_content' => $comment_content,
            );
            $result = $wpdb->update( 'wp_5_comments', $comment_data_net, array( 'comment_ID' => $comment_id_net ) );
        }
    } 
}
// Update comment from backend - END

// Shipped - Eshipper Order Status - START
//add_action('woocommerce_email_after_order_table', 'shipped_eshipper_email', 10, 4);
function shipped_eshipper_email($order, $sent_to_admin = false, $plain_text = false)
{
    
    $order_id                = ( WC()->version < '2.7.0' ) ? $order->id : $order->get_id();
    $order                   = wc_get_order($order_id);
    $order_status            = $order->get_status();
    
    if($order_status == 'shpd-eshp'){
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

            echo '<div style="padding: 20px 35px 0px 35px;">';
            echo '<h3 style="font-family:Manrope,sans-serif; color: #000;font-size: 16px;font-weight: bold;line-height: 130%;margin: 16px 0 8px;text-align: left;">Shipment Tracking Details</h3>';
            echo '<p style="font-family:Manrope,sans-serif; color: #000;font-size: 16px;font-waight:400;line-height: 130%">'. $shipped_order_comment.'</p>';
            echo'<p style="margin:0 0 16px;font-family:Manrope,sans-serif;color:#000;font-size:13px;line-height:130%; font-style: italic;"><strong><sup>*</sup>Please allow up to 1-2 Business Days for Tracking to begin updating.</strong></p>';
            echo '</div>';
        } 
    }
}
// Shipped - Eshipper Order Status - END

/* Disable messages about the mobile apps in WooCommerce emails - START */
function mtp_disable_mobile_messaging( $mailer ) {
    remove_action( 'woocommerce_email_footer', array( $mailer->emails['WC_Email_New_Order'], 'mobile_messaging' ), 9 );
}
add_action( 'woocommerce_email', 'mtp_disable_mobile_messaging' );
/* Disable messages about the mobile apps in WooCommerce emails - END */


/**
 * JS for AJAX Add to Cart handling for gift
 */
function ace_product_page_ajax_add_to_cart_js() { ?>
    <script type="text/javascript" charset="UTF-8">
		jQuery(function($) {
        
			$('form.cart').on('submit', function(e) {
				e.preventDefault();
                var wps_wgm_price = jQuery('.wps_wgm_price').val();
                var wps_wgm_to_email = jQuery('.wps_wgm_to_email').val();
                var wps_wgm_from_name = jQuery('.wps_wgm_from_name').val();
                var wps_wgm_message = jQuery('.wps_wgm_message').val();

                if(wps_wgm_price && wps_wgm_from_name && wps_wgm_to_email && wps_wgm_message){
                    
                    var form = $(this);
                    form.block({ message: null, overlayCSS: { background: '#fff', opacity: 0.6 } });

                    var formData = new FormData(form[0]);
                    formData.append('add-to-cart', form.find('[name=add-to-cart]').val() );

                    $.ajax({
                        url: wc_add_to_cart_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'ace_add_to_cart' ),
                        data: formData,
                        type: 'POST',
                        processData: false,
                        contentType: false,
                        complete: function( response ) {
                            response = response.responseJSON;

                            if ( ! response ) {
                                return;
                            }

                            if ( response.error && response.product_url ) {
                                window.location = response.product_url;
                                return;
                            }

                            // Redirect to cart option
                            if ( wc_add_to_cart_params.cart_redirect_after_add === 'yes' ) {
                                window.location = wc_add_to_cart_params.cart_url;
                                return;
                            }

                            var $thisbutton = form.find('.single_add_to_cart_gift_card_button'); //
                            var $thisbutton = null; // uncomment this if you don't want the 'View cart' button

                            // Trigger event so themes can refresh other areas.
                            $( document.body ).trigger( 'added_to_cart', [ response.fragments, response.cart_hash, $thisbutton ] );

                            // Remove existing notices
                            $( '.woocommerce-error, .woocommerce-message, .woocommerce-info' ).remove();

                            // Add new notices
                            form.closest('.product').before(response.fragments.notices_html)

                            form.unblock();
                            jQuery('#wgm_gift_card')[0].reset();
                            jQuery('button.single_add_to_cart_gift_card_button').after('<a href="JAVASCRIPT:;" class="added_to_cart wc-forward wc_gift_card_view_cart" title="View cart">View cart</a>');
                            jQuery(document).on('click', '.added_to_cart', function(event) { 
                                event.preventDefault(); 
                                jQuery("a#cartopen").click(); 
                            });
                            jQuery('form#wgm_gift_card a.wc_gift_card_view_cart').not(':eq(0)').remove();
                        }
                    });
                } else {
                    alert('Please fill all fields!');
                    jQuery('a.added_to_cart').hide();
                }
			});
		});
        jQuery(function ($) {

            function removeBlockUI() {
                $('.blockUI.blockOverlay').remove();
                $('.blockUI').remove();
                $('body').removeClass('processing');
            }

            // WooCommerce events
            $(document.body).on(
                'added_to_cart wc_fragments_refreshed updated_wc_div',
                removeBlockUI
            );

            // Safety net (AJAX sometimes fails silently)
            $(document).ajaxComplete(function () {
                removeBlockUI();
            });

        });
	</script>

<?php }
add_action( 'wp_footer', 'ace_product_page_ajax_add_to_cart_js' );

/**
 * Add to cart handler.
 */
function ace_ajax_add_to_cart_handler() {
	WC_Form_Handler::add_to_cart_action();
	WC_AJAX::get_refreshed_fragments();
}
add_action( 'wc_ajax_ace_add_to_cart', 'ace_ajax_add_to_cart_handler' );
add_action( 'wc_ajax_nopriv_ace_add_to_cart', 'ace_ajax_add_to_cart_handler' );

// Remove WC Core add to cart handler to prevent double-add
remove_action( 'wp_loaded', array( 'WC_Form_Handler', 'add_to_cart_action' ), 20 );

/**
 * Add fragments for notices.
 */
function ace_ajax_add_to_cart_add_fragments( $fragments ) {
	$all_notices  = WC()->session->get( 'wc_notices', array() );
	$notice_types = apply_filters( 'woocommerce_notice_types', array( 'error', 'success', 'notice' ) );

	ob_start();
	foreach ( $notice_types as $notice_type ) {
		if ( wc_notice_count( $notice_type ) > 0 ) {
			wc_get_template( "notices/{$notice_type}.php", array(
				'notices' => array_filter( $all_notices[ $notice_type ] ),
			) );
		}
	}
	$fragments['notices_html'] = ob_get_clean();

	wc_clear_notices();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ace_ajax_add_to_cart_add_fragments' );

// Media kit page shortcode start
add_shortcode('media_kit_shortcode', 'media_kit_function');
function media_kit_function()
{
    ob_start();
    if( have_rows('media_kit_items') ){ ?>
        <h1 style="display:none;">Media Kit</h1>
        <?php while( have_rows('media_kit_items') ) : the_row(); //Media kit item main loop start 
            $kit_item_name = get_sub_field('item_name');  
            $item_download = get_sub_field('item_download_url');
            if( $item_download ){ 
                $item_download_url = $item_download['url'];
                $item_download_title = $item_download['title'];
                $item_download_target = $item_download['target'] ? $item_download['target'] : '_self'; 
                $toggle_class = "non_toggle";
            } else {
                $toggle_class = "toggle";
            }?>
            
            <ul class="accordion">
                <li>
                    <?php  if($item_download){?>
                    <div class="mediakit_item"> <?php }?>
                    <span class="<?php echo $toggle_class;?>"><?php echo $kit_item_name;?></span>
                    <?php  if($item_download){?>
                        <a class="button" href="<?php echo esc_url( $item_download_url ); ?>" target="<?php echo esc_attr( $item_download_target ); ?>"><?php echo esc_html( $item_download_title ); ?></a>
                    <?php } if($item_download){?> 
                    </div> <?php } ?>
                    
                    <ul class="inner" <?php if($kit_item_name == "Media") { ?>id="media_accordion" <?php } ?>>
                        <?php $enable_media_kit_sub = get_sub_field('enable_media_kit_sub_field');
                        if($enable_media_kit_sub == 1){
                            if(have_rows('media_kit_vaporizer_section')){ // Media kit vaporizer loop start 
                                while(have_rows('media_kit_vaporizer_section')): the_row(); 
                                    $vaporizer_name =  get_sub_field('vaporizer_name');
                                    $vaporizer_download =  get_sub_field('vaporizer_download_url');
                                    if($vaporizer_name){ ?>
                                        <li>
                                        <!-- <div class="kit_vaporizer_sec"> -->
                                            
                                        <?php if($vaporizer_download){ 
                                            $vaporizer_download_url = $vaporizer_download['url'];
                                            $vaporizer_download_target = $vaporizer_download['target'] ? $vaporizer_download['target'] : '_self'; ?> 
                                            <a class="dwn_icon_btn icn_download" href="<?php echo esc_url( $vaporizer_download_url ); ?>" target="<?php echo esc_attr( $vaporizer_download_target ); ?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                        <?php } ?>
                                        <!-- </div> -->
                                        <span class="toggle <?php if($vaporizer_name == "Merch"){ echo "no_toggle"; }?>"> <?php echo $vaporizer_name; ?></span>
                                    <?php } 
                                    $vap_id = str_replace(' ', '', $vaporizer_name); ?>
                                    <ul class="inner" id="<?php echo trim(preg_replace('/\s+/', ' ', $vap_id));?>">
                                        <?php $vaporizer_image = get_sub_field('vaporizer_image');
                                        $vaporizer_content = get_sub_field('vaporizer_content');
                                        $image_folder_title = get_sub_field('image_folder_title');

                                        if($vaporizer_image && $vaporizer_content && $image_folder_title){?>
                                        <div class="vaporiser_pro_sec">
                                            <?php 
                                            if($vaporizer_image){?>
                                            <div class="vaporizer_pro_img">
                                            <a href="<?php echo $vaporizer_image['url'];?>" data-elementor-open-lightbox="yes"><img src="<?php echo $vaporizer_image['url'];?>"></a>
                                            </div>
                                            <?php } 
                                            if($vaporizer_content){
                                            echo "<div class='vaporizer_pro_content'>".$vaporizer_content."</div>";
                                            }
                                            if($vaporizer_download){ ?>
                                            <div class="vaporizer_pro_dwld">
                                                <a class="dwn_icon_btn" href="<?php echo esc_url( $vaporizer_download_url ); ?>" target="<?php echo esc_attr( $vaporizer_download_target ); ?>">Download</a>
                                            </div>
                                            <?php } ?>
                                        </div> <?php } ?>
                                        <?php if($image_folder_title){?>
                                        <li>
                                            <span class="toggle"><?php echo $image_folder_title; ?></span><?php } ?>
                                            <?php if(have_rows('vaporizer_image_section')){   // Vaporizer Image loop start ?>
                                            <?php if($image_folder_title){?> <ul class="inner "><?php } ?>
                                                <?php while(have_rows('vaporizer_image_section')): the_row(); 
                                                        $vaporizer_image_section_title = get_sub_field('vaporizer_image_section_title'); ?>
                                                    <li>
                                                        <?php if($vaporizer_image_section_title){ ?>
                                                        <span class="toggle"><?php echo $vaporizer_image_section_title;?></span>
                                                        <?php } ?>
                                                        <ul class="inner">
                                                            <?php if(have_rows('vaporizer_color_image_section')){ // Vaporizer Color background section start
                                                            while(have_rows('vaporizer_color_image_section')): the_row();
                                                                $vaporizer_color_image_title = get_sub_field('vaporizer_color_image_title'); ?>
                                                            <li>
                                                                <?php if($vaporizer_color_image_title){ ?>
                                                                <span class="toggle folder-icn"><?php echo $vaporizer_color_image_title;?></span>
                                                                <?php } ?>
                                                                <div class="inner list-grid-wrp">
                                                                    <div id="mediakit_container">
                                                                        <div class="button list-grid-button">
                                                                            <button class="list"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                                            <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                                        </div>
                                                                        <ul class="list list-view-filter">
                                                                        <?php if(have_rows('background_color_section')){ // Background color image section start
                                                                        while(have_rows('background_color_section')): the_row();
                                                                            $upload_color_image = get_sub_field('upload_color_image');
                                                                            if($upload_color_image){
                                                                               // echo "<pre>";print_r($upload_color_image);?>
                                                                                <li>
                                                                                    <div class="upload_color_sec">
                                                                                        <div class="upload_color_img">
                                                                                            <a href="<?php echo $upload_color_image['url'];?>" data-elementor-open-lightbox="yes"><img width="150px" src="<?php echo $upload_color_image['url'];?>" alt="<?php echo $upload_color_image['title'];?>"></a>
                                                                                        </div>
                                                                                        <div class="img_alt">
                                                                                            <?php echo $upload_color_image['title'];?></div>
                                                                                        <div class="img_dwnl_btn">
                                                                                            <a class="dwn_icon_btn" href="<?php echo $upload_color_image['url'];?>" download="<?php echo $upload_color_image['filename'];?>" title="<?php echo $upload_color_image['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            <?php }
                                                                        endwhile;
                                                                        } ?>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <?php endwhile;
                                                            } // Vaporizer Color background section end?>
                                                        </ul>
                                                    </li>
                                                    <?php endwhile;?>
                                                <?php if($image_folder_title){?> </ul> <?php } ?>
                                            <?php } ?>
                                        <?php if($image_folder_title){?> </li> <?php } ?><!--Vaporizer Image loop end -->
                                        
                                        
                                        <li> <!-- Vaporizer Video loop start -->
                                        <?php if(get_sub_field('video_section_title')){   
                                            $video_section_title = get_sub_field('video_section_title');
                                            if($video_section_title){?>
                                            <span class="toggle"><?php echo $video_section_title;?></span>
                                            <?php } ?>
                                            <div class="inner list-grid-wrp">
                                                <div id="mediakit_container">
                                                    <div class="button list-grid-button">
                                                        <button class="list"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                        <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                    </div>
                                                    <ul class="list list-view-filter">
                                                        <?php while(have_rows('video_data')): the_row(); 
                                                                $video_url = get_sub_field('video_url'); 
                                                                $video_thumb = get_sub_field('video_thumb');
                                                                if($video_thumb){
                                                                    $vide_img = $video_thumb['url'];
                                                                } else {
                                                                    $vide_img = get_stylesheet_directory_uri().'/images/no_image.jpeg';
                                                                }?>
                                                            <li>
                                                                <div class="video_data_setion">
                                                                    <div class="video_url">
                                                                        <?php if($video_url){ ?>
                                                                            <div class="elementor-custom-embed-image-overlay" data-elementor-open-lightbox="yes" data-elementor-lightbox="{&quot;type&quot;:&quot;video&quot;,&quot;videoType&quot;:&quot;hosted&quot;,&quot;url&quot;:&quot;<?php echo $video_url['url']; ?>&quot;,&quot;modalOptions&quot;:{&quot;id&quot;:&quot;elementor-lightbox-ed8c37b&quot;,&quot;entranceAnimation&quot;:&quot;&quot;,&quot;entranceAnimation_tablet&quot;:&quot;&quot;,&quot;entranceAnimation_mobile&quot;:&quot;&quot;,&quot;videoAspectRatio&quot;:&quot;169&quot;},&quot;videoParams&quot;:{&quot;controls&quot;:&quot;&quot;,&quot;preload&quot;:&quot;metadata&quot;,&quot;controlsList&quot;:&quot;nodownload&quot;}}" >
                                                                                <!--<video controls width="100%">
                                                                                    <source src="<?php echo $video_url['url']; ?>" type="video/mp4">
                                                                                </video>-->
                                                                                <img decoding="async" src="<?php echo $vide_img;?>" title="" alt="" loading="lazy">
                                                                                <img class="play_icon" src="<?php echo get_stylesheet_directory_uri().'/images/play-button.png';?>">
                                                                            </div>
                                                                        <?php } ?>
                                                                    </div>
                                                                    <div class="video_title"><?php echo $video_url['filename'];?></div>
                                                                    <div class="video_dwnl_btn">
                                                                        <a class="dwn_icon_btn" href="<?php echo $video_url['url'];?>" download="Download Video"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endwhile; ?>
                                                    </ul>
                                                </div>
                                            </div> 
                                        <?php } ?>
                                        </li> <!-- Vaporizer Video loop end -->                                    
                                        
                                        <!-- Whats Include loop start -->
                                        <li>
                                        <?php if(have_rows('whats_include_section_data')){ ?>
                                            <span class="toggle">What's Included</span>
                                            <ul class="inner whats_include_section_data">
                                            <?php while(have_rows('whats_include_section_data')): the_row();?>
                                                <div class="list-grid-wrp logos_upload 1234567890">
                                                    <div id="mediakit_container">
                                                        <div class="button list-grid-button">
                                                            <button class="list active"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                            <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                        </div>
                                                        <!-- -->
                                                        <ul class="list list-view-filter">
                                                        <?php while(have_rows('whats_include_images')): the_row(); 
                                                        $upload_whats_include_img = get_sub_field('upload_whats_include_img');?>
                                                            <li>
                                                                <div class="upload_color_sec">
                                                                    <div class="upload_color_img">
                                                                        <a href="<?php echo $upload_whats_include_img['url'];?>" data-elementor-open-lightbox="yes"><img src="<?php echo $upload_whats_include_img['url'];?>" alt="<?php echo $upload_whats_include_img['title'];?>"></a>
                                                                    </div>
                                                                    <div class="img_alt">
                                                                        <?php echo $upload_whats_include_img['title'];?></div>
                                                                    <div class="img_dwnl_btn">
                                                                        <a class="dwn_icon_btn" href="<?php echo $upload_whats_include_img['url'];?>" download="<?php echo $upload_whats_include_img['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endwhile; ?>
                                                        </ul>
                                                        <!-- -->
                                                    </div>
                                                </div>
                                                <?php while(have_rows('whats_include_accessories_images')): the_row(); 
                                                $accessories_folder_name = get_sub_field('whats_include_accessories_folder_name');?>
                                                <li>
                                                    <?php if($accessories_folder_name){ ?>
                                                        <span class="toggle"><?php echo $accessories_folder_name;?></span>
                                                    <?php } ?>

                                                    <ul class="inner whats_include_accessories">
                                                        <?php  while(have_rows('whats_include_accessories_image')): the_row(); 
                                                        $wht_incl_acc_title = get_sub_field('whats_include_accessories_images_folder_title');?>
                                                            <li>
                                                            <?php if($wht_incl_acc_title){ ?>
                                                                <span class="toggle"><?php echo $wht_incl_acc_title;?></span>
                                                            <?php } ?>
                                                                <div class="inner list-grid-wrp whats_include_accessories_image_upload">
                                                                    <div id="mediakit_container">
                                                                        <div class="button list-grid-button">
                                                                            <button class="list active"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                                            <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                                        </div>

                                                                        <ul class="list list-view-filter">
                                                                        <?php while(have_rows('whats_include_accessories_image_upload')): the_row(); 
                                                                        $whats_include_accessories_img = get_sub_field('whats_include_accessories_img');?>
                                                                            <li>
                                                                                <div class="upload_color_sec">
                                                                                    <div class="upload_color_img">
                                                                                        <a href="<?php echo $whats_include_accessories_img['url'];?>" data-elementor-open-lightbox="yes"><img src="<?php echo $whats_include_accessories_img['url'];?>" alt="<?php echo $whats_include_accessories_img['title'];?>"></a>
                                                                                    </div>
                                                                                    <div class="img_alt">
                                                                                        <?php echo $whats_include_accessories_img['title'];?></div>
                                                                                    <div class="img_dwnl_btn">
                                                                                        <a class="dwn_icon_btn" href="<?php echo $whats_include_accessories_img['url'];?>" download="<?php echo $whats_include_accessories_img['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        <?php endwhile; ?>
                                                                        </ul>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endwhile;?>
                                                    </ul>

                                                </li>
                                                <?php endwhile;
                                            endwhile;?>
                                            </ul>
                                        <?php } ?>
                                        </li>
                                        <!-- Whats Include loop end -->
                                        
                                        <!-- Logos loop start -->
                                        <li>
                                            <?php if(have_rows('logos_upload')){ ?>
                                            <span class="toggle">Logo</span>
                                            <div class="inner list-grid-wrp logos_upload">
                                                <div id="mediakit_container">
                                                    <div class="button list-grid-button">
                                                        <button class="list active"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                        <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                    </div>
                                                    <!-- -->
                                                    <ul class="list list-view-filter">
                                                    <?php while(have_rows('logos_upload')): the_row(); 
                                                    $logo_upload = get_sub_field('logo_upload');?>
                                                        <li>
                                                            <div class="upload_color_sec">
                                                                <div class="upload_color_img">
                                                                    <a href="<?php echo $logo_upload['url'];?>" data-elementor-open-lightbox="yes"><img src="<?php echo $logo_upload['url'];?>" alt="<?php echo $logo_upload['title'];?>"></a>
                                                                </div>
                                                                <div class="img_alt">
                                                                    <?php echo $logo_upload['title'];?></div>
                                                                <div class="img_dwnl_btn">
                                                                    <a class="dwn_icon_btn" href="<?php echo $logo_upload['url'];?>" download="<?php echo $logo_upload['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    <?php endwhile; ?>
                                                    </ul>
                                                    <!-- -->
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </li>
                                        <!-- Logos loop end -->
                                        
                                        <!-- Manual loop start -->
                                        <li>
                                            <?php if(have_rows('manual_upload')){ ?>
                                            <span class="toggle">Manual</span>
                                            <div class="inner list-grid-wrp manual">
                                                <div id="mediakit_container">
                                                    <div class="button list-grid-button">
                                                        <button class="list active"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                                        <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                                                    </div>
                                                    <ul class="list list-view-filter">
                                                        <?php while(have_rows('manual_upload')): the_row(); 
                                                        $upload_manual = get_sub_field('upload_manual');?>
                                                            <li>
                                                                <div class="upload_color_sec">
                                                                    <div class="upload_color_img">
                                                                        <img src="<?php echo get_stylesheet_directory_uri().'/images/pdf-thum.png'; ?>" alt="Pdf thumb">
                                                                    </div>
                                                                    <div class="img_alt">
                                                                        <?php echo $upload_manual['title'];?></div>
                                                                    <div class="img_dwnl_btn">
                                                                        <a class="dwn_icon_btn" href="<?php echo $upload_manual['url'];?>" download="<?php echo $upload_manual['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endwhile; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </li>
                                        <!-- Manual loop end -->
                                    </ul>
                                <?php endwhile;
                            } // Media kit vaporizer loop end
                        } ?>
                    </ul>
                </li>
            </ul>
            <!-- Vaporizer Compare Charts Start -->
            <?php if( have_rows('vaporizer_compare_charts') ){ ?>        
            <ul class="accordion">
                <li>
                    <span class="toggle">Vaporizer Compare Charts</span>
                    <div class="inner list-grid-wrp manual" >
                        <div id="mediakit_container">
                            <div class="button list-grid-button">
                                <button class="list active"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                <button class="grid"><i class="fa fa-th-large" aria-hidden="true"></i></button>
                            </div>
                            <ul class="list list-view-filter">
                                <?php while(have_rows('vaporizer_compare_charts')): the_row(); 
                                $compare_charts = get_sub_field('upload_compare_charts');?>
                                <li>
                                    <div class="upload_color_sec">
                                        <div class="upload_color_img">
                                            <img src="<?php echo get_stylesheet_directory_uri().'/images/pdf-thum.png'; ?>" alt="Pdf thumb">
                                        </div>
                                        <div class="img_alt">
                                            <?php echo $compare_charts['title'];?></div>
                                        <div class="img_dwnl_btn">
                                            <a class="dwn_icon_btn" href="<?php echo $compare_charts['url'];?>" download="<?php echo $compare_charts['title'];?>"><img src="<?php echo get_stylesheet_directory_uri().'/images/download_icons.png'; ?>"></a>
                                        </div>
                                    </div>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                </li>
            </ul>
            <?php } ?> 
            <!-- Vaporizer Compare Charts End -->
        <?php endwhile;
    }?>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js" integrity="sha256-lSjKY0/srUM9BE3dPm+c4fBo1dky2v27Gdjm2uoZaL0=" crossorigin="anonymous"></script>
<script>
jQuery('.toggle').click(function(e) {
    e.preventDefault();
    var $this = jQuery(this);
    $this.toggleClass('active-arrow');

    if ($this.next().hasClass('show')) {
        console.log("if");
        $this.next().removeClass('show');
        $this.next().slideUp(350);
    } else {
        console.log("else");
        $this.parent().parent().find('li .inner').removeClass('show');
        $this.parent().parent().find('li .inner').slideUp(350);
        $this.next().toggleClass('show');
        $this.next().slideToggle(350);
    }
});
jQuery( document ).ready(function() {
    jQuery('button.list').addClass('active');
    jQuery('button').on('click',function(e) {
        if (jQuery(this).hasClass('grid')) {
            jQuery('button.list').removeClass('active');
            jQuery('button.grid').addClass('active');
            jQuery('#mediakit_container ul').removeClass('list').addClass('grid');
        }
        else if(jQuery(this).hasClass('list')) {
            jQuery('button.grid').removeClass('active');
            jQuery('button.list').addClass('active');
            jQuery('#mediakit_container ul').removeClass('grid').addClass('list');
        }
    }); 
});
</script>
<?php return ob_get_clean(); 
}
// Media kit page shortcode end

// Disables the block editor from managing widgets in the Gutenberg plugin.
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );


// Display recent blog post shortcode start
function custom_recent_posts_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'number' => 5,
        'category' => '',
        'post_id' => '',
    ), $atts );

    $number = absint( $atts['number'] );
    $category = sanitize_text_field( $atts['category'] );
    $post_id = sanitize_text_field( $atts['post_id'] );

    $args = array(
        'numberposts' => $number,
        'post_status' => 'publish',
    );

    if ( ! empty( $category ) ) {
        $args['category_name'] = $category;
    }

    if ( ! empty( $post_id ) ) {
        $args['post__in'] = explode( ',', $post_id );
    }

    $recent_posts = wp_get_recent_posts( $args );
    $output = '<ul class="custom-recent-posts">';
    foreach ( $recent_posts as $post ) {
        $thumbnail = get_the_post_thumbnail( $post['ID'], 'thumbnail' );
        $title = esc_html( get_the_title( $post['ID'] ) );
        $date = get_the_date( '', $post['ID'] );
        $permalink = esc_url( get_permalink( $post['ID'] ) );
        $limit = 20+1;
        $excerpt = explode(' ', get_the_excerpt(), $limit);
        array_pop($excerpt);
        $excerpt_desc = implode(" ",$excerpt)."... <a href='" .get_permalink($post->ID) ." '>Read more</a>";

        $output .= '<li>';
        $output .= '<div class="rightside_post-details">';
        $output .= '<div class="post_img_section"><a href="' . $permalink . '">';
        $output .= '<div class="post-thumbnail">' . $thumbnail . '</div></a>';
        $output .= '<div class="post_title_section"><a href="' . $permalink . '"><span class="post-title">' . $title . '</span></a>';
        $output .= '<span class="post-date">' . $date . '</span>';
        $output .= '</div></div>';
        $output .= '<div class="post_content">'.$excerpt_desc.'</div>';
        $output .= '</div>';
        $output .= '</li>';
    }

    $output .= '</ul>';
    return $output;
}
add_shortcode( 'custom_recent_posts', 'custom_recent_posts_shortcode' );
// Display recent blog post shortcode start

// Search only blog posts start
add_filter( 'pre_get_posts','search_only_blog_posts' );
function search_only_blog_posts( $query ) {
    if( ! is_admin() ) {
        if ( $query->is_search ) {
            $query->set( 'post_type', 'post' );
        }
    }
    return $query;
}
// Search only blog posts end


// shortcode to select and display single product in blog pages start
function arizer_blog_product( $atts ){
    ob_start();
  
    extract( shortcode_atts( array(
        'product_id' => get_the_ID(),
    ), $atts, 'arizer_blog_product' ) );

    global $product;
    // If the product object is not defined, we get it from the product ID
    if ( ! is_a($product, 'WC_Product') && get_post_type($product_id) === 'product' ) {
        $product = wc_get_product($product_id);
    }

    if ( is_a($product, 'WC_Product') ) { ?>
        <div class="blog_vap_product">
            <div class="products blog_product_inner">
                <a href="<?php echo get_permalink( $product_id ); ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
                    <?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( $product_id ), 'single-post-thumbnail' );?>
                    <img width="300" height="300" src="<?php echo $image[0]; ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail wp-post-image" alt="" decoding="async" loading="lazy"/>
                    <h2 class="woocommerce-loop-product__title"><?php echo $product->get_title(); ?></h2>
                    <?php if ($average = $product->get_average_rating()) :
                        echo '<div class="star-rating" title="'.sprintf(__( 'Rated %s out of 5', 'woocommerce' ), $average).'"><span style="width:'.( ( $average / 5 ) * 100 ) . '%"><strong itemprop="ratingValue" class="rating">'.$average.'</strong> '.__( 'out of 5', 'woocommerce' ).'</span></div>';
                    endif; ?>
                    <span class="price">
                        <?php echo $product->get_price_html() ?>
                    </span>
                </a>
                <div class="woocommerce-loop-product__buttons">
                    <?php
                        $product_type = $product->get_type();
                        $retVal = ($product_type == 'simple') ? 'Buy Now' : 'Select Options' ;
                    ?>
                    <a href="<?php echo get_permalink( $product_id ); ?>" data-quantity="1" class="button product_type_bundle product_type_bundle_input_required add_to_cart_button" data-product_id="20232726" data-product_sku="" aria-label="Read more about “Deal of Month”" aria-describedby=""><?php echo $retVal; ?></a>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="notice notice-success is-dismissible is_not_blog_product" style="color: #cc2020;padding: 15px 15px 15px 15px;border: 1px solid #dd2a2a;">
            <h3 style="font-size: 20px;color: #cc2020;"><?php _e( 'Error: Invalid Product ID!', 'arizer' ); ?></h3>
            <p><?php _e( 'The ID you entered does not correspond to a valid product or it is not of the product post type. Please double-check the ID.', 'arizer' ); ?></p>
        </div>
    <?php }
    $content = ob_get_contents();
    ob_end_clean();
    return $content;
}
add_shortcode( 'arizer_blog_product', 'arizer_blog_product' );
// shortcode to select and display single product in blog pages end

add_filter( 'ep_elasticsearch_version',	function() { return '7.10'; } );

add_action('woocommerce_new_order', 'action_woocommerce_new_order', 10, 2);
function action_woocommerce_new_order( $order_id, $order ) {
    if (!empty($order)) {
        $order_data = $order->get_meta('_created_via');
        if($order_data == "rest-api"){
            $order->update_status( 'dship-processig');
        }
    }
} 
// Updated the order while create the order from the rest API end 

// hide product image when it is gift card type product
add_action( 'woocommerce_before_single_product', 'cws_remove_product_img_gft_card' ); 
function cws_remove_product_img_gft_card() {
    global $product;
    if ( is_single() && $product->get_type() == 'wgm_gift_card' ) {
        remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
    }
}

/* Get feature image of seleted giftcard template start */
add_action( 'wp_ajax_get_template_image', 'get_template_image' );
add_action( 'wp_ajax_nopriv_get_template_image', 'get_template_image' );
function get_template_image() {
    $select_temp =  $_POST['select_temp'];
    $product_id =  $_POST['product_id'];
    echo get_the_post_thumbnail_url( $select_temp, 'full' );die;
}
/* Get feature image of seleted giftcard template end */

// ElasticPress / ElasticSearch max results is default at 10k
// Add a filter to override the 'ep_max_results_window' value
function override_ep_max_results_window($posts_per_page) {
    // Override the value to 250000
    return 250000;
}

// Hook into the 'ep_max_results_window' filter
add_filter('ep_max_results_window', 'override_ep_max_results_window');

// ElasticPress track total hits is set to 10k as well: https://www.elastic.co/guide/en/elasticsearch/reference/master/search-your-data.html#track-total-hits
add_filter( 'ep_formatted_args', function ( $formatted_args ) {
   $formatted_args['track_total_hits'] = true;
   return $formatted_args;
} );

// Limit WooCommerce order searches to email, name, order ID through backend
function limit_order_search_fields($search_fields) {
	if (current_user_can('manage_options') || current_user_can('manage_woocommerce')) {
		if (is_admin() && class_exists('woocommerce') && isset($_GET['post_type']) && $_GET['post_type'] === 'shop_order') {
			$search_fields = array(
				'_billing_email',
				'_billing_address_index',
				'ID'
				);
		}
	}
	return $search_fields;
}
add_filter('woocommerce_shop_order_search_fields', 'limit_order_search_fields');

// Accessories Product discount setting page start
if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'    => 'Accessories Discount Settings',
        'menu_title'    => 'Accessories Discount',
        'menu_slug'     => 'accessories-discount-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}
// Accessories Product discount setting page end

add_action( 'woocommerce_before_single_product', 'bbloomer_show_video_not_image' );
function bbloomer_show_video_not_image() {
   if ( is_single( '20210540113' ) || is_single( '20210163673' ) || is_single( '20211042239' ) ) {
      remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
      remove_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );
      add_action( 'woocommerce_before_single_product_summary', 'bbloomer_show_product_video', 20 );
   }
}
  
function bbloomer_show_product_video() {
    global $product;
    $site_id = get_current_blog_id();
    if ($site_id == 1 ) {
        $product_video_url  = get_post_meta(20210540113, '_product_video_url');
        $main_section_val 	= get_post_meta(20210540113, '_enable_product_main_section');
    } elseif ($site_id == 2 ){
        $product_video_url  = get_post_meta(20210163673, '_product_video_url');
        $main_section_val 	= get_post_meta(20210163673, '_enable_product_main_section');
    }else {
        $product_video_url  = get_post_meta(20211042239, '_product_video_url');
        $main_section_val 	= get_post_meta(20211042239, '_enable_product_main_section');
    }

    $video_url = $product_video_url[0];
    $video_id = substr($video_url, strrpos($video_url, '/') + 1);

    echo '<div class="woocommerce-product-gallery"><div class="woocommerce-product-gallery woocommerce-product-gallery--with-images woocommerce-product-gallery--columns-4 images product_image_tab" data-columns="4" style="opacity: 1; transition: opacity 0.25s ease-in-out 0s;"><figure class="woocommerce-product-gallery__wrapper">';
    echo '<div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/'.$video_id.'?h=8e6b04e208&title=0&byline=0&portrait=0" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>';
    echo '</figure></div></div>';
    if(is_product() && $main_section_val[0] == 'yes') {
		if ($product->get_type() == "variable") {
			$variable_class = 'on-clear-selection';
		}
		$product_desc = wp_kses_post($product->get_short_description());
		echo "<div class='woocommerce-product-description woocommerce-variation-description woocommerce-product-description-mobile $variable_class'>".$product_desc."</div>";
	}
}

// Solo2 Max END

// Hook call after popup form submit start
add_action( 'gform_after_submission_6', 'after_submission', 10, 2 ); // .ca form
add_action( 'gform_after_submission_7', 'after_submission', 10, 2 ); // .net form
add_action( 'gform_after_submission_13', 'after_submission', 10, 2 ); // .com form
function after_submission($entry){
    $site_id = get_current_blog_id();
    $subscribe_email = $entry[1];
    $subscription_coupon = $entry[2];
    

    //$wc_coupon = new WC_Coupon($coupon_code);
    $wc_coupon = new WC_Coupon();

    $percent = 10; // DISCOUNT PERCENTAGE
    $coupon_code = $subscription_coupon; // Coupon Code
    $discount_type = 'percent'; // Type: percent

    // Set the coupon data
    $wc_coupon->set_code($coupon_code);
    $wc_coupon->set_discount_type($discount_type);
    $wc_coupon->set_amount( floatval($percent) );
    $wc_coupon->set_individual_use( true );
    $wc_coupon->set_usage_limit( 1 );

    // SAVE the coupon
    $wc_coupon->save();
    
    $wc_coupon_id =  $wc_coupon->id;
    //add_post_meta( $wc_coupon_id, 'include_discount_price', 'yes' );

    $api_key = 'xVGsrjMPNyDoFK75vMj3';
    $endpoint_url = 'https://arizer.com/sendy/';
    if($site_id == 1){
        $list = 'B64FLSGl7JprZGkc44T5EA'; // Arizer USA list    // .com
    } else if($site_id ==2){
        $list = 'h3Mhz5JklMT4X1YiX6lVtg'; // Arizer Canada list    // .ca
    } else if($site_id ==8){
        $list = 'H5gIaBqHe3m64TYFaOHWyw'; // Arizer EU list - EU
    } else if($site_id == 5){
        $list = 'xNr7wg8m892SaGN1oI1BxJKA'; // Arizer International list    //.net(site id 5)
    } else if($site_id == 9){
        $list = 'ARmAeLqsbod55aQGB5W1kw'; // Arizer UK list - UK
    } 
    
    
    
    $postdata = http_build_query(
        array(
        'email'     => $subscribe_email,
        'list'      => $list,
        'api_key'   => $api_key,
        'referrer'  => site_url(),
        'boolean'   => 'true'
        )
    );
    $opts = array('http' => array('method'  => 'POST', 'header'  => 'Content-type: application/x-www-form-urlencoded', 'content' => $postdata));
    $context  = stream_context_create($opts);
    $result = file_get_contents($endpoint_url.'/subscribe', false, $context);
}
// Hook call after popup form submit end

// Create random number hidden field start 
add_filter("gform_field_value_uuid", "uuid");      
function uuid($prefix = '') {
    $chars = md5(uniqid(mt_rand(), true));
    $uuid  = substr($chars,0,10) ;
    return $prefix . $uuid;
}
// Create random number hidden field end

// Add custom content after the body start
function custom_content_after_body_open_tag() { 
    $site_id = get_current_blog_id();
    if($site_id == 1){
        if ( is_front_page() ) {
            echo '<noscript><img src="https://api.fouanalytics.com/api/noscript-4794jqeee9wpcly9effj.gif"></noscript>';
        }
    }?>
    <input type="hidden" class="global_site_id" value="<?php echo $site_id;?>">
<?php
}
add_action('wp_body_open', 'custom_content_after_body_open_tag');
// Add custom content after the body end




// Add free Product Cart value 200 //
function is_free_product_allowed_for_month() {
    // Define allowed months in the array (values from 1 to 12)
    $allowed_months   = array('4');

    return in_array( date('n'), $allowed_months );
}


//add_action( 'woocommerce_before_calculate_totals', 'add_remove_free_product' );
function add_remove_free_product( $cart ) {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) )
        return;

    // Check if we are in an allowed month
    if ( ! is_free_product_allowed_for_month() )
        return;
    $site_id = get_current_blog_id();
    if ($site_id==5) {
        $free_product_id  = 20211044545; // ID of the free product
    } elseif ($site_id!=2) {
        $free_product_id  = 20210566331; // ID of the free product
    } else {
         $free_product_id  = 20210170645; // ID of the free product
    }
    
    $threshold_amount = 200; // The threshold amount for cart subtotal
    $cart_items_total = 0; // Initializing

    // Define an array of product IDs that should be excluded from counting towards the cart total
    //$excluded_product_ids = array(20210582355, 20210175610, 20211046774, 20211047690, 20211047691, 20211047692); // Add the IDs of the products to be excluded

    // Loop through cart items
    foreach ( $cart->get_cart() as $cart_item_key => $cart_item ){

        $_product = $cart_item['data'];
        $product_id = $_product->get_id();

        // Check if the free product is in cart
        if ( in_array( $free_product_id, array( $cart_item['product_id'], $cart_item['variation_id'] ) ) ) {
            $cart_item['data']->set_price(0); // Set price to Zero
            $free_item_key = $cart_item_key;

        }
        // Get cart subtotal incl. tax from items (with discounts if any)
        // if (!in_array($product_id, $excluded_product_ids)) {
        //     $cart_items_total += $cart_item['line_total'];
        // }
       
        $cart_items_total += $cart_item['line_total'];
        
    }

    // If Cart total is up to the defined amount and if the free products is not in cart, we add it.
    if ( $cart_items_total >= $threshold_amount && ! isset($free_item_key) ) {
        $cart->add_to_cart( $free_product_id );
    }
    // If cart total is below the defined amount and free product is in cart, we remove it.
    elseif ( $cart_items_total < $threshold_amount && isset($free_item_key) ) {
        $cart->remove_cart_item( $free_item_key );
    }
}

// prevent add to cart if solo3 max is in cart - START
// Remove other items when our specific product is added to cart
//add_action( 'woocommerce_add_to_cart', 'remove_other_products_on_add_to_cart', 10, 6 );
function remove_other_products_on_add_to_cart ( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ){
    // HERE set your product category (can be term IDs, slugs or names)
    $category = 'solo3';

    // We remove other items when our specific product is added to cart
    if( has_term( $category, 'product_cat', $product_id ) ) {
        foreach( WC()->cart->get_cart() as $item_key => $cart_item ){
            if( ! has_term( $category, 'product_cat', $cart_item['product_id'] ) ) {
                WC()->cart->remove_cart_item( $item_key );
            }
        }
    }
}

// Avoid other items to be added to cart when our specific product is in cart
//add_filter( 'woocommerce_add_to_cart_validation', 'check_and_limit_cart_items', 10, 3 );
function check_and_limit_cart_items ( $passed, $product_id, $quantity ){
    // HERE set your product category (can be term IDs, slugs or names)
    $category = 'solo3';

    // We exit if the cart is empty
    if( WC()->cart->is_empty() )
        return $passed;

    // CHECK CART ITEMS: search for items from product category
    foreach ( WC()->cart->get_cart() as $cart_item ){
        if( has_term( $category, 'product_cat', $cart_item['product_id'] ) ) {
            // Display an warning message
            wc_print_notice( __('Solo III can only be ordered by itself until late April).', 'woocommerce' ), 'error' );
            // Avoid add to cart
            return false;
        }
    }
    return $passed;
}
// prevent add to cart if solo3 max is in cart - END

//add_action( 'woocommerce_before_cart', 'bbloomer_check_category_in_cart' ); 
function bbloomer_check_category_in_cart() {
 
   // Set $cat_in_cart to false
   $cat_in_cart = false;
 
   // Loop through all products in the Cart
   foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
 
      // If Cart has category "download", set $cat_in_cart to true
      if ( has_term( 'solo3', 'product_cat', $cart_item['product_id'] ) ) {
         $cat_in_cart = true;
         break;
      }
   }
 
   // Do something if category "download" is in the Cart
   if ( $cat_in_cart ) {
 
      // For example, print a notice
      wc_print_notice( '<span style="color:#fbaf2c;margin: 0;padding: 0;">Solo III Shipping from 24 May.</span>', 'notice' );
 
      // Or maybe run your own function...
      // ..........
 
   }
 
}

//add_action( 'woocommerce_single_product_summary', 'return_policy', 20);
function return_policy() {
   if ( is_single()) {
        $category = 'solo3';
        
        // CHECK CART ITEMS: search for items from product category
        foreach ( WC()->cart->get_cart() as $cart_item ){
            if( has_term( $category, 'product_cat', $cart_item['product_id'] ) ) {
                // Display an warning message ?>
                <script>
                jQuery('button.single_add_to_cart_button').on('click', function (e) {
                    jQuery('.loader').css('display', 'none')
                    jQuery(".add_Cart_validation_msg p").remove();
                    jQuery(".add_Cart_validation_msg").append("<p>Solo III Shipping from 24 May.</p>");
                    jQuery('.button.single_add_to_cart_button').attr('disabled', 'disabled');
                });
                </script>
                <?php 
                wc_print_notice( __('Solo III Shipping from 24 May.', 'woocommerce' ), 'error' );
                // Avoid add to cart
                //return false;
            }
        }   
   }
}

/* Change Sold Out Text to Something Else - START */
add_filter('woocommerce_get_availability_text', 'themeprefix_change_soldout', 10, 2 );
function themeprefix_change_soldout ( $text, $product) {
    if ( !$product->is_in_stock() ) {
        $text = 'Coming Soon';
    }
    return $text;
}
/* Change Sold Out Text to Something Else - END */

add_filter( 'cdn_enabler_exclude_admin', '__return_false' );

/* Disallow the them file editor from admin - START */
function disable_mytheme_action() {
    define('DISALLOW_FILE_EDIT', TRUE);
}
add_action('admin_init','disable_mytheme_action');   
/* Disallow the them file editor from admin - END */

function enqueue_wc_cart_fragments() { wp_enqueue_script( 'wc-cart-fragments' ); }
add_action( 'wp_enqueue_scripts', 'enqueue_wc_cart_fragments' );

/* Remove “Clear” Button @ Variable Product Page - START */
add_filter('woocommerce_reset_variations_link', '__return_empty_string');
/* Remove “Clear” Button @ Variable Product Page - END */

add_filter( 'wpml_hreflangs', '__return_empty_array' );

/* V-scale Dropdown - START */
add_action('wp_ajax_vscale_shorting', 'vscale_shorting_list');
add_action('wp_ajax_nopriv_vscale_shorting', 'vscale_shorting_list');

// Get Vaporizer Review from ajax - START 
add_action('wp_ajax_vap_review', 'vap_review_list');
add_action('wp_ajax_nopriv_vap_review', 'vap_review_list');
function vap_review_list() {
    ob_start();
    $vap_name = $_POST['vap_name'];
    //echo "vap_name".$vap_name;
    if( have_rows('vaporizer_review', 503) ){
        while( have_rows('vaporizer_review', 503) ) : the_row();
            $read_review_shortcode = get_sub_field('read_review_shortcode',503);
            $write_review_shortcode = get_sub_field('write_review_shortcode',503);
            $device_name = get_sub_field('device_name',503);
            $device_icon = get_sub_field('device_icon',503);

            if($vap_name == $device_name){                
                
                echo '<script type="text/javascript" src="https://www.google.com/recaptcha/api.js" ></script>';
                echo '<script type="text/javascript" src="https://arizer.com/wp-content/plugins/woocommerce-photo-reviews/js/shortcode-review-form.min.js"></script>';
                echo '<input type="hidden" class="device_icon" name="device_icon" value="'.$device_icon.'">';
                echo '<input type="hidden" class="device_selected_title" name="device_selected_title" value="'.$device_name.'">';
                echo '<div class="product-write-review-custom">'.do_shortcode("$write_review_shortcode").'</div>';
                echo '<div class="product-review-custom"><div class="read-review_titla"><p>PAST REVIEWS:</p></div>'.do_shortcode("$read_review_shortcode").'</div>'; ?>
                    <script>
                          jQuery("#wcpr_comment_form > p.form-submit").wrap("<div class='cws_review_submit'></div>");
                            jQuery('.woo-comment-captcha').addClass('woo-login-captcha');
                            jQuery(".woo-login-captcha").insertBefore(".cws_review_submit");
                            jQuery(".cws_msg_wrapper").insertBefore(".wcpr-comment-form-title");
                            jQuery(".cws_review_submit_loader").insertAfter(".cws_review_submit");
                            
                    </script>
                     <?php //echo do_shortcode('[woocommerce_photo_reviews_form product_id="20211046767"]');?>
                <?php
                //echo '<div class="g-recaptcha woo-login-captcha" data-sitekey="6LecYLoqAAAAAGhfK_VGCseq0o0ge7flEs6d-sRC" data-secretkey="6LecYLoqAAAAAHo7kjL6jQ4Z_MYhMYwsacumaJR1"></div>';
            }
            
        endwhile;
        
        
    }
    
    die();
}
// Get Vaporizer Review from ajax - END 

/* Review NEW page list Vaporizer List - START */
add_shortcode('vap_review_list', 'vap_review_list_shortcode');
if (!function_exists('vap_review_list_shortcode')) {
function vap_review_list_shortcode()
{
    ob_start();

    if( have_rows('vaporizer_review') ){?>
        <select name="select_review_vap" class="product_cat_list_new1" id="review_vaporizer_name">
            <option value="">Select an Arizer device</option>
            <?php while( have_rows('vaporizer_review') ) : the_row();
                $device_name = get_sub_field('device_name'); ?>
                <option value="<?php echo $device_name;?>"> <?php echo $device_name; ?></option>
        
            <?php endwhile; ?>
        </select> 
        <div id="wcpr_thank_you_message" class="woocommerce-message" style="display:none;"><p>Thank you so much for reviewing our product.</p></div>
        <div class="review_listing">
            <div class="review_listig_loader" style="display:none;">
                <img src="<?php echo get_stylesheet_directory_uri().'/images/preloader.svg'?>">
            </div>
            <div class="vap_read_review"></div>
        </div>
        <?php //echo do_shortcode('[woocommerce_photo_reviews_form product_id="20211046767"]');?>
        <script>
        jQuery(document).ready(function(){
            setTimeout(function () {
                var successUrl = window.location.href.substring(window.location.href.lastIndexOf('?') + 1);
                if (successUrl == 'wcpr_thank_you_message=2') {
                    jQuery('#wcpr_thank_you_message').css( 'display','block' );
                    //jQuery("#wcpr_thank_you_message").hide('blind', {}, 500);
                }
            }, 1500);
            setTimeout(function() {
                //jQuery('#wcpr_thank_you_message').fadeOut('fast');
                var success_url = window.location.href;
                window.history.pushState({}, "", success_url.split("?")[0]);
            }, 3000);
        });
        </script>
    <?php }
}
    return ob_get_clean();
}
/* Review NEW page list Vaporizer List - END */

function wc_update_reorder_core_update($order_id, $item)
{
	global $wpdb;
	$org_item = $item;
	$org_item_meta_key = $org_item_meta_value = $tempArr = $keyArr = $valArr = array();
	foreach ($item['meta_key'] as $ky => $ordermeta_id) {
		foreach ($ordermeta_id as $key => $value) {
			$k = explode('-', $key);
			if ($k[0] == 'new') {
				$org_item_meta_key[$ky][] = $value;
			}

			if ($value == '') {
				$tempArr[] = $key;
			} else {
				$keyArr[] = $key;
			}
		}
	}
	foreach ($item['meta_value'] as $ky => $ordermeta_value) {
		foreach ($ordermeta_value as $key => $value) {
			$k = explode('-', $key);
			if ($k[0] == 'new') {
				$org_item_meta_value[$ky][] = $value;
			}

			if ($value == '') {
				//$tempArr[] = $key;
			} else {
				$valArr[$key] = $value;
			}
		}
	}
	//return array('org' => $org_item, 'item'=> $item);
	$exclude = array('_product_id', '_variation_id', '_qty', '_tax_class', '_line_subtotal_base_currency', '_line_subtotal', '_line_subtotal_tax_base_currency', '_line_subtotal_tax', '_line_total_base_currency', '_line_total', '_line_tax_base_currency', '_line_tax', '_line_tax_data');
	$order_item_data = $order_item_data_itemmeta_id = $order_item_data_id = array();

	$order_items = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}woocommerce_order_items WHERE order_id = {$order_id} AND order_item_type = 'line_item'", OBJECT);

	foreach ($order_items as $id => $order_item) {
		$order_item_data[$order_item->order_item_id] = $order_item;
		$order_item_data_id[] = $order_item->order_item_id;
	}

	$order_item_data_id_recall = $order_item_data_id;
	$order_item_data_id = implode(',', $order_item_data_id);
	$order_itemmeta = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}woocommerce_order_itemmeta WHERE order_item_id IN ({$order_item_data_id})", OBJECT);

	foreach ($order_itemmeta as $id => $order_item_meta) {
		if (in_array($order_item_meta->meta_id, $keyArr)) {
			$order_item_meta->meta_value = $valArr[$order_item_meta->meta_id];
		}
		if (!in_array($order_item_meta->meta_id, $tempArr)) {
			$order_item_data_itemmeta[$order_item_meta->order_item_id][] = $order_item_meta;
		}
	}
	$wpdb->query("DELETE FROM {$wpdb->prefix}woocommerce_order_items WHERE order_id = {$order_id} AND order_item_type = 'line_item'");
	$wpdb->query("DELETE FROM {$wpdb->prefix}woocommerce_order_itemmeta WHERE order_item_id IN ({$order_item_data_id})");
	$items_order_item_id = $item['order_item_id'];
	$item = array();
	$i = 0;
	$order_items_table = $wpdb->prefix . 'woocommerce_order_items';
	$order_itemsmeta_table = $wpdb->prefix . 'woocommerce_order_itemmeta';
	foreach ($items_order_item_id as $key => $order_item_id) {

		$rearranged_order_items = $order_item_data[$order_item_id];
		$rearranged_order_item_data_itemmeta = $order_item_data_itemmeta[$order_item_id];

		$insert_data = array(
			'order_item_id' => $order_item_data_id_recall[$i],
			'order_item_name' => $rearranged_order_items->order_item_name,
			'order_item_type' => $rearranged_order_items->order_item_type,
			'order_id' => $rearranged_order_items->order_id
		);
		$order_items_insert_id = $wpdb->insert($order_items_table, $insert_data);
		$order_items_insert_id = $wpdb->insert_id;

		if ($order_items_insert_id) {

			foreach ($rearranged_order_item_data_itemmeta as $key => $data_itemmeta_value) {
				$item['meta_key'][$order_items_insert_id] = $item['meta_value'][$order_items_insert_id] = array();
				$insert_data = array(
					'meta_id' => $data_itemmeta_value->meta_id,
					'order_item_id' => $order_items_insert_id,
					'meta_key' => $data_itemmeta_value->meta_key,
					'meta_value' => $data_itemmeta_value->meta_value
				);
				$order_itemsmeta_insert_id = $wpdb->insert($order_itemsmeta_table, $insert_data);
				$order_itemsmeta_insert_id = $wpdb->insert_id;
				if (!in_array($data_itemmeta_value->meta_key, $exclude)) {
					$item['meta_key'][$order_items_insert_id][$order_itemsmeta_insert_id] = $org_item['meta_key'][$order_item_id][$data_itemmeta_value->meta_id];
					$item['meta_value'][$order_items_insert_id][$order_itemsmeta_insert_id] = $org_item['meta_value'][$order_item_id][$data_itemmeta_value->meta_id];
				}

				if ('_line_total' == $data_itemmeta_value->meta_key && isset($org_item['line_cost'][$order_item_id])) {
					$item['line_cost'][$order_items_insert_id] = $org_item['line_cost'][$order_item_id];
				}
				if ('_qty' == $data_itemmeta_value->meta_key && $org_item['order_item_qty'][$order_item_id]) {
					$item['order_item_qty'][$order_items_insert_id] = $org_item['order_item_qty'][$order_item_id];
				}
				if ('_line_subtotal' == $data_itemmeta_value->meta_key && isset($org_item['line_subtotal'][$order_item_id])) {
					$item['line_subtotal'][$order_items_insert_id] = $org_item['line_subtotal'][$order_item_id];
				}
				if ('_line_total' == $data_itemmeta_value->meta_key && isset($org_item['line_total'][$order_item_id])) {
					$item['line_total'][$order_items_insert_id] = $org_item['line_total'][$order_item_id];
				}
				if ('_line_subtotal_tax' == $data_itemmeta_value->meta_key && $org_item['line_subtotal_tax'][$order_item_id][1]) {
					$item['line_subtotal_tax'][$order_items_insert_id][1] = $org_item['line_subtotal_tax'][$order_item_id][1];
				}
				if ('_line_tax' == $data_itemmeta_value->meta_key && $org_item['line_tax'][$order_item_id][1]) {
					$item['line_tax'][$order_items_insert_id][1] = $org_item['line_tax'][$order_item_id][1];
				}
			}
			//create array for WC() to return and update according 
			$item['order_item_id'][] = $order_items_insert_id;
			$item['order_item_tax_class'][$order_items_insert_id] = '';

			$item['refund_order_item_qty'][$order_items_insert_id] = '';
			$item['refund_line_total'][$order_items_insert_id] = '';
			$item['refund_line_tax'][$order_items_insert_id][1] = '';
			if (!empty($org_item_meta_key[$order_item_id])) {
				foreach ($org_item_meta_key[$order_item_id] as $key => $order_item_idmeta) {
					array_push($item['meta_key'][$order_items_insert_id], $order_item_idmeta);
				}
				foreach ($org_item_meta_value[$order_item_id] as $key => $order_item_valuemeta) {
					array_push($item['meta_value'][$order_items_insert_id], $order_item_valuemeta);
				}
			}
		}
		$i++;
	}
	$r = array_merge($org_item, $item);
	return array('org' => $org_item, 'item' => $r);
}





function vscale_shorting_list() {
    ob_start();
    $post = get_post();
    $post_id  = $post->ID;
    $vscale_name = $_POST['vscale_name'];
    $vscale_cat = $_POST['vscale_cat'];
    $vscale_vap = get_field('v-scale_vape_process',$vscale_cat);
    //echo "<pre>";print_r($vscale_vap); 20211072151
    if( $vscale_vap ) {
        foreach ( $vscale_vap as $vscale ) { 
            if($vscale['vaporizer_name'] == $vscale_name){
                $vscale_desk_img = get_sub_field('vaporizer_desktop_image');
                $vap_dektop_image = $vscale['vaporizer_desktop_image']['url'];
                $vap_mobile_image = $vscale['vaporizer_mobile_image']['url']; ?>
                <img src="<?php echo $vap_dektop_image;?>" class="vap_desk_image">
                <img src="<?php echo $vap_mobile_image;?>" class="vap_mob_image">
            <?php } 
        }
    }
    die();
}
/* Accessories page shorting product - END */



/* Accessories NEW page list category name - START */
add_shortcode('product_texonomy_list_new', 'product_texonomy_list_new_shortcode');
if (!function_exists('product_texonomy_list_new_shortcode')) {
    function product_texonomy_list_new_shortcode($atts)
    {
        ob_start();
        $filter = '';
        //If search by left side bar product/category
        if(!empty($atts['carids']) && isset($atts['carids']))
        {
            $ids = explode(',',$atts['carids']);  
        }
        $terms = get_terms( 'product_cat', array(
            'include' => $atts['carids'],
        ) );
        
        // Output:
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) )
        { ?>
            <select name="product_cat_list_new" class="product_cat_list_new">
                <option value="">Please select Product from the dropdown</option>
            <?php foreach ( $terms as $term ) { ?>
                <option value="<?php echo $term->name;?>"> <?php echo $term->name; ?></option>
            <?php } ?>
            </select> 
            <div class="filter_product_list"></div>
        <?php }
    }
    return ob_get_clean();
}
/* Accessories NEW page list category name - END */

add_action( 'wp_enqueue_scripts', 'enqueue_dompurify_script' );
function enqueue_dompurify_script() {
    // Load DOMPurify from CDN (latest stable version)
    wp_enqueue_script(
        'dompurify',
        get_stylesheet_directory_uri() . '/js/purify.min.js',
        array( ), 
        '3.0.9',
        true
    );
    
}


/*function wsal_fix_capabilities() {
    $role = get_role( 'administrator' );
    if ( $role ) {
        $role->add_cap( 'manage_security', true );
    }
}
add_action( 'init', 'wsal_fix_capabilities' );*/


add_filter('comments_clauses', function($clauses) {
    if (strpos($clauses['join'], 'wp_8_posts.ID') !== false) {
        // Replace wrong alias with the correct alias
        $clauses['join'] = str_replace(
            'wp_8_posts.ID',
            'wp_posts_to_exclude_reviews.ID',
            $clauses['join']
        );
    }
    return $clauses;
});

/**
 * Sanitize billing data only before Moneris payment request
 * Keeps original order data intact
 */
add_filter( 'woocommerce_payment_gateway_moneries_request_data', 'sanitize_data_for_moneris_only', 10, 2 );
function sanitize_data_for_moneris_only( $request_data, $order ) {

    $fields_to_clean = array(
        'billing_city',
        'billing_address_1',
        'billing_address_2',
    );

    foreach ( $fields_to_clean as $field ) {
        if ( ! empty( $request_data[ $field ] ) ) {
            // Remove apostrophes and special characters that Moneris rejects
            $request_data[ $field ] = preg_replace( "/[\'\"\`]/", '', $request_data[ $field ] );
        }
    }

    return $request_data;
}

// Remove special characters (names, city, state, etc.) - START 
add_filter( 'woocommerce_checkout_posted_data', 'wc_remove_special_chars_checkout' );
function wc_remove_special_chars_checkout( $data ) {

    $fields = array(
        'billing_first_name',
        'billing_last_name',
        'billing_city',
        'shipping_first_name',
        'shipping_last_name',
        'shipping_city',
    );

    foreach ( $fields as $field ) {
        if ( ! empty( $data[ $field ] ) ) {
            $data[ $field ] = preg_replace( '/[^a-zA-Z\s]/', '', $data[ $field ] );
        }
    }

    return $data;
}
// Remove special characters (names, city, state, etc.) - END