<?php defined('ABSPATH') || exit; ?>
<!DOCTYPE html><html <?php language_attributes()?>>
<head><meta charset="<?php bloginfo('charset')?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head()?></head>
<body <?php body_class()?>><?php wp_body_open();
if (!function_exists('bl_url')) {
    echo '<main class="wrap section"><h1>Branchlume</h1><p>Activate Branchlume Operations to finish setup.</p></main>';
} elseif(is_page('workspace')) {
    require __DIR__.'/workspace.php';
} elseif(is_page(['signup','login'])) {
    require __DIR__.'/account.php';
} else { ?>
<header class="site"><div class="bar wrap">
    <?php lume_logo()?>
    <nav id="navigation" aria-label="Main">
        <details><summary>Product <?php lume_icon('chevron-down',15)?></summary><div class="dropdown"><?php
            lume_nav_item('demo','Interactive demo','layout-dashboard');
            lume_nav_item('checklists','Location checklists','clipboard-check');
            lume_nav_item('','Issue tracking','flag','#workflow');
        ?></div></details>
        <details><summary>Solutions <?php lume_icon('chevron-down',15)?></summary><div class="dropdown"><?php
            lume_nav_item('','Franchise owners','building-2','#owners');
            lume_nav_item('','Operations managers','gauge','#managers');
            lume_nav_item('','Location leads','store','#leads');
        ?></div></details>
        <a href="<?=lume_link('pricing')?>">Pricing</a>
        <details><summary>Resources <?php lume_icon('chevron-down',15)?></summary><div class="dropdown"><?php
            lume_nav_item('compare','Compare tools','panels-top-left');
            lume_nav_item('checklists','Checklist guide','book-open');
            lume_nav_item('','FAQs','circle-help','#faq');
        ?></div></details>
        <?php if(!is_user_logged_in()):?><a class="mobile-login" href="<?=lume_link('login')?>">Log in</a><?php endif?>
    </nav>
    <div class="row account"><?php if(!is_user_logged_in()):?><a href="<?=lume_link('login')?>">Log in</a><?php endif; lume_cta()?></div>
    <button id="mobile-menu" aria-controls="navigation" aria-expanded="false" aria-label="Main menu"><?php lume_icon('menu',26)?></button>
</div></header>
<main>
<?php if(is_front_page()) require __DIR__.'/home-view.php';
elseif(is_page(['pricing','compare','demo','checklists'])) require __DIR__.'/product.php';
else { ?><article class="wrap section"><h1><?=is_404()?'Page not found':esc_html(get_the_title())?></h1><?php if(is_404()):?><a href="<?=lume_link()?>">Return home</a><?php else: while(have_posts()){the_post();the_content();} endif;?></article><?php } ?>
</main>
<footer><div class="bar wrap"><?php lume_logo()?><a href="<?=lume_link('demo')?>">Demo</a><a href="<?=lume_link('checklists')?>">Checklists</a><a href="<?=lume_link('pricing')?>">Pricing</a><a href="<?=lume_link('compare')?>">Compare</a><small>© <?=wp_date('Y')?> Branchlume</small></div></footer>
<?php } wp_footer(); ?></body></html>
