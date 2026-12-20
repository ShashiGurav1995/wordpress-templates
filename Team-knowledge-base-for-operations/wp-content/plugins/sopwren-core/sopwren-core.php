<?php
/*
Plugin Name: Sopwren Core
Description: Team knowledge base for operations: workspaces, role permissions, spaces, procedures and checklists with review before publishing, version history, read-and-sign tracking, review-date reminders, outdated flags, share links, alerts, CSV export, demo booking and billing-ready plans. Needs the Sopwren theme.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: sopwren
*/
defined('ABSPATH') || exit;

// Workspace role => [label, what it is for, permissions].
const SW_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its spaces.',['doc.read','doc.create','doc.edit','doc.review','doc.publish','doc.archive','reads.assign','reads.view','spaces.edit','team.manage','settings.edit','data.export','billing.manage']],
    'admin'=>['Knowledge manager','Keeps the knowledge base current: spaces, reviews, required reading and the team.',['doc.read','doc.create','doc.edit','doc.review','doc.publish','doc.archive','reads.assign','reads.view','spaces.edit','team.manage','settings.edit','data.export']],
    'editor'=>['Editor','Writes and updates documents and reviews other people\'s changes.',['doc.read','doc.create','doc.edit','doc.review','reads.view']],
    'member'=>['Member','Reads, signs off required reading, flags what\'s out of date and drafts new documents.',['doc.read','doc.create']],
];
const SW_PERMISSIONS=[
    'doc.read'=>'Read published documents',
    'doc.create'=>'Draft new documents and send them for review',
    'doc.edit'=>'Edit any document and start new versions',
    'doc.review'=>'Review other people\'s changes and publish them',
    'doc.publish'=>'Publish without a review when the workspace allows it',
    'doc.archive'=>'Archive, restore and delete documents, and turn on share links',
    'reads.assign'=>'Make a document required reading',
    'reads.view'=>'See who has read and signed',
    'spaces.edit'=>'Create and change spaces',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'data.export'=>'Export documents and read reports as CSV',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices for the workspace. "price_year" is the monthly price billed yearly. 0 means no limit.
const SW_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'seats'=>5,'docs'=>50,'spaces'=>3,'reads'=>false,'remind'=>false,'history'=>3,'share'=>false,'csv'=>false,'brand'=>false,
        'blurb'=>'For a small team moving procedures out of binders and shared drives.',
        'features'=>['5 teammates','50 documents in 3 spaces','Review before publishing','Last 3 versions kept','Outdated flags']],
    'team'=>['name'=>'Team','price'=>49,'price_year'=>39,'seats'=>25,'docs'=>0,'spaces'=>0,'reads'=>true,'remind'=>true,'history'=>0,'share'=>false,'csv'=>true,'brand'=>false,
        'blurb'=>'For an operation with shifts, sites and people to train.',
        'features'=>['25 teammates','Unlimited documents and spaces','Read-and-sign with reminders','Review-date reminders','Full version history','CSV export of read reports']],
    'business'=>['name'=>'Business','price'=>129,'price_year'=>103,'seats'=>100,'docs'=>0,'spaces'=>0,'reads'=>true,'remind'=>true,'history'=>0,'share'=>true,'csv'=>true,'brand'=>true,
        'blurb'=>'For businesses with temps, contractors or an audit to pass.',
        'features'=>['Everything in Team','100 teammates','Share links for temps and contractors','Your brand color on shared pages','Audit-ready read reports','Priority support']],
];
const SW_TRIAL_DAYS=14;
const SW_TRIAL_PLAN='team';
const SW_STATES=['draft'=>'Draft','review'=>'In review','changes'=>'Changes requested','published'=>'Current','stale'=>'Due for review','archived'=>'Archived'];
const SW_TYPES=['procedure'=>['Procedure','list-ordered'],'checklist'=>['Checklist','list-checks'],'policy'=>['Policy','scroll-text'],'reference'=>['Reference','book-open']];
const SW_INTERVALS=[30=>'Every month',90=>'Every 3 months',180=>'Every 6 months',365=>'Every year'];
const SW_TABS=['orange'=>'#E06A0B','teal'=>'#12857A','blue'=>'#3A74C9','plum'=>'#8656BE','gold'=>'#B8890A','rose'=>'#CC4865','slate'=>'#55657A'];
const SW_SPACES=[
    'Operations'=>['color'=>'orange','lead'=>0,'about'=>'Daily procedures and checklists for the floor.'],
    'Safety'=>['color'=>'rose','lead'=>0,'about'=>'Incident response, inspections and protective equipment.'],
    'People & HR'=>['color'=>'teal','lead'=>0,'about'=>'Onboarding, schedules and policies.'],
];
const SW_SIZES=['1-10'=>'1 to 10 people','11-50'=>'11 to 50','51-200'=>'51 to 200','201+'=>'More than 200'];
const SW_DUE_SOON=14;     // days before a review date when the owner is reminded
const SW_NUDGE_DAYS=3;    // days between reminders to sign required reading, at most two
const SW_MAX_STEPS=60;
const SW_DEMO_DAYS=21;
const SW_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const SW_COLORS=['#C2410C','#0F766E','#2F5FB3','#7C4BB4','#1B2430'];
const SW_TEMPLATES=[
    'opening'=>['title'=>'Opening checklist','type'=>'checklist','summary'=>'Everything that has to be true before the first customer or the first load of the day.','when'=>'Every morning, by whoever opens.','steps'=>[['Unlock and turn off the alarm within 60 seconds.',0],['Walk the floor and check exits are clear.',0],['Switch on equipment in the order on the wall chart.',0],['Check the temperature and pressure readings and write them in the log.',0],['Anything outside the normal range: stop and call the shift lead before starting.',1]]],
    'incident'=>['title'=>'Reporting an incident','type'=>'procedure','summary'=>'What to do in the first hour after an injury, spill or near miss.','when'=>'Any time someone is hurt, something is damaged, or it nearly happened.','steps'=>[['Make the area safe and get first aid if anyone is hurt.',1],['Tell the shift lead straight away.',0],['Take photos before anything is moved, unless that puts someone at risk.',0],['Write down what happened, who was there and the time.',0],['Send the report to the safety lead before the end of the shift.',0]]],
    'first-day'=>['title'=>'New starter first day','type'=>'checklist','summary'=>'A first day that ends with the new person safe, set up and knowing who to ask.','when'=>'The first shift of every new employee or temp.','steps'=>[['Welcome, tour and introduce their buddy.',0],['Hand out keys, badge and protective equipment.',0],['Read and sign the safety documents assigned to them.',1],['Shadow their buddy on a full task.',0],['Ten-minute check-in at the end of the shift.',0]]],
    'cleaning'=>['title'=>'Equipment cleaning','type'=>'procedure','summary'=>'How to clean a machine safely and get it back into service.','when'=>'At the end of each shift, or when the schedule says.','steps'=>[['Stop the machine and lock it out.',1],['Let it cool for the time on the label.',0],['Clean in the order on the cleaning card, top to bottom.',0],['Check nothing is left inside before removing the lock.',1],['Sign the cleaning log.',0]]],
];
const SW_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare knowledge base tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Operations knowledge guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function sw_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'sopwren','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('sw_org',['label'=>'Workspaces']+$hidden);
    register_post_type('sw_doc',['label'=>'Documents','delete_with_user'=>false]+$hidden);
    register_post_type('sw_alert',['label'=>'Alerts']+$hidden);
    register_post_type('sw_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?sw_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?sw_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?sw_app=$matches[1]&sw_id=$matches[2]','top');
    add_rewrite_rule('^d/([A-Za-z0-9]{32})/?$','index.php?sw_share=$matches[1]','top');
}
add_action('init','sw_register');
add_filter('query_vars',fn($v)=>array_merge($v,['sw_app','sw_id','sw_share']));

