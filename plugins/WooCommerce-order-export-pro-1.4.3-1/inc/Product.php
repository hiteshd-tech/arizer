<?php

class Product extends BaseEntity{
	
	
	public function __construct(){
		
		$this->id = "Product";
		$this->enabled = true;
		
		
		//load the fields into the array
		$this->fields = array();
        // called only after woocommerce has finished loading
        //add_action( 'woocommerce_init', array( $this, 'load_fields' ) );
		$this->fields = $this->load_fields();
		
		$this->filters = array();
	}
	
	
	/**
	 * populates the array the fields for this entity
	 */
	public function load_fields(){
		
		$fields = array();

		$fields['id'] = array(
			'name' => 'id',
			'placeholder' => __('Product ID', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['sku'] = array(
			'name' => 'sku',
			'placeholder' => __('Product SKU', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['parent_id'] = array(
				'name' => 'parent_id',
				'placeholder' => __('Parent ID', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['parent_sku'] = array(
				'name' => 'parent_sku',
				'placeholder' => __('Parent SKU', JEM_XPRO_DOMAIN)
		
		);
		
		
		$fields['name'] = array(
				'name' => 'name',
				'placeholder' => __('Product Name', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['product_type'] = array(
			'name' => 'product_type',
			'placeholder' => __('Product Type', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['categories'] = array(
			'name' => 'categories',
			'placeholder' => __('Categories', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['tags'] = array(
			'name' => 'tags',
			'placeholder' => __('Tags', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['date_published'] = array(
			'name' => 'date_published',
			'placeholder' => __('Date Published', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['last_modified'] = array(
			'name' => 'last_modified',
			'placeholder' => __('Last Modified', JEM_XPRO_DOMAIN)	
				
		);
		
		$fields['shipping_class'] = array(
				'name' => 'shipping_class',
				'placeholder' => __('Shipping Class', JEM_XPRO_DOMAIN)
		
		);
		$fields['width'] = array(
				'name' => 'width',
				'placeholder' => __('Width', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['length'] = array(
				'name' => 'length',
				'placeholder' => __('Length', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['height'] = array(
				'name' => 'height',
				'placeholder' => __('Height', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['weight'] = array(
				'name' => 'weight',
				'placeholder' => __('Weight', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['managing_stock'] = array(
				'name' => 'managing_stock',
				'placeholder' => __('Managing Stock', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['in_stock'] = array(
				'name' => 'in_stock',
				'placeholder' => __('In Stock', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['qty_in_stock'] = array(
				'name' => 'qty_in_stock',
				'placeholder' => __('Qty In Stock', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['downloadable'] = array(
				'name' => 'downloadable',
				'placeholder' => __('Downloadable', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['download_limit'] = array(
				'name' => 'download_limit',
				'placeholder' => __('Download Limit', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['download_expiry'] = array(
				'name' => 'download_expiry',
				'placeholder' => __('Download Expiry', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['download_type'] = array(
				'name' => 'download_type',
				'placeholder' => __('Download Type', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['tax_status'] = array(
				'name' => 'tax_status',
				'placeholder' => __('Tax Status', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['tax_class'] = array(
				'name' => 'tax_class',
				'placeholder' => __('Tax Class', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['featured'] = array(
				'name' => 'featured',
				'placeholder' => __('Featured Product', JEM_XPRO_DOMAIN)
		
		);

		$fields['price'] = array(
				'name' => 'price',
				'placeholder' => __('Price', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['sale_price'] = array(
				'name' => 'sale_price',
				'placeholder' => __('Sale Price', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['sale_from'] = array(
				'name' => 'sale_from',
				'placeholder' => __('Sale Start Date', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['sale_to'] = array(
				'name' => 'sale_to',
				'placeholder' => __('Sale End Date', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['upsells'] = array(
				'name' => 'upsells',
				'placeholder' => __('Up-sells', JEM_XPRO_DOMAIN)
		
		);
		
		$fields['crosssells'] = array(
				'name' => 'crosssells',
				'placeholder' => __('Cross Sells', JEM_XPRO_DOMAIN)
		
		);
		

		//Add in any global product attributes
		global $woocommrece;
		$atts = wc_get_attribute_taxonomies();
        if ( $atts ){
            foreach ( $atts as $tax ){

                $fields[$tax->attribute_name] = array(
                    'name' =>$tax->attribute_name,
                    'placeholder' => $tax->attribute_label,
                    'type' => 'globalAttribute'
                );
            }
        }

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
		
		
		//****************************
		//Category
		//****************************
		$cats = jemxp_get_all_categories();
		
		$html = '<h4 class="jemex-h3-no-padding-left">Categories</h4>';
		$html .= '<p class="instructions">Please select the categories to filter - leave blank to select ALL categories</p>';
		//Loop thru and create the dropdown
		if(count($cats) >0){
			$html .= '<select id="product-category-select" name="product-category-select[]" class="select2-product" multiple>';
			foreach($cats as $cat){
				if( isset($this->filters['categories']) && in_array($cat['id'], $this->filters['categories'])){
					$html .= '<option value="' . $cat['id'] . '" selected>' . $cat['title'] . '</option>';
						
				} else {
					$html .= '<option value="' . $cat['id'] . '">' . $cat['title'] . '</option>';
						
				}
			}
			
			$html .= '</select>';
		} else {
			$html .= '<p>No Categories were found</p>';
		}
		
		$tags = $this->get_product_tags();
		$html .= '<h4 class="jemex-h3-no-padding-left">Tags</h4>';
		$html .= '<p class="instructions">Please select the tags to filter - leave blank to select ALL categories</p>';
		if(count($tags) > 0){
			
			$html .= '<select id="product-tag-select" name="product-tag-select[]" class="select2-product" multiple>';
			foreach($tags as $tag){
				if( isset($this->filters['tags']) && in_array($tag->term_id, $this->filters['tags'])){
					$html .= '<option value="' . $tag->term_id . '" selected>' . $tag->name . '</option>';
						
				} else {
					$html .= '<option value="' . $tag->term_id . '">' . $tag->name . '</option>';
											
				}
			}
			
			$html .= '</select>';
		} else {
			
		}
		
		//****************************
		//In stock/out of stock
		//****************************
		if(isset($this->filters['stock-status'])){
			switch($this->filters['stock-status']){
				case "both" :
					$bothChecked = " checked";
					$inChecked = "";
					$outChecked = "";
					break;
				case "in" :
					$bothChecked = "";
					$inChecked = " checked";
					$outChecked = "";
					break;
				case "out" :
					$bothChecked = "";
					$inChecked = "";
					$outChecked = " checked";
					break;
			}
		} else {
			$bothChecked = " checked";
			$inChecked = "";
			$outChecked = "";
		}
		
		
		$html .= '<h4 class="jemex-h3-no-padding-left">In Stock/Out of stock</h4>';
		$html .= '<p class="instructions">Please select the stock status to use as a filter</p>';
		$html .= '<div class="jemex-radio"><input type="radio" name="product-status" value="both"' . $bothChecked . '>Both in-stock AND out-of-stock</input></div>';
		$html .= '<div class="jemex-radio"><input type="radio" name="product-status" value="in"' . $inChecked . ' >In-stock ONLY</br></input></div>';
		$html .= '<div class="jemex-radio"><input type="radio" name="product-status" value="out"' . $outChecked .'>Out-stock ONLY<br></input></div>';
		
		
		return $html;
		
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
	
	
		$limit_volume = -1;
		$offset = 0;
		$product_categories = false;
		$product_tags = false;
		$product_status = false;
		$product_type = false;
		$orderby = 'ID';
		$order = 'ASC';

		$post_type = array( 'product', 'product_variation' );
		$args = array(
				'post_type' => $post_type,
				'orderby' => $orderby,
				'order' => $order,
				'offset' => $offset,
				'posts_per_page' => $limit_volume,
				//'post_status' => woo_ce_post_statuses(),
				'fields' => 'ids',
				'suppress_filters' => false, 
				'tax_query' => array()
				
		);	
	
	
		//if we have any categories lets add them to the query
		if(isset($this->filters['categories']) && count($this->filters['categories']) > 0){
			$args['tax_query'][] = array(
					array(
							'taxonomy' => 'product_cat',
							'field' => 'id',
							'terms' => $this->filters['categories']
					)
			);
		}
	
		//if we have any tags lets add them to thq query
		if(isset($this->filters['tags']) && count($this->filters['tags']) >0){
			$args['tax_query'][] = array(
					array(
							'taxonomy' => 'product_tag',
							'field' => 'id',
							'terms' => $this->filters['tags']
					)
			);
		}
	
		//If we have any meta let's put them in an array
		if($this->meta != ""){
			$this->meta_array = explode("\n", $this->meta);
			//remove any empty lines
			$this->meta_array = array_map('trim', $this->meta_array);
			$this->meta_array = array_filter($this->meta_array);

		} else {
			$this->meta_array = array();
		}
		
		//If we have any custom attributes let's put them in an array
		if($this->custom != ""){
			$this->custom_array = explode("\n", $this->custom);
			$this->custom_array = array_map('trim', $this->custom_array);
			$this->custom_array = array_filter($this->custom_array);
		} else {
			$this->custom_array = array();
		}
		
		
		$ids = new WP_Query($args);
		
		//Array to hold products
		$products = array();
		
		//we now have an array of ids, so lets get the product for each id
		if($ids->posts){
			
			//sometimes there are products without parents, if so we ignore thjem
			foreach($ids->posts as $product_id){
				$pdct = get_post($product_id);
				
				if( $pdct->post_type == 'product_variation' ){
					//parent?
					if( $pdct->post_parent ) {
						if( get_post( $pdct->post_parent ) ) {
							//add it to our array!
							$products[] = $product_id;
							continue;
						} else {
							continue;
						}
					}
					
					
					//add it to the array 
					$products[] = $product_id;
					continue;
				} else {
					//simple product
					$products[] = $product_id;
				}
				
			}
			
		}
	
		//do we have any products?
		if( count($products) > 0 ){
	
			$data = array();
	
			//OK lets create the header row
			$data = $this->create_header_row();
			fputcsv( $file, $data, $this->settings['delimiter']  );
	
				
			foreach($products as $product_id){
	
				//ok processing each product
	
				$pdct = new WC_Product($product_id);
	
				
				//check the STATUS filter - if set to both we always include it
				if($this->filters['stock-status'] == 'in'){
					if(! $pdct->is_in_stock()){
						continue;
					}
				} elseif ($this->filters['stock-status'] == 'out'){
					if( $pdct->is_in_stock()){
						continue;
					}
						
				}


				//Lets grab any meta if applicable
				$meta_results = array();

				//get all post meta at once
				$m = get_post_meta($product_id);

				//Check each meta field against the meta data
				foreach($this->meta_array as $meta){
					//$meta_results[] = maybe_unserialize( get_post_meta( $product_id, $meta, true ) );

					//see if it exists
					if( isset( $m[$meta] ) ) {
						$meta_results[] = maybe_unserialize($m[$meta][0]);
					} else {
						$meta_results[] = "";

					}
				}
				
				
				//And also any custom  attributes

                $r = maybe_unserialize( get_post_meta( $product_id, '_product_attributes', true ) );
//				if (isset($m['_product_attributes'])) {
//					$r = $m['_product_attributes'];
//				} else {
//					$r = array();
//				}

				foreach($this->custom_array as $custom){
					$val = "";
					if ( ! empty( $r ) ) {
						$attribute_keys  = array_keys( $r );
						$attribute_total = sizeof( $attribute_keys );
					
						//see if we have a match
						for ( $i = 0; $i < $attribute_total; $i ++ ) {
							$attribute = $r[ $attribute_keys[ $i ] ];
							
							if($attribute_keys[$i] == $custom){
								$val = $attribute['value'];
							}
							
						}
					}
					
					//save it - we use meta just to keep it simple
					$meta_results[] = $val;
								
				}
				
				
				//ok create the row for this products
				$data = $this->extract_fields($pdct, $meta_results, $m);

				//OK $data has all the fields, now output them to the csv file

				fputcsv( $file, $data, $this->settings['delimiter']  );
				
	
			}
		} else {
			//we don't have any products!!!
			return false;
		}
	}

    /**
     * Extracts the relevant product fields and adds them to the array
     * this is where the hard work of getting the data out occurs
     * Additionally do any formatting here....
     * @param $p - product data
     * @param $meta_results - custom meta fields
     * @param $attributes - global product attribute meta data
     * @return array
     */
	private function extract_fields( $p, $meta_results, $attributes ){
	
		$data = array ();
	
		// Go thru each field
		foreach ( $this->fieldsToExport as $name => $field ) {
				
			switch ($name) {

				case 'id' :
					array_push ( $data, $p->id );
					break;
				
				case 'sku' :
					array_push( $data, $p->get_sku() );
					break;
				
				case 'parent_id' :
					$parent = $p->get_parent();
					if($parent == 0){
						$parent ='';
					}
					array_push ( $data, $parent );
					break;
	
				case 'parent_sku' :
					$parent = $p->get_parent();
					
					//if we have a parent, get the sku
					if(!empty($parent)){
						$temp = new WC_Product($parent);
							
						array_push ( $data, $temp->get_sku() );
						
					} else {
						//no parent so blank
						array_push ( $data, '' );
						
					}
					break;
	
				case 'name' :
					array_push ( $data, $p->get_title() );
					break;
	
				case 'product_type' :
					//Woo's product type is always null - bug somewhere
					//array_push ( $data, $p->product_type );
					$temp = wc_get_product($p->id);
					array_push ( $data, $temp->product_type );

					//save it back as it is used in the atrribute processing later
					$p->product_type =  $temp->product_type;
					break;
	
				case 'categories' :
					$temp = get_the_terms($p->id, 'product_cat');
					if(gettype($temp) == "array"){
						$tagList = "";
						$delim = "";
						foreach($temp as $tag){
							$tagList .= $delim . $tag->name;
							$delim = " | ";
						}
						
						$temp = $tagList;
						
					} else {
						$temp = "";
						
					}
					array_push ( $data, $temp );
					break;
						
				case 'tags' :
					$temp = get_the_terms($p->id, 'product_tag');
					if(gettype($temp) == "array"){
						$tagList = "";
						$delim = "";
						foreach($temp as $tag){
							$tagList .= $delim . $tag->name;
							$delim = " | ";
						}
						
						$temp = $tagList;
						
					} else {
						$temp = "";
						
					}
					array_push ( $data, $temp );
					break;
	
				case 'date_published' :
					array_push ( $data, $p->post->post_date );
					break;
						
				case 'last_modified' :
					array_push ( $data, $p->post->post_modified );
					break;
																
				case 'shipping_class' :
					array_push ( $data, $p->get_shipping_class() );
					break;
						
				case 'width' :
					array_push ( $data, $p->width );
					break;
						
				case 'length' :
					array_push ( $data, $p->length );
					break;
	
				case 'height' :
					array_push ( $data, $p->height );
					break;

				case 'weight' :
					array_push ( $data, $p->get_weight() );
					break;
					
							
				case 'managing_stock':
					array_push ( $data, $p->managing_stock() ? "YES" : "NO" );
					break;
	
				case 'in_stock':
					array_push ( $data, $p->is_in_stock() ? "YES" : "NO" );
					break;

				case 'qty_in_stock':
					if($p->managing_stock()){
						
						array_push ( $data, $p->stock );
					} else {
						
						array_push ( $data, '' );
					}
					break;
					
							
				case 'downloadable' :
					array_push ( $data, $p->is_downloadable() ?  'YES' : 'NO');
					break;
	
				case 'download_limit' :
					array_push ( $data,get_post_meta( $p->id, '_download_limit', true ) );
					break;
				
				case 'download_expiry' :
					array_push ( $data, get_post_meta( $p->id, '_download_expiry', true ));
					break;
				
				case 'download_type' :
					array_push ( $data, get_post_meta( $p->id, '_download_type', true ));
					break;
						
								
				case 'tax_status' :
					array_push ( $data, $p->get_tax_status() );
					break;
	
				case 'tax_class' :
					array_push ( $data, $p->get_tax_class() );
					break;
							
				case 'featured' :
					array_push ( $data, $p->is_featured() ?  'YES' : 'NO' );
					break;

				case 'price' :
					$price = $p->get_regular_price();
					
					//no price check if there is one in the basic function - woo is funky
					if($price==''){
						$price = $p->get_price();
					}
					array_push ( $data, $price );
					break;
						
						
				case 'sale_price' :
					array_push ( $data, $p->get_sale_price() );
					break;
	
				case 'sale_from' :
					$from =  ( $date = get_post_meta( $p->id, '_sale_price_dates_from', true ) ) ? date_i18n(  $this->settings['date_format'] , $date ) : '';
					array_push ( $data, $from );
					break;
	
				case 'sale_to' :
					$to =  ( $date = get_post_meta( $p->id, '_sale_price_dates_to', true ) ) ? date_i18n(  $this->settings['date_format'] , $date ) : '';
					array_push ( $data, $to );
					break;

				case 'upsells' :
					$ids = get_post_meta( $p->id, '_upsell_ids', true );
					if(gettype($ids) == "array"){
						$temp = "";
						$delim = "";
						foreach($ids as $id){
							$temp .= $delim . $id;
							$delim = " | ";
						}
					
					
					} else {
						$temp = "";
					
					}
					
					array_push ( $data, $temp );
					break;

				case 'crosssells' :
					$ids = get_post_meta( $p->id, '_crosssell_ids', true );
					if(gettype($ids) == "array"){
						$temp = "";
						$delim = "";
						foreach($ids as $id){
							$temp .= $delim . $id;
							$delim = " | ";
						}
					
					
					} else {
						$temp = "";
					
					}
					
					array_push ( $data, $temp );
					break;
				
				default:
					//so it's not one of the standard fields, it means it's a global attribute
					//lets search them - call woo function

					//ok this is messy - woo keeps things in different places
					//depending on the product type and attribute type
					$res = "";

					switch($p->product_type){
						case 'simple':
							$res = $p->get_attribute($name);
							break;

						case 'variation':
							//held in the meta prefixed attribute_pa_

							if(isset( $attributes['attribute_pa_' . $name])){
								$res = $attributes['attribute_pa_' . $name][0];
							}
							break;

						case 'variable':
							$res = $p->get_attribute($name);
							break;
					}


					array_push($data, $res);


					break;

							
			}
		}
		
		//now add on the meta results onto our data row
		foreach ($meta_results as $meta){
			array_push ( $data, $meta );
				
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
	
}

?>