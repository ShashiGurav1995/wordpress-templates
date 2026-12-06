<?php
/**
 * Reviews: "Size bought" and "How did it fit?" fields on product reviews, a per-product
 * fit summary ("82% say true to size"), a cached store rating, and the [weftmark_reviews]
 * review wall (filter by region, garment and rating, with a histogram).
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fit answers.
 *
 * @return array key => label
 */
function weftmark_core_fit_options() {
	return array(
		'small' => __( 'Runs small', 'weftmark-core' ),
		'true'  => __( 'True to size', 'weftmark-core' ),
		'large' => __( 'Runs large', 'weftmark-core' ),
	);
}

/**
 * Extra fields on the product review form.
 */
function weftmark_core_review_fields() {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	echo '<div class="wm-review-extra">';
	echo '<p class="comment-form-wm-size"><label for="wm_rsize">' . esc_html__( 'Size you bought (optional)', 'weftmark-core' ) . '</label>'
		. '<input id="wm_rsize" name="wm_rsize" type="text" maxlength="12" placeholder="' . esc_attr__( 'e.g. M or UK 6', 'weftmark-core' ) . '"></p>';
	echo '<fieldset class="comment-form-wm-fit"><legend>' . esc_html__( 'How did it fit? (optional)', 'weftmark-core' ) . '</legend>';
	foreach ( weftmark_core_fit_options() as $key => $label ) {
		echo '<label><input type="radio" name="wm_rfit" value="' . esc_attr( $key ) . '"> ' . esc_html( $label ) . '</label>';
	}
	echo '</fieldset>';
	echo '<p class="comment-form-wm-occasion"><label for="wm_occasion">' . esc_html__( 'Where did you first wear it? (optional)', 'weftmark-core' ) . '</label>'
		. '<input id="wm_occasion" name="wm_occasion" type="text" maxlength="80" placeholder="' . esc_attr__( 'e.g. Cousin’s mehendi, a Monday at the office', 'weftmark-core' ) . '"></p>';
	echo '</div>';
}
add_action( 'comment_form_logged_in_after', 'weftmark_core_review_fields' );
add_action( 'comment_form_after_fields', 'weftmark_core_review_fields' );

/**
 * Save the fields.
 *
 * @param int $comment_id Comment id.
 */
function weftmark_core_review_save( $comment_id ) {
	// Core verifies the comment nonce/flood rules; we only store short sanitized strings.
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_POST['wm_rsize'] ) ) {
		add_comment_meta( $comment_id, 'wm_size', mb_substr( sanitize_text_field( wp_unslash( $_POST['wm_rsize'] ) ), 0, 12 ), true );
	}
	if ( ! empty( $_POST['wm_rfit'] ) ) {
		$fit = sanitize_key( wp_unslash( $_POST['wm_rfit'] ) );
		if ( array_key_exists( $fit, weftmark_core_fit_options() ) ) {
			add_comment_meta( $comment_id, 'wm_fit', $fit, true );
		}
	}
	if ( ! empty( $_POST['wm_occasion'] ) ) {
		add_comment_meta( $comment_id, 'wm_occasion', mb_substr( sanitize_text_field( wp_unslash( $_POST['wm_occasion'] ) ), 0, 80 ), true );
	}
	// phpcs:enable
	weftmark_core_flush_rating();
}
add_action( 'comment_post', 'weftmark_core_review_save' );

/**
 * Size, fit and occasion line for a review.
 *
 * @param int $comment_id Comment id.
 * @return string
 */
function weftmark_core_review_meta_line( $comment_id ) {
	$size     = get_comment_meta( $comment_id, 'wm_size', true );
	$fit      = get_comment_meta( $comment_id, 'wm_fit', true );
	$occasion = get_comment_meta( $comment_id, 'wm_occasion', true );
	$fits     = weftmark_core_fit_options();
	$parts    = array();
	if ( $size ) {
		$parts[] = esc_html__( 'Bought', 'weftmark-core' ) . ' <strong>' . esc_html( $size ) . '</strong>';
	}
	if ( $fit && isset( $fits[ $fit ] ) ) {
		$parts[] = '<span class="wm-fit-tag wm-fit-tag--' . esc_attr( $fit ) . '">' . esc_html( $fits[ $fit ] ) . '</span>';
	}
	if ( $occasion ) {
		$parts[] = esc_html__( 'First worn:', 'weftmark-core' ) . ' <strong>' . esc_html( $occasion ) . '</strong>';
	}
	return $parts ? '<p class="wm-review-meta">' . implode( ' · ', $parts ) . '</p>' : '';
}

