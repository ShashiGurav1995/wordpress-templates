<?php
/**
 * Product comparison.
 *
 * - "Compare" toggle on product cards and product pages (stored in the visitor's browser).
 * - [lullhaven_compare] renders a side-by-side table. With ids="1,2,3" it is a static,
 *   crawlable editorial comparison (great for "X vs Y" SEO pages); without ids it reads ?ids= from the URL.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

const LHC_COMPARE_MAX = 4;

/**
 * Compare toggle button.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function lhc_compare_button( $product_id ) {
	return sprintf(
		'<button type="button" class="lh-compare-toggle" data-lh-compare="%1$d" aria-pressed="false">%2$s<span class="lh-compare-toggle__label">%3$s</span></button>',
		absint( $product_id ),
		lhc_icon( 'scale' ),
		esc_html__( 'Compare', 'lullhaven-core' )
	);
}

add_action(
	'woocommerce_after_shop_loop_item',
	function () {
		global $product;
		if ( $product ) {
			echo lhc_compare_button( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	},
	15
);

add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( $product ) {
			echo '<div class="lh-single-compare">' . lhc_compare_button( $product->get_id() ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	},
	35
);

/**
 * Floating compare tray, filled by JS.
 */
add_action(
	'wp_footer',
	function () {
		if ( ! lhc_wc_active() ) {
			return;
		}
		?>
		<div class="lh-compare-bar" data-lh-compare-bar hidden>
			<p class="lh-compare-bar__text"><?php echo lhc_icon( 'scale' ); // phpcs:ignore ?><span data-lh-compare-count>0</span> / <?php echo esc_html( LHC_COMPARE_MAX ); ?> <?php esc_html_e( 'selected to compare', 'lullhaven-core' ); ?></p>
			<div class="lh-compare-bar__actions">
				<button type="button" class="lh-link-btn" data-lh-compare-clear><?php esc_html_e( 'Clear', 'lullhaven-core' ); ?></button>
				<a class="button lh-btn lh-btn--primary" data-lh-compare-go href="<?php echo esc_url( lhc_compare_page_url() ); ?>"><?php esc_html_e( 'Compare now', 'lullhaven-core' ); ?></a>
			</div>
		</div>
		<?php
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'lullhaven-core', LHC_URL . 'assets/core.js', array(), LHC_VERSION, true );
		wp_localize_script(
			'lullhaven-core',
			'lhcData',
			array(
				'compareUrl' => lhc_compare_page_url(),
				'compareMax' => LHC_COMPARE_MAX,
				'i18n'       => array(
					'added'   => __( 'Added to compare', 'lullhaven-core' ),
					'removed' => __( 'Removed from compare', 'lullhaven-core' ),
					/* translators: %d: max number of products */
					'full'    => sprintf( __( 'You can compare up to %d products.', 'lullhaven-core' ), LHC_COMPARE_MAX ),
					'compare' => __( 'Compare', 'lullhaven-core' ),
					'added_l' => __( 'Comparing', 'lullhaven-core' ),
				),
			)
		);
	}
);

/**
 * Shortcode: [lullhaven_compare ids="12,34" title="" intro=""]
 *
 * @param array $atts Attributes.
 * @return string
 */
