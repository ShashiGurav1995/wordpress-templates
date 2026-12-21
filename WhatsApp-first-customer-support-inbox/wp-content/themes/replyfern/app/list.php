<?php defined('ABSPATH') || exit;
/* The conversation list, shared by the Inbox and the conversation screen. Filters come from the query string. */
$views=['mine'=>'Mine','free'=>'Unassigned','all'=>'All open','pending'=>'Waiting','late'=>'Past target','resolved'=>'Resolved','spam'=>'Spam'];
if(!rf_limit($org,'sla'))unset($views['late']);
if(!rf_can('conv.delete'))unset($views['spam']);
$lv=rf_query('view');
$q=rf_query('q');
if(!isset($views[$lv]))$lv=$q!=='' || $conv?'all':(rf_can('conv.reply')?'mine':'all');
$box=rf_query('box');
if(!isset(rf_inboxes($org)[$box]))$box='';
$list=rf_visible_convs($org,$uid);
$counts=[];
foreach($views as $k=>$l)$counts[$k]=0;
$match=function($c,$k)use($uid){
    $s=rf_status($c);
    return match($k){
        'mine'=>$s==='open' && rf_assignee($c)===$uid,
        'free'=>$s==='open' && !rf_assignee($c),
        'all'=>$s==='open',
        'pending'=>$s==='pending',
        'late'=>rf_sla_state($c)==='breached',
        'resolved'=>$s==='resolved',
        'spam'=>$s==='spam',
    };
};
$shown=[];
foreach($list as $c){
    if($box && rf_meta($c,'inbox')!==$box)continue;
    foreach($views as $k=>$l)if($match($c,$k))$counts[$k]++;
    if($q!==''){
        $ct=rf_conv_contact($c);
        $hay=mb_strtolower(rf_contact_name($ct).' '.($ct?rf_meta($ct,'phone'):'').' '.rf_meta($c,'tags').' '.implode(' ',array_column(array_filter(rf_msgs($c),fn($m)=>$m['dir']!=='sys'),'text')));
        $qd=preg_replace('/\D/','',$q);
        if(!str_contains($hay,mb_strtolower($q)) && !($qd!=='' && strlen($qd)>=4 && str_contains(preg_replace('/\D/','',$ct?rf_meta($ct,'phone'):''),$qd)))continue;
        $shown[]=$c;continue;
    }
    if($match($c,$lv))$shown[]=$c;
}
$shown=rf_sort_convs($shown);
$current=$conv?->ID??0;
$keep=['view'=>$lv,'box'=>$box,'q'=>$q];
?>
<section class="clist" aria-label="Conversations">
    <div class="clist-head">
        <div class="clist-views" role="tablist" aria-label="Show">
            <?php foreach($views as $k=>$l):?><a role="tab" aria-selected="<?=$lv===$k && $q===''?'true':'false'?>" href="<?=esc_url(rf_app_url('inbox',0,['view'=>$k,'box'=>$box]))?>"><?=esc_html($l)?><?php if($counts[$k] && $k!=='resolved'):?><em><?=$counts[$k]?></em><?php endif?></a><?php endforeach?>
        </div>
        <?php if($box || $q!==''):?><p class="clist-filter"><?=$box?rft_inbox($org,$box):''?><?=$q!==''?'<span>Search: <b>'.esc_html($q).'</b></span>':''?><a href="<?=esc_url(rf_app_url('inbox',0,['view'=>$lv]))?>">Clear</a></p><?php endif?>
    </div>
    <?php if(!$shown):?>
        <div class="clist-empty"><?=rft_icon($lv==='free'?'check-check':'inbox',34)?><p><?=match(true){$q!==''=>'Nothing matches that search.',$lv==='mine'=>'Nothing assigned to you. Take one from Unassigned.',$lv==='free'=>'Every conversation has an owner.',default=>'No conversations here.'}?></p>
        <?php if(!rf_numbers($org) && rf_can('inboxes.edit')):?><a class="btn primary small" href="<?=esc_url(rf_app_url('inboxes').'#numbers')?>">Add your number</a><?php endif?></div>
    <?php else:?>
    <ul class="clist-items">
        <?php foreach($shown as $c):
            $ct=rf_conv_contact($c);$name=rf_contact_name($ct);
            $last=rf_last_msg($c);$left=rf_window_left($c);$sla=rf_sla_state($c);$unread=rf_unread($c,$uid) && in_array(rf_status($c),['open','pending'],true);
            $a=rf_assignee($c);?>
        <li class="<?=$current===$c->ID?'on':''?><?=$unread?' unread':''?>">
            <a href="<?=esc_url(rf_app_url('c',$c->ID,$keep))?>" <?=$current===$c->ID?'aria-current="page"':''?>>
                <?=rft_avatar($name,38)?>
                <span class="ci-main">
                    <span class="ci-top"><b><?=esc_html($name)?></b><small><?=esc_html(rf_clock((string)rf_meta($c,'last_at')))?></small></span>
                    <span class="ci-text"><?=$last && $last['dir']!=='in'?rft_icon('corner-up-left',13).' ':''?><?=esc_html(mb_strimwidth(wp_strip_all_tags($c->post_content),0,70,'…'))?></span>
                    <span class="ci-meta"><?=rft_inbox($org,(string)rf_meta($c,'inbox'))?><?php if(rf_priority($c)!=='normal'):?><span class="prio p-<?=rf_priority($c)?>"><?=esc_html(RF_PRIORITIES[rf_priority($c)])?></span><?php endif?><?php if($sla && $sla!=='ok'):?><span class="wait <?=$sla?>"><?=rft_icon('clock',12)?><?=esc_html(rf_duration(rf_waiting($c)))?></span><?php endif?><span class="ci-who"><?=$a?esc_html(rf_first_name($a)):'Unassigned'?></span></span>
                </span>
                <?php if(in_array(rf_status($c),['open','pending'],true)):?><?=rft_ring($left,22)?><?php endif?>
                <?php if($unread):?><i class="dot" aria-label="Unread"></i><?php endif?>
            </a>
        </li>
        <?php endforeach?>
    </ul>
    <?php endif?>
</section>
