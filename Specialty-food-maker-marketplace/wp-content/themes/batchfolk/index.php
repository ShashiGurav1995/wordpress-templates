<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?=bf_asset('mark.svg')?>">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open();
if(!function_exists('bf_types')) wp_die('Activate Batchfolk Market in WordPress Plugins to display the marketplace.'); ?>
<a class="skip" href="#main">Skip to content</a>
<header><div class="wrap bar">
    <button class="hamburger" aria-label="Menu" aria-expanded="false"><?=bf_icon('menu')?></button>
    <?php bf_brand(); ?>
    <nav id="navigation">
        <details><summary>Shop <?=bf_icon('down')?></summary>
            <div class="menu"><a href="<?=bf_url('shop/')?>">Shop all foods</a>
            <?php foreach(bf_categories() as $i=>$cat): ?><a href="<?=bf_url('shop/?kind='.$i)?>"><?=esc_html($cat)?></a><?php endforeach; ?>
            <a href="<?=bf_url('compare/')?>">Compare prices</a></div>
        </details>
        <a href="<?=bf_url('makers/')?>">Our makers</a>
        <a class="mobile" href="<?=bf_url('account/?mode=sell')?>">Sell on Batchfolk</a>
        <a class="mobile" href="<?=bf_url('our-story/')?>">Our story</a>
    </nav>
    <form class="search" action="<?=bf_url('shop/')?>" role="search">
        <button aria-label="Search"><?=bf_icon('search')?></button>
        <input name="q" type="search" placeholder="Search foods, makers, and more" aria-label="Search foods and makers" value="<?=esc_attr(bf_query('q'))?>">
    </form>
    <a class="sell" href="<?=bf_url('account/?mode=sell')?>"><?=is_user_logged_in() && bf_my_maker(get_current_user_id())?'Maker dashboard':'Sell on Batchfolk'?></a>
    <div class="tools">
        <a href="<?=bf_url('saved/')?>" aria-label="Saved foods"><?=bf_icon('heart')?></a>
        <a href="<?=bf_url('account/')?>" aria-label="Account" title="Account"><?=bf_icon('user')?></a>
        <a href="<?=bf_url('bag/')?>" aria-label="Shopping bag"><?=bf_icon('bag')?><span id="count">0</span></a>
    </div>
</div></header>
<main id="main">
<?php $key='bf_flash_'.bf_query('flash');
if(bf_query('flash') && ($flash=get_transient($key))):
    delete_transient($key); ?>
    <div role="status" class="notice <?=$flash['error']?'error':''?>" <?=$flash['booked']?'data-booked':''?>><?=esc_html($flash['message'])?></div>
<?php endif;
if(is_front_page()) require __DIR__.'/home-content.php';
else { ?>
<div class="wrap inner">
<?php if(is_page('account')) require __DIR__.'/account.php';
elseif(is_singular(['bf_maker','bf_food'])) require __DIR__.'/detail.php';
elseif(is_page(['shop','makers','saved','compare','bag'])) require __DIR__.'/market.php';
elseif(is_page('our-story')){ ?>
<div class="detail"><img src="<?=bf_asset('figs.webp')?>" alt="Wildflower honey on fresh figs and toast"><section><h1>Our story</h1><p>Batchfolk brings the neighborhood farmers’ market online. Meet the baker behind your morning loaf, find out where your honey comes from, and arrange a pickup directly with the people who made it.</p><p>Start with a food or a maker. Add your picks to a bag and suggest a day. Each maker confirms their own pickup and payment arrangements in your inbox.</p><?php bf_link('makers/','Meet the makers'); ?></section></div>
<?php } elseif(is_404()){ ?><h1>We couldn’t find that page.</h1><?php bf_link('shop/','Back to the market'); }
else {while(have_posts()){the_post(); the_title('<h1>','</h1>'); the_content();}} ?>
</div>
<?php } ?>
</main>
<footer><div class="wrap row"><?php bf_brand(); ?><a href="<?=bf_url('our-story/')?>">Our story</a><a href="<?=bf_url('makers/')?>">Our makers</a><a href="<?=bf_url('compare/')?>">Pricing & reviews</a><a href="<?=bf_url('account/?mode=sell')?>">Sell on Batchfolk</a><small>© <?=wp_date('Y')?> Batchfolk</small></div></footer>
<div role="status" class="toast"></div>
<?php wp_footer(); ?></body></html>
