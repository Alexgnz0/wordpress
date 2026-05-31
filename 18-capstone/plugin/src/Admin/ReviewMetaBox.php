<?php
/**
 * Meta box for the book_review rating + author.
 *
 * @package BookReviews
 */

declare( strict_types=1 );

namespace BookReviews\Admin;

use BookReviews\PostType\BookReviewPostType;
use BookReviews\Support\Hookable;
use WP_Post;

/**
 * Renders and persists the rating/author meta box.
 *
 * This class is the canonical "secure write path" of the course: a nonce
 * (CSRF token), a capability check (ACL), and per-field sanitization before
 * storage + escaping on output. Skip any one of the three and you have a bug.
 */
final class ReviewMetaBox implements Hookable {

	private const NONCE_ACTION = 'book_review_save_meta';
	private const NONCE_NAME   = 'book_review_meta_nonce';

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_' . BookReviewPostType::POST_TYPE, array( $this, 'save' ), 10, 2 );
	}

	/**
	 * Register the meta box for the book_review screen.
	 *
	 * @return void
	 */
	public function add_meta_box(): void {
		add_meta_box(
			'book_review_details',
			__( 'Review Details', 'lesson-18' ),
			array( $this, 'render' ),
			BookReviewPostType::POST_TYPE,
			'side',
			'high'
		);
	}

	/**
	 * Render the meta box form.
	 *
	 * @param WP_Post $post Current post.
	 * @return void
	 */
	public function render( WP_Post $post ): void {
		$rating = (int) get_post_meta( $post->ID, BookReviewPostType::META_RATING, true );
		$author = (string) get_post_meta( $post->ID, BookReviewPostType::META_AUTHOR, true );

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );
		?>
		<p>
			<label for="book_review_author"><?php esc_html_e( 'Book author', 'lesson-18' ); ?></label>
			<input
				type="text"
				id="book_review_author"
				name="book_review_author"
				class="widefat"
				value="<?php echo esc_attr( $author ); ?>"
			/>
		</p>
		<p>
			<label for="book_review_rating"><?php esc_html_e( 'Rating (1–5)', 'lesson-18' ); ?></label>
			<select id="book_review_rating" name="book_review_rating" class="widefat">
				<?php for ( $i = 0; $i <= 5; $i++ ) : ?>
					<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $rating, $i ); ?>>
						<?php echo 0 === $i ? esc_html__( 'No rating', 'lesson-18' ) : esc_html( (string) $i ); ?>
					</option>
				<?php endfor; ?>
			</select>
		</p>
		<?php
	}

	/**
	 * Persist the meta box values.
	 *
	 * Guard order matters: bail on autosave, verify the nonce, verify the
	 * capability for THIS post, and only then sanitize and store. Returning
	 * early on any failed guard is the standard secure-save pattern.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public function save( int $post_id, WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		$nonce = isset( $_POST[ self::NONCE_NAME ] )
			? sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) )
			: '';

		if ( '' === $nonce || ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( isset( $_POST['book_review_rating'] ) ) {
			$rating = min( 5, absint( wp_unslash( $_POST['book_review_rating'] ) ) );
			update_post_meta( $post_id, BookReviewPostType::META_RATING, $rating );
		}

		if ( isset( $_POST['book_review_author'] ) ) {
			$author = sanitize_text_field( wp_unslash( $_POST['book_review_author'] ) );
			update_post_meta( $post_id, BookReviewPostType::META_AUTHOR, $author );
		}

		// Invalidate the cached review list so the block/REST reflect the edit.
		delete_transient( 'book_reviews_recent' );
	}
}
