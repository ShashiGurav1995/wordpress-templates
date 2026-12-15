<?php
/**
 * Home: search, families, rental options, new listings, the deal flow, pros, prices, reviews and selling.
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
		'meta_query'  => array( array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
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
						<option value=""><?php esc_html_e( 'All equipment', 'boomyard' ); ?></option>
						<?php foreach ( $families as $t ) : ?>
							<option value="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php endif; ?>
				<button type="submit" class="by-btn by-btn--primary"><?php esc_html_e( 'Search', 'boomyard' ); ?></button>
			</form>
			<ul class="by-hero__quick" aria-label="<?php esc_attr_e( 'Popular right now', 'boomyard' ); ?>">
				<li><a href="<?php echo esc_url( add_query_arg( 'viewing', 1, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Book a yard visit', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'instant', 1, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Instant booking', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'max', 300, get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Under $300/day', 'boomyard' ); ?></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'condition', array( 'late-model', 'excellent' ), get_post_type_archive_link( 'by_listing' ) ) ); ?>"><?php esc_html_e( 'Late model and excellent', 'boomyard' ); ?></a></li>
			</ul>
		</div>

		<?php if ( $hero_id ) : ?>
			<?php $hl = boomyard_listing( $hero_id ); ?>
			<figure class="by-hero__feature">
				<a href="<?php echo esc_url( get_permalink( $hero_id ) ); ?>" class="by-hero__photo">
					<?php echo get_the_post_thumbnail( $hero_id, 'by-large', array( 'alt' => '', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 640px' ) ); ?>
				</a>
				<?php echo boomyard_condition_tag( $hl['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo boomyard_price_sticker( $hl['price'], 'per day', 'hero' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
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
	__( 'Yard inspections', 'boomyard' ),
	__( 'Daily, weekly and monthly rates', 'boomyard' ),
	__( 'Site delivery', 'boomyard' ),
	__( 'Operator hire', 'boomyard' ),
	__( 'Long-term quotes', 'boomyard' ),
);
?>
<div class="by-ticker" aria-label="<?php esc_attr_e( 'Why rent on Boomyard', 'boomyard' ); ?>">
	<div class="by-ticker__track">
		<ul><?php foreach ( $by_ticker as $by_t ) : ?><li><?php echo esc_html( $by_t ); ?></li><?php endforeach; ?></ul>
		<ul aria-hidden="true"><?php foreach ( $by_ticker as $by_t ) : ?><li><?php echo esc_html( $by_t ); ?></li><?php endforeach; ?></ul>
	</div>
</div>

<?php if ( $families && ! is_wp_error( $families ) ) : ?>
	<section class="by-section by-wrap" aria-labelledby="by-fam-h">
		<?php boomyard_section_head( __( 'Browse by equipment type', 'boomyard' ), '', get_post_type_archive_link( 'by_listing' ), __( 'All equipment', 'boomyard' ), 'by-fam-h' ); ?>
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
						<span class="by-family__count"><?php /* translators: %d: count */ echo esc_html( sprintf( _n( '%d for hire', '%d for hire', $n, 'boomyard' ), $n ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
<?php endif; ?>

<?php if ( $latest ) : ?>
	<section class="by-section by-wrap" aria-labelledby="by-new-h">
		<?php boomyard_section_head( __( 'New in the yard', 'boomyard' ), __( 'Compare day rates and book directly with local owners.', 'boomyard' ), get_post_type_archive_link( 'by_listing' ), __( 'See everything', 'boomyard' ), 'by-new-h' ); ?>
		<div class="by-grid by-grid--cards by-grid--four">
			<?php foreach ( array_slice( $latest, 0, 8 ) as $lid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $lid ) ); } ?>
		</div>
	</section>
<?php endif; ?>

<section class="by-flow" aria-labelledby="by-flow-h">
	<div class="by-wrap">
		<h2 id="by-flow-h"><?php esc_html_e( 'How a rental works', 'boomyard' ); ?></h2>
		<ol class="by-flow__steps">
			<li><h3>Choose a machine</h3><p>Compare hours, daily rates and delivery options near your site.</p></li>
			<li><h3>Check the yard</h3><p>Ask about attachments or request an inspection with the owner.</p></li>
			<li><h3>Pick your dates</h3><p>Review the rental total and refundable deposit before booking.</p></li>
			<li><h3>Arrange handover</h3><p>Agree on a pickup time or confirm site access for delivery.</p></li>
			<li><h3>Return and review</h3><p>Record the final hours together and review the booking.</p></li>
		</ol>
		<p class="by-flow__more"><a href="<?php echo esc_url( boomyard_page_url( 'how' ) ); ?>"><?php esc_html_e( 'More about how Boomyard works', 'boomyard' ); ?></a></p>
	</div>
</section>

<?php
$pros = get_posts( array( 'post_type' => 'by_service', 'post_status' => 'publish', 'numberposts' => 3, 'fields' => 'ids' ) );
if ( $pros ) :
	?>
	<section class="by-section by-wrap" aria-labelledby="by-pros-h">
		<?php boomyard_section_head( __( 'Operators and site services', 'boomyard' ), __( 'Book a site visit, an inspection or a crew for your next project.', 'boomyard' ), get_post_type_archive_link( 'by_service' ), __( 'Site services', 'boomyard' ), 'by-pros-h' ); ?>
		<div class="by-grid by-grid--cards by-grid--three">
			<?php foreach ( $pros as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
		</div>
	</section>
<?php endif; ?>


<section class="by-section by-wrap">
	<?php boomyard_section_head( __( 'Rental rates by equipment type', 'boomyard' ), '', boomyard_page_url( 'pricing' ), __( 'Rates and fees', 'boomyard' ) ); ?>
	<?php echo do_shortcode( '[boomyard_price_guide]' ); ?>
</section>

<?php
$posts = get_posts( array( 'numberposts' => 3 ) );
if ( $posts ) :
	?>
	<section class="by-section by-wrap" aria-labelledby="by-journal-h">
		<?php boomyard_section_head( __( 'Rental guides', 'boomyard' ), '', get_permalink( get_option( 'page_for_posts' ) ), __( 'The journal', 'boomyard' ), 'by-journal-h' ); ?>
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
