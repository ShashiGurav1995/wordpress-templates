<?php
defined('ABSPATH') || exit;
function bow_reviews($shop=0){
    $reviews=bf_reviews($shop);
    if(!$reviews) echo '<p>No reviews yet.</p>';
    echo '<div class="tiles">';
    foreach($reviews as $r):
        $id=(int)bf_meta($r->ID,'shop'); ?>
        <article class="panel">
        <div class="row"><a class="under" href="<?=esc_url(get_permalink($id))?>"><?=esc_html(get_the_title($id))?></a><span class="rating"><?=bow_icon('star',18)?><?=(int)bf_meta($r->ID,'stars')?> / 5</span></div>
        <p><?=esc_html($r->post_content)?></p>
        <small><?=esc_html($r->post_title)?><?=bf_meta($r->ID,'demo')?' · Sample review':''?></small>
        </article>
    <?php endforeach; echo '</div>';
}
function bow_location($id){
    echo '<span class="view">'.bow_icon('pin',17).esc_html(bf_meta($id,'location')).'</span>';
}
if(is_singular('bf_gift')):
    $p=get_queried_object();
    $id=$p->ID;
    $shop=(int)bf_meta($id,'shop');
    $price=bf_meta($id,'price');
    $minimum=(int)bf_meta($id,'minimum');
    $days=(int)bf_meta($id,'days'); ?>
    <p class="crumb"><a href="<?=bow_link('gifts')?>">All gifts</a> / <a href="<?=bow_link('gifts',['kind'=>bf_meta($id,'category')])?>"><?=esc_html(BF_CATS[bf_meta($id,'category')]??'Gift')?></a></p>
    <div class="detail">
        <div class="photo"><img src="<?=esc_url(bf_photo($id))?>" alt="<?=esc_attr($p->post_title)?>"><button class="save" data-save="<?=$id?>" aria-pressed="false" aria-label="Save gift"><?=bow_icon('heart',20)?></button></div>
        <div class="stack">
        <h1><?=esc_html($p->post_title)?></h1>
        <div class="row"><a class="under" href="<?=esc_url(get_permalink($shop))?>"><?=esc_html(get_the_title($shop))?></a><a href="#reviews"><?=bow_rating($shop)?></a></div>
        <h3>From <?=bf_price($price)?> per gift</h3>
        <p><?=esc_html($p->post_content)?></p>
        <dl><dt>Minimum order</dt><dd><?=$minimum?> gifts</dd><dt>Lead time</dt><dd><?=$days?> days</dd><dt>Personalization</dt><dd><?=esc_html(bf_meta($id,'branding'))?></dd></dl>
        <section class="panel stack" id="enquire">
        <?php if(bf_seller()): ?><p>Switch to a buyer account to request a quote.</p>
        <?php elseif(!is_user_logged_in()): ?>
            <a class="btn" href="<?=bow_link('login',['gift'=>$id])?>">Request a quote <?=bow_icon('arrow',18)?></a>
            <small>Log in or <a class="under" href="<?=bow_link('join',['gift'=>$id])?>">create a buyer account</a> to message this supplier and book.</small>
        <?php else: ?>
            <h3>Request a quote</h3>
            <?php bow_form('enquire',['gift'=>$id]); ?>
            <div class="pair"><label>Quantity<input name="quantity" type="number" min="<?=$minimum?>" max="100000" value="<?=$minimum?>" data-price="<?=esc_attr($price)?>" required></label>
            <label>Delivery by<input name="date" type="date" required min="<?=esc_attr(current_datetime()->modify("+$days days")->format('Y-m-d'))?>"></label></div>
            <label>Message<textarea name="body" placeholder="Delivery city, logo, colors and other details" required></textarea></label>
            <p>Estimated subtotal <strong id="estimate"><?=bf_price($price*$minimum)?></strong></p>
            <small>Confirm customization, tax and shipping with the supplier before accepting the final quote.</small>
            <button class="btn">Send enquiry</button></form>
        <?php endif; ?>
        <?php if(bf_meta($id,'sample')): ?><small>Demo listing · This sample supplier cannot reply.</small><?php endif; ?>
        </section>
        </div>
    </div>
    <h2 class="sectiontitle" id="reviews">Supplier reviews</h2><?php bow_reviews($shop); ?>
    <h2 class="sectiontitle">More gifts</h2><?php bow_grid(array_slice(array_filter(bf_gifts(),fn($g)=>$g->ID!==$id),0,4));
elseif(is_singular('bf_supplier')):
    $p=get_queried_object(); $id=$p->ID; ?>
    <div class="band stack"><div class="row"><h1><?=esc_html($p->post_title)?></h1><?=bow_rating($id)?></div>
    <?php bow_location($id); ?><p><?=esc_html($p->post_content)?></p>
    <?php if(bf_meta($id,'demo')): ?><small>Demo supplier · Enquiries are unattended.</small><?php endif; ?></div>
    <h2 class="sectiontitle">Gifts & pricing</h2>
    <?php $gifts=bf_gifts($id); if(!$gifts) echo '<p>No published gifts yet.</p>'; bow_grid($gifts); ?>
    <h2 class="sectiontitle">Reviews</h2><?php bow_reviews($id);
