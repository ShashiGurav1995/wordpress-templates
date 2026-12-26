<?php defined('ABSPATH') || exit;
if($tab==='alerts'):
    $events=$wpdb->get_results($wpdb->prepare('SELECT * FROM '.vale_table('events').' WHERE org=%d ORDER BY id DESC LIMIT 100',$org->id));?>
<?php foreach($late as $b):?><p class="notice error"><a href="<?=rv_app('bookings',['filter'=>'late'])?>"><?=esc_html($b->name.' overdue · '.($names[$b->borrower]??'Team').' · '.$b->ends)?></a></p><?php endforeach;?>
<div class="bar"><p>Latest workspace activity</p>
<?php if($unread && $events):?><form method="post"><?php vale_form('read');?><input type="hidden" name="last" value="<?=(int)$events[0]->id?>"><button class="text-link">Mark all read <?=rv_icon('check-check')?></button></form><?php endif;?></div>
<section class="card list">
<?php foreach($events as $event):?>
<a class="review-line <?=$event->id>$m->seen?'fresh':''?>" href="<?=rv_app($event->booking?'bookings':'dashboard')?>">
<div><?=esc_html($event->message)?><br><small><?=rv_time($event->created)?></small></div><?=rv_icon('chevron-right')?></a>
<?php endforeach;if(!$events):?><p class="empty">No alerts yet.</p><?php endif;?></section>
<?php elseif($tab==='team'):?>
<section class="card stack"><h3><?=esc_html($org->name)?></h3>
<?php if($owner):?>
<form class="inline" method="post"><?php vale_form('rename');?><input name="org" aria-label="Workspace name" required maxlength="120" value="<?=esc_attr($org->name)?>"><button class="btn light">Rename</button></form>
<?php endif;?>
<p>Contributors reserve equipment for themselves. Managers also maintain assets, book for others and record checkouts and returns. Only the owner manages people and billing.</p>
<?php foreach($team as $person):?>
<div class="bar member"><div><b><?=esc_html($names[$person->account]??($person->expires>time()?'Invitation pending':'Invitation expired'))?></b><br><small><?=esc_html($person->email)?></small></div>
<?php if($owner && $person->role!=='Owner'):?>
<div class="inline"><form method="post" class="inline"><?php vale_form('role');?><input type="hidden" name="id" value="<?=(int)$person->id?>">
<select name="role" aria-label="Role for <?=esc_attr($person->email)?>"><?php foreach(['Manager','Contributor'] as $role):?><option <?php selected($role,$person->role);?>><?=$role?></option><?php endforeach;?></select><button class="text-link">Save</button></form>
<form method="post"><?php vale_form('remove');?><input type="hidden" name="id" value="<?=(int)$person->id?>"><button class="danger" data-confirm="Remove this person or cancel this invitation?">Remove</button></form></div>
<?php else:?><span><?=esc_html($person->role)?></span><?php endif;?></div>
<?php endforeach;?></section>
<?php if($owner):?>
<form method="post" class="stack card"><?php vale_form('invite');?>
<h3>Invite a teammate</h3><p>Use a new email address. Share the private signup link directly with your teammate. It expires after seven days.</p>
<div class="inline"><input type="email" required maxlength="100" name="email" aria-label="Teammate email" placeholder="teammate@example.com"><select name="role" aria-label="New role"><option>Contributor</option><option>Manager</option></select><button class="btn">Create invite link</button></div>
<?php $token=get_transient('vale_link_'.$m->account); if($token && (vale_invite($token)->org??null)===$org->id):?>
<label>Private link · Visible here for 10 minutes<input readonly id="invitation" value="<?=rv_url('signup',['invite'=>$token])?>"></label><button class="btn light" type="button" data-copy="invitation">Copy invite link</button>
<?php endif;?></form><?php endif;?>
<?php elseif($tab==='billing' && $owner):?>
<section class="card stack">
<h3><?=esc_html(vale_plans()[$org->plan]['name'])?> plan</h3>
<p><?=count($team)?> of <?=vale_plans()[$org->plan]['seats']?> seats reserved, including invitations.</p>
<?php if(!vale_stripe_ready()):?><p>Online payments are disabled. You can request an upgrade from the site administrator. Your current plan and charges won’t change.</p>
<?php elseif($org->customer):?><p>Subscription status · <?=esc_html($org->billing_status)?></p><form method="post"><?php vale_form('billing');?><button class="btn">Manage subscription <?=rv_icon('external-link')?></button></form><?php endif;?>
</section>
<?php require __DIR__.'/plans.php';endif;?>