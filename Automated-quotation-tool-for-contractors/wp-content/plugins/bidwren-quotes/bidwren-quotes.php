<?php
/*
Plugin Name: Bidwren Quotes
Description: Automated quoting for contractors: workspaces, role permissions, price book, job templates that build quotes from one measurement, client accept and booking links, alerts, demo bookings and a billing-ready plan structure.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: bidwren
*/
defined('ABSPATH') || exit;

const BW_TRADES=[
    'painting'=>['Painting','paint-roller'],
    'remodeling'=>['Remodeling','hammer'],
    'roofing'=>['Roofing','house'],
    'decks'=>['Decks & fencing','fence'],
    'concrete'=>['Concrete & masonry','brick-wall'],
    'drywall'=>['Drywall','layers'],
    'electrical'=>['Electrical','zap'],
    'general'=>['General contracting','hard-hat'],
];
// Workspace role => [label, what it is for, permissions].
const BW_ROLES=[
    'owner'=>['Owner','Runs the workspace, its billing and its team.',['quote.view','quote.create','quote.edit_any','pricebook.edit','team.manage','settings.edit','billing.manage']],
    'admin'=>['Admin','Manages every quote, the price book, the team and settings.',['quote.view','quote.create','quote.edit_any','pricebook.edit','team.manage','settings.edit']],
    'estimator'=>['Estimator','Builds, sends and follows up on their own quotes.',['quote.view','quote.create']],
    'viewer'=>['Viewer','Sees quotes and the dashboard without changing anything.',['quote.view']],
];
const BW_PERMISSIONS=[
    'quote.view'=>'See quotes and the dashboard',
    'quote.create'=>'Create and send quotes',
    'quote.edit_any'=>'Edit or delete anyone\'s quotes',
    'pricebook.edit'=>'Edit the price book and job templates',
    'team.manage'=>'Invite people and change roles',
    'settings.edit'=>'Change workspace settings',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits. 0 means no limit. "year" is the monthly price when billed annually.
const BW_PLANS=[
    'starter'=>['name'=>'Starter','month'=>0,'year'=>0,'seats'=>1,'quotes'=>15,'templates'=>3,'booking'=>false,'branding'=>false,
        'blurb'=>'For a solo contractor moving quotes off paper.',
        'features'=>['15 quotes a month','1 user','3 job templates','Client accept and e-signature','Quote viewed and accepted alerts']],
    'crew'=>['name'=>'Crew','month'=>49,'year'=>39,'seats'=>5,'quotes'=>0,'templates'=>0,'booking'=>true,'branding'=>false,
        'blurb'=>'For a small crew sending quotes every week.',
        'features'=>['Unlimited quotes','Up to 5 users with roles','Unlimited job templates','Clients pick a start date when they accept','Expiry and follow-up alerts']],
    'company'=>['name'=>'Company','month'=>119,'year'=>95,'seats'=>15,'quotes'=>0,'templates'=>0,'booking'=>true,'branding'=>true,
        'blurb'=>'For a growing contractor with estimators in the field.',
        'features'=>['Everything in Crew','Up to 15 users','Your logo color on client quotes','Margin reporting per estimator','Priority phone support']],
];
const BW_TRIAL_DAYS=14;
const BW_STATES=['draft'=>'Draft','sent'=>'Sent','viewed'=>'Viewed','changes'=>'Changes requested','accepted'=>'Accepted','declined'=>'Declined','expired'=>'Expired'];
const BW_OPEN=['sent','viewed','changes'];
const BW_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const BW_UNITS=['sq ft','lin ft','hour','each','day'];
const BW_KINDS=['labor'=>'Labor','material'=>'Material','fee'=>'Fee'];
const BW_BOOK_DAYS=45;
const BW_DEMO_DAYS=21;
const BW_DEMO_TIMES=['09:30','10:00','10:30','11:00','13:00','13:30','14:00','15:00','15:30'];
const BW_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare quoting tools','reviews'=>'Contractor reviews','book-a-demo'=>'Book a demo',
    'cost-guides'=>'Contractor cost guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/catalog.php';

function bw_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'bidwren','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('bw_org',['label'=>'Workspaces']+$hidden);
    register_post_type('bw_quote',['label'=>'Quotes','delete_with_user'=>false]+$hidden);
    register_post_type('bw_item',['label'=>'Price book items']+$hidden);
    register_post_type('bw_tpl',['label'=>'Job templates']+$hidden);
    register_post_type('bw_alert',['label'=>'Alerts']+$hidden);
    register_post_type('bw_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?bw_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?bw_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?bw_app=$matches[1]&bw_id=$matches[2]','top');
    add_rewrite_rule('^quote/([A-Za-z0-9]{32})/?$','index.php?bw_token=$matches[1]','top');
}
add_action('init','bw_register');
add_filter('query_vars',fn($v)=>array_merge($v,['bw_app','bw_id','bw_token']));

