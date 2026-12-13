<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','search-form','gallery','caption']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('bunkfern',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('bunkfern',get_theme_file_uri('market.js'),[],filemtime(get_theme_file_path('market.js')),['in_footer'=>true,'strategy'=>'defer']);
});
function bk_market(){ return function_exists('bf_types'); }
function bk_asset($file){ return esc_url(get_theme_file_uri('assets/'.$file)); }
function bk_link($slug=''){ return esc_url(bf_url($slug)); }
function bk_arg($k){ return isset($_GET[$k]) && is_string($_GET[$k]) ? sanitize_text_field(wp_unslash($_GET[$k])) : ''; }
function bk_money($n){ return '$'.number_format((int)$n); }

/** Photo URLs for a room: uploads for real listings, bundled files for samples. */
function bk_gallery($id,$size='large'){
    $sample=(int)bf_meta($id,'sample');
    if($sample) return [bk_asset('room-'.$sample.'.webp'),bk_asset('common-'.max(1,(int)bf_meta($id,'common')).'.webp')];
    $out=[];
    foreach(bf_gallery($id) as $img){ $u=wp_get_attachment_image_url($img,$size); if($u) $out[]=esc_url($u); }
    if(!$out && has_post_thumbnail($id)) $out[]=esc_url(get_the_post_thumbnail_url($id,$size));
    return $out ?: [bk_asset('placeholder.svg')];
}
function bk_img($id){ return bk_gallery($id,'medium_large')[0]; }

function bk_host_url($uid){ return esc_url(get_author_posts_url($uid)); }
function bk_host_public($uid){
    return $uid && bf_is('host',$uid) && bf_listings($uid);
}

