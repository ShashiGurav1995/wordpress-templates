<?php
/**
 * Template Name: Compare
 *
 * @package Sayhold
 */

get_header();
list( $sh_cols, $sh_rows ) = sayhold_vs_table();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede(), __( 'An honest comparison', 'sayhold' ) );
		?>
		<section class="sh-section sh-section--tight">
			<div class="sh-wrap">
				<h2 class="sh-h2"><?php esc_html_e( 'Your pieces, side by side', 'sayhold' ); ?></h2>
				<?php echo do_shortcode( '[sayhold_compare]' ); ?>
			</div>
		</section>
		<section class="sh-section sh-section--bone">
			<div class="sh-wrap">
				<h2 class="sh-h2"><?php esc_html_e( 'A gift with a message inside, versus the alternatives', 'sayhold' ); ?></h2>
				<p class="sh-lede"><?php esc_html_e( 'Every option here is a good gift. This is how they differ, so you can pick the right one.', 'sayhold' ); ?></p>
				<div class="sh-vs" role="region" aria-label="<?php esc_attr_e( 'Comparison with alternatives', 'sayhold' ); ?>" tabindex="0">
					<table class="sh-vs__table">
						<thead>
							<tr>
								<td></td>
								<?php foreach ( $sh_cols as $sh_i => $sh_c ) : ?>
									<th scope="col"<?php echo 0 === $sh_i ? ' class="is-us"' : ''; ?>><?php echo esc_html( $sh_c ); ?></th>
								<?php endforeach; ?>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $sh_rows as $sh_r ) : ?>
								<tr>
									<th scope="row"><?php echo esc_html( $sh_r[0] ); ?></th>
									<?php foreach ( $sh_r[1] as $sh_i => $sh_v ) : ?>
										<td<?php echo 0 === $sh_i ? ' class="is-us"' : ''; ?>><?php echo sayhold_vs_cell( $sh_v ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
									<?php endforeach; ?>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<div class="sh-vsnotes">
					<div><h3 class="sh-h3"><?php esc_html_e( 'When an engraved-only gift is better', 'sayhold' ); ?></h3><p><?php esc_html_e( 'If the recipient would never use a phone with it, or the words alone say enough. Most of our pieces work as engraved gifts too: leave the Say page empty.', 'sayhold' ); ?></p></div>
					<div><h3 class="sh-h3"><?php esc_html_e( 'When a video app is better', 'sayhold' ); ?></h3><p><?php esc_html_e( 'If you need it today, or want many people to add clips themselves without our help. A Say page is made to last; an app is made to be quick.', 'sayhold' ); ?></p></div>
					<div><h3 class="sh-h3"><?php esc_html_e( 'When a photo frame is better', 'sayhold' ); ?></h3><p><?php esc_html_e( 'If they want a stream of new photos every week. A Say page holds one considered message, with no screen to charge.', 'sayhold' ); ?></p></div>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
