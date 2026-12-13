<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes',function(){
    foreach(['rb_shop','rb_gear','rb_review'] as $type){
        add_meta_box('rb_details','Submission details',function($p){
            $id=$p->ID;
            $user=get_userdata($p->post_author);
            echo '<p>'.esc_html($user->user_email??'').'</p>';
            if(has_post_thumbnail($id)) echo get_the_post_thumbnail($id,'medium');
            if($p->post_type==='rb_gear'){
                $shop=rb_meta($id,'shop');
                echo '<p>Owner <a href="'.esc_url(get_edit_post_link($shop)).'">'.esc_html(get_the_title($shop)).'</a> ('.esc_html(get_post_status($shop)).')</p>';
                echo '<p>Only listings with a published owner profile can be rented.</p>';
            }
            if($p->post_type==='rb_review') echo '<p>'.esc_html(get_the_title(rb_meta($id,'gear'))).'</p>';
            foreach(['sport','area','condition','price','stars','thread','sample'] as $key){
                $v=rb_meta($id,$key);
                if($v) echo '<p><b>'.esc_html(ucfirst($key)).'</b> &nbsp; '.esc_html($key==='price'?'$'.$v.' per day':$v).'</p>';
            }
            echo '<p>Publish to approve this submission. Set to Draft to hide it.</p>';
        },$type,'normal','high');
    }
});
add_action('template_redirect',function(){
    if(is_singular('rb_gear') && !rb_live(get_queried_object_id())){
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
});
