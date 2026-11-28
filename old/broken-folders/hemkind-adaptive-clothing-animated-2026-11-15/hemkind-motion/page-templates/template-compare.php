<?php
/**
 * Template Name: Compare adaptive clothing
 * Description: SEO comparison page — side-by-side product comparison (?compare=1,2,3) plus closure and adaptive-vs-standard guides.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// phpcs:ignore WordPress.Security.NonceVerification
$hemkind_ids      = isset( $_GET['compare'] ) ? array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['compare'] ) ) ) ) ) ), 0, 4 ) : array();
$hemkind_products = array();
if ( $hemkind_ids && function_exists( 'wc_get_product' ) ) {
	foreach ( $hemkind_ids as $hemkind_id ) {
		$hemkind_p = wc_get_product( $hemkind_id );
		if ( $hemkind_p && 'publish' === $hemkind_p->get_status() ) {
			$hemkind_products[] = $hemkind_p;
		}
	}
}

hemkind_page_hero(
	array(
		'eyebrow' => __( 'Side-by-side', 'hemkind' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Compare adaptive clothing by closure, seated fit, dressing ease, sensory comfort and price — or use our guides to see how magnetic, hook-and-loop and zip fastenings differ.', 'hemkind' ),
		'tone'    => 'lilac',
		'actions' => array(
			array( '#closures', __( 'Closure guide', 'hemkind' ), 'button--dark' ),
			array( hemkind_shop_url(), __( 'Pick products to compare', 'hemkind' ) ),
		),
		'art'     => hemkind_illustration( 'dress', 1 ),
	)
);

/**
 * Terms list helper.
 *
 * @param int    $id  Product ID.
 * @param string $tax Taxonomy.
 * @return string
 */
