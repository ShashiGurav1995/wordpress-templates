<?php
defined('ABSPATH') || exit;
$dest=rl_destination();
$signup=is_page('join');
?>
<div class="wrap section inner">
<?php if(is_page('practice') && $course):
    $step=max(1,min(4,absint(rl_request('step',1))));
    $d=rl_data($cid);
    $progress=$logged?rl_progress($cid):[];
    $steps=[1=>'Warm up','Build the skill','Play it through','Quick quiz'];
?>
    <a class="back" href="<?=esc_url(get_permalink($cid))?>"><?=rf_icon('chevron-left',16)?> Course details</a>
    <h1><?=esc_html($course->post_title)?></h1>
    <p><?=esc_html($d['teacher'].' · '.$d['level'].' '.$d['instrument'])?></p>
    <div class="columns">
        <aside class="panel list">
            <h3>Lesson progress</h3>
            <progress max="4" value="<?=count($progress)?>"></progress>
            <p><?=count($progress)?> of 4 complete</p>
            <?php foreach($steps as $n=>$title):?>
                <a class="row <?=$step===$n?'current':''?>" href="<?=rf_link('practice',['course'=>$cid,'step'=>$n])?>"><?=!empty($progress[$n])?rf_icon('circle-check'):$n.'.'?> <?=$title?></a>
            <?php endforeach;?>
        </aside>
        <div class="content panel">
            <b class="kicker">Part <?=$step?> of 4</b>
            <h2><?=$steps[$step]?></h2>
            <form method="post">
                <?php rf_form('complete',['course'=>$cid,'step'=>$step,'next'=>'practice']);?>
                <?php if($step===4):?>
                    <p><?=esc_html($d['question'])?></p>
                    <?php foreach(['a','b','c'] as $choice):?>
                        <label class="option"><input type="radio" name="choice" required value="<?=$choice?>"> <?=esc_html($d[$choice])?></label>
                    <?php endforeach;?>
                <?php else:?>
                    <p><?=esc_html($d['step'.$step])?></p>
                <?php endif;?>
                <?php if($logged):?>
                    <button class="btn"><?=$step===4?'Check answer':'Mark complete'?> <?=rf_icon('check')?></button>
                <?php else:?>
                    <?php rf_button('Log in to save progress',rl_url('login',['course'=>$cid,'next'=>'practice']));?>
                    <?php if($step<4):?><a class="textlink" href="<?=rf_link('practice',['course'=>$cid,'step'=>$step+1])?>">Next exercise <?=rf_icon('arrow-right')?></a><?php endif;?>
                <?php endif;?>
            </form>
        </div>
    </div>
<?php elseif(!$logged):?>
    <form class="panel auth" method="post">
        <h1><?=$signup?'Create an account':'Welcome back'?></h1>
        <p><?=$course?esc_html($course->post_title):'Book lessons and keep your practice history in one place.'?></p>
        <?php rf_form($signup?'join':'login',$dest);?>
        <?php if($signup):?><label>Full name<input required name="full_name" autocomplete="name"></label><?php endif;?>
        <label>Email address<input type="email" required name="email" autocomplete="email"></label>
        <label>Password<input type="password" required name="password" <?=$signup?'minlength="10" placeholder="At least 10 characters" autocomplete="new-password"':'autocomplete="current-password"'?>></label>
        <?php if(!$signup):?><a class="under" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif;?>
        <button class="btn"><?=$signup?'Create account':'Log in'?> <?=rf_icon('arrow-right')?></button>
        <p><?=$signup?'Already a member?':'New to Rifflark?'?> <a class="under" href="<?=rf_link($signup?'login':'join',$dest)?>"><?=$signup?'Log in':'Create an account'?></a></p>
    </form>
<?php else:
    $user=wp_get_current_user();
    $sessions=rl_bookings();
    $resume=[];
    foreach($sessions as $b){
        if($b->state==='pending') $resume[$b->id]=rl_check_payment((int)$b->id);
    }
    if($resume) $sessions=rl_bookings();
?>
    <div class="split heading"><h1>My studio</h1><a class="more" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out <?=rf_icon('log-out')?></a></div>
    <p><?=esc_html($user->display_name)?> · <?=esc_html($user->user_email)?></p>
    <?php if(current_user_can('edit_rl_courses')):?>
        <div class="row space"><?php rf_button('Manage courses',admin_url('edit.php?post_type=rl_course'),'outline'); rf_button('Manage bookings',admin_url('edit.php?post_type=rl_course&page=rl-bookings'),'outline');?></div>
    <?php endif;?>
    <div class="split heading space"><h2>Live lessons</h2><a class="more" href="<?=rf_link('book')?>">Book a lesson <?=rf_icon('arrow-right')?></a></div>
    <?php if(!$sessions):?><div class="panel"><h3>Your schedule is open</h3><p>Find a teacher and reserve your first lesson.</p></div><?php endif;?>
    <?php foreach($sessions as $b):
        $d=rl_data($b->course);
        $future=$b->starts>time();
    ?>
        <article class="panel split booking">
            <div><h3><?=esc_html(get_the_title($b->course))?></h3>
            <p><?=esc_html($d['teacher'].' · '.wp_date('D, M j, Y · g:i a T',$b->starts))?></p>
            <p>$<?=(int)$b->price?> · <?=esc_html(['paid'=>'Paid','reserved'=>'Pay at lesson','pending'=>'Awaiting payment'][$b->state])?></p></div>
            <div class="row">
                <?php if($b->state==='pending'){
                    if(!empty($resume[$b->id])) rf_button('Resume payment',$resume[$b->id]);
                }elseif($b->starts+2700>time()){
                    if($d['room']) rf_button('Join video lesson',$d['room']);
                    else echo '<p>Meeting link pending</p>';
                } ?>
                <?php if($future && $b->state==='reserved'):?>
                    <form method="post" onsubmit="return confirm('Cancel this reservation?')"><?php rf_form('cancel',['session'=>$b->id]);?><button class="under">Cancel</button></form>
                <?php endif;?>
            </div>
        </article>
    <?php endforeach;?>
    <h2 class="space heading">Practice progress</h2>
    <div class="grid">
        <?php foreach($courses as $c):
            $progress=rl_progress($c->ID);
            $next=1;
            while(isset($progress[$next]) && $next<4) $next++;
        ?>
            <a class="panel track" href="<?=rf_link('practice',['course'=>$c->ID,'step'=>count($progress)===4?1:$next])?>">
                <?=rf_photo($c->ID)?><h3><?=esc_html($c->post_title)?></h3>
                <progress max="4" value="<?=count($progress)?>"></progress>
                <p><?=count($progress)?> of 4 complete</p>
                <span class="more"><?=count($progress)===4?'Review':($progress?'Continue':'Start practice')?> <?=rf_icon('arrow-right')?></span>
            </a>
        <?php endforeach;?>
    </div>
<?php endif;?>
</div>
