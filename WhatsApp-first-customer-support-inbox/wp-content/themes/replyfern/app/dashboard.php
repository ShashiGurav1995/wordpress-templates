<?php defined('ABSPATH') || exit;
$visible=rf_visible_convs($org,$uid);
$open=array_values(array_filter($visible,fn($c)=>rf_status($c)==='open'));
$free=array_filter($open,fn($c)=>!rf_assignee($c));
$mine=array_filter($open,fn($c)=>rf_assignee($c)===$uid);
$pending=array_filter($visible,fn($c)=>rf_status($c)==='pending');
$breached=array_filter($open,fn($c)=>rf_sla_state($c)==='breached');
// Waiting longest first.
$waiting=array_values(array_filter($open,fn($c)=>rf_waiting($c)>0));
usort($waiting,fn($a,$b)=>rf_waiting($b)<=>rf_waiting($a));
$closing=array_values(array_filter($open,fn($c)=>rf_window_left($c)>0 && rf_window_left($c)<=6*HOUR_IN_SECONDS && (rf_assignee($c)===$uid || rf_can('conv.assign'))));
usort($closing,fn($a,$b)=>rf_window_left($a)<=>rf_window_left($b));
$hour=(int)rf_now()->format('G');
$hello=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
$steps=[
    ['Add your WhatsApp number',(bool)rf_numbers($org),rf_app_url('inboxes').'#numbers',rf_can('inboxes.edit')],
    ['Send a test message from the simulator',(bool)rf_posts('conv',$org,['fields'=>'ids','numberposts'=>1]),rf_app_url('simulate'),rf_can('inboxes.edit')],
    ['Answer it with a quick reply',(bool)array_filter(rf_replies($org),fn($r)=>!empty($r['uses'])),rf_app_url('inbox'),rf_can('conv.reply')],
    ['Get a template approved',(bool)rf_approved_templates($org),rf_app_url('replies',0,['tab'=>'templates']),rf_can('replies.edit')],
    ['Invite a teammate',count(rf_members($org))>1 || rf_pending_invites($org),rf_app_url('team'),rf_can('team.manage')],
];
$steps=array_filter($steps,fn($s)=>$s[3]);
$left=count(array_filter($steps,fn($s)=>!$s[1]));
$stats=rf_limit($org,'reports') && rf_can('reports.view')?rf_stats($org,7):null;
$alerts=rf_alerts($org,$uid,6);
?>
<header class="app-head">
    <div><h1 class="h-app"><?=esc_html($hello.', '.strtok($user->display_name,' '))?></h1><p class="sub"><?=count($free)?> unassigned, <?=count($mine)?> assigned to you<?=$breached?', '.count($breached).' past the response target':''?>.</p></div>
    <a class="btn primary" href="<?=esc_url(rf_app_url('inbox',0,['view'=>$free?'free':'mine']))?>"><?=rft_icon('inbox',18)?>Open the inbox</a>
</header>

<?php if($steps && $left):?>
<section class="card setup">
    <h2 class="h-card">Set up the inbox <small><?=count($steps)-$left?> of <?=count($steps)?> done</small></h2>
    <ol class="setup-list">
        <?php foreach($steps as [$label,$ok,$url]):?>
        <li class="<?=$ok?'ok':''?>"><span class="setup-tick"><?=rft_icon($ok?'circle-check':'circle-dashed',20)?></span><?php if($ok):?><span><?=esc_html($label)?></span><?php else:?><a href="<?=esc_url($url)?>"><?=esc_html($label)?></a><?php endif?></li>
        <?php endforeach?>
    </ol>
</section>
<?php endif?>

<section class="tiles">
    <a class="tile" href="<?=esc_url(rf_app_url('inbox',0,['view'=>'free']))?>"><span>Unassigned</span><b><?=count($free)?></b><small>Waiting for someone to take them</small></a>
    <a class="tile" href="<?=esc_url(rf_app_url('inbox',0,['view'=>'mine']))?>"><span>Assigned to you</span><b><?=count($mine)?></b><small>Open and yours</small></a>
    <a class="tile" href="<?=esc_url(rf_app_url('inbox',0,['view'=>'pending']))?>"><span>Waiting on the customer</span><b><?=count($pending)?></b><small>Reopen when they reply</small></a>
    <a class="tile<?=$breached?' bad':''?>" href="<?=esc_url(rf_app_url('inbox',0,['view'=>'late']))?>"><span>Past the target</span><b><?=rf_limit($org,'sla')?count($breached):'Off'?></b><small><?=rf_limit($org,'sla')?'Over '.esc_html(RF_SLA_TARGETS[(int)rf_oset($org,'sla',15)]).' without a reply':'Targets are on Growth and Scale'?></small></a>
