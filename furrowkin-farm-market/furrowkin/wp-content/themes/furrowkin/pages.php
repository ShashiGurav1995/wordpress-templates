<?php defined('ABSPATH') || exit; ?>
<div class="wrap section">
<?php if(is_singular('fk_produce')):
    $p=get_queried_object();
    $id=$p->ID;
    $f=get_post($p->post_parent);
    $unit=fk_meta($p,'unit');
    $owner=(int)$f->post_author===get_current_user_id();
    fk_link('','← Marketplace','back');
?>
<div class="detail">
    <div>
        <img class="cover" src="<?=esc_url(fk_image($p))?>" alt="<?=esc_attr($p->post_title)?>">
        <div class="row"><h2><a href="<?=esc_url(get_permalink($f))?>"><?=esc_html($f->post_title)?> <?=fk_icon('arrow')?></a></h2><?php fk_stars($f->ID); ?></div>
        <p><?=esc_html($f->post_content)?></p>
        <?php fk_review_rows(fk_reviews($f->ID)); ?>
    </div>
    <div class="panel stack">
        <div class="row"><span class="sub"><?=esc_html(fk_meta($p,'category'))?></span><button class="save" data-item="<?=$id?>" aria-pressed="false" aria-label="Save item"><?=fk_icon('heart')?></button></div>
        <h1><?=esc_html($p->post_title)?></h1>
        <div class="price"><strong><?=fk_total($p)?></strong> / <?=esc_html($unit)?></div>
        <p><?=esc_html($p->post_content)?></p>
        <div><b><?=fk_icon('pin',17)?> <?=esc_html(fk_meta($f,'town'))?>, NY</b><br><?=esc_html(fk_meta($f,'pickup'))?></div>
        <?php if(fk_meta($p,'demo')) echo '<small>Sample listing · For practice pickups only</small>'; ?>
        <?php if($owner): fk_link('account','Manage listings','btn');
        else: ?>
        <form method="post" class="stack" data-booking="<?=$id?>">
            <?php fk_form('book',['item'=>$id]); ?>
            <label>Pickup date<select name="date" required><?php foreach(fk_dates($f) as $date=>$label) echo '<option value="'.$date.'">'.$label.'</option>'; ?></select></label>
            <div class="row"><label>Quantity (<?=esc_html($unit)?>)<input name="quantity" type="number" value="1" min="1" max="99" data-cents="<?=(int)fk_meta($p,'cents')?>" required></label><strong id="total"><?=fk_total($p)?></strong></div>
            <?php if($member): ?>
            <label>Note to farm (optional)<input name="message"></label>
            <button class="btn">Request pickup</button>
            <?php else: fk_link('login','Log in to request pickup','btn',['return'=>$id]); fk_link('join','Create an account','textlink',['return'=>$id]); endif; ?>
            <small>The farm confirms availability. Pay at pickup.</small>
        </form>
        <?php if($member): ?>
        <details><summary>Message the farm</summary><form method="post" class="stack">
            <?php fk_form('ask',['item'=>$id]); ?>
            <label>Your question<textarea name="message" required></textarea></label><button class="btn">Send enquiry</button>
        </form></details>
        <?php else: fk_link('login','Log in to message the farm','textlink',['return'=>$id]); endif; endif; ?>
    </div>
</div>
<?php elseif(is_singular('fk_farm')): $f=get_queried_object(); ?>
<?php fk_link('farms','← All farms','back'); ?>
<div class="detail farm">
    <img class="cover" src="<?=esc_url(fk_image($f))?>" alt="">
    <div class="stack">
        <div class="row"><span><?=esc_html(fk_meta($f,'town'))?>, NY</span><?php fk_stars($f->ID); ?></div>
        <h1><?=esc_html($f->post_title)?></h1>
        <p><?=esc_html($f->post_content)?></p>
        <b>Pickup at <?=esc_html(fk_meta($f,'pickup'))?></b>
        <span><?=esc_html(implode(' · ',(array)fk_meta($f,'days')))?></span>
        <?php if(fk_meta($f,'demo')) echo '<small>Sample farm</small>'; ?>
    </div>
