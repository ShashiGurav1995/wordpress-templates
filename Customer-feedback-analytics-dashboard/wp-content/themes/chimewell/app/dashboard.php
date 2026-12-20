<?php defined('ABSPATH') || exit;
$rk=cw_query('range','30');
[$from,$to,$days]=cw_range($rk);
$loc=cw_query('location');
$locs=cw_locations($org);
if($loc!=='' && !in_array($loc,$locs,true))$loc='';
$x=$loc!==''?['location'=>$loc]:[];
[$pf,$pt]=cw_prev_range($from,$to);
$m=cw_metrics($org,$from,$to,$x);
$pm=cw_metrics($org,$pf,$pt,$x);
$trend=cw_trend($org,$from,$to,$x);
$topics=cw_topics($org);
$tstats=array_filter(cw_topic_stats($org,$from,$to,$x),fn($s)=>$s['n'] || $s['prev']);
$maxT=max(1,...array_map(fn($s)=>$s['n'],$tstats?:[['n'=>1]]));
$byloc=cw_group_counts($org,$from,$to,'location',$x);
$bych=cw_group_counts($org,$from,$to,'channel',$x);
$filters=$x+['from'=>$from,'to'=>$to];
$det=cw_feedback($org,$filters+['status'=>'open','segment'=>'detractors'],6);
$mine=cw_feedback($org,$filters+['status'=>'open','assignee'=>(string)$uid],5);
$all=cw_feedback_count($org);
$surveys=cw_survey_count($org);
$team=count(cw_members($org));
$cv=cw_can('customers.view');
$link=fn($args)=>cw_app_url('feedback',0,$args+$filters);
?>
<?php if($all<10 || !$surveys || $team<2):?>
<section class="setup card" data-reveal>
    <div><h2>Get set up</h2><p>Three steps and your dashboard fills itself.</p></div>
    <ol>
        <li class="<?=$surveys?'done':''?>"><?=cwt_icon($surveys?'circle-check':'circle-dashed',20)?><a href="<?=esc_url(cw_app_url('surveys',0,['new'=>1]))?>">Create a survey link</a><span>Put it on receipts, texts or emails.</span></li>
        <li class="<?=$all?'done':''?>"><?=cwt_icon($all?'circle-check':'circle-dashed',20)?><a href="<?=esc_url(cw_app_url('add'))?>">Add or import feedback</a><span>A comment card, a review or a CSV.</span></li>
        <li class="<?=$team>1?'done':''?>"><?=cwt_icon($team>1?'circle-check':'circle-dashed',20)?><a href="<?=esc_url(cw_app_url('team'))?>">Invite your team</a><span>Agents reply, viewers just watch the numbers.</span></li>
    </ol>
</section>
<?php endif?>

<div class="dash-bar">
    <nav class="seg" aria-label="Date range">
        <?php foreach(['7'=>'7 days','30'=>'30 days','90'=>'90 days','365'=>'12 months'] as $k=>$l):?><a href="<?=esc_url(cw_app_url('',0,['range'=>$k,'location'=>$loc]))?>" <?=(string)$days===(string)$k?'aria-current="true"':''?>><?=esc_html($l)?></a><?php endforeach?>
    </nav>
    <?php if($locs):?>
    <form class="loc-pick" method="get" action="<?=esc_url(cw_app_url())?>">
        <input type="hidden" name="range" value="<?=esc_attr((string)$days)?>">
        <label><?=cwt_icon('map-pin',16)?><span class="sr">Location</span><select name="location" data-autosubmit><option value="">All locations</option><?php foreach($locs as $l):?><option <?=$loc===$l?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    </form>
    <?php endif?>
    <p class="dash-range"><?=esc_html(cw_date_label($from,'M j').' – '.cw_date_label($to,'M j, Y'))?> <span>vs <?=esc_html(cw_date_label($pf,'M j').' – '.cw_date_label($pt,'M j'))?></span></p>
</div>

