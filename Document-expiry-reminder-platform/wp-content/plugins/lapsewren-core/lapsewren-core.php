<?php
/*
Plugin Name: Lapsewren Core
Description: Document expiry reminders for small and mid-sized businesses: workspaces, role permissions, a document register with expiry dates, reminder rules, renewal tracking with holder upload links, alerts, CSV import and export, demo booking and a plan structure ready for billing.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: lapsewren
*/
defined('ABSPATH') || exit;

// Workspace role => [label, what it is for, permissions]. "_own" permissions apply to documents the person owns.
const LW_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its reminder rules.',['doc.view','doc.create','doc.edit','doc.renew','doc.delete','rules.edit','team.manage','settings.edit','data.export','billing.manage']],
    'admin'=>['Admin','Manages documents, rules, the team and settings.',['doc.view','doc.create','doc.edit','doc.renew','doc.delete','rules.edit','team.manage','settings.edit','data.export']],
    'manager'=>['Manager','Adds, edits and renews every document.',['doc.view','doc.create','doc.edit','doc.renew']],
    'member'=>['Member','Sees and renews the documents assigned to them.',['doc.view_own','doc.renew_own']],
];
const LW_PERMISSIONS=[
    'doc.view_own'=>'See documents assigned to them',
    'doc.view'=>'See every document',
    'doc.create'=>'Add documents',
    'doc.edit'=>'Edit any document and its holder',
    'doc.renew_own'=>'Renew documents assigned to them',
    'doc.renew'=>'Renew any document and send holder links',
    'doc.delete'=>'Archive and delete documents',
    'rules.edit'=>'Change reminder rules',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'data.export'=>'Import and export CSV',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices. "price_year" is the monthly price when billed yearly. 0 means no limit.
const LW_PLANS=[
    'free'=>['name'=>'Free','price'=>0,'price_year'=>0,'docs'=>25,'seats'=>2,'rules'=>2,'holder'=>false,'csv'=>false,'digest'=>false,'brand'=>false,
        'blurb'=>'For one person moving off a spreadsheet.',
        'features'=>['Up to 25 documents','2 teammates','2 reminder rules','Email and in-app reminders','File attachments and renewal history']],
    'team'=>['name'=>'Team','price'=>29,'price_year'=>23,'docs'=>500,'seats'=>10,'rules'=>0,'holder'=>true,'csv'=>true,'digest'=>false,'brand'=>false,
        'blurb'=>'For a business tracking people, vehicles and permits.',
        'features'=>['Up to 500 documents','10 teammates','Unlimited reminder rules','Reminders to the document holder','Holder upload links for renewals','CSV import and export']],
    'business'=>['name'=>'Business','price'=>79,'price_year'=>63,'docs'=>0,'seats'=>50,'rules'=>0,'holder'=>true,'csv'=>true,'digest'=>true,'brand'=>true,
        'blurb'=>'For multi-site teams with compliance on the line.',
        'features'=>['Everything in Team','Unlimited documents','50 teammates','Monday digest email for each teammate','Your logo color and note on the holder page','Priority support']],
];
const LW_TRIAL_DAYS=14;
const LW_TRIAL_PLAN='team';
// Document types: label, icon, default category, typical validity in months (0 = varies), suggested reminder days.
const LW_TYPES=[
    'business_license'=>['Business license','landmark','Licenses & permits',12,[60,30,7]],
    'permit'=>['Permit (health, building, signage)','scroll-text','Licenses & permits',12,[60,30,7]],
    'insurance'=>['Insurance policy or certificate','shield-check','Insurance',12,[60,30,14]],
    'professional'=>['Professional license','award','People & HR',24,[90,60,30]],
    'cpr'=>['CPR and first aid certificate','heart-pulse','People & HR',24,[60,30,7]],
    'forklift'=>['Forklift operator evaluation','truck','Facilities & safety',36,[60,30]],
    'training'=>['Safety training card','hard-hat','Facilities & safety',0,[60,30]],
    'food_handler'=>['Food handler card','utensils','People & HR',0,[60,30]],
    'work_auth'=>['Work authorization document','id-card','People & HR',0,[120,90,30]],
    'passport'=>['Passport','plane','People & HR',120,[270,180,90]],
    'driver_license'=>['Driver\'s license','car','Fleet & vehicles',0,[60,30]],
    'dot_medical'=>['DOT medical card','stethoscope','Fleet & vehicles',24,[60,30,14]],
    'vehicle_reg'=>['Vehicle registration','car','Fleet & vehicles',12,[45,14]],
    'inspection'=>['Fire or equipment inspection','flame','Facilities & safety',12,[60,30]],
    'contract'=>['Contract or lease','file-signature','Contracts & IT',0,[120,90,30]],
    'domain'=>['Domain or SSL certificate','globe','Contracts & IT',0,[30,14,3]],
    'other'=>['Other document','file-text','Licenses & permits',0,[30,7]],
];
const LW_CATEGORIES=['People & HR','Fleet & vehicles','Licenses & permits','Insurance','Facilities & safety','Contracts & IT'];
const LW_STATUS=['expired'=>'Expired','critical'=>'Expires this week','due'=>'Due soon','valid'=>'Valid','archived'=>'Archived'];
const LW_RECIPIENTS=['owner'=>'the document owner','holder'=>'the holder','admins'=>'owners and admins','emails'=>'extra emails'];
const LW_SIZES=['1-10'=>'1 to 10 people','11-50'=>'11 to 50','51-200'=>'51 to 200','201+'=>'More than 200'];
const LW_UPLOAD_TYPES=['pdf'=>'application/pdf','jpg|jpeg'=>'image/jpeg','png'=>'image/png'];
const LW_MAX_UPLOAD=10485760;
const LW_DUE_WINDOW=30;
const LW_DEMO_DAYS=21;
const LW_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const LW_COLORS=['#5B3DF5','#0F9F6E','#E8553D','#0E7AA6','#C2410C','#9333EA','#1F1B3A'];
const LW_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare document expiry tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Document expiry guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function lw_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'lapsewren','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('lw_org',['label'=>'Workspaces']+$hidden);
    register_post_type('lw_doc',['label'=>'Documents','delete_with_user'=>false]+$hidden);
    register_post_type('lw_alert',['label'=>'Alerts']+$hidden);
    register_post_type('lw_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?lw_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?lw_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?lw_app=$matches[1]&lw_id=$matches[2]','top');
    add_rewrite_rule('^renew/([A-Za-z0-9]{32})/?$','index.php?lw_renew=$matches[1]','top');
}
add_action('init','lw_register');
add_filter('query_vars',fn($v)=>array_merge($v,['lw_app','lw_id','lw_renew']));

