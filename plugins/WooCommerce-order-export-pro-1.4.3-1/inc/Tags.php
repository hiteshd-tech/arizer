<?php

class Tags extends BaseEntity{
	
	
	public function __construct(){
		
		$this->id = "Tags";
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
			'placeholder' => __('Term ID', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['name'] = array(
			'name' => 'name',
			'placeholder' => __('Tag Name', JEM_XPRO_DOMAIN)	
				
		);
		

		$fields['desc'] = array(
				'name' => 'desc',
				'placeholder' => __('Tag Description', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['slug'] = array(
				'name' => 'slug',
				'placeholder' => __('Tag Slug', JEM_XPRO_DOMAIN)
		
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
		
		
		//NO FILTERS		
		
		$ret= '
			<div class="jemex-filter-section">
				<h3 class="jem-filter-header">' . __('No Filters', JEM_XPRO_DOMAIN) . '</h3>
				<p class="instructions">' . __('There are no filters for Tags.', JEM_XPRO_DOMAIN) . '</p>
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
	
		$taxonomy = 'product_tag';
		
		$args = array(
			'orderby' => 'name',
			'order' => 'ASC',
			'hide_empty' => 0
		);

		$items = get_terms( $taxonomy, $args );
		
		//do we have any products?
		if( count($items) > 0 && is_wp_error($items) == false ){
	
			
			$data = array();
	
			//OK lets create the header row
			$data = $this->create_header_row();
			fputcsv( $file, $data, $this->settings['delimiter']  );

			
			// we now have an array of tags, lets go thru each one
				
			foreach ( $items as $tag ) {
			
				//ok create the row for this tag
				$data = $this->extract_fields ( $tag );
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
	
	/**
	 * Gets the complete list of woo categories
	 * 
	 */
	public function get_product_categories( $args = array() ) {
	
		$taxonomy = 'product_cat';
		$defaults = array(
				'orderby' => 'name',
				'order' => 'ASC',
				'hide_empty' => 0
		);
		
		$args = wp_parse_args( $args, $defaults );
		$categories = get_terms( $taxonomy, $args );

		//if we got some and they are good
		if( !empty( $categories ) && is_wp_error( $categories ) == false ) {
			
			//loop thru to get the parent name
			foreach( $categories as $key => $category ) {
				
				
// 			$parent_category = get_term( $category->parent, $taxonomy );
// 			if($parent_category && is_wp_error( $parent_category ) == false)
// 						$categories[$key]->parent_name = $parent_category->name;
// 			}
				
				$categories[$key]->image = $this->get_thumbnail_url( $category->term_id );
					
				$categories[$key]->display_type = get_woocommerce_term_meta( $category->term_id, 'display_type', true );
			
			}
		}
		return $categories;
		
	}
	
	public function get_thumbnail_url( $category_id = 0, $size = 'full' ) {
	
		if ( $thumbnail_id = get_woocommerce_term_meta( $category_id, 'thumbnail_id', true ) ) {
			$image_attributes = wp_get_attachment_image_src( $thumbnail_id, $size );
			if( is_array( $image_attributes ) )
				return $image_attributes[0];
		}
	
	}
}

?>