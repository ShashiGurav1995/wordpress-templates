<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
    // The theme prints its own canonical link, also for chef pages.
    remove_action('wp_head','rel_canonical');
});
function slt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('supperlark',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('supperlark',slt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    foreach(['instrument-serif.woff2','schibsted.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(slt_asset($f)).'" as="font" type="font/woff2" crossorigin>';
},1);
function slt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function slt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Supperlark home"><img width="40" height="40" src="<?=esc_url(slt_asset('mark.svg'))?>" alt=""><span>supper<i>lark</i></span></a>
<?php }
function slt_nonce($mode=''){
    wp_nonce_field('slk_market','slk_nonce',false);
    if($mode)echo '<input type="hidden" name="slk_action" value="'.esc_attr($mode).'">';
}
function slt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'S',0,1).mb_substr($parts[1]??'',0,1));
}
function slt_avatar($uid,$size=44){
    $name=get_the_author_meta('display_name',$uid);
    $photo=slk_chef_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $tone=['paprika','basil','saffron','plum','sea','ink'][$uid%6];
    return '<span class="avatar mono t-'.$tone.'" style="width:'.$size.'px;height:'.$size.'px;font-size:'.round($size*.38).'px" aria-hidden="true">'.esc_html(slt_initials($name)).'</span>';
}
function slt_stars($id,$chef=false){
    [$score,$count]=$chef?slk_chef_rating($id):slk_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" aria-label="'.esc_attr($label).'">'.slt_icon('star',15).'<b aria-hidden="true">'.esc_html($count?$score:'New').'</b>'.($count?'<span aria-hidden="true">('.(int)$count.')</span>':'').'</span>';
}
function slt_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=slt_icon('heart',20)?></button>
<?php }
// Formats a stored Y-m-d date in the site timezone. strtotime() would read it as UTC midnight, the evening before in Chicago.
function slt_day($ymd,$format){
    $d=slk_date($ymd);
    return $d?$d->format($format):'';
}
function slt_verified($uid){
    return (bool)get_user_meta($uid,'slk_verified',true);
}
function slt_guests_label($m){
    $min=(int)slk_meta($m,'min_guests');$max=(int)slk_meta($m,'max_guests');
    return ($min===$max?$max:$min.'–'.$max).' guests';
}
function slt_card($p,$i=0,$context=[]){
    $url=add_query_arg(urlencode_deep($context),get_permalink($p));
    $chef=(int)$p->post_author;
    ?>
<article class="card" data-id="<?=(int)$p->ID?>" style="--i:<?=(int)$i?>">
    <a class="card-link" href="<?=esc_url($url)?>">
        <div class="cover">
            <img src="<?=esc_url(slk_media($p))?>" width="480" height="320" alt="<?=esc_attr($p->post_title.', a '.strtolower(slk_meta($p,'cuisine')).' menu')?>" <?=$i>3?'loading="lazy"':''?>>
            <span class="tag fmt"><?=slt_icon(SLK_FORMATS[slk_meta($p,'format')]??'utensils',14)?><?=esc_html(slk_meta($p,'format'))?></span>
            <?php if(slk_meta($p,'instant')):?><span class="tag instant"><?=slt_icon('zap',14)?>Instant book</span><?php endif?>
        </div>
        <div class="card-chef"><?=slt_avatar($chef,28)?><span><?=esc_html(get_the_author_meta('display_name',$chef))?></span><?php if(slt_verified($chef)):?><span class="vbadge" title="Certificate checked by Supperlark"><?=slt_icon('badge-check',15)?><span class="sr">Certificate checked</span></span><?php endif?><?php slt_stars($p->ID)?></div>
        <h3><?=esc_html($p->post_title)?></h3>
        <p class="card-spec"><?=esc_html(slk_meta($p,'cuisine'))?> · <?=(int)slk_meta($p,'courses')?> courses · <?=esc_html(slt_guests_label($p))?></p>
        <p class="card-price"><b><?=esc_html(slk_money(slk_meta($p,'price')))?></b> per guest<?php if((float)slk_meta($p,'group_price')):?> <span><?=esc_html(slk_money(slk_meta($p,'group_price')))?> from <?=SLK_GROUP_FROM?></span><?php endif?></p>
    </a>
    <?php slt_save_button($p)?>
</article>
<?php }
function slt_review($r,$with_menu){ ?>
<figure class="review">
    <div class="stars" role="img" aria-label="<?=(int)slk_meta($r,'stars')?> out of 5 stars"><?=str_repeat(slt_icon('star',15),(int)slk_meta($r,'stars'))?></div>
    <blockquote><?=esc_html($r->post_content)?></blockquote>
    <figcaption><b><?=esc_html($r->post_title)?></b><?php if($with_menu):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=slk_sample($r)?'Sample review':'Verified booking'?></span></figcaption>
</figure>
<?php }
function slt_reviews_list($id=0,$limit=0){
    $rows=slk_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews" data-reveal>';
    foreach($rows as $r)slt_review($r,!$id);
    echo '</div>';
}
function slt_service_select($name,$selected,$allowed=null){
    echo '<select name="'.esc_attr($name).'">';
    foreach(SLK_SERVICES as $k=>$label){
        if($allowed!==null && !in_array($k,$allowed,true))continue;
        echo '<option value="'.esc_attr($k).'" '.selected($k,$selected,false).'>'.esc_html($label).'</option>';
    }
    echo '</select>';
}

