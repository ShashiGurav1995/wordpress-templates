<?php
$sid=(int)tl_query('sid');
$s=$sid?get_post($sid):null;
if($s&&($s->post_type!=='tl_service'||!tl_in_ws($s,$ws)||$s->post_status!=='publish'))$s=null;
$editing=$s||tl_query('new')==='1'||($GLOBALS['tl_failed']??'')==='service_save';
?>
<?php if($editing): $chosen=$s?array_map('intval',(array)tl_meta($s,'staff',[])):[];?>
<a class="text-link back" href="<?=esc_url(tl_app_url('services'))?>"><?=tt_icon('chevron-left',16)?>All services</a>
<form class="card form narrow-card" method="post">
    <?php tt_nonce('service_save')?><input type="hidden" name="sid" value="<?=(int)($s->ID??0)?>">
    <h2><?=$s?'Edit '.esc_html($s->post_title):'New service'?></h2>
    <label class="field"><span>Name</span><input name="svc_title" required value="<?=tt_old('svc_title',$s->post_title??'')?>"></label>
    <label class="field"><span>Description <small>shown on your booking page</small></span><textarea name="svc_desc" rows="2"><?=esc_textarea($s->post_content??'')?></textarea></label>
    <div class="grid2">
        <label class="field"><span>Length</span><select name="svc_duration"><?php foreach(TL_DURATIONS as $d):?><option value="<?=$d?>" <?php selected((int)($s?tl_meta($s,'duration'):30),$d)?>><?=esc_html(tl_duration_label($d))?></option><?php endforeach?></select></label>
        <label class="field"><span>Price (USD)</span><input type="number" name="svc_price" min="0" max="10000" step="0.01" value="<?=esc_attr($s?tl_meta($s,'price',0):'0')?>"></label>
    </div>
    <fieldset class="field"><legend>Colour</legend><div class="swatches"><?php foreach(TL_COLORS as $c):?><label class="swatch" style="--c:<?=$c?>"><input type="radio" name="svc_color" value="<?=$c?>" <?php checked($s?tl_meta($s,'color'):TL_COLORS[0],$c)?>><span class="sr"><?=$c?></span></label><?php endforeach?></div></fieldset>
    <fieldset class="field"><legend>Who offers it <small>leave everyone ticked to include new team members too</small></legend>
        <div class="people-picks"><?php foreach($bookables as $u):?><label class="pick"><input type="checkbox" name="svc_staff[]" value="<?=(int)$u->ID?>" <?php checked(!$chosen||in_array($u->ID,$chosen,true))?>><?=tt_avatar($u->ID,24)?><span><?=esc_html($u->display_name)?></span></label><?php endforeach?></div>
    </fieldset>
    <label class="switch"><input type="checkbox" name="svc_online" value="1" <?php checked(!$s||tl_meta($s,'online','1')==='1')?>><i></i><span>Patients can book this online</span></label>
    <div class="form-foot"><button class="btn btn-primary"><span>Save service</span></button></div>
</form>
<?php if($s):?>
<form method="post" class="danger-zone" data-confirm="Remove <?=esc_attr($s->post_title)?>? Past appointments keep its name.">
    <?php tt_nonce('service_delete')?><input type="hidden" name="sid" value="<?=(int)$s->ID?>">
    <button class="btn btn-ghost danger btn-sm"><?=tt_icon('trash-2',15)?><span>Remove service</span></button>
</form>
<?php endif?>
<?php else:?>
<div class="list-head"><p class="muted">Services are what patients book. Each has a length, a price, a colour and the people who deliver it.</p><a class="btn btn-primary btn-sm" href="<?=esc_url(tl_app_url('services',['new'=>1]))?>"><?=tt_icon('plus',16)?><span>Add service</span></a></div>
<div class="svc-cards">
<?php foreach($services as $i=>$sv): $staff=tl_service_staff($sv,$ws); $on=tl_meta($sv,'online','1')==='1';?>
    <a class="card svc-card" href="<?=esc_url(tl_app_url('services',['sid'=>$sv->ID]))?>" style="--c:<?=esc_attr(tl_meta($sv,'color','#13A08A'))?>;--i:<?=$i?>">
        <i class="svc-bar"></i>
        <h2 class="h4"><?=esc_html($sv->post_title)?></h2>
        <p class="svc-meta"><span><?=tt_icon('clock',15)?><?=esc_html(tl_duration_label((int)tl_meta($sv,'duration')))?></span><span><?=tt_icon('wallet',15)?><?=esc_html(tl_money(tl_meta($sv,'price')))?></span></p>
        <p class="faces"><?php foreach(array_slice($staff,0,5) as $u)echo tt_avatar($u->ID,26)?><?php if(!$staff):?><span class="muted small">Nobody offers this yet</span><?php endif?></p>
        <span class="pill <?=$on?'p-new':'p-off'?>"><?=$on?'Online booking on':'Staff only'?></span>
    </a>
<?php endforeach?>
<?php if(!$services):?><div class="empty-state"><span class="es-ic"><?=tt_icon('clipboard-list',28)?></span><h2>No services yet</h2><p>Add the appointments patients can book.</p></div><?php endif?>
</div>
<?php endif;
