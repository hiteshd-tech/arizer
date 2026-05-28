<?php

class Shipping extends BaseEntity{
	
	
	public function __construct(){
		
		$this->id = "Shipping";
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
			'placeholder' => __('Shipping Class ID', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['name'] = array(
			'name' => 'name',
			'placeholder' => __('Shipping Class Name', JEM_XPRO_DOMAIN)	
				
		);
		

		$fields['desc'] = array(
				'name' => 'desc',
				'placeholder' => __('Shipping Class Description', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['slug'] = array(
				'name' => 'slug',
				'placeholder' => __('Shipping Class Slug', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['count'] = array(
				'name' => 'count',
				'placeholder' => __('# Times Used', JEM_XPRO_DOMAIN)
		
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
	
			
			
		$args=array(
				'hide_empty' => false
		);
		$output = 'objects'; // or names
		$items=get_terms('product_shipping_class', $args);			
			
		

		//do we have any products?
		if( count($items) > 0 ){
	
			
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
	private function extract_fields( $item ){
	
		$data = array ();
	
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
				
			switch ($name) {

				case 'id' :
					array_push ( $data, $item->term_id );
					break;
				
				case 'name' :
					array_push( $data, $item->name );
					break;
				
				case 'desc' :
					array_push ( $data, $item->description );
					break;
	
								
				case 'slug' :
					array_push ( $data, $item->slug );
					break;
				
				case 'count' :
					array_push ( $data, $item->count );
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