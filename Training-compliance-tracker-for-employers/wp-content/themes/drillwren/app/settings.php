<?php defined('ABSPATH') || exit;
$can=dw_can('settings.edit');
$custom=dw_limit($org,'custom');
$sites=dw_sites($org);$positions=dw_positions($org);
if(dw_error('settings_save')){
    $sites=array_map('sanitize_text_field',wp_unslash((array)($_POST['site_name']??$sites)));
    $positions=array_map('sanitize_text_field',wp_unslash((array)($_POST['pos_name']??$positions)));
    $sites_was=array_map('sanitize_text_field',wp_unslash((array)($_POST['site_name_was']??[])));
    $pos_was=array_map('sanitize_text_field',wp_unslash((array)($_POST['pos_name_was']??[])));
}else{$sites_was=$sites;$pos_was=$positions;}
$count=function($key,$name)use($org){return count(array_filter(dw_people($org),fn($p)=>dw_meta($p,$key)===$name));};
$color=(string)dw_oset($org,'color',DW_COLORS[0]);
?>
<header class="app-head">
    <div><h1 class="h-app">Settings</h1><p class="muted"><?=$can?'Your workspace, its sites and positions, and your own profile.':'Your profile.'?></p></div>
</header>

<?php if($can):?>
<form method="post" class="stack" id="workspace">
    <?php dwt_nonce('settings_save')?><?php dwt_error('settings_save')?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('building-2',20)?>Workspace</h2>
        <div class="form grid-form">
            <label>Company name<input name="org_name" required value="<?=esc_attr(dw_old('org_name',dw_name($org)))?>"></label>
            <label><span>Address <small>Shown on the audit report</small></span><textarea name="address" rows="2"><?=esc_textarea(dw_old_text('address',(string)dw_meta($org,'address')))?></textarea></label>
        </div>
    </section>

    <div class="cols-2">
    <?php foreach([['site_name','Sites','map-pin',$sites,$sites_was,'site',dw_limit($org,'sites')],['pos_name','Positions','briefcase',$positions,$pos_was,'position',40]] as [$field,$label,$ic,$list,$was,$key,$max]):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon($ic,20)?><?=esc_html($label)?></h2>
        <p class="muted"><?=$key==='site'?'Where people work.':'Courses are assigned by position.'?> Renaming one updates everyone on it.<?=$max?' Up to '.$max.' on your plan.':''?></p>
        <ul class="name-list" data-name-list data-max="<?=(int)$max?>">
        <?php foreach($list as $i=>$n):$c=$count($key,$was[$i]??$n);?>
            <li><input name="<?=$field?>[]" value="<?=esc_attr($n)?>" maxlength="40" aria-label="<?=esc_attr(rtrim($label,'s'))?> name"><input type="hidden" name="<?=$field?>_was[]" value="<?=esc_attr($was[$i]??'')?>"><small><?=$c?> <?=$c===1?'person':'people'?></small><button class="icon-btn" type="button" data-name-remove <?=$c?'disabled title="Move people off it first"':'title="Remove"'?>><?=dwt_icon('x',15,'Remove')?></button></li>
        <?php endforeach?>
        </ul>
        <template data-name-tpl><li><input name="<?=$field?>[]" maxlength="40" aria-label="New <?=esc_attr(strtolower(rtrim($label,'s')))?>"><input type="hidden" name="<?=$field?>_was[]" value=""><small>New</small><button class="icon-btn" type="button" data-name-remove title="Remove"><?=dwt_icon('x',15,'Remove')?></button></li></template>
        <button class="linkish" type="button" data-name-add><?=dwt_icon('plus',15)?>Add <?=esc_html(strtolower(rtrim($label,'s')))?></button>
    </section>
    <?php endforeach?>
    </div>

    <section class="card <?=$custom?'':'locked'?>">
        <h2 class="h-card"><?=dwt_icon('sliders-horizontal',20)?>Alerts and branding <?=$custom?'':'<span class="chip plain sm">Business</span>'?></h2>
        <div class="form grid-form">
            <label><span>Warn before expiry <small>Days, 7 to 120</small></span><input type="number" name="warn_days" min="7" max="120" value="<?=esc_attr(dw_old('warn_days',(string)dw_warn_days($org)))?>" <?=$custom?'':'disabled'?>></label>
            <fieldset class="swatches"><legend>Workspace color</legend>
                <?php foreach(DW_COLORS as $col):?><label class="swatch" style="--c:<?=esc_attr($col)?>"><input type="radio" name="color" value="<?=esc_attr($col)?>" <?=checked($color,$col,false)?> <?=$custom?'':'disabled'?> data-swatch><span class="sr"><?=esc_html($col)?></span></label><?php endforeach?>
            </fieldset>
        </div>
        <?php if(!$custom):?><p class="muted">Everyone gets warnings <?=DW_WARN_DAYS?> days ahead. Business lets you choose, and brands the audit report and passports with your color.</p><?php endif?>
    </section>
    <p><button class="btn primary" type="submit">Save workspace settings</button></p>
</form>
<?php endif?>

<section class="card" id="profile">
    <h2 class="h-card"><?=dwt_icon('user-round',20)?>Your profile</h2>
    <form method="post" class="form grid-form">
        <?php dwt_nonce('profile_save')?><?php dwt_error('profile_save')?>
        <label>Your name<input name="display_name" required value="<?=esc_attr(dw_old('display_name',$user->display_name))?>"></label>
        <label>Email<input type="email" value="<?=esc_attr($user->user_email)?>" disabled></label>
        <label class="check span2"><input type="checkbox" name="mute" value="1" <?=checked((bool)get_user_meta($uid,'dw_mute',true),true,false)?>>Don't email me. I'll check alerts in the app.</label>
        <p class="span2"><button class="btn ghost" type="submit">Save profile</button> <span class="muted">Role: <?=esc_html(DW_ROLES[dw_role()][0])?></span></p>
    </form>
</section>
