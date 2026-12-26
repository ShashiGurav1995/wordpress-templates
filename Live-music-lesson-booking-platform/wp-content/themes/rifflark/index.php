<?php
defined('ABSPATH') || exit;
$active=function_exists('rl_pages');
$logged=is_user_logged_in();
?><!doctype html>
<html <?php language_attributes();?>>
<head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head();?>
</head>
<body <?php body_class();?>>
<?php wp_body_open();?>
<a class="skip" href="#main">Skip to content</a>
<header>
    <div class="wrap bar">
        <?php rf_logo();if($active):?>
        <nav id="menu">
            <a href="<?=rf_link('teachers')?>">Find a teacher</a>
            <a href="<?=rf_link('courses')?>">Courses</a>
            <a href="<?=rf_link()?>#how">How it works</a>
            <a href="<?=rf_link('pricing')?>">Pricing</a>
            <a class="mobile" href="<?=rf_link('reviews')?>">Reviews</a>
            <?php if(!$logged):?><a class="mobile" href="<?=rf_link('login')?>">Log in</a><?php endif;?>
        </nav>
        <div class="actions">
            <?php if(!$logged):?>
                <a class="login" href="<?=rf_link('login')?>">Log in</a>
                <a class="btn" href="<?=rf_link('join')?>">Get started <?=rf_icon('arrow-up-right',18)?></a>
            <?php else:?>
                <a class="btn" href="<?=rf_link('studio')?>"><?=rf_icon('user')?> My studio</a>
            <?php endif;?>
            <button class="mobile burger" aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation"><?=rf_icon('menu',25)?><?=rf_icon('x',25)?></button>
        </div>
        <?php endif;?>
    </div>
</header>
<main id="main">
<?php
if(!$active){
    echo '<div class="wrap section"><h1>Welcome to Rifflark</h1><p>Activate Rifflark Core to set up your lesson catalogue.</p></div>';
}else{
    $courses=rl_courses();
    $cid=absint(rl_request('course'));
    $course=rl_course($cid);
    $notice=rl_request('notice');
    $messages=[
        'taken'=>'That time or price is no longer available. Please choose another slot.',
        'invalid'=>'Enter your name, a valid email and at least 10 characters for your password.',
        'exists'=>'We couldn’t create an account with that email. Try logging in.',
        'failed'=>'Check your email and password and try again.',
        'booked'=>'Lesson reserved! Your session details are below.',
        'cancelled'=>'Your reservation was cancelled.','closed'=>'This booking cannot be cancelled online.',
        'incorrect'=>'That’s not quite right. Review the exercise and try again.',
        'saved'=>'Exercise complete. Progress saved.','finished'=>'Course complete! All exercises and the quiz are done.',
        'payment'=>'Checkout is unavailable. No reservation was made. Please try again.'
    ];
    if(isset($messages[$notice])) echo '<div class="notice" role="status">'.esc_html($messages[$notice]).'</div>';
    if(is_front_page()) require __DIR__.'/landing.php';
    elseif(is_page(['login','join','studio','practice'])) require __DIR__.'/studio.php';
    elseif(is_singular('rl_course') || is_page(['book','pricing','reviews','courses','teachers'])) require __DIR__.'/catalogue.php';
    else{
        echo '<div class="wrap section">';
        if(is_404()) echo '<h1>Page not found</h1><a href="'.rf_link().'">Back to Rifflark</a>';
        while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}
        echo '</div>';
    }
}
?>
</main>
<footer>
    <div class="wrap">
        <div class="split"><?php rf_logo();if($active):?>
        <div class="links">
        <?php foreach(['teachers','courses','book','pricing','reviews','studio'] as $slug):?>
            <a href="<?=rf_link($slug)?>"><?=esc_html(rl_pages()[$slug])?></a>
        <?php endforeach;?>
        </div><?php endif;?></div>
        <small>© <?=esc_html(wp_date('Y'))?> Rifflark · Demo site with sample teachers, ratings, reviews and schedules.</small>
    </div>
</footer>
<?php wp_footer();?>
</body></html>
