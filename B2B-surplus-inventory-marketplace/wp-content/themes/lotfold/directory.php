<?php
defined('ABSPATH') || exit;

function lf_show_reviews($seller=0){
    $reviews=lf_reviews($seller);
    if(!$reviews){echo '<p>No published reviews yet.</p>';return;} ?>
<div class="vendors">
<?php foreach($reviews as $r): $id=lf_meta($r->ID,'seller'); ?>
<article class="panel stack">
<div class="row"><a class="textlink" href="<?=lf_link('sellers',['seller'=>$id])?>"><?=esc_html(lf_company($id))?></a>
<b><?=lf_icon('star',16)?> <?=absint(lf_meta($r->ID,'stars'))?>/5</b></div>
<p><?=esc_html($r->post_content)?></p>
<small><?=esc_html(lf_company($r->post_author))?><?=lf_meta($r->ID,'sample')?' · Demo review':''?></small>
</article>
<?php endforeach; ?>
</div>
<?php }
function lf_values($p){
    $id=$p->ID;$qty=(int)lf_meta($id,'units');$price=(float)lf_meta($id,'price');
    return ['Unit price'=>lf_money($price),'Units'=>number_format($qty),'Lot total'=>lf_money($price*$qty),
        'Retail discount'=>lf_discount($id)?lf_discount($id).'%':'—','Condition'=>lf_meta($id,'grade'),
        'Location'=>lf_meta($id,'location'),'Seller'=>lf_company($p->post_author),'Rating'=>lf_rating($p->post_author)];
}
$stock=lf_stock(); ?>
<section class="wrap content stack directory">
<?php if(is_page('reviews')): ?>
<h1>Seller reviews</h1>
<p>Buyers can rate their seller after a completed reservation. Reviews appear here after moderation.</p>
<?php lf_show_reviews();
elseif(is_page('sellers')):
    $id=absint(lf_get('seller'));
    $all=[];
    foreach(lf_lots() as $p)$all[$p->post_author][]=$p;
    if($id && isset($all[$id])): ?>
<a href="<?=lf_link('sellers')?>" class="textlink"><?=lf_icon('arrow-left',16)?> All sellers</a>
<div class="panel stack light">
<h1><?=esc_html(lf_company($id))?></h1>
<div class="place"><?=lf_icon('star',17)?> <?=esc_html(lf_rating($id))?> · <?=count(lf_reviews($id))?> reviews
<?=esc_html(get_user_meta($id,'lf_city',true)?:lf_meta($all[$id][0]->ID,'location'))?></div>
<p><?=esc_html(get_user_meta($id,'lf_bio',true))?></p>
<?php if(get_user_meta($id,'lf_sample',true)): ?><small>Demo seller · Example inventory only</small><?php endif; ?>
</div><h2>Available lots</h2>
<?php lf_grid(array_filter($stock,fn($p)=>(int)$p->post_author===$id),'No lots currently available'); ?>
<h2>Buyer reviews</h2>
<?php lf_show_reviews($id);
    elseif($id):lf_empty('Seller unavailable');
    else: ?>
