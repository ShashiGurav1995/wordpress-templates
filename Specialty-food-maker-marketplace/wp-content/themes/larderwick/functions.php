<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function lwt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('larderwick',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('larderwick',lwt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(lwt_asset('young-serif.woff2')).'" as="font" type="font/woff2" crossorigin>';
    echo '<link rel="preload" href="'.esc_url(lwt_asset('schibsted.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
function lwt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function lwt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Larderwick home"><img width="36" height="40" src="<?=esc_url(lwt_asset('mark.svg'))?>" alt=""><span>larderwick</span></a>
<?php }
function lwt_nonce($mode=''){
    wp_nonce_field('lwk_market','lwk_nonce',false);
    if($mode)echo '<input type="hidden" name="lwk_action" value="'.esc_attr($mode).'">';
}
function lwt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'L',0,1).mb_substr($parts[1]??'',0,1));
}
function lwt_avatar($uid,$size=48){
    $photo=lwk_maker_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $tones=['#9E2350','#3F6134','#B8741A','#5B3A6B','#2F5E66','#8A4B2A'];
    return '<span class="avatar mono" style="--tone:'.$tones[$uid%6].';--s:'.$size.'px" aria-hidden="true">'.esc_html(lwt_initials(lwk_kitchen($uid))).'</span>';
}
function lwt_stars($id,$maker=false){
    [$score,$count]=$maker?lwk_maker_rating($id):lwk_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" role="img" aria-label="'.esc_attr($label).'">'.lwt_icon('star',14).'<b>'.esc_html($count?$score:'New').'</b>'.($count?'<span>('.(int)$count.')</span>':'').'</span>';
}
function lwt_cat($p){ return LWK_CATEGORIES[lwk_meta($p,'cat')][0]??''; }
// Each category has a tone for its jar contents on the batch board and gauges.
function lwt_tone($cat){
    return ['cheese'=>'#EBCB76','cured'=>'#8E3B3B','preserves'=>'#9E2350','heat'=>'#D0532E','sweet'=>'#D99A1E','bakery'=>'#C28E52','chocolate'=>'#4A2C24','pantry'=>'#6F8F3A'][$cat]??'#9E2350';
}
function lwt_per_oz($p){
    $v=lwk_per_oz($p);
    return $v?'$'.number_format($v,2).' per oz':'';
}
// "$1.13 to $1.50" or a single price when the range has one value.
function lwt_range($low,$high,$fmt=null){
    $fmt=$fmt?:fn($v)=>'$'.number_format($v,2);
    return round($low,2)==round($high,2)?$fmt($low):$fmt($low).' to '.$fmt($high);
}
// The jar gauge shows how much of the batch is still available.
function lwt_gauge($p,$big=false){
    $size=max(1,(int)lwk_meta($p,'batch_size'));
    $left=min($size,lwk_left($p));
    $pct=round($left/$size*100);
    $low=$left>0 && $left<=max(3,(int)($size*.15));
    ?>
<div class="gauge<?=$big?' big':''?><?=$low?' low':''?>" data-size="<?=$size?>" style="--level:<?=$pct?>%;--tone:<?=esc_attr(lwt_tone(lwk_meta($p,'cat')))?>">
    <span class="gauge-bar" aria-hidden="true"><i></i></span>
    <span class="gauge-text"><?php if($left):?><b data-left><?=$left?></b> of <?=$size?> left<?php else:?><b>Sold out</b><?php endif?><?php if($big):?> in batch <?=esc_html(lwk_meta($p,'batch'))?><?php endif?></span>
</div>
<?php }
function lwt_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=lwt_icon('heart',19)?></button>
<?php }
function lwt_compare_button($p){
    if(lwk_is_tasting($p))return; ?>
<button type="button" class="compare-toggle" data-compare="<?=(int)$p->ID?>" data-title="<?=esc_attr($p->post_title)?>" data-img="<?=esc_url(lwk_media($p))?>" aria-pressed="false"><?=lwt_icon('scale',15)?><span>Compare</span></button>
<?php }
function lwt_card($p,$i=0){
    $tasting=lwk_is_tasting($p);
    $maker=(int)$p->post_author;
    ?>
<article class="card<?=$tasting?' is-tasting':''?>" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url(get_permalink($p))?>">
        <div class="cover">
            <img src="<?=esc_url(lwk_media($p))?>" width="480" height="360" alt="<?=esc_attr($p->post_title.' from '.lwk_kitchen($maker))?>" <?=$i>3?'loading="lazy"':''?>>
            <?php if($tasting):?><span class="tag"><?=lwt_icon('calendar',13)?><?=esc_html(lwk_meta($p,'duration'))?> min, up to <?=(int)lwk_meta($p,'seats')?> guests</span>
            <?php elseif((float)lwk_meta($p,'wholesale')):?><span class="tag quiet"><?=lwt_icon('box',13)?>Wholesale cases</span><?php endif?>
        </div>
        <p class="card-maker"><?=esc_html(lwk_kitchen($maker))?>, <?=esc_html(lwk_meta($p,'town'))?></p>
        <h3><?=esc_html($p->post_title)?></h3>
        <div class="card-price">
            <b><?=esc_html(lwk_money(lwk_meta($p,'price')))?></b>
            <span><?=$tasting?'a seat':esc_html(lwk_meta($p,'unit'))?></span>
            <?php lwt_stars($p->ID)?>
        </div>
    </a>
    <?php if($tasting):
        $next=array_filter(lwk_sessions($p,3));?>
        <p class="card-next"><?=$next?'Next: '.esc_html(lwk_date_label(array_key_first($next))).', '.(int)reset($next).' seats left':'No open sessions in the next 60 days'?></p>
    <?php else: lwt_gauge($p); endif?>
    <div class="card-tools"><?php lwt_save_button($p); lwt_compare_button($p)?></div>
</article>
<?php }
function lwt_reviews_list($id=0,$limit=0){
    $rows=lwk_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews">';
    foreach($rows as $r){ ?>
    <figure class="review">
        <div class="stars" role="img" aria-label="<?=(int)lwk_meta($r,'stars')?> out of 5 stars"><?=str_repeat(lwt_icon('star',14),(int)lwk_meta($r,'stars'))?></div>
        <blockquote><?=esc_html($r->post_content)?></blockquote>
        <figcaption><b><?=esc_html($r->post_title)?></b><?php if(!$id):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=lwk_sample($r)?'Sample review':'Verified order'?></span></figcaption>
    </figure>
    <?php }
    echo '</div>';
}
function lwt_maker_card($uid){
    $items=lwk_maker_items($uid,'publish');
    $cats=array_unique(array_map('lwt_cat',$items));
    ?>
<a class="maker-card" href="<?=esc_url(get_author_posts_url($uid))?>">
    <?=lwt_avatar($uid,56)?>
    <span class="maker-body">
        <b><?=esc_html(lwk_kitchen($uid))?></b>
        <small><?=esc_html(lwk_umeta($uid,'town'))?>, since <?=esc_html(lwk_umeta($uid,'since'))?></small>
        <small><?=esc_html(implode(', ',$cats))?></small>
        <span class="maker-meta"><?php lwt_stars($uid,true)?><?php if(lwk_umeta($uid,'verified')):?><span class="checked"><?=lwt_icon('badge-check',14)?>Licence checked</span><?php endif?></span>
    </span>
</a>
<?php }
// Low, median and high price per ounce for a set of listings, for the price guide.
function lwt_spread($items){
    $v=array_values(array_filter(array_map('lwk_per_oz',$items)));
    sort($v);
    $n=count($v);
    if(!$n)return null;
    $mid=$n%2?$v[intdiv($n,2)]:($v[$n/2-1]+$v[$n/2])/2;
    return ['low'=>$v[0],'mid'=>$mid,'high'=>$v[$n-1],'n'=>$n];
}