<section class="kpis">
    <article class="kpi kpi-nps card" data-reveal>
        <p class="k-label">Net Promoter Score <span class="hint" title="% promoters (9–10) minus % detractors (0–6)"><?=cwt_icon('circle-help',14)?></span></p>
        <?php if($m['nps_n']):?>
        <div class="k-gauge">
            <svg class="gauge" viewBox="0 0 120 70" aria-hidden="true"><path class="g-track" d="M10 62a50 50 0 0 1 100 0" pathLength="100"/><path class="g-fill" d="M10 62a50 50 0 0 1 100 0" pathLength="100" style="--v:<?=($m['nps']+100)/2?>"/><g class="g-needle" style="--deg:<?=round(($m['nps']+100)/200*180-90,1)?>deg"><line x1="60" y1="62" x2="60" y2="22"/><circle cx="60" cy="62" r="5"/></g></svg>
            <p><b data-count="<?=$m['nps']?>"><?=$m['nps']?></b><?=$m['nps_n']&&$pm['nps_n']?cwt_delta($m['nps']-$pm['nps']):''?></p>
        </div>
        <div class="seg-bar" title="Promoters, passives, detractors"><?php $t=max(1,$m['nps_n']);?><i class="sp" style="width:<?=round($m['prom']/$t*100,1)?>%"></i><i class="sa" style="width:<?=round($m['pas']/$t*100,1)?>%"></i><i class="sd" style="width:<?=round($m['det']/$t*100,1)?>%"></i></div>
        <p class="k-foot"><a href="<?=esc_url($link(['kind'=>'nps','segment'=>'promoters']))?>"><?=$m['prom']?> promoters</a> · <?=$m['pas']?> passives · <a href="<?=esc_url($link(['kind'=>'nps','segment'=>'detractors']))?>"><?=$m['det']?> detractors</a></p>
        <?php else:?><p class="k-num">–</p><p class="k-foot">No NPS scores in this range.</p><?php endif?>
    </article>
    <article class="kpi card" data-reveal style="--d:60ms">
        <p class="k-label">CSAT <span class="hint" title="Share of 4 and 5 answers on a 1–5 scale"><?=cwt_icon('circle-help',14)?></span></p>
        <?php if($m['csat_n']):?>
        <p class="k-num"><b data-count="<?=$m['csat']?>"><?=$m['csat']?></b><small>%</small><?=$pm['csat_n']?cwt_delta($m['csat']-$pm['csat'],' pts'):''?></p>
        <p class="k-foot"><?=$m['csat_n']?> answers · average <?=esc_html($m['csat_avg'])?> / 5</p>
        <?php else:?><p class="k-num">–</p><p class="k-foot">No CSAT scores in this range.</p><?php endif?>
    </article>
    <article class="kpi card" data-reveal style="--d:120ms">
        <p class="k-label">Responses</p>
        <p class="k-num"><b data-count="<?=$m['total']?>"><?=number_format($m['total'])?></b><?=$pm['total']?cwt_delta((int)round(($m['total']-$pm['total'])/$pm['total']*100),'%'):''?></p>
        <?=cwt_spark(array_map(fn($p)=>$p['n'],$trend['points']))?>
    </article>
    <article class="kpi card" data-reveal style="--d:180ms">
        <p class="k-label">Positive comments</p>
        <?php if($m['total']):?>
        <p class="k-num"><b data-count="<?=$m['pos_pct']?>"><?=$m['pos_pct']?></b><small>%</small><?=$pm['total']?cwt_delta($m['pos_pct']-$pm['pos_pct'],' pts'):''?></p>
        <?php else:?><p class="k-num">–</p><?php endif?>
        <p class="k-foot"><span class="dotl pos"></span><?=$m['pos']?> <span class="dotl neu"></span><?=$m['neu']?> <span class="dotl neg"></span><?=$m['neg']?></p>
    </article>
    <article class="kpi card" data-reveal style="--d:240ms">
        <p class="k-label">Open feedback</p>
        <p class="k-num"><b data-count="<?=$m['open']?>"><?=$m['open']?></b></p>
        <p class="k-foot"><a href="<?=esc_url($link(['status'=>'new']))?>"><?=$m['fresh']?> new</a> · first action in <?=esc_html(cw_duration_label($m['first_h']))?></p>
    </article>
</section>

<div class="dash-grid">
    <section class="card chart-card" data-reveal data-draw>
        <header class="card-head"><h2>NPS and responses</h2><p class="legend"><span><i class="lg-line"></i><?=$trend['rolling']?'NPS, 7-day rolling':'NPS'?></span><span><i class="lg-bar"></i>Responses</span></p></header>
        <?=$m['total']?cwt_trend_chart($trend['points'],['label'=>($trend['rolling']?'7-day rolling NPS':'NPS').' and responses by '.$trend['unit']]):'<p class="empty-state">No responses in this range yet.</p>'?>
    </section>
    <section class="card" data-reveal>
        <header class="card-head"><h2>Sentiment</h2></header>
        <?=cwt_donut([['n'=>$m['pos'],'color'=>'var(--leaf)'],['n'=>$m['neu'],'color'=>'var(--neutral)'],['n'=>$m['neg'],'color'=>'var(--berry)']],$m['total']?$m['pos_pct'].'%':'–','positive')?>
        <ul class="legend-list">
            <li><a href="<?=esc_url($link(['sentiment'=>'1']))?>"><span class="dotl pos"></span>Positive<b><?=$m['pos']?></b></a></li>
            <li><a href="<?=esc_url($link(['sentiment'=>'0']))?>"><span class="dotl neu"></span>Neutral<b><?=$m['neu']?></b></a></li>
            <li><a href="<?=esc_url($link(['sentiment'=>'-1']))?>"><span class="dotl neg"></span>Negative<b><?=$m['neg']?></b></a></li>
        </ul>
    </section>
