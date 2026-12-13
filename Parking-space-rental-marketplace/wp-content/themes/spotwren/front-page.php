<?php
/**
 * Front page.
 *
 * @package Spotwren
 */

get_header();

if ( ! function_exists( 'spw_areas' ) ) {
	echo '<div class="wrap section"><h1>' . esc_html__( 'Activate the Parkluma Market plugin.', 'spotwren' ) . '</h1></div>';
	get_footer();
	return;
}

$archive  = get_post_type_archive_link( 'spw_space' );
$totals   = spotwren_totals();
$featured = get_posts(
	array(
		'post_type'   => 'spw_space',
		'numberposts' => 12,
		'fields'      => 'ids',
		'meta_query'  => array(
			'rating' => array( 'key' => '_spw_rating', 'type' => 'DECIMAL(3,2)' ),
			'rate'   => array( 'key' => '_spw_hourly', 'type' => 'DECIMAL(10,2)' ),
		),
		'orderby'     => array( 'rating' => 'DESC', 'rate' => 'ASC', 'ID' => 'ASC' ),
	)
);
$all_ids  = get_posts( array( 'post_type' => 'spw_space', 'numberposts' => 80, 'fields' => 'ids' ) );
$quotes   = spw_reviews( array( 'limit' => 10 ) );
$prices   = spotwren_area_prices();
$city     = spw_setting( 'city' );
$today    = current_datetime();
$last_day = $today->modify( '+' . (int) spw_setting( 'book_ahead' ) . ' days' );
?>
<section class="arrival" aria-labelledby="arrival-title">
	<div class="panorama" aria-hidden="true">
		<?php get_template_part( 'template-parts/skyline' ); ?>
	</div>
	<div class="wrap">
		<div class="intro">
			<h1 id="arrival-title">Find your perfect<br><span>parking spot.<svg viewBox="0 0 360 17" aria-hidden="true"><path fill="#ffbb22" d="M1 14Q139 -11 352 9Q368 13 351 14Q201 4 8 17Z"/></svg></span></h1>
			<p>Book private parking spaces from local hosts<br class="wide-only"> by the hour, day, or month.</p>
		</div>
		<form class="finder" action="<?php echo esc_url( $archive ); ?>" method="get" role="search">
			<label>
				<?php echo spotwren_icon( 'pin' ); ?>
				<span>Location</span>
				<select name="area">
					<option value=""><?php echo esc_html( $city . ( 'Chicago' === $city ? ', IL' : '' ) ); ?></option>
					<?php foreach ( spw_areas() as $slug => $a ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $a['name'] . ' · ' . $a['landmark'] ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo spotwren_icon( 'down' ); ?>
			</label>
			<label class="finder-date">
				<?php echo spotwren_icon( 'calendar' ); ?>
				<span>Parking date</span>
				<input type="date" name="date" min="<?php echo esc_attr( $today->format( 'Y-m-d' ) ); ?>" max="<?php echo esc_attr( $last_day->format( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $today->format( 'Y-m-d' ) ); ?>" required>
				<?php echo spotwren_icon( 'down' ); ?>
			</label>
			<label>
				<?php echo spotwren_icon( 'clock' ); ?>
				<span>Duration</span>
				<select name="mode">
					<?php foreach ( spw_modes() as $key => $mode ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $mode['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo spotwren_icon( 'down' ); ?>
			</label>
			<button class="btn btn--primary" type="submit"><?php echo spotwren_icon( 'search' ); ?>Search parking</button>
		</form>
	</div>
</section>

<section class="wrap popular" aria-labelledby="popular-title">
	<div class="head-row">
		<h2 id="popular-title">Popular parking in <?php echo esc_html( $city ); ?></h2>
		<div class="rail-actions">
			<a href="<?php echo esc_url( $archive ); ?>">View all <?php echo spotwren_icon( 'arrow' ); ?></a>
			<button class="icon-btn" type="button" data-slide="-1" aria-label="Previous spaces" aria-controls="spaces" disabled><?php echo spotwren_icon( 'next' ); ?></button>
			<button class="icon-btn" type="button" data-slide="1" aria-label="Next spaces" aria-controls="spaces"><?php echo spotwren_icon( 'next' ); ?></button>
		</div>
	</div>
	<div class="rail" id="spaces">
		<?php foreach ( $featured as $id ) { spotwren_space_card( $id ); } ?>
		<?php if ( ! $featured ) : ?>
			<p>No spaces listed yet. <a href="<?php echo esc_url( spw_page_url( 'host' ) ); ?>">List your space</a></p>
		<?php endif; ?>
	</div>
</section>

<section class="section section--paper2">
	<div class="wrap">
		<span class="eyebrow" data-reveal><?php esc_html_e( 'How it works', 'spotwren' ); ?></span>
		<h2 data-reveal><?php esc_html_e( 'How to book a parking space', 'spotwren' ); ?></h2>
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
			<h2><?php esc_html_e( 'Choose a space that fits your plans', 'spotwren' ); ?></h2>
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
