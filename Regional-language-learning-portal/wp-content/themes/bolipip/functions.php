<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/learning.php';
require_once __DIR__.'/checkout.php';

function pip_pages(){
    return ['courses'=>'Language courses','course'=>'Course overview','lesson'=>'Lesson','pricing'=>'Pricing',
        'compare'=>'Compare languages','signup'=>'Sign up','login'=>'Log in','my-learning'=>'My learning','teach'=>'For instructors','studio'=>'Instructor studio'];
}
function pip_page(){
    return is_front_page()?'home':(is_page()?get_post_field('post_name',get_queried_object_id()):'other');
}
function pip_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg($args,$page?get_permalink($page):home_url('/'));
}
function pip_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function pip_icon($name){
    echo '<svg class="icon" aria-hidden="true"><use href="'.esc_url(pip_asset('icons.svg').'#'.$name).'"/></svg>';
}
function pip_link($slug,$label,$class='',$args=[],$arrow=false){
    echo '<a class="'.esc_attr($class).'" href="'.esc_url(pip_url($slug,$args)).'">'.esc_html($label);
    if ($arrow) pip_icon('arrow-right');
    echo '</a>';
}
function pip_cover($course){
    echo '<span class="cover" aria-hidden="true" style="--col:'.((int)$course['art']%4).';--row:'.intdiv((int)$course['art'],4).'"></span>';
}
function pip_can_teach(){
    return current_user_can('manage_options') || current_user_can('bolipip_teach');
}
add_action('init',function(){
    register_post_type('pip_course',['label'=>'Language courses','public'=>false,'show_ui'=>false,'supports'=>['title','author']]);
});
add_action('after_setup_theme',function(){
    add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('responsive-embeds');
});
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options')&&$show);
add_action('after_switch_theme',function(){
    add_role('pip_instructor','Bolipip Instructor',['read'=>true,'bolipip_teach'=>true]);
    $admin=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID'])[0]??1;
    foreach(pip_pages() as $key=>$title){
        if(!get_page_by_path($key)) wp_insert_post(['post_title'=>$title,'post_name'=>$key,'post_type'=>'page','post_status'=>'publish','comment_status'=>'closed','post_author'=>$admin]);
    }
    if(!get_option('pip_seeded')){
        $items=json_decode(require __DIR__.'/seed.php',true);
        foreach ($items as $item) {
            wp_insert_post(['post_type'=>'pip_course','post_name'=>sanitize_title($item['name']),'post_title'=>$item['name'],
                'post_author'=>$admin,'post_status'=>'publish','post_content'=>wp_slash(wp_json_encode($item))]);
        }
        update_option('pip_seeded',1);
    }
    flush_rewrite_rules();
});
add_action('template_redirect',function(){
    $view=pip_page();
    if(in_array($view,['my-learning','studio','signup','login','lesson'],true)){
        nocache_headers();
        add_filter('wp_robots','wp_robots_no_robots');
    }
    if(in_array($view,['my-learning','studio'],true)&&!is_user_logged_in()){
        wp_safe_redirect(pip_url('login',['next'=>$view]));exit;
    }
    if($view==='studio'&&!pip_can_teach()){ wp_safe_redirect(pip_url('teach'));exit; }
    if(in_array($view,['login','signup'],true)&&is_user_logged_in()){
        wp_safe_redirect(pip_url('my-learning'));exit;
    }
    if(in_array($view,['course','lesson'],true)){
        $course=pip_current();
        if(!$course||($view==='lesson'&&!isset($course['lessons'][pip_unit()]))){
            wp_safe_redirect(pip_url('courses'));exit;
        }
    }
});
function pip_seo(){
    $meta=[
        'home'=>['Bolipip | Regional Indian Language Learning Portal','Learn Indian languages with illustrated beginner courses, pronunciation audio, short quizzes and progress tracking. Try a free Hindi, Tamil or Bengali lesson.'],
        'courses'=>['Indian Language Courses for Beginners | Bolipip','Browse regional language courses with native scripts, pronunciation guides, short lessons and interactive quizzes.'],
        'pricing'=>['Regional Language Course Pricing | Bolipip','Compare free Indian language lessons and the one-time Bolipip Plus pass for additional practice.'],
        'compare'=>['Compare Regional Indian Language Courses | Bolipip','Compare Indian languages by region, native script and first greeting. Listen to examples before you choose a course.'],
        'teach'=>['Teach Indian Languages Online | Bolipip','Use the instructor studio to create language lessons, add pronunciation guides and share quizzes with learners.']
    ];
    if(pip_page()==='course'&&($c=pip_current())) return ['Learn '.$c['name'].' Online | Bolipip',$c['desc']];
    return $meta[pip_page()]??null;
}
add_filter('pre_get_document_title',fn($title)=>pip_seo()[0]??$title);
add_filter('get_canonical_url',function($url,$post){
    if(pip_page()==='course'&&($c=pip_current())) return pip_url('course',['language'=>$c['slug']]);
    return $url;
},10,2);
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.esc_url(pip_asset('mark.svg')).'">';
    if(!$meta=pip_seo())return;
    echo '<meta name="description" content="'.esc_attr($meta[1]).'"><meta property="og:title" content="'.esc_attr($meta[0]).'"><meta property="og:description" content="'.esc_attr($meta[1]).'"><meta property="og:image" content="'.esc_url(pip_asset('pip.webp')).'">';
    if(is_front_page()&&!is_singular())echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
    if(pip_page()==='course') {
        $c=pip_current();
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'Course','name'=>$c['name'].' for beginners',
            'description'=>$c['desc'],'provider'=>['@type'=>'Organization','name'=>'Bolipip','url'=>home_url('/')]],JSON_HEX_TAG).'</script>';
    }
});
add_action('wp_enqueue_scripts',function(){
    $dir=__DIR__.'/assets/';
    wp_enqueue_style('bolipip',pip_asset('theme.css'),[],filemtime($dir.'theme.css'));
    if(pip_page()!=='home')wp_enqueue_style('bolipip-learn',pip_asset('learn.css'),['bolipip'],filemtime($dir.'learn.css'));
    wp_enqueue_script('bolipip',pip_asset('site.js'),[],filemtime($dir.'site.js'),true);
    $data=['page'=>pip_page(),'assets'=>pip_asset(''),'logged'=>is_user_logged_in(),'endpoint'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('bolipip')];
    foreach(pip_pages() as $key=>$page)$data['routes'][$key]=pip_url($key);
    wp_add_inline_script('bolipip','const PIP='.wp_json_encode($data,JSON_HEX_TAG).';','before');
    if(pip_page()==='studio') wp_enqueue_script('bolipip-studio',pip_asset('studio.js'),['bolipip'],filemtime($dir.'studio.js'),true);
});
