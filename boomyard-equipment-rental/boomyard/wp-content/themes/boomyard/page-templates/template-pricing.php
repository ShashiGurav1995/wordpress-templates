<?php
/**
 * Template Name: Fees and price guide
 *
 * @package Boomyard
 */

get_header();
$by_core = function_exists( 'boomyard_listing' );
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page by-landing">
		<?php boomyard_breadcrumbs(); ?>
		<header class="by-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="by-landing__intro"><?php the_content(); ?></div>
		</header>

		<?php if ( $by_core ) : ?>
		<section class="by-fees" aria-labelledby="by-fees-h">
			<h2 id="by-fees-h"><?php esc_html_e( 'What Boomyard costs', 'boomyard' ); ?></h2>
			<div class="by-fees__grid">
				<div class="by-fee">
					<p class="by-fee__who"><?php esc_html_e( 'Buyers', 'boomyard' ); ?></p>
					<p class="by-fee__amount"><?php echo esc_html( boomyard_money( 0 ) ); ?></p>
					<p><?php esc_html_e( 'No buyer fee. You pay the price on the listing plus any shipping shown.', 'boomyard' ); ?></p>
				</div>
				<div class="by-fee by-fee--main">
					<p class="by-fee__who"><?php esc_html_e( 'Sellers', 'boomyard' ); ?></p>
					<p class="by-fee__amount"><?php echo esc_html( boomyard_setting( 'fee_pct' ) ); ?>%</p>
					<p><?php /* translators: %s: minimum fee */ echo esc_html( sprintf( __( 'Of the sale price, only when it sells, with a minimum of %s. Listing, play-tests and messages are free.', 'boomyard' ), boomyard_money( boomyard_setting( 'fee_min' ) ) ) ); ?></p>
				</div>
				<div class="by-fee">
					<p class="by-fee__who"><?php esc_html_e( 'Pros', 'boomyard' ); ?></p>
					<p class="by-fee__amount"><?php echo esc_html( boomyard_setting( 'pro_fee_pct' ) ); ?>%</p>
					<p><?php esc_html_e( 'Of each completed booking. Your profile and service pages are free.', 'boomyard' ); ?></p>
				</div>
			</div>
			<div class="by-fees__calc">
				<h3><?php esc_html_e( 'Work out what you keep', 'boomyard' ); ?></h3>
				<?php echo do_shortcode( '[boomyard_fee_calculator]' ); ?>
			</div>
		</section>

		<section class="by-section" aria-labelledby="by-guide-h">
			<h2 id="by-guide-h"><?php esc_html_e( 'Used instrument price guide', 'boomyard' ); ?></h2>
			<p class="by-section__lede"><?php esc_html_e( 'Live from listings and sales on Boomyard. Use it to price your instrument or to judge whether an asking price is fair.', 'boomyard' ); ?></p>
			<?php echo do_shortcode( '[boomyard_price_guide]' ); ?>
		</section>

		<section class="by-section" aria-labelledby="by-price-faq">
			<h2 id="by-price-faq"><?php esc_html_e( 'Pricing questions', 'boomyard' ); ?></h2>
			<?php
			boomyard_faq(
				array(
					array( __( 'How should I price a used instrument?', 'boomyard' ), __( 'Start from the typical price for its family in the guide above, then adjust for condition, year, maker and what is included. Instruments in Excellent condition with a case and a recent setup sell near the top of the range.', 'boomyard' ) ),
					array( __( 'When do sellers get paid?', 'boomyard' ), __( 'When the buyer confirms the instrument arrived as described, or automatically when the inspection window ends without a problem being reported.', 'boomyard' ) ),
					array( __( 'Are there fees for play-tests or rentals?', 'boomyard' ), __( 'Play-tests are free for both sides. For rent-to-try, the seller fee applies to the rental amount, and the deposit is returned in full.', 'boomyard' ) ),
					array( __( 'Is the sold price shown publicly?', 'boomyard' ), __( 'Yes. Sold listings stay visible with their final price so buyers and sellers can see what instruments really go for.', 'boomyard' ) ),
				)
			);
			?>
		</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
