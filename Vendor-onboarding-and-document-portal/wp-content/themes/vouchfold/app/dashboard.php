<?php defined('ABSPATH') || exit;
$vendors=vf_visible_vendors($org,$uid,['meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]);
$by_state=array_fill_keys(array_keys(VF_STATES),[]);
$review=[];$ready=[];$expiring=[];$overdue=[];$kicks=[];
$today=vf_today();
foreach($vendors as $v){
    $st=vf_meta($v,'state');
    $by_state[$st][]=$v;
    $p=vf_progress($v);
    if(vf_can('doc.review') && $p['review'])$review[]=[$v,$p['review']];
    if($st==='submitted' && $p['all_approved'] && vf_can_approve($v))$ready[]=$v;
    if(in_array($st,VF_OPEN_STATES,true) && vf_meta($v,'due') && vf_meta($v,'due')<$today)$overdue[]=$v;
    $k=vf_meta($v,'kickoff');
    if(is_array($k) && !empty($k['date']) && $k['date']>=$today)$kicks[]=[$v,$k];
    if(in_array($st,['approved','submitted','changes'],true))foreach(vf_current_docs($v) as $d){
        $ds=vf_doc_state($d);
        if($ds==='expired' || vf_doc_expiring($d,$org))$expiring[]=[$v,$d];
    }
}
usort($expiring,fn($a,$b)=>strcmp((string)vf_meta($a[1],'expires'),(string)vf_meta($b[1],'expires')));
usort($kicks,fn($a,$b)=>strcmp($a[1]['date'].$a[1]['time'],$b[1]['date'].$b[1]['time']));
$open=count($by_state['invited'])+count($by_state['started'])+count($by_state['changes']);
$limit=(int)vf_limit($org,'vendors');
$count=vf_vendor_count($org);
$hour=(int)vf_now()->format('G');
$hello=$hour<12?'Good morning':($hour<17?'Good afternoon':'Good evening');
$first=strtok($me->display_name,' ');
$feed=vf_alerts($org,$uid,8);
$columns=['invited'=>'Invited','started'=>'In progress','submitted'=>'In review','changes'=>'Changes requested','approved'=>'Approved'];
?>
<section class="hello" data-reveal>
    <div>
        <h2 class="h-sub"><?=esc_html($hello.', '.$first)?></h2>
        <p class="muted"><?php
            $bits=[];
            if($review)$bits[]=array_sum(array_column($review,1)).' '.(array_sum(array_column($review,1))===1?'document':'documents').' to review';
            if($ready)$bits[]=count($ready).' '.(count($ready)===1?'vendor':'vendors').' ready to approve';
            if($expiring)$bits[]=count($expiring).' expiring or expired';
            echo esc_html($bits?ucfirst(implode(', ',$bits)).'.':'Nothing is waiting on you right now.');
        ?></p>
    </div>
    <?php if(vf_meta($org,'status')==='trialing'):?>
        <a class="trial-pill" href="<?=esc_url(vf_app_url('billing'))?>"><?=vft_icon('sparkles',15)?>Growth trial · <?=esc_html(vf_status_label($org))?></a>
    <?php endif?>
</section>

<?php if(!$vendors && vf_can('vendor.invite')):?>
<section class="card start" data-reveal>
    <h2 class="card-h"><?=vft_icon('rocket',19)?>Get your first vendor through</h2>
    <ol class="start-steps" data-stagger>
        <li class="ok"><span><?=vft_icon('check',14)?></span><b>Create the workspace</b><small>Done. Three checklists are ready for <?=esc_html(VF_INDUSTRIES[vf_meta($org,'industry')][0]??'your industry')?>.</small></li>
        <li><span>2</span><b>Check a checklist</b><small>Turn documents on or off to match what you ask for today. <a href="<?=esc_url(vf_app_url('checklists'))?>">Open checklists</a></small></li>
        <li><span>3</span><b>Invite a vendor</b><small>Start with one whose insurance runs out soonest. <a href="<?=esc_url(vf_app_url('invite'))?>">Invite a vendor</a></small></li>
        <li><span>4</span><b>Bring in your team</b><small>Requesters invite, reviewers check documents. <a href="<?=esc_url(vf_app_url('team'))?>">Invite teammates</a></small></li>
    </ol>
</section>
<?php endif?>

<section class="kpis" data-stagger>
    <a class="kpi" href="<?=esc_url(vf_app_url('vendors',0,['st'=>'open']))?>"><span class="k-ico"><?=vft_icon('send',18)?></span><b data-count="<?=(int)$open?>"><?=(int)$open?></b><span>Onboarding</span></a>
    <a class="kpi" href="<?=esc_url(vf_app_url('vendors',0,['st'=>'submitted']))?>"><span class="k-ico rev"><?=vft_icon('inbox',18)?></span><b data-count="<?=count($by_state['submitted'])?>"><?=count($by_state['submitted'])?></b><span>In review</span></a>
    <a class="kpi" href="<?=esc_url(vf_app_url('vendors',0,['st'=>'approved']))?>"><span class="k-ico ok"><?=vft_icon('badge-check',18)?></span><b data-count="<?=count($by_state['approved'])?>"><?=count($by_state['approved'])?></b><span>Approved</span></a>
    <a class="kpi" href="<?=esc_url(vf_app_url('documents',0,['show'=>'expiring']))?>"><span class="k-ico warn"><?=vft_icon('hourglass',18)?></span><b data-count="<?=count($expiring)?>"><?=count($expiring)?></b><span>Expiring or expired</span></a>
    <div class="kpi plan-use">
        <span class="k-ico"><?=vft_icon('gauge',18)?></span>
        <b><?=(int)$count?><small> / <?=$limit?(int)$limit:'∞'?></small></b><span>Vendors on <?=esc_html(VF_PLANS[vf_plan($org)]['name'])?></span>
        <?php if($limit):?><i class="meter" style="--p:<?=min(100,round($count/$limit*100))?>%"><i></i></i><?php endif?>
    </div>
</section>

<div class="dash-grid">
    <div class="dash-main">
        <?php if($review || $ready):?>
        <section class="card needs" data-reveal>
            <div class="card-head"><h2>Waiting on you</h2></div>
            <ul class="task-list">
                <?php foreach($ready as $v):?>
                <li class="t-ready"><?=vft_avatar(vf_name($v->ID),$v->ID,36)?><span class="grow"><b><?=esc_html(vf_name($v->ID))?></b><small>Every document approved. Ready for your final sign-off.</small></span><a class="btn sm wax" href="<?=esc_url(vf_app_url('vendor',$v->ID).'#decide')?>"><?=vft_icon('stamp',15)?>Approve</a></li>
                <?php endforeach; foreach($review as [$v,$n]):?>
                <li><?=vft_avatar(vf_name($v->ID),$v->ID,36)?><span class="grow"><b><?=esc_html(vf_name($v->ID))?></b><small><?=(int)$n?> <?=$n===1?'document':'documents'?> to review · <?=esc_html(VF_STATES[vf_meta($v,'state')])?></small></span><a class="btn sm ghost" href="<?=esc_url(vf_app_url('vendor',$v->ID).'#docs')?>">Review</a></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>

        <section class="card pipe-card" data-reveal>
            <div class="card-head"><h2>Onboarding board</h2><a class="muted" href="<?=esc_url(vf_app_url('vendors'))?>">All vendors</a></div>
            <div class="pipeline">
                <?php foreach($columns as $st=>$label): $list=$by_state[$st]; if($st==='approved')$list=array_slice($list,0,4);?>
                <div class="lane l-<?=esc_attr($st)?>">
                    <p class="lane-h"><?=esc_html($label)?><span><?=count($by_state[$st])?></span></p>
                    <?php foreach($list as $i=>$v): $p=vf_progress($v); $due=vf_meta($v,'due');?>
                    <a class="v-card" href="<?=esc_url(vf_app_url('vendor',$v->ID))?>" style="--i:<?=(int)$i?>">
                        <b><?=esc_html(vf_name($v->ID))?></b>
                        <small><?=esc_html(vf_meta($v,'packet'))?></small>
                        <span class="vc-foot"><span class="bar" style="--p:<?=(int)$p['pct']?>%"><i></i></span><em><?=(int)$p['pct']?>%</em></span>
                        <?php if($due && in_array($st,VF_OPEN_STATES,true)):?><span class="due<?=$due<$today?' late':''?>"><?=vft_icon('calendar',12)?><?=$due<$today?'Overdue':'Due '.esc_html(vf_date_label($due))?></span><?php endif?>
                    </a>
                    <?php endforeach; if(!$by_state[$st]):?><p class="lane-empty">None</p><?php endif?>
                </div>
                <?php endforeach?>
            </div>
        </section>

        <section class="card" data-reveal>
            <div class="card-head"><h2>Expiring and expired</h2><a class="muted" href="<?=esc_url(vf_app_url('documents',0,['show'=>'expiring']))?>">All documents</a></div>
            <?php if($expiring):?>
            <ul class="exp-list">
                <?php foreach(array_slice($expiring,0,6) as [$v,$d]): $days=vf_days_until(vf_meta($d,'expires'));?>
                <li>
                    <span class="exp-days<?=$days<0?' gone':($days<=14?' soon':'')?>"><b><?=$days<0?'!':(int)$days?></b><small><?=$days<0?'expired':($days===1?'day':'days')?></small></span>
                    <span class="grow"><a href="<?=esc_url(vf_app_url('vendor',$v->ID).'#docs')?>"><b><?=esc_html(vf_name($v->ID))?></b></a><small><?=esc_html(vf_meta($d,'label'))?> · <?=$days<0?'expired':'expires'?> <?=esc_html(vf_date_label(vf_meta($d,'expires'),'M j, Y'))?></small></span>
                    <?=vft_doc_state($d,$org)?>
                </li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty">Nothing expires in the next <?=(int)vf_oset($org,'remind_days',30)?> days.</p><?php endif?>
        </section>
    </div>
    <aside class="dash-side">
        <section class="card" data-reveal style="--d:.05s">
            <div class="card-head"><h2>Kickoff calls</h2></div>
            <?php if($kicks):?>
            <ul class="kick-list">
                <?php foreach(array_slice($kicks,0,5) as [$v,$k]): $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$k['date'].' '.$k['time'],wp_timezone());?>
                <li><span class="kb-date sm"><small><?=esc_html($when->format('M'))?></small><b><?=esc_html($when->format('j'))?></b></span><span><a href="<?=esc_url(vf_app_url('vendor',$v->ID))?>"><b><?=esc_html(vf_name($v->ID))?></b></a><small><?=esc_html($when->format('D g:i a'))?> · <?=(int)$k['len']?> min</small></span></li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty"><?=vf_limit($org,'kickoff')?'No calls booked. Vendors can book one from their portal.':'Kickoff calls come with Growth and Scale.'?></p><?php endif?>
        </section>
        <?php if($overdue):?>
        <section class="card" data-reveal style="--d:.08s">
            <div class="card-head"><h2>Overdue</h2><span class="muted"><?=count($overdue)?></span></div>
            <ul class="mini-list">
                <?php foreach(array_slice($overdue,0,5) as $v):?>
                <li><a href="<?=esc_url(vf_app_url('vendor',$v->ID))?>"><?=esc_html(vf_name($v->ID))?></a><small>due <?=esc_html(vf_date_label(vf_meta($v,'due')))?></small></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>
        <section class="card" data-reveal style="--d:.1s">
            <div class="card-head"><h2>Activity</h2><a class="muted" href="<?=esc_url(vf_app_url('alerts'))?>">All</a></div>
            <ul class="feed" data-stagger>
                <?php foreach($feed as $a):?>
                <li class="k-<?=esc_attr(vf_meta($a,'kind'))?>"><?=vft_alert_icon(vf_meta($a,'kind'))?><a href="<?=esc_url(vft_alert_link($a))?>"><?=esc_html(vf_name($a->ID))?></a><time><?=esc_html(vf_ago($a->post_date))?></time></li>
                <?php endforeach; if(!$feed):?><li class="empty">Vendor activity shows up here.</li><?php endif?>
            </ul>
        </section>
    </aside>
</div>
