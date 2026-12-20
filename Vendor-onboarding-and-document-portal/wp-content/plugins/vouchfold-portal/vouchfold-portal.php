<?php
/*
Plugin Name: Vouchfold Portal
Description: Vendor onboarding and document portal for small and mid-sized businesses: workspaces, role permissions, onboarding checklists, a private vendor portal for company details, document uploads, e-signatures and kickoff calls, document review with expiry tracking, alerts, demo booking and a plan structure ready for billing.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: vouchfold
*/
defined('ABSPATH') || exit;

const VF_INDUSTRIES=[
    'hospitality'=>['Restaurants & hospitality','utensils'],
    'construction'=>['Construction & property','hard-hat'],
    'manufacturing'=>['Manufacturing & wholesale','factory'],
    'healthcare'=>['Clinics & healthcare','stethoscope'],
    'retail'=>['Retail & e-commerce','store'],
    'services'=>['Agencies & professional services','briefcase'],
    'logistics'=>['Logistics & distribution','truck'],
    'nonprofit'=>['Nonprofits & schools','landmark'],
];
// Workspace role => [label, what it is for, permissions].
const VF_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its checklists.',['vendor.view_all','vendor.invite','vendor.edit','doc.review','vendor.approve','vendor.delete','packet.edit','team.manage','settings.edit','reports.export','billing.manage']],
    'admin'=>['Admin','Reviews and approves vendors, edits checklists and manages the team.',['vendor.view_all','vendor.invite','vendor.edit','doc.review','vendor.approve','vendor.delete','packet.edit','team.manage','settings.edit','reports.export']],
    'reviewer'=>['Reviewer','Checks documents and approves vendors.',['vendor.view_all','vendor.invite','vendor.edit','doc.review','vendor.approve']],
    'requester'=>['Requester','Invites vendors they work with and follows their progress.',['vendor.view_own','vendor.invite']],
];
const VF_PERMISSIONS=[
    'vendor.view_own'=>'See the vendors they invited',
    'vendor.view_all'=>'See every vendor and document',
    'vendor.invite'=>'Invite vendors and send reminders',
    'vendor.edit'=>'Edit any vendor\'s details and payment terms',
    'doc.review'=>'Approve or reject documents',
    'vendor.approve'=>'Approve, reject or reopen vendors',
    'vendor.delete'=>'Archive and delete vendors',
    'packet.edit'=>'Edit onboarding checklists',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace and portal settings',
    'reports.export'=>'Export vendors and documents',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices. "price_year" is the monthly price when billed yearly. 0 means no limit.
const VF_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'vendors'=>15,'seats'=>2,'packets'=>1,'reminders'=>false,'export'=>false,'kickoff'=>false,'branding'=>false,
        'blurb'=>'For a first batch of vendors moving off email attachments.',
        'features'=>['Up to 15 vendors','2 teammates','1 onboarding checklist','Private vendor portal with uploads and e-signatures','Document review and expiry dates']],
    'growth'=>['name'=>'Growth','price'=>49,'price_year'=>39,'vendors'=>200,'seats'=>10,'packets'=>0,'reminders'=>true,'export'=>true,'kickoff'=>true,'branding'=>false,
        'blurb'=>'For a business onboarding vendors every week.',
        'features'=>['Up to 200 vendors','10 teammates','Unlimited checklists','Automatic expiry and follow-up reminders','Kickoff calls booked in the portal','CSV export for your accounting software']],
    'scale'=>['name'=>'Scale','price'=>129,'price_year'=>103,'vendors'=>0,'seats'=>40,'packets'=>0,'reminders'=>true,'export'=>true,'kickoff'=>true,'branding'=>true,
        'blurb'=>'For multi-site teams with a big, changing supplier list.',
        'features'=>['Everything in Growth','Unlimited vendors','40 teammates','Your brand color and welcome note in the portal','Priority support']],
];
const VF_TRIAL_DAYS=14;
const VF_TRIAL_PLAN='growth';
const VF_STATES=['invited'=>'Invited','started'=>'In progress','submitted'=>'In review','changes'=>'Changes requested','approved'=>'Approved','rejected'=>'Rejected','archived'=>'Archived'];
const VF_OPEN_STATES=['invited','started','changes'];
const VF_DOC_STATES=['missing'=>'Not sent','uploaded'=>'To review','approved'=>'Approved','rejected'=>'Needs a new file','expired'=>'Expired'];
// Requirement types a checklist can include. "sign" items are agreements signed in the portal; the rest are uploads.
const VF_DOC_TYPES=[
    'w9'=>['label'=>'Form W-9','kind'=>'upload','expires'=>false,'icon'=>'file-text','hint'=>'A signed IRS Form W-9 with your legal name and taxpayer ID number.'],
    'coi'=>['label'=>'Certificate of insurance','kind'=>'upload','expires'=>true,'icon'=>'shield-check','hint'=>'A current certificate of liability insurance (often an ACORD 25) that lists us as certificate holder.'],
    'license'=>['label'=>'Business license','kind'=>'upload','expires'=>true,'icon'=>'badge-check','hint'=>'The state, county or city license for the work you do.'],
    'bank'=>['label'=>'Bank letter or voided check','kind'=>'upload','expires'=>false,'icon'=>'landmark','hint'=>'A bank letter or voided check for the account you entered under payment details.'],
    'w8ben'=>['label'=>'Form W-8BEN or W-8BEN-E','kind'=>'upload','expires'=>true,'icon'=>'globe','hint'=>'For businesses and people outside the US, in place of a W-9.'],
    'safety'=>['label'=>'Safety program or training cards','kind'=>'upload','expires'=>true,'icon'=>'hard-hat','hint'=>'Your written safety program, or training cards for the crew who will be on site.'],
    'food'=>['label'=>'Food safety certificate','kind'=>'upload','expires'=>true,'icon'=>'utensils','hint'=>'Your latest food safety audit or certificate.'],
    'security'=>['label'=>'Security questionnaire','kind'=>'upload','expires'=>false,'icon'=>'lock','hint'=>'Your completed security questionnaire or a recent audit report.'],
    'nda'=>['label'=>'Mutual NDA','kind'=>'sign','expires'=>false,'icon'=>'signature','hint'=>'Read and sign in the portal. No printing needed.'],
    'code'=>['label'=>'Supplier code of conduct','kind'=>'sign','expires'=>false,'icon'=>'pen-line','hint'=>'Read and sign in the portal. No printing needed.'],
];
const VF_AGREEMENTS=[
    'nda'=>"Each party may share confidential information with the other while working together, such as prices, menus, plans, customer lists and designs. Each party will use the other's confidential information only to do business together, will protect it with the same care it uses for its own, and will share it only with people who need it for that work and are bound by similar duties. This does not cover information that is public, was already known, or is independently developed. Either party may end this agreement by notice; the duty of confidentiality lasts for two years after the last disclosure. Signing below means you agree on behalf of your company.",
    'code'=>"We work with suppliers who treat people, customers and the law fairly. You agree to pay your workers at least the legal minimum wage and overtime, keep a safe workplace, never use forced or child labor, follow anti-bribery and anti-corruption laws, keep accurate books, protect our data and tell us about any conflict of interest. You will tell us promptly if you can no longer meet this code, and you allow us to ask for reasonable evidence that you do. Signing below means you agree on behalf of your company.",
];
// Ready-made checklists. A new workspace gets three of them, chosen by its industry.
const VF_PACKETS=[
    'supplier'=>['name'=>'Goods supplier','desc'=>'Suppliers who deliver products to you.','items'=>['w9','coi','bank','code']],
    'contractor'=>['name'=>'On-site contractor','desc'=>'Crews who work at your sites.','items'=>['w9','coi','license','safety','bank','nda']],
    'software'=>['name'=>'Software or data vendor','desc'=>'Tools that will see your data.','items'=>['w9','security','nda','bank']],
    'food'=>['name'=>'Food supplier','desc'=>'Produce, meat, dairy, bakery and drinks.','items'=>['w9','coi','food','bank','code']],
    'consultant'=>['name'=>'Freelancer or consultant','desc'=>'People and small firms paid for services.','items'=>['w9','nda','bank']],
    'intl'=>['name'=>'International vendor','desc'=>'Vendors based outside the US.','items'=>['w8ben','bank','nda']],
];
const VF_INDUSTRY_PACKETS=[
    'hospitality'=>['food','contractor','consultant'],'construction'=>['contractor','supplier','consultant'],
    'manufacturing'=>['supplier','contractor','intl'],'healthcare'=>['supplier','software','contractor'],
    'retail'=>['supplier','intl','consultant'],'services'=>['consultant','software','intl'],
    'logistics'=>['contractor','supplier','software'],'nonprofit'=>['consultant','supplier','contractor'],
];
const VF_ENTITIES=['llc'=>'LLC','corp'=>'Corporation','scorp'=>'S corporation','partnership'=>'Partnership','sole'=>'Sole proprietor or individual','nonprofit'=>'Nonprofit','foreign'=>'Foreign entity'];
const VF_TERMS=['due'=>'Due on receipt','net15'=>'Net 15','net30'=>'Net 30','net45'=>'Net 45','net60'=>'Net 60'];
const VF_UPLOAD_TYPES=['pdf'=>'application/pdf','jpg|jpeg'=>'image/jpeg','png'=>'image/png','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document','xlsx'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
const VF_MAX_UPLOAD=10485760;
const VF_KICK_TIMES=['08:30','09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00'];
const VF_KICK_DAYS=14;
const VF_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const VF_COLORS=['#2747E6','#0E7C66','#B4472E','#7A3FD1','#C2410C','#0F6E8C','#1F2937'];
const VF_DEMO_DAYS=21;
const VF_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const VF_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare vendor onboarding tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Vendor onboarding guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function vf_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'vouchfold','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('vf_org',['label'=>'Workspaces']+$hidden);
    register_post_type('vf_vendor',['label'=>'Vendors','delete_with_user'=>false]+$hidden);
    register_post_type('vf_doc',['label'=>'Documents']+$hidden);
    register_post_type('vf_alert',['label'=>'Alerts']+$hidden);
    register_post_type('vf_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?vf_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?vf_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?vf_app=$matches[1]&vf_id=$matches[2]','top');
    add_rewrite_rule('^portal/([A-Za-z0-9]{32})/?$','index.php?vf_portal=$matches[1]','top');
    add_rewrite_rule('^portal/([A-Za-z0-9]{32})/file/([0-9]+)/?$','index.php?vf_portal=$matches[1]&vf_file=$matches[2]','top');
}
add_action('init','vf_register');
add_filter('query_vars',fn($v)=>array_merge($v,['vf_app','vf_id','vf_portal','vf_file']));

