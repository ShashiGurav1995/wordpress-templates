<?php
defined('ABSPATH') || exit;

add_action('add_meta_boxes',function(){
    add_meta_box('bf_details','Market details',function($post) {
        $id=$post->ID;
        if ($post->post_type==='bf_order') {
            echo '<p>'.esc_html(bf_meta($id,'summary').' · '.bf_meta($id,'date').' · '.bf_meta($id,'state')).'</p>';
            foreach (get_post_meta($id,'_bf_message') as $msg) {
                echo '<p>'.esc_html($msg['name'].' · '.$msg['time'].' — '.$msg['body']).'</p>';
            }
            return;
        }
        wp_nonce_field('bf_edit','bf_editor');
        if ($post->post_type==='bf_maker') {
            echo '<label>Pickup city <input required name="city" value="'.esc_attr(bf_meta($id,'city')).'"></label>';
            echo '<p>Publishing makes this maker and their approved listings visible. Move to draft to hide both.</p>';
            return;
        }
        echo '<label>Maker <select required name="maker"><option value="">Choose a maker</option>';
        foreach (bf_posts('bf_maker',['post_status'=>['pending','draft','publish']]) as $maker) {
            echo '<option value="'.$maker->ID.'" '.selected(bf_meta($id,'maker'),$maker->ID,false).'>'.esc_html($maker->post_title.' ('.$maker->post_status.')').'</option>';
        }
        echo '</select></label> <label>Category <select name="kind">';
        foreach (bf_categories() as $i=>$name) echo '<option value="'.$i.'" '.selected(bf_meta($id,'kind'),$i,false).'>'.esc_html($name).'</option>';
        echo '</select></label><p><label>Price in USD <input required name="price" type="number" step=".01" min="0.01" value="'.esc_attr(bf_meta($id,'price')).'"></label> ';
        echo '<label>Pack size <input name="pack" required value="'.esc_attr(bf_meta($id,'pack')).'"></label></p>';
    },['bf_maker','bf_food','bf_order'],'normal','high');
});
add_action('save_post',function($id,$post){
    if (!isset($_POST['bf_editor']) || !wp_verify_nonce($_POST['bf_editor'],'bf_edit') || !current_user_can('manage_options') || wp_is_post_revision($id)) return;
    if ($post->post_type==='bf_maker') bf_store($id,['city'=>bf_input('city')]);
    if ($post->post_type==='bf_food') bf_store($id,['price'=>round((float)bf_input('price'),2),'maker'=>(int)bf_input('maker'),'pack'=>bf_input('pack'),'kind'=>(int)bf_input('kind')]);
},10,2);
add_filter('comment_text',function($text,$comment){
    if (is_admin() && $comment && ($stars=get_comment_meta($comment->comment_ID,'bf_stars',true))) return '<strong>'.(int)$stars.'/5 stars</strong><br>'.$text;
    return $text;
},10,2);
