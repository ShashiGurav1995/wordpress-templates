<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function lvt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('levelwend',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('levelwend',lvt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
    if(defined('LVW_FEATURES'))wp_add_inline_script('levelwend','window.LVW='.wp_json_encode([
        'features'=>array_map(fn($f)=>$f[0],LVW_FEATURES),
        'units'=>array_map(fn($u)=>[$u[0],$u[1],$u[3]],LVW_UNITS),
        'compare'=>lvw_url('compare'),'services'=>lvw_url('services'),
    ],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).';','before');
});
add_action('wp_head',function(){
    // Lets the stylesheet hide scroll-reveal content only when the script that reveals it can run.
    echo '<script>document.documentElement.classList.add("js")</script>';
    echo '<link rel="preload" href="'.esc_url(lvt_asset('atkinson-next.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
function lvt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    if(!isset($icons[$name]) && defined('WP_DEBUG') && WP_DEBUG)trigger_error('Levelwend: missing icon '.$name,E_USER_NOTICE);
    return '<svg aria-hidden="true" focusable="false" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function lvt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>"><img width="40" height="40" src="<?=esc_url(lvt_asset('mark.svg'))?>" alt=""><span>Levelwend</span></a>
<?php }
function lvt_nonce($mode=''){
    wp_nonce_field('lvw_market','lvw_nonce',false);
    if($mode)echo '<input type="hidden" name="lvw_action" value="'.esc_attr($mode).'">';
}
function lvt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'L',0,1).mb_substr($parts[1]??'',0,1));
}
function lvt_avatar($uid,$size=48){
    $photo=lvw_provider_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $tones=['#1F6B4F','#16213A','#9A3412','#3B4F8C','#5B4636','#0F5E6E'];
    return '<span class="avatar mono" style="--tone:'.$tones[$uid%6].';--s:'.$size.'px" aria-hidden="true">'.esc_html(lvt_initials(lvw_business($uid))).'</span>';
}
function lvt_stars($id,$provider=false){
    [$score,$count]=$provider?lvw_provider_rating($id):lvw_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    return '<span class="rating" role="img" aria-label="'.esc_attr($label).'">'.lvt_icon('star',15).'<b>'.esc_html($count?$score:'New').'</b>'.($count?'<span>('.(int)$count.')</span>':'').'</span>';
}
function lvt_accuracy($id,$long=false){
    [$pct,$n]=lvw_accuracy($id);
    if(!$n)return '';
    return '<span class="accuracy" title="Reviewers who said the access details were accurate">'.lvt_icon('ruler',15).'<b>'.$pct.'%</b> '.($long?'of travellers said the access details were accurate':'access accurate').'</span>';
}
function lvt_unit($p,$n=1){ return lvw_unit_word(lvw_unit($p),$n); }
function lvt_price($p,$from=false){
    return '<span class="price">'.($from?'<small>from</small> ':'').'<b>'.esc_html(lvw_money(lvw_meta($p,'price'))).'</b> <span>per '.esc_html(lvt_unit($p)).'</span></span>';
}
// Measured access facts as [icon, label, value]: what travellers compare before anything else.
function lvt_measures($p){
    $out=[];
    if($d=(int)lvw_meta($p,'door_cm'))$out[]=['move-horizontal','Narrowest door',$d.' cm'];
    if(lvw_meta($p,'steps')!=='')$out[]=['footprints','Steps on the route',(string)(int)lvw_meta($p,'steps')];
    if($b=(int)lvw_meta($p,'bed_cm'))$out[]=['move-vertical','Bed height',$b.' cm'];
    if($k=(int)lvw_meta($p,'chair_kg'))$out[]=['scale',in_array(lvw_meta($p,'cat'),['equipment'],true)?'User weight limit':'Ramp or lift limit',$k.' kg'];
    return $out;
}
function lvt_measure_line($p){
    $bits=[];
    foreach(lvt_measures($p) as [$icon,$label,$value]){
        $bits[]='<span title="'.esc_attr($label).'">'.lvt_icon($icon,14).'<span class="sr">'.esc_html($label).': </span>'.esc_html($label==='Steps on the route'?($value==='0'?'0 steps':$value.' steps'):$value).'</span>';
    }
    return $bits?'<p class="measure">'.implode('',$bits).'</p>':'';
}
function lvt_feature_icons($p,$limit=5){
    $f=lvw_features($p);
    $shown=array_slice($f,0,$limit);
    $html='<ul class="feature-icons" aria-label="Access features">';
    foreach($shown as $k)$html.='<li title="'.esc_attr(LVW_FEATURES[$k][0]).'">'.lvt_icon(LVW_FEATURES[$k][1],16).'<span class="sr">'.esc_html(LVW_FEATURES[$k][0]).'</span></li>';
    if(count($f)>$limit)$html.='<li class="more">+'.(count($f)-$limit).'<span class="sr"> more features</span></li>';
    return $html.'</ul>';
}
// Data the access-profile script reads to mark which cards fit the traveller.
function lvt_fit_attrs($p){
    return 'data-features="'.esc_attr(implode(',',lvw_features($p))).'" data-door="'.(int)lvw_meta($p,'door_cm').'"';
}
function lvt_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=lvt_icon('heart',19)?></button>
<?php }
function lvt_compare_button($p){ ?>
<button type="button" class="compare-toggle" data-compare="<?=(int)$p->ID?>" data-title="<?=esc_attr($p->post_title)?>" data-img="<?=esc_url(lvw_media($p))?>" aria-pressed="false"><?=lvt_icon('scale',15)?><span>Compare</span></button>
<?php }
function lvt_card($p,$i=0){
    $uid=(int)$p->post_author;
    [$label,$icon]=lvw_cat($p);
    ?>
<article class="card" data-id="<?=(int)$p->ID?>" <?=lvt_fit_attrs($p)?> style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url(get_permalink($p))?>">
        <div class="cover">
            <img src="<?=esc_url(lvw_media($p))?>" width="480" height="360" alt="" <?=$i>3?'loading="lazy"':''?>>
            <span class="tag"><?=lvt_icon($icon,14)?><?=esc_html($label)?></span>
            <?php if(lvw_meta($p,'access_checked')):?><span class="checked-pill"><?=lvt_icon('badge-check',14)?>Access checked</span><?php endif?>
        </div>
        <div class="card-body">
            <p class="card-where"><?=lvt_icon('map-pin',14)?><?=esc_html(lvw_place($p))?><span aria-hidden="true">·</span><?=esc_html(lvw_business($uid))?></p>
            <h3><?=esc_html($p->post_title)?></h3>
            <?=lvt_measure_line($p)?>
            <div class="card-meta"><?=lvt_stars($p->ID)?><?=lvt_accuracy($p->ID)?></div>
            <div class="card-foot"><?=lvt_feature_icons($p,4)?><?=lvt_price($p)?></div>
        </div>
    </a>
    <p class="fit-badge" hidden></p>
    <div class="card-tools"><?php lvt_save_button($p); lvt_compare_button($p)?></div>
</article>
<?php }
function lvt_reviews_list($id=0,$limit=0,$rows=null){
    $rows=$rows??lvw_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews">';
    foreach($rows as $i=>$r){
        $acc=lvw_meta($r,'accuracy');?>
    <figure class="review" data-reveal style="--i:<?=(int)$i?>">
        <div class="review-top"><span class="stars" role="img" aria-label="<?=(int)lvw_meta($r,'stars')?> out of 5 stars"><?=str_repeat(lvt_icon('star',15),(int)lvw_meta($r,'stars'))?></span>
        <?php if(isset(LVW_ACCURACY[$acc])):?><span class="acc acc-<?=esc_attr($acc)?>"><?=lvt_icon($acc==='no'?'circle-alert':'ruler',14)?>Access details: <?=esc_html(strtolower(LVW_ACCURACY[$acc]))?></span><?php endif?></div>
        <blockquote><?=esc_html($r->post_content)?></blockquote>
        <figcaption><b><?=esc_html($r->post_title)?></b><?php if(!$id):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=lvw_sample($r)?'Sample review':'Completed booking, '.esc_html(get_the_date('M Y',$r))?></span></figcaption>
    </figure>
    <?php }
    echo '</div>';
}
function lvt_creds($uid){
    $creds=(array)lvw_umeta($uid,'creds');
    return array_values(array_map(fn($k)=>LVW_CREDS[$k][0],array_keys(array_intersect_key($creds,LVW_CREDS))));
}
function lvt_provider_card($uid){
    $items=lvw_provider_services($uid,'publish');
    $cats=array_unique(array_map(fn($p)=>lvw_cat($p)[0],$items));
    ?>
<a class="provider-card" href="<?=esc_url(get_author_posts_url($uid))?>" data-reveal>
    <?=lvt_avatar($uid,60)?>
    <span class="provider-body">
        <b><?=esc_html(lvw_business($uid))?></b>
        <small><?=lvt_icon('map-pin',14)?><?=esc_html(LVW_PLACES[lvw_umeta($uid,'base')][0]??'')?>, since <?=esc_html(lvw_umeta($uid,'since'))?></small>
        <small><?=esc_html(implode(', ',$cats))?></small>
        <span class="provider-meta"><?=lvt_stars($uid,true)?>
            <?php if(lvw_umeta($uid,'led')):?><span class="pill led"><?=lvt_icon('heart-handshake',14)?>Disabled-led</span><?php endif?>
            <?php if(lvw_verified($uid)):?><span class="pill ok"><?=lvt_icon('shield-check',14)?>Credentials checked</span><?php endif?></span>
    </span>
</a>
<?php }
// Low, median and high price for a set of services.
function lvt_spread($items){
    $v=array_map(fn($p)=>(float)lvw_meta($p,'price'),$items);
    sort($v);
    $n=count($v);
    if(!$n)return null;
    $mid=$n%2?$v[intdiv($n,2)]:($v[$n/2-1]+$v[$n/2])/2;
    return ['low'=>$v[0],'mid'=>$mid,'high'=>$v[$n-1],'n'=>$n];
}

