<?php
defined('ABSPATH') || exit;
function rv_grid($items) { ?>
<div class="grid">
<?php foreach ($items as $item): $id=$item->ID; ?>
<article class="piece" data-piece="<?= $id ?>">
<a href="<?= esc_url(get_permalink($id)) ?>">
<div class="product-photo <?= rf_meta($id,'demo')?'sample':'' ?>"><img src="<?= esc_url(rf_photo($id)) ?>" alt="<?= esc_attr($item->post_title) ?>" loading="lazy"></div>
<div class="row info"><b><?= esc_html(rf_meta($id,'brand')) ?></b><strong>$<?= esc_html(rf_meta($id,'price')) ?></strong></div>
<div><?= esc_html($item->post_title) ?></div>
<small><?= esc_html(rf_meta($id,'size').' · '.rf_meta($id,'condition')) ?></small>
</a>
<button class="save" aria-label="Save <?= esc_attr($item->post_title) ?>" aria-pressed="false"><?= rv_icon('heart',19) ?></button>
</article>
<?php endforeach; ?>
</div>
<?php if (!$items || rv_page()==='saved'): ?>
<div class="empty" <?= $items?'hidden':'' ?>><h2><?= rv_page()==='saved'?'No saved pieces yet':'No matching pieces' ?></h2>
<p><?= rv_page()==='saved'?'Select the heart on a piece to save it on this device.':'Try a different category or remove some filters.' ?></p>
<a class="btn" href="<?= rv_link('shop') ?>">Shop all</a></div>
<?php endif; }
function rv_avatar($id) {
    if (rf_photo($id)) echo '<img class="avatar" src="'.esc_url(rf_photo($id)).'" alt="">';
    else echo '<span class="avatar">'.rv_icon('user',26).'</span>';
}
function rv_sellers($sellers) { ?>
<div class="sellers">
<?php foreach ($sellers as $s): ?>
<a class="seller" href="<?= esc_url(get_permalink($s)) ?>"><?php rv_avatar($s->ID); ?>
<div><b><?= esc_html($s->post_title) ?></b><small><?= esc_html(rf_meta($s->ID,'city')) ?></small><small><?= esc_html(rf_rating($s->ID)) ?></small></div>
<?= rv_icon('up',18) ?></a>
<?php endforeach; ?>
</div>
<?php if (!$sellers) echo '<p>No approved sellers yet.</p>';
}
function rv_reviews($id=0) {
    $reviews=rf_reviews($id);
    if (!$reviews) echo '<p>Reviews will appear here after a completed sale and moderator approval.</p>';
    foreach($reviews as $review): $store=rf_meta($review->ID,'closet');
        if (get_post_status($store)!=='publish') continue; ?>
    <article class="panel"><b><?= str_repeat('★',(int)rf_meta($review->ID,'stars')) ?> · <a href="<?= esc_url(get_permalink($store)) ?>"><?= esc_html(get_the_title($store)) ?></a></b>
    <p><?= esc_html($review->post_content) ?></p><small>Verified purchase · <?= esc_html($review->post_title) ?></small></article>
<?php endforeach; }
function rv_filtered($items) {
    $items=array_filter($items,function($p){
        $id=$p->ID;
        foreach(['category','condition','brand','size','fit'] as $key){
            if (rv_get($key) && rf_meta($id,$key)!==rv_get($key) && !($key==='fit' && rf_meta($id,'fit')==='Unisex')) return false;
        }
        if (rv_get('max')!=='' && (int)rf_meta($id,'price')>(int)rv_get('max')) return false;
        $haystack=implode(' ',[$p->post_title,$p->post_content,rf_meta($id,'brand'),rf_meta($id,'category'),get_the_title(rf_meta($id,'closet'))]);
        foreach(explode(' ',rv_get('q')) as $word) if (stripos($haystack,$word)===false) return false;
        return true;
    });
    if (in_array(rv_get('sort'),['Price low to high','Price high to low'])) {
        $dir=rv_get('sort')==='Price low to high'?1:-1;
        usort($items,fn($a,$b)=>$dir*(rf_meta($a->ID,'price')<=>rf_meta($b->ID,'price')));
    }
    return $items;
}
