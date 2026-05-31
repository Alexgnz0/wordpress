<?php
/**
 * Single post template.
 *
 * Hit when viewing one post of type "post". More specific than singular.php and
 * index.php, so WordPress prefers it. The Loop here runs exactly once.
 *
 * @package Lesson05
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'hentry' ); ?>>
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<p class="entry-meta">
			<?php
			printf(
				/* translators: 1: publish date, 2: author name. */
				esc_html__( 'Published %1$s by %2$s', 'lesson-05' ),
				esc_html( get_the_date() ),
				esc_html( get_the_author() )
			);
			?>
		</p>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-thumbnail"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
