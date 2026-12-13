<?php get_header(); ?>
<main class="wrap inner">
<a class="back" href="<?=esc_url(home_url('/#explore'))?>">← Explore chefs</a>
<?php if(is_page((int)get_option('tv_compare_page'))): ?>
<h1>Compare private chef prices and reviews</h1>
<p>Prices are in USD per guest. Multiply the rate by your party size for an estimate. Discuss ingredients, travel and any extras before confirming your booking.</p>
<div class="comparison">
<?php foreach(tv_chefs() as $chef): $c=tv_profile($chef); ?>
<a class="compare" href="<?=esc_url($c['url'])?>"><img src="<?=esc_url($c['img'])?>" alt=""><b><?=esc_html($c['name'])?></b>
<span><?=esc_html($c['cuisine'].' · '.$c['city'])?></span><span>2–<?=(int)$c['max']?> guests</span><?php tv_rating($c); ?>
<b>$<?=(int)$c['price']?> / guest</b><?=tv_icon('arrow')?></a>
<?php endforeach; ?>
</div>
<?php elseif (have_posts()): while(have_posts()): the_post(); ?>
<h1><?php the_title(); ?></h1>
<?php the_content(); endwhile; else: ?><h1>Page not found</h1><?php endif; ?>
</main>
<?php get_footer(); ?>
