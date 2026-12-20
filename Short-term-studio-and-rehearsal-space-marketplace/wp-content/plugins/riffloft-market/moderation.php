<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes_rl_space',function(){
    add_meta_box('rl_terms','Space details',function($post){
        $d=rl_data($post->ID);
        echo '<img width="360" style="max-width:100%" src="'.esc_url(rl_image($post->ID)).'" alt=""><p>';
        echo esc_html(sprintf('%s • %s, %s • $%s per hour • %d guests • %02d:00 – %02d:00',$d['type'],$d['area'],$d['city'],$d['rate'],$d['guests'],$d['open'],$d['close']));
        echo '</p><p>'.esc_html(implode(', ',$d['features']).' • '.$d['gear']).'</p>';
        echo '<p>Host: '.esc_html(get_the_author_meta('display_name',$post->post_author)).'</p>';
    },'rl_space','normal','high');
});
add_filter('manage_rl_space_posts_columns',function($cols){ $cols['terms']='Terms';return $cols; });
add_action('manage_rl_space_posts_custom_column',function($col,$id){
    if($col==='terms'){
        $data=rl_data($id);
        echo esc_html($data['area'].' · '.$data['type'].' · $'.$data['rate'].'/hr');
    }
},10,2);
add_filter('comment_text',function($text,$c){
    if(is_admin() && $c && $stars=get_comment_meta($c->comment_ID,'stars',true)) return '<strong>'.intval($stars).'/5</strong> '.$text;
    return $text;
},10,2);
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=rl_space','Riffloft','Marketplace','manage_options','riffloft',function(){
        echo '<div class="wrap"><h1>Riffloft marketplace</h1><p>Review the space details and photo, then publish the listing or return it to draft. Reviews are held for approval in Comments.</p>';
        foreach(['Pending spaces'=>'edit.php?post_type=rl_space&post_status=pending','Pending reviews'=>'edit-comments.php?comment_status=moderated&post_type=rl_space','Manage hosts'=>'users.php?role=rl_host'] as $label=>$path){
            echo '<a class="button" href="'.esc_url(admin_url($path)).'">'.esc_html($label).'</a> ';
        }
        echo '<p><a href="'.esc_url(rl_url(['view'=>'dashboard'])).'">Manage requests and conversations</a></p>';
        if(!get_option('rl_samples')){
            echo '<h2>Sample market</h2><p>Add fictional New York hosts, spaces and sample reviews. Use on a demo site only.</p><form action="'.esc_url(admin_url('admin-post.php')).'" method="post"><input type="hidden" name="action" value="rl_demo">';
            wp_nonce_field('rl_demo');
            submit_button('Install sample data');
            echo '</form>';
        }
        echo '</div>';
    });
});
add_action('admin_post_rl_demo',function(){
    if(!current_user_can('manage_options')) wp_die('Access denied.');
    check_admin_referer('rl_demo');
    require __DIR__.'/demo.php';
    wp_safe_redirect(admin_url('edit.php?post_type=rl_space'));
    exit;
});