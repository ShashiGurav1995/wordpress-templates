<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of the platform, plus sample data. Courses are written and reviewed in the app (/app/). */

add_action('admin_menu',function(){
    add_menu_page('Nibloom','Nibloom','manage_options','nibloom','nb_admin_page','dashicons-welcome-learn-more',3);
    add_submenu_page('nibloom','Overview','Overview','manage_options','nibloom','nb_admin_page');
});
add_action('admin_post_nb_sample',function(){
    if(!current_user_can('manage_options') || !check_admin_referer('nb_sample'))wp_die('Not allowed.');
    if(($_POST['do']??'')==='load'){
        $pw=nb_sample_load();
        if($pw)set_transient('nb_sample_pw_'.get_current_user_id(),$pw,10*MINUTE_IN_SECONDS);
        $msg='loaded';
    }else{nb_sample_remove();$msg='removed';}
    wp_safe_redirect(admin_url('admin.php?page=nibloom&sample='.$msg));
    exit;
});
function nb_admin_page(){
    $courses=nb_public_courses();
    $pending=get_posts(['post_type'=>'nb_course','post_status'=>'pending','numberposts'=>-1]);
    $enr=get_posts(['post_type'=>'nb_enroll','post_status'=>'any','numberposts'=>-1,'fields'=>'ids']);
    $fin=count(array_filter($enr,fn($e)=>(bool)nb_meta($e,'finished')));
    $orders=get_posts(['post_type'=>'nb_order','post_status'=>'any','numberposts'=>-1]);
    $month=nb_now()->format('Y-m');
    $sum=['course'=>0,'plus'=>0,'team'=>0];
    foreach($orders as $o)if(!nb_meta($o,'refunded') && str_starts_with($o->post_date,$month))$sum[nb_meta($o,'kind')]=($sum[nb_meta($o,'kind')]??0)+(float)nb_meta($o,'amount');
    $plus=count(get_users(['meta_key'=>'nb_plan','meta_value'=>'plus','fields'=>'ID']));
    $teams=get_posts(['post_type'=>'nb_team','post_status'=>'any','numberposts'=>-1]);
    $instructors=get_users(['meta_key'=>'nb_instructor','meta_value'=>1]);
    $pw=get_transient('nb_sample_pw_'.get_current_user_id());
    if($pw)delete_transient('nb_sample_pw_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Nibloom</h1>
        <?php if(isset($_GET['sample'])):?><div class="notice notice-success"><p>Sample data <?=esc_html($_GET['sample']==='loaded'?'loaded':'removed')?>.</p></div><?php endif?>
        <?php if($pw):?>
        <div class="notice notice-warning"><p><strong>Sample logins.</strong> These passwords are shown once. Copy them now.</p>
            <table class="widefat striped" style="max-width:640px"><thead><tr><th>Login</th><th>Person</th><th>Role</th><th>Password</th></tr></thead><tbody>
            <?php foreach($pw as $login=>[$name,$role,$pass]):?><tr><td><code><?=esc_html($login)?></code></td><td><?=esc_html($name)?></td><td><?=esc_html($role)?></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table><p></p></div>
        <?php endif?>
        <p>Learners, instructors, moderators and team managers all work in the app at <a href="<?=esc_url(nb_app_url())?>"><?=esc_html(nb_app_url())?></a>. Give someone the moderator role from their profile below.</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;max-width:1100px;margin:18px 0">
            <?php foreach([
                ['Live courses',count($courses)],['Waiting for review',count($pending)],['Instructors',count($instructors)],['Enrollments',count($enr)],
                ['Completions',$fin],['Plus subscribers',$plus],['Teams',count($teams)],
                ['Course sales this month',nb_money($sum['course'])],['Plus this month',nb_money($sum['plus'])],['Teams this month',nb_money($sum['team'])],
            ] as [$label,$v]):?>
            <div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 16px"><div style="color:#646970"><?=esc_html($label)?></div><div style="font-size:24px;font-weight:600;margin-top:4px"><?=esc_html((string)$v)?></div></div>
            <?php endforeach?>
        </div>
        <p><em>Billing runs in test mode until a payment provider is connected through the <code>nibloom_checkout_url</code> filter. Amounts are recorded, nothing is charged.</em></p>
        <h2>Courses</h2>
        <table class="widefat striped" style="max-width:1100px"><thead><tr><th>Course</th><th>Instructor</th><th>Status</th><th>Price</th><th>Learners</th><th>Finished</th><th>Rating</th></tr></thead><tbody>
        <?php foreach(get_posts(['post_type'=>'nb_course','post_status'=>['publish','pending','draft'],'numberposts'=>-1,'orderby'=>'title','order'=>'ASC']) as $c):?>
        <tr><td><a href="<?=esc_url($c->post_status==='publish'?nb_course_url($c):nb_app_url('course',$c->ID))?>"><?=esc_html(nb_name($c->ID))?></a><?=nb_is_sample($c)?' <span style="color:#646970">(sample)</span>':''?></td><td><?=esc_html(nb_user_name($c->post_author))?></td>
            <td><?=esc_html(['publish'=>'Live','pending'=>'Waiting for review','draft'=>'Draft'][$c->post_status])?></td><td><?=nb_is_free($c)?'Free':esc_html(nb_money(nb_price($c)))?></td><td><?=nb_learner_count($c)?></td><td><?=nb_completion_rate($c)?>%</td><td><?=nb_review_count($c)?esc_html(number_format(nb_rating($c),1).' ('.nb_review_count($c).')'):'None yet'?></td></tr>
        <?php endforeach?>
        </tbody></table>
        <h2>Recent orders</h2>
        <table class="widefat striped" style="max-width:1100px"><thead><tr><th>Number</th><th>Date</th><th>Member</th><th>Item</th><th>Amount</th><th>Status</th></tr></thead><tbody>
        <?php foreach(array_slice($orders,0,15) as $o):?>
        <tr><td><?=esc_html(nb_meta($o,'number'))?></td><td><?=esc_html(nb_date_label($o->post_date))?></td><td><?=esc_html(nb_user_name((int)nb_meta($o,'user')))?></td><td><?=esc_html(nb_name($o->ID))?></td><td><?=esc_html(nb_money(nb_meta($o,'amount')))?></td><td><?=esc_html(nb_meta($o,'refunded')?'Refunded':nb_meta($o,'status'))?></td></tr>
        <?php endforeach; if(!$orders):?><tr><td colspan="6">No orders yet.</td></tr><?php endif?>
        </tbody></table>
        <h2>Sample data</h2>
        <p>Six fictional instructors, a moderator, a team manager and learners, twelve courses (one waiting for review, one draft), progress, quiz attempts, assignments to mark, reviews, office hours and a team on the Teams plan. Use it on a test site only, with <em>Discourage search engines</em> turned on, and remove it before going live.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('nb_sample')?><input type="hidden" name="action" value="nb_sample">
            <?php if(nb_sample_loaded()):?><button class="button" name="do" value="remove" onclick="return confirm('Remove all sample people, courses and records?')">Remove sample data</button>
            <?php else:?><button class="button button-primary" name="do" value="load">Load sample data</button><?php endif?>
        </form>
    </div>
<?php }
// A moderator checkbox on each user's profile, for administrators.
add_action('edit_user_profile','nb_admin_profile');
add_action('show_user_profile','nb_admin_profile');
function nb_admin_profile($u){
    if(!current_user_can('manage_options'))return; ?>
    <h2>Nibloom</h2>
    <table class="form-table"><tr><th>Roles</th><td>
        <label><input type="checkbox" name="nb_moderator" value="1" <?=checked(get_user_meta($u->ID,'nb_moderator',true),1,false)?>> Moderator: reviews submitted courses and hides reviews</label><br>
        <label><input type="checkbox" name="nb_instructor" value="1" <?=checked(get_user_meta($u->ID,'nb_instructor',true),1,false)?>> Instructor</label>
    </td></tr></table>
<?php }
add_action('personal_options_update','nb_admin_profile_save');
add_action('edit_user_profile_update','nb_admin_profile_save');
function nb_admin_profile_save($uid){
    if(!current_user_can('manage_options'))return;
    foreach(['nb_moderator','nb_instructor'] as $k)empty($_POST[$k])?delete_user_meta($uid,$k):update_user_meta($uid,$k,1);
}
