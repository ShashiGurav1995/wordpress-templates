<?php
defined('ABSPATH') || exit;

// Serialize membership changes so simultaneous invitations cannot overfill a plan.
function bl_lock($wid) {
    global $wpdb;
    $key = 'bl_'.md5(DB_NAME.$wpdb->prefix.$wid);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)', $key))) bl_fail('Workspace busy. Please try again.');
    register_shutdown_function(function() use ($wpdb,$key) {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key));
    });
}

function bl_account($action) {
    if (is_user_logged_in()) bl_fail('Please sign out first.');
    $email = bl_value('email');
    $pw = isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if (!is_email($email) || !$pw) bl_fail('Enter a valid email and password.');
    if ($action==='login') {
        $user = wp_signon(['user_login'=>$email,'user_password'=>$pw,'remember'=>isset($_POST['remember'])], is_ssl());
        if (is_wp_error($user)) bl_fail('Email or password did not match. Try again.');
        bl_go('workspace');
    }
    $name = bl_value('fullname');
    $org = bl_value('business');
    $key = bl_value('invite');
    $first = bl_value('first_location');
    $invite = bl_invite($key);
    if (!$name || (!$invite && (!$org || !$first)) || strlen($pw)<10) bl_fail('Enter your details and a password of at least 10 characters.');
    if ($key && !$invite) bl_fail('This invitation has expired. Request a new link.');
    if ($invite) {
        $wid = $invite['workspace'];
        bl_lock($wid);
        if (!bl_invite($key) || strcasecmp($email,$invite['email'])) bl_fail('Use the email on your active invitation.');
        if (count(bl_team($wid))>=BL_PLANS[bl_plan($wid)['plan']][2]) bl_fail('This workspace is full. Contact the owner.');
    }
    $id = wp_insert_user(['user_login'=>'bl_'.wp_generate_password(16,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pw,'role'=>'subscriber']);
    if (is_wp_error($id)) bl_fail('Could not create that account. If your email is registered, log in instead.');
    if ($invite) {
        delete_transient('bl_invite_'.$key);
    } else {
        $wid = $id;
        add_option('bl_org_'.$wid, ['name'=>$org, 'locations'=>[1=>$first], 'next'=>2], '', false);
    }
    update_user_meta($id,'_bl_workspace',$wid);
    update_user_meta($id,'_bl_role',$invite ? $invite['role'] : 'Owner');
    if ($invite) update_user_meta($id,'_bl_location',$invite['location']);
    wp_set_current_user($id);
    wp_set_auth_cookie($id);
    $plan=bl_value('plan');
    bl_go('workspace', !$invite && isset(BL_PLANS[$plan]) && $plan!=='starter' ? ['tab'=>'billing','pick'=>$plan] : []);
}

function bl_manage_team($action,$wid) {
    if (bl_role()!=='Owner') bl_fail();
    bl_lock($wid);
    $role=bl_value('role');
    if ($action==='rename') {
        $org=bl_org($wid);
        $org['name']=bl_value('business');
        if (!$org['name']) bl_fail('Enter a business name.');
        update_option('bl_org_'.$wid,$org);
    } else {
        if (!in_array($role,['Manager','Location lead'],true)) bl_fail();
        $location=$role==='Manager'?0:absint(bl_value('location'));
        if (!$location && $role==='Location lead') bl_fail('Choose a location.');
        if ($location && !isset(bl_locations($wid)[$location])) bl_fail();
        if ($action==='invite') {
            $email=bl_value('email');
            if (!is_email($email) || email_exists($email)) bl_fail('Invite a new team member using an unregistered email.');
            if (count(bl_team($wid))>=BL_PLANS[bl_plan($wid)['plan']][2]) bl_fail('All seats are in use. Choose a larger plan first.');
            $key=wp_generate_password(40,false);
            set_transient('bl_invite_'.$key,['workspace'=>$wid,'email'=>$email,'role'=>$role,'location'=>$location],2*DAY_IN_SECONDS);
            set_transient('bl_latest_'.$wid,$key,2*DAY_IN_SECONDS);
            bl_go('workspace',['tab'=>'team','notice'=>'invited']);
        }
        $member=absint(bl_value('member'));
        if (!$member || $member==get_current_user_id() || get_user_meta($member,'_bl_workspace',true)!=(string)$wid) bl_fail();
        if (bl_role($member)===$role && (int)get_user_meta($member,'_bl_location',true)===$location) {
            bl_go('workspace',['tab'=>'team','notice'=>'updated']);
        }
        update_user_meta($member,'_bl_location',$location);
        update_user_meta($member,'_bl_role',$role);
        // Clear notifications that belonged to the previous scope.
        global $wpdb;
        $wpdb->delete($wpdb->prefix.'bl_alerts',['recipient'=>$member,'workspace'=>$wid]);
    }
    bl_go('workspace',['tab'=>'team','notice'=>'updated']);
}

function bl_location_save($wid) {
    if (bl_role()==='Location lead') bl_fail();
    bl_lock($wid);
    $org=bl_org($wid);
    $name=bl_value('location_name');
    $id=absint(bl_value('location'));
    if (!$name || mb_strlen($name)>100) bl_fail('Enter a location name of up to 100 characters.');
    if ($id && !isset($org['locations'][$id])) bl_fail();
    foreach ($org['locations'] as $key=>$other) {
        if ($key!=$id && strcasecmp($name,$other)===0) bl_fail('This location name is already in use.');
    }
    if (!$id) $id=$org['next']++;
    $org['locations'][$id]=$name;
    update_option('bl_org_'.$wid,$org);
    bl_go('workspace',['tab'=>'locations','notice'=>'updated']);
}
function bl_multiline($key) {
    $value=$_POST[$key]??'';
    return is_string($value)?mb_substr(sanitize_textarea_field(wp_unslash($value)),0,4000):'';
}

function bl_handle_check($action,$wid) {
    global $wpdb;
    $table=$wpdb->prefix.'bl_checks';
    $id=absint(bl_value('record'));
    $row=$id?bl_checks($wid,$id):null;
    $admin=bl_role()!=='Location lead';
    if ($id && !$row) bl_fail('Checklist unavailable.');
    $where=['id'=>$id,'workspace'=>$wid,'revision'=>absint(bl_value('revision'))];
    $locations=bl_locations($wid);
    $data=['updated_by'=>get_current_user_id(),'modified'=>current_time('mysql')];
    if ($action==='delete' && $admin && $row) {
        if (!$wpdb->delete($table,$where)) bl_fail('Checklist changed. Refresh and try again.');
        bl_notify($wid,$locations[$row->location].' · '.$row->title.' deleted',$row->location);
        bl_go('workspace',['tab'=>'checks','notice'=>'deleted']);
    }
    if ($action==='save' && $admin) {
        $loc=absint(bl_value('location'));
        if (!isset($locations[$loc])) bl_fail('Choose a valid location.');
        $title=bl_value('title');
        $due=bl_value('due');
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$due);
        if (!$title || mb_strlen($title)>160 || !$date || $date->format('Y-m-d')!==$due) bl_fail('Enter a title and valid due date.');
        $lines=array_values(array_unique(array_filter(array_map('trim',explode("\n",bl_multiline('steps'))),'strlen')));
        if (!$lines || count($lines)>50) bl_fail('Enter between one and 50 tasks, one per line.');
        $old=$row && $row->location==$loc ? json_decode($row->items,true) : [];
        $kept=array_column($old,'done','text');
        $items=array_map(fn($line)=>['text'=>$line,'done'=>$kept[$line]??false],$lines);
        $state=$row && $old===$items ? $row->state : 'Open';
        $data+=['location'=>$loc,'title'=>$title,'due'=>$due,'state'=>$state,'items'=>wp_json_encode($items,JSON_UNESCAPED_UNICODE),'notes'=>$row && $row->location==$loc ? $row->notes : ''];
    } elseif ($action==='progress' && $row) {
        $intent=bl_value('intent');
        $items=json_decode($row->items,true);
        $notes=bl_multiline('notes');
        if ($intent==='approve' && $admin && $row->state==='In review') {
            $state='Completed';
        } elseif ($intent==='reopen' && $admin) {
            $state='Open';
        } elseif (in_array($row->state,['Open','Issue'],true)) {
            $done=is_array($_POST['done']??null)?$_POST['done']:[];
            foreach ($items as $index=>$item) $items[$index]['done']=isset($done[$index]);
            if ($intent==='flag' && !$notes) bl_fail('Describe the issue in the notes before flagging it.');
            if ($intent==='submit' && in_array(false,array_column($items,'done'),true)) bl_fail('Finish all tasks before submitting for review.');
            $state=match($intent) {
                'flag'=>'Issue', 'submit'=>'In review', 'save'=>$row->state, default=>bl_fail()
            };
        } else bl_fail('This checklist is waiting for manager review or is already complete.');
        $data+=['state'=>$state,'items'=>wp_json_encode($items,JSON_UNESCAPED_UNICODE),'notes'=>$notes];
    } else bl_fail();
    if ($row) {
        $data['revision']=$row->revision+1;
        if (!$wpdb->update($table,$data,$where)) bl_fail('Someone changed this checklist. Reload before saving.');
    } else {
        $data['workspace']=$wid;
        if (!$wpdb->insert($table,$data)) bl_fail('Unable to save this checklist.');
        $id=$wpdb->insert_id;
    }
    $loc=$data['location']??$row->location;
    bl_notify($wid,$locations[$loc].' · '.($data['title']??$row->title).' · '.$data['state'],$loc);
    bl_go('workspace',['tab'=>'check','record'=>$id,'notice'=>'saved']);
}

