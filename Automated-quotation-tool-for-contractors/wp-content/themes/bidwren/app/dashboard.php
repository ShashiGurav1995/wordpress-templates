<?php defined('ABSPATH') || exit;
$quotes=bw_posts('quote',$org);
$now=bw_now();
$month=$now->format('Y-m');
$open=$won=0;$decided=[0,0];$days=[];
foreach($quotes as $q){
    $state=bw_meta($q,'state');$total=(float)bw_meta($q,'total');
    if(in_array($state,BW_OPEN,true))$open+=$total;
    $acc=bw_meta($q,'accepted_at');
    if($state==='accepted' && str_starts_with($acc,$month))$won+=$total;
    // Win rate counts quotes decided in the last 90 days.
    $sent=bw_meta($q,'sent_at');
    if($sent && $sent>=$now->modify('-90 days')->format('Y-m-d') && in_array($state,['accepted','declined','expired'],true)){
        $decided[1]++;
        if($state==='accepted'){$decided[0]++;$days[]=max(0,(strtotime($acc)-strtotime($sent))/DAY_IN_SECONDS);}
    }
}
$rate=$decided[1]?round($decided[0]/$decided[1]*100):null;
$avg=$days?round(array_sum($days)/count($days),1):null;
// Quote value sent per week for the last 8 weeks.
$weeks=[];
$monday=$now->modify('monday this week')->setTime(0,0);
for($i=7;$i>=0;$i--)$weeks[$monday->modify("-$i weeks")->format('Y-m-d')]=0;
foreach($quotes as $q){
    $sent=bw_meta($q,'sent_at');
    if(!$sent)continue;
    $wk=(new DateTimeImmutable($sent,wp_timezone()))->modify('monday this week')->format('Y-m-d');
    if(isset($weeks[$wk]))$weeks[$wk]+=(float)bw_meta($q,'total');
}
$peak=max(1,max($weeks));
$board=['draft'=>[],'sent'=>[],'viewed'=>[],'changes'=>[],'accepted'=>[]];
foreach($quotes as $q){
    $s=bw_meta($q,'state');
    if($s==='accepted' && bw_meta($q,'accepted_at')<$now->modify('-30 days')->format('Y-m-d'))continue;
    if(isset($board[$s]))$board[$s][]=$q;
}
$starts=array_filter($quotes,fn($q)=>bw_meta($q,'state')==='accepted' && bw_meta($q,'start')>=$now->format('Y-m-d'));
usort($starts,fn($a,$b)=>strcmp(bw_meta($a,'start'),bw_meta($b,'start')));
$items=count(bw_posts('item',$org,['fields'=>'ids']));
$sent_any=(bool)array_filter($quotes,fn($q)=>bw_meta($q,'sent_at'));
$checklist=[
    ['Check your price book rates',$items>0 && bw_query('done')!=='welcome',bw_app_url('price-book')],
    ['Build your first quote',(bool)$quotes,bw_app_url('quote')],
    ['Send it to a client',$sent_any,bw_app_url('quotes')],
    ['Invite your team',count(bw_members($org))>1,bw_app_url('team')],
    ['Choose a plan',bw_meta($org,'status')==='active',bw_app_url('billing')],
];
$todo=count(array_filter($checklist,fn($c)=>!$c[1]));
$first=strtok(wp_get_current_user()->display_name,' ');
?>
<div class="dash">
    <div class="dash-hello">
        <h2>Good <?=esc_html((int)$now->format('G')<12?'morning':((int)$now->format('G')<17?'afternoon':'evening'))?>, <?=esc_html($first)?></h2>
        <p><?=count($board['viewed'])?> quote<?=count($board['viewed'])===1?'':'s'?> opened and waiting on an answer. <?=count($board['changes'])?count($board['changes']).' need changes.':''?></p>
    </div>

    <?php if($todo>1):?>
    <section class="panel setup">
        <h2>Get set up <span><?=count($checklist)-$todo?> of <?=count($checklist)?> done</span></h2>
        <ol class="setup-list">
            <?php foreach($checklist as [$label,$isdone,$url]):?>
            <li class="<?=$isdone?'done':''?>"><a href="<?=esc_url($url)?>"><span class="tick"><?=bwt_icon('check',15)?></span><?=esc_html($label)?></a></li>
            <?php endforeach?>
        </ol>
    </section>
    <?php endif?>

    <section class="kpi-row" data-count-scope>
        <div class="kpi"><span>Open pipeline</span><b data-count="<?=(int)$open?>" data-prefix="$"><?=esc_html(bw_money($open,false))?></b><small><?=(int)$open_count?> quotes waiting on clients</small></div>
        <div class="kpi"><span>Won in <?=esc_html($now->format('F'))?></span><b data-count="<?=(int)$won?>" data-prefix="$"><?=esc_html(bw_money($won,false))?></b><small>Accepted quote value</small></div>
        <div class="kpi"><span>Win rate, 90 days</span><b <?=$rate!==null?'data-count="'.(int)$rate.'" data-suffix="%"':''?>><?=$rate!==null?(int)$rate.'%':'No data yet'?></b><small><?=(int)$decided[0]?> won of <?=(int)$decided[1]?> decided</small></div>
        <div class="kpi"><span>Time to accept</span><b><?=$avg!==null?esc_html($avg.' days'):'No data yet'?></b><small>From sent to signed, on average</small></div>
    </section>

    <div class="dash-grid">
        <section class="panel chart">
            <h2>Quote value sent per week</h2>
            <div class="week-bars" role="img" aria-label="Quote value sent per week for the last 8 weeks">
                <?php $i=0; foreach($weeks as $wk=>$v):?>
                <div class="wb" style="--h:<?=round($v/$peak*100)?>%;--i:<?=$i++?>"><i title="<?=esc_attr(bw_money($v,false))?>"></i><span><?=esc_html(bw_date_label($wk,'M j'))?></span></div>
                <?php endforeach?>
            </div>
        </section>
        <section class="panel">
            <h2>Starting soon</h2>
            <?php if($starts):?>
            <ul class="starts-list">
                <?php foreach(array_slice($starts,0,5) as $q): $d=bw_date(bw_meta($q,'start'));?>
                <li><a href="<?=esc_url(bw_app_url('quote',$q->ID))?>"><span class="date-chip"><small><?=esc_html($d->format('M'))?></small><b><?=esc_html($d->format('j'))?></b></span><span><b><?=esc_html(bw_meta($q,'client'))?></b><?=esc_html(bw_meta($q,'job'))?></span><em><?=esc_html(bw_money(bw_meta($q,'total'),false))?></em></a></li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty">Accepted jobs with a start date show up here.</p><?php endif?>
        </section>
    </div>

    <section class="board-wrap">
        <h2 class="panel-title">Where every quote stands</h2>
        <div class="board">
        <?php foreach($board as $state=>$cards):?>
            <div class="col">
                <h3><?=bwt_status($state)?><span><?=count($cards)?></span></h3>
                <?php foreach(array_slice($cards,0,6) as $q):
                    $author=get_userdata($q->post_author);
                    $until=bw_meta($q,'valid_until');
                    $soon=in_array($state,BW_OPEN,true) && $until<=$now->modify('+3 days')->format('Y-m-d');?>
                <a class="qcard" href="<?=esc_url(bw_app_url('quote',$q->ID))?>">
                    <span class="qc-top"><b><?=esc_html(bw_meta($q,'client'))?></b><em><?=esc_html(bw_money(bw_meta($q,'total'),false))?></em></span>
                    <span class="qc-job"><?=esc_html(bw_meta($q,'number').', '.bw_meta($q,'job'))?></span>
                    <span class="qc-foot"><?=$author?bwt_avatar($author->display_name,$author->ID,22):''?>
                        <?php if($state==='accepted' && bw_meta($q,'start')):?><small><?=bwt_icon('calendar-check',14)?>Starts <?=esc_html(bw_date_label(bw_meta($q,'start')))?></small>
                        <?php elseif($soon):?><small class="warn"><?=bwt_icon('clock',14)?>Expires <?=esc_html(bw_date_label($until))?></small>
                        <?php else:?><small><?=esc_html(bw_ago($q->post_date))?></small><?php endif?>
                    </span>
                </a>
                <?php endforeach; if(!$cards):?><p class="col-empty">Nothing here</p><?php endif?>
            </div>
        <?php endforeach?>
        </div>
    </section>

    <section class="panel">
        <h2>Latest alerts <a href="<?=esc_url(bw_app_url('alerts'))?>">See all</a></h2>
        <?php $seen=(int)get_user_meta($uid,'bw_seen_alert',true); $alerts=bw_alerts($org,6);?>
        <ul class="feed">
        <?php foreach($alerts as $a):?>
            <li class="k-<?=esc_attr(bw_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=bwt_alert_icon(bw_meta($a,'kind'))?><a href="<?=esc_url(bw_meta($a,'quote')?bw_app_url('quote',bw_meta($a,'quote')):bw_app_url('alerts'))?>"><?=esc_html($a->post_title)?></a><time><?=esc_html(bw_ago($a->post_date))?></time></li>
        <?php endforeach; if(!$alerts):?><li class="empty">Send a quote and you'll see when the client opens it.</li><?php endif?>
        </ul>
    </section>
</div>
