<?php
/*-------------------------
Old accessories page view start
-------------------------*/
function wp_custom_cat_product_view($atts){

    // if( is_admin() )
    //     return;
    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 30;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 1;

    $filter = '';
    //If search by left side bar product/category
    if(!empty($atts['carids']) && isset($atts['carids']))
    {
        $ids = explode(',',$atts['carids']);
        $filter = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $ids,
        );
    }
    //If search by keyword
    if(!empty($atts['keyword']))
    {
        
    }
    $args = array(
        'posts_per_page' => -1,
        'paged'    => $page,
        'tax_query' => array(
            'relation' => 'AND',
            $filter,
        ),
        'post_type' => 'product',
        'post_status' => 'publish',
        'order' => 'ASC',
        'orderby' => 'menu_order',
    );
    $loop = new WP_Query($args);
    ob_start();
    if ($loop->have_posts()) { ?>
        <div class="accessories_listing_page">
            <div class="woocommerce">
            <?php
                wp_enqueue_script( 'wc-single-product' );
                while ($loop->have_posts()) : $loop->the_post(); ?>
                    <!-- <div class="single-product"> -->
                        <?php wc_get_template_part( 'content', 'single-product' ); ?>
                    <!-- </div> -->
                <?php
                endwhile;
                woocommerce_product_loop_end(); ?>
            </div>
        </div>
    <?php
    } else { wc_get_template( 'loop/no-products-found.php' ); }
    wp_reset_postdata();
    wp_reset_query();
    return ob_get_clean();
}
add_shortcode('wp_custom_cat_product', 'wp_custom_cat_product_view');

//Ajax function filter product
function custom_action_callback_wp() {
    $key='';
    if(isset($_POST['keyword']))
    {
        $key = $_POST['keyword'];
    }
    if(!empty($_POST['catarr']))
    {
        $catIds = implode(',', $_POST['catarr']);
    }
    do_shortcode('[wp_custom_cat_product carids="'.$catIds.'" keyword="'.$key.'"]');
    die;
}
add_action('wp_ajax_custom_cat_product_filter', 'custom_action_callback_wp');
add_action('wp_ajax_nopriv_custom_cat_product_filter', 'custom_action_callback_wp');

//Function for on page scroll
add_action('wp_ajax_nopriv_more_post_ajax', 'callback_more_post_ajax');
add_action('wp_ajax_more_post_ajax', 'callback_more_post_ajax');
function callback_more_post_ajax()
{
    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 10;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 0;

    if(!empty($_POST['catarr']) && isset($_POST['catarr']))
    {
        $catIds = implode(',', $_POST['catarr']);
    }

    $filter = '';
    if($catIds != '')
    {
        $ids = explode(',',$catIds);
        $filter = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $ids,
        );
    } else {
        // $ids = array('botanicals-air','parts-accessories-solo','cases-containers-air','merch-air','parts-accessories-air','power-air','botanicals-solo','cases-containers-solo','merch-solo','parts-accessories-solo','power-solo');
        $ids = array('arizer-air-botanicals','arizer-air-parts','arizer-air-cases-containers','arizer-air-merch','arizer-air-power','air2-botanicals','air2-parts','air2-cases-containers','air2-merch','air2-power','argo-botanicals','argo-parts','argo-cases-containers','argo-merch','argo-power','v-tower-botanicals','v-tower-parts','v-tower-cases-containers','v-tower-merch','v-tower-power','extreme-q-botanicals','extreme-q-parts','extreme-q-cases-containers','extreme-q-merch','extreme-q-power','solo-botanicals','solo-cases-containers','solo-merch','solo-parts','solo-power','solo2-botanicals','solo2-cases-containers','solo2-merch','solo2-parts','solo2-power');
        $filter = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $ids,
        );
    }
    //If search by keyword
    if(!empty($atts['keyword']))
    {
        
    }
    $args = array(
        'posts_per_page' => $ppp,
        'tax_query' => array(
            'relation' => 'AND',
            $filter,
        ),
        'post_type' => 'product',
        'order' => 'ASC',
        'orderby' => 'title',
        'paged'    => $page,
    );
    // print_r($args);
    $html = '';
    $loop = new WP_Query($args);
    //if( !is_admin() )
    {
        if ($loop->have_posts()) {
            wp_enqueue_script( 'wc-single-product' );
            while ($loop->have_posts()) : $loop->the_post();
                //$html .= '<div class="single-product">';
                    wc_get_template_part( 'content', 'single-product' );
                //$html .= '</div>';
            endwhile;
            woocommerce_product_loop_end();
        }
        wp_reset_postdata();
        // wp_reset_query();
    }
    //echo $html;
    wp_die();
}
/*-------------------------
Old accessories page view end
-------------------------*/


