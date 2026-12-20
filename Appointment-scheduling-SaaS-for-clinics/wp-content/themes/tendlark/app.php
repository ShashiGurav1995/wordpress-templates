<?php
$uid=get_current_user_id();
$ws=tl_ws($uid);
$me=wp_get_current_user();
if(!$ws):?>
<main id="main" class="no-ws wrap narrow center">
    <?php tt_brand()?>
    <h1>No clinic workspace on this login</h1>
    <p class="muted">You're logged in as <?=esc_html($me->display_name)?>, who isn't a member of a clinic. Site administrators manage clinics in WordPress under Tendlark.</p>
    <p class="hero-cta center"><?php if(current_user_can('tl_support')):?><a class="btn btn-primary" href="<?=esc_url(admin_url('admin.php?page=tendlark'))?>"><span>Open Tendlark admin</span></a><?php endif?><a class="btn btn-ghost" href="<?=esc_url(wp_logout_url(tl_url('login')))?>"><span>Log out</span></a></p>
</main>
<?php return; endif;

tl_billing_tick($ws);
$ws=get_post($ws->ID);
$role=tl_role();
$bookable=(bool)tl_umeta($uid,'bookable');
$plan=TL_PLANS[tl_plan($ws)];
$state=tl_state($ws);
$views=[
    'dashboard'=>['Dashboard','layout-dashboard','view_dashboard'],
    'calendar'=>['Calendar','calendar','view_dashboard'],
    'appointments'=>['Appointments','list-checks','view_dashboard'],
    'patients'=>['Patients','users','manage_patients'],
    'services'=>['Services','clipboard-list','manage_services'],
    'team'=>['Team and roles','shield-check','manage_team'],
    'availability'=>['My hours','clock','__bookable'],
    'alerts'=>['Alerts','bell','view_dashboard'],
    'billing'=>['Billing','credit-card','view_billing'],
    'settings'=>['Settings','settings','manage_settings'],
];
$allowed=fn($perm)=>$perm==='__bookable'?($bookable||tl_can('manage_team')):tl_can($perm);
$view=tl_query('view','dashboard');
if(!isset($views[$view]))$view='dashboard';
$denied=!$allowed($views[$view][2]);
$unseen=tl_unseen($uid);
$flash=tl_take_flash();
$notice=$GLOBALS['tl_notice']??'';
$services=tl_services($ws);
$bookables=tl_members($ws,true);
$hour=(int)wp_date('G',time(),tl_tz($ws));
// Data the "new appointment" dialog needs.
$dialog_patients=tl_can('manage_appointments')?tl_patients($ws):[];
?>
<div class="app" data-view="<?=esc_attr($view)?>">
<aside class="app-side" id="app-side">
    <div class="side-top"><?php tt_brand('brand brand-light')?><button class="icon-btn only-mobile side-close" data-side-close aria-label="Close menu"><?=tt_icon('x',20)?></button></div>
    <div class="ws-card">
        <span class="ws-logo" style="--c:<?=esc_attr(TL_COLORS[$ws->ID%count(TL_COLORS)])?>"><?=esc_html(tt_initials($ws->post_title))?></span>
        <span><b><?=esc_html($ws->post_title)?></b><small><?=esc_html($plan['label'])?> plan · <?=esc_html(['trialing'=>'trial','active'=>'active','past_due'=>'payment needed','cancelled'=>'cancelled'][$state]??$state)?></small></span>
    </div>
    <nav class="side-nav" aria-label="Workspace">
        <?php foreach($views as $key=>[$label,$icon,$perm]): if(!$allowed($perm))continue;?>
        <a href="<?=esc_url(tl_app_url($key))?>" <?=$key===$view?'aria-current="page"':''?>><?=tt_icon($icon,19)?><span><?=esc_html($key==='availability'&&tl_can('manage_team')?'Working hours':$label)?></span><?php if($key==='alerts'&&$unseen):?><em class="badge"><?=(int)$unseen?></em><?php endif?></a>
        <?php endforeach?>
    </nav>
    <a class="side-link" href="<?=esc_url(tl_url('book/'.$ws->post_name))?>" target="_blank" rel="noopener"><?=tt_icon('external-link',17)?><span>Your booking page</span></a>
    <div class="side-me">
        <?=tt_avatar($uid,34)?><span><b><?=esc_html($me->display_name)?></b><small class="role-badge role-<?=esc_attr($role)?>"><?=esc_html(TL_ROLES[$role]??'')?></small></span>
        <a class="icon-btn" href="<?=esc_url(wp_logout_url(tl_url('login')))?>" aria-label="Log out" title="Log out"><?=tt_icon('log-out',18)?></a>
    </div>
