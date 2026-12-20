<?php defined('ABSPATH') || exit;
$docs=lw_sort_by_expiry(lw_active_docs($org,$uid));
$by=['expired'=>[],'critical'=>[],'due'=>[],'valid'=>[]];
foreach($docs as $d)$by[lw_status($d)][]=$d;
$total=count($docs);
$score=$total?(int)floor(($total-count($by['expired']))/$total*100):100;
$renewing=array_filter($docs,fn($d)=>lw_meta($d,'state')==='renewing');
$uploads=array_filter($docs,fn($d)=>is_array(lw_meta($d,'submission')));
$renewed=count(array_filter($docs,'lw_renewed_recently'));
// Twelve weeks of expiries, starting this week.
$weeks=array_fill(0,12,0);
$wstart=lw_now()->setTime(0,0)->modify('-'.((int)lw_now()->format('N')-1).' days');
foreach($docs as $d){
    $e=lw_date((string)lw_meta($d,'expires'));
    if(!$e)continue;
    $w=(int)floor(((int)$wstart->diff($e)->format('%r%a'))/7);
    if($w>=0 && $w<12)$weeks[$w]++;
}
$wmax=max(1,...$weeks);
$soon=[];
$horizon=lw_now()->modify('+14 days')->format('Y-m-d');
foreach($docs as $d)foreach(lw_schedule($d) as $s)if($s['state']==='next' && $s['date']>=lw_today() && $s['date']<=$horizon)$soon[]=$s+['doc'=>$d];
usort($soon,fn($a,$b)=>strcmp($a['date'],$b['date']));
$attention=array_slice(array_merge($by['expired'],$by['critical'],$by['due']),0,8);
$hour=(int)lw_now()->format('G');
$greet=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
$setup=[];
if(lw_can('doc.create')){
    $setup=[
        ['Add your first document',$total>0,lw_app_url('new')],
        ['Check your reminder rules',(bool)get_user_meta($uid,'lw_seen_rules',true),lw_app_url('rules')],
        ['Invite a teammate',count(lw_members($org))>1 || lw_pending_invites($org),lw_app_url('team')],
        ['Import your spreadsheet',$total>=5,lw_app_url('import')],
    ];
    if(count(array_filter($setup,fn($s)=>$s[1]))===count($setup))$setup=[];
}
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?=esc_html(lw_now()->format('l, F j'))?></p>
        <h1 class="h-app"><?=esc_html($greet.', '.strtok($user->display_name,' '))?></h1>
        <p class="sub"><?php $need=count($by['expired'])+count($by['critical'])+count($by['due']);?><?=$total?esc_html($need?$need.' of your '.$total.' documents '.($need===1?'has':'have').' expired or '.($need===1?'is':'are').' coming up for renewal.':'All '.$total.' documents are in date.'):'Nothing tracked yet. Add a document to see your board fill in.'?></p>
    </div>
    <?php if(lw_can('doc.create')):?><div class="head-actions"><a class="btn ghost" href="<?=esc_url(lw_app_url('import'))?>"><?=lwt_icon('file-spreadsheet',17)?>Import</a><a class="btn primary" href="<?=esc_url(lw_app_url('new'))?>"><?=lwt_icon('plus',17)?>Add document</a></div><?php endif?>
</div>

<?php if($setup):?>
<section class="panel setup" data-reveal>
    <h2 class="h-panel"><?=lwt_icon('sparkles',18)?>Get set up</h2>
    <ol class="setup-list">
        <?php foreach($setup as $i=>[$t,$ok,$url]):?>
        <li class="<?=$ok?'ok':''?>"><a href="<?=esc_url($url)?>"><span class="tick"><?=$ok?lwt_icon('check',15):$i+1?></span><?=esc_html($t)?><?=lwt_icon('chevron-right',16)?></a></li>
        <?php endforeach?>
    </ol>
</section>
<?php endif?>

<div class="kpis">
    <?php foreach([
        ['files','Tracked',$total,'','documents',''],
        ['alarm-clock','Due in 30 days',count(array_filter($docs,'lw_due_in_30_days')),'due','documents','due30'],
        ['triangle-alert','Expired',count($by['expired']),'expired','documents','expired'],
        ['badge-check','Renewed',$renewed,'valid','in the last 30 days','renewed30'],
    ] as $i=>[$ic,$label,$n,$tone,$unit,$status]):?>
    <a class="kpi k-<?=$tone?:'base'?>" href="<?=esc_url(lw_app_url('documents',0,['status'=>$status]))?>" data-reveal style="--i:<?=$i?>">
        <span class="kpi-ico"><?=lwt_icon($ic,19)?></span>
        <span class="kpi-label"><?=esc_html($label)?></span>
        <b data-count-up="<?=(int)$n?>"><?=(int)$n?></b>
        <small><?=esc_html($unit)?></small>
    </a>
    <?php endforeach?>
</div>