// Search titles and descriptions target "specialty food maker marketplace" plus booking, pricing, reviews and comparison intent.
function lwt_seo(){
    if(!defined('LWK_PAGES'))return ['',''];
    $region='Hudson Valley';
    if(is_front_page())return ['Specialty Food Maker Marketplace in the Hudson Valley, NY | Larderwick',
        'Order small-batch cheese, jam, ferments, honey and bread from licensed Hudson Valley makers, or book a tasting in their kitchens. Compare prices and read buyer reviews.'];
    if(is_singular('lwk_item')){
        $p=get_queried_object();
        $maker=lwk_kitchen((int)$p->post_author);
        if(lwk_is_tasting($p))return [get_the_title().' in '.lwk_meta($p,'town').', NY: Book a Seat | Larderwick',
            'Book '.get_the_title().' with '.$maker.' in '.lwk_meta($p,'town').'. '.lwk_money(lwk_meta($p,'price')).' a seat, '.lwk_meta($p,'duration').' minutes. See dates and guest reviews.'];
        return [get_the_title().' from '.$maker.', '.lwk_meta($p,'town').' | Larderwick',
            get_the_title().', '.lwk_meta($p,'unit').' for '.lwk_money(lwk_meta($p,'price')).' from '.$maker.' in '.lwk_meta($p,'town').', NY. Small batch, with ingredients, pickup days and buyer reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [lwk_kitchen($u->ID).', food maker in '.lwk_umeta($u->ID,'town').', NY | Larderwick','Shop small-batch food from '.lwk_kitchen($u->ID).' in '.lwk_umeta($u->ID,'town').'. See prices, pickup days, tastings and buyer reviews.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'shop'=>['Shop Small-Batch Food from '.$region.' Makers | Larderwick','Search cheese, charcuterie, jam, hot sauce, ferments, honey, maple, bread and chocolate from licensed '.$region.' makers. Filter by town, diet, price and pickup.'],
        'tastings'=>['Book Food Tastings and Cooking Classes in the '.$region.' | Larderwick','Book cheese cave tastings, sourdough classes and fermentation workshops in makers’ kitchens across the '.$region.'. See dates, seats left and prices.'],
        'makers'=>['Specialty Food Makers in the '.$region.', NY | Larderwick','Meet licensed cheesemakers, bakers, picklers, beekeepers and chocolate makers across the '.$region.'. Browse their stories, licences and reviews.'],
        'prices'=>['Specialty Food Prices in the '.$region.': Price per Ounce Guide | Larderwick','What small-batch cheese, honey, jam, hot sauce and charcuterie cost from '.$region.' makers, with low, typical and high prices per ounce.'],
        'compare'=>['Compare '.$region.' Food Makers by Price, Ingredients and Ratings | Larderwick','Compare small-batch foods side by side: price per ounce, pack size, ingredients, allergens, pickup options and buyer ratings.'],
        'reviews'=>['Specialty Food Maker Reviews from '.$region.' Buyers | Larderwick','Read reviews from buyers who ordered and picked up food, or attended tastings, through Larderwick.'],
        'how-it-works'=>['How Ordering from Local Food Makers Works | Larderwick','How to order, book and pay for small-batch food from '.$region.' makers on Larderwick, how pickup works, and how we check makers.'],
        'sell'=>['Sell Your Small-Batch Food in the '.$region.' | Larderwick','List your jam, cheese, ferments, bread or tastings on Larderwick. Set batch sizes and pickup days, take orders, and estimate your monthly takings.'],
        'wholesale'=>['Wholesale Local Specialty Food for Shops and Cafés | Larderwick','Verified shops, cafés and restaurants order '.$region.' cheese, honey, ferments and more by the case at wholesale prices.'],
    ];
    return $pages[$slug]??[get_the_title().' | Larderwick',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=lwt_seo();
    return is_404()?'Page not found | Larderwick':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('LWK_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('lwk_item') && lwk_sample(get_queried_object_id()))
        || (is_author() && lwk_umeta(get_queried_object_id(),'sample'));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('LWK_PAGES'))return;
    [$title,$description]=lwt_seo();
    echo '<link rel="icon" href="'.esc_url(lwt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#2A1730">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('lwk_item')?lwk_media(get_queried_object()):lwt_asset('shelf.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    foreach(['og:type'=>'website','og:site_name'=>'Larderwick','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Larderwick','url'=>home_url('/'),'logo'=>lwt_asset('mark.svg'),'areaServed'=>LWK_REGION];
        $graph[]=['@type'=>'WebSite','name'=>'Larderwick','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>lwk_url('shop').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('lwk_item')){
        $p=get_queried_object();
        $tasting=lwk_is_tasting($p);
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Larderwick','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>$tasting?'Tastings':'Shop','item'=>lwk_url($tasting?'tastings':'shop')],
            ['@type'=>'ListItem','position'=>3,'name'=>lwt_cat($p),'item'=>lwk_url($tasting?'tastings':'shop',['cat'=>lwk_meta($p,'cat')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        // Fictional sample listings never reach structured data.
        if(!lwk_sample($p)){
            $price=number_format((float)lwk_meta($p,'price'),2,'.','');
            $seller=['@type'=>'Organization','name'=>lwk_kitchen((int)$p->post_author),'url'=>get_author_posts_url($p->post_author)];
            $node=$tasting
                ? ['@type'=>'Service','name'=>$p->post_title,'serviceType'=>'Food tasting or class','provider'=>$seller,'areaServed'=>lwk_meta($p,'town').', NY',
                    'offers'=>['@type'=>'Offer','price'=>$price,'priceCurrency'=>'USD','url'=>get_permalink($p)]]
                : ['@type'=>'Product','name'=>$p->post_title,'category'=>lwt_cat($p),'brand'=>['@type'=>'Brand','name'=>lwk_kitchen((int)$p->post_author)],
                    'offers'=>['@type'=>'Offer','price'=>$price,'priceCurrency'=>'USD','url'=>get_permalink($p),'seller'=>$seller,
                        'availability'=>'https://schema.org/'.(lwk_left($p)?'InStock':'SoldOut')]];
            $node+=['image'=>lwk_media($p),'description'=>wp_strip_all_tags($p->post_content)];
            [$rating,$count]=lwk_rating($p->ID);
            if($count)$node['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$node;
        }
    }
    if(is_author() && !lwk_umeta(get_queried_object_id(),'sample')){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Organization','name'=>lwk_kitchen($u->ID),'description'=>lwk_umeta($u->ID,'story'),'url'=>get_author_posts_url($u->ID),
            'address'=>['@type'=>'PostalAddress','addressLocality'=>lwk_umeta($u->ID,'town'),'addressRegion'=>'NY','addressCountry'=>'US']]];
    }
    if(is_page('how-it-works')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],lwt_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function lwt_faq(){
    return [
        ['How do I pay?','Larderwick shows the total before you send a request. The maker confirms, and you pay them at pickup or delivery using the method you agree in messages. Larderwick doesn’t take card payments or a commission in this first version.'],
        ['Is the food held while I wait?','Yes. Sending an order request holds those jars or seats for you. If the maker declines, or you cancel, they go back into the batch straight away.'],
        ['Who checks the makers?','A moderator reviews every listing before it appears and checks each maker’s licence number against the state’s categories. Cheese needs a dairy licence, charcuterie needs USDA inspection, and ferments and pickles need an Article 20-C kitchen. This is a paperwork check, not a kitchen inspection.'],
        ['What about allergens?','Every food listing shows its full ingredients and any allergens the maker declares. Ask the maker before ordering if you need more detail. They reply in your messages.'],
        ['Can I cancel?','You can cancel an order while it’s waiting for the maker, and a tasting booking at any time before the session. Once a maker confirms an order, ask them in messages.'],
        ['How do reviews work?','Only buyers with a completed order or attended tasting can leave a review, once per order, and a moderator approves each one before it’s published.'],
        ['Can my shop buy wholesale?','Yes. Apply in your account with your business details. Once a moderator verifies your shop, listings that offer cases show wholesale prices and you can order by the case.']
    ];
}
