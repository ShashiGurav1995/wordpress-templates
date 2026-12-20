<?php defined('ABSPATH') || exit;
$docs=sw_visible_docs($org,$uid);
$reviews=sw_review_queue($org,$uid);
$reading=sw_reading_list($org,$uid);
$cov=sw_coverage($org);
$mine=array_values(array_filter($docs,fn($d)=>(int)sw_meta($d,'work_by')===$uid && sw_work($d)));
$owned=sw_can('doc.edit')?array_values(array_filter($docs,fn($d)=>(int)sw_meta($d,'owner')===$uid && !sw_meta($d,'archived') && (sw_state($d)==='stale' || sw_open_flags($d) || (sw_live($d) && ($x=sw_days_until((string)sw_meta($d,'review_due')))!==null && $x<=SW_DUE_SOON)))):[];
usort($owned,fn($a,$b)=>strcmp((string)sw_meta($a,'review_due'),(string)sw_meta($b,'review_due')));
$flags=array_sum(array_map(fn($d)=>count(sw_open_flags($d)),$docs));
$required=array_filter($docs,fn($d)=>sw_reads_on($d));
$sig_total=0;$sig_done=0;
foreach($required as $d){$s=sw_read_stats($d);$sig_total+=$s['total'];$sig_done+=$s['done'];}
$recent=array_slice(array_values(array_filter($docs,fn($d)=>sw_live($d) && !sw_meta($d,'archived'))),0,5);
usort($recent,fn($a,$b)=>strcmp((string)sw_live($b)['at'],(string)sw_live($a)['at']));
$hour=(int)sw_now()->format('G');
$hello=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
$fresh=!sw_docs($org,['fields'=>'ids','numberposts'=>1]);
?>
<header class="app-head">
    <div>
        <h1 class="h-app"><?=esc_html($hello.', '.strtok($user->display_name,' '))?></h1>
        <p class="sub"><?=esc_html(sw_now()->format('l, F j'))?>. <?php
            $bits=[];
            if($reading)$bits[]=count($reading).' to read';
            if($reviews)$bits[]=count($reviews).' to review';
            echo $bits?'You have '.esc_html(implode(' and ',$bits)).'.':'Nothing is waiting for you.';?></p>
    </div>
    <?php if(sw_can('doc.create')):?><a class="btn primary" href="<?=esc_url(sw_app_url('new'))?>"><?=swt_icon('plus',18)?>New document</a><?php endif?>
</header>

<?php if($fresh && sw_can('settings.edit')):
    $steps=[
        ['Name your spaces after the parts of the business','folder-tree',sw_app_url('spaces'),array_keys($spaces)!==array_keys(SW_SPACES)],
        ['Write your first procedure from a template','list-ordered',sw_app_url('new',0,['tpl'=>'opening']),false],
        ['Invite the people who write and review','user-plus',sw_app_url('team'),count(sw_members($org))>1 || sw_pending_invites($org)],
        ['Choose whether changes need a review','settings',sw_app_url('settings'),(bool)sw_meta($org,'settings_seen')],
    ];
    $n=count(array_filter(array_column($steps,3)));?>
<section class="card setup">
    <header><h2 class="h-card">Set up <?=esc_html(sw_name($org))?></h2><span class="sub"><?=$n?> of <?=count($steps)?> done</span></header>
    <ol class="setup-list">
        <?php foreach($steps as [$t,$ic,$url,$ok]):?><li class="<?=$ok?'ok':''?>"><a href="<?=esc_url($url)?>"><span class="s-ico"><?=swt_icon($ok?'check':$ic,18)?></span><?=esc_html($t)?><?=swt_icon('chevron-right',16)?></a></li><?php endforeach?>
    </ol>
</section>
<?php endif?>

<section class="kpis">
    <a class="kpi<?=$reading?' hot':''?>" href="<?=esc_url(sw_app_url('reading'))?>"><span>To read and sign</span><b><?=count($reading)?></b><small><?=$reading?'Required for you':'All signed'?></small></a>
    <a class="kpi<?=$reviews?' hot':''?>" href="<?=esc_url(sw_app_url('reviews'))?>"><span>Waiting for your review</span><b><?=count($reviews)?></b><small><?=count(array_filter($docs,fn($d)=>sw_work_state($d)==='review'))?> in review across the team</small></a>
    <a class="kpi" href="<?=esc_url(sw_app_url('docs',0,['state'=>'stale']))?>"><span>Inside their review date</span><b><?=$cov['pct']?>%</b><small><?=$cov['ok']?> of <?=$cov['pub']?> published</small></a>
    <div class="kpi"><span>Required reading signed</span><b><?=$sig_total?(int)round($sig_done/$sig_total*100).'%':'None yet'?></b><small><?=$sig_done?> of <?=$sig_total?> signatures</small></div>
</section>

