<?php
add_shortcode('aromatherapy_posts', 'aromatherapy_posts_callback');
function aromatherapy_posts_callback(){
    ob_start();
    $args = array(
        'post_type'        => 'aromatherapy-post',
        'posts_per_page'   => -1,
    );
    $query = new WP_Query($args);
        
    if ($query->have_posts()) {
        ?>
        <div class="aromatherapy-main owl-carousel">
            <?php
            while ($query->have_posts()) {
                $query->the_post();
                $product_id = get_post_meta(get_the_ID(), 'botanicals_dropdown', true); // get botanicals product id
                ?>
                <div class="aromatherapy-wrp">
                    <?php
                    if (has_post_thumbnail()) {
                        ?>
                        <div class="aromatherapy-img">
                            <?php
                                $image = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'full');
                            ?>
                            <img src="<?php echo $image[0] ?>" width="<?php echo $image[1] ?>" height="<?php echo $image[2] ?>">
                        </div>
                    <?php } ?>
                    <div class="aroma-desc">
                        <div class="title"><?php echo get_the_title() ?></div>
                        <div class="excerpt"><?php echo get_the_excerpt() ?></div>
                        <div class="content"><?php echo get_the_content() ?></div>
                        <div class="buy-now-btn"><a href="<?php echo esc_url(home_url( '/' ));?>botanicals/#product-<?php echo $product_id; ?>" target="_blank"  class="btn buy-now-btn-link">Buy Now</a></div>
                    </div>
                </div>
            <?php } // end while ?>
        </div>
    <?php } // end if
    wp_reset_postdata();
    return ob_get_clean();
}
