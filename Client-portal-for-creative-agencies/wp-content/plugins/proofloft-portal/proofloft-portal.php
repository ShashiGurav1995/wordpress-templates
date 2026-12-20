<?php
/**
 * Plugin Name: Proofloft Portal
 * Description: A client portal for creative agencies: sign-up and login, agency workspaces, role permissions, a dashboard, proof review requests with versions and comments, alerts, demo booking and a billing-ready plan structure.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Proofloft
 * License: GPL-2.0-or-later
 * Text Domain: proofloft
 */
defined('ABSPATH') || exit;

const PFL_VERSION='1.0.0';
const PFL_TRIAL_DAYS=14;
const PFL_MAX_UPLOAD=8; // MB per proof file.

// Plans. seats = agency logins (clients are free and never count); clients = client companies (0 = unlimited).
const PFL_PLANS=[
    'starter'=>['label'=>'Starter','month'=>29,'seats'=>3,'clients'=>5,'brand'=>false,'export'=>false,
        'blurb'=>'For a freelancer or a two-person studio leaving email threads behind.',
        'points'=>['3 agency seats','5 client companies','Unlimited clients users and proofs','Versions, pinned comments and approvals','Dashboard and email alerts']],
    'studio'=>['label'=>'Studio','month'=>79,'seats'=>10,'clients'=>25,'brand'=>true,'export'=>true,
        'blurb'=>'For a growing studio with account managers and a few retainers.',
        'points'=>['10 agency seats','25 client companies','Everything in Starter','Portal in your own brand color','CSV export of every approval']],
    'agency'=>['label'=>'Agency','month'=>169,'seats'=>30,'clients'=>0,'brand'=>true,'export'=>true,
        'blurb'=>'For a full-service agency running many accounts at once.',
        'points'=>['30 agency seats','Unlimited client companies','Everything in Studio','Approval audit trail export','Priority onboarding call']],
];
const PFL_ROLES=['owner'=>'Owner','manager'=>'Account manager','creative'=>'Creative','client'=>'Client'];
const PFL_ROLE_NOTES=[
    'owner'=>'Everything, including billing and the workspace settings.',
    'manager'=>'Runs accounts: clients, projects, the team and every proof. Sees billing but can\'t change the plan.',
    'creative'=>'Creates proofs, uploads new versions and replies to feedback on every project.',
    'client'=>'Sees only their own company\'s work, comments, approves or asks for changes.',
];
const PFL_PERMS=[
    'view_dashboard'=>['owner','manager','creative','client'],
    'see_all_work'  =>['owner','manager','creative'],
    'edit_proofs'   =>['owner','manager','creative'],
    'delete_proofs' =>['owner','manager'],
    'review_proofs' =>['owner','manager','client'],
    'comment'       =>['owner','manager','creative','client'],
    'manage_projects'=>['owner','manager'],
    'manage_clients'=>['owner','manager'],
    'manage_team'   =>['owner','manager'],
    'view_billing'  =>['owner','manager'],
    'manage_billing'=>['owner'],
    'manage_settings'=>['owner'],
    'export'        =>['owner','manager'],
];
const PFL_PERM_LABELS=[
    'view_dashboard'=>'Dashboard and alerts','see_all_work'=>'See every client\'s work','edit_proofs'=>'Create proofs and upload versions',
    'delete_proofs'=>'Archive and delete proofs','review_proofs'=>'Approve or request changes','comment'=>'Comment on proofs',
    'manage_projects'=>'Create and edit projects','manage_clients'=>'Add client companies','manage_team'=>'Invite people and change roles',
    'view_billing'=>'See plan and invoices','manage_billing'=>'Change plan and billing','manage_settings'=>'Workspace settings','export'=>'Export approvals',
];
const PFL_STATUSES=['draft'=>'Draft','in_review'=>'In review','changes'=>'Changes requested','approved'=>'Approved','archived'=>'Archived'];
const PFL_KINDS=['design'=>'Design','web'=>'Web page','video'=>'Video','copy'=>'Copy','document'=>'Document'];
const PFL_COLORS=['#FF4D1F','#2D5BFF','#12805C','#9B51E0','#E0457B','#C98A00','#0E8A9A','#3A3530'];
const PFL_MIMES=['jpg|jpeg|jpe'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','webp'=>'image/webp','pdf'=>'application/pdf','mp4'=>'video/mp4'];
const PFL_PAGES=['pricing'=>'Pricing','compare'=>'Compare','for'=>'Who it\'s for','reviews'=>'Reviews','demo'=>'Book a demo','signup'=>'Start your free trial','login'=>'Log in','invite'=>'Join your team','app'=>'Workspace'];
const PFL_PRIVATE_PAGES=['signup','login','invite','app'];

require __DIR__.'/actions.php';
require __DIR__.'/admin.php';
require __DIR__.'/samples.php';
require __DIR__.'/sitemap.php';

/* ---------- Setup ---------- */
function pfl_tables(){
    global $wpdb;
    return ['activity'=>$wpdb->prefix.'pfl_activity','alerts'=>$wpdb->prefix.'pfl_alerts'];
}
register_activation_hook(__FILE__,function(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $t=pfl_tables(); $c=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$t['activity']} (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 ws bigint(20) unsigned NOT NULL,
 proof bigint(20) unsigned NOT NULL DEFAULT 0,
 user_id bigint(20) unsigned NOT NULL DEFAULT 0,
 kind varchar(20) NOT NULL,
 body text NOT NULL,
 version smallint(5) unsigned NOT NULL DEFAULT 0,
 internal tinyint(1) NOT NULL DEFAULT 0,
 pin varchar(16) NOT NULL DEFAULT '',
 created int(10) unsigned NOT NULL,
 PRIMARY KEY  (id),
 KEY proof (proof),
 KEY ws_created (ws,created)
) $c;");
    dbDelta("CREATE TABLE {$t['alerts']} (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 ws bigint(20) unsigned NOT NULL,
 user_id bigint(20) unsigned NOT NULL,
 kind varchar(20) NOT NULL,
 msg varchar(255) NOT NULL,
 url varchar(255) NOT NULL DEFAULT '',
 created int(10) unsigned NOT NULL,
 seen tinyint(1) NOT NULL DEFAULT 0,
 PRIMARY KEY  (id),
 KEY user_seen (user_id,seen),
 KEY ws (ws)
) $c;");
    add_role('pfl_member','Proofloft member',['read'=>true]);
    get_role('administrator')?->add_cap('pfl_support');
    foreach(PFL_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>'','comment_status'=>'closed']);
    }
    pfl_private_dir();
    pfl_register();
    flush_rewrite_rules();
    if(!wp_next_scheduled('pfl_daily'))wp_schedule_event(time()+600,'daily','pfl_daily');
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('pfl_daily');
    flush_rewrite_rules();
});

