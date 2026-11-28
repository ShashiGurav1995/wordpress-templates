<?php
/**
 * Parent reviews: reviews hub shortcode, rating histogram on product pages
 * and a "child's age" field on the WooCommerce review form.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Child age options for reviews.
 *
 * @return array
 */
function lhc_review_age_options() {
	return array(
		'expecting' => __( 'Expecting', 'lullhaven-core' ),
		'0-3'       => __( '0–3 months', 'lullhaven-core' ),
		'3-6'       => __( '3–6 months', 'lullhaven-core' ),
		'6-12'      => __( '6–12 months', 'lullhaven-core' ),
		'12-24'     => __( '1–2 years', 'lullhaven-core' ),
		'24+'       => __( '2 years +', 'lullhaven-core' ),
	);
}

/**
 * Add the child's age select to the review form.
 */
add_filter(
	'woocommerce_product_review_comment_form_args',
	function ( $args ) {
		$field = '<p class="comment-form-lh-age"><label for="lh_child_age">' . esc_html__( 'Your little one’s age when using it (optional)', 'lullhaven-core' ) . '</label><select name="lh_child_age" id="lh_child_age"><option value="">' . esc_html__( 'Prefer not to say', 'lullhaven-core' ) . '</option>';
		foreach ( lhc_review_age_options() as $value => $label ) {
			$field .= '<option value="' . esc_attr( $value ) . '">' . esc_html( $label ) . '</option>';
		}
		$field              .= '</select></p>';
		$args['comment_field'] = $field . $args['comment_field'];
		return $args;
	}
);

