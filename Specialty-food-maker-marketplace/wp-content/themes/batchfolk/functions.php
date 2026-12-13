<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
add_action('wp_enqueue_scripts',function(){
    wp_dequeue_style('wp-block-library');
    wp_enqueue_style('batchfolk',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('batchfolk',get_template_directory_uri().'/market.js',[],filemtime(__DIR__.'/market.js'),true);
},20);
function bf_url($path=''){return esc_url(home_url('/'.$path));}
function bf_asset($name){return esc_url(get_template_directory_uri().'/assets/'.$name);}
function bf_query($key){return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';}
function bf_money($food){return '$'.number_format((float)bf_meta($food,'price'),2);}
function bf_image($id){
    return esc_url(get_the_post_thumbnail_url($id,'large') ?: bf_asset((bf_meta($id,'image')?:'cats'.(int)bf_meta($id,'kind')).'.webp'));
}
function bf_icon($name){
    $paths=[
        'heart'=>'<path d="M20.6 5.7a5.5 5.5 0 0 0-7.8 0l-.8.8-.8-.8a5.5 5.5 0 0 0-7.8 7.8l8.6 8 8.6-8a5.5 5.5 0 0 0 0-7.8Z"/>',
        'user'=>'<circle cx="12" cy="7.5" r="4.3"/><path d="M3.5 21c.6-4.4 4.3-6.6 8.5-6.6s7.9 2.2 8.5 6.6"/>',
        'bag'=>'<path d="M4 7.5h16l1 12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM8.3 10V6a3.7 3.7 0 0 1 7.4 0v4"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="7.4"/><path d="m16 16 5 5"/>',
        'arrow'=>'<path d="M3 12h17m-7-7 7 7-7 7"/>',
        'down'=>'<path d="m5 9 7 7 7-7"/>',
        'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
        'plus'=>'<path d="M4 12h16M12 4v16"/>',
        'pin'=>'<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
    ];
    return '<svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$name].'</svg>';
}
function bf_brand(){ ?><a class="brand" href="<?=bf_url()?>"><img src="<?=bf_asset('mark.svg')?>" alt="" width="47" height="44">Batchfolk</a><?php }
function bf_begin($task,$id=0){ ?>
    <form class="stack" method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" <?= $task==='listing'?'enctype="multipart/form-data"':'' ?>>
    <input type="hidden" name="action" value="bf_market"><input type="hidden" name="task" value="<?=esc_attr($task)?>"><input type="hidden" name="id" value="<?=(int)$id?>"><input type="hidden" name="bf_token" value="<?=esc_attr(wp_create_nonce('bf_market'))?>">
    <?php wp_referer_field();
}
function bf_end($label){ ?><button class="btn"><?=esc_html($label)?></button></form><?php }
function bf_categories_options($current=''){
    foreach (bf_categories() as $num=>$title) echo '<option value="'.$num.'" '.selected($current,(string)$num,false).'>'.esc_html($title).'</option>';
}
function bf_link($page,$title){ ?><a class="link" href="<?=bf_url($page)?>"><?=esc_html($title)?> <?=bf_icon('arrow')?></a><?php }
function bf_save($id){ ?><button class="save" data-save="<?=$id?>" aria-label="Save <?=esc_attr(get_the_title($id))?>" aria-pressed="false"><?=bf_icon('heart')?></button><?php }
function bf_grid($foods){
    echo '<div class="grid">';
    foreach ($foods as $food) {
        $id=$food->ID; $url=esc_url(get_permalink($id)); $maker=bf_meta($id,'maker'); $rating=bf_rating($id); ?>
        <article class="card" data-food="<?=$id?>" data-price="<?=esc_attr(bf_meta($id,'price'))?>">
            <a href="<?=$url?>" class="photo"><img loading="lazy" src="<?=bf_image($id)?>" alt="<?=esc_attr($food->post_title)?>"></a>
            <?php bf_save($id); ?>
            <div class="row sub"><a href="<?=esc_url(get_permalink($maker))?>"><?=esc_html(get_the_title($maker))?></a><?php if ($rating):?><span><b>★</b> <?=number_format($rating,1)?></span><?php endif;?></div>
            <h3><a href="<?=$url?>"><?=esc_html($food->post_title)?></a></h3>
            <div class="row"><p><strong><?=bf_money($id)?></strong> <small>/ <?=esc_html(bf_meta($id,'pack'))?></small></p><button class="add" data-add="<?=$id?>" aria-label="Add <?=esc_attr($food->post_title)?> to bag"><?=bf_icon('plus')?></button></div>
        </article>
    <?php }
    echo '</div>';
}
add_filter('pre_get_document_title',function($title){
    if(is_front_page()) return 'Batchfolk | Specialty Food Maker Marketplace';
    if(is_page('compare')) return 'Specialty Food Pricing & Reviews | Compare Makers | Batchfolk';
    if(is_singular(['bf_maker','bf_food'])) return get_the_title().' | Prices, Reviews & Pickup | Batchfolk';
    return $title;
});
add_action('wp_head',function(){
    if(!function_exists('bf_types'))return;
    $desc='Discover independent specialty food makers on Batchfolk. Compare prices and reviews, message local makers and book pickup for small-batch foods.';
    if(is_singular(['bf_maker','bf_food'])) $desc=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',get_queried_object_id())),24).' See prices, reviews and pickup options.';
    echo '<meta name="description" content="'.esc_attr($desc).'">';
    
    if(is_singular('bf_food')){
        $id=get_queried_object_id();
        $schema=['@context'=>'https://schema.org','@type'=>'Product','name'=>get_the_title(),'image'=>bf_image($id),'description'=>$desc,'brand'=>['@type'=>'Brand','name'=>get_the_title(bf_meta($id,'maker'))],'offers'=>['@type'=>'Offer','url'=>get_permalink(),'priceCurrency'=>'USD','price'=>bf_meta($id,'price')]];
        if(!bf_meta($id,'demo') && bf_rating($id)) $schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>bf_rating($id),'reviewCount'=>count(bf_reviews($id))];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});

add_filter('wp_robots',function($rules) {
    if (is_page(['account','bag','saved']) || bf_query('q')!=='' || bf_query('flash')!=='') {
        $rules['noindex']=true;
    }
    return $rules;
});
