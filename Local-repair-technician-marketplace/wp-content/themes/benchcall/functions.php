<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
    // The theme prints its own canonical link, also for technician pages.
    remove_action('wp_head','rel_canonical');
});
function bct_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('benchcall',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('benchcall',bct_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    foreach(['bricolage.woff2','public-sans.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(bct_asset($f)).'" as="font" type="font/woff2" crossorigin>';
},1);
function bct_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function bct_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Benchcall home"><img width="38" height="38" src="<?=esc_url(bct_asset('mark.svg'))?>" alt=""><span>bench<b>call</b></span></a>
<?php }
function bct_nonce($mode=''){
    wp_nonce_field('bcl_market','bcl_nonce',false);
    if($mode)echo '<input type="hidden" name="bcl_action" value="'.esc_attr($mode).'">';
}
function bct_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'B',0,1).mb_substr($parts[1]??'',0,1));
}
function bct_avatar($uid,$size=44){
    $name=get_the_author_meta('display_name',$uid);
    $photo=bcl_tech_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $tone=['signal','ink','teal','volt','plum','sky'][$uid%6];
    return '<span class="avatar mono t-'.$tone.'" style="width:'.$size.'px;height:'.$size.'px;font-size:'.round($size*.38).'px" aria-hidden="true">'.esc_html(bct_initials($name)).'</span>';
}
function bct_stars($id,$tech=false){
    [$score,$count]=$tech?bcl_tech_rating($id):bcl_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" aria-label="'.esc_attr($label).'">'.bct_icon('star',15).'<b aria-hidden="true">'.esc_html($count?$score:'New').'</b>'.($count?'<span aria-hidden="true">('.(int)$count.')</span>':'').'</span>';
}
function bct_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=bct_icon('heart',20)?></button>
<?php }
// Formats a stored Y-m-d date in the site timezone. strtotime() would read it as UTC midnight, the evening before in Austin.
function bct_day($ymd,$format){
    $d=bcl_date($ymd);
    return $d?$d->format($format):'';
}
function bct_verified($uid){
    return (bool)get_user_meta($uid,'bcl_verified',true);
}
function bct_badges($uid,$size=15){
    $out='';
    if(bcl_top_bench($uid))$out.='<span class="badge-top" title="Top Bench: certification checked, 20+ reviews, 4.9 average">'.bct_icon('thumbs-up',$size).'<span>Top Bench</span></span>';
    if(bct_verified($uid))$out.='<span class="vbadge" title="Certification checked by Benchcall">'.bct_icon('badge-check',$size).'<span class="sr">Certification checked</span></span>';
    return $out;
}
function bct_hours($h){
    $h=(float)$h;
    return $h<1?round($h*60).' min':rtrim(rtrim(number_format($h,1),'0'),'.').' h';
}
function bct_card($p,$i=0,$context=[]){
    $url=add_query_arg(urlencode_deep($context),get_permalink($p));
    $tech=(int)$p->post_author;
    $cat=bcl_meta($p,'category');
    ?>
<article class="card" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url($url)?>">
        <div class="cover">
            <img src="<?=esc_url(bcl_media($p))?>" width="480" height="320" alt="<?=esc_attr($p->post_title.', '.strtolower($cat).' repair')?>" <?=$i>3?'loading="lazy"':''?>>
            <span class="tag cat"><?=bct_icon(BCL_CATEGORIES[$cat]??'wrench',14)?><?=esc_html($cat)?></span>
            <?php if(bcl_meta($p,'instant')):?><span class="tag instant"><?=bct_icon('zap',14)?>Instant book</span><?php endif?>
        </div>
        <div class="card-body">
            <div class="card-tech"><?=bct_avatar($tech,28)?><span><?=esc_html(get_the_author_meta('display_name',$tech))?></span><?=bct_badges($tech,14)?><?php bct_stars($p->ID)?></div>
            <h3><?=esc_html($p->post_title)?></h3>
            <ul class="card-modes" aria-label="Ways to repair"><?php foreach((array)bcl_meta($p,'modes') as $m):?><li title="<?=esc_attr($m)?>"><?=bct_icon(BCL_MODES[$m]??'wrench',15)?><span class="sr"><?=esc_html($m)?></span></li><?php endforeach?><li class="warranty"><?=bct_icon('shield-check',15)?><?=(int)bcl_meta($p,'warranty')?>-day warranty</li></ul>
        </div>
        <div class="stub">
            <span class="stub-label">from</span>
            <b><?=esc_html(bcl_money(bcl_meta($p,'price')))?></b><span class="per">/device</span>
            <?php if((float)bcl_meta($p,'multi_price')):?><span class="stub-multi"><?=esc_html(bcl_money(bcl_meta($p,'multi_price')))?> from <?=BCL_MULTI_FROM?></span><?php endif?>
        </div>
    </a>
    <?php bct_save_button($p)?>
</article>
<?php }
function bct_review($r,$with_listing){ ?>
<figure class="review">
    <div class="stars" role="img" aria-label="<?=(int)bcl_meta($r,'stars')?> out of 5 stars"><?=str_repeat(bct_icon('star',15),(int)bcl_meta($r,'stars'))?></div>
    <blockquote><?=esc_html($r->post_content)?></blockquote>
    <figcaption><b><?=esc_html($r->post_title)?></b><?php if($with_listing):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=bcl_sample($r)?'Sample review':'Confirmed repair'?></span></figcaption>
</figure>
<?php }
function bct_reviews_list($id=0,$limit=0){
    $rows=bcl_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews" data-reveal>';
    foreach($rows as $r)bct_review($r,!$id);
    echo '</div>';
}
function bct_window_select($name,$selected,$allowed=null){
    echo '<select name="'.esc_attr($name).'">';
    foreach(BCL_WINDOWS as $k=>[$h,$label]){
        if($allowed!==null && !in_array($k,$allowed,true))continue;
        echo '<option value="'.esc_attr($k).'" '.selected($k,$selected,false).'>'.esc_html($label).'</option>';
    }
    echo '</select>';
}
// Where a listing's price sits between the lowest and highest listed price in its category: [low, median, high, position 0..1, % vs median].
function bct_price_check($p){
    $prices=bcl_category_prices()[bcl_meta($p,'category')]??[];
    $price=(float)bcl_meta($p,'price');
    if(count($prices)<2)return null;
    $low=min($prices);$high=max($prices);$median=bcl_median($prices);
    return [$low,$median,$high,$high>$low?($price-$low)/($high-$low):.5,$median?round(($price-$median)/$median*100):0];
}

