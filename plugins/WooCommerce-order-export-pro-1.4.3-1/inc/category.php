<?php
/**
 * This handles all of our category functionality
 * 
 */



function jemxp_get_all_categories(){
	


	$taxonomy     = 'product_cat';
	$orderby      = 'name';
	$show_count   = 0;      // 1 for yes, 0 for no
	$pad_counts   = 0;      // 1 for yes, 0 for no
	$hierarchical = 1;      // 1 for yes, 0 for no
	$title        = '';
	$empty        = 0;
	
	$args = array(
			'taxonomy'     => $taxonomy,
			'orderby'      => $orderby,
			'show_count'   => $show_count,
			'pad_counts'   => $pad_counts,
			'hierarchical' => $hierarchical,
			'title_li'     => $title,
			'hide_empty'   => $empty
	);

	$all_categories = null;
	
	$all_categories = get_categories( $args );
	
	$catArray = array();
	
	foreach ($all_categories as $cat) {

		if($cat->category_parent == 0) {
			$catArray = jemxp_get_category_children($catArray, $cat, '');		
	    }       
	}

	return $catArray;
}

//iterative function that gets the children for a given category.
//It will add the category to the array and return it
//It will call itself...
function jemxp_get_category_children($catArray, $category, $parentName){
	
	//first add the category to the array...
	
	$tmpArray = array();
	$tmpArray['title'] = $parentName . $category->name;
	$tmpArray['id'] = $category->term_id;

	$catArray[] = $tmpArray;
	
	//add the extra -> on the name
	//$category->name .= '->';

	$args2 = array(
			'taxonomy'     => 'product_cat',
			'child_of'     => 0,
			'parent'       => $category->term_id,
			'orderby'      => 'name',
			'show_count'   => 0,
			'pad_counts'   => 0,
			'hierarchical' => 1,
			'title_li'     => '',
			'hide_empty'   => 0
	);

	//get the sub categories for this category
	$sub_cats = get_categories( $args2 );

	if($sub_cats) {
		foreach($sub_cats as $sub_category) {
			//now iterative call for each sub-cat
			
			$newParent = $parentName . $category->name . '-->' ;
			$catArray = jemxp_get_category_children($catArray, $sub_category, $newParent);
		}
	}

	return $catArray;


}

/**
 * @return array - all products
 */
function jemexp_get_all_products(){

	$args = array(
		'post_type'     => Array('product', 'product_variation'),
		'orderby'      => 'name',
		'posts_per_page' => -1
	);


	$pdctArray = get_posts($args);
	return $pdctArray;

}
