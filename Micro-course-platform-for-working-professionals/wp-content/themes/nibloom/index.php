<?php
defined('ABSPATH') || exit;
if(!nbt_ready()){
    wp_die('Activate the Nibloom Core plugin to use this theme.');
}
$view=nbt_view();
if($view==='app'){ require __DIR__.'/app/shell.php'; return; }
if($view==='cert'){ require __DIR__.'/view-cert.php'; return; }
if($view==='404')status_header(404);
$is_auth=in_array($view,['login','signup'],true);
$logged=is_user_logged_in();
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-'.$view)?>>
<a class="skip" href="#main">Skip to content</a>
<?php if(!$is_auth):?>
<header class="site-head" data-head>
    <div class="wrap head-row">
        <?php nbt_brand()?>
        <nav class="nav" id="nav" aria-label="Main">
            <div class="nav-drop">
                <a href="<?=esc_url(nb_url('courses'))?>" <?=in_array($view,['catalog','topic','course'],true)?'aria-current="page"':''?>>Courses<?=nbt_icon('chevron-down',15)?></a>
                <div class="drop" role="list">
                    <?php foreach(NB_TOPICS as $slug=>[$tn,$ic,$blurb,$col]):?>
                    <a role="listitem" href="<?=esc_url(nb_topic_url($slug))?>" style="--c:<?=esc_attr($col)?>"><span class="d-ico"><?=nbt_icon($ic,17)?></span><span><b><?=esc_html($tn)?></b><small><?=esc_html($blurb)?></small></span></a>
                    <?php endforeach?>
                    <a class="drop-all" href="<?=esc_url(nb_url('courses'))?>">All courses<?=nbt_icon('arrow-right',16)?></a>
                </div>
            </div>
            <a href="<?=esc_url(nb_url('pricing'))?>" <?=$view==='pricing'?'aria-current="page"':''?>>Pricing</a>
            <a href="<?=esc_url(nb_url('teams'))?>" <?=$view==='teams'?'aria-current="page"':''?>>For teams</a>
            <a href="<?=esc_url(nb_url('reviews'))?>" <?=$view==='reviews'?'aria-current="page"':''?>>Reviews</a>
            <a href="<?=esc_url(nb_url('teach'))?>" <?=$view==='teach'?'aria-current="page"':''?>>Teach</a>
            <span class="nav-end">
                <form class="head-search" role="search" action="<?=esc_url(nb_url('courses'))?>">
                    <label class="sr" for="hq">Search courses</label>
                    <?=nbt_icon('search',17)?><input id="hq" name="q" type="search" placeholder="Search courses">
                </form>
                <?php if($logged):?>
                    <a class="btn ink" href="<?=esc_url(nb_app_url())?>"><?=nbt_icon('book-open',17)?>My learning</a>
                <?php else:?>
                    <a class="nav-login" href="<?=esc_url(nb_url('login'))?>">Log in</a>
                    <a class="btn bloom" href="<?=esc_url(nb_url('signup'))?>">Join free</a>
                <?php endif?>
            </span>
        </nav>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav" data-menu><?=nbt_icon('menu',22)?><span class="sr">Menu</span></button>
    </div>
</header>
<?php endif?>
<main id="main">
<?php
switch($view){
    case 'home': require __DIR__.'/view-home.php'; break;
    case 'catalog': case 'topic': require __DIR__.'/view-catalog.php'; break;
    case 'course': require __DIR__.'/view-course.php'; break;
    case 'pricing': require __DIR__.'/view-pricing.php'; break;
    case 'compare': require __DIR__.'/view-compare.php'; break;
    case 'reviews': require __DIR__.'/view-reviews.php'; break;
    case 'teams': require __DIR__.'/view-teams.php'; break;
    case 'teach': require __DIR__.'/view-teach.php'; break;
    case 'login': case 'signup': require __DIR__.'/view-auth.php'; break;
    case '404': ?>
        <section class="wrap page-pad narrow lost">
            <div class="lost-bloom" aria-hidden="true"><?=nbt_bloom(0,6,150,'#E8457A',false)?><b>404</b></div>
            <h1 class="h-page">This page hasn't bloomed</h1>
            <p class="lead">The link may be old, or the course moved. Search the catalogue, or start from the homepage.</p>
            <form class="big-search" role="search" action="<?=esc_url(nb_url('courses'))?>"><label class="sr" for="lq">Search courses</label><?=nbt_icon('search',20)?><input id="lq" name="q" type="search" placeholder="What do you want to get better at?"><button class="btn ink" type="submit">Search</button></form>
            <p class="actions"><a class="btn ghost" href="<?=esc_url(home_url('/'))?>">Go to the homepage</a></p>
        </section>
    <?php break;
    default: ?>
        <section class="wrap page-pad narrow prose">
            <?php while(have_posts()):the_post()?><h1 class="h-page"><?php the_title()?></h1><?php the_content(); endwhile?>
        </section>
<?php }
?>
</main>
<?php if(!$is_auth):?>
<footer class="site-foot">
    <div class="foot-garden" aria-hidden="true"><?php for($i=0;$i<14;$i++):?><i style="--i:<?=$i?>"></i><?php endfor?></div>
    <div class="wrap foot-grid">
        <div class="foot-brand">
            <?php nbt_brand('brand light')?>
            <p>Micro-courses for working professionals. Learn a work skill in the gaps of your week, from people who do the job.</p>
            <a class="btn bloom" href="<?=esc_url(nb_url('signup'))?>">Join free</a>
        </div>
        <nav aria-label="Topics">
            <h2>Topics</h2>
            <?php foreach(NB_TOPICS as $slug=>$t):?><a href="<?=esc_url(nb_topic_url($slug))?>"><?=esc_html($t[0])?></a><?php endforeach?>
        </nav>
        <nav aria-label="Nibloom">
            <h2>Nibloom</h2>
            <a href="<?=esc_url(nb_url('courses'))?>">All courses</a>
            <a href="<?=esc_url(nb_url('pricing'))?>">Pricing and Plus</a>
            <a href="<?=esc_url(nb_url('teams'))?>">For teams</a>
            <a href="<?=esc_url(nb_url('compare'))?>">Compare platforms</a>
            <a href="<?=esc_url(nb_url('reviews'))?>">Reviews</a>
        </nav>
        <nav aria-label="Account">
            <h2>Account</h2>
            <a href="<?=esc_url(nb_url('teach'))?>">Teach on Nibloom</a>
            <a href="<?=esc_url(nb_url('login'))?>">Log in</a>
            <a href="<?=esc_url(nb_url('signup'))?>">Create an account</a>
        </nav>
    </div>
    <div class="wrap foot-base">
        <p>&copy; <?=esc_html(date('Y'))?> Nibloom. A WordPress template. The instructors, learners, teams and reviews in the sample data are fictional. Prices are in US dollars.</p>
    </div>
</footer>
<?php endif?>
<?php wp_footer()?>
</body>
</html>
