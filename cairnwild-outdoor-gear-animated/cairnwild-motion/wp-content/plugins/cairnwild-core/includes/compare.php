<?php
/**
 * Side-by-side gear comparison.
 *
 * Shortcode: [cairnwild_compare]                      → reads ?ids=1,2,3 (from the compare tray)
 *            [cairnwild_compare ids="12,15,18"]        → fixed list (great for SEO comparison pages)
 *            [cairnwild_compare category="tents-shelter" limit="3"] → top sellers in a category
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Compare toggle button markup.
 *
 * @param int $id Product id.
 * @return string
 */
function cairnwild_compare_button( $id ) {
	return sprintf(
		'<button type="button" class="cw-compare-toggle" data-cw-compare="%1$d" aria-pressed="false"><span class="cw-compare-box" aria-hidden="true"></span><span class="cw-compare-label">%2$s</span></button>',
		absint( $id ),
		esc_html__( 'Compare', 'cairnwild-core' )
	);
}

/**
 * Button on product cards.
 */
function cairnwild_loop_compare_button() {
	global $product;
	if ( $product ) {
		echo cairnwild_compare_button( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_after_shop_loop_item', 'cairnwild_loop_compare_button', 15 );

/**
 * Button on product pages.
 */
function cairnwild_single_compare_button() {
	global $product;
	if ( $product ) {
		echo '<div class="cw-single-compare">' . cairnwild_compare_button( $product->get_id() ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_after_add_to_cart_form', 'cairnwild_single_compare_button', 20 );

/**
 * Floating compare tray.
 */
function cairnwild_compare_tray() {
	?>
	<div class="cw-compare-tray" data-cw-tray hidden>
		<span class="cw-compare-tray__count"><?php esc_html_e( 'Comparing', 'cairnwild-core' ); ?> <strong data-cw-count>0</strong>/4</span>
		<a class="button alt" href="<?php echo esc_url( cairnwild_core_page_url( 'compare' ) ); ?>" data-cw-go><?php esc_html_e( 'Compare now', 'cairnwild-core' ); ?></a>
		<button type="button" class="cw-compare-tray__clear" data-cw-clear><?php esc_html_e( 'Clear', 'cairnwild-core' ); ?></button>
		<span class="cw-compare-tray__msg" data-cw-msg role="status" aria-live="polite"></span>
	</div>
	<?php
}
add_action( 'wp_footer', 'cairnwild_compare_tray' );

/**
 * Resolve products for the compare table.
 *
 * @param array $atts Shortcode attributes.
 * @return WC_Product[]
 */
function cairnwild_compare_products( $atts ) {
	$max = 4;
	$ids = array();
	if ( $atts['ids'] ) {
		$ids = wp_parse_id_list( $atts['ids'] );
	} elseif ( ! $atts['category'] && isset( $_GET['ids'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ids = wp_parse_id_list( sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	$limit = min( $max, max( 2, absint( $atts['limit'] ) ) );

	if ( $ids ) {
		$ids      = array_slice( array_unique( $ids ), 0, $max );
		$products = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && 'publish' === $p->get_status() && $p->is_visible() ) {
				$products[] = $p;
			}
		}
		return $products;
	}
	if ( $atts['category'] ) {
		return wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => $limit,
				'category' => array( sanitize_title( $atts['category'] ) ),
				'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'  => 'meta_value_num',
				'order'    => 'DESC',
			)
		);
	}
	return array();
}

/**
 * Compare shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function cairnwild_compare_shortcode( $atts ) {
	$atts     = shortcode_atts(
		array(
			'ids'      => '',
			'category' => '',
			'limit'    => 4,
		),
		$atts,
		'cairnwild_compare'
	);
	$products = cairnwild_compare_products( $atts );

	if ( count( $products ) < 1 ) {
		return '<div class="cw-compare-empty"><h2>' . esc_html__( 'Nothing to compare yet', 'cairnwild-core' ) . '</h2><p>' . esc_html__( 'Tick "Compare" on up to four products while you browse, then come back here to see them side by side.', 'cairnwild-core' ) . '</p><a class="button" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse gear', 'cairnwild-core' ) . '</a></div>';
	}

	// Find standout values.
	$lightest = null;
	$cheapest = null;
	$best     = null;
	foreach ( $products as $p ) {
		$g = cairnwild_weight_to_grams( $p->get_meta( '_cw_weight' ) );
		if ( null !== $g && ( null === $lightest || $g < $lightest[1] ) ) {
			$lightest = array( $p->get_id(), $g );
		}
		$price = (float) $p->get_price();
		if ( $price > 0 && ( null === $cheapest || $price < $cheapest[1] ) ) {
			$cheapest = array( $p->get_id(), $price );
		}
		$rating = (float) $p->get_average_rating();
		if ( $rating > 0 && ( null === $best || $rating > $best[1] ) ) {
			$best = array( $p->get_id(), $rating );
		}
	}
	$tag = function ( $label ) {
		return ' <span class="tag-best">' . esc_html( $label ) . '</span>';
	};

	// Which spec rows have at least one value?
	$rows = array();
	foreach ( cairnwild_spec_fields() as $key => $field ) {
		foreach ( $products as $p ) {
			if ( '' !== (string) $p->get_meta( $key ) ) {
				$rows[ $key ] = $field[0];
				break;
			}
		}
	}

	ob_start();
	?>
	<div class="cw-compare">
		<div class="table-scroll">
			<table class="cw-compare-table">
				<caption class="screen-reader-text"><?php esc_html_e( 'Product comparison', 'cairnwild-core' ); ?></caption>
				<thead>
					<tr>
						<td></td>
						<?php foreach ( $products as $p ) : ?>
							<th scope="col">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="cw-compare-product">
									<?php echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span><?php echo esc_html( $p->get_name() ); ?></span>
								</a>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<tr>
						<th scope="row"><?php esc_html_e( 'Price', 'cairnwild-core' ); ?></th>
						<?php foreach ( $products as $p ) : ?>
							<td class="cw-compare-price"><?php echo wp_kses_post( $p->get_price_html() ); ?><?php echo ( $cheapest && $cheapest[0] === $p->get_id() && count( $products ) > 1 ) ? $tag( __( 'Best value', 'cairnwild-core' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
						<?php endforeach; ?>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Rating', 'cairnwild-core' ); ?></th>
						<?php foreach ( $products as $p ) : ?>
							<td>
								<?php
								if ( $p->get_review_count() ) {
									echo wc_get_rating_html( $p->get_average_rating(), $p->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput
									/* translators: 1: rating 2: count */
									echo '<small>' . esc_html( sprintf( __( '%1$s (%2$d reviews)', 'cairnwild-core' ), number_format_i18n( $p->get_average_rating(), 1 ), $p->get_review_count() ) ) . '</small>';
									echo ( $best && $best[0] === $p->get_id() && count( $products ) > 1 ) ? $tag( __( 'Top rated', 'cairnwild-core' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput
								} else {
									esc_html_e( 'No reviews yet', 'cairnwild-core' );
								}
								?>
							</td>
						<?php endforeach; ?>
					</tr>
					<?php foreach ( $rows as $key => $label ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<?php foreach ( $products as $p ) : ?>
								<?php $v = (string) $p->get_meta( $key ); ?>
								<td>
									<?php echo '' !== $v ? esc_html( $v ) : '<span class="cw-na">—</span>'; ?>
									<?php echo ( '_cw_weight' === $key && $lightest && $lightest[0] === $p->get_id() && count( $products ) > 1 ) ? $tag( __( 'Lightest', 'cairnwild-core' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
					<tr>
						<th scope="row"><?php esc_html_e( 'Availability', 'cairnwild-core' ); ?></th>
						<?php foreach ( $products as $p ) : ?>
							<td><?php echo $p->is_in_stock() ? '<span class="cw-in">' . esc_html__( 'In stock', 'cairnwild-core' ) . '</span>' : '<span class="cw-out">' . esc_html__( 'Out of stock', 'cairnwild-core' ) . '</span>'; ?></td>
						<?php endforeach; ?>
					</tr>
					<tr class="cw-compare-actions">
						<td></td>
						<?php foreach ( $products as $p ) : ?>
							<td>
								<?php
								$ajax = $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock();
								printf(
									'<a href="%1$s" data-quantity="1" data-product_id="%2$d" class="button %3$s" rel="nofollow">%4$s</a>',
									esc_url( $p->add_to_cart_url() ),
									absint( $p->get_id() ),
									$ajax ? 'alt add_to_cart_button ajax_add_to_cart' : '',
									esc_html( $p->add_to_cart_text() )
								);
								?>
							</td>
						<?php endforeach; ?>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
	// ItemList schema for comparison pages.
	$list = array();
	foreach ( array_values( $products ) as $i => $p ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'url'      => $p->get_permalink(),
			'name'     => $p->get_name(),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'ItemList',
			'itemListElement' => $list,
		),
		JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	) . '</script>';

	return ob_get_clean();
}
add_shortcode( 'cairnwild_compare', 'cairnwild_compare_shortcode' );

/**
 * Personal ?ids= comparison URLs should not be indexed (curated pages with fixed ids should).
 *
 * @param array $robots Robots.
 * @return array
 */
function cairnwild_compare_robots( $robots ) {
	if ( isset( $_GET['ids'] ) && is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'cairnwild_compare' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'cairnwild_compare_robots' );
