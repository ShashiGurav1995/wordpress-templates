<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes_ol_activity',function(){
    add_meta_box('ol_details','Listing details',function($post){
        wp_nonce_field('ol_details','ol_nonce');
        echo '<p>Publish to approve, or save as draft to hide. Review ratings under Comments. Manage sample booking requests in the front-end account.</p>';
        echo '<label>Category <select name="category">';
        foreach(ol_categories() as $cat=>$icon)printf('<option %s>%s</option>',selected($cat,ol_meta($post->ID,'category'),false),esc_html($cat));
        echo '</select></label> ';
        foreach(['city'=>'Location','price'=>'Price per guest (EUR)'] as $key=>$label)printf('<label>%s <input required name="%s" value="%s" type="%s"></label> ',$label,$key,esc_attr(ol_meta($post->ID,$key)),$key==='price'?'number':'text');
        foreach(['host'=>'Host name','bio'=>'Host introduction','duration'=>'Minutes','capacity'=>'Guests per day'] as $key=>$label)printf('<p><label>%s <input class="widefat" required name="ol_%s" value="%s"></label></p>',$label,$key,esc_attr(ol_meta($post->ID,$key)));
        echo '<p>Available days</p>';
        foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i=>$day)printf('<label><input type="checkbox" name="ol_days[]" value="%d" %s>%s </label>',$i+1,checked(in_array($i+1,ol_meta($post->ID,'days')?:range(1,7)),true,false),$day);
        echo '<p><label><input type="checkbox" name="ol_pick" value="1" '.checked(ol_meta($post->ID,'pick'),1,false).'> Show the Top pick badge when there are at least two reviews and a 5.0 rating</label></p>';
        echo '<p><img width="250" src="'.esc_url(ol_photo($post->ID)).'"></p>';
    },'ol_activity','normal','high');
});
add_action('save_post_ol_activity',function($id){
    if(!isset($_POST['ol_nonce']) || !wp_verify_nonce(ol_input('ol_nonce'),'ol_details') || !current_user_can('edit_post',$id))return;
    if(isset(ol_categories()[ol_input('category')]))ol_set($id,'category',ol_input('category'));
    ol_set($id,'price',absint(ol_input('price')));
    ol_set($id,'city',ol_input('city'));
    foreach(['host','bio'] as $key)ol_set($id,$key,ol_input('ol_'.$key));
    ol_set($id,'duration',max(1,absint(ol_input('ol_duration'))));
    ol_set($id,'capacity',min(30,max(1,absint(ol_input('ol_capacity')))));
    ol_set($id,'days',array_values(array_intersect(range(1,7),(array)($_POST['ol_days']??[])))?:range(1,7));
    ol_set($id,'pick',ol_input('ol_pick')==='1'?1:0);
});
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=ol_activity','Sample activities','Sample activities','manage_options','ol-samples',function(){
        if(isset($_POST['ol_samples'])){
            check_admin_referer('ol_samples');
            if(ol_input('ol_samples')==='load')ol_import();
            else foreach(get_posts(['post_type'=>'ol_activity','post_status'=>'publish','meta_key'=>'_ol_demo','meta_value'=>'1','numberposts'=>-1]) as $p)wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
            echo '<div class="notice notice-success"><p>Sample directory updated.</p></div>';
        }
        echo '<div class="wrap"><h1>Outlark sample activities</h1><p>Fictional listings and reviews for testing. The administrator handles their requests. Hide before launch. Reloading restores hidden examples.</p><form method="post">';
        wp_nonce_field('ol_samples');
        echo '<button class="button button-primary" name="ol_samples" value="load">Load examples</button> <button class="button" name="ol_samples" value="hide">Hide examples</button></form></div>';
    });
});
require __DIR__.'/samples.php';
