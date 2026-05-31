<?php
/**
 * Footer template, pulled in by get_footer().
 *
 * Closes the .site-container opened in header.php. wp_footer() MUST run before
 * </body> so plugins and core can inject their scripts.
 *
 * @package Lesson05
 */

?>
	</main>

	<footer class="site-footer">
		<p>
			<?php
			printf(
				/* translators: %s: site name. */
				esc_html__( '%s — built with a hand-made classic theme.', 'lesson-05' ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</footer>
</div><!-- .site-container -->
<?php wp_footer(); ?>
</body>
</html>
