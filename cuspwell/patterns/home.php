<?php
/**
 * Title: Home page
 * Slug: cuspwell/home
 * Categories: cuspwell
 */
?>
<!-- wp:group {"className":"s hero","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s hero"><!-- wp:group {"className":"hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group hero__in"><!-- wp:group {"className":"hero__copy stack","layout":{"type":"default"}} -->
<div class="wp-block-group hero__copy stack"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Tap the tooth that bothers you</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">See what people usually have done there, what it tends to cost, and which dentists have a free chair this week.</p>
<!-- /wp:paragraph -->
<!-- wp:frontdesk/search {"button":"See free times"} /--></div>
<!-- /wp:group -->
<!-- wp:cuspwell/arch /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s week","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s week"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Free this week</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Three dentists with open times. Pick one and send a request. They reply to confirm.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/directory {"limit":3,"filters":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/dentists/' ) ); ?>">See all dentists</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s pricey","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s pricey"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Know the price before you sit down</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>The bar shows the usual range. A dentist can only give you a firm price after looking, but you should never be surprised by the size of it.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/prices/' ) ); ?>">Open the price guide</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"arch-photo"} -->
<figure class="wp-block-image size-full arch-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/waiting.jpg' ) ); ?>" alt="Clinic reception with green velvet seats and arched mirrors"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/prices {"limit":6} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s proof","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s proof"><!-- wp:group {"className":"smiles","layout":{"type":"default"}} -->
<div class="wp-block-group smiles"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm sm--1"} -->
<figure class="wp-block-image size-full sm sm--1"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/smile-1.jpg' ) ); ?>" alt="Laughing woman with round glasses"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm sm--2"} -->
<figure class="wp-block-image size-full sm sm--2"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/smile-2.jpg' ) ); ?>" alt="Smiling woman with short red hair"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm sm--3"} -->
<figure class="wp-block-image size-full sm sm--3"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/smile-3.jpg' ) ); ?>" alt="Smiling woman with curly dark hair"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm sm--4"} -->
<figure class="wp-block-image size-full sm sm--4"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/smile-4.jpg' ) ); ?>" alt="Woman with a fringe, laughing"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"head head--mid","layout":{"type":"default"}} -->
<div class="wp-block-group head head--mid"><!-- wp:heading -->
<h2 class="wp-block-heading">Reviews you can trace to a visit</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Nobody can review a dentist here until the clinic marks their appointment as completed. Low scores stay up.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/reviews {"limit":3,"summary":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">Read all reviews</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s visit","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s visit"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Tell the clinic as much or as little as you like</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Allergies, medicines, nerves about needles: sharing them early helps your dentist prepare. It is never a condition for getting an appointment.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"ticks"} -->
<ul class="wp-block-list ticks"><!-- wp:list-item -->
<li>Health questions stay closed until you turn them on.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Your answers are encrypted, and deleted after the visit.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Change your mind later and they are gone straight away.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:cuspwell/card /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s guides","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s guides"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Before you decide</h2>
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
<h2 class="wp-block-heading">Questions people ask first</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>Does it cost anything to book?</summary><!-- wp:paragraph -->
<p>No. Sending a request is free. You pay the clinic for treatment, the way you normally would.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Is my time confirmed as soon as I send the request?</summary><!-- wp:paragraph -->
<p>Not yet. The time is held for you, and the clinic replies to confirm it or suggest another. You get an email either way.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>What if I am in a lot of pain?</summary><!-- wp:paragraph -->
<p>Look for a dentist with a free time today and say so in your note. If your face is swelling, you have a fever, or you find it hard to breathe or swallow, do not wait for a reply: call <?php echo esc_html( cuspwell_word( 'emergency' ) ); ?>.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can I book for my child or a parent?</summary><!-- wp:paragraph -->
<p>Yes. Choose “Someone I care for” on the booking form and give your own contact details.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s join","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s join"><!-- wp:group {"className":"join__in","layout":{"type":"default"}} -->
<div class="wp-block-group join__in"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Run a dental clinic?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>List your chairs, set your hours and answer requests from one workspace. A person checks every registration number before a listing goes live.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-dentists/' ) ); ?>">List your clinic</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
