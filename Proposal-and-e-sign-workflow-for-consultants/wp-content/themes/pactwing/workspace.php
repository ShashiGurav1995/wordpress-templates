<?php
defined('ABSPATH') || exit;
global $wpdb;
$uid=get_current_user_id();
$space=pw_space();
$role=pw_role($space);
$edit=pw_editable($space);
$tab=pw_query('tab')?:'dashboard';
$tabs=['dashboard'=>['layout-dashboard','Dashboard'],'proposals'=>['file-text','Proposals'],'team'=>['users','Team'],'alerts'=>['bell','Alerts'],'billing'=>['credit-card','Billing']];
$seen=(int)get_user_meta($uid,'pw_seen_'.$space,true);
$alerts=$wpdb->get_results($wpdb->prepare('SELECT * FROM '.pw_table('alerts').' WHERE space=%d ORDER BY id DESC LIMIT 100',$space));
$count=count(array_filter($alerts,fn($a)=>$a->id>$seen));
$id=absint(pw_query('doc'));
$doc=$id?pw_doc($id,$space):null;
$heading=$tabs[$tab][1]??($tab==='edit'?($doc?'Edit draft':'New proposal'):'Proposal');
?>
<div class="workspace"><aside><?=wing_brand()?>
<div class="identity"><strong><?=esc_html(pw_name($space))?></strong><small><?=$role?> · <?=pw_plan($space)?></small></div>
<nav aria-label="Workspace">
<?php foreach($tabs as $key=>[$icon,$label]): ?>
<a class="<?=$tab===$key?'active':''?>" href="<?=esc_url(pw_app($key))?>"><?=wing_icon($icon).$label?><?=$key==='alerts' && $count?'<b>'.$count.'</b>':''?></a>
<?php endforeach; ?></nav>
<a class="logout" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=wing_icon('log-out')?> Log out</a>
</aside><main>
<div class="row"><h1><?=esc_html($heading)?></h1>
<?php if($edit && in_array($tab,['dashboard','proposals'])): ?><a class="btn small" href="<?=esc_url(pw_app('edit'))?>"><?=wing_icon('plus')?>New proposal</a>
<?php elseif(in_array($tab,['proposal','edit'])): ?><a class="text-link" href="<?=esc_url(pw_app('proposals'))?>"><?=wing_icon('arrow-left')?>Proposals</a><?php endif;?></div>
<?php wing_notice();
if(in_array($tab,['dashboard','proposals'],true)):
    $dashboard=$tab==='dashboard';
    $rows=$wpdb->get_results($wpdb->prepare('SELECT id,title,client,cents,status,created,sent FROM '.pw_table('docs').' WHERE space=%d ORDER BY id DESC',$space));
    if($dashboard):
        $pending=$sent=$signed=$value=0;
        foreach($rows as $r) {
            if($r->sent) $sent++;
            if($r->status==='Signed') { $signed++; $value+=$r->cents; }
            if(in_array($r->status,['Sent','Viewed'])) $pending++;
        }
        ?><div class="numbers">
        <?php foreach([['file-text','Proposals sent',$sent],['clock-3','Pending',$pending],['circle-check','Signed',$signed],['circle-dollar-sign','Signed value',pw_money($value)]] as $idx=>[$icon,$name,$val]): ?>
        <div class="panel c<?=$idx?>"><i><?=wing_icon($icon)?></i> <?=$name?><strong><?=$val?></strong></div>
        <?php endforeach; ?></div>
    <?php endif; ?>
    <section class="panel"><div class="row"><?php if($dashboard): ?><h3>Recent proposals</h3><a class="text-link" href="<?=esc_url(pw_app('proposals'))?>">View all <?=wing_icon('arrow-right')?></a>
    <?php else: ?><input type="search" placeholder="Search titles or clients" aria-label="Search proposals" id="filter"><select id="status" aria-label="Filter by status"><option value="">All statuses</option><?php foreach(['Draft','Sent','Viewed','Signed','Withdrawn'] as $s)echo "<option>$s</option>";?></select><?php endif; ?></div>
    <?php if(!$rows): ?><div class="empty"><i><?=wing_icon('file-signature')?></i><h3>No proposals yet</h3><p><?=$edit?'Start with a project scope and fee. You can review everything before sharing.':'Proposals created by your team will appear here.'?></p><?php if($edit): ?><a class="text-link" href="<?=esc_url(pw_app('edit'))?>">Create a draft <?=wing_icon('arrow-right')?></a><?php endif; ?></div>
    <?php else: ?><div class="listing">
    <?php foreach($dashboard?array_slice($rows,0,6):$rows as $r): ?>
    <a class="proposal-row" data-status="<?=$r->status?>" href="<?=esc_url(pw_app('proposal',$r->id))?>"><span><strong><?=esc_html($r->title)?></strong><small><?=esc_html($r->client)?></small></span><small><?=wp_date('M j, Y',$r->created)?></small><span><?=pw_money($r->cents)?></span><span class="status <?=$r->status?>"><?=$r->status?></span></a>
    <?php endforeach; ?><p id="no-results" hidden>No matching proposals</p></div><?php endif; ?></section>