/*-------------------------
New accessories page view start
-------------------------*/
add_action('wp_ajax_custom_cat_product_new_layout_view', 'wp_custom_cat_product_new_view');
add_action('wp_ajax_nopriv_custom_cat_product_new_layout_view', 'wp_custom_cat_product_new_view');
function wp_custom_cat_product_new_view()
{
    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 20;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 1;

    $slub = '';
    if(!empty($_POST['slug']) && isset($_POST['slug']))
    {
        $slub = $_POST['slug'];
    }

    $filter = '';
    if($slub != '')
    {
        $wc_query = new WP_Query( array(
            'post_type' => 'product',
            'name' => $slub,
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'order' => 'ASC',
            'orderby' => 'title',
            'paged'    => $page,
        ));
    } else {
        //$ids = array('botanicals-arizer-air','parts-accessories-arizer-air','cases-containers-arizer-air','merch-arizer-air','power-arizer-air','botanicals-arizer-air-2','parts-accessories-arizer-air-2','cases-containers-arizer-air-2','merch-arizer-air-2','power-arizer-air-2','botanicals-argo','parts-accessories-argo','cases-containers-argo','merch-argo','power-argo','botanicals-arizer-v-tower','parts-accessories-arizer-v-tower','cases-containers-arizer-v-tower','merch-arizer-v-tower','power-arizer-v-tower','botanicals-arizer-extreme-q','parts-accessories-arizer-extreme-q','cases-containers-arizer-extreme-q','merch-arizer-extreme-q','power-arizer-extreme-q','botanicals-arizer-solo','cases-containers-arizer-solo','merch-arizer-solo','parts-accessories-arizer-solo','power-arizer-solo','botanicals-arizer-solo-2','cases-containers-arizer-solo-2','merch-arizer-solo-2','parts-accessories-arizer-solo-2','power-arizer-solo-2');
        $ids = array('arizer-air-botanicals','arizer-air-parts','arizer-air-cases-containers','arizer-air-merch','arizer-air-power','air2-botanicals','air2-parts','air2-cases-containers','air2-merch','air2-power','argo-botanicals','argo-parts','argo-cases-containers','argo-merch','argo-power','v-tower-botanicals','v-tower-parts','v-tower-cases-containers','v-tower-merch','v-tower-power','extreme-q-botanicals','extreme-q-parts','extreme-q-cases-containers','extreme-q-merch','extreme-q-power','solo-botanicals','solo-cases-containers','solo-merch','solo-parts','solo-power','solo2-botanicals','solo2-cases-containers','solo2-merch','solo2-parts','solo2-power');
        $filter = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $ids,
            'operator' => 'IN',
        );
        $wc_query = new WP_Query( array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'order' => 'ASC',
            'orderby' => 'title',
            'paged'    => $page,
            'tax_query' => array(
                'relation' => 'AND',
                $filter,
            )
        ));
    }
    // print_r($wc_query);
    ?>
    <div class="woocommerce columns-4">
        <ul class="products columns-4 product-listing rander_product">
            <?php if ($wc_query->have_posts()) : ?>
            <?php while ($wc_query->have_posts()) : $wc_query->the_post(); ?>
            <li class="product">
                <div class="pro_image"><a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID(); ?>"><?php the_post_thumbnail(); ?><div class="view_details">View Details</div></a></div>
                <h2 class="woocommerce-loop-product__title"><a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID(); ?>"><?php the_title(); ?></a></h2>
                <span class="price">
                <?php
                $_product = new WC_Product( get_the_ID() );
                $is_on_sale = $_product->is_on_sale();
                if ( $is_on_sale ) {
                    echo apply_filters( 'woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key );
                } else {
                    echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                } ?>
                </span>
                <?php woocommerce_template_loop_add_to_cart();?>
                <div class="dialog-form" id="dialog-form-<?php echo get_the_ID();?>" class="dialog-form" style="display:none;"><?php echo do_shortcode('[product_page id="'.get_the_ID().'"]');?></div>
            </li>
             <?php endwhile; ?>
             <?php woocommerce_product_loop_end(); wp_reset_postdata(); ?>
             <?php else:  ?>
             <li>
                  <?php _e( 'No Products' ); ?>
             </li>
             <?php endif; ?>
        </ul>
    </div>
    <?php
    die;
}

