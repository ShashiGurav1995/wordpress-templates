<?php
/**
 * Part comparison table. [fettlebox_compare]
 *
 * Accepts ?ids=1,2,3 (from the theme's compare tray) or ?group=category-slug.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode.
 *
 * @param array $atts category, limit, tabs.
 * @return string
 */
function fettlebox_core_compare_shortcode( $atts ) {
	if ( ! fettlebox_core_has_wc() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'category' => '',
			'limit'    => 4,
			'tabs'     => 1,
		),
		$atts,
		'fettlebox_compare'
	);

	// phpcs:disable WordPress.Security.NonceVerification
	$ids   = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['category'] );
	// phpcs:enable

	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'exclude'    => (int) get_option( 'default_product_cat' ),
		)
	);
	if ( ! $ids && '' === $group && ! is_wp_error( $cats ) && $cats ) {
		$group = $cats[0]->slug;
	}

	if ( $ids ) {
		$products = array_filter( array_map( 'wc_get_product', $ids ) );
	} else {
		$products = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => max( 2, min( 4, (int) $atts['limit'] ) ),
				'category' => array( $group ),
				'orderby'  => 'popularity',
				'visibility' => 'catalog',
			)
		);
	}
	$products = array_values(
		array_filter(
			$products,
			function ( $p ) {
				return $p && 'publish' === $p->get_status();
			}
		)
	);

	$model = fettlebox_core_current_model();
	$page  = get_permalink();
	ob_start();
	echo '<div class="fb-compare">';

	if ( (int) $atts['tabs'] && ! is_wp_error( $cats ) && $cats ) {
		echo '<nav class="fb-compare__tabs" aria-label="' . esc_attr__( 'Compare by appliance', 'fettlebox-core' ) . '">';
		foreach ( $cats as $c ) {
			$current = ! $ids && $c->slug === $group;
			printf(
				'<a href="%1$s" class="fb-chip%2$s"%3$s>%4$s</a>',
				esc_url( add_query_arg( 'group', $c->slug, $page ) . '#compare' ),
				$current ? ' is-active' : '',
				$current ? ' aria-current="true"' : '',
				esc_html( $c->name )
			);
		}
		echo '</nav>';
	}

	if ( count( $products ) < 2 ) {
		echo '<p class="fb-empty">' . esc_html__( 'Pick at least two parts to compare. Tick "Compare" on any part in the catalogue.', 'fettlebox-core' ) . '</p></div>';
		return ob_get_clean();
	}

	$prices  = array_map(
		function ( $p ) {
			return (float) wc_get_price_to_display( $p );
		},
		$products
	);
	$ratings = array_map(
		function ( $p ) {
			return (float) $p->get_average_rating();
		},
		$products
	);
	$min_price  = min( $prices );
	$max_rating = max( $ratings );

	$rows = array(
		'price'     => __( 'Price', 'fettlebox-core' ),
		'kind'      => __( 'Part kind', 'fettlebox-core' ),
		'oem'       => __( 'OEM number', 'fettlebox-core' ),
		'fits'      => $model ? sprintf( /* translators: %s: model */ __( 'Fits %s?', 'fettlebox-core' ), strtoupper( $model ) ) : __( 'Fits', 'fettlebox-core' ),
		'rating'    => __( 'Rating', 'fettlebox-core' ),
		'fixed'     => __( 'Said it fixed the problem', 'fettlebox-core' ),
		'diff'      => __( 'Difficulty', 'fettlebox-core' ),
		'time'      => __( 'Fix time', 'fettlebox-core' ),
		'warranty'  => __( 'Warranty', 'fettlebox-core' ),
		'stock'     => __( 'Availability', 'fettlebox-core' ),
	);
	?>
	<div class="fb-compare__scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison table, scrolls sideways', 'fettlebox-core' ); ?>">
		<table class="fb-compare__table">
			<thead>
				<tr>
					<th scope="col" class="fb-compare__corner"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'fettlebox-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<th scope="col">
							<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="fb-compare__product">
								<?php echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><?php echo esc_html( $p->get_name() ); ?></span>
							</a>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $key => $label ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<?php
						foreach ( $products as $i => $p ) :
							$s    = fettlebox_core_specs( $p->get_id() );
							$cell = '';
							$best = false;
							switch ( $key ) {
								case 'price':
									$cell = wp_kses_post( $p->get_price_html() );
									$best = count( $products ) > 1 && $prices[ $i ] === $min_price;
									break;
								case 'kind':
									$cell = esc_html( $s['kind_label'] ? $s['kind_label'] : '—' );
									break;
								case 'oem':
									$cell = $s['oem'] ? '<code>' . esc_html( $s['oem'] ) . '</code>' : '—';
									break;
								case 'fits':
									if ( $model ) {
										$f    = fettlebox_core_product_fits( $p->get_id(), $model );
										$map  = array(
											'yes'       => '<span class="fb-yes">' . esc_html__( 'Yes', 'fettlebox-core' ) . '</span>',
											'universal' => '<span class="fb-yes">' . esc_html__( 'Universal', 'fettlebox-core' ) . '</span>',
											'no'        => '<span class="fb-no">' . esc_html__( 'Not listed', 'fettlebox-core' ) . '</span>',
										);
										$cell = isset( $map[ $f ] ) ? $map[ $f ] : '—';
									} else {
										/* translators: %d: number of models */
										$cell = $s['universal'] ? esc_html__( 'Universal', 'fettlebox-core' ) : esc_html( sprintf( _n( '%d model', '%d models', count( $s['models'] ), 'fettlebox-core' ), count( $s['models'] ) ) );
									}
									break;
								case 'rating':
									$cell = $p->get_review_count() ? wc_get_rating_html( $ratings[ $i ], $p->get_review_count() ) . ' <span class="fb-num">' . esc_html( number_format_i18n( $ratings[ $i ], 1 ) ) . '</span>' : esc_html__( 'No reviews yet', 'fettlebox-core' );
									$best = $p->get_review_count() && $ratings[ $i ] === $max_rating && $max_rating > 0;
									break;
								case 'fixed':
									$fx   = fettlebox_core_fixed_rate( $p->get_id() );
									$cell = null === $fx ? '—' : esc_html( $fx['pct'] . '%' );
									break;
								case 'diff':
									$cell = esc_html( $s['difficulty_lbl'] ? $s['difficulty_lbl'] : '—' );
									break;
								case 'time':
									/* translators: %d: minutes */
									$cell = $s['minutes'] ? esc_html( sprintf( __( '~%d min', 'fettlebox-core' ), $s['minutes'] ) ) : '—';
									break;
								case 'warranty':
									/* translators: %d: months */
									$cell = $s['warranty'] ? esc_html( sprintf( _n( '%d month', '%d months', $s['warranty'], 'fettlebox-core' ), $s['warranty'] ) ) : '—';
									break;
								case 'stock':
									$cell = $p->is_in_stock() ? '<span class="fb-yes">' . esc_html__( 'In stock', 'fettlebox-core' ) . '</span>' : '<span class="fb-no">' . esc_html__( 'Out of stock', 'fettlebox-core' ) . '</span>';
									break;
							}
							?>
							<td class="<?php echo $best ? 'is-best' : ''; ?>">
								<?php echo $cell; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>
								<?php if ( $best ) : ?>
									<span class="fb-best"><?php echo 'price' === $key ? esc_html__( 'Lowest price', 'fettlebox-core' ) : esc_html__( 'Top rated', 'fettlebox-core' ); ?></span>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'fettlebox-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<td>
							<?php if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) : ?>
								<a class="button add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>" data-product_id="<?php echo esc_attr( $p->get_id() ); ?>" data-quantity="1" rel="nofollow"><?php esc_html_e( 'Add to cart', 'fettlebox-core' ); ?></a>
							<?php else : ?>
								<a class="button" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'View part', 'fettlebox-core' ); ?></a>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			</tbody>
		</table>
	</div>
	<?php
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'fettlebox_compare', 'fettlebox_core_compare_shortcode' );
