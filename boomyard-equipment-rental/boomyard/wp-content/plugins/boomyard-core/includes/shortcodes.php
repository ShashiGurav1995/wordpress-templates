<?php
/**
 * Shortcodes for the SEO landing pages: hire cost calculator, rate guide, comparison, reviews hub, booking hub.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Median of numbers.
 *
 * @param float[] $nums Numbers.
 * @return float
 */
function boomyard_median( $nums ) {
	$nums = array_values( array_filter( array_map( 'floatval', $nums ) ) );
	$n    = count( $nums );
	if ( ! $n ) {
		return 0;
	}
	sort( $nums );
	return $n % 2 ? $nums[ intdiv( $n, 2 ) ] : ( $nums[ $n / 2 - 1 ] + $nums[ $n / 2 ] ) / 2;
}

/**
 * Rate guide rows per machine type (child categories, or top-level ones without children), from live listings. Cached for an hour.
 *
 * @return array
 */
function boomyard_price_guide() {
	$cached = get_transient( 'by_rate_guide' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$rows  = array();
	$terms = get_terms( array( 'taxonomy' => 'by_category', 'hide_empty' => false, 'orderby' => 'term_order' ) );
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		if ( ! $term->parent && get_term_children( $term->term_id, 'by_category' ) ) {
			continue;
		}
		$ids = get_posts(
			array(
				'post_type'   => 'by_listing',
				'post_status' => 'publish',
				'numberposts' => 500,
				'fields'      => 'ids',
				'tax_query'   => array( array( 'taxonomy' => 'by_category', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( ! $ids ) {
			continue;
		}
		$day = $week = $month = $delivery = $conds = array(); // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments
		foreach ( $ids as $id ) {
			$l          = boomyard_listing( $id );
			$r          = boomyard_rates( $l );
			$day[]      = $r['day'];
			$week[]     = $r['week'];
			$month[]    = $r['month'];
			$delivery[] = 'pickup' === $l['fulfil'] ? 0 : $l['delivery_fee'];
			$conds[]    = $l['condition'];
		}
		$counts = array_count_values( array_filter( $conds ) );
		$parent = $term->parent ? get_term( $term->parent, 'by_category' ) : null;
		$rows[] = array(
			'term'     => $term,
			'parent'   => $parent && ! is_wp_error( $parent ) ? $parent->name : '',
			'count'    => count( $ids ),
			'median'   => boomyard_median( $day ),
			'week'     => boomyard_median( $week ),
			'month'    => boomyard_median( $month ),
			'delivery' => boomyard_median( array_filter( $delivery ) ),
			'min'      => min( $day ),
			'max'      => max( $day ),
			'common'   => $counts ? array_search( max( $counts ), $counts, true ) : '',
		);
	}
	set_transient( 'by_rate_guide', $rows, HOUR_IN_SECONDS );
	return $rows;
}
add_action(
	'save_post_by_listing',
	function () {
		delete_transient( 'by_rate_guide' );
	}
);

/**
 * [boomyard_price_guide] — typical hire rates by machine type.
 *
 * @return string
 */
function boomyard_price_guide_shortcode() {
	$rows = boomyard_price_guide();
	if ( ! $rows ) {
		return '<p class="by-empty-line">' . esc_html__( 'The rate guide fills in as owners list machines.', 'boomyard-core' ) . '</p>';
	}
	ob_start();
	?>
	<div class="by-table-wrap">
	<table class="by-table by-guide">
		<caption class="screen-reader-text"><?php esc_html_e( 'Construction equipment hire rates by machine type', 'boomyard-core' ); ?></caption>
		<thead><tr>
			<th scope="col"><?php esc_html_e( 'Machine', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Typical day rate', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Week', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( '4 weeks', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Day-rate range', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Delivery', 'boomyard-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Listed now', 'boomyard-core' ); ?></th>
		</tr></thead>
		<tbody>
		<?php foreach ( $rows as $r ) : ?>
			<tr>
				<th scope="row"><a href="<?php echo esc_url( get_term_link( $r['term'] ) ); ?>"><?php echo esc_html( $r['term']->name ); ?></a><?php if ( $r['parent'] ) : ?><br><span class="by-muted"><?php echo esc_html( $r['parent'] ); ?></span><?php endif; ?></th>
				<td data-label="<?php esc_attr_e( 'Typical day rate', 'boomyard-core' ); ?>"><strong><?php echo esc_html( boomyard_money( round( $r['median'] ) ) ); ?></strong></td>
				<td data-label="<?php esc_attr_e( 'Week', 'boomyard-core' ); ?>"><?php echo esc_html( boomyard_money( round( $r['week'] ) ) ); ?></td>
				<td data-label="<?php esc_attr_e( '4 weeks', 'boomyard-core' ); ?>"><?php echo esc_html( boomyard_money( round( $r['month'] ) ) ); ?></td>
				<td data-label="<?php esc_attr_e( 'Day-rate range', 'boomyard-core' ); ?>"><?php echo esc_html( boomyard_money( $r['min'] ) . ' – ' . boomyard_money( $r['max'] ) ); ?></td>
				<td data-label="<?php esc_attr_e( 'Delivery', 'boomyard-core' ); ?>"><?php echo $r['delivery'] ? esc_html( boomyard_money( round( $r['delivery'] ) ) ) : '<span class="by-muted">' . esc_html__( 'Pickup only', 'boomyard-core' ) . '</span>'; ?></td>
				<td data-label="<?php esc_attr_e( 'Listed now', 'boomyard-core' ); ?>"><?php echo esc_html( number_format_i18n( $r['count'] ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<p class="by-help"><?php esc_html_e( 'Typical rates are medians of machines listed on Boomyard, updated every hour. Weekly and 4-week figures use the owner’s own rates where set. Size class, age, hours and attachments move rates a lot, so compare like with like.', 'boomyard-core' ); ?></p>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_price_guide', 'boomyard_price_guide_shortcode' );

/**
 * [boomyard_fee_calculator]
 *
 * @return string
 */
function boomyard_fee_calculator_shortcode() {
	ob_start();
	?>
	<form class="by-calc by-panel" data-by-calc onsubmit="return false">
		<div class="by-grid-2">
			<p class="by-field"><label for="by-calc-price"><?php esc_html_e( 'Your day rate', 'boomyard-core' ); ?></label>
				<span class="by-input-money"><span><?php echo esc_html( boomyard_setting( 'currency' ) ); ?></span><input id="by-calc-price" type="number" min="0" step="1" value="280" data-by-fee-input></span></p>
			<p class="by-field"><label for="by-calc-days"><?php esc_html_e( 'Days on hire a month', 'boomyard-core' ); ?></label>
				<input id="by-calc-days" type="number" min="1" max="31" step="1" value="12" data-by-fee-days></p>
		</div>
		<div class="by-calc__out" data-by-fee-out aria-live="polite"></div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_fee_calculator', 'boomyard_fee_calculator_shortcode' );

/**
 * [boomyard_compare] — side-by-side listings from ?ids=1,2,3 or a default set.
 *
 * @param array $atts family (category slug), limit.
 * @return string
 */
function boomyard_compare_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'family' => '',
			'limit'  => 4,
		),
		$atts
	);
	$ids  = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
	$fam  = isset( $_GET['family'] ) ? sanitize_title( wp_unslash( $_GET['family'] ) ) : $atts['family']; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $ids ) {
		$args = array(
			'post_type'   => 'by_listing',
			'post_status' => 'publish',
			'numberposts' => (int) $atts['limit'],
			'fields'      => 'ids',
			'orderby'     => 'meta_value_num',
			'meta_key'    => '_by_views', // phpcs:ignore WordPress.DB.SlowDBQuery
		);
		if ( ! $fam ) {
			$terms = get_terms( array( 'taxonomy' => 'by_category', 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC', 'number' => 1 ) );
			$fam   = $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : '';
		}
		if ( $fam ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'by_category', 'field' => 'slug', 'terms' => $fam ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$ids = get_posts( $args );
	}
	$ids = array_values( array_filter( $ids, static function ( $id ) {
		return 'by_listing' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	} ) );

	ob_start();
	$families = get_terms( array( 'taxonomy' => 'by_category', 'parent' => 0, 'hide_empty' => true ) );
	if ( $families && ! is_wp_error( $families ) ) {
		echo '<nav class="by-filters-inline" aria-label="' . esc_attr__( 'Compare by category', 'boomyard-core' ) . '">';
		foreach ( $families as $t ) {
			printf( '<a class="by-chip" href="%1$s" %2$s>%3$s</a>', esc_url( add_query_arg( 'family', $t->slug, remove_query_arg( 'ids' ) ) ), ( $fam === $t->slug && empty( $_GET['ids'] ) ) ? 'aria-current="true"' : '', esc_html( $t->name ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		echo '</nav>';
	}
	if ( count( $ids ) < 2 ) {
		echo '<p class="by-empty-line">' . esc_html__( 'Pick at least two machines to compare. Tick Compare on any listing card.', 'boomyard-core' ) . '</p>';
		return ob_get_clean();
	}
	$data = array();
	foreach ( $ids as $id ) {
		$data[ $id ] = boomyard_listing( $id );
	}
	$prices = wp_list_pluck( $data, 'price' );
	$best_p = min( $prices );
	$weeks  = array();
	foreach ( $data as $id => $l ) {
		$weeks[ $id ] = boomyard_rates( $l )['week'];
	}
	$best_w = min( $weeks );
	$conds  = boomyard_conditions();
	$grades = array();
	foreach ( $data as $id => $l ) {
		$grades[ $id ] = $conds[ $l['condition'] ]['grade'] ?? 0;
	}
	$best_c  = max( $grades );
	$hours   = array_filter( wp_list_pluck( $data, 'hours' ) );
	$best_h  = $hours ? min( $hours ) : -1;
	$ratings = array();
	foreach ( $ids as $id ) {
		$ratings[ $id ] = boomyard_rating( (int) get_post_field( 'post_author', $id ) )['avg'];
	}
	$best_r = max( $ratings );
	$best   = static function ( $text ) {
		return ' <span class="by-best">' . esc_html( $text ) . '</span>';
	};
	$rows   = array(
		__( 'Day rate', 'boomyard-core' )        => static function ( $id, $l ) use ( $best_p, $best ) {
			return '<strong>' . esc_html( boomyard_money( $l['price'] ) ) . '</strong>' . ( $l['price'] == $best_p ? $best( __( 'Lowest', 'boomyard-core' ) ) : '' ); // phpcs:ignore Universal.Operators.StrictComparisons
		},
		__( 'Week rate', 'boomyard-core' )       => static function ( $id, $l ) use ( $weeks, $best_w, $best ) {
			return esc_html( boomyard_money( $weeks[ $id ] ) ) . ( $weeks[ $id ] == $best_w ? $best( __( 'Lowest', 'boomyard-core' ) ) : '' ); // phpcs:ignore Universal.Operators.StrictComparisons
		},
		__( 'Condition', 'boomyard-core' )       => static function ( $id, $l ) use ( $grades, $best_c, $best ) {
			return '<span class="by-tag by-tag--' . esc_attr( $l['condition'] ) . '">' . esc_html( boomyard_condition_label( $l['condition'] ) ) . '</span>' . ( $grades[ $id ] === $best_c ? $best( __( 'Best', 'boomyard-core' ) ) : '' );
		},
		__( 'Year and hours', 'boomyard-core' )  => static function ( $id, $l ) use ( $best_h, $best ) {
			$t = trim( ( $l['year'] ? $l['year'] : '' ) . ( $l['hours'] ? ' · ' . sprintf( /* translators: %s: hours */ __( '%s h', 'boomyard-core' ), number_format_i18n( $l['hours'] ) ) : '' ), ' ·' );
			return ( $t ? esc_html( $t ) : '–' ) . ( $l['hours'] && $l['hours'] === $best_h ? $best( __( 'Fewest hours', 'boomyard-core' ) ) : '' );
		},
		__( 'Make and model', 'boomyard-core' )  => static function ( $id, $l ) {
			$make = wp_get_post_terms( $id, 'by_make', array( 'fields' => 'names' ) );
			$t    = trim( ( $make && ! is_wp_error( $make ) ? $make[0] : '' ) . ' ' . $l['model'] );
			return esc_html( $t ? $t : '–' );
		},
		__( 'Key spec', 'boomyard-core' )        => static function ( $id, $l ) {
			$specs = boomyard_parse_specs( $l['specs'] );
			return $specs ? esc_html( $specs[0][0] . ': ' . $specs[0][1] ) : '–';
		},
		__( 'Delivery', 'boomyard-core' )        => static function ( $id, $l ) {
			$t = boomyard_fulfilment_options()[ $l['fulfil'] ] ?? '';
			if ( 'pickup' !== $l['fulfil'] ) {
				$t .= ', ' . ( $l['delivery_fee'] > 0 ? boomyard_money( $l['delivery_fee'] ) : __( 'free delivery', 'boomyard-core' ) );
				if ( $l['radius'] ) {
					/* translators: %d: miles */
					$t .= ' ' . sprintf( __( 'within %d mi', 'boomyard-core' ), $l['radius'] );
				}
			}
			return esc_html( $t );
		},
		__( 'Yard', 'boomyard-core' )            => static function ( $id, $l ) {
			return esc_html( $l['city'] );
		},
		__( 'Booking', 'boomyard-core' )         => static function ( $id, $l ) {
			$t = array( $l['instant'] ? __( 'Instant book', 'boomyard-core' ) : __( 'Owner approves', 'boomyard-core' ) );
			if ( $l['min_days'] > 1 ) {
				/* translators: %d: days */
				$t[] = sprintf( __( '%d-day minimum', 'boomyard-core' ), $l['min_days'] );
			}
			if ( $l['quotes'] ) {
				$t[] = __( 'long-term quotes', 'boomyard-core' );
			}
			return esc_html( implode( ', ', $t ) );
		},
		__( 'Operator', 'boomyard-core' )        => static function ( $id, $l ) {
			/* translators: %s: day rate */
			return $l['operator'] && $l['operator_day'] > 0 ? esc_html( sprintf( __( 'Available, %s a day', 'boomyard-core' ), boomyard_money( $l['operator_day'] ) ) ) : esc_html__( 'Self-drive only', 'boomyard-core' );
		},
		__( 'Deposit', 'boomyard-core' )         => static function ( $id, $l ) {
			return $l['deposit'] > 0 ? esc_html( boomyard_money( $l['deposit'] ) ) : esc_html__( 'None', 'boomyard-core' );
		},
		__( 'Owner rating', 'boomyard-core' )    => static function ( $id ) use ( $ratings, $best_r, $best ) {
			$r = boomyard_rating( (int) get_post_field( 'post_author', $id ) );
			return $r['count'] ? boomyard_stars( $r['avg'], $r['count'] ) . ( $ratings[ $id ] == $best_r ? $best( __( 'Top', 'boomyard-core' ) ) : '' ) : '<span class="by-muted">' . esc_html__( 'No reviews yet', 'boomyard-core' ) . '</span>'; // phpcs:ignore Universal.Operators.StrictComparisons
		},
	);
	?>
	<div class="by-table-wrap by-compare-wrap">
		<table class="by-compare">
			<thead><tr><td></td>
				<?php foreach ( $ids as $id ) : ?>
					<th scope="col"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo get_the_post_thumbnail( $id, 'by-card' ); ?><span><?php echo esc_html( get_the_title( $id ) ); ?></span></a></th>
				<?php endforeach; ?>
			</tr></thead>
			<tbody>
				<?php foreach ( $rows as $label => $cb ) : ?>
					<tr><th scope="row"><?php echo esc_html( $label ); ?></th>
						<?php foreach ( $ids as $id ) : ?>
							<td><?php echo $cb( $id, $data[ $id ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr><td></td><?php foreach ( $ids as $id ) : ?><td><a class="by-btn by-btn--small" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php esc_html_e( 'View listing', 'boomyard-core' ); ?></a></td><?php endforeach; ?></tr>
			</tbody>
		</table>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_compare', 'boomyard_compare_shortcode' );

/**
 * [boomyard_reviews per_page="12"] — all reviews with a star filter.
 *
 * @param array $atts per_page.
 * @return string
 */
function boomyard_reviews_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'per_page' => 12 ), $atts );
	$stars = isset( $_GET['stars'] ) ? min( 5, absint( $_GET['stars'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$who   = isset( $_GET['who'] ) ? sanitize_key( $_GET['who'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$page  = max( 1, isset( $_GET['rp'] ) ? absint( $_GET['rp'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$role  = 'pros' === $who ? array( 'pro' ) : ( 'sellers' === $who ? array( 'seller' ) : array( 'seller', 'pro' ) );
	$res   = boomyard_get_reviews(
		array(
			'stars'    => $stars,
			'role'     => $role,
			'per_page' => (int) $atts['per_page'],
			'page'     => $page,
		)
	);
	$break = boomyard_star_breakdown( 0, $role );
	$total = array_sum( $break );
	$avg   = $total ? array_sum( array_map( static function ( $s, $c ) { return $s * $c; }, array_keys( $break ), $break ) ) / $total : 0;
	ob_start();
	?>
	<div class="by-reviews-hub">
		<aside class="by-reviews-hub__summary by-panel">
			<p class="by-big-rating"><?php echo esc_html( number_format_i18n( $avg, 1 ) ); ?></p>
			<?php echo boomyard_stars( $avg ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="by-muted"><?php /* translators: %s: count */ echo esc_html( sprintf( _n( 'From %s completed booking', 'From %s completed bookings', $total, 'boomyard-core' ), number_format_i18n( $total ) ) ); ?></p>
			<ul class="by-bars">
				<?php foreach ( $break as $s => $c ) : ?>
					<li><a href="<?php echo esc_url( add_query_arg( array( 'stars' => $s, 'rp' => false ) ) ); ?>" <?php echo $stars === $s ? 'aria-current="true"' : ''; ?>>
						<span><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $s, 'boomyard-core' ), $s ) ); ?></span>
						<span class="by-bar"><span style="width:<?php echo esc_attr( $total ? round( $c / $total * 100 ) : 0 ); ?>%"></span></span>
						<span><?php echo esc_html( $c ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $stars ) : ?><p><a href="<?php echo esc_url( remove_query_arg( array( 'stars', 'rp' ) ) ); ?>"><?php esc_html_e( 'Show all ratings', 'boomyard-core' ); ?></a></p><?php endif; ?>
			<p class="by-help"><?php esc_html_e( 'Only members who completed a hire or job can review each other. We do not edit or remove reviews for being negative.', 'boomyard-core' ); ?></p>
		</aside>
		<div class="by-reviews-hub__list">
			<nav class="by-filters-inline" aria-label="<?php esc_attr_e( 'Filter reviews', 'boomyard-core' ); ?>">
				<?php foreach ( array( '' => __( 'Owners and operators', 'boomyard-core' ), 'sellers' => __( 'Equipment owners', 'boomyard-core' ), 'pros' => __( 'Operators and services', 'boomyard-core' ) ) as $k => $v ) : ?>
					<a class="by-chip" href="<?php echo esc_url( add_query_arg( array( 'who' => $k ? $k : false, 'rp' => false ) ) ); ?>" <?php echo $who === $k ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $v ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php
			if ( ! $res['rows'] ) {
				echo '<p class="by-empty-line">' . esc_html__( 'No reviews match this filter yet.', 'boomyard-core' ) . '</p>';
			}
			foreach ( $res['rows'] as $r ) {
				boomyard_render_review( $r, true );
			}
			$pages = (int) ceil( $res['total'] / (int) $atts['per_page'] );
			if ( $pages > 1 ) {
				echo '<nav class="by-pager" aria-label="' . esc_attr__( 'Review pages', 'boomyard-core' ) . '">';
				for ( $i = 1; $i <= $pages; $i++ ) {
					printf( '<a href="%1$s" %2$s>%3$d</a>', esc_url( add_query_arg( 'rp', $i ) ), $i === $page ? 'aria-current="page"' : '', (int) $i );
				}
				echo '</nav>';
			}
			?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_reviews', 'boomyard_reviews_shortcode' );

/**
 * Bookable listings with a given option switched on.
 *
 * @param string $what instant|viewing|operator|quotes.
 * @param int    $n    Count.
 * @return int[]
 */
function boomyard_tryable_listings( $what = 'instant', $n = 8 ) {
	return get_posts(
		array(
			'post_type'   => 'by_listing',
			'post_status' => 'publish',
			'numberposts' => $n,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_by_' . sanitize_key( $what ), 'value' => 1 ),
				array(
					'relation' => 'OR',
					array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ),
					array( 'key' => '_by_paused', 'value' => '1', 'compare' => '!=' ),
				),
			),
		)
	);
}
