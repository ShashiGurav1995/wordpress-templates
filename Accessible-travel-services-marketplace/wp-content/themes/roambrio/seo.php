<?php
defined('ABSPATH') || exit;
function rb_duration($minutes){
    $m=(int)$minutes;
    return trim(($m>=60?intdiv($m,60).'h ':'').($m%60?($m%60).' min':''));
}
function rb_locations(){
    $towns=array_unique(array_filter(array_map(fn($p)=>rb_meta($p->ID,'city'),rb_activities())));
    sort($towns);return $towns;
}
function rb_card_score($id){
    [$score,$count]=rb_score($id);
    echo '<span class="rating">'.rb_icon('star').($count?number_format($score,1).' <span class="screen-reader-text">out of 5, reviews</span><small>('.$count.')</small>':'New').'</span>';
}
add_filter('pre_get_document_title',function($title){
    if(rb_screen()==='home')return 'Accessible Travel Services Marketplace | Booking & Reviews | Roambrio';
    if(rb_screen()==='host')return 'Local provider profile | Roambrio';
    if(rb_screen()==='activity')return esc_html(get_the_title().' – '.rb_meta(get_queried_object_id(),'city').' | Booking & Reviews | Roambrio');
    return $title;
});
add_action('wp_head',function(){
    $s=rb_screen();$id=get_queried_object_id();
    if($s==='host')echo '<meta name="robots" content="noindex,follow">';
    echo '<link rel="icon" href="'.esc_url(rb_asset('roambrio.svg')).'" type="image/svg+xml">';
    if($s==='home')echo '<link rel="preload" as="image" href="'.esc_url(rb_asset('alpine.webp')).'">';
    if(in_array($s,['account','saved']) || ($s==='activity' && rb_meta($id,'demo')) || ($s==='activities' && rb_filters()))echo '<meta name="robots" content="noindex,follow">';
    $desc=[
        'home'=>'Find accessible travel services, from wheelchair-friendly tours to adapted transfers and stays. Compare prices, read traveler reviews and request a booking.',
        'pricing'=>'Compare accessible travel service prices per traveler, duration, access features and group sizes.',
        'reviews'=>'Read traveler reviews of accessible tours, stays, equipment rentals and local support.',
        'booking'=>'Learn how to check accessibility details, message a provider and request an accessible travel booking.',
        'activities'=>'Search accessible travel services by destination, accessibility feature, date, category, rating and price.'
    ];
    if($s==='activity'){
        $desc[$s]=wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),28);
        $data=['@context'=>'https://schema.org','@type'=>'Service','name'=>get_the_title(),'serviceType'=>rb_meta($id,'category'),'areaServed'=>rb_meta($id,'city'),'provider'=>['@type'=>'Person','name'=>rb_meta($id,'host')],'image'=>rb_photo($id),'url'=>get_permalink(),'offers'=>['@type'=>'Offer','priceCurrency'=>'EUR','price'=>rb_meta($id,'price'),'url'=>get_permalink()]];
        if(!rb_meta($id,'demo'))echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>';
    }
    if(isset($desc[$s]))echo '<meta name="description" content="'.esc_attr($desc[$s]).'">';
});
add_action('admin_notices',function(){
    if(!function_exists('rb_url'))echo '<div class="notice notice-warning"><p>Activate Roambrio Market to enable services and bookings.</p></div>';
});