register_activation_hook(__FILE__,function(){
    bw_register();
    add_role('bw_member','Bidwren member',['read'=>true]);
    foreach(BW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('cost-guides');
    foreach(BW_GUIDES as $slug=>$g){
        if(!get_page_by_path('cost-guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('bw_daily'))wp_schedule_event(time()+300,'daily','bw_daily');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('bw_daily');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(bw_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?bw_app_url():$to,10,3);

/* URLs and request helpers */
function bw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function bw_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url($path));
}
function bw_quote_link($q){ return home_url('/quote/'.bw_meta($q,'token').'/'); }
function bw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function bw_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function bw_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function bw_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v):[];
}
function bw_num($v,$min=0,$max=1e9){
    $n=is_numeric($v)?(float)$v:0.0;
    return max($min,min($max,round($n,2)));
}

/* Storage */
function bw_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_bw_'.$key,true); }
function bw_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_bw_'.$key,is_string($value)?wp_slash($value):$value); }
function bw_posts($type,$org,$args=[]){
    $meta=[['key'=>'_bw_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'bw_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function bw_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'bw_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    bw_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)bw_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the current workspace.
function bw_get($type,$id,$org=null){
    $org??=bw_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='bw_'.$type && (int)bw_meta($p,'org')===(int)$org) ? $p : null;
}

/* Workspace, membership and permissions */
// Raw title: get_the_title() would prefix private posts with "Private:".
function bw_name($id){ return get_post_field('post_title',$id); }
function bw_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'bw_org',true):0;
    return $org && get_post_type($org)==='bw_org' ? $org : 0;
}
function bw_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'bw_role',true);
    return isset(BW_ROLES[$r])?$r:'viewer';
}
function bw_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid && bw_org($uid) && in_array($perm,BW_ROLES[bw_role($uid)][2],true);
}
function bw_members($org){
    return get_users(['meta_key'=>'bw_org','meta_value'=>(int)$org,'orderby'=>'registered','order'=>'ASC']);
}
function bw_can_edit_quote($q,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$q || bw_meta($q,'state')==='accepted')return false;
    return bw_can('quote.edit_any',$uid) || (bw_can('quote.create',$uid) && (int)$q->post_author===$uid);
}
function bw_oset($org,$key,$default=''){
    $v=bw_meta($org,$key);
    return $v===''?$default:$v;
}
function bw_workspace_defaults(){
    return ['tax'=>8.25,'valid_days'=>30,'deposit'=>30,'work_days'=>['Mon','Tue','Wed','Thu','Fri'],'jobs_per_day'=>1,'lead_days'=>5,'prefix'=>'Q-','color'=>'#2354D3'];
}
function bw_create_org($name,$owner,$trade,$extra=[]){
    $org=bw_insert('org',0,$name,$extra+bw_workspace_defaults()+['trade'=>$trade,'next_number'=>1001]);
    bw_set($org,'org',$org);
    bw_set($org,'plan','crew');
    bw_set($org,'cycle','month');
    bw_set($org,'status','trialing');
    bw_set($org,'trial_ends',gmdate('Y-m-d',time()+BW_TRIAL_DAYS*DAY_IN_SECONDS));
    bw_set($org,'invoices',[]);
    update_user_meta($owner,'bw_org',$org);
    update_user_meta($owner,'bw_role','owner');
    bw_seed_catalog($org,$trade,$owner);
    return $org;
}
// Next quote number, taken atomically so two estimators never share one.
function bw_next_number($org){
    global $wpdb;
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=LAST_INSERT_ID(CAST(meta_value AS UNSIGNED)+1) WHERE post_id=%d AND meta_key='_bw_next_number'",$org));
    $n=(int)$wpdb->get_var('SELECT LAST_INSERT_ID()');
    wp_cache_delete($org,'post_meta');
    return bw_oset($org,'prefix','Q-').($n-1);
}

