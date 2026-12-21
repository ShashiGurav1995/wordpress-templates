<?php defined('ABSPATH') || exit;
$dl_view = dl_page();
$logged = is_user_logged_in();
$start = dl_url($logged ? 'dashboard':'signup');
$start_label = $logged ? 'Dashboard' : 'Get started free';
$marketing = in_array($dl_view,['home','pricing','compare','other'],true);
function dl_logo() { ?>
<a class="logo" href="<?=esc_url(home_url('/'))?>"><img width="46" height="41" src="<?=esc_url(dl_asset('mark.svg'))?>" alt="">Dishlark</a>
<?php }
function dl_icon($icon) {
    $paths = [
        'down'=>'M6 9l6 6 6-6',
        'arrow'=>'M4 12h16m-7-7 7 7-7 7',
        'check'=>'m5 12 4 4L19 6',
        'menu'=>'M3 6h18M3 12h18M3 18h18',
        'close'=>'m6 6 12 12M6 18 18 6',
        'ticket'=>'M5 21V3l3 2 4-2 4 2 3-2v18l-3-2-4 2-4-2-3 2ZM9 9h6m-6 4h4',
        'play'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM10 8.5l5.5 3.5-5.5 3.5z',
        'qr'=>'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zm11 0v3h3v4m4-7v3m0 4h.01M14 21h.01',
        'people'=>'M15 21v-2a6 6 0 0 0-12 0v2m10-14a4 4 0 1 1-8 0 4 4 0 1 1 8 0Zm4-4a4 4 0 0 1 0 8m1 3q4 1 4 7',
        'bell'=>'M4 17h16c-2-2-2-4-2-8a6 6 0 0 0-12 0c0 4 0 6-2 8Zm6 3q2 3 4 0',
    ];
    echo '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="'.$paths[$icon].'"/></svg>';
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?=esc_url(dl_asset('dm-sans.woff2'))?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?></head>
<body <?php body_class('view-'.$dl_view); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-head"><div class="wrap head-inner">
<?php dl_logo();
if ($marketing): ?>
<button class="toggle" aria-expanded="false" aria-controls="nav" aria-label="Menu"><?php dl_icon('menu'); dl_icon('close'); ?></button>
<nav id="nav">
<div class="nav-main">
<details class="dropdown"><summary>Product <?php dl_icon('down'); ?></summary>
<div><a href="<?=esc_url(home_url('/#menus'))?>"><?php dl_icon('qr'); ?> Digital menus</a>
<a href="<?=esc_url(home_url('/#orders'))?>"><?php dl_icon('ticket'); ?> Order management</a>
<a href="<?=esc_url(home_url('/#team'))?>"><?php dl_icon('people'); ?> Team permissions</a></div></details>
<a href="<?=esc_url(home_url('/#how'))?>">How it works</a>
<a href="<?=esc_url(dl_url('pricing'))?>">Pricing</a>
<details class="dropdown"><summary>Resources <?php dl_icon('down'); ?></summary>
<div><a href="<?=esc_url(dl_url('demo'))?>">Interactive demo</a><a href="<?=esc_url(dl_url('compare'))?>">QR vs paper menus</a>
<a href="<?=esc_url(home_url('/#faq'))?>">FAQs</a></div></details>
</div>
<div class="actions">
<a href="<?=esc_url($logged ? wp_logout_url(home_url('/')) : dl_url('login'))?>"><?=$logged ? 'Log out':'Log in'?></a>
<a class="btn small" href="<?=esc_url($start)?>"><?=$start_label?></a></div></nav>
<?php elseif ($dl_view==='dashboard'): ?><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a>
<?php elseif ($dl_view==='demo'): ?><a class="btn small" href="<?=esc_url($start)?>"><?=$start_label?></a>
<?php elseif ($dl_view!=='menu'): ?><a href="<?=esc_url(home_url('/'))?>">Back to home</a><?php endif; ?>
</div></header>
<main id="main">
<?php if ($dl_view==='home') require __DIR__.'/landing.php';
elseif ($dl_view==='pricing' || $dl_view==='compare') require __DIR__.'/plans.php';
elseif (in_array($dl_view,['signup','login','dashboard','menu','demo'],true)) require __DIR__.'/workspace.php';
else { ?>
<article class="wrap prose"><?php if(have_posts()): while(have_posts()): the_post(); the_title('<h1>','</h1>'); the_content(); endwhile; else: ?>
<h1>Page not found</h1><a class="btn" href="<?=esc_url(home_url('/'))?>">Go home</a><?php endif;?></article>
<?php } ?>
</main>
<?php if ($marketing): ?>
<footer><div class="wrap"><?php dl_logo(); ?><a href="<?=esc_url(dl_url('pricing'))?>">Pricing</a><a href="<?=esc_url(dl_url('demo'))?>">Try demo</a><a href="<?=esc_url(dl_url('compare'))?>">Compare menus</a><a href="<?=esc_url(home_url('/#faq'))?>">FAQs</a><span>© <?=esc_html(wp_date('Y'))?> Dishlark</span></div></footer>
<?php endif; ?>
<div id="toast" role="status"></div>
<?php wp_footer(); ?></body></html>
