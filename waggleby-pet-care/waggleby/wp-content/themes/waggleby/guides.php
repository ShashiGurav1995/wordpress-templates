<?php defined('ABSPATH') || exit;?>
<div class="wrap section">
<?php if(is_page('pricing')):?>
<h1>Compare pet care prices in Austin</h1>
<p>Rates are in US dollars for one pet. A walk or drop-in visit lasts 30 minutes. Select a sitter to check availability.</p>
<div class="tablebox"><table><thead><tr><th>Sitter</th><?php foreach(WGB_SERVICES as $service=>$unit):?><th><?=$service?><br><small>Per <?=$unit?></small></th><?php endforeach?><th>Rating</th></tr></thead><tbody>
<?php foreach(wgb_posts('sitter') as $p):$rates=wgb_rates($p);?>
<tr><td><a class="person" href="<?=esc_url(get_permalink($p))?>"><?php wgb_avatar($p)?><?=esc_html($p->post_title)?></a></td>
<?php foreach(WGB_SERVICES as $service=>$unit):?><td><?php if(isset($rates[$service])):?><a href="<?=esc_url(add_query_arg('care',rawurlencode($service),get_permalink($p)))?>">$<?=(int)$rates[$service]?></a><?php else:?>—<?php endif?></td><?php endforeach?>
<td><?php wgb_stars($p->ID)?></td></tr>
<?php endforeach?>
</tbody></table></div>
<?php elseif(is_page('reviews')):?>
<h1>Austin pet sitter reviews</h1><p>Read feedback from pet owners and open a profile to explore care options.</p>
<?php wgb_reviews_list()?>
<?php elseif(is_page('how-it-works')):?>
<h1>How to book a pet sitter or walker</h1>
<div class="reviews spaced">
<article class="panel"><h3>1. Find local care</h3><p>Search by neighborhood, service and dates. Add a pet type and budget under Filters. Tap the heart on a sitter to save them in your browser.</p><a class="link" href="<?=esc_url(wgb_url('pricing'))?>">Compare rates</a></article>
<article class="panel"><h3>2. Meet your sitter</h3><p>Send an enquiry to share your pet’s routine and arrange a meet and greet. Agree on timing, payment and any special instructions directly with your sitter.</p><a class="link" href="<?=esc_url(wgb_url('reviews'))?>">Read reviews</a></article>
<article class="panel"><h3>3. Request a booking</h3><p>Choose the first and last dates you need care. Each date counts as one service, including the last night of a stay. Check My account for confirmation and leave a review after the booking is complete.</p></article>
</div>
<p>Waggleby connects independent providers with owners in Austin. Sitters confirm requests themselves and collect payment directly. Profile review does not include background checks.</p>
<div class="inline"><a class="btn" href="<?=esc_url(wgb_url('sitters'))?>">Find a sitter</a><a class="btn line" href="<?=esc_url(wgb_url(is_user_logged_in()?'account':'join',['role'=>'seller']))?>"><?=is_user_logged_in()?'My account':'Become a sitter'?></a></div>
<?php elseif(is_404()):?>
<h1>Page not found</h1><a class="btn" href="<?=esc_url(wgb_url('sitters'))?>">Find care</a>
<?php else:while(have_posts()):the_post();?><h1><?php the_title()?></h1><?php the_content();endwhile;endif?>
</div>
