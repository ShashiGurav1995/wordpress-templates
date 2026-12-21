<?php defined('ABSPATH') || exit;
$c=$contact;
$threads=array_values(array_filter(rf_posts('conv',$org,['meta_query'=>[['key'=>'_rf_contact','value'=>$c->ID]]]),fn($x)=>rf_can_conv($x,'view')));
$edit=rf_can('contacts.edit');
?>
<header class="app-head">
    <div class="head-who"><?=rft_avatar(rf_name($c->ID),48)?><div><h1 class="h-app"><?=esc_html(rf_name($c->ID))?></h1><p class="sub"><?=esc_html(rf_phone_label(rf_meta($c,'phone')))?>. Added <?=esc_html(rf_date_label(rf_meta($c,'created'),'M j, Y'))?>, <?=esc_html(lcfirst((string)rf_meta($c,'source')))?>.</p></div></div>
    <?php if(rf_can('conv.reply') && !rf_meta($c,'blocked')):?><a class="btn primary" href="<?=esc_url(rf_app_url('new',0,['contact'=>$c->ID]))?>"><?=rft_icon('send',17)?>Send a template</a><?php endif?>
</header>
<?php if(rf_meta($c,'blocked')):?><p class="notice bad"><?=rft_icon('ban',18)?><span>Blocked <?=esc_html(rf_ago((string)rf_meta($c,'blocked')))?>. New messages from this number are dropped.</span></p><?php endif?>
<?php if(rf_meta($c,'opted_out')):?><p class="notice"><?=rft_icon('bell-off',18)?><span>Opted out of marketing <?=esc_html(rf_ago((string)rf_meta($c,'opted_out')))?> by replying STOP. Utility templates and replies still work. If they reply START, they're opted back in.</span></p><?php endif?>
<div class="split">
    <section class="card">
        <h2 class="h-card">Conversations</h2>
        <?php if(!$threads):?><p class="empty-line">No messages yet.</p><?php else:?>
        <ul class="mini-convs">
            <?php foreach($threads as $t):$num=rf_number($org,rf_meta($t,'number'));?>
            <li><a href="<?=esc_url(rf_app_url('c',$t->ID))?>"><?=rft_icon('messages-square',20)?><span><b><?=esc_html(mb_strimwidth(wp_strip_all_tags($t->post_content),0,60,'…'))?></b><small><?=esc_html(($num['label']??'').', '.rf_meta($t,'inbox').', '.count(rf_msgs($t)).' messages')?></small></span><span class="mc-side"><?=rft_status($t)?><small><?=esc_html(rf_clock((string)rf_meta($t,'last_at')))?></small></span></a></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>
    <section class="card">
        <h2 class="h-card">Details</h2>
        <?php if($edit):?>
        <form method="post" class="form">
            <?php rft_nonce('contact_save')?><?php rft_error('contact_save')?><input type="hidden" name="contact_id" value="<?=$c->ID?>">
            <label>Name<input name="contact_name" required value="<?=esc_attr(rf_old('contact_name',rf_name($c->ID)))?>"></label>
            <label>WhatsApp number<input name="phone" inputmode="tel" required value="<?=esc_attr(rf_old('phone',rf_meta($c,'phone')))?>"></label>
            <label><span>Email <small>Optional</small></span><input type="email" name="contact_email" value="<?=esc_attr(rf_old('contact_email',rf_meta($c,'email')))?>"></label>
            <label><span>Tags <small>Comma separated</small></span><input name="tags" value="<?=esc_attr(rf_old('tags',rf_meta($c,'tags')))?>"></label>
            <label><span>Notes <small>Only your team sees these</small></span><textarea name="contact_notes" rows="3"><?=esc_textarea(rf_old_text('contact_notes',rf_meta($c,'notes')))?></textarea></label>
            <button class="btn primary" type="submit">Save contact</button>
        </form>
        <?php else:?>
        <dl class="dl"><dt>Email</dt><dd><?=esc_html(rf_meta($c,'email')?:'None')?></dd><dt>Tags</dt><dd><?=esc_html(rf_meta($c,'tags')?:'None')?></dd><dt>Notes</dt><dd><?=esc_html(rf_meta($c,'notes')?:'None')?></dd></dl>
        <?php endif?>
        <?php if(rf_can('conv.delete')):?>
        <?php rft_error('contact_manage')?>
        <details class="danger-zone"><summary>Block or delete</summary>
            <form method="post"><?php rft_nonce('contact_block')?><input type="hidden" name="contact_id" value="<?=$c->ID?>"><button class="btn ghost small" type="submit"><?=rft_icon('ban',15)?><?=rf_meta($c,'blocked')?'Unblock':'Block this number'?></button></form>
            <form method="post" class="form tight"><?php rft_nonce('contact_delete')?><input type="hidden" name="contact_id" value="<?=$c->ID?>">
                <label><span>Type DELETE to remove the contact and every message</span><input name="confirm" autocomplete="off"></label>
                <button class="btn danger-ghost small" type="submit"><?=rft_icon('trash-2',15)?>Delete contact</button></form>
        </details>
        <?php endif?>
    </section>
</div>