//Start accessory page shortcode to display products
add_shortcode('wp_custom_cat_product_new_layout', 'wp_custom_cat_product_new_shortcode');
function wp_custom_cat_product_new_shortcode()
{
    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 20;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 1;

    $slub = '';
    if(!empty($_POST['slug']) && isset($_POST['slug']))
    {
        $slub = $_POST['slug'];
    }

    $filter = '';
    if($slub != '')
    {
        $wc_query = new WP_Query( array(
            'post_type' => 'product',
            'name' => $slub,
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'order' => 'ASC',
            'orderby' => 'title',
            'paged'    => $page,
        ));
    } else {
        // $ids = array('botanicals-arizer-air','parts-accessories-arizer-air','cases-containers-arizer-air','merch-arizer-air','power-arizer-air','botanicals-arizer-air-2','parts-accessories-arizer-air-2','cases-containers-arizer-air-2','merch-arizer-air-2','power-arizer-air-2','botanicals-argo','parts-accessories-argo','cases-containers-argo','merch-argo','power-argo','botanicals-arizer-v-tower','parts-accessories-arizer-v-tower','cases-containers-arizer-v-tower','merch-arizer-v-tower','power-arizer-v-tower','botanicals-arizer-extreme-q','parts-accessories-arizer-extreme-q','cases-containers-arizer-extreme-q','merch-arizer-extreme-q','power-arizer-extreme-q','botanicals-arizer-solo','cases-containers-arizer-solo','merch-arizer-solo','parts-accessories-arizer-solo','power-arizer-solo','botanicals-arizer-solo-2','cases-containers-arizer-solo-2','merch-arizer-solo-2','parts-accessories-arizer-solo-2','power-arizer-solo-2');

        //$ids = array('arizer-air-botanicals','arizer-air-parts','arizer-air-cases-containers','arizer-air-merch','arizer-air-power','air2-botanicals','air2-parts','air2-cases-containers','air2-merch','air2-power','argo-botanicals','argo-parts','argo-cases-containers','argo-merch','argo-power','v-tower-botanicals','v-tower-parts','v-tower-cases-containers','v-tower-merch','v-tower-power','extreme-q-botanicals','extreme-q-parts','extreme-q-cases-containers','extreme-q-merch','extreme-q-power','solo-botanicals','solo-cases-containers','solo-merch','solo-parts','solo-power','solo2-botanicals','solo2-cases-containers','solo2-merch','solo2-parts','solo2-power');

        $ids = array('argo-parts','argo-power','argo-cases-containers','argo-merch','argo-botanicals','air2-parts','air2-power','air2-cases-containers','air2-merch','air2-botanicals','arizer-air-parts','arizer-air-power','arizer-air-cases-containers','arizer-air-merch','arizer-air-botanicals','solo2-parts','solo2-power','solo2-cases-containers','solo2-merch','solo2-botanicals','solo-parts','solo-power','solo-cases-containers','solo-merch','solo-botanicals','extreme-q-parts','extreme-q-power','extreme-q-cases-containers','extreme-q-merch','extreme-q-botanicals','v-tower-parts','v-tower-power','v-tower-cases-containers','v-tower-merch','v-tower-botanicals');
        $post_ids = array();
        foreach ($ids as $key => $value) {
            
            $filter = array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $value,
                'operator' => 'IN',
            );
            $wc_query1 = new WP_Query( array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'order' => 'ASC',
                'orderby' => 'menu_order',
                'tax_query' => array(
                    'relation' => 'AND',
                    $filter,
                )
            ));

            if ($wc_query1->have_posts()) {
                while ($wc_query1->have_posts()) : $wc_query1->the_post();
                    $post_ids[] = get_the_ID();
                endwhile;
            }
        }

        //echo "<pre>";print_r($post_ids);die;

        $wc_query = new WP_Query( array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'order' => 'ASC',
            'orderby' => 'post__in',
            'post__in' => $post_ids,
            'paged'    => $page
        ));

        //echo $wc_query->request;die;
    }
    $cart_item_key='';
    $cart_item='';
    // print_r($wc_query);
    $html='';
    ?>
    <div class="woocommerce columns-4"><ul class="products columns-4 product-listing rander_product">
    <?php
    if ($wc_query->have_posts()) :
        while ($wc_query->have_posts()) : $wc_query->the_post();
            ?>
            <li class="product">
                <div class="pro_image">
                    <a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID() ?>"><?php echo get_the_post_thumbnail(get_the_ID()) ?>
                        <div class="view_details">View Details</div>
                    </a>
                </div>
                <h2 class="woocommerce-loop-product__title">
                    <a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID() ?>"><?php echo get_the_title() ?></a>
                </h2>
                <span class="price">
                <?php
                $_product = new WC_Product( get_the_ID() );
                $is_on_sale = $_product->is_on_sale();
                //Get product price
                ob_start();
                wc_get_template( 'loop/price.php' );
                $priceHtml = ob_get_clean();
                echo $priceHtml;
                ?>
                </span>
                <?php
                ob_start();
                woocommerce_template_loop_add_to_cart();
                $output = ob_get_clean();
                echo $output;
                ?>
                <div class="dialog-form" id="dialog-form-<?php echo get_the_ID() ?>" class="dialog-form" style="display:none;">
                    <?php
                    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 6 );
                    add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title1', 7 );
                    ?>
                    <?php echo do_shortcode('[product_page id="'.get_the_ID().'"]');?>
                </div>
            </li>
            <?php
        endwhile;
        woocommerce_product_loop_end(); wp_reset_postdata();
    else:
        ?>
        <li><?php echo _e( 'No Products' ) ?></li>
        <?php
    endif;
    ?>
    </ul>
    </div>
    <?php
}

