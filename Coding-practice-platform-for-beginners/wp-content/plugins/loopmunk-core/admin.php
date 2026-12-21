<?php
defined('ABSPATH') || exit;
function lm_fields($kind){
    return $kind==='lm_course'?[
        'intro'=>'Short course description','topic'=>'Topic (e.g. Web development)','art'=>'Course artwork','plus'=>'Require Plus membership'
    ]:[
        'intro'=>'Explanation','task'=>'Question or coding task','code'=>'Code sample (use ___ for a blank)','options'=>'Quiz choices, one per line. Leave empty for a typed answer.',
        'answer'=>'Accepted answers, separated by | (case sensitive)','hint'=>'Hint after an incorrect answer','result'=>'Explanation after a correct answer','minutes'=>'Estimated minutes'
    ];
}
add_action('add_meta_boxes',function(){
    foreach(['lm_course','lm_lesson'] as $type)add_meta_box('lm_edit','Learning content','lm_editor',$type,'normal','high');
});
function lm_editor($post){
    wp_nonce_field('lm_edit','lm_token');
    if($post->post_type==='lm_lesson'){
        echo '<p><label>Course <select name="lm_parent" required><option value="">Choose a course</option>';
        foreach(lm_courses() as $c)if(current_user_can('edit_post',$c->ID))printf('<option value="%d" %s>%s</option>',$c->ID,selected($post->post_parent,$c->ID,false),esc_html($c->post_title));
        echo '</select></label></p>';
    }
    echo '<p><label>Display order <input type="number" name="lm_order" value="'.intval($post->menu_order).'"></label></p>';
    foreach(lm_fields($post->post_type) as $name=>$label){
        $value=lm_field($post->ID,$name);
        echo '<p><label><strong>'.esc_html($label).'</strong><br>';
        if($name==='art'){
            echo '<select name="art">';
            foreach(['python','javascript','html5','sql','css3','code'] as $art)echo '<option '.selected($value,$art,false).'>'.$art.'</option>';
            echo '</select>';
        }elseif($name==='plus')echo '<input type="checkbox" name="plus" value="1" '.checked($value,'1',false).'>';
        elseif(in_array($name,['intro','options','code','result']))echo '<textarea class="widefat" rows="4" name="'.$name.'">'.esc_textarea($value).'</textarea>';
        else echo '<input class="widefat" name="'.$name.'" value="'.esc_attr($value).'">';
        echo '</label></p>';
    }
}
function lm_editing($kind){
    return in_array($kind,['lm_course','lm_lesson'],true)&&wp_verify_nonce(lm_post('lm_token'),'lm_edit')&&current_user_can('edit_post',absint(lm_post('post_ID')));
}
add_filter('wp_insert_post_data',function($data){
    if(!lm_editing($data['post_type']))return $data;
    $data['menu_order']=(int)lm_post('lm_order');
    if($data['post_type']==='lm_lesson'){
        $parent=absint(lm_post('lm_parent'));
        if(!lm_valid_course($parent)||!current_user_can('edit_post',$parent))wp_die('Choose a published course you can edit.');
        $data['post_parent']=$parent;
    }
    return $data;
});
add_action('save_post',function($id,$post){
    if(!lm_editing($post->post_type)||$id!==absint(lm_post('post_ID')))return;
    foreach(lm_fields($post->post_type) as $name=>$label){
        $input=lm_post($name);
        // Code and answers may contain literal HTML. Only render them as escaped text.
        $value=in_array($name,['code','answer','options'])?wp_check_invalid_utf8($input):sanitize_textarea_field($input);
        update_post_meta($id,'_lm_'.$name,wp_slash($value));
    }
},10,2);
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=lm_course','Progress','Learner progress','edit_lm_courses','lm-report',function(){
        echo '<div class="wrap"><h1>Learner progress</h1><p>Lessons and quizzes completed by registered learners in your courses.</p><table class="widefat striped"><thead><tr><th>Learner</th><th>Course</th><th>Completed</th><th>Quizzes passed</th></tr></thead><tbody>';
        $found=false;
        foreach(lm_courses() as $course){
            if(!current_user_can('edit_post',$course->ID))continue;
            $lessons=wp_list_pluck(lm_lessons($course->ID),'ID');
            foreach(get_users(['meta_key'=>'_lm_done']) as $user){
                $ids=array_intersect($lessons,lm_records('done',$user->ID));
                if(!$ids)continue;
                $found=true;
                printf('<tr><td>%s</td><td>%s</td><td>%d / %d</td><td>%d</td></tr>',esc_html($user->display_name),esc_html($course->post_title),count($ids),count($lessons),count(array_filter($ids,fn($id)=>lm_field($id,'options'))));
            }
        }
        if(!$found)echo '<tr><td colspan="4">No completed lessons yet.</td></tr>';
        echo '</tbody></table></div>';
    });
});
