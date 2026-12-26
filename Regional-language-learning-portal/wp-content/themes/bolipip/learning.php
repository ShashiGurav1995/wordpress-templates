<?php
defined('ABSPATH') || exit;

function pip_courses(){
    static $catalog=null;
    if($catalog!==null)return $catalog;
    $catalog=[];
    $posts=get_posts(['post_type'=>'pip_course','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
    foreach($posts as $post){
        $c=json_decode($post->post_content,true);
        if(!isset($c['lessons']))continue;
        $catalog[$post->post_name]=$c+['id'=>$post->ID,'slug'=>$post->post_name,'author'=>(int)$post->post_author];
    }
    return $catalog;
}
function pip_current(){
    return pip_courses()[sanitize_title(wp_unslash($_GET['language']??''))]??null;
}
function pip_unit(){return max(0,absint($_GET['unit']??1)-1);}
function pip_audio($c,$word){
    $file='audio/'.$c['lang'].'-'.substr(md5($word['term']),0,12).'.mp3';
    return is_file(__DIR__.'/assets/'.$file)?pip_asset($file):'';
}
function pip_speaker($c,$word){
    echo '<button type="button" class="speaker" data-speech="'.esc_attr($word['term']).'" data-lang="'.esc_attr($c['lang']).'" data-audio="'.esc_url(pip_audio($c,$word)).'" aria-label="Hear '.esc_attr($word['sound']).'">';
    pip_icon('volume-2');echo '</button>';
}
function pip_access($c,$unit){
    return !$c['lessons'][$unit]['plus'] || pip_plus() || current_user_can('manage_options') || (pip_can_teach() && $c['author']===get_current_user_id());
}
function pip_key($c,$i){
    return 'pip_score_'.$c['id'].'_'.substr(md5(wp_json_encode($c['lessons'][$i]['words'])),0,16);
}
function pip_score($c,$i){
    if(!is_user_logged_in())return -1;
    $score=get_user_meta(get_current_user_id(),pip_key($c,$i),true);
    return $score===''?-1:(int)$score;
}
function pip_stats($c){
    $done=0;$points=0;$started=false;$next=null;
    foreach($c['lessons'] as $i=>$lesson){
        $score=pip_score($c,$i);
        if($score>=0)$started=true;
        if($score>=2)$done++;
        elseif($next===null)$next=$i;
        $points+=max(0,$score);
    }
    return compact('done','points','started','next');
}
function pip_err($message,$code=400){wp_send_json_error($message,$code);}
function pip_field($name){
    return is_string($_POST[$name]??null)?sanitize_text_field(wp_unslash($_POST[$name])):'';
}
function pip_auth($op){
    if(is_user_logged_in())pip_err('You are already logged in.');
    $key='pip_rate_'.md5($_SERVER['REMOTE_ADDR']??'');
    $attempts=(int)get_transient($key);
    if($attempts>=15)pip_err('Wait a minute before trying again.',429);
    set_transient($key,$attempts+1,60);
    $email=pip_field('email');
    $password=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if($op==='login'){
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user))pip_err('Check your email address and password.');
    }else{
        $name=mb_substr(pip_field('name'),0,80);
        if(!$name||!is_email($email)||strlen($password)<10||strlen($password)>256)pip_err('Enter your name, email and a password of at least 10 characters.');
        $id=wp_insert_user(['user_login'=>'pip_'.wp_generate_password(18,false),'display_name'=>$name,'user_pass'=>$password,'user_email'=>$email,'role'=>'subscriber']);
        if(is_wp_error($id))pip_err('Could not create this account. If you already registered, please log in.');
        wp_set_auth_cookie($id,true);
    }
    wp_send_json_success();
}
function pip_grade(){
    $c=pip_courses()[pip_field('language')]??null;
    $i=absint(pip_field('unit'))-1;
    if(!$c||!isset($c['lessons'][$i])||!pip_access($c,$i))pip_err('This lesson is unavailable.',403);
    $words=$c['lessons'][$i]['words'];
    $results=[];$score=0;
    foreach($words as $n=>$word){
        $answer=pip_field('answer_'.$n);
        if(!in_array($answer,array_column($words,'meaning'),true))pip_err('Answer all three questions.');
        $right=$word['meaning']===$answer;
        if($right)$score++;
        $results[]=['right'=>$right,'meaning'=>$word['meaning']];
    }
    if(is_user_logged_in()&&$score>pip_score($c,$i)){
        update_user_meta(get_current_user_id(),pip_key($c,$i),$score);
    }
    wp_send_json_success(['score'=>$score,'results'=>$results,'saved'=>is_user_logged_in()]);
}
function pip_manage($op){
    if(!pip_can_teach())pip_err('Instructor access required.',403);
    $id=absint(pip_field('id'));
    $post=$id?get_post($id):null;
    if($id&&(!$post||$post->post_type!=='pip_course'||(!current_user_can('manage_options')&&(int)$post->post_author!==get_current_user_id())))
        pip_err('You cannot edit this course.',403);
    if($op==='remove'){
        if(!$post||!wp_trash_post($id))pip_err('Cannot remove this course.');
        wp_send_json_success();
    }
    $data=json_decode(wp_unslash($_POST['data']??''),true);
    if(!is_array($data)||empty($data['lessons'])||count($data['lessons'])>30)pip_err('Add between 1 and 30 lessons.');
    $clean=static function($val,$max=90){
        $val=is_string($val)?mb_substr(sanitize_text_field($val),0,$max):'';
        if($val==='')pip_err('Please complete all fields.');
        return $val;
    };
    $c=[];
    foreach(['name','native','lang','region','desc'] as $k)$c[$k]=$clean($data[$k]??'',$k==='desc'?400:80);
    if(!preg_match('/^[a-z]{2,3}$/',$c['lang']))pip_err('Use a two or three letter language code.');
    $c['art']=min(7,absint($data['art']??0));
    foreach($data['lessons'] as $lesson){
        if(count($lesson['words']??[])!==3)pip_err('Add three words to each lesson.');
        $words=[];
        foreach($lesson['words'] as $item){
            $words[]=['term'=>$clean($item['term']??''),'sound'=>$clean($item['sound']??''),'meaning'=>$clean($item['meaning']??'')];
        }
        if(count(array_unique(array_column($words,'term')))!==3 || count(array_unique(array_column($words,'meaning')))!==3)
            pip_err('The three words and their meanings must be distinct.');
        $c['lessons'][]=['title'=>$clean($lesson['title']??''),'tip'=>$clean($lesson['tip']??'',400),'plus'=>!empty($lesson['plus']),'words'=>$words];
    }
    if($c['lessons'][0]['plus'])pip_err('Keep the first lesson free for new learners.');
    $args=['post_title'=>$c['name'],'post_type'=>'pip_course','post_status'=>'publish','post_content'=>wp_json_encode($c)];
    if($post){$args['ID']=$id;$args['post_author']=$post->post_author;}
    else $args['post_name']=sanitize_title($c['name']);
    $saved=wp_insert_post(wp_slash($args),true);
    if(is_wp_error($saved))pip_err('Could not save the course.');
    wp_send_json_success(['url'=>pip_url('course',['language'=>get_post_field('post_name',$saved)])]);
}
function pip_api(){
    if(!check_ajax_referer('bolipip','nonce',false))pip_err('Session expired. Reload and try again.',403);
    $op=pip_field('op');
    if(in_array($op,['login','signup'],true))pip_auth($op);
    if($op==='grade')pip_grade();
    if(!is_user_logged_in())pip_err('Please log in first.',401);
    if(in_array($op,['save','remove'],true))pip_manage($op);
    if(in_array($op,['buy','preview','stop-preview','check'],true))pip_payment($op);
    pip_err('Unknown request.');
}
add_action('wp_ajax_nopriv_bolipip','pip_api');
add_action('wp_ajax_bolipip','pip_api');