<div class="dash-grid">
    <section class="panel attention" data-reveal>
        <header class="panel-head"><h2 class="h-panel">Needs attention</h2><a class="link" href="<?=esc_url(lw_app_url('documents'))?>">All documents<?=lwt_icon('arrow-right',15)?></a></header>
        <?php if(!$attention):?>
            <div class="empty"><?=lwt_icon('circle-check',32)?><p><b>All clear.</b> Nothing expires in the next 30 days.</p></div>
        <?php else:?>
        <ul class="att-list">
            <?php foreach($attention as $d):$t=lw_type($d);?>
            <li>
                <a href="<?=esc_url(lw_app_url('doc',$d->ID))?>">
                    <span class="t-ico"><?=lwt_icon(lw_type_icon($t),17)?></span>
                    <span class="att-main"><b><?=esc_html(lw_name($d->ID))?></b><small><?=esc_html(lw_meta($d,'category'))?> · <?=esc_html(lw_member_name(lw_meta($d,'owner')))?><?=is_array(lw_meta($d,'submission'))?' · <em class="new-up">New upload</em>':''?></small></span>
                    <span class="att-st"><?=lwt_status($d)?></span>
                </a>
            </li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>

    <section class="panel score-panel" data-reveal>
        <header class="panel-head"><h2 class="h-panel">On time</h2></header>
        <?php if($total):?>
            <div class="score-big"><?=lwt_ring($score,132,$score.'% of documents are not expired')?></div>
            <p class="center sub">of your documents are in date</p>
        <?php else:?><p class="empty">Add a document to see your on-time percentage.</p><?php endif?>
        <ul class="legend">
            <?php foreach(['valid'=>'Valid','due'=>'Due soon','critical'=>'This week','expired'=>'Expired'] as $k=>$l):?>
            <li><span class="dot st-<?=$k?>"></span><?=esc_html($l)?><b><?=count($by[$k])?></b></li>
            <?php endforeach?>
        </ul>
    </section>

    <section class="panel forecast" data-reveal>
        <header class="panel-head"><h2 class="h-panel">Expiring by week</h2><span class="sub">Next 12 weeks</span></header>
        <div class="bars" role="img" aria-label="<?=esc_attr('Expiries per week for the next 12 weeks: '.implode(', ',$weeks))?>">
            <?php foreach($weeks as $i=>$n):?>
            <div class="bar<?=$i<1?' now':''?>" style="--h:<?=round($n/$wmax*100)?>%;--i:<?=$i?>"><span><?=$n?:''?></span><i></i><small><?=esc_html($wstart->modify('+'.($i*7).' days')->format('M j'))?></small></div>
            <?php endforeach?>
        </div>
    </section>

    <section class="panel" data-reveal>
        <header class="panel-head"><h2 class="h-panel">Reminders in the next 14 days</h2><a class="link" href="<?=esc_url(lw_app_url('rules'))?>">Rules<?=lwt_icon('arrow-right',15)?></a></header>
        <?php if(!$soon):?><div class="empty"><?=lwt_icon('bell-off',28)?><p>No reminders are due to go out in the next two weeks.</p></div>
        <?php else:?>
        <ul class="rem-list">
            <?php foreach(array_slice($soon,0,6) as $s):$to=array_map(fn($k)=>LW_RECIPIENTS[$k],$s['rule']['to']);?>
            <li><span class="rem-date"><b><?=esc_html(lw_date_label($s['date'],'j'))?></b><small><?=esc_html(lw_date_label($s['date'],'M'))?></small></span>
                <span><a href="<?=esc_url(lw_app_url('doc',$s['doc']->ID))?>"><?=esc_html(lw_name($s['doc']->ID))?></a><small><?=esc_html(($s['days']?$s['days'].' days before':'On the day').' · to '.implode(', ',$to))?></small></span></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>

    <section class="panel" data-reveal>
        <header class="panel-head"><h2 class="h-panel">Renewals in progress</h2><span class="sub"><?=count($renewing)?></span></header>
        <?php if(!$renewing && !$uploads):?><div class="empty"><?=lwt_icon('refresh-cw',28)?><p>No renewals open. Start one from a document's page.</p></div>
        <?php else:?>
        <ul class="ren-list">
            <?php foreach($uploads as $d):$sub=lw_meta($d,'submission');?>
            <li class="up"><a href="<?=esc_url(lw_app_url('doc',$d->ID))?>"><span class="t-ico up"><?=lwt_icon('cloud-upload',17)?></span><span><b><?=esc_html(lw_name($d->ID))?></b><small>Holder uploaded a new copy <?=esc_html(lw_ago($sub['at']))?>. Check it.</small></span></a></li>
            <?php endforeach?>
            <?php foreach($renewing as $d):$r=lw_meta($d,'renewal');$late=!empty($r['due']) && $r['due']<lw_today();?>
            <li><a href="<?=esc_url(lw_app_url('doc',$d->ID))?>"><?=lwt_avatar(lw_member_name($r['to']??0),30)?><span><b><?=esc_html(lw_name($d->ID))?></b><small><?=esc_html(lw_member_name($r['to']??0))?><?=!empty($r['due'])?' · due '.esc_html(lw_date_label($r['due'])):''?></small></span><?php if($late):?><span class="pill st-expired">Overdue</span><?php endif?></a></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>

    <section class="panel" data-reveal>
        <header class="panel-head"><h2 class="h-panel">Latest activity</h2><a class="link" href="<?=esc_url(lw_app_url('alerts'))?>">Alerts<?=lwt_icon('arrow-right',15)?></a></header>
        <?php $alerts=lw_alerts($org,$uid,6);if(!$alerts):?><div class="empty"><?=lwt_icon('inbox',28)?><p>Alerts about reminders, uploads and renewals appear here.</p></div>
        <?php else:?>
        <ul class="feed">
            <?php foreach($alerts as $a):?>
            <li><?=lwt_alert_icon(lw_meta($a,'kind'))?><a href="<?=esc_url(lwt_alert_link($a))?>"><?=esc_html(lw_name($a->ID))?></a><small><?=esc_html(lw_ago($a->post_date))?></small></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>
</div>
