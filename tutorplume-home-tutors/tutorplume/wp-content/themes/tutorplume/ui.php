<?php
defined('ABSPATH') || exit;
function pl_notices(){
    $message=match(pl_arg('notice')){
        'invalid'=>'Please check the form and try again.',
        'login'=>'We couldn’t sign you in. Check your email and password.',
        'exists'=>'An account may already exist for this email. Try logging in.',
        'image'=>'Use a JPG, PNG or WebP photo under 3 MB and 16 megapixels.',
        'unavailable'=>'That time or booking is no longer available. Please check the request or choose another time.',
        'submitted'=>'Profile sent for verification. You can check its status here.',
        'review'=>'Thanks! Your review is awaiting moderation.',
        'sent'=>'Request sent. Check this conversation for replies.',
        'updated'=>'Conversation updated.',
        'early'=>'You can mark a lesson complete after its end time.',
        default=>''
    };
    if($message) echo '<p class="notice" role="status">'.esc_html($message).'</p>';
}
function pl_form($mode,$class='stack',$id=0){
    echo '<form class="'.esc_attr($class).'" method="post" action="'.esc_url(admin_url('admin-post.php')).'"'.($mode==='profile'?' enctype="multipart/form-data"':'').'>';
    pl_hidden('_wpnonce',wp_create_nonce('tp_market'));
    wp_referer_field();
    pl_hidden('action','tp_market');
    pl_hidden('mode',$mode);
    if($id) pl_hidden('thread',$id);
}
function pl_hidden($key,$value){
    echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
}
function pl_select($name,$title,$options,$value='',$any=''){
    echo '<label>'.esc_html($title).'<select name="'.esc_attr($name).'"'.($any?'':' required').'>';
    if($any) echo '<option value="">'.esc_html($any).'</option>';
    foreach($options as $k=>$label) echo '<option value="'.esc_attr($k).'" '.selected($value,$k,false).'>'.esc_html($label).'</option>';
    echo '</select></label>';
}
function pl_options($values){return array_combine($values,$values);}
function pl_stars($id){
    [$rating,$count]=tp_score($id);
    echo '<span class="score">'.pl_icon('star',16).($count?number_format($rating,1).' <span class="muted">('.$count.')</span>':'New').'</span>';
}
function pl_save($id){
    echo '<button class="save" data-save="'.(int)$id.'" aria-label="Save '.esc_attr(get_the_title($id)).'" aria-pressed="false">'.pl_icon('heart',20).'</button>';
}
function pl_badge(){echo '<span class="badge">'.pl_icon('verified',16).'Verified</span>';}
function pl_review($review,$link=false){
    $id=(int)tp_meta($review->ID,'tutor');
    echo '<article class="review">';
    if($link) echo '<a class="line" href="'.esc_url(get_permalink($id)).'"><img src="'.pl_img($id).'" width="50" height="50" alt="">'.esc_html(get_the_title($id)).pl_icon('arrow').'</a>';
    echo '<div class="stars" aria-label="'.(int)tp_meta($review->ID,'stars').' stars">'.str_repeat(pl_icon('star',17),(int)tp_meta($review->ID,'stars')).'</div>';
    echo '<p>'.esc_html($review->post_content).'</p><b>'.esc_html($review->post_title).'</b></article>';
}
function pl_message($title='Message',$required=true){
    echo '<label>'.esc_html($title).'<textarea name="message" rows="3" maxlength="1800" '.($required?'required':'').'></textarea></label>';
}
