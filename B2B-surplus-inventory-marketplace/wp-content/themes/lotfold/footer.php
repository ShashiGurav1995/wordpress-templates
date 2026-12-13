</main>
<footer><div class="wrap">
<div class="footnav"><?php lf_logo(); ?>
<div><b>Marketplace</b>
<a href="<?=lf_link('marketplace')?>">Browse lots</a>
<a href="<?=lf_link('sellers')?>">Find sellers</a>
<a href="<?=lf_link('sell')?>">Sell inventory</a></div>
<div><b>Buying</b>
<a href="<?=lf_link('pricing')?>">Wholesale pricing</a>
<a href="<?=lf_link('compare')?>">Compare lots</a>
<a href="<?=lf_link('booking')?>">Booking a lot</a></div>
<div><b>Community</b>
<a href="<?=lf_link('reviews')?>">Seller reviews</a>
<a href="<?=lf_link('how-it-works')?>">How it works</a>
<a href="<?=lf_link(is_user_logged_in()?'account':'sign-up')?>"><?=is_user_logged_in()?'My account':'Create account'?></a></div>
</div><div class="bottom"><span>© <?=esc_html(wp_date('Y'))?> Lotfold</span><span>B2B surplus inventory marketplace · USD</span></div>
</div></footer>
<div id="toast" role="status"></div>
<?php wp_footer(); ?>
</body></html>