/* Search and filters for /services/. Every filter is a GET parameter, so results can be shared and bookmarked. */
function lvt_filters(){
    return [
        'q'=>mb_substr(lvw_query('q'),0,60),
        'type'=>isset(LVW_CATS[lvw_query('type')])?lvw_query('type'):'',
        'where'=>isset(LVW_PLACES[lvw_query('where')])?lvw_query('where'):'',
        'needs'=>lvw_query_list('needs',array_keys(LVW_FEATURES)),
        'width'=>min(120,max(0,(int)lvw_query('width'))),
        'date'=>lvw_date(lvw_query('date'))?lvw_query('date'):'',
        'max'=>max(0,(int)lvw_query('max')),
        'rating'=>in_array(lvw_query('rating'),['4','4.5'],true)?lvw_query('rating'):'',
        'checked'=>lvw_query('checked')==='1',
        'led'=>lvw_query('led')==='1',
        'sort'=>in_array(lvw_query('sort'),['price','price-desc','rating','accuracy','newest'],true)?lvw_query('sort'):'',
    ];
}
function lvt_search($f){
    $q=mb_strtolower($f['q']);
    $out=array_filter(lvw_live(),function($p) use ($f,$q){
        if($f['type'] && lvw_meta($p,'cat')!==$f['type'])return false;
        if($f['where'] && lvw_meta($p,'place')!==$f['where'])return false;
        if(($f['needs'] || $f['width']) && !lvw_fits($p,$f['needs'],$f['width']))return false;
        if($f['date'] && (!lvw_day_open($p,$f['date']) || lvw_free($p,$f['date'])<1))return false;
        if($f['max'] && (float)lvw_meta($p,'price')>$f['max'])return false;
        if($f['rating'] && (float)lvw_rating($p->ID)[0]<(float)$f['rating'])return false;
        if($f['checked'] && !lvw_meta($p,'access_checked'))return false;
        if($f['led'] && !lvw_umeta((int)$p->post_author,'led'))return false;
        if($q){
            $hay=mb_strtolower($p->post_title.' '.$p->post_content.' '.lvw_place($p).' '.lvw_business((int)$p->post_author).' '.lvw_cat($p)[0].' '.lvw_meta($p,'statement'));
            foreach(preg_split('/\s+/',$q) as $word)if($word!=='' && !str_contains($hay,$word))return false;
        }
        return true;
    });
    $score=fn($p)=>(lvw_meta($p,'access_checked')?1:0)*2+(float)lvw_rating($p->ID)[0]*log(2+lvw_rating($p->ID)[1]);
    usort($out,match($f['sort']){
        'price'=>fn($a,$b)=>(float)lvw_meta($a,'price')<=>(float)lvw_meta($b,'price'),
        'price-desc'=>fn($a,$b)=>(float)lvw_meta($b,'price')<=>(float)lvw_meta($a,'price'),
        'rating'=>fn($a,$b)=>[(float)lvw_rating($b->ID)[0],lvw_rating($b->ID)[1]]<=>[(float)lvw_rating($a->ID)[0],lvw_rating($a->ID)[1]],
        'accuracy'=>fn($a,$b)=>lvw_accuracy($b->ID)<=>lvw_accuracy($a->ID),
        'newest'=>fn($a,$b)=>$b->ID<=>$a->ID,
        default=>fn($a,$b)=>$score($b)<=>$score($a),
    });
    return array_values($out);
}

