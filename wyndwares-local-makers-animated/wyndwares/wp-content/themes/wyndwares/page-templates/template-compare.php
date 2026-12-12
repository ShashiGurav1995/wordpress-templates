<?php
/**
 * Template Name: Compare
 *
 * Two jobs: compares buying locally with the alternatives (an evergreen
 * SEO page), and compares up to three listings side by side (?ids=1,2,3,
 * filled in by the compare tray).
 *
 * @package Wyndwares
 */

get_header();

$wynd_core = wyndwares_core();
// phpcs:ignore WordPress.Security.NonceVerification
$wynd_ids = isset( $_GET['ids'] ) ? array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ) ), 0, 3 ) : array();
$wynd_ids = array_values(
	array_filter(
		$wynd_ids,
		static function ( $id ) {
			return 'wynd_listing' === get_post_type( $id ) && 'publish' === get_post_status( $id );
		}
	)
);
$wynd_fee = $wynd_core ? number_format_i18n( (float) wynd_opt( 'fee_percent' ), 0 ) : '6';

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head">
		<div class="wrap">
			<?php wyndwares_breadcrumbs(); ?>
			<h1><?php echo $wynd_ids ? esc_html__( 'Compare listings', 'wyndwares' ) : esc_html( get_the_title() ); ?></h1>
			<?php if ( has_excerpt() && ! $wynd_ids ) : ?>
				<div class="page-head__lead"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
			<?php endif; ?>
		</div>
	</header>

	<div class="wrap">
		<section class="section section--flush" id="listings" aria-labelledby="cmp-title">
			<?php if ( $wynd_ids && $wynd_core ) : ?>
				<h2 id="cmp-title" class="screen-reader-text"><?php esc_html_e( 'Side by side', 'wyndwares' ); ?></h2>
				<div class="table-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Listing comparison', 'wyndwares' ); ?>">
					<table class="cmp cmp--listings">
						<thead>
							<tr>
								<td></td>
								<?php foreach ( $wynd_ids as $wynd_id ) : ?>
									<th scope="col">
										<a href="<?php echo esc_url( get_permalink( $wynd_id ) ); ?>" class="cmp__item">
											<?php echo get_the_post_thumbnail( $wynd_id, 'wyndwares-square', array( 'alt' => '' ) ); ?>
											<span><?php echo esc_html( get_the_title( $wynd_id ) ); ?></span>
										</a>
										<button type="button" class="link-quiet" data-compare-remove="<?php echo esc_attr( $wynd_id ); ?>"><?php esc_html_e( 'Remove', 'wyndwares' ); ?></button>
									</th>
								<?php endforeach; ?>
							</tr>
						</thead>
						<tbody>
							<?php
							$wynd_rows = array(
								__( 'Price', 'wyndwares' )          => static function ( $id, $d ) {
									return esc_html( wynd_price_label( $id ) );
								},
								__( 'Type', 'wyndwares' )           => static function ( $id, $d ) {
									return esc_html( wynd_kinds()[ $d['kind'] ] );
								},
								__( 'Maker', 'wyndwares' )          => static function ( $id, $d ) {
									return $d['maker'] ? '<a href="' . esc_url( get_permalink( $d['maker'] ) ) . '">' . esc_html( get_the_title( $d['maker'] ) ) . '</a>' . ( wynd_is_verified( $d['maker'] ) ? ' <span class="wynd-tag wynd-tag--ok">' . esc_html__( 'Verified', 'wyndwares' ) . '</span>' : '' ) : '';
								},
								__( 'Neighbourhood', 'wyndwares' )  => static function ( $id, $d ) {
									$a = wynd_post_area( $id );
									return $a ? wyndwares_plate( $a->name, get_term_link( $a ) ) : '';
								},
								__( 'Rating', 'wyndwares' )         => static function ( $id, $d ) {
									return $d['reviews'] ? wynd_stars( $d['rating'], $d['reviews'] ) : esc_html__( 'No reviews yet', 'wyndwares' );
								},
								__( 'How you get it', 'wyndwares' ) => static function ( $id, $d ) {
									if ( 'workshop' === $d['kind'] ) {
										return esc_html( $d['venue'] ? $d['venue'] : __( 'At the maker’s workshop', 'wyndwares' ) );
									}
									return esc_html( implode( ', ', array_intersect_key( wynd_fulfilment_short(), array_flip( $d['fulfil'] ) ) ) );
								},
								__( 'Availability', 'wyndwares' )   => static function ( $id, $d ) {
									if ( 'workshop' === $d['kind'] ) {
										return $d['sessions'] ? esc_html( sprintf( /* translators: %s: date */ __( 'Next: %s', 'wyndwares' ), wynd_session_label( $d['sessions'][0]['start'] ) ) ) : esc_html__( 'No dates yet', 'wyndwares' );
									}
									if ( 'custom' === $d['kind'] ) {
										return $d['lead_days'] ? esc_html( sprintf( /* translators: %d: days */ __( 'Made in about %d days', 'wyndwares' ), $d['lead_days'] ) ) : esc_html__( 'Made to order', 'wyndwares' );
									}
									if ( null === $d['stock'] ) {
										return esc_html__( 'In stock', 'wyndwares' );
									}
									return $d['stock'] > 0 ? esc_html( sprintf( /* translators: %d: stock */ __( '%d in stock', 'wyndwares' ), $d['stock'] ) ) : esc_html__( 'Sold out', 'wyndwares' );
								},
								__( 'Materials', 'wyndwares' )      => static function ( $id, $d ) {
									return esc_html( $d['materials'] );
								},
								__( 'Size or length', 'wyndwares' ) => static function ( $id, $d ) {
									return esc_html( $d['duration'] ? wynd_duration_label( $d['duration'] ) : $d['dimensions'] );
								},
							);
							$wynd_data = array();
							foreach ( $wynd_ids as $wynd_id ) {
								$wynd_data[ $wynd_id ] = wynd_listing_data( $wynd_id );
							}
							foreach ( $wynd_rows as $wynd_label => $wynd_fn ) :
								?>
								<tr>
									<th scope="row"><?php echo esc_html( $wynd_label ); ?></th>
									<?php foreach ( $wynd_ids as $wynd_id ) : ?>
										<td><?php echo $wynd_fn( $wynd_id, $wynd_data[ $wynd_id ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
									<?php endforeach; ?>
								</tr>
							<?php endforeach; ?>
							<tr>
								<td></td>
								<?php foreach ( $wynd_ids as $wynd_id ) : ?>
									<td><a class="btn btn--primary btn--small" href="<?php echo esc_url( get_permalink( $wynd_id ) . '#request' ); ?>"><?php echo 'workshop' === $wynd_data[ $wynd_id ]['kind'] ? esc_html__( 'Book', 'wyndwares' ) : esc_html__( 'View and request', 'wyndwares' ); ?></a></td>
								<?php endforeach; ?>
							</tr>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<div class="cmp-empty">
					<h2 id="cmp-title"><?php esc_html_e( 'Compare listings side by side', 'wyndwares' ); ?></h2>
					<p><?php esc_html_e( 'Tap “Compare” on up to three listings and they’ll line up here: price, maker, neighbourhood, rating, delivery and availability.', 'wyndwares' ); ?></p>
					<?php if ( $wynd_core ) : ?><a class="btn btn--ghost" href="<?php echo esc_url( wynd_browse_url() ); ?>"><?php esc_html_e( 'Pick some listings', 'wyndwares' ); ?></a><?php endif; ?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( ! $wynd_ids ) : ?>
			<section class="section section--line" aria-labelledby="ways-title">
				<h2 id="ways-title"><?php esc_html_e( 'Four ways to buy handmade', 'wyndwares' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Each has its place. Here’s how they differ for buyers and for the people who make the work.', 'wyndwares' ); ?></p>
				<div class="table-scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Comparison of ways to buy handmade', 'wyndwares' ); ?>">
					<table class="cmp">
						<thead>
							<tr>
								<td></td>
								<th scope="col" class="cmp__us"><?php bloginfo( 'name' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Global online marketplaces', 'wyndwares' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Craft fairs', 'wyndwares' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Buying through social media', 'wyndwares' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$wynd_yes  = '<span class="yes">' . wyndwares_icon( 'check' ) . esc_html__( 'Yes', 'wyndwares' ) . '</span>';
							$wynd_rows = array(
								array( __( 'Makers are local to you', 'wyndwares' ), $wynd_yes . esc_html__( 'Every one', 'wyndwares' ), esc_html__( 'Rarely; filtering by town is hard', 'wyndwares' ), $wynd_yes, esc_html__( 'Sometimes', 'wyndwares' ) ),
								array( __( 'Seller checked by a person', 'wyndwares' ), $wynd_yes . esc_html__( 'Before the shop opens', 'wyndwares' ), esc_html__( 'Mostly automated', 'wyndwares' ), esc_html__( 'By the organiser', 'wyndwares' ), esc_html__( 'No', 'wyndwares' ) ),
								array( __( 'Resold or mass-made goods', 'wyndwares' ), esc_html__( 'Not allowed', 'wyndwares' ), esc_html__( 'Common', 'wyndwares' ), esc_html__( 'Depends on the fair', 'wyndwares' ), esc_html__( 'Hard to tell', 'wyndwares' ) ),
								array( __( 'Collect from the maker', 'wyndwares' ), $wynd_yes, esc_html__( 'Usually posted', 'wyndwares' ), esc_html__( 'Take it home on the day', 'wyndwares' ), esc_html__( 'By arrangement', 'wyndwares' ) ),
								array( __( 'Book a workshop', 'wyndwares' ), $wynd_yes . esc_html__( 'With seat limits', 'wyndwares' ), esc_html__( 'Not usually', 'wyndwares' ), esc_html__( 'Occasional demos', 'wyndwares' ), esc_html__( 'By message', 'wyndwares' ) ),
								array( __( 'Reviews tied to real orders', 'wyndwares' ), $wynd_yes, esc_html__( 'Mostly', 'wyndwares' ), esc_html__( 'No reviews', 'wyndwares' ), esc_html__( 'Comments only', 'wyndwares' ) ),
								array( __( 'When you can buy', 'wyndwares' ), esc_html__( 'All year', 'wyndwares' ), esc_html__( 'All year', 'wyndwares' ), esc_html__( 'A few weekends a year', 'wyndwares' ), esc_html__( 'Whenever they post', 'wyndwares' ) ),
								/* translators: %s: percent */
								array( __( 'What it costs the maker', 'wyndwares' ), esc_html( sprintf( __( '%s%% per completed order, no listing fees', 'wyndwares' ), $wynd_fee ) ), esc_html__( 'Listing, transaction and payment fees, plus ads', 'wyndwares' ), esc_html__( 'Pitch fee, paid whether they sell or not', 'wyndwares' ), esc_html__( 'Free, but no order tracking', 'wyndwares' ) ),
							);
							foreach ( $wynd_rows as $wynd_r ) :
								?>
								<tr>
									<th scope="row"><?php echo esc_html( $wynd_r[0] ); ?></th>
									<td class="cmp__us"><?php echo $wynd_r[1]; // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
									<td><?php echo $wynd_r[2]; // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
									<td><?php echo $wynd_r[3]; // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
									<td><?php echo $wynd_r[4]; // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</section>

			<section class="section section--line benefits" aria-label="<?php esc_attr_e( 'When to choose what', 'wyndwares' ); ?>">
				<div class="benefit">
					<h3><?php esc_html_e( 'Choose a local marketplace when…', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'You want to meet the maker, skip the courier, commission something specific, or learn the craft yourself.', 'wyndwares' ); ?></p>
				</div>
				<div class="benefit">
					<h3><?php esc_html_e( 'A global marketplace makes sense when…', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'You need a very specific item that nobody nearby makes, and you’re happy to wait for the post.', 'wyndwares' ); ?></p>
				</div>
				<div class="benefit">
					<h3><?php esc_html_e( 'Go to a craft fair when…', 'wyndwares' ); ?></h3>
					<p><?php esc_html_e( 'You want a day out and to see lots of work in person. Many of our makers have stalls; check their shop pages.', 'wyndwares' ); ?></p>
				</div>
			</section>

			<?php if ( get_the_content() ) : ?>
				<div class="prose section section--flush"><?php the_content(); ?></div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
