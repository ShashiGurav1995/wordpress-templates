<?php
defined('ABSPATH') || exit;

const PFT_VERSION='1.0.0';
require __DIR__.'/topics.php';

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['search-form','gallery','caption','style','script']);
    add_theme_support('responsive-embeds');
});
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');
remove_action('wp_head','rel_canonical');
remove_action('wp_head','wp_generator');
remove_action('wp_head','feed_links_extra',3);
remove_action('wp_head','rsd_link');
remove_action('wp_head','wlwmanifest_link');

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory_uri();
    wp_enqueue_style('proofloft',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('proofloft',$dir.'/assets/proofloft.js',[],filemtime(__DIR__.'/assets/proofloft.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library'); wp_dequeue_style('global-styles'); wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    $dir=get_template_directory_uri();
    echo '<script>document.documentElement.classList.add("js")</script>'."\n";
    foreach(['bricolage','hanken'] as $f)echo '<link rel="preload" href="'.esc_url("$dir/assets/$f.woff2").'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url("$dir/assets/mark.svg").'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#F3EFE6">'."\n";
},1);

/* ---------- Icons, logo, small UI helpers ---------- */
function pft_icon($name,$class=''){
    static $icons=null;
    if($icons===null)$icons=json_decode((string)file_get_contents(__DIR__.'/assets/icons.json'),true)?:[];
    if(empty($icons[$name]))return '';
    return '<svg class="i '.esc_attr($class).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$icons[$name].'</svg>';
}
function pft_mark($size=30){
    return '<svg class="mark" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 40 40" aria-hidden="true"><path class="mark-roof" d="M20 3.2 36 14.6V33a3.8 3.8 0 0 1-3.8 3.8H7.8A3.8 3.8 0 0 1 4 33V14.6Z"/><path class="mark-check" d="m12.6 22.4 5.2 5.2 9.8-11.2" fill="none" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/><path class="mark-crop" d="M1 8V1h7M39 8V1h-7" fill="none" stroke-width="1.6"/></svg>';
}
function pft_logo($href=null){
    return '<a class="logo" href="'.esc_url($href??home_url('/')).'" aria-label="Proofloft home">'.pft_mark().'<span class="logo-word">proofloft</span></a>';
}
function pft_photo($name,$alt,$attrs=''){
    $f=__DIR__.'/assets/photos/'.$name;
    $size=is_file($f)?@getimagesize($f):null;
    return '<img src="'.esc_url(get_template_directory_uri().'/assets/photos/'.$name).'" alt="'.esc_attr($alt).'" loading="lazy" decoding="async"'.($size?' width="'.$size[0].'" height="'.$size[1].'"':'').' '.$attrs.'>';
}
function pft_form($do,$extra=''){
    return '<input type="hidden" name="pfl_do" value="'.esc_attr($do).'"><input type="hidden" name="_pfl" value="'.esc_attr(wp_create_nonce('pfl_'.$do)).'">'.$extra;
}
function pft_human_fields(){
    return '<input type="hidden" name="_pfl_t" value="'.esc_attr(pfl_form_time()).'"><div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}
function pft_error_box(){
    $e=function_exists('pfl_form_error')?pfl_form_error():'';
    return $e?'<div class="notice notice-warn" role="alert">'.pft_icon('circle-alert').'<span>'.esc_html($e).'</span></div>':'';
}
function pft_status($s){
    $label=PFL_STATUSES[$s]??$s;
    return '<span class="chip chip-'.esc_attr($s).'"><i></i>'.esc_html($label).'</span>';
}
function pft_avatar($uid,$size=''){
    $name=pfl_user_name($uid);
    $hue=($uid*47)%360;
    return '<span class="avatar '.esc_attr($size).'" style="--h:'.$hue.'" title="'.esc_attr($name).'">'.esc_html(pfl_initials($name)).'</span>';
}
function pft_stars($n){
    $out='<span class="stars" aria-label="'.(int)$n.' out of 5">';
    for($i=1;$i<=5;$i++)$out.='<span class="'.($i<=$n?'on':'').'">★</span>';
    return $out.'</span>';
}

/* ---------- App helpers ---------- */
function pft_proof_meta($p){
    $proj=get_post(pfl_meta($p,'project')); $client=$proj?get_post(pfl_meta($proj,'client')):null;
    return ['project'=>$proj,'client'=>$client,'color'=>$proj?pfl_meta($proj,'color','#2D5BFF'):'#999','n'=>count(pfl_versions($p)),'due'=>(int)pfl_meta($p,'due',0),'status'=>pfl_proof_status($p)];
}
function pft_due($ts,$status){
    if(!$ts||in_array($status,['approved','archived'],true))return '';
    $late=$ts<time(); $soon=!$late&&$ts<time()+2*DAY_IN_SECONDS;
    return '<span class="due'.($late?' late':($soon?' soon':'')).'">'.pft_icon('clock').($late?'Overdue · ':'Due ').esc_html(pfl_date($ts,'j M')).'</span>';
}
function pft_thumb($p,$v=null){
    $v=$v??pfl_current_version($p);
    if($v&&!empty($v['file'])&&str_starts_with($v['mime']??'','image/'))return '<img src="'.esc_url(pfl_asset_url($p,$v['n'])).'" alt="" loading="lazy">';
    $ic=['video'=>'clapperboard','web'=>'monitor','copy'=>'file-text','document'=>'file-text','design'=>'image'][pfl_meta($p,'kind','design')]??'image';
    return '<span class="thumb-ico">'.pft_icon($ic).'</span>';
}
function pft_proof_row($p){
    $m=pft_proof_meta($p);
    return '<a class="prow" href="'.esc_url(pfl_app_url('proof',['id'=>$p->ID])).'"><span class="prow-thumb">'.pft_thumb($p).'</span><span class="prow-main"><b>'.esc_html($p->post_title).'</b><small><i class="sw" style="--c:'.esc_attr($m['color']).'"></i>'.esc_html(($m['client']?$m['client']->post_title.' · ':'').($m['project']?$m['project']->post_title:'')).'</small></span><span class="prow-v">v'.$m['n'].'</span>'.pft_due($m['due'],$m['status']).pft_status($m['status']).'</a>';
}
function pft_activity_line($a){
    $icons=['comment'=>'message-square','approved'=>'badge-check','changes'=>'rotate-ccw','version'=>'upload','status'=>'send','created'=>'plus','joined'=>'user-plus','billing'=>'credit-card'];
    $p=$a->proof?get_post($a->proof):null;
    $what=$a->kind==='comment'?'commented':esc_html($a->body);
    $out='<li class="act act-'.esc_attr($a->kind).'">'.pft_avatar((int)$a->user_id,'sm').'<div><p><b>'.esc_html(pfl_user_name((int)$a->user_id)).'</b> '.($a->kind==='comment'?'commented':$what);
    if($p)$out.=' on <a href="'.esc_url(pfl_app_url('proof',['id'=>$p->ID])).'">'.esc_html($p->post_title).'</a>';
    $out.='</p>';
    if($a->kind==='comment')$out.='<q>'.esc_html(wp_trim_words($a->body,18)).'</q>';
    return $out.'<small>'.pft_icon($icons[$a->kind]??'clock').esc_html(pfl_ago((int)$a->created)).'</small></div></li>';
}

/* ---------- Routing ---------- */
function pft_route(){
    static $r=null;
    if($r!==null)return $r;
    $topic=(string)get_query_var('pfl_topic');
    if(is_front_page()||is_home())return $r=['view'=>'home','topic'=>''];
    if(is_page()){
        $slug=get_post_field('post_name',get_queried_object_id());
        if(in_array($slug,['pricing','compare','for','reviews','demo','signup','login','invite','app'],true)){
            if($topic&&!array_key_exists($topic,pfl_topics($slug))){ return $r=['view'=>'404','topic'=>'']; }
            return $r=['view'=>$slug,'topic'=>$topic];
        }
        return $r=['view'=>'page','topic'=>''];
    }
    if(is_singular('post'))return $r=['view'=>'page','topic'=>''];
    return $r=['view'=>'404','topic'=>''];
}
add_action('template_redirect',function(){
    $r=pft_route();
    if($r['view']==='404'){ status_header(404); nocache_headers(); }
    if(in_array($r['view'],['signup','login'],true)&&is_user_logged_in()&&function_exists('pfl_ws')&&pfl_ws()&&$_SERVER['REQUEST_METHOD']!=='POST'){ wp_safe_redirect(pfl_app_url()); exit; }
},20);
add_filter('body_class',function($c){ $r=pft_route(); $c[]='v-'.$r['view']; return $c; });

/* ---------- Search metadata ---------- */
function pft_seo(){
    $r=pft_route(); $v=$r['view']; $t=$r['topic'];
    $site='Proofloft';
    $map=[
        'home'=>['Proofloft: the client portal for creative agencies','A branded client portal where creative agencies share work, collect pinned feedback and get approvals on every version. Free 14-day trial.'],
        'pricing'=>['Pricing: client portal plans from $29 a month','Proofloft pricing for creative agencies. Pay for your team\'s seats; clients are always free. Monthly or yearly, 14-day free trial, no card needed.'],
        'compare'=>['Compare Proofloft with email, project boards and spreadsheets','How a client portal for creative agencies compares with email threads, shared drives, general project boards and approval spreadsheets.'],
        'for'=>['Who Proofloft is for: branding, web, video and marketing agencies','How branding studios, web design agencies, video production companies and marketing agencies run client reviews in Proofloft.'],
        'reviews'=>['Proofloft reviews from creative agencies','What agency owners, designers and account managers say about using Proofloft as their client portal.'],
        'demo'=>['Book a 20-minute Proofloft demo','Pick a time for a 20-minute walkthrough of Proofloft, the client portal for creative agencies. We\'ll set up your first project with you.'],
        'signup'=>['Start your free trial','Create a Proofloft workspace for your agency. 14 days free, no card needed.'],
        'login'=>['Log in','Log in to your Proofloft workspace.'],
        'invite'=>['Join your team on Proofloft','Accept an invitation to a Proofloft workspace.'],
        'app'=>['Workspace','Your Proofloft workspace.'],
        '404'=>['Page not found','This page doesn\'t exist.'],
    ];
    if($t&&$v==='compare'){ $d=pft_compare_topics()[$t]; return [$d['title'],$d['meta']]; }
    if($t&&$v==='for'){ $d=pft_for_topics()[$t]; return [$d['title'],$d['meta']]; }
    if(isset($map[$v]))return $map[$v];
    $id=get_queried_object_id();
    return [get_the_title($id).' · '.$site,wp_trim_words(wp_strip_all_tags((string)get_post_field('post_content',$id)),28)];
}
add_filter('pre_get_document_title',function(){ [$title]=pft_seo(); return str_contains($title,'Proofloft')?$title:$title.' · Proofloft'; });
function pft_canonical(){
    $r=pft_route();
    if($r['view']==='home')return home_url('/');
    if($r['topic'])return pfl_url($r['view'].'/'.$r['topic']);
    if($r['view']==='404')return '';
    return get_permalink(get_queried_object_id());
}
function pft_noindex(){
    $r=pft_route();
    if(in_array($r['view'],['signup','login','invite','app','404'],true))return true;
    if($r['view']==='demo'&&(isset($_GET['booked'])||isset($_GET['cancelled'])))return true;
    return false;
}
add_filter('wp_robots',function($robots){
    if(pft_noindex()){ $robots['noindex']=true; $robots['follow']=true; unset($robots['max-image-preview']); }
    return $robots;
});
add_action('wp_head',function(){
    [$title,$desc]=pft_seo(); $canon=pft_canonical();
    $title=str_contains($title,'Proofloft')?$title:$title.' · Proofloft';
    echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    if($canon&&!pft_noindex())echo '<link rel="canonical" href="'.esc_url($canon).'">'."\n";
    $img=get_template_directory_uri().'/assets/og.png';
    foreach(['og:type'=>'website','og:site_name'=>'Proofloft','og:title'=>$title,'og:description'=>$desc,'og:url'=>$canon?:home_url('/'),'og:image'=>$img] as $k=>$v)echo '<meta property="'.$k.'" content="'.esc_attr($v).'">'."\n";
    echo '<meta name="twitter:card" content="summary_large_image">'."\n";
    $ld=pft_jsonld();
    if($ld)echo '<script type="application/ld+json">'.wp_json_encode(count($ld)===1?$ld[0]:['@context'=>'https://schema.org','@graph'=>$ld],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'."\n";
},2);

/** Structured data. Sample reviews are never included; ratings come only from real, published reviews. */
function pft_real_reviews(){
    return get_posts(['post_type'=>'pfl_review','post_status'=>'publish','numberposts'=>100,'meta_query'=>[['key'=>'_pfl_sample','compare'=>'NOT EXISTS']]]);
}
function pft_jsonld(){
    if(pft_noindex()||!function_exists('pfl_url'))return [];
    $r=pft_route(); $home=home_url('/'); $out=[];
    $org=['@type'=>'Organization','@id'=>$home.'#org','name'=>'Proofloft','url'=>$home,'logo'=>get_template_directory_uri().'/assets/logo.png'];
    $crumb=function($items)use($home){
        $list=[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$home]];
        foreach($items as $i=>[$n,$u])$list[]=['@type'=>'ListItem','position'=>$i+2,'name'=>$n,'item'=>$u];
        return ['@type'=>'BreadcrumbList','itemListElement'=>$list];
    };
    $app=['@type'=>'SoftwareApplication','name'=>'Proofloft','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web',
        'description'=>'Client portal for creative agencies: share work, collect pinned feedback and approvals on every version.',
        'offers'=>array_map(fn($k,$p)=>['@type'=>'Offer','name'=>$p['label'],'price'=>(string)$p['month'],'priceCurrency'=>'USD','url'=>pfl_url('pricing')],array_keys(PFL_PLANS),PFL_PLANS)];
    $real=pft_real_reviews();
    if($real){
        $sum=array_sum(array_map(fn($x)=>(int)pfl_meta($x,'rating',5),$real));
        $app['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>round($sum/count($real),1),'reviewCount'=>count($real),'bestRating'=>5];
    }
    switch($r['view']){
        case 'home':
            $out[]=$org;
            $out[]=['@type'=>'WebSite','@id'=>$home.'#site','name'=>'Proofloft','url'=>$home,'publisher'=>['@id'=>$home.'#org']];
            $out[]=$app; break;
        case 'pricing':
            $out[]=$app;
            $out[]=pft_faq_ld(pft_pricing_faq());
            $out[]=$crumb([['Pricing',pfl_url('pricing')]]); break;
        case 'reviews':
            $out[]=$app; $out[]=$crumb([['Reviews',pfl_url('reviews')]]); break;
        case 'compare': case 'for':
            $hub=$r['view']==='compare'?'Compare':'Who it\'s for';
            $items=[[$hub,pfl_url($r['view'])]];
            if($r['topic']){
                $d=$r['view']==='compare'?pft_compare_topics()[$r['topic']]:pft_for_topics()[$r['topic']];
                $items[]=[$d['h1'],pfl_url($r['view'].'/'.$r['topic'])];
                if(!empty($d['faq']))$out[]=pft_faq_ld($d['faq']);
            }
            $out[]=$crumb($items); break;
        case 'demo':
            $out[]=$crumb([['Book a demo',pfl_url('demo')]]); break;
    }
    return $out;
}
function pft_faq_ld($faq){
    return ['@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],$faq)];
}
function pft_pricing_faq(){
    return [
        ['Do clients need a paid seat?','No. Seats are for people at your agency. Invite as many people from each client as you like, for free.'],
        ['What happens when the trial ends?','Nothing is deleted. The workspace becomes read-only until an owner picks a plan, so clients can still open approved work.'],
        ['Can we switch plans or billing cycle later?','Yes, at any time from Billing. Yearly billing costs ten months\' price for twelve months.'],
        ['Is payment processing built in?','The plan structure, limits, invoices and plan changes are built in and run in test mode. Connect Stripe, Paddle or another provider through one filter when you launch.'],
        ['Where are our files stored?','Uploads live in a private folder on your own WordPress server and are only served to people with access to that proof.'],
    ];
}

/* Keep the front end clean for members: no admin bar, no WP login screen for logged-out app visits. */
add_filter('login_url',function($url,$redirect){
    if(is_admin()||!function_exists('pfl_url')||str_contains($url,'interim-login'))return $url;
    return $redirect?pfl_url('login',['redirect_to'=>$redirect]):$url;
},10,2);
