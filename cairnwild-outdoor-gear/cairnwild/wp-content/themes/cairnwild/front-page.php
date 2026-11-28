<?php
/**
 * Homepage.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$cw_has_wc    = class_exists( 'WooCommerce' );
$cw_has_items = $cw_has_wc && (int) wp_count_posts( 'product' )->publish > 0;
$cw_hero_img  = absint( cairnwild_opt( 'hero_image' ) );
$cw_symbol    = $cw_has_wc ? get_woocommerce_currency_symbol() : '$';
$cw_rating    = cairnwild_store_rating();
?>

<!-- Hero + trip finder -->
<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy">
			<span class="eyebrow"><?php echo esc_html( cairnwild_opt( 'hero_eyebrow' ) ); ?></span>
			<h1><?php echo wp_kses( cairnwild_opt( 'hero_title' ), array( 'em' => array(), 'br' => array() ) ); ?></h1>
			<p class="lede"><?php echo esc_html( cairnwild_opt( 'hero_text' ) ); ?></p>
			<div class="hero-actions">
				<a class="btn btn--ember" href="<?php echo esc_url( cairnwild_shop_url() ); ?>"><?php esc_html_e( 'Shop the gear', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( cairnwild_page_link( 'rentals' ) ); ?>"><?php esc_html_e( 'Rent before you buy', 'cairnwild' ); ?></a>
			</div>

			<form class="trip-finder" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<p class="trip-finder__title"><?php cairnwild_icon( 'compass' ); ?> <?php esc_html_e( 'Kit finder: what is your next trip?', 'cairnwild' ); ?></p>
				<input type="hidden" name="post_type" value="product">
				<label><?php esc_html_e( 'I need', 'cairnwild' ); ?>
					<select name="product_cat">
						<?php foreach ( cairnwild_categories() as $cw_slug => $cw_cat ) : ?>
							<option value="<?php echo esc_attr( $cw_slug ); ?>"><?php echo esc_html( $cw_cat[0] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label><?php esc_html_e( 'Budget', 'cairnwild' ); ?>
					<select name="max_price">
						<option value=""><?php esc_html_e( 'Any budget', 'cairnwild' ); ?></option>
						<option value="100"><?php echo esc_html( sprintf( /* translators: %s amount */ __( 'Under %s', 'cairnwild' ), $cw_symbol . '100' ) ); ?></option>
						<option value="250"><?php echo esc_html( sprintf( /* translators: %s amount */ __( 'Under %s', 'cairnwild' ), $cw_symbol . '250' ) ); ?></option>
						<option value="500"><?php echo esc_html( sprintf( /* translators: %s amount */ __( 'Under %s', 'cairnwild' ), $cw_symbol . '500' ) ); ?></option>
					</select>
				</label>
				<button class="btn" type="submit"><?php esc_html_e( 'Find gear', 'cairnwild' ); ?></button>
			</form>
		</div>

		<div class="hero-media">
			<?php
			if ( $cw_hero_img ) {
				echo wp_get_attachment_image( $cw_hero_img, 'large', false, array( 'fetchpriority' => 'high', 'loading' => 'eager' ) );
			} else {
				printf( '<img src="%s" alt="%s" width="900" height="1035" fetchpriority="high">', esc_url( cairnwild_img( cairnwild_photo( 'hero' ), 900, 1035 ) ), esc_attr__( 'Two hikers with Cairnwild packs on an alpine trail', 'cairnwild' ) );
			}
			?>
			<?php if ( $cw_rating ) : ?>
				<div class="hero-badge hero-badge--rating">
					<?php cairnwild_icon( 'star' ); ?>
					<div><strong><?php echo esc_html( $cw_rating['value'] ); ?> <span class="stars">★★★★★</span></strong><?php echo esc_html( sprintf( /* translators: %s count */ __( 'from %s trail reviews', 'cairnwild' ), $cw_rating['count'] ) ); ?></div>
				</div>
			<?php endif; ?>
			<div class="hero-badge hero-badge--miles">
				<?php cairnwild_icon( 'mountain' ); ?>
				<div><strong><?php esc_html_e( '30+ nights', 'cairnwild' ); ?></strong><?php esc_html_e( 'of testing per product', 'cairnwild' ); ?></div>
			</div>
		</div>
	</div>
