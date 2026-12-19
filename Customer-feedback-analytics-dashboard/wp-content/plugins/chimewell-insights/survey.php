<?php
defined('ABSPATH') || exit;
/* The public survey at /s/<20-character code>/. Customers need no account. A score can be pre-filled with ?score=N,
 * which is how the 0-10 buttons in an email signature or receipt link work. */

function cw_survey_by_token($token=''){
    static $cache=[];
    $token=$token?:(string)get_query_var('cw_survey');
    if(!preg_match('/^[A-Za-z0-9]{20}$/',$token))return null;
    if(array_key_exists($token,$cache))return $cache[$token];
    $p=get_posts(['post_type'=>'cw_survey','post_status'=>'private','numberposts'=>1,'meta_key'=>'_cw_token','meta_value'=>$token]);
    return $cache[$token]=($p && hash_equals((string)cw_meta($p[0],'token'),$token))?$p[0]:null;
}
// Why a survey can't take a response right now, or ''.
function cw_survey_closed($survey){
    $org=(int)cw_meta($survey,'org');
    if(!$org || get_post_type($org)!=='cw_org')return 'This survey is no longer available.';
    if(!cw_meta($survey,'active'))return 'This survey is paused right now. Thank you for wanting to share your thoughts.';
    if(!cw_room_for($org))return 'This survey has reached its limit for the month. Please try again soon.';
    return '';
}
function cw_survey_ip_key($survey){
    $ip=(string)($_SERVER['REMOTE_ADDR']??'');
    return 'cw_sv_'.substr(hash_hmac('sha256',$ip.'|'.$survey->ID,wp_salt('nonce')),0,24);
}
function cw_do_survey_submit(){
    $survey=cw_survey_by_token();
    if(!$survey)return cw_fail('survey_submit','This survey link is not valid.');
    if(cw_post('website')!=='')return cw_fail('survey_submit','Your response could not be saved.');
    if($why=cw_survey_closed($survey))return cw_fail('survey_submit',$why);
    // At most 12 responses an hour from one address to one survey, so a script can't flood the dashboard.
    $key=cw_survey_ip_key($survey);
    $n=(int)get_transient($key);
    if($n>=12)return cw_fail('survey_submit','We\'ve had a lot of responses from this connection. Please try again in an hour.');
    $kind=(string)cw_meta($survey,'kind');
    $score=cw_post('score');
    $max=$kind==='nps'?10:5;$min=$kind==='nps'?0:1;
    if($score==='' || !ctype_digit($score) || (int)$score<$min || (int)$score>$max)return cw_fail('survey_submit','Pick a score first.');
    $email='';
    if(cw_meta($survey,'ask_email') && cw_post('cust_email')!==''){
        $email=sanitize_email(cw_post('cust_email'));
        if(!is_email($email))return cw_fail('survey_submit','That email doesn\'t look right. Leave it empty if you prefer.');
    }
    $org=(int)cw_meta($survey,'org');
    $id=cw_add_feedback($org,['kind'=>$kind,'score'=>(int)$score,'comment'=>mb_substr(cw_post_text('comment'),0,3000),'survey'=>$survey->ID,'channel'=>'survey',
        'location'=>(string)cw_meta($survey,'location'),'cust_name'=>mb_substr(cw_post('cust_name'),0,120),'cust_email'=>$email]);
    if(!$id)return cw_fail('survey_submit','Your response could not be saved. Please try again.');
    set_transient($key,$n+1,HOUR_IN_SECONDS);
    cw_set($survey,'responses',(int)cw_meta($survey,'responses')+1);
    wp_safe_redirect(add_query_arg('thanks',cw_segment(cw_row($id,$org))?:'1',cw_survey_url($survey)));
    exit;
}