</div>

<div class="dash-grid">
    <section class="card" data-reveal>
        <header class="card-head"><h2>What customers talk about</h2><a href="<?=esc_url(cw_app_url('topics'))?>">Edit topics</a></header>
        <?php if($tstats):?>
        <div class="table-scroll" role="region" aria-label="Topic statistics" tabindex="0">
        <table class="topic-table">
            <thead><tr><th>Topic</th><th class="bar-col">Mentions</th><th>Change</th><th>Negative</th><th>NPS</th></tr></thead>
            <tbody>
            <?php foreach(array_slice($tstats,0,9) as $i=>$s):?>
                <tr>
                    <td><a href="<?=esc_url($link(['topic'=>$s['key']]))?>"><span class="chip" style="--c:<?=esc_attr($s['color'])?>"><?=esc_html($s['name'])?></span></a></td>
                    <td class="bar-col"><span class="tbar"><i style="--w:<?=round($s['n']/$maxT*100,1)?>%;--c:<?=esc_attr($s['color'])?>;--i:<?=$i?>"></i><b><?=$s['n']?></b></span></td>
                    <td><?=$s['prev']||$s['n']?cwt_delta($s['delta'],'%',true):''?></td>
                    <td><span class="negp<?=$s['neg_pct']>=50?' hot':''?>"><?=$s['neg_pct']?>%</span></td>
                    <td><?=$s['nps']===null?'–':'<b class="'.($s['nps']<0?'neg-t':'').'">'.$s['nps'].'</b>'?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <p class="small muted">Change compares mentions with the previous <?=(int)$days?> days. Rising mentions of a negative topic show in red.</p>
        <?php else:?><p class="empty-state">Topics appear as soon as comments arrive.</p><?php endif?>
    </section>
    <section class="card" data-reveal>
        <header class="card-head"><h2>Needs a reply</h2><a href="<?=esc_url($link(['status'=>'open','segment'=>'detractors']))?>">All open detractors</a></header>
        <ul class="fb-mini">
            <?php foreach($det as $r):?>
            <li><a href="<?=esc_url(cw_app_url('item',$r->id))?>"><?=cwt_score($r)?><span><b><?=esc_html($cv && $r->cust_name?$r->cust_name:'Customer')?></b><?=esc_html(wp_trim_words($r->comment?:'No comment',13,'…'))?></span><small><?=esc_html(cw_ago($r->created))?><?=$r->assignee?' · '.esc_html(get_userdata((int)$r->assignee)->display_name??''):' · Unassigned'?></small></a></li>
            <?php endforeach; if(!$det):?><li class="empty"><?=cwt_icon('party-popper',18)?>No unhappy customers waiting. Nice work.</li><?php endif?>
        </ul>
    </section>
</div>

<div class="dash-grid three">
    <?php if($byloc && ($locs || count($byloc)>1)):?>
    <section class="card" data-reveal>
        <header class="card-head"><h2>By location</h2></header>
        <ul class="rank">
            <?php foreach($byloc as $g):?><li><span><?=esc_html($g['g']?:'No location')?></span><b class="<?=($g['nps']??0)<0?'neg-t':''?>"><?=$g['nps']===null?'–':'NPS '.$g['nps']?></b><small><?=$g['n']?> responses · <?=$g['neg_pct']?>% negative</small></li><?php endforeach?>
        </ul>
    </section>
    <?php endif?>
    <section class="card" data-reveal>
        <header class="card-head"><h2>By channel</h2></header>
        <ul class="rank">
            <?php foreach($bych as $g):?><li><span><?=cwt_channel($g['g'])?></span><b><?=$g['n']?></b><small><?=$g['nps']===null?'':'NPS '.$g['nps'].' · '?><?=$g['neg_pct']?>% negative</small></li><?php endforeach; if(!$bych):?><li class="empty">No responses yet.</li><?php endif?>
        </ul>
    </section>
    <section class="card" data-reveal>
        <header class="card-head"><h2>Assigned to you</h2><a href="<?=esc_url($link(['assignee'=>'me','status'=>'open']))?>">Your queue</a></header>
        <ul class="fb-mini">
            <?php foreach($mine as $r):?><li><a href="<?=esc_url(cw_app_url('item',$r->id))?>"><?=cwt_score($r)?><span><b><?=cwt_status($r->status)?></b><?=esc_html(wp_trim_words($r->comment?:'No comment',10,'…'))?></span></a></li><?php endforeach; if(!$mine):?><li class="empty">Nothing assigned to you right now.</li><?php endif?>
        </ul>
        <p class="small muted">Closed in <?=esc_html(cw_duration_label($m['close_h']))?> on average · <?=$m['replied']?> replies saved</p>
    </section>
</div>
