<?php /* Template Name: Eco Swap Session */ get_header(); ?><section class="hero"><div class="wrap hero-grid"><div class="hero-copy"><span class="eyebrow">15 minutes, a little lighter</span><h1>Find the swaps that fit your pack.</h1><p>Book a complimentary one-to-one session and we’ll help you choose longer-lasting essentials for your pet, routine, and budget.</p><div class="hero-actions"><a class="btn btn--ink" href="#book">Book a free session →</a></div><div class="hero-note">No pressure. Just practical recommendations.</div></div><div class="hero-photo"><img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=85" alt="Dog outdoors with its owner"></div></div></section><section class="section" id="book"><div class="wrap" style="max-width:760px"><span class="eyebrow">Book your spot</span><h2 class="section-title">A better place to start.</h2><?php while ( have_posts() ) : the_post();
    if ( trim( get_the_content() ) ) {
        the_content();
    } elseif ( shortcode_exists( 'moss_swap_booking' ) ) {
        echo do_shortcode( '[moss_swap_booking]' );
    }
endwhile; ?><div class="moss-impact"><strong>What we’ll cover</strong>Materials that match your pet’s habits, a practical first swap, and care tips to help every product last longer.</div></div></section><?php get_footer(); ?>
