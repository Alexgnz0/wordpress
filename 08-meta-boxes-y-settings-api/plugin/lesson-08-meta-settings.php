<?php
/**
 * Plugin Name:       Lesson 08 — Meta Boxes, Post Meta & Settings API
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 08. Registers REST-enabled post meta, adds a classic meta box that saves it (nonce + sanitize + autosave/permission checks), and builds an options page with the Settings API.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-08
 *
 * @package Lesson08
 */

declare( strict_types=1 );

namespace Lesson08;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

// The post type we attach the meta box to. Falls back to core 'post' so the
// plugin works standalone even without lesson 07's "book" CPT active.
const TARGET_POST_TYPE = 'post';

// Meta key and option name reused across the file.
const META_KEY     = '_lesson_08_isbn';
const OPTION_NAME  = 'lesson_08_settings';
const NONCE_ACTION = 'lesson_08_save_meta';
const NONCE_FIELD  = 'lesson_08_meta_nonce';

/*
-------------------------------------------------------------------------
 *  1. Post meta — the EAV-style key/value store on wp_postmeta.
 * ----------------------------------------------------------------------
 */

/**
 * Register a typed, REST-exposed post meta field.
 *
 * `register_post_meta` is the modern way to declare a meta key. It is the WP
 * analogue of declaring an EAV attribute: a single key/value pair stored in
 * `wp_postmeta`, but here we also describe its type, give it a sanitize
 * callback and (crucially) expose it to REST so the block editor can read and
 * write it through `wp.data`.
 *
 * @return void
 */
