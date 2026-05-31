<?php
/**
 * Plugin Name:       Lesson 14 — Security: nonces, sanitization, escaping & capabilities
 * Plugin URI:        https://wordpress.test/
 * Description:       Demo plugin for lesson 14. A secure admin form (capability check + nonce + sanitize on input + escape on output) and a safe $wpdb query built with prepare(). Registers a custom capability/role.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            WordPress de 0 a experto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lesson-14
 *
 * @package Lesson14
 */

declare( strict_types=1 );

namespace Lesson14;

// Block direct access (every plugin file should do this).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION      = '1.0.0';
const OPTION_NAME  = 'lesson_14_contact';
const NONCE_ACTION = 'lesson_14_save_contact';
const NONCE_FIELD  = 'lesson_14_nonce';
const MENU_SLUG    = 'lesson-14-security';
const CUSTOM_CAP   = 'manage_lesson_14';
const CUSTOM_ROLE  = 'lesson_14_manager';

/*
-------------------------------------------------------------------------
 *  1. Capabilities & roles — the ACL/resources analogue.
 * ----------------------------------------------------------------------
 */

/**
 * Create a custom role with a custom capability on activation.
 *
 * Capabilities are WordPress' ACL primitive: a string a user either has or not.
 * `add_role` is the WP equivalent of declaring an ACL resource + role in
 * Magento's acl.xml, and granting it to a role. We also give the custom cap to
 * the administrator so a fresh install can reach the page.
 *
 * @return void
 */
function activate(): void {
	add_role(
		CUSTOM_ROLE,
		__( 'Lesson 14 Manager', 'lesson-14' ),
		array(
			'read'     => true,
			CUSTOM_CAP => true,
		)
	);

	$admin = get_role( 'administrator' );
	if ( $admin instanceof \WP_Role ) {
		$admin->add_cap( CUSTOM_CAP );
	}
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );

/**
 * Remove the custom role on deactivation so we leave no orphan capabilities.
 *
 * @return void
 */
function deactivate(): void {
	$admin = get_role( 'administrator' );
	if ( $admin instanceof \WP_Role ) {
		$admin->remove_cap( CUSTOM_CAP );
	}
	remove_role( CUSTOM_ROLE );
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\deactivate' );

/*
-------------------------------------------------------------------------
 *  2. A secure admin page: cap check + nonce + sanitize on input.
 * ----------------------------------------------------------------------
 */

/**
 * Register the admin page. The capability passed here is the FIRST gate: WP
 * will not even show the menu item to users who lack `manage_lesson_14`.
 *
 * @return void
 */
function add_menu(): void {
	add_menu_page(
		__( 'Lesson 14 Security', 'lesson-14' ),
		__( 'Lesson 14', 'lesson-14' ),
		CUSTOM_CAP,
		MENU_SLUG,
		__NAMESPACE__ . '\\render_page',
		'dashicons-shield'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\\add_menu' );

/**
 * Handle the POST submission of the contact form.
 *
 * Order of guards (each one is load-bearing):
 *   1. Capability — does THIS user have the right to perform the action?
 *   2. Nonce — did the request really come from our form (CSRF protection)?
 *   3. Sanitize — clean every field BEFORE it touches the database.
 *
 * @return void
 */
function handle_submit(): void {
	// We only act on our own form submission.
	if ( ! isset( $_POST[ NONCE_FIELD ] ) ) {
		return;
	}

	// 1. Capability gate (server-side; never trust the hidden menu alone).
	if ( ! current_user_can( CUSTOM_CAP ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'lesson-14' ), 403 );
	}

	// 2. Nonce verification. check_admin_referer dies with a 403 on failure
	// and also checks the HTTP referer — the strict choice for admin forms.
	check_admin_referer( NONCE_ACTION, NONCE_FIELD );

	// 3. Sanitize on input. wp_unslash undoes the slashes WP adds to superglobals.
	$name  = isset( $_POST['contact_name'] )
		? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) )
		: '';
	$email = isset( $_POST['contact_email'] )
		? sanitize_email( wp_unslash( $_POST['contact_email'] ) )
		: '';
	$age   = isset( $_POST['contact_age'] )
		? absint( $_POST['contact_age'] )
		: 0;
	$bio   = isset( $_POST['contact_bio'] )
		// wp_kses_post allows the same HTML as a post body; everything else is stripped.
		? wp_kses_post( wp_unslash( $_POST['contact_bio'] ) )
		: '';

	update_option(
		OPTION_NAME,
		array(
			'name'  => $name,
			'email' => $email,
			'age'   => $age,
			'bio'   => $bio,
		)
	);

	add_settings_error(
		'lesson_14_messages',
		'lesson_14_saved',
		__( 'Contact saved.', 'lesson-14' ),
		'updated'
	);
}
add_action( 'admin_post_lesson_14_save', __NAMESPACE__ . '\\handle_submit' );

