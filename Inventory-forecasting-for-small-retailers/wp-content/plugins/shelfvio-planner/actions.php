<?php
/* Every form posts back to its own page with svp_do and a nonce.
 * Successful changes redirect (post/redirect/get) with a flash message;
 * errors re-render the page with the form values kept. */
defined('ABSPATH') || exit;

function svp_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function svp_post_int($key,$min=0,$max=PHP_INT_MAX){
    return max($min,min($max,(int)svp_post($key,'0')));
}
function svp_error($text){ $GLOBALS['svp_notice']=['error',$text]; }
function svp_flash($text){
    if(is_user_logged_in())set_transient('svp_flash_'.get_current_user_id(),$text,60);
}
function svp_take_flash(){
    if(!is_user_logged_in())return '';
    $k='svp_flash_'.get_current_user_id();
    $t=get_transient($k);
    if($t)delete_transient($k);
    return (string)$t;
}
function svp_done($text,$url){
    svp_flash($text);
    wp_safe_redirect($url);
    exit;
}

add_action('template_redirect',function(){
    if(($_SERVER['REQUEST_METHOD']??'')!=='POST' || empty($_POST['svp_do']))return;
    $do=svp_post('svp_do');
    if($do==='book'){svp_do_book();return;}
    if(in_array($do,['signup','login'],true)){
        if(!wp_verify_nonce($_POST['svp_nonce']??'','svp_auth')){svp_error('This form expired. Please try again.');return;}
        $do==='signup'?svp_do_signup():svp_do_login();
        return;
    }
    if(!is_user_logged_in() || !wp_verify_nonce($_POST['svp_nonce']??'','svp_app')){svp_error('This form expired. Reload the page and try again.');return;}
    if($do==='review'){svp_do_review();return;}
    if($do==='create-ws'){svp_do_create_ws();return;}
    $ws=svp_user_ws();
    if(!$ws || get_post_type($ws)!=='svp_workspace'){svp_error('Your account is not part of a workspace.');return;}
    $fn='svp_do_'.str_replace('-','_',$do);
    if(function_exists($fn) && in_array($do,['product','product-delete','count','sales','import','examples','suggest','add-line','lines',
        'order-status','receive','snooze','settings','invite','invite-cancel','role','remove-member','plan'],true))$fn($ws);
});

/* ---------- Sign-up and log-in ---------- */
function svp_do_signup(){
    if(svp_post('website')!==''){svp_error('Sign-up failed.');return;}   // Honeypot.
    $name=svp_post('your_name');
    $email=sanitize_email(wp_unslash($_POST['user_email']??''));
    $pass=(string)wp_unslash($_POST['user_pass']??'');
    $store=svp_post('store_name');
    $token=svp_post('invite');
    $invite=$token?svp_find_invite($token):null;
    if($token && !$invite){svp_error('This invitation has expired or was cancelled. Ask the workspace owner for a new link.');return;}
    if(mb_strlen($name)<2){svp_error('Enter your name.');return;}
    if(!is_email($email)){svp_error('Enter a valid email address.');return;}
    if($invite && strcasecmp($invite['email'],$email)!==0){svp_error('Use the email address the invitation was sent to: '.$invite['email'].'.');return;}
    if(email_exists($email)){svp_error('An account already uses this email. Log in instead.');return;}
    if(strlen($pass)<10){svp_error('Use a password of at least 10 characters.');return;}
    if(!$invite && mb_strlen($store)<2){svp_error('Enter your store name.');return;}
    $login=sanitize_user(strstr($email,'@',true),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'svp_member']);
    if(is_wp_error($uid)){svp_error($uid->get_error_message());return;}
    if($invite){
        $ws=$invite['ws'];
        $all=(array)svp_meta($ws,'invites');unset($all[$token]);svp_set($ws,'invites',$all);
        update_user_meta($uid,'_svp_ws',$ws);
        update_user_meta($uid,'_svp_role',$invite['role']);
        wp_set_current_user($uid);
        svp_log($ws,$name.' joined as '.SVP_ROLES[$invite['role']]);
    }else{
        $ws=svp_create_workspace($store,$uid);
        wp_set_current_user($uid);
        svp_log($ws,'Workspace created');
    }
    wp_set_auth_cookie($uid,true);
    svp_done($invite?'Welcome to '.get_the_title($ws).'.':'Your workspace is ready. Your '.SVP_TRIAL_DAYS.'-day Growth trial has started.',svp_url('app'));
}
// For accounts made in wp-admin that have no workspace yet.
function svp_do_create_ws(){
    if(svp_user_ws()){svp_error('You already have a workspace.');return;}
    $store=svp_post('store_name');
    if(mb_strlen($store)<2){svp_error('Enter your store name.');return;}
    svp_create_workspace($store,get_current_user_id());
    svp_done('Your workspace is ready.',svp_url('app'));
}
function svp_find_invite($token){
    foreach(get_posts(['post_type'=>'svp_workspace','post_status'=>'publish','numberposts'=>-1,'fields'=>'ids']) as $ws){
        $inv=(array)svp_meta($ws,'invites');
        if(isset($inv[$token]) && $inv[$token]['expires']>time())return $inv[$token]+['ws'=>$ws];
    }
    return null;
}
function svp_do_login(){
    $user=wp_signon(['user_login'=>svp_post('user_login'),'user_password'=>(string)wp_unslash($_POST['user_pass']??''),'remember'=>!empty($_POST['remember'])],is_ssl());
    if(is_wp_error($user)){svp_error('That email or password is not right.');return;}
    wp_safe_redirect(user_can($user,'edit_posts') && !svp_user_ws($user->ID)?admin_url():svp_url('app'));
    exit;
}