function register_meta_fields(): void {
	register_post_meta(
		TARGET_POST_TYPE,
		META_KEY,
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => __NAMESPACE__ . '\\sanitize_isbn',
			// Only users who can edit the post may write this meta via REST.
			'auth_callback'     => static function (): bool {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_meta_fields' );

/**
 * Sanitize an ISBN: keep digits, spaces, hyphens and a trailing X.
 *
 * @param mixed $value Raw incoming value.
 * @return string Clean value safe to store.
 */
function sanitize_isbn( $value ): string {
	$value = is_string( $value ) ? $value : '';
	return preg_replace( '/[^0-9Xx\- ]/', '', $value );
}

/*
-------------------------------------------------------------------------
 *  2. Classic meta box — render + save with nonce/autosave/permission guards.
 * ----------------------------------------------------------------------
 */

/**
 * Register the meta box on the editor screen for the target post type.
 *
 * @return void
 */
function add_meta_boxes(): void {
	add_meta_box(
		'lesson_08_book_details',
		__( 'Book details (Lesson 08)', 'lesson-08' ),
		__NAMESPACE__ . '\\render_meta_box',
		TARGET_POST_TYPE,
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', __NAMESPACE__ . '\\add_meta_boxes' );

/**
 * Render the meta box markup, including the security nonce.
 *
 * The nonce is the WP equivalent of a CSRF token: it proves the save request
 * actually originated from this form and not from a forged POST.
 *
 * @param \WP_Post $post The post being edited.
 * @return void
 */
function render_meta_box( \WP_Post $post ): void {
	$value = get_post_meta( $post->ID, META_KEY, true );

	wp_nonce_field( NONCE_ACTION, NONCE_FIELD );

	printf(
		'<p><label for="lesson_08_isbn"><strong>%1$s</strong></label></p>
		<input type="text" id="lesson_08_isbn" name="lesson_08_isbn" value="%2$s" class="widefat" placeholder="978-0-00-000000-0" />
		<p class="description">%3$s</p>',
		esc_html__( 'ISBN', 'lesson-08' ),
		esc_attr( (string) $value ),
		esc_html__( 'Stored as post meta. Also editable via REST.', 'lesson-08' )
	);
}

/**
 * Persist the meta box value on save_post.
 *
 * The guard order matters and each check has a reason:
 *   1. Autosave/revision: WordPress fires save_post during autosaves with no
 *      form data — writing then would wipe the field.
 *   2. Nonce: rejects forged or stale submissions (CSRF protection).
 *   3. Capability: confirms THIS user may edit THIS specific post.
 * Only then do we sanitize and store.
 *
 * @param int $post_id The ID of the post being saved.
 * @return void
 */
function save_meta_box( int $post_id ): void {
	// 1. Skip autosaves and revisions — they carry no meta-box payload.
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	// 2. Verify the nonce. `wp_unslash` undoes the slashes WP adds to $_POST.
	$nonce = isset( $_POST[ NONCE_FIELD ] ) ? sanitize_text_field( wp_unslash( $_POST[ NONCE_FIELD ] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, NONCE_ACTION ) ) {
		return;
	}

	// 3. Capability check for this exact post.
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Field absent from the request: nothing to update.
	if ( ! isset( $_POST['lesson_08_isbn'] ) ) {
		return;
	}

	$raw   = sanitize_text_field( wp_unslash( $_POST['lesson_08_isbn'] ) );
	$clean = sanitize_isbn( $raw );

	if ( '' === $clean ) {
		delete_post_meta( $post_id, META_KEY );
	} else {
		update_post_meta( $post_id, META_KEY, $clean );
	}
}
add_action( 'save_post', __NAMESPACE__ . '\\save_meta_box' );

/*
-------------------------------------------------------------------------
 *  3. Settings / Options API — system.xml + core_config_data analogue.
 * ----------------------------------------------------------------------
 */

/**
 * Register the setting, section and fields.
 *
 * `register_setting` declares one row in `wp_options` (the `core_config_data`
 * analogue) with a sanitize callback. `add_settings_section` and
 * `add_settings_field` describe the admin form declaratively — the WP version
 * of Magento's `system.xml`.
 *
 * @return void
 */
function register_settings(): void {
	register_setting(
		'lesson_08_group',
		OPTION_NAME,
		array(
			'type'              => 'object',
			'sanitize_callback' => __NAMESPACE__ . '\\sanitize_settings',
			'default'           => array(
				'library_name'   => '',
				'items_per_page' => 10,
			),
		)
	);

	add_settings_section(
		'lesson_08_main',
		__( 'Library settings', 'lesson-08' ),
		static function (): void {
			echo '<p>' . esc_html__( 'Global settings stored in wp_options.', 'lesson-08' ) . '</p>';
		},
		'lesson-08-settings'
	);

	add_settings_field(
		'library_name',
		__( 'Library name', 'lesson-08' ),
		__NAMESPACE__ . '\\render_library_name_field',
		'lesson-08-settings',
		'lesson_08_main',
		array( 'label_for' => 'lesson_08_library_name' )
	);

	add_settings_field(
		'items_per_page',
		__( 'Items per page', 'lesson-08' ),
		__NAMESPACE__ . '\\render_items_per_page_field',
		'lesson-08-settings',
		'lesson_08_main',
		array( 'label_for' => 'lesson_08_items_per_page' )
	);
}
add_action( 'admin_init', __NAMESPACE__ . '\\register_settings' );

/**
 * Sanitize the whole settings array before it is written to the option.
 *
 * @param mixed $input Raw submitted values.
 * @return array<string, mixed> Clean settings.
 */
function sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();

	return array(
		'library_name'   => isset( $input['library_name'] ) ? sanitize_text_field( $input['library_name'] ) : '',
		'items_per_page' => isset( $input['items_per_page'] ) ? max( 1, absint( $input['items_per_page'] ) ) : 10,
	);
}

/**
 * Render the text field for the library name.
 *
 * @return void
 */
function render_library_name_field(): void {
	$options = get_option( OPTION_NAME, array() );
	$value   = isset( $options['library_name'] ) ? $options['library_name'] : '';

	printf(
		'<input type="text" id="lesson_08_library_name" name="%1$s[library_name]" value="%2$s" class="regular-text" />',
		esc_attr( OPTION_NAME ),
		esc_attr( (string) $value )
	);
}

/**
 * Render the number field for items per page.
 *
 * @return void
 */
function render_items_per_page_field(): void {
	$options = get_option( OPTION_NAME, array() );
	$value   = isset( $options['items_per_page'] ) ? (int) $options['items_per_page'] : 10;

	printf(
		'<input type="number" min="1" id="lesson_08_items_per_page" name="%1$s[items_per_page]" value="%2$d" class="small-text" />',
		esc_attr( OPTION_NAME ),
		(int) $value
	);
}

/**
 * Add the options page under Settings.
 *
 * @return void
 */
function add_options_page(): void {
	\add_options_page(
		__( 'Lesson 08 Settings', 'lesson-08' ),
		__( 'Lesson 08', 'lesson-08' ),
		'manage_options',
		'lesson-08-settings',
		__NAMESPACE__ . '\\render_options_page'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\\add_options_page' );

/**
 * Render the options page. `settings_fields` prints the nonce + option group;
 * `do_settings_sections` prints every registered section and field.
 *
 * @return void
 */
function render_options_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'lesson_08_group' );
			do_settings_sections( 'lesson-08-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
