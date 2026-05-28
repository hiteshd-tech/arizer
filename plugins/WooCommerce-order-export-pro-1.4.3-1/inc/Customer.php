<?php

class Customer extends BaseEntity{
	
	
	public function __construct(){
		
		$this->id = "Customer";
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

		$fields['id'] = array(
			'name' => 'id',
			'placeholder' => __('User ID', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['username'] = array(
			'name' => 'username',
			'placeholder' => __('User Name', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_first_name'] = array(
				'name' => 'billing_first_name',
				'placeholder' => __('Billing First Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['billing_last_name'] = array(
				'name' => 'billing_last_name',
				'placeholder' => __('Billing Last Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['billing_company'] = array(
				'name' => 'billing_company',
				'placeholder' => __('Billing Company', JEM_XPRO_DOMAIN)
		
		);
		
		
		
		$fields['billing_addr1'] = array(
				'name' => 'billing_addr1',
				'placeholder' => __('Billing Address 1', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['billing_addr2'] = array(
			'name' => 'billing_addr2',
			'placeholder' => __('Billing Address 2', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_city'] = array(
			'name' => 'billing_city',
			'placeholder' => __('Billing City', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_state'] = array(
			'name' => 'billing_state',
			'placeholder' => __('Billing State', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_zip'] = array(
			'name' => 'billing_zip',
			'placeholder' => __('Billing Zipcode/Postcode', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_country'] = array(
			'name' => 'billing_country',
			'placeholder' => __('Billing Country', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['billing_phone'] = array(
				'name' => 'billing_phone',
				'placeholder' => __('Billing Phone Number', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['billing_email'] = array(
				'name' => 'billing_email',
				'placeholder' => __('Billing Email Address', JEM_XPRO_DOMAIN)
		
		);
		
		
		$fields['shipping_first_name'] = array(
				'name' => 'shipping_first_name',
				'placeholder' => __('Shipping First Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_last_name'] = array(
				'name' => 'shipping_last_name',
				'placeholder' => __('Shipping Last Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_company'] = array(
				'name' => 'shipping_company',
				'placeholder' => __('Shipping Company', JEM_XPRO_DOMAIN)
		
		);
		
		
		$fields['shipping_addr1'] = array(
				'name' => 'shipping_addr1',
				'placeholder' => __('Shipping Address 1', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_addr2'] = array(
				'name' => 'shipping_addr2',
				'placeholder' => __('Shipping Address 2', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_city'] = array(
				'name' => 'shipping_city',
				'placeholder' => __('Shipping City', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_state'] = array(
				'name' => 'shipping_state',
				'placeholder' => __('Shipping State', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_zip'] = array(
				'name' => 'shipping_zip',
				'placeholder' => __('Shipping Zipcode/Postcode', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['shipping_country'] = array(
				'name' => 'shipping_country',
				'placeholder' => __('Shipping Country', JEM_XPRO_DOMAIN)
		
		);
		
		
		
		
		$fields['num_orders_placed'] = array(
			'name' => 'num_orders_placed',
			'placeholder' => __('# Orders Placed', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['total_spent'] = array(
				'name' => 'total_spent',
				'placeholder' => __('Total Spent', JEM_XPRO_DOMAIN)
		
		);
		
		return $fields;
	}

	
	/**
	 * Extract the filters from the post
	 * @see BaseEntity::extract_filters()
	 */
	public function extract_filters($post){
		
		//get any categories selected - blank means ALL
		$this->filters['categories'] = array();
		
		if(isset($post['product-category-select'])){
			foreach($post['product-category-select'] as $selection){
				$this->filters['categories'][] =  $selection;
			}
		}
		
		
		//STOCK STATUS
		$this->filters['stock-status'] = 'both';  //default
		
		if(isset($post['product-status'])){
			$this->filters['stock-status'] = $post['product-status'];
		}
		
		
		//TAGS
		$this->filters['tags'] = array();
		
		if(isset($post['product-tag-select'])){
			foreach($post['product-tag-select'] as $selection){
				$this->filters['tags'][] =  $selection;
			}
		}
		
		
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
				<p class="instructions">' . __('There are no filters for Customers.', JEM_XPRO_DOMAIN) . '</p>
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
	
		//TODO - need to add filters here
	

		
		/**
		 * Get users
		*/
		$admin_users = new WP_User_Query(
				array(
						'role'   => 'administrator1',
						'fields' => 'ID'
				)
		);
		
		$manager_users = new WP_User_Query(
				array(
						'role'   => 'shop_manager',
						'fields' => 'ID'
				)
		);
		
		$query = new WP_User_Query( array(
				'exclude' => array_merge( $admin_users->get_results(), $manager_users->get_results() ),
				'offset' => 0
		) );
		
		$items = $query->get_results();
			
			
			
			
		

		//do we have any products?
		if( count($items) > 0 ){
	
			$test = $items[0];
			
			$data = array();
	
			//OK lets create the header row
			$data = $this->create_header_row();
			fputcsv( $file, $data, $this->settings['delimiter']  );

			
			// we now have an array of users, lets go thru each one and get the orders, total etc
				
			// get orer count and total $
			foreach ( $items as $user ) {
			
				//ok create the row for this products
					
				$data = $this->extract_fields ( $user );
				// OK $data has all the fields, now output them to the csv file
					
				fputcsv ( $file, $data, $this->settings['delimiter']  );
			}
			
				
				
		} else {
			//we don't have any products!!!
			return false;
		}
	}
	
	/**
	 * Extracts the relevent product fields and adds them to the array
	 * this is where the hard work of getting the data out occurs
	 * Additionally do any formatting here....
	 */
	private function extract_fields( $user ){
	
		$data = array ();
	
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
				
			switch ($name) {

				case 'id' :
					array_push ( $data, $user->ID );
					break;
				
				case 'username' :
					array_push( $data, $user->user_nicename );
					break;
				
				case 'billing_first_name' :

					array_push ( $data, get_user_meta( $user->ID, 'billing_first_name', true ) );
					break;
	
				case 'billing_last_name' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_last_name', true ) );
					break;
	
				case 'billing_company' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_company', true ) );
					break;
	
				case 'billing_addr1' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_address_1', true ) );
					break;
	
				case 'billing_addr2' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_address_2', true ) );
					break;
						
				case 'billing_city' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_city', true ) );
					break;
	
				case 'billing_state' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_state', true ) );
					break;
	
				case 'billing_zip' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_postcode', true ) );
					break;
						
				case 'billing_country' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_country', true ) );
					break;
																
				case 'billing_phone' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_phone', true ) );
					break;
						
				case 'billing_email' :
					array_push ( $data, get_user_meta( $user->ID, 'billing_email', true ) );
					break;
					
				case 'shipping_first_name' :
					
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_first_name', true ) );
					break;
				
				case 'shipping_last_name' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_last_name', true ) );
					break;
				
				case 'shipping_company' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_company', true ) );
					break;
				
				case 'shipping_addr1' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_address_1', true ) );
					break;
				
				case 'shipping_addr2' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_address_2', true ) );
					break;
				
				case 'shipping_city' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_city', true ) );
					break;
				
				case 'shipping_state' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_state', true ) );
					break;
				
				case 'shipping_zip' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_postcode', true ) );
					break;
				
				case 'shipping_country' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_country', true ) );
					break;
				
				case 'shipping_phone' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_phone', true ) );
					break;
				
				case 'shipping_email' :
					array_push ( $data, get_user_meta ( $user->ID, 'shipping_email', true ) );
					break;
					
				case 'num_orders_placed' :
					$orders = $this->jem_get_customer_order_count($user->ID);
						
					array_push ( $data,  $orders );
					break;
				
				case 'total_spent' :
					$spent = $this->jem_get_customer_total_spent ( $user->ID );
					array_push ( $data, $spent);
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