function pfl_register(){
    $private=['public'=>false,'show_ui'=>false,'rewrite'=>false,'query_var'=>false,'supports'=>['title','editor','author'],'delete_with_user'=>false];
    register_post_type('pfl_workspace',$private+['label'=>'Workspaces']);
    register_post_type('pfl_client',$private+['label'=>'Client companies']);
    register_post_type('pfl_project',$private+['label'=>'Projects']);
    register_post_type('pfl_proof',$private+['label'=>'Proofs']);
    register_post_type('pfl_review',$private+['label'=>'Reviews']);
    register_post_type('pfl_demo',$private+['label'=>'Demo calls']);
    add_rewrite_rule('^(compare|for)/([a-z0-9-]+)/?$','index.php?pagename=$matches[1]&pfl_topic=$matches[2]','top');
}
add_action('init','pfl_register');
add_filter('query_vars',fn($v)=>array_merge($v,['pfl_topic']));

/* Private uploads: proofs are served only through pfl_serve_asset() after a permission check. */
function pfl_private_dir(){
    $up=wp_upload_dir(null,false);
    $dir=trailingslashit($up['basedir']).'proofloft-private';
    if(!is_dir($dir))wp_mkdir_p($dir);
    if(!file_exists("$dir/.htaccess"))file_put_contents("$dir/.htaccess","<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
    if(!file_exists("$dir/index.php"))file_put_contents("$dir/index.php","<?php // Silence.\n");
    return $dir;
}

/* ---------- Small helpers ---------- */
function pfl_url($slug='',$args=[]){
    $base=$slug?home_url('/'.trim($slug,'/').'/'):home_url('/');
    $args=array_filter($args,fn($v)=>$v!==null&&$v!=='');
    return $args?add_query_arg(array_map(fn($v)=>is_string($v)?rawurlencode($v):$v,$args),$base):$base;
}
function pfl_app_url($view='dashboard',$args=[]){
    return pfl_url('app',($view==='dashboard'?[]:['view'=>$view])+$args);
}
function pfl_meta($post,$key,$default=''){
    $id=is_object($post)?$post->ID:(int)$post;
    $v=get_post_meta($id,'_pfl_'.$key,true);
    return ($v===''||$v===null)?$default:$v;
}
function pfl_set($id,$key,$value){ update_post_meta($id,'_pfl_'.$key,$value); }
function pfl_umeta($uid,$key,$default=''){
    $v=get_user_meta($uid,'pfl_'.$key,true);
    return $v===''?$default:$v;
}
function pfl_money($n){ return '$'.number_format((float)$n,((float)$n==floor((float)$n))?0:2); }
function pfl_query($key,$default=''){ return isset($_GET[$key])?sanitize_text_field(wp_unslash($_GET[$key])):$default; }
function pfl_post($key,$default=''){ return isset($_POST[$key])?sanitize_text_field(wp_unslash($_POST[$key])):$default; }
function pfl_post_text($key){ return isset($_POST[$key])?sanitize_textarea_field(wp_unslash($_POST[$key])):''; }
function pfl_is_sample($post){ return (bool)pfl_meta($post,'sample',0); }
function pfl_has_samples(){ return (bool)get_posts(['post_type'=>'pfl_workspace','post_status'=>'any','meta_key'=>'_pfl_sample','meta_value'=>1,'fields'=>'ids','numberposts'=>1]); }
function pfl_ago($ts){ return $ts>time()-60?'just now':sprintf('%s ago',human_time_diff($ts,time())); }
function pfl_date($ts,$format='j M'){ return $ts?wp_date($format,(int)$ts):''; }
function pfl_initials($name){
    $parts=preg_split('/\s+/',trim($name)); $i='';
    foreach(array_slice($parts,0,2) as $p)$i.=mb_strtoupper(mb_substr($p,0,1));
    return $i?:'?';
}
function pfl_user_name($uid){
    $u=get_userdata($uid);
    return $u?($u->display_name?:$u->user_login):'Someone';
}

/* ---------- Workspace, roles and permissions ---------- */
function pfl_ws($uid=null){
    $uid=$uid??get_current_user_id();
    if(!$uid)return null;
    $id=(int)get_user_meta($uid,'pfl_ws',true);
    $ws=$id?get_post($id):null;
    return ($ws&&$ws->post_type==='pfl_workspace'&&$ws->post_status==='publish')?$ws:null;
}
function pfl_role($uid=null){
    $uid=$uid??get_current_user_id();
    $r=get_user_meta($uid,'pfl_role',true);
    return isset(PFL_ROLES[$r])?$r:'';
}
function pfl_can($perm,$uid=null){
    $uid=$uid??get_current_user_id();
    if(!$uid||!pfl_ws($uid))return false;
    return in_array(pfl_role($uid),PFL_PERMS[$perm]??[],true);
}
function pfl_user_client($uid=null){ return (int)get_user_meta($uid??get_current_user_id(),'pfl_client',true); }
function pfl_members($ws,$roles=null){
    $ids=get_users(['meta_key'=>'pfl_ws','meta_value'=>is_object($ws)?$ws->ID:(int)$ws,'fields'=>'ID','orderby'=>'registered']);
    $out=[];
    foreach($ids as $id){ if(!$roles||in_array(pfl_role($id),$roles,true))$out[]=(int)$id; }
    return $out;
}
function pfl_member_of($uid,$ws){ return $uid&&(int)get_user_meta($uid,'pfl_ws',true)===(int)(is_object($ws)?$ws->ID:$ws); }
function pfl_in_ws($post,$ws){ return $post&&(int)pfl_meta($post,'ws')===(int)(is_object($ws)?$ws->ID:$ws); }
function pfl_seats_used($ws){ return count(pfl_members($ws,['owner','manager','creative'])); }
function pfl_clients($ws){
    return get_posts(['post_type'=>'pfl_client','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC','meta_key'=>'_pfl_ws','meta_value'=>$ws->ID]);
}
function pfl_projects($ws,$client=0){
    $mq=[['key'=>'_pfl_ws','value'=>$ws->ID]];
    if($client)$mq[]=['key'=>'_pfl_client','value'=>$client];
    return get_posts(['post_type'=>'pfl_project','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC','meta_query'=>$mq]);
}
/** Projects the current user may see. Clients only see their own company's. */
function pfl_visible_projects($ws,$uid=null){
    $uid=$uid??get_current_user_id();
    if(pfl_role($uid)==='client')return pfl_projects($ws,pfl_user_client($uid)?:-1);
    return pfl_projects($ws);
}

/* ---------- Plans and billing ---------- */
function pfl_plan($ws){ $p=pfl_meta($ws,'plan','studio'); return isset(PFL_PLANS[$p])?$p:'studio'; }
function pfl_plan_info($ws){ return PFL_PLANS[pfl_plan($ws)]; }
function pfl_price($plan,$cycle){ $m=PFL_PLANS[$plan]['month']; return $cycle==='year'?$m*10:$m; }
function pfl_sub_status($ws){
    $s=pfl_meta($ws,'status','trialing');
    if($s==='trialing'&&(int)pfl_meta($ws,'trial_ends',0)<time())return 'expired';
    if($s==='cancelled'&&(int)pfl_meta($ws,'renews',0)<time())return 'expired';
    return $s;
}
function pfl_trial_days_left($ws){ return max(0,(int)ceil(((int)pfl_meta($ws,'trial_ends',0)-time())/DAY_IN_SECONDS)); }
/** Read-only once a trial or a cancelled subscription has run out: people can still read, comment and approve, but not add work. */
function pfl_writable($ws){ return pfl_sub_status($ws)!=='expired'; }
function pfl_limit_ok($ws,$what){
    $info=pfl_plan_info($ws);
    if($what==='seats')return pfl_seats_used($ws)+count(array_filter(pfl_invites($ws),fn($i)=>$i['role']!=='client'))<$info['seats'];
    if($what==='clients')return !$info['clients']||count(pfl_clients($ws))<$info['clients'];
    return true;
}
/** Billing provider hook. Return a checkout URL to hand plan changes to Stripe, Paddle or another provider; empty means test mode. */
function pfl_checkout_url($ws,$plan,$cycle){ return (string)apply_filters('pfl_checkout_url','',$ws,$plan,$cycle); }
function pfl_test_billing(){ return (bool)apply_filters('pfl_test_billing',true); }
function pfl_add_invoice($ws,$plan,$cycle,$note=''){
    $inv=(array)pfl_meta($ws,'invoices',[]);
    $n=count($inv)+1;
    array_unshift($inv,['no'=>sprintf('PFL-%04d-%03d',$ws->ID,$n),'date'=>time(),'plan'=>$plan,'cycle'=>$cycle,'amount'=>pfl_price($plan,$cycle),'note'=>$note,'status'=>pfl_test_billing()?'Test, not charged':'Paid']);
    pfl_set($ws->ID,'invoices',array_slice($inv,0,24));
}

/* ---------- Invites ---------- */
function pfl_invites($ws){ return array_filter((array)pfl_meta($ws,'invites',[]),fn($i)=>is_array($i)&&($i['at']??0)>time()-14*DAY_IN_SECONDS); }

/* ---------- Proofs ---------- */
function pfl_proof_status($p){ $s=pfl_meta($p,'status','draft'); return isset(PFL_STATUSES[$s])?$s:'draft'; }
function pfl_versions($p){ $v=pfl_meta($p,'versions',[]); return is_array($v)?$v:[]; }
function pfl_current_version($p){ $v=pfl_versions($p); return $v?end($v):null; }
function pfl_proof_client($p){ return (int)pfl_meta(pfl_meta($p,'project',0),'client',0); }
/** Can this user open the proof at all? */
function pfl_can_see_proof($p,$uid=null){
    $uid=$uid??get_current_user_id();
    $ws=pfl_ws($uid);
    if(!$ws||!$p||$p->post_type!=='pfl_proof'||!pfl_in_ws($p,$ws))return false;
    if(pfl_can('see_all_work',$uid))return true;
    return pfl_role($uid)==='client'&&pfl_proof_client($p)===pfl_user_client($uid)&&!in_array(pfl_proof_status($p),['draft','archived'],true);
}
function pfl_proofs($ws,$args=[]){
    $mq=[['key'=>'_pfl_ws','value'=>$ws->ID]];
    $projects=$args['projects']??null;
    if($projects!==null)$mq[]=['key'=>'_pfl_project','value'=>$projects?:[-1],'compare'=>'IN'];
    if(!empty($args['status']))$mq[]=['key'=>'_pfl_status','value'=>(array)$args['status'],'compare'=>'IN'];
    if(!empty($args['assignee']))$mq[]=['key'=>'_pfl_assignee','value'=>$args['assignee']];
    $q=['post_type'=>'pfl_proof','post_status'=>'publish','numberposts'=>$args['limit']??-1,'meta_query'=>$mq,'orderby'=>'modified','order'=>'DESC'];
    if(!empty($args['search']))$q['s']=$args['search'];
    return get_posts($q);
}
/** Proofs the current user may see, with the client-side filter applied. */
function pfl_visible_proofs($ws,$args=[]){
    $uid=get_current_user_id();
    if(pfl_role($uid)==='client'){
        $args['projects']=wp_list_pluck(pfl_visible_projects($ws,$uid),'ID');
        $allowed=['in_review','changes','approved'];
        $args['status']=empty($args['status'])?$allowed:array_values(array_intersect((array)$args['status'],$allowed));
        if(!$args['status'])return [];
    }
    return pfl_proofs($ws,$args);
}
function pfl_asset_url($p,$n){ return pfl_url('app',['asset'=>$p->ID,'v'=>(int)$n]); }

/* ---------- Activity ---------- */
function pfl_log($ws,$proof,$kind,$body,$version=0,$internal=0,$uid=null,$pin='',$when=null){
    global $wpdb;
    $wpdb->insert(pfl_tables()['activity'],['ws'=>is_object($ws)?$ws->ID:(int)$ws,'proof'=>(int)$proof,'user_id'=>$uid??get_current_user_id(),'kind'=>$kind,'body'=>$body,'version'=>(int)$version,'internal'=>$internal?1:0,'pin'=>$pin,'created'=>$when??time()]);
    if($when)return;
    if($proof)wp_update_post(['ID'=>(int)$proof]); // bumps modified date for sorting
}
function pfl_activity_for_proof($proof,$include_internal){
    global $wpdb; $t=pfl_tables()['activity'];
    $sql=$wpdb->prepare("SELECT * FROM $t WHERE proof=%d".($include_internal?'':' AND internal=0').' ORDER BY id ASC',$proof);
    return $wpdb->get_results($sql);
}
function pfl_recent_activity($ws,$limit=12){
    global $wpdb; $t=pfl_tables()['activity'];
    $uid=get_current_user_id();
    $rows=$wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE ws=%d ORDER BY id DESC LIMIT %d",$ws->ID,$limit*4));
    $out=[];
    foreach($rows as $r){
        if($r->proof){ $p=get_post($r->proof); if(!pfl_can_see_proof($p,$uid))continue; }
        if($r->internal&&pfl_role($uid)==='client')continue;
        $out[]=$r; if(count($out)>=$limit)break;
    }
    return $out;
}

/* ---------- Alerts ---------- */
function pfl_alert($ws,$uids,$kind,$msg,$url=''){
    global $wpdb;
    $t=pfl_tables()['alerts']; $me=get_current_user_id();
    foreach(array_unique(array_map('intval',(array)$uids)) as $uid){
        if(!$uid||$uid===$me||!pfl_member_of($uid,$ws))continue;
        $wpdb->insert($t,['ws'=>is_object($ws)?$ws->ID:(int)$ws,'user_id'=>$uid,'kind'=>$kind,'msg'=>mb_substr($msg,0,250),'url'=>$url,'created'=>time()]);
        if(pfl_umeta($uid,'mail','1')==='1'&&!pfl_is_sample($ws)){
            $u=get_userdata($uid);
            if($u)wp_mail($u->user_email,'[Proofloft] '.$msg,$msg."\n\n".($url?:pfl_app_url())."\n\nYou can turn these emails off in Settings.");
        }
    }
}
function pfl_unread($uid=null){
    global $wpdb;
    return (int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.pfl_tables()['alerts'].' WHERE user_id=%d AND seen=0',$uid??get_current_user_id()));
}
function pfl_alerts($uid=null,$limit=40){
    global $wpdb;
    return $wpdb->get_results($wpdb->prepare('SELECT * FROM '.pfl_tables()['alerts'].' WHERE user_id=%d ORDER BY id DESC LIMIT %d',$uid??get_current_user_id(),$limit));
}
/** Agency people who follow a proof: its creator, its assignee, and the owner and managers. */
function pfl_proof_team($p){
    $ws=pfl_meta($p,'ws');
    return array_unique(array_merge([(int)$p->post_author,(int)pfl_meta($p,'assignee',0)],pfl_members($ws,['owner','manager'])));
}
function pfl_proof_clients($p){
    $client=pfl_proof_client($p);
    return array_values(array_filter(pfl_members(pfl_meta($p,'ws'),['client']),fn($u)=>pfl_user_client($u)===$client));
}

