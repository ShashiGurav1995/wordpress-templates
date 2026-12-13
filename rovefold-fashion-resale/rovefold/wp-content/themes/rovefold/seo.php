<?php
defined('ABSPATH') || exit;
add_filter('pre_get_document_title',function($title){
    if (!defined('RF_PAGES')) return $title;
    $page=rv_page();
    if ($page==='home') return 'Rovefold | Independent fashion resale marketplace';
    if (in_array($page,['booking','pricing','reviews','compare'])) return RF_PAGES[$page].' | Independent fashion resale marketplace | Rovefold';
    if ($page==='piece') return get_the_title().' by '.rf_meta(get_queried_object_id(),'brand').' | Rovefold';
    return $title;
});
add_filter('wp_robots',function($robots){
    if (in_array(rv_page(),['account','inbox','login','join','saved','sell']) || (in_array(rv_page(),['shop','compare']) && array_diff_key($_GET,['page_id'=>1]))) {
        $robots['noindex']=true;
    }
    return $robots;
});
add_action('wp_head',function(){
    if (!defined('RF_PAGES')) return;
    $page=rv_page();
    $id=get_queried_object_id();
    $description=[
        'home'=>'Explore Rovefold, an independent fashion resale marketplace. Shop pre-loved clothes, shoes and bags, compare prices and reserve pieces directly with sellers.',
        'booking'=>'Learn how to book a fashion resale reservation, contact an independent seller and arrange pickup or shipping.',
        'pricing'=>'Explore independent resale pricing, seller fees and delivery costs on Rovefold.',
        'reviews'=>'Read moderated seller reviews from buyers with completed Rovefold reservations.',
        'compare'=>'Compare independent fashion resale listings by brand, condition, price, size and seller ratings.',
        'shop'=>'Search independent fashion resale listings by category, size, brand, condition and price.',
        'sellers'=>'Discover the independent sellers behind Rovefold and explore their available pieces.'
    ][$page] ?? '';
    if (in_array($page,['piece','closet'])) $description=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),30);
    if (!$description) return;
    echo '<meta name="description" content="'.esc_attr($description).'">';
    $data=['@context'=>'https://schema.org','@type'=>'WebPage','name'=>wp_get_document_title(),'description'=>$description,'url'=>get_permalink($id)];
    if ($page==='home') {
        $data['@type']='WebSite';$data['url']=home_url('/');
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
    }
    if ($page==='piece') {
        $data['@type']='Product';
        $data['image']=rf_photo($id);
        $data['offers']=['@type'=>'Offer','priceCurrency'=>'USD','price'=>rf_meta($id,'price'),'url'=>get_permalink($id),
            'availability'=>'https://schema.org/'.(rf_available($id)?'InStock':'OutOfStock'),'itemCondition'=>'https://schema.org/UsedCondition'];
    }
    echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP).'</script>';
});
