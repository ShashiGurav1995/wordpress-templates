<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['style','script','search-form']);
});
add_filter('show_admin_bar','__return_false');
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('rivetloop',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_style('rivetloop-app',get_theme_file_uri('assets/workspace.css'),['rivetloop'],filemtime(__DIR__.'/assets/workspace.css'));
    wp_enqueue_style('rivetloop-mobile',get_theme_file_uri('assets/mobile.css'),['rivetloop-app'],filemtime(__DIR__.'/assets/mobile.css'));
    wp_enqueue_script('rivetloop', get_theme_file_uri('assets/site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
});
function rv_icon($icon,$size=20) {
    return '<svg class="icon" width="'.(int)$size.'" height="'.(int)$size.'" aria-hidden="true"><use href="'.esc_url(get_theme_file_uri('assets/icons.svg').'#'.$icon).'"/></svg>';
}
function rv_brand() {
    echo '<a class="brand" href="'.esc_url(home_url('/')).'"><img width="41" height="41" src="'.esc_url(get_theme_file_uri('assets/rivet.svg')).'" alt="">Rivetloop</a>';
}
function rv_link($slug,$label,$class='',$icon='') {
    $url = str_starts_with($slug,'#') ? home_url('/').$slug : rl_url($slug);
    echo '<a class="'.esc_attr($class).'" href="'.esc_url($url).'">'.esc_html($label).($icon?rv_icon($icon):'').'</a>';
}
function rv_cta() {
    is_user_logged_in() ? rv_link('workspace','Open workspace','btn','arrow-right') : rv_link('signup','Get started free','btn','arrow-right');
}
function rv_industries() {
    return [
        'facilities'=>['Facilities','building-2','Keep every building on schedule','Schedule weekly inspections, assign each floor to a technician and keep a record of every completed round.','Check emergency lighting','West wing','Weekly'],
        'manufacturing'=>['Manufacturing','factory','Plan around the production line','Assign routine checks to machine operators and see overdue work before the next shift starts.','Inspect conveyor belt','Line 04','Daily'],
        'hvac'=>['HVAC & Plumbing','wind','Remember every service visit','Track recurring service calls by customer location. Keep filter sizes and access instructions with the job.','Replace air filters','South roof','Quarterly'],
        'property'=>['Property management','house-plug','Keep up with every property','Give each building a service schedule. Keep contractor notes in one place and see who completed the last check.','Test garage doors','Grove apartments','Monthly'],
        'field'=>['Field service','truck','Make repeat visits routine','Set a cadence for every customer site. Give each technician a personal list of jobs with the next due date.','Service generator','East depot','Monthly'],
    ];
}
function rv_meta() {
    $pages = [
        'pricing'=>['Pricing for recurring maintenance management software','Compare Rivetloop plans for small and mid-sized maintenance teams. Start free with three people and ten schedules.'],
        'product-tour'=>['Recurring maintenance software demo','Try a sample recurring HVAC inspection, mark it complete and see the next service date.'],
        'compare'=>['Maintenance software vs spreadsheets','Compare recurring work orders, technician access and due date alerts in Rivetloop with spreadsheet tracking.'],
        'industries'=>['Maintenance scheduling software by industry','Explore recurring maintenance schedules for facilities, HVAC, manufacturing, property managers and field service teams.']
    ];
    if (is_front_page()) return ['Recurring maintenance management software','Plan repeat jobs, assign technicians and track every due date in one shared maintenance dashboard. Start free with Rivetloop.'];
    return $pages[get_post_field('post_name',get_queried_object_id())]??null;
}
add_filter('pre_get_document_title',function($title){
    $meta=rv_meta();
    return $meta ? $meta[0].' | Rivetloop' : $title;
});
add_filter('wp_robots',function($robots){
    if (is_page(['login','signup','workspace'])) $robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.esc_url(get_theme_file_uri('assets/rivet.svg')).'">';
    $meta=rv_meta();
    if (!$meta) return;
    echo '<meta name="description" content="'.esc_attr($meta[1]).'">';
    echo '<meta property="og:title" content="'.esc_attr($meta[0].' | Rivetloop').'"><meta property="og:image" content="'.esc_url(get_theme_file_uri('assets/tech.webp')).'">';
    if (is_front_page()) {
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Rivetloop','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','description'=>$meta[1],'offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']]).'</script>';
    }
});
function rv_notice(){
    $messages=[
        'invalid'=>'Check the required fields and try again.', 'credentials'=>'Email or password incorrect. Please try again.',
        'expired'=>'This invitation has expired. Ask your owner for a new link.', 'limit'=>'Plan limit reached. Ask the owner to review the workspace plan.',
        'account'=>'Unable to create this account. Already registered? Try logging in.',
        'denied'=>'You don’t have permission to do that.', 'saved'=>'Changes saved.', 'invited'=>'Invite created. Share the private link with one teammate.',
        'deleted'=>'Schedule deleted.', 'missing'=>'This schedule is no longer available.', 'stale'=>'This job has changed. Check its latest due date.',
        'done'=>'Job completed. The next occurrence is scheduled.', 'offline'=>'Paid checkout is not configured on this site.',
        'stripe'=>'We couldn’t reach billing. Please try again later.',
    ];
    $key=sanitize_key($_GET['notice']??'');
    if (isset($messages[$key])) echo '<p class="notice '.(in_array($key,['saved','invited','deleted','done'])?'ok':'').'" role="status">'.esc_html($messages[$key]).'</p>';
}
