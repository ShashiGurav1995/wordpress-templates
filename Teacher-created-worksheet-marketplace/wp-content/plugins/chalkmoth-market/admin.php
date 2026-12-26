<?php
defined('ABSPATH') || exit;

/* ---------- Meta boxes ---------- */
add_action('add_meta_boxes',function(){
    add_meta_box('cm_unit','Unit details',function($post){
        wp_nonce_field('cm_meta','cm_meta_nonce');?>
        <p><label>Price in US dollars (0 for free)<br><input type="number" min="0" max="50" step="0.5" name="cm_price" value="<?=esc_attr(cm_price($post->ID)/100)?>"></label></p>
        <p><label>One-line summary<br><input class="widefat" maxlength="220" name="cm_intro" value="<?=esc_attr(cm_meta($post->ID,'intro'))?>"></label></p>
        <p>Worksheets: <?=count(cm_sheets($post->ID,'any'))?>. Add them under Chalkmoth units → Worksheets and pick this unit as the parent.</p>
    <?php },'cm_unit','side');
    add_meta_box('cm_sheet','Worksheet questions',function($post){
        wp_nonce_field('cm_meta','cm_meta_nonce');
        $units=get_posts(['post_type'=>'cm_unit','post_status'=>['publish','pending','draft'],'numberposts'=>-1,'author'=>current_user_can('edit_others_cm_units')?'':get_current_user_id()]);?>
        <p><label>Unit<br><select name="cm_parent"><?php foreach($units as $u):?><option value="<?=$u->ID?>" <?php selected($post->post_parent,$u->ID)?>><?=esc_html($u->post_title)?></option><?php endforeach;?></select></label>
        <label style="margin-left:1em">Minutes <input type="number" min="1" max="120" name="cm_minutes" value="<?=esc_attr(cm_meta($post->ID,'minutes')?:10)?>" style="width:5em"></label>
        <label style="margin-left:1em"><input type="checkbox" name="cm_preview" value="1" <?php checked(cm_meta($post->ID,'preview'))?>> Free preview</label></p>
        <p><textarea class="widefat code" rows="14" name="cm_questions"><?=esc_textarea(cm_questions_text(cm_questions($post->ID)))?></textarea></p>
        <p class="description">Start each question with <code>?</code>. Add choices with <code>*</code> and mark the correct one with <code>+</code>. Give a fill-in answer with <code>=</code> and separate accepted answers with <code>|</code>. Use <code>~</code> for a written answer you review in the studio.</p>
    <?php },'cm_sheet','normal','high');
});
add_action('save_post',function($id,$post){
    if(!isset($_POST['cm_meta_nonce'])||!wp_verify_nonce(sanitize_key($_POST['cm_meta_nonce']),'cm_meta')||wp_is_post_revision($id)||!current_user_can('edit_post',$id))return;
    if($post->post_type==='cm_unit'){
        $price=(int)round(100*(float)cm_post('cm_price'));
        update_post_meta($id,'_cm_price',min(5000,max(0,$price)));
        update_post_meta($id,'_cm_intro',sanitize_text_field(mb_substr(cm_post('cm_intro'),0,220)));
    }elseif($post->post_type==='cm_sheet'){
        cm_save_questions($id,cm_post('cm_questions'));
        update_post_meta($id,'_cm_minutes',min(120,max(1,absint(cm_post('cm_minutes')))));
        cm_post('cm_preview')?update_post_meta($id,'_cm_preview',1):delete_post_meta($id,'_cm_preview');
        $parent=absint(cm_post('cm_parent'));
        if($parent&&$parent!==(int)$post->post_parent&&get_post_type($parent)==='cm_unit'&&current_user_can('edit_post',$parent)){
            remove_all_actions('save_post');
            wp_update_post(['ID'=>$id,'post_parent'=>$parent]);
        }
    }
},10,2);