function woocommerce_template_single_title1(){
    ?>
        <h2 class="product_title entry-title"><?php the_title(); ?></h2>
    <?php
}
//End accessory page shortcode to display products

//Page Load more products
function wp_custom_cat_product_load()
{
    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 20;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 1;
    $catIds = '';
    if(!empty($_POST['catarr']) && isset($_POST['catarr']))
    {
        $catIds = implode(',', $_POST['catarr']);
    }

    $filter = '';
    if($catIds != '')
    {
        $ids = explode(',',$catIds);
        $post_ids = array();
        foreach ($ids as $key => $value) {
            
            $filter = array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $value,
                'operator' => 'IN',
            );
            $wc_query1 = new WP_Query( array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page' => 25,
                'order' => 'ASC',
                'orderby' => 'menu_order',
                'tax_query' => array(
                    'relation' => 'AND',
                    $filter,
                )
            ));

            if ($wc_query1->have_posts()) {
                while ($wc_query1->have_posts()) : $wc_query1->the_post();
                    $post_ids[] = get_the_ID();
                endwhile;
            }
        }
        //echo "<pre>";print_r($ids);die;
        /*$filter = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $ids,
        );*/
    } else {
        // $ids = array('botanicals-arizer-air','parts-accessories-arizer-air','cases-containers-arizer-air','merch-arizer-air','power-arizer-air','botanicals-arizer-air-2','parts-accessories-arizer-air-2','cases-containers-arizer-air-2','merch-arizer-air-2','power-arizer-air-2','botanicals-argo','parts-accessories-argo','cases-containers-argo','merch-argo','power-argo','botanicals-arizer-v-tower','parts-accessories-arizer-v-tower','cases-containers-arizer-v-tower','merch-arizer-v-tower','power-arizer-v-tower','botanicals-arizer-extreme-q','parts-accessories-arizer-extreme-q','cases-containers-arizer-extreme-q','merch-arizer-extreme-q','power-arizer-extreme-q','botanicals-arizer-solo','cases-containers-arizer-solo','merch-arizer-solo','parts-accessories-arizer-solo','power-arizer-solo','botanicals-arizer-solo-2','cases-containers-arizer-solo-2','merch-arizer-solo-2','parts-accessories-arizer-solo-2','power-arizer-solo-2');
        $ids = array('argo-parts','argo-power','argo-cases-containers','argo-merch','argo-botanicals','air2-parts','air2-power','air2-cases-containers','air2-merch','air2-botanicals','arizer-air-parts','arizer-air-power','arizer-air-cases-containers','arizer-air-merch','arizer-air-botanicals','solo2-parts','solo2-power','solo2-cases-containers','solo2-merch','solo2-botanicals','solo-parts','solo-power','solo-cases-containers','solo-merch','solo-botanicals','extreme-q-parts','extreme-q-power','extreme-q-cases-containers','extreme-q-merch','extreme-q-botanicals','v-tower-parts','v-tower-power','v-tower-cases-containers','v-tower-merch','v-tower-botanicals');
        //if( empty($post_ids) && !isset($post_ids)){
            $post_ids = array();
        //}
        foreach ($ids as $key => $value) {
            
            $filter = array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $value,
                'operator' => 'IN',
            );
            $wc_query1 = new WP_Query( array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'order' => 'ASC',
                'orderby' => 'menu_order',
                'tax_query' => array(
                    'relation' => 'AND',
                    $filter,
                )
            ));

            if ($wc_query1->have_posts()) {
                while ($wc_query1->have_posts()) : $wc_query1->the_post();
                    $post_ids[] = get_the_ID();
                endwhile;
            }
        }

        //echo "<pre>";print_r($post_ids);die;

        /*$wc_query = new WP_Query( array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => $ppp,
            'order' => 'ASC',
            'orderby' => 'post__in',
            'post__in' => $post_ids,
            'paged'    => $page
        ));*/
    }

    /*$wc_query = new WP_Query( array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $ppp,
        'order' => 'ASC',
        'orderby' => 'menu_order',
        'paged'    => $page,
        'tax_query' => array(
            'relation' => 'AND',
            $filter,
        )
    ));*/
    $wc_query = new WP_Query( array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $ppp,
        'order' => 'ASC',
        'orderby' => 'post__in',
        'post__in' => $post_ids,
        'paged'    => $page
    ));

    $html='';
    if ($wc_query->have_posts()) : ?>
        <?php while ($wc_query->have_posts()) : $wc_query->the_post();
        ?>    
        <li class="product">
            <div class="pro_image">
                <a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID() ?>"><?php echo get_the_post_thumbnail(get_the_ID()) ?>
                    <div class="view_details">View Details</div>
                </a>
            </div>
            <h2 class="woocommerce-loop-product__title">
                <a href="javascript:;" class="product_type_variable" data-product_id="<?php echo get_the_ID() ?>"><?php echo get_the_title() ?></a>
            </h2>
            <span class="price">
                <?php
                $_product = new WC_Product( get_the_ID() );
                $is_on_sale = $_product->is_on_sale();
                //Get product price
                ob_start();
                wc_get_template( 'loop/price.php' );
                $priceHtml = ob_get_clean();
                echo $priceHtml;
                //Get product price
                /*if ( $is_on_sale ) {
                    $html .= apply_filters( 'woocommerce_cart_item_price', $_product->get_price_html(), $cart_item, $cart_item_key );
                } else {
                    $html .= apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                }*/
                ?>
            </span>
            <?php
            ob_start();
            woocommerce_template_loop_add_to_cart();
            $output = ob_get_clean();
            echo $output;
            ?>
            <div class="dialog-form" id="dialog-form-<?php echo get_the_ID() ?>" class="dialog-form" style="display:none;">
                <?php
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 6 );
                add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title1', 7 );
                ?>
                <?php echo do_shortcode('[product_page id="'.get_the_ID().'"]');?>
            </div>
         </li>
         <?php
        endwhile;
        woocommerce_product_loop_end(); wp_reset_postdata();
    endif;
    die;
}
add_action('wp_ajax_custom_cat_product_load', 'wp_custom_cat_product_load');
add_action('wp_ajax_nopriv_custom_cat_product_load', 'wp_custom_cat_product_load');

