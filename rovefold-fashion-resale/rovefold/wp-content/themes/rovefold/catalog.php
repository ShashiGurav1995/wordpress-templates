<?php
$page=rv_page();
$id=get_queried_object_id();
$all=rf_catalog();
if ($page==='shop'):
    $results=rv_filtered($all);
    $values=function($key) use ($all){
        $options=array_unique(array_map(fn($item)=>rf_meta($item->ID,$key),$all));
        natcasesort($options);return $options;
    }; ?>
<div class="row heading"><h1><?= rv_get('q')?'Results for “'.esc_html(rv_get('q')).'”':'Shop all' ?></h1>
<a class="more" href="<?= rv_link('compare') ?>">Compare pieces <?= rv_icon('arrow',18) ?></a></div>
<form class="filters">
<?php if (!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?= $id ?>"><?php endif; ?>
<input type="hidden" name="q" value="<?= esc_attr(rv_get('q')) ?>">
<?php rv_select('category','Category',RF_CATEGORIES,true); rv_select('fit','Department',RF_FITS,true);
rv_select('size','Size',$values('size'),true);rv_select('brand','Brand',$values('brand'),true);rv_select('condition','Condition',RF_WEAR,true); ?>
<label>Max price<input name="max" type="number" value="<?= esc_attr(rv_get('max')) ?>" min="0" placeholder="USD"></label>
<?php rv_select('sort','Sort by',['Newest','Price low to high','Price high to low']); ?>
<button class="btn">Apply</button><a class="text" href="<?= rv_link('shop') ?>">Clear</a>
</form>
<p><?= count($results) ?> <?= count($results)===1?'piece':'pieces' ?></p>
<?php rv_grid($results);
elseif ($page==='sellers'): ?><h1>Independent sellers</h1><?php rv_sellers(rf_posts('closet'));
elseif ($page==='saved'): ?><section class="saved"><h1>Saved pieces</h1><?php rv_grid($all); ?></section>
<?php elseif ($page==='closet'): ?>
<div class="profile"><?php rv_avatar($id); ?><div><h1><?= esc_html(get_the_title()) ?></h1>
<?= esc_html(rf_meta($id,'city').' · '.rf_rating($id)) ?></div></div>
<p><?= esc_html(get_post_field('post_content',$id)) ?></p>
<h2>Available pieces</h2>
<?php rv_grid(array_filter($all,fn($p)=>(int)rf_meta($p->ID,'closet')===$id)); ?>
<h2>Buyer reviews</h2><?php rv_reviews($id);
elseif ($page==='piece'):
    $store=(int)rf_meta($id,'closet'); ?>
<a href="<?= rv_link('shop') ?>" class="more"><?= rv_icon('back',17) ?> All pieces</a>
<div class="detail">
<div data-piece="<?= $id ?>" class="product-photo <?= rf_meta($id,'demo')?'sample':'' ?>"><img src="<?= esc_url(rf_photo($id)) ?>" alt="<?= esc_attr(get_the_title()) ?>">
<button class="save" aria-label="Save piece" aria-pressed="false"><?= rv_icon('heart') ?></button></div>
<div class="summary">
<div class="eyebrow"><?= esc_html(rf_meta($id,'brand')) ?></div>
<h1><?= esc_html(get_the_title()) ?></h1>
<h2>$<?= esc_html(rf_meta($id,'price')) ?></h2>
<p><?= esc_html(implode(' · ',array_map(fn($k)=>rf_meta($id,$k),['fit','size','condition']))) ?></p>
<p><?= nl2br(esc_html(get_post_field('post_content',$id))) ?></p>
<?php if (get_post_status($store)==='publish') rv_sellers([get_post($store)]); ?>
<?php if (!rf_available($id)): ?><h3><?= rf_meta((int)rf_meta($id,'hold'),'state')==='Completed'?'Sold':'Currently unavailable' ?></h3>
<?php elseif (get_current_user_id()===(int)get_post_field('post_author',$id)): ?><p>This is your listing.</p>
<?php elseif (!is_user_logged_in()): ?>
<a class="btn" href="<?= rv_link('login',['item'=>$id]) ?>">Log in to enquire or reserve <?= rv_icon('arrow') ?></a>
<p>New here? <a class="text" href="<?= rv_link('join',['item'=>$id]) ?>">Create an account</a></p>
<?php else: ?>
<?php rv_form('reserve',$id); ?>
<label>Note to seller (optional)<textarea name="message" maxlength="1500" placeholder="Ask about fit, pickup or delivery"></textarea></label>
<div class="actions"><button class="btn">Request reservation</button><button class="btn light" type="button" data-ask>Ask a question</button></div>
</form>
<?php rv_form('ask',$id); ?><input type="hidden" name="message"></form>
<?php endif; ?>
<p class="muted">No charge today. Arrange payment and delivery directly once the seller accepts. <a class="text" href="<?= rv_link('booking') ?>">How it works</a></p>
<a class="more" href="<?= rv_link('compare',['first'=>$id]) ?>">Compare pieces <?= rv_icon('arrow',17) ?></a>
</div></div>
<?php elseif ($page==='compare'): ?>
<h1>Compare resale pieces</h1><p>Check prices, sizing, condition and seller ratings side by side.</p>
<form class="actions">
<?php if (!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?= $id ?>"><?php endif;
$chosen=[]; foreach(['first','second'] as $i=>$key):
    $fallback=$all[$i]->ID ?? 0;
    if ($i && in_array($fallback,$chosen,true)) $fallback=$all[0]->ID ?? 0;
    $selected=absint(rv_get($key)) ?: $fallback; ?>
<label><?= ucfirst($key) ?> piece<select name="<?= $key ?>">
<?php foreach($all as $p): if ($p->ID===$selected) $chosen[]=$p->ID; ?>
<option value="<?= $p->ID ?>" <?= selected($p->ID,$selected,false) ?>><?= esc_html($p->post_title) ?></option>
<?php endforeach; ?></select></label><?php endforeach; ?>
<button class="btn">Compare</button></form>
<div class="comparison"><?php foreach($chosen as $pid): ?>
<a class="panel" href="<?= esc_url(get_permalink($pid)) ?>"><img src="<?= esc_url(rf_photo($pid)) ?>" alt="">
<h3><?= esc_html(get_the_title($pid)) ?></h3>
<?php foreach(['price','size','condition','brand'] as $k): ?><p><?= ucfirst($k).' · '.($k==='price'?'$':'').esc_html(rf_meta($pid,$k)) ?></p><?php endforeach; ?>
<p><?= esc_html(get_the_title(rf_meta($pid,'closet')).' · '.rf_rating(rf_meta($pid,'closet'))) ?></p></a>
<?php endforeach; ?></div>
<?php endif; ?>
