<section class="guide stack">
<?php if(is_page('booking')):?>
<h1>How to rent sports gear</h1>
<p>Find equipment near Denver and arrange everything from pickup to return.</p>
<?php elseif(is_page('rental-prices')):?>
<h1>Compare sports equipment rental prices</h1>
<p>Daily rates in US dollars, starting with the lowest. Choose an item to see your total for a trip of up to 30 days.</p>
<?php else:?>
<h1>Sports equipment rental reviews</h1>
<p>Feedback from renters after they return their equipment. Each completed rental is eligible for one moderated review.</p>
<?php endif;?></section>
<?php if(is_page('booking')):?>
<div class="reviews">
<?php foreach([
    ['Find your gear','Search by sport, city or item. Choose dates to check availability and compare the daily price and condition.'],
    ['Request a booking','Sign up as a renter. Ask a question or request up to 30 days. Both the pickup and return dates count. Check My account for the owner’s reply.'],
    ['Pick up and return','After confirmation, agree on handoff details in your private conversation. Pay the owner directly at pickup. Once the return is recorded, you can leave a review.']
] as $i=>[$title,$copy]):?>
<article class="panel stack"><h3><?=$i+1?>. <?=esc_html($title)?></h3><p><?=esc_html($copy)?></p></article>
<?php endforeach;?></div>
<aside class="band between"><div><h2>Want to list equipment?</h2><p>Create an owner profile, add a photo and daily rate for each item, then submit for review.</p></div><a class="btn" href="<?=is_user_logged_in()?rv_link('account'):rv_link('join').'?role=owner'?>">List your gear <?=rv_icon('arrow')?></a></aside>
<?php elseif(is_page('rental-prices')):?>
<div class="table-box"><table><thead><tr><th>Equipment</th><th>Sport</th><th>Pickup</th><th>Condition</th><th>Rating</th><th>Daily rate</th></tr></thead><tbody>
<?php $list=rb_listings();usort($list,fn($a,$b)=>rb_meta($a->ID,'price')<=>rb_meta($b->ID,'price'));
foreach($list as $p):$id=$p->ID;?>
<tr><td><a class="line" href="<?=esc_url(get_permalink($id))?>"><img src="<?=rv_img($id)?>" width="68" height="50" alt=""><?=esc_html($p->post_title)?></a></td>
<td><?=esc_html(rb_meta($id,'sport'))?></td><td><?=esc_html(rb_meta($id,'area'))?></td><td><?=esc_html(rb_meta($id,'condition'))?></td><td><?php rv_stars($id);?></td><td><b>$<?=(int)rb_meta($id,'price')?></b></td></tr>
<?php endforeach;?></tbody></table></div>
<?php if(!$list): ?><p>No equipment listed yet.</p><?php endif; ?>
<?php else: ?>
<div class="reviews"><?php foreach(rb_reviews() as $r)rv_review($r,true);if(!rb_reviews())echo '<p>No reviews yet.</p>';?></div>
<?php endif;?>