</section>

<!-- Trust strip -->
<section class="trust-strip" aria-label="<?php esc_attr_e( 'Why shop with us', 'cairnwild' ); ?>">
	<div class="wrap trust-list">
		<div class="trust-item"><?php cairnwild_icon( 'truck' ); ?><div><strong><?php esc_html_e( 'Free shipping $75+', 'cairnwild' ); ?></strong><?php esc_html_e( 'Same-day dispatch', 'cairnwild' ); ?></div></div>
		<div class="trust-item"><?php cairnwild_icon( 'return' ); ?><div><strong><?php esc_html_e( '60-day trail returns', 'cairnwild' ); ?></strong><?php esc_html_e( 'Yes, even used', 'cairnwild' ); ?></div></div>
		<div class="trust-item"><?php cairnwild_icon( 'repair' ); ?><div><strong><?php esc_html_e( 'Lifetime repairs', 'cairnwild' ); ?></strong><?php esc_html_e( 'In-house workshop', 'cairnwild' ); ?></div></div>
		<div class="trust-item"><?php cairnwild_icon( 'calendar' ); ?><div><strong><?php esc_html_e( 'Rent-to-own credit', 'cairnwild' ); ?></strong><?php esc_html_e( 'Try it on a real trip', 'cairnwild' ); ?></div></div>
	</div>
</section>

<!-- Shop by adventure -->
<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Shop by adventure', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'A short list of gear, chosen on the trail.', 'cairnwild' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( cairnwild_shop_url() ); ?>"><?php esc_html_e( 'Browse all gear', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
		</div>
		<div class="cat-grid">
			<?php foreach ( cairnwild_categories() as $cw_slug => $cw_cat ) : ?>
				<a class="cat-card" href="<?php echo esc_url( cairnwild_cat_link( $cw_slug, $cw_cat[0] ) ); ?>">
					<div class="cat-card__img"><img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( $cw_cat[1] ), 320, 320 ) ); ?>" alt="" loading="lazy" width="320" height="320"></div>
					<span><?php echo esc_html( $cw_cat[0] ); ?><small><?php echo esc_html( $cw_cat[2] ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Bestsellers -->
<section class="section section--sand">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Trail-tested bestsellers', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'What our guides actually carry.', 'cairnwild' ); ?></h2>
				<p><?php esc_html_e( 'Ranked by real orders and five-star reviews, never by paid placement.', 'cairnwild' ); ?></p>
			</div>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', cairnwild_shop_url() ) ); ?>"><?php esc_html_e( 'See all bestsellers', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
		</div>
		<?php if ( $cw_has_items ) : ?>
			<div class="woocommerce"><?php echo do_shortcode( '[products limit="8" columns="4" orderby="popularity"]' ); ?></div>
		<?php else : ?>
			<ul class="cw-products">
				<?php
				foreach ( cairnwild_demo_products() as $cw_p ) {
					cairnwild_demo_card( $cw_p );
				}
				?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<!-- Rent + compare -->
<section class="section">
	<div class="wrap promo-duo">
		<a class="promo-card" href="<?php echo esc_url( cairnwild_page_link( 'rentals' ) ); ?>">
			<img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( 'tent-sunset' ), 1100, 760 ) ); ?>" alt="" loading="lazy">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Rentals & skills clinics', 'cairnwild' ); ?></span>
				<span class="price-tag"><?php echo esc_html( sprintf( /* translators: %s price */ __( 'Full overnight kit from %s/day', 'cairnwild' ), $cw_symbol . '49' ) ); ?></span>
				<h3><?php esc_html_e( 'Try it on a real trip, then keep the credit.', 'cairnwild' ); ?></h3>
				<p><?php esc_html_e( 'Rent tents, packs and sleep systems, or book a backcountry basics clinic. Rental fees count toward buying the same gear within 30 days.', 'cairnwild' ); ?></p>
				<span class="btn btn--light"><?php esc_html_e( 'Book a rental', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></span>
			</div>
		</a>
		<a class="promo-card" href="<?php echo esc_url( cairnwild_page_link( 'compare' ) ); ?>">
			<img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( 'tent-lake' ), 900, 760 ) ); ?>" alt="" loading="lazy">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Side-by-side', 'cairnwild' ); ?></span>
				<h3><?php esc_html_e( 'Compare grams, litres and degrees.', 'cairnwild' ); ?></h3>
				<p><?php esc_html_e( 'Tick "Compare" on up to four products and see trail weight, capacity, temperature rating and price in one table.', 'cairnwild' ); ?></p>
				<span class="btn btn--light"><?php esc_html_e( 'Start comparing', 'cairnwild' ); ?> <?php cairnwild_icon( 'scale' ); ?></span>
			</div>
		</a>
	</div>