/* Daily: due-soon reminders and trial endings. */
add_action('pfl_daily',function(){
    $soon=get_posts(['post_type'=>'pfl_proof','post_status'=>'publish','numberposts'=>200,'meta_query'=>[['key'=>'_pfl_status','value'=>['in_review','changes'],'compare'=>'IN'],['key'=>'_pfl_due','value'=>[time(),time()+DAY_IN_SECONDS],'compare'=>'BETWEEN','type'=>'NUMERIC']]]);
    foreach($soon as $p){
        $ws=pfl_meta($p,'ws'); $url=pfl_app_url('proof',['id'=>$p->ID]);
        if(pfl_proof_status($p)==='in_review')pfl_alert($ws,pfl_proof_clients($p),'due',sprintf('"%s" needs your review by tomorrow',$p->post_title),$url);
        else pfl_alert($ws,[(int)pfl_meta($p,'assignee',0)?:$p->post_author],'due',sprintf('Changes to "%s" are due tomorrow',$p->post_title),$url);
    }
    $trials=get_posts(['post_type'=>'pfl_workspace','post_status'=>'publish','numberposts'=>200,'meta_query'=>[['key'=>'_pfl_status','value'=>'trialing'],['key'=>'_pfl_trial_ends','value'=>[time()+2*DAY_IN_SECONDS,time()+3*DAY_IN_SECONDS],'compare'=>'BETWEEN','type'=>'NUMERIC']]]);
    foreach($trials as $ws)pfl_alert($ws,pfl_members($ws,['owner']),'billing','Your Proofloft trial ends in 3 days. Pick a plan to keep adding work.',pfl_app_url('billing'));
});

