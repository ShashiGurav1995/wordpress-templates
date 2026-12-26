<?php
defined('ABSPATH')||exit;
add_action('after_setup_theme',function(){
 add_theme_support('title-tag');
 add_theme_support('html5',['script','style']);
});
add_filter('show_admin_bar','__return_false');
function sv_asset($name){return esc_url(get_template_directory_uri().'/assets/'.$name);}
function sv_link($page='',$args=[]){return esc_url(sv_url($page,$args));}
function sv_icon($key,$size=20){
 static $icons;
 $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
 return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">'.preg_replace('/^.*?<svg[^>]+>/s','',$icons[$key]??'').'</svg>';
}
function sv_form($action,$course=0){
 wp_nonce_field('sv_action');
 echo '<input type="hidden" name="sv_action" value="'.esc_attr($action).'"><input type="hidden" name="course" value="'.(int)$course.'">';
}
function sv_route(){
 if(is_front_page())return 'dashboard';
 if(is_singular('sv_course'))return 'course';
 if(is_page())return get_post_field('post_name',get_queried_object_id());
 return 'missing';
}
add_action('wp_enqueue_scripts',function(){
 foreach(['site.css','site.js'] as $file){
  $fn=str_ends_with($file,'css')?'wp_enqueue_style':'wp_enqueue_script';
  $fn('skilvane',sv_asset($file),[],filemtime(__DIR__.'/assets/'.$file));
 }
});
function sv_meta(){
 $base='Corporate skills assessment portal';
 return match(sv_route()){
  'dashboard'=>[$base,'Practice workplace skills with short lessons, take assessments and track your progress on Skilvane.'],
  'pricing'=>[$base.' pricing','Explore free workplace training and a one-time Pro pass with advanced lessons and assessments.'],
  'compare'=>['Compare corporate skills assessment plans','Compare free and Pro courses, assessment access, progress reports and certificates.'],
  'booking'=>['Book a corporate skills assessment demo','Request a guided tour of Skilvane for your training team.'],
  'course'=>[get_the_title(),wp_strip_all_tags(get_post_field('post_content',get_queried_object_id()))],
  default=>[SV_PAGES[sv_route()]??'Page not found','Explore Skilvane courses and skill assessments for corporate teams and independent learners.']
 };
}
add_filter('pre_get_document_title',fn($title)=>defined('SV_PAGES')?sv_meta()[0].' | Skilvane':$title);
add_action('wp_head',function(){
 if(!defined('SV_PAGES'))return;
 [$title,$desc]=sv_meta();
 echo '<link rel="icon" href="'.sv_asset('mark.svg').'"><meta name="description" content="'.esc_attr($desc).'"><meta property="og:title" content="'.esc_attr($title).' | Skilvane"><meta property="og:image" content="'.sv_asset('analytics.webp').'">';
 if(sv_route()==='course')echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'Course','name'=>$title,'description'=>$desc,'provider'=>['@type'=>'Organization','name'=>'Skilvane','url'=>home_url('/')]],JSON_HEX_TAG).'</script>';
});
add_filter('wp_robots',function($rules){
 if(!in_array(sv_route(),['dashboard','catalog','assessments','pricing','compare','booking','course','help'])||isset($_GET['find']))$rules['noindex']=true;
 return $rules;
});
function sv_bar($pct){
 echo '<div class="bar" role="progressbar" aria-label="Lesson progress" aria-valuenow="'.$pct.'" aria-valuemin="0" aria-valuemax="100"><i style="width:'.$pct.'%"></i></div>';
}
function sv_card($c,$s,$progress=false){
 $id=$c['id'];$saved=!empty($s['saved'][$id]);$n=count($c['lessons']);?>
 <article class="card panel">
 <a href="<?=sv_link($id)?>">
 <div class="cover <?=esc_attr($c['art'])?>"><img src="<?=sv_asset($c['art'].'.webp')?>" alt="">
 <?php if($c['pro']):?><b class="pro">Pro</b><?php endif;?></div>
 <div class="cardbody"><small class="category <?=esc_attr($c['art'])?>"><?=esc_html($c['category'])?></small>
 <h3><?=esc_html($c['title'])?></h3>
 <div class="meta"><span><?=sv_icon('book-open',16)?><?=$n?> lessons</span><span><?=sv_icon('chart-no-axes-column',17)?><?=esc_html($c['level'])?></span></div>
 <?php if($progress):?><p><?=sv_progress($c,$s)?>% complete</p><?php sv_bar(sv_progress($c,$s));endif;?>
 </div></a>
 <form method="post" class="save"><?php sv_form('save',$id);?>
 <button aria-pressed="<?=$saved?'true':'false'?>" aria-label="Save <?=esc_attr($c['title'])?>"><?=sv_icon('bookmark',18)?></button></form>
 </article><?php
}
function sv_cards($list,$s,$progress=false){
 if(!$list){?><section class="panel pad"><h3>No courses here yet</h3><p>Explore the catalog to find a course.</p><a class="link" href="<?=sv_link('catalog')?>">Browse all courses →</a></section><?php return;}
 echo '<div class="cards">';
 foreach($list as $c)sv_card($c,$s,$progress);
 echo '</div>';
}
function sv_rows($list,$s,$quiz=false){
 echo '<div class="panel rows">';
 foreach($list as $id=>$c){
 $locked=$c['pro']&&!sv_pro();$score=isset($s['best'][$id]);?>
 <a class="row" href="<?=$locked?sv_link('pricing'):($quiz?sv_link($score?'results':'quiz',['course'=>$id]):sv_link($id))?>">
 <div class="mini <?=esc_attr($c['art'])?>"><img src="<?=sv_asset($c['art'].'.webp')?>" alt=""></div>
 <div class="grow"><strong><?=esc_html($c['title'])?></strong><div class="muted"><?=$quiz?count($c['quiz']).' questions':sv_progress($c,$s).'% complete'?> · <?=$score?'Best score '.(int)$s['best'][$id].'%':'Assessment pending'?></div>
 <?php if(!$quiz)sv_bar(sv_progress($c,$s));?></div>
 <span class="link"><?=$locked?'Unlock Pro':($quiz?($score?'Results':'Start quiz'):'Open')?> <?=sv_icon('chevron-right',17)?></span></a>
 <?php }echo '</div>';
}
add_filter('body_class',fn($classes)=>array_merge($classes,['sv-'.sv_route()]));
