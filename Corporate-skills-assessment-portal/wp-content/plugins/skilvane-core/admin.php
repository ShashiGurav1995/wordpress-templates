<?php
defined('ABSPATH')||exit;
add_action('add_meta_boxes_sv_course',function(){
 add_meta_box('sv_editor','Course builder',function($post){
  wp_nonce_field('sv_edit','sv_nonce');
  $d=get_post_meta($post->ID,'_sv',true)?:[];
  echo '<p>Use the main editor for a short course description. Add at least one lesson and one question. Leave a row blank to remove it.</p>';
  echo '<label>Category <input name="category_sv" value="'.esc_attr($d['category']??'Business').'"></label> ';
  foreach(['art'=>['analytics','chat','sheets','tasks','voice','award','ai'],'level'=>['Beginner','Intermediate','Advanced']] as $name=>$opts){
   echo '<label>'.ucfirst($name).' <select name="sv_'.$name.'">';
   foreach($opts as $opt)echo '<option '.selected($d[$name]??'',$opt,false).'>'.$opt.'</option>';
   echo '</select></label> ';
  }
  echo '<label><input type="checkbox" name="sv_pro" '.checked(!empty($d['pro']),true,false).'>Pro only</label>';
  foreach(['lessons'=>['Lesson title','Explanation','Practice task'],'quiz'=>['Question','Answer 1','Answer 2','Answer 3','Correct answer (1, 2 or 3)','Explanation']] as $key=>$fields){
   echo '<h2>'.ucfirst($key).'</h2><div>';
   foreach(array_merge($d[$key]??[],[[]]) as $row){
    echo '<fieldset style="padding:12px;background:#f0f4fc;margin-bottom:10px">';
    foreach($fields as $k=>$label){
     echo '<label style="display:block;margin:5px 0">'.$label;
     $attrs=' class="widefat" name="sv_'.$key.'['.$k.'][]"';
     if($label==='Explanation')echo '<textarea rows="3"'.$attrs.'>'.esc_textarea($row[$k]??'').'</textarea>';
     else echo '<input '.$attrs.($k===4?' type="number" min="1" max="3"':'').' value="'.esc_attr($row[$k]??'').'">';
     echo '</label>';
    }
    echo '</fieldset>';
   }
   echo '</div><button type="button" class="button sv_add">Add another row</button>';
  }
  ?><script>
  document.querySelectorAll('.sv_add').forEach(btn=>btn.onclick=()=>{
   const list=btn.previousElementSibling, row=list.lastElementChild.cloneNode(true);
   row.querySelectorAll('textarea,input').forEach(el=>el.value='');list.append(row);row.querySelector('input').focus();
  });</script><?php
 },'sv_course');
});
add_action('save_post_sv_course',function($id){
 if(!isset($_POST['sv_nonce'])||!wp_verify_nonce($_POST['sv_nonce'],'sv_edit')||!current_user_can('edit_post',$id)||wp_is_post_revision($id))return;
 $d=['art'=>sv_field('sv_art'),'level'=>sv_field('sv_level'),'category'=>sv_field('category_sv'),'pro'=>isset($_POST['sv_pro'])];
 foreach(['lessons'=>3,'quiz'=>6] as $key=>$size){
  $d[$key]=[];
  $cols=wp_unslash($_POST['sv_'.$key]??[]);
  foreach($cols[0]??[] as $i=>$title){
   $row=[];
   for($n=0;$n<$size;$n++)$row[]=sanitize_textarea_field($cols[$n][$i]??'');
   if(in_array('',$row,true))continue;
   if($key==='quiz')$row[4]=min(3,max(1,(int)$row[4]));
   $d[$key][]=$row;
  }
 }
 update_post_meta($id,'_sv',wp_slash($d));
});
add_action('admin_menu',function(){
 add_submenu_page('edit.php?post_type=sv_course','Learner progress','Learner progress','edit_posts','sv_report',function(){
  echo '<div class="wrap"><h1>Learner progress</h1><table class="widefat striped"><thead><tr><th>Learner</th><th>Course</th><th>Lessons</th><th>Best score</th><th>Certificate</th></tr></thead><tbody>';
  foreach(get_users(['meta_key'=>'_sv_state']) as $user){
   $s=get_user_meta($user->ID,'_sv_state',true);
   foreach(sv_courses() as $id=>$c){
    if(!current_user_can('edit_post',$id)||(!isset($s['done'][$id])&&!isset($s['best'][$id]))) continue;
    echo '<tr><td>'.esc_html($user->display_name).'</td><td>'.esc_html($c['title']).'</td><td>'.sv_progress($c,$s).'%</td><td>'.(isset($s['best'][$id])?(int)$s['best'][$id].'%':'Pending').'</td><td>'.(sv_pass($c,$s)?'Earned':'Pending').'</td></tr>';
   }
  }
  echo '</tbody></table></div>';
 });
});
