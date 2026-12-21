<?php defined('ABSPATH') || exit;
$numbers=rf_numbers($org);
$last=(int)rf_query('last');
$lc=$last?rf_get('conv',$last):null;
$samples=[['Ana Ruiz','+15125550101','Hi! Do you have anything Saturday morning for a cut?'],['Ben Carter','+15125550161','How much is a gift card and can you send it by WhatsApp?'],['Chloe Diaz','+15125550162','STOP'],['Dev Patel','+15125550163','What time do you close today?']];
?>
<header class="app-head">
    <div><h1 class="h-app">Simulator</h1><p class="sub">Plays the customer's side while no WhatsApp provider is connected. A message here goes through the same routing, assignment, alerts, away reply and opt-out handling as a real one.</p></div>
</header>
<?php if(!$numbers):?>
    <div class="empty"><?=rft_icon('smartphone',40)?><h2 class="h-card">Add a number first</h2><p>The simulator sends to one of your business numbers.</p><a class="btn primary" href="<?=esc_url(rf_app_url('inboxes').'#numbers')?>">Add a number</a></div>
<?php else:?>
<div class="split">
    <section class="card sim-phone">
        <h2 class="h-card"><?=rft_icon('smartphone',20)?>Send as a customer</h2>
        <form method="post" class="form">
            <?php rft_nonce('sim_send')?><?php rft_error('sim_send')?>
            <label>To<select name="number"><?php foreach($numbers as $k=>$n):?><option value="<?=esc_attr($k)?>"><?=esc_html($n['label'].', '.rf_phone_label($n['phone']))?></option><?php endforeach?></select></label>
            <div class="two"><label>Customer's name<input name="sim_name" value="<?=esc_attr(rf_old('sim_name','Ana Ruiz'))?>" data-sim-name></label><label>Their number<input name="sim_phone" inputmode="tel" value="<?=esc_attr(rf_old('sim_phone','+15125550101'))?>" data-sim-phone></label></div>
            <label>Message<textarea name="sim_text" rows="3" required data-sim-text><?=esc_textarea(rf_old_text('sim_text','Hi! Do you have anything Saturday morning for a cut?'))?></textarea></label>
            <button class="btn primary" type="submit"><?=rft_icon('send-horizontal',17)?>Send to the inbox</button>
        </form>
        <?php if($lc):?><p class="notice good"><?=rft_icon('circle-check',18)?><span>Received in <?=esc_html(rf_meta($lc,'inbox'))?><?=rf_assignee($lc)?', assigned to '.esc_html(rf_member_name(rf_assignee($lc))):', unassigned'?>. <a href="<?=esc_url(rf_app_url('c',$lc->ID))?>">Open the conversation</a></span></p><?php endif?>
    </section>
    <section class="card">
        <h2 class="h-card">Try these</h2>
        <ul class="sim-samples">
            <?php foreach($samples as [$n,$p,$t]):?><li><button type="button" class="sim-pick" data-sim='<?=esc_attr(wp_json_encode([$n,$p,$t]))?>'><b><?=esc_html($n)?></b><span><?=esc_html($t)?></span></button></li><?php endforeach?>
        </ul>
        <p class="sub small">A number from 1 to 5 right after a rating request is recorded as the rating. STOP opts the contact out of marketing templates, START opts them back in.</p>
    </section>
</div>
<?php endif?>
