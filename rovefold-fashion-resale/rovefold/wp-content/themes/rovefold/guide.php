<?php $page=rv_page(); ?>
<div class="guide">
<div class="eyebrow"><?= rv_icon('spark',18) ?> Independent fashion resale marketplace</div>
<h1><?= esc_html(RF_PAGES[$page]) ?></h1>
<?php if ($page==='pricing'): ?>
<p>Rovefold shows each seller’s asking price in US dollars. Creating an account, listing a piece and requesting a reservation are free. Rovefold takes no commission.</p>
<h2>What will I pay?</h2>
<p>For a $70 sweater and $8 shipping, the total you arrange with the seller is $78 before any applicable taxes. Confirm the full amount, shipping method and return terms in Messages before you agree.</p>
<h2>Setting your price</h2>
<p>Compare pieces with a similar brand, material and condition. Include photos and measurements, and describe alterations or wear that might affect value.</p>
<a class="btn" href="<?= rv_link('compare') ?>">Compare pieces <?= rv_icon('arrow') ?></a>
<?php elseif ($page==='booking'): ?>
<h2>1. Ask about the piece</h2><p>Check the size and condition on the listing. Log in and ask the seller about measurements, delivery or a pickup time.</p>
<h2>2. Request a reservation</h2><p>Send your request from the listing or an open enquiry. The piece stays available until the seller accepts. Once reserved, it disappears from the shopping feed. Either person can cancel an active hold from Messages.</p>
<h2>3. Arrange the handoff</h2><p>Agree on delivery and payment directly with the seller. Rovefold does not process payments or provide escrow. Once the seller marks the sale complete, you can rate your experience in Messages.</p>
<a class="btn" href="<?= rv_link('shop') ?>">Browse pieces <?= rv_icon('arrow') ?></a>
<?php else: ?>
<p>Buyers can leave one rating per completed reservation. An administrator checks each review before publication.</p>
<?php rv_reviews(); endif; ?></div>