<div class="dash-grid">
    <div class="dash-main">
        <?php if($reading):?>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('book-check',20)?>Read and sign</h2><a class="text-link" href="<?=esc_url(sw_app_url('reading'))?>">All</a></header>
            <ul class="doc-rows">
                <?php foreach(array_slice($reading,0,5) as $d):?>
                <li><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>">
                    <?=swt_tab($org,(string)sw_meta($d,'space'),false)?>
                    <span class="dr-main"><b><?=esc_html(sw_name($d->ID))?></b><small><?=esc_html(sw_meta($d,'space'))?>, version <?=sw_version($d)?>, published <?=esc_html(sw_ago((string)sw_live($d)['at']))?></small></span>
                    <span class="dr-end"><span class="chip st-review">Sign</span></span>
                </a></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('square-pen',20)?>Waiting for your review</h2><a class="text-link" href="<?=esc_url(sw_app_url('reviews'))?>">All</a></header>
            <?php if(!$reviews):?><p class="empty-line"><?=swt_icon('circle-check',18)?>No changes waiting for you.</p><?php else:?>
            <ul class="doc-rows">
                <?php foreach(array_slice($reviews,0,5) as $d): $w=sw_work($d);?>
                <li><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>">
                    <?=swt_tab($org,(string)sw_meta($d,'space'),false)?>
                    <span class="dr-main"><b><?=esc_html($w['title'])?></b><small><?=esc_html(sw_member_name((int)sw_meta($d,'work_by')))?>, <?=sw_live($d)?'version '.(sw_version($d)+1):'first version'?><?=sw_meta($d,'work_note')?': '.esc_html(wp_trim_words((string)sw_meta($d,'work_note'),12)):''?></small></span>
                    <span class="dr-end"><small>sent <?=esc_html(sw_ago((string)sw_meta($d,'submitted_at')))?></small></span>
                </a></li>
                <?php endforeach?>
            </ul>
            <?php endif?>
        </section>
        <?php if($owned):?>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('calendar-clock',20)?>Your documents that need attention</h2></header>
            <ul class="doc-rows">
                <?php foreach(array_slice($owned,0,6) as $d): $f=count(sw_open_flags($d));?>
                <li><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>">
                    <?=swt_tab($org,(string)sw_meta($d,'space'),false)?>
                    <span class="dr-main"><b><?=esc_html(sw_name($d->ID))?></b><small><?=esc_html(sw_due_label($d))?><?=$f?', '.$f.' '.($f===1?'flag':'flags'):''?></small></span>
                    <span class="dr-end"><?=$f?'<span class="chip st-flag">Flagged</span>':swt_state($d)?></span>
                </a></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>
        <?php if($mine):?>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('pen-line',20)?>Your drafts and changes</h2></header>
            <ul class="doc-rows">
                <?php foreach($mine as $d):?>
                <li><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>">
                    <?=swt_tab($org,(string)sw_meta($d,'space'),false)?>
                    <span class="dr-main"><b><?=esc_html(sw_work($d)['title'])?></b><small><?=esc_html(sw_meta($d,'space'))?><?=sw_live($d)?', changes to version '.sw_version($d):', not published yet'?></small></span>
                    <span class="dr-end"><span class="chip st-<?=esc_attr(sw_work_state($d))?>"><?=esc_html(SW_STATES[sw_work_state($d)])?></span></span>
                </a></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>
    </div>
    <div class="dash-side">
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('folder-tree',20)?>Spaces</h2><a class="text-link" href="<?=esc_url(sw_app_url('spaces'))?>">Manage</a></header>
            <ul class="space-list">
                <?php foreach($spaces as $name=>$s): $in=array_filter($docs,fn($d)=>sw_meta($d,'space')===$name && !sw_meta($d,'archived'));$st=count(array_filter($in,fn($d)=>sw_state($d)==='stale'));?>
                <li><a href="<?=esc_url(sw_app_url('docs',0,['space'=>$name]))?>"><?=swt_tab($org,$name,false)?><span><b><?=esc_html($name)?></b><small><?=count($in)?> <?=count($in)===1?'document':'documents'?><?=$st?', '.$st.' due for review':''?></small></span></a></li>
                <?php endforeach?>
            </ul>
            <?php if($flags):?><p class="flag-note"><?=swt_icon('flag',17)?><?=$flags?> open <?=$flags===1?'flag':'flags'?> across the library. <a href="<?=esc_url(sw_app_url('docs',0,['state'=>'flagged']))?>">See them</a></p><?php endif?>
        </section>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('history',20)?>Recently published</h2></header>
            <ul class="feed">
                <?php if(!$recent):?><li class="sub">Published documents show up here.</li><?php endif?>
                <?php foreach($recent as $d): $l=sw_live($d);?><li><?=swt_tab($org,(string)sw_meta($d,'space'),false)?><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>"><?=esc_html($l['title'])?> <span class="v">v<?=(int)$l['v']?></span><small><?=esc_html(sw_ago((string)$l['at']))?><?=$l['note']?': '.esc_html(wp_trim_words($l['note'],10)):''?></small></a></li><?php endforeach?>
            </ul>
        </section>
        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('bell',20)?>Recent alerts</h2><a class="text-link" href="<?=esc_url(sw_app_url('alerts'))?>">All</a></header>
            <ul class="feed">
                <?php $alerts=sw_alerts($org,$uid,5);if(!$alerts):?><li class="sub">Alerts show up here as documents move.</li><?php endif?>
                <?php foreach($alerts as $a):?><li><?=swt_alert_icon((string)sw_meta($a,'kind'))?><a href="<?=esc_url(swt_alert_link($a))?>"><?=esc_html(sw_name($a->ID))?><small><?=esc_html(sw_ago($a->post_date))?></small></a></li><?php endforeach?>
            </ul>
        </section>
    </div>
</div>
