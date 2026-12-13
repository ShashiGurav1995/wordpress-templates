<?php defined('ABSPATH') || exit;?>
<div class="wrap section">
<?php if(is_page('pricing')):?>
<h1>Compare video editing prices</h1>
<p>Starting prices in US dollars. Select an editor to see what’s included and request a quote.</p>
<div class="tablebox"><table><thead><tr><th>Editor</th><th>Service</th><th>Rating</th><th>Delivery</th><th>From</th></tr></thead><tbody>
<?php $editors=cv_posts('editor',['meta_key'=>'_cv_price','orderby'=>'meta_value_num']);foreach($editors as $p):?>
<tr><td><a class="person" href="<?=esc_url(get_permalink($p))?>"><?php cv_avatar($p)?><?=esc_html($p->post_title)?></a></td>
<td><?=esc_html(cv_meta($p,'service'))?></td><td><?php cv_stars($p->ID)?></td><td><?=(int)cv_meta($p,'days')?> days</td><td><b>$<?=(int)cv_meta($p,'price')?></b></td></tr>
<?php endforeach?>
</tbody></table></div>
<?php elseif(is_page('reviews')):?>
<h1>Freelance video editor reviews</h1><p>Read client feedback and open an editor’s profile to explore their work.</p>
<?php cv_reviews_list()?>
<?php elseif(is_page('how-it-works')):?>
<h1>How to book a video editor</h1>
<div class="reviews spaced">
<article class="panel"><h3>1. Compare reels</h3><p>Choose a category and filter by price, rating or turnaround. Save promising editors with the heart on their reel.</p><a class="link" href="<?=esc_url(cv_url('pricing'))?>">Compare prices</a></article>
<article class="panel"><h3>2. Share your brief</h3><p>Create a buyer account. Send an enquiry or request a booking with a deadline. Include footage length, format and references. Agree on revisions, price and payment directly with your editor.</p></article>
<article class="panel"><h3>3. Review the cut</h3><p>Check your workspace for confirmation and delivery links. Send notes in the conversation. Once you accept delivery, you can leave a review for moderation.</p><a class="link" href="<?=esc_url(cv_url('reviews'))?>">Read reviews</a></article>
</div>
<p>Bookings are confirmed by the editor. Cutrove doesn’t process payments or store project footage.</p>
<div class="inline"><a class="btn orange" href="<?=esc_url(cv_url('editors'))?>">Find an editor</a><a class="btn line" href="<?=esc_url(cv_url(is_user_logged_in()?'account':'join',['role'=>'seller']))?>"><?=is_user_logged_in()?'My workspace':'Become an editor'?></a></div>
<?php elseif(is_404()):?>
<h1>Page not found</h1><a class="btn" href="<?=esc_url(cv_url('editors'))?>">Browse editors</a>
<?php else:while(have_posts()):the_post();?><h1><?php the_title()?></h1><?php the_content();endwhile;endif?>
</div>
