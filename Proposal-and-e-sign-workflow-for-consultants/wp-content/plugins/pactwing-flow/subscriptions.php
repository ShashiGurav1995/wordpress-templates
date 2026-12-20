<?php
defined('ABSPATH') || exit;

function pw_plans() {
    return [
        'Starter'=>[0,5,3,'For your first client projects.'],
        'Studio'=>[19,50,10,'For growing consulting teams.'],
        'Agency'=>[49,250,30,'For a larger client portfolio.']
    ];
}
function pw_plan($space) {
    $sub=get_user_meta($space,'pw_subscription',true);
    return ($sub['until']??0)>time() && isset(pw_plans()[$sub['plan']]) ? $sub['plan'] : 'Starter';
}
function pw_usage($space) {
    global $wpdb;
    $start=strtotime(gmdate('Y-m-01').' 00:00 UTC');
    return (int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.pw_table('docs').' WHERE space=%d AND sent>=%d',$space,$start));
}
// A payment integration can grant a verified period from its server-side webhook.
function pw_grant_period($space,$plan,$until) {
    if (!isset(pw_plans()[$plan]) || !get_userdata($space)) return false;
    update_user_meta($space,'pw_subscription',compact('plan','until'));
    delete_user_meta($space,'pw_request');
    pw_alert($space,'Subscription updated to '.pw_plan($space).'.');
    return true;
}
add_action('admin_menu',function(){
    add_management_page('Pactwing subscriptions','Pactwing','manage_options','pw-plans',function(){
        if(!current_user_can('manage_options')) return;
        if(isset($_POST['update_period'])){
            check_admin_referer('pw_billing');
            $until=strtotime(pw_field('through').' 23:59:59 UTC');
            if(pw_grant_period(absint(pw_field('owner')),pw_field('plan'),$until)) echo '<div class="notice notice-success"><p>Subscription saved.</p></div>';
        }
        echo '<div class="wrap"><h1>Pactwing subscriptions</h1><p>Confirm payment separately before granting a paid period. Accounts return to Starter after the last day (UTC).</p>';
        foreach(get_users(['meta_query'=>['relation'=>'OR',['key'=>'pw_request','compare'=>'EXISTS'],['key'=>'pw_subscription','compare'=>'EXISTS']]]) as $u) {
            $sub=get_user_meta($u->ID,'pw_subscription',true);
            $wanted=get_user_meta($u->ID,'pw_request',true);
            echo '<form method="post"><h2>'.esc_html(pw_name($u->ID).' · '.$u->user_email).'</h2><p>'.esc_html('Active plan '.pw_plan($u->ID).($wanted?' · Requested '.$wanted:'')).'</p>';
            wp_nonce_field('pw_billing');
            echo '<input type="hidden" name="owner" value="'.(int)$u->ID.'"><select name="plan">';
            foreach(pw_plans() as $name=>$info) echo '<option '.selected($wanted?:pw_plan($u->ID),$name,false).'>'.$name.'</option>';
            echo '</select> Through <input type="date" name="through" required value="'.gmdate('Y-m-d',$sub['until']??strtotime('+1 month')).'">';
            submit_button('Save period','primary','update_period');
            echo '</form>';
        }
        echo '</div>';
    });
});
