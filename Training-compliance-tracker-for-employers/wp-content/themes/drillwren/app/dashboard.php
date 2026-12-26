<?php defined('ABSPATH') || exit;
$people=dw_visible_people($org,$uid);
$courses=dw_courses($org);
$all=dw_can('train.view');
$n=array_fill_keys(array_keys(DW_STATES),0);
$bad=[];$soon=[];$byc=[];$bys=[];
foreach($people as $p){
    $site=(string)dw_meta($p,'site');
    foreach($courses as $c){
        if(!dw_course_applies($c,$p))continue;
        $r=dw_requirement($p,$c);
        $n[$r['state']]++;
        $ok=in_array($r['state'],DW_COMPLIANT,true);
        $byc[$c->ID]=[($byc[$c->ID][0]??0)+($ok?1:0),($byc[$c->ID][1]??0)+1];
        $bys[$site]=[($bys[$site][0]??0)+($ok?1:0),($bys[$site][1]??0)+1];
        if(in_array($r['state'],['expired','overdue'],true))$bad[]=[$p,$c,$r];
        if($r['state']==='expiring' || ($r['state']==='pending' && $r['expires']))$soon[]=[$p,$c,$r];
    }
}
$total=array_sum($n);
$okc=$n['valid']+$n['expiring'];
$rate=$total?(int)floor($okc/$total*100):100;
usort($bad,fn($a,$b)=>$a[2]['days']<=>$b[2]['days']);
usort($soon,fn($a,$b)=>$a[2]['days']<=>$b[2]['days']);
$sessions=dw_limit($org,'sessions')?array_slice(dw_sessions($org,true),0,4):[];
$need_att=array_values(array_filter(dw_sessions($org),fn($s)=>dw_session_state($s)==='past'));
$setup=dw_can('courses.edit')?[
    ['Add your required courses',(bool)$courses,dw_app_url('courses')],
    ['Add your people',(bool)dw_people($org),dw_app_url('people')],
    ['Record training you\'ve already done',(bool)dw_posts('record',$org,['numberposts'=>1,'fields'=>'ids']),dw_app_url('people',0,['record'=>1])],
    ['Invite a manager',count(dw_staff($org))>1 || (bool)dw_pending_invites($org),dw_app_url('team')],
]:[];
$setup_left=count(array_filter($setup,fn($s)=>!$s[1]));
$hour=(int)dw_now()->format('G');
?>
<header class="app-head">
    <div>
        <p class="app-kicker"><?=esc_html(dw_now()->format('l, F j'))?></p>
        <h1 class="h-app"><?=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening')?>, <?=esc_html(strtok($user->display_name,' '))?></h1>
        <p class="muted"><?=$all?'Everyone at '.esc_html(dw_name($org)).', '.count($people).' people':'Your team, '.count($people).' '.(count($people)===1?'person':'people')?></p>
    </div>
    <div class="head-actions">
        <a class="btn ghost" href="<?=esc_url(dw_app_url('matrix'))?>"><?=dwt_icon('table-2',18)?>Open the matrix</a>
        <?php if(dw_can('data.export') && dw_limit($org,'csv')):?><a class="btn ghost" href="<?=esc_url(dw_app_url('export'))?>"><?=dwt_icon('download',18)?>Audit CSV</a><?php endif?>
    </div>
</header>

<?php if($setup && $setup_left):?>
<section class="card setup">
    <h2 class="h-card"><?=dwt_icon('list-checks',20)?>Get set up <small><?=count($setup)-$setup_left?> of <?=count($setup)?> done</small></h2>
    <ol class="setup-list">
        <?php foreach($setup as [$label,$ok,$url]):?>
        <li class="<?=$ok?'ok':''?>"><span class="tick"><?=dwt_icon($ok?'check':'circle',16)?></span><?php if($ok):?><s><?=esc_html($label)?></s><?php else:?><a href="<?=esc_url($url)?>"><?=esc_html($label)?></a><?php endif?></li>
        <?php endforeach?>
    </ol>
</section>
<?php endif?>

