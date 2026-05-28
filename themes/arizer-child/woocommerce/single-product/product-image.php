<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
    return;
} 
global $product;

// $product = wc_get_product($product->get_ID());
// $variations = $product->get_available_variations();
// $variations_id = wp_list_pluck( $variations, 'variation_id' );
// $var_data = [];



//$main_section_val 	= get_post_meta($product->get_ID(), '_enable_product_main_section');
$main_section_val = get_post_meta($product->get_ID(), '_enable_product_main_section', true);
//echo "<pre>"; print_r($main_section_val);

//if($main_section_val[0] == 'yes' && is_single()) {
if($main_section_val === 'yes' && is_single()) {
	if ( $product->is_type( 'variable' ) ) {
		$variations = $product->get_available_variations();
		foreach ($variations as $variation) {
			$img_folder_path 	= get_post_meta( $variation[ 'variation_id' ], '_360_img_folder_path', true );
			$start_image_name 	= get_post_meta( $variation[ 'variation_id' ], '_360_start_image_name', true );
			$_new_arrival_img 	= get_post_meta( $variation[ 'variation_id' ], '_new_arrival_img', true );
		}
	}
}

$product_video_url 	= get_post_meta($product->get_ID(), '_product_video_url', true); 
$img_folder_path 	= get_post_meta($product->get_ID(), '_360_img_folder_path', true); 
$model_header_icon 	= get_post_meta($product->get_ID(), '_model_header_icon', true); 

if($img_folder_path){
	$folrder_name 		= substr($img_folder_path, strrpos($img_folder_path, '/') + 1);
	$file_path 			=  get_stylesheet_directory().'/images/'.$folrder_name.'/';
	$start_image_name 	= get_post_meta($product->get_ID(), '_360_start_image_name'); 
	$start_image_ext 	= pathinfo($start_image_name, PATHINFO_EXTENSION);

	$countFile = 0;
	$totalFiles = glob($file_path . "*.$start_image_ext");
	if ($totalFiles){
		if($product->get_ID() != 20230190){
			$countFile = count($totalFiles);
		} else {
			$countFile = 90;
		}
	}
}
	//echo "countFile".$countFile;
