<?php
/**
 * Home: search, families, try-before-you-buy, new listings, the deal flow, pros, prices, reviews and selling.
 *
 * @package Boomyard
 */

get_header();

if ( ! boomyard_core_active() ) {
	get_template_part( 'index' );
	return;
}

$latest = get_posts(
	array(
		'post_type'   => 'by_listing',
		'post_status' => 'publish',
		'numberposts' => 9,
		'fields'      => 'ids',
		'meta_query'  => array( array( 'key' => '_by_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
$hero_id  = $latest ? array_shift( $latest ) : 0;
$families = get_terms( array( 'taxonomy' => 'by_category', 'parent' => 0, 'hide_empty' => true ) );
$theme    = get_template_directory_uri();
?>

<section class="by-hero">
	<div class="by-wrap by-hero__grid">
		<div class="by-hero__copy">
			<h1 class="by-hero__title"><?php echo esc_html( boomyard_mod( 'boomyard_hero_title' ) ); ?></h1>
			<p class="by-hero__text"><?php echo esc_html( boomyard_mod( 'boomyard_hero_text' ) ); ?></p>
			<form class="by-hero__search" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'by_listing' ) ); ?>">
				<label class="screen-reader-text" for="by-hero-q"><?php esc_html_e( 'What are you looking for?', 'boomyard' ); ?></label>
				<input id="by-hero-q" type="search" name="s" placeholder="<?php esc_attr_e( 'What are you looking for?', 'boomyard' ); ?>">
				<?php if ( $families && ! is_wp_error( $families ) ) : ?>
					<label class="screen-reader-text" for="by-hero-fam"><?php esc_html_e( 'Family', 'boomyard' ); ?></label>
					<select id="by-hero-fam" name="family">
						<option value=""><?php esc_html_e( 'All instruments', 'boomyard' ); ?></option>
						<?php foreach ( $families as $t ) : ?>
							<option value="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php endif; ?>
				<button type="submit" class="by-btn by-btn--primary"><?php esc_html_e( 'Search', 'boomyard' ); ?></button>
			</form>
			<ul class="by-hero__quick" aria-label="<?php esc_attr_e( 'Popular right now', 'boomyard' ); ?>">
				<li><a href="<?php echo esc_url( add_query_arg( 'playtest', 1, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Play-test this week', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'rental', 1, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Rent before you buy', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'max', 300, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Under $300', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'condition', array( 'mint', 'excellent' ), get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Mint and excellent', 'boomyard' ); ?></a></li>
			</ul>
		</div>

		<?php if ( $hero_id ) : ?>
			<?php $hl = boomyard_listing( $hero_id ); ?>
			<figure class="by-hero__feature">
				<a href="<?php echo esc_url( get_permalink( $hero_id ) ); ?>" class="by-hero__photo">
					<?php echo get_the_post_thumbnail( $hero_id, 'by-large', array( 'alt' => '', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 640px' ) ); ?>
				</a>
				<?php echo boomyard_condition_tag( $hl['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo boomyard_price_sticker( $hl['price'], '', 'hero' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<figcaption>
					<span class="by-hero__just"><?php esc_html_e( 'Just listed', 'boomyard' ); ?></span>
					<a href="<?php echo esc_url( get_permalink( $hero_id ) ); ?>"><?php echo esc_html( get_the_title( $hero_id ) ); ?></a>
					<span class="by-muted"><?php echo esc_html( $hl['city'] ); ?></span>
				</figcaption>
			</figure>
		<?php endif; ?>
	</div>
</section>

<?php
$by_ticker = array(
	__( 'Play-test before you pay', 'boomyard' ),
	__( 'Rent-to-try for up to 14 days', 'boomyard' ),
	__( 'Payment held until it arrives as described', 'boomyard' ),
	__( 'Graded Mint to Project', 'boomyard' ),
	__( 'Pros check it for you', 'boomyard' ),
	__( 'Sold prices stay public', 'boomyard' ),
);
?>
<div class="by-ticker" aria-label="<?php esc_attr_e( 'Why buy on Boomyard', 'boomyard' ); ?>">
	<div class="by-ticker__track">
		<ul><?php foreach ( $by_ticker as $by_t ) : ?><li><?php echo esc_html( $by_t ); ?></li><?php endforeach; ?></ul>
		<ul aria-hidden="true"><?php foreach ( $by_ticker as $by_t ) : ?><li><?php echo esc_html( $by_t ); ?></li><?php endforeach; ?></ul>
	</div>
</div>

<?php if ( $families && ! is_wp_error( $families ) ) : ?>
	<section class="by-section by-wrap" aria-labelledby="by-fam-h">
		<?php boomyard_section_head( __( 'Shop by family', 'boomyard' ), '', get_post_type_archive_link( 'by_listing' ), __( 'All instruments', 'boomyard' ), 'by-fam-h' ); ?>
		<ul class="by-families">
			<?php foreach ( $families as $t ) : ?>
				<?php
				$img = boomyard_category_image( $t->term_id );
				$n   = boomyard_category_count( $t->term_id );
				?>
				<li class="by-family">
					<a href="<?php echo esc_url( get_term_link( $t ) ); ?>">
						<span class="by-family__img"><?php echo $img ? wp_get_attachment_image( $img, 'by-card', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; ?></span>
						<span class="by-family__name"><?php echo esc_html( $t->name ); ?></span>
						<span class="by-family__count"><?php /* translators: %d: count */ echo esc_html( sprintf( _n( '%d for sale', '%d for sale', $n, 'boomyard' ), $n ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
<?php endif; ?>

<section class="by-try" aria-labelledby="by-try-h">
	<div class="by-wrap by-try__grid">
		<div class="by-try__img"><img src="<?php echo esc_url( $theme . '/assets/img/band-playtest.jpg' ); ?>" alt="" loading="lazy" width="1600" height="900"></div>
		<div class="by-try__copy">
			<h2 id="by-try-h"><?php esc_html_e( 'Play it before you pay for it', 'boomyard' ); ?></h2>
			<p><?php esc_html_e( 'A photo cannot tell you how a neck feels or how a horn speaks. On Boomyard you can hear it first.', 'boomyard' ); ?></p>
			<dl class="by-try__ways">
				<div><dt><?php echo boomyard_icon( 'play', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Free play-test', 'boomyard' ); ?></dt><dd><?php esc_html_e( 'Book half an hour with the seller at a time that suits you both.', 'boomyard' ); ?></dd></div>
				<div><dt><?php echo boomyard_icon( 'key', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Rent-to-try', 'boomyard' ); ?></dt><dd><?php esc_html_e( 'Take it home for up to two weeks. Live with it before you decide.', 'boomyard' ); ?></dd></div>
				<div><dt><?php echo boomyard_icon( 'wrench', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Pro check', 'boomyard' ); ?></dt><dd><?php esc_html_e( 'Send a luthier, tuner or repair tech to look it over for you.', 'boomyard' ); ?></dd></div>
			</dl>
			<p><a class="by-btn by-btn--primary" href="<?php echo esc_url( boomyard_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Find instruments you can try', 'boomyard' ); ?></a></p>
		</div>
	</div>
</section>

<?php if ( $latest ) : ?>
	<section class="by-section by-wrap" aria-labelledby="by-new-h">
		<?php boomyard_section_head( __( 'New on the rack', 'boomyard' ), __( 'Listed in the last few days by players near you.', 'boomyard' ), get_post_type_archive_link( 'by_listing' ), __( 'See everything', 'boomyard' ), 'by-new-h' ); ?>
		<div class="by-grid by-grid--cards by-grid--four">
			<?php foreach ( array_slice( $latest, 0, 8 ) as $lid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $lid ) ); } ?>
		</div>
	</section>
<?php endif; ?>

<section class="by-flow" aria-labelledby="by-flow-h">
	<div class="by-wrap">
		<h2 id="by-flow-h"><?php esc_html_e( 'How a deal works', 'boomyard' ); ?></h2>
		<ol class="by-flow__steps">
			<li><h3><?php esc_html_e( 'Ask, offer or request', 'boomyard' ); ?></h3><p><?php esc_html_e( 'Message the seller, make an offer, or request to buy at the asking price.', 'boomyard' ); ?></p></li>
			<li><h3><?php esc_html_e( 'The seller accepts', 'boomyard' ); ?></h3><p><?php esc_html_e( 'The instrument is reserved for you, and contact details are unlocked.', 'boomyard' ); ?></p></li>
			<li><h3><?php esc_html_e( 'You pay Boomyard', 'boomyard' ); ?></h3><p><?php esc_html_e( 'Your money is held. The seller ships it or hands it over.', 'boomyard' ); ?></p></li>
			<li><h3><?php esc_html_e( 'You check it', 'boomyard' ); ?></h3><p><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'You have %d hours to play it and confirm it matches the listing.', 'boomyard' ), (int) boomyard_setting( 'inspection_hours' ) ) ); ?></p></li>
			<li><h3><?php esc_html_e( 'The seller is paid', 'boomyard' ); ?></h3><p><?php esc_html_e( 'Then you both leave a review, so the next buyer knows who they are dealing with.', 'boomyard' ); ?></p></li>
		</ol>
		<p class="by-flow__more"><a href="<?php echo esc_url( boomyard_page_url( 'how' ) ); ?>"><?php esc_html_e( 'More about how Boomyard works', 'boomyard' ); ?></a></p>
	</div>
</section>

<?php
$pros = get_posts( array( 'post_type' => 'by_service', 'post_status' => 'publish', 'numberposts' => 3, 'fields' => 'ids' ) );
if ( $pros ) :
	?>
	<section class="by-section by-wrap" aria-labelledby="by-pros-h">
		<?php boomyard_section_head( __( 'Pros who keep instruments playing', 'boomyard' ), __( 'Setups, pre-purchase inspections, tuning, pad work and lessons, with three clear packages each.', 'boomyard' ), get_post_type_archive_link( 'by_service' ), __( 'Find a pro', 'boomyard' ), 'by-pros-h' ); ?>
		<div class="by-grid by-grid--cards by-grid--three">
			<?php foreach ( $pros as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
		</div>
	</section>
<?php endif; ?>

<?php
$guide = array_slice( boomyard_price_guide(), 0, 6 );
$revs  = boomyard_get_reviews( array( 'per_page' => 3, 'role' => array( 'seller', 'pro' ) ) );
if ( $guide || $revs['rows'] ) :
	?>
	<section class="by-section by-wrap by-proof">
		<?php if ( $guide ) : ?>
			<div class="by-proof__prices">
				<h2><?php esc_html_e( 'What used instruments sell for', 'boomyard' ); ?></h2>
				<table class="by-table by-table--compact">
					<caption class="screen-reader-text"><?php esc_html_e( 'Typical asking prices by family', 'boomyard' ); ?></caption>
					<thead><tr><th scope="col"><?php esc_html_e( 'Family', 'boomyard' ); ?></th><th scope="col"><?php esc_html_e( 'Typical price', 'boomyard' ); ?></th><th scope="col"><?php esc_html_e( 'Range', 'boomyard' ); ?></th></tr></thead>
					<tbody>
						<?php foreach ( $guide as $g ) : ?>
							<tr><th scope="row"><a href="<?php echo esc_url( get_term_link( $g['term'] ) ); ?>"><?php echo esc_html( $g['term']->name ); ?></a></th><td class="by-num"><?php echo esc_html( boomyard_money( round( $g['median'] ) ) ); ?></td><td class="by-num by-muted"><?php echo esc_html( boomyard_money( $g['min'] ) . '–' . boomyard_money( $g['max'] ) ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><a href="<?php echo esc_url( boomyard_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Full price guide and seller fees', 'boomyard' ); ?></a></p>
			</div>
		<?php endif; ?>
		<?php if ( $revs['rows'] ) : ?>
			<div class="by-proof__reviews">
				<h2><?php esc_html_e( 'From completed deals', 'boomyard' ); ?></h2>
				<?php foreach ( $revs['rows'] as $row ) { boomyard_render_review( $row, true ); } ?>
				<p><a href="<?php echo esc_url( boomyard_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'boomyard' ); ?></a></p>
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>

<section class="by-sellband" aria-labelledby="by-sell-h">
	<div class="by-wrap by-sellband__grid">
		<div class="by-sellband__copy">
			<h2 id="by-sell-h"><?php esc_html_e( 'Got an instrument nobody plays?', 'boomyard' ); ?></h2>
			<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'Listing is free. When it sells, Boomyard keeps %s%% and you get the rest, paid out after the buyer confirms delivery.', 'boomyard' ), boomyard_setting( 'fee_pct' ) ) ); ?></p>
			<?php echo do_shortcode( '[boomyard_fee_calculator]' ); ?>
			<p class="by-actions"><a class="by-btn by-btn--primary" href="<?php echo esc_url( boomyard_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'List an instrument', 'boomyard' ); ?></a> <a class="by-btn by-btn--onDark" href="<?php echo esc_url( boomyard_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See fees', 'boomyard' ); ?></a></p>
		</div>
		<div class="by-sellband__img"><img src="<?php echo esc_url( $theme . '/assets/img/band-sell.jpg' ); ?>" alt="" loading="lazy" width="1200" height="1200"></div>
	</div>
</section>

<?php
$posts = get_posts( array( 'numberposts' => 3 ) );
if ( $posts ) :
	?>
	<section class="by-section by-wrap" aria-labelledby="by-journal-h">
		<?php boomyard_section_head( __( 'Buying guides', 'boomyard' ), '', get_permalink( get_option( 'page_for_posts' ) ), __( 'The journal', 'boomyard' ), 'by-journal-h' ); ?>
		<div class="by-grid by-grid--three">
			<?php
			global $post;
			foreach ( $posts as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $post );
				get_template_part( 'template-parts/post-card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