<section class="stat-row">
    <div class="card stat-ring"><?=dwt_ring($rate,128)?><p><b><?=$okc?></b> of <?=$total?> requirements in date</p></div>
    <a class="card stat st-expiring" href="<?=esc_url(dw_app_url('matrix',0,['state'=>'expiring']))?>"><span><?=dwt_icon('hourglass',20)?></span><b data-count="<?=$n['expiring']?>"><?=$n['expiring']?></b><small>Expiring in <?=dw_warn_days($org)?> days</small></a>
    <a class="card stat st-expired" href="<?=esc_url(dw_app_url('matrix',0,['state'=>'bad']))?>"><span><?=dwt_icon('shield-alert',20)?></span><b data-count="<?=$n['expired']+$n['overdue']?>"><?=$n['expired']+$n['overdue']?></b><small>Expired or overdue</small></a>
    <a class="card stat st-pending" href="<?=esc_url(dw_app_url('review'))?>"><span><?=dwt_icon('badge-check',20)?></span><b data-count="<?=$queue?>"><?=$queue?></b><small>Waiting for your check</small></a>
    <a class="card stat st-due" href="<?=esc_url(dw_app_url('matrix',0,['state'=>'due']))?>"><span><?=dwt_icon('user-plus',20)?></span><b data-count="<?=$n['due']?>"><?=$n['due']?></b><small>Due from new starters</small></a>
</section>

<?php if($need_att && dw_can('sessions.edit')):?>
<div class="banner warn"><?=dwt_icon('clipboard-list',20)?><span><b><?=count($need_att)===1?'A session needs its attendance taken':count($need_att).' sessions need attendance taken'?></b> <?php foreach($need_att as $i=>$s):?><?=$i?', ':''?><a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><?=esc_html(dw_name($s->ID))?></a><?php endforeach?>. Until then, the people who came aren't renewed.</span></div>
<?php endif?>