/* Plans and billing */
function bw_plan($org){
    $p=bw_meta($org,'plan');
    return isset(BW_PLANS[$p])?$p:'starter';
}
function bw_limit($org,$key){ return BW_PLANS[bw_plan($org)][$key]; }
function bw_quotes_this_month($org){
    $start=(new DateTimeImmutable('first day of this month 00:00',wp_timezone()))->format('Y-m-d H:i:s');
    return count(bw_posts('quote',$org,['fields'=>'ids','date_query'=>[['after'=>$start,'inclusive'=>true,'column'=>'post_date']]]));
}
function bw_pending_invites($org){
    $inv=bw_meta($org,'invites');
    return is_array($inv)?$inv:[];
}
function bw_seats_used($org){ return count(bw_members($org))+count(bw_pending_invites($org)); }
function bw_charge($plan,$cycle){
    $p=BW_PLANS[$plan];
    return $cycle==='year'?$p['year']*12:$p['month'];
}
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls bw_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function bw_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('bidwren_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=new DateTimeImmutable('now',wp_timezone());
    bw_set($org,'plan',$plan);
    bw_set($org,'cycle',$cycle);
    bw_set($org,'status',$plan==='starter'?'free':'active');
    bw_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    delete_post_meta($org,'_bw_cancel_at');
    if($plan!=='starter'){
        $inv=(array)bw_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>bw_charge($plan,$cycle),'number'=>'BW-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        bw_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('bidwren_plan_changed',$org,$plan,$cycle);
    return '';
}
function bw_status_label($org){
    $status=bw_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.bw_date_label(bw_meta($org,'trial_ends'));
    if(bw_meta($org,'cancel_at'))return 'Cancels '.bw_date_label(bw_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.bw_date_label(bw_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates */
function bw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function bw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function bw_date_label($date,$fmt='M j'){
    $d=bw_date((string)$date);
    return $d?$d->format($fmt):'';
}
function bw_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function bw_money($n,$cents=true){
    $n=(float)$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),$cents && floor($n)!=$n?2:0);
}

/* Quote math. Totals are always recomputed on the server from stored lines. */
function bw_totals($lines,$discount,$tax,$deposit){
    $sub=0.0;$cost=0.0;
    foreach((array)$lines as $l){
        $sub+=round((float)$l['qty']*(float)$l['rate'],2);
        $cost+=round((float)$l['qty']*(float)($l['cost']??0),2);
    }
    $discount=min(max(0,(float)$discount),$sub);
    $net=$sub-$discount;
    $taxed=round($net*(float)$tax/100,2);
    $total=round($net+$taxed,2);
    return ['subtotal'=>round($sub,2),'discount'=>round($discount,2),'tax'=>$taxed,'total'=>$total,'deposit'=>round($total*(float)$deposit/100,2),
        'cost'=>round($cost,2),'margin'=>$net>0 && $cost>0?round(($net-$cost)/$net*100,1):null];
}
function bw_quote_totals($q){
    return bw_totals(bw_meta($q,'lines'),bw_meta($q,'discount'),bw_meta($q,'tax'),bw_meta($q,'deposit'));
}
// Builds quote lines from a job template and one measurement.
function bw_template_lines($tpl,$measure){
    $items=[];
    foreach(bw_posts('item',bw_meta($tpl,'org')) as $it)$items[$it->ID]=$it;
    $out=[];
    foreach((array)bw_meta($tpl,'lines') as $row){
        $it=$items[(int)$row['item']]??null;
        if(!$it)continue;
        $qty=!empty($row['fixed'])?(float)$row['factor']:ceil((float)$measure*(float)$row['factor']*100)/100;
        $out[]=['item'=>$it->ID,'label'=>$it->post_title,'unit'=>bw_meta($it,'unit'),'qty'=>round($qty,2),'rate'=>(float)bw_meta($it,'rate'),'cost'=>(float)bw_meta($it,'cost'),'kind'=>bw_meta($it,'kind')];
    }
    return $out;
}
function bw_history($q,$text,$uid=0){
    add_post_meta($q->ID??$q,'_bw_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>$uid]);
}

/* Alerts. Each user tracks the highest alert id they've seen. */
function bw_alert($org,$kind,$text,$quote=0){
    return bw_insert('alert',$org,$text,['kind'=>$kind,'quote'=>(int)$quote]);
}
function bw_alerts($org,$limit=30){ return bw_posts('alert',$org,['numberposts'=>$limit]); }
function bw_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'bw_seen_alert',true);
    return count(array_filter(bw_posts('alert',$org,['fields'=>'ids','numberposts'=>99]),fn($id)=>$id>$seen));
}
function bw_notify_org($org,$subject,$text,$perm='quote.edit_any',$link=''){
    foreach(bw_members($org) as $u){
        if(!bw_can($perm,$u->ID) || str_ends_with($u->user_email,'.invalid'))continue;
        wp_mail($u->user_email,'[Bidwren] '.$subject,$text.($link?"\n\n".$link:''));
    }
}

/* Booking. Accepted jobs take a start date; each date holds jobs_per_day jobs, counted in one option row. */
function bw_slot_key($org,$date){ return 'bw_slot_'.(int)$org.'_'.$date; }
function bw_slots_taken($org,$date){ return (int)get_option(bw_slot_key($org,$date),0); }
function bw_take_slot($org,$date){
    global $wpdb;
    $key=bw_slot_key($org,$date);
    add_option($key,0,'',false);
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=CAST(option_value AS UNSIGNED)+1 WHERE option_name=%s AND CAST(option_value AS UNSIGNED)<%d",$key,max(1,(int)bw_oset($org,'jobs_per_day',1))));
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $done===1;
}
function bw_give_slot($org,$date){
    global $wpdb;
    $key=bw_slot_key($org,$date);
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=GREATEST(0,CAST(option_value AS SIGNED)-1) WHERE option_name=%s",$key));
    wp_cache_delete($key,'options');
}
function bw_start_ok($org,$date){
    $d=bw_date($date);
    if(!$d || !in_array($d->format('D'),(array)bw_oset($org,'work_days',BW_DAYS),true))return false;
    $today=bw_now()->setTime(0,0);
    return $d>=$today->modify('+'.max(1,(int)bw_oset($org,'lead_days',5)).' days') && $d<=$today->modify('+'.BW_BOOK_DAYS.' days');
}
function bw_start_dates($org,$limit=12){
    $out=[];
    $d=bw_now()->setTime(0,0);
    for($i=1;$i<=BW_BOOK_DAYS && count($out)<$limit;$i++){
        $day=$d->modify('+'.$i.' days')->format('Y-m-d');
        if(bw_start_ok($org,$day) && bw_slots_taken($org,$day)<(int)bw_oset($org,'jobs_per_day',1))$out[]=$day;
    }
    return $out;
}
function bw_release_start($q){
    $date=bw_meta($q,'start');
    if($date && delete_post_meta($q->ID,'_bw_start_held'))bw_give_slot(bw_meta($q,'org'),$date);
}
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='bw_quote')bw_release_start($p);
    if($p && $p->post_type==='bw_demo'){
        $key='bw_demo_'.bw_meta($p,'date').'_'.str_replace(':','',bw_meta($p,'time'));
        if((int)get_option($key)===$p->ID)delete_option($key);
    }
});

