<?php
defined('ABSPATH')||exit;
add_action('after_setup_theme',function(){
 add_theme_support('title-tag');
 add_theme_support('post-thumbnails');
 add_theme_support('html5',['script','style']);
});
add_filter('show_admin_bar','__return_false');
function twig_asset($file){return esc_url(get_template_directory_uri().'/assets/'.$file);}
function twig_link($page='',$args=[]){return esc_url(ftw_url($page,$args));}
function twig_icon($key,$size=20){
 static $icons;
 $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
 if(in_array($key,['fire','star']))return '<img class="symbol" src="'.twig_asset($key.'.svg').'" width="'.$size.'" height="'.$size.'" alt="">';
 return '<svg class="sym '.esc_attr($key).'" width="'.$size.'" height="'.$size.'" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">'.($icons[$key]??'').'</svg>';
}
function twig_form($action,$id=0){
 echo '<input type="hidden" name="_wpnonce" value="'.esc_attr(wp_create_nonce('ftw_action')).'">';
 echo '<input type="hidden" name="ftw_action" value="'.esc_attr($action).'"><input type="hidden" name="course" value="'.absint($id).'">';
}
function twig_route(){
 if(is_front_page())return 'home';
 if(is_singular('ftw_course'))return 'story';
 if(is_page())return get_post_field('post_name',get_queried_object_id());
 return 'missing';
}
function twig_cover($c){
 return esc_url(get_the_post_thumbnail_url($c['id'],'large')?:twig_asset($c['art'].'.webp'));
}
function twig_meta(){
 $base='Kids reading challenge platform';
 return match(twig_route()){
 'home'=>[$base,'Read illustrated stories, take short quizzes and collect badges in a new reading challenge each week.'],
 'pricing'=>[$base.' pricing','See what is free and what a one-time Fabletwig Plus family pass unlocks.'],
 'compare'=>['Compare kids reading challenge plans','Compare free reading courses, Plus stories, weekly challenges and quiz access for families.'],
 'story'=>[get_the_title(),wp_strip_all_tags(get_post_field('post_content',get_queried_object_id()))],
 default=>[FTW_PAGES[twig_route()]??'Page not found','Explore Fabletwig’s illustrated reading courses and story quests for kids.']
 };
}
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('fabletwig',twig_asset('club.css'),[],filemtime(__DIR__.'/assets/club.css'));
 wp_enqueue_script('fabletwig',twig_asset('club.js'),[],filemtime(__DIR__.'/assets/club.js'),true);
});
add_filter('pre_get_document_title',fn($t)=>defined('FTW_PAGES')?twig_meta()[0].' | Fabletwig':$t);
add_filter('wp_robots',function($rules){
 if(!in_array(twig_route(),['home','library','challenges','story','pricing','compare'])||isset($_GET['topic']))$rules['noindex']=true;
 return $rules;
});
add_action('wp_head',function(){
 if(!defined('FTW_PAGES'))return;
 [$title,$desc]=twig_meta();
 $course=ftw_courses()[get_queried_object_id()]??null;
 echo '<link rel="icon" href="'.twig_asset('fox.svg').'"><meta name="description" content="'.esc_attr($desc).'"><meta property="og:title" content="'.esc_attr($title).' | Fabletwig"><meta property="og:image" content="'.($course?twig_cover($course):twig_asset('forest.webp')).'">';
 if($course)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'Course','name'=>$title,'description'=>$desc,'image'=>twig_cover($course),'provider'=>['@type'=>'Organization','name'=>'Fabletwig','url'=>home_url('/')]],JSON_HEX_TAG).'</script>';
});
function twig_minutes($c){
 return max(2,(int)ceil(str_word_count(implode(' ',array_column($c['lessons'],1)))/48)+count($c['lessons']));
}
function twig_card($c,$s){
 $id=$c['id'];$saved=!empty($s['saved'][$id]);?>
 <article class="storycard" data-genre="<?=esc_attr($c['category'])?>">
 <a href="<?=twig_link($id)?>">
 <div class="cover"><img src="<?=twig_cover($c)?>" alt="">
 <?php if($c['pro']):?><span class="plus"><?=twig_icon('crown',16)?> Plus</span><?php endif;?></div>
 <div class="caption"><h3><?=esc_html($c['title'])?></h3>
 <div class="facts"><span><?=twig_icon('clock',16)?><?=twig_minutes($c)?> min</span><i></i><span><?=esc_html($c['level'])?></span><b><?=twig_icon('star',17)?><?=ftw_pass($c,$s)?'Read':'+40'?></b></div></div>
 </a>
 <form method="post" class="favorite"><?php twig_form('save',$id);?>
 <button aria-pressed="<?=$saved?'true':'false'?>" aria-label="Favorite <?=esc_attr($c['title'])?>"><?=twig_icon('heart',20)?></button></form>
 </article><?php
}
function twig_grid($list,$s){
 echo '<div class="grid">';
 foreach($list as $item)twig_card($item,$s);
 echo '</div>';
 if(!$list)echo '<p class="box">No stories here yet. <a class="link" href="'.twig_link('library').'">Browse the library</a></p>';
}
function twig_read_link($c,$s){
 if(!$c)return twig_link('library');
 $id=$c['id'];
 if($c['pro']&&!ftw_pro())return twig_link('pricing');
 $step=ftw_next($c,$s);
 if(ftw_progress($c,$s)===100){
  $week=array_filter($s['pages'][$id]??[],fn($w)=>$w===wp_date('o-W'));
  $step=array_values(array_diff(array_keys($c['lessons']),array_keys($week)))[0]??0;
 }
 return twig_link('read',['course'=>$id,'step'=>$step]);
}
function twig_logo(){
 echo '<a class="brand" href="'.twig_link().'"><img src="'.twig_asset('fox.svg').'" alt=""><span>Fable<em>twig</em></span></a>';
}
function twig_meter($n,$total){
 $pct=min(100,$n*100/$total);
 echo '<div class="meter" role="progressbar" aria-label="Stories read" aria-valuemax="'.$total.'" aria-valuenow="'.min($n,$total).'"><div><i style="width:'.$pct.'%"></i></div>'.twig_icon('star',32).'</div>';
}
