<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes_rb_activity',function(){
    add_meta_box('rb_details','Listing details',function($post){
        wp_nonce_field('rb_details','rb_nonce');
        echo '<p>Publish to approve, or save as draft to hide. Review ratings under Comments. Manage sample booking requests in the front-end account.</p>';
        echo '<label>Category <select name="category">';
        foreach(rb_categories() as $cat=>$icon)printf('<option %s>%s</option>',selected($cat,rb_meta($post->ID,'category'),false),esc_html($cat));
        echo '</select></label> ';
        foreach(['city'=>'Location','price'=>'Price per guest (EUR)'] as $key=>$label)printf('<label>%s <input required name="%s" value="%s" type="%s"></label> ',$label,$key,esc_attr(rb_meta($post->ID,$key)),$key==='price'?'number':'text');
        foreach(['host'=>'Provider name','bio'=>'Provider introduction','duration'=>'Minutes','capacity'=>'Guests per day'] as $key=>$label)printf('<p><label>%s <input class="widefat" required name="rb_%s" value="%s"></label></p>',$label,$key,esc_attr(rb_meta($post->ID,$key)));
        echo '<p>Available days</p>';
        foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i=>$day)printf('<label><input type="checkbox" name="rb_days[]" value="%d" %s>%s </label>',$i+1,checked(in_array($i+1,rb_meta($post->ID,'days')?:range(1,7)),true,false),$day);
        echo '<p>Access features</p>';
        foreach(rb_features() as $feature)printf('<label><input type="checkbox" name="features[]" value="%s" %s>%s </label>',esc_attr($feature),checked(in_array($feature,(array)rb_meta($post->ID,'features')),true,false),esc_html($feature));
        echo '<p><label>Accessibility details<textarea required class="widefat" name="access">'.esc_textarea(rb_meta($post->ID,'access')).'</textarea></label></p>';
        echo '<p><img width="250" src="'.esc_url(rb_photo($post->ID)).'"></p>';
    },'rb_activity','normal','high');
});
add_action('save_post_rb_activity',function($id){
    if(!isset($_POST['rb_nonce']) || !wp_verify_nonce(rb_input('rb_nonce'),'rb_details') || !current_user_can('edit_post',$id))return;
    if(isset(rb_categories()[rb_input('category')]))rb_set($id,'category',rb_input('category'));
    rb_set($id,'price',absint(rb_input('price')));
    rb_set($id,'city',rb_input('city'));
    foreach(['host','bio'] as $key)rb_set($id,$key,rb_input('rb_'.$key));
    rb_set($id,'duration',max(1,absint(rb_input('rb_duration'))));
    rb_set($id,'capacity',min(30,max(1,absint(rb_input('rb_capacity')))));
    rb_set($id,'days',array_values(array_intersect(range(1,7),(array)($_POST['rb_days']??[])))?:range(1,7));
    rb_set($id,'features',rb_selected_features());
    rb_set($id,'access',rb_body('access'));
});
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=rb_activity','Sample services','Sample services','manage_options','ol-samples',function(){
        if(isset($_POST['rb_samples'])){
            check_admin_referer('rb_samples');
            if(rb_input('rb_samples')==='load')rb_import();
            else foreach(get_posts(['post_type'=>'rb_activity','post_status'=>'publish','meta_key'=>'_rb_demo','meta_value'=>'1','numberposts'=>-1]) as $p)wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
            echo '<div class="notice notice-success"><p>Sample directory updated.</p></div>';
        }
        echo '<div class="wrap"><h1>Roambrio sample services</h1><p>Fictional listings and reviews for testing. The administrator handles their requests. Hide before launch. Reloading restores hidden examples.</p><form method="post">';
        wp_nonce_field('rb_samples');
        echo '<button class="button button-primary" name="rb_samples" value="load">Load examples</button> <button class="button" name="rb_samples" value="hide">Hide examples</button></form></div>';
    });
});
require __DIR__.'/samples.php';
