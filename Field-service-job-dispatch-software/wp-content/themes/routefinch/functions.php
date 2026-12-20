<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script']);
    remove_action('wp_head','print_emoji_detection_script',7);
});
add_filter('show_admin_bar','__return_false');
function fin_asset($name) {
    return esc_url(get_template_directory_uri().'/assets/'.$name);
}
function fin_icon($name,$size=22) {
    echo '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" class="icon" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><use href="'.fin_asset('icons.svg').'#'.esc_attr($name).'"/></svg>';
}
function fin_logo() { ?>
<a class="logo" href="<?=esc_url(home_url('/'))?>"><img src="<?=fin_asset('mark.svg')?>" width="43" height="40" alt="">Routefinch</a>
<?php }
function fin_link($page='',$args=[]) {return esc_url(rf_url($page,$args));}
function fin_cta($label='Get started free',$plan='starter') { ?>
<a class="btn" href="<?=is_user_logged_in()?fin_link('workspace',$plan==='starter'?[]:['tab'=>'billing','pick'=>$plan]):fin_link('signup',['plan'=>$plan])?>"><?=esc_html(is_user_logged_in()?'Open workspace':$label)?><?php fin_icon('arrow-right',19)?></a>
<?php }
function fin_demo() { ?>
<button class="btn outline" data-tour><?php fin_icon('circle-play',21)?>See how it works</button>
<?php }
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('routefinch',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('routefinch',fin_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
});
function fin_seo() {
    $pages=[
        'home'=>['Field Service Job Dispatch Software for Small Teams','Schedule jobs, dispatch technicians and track field visits in Routefinch. Start with a free two-person workspace and an online booking link.'],
        'booking'=>['Field Service Booking & Scheduling Software','Collect service requests, review preferred times and assign your crew with a shareable field service booking form.'],
        'pricing'=>['Field Service Dispatch Software Pricing','Compare Routefinch plans and monthly prices for service businesses with 2, 10 or 30 team members.'],
        'compare'=>['Field Service Dispatch Software vs Spreadsheets','Compare spreadsheets with Routefinch for customer booking, scheduling, job alerts and crew permissions.']
    ];
    return $pages[is_front_page()?'home':get_post_field('post_name',get_queried_object_id())]??null;
}
add_filter('pre_get_document_title',function($title){
    return fin_seo()?fin_seo()[0].' | Routefinch':$title;
});
add_filter('wp_robots',function($rules){
    if (is_page(['login','signup','workspace','request-service'])) $rules['noindex']=true;
    return $rules;
});
add_action('wp_head',function(){
    $seo=fin_seo();
    echo '<link rel="icon" href="'.fin_asset('mark.svg').'"><link rel="preload" href="'.fin_asset('dm-sans.woff2').'" as="font" type="font/woff2" crossorigin>';
    if (!$seo) return;
    echo '<meta name="description" content="'.esc_attr($seo[1]).'"><meta property="og:title" content="'.esc_attr($seo[0]).'"><meta property="og:image" content="'.fin_asset('crew.webp').'">';
    if (is_front_page()) {
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Routefinch','operatingSystem'=>'Web','applicationCategory'=>'BusinessApplication','description'=>$seo[1],'url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']]).'</script>';
    }
});
