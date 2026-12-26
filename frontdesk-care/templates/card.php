<?php
/** One provider in a list. $a: id, level, compare. */
defined( 'ABSPATH' ) || exit;
$id    = (int) $a['id'];
$h     = fdc_heading_level( $a );
$r     = fdc_rating( $id );
$slots = fdc_next_slots( $id, 3 );
$modes = array_intersect_key( fdc_profile( 'modes' ), array_flip( (array) fdc_meta( $id, 'modes', array() ) ) );
$name  = get_the_title( $id );
$terms = get_the_terms( $id, 'fdc_service' );
?>
<article class="fd-card" style="--tone:<?php echo esc_attr( fdc_meta( $id, 'colour', 'var(--fd-tint)' ) ); ?>">
	<a class="fd-card__photo" href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo fdc_photo( $id, 'fdc-portrait', array( 'alt' => '' ) ); // phpcs:ignore ?></a>
	<div class="fd-card__main">
		<h<?php echo (int) $h; ?> class="fd-card__name"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $name ); ?></a> <?php echo fdc_sample_tag( $id ); // phpcs:ignore ?></h<?php echo (int) $h; ?>>
		<p class="fd-card__cred"><?php echo esc_html( fdc_meta( $id, 'credential' ) ); ?></p>
		<p class="fd-card__line"><?php echo esc_html( fdc_meta( $id, 'headline' ) ); ?></p>
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<ul class="fd-tags"><?php foreach ( array_slice( $terms, 0, 3 ) as $t ) : ?><li><?php echo esc_html( $t->name ); ?></li><?php endforeach; ?></ul>
		<?php endif; ?>
		<ul class="fd-facts">
			<li><?php echo fdc_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( fdc_place( $id ) ); ?></li>
			<?php if ( $modes ) : ?><li><?php echo fdc_icon( isset( $modes['video'] ) ? 'video' : 'people' ); // phpcs:ignore ?><?php echo esc_html( implode( ', ', $modes ) ); ?></li><?php endif; ?>
			<?php if ( fdc_meta( $id, 'languages' ) ) : ?><li><?php echo fdc_icon( 'talk' ); // phpcs:ignore ?><?php echo esc_html( fdc_meta( $id, 'languages' ) ); ?></li><?php endif; ?>
		</ul>
	</div>
	<div class="fd-card__side">
		<?php echo fdc_stars( $r['avg'], $r['count'] ); // phpcs:ignore ?>
		<p class="fd-card__price"><?php echo fdc_from( $id ); // phpcs:ignore ?></p>
		<?php if ( $slots ) : ?>
			<div class="fd-next"><span class="fd-next__t"><?php esc_html_e( 'Next free times', 'frontdesk-care' ); ?></span>
				<ul><?php foreach ( $slots as $s ) : ?><li><a class="fd-slot" href="<?php echo esc_url( fdc_book_url( $id, array( 'at' => $s['iso'] ) ) ); ?>"><span><?php echo esc_html( $s['day'] ); ?></span> <b><?php echo esc_html( $s['label'] ); ?></b></a></li><?php endforeach; ?></ul></div>
		<?php else : ?>
			<p class="fd-next__none"><?php esc_html_e( 'No free times in the next three weeks.', 'frontdesk-care' ); ?></p>
		<?php endif; ?>
		<?php if ( ! isset( $a['compare'] ) || $a['compare'] ) : ?>
			<label class="fd-pick"><input type="checkbox" data-fd-pick="<?php echo (int) $id; ?>" data-name="<?php echo esc_attr( $name ); ?>"> <?php esc_html_e( 'Compare', 'frontdesk-care' ); ?><span class="screen-reader-text"> <?php echo esc_html( $name ); ?></span></label>
		<?php endif; ?>
	</div>
</article>
