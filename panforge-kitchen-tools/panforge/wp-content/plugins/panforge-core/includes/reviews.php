<?php
/**
 * Reviews: a "What did you cook first?" field on product reviews, a cached store rating,
 * and the [panforge_reviews] review wall (filter by department and rating, with a histogram).
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field markup for the review form.
 */
function panforge_core_review_cooked_field() {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	echo '<p class="comment-form-pf-cooked"><label for="pf_cooked">' . esc_html__( 'What did you cook with it first? (optional)', 'panforge-core' ) . '</label>'
		. '<input id="pf_cooked" name="pf_cooked" type="text" maxlength="80" placeholder="' . esc_attr__( 'e.g. Smash burgers, a mountain of brunoise', 'panforge-core' ) . '"></p>';
}
add_action( 'comment_form_logged_in_after', 'panforge_core_review_cooked_field' );
add_action( 'comment_form_after_fields', 'panforge_core_review_cooked_field' );

/**
 * Save the field.
 *
 * @param int $comment_id Comment id.
 */
function panforge_core_review_cooked_save( $comment_id ) {
	// Core verifies the comment nonce/flood rules; we only store a short sanitized string.
	if ( ! empty( $_POST['pf_cooked'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$value = sanitize_text_field( wp_unslash( $_POST['pf_cooked'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		add_comment_meta( $comment_id, 'pf_cooked', mb_substr( $value, 0, 80 ), true );
	}
	delete_transient( 'panforge_store_rating' );
}
add_action( 'comment_post', 'panforge_core_review_cooked_save' );

/**
 * Show "Cooked: …" under a review.
 *
 * @param WP_Comment $comment Comment.
 */
function panforge_core_review_cooked_display( $comment ) {
	$made = get_comment_meta( $comment->comment_ID, 'pf_cooked', true );
	if ( $made ) {
		echo '<p class="pf-cooked">' . esc_html__( 'First cooked:', 'panforge-core' ) . ' <strong>' . esc_html( $made ) . '</strong></p>';
	}
}
add_action( 'woocommerce_review_after_comment_text', 'panforge_core_review_cooked_display' );

/**
 * Bust the cached rating when reviews change.
 */
function panforge_core_flush_rating() {
	delete_transient( 'panforge_store_rating' );
}
add_action( 'wp_set_comment_status', 'panforge_core_flush_rating' );
add_action( 'edit_comment', 'panforge_core_flush_rating' );
add_action( 'deleted_comment', 'panforge_core_flush_rating' );

/**
 * Store-wide rating summary.
 *
 * @return array avg, count, histogram (5..1 => count)
 */
function panforge_core_store_rating() {
	$cached = get_transient( 'panforge_store_rating' );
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
	set_transient( 'panforge_store_rating', $data, 6 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Review card markup.
 *
 * @param WP_Comment $c Comment.
 * @return string
 */
function panforge_core_review_card( $c ) {
	$product = wc_get_product( $c->comment_post_ID );
	if ( ! $product ) {
		return '';
	}
	$rating   = (int) get_comment_meta( $c->comment_ID, 'rating', true );
	$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $c->comment_ID );
	$made     = get_comment_meta( $c->comment_ID, 'pf_cooked', true );
	$html     = '<article class="pf-review-card">';
	$html    .= '<div class="pf-review-card__top">' . panforge_core_stars( $rating );
	if ( $verified ) {
		$html .= '<span class="pf-verified">' . esc_html__( 'Verified buyer', 'panforge-core' ) . '</span>';
	}
	$html .= '</div>';
	$html .= '<blockquote>' . wp_kses_post( wpautop( wp_trim_words( $c->comment_content, 60 ) ) ) . '</blockquote>';
	if ( $made ) {
		$html .= '<p class="pf-cooked">' . esc_html__( 'First cooked:', 'panforge-core' ) . ' <strong>' . esc_html( $made ) . '</strong></p>';
	}
	$html .= '<footer><span>' . esc_html( $c->comment_author ) . ' · ' . esc_html( get_comment_date( '', $c ) ) . '</span>';
	$html .= '<a href="' . esc_url( get_permalink( $product->get_id() ) . '#reviews' ) . '">' . esc_html( $product->get_name() ) . ' →</a></footer>';
	$html .= '</article>';
	return $html;
}

/**
 * [panforge_reviews per_page="12"] — the review wall.
 *
 * @param array $atts Attributes.
 * @return string
 */
function panforge_core_reviews_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'per_page' => 12 ), $atts, 'panforge_reviews' );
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
	$summary     = panforge_core_store_rating();
	$categories  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);

	ob_start();
	?>
	<div class="pf-review-wall" id="pf-reviews">
		<div class="pf-review-summary">
			<div class="pf-review-summary__score">
				<strong><?php echo esc_html( number_format_i18n( $summary['avg'], 1 ) ); ?></strong>
				<?php echo panforge_core_stars( $summary['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php /* translators: %s: number of reviews */ ?>
				<span><?php echo esc_html( sprintf( _n( '%s review from verified cooks', '%s reviews from cooks like you', $summary['count'], 'panforge-core' ), number_format_i18n( $summary['count'] ) ) ); ?></span>
			</div>
			<ul class="pf-histogram">
				<?php foreach ( $summary['hist'] as $stars => $n ) : ?>
					<?php $pct = $summary['count'] ? round( $n / $summary['count'] * 100 ) : 0; ?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'rmin', $stars, remove_query_arg( 'rpage' ) ) . '#pf-reviews' ); ?>">
							<?php /* translators: %d: stars */ ?>
							<span><?php echo esc_html( sprintf( __( '%d★', 'panforge-core' ), $stars ) ); ?></span>
							<span class="pf-histogram__bar" style="--pf-pct:<?php echo esc_attr( $pct ); ?>%"></span>
							<span><?php echo esc_html( $pct ); ?>%</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<form class="pf-review-filters" method="get" action="#pf-reviews">
			<label for="pf-rcat"><?php esc_html_e( 'Department', 'panforge-core' ); ?></label>
			<select id="pf-rcat" name="rcat">
				<option value=""><?php esc_html_e( 'All departments', 'panforge-core' ); ?></option>
				<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $cat, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<label for="pf-rmin"><?php esc_html_e( 'Rating', 'panforge-core' ); ?></label>
			<select id="pf-rmin" name="rmin">
				<option value="0"><?php esc_html_e( 'Any rating', 'panforge-core' ); ?></option>
				<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
					<?php /* translators: %d: stars */ ?>
					<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $min, $i ); ?>><?php echo esc_html( sprintf( __( '%d★ & up', 'panforge-core' ), $i ) ); ?></option>
				<?php endfor; ?>
			</select>
			<button type="submit" class="pf-btn pf-btn--small"><?php esc_html_e( 'Filter', 'panforge-core' ); ?></button>
		</form>

		<?php if ( $reviews ) : ?>
			<div class="pf-review-grid">
				<?php
				foreach ( $reviews as $c ) {
					echo panforge_core_review_card( $c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php if ( $total > $page * $per ) : ?>
				<p class="pf-center"><a class="pf-btn pf-btn--ghost" href="<?php echo esc_url( add_query_arg( 'rpage', $page + 1 ) . '#pf-reviews' ); ?>"><?php esc_html_e( 'More reviews', 'panforge-core' ); ?></a></p>
			<?php endif; ?>
		<?php else : ?>
			<p class="pf-notice"><?php esc_html_e( 'No reviews match those filters yet.', 'panforge-core' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'panforge_reviews', 'panforge_core_reviews_shortcode' );

/**
 * Latest high-rated reviews (for the home page).
 *
 * @param int $number Number.
 * @return WP_Comment[]
 */
function panforge_core_latest_reviews( $number = 3 ) {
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
