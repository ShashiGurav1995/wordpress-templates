<?php
/**
 * Title: Home page
 * Slug: lampdown/home
 * Categories: lampdown
 */
?>
<!-- wp:group {"className":"s hero at-2030 dark","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s hero at-2030 dark"><!-- wp:lampdown/lamp /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s wind at-2200 dark","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s wind at-2200 dark"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">The evening before the night</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Pick the time you want to be asleep. We work backwards to a last coffee, dimmer lights and a screen you can put down without a fight.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:lampdown/evening /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s stages at-0100 dark","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s stages at-0100 dark"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">What your brain does while you are out</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Sleep comes in cycles of roughly ninety minutes. Deep sleep crowds into the first half of the night. Dreams stretch out towards morning.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:lampdown/stages /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s awake at-0300 dark","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s awake at-0300 dark"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:lampdown/breathe /-->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Awake at three?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>It happens to almost everyone. Breathe with the circle for a minute or two: in for four, out for six.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Still awake after what feels like twenty minutes? Get up. Sit somewhere dim and do something dull. Go back when you feel sleepy, not when you feel you should.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s dawn at-0630","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s dawn at-0630"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Log the night while you remember it</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>One minute each morning. After a week or two you can see what helps, and you have something real to show a doctor or a coach.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:lampdown/diary /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s people at-0800","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s people at-0800"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">When a diary is not enough</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>If you struggle to sleep three nights a week for three months or more, talk to someone. These people work with sleep every day.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/directory {"limit":3,"filters":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/specialists/' ) ); ?>">See all sleep specialists</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s rooms at-0900","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s rooms at-0900"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"round"} -->
<figure class="wp-block-image size-full round"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/room.jpg' ) ); ?>" alt="Calm wooden bedroom with wide windows facing the sea"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">What help costs</h2>
<!-- /wp:heading -->
<!-- wp:frontdesk/prices {"limit":4} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">Open the price guide</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s read at-0930","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s read at-0930"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Read in daylight</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":7,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"posts"} -->
<div class="wp-block-query posts"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s say at-1000","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s say at-1000"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">What people say</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Only people with a completed appointment can write a review.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">Read all reviews</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/reviews {"limit":2,"summary":false} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s ask at-1030","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s ask at-1030"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Common questions</h2>
<!-- /wp:heading -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"round"} -->
<figure class="wp-block-image size-full round"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/cat.jpg' ) ); ?>" alt="Tabby cat asleep on a green blanket"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>How much sleep do adults need?</summary><!-- wp:paragraph -->
<p>Most adults need seven hours or more a night, according to the American Academy of Sleep Medicine. What matters day to day is whether you feel rested and stay awake when you want to.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Who can see my diary?</summary><!-- wp:paragraph -->
<p>Nobody but you. It is stored in this browser on this device. Clearing your browser data deletes it, so export a copy if you want to keep it.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Should I track my sleep every night?</summary><!-- wp:paragraph -->
<p>A couple of weeks is usually enough to see a pattern. If tracking makes you anxious about sleep, stop. That is a good reason.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>When should I see a doctor?</summary><!-- wp:paragraph -->
<p>If you snore loudly and gasp or stop breathing, fall asleep while driving, or have slept badly most nights for months. In an emergency, call <?php echo esc_html( lampdown_word( 'emergency' ) ); ?>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s join at-1100","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s join at-1100"><!-- wp:group {"className":"join__in","layout":{"type":"default"}} -->
<div class="wp-block-group join__in"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Do you help people sleep?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>List your practice, set your hours and answer requests from one workspace.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-specialists/' ) ); ?>">List your practice</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
