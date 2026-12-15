<?php
$member=(int)tl_query('member')?:$uid;
if($member!==$uid&&!tl_can('manage_team'))$member=$uid;
if(!tl_member_of($member,$ws)||!tl_umeta($member,'bookable'))$member=$bookable?$uid:($bookables[0]->ID??0);
?>
<?php if(!$member):?>
<div class="empty-state"><span class="es-ic"><?=tt_icon('clock',28)?></span><h2>Nobody takes appointments yet</h2><p>Turn on appointments for a team member in Team and roles.</p></div>
<?php else:
$own=get_user_meta($member,'tl_hours',true);
$hours=is_array($own)?$own:tl_staff_hours($member,$ws);?>
<?php if(tl_can('manage_team')&&count($bookables)>1):?>
<div class="people tabs-people"><?php foreach($bookables as $u):?><a class="chip<?=$u->ID===$member?' on':''?>" href="<?=esc_url(tl_app_url('availability',['member'=>$u->ID]))?>"><?=tt_avatar($u->ID,22)?><?=esc_html($u->display_name)?></a><?php endforeach?></div>
<?php endif?>
<form class="card form narrow-card" method="post">
    <?php tt_nonce('hours_save')?><input type="hidden" name="member" value="<?=(int)$member?>">
    <h2><?=$member===$uid?'Your working hours':esc_html(get_the_author_meta('display_name',$member)).'\'s working hours'?></h2>
    <p class="muted">Patients can only book inside these hours, and only while the clinic is open.</p>
    <?php tt_hours_editor($hours,tl_clinic_hours($ws))?>
    <div class="form-foot"><button class="btn btn-primary"><span>Save hours</span></button></div>
</form>
<?php endif;
