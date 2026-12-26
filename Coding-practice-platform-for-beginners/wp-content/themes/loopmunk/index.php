<?php
defined('ABSPATH') || exit;
if(!function_exists('lm_courses'))wp_die('Activate the Loopmunk Core plugin to set up this school.');
$member=is_user_logged_in();
$all=lm_courses();
$id=get_queried_object_id();
$slug=is_page()?get_post_field('post_name',$id):'';
?><!doctype html>
<html <?php language_attributes();?>>
<head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head();?>
</head>
<body <?php body_class();?>><?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<header class="mast"><div class="wrap nav">
    <?php lm_brand();?>
    <nav id="primary" aria-label="Main">
        <div class="dropdown">
            <button aria-expanded="false" aria-controls="course-menu" id="toggle-courses">Courses <?=lm_icon('chevron-down',16)?></button>
            <div id="course-menu" class="popover" hidden>
                <a href="<?=lm_url('courses')?>">All courses <?=lm_icon('arrow-right',16)?></a>
                <?php foreach(array_slice($all,0,4) as $course):?><a href="<?=esc_url(get_permalink($course))?>"><?=esc_html($course->post_title)?></a><?php endforeach;?>
            </div>
        </div>
        <a href="<?=lm_url('practice')?>">Practice</a>
        <a href="<?=lm_url('instructors')?>">For instructors</a>
        <a href="<?=lm_url('pricing')?>">Pricing</a>
        <?php if(!$member):?><a class="mobile-login" href="<?=lm_url('login')?>">Log in</a><?php endif;?>
    </nav>
    <div class="nav-actions">
        <?php if($member):?><a class="btn small" href="<?=lm_url('progress')?>"><?=lm_icon('user',17)?> My learning</a>
        <?php else:?><a class="login-link" href="<?=lm_url('login')?>">Log in</a><a class="btn small" href="<?=lm_url('signup')?>">Get started</a><?php endif;?>
        <button id="hamburger" aria-label="Open navigation" aria-controls="primary" aria-expanded="false"><?=lm_icon('menu',25)?></button>
    </div>
</div></header>
<main id="main">
<?php
if(is_front_page())require __DIR__.'/home-content.php';
elseif(is_singular('lm_course')||is_singular('lm_lesson')||in_array($slug,['practice','courses']))require __DIR__.'/learning.php';
elseif(in_array($slug,['login','signup','progress']))require __DIR__.'/account.php';
elseif(in_array($slug,['pricing','checkout','instructors']))require __DIR__.'/plans.php';
elseif(is_singular()){
    echo '<article class="wrap section narrow"><h1>'.esc_html(get_the_title()).'</h1>';the_content();echo '</article>';
}else echo '<section class="wrap section"><h1>Page not found</h1><a class="btn" href="'.lm_url().'">Back home</a></section>';
?>
</main>
<footer><div class="wrap footer">
    <div><?php lm_brand();?><p>Coding practice for beginners.</p></div>
    <div><strong>Learn</strong><a href="<?=lm_url('courses')?>">Course catalog</a><a href="<?=lm_url('practice')?>">Practice challenges</a><a href="<?=lm_url('progress')?>">My learning</a></div>
    <div><strong>Loopmunk</strong><a href="<?=lm_url('pricing')?>">Pricing</a><a href="<?=lm_url('instructors')?>">For instructors</a><?php if($member):?><a href="<?=esc_url(wp_logout_url(lm_url()))?>">Log out</a><?php else:?><a href="<?=lm_url('login')?>">Log in</a><?php endif;?></div>
</div></footer>
<div id="toast" role="status" hidden></div>
<?php wp_footer();?>
</body></html>
