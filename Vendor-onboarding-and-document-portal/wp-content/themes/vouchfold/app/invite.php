<?php defined('ABSPATH') || exit;
$packets=vf_packets($org);
$pk=vf_old('packet_key',(string)array_key_first($packets));
$limit=(int)vf_limit($org,'vendors');
$count=vf_vendor_count($org);
$full=$limit && $count>=$limit;
$preview=[];
foreach($packets as $k=>$p)$preview[$k]=array_map(fn($it)=>['label'=>$it['label'],'sign'=>$it['kind']==='sign','req'=>$it['required'],'icon'=>$it['icon']],$p['items']);
$cats=(array)vf_oset($org,'categories',[]);
?>
<?php if($full):?>
<div class="note warn" data-reveal><?=vft_icon('triangle-alert',16)?><span><?=esc_html(VF_PLANS[vf_plan($org)]['name'])?> includes up to <?=(int)$limit?> vendors and you have <?=(int)$count?>. Archive vendors you no longer use<?php if(vf_can('team.manage')):?>, or <a href="<?=esc_url(vf_app_url('billing'))?>">upgrade your plan</a><?php endif?>.</span></div>
<?php endif?>
<div class="invite-grid">
    <form method="post" class="card stack-form invite-form" data-invite data-reveal>
        <?php vft_nonce('vendor_invite'); vft_error('vendor_invite')?>
        <h2 class="card-h"><?=vft_icon('building-2',19)?>Who is the vendor?</h2>
        <label>Company name<input name="company" value="<?=esc_attr(vf_old('company'))?>" required maxlength="100" data-pv="company" placeholder="Front Range Produce Co."></label>
        <div class="two">
            <label>Contact's name<input name="contact_name" value="<?=esc_attr(vf_old('contact_name'))?>" required maxlength="80" data-pv="contact" placeholder="Lena Ortiz"></label>
            <label>Contact's email<input type="email" name="contact_email" value="<?=esc_attr(vf_old('contact_email'))?>" required data-pv="email" placeholder="lena@example.com"></label>
        </div>
        <div class="two">
            <label>Category<select name="category"><option value="">None</option><?php foreach($cats as $c):?><option <?=selected(vf_old('category'),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label>Finish by <span class="opt">Optional</span><input type="date" name="due_date" min="<?=esc_attr(vf_today())?>" value="<?=esc_attr(vf_old('due_date',vf_now()->modify('+10 days')->format('Y-m-d')))?>" data-pv="due"></label>
        </div>

        <h2 class="card-h"><?=vft_icon('list-checks',19)?>Which checklist?</h2>
        <div class="packet-pick" role="radiogroup" aria-label="Checklist">
            <?php foreach($packets as $k=>$p):?>
            <label class="pp">
                <input type="radio" name="packet_key" value="<?=esc_attr($k)?>" <?=checked($pk,$k,false)?> data-packet>
                <span><b><?=esc_html($p['name'])?></b><small><?=esc_html($p['desc'])?></small><em><?=count($p['items'])?> items</em></span>
            </label>
            <?php endforeach?>
        </div>
        <?php if(vf_can('packet.edit')):?><p class="small muted">Need something different? <a href="<?=esc_url(vf_app_url('checklists'))?>">Edit checklists</a>, or add items to this vendor after inviting.</p><?php endif?>

        <h2 class="card-h"><?=vft_icon('message-square',19)?>A note from you <span class="opt">Optional</span></h2>
        <label><span class="sr">Message</span><textarea name="invite_message" rows="3" maxlength="800" data-pv="msg" placeholder="Looking forward to working together. Our first order goes out on the 12th."><?=esc_textarea(vf_old_text('invite_message'))?></textarea></label>

        <?php if(vf_can('vendor.edit')):?>
        <details class="more-opts">
            <summary>Payment settings</summary>
            <div class="two">
                <label>Payment terms<select name="pay_terms"><?php foreach(VF_TERMS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('pay_terms',vf_oset($org,'terms','net30')),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label class="check pad"><input type="checkbox" name="track1099" value="1" <?=checked(vf_old('track1099'),'1',false)?>> Track payments for a 1099</label>
            </div>
        </details>
        <?php endif?>
        <button class="btn primary lg" type="submit" <?=$full?'disabled':''?>><?=vft_icon('send',18)?>Send the invite</button>
    </form>

    <aside class="invite-preview" data-reveal style="--d:.08s" aria-label="Email preview">
        <p class="pv-label"><?=vft_icon('mail',15)?>What they'll get</p>
        <div class="mail-card fold" data-preview="<?=esc_attr(wp_json_encode($preview))?>">
            <p class="mc-meta"><b>From</b> <?=esc_html(vf_name($org))?> via Vouchfold<br><b>To</b> <span data-pv-out="email">the vendor's email</span></p>
            <p class="mc-subject">Set up <span data-pv-out="company">your company</span> as a vendor with <?=esc_html(vf_name($org))?></p>
            <p>Hi <span data-pv-out="contact">there</span>,</p>
            <p class="mc-msg" data-pv-out="msg" hidden></p>
            <p><?=esc_html(vf_name($org))?> uses a private portal to set up new vendors. It takes about ten minutes, and you can stop and come back with the same link.</p>
            <p><b>What we need:</b></p>
            <ul class="mc-items" data-pv-items></ul>
            <p data-pv-due-line>Please finish by <b data-pv-out="due"></b>.</p>
            <span class="mc-btn">Open your portal</span>
            <p class="mc-sign"><?=esc_html($me->display_name)?>, <?=esc_html(vf_name($org))?></p>
        </div>
        <ul class="ticks small">
            <li><?=vft_icon('link',15)?>A private link: no account or password for the vendor.</li>
            <li><?=vft_icon('lock',15)?>Bank details are entered in the portal, never by email.</li>
            <li><?=vft_icon('bell',15)?>You get an alert when they open it and when they're done.</li>
        </ul>
    </aside>
</div>
