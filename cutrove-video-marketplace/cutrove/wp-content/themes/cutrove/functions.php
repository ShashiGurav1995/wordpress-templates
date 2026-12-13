<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script']);
});
function cv_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('cutrove',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('cutrove',cv_asset('site.js'),[],filemtime(get_template_directory().'/assets/site.js'),true);
});
function cv_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon i-'.esc_attr($name).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function cv_title(){
    if(is_front_page())return 'Freelance Video Editor Marketplace | Cutrove';
    if(is_singular('cv_editor'))return get_the_title().' – '.cv_meta(get_the_ID(),'service').' | Cutrove';
    if(is_page())return (['editors'=>'Compare freelance video editors','how-it-works'=>'How to book a freelance video editor','pricing'=>'Compare video editing prices & delivery times','reviews'=>'Freelance video editor reviews'][get_post_field('post_name',get_queried_object_id())]??get_the_title()).' | Cutrove';
    return '';
}
add_filter('pre_get_document_title',fn($title)=>defined('CV_PAGES')?(cv_title()?:$title):$title);
add_filter('wp_robots',function($robots){
    if(is_page(['join','login','account','saved']) || !empty($_GET) || (is_singular('cv_editor') && cv_meta(get_the_ID(),'sample'))){
        $robots['noindex']=true;
        unset($robots['index']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('CV_PAGES'))return;
    $description=match(true){
        is_page('pricing')=>'Compare starting prices in USD, editing styles and delivery estimates for freelance video editors.',
        is_page('reviews')=>'Read reviews of freelance video editors and find the right match for your next project.',
        is_page('how-it-works')=>'Learn how to send an editing brief, request a deadline and book a video editor on Cutrove.',
        is_singular('cv_editor')=>get_the_title().' offers '.cv_meta(get_the_ID(),'service').' from $'.cv_meta(get_the_ID(),'price').'. Watch the reel, read reviews and request a booking.',
        default=>'Find and book freelance video editors for YouTube, short-form content, weddings and music videos. Watch reels and compare pricing, delivery times and reviews.'
    };
    echo '<meta name="description" content="'.esc_attr($description).'">';
    echo '<link rel="icon" href="'.esc_url(cv_asset('mark.svg')).'">';
    if(is_singular('cv_editor') && !cv_meta(get_the_ID(),'sample')){
        $p=get_queried_object();
        $schema=['@context'=>'https://schema.org','@type'=>'Service','name'=>cv_meta($p,'service'),'url'=>get_permalink($p),
            'image'=>cv_media($p,'cover'),'description'=>$p->post_content,'provider'=>['@type'=>'Person','name'=>$p->post_title],
            'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>(int)cv_meta($p,'price')]];
        [$rating,$count]=cv_rating($p->ID);
        if($count)$schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
function cv_brand(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="39" height="38" src="<?=esc_url(cv_asset('mark.svg'))?>" alt="">Cutrove</a>
<?php }
function cv_nonce($mode=''){
    wp_nonce_field('cv_market','cv_nonce',false);
    if($mode)echo '<input type="hidden" name="cv_action" value="'.esc_attr($mode).'">';
}
function cv_avatar($p,$size=38){
    echo '<img class="avatar" src="'.esc_url(cv_media($p,'photo')).'" width="'.$size.'" height="'.$size.'" alt="">';
}
function cv_stars($id){
    [$score,$count]=cv_rating($id);
    echo '<span class="rating">'.cv_icon('star',15).esc_html($score).($count?' <span>('.(int)$count.')</span>':'').'</span>';
}
function cv_save_button($p){ ?>
<button type="button" class="save" data-save="<?=$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=cv_icon('heart',22)?></button>
<?php }
function cv_reviews_list($id=0){
    $rows=cv_reviews($id);
    if(!$rows)echo '<p>No published reviews yet.</p>';
    echo '<div class="reviews">';
    foreach($rows as $r){ ?>
    <article class="panel">
        <?php if(!$id): ?><a class="person" href="<?=esc_url(get_permalink($r->post_parent))?>"><?php cv_avatar($r->post_parent)?><?=esc_html(get_the_title($r->post_parent))?><?=cv_icon('arrow-up-right',16)?></a><?php endif ?>
        <div class="stars" aria-label="<?=(int)cv_meta($r,'stars')?> out of 5 stars"><?=str_repeat(cv_icon('star',16),(int)cv_meta($r,'stars'))?></div>
        <p><?=esc_html($r->post_content)?></p><small><?=esc_html($r->post_title)?> · <?=cv_meta($r,'sample')?'Sample review':'Completed booking'?></small>
    </article>
    <?php }
    echo '</div>';
}
