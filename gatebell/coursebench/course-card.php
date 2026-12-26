<?php
/**
 * Class card: an exercise book. Variables: $course_id.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;
$cbt_book    = cbt_book( abs( crc32( 'c' . $course_id ) ) % 997 );
$cbt_teacher = get_userdata( (int) get_post_field( 'post_author', $course_id ) );
$cbt_rating  = cbn_rating( $course_id );
?>
<article class="gb-book" style="--book:<?php echo esc_attr( $cbt_book[0] ); ?>;--spine:<?php echo esc_attr( $cbt_book[1] ); ?>">
	<a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>">
		<span class="gb-pages" aria-hidden="true"></span>
		<span class="gb-cover">
			<span class="gb-label">
				<strong class="cbn-card-title"><?php echo esc_html( get_the_title( $course_id ) ); ?></strong>
				<span><?php echo esc_html( $cbt_teacher ? $cbt_teacher->display_name : '' ); ?></span>
				<span><?php echo esc_html( cbn_subject_name( $course_id ) ); ?></span>
			</span>
			<span class="gb-book-text"><?php echo esc_html( get_the_excerpt( $course_id ) ); ?></span>
			<span class="gb-book-foot"><b><?php echo cbn_price_html( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></b><?php echo $cbt_rating['count'] ? cbn_stars( $cbt_rating['average'], $cbt_rating['count'] ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</span>
	</a>
</article>
