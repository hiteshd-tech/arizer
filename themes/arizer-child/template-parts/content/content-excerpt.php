<?php
/**
 * Template part for displaying post archives and search results
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Nineteen
 * @since 1.0.0
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="elementor-post__card">
	<?php twentynineteen_post_thumbnail(); ?>
	<?php //twentynineteen_entry_footer(); ?>
	<div class="elementor-post__meta-data">
		<span class="elementor-post-author"><?php echo get_the_author();?></span>
		<span class="elementor-post-date"><?php echo get_the_date();?></span>
	</div>
	<div class="elementor-post__text">
	<?php
		if ( is_sticky() && is_home() && ! is_paged() ) {
			printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'twentynineteen' ) );
		}
		the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
		?>
		<div class="elementor-post__excerpt"><?php the_excerpt(); ?></div>
		<div class="elementor-post__read-more-wrapper">
			<a class="elementor-post__read-more" href="<?php echo esc_url( get_permalink() );?>">Read More »</a>
		</div>
	</div>
	<?php /*<header class="entry-header 556677">
		<?php
		if ( is_sticky() && is_home() && ! is_paged() ) {
			printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'twentynineteen' ) );
		}
		the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
		?>
	</header><!-- .entry-header -->

	<?php twentynineteen_post_thumbnail(); ?>

	<div class="entry-content">
		<?php the_excerpt(); ?>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
		<?php twentynineteen_entry_footer(); ?>
	</footer><!-- .entry-footer --> <?php */ ?>
</div>
</article><!-- #post-<?php the_ID(); ?> -->
