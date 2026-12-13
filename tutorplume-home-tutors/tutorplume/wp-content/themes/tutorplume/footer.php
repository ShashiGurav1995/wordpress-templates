</main>
<footer><div class="wrap">
<div class="between">
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=pl_asset('mark.svg')?>" width="40" height="40" alt="">Tutorplume</a>
<?php if(function_exists('tp_types')): ?>
<nav><a href="<?=pl_link()?>">Find tutors</a><a href="<?=pl_link('booking')?>">Booking guide</a><a href="<?=pl_link('tutor-prices')?>">Compare prices</a><a href="<?=pl_link('tutor-reviews')?>">Tutor reviews</a></nav>
<?php endif;?>
</div>
<div class="between muted"><small>© <?=esc_html(wp_date('Y'))?> Tutorplume · London, UK</small>
<?php if(get_option('tp_demo')): ?><small>Demo site · Sample profiles, verification badges and reviews are illustrative.</small><?php endif; ?></div>
</div></footer>
<div class="toast" role="status" hidden></div>
<?php wp_footer(); ?></body></html>
