<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script']);
});
function wgb_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('waggleby',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('waggleby',wgb_asset('site.js'),[],filemtime(get_template_directory().'/assets/site.js'),true);
});
function wgb_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon i-'.esc_attr($name).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function wgb_illustration($name){
    return '<svg aria-hidden="true" class="illustration" width="44" height="44" stroke="currentColor" stroke-width="2.35" stroke-linejoin="round" stroke-linecap="round" fill="none"><use href="'.esc_url(wgb_asset('services.svg').'#'.$name).'"></use></svg>';
}
add_filter('pre_get_document_title',function($title){
    if(!defined('WGB_PAGES'))return $title;
    if(is_front_page())return 'Pet Sitter and Dog Walker Marketplace in Austin | Waggleby';
    if(is_singular('wgb_sitter'))return get_the_title().' – Pet care in '.wgb_meta(get_queried_object_id(),'area').', Austin | Waggleby';
    if(is_page())return (['sitters'=>'Compare Austin pet sitters and dog walkers','how-it-works'=>'How to book a pet sitter or dog walker','pricing'=>'Compare Austin pet sitting and dog walking prices','reviews'=>'Austin pet sitter and dog walker reviews'][get_post_field('post_name',get_queried_object_id())]??get_the_title()).' | Waggleby';
    return $title;
});
add_filter('wp_robots',function($robots){
    if(is_page(['join','login','account','saved']) || !empty($_GET) || (is_singular('wgb_sitter') && wgb_meta(get_queried_object_id(),'sample'))){
        $robots['noindex']=true;
        unset($robots['index']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('WGB_PAGES'))return;
    $p=get_queried_object();
    $description=match(true){
        is_page('pricing')=>'Compare prices per walk, visit, day or night for pet care services in Austin, Texas.',
        is_page('reviews')=>'Read pet owner reviews of local dog walkers, cat sitters and boarding services in Austin.',
        is_page('how-it-works')=>'Learn how to check availability, message a local sitter and book pet care on Waggleby.',
        is_singular('wgb_sitter')=>'Book '.get_the_title().' in '.wgb_meta($p,'area').', Austin. Compare rates for '.strtolower(implode(', ',array_keys(wgb_rates($p)))).' and read pet owner reviews.',
        default=>'Find a pet sitter or dog walker in Austin, Texas. Compare local rates, check availability and book a walk, drop-in visit or overnight stay.'
    };
    echo '<meta name="description" content="'.esc_attr($description).'">';
    echo '<link rel="icon" href="'.esc_url(wgb_asset('mark.svg')).'">';
    if(is_singular('wgb_sitter') && !wgb_meta($p,'sample')){
        $schema=['@context'=>'https://schema.org','@type'=>'Service','name'=>'Pet care with '.$p->post_title,'url'=>get_permalink($p),
            'areaServed'=>'Austin, TX','image'=>wgb_media($p,'photo'),'description'=>$p->post_content,'provider'=>['@type'=>'Person','name'=>$p->post_title]];
        foreach(wgb_rates($p) as $name=>$amount)$schema['offers'][]=['@type'=>'Offer','name'=>$name,'priceCurrency'=>'USD','price'=>$amount];
        [$rating,$count]=wgb_rating($p->ID);
        if($count)$schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
function wgb_brand(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="48" height="44" src="<?=esc_url(wgb_asset('mark.svg'))?>" alt="">waggleby</a>
<?php }
function wgb_nonce($mode=''){
    wp_nonce_field('wgb_market','wgb_nonce',false);
    if($mode)echo '<input type="hidden" name="wgb_action" value="'.esc_attr($mode).'">';
}
function wgb_avatar($p,$size=38){
    echo '<img class="avatar" src="'.esc_url(wgb_media($p,'photo')).'" width="'.$size.'" height="'.$size.'" alt="">';
}
function wgb_stars($id){
    [$score,$count]=wgb_rating($id);
    echo '<span class="rating">'.wgb_icon('star',15).esc_html($score).($count?' <span>('.(int)$count.')</span>':'').'</span>';
}
function wgb_save_button($p){ ?>
<button type="button" class="save" data-save="<?=$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=wgb_icon('heart',22)?></button>
<?php }
function wgb_reviews_list($id=0){
    $rows=wgb_reviews($id);
    if(!$rows)echo '<p>No published reviews yet.</p>';
    echo '<div class="reviews">';
    foreach($rows as $r){ ?>
    <article class="panel">
        <?php if(!$id): ?><a class="person" href="<?=esc_url(get_permalink($r->post_parent))?>"><?php wgb_avatar($r->post_parent)?><?=esc_html(get_the_title($r->post_parent))?><?=wgb_icon('arrow-up-right',16)?></a><?php endif ?>
        <div class="stars" aria-label="<?=(int)wgb_meta($r,'stars')?> out of 5 stars"><?=str_repeat(wgb_icon('star',16),(int)wgb_meta($r,'stars'))?></div>
        <p><?=esc_html($r->post_content)?></p><small><?=esc_html($r->post_title)?> · <?=wgb_meta($r,'sample')?'Sample review':'Completed booking'?></small>
    </article>
    <?php }
    echo '</div>';
}
