<?php defined('ABSPATH') || exit;
$numbers=rf_numbers($org);
$tpls=rf_approved_templates($org);
$contacts=rf_posts('contact',$org,['orderby'=>'title','order'=>'ASC']);
$pre=(int)rf_query('contact');
?>
<header class="app-head">
    <div><h1 class="h-app">New conversation</h1><p class="sub">WhatsApp only lets a business start a conversation with an approved template. Once the customer replies, you can write freely for 24 hours.</p></div>
</header>
<?php if(!$numbers):?>
    <div class="empty"><?=rft_icon('smartphone',40)?><h2 class="h-card">Add a WhatsApp number first</h2><p>Conversations go out from one of your business numbers.</p><?php if(rf_can('inboxes.edit')):?><a class="btn primary" href="<?=esc_url(rf_app_url('inboxes').'#numbers')?>">Add a number</a><?php endif?></div>
<?php elseif(!$tpls):?>
    <div class="empty"><?=rft_icon('file-badge',40)?><h2 class="h-card">No approved templates yet</h2><p>Write a template and submit it for approval. In test mode, a supervisor approves it straight away.</p><?php if(rf_can('replies.edit')):?><a class="btn primary" href="<?=esc_url(rf_app_url('replies',0,['tab'=>'templates']))?>">Write a template</a><?php endif?></div>
<?php else:?>
<form method="post" class="card form new-conv">
    <?php rft_nonce('conv_start')?><?php rft_error('conv_start')?>
    <div class="split">
        <div>
            <h2 class="h-card">To</h2>
            <label>Contact<select name="contact_id" data-new-contact><option value="">Someone new</option><?php foreach($contacts as $c):?><option value="<?=$c->ID?>" <?=selected((int)rf_old('contact_id',(string)$pre),$c->ID,false)?> <?=rf_meta($c,'blocked')?'disabled':''?>><?=esc_html(rf_name($c->ID).', '.rf_phone_label(rf_meta($c,'phone')).(rf_meta($c,'opted_out')?' (no marketing)':'').(rf_meta($c,'blocked')?' (blocked)':''))?></option><?php endforeach?></select></label>
            <div data-new-fields>
                <label>Phone number<input name="phone" inputmode="tel" placeholder="+1 512 555 0123" value="<?=esc_attr(rf_old('phone'))?>"></label>
                <label><span>Name <small>Optional</small></span><input name="contact_name" value="<?=esc_attr(rf_old('contact_name'))?>"></label>
                <p class="sub small">Only message people who gave you their number and agreed to hear from you on WhatsApp.</p>
            </div>
            <label>From<select name="number"><?php foreach($numbers as $k=>$n):?><option value="<?=esc_attr($k)?>"><?=esc_html($n['label'].', '.rf_phone_label($n['phone']))?></option><?php endforeach?></select></label>
            <label>Inbox<select name="inbox"><?php foreach(rf_inboxes($org) as $n=>$b):?><option value="<?=esc_attr($n)?>" <?=selected(rf_old('inbox'),$n,false)?>><?=esc_html($n)?></option><?php endforeach?></select></label>
        </div>
        <div>
            <h2 class="h-card">Template</h2>
            <fieldset class="tpl-pick"><legend class="sr">Template</legend>
            <?php $first=true;foreach($tpls as $tid=>$t):$n=rf_template_vars($t['body']);?>
                <label class="tpl-opt"><input type="radio" name="template" value="<?=esc_attr($tid)?>" <?=checked(rf_old('template',$first?$tid:''),$tid,false)?> data-tpl-radio><span><b><?=esc_html($t['name'])?></b><small><?=esc_html(ucfirst($t['category']))?></small><span class="tpl-body"><?=esc_html($t['body'])?></span></span></label>
                <?php if($n):?><div class="tpl-vars" data-tpl-vars="<?=esc_attr($tid)?>"><?php for($i=1;$i<=$n;$i++):?><label><span>{{<?=$i?>}} <small><?=esc_html($t['samples'][$i-1]??'')?></small></span><input name="tvars[<?=esc_attr($tid)?>][]" maxlength="200"></label><?php endfor?></div><?php endif?>
            <?php $first=false;endforeach?>
            </fieldset>
            <p class="sub small">Marketing templates aren't sent to contacts who replied STOP.</p>
            <button class="btn primary" type="submit"><?=rft_icon('send-horizontal',17)?>Send template</button>
        </div>
    </div>
</form>
<?php endif?>
