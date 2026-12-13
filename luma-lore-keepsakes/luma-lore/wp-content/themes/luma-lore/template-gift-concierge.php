<?php /* Template Name: Gift Concierge */ get_header(); ?><section class="hero"><div class="wrap hero-grid"><div><span class="eyebrow">A little help finding the right thing</span><h1>Tell us the story. We&rsquo;ll find the gift.</h1><p>Book a free fifteen-minute Gift Concierge chat. We&rsquo;ll help you land on a keepsake that feels personal, without the scrolling spiral.</p><div class="hero-actions"><a class="button button--dark" href="#book">Book gift help &rarr;</a></div><div class="hero-note">Warm advice, zero sales pressure.</div></div><div class="hero-photo"><img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1200&q=85" alt="Thoughtfully wrapped gifts"></div></div></section><section class="section" id="book"><div class="wrap" style="max-width:760px"><span class="eyebrow">Reserve a time</span><h2 class="section-title">A thoughtful place to start.</h2><?php while ( have_posts() ) : the_post();
    if ( trim( get_the_content() ) ) {
        the_content();
    } elseif ( shortcode_exists( 'studio_request' ) ) {
        echo do_shortcode( '[studio_request type="gift"]' );
    }
endwhile; ?><div class="luma-personalization"><strong>What we&rsquo;ll cover</strong><br>Who the gift is for, the moment you&rsquo;re marking, and the personal details that will make it unmistakably theirs.</div></div></section><?php get_footer(); ?>