//Display only one product by URL
function custom_product_from_url_filter_callback() {
    $slug = '';
    if(!empty($_POST['slug']))
    {
        $slub = $_POST['slug'];
        // $_product = get_page_by_path( $slub, OBJECT, 'product' );
        // $id = $_product->ID;
        // echo do_shortcode('[products ids="'.$id.'"]');
    }

    $ppp = (isset($_POST["ppp"])) ? $_POST["ppp"] : 20;
    $page = (isset($_POST['paged'])) ? $_POST['paged'] : 1;
    $filter = array(
        'taxonomy' => 'product_visibility',
        'field' => 'slug',
        'terms' => $slub,
        'operator' => 'IN',
    );

    $wc_query = new WP_Query( array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => $ppp,
        'order' => 'ASC',
        'orderby' => 'title',
        'paged'    => $page,
        'tax_query' => array(
            'relation' => 'AND',
            $filter,
        )
    ));
    print_r($wc_query);
    return;
}
// add_action('wp_ajax_custom_product_from_url_filter', 'custom_product_from_url_filter_callback');
// add_action('wp_ajax_nopriv_custom_product_from_url_filter', 'custom_product_from_url_filter_callback');

//Function for render filter html
function wp_accessories_filter_shortcode_view($atts) {
    $ids   = $atts['ids']; //'17,111,52,53,117,54,55';
    $arr_id = explode(',',$ids);

    $args = array(
      'taxonomy' => 'product_cat',
      'hide_empty' => false,
      'parent'   => 0,
      'hierarchical' => 1,
      'include'  => $arr_id,
    );
    $product_cat = get_terms( $args ); ?>
    <div class="ass_filter">
        <a id='formButton'>Filter</a>
        <div class="accessories-sidebar" style="display:none;position:absolute;z-index:999;">
            <input type="hidden" name="filter_accessory_new" id="filter_accessory_new" value="">
            <h2 class="widget-title">Products</h2>
            <div class="wpf_item">
                <ul class="wpf_hierachy">
                <?php
                foreach ($product_cat as $parent_product_cat)
                {
                    echo '<li><label><input id="wpf_'.$parent_product_cat->term_id.'" type="checkbox" class="change_product_new cat_'.$parent_product_cat->slug.'" data-cat_name="'.$parent_product_cat->name.'" data-cat_id="'.$parent_product_cat->term_id.'" name="wpf_pro_new" value="'.$parent_product_cat->slug.'"><span class="check"></span>'.$parent_product_cat->name.'</label></li>';
                } ?>
                </ul>
            </div>
            <h2 class="widget-title">Categories</h2>
            <div class="wpf_item">
                <ul class="wpf_hierachy">
                    <li><label><input id="wpf_1" type="checkbox" data-cat_id="1" data-cat_name="Botanicals" class="change_category_new" name="wpf_cat_new" value="botanicals"><span class="check"></span>Botanicals</label></li>
                    <li><label><input id="wpf_2" type="checkbox" data-cat_id="2" data-cat_name="Cases & Containers" class="change_category_new" name="wpf_cat_new" value="cases-containers"><span class="check"></span>Cases & Containers</label></li>
                    <li><label><input id="wpf_3" type="checkbox" data-cat_id="3" data-cat_name="Merch" class="change_category_new" name="wpf_cat_new" value="merch"><span class="check"></span>Merch</label></li>
                    <li><label><input id="wpf_4" type="checkbox" data-cat_id="4" data-cat_name="Parts & Accessories" class="change_category_new" name="wpf_cat_new" value="parts"><span class="check"></span>Parts & Accessories</label></li>
                    <li><label><input id="wpf_5" type="checkbox" data-cat_id="5" data-cat_name="Power" class="change_category_new" name="wpf_cat_new" value="power"><span class="check"></span>Power</label></li>
                </ul>
            </div>
        </div>
        <div class="dynamic_tags"></div>
    </div>
    <?php
    return;
}
add_shortcode('wp_accessories_filter_shortcode', 'wp_accessories_filter_shortcode_view');

