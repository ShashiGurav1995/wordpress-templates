<?php
/**
 * Plugin Name: Chalkmoth Market
 * Description: Teacher-made worksheet units, interactive worksheets, learner progress, reviews, session booking, a teacher studio, moderation and payments for Chalkmoth.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * Requires at least: 6.5
 * License: GPLv2 or later
 */
defined('ABSPATH') || exit;

const CM_PAGES = [
    'worksheets' => 'Worksheets',
    'teachers'   => 'Teachers',
    'pricing'    => 'Pricing',
    'compare'    => 'Compare',
    'reviews'    => 'Reviews',
    'teach'      => 'Sell your worksheets',
    'desk'       => 'My desk',
    'studio'     => 'Teacher studio',
    'login'      => 'Log in',
    'signup'     => 'Create an account',
    'checkout'   => 'Checkout',
];
const CM_SHARE = 0.8;          // Teacher share of each unit or session sale.
const CM_PASS_PRICE = 7900;    // Classroom Pass, one payment for 365 days, in US cents.
const CM_PASS_DAYS = 365;
const CM_SESSION_MINUTES = 30;
const CM_HOLD_MINUTES = 20;    // How long an unpaid booking keeps its time.
const CM_PASS_MARK = 0.7;      // Share of auto-checked answers needed to complete a worksheet.

require_once __DIR__.'/billing.php';
require_once __DIR__.'/actions.php';
require_once __DIR__.'/admin.php';

/* ---------- Content types ---------- */
function cm_register(){
    register_post_type('cm_unit',[
        'labels'=>['name'=>'Units','singular_name'=>'Unit','add_new_item'=>'New unit','edit_item'=>'Edit unit','menu_name'=>'Chalkmoth units'],
        'public'=>true,'show_in_rest'=>false,'menu_icon'=>'dashicons-media-document','menu_position'=>21,
        'rewrite'=>['slug'=>'units','with_front'=>false],'supports'=>['title','editor','author','excerpt'],
        'capability_type'=>['cm_unit','cm_units'],'map_meta_cap'=>true,'delete_with_user'=>true,
    ]);
    register_post_type('cm_sheet',[
        'labels'=>['name'=>'Worksheets','singular_name'=>'Worksheet','add_new_item'=>'New worksheet','edit_item'=>'Edit worksheet'],
        'public'=>true,'show_in_rest'=>false,'show_in_menu'=>'edit.php?post_type=cm_unit','exclude_from_search'=>true,
        'rewrite'=>['slug'=>'worksheet','with_front'=>false],'supports'=>['title','editor','author','page-attributes'],
        'capability_type'=>['cm_sheet','cm_sheets'],'map_meta_cap'=>true,'delete_with_user'=>true,
    ]);
    foreach(['cm_review'=>'Reviews','cm_booking'=>'Bookings','cm_submission'=>'Submissions'] as $type=>$label){
        register_post_type($type,['labels'=>['name'=>$label],'public'=>false,'show_ui'=>false,'rewrite'=>false,'query_var'=>false,
            'supports'=>['title','editor','author'],'capability_type'=>['cm_record','cm_records'],'map_meta_cap'=>true,'delete_with_user'=>true]);
    }
    $caps=['manage_terms'=>'manage_categories','edit_terms'=>'manage_categories','delete_terms'=>'manage_categories','assign_terms'=>'edit_cm_units'];
    register_taxonomy('cm_subject','cm_unit',['labels'=>['name'=>'Subjects','singular_name'=>'Subject'],'public'=>true,'hierarchical'=>true,
        'show_admin_column'=>true,'rewrite'=>['slug'=>'subject','with_front'=>false],'capabilities'=>$caps,'show_in_rest'=>false]);
    register_taxonomy('cm_grade','cm_unit',['labels'=>['name'=>'Grade bands','singular_name'=>'Grade band'],'public'=>true,'hierarchical'=>true,
        'show_admin_column'=>true,'rewrite'=>['slug'=>'grade','with_front'=>false],'capabilities'=>$caps,'show_in_rest'=>false]);
    add_rewrite_rule('^teacher/([^/]+)/?$','index.php?cm_teacher=$matches[1]','top');
}
add_action('init','cm_register');
add_filter('query_vars',fn($v)=>array_merge($v,['cm_teacher']));

