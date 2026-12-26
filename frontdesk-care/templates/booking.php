<?php
/** Booking form. The server prints every question; the script turns the sections into steps. */
defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.Security.NonceVerification
$class = isset( $_GET['class'] ) ? absint( $_GET['class'] ) : 0;
$class = $class && 'fdc_class' === get_post_type( $class ) && 'publish' === get_post_status( $class ) ? $class : 0;
$with  = $class ? (int) fdc_meta( $class, 'provider', 0 ) : ( isset( $_GET['with'] ) ? absint( $_GET['with'] ) : 0 );
$at    = isset( $_GET['at'] ) ? sanitize_text_field( wp_unslash( $_GET['at'] ) ) : '';
$pick  = isset( $_GET['service'] ) ? sanitize_title( wp_unslash( $_GET['service'] ) ) : '';
// phpcs:enable
$ok = $with && 'fdc_provider' === get_post_type( $with ) && 'publish' === get_post_status( $with );
if ( ! $ok ) :
	$l = get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) );
	?>
	<form class="fd-panel fd-form"><h2><?php echo esc_html( sprintf( /* translators: %s: provider */ __( 'Choose a %s', 'frontdesk-care' ), fdc_profile( 'provider' )['one'] ) ); ?></h2>
		<p class="fd-field fd-field--wide"><label for="fd-with"><?php esc_html_e( 'Who do you want to see?', 'frontdesk-care' ); ?></label><select id="fd-with" name="with"><?php foreach ( $l as $p ) : ?><option value="<?php echo (int) $p->ID; ?>"><?php echo esc_html( $p->post_title . ', ' . fdc_place( $p->ID ) ); ?></option><?php endforeach; ?></select></p>
		<button class="fd-btn"><?php esc_html_e( 'See free times', 'frontdesk-care' ); ?></button>
		<p class="fd-note"><a href="<?php echo esc_url( get_post_type_archive_link( 'fdc_provider' ) ); ?>"><?php esc_html_e( 'Not sure yet? Browse the directory', 'frontdesk-care' ); ?></a></p>
	</form>
	<?php
	return;
