<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['style','script','search-form','gallery','caption']);
});
add_filter('show_admin_bar','__return_false');
function cv_asset($path) {
    return esc_url(get_template_directory_uri().'/assets/'.$path);
}
function cv_icon($name,$size=20) {
    static $icons;
    $icons ??= json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function cv_logo() {
    return '<span class="logo"><img width="40" height="40" alt="" src="'.cv_asset('mark.svg').'">Cratevale</span>';
}
function cv_link($page='', $query=[]) {
    return esc_url(cv_url($page,$query));
}
function cv_form($action) {
    echo '<input type="hidden" name="cv_action" value="'.esc_attr($action).'">';
    echo '<input type="hidden" name="_cv" value="'.esc_attr(wp_create_nonce('cv_'.$action)).'">';
}
function cv_start($label='Get started free',$plan='') {
    $logged=is_user_logged_in();
    $url=$logged ? cv_link('workspace',$plan ? ['tab'=>'billing','select'=>$plan] : []) : cv_link('signup',$plan ? ['plan'=>$plan] : []);
    return '<a class="button" href="'.$url.'">'.esc_html($logged ? ($plan?'View billing':'Open workspace') : $label).cv_icon('arrow-right',19).'</a>';
}
const CV_INDUSTRIES=[
    'food'=>['wheat','Food & beverage','Turn standing orders into timely calls','Record case counts, flavor preferences, and delivery windows. After delivery, set a reminder before the next restock.','24 cases of cold brew','Confirm the café’s Friday delivery window.'],
    'industrial'=>['cog','Industrial supply','Keep repeat parts orders moving','Keep part numbers and pack sizes alongside the buyer’s details. Check in on a pending quote before the next maintenance cycle.','80 stainless ball valves','Confirm the part number with purchasing.'],
    'medical'=>['briefcase-medical','Medical supplies','Plan the next supply run','Track purchasing contacts and carton sizes by facility. Use follow-up dates to check inventory with each buyer. Keep patient details out of sales notes.','12 cartons of nitrile gloves','Check stock with the clinic buyer.'],
    'building'=>['hard-hat','Building materials','Follow each quote to the job site','Capture materials, the site contact, and the total on one sale. Set reminders to confirm quantities as each project phase approaches.','30 sheets of exterior plywood','Verify site access with the foreman.'],
    'beauty'=>['spray-can','Beauty & wellness','Stay ahead of salon restocks','Save a salon’s preferred products and last order in the customer history. Duplicate the sale when it’s time to replenish.','36 bottles of clarifying shampoo','Ask about adding the matching conditioner.']
];
add_action('wp_enqueue_scripts',function() {
    wp_enqueue_style('cratevale',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('cratevale',get_template_directory_uri().'/assets/site.js',[],filemtime(__DIR__.'/assets/site.js'),true);
});
function cv_meta() {
    if (is_front_page()) return ['Simple CRM for Niche Distributors | Cratevale','Manage customers, quotes, orders and reorder reminders in one simple CRM for niche distributors. Start free with two users.'];
    if (is_page('pricing')) return ['Distributor CRM Pricing | Cratevale','Compare monthly workspace plans for small and mid-sized distributors. Start with two free seats and add your team as you grow.'];
    if (is_page('compare')) return ['Distributor CRM vs Spreadsheets | Cratevale','Compare tracking quotes, order history, permissions and reorder reminders in a spreadsheet and Cratevale CRM.'];
    if (is_page('industries')) return ['CRM for Specialty Distributors | Cratevale','See how food, industrial, medical, building and beauty distributors manage repeat sales and wholesale accounts.'];
    return null;
}
add_filter('pre_get_document_title',fn($title)=>cv_meta()[0]??$title);
add_filter('wp_sitemaps_posts_query_args',function($args,$type) {
    if ($type==='page') {
        foreach (['login','signup','workspace','join'] as $slug) {
            $page=get_page_by_path($slug);
            if ($page) $args['post__not_in'][]=$page->ID;
        }
    }
    return $args;
},10,2);
add_filter('wp_robots',function($robots) {
    if (is_page(['login','signup','workspace','join'])) return ['noindex'=>true,'nofollow'=>true];
    return $robots;
});
add_action('wp_head',function() {
    echo '<link rel="icon" href="'.cv_asset('mark.svg').'" type="image/svg+xml">';
    if (is_front_page()) echo '<link rel="preload" as="image" href="'.cv_asset('valley.webp').'"><link rel="canonical" href="'.esc_url(home_url('/')).'">';
    $meta=cv_meta();
    if (!$meta) return;
    echo '<meta name="description" content="'.esc_attr($meta[1]).'"><meta property="og:title" content="'.esc_attr($meta[0]).'"><meta property="og:description" content="'.esc_attr($meta[1]).'"><meta property="og:image" content="'.cv_asset('valley.webp').'">';
    if (is_front_page() && defined('CV_PLANS')) {
        $offers=[];
        foreach (CV_PLANS as [$name,$price]) $offers[]=['@type'=>'Offer','name'=>$name,'price'=>$price,'priceCurrency'=>'USD','url'=>cv_url('pricing')];
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Cratevale','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','description'=>$meta[1],'offers'=>$offers]).'</script>';
    }
});
