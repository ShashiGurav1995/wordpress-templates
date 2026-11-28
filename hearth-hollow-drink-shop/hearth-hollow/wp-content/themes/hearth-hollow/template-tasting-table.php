<?php /* Template Name: Tasting Table */ get_header(); ?>
<section class="hero"><div class="wrap hero-grid"><div>
	<span class="eyebrow">In person, by video or over the phone</span>
	<h1>Let&rsquo;s find your regular.</h1>
	<p>Book a complimentary tasting session. We&rsquo;ll learn how you brew and what you like, and send you away with a clear next cup.</p>
	<div class="hero-actions"><a class="button button--dark" href="#book">Book a tasting &rarr;</a><a class="button button--line" href="<?php echo esc_url( hearth_hollow_page_url( 'find-your-cup' ) ); ?>">Or compare on your own</a></div>
	<div class="hero-meta"><span>Free, friendly, no jargon</span><span>Tue&ndash;Sat</span></div>
</div><div class="hero-image"><img src="https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=1200&q=85" alt="Coffee tasting cups on a wooden table"><div class="hero-card"><small>This week</small>Nariño &amp; Uji matcha</div></div></div></section>
<section class="section" id="book"><div class="wrap tasting-layout">
	<div class="tasting-intro">
		<span class="eyebrow">Reserve a spot</span>
		<h2 class="section-title">The next good cup starts here.</h2>
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
	<aside class="tasting-aside">
		<div class="hearth-note"><strong>What we&rsquo;ll cover</strong>Your favourite flavours, brew method and budget &mdash; then a short list of coffees or teas to try next.</div>
		<div class="hearth-note hearth-note--paper"><strong>Good to know</strong>Video calls get a link by email the day before. Roastery visits are at 214 Hollow Lane, Sacramento. Need to move your slot? Just reply to your confirmation email.</div>
	</aside>
</div></section>
<?php get_footer(); ?>
