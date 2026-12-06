<?php
/**
 * Reviews: a "Did this part fix it?" answer on every product review, fixed-it
 * rates, and a store-wide review hub. [fettlebox_reviews]
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add "Did it fix it?" and "Model" fields to the WooCommerce review form.
 *
 * @param array $args Comment form args.
 * @return array
 */
function fettlebox_core_review_form_fields( $args ) {
	$html  = '<fieldset class="fb-fixed-field"><legend>' . esc_html__( 'Did this part fix the problem?', 'fettlebox-core' ) . '</legend>';
	$html .= '<label><input type="radio" name="fb_fixed" value="yes"> ' . esc_html__( 'Yes, fixed', 'fettlebox-core' ) . '</label> ';
	$html .= '<label><input type="radio" name="fb_fixed" value="no"> ' . esc_html__( 'No, still broken', 'fettlebox-core' ) . '</label> ';
	$html .= '<label><input type="radio" name="fb_fixed" value="" checked> ' . esc_html__( 'Not fitted yet', 'fettlebox-core' ) . '</label></fieldset>';
	$html .= '<p class="comment-form-fb-model"><label for="fb_review_model">' . esc_html__( 'Your model number (optional)', 'fettlebox-core' ) . '</label><input id="fb_review_model" name="fb_review_model" type="text" maxlength="40" value="' . esc_attr( fettlebox_core_current_model() ) . '"></p>';
	$args['comment_field'] = $html . ( isset( $args['comment_field'] ) ? $args['comment_field'] : '' );
	return $args;
}
add_filter( 'woocommerce_product_review_comment_form_args', 'fettlebox_core_review_form_fields' );

/**
 * Save the extra review fields.
 *
 * @param int $comment_id Comment ID.
 */
