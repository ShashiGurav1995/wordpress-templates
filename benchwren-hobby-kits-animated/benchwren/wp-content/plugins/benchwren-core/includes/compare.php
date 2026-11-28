<?php
/**
 * Kit comparison table: [benchwren_compare group="mechanical-wood-models" limit="4" tabs="1"].
 * Also reads ?ids=1,2,3 (from the compare tray) and ?group=slug.
 *
 * @package BenchwrenCore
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
function benchwren_core_compare_shortcode( $atts ) {
	if ( ! benchwren_core_has_wc() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'group' => '',
			'limit' => 4,
			'tabs'  => 1,
		),
		$atts,
		'benchwren_compare'
	);

	$limit = max( 2, min( 4, (int) $atts['limit'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$ids   = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['group'] );
	// phpcs:enable

	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ), (int) ( get_term_by( 'slug', 'refills-tools', 'product_cat' ) ? get_term_by( 'slug', 'refills-tools', 'product_cat' )->term_id : 0 ) ),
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
	echo '<div class="bw-compare">';

	if ( (int) $atts['tabs'] && $cats ) {
		echo '<nav class="chip-row bw-compare-tabs" aria-label="' . esc_attr__( 'Compare by craft', 'benchwren-core' ) . '">';
		if ( $ids ) {
			echo '<span class="chip is-active">' . esc_html__( 'Your picks', 'benchwren-core' ) . '</span>';
		}
		foreach ( $cats as $cat ) {
			$url = add_query_arg( 'group', $cat->slug, remove_query_arg( array( 'ids', 'group' ) ) );
			printf( '<a class="chip%1$s" href="%2$s">%3$s</a>', $group === $cat->slug ? ' is-active' : '', esc_url( $url ), esc_html( $cat->name ) );
		}
		echo '</nav>';
	}

	if ( count( $products ) < 2 ) {
		echo '<div class="notice-card"><p>' . esc_html__( 'Pick at least two kits to compare. Tick “Compare” on any kit card in the shop.', 'benchwren-core' ) . '</p><p><a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse kits', 'benchwren-core' ) . '</a></p></div></div>';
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
	$min      = min( $prices );
	$best_r   = max( $ratings );

	$rows = array(
		'price'   => __( 'Price', 'benchwren-core' ),
		'rating'  => __( 'Rating', 'benchwren-core' ),
		'skill'   => __( 'Skill level', 'benchwren-core' ),
		'hours'   => __( 'Build time', 'benchwren-core' ),
		'pieces'  => __( 'Pieces', 'benchwren-core' ),
		'age'     => __( 'Age', 'benchwren-core' ),
		'size'    => __( 'Finished size', 'benchwren-core' ),
		'designer'=> __( 'Designed by', 'benchwren-core' ),
		'session' => __( 'Free build-along', 'benchwren-core' ),
		'stock'   => __( 'Availability', 'benchwren-core' ),
	);
	?>
	<div class="table-scroll">
		<table class="compare-table">
			<thead>
				<tr>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'benchwren-core' ); ?></span></th>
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
										$extra = '<span class="best-tag">' . esc_html__( 'Lowest price', 'benchwren-core' ) . '</span>';
									}
									break;
								case 'rating':
									$count = $p->get_review_count();
									$cell  = $count ? esc_html( number_format_i18n( $ratings[ $i ], 1 ) . ' / 5 (' . $count . ')' ) : esc_html__( 'No reviews yet', 'benchwren-core' );
									if ( $count && $ratings[ $i ] === $best_r && count( array_unique( $ratings ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Top rated', 'benchwren-core' ) . '</span>';
									}
									break;
								case 'skill':
									$terms = get_the_terms( $id, 'bw_skill' );
									$cell  = ( $terms && ! is_wp_error( $terms ) ) ? esc_html( $terms[0]->name ) : '–';
									break;
								case 'hours':
									$h    = (float) get_post_meta( $id, '_bw_build_hours', true );
									/* translators: %s: hours */
									$cell = $h ? esc_html( sprintf( __( '%s hrs', 'benchwren-core' ), number_format_i18n( $h, floor( $h ) == $h ? 0 : 1 ) ) ) : '–'; // phpcs:ignore Universal.Operators.StrictComparisons
									break;
								case 'pieces':
									$n    = (int) get_post_meta( $id, '_bw_pieces', true );
									$cell = $n ? esc_html( number_format_i18n( $n ) ) : '–';
									break;
								case 'age':
									$cell = esc_html( get_post_meta( $id, '_bw_age', true ) ? get_post_meta( $id, '_bw_age', true ) : '–' );
									break;
								case 'size':
									$cell = esc_html( get_post_meta( $id, '_bw_finished_size', true ) ? get_post_meta( $id, '_bw_finished_size', true ) : '–' );
									break;
								case 'designer':
									$cell = esc_html( get_post_meta( $id, '_bw_designer', true ) ? get_post_meta( $id, '_bw_designer', true ) : '–' );
									break;
								case 'session':
									$cell = 'yes' === get_post_meta( $id, '_bw_build_along', true ) ? '<span class="yes">&#10003;<span class="screen-reader-text">' . esc_html__( 'Included', 'benchwren-core' ) . '</span></span>' : '<span class="no">–</span>';
									break;
								case 'stock':
								default:
									$cell = $p->is_in_stock() ? esc_html__( 'In stock', 'benchwren-core' ) : esc_html__( 'Sold out', 'benchwren-core' );
							}
							?>
							<td class="<?php echo esc_attr( $class ); ?>"><?php echo $extra . $cell; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'benchwren-core' ); ?></span></th>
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
add_shortcode( 'benchwren_compare', 'benchwren_core_compare_shortcode' );
