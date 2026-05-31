<?php
/**
 * Main template demonstrating conditional tags inside The Loop.
 *
 * Conditional tags (is_home, is_singular, is_search...) let one template branch
 * its markup by context, the same way a Magento layout handle or a Blade
 * @if changes the rendered view.
 *
 * @package Lesson06
 */

get_header();
?>

<header class="page-header">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<h1 class="page-title"><?php single_post_title(); ?></h1>
	<?php elseif ( is_search() ) : ?>
		<h1 class="page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for: %s', 'lesson-06' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	<?php else : ?>
		<h1 class="page-title"><?php bloginfo( 'name' ); ?></h1>
	<?php endif; ?>
</header>

<?php if ( have_posts() ) : ?>

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'hentry' ); ?>>
			<h2 class="entry-title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>

			<?php if ( is_singular() ) : ?>
				<div class="entry-content"><?php the_content(); ?></div>
			<?php else : ?>
				<div class="entry-summary"><?php the_excerpt(); ?></div>
			<?php endif; ?>
		</article>
		<?php
	endwhile;

	the_posts_pagination();

else :
	?>
	<p><?php esc_html_e( 'Nothing found.', 'lesson-06' ); ?></p>
	<?php
endif;

get_footer();
