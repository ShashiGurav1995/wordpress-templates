<?php
/**
 * Site footer.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$social = array_filter(
	array(
		'Instagram' => quillbyte_opt( 'instagram' ),
		'Pinterest' => quillbyte_opt( 'pinterest' ),
		'TikTok'    => quillbyte_opt( 'tiktok' ),
	)
);
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__news" id="newsletter">
		<div>
			<h2><?php esc_html_e( 'The Keepsake Letter', 'quillbyte' ); ?></h2>
			<p><?php esc_html_e( 'One email a month: gift ideas by occasion, new studios, and reminders before the big dates. 10% off your first bundle.', 'quillbyte' ); ?></p>
		</div>
		<?php quillbyte_newsletter_form( 'footer' ); ?>
	</div>

	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<?php quillbyte_brand( true ); ?>
			<p><?php esc_html_e( 'Personalised gifts in two halves: one to hold, one to play. Made by independent print, bindery and engraving studios.', 'quillbyte' ); ?></p>
			<address>
				<?php echo esc_html( quillbyte_opt( 'studio_address' ) ); ?><br>
				<a href="mailto:<?php echo esc_attr( antispambot( quillbyte_opt( 'contact_email' ) ) ); ?>"><?php echo esc_html( antispambot( quillbyte_opt( 'contact_email' ) ) ); ?></a><br>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', quillbyte_opt( 'contact_phone' ) ) ); ?>"><?php echo esc_html( quillbyte_opt( 'contact_phone' ) ); ?></a>
			</address>
		</div>
		<nav aria-labelledby="footer-shop-title">
			<h2 id="footer-shop-title"><?php esc_html_e( 'Shop', 'quillbyte' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-shop',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'quillbyte_footer_shop_fallback',
				)
			);
			?>
		</nav>
		<nav aria-labelledby="footer-occasion-title">
			<h2 id="footer-occasion-title"><?php esc_html_e( 'Occasions', 'quillbyte' ); ?></h2>
			<ul class="menu">
				<?php foreach ( quillbyte_occasions() as $slug => $occ ) : ?>
					<li class="menu-item"><a href="<?php echo esc_url( quillbyte_occasion_url( $slug ) ); ?>"><?php echo esc_html( $occ[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<nav aria-labelledby="footer-help-title">
			<h2 id="footer-help-title"><?php esc_html_e( 'Help', 'quillbyte' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer-help',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'quillbyte_footer_help_fallback',
				)
			);
			?>
		</nav>
	</div>

	<div class="container site-footer__base">
		<?php /* translators: 1: year, 2: site name */ ?>
		<p>&copy; <?php echo esc_html( sprintf( __( '%1$s %2$s', 'quillbyte' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ) ); ?></p>
		<?php if ( $social ) : ?>
			<ul class="social">
				<?php foreach ( $social as $label => $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
			<p><?php the_privacy_policy_link(); ?></p>
		<?php endif; ?>
	</div>
</footer>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
	<div class="compare-tray" data-compare-tray hidden>
		<div class="container compare-tray__row">
			<p><?php quillbyte_the_icon( 'columns' ); ?><span><span data-compare-count>0</span> <?php esc_html_e( 'bundles selected', 'quillbyte' ); ?></span></p>
			<div class="compare-tray__actions">
				<button class="button button--ghost-light button--sm" type="button" data-compare-clear><?php esc_html_e( 'Clear', 'quillbyte' ); ?></button>
				<a class="button button--foil button--sm" href="<?php echo esc_url( quillbyte_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare bundles', 'quillbyte' ); ?></a>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
