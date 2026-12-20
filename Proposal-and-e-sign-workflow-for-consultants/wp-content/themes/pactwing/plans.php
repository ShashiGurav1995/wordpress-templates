<?php defined('ABSPATH') || exit;
function wing_prices($space=0){ ?>
<div class="grid prices"><?php foreach(pw_plans() as $name=>[$cost,$quota,$seats,$desc]): ?>
<article><h3><?=$name?></h3><p><?=$desc?></p><div class="price"><strong>$<?=$cost?></strong> / month</div>
<p><?=wing_icon('check')?> <?=$quota?> signing links per month<br><?=wing_icon('check')?> <?=$seats?> team seats<br><?=wing_icon('check')?> Unlimited drafts<br><?=wing_icon('check')?> Signing alerts</p>
<?php if(!$space) echo wing_cta($cost?'Start on Starter':'Get started free');
elseif(pw_plan($space)===$name && !$cost) echo '<strong>Current plan</strong>';
elseif(pw_role($space)==='Owner'){wing_form('plan'); ?>
<button class="btn small" name="plan" value="<?=$name?>"><?=pw_plan($space)===$name?'Request renewal':'Request '.$name?></button></form>
<?php } ?></article>
<?php endforeach; ?></div><p class="fine">Prices in USD per workspace. Paid plans require administrator approval and separate payment. Monthly link counts reset on the first day of each month at midnight UTC.</p>
<?php }
if(is_page('workspace')) return; ?>
<section class="section public">
<?php if(is_page('pricing')): ?>
<div class="section-head center"><div class="eyebrow">Pricing</div><h1>Proposal software for consulting teams</h1><p>Start free. Request a larger plan as your client list grows.</p></div>
<?php wing_prices(); else: ?>
<div class="section-head center"><div class="eyebrow">Compare workflows</div><h1>Pactwing vs PDF and email proposals</h1><p>Follow a project from the first draft to a signed copy.</p></div>
<div class="panel comparison"><table><thead><tr><th>Task</th><th>Manual PDF workflow</th><th>Pactwing</th></tr></thead><tbody>
<?php foreach([
['Prepare','Copy an old file and export a PDF.','Duplicate a proposal and edit the scope and fee.'],
['Deliver','Attach the file to a message.','Send a private link that expires after 30 days.'],
['Track','Check replies and update a spreadsheet.','See when the link opens and when the client signs.'],
['Revise','Resend the file and identify the right version.','Withdraw the old link and share a revised copy.'],
['Sign','Ask for a signed attachment.','Collect a typed signature and consent online.'],
['Archive','Save a returned file to your shared drive.','Keep a locked record and print a PDF for either party.']
] as $values){echo '<tr>';foreach($values as $v)echo '<td>'.$v.'</td>';echo '</tr>';} ?>
</tbody></table></div><div class="center"><?=wing_cta()?></div>
<?php endif; ?></section>