<h1>Independent sellers</h1>
<p>Browse suppliers by location and see feedback from buyers.</p>
<div class="vendors">
<?php foreach($all as $sid=>$lots): ?>
<a class="panel stack" href="<?=lf_link('sellers',['seller'=>$sid])?>">
<div class="row"><div class="avatar"><?=esc_html(strtoupper(substr(lf_company($sid),0,1)))?></div><b><?=lf_icon('star',16)?> <?=esc_html(lf_rating($sid))?></b></div>
<h2><?=esc_html(lf_company($sid))?></h2>
<p><?=esc_html(get_user_meta($sid,'lf_city',true)?:lf_meta($lots[0]->ID,'location'))?></p>
<div class="row"><b><?=count(array_filter($lots,fn($p)=>lf_available($p->ID)))?> available lots</b><?=lf_icon('arrow-right')?></div>
</a>
<?php endforeach; ?>
</div>
<?php endif;
elseif(is_page('pricing')): ?>
<h1>Wholesale pricing</h1>
<p>Compare current asking prices in US dollars. Lot totals equal the quantity multiplied by the price per unit. Ask the seller about freight and taxes before you reserve.</p>
<a class="textlink" href="<?=lf_link('compare')?>">Compare two lots <?=lf_icon('arrow-right',17)?></a>
<div class="table"><table>
<thead><tr><th>Inventory</th><th>Unit price</th><th>Units</th><th>Lot total</th><th>Retail discount</th></tr></thead>
<tbody><?php foreach($stock as $p): ?>
<tr><th><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></th>
<?php foreach(array_slice(lf_values($p),0,4) as $value): ?><td><?=esc_html($value)?></td><?php endforeach; ?></tr>
<?php endforeach; ?></tbody>
</table></div>
<p>Discounts use the retail price supplied by each seller, rounded to the nearest percentage point.</p>
<?php elseif(is_page('compare')): ?>
<h1>Compare lots</h1>
<?php if(count($stock)<2){lf_empty('At least two available lots are needed');}
else{
    $byid=array_column($stock,null,'ID');
    $one=$byid[absint(lf_get('first'))]??$stock[0];
    $two=$byid[absint(lf_get('second'))]??null;
    if(!$two || $two===$one)$two=$one===$stock[0]?$stock[1]:$stock[0]; ?>
<form class="stack" method="get">
<?php if(!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?=get_the_ID()?>"><?php endif; ?>
<div class="pair">
<?php foreach(['first'=>$one,'second'=>$two] as $key=>$chosen): ?>
<label><?=ucfirst($key)?> lot<select name="<?=$key?>">
<?php foreach($stock as $p): ?><option value="<?=$p->ID?>" <?=selected($chosen->ID,$p->ID,false)?>><?=esc_html($p->post_title)?></option><?php endforeach; ?>
</select></label>
<?php endforeach; ?>
</div><button class="btn">Update comparison</button></form>
<div class="table"><table class="comparison">
<thead><tr><th>Lot</th>
<?php foreach([$one,$two] as $p): ?><th><a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(lf_image($p->ID))?>" width="175" alt=""><?=esc_html($p->post_title)?></a></th><?php endforeach; ?>
</tr></thead><tbody>
<?php $second=lf_values($two);foreach(lf_values($one) as $key=>$v): ?>
<tr><th><?=$key?></th><td><?=esc_html($v)?></td><td><?=esc_html($second[$key])?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php }
else: $booking=is_page('booking'); ?>
<h1><?=$booking?'Booking a surplus lot':'How Lotfold works'?></h1>
<p><?=$booking?'Reserve the full quantity of an available listing. A request becomes a reservation when the seller confirms it.':'Lotfold is a B2B surplus inventory marketplace for businesses trading excess stock in bulk.'?></p>
<div class="vendors">
<?php $steps=$booking?[
    ['Check the lot','Look at the condition, unit count and total. Send an enquiry for shipping costs or a detailed manifest.'],
    ['Request a reservation','Sign in as a buyer and open the lot. Add any delivery requirements and choose Request reservation. Follow the conversation in My account.'],
    ['Arrange the handover','Once confirmed, the lot is held for you. Agree on payment and collection directly with the seller. Either party can cancel before completion.']
]:[
    ['Find inventory','Search for wholesale lots or filter by product category, condition, location, unit price and quantity. Save favorites to this browser.'],
    ['Check the seller','Open a seller profile, read reviews and message the business from a listing to check quantities, freight and lead times.'],
    ['Reserve a lot','Request the entire lot. After confirmation, coordinate payment and delivery directly. Leave a review when the trade is complete.']
];foreach($steps as $i=>[$title,$text]): ?>
<article class="panel stack"><div class="avatar"><?=$i+1?></div><h2><?=$title?></h2><p><?=$text?></p></article>
<?php endforeach; ?>
</div>
<div class="row"><a class="btn" href="<?=lf_link('marketplace')?>">Browse lots <?=lf_icon('arrow-right',18)?></a><a class="textlink" href="<?=lf_link('pricing')?>">See pricing</a></div>
<div class="panel light stack">
<h2>For sellers</h2><p>Create a seller account and submit a photo, quantities, location, condition and pricing. After an administrator approves the lot, you can respond to enquiries, accept one reservation and mark the handover complete in your account.</p>
<a class="textlink" href="<?=lf_link('sell')?>">Sell inventory <?=lf_icon('arrow-right',18)?></a>
</div>
<?php endif; ?>
</section>