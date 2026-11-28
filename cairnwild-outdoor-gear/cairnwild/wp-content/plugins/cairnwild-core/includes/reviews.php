<?php
/**
 * Review breakdown above WooCommerce product reviews.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Swap the reviews tab callback to prepend a rating histogram.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function cairnwild_reviews_tab( $tabs ) {
	if ( isset( $tabs['reviews'] ) ) {
		$tabs['reviews']['callback'] = 'cairnwild_reviews_tab_content';
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'cairnwild_reviews_tab', 98 );

/**
 * Reviews tab: summary + standard WooCommerce reviews template.
 */
function cairnwild_reviews_tab_content() {
	global $product;
	$count = $product ? (int) $product->get_review_count() : 0;
	if ( $count > 0 ) {
		$counts  = $product->get_rating_counts();
		$average = (float) $product->get_average_rating();
		?>
		<div class="cw-review-summary">
			<div class="cw-review-summary__score">
				<strong><?php echo esc_html( number_format_i18n( $average, 1 ) ); ?></strong>
				<?php echo wc_get_rating_html( $average, $count ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php /* translators: %d: review count */ ?>
				<span><?php echo esc_html( sprintf( _n( '%d verified review', '%d verified reviews', $count, 'cairnwild-core' ), $count ) ); ?></span>
			</div>
			<div class="cw-review-summary__bars">
				<?php
				for ( $star = 5; $star >= 1; $star-- ) {
					$n   = isset( $counts[ $star ] ) ? (int) $counts[ $star ] : 0;
					$pct = $count ? round( $n / $count * 100 ) : 0;
					printf(
						'<div class="cw-bar"><span>%1$d ★</span><span class="cw-bar__track"><span style="width:%2$d%%"></span></span><span>%3$d</span></div>',
						absint( $star ),
						absint( $pct ),
						absint( $n )
					);
				}
				?>
			</div>
		</div>
		<?php
	}
	comments_template();
}

/**
 * Nudge reviewers to mention trip conditions (more useful reviews, better long-tail SEO).
 *
 * @param array $form Comment form args.
 * @return array
 */
function cairnwild_review_form( $form ) {
	if ( isset( $form['comment_field'] ) ) {
		$form['comment_field'] = str_replace( '<textarea', '<textarea placeholder="' . esc_attr__( 'Where did you take it? Weather, nights used, what you loved, what you would change…', 'cairnwild-core' ) . '"', $form['comment_field'] );
	}
	return $form;
}
add_filter( 'woocommerce_product_review_comment_form_args', 'cairnwild_review_form' );
