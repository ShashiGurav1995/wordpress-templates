<?php
/**
 * Template Name: Compare
 *
 * @package Pairloom
 */

get_header();

$pl_rows = array(
	array( __( 'Something to hold', 'pairloom' ), 'yes', 'yes', 'no', 'yes' ),
	array( __( 'A voice, video or story that plays', 'pairloom' ), 'yes', 'no', 'no', 'maybe' ),
	array( __( 'Personalised with names, dates, words', 'pairloom' ), 'yes', 'yes', 'no', 'yes' ),
	array( __( 'Proof approved before it is made', 'pairloom' ), 'yes', 'maybe', 'no', 'no' ),
	array( __( 'Arrives on the day, even if the parcel is late', 'pairloom' ), 'yes', 'no', 'yes', 'no' ),
	array( __( 'Takes under 10 minutes of your time', 'pairloom' ), 'yes', 'yes', 'yes', 'no' ),
	array( __( 'Files yours to keep for good', 'pairloom' ), 'yes', 'no', 'no', 'maybe' ),
);
$pl_label = array(
	'yes'   => __( 'Yes', 'pairloom' ),
	'maybe' => __( 'Sometimes', 'pairloom' ),
	'no'    => __( 'No', 'pairloom' ),
);
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page-head', null, array( 'eyebrow' => __( 'Compare', 'pairloom' ) ) );
		?>
		<section class="pl-section pl-section--tight">
			<div class="pl-wrap">
				<div class="pl-content pl-content--wide entry-content"><?php the_content(); ?></div>
			</div>
		</section>

		<section class="pl-section pl-section--alt pl-vs">
			<div class="pl-wrap">
				<?php pairloom_section_head( __( 'Pair vs the usual', 'pairloom' ), __( 'How a Pair compares with other personal gifts', 'pairloom' ), __( 'An honest look at what you get from each.', 'pairloom' ) ); ?>
				<div class="pl-table-scroll" role="region" aria-label="<?php esc_attr_e( 'Gift comparison', 'pairloom' ); ?>" tabindex="0">
					<table class="pl-vs__table">
						<thead>
							<tr>
								<td></td>
								<th scope="col" class="is-us"><?php esc_html_e( 'Pairloom Pair', 'pairloom' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Personalised print', 'pairloom' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Gift card', 'pairloom' ); ?></th>
								<th scope="col"><?php esc_html_e( 'DIY scrapbook', 'pairloom' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $pl_rows as $pl_row ) : ?>
								<tr>
									<th scope="row"><?php echo esc_html( $pl_row[0] ); ?></th>
									<?php for ( $pl_i = 1; $pl_i <= 4; $pl_i++ ) : ?>
										<td class="<?php echo 1 === $pl_i ? 'is-us' : ''; ?>"><span class="pl-<?php echo esc_attr( $pl_row[ $pl_i ] ); ?>"><?php echo esc_html( $pl_label[ $pl_row[ $pl_i ] ] ); ?></span></td>
									<?php endfor; ?>
								</tr>
							<?php endforeach; ?>
							<tr>
								<th scope="row"><?php esc_html_e( 'Typical price', 'pairloom' ); ?></th>
								<td class="is-us"><strong><?php esc_html_e( '$24–$89', 'pairloom' ); ?></strong></td>
								<td><?php esc_html_e( '$20–$60', 'pairloom' ); ?></td>
								<td><?php esc_html_e( 'Any', 'pairloom' ); ?></td>
								<td><?php esc_html_e( '$15–$40 + hours', 'pairloom' ); ?></td>
							</tr>
						</tbody>
					</table>
				</div>
				<p class="pl-center pl-vs__cta">
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<a class="pl-btn pl-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Find your Pair', 'pairloom' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