register_activation_hook(__FILE__,function(){
    sw_register();
    add_role('sw_member','Sopwren member',['read'=>true]);
    foreach(SW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(SW_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('sw_hourly'))wp_schedule_event(time()+300,'hourly','sw_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('sw_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(sw_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?sw_app_url():$to,10,3);

/* URLs and request helpers */
function sw_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)); }
function sw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(sw_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function sw_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(sw_clean_args($args),home_url($path));
}
function sw_share_url($doc){ return home_url('/d/'.sw_meta($doc,'token').'/'); }
function sw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function sw_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function sw_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function sw_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_textarea_field(wp_unslash($x)):'',$v)):[];
}
function sw_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function sw_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_sw_'.$key,true); }
function sw_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_sw_'.$key,is_string($value)?wp_slash($value):$value); }
function sw_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_sw_'.$key); }
function sw_posts($type,$org,$args=[]){
    $meta=[['key'=>'_sw_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'sw_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function sw_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'sw_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    sw_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)sw_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function sw_get($type,$id,$org=null){
    $org??=sw_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='sw_'.$type && (int)sw_meta($p,'org')===(int)$org) ? $p : null;
}
function sw_history($post,$text,$uid=0,$kind='event'){
    add_post_meta(is_object($post)?$post->ID:$post,'_sw_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]);
}
function sw_events($post){
    $e=get_post_meta(is_object($post)?$post->ID:$post,'_sw_event');
    return array_reverse(is_array($e)?$e:[]);
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function sw_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function sw_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'sw_org',true):0;
    return $org && get_post_type($org)==='sw_org' ? $org : 0;
}
function sw_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'sw_role',true);
    return isset(SW_ROLES[$r])?$r:'member';
}
function sw_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !sw_org($uid))return false;
    return in_array($perm,SW_ROLES[sw_role($uid)][2],true);
}
function sw_members($org){
    return get_users(['meta_key'=>'sw_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function sw_member_name($uid){
    $u=$uid?get_userdata((int)$uid):null;
    return $u?$u->display_name:'Nobody';
}
function sw_is_member_of($uid,$org){ return $uid && sw_org((int)$uid)===(int)$org; }
function sw_oset($org,$key,$default=''){
    $v=sw_meta($org,$key);
    return $v===''?$default:$v;
}
function sw_spaces($org){
    $s=sw_meta($org,'spaces');
    return is_array($s) && $s?$s:SW_SPACES;
}
function sw_space_color($org,$space){ return SW_TABS[sw_spaces($org)[$space]['color']??'slate']??SW_TABS['slate']; }
function sw_create_org($name,$owner,$size='1-10',$extra=[]){
    $org=sw_insert('org',0,$name,$extra+['size'=>$size,'color'=>SW_COLORS[0],'review_required'=>1,'interval'=>180,'spaces'=>SW_SPACES]);
    sw_set($org,'org',$org);
    sw_set($org,'plan',SW_TRIAL_PLAN);
    sw_set($org,'cycle','month');
    sw_set($org,'status','trialing');
    sw_set($org,'trial_ends',gmdate('Y-m-d',time()+SW_TRIAL_DAYS*DAY_IN_SECONDS));
    sw_set($org,'invoices',[]);
    update_user_meta($owner,'sw_org',$org);
    update_user_meta($owner,'sw_role','owner');
    $spaces=sw_spaces($org);
    foreach($spaces as $k=>$s)$spaces[$k]['lead']=$owner;
    sw_set($org,'spaces',$spaces);
    return $org;
}

/* Documents. Each one has a live version that everyone reads and, while someone is changing it, a working copy.
 * The working copy is a draft, in review or sent back. Publishing turns it into the next live version and keeps the old one in the history. */
function sw_live($doc){ $l=sw_meta($doc,'live'); return is_array($l)?$l:null; }
function sw_work($doc){ $w=sw_meta($doc,'work'); return is_array($w)?$w:null; }
function sw_work_state($doc){ $s=(string)sw_meta($doc,'work_state'); return in_array($s,['draft','review','changes'],true)?$s:''; }
function sw_version($doc){ $l=sw_live($doc); return $l?(int)$l['v']:0; }
function sw_versions($doc){ $v=sw_meta($doc,'versions'); return is_array($v)?$v:[]; }
function sw_state($doc){
    if(sw_meta($doc,'archived'))return 'archived';
    if(!sw_live($doc))return sw_work_state($doc)?:'draft';
    $due=(string)sw_meta($doc,'review_due');
    return $due && $due<sw_today()?'stale':'published';
}
// What a screen shows: the working copy for its editors before the first version exists, otherwise the live version.
function sw_shown($doc){ return sw_live($doc)?:(sw_work($doc)?:['v'=>0,'title'=>sw_name($doc->ID),'summary'=>'','when'=>'','steps'=>[],'tags'=>'']); }
function sw_type($doc){ $t=(string)sw_meta($doc,'type'); return isset(SW_TYPES[$t])?$t:'procedure'; }
function sw_plain($c){
    $out=[$c['title']??'',$c['summary']??'',$c['when']??'',$c['tags']??''];
    foreach($c['steps']??[] as $s)$out[]=$s['t'];
    return implode("\n",array_filter($out));
}
function sw_can_doc($doc,$perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$doc || (int)sw_meta($doc,'org')!==sw_org($uid))return false;
    $author=(int)sw_meta($doc,'work_by')===(int)$uid || (!sw_live($doc) && (int)sw_meta($doc,'author')===(int)$uid);
    $archived=(bool)sw_meta($doc,'archived');
    switch($perm){
        case 'read':
            if($archived)return sw_can('doc.edit',$uid) || sw_can('doc.archive',$uid);
            return sw_live($doc) || $author || sw_can('doc.edit',$uid) || sw_can('doc.review',$uid);
        case 'edit':
            if($archived || sw_work_state($doc)==='review')return false;
            if(sw_can('doc.edit',$uid))return true;
            return $author && !sw_live($doc) && sw_can('doc.create',$uid);
        case 'review':
            return !$archived && sw_work_state($doc)==='review' && in_array((int)$uid,sw_reviewers($doc),true);
        case 'archive':
            return sw_can('doc.archive',$uid);
    }
    return false;
}
// Who may review the working copy: the person asked, or anyone who reviews, never the author.
// A lone owner with nobody else who reviews may publish their own change.
function sw_reviewers($doc){
    $org=(int)sw_meta($doc,'org');
    $by=(int)sw_meta($doc,'work_by');
    $all=array_values(array_filter(array_map(fn($m)=>$m->ID,sw_members($org)),fn($id)=>sw_can('doc.review',$id)));
    $asked=(int)sw_meta($doc,'reviewer');
    $others=array_values(array_filter($all,fn($id)=>$id!==$by));
    if(!$others)return sw_role($by)==='owner'?[$by]:[];
    if($asked && in_array($asked,$others,true)){
        // Owners and knowledge managers can always step in for the person asked.
        $managers=array_filter($others,fn($id)=>in_array(sw_role($id),['owner','admin'],true));
        return array_values(array_unique(array_merge([$asked],$managers)));
    }
    return $others;
}
function sw_default_reviewer($org,$space,$author){
    $lead=(int)(sw_spaces($org)[$space]['lead']??0);
    return $lead && $lead!==(int)$author && sw_is_member_of($lead,$org) && sw_can('doc.review',$lead)?$lead:0;
}
function sw_docs($org,$args=[]){ return sw_posts('doc',$org,$args); }
// Documents a person may open, newest change first.
function sw_visible_docs($org,$uid=0){
    $uid=$uid?:get_current_user_id();
    $out=array_values(array_filter(sw_docs($org,['orderby'=>'modified','order'=>'DESC']),fn($d)=>sw_can_doc($d,'read',$uid)));
    return $out;
}
function sw_doc_count($org){ return count(array_filter(sw_docs($org,['fields'=>'ids']),fn($id)=>!sw_meta($id,'archived'))); }
function sw_doc_room($org){ $cap=sw_limit($org,'docs'); return $cap?max(0,$cap-sw_doc_count($org)):PHP_INT_MAX; }
function sw_review_queue($org,$uid){
    return array_values(array_filter(sw_docs($org,['meta_query'=>[['key'=>'_sw_work_state','value'=>'review']]]),fn($d)=>sw_can_doc($d,'review',$uid)));
}

/* Read and sign. A required document lists its readers (empty means everyone). A signature counts when it is for
 * the version from which signatures are asked (ack_v); publishing with "ask everyone to sign again" moves ack_v forward. */
function sw_reads_on($doc){ return sw_meta($doc,'reads_on') && sw_live($doc) && sw_limit((int)sw_meta($doc,'org'),'reads') && !sw_meta($doc,'archived'); }
function sw_audience($doc){
    $org=(int)sw_meta($doc,'org');
    $list=sw_meta($doc,'readers');
    $ids=array_map(fn($m)=>$m->ID,sw_members($org));
    return is_array($list) && $list?array_values(array_intersect($ids,array_map('intval',$list))):$ids;
}
function sw_acks($doc){ $a=sw_meta($doc,'acks'); return is_array($a)?$a:[]; }
function sw_acked($doc,$uid){
    $a=sw_acks($doc)[(int)$uid]??null;
    return $a && (int)$a['v']>=max(1,(int)sw_meta($doc,'ack_v'));
}
function sw_needs_read($doc,$uid){ return sw_reads_on($doc) && in_array((int)$uid,sw_audience($doc),true) && !sw_acked($doc,$uid); }
function sw_read_stats($doc){
    $aud=sw_audience($doc);
    $done=count(array_filter($aud,fn($id)=>sw_acked($doc,$id)));
    return ['total'=>count($aud),'done'=>$done,'pct'=>$aud?(int)round($done/count($aud)*100):0];
}
function sw_reading_list($org,$uid){
    return array_values(array_filter(sw_docs($org,['meta_query'=>[['key'=>'_sw_reads_on','value'=>'1']]]),fn($d)=>sw_needs_read($d,$uid)));
}

/* Publishing */
function sw_publish($doc,$reviewer,$reask){
    $org=(int)sw_meta($doc,'org');
    $work=sw_work($doc);
    if(!$work)return;
    $old=sw_live($doc);
    $v=$old?(int)$old['v']+1:1;
    $by=(int)sw_meta($doc,'work_by');
    $live=$work+['tags'=>''];
    $live['v']=$v;$live['by']=$by;$live['rev']=(int)$reviewer;$live['at']=current_time('mysql');$live['note']=(string)sw_meta($doc,'work_note');
    if($old){
        $vers=sw_versions($doc);
        array_unshift($vers,$old);
        $cap=sw_limit($org,'history');
        sw_set($doc,'versions',$cap?array_slice($vers,0,max(0,$cap-1)):array_slice($vers,0,40));
    }
    sw_set($doc,'live',$live);
    wp_update_post(['ID'=>$doc->ID,'post_title'=>wp_slash($live['title']),'post_content'=>wp_slash(sw_plain($live))]);
    sw_unset($doc,'work');sw_unset($doc,'work_state');sw_unset($doc,'work_note');sw_unset($doc,'review_note');sw_unset($doc,'reviewer');
    $interval=(int)sw_meta($doc,'interval')?:180;
    sw_set($doc,'review_due',sw_now()->modify('+'.$interval.' days')->format('Y-m-d'));
    sw_set($doc,'reviewed_at',current_time('mysql'));
    sw_unset($doc,'due_notified');
    if($reask || !$old)sw_set($doc,'ack_v',$v);
    $flags=sw_flags($doc);
    $closed=0;
    foreach($flags as $i=>$f)if(!empty($f['open'])){$flags[$i]['open']=0;$flags[$i]['closed_v']=$v;$closed++;}
    sw_set($doc,'flags',$flags);
    $doc=get_post($doc->ID);
    $title=sw_name($doc->ID);
    sw_history($doc,'Published version '.$v.($live['note']?': '.$live['note']:'').($closed?'. Closed '.$closed.' outdated '.($closed===1?'flag':'flags'):''),(int)$reviewer,'published');
    if($by && $by!==(int)$reviewer)sw_alert($org,'published',$title.' version '.$v.' is live'.($reviewer?', reviewed by '.sw_member_name($reviewer):'').'.',(string)$by,['doc'=>$doc->ID]);
    if(sw_reads_on($doc) && ($reask || !$old)){
        foreach(sw_audience($doc) as $uid){
            if($uid===(int)$by || $uid===(int)$reviewer)continue;
            sw_alert($org,'read',$title.' '.($old?'changed':'is new').'. Read it and sign that you have.',(string)$uid,['doc'=>$doc->ID]);
            sw_mail_user($uid,'Please read: '.$title,$title.' version '.$v.' needs your signature.'.($live['note']?"\n\nWhat changed: ".$live['note']:''),sw_app_url('doc',$doc->ID),$org);
        }
    }
}
function sw_flags($doc){ $f=sw_meta($doc,'flags'); return is_array($f)?$f:[]; }
function sw_open_flags($doc){ return array_values(array_filter(sw_flags($doc),fn($f)=>!empty($f['open']))); }
// Share of published documents that are inside their review date.
function sw_coverage($org){
    $pub=0;$ok=0;
    foreach(sw_docs($org) as $d){$s=sw_state($d);if(in_array($s,['published','stale'],true)){$pub++;if($s==='published')$ok++;}}
    return ['pub'=>$pub,'ok'=>$ok,'pct'=>$pub?(int)round($ok/$pub*100):100];
}

/* Plans and billing */
function sw_plan($org){ $p=sw_meta($org,'plan'); return isset(SW_PLANS[$p])?$p:'starter'; }
function sw_limit($org,$key){ return SW_PLANS[sw_plan($org)][$key]; }
function sw_pending_invites($org){ $inv=sw_meta($org,'invites'); return is_array($inv)?$inv:[]; }
function sw_seats_used($org){ return count(sw_members($org))+count(sw_pending_invites($org)); }
function sw_price($plan,$cycle){ return (float)($cycle==='year'?SW_PLANS[$plan]['price_year']:SW_PLANS[$plan]['price']); }
function sw_charge($plan,$cycle){ return round(sw_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// Whether the workspace fits inside a plan's limits.
function sw_plan_fits($org,$plan){
    $p=SW_PLANS[$plan];
    if($p['seats'] && sw_seats_used($org)>$p['seats'])return 'You have '.sw_seats_used($org).' teammates and invites. '.$p['name'].' allows '.$p['seats'].'. Remove some first.';
    if($p['docs'] && sw_doc_count($org)>$p['docs'])return 'You have '.sw_doc_count($org).' documents that aren\'t archived. '.$p['name'].' allows '.$p['docs'].'. Archive some first.';
    if($p['spaces'] && count(sw_spaces($org))>$p['spaces'])return 'You have '.count(sw_spaces($org)).' spaces. '.$p['name'].' allows '.$p['spaces'].'. Merge some first.';
    return '';
}
// A payment provider takes over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls sw_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function sw_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('sopwren_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=sw_now();
    sw_set($org,'plan',$plan);
    sw_set($org,'cycle',$cycle);
    sw_set($org,'status',$plan==='starter'?'free':'active');
    sw_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    sw_unset($org,'cancel_at');
    if($plan!=='starter'){
        $inv=(array)sw_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>sw_charge($plan,$cycle),'number'=>'SW-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        sw_set($org,'invoices',array_slice($inv,0,24));
    }
    if(!SW_PLANS[$plan]['share'])foreach(sw_docs($org,['fields'=>'ids','meta_query'=>[['key'=>'_sw_share_on','value'=>'1']]]) as $id)sw_unset($id,'share_on');
    do_action('sopwren_plan_changed',$org,$plan,$cycle);
    return '';
}
function sw_status_label($org){
    $status=sw_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.sw_date_label(sw_meta($org,'trial_ends'));
    if(sw_meta($org,'cancel_at'))return 'Ends '.sw_date_label(sw_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.sw_date_label(sw_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates and money */
function sw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function sw_today(){ return sw_now()->format('Y-m-d'); }
function sw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function sw_date_label($date,$fmt='M j'){
    $d=sw_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function sw_days_until($date){
    $d=sw_date((string)$date);
    if(!$d)return null;
    return (int)sw_now()->setTime(0,0)->diff($d)->format('%r%a');
}
function sw_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function sw_days_since($mysql){
    $t=$mysql?strtotime(get_gmt_from_date($mysql).' UTC'):0;
    return $t?max(0,(time()-$t)/DAY_IN_SECONDS):0;
}
function sw_money($n){ $n=(float)$n; return '$'.number_format($n,floor($n)==$n?0:2); }
function sw_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}
function sw_due_label($doc){
    $d=sw_days_until((string)sw_meta($doc,'review_due'));
    if($d===null)return '';
    if($d<0)return 'Review '.(-$d).' '.(abs($d)===1?'day':'days').' overdue';
    if($d===0)return 'Review due today';
    return 'Next review '.sw_date_label(sw_meta($doc,'review_due'),'M j, Y');
}

/* Alerts. Audience: everyone, admins (team managers), editors, billing or one person (user id). */
function sw_alert($org,$kind,$text,$aud='all',$extra=[]){
    return sw_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function sw_alert_visible($a,$uid){
    $aud=(string)sw_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return sw_can('team.manage',$uid);
    if($aud==='editors')return sw_can('doc.edit',$uid);
    if($aud==='billing')return sw_can('billing.manage',$uid);
    return false;
}
function sw_alerts($org,$uid,$limit=40){
    $out=[];
    foreach(sw_posts('alert',$org,['numberposts'=>300]) as $a){
        if(sw_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function sw_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'sw_seen_alert',true);
    return count(array_filter(sw_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function sw_mail($to,$subject,$text,$link='',$org=0){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    $prefix=$org?sw_name($org):'Sopwren';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent by Sopwren, the operations knowledge base");
}
function sw_mail_user($uid,$subject,$text,$link='',$org=0){
    $u=get_userdata((int)$uid);
    if(!$u || get_user_meta($u->ID,'sw_mute',true))return false;
    return sw_mail($u->user_email,$subject,$text,$link,$org);
}

/* Slot claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function sw_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function sw_demo_key($date,$time){ return 'sw_demo_'.$date.'_'.str_replace(':','',$time); }
function sw_demo_ok($date,$time){
    $d=sw_date($date);
    if(!$d || !in_array($time,SW_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>sw_now()->modify('+2 hours') && $start<=sw_now()->modify('+'.SW_DEMO_DAYS.' days');
}
function sw_demo_calendar(){
    $out=[];
    $d=sw_now()->setTime(0,0);
    for($i=0;$i<=SW_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(SW_DEMO_TIMES,fn($t)=>sw_demo_ok($ymd,$t) && !get_option(sw_demo_key($ymd,$t))));
    }
    return $out;
}

/* The sweep: reminds owners before and after a review date (Team and Business), nudges people who haven't signed
 * required reading (twice, three days apart), then ends trials and cancelled plans. Runs hourly and when an app screen loads. */
function sw_sweep_org($org,$force=false){
    if(!$force && get_transient('sw_swept_'.$org))return;
    set_transient('sw_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=sw_today();
    foreach(sw_docs($org) as $doc){
        if(sw_meta($doc,'archived') || !sw_live($doc))continue;
        $due=(string)sw_meta($doc,'review_due');
        $owner=(int)sw_meta($doc,'owner');
        $left=sw_days_until($due);
        $sent=(string)sw_meta($doc,'due_notified');
        if(sw_limit($org,'remind') && $due && $left!==null){
            $title=sw_name($doc->ID);
            if($left<0 && $sent!=='over:'.$due){
                sw_set($doc,'due_notified','over:'.$due);
                sw_history($doc,'Review date passed',0,'stale');
                sw_alert($org,'stale',$title.' passed its review date. Check it\'s still right and publish a new version, or confirm it as is.',$owner?(string)$owner:'editors',['doc'=>$doc->ID]);
                sw_mail_user($owner,'Review overdue: '.$title,$title.' was due for review on '.sw_date_label($due,'M j').'.',sw_app_url('doc',$doc->ID),$org);
            }elseif($left>=0 && $left<=SW_DUE_SOON && $sent===''){
                sw_set($doc,'due_notified','soon:'.$due);
                sw_alert($org,'due',$title.' is due for review on '.sw_date_label($due,'M j').'.',$owner?(string)$owner:'editors',['doc'=>$doc->ID]);
            }
        }
        if(sw_reads_on($doc) && sw_limit($org,'remind')){
            $v=max(1,(int)sw_meta($doc,'ack_v'));
            if(sw_days_since((string)sw_live($doc)['at'])<SW_NUDGE_DAYS)continue;
            $nudged=sw_meta($doc,'nudged');$nudged=is_array($nudged)?$nudged:[];
            $changed=false;
            foreach(sw_audience($doc) as $uid){
                if(sw_acked($doc,$uid))continue;
                $n=$nudged[$uid]??['v'=>$v,'n'=>0,'at'=>''];
                if((int)$n['v']!==$v)$n=['v'=>$v,'n'=>0,'at'=>''];
                if($n['n']>=2 || ($n['at'] && sw_days_since($n['at'])<SW_NUDGE_DAYS))continue;
                $n['n']++;$n['at']=current_time('mysql');$nudged[$uid]=$n;$changed=true;
                sw_alert($org,'read','Reminder: read and sign '.sw_name($doc->ID).'.',(string)$uid,['doc'=>$doc->ID]);
                sw_mail_user($uid,'Reminder: please read '.sw_name($doc->ID),'You still need to read and sign '.sw_name($doc->ID).'.',sw_app_url('doc',$doc->ID),$org);
            }
            if($changed)sw_set($doc,'nudged',$nudged);
        }
    }
    if(sw_meta($org,'status')==='trialing' && sw_meta($org,'trial_ends')<$today){
        sw_set($org,'plan','starter');
        sw_set($org,'status','free');
        sw_alert($org,'billing','Your Team trial ended and the workspace moved to Starter. Read-and-sign and review reminders are paused. Choose a plan to turn them back on.','billing');
    }
    if(sw_meta($org,'cancel_at') && sw_meta($org,'cancel_at')<=$today){
        sw_unset($org,'cancel_at');
        sw_change_plan($org,'starter','month',true);
        sw_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('sw_hourly',function(){
    foreach(get_posts(['post_type'=>'sw_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)sw_sweep_org($org,true);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a workspace removes its documents, alerts and memberships.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='sw_demo'){
        $key=sw_demo_key(sw_meta($id,'date'),sw_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type!=='sw_org')return;
    foreach(['doc','alert'] as $t)foreach(sw_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(sw_members($id) as $u)foreach(['sw_org','sw_role','sw_seen_alert','sw_mute','sw_sample'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(sw_pending_invites($id)) as $token)delete_option('sw_invite_'.$token);
},5);
// When a member is deleted, the documents they own pass to a workspace owner.
add_action('delete_user',function($uid){
    $org=sw_org($uid);
    if(!$org)return;
    sw_reassign($org,(int)$uid,0);
});
function sw_reassign($org,$uid,$to){
    if(!$to)foreach(sw_members($org) as $m)if($m->ID!==$uid && sw_role($m->ID)==='owner'){$to=$m->ID;break;}
    foreach(['owner','author','work_by','reviewer'] as $k)foreach(sw_docs($org,['fields'=>'ids','meta_query'=>[['key'=>'_sw_'.$k,'value'=>$uid]]]) as $id)sw_set($id,$k,$k==='reviewer'?0:$to);
    $spaces=sw_spaces($org);
    foreach($spaces as $k=>$s)if((int)$s['lead']===$uid)$spaces[$k]['lead']=$to;
    sw_set($org,'spaces',$spaces);
}

require __DIR__.'/actions.php';
if(is_admin() || defined('SW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