// Titles and descriptions target "home chef booking" plus booking, pricing, reviews and comparison intent.
function slt_seo(){
    if(!defined('SLK_PAGES'))return ['',''];
    if(is_front_page())return ['Book a Private Home Chef in Chicago: Dinners, Classes and Meal Prep | Supperlark',
        'Book independent home chefs in Chicago for private dinners, family-style feasts, cooking classes and weekly meal prep. Compare menus, prices per guest and reviews.'];
    if(is_singular('slk_menu')){
        $p=get_queried_object();
        $chef=get_the_author_meta('display_name',$p->post_author);
        return [get_the_title().': '.slk_meta($p,'cuisine').' '.strtolower(slk_meta($p,'format')).' by '.$chef.' | Supperlark',
            'Book '.$chef.' for a '.(int)slk_meta($p,'courses').'-course '.strtolower(slk_meta($p,'cuisine')).' '.strtolower(slk_meta($p,'format')).' at home in Chicago, from '.slk_money(slk_meta($p,'price')).' per guest. See the menu, dates and guest reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [$u->display_name.', private home chef in Chicago | Supperlark','Menus, prices and guest reviews for '.$u->display_name.', a home chef cooking in Chicago homes through Supperlark.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'chefs'=>['Find a Home Chef to Book in Chicago | Supperlark','Search Chicago home chefs by date, meal, guests, cuisine, diet and price per guest. Many menus offer instant booking.'],
        'pricing'=>['How Much Does a Private Chef Cost in Chicago? Prices per Guest | Supperlark','Compare private chef prices in Chicago by cuisine and format: median price per guest, group rates, minimums and what’s included.'],
        'compare'=>['Private Chef vs Catering vs Restaurant: Cost and Experience Compared | Supperlark','Compare booking a home chef with catering, a restaurant dinner and meal kits on cost per guest, effort, cleanup and group size.'],
        'reviews'=>['Home Chef Reviews from Chicago Guests | Supperlark','Read reviews from guests who booked Supperlark home chefs for dinners, feasts, cooking classes and meal prep.'],
        'how-it-works'=>['How Booking a Home Chef Works: Requests, Quotes, Payment | Supperlark','How to book a home chef on Supperlark: request a date or ask for a custom quote, what happens after the chef accepts, cancellations and reviews.'],
        'cook-with-us'=>['Become a Home Chef: Cook in Chicago Homes and Set Your Price | Supperlark','List your menus on Supperlark, set your price per guest and dates, accept the bookings you want, and estimate your monthly earnings.'],
    ];
    return $pages[$slug]??[get_the_title().' | Supperlark',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=slt_seo();
    return is_404()?'Page not found | Supperlark':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('SLK_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('slk_menu') && slk_sample(get_queried_object_id()))
        || (is_author() && slk_chef_sample(get_queried_object_id()));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('SLK_PAGES'))return;
    [$title,$description]=slt_seo();
    echo '<link rel="icon" href="'.esc_url(slt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#B8452A">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('slk_menu')?slk_media(get_queried_object()):slt_asset('table.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    if(!is_404() && empty($_GET))echo '<link rel="canonical" href="'.esc_url($url).'">';
    foreach(['og:type'=>'website','og:site_name'=>'Supperlark','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Supperlark','url'=>home_url('/'),'logo'=>slt_asset('mark.svg'),'areaServed'=>SLK_CITY];
        $graph[]=['@type'=>'WebSite','name'=>'Supperlark','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>slk_url('chefs').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('slk_menu')){
        $p=get_queried_object();
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Supperlark','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>'Find a home chef','item'=>slk_url('chefs')],
            ['@type'=>'ListItem','position'=>3,'name'=>slk_meta($p,'cuisine'),'item'=>slk_url('chefs',['cuisine'=>slk_meta($p,'cuisine')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        if(!slk_sample($p)){
            $price=number_format((float)slk_meta($p,'price'),2,'.','');
            $service=['@type'=>'Service','name'=>$p->post_title,'serviceType'=>'Private chef','category'=>slk_meta($p,'format'),'url'=>get_permalink($p),'image'=>slk_media($p),
                'description'=>wp_strip_all_tags($p->post_content),'areaServed'=>array_map(fn($a)=>['@type'=>'Place','name'=>$a.', '.SLK_CITY],(array)slk_meta($p,'areas')),
                'provider'=>['@type'=>'Person','name'=>get_the_author_meta('display_name',$p->post_author),'url'=>get_author_posts_url($p->post_author)],
                'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>$price,
                    'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>$price,'priceCurrency'=>'USD','unitText'=>'guest',
                        'eligibleQuantity'=>['@type'=>'QuantitativeValue','minValue'=>(int)slk_meta($p,'min_guests'),'maxValue'=>(int)slk_meta($p,'max_guests'),'unitText'=>'guests']]]];
            [$rating,$count]=slk_rating($p->ID);
            if($count)$service['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$service;
        }
    }
    if(is_author() && !slk_chef_sample(get_queried_object_id())){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Person','name'=>$u->display_name,'jobTitle'=>'Private chef','description'=>get_user_meta($u->ID,'slk_bio',true),'url'=>get_author_posts_url($u->ID)]];
    }
    if(is_page('how-it-works') || is_page('pricing')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],is_page('pricing')?slt_price_faq():slt_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function slt_faq(){
    return [
        ['How do I pay the chef?','Supperlark shows the estimated total before you send a request. In this first version you pay the chef directly, using the method you agree in messages. Supperlark doesn’t take card payments or a commission yet.'],
        ['What’s the difference between a booking request and a quote?','A booking request asks for a listed menu on a date the chef has open. If you need something different, such as another date, a bigger group or a changed menu, ask a question instead. The chef can reply with a custom quote you accept in one click.'],
        ['Who sees my address?','Only the chef, and only once they accept your booking or you accept their quote. Menus show the neighborhoods a chef travels to, never your street.'],
        ['Can the chef handle allergies and diets?','Each menu lists the diets it can be adapted for. Tell the chef about allergies in your request. Chefs cook in your kitchen, so they can’t guarantee an allergen-free environment.'],
        ['Can I cancel?','Yes, from My account at any time before the meal. Each menu shows its cancellation window. Cancelling frees the date for other guests.'],
        ['Who checks the chefs?','A Supperlark moderator reviews every new or edited menu before it appears, checks the food handler certificate a chef states when they can, and acts on reports. Moderation isn’t a kitchen inspection.'],
        ['How are reviews collected?','Only guests whose meal was marked as served can leave a review, and a moderator approves each one before it’s published.']
    ];
}
function slt_price_faq(){
    return [
        ['How much does a private chef cost in Chicago?','On Supperlark, the median private dinner costs about the figure shown at the top of this page per guest, groceries included. Family-style feasts and meal prep usually cost less per guest. Tasting menus cost more.'],
        ['Are groceries included?','Most menus include groceries in the price per guest. Each menu lists what’s included, such as cleanup, table service or a wine pairing.'],
        ['Why is there a minimum number of guests?','Shopping, travel and prep take the same time for two guests or six. If your group is smaller than the minimum, you pay for the minimum.'],
        ['Do bigger groups pay less?','Many chefs offer a group price from '.SLK_GROUP_FROM.' guests. It appears on the menu and in the booking total.'],
        ['Should I tip?','Tipping is optional. Agree any tip with the chef directly.']
    ];
}
