<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['style','script','search-form']);
});
function fk_asset($name){return get_template_directory_uri().'/assets/'.$name;}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('furrowkin',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('furrowkin',fk_asset('market.js'),[],filemtime(get_template_directory().'/assets/market.js'),true);
});
add_filter('document_title_parts',function($parts){
    if(is_front_page()) return ['title'=>'Hudson Valley Regional Farm Produce Marketplace | Furrowkin'];
    if(is_singular('fk_produce')) $parts['title'].=' – Price & farm pickup';
    if(is_page(['produce-prices','farms','farm-reviews','how-it-works'])) $parts['title'].=' in the Hudson Valley';
    return $parts;
});
add_filter('wp_robots',function($robots){
    if(is_page(['account','join','login','saved']) || (is_front_page() && $_GET)) $robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.esc_url(fk_asset('mark.svg')).'">';
    if(!defined('FK_PAGES')) return;
    $description='Compare Hudson Valley farm produce prices and buyer reviews, meet nearby growers and book a pickup directly with a local farm.';
    if(is_front_page()){
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'"><link rel="preload" as="image" href="'.esc_url(fk_asset('harvest0.webp')).'">';
    }elseif(is_singular(['fk_produce','fk_farm'])){
        $p=get_queried_object();
        $description=wp_trim_words(wp_strip_all_tags($p->post_content),26);
        $product=$p->post_type==='fk_produce';
        $schema=['@context'=>'https://schema.org','@type'=>$product?'Product':'Organization','name'=>$p->post_title,'image'=>fk_image($p),'description'=>$description,'url'=>get_permalink($p)];
        if($product) $schema['offers']=['@type'=>'Offer','price'=>fk_meta($p,'cents')/100,'priceCurrency'=>'USD','url'=>get_permalink($p),'seller'=>['@type'=>'Organization','name'=>get_the_title($p->post_parent)]];
        if(!fk_meta($p,'demo')) echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }elseif(is_page('produce-prices')) $description='Compare farm prices by unit and pickup town across the Hudson Valley.';
    elseif(is_page('farm-reviews')) $description='Read Hudson Valley farm reviews from buyers after their pickups.';
    echo '<meta name="description" content="'.esc_attr($description).'">';
});
function fk_icon($name,$size=20){
    $paths=[
        'search'=>'<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>',
        'heart'=>'<path d="M12 21 3.6 12.5C-2 6 6-1 12 5.8 18-1 26 6 20.4 12.5Z"/>',
        'pin'=>'<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/>',
        'down'=>'<path d="m6 9 6 6 6-6"/>',
        'right'=>'<path d="m9 5 7 7-7 7"/>',
        'left'=>'<path d="m15 5-7 7 7 7"/>',
        'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
        'filter'=>'<path d="M3 7h4m5 0h9M3 17h10m5 0h3"/><circle cx="9.5" cy="7" r="2.5"/><circle cx="15.5" cy="17" r="2.5"/>',
        'star'=>'<path fill="currentColor" d="m12 2 3 6.5 7 .9-5 5 1.3 7-6.3-3.5-6.3 3.5 1.3-7-5-5 7-.9Z"/>',
        'menu'=>'<path d="M2 5h20M2 12h20M2 19h20"/>',
        'leaf'=>'<path d="M5 19C-1 6 13 7 21 2 22 14 16 23 5 19Zm-2 3 12-12"/>',
        'plus'=>'<path d="M5 12h14M12 5v14"/>',
        'arrow'=>'<path d="M3 12h18m-7-7 7 7-7 7"/>',
    ];
    return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$name].'</svg>';
}
function fk_image($p){
    $img=get_the_post_thumbnail_url($p,'large');
    if($img) return $img;
    return fk_asset((fk_meta($p,'image') ?: 'harvest0').'.webp');
}
function fk_link($slug,$label,$class='',$args=[]){
    echo '<a class="'.esc_attr($class).'" href="'.esc_url(fk_url($slug,$args)).'">'.esc_html($label).'</a>';
}
function fk_form($intent,$data=[]){
    echo '<input type="hidden" name="intent" value="'.esc_attr($intent).'">';
    echo '<input type="hidden" name="token" value="'.esc_attr(wp_create_nonce('fk_'.$intent)).'">';
    foreach($data as $key=>$value) echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
}
function fk_options($values,$selected=''){
    foreach($values as $value) echo '<option '.selected($value,$selected,false).'>'.esc_html($value).'</option>';
}
function fk_brand(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=esc_url(fk_asset('mark.svg'))?>" width="47" height="43" alt="">Furrowkin</a>
<?php }
function fk_stars($id){
    $rating=fk_rating($id);
    if($rating) echo '<span class="stars">'.fk_icon('star',15).' '.$rating.'</span>';
}
function fk_cards($items){
    if(!$items){
        echo '<div class="empty">No items here yet. ';
        fk_link('','Browse all items','textlink');
        echo '</div>';
        return;
    }
    $saved=fk_saved();
    echo '<div class="grid">';
    foreach($items as $p){
        $id=$p->ID;
        $farm=$p->post_parent;
        $url=esc_url(get_permalink($p));
        $liked=in_array($id,$saved,true);
        ?>
        <article class="product">
            <a class="photo" href="<?=$url?>"><img loading="lazy" src="<?=esc_url(fk_image($p))?>" alt="<?=esc_attr($p->post_title)?>"></a>
            <button class="save" type="button" data-item="<?=$id?>" aria-label="Save <?=esc_attr($p->post_title)?>" aria-pressed="<?=$liked?'true':'false'?>"><?=fk_icon('heart',19)?></button>
            <div class="row"><h3><a href="<?=$url?>"><?=esc_html($p->post_title)?></a></h3><?php fk_stars($farm); ?></div>
            <a class="sub" href="<?=esc_url(get_permalink($farm))?>"><?=esc_html(get_the_title($farm))?> · <?=esc_html(fk_meta($farm,'town'))?></a>
            <div class="price"><strong><?=fk_total($p)?></strong> / <?=esc_html(fk_meta($p,'unit'))?></div>
        </article>
    <?php }
    echo '</div>';
}
function fk_review_rows($reviews){
    foreach($reviews as $r){
        echo '<article class="review"><div class="row"><a href="'.esc_url(get_permalink($r->post_parent)).'">'.esc_html(get_the_title($r->post_parent)).'</a><span class="stars">'.str_repeat(fk_icon('star',16),(int)fk_meta($r,'stars')).'</span></div><p>'.esc_html($r->post_content).'</p><small>'.(fk_meta($r,'demo')?'Sample review':'Verified pickup · '.esc_html(get_the_date('M Y',$r))).'</small></article>';
    }
    if(!$reviews) echo '<p>No reviews yet.</p>';
}
