<?php
defined('ABSPATH') || exit;
$user=wp_get_current_user();
$wid=clk_wid();
$role=clk_role();
$owner=$role==='Owner';
$customer=$role==='Customer';
$writer=$owner||$role==='Agent';
$create=$writer||$customer;
$org=get_option('clk_name_'.$wid);
$tabs=['dashboard'=>'layout-dashboard','warranties'=>'shield-check','claims'=>'clipboard-list'];
if(!$customer) $tabs['alerts']='bell';
if($owner) $tabs+=['team'=>'users','billing'=>'credit-card'];
$tab=clk_get('tab')?:'dashboard';
if(!isset($tabs[$tab])) $tab='dashboard';
$events=clk_rows('event',0,0,100);
$read=(int)get_user_meta($user->ID,'clk_read',true);
$new=count(array_filter($events,fn($e)=>$e['id']>$read));
$warranties=clk_rows('warranty');
$claims=clk_rows('claim');
$active=array_filter($warranties,fn($w)=>!clk_expired($w)&&$w['state']==='Verified');
$open=array_filter($claims,fn($c)=>in_array($c['state'],['Submitted','In review']));
$notices=['welcome'=>'Welcome to your workspace.','deleted'=>'Record deleted.','saved'=>'Changes saved.','checkout'=>'Checkout complete. Your plan will update after confirmation.','preview'=>'Preview updated. No payment was taken.'];
function cl_date($date){return esc_html(get_date_from_gmt($date,'M j, Y · g:i a'));}
function cl_day($date){return esc_html(wp_date('M j, Y',strtotime($date.' UTC'),new DateTimeZone('UTC')));}
function cl_status($r) {
    if ($r['kind']==='claim') return $r['state'];
    return $r['state']==='Pending'?'Pending':(clk_expired($r)?'Expired':'Active');
}
function cl_badge($r) {
    $s=cl_status($r);
    return '<span class="badge '.esc_attr(sanitize_title($s)).'">'.esc_html($s).'</span>';
}
function cl_records($list,$all,$claims=false,$dash=false) {
    $tab=$claims?'claims':'warranties';
    if(!$list) { ?>
    <div class="empty"><?=cl_icon($claims?'clipboard-list':'package-check',38)?><h3>No <?=$tab?> yet</h3>
    <p><?=$claims?'Claims will appear here once filed against an active warranty.':'Registered products and their coverage dates will appear here.'?></p></div>
    <?php return; }
    if(!$dash):?>
    <div class="tools"><input id="find" type="search" aria-label="Search records" placeholder="Search by product, ID, serial or customer"><select id="filter" aria-label="Filter by status"><option value="">All statuses</option>
    <?php foreach($claims?CLK_STATES:['Active','Expired','Pending'] as $state):?><option><?=$state?></option><?php endforeach;?></select></div>
    <p id="no-results" hidden>No records found. Try another search or filter.</p>
    <?php endif;
    foreach ($list as $r):
        $w=$claims?($all[$r['parent_id']]??null):$r;
        if(!$w) continue;?>
        <a class="entry" data-row="<?=esc_attr(cl_status($r))?>" href="<?=cl_app($tab,['view'=>$r['id']])?>">
        <div><small><?=clk_number($r['kind'],$r['id'])?></small><strong><?=esc_html($claims?$r['issue']:$w['product'])?></strong>
        <small><?=esc_html(($claims?$w['product'].' · ':'').$w['serial'].' · '.$w['customer'])?></small></div>
        <div class="entrydate"><small><?=$claims?'Updated':'Expires'?></small><?=$claims?cl_date($r['updated']):cl_day($w['expires'])?></div>
        <?=cl_badge($r).cl_icon('chevron-right',18)?></a>
    <?php endforeach;
}
?>
<div class="portal">
<aside>
<?php cl_brand();if($wid):?>
<nav aria-label="Workspace">
<?php foreach($tabs as $key=>$icon):?><a href="<?=cl_app($key)?>" class="<?=$tab===$key?'selected':''?>"><?=cl_icon($icon).ucfirst($key)?><?php if($key==='alerts' && $new):?><b><?=$new?></b><?php endif;?></a><?php endforeach;?>
</nav><?php endif;?>
<div class="profile"><strong><?=esc_html($user->display_name)?></strong><small><?=esc_html($role)?></small><?php cl_form('logout');?><button class="textlink"><?=cl_icon('log-out',16)?> Log out</button></form></div>
</aside>
<main class="desk">
<?php cl_error();
if(!$wid || !$role):?>
<section class="panel stack">
<?php if(get_user_meta($user->ID,'clk_removed',true)):?><h2>Workspace access removed</h2><p>Contact your workspace owner to request access.</p>
<?php else:?><h2>Create a workspace</h2><?php cl_form('create',[],'stack');cl_field('organization','Business name');?><button class="btn">Create workspace</button></form><?php endif;?></section>
<?php else:?>
<div class="org"><?=cl_icon('building-2',18)?> <?=esc_html($org)?> <span> / <?=esc_html($role)?></span></div>
<header class="spread titlebar"><h1><?=ucfirst($tab)?></h1>
<?php if($create && in_array($tab,['dashboard','claims','warranties']) && !clk_get('edit') && !clk_get('view')):?>
<div class="cluster">
<?php if($tab!=='claims'):?><a class="btn small" href="<?=cl_app('warranties',['edit'=>'new'])?>"><?=cl_icon('plus',18)?> Register product</a><?php endif;?>
<?php if($tab!=='warranties'):?><a class="btn small <?=$tab==='dashboard'?'secondary':''?>" href="<?=cl_app('claims',['edit'=>'new'])?>"><?=cl_icon('file-plus',18)?> New claim</a><?php endif;?>
</div><?php endif;?></header>
<?php if(isset($notices[clk_get('notice')])):?><p class="message" role="status"><?=$notices[clk_get('notice')]?></p><?php endif;?>
<?php if($tab==='billing'): require __DIR__.'/plans.php';
elseif($tab==='team'): require __DIR__.'/team.php';
elseif($tab==='dashboard'):?>
<div class="metrics">
<?php foreach([
['Active warranties','warranties',count($active),'shield-check'],
['Pending verification','warranties',count(array_filter($warranties,fn($w)=>$w['state']==='Pending')),'clock'],
['Open claims','claims',count($open),'clipboard-list']
] as [$label,$to,$count,$icon]):?><a class="panel" href="<?=cl_app($to)?>"><?=cl_icon($icon,23)?><strong><?=$count?></strong><?=$label?></a><?php endforeach;?>
</div>
<?php if($owner && !$warranties):?><div class="message"><b>Set up your customer portal</b><p>Register a product here or <a class="textlink" href="<?=cl_app('team')?>">copy your registration link</a> for customers.</p></div><?php endif;?>
<?php foreach(['claims'=>$claims,'warranties'=>$warranties] as $key=>$rows):?>
<section class="panel"><div class="spread"><h2>Recent <?=$key?></h2><a class="textlink" href="<?=cl_app($key)?>">View all <?=cl_icon('arrow-right',16)?></a></div>
<?php cl_records(array_slice($rows,0,5,true),$warranties,$key==='claims',true);?></section>
<?php endforeach;
elseif($tab==='alerts'):?>
<section class="panel"><div class="spread"><h2>Recent activity</h2>
<?php if($new):cl_form('read',['latest'=>array_key_first($events)]);?><button class="textlink">Mark all as read</button></form><?php endif;?></div>
<?php if(!$events):?><p class="empty">Warranty and claim updates will appear here.</p><?php endif;?>
<?php foreach($events as $event): $related=$event['target']==='claim'?$claims:$warranties;?>
<div class="event <?=$event['id']>$read?'unread':''?>">
<?=cl_icon('bell',18)?><div><strong><?=esc_html($event['message'])?></strong><small><?=esc_html($event['actor'])?> · <?=cl_date($event['updated'])?></small></div>
<?php if(isset($related[$event['parent_id']])):?><a class="textlink" href="<?=cl_app($event['target']==='claim'?'claims':'warranties',['view'=>$event['parent_id']])?>">View</a><?php endif;?></div>
<?php endforeach;?></section>
<?php else:require __DIR__.'/record.php';endif;endif;?>
</main></div>
