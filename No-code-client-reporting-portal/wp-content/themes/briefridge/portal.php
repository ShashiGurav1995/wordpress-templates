<?php
defined('ABSPATH') || exit;

function ridge_install(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}ridge_reports (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        title varchar(120) NOT NULL,
        client varchar(100) NOT NULL,
        period varchar(80) NOT NULL,
        summary text NOT NULL,
        metrics longtext NOT NULL,
        token varchar(64) DEFAULT NULL,
        updated bigint unsigned NOT NULL,
        revision bigint unsigned NOT NULL DEFAULT 1,
        PRIMARY KEY  (id),
        UNIQUE KEY token (token),
        KEY workspace (workspace)
    ) $charset;");
    dbDelta("CREATE TABLE {$wpdb->prefix}ridge_events (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        message varchar(360) NOT NULL,
        happened bigint unsigned NOT NULL,
        PRIMARY KEY  (id),
        KEY workspace (workspace)
    ) $charset;");
}
function ridge_plans(){
    return [
        'free'=>['name'=>'Free','monthly'=>0,'yearly'=>0,'reports'=>3,'seats'=>2],
        'studio'=>['name'=>'Studio','monthly'=>24,'yearly'=>240,'reports'=>30,'seats'=>8],
        'agency'=>['name'=>'Agency','monthly'=>69,'yearly'=>690,'reports'=>200,'seats'=>25]
    ];
}
function ridge_fail($msg,$code=400){ wp_send_json_error($msg,$code); }
function ridge_field($key,$length=120){
    return is_string($_POST[$key] ?? null) ? mb_substr(sanitize_text_field(wp_unslash($_POST[$key])),0,$length) : '';
}
function ridge_log($space,$message){
    global $wpdb;
    $wpdb->insert($wpdb->prefix.'ridge_events',['workspace'=>$space,'message'=>mb_substr($message,0,360),'happened'=>time()]);
}
function ridge_subscription($space){
    return get_user_meta($space,'ridge_subscription',true) ?: ['plan'=>'free','cycle'=>'monthly','state'=>'free'];
}
function ridge_members($space){
    $list=get_users(['meta_key'=>'ridge_workspace','meta_value'=>(string)$space]);
    return array_map(fn($u)=>['id'=>$u->ID,'name'=>$u->display_name,'email'=>$u->user_email,
        'role'=>$u->ID===$space?'Owner':get_user_meta($u->ID,'ridge_role',true)],$list);
}
function ridge_create($id,$name){
    update_user_meta($id,'ridge_workspace',$id);
    update_user_meta($id,'ridge_name',$name);
    ridge_log($id,'Workspace created. Start with your first client report.');
}
function ridge_auth($op){
    if (is_user_logged_in()) ridge_fail('Please log out to use another account.');
    $key='ridge_attempts_'.md5($_SERVER['REMOTE_ADDR'] ?? '');
    $count=(int)get_transient($key);
    if($count>=15) ridge_fail('Please wait a minute before trying again.',429);
    set_transient($key,$count+1,60);
    $email=ridge_field('email',160);
    $password=is_string($_POST['password'] ?? null) ? wp_unslash($_POST['password']) : '';
    if ($op==='login'){
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if (is_wp_error($user)) ridge_fail('Please check your email and password.');
        wp_send_json_success();
    }
    $name=ridge_field('name',80);
    $workspace=ridge_field('workspace',80);
    $token=ridge_field('invite');
    if (!$name || (!$workspace && !$token) || !is_email($email) || strlen($password)<10 || strlen($password)>256)
        ridge_fail('Enter a name, a valid email and a password with at least 10 characters.');
    if ($token){
        $invite=get_transient('ridge_invite_'.$token);
        if (!$invite || strcasecmp($invite['email'],$email)) ridge_fail('Use a valid invitation and the invited email address.');
        $space=$invite['workspace'];
        if (!get_user_meta($space,'ridge_name',true) || count(ridge_members($space))>=ridge_plans()[ridge_subscription($space)['plan']]['seats'])
            ridge_fail('No seats are available. Contact the workspace owner.');
    }
    $id=wp_insert_user(['display_name'=>$name,'user_login'=>'ridge_'.wp_generate_password(20,false),
        'user_email'=>$email,'user_pass'=>$password,'role'=>'subscriber']);
    if (is_wp_error($id)) ridge_fail('Unable to register. If you already have an account, please log in.');
    if ($token){
        delete_transient('ridge_invite_'.$token);
        update_user_meta($id,'ridge_workspace',$space);
        update_user_meta($id,'ridge_role',$invite['role']);
        ridge_log($space,$name.' joined the workspace.');
    } else ridge_create($id,$workspace);
    wp_set_auth_cookie($id,true);
    wp_send_json_success();
}
function ridge_metrics(){
    $raw=$_POST['metrics'] ?? '';
    $rows=is_string($raw) ? json_decode(wp_unslash($raw),true) : null;
    if (!is_array($rows) || !$rows || count($rows)>8) ridge_fail('Include between one and eight metrics.');
    $metrics=[];
    foreach ($rows as $row){
        if (!is_array($row) || !is_string($row['label'] ?? null)) ridge_fail('Enter a metric name.');
        $label=mb_substr(sanitize_text_field($row['label']),0,60);
        $values=$row['values'] ?? null;
        $unit=$row['unit'] ?? '';
        if (!$label || !in_array($unit,['number','usd','percent'],true) || !is_array($values) || count($values)<2 || count($values)>52)
            ridge_fail('Each metric needs a label and 2 to 52 measurements.');
        foreach ($values as $n) {
            if (!is_numeric($n) || !is_finite((float)$n) || abs((float)$n)>1000000000000) ridge_fail('Use valid numbers up to 1 trillion.');
        }
        $metrics[]=['label'=>$label,'unit'=>$unit,'values'=>array_map('floatval',array_values($values))];
    }
    return wp_json_encode($metrics);
}
function ridge_public(){
    global $wpdb;
    $token=ridge_field('key');
    if (strlen($token)!==40) ridge_fail('This report link is unavailable.',404);
    $row=$wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}ridge_reports WHERE token=%s",$token),ARRAY_A);
    if (!$row || !hash_equals($row['token'],$token)) ridge_fail('This link is invalid or has been revoked.',404);
    $space=(int)$row['workspace'];
    $row['metrics']=json_decode($row['metrics'],true);
    unset($row['token'],$row['workspace'],$row['id'],$row['revision']);
    wp_send_json_success(['name'=>get_user_meta($space,'ridge_name',true),'report'=>$row]);
}
function ridge_updates($space,$user){
    global $wpdb;
    $events=$wpdb->get_results($wpdb->prepare("SELECT id,message,happened FROM {$wpdb->prefix}ridge_events WHERE workspace=%d ORDER BY id DESC LIMIT 20",$space),ARRAY_A);
    // Viewer alerts must never include draft titles, staff names or billing changes.
    if ($user!==$space && get_user_meta($user,'ridge_role',true)==='Viewer') {
        $events=array_slice($events,0,1);
        if ($events) $events[0]['message']='Workspace updated. Open Reports to see published work.';
    }
    return ['events'=>$events,'seen'=>(int)get_user_meta($user,'ridge_seen',true)];
}
function ridge_api(){
    global $wpdb;
    if (!check_ajax_referer('ridge','nonce',false)) ridge_fail('Session expired. Reload to continue.',403);
    $op=ridge_field('op');
    if (in_array($op,['signup','login'],true)) ridge_auth($op);
    if ($op==='public') ridge_public();
    $user=get_current_user_id();
    if (!$user) ridge_fail('Please sign in.',401);
    $space=(int)get_user_meta($user,'ridge_workspace',true);
    if (!$space && $op==='create' && ridge_field('workspace')){
        ridge_create($user,ridge_field('workspace',80));
        $space=$user;
    }
    if (!$space || !get_user_meta($space,'ridge_name',true)) ridge_fail('Workspace access unavailable.',403);
    $owner=$space===$user;
    $role=$owner?'Owner':get_user_meta($user,'ridge_role',true);
    if (!in_array($role,['Owner','Editor','Viewer'],true)) ridge_fail('Access denied.',403);
    $sub=ridge_subscription($space);
    $plan=ridge_plans()[$sub['plan']];
    $table=$wpdb->prefix.'ridge_reports';
    $id=absint(ridge_field('id'));
    $actor=wp_get_current_user()->display_name;
    $count=(int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE workspace=%d",$space));
    if ($op==='seen' || $op==='poll'){
        if ($op==='seen') update_user_meta($user,'ridge_seen',$id);
        wp_send_json_success(ridge_updates($space,$user));
    }
    if (in_array($op,['save','publish','revoke','delete'],true)){
        if ($role==='Viewer') ridge_fail('Editor access required.',403);
        $where=['id'=>$id,'workspace'=>$space,'revision'=>absint(ridge_field('revision'))];
        if ($id){
            $old=$wpdb->get_row($wpdb->prepare("SELECT title,revision,token FROM $table WHERE id=%d AND workspace=%d",$id,$space));
            if (!$old || $where['revision']!==(int)$old->revision) ridge_fail('This report changed. Reload before editing again.',409);
        } elseif ($op!=='save') ridge_fail('Select a report.');
        $changes=['updated'=>time(),'revision'=>$where['revision']+1];
        if ($op==='save'){
            $title=ridge_field('title');
            $client=ridge_field('client',100);
            $period=ridge_field('period',80);
            if (!$title || !$client || !$period) ridge_fail('Add a title, client and reporting period.');
            $changes+=['title'=>$title,'client'=>$client,'period'=>$period,'metrics'=>ridge_metrics(),
                'summary'=>mb_substr(sanitize_textarea_field(wp_unslash($_POST['summary'] ?? '')),0,3000)];
            if (!$id && $count >= $plan['reports']) ridge_fail('Your plan’s report limit is reached.');
            $ok=$id ? $wpdb->update($table,$changes,$where) : $wpdb->insert($table,$changes+['workspace'=>$space]);
            $message=($id?'updated ':'created ').$title;
        } elseif ($op==='delete'){
            $ok=$wpdb->delete($table,$where);
            $message='deleted '.$old->title;
        } else {
            if (($op==='publish')===(bool)$old->token) ridge_fail('Report visibility already changed.');
            $changes['token']=$op==='publish'?wp_generate_password(40,false):null;
            $ok=$wpdb->update($table,$changes,$where);
            $message=($op==='publish'?'published ':'revoked access to ').$old->title;
        }
        if (!$ok) ridge_fail('Unable to save. Reload to check for changes.',409);
        ridge_log($space,$actor.' '.$message.'.');
    } elseif (in_array($op,['invite','role','remove','billing','rename'],true)){
        if (!$owner) ridge_fail('Workspace owner access required.',403);
        $new_role=ridge_field('role');
        if (in_array($op,['invite','role'],true) && !in_array($new_role,['Editor','Viewer'],true)) ridge_fail('Choose a role.');
        if ($op==='invite'){
            $email=ridge_field('email',160);
            if (!is_email($email) || email_exists($email)) ridge_fail('Enter an email that is new to Briefridge.');
            if (count(ridge_members($space)) >= $plan['seats']) ridge_fail('All seats are in use.');
            $token=wp_generate_password(36,false);
            set_transient('ridge_invite_'.$token,['email'=>$email,'role'=>$new_role,'workspace'=>$space],2*DAY_IN_SECONDS);
            wp_send_json_success(add_query_arg('invite',$token,ridge_url('signup')));
        } elseif ($op==='billing'){
            $slug=ridge_field('plan');
            $cycle=ridge_field('cycle');
            $target=ridge_plans()[$slug] ?? null;
            if (!$target || !in_array($cycle,['monthly','yearly'],true)) ridge_fail('Select a valid plan.');
            if ($count>$target['reports'] || count(ridge_members($space))>$target['seats']) ridge_fail('Reduce reports or seats before switching.');
            $selection=['plan'=>$slug,'cycle'=>$cycle,'state'=>$slug==='free'?'free':'preview'];
            $checkout=apply_filters('briefridge_checkout_url','',$space,$selection,$sub);
            if ($checkout) wp_send_json_success(['checkout'=>esc_url_raw($checkout,['https'])]);
            update_user_meta($space,'ridge_subscription',$selection);
            do_action('briefridge_plan_changed',$space,$selection,$sub);
            ridge_log($space,'Plan changed to '.$target['name'].'.');
        } elseif ($op==='rename'){
            $name=ridge_field('workspace',80);
            if (!$name) ridge_fail('Enter a workspace name.');
            update_user_meta($space,'ridge_name',$name);
            ridge_log($space,'Workspace renamed to '.$name.'.');
        } else {
            if (!$id || $space===$id || (int)get_user_meta($id,'ridge_workspace',true)!==$space) ridge_fail('Team member unavailable.');
            if ($op==='remove'){
                delete_user_meta($id,'ridge_workspace');
                delete_user_meta($id,'ridge_role');
                delete_user_meta($id,'ridge_seen');
            } else update_user_meta($id,'ridge_role',$new_role);
            ridge_log($space,$actor.' updated team access.');
        }
    } elseif (!in_array($op,['load','create'],true)) ridge_fail('Unknown request.');
    $filter=$role==='Viewer'?' AND token IS NOT NULL':'';
    $rows=$wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE workspace=%d $filter ORDER BY updated DESC,id DESC",$space),ARRAY_A);
    foreach ($rows as &$r){
        $r['metrics']=json_decode($r['metrics'],true);
        $r['url']=$r['token']?add_query_arg('key',$r['token'],ridge_url('report')):'';
        unset($r['token'],$r['workspace']);
    }
    wp_send_json_success([
        'name'=>get_user_meta($space,'ridge_name',true),'user'=>$actor,'role'=>$role,'reports'=>$rows,
        'team'=>$owner?ridge_members($space):[],'subscription'=>$owner?ridge_subscription($space):null,
    ]+ridge_updates($space,$user));
}
add_action('wp_ajax_ridge','ridge_api');
add_action('wp_ajax_nopriv_ridge','ridge_api');
