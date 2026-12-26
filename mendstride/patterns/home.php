<?php
/**
 * Title: Home page
 * Slug: mendstride/home
 * Categories: mendstride
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sec hero","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec hero">
<!-- wp:group {"className":"hero-grid","layout":{"type":"default"}} --><div class="wp-block-group hero-grid">
<!-- wp:group {"className":"hero-copy","layout":{"type":"default"}} --><div class="wp-block-group hero-copy">
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Get back to moving well</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"lede"} --><p class="lede">Find a physiotherapist, see their next free time and request an appointment. You decide what they see before you meet.</p><!-- /wp:paragraph -->
<!-- wp:carekit/search /-->
</div><!-- /wp:group -->
<!-- wp:html -->
<div class="hero-figure" data-figure><svg viewBox="0 -36 560 636" role="img" aria-label="A figure bending and straightening a knee, with the joint angle measured"></svg><label class="hero-slide"><span>Bend the knee</span><input type="range" min="0" max="100" value="12" aria-label="Bend the knee"></label></div>
<!-- /wp:html -->
</div><!-- /wp:group -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec body-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec body-sec">
<!-- wp:heading --><h2 class="wp-block-heading">Where does it hurt?</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Tap the spot. You will see what a first visit covers and who treats it most.</p><!-- /wp:paragraph -->
<!-- wp:carekit/tool {"name":"bodymap"} /-->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec">
<!-- wp:heading --><h2 class="wp-block-heading">Physiotherapists with free times this week</h2><!-- /wp:heading -->
<!-- wp:carekit/featured {"count":3} /-->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/physiotherapists/' ) ); ?>">See all physiotherapists</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec walk-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec walk-sec">
<!-- wp:heading --><h2 class="wp-block-heading">From first request to last session</h2><!-- /wp:heading -->
<!-- wp:html -->
<div class="walk" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
<!-- /wp:html -->
<!-- wp:list {"ordered":true,"className":"walk-steps"} --><ol class="wp-block-list walk-steps"><!-- wp:list-item --><li><strong>Pick a time.</strong> Choose clinic, home or video and a free slot.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Share what you want.</strong> Tick each thing you are happy to pass on. Leave the rest.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Get a reply.</strong> The clinic confirms or suggests another time.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Keep going.</strong> Reminders, messages and your calendar stay in one private page.</li><!-- /wp:list-item --></ol><!-- /wp:list -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec see-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec see-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">You choose what the clinic sees</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Contact details are the only thing a clinic needs to reply. Everything else is off until you turn it on, and you can turn it off again later.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">How we keep it private</a></p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:html -->
<div class="see" data-see><div class="see-toggles"><label><input type="checkbox" checked disabled> Name and contact</label><label><input type="checkbox" data-see-key="health"> Health answers</label><label><input type="checkbox" data-see-key="map"> Body map note</label></div><div class="see-card" aria-live="polite"><p class="see-title">What the clinic sees</p><dl><div><dt>Name</dt><dd>Ritu S.</dd></div><div><dt>Phone</dt><dd>On file</dd></div><div data-see-row="health"><dt>Pain today</dt><dd>4 out of 10</dd></div><div data-see-row="health"><dt>Goal</dt><dd>Climb stairs without stopping</dd></div><div data-see-row="map"><dt>Body map</dt><dd>Knee, stiff, a few weeks</dd></div></dl></div></div>
<!-- /wp:html -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec clinic-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec clinic-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Run a clinic? Answer requests in one place</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>A shared queue for your team, with times, messages, private notes and a record of every permission.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/for-clinics/' ) ); ?>">List your clinic</a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See pricing</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:html -->
<div class="desk" role="img" aria-label="Example of the staff workspace with three requests"><div class="desk-tabs"><b>To answer 3</b><span>Confirmed 8</span><span>Completed 41</span></div><div class="desk-row on"><b>Ritu S.</b><span>Knee, clinic visit</span><em>Tue 10:30 am</em></div><div class="desk-row"><b>Joseph K.</b><span>Shoulder, video</span><em>Tue 4:00 pm</em></div><div class="desk-row"><b>Amrit P.</b><span>Back, home visit</span><em>Wed 9:45 am</em></div></div>
<!-- /wp:html -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec">
<!-- wp:heading --><h2 class="wp-block-heading">Browse by problem or city</h2><!-- /wp:heading -->
<!-- wp:carekit/links /-->
</section><!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sec faq-sec","layout":{"type":"constrained","contentSize":"1200px"}} --><section class="wp-block-group alignfull sec faq-sec">
<!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Before you book</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>More questions? <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a>.</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Do I need a doctor's referral?</summary><!-- wp:paragraph --><p>Often not, but rules and insurance terms differ. Ask the clinic in your request if you are claiming on insurance or have had recent surgery.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Is my appointment confirmed straight away?</summary><!-- wp:paragraph --><p>Your request holds the time while the clinic checks it. You get an email when they confirm or suggest another time.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>What should I wear?</summary><!-- wp:paragraph --><p>Clothes you can move in. For a knee or hip, bring shorts. For a shoulder, a loose vest helps.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>Can I cancel?</summary><!-- wp:paragraph --><p>Yes. Open your private page from the link in your email and press Cancel request. The time is freed at once.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
<!-- wp:details {"className":"is-faq"} --><details class="wp-block-details is-faq"><summary>What does it cost to use Mendstride?</summary><!-- wp:paragraph --><p>Patients pay the clinic for the visit. Requesting an appointment here is free.</p><!-- /wp:paragraph --></details><!-- /wp:details -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</section><!-- /wp:group -->