/**
 * Render the secure form. Every dynamic value printed here is ESCAPED at the
 * point of output: esc_attr in attributes, esc_html for text, esc_url for URLs,
 * esc_textarea for the bio. "Escape late, escape always."
 *
 * @return void
 */
function render_page(): void {
	// Defensive: WP already gated the menu, but capability checks are cheap.
	if ( ! current_user_can( CUSTOM_CAP ) ) {
		return;
	}

	$data  = get_option( OPTION_NAME, array() );
	$name  = isset( $data['name'] ) ? (string) $data['name'] : '';
	$email = isset( $data['email'] ) ? (string) $data['email'] : '';
	$age   = isset( $data['age'] ) ? (int) $data['age'] : 0;
	$bio   = isset( $data['bio'] ) ? (string) $data['bio'] : '';

	settings_errors( 'lesson_14_messages' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="lesson_14_save" />
			<?php
			// Prints a hidden nonce field AND a referer field for this action.
			wp_nonce_field( NONCE_ACTION, NONCE_FIELD );
			?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="contact_name"><?php esc_html_e( 'Name', 'lesson-14' ); ?></label></th>
					<td><input name="contact_name" id="contact_name" type="text" class="regular-text"
						value="<?php echo esc_attr( $name ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="contact_email"><?php esc_html_e( 'Email', 'lesson-14' ); ?></label></th>
					<td><input name="contact_email" id="contact_email" type="email" class="regular-text"
						value="<?php echo esc_attr( $email ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="contact_age"><?php esc_html_e( 'Age', 'lesson-14' ); ?></label></th>
					<td><input name="contact_age" id="contact_age" type="number" min="0" class="small-text"
						value="<?php echo esc_attr( (string) $age ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="contact_bio"><?php esc_html_e( 'Bio (limited HTML)', 'lesson-14' ); ?></label></th>
					<td><textarea name="contact_bio" id="contact_bio" rows="4" class="large-text">
					<?php
						echo esc_textarea( $bio );
					?>
					</textarea></td>
				</tr>
			</table>

			<?php submit_button( __( 'Save contact', 'lesson-14' ) ); ?>
		</form>
	</div>
	<?php
}

/*
-------------------------------------------------------------------------
 *  3. Anti-SQLi: a safe $wpdb query built with prepare().
 * ----------------------------------------------------------------------
 */

/**
 * Return published posts whose title matches a user-supplied search term.
 *
 * NEVER interpolate user input directly into SQL. `$wpdb->prepare` is the WP
 * equivalent of a prepared statement / bound parameter: %s, %d and %f are typed
 * placeholders. For LIKE we escape wildcards with `esc_like` first, then let
 * prepare bind the value.
 *
 * @param string $search Raw search term from the request.
 * @param int    $limit  Max rows to return.
 * @return array<int, object> Rows with ID and post_title.
 */
function search_posts_by_title( string $search, int $limit = 10 ): array {
	global $wpdb;

	$like = '%' . $wpdb->esc_like( $search ) . '%';

	// %s and %d are bound by prepare(); the query string itself has no user input.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- demo query for the lesson, not cached on purpose.
	$results = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_title
			   FROM {$wpdb->posts}
			  WHERE post_status = %s
			    AND post_title LIKE %s
			  ORDER BY post_date DESC
			  LIMIT %d",
			'publish',
			$like,
			$limit
		)
	);

	return is_array( $results ) ? $results : array();
}