function bk_info(){
    if(!bk_market()) return [];
    $title='Student housing & roommate marketplace in Boston';
    $desc='Find verified student rooms and roommates near BU, Northeastern, Harvard, MIT and Tufts. Compare rent, book viewings and reserve with no student fees.';
    if(is_singular('bf_room')){
        $id=get_queried_object_id();
        $title=get_the_title($id).' · '.bf_meta($id,'type').' in '.bf_meta($id,'area');
        $desc=bk_money(bf_meta($id,'rent')).'/month '.strtolower(bf_meta($id,'type')).' in '.bf_meta($id,'area').', '.(int)bf_meta($id,'minutes').' min to '.bf_meta($id,'campus').'. '.wp_trim_words(get_post_field('post_content',$id),16);
    }elseif(is_author()){
        $user=get_queried_object();
        $title=($user->display_name??'Host').' · Verified student housing host in Boston';
        $desc=wp_trim_words((string)bf_umeta($user->ID??0,'about'),24);
    }elseif(is_page()){
        [$title,$desc]=match(get_post_field('post_name',get_queried_object_id())){
            'roommates'=>['Find student roommates in Boston','Find roommates by campus, budget and household habits. Message other students or meet hosts with open rooms near Boston colleges.'],
            'how-it-works'=>['How booking a student room works','Book a viewing, reserve a room and pay your host safely. Learn how Roomivy verifies hosts, protects your address and moderates reviews.'],
            'room-prices'=>['Student room prices in Boston by neighborhood','Compare average monthly rent, deposits and cheapest student rooms in Allston, Fenway, Somerville, Cambridgeport and more.'],
            'room-reviews'=>['Student room & host reviews in Boston','Read moderated reviews from students after verified viewings and stays. Compare accuracy and host communication scores.'],
            'compare'=>['Compare Boston student neighborhoods & rooms','Compare rent, commute to campus and household vibe across Boston neighborhoods, and line up your saved rooms side by side.'],
            default=>[get_the_title(),get_bloginfo('description')]
        };
    }elseif(!is_front_page()) return [];
    return [$title,$desc];
}
add_filter('pre_get_document_title',function($v){ $i=bk_info(); return $i ? $i[0].' | Roomivy' : $v; });
add_filter('wp_robots',function($rules){
    if(!bk_market()) return $rules;
    $sample=(is_singular('bf_room') && bf_meta(get_queried_object_id(),'sample')) || (is_author() && bf_umeta(get_queried_object_id(),'sample'));
    $filtered=false;
    foreach(['q','area','campus','budget','type','movein','notice','thread','back','term','sort','housemates','open','perk'] as $k) if(isset($_GET[$k])) $filtered=true;
    if(is_page(['account','join','login','saved','roommates']) || $filtered || $sample || (is_author() && !bk_host_public(get_queried_object_id()))) $rules['noindex']=true;
    return $rules;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.bk_asset('mark.svg').'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#e4f3ff">'."\n";
    $i=bk_info();
    if(!$i) return;
    $image=is_singular('bf_room') ? bk_img(get_queried_object_id()) : bk_asset('boston.webp');
    printf('<meta name="description" content="%s">'."\n",esc_attr($i[1]));
    printf('<meta property="og:title" content="%s"><meta property="og:description" content="%s"><meta property="og:image" content="%s"><meta property="og:type" content="website"><meta name="twitter:card" content="summary_large_image">'."\n",esc_attr($i[0]),esc_attr($i[1]),esc_attr($image));
    $schema=[];
    if(is_front_page()){
        $schema[]=['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'Roomivy','url'=>home_url('/'),'description'=>$i[1]];
    }
    if(is_singular('bf_room') && !bf_meta(get_queried_object_id(),'sample')){
        $id=get_queried_object_id();
        $rent=(int)bf_meta($id,'rent');
        $schema[]=['@context'=>'https://schema.org','@type'=>'Offer','url'=>get_permalink($id),'price'=>$rent,'priceCurrency'=>'USD',
            'priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>$rent,'priceCurrency'=>'USD','unitText'=>'MONTH'],
            'availabilityStarts'=>bf_meta($id,'available'),'availability'=>bf_taken($id)?'https://schema.org/SoldOut':'https://schema.org/InStock',
            'seller'=>['@type'=>'Person','name'=>get_the_author_meta('display_name',get_post_field('post_author',$id))],
            'itemOffered'=>['@type'=>'Room','name'=>get_the_title($id),'description'=>$i[1],'image'=>bk_gallery($id),
                'address'=>['@type'=>'PostalAddress','addressLocality'=>bf_meta($id,'area'),'addressRegion'=>'MA','addressCountry'=>'US'],
                'amenityFeature'=>array_map(fn($p)=>['@type'=>'LocationFeatureSpecification','name'=>BF_PERKS[$p]??$p,'value'=>true],(array)bf_meta($id,'perks'))]];
        $schema[]=['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Rooms','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>bf_meta($id,'area'),'item'=>add_query_arg('area',bf_meta($id,'area'),home_url('/'))],
            ['@type'=>'ListItem','position'=>3,'name'=>get_the_title($id)]]];
    }
    if(is_page('how-it-works')){
        $schema[]=['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],bk_faq())];
    }
    foreach($schema as $s) echo '<script type="application/ld+json">'.wp_json_encode($s,JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>'."\n";
});
add_action('template_redirect',function(){
    if(!bk_market()) return;
    if(is_page('account') && !is_user_logged_in()) bf_go(bf_url('login'));
    if(is_page(['join','login']) && is_user_logged_in()) bf_go(bf_url('account'));
    if(is_page(['join','login','account','roommates']) || is_singular('bf_room')) nocache_headers();
});
function bk_faq(){
    return [
        ['Does Roomivy charge students a fee?','No. Searching, booking viewings, messaging and reserving are free for students. You pay rent and any deposit directly to your host under your lease or sublet agreement.'],
        ['How are hosts and rooms verified?','A Roomivy moderator confirms each host’s identity, their right to rent or sublet the room, and that the photos and rent match the real listing before it goes live. Any edit sends the listing back for review.'],
        ['When do I get the exact address?','Listings only show the neighborhood. Your host shares the exact address in your private Roomivy inbox once they accept your viewing or reservation.'],
        ['How can I meet other students?','Open Find roommates to browse shared homes and approved student introductions. From your student account you can submit a public introduction, edit or withdraw it, and exchange private messages.'],
        ['What is a vibe match?','Pick the household habits that matter to you, like quiet study or pet friendly. Each room shows how many of your habits the household shares, so you can find compatible roommates faster.'],
        ['Can I pay a deposit before viewing?','Never send money before you have viewed a room in person or by live video and signed an agreement. Report any host who asks for payment first.'],
        ['Who can leave a review?','Only students with a completed viewing or stay booked through Roomivy can leave a review. A moderator checks every review before it is published.'],
    ];
}
require __DIR__.'/icons.php';
require __DIR__.'/ui.php';
