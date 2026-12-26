<?php
defined('ABSPATH') || exit;
function rl_go($slug,$args=[]){
    wp_safe_redirect(rl_url($slug,$args),303);
    exit;
}
function rl_progress($cid){
    $saved=get_user_meta(get_current_user_id(),'_rl_learn_'.$cid,true);
    return is_array($saved)?array_filter(array_intersect_key($saved,array_flip([1,2,3,4]))):[];
}
function rl_request($key,$default=''){
    $val=$_POST[$key]??$_GET[$key]??$default;
    return is_scalar($val)?sanitize_text_field(wp_unslash($val)):'';
}
function rl_destination(){
    $id=absint(rl_request('course'));
    if(!rl_course($id)) return [];
    return ['course'=>$id,'next'=>rl_request('next')==='practice'?'practice':'book','slot'=>absint(rl_request('slot'))];
}
add_action('template_redirect',function(){
    $op=rl_request('rl_action');
    if(!$op || $_SERVER['REQUEST_METHOD']!=='POST') return;
    check_admin_referer('rl_'.$op);
    $dest=rl_destination();
    if(in_array($op,['login','join'],true) && !is_user_logged_in()){
        $email=sanitize_email(rl_request('email'));
        $pass=isset($_POST['password']) && is_string($_POST['password'])?wp_unslash($_POST['password']):'';
        if($op==='join'){
            $name=rl_request('full_name');
            if(!$name || !is_email($email) || strlen($pass)<10) rl_go('join',$dest+['notice'=>'invalid']);
            $id=wp_insert_user(['user_login'=>'learner_'.wp_generate_password(16,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pass,'role'=>'subscriber']);
            if(is_wp_error($id)) rl_go('join',$dest+['notice'=>'exists']);
        }
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
        if(is_wp_error($user)) rl_go('login',$dest+['notice'=>'failed']);
        rl_go($dest['next']??'studio',$dest);
    }
    if(!is_user_logged_in()) rl_go('login',$dest);
    if($op==='cancel'){
        global $wpdb;
        $table=rl_table();
        $deleted=$wpdb->query($wpdb->prepare("DELETE FROM $table WHERE id=%d AND learner=%d AND state='reserved' AND starts>%d",absint(rl_request('session')),get_current_user_id(),time()));
        rl_go('studio',['notice'=>$deleted?'cancelled':'closed']);
    }
    if(!$dest) rl_go('courses');
    $cid=$dest['course'];
    if($op==='book'){
        if(rl_reserve($cid,$dest['slot'],absint(rl_request('rate')))) rl_go('studio',['notice'=>'booked']);
        rl_go('book',['course'=>$cid,'notice'=>'taken']);
    }
    if($op==='complete'){
        $step=max(1,min(4,absint(rl_request('step'))));
        $d=rl_data($cid);
        $progress=rl_progress($cid);
        $args=['course'=>$cid];
        if($step===4 && (!$d['answer'] || rl_request('choice')!==$d['answer'])) rl_go('practice',$args+['step'=>4,'notice'=>'incorrect']);
        $progress[$step]=true;
        update_user_meta(get_current_user_id(),'_rl_learn_'.$cid,$progress);
        if(count($progress)===4) rl_go('studio',['notice'=>'finished']);
        for($n=1;$n<=4;$n++) if(empty($progress[$n])) rl_go('practice',$args+['step'=>$n,'notice'=>'saved']);
    }
});
