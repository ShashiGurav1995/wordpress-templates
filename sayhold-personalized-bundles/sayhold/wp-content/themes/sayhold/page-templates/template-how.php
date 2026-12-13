<?php
/**
 * Template Name: How it works
 *
 * @package Sayhold
 */

get_header();
$sh_formats = taxonomy_exists( 'sh_format' ) ? get_terms( array( 'taxonomy' => 'sh_format', 'hide_empty' => false ) ) : array();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede(), __( 'From idea to doorstep', 'sayhold' ) );
		?>
		<section class="sh-section sh-section--tight">
			<div class="sh-wrap">
				<ol class="sh-howsteps">
					<?php foreach ( sayhold_steps() as $sh_i => $sh_s ) : ?>
						<li class="sh-howsteps__item sh-reveal">
							<span class="sh-steps__num"><?php echo esc_html( str_pad( (string) ( $sh_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<div>
								<h2 class="sh-h3"><?php sayhold_the_icon( $sh_s[0], 22 ); ?> <?php echo esc_html( $sh_s[1] ); ?></h2>
								<p><?php echo esc_html( $sh_s[2] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<?php if ( $sh_formats && ! is_wp_error( $sh_formats ) ) : ?>
		<section class="sh-section sh-section--bone">
			<div class="sh-wrap">
				<div class="sh-section__head">
					<div>
						<p class="sh-eyebrow"><?php esc_html_e( 'The say', 'sayhold' ); ?></p>
						<h2 class="sh-h2"><?php esc_html_e( 'What a Say page can hold', 'sayhold' ); ?></h2>
					</div>
				</div>
				<div class="sh-formatgrid">
					<?php foreach ( $sh_formats as $sh_f ) : ?>
						<a class="sh-formatcard" href="<?php echo esc_url( get_term_link( $sh_f ) ); ?>">
							<span class="sh-formatcard__icon"><?php sayhold_the_icon( $sh_f->slug, 26 ); ?></span>
							<h3><?php echo esc_html( $sh_f->name ); ?></h3>
							<p><?php echo esc_html( $sh_f->description ); ?></p>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<section class="sh-section">
			<div class="sh-wrap sh-split">
				<div>
					<p class="sh-eyebrow"><?php esc_html_e( 'The tap', 'sayhold' ); ?></p>
					<h2 class="sh-h2"><?php esc_html_e( 'No app, no account, no batteries', 'sayhold' ); ?></h2>
					<p><?php esc_html_e( 'Each piece carries a small NFC tag, the same kind used in contactless cards. Holding a phone near it opens the Say page in the browser. Every piece also has an eight-character code printed on the back, so phones without NFC can open it by typing the code at the address on the card.', 'sayhold' ); ?></p>
					<p><?php esc_html_e( 'You get a private edit link by email. Use it to add or swap the recording, change the note, or lock the page until a date. The recipient never needs to sign up for anything.', 'sayhold' ); ?></p>
				</div>
				<?php if ( function_exists( 'sayhold_preview_markup' ) ) : ?>
					<div><?php echo sayhold_preview_markup( null, array( 'shape' => 'tag', 'line1' => 'Ama', 'line2' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
			</div>
		</section>

		<section class="sh-section sh-section--bone">
			<div class="sh-wrap">
				<h2 class="sh-h2"><?php esc_html_e( 'Built to keep', 'sayhold' ); ?></h2>
				<div class="sh-promise sh-promise--row">
					<?php foreach ( sayhold_promises() as $sh_p ) : ?>
						<div class="sh-promise__item"><?php sayhold_the_icon( $sh_p[0], 22 ); ?><strong><?php echo esc_html( $sh_p[1] ); ?></strong><span><?php echo esc_html( $sh_p[2] ); ?></span></div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="sh-cta-band">
			<div class="sh-wrap sh-cta-band__inner">
				<div>
					<h2 class="sh-h2"><?php esc_html_e( 'Start with the piece', 'sayhold' ); ?></h2>
					<p><?php esc_html_e( 'You can add the recording later. Your proof arrives within one working day.', 'sayhold' ); ?></p>
				</div>
				<a class="sh-btn sh-btn--light sh-btn--lg" href="<?php echo esc_url( sayhold_shop_url() ); ?>"><?php esc_html_e( 'Shop gifts', 'sayhold' ); ?></a>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
