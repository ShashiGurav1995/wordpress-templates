<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/reviews.php';
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','gallery','caption']);
});
function rf_asset($path){
    return esc_url(get_template_directory_uri().'/assets/'.$path);
}
function rf_icon($key,$size=19){
    static $paths;
    $paths??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.($paths[$key]??'').'</svg>';
}
function rf_logo(){
    echo '<a class="brand" href="'.esc_url(home_url('/')).'"><img width="39" height="39" src="'.rf_asset('mark.svg').'" alt="">Rifflark</a>';
}
function rf_link($slug='',$args=[]){
    return esc_url(rl_url($slug,$args));
}
function rf_photo($id){
    $d=rl_data($id);
    $i=(int)$d['image'];
    $custom=get_the_post_thumbnail_url($id,'large');
    if($custom) return '<img class="photo" alt="" src="'.esc_url($custom).'">';
    return '<span aria-hidden="true" class="photo '.($i?'portrait':'maya').'" style="--x:'.(max(0,$i-1)%3*50).'%;--y:'.($i>3?100:0).'%"></span>';
}
function rf_button($label,$url,$class=''){
    echo '<a class="btn '.$class.'" href="'.esc_url($url).'">'.esc_html($label).' '.rf_icon('arrow-right').'</a>';
}
function rf_form($op,$fields=[]){
    wp_nonce_field('rl_'.$op);
    foreach(['rl_action'=>$op]+$fields as $k=>$v) echo '<input type="hidden" name="'.esc_attr($k).'" value="'.esc_attr($v).'">';
}
function rf_stars($n){
    echo '<span class="stars" aria-label="'.(int)$n.' out of 5">'.str_repeat(rf_icon('star',16),(int)$n).'</span>';
}
function rf_card($c,$course=false){
    $d=rl_data($c->ID);
    $title=$course?$c->post_title:$d['teacher'];
    $subtitle=$course?$d['teacher']:$d['style'];
    ?>
    <a class="card" href="<?=esc_url(get_permalink($c))?>">
        <div class="cover"><?=rf_photo($c->ID)?><span class="tag"><?=esc_html($d['instrument'])?></span></div>
        <div class="details">
            <h3><?=esc_html($title)?></h3>
            <p><?=esc_html($subtitle)?> · <?=esc_html($d['level'])?></p>
            <div class="split"><span><b>$<?=(int)$d['rate']?></b> / 45 min</span><span class="round"><?=rf_icon('arrow-up-right')?></span></div>
        </div>
    </a>
    <?php
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('rifflark',rf_asset('site.css'),[],filemtime(__DIR__.'/assets/site.css'));
    wp_enqueue_script('rifflark',rf_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
});
add_filter('show_admin_bar',function($show){return current_user_can('edit_rl_courses') && $show;});
add_filter('pre_get_document_title',function($title){
    if(is_front_page()) return 'Rifflark | Live music lesson booking platform';
    return (is_page(['book','pricing','reviews'])?'Live music lessons · ':'').wp_strip_all_tags(get_the_title()).' | Rifflark';
});
add_filter('wp_robots',function($robots){
    if(is_page(['login','join','studio','practice'])) $robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    $desc='Find a music teacher, compare prices and book live one-on-one online music lessons for guitar, piano, singing, drums, violin or saxophone.';
    if(is_singular('rl_course')) $desc=wp_trim_words(wp_strip_all_tags(get_the_content()),24);
    elseif(is_page('teachers')) $desc='Find an online music teacher by instrument, style or level. See upcoming lesson times and compare one-on-one rates.';
    elseif(is_page('courses')) $desc='Browse live music courses for beginners and experienced players. Explore guided practice exercises and quizzes, then book a one-on-one session.';
    elseif(is_page('pricing')) $desc='Compare prices for 45-minute live music lessons by instrument, level and instructor. Choose a time and pay per lesson.';
    elseif(is_page('reviews')) $desc='Read learner reviews of live online music lessons and explore the teaching styles behind them.';
    elseif(is_page('book')) $desc='Book a private online music lesson. Choose an instructor and reserve an available 45-minute slot.';
    echo '<meta name="description" content="'.esc_attr($desc).'"><meta property="og:image" content="'.rf_asset('hero.webp').'"><link rel="icon" href="'.rf_asset('mark.svg').'">';
    if(is_front_page()) echo '<link rel="preload" as="image" href="'.rf_asset('hero.webp').'">';
    if(is_singular('rl_course') && function_exists('rl_data')){
        $d=rl_data(get_queried_object_id());
        $schema=[
            '@context'=>'https://schema.org','@type'=>'Course','name'=>get_the_title(),
            'url'=>get_permalink(),'description'=>wp_strip_all_tags(get_the_content()),
            'provider'=>['@type'=>'Organization','name'=>'Rifflark','url'=>home_url('/')],
            'educationalLevel'=>$d['level'],
            'hasCourseInstance'=>[
                '@type'=>'CourseInstance','courseMode'=>'online',
                'instructor'=>['@type'=>'Person','name'=>$d['teacher']],
                'offers'=>['@type'=>'Offer','priceCurrency'=>'USD','price'=>(int)$d['rate'],'url'=>rl_url('book',['course'=>get_queried_object_id()])]
            ]
        ];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP).'</script>';
    }
});
