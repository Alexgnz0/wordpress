<?php
/**
 * Settings API screen for Book Reviews.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Admin;

use BookReviews\Support\Hookable;

/**
 * A Settings API options screen.
 *
 * The Settings API is WordPress's `core_config_data` UI: it stores a single
 * serialized array in `wp_options` and handles the nonce + form rendering for
 * you. Your job is to register the setting with a `sanitize_callback`, then
 * describe the sections/fields. The values feed the block and REST defaults.
 */
final class SettingsPage implements Hookable {

	public const OPTION_NAME  = 'book_reviews_settings';
	public const OPTION_GROUP = 'book_reviews_settings_group';
	private const MENU_SLUG   = 'book-reviews-settings';
	private const CAPABILITY  = 'manage_options';

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Add the options page under the CPT menu.
	 *
	 * @return void
	 */
	public function add_menu(): void {
		add_options_page(
			__( 'Book Reviews Settings', 'lesson-18' ),
			__( 'Book Reviews', 'lesson-18' ),
			self::CAPABILITY,
			self::MENU_SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Register the setting, section and fields.
	 *
	 * @return void
	 */
	public function register_settings(): void {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => array(
					'reviews_per_page' => 10,
					'show_rating'      => 1,
				),
			)
		);

		add_settings_section(
			'book_reviews_main',
			__( 'Display', 'lesson-18' ),
			static function (): void {
				echo '<p>' . esc_html__( 'Control how book reviews are listed.', 'lesson-18' ) . '</p>';
			},
			self::MENU_SLUG
		);

		add_settings_field(
			'reviews_per_page',
			__( 'Reviews per page', 'lesson-18' ),
			array( $this, 'render_reviews_per_page' ),
			self::MENU_SLUG,
			'book_reviews_main'
		);

		add_settings_field(
			'show_rating',
			__( 'Show star rating', 'lesson-18' ),
			array( $this, 'render_show_rating' ),
			self::MENU_SLUG,
			'book_reviews_main'
		);
	}

	/**
	 * Sanitize the whole settings array before it is stored.
	 *
	 * @param array<string,mixed> $input Raw submitted values.
	 * @return array<string,int> Clean values.
	 */
	public function sanitize( array $input ): array {
		return array(
			'reviews_per_page' => isset( $input['reviews_per_page'] )
				? max( 1, min( 50, (int) $input['reviews_per_page'] ) )
				: 10,
			'show_rating'      => empty( $input['show_rating'] ) ? 0 : 1,
		);
	}

	/**
	 * Read the stored settings merged over defaults.
	 *
	 * @return array<string,int>
	 */
	public static function get(): array {
		$defaults = array(
			'reviews_per_page' => 10,
			'show_rating'      => 1,
		);

		$stored = get_option( self::OPTION_NAME, array() );

		return wp_parse_args( is_array( $stored ) ? $stored : array(), $defaults );
	}

	/**
	 * Render the "reviews per page" field.
	 *
	 * @return void
	 */
	public function render_reviews_per_page(): void {
		$value = self::get()['reviews_per_page'];
		printf(
			'<input type="number" min="1" max="50" name="%1$s[reviews_per_page]" value="%2$s" />',
			esc_attr( self::OPTION_NAME ),
			esc_attr( (string) $value )
		);
	}

	/**
	 * Render the "show rating" checkbox.
	 *
	 * @return void
	 */
	public function render_show_rating(): void {
		$value = self::get()['show_rating'];
		printf(
			'<label><input type="checkbox" name="%1$s[show_rating]" value="1" %2$s /> %3$s</label>',
			esc_attr( self::OPTION_NAME ),
			checked( 1, $value, false ),
			esc_html__( 'Display the star rating in lists', 'lesson-18' )
		);
	}

	/**
	 * Render the settings form.
	 *
	 * @return void
	 */
	public function render(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::MENU_SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