/* ---------- Products ---------- */
function svp_need($perm){
    if(svp_role_can(svp_user_role(),$perm))return true;
    svp_error('Your role cannot do that. Ask the workspace owner.');
    return false;
}
function svp_parse_sales($text){
    $nums=array_values(array_filter(preg_split('/[\s,;|]+/',trim($text)),fn($x)=>$x!==''));
    $nums=array_map(fn($x)=>max(0,min(100000,(int)$x)),array_slice($nums,-SVP_HISTORY));
    $out=[];$end=svp_last_week();$n=count($nums);
    foreach($nums as $i=>$v)$out[svp_week_add($end,$i-$n+1)]=$v;
    return $out;
}
function svp_do_product($ws){
    if(!svp_need('products'))return;
    $id=(int)svp_post('item');
    $p=$id?svp_product_in($id,$ws):null;
    if($id && !$p){svp_error('That product was not found.');return;}
    if(!$p && !svp_fits($ws,'skus')){svp_error('Your plan allows '.svp_plan($ws)['skus'].' products. Upgrade to add more.');return;}
    $title=svp_post('item_title');
    $sku=strtoupper(preg_replace('/[^A-Za-z0-9._-]/','',svp_post('sku')));
    if(mb_strlen($title)<2){svp_error('Enter a product name.');return;}
    if($sku===''){svp_error('Enter a SKU using letters, numbers, dots or dashes.');return;}
    foreach(svp_products($ws) as $o)if($o->ID!==$id && strcasecmp(svp_meta($o,'sku'),$sku)===0){svp_error('Another product already uses SKU '.$sku.'.');return;}
    $data=['ws'=>$ws,'sku'=>$sku,'category'=>in_array(svp_post('category'),SVP_CATEGORIES,true)?svp_post('category'):'Other',
        'supplier'=>mb_substr(svp_post('supplier'),0,80)?:'Unassigned','on_hand'=>svp_post_int('on_hand',0,1000000),
        'lead'=>svp_post_int('lead',1,180),'pack'=>svp_post_int('pack',1,10000),
        'cost'=>max(0,min(100000,round((float)svp_post('cost'),2))),'price'=>max(0,min(100000,round((float)svp_post('price'),2)))];
    if($p)wp_update_post(['ID'=>$p->ID,'post_title'=>$title]);
    else $p=get_post(wp_insert_post(['post_type'=>'svp_product','post_status'=>'publish','post_title'=>$title,'post_author'=>get_current_user_id()]));
    foreach($data as $k=>$v)svp_set($p,$k,$v);
    if(isset($_POST['history']) && trim(svp_post('history'))!==''){
        $sales=(array)svp_meta($p,'sales');
        svp_set($p,'sales',array_merge($sales,svp_parse_sales(svp_post('history'))));
    }elseif(!$id)svp_set($p,'sales',[]);
    if(!$id)svp_set($p,'counted',time());
    svp_log($ws,($id?'Edited ':'Added ').$title);
    svp_done($id?'Saved '.$title.'.':'Added '.$title.'.',svp_url('app',['v'=>'product','item'=>$p->ID]));
}
function svp_do_product_delete($ws){
    if(!svp_need('products'))return;
    $p=svp_product_in(svp_post('item'),$ws);
    if(!$p){svp_error('That product was not found.');return;}
    // Drop it from draft orders; approved and sent orders keep the line with its saved name.
    foreach(svp_orders($ws,['draft']) as $o){
        $lines=array_values(array_filter((array)svp_meta($o,'lines'),fn($l)=>(int)$l['pid']!==$p->ID));
        $lines?svp_set($o,'lines',$lines):wp_delete_post($o->ID,true);
    }
    wp_delete_post($p->ID,true);
    svp_log($ws,'Deleted '.$p->post_title);
    svp_done('Deleted '.$p->post_title.'.',svp_url('app',['v'=>'products']));
}
function svp_do_count($ws){
    if(!svp_need('count'))return;
    $p=svp_product_in(svp_post('item'),$ws);
    if(!$p){svp_error('That product was not found.');return;}
    $was=(int)svp_meta($p,'on_hand');
    $now=svp_post_int('on_hand',0,1000000);
    svp_set($p,'on_hand',$now);
    svp_set($p,'counted',time());
    svp_log($ws,'Counted '.$p->post_title.': '.$now.' on hand'.($now!==$was?' (was '.$was.')':''));
    svp_done('Stock count saved for '.$p->post_title.'.',svp_url('app',['v'=>'product','item'=>$p->ID]));
}
function svp_do_sales($ws){
    if(!svp_need('count'))return;
    $week=svp_post('week');
    $allowed=array_map(fn($i)=>svp_week_add(svp_last_week(),-$i),range(0,3));
    if(!in_array($week,$allowed,true)){svp_error('Choose one of the last four weeks.');return;}
    $units=(array)($_POST['units']??[]);
    $n=0;$deduct=!empty($_POST['deduct']);
    foreach(svp_products($ws) as $p){
        if(!isset($units[$p->ID]) || !is_string($units[$p->ID]) || trim($units[$p->ID])==='')continue;
        $v=max(0,min(100000,(int)$units[$p->ID]));
        $sales=(array)svp_meta($p,'sales');
        $old=(int)($sales[$week]??0);
        $sales[$week]=$v;
        ksort($sales);
        svp_set($p,'sales',array_slice($sales,-52,null,true));
        if($deduct && $v!==$old)svp_set($p,'on_hand',max(0,(int)svp_meta($p,'on_hand')-($v-$old)));
        $n++;
    }
    svp_log($ws,'Logged sales for '.$n.' products, week of '.wp_date('M j',strtotime($week.' 12:00')));
    svp_done('Sales saved for '.$n.' products.',svp_url('app',['v'=>'sales','week'=>$week]));
}
/* CSV paste: sku, name, on hand, lead days, unit cost, supplier, weekly sales separated by | (oldest first). */
function svp_do_import($ws){
    if(!svp_need('products'))return;
    $rows=array_filter(array_map('trim',explode("\n",(string)wp_unslash($_POST['csv']??''))));
    $bysku=[];
    foreach(svp_products($ws) as $p)$bysku[strtoupper(svp_meta($p,'sku'))]=$p;
    $added=0;$updated=0;$skipped=[];
    foreach(array_slice($rows,0,2000) as $n=>$line){
        $c=array_map(fn($x)=>sanitize_text_field(trim($x)),str_getcsv($line));
        $sku=strtoupper(preg_replace('/[^A-Za-z0-9._-]/','',$c[0]??''));
        if($n===0 && strtolower($c[0]??'')==='sku')continue;
        if($sku==='' || count($c)<3){$skipped[]=$n+1;continue;}
        $p=$bysku[$sku]??null;
        if(!$p){
            if(!svp_fits($ws,'skus')){$skipped[]=$n+1;continue;}
            $p=get_post(wp_insert_post(['post_type'=>'svp_product','post_status'=>'publish','post_title'=>mb_substr($c[1]?:$sku,0,120),'post_author'=>get_current_user_id()]));
            foreach(['ws'=>$ws,'sku'=>$sku,'category'=>'Other','pack'=>1,'price'=>0,'counted'=>time(),'sales'=>[]] as $k=>$v)svp_set($p,$k,$v);
            $bysku[$sku]=$p;$added++;
        }else{
            if($c[1]!=='')wp_update_post(['ID'=>$p->ID,'post_title'=>mb_substr($c[1],0,120)]);
            $updated++;
        }
        svp_set($p,'on_hand',max(0,(int)($c[2]??0)));
        svp_set($p,'lead',max(1,min(180,(int)($c[3]??14)?:14)));
        svp_set($p,'cost',max(0,round((float)($c[4]??0),2)));
        svp_set($p,'supplier',mb_substr(($c[5]??'')?:'Unassigned',0,80));
        if(!empty($c[6]))svp_set($p,'sales',array_merge((array)svp_meta($p,'sales'),svp_parse_sales($c[6])));
    }
    svp_log($ws,"Imported products: $added added, $updated updated");
    $msg="Import finished: $added added, $updated updated.".($skipped?' Skipped rows '.implode(', ',array_slice($skipped,0,12)).(count($skipped)>12?'…':'').' (missing SKU or over the plan limit).':'');
    svp_done($msg,svp_url('app',['v'=>'products']));
}
function svp_do_examples($ws){
    if(!svp_need('products'))return;
    if(svp_products($ws,['fields'=>'ids','numberposts'=>1])){svp_error('Example products can only be added to an empty workspace.');return;}
    svp_seed_products($ws,false);
    svp_log($ws,'Added example products');
    svp_done('Added 12 example products with six months of sales. Delete them any time.',svp_url('app'));
}