endif;
$terms    = get_the_terms( $with, 'fdc_service' );
$modes    = array_intersect_key( fdc_profile( 'modes' ), array_flip( (array) fdc_meta( $with, 'modes', array() ) ) );
$consents = fdc_consents();
$intake   = (array) fdc_profile( 'intake' );
$check    = function ( $c, $extra = '' ) {
	return '<label class="fd-consent"><input type="checkbox" name="consents[' . esc_attr( $c['id'] ) . ']" value="1" data-consent="' . esc_attr( $c['id'] ) . '"' . ( ! empty( $c['required'] ) ? ' required' : '' ) . '><span><b>' . esc_html( $c['label'] ) . '</b>' . ( ! empty( $c['required'] ) ? ' <em>' . esc_html__( 'Needed', 'frontdesk-care' ) . '</em>' : ' <em>' . esc_html__( 'Your choice', 'frontdesk-care' ) . '</em>' ) . '<small>' . esc_html( $c['text'] ) . '</small></span></label>' . $extra;
};
?>
<div class="fd-book" data-fd="booking" data-provider="<?php echo (int) $with; ?>" data-class="<?php echo (int) $class; ?>" data-at="<?php echo esc_attr( $at ); ?>">
	<aside class="fd-book__who">
		<span class="fd-book__photo"><?php echo fdc_photo( $with, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?></span>
		<div><p class="fd-book__name"><?php echo esc_html( $class ? get_the_title( $class ) : get_the_title( $with ) ); ?></p><p><?php echo esc_html( $class ? sprintf( /* translators: %s: name */ __( 'With %s', 'frontdesk-care' ), get_the_title( $with ) ) : fdc_place( $with ) ); ?></p></div>
		<dl data-summary></dl>
	</aside>
	<form class="fd-form" novalidate>
		<ol class="fd-steps" aria-label="<?php esc_attr_e( 'Steps', 'frontdesk-care' ); ?>"><li><?php esc_html_e( 'Time', 'frontdesk-care' ); ?></li><li><?php esc_html_e( 'You', 'frontdesk-care' ); ?></li><li><?php esc_html_e( 'Health details', 'frontdesk-care' ); ?></li><li><?php esc_html_e( 'Send', 'frontdesk-care' ); ?></li></ol>
		<fieldset data-step><legend tabindex="-1"><?php esc_html_e( 'Pick a time', 'frontdesk-care' ); ?></legend>
			<?php if ( ! $class && $terms && ! is_wp_error( $terms ) ) : ?><p class="fd-field"><label for="fd-b-s"><?php echo esc_html( ucfirst( fdc_profile( 'service' )['one'] ) ); ?></label><select id="fd-b-s" name="service_id"><option value="0"><?php esc_html_e( 'Not sure, I need advice', 'frontdesk-care' ); ?></option><?php foreach ( $terms as $t ) : ?><option value="<?php echo (int) $t->term_id; ?>" <?php selected( $pick, $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option><?php endforeach; ?></select></p><?php endif; ?>
			<?php if ( ! $class && count( $modes ) > 1 ) : ?><div class="fd-field fd-choice" role="radiogroup" aria-label="<?php esc_attr_e( 'How', 'frontdesk-care' ); ?>"><?php $i = 0; foreach ( $modes as $k => $l ) : ?><label><input type="radio" name="mode" value="<?php echo esc_attr( $k ); ?>" <?php checked( 0 === $i++ ); ?>><span><?php echo esc_html( $l ); ?></span></label><?php endforeach; ?></div><?php else : ?><input type="hidden" name="mode" value="<?php echo esc_attr( $class ? fdc_meta( $class, 'mode' ) : key( $modes ) ); ?>"><?php endif; ?>
			<?php if ( $class ) : ?><p class="fd-field"><label for="fd-b-n"><?php esc_html_e( 'Places', 'frontdesk-care' ); ?></label><select id="fd-b-n" name="seats"><option value="1"><?php esc_html_e( 'Just me', 'frontdesk-care' ); ?></option><option value="2"><?php esc_html_e( 'Me and one other', 'frontdesk-care' ); ?></option></select></p><?php endif; ?>
			<div class="fd-times" data-times aria-live="polite"><p><?php esc_html_e( 'Loading free times…', 'frontdesk-care' ); ?></p></div>
		</fieldset>
		<fieldset data-step><legend tabindex="-1"><?php esc_html_e( 'Who is coming', 'frontdesk-care' ); ?></legend>
			<div class="fd-field fd-choice" role="radiogroup" aria-label="<?php esc_attr_e( 'Who is this for?', 'frontdesk-care' ); ?>"><?php $i = 0; foreach ( fdc_profile( 'for_whom' ) as $k => $l ) : ?><label><input type="radio" name="for_whom" value="<?php echo esc_attr( $k ); ?>" <?php checked( 0 === $i++ ); ?>><span><?php echo esc_html( $l ); ?></span></label><?php endforeach; ?></div>
			<p class="fd-field"><label for="fd-b-name"><?php esc_html_e( 'Your name', 'frontdesk-care' ); ?></label><input id="fd-b-name" name="name" required autocomplete="name"></p>
			<p class="fd-field"><label for="fd-b-email"><?php esc_html_e( 'Email', 'frontdesk-care' ); ?></label><input id="fd-b-email" name="email" type="email" required autocomplete="email" inputmode="email"></p>
			<p class="fd-field"><label for="fd-b-phone"><?php esc_html_e( 'Phone (optional)', 'frontdesk-care' ); ?></label><input id="fd-b-phone" name="phone" type="tel" autocomplete="tel"></p>
		</fieldset>
		<fieldset data-step><legend tabindex="-1"><?php esc_html_e( 'Health details, only if you want to', 'frontdesk-care' ); ?></legend>
			<p><?php esc_html_e( 'These questions help them prepare. You can skip them and talk at the visit instead.', 'frontdesk-care' ); ?></p>
			<?php echo $check( $consents['health'] ); // phpcs:ignore ?>
			<div class="fd-intake" data-intake hidden>
			<?php
			foreach ( $intake as $q ) :
				$qid  = 'fd-q-' . $q['id'];
				$name = 'intake[' . $q['id'] . ']';
				$type = isset( $q['type'] ) ? $q['type'] : 'text';
				if ( in_array( $type, array( 'choice', 'many' ), true ) ) :
					?>
					<div class="fd-field fd-field--wide fd-choice" role="group" aria-labelledby="<?php echo esc_attr( $qid ); ?>"><span class="fd-label" id="<?php echo esc_attr( $qid ); ?>"><?php echo esc_html( $q['label'] ); ?></span><?php foreach ( $q['options'] as $o ) : ?><label><input type="<?php echo 'many' === $type ? 'checkbox' : 'radio'; ?>" name="<?php echo esc_attr( $name . ( 'many' === $type ? '[]' : '' ) ); ?>" value="<?php echo esc_attr( $o ); ?>"><span><?php echo esc_html( $o ); ?></span></label><?php endforeach; ?></div>
				<?php else : ?>
					<p class="fd-field<?php echo 'long' === $type ? ' fd-field--wide' : ''; ?>"><label for="<?php echo esc_attr( $qid ); ?>"><?php echo esc_html( $q['label'] ); ?></label><?php if ( 'long' === $type ) : ?><textarea id="<?php echo esc_attr( $qid ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3"></textarea><?php else : ?><input id="<?php echo esc_attr( $qid ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( $type ); ?>"><?php endif; ?></p>
				<?php endif; ?>
			<?php endforeach; ?>
				<p class="fd-note"><?php echo fdc_icon( 'lock' ); // phpcs:ignore ?><?php echo esc_html( sprintf( /* translators: %d: days */ __( 'Encrypted before it is stored. Deleted %d days after your visit. You can take it back at any time.', 'frontdesk-care' ), (int) fdc_setting( 'retention' ) ) ); ?></p>
			</div>
		</fieldset>
		<fieldset data-step><legend tabindex="-1"><?php esc_html_e( 'Check and send', 'frontdesk-care' ); ?></legend>
			<p class="fd-field fd-field--wide"><label for="fd-b-note"><?php esc_html_e( 'Anything else? (optional)', 'frontdesk-care' ); ?></label><textarea id="fd-b-note" name="note" rows="3"></textarea></p>
			<?php
			foreach ( $consents as $k => $c ) {
				if ( 'health' === $k ) {
					continue;
				}
				$extra = '';
				if ( 'reminders' === $k ) {
					$extra = '<div class="fd-field fd-field--wide fd-choice" data-reminders role="group" aria-label="' . esc_attr__( 'When to remind you', 'frontdesk-care' ) . '" hidden>';
					foreach ( (array) fdc_setting( 'reminders' ) as $m ) {
						$extra .= '<label><input type="checkbox" name="reminders[]" value="' . (int) $m . '" checked><span>' . esc_html( fdc_minutes_label( (int) $m ) ) . '</span></label>';
					}
					$extra .= '</div>';
				}
				echo $check( $c, $extra ); // phpcs:ignore
			}
			?>
			<p class="fd-trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>
		</fieldset>
		<p class="fd-error" role="alert" hidden></p>
		<div class="fd-form__nav"><button type="button" class="fd-btn fd-btn--quiet" data-back hidden><?php esc_html_e( 'Back', 'frontdesk-care' ); ?></button><button type="button" class="fd-btn" data-next><?php esc_html_e( 'Continue', 'frontdesk-care' ); ?></button><button class="fd-btn" data-send hidden><?php esc_html_e( 'Send request', 'frontdesk-care' ); ?></button></div>
		<p class="fd-note"><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'In an emergency, do not use this form. Call %s.', 'frontdesk-care' ), fdc_setting( 'emergency' ) ) ); ?></p>
	</form>
</div>