register_activation_hook(__FILE__,function(){
    lw_register();
    add_role('lw_member','Lapsewren member',['read'=>true]);
    foreach(LW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(LW_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    lw_storage_dir();
    if(!wp_next_scheduled('lw_hourly'))wp_schedule_event(time()+300,'hourly','lw_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('lw_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(lw_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?lw_app_url():$to,10,3);

/* URLs and request helpers */
function lw_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)); }
function lw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(lw_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function lw_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(lw_clean_args($args),home_url($path));
}
function lw_renew_url($doc){ return home_url('/renew/'.lw_meta($doc,'token').'/'); }
function lw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function lw_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function lw_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function lw_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_filter(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v),'strlen')):[];
}
function lw_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function lw_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_lw_'.$key,true); }
function lw_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_lw_'.$key,is_string($value)?wp_slash($value):$value); }
function lw_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_lw_'.$key); }
function lw_posts($type,$org,$args=[]){
    $meta=[['key'=>'_lw_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'lw_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function lw_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'lw_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    lw_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)lw_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function lw_get($type,$id,$org=null){
    $org??=lw_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='lw_'.$type && (int)lw_meta($p,'org')===(int)$org) ? $p : null;
}
function lw_history($post,$text,$uid=0,$kind='event'){
    add_post_meta(is_object($post)?$post->ID:$post,'_lw_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]);
}
function lw_events($post){
    $e=get_post_meta(is_object($post)?$post->ID:$post,'_lw_event');
    return array_reverse(is_array($e)?$e:[]);
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function lw_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function lw_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'lw_org',true):0;
    return $org && get_post_type($org)==='lw_org' ? $org : 0;
}
function lw_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'lw_role',true);
    return isset(LW_ROLES[$r])?$r:'member';
}
function lw_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !lw_org($uid))return false;
    return in_array($perm,LW_ROLES[lw_role($uid)][2],true);
}
// Document-level checks: the full permission, or its "_own" form when the person owns the document.
function lw_can_doc($doc,$perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$doc || (int)lw_meta($doc,'org')!==lw_org($uid))return false;
    if(lw_can($perm,$uid))return true;
    return lw_can($perm.'_own',$uid) && (int)lw_meta($doc,'owner')===(int)$uid;
}
function lw_members($org){
    return get_users(['meta_key'=>'lw_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function lw_member_name($uid){
    $u=$uid?get_userdata((int)$uid):null;
    return $u?$u->display_name:'Nobody';
}
function lw_oset($org,$key,$default=''){
    $v=lw_meta($org,$key);
    return $v===''?$default:$v;
}
function lw_categories($org){
    $c=lw_meta($org,'categories');
    return is_array($c) && $c?$c:LW_CATEGORIES;
}
function lw_default_rules(){
    return [
        'r1'=>['id'=>'r1','scope'=>'all','match'=>'','days'=>[30,7],'to'=>['owner'],'emails'=>'','on'=>1],
        'r2'=>['id'=>'r2','scope'=>'all','match'=>'','days'=>[0],'to'=>['owner','admins'],'emails'=>'','on'=>1],
    ];
}
function lw_create_org($name,$owner,$size='1-10',$extra=[]){
    $org=lw_insert('org',0,$name,$extra+['size'=>$size,'color'=>LW_COLORS[0],'note'=>'','digest'=>1,'categories'=>LW_CATEGORIES,'rules'=>lw_default_rules()]);
    lw_set($org,'org',$org);
    lw_set($org,'plan',LW_TRIAL_PLAN);
    lw_set($org,'cycle','month');
    lw_set($org,'status','trialing');
    lw_set($org,'trial_ends',gmdate('Y-m-d',time()+LW_TRIAL_DAYS*DAY_IN_SECONDS));
    lw_set($org,'invoices',[]);
    update_user_meta($owner,'lw_org',$org);
    update_user_meta($owner,'lw_role','owner');
    return $org;
}

/* Documents */
function lw_type($doc){ $t=lw_meta($doc,'type'); return isset(LW_TYPES[$t])?$t:'other'; }
function lw_type_label($key){ return LW_TYPES[$key][0]??'Document'; }
function lw_type_icon($key){ return LW_TYPES[$key][1]??'file-text'; }
// What the dates say. A renewal in progress keeps its date-based status; "state" tracks the workflow on top of it.
function lw_status($doc){
    if(lw_meta($doc,'state')==='archived')return 'archived';
    $d=lw_days_until(lw_meta($doc,'expires'));
    if($d===null)return 'valid';
    if($d<0)return 'expired';
    if($d<=7)return 'critical';
    if($d<=max(LW_DUE_WINDOW,lw_first_lead($doc)))return 'due';
    return 'valid';
}
function lw_first_lead($doc){
    $max=0;
    foreach(lw_doc_rules($doc) as $r)$max=max($max,...$r['days']);
    return (int)$max;
}
function lw_visible_docs($org,$uid=0,$args=[]){
    $uid=$uid?:get_current_user_id();
    if(!lw_can('doc.view',$uid))$args['meta_query']=array_merge($args['meta_query']??[],[['key'=>'_lw_owner','value'=>(int)$uid]]);
    return lw_posts('doc',$org,$args);
}
function lw_active_docs($org,$uid=0){
    return lw_visible_docs($org,$uid,['meta_query'=>[['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]);
}
function lw_doc_count($org){
    return count(lw_posts('doc',$org,['fields'=>'ids','meta_query'=>[['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]));
}
function lw_versions($doc){ $v=lw_meta($doc,'versions'); return is_array($v)?$v:[]; }
// The dashboard's 30-day windows are independent of each rule's lead time.
function lw_due_in_30_days($doc){
    $days=lw_days_until(lw_meta($doc,'expires'));
    return $days!==null && $days>=0 && $days<=30;
}
function lw_renewed_recently($doc){
    $last=lw_versions($doc)[0]['replaced']??'';
    return $last>=lw_now()->modify('-29 days')->format('Y-m-d') && $last<=lw_today();
}
function lw_sort_by_expiry($docs){
    usort($docs,fn($a,$b)=>strcmp((string)lw_meta($a,'expires'),(string)lw_meta($b,'expires')));
    return $docs;
}

/* Reminder rules ("when a document is N days from expiry, notify these people"). */
function lw_rules($org){ $r=lw_meta($org,'rules'); return is_array($r)?$r:[]; }
function lw_rule_matches($rule,$doc){
    if(empty($rule['on']))return false;
    return match($rule['scope']){
        'type'=>lw_type($doc)===$rule['match'],
        'cat'=>lw_meta($doc,'category')===$rule['match'],
        default=>true,
    };
}
function lw_doc_rules($doc){
    return array_values(array_filter(lw_rules((int)lw_meta($doc,'org')),fn($r)=>lw_rule_matches($r,$doc)));
}
function lw_rule_scope_label($rule){
    return match($rule['scope']){
        'type'=>'a '.mb_strtolower(lw_type_label($rule['match'])),
        'cat'=>'a document in '.$rule['match'],
        default=>'any document',
    };
}
function lw_days_phrase($days){
    $days=array_map('intval',$days);
    rsort($days);
    $parts=array_map(fn($d)=>$d===0?'on the day':$d.' '.($d===1?'day':'days'),$days);
    $last=array_pop($parts);
    return ($parts?implode(', ',$parts).' and ':'').$last;
}
function lw_rule_sentence($rule){
    $to=array_map(fn($k)=>LW_RECIPIENTS[$k]??$k,$rule['to']);
    $last=array_pop($to);
    $who=($to?implode(', ',$to).' and ':'').$last;
    $when=$rule['days']===[0]?'on the day it expires':lw_days_phrase($rule['days']).(in_array(0,array_map('intval',$rule['days']),true)?'':' before it expires');
    return 'When '.lw_rule_scope_label($rule).' is '.$when.', remind '.$who.'.';
}
// Existing schedules store the send date. Other outcomes are recorded explicitly so a skipped slot is never retried as a new reminder.
function lw_schedule($doc){
    $exp=lw_date((string)lw_meta($doc,'expires'));
    if(!$exp)return [];
    $sent=(array)lw_meta($doc,'sent');
    $paused_until=(string)lw_meta($doc,'snooze');
    $archived=lw_meta($doc,'state')==='archived';
    $out=[];
    foreach(lw_doc_rules($doc) as $r){
        foreach($r['days'] as $d){
            $d=(int)$d;
            $key=$r['id'].':'.$d;
            $date=$exp->modify('-'.$d.' days')->format('Y-m-d');
            $result=$sent[$key]??'';
            $state=lw_date($result)?'sent':$result;
            if(!$state)$state=($archived || $paused_until>=$date)?'paused':'next';
            $out[]=['date'=>$date,'days'=>$d,'rule'=>$r,'key'=>$key,'state'=>$state,'sent'=>$state==='sent'?$result:''];
        }
    }
    usort($out,fn($a,$b)=>strcmp($a['date'],$b['date']));
    return $out;
}
function lw_next_reminder($doc){
    $today=lw_today();
    foreach(lw_schedule($doc) as $s)if($s['state']==='next' && $s['date']>=$today)return $s;
    return null;
}

/* Private file storage. Files live under uploads/lapsewren-private, which the web server refuses to serve. */
function lw_storage_dir($sub=''){
    $base=trailingslashit(wp_upload_dir(null,false)['basedir']).'lapsewren-private';
    if(!is_dir($base))wp_mkdir_p($base);
    // Apache 2.4 without mod_access_compat rejects a bare "Deny from all" with a 500, so each rule is wrapped in its module check.
    $deny="<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n";
    if(!file_exists($base.'/.htaccess') || file_get_contents($base.'/.htaccess')!==$deny)file_put_contents($base.'/.htaccess',$deny);
    if(!file_exists($base.'/index.php'))file_put_contents($base.'/index.php',"<?php\n// Silence.\n");
    if($sub){
        $dir=$base.'/'.$sub;
        if(!is_dir($dir))wp_mkdir_p($dir);
        return $dir;
    }
    return $base;
}
function lw_upload_limit(){ return (int)min(LW_MAX_UPLOAD,wp_max_upload_size()); }
function lw_size_label($bytes){
    $b=(int)$bytes;
    if($b>=1048576)return rtrim(rtrim(number_format($b/1048576,1),'0'),'.').' MB';
    return max(1,(int)round($b/1024)).' KB';
}
// Checks and stores one uploaded file. Returns the file record, or a string error.
function lw_store_upload($field,$org,$doc){
    $f=$_FILES[$field]??null;
    if(!$f || !is_array($f) || ($f['error']??4)===UPLOAD_ERR_NO_FILE)return null;
    if(is_array($f['name']))return 'Upload one file at a time.';
    if($f['error']===UPLOAD_ERR_INI_SIZE || $f['error']===UPLOAD_ERR_FORM_SIZE || $f['size']>lw_upload_limit())return 'That file is larger than '.lw_size_label(lw_upload_limit()).'.';
    if($f['error']!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']))return 'The upload didn\'t finish. Try again.';
    $check=wp_check_filetype_and_ext($f['tmp_name'],$f['name'],LW_UPLOAD_TYPES);
    $mime=function_exists('finfo_open')?(string)finfo_file(finfo_open(FILEINFO_MIME_TYPE),$f['tmp_name']):'';
    if(!$check['ext'] || !in_array($mime,LW_UPLOAD_TYPES,true) || $mime!==$check['type'])return 'Upload a PDF, JPG or PNG file.';
    $rel=(int)$org.'/'.(int)$doc.'/'.strtolower(lw_token(24)).'.'.$check['ext'];
    lw_storage_dir((int)$org.'/'.(int)$doc);
    if(!move_uploaded_file($f['tmp_name'],lw_storage_dir().'/'.$rel))return 'The file couldn\'t be saved. Try again.';
    return ['file'=>$rel,'name'=>sanitize_file_name($f['name']),'mime'=>$mime,'size'=>(int)$f['size']];
}
function lw_delete_file($rel){
    $rel=(string)$rel;
    if($rel==='' || str_contains($rel,'..'))return;
    $path=lw_storage_dir().'/'.$rel;
    if(is_file($path))wp_delete_file($path);
}
function lw_send_file($file){
    $rel=(string)($file['file']??'');
    $path=lw_storage_dir().'/'.$rel;
    if($rel==='' || str_contains($rel,'..') || !is_file($path))wp_die('This file is no longer available.','Not found',404);
    $name=sanitize_file_name((string)($file['name']??''))?:'document';
    $mime=(string)($file['mime']??'')?:'application/octet-stream';
    nocache_headers();
    header('Content-Type: '.$mime);
    header('X-Content-Type-Options: nosniff');
    header('Content-Security-Policy: default-src \'none\'; sandbox');
    $inline=in_array($mime,['application/pdf','image/jpeg','image/png'],true) && lw_query('dl')!=='1';
    header('Content-Disposition: '.($inline?'inline':'attachment').'; filename="'.$name.'"');
    header('Content-Length: '.filesize($path));
    readfile($path);
    exit;
}

/* Plans and billing */
function lw_plan($org){ $p=lw_meta($org,'plan'); return isset(LW_PLANS[$p])?$p:'free'; }
function lw_limit($org,$key){ return LW_PLANS[lw_plan($org)][$key]; }
function lw_pending_invites($org){ $inv=lw_meta($org,'invites'); return is_array($inv)?$inv:[]; }
function lw_seats_used($org){ return count(lw_members($org))+count(lw_pending_invites($org)); }
function lw_price($plan,$cycle){ return (float)($cycle==='year'?LW_PLANS[$plan]['price_year']:LW_PLANS[$plan]['price']); }
function lw_charge($plan,$cycle){ return round(lw_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// Whether the workspace would fit inside a plan's limits.
function lw_plan_fits($org,$plan){
    $p=LW_PLANS[$plan];
    if($p['docs'] && lw_doc_count($org)>$p['docs'])return 'You have '.lw_doc_count($org).' active documents. '.$p['name'].' allows '.$p['docs'].'. Archive some first.';
    if($p['seats'] && lw_seats_used($org)>$p['seats'])return 'You have '.lw_seats_used($org).' teammates and invites. '.$p['name'].' allows '.$p['seats'].'.';
    $active=count(array_filter(lw_rules($org),fn($r)=>!empty($r['on'])));
    if($p['rules'] && $active>$p['rules'])return 'You have '.$active.' reminder rules turned on. '.$p['name'].' allows '.$p['rules'].'. Turn some off first.';
    return '';
}
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls lw_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function lw_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('lapsewren_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=lw_now();
    lw_set($org,'plan',$plan);
    lw_set($org,'cycle',$cycle);
    lw_set($org,'status',$plan==='free'?'free':'active');
    lw_set($org,'period_end',$plan==='free'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    lw_unset($org,'cancel_at');
    if($plan!=='free'){
        $inv=(array)lw_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>lw_charge($plan,$cycle),'number'=>'LW-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        lw_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('lapsewren_plan_changed',$org,$plan,$cycle);
    return '';
}
function lw_status_label($org){
    $status=lw_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.lw_date_label(lw_meta($org,'trial_ends'));
    if(lw_meta($org,'cancel_at'))return 'Ends '.lw_date_label(lw_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.lw_date_label(lw_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates */
function lw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function lw_today(){ return lw_now()->format('Y-m-d'); }
function lw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
// Accepts 2027-03-31, 03/31/2027 or 3/31/27, as spreadsheets export them.
function lw_parse_date($input){
    $input=trim((string)$input);
    if(lw_date($input))return $input;
    if(preg_match('#^(\d{1,2})/(\d{1,2})/(\d{2}|\d{4})$#',$input,$m)){
        $y=strlen($m[3])===2?2000+(int)$m[3]:(int)$m[3];
        if(checkdate((int)$m[1],(int)$m[2],$y))return sprintf('%04d-%02d-%02d',$y,$m[1],$m[2]);
    }
    return '';
}
function lw_date_label($date,$fmt='M j'){
    $d=lw_date((string)$date);
    return $d?$d->format($fmt):'';
}
function lw_days_until($date){
    $d=lw_date((string)$date);
    if(!$d)return null;
    return (int)lw_now()->setTime(0,0)->diff($d)->format('%r%a');
}
function lw_countdown($days){
    if($days===null)return 'No date';
    if($days<0)return 'Expired '.abs($days).' '.(abs($days)===1?'day':'days').' ago';
    if($days===0)return 'Expires today';
    if($days===1)return 'Expires tomorrow';
    if($days<=60)return $days.' days left';
    if($days<=730)return round($days/30.4).' months left';
    return round($days/365,1).' years left';
}
function lw_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function lw_money($n){
    $n=(float)$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),floor($n)!=$n?2:0);
}
function lw_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}

/* Alerts. Audience: everyone, admins, billing, one person (user id), or "doc" (people who see every document plus its owner). */
function lw_alert($org,$kind,$text,$aud='all',$extra=[]){
    if(isset($extra['doc']) && !isset($extra['owner']))$extra['owner']=(int)lw_meta((int)$extra['doc'],'owner');
    return lw_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function lw_alert_visible($a,$uid){
    $aud=(string)lw_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return lw_can('team.manage',$uid);
    if($aud==='billing')return lw_can('billing.manage',$uid);
    if($aud==='doc')return lw_can('doc.view',$uid) || (int)lw_meta($a,'owner')===(int)$uid;
    return false;
}
function lw_alerts($org,$uid,$limit=40){
    $out=[];
    foreach(lw_posts('alert',$org,['numberposts'=>300]) as $a){
        if(lw_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function lw_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'lw_seen_alert',true);
    return count(array_filter(lw_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function lw_mail($to,$subject,$text,$link='',$org=0){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    $prefix=$org?lw_name($org):'Lapsewren';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent by Lapsewren document reminders");
}

/* Demo slots. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function lw_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function lw_demo_key($date,$time){ return 'lw_demo_'.$date.'_'.str_replace(':','',$time); }
function lw_demo_ok($date,$time){
    $d=lw_date($date);
    if(!$d || !in_array($time,LW_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>lw_now()->modify('+2 hours') && $start<=lw_now()->modify('+'.LW_DEMO_DAYS.' days');
}
function lw_demo_calendar(){
    $out=[];
    $d=lw_now()->setTime(0,0);
    for($i=0;$i<=LW_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(LW_DEMO_TIMES,fn($t)=>lw_demo_ok($ymd,$t) && !get_option(lw_demo_key($ymd,$t))));
    }
    return $out;
}

/* The reminder sweep. For each document it sends the reminders whose day has come, flags expiry and overdue renewals,
 * then ends trials and cancelled plans and sends Monday digests. Runs hourly and whenever an app screen loads. */
function lw_recipients($doc,$rule,$org){
    $out=[];
    $owner=(int)lw_meta($doc,'owner');
    if(in_array('owner',$rule['to'],true) && $owner && !get_user_meta($owner,'lw_mute',true) && ($u=get_userdata($owner)))$out[$u->user_email]=$u->display_name;
    if(in_array('admins',$rule['to'],true))foreach(lw_members($org) as $m)if(lw_can('team.manage',$m->ID) && !get_user_meta($m->ID,'lw_mute',true))$out[$m->user_email]=$m->display_name;
    if(lw_limit($org,'holder')){
        if(in_array('holder',$rule['to'],true) && is_email((string)lw_meta($doc,'holder_email')))$out[(string)lw_meta($doc,'holder_email')]='holder';
        if(in_array('emails',$rule['to'],true))foreach(preg_split('/[\s,;]+/',(string)($rule['emails']??'')) as $e)if(is_email($e))$out[$e]='extra';
    }
    return $out;
}
function lw_reminder_text($doc,$days,$who,$org){
    $title=lw_name($doc->ID);
    $holder=(string)lw_meta($doc,'holder_name');
    $when=$days<=0?'expires today':'expires in '.$days.' '.($days===1?'day':'days').' ('.lw_date_label(lw_meta($doc,'expires'),'F j, Y').')';
    if($who==='holder'){
        $text='Hi '.($holder?:'there').",\n\nThis is a reminder from ".lw_name($org).': your '.$title.' '.$when.'.';
        if(lw_meta($doc,'token'))$text.="\n\nWhen you have the renewed copy, upload it here. It takes a minute and no account is needed:";
        return $text;
    }
    return $title.($holder?' for '.$holder:'').' '.$when.".\n\nOpen it in Lapsewren to start the renewal:";
}
function lw_sweep_org($org,$force=false){
    if(!$force && get_transient('lw_swept_'.$org))return;
    set_transient('lw_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=lw_today();
    foreach(lw_posts('doc',$org,['meta_query'=>[['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]) as $doc){
        $exp=(string)lw_meta($doc,'expires');
        $days=lw_days_until($exp);
        if($days===null)continue;
        $title=lw_name($doc->ID);
        $sent=(array)lw_meta($doc,'sent');
        $due=[];
        foreach(lw_schedule($doc) as $s){
            if(isset($sent[$s['key']]) || $s['date']>$today)continue;
            $sent[$s['key']]='skipped';
            // The schedule runs from the earliest date, so each rule keeps only its latest due reminder:
            // a document added late gets one reminder, not three at once. Expired documents get the expiry alert instead.
            if($s['state']==='next' && $days>=0)$due[$s['rule']['id']]=$s;
        }
        // Record due slots before sending so a second sweep cannot repeat them during mail delivery.
        foreach($due as $s)$sent[$s['key']]='processing';
        if($sent!==(array)lw_meta($doc,'sent'))lw_set($doc,'sent',$sent);
        foreach($due as $s){
            $link=lw_app_url('doc',$doc->ID);
            $names=[];$failed=0;
            foreach(lw_recipients($doc,$s['rule'],$org) as $email=>$who){
                $h=$who==='holder';
                $accepted=lw_mail($email,$days<=0?$title.' expires today':$title.' expires in '.$days.' '.($days===1?'day':'days'),lw_reminder_text($doc,$days,$h?'holder':'team',$org),$h?(lw_meta($doc,'token')?lw_renew_url($doc):''):$link,$org);
                if(!$accepted){$failed++;continue;}
                $names[]=$h?'the holder':($who==='extra'?$email:$who);
            }
            $sent[$s['key']]=$failed?($names?'partial':'failed'):($names?$today:'in_app');
            $message=$names?'Reminder sent to '.implode(', ',array_unique($names)):'Reminder posted in the app';
            if($failed)$message.='. Email failed for '.$failed.' '.($failed===1?'recipient':'recipients');
            lw_history($doc,$message.' ('.lw_countdown($days).')',0,'reminder');
        }
        if($due)lw_set($doc,'sent',$sent);
        if($due)lw_alert($org,'expiring',$title.(lw_meta($doc,'holder_name')?' for '.lw_meta($doc,'holder_name'):'').' '.($days===0?'expires today.':'expires in '.$days.' '.($days===1?'day':'days').' ('.lw_date_label($exp).').'),'doc',['doc'=>$doc->ID]);
        if($days<0 && !lw_meta($doc,'expired_flag')){
            lw_set($doc,'expired_flag',1);
            lw_history($doc,'Expired on '.lw_date_label($exp,'M j, Y'),0,'expired');
            lw_alert($org,'expired',$title.(lw_meta($doc,'holder_name')?' for '.lw_meta($doc,'holder_name'):'').' expired on '.lw_date_label($exp).'.','doc',['doc'=>$doc->ID]);
        }
        $r=lw_meta($doc,'renewal');
        if(is_array($r) && !empty($r['due']) && $r['due']<$today && empty($r['late'])){
            $r['late']=1;
            lw_set($doc,'renewal',$r);
            lw_alert($org,'overdue','The renewal of '.$title.' was due '.lw_date_label($r['due']).' and isn\'t done yet.','doc',['doc'=>$doc->ID]);
            if(!empty($r['to']) && ($u=get_userdata((int)$r['to'])))lw_mail($u->user_email,'Renewal overdue: '.$title,'The renewal of '.$title.' assigned to you was due '.lw_date_label($r['due'],'F j').'.',lw_app_url('doc',$doc->ID),$org);
        }
    }
    if(lw_meta($org,'status')==='trialing' && lw_meta($org,'trial_ends')<$today){
        lw_set($org,'plan','free');
        lw_set($org,'status','free');
        lw_alert($org,'billing','Your Team trial ended and the workspace moved to Free. Choose a plan to keep holder reminders, CSV import and more than 25 documents.','billing');
    }
    if(lw_meta($org,'cancel_at') && lw_meta($org,'cancel_at')<=$today){
        lw_unset($org,'cancel_at');
        lw_set($org,'plan','free');
        lw_set($org,'status','free');
        lw_alert($org,'billing','Your paid plan ended and the workspace moved to Free.','billing');
    }
    // Monday digest on Business: each teammate gets what expires in the next 30 days among the documents they can see.
    $week=lw_now()->format('o-W');
    if(lw_limit($org,'digest') && lw_oset($org,'digest',1) && lw_now()->format('N')==='1' && lw_meta($org,'digest_week')!==$week){
        lw_set($org,'digest_week',$week);
        foreach(lw_members($org) as $m){
            if(get_user_meta($m->ID,'lw_mute',true))continue;
            $lines=[];
            foreach(lw_sort_by_expiry(lw_active_docs($org,$m->ID)) as $d){
                $n=lw_days_until(lw_meta($d,'expires'));
                if($n!==null && $n<=30)$lines[]='- '.lw_name($d->ID).(lw_meta($d,'holder_name')?' ('.lw_meta($d,'holder_name').')':'').': '.lw_countdown($n);
            }
            if($lines)lw_mail($m->user_email,'This week: '.count($lines).' '.(count($lines)===1?'document needs':'documents need').' attention',"Good morning ".strtok($m->display_name,' ').",\n\n".implode("\n",$lines),lw_app_url('documents'),$org);
        }
    }
}
add_action('lw_hourly',function(){
    foreach(get_posts(['post_type'=>'lw_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)lw_sweep_org($org,true);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a record removes what hangs off it: a document's files, a workspace's documents, alerts and memberships.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='lw_demo'){
        $key=lw_demo_key(lw_meta($id,'date'),lw_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='lw_doc'){
        $file=lw_meta($id,'file');
        if(is_array($file))lw_delete_file($file['file']??'');
        $sub=lw_meta($id,'submission');
        if(is_array($sub))lw_delete_file($sub['file']??'');
        foreach(lw_versions($id) as $v)if(!empty($v['file']['file']))lw_delete_file($v['file']['file']);
        $dir=lw_storage_dir().'/'.(int)lw_meta($id,'org').'/'.$id;
        if(is_dir($dir))@rmdir($dir);
    }
    if($type!=='lw_org')return;
    foreach(['doc','alert'] as $t)foreach(lw_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(lw_members($id) as $u)foreach(['lw_org','lw_role','lw_seen_alert','lw_mute'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(lw_pending_invites($id)) as $token)delete_option('lw_invite_'.$token);
    $dir=lw_storage_dir().'/'.$id;
    if(is_dir($dir))@rmdir($dir);
},5);
// When a member is deleted, their documents pass to a workspace owner instead of disappearing.
add_action('delete_user',function($uid){
    foreach(get_posts(['post_type'=>['lw_doc','lw_alert'],'post_status'=>'private','author'=>$uid,'numberposts'=>-1,'fields'=>'ids']) as $id){
        $org=(int)lw_meta($id,'org');
        $owner=0;
        foreach(lw_members($org) as $m)if($m->ID!==(int)$uid && lw_role($m->ID)==='owner'){$owner=$m->ID;break;}
        wp_update_post(['ID'=>$id,'post_author'=>$owner]);
        if((int)lw_meta($id,'owner')===(int)$uid)lw_set($id,'owner',$owner);
    }
});

require __DIR__.'/actions.php';
if(is_admin() || defined('LW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