</aside>
<div class="app-scrim" data-side-close></div>

<div class="app-main">
    <header class="app-top">
        <button class="icon-btn only-mobile" data-side-open aria-label="Open menu"><?=tt_icon('menu',22)?></button>
        <div class="top-title"><h1><?=esc_html($denied?'No access':($view==='dashboard'?(($hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening')).', '.strtok($me->display_name,' ')):($view==='availability'&&tl_can('manage_team')?'Working hours':$views[$view][0])))?></h1><small><?=esc_html(tl_fmt(time(),$ws,'l j F'))?></small></div>
        <div class="top-tools">
            <?php if(tl_can('manage_appointments')):?><button class="btn btn-primary btn-sm" data-new-appt><?=tt_icon('plus',17)?><span>New appointment</span></button><?php endif?>
            <div class="bell-wrap">
                <button class="icon-btn bell-btn<?=$unseen?' has':''?>" aria-expanded="false" aria-controls="bell-pop" data-bell aria-label="Alerts<?=$unseen?', '.(int)$unseen.' unread':''?>"><?=tt_icon('bell',20)?><?php if($unseen):?><em><?=(int)$unseen?></em><?php endif?></button>
                <div class="bell-pop" id="bell-pop" hidden>
                    <div class="bell-head"><b>Alerts</b><?php if($unseen):?><form method="post" data-ajax-read><?php tt_nonce('alerts_read')?><button class="text-link">Mark all read</button></form><?php endif?></div>
                    <?php $recent=tl_alerts($uid,6); if(!$recent):?><p class="muted small pad">Nothing yet. Bookings, cancellations and team changes show up here.</p><?php endif?>
                    <?php foreach($recent as $a):?><a class="alert-row<?=$a->seen?'':' unread'?>" href="<?=esc_url($a->url?:tl_app_url('alerts'))?>"><span class="al-ic al-<?=esc_attr($a->kind)?>"><?=tt_icon(['booked'=>'calendar-plus','cancelled'=>'calendar-x','moved'=>'repeat','no_show'=>'user-x','team'=>'user-plus','billing'=>'credit-card','limit'=>'gauge','welcome'=>'sparkles'][$a->kind]??'bell',15)?></span><span><?=esc_html($a->msg)?><small><?=esc_html(human_time_diff($a->created).' ago')?></small></span></a><?php endforeach?>
                    <a class="bell-all" href="<?=esc_url(tl_app_url('alerts'))?>">All alerts<?=tt_icon('arrow-right',15)?></a>
                </div>
            </div>
        </div>
    </header>

    <?php if($state==='trialing'): $left=max(0,(int)ceil(((int)tl_meta($ws,'trial_end')-time())/DAY_IN_SECONDS));?>
    <div class="banner trial"><?=tt_icon('sparkles',18)?><span><b><?=$left?> day<?=$left===1?'':'s'?> left</b> in your free trial of the Clinic plan.</span><?php if(tl_can('view_billing')):?><a href="<?=esc_url(tl_app_url('billing'))?>">Choose a plan</a><?php endif?><i class="trial-bar" style="--p:<?=esc_attr(round(100-$left/TL_TRIAL_DAYS*100))?>%"></i></div>
    <?php elseif($state==='past_due'||$state==='cancelled'):?>
    <div class="banner warn"><?=tt_icon('triangle-alert',18)?><span><b><?=$state==='cancelled'?'Your plan has ended.':'Your trial has ended.'?></b> Online booking is paused. Your team can still see and manage the calendar.</span><?php if(tl_can('view_billing')):?><a href="<?=esc_url(tl_app_url('billing'))?>">Choose a plan</a><?php endif?></div>
    <?php endif?>
    <?php if(tl_query('welcome')):?><div class="banner welcome"><?=tt_icon('sparkles',18)?><span><b>Welcome to <?=esc_html($ws->post_title)?>.</b> Your checklist below gets you to your first online booking.</span></div><?php endif?>

    <div class="app-content">
    <?php if($flash):?><p class="notice ok" role="status"><?=tt_icon('circle-check',18)?><span><?=esc_html($flash)?></span></p><?php endif?>
    <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><span><?=esc_html($notice)?></span></p><?php endif?>
    <?php if($denied):?>
        <div class="empty-state"><span class="es-ic"><?=tt_icon('lock',28)?></span><h2>Your role can't open <?=esc_html(strtolower($views[$view][0]))?></h2><p>You're a <b><?=esc_html(TL_ROLES[$role])?></b> in this workspace. <?=esc_html(TL_ROLE_NOTES[$role])?></p><a class="btn btn-outline" href="<?=esc_url(tl_app_url())?>"><span>Back to the dashboard</span></a></div>
    <?php else: require __DIR__.'/views/'.$view.'.php'; endif?>
    </div>
</div>
</div>

<?php if(tl_can('manage_appointments')):?>
<dialog class="modal" id="appt-dialog" aria-labelledby="appt-dialog-h">
    <form method="post" class="form" action="<?=esc_url(tl_app_url('calendar'))?>">
        <?php tt_nonce('appt_save')?>
        <input type="hidden" name="appt" value="0">
        <div class="modal-head"><h2 id="appt-dialog-h">New appointment</h2><button type="button" class="icon-btn" data-close aria-label="Close"><?=tt_icon('x',20)?></button></div>
        <div class="modal-body">
            <label class="field"><span>Service</span><select name="service" required><?php foreach($services as $s):?><option value="<?=(int)$s->ID?>" data-staff="<?=esc_attr(implode(',',array_map(fn($u)=>$u->ID,tl_service_staff($s,$ws))))?>" data-dur="<?=(int)tl_meta($s,'duration')?>"><?=esc_html($s->post_title.' · '.tl_duration_label((int)tl_meta($s,'duration')))?></option><?php endforeach?></select></label>
            <label class="field"><span>Practitioner</span><select name="staff" required><?php foreach($bookables as $u):?><option value="<?=(int)$u->ID?>"><?=esc_html($u->display_name)?></option><?php endforeach?></select></label>
            <div class="grid2">
                <label class="field"><span>Date</span><input type="date" name="appt_date" required value="<?=esc_attr(tl_today($ws))?>"></label>
                <label class="field"><span>Start time</span><select name="appt_time" required><?php for($m=6*60;$m<22*60;$m+=15):?><option value="<?=sprintf('%02d:%02d',intdiv($m,60),$m%60)?>" <?php selected($m,540)?>><?=esc_html(tl_minutes_label($m))?></option><?php endfor?></select></label>
            </div>
            <div class="field"><span class="label">Patient</span>
                <div class="seg" role="radiogroup"><label><input type="radio" name="pt_mode" value="existing" checked><span>Existing</span></label><label><input type="radio" name="pt_mode" value="new"><span>New patient</span></label></div>
            </div>
            <div data-pt="existing">
                <label class="field"><span class="sr">Existing patient</span><input list="pt-list" data-pt-search placeholder="Start typing a name" autocomplete="off"><input type="hidden" name="patient" value=""></label>
                <datalist id="pt-list"><?php foreach($dialog_patients as $p):?><option data-id="<?=(int)$p->ID?>" value="<?=esc_attr($p->post_title.(tl_meta($p,'phone')?' · '.tl_meta($p,'phone'):''))?>"></option><?php endforeach?></datalist>
            </div>
            <div data-pt="new" hidden>
                <label class="field"><span>Name</span><input name="pt_name" autocomplete="off"></label>
                <div class="grid2"><label class="field"><span>Email <small>for confirmations</small></span><input type="email" name="pt_email" autocomplete="off"></label><label class="field"><span>Phone</span><input name="pt_phone" autocomplete="off"></label></div>
            </div>
            <label class="field"><span>Booking note <small>logistics only, no clinical details</small></span><textarea name="note" rows="2"></textarea></label>
        </div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost" data-close><span>Cancel</span></button><button class="btn btn-primary"><span>Save appointment</span></button></div>
    </form>
</dialog>
<?php endif?>
<div class="toast-live" id="toast-live" role="status" aria-live="polite"></div>
