<?php
/**
 * Template Name: Compare / saved spaces
 *
 * IDs come from ?ids= (written by the browser from local storage).
 *
 * @package Spotwren
 */

get_header();
the_post();
$saved = spw_is_page( 'saved' );
$raw   = isset( $_GET['ids'] ) ? sanitize_text_field( wp_unslash( $_GET['ids'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ids   = array_slice( array_values( array_filter( array_map( 'absint', explode( ',', $raw ) ), fn( $id ) => 'spw_space' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ), 0, $saved ? 60 : 3 );
$rows  = array_map( 'spw_space_data', $ids );
?>
<header class="page-head">
	<div class="wrap" data-ids-page="<?php echo $saved ? 'saved' : 'compare'; ?>">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php echo $saved ? esc_html__( 'Saved spaces', 'spotwren' ) : esc_html__( 'Compare parking spaces', 'spotwren' ); ?></h1>
		<p class="lede"><?php echo $saved ? esc_html__( 'Spaces you have hearted on this device.', 'spotwren' ) : esc_html__( 'Select Compare in the search results to see up to three spaces side by side.', 'spotwren' ); ?></p>
	</div>
</header>
<section class="section--tight">
	<div class="wrap">
		<?php if ( ! $saved && ! $ids ) : ?>
			<h2><?php echo esc_html( sprintf( __( 'Compare parking types in %s', 'spotwren' ), spw_setting( 'city' ) ) ); ?></h2>
			<p><?php esc_html_e( 'These are the lowest listed rates for each type of space, before service fees. Check the vehicle size and access hours before booking.', 'spotwren' ); ?></p>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Parking type</th>
						<?php foreach ( spw_modes() as $mode ) : ?>
							<th scope="col"><?php echo esc_html( $mode['label'] ); ?></th>
						<?php endforeach; ?>
					</tr></thead>
					<tbody>
						<?php foreach ( spw_types() as $slug => $label ) :
							$link = add_query_arg( 'type', $slug, get_post_type_archive_link( 'spw_space' ) );
							$listings = get_posts( array(
								'post_type' => 'spw_space',
								'numberposts' => -1,
								'fields' => 'ids',
								'tax_query' => array( array( 'taxonomy' => 'spw_type', 'field' => 'slug', 'terms' => $slug ) ),
							) );
							if ( ! $listings ) {
								continue;
							}
							$rates = array_map( 'spw_rates', $listings );
							?>
							<tr>
								<th scope="row"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $label ); ?></a></th>
								<?php foreach ( array_keys( spw_modes() ) as $mode ) :
									$amounts = array_column( $rates, $mode );
									?>
									<td><?php if ( $amounts ) : ?>
										<a href="<?php echo esc_url( add_query_arg( array( 'mode' => $mode, 'sort' => 'price' ), $link ) ); ?>"><?php echo esc_html( spw_money( min( $amounts ) ) ); ?></a>
									<?php else : ?>—<?php endif; ?></td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<p style="margin-top:24px"><a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>">Find parking</a></p>
		<?php elseif ( ! $ids ) : ?>
			<div class="empty">
				<h2><?php esc_html_e( 'Nothing saved yet', 'spotwren' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Tap the heart on any space to keep it here.', 'spotwren' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a>
			</div>
		<?php elseif ( $saved ) : ?>
			<div class="grid grid--3" data-stagger><?php foreach ( $ids as $id ) { spotwren_space_card( $id ); } ?></div>
		<?php else : ?>
			<?php
			$min = array();
			foreach ( array_keys( spw_modes() ) as $m ) {
				$v         = array_filter( array_map( fn( $r ) => $r['rates'][ $m ] ?? null, $rows ) );
				$min[ $m ] = $v ? min( $v ) : null;
			}
			$top = max( array_map( fn( $r ) => $r['rating'], $rows ) );
			?>
			<div class="table-wrap" data-reveal>
				<table class="table cmp-table">
					<thead><tr><th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Detail', 'spotwren' ); ?></span></th>
						<?php foreach ( $rows as $r ) : ?>
							<th scope="col" style="text-transform:none;letter-spacing:0;font-size:1rem;color:var(--ink);background:var(--card)">
								<?php if ( $r['image'] ) : ?><img src="<?php echo esc_url( $r['image'] ); ?>" alt="" loading="lazy"><?php endif; ?>
								<a href="<?php echo esc_url( $r['url'] ); ?>"><strong><?php echo esc_html( $r['title'] ); ?></strong></a><br>
								<button type="button" class="spw-link" data-remove-compare="<?php echo (int) $r['id']; ?>"><?php esc_html_e( 'Remove', 'spotwren' ); ?></button>
							</th>
						<?php endforeach; ?>
					</tr></thead>
					<tbody>
						<tr><th scope="row"><?php esc_html_e( 'Neighborhood', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo esc_html( $r['area'] . ' · ' . $r['cross'] ); ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Type', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo esc_html( $r['type'] ); ?></td><?php endforeach; ?></tr>
						<?php foreach ( spw_modes() as $m => $md ) : ?>
							<tr><th scope="row"><?php echo esc_html( $md['label'] ); ?></th><?php foreach ( $rows as $r ) : ?><td class="num"><?php echo isset( $r['rates'][ $m ] ) ? '<span class="' . ( count( $rows ) > 1 && (float) $r['rates'][ $m ] === (float) $min[ $m ] ? 'best' : '' ) . '">' . esc_html( spw_money( $r['rates'][ $m ] ) ) . '</span>' : '<span class="muted">—</span>'; ?></td><?php endforeach; ?></tr>
						<?php endforeach; ?>
						<tr><th scope="row"><?php esc_html_e( 'Rating', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo $r['reviews'] ? '<span class="' . ( count( $rows ) > 1 && $r['rating'] === $top ? 'best' : '' ) . '">' . esc_html( number_format_i18n( $r['rating'], 2 ) ) . '</span> <span class="muted">(' . (int) $r['reviews'] . ')</span>' : '<span class="muted">' . esc_html__( 'New', 'spotwren' ) . '</span>'; ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Instant book', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo $r['instant'] ? esc_html__( 'Yes', 'spotwren' ) : esc_html__( 'Host approves', 'spotwren' ); ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Fits up to', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo esc_html( $r['vehicle'] ); ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Access hours', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo esc_html( $r['access'] ); ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Bays', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo (int) $r['capacity']; ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Cancellation', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><?php echo esc_html( $r['policy'] ); ?></td><?php endforeach; ?></tr>
						<tr><th scope="row"><?php esc_html_e( 'Features', 'spotwren' ); ?></th><?php foreach ( $rows as $r ) : ?><td><div class="feats"><?php foreach ( $r['features'] as $ft ) : ?><span class="feat"><?php echo esc_html( $ft ); ?></span><?php endforeach; ?></div></td><?php endforeach; ?></tr>
						<tr><th scope="row"></th><?php foreach ( $rows as $r ) : ?><td><a class="btn btn--primary btn--sm" href="<?php echo esc_url( $r['url'] . '#book' ); ?>"><?php esc_html_e( 'Book', 'spotwren' ); ?></a></td><?php endforeach; ?></tr>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