/* ---------- Purchase orders ---------- */
function svp_order_limit_ok($ws,$new){
    if(!$new || svp_fits($ws,'orders',$new))return true;
    svp_error('Starter allows '.svp_plan($ws)['orders'].' open purchase orders. Receive or cancel one, or upgrade.');
    return false;
}
function svp_add_lines($ws,$p,$qty){
    $sup=svp_meta($p,'supplier')?:'Unassigned';
    $line=['pid'=>$p->ID,'name'=>$p->post_title,'sku'=>svp_meta($p,'sku'),'qty'=>$qty,'cost'=>(float)svp_meta($p,'cost')];
    $o=svp_draft_for($ws,$sup);
    if(!$o)return svp_new_order($ws,$sup,[$line]);
    $lines=(array)svp_meta($o,'lines');
    foreach($lines as &$l)if((int)$l['pid']===$p->ID){$l['qty']=$qty;svp_set($o,'lines',$lines);return $o->ID;}
    unset($l);
    $lines[]=$line;
    svp_set($o,'lines',$lines);
    return $o->ID;
}
function svp_do_suggest($ws){
    if(!svp_need('draft'))return;
    $picks=array_map('intval',(array)($_POST['pick']??[]));
    $rows=[];
    foreach(svp_board($ws) as $id=>$r)if(in_array($id,$picks,true) && $r['f']['suggest']>0)$rows[]=$r;
    if(!$rows){svp_error('Choose at least one suggested product.');return;}
    $suppliers=array_unique(array_map(fn($r)=>strtolower(svp_meta($r['p'],'supplier')?:'unassigned'),$rows));
    $new=count(array_filter($suppliers,fn($s)=>!svp_draft_for($ws,$s)));
    if(!svp_order_limit_ok($ws,$new))return;
    foreach($rows as $r)svp_add_lines($ws,$r['p'],$r['f']['suggest']);
    svp_log($ws,'Drafted orders for '.count($rows).' suggested products');
    svp_done('Added '.count($rows).' products to draft orders, one per supplier.',svp_url('app',['v'=>'orders']));
}
function svp_do_add_line($ws){
    if(!svp_need('draft'))return;
    $p=svp_product_in(svp_post('item'),$ws);
    if(!$p){svp_error('That product was not found.');return;}
    if(!svp_order_limit_ok($ws,svp_draft_for($ws,svp_meta($p,'supplier')?:'Unassigned')?0:1))return;
    $o=svp_add_lines($ws,$p,svp_post_int('qty',1,1000000));
    svp_log($ws,'Added '.$p->post_title.' to '.get_the_title($o));
    svp_done('Added to '.get_the_title($o).'.',svp_url('app',['v'=>'order','item'=>$o]));
}
function svp_do_lines($ws){
    if(!svp_need('draft'))return;
    $o=svp_order_in(svp_post('order'),$ws);
    if(!$o || svp_meta($o,'status')!=='draft'){svp_error('Only draft orders can be edited.');return;}
    $qty=(array)($_POST['qty']??[]);
    $lines=[];
    foreach((array)svp_meta($o,'lines') as $l){
        $q=max(0,min(1000000,(int)($qty[$l['pid']]??$l['qty'])));
        if($q>0){$l['qty']=$q;$lines[]=$l;}
    }
    svp_set($o,'supplier',mb_substr(svp_post('supplier'),0,80)?:svp_meta($o,'supplier'));
    svp_set($o,'note',mb_substr(sanitize_textarea_field(wp_unslash($_POST['note']??'')),0,500));
    if(!$lines){wp_delete_post($o->ID,true);svp_done('The draft had no lines left, so it was deleted.',svp_url('app',['v'=>'orders']));}
    svp_set($o,'lines',$lines);
    svp_done('Draft saved.',svp_url('app',['v'=>'order','item'=>$o->ID]));
}
function svp_do_order_status($ws){
    $o=svp_order_in(svp_post('order'),$ws);
    $to=svp_post('to');
    $from=$o?svp_meta($o,'status'):'';
    $allowed=['approved'=>['draft'],'sent'=>['approved'],'cancelled'=>['draft','approved','sent'],'draft'=>['approved']];
    if(!$o || !in_array($from,$allowed[$to]??[],true)){svp_error('That order cannot move to '.strtolower(SVP_ORDER_STATUS[$to]??$to).'.');return;}
    if(!svp_need('approve'))return;
    svp_set($o,'status',$to);
    $h=(array)svp_meta($o,'history');$h[]=[time(),get_current_user_id(),$to];svp_set($o,'history',$h);
    if($to==='sent'){
        $lead=0;
        foreach((array)svp_meta($o,'lines') as $l)$lead=max($lead,(int)svp_meta($l['pid'],'lead'));
        svp_set($o,'expected',time()+max(1,$lead)*DAY_IN_SECONDS);
    }
    svp_log($ws,$o->post_title.' '.strtolower(SVP_ORDER_STATUS[$to]));
    svp_done($o->post_title.' is now '.strtolower(SVP_ORDER_STATUS[$to]).'.',svp_url('app',['v'=>'order','item'=>$o->ID]));
}
function svp_do_receive($ws){
    if(!svp_need('receive'))return;
    $o=svp_order_in(svp_post('order'),$ws);
    if(!$o || svp_meta($o,'status')!=='sent'){svp_error('Only sent orders can be received.');return;}
    $got=(array)($_POST['got']??[]);
    $lines=(array)svp_meta($o,'lines');
    foreach($lines as &$l){
        $q=max(0,min(1000000,(int)($got[$l['pid']]??$l['qty'])));
        $l['received']=$q;
        $p=svp_product_in($l['pid'],$ws);
        if($p && $q)svp_set($p,'on_hand',(int)svp_meta($p,'on_hand')+$q);
    }
    unset($l);
    svp_set($o,'lines',$lines);
    svp_set($o,'status','received');
    svp_set($o,'received_at',time());
    $h=(array)svp_meta($o,'history');$h[]=[time(),get_current_user_id(),'received'];svp_set($o,'history',$h);
    svp_log($ws,'Received '.$o->post_title.' into stock');
    svp_done($o->post_title.' received. Stock levels are updated.',svp_url('app',['v'=>'order','item'=>$o->ID]));
}

