<?php

class Order extends BaseEntity{

	/**
	 * @var string - holds the decimal sperator
	 */
	private $decimalSeperator = "";

	/**
	 * @var null - holds the # of decmal places
	 */
	private $dp = null;

	public function __construct(){
		
		$this->id = "Order";
		$this->enabled = true;
		
		//load the fields into the array
		$this->fields = array();
		$this->fields = $this->load_fields();
		
		$this->filters = array();
		
	}
	
	
	/**
	 * populates the array the fields for this entity
	 */
	private function load_fields(){
		
		$fields = array();

		$fields['order_id'] = array(
			'name' => 'order_id',
			'itemfield' => false,
			'placeholder' => __('Order ID', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['order_date'] = array(
			'name' => 'order_date',
			'itemfield' => false,
			'placeholder' => __('Order Date', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['order_status'] = array(
			'name' => 'order_status',
			'itemfield' => false,
			'placeholder' => __('Order Status', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['customer_name'] = array(
			'name' => 'customer_name',
			'itemfield' => false,
			'placeholder' => __('Customer Name', JEM_XPRO_DOMAIN)	
				
		);

		$fields['customer_email'] = array(
				'name' => 'customer_email',
				'itemfield' => false,
				'placeholder' => __('Customer Email', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['order_total'] = array(
			'name' => 'order_total',
			'itemfield' => false,
			'placeholder' => __('Order Total', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields ['order_shipping'] = array (
				'name' => 'order_shipping',
				'itemfield' => false,
				'placeholder' => __ ( 'Order Shipping', JEM_XPRO_DOMAIN ) 
		);
		
		$fields ['order_shipping_tax'] = array (
				'name' => 'order_shipping_tax',
				'itemfield' => false,
				'placeholder' => __ ( 'Order Shipping Tax', JEM_XPRO_DOMAIN ) 
		);
		//**********
		$fields['order_ccy'] = array(
				'name' => 'order_ccy',
			'itemfield' => false,
				'placeholder' => __('Order Currency', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['order_discount'] = array(
				'name' => 'order_discount',
			'itemfield' => false,
				'placeholder' => __('Order Discount', JEM_XPRO_DOMAIN)
		
		);
		$fields['coupon_code'] = array(
				'name' => 'coupon_code',
			'itemfield' => false,
				'placeholder' => __('Coupon Code', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['payment_gateway'] = array(
				'name' => 'payment_gateway',
			'itemfield' => false,
				'placeholder' => __('Payment Gateway', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_method'] = array(
				'name' => 'shipping_method',
			'itemfield' => false,
				'placeholder' => __('Shipping Method', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_weight'] = array(
				'name' => 'shipping_weight',
			'itemfield' => false,
				'placeholder' => __('Shipping Weight', JEM_XPRO_DOMAIN)
		
		);
		$fields['customer_note'] = array(
				'name' => 'customer_note',
			'itemfield' => false,
				'placeholder' => __('Customer Message', JEM_XPRO_DOMAIN)
		
		);
		
		
		
		//*****************
		$fields['shipping_first_name'] = array(
			'name' => 'shipping_first_name',
			'itemfield' => false,
			'placeholder' => __('Shipping First Name', JEM_XPRO_DOMAIN)

		);

		$fields['shipping_last_name'] = array(
			'name' => 'shipping_last_name',
			'itemfield' => false,
			'placeholder' => __('Shipping Last Name', JEM_XPRO_DOMAIN)

		);

		$fields['shipping_addr_line1'] = array(
			'name' => 'shipping_addr_line1',
			'itemfield' => false,
				'placeholder' => __('Shipping Address Line 1', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_addr_line2'] = array(
			'name' => 'shipping_addr_line2',
			'itemfield' => false,
				'placeholder' => __('Shipping Address Line 2', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_city'] = array(
			'name' => 'shipping_city',
			'itemfield' => false,
				'placeholder' => __('Shipping City', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_state'] = array(
			'name' => 'shipping_state',
			'itemfield' => false,
				'placeholder' => __('Shipping State', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_postcode'] = array(
			'name' => 'shipping_postcode',
			'itemfield' => false,
				'placeholder' => __('Shipping Zip/Postcode', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_country'] = array(
			'name' => 'shipping_country',
			'itemfield' => false,
				'placeholder' => __('Shipping Country', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_addr_line1'] = array(
			'name' => 'billing_addr_line1',
			'itemfield' => false,
				'placeholder' => __('Billing Address Line 1', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_addr_line2'] = array(
			'name' => 'billing_addr_line2',
			'itemfield' => false,
				'placeholder' => __('Billing Address Line 2', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_city'] = array(
			'name' => 'billing_city',
			'itemfield' => false,
				'placeholder' => __('Billing City', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_state'] = array(
			'name' => 'billing_state',
			'itemfield' => false,
				'placeholder' => __('Billing State', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_postcode'] = array(
			'name' => 'billing_postcode',
			'itemfield' => false,
				'placeholder' => __('Billing Zip/Postcode', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_country'] = array(
			'name' => 'billing_country',
			'itemfield' => false,
				'placeholder' => __('Billing Country', JEM_XPRO_DOMAIN)	
				
		);

		$fields['billing_phone'] = array(
				'name' => 'billing_phone',
			'itemfield' => false,
				'placeholder' => __('Billing Phone Number', JEM_XPRO_DOMAIN)
		
		);
				
		//ITEM specific fields - we give them a unique label so we can process them 
		//either one row per item or all on one row
		$fields['item_name'] = array(
				'name' => 'item_name',
				'itemfield' => true,
				'placeholder' => __('Product Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['item_qty'] = array(
				'name' => 'item_qty',
				'itemfield' => true,
				'placeholder' => __('Quantity of items purchased', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['item_subtotal'] = array(
				'name' => 'item_subtotal',
				'itemfield' => true,
				'placeholder' => __('Item price EXCL. tax', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['item_tax'] = array(
				'name' => 'item_tax',
				'itemfield' => true,
				'placeholder' => __('Item tax', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['item_total'] = array(
				'name' => 'item_total',
				'itemfield' => true,
				'placeholder' => __('Item price INCL. tax', JEM_XPRO_DOMAIN)
		
		);
		
		
		$fields['item_variation'] = array(
			'name' => 'item_variation',
			'itemfield' => true,
			'placeholder' => __('Product Variations', JEM_XPRO_DOMAIN)	
				
		);
		
		return $fields;
	}


    /**
     * Generates the html output for the filters for the Order entity
     * We pass in a prefix for HTML names/id's as we use this
     * both for the filter on export and also on the schedule
     * (non-PHPdoc)
     * @see BaseEntity::generate_filters()
     * @param string $prefix
     * @return string|void
     */
	public function generate_filters($prefix=""){
		
		//filters on this object contains any filters we need to set....
			
		//lets create the array of order status
		$status = wc_get_order_statuses();

		
		//if filters is empty lets create a default set for
		if(! isset($this->filters['order-status'])){
			$this->filters['order-status'] = array();
			foreach ($status as $key=> $val){
				$this->filters['order-status'][] = $key;
			}
		}
		
		$html = '<a href="#" id="order-filter-select-all-status" class="jem-select-all">Select All</a>   |   <a href="#" id="order-filter-select-none-status" class="jem-select-none">Select None</a>
		';
		
		foreach ($status as $key=>$val){
			
			$checked = "";
			
			if(isset($this->filters['order-status']) && in_array($key, $this->filters['order-status'])){
				$checked = " checked";
			}
			$html .= '
				<div class="jem-order-status">
					<label><input type="checkbox" class="jem-checkbox" name="order-filter-order-status[]" value="' . $key . '" ' . $checked .'>' . $val . '</label>
				</div>
					
			';	
		}
		
		
		//Any values for start/end date?
		$startDate = "";
		$endDate = "";
		$presetDate = "all";
		
		if(isset($this->filters['start-date'])){
			$startDate = $this->filters['start-date'];
		}
		
		if(isset($this->filters['end-date'])){
			$endDate = $this->filters['end-date'];
		}
		
		if(isset($this->filters['preset-date'])){
			$presetDate = $this->filters['preset-date'];
		}
		
		
		//Any value for item formatting?
		$itemFormat = "row";  //default
		if(isset($this->filters['item-format'])){
			$itemFormat = $this->filters['item-format'];
		}
		
		
		$ret = '
			<div>
				<h3 class="jem-filter-header">' . __('Date Filters', JEM_XPRO_DOMAIN) . '</h3>
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="all"' . checked($presetDate, "all", false) . '><label for="something">All Dates</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="today"' . checked($presetDate, "today", false) . '><label for="something">Today</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="yesterday"' . checked($presetDate, "yesterday", false) . '><label for="something">Yesterday</label></div>					
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="currweek"' . checked($presetDate, "currweek", false) . '><label for="something">Current Week Sunday - Saturday</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="lastweek"' . checked($presetDate, "lastweek", false) . '><label for="something">Last Week  Sunday - Saturday</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="currmonth"' . checked($presetDate, "currmonth", false) . '><label for="something">Current Month</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="lastmonth"' . checked($presetDate, "lastmonth", false) . '><label for="something">Last Month</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-date-radio" class="jemex-order-date-filter" value="custom"' . checked($presetDate, "custom", false) . '><label for="something">Custom Date Range</label></div>
			</div>						
			<div class="filter-dates">
				<label>
				' . __('From Date', JEM_XPRO_DOMAIN) . '
				</label>
				<input id="' . $prefix . 'order-filter-start-date"  name="' . $prefix . 'order-filter-start-date" class="jemexp-datepicker" value="'. $startDate . '">
				<label>
				' . __('To Date', JEM_XPRO_DOMAIN) . '
				</label>
				<input id="' . $prefix . 'order-filter-end-date"  name="' . $prefix . 'order-filter-end-date" class="jemexp-datepicker" value="' . $endDate . '">
			</div>
			<div class="jemex-filter-section">
				<h3 class="jem-filter-header">' . __('Order Status', JEM_XPRO_DOMAIN) . '</h3>
				<p class="instructions">' . __('Select the order types you would like to export.', JEM_XPRO_DOMAIN) . '</p>
			</div>
						<div> ' . $html . '
						</div>
			<div class="jemex-filter-section">
				<h3 class="jem-filter-header">' . __('Item Format Rules', JEM_XPRO_DOMAIN) . '</h3>
				<p class="instructions">' . __('Select how you would like each item for an order formatted', JEM_XPRO_DOMAIN) . '</p>
			</div>
			<div>
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-item-format" class="jemex-order-item-format" value="row"' . checked($itemFormat, "row", false) . '><label for="something">Each item is on a seperate row</label></div>						
				<div class="jemex-radio"><input type="radio" name="' . $prefix . 'order-filter-item-format" class="jemex-order-item-format" value="column"' . checked($itemFormat, "column", false) . '><label for="something">Each order is on one row, items are in individual cells</label></div>						
			</div>
								';


        //****************************
        //Category
        //****************************

		$products = jemexp_get_all_products();

        $html = '<h4 class="jemex-h3-no-padding-left">Products</h4>';
        $html .= '<p class="instructions">Please select the products to include- leave blank to select ALL products</p>';
        //Loop thru and create the dropdown
			if(count($products) >0){
            $html .= '<select id="order-products-select" name="order-products-select[]" class="select2-product" multiple>';
            foreach($products as $product){
                if( isset($this->filters['products']) && in_array($product->ID, $this->filters['products'])){
                    $html .= '<option value="' . $product->ID . '" selected>' . $product->post_title . '</option>';

                } else {
                    $html .= '<option value="' . $product->ID . '">' . $product->post_title . '</option>';

                }
            }

            $html .= '</select>';
        } else {
            $html .= '<p>No Products were found</p>';
        }

        $ret = $ret . $html;

		//****************************
		//Coupons
		//****************************

		$a = array(
			'posts_per_page'   => -1,
			'orderby'          => 'title',
			'order'            => 'asc',
			'post_type'        => 'shop_coupon',
			'post_status'      => 'publish',
		);

		$coupons = get_posts( $a );

		$html = '<h4 class="jemex-h3-no-padding-left">Coupons</h4>';
		$html .= '<p class="instructions">Please select the Coupons to include - leave blank to select everything</p>';

		//Loop thru and create the dropdown
		if(count($coupons) >0){
			$html .= '<select id="order-coupons-select" name="order-coupons-select[]" class="select2-product" multiple>';
			foreach($coupons as $coupon){
				if( isset($this->filters['coupons']) && in_array($coupon->ID, $this->filters['coupons'])){
					$html .= '<option value="' . $coupon->post_title . '" selected>' . $coupon->post_title . '</option>';

				} else {
					$html .= '<option value="' . $coupon->post_title . '">' . $coupon->post_title . '</option>';

				}
			}

			$html .= '</select>';
		} else {
			$html .= '<p>No Coupons were found</p>';
		}

		$ret = $ret . $html;


		return $ret;
	}
	
	/**
	 * Returns true if we got data
	 * false if no data found
	 * (non-PHPdoc)
	 * @see BaseEntity::run_query()
	 */
	public function  run_query($file){

		//get all orders
		global $woocommerce;
		
		
		//do we have any date filters?

		$date_array = array();
		
		
		if(empty($this->filters['preset-dates'])){
			//shouldn't be but just in case
			$this->filters['preset-dates'] = "all";
		} 

		$dq = '';
		
		
		$today = date( 'l' );
		$yesterday = date( 'l', strtotime( '-1 days' ) );
		$current_month = date( 'F' );
		$last_month = date( 'F', mktime( 0, 0, 0, date( 'n' )-1, 1, date( 'Y' ) ) );
		
		switch ($this->filters['preset-date']){
			
			case "all":
				//NO filter
				break;
			
			case 'today':
				//add dates for today
				$today = date('Y-m-d');
				$date_array['before'] =  $today . " 23:59:59";
				$date_array['after'] =  $today . " 00:00:00";
				$dq = array(
						$date_array,
						'inclusive' => true
				);
				break;
			case 'yesterday' :
				$yesterday = date ( 'Y-m-d', strtotime ( '-1 days' ) );
				$date_array ['before'] = $yesterday . " 23:59:59";
				$date_array ['after'] = $yesterday . " 00:00:00";
				$dq = array (
						$date_array,
						'inclusive' => true 
				);
				break;
			
			case 'currweek' :
				$d = strtotime("today");
				$sunday = date('Y-m-d', strtotime("last sunday midnight",$d));
				$saturday = date('Y-m-d', strtotime("next saturday",$d));
				$date_array ['before'] = $saturday . " 23:59:59";
				$date_array ['after'] = $sunday . " 00:00:00";
				$dq = array (
						$date_array,
						'inclusive' => true 
				);
				break;
			
			case 'lastweek' :
				$previous_week = strtotime("-1 week +1 day");
				
				$sunday = date('Y-m-d', strtotime("last sunday midnight",$previous_week));
				$saturday = date('Y-m-d', strtotime("next saturday",$previous_week));
				$date_array ['before'] = $saturday . " 23:59:59";
				$date_array ['after'] = $sunday . " 00:00:00";
				$dq = array (
						$date_array,
						'inclusive' => true
				);
				
				break;
			
			case 'currmonth' :
				$first = date('Y-m-d', strtotime("first day of this month"));
				$last = date('Y-m-d', strtotime("last day of this month"));
				$date_array ['before'] = $last  . " 23:59:59";
				$date_array ['after'] = $first . " 00:00:00";
				$dq = array (
						$date_array,
						'inclusive' => true
				);
				
				break;
			
			case 'lastmonth' :
				$first = date('Y-m-d', strtotime("first day of -1 month"));
				$last = date('Y-m-d', strtotime("last day of -1 month"));
				$date_array ['before'] = $last . " 23:59:59";
				$date_array ['after'] = $first . " 00:00:00";
				$dq = array (
						$date_array,
						'inclusive' => true
				);
				
				break;
					
							
				
			case "custom":
				if( ($this->filters['start-date'] != '') || ($this->filters['end-date'] != '') ){
			
					if($this->filters['end-date'] != ''){
						$date_array['before'] =  $this->filters['end-date'] . " 23:59:59";
					}
						
						
							if($this->filters['start-date'] != ''){
						$date_array['after'] =  $this->filters['start-date'] . " 00:00:00";	
					}
					
					$dq = array(
							$date_array,
							'inclusive' => true
					);
					
				
				}
				break;
		}
		
		
		
		
		
		//do we have any order status filters??
		//TODO - do we need this line?
		//$order_statuses	=	array_keys( wc_get_order_statuses() );

		//lets build an array of filters selected
		
		//If we have any meta let's put them in an array
		if($this->meta != ""){
			//Account for different OS's using different EOL characters...
			$this->meta_array = explode("\n", $this->meta);
			$this->meta_array = array_map('trim', $this->meta_array);
		} else {
			$this->meta_array = array();
		}

		//Get the  product meta fields
        if($this->product != ""){
            //Account for different OS's using different EOL characters...
            $this->product_array = explode("\n", $this->product);
            $this->product_array = array_map('trim', $this->product_array);
        } else {
            $this->product_array = array();
        }

        //Get the  product metafields
        if($this->item_meta != ""){
            //Account for different OS's using different EOL characters...
            $this->item_meta_array = explode("\n", $this->item_meta);
            $this->item_meta_array = array_map('trim', $this->item_meta_array);
        } else {
            $this->item_meta_array = array();
        }


        //$args = array( 'post_type'=>'shop_order', 'posts_per_page'=>-1, 'post_status'=> apply_filters( 'wpg_order_statuses', $order_statuses  ), 'date_query'=>$dq );
		$args = array( 'post_type'=>'shop_order', 'posts_per_page'=>-1, 'post_status'=> $this->filters['order-status'], 'date_query'=>$dq );

		//************************
		// PRODUCTS FILTERS
		//************************

        //any products??
        if(isset($this->filters['products']) && count($this->filters['products']) > 0){

			//lets get a list of orders for this product
			global $wpdb;


			$a = implode(",", $this->filters['products']);

			$sql = "SELECT order_id FROM {$wpdb->prefix}woocommerce_order_itemmeta woim
			        LEFT JOIN {$wpdb->prefix}woocommerce_order_items oi
					ON woim.order_item_id = oi.order_item_id
					WHERE meta_key = '_product_id' AND meta_value in ( {$a} )
					GROUP BY order_id;";



			$order_ids = $wpdb->get_col( $sql );
			//$order_ids = $wpdb->get_col( $wpdb->prepare( $sql, "(111, 293)" ) );

			//check we got some orders
			if( is_array($order_ids) && count($order_ids) == 0){
				return false;
			}

			//save the order list
			$args['post__in'] = $order_ids;
        }


		//************************
		// COUPONS FILTERS
		//************************

		//Any coupons?
		if(isset($this->filters['coupons']) && count($this->filters['coupons']) > 0){

			//lets get a list of orders for this product
			global $wpdb;


			$a = "'" . implode("', '", $this->filters['coupons'] ) . "'";

			$sql = "SELECT order_id FROM {$wpdb->prefix}woocommerce_order_items
					WHERE order_item_type = 'coupon' AND order_item_name in ( {$a} )
					GROUP BY order_id;";



			$order_ids = $wpdb->get_col( $sql );

			//$order_ids = $wpdb->get_col( $wpdb->prepare( $sql, "(111, 293)" ) );

			//check we got some orders
			if( is_array($order_ids) && count($order_ids) == 0){
				return false;
			}

			//if there are already some args then merge (intersect)
			if( isset($args['post__in']) &&  is_array( $args['post__in'] ) && count( $args['post__in'] ) > 0){
				$args['post__in'] = array_intersect($args['post__in'], $order_ids);
			} else {
				$args['post__in'] = $order_ids;

			}
		}


		$orders = new WP_Query($args);
		
		//do we have any orders?
		if( $orders->have_posts() ){

			
			$output = array();
			//$data = array();

			
			//Lets keep track of the max # of items in a single order
			$maxItems =1;
			
			//OK lets create the header row
			//$output[] = $this->create_header_row();
			$temp = $this->create_header_order();
			$temp2 = $this->create_header_items();
			
			$output[] = array_merge($temp, $temp2);
			
			
			//$data = $this->create_header_row();
			//fputcsv( $file, $data );


			while( $orders->have_posts() ){
				
				//ok looping each order
				
				$orders->the_post();
				
				$order_details = new WC_Order( get_the_ID() );
				
				//Check the filters here - we need to query 
				
				$order_items = $order_details->get_items();
				
				//ok for orders we generate a line for EACH item
				
				//There are common fields that need to be gathered first and saved
				
				$common = $this->extract_common_fields($order_details, $order_items);
				
				//lets go thru each item
				//$items = $order_details->get_items();
                $items = $order_items;

				//Lets grab any order meta if applicable
				$meta_results = array();
				foreach($this->meta_array as $meta){
					$meta_results[] = maybe_unserialize( get_post_meta( get_the_ID() , $meta, true ) );
						
				}
				
				//If row, create empty array, otherwise get the main fields
				if($this->filters['item-format'] == "row"){
					$data = array();
						
				} else {
					$data=array();
					$data[] = $this->extract_main_fields($order_details, $order_items, $common, "", "", $meta_results);
						
				}
				
				//Loop thru each item
				$i=0;
				foreach ( $items as $id => $item ) {

					//increment the count of items
					$i++;
					
					//if we are outputing by row simply add to output array otherwise build a single line
					if($this->filters['item-format'] == "row"){
						$temp = $this->extract_main_fields($order_details, $order_items, $common, $id, $item, $meta_results);
						$temp2 = $this->extract_item_fields($order_details, $order_items, $common, $id, $item, $meta_results);
						$data[] = array_merge($temp, $temp2);
						
					} else {
						//OK so we are creating many items for each order
						//we repeat the item fields - the extract_fields function takes a param to determine which to process
						$itemData = $this->extract_item_fields($order_details, $order_items, $common, $id, $item, $meta_results);
						$data[0] = array_merge($data[0], $itemData);
					}
						
					//OK $data has all the fields, now output them to the csv file
					//1.2 updated to output items by row or keep in one row, so we store this in an array instead of writing out
					
					//fputcsv( $file, $data );
				}

				$maxItems = max($maxItems, $i);
				
				$output = array_merge($output, $data);
				
				
			}

			//do we need to create a new header row?
			if($maxItems >1 && $this->filters['item-format'] != "row"){
				$temp = $this->create_header_order();
				$temp2 = $this->create_header_items($maxItems);
				$output[0] = array_merge($temp, $temp2);
			}
			
			
			//1.2 finally write out the array
			foreach($output as $line){
				fputcsv($file, $line, $this->settings['delimiter'] );
						
			}
				
		} else {
			//we don't have any orders!!!
			return false;
		}
	}

    /**
     * Extracts the main order fields and adds them to the array
     * this is where the hard work of getting the data out occurs
     * Additionally do any formatting here....
     * @param WC_Order $order_details
     * @param array $order_items
     * @return array
     */
	private function extract_main_fields( $order_details, $order_items, $common, $item_id,  $item, $meta_results ){
		
		$data = array ();
		
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
			
			switch ($name) {
				
				case 'order_id' :
					array_push ( $data, $common ['order_id'] );
					break;
				
				case 'order_date' :
					//format the dat according to the user setting
					$date = new DateTime($common ['order_date']);
					$date = $date->format( $this->settings['date_format'] );
					array_push ( $data, $date );
					break;
				
				case 'order_status' :
					array_push ( $data, $common ['order_status'] );
					break;
				
				case 'customer_name' :
					array_push ( $data, $common ['customer_name'] );
					break;

				case 'customer_email' :
					array_push ( $data, $common ['customer_email'] );
					break;
						
				case 'order_total' :
					array_push ( $data, $common ['order_total'] );
					break;
					
				case 'order_shipping' :
					array_push ( $data, $common ['order_shipping'] );
					break;
					
				case 'order_shipping_tax' :
					array_push ( $data, $common ['order_shipping_tax'] );
					break;
					
				case 'order_ccy' :
					array_push ( $data, $common ['order_ccy'] );
					break;
				
				case 'order_discount' :
					array_push ( $data, $common ['order_discount'] );
					break;
				
				case 'coupon_code' :
					//loop thru and make pipe delimited
					$delim = "";
					$ret = "";
					foreach ($common['coupon_code'] as $coupon){
						$ret .= $delim . $coupon;
						$delim = "|";
					}
					array_push ( $data, $ret );
					break;
				
				case 'payment_gateway' :
					array_push ( $data, $common ['payment_gateway'] );
					break;
				
				case 'shipping_method' :
					//loop thru and make pipe delimited
					$delim = "";
					$ret = "";
					foreach ($common['shipping_method'] as $method){
						$lds = $method['instance_id'] ? '_'.$method['instance_id']:false;
						$lds_name = $method['method_title'] ? '_'.$method['method_title']:false;
						$ret .= $delim . $method['method_id'].$lds.$lds_name;
						$delim = "|";
					}					
					array_push ( $data, $ret );
					break;
				
				case 'shipping_weight' :
					//loop thru each item in the order
					array_push ( $data, $common ['shipping_weight'] );
					break;
				
				case 'customer_note' :
					array_push ( $data, $common ['customer_note'] );
					break;


				case 'shipping_first_name' :
					array_push ( $data, $common ['shipping_first_name'] );
					break;

				case 'shipping_last_name' :
					array_push ( $data, $common ['shipping_last_name'] );
					break;

				case 'shipping_addr_line1' :
					array_push ( $data, $common ['shipping_addr_line1'] );
					break;
				
				case 'shipping_addr_line2':
					array_push ( $data, $common ['shipping_addr_line2'] );
					break;
				
				case 'shipping_city' :
					array_push ( $data, $common ['shipping_city'] );
					break;
				
				case 'shipping_state' :
					array_push ( $data, $common ['shipping_state'] );
					break;
				
				case 'shipping_country' :
					array_push ( $data, $common ['shipping_country'] );
					break;
				
				case 'shipping_postcode' :
					array_push ( $data, $common ['shipping_postcode'] );
					break;
				case 'billing_addr_line1' :
					array_push ( $data, $common ['billing_addr_line1'] );
					break;
				
				case 'billing_addr_line2' :
					array_push ( $data, $common ['billing_addr_line2'] );
					break;
				
				case 'billing_city' :
					array_push ( $data, $common ['billing_city'] );
					break;
				
				case 'billing_state' :
					array_push ( $data, $common ['billing_state'] );
					break;
				
				case 'billing_country' :
					array_push ( $data, $common ['billing_country'] );
					break;
				
				case 'billing_postcode' :
					array_push ( $data, $common ['billing_postcode'] );
					break;
					
				case 'billing_phone' :
					array_push ( $data, $common ['billing_phone'] );
					break;
							
				
			}
		}   //end foreach
		
		//now add on the meta results onto our data row
		foreach ($meta_results as $meta){
			array_push ( $data, $meta );
				
		}
		
		return $data;
		
	}

    /**
     * Extracts the order ITEM fields and adds them to the array
     * this is where the hard work of getting the data out occurs
     * We also add any product or product meta that has been requested
     * Additionally do any formatting here....
     * @param WC_Order $order_details
     * @param array $order_items
     * @param $common
     * @param $item_id
     * @param $item
     * @param $meta_results
     * @return array
     */
	private function extract_item_fields( $order_details, $order_items, $common, $item_id,  $item, $meta_results ){
		
		$data = array ();
		
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
			
			switch ($name) {
				
				case 'item_name' :
					array_push ( $data, $item['name']);
					break;
				
				case 'item_qty' :
					array_push ( $data, $item['qty'] );
					break;
				
				case 'item_subtotal' :
					array_push ( $data, $item['line_subtotal'] );
					break;
				
				case 'item_tax' :
					array_push ( $data, $item['line_tax'] );
					break;
				
				case 'item_total' :
					//array_push ( $data, $item['line_total'] );
					//Simon 2016-01-18
					//Apparently Woo doesn't incl. tax here, although in the docs it says it does!!
					//So lets call a function to get it - slower but seems the way Woo wants us to get data
					$t = $order_details->get_item_total($item, true);
					array_push ( $data, $t );
					break;
				
				case 'item_variation' :
					
					
					//lets see if we can get the meta - updtaed in woo 2.4
					$product = $order_details->get_product_from_item($item);

					//$meta = new WC_Order_Item_Meta( $item['item_meta'], $product );
					$meta = new WC_Order_Item_Meta( $item, $product );
						
					
					
					$meta_html = $meta->display( true, true , '_', ' | ' );
						
					//not all products have variations
					if( !empty( $meta_html ) ){
						
						//so the weird thing is the item knows it's variations, but when you spin up a WC_Product_variation it loses one!!!

						
						array_push( $data, $meta_html );
					} else {
						array_push ( $data,  "" );
						
					}
					break;


			}
		}   //end foreach
		

        //now do any product meta data
        if( isset($this->product_array) && is_array($this->product_array) ){
            foreach ( $this->product_array as $key => $val ) {

				//Simon - May 26 2015
				//Check if this is a variation, if so get the meta data from the variation

				if($item['variation_id'] == '0' || $item['variation_id'] == '0'){
					$product_id = $item['product_id'];

				} else {
					$product_id = $item['variation_id'];

				}
                //TODO - we should cache this in an array...later
                $pmeta = get_post_meta($product_id);

                //first lets just see if it exists...
                if(isset( $pmeta[$val] )){
                    array_push($data, $pmeta[$val][0]);
                    continue;
                }

                //if it's not there, it could be an attribute...

				//variation
				if(isset($item['item_meta'][$val])){
					array_push($data, $item['item_meta'][$val][0]);
					continue;
				}

				//global attribute
				if(isset($item['item_meta']['pa_' . $val])){
					array_push($data, $item['item_meta']['pa_' . $val][0]);
					continue;
				}

				//finally look in the product attributes
				//TODO Can we cache this?

				//Quick test can we just get them
				$p = $order_details->get_product_from_item($item);
				$a = $p->get_attributes();

				if( isset($a[$val]['value'])){
					array_push($data, $a[$val]['value']);
					continue;
				}


				//have not found it so push an empty one
				array_push($data, "");

            }
        }

        //and line item  meta
        if( isset($this->item_meta_array) && is_array($this->item_meta_array) ){

			//get the line item meta for this order
			global $wpdb;

			$sql = $wpdb->prepare( "SELECT `order_item_id` as id, `order_item_name` as name, `order_item_type` as type FROM `" . $wpdb->prefix . "woocommerce_order_items` WHERE `order_id` = %d", $order_details->id );

			if( $oi = $wpdb->get_results( $sql ) ) {

				//create an empty array to hold all the meta
				$temp_meta = array();

				foreach ($oi as $key => $i) {
					$sql = $wpdb->prepare("SELECT `meta_key`, `meta_value` FROM `" . $wpdb->prefix . "woocommerce_order_itemmeta` AS order_itemmeta WHERE `order_item_id` = %d ORDER BY `order_itemmeta`.`meta_key` ASC", $i->id);
					$temp = $wpdb->get_results($sql);

					//result is an array of std objects - we need to go thru and store the meta keys/vals
					foreach($temp as $k =>$v){
						$temp_meta[$v->meta_key] = $v->meta_value;
					}

				}

			}

            foreach ( $this->item_meta_array as $key => $val ) {

                //see if the meta entry exists
                if( isset( $temp_meta[$val] ) ){

                    array_push($data, $temp_meta[$val]);

                } else {
                    array_push($data, "");

                }
            }
        }
		return $data;
		
	}

    /**
     * This gets the common fields for the order
     * returns them in an array
     * @param $order_details
     * @param $order_items
     * @return array
     */
	private function extract_common_fields($order_details, $order_items){
		
		$data = array();
		
		//Go thru each field
		//CWSpatch
		foreach ($this->fieldsToExport as $name => $field){
				
			switch($name){
		
				case 'order_id' :
					$data['order_id'] = $order_details->get_id();
					break;
						
				case 'order_date' :
					$data['order_date'] = $order_details->get_date_created();
					break;
						
					case 'order_status' :
					$data['order_status'] = $order_details->get_status();
					break;
						
				case 'customer_name' :
					$data['customer_name'] = $this->get_customer_name( $order_details->get_id() );
					break;
		
				case 'customer_email' :
					$data['customer_email'] = $order_details->get_billing_email() ;
					break;
							
				case 'order_total' :
					$data['order_total'] = $this->format_price( $order_details->get_total() );;
					break;

				case 'order_shipping' :
					$data['order_shipping'] = $order_details->get_shipping_total();
					break;
					

				case 'order_shipping_tax' :
					$data['order_shipping_tax'] = $order_details->get_shipping_tax();
					break;
					
				case 'order_ccy' :
					$data ['order_ccy'] = $order_details->get_currency();
					break;
				
				case 'order_discount' :
					$data ['order_discount'] = $order_details->get_total_discount();
					break;
				
				case 'coupon_code' :
					$data ['coupon_code'] = $order_details->get_used_coupons();
					break;
					
				case 'payment_gateway' :
					$data ['payment_gateway'] = $order_details->payment_method_title;
					break;
				
				case 'shipping_method' :
					$data ['shipping_method'] = $order_details->get_shipping_methods();
					break;

				case 'shipping_first_name' :
					$data ['shipping_first_name'] = $order_details->get_shipping_first_name();
					break;

				case 'shipping_last_name' :
					$data ['shipping_last_name'] = $order_details->get_shipping_last_name();
					break;


				case 'shipping_weight' :
					//loop thru the items
					$w = 0;
					
					foreach($order_items as $item){
						//get the product
						//@new $product = wc_get_product($item['product_id']);
						$product = $order_details->get_product_from_item($item);
						if(isset($product) && !empty($product)){
							if ( ! $product->is_virtual() ) {
								$w += (int)$product->get_weight() * $item['qty'];
							}
						}
					}
					$data ['shipping_weight'] = $w;
					break;
				case 'customer_note' :
					$data ['customer_note'] = $order_details->get_customer_note();
					break;
					
												
							
				case 'shipping_addr_line1' :
					$data['shipping_addr_line1'] = $order_details->get_shipping_address_1();
					break;
		
				case 'shipping_addr_line2' :
					$data['shipping_addr_line2'] = $order_details->get_shipping_address_2();
					break;
				case 'shipping_city' :
					$data ['shipping_city'] = $order_details->get_shipping_city();
					break;
				
				case 'shipping_state' :
					$data ['shipping_state'] = $order_details->get_shipping_state();
					break;
				
				case 'shipping_country' :
					$data ['shipping_country'] = $order_details->get_shipping_country();
					break;
				
				case 'shipping_postcode' :
					$data ['shipping_postcode'] = $order_details->get_shipping_postcode();
					break;
								
								
				case 'billing_addr_line1' :
					$data['billing_addr_line1'] = $order_details->get_billing_address_1();
					break;
		
				case 'billing_addr_line2' :
					$data['billing_addr_line2'] = $order_details->get_billing_address_2();
					break;
				case 'billing_city' :
					$data ['billing_city'] = $order_details->get_billing_city();
					break;
				
				case 'billing_state' :
					$data ['billing_state'] = $order_details->get_billing_state();
					break;
				
				case 'billing_country' :
					$data ['billing_country'] = $order_details->get_billing_country();
					break;
				
				case 'billing_postcode' :
					$data ['billing_postcode'] = $order_details->get_billing_postcode();
					break;
					
				case 'billing_phone' :
					$data ['billing_phone'] = $order_details->get_billing_phone();
					break;
					
							
			}
		}
		
		return $data;
	}
	
	
	/**
	 * Lets get the Order filters - populate the filter variable in this object
	 * Prefix is passed in, we use the prefix on the date pickers to keep them unique
	 * (non-PHPdoc)
	 * @see BaseEntity::extract_filters()
	 */
	public function extract_filters($post, $prefix=""){
		
	
		//Preset Dates
		$this->filters['preset-date'] = ( isset( $post[$prefix . 'order-filter-date-radio'] ) ? $post[$prefix . 'order-filter-date-radio'] : '' );
		
		//Date range
		$this->filters['start-date'] = ( isset( $post[$prefix . 'order-filter-start-date'] ) ? $post[$prefix . 'order-filter-start-date'] : '' );
		$this->filters['end-date'] = ( isset( $post[$prefix . 'order-filter-end-date'] ) ? $post[$prefix . 'order-filter-end-date'] : '' );
		
		
		//Order types to get
		
		$this->filters['order-status'] = array();
		
		//if we don't have any order statuses selected return false
		if( !isset( $post['order-filter-order-status'] ) ){
			return __('There are no order statuses selected. Please select at least one order status', JEM_XPRO_DOMAIN);
		}
		foreach($post['order-filter-order-status'] as $key=>$val){
			array_push($this->filters['order-status'], $val);
		}
		
		
		//Item formatting 
		$this->filters['item-format'] = ( isset( $post[$prefix . 'order-filter-item-format'] ) ? $post[$prefix . 'order-filter-item-format'] : 'all' );


        //get any products selected - blank means ALL
        $this->filters['products'] = array();

        if(isset($post['order-products-select'])){
            foreach($post['order-products-select'] as $selection){
                $this->filters['products'][] =  $selection;
            }
        }

		//get any coupons selected - blank means ALL
		$this->filters['coupons'] = array();

		if(isset($post['order-coupons-select'])){
			foreach($post['order-coupons-select'] as $selection){
				$this->filters['coupons'][] =  $selection;
			}
		}
	}


    /**
     * Gets the cust name for an oder
     * @param unknown $order_id
     * @return string
     */
	private function get_customer_name( $order_id ){
		
		//no name?
		if( empty( $order_id ) ){
			return '';
		}
		
		$fname = get_post_meta( $order_id, '_billing_first_name', true );
		$lname  = get_post_meta( $order_id, '_billing_last_name', true );
		
		return trim( $fname . ' ' . $lname );
		
		
	}
	
	/**
	 * This creates the header row JUST for the ORDER pieces
	 * We add the ITEM pieces in later
	 */
	private function create_header_order(){
		//lets get the options for these labels
		$labels = get_option( JEM_XPRO_DOMAIN . '_' . $this->id . '_labels');
		
		$data = array();
		
		foreach($this->fieldsToExport as $key => $field){
				
			//we only push include it if it is NOT an itemfield			
			if($this->fields[$key]['itemfield'] == true){
				continue;
			}
			
			//do we have a custum label for this one?
			$val = ( isset($labels[ $key ] ) ) ? $labels[ $key ] : $this->fields[$key]['placeholder'];
			array_push($data, $val);
				
		
		}
		
		//Now add any meta
		if(isset($this->meta_array)){
			foreach($this->meta_array as $meta){
				array_push($data, $meta);
			}
		}
		
		return $data;
	}

    /**
     * This creates the ITEM pieces of the header row
     * @param int|number $qty - how may items to create
     * @return array
     */
	private function create_header_items($qty=1){
			
		// lets get the options for these labels
		$labels = get_option ( JEM_XPRO_DOMAIN . '_' . $this->id . '_labels' );
		
		$data = array ();
		
		for($i=0; $i<$qty; $i++){
			
			foreach($this->fieldsToExport as $key => $field){
			
				//we only push include it if it is NOT an itemfield			
				if($this->fields[$key]['itemfield'] == false){
					continue;
				}
			
				//do we have a custum label for this one?
				$val = ( isset($labels[ $key ] ) ) ? $labels[ $key ] : $this->fields[$key]['placeholder'];
				
				//addthe item number to the heading if we have more than 1 item
				if($qty >1){
					$val = $val . "#" . strval($i+1);
				}
				array_push($data, $val);
			
			
			}
				
		}
		
		//OK now lets add on the product and product meta items
        if(isset($this->product_array)){
            foreach($this->product_array as $product){
                array_push($data, $product);
            }
        }

        if(isset($this->item_meta_array)){
            foreach($this->item_meta_array as $item){
                array_push($data, $item);
            }
        }


        return $data;
	}

    /**
     * This function gets the product object & meta data
     * Eventually we will cache this is in a variable to speed things up!
     *
     * @param $order - the woo order object
     * @param $i - the Woo Item object
     */
    private function get_product_object($order, $i){
        $p = $order->get_product_from_item($i);


        //$meta = new WC_Order_Item_Meta( $item['item_meta'], $product );
        $woo_meta = new WC_Order_Item_Meta( $i, $p );

    }

	/**
	 * Converts price values into the appropriate format
	 * @param $price
	 * @return string
	 */
	private function format_price($price){

		//first see if a decimal separator has been saved. If not get one
		if($this->decimalSeperator == ""){
			$separator = stripslashes( get_option( 'woocommerce_price_decimal_sep' ) );
			$this->decimalSeperator =  $separator ? $separator : '.';
		}

		//now the number of decimal places
		if($this->dp == null){
			$this->dp = absint( get_option( 'woocommerce_price_num_decimals', 2 ) );
		}

		//if the decimal separator is just a '.' then we already have it!
		if($this->decimalSeperator == "."){
			return $price;
		}


		//so lets get the new one
		$newPrice = number_format( $price, $this->dp, $this->decimalSeperator, "" );

		return $newPrice;
	}
}

?>