<?php defined('ABSPATH') || exit;
require __DIR__.'/forms.php';
$wid=bl_workspace();
$role=bl_role();
$owner=$role==='Owner';
$manage=$owner || $role==='Manager';
$logout=esc_url(wp_logout_url(bl_url('login')));
if (!$wid || !bl_org($wid)) { ?>
<main class="auth"><?php lume_logo()?><section class="panel"><h1>No workspace</h1><p>This WordPress account has no franchise workspace. Sign out and register with a new email.</p><a class="btn" href="<?=$logout?>">Sign out</a></section></main>
<?php return; }
$org=bl_org($wid);
$team=bl_team($wid);
$people=wp_list_pluck($team,'display_name','ID');
$locations=bl_locations($wid);
$checks=bl_checks($wid);
$alerts=bl_alerts($wid);
$latest=$alerts[0]->id??0;
$seen=(int)get_user_meta(get_current_user_id(),'_bl_seen',true);
$subscription=bl_plan($wid);
$plan=$subscription['plan'];
$tabs=['dashboard'=>['layout-dashboard','Dashboard'],'locations'=>['store','Locations'],'checks'=>['clipboard-check','Checklists'],'issues'=>['flag','Issues'],'reports'=>['chart-no-axes-column','Reports'],'alerts'=>['bell','Alerts']];
if ($owner) $tabs+=['team'=>['users','Team'],'billing'=>['credit-card','Billing']];
$tab=bl_value('tab',$_GET);
if ($tab!=='check' && !isset($tabs[$tab]) && !($manage && $tab==='edit')) $tab='dashboard';
function lume_tab($tab,$args=[]){return lume_link('workspace',['tab'=>$tab]+$args);}
?>
<div class="app">
<header><div class="wrap bar"><?php lume_logo()?><div class="row"><span><?=esc_html(wp_get_current_user()->display_name)?> · <?=esc_html($role)?></span><a class="row" href="<?=$logout?>"><?php lume_icon('log-out',17)?>Sign out</a></div></div></header>
<div class="wrap layout">
    <aside>
        <h3><?=esc_html($org['name'])?></h3><small><?=esc_html(BL_PLANS[$plan][0])?> workspace</small>
        <nav><?php foreach($tabs as $name=>[$icon,$label]):?>
            <a class="row <?=(in_array($tab,['edit','check'],true)?'checks':$tab)===$name?'current':''?>" href="<?=lume_tab($name)?>"><?php lume_icon($icon,20)?><?=$label?><?php if ($name==='alerts' && $latest>$seen):?><i aria-label="Unread"></i><?php endif?></a>
        <?php endforeach?></nav>
    </aside>
    <main>
        <div class="bar heading"><h1><?=$tabs[$tab][1]??($tab==='check'?'Checklist':(bl_value('record',$_GET)?'Edit checklist':'New checklist'))?></h1>
        <?php if($manage && in_array($tab,['dashboard','checks'],true)):?><a href="<?=lume_tab('edit',['branch'=>absint(bl_value('branch',$_GET))])?>" class="btn"><?php lume_icon('plus',18)?>New checklist</a><?php endif?></div>
        <?php lume_feedback();
        if (in_array($tab,['dashboard','checks','locations','issues','reports'],true)): require __DIR__.'/dashboard.php';
        elseif ($tab==='check' || $tab==='edit'): require __DIR__.'/check.php';
        elseif ($tab==='alerts'):?>
            <section class="panel">
            <div class="bar"><h3>Latest updates</h3>
            <?php if ($latest>$seen):?><form method="post"><?php bl_form('read')?><input type="hidden" name="latest" value="<?=(int)$latest?>"><button>Mark all read</button></form><?php endif?></div>
            <?php if (!$alerts):?><p>Checklist alerts will appear here.</p><?php endif;
            foreach($alerts as $alert):?><div class="item"><div class="row"><?php if($alert->id>$seen):?><i></i><?php endif?><?=esc_html($alert->message)?></div><small><?=esc_html($alert->created)?></small></div><?php endforeach?>
            </section>
        <?php elseif ($tab==='team'):?>
            <section class="panel">
                <h3>Members · <?=count($team)?> / <?=BL_PLANS[$plan][2]?></h3>
                <p>Managers oversee the network. Location leads work at one branch.</p>
                <?php foreach($team as $person):?>
                <div class="bar item"><div><strong><?=esc_html($person->display_name)?></strong><br><small><?=esc_html($person->user_email)?></small></div>
                <?php if($person->ID==get_current_user_id()):?>Owner<?php else:?>
                    <form method="post" class="row"><?php bl_form('role')?><input type="hidden" name="member" value="<?=(int)$person->ID?>">
                    <label>Role<select name="role" aria-label="Role"><?php foreach(['Manager','Location lead'] as $option):?><option <?php selected(bl_role($person->ID),$option)?>><?=$option?></option><?php endforeach?></select></label><?php lume_locations($locations,get_user_meta($person->ID,'_bl_location',true))?><button class="btn outline">Update</button></form>
                <?php endif?></div>
                <?php endforeach?>
            </section>
            <section class="panel">
                <h3>Invite a teammate</h3><p>Share a private, single-use signup link. Links expire in 48 hours.</p>
                <form method="post" class="invite"><?php bl_form('invite');lume_field('email','Team member email','','email')?>
                    <label>Role<select name="role"><option>Location lead</option><option>Manager</option></select></label><?php lume_locations($locations)?>
                    <button class="btn">Create link</button>
                </form>
                <?php $key=get_transient('bl_latest_'.$wid);
                if ($key && ($invitation=bl_invite($key))):?>
                    <p>Latest link for <?=esc_html($invitation['email'])?></p><?php lume_copy(bl_url('signup',['invite'=>$key]));endif?>
            </section>
            <section class="panel"><h3>Workspace settings</h3><form method="post" class="row rename"><?php bl_form('rename');lume_field('business','Business name',$org['name'],'text','maxlength="120"')?><button class="btn">Save</button></form></section>
        <?php elseif ($tab==='billing'):?>
            <section class="panel">
                <h3><?=BL_PLANS[$plan][0]?> · $<?=BL_PLANS[$plan][1]?> / month</h3>
                <p><?=count($team)?> of <?=BL_PLANS[$plan][2]?> seats in use</p>
                <?php if(!bl_stripe_enabled()):?><p class="notice">Billing preview. Switching plans changes seat limits locally. No payments will be taken.</p><?php endif?>
                <?php if(bl_stripe_enabled() && $subscription['status']==='Stripe'):?>
                <form method="post"><?php bl_form('billing')?><input type="hidden" name="plan" value="starter"><button class="btn">Manage subscription</button></form>
                <?php else:foreach(BL_PLANS as $key=>[$name,$price,$seats]):?>
                <div class="bar item"><strong><?=$name?> · <?=$seats?> seats<br><small>$<?=$price?> / month</small></strong>
                <?php if($plan===$key):?><span class="status">Current plan</span>
                <?php else:?><form method="post"><?php bl_form('billing')?><input type="hidden" name="plan" value="<?=$key?>"><button class="btn <?=bl_value('pick',$_GET)===$key?'':'outline'?>"><?=bl_stripe_enabled()?'Subscribe':'Select'?> <?=$name?></button></form><?php endif?></div>
                <?php endforeach; endif?>
            </section>
        <?php endif?>
    </main>
</div></div>
