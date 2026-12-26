<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','gallery','caption']);
});
function fl_file($file){
    return esc_url(get_template_directory_uri().'/assets/'.$file);
}
function fl_icon($key,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2">'.($icons[$key]??'').'</svg>';
}
function fl_logo(){
    echo '<a href="'.esc_url(home_url('/')).'" class="logo"><img src="'.fl_file('mark.svg').'" alt="" width="45" height="47">Fizzloop</a>';
}
function fl_url($slug='',$args=[]){
    return esc_url(fz_url($slug,$args));
}
function fl_button($text,$href,$class='',$icon='arrow-right'){
    echo '<a class="btn '.$class.'" href="'.esc_url($href).'">'.esc_html($text).($icon?fl_icon($icon):'').'</a>';
}
function fl_hidden($op,$args=[]){
    wp_nonce_field('fz_'.$op);
    foreach(['fz_action'=>$op]+$args as $key=>$val) echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($val).'">';
}
function fl_cover($p){
    return esc_url(get_the_post_thumbnail_url($p,'large')?:fl_file(fz_data($p->ID)['model'].'.webp'));
}
function fl_save($p){
    $saved=fz_has($p->ID,'saved');
    $label=($saved?'Remove saved lab ':'Save lab ').$p->post_title;
    if(!is_user_logged_in()){
        echo '<a class="save" href="'.fl_url('login',['lab'=>$p->ID]).'" title="Log in to save" aria-label="'.esc_attr($label).'">'.fl_icon('bookmark',18).'</a>';
    }else{
        echo '<button type="button" class="save" data-id="'.$p->ID.'" aria-pressed="'.($saved?'true':'false').'" aria-label="'.esc_attr($label).'">'.fl_icon('bookmark',18).'</button>';
    }
}
function fl_card($p){
    $d=fz_data($p->ID);
    $done=fz_has($p->ID,'quiz');
    ?>
    <article class="card <?=esc_attr($d['model'])?>">
        <a class="cardlink" href="<?=esc_url(get_permalink($p))?>">
            <div class="art"><img src="<?=fl_cover($p)?>" width="600" height="400" alt=""></div>
            <div class="caption">
                <div class="split"><span class="tag"><?=esc_html($d['subject'])?></span><?php if($done):?><b class="done"><?=fl_icon('circle-check',16)?> Passed</b><?php endif;?></div>
                <h3><?=esc_html($p->post_title)?></h3>
                <div class="meta"><?=fl_icon('clock',16)?> <?=intval($d['minutes'])?> min <i></i> <?=fl_icon('chart-no-axes-column',17)?> <?=esc_html($d['level'])?></div>
            </div>
        </a>
        <?php fl_save($p);?>
    </article>
    <?php
}
function fl_paths($labs){
    $paths=[];
    foreach($labs as $p) $paths[fz_data($p->ID)['path']][]=$p;
    return $paths;
}
function fl_count($group){
    return count(array_filter($group,fn($p)=>fz_has($p->ID,'quiz')));
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('fizzloop',fl_file('site.css'),[],filemtime(__DIR__.'/assets/site.css'));
    wp_enqueue_script('fizzloop',fl_file('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
    wp_localize_script('fizzloop','Fizzloop',['ajax'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('fz_learn')]);
    if(is_singular('fz_lab')) wp_enqueue_script('fizzloop-models',fl_file('models.js'),['fizzloop'],filemtime(__DIR__.'/assets/models.js'),true);
});
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('edit_fz_labs'));
add_filter('pre_get_document_title',function($title){
    if(is_front_page()) return 'Fizzloop | Interactive science experiments website';
    if(is_page('pricing')) return 'Interactive science experiments pricing | Fizzloop';
    if(is_page('compare')) return 'Compare free and Plus science labs | Fizzloop';
    return wp_strip_all_tags(get_the_title()).' | Fizzloop';
});
add_filter('wp_robots',function($robots){
    if(is_page(['dashboard','login','join'])) $robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    $desc='Run interactive science experiments in your browser. Explore electricity, light, motion and space with online lessons and quick quizzes.';
    $image=fl_file('flask.webp');
    if(is_singular('fz_lab') && function_exists('fz_data')){
        $p=get_queried_object();
        $d=fz_data($p->ID);
        $desc=wp_trim_words(wp_strip_all_tags($p->post_content),30);
        $image=fl_cover($p);
        $schema=['@context'=>'https://schema.org','@type'=>'LearningResource','learningResourceType'=>'Interactive simulation',
            'name'=>$p->post_title,'url'=>get_permalink($p),'description'=>$desc,'educationalLevel'=>$d['level'],
            'about'=>$d['subject'],'timeRequired'=>'PT'.$d['minutes'].'M','image'=>$image,'isAccessibleForFree'=>true];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_AMP|JSON_HEX_TAG).'</script>';
    }elseif(is_page('pricing')) $desc='Explore free science experiments and quizzes. See what the optional one-time Plus challenge pack adds for learners.';
    elseif(is_page('compare')) $desc='Compare free interactive labs and Fizzloop Plus by experiments, quizzes, saved progress and one-time cost.';
    elseif(is_page('teachers')) $desc='Teach science with virtual experiments, custom prediction prompts and quizzes. See how your class is progressing.';
    elseif(is_page('courses')) $desc='Follow a science course in matter and light, space and flight, or energy and motion. Each lesson pairs a simulation with a quiz.';
    echo '<link rel="icon" href="'.fl_file('mark.svg').'"><meta name="description" content="'.esc_attr($desc).'"><meta property="og:image" content="'.$image.'">';
    if(is_front_page()) echo '<link rel="preload" href="'.$image.'" as="image">';
});
