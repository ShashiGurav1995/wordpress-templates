<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5',['gallery','caption','script','style']);
});
function vf_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function vf_icon($name){
    return '<svg class="ico" aria-hidden="true"><use href="'.esc_url(vf_asset('icons.svg')).'#i-'.esc_attr($name).'"></use></svg>';
}
function vf_screen(){
    if(!function_exists('vf_url'))return 'missing';
    if(is_front_page())return 'home';
    if(is_singular('vf_vendor'))return 'vendor';
    foreach(['account','booking','pricing','reviews','vendors','saved'] as $key)if(is_page(get_option('vf_'.$key.'_page',-1)))return $key;
    return 'default';
}
function vf_get($key){return vf_input($key,$_GET);}
function vf_filters(){
    $f=[];
    foreach(['category','city','wedding_date','sort','rating','budget','keywords'] as $k)if(vf_get($k)!=='')$f[$k]=vf_get($k);
    return $f;
}
function vf_price($id){return '$'.number_format((float)vf_meta($id,'price'));}
function vf_logo(){ ?>
<a class="logo" href="<?= esc_url(home_url('/')) ?>"><img src="<?= esc_url(vf_asset('vowfern.svg')) ?>" width="43" height="43" alt="">Vowfern</a>
<?php }
function vf_form($op){ ?>
<input type="hidden" name="action" value="vf_action"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('vf_action'))?>"><?php wp_referer_field(); }
function vf_action_url(){return esc_url(admin_url('admin-post.php'));}
function vf_close(){echo '<button class="close circle" type="button" data-close aria-label="Close">'.vf_icon('x').'</button>';}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('vowfern',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('vowfern',vf_asset('market.js'),[],filemtime(get_template_directory().'/assets/market.js'),true);
});
add_filter('pre_get_document_title',function($title){
    $screen=vf_screen();
    if($screen==='home')return 'Wedding Vendor Booking Marketplace | Vowfern';
    if($screen==='vendor')return get_the_title().' – '.vf_meta(get_queried_object_id(),'city').' | Pricing & Reviews | Vowfern';
    if($screen==='vendors' && isset(vf_categories()[vf_get('category')]))return 'Wedding '.vf_get('category').' | Pricing, Reviews & Booking | Vowfern';
    return $title;
});
add_action('wp_head',function(){
    $screen=vf_screen();
    if($screen==='home')echo '<link rel="preload" as="image" href="'.esc_url(vf_asset('vineyard.webp')).'">';
    echo '<link rel="icon" href="'.esc_url(vf_asset('vowfern.svg')).'" type="image/svg+xml">';
    if(in_array($screen,['account','saved']) || ($screen==='vendor' && vf_meta(get_queried_object_id(),'demo')) || ($screen==='vendors' && vf_filters()))echo '<meta name="robots" content="noindex,follow">';
    $descriptions=[
        'home'=>'Discover independent wedding vendors in Northern California. Compare prices, read reviews and request your date on Vowfern.',
        'pricing'=>'Compare starting prices for venues, photographers, florists and more wedding services, with links to each vendor.',
        'reviews'=>'Explore wedding vendor reviews by service, then view each portfolio and request a date.',
        'booking'=>'Learn how to compare wedding vendors, ask about packages and confirm a date.',
        'vendors'=>'Search wedding vendors by date, city, service, starting price and rating.'
    ];
    if($screen==='vendor'){
        $id=get_queried_object_id();
        $descriptions['vendor']=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),28);
        $data=['@context'=>'https://schema.org','@type'=>'Service','name'=>get_the_title(),'serviceType'=>vf_meta($id,'category'),'areaServed'=>vf_meta($id,'city'),'image'=>vf_photo($id),'url'=>get_permalink(),'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>vf_meta($id,'price'),'url'=>get_permalink()]];
        if(!vf_meta($id,'demo'))echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>';
    }
    if(isset($descriptions[$screen]))echo '<meta name="description" content="'.esc_attr($descriptions[$screen]).'">';
});
add_action('admin_notices',function(){
    if(!function_exists('vf_url'))echo '<div class="notice notice-warning"><p>Activate the Vowfern Market plugin for vendor listings and booking.</p></div>';
});
