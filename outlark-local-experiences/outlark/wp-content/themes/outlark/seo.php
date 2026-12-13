<?php
defined('ABSPATH') || exit;
function ol_duration($minutes){
    $m=(int)$minutes;
    return trim(($m>=60?intdiv($m,60).'h ':'').($m%60?($m%60).' min':''));
}
function ol_locations(){
    $towns=array_unique(array_filter(array_map(fn($p)=>ol_meta($p->ID,'city'),ol_activities())));
    return array_values(array_unique(array_merge(['Lisbon','Sintra','Cascais'],$towns)));
}
function ol_card_score($id){
    [$score,$count]=ol_score($id);
    echo '<span class="rating">'.ol_icon('star').($count?number_format($score,1).' <small>('.$count.')</small>':'New').'</span>';
}
add_filter('pre_get_document_title',function($title){
    if(ol_screen()==='home')return 'Local Experience and Activity Marketplace in Lisbon | Outlark';
    if(ol_screen()==='host')return 'Local host profile | Outlark';
    if(ol_screen()==='activity')return esc_html(get_the_title().' – '.ol_meta(get_queried_object_id(),'city').' | Booking & Reviews | Outlark');
    return $title;
});
add_action('wp_head',function(){
    $s=ol_screen();$id=get_queried_object_id();
    if($s==='host')echo '<meta name="robots" content="noindex,follow">';
    echo '<link rel="icon" href="'.esc_url(ol_asset('outlark.svg')).'" type="image/svg+xml">';
    if($s==='home')echo '<link rel="preload" as="image" href="'.esc_url(ol_asset('lisbon.webp')).'">';
    if(in_array($s,['account','saved']) || ($s==='activity' && ol_meta($id,'demo')) || ($s==='activities' && ol_filters()))echo '<meta name="robots" content="noindex,follow">';
    $desc=[
        'home'=>'Find activities with local hosts in Lisbon, Sintra and Cascais. Compare tours, classes and outdoor experiences by date, price and guest reviews.',
        'pricing'=>'Compare local activity prices per person, duration and small group sizes in Portugal.',
        'reviews'=>'Read guest reviews of local experiences and browse each host’s listing.',
        'booking'=>'Find out how to book a small group activity with an independent host in Lisbon.',
        'activities'=>'Search local experiences by city, date, group size, category, rating and price per guest.'
    ];
    if($s==='activity'){
        $desc[$s]=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),28);
        $data=['@context'=>'https://schema.org','@type'=>'Service','name'=>get_the_title(),'serviceType'=>ol_meta($id,'category'),'areaServed'=>ol_meta($id,'city'),'provider'=>['@type'=>'Person','name'=>ol_meta($id,'host')],'image'=>ol_photo($id),'url'=>get_permalink(),'offers'=>['@type'=>'Offer','priceCurrency'=>'EUR','price'=>ol_meta($id,'price'),'url'=>get_permalink()]];
        if(!ol_meta($id,'demo'))echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>';
    }
    if(isset($desc[$s]))echo '<meta name="description" content="'.esc_attr($desc[$s]).'">';
});
add_action('admin_notices',function(){
    if(!function_exists('ol_url'))echo '<div class="notice notice-warning"><p>Activate Outlark Market to enable experiences and bookings.</p></div>';
});
