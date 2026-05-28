<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( empty( $my_comments ) || ! is_array( $my_comments ) || empty( $settings ) ) {
	return;
}
$prefix       = $is_shortcode ? 'shortcode_' : '';
$prefix_class = $is_shortcode ? 'shortcode-' : '';
global $product;
$return_product = $product;
$grid_class     = '';
$grid_tag_html  = ! empty( $parent_tag_html ) && in_array( $parent_tag_html, [ 'ul', 'ol' ] ) ? 'li' : 'div';
if ( isset( $cols ) ) {
	$grid_class = array(
		$prefix_class . 'wcpr-grid',
		$prefix_class . 'wcpr-masonry-' . $cols . '-col',
		$prefix_class . 'wcpr-masonry-popup-' . $masonry_popup,
	);
	if ( $enable_box_shadow ) {
		$grid_class[] = $prefix_class . 'wcpr-enable-box-shadow';
	}
	if ( ! empty( $loadmore_button ) && in_array( $loadmore_button, [ 'on', '1' ] ) ) {
		$grid_class[] = 'wcpr-grid-loadmore';
	}
}
$countries           = VI_WOOCOMMERCE_PHOTO_REVIEWS_Admin_Import_Ali::get_countries();
$show_review_country = $settings->get_params( 'show_review_country' );
$review_title_enable = $settings->get_params( 'review_title_enable' );
$auto_play_video = $settings->get_params( 'auto_play_video' );
$updated_cmt_meta    = get_option( 'wcpr_comment_meta_updated' );
$is_wpml_active      = is_plugin_active( 'sitepress-multilingual-cms/sitepress.php' );
$user                = wp_get_current_user();
if ( $user ) {
	if ( ! empty( $user->ID ) ) {
		$vote_info = $user->ID;
		if ( $settings->get_params( 'review_edit_enable' ) ) {
			$user_id = $vote_info;
		}
	} else {
		$vote_info = VI_WOOCOMMERCE_PHOTO_REVIEWS_DATA::get_the_user_ip();
	}
} else {
	$vote_info = VI_WOOCOMMERCE_PHOTO_REVIEWS_DATA::get_the_user_ip();
}
$full_image_size    = $settings->get_params( 'photo', 'full_image_size' );
$caption_enable     = $settings->get_params( 'image_caption_enable' );
$product_gallery_enable     = $settings->get_params( 'photo', 'product_gallery_enable' );
$image_title        = $masonry_popup === 'off' ? '' : esc_attr__( 'Click to view full screen', 'woocommerce-photo-reviews' );
$max_content_length = intval( wp_is_mobile() ? ( $settings->get_params( 'photo', 'max_content_length_mobile' ) ?? $settings->get_params( 'photo', 'max_content_length' ) ) : $settings->get_params( 'photo', 'max_content_length' ) );
if ( $grid_class ) {
	//printf( '<%s class="%s" data-wcpr_columns="%s">', $grid_tag_html, esc_attr( trim( implode( ' ', $grid_class ) ) ), esc_attr( $cols ?? '3' ) );
	printf( '<%s class="%s cmr_reviews_list  tile" data-wcpr_columns="%s">', $grid_tag_html, esc_attr( trim( implode( ' ', $grid_class ) ) ), esc_attr( $cols ?? '3' ) ); // CWS edit
}
foreach ( $my_comments as $v ) {
	if ( $v->comment_parent ) {
		continue;
	}
	$comment = $v;
	$product = $is_shortcode ? wc_get_product( $comment->comment_post_ID ) : $product;
	if ( $product ) {
		$product_title    = $product->get_title() . ' photo review';
		$comment_children = $comment->get_children();
		$rating           = intval( get_comment_meta( $comment->comment_ID, 'rating', true ) );
		
		// CWS edit start
		printf( '<div id="%scomment-%s" class="cm_single_review">', $prefix_class, $v->comment_ID, $prefix_class, $prefix_class );
		do_action( 'woocommerce_photo_reviews_' . $prefix . 'masonry_item_top', $comment, $product );
		echo "<div class='cws_date_title_wrapper'>";
		echo "<div class='cm_single_review_zero_selection'></div>"; // CWS edit
			if ( $settings->get_params( 'photo', 'show_review_date' ) ) { ?>
				<div class="wcpr-review-date cm_single_review_first">
					<?php
					$review_date_format = $settings->get_params( 'photo', 'custom_review_date_format' );
					
					if ( ! $review_date_format ) {
						$review_date_format = VI_WOOCOMMERCE_PHOTO_REVIEWS_DATA::get_date_format();
					}
					// comment_date( $review_date_format, $comment );
					?>
					<div class="cm_single_review_date"><?php echo comment_date( "dS M", $comment ); ?></div>
					<div class="cm_single_review_year"><?php echo comment_date( "Y", $comment ); ?></div>					
				</div>
				<?php }
			do_action( 'woocommerce_photo_reviews_' . $prefix . 'masonry_item_before_main_content', $comment, $product );
			
		
			if ( $review_title_enable && ( $review_title = get_comment_meta( $comment->comment_ID, 'wcpr_review_title', true ) ) ) {
				$review_title = VI_WOOCOMMERCE_PHOTO_REVIEWS_Frontend_Frontend::wpml_translate_single_string(
					'viwcpr-reviews-title',
					'viwcpr-title-product-' . $comment->comment_post_ID . '-review-' . $comment->comment_ID,
					$review_title
				);
				echo "<div class='cm_single_review_second'>";
					//printf( '<div class="cm_single_review_title" title="%s">%s</div>', esc_attr( $prefix_class ), esc_attr( $review_title ), esc_html( $review_title ) );?>
					<div class="cm_single_review_title" title="<?php echo esc_attr( $review_title );?>"><?php echo esc_attr( $review_title ); ?><p><?php echo comment_date( "d/m/Y", $comment ); ?></p></div> <!-- CWS edit -->
					<?php echo "<div class='cm_single_review_rating'>";
						if ( $rating > 0 ) {
							echo wc_get_rating_html( $rating );
						}
					echo "</div>";
				echo "</div>";
			}
			echo "</div>";
			echo "<div class='wcpr-review-content cm_single_review_content'>";
				$comment_content = $comment->comment_content;
				echo "<div class='cmr_review_text'>".$comment_content ."</div>";
			echo "</div>";
			
			do_action( 'woocommerce_photo_reviews_' . $prefix . 'masonry_item_after_main_content', $comment, $product );
		
		printf( '</div>' );
		// CWS edit end
	}
	/*Return global $product variable after implementing reviews*/
	$product = $return_product;
}
if ( $grid_class ) {
	if ( ! $is_shortcode ) {
		printf( '<div class="wcpr-grid-overlay wcpr-hidden"></div>' );
	}
	printf( '</%s>', $grid_tag_html );
}
?>
