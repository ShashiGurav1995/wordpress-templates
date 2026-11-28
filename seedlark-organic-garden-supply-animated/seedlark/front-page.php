<?php
/**
 * Storefront home page.
 *
 * @package Seedlark
 */

get_header();

$seedlark_has_wc  = class_exists( 'WooCommerce' );
$seedlark_shop    = $seedlark_has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$seedlark_pricing = seedlark_page_url_by_template( 'page-templates/template-pricing.php', $seedlark_shop );
$seedlark_booking = seedlark_page_url_by_template( 'page-templates/template-booking.php', $seedlark_shop );
$seedlark_stats   = function_exists( 'seedlark_core_review_stats' ) ? seedlark_core_review_stats() : array( 'count' => 0, 'average' => 0 );
$seedlark_search  = static function ( $term ) {
	return add_query_arg( array( 's' => $term, 'post_type' => 'product' ), home_url( '/' ) );
};
?>

<section class="sl-hero" data-particles="pollen">
	<div class="sl-container sl-hero__grid">
		<div>
			<span class="sl-eyebrow"><?php echo esc_html( seedlark_opt( 'seedlark_hero_kicker' ) ); ?></span>
			<h1><?php echo wp_kses( seedlark_opt( 'seedlark_hero_title' ), array( 'em' => array(), 'br' => array() ) ); ?></h1>
			<p class="sl-lead"><?php echo esc_html( seedlark_opt( 'seedlark_hero_text' ) ); ?></p>
			<div class="sl-hero__actions">
				<a class="sl-btn" href="<?php echo esc_url( $seedlark_shop ); ?>"><?php esc_html_e( 'Shop organic supplies', 'seedlark' ); ?></a>
				<a class="sl-btn sl-btn--ghost" href="<?php echo esc_url( $seedlark_booking ); ?>"><?php esc_html_e( 'Plan my garden (free)', 'seedlark' ); ?></a>
			</div>
			<ul class="sl-trust-pills">
				<li><?php esc_html_e( 'OMRI-listed inputs', 'seedlark' ); ?></li>
				<li><?php esc_html_e( 'Peat-free soils', 'seedlark' ); ?></li>
				<li><?php esc_html_e( 'Plastic-light shipping', 'seedlark' ); ?></li>
				<li><?php esc_html_e( '60-day Grow Guarantee', 'seedlark' ); ?></li>
			</ul>
		</div>
		<div class="sl-hero__art">
			<svg viewBox="0 0 560 440" role="img" aria-labelledby="sl-hero-art-title" xmlns="http://www.w3.org/2000/svg">
				<title id="sl-hero-art-title"><?php esc_html_e( 'Illustration of a raised garden bed with vegetables, a bag of compost and the Seedlark bird', 'seedlark' ); ?></title>
				<rect width="560" height="440" rx="32" fill="#e4f0d6"/>
				<!-- Layered for mouse parallax (data-depth) and individually animated parts. -->
				<g class="sl-layer" data-depth="0.12">
					<g class="sl-sun">
						<g class="sl-sun__rays" stroke="#f4c76b" stroke-width="6" stroke-linecap="round" opacity=".7">
							<path d="M518 96h16M509.2 129l13.8 8M485 153.2l8 13.8M452 162v16M419 153.2l-8 13.8M394.8 129l-13.8 8M386 96h-16M394.8 63l-13.8-8M419 38.8l-8-13.8M452 30V14M485 38.8l8-13.8M509.2 63l13.8-8"/>
						</g>
						<circle class="sl-sun__halo" cx="452" cy="96" r="78" fill="#f4c76b" opacity=".25"/>
						<circle class="sl-sun__disc" cx="452" cy="96" r="54" fill="#f4c76b"/>
					</g>
				</g>
				<g class="sl-cloud sl-cloud--a" fill="#fff" opacity=".85"><ellipse cx="120" cy="86" rx="38" ry="14"/><ellipse cx="146" cy="76" rx="24" ry="16"/><ellipse cx="102" cy="78" rx="18" ry="12"/></g>
				<g class="sl-cloud sl-cloud--b" fill="#fff" opacity=".7"><ellipse cx="300" cy="52" rx="30" ry="11"/><ellipse cx="318" cy="44" rx="18" ry="12"/></g>
				<g class="sl-layer" data-depth="0.25"><path class="sl-hill sl-hill--back" d="M0 262c90-46 180-58 280-30s190 18 280-26v234H0z" fill="#cfe3b6"/></g>
				<g class="sl-layer" data-depth="0.45"><path class="sl-hill sl-hill--front" d="M0 300c110-30 220-34 330-10s170 14 230-6v156H0z" fill="#a8d37f"/></g>
				<g class="sl-layer" data-depth="0.7">
					<!-- tomato plant: grows up from the soil, then the fruit ripens green → red -->
					<g class="sl-plant sl-plant--tomato">
						<path d="M128 296V160M118 296V176" stroke="#8a5a3b" stroke-width="5" stroke-linecap="round"/>
						<path class="sl-leafset" d="M128 280c-26-6-38-22-36-44 22 4 34 18 36 44zM128 240c22-8 34-24 30-46-20 8-32 22-30 46zM128 206c-20-6-30-20-28-38 18 4 28 16 28 38z" fill="#3e6b48"/>
					</g>
					<circle class="sl-fruit" style="--d:2.4s" cx="146" cy="226" r="13" fill="#d9573b"/>
					<circle class="sl-fruit" style="--d:2.7s" cx="104" cy="252" r="11" fill="#d9573b"/>
					<circle class="sl-fruit sl-fruit--orange" style="--d:3s" cx="150" cy="262" r="9" fill="#e9814f"/>
					<!-- lettuces: unfurl -->
					<g class="sl-plant sl-plant--lettuce" style="--d:1.15s"><g fill="#7db955"><circle cx="212" cy="286" r="22"/><circle cx="196" cy="276" r="14"/><circle cx="228" cy="274" r="14"/></g><circle fill="#a8d37f" cx="212" cy="278" r="10"/></g>
					<g class="sl-plant sl-plant--lettuce" style="--d:1.3s"><g fill="#7db955"><circle cx="292" cy="286" r="22"/><circle cx="276" cy="276" r="14"/><circle cx="308" cy="274" r="14"/></g><circle fill="#a8d37f" cx="292" cy="278" r="10"/></g>
					<!-- carrot tops: sway in the wind -->
					<g class="sl-plant sl-plant--carrot" style="--d:1.45s"><path d="M352 292c-6-22-2-34 6-42 2 14 0 28-6 42zM362 292c2-24 10-34 20-38-2 14-8 28-20 38z" fill="#3e6b48"/></g>
					<g class="sl-plant sl-plant--carrot" style="--d:1.6s"><path d="M392 292c-6-22-2-34 6-42 2 14 0 28-6 42zM402 292c2-24 10-34 20-38-2 14-8 28-20 38z" fill="#3e6b48"/></g>
					<!-- raised bed -->
					<g class="sl-bed">
						<rect x="64" y="292" width="380" height="20" fill="#5b3a26"/>
						<rect x="64" y="312" width="380" height="34" fill="#b07a4f"/>
						<rect x="64" y="346" width="380" height="34" fill="#9a6842"/>
						<rect x="64" y="312" width="14" height="68" fill="#7a5134"/>
						<rect x="430" y="312" width="14" height="68" fill="#7a5134"/>
						<rect x="246" y="312" width="12" height="68" fill="#7a5134"/>
					</g>
					<!-- compost bag: drops in and settles -->
					<g class="sl-bag">
						<path d="M456 268h72l-4 118h-64z" fill="#8a5a3b"/>
						<path d="M456 268h72v14h-72z" fill="#6e452c"/>
						<rect x="468" y="300" width="48" height="44" rx="6" fill="#fbf7ef"/>
						<path class="sl-bag__sprig" d="M492 334c0-12 7-19 16-21-1 11-7 18-16 21zM492 334c0-9-5-15-12-17 0 9 5 15 12 17z" fill="#7db955"/>
					</g>
					<!-- Seedlark bird: hops in, then pecks and blinks -->
					<g class="sl-bird">
						<g transform="translate(330 214) scale(1.5)">
							<g class="sl-bird__body">
								<path d="M33 19.5c.6-5.2 3.4-8.6 8.4-10.2.1 5.4-2.8 8.9-8.4 10.2z" fill="#7db955"/>
								<path d="M12.5 41.5c0-10.6 8.8-19.2 20.2-19.2 6.8 0 11.6 2.6 14.2 6.6l7.4-1.4-5.4 5.8c.6 1.8.8 3.8.8 5.8 0 9.8-8.4 15.4-19 15.4-10.4 0-18.2-4.6-18.2-13z" fill="#f4c76b"/>
								<path class="sl-bird__wing" d="M19.6 43.6c4.4-8.6 13.6-12.2 22.2-9.6-3.4 9-12.6 13.8-22.2 9.6z" fill="#3e6b48"/>
								<path d="M12.8 43.2 6.4 47.6l7.8.4" fill="#e0a325"/>
								<circle class="sl-bird__eye" cx="44.4" cy="31" r="2" fill="#1f3b2d"/>
							</g>
							<path d="M28 54v6M36 54v6" stroke="#5b3a26" stroke-width="2" stroke-linecap="round"/>
						</g>
					</g>
				</g>
			</svg>
			<?php foreach ( array( 'a', 'b' ) as $seedlark_bf ) : ?>
				<div class="sl-butterfly sl-butterfly--<?php echo esc_attr( $seedlark_bf ); ?>" aria-hidden="true">
					<svg viewBox="0 0 40 30" xmlns="http://www.w3.org/2000/svg">
						<g class="sl-wing sl-wing--l"><ellipse cx="12" cy="11" rx="10" ry="8"/><ellipse cx="14" cy="22" rx="6" ry="5"/></g>
						<g class="sl-wing sl-wing--r"><ellipse cx="28" cy="11" rx="10" ry="8"/><ellipse cx="26" cy="22" rx="6" ry="5"/></g>
						<rect x="19" y="6" width="2" height="20" rx="1" fill="#1f3b2d"/>
					</svg>
				</div>
			<?php endforeach; ?>
			<div class="sl-hero__card">
				<?php if ( $seedlark_stats['count'] > 0 ) : ?>
					<strong><?php echo esc_html( number_format_i18n( $seedlark_stats['average'], 1 ) ); ?> ★ <?php esc_html_e( 'average rating', 'seedlark' ); ?></strong>
					<?php
					/* translators: %s: number of reviews */
					echo esc_html( sprintf( _n( 'from %s verified review', 'from %s verified reviews', $seedlark_stats['count'], 'seedlark' ), number_format_i18n( $seedlark_stats['count'] ) ) );
					?>
				<?php else : ?>
					<strong><?php esc_html_e( 'Tested in our beds', 'seedlark' ); ?></strong>
					<?php esc_html_e( 'Every product is grown-with before it’s sold.', 'seedlark' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php
$seedlark_marquee = array(
	__( 'OMRI Listed', 'seedlark' ),
	__( 'Peat-free soils', 'seedlark' ),
	__( 'USDA Organic seed', 'seedlark' ),
	__( 'Plastic-light shipping', 'seedlark' ),
	__( 'Small-batch makers', 'seedlark' ),
	__( '60-day Grow Guarantee', 'seedlark' ),
	__( 'Autoship & save 10%', 'seedlark' ),
);
?>
<div class="sl-marquee" aria-hidden="true">
	<?php foreach ( array( '', ' sl-marquee__row--rev' ) as $seedlark_row ) : ?>
		<div class="sl-marquee__row<?php echo esc_attr( $seedlark_row ); ?>">
			<div class="sl-marquee__track">
				<?php for ( $seedlark_copy = 0; $seedlark_copy < 2; $seedlark_copy++ ) : ?>
					<?php foreach ( $seedlark_marquee as $seedlark_word ) : ?>
						<span class="sl-marquee__item"><?php echo esc_html( $seedlark_word ); ?></span>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<?php $seedlark_cats = seedlark_top_categories( 8 ); ?>
<?php if ( $seedlark_cats ) : ?>
<section class="sl-section" aria-labelledby="sl-cats-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Departments', 'seedlark' ); ?></span><h2 id="sl-cats-title"><?php esc_html_e( 'Shop the essentials', 'seedlark' ); ?></h2></div>
			<a class="sl-link-arrow" href="<?php echo esc_url( $seedlark_shop ); ?>"><?php esc_html_e( 'Browse all', 'seedlark' ); ?></a>
		</div>
		<div class="sl-cat-grid">
			<?php foreach ( $seedlark_cats as $seedlark_cat ) : ?>
				<?php $seedlark_thumb = (int) get_term_meta( $seedlark_cat->term_id, 'thumbnail_id', true ); ?>
				<a class="sl-cat-tile" href="<?php echo esc_url( get_term_link( $seedlark_cat ) ); ?>">
					<?php
					if ( $seedlark_thumb ) {
						echo wp_get_attachment_image( $seedlark_thumb, 'woocommerce_thumbnail' );
					} else {
						echo seedlark_illustration( seedlark_kind_from_slug( $seedlark_cat->slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
					<span><?php echo esc_html( $seedlark_cat->name ); ?></span>
					<?php /* translators: %d: product count */ ?>
					<small><?php echo esc_html( sprintf( _n( '%d product', '%d products', $seedlark_cat->count, 'seedlark' ), $seedlark_cat->count ) ); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="sl-section sl-section--cream" aria-labelledby="sl-goals-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Shop by garden goal', 'seedlark' ); ?></span><h2 id="sl-goals-title"><?php esc_html_e( 'What are you growing toward?', 'seedlark' ); ?></h2></div>
		</div>
		<div class="sl-goal-grid">
			<a class="sl-goal" href="<?php echo esc_url( $seedlark_search( 'seed starting' ) ); ?>">
				<span class="sl-goal__num">01</span>
				<h3><?php esc_html_e( 'Start seeds indoors', 'seedlark' ); ?></h3>
				<p><?php esc_html_e( 'Peat-free starter mix, heirloom packets, cell trays and gentle kelp feed.', 'seedlark' ); ?></p>
				<span class="sl-link-arrow"><?php esc_html_e( 'Shop seed starting', 'seedlark' ); ?></span>
			</a>
			<a class="sl-goal" href="<?php echo esc_url( $seedlark_search( 'compost' ) ); ?>">
				<span class="sl-goal__num">02</span>
				<h3><?php esc_html_e( 'Build living soil', 'seedlark' ); ?></h3>
				<p><?php esc_html_e( 'Worm castings, aged compost and mycorrhizae that feed the soil — not just the plant.', 'seedlark' ); ?></p>
				<span class="sl-link-arrow"><?php esc_html_e( 'Shop soil builders', 'seedlark' ); ?></span>
			</a>
			<a class="sl-goal" href="<?php echo esc_url( $seedlark_search( 'pest' ) ); ?>">
				<span class="sl-goal__num">03</span>
				<h3><?php esc_html_e( 'Beat pests naturally', 'seedlark' ); ?></h3>
				<p><?php esc_html_e( 'Neem, insecticidal soap, row covers and beneficial insects — no harsh synthetics.', 'seedlark' ); ?></p>
				<span class="sl-link-arrow"><?php esc_html_e( 'Shop pest control', 'seedlark' ); ?></span>
			</a>
			<a class="sl-goal" href="<?php echo esc_url( $seedlark_search( 'container' ) ); ?>">
				<span class="sl-goal__num">04</span>
				<h3><?php esc_html_e( 'Grow in small spaces', 'seedlark' ); ?></h3>
				<p><?php esc_html_e( 'Fabric pots, balcony planters and compact varieties bred for containers.', 'seedlark' ); ?></p>
				<span class="sl-link-arrow"><?php esc_html_e( 'Shop containers', 'seedlark' ); ?></span>
			</a>
		</div>
	</div>
</section>

<section class="sl-section" aria-labelledby="sl-best-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Grower favourites', 'seedlark' ); ?></span><h2 id="sl-best-title"><?php esc_html_e( 'Best sellers this season', 'seedlark' ); ?></h2></div>
			<a class="sl-link-arrow" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $seedlark_shop ) ); ?>"><?php esc_html_e( 'See all best sellers', 'seedlark' ); ?></a>
		</div>
		<?php
		$seedlark_has_products = $seedlark_has_wc && wp_count_posts( 'product' )->publish > 0;
		if ( $seedlark_has_products ) {
			echo do_shortcode( '[products limit="8" columns="4" orderby="popularity" class="sl-best-sellers"]' );
		} elseif ( current_user_can( 'manage_options' ) ) {
			echo '<p class="sl-notice">' . esc_html__( 'No products yet. Add products in WooCommerce, or create the demo catalogue from Tools → Seedlark Setup.', 'seedlark' ) . '</p>';
		}
		?>
	</div>
</section>

<section class="sl-section sl-section--forest" data-particles="leaves" aria-labelledby="sl-autoship-title">
	<div class="sl-container sl-autoship">
		<div>
			<span class="sl-eyebrow"><?php esc_html_e( 'Autoship & save', 'seedlark' ); ?></span>
			<h2 id="sl-autoship-title"><?php esc_html_e( 'Set it, forget it, grow it.', 'seedlark' ); ?></h2>
			<p><?php esc_html_e( 'Seasonal grow boxes and staple refills arrive right when your garden needs them — with 10% off every delivery and no commitment.', 'seedlark' ); ?></p>
			<p><a class="sl-btn sl-btn--sun" href="<?php echo esc_url( $seedlark_pricing ); ?>"><?php esc_html_e( 'Compare plans & pricing', 'seedlark' ); ?></a></p>
		</div>
		<ol class="sl-steps">
			<li><span><strong><?php esc_html_e( 'Pick a plan or staple', 'seedlark' ); ?></strong><?php esc_html_e( 'Seedling, Grower or Homestead boxes — or autoship your favourite feed.', 'seedlark' ); ?></span></li>
			<li><span><strong><?php esc_html_e( 'Choose your rhythm', 'seedlark' ); ?></strong><?php esc_html_e( 'Monthly, or prepay a full season and save more.', 'seedlark' ); ?></span></li>
			<li><span><strong><?php esc_html_e( 'Skip anytime', 'seedlark' ); ?></strong><?php esc_html_e( 'Pause through winter, swap items, or cancel in two clicks.', 'seedlark' ); ?></span></li>
		</ol>
	</div>
</section>

<section class="sl-section" aria-labelledby="sl-lists-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Curated by our growers', 'seedlark' ); ?></span><h2 id="sl-lists-title"><?php esc_html_e( 'Seasonal shopping lists', 'seedlark' ); ?></h2></div>
		</div>
		<div class="sl-lists">
			<?php
			$seedlark_lists = array(
				array( 'M', 'Maya · Head grower', __( 'Fall garlic & cover crops', 'seedlark' ), array( __( 'Aged compost blend', 'seedlark' ), __( 'Bone meal 3-15-0', 'seedlark' ), __( 'Crimson clover cover crop seed', 'seedlark' ), __( 'Straw mulch bale', 'seedlark' ) ), 'garlic' ),
				array( 'T', 'Theo · Container specialist', __( 'A balcony herb garden', 'seedlark' ), array( __( 'Fabric grow pots (5-pack)', 'seedlark' ), __( 'Peat-free potting mix', 'seedlark' ), __( 'Culinary herb seed collection', 'seedlark' ), __( 'Liquid kelp & fish feed', 'seedlark' ) ), 'herb' ),
				array( 'R', 'Ruth · Soil nerd', __( 'Fix tired raised-bed soil', 'seedlark' ), array( __( 'Worm castings', 'seedlark' ), __( 'Mycorrhizal inoculant', 'seedlark' ), __( 'Home soil test kit', 'seedlark' ), __( 'All-purpose 4-4-4 granular feed', 'seedlark' ) ), 'soil' ),
			);
			foreach ( $seedlark_lists as $seedlark_list ) :
				?>
				<article class="sl-list-card">
					<div class="sl-list-card__by"><span class="sl-avatar" aria-hidden="true"><?php echo esc_html( $seedlark_list[0] ); ?></span><?php echo esc_html( $seedlark_list[1] ); ?></div>
					<h3><?php echo esc_html( $seedlark_list[2] ); ?></h3>
					<ol>
						<?php foreach ( $seedlark_list[3] as $seedlark_item ) : ?>
							<li><?php echo esc_html( $seedlark_item ); ?></li>
						<?php endforeach; ?>
					</ol>
					<a class="sl-link-arrow" href="<?php echo esc_url( $seedlark_search( $seedlark_list[4] ) ); ?>"><?php esc_html_e( 'Shop this list', 'seedlark' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sl-section sl-section--cream" aria-labelledby="sl-makers-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Small-batch makers', 'seedlark' ); ?></span><h2 id="sl-makers-title"><?php esc_html_e( 'Independent growers we stock', 'seedlark' ); ?></h2></div>
			<p class="sl-lead" style="margin:0"><?php esc_html_e( 'We buy direct from small farms and workshops, so more of your money reaches the people who make it.', 'seedlark' ); ?></p>
		</div>
		<div class="sl-makers">
			<?php
			$seedlark_makers = array(
				array( 'soil', '#efe3d0', 'Riverbend Worm Farm', 'Vermont', __( 'Slow-cured worm castings from a family dairy, screened by hand and sold within weeks of harvest.', 'seedlark' ) ),
				array( 'seeds', '#e4f0d6', 'Hollow Oak Seed Co.', 'Oregon', __( 'Open-pollinated heirlooms saved over 30 seasons and germination-tested every lot.', 'seedlark' ) ),
				array( 'tools', '#e1ebe8', 'Fernway Forge', 'Michigan', __( 'Hand-forged trowels and hori-hori knives with ash handles, built to be passed on.', 'seedlark' ) ),
			);
			foreach ( $seedlark_makers as $seedlark_maker ) :
				?>
				<article class="sl-maker">
					<div class="sl-maker__top" style="background:<?php echo esc_attr( $seedlark_maker[1] ); ?>"><?php echo seedlark_illustration( $seedlark_maker[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="sl-maker__body">
						<span class="sl-maker__loc"><?php echo esc_html( $seedlark_maker[3] ); ?></span>
						<h3><?php echo esc_html( $seedlark_maker[2] ); ?></h3>
						<p><?php echo esc_html( $seedlark_maker[4] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sl-section sl-section--forest" data-particles="leaves" aria-labelledby="sl-impact-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Our impact so far', 'seedlark' ); ?></span><h2 id="sl-impact-title"><?php esc_html_e( 'Better for your beds, better for the planet', 'seedlark' ); ?></h2></div>
		</div>
		<div class="sl-stats">
			<div class="sl-stat"><strong data-odometer>100%</strong><span><?php esc_html_e( 'peat-free growing media', 'seedlark' ); ?></span></div>
			<div class="sl-stat"><strong data-odometer>0</strong><span><?php esc_html_e( 'synthetic fertilizers or pesticides stocked', 'seedlark' ); ?></span></div>
			<div class="sl-stat"><strong data-odometer>92%</strong><span><?php esc_html_e( 'of packaging compostable or recyclable', 'seedlark' ); ?></span></div>
			<div class="sl-stat"><strong data-odometer>1%</strong><span><?php esc_html_e( 'of sales to community gardens', 'seedlark' ); ?></span></div>
		</div>
	</div>
</section>

<?php if ( shortcode_exists( 'seedlark_reviews' ) && $seedlark_stats['count'] > 0 ) : ?>
<section class="sl-section" aria-labelledby="sl-reviews-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Verified reviews', 'seedlark' ); ?></span><h2 id="sl-reviews-title"><?php esc_html_e( 'What growers are saying', 'seedlark' ); ?></h2></div>
			<a class="sl-link-arrow" href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-reviews.php' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'seedlark' ); ?></a>
		</div>
		<?php echo do_shortcode( '[seedlark_reviews limit="3" summary="no"]' ); ?>
	</div>
</section>
<?php endif; ?>

<?php
$seedlark_posts = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $seedlark_posts->have_posts() ) :
	?>
<section class="sl-section sl-section--cream" aria-labelledby="sl-journal-title">
	<div class="sl-container">
		<div class="sl-section-head">
			<div><span class="sl-eyebrow"><?php esc_html_e( 'Grow journal', 'seedlark' ); ?></span><h2 id="sl-journal-title"><?php esc_html_e( 'Guides from the garden', 'seedlark' ); ?></h2></div>
			<?php if ( get_option( 'page_for_posts' ) ) : ?>
				<a class="sl-link-arrow" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides', 'seedlark' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="sl-posts">
			<?php
			while ( $seedlark_posts->have_posts() ) :
				$seedlark_posts->the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="sl-section">
	<div class="sl-container">
		<div class="sl-newsletter">
			<div>
				<span class="sl-eyebrow"><?php esc_html_e( 'The Seedlark almanac', 'seedlark' ); ?></span>
				<h2><?php esc_html_e( 'A planting reminder, right on time.', 'seedlark' ); ?></h2>
				<p><?php esc_html_e( 'One short email a month: what to sow, feed and harvest for your zone — plus first dibs on limited seed drops.', 'seedlark' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/newsletter-form' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
