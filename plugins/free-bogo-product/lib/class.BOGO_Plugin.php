<?php

class BOGO_Plugin
{

    protected static $instance = null;
    public $allowddiscoutqty = '';
    public $bogocart;

    public static function get_instance()
    {

        if (is_null(BOGO_Plugin::$instance)) :
            BOGO_Plugin::$instance = new BOGO_Plugin;
        endif;

        return BOGO_Plugin::$instance;
    }

    public function __construct()
    {
        //$bogocart = $allowddiscoutqty = '';
        add_action("init", array( $this, "init" ));
        add_action("add_meta_boxes", array( $this, "add_meta_boxes" ));
        add_action("admin_enqueue_scripts", array( $this, "admin_enqueue_scripts" ));
        
        add_action('wp_enqueue_scripts', array( $this,'bogo_enqueue_scripts'));

        add_filter('woocommerce_coupon_is_valid_for_product', array( $this,'set_coupon_validity_for_excluded_products'), 9999, 4);
        
        add_action("save_post", array( $this, "save_post" ));
        add_action('woocommerce_before_calculate_totals', array( $this, 'apply_bogo_discounts' ), 100);
        add_action('woocommerce_add_to_cart', array($this, "add_bogo_product_to_cart"), 10, 4);
        add_filter("woocommerce_update_cart_validation", array( $this, "change_stock_quantity_of_bogo_products"), 1000, 4);
        //add_action( 'woocommerce_cart_item_removed', array( $this, 'func_bogo_after_remove_product') );
        add_action("woocommerce_after_cart_item_meta", array( $this, 'add_bogo_messages' ), 10, 2);
        // add the action
        add_action('woocommerce_thankyou', array( $this,'bogo_action_woocommerce_thankyou'), 10, 1);
        add_action('wp_footer', array( $this,'bogo_hooked_header'));
        //add_action('wp_head', array( $this,'bogo_hooked_header'));
        //add_action('wp_ajax_get_bogo_flash', array( $this,'func_get_bogo_flash_ajax_callback'));
        //add_action('wp_ajax_nopriv_get_bogo_flash', array( $this,'func_get_bogo_flash_ajax_callback'));
        add_filter('manage_bogo_posts_columns', array( $this,'set_custom_edit_bogo_columns'));
        add_action('manage_bogo_posts_custom_column', array( $this,'custom_bogo_column'), 10, 2);
        add_action('woocommerce_checkout_process', array( $this, 'request_bogo_product_verification' ));
        add_action('admin_menu', array( $this,'bogo_add_pages'));
        //add_action( 'admin_init', array( $this,'bogo_settings_options') );

        /**
        22 march 2019 added code*
        for tax exclusion*
        please comment if it's making issue on calculation
        */
        add_filter('woocommerce_cart_totals_get_fees_from_cart_taxes', array( $this,'bogo_filter_function_for_tax'), 18, 2);
        /**
        22 march 2019 added code*
        for checking checkout process and break if bogo product were checking sololy*
        */
         add_action('woocommerce_checkout_process', array( $this,'bogo_product_checkout_field_process'));
    }

    private function get_bogo_array($return = false)
    {
        $campaigns_obj = array();
        $campaigns = $this->get_bogo_campaign();
        if ($campaigns) {
            foreach ($campaigns as $key => $value) {
                if ($value[0]['product'] != '') {
                    $campaigns_obj['product'][] = $value[0]['product'];
                    $campaigns_obj['product_qty'][$value[0]['product']] = $value[0]['qty'];
                } elseif ($value[0]['category'] != '') {
                    $campaigns_obj['category'][] = $value[0]['category'];
                    $campaigns_obj['category_qty'][$value[0]['category']] = $value[0]['qty'];
                }
            }
        }
        if ($return) {
            return $campaigns_obj;
        } else {
            $this->bogo_array = $campaigns_obj;
        }
    }

    public function bogo_filter_function_for_tax($taxes, $fee)
    {
        if ($fee->object->id == 'buy-one-get-one-discount') {
            $taxes = 0;
        }
        return $taxes;
    }

    public function bogo_product_checkout_field_process()
    {

        $campaigns_obj = $this->get_bogo_array(true);

        $in_cart = $in_cart_bogo = array();

        foreach (WC()->cart->get_cart() as $cart_item) {
            if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                continue;
            }
            $product_id = $cart_item["product_id"];
            $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;
            $usefinalproduct = $variation_id ? $variation_id : $product_id;

            if (in_array($product_id, $campaigns_obj['product']) || in_array($variation_id, $campaigns_obj['product'])) {
                $key = in_array($product_id, $campaigns_obj['product']) ? array_search($product_id, $campaigns_obj['product']) : array_search($variation_id, $campaigns_obj['product']);
                $in_cart_bogo[] = $campaigns_obj['product'][$key];
                continue;
            }

            /***-Check BOGO-***/
            $bogo_items = BOGO_Plugin::get_bogo_products($product_id, $variation_id);
            foreach ($bogo_items["products"] as $product_to_add => $quantity) :
                $in_cart[$product_to_add] = $quantity;
            endforeach;
        }

