<?php
$id=get_queried_object_id();
if(!tp_verified($id)){
    echo '<p class="notice">This profile is awaiting verification.</p>';
    return;
}
$price=(int)tp_meta($id,'price');
$hours=[];
for($h=(int)tp_meta($id,'start');$h<=(int)tp_meta($id,'end');$h++) $hours[$h]=sprintf('%02d:00 – %02d:00',$h,$h+1);
?>
<a class="line back" href="<?=pl_link()?>#results"><?=pl_icon('prev',17)?>All tutors</a>
<div class="split">
<div class="stack">
<div class="profile-intro">
<div class="photo"><img src="<?=pl_img($id)?>" alt="<?=esc_attr(get_the_title($id))?>"><?php pl_save($id); ?></div>
<div class="stack">
<div class="line"><?php pl_badge(); pl_stars($id);?></div>
<h1><?=esc_html(get_the_title($id))?></h1>
<h3><?=esc_html(tp_meta($id,'subject'))?> · <?=esc_html(tp_meta($id,'speciality'))?></h3>
<div class="line"><?=pl_icon('pin')?><?=esc_html(tp_meta($id,'area'))?>, London</div>
</div></div>
<div class="chips">
<span><?=esc_html(tp_meta($id,'level'))?></span>
<span><?=(int)tp_meta($id,'years')?> years teaching</span>
<span>In your home</span>
</div>
<h2>About me</h2>
<p><?=nl2br(esc_html(get_post_field('post_content',$id)))?></p>
<p class="line"><?=pl_icon('verified')?><?=esc_html(tp_meta($id,'qualification'))?></p>
<p class="line"><?=pl_icon('clock')?><?=esc_html(implode(', ',array_map(fn($n)=>TP_DAYS[$n],(array)tp_meta($id,'days'))))?></p>
</div>
<aside class="panel stack booking" data-busy="<?=esc_attr(wp_json_encode(tp_busy_times($id)))?>">
<h2>£<?=$price?> <small>per hour</small></h2>
<p>Request a one-hour home lesson. Pay your tutor directly after the lesson.</p>
<?php if(tp_meta($id,'sample')): ?><small class="notice">This is a fictional tutor. You can try the request flow, but no one will reply. Use sample details only.</small><?php endif;?>
<?php if(!is_user_logged_in() || tp_family()): ?>
<?php pl_form('book','stack lesson-form'); pl_hidden('tutor',$id);
pl_select('date','Lesson date',tp_slots($id));
pl_select('hour','Time in London',$hours);
pl_message('Learning goals (optional)',false); ?>
<button class="btn"><?=is_user_logged_in()?'Request lesson':'Log in to request a lesson'?> <?=pl_icon('arrow')?></button>
</form>
<details><summary><?=pl_icon('chat')?> Send an enquiry</summary>
<?php pl_form('enquire','stack lesson-form'); pl_hidden('tutor',$id); pl_message('Your question'); ?>
<button class="pill"><?=is_user_logged_in()?'Send message':'Log in to send'?></button></form>
</details>
<?php if(!is_user_logged_in()): ?>
<small>You’ll need a family account to send a request. <a class="under" href="<?=esc_url(add_query_arg('back',$id,tp_url('join')))?>">Sign up</a></small>
<?php endif;?>
<?php else: ?><p class="notice">Sign in with a family account to request lessons or send enquiries.</p><?php endif;?>
</aside>
</div>
<section class="section stack">
<h2>Lesson reviews</h2>
<div class="review-list">
<?php foreach(tp_reviews($id) as $review) pl_review($review);
if(!tp_reviews($id)) echo '<p>No reviews yet.</p>'; ?>
</div>
</section>
