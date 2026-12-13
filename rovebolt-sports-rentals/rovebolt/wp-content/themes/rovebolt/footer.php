</main>
<footer><div class="wrap between"><a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=rv_asset('bolt.svg')?>" alt="">Rovebolt</a>
<?php if(function_exists('rb_types')): ?><nav><a href="<?=rv_link()?>#gear">Browse gear</a><a href="<?=rv_link('booking')?>">Booking guide</a><a href="<?=rv_link('rental-prices')?>">Compare prices</a><a href="<?=rv_link('rental-reviews')?>">Rental reviews</a></nav><?php endif;?></div>
<div class="wrap between"><small>© <?=esc_html(wp_date('Y'))?> Rovebolt · Colorado, USA</small><?php if(get_option('rb_demo')):?><small>Demo marketplace · Sample listings, owners and reviews are fictional.</small><?php endif;?></div></footer>
<div class="toast" role="status" hidden></div><?php wp_footer();?></body></html>
