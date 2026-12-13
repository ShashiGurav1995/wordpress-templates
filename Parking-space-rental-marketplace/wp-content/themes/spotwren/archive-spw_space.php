<?php
/**
 * Parking search results (also used by area and type archives).
 *
 * @package Spotwren
 */

get_header();
global $wp_query;
$f     = spotwren_filters();
$term  = is_tax() ? get_queried_object() : null;
$area  = $term && 'spw_area' === $term->taxonomy ? ( spw_areas()[ $term->slug ] ?? null ) : null;
$city  = spw_setting( 'city' );
$ids   = wp_list_pluck( $wp_query->posts, 'ID' );
$stats = $area ? ( spotwren_area_prices()[ $term->slug ] ?? null ) : null;
$sorts = array( '' => __( 'Recommended', 'spotwren' ), 'price' => __( 'Lowest price', 'spotwren' ), 'rating' => __( 'Top rated', 'spotwren' ), 'new' => __( 'Newest', 'spotwren' ) );

if ( $area ) {
	/* translators: 1: landmark */
	$title = sprintf( __( 'Parking near %s', 'spotwren' ), $area['landmark'] );
	$lede  = $area['blurb'];
} elseif ( $term ) {
	/* translators: 1: type, 2: city */
	$title = sprintf( __( '%1$s parking in %2$s', 'spotwren' ), $term->name, $city );
	$lede  = __( 'Compare prices, access hours and reviews, then book instantly or send the host a request.', 'spotwren' );
} else {
	/* translators: %s: city */
	$title = sprintf( __( 'Find parking in %s', 'spotwren' ), $city );
	$lede  = __( 'Private driveways, garages and EV bays from local hosts. Filter by date and price, and see each space on the map.', 'spotwren' );
}
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<?php if ( $area ) : ?><span class="eyebrow"><?php echo esc_html( $term->name ); ?></span><?php endif; ?>
		<h1 data-reveal><?php echo esc_html( $title ); ?></h1>
		<p class="lede" data-reveal><?php echo esc_html( $lede ); ?></p>
		<?php if ( $stats && $stats['count'] ) : ?>
			<p class="hero__trust" style="margin-top:14px">
				<?php foreach ( spw_modes() as $k => $m ) : ?>
					<?php if ( $stats[ $k ] ) : ?><span><?php echo spotwren_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php /* translators: 1: mode, 2: price, 3: unit */ printf( esc_html__( '%1$s from %2$s/%3$s', 'spotwren' ), esc_html( $m['label'] ), esc_html( spw_money( $stats[ $k ]['min'] ) ), esc_html( $m['unit'] ) ); ?></span><?php endif; ?>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
	</div>
</header>

<div class="wrap" style="margin-top:-22px;position:relative;z-index:5">
	<?php get_template_part( 'template-parts/filters' ); ?>
</div>

<div class="wrap results">
	<div>
		<div class="results__count">
			<span><strong><?php echo (int) $wp_query->found_posts; ?></strong> <?php echo esc_html( _n( 'space', 'spaces', (int) $wp_query->found_posts, 'spotwren' ) ); ?><?php echo $f['date'] ? ' · ' . esc_html( sprintf( /* translators: %s: date */ __( 'free on %s', 'spotwren' ), wp_date( 'D j M', strtotime( $f['date'] . ' 12:00' ) ) ) ) : ''; ?></span>
			<label class="muted"><?php esc_html_e( 'Sort', 'spotwren' ); ?>
				<select data-sort style="padding:7px 10px;border-radius:10px;border:1px solid var(--line);background:var(--card)">
					<?php foreach ( $sorts as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $f['sort'], $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?>
				</select>
			</label>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--2" data-stagger data-results>
				<?php
				while ( have_posts() ) :
					the_post();
					spotwren_space_card( get_the_ID(), $f['mode'] );
				endwhile;
				?>
			</div>
			<div class="pagination"><?php echo wp_kses_post( paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ) ); ?></div>
		<?php else : ?>
			<div class="empty">
				<svg viewBox="0 0 90 60" aria-hidden="true"><rect x="5" y="10" width="80" height="44" rx="8" fill="none" stroke="#e3ddd0" stroke-width="3" stroke-dasharray="8 6"/><text x="45" y="42" text-anchor="middle" font-size="26" font-weight="800" fill="#d2562f" font-family="Arial">P?</text></svg>
				<h2><?php esc_html_e( 'No spaces match yet', 'spotwren' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Try another date, remove a filter or widen the neighborhood.', 'spotwren' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Clear filters', 'spotwren' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
	<aside class="results__map" aria-label="<?php esc_attr_e( 'Map', 'spotwren' ); ?>">
		<?php spotwren_map( $ids, array( 'label' => $title ) ); ?>
	</aside>
</div>

<?php if ( $area && ! is_paged() ) : ?>
	<section class="section--tight">
		<div class="wrap--narrow">
			<h2><?php /* translators: %s: area */ printf( esc_html__( 'Tips for parking in %s', 'spotwren' ), esc_html( $term->name ) ); ?></h2>
			<p><?php /* translators: 1: area, 2: landmark */ printf( esc_html__( 'Street parking around %2$s fills quickly on busy days, and many blocks in %1$s are permit-only in the evenings. Booking a private driveway or garage bay guarantees your spot, shows the full price before you go, and means you can leave without circling the block.', 'spotwren' ), esc_html( $term->name ), esc_html( $area['landmark'] ) ); ?></p>
			<p><a href="<?php echo esc_url( spw_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Compare neighborhood parking prices', 'spotwren' ); ?></a> · <a href="<?php echo esc_url( spw_page_url( 'how' ) ); ?>"><?php esc_html_e( 'How booking works', 'spotwren' ); ?></a></p>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
