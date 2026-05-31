<?php
/**
 * 404 (not found) template.
 *
 * Served whenever the request does not resolve to any post — the highest-priority
 * "error route" in the template hierarchy. There is no Loop to run here.
 *
 * @package Lesson05
 */

get_header();
?>

<article class="hentry error-404 not-found">
	<h1 class="entry-title"><?php esc_html_e( 'Page not found', 'lesson-05' ); ?></h1>
	<div class="entry-content">
		<p><?php esc_html_e( 'The page you requested does not exist. Try a search instead.', 'lesson-05' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</article>

<?php
get_footer();
