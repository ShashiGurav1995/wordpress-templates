<?php
$link=tl_url('book/'.$ws->post_name);
$my_review=get_posts(['post_type'=>'tl_review','post_status'=>['publish','pending'],'numberposts'=>1,'meta_key'=>'_tl_ws','meta_value'=>$ws->ID]);
?>
<section class="card link-card-big">
    <div><p class="muted small">Your booking page</p><p class="booking-url"><?=tt_icon('link',17)?><span><?=esc_html($link)?></span></p></div>
    <div class="link-acts"><button type="button" class="btn btn-outline btn-sm" data-copy="<?=esc_attr($link)?>"><?=tt_icon('copy',16)?><span>Copy link</span></button><a class="btn btn-ghost btn-sm" href="<?=esc_url($link)?>" target="_blank" rel="noopener"><?=tt_icon('external-link',16)?><span>Open</span></a></div>
    <details class="embed"><summary>Add a "Book online" button to your website</summary><pre><code><?=esc_html('<a href="'.$link.'" style="display:inline-block;padding:12px 20px;border-radius:999px;background:#0B5C55;color:#fff;font-weight:600;text-decoration:none">Book online</a>')?></code></pre></details>
</section>

<form class="card form" method="post">
    <?php tt_nonce('settings_save')?>
    <h2>Clinic</h2>
    <div class="grid2">
        <label class="field"><span>Clinic name</span><input name="clinic_title" required value="<?=tt_old('clinic_title',$ws->post_title)?>"></label>
        <label class="field"><span>Booking link <small>letters, numbers and dashes</small></span><input name="booking_slug" required pattern="[a-z0-9\-]{3,}" value="<?=tt_old('booking_slug',$ws->post_name)?>"></label>
        <label class="field"><span>Phone</span><input name="phone" value="<?=tt_old('phone',tl_meta($ws,'phone'))?>"></label>
        <label class="field"><span>Address</span><input name="address" value="<?=tt_old('address',tl_meta($ws,'address'))?>"></label>
        <label class="field"><span>Timezone</span><select name="tz"><?php foreach(timezone_identifiers_list() as $z):?><option value="<?=esc_attr($z)?>" <?php selected(tl_meta($ws,'tz'),$z)?>><?=esc_html(str_replace('_',' ',$z))?></option><?php endforeach?></select></label>
    </div>
    <h2>Booking rules</h2>
    <div class="grid2">
        <label class="field"><span>Minimum notice</span><select name="lead"><?php foreach([0=>'None',60=>'1 hour',120=>'2 hours',240=>'4 hours',720=>'12 hours',1440=>'1 day',2880=>'2 days'] as $v=>$l):?><option value="<?=$v?>" <?php selected((int)tl_meta($ws,'lead',120),$v)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
        <label class="field"><span>Patients can book up to</span><select name="horizon"><?php foreach([7,14,30,60,90] as $v):?><option value="<?=$v?>" <?php selected((int)tl_meta($ws,'horizon',30),$v)?>><?=$v?> days ahead</option><?php endforeach?></select></label>
        <label class="field"><span>Buffer after appointments</span><select name="buffer"><?php foreach([0,15,30] as $v):?><option value="<?=$v?>" <?php selected((int)tl_meta($ws,'buffer',0),$v)?>><?=$v?$v.' minutes':'None'?></option><?php endforeach?></select></label>
        <label class="field"><span>Patients can cancel online</span><select name="cutoff"><?php foreach([0=>'Any time before',2=>'Up to 2 hours before',12=>'Up to 12 hours before',24=>'Up to 24 hours before',48=>'Up to 48 hours before',72=>'Up to 72 hours before'] as $v=>$l):?><option value="<?=$v?>" <?php selected((int)tl_meta($ws,'cutoff',24),$v)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    </div>
    <label class="switch"><input type="checkbox" name="booking_on" value="1" <?php checked(tl_meta($ws,'booking_on','1'),'1')?>><i></i><span>Online booking is open</span></label>
    <label class="switch<?=$plan['approval']?'':' is-locked'?>"><input type="checkbox" name="approval" value="1" <?php checked(tl_meta($ws,'approval'),'1')?> <?=$plan['approval']?'':'disabled'?>><i></i><span>Online bookings arrive as requests to approve<?=$plan['approval']?'':' <small>(Clinic and Group plans)</small>'?></span></label>
    <h2>Opening hours</h2>
    <?php tt_hours_editor(tl_clinic_hours($ws))?>
    <div class="form-foot"><button class="btn btn-primary"><span>Save settings</span></button></div>
</form>

<?php if(in_array($role,['owner','admin'],true)):?>
<section class="card">
    <h2>Rate Tendlark</h2>
    <?php if($my_review):?><p class="muted">Thanks for your review<?=$my_review[0]->post_status==='pending'?'. It will appear once our team has checked it':''?>.</p>
    <?php else:?>
    <form method="post" class="form">
        <?php tt_nonce('review')?>
        <fieldset class="rate"><legend>Your rating</legend><div class="rate-stars"><?php for($i=5;$i>=1;$i--):?><input type="radio" id="star<?=$i?>" name="stars" value="<?=$i?>" required><label for="star<?=$i?>" title="<?=$i?> stars"><?=tt_icon('star',26)?><span class="sr"><?=$i?> stars</span></label><?php endfor?></div></fieldset>
        <label class="field"><span>Your review <small>shown with your name, role and clinic</small></span><textarea name="quote" rows="3" minlength="30" maxlength="600" required></textarea></label>
        <label class="field"><span>Your role</span><input name="reviewer_role" value="<?=esc_attr(tl_umeta($uid,'title')?:TL_ROLES[$role])?>"></label>
        <div class="form-foot"><button class="btn btn-outline"><span>Send review</span></button></div>
    </form>
    <?php endif?>
</section>
<?php endif;
