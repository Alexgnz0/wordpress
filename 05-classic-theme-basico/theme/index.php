<?php
/**
 * Main template — the mandatory fallback of the template hierarchy.
 *
 * index.php is the only required template file in a classic theme. If a more
 * specific template (single.php, page.php, archive.php, 404.php...) does not
 * exist, WordPress falls back here. Think of it as the catch-all route.
 *
 * @package Lesson05
 */

get_header();
?>

<?php if ( have_posts() ) : ?>

	<?php
	// The Loop: iterate the current query's posts (like a foreach over a collection).
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'hentry' ); ?>>
			<h2 class="entry-title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<p class="entry-meta">
				<?php echo esc_html( get_the_date() ); ?>
			</p>
			<div class="entry-summary">
				<?php the_excerpt(); ?>
			</div>
		</article>
		<?php
	endwhile;

	the_posts_pagination();

else :
	?>
	<p><?php esc_html_e( 'Nothing found.', 'lesson-05' ); ?></p>
	<?php
endif;

get_footer();
