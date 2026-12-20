<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script']);
    remove_action('wp_head','print_emoji_detection_script',7);
});
add_filter('show_admin_bar','__return_false');
function lume_asset($file) {return esc_url(get_template_directory_uri().'/assets/'.$file);}
function lume_icon($name,$size=20) {
    echo '<svg class="ico" aria-hidden="true" width="'.$size.'" height="'.$size.'" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><use href="'.lume_asset('icons.svg').'#'.esc_attr($name).'"/></svg>';
}
function lume_logo() { ?>
<a href="<?=esc_url(home_url('/'))?>" class="logo"><img width="38" height="38" src="<?=lume_asset('mark.svg')?>" alt="">Branchlume</a>
<?php }
function lume_link($page='',$args=[]) {return esc_url(bl_url($page,$args));}
function lume_cta($text='Get started free',$plan='starter') {
    $url=is_user_logged_in()?lume_link('workspace',$plan==='starter'?[]:['tab'=>'billing','pick'=>$plan]):lume_link('signup',['plan'=>$plan]);
    ?><a class="btn" href="<?=$url?>"><?=is_user_logged_in()?'Open workspace':esc_html($text)?><?php lume_icon('arrow-right',19)?></a><?php
}
function lume_nav_item($page,$label,$icon,$anchor='') { ?>
<a href="<?=lume_link($page).$anchor?>"><?php lume_icon($icon)?><?=esc_html($label)?></a>
<?php }
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('branchlume',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    if (is_page(['workspace','signup','login'])) wp_enqueue_style('lume-app',lume_asset('app.css'),['branchlume'],filemtime(__DIR__.'/assets/app.css'));
    wp_enqueue_script('lume-site',lume_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
    if(is_front_page() || is_page('demo')) wp_enqueue_script('lume-demo',lume_asset('demo.js'),[],filemtime(__DIR__.'/assets/demo.js'),true);
});
function lume_seo() {
    $pages=[
        'home'=>['Multi-Location Franchise Operations Dashboard','Manage franchise checklists, location performance, issues and team permissions from a single dashboard. Start free with three users.'],
        'checklists'=>['Franchise Checklists for Multi-Location Teams','Create an opening checklist for each branch. Record progress, flag a problem and confirm completed work with manager approval.'],
        'pricing'=>['Franchise Operations Software Pricing','Compare monthly Branchlume plans for franchise teams of 3, 10 or 30 users with multiple locations.'],
        'compare'=>['Franchise Dashboard vs Spreadsheets','Compare spreadsheet workflows with location-level permissions, issue alerts, checklist reviews and reporting in Branchlume.'],
        'demo'=>['Interactive Franchise Operations Dashboard Demo','Explore a sample network of 24 stores. Filter by location and date, view open issues and try an opening checklist.']
    ];
    return $pages[is_front_page()?'home':get_post_field('post_name',get_queried_object_id())]??null;
}
add_filter('pre_get_document_title',fn($title)=>lume_seo()?lume_seo()[0].' | Branchlume':$title);
add_filter('wp_robots',function($rules){
    if(is_page(['signup','login','workspace'])) $rules['noindex']=true;
    return $rules;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.lume_asset('mark.svg').'"><link rel="preload" href="'.lume_asset('plus-jakarta-sans.woff2').'" as="font" type="font/woff2" crossorigin>';
    $seo=lume_seo();
    if(!$seo) return;
    echo '<meta name="description" content="'.esc_attr($seo[1]).'"><meta property="og:title" content="'.esc_attr($seo[0]).'"><meta property="og:description" content="'.esc_attr($seo[1]).'"><meta property="og:image" content="'.lume_asset('village.webp').'">';
    if(is_front_page()){
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Branchlume','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','url'=>home_url('/'),'description'=>$seo[1],'offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']]).'</script>';
    }
});
