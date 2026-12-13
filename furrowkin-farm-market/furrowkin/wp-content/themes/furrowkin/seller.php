<?php defined('ABSPATH') || exit;
$offers=fk_posts('produce',['post_parent'=>$farm->ID,'post_status'=>['publish','pending','draft'],'order'=>'DESC']);
$edit=absint(fk_value('edit'));
$editing=$edit && in_array($edit,wp_list_pluck($offers,'ID'),true) ? get_post($edit):null;
?>
<div class="row"><h2><?=esc_html($farm->post_title)?></h2><b><?=esc_html(ucfirst($farm->post_status))?></b></div>
<p>Changes to your farm or listings go through review before appearing in the market.</p>
<details <?=$farm->post_status==='draft' || fk_input('intent')==='profile'?'open':''?>>
    <summary>Farm profile</summary>
    <form method="post" class="stack" enctype="multipart/form-data">
        <?php fk_form('profile'); ?>
        <label>Farm name<input name="farm" required value="<?=esc_attr($farm->post_title)?>"></label>
        <label>About the farm<textarea name="description" required><?=esc_textarea($farm->post_content)?></textarea></label>
        <label>Pickup town<select name="town"><?php fk_options(array_slice(FK_TOWNS,1),fk_meta($farm,'town')); ?></select></label>
        <fieldset><legend>Pickup days</legend><div class="choices">
        <?php foreach(FK_DAYS as $day): ?>
            <label class="check"><input type="checkbox" name="days[]" value="<?=$day?>" <?php checked(in_array($day,(array)fk_meta($farm,'days'),true)); ?>><?=$day?></label>
        <?php endforeach; ?>
        </div></fieldset>
        <label>Public pickup spot and hours<input name="pickup" required value="<?=esc_attr(fk_meta($farm,'pickup'))?>"></label>
        <label>Farm image (optional, under 4 MB)<input name="photo" type="file" accept="image/png,image/jpeg,image/webp"></label>
        <button class="btn">Submit farm for review</button>
    </form>
</details>
<h2>My listings</h2>
<?php foreach($offers as $item): ?>
    <div class="row review">
        <span><?=esc_html($item->post_title)?> · <?=fk_total($item)?> · <?=esc_html(ucfirst($item->post_status))?></span>
        <form class="choices" method="post">
            <?php fk_form('hide',['id'=>$item->ID]); fk_link('account','Edit','textlink',['edit'=>$item->ID]); ?>
            <?php if($item->post_status!=='draft'): ?><button class="textlink">Hide</button><?php endif; ?>
        </form>
    </div>
<?php endforeach; ?>
<details <?=$editing || fk_input('intent')==='offer'?'open':''?>>
    <summary><?=$editing?'Edit listing':'Add listing'?></summary>
    <form method="post" class="stack" enctype="multipart/form-data">
        <?php fk_form('offer',['id'=>$editing?->ID?:0]); ?>
        <label>Product name<input required name="title" value="<?=esc_attr($editing?->post_title??'')?>"></label>
        <label>Description<textarea required name="description"><?=esc_textarea($editing?->post_content??'')?></textarea></label>
        <label>Category<select name="category"><?php fk_options(array_slice(FK_CATEGORIES,1),$editing?fk_meta($editing,'category'):''); ?></select></label>
        <label>Price in dollars<input required name="price" type="number" min=".01" max="99999.99" step=".01" value="<?=$editing?(int)fk_meta($editing,'cents')/100:''?>"></label>
        <label>Unit<select name="unit"><?php fk_options(FK_UNITS,$editing?fk_meta($editing,'unit'):''); ?></select></label>
        <label>Product photo (under 4 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$editing?'':'required'?>></label>
        <button class="btn">Submit listing for review</button>
    </form>
</details>
