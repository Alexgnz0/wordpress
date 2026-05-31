<?php
/**
 * Page template.
 *
 * Hit when viewing a post of type "page". Pages are not dated content, so we
 * drop the entry-meta line that single.php shows.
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