//Function for render load more button html
function wp_load_more_product_view() {
    $html = '';
    $html .= '<div class="loader_ajax" style="display: none;"><img src="../wp-content/themes/arizer-child/images/loading.svg" alt="loading" title="loading"></div>';
    $html .= '<a href="javascript:;" class="load_more_products">Load More</a><span class="no_more_product"></span>';
    return $html;
}
add_shortcode('wp_load_more_product', 'wp_load_more_product_view');

/*-------------------------
New accessories page view End
-------------------------*/

/* V-scale page list repeaterlist as per the shortcode - START */
add_shortcode('vscale_vap_list', 'vscale_vap_list_shortcode');
if (!function_exists('vscale_vap_list_shortcode')) {
    function vscale_vap_list_shortcode($atts)
    {
        ob_start();
        $post = get_post();
        $post_id  = $post->ID;
        $vscale_vap = get_field('v-scale_vape_process',$post_id);
        //echo "<pre>";print_r($vscale_vap); 20211072151
        if( $vscale_vap ) {?>
        <div class="vaporizer_selection_area">
            <input type="hidden" name="vsacle_cat" class="vscale_cat" value="<?php echo $post_id;?>">
            <select name="vscale_list" class="vscale_list">
                <option value="">Select a Model to Learn More:</option>
            <?php foreach ( $vscale_vap as $vscale ) { ?>
                <option value="<?php echo $vscale['vaporizer_name'];?>"> <?php echo esc_html( $vscale['vaporizer_name'] ); ?></option>
            <?php } ?>
            </select> 
            <div class="vscale_loader" style="display:none;">
                <img src="<?php echo get_stylesheet_directory_uri().'/images/loading.gif'?>">
            </div>
            <div class="vap_image_output"></div>
            </div>
        <?php } 
        //$support_post = get_field('select_support_post',20210650952);
        
        return ob_get_clean();
    }
}
/* V-scale page list repeaterlist as per the shortcode - END */

