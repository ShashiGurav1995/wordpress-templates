<?php defined('ABSPATH') || exit;
$edit=rf_can('inboxes.edit');
$boxes=rf_inboxes($org);
$numbers=rf_numbers($org);
$hours=rf_meta($org,'hours');$hours=is_array($hours)?$hours:['days'=>[],'open'=>'09:00','close'=>'18:00'];
$eb=rf_query('box');
$ebox=isset($boxes[$eb])?$boxes[$eb]:null;
$en=rf_query('num');
$enum=isset($numbers[$en])?$numbers[$en]:null;
$counts=[];
foreach(rf_convs($org) as $c){$b=(string)rf_meta($c,'inbox');$counts[$b]=($counts[$b]??0)+(in_array(rf_status($c),['open','pending'],true)?1:0);}
?>
<header class="app-head">
    <div><h1 class="h-app">Inboxes and numbers</h1><p class="sub">New conversations go to the first inbox whose words appear in the customer's message, otherwise to the number's inbox.</p></div>
</header>
<?php rft_error('inbox_save')?>
<div class="split wide-first">
    <section class="card">
        <h2 class="h-card">Inboxes</h2>
        <ul class="box-list">
            <?php foreach($boxes as $name=>$b):?>
            <li>
                <?=rft_inbox($org,$name,false)?>
                <span class="bl-main"><b><?=esc_html($name)?></b><small><?=esc_html($b['about'])?></small>
                    <small class="bl-rule"><?=$b['keywords']?'Words: '.esc_html($b['keywords']):'No routing words'?><?=!empty($b['auto'])?', assigned automatically':''?></small></span>
                <span class="bl-count"><?=(int)($counts[$name]??0)?> open</span>
                <?php if($edit):?><a class="icon-btn" href="<?=esc_url(rf_app_url('inboxes',0,['box'=>$name]).'#box-form')?>" aria-label="Edit <?=esc_attr($name)?>"><?=rft_icon('pencil',16)?></a><?php endif?>
            </li>
            <?php endforeach?>
        </ul>
    </section>
    <?php if($edit):?>
    <section class="card" id="box-form">
        <h2 class="h-card"><?=$ebox?'Edit '.esc_html($eb):'New inbox'?></h2>
        <form method="post" class="form">
            <?php rft_nonce('inbox_save')?><input type="hidden" name="inbox_was" value="<?=esc_attr($ebox?$eb:rf_old('inbox_was'))?>">
            <label>Name<input name="inbox_name" required maxlength="30" value="<?=esc_attr(rf_old('inbox_name',$ebox?$eb:''))?>"></label>
            <fieldset><legend>Color</legend><div class="swatches"><?php foreach(RF_COLORS as $k=>$c):?><label class="swatch" style="--c:<?=$c?>"><input type="radio" name="inbox_color" value="<?=$k?>" <?=checked(rf_old('inbox_color',$ebox['color']??'violet'),$k,false)?>><span class="sr"><?=esc_html(ucfirst($k))?></span></label><?php endforeach?></div></fieldset>
            <label><span>What goes here <small>Optional</small></span><input name="inbox_about" maxlength="200" value="<?=esc_attr(rf_old('inbox_about',$ebox['about']??''))?>"></label>
            <label><span>Routing words <small>Comma separated, such as book, appointment, cancel</small></span><input name="keywords" value="<?=esc_attr(rf_old('keywords',$ebox['keywords']??''))?>"></label>
            <label class="switch <?=rf_limit($org,'auto')?'':'locked'?>"><input type="checkbox" name="auto" value="1" <?=checked(!empty($ebox['auto']),true,false)?> <?=rf_limit($org,'auto')?'':'disabled'?>><span class="sw-ui" aria-hidden="true"></span><span><b>Assign new conversations automatically</b><small><?=rf_limit($org,'auto')?'To the available teammate with the fewest open conversations.':'On the Scale plan.'?></small></span></label>
            <p class="actions"><button class="btn primary" type="submit">Save inbox</button><?php if($ebox):?> <a class="btn ghost" href="<?=esc_url(rf_app_url('inboxes'))?>">Cancel</a><?php endif?></p>
        </form>
        <?php if($ebox):?><form method="post" data-confirm="Delete the <?=esc_attr($eb)?> inbox?"><?php rft_nonce('inbox_delete')?><input type="hidden" name="inbox_was" value="<?=esc_attr($eb)?>"><button class="btn danger-ghost small" type="submit"><?=rft_icon('trash-2',15)?>Delete inbox</button></form><?php endif?>
    </section>
    <?php endif?>