<div class="dash-grid">
    <section class="card">
        <header class="card-head"><h2 class="h-card"><?=dwt_icon('shield-alert',20)?>Needs action now</h2><span class="muted"><?=count($bad)?></span></header>
        <?php if(!$bad):?><p class="empty-line"><?=dwt_icon('party-popper',18)?>Nobody is expired or overdue.</p><?php else:?>
        <ul class="req-list">
            <?php foreach(array_slice($bad,0,8) as [$p,$c,$r]):?>
            <li><?=dwt_avatar(dw_name($p->ID),32)?><span class="rl-main"><a href="<?=esc_url(dw_app_url('person',$p->ID))?>"><?=esc_html(dw_name($p->ID))?></a><small><?=esc_html(dw_name($c->ID))?> &middot; <?=esc_html(dwt_req_note($r))?></small></span><?=dwt_state($r['state'],true)?>
                <span class="rl-act"><?php $open=dw_limit($org,'sessions')?dw_open_sessions_for($org,$c->ID):[];if($open && dw_can_person($p,'book') && !in_array($p->ID,dw_booked_people($open[0]),true)):?><form method="post"><?php dwt_nonce('session_book')?><input type="hidden" name="session_id" value="<?=$open[0]->ID?>"><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="back" value="session"><button class="btn ghost xs" type="submit" title="Book onto <?=esc_attr(dw_name($open[0]->ID))?>"><?=dwt_icon('calendar-plus',15)?>Book <?=esc_html(dw_date_label(dw_meta($open[0],'date'),'M j'))?></button></form><?php elseif($open && in_array($p->ID,dw_booked_people($open[0]),true)):?><span class="mini-ok"><?=dwt_icon('calendar-check',14)?>Booked <?=esc_html(dw_date_label(dw_meta($open[0],'date'),'M j'))?></span><?php else:?><a class="btn ghost xs" href="<?=esc_url(dw_app_url('person',$p->ID,['course'=>$c->ID]))?>#record"><?=dwt_icon('plus',15)?>Record</a><?php endif?></span></li>
            <?php endforeach?>
        </ul>
        <?php if(count($bad)>8):?><p class="card-foot"><a href="<?=esc_url(dw_app_url('matrix',0,['state'=>'bad']))?>">See all <?=count($bad)?> on the matrix</a></p><?php endif?>
        <?php endif?>
    </section>
    <section class="card">
        <header class="card-head"><h2 class="h-card"><?=dwt_icon('hourglass',20)?>Expiring soon</h2><span class="muted">next <?=dw_warn_days($org)?> days</span></header>
        <?php if(!$soon):?><p class="empty-line"><?=dwt_icon('calendar-check',18)?>Nothing expires in the next <?=dw_warn_days($org)?> days.</p><?php else:?>
        <ol class="timeline">
            <?php foreach(array_slice($soon,0,8) as [$p,$c,$r]):?>
            <li style="--d:<?=max(0,(int)$r['days'])?>"><span class="tl-day"><b><?=esc_html(dw_date_label($r['expires'],'j'))?></b><small><?=esc_html(dw_date_label($r['expires'],'M'))?></small></span><span class="rl-main"><a href="<?=esc_url(dw_app_url('person',$p->ID))?>"><?=esc_html(dw_name($p->ID))?></a><small><?=esc_html(dw_name($c->ID))?>, <?=esc_html(dw_when($r['days']))?></small></span><?=$r['state']==='pending'?dwt_state('pending',true):(dw_person_sessions($org,$p) && array_filter(dw_person_sessions($org,$p),fn($s)=>(int)dw_meta($s,'course')===$c->ID)?'<span class="mini-ok">'.dwt_icon('calendar-check',14).'Booked</span>':dwt_state('expiring',true))?></li>
            <?php endforeach?>
        </ol>
        <?php endif?>
    </section>
    <section class="card">
        <header class="card-head"><h2 class="h-card"><?=dwt_icon('award',20)?>By course</h2></header>
        <?php if(!$byc):?><p class="empty-line">Add courses and people to see compliance by course.</p><?php else:?>
        <ul class="bars" data-bars>
            <?php foreach($courses as $c): if(!isset($byc[$c->ID]))continue;[$ok,$t]=$byc[$c->ID];$pc=(int)floor($ok/$t*100);?>
            <li><a href="<?=esc_url(dw_app_url('course',$c->ID))?>"><?=esc_html(dw_name($c->ID))?></a><span class="bar <?=$pc>=95?'good':($pc>=80?'warn':'bad')?>"><i style="--w:<?=$pc?>%"></i></span><b><?=$pc?>%</b><small><?=$ok?>/<?=$t?></small></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>
    <section class="card">
        <header class="card-head"><h2 class="h-card"><?=dwt_icon('map-pin',20)?>By site</h2></header>
        <?php if(!$bys):?><p class="empty-line">No people yet.</p><?php else:?>
        <ul class="bars" data-bars>
            <?php foreach($bys as $s=>[$ok,$t]):$pc=(int)floor($ok/$t*100);?>
            <li><a href="<?=esc_url(dw_app_url('matrix',0,['site'=>$s]))?>"><?=esc_html($s)?></a><span class="bar <?=$pc>=95?'good':($pc>=80?'warn':'bad')?>"><i style="--w:<?=$pc?>%"></i></span><b><?=$pc?>%</b><small><?=$ok?>/<?=$t?></small></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <?php if($sessions):?>
        <h3 class="h-sub"><?=dwt_icon('calendar-days',18)?>Upcoming sessions</h3>
        <ul class="mini-sessions">
            <?php foreach($sessions as $s):$b=count(dw_bookings($s));$seats=(int)dw_meta($s,'seats');?>
            <li><a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><span class="ms-date"><b><?=esc_html(dw_date_label(dw_meta($s,'date'),'j'))?></b><small><?=esc_html(dw_date_label(dw_meta($s,'date'),'M'))?></small></span><span><b><?=esc_html(dw_name((int)dw_meta($s,'course')))?></b><small><?=esc_html(dw_time_label(dw_meta($s,'time')))?>, <?=esc_html(dw_meta($s,'location'))?></small></span><span class="seat-pill"><?=$b?>/<?=$seats?></span></a></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>
</div>

<section class="card">
    <header class="card-head"><h2 class="h-card"><?=dwt_icon('activity',20)?>Recent activity</h2><a href="<?=esc_url(dw_app_url('alerts'))?>">All alerts</a></header>
    <?php $recent=dw_alerts($org,$uid,6);if(!$recent):?><p class="empty-line">Nothing yet. Alerts appear here as training is recorded, checked and due.</p><?php else:?>
    <ul class="alert-list compact">
        <?php foreach($recent as $a):?><li><?=dwt_alert_icon((string)dw_meta($a,'kind'))?><a href="<?=esc_url(dwt_alert_link($a))?>"><?=esc_html(dw_name($a->ID))?></a><time><?=esc_html(dw_ago($a->post_date))?></time></li><?php endforeach?>
    </ul>
    <?php endif?>
</section>
