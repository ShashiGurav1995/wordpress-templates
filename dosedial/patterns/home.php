<?php
/**
 * Title: Home page
 * Slug: dosedial/home
 * Categories: dosedial
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sec hero","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec hero">
<!-- wp:group {"className":"hero-grid","layout":{"type":"default"}} --><div class="wp-block-group hero-grid">
<!-- wp:group {"className":"hero-copy","layout":{"type":"default"}} --><div class="wp-block-group hero-copy">
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Know what is due and when it runs out</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"lede"} --><p class="lede">Put your medicines on one dial. Mark each dose, get reminders and ask your pharmacy for more before the strip is empty.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/medicines/' ) ); ?>">Set up my medicines</a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/pharmacies/' ) ); ?>">Find a pharmacy</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
<!-- wp:paragraph {"className":"hero-small"} --><p class="hero-small">Works without an account.</p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:carekit/tool {"name":"meds","view":"hero"} /-->
</div><!-- /wp:group -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec strip-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec strip-sec">
<!-- wp:html -->
<div class="strip" data-strip role="group" aria-label="A strip of seven pills. Press one to pop it."></div>
<!-- /wp:html -->
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">A refill date for every strip</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Enter how many you have. Dosedial counts down as you mark doses and tells you the day to ask for more, with five days to spare.</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:html -->
<div class="count" data-count aria-live="polite"><p class="count-num"><b>7</b> days left</p><p class="count-by">Ask for a refill in 2 days.</p></div>
<!-- /wp:html -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec">
<!-- wp:heading --><h2 class="wp-block-heading">Three ways to be reminded</h2><!-- /wp:heading -->
<!-- wp:table {"className":"ways"} --><figure class="wp-block-table ways"><table class="has-fixed-layout"><thead><tr><th></th><th>Your calendar</th><th>Email</th><th>The dial</th></tr></thead><tbody><tr><td>How it reaches you</td><td>Phone alarm from your own calendar</td><td>A short email at dose time</td><td>Open the page and look</td></tr><tr><td>Needs an account</td><td>No</td><td>Yes</td><td>No</td></tr><tr><td>Works offline</td><td>Yes, once added</td><td>No</td><td>No</td></tr><tr><td>Says the medicine name</td><td>Never</td><td>Never</td><td>Yes, on your screen only</td></tr></tbody></table></figure><!-- /wp:table -->
<!-- wp:paragraph {"className":"ck-muted"} --><p class="ck-muted">Reminder emails and calendar entries stay general on purpose, in case someone else sees your phone.</p><!-- /wp:paragraph -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec pharm-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec pharm-sec">
<!-- wp:heading --><h2 class="wp-block-heading">Pharmacies that deliver or keep it ready</h2><!-- /wp:heading -->
<!-- wp:carekit/search /-->
<!-- wp:carekit/featured {"count":3} /-->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/pharmacies/' ) ); ?>">See all pharmacies</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec rx-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec rx-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:html -->
<div class="rx" role="img" aria-label="Example pharmacy label showing a refill request"><div class="rx-top">Refill request</div><dl><div><dt>For</dt><dd>S. Iyer</dd></div><div><dt>Collect</dt><dd>Tomorrow, 5:30 pm</dd></div><div><dt>List attached</dt><dd>3 medicines</dd></div><div><dt>Prescription</dt><dd>Will show at pickup</dd></div></dl><p class="rx-stamp">Ready</p></div>
<!-- /wp:html -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Ask once, not three phone calls</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Attach your list, choose pickup or delivery and pick a time. The pharmacist replies in the same place if something is out of stock or needs a new prescription.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>Prescription medicines still need a valid prescription. The pharmacy will ask to see it.</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec care-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec care-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Looking after someone else?</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Print a clean list for the fridge, a hospital bag or a new doctor. It has names, amounts, times and what is left.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/medicines/' ) ); ?>">Make a list</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:html -->
<div class="fridge" aria-hidden="true"><p class="fridge-h">Amma, every day</p><ul><li><b>8:00 am</b><span>Morning tablet, 1, after food</span></li><li><b>2:00 pm</b><span>Vitamin D, 1</span></li><li><b>9:00 pm</b><span>Night tablet, 1</span></li></ul></div>
<!-- /wp:html -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec faq-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec faq-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Good to know</h2><!-- /wp:heading -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Does Dosedial tell me what to take?</summary><!-- wp:paragraph --><p>No. You copy the details from your prescription or label. Ask your pharmacist if anything is unclear.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>What if I miss a dose?</summary><!-- wp:paragraph --><p>Check the leaflet or ask your pharmacist. The right answer depends on the medicine, so we do not guess.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Where is my list stored?</summary><!-- wp:paragraph --><p>In your browser if you are signed out. Encrypted on your account if you sign in.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Can a pharmacy see my list?</summary><!-- wp:paragraph --><p>Only if you attach it to a request. You can take it back from your private page.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Will alarms ring if my phone is on silent?</summary><!-- wp:paragraph --><p>Calendar alerts follow your phone settings. Set an alarm sound for your calendar app if you need one.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec">
<!-- wp:heading --><h2 class="wp-block-heading">Browse pharmacies by service or city</h2><!-- /wp:heading -->
<!-- wp:carekit/links /-->
</section><!-- /wp:group -->
