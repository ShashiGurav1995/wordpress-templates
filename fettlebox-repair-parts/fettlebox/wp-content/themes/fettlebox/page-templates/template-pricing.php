<?php
/**
 * Template Name: Pricing & repair-or-replace calculator
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fb_faqs = array(
	array( __( 'Why are OEM parts more expensive?', 'fettlebox' ), __( 'Genuine OEM parts come through the appliance maker\'s supply chain. Fit-tested compatible parts are made to the same dimensions by independent factories and usually cost less, often with a longer warranty.', 'fettlebox' ) ),
	array( __( 'Do you match prices?', 'fettlebox' ), __( 'If you find the same part number in stock for less at another retailer within 14 days of ordering, tell us and we refund the difference. Template copy: replace with your real policy.', 'fettlebox' ) ),
	array( __( 'How much does shipping cost?', 'fettlebox' ), __( 'Standard shipping is a flat rate and free over the threshold shown at the top of every page. Orders placed before the daily cut-off ship the same working day.', 'fettlebox' ) ),
);
add_action(
	'wp_head',
	function () use ( $fb_faqs ) {
		fettlebox_faq_schema( $fb_faqs );
	},
	30
);

/**
 * Price range and typical fix time per appliance category.
 *
 * @return array
 */
if ( ! function_exists( 'fettlebox_pricing_rows' ) ) :
function fettlebox_pricing_rows() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$rows = array();
	foreach ( fettlebox_appliances() as $term ) {
		$ids = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => 200,
				'category' => array( $term->slug ),
				'return'   => 'ids',
			)
		);
		if ( ! $ids ) {
			continue;
		}
		$prices  = array();
		$minutes = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && '' !== $p->get_price() ) {
				$prices[] = (float) $p->get_price();
			}
			$m = (int) get_post_meta( $id, '_fb_minutes', true );
			if ( $m > 0 ) {
				$minutes[] = $m;
			}
		}
		if ( ! $prices ) {
			continue;
		}
		$rows[] = array(
			'term'    => $term,
			'min'     => min( $prices ),
			'max'     => max( $prices ),
			'minutes' => $minutes ? (int) round( array_sum( $minutes ) / count( $minutes ) ) : 0,
			'count'   => count( $ids ),
		);
	}
	return $rows;
}
endif;