register_activation_hook(__FILE__,function(){
    vf_register();
    add_role('vf_member','Vouchfold member',['read'=>true]);
    foreach(VF_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(VF_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    vf_storage_dir();
    if(!wp_next_scheduled('vf_hourly'))wp_schedule_event(time()+300,'hourly','vf_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('vf_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(vf_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?vf_app_url():$to,10,3);

/* URLs and request helpers */
function vf_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function vf_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url($path));
}
function vf_portal_url($vendor,$args=[]){
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url('/portal/'.vf_meta($vendor,'token').'/'));
}
function vf_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function vf_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function vf_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function vf_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v):[];
}
function vf_num($v,$min=0,$max=1e9){
    $n=is_numeric($v)?(float)$v:0.0;
    return max($min,min($max,round($n,2)));
}

/* Storage */
function vf_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_vf_'.$key,true); }
function vf_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_vf_'.$key,is_string($value)?wp_slash($value):$value); }
function vf_posts($type,$org,$args=[]){
    $meta=[['key'=>'_vf_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'vf_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function vf_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'vf_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    vf_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)vf_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function vf_get($type,$id,$org=null){
    $org??=vf_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='vf_'.$type && (int)vf_meta($p,'org')===(int)$org) ? $p : null;
}
function vf_history($post,$text,$uid=0,$who=''){
    add_post_meta(is_object($post)?$post->ID:$post,'_vf_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>$uid,'who'=>$who]);
}
function vf_events($post){
    $e=get_post_meta(is_object($post)?$post->ID:$post,'_vf_event');
    return array_reverse(is_array($e)?$e:[]);
}

/* Workspace, membership and permissions */
// Raw title: get_the_title() would prefix private posts with "Private:".
// Plain text: titles are saved with & as &amp;, which would show up in CSV exports, emails and initials. Escape on output.
function vf_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }
function vf_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'vf_org',true):0;
    return $org && get_post_type($org)==='vf_org' ? $org : 0;
}
function vf_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'vf_role',true);
    return isset(VF_ROLES[$r])?$r:'requester';
}
function vf_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !vf_org($uid))return false;
    return in_array($perm,VF_ROLES[vf_role($uid)][2],true);
}
function vf_members($org){
    return get_users(['meta_key'=>'vf_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function vf_oset($org,$key,$default=''){
    $v=vf_meta($org,$key);
    return $v===''?$default:$v;
}
// Who may open a vendor: everyone with view_all, or the person who invited it.
function vf_can_see($vendor,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$vendor || (int)vf_meta($vendor,'org')!==vf_org($uid))return false;
    if(vf_can('vendor.view_all',$uid))return true;
    return vf_can('vendor.view_own',$uid) && (int)$vendor->post_author===(int)$uid;
}
// The person who invited a vendor doesn't approve it too, unless nobody else in the workspace can.
function vf_can_approve($vendor,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!vf_can_see($vendor,$uid) || !vf_can('vendor.approve',$uid))return false;
    if((int)$vendor->post_author!==(int)$uid)return true;
    foreach(vf_members(vf_org($uid)) as $m)if($m->ID!==(int)$uid && vf_can('vendor.approve',$m->ID))return false;
    return true;
}
function vf_visible_vendors($org,$uid=0,$args=[]){
    $uid=$uid?:get_current_user_id();
    if(!vf_can('vendor.view_all',$uid))$args['author']=(int)$uid;
    return vf_posts('vendor',$org,$args);
}
function vf_workspace_defaults(){
    return ['remind_days'=>30,'nudge'=>1,'kick_on'=>1,'kick_len'=>30,'kick_days'=>['Tue','Wed','Thu'],'kick_times'=>['10:00','11:00','14:00','15:30'],
        'categories'=>['Supplies','Services','Food & drink','Maintenance','Software','Professional services'],'terms'=>'net30','color'=>VF_COLORS[0],'welcome'=>''];
}
function vf_create_org($name,$owner,$industry,$extra=[]){
    $org=vf_insert('org',0,$name,$extra+vf_workspace_defaults()+['industry'=>$industry]);
    vf_set($org,'org',$org);
    vf_set($org,'plan',VF_TRIAL_PLAN);
    vf_set($org,'cycle','month');
    vf_set($org,'status','trialing');
    vf_set($org,'trial_ends',gmdate('Y-m-d',time()+VF_TRIAL_DAYS*DAY_IN_SECONDS));
    vf_set($org,'invoices',[]);
    $packets=[];
    foreach(VF_INDUSTRY_PACKETS[$industry]??['supplier','contractor','consultant'] as $key)$packets[$key]=vf_packet_from_preset($key);
    vf_set($org,'packets',$packets);
    update_user_meta($owner,'vf_org',$org);
    update_user_meta($owner,'vf_role','owner');
    return $org;
}

