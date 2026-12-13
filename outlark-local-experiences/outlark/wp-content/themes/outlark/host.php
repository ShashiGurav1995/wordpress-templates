<?php
defined('ABSPATH') || exit;
$origin=absint(ol_get('local_host'));
$items=ol_activities();
$host_listing=null;
foreach($items as $item)if($item->ID===$origin)$host_listing=$item;
?>
<main class="wrap section guide">
<a class="back" href="<?=esc_url(ol_url())?>"><?=ol_icon('arrow-left')?> Explore experiences</a>
<?php if(!$host_listing){ ?><h1>Host unavailable</h1><?php }else{
    $demo=ol_meta($origin,'demo');
    $list=$demo?[$host_listing]:array_filter($items,fn($item)=>$item->post_author===$host_listing->post_author && !ol_meta($item->ID,'demo'));
    $reviews=[];
    $name=ol_meta($origin,'host');
    ?>
<section class="host"><span><?=esc_html(mb_substr($name,0,1))?></span><div><h1><?=esc_html($name)?></h1>
<p><?=nl2br(esc_html(ol_meta($origin,'bio')))?></p><small><?=esc_html(ol_meta($origin,'city'))?> · <?=$demo?'Example host':'Local host'?></small></div></section>
<h2>Hosted experiences</h2>
<?php foreach($list as $item){$id=$item->ID;$reviews=array_merge($reviews,ol_reviews($id)); ?>
<a class="price-row" href="<?=esc_url(get_permalink($id))?>"><img alt="" src="<?=esc_url(ol_photo($id))?>"><span><?=esc_html($item->post_title)?><small><?=esc_html(ol_meta($id,'city').' · '.ol_duration(ol_meta($id,'duration')))?></small></span><b><?=ol_price($id)?></b><?=ol_icon('arrow-right')?></a>
<?php } ?>
<h2>Guest reviews</h2>
<?php if(!$reviews)echo '<p>No reviews yet.</p>';foreach($reviews as $c){ ?>
<blockquote><strong><?=esc_html($c->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($c->comment_ID,'ol_stars',true))))?></span><p><?=esc_html($c->comment_content)?></p></blockquote>
<?php } } ?>
</main>
