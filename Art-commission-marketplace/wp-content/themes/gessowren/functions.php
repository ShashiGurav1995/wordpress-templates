<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function gst_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('gessowren',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('gessowren',gst_asset('site.js'),[],filemtime($dir.'/assets/site.js'),true);
});
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(gst_asset('bricolage.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
function gst_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function gst_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Gessowren home"><img width="40" height="40" src="<?=esc_url(gst_asset('mark.svg'))?>" alt=""><span>gessowren</span></a>
<?php }
function gst_nonce($mode=''){
    wp_nonce_field('gsw_market','gsw_nonce',false);
    if($mode)echo '<input type="hidden" name="gsw_action" value="'.esc_attr($mode).'">';
}
function gst_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'G',0,1).mb_substr($parts[1]??'',0,1));
}
// Each style has a pigment, used for its swatch and for the artist monogram.
function gst_pigment($style){
    return ['pet'=>'#B4562E','portrait'=>'#7A5A3A','family'=>'#C23B6B','house'=>'#3C83B8','landscape'=>'#2F7D6B','botanical'=>'#5C7A3A','character'=>'#5B3A8C','ink'=>'#23262B'][$style]??'#1C3D73';
}
function gst_avatar($uid,$size=48){
    $photo=gsw_artist_photo($uid);
    if($photo)return '<img class="avatar" src="'.esc_url($photo).'" width="'.$size.'" height="'.$size.'" alt="">';
    $first=gsw_artist_offers($uid,'publish');
    $tone=gst_pigment($first?gsw_meta($first[0],'style'):'');
    return '<span class="avatar mono" style="--tone:'.$tone.';--s:'.$size.'px" aria-hidden="true">'.esc_html(gst_initials(gsw_studio($uid))).'</span>';
}
function gst_stars($id,$artist=false){
    [$score,$count]=$artist?gsw_artist_rating($id):gsw_rating($id);
    $label=$count?$score.' out of 5 from '.$count.' review'.($count===1?'':'s'):'No reviews yet';
    echo '<span class="rating" role="img" aria-label="'.esc_attr($label).'">'.gst_icon('star',14).'<b>'.esc_html($count?$score:'New').'</b>'.($count?'<span>('.(int)$count.')</span>':'').'</span>';
}
// Paint wells: one per monthly slot, filled while the slot is still open.
function gst_wells($uid,$ym='',$big=false){
    $ym=$ym?:gsw_months()[0];
    $total=gsw_slots_total($uid);
    if(!$total){echo '<p class="wells closed">Commissions closed</p>';return;}
    $left=gsw_slots_left($uid,$ym);
    $label=$left?$left.' of '.$total.' slot'.($total===1?'':'s').' open in '.gsw_month_label($ym,true):'Booked up in '.gsw_month_label($ym,true);
    ?>
<p class="wells<?=$big?' big':''?><?=$left===1?' last':''?>" data-total="<?=$total?>">
    <span class="well-row" aria-hidden="true"><?php for($i=0;$i<min($total,12);$i++):?><i class="<?=$i<$left?'open':''?>" style="--d:<?=$i?>"></i><?php endfor?></span>
    <span class="well-text"><?=esc_html($label)?><?php if(!$left && ($next=gsw_next_open($uid))):?>, next opening <?=esc_html(gsw_month_label($next,true))?><?php endif?></span>
</p>
<?php }
function gst_save_button($p){ ?>
<button type="button" class="save" data-save="<?=(int)$p->ID?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=gst_icon('heart',19)?></button>
<?php }
function gst_compare_button($p){ ?>
<button type="button" class="compare-toggle" data-compare="<?=(int)$p->ID?>" data-title="<?=esc_attr($p->post_title)?>" data-img="<?=esc_url(gsw_media($p))?>" aria-pressed="false"><?=gst_icon('scale',15)?><span>Compare</span></button>
<?php }
function gst_card($p,$i=0){
    $artist=(int)$p->post_author;
    $tiers=gsw_tiers($p);
    ?>
<article class="card" data-id="<?=(int)$p->ID?>">
    <a class="card-link" href="<?=esc_url(get_permalink($p))?>">
        <div class="mat"><img src="<?=esc_url(gsw_media($p))?>" width="480" height="380" alt="<?=esc_attr('Example: '.$p->post_title.' by '.gsw_studio($artist))?>" <?=$i>3?'loading="lazy"':''?>></div>
        <p class="card-artist"><?=esc_html(gsw_studio($artist))?>, <?=esc_html(gsw_umeta($artist,'country'))?></p>
        <h3><?=esc_html($p->post_title)?></h3>
        <div class="card-price">
            <span>From <b><?=esc_html(gsw_money(gsw_from($p)))?></b></span>
            <span class="muted"><?=count($tiers)?> tier<?=count($tiers)>1?'s':''?>, from <?=gsw_fastest($p)?> days</span>
            <?php gst_stars($p->ID)?>
        </div>
    </a>
    <?php gst_wells($artist)?>
    <div class="card-tools"><?php gst_save_button($p); gst_compare_button($p)?></div>
</article>
<?php }

