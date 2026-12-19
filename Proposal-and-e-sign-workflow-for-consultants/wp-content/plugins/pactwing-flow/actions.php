<?php
defined('ABSPATH') || exit;
$action=pw_field('pw_action');
if(!wp_verify_nonce(pw_field('pw_nonce'),'pw_'.$action)) wp_die('This form expired. Reload the page and try again.','Pactwing',['response'=>403]);
$uid=get_current_user_id();
$email=pw_field('email');
$name=pw_field('pw_name');

if(is_page(['login','signup']) && !$uid && in_array($action,['login','signup'],true)) {
    $password=is_string($_POST['password']??null) ? wp_unslash($_POST['password']) : '';
    $next=pw_query('invite') ? ['invite'=>pw_query('invite'),'space'=>absint(pw_query('space'))] : [];
    $back=pw_url($action,$next);
    if($action==='signup') {
        if(!$name || !pw_field('company') || !is_email($email) || strlen($password)<10 || strlen($password)>4096) pw_go($back,'Enter your name, workspace, email and a password of at least 10 characters.');
        $new=wp_insert_user(['user_login'=>'pw_'.wp_generate_password(16,false),'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'role'=>'subscriber']);
        if(is_wp_error($new)) pw_go($back,'Could not register that address. Try logging in.');
        update_user_meta($new,'pw_name',pw_field('company'));
        wp_set_auth_cookie($new);
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>!!pw_field('remember')],is_ssl());
        if(is_wp_error($user)) pw_go($back,'Check your email and password and try again.');
    }
    pw_go($next ? pw_url('join',$next) : pw_app());
}

$docs=pw_table('docs');
if(is_page('sign') && $action==='sign' && ($d=pw_public_doc())) {
    if(pw_role((int)$d->space)) pw_go(pw_link($d),'Workspace members cannot sign for clients.');
    if(!$name || strlen($name)>150 || !pw_field('consent') || strcasecmp($email,$d->email)) pw_go(pw_link($d),'Enter the intended recipient’s email, your full name and your consent.');
    if($wpdb->query($wpdb->prepare("UPDATE $docs SET status='Signed',signed=%d,signer=%s WHERE id=%d AND version=%d AND status IN ('Sent','Viewed')",time(),$name,$d->id,$d->version))) {
        pw_alert($d->space,$name.' signed '.$d->title.'.',$d->id);
        do_action('pactwing_signed',$d->id);
    }
    pw_go(pw_link($d));
}

