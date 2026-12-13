<?php
/**
 * Template Name: Parking prices
 *
 * @package Spotwren
 */

get_header();
the_post();
$rows = spotwren_area_prices();
$best = array();
foreach ( array_keys( spw_modes() ) as $m ) {
	$vals       = array_filter( array_map( fn( $r ) => $r[ $m ] ? $r[ $m ]['avg'] : null, $rows ) );
	$best[ $m ] = $vals ? min( $vals ) : null;
}
$fee  = (float) spw_setting( 'driver_fee_pct' );
$hpct = (float) spw_setting( 'host_fee_pct' );
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<span class="eyebrow"><?php /* translators: %s: date */ printf( esc_html__( 'Updated %s from live listings', 'spotwren' ), esc_html( wp_date( 'F Y' ) ) ); ?></span>
		<h1 data-reveal><?php /* translators: %s: city */ printf( esc_html__( 'What parking costs in %s', 'spotwren' ), esc_html( spw_setting( 'city' ) ) ); ?></h1>
		<p class="lede" data-reveal><?php esc_html_e( 'Typical hourly, daily and monthly rates for private driveways, garages and bays in each neighborhood. Prices are set by hosts. Use them to compare against garages and meters.', 'spotwren' ); ?></p>
	</div>
</header>
<section class="section">
	<div class="wrap">
		<div class="table-wrap" data-reveal>
			<table class="table">
				<caption class="screen-reader-text"><?php esc_html_e( 'Average and lowest parking prices by neighborhood', 'spotwren' ); ?></caption>
				<thead><tr><th scope="col"><?php esc_html_e( 'Neighborhood', 'spotwren' ); ?></th><th scope="col"><?php esc_html_e( 'Hourly (avg · from)', 'spotwren' ); ?></th><th scope="col"><?php esc_html_e( 'Daily (avg · from)', 'spotwren' ); ?></th><th scope="col"><?php esc_html_e( 'Monthly (avg · from)', 'spotwren' ); ?></th><th scope="col"><?php esc_html_e( 'Spaces', 'spotwren' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $rows as $slug => $r ) : ?>
						<?php $link = get_term_link( $slug, 'spw_area' ); ?>
						<tr>
							<th scope="row"><a href="<?php echo esc_url( is_wp_error( $link ) ? '#' : $link ); ?>"><strong><?php echo esc_html( $r['name'] ); ?></strong></a><br><small class="muted"><?php /* translators: %s: landmark */ printf( esc_html__( 'near %s', 'spotwren' ), esc_html( $r['landmark'] ) ); ?></small></th>
							<?php foreach ( array_keys( spw_modes() ) as $m ) : ?>
								<td class="num"><?php if ( $r[ $m ] ) : ?><span class="<?php echo (float) $r[ $m ]['avg'] === (float) $best[ $m ] ? 'best' : ''; ?>"><?php echo esc_html( spw_money( $r[ $m ]['avg'] ) ); ?></span> · <span class="muted"><?php echo esc_html( spw_money( $r[ $m ]['min'] ) ); ?></span><?php else : ?><span class="muted">—</span><?php endif; ?></td>
							<?php endforeach; ?>
							<td class="num"><?php echo (int) $r['count']; ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<p class="muted" style="margin-top:14px"><?php /* translators: 1: driver fee, 2: host fee */ printf( esc_html__( 'Drivers pay the listed rate plus a %1$s%% service fee. Hosts keep the rate minus a %2$s%% commission. ✓ marks the lowest average.', 'spotwren' ), esc_html( number_format_i18n( $fee ) ), esc_html( number_format_i18n( $hpct ) ) ); ?></p>
	</div>
</section>
<section class="section section--paper2">
	<div class="wrap grid grid--3">
		<div class="spw-card" data-reveal><h3><?php esc_html_e( 'Hourly', 'spotwren' ); ?></h3><p class="muted"><?php esc_html_e( 'Best for dinner, a show or an appointment. On many spaces, four to five hours cost about the same as a full day, so check both.', 'spotwren' ); ?></p><a href="<?php echo esc_url( add_query_arg( array( 'mode' => 'hourly', 'sort' => 'price' ), get_post_type_archive_link( 'spw_space' ) ) ); ?>"><?php esc_html_e( 'Cheapest hourly spaces →', 'spotwren' ); ?></a></div>
		<div class="spw-card" data-reveal><h3><?php esc_html_e( 'Daily', 'spotwren' ); ?></h3><p class="muted"><?php esc_html_e( 'For commuting a few days a week or game days. Daily bookings run midnight to midnight, and in-and-out spaces let you come and go.', 'spotwren' ); ?></p><a href="<?php echo esc_url( add_query_arg( array( 'mode' => 'daily', 'sort' => 'price' ), get_post_type_archive_link( 'spw_space' ) ) ); ?>"><?php esc_html_e( 'Cheapest daily spaces →', 'spotwren' ); ?></a></div>
		<div class="spw-card" data-reveal><h3><?php esc_html_e( 'Monthly', 'spotwren' ); ?></h3><p class="muted"><?php esc_html_e( 'For residents without a garage and regular commuters. If you park more than seven or eight days a month, monthly usually wins.', 'spotwren' ); ?></p><a href="<?php echo esc_url( add_query_arg( array( 'mode' => 'monthly', 'sort' => 'price' ), get_post_type_archive_link( 'spw_space' ) ) ); ?>"><?php esc_html_e( 'Cheapest monthly spaces →', 'spotwren' ); ?></a></div>
	</div>
</section>
<section class="section">
	<div class="wrap--narrow faq">
		<h2 data-reveal><?php esc_html_e( 'Parking price questions', 'spotwren' ); ?></h2>
		<?php foreach ( spotwren_faqs( 'pricing' ) as $q ) : ?>
			<details data-reveal><summary><?php echo esc_html( $q[0] ); ?></summary><div><p><?php echo esc_html( $q[1] ); ?></p></div></details>
		<?php endforeach; ?>
		<div class="entry"><?php the_content(); ?></div>
	</div>
</section>
<?php
get_footer();
