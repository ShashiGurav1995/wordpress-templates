<?php defined('ABSPATH') || exit;
$edit=rf_can('settings.edit');
$sla_on=rf_limit($org,'sla');
$csat_on=rf_limit($org,'csat');
?>
<header class="app-head"><div><h1 class="h-app">Settings</h1></div></header>
<div class="split">
    <section class="card">
        <h2 class="h-card">Workspace</h2>
        <?php if($edit):?>
        <form method="post" class="form">
            <?php rft_nonce('settings_save')?><?php rft_error('settings_save')?>
            <label>Business name<input name="org_name" required value="<?=esc_attr(rf_old('org_name',rf_name($org)))?>"></label>
            <label><span>First-response target <small><?=$sla_on?'Alerts go to the assignee and supervisors when a customer waits longer':'Alerts are on Growth and Scale'?></small></span><select name="sla"><?php foreach(RF_SLA_TARGETS as $m=>$l):?><option value="<?=$m?>" <?=selected((int)rf_old('sla',(string)rf_oset($org,'sla',15)),$m,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <label><span>Close conversations waiting on the customer <small>They reopen if the customer writes again</small></span><select name="pending_days"><?php foreach(RF_PENDING_DAYS as $d=>$l):?><option value="<?=$d?>" <?=selected((int)rf_old('pending_days',(string)rf_oset($org,'pending_days',3)),$d,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <fieldset>
                <legend>What agents can see</legend>
                <label class="radio"><input type="radio" name="agent_scope" value="all" <?=checked(rf_oset($org,'agent_scope','all'),'all',false)?>><span><b>Every conversation</b><small>Agents read everything and can step in when a teammate is out.</small></span></label>
                <label class="radio"><input type="radio" name="agent_scope" value="mine" <?=checked(rf_oset($org,'agent_scope','all'),'mine',false)?>><span><b>Their own and unassigned ones</b><small>For teams where customers share private details. Supervisors and viewers still see all.</small></span></label>
            </fieldset>
            <label class="switch <?=$csat_on?'':'locked'?>"><input type="checkbox" name="csat_on" value="1" <?=checked((bool)rf_oset($org,'csat_on',1),true,false)?> <?=$csat_on?'':'disabled'?>><span class="sw-ui" aria-hidden="true"></span><span><b>Ask for a rating when a conversation is resolved</b><small><?=$csat_on?'Customers reply with 1 to 5. It\'s only sent while the reply window is open.':'Ratings are on Growth and Scale.'?></small></span></label>
            <button class="btn primary" type="submit">Save settings</button>
        </form>
        <?php else:?>
        <p><b><?=esc_html(rf_name($org))?></b></p><p class="sub">Only owners and supervisors change workspace settings.</p>
        <?php endif?>
        <?php if(rf_can('data.export')):?>
        <h2 class="h-card">Export</h2>
        <?php if(rf_limit($org,'csv')):?>
        <p class="actions"><a class="btn ghost" href="<?=esc_url(rf_app_url('export',0,['what'=>'conversations']))?>"><?=rft_icon('download',17)?>Conversations as CSV</a> <a class="btn ghost" href="<?=esc_url(rf_app_url('export',0,['what'=>'contacts']))?>"><?=rft_icon('download',17)?>Contacts as CSV</a></p>
        <?php else:?><p class="sub">CSV export is on Growth and Scale.</p><?php endif?>
        <?php endif?>
    </section>
    <section class="card" id="profile">
        <h2 class="h-card">Your profile</h2>
        <form method="post" class="form">
            <?php rft_nonce('profile_save')?><?php rft_error('profile_save')?>
            <label>Your name<input name="display_name" required value="<?=esc_attr(rf_old('display_name',$user->display_name))?>"></label>
            <label class="check"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'rf_mute',true),true,false)?>><span>Don't email me about mentions. I'll check alerts in the app.</span></label>
            <p class="sub">Your role: <?=esc_html(RF_ROLES[rf_role()][0])?>. <?=esc_html(RF_ROLES[rf_role()][1])?></p>
            <button class="btn primary" type="submit">Save profile</button>
        </form>
        <?php if(rf_can('conv.reply')):?>
        <h2 class="h-card">Availability</h2>
        <p class="sub"><?=rf_away($uid)?'You\'re away. New chats aren\'t assigned to you and you don\'t get alerts for new conversations.':'You\'re available for new conversations.'?></p>
        <form method="post"><?php rft_nonce('away_toggle')?><input type="hidden" name="back" value="<?=esc_attr(rf_app_url('settings').'#profile')?>"><button class="btn ghost" type="submit"><?=rft_icon(rf_away($uid)?'sun':'moon',17)?><?=rf_away($uid)?'Set me as available':'Set me as away'?></button></form>
        <?php endif?>
    </section>
</div>
