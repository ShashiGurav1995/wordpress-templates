<?php defined('ABSPATH') || exit;
$repeat=cv_query('repeat');
$key=$repeat ?: cv_query('edit');
$new=$key==='new'||$repeat;
$sale=absint($key) ? cv_sales($wid,absint($key)) : null;
if (!$sale && ($key!=='new'||!$editor)) { echo '<p>Sale unavailable.</p>'; return; }
$initial=(array)$sale;
if ($repeat) {
    $initial['stage']='Ordered';
    $initial['followup']='';
    $initial['notes']='';
}
if (cv_value('cv_action')==='save' && isset($GLOBALS['cv_error'])) {
    foreach (['item','amount','customer','contact','followup','stage'] as $field) $initial[$field]=cv_value($field);
    $initial['notes']=wp_unslash((string)($_POST['notes']??''));
}
?>
<div class="card">
<div class="between"><h2><?= $repeat?'Repeat order':($new?'New sale':($editor?'Edit sale':'Sale details')) ?></h2>
<a class="text-link" href="<?= cv_app('sales') ?>"><?= cv_icon('x') ?>Close</a></div>
<form method="post" class="stack">
<?php cv_form('save'); ?>
<input type="hidden" name="sale" value="<?= $new?0:$sale->id ?>">
<input type="hidden" name="revision" value="<?= $new?0:$sale->revision ?>">
<fieldset class="fields" <?= $editor?'':'disabled' ?>>
<label>Customer<input name="customer" list="companies" required maxlength="130" value="<?= esc_attr($initial['customer']??cv_query('buyer')) ?>"></label>
<datalist id="companies"><?php foreach ($customers as $history): ?><option value="<?= esc_attr($history[0]->customer) ?>" data-contact="<?= esc_attr($history[0]->contact) ?>"></option><?php endforeach; ?></datalist>
<label>Contact details<input name="contact" placeholder="Buyer, email or phone" maxlength="150" value="<?= esc_attr($initial['contact']??'') ?>"></label>
<label class="full">Products and quantities<input name="item" required maxlength="200" placeholder="e.g. 40 brass fittings" value="<?= esc_attr($initial['item']??'') ?>"></label>
<label>Sale total (USD)<input type="number" min="0" max="9999999999.99" step="0.01" name="amount" required value="<?= esc_attr($initial['amount']??'') ?>"></label>
<label>Stage<select name="stage"><?php foreach (CV_STAGES as $stage): ?><option <?= selected($initial['stage']??'',$stage,false) ?>><?= $stage ?></option><?php endforeach; ?></select></label>
<label>Next follow-up<input type="date" name="followup" value="<?= esc_attr($initial['followup']??'') ?>"></label>
<small>Set a reminder to check a quote or ask about a reorder. Lost sales leave the alert list.</small>
<label class="full">Notes<textarea name="notes" maxlength="3000" rows="4"><?= esc_textarea($initial['notes']??'') ?></textarea></label>
</fieldset>
<?php if ($editor): ?><div class="inline"><button class="button">Save sale</button>
<?php if (!$new): ?><a class="button outline" href="<?= cv_app('sales',['repeat'=>$sale->id]) ?>"><?= cv_icon('repeat-2',17) ?>Repeat order</a><?php endif; ?></div><?php endif; ?>
</form>
<?php if (!$new && $editor): ?>
<form method="post" data-confirm="Delete this sale and its reminder permanently?">
<?php cv_form('delete') ?><input type="hidden" name="sale" value="<?= $sale->id ?>"><input type="hidden" name="revision" value="<?= $sale->revision ?>">
<button class="danger"><?= cv_icon('trash-2',16) ?> Delete sale</button></form>
<?php endif; ?>
</div>