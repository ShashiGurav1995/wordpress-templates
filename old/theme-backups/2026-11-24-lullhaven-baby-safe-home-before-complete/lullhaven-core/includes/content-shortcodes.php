<?php
/**
 * Content shortcodes for SEO / landing pages:
 *  [lullhaven_pricing ids="" featured="" free_consult="yes"]
 *  [lullhaven_faq][lullhaven_faq_item question="..."]Answer[/lullhaven_faq_item][/lullhaven_faq]
 *  [lullhaven_standards]
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pricing cards driven by real WooCommerce products (bundles, services).
 *
 * @param array $atts Attributes.
 * @return string
 */
function lhc_pricing_shortcode( $atts ) {
	if ( ! lhc_wc_active() ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'ids'          => '',
			'featured'     => '',
			'free_consult' => 'yes',
		),
		$atts,
		'lullhaven_pricing'
	);
	$ids  = array_filter( array_map( 'absint', explode( ',', $atts['ids'] ) ) );
	ob_start();
	echo '<div class="lh-pricing">';

	if ( 'yes' === $atts['free_consult'] ) {
		?>
		<article class="lh-price-card">
			<p class="lh-price-card__eyebrow"><?php esc_html_e( 'Start here', 'lullhaven-core' ); ?></p>
			<h3 class="lh-price-card__name"><?php esc_html_e( 'Nursery safety check', 'lullhaven-core' ); ?></h3>
			<p class="lh-price-card__price"><span class="amount"><?php esc_html_e( 'Free', 'lullhaven-core' ); ?></span> <small><?php esc_html_e( '20-minute video call', 'lullhaven-core' ); ?></small></p>
			<ul class="lh-price-card__list">
				<li><?php echo lhc_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Room-by-room walkthrough on camera', 'lullhaven-core' ); ?></li>
				<li><?php echo lhc_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Safe-sleep setup review', 'lullhaven-core' ); ?></li>
				<li><?php echo lhc_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Personal shortlist emailed after', 'lullhaven-core' ); ?></li>
			</ul>
			<a class="button lh-btn lh-btn--ghost" href="<?php echo esc_url( lhc_booking_page_url() ); ?>"><?php esc_html_e( 'Book a free call', 'lullhaven-core' ); ?></a>
		</article>
		<?php
	}

	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}
		$featured = (int) $atts['featured'] === $id;
		$regular  = (float) $product->get_regular_price();
		$sale     = (float) $product->get_sale_price();
		$save     = ( $product->is_on_sale() && $regular > 0 && $sale > 0 ) ? round( ( 1 - $sale / $regular ) * 100 ) : 0;
		$cats     = wc_get_product_category_list( $id, ', ' );
		?>
		<article class="lh-price-card<?php echo $featured ? ' is-featured' : ''; ?>">
			<?php if ( $featured ) : ?>
				<p class="lh-price-card__flag"><?php esc_html_e( 'Most popular', 'lullhaven-core' ); ?></p>
			<?php endif; ?>
			<p class="lh-price-card__eyebrow"><?php echo esc_html( wp_strip_all_tags( $cats ) ); ?></p>
			<h3 class="lh-price-card__name"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<p class="lh-price-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?>
				<?php if ( $save ) : ?>
					<?php /* translators: %d: percent saved */ ?>
					<span class="lh-save"><?php echo esc_html( sprintf( __( 'Save %d%%', 'lullhaven-core' ), $save ) ); ?></span>
				<?php endif; ?>
			</p>
			<div class="lh-price-card__desc"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
			<?php
			// The loop add-to-cart template reads the global product.
			$previous_product   = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
			$GLOBALS['product'] = $product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			woocommerce_template_loop_add_to_cart(
				array(
					'class' => implode(
						' ',
						array_filter(
							array(
								'button',
								'lh-btn',
								$featured ? 'lh-btn--primary' : 'lh-btn--ghost',
								'product_type_' . $product->get_type(),
								$product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
								$product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
							)
						)
					),
				)
			);
			$GLOBALS['product'] = $previous_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			?>
		</article>
		<?php
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'lullhaven_pricing', 'lhc_pricing_shortcode' );

/**
 * Global FAQ collector for JSON-LD.
 *
 * @return array
 */
function &lhc_faq_registry() {
	static $faqs = array();
	return $faqs;
}

/**
 * [lullhaven_faq] wrapper.
 *
 * @param array  $atts    Attributes.
 * @param string $content Inner content.
 * @return string
 */
function lhc_faq_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'title' => '' ), $atts, 'lullhaven_faq' );
	$out  = '<section class="lh-faq">';
	if ( $atts['title'] ) {
		$out .= '<h2 class="lh-faq__title">' . esc_html( $atts['title'] ) . '</h2>';
	}
	$out .= do_shortcode( shortcode_unautop( trim( $content ) ) ) . '</section>';
	return $out;
}
add_shortcode( 'lullhaven_faq', 'lhc_faq_shortcode' );

/**
 * [lullhaven_faq_item question="..."]Answer[/lullhaven_faq_item]
 *
 * @param array  $atts    Attributes.
 * @param string $content Answer.
 * @return string
 */
function lhc_faq_item_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'question' => '' ), $atts, 'lullhaven_faq_item' );
	if ( '' === $atts['question'] ) {
		return '';
	}
	$answer   = wpautop( do_shortcode( trim( $content ) ) );
	$registry = &lhc_faq_registry();
	$registry[] = array( $atts['question'], wp_strip_all_tags( $answer ) );
	return '<details class="lh-faq__item"><summary>' . esc_html( $atts['question'] ) . '</summary><div class="lh-faq__answer">' . wp_kses_post( $answer ) . '</div></details>';
}
add_shortcode( 'lullhaven_faq_item', 'lhc_faq_item_shortcode' );

/**
 * Print FAQPage schema for FAQs rendered on this page.
 */
add_action(
	'wp_footer',
	function () {
		$faqs = lhc_faq_registry();
		if ( ! $faqs || ! apply_filters( 'lhc_output_schema', true ) ) {
			return;
		}
		$entities = array();
		foreach ( $faqs as $faq ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => $faq[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $faq[1],
				),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $entities,
			)
		) . '</script>' . "\n";
	},
	20
);

/**
 * [lullhaven_standards] — directory of safety standards with links to their product pages.
 *
 * @return string
 */
function lhc_standards_shortcode() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'lh_standard',
			'hide_empty' => false,
		)
	);
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$out = '<div class="lh-standards">';
	foreach ( $terms as $term ) {
		$out .= '<article class="lh-standard-card">';
		$out .= '<span class="lh-standard-card__icon">' . lhc_icon( 'shield' ) . '</span>';
		$out .= '<h3>' . esc_html( $term->name ) . '</h3>';
		$out .= wpautop( esc_html( $term->description ) );
		if ( $term->count ) {
			/* translators: %d: number of products */
			$out .= '<a class="lh-arrow-link" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( sprintf( _n( 'Shop %d product', 'Shop %d products', $term->count, 'lullhaven-core' ), $term->count ) ) . '</a>';
		}
		$out .= '</article>';
	}
	return $out . '</div>';
}
add_shortcode( 'lullhaven_standards', 'lhc_standards_shortcode' );
