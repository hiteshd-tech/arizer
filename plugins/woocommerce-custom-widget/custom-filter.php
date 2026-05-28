<?php
/*
* Plugin Name: CWS - Woocommerce Custom Plugin
* Plugin URI:  https://centricwebsolution.com
* Description: Filter option for category on sidebar
* Version: 1.0.0
* Author:  Team CWS
* Author URI: https://centricwebsolution.com
*/


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
define( 'ARZ_DIR', plugin_dir_path( __FILE__ ) );   // Defining plugin dir path.
define( 'ARZ_URL', plugin_dir_url( __FILE__ ) );   // Defining plugin dir path.

/*----------------------------------------------
    Including Files
----------------------------------------------*/
include(ARZ_DIR . 'inc/pro-filter-result.php');         //Display category filter result on accessory page [wp_custom_cat_product]
// include(ARZ_DIR . 'inc/bundle-products.php');           //Display bundle products result from shortcode [bundles_product carids='']
include(ARZ_DIR . 'inc/bundle-products-new.php');           //Display bundle products result from shortcode [bundles_sub_product id= title='Air II Bundles']
include(ARZ_DIR . 'inc/ajax-product-add-to-cart.php');  //Add product to cart using Ajax (Return view cart link)
$current_blog_id = get_current_blog_id();
//if($current_blog_id!=5){
    include(ARZ_DIR . 'arizer-agelimit/az-agelimit.php');   //Specially crafted for arizer to filter age by birth date on Checkout page.
//}
include(ARZ_DIR . 'inc/single-products-page.php');      //Display single ploduct details on page [get_arizer_product id=#]
//include(ARZ_DIR . 'wc-variation-swatches/variation-swatches-for-woocommerce.php');  //WC product attribute color options
include(ARZ_DIR . 'inc/sendy-subscribe.php');   //Sendy newsletter

include(ARZ_DIR . 'shipping-tracking/shipping-tracking-code.php');   //Shipping Tracking Code

//Botanic products custom post type
include(ARZ_DIR . 'inc/aromatherapy.php');

//Filter order by product Name and ID
if ( ! class_exists( 'WC_Search_Orders_By_Product' ) ) {
	include_once 'wc-search-product/wc-search-orders-by-product.php';
}
/*----------------------------------------------
    Class
----------------------------------------------*/
class Bi_Widget_Product extends WP_Widget
{
    /*--------Function Construct--------*/
    function __construct()
    {
        parent::__construct(
                'woocommerce_ndbProducts',
                __( 'Products by category', 'ndb' ),
                array('description' => __( 'This plugin displays a list of products of a certain category on your website.', 'ndb' )) 
                );
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'), 15);
        add_action( 'wp_head', array($this, 'add_head_html') );
        add_action('init', array($this, 'create_aromatherapy_post'));
    }

    public function create_aromatherapy_post() {
        register_post_type('aromatherapy-post',
            array(
                'labels' => array(
                    'name' => _('Aromatherapy'),
                    'singular_name' => _('aromatherapy-post'),
                ),
                'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
                'public' => true,
                'has_active' => true,
                'rewrite' => array('slug' => 'aromatherapy-post'),
                'show_in_rest' => true,
            )
        );
    }

