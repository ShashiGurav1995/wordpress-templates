<?php
/**
 * Reviews: a "What did you bake?" field on product reviews, a cached store rating,
 * and the [crumbwright_reviews] review wall (filter by department and rating, with a histogram).
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field markup for the review form.
 */
function crumbwright_core_review_bake_field() {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	echo '<p class="comment-form-cw-bake"><label for="cw_bake_made">' . esc_html__( 'What did you bake with it? (optional)', 'crumbwright-core' ) . '</label>'
		. '<input id="cw_bake_made" name="cw_bake_made" type="text" maxlength="80" placeholder="' . esc_attr__( 'e.g. Pain au chocolat, brown-butter cookies', 'crumbwright-core' ) . '"></p>';
}
add_action( 'comment_form_logged_in_after', 'crumbwright_core_review_bake_field' );
add_action( 'comment_form_after_fields', 'crumbwright_core_review_bake_field' );

/**
 * Save the field.
 *
 * @param int $comment_id Comment id.
 */
function crumbwright_core_review_bake_save( $comment_id ) {
	// Core verifies the comment nonce/flood rules; we only store a short sanitized string.
	if ( ! empty( $_POST['cw_bake_made'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$value = sanitize_text_field( wp_unslash( $_POST['cw_bake_made'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		add_comment_meta( $comment_id, 'cw_bake_made', mb_substr( $value, 0, 80 ), true );
	}
	delete_transient( 'crumbwright_store_rating' );
}
add_action( 'comment_post', 'crumbwright_core_review_bake_save' );

/**
 * Show "Baked: …" under a review.
 *
 * @param WP_Comment $comment Comment.
 */
function crumbwright_core_review_bake_display( $comment ) {
	$made = get_comment_meta( $comment->comment_ID, 'cw_bake_made', true );
	if ( $made ) {
		echo '<p class="cw-baked">' . esc_html__( 'Baked:', 'crumbwright-core' ) . ' <strong>' . esc_html( $made ) . '</strong></p>';
	}
}
add_action( 'woocommerce_review_after_comment_text', 'crumbwright_core_review_bake_display' );

/**
 * Bust the cached rating when reviews change.
 */
function crumbwright_core_flush_rating() {
	delete_transient( 'crumbwright_store_rating' );
}
add_action( 'wp_set_comment_status', 'crumbwright_core_flush_rating' );
add_action( 'edit_comment', 'crumbwright_core_flush_rating' );
add_action( 'deleted_comment', 'crumbwright_core_flush_rating' );

/**
 * Store-wide rating summary.
 *
 * @return array avg, count, histogram (5..1 => count)
 */
function crumbwright_core_store_rating() {
	$cached = get_transient( 'crumbwright_store_rating' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$hist = array_fill_keys( array( 5, 4, 3, 2, 1 ), 0 );
	$ids  = get_comments(
		array(
			'post_type' => 'product',
			'status'    => 'approve',
			'type'      => 'review',
			'fields'    => 'ids',
			'number'    => 2000,
		)
	);
	$sum = 0;
	$n   = 0;
	foreach ( $ids as $id ) {
		$r = (int) get_comment_meta( $id, 'rating', true );
		if ( $r >= 1 && $r <= 5 ) {
			$hist[ $r ]++;
			$sum += $r;
			$n++;
		}
	}
	$data = array(
		'avg'   => $n ? round( $sum / $n, 1 ) : 0,
		'count' => $n,
		'hist'  => $hist,
	);
	set_transient( 'crumbwright_store_rating', $data, 6 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Review card markup.
 *
 * @param WP_Comment $c Comment.
 * @return string
 */
function crumbwright_core_review_card( $c ) {
	$product = wc_get_product( $c->comment_post_ID );
	if ( ! $product ) {
		return '';
	}
	$rating   = (int) get_comment_meta( $c->comment_ID, 'rating', true );
	$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $c->comment_ID );
	$made     = get_comment_meta( $c->comment_ID, 'cw_bake_made', true );
	$html     = '<article class="cw-review-card">';
	$html    .= '<div class="cw-review-card__top">' . crumbwright_core_stars( $rating );
	if ( $verified ) {
		$html .= '<span class="cw-verified">' . esc_html__( 'Verified buyer', 'crumbwright-core' ) . '</span>';
	}
	$html .= '</div>';
	$html .= '<blockquote>' . wp_kses_post( wpautop( wp_trim_words( $c->comment_content, 60 ) ) ) . '</blockquote>';
	if ( $made ) {
		$html .= '<p class="cw-baked">' . esc_html__( 'Baked:', 'crumbwright-core' ) . ' <strong>' . esc_html( $made ) . '</strong></p>';
	}
	$html .= '<footer><span>' . esc_html( $c->comment_author ) . ' · ' . esc_html( get_comment_date( '', $c ) ) . '</span>';
	$html .= '<a href="' . esc_url( get_permalink( $product->get_id() ) . '#reviews' ) . '">' . esc_html( $product->get_name() ) . ' →</a></footer>';
	$html .= '</article>';
	return $html;
}

/**
 * [crumbwright_reviews per_page="12"] — the review wall.
 *
 * @param array $atts Attributes.
 * @return string
 */
function crumbwright_core_reviews_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'per_page' => 12 ), $atts, 'crumbwright_reviews' );
	// phpcs:disable WordPress.Security.NonceVerification
	$cat  = isset( $_GET['rcat'] ) ? sanitize_title( wp_unslash( $_GET['rcat'] ) ) : '';
	$min  = isset( $_GET['rmin'] ) ? max( 0, min( 5, absint( $_GET['rmin'] ) ) ) : 0;
	$page = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1;
	// phpcs:enable
	$per = max( 1, (int) $atts['per_page'] );

	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => $per,
		'offset'    => ( $page - 1 ) * $per,
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	);
	if ( $cat ) {
		$ids             = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $cat,
					),
				),
			)
		);
		$args['post__in'] = $ids ? $ids : array( 0 );
	}
	if ( $min ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'rating',
				'value'   => $min,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		);
	}
	$reviews     = get_comments( $args );
	$count_args  = array_merge( $args, array( 'count' => true, 'number' => 0, 'offset' => 0 ) );
	$total       = (int) get_comments( $count_args );
	$summary     = crumbwright_core_store_rating();
	$categories  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);

	ob_start();
	?>
	<div class="cw-review-wall" id="cw-reviews">
		<div class="cw-review-summary">
			<div class="cw-review-summary__score">
				<strong><?php echo esc_html( number_format_i18n( $summary['avg'], 1 ) ); ?></strong>
				<?php echo crumbwright_core_stars( $summary['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php /* translators: %s: number of reviews */ ?>
				<span><?php echo esc_html( sprintf( _n( '%s review from verified bakers', '%s reviews from bakers like you', $summary['count'], 'crumbwright-core' ), number_format_i18n( $summary['count'] ) ) ); ?></span>
			</div>
			<ul class="cw-histogram">
				<?php foreach ( $summary['hist'] as $stars => $n ) : ?>
					<?php $pct = $summary['count'] ? round( $n / $summary['count'] * 100 ) : 0; ?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'rmin', $stars, remove_query_arg( 'rpage' ) ) . '#cw-reviews' ); ?>">
							<?php /* translators: %d: stars */ ?>
							<span><?php echo esc_html( sprintf( __( '%d★', 'crumbwright-core' ), $stars ) ); ?></span>
							<span class="cw-histogram__bar" style="--cw-pct:<?php echo esc_attr( $pct ); ?>%"></span>
							<span><?php echo esc_html( $pct ); ?>%</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<form class="cw-review-filters" method="get" action="#cw-reviews">
			<label for="cw-rcat"><?php esc_html_e( 'Department', 'crumbwright-core' ); ?></label>
			<select id="cw-rcat" name="rcat">
				<option value=""><?php esc_html_e( 'All departments', 'crumbwright-core' ); ?></option>
				<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $cat, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<label for="cw-rmin"><?php esc_html_e( 'Rating', 'crumbwright-core' ); ?></label>
			<select id="cw-rmin" name="rmin">
				<option value="0"><?php esc_html_e( 'Any rating', 'crumbwright-core' ); ?></option>
				<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
					<?php /* translators: %d: stars */ ?>
					<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $min, $i ); ?>><?php echo esc_html( sprintf( __( '%d★ & up', 'crumbwright-core' ), $i ) ); ?></option>
				<?php endfor; ?>
			</select>
			<button type="submit" class="cw-btn cw-btn--small"><?php esc_html_e( 'Filter', 'crumbwright-core' ); ?></button>
		</form>

		<?php if ( $reviews ) : ?>
			<div class="cw-review-grid">
				<?php
				foreach ( $reviews as $c ) {
					echo crumbwright_core_review_card( $c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php if ( $total > $page * $per ) : ?>
				<p class="cw-center"><a class="cw-btn cw-btn--ghost" href="<?php echo esc_url( add_query_arg( 'rpage', $page + 1 ) . '#cw-reviews' ); ?>"><?php esc_html_e( 'More reviews', 'crumbwright-core' ); ?></a></p>
			<?php endif; ?>
		<?php else : ?>
			<p class="cw-notice"><?php esc_html_e( 'No reviews match those filters yet.', 'crumbwright-core' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'crumbwright_reviews', 'crumbwright_core_reviews_shortcode' );

/**
 * Latest high-rated reviews (for the home page).
 *
 * @param int $number Number.
 * @return WP_Comment[]
 */
function crumbwright_core_latest_reviews( $number = 3 ) {
	return get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'type'       => 'review',
			'number'     => $number,
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'rating',
					'value'   => 4,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}
