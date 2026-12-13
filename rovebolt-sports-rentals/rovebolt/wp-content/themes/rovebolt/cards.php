<?php foreach($args['items'] as $i=>$p):
$id=$p->ID;
$sport=rb_meta($id,'sport');
$area=rb_meta($id,'area');
$rate=(int)rb_meta($id,'price');
?>
<article class="card" data-sport="<?=esc_attr($sport)?>" data-area="<?=esc_attr($area)?>" data-condition="<?=esc_attr(rb_meta($id,'condition'))?>" data-rating="<?=rb_score($id)[0]?>" data-price="<?=$rate?>" data-busy="<?=esc_attr(wp_json_encode(rb_busy($id)))?>">
<a href="<?=esc_url(get_permalink($id))?>">
<div class="photo"><img src="<?=rv_img($id)?>" alt="<?=esc_attr($p->post_title)?>" <?=$i>=4?'loading="lazy"':''?>></div>
<div class="between"><h3><?=esc_html($p->post_title)?></h3><?php rv_stars($id);?></div>
<p class="location"><?=rv_icon('pin',15)?><?=esc_html($area)?>, CO</p>
<div class="price"><b>$<?=$rate?></b> / day</div></a>
<?php rv_save($id);?>
</article>
<?php endforeach; ?>