elseif(is_page('suppliers')): ?>
    <h1 class="sectiontitle">Corporate gift suppliers</h1>
    <div class="tiles">
    <?php foreach(bf_shops() as $shop): $gifts=bf_gifts($shop->ID); ?>
    <a class="panel supplier" href="<?=esc_url(get_permalink($shop))?>">
        <div class="collage"><?php foreach(array_slice($gifts,0,2) as $g): ?><img src="<?=esc_url(bf_photo($g->ID))?>" alt=""><?php endforeach; ?></div>
        <div class="row"><h3><?=esc_html($shop->post_title)?></h3><?=bow_rating($shop->ID)?></div>
        <?php bow_location($shop->ID); ?>
        <p><?=esc_html($shop->post_content)?></p>
        <strong class="view">View supplier <?=bow_icon('arrow',18)?></strong>
    </a>
    <?php endforeach; if(!bf_shops()) echo '<p>No suppliers yet.</p>'; ?></div>
<?php elseif(is_page('reviews')): ?>
    <h1 class="sectiontitle">Supplier reviews</h1><?php bow_reviews();
elseif(is_page('how-it-works')): ?>
    <div class="band"><h1>How it works</h1><p>From choosing a gift to booking a bulk order.</p></div>
    <div class="tiles sectiontitle">
        <section class="panel"><h3>1. Build a shortlist</h3><p>Search by category, quantity and budget per gift. Tap the heart to save gifts on this device, then compare prices, ratings and minimum orders in Saved gifts.</p><a class="view" href="<?=bow_link('gifts')?>">Explore gifts <?=bow_icon('arrow',18)?></a></section>
        <section class="panel"><h3>2. Get a quote</h3><p>Open a gift and request a quote with your quantity, branding needs and delivery date. Check My account for messages and a total from the supplier.</p><a class="view" href="<?=bow_link('suppliers')?>">Browse suppliers <?=bow_icon('arrow',18)?></a></section>
        <section class="panel"><h3>3. Book your order</h3><p>Agree on shipping, taxes and artwork in the conversation. Accept the quote to book. Arrange payment directly with the supplier. Leave a review once the supplier marks the booking complete.</p><a class="view" href="<?=bow_link('reviews')?>">Read reviews <?=bow_icon('arrow',18)?></a></section>
    </div>
    <section class="band stack" id="selling"><h2>Sell on Bowfolk</h2><p>Register as a supplier and submit your first gift for review. Once an admin publishes your profile and listing, buyers can send you enquiries. Reply with a quote in My account and mark booked orders complete after delivery.</p><div>
    <?php if(is_user_logged_in() && !bf_seller()): ?>
    <a class="btn" href="<?=esc_url(wp_logout_url(bf_url('join',['role'=>'seller'])))?>">Log out to register as a supplier</a>
    <?php else: ?><a class="btn" href="<?=bow_sell_url()?>">Get started</a><?php endif; ?>
    </div></section>
<?php elseif(is_page('saved')): ?>
    <div id="saved-list"><div class="row sectiontitle"><h1>Saved gifts</h1><a id="compare" class="btn" href="<?=bow_link('compare')?>" hidden>Compare gifts</a></div>
    <p class="empty" hidden>Use the heart on a gift to save it here on this device. <a class="under" href="<?=bow_link('gifts')?>">Find gifts</a></p>
    <noscript>Enable JavaScript to see gifts saved on this device.</noscript>
    <?php bow_grid(bf_gifts()); ?></div>
<?php else:
    $ids=wp_parse_id_list(bf_read('items'));
    $gifts=$ids ? array_filter(bf_gifts(),fn($p)=>in_array($p->ID,$ids,true)) : array_slice(bf_gifts(),0,4); ?>
    <h1 class="sectiontitle">Compare corporate gifts</h1>
    <?php if(!$ids && count($gifts)>=2): ?><p>Compare popular gifts or open <a class="under" href="<?=bow_link('saved')?>">Saved gifts</a> to compare your own shortlist.</p><br><?php endif; ?>
    <?php if(count($gifts)<2): ?><p>Save at least two gifts to compare them. <a class="under" href="<?=bow_link('saved')?>">View saved gifts</a></p>
    <?php else: ?>
    <div class="comparison"><table><thead><tr><th>Gift</th><?php foreach($gifts as $g): ?><th><a href="<?=esc_url(get_permalink($g))?>"><img width="160" src="<?=esc_url(bf_photo($g->ID))?>" alt=""><?=esc_html($g->post_title)?></a></th><?php endforeach; ?></tr></thead>
    <tbody><?php foreach(['Supplier','Rating','Price per gift','Minimum order','Lead time','Branding'] as $index=>$label): ?>
    <tr><th><?=$label?></th><?php foreach($gifts as $g): $id=$g->ID; $shop=(int)bf_meta($id,'shop'); ?>
    <td><?=[esc_html(get_the_title($shop)),bow_rating($shop),bf_price(bf_meta($id,'price')),(int)bf_meta($id,'minimum'),(int)bf_meta($id,'days').' days',esc_html(bf_meta($id,'branding'))][$index]?></td>
    <?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
    <?php endif; endif;