</div>

<div class="split wide-first" id="numbers">
    <section class="card">
        <h2 class="h-card">WhatsApp numbers <small><?=count($numbers)?> of <?=rf_limit($org,'numbers')?></small></h2>
        <?php rft_error('number_save')?>
        <?php if(!$numbers):?><p class="empty-line"><?=rft_icon('smartphone',18)?>No number yet. Add the WhatsApp Business number your customers already message.</p><?php else:?>
        <ul class="box-list">
            <?php foreach($numbers as $k=>$n):?>
            <li><span class="bl-ico"><?=rft_icon('smartphone',20)?></span><span class="bl-main"><b><?=esc_html($n['label'])?></b><small><?=esc_html(rf_phone_label($n['phone']))?>, new conversations go to <?=esc_html($n['inbox'])?></small></span>
                <span class="chip <?=$n['status']==='test'?'st-pending':'st-open'?>"><?=$n['status']==='test'?'Test mode':'Connected'?></span>
                <?php if($edit):?><a class="icon-btn" href="<?=esc_url(rf_app_url('inboxes',0,['num'=>$k]).'#numbers')?>" aria-label="Edit <?=esc_attr($n['label'])?>"><?=rft_icon('pencil',16)?></a>
                <form method="post" data-confirm="Remove <?=esc_attr($n['label'])?>?"><?php rft_nonce('number_delete')?><input type="hidden" name="number_id" value="<?=esc_attr($k)?>"><button class="icon-btn" type="submit" aria-label="Remove <?=esc_attr($n['label'])?>"><?=rft_icon('trash-2',16)?></button></form><?php endif?></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <p class="sub small">A number shows Test mode until a WhatsApp provider is connected (see the README). In test mode, messages come from the simulator or the webhook, and replies are recorded but not delivered.</p>
    </section>
    <?php if($edit):?>
    <section class="card">
        <h2 class="h-card"><?=$enum?'Edit number':'Add a number'?></h2>
        <form method="post" class="form">
            <?php rft_nonce('number_save')?><input type="hidden" name="number_id" value="<?=esc_attr($enum?$en:'')?>">
            <label>Name<input name="number_label" required maxlength="40" placeholder="Front desk" value="<?=esc_attr(rf_old('number_label',$enum['label']??''))?>"></label>
            <label>WhatsApp Business number<input name="number_phone" inputmode="tel" required placeholder="+1 512 555 0142" value="<?=esc_attr(rf_old('number_phone',$enum['phone']??''))?>"></label>
            <label>New conversations go to<select name="number_inbox"><?php foreach($boxes as $name=>$b):?><option value="<?=esc_attr($name)?>" <?=selected(rf_old('number_inbox',$enum['inbox']??''),$name,false)?>><?=esc_html($name)?></option><?php endforeach?></select></label>
            <p class="actions"><button class="btn primary" type="submit"><?=$enum?'Save number':'Add number'?></button><?php if($enum):?> <a class="btn ghost" href="<?=esc_url(rf_app_url('inboxes').'#numbers')?>">Cancel</a><?php endif?></p>
        </form>
    </section>
    <?php endif?>
</div>

