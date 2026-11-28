<?php
/**
 * Phone case comparison table: [coverlore_compare group="everyday-cases" limit="4" tabs="1"].
 * Also reads ?ids=1,2,3 (from the compare tray) and ?group=slug.
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function coverlore_core_compare_shortcode( $atts ) {
	if ( ! coverlore_core_has_wc() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'group' => '',
			'limit' => 4,
			'tabs'  => 1,
		),
		$atts,
		'coverlore_compare'
	);

	$limit = max( 2, min( 4, (int) $atts['limit'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$ids   = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['group'] );
	// phpcs:enable

	$exclude = array( (int) get_option( 'default_product_cat' ) );
	foreach ( array( 'tools-accessories', 'starter-kits' ) as $skip ) {
		$term = get_term_by( 'slug', $skip, 'product_cat' );
		if ( $term ) {
			$exclude[] = (int) $term->term_id;
		}
	}
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => $exclude,
		)
	);
	$cats = is_wp_error( $cats ) ? array() : $cats;

	if ( $ids ) {
		$products = array_filter( array_map( 'wc_get_product', $ids ) );
		$products = array_filter(
			$products,
			static function ( $p ) {
				return $p && $p->is_visible();
			}
		);
		$group    = '';
	} else {
		if ( ! $group && $cats ) {
			$group = $cats[0]->slug;
		}
		$products = wc_get_products(
			array(
				'status'     => 'publish',
				'limit'      => $limit,
				'category'   => $group ? array( $group ) : array(),
				'orderby'    => 'popularity',
				'visibility' => 'catalog',
			)
		);
	}

	ob_start();
	echo '<div class="cl-compare">';

	if ( (int) $atts['tabs'] && $cats ) {
		echo '<nav class="chip-row cl-compare-tabs" aria-label="' . esc_attr__( 'Compare by collection', 'coverlore-core' ) . '">';
		if ( $ids ) {
			echo '<span class="chip is-active">' . esc_html__( 'Your picks', 'coverlore-core' ) . '</span>';
		}
		foreach ( $cats as $cat ) {
			$url = add_query_arg( 'group', $cat->slug, remove_query_arg( array( 'ids', 'group' ) ) );
			printf( '<a class="chip%1$s" href="%2$s">%3$s</a>', $group === $cat->slug ? ' is-active' : '', esc_url( $url ), esc_html( $cat->name ) );
		}
		echo '</nav>';
	}

	if ( count( $products ) < 2 ) {
		echo '<div class="notice-card"><p>' . esc_html__( 'Pick at least two products to compare. Tick “Compare” on any product card in the shop.', 'coverlore-core' ) . '</p><p><a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse the shop', 'coverlore-core' ) . '</a></p></div></div>';
		return ob_get_clean();
	}

	$products = array_values( $products );
	$prices   = array_map(
		static function ( $p ) {
			return (float) wc_get_price_to_display( $p );
		},
		$products
	);
	$ratings  = array_map(
		static function ( $p ) {
			return (float) $p->get_average_rating();
		},
		$products
	);
	$saved    = array_map(
		static function ( $p ) {
			return (int) get_post_meta( $p->get_id(), '_cl_recycled', true );
		},
		$products
	);
	$min      = min( $prices );
	$best_r   = max( $ratings );
	$best_s   = max( $saved );
	$styles  = coverlore_core_styles();

	$rows = array(
		'price'   => __( 'Price', 'coverlore-core' ),
		'rating'  => __( 'Rating', 'coverlore-core' ),
		'device'   => __( 'Fits', 'coverlore-core' ),
		'style'  => __( 'Style', 'coverlore-core' ),
		'finish'    => __( 'Colour & finish', 'coverlore-core' ),
		'drop'   => __( 'Drop protection', 'coverlore-core' ),
		'recycled'   => __( 'Recycled content', 'coverlore-core' ),
		'features'   => __( 'Features', 'coverlore-core' ),
		'sub'     => __( 'Can be personalised', 'coverlore-core' ),
		'stock'   => __( 'Availability', 'coverlore-core' ),
	);
	?>
	<div class="table-scroll">
		<table class="compare-table">
			<thead>
				<tr>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'coverlore-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<th scope="col">
							<div class="compare-head">
								<a class="compare-head__img" href="<?php echo esc_url( $p->get_permalink() ); ?>" tabindex="-1" aria-hidden="true"><?php echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
								<a class="compare-head__title" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
							</div>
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
							$id    = $p->get_id();
							$class = '';
							$extra = '';
							switch ( $key ) {
								case 'price':
									$cell = wp_kses_post( $p->get_price_html() );
									if ( $prices[ $i ] === $min && count( array_unique( $prices ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Lowest price', 'coverlore-core' ) . '</span>';
									}
									break;
								case 'rating':
									$count = $p->get_review_count();
									$cell  = $count ? esc_html( number_format_i18n( $ratings[ $i ], 1 ) . ' / 5 (' . $count . ')' ) : esc_html__( 'No reviews yet', 'coverlore-core' );
									if ( $count && $ratings[ $i ] === $best_r && count( array_unique( $ratings ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Top rated', 'coverlore-core' ) . '</span>';
									}
									break;
								case 'device':
									$terms = get_the_terms( $id, 'cl_device' );
									$cell  = ( $terms && ! is_wp_error( $terms ) ) ? esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ) : esc_html__( 'Any phone', 'coverlore-core' );
									break;
								case 'style':
									$f    = get_post_meta( $id, '_cl_style', true );
									$cell = isset( $styles[ $f ] ) ? esc_html( $styles[ $f ] ) : '–';
									break;
								case 'finish':
									$cell = esc_html( get_post_meta( $id, '_cl_finish', true ) ? get_post_meta( $id, '_cl_finish', true ) : '–' );
									break;
								case 'drop':
									$n = (int) get_post_meta( $id, '_cl_drop', true );
									/* translators: %s: drop height in feet */
									$cell = $n ? esc_html( sprintf( __( '%s ft', 'coverlore-core' ), number_format_i18n( $n ) ) ) : '–';
									break;
								case 'recycled':
									/* translators: %s: percentage */
									$cell = $saved[ $i ] ? esc_html( sprintf( __( '%s%%', 'coverlore-core' ), number_format_i18n( $saved[ $i ] ) ) ) : '–';
									if ( $saved[ $i ] && $saved[ $i ] === $best_s && count( array_unique( $saved ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Most recycled', 'coverlore-core' ) . '</span>';
									}
									break;
								case 'features':
									$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $id, '_cl_features', true ) ) ) );
									$cell  = $lines ? esc_html( implode( ', ', array_slice( $lines, 0, 3 ) ) ) : '–';
									break;
								case 'sub':
									$cell = 'yes' === get_post_meta( $id, '_cl_custom', true ) ? '<span class="yes">&#10003;<span class="screen-reader-text">' . esc_html__( 'Available', 'coverlore-core' ) . '</span></span>' : '<span class="no">–</span>';
									break;
								case 'stock':
								default:
									$cell = $p->is_in_stock() ? esc_html__( 'In stock', 'coverlore-core' ) : esc_html__( 'Sold out', 'coverlore-core' );
							}
							?>
							<td class="<?php echo esc_attr( $class ); ?>"><?php echo $extra . $cell; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'coverlore-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<td>
							<?php
							printf(
								'<a href="%1$s" data-quantity="1" class="button button--sm %2$s" data-product_id="%3$d" rel="nofollow">%4$s</a>',
								esc_url( $p->add_to_cart_url() ),
								esc_attr( $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() ? 'button--accent add_to_cart_button ajax_add_to_cart' : 'button--ghost' ),
								(int) $p->get_id(),
								esc_html( $p->add_to_cart_text() )
							);
							?>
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
add_shortcode( 'coverlore_compare', 'coverlore_core_compare_shortcode' );
