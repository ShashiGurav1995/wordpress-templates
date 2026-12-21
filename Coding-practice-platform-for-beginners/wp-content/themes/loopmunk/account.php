<?php defined('ABSPATH') || exit;
global $lm_error;
if(!$member):
    $signup=$slug==='signup';
    $save=absint($_GET['save']??0);
    $target=isset($_GET['next'])&&$_GET['next']==='checkout'?'checkout':'progress';
    $params=['next'=>$target];
    if(lm_valid_course($save))$params['save']=$save;
    ?>
    <section class="soft center section">
        <div class="panel account">
            <img class="avatar" src="<?=lm_asset('mark.svg')?>" width="56" alt="">
            <h1><?=$signup?'Start learning free':'Welcome back'?></h1>
            <p><?php if($save&&lm_valid_course($save)):?><?=($signup?'Create an account':'Log in')?> to save <?=esc_html(get_the_title($save))?>.<?php elseif($target==='checkout'):?>Use your account to unlock Plus.<?php else:?><?=$signup?'Save your progress and pick up where you left off.':'Log in to continue your coding practice.'?><?php endif;?></p>
            <?php if($lm_error):?><p role="alert" class="error"><?=esc_html($lm_error)?></p><?php endif;?>
            <form method="post">
                <?php wp_nonce_field('lm_account');?>
                <input type="hidden" name="redirect_to" value="<?=esc_url(lm_url($target))?>">
                <input type="hidden" name="save" value="<?=$save?>">
                <?php if($signup):?><label>First name<input autocomplete="given-name" name="lm_name" maxlength="60" value="<?=esc_attr(lm_post('lm_name'))?>" required></label><?php endif;?>
                <label>Email<input type="email" autocomplete="email" name="lm_email" value="<?=esc_attr(lm_post('lm_email'))?>" required></label>
                <label>Password<input type="password" name="lm_password" autocomplete="<?=$signup?'new-password':'current-password'?>" <?=$signup?'minlength="8" placeholder="At least 8 characters"':''?> required></label>
                <?php if(!$signup):?><a class="link" href="<?=esc_url(wp_lostpassword_url(lm_url('login')))?>">Forgot password?</a><?php endif;?>
                <button class="btn"><?=$signup?'Create free account':'Log in'?> <?=lm_icon('arrow-right')?></button>
            </form>
            <p><?=$signup?'Already have an account?':'New to Loopmunk?'?> <a class="link" href="<?=esc_url(add_query_arg($params,lm_url($signup?'login':'signup')))?>"><?=$signup?'Log in':'Sign up free'?></a></p>
        </div>
    </section>
<?php else:
    $started=$complete=$saved=[];
    $total=0;
    foreach($all as $course){
        [$count,$done]=lm_stats($course->ID);
        $total+=$done;
        if($done){
            if($done===$count)$complete[]=$course;
            else $started[]=$course;
        }
        if(in_array($course->ID,lm_records('saved'),true))$saved[]=$course;
    }?>
    <section class="wrap section dashboard">
        <div class="heading"><h1>Hi, <?=esc_html(wp_get_current_user()->display_name)?>!</h1>
        <div class="stats"><?php if(current_user_can('edit_lm_courses')):?><a class="link" href="<?=esc_url(admin_url('edit.php?post_type=lm_course'))?>">Instructor tools <?=lm_icon('arrow-up-right',16)?></a><?php endif;?><a class="link" href="<?=esc_url(wp_logout_url(lm_url()))?>">Log out <?=lm_icon('log-out',16)?></a></div></div>
        <div class="grid3 counters">
            <div class="panel"><?=lm_icon('circle-check',26)?><strong><?=$total?></strong> Lessons complete</div>
            <div class="panel"><?=lm_icon('trophy',26)?><strong><?=count($complete)?></strong> Courses complete</div>
            <div class="panel"><?=lm_icon('zap',26)?><strong><?=lm_plus()?'Plus':'Free'?></strong> <a class="link" href="<?=lm_url('pricing')?>">View plan</a></div>
        </div>
        <?php if($all && count($complete)===count($all)):?>
        <div class="panel soft"><h2>Every course complete!</h2><p>Keep your skills fresh with a <a class="link" href="<?=lm_url('practice')?>">practice challenge <?=lm_icon('arrow-right',17)?></a></p></div>
        <?php else:?>
        <div class="heading"><h2><?=$started?'Continue learning':'Start a new course'?></h2><a class="link" href="<?=lm_url('courses')?>">All courses <?=lm_icon('arrow-right',18)?></a></div>
        <div class="cards"><?php foreach($started?:array_slice(array_filter($all,fn($c)=>!in_array($c,$complete,true)),0,4) as $c)lm_card($c);?></div>
        <?php endif;?>
        <?php if($complete):?><h2>Completed courses</h2><div class="cards"><?php foreach($complete as $c)lm_card($c);?></div><?php endif;?>
        <h2>Saved courses</h2>
        <p id="no-saved" <?=$saved?'hidden':''?>>Select the bookmark on a course to save it here.</p>
        <div id="saved" class="cards"><?php foreach($saved as $c)lm_card($c);?></div>
    </section>
<?php endif;?>
