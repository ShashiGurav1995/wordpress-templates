<?php
defined('ABSPATH') || exit;
function bk_notices(){
    $message=match(bk_arg('notice')){
        'invalid'=>'Please check the highlighted form and try again.',
        'dates'=>'Choose a date inside the allowed range.',
        'login'=>'We couldn’t sign you in. Check your email and password.',
        'signin'=>'Log in or create a student account to continue.',
        'exists'=>'An account may already exist for this email. Try logging in.',
        'image'=>'Add one to four JPG, PNG or WebP photos, each under 4 MB.',
        'limit'=>'Hosts can list up to five rooms.',
        'unavailable'=>'That time or room is no longer available. Pick another option or send a message.',
        'duplicate'=>'You already have an open request for this room. Continue the conversation here.',
        'submitted'=>'Listing sent for verification. A moderator will check it before it goes live.',
        'profile'=>'Profile saved.',
        'intro'=>'Introduction submitted. A moderator will review it before it appears in Find roommates.',
        'withdrawn'=>'Your introduction is hidden. Your conversations are still in your inbox.',
        'welcome-host'=>'Welcome! Complete your host profile, then add your first room.',
        'review'=>'Thanks! Your review is waiting for moderation.',
        'reported'=>'Thanks for flagging this. A moderator will review the listing.',
        'sent'=>'Request sent. Your host will reply in this conversation.',
        'replied'=>'Message sent.',
        'relisted'=>'Room is live again and open to new requests.',
        'updated'=>'Request updated.',
        'early'=>'You can mark this complete once the viewing or move-in date has passed.',
        default=>''
    };
    if($message) echo '<p class="notice" role="status">'.bk_icon('sparkle',18).esc_html($message).'</p>';
}
function bk_form($mode,$class='stack',$thread=0,$attrs=''){
    echo '<form class="'.esc_attr($class).'" method="post" action="'.esc_url(admin_url('admin-post.php')).'"'.(in_array($mode,['room'],true)?' enctype="multipart/form-data"':'').' '.$attrs.'>';
    bk_hidden('_wpnonce',wp_create_nonce('bf_market'));
    wp_referer_field();
    bk_hidden('action','bf_market');
    bk_hidden('mode',$mode);
    if($thread) bk_hidden('thread',$thread);
}
function bk_hidden($k,$v){ echo '<input type="hidden" name="'.esc_attr($k).'" value="'.esc_attr($v).'">'; }
function bk_select($name,$title,$options,$value='',$any='',$attrs=''){
    echo '<label class="field"><span>'.esc_html($title).'</span><select name="'.esc_attr($name).'"'.($any?'':' required').' '.$attrs.'>';
    if($any) echo '<option value="">'.esc_html($any).'</option>';
    foreach($options as $k=>$label) echo '<option value="'.esc_attr($k).'" '.selected((string)$value,(string)$k,false).'>'.esc_html($label).'</option>';
    echo '</select></label>';
}
function bk_input($name,$title,$value='',$type='text',$attrs='required'){
    echo '<label class="field"><span>'.esc_html($title).'</span><input type="'.esc_attr($type).'" name="'.esc_attr($name).'" value="'.esc_attr($value).'" '.$attrs.'></label>';
}
function bk_checks($name,$legend,$options,$values,$icons=false){
    echo '<fieldset class="checks"><legend>'.esc_html($legend).'</legend><div>';
    foreach($options as $k=>$label) echo '<label class="tick"><input type="checkbox" name="'.esc_attr($name).'[]" value="'.esc_attr($k).'" '.checked(in_array($k,(array)$values),true,false).'><span>'.($icons?bk_icon((string)$k,17):'').esc_html($label).'</span></label>';
    echo '</div></fieldset>';
}
function bk_options($values){ return array_combine($values,$values); }
function bk_stars($score,$small=false){
    [$rating,$count]=$score;
    echo '<span class="score'.($small?' small':'').'">'.bk_icon('star',15).($count?'<b>'.number_format($rating,1).'</b> <span class="muted">('.(int)$count.')</span>':'<b>New</b>').'</span>';
}
function bk_save($id){
    echo '<button type="button" class="save" data-save="'.(int)$id.'" aria-label="Save '.esc_attr(get_the_title($id)).'" aria-pressed="false">'.bk_icon('heart',19).'</button>';
}
function bk_badge($label='Verified'){ echo '<span class="badge">'.bk_icon('verified',15).esc_html($label).'</span>'; }
function bk_avatar($uid,$size=48){
    $name=get_the_author_meta('display_name',$uid) ?: 'Roomivy member';
    $parts=preg_split('/\s+/',trim($name));
    $initials=mb_strtoupper(mb_substr($parts[0],0,1).(count($parts)>1?mb_substr(end($parts),0,1):''));
    $hue=['#FFD86B','#D7EFE0','#FFC9B8','#CFE0FF','#EBD9FF'][$uid%5];
    return '<span class="avatar" style="--s:'.(int)$size.'px;--bg:'.$hue.'" aria-hidden="true">'.esc_html($initials).'</span>';
}
function bk_habits($list,$class='chips'){
    echo '<div class="'.esc_attr($class).'">';
    foreach((array)$list as $h) if(isset(BF_HABITS[$h])) echo '<span data-habit="'.esc_attr($h).'">'.esc_html(BF_HABITS[$h]).'</span>';
    echo '</div>';
}
function bk_review($review,$link=false){
    $room=(int)bf_meta($review->ID,'room');
    $stars=(int)bf_meta($review->ID,'stars');
    echo '<article class="review">';
    if($link) echo '<a class="review-room" href="'.esc_url(get_permalink($room)).'"><img src="'.bk_img($room).'" width="56" height="42" alt="" loading="lazy"><span>'.esc_html(get_the_title($room)).'</span>'.bk_icon('arrow',16).'</a>';
    echo '<div class="between"><div class="stars" role="img" aria-label="'.$stars.' out of 5 stars">'.str_repeat(bk_icon('star',16),$stars).'</div><small class="pill-tag">'.esc_html(bf_meta($review->ID,'kind')==='stay'?'Verified stay':'Verified viewing').'</small></div>';
    echo '<p>'.esc_html($review->post_content).'</p><footer><b>'.esc_html($review->post_title).'</b><small class="muted">'.esc_html(get_the_date('M Y',$review)).'</small></footer></article>';
}
function bk_message($title='Message',$required=true,$placeholder=''){
    echo '<label class="field"><span>'.esc_html($title).'</span><textarea name="message" rows="3" maxlength="1500" placeholder="'.esc_attr($placeholder).'" '.($required?'required':'').'></textarea></label>';
}
/** Room card used in the catalogue, host pages and similar rooms. */
function bk_card($room,$i=0){
    $id=$room->ID;
    $score=bf_score($id);
    $taken=bf_taken($id);
    $gallery=bk_gallery($id,'medium_large');
    $habits=(array)bf_meta($id,'habits');
    $d=[
        'area'=>bf_meta($id,'area'),'campus'=>bf_meta($id,'campus'),'type'=>bf_meta($id,'type'),'term'=>bf_meta($id,'term'),
        'rent'=>(int)bf_meta($id,'rent'),'rating'=>$score[0],'available'=>bf_meta($id,'available'),'minutes'=>(int)bf_meta($id,'minutes'),
        'habits'=>implode(',',$habits),'perks'=>implode(',',(array)bf_meta($id,'perks')),'housemates'=>(int)bf_meta($id,'housemates'),
        'taken'=>$taken?1:0,'key'=>strtolower($room->post_title.' '.bf_meta($id,'area').' '.bf_meta($id,'campus').' '.bf_meta($id,'type').' '.bf_meta($id,'term')),
    ];
    $attrs='';
    foreach($d as $k=>$v) $attrs.=' data-'.$k.'="'.esc_attr((string)$v).'"';
    ?>
    <article class="card"<?=$attrs?> data-id="<?=(int)$id?>">
    <a class="card-link" href="<?=esc_url(get_permalink($id))?>">
    <div class="photo">
    <?php foreach($gallery as $g=>$src): ?><img src="<?=$src?>" alt="<?=$g?'':esc_attr($room->post_title)?>" width="450" height="338" <?=$i>3||$g?'loading="lazy"':''?> class="<?=$g?'':'on'?>"><?php endforeach; ?>
    <?php if(count($gallery)>1): ?><span class="dots" aria-hidden="true"><?=str_repeat('<i></i>',count($gallery))?></span><?php endif; ?>
    <span class="tags"><?php if($taken): ?><span class="tag dark">Reserved</span><?php else: ?><span class="tag"><?=bk_icon('verified',14)?>Verified</span><?php endif; ?></span>
    <span class="match" hidden><svg viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="15.5"/><circle class="arc" cx="18" cy="18" r="15.5" pathLength="100"/></svg><b></b></span>
    </div>
    <div class="card-body">
    <div class="between"><span class="eyebrow"><?=esc_html($d['type'].' · '.$d['area'])?></span><?php bk_stars($score,true); ?></div>
    <h3><?=esc_html($room->post_title)?></h3>
    <p class="muted line"><?=bk_icon('walk',16)?><?=(int)$d['minutes']?> min to <?=esc_html($d['campus'])?></p>
    <div class="between price-row"><p class="price"><strong><?=bk_money($d['rent'])?></strong> / month</p><small class="muted"><?=esc_html(bk_movein($d['available']))?></small></div>
    </div>
    </a>
    <?php bk_save($id); ?>
    </article>
    <?php
}
function bk_movein($date){
    $d=$date ? DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone()) : null;
    if(!$d) return '';
    return $d<=current_datetime() ? 'Move in now' : 'From '.wp_date('M j',$d->getTimestamp());
}
