<?php
defined('ABSPATH') || exit;
$id=get_queried_object_id();
if(is_singular('bf_maker')){
    $items=bf_posts('bf_food',['meta_key'=>'_bf_maker','meta_value'=>$id]);
    $ratings=array_filter(array_map(fn($food)=>bf_rating($food->ID),$items)); ?>
    <div class="bio"><h1><?=esc_html(get_the_title())?></h1><strong><?=bf_icon('pin')?> <?=esc_html(bf_meta($id,'city'))?></strong>
    <?php if($ratings): ?> · ★ <?=number_format(array_sum($ratings)/count($ratings),1)?> average across rated foods<?php endif; ?>
    <p><?=esc_html(get_post_field('post_content',$id))?></p></div>
    <h2 class="heading">From this maker</h2>
    <?php if($items) bf_grid($items); else echo '<p>No published foods yet.</p>'; return;
}
$maker=bf_meta($id,'maker');
$reviews=bf_reviews($id); ?>
<div class="detail">
    <div class="photo"><img src="<?=bf_image($id)?>" alt="<?=esc_attr(get_the_title())?>"><?php bf_save($id); ?></div>
    <section>
        <a class="link" href="<?=esc_url(get_permalink($maker))?>"><?=esc_html(get_the_title($maker))?> <?=bf_icon('arrow')?></a>
        <h1><?=esc_html(get_the_title())?></h1>
        <a href="#reviews"><?=count($reviews)?'★ '.bf_rating($id).' · '.count($reviews).' '.(count($reviews)===1?'review':'reviews'):'Be the first to review'?></a>
        <p><strong class="price"><?=bf_money($id)?></strong> / <?=esc_html(bf_meta($id,'pack'))?></p>
        <p><?=esc_html(get_post_field('post_content',$id))?></p>
        <p><?=bf_icon('pin')?> Pickup in <?=esc_html(bf_meta($maker,'city'))?></p>
        <button class="btn" data-add="<?=$id?>">Add to bag <?=bf_icon('bag')?></button>
        <details class="fold" <?=bf_query('ask')?'open':''?>><summary>Message the maker <?=bf_icon('down')?></summary>
        <?php if(is_user_logged_in()): bf_begin('ask',$id); ?>
        <label>Your question<textarea required name="body"></textarea></label>
        <?php bf_end('Send message'); else: bf_link('account/?item='.$id,'Sign in to message'); endif; ?></details>
    </section>
</div>
<section id="reviews" class="split"><div><h2>Reviews</h2>
<?php foreach($reviews as $review): ?><article class="review"><strong><?=esc_html($review->comment_author)?></strong> · <?=str_repeat('★',(int)get_comment_meta($review->comment_ID,'bf_stars',true))?> <?=get_comment_meta($review->comment_ID,'bf_demo',true)?' · Sample review':''?><p><?=esc_html($review->comment_content)?></p></article><?php endforeach; ?>
</div><div>
<?php if(is_user_logged_in()): bf_begin('review',$id); ?><h3>Leave a review</h3>
<label>Rating<select name="stars"><?php foreach(range(5,1) as $i) echo "<option value='$i'>$i / 5</option>"; ?></select></label>
<label>Review<textarea required name="body"></textarea></label>
<?php bf_end('Submit for review'); else: bf_link('account/?item='.$id,'Sign in to leave a review'); endif; ?>
</div></section>