/* ---------- Alerts and settings ---------- */
function svp_do_snooze($ws){
    if(!svp_need('alerts'))return;
    $key=svp_post('key');
    $days=in_array((int)svp_post('days'),[1,7,30],true)?(int)svp_post('days'):7;
    if(!preg_match('/^(out|risk|reorder|over|count|late):\d+$/',$key)){svp_error('Unknown alert.');return;}
    $ack=array_filter((array)svp_meta($ws,'ack'),fn($t)=>$t>time());
    $ack[$key]=time()+$days*DAY_IN_SECONDS;
    svp_set($ws,'ack',$ack);
    svp_done('Alert snoozed for '.$days.' day'.($days>1?'s':'').'.',svp_url('app',['v'=>'alerts']));
}
function svp_do_settings($ws){
    if(!svp_need('alerts'))return;
    $name=svp_post('store_name');
    if(svp_role_can(svp_user_role(),'billing') && mb_strlen($name)>=2)wp_update_post(['ID'=>$ws,'post_title'=>mb_substr($name,0,80)]);
    $svc=(int)svp_post('service');
    svp_set($ws,'service',isset(SVP_SERVICE[$svc])?$svc:95);
    svp_set($ws,'review_days',svp_post_int('review_days',1,60));
    svp_set($ws,'over_days',svp_post_int('over_days',14,365));
    svp_set($ws,'digest',empty($_POST['digest'])?0:1);
    svp_log($ws,'Updated forecast and alert rules');
    svp_done('Settings saved. Forecasts use the new rules right away.',svp_url('app',['v'=>'settings']));
}

