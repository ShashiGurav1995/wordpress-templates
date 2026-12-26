<?php
/*
 * One shell for every page. Page bodies live in parts/, never in the theme root, so WordPress's template
 * hierarchy can't load a partial on its own and drop the header.
 */
defined('ABSPATH') || exit;
$part='page';
if(!function_exists('cm_units'))$part='missing';
elseif(get_query_var('cm_teacher'))$part='teacher';
elseif(is_front_page())$part='front';
elseif(is_singular('cm_unit'))$part='unit';
elseif(is_singular('cm_sheet'))$part='sheet';
elseif(is_tax(['cm_subject','cm_grade']))$part='worksheets';
elseif(is_page(['worksheets','teachers','pricing','compare','reviews','teach','desk','studio','checkout']))$part=get_post_field('post_name',get_queried_object_id());
elseif(is_page(['login','signup']))$part='account';
elseif(is_404())$part='404';
if($part==='teacher'){
    $GLOBALS['cmt_teacher']=get_user_by('slug',sanitize_title(get_query_var('cm_teacher')));
    if(!$GLOBALS['cmt_teacher']||!cm_is_teacher($GLOBALS['cmt_teacher']->ID)){$part='404';status_header(404);}
}
if(in_array($part,['desk','studio'],true)&&!is_user_logged_in()){wp_safe_redirect(add_query_arg('redirect_to',rawurlencode(cm_url($part)),cm_url('login')));exit;}
if($part==='account'&&is_user_logged_in()){wp_safe_redirect(cm_url('desk'));exit;}
if($part==='404')status_header(404);
global $cm_error;
// Render the body first, so the shell can show any error the page itself did not place.
ob_start();
include __DIR__.'/parts/'.$part.'.php';
$cmt_body=ob_get_clean();
$done=$_SERVER['REQUEST_METHOD']==='GET'?cmt_done_message(cm_get('done')):'';
$nav=['worksheets'=>'Worksheets','teachers'=>'Teachers','pricing'=>'Pricing','teach'=>'Sell worksheets'];
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('route-'.$part); ?>>
<a class="skip" href="#main">Skip to content</a>
<header class="site-head">
    <div class="wrap head-row">
        <?php cmt_brand(); ?>
        <button class="menu-toggle" aria-expanded="false" aria-controls="site-nav"><?=cmt_icon('menu',22)?><span class="sr">Menu</span></button>
        <nav id="site-nav" class="site-nav" aria-label="Main">
            <ul>
                <?php foreach($nav as $slug=>$label):$on=is_page($slug)||($slug==='worksheets'&&(is_tax()||in_array($part,['unit','sheet'],true)))||($slug==='teachers'&&$part==='teacher');?>
                <li><a href="<?=esc_url(cm_url($slug))?>" <?=$on?'aria-current="page"':''?>><?=esc_html($label)?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="nav-account">
            <?php if(is_user_logged_in()): ?>
                <?php if(cm_is_teacher()):?><a href="<?=esc_url(cm_url('studio'))?>" class="nav-link <?=is_page('studio')?'is-on':''?>"><?=cmt_icon('square-pen',18)?>Studio</a><?php endif;?>
                <a href="<?=esc_url(cm_url('desk'))?>" class="btn btn-small <?=is_page('desk')?'btn-ink':''?>"><?=cmt_icon('book-open',18)?>My desk</a>
            <?php else: ?>
                <a href="<?=esc_url(cm_url('login'))?>" class="nav-link">Log in</a>
                <a href="<?=esc_url(cm_url('signup'))?>" class="btn btn-small btn-pencil">Create account</a>
            <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
<div class="toasts" aria-live="polite">
    <?php if($cm_error&&empty($GLOBALS['cmt_error_shown'])):?><div class="toast toast-error" role="alert"><?=cmt_icon('circle-x',18)?><span><?=esc_html($cm_error)?></span><button class="toast-x" aria-label="Dismiss"><?=cmt_icon('x',16)?></button></div><?php endif;?>
    <?php if($done):?><div class="toast"><?=cmt_icon('circle-check',18)?><span><?=esc_html($done)?></span><button class="toast-x" aria-label="Dismiss"><?=cmt_icon('x',16)?></button></div><?php endif;?>
</div>
<main id="main" tabindex="-1">
<?=$cmt_body?>
</main>
<footer class="site-foot">
    <div class="wrap foot-grid">
        <div class="foot-brand"><?php cmt_brand(); ?><p>Worksheets written and tested by classroom teachers, with answers checked online and progress you can see.</p></div>
        <div><h2>Find worksheets</h2><ul>
            <?php foreach(get_terms(['taxonomy'=>'cm_subject','hide_empty'=>true]) as $t):?><li><a href="<?=esc_url(get_term_link($t))?>"><?=esc_html($t->name)?> worksheets</a></li><?php endforeach;?>
        </ul></div>
        <div><h2>Learn</h2><ul>
            <li><a href="<?=esc_url(cm_url('teachers'))?>">Book a session</a></li>
            <li><a href="<?=esc_url(cm_url('pricing'))?>">Pricing and the Classroom Pass</a></li>
            <li><a href="<?=esc_url(cm_url('compare'))?>">Compare worksheet options</a></li>
            <li><a href="<?=esc_url(cm_url('reviews'))?>">Reviews</a></li>
        </ul></div>
        <div><h2>Teach</h2><ul>
            <li><a href="<?=esc_url(cm_url('teach'))?>">Sell your worksheets</a></li>
            <li><a href="<?=esc_url(cm_url('studio'))?>">Teacher studio</a></li>
            <?php foreach(get_terms(['taxonomy'=>'cm_grade','hide_empty'=>true]) as $t):?><li><a href="<?=esc_url(get_term_link($t))?>"><?=esc_html($t->name)?></a></li><?php endforeach;?>
        </ul></div>
    </div>
    <div class="wrap foot-small"><p>© <?=esc_html(wp_date('Y'))?> Chalkmoth. Sample teachers, learners and reviews on this demo are fictional.</p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
