<?php
/**
 * Template Name: How it works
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
		<section class="rn-roles" aria-labelledby="rn-roles-h">
			<h2 id="rn-roles-h" class="screen-reader-text"><?php esc_html_e( 'Who Resonest is for', 'resonest' ); ?></h2>
			<article class="rn-role">
				<h3><?php esc_html_e( 'Buyers', 'resonest' ); ?></h3>
				<p><?php esc_html_e( 'Search by family, maker, condition and price. Ask the seller anything, try the instrument first, and pay through Resonest so your money is held until it arrives as described.', 'resonest' ); ?></p>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'rn_listing' ) ); ?>"><?php esc_html_e( 'Browse instruments', 'resonest' ); ?></a>
			</article>
			<article class="rn-role">
				<h3><?php esc_html_e( 'Sellers', 'resonest' ); ?></h3>
				<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'List for free with photos, a condition grade and known issues. Accept offers, play-tests and rentals if you like. Pay %s%% only when it sells.', 'resonest' ), resonest_setting( 'fee_pct' ) ) ); ?></p>
				<a href="<?php echo esc_url( resonest_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell an instrument', 'resonest' ); ?></a>
			</article>
			<article class="rn-role">
				<h3><?php esc_html_e( 'Pros', 'resonest' ); ?></h3>
				<p><?php esc_html_e( 'Luthiers, tuners, repair techs and teachers list services in three packages. Buyers book you to check an instrument before they pay, or to set it up after.', 'resonest' ); ?></p>
				<a href="<?php echo esc_url( resonest_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ) ); ?>"><?php esc_html_e( 'Join as a pro', 'resonest' ); ?></a>
			</article>
		</section>

		<section class="rn-flow rn-flow--light" aria-labelledby="rn-hflow-h">
			<h2 id="rn-hflow-h"><?php esc_html_e( 'A purchase, step by step', 'resonest' ); ?></h2>
			<ol class="rn-flow__steps">
				<li><h3><?php esc_html_e( 'Request or offer', 'resonest' ); ?></h3><p><?php esc_html_e( 'Request to buy at the asking price, or make an offer if the seller takes them. Requests expire after three days.', 'resonest' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Seller accepts or counters', 'resonest' ); ?></h3><p><?php esc_html_e( 'Once accepted, the instrument is reserved for you and you can share contact details.', 'resonest' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Pay through Resonest', 'resonest' ); ?></h3><p><?php esc_html_e( 'We hold the payment. The seller ships with tracking, or you collect it.', 'resonest' ); ?></p></li>
				<li><h3><?php esc_html_e( 'Inspect it', 'resonest' ); ?></h3><p><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'You have %d hours after delivery to check it. If something is wrong, report a problem and the payment stays held.', 'resonest' ), (int) resonest_setting( 'inspection_hours' ) ) ); ?></p></li>
				<li><h3><?php esc_html_e( 'Done and reviewed', 'resonest' ); ?></h3><p><?php esc_html_e( 'The seller is paid, minus the fee, and you review each other.', 'resonest' ); ?></p></li>
			</ol>
		</section>

		<section class="rn-split" aria-labelledby="rn-mod-h">
			<div>
				<h2 id="rn-mod-h"><?php esc_html_e( 'How we keep it honest', 'resonest' ); ?></h2>
				<ul class="rn-ticks">
					<li><?php esc_html_e( 'A moderator reviews every new listing and service before it goes live, and again when a seller makes big changes.', 'resonest' ); ?></li>
					<li><?php esc_html_e( 'We flag listings that ask for payment off the platform, hide photos or price far below the going rate.', 'resonest' ); ?></li>
					<li><?php esc_html_e( 'Phone numbers, emails and links are hidden in messages until a deal is accepted.', 'resonest' ); ?></li>
					<li><?php esc_html_e( 'Only members who completed a deal can review each other.', 'resonest' ); ?></li>
					<li><?php esc_html_e( 'Anyone can report a listing, service or member, and a moderator looks at it within one working day.', 'resonest' ); ?></li>
				</ul>
				<p><a href="<?php echo esc_url( resonest_page_url( 'safety' ) ); ?>"><?php esc_html_e( 'Read trust and safety', 'resonest' ); ?></a></p>
			</div>
			<div class="rn-split__img"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/band-workshop.jpg' ); ?>" alt="" loading="lazy" width="1600" height="900"></div>
		</section>

		<section class="rn-section" aria-labelledby="rn-how-faq">
			<h2 id="rn-how-faq"><?php esc_html_e( 'Questions', 'resonest' ); ?></h2>
			<?php
			resonest_faq(
				array(
					array( __( 'Is Resonest a shop?', 'resonest' ), __( 'No. Every instrument is sold by an independent member, and every service is offered by an independent pro. Resonest runs the marketplace, holds payments and handles disputes.', 'resonest' ) ),
					array( __( 'What if the instrument is not as described?', 'resonest' ), __( 'Report a problem during the inspection window. The payment stays held while our support team looks at the listing, the messages and your photos, and we refund you if the seller misdescribed it.', 'resonest' ) ),
					array( __( 'Can I meet the seller in person?', 'resonest' ), __( 'Yes. Book a play-test from the listing, or choose local pickup. Meet somewhere public, and pay through Resonest rather than in cash.', 'resonest' ) ),
					array( __( 'Can I be a buyer and a seller?', 'resonest' ), __( 'Yes. Everyone starts with one account. Turn on selling or pro services from your dashboard whenever you are ready.', 'resonest' ) ),
				)
			);
			?>
		</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
