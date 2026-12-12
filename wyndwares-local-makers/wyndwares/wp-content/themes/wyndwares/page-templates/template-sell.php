<?php
/**
 * Template Name: Sell on Wyndwares
 *
 * @package Wyndwares
 */

get_header();

$wynd_core = wyndwares_core();
$wynd_cta  = home_url( '/' );
$wynd_lbl  = __( 'Apply for a maker shop', 'wyndwares' );
if ( $wynd_core ) {
	if ( wynd_is_maker() ) {
		$wynd_cta = wynd_dashboard_url( 'listings' );
		$wynd_lbl = __( 'Go to your shop', 'wyndwares' );
	} elseif ( is_user_logged_in() ) {
		$wynd_cta = wynd_dashboard_url( 'sell' );
	} else {
		$wynd_cta = wynd_page_url( 'join', array( 'as' => 'maker' ) );
	}
}

while ( have_posts() ) :
	the_post();
	?>
	<section class="sell-hero">
		<div class="wrap sell-hero__grid">
			<div class="sell-hero__copy">
				<?php wyndwares_breadcrumbs(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p class="center-row center-row--start">
					<a class="btn btn--primary" href="<?php echo esc_url( $wynd_cta ); ?>"><?php echo esc_html( $wynd_lbl ); ?></a>
					<?php if ( $wynd_core ) : ?>
						<a class="link-more" href="<?php echo esc_url( wynd_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See fees', 'wyndwares' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="sell-hero__img"><?php the_post_thumbnail( 'wyndwares-square', array( 'fetchpriority' => 'high' ) ); ?></figure>
			<?php endif; ?>
		</div>
	</section>

	<div class="wrap">
		<section class="section" aria-labelledby="why-title">
			<h2 id="why-title"><?php esc_html_e( 'Why makers sell here', 'wyndwares' ); ?></h2>
			<div class="benefits">
				<div class="benefit">
					<h3><?php esc_html_e( 'Buyers on your doorstep', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'People search by neighbourhood, so you show up for the streets around your workshop, not against ten thousand sellers abroad.', 'wyndwares' ); ?></p>
				</div>
				<div class="benefit">
					<h3><?php esc_html_e( 'No courier boxes unless you want them', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'Offer collection, local hand delivery, post, or any mix. Set your own delivery fees.', 'wyndwares' ); ?></p>
				</div>
				<div class="benefit">
					<h3><?php esc_html_e( 'Workshops, sorted', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'List classes with dates and seat limits. Seats are held as you accept bookings, so you never overbook.', 'wyndwares' ); ?></p>
				</div>
				<div class="benefit">
					<h3><?php esc_html_e( 'You accept every order', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'Requests, not instant checkout: check stock and kiln space, quote commissions, then say yes.', 'wyndwares' ); ?></p>
				</div>
			</div>
		</section>

		<section class="section section--line" aria-labelledby="start-title">
			<h2 id="start-title"><?php esc_html_e( 'Getting started', 'wyndwares' ); ?></h2>
			<ol class="steps">
				<li class="step"><h3><?php esc_html_e( 'Apply', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Five minutes: your shop name, craft, neighbourhood and a few lines about your work.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'We read it', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'A moderator approves new shops, usually within two working days.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Add listings', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Photos, price, stock or lead time, and how buyers can get it. Your first listings are checked too.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Get verified', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'A quick visit or video call to your workshop earns the badge, and new listings go live straight away.', 'wyndwares' ); ?></p></li>
			</ol>
		</section>

		<?php if ( $wynd_core ) : ?>
			<section class="section section--line fee-strip" aria-labelledby="fees-title">
				<div>
					<h2 id="fees-title"><?php esc_html_e( 'What it costs', 'wyndwares' ); ?></h2>
					<p><?php /* translators: %s: percent */ echo esc_html( sprintf( __( 'Nothing to join or list. %s%% of each completed order. Busy shops can switch to Studio for a lower rate.', 'wyndwares' ), number_format_i18n( (float) wynd_opt( 'fee_percent' ), 0 ) ) ); ?></p>
				</div>
				<a class="btn btn--ghost" href="<?php echo esc_url( wynd_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Work out your fees', 'wyndwares' ); ?></a>
			</section>
		<?php endif; ?>

		<?php if ( get_the_content() ) : ?>
			<div class="prose section section--flush"><?php the_content(); ?></div>
		<?php endif; ?>

		<div class="section">
			<div class="sell-band">
				<div class="sell-band__copy">
					<h2><?php esc_html_e( 'Ready when you are', 'wyndwares' ); ?></h2>
					<p><?php esc_html_e( 'Apply today and list your first pieces as soon as your shop is approved.', 'wyndwares' ); ?></p>
					<p class="sell-band__actions"><a class="btn btn--light" href="<?php echo esc_url( $wynd_cta ); ?>"><?php echo esc_html( $wynd_lbl ); ?></a></p>
				</div>
				<?php echo wyndwares_mark( 120 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
