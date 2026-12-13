<?php
/**
 * Front page.
 *
 * @package Spotwren
 */

get_header();

if ( ! function_exists( 'spw_areas' ) ) {
	echo '<div class="wrap section"><h1>' . esc_html__( 'Activate the Spotwren Market plugin.', 'spotwren' ) . '</h1></div>';
	get_footer();
	return;
}

$archive  = get_post_type_archive_link( 'spw_space' );
$totals   = spotwren_totals();
$featured = get_posts(
	array(
		'post_type'   => 'spw_space',
		'numberposts' => 6,
		'fields'      => 'ids',
		'meta_query'  => array( 'r' => array( 'key' => '_spw_reviews', 'type' => 'NUMERIC' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'     => array( 'r' => 'DESC' ),
	)
);
$all_ids  = get_posts( array( 'post_type' => 'spw_space', 'numberposts' => 80, 'fields' => 'ids' ) );
$quotes   = spw_reviews( array( 'limit' => 10 ) );
$prices   = spotwren_area_prices();
$words    = array( __( 'driveway', 'spotwren' ), __( 'garage', 'spotwren' ), __( 'alley pad', 'spotwren' ), __( 'EV bay', 'spotwren' ), __( 'carport', 'spotwren' ) );
?>

<section class="hero">
	<div class="wrap hero__grid">
		<div>
			<span class="eyebrow" data-reveal><?php echo esc_html( spw_setting( 'city' ) ); ?> · <?php esc_html_e( 'private parking, shared', 'spotwren' ); ?></span>
			<h1 data-reveal><?php esc_html_e( 'Park in a neighbor’s', 'spotwren' ); ?> <span class="rot" data-rotate="<?php echo esc_attr( wp_json_encode( $words ) ); ?>"><?php echo esc_html( $words[0] ); ?></span>.</h1>
			<p class="lede" data-reveal><?php esc_html_e( 'Book driveways, garages and EV bays from local hosts by the hour, day or month. You see the full price up front, and you can confirm instantly or message the host first.', 'spotwren' ); ?></p>
			<form class="searchbox" action="<?php echo esc_url( $archive ); ?>" method="get" role="search" data-reveal>
				<label><span><?php esc_html_e( 'Where', 'spotwren' ); ?></span>
					<select name="area">
						<option value=""><?php esc_html_e( 'Anywhere', 'spotwren' ); ?></option>
						<?php foreach ( spw_areas() as $slug => $a ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $a['name'] . ' · ' . $a['landmark'] ); ?></option>
						<?php endforeach; ?>
					</select></label>
				<label><span><?php esc_html_e( 'When', 'spotwren' ); ?></span><input type="date" name="date" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"></label>
				<label><span><?php esc_html_e( 'How long', 'spotwren' ); ?></span>
					<select name="mode"><option value="hourly"><?php esc_html_e( 'By the hour', 'spotwren' ); ?></option><option value="daily"><?php esc_html_e( 'By the day', 'spotwren' ); ?></option><option value="monthly"><?php esc_html_e( 'Monthly', 'spotwren' ); ?></option></select></label>
				<button class="btn btn--primary" type="submit"><?php echo spotwren_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Search', 'spotwren' ); ?></button>
			</form>
			<div class="hero__trust" data-reveal>
				<span><?php echo spotwren_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Moderated listings', 'spotwren' ); ?></span>
				<span><?php echo spotwren_icon( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Instant confirmation', 'spotwren' ); ?></span>
				<span><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Reviews from real bookings', 'spotwren' ); ?></span>
			</div>
		</div>

		<div class="hero__art" aria-hidden="true" data-parallax>
			<svg class="city" viewBox="0 0 520 440" xmlns="http://www.w3.org/2000/svg">
				<defs>
					<g id="car-r"><rect x="-19" y="-10.5" width="38" height="21" rx="7" fill="#d2562f"/><rect x="3" y="-8" width="8" height="16" rx="2.5" fill="#15171c" opacity=".75"/><rect x="-14" y="-7.5" width="6" height="15" rx="2" fill="#15171c" opacity=".55"/><circle cx="18" cy="-6.5" r="1.6" fill="#fdf1cf"/><circle cx="18" cy="6.5" r="1.6" fill="#fdf1cf"/></g>
					<g id="car-c"><rect x="-17" y="-9.5" width="34" height="19" rx="6" fill="#efeadf"/><rect x="3" y="-7" width="7" height="14" rx="2" fill="#15171c" opacity=".7"/><rect x="-12" y="-6.5" width="5" height="13" rx="2" fill="#15171c" opacity=".5"/></g>
					<g id="car-b"><rect x="-17" y="-9.5" width="34" height="19" rx="6" fill="#3b5ba9"/><rect x="3" y="-7" width="7" height="14" rx="2" fill="#0b0c10" opacity=".7"/><rect x="-12" y="-6.5" width="5" height="13" rx="2" fill="#0b0c10" opacity=".5"/></g>
				</defs>
				<rect width="520" height="440" rx="30" fill="#1f2229"/>
				<!-- roads -->
				<rect x="0" y="188" width="520" height="64" fill="#2b2f38"/>
				<rect x="298" y="0" width="64" height="440" fill="#2b2f38"/>
				<path d="M0 220H298M362 220H520" stroke="#f5c243" stroke-width="2.5" stroke-dasharray="14 12" class="road-dash"/>
				<path d="M330 0V188M330 252V440" stroke="#f5c243" stroke-width="2.5" stroke-dasharray="14 12" class="road-dash road-dash--v"/>
				<path d="M298 188h64v64h-64z" fill="#30343e"/>
				<g fill="#fff" opacity=".55"><rect x="276" y="192" width="4" height="56"/><rect x="266" y="192" width="4" height="56"/><rect x="380" y="192" width="4" height="56"/><rect x="390" y="192" width="4" height="56"/></g>
				<text x="40" y="245" font-family="Figtree,Arial" font-size="9" font-weight="800" letter-spacing="2.5" fill="#6d7280">ADDISON ST</text>
				<text x="352" y="120" font-family="Figtree,Arial" font-size="9" font-weight="800" letter-spacing="2.5" fill="#6d7280" transform="rotate(90 352 120)">SHEFFIELD AVE</text>
				<!-- north-west block: houses with the target driveway -->
				<rect x="18" y="18" width="264" height="168" rx="14" fill="#262a32"/>
				<g class="house"><rect x="32" y="32" width="96" height="76" rx="8" fill="#353a45"/><path d="M32 60h96" stroke="#2b2f38" stroke-width="2"/><rect x="44" y="118" width="40" height="66" rx="4" fill="#2f333c"/></g>
				<g class="house"><rect x="198" y="32" width="72" height="76" rx="8" fill="#3a3f4b"/><path d="M234 32v76" stroke="#2f333c" stroke-width="2"/></g>
				<rect x="146" y="88" width="46" height="98" rx="5" fill="#30343d"/>
				<rect class="bay" x="149" y="96" width="40" height="64" rx="5" fill="none" stroke="#f5c243" stroke-width="2.5" stroke-dasharray="7 5"/>
				<g class="pmark"><circle cx="169" cy="62" r="15" fill="#f5c243"/><text x="169" y="68.5" text-anchor="middle" font-family="Bricolage Grotesque,Arial" font-weight="800" font-size="18" fill="#15171c">P</text></g>
				<circle cx="64" cy="146" r="12" fill="#1f4f43"/><circle cx="242" cy="148" r="16" fill="#1f4f43"/><circle cx="222" cy="160" r="10" fill="#24594b"/>
				<!-- north-east block -->
				<rect x="378" y="18" width="124" height="168" rx="14" fill="#262a32"/>
				<rect x="392" y="32" width="96" height="140" rx="8" fill="#343944"/>
				<g fill="#f5c243" opacity=".5"><rect x="404" y="46" width="12" height="8" rx="2"/><rect x="424" y="46" width="12" height="8" rx="2"/><rect x="464" y="46" width="12" height="8" rx="2"/><rect x="404" y="66" width="12" height="8" rx="2" class="win"/><rect x="444" y="86" width="12" height="8" rx="2" class="win win--2"/><rect x="464" y="106" width="12" height="8" rx="2"/></g>
				<!-- south-west block: lot -->
				<rect x="18" y="254" width="264" height="168" rx="14" fill="#262a32"/>
				<g stroke="#e9e4d8" stroke-width="2" opacity=".55"><path d="M40 286v62M80 286v62M120 286v62M160 286v62M200 286v62M240 286v62M40 286h200"/></g>
				<use href="#car-c" transform="translate(60 320) rotate(90)"/>
				<use href="#car-b" transform="translate(100 318) rotate(90)"/>
				<use href="#car-c" transform="translate(180 322) rotate(90)"/>
				<text x="40" y="392" font-family="Figtree,Arial" font-size="9" font-weight="800" letter-spacing="2.5" fill="#6d7280">ALLEY</text>
				<path d="M18 376h264" stroke="#2f333c" stroke-width="14"/>
				<!-- south-east block: trees -->
				<rect x="378" y="254" width="124" height="168" rx="14" fill="#1c3b33"/>
				<g fill="#24594b"><circle cx="410" cy="292" r="18"/><circle cx="458" cy="300" r="22"/><circle cx="420" cy="350" r="20"/><circle cx="470" cy="376" r="16"/><circle cx="430" cy="398" r="12"/></g>
				<!-- traffic -->
				<use href="#car-c">
					<animateMotion dur="7s" repeatCount="indefinite" rotate="auto" path="M345 -30V470"/>
				</use>
				<use href="#car-b">
					<animateMotion dur="8s" begin="1.5s" repeatCount="indefinite" rotate="auto" path="M-40 236H560"/>
				</use>
				<!-- hero car parks -->
				<use href="#car-r" class="car-hero">
					<animateMotion dur="9s" repeatCount="indefinite" rotate="auto" keyPoints="0;1;1" keyTimes="0;.5;1" calcMode="linear" path="M560 204H206Q169 204 169 170V128"/>
				</use>
			</svg>
			<span class="hero__chip"><?php echo esc_html( spw_money( 9 ) ); ?> / <?php esc_html_e( 'hour', 'spotwren' ); ?></span>
			<div class="ticket">
				<span class="ticket__icon"><?php echo spotwren_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div><strong><?php esc_html_e( 'Booked · Bay 2', 'spotwren' ); ?></strong><small><?php esc_html_e( 'Clark & Grace · gate code sent', 'spotwren' ); ?></small></div>
			</div>
		</div>
	</div>
</section>

<nav class="marquee" aria-label="<?php esc_attr_e( 'Neighborhoods', 'spotwren' ); ?>">
	<div class="marquee__track" data-marquee>
		<?php foreach ( spw_areas() as $slug => $a ) : ?>
			<?php $link = get_term_link( $slug, 'spw_area' ); ?>
			<?php if ( ! is_wp_error( $link ) ) : ?>
				<a href="<?php echo esc_url( $link ); ?>"><?php echo spotwren_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $a['name'] ); ?> <small><?php /* translators: %s: landmark */ printf( esc_html__( 'near %s', 'spotwren' ), esc_html( $a['landmark'] ) ); ?></small></a>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</nav>

<section class="section">
	<div class="wrap">
		<div class="head-row">
			<div><span class="eyebrow" data-reveal><?php esc_html_e( 'Top-rated this month', 'spotwren' ); ?></span><h2 data-reveal><?php esc_html_e( 'Spaces drivers come back to', 'spotwren' ); ?></h2></div>
			<a class="btn btn--ghost" href="<?php echo esc_url( $archive ); ?>"><?php /* translators: %d: count */ printf( esc_html__( 'See all %d spaces', 'spotwren' ), (int) $totals['spaces'] ); ?> <?php echo spotwren_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
		<div class="grid grid--3" data-stagger>
			<?php foreach ( $featured as $id ) { spotwren_space_card( $id ); } ?>
		</div>
	</div>
</section>

<section class="section section--paper2">
	<div class="wrap">
		<span class="eyebrow" data-reveal><?php esc_html_e( 'How it works', 'spotwren' ); ?></span>
		<h2 data-reveal><?php esc_html_e( 'Three steps from circling the block to parked', 'spotwren' ); ?></h2>
		<div class="steps" data-steps style="margin-top:40px">
			<div class="step" data-reveal><div class="step__n">1</div><h3><?php esc_html_e( 'Search and compare', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Filter by neighborhood, date, price, EV charging or cover. See every space on the map, with ratings from drivers who parked there.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">2</div><h3><?php esc_html_e( 'Reserve or request', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Pick hourly, daily or monthly and check out with your vehicle and plate. Instant-book spaces confirm on the spot. You can ask the host anything first.', 'spotwren' ); ?></p></div>
			<div class="step" data-reveal><div class="step__n">3</div><h3><?php esc_html_e( 'Park and review', 'spotwren' ); ?></h3><p><?php esc_html_e( 'The exact address and gate code unlock in your bookings. After your stay, leave a review that a moderator checks before it is published.', 'spotwren' ); ?></p></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div class="split__panel split__panel--drive" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'For drivers', 'spotwren' ); ?></span>
			<h2><?php esc_html_e( 'A guaranteed spot, often for less than the garage', 'spotwren' ); ?></h2>
			<ul>
				<li><?php echo spotwren_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Game-day bays near Wrigley Field, Soldier Field and Rate Field', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Monthly spaces for residents without a garage', 'spotwren' ); ?></span></li>
				<li><?php echo spotwren_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Save favorites, compare up to three side by side', 'spotwren' ); ?></span></li>
			</ul>
			<a class="btn btn--primary" href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a>
		</div>
		<div class="split__panel split__panel--host" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'For hosts', 'spotwren' ); ?></span>
			<h2 style="color:#fff"><?php esc_html_e( 'Your empty space could pay for itself', 'spotwren' ); ?></h2>
			<div class="calc" data-calc>
				<label for="calc-days"><?php esc_html_e( 'Days booked a month', 'spotwren' ); ?> <output data-out="days">12</output></label>
				<input id="calc-days" type="range" min="2" max="30" value="12" data-in="days">
				<label for="calc-rate"><?php esc_html_e( 'Your daily rate', 'spotwren' ); ?> <output data-out="rate"><?php echo esc_html( spw_money( 25 ) ); ?></output></label>
				<input id="calc-rate" type="range" min="10" max="60" value="25" data-in="rate">
				<div class="calc__out"><span><?php esc_html_e( 'You could keep about', 'spotwren' ); ?></span><strong data-out="earn">$255</strong></div>
				<small style="color:#9ea3ad"><?php /* translators: %s: percent */ printf( esc_html__( 'Estimate after the %s%% host commission. Actual demand varies by location.', 'spotwren' ), esc_html( number_format_i18n( (float) spw_setting( 'host_fee_pct' ) ) ) ); ?></small>
			</div>
			<p style="margin-top:22px"><a class="btn btn--accent" href="<?php echo esc_url( spw_page_url( 'host' ) ); ?>"><?php esc_html_e( 'List your space', 'spotwren' ); ?></a></p>
		</div>
	</div>
