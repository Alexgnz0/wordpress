<?php
/**
 * Server-side render for the lesson-10/latest-books dynamic block.
 *
 * WordPress invokes this file on every request with the following in scope.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner block content (unused here).
 * @var WP_Block $block      Block instance.
 *
 * @package Lesson10
 */

$number    = isset( $attributes['numberOfBooks'] ) ? (int) $attributes['numberOfBooks'] : 3;
$show_date = ! empty( $attributes['showDate'] );

$query = new WP_Query(
	array(
		'post_type'           => 'book',
		'posts_per_page'      => $number,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $query->have_posts() ) {
	printf(
		'<p %1$s>%2$s</p>',
		wp_kses_data( get_block_wrapper_attributes() ),
		esc_html__( 'No books found yet.', 'lesson-10' )
	);

	return;
}
?>
<ul <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		?>
		<li>
			<a href="<?php echo esc_url( get_permalink() ); ?>">
				<?php echo esc_html( get_the_title() ); ?>
			</a>
			<?php if ( $show_date ) : ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
			<?php endif; ?>
		</li>
		<?php
	endwhile;
	?>
</ul>
<?php
wp_reset_postdata();