$hemkind_terms = function ( $id, $tax ) {
	if ( ! taxonomy_exists( $tax ) ) {
		return '—';
	}
	$terms = get_the_terms( $id, $tax );
	return ( $terms && ! is_wp_error( $terms ) ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '—';
};
$hemkind_yes = function ( $value ) {
	return $value ? hemkind_icon( 'check', 'icon icon--yes' ) . '<span>' . esc_html__( 'Yes', 'hemkind' ) . '</span>' : '<span class="muted">' . esc_html__( 'No', 'hemkind' ) . '</span>';
};
?>

<section class="section" id="products">
	<div class="wrap">
		<?php if ( $hemkind_products ) : ?>
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Your comparison', 'hemkind' ); ?></span>
					<h2 class="section-title"><?php esc_html_e( 'Compare products', 'hemkind' ); ?></h2>
				</div>
				<button type="button" class="text-link" data-compare-clear><?php esc_html_e( 'Clear comparison', 'hemkind' ); ?></button>
			</div>
			<div class="table-wrap table-wrap--compare">
				<table class="hk-table compare-table">
					<caption class="screen-reader-text"><?php esc_html_e( 'Product comparison', 'hemkind' ); ?></caption>
					<thead>
						<tr>
							<td></td>
							<?php foreach ( $hemkind_products as $hemkind_p ) : ?>
								<th scope="col">
									<a class="compare-product" href="<?php echo esc_url( $hemkind_p->get_permalink() ); ?>">
										<span class="compare-img"><?php echo $hemkind_p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore ?></span>
										<span><?php echo esc_html( $hemkind_p->get_name() ); ?></span>
									</a>
								</th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php
						$hemkind_rows = array(
							__( 'Price', 'hemkind' )             => function ( $p ) {
								return wp_kses_post( $p->get_price_html() );
							},
							__( 'Rating', 'hemkind' )            => function ( $p ) {
								return $p->get_review_count() ? hemkind_stars( $p->get_average_rating(), $p->get_review_count() ) : '<span class="muted">' . esc_html__( 'No reviews yet', 'hemkind' ) . '</span>';
							},
							__( 'Closures & features', 'hemkind' ) => function ( $p ) use ( $hemkind_terms ) {
								return esc_html( $hemkind_terms( $p->get_id(), 'hk_feature' ) );
							},
							__( 'Designed for', 'hemkind' )      => function ( $p ) use ( $hemkind_terms ) {
								return esc_html( $hemkind_terms( $p->get_id(), 'hk_need' ) );
							},
						);
						if ( function_exists( 'hemkind_core_get_details' ) ) {
							$hemkind_rows[ __( 'Dressing ease', 'hemkind' ) ]   = function ( $p ) {
								$d = hemkind_core_get_details( $p->get_id() );
								/* translators: %d: score */
								return $d['ease'] ? '<span class="ease-inline"><b>' . esc_html( sprintf( __( '%d/5', 'hemkind' ), $d['ease'] ) ) . '</b></span>' : '—';
							};
							$hemkind_rows[ __( 'Cut for seated wear', 'hemkind' ) ] = function ( $p ) use ( $hemkind_yes ) {
								$d = hemkind_core_get_details( $p->get_id() );
								return $hemkind_yes( $d['seated'] );
							};
							$hemkind_rows[ __( 'One-handed fastening', 'hemkind' ) ] = function ( $p ) use ( $hemkind_yes ) {
								$d = hemkind_core_get_details( $p->get_id() );
								return $hemkind_yes( $d['one_hand'] );
							};
							$hemkind_rows[ __( 'Sensory notes', 'hemkind' ) ] = function ( $p ) {
								$d = hemkind_core_get_details( $p->get_id() );
								return $d['sensory'] ? esc_html( $d['sensory'] ) : '—';
							};
							$hemkind_rows[ __( 'Care', 'hemkind' ) ] = function ( $p ) {
								$d = hemkind_core_get_details( $p->get_id() );
								return $d['care'] ? esc_html( $d['care'] ) : '—';
							};
						}
						$hemkind_rows[ __( 'Availability', 'hemkind' ) ] = function ( $p ) {
							return $p->is_in_stock() ? esc_html__( 'In stock', 'hemkind' ) : '<span class="muted">' . esc_html__( 'Out of stock', 'hemkind' ) . '</span>';
						};
						foreach ( $hemkind_rows as $hemkind_label => $hemkind_cb ) :
							?>
							<tr>
								<th scope="row"><?php echo esc_html( $hemkind_label ); ?></th>
								<?php foreach ( $hemkind_products as $hemkind_p ) : ?>
									<td><?php echo $hemkind_cb( $hemkind_p ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in callbacks. ?></td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
						<tr>
							<td></td>
							<?php foreach ( $hemkind_products as $hemkind_p ) : ?>
								<td><a class="button button--small button--dark" href="<?php echo esc_url( $hemkind_p->get_permalink() ); ?>"><?php esc_html_e( 'View product', 'hemkind' ); ?></a></td>
							<?php endforeach; ?>
						</tr>
					</tbody>
				</table>
			</div>
		<?php else : ?>
			<div class="compare-empty">
				<div class="compare-empty-icon"><?php echo hemkind_icon( 'compare', 'icon icon--xl' ); // phpcs:ignore ?></div>
				<div>
					<h2><?php esc_html_e( 'Compare up to four products', 'hemkind' ); ?></h2>
					<p><?php esc_html_e( 'Tap “Compare” on any product in the shop. Your picks collect in a tray at the bottom of the screen — open it to see closures, seated fit, dressing ease and price side by side.', 'hemkind' ); ?></p>
					<a class="button button--dark" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'hemkind' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--cream" id="closures">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Closure guide', 'hemkind' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Magnetic vs hook & loop vs zips vs pull-on', 'hemkind' ); ?></h2>
			</div>
			<p class="section-intro"><?php esc_html_e( 'There’s no single best fastening. Use this to match a closure to your hands, routine and laundry habits.', 'hemkind' ); ?></p>
		</div>
		<div class="table-wrap">
			<table class="hk-table hk-table--guide">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Closure', 'hemkind' ); ?></th>
						<th scope="col"><?php esc_html_e( 'One-hand use', 'hemkind' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Grip needed', 'hemkind' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Adjustable', 'hemkind' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Laundry', 'hemkind' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Best for', 'hemkind' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr><th scope="row"><?php esc_html_e( 'Magnetic', 'hemkind' ); ?></th><td><span class="dots" style="--v:5"><?php esc_html_e( 'Excellent', 'hemkind' ); ?></span></td><td><?php esc_html_e( 'Very low', 'hemkind' ); ?></td><td><?php esc_html_e( 'No', 'hemkind' ); ?></td><td><?php esc_html_e( 'Machine wash; keep away from pacemaker sites', 'hemkind' ); ?></td><td><?php esc_html_e( 'Arthritis, tremor, stroke, limited grip', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Hook & loop', 'hemkind' ); ?></th><td><span class="dots" style="--v:4"><?php esc_html_e( 'Very good', 'hemkind' ); ?></span></td><td><?php esc_html_e( 'Low', 'hemkind' ); ?></td><td><?php esc_html_e( 'Yes', 'hemkind' ); ?></td><td><?php esc_html_e( 'Close before washing to avoid snagging', 'hemkind' ); ?></td><td><?php esc_html_e( 'Swelling, shoes, orthotics', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Side & long zips', 'hemkind' ); ?></th><td><span class="dots" style="--v:3"><?php esc_html_e( 'Good with pull loops', 'hemkind' ); ?></span></td><td><?php esc_html_e( 'Medium', 'hemkind' ); ?></td><td><?php esc_html_e( 'Partly', 'hemkind' ); ?></td><td><?php esc_html_e( 'Very durable', 'hemkind' ); ?></td><td><?php esc_html_e( 'Wheelchair users, casts, assisted dressing', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Snaps', 'hemkind' ); ?></th><td><span class="dots" style="--v:2"><?php esc_html_e( 'Fair', 'hemkind' ); ?></span></td><td><?php esc_html_e( 'Medium–high', 'hemkind' ); ?></td><td><?php esc_html_e( 'No', 'hemkind' ); ?></td><td><?php esc_html_e( 'Durable', 'hemkind' ); ?></td><td><?php esc_html_e( 'Carers dressing someone else', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Pull-on / elastic', 'hemkind' ); ?></th><td><span class="dots" style="--v:4"><?php esc_html_e( 'Very good', 'hemkind' ); ?></span></td><td><?php esc_html_e( 'None', 'hemkind' ); ?></td><td><?php esc_html_e( 'Stretches', 'hemkind' ); ?></td><td><?php esc_html_e( 'Easy care', 'hemkind' ); ?></td><td><?php esc_html_e( 'Sensory needs, independence, speed', 'hemkind' ); ?></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Why adaptive?', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Adaptive clothing vs standard clothing', 'hemkind' ); ?></h2>
		</div>
		<div class="table-wrap">
			<table class="hk-table hk-table--versus">
				<thead><tr><th scope="col"><?php esc_html_e( 'Detail', 'hemkind' ); ?></th><th scope="col" class="us"><?php esc_html_e( 'Hemkind adaptive', 'hemkind' ); ?></th><th scope="col"><?php esc_html_e( 'Typical standard clothing', 'hemkind' ); ?></th></tr></thead>
				<tbody>
					<tr><th scope="row"><?php esc_html_e( 'Fastenings', 'hemkind' ); ?></th><td><?php esc_html_e( 'Magnets, hook & loop, long zips with pull loops', 'hemkind' ); ?></td><td><?php esc_html_e( 'Small buttons, fiddly hooks', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Seated fit', 'hemkind' ); ?></th><td><?php esc_html_e( 'Higher back rise, no back pockets or rivets', 'hemkind' ); ?></td><td><?php esc_html_e( 'Cut for standing only', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Comfort', 'hemkind' ); ?></th><td><?php esc_html_e( 'Printed labels, flat seams, soft linings', 'hemkind' ); ?></td><td><?php esc_html_e( 'Scratchy tags and raised seams', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Access', 'hemkind' ); ?></th><td><?php esc_html_e( 'Openings for ports, drains, casts and ostomy', 'hemkind' ); ?></td><td><?php esc_html_e( 'None', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Sizing info', 'hemkind' ); ?></th><td><?php esc_html_e( 'Seated and standing measurements, free fit calls', 'hemkind' ); ?></td><td><?php esc_html_e( 'Standing measurements only', 'hemkind' ); ?></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Look', 'hemkind' ); ?></th><td><?php esc_html_e( 'Adaptations hidden inside everyday styles', 'hemkind' ); ?></td><td><?php esc_html_e( '—', 'hemkind' ); ?></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?php hemkind_editor_content(); ?>

<section class="section section--cream">
	<div class="wrap narrow">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Questions', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Comparison FAQs', 'hemkind' ); ?></h2>
		</div>
		<?php
		hemkind_faq(
			array(
				array( __( 'Are magnetic closures safe with a pacemaker?', 'hemkind' ), __( 'Our magnets are small, but medical-device makers generally advise keeping magnets several inches from implanted devices. Check with your clinician, and choose hook-and-loop or zip styles if you’re unsure.', 'hemkind' ) ),
				array( __( 'Which closure is easiest with arthritis?', 'hemkind' ), __( 'Magnetic closures need the least grip and line themselves up. Hook-and-loop is a close second and adjusts for swelling.', 'hemkind' ) ),
				array( __( 'What makes trousers wheelchair-friendly?', 'hemkind' ), __( 'A higher back rise, a lower front rise, no back pockets or rivets to press on skin, and side zips that make dressing while seated easier.', 'hemkind' ) ),
				array( __( 'Do magnets come undone during the day?', 'hemkind' ), __( 'They’re strong enough for everyday wear and release with a firm pull. For very active days, hook-and-loop gives a more secure hold.', 'hemkind' ) ),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