</section>

<section class="section section--dark">
	<div class="wrap">
		<div class="stats" data-stagger>
			<div class="stat" data-reveal><strong data-count="<?php echo (int) $totals['spaces']; ?>"><?php echo (int) $totals['spaces']; ?></strong><span><?php esc_html_e( 'spaces live now', 'spotwren' ); ?></span></div>
			<div class="stat" data-reveal><strong data-count="<?php echo (int) $totals['verified']; ?>"><?php echo (int) $totals['verified']; ?></strong><span><?php esc_html_e( 'verified hosts', 'spotwren' ); ?></span></div>
			<div class="stat" data-reveal><strong data-count="<?php echo esc_attr( $totals['rating'] ); ?>" data-decimals="2"><?php echo esc_html( number_format_i18n( $totals['rating'], 2 ) ); ?></strong><span><?php /* translators: %d: reviews */ printf( esc_html__( 'average from %d reviews', 'spotwren' ), (int) $totals['reviews'] ); ?></span></div>
			<div class="stat" data-reveal><strong data-count="<?php echo (int) $totals['areas']; ?>"><?php echo (int) $totals['areas']; ?></strong><span><?php esc_html_e( 'neighborhoods covered', 'spotwren' ); ?></span></div>
		</div>
	</div>
</section>

