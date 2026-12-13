<?php
defined('ABSPATH') || exit;
function rv_notices(){
    $message=match(rv_arg('notice')){
        'invalid'=>'Please check the form and try again.',
        'login'=>'We couldn’t sign you in. Check your email and password.',
        'exists'=>'An account may already exist for this email. Try logging in.',
        'image'=>'Use a JPG, PNG or WebP photo under 3 MB and 16 megapixels.',
        'unavailable'=>'Those dates are unavailable. Check for an existing booking or choose a range of 1–30 days.',
        'submitted'=>'Submitted for administrator review. You can check its status here.',
        'review'=>'Thanks! Your review is awaiting moderation.',
        'sent'=>'Request sent. Check this conversation for replies.',
        'updated'=>'Conversation updated.',
        'early'=>'Mark the rental returned on or after its return date.',
        default=>''
    };
    if($message) echo '<p class="notice" role="status">'.esc_html($message).'</p>';
}
function rv_dates(){
    foreach(['pickup'=>'Pickup date','return_on'=>'Return date'] as $name=>$label){
        echo '<label>'.esc_html($label).'<input type="date" name="'.$name.'" min="'.esc_attr(current_time('Y-m-d')).'" max="'.esc_attr(rb_last_date()).'" required></label>';
    }
}
function rv_form($mode,$class='stack',$id=0){
    echo '<form class="'.esc_attr($class).'" method="post" action="'.esc_url(admin_url('admin-post.php')).'"'.(in_array($mode,['profile','listing'],true)?' enctype="multipart/form-data"':'').'>';
    rv_hidden('_wpnonce',wp_create_nonce('rb_market'));
    wp_referer_field();
    rv_hidden('action','rb_market');
    rv_hidden('mode',$mode);
    if($id) rv_hidden('thread',$id);
}
function rv_hidden($key,$value){
    echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
}
function rv_select($name,$title,$options,$value='',$any=''){
    echo '<label>'.esc_html($title).'<select name="'.esc_attr($name).'"'.($any?'':' required').'>';
    if($any) echo '<option value="">'.esc_html($any).'</option>';
    foreach($options as $k=>$label) echo '<option value="'.esc_attr($k).'" '.selected($value,$k,false).'>'.esc_html($label).'</option>';
    echo '</select></label>';
}
function rv_options($values){return array_combine($values,$values);}
function rv_stars($id){
    [$rating,$count]=rb_score($id);
    echo '<span class="score">'.rv_icon('star',16).($count?number_format($rating,1).' <span class="muted">('.$count.')</span>':'New').'</span>';
}
function rv_save($id){
    echo '<button class="save" data-save="'.(int)$id.'" aria-label="Save '.esc_attr(get_the_title($id)).'" aria-pressed="false">'.rv_icon('heart',20).'</button>';
}
function rv_review($review,$link=false){
    $id=(int)rb_meta($review->ID,'gear');
    echo '<article class="review">';
    if($link) echo '<a class="line" href="'.esc_url(get_permalink($id)).'"><img src="'.rv_img($id).'" width="50" height="50" alt="">'.esc_html(get_the_title($id)).rv_icon('arrow').'</a>';
    echo '<div class="stars" aria-label="'.(int)rb_meta($review->ID,'stars').' stars">'.str_repeat(rv_icon('star',17),(int)rb_meta($review->ID,'stars')).'</div>';
    echo '<p>'.esc_html($review->post_content).'</p><b>'.esc_html($review->post_title).'</b></article>';
}
function rv_message($title='Message',$required=true){
    echo '<label>'.esc_html($title).'<textarea name="message" rows="3" maxlength="1800" '.($required?'required':'').'></textarea></label>';
}