// Titles and descriptions target "local repair technician" plus booking, pricing, reviews and comparison intent.
function bct_seo(){
    if(!defined('BCL_PAGES'))return ['',''];
    if(is_front_page())return ['Book Local Repair Technicians in Austin: Phones, Laptops, Appliances | Benchcall',
        'Book independent repair technicians in Austin for phones, laptops, appliances, consoles, bikes and espresso machines. Compare prices per device, warranties and reviews, then pick a time window.'];
    if(is_singular('bcl_service')){
        $p=get_queried_object();
        $tech=get_the_author_meta('display_name',$p->post_author);
        return [get_the_title().' in Austin by '.$tech.' | Benchcall',
            'Book '.$tech.' for '.strtolower(bcl_meta($p,'category')).' repair in Austin from '.bcl_money(bcl_meta($p,'price')).' per device, with a '.(int)bcl_meta($p,'warranty').'-day repair warranty. See open times, what’s covered and customer reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [$u->display_name.', repair technician in Austin | Benchcall','Repair listings, prices, certification and customer reviews for '.$u->display_name.', an independent repair technician working in Austin through Benchcall.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'repairs'=>['Find a Repair Technician Near You in Austin | Benchcall','Search Austin repair technicians by device, date, time window, neighborhood, warranty and price per device. Many listings offer instant booking and same-day fixes.'],
        'pricing'=>['Repair Prices in Austin: Phone, Laptop and Appliance Repair Costs | Benchcall','How much does a repair cost in Austin? Live low, median and high prices per device by category, callout fees, multi-device prices and warranties.'],
        'compare'=>['Local Repair Technician vs Brand Service vs Mail-in vs DIY | Benchcall','Compare a local repair technician with brand service centers, mail-in repair and fixing it yourself on cost, turnaround, warranty and data safety.'],
        'reviews'=>['Repair Technician Reviews from Austin Customers | Benchcall','Read reviews from customers who confirmed their repair worked: phone, laptop, appliance, audio, console, bike, watch and espresso repairs.'],
        'how-it-works'=>['How Booking a Repair Technician Works: Quotes, Warranty, Payment | Benchcall','How Benchcall works: book a time window or ask for a quote, what happens after the technician accepts, confirming the repair, warranties and cancellations.'],
        'fix-with-us'=>['Become a Repair Technician on Benchcall: Set Your Prices and Hours | Benchcall','List your repair services on Benchcall, set your price per device, callout fee and working hours, accept the jobs you want and estimate your monthly earnings.'],
    ];
    return $pages[$slug]??[get_the_title().' | Benchcall',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=bct_seo();
    return is_404()?'Page not found | Benchcall':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('BCL_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('bcl_service') && bcl_sample(get_queried_object_id()))
        || (is_author() && bcl_tech_sample(get_queried_object_id()));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('BCL_PAGES'))return;
    [$title,$description]=bct_seo();
    echo '<link rel="icon" href="'.esc_url(bct_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#13233F">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('bcl_service')?bcl_media(get_queried_object()):bct_asset('bench.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    if(!is_404() && empty($_GET))echo '<link rel="canonical" href="'.esc_url($url).'">';
    foreach(['og:type'=>'website','og:site_name'=>'Benchcall','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Benchcall','url'=>home_url('/'),'logo'=>bct_asset('mark.svg'),'areaServed'=>BCL_CITY];
        $graph[]=['@type'=>'WebSite','name'=>'Benchcall','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>bcl_url('repairs').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('bcl_service')){
        $p=get_queried_object();
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Benchcall','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>'Find a repair technician','item'=>bcl_url('repairs')],
            ['@type'=>'ListItem','position'=>3,'name'=>bcl_meta($p,'category'),'item'=>bcl_url('repairs',['category'=>bcl_meta($p,'category')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        if(!bcl_sample($p)){
            $price=number_format((float)bcl_meta($p,'price'),2,'.','');
            $service=['@type'=>'Service','name'=>$p->post_title,'serviceType'=>bcl_meta($p,'category').' repair','url'=>get_permalink($p),'image'=>bcl_media($p),
                'description'=>wp_strip_all_tags($p->post_content),'areaServed'=>array_map(fn($a)=>['@type'=>'Place','name'=>$a.', '.BCL_CITY],(array)bcl_meta($p,'areas')),
                'provider'=>['@type'=>'Person','name'=>get_the_author_meta('display_name',$p->post_author),'url'=>get_author_posts_url($p->post_author),'jobTitle'=>'Repair technician'],
                'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>$price,
                    'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>$price,'priceCurrency'=>'USD','unitText'=>'device'],
                    'warranty'=>['@type'=>'WarrantyPromise','durationOfWarranty'=>['@type'=>'QuantitativeValue','value'=>(int)bcl_meta($p,'warranty'),'unitCode'=>'DAY']]]];
            [$rating,$count]=bcl_rating($p->ID);
            if($count)$service['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$service;
        }
    }
    if(is_author() && !bcl_tech_sample(get_queried_object_id())){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Person','name'=>$u->display_name,'jobTitle'=>'Repair technician','description'=>get_user_meta($u->ID,'bcl_bio',true),'url'=>get_author_posts_url($u->ID)]];
    }
    if(is_page('how-it-works') || is_page('pricing')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],is_page('pricing')?bct_price_faq():bct_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function bct_faq(){
    return [
        ['How do I pay the technician?','Benchcall shows the estimated total before you send a request. In this first version you pay the technician directly, after the repair, using the method you agree in messages. Benchcall doesn’t take card payments or a commission yet.'],
        ['What’s the difference between a booking request and a quote?','A booking request asks for a listed repair in a time window the technician has open. If your fault isn’t listed, you have several devices or you need another time, ask a question instead. The technician can reply with a custom quote you accept in one click.'],
        ['Who sees my address?','Only the technician, and only once they accept your job or you accept their quote. You only give an address for at-home repairs and pickups. Listings show the neighborhoods a technician covers, never your street.'],
        ['How does the repair warranty work?','Each listing states its warranty. When the technician marks the job repaired, you check the device and confirm it works. The warranty starts that day and is shown in your job. If the fault comes back, message the technician from the same job.'],
        ['What if the device still isn’t fixed?','Choose “It’s still faulty” instead of confirming. The job goes back to open, and you can agree next steps with the technician in the same conversation.'],
        ['Can I cancel?','Yes, from My account at any time before the time window. Each listing shows its cancellation window. Cancelling frees the time for other customers.'],
        ['Who checks the technicians?','A Benchcall moderator reviews every new or edited listing before it appears, checks the certification a technician states when they can, and acts on reports. Moderation isn’t a skills test or a background check.'],
        ['How are reviews collected?','Only customers who confirmed their repair works can leave a review, and a moderator approves each one before it’s published.']
    ];
}
function bct_price_faq(){
    return [
        ['How much does a phone screen repair cost in Austin?','On Benchcall, phone repairs are listed per device, usually with parts included. The table on this page shows the current lowest, median and highest price for each category.'],
        ['What is a callout fee?','A flat fee some technicians charge to travel to you, or to pick up and return your device. It’s added once per job, not per device, and it’s shown in the booking total. Drop-off at the bench and video diagnosis have no callout fee.'],
        ['Are parts included?','Phone, console and laptop upgrade listings usually include parts. Appliance and audio listings usually price the labor and quote any part before fitting it. Each listing says which.'],
        ['Do several devices cost less?','Many technicians offer a multi-device price from '.BCL_MULTI_FROM.' devices in one job. It appears on the listing and in the booking total.'],
        ['Is diagnosis free?','On listings marked “Free diagnosis”, yes: if you decide not to go ahead after the technician finds the fault, you don’t pay for the visit time beyond any callout fee.'],
        ['Is a repair worth it compared with buying new?','Usually, if the repair costs less than half the price of a comparable replacement and the device is otherwise in good shape. Technicians on Benchcall are asked to tell you when it isn’t.']
    ];
}
