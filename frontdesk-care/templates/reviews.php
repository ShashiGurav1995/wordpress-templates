<?php
defined( 'ABSPATH' ) || exit;
$pid = isset( $a['provider'] ) ? (int) $a['provider'] : 0;
$r   = fdc_rating( $pid );
$all = fdc_reviews( $pid, (int) $a['limit'] );
if ( ! $r['count'] ) {
	echo '<p class="fd-note">' . esc_html__( 'No reviews yet. People can write one after a completed booking.', 'frontdesk-care' ) . '</p>';
	return;
}
if ( $a['summary'] ) :
	?>
<div class="fd-score">
	<p class="fd-score__n"><?php echo esc_html( number_format_i18n( $r['avg'], 1 ) ); ?></p>
	<div><?php echo fdc_stars( $r['avg'], $r['count'] ); // phpcs:ignore ?><p class="fd-note"><?php esc_html_e( 'Only people with a completed booking can write a review. We publish low scores too.', 'frontdesk-care' ); ?></p></div>
	<ol class="fd-score__bars" reversed><?php foreach ( $r['stars'] as $s => $n ) : ?><li><span><?php echo esc_html( sprintf( /* translators: %d: stars */ _n( '%d star', '%d stars', $s, 'frontdesk-care' ), $s ) ); ?></span><i style="--w:<?php echo esc_attr( $r['count'] ? round( 100 * $n / $r['count'] ) : 0 ); ?>%"></i><b><?php echo (int) $n; ?></b></li><?php endforeach; ?></ol>
</div>
<?php endif; ?>
<div class="fd-reviews__list">
<?php foreach ( $all as $v ) : $p = (int) fdc_meta( $v->ID, 'provider', 0 ); ?>
	<figure class="fd-review">
		<?php echo fdc_stars( (int) fdc_meta( $v->ID, 'rating', 5 ) ); // phpcs:ignore ?>
		<blockquote><?php echo wp_kses_post( wpautop( $v->post_content ) ); ?></blockquote>
		<figcaption><b><?php echo esc_html( $v->post_title ); ?></b> <?php echo fdc_sample_tag( $v->ID ); // phpcs:ignore ?><?php if ( ! $pid && $p ) : ?><span><?php echo wp_kses( sprintf( /* translators: %s: provider link */ __( 'about %s', 'frontdesk-care' ), '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' ), array( 'a' => array( 'href' => array() ) ) ); ?></span><?php endif; ?></figcaption>
	</figure>
<?php endforeach; ?>
</div>