/* ---------- Team ---------- */
function svp_do_invite($ws){
    if(!svp_need('team'))return;
    $email=sanitize_email(wp_unslash($_POST['user_email']??''));
    $role=svp_post('role');
    if(!is_email($email)){svp_error('Enter a valid email address.');return;}
    if(!in_array($role,['manager','clerk'],true)){svp_error('Choose Manager or Clerk.');return;}
    if(!svp_fits($ws,'seats')){svp_error('Your plan has '.svp_plan($ws)['seats'].' seats and they are all used. Upgrade or remove someone first.');return;}
    $existing=get_user_by('email',$email);
    if($existing && svp_user_ws($existing->ID)){svp_error('That person already belongs to a workspace.');return;}
    if($existing){svp_error('That email already has an account. Ask them to use a different email for this workspace.');return;}
    $inv=(array)svp_meta($ws,'invites');
    foreach($inv as $t=>$i)if(strcasecmp($i['email'],$email)===0)unset($inv[$t]);
    $token=wp_generate_password(24,false);
    $inv[$token]=['email'=>$email,'role'=>$role,'expires'=>time()+14*DAY_IN_SECONDS,'by'=>get_current_user_id()];
    svp_set($ws,'invites',$inv);
    $link=svp_url('signup',['invite'=>$token]);
    wp_mail($email,'Join '.get_the_title($ws).' on Shelfvio',wp_get_current_user()->display_name.' invited you to plan stock for '.get_the_title($ws)." as a ".SVP_ROLES[$role].".\n\nAccept the invitation (valid for 14 days):\n$link");
    svp_log($ws,'Invited '.$email.' as '.SVP_ROLES[$role]);
    svp_done('Invitation sent to '.$email.'. You can also copy the link from the team list.',svp_url('app',['v'=>'team']));
}
function svp_do_invite_cancel($ws){
    if(!svp_need('team'))return;
    $inv=(array)svp_meta($ws,'invites');
    unset($inv[svp_post('token')]);
    svp_set($ws,'invites',$inv);
    svp_done('Invitation cancelled.',svp_url('app',['v'=>'team']));
}
function svp_member_target($ws){
    $uid=(int)svp_post('member');
    if($uid===get_current_user_id()){svp_error('You cannot change your own role.');return 0;}
    if(svp_user_ws($uid)!==$ws){svp_error('That person is not in this workspace.');return 0;}
    return $uid;
}
function svp_do_role($ws){
    if(!svp_need('team') || !($uid=svp_member_target($ws)))return;
    $role=svp_post('role');
    if(!isset(SVP_ROLES[$role])){svp_error('Unknown role.');return;}
    update_user_meta($uid,'_svp_role',$role);
    svp_log($ws,get_userdata($uid)->display_name.' is now '.SVP_ROLES[$role]);
    svp_done('Role updated.',svp_url('app',['v'=>'team']));
}
function svp_do_remove_member($ws){
    if(!svp_need('team') || !($uid=svp_member_target($ws)))return;
    delete_user_meta($uid,'_svp_ws');
    delete_user_meta($uid,'_svp_role');
    svp_log($ws,'Removed '.get_userdata($uid)->display_name);
    svp_done('Removed from the workspace. Their login no longer opens it.',svp_url('app',['v'=>'team']));
}

