<?php defined('ABSPATH') || exit;
global $wpdb;
$m=vale_member();
if($page!=='workspace' || !$m):
    $signup=$page==='signup';
    $token=vale_get('invite');
    $invite=vale_invite($token);
?>
<section class="auth">
<?=rv_logo()?>
<div class="card">
<?php if($page==='workspace'):?>
<h1>Create a workspace</h1><p>You’re signed in as <?=esc_html(wp_get_current_user()->display_name)?>.</p>
<form method="post" class="stack"><?php vale_form('workspace');rv_error();?>
<label>Business name<input name="org" required maxlength="120"></label><button class="btn">Create workspace</button>
<a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></form>
<?php elseif($signup && $token && !$invite):?>
<h1>Invite unavailable</h1><p>This link is invalid or expired. Ask the owner for a new one.</p>
<?php else:?>
<h1><?=$signup?($invite?'Join your team':'Start for free'):'Welcome back'?></h1>
<p><?=$signup?($invite?'Join '.esc_html(vale_org($invite->org)->name).' as a '.esc_html($invite->role).'.':'Create a workspace. No credit card required.'):'Log in to your equipment workspace.'?></p>
<form class="stack" method="post">
<?php vale_form($page);rv_error();?>
<input type="hidden" name="plan" value="<?=esc_attr(vale_get('plan'))?>"><input type="hidden" name="period" value="<?=esc_attr(vale_get('period'))?>">
<?php if($signup):?>
<label>Full name<input name="fullname" autocomplete="name" required maxlength="80" value="<?=esc_attr(vale_text('fullname'))?>"></label>
<?php if($invite):?><input type="hidden" name="invite" value="<?=esc_attr($token)?>">
<?php else:?><label>Business name<input name="org" autocomplete="organization" required maxlength="120" value="<?=esc_attr(vale_text('org'))?>"></label><?php endif; endif;?>
<label>Email address<input name="email" type="email" maxlength="100" autocomplete="email" required value="<?=esc_attr($invite->email??vale_text('email'))?>" <?=$invite?'readonly':''?>></label>
<label>Password<input type="password" name="password" autocomplete="<?=$signup?'new':'current'?>-password" required <?=$signup?'minlength="10" maxlength="256" placeholder="At least 10 characters"':''?>></label>
<?php if(!$signup):?><div class="bar"><label><input type="checkbox" name="remember"> Remember me</label><a href="<?=esc_url(wp_lostpassword_url(home_url('/login/')))?>">Forgot password?</a></div><?php endif;?>
<button class="btn"><?=$signup?'Create account':'Log in'?> <?=rv_icon('arrow-right')?></button>
</form>
<div class="alternate"><?=$signup?'Already have an account?':'New to Kitvane?'?> <a href="<?=rv_url($signup?'login':'signup')?>"><?=$signup?'Log in':'Sign up free'?></a></div>
<?php endif;?>
</div></section>
<?php return; endif;
$org=vale_org($m->org);
$owner=$m->role==='Owner';
$manage=$m->role!=='Contributor';
$team=vale_team($m->org);
$names=[0=>'Unassigned'];
foreach($team as $person) if($person->account) $names[$person->account]=get_userdata($person->account)->display_name??'Former member';
$tabs=['dashboard'=>['Dashboard','layout-dashboard'],'assets'=>['Equipment','briefcase-business'],'calendar'=>['Calendar','calendar-days'],'bookings'=>['Bookings','list-checks'],'alerts'=>['Alerts','bell'],'team'=>['Team','users']];
if($owner) $tabs['billing']=['Billing','credit-card'];
$tab=vale_get('tab','dashboard');
if(!isset($tabs[$tab]) && !in_array($tab,['asset','reserve'],true)) $tab='dashboard';
$current=['asset'=>'assets','reserve'=>'bookings'][$tab]??$tab;
$now=current_time('mysql');
$bookings=$wpdb->get_results($wpdb->prepare("SELECT b.*,a.name,a.tag,a.location FROM ".vale_table('bookings')." b JOIN ".vale_table('assets')." a ON a.id=b.asset AND a.org=b.org WHERE b.org=%d ORDER BY b.starts",$org->id));
$late=array_filter($bookings,fn($b)=>$b->stage==='Out' && $b->ends<$now);
$unread=$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.vale_table('events').' WHERE org=%d AND id>%d',$org->id,$m->seen));
$id=absint(vale_get('id'));
$r=kit_booking($org->id,$id);
function rv_app($tab,$args=[]){return rv_url('workspace',['tab'=>$tab]+$args);}
function rv_time($date){return esc_html(human_time_diff(strtotime($date.' UTC'),time()).' ago');}
function rv_fields($record){
    echo '<input type="hidden" name="id" value="'.(int)($record->id??0).'"><input type="hidden" name="version" value="'.(int)($record->version??0).'">';
}
?>
<div class="app-shell">
<aside class="side">
<?=rv_logo()?>
<div class="org"><?=rv_icon('building-2')?><?=esc_html($org->name)?></div>
<div class="tab-list"><?php foreach($tabs as $key=>[$name,$icon]):?>
<a class="<?=$current===$key?'active':''?>" href="<?=rv_app($key)?>"><?=rv_icon($icon)?><?=$name?><?php if($key==='alerts'&&$unread):?><b><?=$unread?></b><?php endif;?></a>
<?php endforeach;?></div>
<div class="user"><strong><?=esc_html(wp_get_current_user()->display_name)?></strong><small><?=$m->role?></small>
<a href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=rv_icon('log-out')?>Log out</a></div>
</aside>
<div class="desk">
<div class="bar title"><h1><?=($tabs[$tab][0]??(($id?'Edit ':'Add ').($tab==='asset'?'equipment':'booking')))?></h1>
<?php if(in_array($tab,['dashboard','bookings','calendar'])):?><a class="btn" href="<?=rv_app('reserve')?>"><?=rv_icon('plus')?>New booking</a>
<?php elseif($tab==='assets'&&$manage):?><a class="btn" href="<?=rv_app('asset')?>"><?=rv_icon('plus')?>Add equipment</a><?php endif;?></div>
<?php rv_error();
$notice=vale_get('notice');
$notices=['saved'=>'Changes saved.','deleted'=>'Booking removed.','requested'=>'Plan request saved for the site administrator. No payment was taken.','pending'=>'Checkout complete. Your plan will update after payment confirmation.'];
if(isset($notices[$notice])) echo '<p class="notice">'.$notices[$notice].'</p>';
if(in_array($tab,['dashboard','assets','bookings','reserve','asset','calendar'],true)) require __DIR__.'/equipment.php';
else require __DIR__.'/settings.php';
?></div></div>