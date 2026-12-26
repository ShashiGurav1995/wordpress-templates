<?php
defined('ABSPATH')||exit;
add_action('add_meta_boxes_ftw_course',function(){
 add_meta_box('ftw_editor','Story course builder',function($post){
  wp_nonce_field('ftw_edit','ftw_nonce');
  $d=get_post_meta($post->ID,'_ftw',true)?:[];
  echo '<p>Use the main editor for a short story teaser and set a featured image to override the built-in illustration. Add at least one lesson and one question. Leave a row blank to remove it.</p>';
  echo '<label>Category <input name="category_ftw" value="'.esc_attr($d['category']??'Adventure').'"></label> ';
  foreach(['art'=>['dragon','star','bear','whale','bunny','jungle','cat','lab','forest'],'level'=>['Easy','Medium','Challenging']] as $name=>$opts){
   echo '<label>'.ucfirst($name).' <select name="ftw_'.$name.'">';
   foreach($opts as $opt)echo '<option '.selected($d[$name]??'',$opt,false).'>'.$opt.'</option>';
   echo '</select></label> ';
  }
  echo '<label><input type="checkbox" name="ftw_pro" '.checked(!empty($d['pro']),true,false).'>Plus only</label>';
  foreach(['lessons'=>['Chapter title','Story text','Reading prompt'],'quiz'=>['Question','Answer 1','Answer 2','Answer 3','Correct answer (1, 2 or 3)','Explanation']] as $key=>$fields){
   echo '<h2>'.ucfirst($key).'</h2><div>';
   foreach(array_merge($d[$key]??[],[[]]) as $row){
    echo '<fieldset style="padding:12px;background:#f0f4fc;margin-bottom:10px">';
    foreach($fields as $k=>$label){
     echo '<label style="display:block;margin:5px 0">'.$label;
     $attrs=' class="widefat" name="ftw_'.$key.'['.$k.'][]"';
     if(in_array($label,['Explanation','Story text']))echo '<textarea rows="3"'.$attrs.'>'.esc_textarea($row[$k]??'').'</textarea>';
     else echo '<input '.$attrs.($k===4?' type="number" min="1" max="3"':'').' value="'.esc_attr($row[$k]??'').'">';
     echo '</label>';
    }
    echo '</fieldset>';
   }
   echo '</div><button type="button" class="button ftw_add">Add another row</button>';
  }
  ?><script>
  document.querySelectorAll('.ftw_add').forEach(btn=>btn.onclick=()=>{
   const list=btn.previousElementSibling, row=list.lastElementChild.cloneNode(true);
   row.querySelectorAll('textarea,input').forEach(el=>el.value='');list.append(row);row.querySelector('input').focus();
  });</script><?php
 },'ftw_course');
});
add_action('save_post_ftw_course',function($id){
 if(!isset($_POST['ftw_nonce'])||!wp_verify_nonce($_POST['ftw_nonce'],'ftw_edit')||!current_user_can('edit_post',$id)||wp_is_post_revision($id))return;
 $d=['art'=>ftw_field('ftw_art'),'level'=>ftw_field('ftw_level'),'category'=>ftw_field('category_ftw'),'pro'=>isset($_POST['ftw_pro'])];
 foreach(['lessons'=>3,'quiz'=>6] as $key=>$size){
  $d[$key]=[];
  $cols=wp_unslash($_POST['ftw_'.$key]??[]);
  foreach($cols[0]??[] as $i=>$title){
   $row=[];
   for($n=0;$n<$size;$n++)$row[]=sanitize_textarea_field($cols[$n][$i]??'');
   if(in_array('',$row,true))continue;
   if($key==='quiz')$row[4]=min(3,max(1,(int)$row[4]));
   $d[$key][]=$row;
  }
 }
 update_post_meta($id,'_ftw',wp_slash($d));
});
add_action('admin_menu',function(){
 add_submenu_page('edit.php?post_type=ftw_course','Learner progress','Learner progress','edit_posts','ftw_report',function(){
  echo '<div class="wrap"><h1>Learner progress</h1><table class="widefat striped"><thead><tr><th>Learner</th><th>Course</th><th>Lessons</th><th>Best score</th><th>Story badge</th></tr></thead><tbody>';
  foreach(get_users(['meta_key'=>'_ftw_state']) as $user){
   $s=get_user_meta($user->ID,'_ftw_state',true);
   foreach(ftw_courses() as $id=>$c){
    if(!current_user_can('edit_post',$id)||(!isset($s['done'][$id])&&!isset($s['best'][$id]))) continue;
    echo '<tr><td>'.esc_html($user->display_name).'</td><td>'.esc_html($c['title']).'</td><td>'.ftw_progress($c,$s).'%</td><td>'.(isset($s['best'][$id])?(int)$s['best'][$id].'%':'Pending').'</td><td>'.(ftw_pass($c,$s)?'Earned':'Pending').'</td></tr>';
   }
  }
  echo '</tbody></table></div>';
 });
});
