<?php
/**
 * Title: Home page
 * Slug: kinporch/home
 * Categories: kinporch
 */
?>
<!-- wp:group {"className":"s hero","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s hero"><!-- wp:kinporch/porch /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s kinds","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s kinds"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">What kind of help is it?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>The names are confusing and the leaflets do not help. Here is what each one means and what it usually costs.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:kinporch/kinds /--></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s near","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s near"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">Ready for a first visit</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Three services with free times. A first visit is a chance to look around and ask questions. You are not signing anything.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/directory {"limit":3,"filters":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/care/' ) ); ?>">See all care services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s sums","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s sums"><!-- wp:group {"className":"two two--top","layout":{"type":"default"}} -->
<div class="wp-block-group two two--top"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Home, or a new home?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Move the sliders to see what help at home adds up to in a month, next to the usual price of assisted living.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"small"} -->
<p class="small">Rent, food and bills are part of an assisted living fee but not of home help. Count them before you decide.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:kinporch/cost /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s ask-them","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s ask-them"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"frame"} -->
<figure class="wp-block-image size-full frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hands.jpg' ) ); ?>" alt="Older hand holding a worn book"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Five questions for the first call</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"plainlist","ordered":true} -->
<ol class="wp-block-list plainlist"><!-- wp:list-item -->
<li>Who will come, and will it be the same person each week?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>What happens if they are ill or stuck in traffic?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>How are staff checked and trained?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>What costs extra: evenings, weekends, travel?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>How do I raise a problem, and who answers?</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/compare/' ) ); ?>">Compare services side by side</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s privacy-first","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s privacy-first"><!-- wp:group {"className":"two","layout":{"type":"default"}} -->
<div class="wp-block-group two"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Their life, their say</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Booking for a parent? Ask them first if you can. We only pass on health details when someone has agreed to it, and either of you can take it back.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Health questions are closed until you open them.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Each time someone opens a record, it is logged.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Answers are deleted after the retention period.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"frame"} -->
<figure class="wp-block-image size-full frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/smile.jpg' ) ); ?>" alt="Smiling older man with a white beard outdoors"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s say","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s say"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">What families say</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Only families who completed a visit can write a review.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:frontdesk/reviews {"limit":3,"summary":false} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">Read all reviews</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s guides","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s guides"><!-- wp:group {"className":"head","layout":{"type":"default"}} -->
<div class="wp-block-group head"><!-- wp:heading -->
<h2 class="wp-block-heading">For the kitchen table</h2>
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
<h2 class="wp-block-heading">Questions families ask</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"faq","layout":{"type":"default"}} -->
<div class="wp-block-group faq"><!-- wp:details -->
<details class="wp-block-details"><summary>Is a first visit free?</summary><!-- wp:paragraph -->
<p>Many services do not charge for it. The listing says so, or ask when you send your request.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>We do not know what we need. Where do we start?</summary><!-- wp:paragraph -->
<p>Book a care planning visit. A care manager looks at the whole situation and suggests a mix that fits, including things that cost nothing.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>Can I book for someone who lives in another city?</summary><!-- wp:paragraph -->
<p>Yes. Choose their city, put your own contact details on the form and pick who you are booking for.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary>What if I think an older person is being harmed or neglected?</summary><!-- wp:paragraph -->
<p>If someone is in danger now, call <?php echo esc_html( kinporch_word( 'emergency' ) ); ?>. If not, contact your local adult protective service. You do not need proof to ask for advice.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"s join","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group s join"><!-- wp:group {"className":"join__in","layout":{"type":"default"}} -->
<div class="wp-block-group join__in"><!-- wp:group {"className":"stack","layout":{"type":"default"}} -->
<div class="wp-block-group stack"><!-- wp:heading -->
<h2 class="wp-block-heading">Do you provide care?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Add your service, keep your free times up to date and answer families from one workspace. We check licences by hand.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-providers/' ) ); ?>">Add your service</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