<?php elseif($tab==='edit' && $edit && (!$id || ($doc && $doc->status==='Draft'))):
    $source=$doc?:pw_doc(absint(pw_query('duplicate')),$space);
    wing_form('save',$doc,'panel');
    ?>
    <label>Proposal title<input name="pw_title" required maxlength="180" value="<?=esc_attr($source->title??'')?>" placeholder="Brand strategy"></label>
    <div class="pair"><label>Client name<input name="pw_name" required maxlength="120" value="<?=esc_attr($source->client??'')?>"></label>
    <label>Recipient email<input type="email" name="email" maxlength="140" required value="<?=esc_attr($source->email??'')?>"></label></div>
    <label>Scope and terms<textarea name="scope" rows="8" maxlength="14000" required placeholder="Include deliverables, timeline and payment terms."><?=esc_textarea($source->scope??'')?></textarea></label>
    <label>Project fee (USD)<input type="number" name="amount" min="0" max="999999999.99" step=".01" required value="<?=$source?esc_attr($source->cents/100):''?>"></label>
    <button class="btn">Save draft <?=wing_icon('arrow-right')?></button></form>
<?php elseif($tab==='proposal' && $doc): ?>
    <article class="panel doc"><?php $public=false; require __DIR__.'/document.php'; ?></article>
    <?php if($edit): ?><div class="panel tools">
    <?php if($doc->status==='Draft'): ?><p>Creating a signing link locks the terms and uses one monthly link. Share it privately with <?=esc_html($doc->email)?>.</p>
    <div class="actions"><?php wing_form('send',$doc); ?><button class="btn small"><?=wing_icon('link-2')?>Create signing link</button></form>
    <a class="btn second small" href="<?=esc_url(pw_app('edit',$id))?>">Edit draft</a>
    <?php wing_form('delete',$doc); ?><button class="danger" data-confirm="Delete this draft permanently?">Delete</button></form>
    <?php else:
        $active=$doc->signed || $doc->sent>time()-30*DAY_IN_SECONDS;
        if($doc->status!=='Withdrawn' && $active){
            echo '<p>Private client link</p>'; wing_copy(pw_link($doc));
            echo '<a class="text-link" href="'.esc_url('mailto:'.$doc->email.'?subject='.rawurlencode($doc->title).'&body='.rawurlencode(pw_link($doc))).'">'.wing_icon('mail').' Open email draft</a>';
        }elseif(!$active)echo '<p>Signing link expired.</p>';
        ?><div class="actions">
        <?php if(in_array($doc->status,['Sent','Viewed'])): wing_form('withdraw',$doc); ?><button class="danger" data-confirm="Permanently disable this signing link?">Withdraw proposal</button></form><?php endif;
        endif; ?>
    <a class="text-link" href="<?=esc_url(add_query_arg('duplicate',$id,pw_app('edit')))?>"><?=wing_icon('copy')?>Duplicate</a></div></div><?php endif; ?>
<?php elseif($tab==='team'): require __DIR__.'/team.php';
elseif($tab==='alerts'): ?>
<section class="panel"><div class="row"><h3>Workspace activity</h3><?php if($count): wing_form('read'); ?><button class="text-link" name="last" value="<?=(int)$alerts[0]->id?>">Mark all read</button></form><?php endif;?></div>
<?php if(!$alerts)echo '<p>No alerts yet. Drafts, link activity and signatures will show up here.</p>';
foreach($alerts as $a): ?><div class="event <?=$a->id>$seen?'new':''?>"><a href="<?=esc_url($a->doc?pw_app('proposal',$a->doc):pw_app('team'))?>"><?=esc_html($a->message)?></a><small><?=wp_date('M j, Y H:i',$a->stamp)?></small></div><?php endforeach;?></section>
<?php elseif($tab==='billing'):
    require __DIR__.'/plans.php';
    $sub=get_user_meta($space,'pw_subscription',true);
    $requested=get_user_meta($space,'pw_request',true);
    ?><div class="panel"><h3><?=pw_plan($space)?> plan</h3>
    <p><?=pw_usage($space)?> of <?=pw_plans()[pw_plan($space)][1]?> links created this month. <?=pw_plan($space)!=='Starter'?'Active through '.gmdate('M j, Y',$sub['until']).' UTC. Renews manually.':''?></p>
    <?php if($requested) echo '<p>Pending request for '.esc_html($requested).'</p>'; if($role!=='Owner')echo '<p>Only the workspace owner can request plan changes.</p>'; ?></div>
    <?php wing_prices($space);
else: ?><p>This view isn’t available. <a class="text-link" href="<?=esc_url(pw_app())?>">Return to the dashboard</a></p><?php endif;?>
</main></div>