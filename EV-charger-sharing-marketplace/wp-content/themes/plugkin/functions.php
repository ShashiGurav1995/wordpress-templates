<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function pkt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('plugkin',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    if(defined('PKN_PAGES') && (is_page('chargers') || is_singular('pkn_charger'))){
        wp_enqueue_style('leaflet',pkt_asset('leaflet.css'),[],'1.9.4');
        wp_enqueue_script('leaflet',pkt_asset('leaflet.js'),[],'1.9.4',true);
    }
    wp_enqueue_script('plugkin',pkt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(pkt_asset('bricolage.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
function pkt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function pkt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Wattperch home"><img width="40" height="40" src="<?=esc_url(pkt_asset('mark.svg'))?>" alt=""><span>Wattperch</span></a>
<?php }
function pkt_nonce($mode=''){
    wp_nonce_field('pkn_market','pkn_nonce',false);
    if($mode)echo '<input type="hidden" name="pkn_action" value="'.esc_attr($mode).'">';
}
function pkt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'P',0,1).mb_substr($parts[1]??'',0,1));
}
function pkt_avatar($uid,$size=44){
    $name=get_the_author_meta('display_name',$uid);
    $photo=pkn_host_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $hue=[150,40,195,95,20,170][$uid%6];
    return '<span class="avatar mono" style="--h:'.$hue.';width:'.$size.'px;height:'.$size.'px" aria-hidden="true">'.esc_html(pkt_initials($name)).'</span>';
}
function pkt_stars($id,$host=false){
    [$score,$count]=$host?pkn_host_rating($id):pkn_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" aria-label="'.esc_attr($label).'">'.pkt_icon('star',15).'<b>'.esc_html($count?$score:'New').'</b>'.($count?'<span>('.(int)$count.')</span>':'').'</span>';
}
function pkt_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=pkt_icon('heart',20)?></button>
<?php }
function pkt_spec($p){
    return pkn_meta($p,'kw').' kW '.pkn_meta($p,'level');
}
function pkt_connectors($p){
    return implode(', ',array_map(fn($c)=>PKN_CONNECTORS[$c]??$c,(array)pkn_meta($p,'connectors')));
}
function pkt_per_kwh($p){
    return (float)pkn_meta($p,'rate')/max(1,(float)pkn_meta($p,'kw'));
}
// Range added assumes a typical 3.5 miles per kWh.
function pkt_miles($kw,$hours=1){
    return max(5,(int)(round((float)$kw*$hours*3.5/5)*5));
}
function pkt_card($p,$i=0,$context=[]){
    $url=add_query_arg(urlencode_deep($context),get_permalink($p));
    ?>
<article class="card" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url($url)?>">
        <div class="cover">
            <img src="<?=esc_url(pkn_media($p))?>" width="480" height="320" alt="<?=esc_attr(pkn_meta($p,'access').' EV charger in '.pkn_meta($p,'area'))?>" <?=$i>3?'loading="lazy"':''?>>
            <?php if(pkn_meta($p,'instant')):?><span class="tag"><?=pkt_icon('zap',14)?>Instant book</span><?php endif?>
        </div>
        <div class="card-top"><h3><?=esc_html(pkn_meta($p,'area'))?> <?=esc_html(pkn_meta($p,'access'))?></h3><?php pkt_stars($p->ID)?></div>
        <p class="card-spec"><?=esc_html(pkn_meta($p,'level'))?> · <?=esc_html(pkn_meta($p,'kw'))?> kW · <?=esc_html(implode(' / ',(array)pkn_meta($p,'connectors')))?></p>
        <p class="card-price"><b><?=esc_html(pkn_money(pkn_meta($p,'rate')))?></b> / hour</p>
    </a>
    <?php pkt_save_button($p)?>
</article>
<?php }
function pkt_reviews_list($id=0,$limit=0){
    $rows=pkn_reviews($id);
    if($limit){
        // Show a mix of locations on the homepage.
        $locations=[];
        foreach($rows as $review){
            $locations[$review->post_parent]??=$review;
            if(count($locations)===$limit)break;
        }
        $rows=array_values($locations);
    }
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews">';
    foreach($rows as $r){ ?>
    <figure class="review">
        <div class="stars" aria-label="<?=(int)pkn_meta($r,'stars')?> out of 5 stars"><?=str_repeat(pkt_icon('star',15),(int)pkn_meta($r,'stars'))?></div>
        <blockquote><?=esc_html($r->post_content)?></blockquote>
        <figcaption><b><?=esc_html($r->post_title)?></b><?php if(!$id):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=pkn_sample($r)?'Sample review':'Completed session'?></span></figcaption>
    </figure>
    <?php }
    echo '</div>';
}

