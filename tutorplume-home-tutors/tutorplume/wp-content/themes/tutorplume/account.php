<?php
if(!is_user_logged_in()):
    $join=is_page('join');
    $back=absint(pl_arg('back'));
    $dest=tp_url($join?'login':'join');
    $teacher=pl_arg('role')==='teacher';
    ?>
    <div class="auth panel stack">
    <img width="64" src="<?=pl_asset('mark.svg')?>" alt="">
    <h1><?=$join?($teacher?'Become a tutor':'Create an account'):'Welcome back'?></h1>
    <?php if($back && tp_verified($back)):?><p>Continue with a family account to contact <?=esc_html(get_the_title($back))?>.</p><?php endif; ?>
    <?php pl_form($join?'join':'login');pl_hidden('back',$back);
    if($join): ?>
        <?php pl_select('role','I want to',['family'=>'Find a tutor','teacher'=>'Teach as a tutor'],$teacher?'teacher':'family'); ?>
        <label>Full name<input name="fullname" autocomplete="name" maxlength="75" required></label>
    <?php endif;?>
    <label>Email<input type="email" name="email" autocomplete="email" required></label>
    <label>Password <?=$join?'(at least 10 characters)':''?><input type="password" name="password" autocomplete="<?=$join?'new-password':'current-password'?>" <?=$join?'minlength="10"':''?> required></label>
    <button class="btn"><?=$join?'Sign up':'Log in'?> <?=pl_icon('arrow')?></button>
    </form>
    <?php if(!$join): ?><a class="under" href="<?=esc_url(wp_lostpassword_url(tp_url('login')))?>">Forgot password?</a><?php endif; ?>
    <p><?=$join?'Already a member?':'New here?'?> <a class="under" href="<?=esc_url($back?add_query_arg('back',$back,$dest):$dest)?>"><?=$join?'Log in':'Sign up'?></a></p>
    </div>
    <?php
    return;
endif;
$uid=get_current_user_id();
$teacher=tp_teacher();
?>
<div class="between account-heading"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a class="under" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<?php if(!$teacher && !tp_family()): ?>
<p class="notice">Use a family or tutor account to access the marketplace. <a class="under" href="<?=esc_url(admin_url())?>">WordPress dashboard</a></p>
<?php return; endif; ?>
<div class="workspace">
<aside class="stack panel">
<?php if($teacher):
    $own=tp_own();
    $tid=$own->ID??0;
    $status=match($own->post_status??''){'publish'=>'Verified','pending'=>'Pending verification','draft'=>'Hidden',default=>'Not listed'};
    ?>
    <h2>Tutor profile</h2>
    <p class="line"><?=pl_icon('book')?> <?=esc_html($status)?></p>
    <?php if($tid && tp_verified($tid)): ?><a class="under" href="<?=esc_url(get_permalink($tid))?>">View public listing</a><?php endif;?>
    <details <?=$tid?'':'open'?>><summary><?=$tid?'Edit profile':'Create your listing'?></summary>
    <p class="notice">An administrator checks your identity and qualification before publication. Edits hide your listing until it is approved again. Only upload a public portrait. Never upload identity documents here.</p>
    <?php pl_form('profile');
    $field=function($key,$label,$type='text',$attrs='')use($tid,$own){
        $value=$key==='fullname'?($own->post_title??wp_get_current_user()->display_name):tp_meta($tid,$key);
        echo '<label>'.esc_html($label).'<input type="'.esc_attr($type).'" required name="'.esc_attr($key).'" value="'.esc_attr($value).'" '.$attrs.'></label>';
    };
    $field('fullname','Public name','text','maxlength="75"');
    ?>
    <label>Public portrait (optional, up to 3 MB)<input name="photo" type="file" accept="image/jpeg,image/png,image/webp"></label>
    <?php
    pl_select('subject','Main subject',pl_options(TP_SUBJECTS),tp_meta($tid,'subject'));
    $field('speciality','Speciality','text','maxlength="60"');
    pl_select('level','Learning level',pl_options(TP_LEVELS),tp_meta($tid,'level'));
    pl_select('area','London area',pl_options(TP_AREAS),tp_meta($tid,'area'));
    $field('years','Years teaching','number','min="0" max="80"');
    $field('qualification','Public qualification','text','maxlength="100"');
    $field('price','Hourly price (£)','number','min="5" max="500"');
    ?>
    <label>About your lessons<textarea required name="bio" maxlength="1500" rows="5"><?=esc_textarea($own->post_content??'')?></textarea></label>
    <fieldset><legend>Teaching days</legend>
    <div class="check"><?php foreach(TP_DAYS as $key=>$day): ?>
    <label><input type="checkbox" name="days[]" value="<?=$key?>" <?=checked(in_array($key,(array)tp_meta($tid,'days')),true,false)?>><?=esc_html($day)?></label>
    <?php endforeach; ?></div></fieldset>
    <?php
    $hours=[];
    foreach(range(8,20) as $h) $hours[$h]=sprintf('%02d:00',$h);
    pl_select('start','Earliest lesson start',$hours,tp_meta($tid,'start')?:15);
    pl_select('end','Latest lesson start',$hours,tp_meta($tid,'end')?:19); ?>
    <button class="btn">Submit for verification</button>
    </form></details>
