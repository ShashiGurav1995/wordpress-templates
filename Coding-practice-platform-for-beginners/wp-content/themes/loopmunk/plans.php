<?php defined('ABSPATH') || exit;
global $lm_error;
if($slug==='pricing'):?>
<section class="section soft">
    <div class="wrap center">
        <div class="intro"><h1>Start free. Go further with Plus.</h1><p>Choose your plan for beginner coding practice. No subscriptions.</p></div>
        <div class="grid2 plans">
            <?php foreach([false,true] as $paid):
                $current=$member&&$paid===lm_plus();
                $to=$current?'progress':($paid?'checkout':($member?'courses':'signup'));?>
                <article class="panel plan <?=$paid?'paid':''?>">
                    <h2><?=$paid?'Plus':'Free'?><?php if($current):?><span class="plus">Your plan</span><?php endif;?></h2>
                    <div class="price"><?=$paid?'$19':'$0'?> <small><?=$paid?'USD · one time':'forever'?></small></div>
                    <ul><?php foreach(array_merge($paid?['All starter courses','Python Loops and CSS Layouts']:['Four starter courses','Python, JavaScript, HTML & CSS, SQL'],['Coding exercises and quizzes','Saved courses and progress tracking']) as $item):?><li><?=lm_icon('circle-check',18)?> <?=$item?></li><?php endforeach;?></ul>
                    <a class="btn <?=$paid?'':'light'?>" href="<?=lm_url($to)?>"><?=$current?'My learning':($paid?'Get Plus':($member?'Explore courses':'Start learning free'))?> <?=lm_icon('arrow-right')?></a>
                </article>
            <?php endforeach;?>
        </div>
    </div>
</section>
<section class="wrap section narrow faq"><h2>Pricing questions</h2>
    <details><summary>Which course should I take first? <?=lm_icon('chevron-down')?></summary><p>Try Python Basics for a first taste of programming, or HTML & CSS to design a webpage. Both are free.</p></details>
    <details><summary>Will I be billed again? <?=lm_icon('chevron-down')?></summary><p>No. Plus is a single payment for access to all current courses on this site.</p></details>
    <details><summary>Do I need Plus to teach? <?=lm_icon('chevron-down')?></summary><p>No. Your site administrator can assign the Instructor role to your account independently of your learner plan.</p></details>
</section>
<?php elseif($slug==='checkout'):?>
<section class="section soft center"><div class="panel account">
    <span class="tile"><?=lm_icon(lm_plus()?'trophy':'lock-keyhole',30)?></span>
    <?php if(lm_plus()):?><h1>Plus unlocked</h1><p>All courses are ready to explore. <?=lm_demo()?'This local preview made no charge.':''?></p><a class="btn" href="<?=lm_url('courses')?>">Browse courses <?=lm_icon('arrow-right')?></a>
    <?php else:?><h1>Loopmunk Plus</h1><p>Get all current courses on <?=esc_html(wp_get_current_user()->user_email)?>.</p>
        <div class="price">$19 <small>USD · one time</small></div>
        <?php if($lm_error):?><p role="alert" class="error"><?=esc_html($lm_error)?></p>
        <?php elseif(lm_demo()||lm_stripe_key()):?>
            <p><?=lm_demo()?'Local checkout preview. No payment details are collected and no money will be charged.':'Continue to Stripe to pay by card.'?></p>
            <form method="post"><?php wp_nonce_field('lm_checkout');?><button class="btn"><?=lm_demo()?'Simulate purchase':'Continue to payment'?> <?=lm_icon('arrow-right')?></button></form>
        <?php else:?><p>Online payments are not available yet. You can still take every free course.</p><?php endif;?>
        <a class="link" href="<?=lm_url('pricing')?>">Back to pricing</a>
    <?php endif;?>
</div></section>
<?php else:?>
<section class="section soft"><div class="wrap center intro">
    <h1>Teach coding through practice.</h1>
    <p>Turn a programming concept into a short lesson, a coding task and a quiz.</p>
    <?php if(current_user_can('edit_lm_courses')):?><div class="actions"><a class="btn" href="<?=esc_url(admin_url('edit.php?post_type=lm_course'))?>">Manage courses <?=lm_icon('arrow-up-right')?></a><a class="btn light" href="<?=esc_url(admin_url('edit.php?post_type=lm_course&page=lm-report'))?>">Learner progress</a></div>
    <?php else:?><a class="btn" href="<?=$member?lm_url('practice'):lm_url('login')?>"><?=$member?'Explore exercises':'Instructor log in'?> <?=lm_icon('arrow-right')?></a><?php endif;?>
</div></section>
<section class="wrap section steps">
    <div class="grid3">
        <article><span class="tile"><?=lm_icon('book-open',30)?></span><h3>Publish a course</h3><p>In WordPress, open Courses and add a title, subject and introduction. Choose the artwork and free or Plus access.</p></article>
        <article><span class="tile"><?=lm_icon('code-xml',30)?></span><h3>Build an exercise</h3><p>In Lessons, select your course. Use three underscores for a missing piece of code, or add answer choices to create a quiz.</p></article>
        <article><span class="tile"><?=lm_icon('chart-no-axes-column',30)?></span><h3>Follow your learners</h3><p>Open Learner progress under Courses to see how many lessons and quizzes each student has completed.</p></article>
    </div>
    <p>Need access? Ask the site administrator to assign the Instructor role to your account.</p>
</section>
<?php endif;?>