function fettlebox_core_save_review_fields( $comment_id ) {
	$comment = get_comment( $comment_id );
	if ( ! $comment || 'product' !== get_post_type( $comment->comment_post_ID ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- core comment form.
	$fixed = isset( $_POST['fb_fixed'] ) ? sanitize_key( wp_unslash( $_POST['fb_fixed'] ) ) : '';
	if ( in_array( $fixed, array( 'yes', 'no' ), true ) ) {
		add_comment_meta( $comment_id, 'fb_fixed', $fixed, true );
	}
	$model = isset( $_POST['fb_review_model'] ) ? sanitize_text_field( wp_unslash( $_POST['fb_review_model'] ) ) : '';
	// phpcs:enable
	if ( '' !== $model ) {
		add_comment_meta( $comment_id, 'fb_model', substr( $model, 0, 40 ), true );
	}
	fettlebox_core_flush_review_stats( $comment_id );
}
add_action( 'comment_post', 'fettlebox_core_save_review_fields', 20 );

/**
 * Badges under the review text.
 *
 * @param WP_Comment $comment Comment.
 */
function fettlebox_core_review_badges( $comment ) {
	$fixed = get_comment_meta( $comment->comment_ID, 'fb_fixed', true );
	$model = get_comment_meta( $comment->comment_ID, 'fb_model', true );
	if ( ! $fixed && ! $model ) {
		return;
	}
	echo '<p class="fb-review-badges">';
	if ( 'yes' === $fixed ) {
		echo '<span class="fb-badge fb-badge--ok">' . esc_html__( 'Fixed it', 'fettlebox-core' ) . '</span> ';
	} elseif ( 'no' === $fixed ) {
		echo '<span class="fb-badge fb-badge--warn">' . esc_html__( 'Did not fix it', 'fettlebox-core' ) . '</span> ';
	}
	if ( $model ) {
		/* translators: %s: model number */
		echo '<span class="fb-badge">' . esc_html( sprintf( __( 'Model %s', 'fettlebox-core' ), strtoupper( $model ) ) ) . '</span>';
	}
	echo '</p>';
}
add_action( 'woocommerce_review_after_comment_text', 'fettlebox_core_review_badges' );

/**
 * Fixed-it rate for a product.
 *
 * @param int $product_id Product.
 * @return array{pct:int,yes:int,total:int}|null Null when no one has answered.
 */
function fettlebox_core_fixed_rate( $product_id ) {
	$stats = get_post_meta( $product_id, '_fb_fixed_stats', true );
	if ( ! is_array( $stats ) ) {
		$yes   = 0;
		$total = 0;
		$ids   = get_comments(
			array(
				'post_id' => $product_id,
				'status'  => 'approve',
				'type'    => 'review',
				'fields'  => 'ids',
			)
		);
		foreach ( $ids as $cid ) {
			$f = get_comment_meta( $cid, 'fb_fixed', true );
			if ( 'yes' === $f ) {
				++$yes;
				++$total;
			} elseif ( 'no' === $f ) {
				++$total;
			}
		}
		$stats = array(
			'yes'   => $yes,
			'total' => $total,
		);
		update_post_meta( $product_id, '_fb_fixed_stats', $stats );
	}
	if ( empty( $stats['total'] ) ) {
		return null;
	}
	return array(
		'pct'   => (int) round( 100 * $stats['yes'] / $stats['total'] ),
		'yes'   => (int) $stats['yes'],
		'total' => (int) $stats['total'],
	);
}

/**
 * Clear cached stats when a review changes.
 *
 * @param int|WP_Comment $comment Comment or ID.
 */
function fettlebox_core_flush_review_stats( $comment ) {
	$comment = get_comment( $comment );
	if ( $comment && 'product' === get_post_type( $comment->comment_post_ID ) ) {
		delete_post_meta( $comment->comment_post_ID, '_fb_fixed_stats' );
	}
	delete_transient( 'fettlebox_core_review_totals' );
}
add_action( 'edit_comment', 'fettlebox_core_flush_review_stats' );
add_action( 'deleted_comment', 'fettlebox_core_flush_review_stats' );
add_action( 'trashed_comment', 'fettlebox_core_flush_review_stats' );
add_action(
	'transition_comment_status',
	function ( $new, $old, $comment ) {
		fettlebox_core_flush_review_stats( $comment );
	},
	10,
	3
);

/**
 * Store-wide review totals.
 *
 * @return array{count:int,avg:float,stars:array<int,int>,fixed_pct:int|null}
 */
function fettlebox_core_review_totals() {
	$t = get_transient( 'fettlebox_core_review_totals' );
	if ( is_array( $t ) ) {
		return $t;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows  = $wpdb->get_results(
		"SELECT CAST(m.meta_value AS UNSIGNED) AS r, COUNT(*) AS n
		FROM {$wpdb->comments} c
		JOIN {$wpdb->commentmeta} m ON m.comment_id = c.comment_ID AND m.meta_key = 'rating'
		JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product' AND p.post_status = 'publish'
		WHERE c.comment_approved = '1' AND c.comment_parent = 0
		GROUP BY r"
	);
	$stars = array(
		5 => 0,
		4 => 0,
		3 => 0,
		2 => 0,
		1 => 0,
	);
	$sum   = 0;
	$count = 0;
	foreach ( $rows as $row ) {
		$r = (int) $row->r;
		if ( $r >= 1 && $r <= 5 ) {
			$stars[ $r ] += (int) $row->n;
			$sum         += $r * (int) $row->n;
			$count       += (int) $row->n;
		}
	}
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$fixed = $wpdb->get_results(
		"SELECT m.meta_value AS v, COUNT(*) AS n FROM {$wpdb->commentmeta} m
		JOIN {$wpdb->comments} c ON c.comment_ID = m.comment_id AND c.comment_approved = '1'
		WHERE m.meta_key = 'fb_fixed' GROUP BY m.meta_value",
		OBJECT_K
	);
	$fy = isset( $fixed['yes'] ) ? (int) $fixed['yes']->n : 0;
	$fn = isset( $fixed['no'] ) ? (int) $fixed['no']->n : 0;

	$t = array(
		'count'     => $count,
		'avg'       => $count ? round( $sum / $count, 1 ) : 0.0,
		'stars'     => $stars,
		'fixed_pct' => ( $fy + $fn ) ? (int) round( 100 * $fy / ( $fy + $fn ) ) : null,
	);
	set_transient( 'fettlebox_core_review_totals', $t, HOUR_IN_SECONDS );
	return $t;
}

/**
 * [fettlebox_reviews] review hub.
 *
 * @param array $atts per_page.
 * @return string
 */
function fettlebox_core_reviews_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'per_page' => 12 ), $atts, 'fettlebox_reviews' );
	$per   = max( 3, min( 48, (int) $atts['per_page'] ) );
	$stars = isset( $_GET['stars'] ) ? absint( $_GET['stars'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$fixed = isset( $_GET['fixed'] ) && 'yes' === $_GET['fixed']; // phpcs:ignore WordPress.Security.NonceVerification
	$paged = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$tot   = fettlebox_core_review_totals();
	$base  = get_permalink();

	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'parent'    => 0,
		'number'    => $per,
		'offset'    => ( $paged - 1 ) * $per,
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	);
	$mq = array();
	if ( $stars >= 1 && $stars <= 5 ) {
		$mq[] = array(
			'key'   => 'rating',
			'value' => $stars,
		);
	}
	if ( $fixed ) {
		$mq[] = array(
			'key'   => 'fb_fixed',
			'value' => 'yes',
		);
	}
	if ( $mq ) {
		$args['meta_query'] = $mq; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$reviews     = get_comments( $args );
	$count_args  = array_merge( $args, array( 'count' => true, 'number' => 0, 'offset' => 0 ) );
	$total_found = (int) get_comments( $count_args );
	$pages       = (int) ceil( $total_found / $per );

	ob_start();
	?>
	<div class="fb-reviews" id="reviews">
		<div class="fb-reviews__summary">
			<div class="fb-reviews__score">
				<span class="fb-reviews__avg"><?php echo esc_html( number_format_i18n( $tot['avg'], 1 ) ); ?></span>
				<?php echo function_exists( 'wc_get_rating_html' ) ? wc_get_rating_html( $tot['avg'], $tot['count'] ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php /* translators: %s: number of reviews */ ?>
				<span class="fb-reviews__count"><?php echo esc_html( sprintf( _n( '%s review', '%s reviews', $tot['count'], 'fettlebox-core' ), number_format_i18n( $tot['count'] ) ) ); ?></span>
				<?php if ( null !== $tot['fixed_pct'] ) : ?>
					<?php /* translators: %d: percent */ ?>
					<span class="fb-reviews__fixed"><?php echo esc_html( sprintf( __( '%d%% say the part fixed it', 'fettlebox-core' ), $tot['fixed_pct'] ) ); ?></span>
				<?php endif; ?>
			</div>
			<ul class="fb-reviews__bars">
				<?php foreach ( $tot['stars'] as $s => $n ) : $pct = $tot['count'] ? round( 100 * $n / $tot['count'] ) : 0; ?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'stars', $s, $base ) . '#reviews' ); ?>" class="<?php echo $stars === $s ? 'is-active' : ''; ?>">
							<?php /* translators: %d: star count */ ?>
							<span class="fb-bar__label"><?php echo esc_html( sprintf( _n( '%d star', '%d stars', $s, 'fettlebox-core' ), $s ) ); ?></span>
							<span class="fb-bar"><span style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
							<span class="fb-bar__n"><?php echo esc_html( number_format_i18n( $n ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="fb-reviews__filters">
				<a class="fb-chip<?php echo ( ! $stars && ! $fixed ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $base . '#reviews' ); ?>"><?php esc_html_e( 'All', 'fettlebox-core' ); ?></a>
				<a class="fb-chip<?php echo $fixed ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'fixed', 'yes', $base ) . '#reviews' ); ?>"><?php esc_html_e( 'Fixed it', 'fettlebox-core' ); ?></a>
			</div>
		</div>

		<?php if ( ! $reviews ) : ?>
			<p class="fb-empty"><?php esc_html_e( 'No reviews match that filter yet.', 'fettlebox-core' ); ?></p>
		<?php else : ?>
			<ol class="fb-reviews__list">
				<?php
				foreach ( $reviews as $r ) :
					$rating  = (int) get_comment_meta( $r->comment_ID, 'rating', true );
					$product = wc_get_product( $r->comment_post_ID );
					$replies = get_comments(
						array(
							'parent' => $r->comment_ID,
							'status' => 'approve',
						)
					);
					?>
					<li class="fb-review">
						<header class="fb-review__head">
							<?php echo $rating ? wc_get_rating_html( $rating ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php if ( $product ) : ?>
								<a class="fb-review__product" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
							<?php endif; ?>
						</header>
						<div class="fb-review__text"><?php echo wp_kses_post( wpautop( $r->comment_content ) ); ?></div>
						<?php fettlebox_core_review_badges( $r ); ?>
						<footer class="fb-review__meta">
							<strong><?php echo esc_html( $r->comment_author ); ?></strong>
							<?php if ( function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $r->comment_ID ) ) : ?>
								<span class="fb-badge fb-badge--ok"><?php esc_html_e( 'Verified buyer', 'fettlebox-core' ); ?></span>
							<?php endif; ?>
							<time datetime="<?php echo esc_attr( get_comment_date( 'c', $r ) ); ?>"><?php echo esc_html( get_comment_date( '', $r ) ); ?></time>
						</footer>
						<?php foreach ( $replies as $reply ) : ?>
							<div class="fb-review__reply">
								<?php /* translators: %s: site name */ ?>
								<strong><?php echo esc_html( sprintf( __( 'Reply from %s', 'fettlebox-core' ), get_bloginfo( 'name' ) ) ); ?></strong>
								<?php echo wp_kses_post( wpautop( $reply->comment_content ) ); ?>
							</div>
						<?php endforeach; ?>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php if ( $pages > 1 ) : ?>
				<nav class="fb-pager" aria-label="<?php esc_attr_e( 'Review pages', 'fettlebox-core' ); ?>">
					<?php for ( $i = 1; $i <= $pages; $i++ ) : ?>
						<a href="<?php echo esc_url( add_query_arg( 'rpage', $i ) . '#reviews' ); ?>" class="<?php echo $i === $paged ? 'is-active' : ''; ?>" <?php echo $i === $paged ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $i ); ?></a>
					<?php endfor; ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fettlebox_reviews', 'fettlebox_core_reviews_shortcode' );