/* Checklists ("packets"). Each item is a requirement: a document to upload or an agreement to sign. */
function vf_item($key,$required=true,$label='',$expires=null){
    $t=VF_DOC_TYPES[$key]??null;
    if($t)return ['key'=>$key,'label'=>$t['label'],'kind'=>$t['kind'],'expires'=>$t['expires'],'required'=>(bool)$required,'icon'=>$t['icon'],'hint'=>$t['hint']];
    return ['key'=>$key,'label'=>$label,'kind'=>'upload','expires'=>(bool)$expires,'required'=>(bool)$required,'icon'=>'file','hint'=>'Upload the file your contact asked for.'];
}
function vf_packet_from_preset($key){
    $p=VF_PACKETS[$key];
    return ['name'=>$p['name'],'desc'=>$p['desc'],'items'=>array_map(fn($k)=>vf_item($k),$p['items'])];
}
function vf_packets($org){
    $p=vf_meta($org,'packets');
    return is_array($p)?$p:[];
}
function vf_items($vendor){
    $i=vf_meta($vendor,'items');
    return is_array($i)?$i:[];
}

/* Documents. Every upload or signature is a vf_doc; the newest one for an item is that item's current state. */
function vf_docs($vendor){
    return vf_posts('doc',vf_meta($vendor,'org'),['meta_query'=>[['key'=>'_vf_vendor','value'=>is_object($vendor)?$vendor->ID:(int)$vendor]]]);
}
function vf_current_docs($vendor){
    $out=[];
    foreach(vf_docs($vendor) as $d){
        $k=vf_meta($d,'item');
        if(!isset($out[$k]))$out[$k]=$d;
    }
    return $out;
}
function vf_doc_state($doc){
    return $doc?(string)vf_meta($doc,'state'):'missing';
}
// Approved, with an expiry date inside the reminder window.
function vf_doc_expiring($doc,$org){
    if(!$doc || vf_doc_state($doc)!=='approved' || !vf_meta($doc,'expires'))return false;
    $days=vf_days_until(vf_meta($doc,'expires'));
    return $days!==null && $days>=0 && $days<=(int)vf_oset($org,'remind_days',30);
}
// Where a vendor's checklist stands. "ready" means everything required has been sent or signed.
function vf_progress($vendor){
    $items=vf_items($vendor);
    $docs=vf_current_docs($vendor);
    $need=0;$sent=0;$approved=0;$review=0;$rejected=0;$expired=0;
    foreach($items as $it){
        $st=vf_doc_state($docs[$it['key']]??null);
        if($st==='uploaded')$review++;
        if($st==='rejected')$rejected++;
        if($st==='expired')$expired++;
        if(!$it['required'])continue;
        $need++;
        if(in_array($st,['uploaded','approved'],true))$sent++;
        if($st==='approved')$approved++;
    }
    $profile=vf_profile_done($vendor);
    $total=$need+1;
    $done=$sent+($profile?1:0);
    return ['need'=>$need,'sent'=>$sent,'approved'=>$approved,'review'=>$review,'rejected'=>$rejected,'expired'=>$expired,'profile'=>$profile,
        'pct'=>$total?(int)round($done/$total*100):100,'ready'=>$profile && $sent>=$need,'all_approved'=>$profile && $approved>=$need];
}
const VF_PROFILE_FIELDS=['legal_name','entity','tax_kind','tax_last4','address1','city','addr_state','zip','country','phone','remit_email'];
function vf_profile_done($vendor){
    foreach(VF_PROFILE_FIELDS as $k)if((string)vf_meta($vendor,$k)==='')return false;
    if(vf_meta($vendor,'country')==='US' && (string)vf_meta($vendor,'routing')==='')return false;
    return (string)vf_meta($vendor,'acct_last4')!=='';
}
// ABA routing numbers carry a check digit: 3·d1 + 7·d2 + d3 + 3·d4 ... must be a multiple of 10.
function vf_routing_ok($r){
    if(!preg_match('/^\d{9}$/',$r))return false;
    $w=[3,7,1,3,7,1,3,7,1];$s=0;
    for($i=0;$i<9;$i++)$s+=$w[$i]*(int)$r[$i];
    return $s%10===0;
}

