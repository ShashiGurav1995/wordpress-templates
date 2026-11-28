<?php
/**
 * Template Name: Refill consultation
 *
 * Session cards come from Morrow Bath Core when it is active; the page content
 * holds the [morrow_consultation] booking form.
 */
get_header();
$sessions = function_exists( 'morrow_consult_sessions' ) ? morrow_consult_sessions() : array(
	'routine' => array( 'Routine reset', 20, 'Pricing shown before booking', 'A focused chat about swaps for what you use every day. We’ll send a simple personalised list afterwards.' ),
	'shelf'   => array( 'Full shelf edit', 40, 'Pricing shown before booking', 'Take us through your bathroom cabinet. We’ll create a gradual plan for finishing what you have.' ),
	'gift'    => array( 'Start a refill ritual', 40, 'Pricing shown before booking', 'A practical session for someone who wants an easier way to make their bathroom routine lighter.' ),
);
$tags = array( 'routine' => '20 min · Free', 'shelf' => '40 min', 'gift' => 'Giftable' );
?>
<section class="consult-page">
	<div class="wrap">
		<header>
			<span class="eyebrow">A helpful reset</span>
			<h1>Your bathroom, less wasteful.</h1>
			<p>Bring us your overflowing shelf and your questions. In a one-to-one video or phone consultation, we’ll help you build a lower-waste routine that suits your life.</p>
		</header>
		<div class="consult-options">
			<?php foreach ( $sessions as $key => $s ) : ?>
				<article>
					<span><?php echo esc_html( $tags[ $key ] ?? $s[1] . ' min' ); ?></span>
					<h2><?php echo esc_html( $s[0] ); ?></h2>
					<p><?php echo esc_html( $s[3] ); ?></p>
					<strong><?php echo esc_html( $s[2] ); ?></strong>
					<a class="button" href="<?php echo esc_url( add_query_arg( 'session', $key, get_permalink() ) ); ?>#book" data-mb-session="<?php echo esc_attr( $key ); ?>">Choose a time</a>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="consult-form" id="book">
			<div>
				<span class="eyebrow">Reserve your call</span>
				<h2>Let’s make a plan.</h2>
				<p>Pick a session and a time. Calls run Tuesday to Saturday; we confirm by email within one working day.</p>
				<?php
				while ( have_posts() ) :
					the_post();
					if ( trim( get_the_content() ) ) {
						the_content();
					} else {
						echo '<p>Booking times are not available right now. Please check back soon.</p>';
					}
				endwhile;
				?>
			</div>
		</div>
		<div class="consult-faq">
			<details><summary>What happens on the call?</summary><p>We ask what you use now, what you love and what you would like to change, then suggest a gradual plan. You get a short personalised list by email afterwards.</p></details>
			<details><summary>Do I have to buy anything?</summary><p>No. The routine reset is free and there is no obligation. Paid sessions are returned to you as store credit.</p></details>
			<details><summary>Can I reschedule?</summary><p>Yes: cancel from <a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'refills' ) : home_url( '/my-account/' ) ); ?>">your account</a> up to 24 hours before, or reply to your confirmation email.</p></details>
		</div>
	</div>
</section>
<?php get_footer(); ?>