<div class="split" id="hours">
    <section class="card">
        <h2 class="h-card">Business hours and away reply</h2>
        <p class="sub">Now: <?=rf_is_open($org)?'<b class="ok-text">open</b>':'<b>closed</b>'?>, <?=esc_html(rf_now()->format('D g:i a'))?> (<?=esc_html(wp_timezone_string())?>).</p>
        <?php if($edit):?>
        <form method="post" class="form">
            <?php rft_nonce('hours_save')?><?php rft_error('hours_save')?>
            <fieldset><legend>Open on</legend><div class="day-pick"><?php foreach(RF_DAYS as $d=>$l):?><label><input type="checkbox" name="days[]" value="<?=$d?>" <?=checked(in_array($d,array_map('intval',$hours['days']),true),true,false)?>><span><?=$l?></span></label><?php endforeach?></div></fieldset>
            <div class="two"><label>Opens<input type="time" name="open" value="<?=esc_attr($hours['open'])?>" required></label><label>Closes<input type="time" name="close" value="<?=esc_attr($hours['close'])?>" required></label></div>
            <label class="switch <?=rf_limit($org,'hours')?'':'locked'?>"><input type="checkbox" name="away_on" value="1" <?=checked((bool)rf_oset($org,'away_on',0),true,false)?> <?=rf_limit($org,'hours')?'':'disabled'?>><span class="sw-ui" aria-hidden="true"></span><span><b>Send an away reply outside these hours</b><small><?=rf_limit($org,'hours')?'Once per conversation every 12 hours.':'On Growth and Scale.'?></small></span></label>
            <label>Away reply<textarea name="away_msg" rows="3" maxlength="600"><?=esc_textarea(rf_old_text('away_msg',(string)rf_oset($org,'away_msg','')))?></textarea></label>
            <button class="btn primary" type="submit">Save hours</button>
        </form>
        <?php else:?><p><?=esc_html(implode(', ',array_map(fn($d)=>RF_DAYS[(int)$d],$hours['days'])))?>, <?=esc_html(rf_time_label($hours['open']).' to '.rf_time_label($hours['close']))?>.</p><?php endif?>
    </section>
    <section class="card" id="webhook">
        <h2 class="h-card">Webhook for your WhatsApp provider</h2>
        <?php rft_error('hook')?>
        <?php if(!rf_limit($org,'hook')):?>
            <p class="sub">On the Scale plan, your WhatsApp provider or your own bridge to the WhatsApp Business Platform posts incoming messages here.</p>
        <?php elseif($edit):?>
            <p class="sub">Post each incoming message as JSON. Sign the raw body with HMAC-SHA256 using the secret and send it as <code>X-Replyfern-Signature: sha256=&lt;hex&gt;</code>.</p>
            <label class="label">Address</label>
            <div class="copy-box"><input readonly value="<?=esc_attr(home_url('/rf-hook/'.rf_meta($org,'hook_token').'/'))?>" aria-label="Webhook address" data-copy-src><button class="btn ghost small" type="button" data-copy><?=rft_icon('copy',14)?><span>Copy</span></button></div>
            <label class="label">Secret</label>
            <div class="copy-box"><input readonly type="password" value="<?=esc_attr(rf_meta($org,'hook_secret'))?>" aria-label="Webhook secret" data-copy-src data-reveal><button class="btn ghost small" type="button" data-copy><?=rft_icon('copy',14)?><span>Copy</span></button></div>
            <pre class="code">{"number":"<?=esc_html(($numbers?reset($numbers)['phone']:'+15125550142'))?>","from":"+15125550199",
 "name":"Ana","text":"Are you open Saturday?"}</pre>
            <form method="post" data-confirm="Replace the address and secret? Your provider must be updated with the new ones."><?php rft_nonce('hook_regen')?><button class="btn ghost small" type="submit"><?=rft_icon('refresh-cw',15)?>Replace address and secret</button></form>
        <?php else:?><p class="sub">Only owners and supervisors see the webhook details.</p><?php endif?>
    </section>
</div>
