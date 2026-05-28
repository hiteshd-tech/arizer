<?php

class Coupon extends BaseEntity{
	
	
	public function __construct(){
		
		$this->id = "Coupons";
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

		$fields['code'] = array(
			'name' => 'code',
			'placeholder' => __('Coupon Code', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['desc'] = array(
			'name' => 'desc',
			'placeholder' => __('Coupon Description', JEM_XPRO_DOMAIN)	
				
		);
		

		$fields['discount_type'] = array(
				'name' => 'discount_type',
				'placeholder' => __('Discount Type', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['amt'] = array(
				'name' => 'amt',
				'placeholder' => __('Coupon Amount', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['free_shipping'] = array(
				'name' => 'free_shipping',
				'placeholder' => __('Allow Free Shipping', JEM_XPRO_DOMAIN)
		
		);

		$fields['expiry_date'] = array(
				'name' => 'expiry_date',
				'placeholder' => __('Coupon Expiry Date', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['min_spend'] = array(
				'name' => 'min_spend',
				'placeholder' => __('Minimum Spend', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['max_spend'] = array(
				'name' => 'max_spend',
				'placeholder' => __('Maximum Spend', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['individual'] = array(
				'name' => 'individual',
				'placeholder' => __('Individual Use Only', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['exclude_sales'] = array(
				'name' => 'exclude_sales',
				'placeholder' => __('Eclude Sale Items', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['products'] = array(
				'name' => 'products',
				'placeholder' => __('Products', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['exclude_products'] = array(
				'name' => 'exclude_products',
				'placeholder' => __('Exclude Products', JEM_XPRO_DOMAIN)
		
		);
		
		
		$fields['categories'] = array(
				'name' => 'categories',
				'placeholder' => __('Product categories', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['exclude_categories'] = array(
				'name' => 'exclude_categories',
				'placeholder' => __('Exclude Product categories', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['email_restrictions'] = array(
				'name' => 'email_restrictions',
				'placeholder' => __('Email Restrictions', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['coupon_limit'] = array(
				'name' => 'coupon_limit',
				'placeholder' => __('Usage Limit per Coupon', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['user_limit'] = array(
				'name' => 'user_limit',
				'placeholder' => __('Usage Limit per User', JEM_XPRO_DOMAIN)
		
		);
		
		
		return $fields;
	}

	
	/**
	 * Extract the filters from the post
	 * @see BaseEntity::extract_filters()
	 */
	public function extract_filters($post){

		
		
	}
	
	
	
	
	/**
	 * Creates the filters
	 * No prefix is used
	 * (non-PHPdoc)
	 * @see BaseEntity::generate_filters()
	 */
	public function generate_filters($prefix=""){
		
		
		//filters on this object contains any filters we need to set....
		

		
		
		$ret= '
			<div class="jemex-filter-section">
				<h3 class="jem-filter-header">' . __('No Filters', JEM_XPRO_DOMAIN) . '</h3>
				<p class="instructions">' . __('There ar eno filters for Customers.', JEM_XPRO_DOMAIN) . '</p>
			</div>
				
		';
		return $ret;
		
	}
	
	/**
	 * Returns true if we got data
	 * false if no data found
	 * (non-PHPdoc)
	 * @see BaseEntity::run_query()
	 */
	public function  run_query($file){
	
		//get all Products
		global $woocommerce;
	
			
		$args = array(
				'posts_per_page'   => -1,
				'orderby'          => 'title',
				'order'            => 'asc',
				'post_type'        => 'shop_coupon'
		);
		
		$coupons = get_posts( $args );		
			
		

		//do we have any products?
		if( count($coupons) > 0 ){
	
			
			$data = array();
	
			//OK lets create the header row
			$data = $this->create_header_row();
			fputcsv( $file, $data, $this->settings['delimiter']  );

			
			// we now have an array of users, lets go thru each one and get the orders, total etc
				
			// Go thru each coupon
			foreach ( $coupons as $coupon ) {
			
				//First create the woo object
				$woo_coupon = new WC_Coupon( $coupon->post_title);
					
				$data = $this->extract_fields ( $coupon->post_title, $coupon->excerpt, $woo_coupon );
				// OK $data has all the fields, now output them to the csv file
					
				fputcsv ( $file, $data, $this->settings['delimiter']  );
			}
			
				
				
		} else {
			//we don't have any items!!!
			return false;
		}
	}
	
	/**
	 * Extracts the relevent product fields and adds them to the array
	 * this is where the hard work of getting the data out occurs
	 * Additionally do any formatting here....
	 */
	private function extract_fields( $title, $desc, $item ){
	
		$data = array ();
	
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
				
			switch ($name) {

				case 'code' :
					array_push ( $data, $title );
					break;
				
				case 'desc' :
					array_push( $data, $desc );
					break;
				
				case 'discount_type' :
					$types = array(
							'fixed_cart'      => __( 'Cart Discount', 'woocommerce' ),
							'percent'         => __( 'Cart % Discount', 'woocommerce' ),
							'fixed_product'   => __( 'Product Discount', 'woocommerce' ),
							'percent_product' => __( 'Product % Discount', 'woocommerce' )
					) ;
						
					if(isset($types[$item->discount_type])){
						array_push ( $data, $types[$item->discount_type] );
						
					} else {
						array_push ( $data, $item->discount_type );
												
					}
					break;
	
								
				case 'amt' :
					array_push ( $data, $item->coupon_amount );
					break;
					
				case 'free_shipping' :
					array_push ( $data, $item->free_shipping );
					break;
				
				case 'expiry_date' :
					if($item->expiry_date != ''){
						
						array_push ( $data, date('Y-m-d', intval($item->expiry_date)) );
						
					} else {
						array_push ( $data, '' );
						
					}
					break;
				
				case 'min_spend' :
					array_push ( $data, $item->minimum_amount );
					break;
				
				case 'max_spend' :
					array_push ( $data, $item->maximum_amount );
					break;
				
				case 'individual' :
					array_push ( $data, $item->individual_use );
					break;
				
				case 'exclude_sales' :
					array_push ( $data, $item->exclude_sale_items );
					break;
				
				case 'products' :
					
					//if we have products lets look them up
					if(is_array($item->product_ids)){
						
						$delim = "";
						$ret = "";
						foreach ($item->product_ids as $pdct){
							//get the WC Product
							$p = new WC_Product($pdct);
							$ret = $ret .  $delim . $p->get_title();
							$delim = " | ";
							
						}
						array_push ( $data, $ret);
					} else {
						array_push ( $data, '');
						
					}
					break;
				
				case 'exclude_products' :
								//if we have products lets look them up
					if(is_array($item->exclude_product_ids)){
						
						$delim = "";
						$ret = "";
						foreach ($item->exclude_product_ids as $pdct){
							//get the WC Product
							$p = new WC_Product($pdct);
							$ret = $ret .  $delim . $p->get_title();
							$delim = " | ";
							
						}
						array_push ( $data, $ret);
					} else {
						array_push ( $data, '');
						
					}
					break;
				
				case 'categories' :

					
					if(is_array($item->product_categories)){
					
						$delim = "";
						$ret = "";
						foreach ($item->product_categories as $cat){
							//get the WC Product
							$t = get_term($cat, 'product_cat');
							$ret = $ret .  $delim . $t->name;
							$delim = " | ";
								
						}
						array_push ( $data, $ret);
					} else {
						array_push ( $data, '');
					
					}
						
					break;
					
				case 'exclude_categories' :
					if(is_array($item->exclude_product_categories)){
					
						$delim = "";
						$ret = "";
						foreach ($item->exclude_product_categories as $cat){
							//get the WC Product
							$t = get_term($cat, 'product_cat');
							$ret = $ret .  $delim . $t->name;
							$delim = " | ";
								
						}
						array_push ( $data, $ret);
					} else {
						array_push ( $data, '');
					
					}
						
					break;
				
				case 'email_restrictions' :
					
					$delim = "";
					$ret = "";
					foreach ($item->customer_email as $email){
						$ret .= $delim . $email;
						$delim = " | ";
					}
					array_push ( $data, $ret );
					break;
				case 'coupon_limit' :
					array_push ( $data, $item->usage_limit );
					break;
				
				case 'user_limit' :
					array_push ( $data, $item->usage_limit_per_user );
					break;
						
						
			}
		}
	
		return $data;
	
	}
	
	/**
	 * This gets a list of WooCommerce tags
	 * @return Ambigous <multitype:, number, WP_Error>
	 */
	public function get_product_tags(  ) {
	
		
		$defaults = array(
				'orderby' => 'name',
				'order' => 'ASC',
				'hide_empty' => 0
		);
		
		//$args = wp_parse_args( $args, $defaults );
		
		$tags = get_terms( 'product_tag', $defaults );
		
		if( !empty( $tags ) && is_wp_error( $tags ) == false ) {
			return $tags;
		}
	
	}	
	
	
	/**
	* Get total spent by customer
	* @param  int $user_id
	* @return string
	*/
	//From Woo
	//function wc_get_customer_total_spent( $user_id ) {
	public function jem_get_customer_total_spent( $user_id ) {
		if ( ! $spent = get_user_meta( $user_id, '_money_spent', true ) ) {
			global $wpdb;
	
			$spent = $wpdb->get_var( "SELECT SUM(meta2.meta_value)
					FROM $wpdb->posts as posts
	
					LEFT JOIN {$wpdb->postmeta} AS meta ON posts.ID = meta.post_id
					LEFT JOIN {$wpdb->postmeta} AS meta2 ON posts.ID = meta2.post_id
	
					WHERE   meta.meta_key       = '_customer_user'
					AND     meta.meta_value     = $user_id
					AND     posts.post_type     = 'shop_order'
			AND     posts.post_status   IN ( 'wc-completed', 'wc-processing' )
			AND     meta2.meta_key      = '_order_total'
		" );
	
		}
	
		return $spent;
	}
	
	/**
	 * Get total orders by customer
	 * @param  int $user_id
	 * @return int
	 */
	//From Woo
	//function wc_get_customer_order_count( $user_id ) {
	public function jem_get_customer_order_count( $user_id ) {
		if ( ! $count = get_user_meta( $user_id, '_order_count', true ) ) {
			global $wpdb;
	
			$count = $wpdb->get_var( "SELECT COUNT(*)
					FROM $wpdb->posts as posts
	
					LEFT JOIN {$wpdb->postmeta} AS meta ON posts.ID = meta.post_id
	
					WHERE   meta.meta_key       = '_customer_user'
					AND     posts.post_type     = 'shop_order'
				AND     meta_value          = $user_id
				" );
	
		}
	
		return absint( $count );
	}
	
}

?>