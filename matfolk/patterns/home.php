<?php
/**
 * Title: Home page
 * Slug: matfolk/home
 * Categories: matfolk
 */
?>
<!-- wp:group {"className":"s hero","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s hero"><!-- wp:group {"className":"hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group hero__copy"><!-- wp:heading {"level":1,"className":"stretch"} -->
<h1 class="wp-block-heading stretch">Find your teacher</h1>
<!-- /wp:heading -->
<!-- wp:group {"className":"hero__side stack","layout":{"type":"default"}} -->
<div class="wp-block-group hero__side stack"><!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Every mat on this floor is a yoga teacher near you. Roll one out to see their style, their price and when they next have room.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/teachers/' ) ); ?>">See all teachers</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">This week’s classes</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:matfolk/floor /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s pace","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s pace"><!-- wp:matfolk/pace /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s week","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s week"><!-- wp:group {"className":"week__in","layout":{"type":"default"}} -->
<div class="wp-block-group week__in"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">On this week</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Small groups, one-off sessions and short courses. Places are limited to what the room can hold.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/classes {"limit":5,"filters":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">Open the full timetable</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s strip","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s strip"><!-- wp:group {"className":"strip__in bleed","layout":{"type":"default"}} -->
<div class="wp-block-group strip__in bleed"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/sea.jpg' ) ); ?>" alt="Woman in a crescent lunge on a rock by the sea"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/studio.jpg' ) ); ?>" alt="White studio with tall plants and floor cushions"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/class.jpg' ) ); ?>" alt="Four people in three-legged dog on mats outdoors"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/bowl.jpg' ) ); ?>" alt="Teacher holding a brass singing bowl"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hall.jpg' ) ); ?>" alt="Person in a headstand in an open wooden hall"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s choose","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s choose"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Choosing between two?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tick “Compare” on any teacher and see them next to each other: training, price, languages, group size and the next free time.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/compare/' ) ); ?>">Compare teachers</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">What a class costs</h2>
<!-- /wp:heading -->
<!-- wp:frontdesk/prices {"limit":4} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">See the price guide</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s say","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s say"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">From people who have rolled out a mat</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Reviews only come from people whose class or session was marked as completed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/reviews {"limit":3,"summary":false} /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s care","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s care"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"care__img"} -->
<figure class="wp-block-image size-full care__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/feet.jpg' ) ); ?>" alt="Bare feet standing on a green yoga mat in morning light"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Tell them about the knee</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>An old injury, a pregnancy, a shoulder that clicks: your teacher can adapt if they know. You decide whether to share it, and you can take it back.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Health questions stay shut until you open them.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Only your teacher and the coordinators can read the answers.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>They are deleted after your class.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/timetable/' ) ); ?>">Book a class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s guides","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s guides"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Before your first class</h2>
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
<h2 class="wp-block-heading">Good questions</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>I am not flexible. Can I still come?</summary><!-- wp:paragraph -->
<p>Yes. Pick a beginner class or a slow style such as hatha, restorative or yin, and tell the teacher it is your first time.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>What do I bring?</summary><!-- wp:paragraph -->
<p>Comfortable clothes and water. Most studios lend mats. The class page says if you need your own.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can I do yoga if I have an injury or a health condition?</summary><!-- wp:paragraph -->
<p>Ask your doctor or physiotherapist first, then tell your teacher before class. Stop if anything hurts.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>How do I know a teacher is trained?</summary><!-- wp:paragraph -->
<p>Each profile lists their training and certificate number. We look at the certificate before the listing goes live.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s join","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s join"><!-- wp:group {"className":"join__in","layout":{"type":"default"}} -->
<div class="wp-block-group join__in"><!-- wp:heading -->
<h2 class="wp-block-heading">Do you teach?</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:paragraph -->
<p>Put your mat on the floor. List your classes, take requests and keep your notes in one place.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-teachers/' ) ); ?>">List your classes</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
