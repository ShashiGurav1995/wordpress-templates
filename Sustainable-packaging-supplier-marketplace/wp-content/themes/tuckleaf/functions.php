<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function tlt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('tuckleaf',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('tuckleaf',tlt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(tlt_asset('archivo.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
function tlt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function tlt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Tuckleaf home"><img width="38" height="38" src="<?=esc_url(tlt_asset('mark.svg'))?>" alt=""><span>tuckleaf</span></a>
<?php }
function tlt_nonce($mode=''){
    wp_nonce_field('tkl_market','tkl_nonce',false);
    if($mode)echo '<input type="hidden" name="tkl_action" value="'.esc_attr($mode).'">';
}
function tlt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'T',0,1).mb_substr($parts[1]??'',0,1));
}
function tlt_avatar($uid,$size=48){
    $photo=tkl_supplier_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $tones=['#2F7A4B','#B5532C','#3D5A6C','#8A6A2F','#5B4B7A','#2E6B6B'];
    return '<span class="avatar mono" style="--tone:'.$tones[$uid%6].';--s:'.$size.'px" aria-hidden="true">'.esc_html(tlt_initials(tkl_company($uid))).'</span>';
}
function tlt_stars($id,$supplier=false){
    [$score,$count]=$supplier?tkl_supplier_rating($id):tkl_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" role="img" aria-label="'.esc_attr($label).'">'.tlt_icon('star',14).'<b>'.esc_html($count?$score:'New').'</b>'.($count?'<span>('.(int)$count.')</span>':'').'</span>';
}
function tlt_cat($p){ return (TKL_CATEGORIES+TKL_SERVICES)[tkl_meta($p,'cat')][0]??''; }
function tlt_cat_icon($p){ return (TKL_CATEGORIES+TKL_SERVICES)[tkl_meta($p,'cat')][1]??'package'; }
// "$0.52" for sub-dollar unit prices, so a tenth of a cent never hides.
function tlt_unit($n){ return '$'.number_format((float)$n,2); }

/* The price ladder: one bar per volume tier, longest for the highest unit price.
 * On listing pages the quantity box lights up the tier that applies.
 */