/* ---------- Billing ---------- */
function svp_do_plan($ws){
    if(!svp_need('billing'))return;
    $plan=svp_post('plan');$cycle=svp_post('cycle')==='year'?'year':'month';
    if(!isset(SVP_PLANS[$plan])){svp_error('Unknown plan.');return;}
    $limits=SVP_PLANS[$plan];$use=svp_usage($ws);
    foreach(['skus'=>'products','seats'=>'seats (members and open invitations)','orders'=>'open purchase orders'] as $k=>$label){
        if($limits[$k] && $use[$k]>$limits[$k]){svp_error($limits['name'].' allows '.$limits[$k].' '.$label.' and you use '.$use[$k].'. Remove some first.');return;}
    }
    if($plan===svp_plan_key($ws) && svp_meta($ws,'status')==='active' && $cycle===svp_meta($ws,'cycle')){svp_error('You are already on this plan.');return;}
    if($limits['month']){
        /* A payment integration returns a hosted checkout URL here and calls svp_set_plan() from its webhook. */
        $checkout=apply_filters('svp_checkout_url','',$ws,$plan,$cycle);
        if($checkout){wp_redirect($checkout);exit;}
        if(!get_option('svp_demo_billing')){svp_error('Online payments are not connected yet. Book a setup call and we will switch your plan.');return;}
    }
    svp_set_plan($ws,$plan,$cycle,$limits['month']?'demo':'free');
    svp_log($ws,'Changed plan to '.$limits['name']);
    svp_done('You are on '.$limits['name'].'.'.($limits['month'] && get_option('svp_demo_billing')?' Demo billing is on, so no card was charged.':''),svp_url('app',['v'=>'billing']));
}

