<?php
/**
 * Home: search, families, try-before-you-buy, new listings, the deal flow, pros, prices, reviews and selling.
 *
 * @package Resonest
 */

get_header();

if ( ! resonest_core_active() ) {
	get_template_part( 'index' );
	return;
}

$latest = get_posts(
	array(
		'post_type'   => 'rn_listing',
		'post_status' => 'publish',
		'numberposts' => 9,
		'fields'      => 'ids',
		'meta_query'  => array( array( 'key' => '_rn_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
$hero_id  = $latest ? array_shift( $latest ) : 0;
$families = get_terms( array( 'taxonomy' => 'rn_family', 'parent' => 0, 'hide_empty' => true ) );
$theme    = get_template_directory_uri();
?>

<section class="rn-hero">
	<div class="rn-wrap rn-hero__grid">
		<div class="rn-hero__copy">
			<h1 class="rn-hero__title"><?php echo esc_html( resonest_mod( 'resonest_hero_title' ) ); ?></h1>
			<p class="rn-hero__text"><?php echo esc_html( resonest_mod( 'resonest_hero_text' ) ); ?></p>
			<form class="rn-hero__search" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'rn_listing' ) ); ?>">
				<label class="screen-reader-text" for="rn-hero-q"><?php esc_html_e( 'What are you looking for?', 'resonest' ); ?></label>
				<input id="rn-hero-q" type="search" name="s" placeholder="<?php esc_attr_e( 'What are you looking for?', 'resonest' ); ?>">
				<?php if ( $families && ! is_wp_error( $families ) ) : ?>
					<label class="screen-reader-text" for="rn-hero-fam"><?php esc_html_e( 'Family', 'resonest' ); ?></label>
					<select id="rn-hero-fam" name="family">
						<option value=""><?php esc_html_e( 'All instruments', 'resonest' ); ?></option>
						<?php foreach ( $families as $t ) : ?>
							<option value="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php endif; ?>
				<button type="submit" class="rn-btn rn-btn--primary"><?php esc_html_e( 'Search', 'resonest' ); ?></button>
			</form>
			<ul class="rn-hero__quick" aria-label="<?php esc_attr_e( 'Popular right now', 'resonest' ); ?>">
				<li><a href="<?php echo esc_url( add_query_arg( 'playtest', 1, get_post_type_archive_link( 'rn_listing' ) ) ); ?>"><?php esc_html_e( 'Play-test this week', 'resonest' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'rental', 1, get_post_type_archive_link( 'rn_listing' ) ) ); ?>"><?php esc_html_e( 'Rent before you buy', 'resonest' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'max', 300, get_post_type_archive_link( 'rn_listing' ) ) ); ?>"><?php esc_html_e( 'Under $300', 'resonest' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'condition', array( 'mint', 'excellent' ), get_post_type_archive_link( 'rn_listing' ) ) ); ?>"><?php esc_html_e( 'Mint and excellent', 'resonest' ); ?></a></li>
			</ul>
		</div>

		<?php if ( $hero_id ) : ?>
			<?php $hl = resonest_listing( $hero_id ); ?>
			<figure class="rn-hero__feature">
				<a href="<?php echo esc_url( get_permalink( $hero_id ) ); ?>" class="rn-hero__photo">
					<?php echo get_the_post_thumbnail( $hero_id, 'rn-large', array( 'alt' => '', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 640px' ) ); ?>
				</a>
				<?php echo resonest_condition_tag( $hl['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo resonest_price_sticker( $hl['price'], '', 'hero' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<figcaption>
					<span class="rn-hero__just"><?php esc_html_e( 'Just listed', 'resonest' ); ?></span>
					<a href="<?php echo esc_url( get_permalink( $hero_id ) ); ?>"><?php echo esc_html( get_the_title( $hero_id ) ); ?></a>
					<span class="rn-muted"><?php echo esc_html( $hl['city'] ); ?></span>
				</figcaption>
			</figure>
		<?php endif; ?>
	</div>
</section>

<?php
$rn_ticker = array(
	__( 'Play-test before you pay', 'resonest' ),
	__( 'Rent-to-try for up to 14 days', 'resonest' ),
	__( 'Payment held until it arrives as described', 'resonest' ),
	__( 'Graded Mint to Project', 'resonest' ),
	__( 'Pros check it for you', 'resonest' ),
	__( 'Sold prices stay public', 'resonest' ),
);
?>
<div class="rn-ticker" aria-label="<?php esc_attr_e( 'Why buy on Resonest', 'resonest' ); ?>">
	<div class="rn-ticker__track">
		<ul><?php foreach ( $rn_ticker as $rn_t ) : ?><li><?php echo esc_html( $rn_t ); ?></li><?php endforeach; ?></ul>
		<ul aria-hidden="true"><?php foreach ( $rn_ticker as $rn_t ) : ?><li><?php echo esc_html( $rn_t ); ?></li><?php endforeach; ?></ul>
	</div>
</div>

<?php if ( $families && ! is_wp_error( $families ) ) : ?>
	<section class="rn-section rn-wrap" aria-labelledby="rn-fam-h">
		<?php resonest_section_head( __( 'Shop by family', 'resonest' ), '', get_post_type_archive_link( 'rn_listing' ), __( 'All instruments', 'resonest' ), 'rn-fam-h' ); ?>
		<ul class="rn-families">
			<?php foreach ( $families as $t ) : ?>
				<?php
				$img = resonest_family_image( $t->term_id );
				$n   = resonest_family_count( $t->term_id );
				?>
				<li class="rn-family">
					<a href="<?php echo esc_url( get_term_link( $t ) ); ?>">
						<span class="rn-family__img"><?php echo $img ? wp_get_attachment_image( $img, 'rn-card', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; ?></span>
						<span class="rn-family__name"><?php echo esc_html( $t->name ); ?></span>
						<span class="rn-family__count"><?php /* translators: %d: count */ echo esc_html( sprintf( _n( '%d for sale', '%d for sale', $n, 'resonest' ), $n ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
<?php endif; ?>

<section class="rn-try" aria-labelledby="rn-try-h">
	<div class="rn-wrap rn-try__grid">
		<div class="rn-try__img"><img src="<?php echo esc_url( $theme . '/assets/img/band-playtest.jpg' ); ?>" alt="" loading="lazy" width="1600" height="900"></div>
		<div class="rn-try__copy">
			<h2 id="rn-try-h"><?php esc_html_e( 'Play it before you pay for it', 'resonest' ); ?></h2>
			<p><?php esc_html_e( 'A photo cannot tell you how a neck feels or how a horn speaks. On Resonest you can hear it first.', 'resonest' ); ?></p>
			<dl class="rn-try__ways">
				<div><dt><?php echo resonest_icon( 'play', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Free play-test', 'resonest' ); ?></dt><dd><?php esc_html_e( 'Book half an hour with the seller at a time that suits you both.', 'resonest' ); ?></dd></div>
				<div><dt><?php echo resonest_icon( 'key', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Rent-to-try', 'resonest' ); ?></dt><dd><?php esc_html_e( 'Take it home for up to two weeks. Live with it before you decide.', 'resonest' ); ?></dd></div>
				<div><dt><?php echo resonest_icon( 'wrench', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Pro check', 'resonest' ); ?></dt><dd><?php esc_html_e( 'Send a luthier, tuner or repair tech to look it over for you.', 'resonest' ); ?></dd></div>
			</dl>
			<p><a class="rn-btn rn-btn--primary" href="<?php echo esc_url( resonest_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Find instruments you can try', 'resonest' ); ?></a></p>
		</div>
	</div>
</section>

<?php if ( $latest ) : ?>
	<section class="rn-section rn-wrap" aria-labelledby="rn-new-h">
		<?php resonest_section_head( __( 'New on the rack', 'resonest' ), __( 'Listed in the last few days by players near you.', 'resonest' ), get_post_type_archive_link( 'rn_listing' ), __( 'See everything', 'resonest' ), 'rn-new-h' ); ?>
		<div class="rn-grid rn-grid--cards rn-grid--four">
			<?php foreach ( array_slice( $latest, 0, 8 ) as $lid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $lid ) ); } ?>
		</div>
	</section>
<?php endif; ?>

<section class="rn-flow" aria-labelledby="rn-flow-h">
	<div class="rn-wrap">
		<h2 id="rn-flow-h"><?php esc_html_e( 'How a deal works', 'resonest' ); ?></h2>
		<ol class="rn-flow__steps">
			<li><h3><?php esc_html_e( 'Ask, offer or request', 'resonest' ); ?></h3><p><?php esc_html_e( 'Message the seller, make an offer, or request to buy at the asking price.', 'resonest' ); ?></p></li>
			<li><h3><?php esc_html_e( 'The seller accepts', 'resonest' ); ?></h3><p><?php esc_html_e( 'The instrument is reserved for you, and contact details are unlocked.', 'resonest' ); ?></p></li>
			<li><h3><?php esc_html_e( 'You pay Resonest', 'resonest' ); ?></h3><p><?php esc_html_e( 'Your money is held. The seller ships it or hands it over.', 'resonest' ); ?></p></li>
			<li><h3><?php esc_html_e( 'You check it', 'resonest' ); ?></h3><p><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'You have %d hours to play it and confirm it matches the listing.', 'resonest' ), (int) resonest_setting( 'inspection_hours' ) ) ); ?></p></li>
			<li><h3><?php esc_html_e( 'The seller is paid', 'resonest' ); ?></h3><p><?php esc_html_e( 'Then you both leave a review, so the next buyer knows who they are dealing with.', 'resonest' ); ?></p></li>
		</ol>
		<p class="rn-flow__more"><a href="<?php echo esc_url( resonest_page_url( 'how' ) ); ?>"><?php esc_html_e( 'More about how Resonest works', 'resonest' ); ?></a></p>
	</div>
</section>

<?php
$pros = get_posts( array( 'post_type' => 'rn_service', 'post_status' => 'publish', 'numberposts' => 3, 'fields' => 'ids' ) );
if ( $pros ) :
	?>
	<section class="rn-section rn-wrap" aria-labelledby="rn-pros-h">
		<?php resonest_section_head( __( 'Pros who keep instruments playing', 'resonest' ), __( 'Setups, pre-purchase inspections, tuning, pad work and lessons, with three clear packages each.', 'resonest' ), get_post_type_archive_link( 'rn_service' ), __( 'Find a pro', 'resonest' ), 'rn-pros-h' ); ?>
		<div class="rn-grid rn-grid--cards rn-grid--three">
			<?php foreach ( $pros as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
		</div>
	</section>
<?php endif; ?>

<?php
$guide = array_slice( resonest_price_guide(), 0, 6 );
$revs  = resonest_get_reviews( array( 'per_page' => 3, 'role' => array( 'seller', 'pro' ) ) );
if ( $guide || $revs['rows'] ) :
	?>
	<section class="rn-section rn-wrap rn-proof">
		<?php if ( $guide ) : ?>
			<div class="rn-proof__prices">
				<h2><?php esc_html_e( 'What used instruments sell for', 'resonest' ); ?></h2>
				<table class="rn-table rn-table--compact">
					<caption class="screen-reader-text"><?php esc_html_e( 'Typical asking prices by family', 'resonest' ); ?></caption>
					<thead><tr><th scope="col"><?php esc_html_e( 'Family', 'resonest' ); ?></th><th scope="col"><?php esc_html_e( 'Typical price', 'resonest' ); ?></th><th scope="col"><?php esc_html_e( 'Range', 'resonest' ); ?></th></tr></thead>
					<tbody>
						<?php foreach ( $guide as $g ) : ?>
							<tr><th scope="row"><a href="<?php echo esc_url( get_term_link( $g['term'] ) ); ?>"><?php echo esc_html( $g['term']->name ); ?></a></th><td class="rn-num"><?php echo esc_html( resonest_money( round( $g['median'] ) ) ); ?></td><td class="rn-num rn-muted"><?php echo esc_html( resonest_money( $g['min'] ) . '–' . resonest_money( $g['max'] ) ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><a href="<?php echo esc_url( resonest_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Full price guide and seller fees', 'resonest' ); ?></a></p>
			</div>
		<?php endif; ?>
		<?php if ( $revs['rows'] ) : ?>
			<div class="rn-proof__reviews">
				<h2><?php esc_html_e( 'From completed deals', 'resonest' ); ?></h2>
				<?php foreach ( $revs['rows'] as $row ) { resonest_render_review( $row, true ); } ?>
				<p><a href="<?php echo esc_url( resonest_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'resonest' ); ?></a></p>
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>

<section class="rn-sellband" aria-labelledby="rn-sell-h">
	<div class="rn-wrap rn-sellband__grid">
		<div class="rn-sellband__copy">
			<h2 id="rn-sell-h"><?php esc_html_e( 'Got an instrument nobody plays?', 'resonest' ); ?></h2>
			<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'Listing is free. When it sells, Resonest keeps %s%% and you get the rest, paid out after the buyer confirms delivery.', 'resonest' ), resonest_setting( 'fee_pct' ) ) ); ?></p>
			<?php echo do_shortcode( '[resonest_fee_calculator]' ); ?>
			<p class="rn-actions"><a class="rn-btn rn-btn--primary" href="<?php echo esc_url( resonest_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'List an instrument', 'resonest' ); ?></a> <a class="rn-btn rn-btn--onDark" href="<?php echo esc_url( resonest_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See fees', 'resonest' ); ?></a></p>
		</div>
		<div class="rn-sellband__img"><img src="<?php echo esc_url( $theme . '/assets/img/band-sell.jpg' ); ?>" alt="" loading="lazy" width="1200" height="1200"></div>
	</div>
</section>

<?php
$posts = get_posts( array( 'numberposts' => 3 ) );
if ( $posts ) :
	?>
	<section class="rn-section rn-wrap" aria-labelledby="rn-journal-h">
		<?php resonest_section_head( __( 'Buying guides', 'resonest' ), '', get_permalink( get_option( 'page_for_posts' ) ), __( 'The journal', 'resonest' ), 'rn-journal-h' ); ?>
		<div class="rn-grid rn-grid--three">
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