// Search titles and descriptions target "EV charger sharing" plus booking, pricing, reviews and comparison intent.
function pkt_seo(){
    if(!defined('PKN_PAGES'))return ['',''];
    $city='Portland';
    if(is_front_page())return ['EV Charger Sharing Marketplace | Book in Portland, OR | Wattperch',
        'Book home and small-business EV chargers in Portland by the hour. Compare prices, connectors and reviews, then request a session or book instantly.'];
    if(is_singular('pkn_charger')){
        $p=get_queried_object();
        return [get_the_title().': '.pkt_spec($p).' EV charger in '.pkn_meta($p,'area').', '.$city.' | Wattperch',
            'Book this '.pkt_spec($p).' charger ('.pkt_connectors($p).') in '.pkn_meta($p,'area').' for '.pkn_money(pkn_meta($p,'rate')).' an hour. Check open hours and read driver reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [$u->display_name.', EV charger host in '.$city.' | Wattperch','See chargers shared by '.$u->display_name.' on Wattperch, with prices, hours and driver reviews.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'chargers'=>['Find an EV Charger to Book in Portland | Wattperch','Search shared Level 2 and DC fast chargers in Portland by neighborhood, date, connector and price. Instant booking available on many listings.'],
        'pricing'=>['EV Charging Prices in Portland: Compare Shared Chargers | Wattperch','Compare hourly prices, cost per kWh and cost per 100 miles for shared EV chargers across Portland neighborhoods.'],
        'compare'=>['Level 2 vs DC Fast and EV Connector Types Compared | Wattperch','Compare Level 2 and DC fast charging, plus J1772, NACS, CCS1 and CHAdeMO connectors, with the shared chargers available for each.'],
        'reviews'=>['EV Charger Reviews from Portland Drivers | Wattperch','Read reviews from drivers who booked shared EV chargers in Portland through Wattperch.'],
        'how-it-works'=>['How EV Charger Sharing Works: Booking, Payment and Safety | Wattperch','Learn how to find, request and book a shared EV charger in Portland, what happens after the host confirms, and how reviews work.'],
        'host'=>['Share Your EV Charger and Earn | Wattperch','List your home or business EV charger on Wattperch. Set your price and hours, approve drivers, and estimate your earnings.'],
    ];
    return $pages[$slug]??[get_the_title().' | Wattperch',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=pkt_seo();
    return is_404()?'Page not found | Wattperch':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('PKN_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('pkn_charger') && pkn_sample(get_queried_object_id()))
        || (is_author() && get_user_meta(get_queried_object_id(),'pkn_sample',true));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('PKN_PAGES'))return;
    [$title,$description]=pkt_seo();
    echo '<link rel="icon" href="'.esc_url(pkt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#102b3e">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('pkn_charger')?pkn_media(get_queried_object()):pkt_asset('portland.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    foreach(['og:type'=>'website','og:site_name'=>'Wattperch','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page() || is_author())echo '<link rel="canonical" href="'.esc_url($url).'">';
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Wattperch','url'=>home_url('/'),'logo'=>pkt_asset('mark.svg'),'areaServed'=>PKN_CITY];
        $graph[]=['@type'=>'WebSite','name'=>'Wattperch','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>pkn_url('chargers').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('pkn_charger')){
        $p=get_queried_object();
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Wattperch','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>'Find a charger','item'=>pkn_url('chargers')],
            ['@type'=>'ListItem','position'=>3,'name'=>pkn_meta($p,'area'),'item'=>pkn_url('chargers',['area'=>pkn_meta($p,'area')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        if(!pkn_sample($p)){
            $service=['@type'=>'Service','name'=>$p->post_title,'serviceType'=>'EV charging','url'=>get_permalink($p),'image'=>pkn_media($p),
                'description'=>wp_strip_all_tags($p->post_content),'areaServed'=>pkn_meta($p,'area').', '.PKN_CITY,
                'provider'=>['@type'=>'Person','name'=>get_the_author_meta('display_name',$p->post_author),'url'=>get_author_posts_url($p->post_author)],
                'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>number_format((float)pkn_meta($p,'rate'),2,'.',''),
                    'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>number_format((float)pkn_meta($p,'rate'),2,'.',''),'priceCurrency'=>'USD','unitCode'=>'HUR','unitText'=>'hour']]];
            [$rating,$count]=pkn_rating($p->ID);
            if($count)$service['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$service;
        }
    }
    if(is_author() && !get_user_meta(get_queried_object_id(),'pkn_sample',true)){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Person','name'=>$u->display_name,'description'=>get_user_meta($u->ID,'pkn_bio',true),'url'=>get_author_posts_url($u->ID)]];
    }
    if(is_page('how-it-works')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],pkt_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function pkt_faq(){
    return [
        ['How do I pay the host?','Wattperch shows the total before you send a request. In this first version you pay the host directly, using the method you agree in messages. Wattperch doesn’t take card payments yet.'],
        ['When do I see the exact address?','Listings show an approximate area. The street address and arrival notes appear in your conversation once the host confirms, or straight away for instant booking.'],
        ['What if my car uses a different connector?','Filter by connector before you book. Many NACS cars can use J1772 chargers with the adapter that came with the car. Bring your own adapter. Hosts don’t supply them unless the listing says so.'],
        ['Can I cancel?','Yes. Cancel from My account at any time before the session. Each listing shows its cancellation window, and cancelling frees the hours for other drivers.'],
        ['Who checks the chargers?','A Wattperch moderator reviews every new or edited listing before it appears, and acts on reports from drivers. Moderation isn’t an electrical inspection, so hosts remain responsible for safe, permitted installations.'],
        ['How are reviews collected?','Only drivers with a completed session can leave a review, and a moderator approves each one before it’s published.']
    ];
}
