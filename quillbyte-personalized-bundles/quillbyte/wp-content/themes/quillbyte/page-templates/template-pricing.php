<?php
/**
 * Template Name: Bundle prices
 *
 * SEO angle: pricing ("how much is a personalised star map", "personalised gift bundle prices").
 *
 * @package Quillbyte
 */

get_header();

$quillbyte_formats = quillbyte_formats();
$quillbyte_from    = quillbyte_format_from_prices();
$quillbyte_rows    = array();
if ( class_exists( 'WooCommerce' ) ) {
	$quillbyte_ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_price', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value_num',
			'order'          => 'ASC',
		)
	);
	foreach ( $quillbyte_ids as $quillbyte_id ) {
		$quillbyte_p = wc_get_product( $quillbyte_id );
		if ( ! $quillbyte_p || ! $quillbyte_p->is_visible() ) {
			continue;
		}
		$quillbyte_m = quillbyte_item_meta( $quillbyte_id );
		$quillbyte_f = isset( $quillbyte_formats[ $quillbyte_m['format'] ] ) ? $quillbyte_m['format'] : 'keepsake';
		$quillbyte_rows[ $quillbyte_f ][] = array( $quillbyte_p, $quillbyte_m );
	}
}
$quillbyte_wrap  = (int) quillbyte_opt( 'wrap_fee' );
$quillbyte_ship  = (int) quillbyte_opt( 'free_ship' );
$quillbyte_voice = (int) quillbyte_opt( 'voice_price' );
$quillbyte_faqs  = array(
	array( __( 'How much does a personalised bundle cost?', 'quillbyte' ), __( 'Digital-only gifts start lowest because nothing is printed or posted. Keepsake bundles add a printed, bound or engraved piece. Heirloom bundles use premium materials and come in a keepsake box. The table on this page lists every bundle, cheapest first.', 'quillbyte' ) ),
	array( __( 'Do proofs cost extra?', 'quillbyte' ), __( 'No. Every keepsake with personal details includes a free proof and as many rounds of changes as you need before it is made.', 'quillbyte' ) ),
	/* translators: %s: amount */
	array( __( 'How much is delivery?', 'quillbyte' ), $quillbyte_ship ? sprintf( __( 'Tracked delivery is a flat rate per order and free over %s. Digital-only orders have no delivery charge.', 'quillbyte' ), quillbyte_money( $quillbyte_ship ) ) : __( 'Tracked delivery is a flat rate per order. Digital-only orders have no delivery charge.', 'quillbyte' ) ),
	array( __( 'Is scheduling the digital half extra?', 'quillbyte' ), __( 'No. Choose "Email it to them on the day" on any bundle with a digital half and we send it at 9am on that date, free.', 'quillbyte' ) ),
	array( __( 'What if something is wrong?', 'quillbyte' ), __( 'If we made the mistake, or it arrives damaged, we remake and resend it free. Send a photo by replying to your order email.', 'quillbyte' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'One price per bundle, with the proof, the digital half and scheduled delivery included. The only extras are gift wrap and delivery.', 'quillbyte' ); ?></p>
		</div>
	</header>

	<ul class="format-grid format-grid--pricing">
		<?php foreach ( $quillbyte_formats as $quillbyte_slug => $quillbyte_fmt ) : ?>
			<li class="format-card format-card--<?php echo esc_attr( $quillbyte_slug ); ?>">
				<h2><?php echo esc_html( $quillbyte_fmt[0] ); ?></h2>
				<p><?php echo esc_html( $quillbyte_fmt[1] ); ?></p>
				<?php if ( null !== $quillbyte_from[ $quillbyte_slug ] ) : ?>
					<?php /* translators: %s: price */ ?>
					<p class="format-card__price"><?php echo esc_html( sprintf( __( 'From %s', 'quillbyte' ), quillbyte_money( $quillbyte_from[ $quillbyte_slug ] ) ) ); ?></p>
				<?php endif; ?>
				<a class="text-link" href="#prices-<?php echo esc_attr( $quillbyte_slug ); ?>"><?php esc_html_e( 'See every price', 'quillbyte' ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php foreach ( $quillbyte_formats as $quillbyte_slug => $quillbyte_fmt ) : ?>
		<?php
		if ( empty( $quillbyte_rows[ $quillbyte_slug ] ) ) {
			continue;
		}
		?>
		<section class="price-section" id="prices-<?php echo esc_attr( $quillbyte_slug ); ?>" aria-labelledby="prices-<?php echo esc_attr( $quillbyte_slug ); ?>-title">
			<h2 id="prices-<?php echo esc_attr( $quillbyte_slug ); ?>-title"><?php echo esc_html( $quillbyte_fmt[0] ); ?></h2>
			<div class="table-scroll">
				<table class="price-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Bundle', 'quillbyte' ); ?></th>
							<th scope="col"><?php esc_html_e( 'You hold', 'quillbyte' ); ?></th>
							<th scope="col"><?php esc_html_e( 'You play', 'quillbyte' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Ready', 'quillbyte' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Price', 'quillbyte' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $quillbyte_rows[ $quillbyte_slug ] as $quillbyte_row ) : ?>
							<?php list( $quillbyte_p, $quillbyte_m ) = $quillbyte_row; ?>
							<tr>
								<th scope="row"><a href="<?php echo esc_url( $quillbyte_p->get_permalink() ); ?>"><?php echo esc_html( $quillbyte_p->get_name() ); ?></a></th>
								<td><?php echo esc_html( $quillbyte_m['hold'] ? $quillbyte_m['hold'] : __( 'Nothing posted', 'quillbyte' ) ); ?></td>
								<td><?php echo esc_html( $quillbyte_m['play'] ? $quillbyte_m['play'] : '' ); ?></td>
								<td><?php echo esc_html( quillbyte_ready_text( $quillbyte_m ) ); ?></td>
								<td class="price-table__price"><?php echo wp_kses_post( $quillbyte_p->get_price_html() ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	<?php endforeach; ?>

	<section class="price-section price-section--split" aria-labelledby="extras-title">
		<div>
			<h2 id="extras-title"><?php esc_html_e( 'Extras and services', 'quillbyte' ); ?></h2>
			<p><?php esc_html_e( 'Everything else is included in the bundle price.', 'quillbyte' ); ?></p>
			<a class="button button--ink" href="<?php echo esc_url( quillbyte_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book the Design Studio', 'quillbyte' ); ?></a>
		</div>
		<dl class="price-list">
			<div><dt><?php esc_html_e( 'Proof and changes', 'quillbyte' ); ?></dt><dd><?php esc_html_e( 'Free', 'quillbyte' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Scheduled digital delivery', 'quillbyte' ); ?></dt><dd><?php esc_html_e( 'Free', 'quillbyte' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Gift wrap with handwritten card', 'quillbyte' ); ?></dt><dd><?php echo esc_html( $quillbyte_wrap ? quillbyte_money( $quillbyte_wrap ) : __( 'Free', 'quillbyte' ) ); ?></dd></div>
			<?php /* translators: %s: amount */ ?>
			<div><dt><?php echo esc_html( $quillbyte_ship ? sprintf( __( 'Tracked delivery (free over %s)', 'quillbyte' ), quillbyte_money( $quillbyte_ship ) ) : __( 'Tracked delivery', 'quillbyte' ) ); ?></dt><dd><?php esc_html_e( 'Flat rate', 'quillbyte' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Design call, 20 minutes', 'quillbyte' ); ?></dt><dd><?php esc_html_e( 'Free', 'quillbyte' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Voice recording session', 'quillbyte' ); ?></dt><dd><?php echo esc_html( $quillbyte_voice ? quillbyte_money( $quillbyte_voice ) : __( 'Free', 'quillbyte' ) ); ?></dd></div>
		</dl>
	</section>

	<?php quillbyte_faq_block( $quillbyte_faqs, __( 'Price questions', 'quillbyte' ) ); ?>
	<?php quillbyte_page_content(); ?>
</div>
<?php
quillbyte_faq_schema( $quillbyte_faqs );
get_footer();
