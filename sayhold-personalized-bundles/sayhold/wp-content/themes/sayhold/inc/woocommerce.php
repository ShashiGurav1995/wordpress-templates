<?php
/**
 * WooCommerce layout: wrappers, product page sections, loop settings, bag count.
 *
 * @package Sayhold
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Wrappers and sidebar.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="main" class="sh-main sh-main--shop"><div class="sh-wrap">';
		if ( is_product() ) {
			sayhold_breadcrumbs();
		}
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</div></main>';
	},
	10
);

/**
 * Empty price or rating fields from the filter forms would filter everything out; drop them.
 */
add_action(
	'init',
	function () {
		foreach ( array( 'min_price', 'max_price', 'rating_filter' ) as $k ) {
			if ( isset( $_GET[ $k ] ) && '' === trim( (string) $_GET[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
				unset( $_GET[ $k ], $_REQUEST[ $k ] );
			}
		}
	},
	1
);

// Loop.
add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);
add_filter(
	'woocommerce_sale_flash',
	function () {
		return '<span class="sh-flag sh-flag--sale">' . esc_html__( 'Sale', 'sayhold' ) . '</span>';
	}
);
add_filter(
	'woocommerce_pagination_args',
	function ( $args ) {
		$args['prev_text'] = '←';
		$args['next_text'] = '→';
		return $args;
	}
);
// The archive template prints its own count and sort bar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

/* Single product ----------------------------------------------------------- */

// Gallery and live preview share the left column.
add_action(
	'woocommerce_before_single_product_summary',
	function () {
		echo '<div class="sh-pdp__media">';
	},
	5
);
add_action(
	'woocommerce_before_single_product_summary',
	function () {
		global $product;
		if ( function_exists( 'sayhold_preview_markup' ) && function_exists( 'sayhold_is_personalised' ) && $product && sayhold_is_personalised( $product ) ) {
			echo '<div class="sh-pdp__preview"><p class="sh-pdp__previewlabel">' . esc_html__( 'Live preview: type below and watch it change', 'sayhold' ) . '</p>';
			echo sayhold_preview_markup( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</div>';
			$GLOBALS['sayhold_preview_printed'] = true;
		}
		echo '</div>';
	},
	30
);

// Summary order: studio, title, rating, price, excerpt, personaliser + add to bag, trust list.
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! function_exists( 'sayhold_bundle' ) || ! $product ) {
			return;
		}
		$b = sayhold_bundle( $product );
		if ( $b['studio'] ) {
			/* translators: 1: studio, 2: place. */
			echo '<p class="sh-pdp__studio">' . sayhold_t_icon( 'pin', 15 ) . esc_html( sprintf( __( 'Made by %1$s · %2$s', 'sayhold' ), $b['studio'], $b['studio_place'] ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	4
);
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! function_exists( 'sayhold_bundle' ) || ! $product ) {
			return;
		}
		$b = sayhold_bundle( $product );
		echo '<ul class="sh-pdp__facts">';
		if ( $b['formats'] ) {
			echo '<li>' . sayhold_t_icon( 'tap', 16 ) . esc_html( implode( ' · ', $b['formats'] ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		/* translators: %d: minutes. */
		echo '<li>' . sayhold_t_icon( 'mic', 16 ) . esc_html( sprintf( __( 'Up to %d min of recording', 'sayhold' ), $b['say_minutes'] ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		/* translators: %d: days. */
		echo '<li>' . sayhold_t_icon( 'truck', 16 ) . esc_html( sprintf( _n( 'Made in %d business day', 'Made in %d business days', $b['lead_days'], 'sayhold' ), $b['lead_days'] ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</ul>';
	},
	25
);
add_action(
	'woocommerce_single_product_summary',
	function () {
		echo '<ul class="sh-trust">';
		echo '<li>' . sayhold_t_icon( 'eye', 16 ) . esc_html__( 'Free proof before we make it', 'sayhold' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<li>' . sayhold_t_icon( 'infinity', 16 ) . esc_html__( 'Say page hosted for life, no subscription', 'sayhold' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<li>' . sayhold_t_icon( 'shield', 16 ) . esc_html__( 'Free replacement tag, forever', 'sayhold' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</ul>';
		if ( function_exists( 'sayhold_compare_button' ) ) {
			global $product;
			echo '<p class="sh-pdp__compare">' . sayhold_compare_button( $product ) . ' <a href="' . esc_url( sayhold_url( 'booking' ) ) . '">' . esc_html__( 'Not sure what to say? Book a free session', 'sayhold' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	35
);

// Below the fold: what is inside, specs, the promise.
add_action(
	'woocommerce_after_single_product_summary',
	function () {
		global $product;
		if ( ! function_exists( 'sayhold_bundle' ) || ! $product ) {
			return;
		}
		$b = sayhold_bundle( $product );
		?>
		<section class="sh-inside" aria-labelledby="sh-inside-title">
			<h2 id="sh-inside-title" class="sh-h2"><?php esc_html_e( 'Two halves, one gift', 'sayhold' ); ?></h2>
			<div class="sh-inside__grid">
				<div class="sh-inside__half">
					<p class="sh-eyebrow"><?php esc_html_e( 'The hold', 'sayhold' ); ?></p>
					<h3><?php esc_html_e( 'In the box', 'sayhold' ); ?></h3>
					<ul class="sh-ticks">
						<?php foreach ( $b['inbox'] as $line ) : ?>
							<li><?php sayhold_the_icon( 'check', 16 ); ?><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="sh-inside__half sh-inside__half--say">
					<p class="sh-eyebrow"><?php esc_html_e( 'The say', 'sayhold' ); ?></p>
					<h3><?php esc_html_e( 'On the Say page', 'sayhold' ); ?></h3>
					<ul class="sh-ticks">
						<?php foreach ( $b['indigital'] as $line ) : ?>
							<li><?php sayhold_the_icon( 'check', 16 ); ?><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<dl class="sh-specs">
				<?php
				$specs = array(
					__( 'Material', 'sayhold' )          => $b['material'],
					__( 'Size', 'sayhold' )              => $b['size'],
					__( 'Made by', 'sayhold' )           => trim( $b['studio'] . ( $b['studio_place'] ? ', ' . $b['studio_place'] : '' ), ', ' ),
					/* translators: %d: days. */
					__( 'Making time', 'sayhold' )       => sprintf( _n( '%d business day after proof approval', '%d business days after proof approval', $b['lead_days'], 'sayhold' ), $b['lead_days'] ),
					__( 'How it plays', 'sayhold' )      => 'nfc' === $b['tag'] ? __( 'NFC tap tag and a printed code', 'sayhold' ) : __( 'Printed code', 'sayhold' ),
					__( 'Materials & packaging', 'sayhold' ) => $b['eco'],
				);
				foreach ( $specs as $label => $value ) :
					if ( ! $value ) {
						continue;
					}
					?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</section>
		<section class="sh-promise sh-promise--pdp" aria-label="<?php esc_attr_e( 'Built to keep', 'sayhold' ); ?>">
			<?php foreach ( sayhold_promises() as $p ) : ?>
				<div class="sh-promise__item"><?php sayhold_the_icon( $p[0], 22 ); ?><strong><?php echo esc_html( $p[1] ); ?></strong><span><?php echo esc_html( $p[2] ); ?></span></div>
			<?php endforeach; ?>
		</section>
		<?php
	},
	5
);

add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		unset( $tabs['additional_information'] );
		if ( isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = __( 'The story', 'sayhold' );
		}
		return $tabs;
	},
	20
);
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_reviews_heading', '__return_empty_string' );

/* Bag ---------------------------------------------------------------------- */

/**
 * Bag link with count.
 *
 * @return string
 */
function sayhold_bag_link() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<a class="sh-iconbtn sh-bag" href="' . esc_url( wc_get_cart_url() ) . '">' . sayhold_t_icon( 'bag', 22 ) . '<span class="screen-reader-text">' . esc_html__( 'Bag', 'sayhold' ) . '</span><span class="sh-bag__count' . ( $count ? '' : ' is-empty' ) . '">' . (int) $count . '</span></a>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['a.sh-bag'] = sayhold_bag_link();
		return $fragments;
	}
);

add_action(
	'woocommerce_cart_is_empty',
	function () {
		echo '<p class="sh-empty-cta"><a class="sh-btn" href="' . esc_url( sayhold_shop_url() ) . '">' . esc_html__( 'Find a gift', 'sayhold' ) . '</a> <a class="sh-btn sh-btn--ghost" href="' . esc_url( sayhold_url( 'how' ) ) . '">' . esc_html__( 'How it works', 'sayhold' ) . '</a></p>';
	},
	20
);

/**
 * Proof reassurance beside the place-order button.
 */
add_action(
	'woocommerce_review_order_before_submit',
	function () {
		echo '<p class="sh-checkout-note">' . sayhold_t_icon( 'eye', 16 ) . esc_html__( 'We email you a proof within one working day. Nothing is made until you approve it.', 'sayhold' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

/**
 * Price display in loops: "from" when finishes add cost.
 */
add_filter(
	'woocommerce_get_price_html',
	function ( $html, $product ) {
		if ( ! is_admin() && function_exists( 'sayhold_bundle' ) && ! is_product() && $product->is_type( 'simple' ) ) {
			$b = sayhold_bundle( $product );
			foreach ( $b['finishes'] as $f ) {
				if ( $f['price'] > 0 ) {
					return '<span class="sh-from">' . esc_html__( 'from', 'sayhold' ) . '</span> ' . $html;
				}
			}
		}
		return $html;
	},
	10,
	2
);