</section>

<div class="split">
    <section class="card">
        <h2 class="h-card">Waiting for a reply</h2>
        <?php if(!$waiting):?><p class="empty-line"><?=rft_icon('check-check',18)?>Every customer has an answer.</p><?php else:?>
        <ul class="mini-convs">
            <?php foreach(array_slice($waiting,0,7) as $c): $ct=rf_conv_contact($c);$sla=rf_sla_state($c);?>
            <li><a href="<?=esc_url(rf_app_url('c',$c->ID))?>"><?=rft_avatar(rf_contact_name($ct),32)?><span><b><?=esc_html(rf_contact_name($ct))?></b><small><?=esc_html(mb_strimwidth(wp_strip_all_tags($c->post_content),0,60,'…'))?></small></span>
                <span class="mc-side"><em class="wait <?=esc_attr($sla)?>"><?=esc_html(rf_duration(rf_waiting($c)))?></em><small><?=rf_assignee($c)?esc_html(rf_first_name(rf_assignee($c))):'Unassigned'?></small></span></a></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>
    <section class="card">
        <h2 class="h-card">Reply windows closing</h2>
        <?php if(!$closing):?><p class="empty-line"><?=rft_icon('timer',18)?>No window closes in the next 6 hours.</p><?php else:?>
        <ul class="mini-convs">
            <?php foreach(array_slice($closing,0,6) as $c): $ct=rf_conv_contact($c);?>
            <li><a href="<?=esc_url(rf_app_url('c',$c->ID))?>"><?=rft_ring(rf_window_left($c),30)?><span><b><?=esc_html(rf_contact_name($ct))?></b><small><?=esc_html(rf_window_label(rf_window_left($c)))?></small></span><span class="mc-side"><small><?=rf_assignee($c)?esc_html(rf_first_name(rf_assignee($c))):'Unassigned'?></small></span></a></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <p class="sub small">After the window closes, only an approved template can be sent until the customer writes again.</p>
    </section>
</div>

<div class="split">
    <section class="card">
        <h2 class="h-card">The last 7 days</h2>
        <?php if($stats):?>
        <div class="kpis">
            <p><b><?=$stats['median']!==null?esc_html(rf_duration($stats['median'])):'None yet'?></b><small>median first reply</small></p>
            <p><b><?=$stats['met_pct']!==null?$stats['met_pct'].'%':'None yet'?></b><small>inside the <?=esc_html(RF_SLA_TARGETS[(int)rf_oset($org,'sla',15)])?> target</small></p>
            <p><b><?=$stats['resolved']?></b><small>resolved</small></p>
            <p><b><?=$stats['csat_avg']!==null?esc_html($stats['csat_avg']):'None yet'?></b><small>average rating<?=$stats['csat']?', '.count($stats['csat']).' ratings':''?></small></p>
        </div>
        <?php if(rf_can('reports.view')):?><p><a href="<?=esc_url(rf_app_url('reports'))?>">See the full report</a></p><?php endif?>
        <?php elseif(!rf_limit($org,'reports')):?>
        <p class="sub">Response times, targets and ratings are on Growth and Scale.</p>
        <?php if(rf_can('billing.manage')):?><a class="btn ghost" href="<?=esc_url(rf_app_url('billing'))?>">Compare plans</a><?php endif?>
        <?php else:?><p class="sub">Reports are for owners, supervisors and viewers.</p><?php endif?>
    </section>
    <section class="card">
        <h2 class="h-card">Recent alerts</h2>
        <?php if(!$alerts):?><p class="empty-line">Nothing yet.</p><?php else:?>
        <ul class="alerts compact">
            <?php foreach($alerts as $a):?><li><?=rft_alert_icon((string)rf_meta($a,'kind'))?><a href="<?=esc_url(rft_alert_link($a))?>"><?=esc_html(rf_name($a->ID))?></a><small><?=esc_html(rf_ago($a->post_date))?></small></li><?php endforeach?>
        </ul>
        <p><a href="<?=esc_url(rf_app_url('alerts'))?>">All alerts</a></p>
        <?php endif?>
    </section>
</div>
