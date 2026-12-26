<footer class="site-foot"><div class="wrap">
	<div class="foot-brand"><?php pbl_brand(); ?><p><?php echo esc_html( pbl_t( 'footer' ) ); ?></p></div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'porchbell' ); ?>"><?php pbl_nav( 'footer' ); ?></nav>
	<?php if ( pbl_ready() ) : ?><nav aria-label="<?php echo esc_attr( lce_label( 'subject', 1 ) ); ?>"><h2><?php echo esc_html( lce_label( 'subject', 1 ) ); ?></h2><ul class="nav-list"><?php foreach ( pbl_terms( 'subject', 8 ) as $x ) : ?><li><a href="<?php echo esc_url( get_term_link( $x ) ); ?>"><?php echo esc_html( $x->name ); ?></a></li><?php endforeach; ?></ul></nav><?php endif; ?>
	<p class="foot-legal">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?><?php the_privacy_policy_link( ' ' ); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
