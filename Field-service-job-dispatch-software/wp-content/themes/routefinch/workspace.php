<?php defined('ABSPATH') || exit;
require __DIR__.'/forms.php';
$wid=rf_workspace();
$role=rf_role();
$owner=$role==='Owner';
$manage=$owner || $role==='Dispatcher';
$logout=esc_url(wp_logout_url(rf_url('login')));
if (!$wid || !rf_org($wid)) { ?>
<main class="auth"><?php fin_logo()?><section class="panel"><h1>No workspace</h1><p>This WordPress account has no dispatch workspace. Sign out and register with a new email.</p><a class="btn" href="<?=$logout?>">Sign out</a></section></main>
<?php return; }
$org=rf_org($wid);
$team=rf_team($wid);
$people=wp_list_pluck($team,'display_name','ID');
$jobs=rf_jobs($wid);
$alerts=rf_alerts($wid);
$latest=$alerts[0]->id??0;
$seen=(int)get_user_meta(get_current_user_id(),'_rf_seen',true);
$subscription=rf_plan($wid);
$plan=$subscription['plan'];
$tabs=['dashboard'=>['layout-dashboard','Dashboard'],'jobs'=>['clipboard-list','Jobs'],'alerts'=>['bell','Alerts']];
if ($owner) $tabs+=['team'=>['users','Team'],'billing'=>['credit-card','Billing']];
$tab=rf_value('tab',$_GET);
if (!isset($tabs[$tab]) && !($manage && $tab==='edit')) $tab='dashboard';
function fin_tab($tab,$args=[]){return fin_link('workspace',['tab'=>$tab]+$args);}
?>
<div class="app">
<header><div class="wrap bar"><?php fin_logo()?><div class="row"><span><?=esc_html(wp_get_current_user()->display_name)?> · <?=esc_html($role)?></span><a class="row" href="<?=$logout?>"><?php fin_icon('log-out',17)?>Sign out</a></div></div></header>
<div class="wrap layout">
    <aside>
        <h3><?=esc_html($org['name'])?></h3><small><?=esc_html(RF_PLANS[$plan][0])?> workspace</small>
        <nav><?php foreach($tabs as $name=>[$icon,$label]):?>
            <a class="row <?=($tab==='edit'?'jobs':$tab)===$name?'current':''?>" href="<?=fin_tab($name)?>"><?php fin_icon($icon,20)?><?=$label?><?php if ($name==='alerts' && $latest>$seen):?><i aria-label="Unread"></i><?php endif?></a>
        <?php endforeach?></nav>
    </aside>
    <main>
        <div class="bar heading"><h1><?=$tabs[$tab][1]??(rf_value('job',$_GET)?'Edit job':'New job')?></h1>
        <?php if($manage && in_array($tab,['dashboard','jobs'],true)):?><a href="<?=fin_tab('edit')?>" class="btn"><?php fin_icon('plus',18)?>New job</a><?php endif?></div>
        <?php fin_feedback();
        if ($tab==='dashboard' || $tab==='jobs'): require __DIR__.'/jobs.php';
        elseif ($tab==='edit'):
            $id=absint(rf_value('job',$_GET));
            $job=$id ? rf_jobs($wid,$id) : null;
            if($id && !$job):?><p>Job unavailable.</p><?php else:?>
            <form method="post" class="panel fields">
                <?php rf_form('save');fin_job_key($job);fin_job_fields($job,$team)?>
                <div class="row wide"><button class="btn">Save job</button><a class="btn outline" href="<?=fin_tab('jobs')?>">Cancel</a></div>
            </form>
            <?php if ($job):?>
                <form method="post" data-confirm="Permanently delete this job?"><?php rf_form('delete');fin_job_key($job)?><button class="row danger"><?php fin_icon('trash-2',17)?>Delete job</button></form>
            <?php endif; endif;
        elseif ($tab==='alerts'):?>
            <section class="panel">
            <div class="bar"><h3>Latest updates</h3>
            <?php if ($latest>$seen):?><form method="post"><?php rf_form('read')?><input type="hidden" name="latest" value="<?=(int)$latest?>"><button>Mark all read</button></form><?php endif?></div>
            <?php if (!$alerts):?><p>Job alerts will appear here.</p><?php endif;
            foreach($alerts as $alert):?><div class="item"><div class="row"><?php if($alert->id>$seen):?><i></i><?php endif?><?=esc_html($alert->message)?></div><small><?=esc_html($alert->created)?></small></div><?php endforeach?>
            </section>
        <?php elseif ($tab==='team'):?>
            <section class="panel">
                <h3>Members · <?=count($team)?> / <?=RF_PLANS[$plan][2]?></h3>
                <p>Dispatchers manage all jobs. Technicians can view and update only their assignments.</p>
                <?php foreach($team as $person):?>
                <div class="bar item"><div><strong><?=esc_html($person->display_name)?></strong><br><small><?=esc_html($person->user_email)?></small></div>
                <?php if($person->ID==get_current_user_id()):?>Owner<?php else:?>
                    <form method="post" class="row"><?php rf_form('role')?><input type="hidden" name="member" value="<?=(int)$person->ID?>">
                    <select name="role" aria-label="Role"><?php foreach(['Dispatcher','Technician'] as $option):?><option <?php selected(rf_role($person->ID),$option)?>><?=$option?></option><?php endforeach?></select><button class="btn outline">Update</button></form>
                <?php endif?></div>
                <?php endforeach?>
            </section>
            <section class="panel">
                <h3>Invite a teammate</h3><p>Share a private, single-use signup link. Links expire in 48 hours.</p>
                <form method="post" class="invite"><?php rf_form('invite');fin_field('email','Team member email','','email')?>
                    <label>Role<select name="role"><option>Technician</option><option>Dispatcher</option></select></label>
                    <button class="btn">Create link</button>
                </form>
                <?php $key=get_transient('rf_latest_'.$wid);
                if ($key && ($invitation=rf_invite($key))):?>
                    <p>Latest link for <?=esc_html($invitation['email'])?></p><?php fin_copy(rf_url('signup',['invite'=>$key]));endif?>
            </section>
            <section class="panel"><h3>Workspace settings</h3><form method="post" class="row rename"><?php rf_form('rename');fin_field('business','Business name',$org['name'],'text','maxlength="120"')?><button class="btn">Save</button></form></section>
        <?php elseif ($tab==='billing'):?>
            <section class="panel">
                <h3><?=RF_PLANS[$plan][0]?> · $<?=RF_PLANS[$plan][1]?> / month</h3>
                <p><?=count($team)?> of <?=RF_PLANS[$plan][2]?> seats in use</p>
                <?php if(!rf_stripe_enabled()):?><p class="notice">Billing preview. Switching plans changes seat limits locally. No payments will be taken.</p><?php endif?>
                <?php if(rf_stripe_enabled() && $subscription['status']==='Stripe'):?>
                <form method="post"><?php rf_form('billing')?><input type="hidden" name="plan" value="starter"><button class="btn">Manage subscription</button></form>
                <?php else:foreach(RF_PLANS as $key=>[$name,$price,$seats]):?>
                <div class="bar item"><strong><?=$name?> · <?=$seats?> seats<br><small>$<?=$price?> / month</small></strong>
                <?php if($plan===$key):?><span class="status">Current plan</span>
                <?php else:?><form method="post"><?php rf_form('billing')?><input type="hidden" name="plan" value="<?=$key?>"><button class="btn <?=rf_value('pick',$_GET)===$key?'':'outline'?>"><?=rf_stripe_enabled()?'Subscribe':'Select'?> <?=$name?></button></form><?php endif?></div>
                <?php endforeach; endif?>
            </section>
        <?php endif?>
    </main>
</div></div>