    /*--------Load Jquery--------*/
    public function enqueue_scripts() {
        global $post;
        switch($post->post_name)
        {
            case 'accessories':
                wp_enqueue_script( 'accessoriesjax' , ARZ_URL . 'js/select_new.js', array('jquery'), WC_VERSION, true);
                wp_localize_script( 'accessoriesjax', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
                break;
        }//end switch
        
        wp_enqueue_script (  'jquery-ui-dialog' );
        wp_enqueue_style (  'wp-jquery-ui-dialog');
        wp_enqueue_script( 'ajax-script' , ARZ_URL . 'js/custom.js', array('jquery'), WC_VERSION, true);//@Call custom js for bundle product
        wp_localize_script( 'ajax-script', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );//Load admin ajax file
        wp_enqueue_script( 'sendyajax' , ARZ_URL . 'js/sendy.js', array('jquery'), WC_VERSION, true);
        wp_localize_script( 'sendyajax', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    }

    /*--------Function widget filter query--------*/
    public function widget( $args, $instance ) {
        extract( $args );
        $title = apply_filters( 'widget_title', $instance['title']);
        $ids   = $instance['ids'];
        $arr_id = explode(',',$ids);

        if ( $title )
            echo $before_title . $title . $after_title;

        $args = array(
          'taxonomy' => 'product_cat',
          'hide_empty' => false,
          'parent'   => 0,
          'hierarchical' => 1,
          'include'  => $arr_id,
        );
        $product_cat = get_terms( $args ); ?>
        <div class="accessories-sidebar">
            <input type="hidden" name="filter_accessory" id="filter_accessory" value="">
            <h2 class="widget-title">Products</h2>
            <div class="wpf_item">
                <ul class="wpf_hierachy">
                <?php
                foreach ($product_cat as $parent_product_cat)
                {
                    echo '<li><label><input id="wpf_'.$parent_product_cat->term_id.'" type="checkbox" class="change_product cat_'.$parent_product_cat->slug.'" name="wpf_pro" value="'.$parent_product_cat->slug.'"><span class="check"></span>'.$parent_product_cat->name.'</label></li>';
                } ?>
                </ul>
            </div>
            <h2 class="widget-title">Categories</h2>
            <div class="wpf_item">
                <ul class="wpf_hierachy">
                    <li><label><input id="wpf_1" type="checkbox" class="change_category" name="wpf_cat" value="botanicals"><span class="check"></span>Botanicals</label></li>
                    <li><label><input id="wpf_2" type="checkbox" class="change_category" name="wpf_cat" value="cases-containers"><span class="check"></span>Cases & Containers</label></li>
                    <li><label><input id="wpf_3" type="checkbox" class="change_category" name="wpf_cat" value="merch"><span class="check"></span>Merch</label></li>
                    <li><label><input id="wpf_4" type="checkbox" class="change_category" name="wpf_cat" value="parts-accessories"><span class="check"></span>Parts & Accessories</label></li>
                    <li><label><input id="wpf_5" type="checkbox" class="change_category" name="wpf_cat" value="power"><span class="check"></span>Power</label></li>
                </ul>
            </div>
        </div>
        <?php wp_reset_postdata();
    }

    /*--------Function form admin widget form--------*/
    public function form($instance){
        $title = (isset($instance['title'])) ? $instance['title'] : __( 'Products', 'ndb' );
        $ids = $instance['ids']; ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>"  name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('ids'); ?>"><?php _e('Category:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('ids'); ?>"  name="<?php echo $this->get_field_name( 'ids' ); ?>" type="text" value="<?php echo esc_attr( $ids ); ?>" />
        </p>
        <?php
    }
    /*--------Function update save data--------*/
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['ids'] = ( ! empty( $new_instance['ids'] ) ) ? strip_tags( $new_instance['ids'] ) : '';
        return $instance;
    }
    // Add scripts to wp_head()
    function add_head_html() { 
        global $sitepress;
        ?>
    <div class="blankPopup" style="display:none;"></div>
        <div id="mySidebar" class="sidebar" style="display: none;">
        
        <?php $site_id = get_current_blog_id();
	    if($site_id==8){ 
            $current_language = $sitepress->get_current_language(); ?>
            <input type="hidden" class="current_language" value="<?php echo $current_language;?>">
            <?php if($current_language == 'fr'){
                ?><span class="cart-title">VOTRE PANIER<a href="javascript:void(0)" class="cartclose">×</a></span><?php
            }
            elseif($current_language == 'de'){
                ?><span class="cart-title">IHR WARENKORB<a href="javascript:void(0)" class="cartclose">×</a></span><?php
            }
            elseif($current_language == 'it'){
                ?><span class="cart-title">IL TUO CARRELLO<a href="javascript:void(0)" class="cartclose">×</a></span><?php
            }
            elseif($current_language == 'es'){
                ?><span class="cart-title">TU CARRITO<a href="javascript:void(0)" class="cartclose">×</a></span><?php
            }
            else{
                ?><h3 id="order_review_heading"><?php esc_html_e('YOUR CART', 'woocommerce'); ?></h3><?php
            }
        } elseif($site_id==1) { ?>
            <?php echo do_shortcode('[elementor-template id="20210856553"]');?>
            <span class="cart-title">YOUR CART<a href="javascript:void(0)" class="cartclose">×</a></span>
        <?php } else {?>
            <span class="cart-title">YOUR CART<a href="javascript:void(0)" class="cartclose">×</a></span>
        <?php } ?>
                
            <div class="cws-cart">
                <?php //echo do_shortcode( '[woocommerce_cart]' ); 
                if (!is_wc_endpoint_url('order-pay')) {
                    echo do_shortcode('[woocommerce_cart]');
                }
                ?>
            </div>
        </div>
        <div class="elementor-menu-cart__container elementor-lightbox elementor-menu-cart--shown" id="cart__container" style="display: none;"></div>
    <?php }
}//End class
