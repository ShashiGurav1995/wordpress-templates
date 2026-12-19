<?php defined('ABSPATH') || exit;
$f=cw_list_filters();
$view=cw_query('view')==='board'?'board':'list';
$topics=cw_topics($org);
$members=cw_members($org);
$names=[];foreach($members as $mm)$names[$mm->ID]=$mm->display_name;
$cv=cw_can('customers.view');
$work=cw_can('feedback.triage_own');
$page=max(1,(int)cw_query('pg',1));
$per=40;
$here=fn($extra=[],$drop=[])=>cw_app_url('feedback',0,array_diff_key(array_merge($_GET?array_map(fn($v)=>is_string($v)?sanitize_text_field(wp_unslash($v)):'',$_GET):[],$extra),array_flip(array_merge($drop,['done','n','skipped']))));
$tabs=[
    'all'=>['All',[]],
    'open'=>['Open',['status'=>'open']],
    'new'=>['New',['status'=>'new']],
    'me'=>['Assigned to me',['status'=>'open','assignee'=>'me']],
    'none'=>['Unassigned',['status'=>'open','assignee'=>'none']],
    'det'=>['Detractors',['segment'=>'detractors']],
    'closed'=>['Closed',['status'=>'closed']],
];
$cur_tab='';
foreach($tabs as $k=>[,$args]){
    $cmp=$args;
    if(($cmp['assignee']??'')==='me')$cmp['assignee']=(string)$uid;
    $have=array_intersect_key($f,array_flip(['status','assignee','segment']));
    if($have==$cmp){$cur_tab=$k;break;}
}
$total=cw_feedback_count($org,$f);
$rows=$view==='list'?cw_feedback($org,$f,$per,($page-1)*$per,cw_query('sort')==='old'?'created ASC':(cw_query('sort')==='low'?'score ASC':'created DESC')):[];
$filtered=array_diff_key($f,array_flip(['status','assignee','segment']));
?>
<div class="list-head">
    <nav class="tabs" aria-label="Views">
        <?php foreach($tabs as $k=>[$label,$args]):?><a href="<?=esc_url(cw_app_url('feedback',0,$args+$filtered+($view==='board'?['view'=>'board']:[])))?>" <?=$cur_tab===$k?'aria-current="true"':''?>><?=esc_html($label)?><?php if($k==='me' || $k==='new'):$c=cw_feedback_count($org,['status'=>$k==='new'?'new':'open']+($k==='me'?['assignee'=>(string)$uid]:[]));if($c):?><em><?=$c?></em><?php endif;endif?></a><?php endforeach?>
    </nav>
    <div class="list-tools">
        <div class="seg small" role="group" aria-label="Layout">
            <a href="<?=esc_url($here([],['view','pg']))?>" <?=$view==='list'?'aria-current="true"':''?>><?=cwt_icon('list',16)?>List</a>
            <a href="<?=esc_url($here(['view'=>'board'],['pg','status']))?>" <?=$view==='board'?'aria-current="true"':''?>><?=cwt_icon('layers',16)?>Board</a>
        </div>
        <?php if(cw_can('reports.export')):?>
            <?php if(cw_limit($org,'csv')):?><a class="btn ghost small" href="<?=esc_url(add_query_arg(array_merge($f,['_wpnonce'=>wp_create_nonce('cw_export')]),cw_app_url('export')))?>"><?=cwt_icon('download',16)?>Export CSV</a>
            <?php else:?><a class="btn ghost small" href="<?=esc_url(cw_app_url('billing'))?>" title="CSV export is on Growth and Scale"><?=cwt_icon('lock',15)?>Export CSV</a><?php endif?>
        <?php endif?>
    </div>
</div>

