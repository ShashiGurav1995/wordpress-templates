<?php
/**
 * Course card: a photo with a band of thread woven through it. Variables: $course_id.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;
$cbt_rating = cbn_rating( $course_id );
$cbt_next   = cbn_classes( cbn_now(), cbn_now( 28 * DAY_IN_SECONDS ), array( 'course' => $course_id ) );
$cbt_tutor  = get_userdata( get_post_field( 'post_author', $course_id ) );
?>
<article class="hl-card tone-<?php echo (int) cbt_tone( $course_id ); ?>"><a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>">
	<span class="hl-card-pic"><?php echo cbn_cover( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="hl-band" aria-hidden="true"></span></span>
	<strong class="cbn-card-title"><?php echo esc_html( get_the_title( $course_id ) ); ?></strong>
	<span class="hl-card-text"><?php echo esc_html( get_the_excerpt( $course_id ) ); ?></span>
	<span class="hl-card-foot"><span><?php echo esc_html( $cbt_tutor ? $cbt_tutor->display_name : '' ); ?></span><?php echo $cbt_rating['count'] ? cbn_stars( $cbt_rating['average'], $cbt_rating['count'] ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><b><?php echo cbn_price_html( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></b></span>
	<?php /* translators: %s: day and time. */ ?>
	<span class="hl-card-next"><?php echo esc_html( $cbt_next ? sprintf( __( 'Next class %s', 'hourloom' ), cbn_date( $cbt_next[0]->starts_at, 'l, H:i' ) ) : __( 'Learn at your own pace', 'hourloom' ) ); ?></span>
</a></article>
