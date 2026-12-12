<?php
/**
 * Home page.
 *
 * @package Wyndwares
 */

get_header();

if ( ! wyndwares_core() ) {
	echo '<div class="wrap section">';
	wyndwares_needs_core();
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	echo '</div>';
	get_footer();
	return;
}

$wynd_city = wynd_city();

// Lane stops: featured listings from different neighbourhoods.
$wynd_stops = array();
$wynd_seen  = array();
$wynd_feat  = get_posts(
	array(
		'post_type'      => 'wynd_listing',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'meta_key'       => '_wynd_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'        => 'menu_order date',
	)
);
if ( count( $wynd_feat ) < 4 ) {
	$wynd_feat = array_merge( $wynd_feat, get_posts( array( 'post_type' => 'wynd_listing', 'posts_per_page' => 12, 'fields' => 'ids' ) ) );
}
foreach ( $wynd_feat as $wynd_id ) {
	$wynd_area = wynd_post_area( $wynd_id );
	$wynd_key  = $wynd_area ? $wynd_area->slug : 'x' . $wynd_id;
	if ( isset( $wynd_seen[ $wynd_key ] ) || ! has_post_thumbnail( $wynd_id ) ) {
		continue;
	}
	$wynd_seen[ $wynd_key ] = true;
	$wynd_stops[]           = $wynd_id;
	if ( count( $wynd_stops ) >= 4 ) {
		break;
	}
}
$wynd_lane = 'M70 0 C70 90 400 70 410 170 S120 260 110 350 S420 430 410 520 S250 600 240 640';
?>

