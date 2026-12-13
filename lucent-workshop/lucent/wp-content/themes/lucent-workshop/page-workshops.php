<?php
/* Template Name: Workshop booking */
get_header();
?>
<section class="booking-page"><div class="wrap"><div class="booking-heading"><span class="eyebrow">Small groups, good materials</span><h1>Learn it by making it.</h1><p>Come to the Lucent table for a focused, friendly workshop. Materials, a generous pace, and a maker who knows the way are all included.</p></div><?php if ( shortcode_exists( 'lucent_workshop_booking' ) ) {
    echo do_shortcode( '[lucent_workshop_list] [lucent_workshop_booking]' );
} else {
    the_content();
} ?></div></section>
<?php get_footer(); ?>