</section>

<!-- Bundles -->
<section class="section section--topo">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Build your kit', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'Ready-to-go kits. Fewer decisions, more trail.', 'cairnwild' ); ?></h2>
				<p><?php esc_html_e( 'Guide-matched bundles where every piece fits together, at up to 15% off buying separately.', 'cairnwild' ); ?></p>
			</div>
		</div>
		<div class="bundles">
			<?php
			$cw_bundles = array(
				array( __( 'Weekend Overnighter', 'cairnwild' ), 'tents-meadow', 699, 822, array( __( 'Ridgeline 2P Ultralight Tent', 'cairnwild' ), __( 'Switchback 45L Trail Pack', 'cairnwild' ), __( 'Ember 20° Down Bag', 'cairnwild' ), __( 'Loft R4.2 Insulated Pad', 'cairnwild' ) ), 'tents-shelter' ),
				array( __( 'Day Hike Essentials', 'cairnwild' ), 'hiker', 159, 184, array( __( 'Daybreak 22L Daypack', 'cairnwild' ), __( 'Lumen headlamp', 'cairnwild' ), __( 'Trail first-aid kit', 'cairnwild' ), __( 'Filter bottle', 'cairnwild' ) ), 'backpacks' ),
				array( __( 'Family Car-Camp Kit', 'cairnwild' ), 'camp-group', 469, 548, array( __( 'Basecamp 4P Family Dome', 'cairnwild' ), __( 'Kindle Ti Stove & Pot Kit', 'cairnwild' ), __( 'Lumen 400 Lantern', 'cairnwild' ), __( '2 × camp chairs', 'cairnwild' ) ), 'camp-kitchen' ),
			);
			foreach ( $cw_bundles as $cw_b ) :
				$cw_save = round( ( 1 - $cw_b[2] / $cw_b[3] ) * 100 );
				?>
				<article class="bundle">
					<div class="bundle__img">
						<img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( $cw_b[1] ), 700, 440 ) ); ?>" alt="" loading="lazy" width="700" height="440">
						<span class="bundle__save"><?php echo esc_html( sprintf( /* translators: %d percent */ __( 'Save %d%%', 'cairnwild' ), $cw_save ) ); ?></span>
					</div>
					<div class="bundle__body">
						<h3><?php echo esc_html( $cw_b[0] ); ?></h3>
						<ul class="bundle__list">
							<?php foreach ( $cw_b[4] as $cw_item ) : ?>
								<li><?php cairnwild_icon( 'check' ); ?><?php echo esc_html( $cw_item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="bundle__foot">
							<span class="bundle__price"><del><?php echo esc_html( $cw_symbol . $cw_b[3] ); ?></del><?php echo esc_html( $cw_symbol . $cw_b[2] ); ?></span>
							<a class="btn" href="<?php echo esc_url( cairnwild_cat_link( $cw_b[5], $cw_b[0] ) ); ?>"><?php esc_html_e( 'Build it', 'cairnwild' ); ?></a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Refuel (repeat consumables) -->
<section class="section--tight">
	<div class="wrap">
		<div class="refuel">
			<div class="refuel__icon"><?php cairnwild_icon( 'flame' ); ?></div>
			<div>
				<h2><?php esc_html_e( 'Refuel on repeat. Save 10%.', 'cairnwild' ); ?></h2>
				<p><?php esc_html_e( 'Fuel canisters, trail meals, water-filter cartridges and first-aid refills, delivered before every trip on the schedule you set. Skip or cancel anytime.', 'cairnwild' ); ?></p>
			</div>
			<a class="btn btn--ember" href="<?php echo esc_url( cairnwild_cat_link( 'camp-kitchen', __( 'fuel', 'cairnwild' ) ) ); ?>"><?php esc_html_e( 'Shop refills', 'cairnwild' ); ?></a>
		</div>
	</div>
</section>

<!-- Quick compare (SEO comparison angle) -->
<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Quick compare', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'Our three best-selling tents, side by side.', 'cairnwild' ); ?></h2>
				<p><?php esc_html_e( 'Ultralight vs. family vs. four-season: the numbers that matter, without the marketing.', 'cairnwild' ); ?></p>
			</div>
			<a class="text-link" href="<?php echo esc_url( cairnwild_page_link( 'tent-comparison' ) ); ?>"><?php esc_html_e( 'Read the full tent guide', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
		</div>
		<?php
		$cw_cat = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', 'tents-shelter', 'product_cat' ) : false;
		if ( shortcode_exists( 'cairnwild_compare' ) && $cw_cat && $cw_cat->count >= 2 ) :
			echo do_shortcode( '[cairnwild_compare category="tents-shelter" limit="3"]' );
		else :
			?>
			<div class="table-scroll">
				<table class="compare-mini">
					<thead>
						<tr><th scope="col"><?php esc_html_e( 'Spec', 'cairnwild' ); ?></th><th scope="col">Ridgeline 2P UL</th><th scope="col">Basecamp 4P Dome</th><th scope="col">Snowline 2P Mountain</th></tr>
					</thead>
					<tbody>
						<tr><th scope="row"><?php esc_html_e( 'Trail weight', 'cairnwild' ); ?></th><td>1.28 kg <span class="tag-best"><?php esc_html_e( 'Lightest', 'cairnwild' ); ?></span></td><td>3.90 kg</td><td>2.60 kg</td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Sleeps', 'cairnwild' ); ?></th><td>2</td><td>4 <span class="tag-best"><?php esc_html_e( 'Roomiest', 'cairnwild' ); ?></span></td><td>2</td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Seasons', 'cairnwild' ); ?></th><td>3-season</td><td>3-season</td><td>4-season</td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Packed size', 'cairnwild' ); ?></th><td>46 × 14 cm</td><td>64 × 22 cm</td><td>50 × 18 cm</td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Best for', 'cairnwild' ); ?></th><td><?php esc_html_e( 'Thru-hikes & fast-packing', 'cairnwild' ); ?></td><td><?php esc_html_e( 'Car camping & families', 'cairnwild' ); ?></td><td><?php esc_html_e( 'Snow, wind & alpine', 'cairnwild' ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Price', 'cairnwild' ); ?></th><td><?php echo esc_html( $cw_symbol ); ?>389</td><td><?php echo esc_html( $cw_symbol ); ?>279 <span class="tag-best"><?php esc_html_e( 'Best value', 'cairnwild' ); ?></span></td><td><?php echo esc_html( $cw_symbol ); ?>549</td></tr>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- Field notes: curated guide lists -->
<section class="section section--sand">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Field notes', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'Kit lists from the people who use it.', 'cairnwild' ); ?></h2>
				<p><?php esc_html_e( 'Hand-picked by our guides for specific trips, with notes on why each piece made the cut.', 'cairnwild' ); ?></p>
			</div>
			<a class="text-link" href="<?php echo esc_url( cairnwild_page_link( 'field-notes' ) ); ?>"><?php esc_html_e( 'All field notes', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
		</div>
		<div class="lists">
			<?php
			$cw_lists = array(
				array( __( 'Sub-5 kg base weight: a thru-hiker list', 'cairnwild' ), 'MA', __( 'Maya A., trail guide · 6 picks', 'cairnwild' ), array( 'tent-ridge', 'pack-green', 'tent-door' ), 'ultralight', 'sub-5kg-base-weight-thru-hiker-kit-list' ),
				array( __( 'Your first winter camp, without the misery', 'cairnwild' ), 'JR', __( 'Jonah R., alpine instructor · 6 picks', 'cairnwild' ), array( 'tent-snow', 'peaks-night', 'tent-view' ), 'tent', 'first-winter-camp-kit-list' ),
				array( __( 'Family car camping that kids actually love', 'cairnwild' ), 'PS', __( 'Priya S., parent of three · 6 picks', 'cairnwild' ), array( 'camp-group', 'tent-hammock', 'campfire' ), 'family', 'family-car-camping-kit-list' ),
			);
			foreach ( $cw_lists as $cw_l ) :
				// Link to the Field Notes article when it is published; otherwise fall back to a product search.
				$cw_post = get_page_by_path( $cw_l[5], OBJECT, 'post' );
				$cw_href = ( $cw_post && 'publish' === $cw_post->post_status ) ? get_permalink( $cw_post ) : add_query_arg( array( 's' => $cw_l[4], 'post_type' => 'product' ), home_url( '/' ) );
				?>
				<a class="list-card" href="<?php echo esc_url( $cw_href ); ?>">
					<div class="list-card__stack">
						<?php foreach ( $cw_l[3] as $cw_i => $cw_photo ) : ?>
							<img src="<?php echo esc_url( cairnwild_img( cairnwild_photo( $cw_photo ), 0 === $cw_i ? 420 : 220, 0 === $cw_i ? 420 : 220 ) ); ?>" alt="" loading="lazy">
						<?php endforeach; ?>
					</div>
					<h3><?php echo esc_html( $cw_l[0] ); ?></h3>
					<div class="curator"><span class="curator__avatar"><?php echo esc_html( $cw_l[1] ); ?></span><?php echo esc_html( $cw_l[2] ); ?></div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Reviews (real WooCommerce reviews on a live store; samples only in demo mode) -->
<?php if ( $cw_rating ) : ?>
<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Reviews from the trail', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'Real buyers. Unfiltered opinions.', 'cairnwild' ); ?></h2>
			</div>
		</div>
		<div class="reviews-grid">
			<div class="rating-summary">
				<div class="big"><?php echo esc_html( $cw_rating['value'] ); ?></div>
				<div class="stars" style="font-size:1.3rem">★★★★★</div>
				<p class="muted" style="margin:6px 0 0"><?php echo esc_html( sprintf( /* translators: %s count */ __( 'Based on %s reviews', 'cairnwild' ), $cw_rating['count'] ) ); ?></p>
				<?php if ( $cw_rating['bars'] ) : ?>
					<div class="rating-bars">
						<?php foreach ( $cw_rating['bars'] as $cw_star => $cw_pct ) : ?>
							<div class="rating-bar"><span><?php echo esc_html( $cw_star ); ?> ★</span><span class="rating-bar__track"><span class="rating-bar__fill" style="display:block;width:<?php echo esc_attr( $cw_pct ); ?>%"></span></span><span class="muted"><?php echo esc_html( $cw_pct ); ?>%</span></div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="quotes">
				<?php
				$cw_quotes = array();
				if ( $cw_has_items ) {
					$cw_reviews = get_comments(
						array(
							'type'       => 'review',
							'status'     => 'approve',
							'number'     => 3,
							'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
								array(
									'key'     => 'rating',
									'value'   => 4,
									'compare' => '>=',
									'type'    => 'NUMERIC',
								),
							),
						)
					);
					foreach ( $cw_reviews as $cw_r ) {
						$cw_quotes[] = array( wp_trim_words( $cw_r->comment_content, 40 ), $cw_r->comment_author, get_the_title( $cw_r->comment_post_ID ), (int) get_comment_meta( $cw_r->comment_ID, 'rating', true ), wc_review_is_from_verified_owner( $cw_r->comment_ID ) );
					}
				} elseif ( ! $cw_rating['real'] ) {
					// Demo mode only: sample quotes so the layout can be previewed before products exist.
					$cw_quotes = array(
						array( __( 'Pitched the Ridgeline in 40 mph gusts on the Kungsleden. Bone dry, and it packs smaller than my water bottle. Worth every gram I saved.', 'cairnwild' ), 'Elin K.', 'Ridgeline 2P Ultralight Tent', 5, false ),
						array( __( 'I rented the overnight kit first, loved it, and the rental fee came off the price of the pack. Zero-risk way to buy expensive gear.', 'cairnwild' ), 'Marcus T.', 'Complete overnighter rental', 5, false ),
						array( __( 'The comparison table sold me. I could finally see temperature rating vs. weight vs. price without opening ten tabs.', 'cairnwild' ), 'Dani O.', 'Ember 20° Down Sleeping Bag', 5, false ),
					);
				}
				foreach ( $cw_quotes as $cw_q ) :
					$cw_stars = max( 1, min( 5, (int) $cw_q[3] ) );
					?>
					<figure class="quote">
						<span class="stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %d stars */ __( '%d out of 5 stars', 'cairnwild' ), $cw_stars ) ); ?>"><?php echo esc_html( str_repeat( '★', $cw_stars ) . str_repeat( '☆', 5 - $cw_stars ) ); ?></span>
						<blockquote><p style="margin:0"><?php echo esc_html( $cw_q[0] ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $cw_q[1] ); ?></strong><?php echo esc_html( $cw_q[2] ); ?><br>
							<?php if ( ! $cw_rating['real'] ) : ?>
								<span class="verified" style="color:var(--stone)"><?php esc_html_e( 'Sample review (demo content)', 'cairnwild' ); ?></span>
							<?php elseif ( $cw_q[4] ) : ?>
								<span class="verified"><?php cairnwild_icon( 'check' ); ?> <?php esc_html_e( 'Verified owner', 'cairnwild' ); ?></span>
							<?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Values -->
<section class="section section--sand">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Leave it better', 'cairnwild' ); ?></span>
				<h2><?php esc_html_e( 'Gear that lasts. Trails that last.', 'cairnwild' ); ?></h2>
			</div>
		</div>
		<div class="values">
			<div class="value"><?php cairnwild_icon( 'repair' ); ?><h3><?php esc_html_e( 'Repair before replace', 'cairnwild' ); ?></h3><p><?php esc_html_e( 'Broken zip or torn fly? Our workshop fixes it, usually free and always fast.', 'cairnwild' ); ?></p></div>
			<div class="value"><?php cairnwild_icon( 'leaf' ); ?><h3><?php esc_html_e( 'Plastic-free shipping', 'cairnwild' ); ?></h3><p><?php esc_html_e( 'Recycled paper mailers and carbon-offset delivery on every order.', 'cairnwild' ); ?></p></div>
			<div class="value"><?php cairnwild_icon( 'mountain' ); ?><h3><?php esc_html_e( '1% for trail crews', 'cairnwild' ); ?></h3><p><?php esc_html_e( 'One percent of revenue funds volunteer trail maintenance where we hike.', 'cairnwild' ); ?></p></div>
			<div class="value"><?php cairnwild_icon( 'refresh' ); ?><h3><?php esc_html_e( 'Second-trail program', 'cairnwild' ); ?></h3><p><?php esc_html_e( 'Trade in gear you have outgrown for store credit; we refurbish and re-home it.', 'cairnwild' ); ?></p></div>
		</div>
		<div class="stat-row">
			<div class="stat"><strong>1,200+</strong><span><?php esc_html_e( 'items repaired last year', 'cairnwild' ); ?></span></div>
			<div class="stat"><strong>38 km</strong><span><?php esc_html_e( 'of trail restored with our crews', 'cairnwild' ); ?></span></div>
			<div class="stat"><strong>94%</strong><span><?php esc_html_e( 'of products tested by our guides', 'cairnwild' ); ?></span></div>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="section">
	<div class="wrap faq">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Good questions', 'cairnwild' ); ?></span>
			<h2><?php esc_html_e( 'Before you hit the trailhead', 'cairnwild' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Still stuck between two tents? Our guides answer gear questions within one business day.', 'cairnwild' ); ?></p>
			<a class="btn btn--ghost" href="mailto:<?php echo esc_attr( antispambot( cairnwild_opt( 'support_email' ) ) ); ?>"><?php esc_html_e( 'Ask a guide', 'cairnwild' ); ?></a>
		</div>
		<div class="faq-list">
			<?php foreach ( cairnwild_faqs() as $cw_q => $cw_a ) : ?>
				<details>
					<summary><?php echo esc_html( $cw_q ); ?></summary>
					<p><?php echo esc_html( $cw_a ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