register_activation_hook(__FILE__,function(){
    cm_register();
    $types=['cm_units','cm_sheets'];
    $own=['edit','delete','edit_published','delete_published','read_private'];
    $all=array_merge($own,['publish','edit_others','delete_others','edit_private','delete_private']);
    add_role('cm_teacher','Teacher',['read'=>true]);
    add_role('cm_moderator','Moderator',['read'=>true,'cm_moderate'=>true,'manage_categories'=>true]);
    foreach(['administrator'=>$all,'cm_moderator'=>$all,'cm_teacher'=>$own] as $role=>$actions){
        $r=get_role($role);
        foreach($types as $t)foreach($actions as $a)$r->add_cap($a.'_'.$t);
        if($role!=='cm_teacher'){$r->add_cap('cm_moderate');foreach(['edit','edit_others','delete','delete_others','publish','read_private'] as $a)$r->add_cap($a.'_cm_records');}
    }
    foreach(CM_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','comment_status'=>'closed']);
    }
    if(!get_option('cm_seeded')){
        require __DIR__.'/sample.php';
        update_option('cm_seeded',1,false);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

/* Keep a unit's worksheets, reviews and records with it. */
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='cm_unit'){
        foreach(get_posts(['post_type'=>['cm_sheet','cm_review'],'post_parent'=>$id,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
    }elseif($type==='cm_sheet'){
        foreach(get_posts(['post_type'=>'cm_submission','post_parent'=>$id,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
    }elseif($type==='cm_booking'){
        cm_release_slot($id);
    }elseif($type==='cm_review'){
        $unit=wp_get_post_parent_id($id);
        $author=(int)get_post_field('post_author',$id);
        delete_option('cm_rev_'.$unit.'_'.$author);
        add_action('deleted_post',fn($d)=>$d===$id&&cm_update_rating($unit));
    }
});
add_action('transition_post_status',function($new,$old,$post){
    if($post->post_type==='cm_review'&&$new!==$old)cm_update_rating($post->post_parent);
},10,3);

/* ---------- Small helpers ---------- */
function cm_url($slug=''){return home_url('/'.trim($slug,'/').($slug?'/':''));}
function cm_meta($id,$key){return (string)get_post_meta($id,'_cm_'.$key,true);}
function cm_post($name){return isset($_POST[$name])&&is_string($_POST[$name])?trim(wp_unslash($_POST[$name])):'';}
function cm_get($name){return isset($_GET[$name])&&is_string($_GET[$name])?sanitize_text_field(wp_unslash($_GET[$name])):'';}
function cm_money($cents){return $cents?'$'.number_format($cents/100,$cents%100?2:0):'Free';}
function cm_name($uid){$u=$uid?get_userdata((int)$uid):null;return $u?$u->display_name:'Former member';}
function cm_initials($uid){
    $parts=preg_split('/\s+/',trim(cm_name($uid)));
    return strtoupper(mb_substr($parts[0],0,1).(count($parts)>1?mb_substr(end($parts),0,1):''));
}
function cm_umeta($uid,$key,$default=[]){$v=get_user_meta((int)$uid,'_cm_'.$key,true);return $v===''?$default:$v;}
function cm_is_teacher($uid=0){$u=get_userdata($uid?:get_current_user_id());return $u&&in_array('cm_teacher',(array)$u->roles,true);}
function cm_teacher_url($uid){$u=get_userdata((int)$uid);return $u?home_url('/teacher/'.$u->user_nicename.'/'):cm_url('teachers');}
function cm_can_moderate(){return current_user_can('cm_moderate');}

/* Option rows used as claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function cm_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    wp_cache_delete('alloptions','options');
    return $won;
}

/* ---------- Units and worksheets ---------- */
function cm_units($args=[]){
    return get_posts($args+['post_type'=>'cm_unit','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC']);
}
function cm_sheets($unit,$status='publish'){
    static $cache=[];
    return $cache[$unit.'|'.implode(',',(array)$status)] ??=get_posts(['post_type'=>'cm_sheet','post_parent'=>(int)$unit,'post_status'=>$status,'numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC']);
}
function cm_price($unit){return max(0,(int)cm_meta($unit,'price'));}
function cm_term($unit,$tax){$t=get_the_terms($unit,$tax);return $t&&!is_wp_error($t)?$t[0]:null;}
function cm_live_unit($unit){return get_post_type($unit)==='cm_unit'&&get_post_status($unit)==='publish';}

/* Payment records are kept apart by mode, so test and preview purchases never unlock content on a live site. */
function cm_mode(){
    $key=cm_stripe_key();
    if($key)return preg_match('/^(sk|rk)_test_/',$key)?'test':'live';
    return cm_demo()?'demo':'off';
}
function cm_mkey($what){$m=cm_mode();return '_cm_'.($m==='live'?'':$m.'_').$what;}
function cm_owned($uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid?array_map('intval',(array)(get_user_meta($uid,cm_mkey('owned'),true)?:[])):[];
}
function cm_enrolled($uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid?array_map('intval',(array)(get_user_meta($uid,'_cm_enrolled',true)?:[])):[];
}
function cm_pass_until($uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid?(int)get_user_meta($uid,cm_mkey('pass'),true):0;
}
function cm_has_pass($uid=0){return cm_pass_until($uid)>time();}
/* Full access to a unit's worksheets. */
function cm_can_open($unit,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!cm_live_unit($unit))return $uid&&user_can($uid,'edit_post',$unit);
    if(!cm_price($unit))return true;
    if(!$uid)return false;
    return in_array((int)$unit,cm_owned($uid),true)||cm_has_pass($uid)||user_can($uid,'edit_post',$unit);
}
function cm_sheet_open($sheet,$uid=0){
    $p=get_post($sheet);
    if(!$p||$p->post_type!=='cm_sheet')return false;
    if($p->post_status!=='publish')return current_user_can('edit_post',$p->ID);
    return cm_can_open($p->post_parent,$uid)||(cm_meta($p->ID,'preview')&&cm_live_unit($p->post_parent));
}
function cm_on_desk($unit,$uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid&&(in_array((int)$unit,cm_owned($uid),true)||in_array((int)$unit,cm_enrolled($uid),true));
}

/* ---------- Questions ----------
 * Teachers write questions as plain text:
 *   ? Question text          starts a question
 *   * Option   /   + Option  a choice; + marks the correct one
 *   = answer | other answer  a fill-in answer (case is ignored)
 *   ~                        a written response that the teacher reviews
 */
function cm_parse_questions($text){
    $out=[];$cur=null;
    foreach(preg_split('/\R/',(string)$text) as $line){
        $line=trim($line);
        if($line==='')continue;
        $mark=$line[0];$body=trim(substr($line,1));
        if($mark==='?'){if($cur)$out[]=$cur;$cur=['q'=>$body,'t'=>'','o'=>[],'a'=>''];continue;}
        if(!$cur)continue;
        if($mark==='*'||$mark==='+'){$cur['t']='choice';$cur['o'][]=$body;if($mark==='+')$cur['a']=(string)(count($cur['o'])-1);}
        elseif($mark==='='){$cur['t']='blank';$cur['a']=$body;}
        elseif($mark==='~'){$cur['t']='response';}
        else $cur['q'].=' '.$line;
    }
    if($cur)$out[]=$cur;
    return array_values(array_filter($out,fn($q)=>$q['q']!==''&&(($q['t']==='choice'&&count($q['o'])>1&&$q['a']!=='')||($q['t']==='blank'&&$q['a']!=='')||$q['t']==='response')));
}
function cm_questions_text($qs){
    $lines=[];
    foreach((array)$qs as $q){
        $lines[]='? '.$q['q'];
        if($q['t']==='choice')foreach($q['o'] as $i=>$o)$lines[]=((string)$i===$q['a']?'+ ':'* ').$o;
        elseif($q['t']==='blank')$lines[]='= '.$q['a'];
        else $lines[]='~';
        $lines[]='';
    }
    return trim(implode("\n",$lines));
}
function cm_questions($sheet){$q=json_decode(cm_meta($sheet,'questions'),true);return is_array($q)?$q:[];}
function cm_save_questions($sheet,$text){update_post_meta($sheet,'_cm_questions',wp_slash(wp_json_encode(cm_parse_questions($text))));}
function cm_norm($s){return mb_strtolower(preg_replace('/\s+/',' ',trim((string)$s)));}
/* Returns [marks, right, auto]. A mark is 1, 0 or 'p' (pending teacher review). */
function cm_grade($sheet,$answers){
    $marks=[];$right=0;$auto=0;
    foreach(cm_questions($sheet) as $i=>$q){
        $given=(string)($answers[$i]??'');
        if($q['t']==='response'){$marks[$i]='p';continue;}
        $auto++;
        $ok=$q['t']==='choice'?$given!==''&&$given===$q['a']:in_array(cm_norm($given),array_map('cm_norm',explode('|',$q['a'])),true);
        $marks[$i]=$ok?1:0;$right+=$ok;
    }
    return [$marks,$right,$auto];
}

/* ---------- Progress ---------- */
function cm_progress($uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid?(array)(get_user_meta($uid,'_cm_progress',true)?:[]):[];
}
function cm_sheet_done($sheet,$uid=0){$p=cm_progress($uid);return !empty($p[$sheet]['passed']);}
/* [worksheet count, completed, minutes, next worksheet] */
function cm_unit_stats($unit,$uid=0){
    $sheets=cm_sheets($unit);$prog=cm_progress($uid);$done=0;$min=0;$next=null;
    foreach($sheets as $s){
        $min+=(int)cm_meta($s->ID,'minutes');
        if(!empty($prog[$s->ID]['passed']))$done++;
        elseif(!$next)$next=$s;
    }
    return [count($sheets),$done,$min,$next?:($sheets[0]??null)];
}

/* ---------- Ratings ---------- */
function cm_update_rating($unit){
    if(!$unit||get_post_type($unit)!=='cm_unit')return;
    $stars=array_map(fn($r)=>(int)cm_meta($r,'stars'),get_posts(['post_type'=>'cm_review','post_parent'=>$unit,'post_status'=>'publish','numberposts'=>-1,'fields'=>'ids']));
    update_post_meta($unit,'_cm_rating',$stars?round(array_sum($stars)/count($stars),1):0);
    update_post_meta($unit,'_cm_reviews',count($stars));
    wp_cache_delete('cm_teacher_rating_'.get_post_field('post_author',$unit),'cm');
}
function cm_rating($unit){return [(float)cm_meta($unit,'rating'),(int)cm_meta($unit,'reviews')];}
function cm_teacher_rating($uid){
    $sum=0;$n=0;
    foreach(cm_units(['author'=>$uid,'fields'=>'ids']) as $u){[$r,$c]=cm_rating($u);$sum+=$r*$c;$n+=$c;}
    return [$n?round($sum/$n,1):0,$n];
}
function cm_reviews($args){
    return get_posts($args+['post_type'=>'cm_review','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC']);
}

/* ---------- Teachers and sessions ---------- */
function cm_teachers(){
    return get_users(['role'=>'cm_teacher','orderby'=>'registered','order'=>'ASC']);
}
function cm_hours($uid){
    $h=cm_umeta($uid,'hours',['days'=>[],'hours'=>[]]);
    return ['days'=>array_map('intval',(array)($h['days']??[])),'hours'=>array_map('intval',(array)($h['hours']??[]))];
}
function cm_rate($uid){return max(0,(int)cm_umeta($uid,'rate',0));}
/* Bookable start times for the next two weeks, at least three hours ahead, as Unix timestamps. */
function cm_slots($uid){
    $h=cm_hours($uid);$out=[];
    if(!cm_rate($uid)||!$h['days']||!$h['hours'])return [];
    $tz=wp_timezone();$day=new DateTimeImmutable('today',$tz);
    for($d=0;$d<14;$d++){
        $date=$day->modify("+$d day");
        if(!in_array((int)$date->format('N'),$h['days'],true))continue;
        foreach($h['hours'] as $hour){
            $ts=$date->setTime($hour,0)->getTimestamp();
            if($ts>time()+3*HOUR_IN_SECONDS)$out[]=$ts;
        }
    }
    sort($out);
    return $out;
}
function cm_slot_key($teacher,$ts){return 'cm_slot_'.(int)$teacher.'_'.(int)$ts;}
/* A held booking that was never paid gives its time back after CM_HOLD_MINUTES. */
function cm_booking_live($booking){
    $state=cm_meta($booking,'state');
    if($state==='confirmed')return true;
    return $state==='held'&&(int)cm_meta($booking,'held_at')>time()-CM_HOLD_MINUTES*MINUTE_IN_SECONDS;
}
function cm_slot_taken($teacher,$ts){
    $b=(int)get_option(cm_slot_key($teacher,$ts));
    return $b&&get_post_type($b)==='cm_booking'&&cm_booking_live($b);
}
function cm_take_slot($teacher,$ts,$booking){
    $key=cm_slot_key($teacher,$ts);
    if(cm_claim($key,$booking))return true;
    $old=(int)get_option($key);
    if($old===(int)$booking)return true;
    if($old&&get_post_type($old)==='cm_booking'&&cm_booking_live($old))return false;
    // The earlier hold expired or was cancelled. Remove exactly that row, so only one request can take its place.
    global $wpdb;
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name=%s AND option_value=%s",$key,(string)$old));
    wp_cache_delete($key,'options');
    return cm_claim($key,$booking);
}
function cm_release_slot($booking){
    $key=cm_slot_key(cm_meta($booking,'teacher'),cm_meta($booking,'start'));
    if((int)get_option($key)===(int)$booking)delete_option($key);
}
function cm_bookings($args){
    return get_posts($args+['post_type'=>'cm_booking','post_status'=>'publish','numberposts'=>-1,'meta_key'=>'_cm_start','orderby'=>'meta_value_num','order'=>'ASC']);
}
function cm_when($ts,$format='D j M, g:i a'){return wp_date($format,(int)$ts);}

/* ---------- Site behaviour ---------- */
add_filter('show_admin_bar',fn($show)=>(current_user_can('edit_cm_units')&&!cm_is_teacher())||current_user_can('manage_options')?$show:false);
add_action('admin_init',function(){
    // Learners and teachers use the front-end desk and studio.
    if(wp_doing_ajax()||current_user_can('cm_moderate')||current_user_can('manage_options'))return;
    if(!current_user_can('edit_cm_units')){wp_safe_redirect(cm_url('desk'));exit;}
});
add_action('template_redirect',function(){
    if(is_user_logged_in()||is_page(['desk','studio','login','signup','checkout'])||get_query_var('cm_teacher')||is_singular('cm_sheet'))nocache_headers();
},1);
add_filter('wp_sitemaps_users_pre_url_list','__return_empty_array');
add_filter('wp_sitemaps_add_provider',fn($p,$name)=>$name==='users'?false:$p,10,2);
add_filter('wp_sitemaps_post_types',function($types){unset($types['cm_sheet']);return $types;});
/* Fictional sample units stay out of the sitemap and structured data. */
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='cm_unit')$args['meta_query']=[['key'=>'_cm_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['desk','studio','login','signup','checkout']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies',fn($t)=>array_intersect_key($t,array_flip(['cm_subject','cm_grade'])));