        if ($in_cart_bogo) {
            $flag = false;
            foreach ($in_cart_bogo as $incartbogoproductid) {
                if (array_key_exists($incartbogoproductid, $in_cart)) {
                    $flag = true;
                    break;
                }
            }
            if ($flag == false) {
                wc_add_notice(__("<strong>Oops! You can not purchase this product solely.</strong>", 'bogo'), 'error');
            }
        }
    }

    public function func_bogo_after_remove_product($cart_item_key)
    {
    }
    public function bogo_add_pages()
    {
        add_submenu_page('edit.php?post_type=bogo', __('BOGO Settings', 'bogo_wccampaign'), __('BOGO Settings', 'bogo_wccampaign'), 'manage_options', 'bogosettings', array( $this, "bogo_settings_page" ));
    }

    public function bogo_settings_page()
    {
        include 'BOGOsettingspage.php';
    }

    public function bogo_enqueue_scripts()
    {
        //wp_enqueue_script('bogo_functions', plugins_url( "assets/js/bogo-functions.js", BOGO_FILE ), array('jquery'), '20190104', false);
        wp_enqueue_style('bogo_style', plugins_url("assets/css/bogo-style.css", BOGO_FILE));
    }

    public function set_custom_edit_bogo_columns($columns)
    {
        foreach ($columns as $columnname => $columtitle) {
            if ($columnname == 'title') {
                $columns['purchase_product'] = __('Purchase Product', 'bogo_wccampaign');
                $columns['giveaway_product'] = __('GiveAway Product', 'bogo_wccampaign');
                $columns['remain_count'] = __('Remaining Qty.', 'bogo_wccampaign');
                break;
            }
        }

        return $columns;
    }

    public function custom_bogo_column($column, $post_id)
    {
        $settings = get_post_meta($post_id, "settings", true);
        if (!$settings) {
            $settings = array();
        }
        $targetitems = $conditionitems = $remain_count = array();
        foreach ($settings as $i_index => $item) :
            if ($column == 'purchase_product') {
                foreach ($item["condition"] as $value) {
                    if ($value['type'] == 'product') {
                        $product = wc_get_product($value['object']);
                        $conditionitems[] = $product->get_formatted_name();
                    }
                    if ($value['type'] == 'category') {
                        $term_id = $value['object'];
                        $taxonomy = 'product_cat';
                        $term = get_term($term_id, $taxonomy);
                        $conditionitems[] = $term->name.' (Category)';
                    }
                }
            }

            if ($column == 'giveaway_product') {
                $product = wc_get_product($item['target']['object']);
                $targetitems[] = $product->get_formatted_name();
            }

            if ($column == 'remain_count') {
                $remain_count[] = (int) $item['target']['quantity'];
            }
        endforeach;

        switch ($column) {
            case 'purchase_product':
                echo implode('</br>', $conditionitems);
                break;

            case 'giveaway_product':
                echo implode('</br>', $targetitems);
                break;

            case 'remain_count':
                echo implode('</br>', $remain_count);
                break;

            default:
                break;
        }
    }


    public function func_get_bogo_flash_ajax_callback()
    {
        ob_start();
        $this->bogo_hooked_header_ajax();
        $html = ob_get_contents();
        ob_end_clean();

        $status = $html ? true : false;
        echo json_encode(array('status' => $status, 'count' => 5, 'html' => $html));
        die();
    }

    public function bogo_hooked_header_ajax($id = '')
    {
       
        $campaigns = $this->get_bogo_campaign();
        $bogotitle = get_option('bogo_popup_msg') ? esc_attr(get_option('bogo_popup_msg')):'Hurry! Grab your BOGO offer today';
        if ($campaigns) :
            $chtml = array();
            foreach ($campaigns as $cid => $campaign) {
                foreach ($campaign as $campn) {
                    $chtml[$cid]['campaign_title'] = $campn['campaign_title'];
                    $chtml[$cid]['list'] .= '<li>'.$campn['title'].'<span>Qty. Remains '.$campn['qty'].'</span></li>';
                    $onlyproducts .= '<li>'.$campn['bogopopup_olm'].'</li>';
                }
            }
            ?>
                <div class="close-slide"> <span>></span></div>
                <h4><?php echo $bogotitle;?></h4><!-- .' - <span>Only '.$campn['qty'].' Products Left</span>' -->
                <ul class="product-name">               
                    <?php echo $onlyproducts;?>
                </ul>
        </div>
            <?php
        endif;
    }
    public function bogo_hooked_header($id = '')
    {
        ?>
            <div class="hidepop floating-box" id="floating-container" data-slide="open" style="display:none;"></div>
        <?php
    }

    function bogo_action_woocommerce_thankyou($order_id)
    {
        // make action magic happen here...
        //$order = wc_get_order( $order_id );

        $bogoDeduction = (@unserialize(WC()->session->get('BOGODISCOUNT')));
        if (!empty($bogoDeduction)) {
            foreach ($bogoDeduction as $bogoProduct) {
                $qty = (int) $bogoProduct['qty'];
                $productId = $bogoProduct['pid'];
                $bogoid = $bogoProduct['bogoid']; //$bogoProduct['bogoid'];
                $settings = get_post_meta($bogoid, "settings", true);
                foreach ($settings as $key => $each_set) {
                    $flag = false;
                    /*foreach ($each_set['condition'] as $each_condition) {
                        if($each_condition['object'] == 47875){
                            $flag = true;
                        }
                    }*/
                    /*echo '<pre>';
                    print_r(var_dump($each_set['target']['quantity']));
                    echo '</pre>';*/
                    
                    if ($each_set['target']['object'] == $productId) {
                        if ($each_set['target']['quantity'] > $qty) {
                            $settings[$key]['target']['quantity'] = ($each_set['target']['quantity']  - $qty);
                        } else {
                            $settings[$key]['target']['quantity'] = 0;
                        }
                    }
                }
                update_post_meta($bogoid, "settings", $settings);
            }
        }
        WC()->session->set('BOGODISCOUNT', '');
    }

    public function init()
    {
        /*** 22 march 2019 added code*
        to remove coupon if cart is empty
        **/
       /* if(!is_admin()){
            if ( WC()->cart->get_cart_contents_count() == 0 && WC()->cart->applied_coupons) {
                    WC()->cart->remove_coupons();
            }
        }*/

        $labels = array(
            'name'               => 'BOGO',
            'singular_name'      => 'BOGO',
            'menu_name'          => 'BOGO',
            'name_admin_bar'     => 'BOGO',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New BOGO',
            'new_item'           => 'New BOGO',
            'edit_item'          => 'Edit BOGO',
            'view_item'          => 'View BOGO',
            'all_items'          => 'All BOGO',
            'search_items'       => 'Search BOGOs',
            'parent_item_colon'  => 'Parent BOGOs:',
            'not_found'          => 'No BOGOs found.',
            'not_found_in_trash' => 'No BOGOs found in Trash.'
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title' )
        );

        register_post_type('bogo', $args);

        if (isset($_GET["test"])) :
            print_r(BOGO_Plugin::get_bogo_products(47874));
            exit;
        endif;

         include 'class.duplicateBOGO.php';
        if (!is_admin() && defined('DOING_AJAX') && !DOING_AJAX) {
            $this->bogocart =  WC()->cart->get_cart();
            $this->allowddiscoutqty = $this->get_product_maybe_applydiscount();
        }
    }

    public function add_meta_boxes()
    {

        add_meta_box("bogo-schedule", "Schedule", array( $this, "metabox_schedule"), "bogo");
        add_meta_box("bogo-settings", "Settings", array( $this, "metabox_settings"), "bogo");
        //add_meta_box( "bogo-geo", "Geolocation", array( $this, "metabox_geo"), "bogo" );
    }

    public function metabox_schedule($post)
    {

        require BOGO_DIR . "/views/metabox_schedule.php";
    }

    public function metabox_settings($post)
    {

        require BOGO_DIR . "/views/metabox_settings.php";
    }

    public function metabox_geo($post)
    {

        require BOGO_DIR . "/views/metabox_geo.php";
    }

    public function admin_enqueue_scripts()
    {

        wp_enqueue_style("bogo", plugins_url("assets/css/admin.css", BOGO_FILE));
        wp_enqueue_script("bogo", plugins_url("assets/js/admin.js", BOGO_FILE), array( "jquery", "jquery-ui-datepicker" ));
    }

    public static function get_variation_title($variation)
    {

        $product_id = is_array($variation) ? $variation["variation_id"] : $variation;

        $product = wc_get_product($product_id);

        return get_the_title($product->get_parent_id() ? $product->get_parent_id() : $product->get_id()) . ( $product->is_type("variation") ? " (" . wc_get_formatted_variation($product, true, true, false) . ")" : "" );
    }

    public static function get_objects($type, $show_all = true)
    {

        $items = array();

        switch ($type) :
            case "product":
                $products = get_posts(array(
                "post_type" => "product",
                "post_status" => "publish",
                "posts_per_page" => -1,
                "order" => "ASC",
                "orderby" => "title"
                ));

                foreach ($products as $product) :
                    if ($show_all) :
                        $items[] = array(
                        "id" => $product->ID,
                        "title" => $product->post_title
                        );
                    endif;

                    $wc_product = wc_get_product($product->ID);

                    if ($wc_product->is_type("variable")) :
                        foreach ($wc_product->get_available_variations() as $variation) :
                            $items[] = array(
                            "id" => $variation["variation_id"],
                            "title" => BOGO_Plugin::get_variation_title($variation)
                            );
                        endforeach;
                    endif;
                endforeach;

                break;

            case "category":
                $categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => false
                ));

                foreach ($categories as $category) :
                    $items[] = array(
                    "id" => $category->term_id,
                    "title" => $category->name
                    );
                endforeach;
                break;
        endswitch;

        return $items;
    }

    public function save_post($post_id)
    {

        if (get_post_type($post_id) !== "bogo") {
            return;
        }

        if (!current_user_can("edit_post", $post_id)) {
            return;
        }

        if (defined("DOING_AUTOSAVE") && DOING_AUTOSAVE) {
            return;
        }

        if (!isset($_POST["bogo_metabox"])) {
            return;
        }

        $from = stripslashes($_POST["from"]);
        $to = stripslashes($_POST["to"]);
        $geo = stripslashes($_POST["geo"]);

        $settings = $_POST["settings"];

        update_post_meta($post_id, "from", $from);
        update_post_meta($post_id, "to", $to);
        update_post_meta($post_id, "geo", $geo);
        update_post_meta($post_id, "settings", $settings);
    }

    public static function get_bogo_products($product_id, $variation_id = null)
    {

        $product_categories = wp_get_object_terms($product_id, "product_cat", array( "fields" => "ids" ));

        $bogos = array(
            "products" => array(),
            "categories" => array()
        );

        $args = array(
            "post_type" => "bogo",
            "posts_per_page" => -1,
            "post_status" => "publish",
            "fields" => "ids",
            "meta_query" => array(
                "relation" => "AND",
                array(
                    "relation" => "OR",
                    array(
                        "key" => "from",
                        "value" => date("Y-m-d"),
                        "compare" => "<="
                    ),
                    array(
                        "key" => "from",
                        "value" => ""
                    )
                ),
                array(
                    "relation" => "OR",
                    array(
                        "key" => "to",
                        "value" => date("Y-m-d"),
                        "compare" => ">="
                    ),
                    array(
                        "key" => "to",
                        "value" => ""
                    )
                )
            )
        );

        $campaigns = get_posts(
            $args
        );

        $country_code = class_exists("Aelia\WC\IP2Location") ? Aelia\WC\IP2Location::factory()->get_visitor_country() : "";

        foreach ($campaigns as $campaign) :
            $items = get_post_meta($campaign, "settings", true);
            $geo = get_post_meta($campaign, "geo", true);

            if (!$items) {
                continue;
            }

            if ($geo) :
                if ($geo == "REST") :
                    if (in_array($country_code, array( "CA", "US" ))) :
                        continue;
                    endif;
                elseif ($geo !== $country_code) :
                    continue;
                endif;
            endif;

            foreach ($items as $item) :
                $condition_matched = false;

                foreach ($item["condition"] as $condition) :
                    switch ($condition["type"]) :
                        case "product":
                            if ($condition["object"] == $product_id || ( !is_null($variation_id) && $variation_id == $condition["object"] )) :
                                $condition_matched = true;
                                break;
                            endif;

                            break;

                        case "category":
                            if (in_array($condition["object"], $product_categories)) :
                                $condition_matched = true;
                                break;
                            endif;

                            break;
                    endswitch;
                endforeach;

                if ($condition_matched) :
                    switch ($item["target"]["type"]) :
                        case "product":
                            if (!isset($bogos["products"][ $item["target"]["object"] ])) :
                                $bogos["products"][ $item["target"]["object"] ] = 0;
                            endif;

                            $bogos["products"][ $item["target"]["object"] ]++;
                            $bogos["products_max"][ $item["target"]["object"] ] =  array('qty' => $item["target"]["quantity"], 'bogoid' => $campaign);

                            break;

                        case "category":
                            if (!isset($bogos["categories"][ $item["target"]["object"] ])) :
                                $bogos["categories"][ $item["target"]["object"] ] = 0;
                            endif;

                            $bogos["categories"][ $item["target"]["object"] ]++;
                            $bogos["categories_max"][ $item["target"]["object"] ] = array('qty' => $item["target"]["quantity"], 'bogoid' => $campaign);

                            break;
                    endswitch;
                endif;
            endforeach;
        endforeach;

        return $bogos;
    }


    public function get_bogo_campaign()
    {
        $campaignObj = array();
        $bogos = array(
            "products" => array(),
            "categories" => array()
        );

        $args = array(
            "post_type" => "bogo",
            "posts_per_page" => -1,
            "post_status" => "publish",
            "fields" => "ids",
            "meta_query" => array(
                "relation" => "AND",
                array(
                    "relation" => "OR",
                    array(
                        "key" => "from",
                        "value" => date("Y-m-d"),
                        "compare" => "<="
                    ),
                    array(
                        "key" => "from",
                        "value" => ""
                    )
                ),
                array(
                    "relation" => "OR",
                    array(
                        "key" => "to",
                        "value" => date("Y-m-d"),
                        "compare" => ">="
                    ),
                    array(
                        "key" => "to",
                        "value" => ""
                    )
                )
            )
        );

        $campaigns = get_posts(
            $args
        );

        $country_code = class_exists("Aelia\WC\IP2Location") ? Aelia\WC\IP2Location::factory()->get_visitor_country() : "";

        foreach ($campaigns as $campaign) :
            $items = get_post_meta($campaign, "settings", true);
            $geo = get_post_meta($campaign, "geo", true);

            $campaign_title = get_the_title($campaign);

            if (!$items) {
                continue;
            }

            if ($geo) :
                if ($geo == "REST") :
                    if (in_array($country_code, array( "CA", "US" ))) :
                        continue;
                    endif;
                elseif ($geo !== $country_code) :
                    continue;
                endif;
            endif; //geo detection

            $i =0;
            foreach ($items as $item) :
                $condition_matched = false;
                $conditionProduct = $conditionCategory = array();
                foreach ($item["condition"] as $condition) :
                    switch ($condition["type"]) :
                        case "product":
                            $productObj =  wc_get_product($condition["object"]);
                            $conditionProduct[] =  $productObj->get_name();
                            break;
                        case "category":
                            $term_id = $condition['object'];
                            $taxonomy = 'product_cat';
                            $term = get_term($term_id, $taxonomy);
                            $conditionProduct[] = $term->name.'(Category)';
                            break;
                    endswitch;
                endforeach;

                $target = $item['target'];
                 $type = $target['type'];
                $type_value = $target['object'];

                $productObj =  wc_get_product($target['object']);
                if ($target['quantity'] > 0) {
                    $campaignObj[$campaign][] = array('bogopopup_olm' => $target['bogopopup_olm'],'productid' => $target['object'], $type => $type_value, 'condition_products'=>implode(' or ', $conditionProduct), 'title' => $productObj->get_name(), 'qty' => $target['quantity'] , 'campaign_title' => $campaign_title );
                }
            endforeach;
        endforeach;
        return $campaignObj;
    }

    public function apply_bogo_discounts($cart)
    {
        global $bogoCartProductObj;
        global $bogoCartCategoryObj;
        global $woocommerce;
        //echo "<pre>";print_r($cart);
        //$cart = WC()->cart->get_cart();
        $qtyobj = array();
        $bogoCartProductObj = $bogoCartCategoryObj = array();
        $deals = array(
            "product" => array(),
            "category" => array()
        );
        $maxLimitObject = $maxLimitCatObject = $prod = array();
        foreach ($cart->get_cart() as $cart_item) :
            if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
              /*  echo '<pre>';
                print_r($cart_item);
                echo '</pre>';*/
                continue;
            }

            //echo "<pre>";print_r($cart_item);
            

            $parent_id = null !== $cart_item['data']->get_parent_id() ? $cart_item['data']->get_parent_id() : $cart_item['data']->get_id();
            $prod[] = $parent_id;
            $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;

            $bogoCartProductObj[$parent_id] += $cart_item["quantity"];

            $bogo_items = BOGO_Plugin::get_bogo_products($parent_id, $variation_id);
            $maxLimitObject[] = isset($bogo_items["products_max"]) ? $bogo_items["products_max"] : '';
            $maxLimitCatObject[] = isset($bogo_items["categories_max"]) ? $bogo_items["categories_max"] : '';

            foreach ($bogo_items["products"] as $product_id => $quantity) :
                if (!isset($deals["product"][ $product_id ])) :
                    $deals["product"][ $product_id ] = 0;
                endif;

                $productFinalQuantity = $productQuantity = $quantity * $cart_item["quantity"];
                $deals["product"][ $product_id ] += $productFinalQuantity;
            endforeach;

            foreach ($bogo_items["categories"] as $cat_id => $quantity) :
                if (!isset($deals["category"][ $cat_id ])) :
                    $deals["category"][ $cat_id ] = 0;
                endif;

                $bogoCartCategoryObj[$cat_id] += $cart_item["quantity"];

                $catFinalQuantity = $catQuantity = $quantity * $cart_item["quantity"];
                $deals["category"][ $cat_id ] += $catFinalQuantity;
            endforeach;
        endforeach;

        global $bogo_discount;
        $bogo_discount = 0;

        $cart_items = $cart->get_cart();

        usort($cart_items, function ($a, $b) {

            $a_price = $a["data"]->get_price() / $a["quantity"];
            $b_price = $b["data"]->get_price() / $b["quantity"];

            return $a_price - $b_price;
        });

        global $discounted_cart_items;
        global $discounted_cart_items_qty;

        $discounted_cart_items = $discounted_cart_items_qty = array();

      //  $cartcount = WC()->cart->get_cart_item_quantities();
        $cartcount = $this->allowddiscoutqty;
        if (is_array($cartcount) && !empty($cartcount)) {
            foreach ($cartcount as $cpid => $cpqty) {
                $pobj = wc_get_product($cpid);
                $pobj_id = $pobj->get_parent_id() ? $pobj->get_parent_id() : $pobj->get_id();
                $pobjvariation_id = $pobj->get_parent_id() ? $pobj->get_id() : 0;
                $bogo_active = $this->get_bogo_products($pobj_id, $pobjvariation_id);
                if ($bogo_active) {
                    $bogocamp = $bogo_active['products'];
                    if ($bogocamp) {
                        $pidobj = array_keys($bogocamp);
                        $id = $pidobj[0];
                        $cart_item = $cart_items[$cart_item_key];
                        if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                            continue;
                        }
                        $product_id = $cart_item["product_id"];
                        $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;
                        if ($product_id == $pobj_id && $variation_id == $pobjvariation_id) {
                            $qtyobj[$id] += $new_quantity;
                        } else {
                            $qtyobj[$id] += $cpqty;
                        }
                    }
                }
            }
        }
        $discounted_cart_items_qty = $qtyobj;
        foreach ($cart_items as $cart_item) :
            if (isset($cart_item['free-gift'])) {
                if ($cart_item['free-gift']) {
                    $cart_item['data']->set_price('0');
                }
            }
            if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                continue;
            }

            $parent_id = $cart_item['data']->get_parent_id() ? $cart_item['data']->get_parent_id() : $cart_item['data']->get_id();
            $product_id = $cart_item['data']->get_id();
            $product_categories = wp_get_object_terms($parent_id, "product_cat", array( "fields" => "ids" ));
            $quantity = $cart_item["quantity"];

            if (isset($deals["product"][$product_id]) && $deals["product"][$product_id] > 0) :
                foreach ($maxLimitObject as $maxLimitObj) {
                    if (isset($maxLimitObj[$product_id]['qty'])) {
                        $maxlimit = $maxLimitObj[$product_id]['qty'] ? $maxLimitObj[$product_id]['qty'] : false;
                        $bogoid = $maxLimitObj[$product_id]['bogoid'] ? $maxLimitObj[$product_id]['bogoid'] : false;
                        break;
                    }
                }

                $max_quantity_to_reduce = $deals["product"][$product_id];

                $final_remain_quantity_to_reduce = ($maxlimit >= $max_quantity_to_reduce) ? $max_quantity_to_reduce : $maxlimit;

                $quantity_to_reduce = min($quantity, $max_quantity_to_reduce);

                $price =  $cart_item["data"]->get_price();
                /****27 feb discount code ***/
               /* if($woocommerce->cart->get_applied_coupons()){
                        $couponarray = $woocommerce->cart->get_applied_coupons();
                        foreach ($couponarray as $coupon) {
                             $coupon_obj =  wc_get_coupon_code_by_id( $coupon );
                             $cdiscountType = $coupon_obj->discount_type;
                             $cdiscountAmount = $coupon_obj->amount;
                             if($cdiscountType == 'percent'){
                                $caddedprice = ($price * $cdiscountAmount)/100;
                                $price += $caddedprice;
                             }else{
                                $caddedprice = ($price + $cdiscountAmount);
                                $price += $caddedprice;
                             }
                        }

                    }*/
                /**** >> close 27 feb discount code ***/
                //echo "Discount on ID:" . $parent_id . " = " . ($price * $quantity_to_reduce ) . PHP_EOL;

                $final_quantity_to_reduce = ($maxlimit >= $quantity_to_reduce) ? $quantity_to_reduce : $maxlimit;

                $bogo_discount += $price * $final_quantity_to_reduce;

                $deals["product"][$product_id]-=$final_quantity_to_reduce;

                $quantity-=$final_quantity_to_reduce;

                if (!isset($discounted_cart_items[$cart_item["key"]])) :
                    $discounted_cart_items[$cart_item["key"]] = 0;
                endif;

                $discounted_cart_items[$cart_item["key"]] += $final_remain_quantity_to_reduce;

                if ($quantity == 0) {
                    break;
                }
            endif;

            foreach ($product_categories as $product_cat) :
                if (isset($deals["category"][$product_cat]) && $deals["category"][$product_cat] > 0) :
                    foreach ($maxLimitCatObject as $maxLimitCatObj) {
                        if (isset($maxLimitCatObj[$product_cat]['qty'])) {
                            $maxlimit = $maxLimitCatObj[$product_cat]['qty'] ? $maxLimitCatObj[$product_cat]['qty'] : false;
                            $bogoid = $maxLimitCatObj[$product_cat]['bogoid'] ? $maxLimitCatObj[$product_cat]['bogoid'] : false;
                            break;
                        }
                    }

                    $max_quantity_to_reduce = $deals["category"][$product_cat];

                    $final_remain_quantity_to_reduce = ($maxlimit >= $max_quantity_to_reduce) ? $max_quantity_to_reduce : $maxlimit;

                    $quantity_to_reduce = min($quantity, $max_quantity_to_reduce);

                    $price =  $cart_item["data"]->get_price();


                     /****27 feb discount code ***/
                    /*if($woocommerce->cart->get_applied_coupons()){
                        $couponarray = $woocommerce->cart->get_applied_coupons();
                        foreach ($couponarray as $coupon) {
                             $coupon_obj =  wc_get_coupon_code_by_id( $coupon );
                             $cdiscountType = $coupon_obj->discount_type;
                             $cdiscountAmount = $coupon_obj->amount;
                             if($cdiscountType == 'percent'){
                                $caddedprice = ($price * $cdiscountAmount)/100;
                                $price += $caddedprice;
                             }else{
                                $caddedprice = ($price + $cdiscountAmount);
                                $price += $caddedprice;
                             }
                        }

                    }*/
                    /**** >> close 27 feb discount code ***/
                    //echo "Discount on cat:" . $product_cat . " = " . ($price * $quantity_to_reduce ) . PHP_EOL;

                    $final_quantity_to_reduce = ($maxlimit >= $quantity_to_reduce) ? $quantity_to_reduce : $maxlimit;

                    $bogo_discount += $price * $final_quantity_to_reduce;

                    $deals["category"][$product_cat]-=$final_quantity_to_reduce;

                    $quantity-=$final_quantity_to_reduce;

                    if (!isset($discounted_cart_items[$cart_item["key"]])) :
                        $discounted_cart_items[$cart_item["key"]] = 0;
                    endif;

                    $discounted_cart_items[$cart_item["key"]] += $final_remain_quantity_to_reduce;

                    if ($quantity == 0) {
                        break;
                    }
                endif;
            endforeach;
        endforeach;

        if ($bogo_discount > 0) :
            $cart->add_fee("Buy one, Get One (discount)", -$bogo_discount);
            $this->is_bogo_calculated = true;
        endif;
    }

    public static function add_bogo_product_to_cart($cart_item_key, $product_id, $quantity, $variation_id)
    {

        $data = WCCT_Core()->public->get_single_campaign_pro_data($product_id);
        $cart_items = WC()->cart->get_cart();
        $cart_item = $cart_items[$cart_item_key];

        if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
            return;
        }
        $parent_id = $product_id;
        $variation_id = $variation_id ? $variation_id : null;
        $bogo_items = BOGO_Plugin::get_bogo_products($parent_id, $variation_id);
        $maxLimitObject = isset($bogo_items["products_max"]) ? $bogo_items["products_max"] : '';
        foreach ($bogo_items["products"] as $product_to_add => $quantity) :
            $maxlimit = $maxLimitObject[$product_to_add]['qty'] ? $maxLimitObject[$product_to_add]['qty'] : false;
            $bogoid = $maxLimitObject[$product_to_add]['bogoid'] ? $maxLimitObject[$product_to_add]['bogoid'] : false;
            $wc_product = wc_get_product($product_to_add);
            $default_attributes = $wc_product->get_default_attributes();
            if ($wc_product->is_type("variation") || $default_attributes) :
                $add_product_id  = $wc_product->get_parent_id();
                $add_product_variation_id = $product_to_add;
                $attributes = $wc_product->get_variation_attributes();
                $default_attributes = $wc_product->get_default_attributes();
                foreach ($wc_product->get_available_variations() as $variation_values) {
                    foreach ($variation_values['attributes'] as $key => $attribute_value) {
                        $attribute_name = str_replace('attribute_', '', $key);
                        $default_value = $wc_product->get_variation_default_attribute($attribute_name);
                        if ($default_value == $attribute_value) {
                            $is_default_variation = true;
                        } else {
                            $is_default_variation = false;
                            break; // Stop this loop to start next main lopp
                        }
                    }
                    if ($is_default_variation) {
                        $add_product_variation_id = $variation_values['variation_id'];
                        break; // Stop the main loop
                    } else {
                        $add_product_variation_id = $variation_id;
                    }
                }
            else :
                $add_product_id  = $product_to_add;
                $add_product_variation_id = 0;
                 $attributes ='';
                 //echo "<pre>";print_r($wc_product);
            endif;
            $qtyupdate = $maxlimit > 0 ? true : false;
            foreach ($cart_items as $cart_item) :
                if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                    continue;
                }
                if ($cart_item["product_id"] == $add_product_id && $cart_item["variation_id"] == $add_product_variation_id) :
                    $qtyupdate = $cart_item["quantity"] + $quantity;
                //&& $maxlimit > $new_quantity
                    $qtyupdate = ($maxlimit >= $qtyupdate) ? $qtyupdate : $maxlimit;
                endif;
            endforeach;
            if ($qtyupdate) {
                $cartindex = WC()->session->get('CART_INDEX');
                $cartindex = $cartindex ? $cartindex : array();
                if ($cartindex[$product_to_add] && $cartindex) {
                    $crt = $cartindex[$product_to_add];
                     WC()->cart->remove_cart_item($crt['key']);
                }
                $saved_keys = WC()->session->get('BOGODISCOUNT');
                if ($saved_keys) {
                    $savedkey_array = @unserialize($saved_keys);
                }

                /*$cart_key = WC()->cart->add_to_cart( $add_product_id, $qtyupdate, $add_product_variation_id, $attributes, array('free-gift' => true,'parent_id'=>$parent_id) );
                $savedkey_array[$bogoid.$product_to_add.$add_product_id] = array('pid' => $product_to_add, 'bogoid'=>$bogoid, 'qty' => $qtyupdate);
                $saved_keys = serialize($savedkey_array);
                WC()->session->set( 'BOGODISCOUNT', $saved_keys );
                $cartindex[$product_to_add] = array( 'key' => $cart_key, 'qty' => $qtyupdate);
                WC()->session->set( 'CART_INDEX', $cartindex );*/
            }
        endforeach;
    }

    public static function change_stock_quantity_of_bogo_products($passed, $cart_item_key, $values, $new_quantity)
    {

        if ($passed) :
            $cart_items = WC()->cart->get_cart();
            $qtyobj = array();
            //$cartcount = WC()->cart->get_cart_item_quantities();
            $cartcount = $allowddiscoutqty;
            foreach ($cartcount as $cpid => $cpqty) {
                $pobj = wc_get_product($cpid);
                $pobj_id = $pobj->get_parent_id() ? $pobj->get_parent_id() : $pobj->get_id();
                $pobjvariation_id = $pobj->get_parent_id() ? $pobj->get_id() : 0;
                $bogo_active = $this->get_bogo_products($pobj_id, $pobjvariation_id);
                if ($bogo_active) {
                    $bogocamp = $bogo_active['products'];
                    if ($bogocamp) {
                        $pidobj = array_keys($bogocamp);
                        $id = $pidobj[0];
                        $cart_item = $cart_items[$cart_item_key];
                        if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                            continue;
                        }
                        $product_id = $cart_item["product_id"];
                        $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;
                        if ($product_id == $pobj_id && $variation_id == $pobjvariation_id) {
                            $qtyobj[$id] += $new_quantity;
                        } else {
                            $qtyobj[$id] += $cpqty;
                        }
                    }
                }
            }
            if (isset($cart_items[$cart_item_key])) :
                $cart_item = $cart_items[$cart_item_key];
                $old_quantity = $cart_item["quantity"];
                $difference = $new_quantity - $old_quantity;

                $product_id = $cart_item["product_id"];
                $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;

                $bogo_items = BOGO_Plugin::get_bogo_products($product_id, $variation_id);
                $maxLimitObject = isset($bogo_items["products_max"]) ? $bogo_items["products_max"] : '';
                $maxLimitCatObject = $bogo_items["categories_max"];
                foreach ($bogo_items["products"] as $product_to_modify => $quantity) :
                    $maxlimit = $maxLimitObject[$product_to_modify]['qty'] ? $maxLimitObject[$product_to_modify]['qty'] : false;
                    $bogoid = $maxLimitObject[$product_to_modify]['bogoid'] ? $maxLimitObject[$product_to_modify]['bogoid'] : false;
                    if ($maxlimit > 0) {
                        $product = wc_get_product($product_to_modify);
                        $product_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
                        $variation_id = $product->get_parent_id() ? $product->get_id() : 0;

                        foreach ($cart_items as $cart_item) :
                            if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                                continue;
                            }

                            if ($cart_item["product_id"] == $product_id && $cart_item["variation_id"] == $variation_id) :
                                $qtyupdate = $cart_item["quantity"] + ( $quantity * $difference );
                                //&& $maxlimit > $new_quantity
                                $minofferqty = $qtyobj[$product_to_modify];
                                $qtyupdate = ($maxlimit > $qtyupdate && $maxlimit > $new_quantity) ? $qtyupdate : $maxlimit;

                                $qtyupdate = ($qtyupdate < $minofferqty && $maxlimit > $minofferqty) ? $minofferqty : $qtyupdate;

                                WC()->cart->set_quantity($cart_item["key"], $qtyupdate, false);
                                $savedkey_array = array();
                                $saved_keys = WC()->session->get('BOGODISCOUNT');
                                if ($saved_keys) {
                                    $savedkey_array = @unserialize($saved_keys);
                                }
                                $savedkey_array[$bogoid.$product_to_modify.$product_id] = array('pid' => $product_to_modify, 'bogoid'=>$bogoid, 'qty' => $qtyupdate);
                                $saved_keys = serialize($savedkey_array);
                                WC()->session->set('BOGODISCOUNT', $saved_keys);
                            endif;
                        endforeach;
                    }
                endforeach;
            endif;
        endif;

        return $passed;
    }

    public function add_bogo_messages($cart_item, $cart_item_key)
    {

        global $discounted_cart_items;
        global $bogoCartProductObj;
        global $discounted_cart_items_qty;

        if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
               return;
        }

        $flag = false;
        //$cartcount  = WC()->cart->get_cart_item_quantities();
        $cartcount = $this->allowddiscoutqty;

        $product_id = $cart_item["product_id"];
        $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;
        $usefinalproduct = $variation_id ? $variation_id : $product_id;
        $bogo_items = BOGO_Plugin::get_bogo_products($product_id, $variation_id);
        $maxLimitObject = isset($bogo_items["products_max"]) ? $bogo_items["products_max"] : '';
        $maxLimitCatObject = $bogo_items["categories_max"];

        if (!empty($bogo_items["products"]) || !empty($bogo_items["categories"])) :
            foreach ($bogo_items["products"] as $bogoproduct_id => $quantity) :
                $product = wc_get_product($bogoproduct_id);
                $parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
                $productBogoUsedQty = (int) $bogoCartProductObj[$parent_id];
                $maxlimit = $maxLimitObject[$bogoproduct_id]['qty'] ? $maxLimitObject[$bogoproduct_id]['qty'] : false;
                break;
            endforeach;

            $cart_limit_qty = $discounted_cart_items_qty[$bogoproduct_id];

            if ($cart_limit_qty > $productBogoUsedQty && $maxlimit > $productBogoUsedQty) {
                $extra_product = $cart_limit_qty < $maxlimit ? $cart_limit_qty - $productBogoUsedQty : $maxlimit - $productBogoUsedQty;
            }

            foreach ($cartcount as $cpid => $cpqty) {
                $pobj = wc_get_product($cpid);
                $pobj_id = $pobj->get_parent_id() ? $pobj->get_parent_id() : $pobj->get_id();
                $pobjvariation_id = $pobj->get_parent_id() ? $pobj->get_id() : 0;
                $bogo_active = $this->get_bogo_products($pobj_id, $pobjvariation_id);
                if ($bogo_active) {
                    $bogocamp = $bogo_active['products'];
                    if ($bogocamp) {
                        $sorted_qty[$cpid] =  $cpqty;
                    }
                }
            }
            $value = max($sorted_qty);
            $maxpidkey = array_search($value, $sorted_qty);

            if ($cartcount[$maxpidkey]) {
                 $pobj = wc_get_product($maxpidkey);
                $pobj_id = $pobj->get_parent_id() ? $pobj->get_parent_id() : $pobj->get_id();
                $pobjvariation_id = $pobj->get_parent_id() ? $pobj->get_id() : 0;
                if ($extra_product > 0) {
                    $updatecartcount[$maxpidkey] = $extra_product;
                    $extra_product = '';
                } else {
                    $updatecartcount[$maxpidkey] = 0;
                }
            }
    
            $message = "<p class='bogo-message' >" .( $cart_item["quantity"] == 1 ? "By purchasing this product" : "By purchasing these products" ) ." you are eligible to receive %s FREE";

            $products_to_receive = array();

            foreach ($bogo_items["products"] as $bogoproduct_id => $quantity) :
                $maxlimit = $maxLimitObject[$bogoproduct_id]['qty'] ? $maxLimitObject[$bogoproduct_id]['qty'] : false;
                $bogoid = $maxLimitObject[$bogoproduct_id]['bogoid'] ? $maxLimitObject[$bogoproduct_id]['bogoid'] : false;
                $qtybogo_campaign = $discounted_cart_items_qty[$bogoproduct_id];
                $product = wc_get_product($bogoproduct_id);
                $parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
                $productBogoUsedQty = (int) $bogoCartProductObj[$parent_id];

                $total_quantity = $quantity * $cart_item["quantity"];
                $finalFreeBogoQty = $useforshow = ($maxlimit >= $total_quantity) ? $total_quantity :  $maxlimit;
                $finalFreeBogoQty = ($productBogoUsedQty > 0) ? $finalFreeBogoQty - $productBogoUsedQty : $finalFreeBogoQty;

                if (isset($updatecartcount[$usefinalproduct])) {
                    $finalFreeBogoQty = $updatecartcount[$usefinalproduct];
                }
                if ($finalFreeBogoQty > 0) {
                    $products_to_receive[] = sprintf("%d of %d <a href='%s' >%s</a>", $finalFreeBogoQty, $useforshow, get_permalink($bogoproduct_id), BOGO_Plugin::get_variation_title($bogoproduct_id));
                    $flag = true;
                }
            endforeach;

            foreach ($bogo_items["categories"] as $cat_id => $quantity) :
                $maxlimit = $maxLimitCatObject[$cat_id]['qty'] ? $maxLimitCatObject[$cat_id]['qty'] : false;
                $bogoid = $maxLimitCatObject[$cat_id]['bogoid'] ? $maxLimitCatObject[$cat_id]['bogoid'] : false;

                $cat = get_term_by('id', absint($cat_id), 'product_cat');

                $total_quantity = $quantity * $cart_item["quantity"];

                $finalFreeBogoQty = ($maxlimit >= $total_quantity) ? $total_quantity :  $maxlimit;

                if ($cat) :
                    $products_to_receive[] = sprintf("%d product%s in category <a href='%s' >%s</a>", $finalFreeBogoQty, $total_quantity === 1 ? "" : "s", get_term_link($cat_id), $cat->name);
                    $flag = true;
                endif;
            endforeach;

            $productmessage = " " . join("<br>", $products_to_receive);
            $message = sprintf($message, $productmessage);
            echo $flag ? $message. "</p>" : '';
        endif;

        if (isset($discounted_cart_items[ $cart_item_key ]) && $discounted_cart_items[ $cart_item_key ] > 0) :
            if ($cart_item['woosb_parent_id'] =='' || !$cart_item['woosb_parent_id']) {
                $bogomsg = esc_attr(get_option('bogo_cart_msg'));
                $bogomsg = $bogomsg ? $bogomsg : 'BOGO Offer Applied';
            //"<p class='bogo-message'>".$bogomsg."<br>You are eglible to receive %d product%s for free.</p>",
                printf(
                    "<p class='bogo-message'>".$bogomsg."</p>",
                    $discounted_cart_items[ $cart_item_key ],
                    $discounted_cart_items[ $cart_item_key ] === 1 ? "" : "s"
                );
                $notice_va = WC()->session->get('NOTIFICATION');
                if (isset($notice_va[$usefinalproduct])) {
                    echo "<p class='bogo-message'>You can still add more ".$notice_va[$usefinalproduct]." free products</p>";
                    unset($notice_va[$usefinalproduct]);
                    WC()->session->set('NOTIFICATION', $notice_va);
                }
            }
        endif;
    }

    public function get_product_maybe_applydiscount()
    {
        //$this->bogocart;
        $obj = array();
        if ($this->bogocart) {
            foreach ($this->bogocart as $cart_items_key => $cart_item) {
                if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                    continue;
                }
                $product_id = $cart_item['product_id'];
                $qty = $cart_item['quantity'];
                $obj[$product_id] = $qty;
            }
        }

        return $obj;
    }


    public function request_bogo_product_verification()
    {
        global $discounted_cart_items;
        global $woocommerce;
       /* WC()->session->set( 'BOGODISCOUNT', '');*/
        $checkout_url = $woocommerce->cart->get_checkout_url();
        $cart_items = WC()->cart->get_cart();

        $cartbogosession = (@unserialize(WC()->session->get('BOGODISCOUNT')));
        print_r($cartbogosession);
        $errorflag = false;
        $bogoqtydiff = array();
        foreach ($cart_items as $cart_key => $cart_item) :
            if (isset($cart_item['woosb_parent_id']) && $cart_item['woosb_parent_id'] !='') {
                continue;
            }
            if (isset($discounted_cart_items[$cart_key]) && $discounted_cart_items[$cart_key] > 0) {
                $quantity = $cart_item["quantity"];
                $quantity = $discounted_cart_items[$cart_key];

                $parent_id = $cart_item['data']->get_parent_id() ? $cart_item['data']->get_parent_id() : $cart_item['data']->get_id();
                $variation_id = isset($cart_item["variation_id"]) && $cart_item["variation_id"] ? $cart_item["variation_id"] : null;

                $product_id = $variation_id ? $variation_id : $parent_id;

                foreach ($cartbogosession as $signlekey) {
                    $pid = $signlekey['pid'];
                    if ($pid == $product_id) {
                        $qty = $signlekey['qty'];
                        if ($quantity < $qty) {
                            $errorflag = true;
                            $bogoqtydiff[] = $cart_item['data']->get_formatted_name();
                        }
                    }
                }
            }
        endforeach;

        if ($errorflag) {
            wc_add_notice(__('<b>Your bogo offer is over on following product(s).</b><ul><li>' .implode('</li><li>', $bogoqtydiff) .'</li></ul> <a href="'.$checkout_url.'">Continue without bogo</a>'), 'error');
        }
    }

    public function set_coupon_validity_for_excluded_products($valid, $product, $coupon, $values)
    {

        $campaigns = $this->get_bogo_campaign();
        $product_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
        $variation_id = $product->get_parent_id() ? $product->get_id() : 0;

        if ($campaigns) {
            foreach ($campaigns as $key => $value) {
                if ($value[0]['product'] != '' && ($product_id == $value[0]['product'] || $variation_id == $value[0]['product'])) {
                    return false;
                    break;
                } elseif ($value[0]['category'] != '') {
                    $terms = get_the_terms($product_id, 'product_cat');
                    foreach ($terms as $term) {
                        $product_cat_id = $term->term_id;
                        if ($value[0]['category'] == $product_cat_id) {
                             return false;
                             break;
                        }
                    }
                }
            }
        }

        return $valid;
    }
}