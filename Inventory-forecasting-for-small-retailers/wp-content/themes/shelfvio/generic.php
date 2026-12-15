<?php
defined('ABSPATH') || exit;
if(is_404() || !have_posts()):?>
<section class="page-hero"><div class="wrap narrow center">
    <p class="big-num">404</p><h1>This shelf is empty</h1>
    <p class="lede">The page you are looking for has moved or never existed.</p>
    <div class="cta-row center"><a class="btn" href="<?=esc_url(home_url('/'))?>">Go home</a><a class="btn ghost" href="<?=esc_url(svp_url('reorder-point-calculator'))?>">Try the calculator</a></div>
</div></section>
<?php return; endif;
while(have_posts()):the_post();?>
<section class="page-hero"><div class="wrap narrow"><h1 class="reveal"><?php the_title()?></h1></div></section>
<section class="section pt0"><div class="wrap narrow prose"><?php the_content()?></div></section>
<?php endwhile;