/* ---------- Reviews ---------- */
function svp_do_review(){
    $ws=svp_user_ws();
    if(!$ws){svp_error('Only workspace members can review Shelfvio.');return;}
    if(get_posts(['post_type'=>'svp_review','post_status'=>['publish','pending'],'author'=>get_current_user_id(),'numberposts'=>1,'fields'=>'ids'])){svp_error('You have already sent a review. Thank you!');return;}
    $rating=svp_post_int('rating',0,5);
    $title=svp_post('item_title');
    $text=sanitize_textarea_field(wp_unslash($_POST['review_text']??''));
    if($rating<1){svp_error('Choose a rating from 1 to 5.');return;}
    if(mb_strlen($title)<3 || mb_strlen($text)<40){svp_error('Add a short title and at least a couple of sentences.');return;}
    $r=wp_insert_post(['post_type'=>'svp_review','post_status'=>'pending','post_title'=>mb_substr($title,0,90),'post_content'=>mb_substr($text,0,1500),'post_author'=>get_current_user_id()]);
    svp_set($r,'rating',$rating);
    svp_set($r,'store',get_the_title($ws));
    svp_set($r,'store_type',svp_post('store_type'));
    svp_set($r,'role',SVP_ROLES[svp_user_role()]);
    svp_done('Thanks! Your review will appear after a quick check.',svp_url('reviews'));
}

/* ---------- Setup-call booking ---------- */
function svp_do_book(){
    if(!wp_verify_nonce($_POST['svp_nonce']??'','svp_book')){svp_error('This form expired. Please try again.');return;}
    if(svp_post('website')!==''){svp_error('Booking failed.');return;}
    $name=svp_post('your_name');
    $email=sanitize_email(wp_unslash($_POST['user_email']??''));
    $store=svp_post('store_name');
    $size=svp_post('catalogue');
    $ts=(int)svp_post('slot');
    $slots=svp_slots();
    $valid=false;
    foreach($slots as $day)if(isset($day[$ts]))$valid=true;
    if(mb_strlen($name)<2){svp_error('Enter your name.');return;}
    if(!is_email($email)){svp_error('Enter a valid email address.');return;}
    if(!$valid){svp_error('Choose one of the open times.');return;}
    $b=wp_insert_post(['post_type'=>'svp_booking','post_status'=>'private','post_title'=>$name.' · '.wp_date('D M j, g:i a',$ts),
        'post_content'=>mb_substr(sanitize_textarea_field(wp_unslash($_POST['note']??'')),0,1000)]);
    // Atomic reservation: only one booking can create the slot's option row.
    if(!add_option('svp_slot_'.$ts,$b,'','no')){
        wp_delete_post($b,true);
        svp_error('Someone booked that time a moment ago. Please choose another.');
        return;
    }
    foreach(['email'=>$email,'store'=>$store,'catalogue'=>$size,'slot'=>$ts] as $k=>$v)svp_set($b,$k,$v);
    $when=wp_date('l, F j \a\t g:i a T',$ts);
    wp_mail($email,'Your Shelfvio setup call: '.$when,"Hi $name,\n\nYou're booked for a 25-minute setup call on $when. We'll email a video link the day before.\n\nTo get the most out of it, have a sales export from your POS ready (last 3 to 6 months).");
    wp_mail(get_option('admin_email'),'New setup call: '.$name,"$name ($email) from ".($store?:'an unnamed store').", $size products, booked $when.");
    $GLOBALS['svp_booked']=['name'=>$name,'when'=>$when,'email'=>$email];
}