if(!$uid) pw_go(pw_url('login'));
if(is_page('join') && $action==='accept') {
    $owner=absint(pw_query('space'));
    $invites=(array)get_user_meta($owner,'pw_invites',true);
    $key=pw_query('invite');
    $invite=$invites[$key]??null;
    if(!$invite || $invite['expires']<time() || strcasecmp(wp_get_current_user()->user_email,$invite['email']) || $owner===$uid) wp_die('Invalid or expired invitation for this account.');
    $members=get_user_meta($owner,'pw_team',true)?:[];
    if(count($members)+1>=pw_plans()[pw_plan($owner)][2]) wp_die('This workspace is full.');
    $members[$uid]=$invite['role'];
    update_user_meta($owner,'pw_team',$members);
    unset($invites[$key]);
    update_user_meta($owner,'pw_invites',$invites);
    update_user_meta($uid,'pw_spaces',array_unique(array_merge(get_user_meta($uid,'pw_spaces',true)?:[],[$owner])));
    update_user_meta($uid,'pw_active',$owner);
    pw_alert($owner,wp_get_current_user()->display_name.' joined the workspace.');
    pw_go(pw_app());
}
if(!is_page('workspace')) wp_die('Invalid action.');
$space=pw_space();
if($space!==absint(pw_field('current_space'))) pw_go(pw_app(),'The active workspace changed. Please try again.');
$role=pw_role($space);
if($action==='switch' && pw_role($dest=absint(pw_field('destination')))) {
    update_user_meta($uid,'pw_active',$dest);
    pw_go(pw_app());
}
if($action==='read'){
    update_user_meta($uid,'pw_seen_'.$space,absint(pw_field('last')));
    pw_go(pw_app('alerts'),'All caught up.');
}
if($role==='Owner'){
    $team=pw_app('team');
    if($action==='rename' && $name) {
        update_user_meta($space,'pw_name',$name);
        pw_go($team,'Workspace name saved.');
    }
    if($action==='plan' && isset(pw_plans()[pw_field('plan')])) {
        update_user_meta($space,'pw_request',pw_field('plan'));
        pw_alert($space,'Requested a change to '.pw_field('plan').'.');
        pw_go(pw_app('billing'),'Request recorded. Your plan stays active until the administrator confirms the change.');
    }
    $members=get_user_meta($space,'pw_team',true)?:[];
    $invites=get_user_meta($space,'pw_invites',true)?:[];
    $level=pw_field('level');
    if($action==='revoke') {
        unset($invites[pw_field('token')]);
        update_user_meta($space,'pw_invites',$invites);
        pw_go($team,'Invite revoked.');
    }
    if($action==='invite' && in_array($level,['Editor','Viewer'],true)) {
        if(!is_email($email) || strcasecmp(wp_get_current_user()->user_email,$email)===0 || isset($members[email_exists($email)])) pw_go($team,'Use a valid email for a new member.');
        if(count($members)+1>=pw_plans()[pw_plan($space)][2]) pw_go($team,'Your plan has no remaining team seats.');
        foreach($invites as $token=>$item) if(!strcasecmp($item['email'],$email) || $item['expires']<time()) unset($invites[$token]);
        $invites[wp_generate_password(36,false)]=['role'=>$level,'email'=>$email,'expires'=>time()+7*DAY_IN_SECONDS];
        update_user_meta($space,'pw_invites',$invites);
        pw_go($team,'Invitation created. Copy the link below and share it privately.');
    }
    $member=absint(pw_field('member'));
    if($action==='role' && isset($members[$member]) && in_array($level,['Editor','Viewer','Remove'],true)) {
        if($level==='Remove') unset($members[$member]);
        else $members[$member]=$level;
        update_user_meta($space,'pw_team',$members);
        pw_alert($space,'Team permissions updated.');
        pw_go($team,'Team permissions saved.');
    }
}
if(!pw_editable($space)) wp_die('You do not have permission for this action.','Pactwing',['response'=>403]);
$id=absint(pw_field('doc'));
$doc=$id ? pw_doc($id,$space) : null;
if($id && (!$doc || $doc->version!=absint(pw_field('version')))) pw_go(pw_app('proposals'),'Proposal changed. Open it again.');
$where=['id'=>$id,'space'=>$space,'status'=>'Draft','version'=>$doc->version??0];
if($action==='save'){
    $scope=is_string($_POST['scope']??null)?sanitize_textarea_field(wp_unslash($_POST['scope'])):'';
    $amount=pw_field('amount');
    $title=pw_field('pw_title');
    if(!$scope || strlen($scope)>60000 || !$name || !$title || !is_email($email) || !preg_match('/^\d{1,9}(\.\d{1,2})?$/',$amount)) wp_go(pw_app('edit',$id),'Check all fields and enter a valid fee.');
    $data=['title'=>$title,'scope'=>$scope,'client'=>$name,'email'=>$email,'cents'=>(int)round($amount*100)];
    if($id) {
        $changed=$wpdb->update($docs,$data+['version'=>$doc->version+1],$where);
    }else{
        $changed=$wpdb->insert($docs,$data+['created'=>time(),'space'=>$space,'author'=>$uid]);
        $id=$wpdb->insert_id;
    }
    if(!$changed) pw_go(pw_app('proposals'),'Unable to save. Check the draft and try again.');
    pw_alert($space,'Draft saved · '.$title,$id);
    pw_go(pw_app('proposal',$id),'Draft saved.');
}
if(!$doc) pw_go(pw_app('proposals'));
if($action==='delete' && $wpdb->delete($docs,$where)){
    $wpdb->delete(pw_table('alerts'),['doc'=>$id,'space'=>$space]);
    pw_go(pw_app('proposals'),'Draft deleted.');
}
if($action==='withdraw' && in_array($doc->status,['Sent','Viewed'],true)){
    $where['status']=$doc->status;
    if($wpdb->update($docs,['status'=>'Withdrawn','version'=>$doc->version+1],$where)){
        pw_alert($space,'Signing link revoked · '.$doc->title,$id);
        pw_go(pw_app('proposal',$id),'Link revoked. Duplicate this proposal to revise it.');
    }
}
if($action==='send' && $doc->status==='Draft'){
    $lock=$wpdb->prefix.'pactwing_'.$space;
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,3)',$lock))) pw_go(pw_app('proposal',$id),'Please try again shortly.');
    $available=pw_usage($space)<pw_plans()[pw_plan($space)][1];
    $sent=$available && $wpdb->update($docs,['status'=>'Sent','sent'=>time(),'sender'=>pw_name($space)],$where);
    $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    if(!$available) pw_go(pw_app('billing'),'Monthly proposal limit reached.');
    if($sent){
        pw_alert($space,'Signing link created · '.$doc->title,$id);
        pw_go(pw_app('proposal',$id),'Share the private link with your client. It expires in 30 days.');
    }
}
pw_go(pw_app('proposals'),'This proposal has changed. Please reopen it.');
