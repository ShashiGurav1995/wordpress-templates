<?php
/**
 * Footer.
 *
 * @package Spotwren
 */

$spw_ready = function_exists( 'spw_page_url' );
?>
</main>
<div class="footer-lines" aria-hidden="true"></div>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/mark.svg' ); ?>" alt="" width="40" height="40"><span><?php echo esc_html( strtolower( get_bloginfo( 'name' ) ) ); ?></span></a>
				<p style="margin-top:14px;max-width:34ch"><?php esc_html_e( 'Neighborhood parking, shared. Book a driveway, garage or bay from a local host, or earn from yours.', 'spotwren' ); ?></p>
			</div>
			<?php if ( $spw_ready ) : ?>
				<div>
					<h3><?php esc_html_e( 'Drivers', 'spotwren' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'mode', 'monthly', get_post_type_archive_link( 'spw_space' ) ) ); ?>"><?php esc_html_e( 'Monthly parking', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'feat[]', 'ev-charger', get_post_type_archive_link( 'spw_space' ) ) ); ?>"><?php esc_html_e( 'EV charging bays', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( spw_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Parking prices', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( spw_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare spaces', 'spotwren' ); ?></a></li>
					</ul>
				</div>
				<div>
					<h3><?php esc_html_e( 'Hosts', 'spotwren' ); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url( spw_page_url( 'host' ) ); ?>"><?php esc_html_e( 'Rent out your space', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( spw_page_url( 'join', array( 'as' => 'host' ) ) ); ?>"><?php esc_html_e( 'Become a host', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'spaces' ) ) ); ?>"><?php esc_html_e( 'Manage spaces', 'spotwren' ); ?></a></li>
						<li><a href="<?php echo esc_url( spw_page_url( 'terms' ) ); ?>"><?php esc_html_e( 'Marketplace rules', 'spotwren' ); ?></a></li>
					</ul>
				</div>
				<div>
					<h3><?php esc_html_e( 'Neighborhoods', 'spotwren' ); ?></h3>
					<ul>
						<?php foreach ( array_slice( spw_areas(), 0, 6, true ) as $slug => $a ) : ?>
							<?php $link = get_term_link( $slug, 'spw_area' ); ?>
							<?php if ( ! is_wp_error( $link ) ) : ?><li><a href="<?php echo esc_url( $link ); ?>"><?php /* translators: %s: area */ printf( esc_html__( 'Parking in %s', 'spotwren' ), esc_html( $a['name'] ) ); ?></a></li><?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
		<div class="footer-base">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'A request-and-book marketplace. Hosts and drivers agree terms with each other.', 'spotwren' ); ?></span>
			<span><?php if ( $spw_ready ) : ?><a href="<?php echo esc_url( spw_page_url( 'how' ) ); ?>"><?php esc_html_e( 'How it works', 'spotwren' ); ?></a> · <a href="<?php echo esc_url( spw_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Reviews', 'spotwren' ); ?></a> · <a href="<?php echo esc_url( spw_page_url( 'journal' ) ); ?>"><?php esc_html_e( 'Guides', 'spotwren' ); ?></a><?php endif; ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
