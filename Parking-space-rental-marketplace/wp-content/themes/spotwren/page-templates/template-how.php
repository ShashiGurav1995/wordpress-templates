<?php
/**
 * Template Name: How it works
 *
 * @package Spotwren
 */

get_header();
the_post();
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php esc_html_e( 'How booking a parking space works', 'spotwren' ); ?></h1>
		<p class="lede" data-reveal><?php esc_html_e( 'Spotwren connects drivers with people who have a driveway, garage or bay to spare. Here is what happens from search to parked.', 'spotwren' ); ?></p>
	</div>
</header>
<section class="section">
	<div class="wrap">
		<div class="steps" data-steps>
			<div class="step" data-reveal><div class="step__n">1</div><h3><?php esc_html_e( 'Search', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Choose a neighborhood or landmark, a date and how long you need. Filter by price, EV charging, cover, gated access or vehicle size, and see pins on the map.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">2</div><h3><?php esc_html_e( 'Book', 'spotwren' ); ?></h3><p><?php esc_html_e( 'The booking panel checks free bays as you change times and shows the full total, fee included. Add your vehicle and plate at checkout. Instant-book spaces confirm on the spot.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">3</div><h3><?php esc_html_e( 'Park', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Your bookings show the exact address and access steps once confirmed. Message the host from the same thread. After your stay, leave a review.', 'spotwren' ); ?></p></div>
		</div>
	</div>
</section>
<section class="section section--paper2">
	<div class="wrap split">
		<div class="split__panel split__panel--drive" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Trust and safety', 'spotwren' ); ?></span>
			<h2><?php esc_html_e( 'Every listing is checked by a person', 'spotwren' ); ?></h2>
			<ul>
				<li><?php echo spotwren_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Moderators approve new spaces and every edit before they appear in search.', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Hosts can be verified after a manual identity and permission check.', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Only completed bookings can be reviewed, and reviews are moderated.', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Report any listing or review in two clicks. Reports go straight to the moderation queue.', 'spotwren' ); ?></span></li>
			</ul>
		</div>
		<div class="split__panel split__panel--host" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Instant or request', 'spotwren' ); ?></span>
			<h2 style="color:#fff"><?php esc_html_e( 'Two ways a booking is confirmed', 'spotwren' ); ?></h2>
			<ul>
				<li><?php echo spotwren_icon( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Instant book', 'spotwren' ); ?></strong>: <?php esc_html_e( 'if a bay is free for your times, you are confirmed immediately.', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Request to book', 'spotwren' ); ?></strong>: <?php esc_html_e( 'the host accepts or declines. Requests that are not answered expire at the start time.', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Multi-bay spaces accept as many overlapping bookings as they have bays, and never more.', 'spotwren' ); ?></span></li>
			</ul>
			<a class="btn btn--accent" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Start searching', 'spotwren' ); ?></a>
		</div>
	</div>
</section>
<section class="section">
	<div class="wrap--narrow faq">
		<h2 data-reveal><?php esc_html_e( 'Questions drivers ask', 'spotwren' ); ?></h2>
		<?php foreach ( spotwren_faqs( 'how' ) as $q ) : ?>
			<details data-reveal><summary><?php echo esc_html( $q[0] ); ?></summary><div><p><?php echo esc_html( $q[1] ); ?></p></div></details>
		<?php endforeach; ?>
		<div class="entry"><?php the_content(); ?></div>
	</div>
</section>
<?php
get_footer();
