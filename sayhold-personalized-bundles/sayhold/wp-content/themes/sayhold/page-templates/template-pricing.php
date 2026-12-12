<?php
/**
 * Template Name: Pricing
 *
 * @package Sayhold
 */

get_header();

$sh_core  = function_exists( 'sayhold_setting' );
$sh_money = function ( $n ) {
	return function_exists( 'sayhold_money' ) ? sayhold_money( $n ) : '$' . number_format_i18n( (float) $n, 2 );
};
$sh_set   = function ( $k, $d ) use ( $sh_core ) {
	return $sh_core ? sayhold_setting( $k ) : $d;
};
$sh_tiers = function_exists( 'sayhold_volume_tiers' ) ? sayhold_volume_tiers() : array();
$sh_items = array();
if ( class_exists( 'WooCommerce' ) ) {
	foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 40, 'orderby' => 'title', 'order' => 'ASC' ) ) as $sh_p ) {
		$sh_items[] = array(
			'id'    => $sh_p->get_id(),
			'name'  => $sh_p->get_name(),
			'price' => (float) wc_get_price_to_display( $sh_p ),
		);
	}
}
$sh_addons = array(
	array( 'wrap', __( 'Gift wrap and handwritten card', 'sayhold' ), (float) $sh_set( 'wrap_price', 6 ), __( 'Recycled kraft, cotton ribbon and a card in our handwriting.', 'sayhold' ) ),
	/* translators: %d: days. */
	array( 'rush', __( 'Rush making', 'sayhold' ), (float) $sh_set( 'rush_price', 12 ), sprintf( __( 'The studio moves your piece up the queue: about %d business days sooner.', 'sayhold' ), (int) $sh_set( 'rush_days', 3 ) ) ),
	/* translators: %s: amount. */
	array( 'session', __( 'Studio recording session', 'sayhold' ), (float) $sh_set( 'session_price', 15 ), sprintf( __( 'A guided video call to record your message. Free with pieces over %s.', 'sayhold' ), $sh_money( $sh_set( 'session_free_over', 80 ) ) ) ),
);
$sh_free = (float) $sh_set( 'free_ship_over', 75 );
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede(), __( 'One price, no subscription', 'sayhold' ) );
		?>
		<section class="sh-section sh-section--tight">
			<div class="sh-wrap sh-pricing">
				<div class="sh-pricing__included">
					<h2 class="sh-h2"><?php esc_html_e( 'Included with every piece', 'sayhold' ); ?></h2>
					<ul class="sh-ticks sh-ticks--lg">
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'The piece, made by a named studio', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'Engraving, up to the lines shown on the product', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'A free proof, and free revisions until you approve', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'NFC tap tag and a printed code', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'A Say page hosted for life, re-recordable any time', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'Timed reveal and an email to the recipient when it opens', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'A free replacement tag if one ever fails', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 18 ); ?><?php esc_html_e( 'Free voice note coaching call', 'sayhold' ); ?></li>
					</ul>
					<?php if ( $sh_items ) : ?>
						<?php $sh_prices = wp_list_pluck( $sh_items, 'price' ); ?>
						<p class="sh-hint">
							<?php
							/* translators: 1: lowest price, 2: highest price. */
							echo esc_html( sprintf( __( 'Pieces run from %1$s to %2$s. Some finishes cost a little more; the product page shows the difference before you add to bag.', 'sayhold' ), $sh_money( min( $sh_prices ) ), $sh_money( max( $sh_prices ) ) ) );
							?>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $sh_items ) : ?>
				<form class="sh-estimator" data-sh-estimator onsubmit="return false" aria-labelledby="sh-est-title">
					<h2 id="sh-est-title" class="sh-h3"><?php esc_html_e( 'Price calculator', 'sayhold' ); ?></h2>
					<div class="sh-field">
						<label class="sh-field__label" for="sh-est-piece"><?php esc_html_e( 'Piece', 'sayhold' ); ?></label>
						<select id="sh-est-piece" data-sh-est-piece>
							<?php foreach ( $sh_items as $sh_i ) : ?>
								<option value="<?php echo esc_attr( $sh_i['price'] ); ?>" data-url="<?php echo esc_url( get_permalink( $sh_i['id'] ) ); ?>"><?php echo esc_html( $sh_i['name'] . ' — ' . $sh_money( $sh_i['price'] ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="sh-field">
						<label class="sh-field__label" for="sh-est-qty"><?php esc_html_e( 'How many', 'sayhold' ); ?></label>
						<input id="sh-est-qty" type="number" min="1" max="200" value="1" data-sh-est-qty>
					</div>
					<?php foreach ( $sh_addons as $sh_a ) : ?>
						<label class="sh-extra"><input type="checkbox" value="<?php echo esc_attr( $sh_a[2] ); ?>" data-sh-est-addon="<?php echo esc_attr( $sh_a[0] ); ?>" <?php echo 'session' === $sh_a[0] ? 'data-free-over="' . esc_attr( $sh_set( 'session_free_over', 80 ) ) . '"' : ''; ?>><span><strong><?php echo esc_html( $sh_a[1] ); ?></strong> <em>+<?php echo esc_html( $sh_money( $sh_a[2] ) ); ?></em></span></label>
					<?php endforeach; ?>
					<dl class="sh-estimator__out" aria-live="polite"
						data-free-ship="<?php echo esc_attr( $sh_free ); ?>"
						data-ship="6.95"
						data-tiers="<?php echo esc_attr( wp_json_encode( $sh_tiers ) ); ?>">
						<div><dt><?php esc_html_e( 'Pieces and extras', 'sayhold' ); ?></dt><dd data-sh-est="sub">—</dd></div>
						<div><dt><?php esc_html_e( 'Team & wedding pricing', 'sayhold' ); ?></dt><dd data-sh-est="disc">—</dd></div>
						<div><dt><?php esc_html_e( 'Standard US shipping', 'sayhold' ); ?></dt><dd data-sh-est="ship">—</dd></div>
						<div class="is-total"><dt><?php esc_html_e( 'Estimated total', 'sayhold' ); ?></dt><dd data-sh-est="total">—</dd></div>
					</dl>
					<a class="sh-btn" href="<?php echo esc_url( get_permalink( $sh_items[0]['id'] ) ); ?>" data-sh-est-go><?php esc_html_e( 'Personalise this piece', 'sayhold' ); ?></a>
					<p class="sh-hint"><?php esc_html_e( 'An estimate before tax. Coupons and finish upgrades are applied in the bag.', 'sayhold' ); ?></p>
				</form>
				<?php endif; ?>
			</div>
		</section>

		<section class="sh-section sh-section--bone">
			<div class="sh-wrap sh-pricegrid">
				<div class="sh-panel">
					<h2 class="sh-h3"><?php esc_html_e( 'Extras', 'sayhold' ); ?></h2>
					<table class="sh-table">
						<tbody>
							<?php foreach ( $sh_addons as $sh_a ) : ?>
								<tr><th scope="row"><?php echo esc_html( $sh_a[1] ); ?><small><?php echo esc_html( $sh_a[3] ); ?></small></th><td><?php echo esc_html( $sh_money( $sh_a[2] ) ); ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<div class="sh-panel">
					<h2 class="sh-h3"><?php esc_html_e( 'Shipping', 'sayhold' ); ?></h2>
					<table class="sh-table">
						<tbody>
							<tr><th scope="row"><?php esc_html_e( 'US standard (3–5 days)', 'sayhold' ); ?></th><td><?php echo esc_html( $sh_money( 6.95 ) ); ?></td></tr>
							<tr><th scope="row">
							<?php
							/* translators: %s: amount. */
							echo esc_html( sprintf( __( 'US standard, orders over %s', 'sayhold' ), $sh_money( $sh_free ) ) );
							?>
							</th><td><?php esc_html_e( 'Free', 'sayhold' ); ?></td></tr>
							<tr><th scope="row"><?php esc_html_e( 'US express (1–2 days)', 'sayhold' ); ?></th><td><?php echo esc_html( $sh_money( 14.95 ) ); ?></td></tr>
							<tr><th scope="row"><?php esc_html_e( 'International tracked', 'sayhold' ); ?></th><td><?php echo esc_html( $sh_money( 18 ) ); ?></td></tr>
						</tbody>
					</table>
				</div>
				<?php if ( $sh_tiers ) : ?>
				<div class="sh-panel">
					<h2 class="sh-h3"><?php esc_html_e( 'Team & wedding pricing', 'sayhold' ); ?></h2>
					<table class="sh-table">
						<tbody>
							<?php foreach ( $sh_tiers as $sh_t ) : ?>
								<tr><th scope="row">
								<?php
								/* translators: %d: quantity. */
								echo esc_html( sprintf( __( '%d or more personalised pieces', 'sayhold' ), $sh_t[0] ) );
								?>
								</th><td>
								<?php
								/* translators: %s: percent. */
								echo esc_html( sprintf( __( '%s%% off', 'sayhold' ), number_format_i18n( $sh_t[1] ) ) );
								?>
								</td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p class="sh-hint"><?php esc_html_e( 'Applied automatically in the bag. Each piece can have its own engraving and Say page.', 'sayhold' ); ?></p>
				</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="sh-section">
			<div class="sh-wrap sh-wrap--mid">
				<h2 class="sh-h2"><?php esc_html_e( 'Pricing questions', 'sayhold' ); ?></h2>
				<div class="sh-faq">
					<?php foreach ( sayhold_pricing_faq() as $sh_q ) : ?>
						<details class="sh-faq__item">
							<summary><?php echo esc_html( $sh_q[0] ); ?><?php sayhold_the_icon( 'chevron', 18 ); ?></summary>
							<p><?php echo esc_html( $sh_q[1] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
