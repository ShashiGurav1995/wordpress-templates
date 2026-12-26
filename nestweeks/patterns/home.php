<?php
/**
 * Title: Home page
 * Slug: nestweeks/home
 * Categories: nestweeks
 */
?>
<!-- wp:group {"className":"s hero","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s hero"><!-- wp:nestweeks/weeks /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s plan","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s plan"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">What to take, and when</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Each bar shows the weeks a class suits best. These are guides, not rules. Ask your midwife or doctor if you are unsure.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:nestweeks/planner /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s next","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s next"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Starting soon</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Bring a partner, a friend or your mum. Two places are easy to book together.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/classes {"limit":4,"filters":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">See every class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s who","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s who"><!-- wp:group {"className":"two two--who","layout":{"type":"default"}} -->
<div class="wp-block-group two two--who"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Taught by people who have caught babies</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Midwives, physiotherapists and feeding specialists. We check each registration before a teacher goes on the timetable.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/teachers/' ) ); ?>">Meet the teachers</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:nestweeks/faces /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s two-up","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s two-up"><!-- wp:group {"className":"mosaic","layout":{"type":"default"}} -->
<div class="wp-block-group mosaic"><!-- wp:group {"className":"tile tile--photo","layout":{"type":"default"}} -->
<div class="wp-block-group tile tile--photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/family.jpg' ) ); ?>" alt="Parents lifting a laughing toddler"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tile tile--butter stack","layout":{"type":"default"}} -->
<div class="wp-block-group tile tile--butter stack"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Your partner is not a spare part</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Every birth class has jobs for two: timing, back pressure, asking the questions you forget.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tile tile--leaf stack","layout":{"type":"default"}} -->
<div class="wp-block-group tile tile--leaf stack"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Miss one? Catch the next</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>If you are unwell, tell your teacher from your booking page. Most courses run again within weeks.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tile tile--photo","layout":{"type":"default"}} -->
<div class="wp-block-group tile tile--photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/toys.jpg' ) ); ?>" alt="Three crocheted rabbits in a row"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s share","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s share"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"blob"} -->
<figure class="wp-block-image size-full blob"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/dad.jpg' ) ); ?>" alt="Father holding his small daughter’s hands in an autumn park"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">You choose what we know</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Your week helps us place you in the right class. Anything else, such as a previous birth or a condition, is up to you.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Health questions open only when you switch them on.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Answers are encrypted and deleted after your course.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Withdraw at any time and they are gone at once.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">Find a class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s cost","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s cost"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">What classes cost</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Some hospitals run free classes. Ask your midwife first, then use this to compare the rest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">Open the price guide</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/prices {"limit":5} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s say","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s say"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Parents who have been</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Reviews are only open to people whose booking was marked as completed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/reviews {"limit":3,"summary":false} /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s guides","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s guides"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Read with your feet up</h2>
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

<!-- wp:group {"className":"s ask","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s ask"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions people ask</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>When should I start birth classes?</summary><!-- wp:paragraph -->
<p>Many parents take a birth preparation course between about weeks 28 and 36, so it is fresh. Book earlier, because small groups fill up.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can I come alone?</summary><!-- wp:paragraph -->
<p>Of course. Tell us when you book and the teacher will pair you up for partner exercises, or skip them.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Is exercise in pregnancy safe?</summary><!-- wp:paragraph -->
<p>For most healthy pregnancies, yes, but check with your midwife or doctor before you start. Stop and get advice if you have bleeding, pain, dizziness or fluid leaking.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Who do I call if something feels wrong?</summary><!-- wp:paragraph -->
<p>Your midwife or maternity unit, straight away, day or night. Do not wait for a class. In an emergency, call <?php echo esc_html( nestweeks_word( 'emergency' ) ); ?>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s join","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s join"><!-- wp:group {"className":"join__in","layout":{"type":"default"}} -->
<div class="wp-block-group join__in"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Do you teach parents?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Put your course on the timetable, set the number of places and answer questions in one workspace.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-teachers/' ) ); ?>">Add your class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
