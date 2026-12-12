<?php
/**
 * Shortcodes for the SEO landing pages: fee calculator, price guide, comparison, reviews hub, booking hub.
 *
 * @package ResonestCore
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
function resonest_median( $nums ) {
	$nums = array_values( array_filter( array_map( 'floatval', $nums ) ) );
	$n    = count( $nums );
	if ( ! $n ) {
		return 0;
	}
	sort( $nums );
	return $n % 2 ? $nums[ intdiv( $n, 2 ) ] : ( $nums[ $n / 2 - 1 ] + $nums[ $n / 2 ] ) / 2;
}

/**
 * Price guide rows per top-level family, from live and sold listings. Cached for an hour.
 *
 * @return array
 */
function resonest_price_guide() {
	$cached = get_transient( 'rn_price_guide' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$rows = array();
	foreach ( get_terms( array( 'taxonomy' => 'rn_family', 'parent' => 0, 'hide_empty' => false ) ) as $term ) {
		$ids = get_posts(
			array(
				'post_type'   => 'rn_listing',
				'post_status' => 'publish',
				'numberposts' => 500,
				'fields'      => 'ids',
				'tax_query'   => array( array( 'taxonomy' => 'rn_family', 'terms' => $term->term_id, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$asking = array();
		$sold   = array();
		$conds  = array();
		foreach ( $ids as $id ) {
			if ( get_post_meta( $id, '_rn_sold', true ) ) {
				$sold[] = (float) get_post_meta( $id, '_rn_sold_price', true );
			} else {
				$asking[] = (float) get_post_meta( $id, '_rn_price', true );
			}
			$conds[] = get_post_meta( $id, '_rn_condition', true );
		}
		if ( ! $asking && ! $sold ) {
			continue;
		}
		$all    = array_merge( $asking, $sold );
		$rows[] = array(
			'term'   => $term,
			'count'  => count( $asking ),
			'sold'   => count( $sold ),
			'median' => resonest_median( $asking ? $asking : $sold ),
			'sold_median' => resonest_median( $sold ),
			'min'    => min( $all ),
			'max'    => max( $all ),
			'common' => $conds ? array_search( max( array_count_values( array_filter( $conds ) ) ), array_count_values( array_filter( $conds ) ), true ) : '',
		);
	}
	set_transient( 'rn_price_guide', $rows, HOUR_IN_SECONDS );
	return $rows;
}
add_action(
	'save_post_rn_listing',
	function () {
		delete_transient( 'rn_price_guide' );
	}
);

/**
 * [resonest_price_guide]
 *
 * @return string
 */
function resonest_price_guide_shortcode() {
	$rows = resonest_price_guide();
	if ( ! $rows ) {
		return '<p class="rn-empty-line">' . esc_html__( 'The price guide fills in as instruments are listed and sold.', 'resonest-core' ) . '</p>';
	}
	ob_start();
	?>
	<div class="rn-table-wrap">
	<table class="rn-table rn-guide">
		<caption class="screen-reader-text"><?php esc_html_e( 'Used instrument prices by family', 'resonest-core' ); ?></caption>
		<thead><tr>
			<th scope="col"><?php esc_html_e( 'Family', 'resonest-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Typical asking price', 'resonest-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Range on Resonest', 'resonest-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Typical sold price', 'resonest-core' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Listed now', 'resonest-core' ); ?></th>
		</tr></thead>
		<tbody>
		<?php foreach ( $rows as $r ) : ?>
			<tr>
				<th scope="row"><a href="<?php echo esc_url( get_term_link( $r['term'] ) ); ?>"><?php echo esc_html( $r['term']->name ); ?></a></th>
				<td data-label="<?php esc_attr_e( 'Typical asking price', 'resonest-core' ); ?>"><strong><?php echo esc_html( resonest_money( round( $r['median'] ) ) ); ?></strong></td>
				<td data-label="<?php esc_attr_e( 'Range on Resonest', 'resonest-core' ); ?>"><?php echo esc_html( resonest_money( $r['min'] ) . ' – ' . resonest_money( $r['max'] ) ); ?></td>
				<td data-label="<?php esc_attr_e( 'Typical sold price', 'resonest-core' ); ?>"><?php echo $r['sold'] ? esc_html( resonest_money( round( $r['sold_median'] ) ) ) : '<span class="rn-muted">' . esc_html__( 'Not enough sales yet', 'resonest-core' ) . '</span>'; ?></td>
				<td data-label="<?php esc_attr_e( 'Listed now', 'resonest-core' ); ?>"><?php echo esc_html( number_format_i18n( $r['count'] ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<p class="rn-help"><?php esc_html_e( 'Typical prices are medians of instruments listed and sold on Resonest, updated every hour. Condition, year and included cases move prices a lot, so compare like with like.', 'resonest-core' ); ?></p>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_price_guide', 'resonest_price_guide_shortcode' );

/**
 * [resonest_fee_calculator]
 *
 * @return string
 */
function resonest_fee_calculator_shortcode() {
	ob_start();
	?>
	<form class="rn-calc rn-panel" data-rn-calc onsubmit="return false">
		<p class="rn-field"><label for="rn-calc-price"><?php esc_html_e( 'If your instrument sells for', 'resonest-core' ); ?></label>
			<span class="rn-input-money"><span><?php echo esc_html( resonest_setting( 'currency' ) ); ?></span><input id="rn-calc-price" type="number" min="0" step="1" value="800" data-rn-fee-input></span></p>
		<div class="rn-calc__out" data-rn-fee-out aria-live="polite"></div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_fee_calculator', 'resonest_fee_calculator_shortcode' );

/**
 * [resonest_compare] — side-by-side listings from ?ids=1,2,3 or a default set.
 *
 * @param array $atts family, limit.
 * @return string
 */
function resonest_compare_shortcode( $atts ) {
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
			'post_type'   => 'rn_listing',
			'post_status' => 'publish',
			'numberposts' => (int) $atts['limit'],
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => '_rn_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'     => 'meta_value_num',
			'meta_key'    => '_rn_views', // phpcs:ignore WordPress.DB.SlowDBQuery
		);
		if ( ! $fam ) {
			$terms = get_terms( array( 'taxonomy' => 'rn_family', 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC', 'number' => 1 ) );
			$fam   = $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : '';
		}
		if ( $fam ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'rn_family', 'field' => 'slug', 'terms' => $fam ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$ids = get_posts( $args );
	}
	$ids = array_values( array_filter( $ids, static function ( $id ) {
		return 'rn_listing' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	} ) );

	ob_start();
	$families = get_terms( array( 'taxonomy' => 'rn_family', 'parent' => 0, 'hide_empty' => true ) );
	if ( $families && ! is_wp_error( $families ) ) {
		echo '<nav class="rn-filters-inline" aria-label="' . esc_attr__( 'Compare by family', 'resonest-core' ) . '">';
		foreach ( $families as $t ) {
			printf( '<a class="rn-chip" href="%1$s" %2$s>%3$s</a>', esc_url( add_query_arg( 'family', $t->slug, remove_query_arg( 'ids' ) ) ), ( $fam === $t->slug && empty( $_GET['ids'] ) ) ? 'aria-current="true"' : '', esc_html( $t->name ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		echo '</nav>';
	}
	if ( count( $ids ) < 2 ) {
		echo '<p class="rn-empty-line">' . esc_html__( 'Pick at least two instruments to compare. Tick Compare on any listing card.', 'resonest-core' ) . '</p>';
		return ob_get_clean();
	}
	$data = array();
	foreach ( $ids as $id ) {
		$data[ $id ] = resonest_listing( $id );
	}
	$prices = wp_list_pluck( $data, 'price' );
	$best_p = min( $prices );
	$conds  = resonest_conditions();
	$grades = array();
	foreach ( $data as $id => $l ) {
		$grades[ $id ] = $conds[ $l['condition'] ]['grade'] ?? 0;
	}
	$best_c  = max( $grades );
	$ratings = array();
	foreach ( $ids as $id ) {
		$ratings[ $id ] = resonest_rating( (int) get_post_field( 'post_author', $id ) )['avg'];
	}
	$best_r = max( $ratings );
	$rows   = array(
		__( 'Price', 'resonest-core' )           => static function ( $id, $l ) use ( $best_p ) {
			return '<strong>' . esc_html( resonest_money( $l['price'] ) ) . '</strong>' . ( $l['price'] == $best_p ? ' <span class="rn-best">' . esc_html__( 'Lowest', 'resonest-core' ) . '</span>' : '' ); // phpcs:ignore Universal.Operators.StrictComparisons
		},
		__( 'Condition', 'resonest-core' )       => static function ( $id, $l ) use ( $grades, $best_c ) {
			return '<span class="rn-tag rn-tag--' . esc_attr( $l['condition'] ) . '">' . esc_html( resonest_condition_label( $l['condition'] ) ) . '</span>' . ( $grades[ $id ] === $best_c ? ' <span class="rn-best">' . esc_html__( 'Best', 'resonest-core' ) . '</span>' : '' );
		},
		__( 'Year', 'resonest-core' )            => static function ( $id, $l ) {
			return esc_html( $l['year'] ? $l['year'] : '–' );
		},
		__( 'Maker', 'resonest-core' )           => static function ( $id, $l ) {
			return esc_html( $l['maker'] ? $l['maker'] : '–' );
		},
		__( 'Delivery', 'resonest-core' )        => static function ( $id, $l ) {
			$t = resonest_fulfilment_options()[ $l['fulfil'] ] ?? '';
			if ( 'pickup' !== $l['fulfil'] ) {
				$t .= ', ' . ( $l['ship_cost'] > 0 ? resonest_money( $l['ship_cost'] ) : __( 'free shipping', 'resonest-core' ) );
			}
			return esc_html( $t );
		},
		__( 'Location', 'resonest-core' )        => static function ( $id, $l ) {
			return esc_html( $l['city'] );
		},
		__( 'Try before buying', 'resonest-core' ) => static function ( $id, $l ) {
			$t = array();
			if ( $l['playtest'] ) {
				$t[] = __( 'Free play-test', 'resonest-core' );
			}
			if ( $l['rental'] ) {
				/* translators: %s: price per day */
				$t[] = sprintf( __( 'Rent from %s a day', 'resonest-core' ), resonest_money( $l['rent_day'] ) );
			}
			return $t ? esc_html( implode( ', ', $t ) ) : '–';
		},
		__( 'Offers', 'resonest-core' )          => static function ( $id, $l ) {
			return $l['offers'] ? esc_html__( 'Accepted', 'resonest-core' ) : esc_html__( 'Fixed price', 'resonest-core' );
		},
		__( 'Seller rating', 'resonest-core' )   => static function ( $id ) use ( $ratings, $best_r ) {
			$r = resonest_rating( (int) get_post_field( 'post_author', $id ) );
			return $r['count'] ? resonest_stars( $r['avg'], $r['count'] ) . ( $ratings[ $id ] == $best_r ? ' <span class="rn-best">' . esc_html__( 'Top', 'resonest-core' ) . '</span>' : '' ) : '<span class="rn-muted">' . esc_html__( 'No reviews yet', 'resonest-core' ) . '</span>'; // phpcs:ignore Universal.Operators.StrictComparisons
		},
	);
	?>
	<div class="rn-table-wrap rn-compare-wrap">
		<table class="rn-compare">
			<thead><tr><td></td>
				<?php foreach ( $ids as $id ) : ?>
					<th scope="col"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo get_the_post_thumbnail( $id, 'rn-card' ); ?><span><?php echo esc_html( get_the_title( $id ) ); ?></span></a></th>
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
				<tr><td></td><?php foreach ( $ids as $id ) : ?><td><a class="rn-btn rn-btn--small" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php esc_html_e( 'View listing', 'resonest-core' ); ?></a></td><?php endforeach; ?></tr>
			</tbody>
		</table>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_compare', 'resonest_compare_shortcode' );

/**
 * [resonest_reviews per_page="12"] — all reviews with a star filter.
 *
 * @param array $atts per_page.
 * @return string
 */
function resonest_reviews_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'per_page' => 12 ), $atts );
	$stars = isset( $_GET['stars'] ) ? min( 5, absint( $_GET['stars'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$who   = isset( $_GET['who'] ) ? sanitize_key( $_GET['who'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$page  = max( 1, isset( $_GET['rp'] ) ? absint( $_GET['rp'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$role  = 'pros' === $who ? array( 'pro' ) : ( 'sellers' === $who ? array( 'seller' ) : array( 'seller', 'pro' ) );
	$res   = resonest_get_reviews(
		array(
			'stars'    => $stars,
			'role'     => $role,
			'per_page' => (int) $atts['per_page'],
			'page'     => $page,
		)
	);
	$break = resonest_star_breakdown( 0, $role );
	$total = array_sum( $break );
	$avg   = $total ? array_sum( array_map( static function ( $s, $c ) { return $s * $c; }, array_keys( $break ), $break ) ) / $total : 0;
	ob_start();
	?>
	<div class="rn-reviews-hub">
		<aside class="rn-reviews-hub__summary rn-panel">
			<p class="rn-big-rating"><?php echo esc_html( number_format_i18n( $avg, 1 ) ); ?></p>
			<?php echo resonest_stars( $avg ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="rn-muted"><?php /* translators: %s: count */ echo esc_html( sprintf( _n( 'From %s verified deal', 'From %s verified deals', $total, 'resonest-core' ), number_format_i18n( $total ) ) ); ?></p>
			<ul class="rn-bars">
				<?php foreach ( $break as $s => $c ) : ?>
					<li><a href="<?php echo esc_url( add_query_arg( array( 'stars' => $s, 'rp' => false ) ) ); ?>" <?php echo $stars === $s ? 'aria-current="true"' : ''; ?>>
						<span><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $s, 'resonest-core' ), $s ) ); ?></span>
						<span class="rn-bar"><span style="width:<?php echo esc_attr( $total ? round( $c / $total * 100 ) : 0 ); ?>%"></span></span>
						<span><?php echo esc_html( $c ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $stars ) : ?><p><a href="<?php echo esc_url( remove_query_arg( array( 'stars', 'rp' ) ) ); ?>"><?php esc_html_e( 'Show all ratings', 'resonest-core' ); ?></a></p><?php endif; ?>
			<p class="rn-help"><?php esc_html_e( 'Only members who completed a deal can review each other. We do not edit or remove reviews for being negative.', 'resonest-core' ); ?></p>
		</aside>
		<div class="rn-reviews-hub__list">
			<nav class="rn-filters-inline" aria-label="<?php esc_attr_e( 'Filter reviews', 'resonest-core' ); ?>">
				<?php foreach ( array( '' => __( 'Sellers and pros', 'resonest-core' ), 'sellers' => __( 'Sellers', 'resonest-core' ), 'pros' => __( 'Pros', 'resonest-core' ) ) as $k => $v ) : ?>
					<a class="rn-chip" href="<?php echo esc_url( add_query_arg( array( 'who' => $k ? $k : false, 'rp' => false ) ) ); ?>" <?php echo $who === $k ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $v ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php
			if ( ! $res['rows'] ) {
				echo '<p class="rn-empty-line">' . esc_html__( 'No reviews match this filter yet.', 'resonest-core' ) . '</p>';
			}
			foreach ( $res['rows'] as $r ) {
				resonest_render_review( $r, true );
			}
			$pages = (int) ceil( $res['total'] / (int) $atts['per_page'] );
			if ( $pages > 1 ) {
				echo '<nav class="rn-pager" aria-label="' . esc_attr__( 'Review pages', 'resonest-core' ) . '">';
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
add_shortcode( 'resonest_reviews', 'resonest_reviews_shortcode' );

/**
 * Listings that can be tried before buying.
 *
 * @param string $what playtest|rental.
 * @param int    $n    Count.
 * @return int[]
 */
function resonest_tryable_listings( $what = 'playtest', $n = 8 ) {
	return get_posts(
		array(
			'post_type'   => 'rn_listing',
			'post_status' => 'publish',
			'numberposts' => $n,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_rn_' . $what, 'value' => 1 ),
				array( 'key' => '_rn_sold', 'compare' => 'NOT EXISTS' ),
			),
		)
	);
}
