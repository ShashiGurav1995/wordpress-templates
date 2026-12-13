<?php
defined('ABSPATH') || exit;
const KR_TYPES = ['Cameras','Lenses','Drones','Lighting','Audio','Stabilizers','Tripods','Accessories'];
const KR_PAGES = [
    'explore'=>'Browse gear', 'how'=>'How it works', 'join'=>'Sign up', 'login'=>'Log in',
    'account'=>'My account', 'list-gear'=>'List your gear', 'owner'=>'Gear owner',
    'saved'=>'Saved gear', 'pricing'=>'Rental pricing', 'reviews'=>'Rental reviews'
];

add_action('after_setup_theme', function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['style','script','gallery','caption']);
});
add_action('init', function(){
    foreach (['kr_gear'=>['Gear listings','Gear listing'], 'kr_thread'=>['Rental inbox','Conversation'], 'kr_review'=>['Gear reviews','Gear review']] as $type=>[$plural,$single]) {
        $public = $type==='kr_gear';
        register_post_type($type, [
            'labels'=>['name'=>$plural,'singular_name'=>$single],
            'public'=>$public,'show_ui'=>true, 'show_in_rest'=>false,
            'rewrite'=>$public ? ['slug'=>'rent','with_front'=>false] : false,
            'menu_icon'=>['kr_gear'=>'dashicons-camera','kr_thread'=>'dashicons-email','kr_review'=>'dashicons-star-filled'][$type],
            'supports'=>$public ? ['title','editor','thumbnail','author'] : ['title','editor'],
            'capabilities'=>array_fill_keys(['edit_posts','publish_posts','edit_post','edit_others_posts','delete_post','delete_posts','read_private_posts','edit_published_posts','delete_published_posts','delete_others_posts','edit_private_posts','delete_private_posts','create_posts'],'manage_options'),
            'map_meta_cap'=>false,
        ]);
    }
});
add_action('after_switch_theme', function(){
    add_role('kr_renter','Gear renter',['read'=>true]);
    add_role('kr_owner','Gear owner',['read'=>true]);
    foreach (KR_PAGES as $slug=>$title) {
        if (!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','comment_status'=>'closed']);
    }
    flush_rewrite_rules();
});
function kr_owner($id=0){
    $u = $id ? get_userdata($id) : wp_get_current_user();
    return $u && (in_array('kr_owner',$u->roles,true) || user_can($u,'manage_options'));
}
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
function kr_asset($path){ return get_template_directory_uri().'/assets/'.$path; }
function kr_get($key,$fallback=''){ return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $fallback; }
function kr_url($slug='',$params=[]){
    $page=$slug ? get_page_by_path($slug) : null;
    $base=$page ? get_permalink($page) : home_url('/');
    return $params ? add_query_arg(urlencode_deep($params),$base) : $base;
}
function kr_meta($id,$key){return get_post_meta($id,'_kr_'.$key,true);}
function kr_set($id,$key,$val){ update_post_meta($id,'_kr_'.$key,wp_slash($val)); }
function kr_icon($key,$size=20){
    static $icons;
    $icons ??= json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$key]??'').'</svg>';
}
function kr_brand(){ ?>
    <a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="38" height="38" src="<?=esc_url(kr_asset('mark.svg'))?>" alt="">Kitroam</a>
<?php }
function kr_image($id){
    if(has_post_thumbnail($id)) return get_the_post_thumbnail_url($id,'large');
    $n=(int)kr_meta($id,'sample');
    return kr_asset($n ? $n.'.webp' : 'mark.svg');
}
function kr_posts($type='kr_gear',$args=[]){
    return get_posts($args+['post_type'=>$type,'post_status'=>'publish','posts_per_page'=>-1,'orderby'=>['menu_order'=>'ASC','date'=>'DESC','ID'=>'DESC']]);
}
function kr_reviews($gear=0,$status='publish'){
    $args=['post_status'=>$status];
    if($gear) $args+=['meta_key'=>'_kr_gear','meta_value'=>$gear];
    return kr_posts('kr_review',$args);
}
function kr_rating($gear){
    $reviews=kr_reviews($gear);
    $num=count($reviews);
    $avg=$num ? array_sum(array_map(fn($r)=>(int)kr_meta($r->ID,'stars'),$reviews))/$num : 0;
    return [$avg,$num];
}
function kr_rating_html($gear){
    [$avg,$num]=kr_rating($gear);
    return '<span class="rating">'.kr_icon('star',16).($num ? number_format($avg,1).' <span>('.$num.')</span>' : 'New').'</span>';
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('kitroam',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('kitroam',kr_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
});
add_filter('pre_get_document_title',function($title){
    if(is_front_page()) return 'Peer-to-peer camera gear rentals | Kitroam';
    if(is_singular('kr_gear')) return 'Rent '.get_the_title().' in '.kr_meta(get_queried_object_id(),'city').' | Kitroam';
    if(is_page('owner')) return get_the_author_meta('display_name',absint(kr_get('person'))).' | Gear rentals on Kitroam';
    if(is_page()) return get_the_title().' | Kitroam camera gear rentals';
    return $title;
});
add_action('wp_head',function(){
    $desc='Browse local camera gear rentals. Compare daily prices, read renter reviews and book directly with independent photographers and filmmakers.';
    if(is_singular('kr_gear')){
        $id=get_queried_object_id();
        $desc='Rent '.get_the_title().' in '.kr_meta($id,'city').' for $'.kr_meta($id,'price').'/day. '.wp_trim_words(get_the_content(),18);
        $data=['@context'=>'https://schema.org','@type'=>'Service','name'=>get_the_title().' rental','image'=>kr_image($id),'description'=>$desc,'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>kr_meta($id,'price'),'url'=>get_permalink(),'businessFunction'=>'http://purl.org/goodrelations/v1#LeaseOut']];
        echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>';
    }
    if(is_page('pricing')) $desc='Compare camera, lens and video gear rental rates by day and week. See how your booking total is calculated.';
    if(is_page('reviews')) $desc='Read camera gear rental reviews and ratings from the Kitroam community.';
    echo '<meta name="description" content="'.esc_attr($desc).'"><link rel="icon" href="'.esc_url(kr_asset('mark.svg')).'">';
    if(is_front_page()) echo '<link rel="preload" as="image" href="'.esc_url(kr_asset('hero.webp')).'">';
});
add_filter('wp_robots',function($robots){
    if(is_page(['join','login','account','saved','list-gear','owner']) || (is_singular('kr_gear') && kr_meta(get_queried_object_id(),'sample'))) $robots=wp_robots_no_robots($robots);
    return $robots;
});
require __DIR__.'/inc/actions.php';
require __DIR__.'/inc/catalog.php';
require __DIR__.'/inc/account.php';
require __DIR__.'/inc/admin.php';
require __DIR__.'/inc/demo.php';
