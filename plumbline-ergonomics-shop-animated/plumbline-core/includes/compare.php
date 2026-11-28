<?php
/**
 * Product comparison table.
 *
 * Shortcode: [plumbline_compare group="chairs" limit="4" tabs="1"]
 * URL params (when tabs="1"): ?group=standing-desks or ?ids=12,34,56 (from product-card "Compare" toggles).
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Comparison groups (category slug => label).
 *
 * @return array
 */
function plumbline_core_compare_groups() {
	return apply_filters(
		'plumbline_compare_groups',
		array(
			'chairs'         => __( 'Chairs', 'plumbline-core' ),
			'standing-desks' => __( 'Standing desks', 'plumbline-core' ),
			'monitor-arms'   => __( 'Monitor arms', 'plumbline-core' ),
			'keyboards-mice' => __( 'Keyboards & mice', 'plumbline-core' ),
		)
	);
}

/**
 * Shortcode callback.
 *
 * @param array $atts Attributes.
 * @return string
 */
function plumbline_core_compare_shortcode( $atts ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'group' => 'chairs',
			'limit' => 4,
			'tabs'  => '1',
		),
		$atts,
		'plumbline_compare'
	);
	$interactive = '1' === (string) $atts['tabs'];
	$limit       = max( 2, min( 6, (int) $atts['limit'] ) );

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only view params.
	$ids   = ( $interactive && ! empty( $_GET['ids'] ) ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group = ( $interactive && ! empty( $_GET['group'] ) ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['group'] );
	// phpcs:enable

	if ( $ids ) {
		$products = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && 'publish' === $p->get_status() && $p->is_visible() ) {
				$products[] = $p;
			}
		}
	} else {
		$products = wc_get_products(
			array(
				'status'     => 'publish',
				'limit'      => $limit,
				'category'   => array( $group ),
				'visibility' => 'catalog',
			)
		);
		usort(
			$products,
			function ( $a, $b ) {
				return (float) $a->get_price() <=> (float) $b->get_price();
			}
		);
	}

	ob_start();
	echo '<div class="compare"' . ( $interactive ? ' data-compare-page' : '' ) . '>';

	if ( $interactive ) {
		echo '<nav class="compare-tabs" aria-label="' . esc_attr__( 'Comparison groups', 'plumbline-core' ) . '">';
		if ( $ids ) {
			echo '<span class="chip is-active">' . esc_html__( 'Your selection', 'plumbline-core' ) . '</span>';
		}
		foreach ( plumbline_core_compare_groups() as $slug => $label ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $term || ! $term->count ) {
				continue;
			}
			$active = ! $ids && $slug === $group;
			printf(
				'<a class="chip%1$s" href="%2$s"%3$s>%4$s</a>',
				$active ? ' is-active' : '',
				esc_url( add_query_arg( 'group', $slug, remove_query_arg( array( 'ids', 'group' ) ) ) ),
				$active ? ' aria-current="page"' : '',
				esc_html( $label )
			);
		}
		if ( $ids ) {
			echo '<a class="chip" href="' . esc_url( remove_query_arg( 'ids' ) ) . '" data-compare-clear>' . esc_html__( 'Clear selection', 'plumbline-core' ) . '</a>';
		}
		echo '</nav>';
	}

	if ( count( $products ) < 2 ) {
		echo '<div class="no-results-box"><p>' . esc_html__( 'Pick at least two products to compare — tick “Compare” on any product card.', 'plumbline-core' ) . '</p>';
		echo '<a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse products', 'plumbline-core' ) . '</a></div></div>';
		return ob_get_clean();
	}

	// Collect rows.
	$specs  = array();
	$labels = array();
	foreach ( $products as $p ) {
		$specs[ $p->get_id() ] = plumbline_core_spec_rows( $p->get_id() );
		foreach ( array_keys( $specs[ $p->get_id() ] ) as $label ) {
			$labels[ $label ] = true;
		}
	}
	$numeric = array(
		__( 'Weight capacity', 'plumbline-core' )   => array( '_pl_capacity', 'max' ),
		__( 'Adjustment points', 'plumbline-core' ) => array( '_pl_adjustments', 'max' ),
		__( 'Warranty', 'plumbline-core' )          => array( '_pl_warranty_years', 'max' ),
		__( 'Assembly', 'plumbline-core' )          => array( '_pl_assembly_min', 'min' ),
	);

	$best = function ( $values, $dir ) {
		$values = array_filter(
			$values,
			function ( $v ) {
				return $v > 0;
			}
		);
		if ( count( $values ) < 2 || count( array_unique( $values ) ) < 2 ) {
			return null;
		}
		return 'max' === $dir ? max( $values ) : min( $values );
	};

	$prices     = array();
	$ratings    = array();
	foreach ( $products as $p ) {
		$prices[ $p->get_id() ]  = (float) $p->get_price();
		$ratings[ $p->get_id() ] = (float) $p->get_average_rating();
	}
	$best_price  = $best( $prices, 'min' );
	$best_rating = $best( $ratings, 'max' );
	?>
	<div class="compare-wrap">
		<table class="compare-table">
			<caption class="screen-reader-text"><?php esc_html_e( 'Product comparison', 'plumbline-core' ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'plumbline-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<th scope="col">
							<div class="compare-product">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" tabindex="-1" aria-hidden="true"><?php echo plumbline_core_product_media( $p ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
							</div>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<tr>
					<th scope="row"><?php esc_html_e( 'Price', 'plumbline-core' ); ?></th>
					<?php foreach ( $products as $p ) : ?>
						<td<?php echo ( null !== $best_price && $prices[ $p->get_id() ] === $best_price ) ? ' class="is-best"' : ''; ?>><?php echo wp_kses_post( $p->get_price_html() ); ?></td>
					<?php endforeach; ?>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Rating', 'plumbline-core' ); ?></th>
					<?php foreach ( $products as $p ) : ?>
						<td<?php echo ( null !== $best_rating && $ratings[ $p->get_id() ] === $best_rating ) ? ' class="is-best"' : ''; ?>>
							<?php if ( $p->get_review_count() ) : ?>
								<?php echo plumbline_core_stars( $p->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<br><small><?php echo esc_html( number_format_i18n( (float) $p->get_average_rating(), 1 ) . ' · ' . sprintf( /* translators: %d count */ _n( '%d review', '%d reviews', $p->get_review_count(), 'plumbline-core' ), $p->get_review_count() ) ); ?></small>
							<?php else : ?>
								<span aria-hidden="true">—</span><span class="screen-reader-text"><?php esc_html_e( 'No reviews yet', 'plumbline-core' ); ?></span>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
				<?php foreach ( array_keys( $labels ) as $label ) : ?>
					<?php
					$best_value = null;
					$vals       = array();
					if ( isset( $numeric[ $label ] ) ) {
						foreach ( $products as $p ) {
							$vals[ $p->get_id() ] = (float) get_post_meta( $p->get_id(), $numeric[ $label ][0], true );
						}
						$best_value = $best( $vals, $numeric[ $label ][1] );
					}
					?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<?php foreach ( $products as $p ) : ?>
							<?php
							$is_best = null !== $best_value && isset( $vals[ $p->get_id() ] ) && $vals[ $p->get_id() ] === $best_value;
							?>
							<td<?php echo $is_best ? ' class="is-best"' : ''; ?>><?php echo isset( $specs[ $p->get_id() ][ $label ] ) ? esc_html( $specs[ $p->get_id() ][ $label ] ) : '<span aria-hidden="true">—</span>'; ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'plumbline-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<td>
							<?php if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) : ?>
								<a class="button button--sm" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" rel="nofollow"><?php esc_html_e( 'Add to cart', 'plumbline-core' ); ?></a>
							<?php else : ?>
								<a class="button button--ghost button--sm" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'View', 'plumbline-core' ); ?></a>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			</tbody>
		</table>
	</div>
	<?php if ( null !== $best_price || null !== $best_rating ) : ?>
		<p class="form-note"><?php esc_html_e( 'Highlighted cells show the best value in each row.', 'plumbline-core' ); ?></p>
	<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'plumbline_compare', 'plumbline_core_compare_shortcode' );
