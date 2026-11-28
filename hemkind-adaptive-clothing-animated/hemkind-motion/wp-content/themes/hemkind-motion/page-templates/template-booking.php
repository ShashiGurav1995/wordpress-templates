<?php
/**
 * Template Name: Fit consultation booking
 * Description: SEO landing page with the free fit-consultation booking form (requires Hemkind Core).
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

hemkind_page_hero(
	array(
		'eyebrow' => __( 'Free · 20 minutes · No obligation', 'hemkind' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Talk to an adaptive fit specialist about sizing while seated, easier fastenings, sensory needs or dressing someone you care for. We’ll email a personal shortlist after the call.', 'hemkind' ),
		'tone'    => 'sky',
		'actions' => array( array( '#book', __( 'Choose a time', 'hemkind' ), 'button--dark' ) ),
		'art'     => hemkind_illustration( 'jacket', 2 ),
	)
);
?>

<section class="section" id="book">
	<div class="wrap booking-layout">
		<div class="form-card">
			<h2><?php esc_html_e( 'Request your consultation', 'hemkind' ); ?></h2>
			<p class="form-card-intro"><?php esc_html_e( 'Pick a day and time window — we’ll confirm the exact time by email within one business day.', 'hemkind' ); ?></p>
			<?php
			if ( shortcode_exists( 'hemkind_booking_form' ) ) {
				echo do_shortcode( '[hemkind_booking_form]' );
			} else {
				echo '<p class="notice">' . esc_html__( 'Activate the Hemkind Core plugin to enable online booking.', 'hemkind' ) . '</p>';
			}
			?>
		</div>

		<aside class="booking-aside">
			<div class="aside-card">
				<h3><?php esc_html_e( 'What to expect', 'hemkind' ); ?></h3>
				<ul class="tick-list">
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'A few questions about your routine, body and what’s hard today', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Help measuring seated or lying down, if that’s easier', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Closure and fabric suggestions for your hands and skin', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'A shortlist by email — no pressure to buy', 'hemkind' ); ?></li>
				</ul>
			</div>
			<div class="aside-card aside-card--tone">
				<h3><?php esc_html_e( 'Choose how we talk', 'hemkind' ); ?></h3>
				<ul class="format-list">
					<li><?php echo hemkind_icon( 'video' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Video call', 'hemkind' ); ?></strong><?php esc_html_e( 'Live captions available', 'hemkind' ); ?></span></li>
					<li><?php echo hemkind_icon( 'phone' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Phone call', 'hemkind' ); ?></strong><?php esc_html_e( 'We call you', 'hemkind' ); ?></span></li>
					<li><?php echo hemkind_icon( 'chat' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Text chat', 'hemkind' ); ?></strong><?php esc_html_e( 'Ideal if speech is tiring', 'hemkind' ); ?></span></li>
				</ul>
			</div>
		</aside>
	</div>
</section>

<?php hemkind_editor_content(); ?>

<section class="section section--cream">
	<div class="wrap narrow">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Questions', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Fit consultation FAQs', 'hemkind' ); ?></h2>
		</div>
		<?php
		hemkind_faq(
			array(
				array( __( 'Is the adaptive clothing fit consultation really free?', 'hemkind' ), __( 'Yes. Consultations are free and there is no obligation to buy. They exist so you spend less time returning things that don’t work.', 'hemkind' ) ),
				array( __( 'Can a carer, family member or occupational therapist join?', 'hemkind' ), __( 'Absolutely. Many calls include a carer or clinician. You can also book on someone’s behalf — just tell us in the form.', 'hemkind' ) ),
				array( __( 'Who will I speak to?', 'hemkind' ), __( 'A Hemkind fit specialist trained in adaptive clothing and seated sizing. We are not a medical service, so we’ll always suggest checking clinical questions with your healthcare team.', 'hemkind' ) ),
				array( __( 'Can you help with sizing for wheelchair users?', 'hemkind' ), __( 'Yes. We’ll guide you through seated measurements — rise, thigh and back length — so trousers and jackets fit while sitting, not just standing.', 'hemkind' ) ),
				array( __( 'How do I reschedule or cancel?', 'hemkind' ), __( 'Reply to your confirmation email or call us. There’s no charge for changing or cancelling.', 'hemkind' ) ),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