<?php else: ?>
<h2>Family account</h2>
<a class="line" href="<?=pl_link('saved')?>"><?=pl_icon('heart')?>Saved tutors</a>
<a class="line" href="<?=pl_link('tutor-prices')?>"><?=pl_icon('book')?>Compare prices</a>
<a class="btn" href="<?=pl_link()?>">Find tutors <?=pl_icon('arrow')?></a>
<?php endif; ?>
</aside>
<section class="stack">
<h2>Bookings &amp; messages</h2>
<?php $threads=tp_threads();$open=absint(pl_arg('thread'));
if(!$threads): ?><p class="muted">Your lesson requests and enquiries will appear here.</p><?php endif;
foreach($threads as $i=>$thread):
    $id=(int)$thread->id;
    $state=$thread->state;
    $other=get_userdata($teacher?$thread->family:$thread->teacher);
    ?>
    <details class="thread" <?=($open?$open===$id:!$i)?'open':''?>>
    <summary><?=esc_html($other->display_name??'Former member')?> · <?=esc_html(ucfirst($state))?></summary>
    <div class="stack">
    <?php if($thread->lesson):?><strong><?=esc_html((new DateTimeImmutable($thread->lesson,wp_timezone()))->format('D j M Y, H:i'))?> London · 1 hour · £<?=(int)$thread->price?></strong><?php endif; ?>
    <?php if(tp_meta($thread->tutor,'sample')): ?><small>Sample tutor · This inbox is unmonitored.</small><?php endif; ?>
    <?php foreach(tp_messages($id) as $msg):?>
    <div class="bubble <?=(int)$msg->sender===$uid?'mine':''?>"><small><?=(int)$msg->sender===$uid?'You':esc_html($other->display_name??'Former member')?> · <?=esc_html(substr($msg->sent,0,16))?></small><p><?=nl2br(esc_html($msg->body))?></p></div>
    <?php endforeach;
    pl_form('reply','stack',$id);pl_message('Reply'); ?>
    <button class="btn">Send reply</button></form>
    <?php
    $actions=match($state){
        'requested'=>$teacher?['confirmed'=>'Confirm lesson','declined'=>'Decline']:['cancelled'=>'Cancel request'],
        'confirmed'=>($teacher?['completed'=>'Mark complete']:[])+['cancelled'=>'Cancel lesson'],
        default=>[]
    };
    if($actions){
        pl_form('change','line',$id);
        foreach($actions as $val=>$action) echo '<button name="state" class="pill" value="'.esc_attr($val).'">'.esc_html($action).'</button>';
        echo '</form>';
    }
    if(!$teacher && $state==='completed' && !$thread->reviewed):
        pl_form('review','stack',$id);
        pl_select('stars','Your rating',[5=>'5 stars',4=>'4 stars',3=>'3 stars',2=>'2 stars',1=>'1 star']);
        pl_message('Public review under your display name'); ?>
        <button class="pill">Submit review</button></form>
    <?php endif;?>
    </div>
    </details>
<?php endforeach;?>
</section>
</div>