$_new_arrival_img = get_post_meta($product->get_ID(), '_new_arrival_img');
$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
    'woocommerce_single_product_image_gallery_classes',
    array(
        'woocommerce-product-gallery',
        'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
        'woocommerce-product-gallery--columns-' . absint( $columns ),
        'images',
    )
);
?>
<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">
    <figure class="woocommerce-product-gallery__wrapper">
        <?php
        if ( $post_thumbnail_id ) {
            $html = wc_get_gallery_image_html( $post_thumbnail_id, true );
        } else {
            $html  = '<div class="woocommerce-product-gallery__image--placeholder">';
            $html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ), esc_html__( 'Awaiting product image', 'woocommerce' ) );
            $html .= '</div>';
        }

        echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

        do_action( 'woocommerce_product_thumbnails' );
        ?>
    </figure>
	<?php //if($product->get_id() == 20216947){ 
	//if($main_section_val[0] == 'yes' && is_single() ){
	if($main_section_val === 'yes' && is_single()) {
		if ($product->is_type( 'variable' ) ) { ?>
		<div class="infoplus" style="display:none;">
			<?php foreach ($variations as $variation) {
				$_360_total_image = get_post_meta( $variation[ 'variation_id' ], '_360_total_image', true );
				$img_folder_path = get_post_meta( $variation[ 'variation_id' ], wp_kses_post('_360_img_folder_path'), true );
				$start_image_name = get_post_meta( $variation[ 'variation_id' ], wp_kses_post('_360_start_image_name'), true ); 
				?>
					<div id="cloudimage-360" class="cloudimage-360 img_rotate_variation_item <?php echo $variation[ 'variation_id' ]; ?>" draggable="true" data-folder="<?php echo $img_folder_path.'/';?>" data-filename-x="<?php echo $start_image_name;?>" data-amount-x="<?php echo $_360_total_image;?>" data-autoplay="" data-speed="200" data-ratio="1" data-disable-drag="true" style="display:none;"></div>
				<?php 
			} ?>
		</div>
		<?php } elseif($product->is_type( 'bundle' )){
			$terms = get_the_terms($product->get_ID(), 'product_cat');
			$cat_id = $terms[0]->slug;
			//if($cat_id!='bundles'){
				$bundled_items = $product->get_bundled_items();
				//echo "<pre>";print_R($bundled_items);
				if ( ! empty( $bundled_items ) ) { ?>
					<div class="infoplus" style="display:none;">
					<?php foreach ( $bundled_items as $bundled_item ) {
						$bundle_id = $bundled_item->product_id;
						$bundle_product = wc_get_product( $bundle_id );
						
						if ($bundle_product->is_type( 'variable' ) ) { 
							$bundle_variations = $bundle_product->get_available_variations();
							
							// initialize arrays
							$_360_total_images = [];
							$img_folder_paths  = [];
							$start_image_names = [];

							/*foreach ($bundle_variations as $bundl_variation) {
								$_360_total_image[] = get_post_meta( $bundl_variation[ 'variation_id' ], '_360_total_image', true );
								$img_folder_path[] = get_post_meta( $bundl_variation[ 'variation_id' ], wp_kses_post('_360_img_folder_path'), true );
								$start_image_name[] = get_post_meta( $bundl_variation[ 'variation_id' ], wp_kses_post('_360_start_image_name'), true ); 

								$_360_total_image1 = get_post_meta( $bundl_variation[ 'variation_id' ], '_360_total_image', true );
								$img_folder_path1 = get_post_meta( $bundl_variation[ 'variation_id' ], wp_kses_post('_360_img_folder_path'), true );
								$start_image_name1 = get_post_meta( $bundl_variation[ 'variation_id' ], wp_kses_post('_360_start_image_name'), true ); 
								?>
									<div id="cloudimage-360" class="cloudimage-360 img_rotate_variation_item <?php echo $bundl_variation[ 'variation_id' ]; ?>" draggable="true" data-folder="<?php echo $img_folder_path1.'/';?>" data-filename-x="<?php echo $start_image_name1;?>" data-amount-x="<?php echo $_360_total_image1;?>" data-autoplay="" data-speed="200" data-ratio="1" data-disable-drag="true" style="display:none;"></div>
							<?php } */
							foreach ( $bundle_variations as $bundl_variation ) {
								$_360_total_images[] = get_post_meta( $bundl_variation['variation_id'], '_360_total_image', true );
								$img_folder_paths[]  = get_post_meta( $bundl_variation['variation_id'], '_360_img_folder_path', true );
								$start_image_names[] = get_post_meta( $bundl_variation['variation_id'], '_360_start_image_name', true );

								$_360_total_image1 = get_post_meta( $bundl_variation['variation_id'], '_360_total_image', true );
								$img_folder_path1  = get_post_meta( $bundl_variation['variation_id'], '_360_img_folder_path', true );
								$start_image_name1 = get_post_meta( $bundl_variation['variation_id'], '_360_start_image_name', true );

								?>
								<div id="cloudimage-360"
									class="cloudimage-360 img_rotate_variation_item <?php echo $bundl_variation['variation_id']; ?>"
									draggable="true"
									data-folder="<?php echo esc_url( $img_folder_path1 ) . '/'; ?>"
									data-filename-x="<?php echo esc_attr( $start_image_name1 ); ?>"
									data-amount-x="<?php echo esc_attr( $_360_total_image1 ); ?>"
									data-autoplay=""
									data-speed="200"
									data-ratio="1"
									data-disable-drag="true"
									style="display:none;"></div>
								<?php
							}
						}
					} ?>
					</div>
				<?php }
			//}
		} else {
			if($img_folder_path && $start_image_name){?>
			<div class="infoplus" style="display:none;">
				<!--<div id="cloudimage-360" class="cloudimage-360" draggable="true" data-folder="<?php echo $img_folder_path.'/';?>" data-filename-x="<?php echo $start_image_name;?>" data-amount-x="<?php echo $_360_total_image;?>" data-autoplay="" data-speed="200" data-ratio="1" data-disable-drag="true"></div>-->
				<div id="cloudimage-360" class="cloudimage-360" draggable="true" data-folder="<?php echo $img_folder_path.'/';?>" data-filename-x="<?php echo $start_image_name;?>" data-amount-x="<?php echo $_360_total_image;?>" data-autoplay="" data-speed="200" data-ratio="1" data-disable-drag="true" data-spin-reverse="true"          
		  data-autoplay-reverse="true"      
		  data-drag-reverse="true"          
		  data-control-reverse="true" ></div>
			</div>
		<?php }

		}

		if($product_video_url){?>
		<div class="single_video" style="display:none; align-items: center;">
			<?php $oembed_endpoint = 'http://vimeo.com/api/oembed';
			// Grab the video url from the url, or use default
			$video_url = $product_video_url;

			// Create the URLs
			$json_url = $oembed_endpoint . '.json?url=' . rawurlencode($video_url) . '&width=640';
			$xml_url = $oembed_endpoint . '.xml?url=' . rawurlencode($video_url) . '&width=640';

			// Curl helper function
			function curl_get($url) {
				$curl = curl_init($url);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl, CURLOPT_TIMEOUT, 30);
				curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
				$return = curl_exec($curl);
				curl_close($curl);
				return $return;
			}

			// Load in the oEmbed XML
			$oembed = simplexml_load_string(curl_get($xml_url)); 
			
			//the_field('product_video');?>
			<?php echo html_entity_decode($oembed->html) ?>
		</div>
		<?php }
		if ($product->is_type( 'variable' ) ) {
			echo '<div class="last_gallery whats_included_variation_item" style="display:none">';
			foreach ($variations as $variation) {
				$_new_arrival_img = get_post_meta( $variation[ 'variation_id' ], '_new_arrival_img', true );
				echo '<img class="'.$variation[ 'variation_id' ].'" data-attr="'.$variation[ 'variation_id' ].'" src="'.$_new_arrival_img.'" style="display:none;">';
			}
			echo '</div>';
		 }
		// elseif($product->is_type( 'bundle' ) ) { 
		// 	echo '<div class="last_gallery whats_included_variation_item" style="display:none">';
		// 	$bundled_items = $product->get_bundled_items();
        //     if ( ! empty( $bundled_items ) ) {
		// 		foreach ( $bundled_items as $bundled_item ) {
		// 			$bundle_id = $bundled_item->product_id;
		// 			//echo "bundle_id".$bundle_id;
		// 			$bundle_product = wc_get_product( $bundle_id );
		// 			if($bundle_product->is_type( 'variable' ))  {
		// 				$variations = $bundle_product->get_available_variations();
		// 				foreach ($variations as $variation) {
		// 					$_new_arrival_img = get_post_meta( $variation[ 'variation_id' ], '_new_arrival_img', true );
		// 					echo '<img class="'.$bundle_id ." ".$variation[ 'variation_id' ].' bundle_img" data-attr="'.$variation[ 'variation_id' ].'" src="'.$_new_arrival_img.'" style="display:none;">';
		// 				}
		// 			}else{
		// 				$_new_arrival_img = get_post_meta( $bundle_id, '_simple_new_arrival_img', true );
		// 				echo '<img class="'.$bundle_id.' bundle_img" data-attr="'.$bundle_id.'" src="'.$_new_arrival_img.'" style="display:none;">';
		// 			} 
		// 		}
		// 	}
		// 	echo '</div>';
		// }
		elseif($product->is_type( 'bundle' ) ) { 
			
			echo '<div class="last_gallery whats_included_variation_item" style="display:none">';
			$bundled_items = $product->get_bundled_items();
			//echo "<pre>";print_r($bundled_items);
            if ( !empty( $bundled_items ) ) {
				foreach ( $bundled_items as $bundled_item ) {
					$bundle_id = $bundled_item->product_id;
					//echo "bundle_id".$bundle_id;
					$bundle_product = wc_get_product( $bundle_id );
					if($bundle_product->is_type( 'variable' ))  {
						$variations = $bundle_product->get_available_variations();
						foreach ($variations as $variation) {
							$_new_arrival_img[] = get_post_meta( $variation[ 'variation_id' ], '_new_arrival_img', true );
							$_new_arrival_img1 = get_post_meta( $variation[ 'variation_id' ], '_new_arrival_img', true );
							echo '<img class="'.$bundle_id ." ".$variation[ 'variation_id' ].' bundle_img" data-attr="'.$variation[ 'variation_id' ].'" src="'.$_new_arrival_img1.'" style="display:none;">';
						}
					}else{
						$_new_arrival_img = get_post_meta( $bundle_id, '_simple_new_arrival_img', true );
						echo '<img class="'.$bundle_id.' bundle_img" data-attr="'.$bundle_id.'" src="'.$_new_arrival_img.'" style="display:none;">';
					} 
				}
			}
			echo '</div>';
		}
		
		else {
			if($_new_arrival_img){ ?>
				<div class="last_gallery" style="display:none">
					<img src="<?php echo $_new_arrival_img;?>" >
				</div>
			<?php }
		}
	}
	 ?>
    <div class="infoplus_main">
		<?php //if($main_section_val[0] == 'yes' && is_single()){
		if($main_section_val === 'yes' && is_single()) {?>
			<div class="checksingle_gallery">
				<ul>
					<?php $model_header_icn = $model_header_icon;
					if($model_header_icn){
						$icon = $model_header_icn;
					} else {
						$icon = esc_url(get_stylesheet_directory_uri()).'/images/product-tab/airmax.svg';
						//$icon = "https://www.arizer.me/wp-content/uploads/2023/03/airmax.svg";
					}?>
					<?php if(!empty($model_header_icn)) : ?>
					<!-- <li class="gallery_img"><a href="javascript:void(0);"><img src="<?php echo $icon;?>"></a></li> -->
					<li class="gallery_img"><a href="javascript:void(0);"><img src="<?php echo $model_header_icn;?>"></a></li>
					<?php endif; ?>
					<?php /*echo "img_folder_path".$img_folder_path[0];
						echo "<br> start_image_name".$start_image_name[0];*/
					if($img_folder_path && $start_image_name){ 
					$icon = esc_url(get_stylesheet_directory_uri()).'/images/product-tab/3d-new.svg';?>
					<li class="360_img"><a href="javascript:void(0);"><img src="<?php echo $icon;?>"></a></li>
					<?php } if($product_video_url){
					$icon = esc_url(get_stylesheet_directory_uri()).'/images/product-tab/vide-new.svg';?>
					<li class="video_gallery"><a href="javascript:void(0);"><img src="<?php echo $icon;?>"></a></li>
					<?php } if($_new_arrival_img){
					$icon = esc_url(get_stylesheet_directory_uri()).'/images/product-tab/list.svg';?>
					<li class="other_img"><a href="javascript:void(0);"><img src="<?php echo $icon;?>"></a></li>
					<?php } ?>
				</ul>
			</div>
			<?php } 
		$btntitle = get_post_meta($product->get_ID(), '_accessories_btn_title', true); 
		$btnurl = get_post_meta($product->get_ID(), '_accessories_btn_url', true);
		
		if( $btntitle || $btnurl !== ''){
		?>
		<div class="accessoriesbtn-single-pro"><a href="<?php echo $btnurl ?>"><?php echo $btntitle; ?></a></div>
		<?php } ?>
    </div>
</div>
<?php 
	global $product;
	$variable_class = "";
	//if(is_product() && $main_section_val[0] == 'yes') {
	if($main_section_val === 'yes' && is_single()) {
		if ($product->get_type() == "variable") {
			$variable_class = 'on-clear-selection';
		}
		$product_desc = wp_kses_post($product->get_short_description());
		echo "<div class='woocommerce-product-description woocommerce-variation-description woocommerce-product-description-mobile $variable_class'>".$product_desc."</div>";
	}
	?>
