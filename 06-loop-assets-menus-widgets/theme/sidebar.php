<?php
/**
 * Sidebar template, pulled in by get_sidebar().
 *
 * Renders the 'sidebar-main' widget area only if it actually has widgets, so an
 * empty sidebar leaves no stray markup. dynamic_sidebar() returns false when the
 * area is empty.
 *
 * @package Lesson06
 */

if ( ! is_active_sidebar( 'sidebar-main' ) ) {
	return;
}
?>
<aside class="site-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'lesson-06' ); ?>">
	<?php dynamic_sidebar( 'sidebar-main' ); ?>
</aside>
