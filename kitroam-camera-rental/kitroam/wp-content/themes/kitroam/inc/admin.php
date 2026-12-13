<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes',function(){
    foreach(['kr_gear','kr_review','kr_thread'] as $type){
        add_meta_box('kr_data','Rental details',function($p){
            $id=$p->ID;
            $type=$p->post_type;
            if($type==='kr_gear'){
                wp_nonce_field('kr_admin','kr_admin_token');
                echo '<p>Submitted by '.esc_html(get_the_author_meta('display_name',$p->post_author)).'</p>';
                foreach(['city'=>'Pickup location','price'=>'USD per day'] as $key=>$label)
                    echo '<p><label>'.$label.' <input required name="kr_'.$key.'" value="'.esc_attr(kr_meta($id,$key)).'" '.($key==='price'?'type="number" min="1" max="99999"':'').'></label></p>';
                echo '<label>Category <select name="kr_type">';
                foreach(KR_TYPES as $cat)echo '<option '.selected($cat,kr_meta($id,'type'),false).'>'.$cat.'</option>';
                echo '</select></label>';
                if(kr_meta($id,'sample'))echo '<p>Demo listing</p>';
            }else{
                echo '<p>From '.esc_html(get_the_author_meta('display_name',$p->post_author)).' for '.esc_html(get_the_title(kr_meta($id,'gear'))).'</p>';
                foreach(['stars','state','from','until','price'] as $key)if(kr_meta($id,$key))echo '<p>'.ucfirst($key).' · '.esc_html(kr_meta($id,$key)).'</p>';
                foreach(get_post_meta($id,'_kr_message') as $m)echo '<p>'.esc_html(get_the_author_meta('display_name',$m['by']).' · '.$m['body']).'</p>';
            }
        },$type,'normal','high');
    }
});
add_action('save_post_kr_gear',function($id){
    if(!current_user_can('manage_options') || !wp_verify_nonce(kr_input('kr_admin_token'),'kr_admin'))return;
    if(in_array(kr_input('kr_type'),KR_TYPES,true))kr_set($id,'type',kr_input('kr_type'));
    kr_set($id,'city',sanitize_text_field(kr_input('kr_city')));
    kr_set($id,'price',min(99999,max(1,(int)kr_input('kr_price'))));
});
add_action('admin_notices',function(){
    if(!current_user_can('manage_options'))return;
    foreach(['kr_gear'=>'gear listings','kr_review'=>'reviews'] as $type=>$label){
        $n=wp_count_posts($type)->pending;
        if($n)echo '<div class="notice notice-info"><p><a href="'.esc_url(admin_url('edit.php?post_type='.$type.'&post_status=pending')).'">'.$n.' '.$label.' awaiting moderation</a></p></div>';
    }
});
