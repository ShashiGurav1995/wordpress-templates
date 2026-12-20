<?php defined('ABSPATH') || exit;
$ym=ds_query('ym');
$first=preg_match('/^\d{4}-\d{2}$/',$ym)?ds_date($ym.'-01'):null;
$first??=ds_now()->modify('first day of this month')->setTime(0,0);
$last=$first->modify('last day of this month');
$team=ds_query('team');
if($team!=='' && !in_array($team,ds_teams($org),true))$team='';
$gridStart=$first->modify('-'.((int)$first->format('N')-1).' days');
$gridEnd=$last->modify('+'.(7-(int)$last->format('N')).' days');
$hmap=ds_holiday_map($org);
$types=ds_types($org);
$show_pending=ds_query('pending')==='1';
$leave=ds_off_between($org,$gridStart->format('Y-m-d'),$gridEnd->format('Y-m-d'),$show_pending?['approved','pending']:['approved']);
$byday=[];
foreach($leave as $l){
    $a=(int)$l->post_author;
    if($team!=='' && ds_team_of($a)!==$team)continue;
    $u=get_userdata($a); if(!$u)continue;
    for($d=ds_date(max(ds_meta($l,'start'),$gridStart->format('Y-m-d')));$d && $d<=ds_date(min(ds_meta($l,'end'),$gridEnd->format('Y-m-d')));$d=$d->modify('+1 day')){
        $k=$d->format('Y-m-d');
        if(!ds_is_workday($org,$k,$hmap))continue;
        $byday[$k][]=['l'=>$l,'u'=>$u];
    }
}
$today=ds_now()->format('Y-m-d');
$args=array_filter(['team'=>$team,'pending'=>$show_pending?'1':'']);
$max=(int)ds_oset($org,'max_off',0);
?>
<div class="cal-bar" data-reveal>
    <div class="cal-nav">
        <a class="icon-btn" href="<?=esc_url(ds_app_url('calendar',0,$args+['ym'=>$first->modify('-1 month')->format('Y-m')]))?>" title="Previous month"><?=dst_icon('chevron-left',20)?><span class="sr">Previous month</span></a>
        <h2><?=esc_html($first->format('F Y'))?></h2>
        <a class="icon-btn" href="<?=esc_url(ds_app_url('calendar',0,$args+['ym'=>$first->modify('+1 month')->format('Y-m')]))?>" title="Next month"><?=dst_icon('chevron-right',20)?><span class="sr">Next month</span></a>
        <a class="btn sm ghost" href="<?=esc_url(ds_app_url('calendar',0,$args))?>">Today</a>
    </div>
    <form class="cal-filters" data-autosubmit>
        <input type="hidden" name="ym" value="<?=esc_attr($first->format('Y-m'))?>">
        <label><span class="sr">Team</span><select name="team"><option value="">All teams</option><?php foreach(ds_teams($org) as $t):?><option <?=selected($team,$t,false)?>><?=esc_html($t)?></option><?php endforeach?></select></label>
        <label class="check"><input type="checkbox" name="pending" value="1" <?=checked($show_pending)?>> Show pending</label>
        <noscript><button class="btn sm ghost">Filter</button></noscript>
    </form>
</div>
<ul class="legend" data-reveal>
    <?php foreach($types as $k=>$t):?><li style="--c:<?=esc_attr(ds_color($t['color']))?>"><i></i><?=esc_html($t['label'])?></li><?php endforeach?>
    <li class="lg-hol"><i></i>Holiday</li>
    <?php if($max):?><li class="lg-full"><i></i>Coverage limit reached (<?=$max?>)</li><?php endif?>
</ul>
<div class="month card" data-reveal style="--d:.05s">
    <div class="m-head"><?php foreach(DS_DAYS as $d):?><span><?=esc_html($d)?></span><?php endforeach?></div>
    <div class="m-grid">
    <?php $i=0; for($d=$gridStart;$d<=$gridEnd;$d=$d->modify('+1 day')): $k=$d->format('Y-m-d'); $in=$d->format('m')===$first->format('m'); $work=ds_is_workday($org,$k,$hmap) || isset($hmap[$k]); $items=$byday[$k]??[];
        $cls=['m-day'];if(!$in)$cls[]='out';if(!in_array($d->format('D'),(array)ds_oset($org,'work_days',DS_DAYS),true))$cls[]='rest';if(isset($hmap[$k]))$cls[]='hol';if($k===$today)$cls[]='today';if($max && count($items)>=$max)$cls[]='full';?>
        <div class="<?=esc_attr(implode(' ',$cls))?>" style="--i:<?=$i++?>">
            <span class="m-num"><?=esc_html($d->format('j'))?></span>
            <?php if(isset($hmap[$k])):?><span class="m-hol"><?=esc_html($hmap[$k])?></span><?php endif?>
            <?php foreach(array_slice($items,0,3) as $it): $t=$types[ds_meta($it['l'],'type')]??null;?>
                <a class="m-ev<?=ds_meta($it['l'],'state')==='pending'?' pend':''?><?=$it['u']->ID===$uid?' me':''?>" style="--c:<?=esc_attr(ds_color($t['color']??'slate'))?>" href="<?=esc_url(((int)$it['l']->post_author===$uid || ds_can_approve_for((int)$it['l']->post_author))?ds_app_url('leave',$it['l']->ID):ds_app_url('calendar',0,$args+['ym'=>$first->format('Y-m')]))?>" title="<?=esc_attr($it['u']->display_name.', '.($t['label']??'Leave').(ds_meta($it['l'],'half')?' (half day)':'').(ds_meta($it['l'],'state')==='pending'?', pending':''))?>"><?=esc_html(strtok($it['u']->display_name,' '))?><?=ds_meta($it['l'],'half')?' ½':''?></a>
            <?php endforeach?>
            <?php if(count($items)>3):?><span class="m-more">+<?=count($items)-3?> more</span><?php endif?>
            <?php if($in && $work && !isset($hmap[$k]) && $k>=$today && ds_can('leave.request')):?><a class="m-add" href="<?=esc_url(ds_app_url('request',0,['from'=>$k,'to'=>$k]))?>" title="Request <?=esc_attr($d->format('M j'))?> off"><?=dst_icon('plus',14)?><span class="sr">Request <?=esc_html($d->format('M j'))?> off</span></a><?php endif?>
        </div>
    <?php endfor?>
    </div>
</div>
<section class="card agenda" data-reveal style="--d:.1s">
    <h2 class="card-h">This month, as a list</h2>
    <ul class="offlist">
    <?php $seen=[]; foreach($leave as $l): if(isset($seen[$l->ID]) || ds_meta($l,'end')<$first->format('Y-m-d') || ds_meta($l,'start')>$last->format('Y-m-d'))continue; $seen[$l->ID]=1; $u=get_userdata($l->post_author); if(!$u || ($team!=='' && ds_team_of($u->ID)!==$team))continue;?>
        <li><?=dst_avatar($u->display_name,$u->ID,30)?><span><b><?=esc_html($u->display_name)?></b><small><?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?> · <?=esc_html(ds_days_label(ds_meta($l,'days')))?></small></span><?=dst_type_chip($org,ds_meta($l,'type'))?><?=ds_meta($l,'state')==='pending'?dst_state('pending'):''?></li>
    <?php endforeach; if(!$seen):?><li class="empty">Nobody is off this month<?=$team?' on '.esc_html($team):''?>.</li><?php endif?>
    </ul>
</section>
