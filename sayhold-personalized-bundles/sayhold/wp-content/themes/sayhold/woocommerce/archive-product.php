<?php
/**
 * Shop, category, occasion and format listings with a filter rail.
 *
 * @package Sayhold
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// phpcs:disable WordPress.Security.NonceVerification
$sh_term    = is_product_taxonomy() ? get_queried_object() : null;
$sh_active  = function_exists( 'sayhold_active_filters' ) ? sayhold_active_filters() : array();
$sh_min     = isset( $_GET['min_price'] ) && '' !== $_GET['min_price'] ? absint( $_GET['min_price'] ) : '';
$sh_max     = isset( $_GET['max_price'] ) && '' !== $_GET['max_price'] ? absint( $_GET['max_price'] ) : '';
$sh_rating  = isset( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '';
$sh_orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : '';
$sh_search  = is_search() ? get_search_query() : '';
// phpcs:enable

if ( $sh_term ) {
	$sh_base = get_term_link( $sh_term );
} else {
	$sh_base = wc_get_page_permalink( 'shop' );
}
$sh_img  = $sh_term && function_exists( 'sayhold_term_image_id' ) ? sayhold_term_image_id( $sh_term ) : 0;
$sh_tax  = array(
	'product_cat' => array( 'f_cat', __( 'Piece', 'sayhold' ) ),
	'sh_occasion' => array( 'f_occasion', __( 'Occasion', 'sayhold' ) ),
	'sh_format'   => array( 'f_format', __( 'What it plays', 'sayhold' ) ),
);
$sh_any_filter = $sh_active || '' !== $sh_min || '' !== $sh_max || $sh_rating;

/**
 * Current URL without one filter value.
 */
$sh_without = function ( $param, $value = null ) use ( $sh_base, $sh_search ) {
	$args = array();
	foreach ( $_GET as $k => $v ) { // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'paged' === $k || 'product-page' === $k ) {
			continue;
		}
		$args[ $k ] = is_array( $v ) ? implode( ',', array_map( 'sanitize_text_field', wp_unslash( $v ) ) ) : sanitize_text_field( wp_unslash( $v ) );
	}
	if ( null === $value ) {
		unset( $args[ $param ] );
	} elseif ( isset( $args[ $param ] ) ) {
		$left = array_diff( explode( ',', $args[ $param ] ), array( $value ) );
		if ( $left ) {
			$args[ $param ] = implode( ',', $left );
		} else {
			unset( $args[ $param ] );
		}
	}
	return add_query_arg( $args, $sh_base );
};

do_action( 'woocommerce_before_main_content' );
?>

<header class="sh-shophead<?php echo $sh_img ? ' has-media' : ''; ?>">
	<div class="sh-shophead__copy">
		<?php sayhold_breadcrumbs(); ?>
		<?php if ( $sh_term && 'product_cat' !== $sh_term->taxonomy ) : ?>
			<p class="sh-eyebrow"><?php echo esc_html( get_taxonomy( $sh_term->taxonomy )->labels->singular_name ); ?></p>
		<?php endif; ?>
		<h1 class="sh-h1">
			<?php
			if ( $sh_term && function_exists( 'sayhold_term_title' ) ) {
				echo esc_html( sayhold_term_title( $sh_term ) );
			} else {
				woocommerce_page_title();
			}
			?>
		</h1>
		<?php
		if ( $sh_term && $sh_term->description ) {
			echo '<div class="sh-lede">' . wp_kses_post( wpautop( $sh_term->description ) ) . '</div>';
		} elseif ( is_shop() && ! is_search() ) {
			echo '<p class="sh-lede">' . esc_html( sayhold_mod( 'shop_intro' ) ) . '</p>';
		}
		?>
	</div>
	<?php if ( $sh_img ) : ?>
		<div class="sh-shophead__media"><?php echo wp_get_attachment_image( $sh_img, 'sayhold-card', false, array( 'alt' => '' ) ); ?></div>
	<?php endif; ?>
</header>

<?php
if ( is_shop() && ! is_search() && ! $sh_any_filter && taxonomy_exists( 'sh_occasion' ) ) {
	$sh_occ = get_terms(
		array(
			'taxonomy'   => 'sh_occasion',
			'hide_empty' => true,
		)
	);
	if ( $sh_occ && ! is_wp_error( $sh_occ ) ) {
		echo '<nav class="sh-chiprow" aria-label="' . esc_attr__( 'Occasions', 'sayhold' ) . '">';
		foreach ( $sh_occ as $sh_o ) {
			echo '<a class="sh-pill" href="' . esc_url( get_term_link( $sh_o ) ) . '">' . esc_html( $sh_o->name ) . '</a>';
		}
		echo '</nav>';
	}
}
?>