function tlt_ladder($p,$compact=false){
    $tiers=tkl_tiers($p);
    if(!$tiers)return;
    $top=$tiers[0][1];
    $unit=tkl_meta($p,'unit');
    ?>
<ol class="ladder<?=$compact?' compact':''?>" aria-label="Unit price by order quantity">
<?php foreach($tiers as $i=>[$qty,$price]):$save=$i?round((1-$price/$top)*100):0;?>
    <li data-min="<?=(int)$qty?>" data-price="<?=esc_attr($price)?>" style="--w:<?=round($price/$top*100,1)?>%;--i:<?=$i?>">
        <span class="ladder-qty"><?=esc_html(tkl_num($qty))?>+</span>
        <span class="ladder-bar" aria-hidden="true"><i></i></span>
        <span class="ladder-price"><b><?=esc_html(tlt_unit($price))?></b><?php if(!$compact):?> per <?=esc_html($unit)?><?php endif?></span>
        <?php if($save && !$compact):?><span class="ladder-save">−<?=$save?>%</span><?php endif?>
    </li>
<?php endforeach?>
</ol>
<?php }
// The stock gauge shows units on hand against a nominal 20-case shelf, so small and large items read the same way.
function tlt_stock($p,$big=false){
    $left=tkl_left($p);
    $moq=max(1,tkl_moq($p));
    $shelf=max($moq*20,$left);
    $pct=$left?max(4,round($left/$shelf*100)):0;
    $low=$left>0 && $left<$moq*3;
    ?>
<div class="stock<?=$big?' big':''?><?=$low?' low':''?><?=$left<$moq?' out':''?>" style="--level:<?=$pct?>%" data-shelf="<?=(int)$shelf?>">
    <span class="stock-bar" aria-hidden="true"><i></i></span>
    <span class="stock-text"><?php if($left>=$moq):?><b data-left><?=esc_html(tkl_num($left))?></b> <span data-stock-label>in stock</span><?php if($low):?>, running low<?php endif?><?php else:?><b>Out of stock</b>, ask for a restock date<?php endif?></span>
</div>
<?php }
function tlt_claims($p,$detail=false){
    $claims=tkl_claims($p);
    if(!$claims)return;
    echo '<ul class="claims">';
    foreach($claims as $c){
        $title=$c['cert']?($c['checked']?$c['cert'].' certificate checked by Tuckleaf':$c['cert'].' certificate not checked yet'):'Supplier’s own figure';
        echo '<li class="claim'.($c['cert']&&!$c['checked']?' unchecked':'').($c['cert']&&$c['checked']?' checked':'').'" title="'.esc_attr($title).'">'.tlt_icon($c['icon'],14).'<span>'.esc_html($c['label']).'</span>';
        if($detail && $c['cert'])echo '<small>'.($c['checked']?tlt_icon('badge-check',13).esc_html($c['cert']).' checked':esc_html($c['cert']).' not checked yet').'</small>';
        echo '</li>';
    }
    echo '</ul>';
}
function tlt_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=tlt_icon('heart',19)?></button>
<?php }
function tlt_compare_button($p){
    if(tkl_is_service($p))return; ?>
<button type="button" class="compare-toggle" data-compare="<?=(int)$p->ID?>" data-title="<?=esc_attr($p->post_title)?>" data-img="<?=esc_url(tkl_media($p))?>" aria-pressed="false"><?=tlt_icon('scale',15)?><span>Compare</span></button>
<?php }
function tlt_card($p,$i=0){
    if(tkl_is_service($p)){tlt_service_card($p,$i);return;}
    $uid=(int)$p->post_author;
    $sample=tkl_meta($p,'sample_price');
    ?>
<article class="card" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url(get_permalink($p))?>">
        <div class="cover">
            <img src="<?=esc_url(tkl_media($p))?>" width="480" height="360" alt="<?=esc_attr($p->post_title.' from '.tkl_company($uid))?>" <?=$i>3?'loading="lazy"':''?>>
            <span class="tag"><?=tlt_icon('package',13)?>Min. <?=esc_html(tkl_num(tkl_moq($p)))?></span>
            <?php if($sample!=='' && (float)$sample===0.0):?><span class="tag sample-tag"><?=tlt_icon('package-open',13)?>Free sample</span><?php endif?>
        </div>
        <p class="card-supplier"><?=esc_html(tkl_company($uid))?> · <?=esc_html(tkl_umeta($uid,'state'))?></p>
        <h3><?=esc_html($p->post_title)?></h3>
        <div class="card-price">
            <span class="from">From</span><b><?=esc_html(tlt_unit(tkl_best($p)))?></b><span>/ <?=esc_html(tkl_meta($p,'unit'))?></span>
            <?php tlt_stars($p->ID)?>
        </div>
    </a>
    <?php tlt_ladder($p,true); tlt_claims($p)?>
    <div class="card-tools"><?php tlt_save_button($p); tlt_compare_button($p)?></div>
</article>
<?php }
function tlt_service_card($p,$i=0){
    $uid=(int)$p->post_author;
    $next=tkl_next_slot($p);
    ?>
<article class="card pro" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url(get_permalink($p))?>">
        <div class="pro-head">
            <?=tlt_avatar($uid,52)?>
            <span><b><?=esc_html(tkl_company($uid))?></b><small><?=esc_html(tkl_place($uid))?></small></span>
        </div>
        <h3><?=esc_html($p->post_title)?></h3>
        <p class="pro-meta"><?php tlt_stars($p->ID)?><span><?=esc_html(tkl_num(tkl_jobs($uid)))?> jobs done</span></p>
        <div class="card-price"><b><?=esc_html(tkl_money(tkl_meta($p,'rate')))?></b><span>an hour · <?=(int)tkl_meta($p,'length')?> h session</span></div>
        <p class="pro-modes"><?php foreach((array)tkl_meta($p,'mode') as $m):?><span><?=tlt_icon($m==='video'?'video':'map-pin',13)?><?=esc_html(TKL_MODES[$m]??'')?></span><?php endforeach?></p>
    </a>
    <p class="card-next"><?=tlt_icon('calendar',14)?><?=$next?'Next open: <b>'.esc_html(tkl_date_label($next[0]).', '.tkl_hour_label($next[1])).'</b>':'No open times in the next '.TKL_BOOK_DAYS.' days'?></p>
    <div class="card-tools"><?php tlt_save_button($p)?></div>
</article>
<?php }
function tlt_reviews_list($id=0,$limit=0){
    $rows=tkl_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews">';
    foreach($rows as $i=>$r){ ?>
    <figure class="review" style="--i:<?=(int)$i?>">
        <div class="stars" role="img" aria-label="<?=(int)tkl_meta($r,'stars')?> out of 5 stars"><?=str_repeat(tlt_icon('star',14),(int)tkl_meta($r,'stars'))?></div>
        <blockquote><?=esc_html($r->post_content)?></blockquote>
        <figcaption><b><?=esc_html($r->post_title)?></b><?php if(!$id):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=tkl_sample($r)?'Sample review':'Completed order'?></span></figcaption>
    </figure>
    <?php }
    echo '</div>';
}
function tlt_supplier_card($uid){
    $items=tkl_supplier_items($uid,'publish');
    $cats=array_unique(array_map('tlt_cat',$items));
    ?>
<a class="supplier-card" href="<?=esc_url(get_author_posts_url($uid))?>">
    <?=tlt_avatar($uid,56)?>
    <span class="supplier-body">
        <b><?=esc_html(tkl_company($uid))?></b>
        <small><?=esc_html(tkl_umeta($uid,'type'))?> · <?=esc_html(tkl_place($uid))?> · since <?=esc_html(tkl_umeta($uid,'since'))?></small>
        <small><?=esc_html(implode(', ',$cats))?></small>
        <span class="supplier-meta"><?php tlt_stars($uid,true)?><?php if(tkl_certs($uid)):?><span class="checked<?=tkl_verified($uid)?'':' pending'?>"><?=tlt_icon(tkl_verified($uid)?'badge-check':'hourglass',14)?><?=tkl_verified($uid)?'Claims checked':'Certificates being checked'?></span><?php endif?></span>
    </span>
</a>
<?php }
// Low, median and high unit price at 1,000 units for a set of products, for the price guide.
function tlt_spread($items){
    $v=array_values(array_filter(array_map('tkl_at_1k',array_filter($items,fn($p)=>!tkl_is_service($p)))));
    sort($v);
    $n=count($v);
    if(!$n)return null;
    $mid=$n%2?$v[intdiv($n,2)]:($v[$n/2-1]+$v[$n/2])/2;
    return ['low'=>$v[0],'mid'=>$mid,'high'=>$v[$n-1],'n'=>$n];
}

