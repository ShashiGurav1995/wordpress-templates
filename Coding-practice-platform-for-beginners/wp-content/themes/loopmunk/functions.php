<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script']);
});
function lm_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function lm_icon($key,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg class="icon" width="'.intval($size).'" height="'.intval($size).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$key]??'').'</svg>';
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('loopmunk',lm_asset('site.css'),[],filemtime(__DIR__.'/assets/site.css'));
    wp_enqueue_style('loopmunk-inner',lm_asset('inner.css'),['loopmunk'],filemtime(__DIR__.'/assets/inner.css'));
    wp_enqueue_script('loopmunk',lm_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
    wp_localize_script('loopmunk','loopmunk',['ajax'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('lm_actions'),'member'=>is_user_logged_in(),'signup'=>home_url('/signup/')]);
});
function lm_meta(){
    $meta=[
        'courses'=>['Beginner coding courses','Browse short coding courses in Python, JavaScript, HTML, CSS and SQL. Filter by subject and practice with interactive exercises.'],
        'practice'=>['Coding practice for beginners','Try hands-on coding challenges and quick quizzes. Fill in code, check your work and learn from hints.'],
        'pricing'=>['Coding practice pricing | Free vs Plus','Compare free beginner coding courses with Loopmunk Plus. Explore included lessons, quizzes and pricing.'],
        'instructors'=>['Coding lessons for instructors and trainers','Create guided coding exercises, write quizzes and track class progress with Loopmunk.']
    ];
    if(is_front_page())return ['Coding practice platform for beginners','Learn to code with short interactive lessons, coding challenges and quizzes. Start Python, JavaScript, HTML, CSS or SQL for free.'];
    $id=get_queried_object_id();
    if(is_singular(['lm_course','lm_lesson']))return [get_the_title($id).' | Beginner coding '.(is_singular('lm_course')?'course':'lesson'),lm_field($id,'intro')];
    return $meta[get_post_field('post_name',$id)]??[is_404()?'Page not found':get_the_title($id),'Practice coding with Loopmunk.'];
}
add_filter('pre_get_document_title',fn()=>function_exists('lm_courses')?esc_html(lm_meta()[0].' | Loopmunk'):'Loopmunk');
add_action('wp_head',function(){
    if(!function_exists('lm_courses'))return;
    [$title,$description]=lm_meta();
    echo '<link rel="icon" href="'.esc_url(lm_asset('mark.svg')).'"><meta name="description" content="'.esc_attr($description).'"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($description).'"><meta property="og:image" content="'.esc_url(lm_asset('valley.webp')).'">';
    if(is_front_page())echo '<link rel="canonical" href="'.esc_url(home_url('/')).'"><link rel="preload" as="image" href="'.esc_url(lm_asset('valley.webp')).'">';
    if(is_singular('lm_course')){
        $schema=['@context'=>'https://schema.org','@type'=>'Course','name'=>get_the_title(),'description'=>$description,'provider'=>['@type'=>'Organization','name'=>'Loopmunk','url'=>home_url('/')],'isAccessibleForFree'=>!lm_field(get_queried_object_id(),'plus')];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
add_filter('wp_robots',function($robots){
    if(is_page(['signup','login','progress','checkout'])||is_singular('lm_lesson'))$robots['noindex']=true;
    return $robots;
});
function lm_brand(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="43" height="42" src="<?=esc_url(lm_asset('mark.svg'))?>" alt="">Loopmunk</a>
<?php }
function lm_art($id){
    $art=lm_field($id,'art');
    [$world,$img]=(['python'=>[1,'python'],'javascript'=>[2,'javascript'],'html5'=>[3,'html5'],'sql'=>[4,'azuresqldatabase'],'css3'=>[4,'css3']])[$art]??[2,'mark'];
    echo '<div class="cover world'.$world.'"><img class="lang '.esc_attr($art).'" src="'.esc_url(lm_asset($img.'.svg')).'" alt="">';
    if($art==='html5')echo '<img class="lang css-pair" src="'.esc_url(lm_asset('css3.svg')).'" alt="">';
    echo '</div>';
}
function lm_stats($id){
    $units=lm_lessons($id);
    $ids=wp_list_pluck($units,'ID');
    $done=array_intersect($ids,lm_records());
    $remaining=array_diff($ids,$done);
    return [count($units),count($done),array_sum(array_map(fn($unit)=>(int)lm_field($unit,'minutes'),$ids)),reset($remaining)?:reset($ids)];
}
function lm_card($course){
    $id=$course->ID;
    [$count,$done,$minutes]=lm_stats($id);
    $saved=in_array($id,lm_records('saved'),true);
    $plus=lm_field($id,'plus');?>
    <article class="card" data-topic="<?=esc_attr(lm_field($id,'topic'))?>" data-access="<?=$plus?'Plus':'Free'?>">
        <a href="<?=esc_url(get_permalink($id))?>">
            <?php lm_art($id); ?>
            <div class="card-body">
                <div class="level"><?=lm_icon('chart-no-axes-column',16)?> Beginner <?php if($plus): ?><span class="plus">Plus</span><?php endif;?></div>
                <h3><?=esc_html($course->post_title)?></h3>
                <div class="stats"><span><?=lm_icon('book-open',16)?> <?=$count?> lessons</span><span><?=lm_icon('clock',16)?> <?=$minutes?> min</span></div>
                <?php if($done): lm_bar($count,$done);endif;?>
            </div>
        </a>
        <button class="save" aria-pressed="<?=$saved?'true':'false'?>" aria-label="Save <?=esc_attr($course->post_title)?>" data-save="<?=$id?>"><?=lm_icon('bookmark',19)?></button>
    </article>
<?php }
function lm_bar($count,$done){
    $percent=$count?round(100*$done/$count):0;
    echo '<div class="bar"><span style="width:'.$percent.'%"></span></div><small>'.$done.' of '.$count.' complete · '.$percent.'%</small>';
}
function lm_start_url(){
    foreach(lm_courses() as $c)if(lm_access($c->ID)&&($first=lm_lessons($c->ID)))return get_permalink($first[0]);
    return lm_url('courses');
}
function lm_rows($course,$active=0){
    $id=$course->ID;
    $has=lm_access($id);
    foreach(lm_lessons($id) as $i=>$l):
        $quiz=lm_field($l->ID,'options')!=='';
        $done=in_array($l->ID,lm_records(),true);
        $selected=$active===$l->ID;?>
        <a class="lesson-row <?=$selected?'selected':''?> <?=$done?'passed':''?>" href="<?=esc_url($has?get_permalink($l):lm_url('pricing'))?>">
            <?=lm_icon(!$has?'lock-keyhole':($done?'circle-check':($quiz?'list-checks':'square-terminal')),20)?>
            <span><?=esc_html($l->post_title)?></span><small><?=absint(lm_field($l->ID,'minutes'))?> min</small>
        </a>
    <?php endforeach;
}