<?php if ( $quotes ) : ?>
<section class="section section--paper2">
	<div class="wrap">
		<div class="head-row"><div><span class="eyebrow" data-reveal><?php esc_html_e( 'Verified reviews', 'spotwren' ); ?></span><h2 data-reveal><?php esc_html_e( 'What drivers say after they park', 'spotwren' ); ?></h2></div><a class="btn btn--ghost" href="<?php echo esc_url( spw_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'spotwren' ); ?></a></div>
	</div>
	<div class="quotes" data-quotes>
		<div class="quotes__track">
			<?php
			foreach ( array( $quotes, $quotes ) as $pass => $set ) :
				foreach ( $set as $r ) :
					$u = get_userdata( (int) $r->driver_id );
					?>
					<figure class="quote" <?php echo $pass ? 'aria-hidden="true"' : ''; ?>>
						<?php echo spw_stars( (float) $r->rating ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<blockquote style="margin:12px 0"><p>“<?php echo esc_html( wp_trim_words( $r->body, 28, '…' ) ); ?>”</p></blockquote>
						<footer><?php echo get_avatar( (int) $r->driver_id, 36 ); ?><span><strong><?php echo esc_html( $u ? $u->display_name : '' ); ?></strong> · <a href="<?php echo esc_url( get_permalink( (int) $r->space_id ) ); ?>" <?php echo $pass ? 'tabindex="-1"' : ''; ?>><?php echo esc_html( wp_trim_words( get_the_title( (int) $r->space_id ), 6, '…' ) ); ?></a></span></footer>
					</figure>
					<?php
				endforeach;
			endforeach;
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section">
	<div class="wrap areas">
		<div>
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Neighborhoods', 'spotwren' ); ?></span>
			<h2 data-reveal><?php esc_html_e( 'Parking near the places you go', 'spotwren' ); ?></h2>
			<p class="lede" data-reveal><?php esc_html_e( 'Every neighborhood page lists live spaces, typical prices and tips for event days.', 'spotwren' ); ?></p>
			<div class="area-list" data-stagger>
				<?php foreach ( $prices as $slug => $row ) : ?>
					<?php $link = get_term_link( $slug, 'spw_area' ); ?>
					<?php if ( is_wp_error( $link ) ) { continue; } ?>
					<a class="area-link" href="<?php echo esc_url( $link ); ?>" data-area-link="<?php echo esc_attr( $slug ); ?>" data-reveal>
						<span><strong><?php echo esc_html( $row['name'] ); ?></strong><small><?php /* translators: 1: count, 2: landmark */ printf( esc_html( _n( '%1$d space · near %2$s', '%1$d spaces · near %2$s', $row['count'], 'spotwren' ) ), (int) $row['count'], esc_html( $row['landmark'] ) ); ?><?php echo $row['hourly'] ? ' · ' . esc_html( sprintf( /* translators: %s: price */ __( 'from %s/hr', 'spotwren' ), spw_money( $row['hourly']['min'] ) ) ) : ''; ?></small></span>
						<span class="arrow"><?php echo spotwren_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<div data-reveal><?php spotwren_map( $all_ids, array( 'link_areas' => true ) ); ?></div>
	</div>
</section>

<?php
$posts = get_posts( array( 'numberposts' => 3 ) );
if ( $posts ) :
	?>
<section class="section section--paper2">
	<div class="wrap">
		<div class="head-row"><div><span class="eyebrow" data-reveal><?php esc_html_e( 'Guides', 'spotwren' ); ?></span><h2 data-reveal><?php esc_html_e( 'Park smarter in Chicago', 'spotwren' ); ?></h2></div><a class="btn btn--ghost" href="<?php echo esc_url( spw_page_url( 'journal' ) ); ?>"><?php esc_html_e( 'All guides', 'spotwren' ); ?></a></div>
		<div class="grid grid--3" data-stagger>
			<?php
			foreach ( $posts as $post ) :
				setup_postdata( $post );
				get_template_part( 'template-parts/post-card' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section">
	<div class="wrap">
		<div class="cta-band" data-reveal>
			<div>
				<h2><?php esc_html_e( 'Got a driveway that sits empty from nine to five?', 'spotwren' ); ?></h2>
				<p><?php esc_html_e( 'List it in about five minutes. You set the prices and hours, and a moderator checks every listing before it goes live.', 'spotwren' ); ?></p>
				<a class="btn btn--dark" href="<?php echo esc_url( spw_page_url( 'join', array( 'as' => 'host' ) ) ); ?>"><?php esc_html_e( 'Become a host', 'spotwren' ); ?></a>
			</div>
			<div class="cta-band__img">
				<?php
				$band = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_spw_demo_file', 'meta_value' => 'sw-alley-bridgeport.webp', 'numberposts' => 1, 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
				if ( $band ) {
					echo wp_get_attachment_image( $band[0], 'spw-card', false, array( 'alt' => '', 'loading' => 'lazy' ) );
				}
				?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