/* Demo calls booked from the marketing site. Each time slot is one option row, so add_option() can only succeed once. */
function bw_demo_ok($date,$time){
    $d=bw_date($date);
    if(!$d || !in_array($time,BW_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>bw_now()->modify('+2 hours') && $start<=bw_now()->modify('+'.BW_DEMO_DAYS.' days');
}
function bw_demo_taken($date,$time){ return (bool)get_option('bw_demo_'.$date.'_'.str_replace(':','',$time)); }
function bw_demo_calendar(){
    $out=[];
    $d=bw_now()->setTime(0,0);
    for($i=0;$i<=BW_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(BW_DEMO_TIMES,fn($t)=>bw_demo_ok($ymd,$t) && !bw_demo_taken($ymd,$t)));
    }
    return $out;
}

/* Sweeps: expire old quotes, warn before expiry, end trials. Runs daily and whenever a dashboard loads. */
function bw_sweep_org($org){
    $today=bw_now()->format('Y-m-d');
    $soon=bw_now()->modify('+3 days')->format('Y-m-d');
    foreach(bw_posts('quote',$org,['meta_query'=>[['key'=>'_bw_state','value'=>BW_OPEN,'compare'=>'IN']]]) as $q){
        $until=bw_meta($q,'valid_until');
        if(!$until)continue;
        if($until<$today){
            bw_set($q,'state','expired');
            bw_history($q,'Quote expired');
            bw_alert($org,'expired',bw_meta($q,'number').' for '.bw_meta($q,'client').' expired without an answer',$q->ID);
        }elseif($until<=$soon && !bw_meta($q,'warned')){
            bw_set($q,'warned',1);
            bw_alert($org,'expiring',bw_meta($q,'number').' for '.bw_meta($q,'client').' expires '.bw_date_label($until,'D, M j').'. Time to follow up.',$q->ID);
        }
    }
    if(bw_meta($org,'status')==='trialing' && bw_meta($org,'trial_ends')<$today){
        bw_set($org,'plan','starter');
        bw_set($org,'status','free');
        bw_alert($org,'billing','Your Crew trial ended and the workspace moved to Starter. Choose a plan to keep unlimited quotes.');
    }
    if(bw_meta($org,'cancel_at') && bw_meta($org,'cancel_at')<=$today){
        delete_post_meta($org,'_bw_cancel_at');
        bw_set($org,'plan','starter');
        bw_set($org,'status','free');
        bw_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.');
    }
}
add_action('bw_daily',function(){
    foreach(get_posts(['post_type'=>'bw_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)bw_sweep_org($org);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',function($types){
    return array_intersect_key($types,['page'=>1]);
});
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a workspace removes everything stored under it.
add_action('before_delete_post',function($id){
    if(get_post_type($id)!=='bw_org')return;
    foreach(['quote','item','tpl','alert'] as $t)foreach(bw_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(bw_members($id) as $u){delete_user_meta($u->ID,'bw_org');delete_user_meta($u->ID,'bw_role');}
},5);
// An owner can't be deleted while others still depend on the workspace; other members just leave it.
add_action('delete_user',function($uid){
    $org=bw_org($uid);
    if(!$org)return;
    foreach(bw_posts('quote',$org,['author'=>$uid]) as $q){
        $owner=array_values(array_filter(bw_members($org),fn($u)=>$u->ID!==$uid && bw_role($u->ID)==='owner'));
        if($owner)wp_update_post(['ID'=>$q->ID,'post_author'=>$owner[0]->ID]);
    }
});

require __DIR__.'/actions.php';
if(is_admin() || defined('BW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
