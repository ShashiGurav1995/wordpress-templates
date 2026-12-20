<?php defined('ABSPATH') || exit;
$members=cv_team($wid);
$subscription=cv_plan($wid);
$plan=$subscription['plan'];
$limit=CV_PLANS[$plan][2];
if ($tab==='team'): ?>
<section class="card">
<div class="between"><h2><?= esc_html($org) ?></h2><small><?= count($members) ?> of <?= $limit ?> seats used</small></div>
<?php if ($owner): ?>
<details><summary class="text-link">Rename workspace <?= cv_icon('pencil',16) ?></summary>
<form method="post" class="inline"><?php cv_form('rename') ?><input name="organization" aria-label="Workspace name" maxlength="100" required value="<?= esc_attr($org) ?>"><button class="button">Save name</button></form>
</details>
<?php endif; ?>
<?php foreach ($members as $member): $current=cv_role($member->ID); ?>
<div class="member between">
<div><strong><?= esc_html($member->display_name) ?></strong><small><?= esc_html($member->user_email) ?></small></div>
<?php if (!$owner || $current==='Owner'): ?><span class="tag"><?= esc_html($current) ?></span><?php else: ?>
<div class="inline"><form method="post" class="inline"><?php cv_form('role') ?>
<input type="hidden" name="member" value="<?= $member->ID ?>">
<select name="role" aria-label="Member role"><?php foreach (CV_ROLES as $r): ?><option <?= selected($r,$current,false) ?>><?= $r ?></option><?php endforeach; ?></select>
<button class="text-link">Update</button></form>
<form method="post" data-confirm="Remove this person’s access?"><?php cv_form('remove') ?><input type="hidden" name="member" value="<?= $member->ID ?>"><button class="danger">Remove</button></form></div>
<?php endif; ?></div>
<?php endforeach; ?>
<p>Owners manage team access and billing. Owners and sales reps can create, edit, and delete sales. Viewers have read-only access.</p></section>
<?php if ($owner):
$token=get_transient('cv_recent_'.$wid);
$pending=$token?cv_invite($token):false; ?>
<section class="card">
<h2>Invite a teammate</h2>
<?php if ($pending): ?>
<p>Share this private link with <?= esc_html($pending['email']) ?> (<?= esc_html($pending['role']) ?>). It expires 24 hours after creation. Creating a new invitation revokes this one.</p>
<input id="invite" value="<?= cv_link('join',['token'=>$token]) ?>" aria-label="Invitation link" readonly>
<div class="inline"><button class="text-link" data-copy><?= cv_icon('copy',16) ?>Copy link</button>
<form method="post"><?php cv_form('revoke') ?><button class="danger">Revoke link</button></form></div>
<?php endif; ?>
<?php if (count($members)<$limit): ?>
<form method="post" class="inline"><?php cv_form('invite') ?>
<input name="email" aria-label="Teammate email" type="email" required placeholder="Teammate email">
<select name="role" aria-label="Invitation role"><?php foreach (CV_ROLES as $r): ?><option><?= $r ?></option><?php endforeach; ?></select>
<button class="button">Create invite link</button></form>
<?php else: ?><p>All seats are in use. <a href="<?= cv_app('billing') ?>" class="text-link">View plans</a></p><?php endif; ?>
</section><?php endif;
elseif ($owner): ?>
<section class="card">
<div class="between"><h2><?= CV_PLANS[$plan][0] ?> plan</h2><span class="tag"><?= esc_html($subscription['status']) ?></span></div>
<p><?= count($members) ?> of <?= $limit ?> seats used. Prices are in USD per workspace.</p>
<?php if (cv_preview()): ?><div class="notice">Local preview. Changing plans updates seat limits without charging a card.</div>
<?php elseif (!cv_stripe_enabled()): ?><div class="notice">Online billing is not connected. Ask the site administrator to configure Stripe.</div>
<?php elseif ($subscription['status']==='Stripe'): ?>
<form method="post"><?php cv_form('billing') ?><input type="hidden" name="plan" value="<?= esc_attr($plan) ?>"><button class="button">Manage subscription <?= cv_icon('arrow-up-right',16) ?></button></form>
<?php endif; ?>
</section>
<div class="plans"><?php foreach (CV_PLANS as $key=>[$name,$price,$seats]): ?>
<section class="card plan <?= cv_query('select')===$key?'feature':'' ?>">
<h3><?= $name ?></h3><p>Up to <?= $seats ?> users</p><div class="price">$<?= $price ?><small> / month</small></div>
<?php if ($key===$plan): ?><span class="tag">Current plan</span>
<?php elseif ($seats<count($members)): ?><small>Remove seats before changing plans.</small>
<?php elseif (cv_preview()|| (cv_stripe_enabled() && $subscription['status']!=='Stripe')): ?>
<form method="post"><?php cv_form('billing') ?><input type="hidden" name="plan" value="<?= $key ?>">
<button class="button"><?= cv_preview()?'Preview':'Subscribe to' ?> <?= $name ?></button></form>
<?php endif; ?></section><?php endforeach; ?></div>
<?php endif; ?>