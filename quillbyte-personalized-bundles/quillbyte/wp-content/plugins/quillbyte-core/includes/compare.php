<?php
/**
 * Bundle comparison table: [quillbyte_compare group="prints-posters" limit="4" tabs="1"].
 * Also reads ?ids=1,2,3 (from the compare tray), ?group=category-slug and ?occasion=slug.
 *
 * @package QuillbyteCore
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
function quillbyte_core_compare_shortcode( $atts ) {
	if ( ! quillbyte_core_has_wc() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'group' => '',
			'limit' => 4,
			'tabs'  => 1,
		),
		$atts,
		'quillbyte_compare'
	);

	$limit = max( 2, min( 4, (int) $atts['limit'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$ids      = isset( $_GET['ids'] ) ? array_slice( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ), 0, 4 ) : array();
	$group    = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : sanitize_title( $atts['group'] );
	$occasion = isset( $_GET['occasion'] ) ? sanitize_title( wp_unslash( $_GET['occasion'] ) ) : '';
	// phpcs:enable

	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	$cats = is_wp_error( $cats ) ? array() : $cats;

	if ( $ids ) {
		$products = array_filter(
			array_map( 'wc_get_product', $ids ),
			static function ( $p ) {
				return $p && $p->is_visible();
			}
		);
		$group    = '';
	} else {
		if ( ! $group && ! $occasion && $cats ) {
			$group = $cats[0]->slug;
		}
		$args = array(
			'status'     => 'publish',
			'limit'      => $limit,
			'orderby'    => 'popularity',
			'visibility' => 'catalog',
		);
		if ( $group ) {
			$args['category'] = array( $group );
		}
		if ( $occasion && taxonomy_exists( 'qb_occasion' ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'qb_occasion',
					'field'    => 'slug',
					'terms'    => array( $occasion ),
				),
			);
		}
		$products = wc_get_products( $args );
	}

	ob_start();
	echo '<div class="qb-compare">';

	if ( (int) $atts['tabs'] && $cats ) {
		echo '<nav class="chip-row qb-compare-tabs" aria-label="' . esc_attr__( 'Compare by type', 'quillbyte-core' ) . '">';
		if ( $ids ) {
			echo '<span class="chip is-active">' . esc_html__( 'Your picks', 'quillbyte-core' ) . '</span>';
		}
		foreach ( $cats as $cat ) {
			$url = add_query_arg( 'group', $cat->slug, remove_query_arg( array( 'ids', 'group', 'occasion' ) ) );
			printf( '<a class="chip%1$s" href="%2$s">%3$s</a>', $group === $cat->slug ? ' is-active' : '', esc_url( $url ), esc_html( $cat->name ) );
		}
		echo '</nav>';
	}

	$products = array_values( $products );
	if ( count( $products ) < 2 ) {
		echo '<div class="notice-card"><p>' . esc_html__( 'Pick at least two bundles to compare. Tick “Compare” on any product card in the shop.', 'quillbyte-core' ) . '</p><p><a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse bundles', 'quillbyte-core' ) . '</a></p></div></div>';
		return ob_get_clean();
	}

	$prices  = array_map(
		static function ( $p ) {
			return (float) wc_get_price_to_display( $p );
		},
		$products
	);
	$ratings = array_map(
		static function ( $p ) {
			return (float) $p->get_average_rating();
		},
		$products
	);
	$days    = array_map(
		static function ( $p ) {
			return $p->is_virtual() ? 0 : (int) get_post_meta( $p->get_id(), '_qb_make_days', true );
		},
		$products
	);
	$min     = min( $prices );
	$best_r  = max( $ratings );
	$fastest = min( $days );
	$formats = quillbyte_core_formats();

	$rows = array(
		'price'    => __( 'Price', 'quillbyte-core' ),
		'format'   => __( 'Format', 'quillbyte-core' ),
		'hold'     => __( 'What you hold', 'quillbyte-core' ),
		'play'     => __( 'What you play', 'quillbyte-core' ),
		'files'    => __( 'Files included', 'quillbyte-core' ),
		'personal' => __( 'You personalise', 'quillbyte-core' ),
		'proof'    => __( 'Proof before making', 'quillbyte-core' ),
		'gift'     => __( 'Digital half on a set date', 'quillbyte-core' ),
		'days'     => __( 'Studio time', 'quillbyte-core' ),
		'studio'   => __( 'Made by', 'quillbyte-core' ),
		'rating'   => __( 'Rating', 'quillbyte-core' ),
	);
	$yes  = '<span class="yes">&#10003;<span class="screen-reader-text">' . esc_html__( 'Yes', 'quillbyte-core' ) . '</span></span>';
	$no   = '<span class="no">–<span class="screen-reader-text">' . esc_html__( 'No', 'quillbyte-core' ) . '</span></span>';
	?>
	<div class="table-scroll">
		<table class="compare-table">
			<thead>
				<tr>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'quillbyte-core' ); ?></span></th>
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
							$c     = quillbyte_core_personal_config( $p );
							switch ( $key ) {
								case 'price':
									$cell = wp_kses_post( $p->get_price_html() );
									if ( $prices[ $i ] === $min && count( array_unique( $prices ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Lowest price', 'quillbyte-core' ) . '</span>';
									}
									break;
								case 'format':
									$f    = get_post_meta( $id, '_qb_format', true );
									$cell = isset( $formats[ $f ] ) ? esc_html( $formats[ $f ][0] ) : '–';
									break;
								case 'hold':
									$v    = (string) get_post_meta( $id, '_qb_hold', true );
									$cell = $v ? esc_html( $v ) : esc_html__( 'Nothing to post: digital only', 'quillbyte-core' );
									break;
								case 'play':
									$v    = (string) get_post_meta( $id, '_qb_play', true );
									$cell = $v ? esc_html( $v ) : '–';
									break;
								case 'files':
									$lines = quillbyte_core_split_lines( get_post_meta( $id, '_qb_files', true ) );
									$cell  = $lines ? esc_html( implode( ', ', $lines ) ) : '–';
									break;
								case 'personal':
									$bits = array();
									if ( $c['name'] ) {
										$bits[] = __( 'name', 'quillbyte-core' );
									}
									if ( $c['date'] ) {
										$bits[] = __( 'date', 'quillbyte-core' );
									}
									if ( $c['message'] ) {
										/* translators: %d: characters */
										$bits[] = sprintf( __( 'message (%d characters)', 'quillbyte-core' ), $c['max'] );
									}
									if ( $c['styles'] ) {
										/* translators: 1: choice name, 2: count */
										$bits[] = sprintf( __( '%1$s (%2$d choices)', 'quillbyte-core' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $c['style_label'] ) : strtolower( $c['style_label'] ), count( $c['styles'] ) );
									}
									$cell = $bits ? esc_html( ucfirst( implode( ', ', $bits ) ) ) : '–';
									break;
								case 'proof':
									$cell = $c['proof'] ? $yes : $no;
									break;
								case 'gift':
									$cell = $c['gift'] ? $yes : $no;
									break;
								case 'days':
									if ( $p->is_virtual() ) {
										$cell = esc_html__( 'Instant files, personal edit within 2 working days', 'quillbyte-core' );
									} else {
										/* translators: %d: working days */
										$cell = esc_html( sprintf( _n( '%d working day', '%d working days', $days[ $i ], 'quillbyte-core' ), $days[ $i ] ) );
									}
									if ( $days[ $i ] === $fastest && count( array_unique( $days ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Fastest', 'quillbyte-core' ) . '</span>';
									}
									break;
								case 'studio':
									$s    = (string) get_post_meta( $id, '_qb_studio', true );
									$cell = $s ? esc_html( $s ) : esc_html__( 'Quillbyte studio', 'quillbyte-core' );
									break;
								case 'rating':
								default:
									$count = $p->get_review_count();
									$cell  = $count ? esc_html( number_format_i18n( $ratings[ $i ], 1 ) . ' / 5 (' . $count . ')' ) : esc_html__( 'No reviews yet', 'quillbyte-core' );
									if ( $count && $ratings[ $i ] === $best_r && count( array_unique( $ratings ) ) > 1 ) {
										$class = 'is-best';
										$extra = '<span class="best-tag">' . esc_html__( 'Top rated', 'quillbyte-core' ) . '</span>';
									}
							}
							?>
							<td class="<?php echo esc_attr( $class ); ?>"><?php echo $extra . $cell; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Buy', 'quillbyte-core' ); ?></span></th>
					<?php foreach ( $products as $p ) : ?>
						<td>
							<?php
							$needs = quillbyte_core_needs_input( $p );
							printf(
								'<a href="%1$s" data-quantity="1" class="button button--sm %2$s" data-product_id="%3$d" rel="nofollow">%4$s</a>',
								esc_url( $needs ? $p->get_permalink() : $p->add_to_cart_url() ),
								esc_attr( ! $needs && $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() ? 'button--accent add_to_cart_button ajax_add_to_cart' : 'button--ghost' ),
								(int) $p->get_id(),
								esc_html( $needs ? __( 'Personalise', 'quillbyte-core' ) : $p->add_to_cart_text() )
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
add_shortcode( 'quillbyte_compare', 'quillbyte_core_compare_shortcode' );