<form class="filters-bar" method="get" action="<?=esc_url(cw_app_url('feedback'))?>" data-filters>
    <?php foreach(['status','assignee','segment','view'] as $k)if(cw_query($k)!==''):?><input type="hidden" name="<?=$k?>" value="<?=esc_attr(cw_query($k))?>"><?php endif?>
    <label class="f-search"><?=cwt_icon('search',16)?><span class="sr">Search</span><input type="search" name="q" value="<?=esc_attr(cw_query('q'))?>" placeholder="Search comments, names, locations"></label>
    <label><span class="sr">Sentiment</span><select name="sentiment" data-autosubmit><option value="">Any mood</option><?php foreach(['1'=>'Positive','0'=>'Neutral','-1'=>'Negative'] as $k=>$l):?><option value="<?=$k?>" <?=cw_query('sentiment')===(string)$k?'selected':''?>><?=$l?></option><?php endforeach?></select></label>
    <label><span class="sr">Topic</span><select name="topic" data-autosubmit><option value="">Any topic</option><?php foreach($topics as $k=>$t):?><option value="<?=esc_attr($k)?>" <?=cw_query('topic')===$k?'selected':''?>><?=esc_html($t['name'])?></option><?php endforeach?></select></label>
    <label><span class="sr">Channel</span><select name="channel" data-autosubmit><option value="">Any channel</option><?php foreach(CW_CHANNELS as $k=>[$l]):?><option value="<?=$k?>" <?=cw_query('channel')===$k?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <?php if(cw_locations($org)):?><label><span class="sr">Location</span><select name="location" data-autosubmit><option value="">Any location</option><?php foreach(cw_locations($org) as $l):?><option <?=cw_query('location')===$l?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label><?php endif?>
    <label><span class="sr">Scale</span><select name="kind" data-autosubmit><option value="">NPS, CSAT and comments</option><?php foreach(CW_KINDS as $k=>$l):?><option value="<?=$k?>" <?=cw_query('kind')===$k?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <label class="f-date"><span>From</span><input type="date" name="from" value="<?=esc_attr(cw_query('from'))?>" max="<?=esc_attr(cw_today())?>"></label>
    <label class="f-date"><span>To</span><input type="date" name="to" value="<?=esc_attr(cw_query('to'))?>" max="<?=esc_attr(cw_today())?>"></label>
    <button class="btn ghost small" type="submit"><?=cwt_icon('filter',15)?>Apply</button>
    <?php if($filtered):?><a class="link-btn" href="<?=esc_url(cw_app_url('feedback',0,array_intersect_key($f,array_flip(['status','assignee','segment']))+($view==='board'?['view'=>'board']:[])))?>">Clear filters</a><?php endif?>
    <?php if(!empty($f['topic']) && isset($topics[$f['topic']])):?><span class="f-note">Showing <span class="chip" style="--c:<?=esc_attr($topics[$f['topic']]['color'])?>"><?=esc_html($topics[$f['topic']]['name'])?></span></span><?php endif?>
</form>
<?php cwt_error('fb_bulk')?>

<?php if($view==='board'):
    $fb=$f; unset($fb['status']);?>
<div class="board" data-board>
    <?php wp_nonce_field('cw_form','cw_nonce',false)?>
    <?php foreach(CW_STATUSES as $st=>$label): $cards=cw_feedback($org,$fb+['status'=>$st],$st==='closed'?20:40); $cnt=cw_feedback_count($org,$fb+['status'=>$st]);?>
    <section class="col col-<?=$st?>" data-col="<?=$st?>" aria-label="<?=esc_attr($label)?>">
        <header><?=cwt_status($st)?><em data-col-count><?=$cnt?></em></header>
        <div class="col-body" data-drop="<?=$st?>">
            <?php foreach($cards as $r): $can=cw_can_work($r);?>
            <article class="b-card<?=$r->priority?' urgent':''?>" <?=$can?'draggable="true"':''?> data-id="<?=$r->id?>" tabindex="0">
                <header><?=cwt_score($r)?><?=cwt_sentiment($r->sentiment,false)?><time><?=esc_html(cw_ago($r->created))?></time></header>
                <a href="<?=esc_url(cw_app_url('item',$r->id))?>"><?=esc_html(wp_trim_words($r->comment?:'No comment',16,'…'))?></a>
                <footer><span class="chips"><?=cwt_topic_chips(array_slice(cw_row_topics($r),0,2),$topics)?></span><?=$r->assignee && isset($names[$r->assignee])?cwt_avatar($names[$r->assignee],$r->assignee,24):''?></footer>
                <?php if($can):?><label class="move"><span class="sr">Move to</span><select data-move><?php foreach(CW_STATUSES as $k=>$l):?><option value="<?=$k?>" <?=$k===$st?'selected':''?>><?=esc_html($l)?></option><?php endforeach?></select></label><?php endif?>
            </article>
            <?php endforeach?>
            <?php if($cnt>count($cards)):?><a class="col-more" href="<?=esc_url(cw_app_url('feedback',0,$fb+['status'=>$st]))?>">See all <?=$cnt?></a><?php endif?>
            <?php if(!$cards):?><p class="col-empty">Nothing here.</p><?php endif?>
        </div>
    </section>
    <?php endforeach?>