/* Support Portal page list support post as per the shortcode - START */
add_shortcode('support_post_list', 'support_post_list_shortcode');
if (!function_exists('support_post_list_shortcode')) {
    function support_post_list_shortcode($atts)
    {
        ob_start();
        $post = get_post();
        $post_id  = $post->ID;
        global $sitepress;
        $support_post = get_field('select_support_post',$post_id);

        if( $support_post ) {?>
            <select name="support_portal" class="support_portal">
                <option value="">Select an Arizer device</option>
            <?php foreach ( $support_post as $support ) { ?>
                <option value="<?php echo $support->ID;?>"> <?php echo esc_html( $support->post_title ); ?></option>
            <?php } ?>
            </select> 

            <?php foreach ( $support_post as $support ) { ?>
            <div class="filter_support_content <?php echo "support_".$support->ID?>" style="display:none;">
                <?php 
                $support_id = $support->ID;
    
                if (class_exists("\\Elementor\\Plugin")) {
                    //echo "if";
                    $pluginElementor = \Elementor\Plugin::instance();
                    $contentElementor = $pluginElementor->frontend->get_builder_content($support_id);
                }
            
                echo $contentElementor;  ?>
            </div>
            <?php } ?>
            <div class="filter_support_content supportcontactform 123">
                <?php 
                $site_id = get_current_blog_id();
                if($site_id == 5){
                    $support_contact_form = $pluginElementor->frontend->get_builder_content(20211073170);
                } elseif($site_id == 2){
                    $support_contact_form = $pluginElementor->frontend->get_builder_content(20210230331);
                } elseif($site_id == 1){
                    $support_contact_form = $pluginElementor->frontend->get_builder_content(20210759262);
                } elseif($site_id == 8){
                    $current_language = $sitepress->get_current_language();
                    if($current_language == 'de'){
                        $support_contact_form = $pluginElementor->frontend->get_builder_content(20211049613);
                    } elseif($current_language == 'en'){
                        $support_contact_form = $pluginElementor->frontend->get_builder_content(20211043043);
                    } elseif($current_language == 'it'){
                        $support_contact_form = $pluginElementor->frontend->get_builder_content(20211049614);
                    } elseif($current_language == 'es'){
                        $support_contact_form = $pluginElementor->frontend->get_builder_content(20211049615);
                    } elseif($current_language == 'fr'){
                        $support_contact_form = $pluginElementor->frontend->get_builder_content(20211049612);
                    }
                } elseif($site_id == 9){
                    $support_contact_form = $pluginElementor->frontend->get_builder_content(20211033292);
                }

                echo $support_contact_form;
                ?>
            </div>
        <?php }
    }
    return ob_get_clean();
}
/* Support Portal page list support post as per the shortcode - END */