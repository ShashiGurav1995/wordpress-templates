<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open();
if (!function_exists('cv_url')) : ?>
<main class="wrap section"><h1>Cratevale</h1><p>Activate the Cratevale CRM companion plugin to finish setup.</p></main>
<?php elseif (is_page('workspace')) : require __DIR__.'/workspace.php';
elseif (is_page(['login','signup','join'])) : require __DIR__.'/account.php';
else : ?>
<a href="#main" class="skip">Skip to content</a>
<header class="top"><div class="wrap bar">
<a href="<?= cv_link() ?>"><?= cv_logo() ?></a>
<nav id="nav" aria-label="Main">
<details><summary>Product <?= cv_icon('chevron-down',16) ?></summary><div class="popover">
<?php foreach (['pipeline'=>['columns-3','Sales pipeline'],'customers'=>['users-round','Customer history'],'reminders'=>['bell','Reorder alerts']] as $key=>[$icon,$name]): ?>
<a data-tour="<?= $key ?>" href="<?= cv_link() ?>#<?= $key ?>"><?= cv_icon($icon) ?><?= $name ?></a><?php endforeach; ?>
</div></details>
<details><summary>Industries <?= cv_icon('chevron-down',16) ?></summary><div class="popover">
<?php foreach (CV_INDUSTRIES as $id=>[$icon,$name]): ?><a href="<?= cv_link('industries') ?>#<?= $id ?>"><?= cv_icon($icon) ?><?= $name ?></a><?php endforeach; ?>
</div></details>
<a href="<?= cv_link('pricing') ?>">Pricing</a>
<a href="<?= cv_link('compare') ?>">Compare</a>
<?php if (!is_user_logged_in()): ?><a class="mobile-only" href="<?= cv_link('login') ?>">Log in</a><?php endif; ?>
</nav>
<div class="actions">
<?php if (!is_user_logged_in()): ?><a class="login" href="<?= cv_link('login') ?>">Log in</a><?php endif; ?>
<?= cv_start() ?>
<button class="menu mobile-only" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><?= cv_icon('menu',26) ?></button>
</div></div></header>
<main id="main">
<?php if (is_front_page()) require __DIR__.'/home-view.php';
elseif (is_page(['pricing','compare','industries'])) require __DIR__.'/product.php';
elseif (is_404()) { ?><section class="wrap section"><h1>Page not found</h1><a class="button" href="<?= cv_link() ?>">Back home</a></section><?php }
else { while(have_posts()) { the_post(); ?><article class="wrap section"><h1><?php the_title(); ?></h1><?php the_content(); ?></article><?php } } ?>
</main>
<footer><div class="wrap bar"><a href="<?= cv_link() ?>"><?= cv_logo() ?></a><a href="<?= cv_link('industries') ?>">Industries</a><a href="<?= cv_link('pricing') ?>">Pricing</a><a href="<?= cv_link('compare') ?>">Compare</a><a href="<?= cv_link('workspace') ?>">Workspace</a><small>© <?= wp_date('Y') ?> Cratevale</small></div></footer>
<?php endif; wp_footer(); ?>
</body></html>