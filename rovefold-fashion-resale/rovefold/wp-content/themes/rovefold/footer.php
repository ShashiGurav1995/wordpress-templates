</main>
<footer><div class="wrap foot">
<div><?php rv_brand(); ?><p>Independent fashion resale</p></div>
<?php if (function_exists('rf_url')): ?>
<div><b>Marketplace</b><a href="<?= rv_link('shop') ?>">Shop all</a><a href="<?= rv_link('sellers') ?>">Sellers</a><a href="<?= rv_link('compare') ?>">Compare pieces</a></div>
<div><b>How it works</b><a href="<?= rv_link('booking') ?>">Booking a reservation</a><a href="<?= rv_link('pricing') ?>">Pricing &amp; fees</a><a href="<?= rv_link('reviews') ?>">Seller reviews</a></div>
<div><b>Rovefold</b><a href="<?= rv_link('sell') ?>">Start selling</a><a href="<?= rv_link(is_user_logged_in()?'account':'join') ?>"><?= is_user_logged_in()?'My account':'Sign up' ?></a><a href="<?= rv_link('inbox') ?>">Messages</a></div>
<?php endif; ?>
</div></footer>
<div class="toast" role="status" hidden></div>
<?php wp_footer(); ?></body></html>