/**
 * Show size/fit/occasion under a review on the product page.
 *
 * @param WP_Comment $comment Comment.
 */
function weftmark_core_review_display( $comment ) {
	echo weftmark_core_review_meta_line( $comment->comment_ID ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_review_after_comment_text', 'weftmark_core_review_display' );

/**
 * Fit summary for a product.
 *
 * @param int $product_id Product id.
 * @return array total, counts (small/true/large), verdict key
 */
function weftmark_core_fit_summary( $product_id ) {
	$key    = 'weftmark_fit_' . (int) $product_id;
	$cached = get_transient( $key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$counts = array_fill_keys( array_keys( weftmark_core_fit_options() ), 0 );
	$ids    = get_comments(
		array(
			'post_id' => $product_id,
			'status'  => 'approve',
			'type'    => 'review',
			'fields'  => 'ids',
			'number'  => 500,
		)
	);
	foreach ( $ids as $id ) {
		$fit = get_comment_meta( $id, 'wm_fit', true );
		if ( isset( $counts[ $fit ] ) ) {
			$counts[ $fit ]++;
		}
	}
	$total = array_sum( $counts );
	arsort( $counts );
	$data = array(
		'total'   => $total,
		'counts'  => $counts,
		'verdict' => $total ? (string) key( $counts ) : '',
	);
	set_transient( $key, $data, 12 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Fit summary markup (product page, compare table).
 *
 * @param int  $product_id Product id.
 * @param bool $compact    One-line version.
 * @return string
 */
function weftmark_core_fit_html( $product_id, $compact = false ) {
	$sum = weftmark_core_fit_summary( $product_id );
	if ( ! $sum['total'] ) {
		return '';
	}
	$labels = weftmark_core_fit_options();
	$pct    = round( $sum['counts'][ $sum['verdict'] ] / $sum['total'] * 100 );
	/* translators: 1: percent, 2: fit verdict, 3: number of reviewers */
	$text = sprintf( __( '%1$d%% say %2$s (%3$d)', 'weftmark-core' ), $pct, strtolower( $labels[ $sum['verdict'] ] ), $sum['total'] );
	if ( $compact ) {
		return esc_html( $text );
	}
	$pos  = array(
		'small' => 12,
		'true'  => 50,
		'large' => 88,
	);
	$html = '<div class="wm-fitbar"><p><strong>' . esc_html__( 'Fit', 'weftmark-core' ) . '</strong> ' . esc_html( $text ) . '</p>';
	$html .= '<span class="wm-fitbar__track" aria-hidden="true"><i style="left:' . esc_attr( $pos[ $sum['verdict'] ] ) . '%"></i></span>';
	$html .= '<span class="wm-fitbar__labels" aria-hidden="true"><span>' . esc_html( $labels['small'] ) . '</span><span>' . esc_html( $labels['true'] ) . '</span><span>' . esc_html( $labels['large'] ) . '</span></span></div>';
	return $html;
}

/**
 * Fit summary under the price on product pages.
 */
function weftmark_core_single_fit() {
	global $product;
	if ( $product instanceof WC_Product ) {
		echo weftmark_core_fit_html( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'woocommerce_single_product_summary', 'weftmark_core_single_fit', 12 );

/**
 * Bust cached ratings when reviews change.
 *
 * @param int $comment_id Comment id (optional).
 */
function weftmark_core_flush_rating( $comment_id = 0 ) {
	delete_transient( 'weftmark_store_rating' );
	$comment = $comment_id ? get_comment( $comment_id ) : null;
	if ( $comment ) {
		delete_transient( 'weftmark_fit_' . (int) $comment->comment_post_ID );
	}
}
add_action( 'wp_set_comment_status', 'weftmark_core_flush_rating' );
add_action( 'edit_comment', 'weftmark_core_flush_rating' );
add_action( 'deleted_comment', 'weftmark_core_flush_rating' );

/**
 * Clear a product's fit cache once its new review is saved.
 *
 * @param int $comment_id Comment id.
 */
function weftmark_core_flush_fit_on_post( $comment_id ) {
	weftmark_core_flush_rating( $comment_id );
}
add_action( 'comment_post', 'weftmark_core_flush_fit_on_post', 20 );

/**
 * Store-wide rating summary.
 *
 * @return array avg, count, histogram (5..1 => count), truefit percent
 */
function weftmark_core_store_rating() {
	$cached = get_transient( 'weftmark_store_rating' );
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
	$sum  = 0;
	$n    = 0;
	$fits = 0;
	$true = 0;
	foreach ( $ids as $id ) {
		$r = (int) get_comment_meta( $id, 'rating', true );
		if ( $r >= 1 && $r <= 5 ) {
			$hist[ $r ]++;
			$sum += $r;
			$n++;
		}
		$fit = get_comment_meta( $id, 'wm_fit', true );
		if ( $fit ) {
			$fits++;
			$true += 'true' === $fit ? 1 : 0;
		}
	}
	$data = array(
		'avg'     => $n ? round( $sum / $n, 1 ) : 0,
		'count'   => $n,
		'hist'    => $hist,
		'truefit' => $fits ? round( $true / $fits * 100 ) : 0,
	);
	set_transient( 'weftmark_store_rating', $data, 6 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Review card markup.
 *
 * @param WP_Comment $c Comment.
 * @return string
 */
function weftmark_core_review_card( $c ) {
	$product = wc_get_product( $c->comment_post_ID );
	if ( ! $product ) {
		return '';
	}
	$rating   = (int) get_comment_meta( $c->comment_ID, 'rating', true );
	$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $c->comment_ID );
	$region   = weftmark_core_term_list( $product->get_id(), 'wm_region' );
	$html     = '<article class="wm-review-card">';
	$html    .= '<div class="wm-review-card__top">' . weftmark_core_stars( $rating );
	if ( $verified ) {
		$html .= '<span class="wm-verified">' . esc_html__( 'Verified buyer', 'weftmark-core' ) . '</span>';
	}
	$html .= '</div>';
	$html .= '<blockquote>' . wp_kses_post( wpautop( wp_trim_words( $c->comment_content, 60 ) ) ) . '</blockquote>';
	$html .= weftmark_core_review_meta_line( $c->comment_ID );
	$html .= '<footer><span>' . esc_html( $c->comment_author ) . ' · ' . esc_html( get_comment_date( '', $c ) ) . '</span>';
	$html .= '<a href="' . esc_url( get_permalink( $product->get_id() ) . '#reviews' ) . '">' . esc_html( $product->get_name() ) . ( $region ? ' <small>' . esc_html( $region ) . '</small>' : '' ) . ' →</a></footer>';
	$html .= '</article>';
	return $html;
}

/**
 * [weftmark_reviews per_page="12"] — the review wall.
 *
 * @param array $atts Attributes.
 * @return string
 */
function weftmark_core_reviews_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'per_page' => 12 ), $atts, 'weftmark_reviews' );
	// phpcs:disable WordPress.Security.NonceVerification
	$cat    = isset( $_GET['rcat'] ) ? sanitize_title( wp_unslash( $_GET['rcat'] ) ) : '';
	$region = isset( $_GET['rregion'] ) ? sanitize_title( wp_unslash( $_GET['rregion'] ) ) : '';
	$min    = isset( $_GET['rmin'] ) ? max( 0, min( 5, absint( $_GET['rmin'] ) ) ) : 0;
	$page   = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1;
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
	$tax_query = array();
	if ( $cat ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $cat,
		);
	}
	if ( $region && taxonomy_exists( 'wm_region' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'wm_region',
			'field'    => 'slug',
			'terms'    => $region,
		);
	}
	if ( $tax_query ) {
		$ids              = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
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
	$reviews    = get_comments( $args );
	$count_args = array_merge(
		$args,
		array(
			'count'  => true,
			'number' => 0,
			'offset' => 0,
		)
	);
	$total      = (int) get_comments( $count_args );
	$summary    = weftmark_core_store_rating();
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	$regions    = taxonomy_exists( 'wm_region' ) ? get_terms(
		array(
			'taxonomy'   => 'wm_region',
			'hide_empty' => true,
		)
	) : array();

	ob_start();
	?>
	<div class="wm-review-wall" id="wm-reviews">
		<div class="wm-review-summary">
			<div class="wm-review-summary__score">
				<strong><?php echo esc_html( number_format_i18n( $summary['avg'], 1 ) ); ?></strong>
				<?php echo weftmark_core_stars( $summary['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php /* translators: %s: number of reviews */ ?>
				<span><?php echo esc_html( sprintf( _n( '%s review', '%s reviews from people who wear them', $summary['count'], 'weftmark-core' ), number_format_i18n( $summary['count'] ) ) ); ?></span>
				<?php if ( $summary['truefit'] ) : ?>
					<?php /* translators: %d: percent */ ?>
					<span class="wm-review-summary__fit"><?php echo esc_html( sprintf( __( '%d%% say our sizes run true', 'weftmark-core' ), $summary['truefit'] ) ); ?></span>
				<?php endif; ?>
			</div>
			<ul class="wm-histogram">
				<?php foreach ( $summary['hist'] as $stars => $n ) : ?>
					<?php $pct = $summary['count'] ? round( $n / $summary['count'] * 100 ) : 0; ?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'rmin', $stars, remove_query_arg( 'rpage' ) ) . '#wm-reviews' ); ?>">
							<?php /* translators: %d: stars */ ?>
							<span><?php echo esc_html( sprintf( __( '%d★', 'weftmark-core' ), $stars ) ); ?></span>
							<span class="wm-histogram__bar" style="--wm-pct:<?php echo esc_attr( $pct ); ?>%"></span>
							<span><?php echo esc_html( $pct ); ?>%</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<form class="wm-review-filters" method="get" action="#wm-reviews">
			<?php if ( $regions && ! is_wp_error( $regions ) ) : ?>
				<label for="wm-rregion"><?php esc_html_e( 'Region', 'weftmark-core' ); ?></label>
				<select id="wm-rregion" name="rregion">
					<option value=""><?php esc_html_e( 'All regions', 'weftmark-core' ); ?></option>
					<?php foreach ( $regions as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $region, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>
			<label for="wm-rcat"><?php esc_html_e( 'Garment', 'weftmark-core' ); ?></label>
			<select id="wm-rcat" name="rcat">
				<option value=""><?php esc_html_e( 'Everything', 'weftmark-core' ); ?></option>
				<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $cat, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
			<label for="wm-rmin"><?php esc_html_e( 'Rating', 'weftmark-core' ); ?></label>
			<select id="wm-rmin" name="rmin">
				<option value="0"><?php esc_html_e( 'Any rating', 'weftmark-core' ); ?></option>
				<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
					<?php /* translators: %d: stars */ ?>
					<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $min, $i ); ?>><?php echo esc_html( sprintf( __( '%d★ & up', 'weftmark-core' ), $i ) ); ?></option>
				<?php endfor; ?>
			</select>
			<button type="submit" class="wm-btn wm-btn--small"><?php esc_html_e( 'Filter', 'weftmark-core' ); ?></button>
		</form>

		<?php if ( $reviews ) : ?>
			<div class="wm-review-grid">
				<?php
				foreach ( $reviews as $c ) {
					echo weftmark_core_review_card( $c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php if ( $total > $page * $per ) : ?>
				<p class="wm-center"><a class="wm-btn wm-btn--ghost" href="<?php echo esc_url( add_query_arg( 'rpage', $page + 1 ) . '#wm-reviews' ); ?>"><?php esc_html_e( 'More reviews', 'weftmark-core' ); ?></a></p>
			<?php endif; ?>
		<?php else : ?>
			<p class="wm-notice"><?php esc_html_e( 'No reviews match those filters yet.', 'weftmark-core' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'weftmark_reviews', 'weftmark_core_reviews_shortcode' );

/**
 * Latest high-rated reviews (for the home page).
 *
 * @param int $number Number.
 * @return WP_Comment[]
 */
function weftmark_core_latest_reviews( $number = 3 ) {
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
