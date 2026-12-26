<?php
defined('ABSPATH') || exit;
$active=function_exists('fz_labs');
$logged=is_user_logged_in();
if($active){
    $labs=fz_labs();
    $paths=fl_paths($labs);
    $subjects=[];
    foreach($labs as $p){
        $d=fz_data($p->ID);
        $subjects[$d['subject']]=true;
    }
}
?><!DOCTYPE html>
<html <?php language_attributes();?>>
<head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head();?>
</head>
<body <?php body_class();?>>
<?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<header>
    <div class="wrap bar">
        <?php fl_logo();if($active):?>
        <nav id="navigation">
            <div class="dropdown">
                <a href="<?=fl_url('experiments')?>">Experiments</a>
                <button type="button" aria-expanded="false" aria-controls="subjects" aria-label="Browse subjects"><?=fl_icon('chevron-down',16)?></button>
                <div id="subjects" hidden>
                    <a href="<?=fl_url('experiments')?>">All experiments</a>
                    <?php foreach($subjects as $name=>$v):?><a href="<?=fl_url('experiments',['topic'=>$name])?>"><?=esc_html($name)?></a><?php endforeach;?>
                </div>
            </div>
            <a href="<?=fl_url('courses')?>">Courses</a>
            <a href="<?=fl_url('teachers')?>">For teachers</a>
            <a href="<?=fl_url('pricing')?>">Pricing</a>
            <?php if(!$logged):?><a class="mobile" href="<?=fl_url('login')?>">Log in</a><?php endif;?>
        </nav>
        <div class="actions">
            <?php if($logged):?>
                <a class="btn" href="<?=fl_url('dashboard')?>"><?=fl_icon('user',17)?> My lab</a>
            <?php else:?>
                <a class="login" href="<?=fl_url('login')?>">Log in</a>
                <a class="btn" href="<?=fl_url('join')?>">Get started</a>
            <?php endif;?>
            <button type="button" class="burger mobile" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navigation"><?=fl_icon('menu',25)?><?=fl_icon('x',25)?></button>
        </div>
        <?php endif;?>
    </div>
</header>
<main id="main">
<?php
if(!$active){
    echo '<div class="wrap pad"><h1>Fizzloop</h1><p>Activate Fizzloop Core to load science labs and courses.</p></div>';
}else{
    if(is_front_page()) require __DIR__.'/landing.php';
    elseif(is_singular('fz_lab')) require __DIR__.'/lab.php';
    elseif(is_page(['login','join','dashboard'])) require __DIR__.'/account.php';
    elseif(is_page(['experiments','courses','teachers','pricing','compare'])) require __DIR__.'/pages.php';
    else{
        echo '<div class="wrap pad">';
        if(is_404()) echo '<h1>Page not found</h1><a href="'.fl_url().'">Return home</a>';
        while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}
        echo '</div>';
    }
}?>
</main>
<div id="flash" role="status"></div>
<footer>
    <div class="wrap">
        <div class="split"><?php fl_logo(); if($active):?>
        <div class="links">
            <?php foreach(['experiments','courses','teachers','pricing','compare','dashboard'] as $slug):?>
                <a href="<?=fl_url($slug)?>"><?=esc_html(fz_pages()[$slug])?></a>
            <?php endforeach;?>
        </div><?php endif;?></div>
        <small>© <?=wp_date('Y')?> Fizzloop · Interactive science experiments</small>
    </div>
</footer>
<?php wp_footer();?>
</body></html>
