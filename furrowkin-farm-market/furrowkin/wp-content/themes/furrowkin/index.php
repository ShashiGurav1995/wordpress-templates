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
if(!defined('FK_PAGES')){echo '<p>Activate Furrowkin Market to open the marketplace.</p>'; wp_footer(); echo '</body></html>';return;}
$member=is_user_logged_in();
$seller=in_array('fk_seller',wp_get_current_user()->roles,true);
?>
<a class="skip" href="#main">Skip to content</a>
<header class="site"><div class="wrap bar">
    <?php fk_brand(); ?>
    <nav id="navigation">
        <?php fk_link('','Marketplace',is_front_page()?'current':'');
        fk_link('farms','Our farms',is_page('farms')?'current':'');
        fk_link('how-it-works','How it works',is_page('how-it-works')?'current':''); ?>
    </nav>
    <div class="tools">
        <?php if(!$seller) fk_link($member?'account':'join','Sell on Furrowkin','sell',['as'=>'seller']); ?>
        <a class="favorites" href="<?=esc_url(fk_url('saved'))?>" aria-label="Saved items"><?=fk_icon('heart',23)?><i hidden></i></a>
        <?php if($member) fk_link('account','My account','btn');
        else { fk_link('login','Log in','signin'); fk_link('join','Sign up','btn'); } ?>
        <button type="button" id="menu" aria-expanded="false" aria-controls="navigation" aria-label="Menu"><?=fk_icon('menu',24)?></button>
    </div>
</div></header>
<main id="main">
<?php
if(isset($GLOBALS['fk_error'])) echo '<p role="alert" class="notice wrap">'.esc_html($GLOBALS['fk_error']).'</p>';
if(is_front_page()) require __DIR__.'/market.php';
elseif(is_page(['account','login','join'])) require __DIR__.'/account.php';
else require __DIR__.'/pages.php';
?>
</main>
<footer><div class="wrap">
    <div class="row"><?php fk_brand(); ?><nav><?php fk_link('farms','Our farms'); fk_link('produce-prices','Compare prices'); fk_link('farm-reviews','Farm reviews'); fk_link('how-it-works','Booking guide'); fk_link($member?'account':'join','Sell on Furrowkin','',['as'=>'seller']); ?></nav></div>
    <div class="row"><small>© <?=wp_date('Y')?> Furrowkin · Hudson Valley, NY</small><?php if(get_option('fk_demo_market')) echo '<small>Demo market · Sample farms and inventory</small>'; ?></div>
</div></footer>
<div id="saved-config" hidden data-user="<?=get_current_user_id()?>" data-token="<?=esc_attr(wp_create_nonce('fk_save'))?>" data-home="<?=esc_url(fk_url())?>" data-items="<?=esc_attr(wp_json_encode(array_values(fk_saved())))?>"></div>
<div class="toast" role="status" hidden></div>
<?php wp_footer(); ?>
</body></html>