get_header();
$fb_rows = fettlebox_pricing_rows();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'What a DIY repair usually costs, and whether it is worth doing.', 'fettlebox' ) ); ?></p>
		</div>
	</header>

	<?php if ( $fb_rows ) : ?>
		<section class="wrap" style="padding-bottom:56px">
			<div class="section__head">
				<h2><?php esc_html_e( 'Typical part prices', 'fettlebox' ); ?></h2>
				<p><?php esc_html_e( 'Live from our catalogue. Most repairs need one part.', 'fettlebox' ); ?></p>
			</div>
			<div class="price-table-wrap">
				<table class="price-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Appliance', 'fettlebox' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Part prices', 'fettlebox' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Typical fix time', 'fettlebox' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Parts in stock', 'fettlebox' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $fb_rows as $fb_r ) : ?>
							<tr>
								<td><a href="<?php echo esc_url( get_term_link( $fb_r['term'] ) ); ?>"><?php fettlebox_the_icon( fettlebox_appliance_icon( $fb_r['term'] ) ); ?><?php echo esc_html( $fb_r['term']->name ); ?></a></td>
								<td><?php echo wp_kses_post( $fb_r['min'] === $fb_r['max'] ? wc_price( $fb_r['min'] ) : wc_price( $fb_r['min'] ) . ' – ' . wc_price( $fb_r['max'] ) ); ?></td>
								<td><?php echo esc_html( $fb_r['minutes'] ? fettlebox_minutes( $fb_r['minutes'] ) : '—' ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $fb_r['count'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	<?php endif; ?>

	<section class="section section--blue">
		<div class="wrap">
			<div class="promise-grid">
				<div class="card">
					<?php fettlebox_the_icon( 'shield' ); ?>
					<h3><?php esc_html_e( 'Fit guarantee', 'fettlebox' ); ?></h3>
					<p class="mb-0"><?php esc_html_e( 'Matched to your model and it does not fit? We pay the return and send the right part free.', 'fettlebox' ); ?></p>
				</div>
				<div class="card">
					<?php fettlebox_the_icon( 'tag' ); ?>
					<h3><?php esc_html_e( 'Fair prices, shown upfront', 'fettlebox' ); ?></h3>
					<?php /* translators: %s: amount */ ?>
					<p class="mb-0"><?php echo esc_html( sprintf( __( 'No booking fees on parts. Free standard shipping over %s.', 'fettlebox' ), function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( fettlebox_opt( 'free_ship' ), array( 'decimals' => 0 ) ) ) : fettlebox_opt( 'free_ship' ) ) ); ?></p>
				</div>
				<div class="card">
					<?php fettlebox_the_icon( 'return' ); ?>
					<h3><?php esc_html_e( '365-day returns', 'fettlebox' ); ?></h3>
					<p class="mb-0"><?php esc_html_e( 'Unused parts in their original packaging, for any reason, for a full year.', 'fettlebox' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="section" id="calculator">
		<div class="wrap">
			<div class="section__head">
				<h2><?php esc_html_e( 'Repair or replace?', 'fettlebox' ); ?></h2>
				<p><?php esc_html_e( 'A rule of thumb: replace when the repair costs more than half of what the machine has left in it.', 'fettlebox' ); ?></p>
			</div>
			<div class="calc" data-calc>
				<form class="calc__form" onsubmit="return false">
					<div>
						<label for="calc-type"><?php esc_html_e( 'Appliance', 'fettlebox' ); ?></label>
						<select id="calc-type" data-calc-type>
							<option value="11" data-kg="68"><?php esc_html_e( 'Washing machine', 'fettlebox' ); ?></option>
							<option value="13" data-kg="40"><?php esc_html_e( 'Tumble dryer', 'fettlebox' ); ?></option>
							<option value="10" data-kg="45"><?php esc_html_e( 'Dishwasher', 'fettlebox' ); ?></option>
							<option value="14" data-kg="85"><?php esc_html_e( 'Fridge freezer', 'fettlebox' ); ?></option>
							<option value="15" data-kg="55"><?php esc_html_e( 'Oven or range', 'fettlebox' ); ?></option>
							<option value="8" data-kg="7"><?php esc_html_e( 'Vacuum cleaner', 'fettlebox' ); ?></option>
						</select>
					</div>
					<div class="fb-row">
						<div>
							<label for="calc-age"><?php esc_html_e( 'Age (years)', 'fettlebox' ); ?></label>
							<input id="calc-age" type="number" min="0" max="40" step="1" value="6" inputmode="numeric" data-calc-age>
						</div>
						<div>
							<label for="calc-life"><?php esc_html_e( 'Expected lifespan (years)', 'fettlebox' ); ?></label>
							<input id="calc-life" type="number" min="1" max="40" step="1" value="11" inputmode="numeric" data-calc-life>
						</div>
					</div>
					<div class="fb-row">
						<div>
							<label for="calc-new"><?php esc_html_e( 'Price of a new one', 'fettlebox' ); ?></label>
							<div class="with-prefix"><span data-currency>$</span><input id="calc-new" type="number" min="0" step="10" value="650" inputmode="decimal" data-calc-new></div>
						</div>
						<div>
							<label for="calc-repair"><?php esc_html_e( 'Repair cost (part plus any call)', 'fettlebox' ); ?></label>
							<div class="with-prefix"><span data-currency>$</span><input id="calc-repair" type="number" min="0" step="1" value="45" inputmode="decimal" data-calc-repair></div>
						</div>
					</div>
				</form>
				<div class="calc__out" aria-live="polite">
					<p class="calc__verdict" data-calc-verdict><?php esc_html_e( 'Repair it', 'fettlebox' ); ?></p>
					<ul class="calc__nums">
						<li><span><?php esc_html_e( 'Years left after the repair', 'fettlebox' ); ?></span><strong data-calc-years>5</strong></li>
						<li><span><?php esc_html_e( 'Value left in the machine', 'fettlebox' ); ?></span><strong data-calc-value>—</strong></li>
						<li><span><?php esc_html_e( 'Repair cost per extra year', 'fettlebox' ); ?></span><strong data-calc-peryear>—</strong></li>
						<li><span><?php esc_html_e( 'Kept out of landfill', 'fettlebox' ); ?></span><strong data-calc-kg>—</strong></li>
					</ul>
					<p class="mb-0 muted" data-calc-why></p>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--blue">
		<div class="wrap wrap--narrow">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-bottom:40px"><?php the_content(); ?></div>
			<?php endif; ?>
			<h2><?php esc_html_e( 'Questions about pricing', 'fettlebox' ); ?></h2>
			<div class="faq">
				<?php foreach ( $fb_faqs as $fb_f ) : ?>
					<details><summary><?php echo esc_html( $fb_f[0] ); ?></summary><div><?php echo esc_html( $fb_f[1] ); ?></div></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