/* Private file storage. Files live under uploads/vouchfold-private, which the web server refuses to serve; downloads go through vf_send_file(). */
function vf_storage_dir($sub=''){
    $base=trailingslashit(wp_upload_dir(null,false)['basedir']).'vouchfold-private';
    if(!is_dir($base)){
        wp_mkdir_p($base);
    }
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
function vf_upload_limit(){ return (int)min(VF_MAX_UPLOAD,wp_max_upload_size()); }
function vf_file_size_label($bytes){
    $b=(int)$bytes;
    if($b>=1048576)return rtrim(rtrim(number_format($b/1048576,1),'0'),'.').' MB';
    return max(1,(int)round($b/1024)).' KB';
}
function vf_send_file($doc){
    $rel=(string)vf_meta($doc,'file');
    $path=vf_storage_dir().'/'.$rel;
    if($rel==='' || str_contains($rel,'..') || !is_file($path))wp_die('This file is no longer available.','Not found',404);
    $name=sanitize_file_name((string)vf_meta($doc,'filename'))?:'document';
    $mime=(string)vf_meta($doc,'mime')?:'application/octet-stream';
    nocache_headers();
    header('Content-Type: '.$mime);
    header('X-Content-Type-Options: nosniff');
    header('Content-Security-Policy: default-src \'none\'; sandbox');
    $inline=in_array($mime,['application/pdf','image/jpeg','image/png'],true) && vf_query('dl')!=='1';
    header('Content-Disposition: '.($inline?'inline':'attachment').'; filename="'.$name.'"');
    header('Content-Length: '.filesize($path));
    readfile($path);
    exit;
}

/* Plans and billing */
function vf_plan($org){
    $p=vf_meta($org,'plan');
    return isset(VF_PLANS[$p])?$p:'starter';
}
function vf_limit($org,$key){ return VF_PLANS[vf_plan($org)][$key]; }
function vf_pending_invites($org){
    $inv=vf_meta($org,'invites');
    return is_array($inv)?$inv:[];
}
function vf_seats_used($org){ return count(vf_members($org))+count(vf_pending_invites($org)); }
function vf_vendor_count($org){
    return count(vf_posts('vendor',$org,['fields'=>'ids','meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]));
}
function vf_price($plan,$cycle){ return (float)($cycle==='year'?VF_PLANS[$plan]['price_year']:VF_PLANS[$plan]['price']); }
function vf_charge($plan,$cycle){ return round(vf_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls vf_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function vf_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('vouchfold_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=vf_now();
    vf_set($org,'plan',$plan);
    vf_set($org,'cycle',$cycle);
    vf_set($org,'status',$plan==='starter'?'free':'active');
    vf_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    delete_post_meta($org,'_vf_cancel_at');
    if($plan!=='starter'){
        $inv=(array)vf_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>vf_charge($plan,$cycle),'number'=>'VF-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        vf_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('vouchfold_plan_changed',$org,$plan,$cycle);
    return '';
}
function vf_status_label($org){
    $status=vf_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.vf_date_label(vf_meta($org,'trial_ends'));
    if(vf_meta($org,'cancel_at'))return 'Cancels '.vf_date_label(vf_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.vf_date_label(vf_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates */
function vf_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function vf_today(){ return vf_now()->format('Y-m-d'); }
function vf_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function vf_date_label($date,$fmt='M j'){
    $d=vf_date((string)$date);
    return $d?$d->format($fmt):'';
}
function vf_days_until($date){
    $d=vf_date((string)$date);
    if(!$d)return null;
    return (int)vf_now()->setTime(0,0)->diff($d)->format('%r%a');
}
function vf_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function vf_money($n){
    $n=(float)$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),floor($n)!=$n?2:0);
}
function vf_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}

/* Alerts. Each alert has an audience: everyone, reviewers, admins, billing, one person, or "vendor" (reviewers plus whoever invited that vendor). */
function vf_alert($org,$kind,$text,$aud='all',$extra=[]){
    if(isset($extra['vendor']) && !isset($extra['owner']))$extra['owner']=(int)get_post_field('post_author',(int)$extra['vendor']);
    return vf_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function vf_alert_visible($a,$uid){
    $aud=(string)vf_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return vf_can('team.manage',$uid);
    if($aud==='billing')return vf_can('billing.manage',$uid);
    if($aud==='reviewers')return vf_can('doc.review',$uid);
    if($aud==='vendor')return vf_can('doc.review',$uid) || vf_can('vendor.view_all',$uid) || (int)vf_meta($a,'owner')===(int)$uid;
    return false;
}
function vf_alerts($org,$uid,$limit=30){
    $out=[];
    foreach(vf_posts('alert',$org,['numberposts'=>250]) as $a){
        if(vf_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function vf_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'vf_seen_alert',true);
    return count(array_filter(vf_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function vf_mail($to,$subject,$text,$link='',$from_org=0){
    if(!$to || str_ends_with($to,'.invalid'))return;
    $prefix=$from_org?vf_name($from_org):'Vouchfold';
    wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent with Vouchfold");
}
// Email the people who review a vendor, plus whoever invited it, if they asked for emails.
function vf_mail_team($vendor,$subject,$text){
    $org=(int)vf_meta($vendor,'org');
    foreach(vf_members($org) as $m){
        if(get_user_meta($m->ID,'vf_mute',true))continue;
        if(vf_can('doc.review',$m->ID) || (int)$vendor->post_author===$m->ID)vf_mail($m->user_email,$subject,$text,vf_app_url('vendor',$vendor->ID));
    }
}

/* Slots. Each kickoff or demo time is one option row. add_option() isn't safe here: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function vf_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function vf_slot_key($org,$date,$time){ return 'vf_kick_'.(int)$org.'_'.$date.'_'.str_replace(':','',$time); }
function vf_kick_ok($org,$date,$time){
    $d=vf_date($date);
    if(!$d || !in_array($time,(array)vf_oset($org,'kick_times',[]),true) || !in_array($d->format('D'),(array)vf_oset($org,'kick_days',[]),true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>vf_now()->modify('+3 hours') && $start<=vf_now()->modify('+'.VF_KICK_DAYS.' days');
}
function vf_kick_calendar($org,$except=''){
    $out=[];
    $d=vf_now()->setTime(0,0);
    for($i=0;$i<=VF_KICK_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(!in_array($day->format('D'),(array)vf_oset($org,'kick_days',[]),true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter((array)vf_oset($org,'kick_times',[]),function($t) use($org,$ymd,$except){
            if(!vf_kick_ok($org,$ymd,$t))return false;
            $taken=(int)get_option(vf_slot_key($org,$ymd,$t));
            return !$taken || $except===$ymd.' '.$t;
        }));
    }
    return $out;
}
function vf_demo_ok($date,$time){
    $d=vf_date($date);
    if(!$d || !in_array($time,VF_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>vf_now()->modify('+2 hours') && $start<=vf_now()->modify('+'.VF_DEMO_DAYS.' days');
}
function vf_demo_taken($date,$time){ return (bool)get_option('vf_demo_'.$date.'_'.str_replace(':','',$time)); }
function vf_demo_calendar(){
    $out=[];
    $d=vf_now()->setTime(0,0);
    for($i=0;$i<=VF_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(VF_DEMO_TIMES,fn($t)=>vf_demo_ok($ymd,$t) && !vf_demo_taken($ymd,$t)));
    }
    return $out;
}

/* Sweeps: expire documents, warn before expiry, nudge vendors who haven't finished, flag overdue invites,
 * end trials and cancelled plans. Runs hourly and whenever an app screen loads. */
function vf_sweep_org($org,$force=false){
    if(!$force && get_transient('vf_swept_'.$org))return;
    set_transient('vf_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=vf_today();
    $remind=(int)vf_oset($org,'remind_days',30);
    $emails=vf_limit($org,'reminders');
    foreach(vf_posts('doc',$org,['meta_query'=>[['key'=>'_vf_state','value'=>'approved'],['key'=>'_vf_expires','value'=>'','compare'=>'!=']]]) as $doc){
        $vendor=get_post((int)vf_meta($doc,'vendor'));
        if(!$vendor || vf_meta($vendor,'state')==='archived')continue;
        $exp=vf_meta($doc,'expires');
        $label=vf_meta($doc,'label');
        $current=vf_current_docs($vendor)[vf_meta($doc,'item')]??null;
        if(!$current || $current->ID!==$doc->ID)continue;
        if($exp<$today){
            vf_set($doc,'state','expired');
            vf_history($vendor,$label.' expired on '.vf_date_label($exp,'M j, Y'));
            vf_alert($org,'expired',vf_name($vendor->ID).'\'s '.$label.' expired on '.vf_date_label($exp,'M j').'.','vendor',['vendor'=>$vendor->ID]);
            if($emails)vf_mail(vf_meta($vendor,'contact_email'),'Your '.$label.' has expired','Hi '.vf_meta($vendor,'contact_name').",\n\nThe ".$label.' we have on file for '.vf_name($vendor->ID).' expired on '.vf_date_label($exp,'F j, Y').'. Please upload the renewed document in your portal so we can keep working together.',vf_portal_url($vendor),$org);
        }elseif(!vf_meta($doc,'reminded') && vf_days_until($exp)<=$remind){
            vf_set($doc,'reminded',$today);
            $days=vf_days_until($exp);
            vf_alert($org,'expiring',vf_name($vendor->ID).'\'s '.$label.' expires in '.$days.' '.($days===1?'day':'days').' ('.vf_date_label($exp,'M j').').','vendor',['vendor'=>$vendor->ID]);
            if($emails)vf_mail(vf_meta($vendor,'contact_email'),'Your '.$label.' expires on '.vf_date_label($exp,'F j'),'Hi '.vf_meta($vendor,'contact_name').",\n\nThe ".$label.' we have on file for '.vf_name($vendor->ID).' expires on '.vf_date_label($exp,'F j, Y').'. When you have the renewal, upload it in your portal. It takes a minute.',vf_portal_url($vendor),$org);
        }
    }
    foreach(vf_posts('vendor',$org,['meta_query'=>[['key'=>'_vf_state','value'=>VF_OPEN_STATES,'compare'=>'IN']]]) as $v){
        $due=vf_meta($v,'due');
        if($due && $due<$today && !vf_meta($v,'overdue_flag')){
            vf_set($v,'overdue_flag',1);
            vf_alert($org,'overdue',vf_name($v->ID).' hasn\'t finished onboarding. It was due '.vf_date_label($due).'.','vendor',['vendor'=>$v->ID]);
        }
        // Gentle reminders to vendors who haven't finished: at most every four days, three times.
        if($emails && vf_oset($org,'nudge',1) && (int)vf_meta($v,'nudges')<3){
            $last=(string)vf_meta($v,'last_mail')?:$v->post_date;
            if(strtotime($last)<current_time('timestamp')-4*DAY_IN_SECONDS){
                vf_set($v,'nudges',(int)vf_meta($v,'nudges')+1);
                vf_set($v,'last_mail',current_time('mysql'));
                $p=vf_progress($v);
                vf_mail(vf_meta($v,'contact_email'),'A reminder: finish your vendor setup with '.vf_name($org),'Hi '.vf_meta($v,'contact_name').",\n\nYou're ".$p['pct'].'% of the way through setting up '.vf_name($v->ID).' as a vendor with '.vf_name($org).'. Pick up where you left off:',vf_portal_url($v),$org);
                vf_history($v,'Reminder email sent to '.vf_meta($v,'contact_email'));
            }
        }
    }
    if(vf_meta($org,'status')==='trialing' && vf_meta($org,'trial_ends')<$today){
        vf_set($org,'plan','starter');
        vf_set($org,'status','free');
        vf_alert($org,'billing','Your Growth trial ended and the workspace moved to Starter. Choose a plan to keep reminders, kickoff calls and more than 15 vendors.','billing');
    }
    if(vf_meta($org,'cancel_at') && vf_meta($org,'cancel_at')<=$today){
        delete_post_meta($org,'_vf_cancel_at');
        vf_set($org,'plan','starter');
        vf_set($org,'status','free');
        vf_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('vf_hourly',function(){
    foreach(get_posts(['post_type'=>'vf_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)vf_sweep_org($org);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a record removes what hangs off it: a vendor's documents and files, a workspace's vendors, alerts and memberships.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='vf_demo'){
        $key='vf_demo_'.vf_meta($id,'date').'_'.str_replace(':','',vf_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='vf_doc'){
        $rel=(string)vf_meta($id,'file');
        if($rel!=='' && !str_contains($rel,'..')){
            $path=vf_storage_dir().'/'.$rel;
            if(is_file($path))wp_delete_file($path);
        }
    }
    if($type==='vf_vendor'){
        $org=(int)vf_meta($id,'org');
        foreach(vf_posts('doc',$org,['fields'=>'ids','meta_query'=>[['key'=>'_vf_vendor','value'=>$id]]]) as $d)wp_delete_post($d,true);
        $k=vf_meta($id,'kickoff');
        if(is_array($k) && !empty($k['date'])){
            $opt=vf_slot_key($org,$k['date'],$k['time']);
            if((int)get_option($opt)===(int)$id)delete_option($opt);
        }
        $dir=vf_storage_dir().'/'.$org.'/'.$id;
        if(is_dir($dir))@rmdir($dir);
    }
    if($type!=='vf_org')return;
    foreach(['vendor','alert','doc'] as $t)foreach(vf_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(vf_members($id) as $u)foreach(['vf_org','vf_role','vf_seen_alert','vf_mute'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(vf_pending_invites($id)) as $token)delete_option('vf_invite_'.$token);
    $dir=vf_storage_dir().'/'.$id;
    if(is_dir($dir))@rmdir($dir);
},5);
// Vendors and documents never belong to a WordPress user's posts in a way that should disappear with them.
add_action('delete_user',function($uid){
    foreach(get_posts(['post_type'=>['vf_vendor','vf_doc','vf_alert'],'post_status'=>'private','author'=>$uid,'numberposts'=>-1,'fields'=>'ids']) as $id){
        $org=(int)vf_meta($id,'org');
        $owner=0;
        foreach(vf_members($org) as $m)if($m->ID!==(int)$uid && vf_role($m->ID)==='owner'){$owner=$m->ID;break;}
        wp_update_post(['ID'=>$id,'post_author'=>$owner]);
    }
});

require __DIR__.'/actions.php';
require __DIR__.'/portal.php';
if(is_admin() || defined('VF_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
