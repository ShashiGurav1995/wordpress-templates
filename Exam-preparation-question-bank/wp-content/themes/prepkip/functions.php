<?php
defined('ABSPATH') || exit;
require __DIR__.'/seed.php';
require __DIR__.'/accounts.php';

function pk_types(){
    register_post_type('pk_course',[
        'label'=>'Exam courses','labels'=>['singular_name'=>'Exam course','add_new_item'=>'Add exam course','edit_item'=>'Edit exam course'],
        'public'=>true,'rewrite'=>['slug'=>'course'],'menu_icon'=>'dashicons-welcome-learn-more',
        'supports'=>['title','editor','author','page-attributes','revisions']
    ]);
}
add_action('init','pk_types');
add_filter('manage_pk_course_posts_columns',function($cols){
    return array_slice($cols,0,2,true)+['exam'=>'Exam','subject'=>'Subject','questions'=>'Questions','plus'=>'Plan']+$cols;
});
add_action('manage_pk_course_posts_custom_column',function($column,$id){
    if($column==='questions')echo count(pk_bank(pk_meta($id,'questions')));
    if($column==='plus')echo pk_meta($id,'plus')?'Plus':'Free';
    if(in_array($column,['exam','subject'],true))echo esc_html(pk_meta($id,$column));
},10,2);
add_action('after_setup_theme',function(){add_theme_support('title-tag');});
add_action('wp_enqueue_scripts',function(){
    $base=get_theme_file_uri('assets/');
    wp_enqueue_style('prepkip',$base.'site.css',[],filemtime(__DIR__.'/assets/site.css'));
    wp_enqueue_script('prepkip',$base.'site.js',[],filemtime(__DIR__.'/assets/site.js'),true);
    wp_localize_script('prepkip','pk',['ajax'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('pk_action'),
        'progress'=>pk_progress(),'user'=>get_current_user_id(),'base'=>pk_url('progress'),'key'=>'prepkip:'.home_url('/')]);
});
add_filter('show_admin_bar',function($show){return current_user_can('edit_posts') && $show;});
function pk_url($path=''){
    return esc_url(home_url('/'.($path?trailingslashit($path):'')));
}
function pk_meta($id,$key){
    return (string)get_post_meta($id,'_pk_'.$key,true);
}
function pk_bank($raw){
    $items=[];
    foreach(preg_split('/\R/',trim($raw)) as $line){
        if(!trim($line)) continue;
        $cols=array_map('trim',explode('|',$line));
        if(count($cols)<5 || count($cols)>7 || in_array('',$cols,true)) continue;
        $why=array_pop($cols);
        $letter=strtoupper(array_pop($cols));
        if(strlen($letter)!==1) continue;
        $key=strpos('ABCD',$letter);
        $q=array_shift($cols);
        if($key===false || $key>=count($cols)) continue;
        $items[]=['q'=>$q,'answers'=>$cols,'correct'=>$key,'why'=>$why,'uid'=>substr(md5($line),0,12)];
    }
    return $items;
}
function pk_course($id){
    $exam=pk_meta($id,'exam');
    return ['id'=>$id,'exam'=>$exam,'subject'=>pk_meta($id,'subject'),'name'=>get_the_title($id),
        'url'=>get_permalink($id),'plus'=>boolval(pk_meta($id,'plus')),'items'=>pk_bank(pk_meta($id,'questions'))];
}
function pk_courses(){
    static $courses;
    return $courses??=array_map('pk_course',get_posts(['post_type'=>'pk_course','numberposts'=>-1,'fields'=>'ids','orderby'=>'menu_order ID','order'=>'ASC']));
}
function pk_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
add_action('add_meta_boxes_pk_course',function(){
    add_meta_box('pk_bank','Question bank',function($post){
        $id=$post->ID;
        wp_nonce_field('pk_edit','pk_edit');
        ?>
        <p>Write the lesson in the editor above. Each course contains a lesson and its own practice set.</p>
        <label>Exam <input required name="pk_exam" value="<?=esc_attr(pk_meta($id,'exam'))?>"></label>
        <label>Subject <input required name="pk_subject" value="<?=esc_attr(pk_meta($id,'subject'))?>"></label>
        <label><input type="checkbox" name="pk_plus" <?=checked(pk_meta($id,'plus'),1,false)?>> Plus practice set</label>
        <p>Use one line per question with two to four answers. Separate fields with | and mark the correct answer with its letter.</p>
        <p><code>What is 2 + 2? | 3 | 4 | 6 | 8 | B | Adding two pairs gives four.</code></p>
        <textarea rows="12" class="widefat" name="pk_questions"><?=esc_textarea(pk_meta($id,'questions'))?></textarea>
        <?php
        $raw=pk_meta($id,'questions');
        $lines=preg_split('/\R/',trim($raw),-1,PREG_SPLIT_NO_EMPTY);
        $valid=count(pk_bank($raw));
        echo '<p>'.$valid.' valid questions. '.($valid<count($lines)?'<strong>Some rows are invalid and will be skipped. Check the format above.</strong>':'').'</p>';
    },'pk_course','normal','high');
});
add_action('save_post_pk_course',function($id){
    if(!current_user_can('edit_post',$id)||!isset($_POST['pk_edit'])||!wp_verify_nonce($_POST['pk_edit'],'pk_edit')||wp_is_post_autosave($id))return;
    foreach(['exam','subject','questions'] as $k){
        $v=wp_unslash($_POST['pk_'.$k]??'');
        update_post_meta($id,'_pk_'.$k,$k==='questions'?sanitize_textarea_field($v):sanitize_text_field($v));
    }
    update_post_meta($id,'_pk_plus',isset($_POST['pk_plus'])?1:0);
});
add_filter('pre_get_document_title',function($title){
    if(is_front_page())return 'Exam Preparation Question Bank & Practice Quizzes | PrepKip';
    if(is_singular('pk_course'))return pk_meta(get_the_ID(),'exam').' '.get_the_title().' Practice Questions | PrepKip';
    if(is_page())return get_the_title().' | PrepKip';
    return $title;
});
add_filter('wp_robots',function($robots){
    if(is_page(['progress','account'])||isset($_GET['practice']))$robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    $desc='Prepare for your exam with short lessons, practice questions, step-by-step answers and progress tracking at PrepKip.';
    if(is_page('courses'))$desc='Browse PrepKip exam courses by subject, exam and plan. Study a short lesson, then practice with an interactive quiz.';
    if(is_page('question-bank'))$desc='Search the PrepKip exam preparation question bank. Pick a practice set, check answers and bookmark questions for revision.';
    if(is_page('instructors'))$desc='Build exam lessons and quizzes with detailed answer explanations in the PrepKip instructor tools.';
    if(is_page('pricing'))$desc='Explore free exam preparation and the PrepKip Plus practice sets with one-time pricing.';
    if(is_page('compare'))$desc='Compare PrepKip Free and Plus question banks, lessons, practice tools and prices by exam.';
    if(is_singular('pk_course'))$desc=wp_trim_words(wp_strip_all_tags(get_the_content()),27);
    echo '<meta name="description" content="'.esc_attr($desc).'"><link rel="icon" href="'.esc_url(get_theme_file_uri('assets/mark.svg')).'">';
    echo '<meta property="og:title" content="'.esc_attr(wp_get_document_title()).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:image" content="'.esc_url(get_theme_file_uri('screenshot.png')).'">';
    if(is_front_page())echo '<link rel="canonical" href="'.pk_url().'">';
});
