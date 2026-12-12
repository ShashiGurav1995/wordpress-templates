<?php
/**
 * Template Name: Fees and price guide
 *
 * @package Resonest
 */

get_header();
$rn_core = function_exists( 'resonest_listing' );
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-page rn-landing">
		<?php resonest_breadcrumbs(); ?>
		<header class="rn-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="rn-landing__intro"><?php the_content(); ?></div>
		</header>

		<?php if ( $rn_core ) : ?>
		<section class="rn-fees" aria-labelledby="rn-fees-h">
			<h2 id="rn-fees-h"><?php esc_html_e( 'What Resonest costs', 'resonest' ); ?></h2>
			<div class="rn-fees__grid">
				<div class="rn-fee">
					<p class="rn-fee__who"><?php esc_html_e( 'Buyers', 'resonest' ); ?></p>
					<p class="rn-fee__amount"><?php echo esc_html( resonest_money( 0 ) ); ?></p>
					<p><?php esc_html_e( 'No buyer fee. You pay the price on the listing plus any shipping shown.', 'resonest' ); ?></p>
				</div>
				<div class="rn-fee rn-fee--main">
					<p class="rn-fee__who"><?php esc_html_e( 'Sellers', 'resonest' ); ?></p>
					<p class="rn-fee__amount"><?php echo esc_html( resonest_setting( 'fee_pct' ) ); ?>%</p>
					<p><?php /* translators: %s: minimum fee */ echo esc_html( sprintf( __( 'Of the sale price, only when it sells, with a minimum of %s. Listing, play-tests and messages are free.', 'resonest' ), resonest_money( resonest_setting( 'fee_min' ) ) ) ); ?></p>
				</div>
				<div class="rn-fee">
					<p class="rn-fee__who"><?php esc_html_e( 'Pros', 'resonest' ); ?></p>
					<p class="rn-fee__amount"><?php echo esc_html( resonest_setting( 'pro_fee_pct' ) ); ?>%</p>
					<p><?php esc_html_e( 'Of each completed booking. Your profile and service pages are free.', 'resonest' ); ?></p>
				</div>
			</div>
			<div class="rn-fees__calc">
				<h3><?php esc_html_e( 'Work out what you keep', 'resonest' ); ?></h3>
				<?php echo do_shortcode( '[resonest_fee_calculator]' ); ?>
			</div>
		</section>

		<section class="rn-section" aria-labelledby="rn-guide-h">
			<h2 id="rn-guide-h"><?php esc_html_e( 'Used instrument price guide', 'resonest' ); ?></h2>
			<p class="rn-section__lede"><?php esc_html_e( 'Live from listings and sales on Resonest. Use it to price your instrument or to judge whether an asking price is fair.', 'resonest' ); ?></p>
			<?php echo do_shortcode( '[resonest_price_guide]' ); ?>
		</section>

		<section class="rn-section" aria-labelledby="rn-price-faq">
			<h2 id="rn-price-faq"><?php esc_html_e( 'Pricing questions', 'resonest' ); ?></h2>
			<?php
			resonest_faq(
				array(
					array( __( 'How should I price a used instrument?', 'resonest' ), __( 'Start from the typical price for its family in the guide above, then adjust for condition, year, maker and what is included. Instruments in Excellent condition with a case and a recent setup sell near the top of the range.', 'resonest' ) ),
					array( __( 'When do sellers get paid?', 'resonest' ), __( 'When the buyer confirms the instrument arrived as described, or automatically when the inspection window ends without a problem being reported.', 'resonest' ) ),
					array( __( 'Are there fees for play-tests or rentals?', 'resonest' ), __( 'Play-tests are free for both sides. For rent-to-try, the seller fee applies to the rental amount, and the deposit is returned in full.', 'resonest' ) ),
					array( __( 'Is the sold price shown publicly?', 'resonest' ), __( 'Yes. Sold listings stay visible with their final price so buyers and sellers can see what instruments really go for.', 'resonest' ) ),
				)
			);
			?>
		</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