// Titles and descriptions target "sustainable packaging supplier marketplace" plus pricing, booking, reviews and comparison searches.
function tlt_seo(){
    if(!defined('TKL_PAGES'))return ['',''];
    if(is_front_page())return ['Sustainable Packaging Supplier Marketplace: Compare Prices & Book Pros | Tuckleaf',
        'Buy compostable, recyclable and reusable packaging from independent US suppliers. Compare volume prices, order free samples, check certificates and book packaging designers.'];
    if(is_singular('tkl_item')){
        $p=get_queried_object();
        $by=tkl_company((int)$p->post_author);
        if(tkl_is_service($p))return [get_the_title().' with '.$by.': Book Online | Tuckleaf',
            'Book '.get_the_title().' with '.$by.'. '.tkl_money(tkl_meta($p,'rate')).' an hour, '.tkl_meta($p,'length').' h, '.strtolower(implode(' or ',array_map(fn($m)=>TKL_MODES[$m]??'',(array)tkl_meta($p,'mode')))).'. See open times and reviews.'];
        return [get_the_title().': Wholesale Price from '.tlt_unit(tkl_best($p)).' | Tuckleaf',
            get_the_title().' from '.$by.', '.tkl_place((int)$p->post_author).'. Minimum order '.tkl_num(tkl_moq($p)).', from '.tlt_unit(tkl_best($p)).' each at volume. Certificates, samples and buyer reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [tkl_company($u->ID).', Packaging '.tkl_umeta($u->ID,'type').' in '.tkl_place($u->ID).' | Tuckleaf','Packaging and services from '.tkl_company($u->ID).' in '.tkl_place($u->ID).'. Prices, certificates, lead times and buyer reviews.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'shop'=>['Shop Sustainable Packaging Wholesale: Mailers, Boxes, Pouches | Tuckleaf','Compostable, recyclable and reusable packaging from independent US suppliers. Filter by material, end of life, minimum order and price per 1,000.'],
        'services'=>['Book a Packaging Designer or Sustainability Consultant | Tuckleaf','Book packaging design, dieline, prototyping and footprint audit sessions with independent pros. See hourly rates, open times and reviews.'],
        'suppliers'=>['Sustainable Packaging Suppliers in the US | Tuckleaf','Independent packaging manufacturers, converters and distributors with FSC, BPI and TÜV certificates checked by Tuckleaf.'],
        'prices'=>['Sustainable Packaging Prices: Cost per 1,000 Units Guide | Tuckleaf','What eco-friendly mailers, boxes, pouches, jars and takeout containers cost per unit at 1,000 units, with low, typical and high prices.'],
        'compare'=>['Compare Sustainable Packaging Suppliers by Price & Certificates | Tuckleaf','Compare packaging side by side: unit price at volume, minimum order, lead time, material, end of life and buyer ratings.'],
        'reviews'=>['Sustainable Packaging Supplier Reviews from Buyers | Tuckleaf','Reviews from brands that ordered packaging or booked a packaging pro through Tuckleaf. Only completed orders can be reviewed.'],
        'certifications'=>['Compostable & Recyclable Packaging Certifications Explained | Tuckleaf','What BPI, TÜV OK compost HOME, FSC and How2Recycle mean, which claims each one supports, and how Tuckleaf checks them.'],
        'how-it-works'=>['How Buying Sustainable Packaging Works on Tuckleaf','Request samples, order at volume prices, get invoiced by the supplier and book packaging pros. Answers on minimums, holds and reviews.'],
        'sell'=>['Sell Sustainable Packaging to Small Brands | Tuckleaf','List your eco-friendly packaging or packaging services. Set volume tiers, minimums and sample terms, and estimate your monthly orders.'],
    ];
    return $pages[$slug]??[get_the_title().' | Tuckleaf',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=tlt_seo();
    return is_404()?'Page not found | Tuckleaf':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('TKL_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('tkl_item') && tkl_sample(get_queried_object_id()))
        || (is_author() && tkl_umeta(get_queried_object_id(),'sample'));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('TKL_PAGES'))return;
    [$title,$description]=tlt_seo();
    echo '<link rel="icon" href="'.esc_url(tlt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#1F2A24">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('tkl_item')?tkl_media(get_queried_object()):tlt_asset('flatlay.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    if(is_author() || is_front_page())echo '<link rel="canonical" href="'.esc_url($url).'">';
    foreach(['og:type'=>'website','og:site_name'=>'Tuckleaf','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Tuckleaf','url'=>home_url('/'),'logo'=>tlt_asset('mark.svg'),'areaServed'=>'US'];
        $graph[]=['@type'=>'WebSite','name'=>'Tuckleaf','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>tkl_url('shop').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('tkl_item')){
        $p=get_queried_object();
        $service=tkl_is_service($p);
        $list=$service?'services':'shop';
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Tuckleaf','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>$service?'Services':'Shop','item'=>tkl_url($list)],
            ['@type'=>'ListItem','position'=>3,'name'=>tlt_cat($p),'item'=>tkl_url($list,['category'=>tkl_meta($p,'cat')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        // Fictional sample listings never reach structured data.
        if(!tkl_sample($p)){
            $seller=['@type'=>'Organization','name'=>tkl_company((int)$p->post_author),'url'=>get_author_posts_url($p->post_author)];
            if($service){
                $node=['@type'=>'Service','name'=>$p->post_title,'serviceType'=>tlt_cat($p),'provider'=>$seller,'areaServed'=>'US',
                    'offers'=>['@type'=>'Offer','price'=>number_format((float)tkl_meta($p,'rate'),2,'.',''),'priceCurrency'=>'USD','url'=>get_permalink($p),
                        'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>number_format((float)tkl_meta($p,'rate'),2,'.',''),'priceCurrency'=>'USD','unitCode'=>'HUR']]];
            }else{
                $tiers=tkl_tiers($p);
                $node=['@type'=>'Product','name'=>$p->post_title,'category'=>tlt_cat($p),'material'=>tkl_meta($p,'material'),'brand'=>['@type'=>'Brand','name'=>tkl_company((int)$p->post_author)],
                    'offers'=>['@type'=>'AggregateOffer','lowPrice'=>number_format(end($tiers)[1],2,'.',''),'highPrice'=>number_format($tiers[0][1],2,'.',''),'offerCount'=>count($tiers),'priceCurrency'=>'USD','url'=>get_permalink($p),'seller'=>$seller,
                        'availability'=>'https://schema.org/'.(tkl_left($p)>=tkl_moq($p)?'InStock':'OutOfStock')]];
            }
            $node+=['image'=>tkl_media($p),'description'=>wp_strip_all_tags($p->post_content)];
            [$rating,$count]=tkl_rating($p->ID);
            if($count)$node['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$node;
        }
    }
    if(is_author() && !tkl_umeta(get_queried_object_id(),'sample')){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Organization','name'=>tkl_company($u->ID),'description'=>tkl_umeta($u->ID,'story'),'url'=>get_author_posts_url($u->ID),
            'address'=>['@type'=>'PostalAddress','addressLocality'=>tkl_umeta($u->ID,'city'),'addressRegion'=>tkl_umeta($u->ID,'state'),'addressCountry'=>'US']]];
    }
    if(is_page('how-it-works')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],tlt_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function tlt_faq(){
    return [
        ['How do I pay?','Tuckleaf shows the total before you send a request. When the supplier confirms, they invoice you directly on the terms you agree in messages. Tuckleaf doesn’t take card payments or a commission in this first version.'],
        ['What is the minimum order?','Each listing’s first price tier is its minimum order, and quantities go up in whole cases. Ordering more moves you into cheaper tiers, and the listing shows the tier you’re in as you type.'],
        ['Are the units held while I wait?','Yes. Sending an order request takes those units out of stock for you. If the supplier declines or you cancel, they go straight back.'],
        ['Can I try a sample first?','Most packaging listings offer one sample per buyer, free or for a small fee that covers shipping. Request it from the listing page.'],
        ['How do you check compostable and FSC claims?','A supplier can only call a listing home compostable, industrially compostable or FSC certified if they hold the matching certificate. A moderator looks up each certificate number in the certifier’s public database before the listing shows “Claims checked”. It’s a paperwork check, not a lab test.'],
        ['How does booking a packaging pro work?','Pick an open time on the service listing. The time is held while the pro confirms, and the meeting link or address appears once they do. You pay their invoice for the hours booked.'],
        ['Can I cancel?','You can cancel an order or sample while it waits for the supplier, and a booked session at any time before it starts. Once a supplier confirms an order, ask them in messages.'],
        ['How do reviews work?','Only buyers with a completed order or session can leave a review, once per order, and a moderator approves each one before it’s published.'],
    ];
}
