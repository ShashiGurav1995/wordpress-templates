<?php
/**
 * Plugin Name: Replyvale Core
 * Description: Private review workspaces, approvals, team management, demo requests and subscriptions for Replyvale.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

function vale_table($key) {
    global $wpdb;
    return $wpdb->prefix.'vale_'.$key;
}
function vale_install() {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $schemas=[
        'orgs'=>"name varchar(120) NOT NULL,
        plan varchar(20) DEFAULT 'free',
        period varchar(10) DEFAULT 'month',
        customer varchar(160) DEFAULT '',
        subscription varchar(160) DEFAULT '',
        billing_status varchar(50) DEFAULT '',
        checkout varchar(255) DEFAULT '',
        checkout_until bigint DEFAULT 0",
        'members'=>"org bigint unsigned NOT NULL,
        account bigint unsigned DEFAULT NULL,
        email varchar(100) NOT NULL,
        role varchar(20) NOT NULL,
        token varchar(80) DEFAULT '',
        expires bigint DEFAULT 0,
        seen bigint DEFAULT 0,
        UNIQUE KEY account (account),
        UNIQUE KEY org_email (org,email)",
        'reviews'=>"org bigint unsigned NOT NULL,
        reviewer varchar(120) NOT NULL,
        platform varchar(30) NOT NULL,
        rating tinyint NOT NULL,
        link text NOT NULL,
        body text NOT NULL,
        assignee bigint unsigned DEFAULT 0,
        reply text NOT NULL,
        stage varchar(20) DEFAULT 'New',
        version bigint unsigned DEFAULT 1,
        updated datetime NOT NULL,
        KEY workspace (org,stage)",
        'events'=>"org bigint unsigned NOT NULL,
        review bigint unsigned DEFAULT 0,
        message text NOT NULL,
        created datetime NOT NULL,
        KEY workspace (org,id)"
    ];
    foreach($schemas as $key=>$fields){
        $table=vale_table($key);
        dbDelta("CREATE TABLE $table (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        $fields,
        PRIMARY KEY  (id)
        ) ENGINE=InnoDB ".$wpdb->get_charset_collate().";");
    }
}
register_activation_hook(__FILE__,'vale_install');
add_action('init',function(){
    register_post_type('vale_request',['label'=>'Replyvale requests','public'=>false,'show_ui'=>true,'show_in_rest'=>false,
        'menu_icon'=>'dashicons-calendar-alt','supports'=>['title','editor'],'capabilities'=>array_fill_keys(
        ['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','edit_published_posts','edit_private_posts','delete_private_posts','delete_published_posts','delete_others_posts','read'],'manage_options'
    )]);
});
function vale_request($subject,$details) {
    return wp_insert_post(['post_type'=>'vale_request','post_status'=>'private','post_title'=>wp_slash($subject),'post_content'=>wp_slash($details)]);
}
function vale_input($key,$default='',$get=false) {
    $value=($get?$_GET:$_POST)[$key]??$default;
    return is_string($value)?trim(wp_unslash($value)):'';
}
function vale_get($key,$default='') {return vale_input($key,$default,true);}
function vale_text($key,$max=120) {return mb_substr(sanitize_text_field(vale_input($key)),0,$max);}
function vale_body($key) {return mb_substr(sanitize_textarea_field(vale_input($key)),0,5000);}
function vale_org($id){
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM ".vale_table('orgs')." WHERE id=%d",$id));
}
function vale_member($id=0){
    global $wpdb;
    $id=$id?:get_current_user_id();
    if(!$id) return null;
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM ".vale_table('members')." WHERE account=%d",$id));
}
function vale_team($org){
    global $wpdb;
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM ".vale_table('members')." WHERE org=%d ORDER BY id",$org));
}
function vale_review($org,$id){
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM ".vale_table('reviews')." WHERE org=%d AND id=%d",$org,$id));
}
function vale_event($org,$text,$id=0) {
    global $wpdb;
    $wpdb->insert(vale_table('events'),['org'=>$org,'message'=>wp_get_current_user()->display_name.' '.$text,'review'=>$id,'created'=>current_time('mysql',true)]);
}
function vale_error($message) {throw new RuntimeException($message);}
function vale_redirect($tab='dashboard',$args=[]){
    wp_safe_redirect(add_query_arg(['tab'=>$tab]+$args,home_url('/workspace/')),303);
    exit;
}
function vale_form($action){
    wp_nonce_field('vale_'.$action,'vale_nonce',false);
    echo '<input type="hidden" name="vale_action" value="'.esc_attr($action).'">';
}
function vale_limit($name,$limit){
    $key='vale_'.$name.'_'.md5(($_SERVER['REMOTE_ADDR']??'').floor(time()/600));
    $count=(int)get_transient($key);
    if($count>=$limit) vale_error('Too many attempts. Please try again in ten minutes.');
    set_transient($key,$count+1,600);
}
function vale_workspace($user,$name){
    global $wpdb;
    if(!$name || vale_member($user->ID)) vale_error('Check your workspace details.');
    if(!$wpdb->insert(vale_table('orgs'),['name'=>$name])) vale_error('Could not save the workspace.');
    $org=$wpdb->insert_id;
    if(!$wpdb->insert(vale_table('members'),['org'=>$org,'role'=>'Owner','account'=>$user->ID,'email'=>$user->user_email])){
        $wpdb->delete(vale_table('orgs'),['id'=>$org]);
        vale_error('Could not add the workspace owner.');
    }
}
function vale_invite($token){
    global $wpdb;
    if(!$token) return null;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.vale_table('members').' WHERE token=%s AND expires>%d AND account IS NULL',hash('sha256',$token),time()));
}
function vale_auth($action){
    global $wpdb;
    vale_limit($action,$action==='login'?20:10);
    $email=vale_text('email',100);
    $password=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if($action==='login'){
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>isset($_POST['remember'])],is_ssl());
        if(is_wp_error($user)) vale_error('Check your email and password and try again.');
    }else{
        $name=vale_text('fullname',80);
        $org=vale_text('org');
        $token=vale_text('invite');
        $invite=vale_invite($token);
        if($token && (!$invite || strcasecmp($invite->email,$email))) vale_error('This invitation is invalid or has expired. Ask the owner for a new link.');
        if(!$name || (!$org && !$invite) || !is_email($email) || strlen($password)<10 || strlen($password)>256) vale_error('Enter a valid email, your details and a password of at least 10 characters.');
        $id=wp_insert_user(['user_login'=>'rv_'.wp_generate_password(18,false),'user_email'=>$email,'display_name'=>$name,'user_pass'=>$password,'role'=>'subscriber']);
        if(is_wp_error($id)) vale_error('Could not register this email. If you have an account, log in.');
        $user=get_userdata($id);
        try {
            if($invite){
                if(!$wpdb->update(vale_table('members'),['account'=>$id,'expires'=>0,'token'=>''],['id'=>$invite->id,'token'=>$invite->token,'account'=>null])) vale_error('This invitation is no longer available.');
            } else vale_workspace($user,$org);
        } catch(RuntimeException $e) {
            require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($id);throw $e;
        }
        wp_set_auth_cookie($id,true,is_ssl());
    }
    wp_set_current_user($user->ID);
    $m=vale_member();
    if($action==='signup' && $m) vale_event($m->org,$m->role==='Owner'?'created the workspace.':'joined the team.');
    $plan=vale_text('plan');
    if($plan && $plan!=='free' && $m && $m->role==='Owner') vale_redirect('billing',['plan'=>$plan,'period'=>vale_text('period')]);
    vale_redirect();
}
function vale_manage($m,$action){
    global $wpdb;
    if($m->role!=='Owner') vale_error('Only the workspace owner can manage members and billing.');
    $org=vale_org($m->org);
    $table=vale_table('members');
    $role=vale_text('role');
    if($action==='billing') vale_checkout($org);
    if($action==='rename'){
        $name=vale_text('org');
        if(!$name) vale_error('Enter a business name.');
        $wpdb->update(vale_table('orgs'),['name'=>$name],['id'=>$m->org]);
    } elseif($action==='invite'){
        if(!in_array($role,['Manager','Contributor'],true)) vale_error('Select a team role.');
        $email=vale_text('email',100);
        if(!is_email($email) || email_exists($email)) vale_error('Use a valid email that is not already registered.');
        $token=wp_generate_password(40,false);
        // Serialize seat checks across concurrent invitations.
        $wpdb->query('START TRANSACTION');
        $wpdb->get_var($wpdb->prepare('SELECT id FROM '.vale_table('orgs').' WHERE id=%d FOR UPDATE',$org->id));
        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE org=%d AND account IS NULL AND expires<%d",$m->org,time()));
        if(count(vale_team($m->org))>=vale_plans()[$org->plan]['seats']){
            $wpdb->query('ROLLBACK');vale_error('This plan is full. Remove a member or choose a larger plan.');
        }
        if(!$wpdb->insert($table,['org'=>$m->org,'email'=>$email,'role'=>$role,'token'=>hash('sha256',$token),'expires'=>time()+7*DAY_IN_SECONDS])){
            $wpdb->query('ROLLBACK');vale_error('An invitation already exists for that email.');
        }
        $wpdb->query('COMMIT');
        set_transient('vale_link_'.$m->account,$token,600);
        vale_redirect('team',['notice'=>'invite']);
    }else{
        $target=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d AND org=%d",intval(vale_input('id')),$m->org));
        if(!$target || $target->role==='Owner') vale_error('Choose another team member.');
        if($action==='remove'){
            $wpdb->delete($table,['id'=>$target->id,'org'=>$m->org]);
            if($target->account) $wpdb->update(vale_table('reviews'),['assignee'=>0],['org'=>$m->org,'assignee'=>$target->account]);
        }elseif($action==='role' && in_array($role,['Manager','Contributor'],true)){
            $wpdb->update($table,['role'=>$role],['id'=>$target->id,'org'=>$m->org]);
        }else vale_error('Invalid role.');
    }
    vale_event($m->org,'updated workspace settings.');
    vale_redirect('team',['notice'=>'saved']);
}
function vale_sources(){return ['Google','Facebook','Yelp','Trustpilot','Tripadvisor','Other'];}
function vale_work($m,$action){
    global $wpdb;
    $id=absint(vale_input('id'));
    $table=vale_table('reviews');
    $review=vale_review($m->org,$id);
    $manage=in_array($m->role,['Owner','Manager'],true);
    if(($id && !$review) || (!$id && $action!=='record')) vale_error('Review unavailable.');
    $where=['org'=>$m->org,'id'=>$id,'version'=>intval(vale_input('version'))];
    if($action==='delete'){
        if(!$manage) vale_error('Only a manager or owner can delete reviews.');
        if(!$wpdb->delete($table,$where)) vale_error('Review changed. Refresh before deleting.');
        vale_event($m->org,'deleted a review.');
        vale_redirect('inbox',['notice'=>'deleted']);
    }
    $data=['updated'=>current_time('mysql',true),'version'=>1+(int)($review->version??0)];
    if($action==='record'){
        if($review && !$manage) vale_error('Only managers and owners can edit a source review.');
        $data+=['reviewer'=>vale_text('reviewer'),'platform'=>vale_text('platform'),'rating'=>intval(vale_input('rating')),'body'=>vale_body('body'),'link'=>esc_url_raw(vale_input('link'),['https','http']),'assignee'=>absint(vale_input('assignee')),'stage'=>'New','reply'=>$review->reply??''];
        if(!$data['reviewer'] || !$data['body'] || !in_array($data['platform'],vale_sources(),true) || $data['rating']<1 || $data['rating']>5) vale_error('Enter the reviewer, rating, platform and review.');
        if($data['assignee'] && (vale_member($data['assignee'])->org??null)!==$m->org) vale_error('Select someone from your team.');
        if($review && $review->reply) $data['stage']='Draft';
        $text=($id?'updated':'added').' a '.$data['rating'].'-star review from '.$data['reviewer'];
        if($data['assignee']) $text.=' assigned to '.get_userdata($data['assignee'])->display_name;
    }else{
        $transition=vale_text('step');
        $stage=$review->stage;
        $allowed=['New'=>['Draft','Pending'],'Draft'=>['Draft','Pending'],'Pending'=>['Draft','Approved'],'Approved'=>['Draft','Replied'],'Replied'=>['Draft']];
        if(!in_array($transition,$allowed[$stage]??[],true)) vale_error('Refresh the page to see the latest review status.');
        if(!$manage && (!in_array($stage,['New','Draft'],true) || ($review->assignee && $review->assignee!==$m->account))) vale_error('You cannot change this reply.');
        $reply=in_array($stage,['New','Draft'],true)?vale_body('reply'):$review->reply;
        if(!$reply) vale_error('Write a reply first.');
        $data+=['stage'=>$transition,'reply'=>$reply];
        $text=['Draft'=>'saved a draft','Pending'=>'requested approval','Approved'=>'approved a reply','Replied'=>'marked a reply as posted'][$transition].' for '.$review->reviewer;
    }
    if($id){
        if(!$wpdb->update($table,$data,$where)) vale_error('Someone else changed this review. Refresh before continuing.');
    }else{
        if(!$wpdb->insert($table,$data+['org'=>$m->org])) vale_error('Could not create the review.');
        $id=$wpdb->insert_id;
    }
    vale_event($m->org,$text.'.',$id);
    vale_redirect('review',['id'=>$id,'notice'=>'saved']);
}
require_once __DIR__.'/billing.php';
add_action('template_redirect',function(){
    global $wpdb;
    if(!is_page(['workspace','signup','login','book-a-demo'])) return;
    nocache_headers();
    if(is_page('workspace') && !is_user_logged_in()){wp_safe_redirect(home_url('/login/'));exit;}
    if(is_page(['signup','login']) && is_user_logged_in()) vale_redirect();
    if($_SERVER['REQUEST_METHOD']!=='POST') return;
    $action=vale_text('vale_action');
    try {
        if(!$action || !wp_verify_nonce(vale_text('vale_nonce'),'vale_'.$action)) vale_error('This form has expired. Refresh and try again.');
        if(is_page('book-a-demo') && $action==='book'){
            vale_limit('demo',8);
            $email=vale_text('email',100);$date=vale_text('date');$name=vale_text('fullname');$org=vale_text('org');
            if(!$name || !$org || !is_email($email) || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || $date<wp_date('Y-m-d') || gmdate('Y-m-d',strtotime($date))!==$date) vale_error('Enter your details and a valid preferred date.');
            if(!vale_request("Demo request · $org · $date","Name: $name\nEmail: $email\nBusiness: $org\nRequested date: $date\n".vale_body('message'))) vale_error('Unable to save. Please try again.');
            wp_safe_redirect(home_url('/book-a-demo/?requested=1'),303);exit;
        }
        if(in_array($action,['login','signup'],true)&&is_page($action)) vale_auth($action);
        if(!is_page('workspace')||!is_user_logged_in()) vale_error('Please sign in.');
        if($action==='workspace'){vale_workspace(wp_get_current_user(),vale_text('org'));vale_redirect();}
        $m=vale_member();
        if(!$m) vale_error('Create a workspace first.');
        if(in_array($action,['rename','role','remove','invite','billing'],true)) vale_manage($m,$action);
        if(in_array($action,['record','respond','delete'],true)) vale_work($m,$action);
        if($action==='read'){
            $wpdb->update(vale_table('members'),['seen'=>absint(vale_input('last'))],['id'=>$m->id]);
            vale_redirect('alerts');
        }
    }catch(RuntimeException $e){$GLOBALS['vale_error']=$e->getMessage();}
},1);