/* ---------- Access: members never see wp-admin ---------- */
add_action('admin_init',function(){
    if(wp_doing_ajax()||current_user_can('edit_posts'))return;
    if(pfl_ws()){ wp_safe_redirect(pfl_app_url()); exit; }
});
add_filter('show_admin_bar',fn($show)=>current_user_can('edit_posts')?$show:false);
add_filter('login_redirect',function($to,$req,$user){
    return ($user instanceof WP_User&&!user_can($user,'edit_posts')&&pfl_ws($user->ID))?pfl_app_url():$to;
},10,3);

/* ---------- Clean-up when a member or a workspace is deleted ---------- */
add_action('delete_user',function($uid){
    global $wpdb;
    $wpdb->delete(pfl_tables()['alerts'],['user_id'=>$uid]);
    // Unassign them from proofs so nothing points at a missing person.
    foreach(get_posts(['post_type'=>'pfl_proof','post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_pfl_assignee','meta_value'=>$uid]) as $id)pfl_set($id,'assignee',0);
});
add_action('before_delete_post',function($id){
    global $wpdb;
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='pfl_proof'){
        $wpdb->delete(pfl_tables()['activity'],['proof'=>$id]);
        foreach(pfl_versions($p) as $v){ if(!empty($v['file']))pfl_delete_file($v['file']); }
    }
    if($p->post_type==='pfl_workspace'){
        foreach(['pfl_proof','pfl_project','pfl_client'] as $type){
            foreach(get_posts(['post_type'=>$type,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_pfl_ws','meta_value'=>$id]) as $child)wp_delete_post($child,true);
        }
        $wpdb->delete(pfl_tables()['activity'],['ws'=>$id]);
        $wpdb->delete(pfl_tables()['alerts'],['ws'=>$id]);
    }
});
function pfl_delete_file($rel){
    $path=pfl_private_dir().'/'.basename($rel);
    if(is_file($path))wp_delete_file($path);
}

/* ---------- Search visibility ---------- */
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page'){
        $ids=[];
        foreach(PFL_PRIVATE_PAGES as $slug){ $pg=get_page_by_path($slug); if($pg)$ids[]=$pg->ID; }
        $args['post__not_in']=array_merge($args['post__not_in']??[],$ids);
    }
    return $args;
},10,2);
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_action('init',function(){
    if(class_exists('PFL_Sitemap'))wp_register_sitemap_provider('proofloft',new PFL_Sitemap());
},20);