</div>
<p class="small muted board-hint"><?=cwt_icon('info',14)?>Drag a card to another column, or use its menu, to change its status.</p>
<?php else:?>
<form method="post" class="fb-list-form<?=$work?'':' no-bulk'?>" data-bulk>
    <?php cwt_nonce('fb_bulk')?>
    <input type="hidden" name="back" value="<?=esc_attr($here())?>">
    <?php if($work):?>
    <div class="bulk-bar" data-bulk-bar>
        <span><b data-bulk-n>0</b> selected</span>
        <select name="bulk" aria-label="Bulk action">
            <optgroup label="Status"><?php foreach(CW_STATUSES as $k=>$l):?><option value="status_<?=$k?>">Move to <?=esc_html($l)?></option><?php endforeach?></optgroup>
            <optgroup label="Assign"><option value="assign_me">Assign to me</option><?php if(cw_can('feedback.triage')):foreach($members as $mm): if(!cw_can('feedback.triage_own',$mm->ID) || $mm->ID===$uid)continue;?><option value="assign_<?=$mm->ID?>">Assign to <?=esc_html($mm->display_name)?></option><?php endforeach;endif?><option value="assign_0">Unassign</option></optgroup>
            <?php if(cw_can('feedback.delete')):?><optgroup label="Danger"><option value="delete">Delete</option></optgroup><?php endif?>
        </select>
        <button class="btn primary small" type="submit" data-bulk-go>Apply</button>
    </div>
    <?php endif?>
    <div class="fb-table card">
        <div class="fb-row fb-th">
            <?php if($work):?><label class="cb"><input type="checkbox" data-check-all aria-label="Select all"></label><?php else:?><span></span><?php endif?>
            <span>Score</span><span>Comment</span><span class="hide-s">Topics</span><span class="hide-m">From</span><span>Status</span>
            <span class="sort"><a href="<?=esc_url($here(['sort'=>cw_query('sort')==='old'?'':'old'],['pg']))?>"><?=cw_query('sort')==='old'?'Oldest':'Newest'?><?=cwt_icon('chevron-down',14)?></a></span>
        </div>
        <?php foreach($rows as $i=>$r):?>
        <div class="fb-row<?=$r->priority?' urgent':''?><?=$r->status==='new'?' is-new':''?>" style="--i:<?=min($i,20)?>">
            <?php if($work):?><label class="cb"><input type="checkbox" name="ids[]" value="<?=$r->id?>" aria-label="Select feedback <?=$r->id?>"></label><?php else:?><span></span><?php endif?>
            <span class="c-score"><?=cwt_score($r)?></span>
            <a class="c-text" href="<?=esc_url(cw_app_url('item',$r->id))?>">
                <span class="c-comment"><?php if($r->priority):?><span class="urgent-tag"><?=cwt_icon('siren',13)?>Urgent</span><?php endif?><?=esc_html($r->comment!==''?wp_trim_words($r->comment,24,'…'):'No comment')?></span>
                <span class="c-meta"><?=cwt_sentiment($r->sentiment)?><?=cwt_channel($r->channel)?><?php if($r->location):?><span><?=cwt_icon('map-pin',13)?><?=esc_html($r->location)?></span><?php endif?><?=$r->reply!==''?'<span class="replied">'.cwt_icon('reply',13).'Replied</span>':''?></span>
            </a>
            <span class="c-topics hide-s"><?=cwt_topic_chips(array_slice(cw_row_topics($r),0,3),$topics)?></span>
            <span class="c-who hide-m"><b><?=esc_html($cv && $r->cust_name?$r->cust_name:($cv?'Anonymous':'Customer'))?></b><time datetime="<?=esc_attr($r->created)?>"><?=esc_html(cw_date_label($r->created,'M j').' · '.cw_ago($r->created))?></time></span>
            <span class="c-status"><?=cwt_status($r->status)?><?=$r->assignee && isset($names[$r->assignee])?cwt_avatar($names[$r->assignee],$r->assignee,24):''?></span>
            <span></span>
        </div>
        <?php endforeach?>
        <?php if(!$rows):?>
            <div class="empty-state big"><?=cwt_icon('inbox',34)?><h2>No feedback matches</h2><p><?=cw_feedback_count($org)?'Try another view or clear the filters.':'Create a survey link or add feedback by hand to get started.'?></p>
            <?php if(!cw_feedback_count($org)):?><p class="actions"><a class="btn primary" href="<?=esc_url(cw_app_url('surveys',0,['new'=>1]))?>">Create a survey link</a> <a class="btn ghost" href="<?=esc_url(cw_app_url('add'))?>">Add feedback</a></p><?php endif?></div>
        <?php endif?>
    </div>
</form>
<?php $pages=(int)ceil($total/$per); if($pages>1):?>
<nav class="pager" aria-label="Pages">
    <span><?=number_format(($page-1)*$per+1)?>–<?=number_format(min($total,$page*$per))?> of <?=number_format($total)?></span>
    <?php if($page>1):?><a class="btn ghost small" href="<?=esc_url($here(['pg'=>$page-1]))?>"><?=cwt_icon('chevron-left',16)?>Newer</a><?php endif?>
    <?php if($page<$pages):?><a class="btn ghost small" href="<?=esc_url($here(['pg'=>$page+1]))?>">Older<?=cwt_icon('chevron-right',16)?></a><?php endif?>
</nav>
<?php elseif($total):?><p class="pager"><span><?=number_format($total)?> <?=$total===1?'item':'items'?></span></p><?php endif?>
<?php endif?>