/* The commission sheet: the same picture as a sketch, a colour study and a finished piece, priced underneath.
 * On a listing each pane is a radio button for choosing the tier.
 */
function gst_sheet($img,$tiers,$name='',$selected='',$alt=''){
    $all=array_keys(GSW_TIERS);
    ?>
<div class="sheet panes-<?=count($tiers)?>" <?=$name?'role="radiogroup" aria-label="Choose a tier"':''?>>
<?php foreach($tiers as $key=>[$price,$days,$revisions,$desc]):$n=array_search($key,$all,true);?>
    <?php if($name):?><label class="pane t-<?=esc_attr($key)?>" style="--n:<?=(int)$n?>"><input type="radio" name="<?=esc_attr($name)?>" value="<?=esc_attr($key)?>" <?php checked($key,$selected)?> data-price="<?=esc_attr($price)?>" data-days="<?=(int)$days?>" data-rev="<?=(int)$revisions?>"><?php else:?><div class="pane t-<?=esc_attr($key)?>" style="--n:<?=(int)$n?>"><?php endif?>
        <span class="pane-art"><img src="<?=esc_url($img)?>" alt="<?=esc_attr($alt?($alt.', '.GSW_TIERS[$key][0].' tier'):'')?>" width="360" height="300"></span>
        <span class="note"><?=esc_html(GSW_TIERS[$key][0])?> <b><?=esc_html(gsw_money($price))?></b></span>
        <span class="pane-meta"><?=esc_html($desc)?><small><?=(int)$days?> days, <?=(int)$revisions?> revision<?=$revisions==1?'':'s'?></small></span>
    <?=$name?'</label>':'</div>'?>
<?php endforeach?>
</div>
<?php }

