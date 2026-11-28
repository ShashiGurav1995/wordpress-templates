<?php
/**
 * Template Name: Refill consultation
 */
get_header();
?>
<section class="consult-page">
	<div class="wrap">
		<header>
			<span class="eyebrow">A helpful reset</span>
			<h1>Your bathroom, less wasteful.</h1>
			<p>Bring us your overflowing shelf and your questions. In a one-to-one consultation, we’ll help you build a lower-waste routine that suits your life.</p>
		</header>
		<div class="consult-options">
			<article>
				<span>20 min</span>
				<h2>Routine reset</h2>
				<p>A focused chat about swaps for what you use every day. We’ll send a simple personalised list afterwards.</p>
				<strong>Pricing shown before booking</strong>
				<a class="button" href="#book">Choose a time</a>
			</article>
			<article>
				<span>40 min</span>
				<h2>Full shelf edit</h2>
				<p>Take us through your bathroom cabinet. We’ll create a gradual plan for finishing what you have.</p>
				<strong>Pricing shown before booking</strong>
				<a class="button" href="#book">Choose a time</a>
			</article>
			<article>
				<span>Giftable</span>
				<h2>Start a refill ritual</h2>
				<p>A practical session for someone who wants an easier way to make their bathroom routine lighter.</p>
				<strong>Pricing shown before booking</strong>
				<a class="button" href="#book">Choose a time</a>
			</article>
		</div>
		<div class="consult-form" id="book">
			<div>
				<span class="eyebrow">Reserve your call</span>
				<h2>Let’s make a plan.</h2>
				<p>Choose a time using the booking form below.</p>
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
	</div>
</section>
<?php get_footer(); ?>