<section class="hero">
	<div class="wrap hero__grid">
		<div class="hero__copy">
			<h1 class="hero__title"><?php echo esc_html( wyndwares_mod( 'hero_title' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( wyndwares_mod( 'hero_text' ) ); ?></p>

			<form class="finder" role="search" method="get" action="<?php echo esc_url( wynd_browse_url() ); ?>">
				<p class="finder__field finder__field--q">
					<label for="finder-q"><?php esc_html_e( 'What are you looking for?', 'wyndwares' ); ?></label>
					<input id="finder-q" type="search" name="q" placeholder="<?php esc_attr_e( 'A mug, a wedding gift, a class…', 'wyndwares' ); ?>">
				</p>
				<p class="finder__field">
					<label for="finder-area"><?php esc_html_e( 'Where', 'wyndwares' ); ?></label>
					<select id="finder-area" name="area">
						<option value=""><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Anywhere in %s', 'wyndwares' ), $wynd_city ) ); ?></option>
						<?php echo wynd_term_options( 'wynd_area' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</select>
				</p>
				<button class="btn btn--primary finder__go" type="submit"><?php echo wyndwares_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Search', 'wyndwares' ); ?></span></button>
			</form>

			<div class="hero__streets">
				<p class="hero__streets-label"><?php esc_html_e( 'Or wander down a street', 'wyndwares' ); ?></p>
				<?php echo wyndwares_area_plates(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>

		<?php if ( $wynd_stops ) : ?>
			<div class="lane" aria-label="<?php esc_attr_e( 'Picked from around town', 'wyndwares' ); ?>" role="region">
				<svg class="lane__line" viewBox="0 0 480 640" preserveAspectRatio="none" aria-hidden="true" focusable="false">
					<defs>
						<mask id="lane-reveal" maskUnits="userSpaceOnUse">
							<path class="lane__reveal" d="<?php echo esc_attr( $wynd_lane ); ?>" pathLength="1" fill="none" stroke="#fff" stroke-width="60"/>
						</mask>
					</defs>
					<path class="lane__road" d="<?php echo esc_attr( $wynd_lane ); ?>" fill="none" vector-effect="non-scaling-stroke"/>
					<path class="lane__centre" d="<?php echo esc_attr( $wynd_lane ); ?>" fill="none" mask="url(#lane-reveal)" vector-effect="non-scaling-stroke"/>
				</svg>
				<ol class="lane__stops">
					<?php
					foreach ( $wynd_stops as $wynd_i => $wynd_id ) :
						$wynd_area  = wynd_post_area( $wynd_id );
						$wynd_maker = wynd_listing_maker( $wynd_id );
						?>
						<li class="stop stop--<?php echo (int) $wynd_i + 1; ?>">
							<?php if ( $wynd_area ) : ?>
								<?php echo wyndwares_plate( $wynd_area->name, get_term_link( $wynd_area ), 'stop__plate' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php endif; ?>
							<a class="stop__card" href="<?php echo esc_url( get_permalink( $wynd_id ) ); ?>">
								<?php echo get_the_post_thumbnail( $wynd_id, 'wyndwares-square', array( 'alt' => '', 'loading' => 0 === $wynd_i ? 'eager' : 'lazy' ) ); ?>
								<span class="stop__text">
									<strong><?php echo esc_html( get_the_title( $wynd_id ) ); ?></strong>
									<span><?php echo esc_html( ( $wynd_maker ? get_the_title( $wynd_maker ) : '' ) ); ?></span>
									<span class="stop__price"><?php echo esc_html( wynd_price_label( $wynd_id ) ); ?></span>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
$wynd_crafts = get_terms(
	array(
		'taxonomy'   => 'wynd_craft',
		'hide_empty' => false,
	)
);
if ( $wynd_crafts && ! is_wp_error( $wynd_crafts ) ) :
	?>
	<section class="section">
		<div class="wrap">
			<header class="section__head">
				<h2><?php esc_html_e( 'Browse by craft', 'wyndwares' ); ?></h2>
				<a class="link-more" href="<?php echo esc_url( wynd_browse_url() ); ?>"><?php esc_html_e( 'Everything made locally', 'wyndwares' ); ?></a>
			</header>
			<ul class="crafts" role="list">
				<?php
				foreach ( $wynd_crafts as $wynd_t ) :
					$wynd_img = (int) get_term_meta( $wynd_t->term_id, '_wynd_image', true );
					?>
					<li>
						<a class="craft" href="<?php echo esc_url( get_term_link( $wynd_t ) ); ?>">
							<span class="craft__img"><?php echo $wynd_img ? wp_get_attachment_image( $wynd_img, 'wyndwares-square', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; ?></span>
							<span class="craft__name"><?php echo esc_html( $wynd_t->name ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( wynd_upcoming_sessions( 1 ) ) : ?>
	<section class="section section--tint">
		<div class="wrap split">
			<header class="split__intro">
				<h2><?php esc_html_e( 'Learn it from the person who makes it', 'wyndwares' ); ?></h2>
				<p><?php esc_html_e( 'Small-group classes in local studios and workshops. Materials included; you take home what you make.', 'wyndwares' ); ?></p>
				<a class="btn btn--ghost" href="<?php echo esc_url( wynd_page_url( 'workshops' ) ); ?>"><?php esc_html_e( 'See all workshop dates', 'wyndwares' ); ?></a>
			</header>
			<div class="split__main">
				<?php echo do_shortcode( '[wynd_workshops limit="4"]' ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$wynd_new = wynd_listing_query(
	array(
		'posts_per_page' => 8,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'fields'         => 'ids',
	)
);
if ( $wynd_new->posts ) :
	?>
	<section class="section">
		<div class="wrap">
			<header class="section__head">
				<h2><?php esc_html_e( 'Fresh from the bench', 'wyndwares' ); ?></h2>
				<a class="link-more" href="<?php echo esc_url( wynd_browse_url() ); ?>"><?php esc_html_e( 'Browse all', 'wyndwares' ); ?></a>
			</header>
			<div class="wynd-grid">
				<?php
				foreach ( $wynd_new->posts as $wynd_id ) {
					echo wynd_listing_card( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section section--line">
	<div class="wrap">
		<header class="section__head">
			<h2><?php esc_html_e( 'How buying locally works', 'wyndwares' ); ?></h2>
			<a class="link-more" href="<?php echo esc_url( wynd_page_url( 'how-it-works' ) ); ?>"><?php esc_html_e( 'The details', 'wyndwares' ); ?></a>
		</header>
		<ol class="steps">
			<li class="step">
				<h3><?php esc_html_e( 'Find something made nearby', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Search by craft or street. Every listing shows who made it and where their workshop is.', 'wyndwares' ); ?></p>
			</li>
			<li class="step">
				<h3><?php esc_html_e( 'Send a request', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Ask to buy, book a seat or get a quote. Nothing is charged; the maker confirms first.', 'wyndwares' ); ?></p>
			</li>
			<li class="step">
				<h3><?php esc_html_e( 'Collect and pay the maker', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Pick it up from the workshop or have it hand-delivered, then pay as the maker arranges.', 'wyndwares' ); ?></p>
			</li>
			<li class="step">
				<h3><?php esc_html_e( 'Leave a review', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Only completed orders can be reviewed, so every rating you read is from a real buyer.', 'wyndwares' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<?php
$wynd_makers = do_shortcode( '[wynd_makers limit="3"]' );
if ( $wynd_makers ) :
	?>
	<section class="section">
		<div class="wrap">
			<header class="section__head">
				<h2><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Some of the makers in %s', 'wyndwares' ), $wynd_city ) ); ?></h2>
				<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'wynd_maker' ) ); ?>"><?php esc_html_e( 'Meet them all', 'wyndwares' ); ?></a>
			</header>
			<?php echo $wynd_makers; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
<?php endif; ?>

<section class="section section--tint">
	<div class="wrap trust">
		<div class="trust__intro">
			<h2><?php esc_html_e( 'A person checks every shop', 'wyndwares' ); ?></h2>
			<p><?php esc_html_e( 'Wyndwares is small on purpose. We read every new shop before it opens, and we keep resellers out.', 'wyndwares' ); ?></p>
			<a class="link-more" href="<?php echo esc_url( wynd_page_url( 'trust-safety' ) ); ?>"><?php esc_html_e( 'Marketplace rules and safety', 'wyndwares' ); ?></a>
		</div>
		<ul class="trust__list" role="list">
			<li><?php echo wyndwares_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Reviewed before opening', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'New makers and their first listings are read by a moderator before they go live.', 'wyndwares' ); ?></p></div></li>
			<li><?php echo wyndwares_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Verified workshops', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'The verified badge means we’ve seen where the work is made, in person or on video.', 'wyndwares' ); ?></p></div></li>
			<li><?php echo wyndwares_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Reviews from real orders', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'You can only review something you bought or a class you went to.', 'wyndwares' ); ?></p></div></li>
			<li><?php echo wyndwares_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Talk before you commit', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Message any maker about sizes, colours or collection times before you send a request.', 'wyndwares' ); ?></p></div></li>
		</ul>
	</div>
</section>

<?php
$wynd_reviews = wynd_get_reviews(
	array(
		'limit' => 3,
		'min'   => 4,
	)
);
$wynd_totals  = wynd_review_totals();
if ( $wynd_reviews ) :
	?>
	<section class="section">
		<div class="wrap">
			<header class="section__head">
				<h2><?php esc_html_e( 'What neighbours say', 'wyndwares' ); ?></h2>
				<a class="link-more" href="<?php echo esc_url( wynd_page_url( 'reviews' ) ); ?>">
					<?php /* translators: 1: average, 2: count */ echo esc_html( sprintf( __( '%1$s average from %2$s reviews', 'wyndwares' ), number_format_i18n( $wynd_totals['avg'], 1 ), number_format_i18n( $wynd_totals['count'] ) ) ); ?>
				</a>
			</header>
			<div class="review-row">
				<?php
				foreach ( $wynd_reviews as $wynd_c ) {
					echo wynd_review_html( $wynd_c, true ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section">
	<div class="wrap">
		<div class="sell-band">
			<div class="sell-band__copy">
				<h2><?php esc_html_e( 'Make things? Sell them to the people next door.', 'wyndwares' ); ?></h2>
				<p>
					<?php
					/* translators: %s: percent */
					echo esc_html( sprintf( __( 'No listing fees. %s%% only when an order completes. Workshop bookings, messages and collection details are built in.', 'wyndwares' ), number_format_i18n( (float) wynd_opt( 'fee_percent' ), 0 ) ) );
					?>
				</p>
				<p class="sell-band__actions">
					<a class="btn btn--light" href="<?php echo esc_url( wynd_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Open a maker shop', 'wyndwares' ); ?></a>
					<a class="link-light" href="<?php echo esc_url( wynd_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See pricing', 'wyndwares' ); ?></a>
				</p>
			</div>
			<?php echo wyndwares_mark( 120 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>

<?php
$wynd_posts = get_posts(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
if ( $wynd_posts ) :
	?>
	<section class="section section--line">
		<div class="wrap">
			<header class="section__head">
				<h2><?php esc_html_e( 'From the journal', 'wyndwares' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="link-more" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides and stories', 'wyndwares' ); ?></a>
				<?php endif; ?>
			</header>
			<div class="post-grid">
				<?php
				foreach ( $wynd_posts as $wynd_p ) {
					wyndwares_post_card( $wynd_p->ID );
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
