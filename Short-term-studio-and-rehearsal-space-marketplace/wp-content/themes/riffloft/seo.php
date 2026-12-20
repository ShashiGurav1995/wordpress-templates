<?php
defined('ABSPATH') || exit;
function riff_seo(){
    $view=riff_view();
    $title='Studio & rehearsal space rentals by the hour';
    $desc='Find short-term studios and rehearsal spaces. Compare hourly pricing, equipment and reviews, message independent hosts and request a booking.';
    $canonical=rl_url();
    if($view==='detail'){
        $id=get_queried_object_id();
        $d=rl_data($id);
        $title=get_the_title($id).' | '.$d['type'].' studio in '.$d['city'].' from $'.$d['rate'].'/hr';
        $desc=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),30);
        $canonical=get_permalink($id);
    } elseif($view==='pricing'){
        $title='Compare studio booking prices and reviews';
        $canonical=rl_url(['view'=>'pricing']);
    } elseif($view==='host'){
        $provider=absint(rl_field('provider'));
        $title=riff_host_name($provider).' | Studio host';
        $canonical=rl_url(['view'=>'host','provider'=>$provider]);
    } elseif($view==='explore' && in_array(rl_field('type'),RL_TYPES,true)){
        $title=rl_field('type').' studios for rent by the hour';
        $canonical=rl_url(['type'=>rl_field('type')]);
    } elseif($view!=='explore') $title=ucfirst($view);
    return [$title.' | Riffloft',$desc,$canonical];
}
add_filter('pre_get_document_title',fn($title)=>function_exists('rl_spaces')?riff_seo()[0]:$title);
remove_action('wp_head','rel_canonical');
add_action('wp_head',function(){
    if(!function_exists('rl_spaces')) return;
    [$title,$desc,$url]=riff_seo();
    echo '<link rel="canonical" href="'.esc_url($url).'"><meta name="description" content="'.esc_attr($desc).'"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:url" content="'.esc_url($url).'">';
    $json=['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'Riffloft','url'=>rl_url()];
    if(is_singular('rl_space')){
        $id=get_queried_object_id();
        $d=rl_data($id);
        $json=['@context'=>'https://schema.org','@type'=>'Service','serviceType'=>$d['type'].' studio rental','name'=>get_the_title($id),
               'description'=>$desc,'image'=>rl_image($id),'url'=>$url,'areaServed'=>$d['city'],
               'offers'=>['@type'=>'Offer','url'=>$url,'priceSpecification'=>['@type'=>'UnitPriceSpecification','priceCurrency'=>'USD','price'=>$d['rate'],'unitCode'=>'HUR']]];
        echo '<meta property="og:image" content="'.esc_url(rl_image($id)).'">';
    }
    echo '<script type="application/ld+json">'.wp_json_encode($json,JSON_HEX_TAG|JSON_HEX_AMP).'</script>';
});
add_filter('wp_robots',function($rules){
    if(function_exists('rl_spaces') && (in_array(riff_view(),['dashboard','list','saved'],true) || isset($_GET['account']))) $rules['noindex']=true;
    return $rules;
});