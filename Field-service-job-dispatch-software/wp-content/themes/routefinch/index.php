<?php defined('ABSPATH') || exit; ?>
<!DOCTYPE html>
<html <?php language_attributes()?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head()?></head>
<body <?php body_class()?>><?php wp_body_open();
if (!function_exists('rf_url')) {
    echo '<main class="wrap section"><h1>Routefinch</h1><p>Activate the Routefinch Dispatch plugin to finish setup.</p></main>';
} elseif (is_page('workspace')) {
    require __DIR__.'/workspace.php';
} elseif (is_page(['login','signup','request-service'])) {
    require __DIR__.'/account.php';
} else {
    $trades=['HVAC'=>'wind','Plumbing'=>'droplets','Electrical'=>'zap','Landscaping'=>'trees','Cleaning'=>'sparkles','Handyman'=>'hammer'];
?>
<header class="site"><div class="wrap bar">
    <?php fin_logo()?>
    <nav id="navigation" aria-label="Main">
        <details><summary>Product <?php fin_icon('chevron-down',15)?></summary><div class="drop">
            <a href="<?=fin_link()?>#workflow"><?php fin_icon('layout-dashboard')?>Dispatch board</a>
            <a href="<?=fin_link('booking')?>"><?php fin_icon('calendar-days')?>Online booking</a>
            <button data-tour><?php fin_icon('circle-play')?>Product tour</button>
        </div></details>
        <details><summary>Industries <?php fin_icon('chevron-down',15)?></summary><div class="drop">
        <?php foreach($trades as $trade=>$icon):?><a href="<?=fin_link()?>#<?=strtolower($trade)?>" data-trade="<?=esc_attr($trade)?>"><?php fin_icon($icon)?><?=$trade?></a><?php endforeach?>
        </div></details>
        <a href="<?=fin_link('pricing')?>">Pricing</a>
        <details><summary>Resources <?php fin_icon('chevron-down',15)?></summary><div class="drop">
            <a href="<?=fin_link('compare')?>"><?php fin_icon('panels-top-left')?>Compare tools</a>
            <a href="<?=fin_link()?>#faq"><?php fin_icon('circle-help')?>FAQs</a>
        </div></details>
        <?php if (!is_user_logged_in()):?><a class="mobile" href="<?=fin_link('login')?>">Log in</a><?php endif?>
    </nav>
    <div class="row account"><?php if(!is_user_logged_in()):?><a href="<?=fin_link('login')?>">Log in</a><?php endif; fin_cta()?></div>
    <button class="mobile" aria-controls="navigation" aria-expanded="false" aria-label="Navigation"><?php fin_icon('menu',27)?></button>
</div></header>
<main>
<?php if (is_front_page()) require __DIR__.'/home-view.php';
elseif (is_page(['pricing','compare','booking'])) require __DIR__.'/product.php';
else { ?><article class="wrap section"><h1><?=is_404()?'Page not found':esc_html(get_the_title())?></h1><?php if(is_404()):?><a href="<?=fin_link()?>">Return home</a><?php else: while(have_posts()){the_post();the_content();} endif;?></article><?php } ?>
</main>
<footer><div class="wrap bar"><?php fin_logo()?><a href="<?=fin_link('booking')?>">Booking</a><a href="<?=fin_link('pricing')?>">Pricing</a><a href="<?=fin_link('compare')?>">Compare</a><a href="<?=fin_link()?>#faq">FAQs</a><small>© <?=wp_date('Y')?> Routefinch</small></div></footer>
<dialog id="tour" aria-labelledby="tour-title">
    <button class="close" aria-label="Close tour" data-close><?php fin_icon('x')?></button>
    <span class="eyebrow">Product tour</span>
    <h2 id="tour-title">Book a service visit</h2>
    <p id="tour-copy"></p>
    <div class="tour-demo"></div>
    <div class="bar"><button id="back" class="btn outline">Back</button><span id="counter"></span><button class="btn" id="forward">Next</button></div>
</dialog>
<?php } wp_footer(); ?></body></html>
