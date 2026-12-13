<?php
/**
 * Product comparison: [sayhold_compare] reads ?ids=1,2,3 (filled from the compare tray in the
 * catalogue) or an ids attribute, and prints the pieces side by side.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Compare button for a product card.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function sayhold_compare_button( $product ) {
	return '<button type="button" class="sh-compare-btn" data-sh-compare="' . esc_attr( $product->get_id() ) . '" data-name="' . esc_attr( $product->get_name() ) . '" aria-pressed="false">' . esc_html__( 'Compare', 'sayhold-core' ) . '</button>';
}

add_shortcode(
	'sayhold_compare',
	function ( $atts ) {
		if ( ! sayhold_has_wc() ) {
			return '';
		}
		$atts = shortcode_atts( array( 'ids' => '' ), $atts );
		$raw  = isset( $_GET['ids'] ) ? sanitize_text_field( wp_unslash( $_GET['ids'] ) ) : $atts['ids']; // phpcs:ignore WordPress.Security.NonceVerification
		$ids  = array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ), 0, 3 );
		$list = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && $p->is_visible() ) {
				$list[] = $p;
			}
		}
		if ( count( $list ) < 2 ) {
			$out  = '<div class="sh-compare-empty"><p>' . esc_html__( 'Pick two or three pieces to compare. Tap "Compare" on any product in the shop and they appear here side by side.', 'sayhold-core' ) . '</p>';
			$out .= '<p><a class="sh-btn" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse the shop', 'sayhold-core' ) . '</a></p>';
			$top  = wc_get_products(
				array(
					'limit'   => 3,
					'orderby' => 'popularity',
					'status'  => 'publish',
					'return'  => 'ids',
				)
			);
			if ( count( $top ) >= 2 ) {
				$out .= '<p>' . esc_html__( 'Or start with our three best sellers:', 'sayhold-core' ) . ' <a href="' . esc_url( add_query_arg( 'ids', implode( ',', $top ), sayhold_page_url( 'compare' ) ) ) . '">' . esc_html__( 'compare them', 'sayhold-core' ) . '</a></p>';
			}
			return $out . '</div>';
		}

		$rows = array(
			'rating'   => __( 'Rating', 'sayhold-core' ),
			'material' => __( 'Material', 'sayhold-core' ),
			'size'     => __( 'Size', 'sayhold-core' ),
			'studio'   => __( 'Made by', 'sayhold-core' ),
			'lead'     => __( 'Makes in', 'sayhold-core' ),
			'formats'  => __( 'Say formats', 'sayhold-core' ),
			'minutes'  => __( 'Recording included', 'sayhold-core' ),
			'engrave'  => __( 'Engraving', 'sayhold-core' ),
			'tag'      => __( 'How it plays', 'sayhold-core' ),
			'occasion' => __( 'Good for', 'sayhold-core' ),
			'eco'      => __( 'Materials & packaging', 'sayhold-core' ),
		);

		$cell = function ( $p, $key ) {
			$b = sayhold_bundle( $p );
			switch ( $key ) {
				case 'rating':
					return $p->get_review_count() ? sayhold_stars_html( $p->get_average_rating() ) . ' <small>(' . (int) $p->get_review_count() . ')</small>' : '—';
				case 'material':
					return esc_html( $b['material'] ? $b['material'] : '—' );
				case 'size':
					return esc_html( $b['size'] ? $b['size'] : '—' );
				case 'studio':
					return esc_html( trim( $b['studio'] . ( $b['studio_place'] ? ', ' . $b['studio_place'] : '' ) ) );
				case 'lead':
					/* translators: %d: days. */
					return esc_html( sprintf( _n( '%d business day', '%d business days', $b['lead_days'], 'sayhold-core' ), $b['lead_days'] ) );
				case 'formats':
					return esc_html( $b['formats'] ? implode( ', ', $b['formats'] ) : '—' );
				case 'minutes':
					/* translators: %d: minutes. */
					return esc_html( sprintf( __( 'Up to %d min', 'sayhold-core' ), $b['say_minutes'] ) );
				case 'engrave':
					/* translators: 1: lines, 2: characters. */
					return esc_html( $b['engrave_lines'] ? sprintf( __( '%1$d × %2$d characters', 'sayhold-core' ), $b['engrave_lines'], $b['engrave_chars'] ) : __( 'None', 'sayhold-core' ) );
				case 'tag':
					return esc_html( 'nfc' === $b['tag'] ? __( 'Tap tag + printed code', 'sayhold-core' ) : __( 'Printed code', 'sayhold-core' ) );
				case 'occasion':
					$t = get_the_terms( $p->get_id(), 'sh_occasion' );
					return esc_html( $t && ! is_wp_error( $t ) ? implode( ', ', wp_list_pluck( $t, 'name' ) ) : '—' );
				case 'eco':
					return esc_html( $b['eco'] ? $b['eco'] : '—' );
			}
			return '';
		};

		ob_start();
		?>
		<div class="sh-compare" data-ids="<?php echo esc_attr( implode( ',', array_map( function ( $p ) { return $p->get_id(); }, $list ) ) ); ?>" role="region" aria-label="<?php esc_attr_e( 'Comparison', 'sayhold-core' ); ?>" tabindex="0">
			<table class="sh-compare__table">
				<thead>
					<tr>
						<td></td>
						<?php foreach ( $list as $p ) : ?>
							<th scope="col">
								<a href="<?php echo esc_url( $p->get_permalink() ); ?>" class="sh-compare__product">
									<?php echo wp_kses_post( $p->get_image( 'woocommerce_thumbnail' ) ); ?>
									<span data-sh-name="<?php echo esc_attr( $p->get_id() ); ?>"><?php echo esc_html( $p->get_name() ); ?></span>
								</a>
								<span class="sh-compare__price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
								<a class="sh-btn sh-btn--sm" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'Personalise', 'sayhold-core' ); ?></a>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $key => $label ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<?php foreach ( $list as $p ) : ?>
								<td><?php echo $cell( $p, $key ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
		return ob_get_clean();
	}
);
