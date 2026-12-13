<?php
/**
 * Template Name: How it works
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
		<section class="by-roles" aria-labelledby="by-roles-h">
			<h2 id="by-roles-h" class="screen-reader-text"><?php esc_html_e( 'Who Boomyard is for', 'boomyard' ); ?></h2>
			<article class="by-role">
				<h3><?php esc_html_e( 'Buyers', 'boomyard' ); ?></h3>
				<p><?php esc_html_e( 'Search by family, maker, condition and price. Ask the seller anything, try the instrument first, and pay through Boomyard so your money is held until it arrives as described.', 'boomyard' ); ?></p>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'Browse instruments', 'boomyard' ); ?></a>
			</article>
			<article class="by-role">
				<h3><?php esc_html_e( 'Sellers', 'boomyard' ); ?></h3>
				<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'List for free with photos, a condition grade and known issues. Accept offers, play-tests and rentals if you like. Pay %s%% only when it sells.', 'boomyard' ), boomyard_setting( 'fee_pct' ) ) ); ?></p>
				<a href="<?php echo esc_url( boomyard_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell an instrument', 'boomyard' ); ?></a>
			</article>
			<article class="by-role">
				<h3><?php esc_html_e( 'Pros', 'boomyard' ); ?></h3>
				<p><?php esc_html_e( 'Luthiers, tuners, repair techs and teachers list services in three packages. Buyers book you to check an instrument before they pay, or to set it up after.', 'boomyard' ); ?></p>
				<a href="<?php echo esc_url( boomyard_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ) ); ?>"><?php esc_html_e( 'Join as a pro', 'boomyard' ); ?></a>
			</article>
		</section>

		<section class="by-flow by-flow--light" aria-labelledby="by-hflow-h">
			<h2 id="by-hflow-h"><?php esc_html_e( 'A purchase, step by step', 'boomyard' ); ?></h2>
			<ol class="by-flow__steps">
				<li><h3><?php esc_html_e( 'Request or offer', 'boomyard' ); ?></h3><p><?php esc_html_e( 'Request to buy at the asking price, or make an offer if the seller takes them. Requests expire after three days.', 'boomyard' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Seller accepts or counters', 'boomyard' ); ?></h3><p><?php esc_html_e( 'Once accepted, the instrument is reserved for you and you can share contact details.', 'boomyard' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Pay through Boomyard', 'boomyard' ); ?></h3><p><?php esc_html_e( 'We hold the payment. The seller ships with tracking, or you collect it.', 'boomyard' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Inspect it', 'boomyard' ); ?></h3><p><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'You have %d hours after delivery to check it. If something is wrong, report a problem and the payment stays held.', 'boomyard' ), (int) boomyard_setting( 'inspection_hours' ) ) ); ?></p></li>
				<li><h3><?php esc_html_e( 'Done and reviewed', 'boomyard' ); ?></h3><p><?php esc_html_e( 'The seller is paid, minus the fee, and you review each other.', 'boomyard' ); ?></p></li>
			</ol>
		</section>

		<section class="by-split" aria-labelledby="by-mod-h">
			<div>
				<h2 id="by-mod-h"><?php esc_html_e( 'How we keep it honest', 'boomyard' ); ?></h2>
				<ul class="by-ticks">
					<li><?php esc_html_e( 'A moderator reviews every new listing and service before it goes live, and again when a seller makes big changes.', 'boomyard' ); ?></li>
					<li><?php esc_html_e( 'We flag listings that ask for payment off the platform, hide photos or price far below the going rate.', 'boomyard' ); ?></li>
					<li><?php esc_html_e( 'Phone numbers, emails and links are hidden in messages until a deal is accepted.', 'boomyard' ); ?></li>
					<li><?php esc_html_e( 'Only members who completed a deal can review each other.', 'boomyard' ); ?></li>
					<li><?php esc_html_e( 'Anyone can report a listing, service or member, and a moderator looks at it within one working day.', 'boomyard' ); ?></li>
				</ul>
				<p><a href="<?php echo esc_url( boomyard_page_url( 'safety' ) ); ?>"><?php esc_html_e( 'Read trust and safety', 'boomyard' ); ?></a></p>
			</div>
			<div class="by-split__img"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/band-workshop.jpg' ); ?>" alt="" loading="lazy" width="1600" height="900"></div>
		</section>

		<section class="by-section" aria-labelledby="by-how-faq">
			<h2 id="by-how-faq"><?php esc_html_e( 'Questions', 'boomyard' ); ?></h2>
			<?php
			boomyard_faq(
				array(
					array( __( 'Is Boomyard a shop?', 'boomyard' ), __( 'No. Every instrument is sold by an independent member, and every service is offered by an independent pro. Boomyard runs the marketplace, holds payments and handles disputes.', 'boomyard' ) ),
					array( __( 'What if the instrument is not as described?', 'boomyard' ), __( 'Report a problem during the inspection window. The payment stays held while our support team looks at the listing, the messages and your photos, and we refund you if the seller misdescribed it.', 'boomyard' ) ),
					array( __( 'Can I meet the seller in person?', 'boomyard' ), __( 'Yes. Book a play-test from the listing, or choose local pickup. Meet somewhere public, and pay through Boomyard rather than in cash.', 'boomyard' ) ),
					array( __( 'Can I be a buyer and a seller?', 'boomyard' ), __( 'Yes. Everyone starts with one account. Turn on selling or pro services from your dashboard whenever you are ready.', 'boomyard' ) ),
				)
			);
			?>
		</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