</div>
<h2>From this farm</h2>
<?php fk_cards(fk_catalog($f->ID)); ?>
<h2>Buyer reviews</h2>
<?php fk_review_rows(fk_reviews($f->ID)); ?>
<?php elseif(is_page('farms')): ?>
<h1>Our farms</h1>
<p>Meet the growers and producers of the Hudson Valley.</p>
<div class="farmgrid">
<?php foreach(fk_posts('farm') as $farm): ?>
    <a href="<?=esc_url(get_permalink($farm))?>">
        <img class="cover" src="<?=esc_url(fk_image($farm))?>" alt="">
        <div class="row"><h2><?=esc_html($farm->post_title)?></h2><?php fk_stars($farm->ID); ?></div>
        <?=esc_html(fk_meta($farm,'town'))?> · <?=count(fk_catalog($farm->ID))?> items
    </a>
<?php endforeach; ?>
</div>
<?php elseif(is_page('saved')): ?>
<h1>Saved items</h1>
<div id="saved-items" <?=$member?'data-member':''?>>
<?php fk_cards($member?array_filter(fk_catalog(),fn($p)=>in_array($p->ID,fk_saved(),true)):fk_catalog()); ?>
</div>
<p class="empty" id="no-saved" hidden>Tap the heart on a listing to save it here. <?php fk_link('','Browse the market','textlink'); ?></p>
<?php elseif(is_page('produce-prices')): ?>
<h1>Hudson Valley produce prices</h1>
<p>Compare prices per unit. Choose a product to request a pickup.</p>
<div class="table"><table>
<thead><tr><th>Item</th><th>Farm</th><th>Town</th><th>Price</th><th>Unit</th></tr></thead>
<tbody>
<?php $prices=fk_catalog(); usort($prices,fn($a,$b)=>strcasecmp($a->post_title,$b->post_title)); foreach($prices as $p): ?>
<tr><td><a class="textlink" href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(get_the_title($p->post_parent))?></td><td><?=esc_html(fk_meta($p->post_parent,'town'))?></td><td><?=fk_total($p)?></td><td><?=esc_html(fk_meta($p,'unit'))?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php elseif(is_page('farm-reviews')): ?>
<div class="narrow"><h1>Hudson Valley farm reviews</h1>
<?php foreach(fk_posts('farm') as $farm) fk_review_rows(fk_reviews($farm->ID)); ?></div>
<?php elseif(is_page('how-it-works')): ?>
<div class="narrow">
    <h1>How farm pickup works</h1>
    <img class="cover" src="<?=esc_url(fk_asset('farm0.webp'))?>" alt="Hudson Valley farm">
    <h2>1. Find a farm</h2>
    <p>Choose a pickup town and browse the market. Check the price per unit and read farm reviews before you order.</p>
    <?php fk_link('produce-prices','Compare prices','textlink'); ?> · <?php fk_link('farm-reviews','Read reviews','textlink'); ?>
    <h2>2. Request a pickup</h2>
    <p>Log in, choose a date and quantity on a listing and submit your request. Each farm confirms its own orders. Follow the conversation in My account to check availability, ask questions or cancel before collection.</p>
    <h2>3. Collect and pay</h2>
    <p>Wait for confirmation, then meet the seller at the agreed pickup spot. Pay the farm directly. Once the seller marks your pickup collected, you can leave a review.</p>
    <?php fk_link('','Browse the market','btn'); ?>
    <h2>Have produce to sell?</h2>
    <p>Set up your farm profile, tell shoppers when they can visit and add a photo and price for each item. An administrator reviews farms and listings before they go live.</p>
    <?php fk_link($member?'account':'join','Sell on Furrowkin','textlink',['as'=>'seller']); ?>
</div>
<?php elseif(is_404()): ?>
<h1>This page is unavailable</h1><?php fk_link('','Back to the market','btn'); ?>
<?php else: while(have_posts()): the_post(); the_title('<h1>','</h1>'); the_content(); endwhile; endif; ?>
</div>
