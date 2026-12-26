<?php
defined('ABSPATH') || exit;
$join=is_page('join');
$next=fz_next();
$errors=['invalid'=>'Enter a name, valid email and a password of at least 10 characters.','exists'=>'Account creation failed. Try logging in with that email.','credentials'=>'Check your email address and password and try again.'];
?>
<div class="wrap pad inner">
<?php if(!$logged):?>
    <form class="auth panel" method="post">
        <h1><?=$join?'Create your account':'Welcome back'?></h1>
        <p>Save your experiments and track your course progress.</p>
        <?php fl_hidden($join?'join':'login',$next);if(isset($errors[fz_input('error')])):?>
            <p class="error" role="alert"><?=esc_html($errors[fz_input('error')])?></p>
        <?php endif;?>
        <?php if($join):?><label>Display name<input required name="display" autocomplete="nickname"></label><?php endif;?>
        <label>Email address<input required type="email" name="email" autocomplete="email"></label>
        <label>Password<input type="password" required name="password" <?=$join?'minlength="10" placeholder="At least 10 characters" autocomplete="new-password"':'autocomplete="current-password"'?>></label>
        <?php if(!$join):?><a class="link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif;?>
        <button class="btn"><?=$join?'Create free account':'Log in'?> <?=fl_icon('arrow-right')?></button>
        <p><?=$join?'Have an account?':'New to Fizzloop?'?> <a class="link" href="<?=fl_url($join?'login':'join',$next)?>"><?=$join?'Log in':'Create an account'?></a></p>
    </form>
<?php else:
    $user=wp_get_current_user();
    $saved=array_filter($labs,fn($p)=>fz_has($p->ID,'saved'));
    $done=fl_count($labs);
?>
    <div class="split"><h1>My lab</h1><a class="more" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out <?=fl_icon('log-out',18)?></a></div>
    <p><?=esc_html($user->display_name)?> · <?=fz_plus()?'Fizzloop Plus':'Free plan'?> · <?=$done?> of <?=count($labs)?> experiments passed</p>
    <?php if(get_user_meta($user->ID,'_fz_pending',true)):?><p>Checkout pending. <a class="link" href="<?=fl_url('pricing')?>">Return to pricing</a> or <a class="link" href="<?=fl_url('dashboard',['paid'=>'check'])?>">check payment</a>.</p><?php endif;?>
    <?php if(current_user_can('edit_fz_labs')):?>
        <div class="row block"><?php fl_button('Edit experiments',admin_url('edit.php?post_type=fz_lab'));fl_button('Class progress',admin_url('edit.php?post_type=fz_lab&page=fz-progress'),'secondary');?></div>
    <?php endif;?>
    <h2 class="heading">Course progress</h2>
    <div class="trio"><?php foreach($paths as $path=>$group):
        $n=fl_count($group);
        $remaining=array_filter($group,fn($p)=>!fz_has($p->ID,'quiz'));
        $nextLab=reset($remaining)?:$group[0];?>
        <a class="path track" href="<?=esc_url(get_permalink($nextLab))?>">
            <h3><?=esc_html($path)?></h3><span><?=$n?> / <?=count($group)?> complete</span>
            <progress max="<?=count($group)?>" value="<?=$n?>"></progress>
            <div class="split"><strong><?=$remaining?($n?'Continue':'Start'):'Review'?> · <?=esc_html($nextLab->post_title)?></strong><?=fl_icon('arrow-right')?></div>
        </a>
    <?php endforeach;?></div>
    <div class="split block heading"><h2>Saved experiments</h2><a class="more" href="<?=fl_url('experiments')?>">Explore <?=fl_icon('arrow-right')?></a></div>
    <?php if(!$saved):?><div class="panel"><h3>Keep a lab for later</h3><p>Use the bookmark on an experiment to save it here.</p></div><?php endif;?>
    <div class="grid" id="saved-list"><?php foreach($saved as $p) fl_card($p);?></div>
<?php endif;?>
</div>
