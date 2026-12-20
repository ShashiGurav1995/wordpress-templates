<?php defined('ABSPATH') || exit; ?>
<div class="row"><strong><?=esc_html($doc->sender?:pw_name($doc->space))?></strong><span class="status <?=$doc->status?>"><?=$doc->status?></span></div>
<h1><?=esc_html($doc->title)?></h1>
<p>Prepared for <strong><?=esc_html($doc->client)?></strong><?php if(!$public)echo ' · '.esc_html($doc->email);?></p>
<hr><h3>Scope and terms</h3><div class="scope"><?=nl2br(esc_html($doc->scope))?></div>
<div class="row fee">Project fee (USD)<h3><?=pw_money($doc->cents)?></h3></div>
<?php if($doc->sent): ?><small>Shared <?=esc_html(wp_date('M j, Y H:i T',$doc->sent))?><?=$doc->viewed?' · Opened '.esc_html(wp_date('M j, Y H:i T',$doc->viewed)):''?></small><?php endif; ?>
<?php if($doc->signed): ?>
<div class="record"><span class="status Signed">Signed electronically</span><b class="script"><?=esc_html($doc->signer)?></b>
<p><?=esc_html($doc->signer)?> · <?=esc_html(wp_date('M j, Y H:i:s T',$doc->signed))?></p>
<small>The signer agreed to this proposal and consented to use their typed name as their electronic signature.</small></div>
<?php elseif($public && !pw_role((int)$doc->space)): wing_form('sign'); ?>
<h3>Sign this proposal</h3>
<label>Recipient email<input type="email" name="email" required autocomplete="email"></label>
<label>Full name<input name="pw_name" data-sign required maxlength="100" autocomplete="name"></label>
<b class="script"></b>
<label class="tick"><input type="checkbox" name="consent" required>I agree to this proposal and consent to use my typed name as my electronic signature.</label>
<button class="btn"><?=wing_icon('signature')?> Accept and sign</button></form>
<?php elseif($public): ?><p>Team preview. Only the client should sign this proposal.</p>
<?php endif; ?>
<div class="actions printbar"><button class="text-link" data-print><?=wing_icon('printer')?> Print or save PDF</button></div>