function gst_reviews_list($id=0,$limit=0){
    $rows=gsw_reviews($id);
    if($limit)$rows=array_slice($rows,0,$limit);
    if(!$rows){echo '<p class="muted">No published reviews yet.</p>';return;}
    echo '<div class="reviews">';
    foreach($rows as $r){ ?>
    <figure class="review">
        <div class="stars" role="img" aria-label="<?=(int)gsw_meta($r,'stars')?> out of 5 stars"><?=str_repeat(gst_icon('star',14),(int)gsw_meta($r,'stars'))?></div>
        <blockquote><?=esc_html($r->post_content)?></blockquote>
        <figcaption><b><?=esc_html($r->post_title)?></b><?php if(!$id):?> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><?php endif?><span><?=gsw_sample($r)?'Sample review':'Completed commission'?></span></figcaption>
    </figure>
    <?php }
    echo '</div>';
}
function gst_artist_card($uid){
    $offers=gsw_artist_offers($uid,'publish');
    $styles=array_unique(array_map('gsw_style',$offers));
    ?>
<article class="artist-card">
    <a class="artist-link" href="<?=esc_url(get_author_posts_url($uid))?>">
        <span class="artist-strip"><?php foreach(array_slice($offers,0,3) as $p):?><img src="<?=esc_url(gsw_media($p))?>" alt="" width="160" height="130" loading="lazy"><?php endforeach?></span>
        <span class="artist-id"><?=gst_avatar($uid,48)?><span><b><?=esc_html(gsw_studio($uid))?></b><small><?=esc_html(gsw_umeta($uid,'city').', '.gsw_umeta($uid,'country'))?></small></span></span>
        <small class="muted"><?=esc_html(implode(', ',$styles))?></small>
        <span class="artist-meta"><?php gst_stars($uid,true)?><?php if(gsw_umeta($uid,'verified')):?><span class="checked"><?=gst_icon('badge-check',14)?>Portfolio checked</span><?php endif?></span>
    </a>
    <?php gst_wells($uid)?>
</article>
<?php }
// Low, median and high of a list of prices, for the price guide.
function gst_spread($values){
    $v=array_values(array_filter(array_map('floatval',$values)));
    sort($v);
    $n=count($v);
    if(!$n)return null;
    $mid=$n%2?$v[intdiv($n,2)]:($v[$n/2-1]+$v[$n/2])/2;
    return ['low'=>$v[0],'mid'=>$mid,'high'=>$v[$n-1],'n'=>$n];
}
// "$70 to $95", or one price when the range has one value.
function gst_range_label($s){
    return round($s['low'])==round($s['high'])?gsw_money($s['low']):gsw_money($s['low']).' to '.gsw_money($s['high']);
}
function gst_has_samples(){
    static $has;
    return $has??=(bool)gsw_posts('offer',['meta_key'=>'_gsw_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
}

// Search titles and descriptions target "art commission marketplace" plus booking, pricing, reviews and comparison intent.
function gst_seo(){
    if(!defined('GSW_PAGES'))return ['',''];
    if(is_front_page())return ['Art Commission Marketplace: Commission Original Art from Independent Artists | Gessowren',
        'Commission pet portraits, house portraits, family scenes and fantasy characters from independent artists. Compare tier prices, book a monthly slot and approve the sketch first.'];
    if(is_singular('gsw_offer')){
        $p=get_queried_object();
        $studio=gsw_studio((int)$p->post_author);
        return [get_the_title().' by '.$studio.' from '.gsw_money(gsw_from($p)).' | Gessowren',
            'Commission '.mb_strtolower(get_the_title()).' from '.$studio.' in '.gsw_umeta((int)$p->post_author,'country').'. '.gsw_meta($p,'medium').', from '.gsw_money(gsw_from($p)).', '.gsw_fastest($p).'-day turnaround. See open slots and client reviews.'];
    }
    if(is_author()){
        $u=get_queried_object();
        return [gsw_studio($u->ID).', commission artist in '.gsw_umeta($u->ID,'city').' | Gessowren',
            'Commission '.gsw_studio($u->ID).' for '.mb_strtolower(implode(', ',(array)gsw_umeta($u->ID,'media'))).' artwork. See prices, open slots, what they will and won’t draw, and client reviews.'];
    }
    $slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
    $pages=[
        'commissions'=>['Browse Art Commissions: Pet Portraits, House Portraits & More | Gessowren','Search open art commissions by style, medium, budget and turnaround. Filter for artists with slots this month, commercial licences and shipped originals.'],
        'artists'=>['Find an Artist to Commission | Gessowren','Browse independent artists taking commissions in oil, watercolour, charcoal, ink, pastel and gouache. See portfolios, open slots and ratings.'],
        'prices'=>['How Much Does an Art Commission Cost? 2026 Price Guide | Gessowren','Typical prices for sketch, colour and finished commissions by style, with the cost of extra subjects, commercial licences and rush delivery.'],
        'compare'=>['Compare Commission Artists by Price, Turnaround and Reviews | Gessowren','Compare art commission listings side by side: tier prices, turnaround, revisions, delivery formats, open slots and client ratings.'],
        'reviews'=>['Art Commission Reviews from Clients | Gessowren','Read reviews from clients who commissioned portraits, pet paintings, house portraits and illustrations through Gessowren.'],
        'how-it-works'=>['How to Commission an Artist: Slots, Sketches and Payment | Gessowren','How commissioning art works on Gessowren: choosing a tier, booking a slot, approving the sketch, revisions, delivery and paying the artist.'],
        'sell'=>['Open Commissions as an Artist | Gessowren','List your commission tiers, set how many slots you take each month and get requests with reference images. Estimate your monthly commission income.'],
    ];
    return $pages[$slug]??[get_the_title().' | Gessowren',''];
}
add_filter('pre_get_document_title',function($title){
    [$t]=gst_seo();
    return is_404()?'Page not found | Gessowren':($t?:$title);
});
add_filter('wp_robots',function($robots){
    if(!defined('GSW_PAGES'))return $robots;
    $private=is_page(['join','login','account','saved']) || !empty($_GET) || is_404() || is_search()
        || (is_singular('gsw_offer') && gsw_sample(get_queried_object_id()))
        || (is_author() && gsw_umeta(get_queried_object_id(),'sample'));
    if($private){
        $robots['noindex']=true;
        unset($robots['index'],$robots['max-image-preview']);
    }
    return $robots;
});
add_action('wp_head',function(){
    if(!defined('GSW_PAGES'))return;
    [$title,$description]=gst_seo();
    echo '<link rel="icon" href="'.esc_url(gst_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#ECEDE8">';
    if($description)echo '<meta name="description" content="'.esc_attr($description).'">';
    $image=is_singular('gsw_offer')?gsw_media(get_queried_object()):gst_asset('hero.webp');
    $url=is_singular()?get_permalink():(is_author()?get_author_posts_url(get_queried_object_id()):home_url('/'));
    // WordPress prints the canonical link for singular pages itself.
    if(is_author() || is_front_page())echo '<link rel="canonical" href="'.esc_url($url).'">';
    foreach(['og:type'=>'website','og:site_name'=>'Gessowren','og:title'=>$title,'og:description'=>$description,'og:image'=>$image,'og:url'=>$url,'twitter:card'=>'summary_large_image'] as $k=>$v){
        if($v)echo '<meta '.(str_starts_with($k,'og:')?'property':'name').'="'.esc_attr($k).'" content="'.esc_attr($v).'">';
    }
    $graph=[];
    if(is_front_page()){
        $graph[]=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Gessowren','url'=>home_url('/'),'logo'=>gst_asset('mark.svg')];
        $graph[]=['@type'=>'WebSite','name'=>'Gessowren','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],
            'potentialAction'=>['@type'=>'SearchAction','target'=>gsw_url('commissions').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    }
    if(is_singular('gsw_offer')){
        $p=get_queried_object();
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Gessowren','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>'Commissions','item'=>gsw_url('commissions')],
            ['@type'=>'ListItem','position'=>3,'name'=>gsw_style($p),'item'=>gsw_url('commissions',['style'=>gsw_meta($p,'style')])],
            ['@type'=>'ListItem','position'=>4,'name'=>$p->post_title]
        ]];
        // Fictional sample listings never reach structured data.
        if(!gsw_sample($p)){
            $studio=gsw_studio((int)$p->post_author);
            $node=['@type'=>'Product','name'=>$p->post_title,'category'=>'Commissioned artwork: '.gsw_style($p),'material'=>gsw_meta($p,'medium'),
                'brand'=>['@type'=>'Brand','name'=>$studio],'image'=>gsw_media($p),'description'=>wp_strip_all_tags($p->post_content),
                'offers'=>['@type'=>'AggregateOffer','lowPrice'=>number_format(gsw_from($p),2,'.',''),'highPrice'=>number_format(gsw_top($p),2,'.',''),
                    'offerCount'=>count(gsw_tiers($p)),'priceCurrency'=>'USD','url'=>get_permalink($p),
                    'availability'=>'https://schema.org/'.(gsw_next_open((int)$p->post_author)?'InStock':'OutOfStock'),
                    'seller'=>['@type'=>'Person','name'=>$studio,'url'=>get_author_posts_url($p->post_author)]]];
            [$rating,$count]=gsw_rating($p->ID);
            if($count)$node['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count,'bestRating'=>5];
            $graph[]=$node;
        }
    }
    if(is_author() && !gsw_umeta(get_queried_object_id(),'sample')){
        $u=get_queried_object();
        $graph[]=['@type'=>'ProfilePage','mainEntity'=>['@type'=>'Person','name'=>gsw_studio($u->ID),'description'=>gsw_umeta($u->ID,'bio'),'url'=>get_author_posts_url($u->ID),
            'jobTitle'=>'Artist','sameAs'=>array_filter([gsw_umeta($u->ID,'portfolio')]),
            'address'=>['@type'=>'PostalAddress','addressLocality'=>gsw_umeta($u->ID,'city'),'addressCountry'=>gsw_umeta($u->ID,'country')]]];
    }
    if(is_page('how-it-works')){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($qa)=>['@type'=>'Question','name'=>$qa[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$qa[1]]],gst_faq())];
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
function gst_faq(){
    return [
        ['How do I pay for a commission?','Gessowren shows the full price before you send a request. When the artist accepts, they send you an invoice for a 50% deposit, and the balance is due when you accept the finished artwork. You agree the payment method with the artist in messages. Gessowren doesn’t take card payments or a commission fee in this first version.'],
        ['What is a commission slot?','Each artist decides how many commissions they take a month. Sending a request holds one slot in the month you choose. If the artist declines or you withdraw the request, the slot opens again straight away.'],
        ['Do I see the artwork before it’s finished?','For most commissions, yes. The artist shares a sketch in your conversation, and you approve it before they move on to colour or paint. Ask for changes at the sketch stage. It’s the cheapest time to change things.'],
        ['How many revisions do I get?','Each tier lists how many revisions are included after delivery. When the artist delivers, you can accept the artwork or ask for a revision while you have some left.'],
        ['Can I use the artwork commercially?','Personal use is always included. If you want to print the art on products, use it on a book cover or in marketing, choose the commercial licence when the artist offers one.'],
        ['Who checks the artists?','A moderator approves every listing before it appears, and checks each artist’s portfolio link to confirm the work is theirs. Artists confirm they make their work without generative AI. Report a listing if you think the work is copied, traced or generated.'],
        ['How do reviews work?','Only clients with a completed commission can leave a review, once per commission. A moderator approves each one before it’s published.']
    ];
}