add_action('template_redirect',function() {
    if (!is_page(['signup','login','workspace'])) return;
    nocache_headers();
    if (is_page('workspace') && !is_user_logged_in()) bl_go('login');
    if (is_page(['login','signup']) && is_user_logged_in()) bl_go('workspace');
    $action=bl_value('bl_action');
    if (!$action || $_SERVER['REQUEST_METHOD']!=='POST') return;
    try {
        if (!wp_verify_nonce(bl_value('_bl_nonce'),'bl_'.$action)) bl_fail('This form expired. Please reload the page.');
        if (in_array($action,['signup','login'],true)) bl_account($action);
        $wid=bl_workspace();
        if (!$wid || !is_user_logged_in() || !in_array(bl_role(),['Owner','Manager','Location lead'],true)) bl_fail();
        if (in_array($action,['rename','invite','role'],true)) bl_manage_team($action,$wid);
        if ($action==='billing') bl_billing($wid);
        if ($action==='read') {
            update_user_meta(get_current_user_id(),'_bl_seen',absint(bl_value('latest')));
            bl_go('workspace',['tab'=>'alerts']);
        }
        if ($action==='location') bl_location_save($wid);
        bl_handle_check($action,$wid);
    } catch (RuntimeException $e) {
        $GLOBALS['bl_error']=$e->getMessage();
    }
});