/* ---------- Review queue ---------- */
add_action('admin_menu',function(){
    $waiting=count(get_posts(['post_type'=>'cm_unit','post_status'=>'pending','numberposts'=>-1,'fields'=>'ids']))+count(cm_applicants());
    add_menu_page('Review queue','Review queue'.($waiting?' <span class="awaiting-mod">'.$waiting.'</span>':''),'cm_moderate','cm-queue','cm_queue_page','dashicons-yes-alt',22);
    add_submenu_page('cm-queue','Learner progress','Learner progress','cm_moderate','cm-progress','cm_progress_page');
});
function cm_applicants(){
    return get_users(['meta_key'=>'_cm_apply','fields'=>'all','number'=>100,'role__not_in'=>['cm_teacher']]);
}
add_action('admin_post_cm_queue',function(){
    if(!current_user_can('cm_moderate'))wp_die('You need moderator access.',403);
    check_admin_referer('cm_queue');
    $id=absint($_POST['id']??0);$do=sanitize_key($_POST['do']??'');$note=sanitize_textarea_field(wp_unslash($_POST['note']??''));
    $msg='';
    if(in_array($do,['publish','return'],true)&&get_post_type($id)==='cm_unit'){
        wp_update_post(['ID'=>$id,'post_status'=>$do==='publish'?'publish':'draft']);
        if($do==='publish')foreach(cm_sheets($id,'draft') as $s)wp_update_post(['ID'=>$s->ID,'post_status'=>'publish']);
        update_post_meta($id,'_cm_mod_note',$do==='return'?$note:'');
        $msg=$do==='publish'?'Unit published.':'Unit returned to the teacher.';
    }elseif(in_array($do,['approve','decline'],true)&&get_userdata($id)){
        $u=new WP_User($id);
        if($do==='approve'&&!in_array('administrator',$u->roles,true)){$u->set_role('cm_teacher');delete_user_meta($id,'_cm_apply');}
        else update_user_meta($id,'_cm_apply',['state'=>'declined','at'=>time(),'note'=>$note]);
        $msg=$do==='approve'?'Teacher approved.':'Application declined.';
    }elseif($do==='hide'&&get_post_type($id)==='cm_review'){
        wp_trash_post($id);$msg='Review hidden.';
    }
    wp_safe_redirect(add_query_arg('msg',rawurlencode($msg),admin_url('admin.php?page=cm-queue')));exit;
});
function cm_queue_button($id,$do,$label,$note=false){
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" style="display:inline-block;margin:0 .5em .5em 0">';
    wp_nonce_field('cm_queue');
    echo '<input type="hidden" name="action" value="cm_queue"><input type="hidden" name="id" value="'.(int)$id.'"><input type="hidden" name="do" value="'.esc_attr($do).'">';
    if($note)echo '<input name="note" placeholder="Note for the teacher" style="width:16em"> ';
    submit_button($label,$do==='publish'||$do==='approve'?'primary':'secondary','',false);
    echo '</form>';
}
function cm_queue_page(){
    $units=get_posts(['post_type'=>'cm_unit','post_status'=>'pending','numberposts'=>-1]);
    $people=cm_applicants();
    $reviews=cm_reviews(['numberposts'=>20]);?>
    <div class="wrap"><h1>Review queue</h1>
    <?php if(!empty($_GET['msg'])):?><div class="notice notice-success"><p><?=esc_html(sanitize_text_field(wp_unslash($_GET['msg'])))?></p></div><?php endif;?>
    <h2>Units waiting for review (<?=count($units)?>)</h2>
    <?php if(!$units):?><p>No units are waiting. New units from teachers appear here.</p><?php endif;
    foreach($units as $u):$sheets=cm_sheets($u->ID,'any');?>
        <div class="card" style="max-width:860px"><h3><a href="<?=esc_url(get_edit_post_link($u->ID))?>"><?=esc_html($u->post_title)?></a></h3>
        <p><?=esc_html(cm_meta($u->ID,'intro'))?></p>
        <p>By <?=esc_html(cm_name($u->post_author))?>, <?=esc_html(cm_money(cm_price($u->ID)))?>, <?=count($sheets)?> worksheets: <?=esc_html(implode(', ',wp_list_pluck($sheets,'post_title')))?>.
        <a href="<?=esc_url(get_preview_post_link($u))?>" target="_blank">Preview</a></p>
        <?php cm_queue_button($u->ID,'publish','Publish');cm_queue_button($u->ID,'return','Return to teacher',true);?></div>
    <?php endforeach;?>
    <h2>Teacher applications (<?=count(array_filter($people,fn($p)=>(cm_umeta($p->ID,'apply')['state']??'')==='waiting'))?>)</h2>
    <?php $any=false;foreach($people as $p):$a=cm_umeta($p->ID,'apply');if(($a['state']??'')!=='waiting')continue;$any=true;?>
        <div class="card" style="max-width:860px"><h3><?=esc_html($p->display_name)?> <small>(<?=esc_html($p->user_email)?>)</small></h3>
        <p><strong><?=esc_html(cm_umeta($p->ID,'headline',''))?></strong><br>Subjects: <?=esc_html(cm_umeta($p->ID,'subjects',''))?></p>
        <p><?=nl2br(esc_html(cm_umeta($p->ID,'bio','')))?></p>
        <?php cm_queue_button($p->ID,'approve','Approve as teacher');cm_queue_button($p->ID,'decline','Decline',true);?></div>
    <?php endforeach;if(!$any):?><p>No applications are waiting.</p><?php endif;?>
    <h2>Recent reviews</h2>
    <table class="widefat striped"><thead><tr><th>Unit</th><th>Stars</th><th>Review</th><th>By</th><th></th></tr></thead><tbody>
    <?php foreach($reviews as $r):?><tr><td><?=esc_html(get_the_title($r->post_parent))?></td><td><?=(int)cm_meta($r->ID,'stars')?></td><td><?=esc_html(wp_trim_words($r->post_content,24))?></td><td><?=esc_html(cm_name($r->post_author))?></td><td><?php cm_queue_button($r->ID,'hide','Hide');?></td></tr><?php endforeach;?>
    </tbody></table></div>
<?php }
function cm_progress_page(){
    $units=cm_units();?>
    <div class="wrap"><h1>Learner progress</h1><p>Completed worksheets per learner and unit. A worksheet is complete when at least <?=CM_PASS_MARK*100?>% of its checked answers are right.</p>
    <table class="widefat striped"><thead><tr><th>Learner</th><th>Units on desk</th><th>Worksheets completed</th><th>Last activity</th></tr></thead><tbody>
    <?php foreach(get_users(['meta_key'=>'_cm_progress','number'=>200]) as $u):$p=cm_progress($u->ID);$by=[];
        foreach($p as $sid=>$row)if(!empty($row['passed']))$by[wp_get_post_parent_id($sid)]=($by[wp_get_post_parent_id($sid)]??0)+1;
        $last=max(array_column($p,'at')?:[0]);?>
        <tr><td><?=esc_html($u->display_name)?></td><td><?=count(array_unique(array_merge(cm_owned($u->ID),cm_enrolled($u->ID))))?></td>
        <td><?=esc_html(implode('; ',array_map(fn($unit,$n)=>get_the_title($unit).': '.$n.' of '.count(cm_sheets($unit)),array_keys($by),$by))?:'None yet')?></td>
        <td><?=$last?esc_html(cm_when($last)):''?></td></tr>
    <?php endforeach;?></tbody></table><p><?=count($units)?> published units.</p></div>
<?php }