<div class="sh-shop">
	<aside class="sh-filters" id="sh-filters" data-sh-filters aria-label="<?php esc_attr_e( 'Filters', 'sayhold' ); ?>">
		<div class="sh-filters__head">
			<h2 class="sh-filters__title"><?php sayhold_the_icon( 'filter', 18 ); ?> <?php esc_html_e( 'Filter', 'sayhold' ); ?></h2>
			<button type="button" class="sh-iconbtn sh-filters__close" data-sh-filters-close><?php sayhold_the_icon( 'close', 20 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'sayhold' ); ?></span></button>
		</div>
		<form class="sh-filters__form" method="get" action="<?php echo esc_url( $sh_base ); ?>" data-sh-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( $sh_search ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( $sh_orderby ) : ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( $sh_orderby ); ?>">
			<?php endif; ?>

			<?php
			foreach ( $sh_tax as $sh_taxonomy => $sh_conf ) :
				if ( ! taxonomy_exists( $sh_taxonomy ) || ( $sh_term && $sh_term->taxonomy === $sh_taxonomy ) ) {
					continue;
				}
				$sh_terms = get_terms(
					array(
						'taxonomy'   => $sh_taxonomy,
						'hide_empty' => true,
						'exclude'    => 'product_cat' === $sh_taxonomy ? array( (int) get_option( 'default_product_cat' ) ) : array(),
					)
				);
				if ( ! $sh_terms || is_wp_error( $sh_terms ) ) {
					continue;
				}
				$sh_sel = isset( $sh_active[ $sh_taxonomy ] ) ? $sh_active[ $sh_taxonomy ] : array();
				?>
				<fieldset class="sh-filter">
					<legend class="sh-filter__title"><?php echo esc_html( $sh_conf[1] ); ?></legend>
					<?php foreach ( $sh_terms as $sh_t ) : ?>
						<label class="sh-check">
							<input type="checkbox" name="<?php echo esc_attr( $sh_conf[0] ); ?>[]" value="<?php echo esc_attr( $sh_t->slug ); ?>" <?php checked( in_array( $sh_t->slug, $sh_sel, true ) ); ?>>
							<span>
								<?php
								if ( 'sh_format' === $sh_taxonomy ) {
									sayhold_the_icon( $sh_t->slug, 16 );
								}
								echo esc_html( $sh_t->name );
								?>
							</span>
							<small><?php echo (int) $sh_t->count; ?></small>
						</label>
					<?php endforeach; ?>
				</fieldset>
			<?php endforeach; ?>

			<fieldset class="sh-filter">
				<legend class="sh-filter__title"><?php esc_html_e( 'Price', 'sayhold' ); ?></legend>
				<div class="sh-filter__price">
					<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'sayhold' ); ?></span><input type="number" inputmode="numeric" min="0" step="1" name="min_price" value="<?php echo esc_attr( $sh_min ); ?>" placeholder="<?php echo esc_attr( get_woocommerce_currency_symbol() . '0' ); ?>"></label>
					<span aria-hidden="true">–</span>
					<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'sayhold' ); ?></span><input type="number" inputmode="numeric" min="0" step="1" name="max_price" value="<?php echo esc_attr( $sh_max ); ?>" placeholder="<?php echo esc_attr( get_woocommerce_currency_symbol() . '150' ); ?>"></label>
				</div>
			</fieldset>

			<fieldset class="sh-filter">
				<legend class="sh-filter__title"><?php esc_html_e( 'Rating & timing', 'sayhold' ); ?></legend>
				<label class="sh-check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( '4,5', $sh_rating ); ?>><span><?php esc_html_e( '4 stars and up', 'sayhold' ); ?></span></label>
				<label class="sh-check"><input type="checkbox" name="f_fast" value="1" <?php checked( ! empty( $sh_active['fast'] ) ); ?>><span><?php esc_html_e( 'Made in 3 days or less', 'sayhold' ); ?></span></label>
			</fieldset>

			<div class="sh-filters__actions">
				<button type="submit" class="sh-btn"><?php esc_html_e( 'Show results', 'sayhold' ); ?></button>
				<?php if ( $sh_any_filter ) : ?>
					<a class="sh-link" href="<?php echo esc_url( $sh_search ? add_query_arg( array( 's' => $sh_search, 'post_type' => 'product' ), home_url( '/' ) ) : $sh_base ); ?>"><?php esc_html_e( 'Clear all', 'sayhold' ); ?></a>
				<?php endif; ?>
			</div>
		</form>
	</aside>

	<div class="sh-shop__main">
		<div class="sh-toolbar">
			<button type="button" class="sh-btn sh-btn--ghost sh-btn--sm sh-toolbar__filters" aria-controls="sh-filters" aria-expanded="false" data-sh-filters-open><?php sayhold_the_icon( 'filter', 16 ); ?> <?php esc_html_e( 'Filter', 'sayhold' ); ?></button>
			<p class="sh-toolbar__count">
				<?php
				$sh_total = (int) wc_get_loop_prop( 'total' );
				/* translators: %d: number of pieces. */
				echo esc_html( sprintf( _n( '%d piece', '%d pieces', $sh_total, 'sayhold' ), $sh_total ) );
				?>
			</p>
			<?php woocommerce_catalog_ordering(); ?>
		</div>

		<?php if ( $sh_any_filter ) : ?>
			<ul class="sh-chips sh-chips--active" aria-label="<?php esc_attr_e( 'Active filters', 'sayhold' ); ?>">
				<?php
				foreach ( $sh_tax as $sh_taxonomy => $sh_conf ) {
					if ( empty( $sh_active[ $sh_taxonomy ] ) ) {
						continue;
					}
					foreach ( $sh_active[ $sh_taxonomy ] as $sh_slug ) {
						$sh_t = get_term_by( 'slug', $sh_slug, $sh_taxonomy );
						if ( $sh_t ) {
							/* translators: %s: filter. */
							echo '<li><a class="sh-chip is-active" href="' . esc_url( $sh_without( $sh_conf[0], $sh_slug ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Remove filter: %s', 'sayhold' ), $sh_t->name ) ) . '">' . esc_html( $sh_t->name ) . ' ×</a></li>';
						}
					}
				}
				if ( '' !== $sh_min || '' !== $sh_max ) {
					$sh_label = ( '' !== $sh_min ? sayhold_money( $sh_min ) : sayhold_money( 0 ) ) . ' – ' . ( '' !== $sh_max ? sayhold_money( $sh_max ) : '∞' );
					echo '<li><a class="sh-chip is-active" href="' . esc_url( remove_query_arg( array( 'min_price', 'max_price' ), $sh_without( 'min_price' ) ) ) . '">' . esc_html( $sh_label ) . ' ×</a></li>';
				}
				if ( $sh_rating ) {
					echo '<li><a class="sh-chip is-active" href="' . esc_url( $sh_without( 'rating_filter' ) ) . '">' . esc_html__( '4 stars and up', 'sayhold' ) . ' ×</a></li>';
				}
				if ( ! empty( $sh_active['fast'] ) ) {
					echo '<li><a class="sh-chip is-active" href="' . esc_url( $sh_without( 'f_fast' ) ) . '">' . esc_html__( 'Made in 3 days', 'sayhold' ) . ' ×</a></li>';
				}
				?>
			</ul>
		<?php endif; ?>

		<?php
		if ( woocommerce_product_loop() ) {
			do_action( 'woocommerce_before_shop_loop' );
			woocommerce_product_loop_start();
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			woocommerce_product_loop_end();
			do_action( 'woocommerce_after_shop_loop' );
		} else {
			echo '<div class="sh-noresults">';
			echo '<h2 class="sh-h3">' . esc_html__( 'Nothing matches all of those', 'sayhold' ) . '</h2>';
			echo '<p>' . esc_html__( 'Try removing a filter, or tell us what you have in mind: many studios can make a one-off.', 'sayhold' ) . '</p>';
			echo '<p><a class="sh-btn" href="' . esc_url( $sh_base ) . '">' . esc_html__( 'Clear filters', 'sayhold' ) . '</a> <a class="sh-btn sh-btn--ghost" href="' . esc_url( sayhold_url( 'contact' ) ) . '">' . esc_html__( 'Ask the studio', 'sayhold' ) . '</a></p>';
			echo '</div>';
		}
		?>
	</div>
</div>

<?php
if ( $sh_term && ! $sh_any_filter && in_array( $sh_term->taxonomy, array( 'sh_occasion', 'sh_format' ), true ) ) :
	?>
	<section class="sh-termfoot">
		<div class="sh-termfoot__item"><?php sayhold_the_icon( 'eye', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'See it before we make it', 'sayhold' ); ?></h2><p><?php esc_html_e( 'Every order gets a free proof of the engraving within one working day.', 'sayhold' ); ?></p></div>
		<div class="sh-termfoot__item"><?php sayhold_the_icon( 'mic', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'Record it when you are ready', 'sayhold' ); ?></h2><p><?php esc_html_e( 'Add the recording after checkout, change it later, or book a free session with us.', 'sayhold' ); ?></p></div>
		<div class="sh-termfoot__item"><?php sayhold_the_icon( 'calendar', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'Open it on the day', 'sayhold' ); ?></h2><p><?php esc_html_e( 'Lock the Say page until a date and we email the recipient when it opens.', 'sayhold' ); ?></p></div>
	</section>
	<?php
endif;

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
