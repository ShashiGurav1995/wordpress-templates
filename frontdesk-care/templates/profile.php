<?php
defined( 'ABSPATH' ) || exit;
$id = get_the_ID();
if ( 'fdc_provider' !== get_post_type( $id ) ) {
	return;
}
$r      = fdc_rating( $id );
$days   = fdc_slots( $id, '', 14 );
$terms  = get_the_terms( $id, 'fdc_service' );
$prices = (array) fdc_meta( $id, 'prices', array() );
$modes  = array_intersect_key( fdc_profile( 'modes' ), array_flip( (array) fdc_meta( $id, 'modes', array() ) ) );
$has    = (array) fdc_meta( $id, 'features', array() );
$since  = (int) fdc_meta( $id, 'since', 0 );
$first  = preg_replace( '/^(Dr\.?)\s+/i', '$1 ', get_the_title( $id ) );
?>
<div class="fd-profile__top" style="--tone:<?php echo esc_attr( fdc_meta( $id, 'colour', 'var(--fd-tint)' ) ); ?>">
	<div class="fd-profile__photo"><?php echo fdc_photo( $id, 'fdc-portrait', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore ?></div>
	<div class="fd-profile__intro">
		<h1><?php echo esc_html( get_the_title( $id ) ); ?> <?php echo fdc_sample_tag( $id ); // phpcs:ignore ?></h1>
		<p class="fd-profile__cred"><?php echo esc_html( fdc_meta( $id, 'credential' ) ); ?></p>
		<p class="fd-profile__line"><?php echo esc_html( fdc_meta( $id, 'headline' ) ); ?></p>
		<?php echo fdc_stars( $r['avg'], $r['count'] ); // phpcs:ignore ?>
		<ul class="fd-facts">
			<li><?php echo fdc_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( fdc_place( $id ) ); ?></li>
			<?php if ( $modes ) : ?><li><?php echo fdc_icon( 'video' ); // phpcs:ignore ?><?php echo esc_html( implode( ', ', $modes ) ); ?></li><?php endif; ?>
			<?php if ( fdc_meta( $id, 'languages' ) ) : ?><li><?php echo fdc_icon( 'talk' ); // phpcs:ignore ?><?php echo esc_html( fdc_meta( $id, 'languages' ) ); ?></li><?php endif; ?>
			<?php if ( $since ) : ?><li><?php echo fdc_icon( 'clock' ); // phpcs:ignore ?><?php echo esc_html( sprintf( /* translators: %d: year */ __( 'Practising since %d', 'frontdesk-care' ), $since ) ); ?></li><?php endif; ?>
			<?php if ( fdc_meta( $id, 'reg' ) ) : ?><li><?php echo fdc_icon( 'badge' ); // phpcs:ignore ?><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'Registration %s', 'frontdesk-care' ), fdc_meta( $id, 'reg' ) ) ); ?></li><?php endif; ?>
		</ul>
	</div>
</div>
<div class="fd-profile__body">
	<div class="fd-profile__text">
		<section><h2><?php esc_html_e( 'About', 'frontdesk-care' ); ?></h2><?php echo wp_kses_post( wpautop( get_post_field( 'post_content', $id ) ) ); ?></section>
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
		<section><h2><?php echo esc_html( sprintf( /* translators: %s: services */ __( '%s and prices', 'frontdesk-care' ), ucfirst( fdc_profile( 'service' )['many'] ) ) ); ?></h2>
			<table class="fd-table"><tbody><?php foreach ( $terms as $t ) : ?>
				<tr><th scope="row"><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a><?php $m = get_term_meta( $t->term_id, 'fdc_minutes', true ); if ( $m ) : ?><span><?php echo esc_html( sprintf( /* translators: %s: minutes */ __( 'About %s min', 'frontdesk-care' ), $m ) ); ?></span><?php endif; ?></th><td><?php echo esc_html( isset( $prices[ $t->term_id ] ) ? fdc_price( $prices[ $t->term_id ] ) : __( 'Ask', 'frontdesk-care' ) ); ?></td></tr>
			<?php endforeach; ?></tbody></table></section>
		<?php endif; ?>
		<?php if ( fdc_profile( 'features' ) ) : ?>
		<section><h2><?php esc_html_e( 'Good to know', 'frontdesk-care' ); ?></h2><ul class="fd-ticks"><?php foreach ( fdc_profile( 'features' ) as $k => $l ) : $y = in_array( $k, $has, true ); ?><li class="<?php echo $y ? 'is-yes' : 'is-no'; ?>"><?php echo fdc_icon( $y ? 'check' : 'cross' ); // phpcs:ignore ?><?php echo esc_html( $l ); ?><span class="screen-reader-text"><?php echo $y ? esc_html__( ': yes', 'frontdesk-care' ) : esc_html__( ': no', 'frontdesk-care' ); ?></span></li><?php endforeach; ?></ul></section>
		<?php endif; ?>
		<?php if ( fdc_profile( 'classes' ) && get_posts( array( 'post_type' => 'fdc_class', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_fdc_provider', 'meta_value' => $id ) ) ) : // phpcs:ignore ?>
		<section><h2><?php echo esc_html( ucfirst( fdc_profile( 'class' )['many'] ) ); ?></h2><?php echo fdc_template( 'classes', array( 'provider' => $id, 'limit' => 8, 'filters' => false ) ); // phpcs:ignore ?></section>
		<?php endif; ?>
		<section id="reviews"><h2><?php esc_html_e( 'Reviews', 'frontdesk-care' ); ?></h2><?php echo fdc_template( 'reviews', array( 'provider' => $id, 'limit' => 8, 'summary' => true ) ); // phpcs:ignore ?></section>
	</div>
	<aside class="fd-panel fd-profile__book" aria-label="<?php esc_attr_e( 'Free times', 'frontdesk-care' ); ?>">
		<h2><?php esc_html_e( 'Choose a time', 'frontdesk-care' ); ?></h2>
		<p class="fd-card__price"><?php echo fdc_from( $id ); // phpcs:ignore ?></p>
		<?php foreach ( array_slice( $days, 0, 4 ) as $d ) : ?>
			<div class="fd-day"><h3><?php echo esc_html( $d['label'] ); ?></h3><ul><?php foreach ( array_slice( $d['slots'], 0, 6 ) as $s ) : ?><li><a class="fd-slot" href="<?php echo esc_url( fdc_book_url( $id, array( 'at' => $s['iso'] ) ) ); ?>"><b><?php echo esc_html( $s['label'] ); ?></b></a></li><?php endforeach; ?></ul></div>
		<?php endforeach; ?>
		<?php if ( ! $days ) : ?><p><?php esc_html_e( 'No free times in the next two weeks. Look further ahead on the booking page.', 'frontdesk-care' ); ?></p><?php endif; ?>
		<a class="fd-btn fd-btn--wide" href="<?php echo esc_url( fdc_book_url( $id ) ); ?>"><?php esc_html_e( 'See all times', 'frontdesk-care' ); ?></a>
		<p class="fd-note"><?php echo fdc_icon( 'lock' ); // phpcs:ignore ?><?php esc_html_e( 'Sending a request is free. You choose what health details to share.', 'frontdesk-care' ); ?></p>
		<?php if ( fdc_meta( $id, 'address' ) ) : ?><p class="fd-note"><?php echo fdc_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( fdc_meta( $id, 'address' ) ); ?></p><?php endif; ?>
	</aside>
</div>
<div class="fd-stickybook"><span><?php echo wp_kses( sprintf( /* translators: 1: price */ __( 'From <b>%s</b>', 'frontdesk-care' ), fdc_price( fdc_meta( $id, 'price', '' ) ) ), array( 'b' => array() ) ); ?></span><a class="fd-btn" href="<?php echo esc_url( fdc_book_url( $id ) ); ?>"><?php esc_html_e( 'See all times', 'frontdesk-care' ); ?></a></div>
