<?php
/**
 * Template Name: Host landing
 *
 * @package Spotwren
 */

get_header();
the_post();
$join = is_user_logged_in() ? ( spw_is_host() ? spw_page_url( 'account', array( 'tab' => 'space' ) ) : spw_page_url( 'account', array( 'tab' => 'overview' ) ) ) : spw_page_url( 'join', array( 'as' => 'host' ) );
$pct  = (float) spw_setting( 'host_fee_pct' );
$band = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_spw_demo_file', 'meta_value' => 'sw-westloop-skyline.webp', 'numberposts' => 1, 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
?>
<section class="hero">
	<div class="wrap hero__grid">
		<div>
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Become a host', 'spotwren' ); ?></span>
			<h1 data-reveal><?php esc_html_e( 'Rent out your parking space', 'spotwren' ); ?></h1>
			<p class="lede" data-reveal><?php esc_html_e( 'Turn an empty driveway, garage bay or deeded stall into steady income. You set the rates and hours, choose instant book or approve each request, and a moderator checks every listing.', 'spotwren' ); ?></p>
			<p data-reveal><a class="btn btn--accent" href="<?php echo esc_url( $join ); ?>"><?php esc_html_e( 'List your space', 'spotwren' ); ?></a> <a class="btn btn--ghost" href="#host-faq"><?php esc_html_e( 'Questions', 'spotwren' ); ?></a></p>
		</div>
		<div class="split__panel split__panel--host" style="background:var(--ink-2)" data-reveal>
			<h2 style="color:#fff;font-size:1.6rem"><?php esc_html_e( 'Estimate your earnings', 'spotwren' ); ?></h2>
			<div class="calc" data-calc style="background:var(--ink)">
				<label for="hc-days"><?php esc_html_e( 'Days booked a month', 'spotwren' ); ?> <output data-out="days">12</output></label>
				<input id="hc-days" type="range" min="2" max="30" value="12" data-in="days">
				<label for="hc-rate"><?php esc_html_e( 'Your daily rate', 'spotwren' ); ?> <output data-out="rate"><?php echo esc_html( spw_money( 25 ) ); ?></output></label>
				<input id="hc-rate" type="range" min="10" max="60" value="25" data-in="rate">
				<label for="hc-bays"><?php esc_html_e( 'Bays', 'spotwren' ); ?> <output data-out="bays">1</output></label>
				<input id="hc-bays" type="range" min="1" max="6" value="1" data-in="bays">
				<div class="calc__out"><span><?php esc_html_e( 'You keep about', 'spotwren' ); ?></span><strong data-out="earn">$255</strong></div>
				<small style="color:#9ea3ad"><?php /* translators: %s: percent */ printf( esc_html__( 'Per month, after the %s%% commission. An estimate, not a promise.', 'spotwren' ), esc_html( number_format_i18n( $pct ) ) ); ?></small>
			</div>
		</div>
	</div>
</section>
<section class="section">
	<div class="wrap">
		<h2 data-reveal><?php esc_html_e( 'Listing takes about five minutes', 'spotwren' ); ?></h2>
		<div class="steps" data-steps style="margin-top:36px">
			<div class="step" data-reveal><div class="step__n">1</div><h3><?php esc_html_e( 'Describe the space', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Pick the type, the largest vehicle it fits, features like cover or EV charging, and add clear photos of the bay and entrance.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">2</div><h3><?php esc_html_e( 'Set rates and access', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Offer hourly, daily or monthly rates. Add access hours, the number of bays and private instructions that only confirmed drivers see.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">3</div><h3><?php esc_html_e( 'Get approved and booked', 'spotwren' ); ?></h3><p><?php esc_html_e( 'A moderator reviews the listing. Once it is live, bookings and messages arrive in your account, and payouts are tracked there.', 'spotwren' ); ?></p></div>
		</div>
	</div>
</section>
<?php if ( $band ) : ?>
<section class="section--tight">
	<div class="wrap">
		<div class="gallery" style="aspect-ratio:21/8" data-reveal><?php echo wp_get_attachment_image( $band[0], 'spw-wide', false, array( 'alt' => esc_attr__( 'Chicago skyline from a West Loop garage roof', 'spotwren' ), 'loading' => 'lazy', 'data-kenburns' => '1' ) ); ?><?php echo spotwren_credit( $band[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</div>
</section>
<?php endif; ?>
<section class="section" id="host-faq">
	<div class="wrap--narrow faq">
		<h2 data-reveal><?php esc_html_e( 'Hosting questions', 'spotwren' ); ?></h2>
		<?php foreach ( spotwren_faqs( 'host' ) as $q ) : ?>
			<details data-reveal><summary><?php echo esc_html( $q[0] ); ?></summary><div><p><?php echo esc_html( $q[1] ); ?></p></div></details>
		<?php endforeach; ?>
		<div class="entry"><?php the_content(); ?></div>
		<p style="margin-top:28px"><a class="btn btn--primary" href="<?php echo esc_url( $join ); ?>"><?php esc_html_e( 'Start hosting', 'spotwren' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