function lhc_compare_shortcode( $atts ) {
	if ( ! lhc_wc_active() ) {
		return '';
	}
	$atts    = shortcode_atts(
		array(
			'ids'   => '',
			'title' => '',
		),
		$atts,
		'lullhaven_compare'
	);
	$dynamic = '' === trim( $atts['ids'] );
	$raw     = $dynamic ? ( isset( $_GET['ids'] ) ? sanitize_text_field( wp_unslash( $_GET['ids'] ) ) : '' ) : $atts['ids']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$ids     = array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ), 0, LHC_COMPARE_MAX );

	$products = array();
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( $product && $product->is_visible() ) {
			$products[] = $product;
		}
	}

	ob_start();

	if ( ! $products ) {
		?>
		<div class="lh-compare-empty" data-lh-compare-empty>
			<?php echo lhc_icon( 'scale' ); // phpcs:ignore ?>
			<h2><?php esc_html_e( 'Pick up to four products to compare', 'lullhaven-core' ); ?></h2>
			<p><?php esc_html_e( 'Tap “Compare” on any product card. We’ll line up safety standards, materials, ages and price side by side.', 'lullhaven-core' ); ?></p>
			<a class="button lh-btn lh-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'lullhaven-core' ); ?></a>
		</div>
		<?php
		return ob_get_clean();
	}

	$data = array();
	foreach ( $products as $product ) {
		$data[ $product->get_id() ] = lhc_get_safety( $product->get_id() );
	}

	// Union of custom spec labels.
	$spec_labels = array();
	foreach ( $data as $s ) {
		$spec_labels = array_unique( array_merge( $spec_labels, array_keys( $s['specs'] ) ) );
	}

	$rows = array(
		'price'     => __( 'Price', 'lullhaven-core' ),
		'rating'    => __( 'Parent rating', 'lullhaven-core' ),
		'ages'      => __( 'Age range', 'lullhaven-core' ),
		'standards' => __( 'Certified to', 'lullhaven-core' ),
		'free'      => __( 'Made without', 'lullhaven-core' ),
		'materials' => __( 'Materials', 'lullhaven-core' ),
	);
	foreach ( $spec_labels as $label ) {
		$rows[ 'spec:' . $label ] = $label;
	}
	$rows['stock'] = __( 'Availability', 'lullhaven-core' );

	$cell = function ( $key, $product ) use ( $data ) {
		$s = $data[ $product->get_id() ];
		switch ( $key ) {
			case 'price':
				return $product->get_price_html();
			case 'rating':
				return $product->get_review_count() ? lhc_stars( $product->get_average_rating(), $product->get_review_count() ) : '<span class="lh-muted">' . esc_html__( 'No reviews yet', 'lullhaven-core' ) . '</span>';
			case 'ages':
				return esc_html( lhc_age_label( $s['ages'] ) );
			case 'standards':
			case 'free':
				if ( ! $s[ $key ] ) {
					return '<span class="lh-muted">—</span>';
				}
				$out = '<ul class="lh-compare-list">';
				foreach ( $s[ $key ] as $term ) {
					$out .= '<li>' . lhc_icon( 'check' ) . esc_html( $term->name ) . '</li>';
				}
				return $out . '</ul>';
			case 'materials':
				return esc_html( $s['materials'] );
			case 'stock':
				return $product->is_in_stock() ? '<span class="lh-in-stock">' . esc_html__( 'In stock', 'lullhaven-core' ) . '</span>' : '<span class="lh-out-stock">' . esc_html__( 'Out of stock', 'lullhaven-core' ) . '</span>';
		}
		if ( 0 === strpos( $key, 'spec:' ) ) {
			$label = substr( $key, 5 );
			return isset( $s['specs'][ $label ] ) ? esc_html( $s['specs'][ $label ] ) : '<span class="lh-muted">—</span>';
		}
		return '';
	};
	?>
	<div class="lh-compare" data-lh-compare-table data-dynamic="<?php echo $dynamic ? '1' : '0'; ?>">
		<?php if ( $atts['title'] ) : ?>
			<h2 class="lh-compare__title"><?php echo esc_html( $atts['title'] ); ?></h2>
		<?php endif; ?>
		<div class="lh-compare__tools">
			<label class="lh-check lh-check--switch"><input type="checkbox" data-lh-diff-toggle><span><?php esc_html_e( 'Only show differences', 'lullhaven-core' ); ?></span></label>
		</div>
		<div class="lh-compare__scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Product comparison table', 'lullhaven-core' ); ?>">
			<table class="lh-compare__table">
				<thead>
					<tr>
						<th scope="col" class="lh-compare__corner"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'lullhaven-core' ); ?></span></th>
						<?php foreach ( $products as $product ) : ?>
							<th scope="col">
								<a class="lh-compare__product" href="<?php echo esc_url( $product->get_permalink() ); ?>">
									<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore ?>
									<span><?php echo esc_html( $product->get_name() ); ?></span>
								</a>
								<?php if ( $dynamic ) : ?>
									<button type="button" class="lh-link-btn lh-compare__remove" data-lh-compare-remove="<?php echo esc_attr( $product->get_id() ); ?>"><?php esc_html_e( 'Remove', 'lullhaven-core' ); ?></button>
								<?php endif; ?>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ( $rows as $key => $label ) :
						$values = array();
						foreach ( $products as $product ) {
							$values[] = $cell( $key, $product );
						}
						$same = count( array_unique( array_map( 'wp_strip_all_tags', $values ) ) ) === 1;
						if ( '' === implode( '', array_map( 'wp_strip_all_tags', $values ) ) ) {
							continue;
						}
						?>
						<tr<?php echo $same ? ' data-same="1"' : ''; ?>>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<?php foreach ( $values as $value ) : ?>
								<td><?php echo $value; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each cell is escaped as it is built above. ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
					<tr class="lh-compare__buy">
						<th scope="row"><span class="screen-reader-text"><?php esc_html_e( 'Add to cart', 'lullhaven-core' ); ?></span></th>
						<?php foreach ( $products as $product ) : ?>
							<td>
								<?php
								echo sprintf(
									'<a href="%1$s" data-quantity="1" class="%2$s" data-product_id="%3$d" data-product_sku="%4$s" aria-label="%5$s" rel="nofollow">%6$s</a>',
									esc_url( $product->add_to_cart_url() ),
									esc_attr( implode( ' ', array_filter( array( 'button', 'lh-btn', 'lh-btn--primary', 'product_type_' . $product->get_type(), $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '', $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '' ) ) ) ),
									absint( $product->get_id() ),
									esc_attr( $product->get_sku() ),
									esc_attr( $product->add_to_cart_description() ),
									esc_html( $product->add_to_cart_text() )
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
	// ItemList structured data for the compared products.
	$items = array();
	foreach ( array_values( $products ) as $i => $product ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'url'      => $product->get_permalink(),
			'name'     => $product->get_name(),
		);
	}
	if ( ! $dynamic ) {
		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'ItemList',
				'name'            => $atts['title'] ? $atts['title'] : get_the_title(),
				'itemListElement' => $items,
			)
		) . '</script>';
	}

	return ob_get_clean();
}
add_shortcode( 'lullhaven_compare', 'lhc_compare_shortcode' );

/**
 * Keep the dynamic compare page out of search indexes (it depends on visitor state).
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_page() && (int) get_queried_object_id() === (int) lhc_find_page_with_shortcode( 'lullhaven_compare', 'lhc_compare_page_id' ) && ! empty( $_GET['ids'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
