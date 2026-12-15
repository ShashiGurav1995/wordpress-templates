<?php $list=tl_alerts($uid,60);?>
<div class="list-head"><p class="muted">Bookings, changes, no-shows, team and billing news for you.</p>
<?php if($unseen):?><form method="post"><?php tt_nonce('alerts_read')?><button class="btn btn-outline btn-sm"><?=tt_icon('check',16)?><span>Mark all read</span></button></form><?php endif?></div>
<div class="card">
<?php if(!$list):?><div class="empty-mini"><?=tt_icon('bell',22)?><p>No alerts yet.</p></div><?php endif?>
<ul class="alert-list big"><?php foreach($list as $i=>$a):?><li class="<?=$a->seen?'':'unread'?>" style="--i:<?=min($i,12)?>"><span class="al-ic al-<?=esc_attr($a->kind)?>"><?=tt_icon(['booked'=>'calendar-plus','cancelled'=>'calendar-x','moved'=>'repeat','no_show'=>'user-x','team'=>'user-plus','billing'=>'credit-card','limit'=>'gauge','welcome'=>'sparkles'][$a->kind]??'bell',16)?></span><a href="<?=esc_url($a->url?:'#')?>"><?=esc_html($a->msg)?><small><?=esc_html(wp_date('D j M, g:i a',$a->created,tl_tz($ws)))?></small></a></li><?php endforeach?></ul>
</div>
