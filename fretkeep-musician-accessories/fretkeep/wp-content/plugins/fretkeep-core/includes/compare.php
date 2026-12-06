<?php
/**
 * Gear comparison table: [fretkeep_compare group="strings" limit="4" tabs="1"].
 * Also reads ?ids=1,2,3 (from the compare tray) and ?group=slug.
 *
 * @package FretkeepCore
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
function fretkeep_core_compare_shortcode( $atts ) {
	if ( ! fretkeep_core_has_wc() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'group' => '',
			'limit' => 4,
			'tabs'  => 1,
		),
		$atts,
		'fretkeep_compare'
	);

	$limit = max( 2, min( 4, (int) $atts['limit'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$ids   = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['group'] );
	// phpcs:enable

	$exclude = array( (int) get_option( 'default_product_cat' ) );
	foreach ( (array) apply_filters( 'fretkeep_compare_skip_categories', array() ) as $skip ) {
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
	echo '<div class="fk-compare">';

	if ( (int) $atts['tabs'] && $cats ) {
		echo '<nav class="chip-row fk-compare-tabs" aria-label="' . esc_attr__( 'Compare by collection', 'fretkeep-core' ) . '">';
		if ( $ids ) {
			echo '<span class="chip is-active">' . esc_html__( 'Your picks', 'fretkeep-core' ) . '</span>';
		}
		foreach ( $cats as $cat ) {
			$url = add_query_arg( 'group', $cat->slug, remove_query_arg( array( 'ids', 'group' ) ) );
			printf( '<a class="chip%1$s" href="%2$s">%3$s</a>', $group === $cat->slug ? ' is-active' : '', esc_url( $url ), esc_html( $cat->name ) );
		}
		echo '</nav>';
	}

	if ( count( $products ) < 2 ) {
		echo '<div class="notice-card"><p>' . esc_html__( 'Pick at least two products to compare. Tick “Compare” on any product card in the shop.', 'fretkeep-core' ) . '</p><p><a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse the shop', 'fretkeep-core' ) . '</a></p></div></div>';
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
	$kinds    = fretkeep_core_kinds();

	$rows = array(
		'price'      => __( 'Price', 'fretkeep-core' ),
		'club'       => __( 'Restring Club price', 'fretkeep-core' ),
		'rating'     => __( 'Rating', 'fretkeep-core' ),
		'instrument' => __( 'Made for', 'fretkeep-core' ),
		'kind'       => __( 'Type', 'fretkeep-core' ),
		'spec'       => __( 'Spec', 'fretkeep-core' ),
		'choices'    => __( 'Sizes and gauges', 'fretkeep-core' ),
		'features'   => __( 'Features', 'fretkeep-core' ),
		'maker'      => __( 'Made by', 'fretkeep-core' ),
		'custom'     => __( 'Engraving', 'fretkeep-core' ),
		'stock'      => __( 'Availability', 'fretkeep-core' ),
	);
	?>
	<div class="table-scroll">
		<table class="compare-table">
			<thead>
				<tr>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'fretkeep-core' ); ?></span></th>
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
										$extra = '<span class="best-tag">' . esc_html__( 'Lowest price', 'fretkeep-core' ) . '</span>';
									}
									break;
								case 'rating':
									$count = $p->get_review_count();
									$cell  = $count ? esc_html( number_format_i18n( $ratings[ $i ], 1 ) . ' / 5 (' . $count . ')' ) : esc_html__( 'No reviews yet', 'fretkeep-core' );
									if ( $count && $ratings[ $i ] === $best_r && count( array_unique( $ratings ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Top rated', 'fretkeep-core' ) . '</span>';
									}
									break;
								case 'club':
									$cell = fretkeep_core_is_club( $p ) ? wp_kses_post( wc_price( $prices[ $i ] * ( 1 - fretkeep_core_club_discount() / 100 ) ) ) : '–';
									break;
								case 'instrument':
									$terms = get_the_terms( $id, 'fk_instrument' );
									$cell  = ( $terms && ! is_wp_error( $terms ) ) ? esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ) : esc_html__( 'Any instrument', 'fretkeep-core' );
									break;
								case 'kind':
									$f    = get_post_meta( $id, '_fk_kind', true );
									$cell = isset( $kinds[ $f ] ) ? esc_html( $kinds[ $f ] ) : '–';
									break;
								case 'spec':
									$cell = esc_html( get_post_meta( $id, '_fk_spec', true ) ? get_post_meta( $id, '_fk_spec', true ) : '–' );
									break;
								case 'choices':
									list( , $opts ) = fretkeep_core_product_choices( $p );
									$cell = $opts ? esc_html( implode( ', ', $opts ) ) : esc_html__( 'One size', 'fretkeep-core' );
									break;
								case 'maker':
									$maker = (string) get_post_meta( $id, '_fk_maker', true );
									$cell  = $maker ? esc_html( $maker ) : esc_html__( 'Fretkeep stock', 'fretkeep-core' );
									break;
								case 'features':
									$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $id, '_fk_features', true ) ) ) );
									$cell  = $lines ? esc_html( implode( ', ', array_slice( $lines, 0, 3 ) ) ) : '–';
									break;
								case 'custom':
									$cell = 'yes' === get_post_meta( $id, '_fk_custom', true ) ? '<span class="yes">&#10003;<span class="screen-reader-text">' . esc_html__( 'Available', 'fretkeep-core' ) . '</span></span>' : '<span class="no">–</span>';
									break;
								case 'stock':
								default:
									$cell = $p->is_in_stock() ? esc_html__( 'In stock', 'fretkeep-core' ) : esc_html__( 'Sold out', 'fretkeep-core' );
							}
							?>
							<td class="<?php echo esc_attr( $class ); ?>"><?php echo $extra . $cell; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'fretkeep-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<td>
							<?php
							printf(
								'<a href="%1$s" data-quantity="1" class="button button--sm %2$s" data-product_id="%3$d" rel="nofollow">%4$s</a>',
								esc_url( fretkeep_core_needs_options( $p ) ? $p->get_permalink() : $p->add_to_cart_url() ),
								esc_attr( $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() && ! fretkeep_core_needs_options( $p ) ? 'button--accent add_to_cart_button ajax_add_to_cart' : 'button--ghost' ),
								(int) $p->get_id(),
								esc_html( fretkeep_core_needs_options( $p ) ? __( 'Choose options', 'fretkeep-core' ) : $p->add_to_cart_text() )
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
add_shortcode( 'fretkeep_compare', 'fretkeep_core_compare_shortcode' );
