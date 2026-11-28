<?php
/* Template Name: Gift Concierge */
get_header(); ?>
<section class="hero"><div class="wrap hero-grid"><div class="hero-copy"><span class="eyebrow">A little help finding the right thing</span><h1>Tell us the story. We&rsquo;ll find the gift.</h1><p>Book a free fifteen-minute Gift Concierge chat. We&rsquo;ll help you land on a keepsake that feels personal, without the scrolling spiral.</p><div class="hero-actions"><a class="button button--dark" href="#book">Book gift help &rarr;</a><a class="button button--line" href="<?php echo esc_url( home_url( '/find-a-keepsake/' ) ); ?>">Compare keepsakes</a></div><div class="hero-note">Warm advice, zero sales pressure.</div></div><div class="hero-photo"><img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1200&q=85" alt="Thoughtfully wrapped gifts"><div class="hero-tag"><span>15</span>FREE<br>MINUTES</div></div></div></section>
<section class="section concierge" id="book"><div class="wrap concierge-grid">
	<aside class="concierge-aside">
		<span class="eyebrow">Reserve a time</span>
		<h2 class="section-title">A thoughtful place to start.</h2>
		<ol class="concierge-steps">
			<li><strong>Pick a time</strong><span>Weekdays, video or phone — whatever feels easiest.</span></li>
			<li><strong>Tell us about them</strong><span>Who it&rsquo;s for, the moment you&rsquo;re marking, a detail only you know.</span></li>
			<li><strong>Leave with a shortlist</strong><span>Two or three ideas, wording help, and a link straight to checkout.</span></li>
		</ol>
		<div class="luma-personalization"><strong>What we&rsquo;ll cover</strong><br>Who the gift is for, the moment you&rsquo;re marking, and the personal details that will make it unmistakably theirs.</div>
	</aside>
	<div class="concierge-form">
		<?php
		$has_form = false;
		while ( have_posts() ) : the_post();
			$has_form = has_shortcode( get_the_content(), 'luma_concierge_booking' );
			echo '<div class="entry-content">';
			the_content();
			echo '</div>';
		endwhile;
		if ( ! $has_form && shortcode_exists( 'luma_concierge_booking' ) ) echo do_shortcode( '[luma_concierge_booking]' );
		?>
	</div>
</div></section>
<?php get_footer(); ?>