add_action(
	'comment_post',
	function ( $comment_id ) {
		if ( empty( $_POST['lh_child_age'] ) || 'product' !== get_post_type( (int) get_comment( $comment_id )->comment_post_ID ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$value = sanitize_text_field( wp_unslash( $_POST['lh_child_age'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( array_key_exists( $value, lhc_review_age_options() ) ) {
			add_comment_meta( $comment_id, 'lh_child_age', $value, true );
		}
	}
);

add_action(
	'woocommerce_review_after_comment_text',
	function ( $comment ) {
		$age     = get_comment_meta( $comment->comment_ID, 'lh_child_age', true );
		$options = lhc_review_age_options();
		if ( $age && isset( $options[ $age ] ) ) {
			/* translators: %s: child age */
			echo '<p class="lh-review-age">' . esc_html( sprintf( __( 'Used with a child aged %s', 'lullhaven-core' ), $options[ $age ] ) ) . '</p>';
		}
	}
);

/**
 * Rating distribution across all products (cached).
 *
 * @return array{avg: float, total: int, counts: int[]}
 */
function lhc_store_review_stats() {
	$stats = get_transient( 'lhc_review_stats' );
	if ( is_array( $stats ) ) {
		return $stats;
	}
	global $wpdb;
	$rows   = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT cm.meta_value AS rating, COUNT(*) AS total
		FROM {$wpdb->comments} c
		INNER JOIN {$wpdb->commentmeta} cm ON c.comment_ID = cm.comment_id
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID
		WHERE cm.meta_key = 'rating' AND c.comment_approved = '1' AND c.comment_type = 'review'
		AND p.post_type = 'product' AND p.post_status = 'publish'
		GROUP BY cm.meta_value"
	);
	$counts = array_fill( 1, 5, 0 );
	foreach ( (array) $rows as $row ) {
		$r = (int) $row->rating;
		if ( $r >= 1 && $r <= 5 ) {
			$counts[ $r ] += (int) $row->total;
		}
	}
	$stats = lhc_build_stats( $counts );
	set_transient( 'lhc_review_stats', $stats, HOUR_IN_SECONDS );
	return $stats;
}
add_action(
	'wp_update_comment_count',
	function () {
		delete_transient( 'lhc_review_stats' );
	}
);

/**
 * Build avg/total from counts.
 *
 * @param array $counts rating => count.
 * @return array
 */
function lhc_build_stats( $counts ) {
	$total = array_sum( $counts );
	$sum   = 0;
	foreach ( $counts as $r => $c ) {
		$sum += $r * $c;
	}
	return array(
		'avg'    => $total ? round( $sum / $total, 1 ) : 0,
		'total'  => $total,
		'counts' => $counts,
	);
}

/**
 * Histogram markup.
 *
 * @param array  $stats   Stats.
 * @param string $heading Heading.
 * @return string
 */
function lhc_histogram( $stats, $heading = '' ) {
	if ( ! $stats['total'] ) {
		return '';
	}
	ob_start();
	?>
	<div class="lh-histogram">
		<div class="lh-histogram__score">
			<?php if ( $heading ) : ?>
				<p class="lh-histogram__heading"><?php echo esc_html( $heading ); ?></p>
			<?php endif; ?>
			<p class="lh-histogram__avg"><?php echo esc_html( number_format_i18n( $stats['avg'], 1 ) ); ?><span>/5</span></p>
			<?php echo lhc_stars( $stats['avg'] ); // phpcs:ignore ?>
			<p class="lh-histogram__total">
				<?php
				/* translators: %s: number of reviews */
				echo esc_html( sprintf( _n( 'Based on %s parent review', 'Based on %s parent reviews', $stats['total'], 'lullhaven-core' ), number_format_i18n( $stats['total'] ) ) );
				?>
			</p>
		</div>
		<ul class="lh-histogram__bars">
			<?php for ( $r = 5; $r >= 1; $r-- ) : ?>
				<?php $pct = $stats['total'] ? round( ( $stats['counts'][ $r ] / $stats['total'] ) * 100 ) : 0; ?>
				<li>
					<span class="lh-histogram__label">
						<?php
						/* translators: %d: star count */
						echo esc_html( sprintf( _n( '%d star', '%d stars', $r, 'lullhaven-core' ), $r ) );
						?>
					</span>
					<span class="lh-histogram__bar" aria-hidden="true"><span style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
					<span class="lh-histogram__pct"><?php echo esc_html( $pct ); ?>%</span>
				</li>
			<?php endfor; ?>
		</ul>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Prefix the product reviews tab with a histogram.
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		if ( isset( $tabs['reviews'] ) ) {
			$original                    = $tabs['reviews']['callback'];
			$tabs['reviews']['callback'] = function () use ( $original ) {
				global $product;
				if ( $product ) {
					$counts = array_fill( 1, 5, 0 );
					foreach ( $product->get_rating_counts() as $rating => $count ) {
						$rating = (int) $rating;
						if ( $rating >= 1 && $rating <= 5 ) {
							$counts[ $rating ] = (int) $count;
						}
					}
					echo lhc_histogram( lhc_build_stats( $counts ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				call_user_func( $original );
			};
		}
		return $tabs;
	},
	99
);

/**
 * Single review card.
 *
 * @param WP_Comment $comment Review.
 * @return string
 */
function lhc_review_card( $comment ) {
	$product  = wc_get_product( $comment->comment_post_ID );
	$rating   = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
	$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $comment->comment_ID );
	$age      = get_comment_meta( $comment->comment_ID, 'lh_child_age', true );
	$ages     = lhc_review_age_options();
	ob_start();
	?>
	<article class="lh-review-card">
		<header class="lh-review-card__head">
			<?php echo lhc_stars( $rating ); // phpcs:ignore ?>
			<time datetime="<?php echo esc_attr( get_comment_date( 'c', $comment ) ); ?>"><?php echo esc_html( get_comment_date( '', $comment ) ); ?></time>
		</header>
		<blockquote class="lh-review-card__text"><?php echo wp_kses_post( wpautop( wp_trim_words( $comment->comment_content, 55 ) ) ); ?></blockquote>
		<footer class="lh-review-card__foot">
			<p class="lh-review-card__author">
				<strong><?php echo esc_html( $comment->comment_author ); ?></strong>
				<?php if ( $verified ) : ?>
					<span class="lh-verified"><?php echo lhc_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Verified buyer', 'lullhaven-core' ); ?></span>
				<?php endif; ?>
				<?php if ( $age && isset( $ages[ $age ] ) ) : ?>
					<span class="lh-review-card__age"><?php echo esc_html( $ages[ $age ] ); ?></span>
				<?php endif; ?>
			</p>
			<?php if ( $product ) : ?>
				<a class="lh-review-card__product" href="<?php echo esc_url( $product->get_permalink() . '#reviews' ); ?>">
					<?php echo $product->get_image( 'thumbnail' ); // phpcs:ignore ?>
					<span><?php echo esc_html( $product->get_name() ); ?></span>
				</a>
			<?php endif; ?>
		</footer>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Get recent reviews.
 *
 * @param int $limit      Number.
 * @param int $min_rating Minimum rating.
 * @return WP_Comment[]
 */
function lhc_get_reviews( $limit = 12, $min_rating = 0 ) {
	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => $limit,
	);
	if ( $min_rating ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'rating',
				'value'   => (int) $min_rating,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		);
	}
	return get_comments( $args );
}

/**
 * Shortcode: [lullhaven_reviews limit="12" min_rating="0" summary="yes" layout="grid|slider"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function lhc_reviews_shortcode( $atts ) {
	if ( ! lhc_wc_active() ) {
		return '';
	}
	$atts    = shortcode_atts(
		array(
			'limit'      => 12,
			'min_rating' => 0,
			'summary'    => 'yes',
			'layout'     => 'grid',
		),
		$atts,
		'lullhaven_reviews'
	);
	$reviews = lhc_get_reviews( absint( $atts['limit'] ), absint( $atts['min_rating'] ) );
	ob_start();
	echo '<div class="lh-reviews lh-reviews--' . esc_attr( sanitize_key( $atts['layout'] ) ) . '">';
	if ( 'yes' === $atts['summary'] ) {
		echo lhc_histogram( lhc_store_review_stats(), __( 'What parents say', 'lullhaven-core' ) ); // phpcs:ignore
	}
	if ( $reviews ) {
		echo '<div class="lh-reviews__list">';
		foreach ( $reviews as $comment ) {
			echo lhc_review_card( $comment ); // phpcs:ignore
		}
		echo '</div>';
	} else {
		echo '<p class="lh-muted">' . esc_html__( 'Reviews from parents will appear here once customers start sharing.', 'lullhaven-core' ) . '</p>';
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'lullhaven_reviews', 'lhc_reviews_shortcode' );