// Titles and descriptions target "accessible travel services marketplace" plus booking, pricing, review and comparison intent.
function lvt_seo(){
    if(!defined('LVW_PAGES'))return ['',''];
    if(is_front_page())return ['Accessible Travel Services Marketplace: Adapted Stays, Transfers and Tours | Levelwend',
        'Book adapted stays, wheelchair-accessible transfers, step-free tours and mobility equipment from UK providers who publish measured door widths, step counts and access statements. Compare prices and read access-accuracy reviews.'];
    if(is_singular('lvw_service')){
        $p=get_queried_object();
        $facts=array_map(fn($m)=>strtolower($m[1]).' '.$m[2],lvt_measures($p));
        return [get_the_title().' in '.lvw_place($p).' | Levelwend',
            get_the_title().' from '.lvw_business((int)$p->post_author).' in '.lvw_place($p).'. '.lvw_money(lvw_meta($p,'price')).' per '.lvt_unit($p).'.'.($facts?' Measured: '.implode(', ',$facts).'.':'').' See dates, access details and traveller reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        $place=LVW_PLACES[lvw_umeta($u->ID,'base')][0]??'';
        return [lvw_business($u->ID).', accessible travel provider in '.$place.' | Levelwend','Book accessible travel services from '.lvw_business($u->ID).' in '.$place.'. See measured access details, prices, credentials and traveller reviews.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'services'=>['Find and Book Accessible Travel Services in the UK | Levelwend','Search adapted stays, wheelchair-accessible taxis, step-free and BSL tours, mobility scooter and beach wheelchair hire, travel assistants and adaptive activities. Filter by your access needs and door width.'],
        'destinations'=>['Accessible Travel Destinations in the UK: Bath, Edinburgh, London and More | Levelwend','Where to go for step-free, accessible UK breaks: services, typical prices and access features in Bath, Brighton, Cardiff, Cornwall, Edinburgh, the Lake District, London and York.'],
        'providers'=>['Accessible Travel Providers and Disabled-Led Businesses | Levelwend','Meet the UK providers behind accessible stays, transfers, tours and equipment hire, with checked credentials, reply times and traveller ratings.'],
        'prices'=>['How Much Does Accessible Travel Cost? UK Price Guide | Levelwend','Typical UK prices for adapted stays per night, accessible taxi transfers, step-free tours, mobility scooter and beach wheelchair hire, travel assistants and trip planning.'],
        'compare'=>['Compare Accessible Travel Services Side by Side | Levelwend','Compare accessible travel services by price, door width, steps, access features, ratings and how accurate travellers found the access details.'],
        'reviews'=>['Accessible Travel Reviews from Disabled Travellers | Levelwend','Reviews from travellers who completed a booking, with star ratings and whether the access details matched what they found.'],
        'how-booking-works'=>['How to Book Accessible Travel Services | Levelwend','How booking requests, custom offers, payment, cancellations and access checks work on Levelwend, the accessible travel marketplace.'],
        'list-your-service'=>['List Your Accessible Travel Service | Levelwend','List adapted accommodation, accessible transport, tours, equipment hire or travel assistance on Levelwend. Publish measured access details and take booking requests.'],
    ];
    return $pages[$slug]??[get_the_title().' | Levelwend',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=lvt_seo();
    return is_404()?'Page not found | Levelwend':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('LVW_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('lvw_service') && lvw_sample(get_queried_object_id()))
        || (is_author() && lvw_umeta(get_queried_object_id(),'sample'));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('LVW_PAGES'))return;
    [$title,$description]=lvt_seo();
    echo '<link rel="icon" href="'.esc_url(lvt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#16213A">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('lvw_service')?lvw_media(get_queried_object()):lvt_asset('og.png');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    foreach(['og:type'=>'website','og:site_name'=>'Levelwend','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Levelwend','url'=>home_url('/'),'logo'=>lvt_asset('mark.svg'),'areaServed'=>'United Kingdom'];
        $graph[]=['@type'=>'WebSite','name'=>'Levelwend','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>lvw_url('services').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('lvw_service')){
        $p=get_queried_object();
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Levelwend','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>lvw_cat($p)[0],'item'=>lvw_url('services',['type'=>lvw_meta($p,'cat')])],
            ['@type'=>'ListItem','position'=>3,'name'=>$p->post_title]
        ]];
        // Fictional sample services never reach structured data.
        if(!lvw_sample($p)){
            $node=['@type'=>'Service','name'=>$p->post_title,'serviceType'=>lvw_cat($p)[0],'description'=>wp_strip_all_tags($p->post_content),'image'=>lvw_media($p),
                'provider'=>['@type'=>'LocalBusiness','name'=>lvw_business((int)$p->post_author),'url'=>get_author_posts_url($p->post_author)],
                'areaServed'=>['@type'=>'Place','name'=>lvw_place($p).', United Kingdom'],
                'offers'=>['@type'=>'Offer','price'=>number_format((float)lvw_meta($p,'price'),2,'.',''),'priceCurrency'=>'GBP','url'=>get_permalink($p),
                    'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>number_format((float)lvw_meta($p,'price'),2,'.',''),'priceCurrency'=>'GBP','unitText'=>lvt_unit($p)]],
                'additionalProperty'=>array_map(fn($m)=>['@type'=>'PropertyValue','name'=>$m[1],'value'=>$m[2]],lvt_measures($p))];
            [$rating,$count]=lvw_rating($p->ID);
            if($count)$node['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$node;
        }
    }
    if(is_author() && !lvw_umeta(get_queried_object_id(),'sample')){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'LocalBusiness','name'=>lvw_business($u->ID),'description'=>lvw_umeta($u->ID,'story'),'url'=>get_author_posts_url($u->ID),
            'address'=>['@type'=>'PostalAddress','addressLocality'=>LVW_PLACES[lvw_umeta($u->ID,'base')][0]??'','addressCountry'=>'GB']]];
    }
    if(is_page('how-booking-works')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],lvt_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function lvt_faq(){
    return [
        ['How do I pay?','You see the total before you send a request. Once the provider confirms, you pay them directly using the method you agree in messages. Levelwend doesn’t take card payments or charge travellers a fee in this first version.'],
        ['Are my dates held while I wait?','Yes. A booking request holds the places you asked for. If the provider declines, or you cancel, they’re released straight away.'],
        ['What does “Access checked” mean?','A Levelwend moderator has confirmed the measurements and features with the provider, for example from photos of a tape measure in each doorway or a video call. It isn’t an inspection, so read the access statement and ask about anything that matters to you.'],
        ['What is a custom offer?','If you ask a question, the provider can reply with an offer for your dates at a price they set, for example for a longer stay or a group. Accepting it confirms the booking straight away.'],
        ['Can I cancel?','You can cancel a request while it’s waiting, and a confirmed booking up to the day before it starts. Agree any refund of money you’ve already paid with the provider in messages.'],
        ['How do reviews work?','Only travellers with a completed booking can review it, once. They rate the service and say whether the access details were accurate. A moderator approves each review before it appears.'],
        ['Who checks the providers?','Every provider declares public liability insurance. Transfer firms also need a private hire operator licence, and travel assistants an enhanced DBS check. A moderator checks these before a provider shows “Credentials checked”.'],
    ];
}
