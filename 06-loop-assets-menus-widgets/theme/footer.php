<?php
/**
 * Footer template, pulled in by get_footer().
 *
 * Pulls in the sidebar, closes the columns wrapper and runs wp_footer() so the
 * enqueued footer scripts are printed.
 *
 * @package Lesson06
 */

?>
		</main><!-- .site-content -->

		<?php get_sidebar(); ?>
	</div><!-- .site-columns -->

	<footer class="site-footer">
		<p>
			<?php
			printf(
				/* translators: %s: site name. */
				esc_html__( '%s — Loop, assets, menus & widgets.', 'lesson-06' ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</footer>
</div><!-- .site-container -->
<?php wp_footer(); ?>
</body>
</html>
