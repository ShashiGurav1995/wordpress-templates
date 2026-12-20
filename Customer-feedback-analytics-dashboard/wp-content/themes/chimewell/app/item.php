<?php defined('ABSPATH') || exit;
$r=cw_row($id);
if(!$r):?>
<div class="empty-state big"><?=cwt_icon('search-x',34)?><h2>That feedback isn't here</h2><p>It may have been deleted, or it belongs to another workspace.</p><p class="actions"><a class="btn primary" href="<?=esc_url(cw_app_url('feedback'))?>">Back to feedback</a></p></div>
<?php return; endif;
$topics=cw_topics($org);
$keys=cw_row_topics($r);
$can=cw_can_work($r);
$cv=cw_can('customers.view');
$triage=cw_can('feedback.triage');
$members=cw_members($org);
$assignee=$r->assignee?get_userdata((int)$r->assignee):null;
$seg=cw_segment($r);
$events=array_reverse(cw_events($r));
$survey=$r->survey?get_post((int)$r->survey):null;
$first=$cv && $r->cust_name!==''?strtok($r->cust_name,' '):'';
$sign=(string)cw_oset($org,'reply_sign','')?:$me->display_name.', '.cw_name($org);
global $wpdb;
$newer=(int)$wpdb->get_var($wpdb->prepare('SELECT id FROM '.cw_table().' WHERE org=%d AND (created>%s OR (created=%s AND id>%d)) ORDER BY created ASC, id ASC LIMIT 1',$org,$r->created,$r->created,$r->id));
$older=(int)$wpdb->get_var($wpdb->prepare('SELECT id FROM '.cw_table().' WHERE org=%d AND (created<%s OR (created=%s AND id<%d)) ORDER BY created DESC, id DESC LIMIT 1',$org,$r->created,$r->created,$r->id));
$starts=[
    'sorry'=>['Apologize','Hi '.($first?:'there').",\n\nThank you for telling us about this, and I'm sorry we let you down. "],
    'fixed'=>['Say what changed','Hi '.($first?:'there').",\n\nYou were right, and we've changed something because of it: "],
    'thanks'=>['Thank them','Hi '.($first?:'there').",\n\nThank you for the kind words. I shared them with the team today, and it made their week. "],
    'more'=>['Ask for detail','Hi '.($first?:'there').",\n\nThanks for the feedback. Could you tell me a little more about what happened, so we can put it right? "],
];
?>
<div class="item-top">
    <a class="back" href="<?=esc_url(wp_get_referer() && str_contains((string)wp_get_referer(),'/app/feedback')?wp_get_referer():cw_app_url('feedback'))?>"><?=cwt_icon('arrow-left',17)?>All feedback</a>
    <nav class="item-nav" aria-label="Neighbouring feedback">
        <?php if($newer):?><a class="icon-btn" href="<?=esc_url(cw_app_url('item',$newer))?>" title="Newer"><?=cwt_icon('chevron-left',18)?><span class="sr">Newer</span></a><?php endif?>
        <?php if($older):?><a class="icon-btn" href="<?=esc_url(cw_app_url('item',$older))?>" title="Older"><?=cwt_icon('chevron-right',18)?><span class="sr">Older</span></a><?php endif?>
    </nav>
</div>

<div class="item-grid">
<div class="item-main">
    <article class="card fb-card seg-<?=esc_attr($seg)?><?=$r->priority?' urgent':''?>" data-reveal>
        <header class="fb-card-head">
            <div class="big-score">
                <?php if($r->score!==null):?>
                    <b><?=(int)$r->score?></b><span>out of <?=$r->kind==='nps'?10:5?></span>
                <?php else:?><?=cwt_icon('message-square-text',26)?><span>Comment</span><?php endif?>
            </div>
            <div class="fb-who">
                <p class="who-name"><?=esc_html($cv?($r->cust_name?:'Anonymous customer'):'Customer details hidden for your role')?></p>
                <?php if($cv && $r->cust_email):?><p class="who-mail"><?=cwt_icon('mail',14)?><?=esc_html($r->cust_email)?></p><?php endif?>
                <p class="fb-tags"><?=cwt_status($r->status)?><?php if($seg):?><span class="seg-tag s-<?=esc_attr($seg)?>"><?=esc_html(ucfirst($seg))?></span><?php endif?><?=cwt_sentiment($r->sentiment)?><?php if($r->priority):?><span class="urgent-tag"><?=cwt_icon('siren',13)?>Urgent</span><?php endif?></p>
            </div>
        </header>
        <blockquote class="fb-quote"><?=$r->comment!==''?nl2br(cwt_highlight($r->comment,$topics,$keys)):'<em class="muted">The customer left a score without a comment.</em>'?></blockquote>
        <?php if($keys):?><p class="chips"><?=cwt_topic_chips($keys,$topics,true)?></p><?php endif?>
        <dl class="fb-facts">
            <div><dt>Received</dt><dd><?=esc_html(mysql2date('M j, Y · g:i a',$r->created))?></dd></div>
            <div><dt>Channel</dt><dd><?=cwt_channel($r->channel)?></dd></div>
            <?php if($r->location):?><div><dt>Location</dt><dd><a href="<?=esc_url(cw_app_url('feedback',0,['location'=>$r->location]))?>"><?=esc_html($r->location)?></a></dd></div><?php endif?>
            <?php if($survey && $survey->post_type==='cw_survey'):?><div><dt>Survey</dt><dd><a href="<?=esc_url(cw_app_url('surveys',0,['edit'=>$survey->ID]))?>"><?=esc_html(cw_name($survey->ID))?></a></dd></div><?php endif?>
            <div><dt>Assigned to</dt><dd><?=$assignee?cwt_avatar($assignee->display_name,$assignee->ID,22).esc_html($assignee->display_name):'<span class="muted">Nobody yet</span>'?></dd></div>
            <?php if($r->first_touch):?><div><dt>First response</dt><dd><?=esc_html(cw_duration_label(cw_hours($r->created,$r->first_touch)))?></dd></div><?php endif?>
        </dl>
    </article>

    <section class="card reply-card" data-reveal style="--d:.06s">
        <h2><?=cwt_icon('reply',19)?>Reply to the customer</h2>
        <?php if($r->reply!==''):?>
            <div class="sent-reply"><p class="small muted">Your last reply</p><p><?=nl2br(esc_html($r->reply))?></p></div>
        <?php endif?>
        <?php if(!$cv):?>
            <p class="muted">Your role can read feedback but not contact customers.</p>
        <?php elseif(!$can):?>
            <p class="muted">This feedback is assigned to <?=esc_html($assignee?$assignee->display_name:'someone else')?>. Ask an admin or analyst to reassign it to you.</p>
        <?php else:?>
            <?php cwt_error('fb_reply')?>
            <form method="post" class="reply-form">
                <?php cwt_nonce('fb_reply')?>
                <input type="hidden" name="item_id" value="<?=$r->id?>">
                <p class="starts" aria-label="Start from"><?php foreach($starts as $k=>[$label,$text]):?><button type="button" class="pill" data-insert="<?=esc_attr($text)?>" data-target="reply-text"><?=esc_html($label)?></button><?php endforeach?></p>
                <label class="field"><span class="sr">Reply</span><textarea id="reply-text" name="reply" rows="6" required minlength="10" placeholder="Write like a person, not a company. Say what you'll change."><?=esc_textarea(cw_old_text('reply'))?></textarea></label>
                <p class="small muted sign-preview">Signed: <?=esc_html($sign)?></p>
                <div class="form-foot">
                    <label class="check"><input type="checkbox" name="close" value="1" <?=$r->status!=='closed'?'checked':''?>><span>Close this feedback after replying</span></label>
                    <button class="btn primary" type="submit"><?=cwt_icon('send',17)?><?=$r->cust_email?'Send reply':'Save reply'?></button>
                </div>
                <?php if(!$r->cust_email):?><p class="small muted"><?=cwt_icon('info',14)?>No email on file. The reply is saved here so the team knows what was said; contact the customer another way.</p><?php endif?>
            </form>
            <p class="small"><a href="<?=esc_url(cw_url('guides/reply-to-negative-feedback'))?>" target="_blank" rel="noopener">How to reply to negative feedback</a></p>
        <?php endif?>
    </section>

    <section class="card timeline-card" data-reveal style="--d:.1s">
        <h2><?=cwt_icon('history',19)?>Timeline</h2>
        <?php if($can):?>
        <?php cwt_error('fb_note')?>
        <form method="post" class="note-form">
            <?php cwt_nonce('fb_note')?>
            <input type="hidden" name="item_id" value="<?=$r->id?>">
            <label class="field"><span class="sr">Internal note</span><input type="text" name="note" maxlength="2000" placeholder="Add an internal note. Customers never see these." required></label>
            <button class="btn ghost" type="submit">Add note</button>
        </form>
        <?php endif?>
        <ol class="timeline">
            <?php foreach($events as $i=>$e): $u=$e['uid']?get_userdata((int)$e['uid']):null; $note=str_starts_with($e['text'],'Note: ');?>
            <li class="<?=$note?'is-note':''?>" style="--i:<?=min($i,12)?>">
                <?=$u?cwt_avatar($u->display_name,$u->ID,28):'<span class="t-sys">'.cwt_icon($e['who']==='Customer'?'user-round':'sparkles',15).'</span>'?>
                <div><p><b><?=esc_html($u?$u->display_name:($e['who']?:'Chimewell'))?></b> <?=esc_html($note?substr($e['text'],6):$e['text'])?></p><time><?=esc_html(mysql2date('M j, g:i a',$e['t']).' · '.cw_ago($e['t']))?></time></div>
            </li>
            <?php endforeach?>
        </ol>
    </section>
</div>

<aside class="item-side">
    <?php if($can):?>
    <form method="post" class="card side-form" data-reveal style="--d:.04s">
        <?php cwt_nonce('fb_update')?>
        <input type="hidden" name="item_id" value="<?=$r->id?>">
        <h2>Triage</h2>
        <?php cwt_error('fb_update')?>
        <fieldset class="status-pick">
            <legend>Status</legend>
            <?php foreach(CW_STATUSES as $k=>$l):?><label class="st-opt st-<?=$k?>"><input type="radio" name="status" value="<?=$k?>" <?=checked($r->status,$k,false)?>><span><?=esc_html($l)?></span></label><?php endforeach?>
        </fieldset>
        <label class="field"><span>Assigned to</span>
            <select name="assignee">
                <option value="0">Nobody</option>
                <?php foreach($members as $m): if(!cw_can('feedback.triage_own',$m->ID))continue; if(!$triage && !in_array((int)$m->ID,[(int)$uid,(int)$r->assignee],true))continue;?>
                <option value="<?=$m->ID?>" <?=selected((int)$r->assignee,(int)$m->ID,false)?>><?=esc_html($m->display_name.((int)$m->ID===$uid?' (you)':''))?></option>
                <?php endforeach?>
            </select>
        </label>
        <label class="check"><input type="checkbox" name="priority" value="1" <?=checked((int)$r->priority,1,false)?>><span>Urgent</span></label>
        <fieldset class="topic-pick">
            <legend>Topics</legend>
            <input type="hidden" name="topics_sent" value="1">
            <?php foreach($topics as $k=>$t):?><label class="chip-check" style="--c:<?=esc_attr($t['color'])?>"><input type="checkbox" name="topics[]" value="<?=esc_attr($k)?>" <?=in_array($k,$keys,true)?'checked':''?>><span><?=esc_html($t['name'])?></span></label><?php endforeach?>
        </fieldset>
        <fieldset class="senti-pick">
            <legend>Sentiment</legend>
            <?php foreach(['1'=>['Positive','smile','pos'],'0'=>['Neutral','meh','neu'],'-1'=>['Negative','frown','neg']] as $k=>[$l,$ic,$c]):?><label class="se-<?=$c?>"><input type="radio" name="sentiment" value="<?=$k?>" <?=checked((int)$r->sentiment,(int)$k,false)?>><span><?=cwt_icon($ic,16)?><?=$l?></span></label><?php endforeach?>
        </fieldset>
        <button class="btn primary wide" type="submit">Save changes</button>
        <p class="small muted">Corrected topics stay put when topic keywords change later.</p>
    </form>
    <?php else:?>
    <div class="card side-form" data-reveal>
        <h2>Triage</h2>
        <p class="muted"><?=cw_can('feedback.triage_own')?'This feedback is assigned to '.esc_html($assignee?$assignee->display_name:'someone else').', so only they, an analyst or an admin can change it.':'Your role can read feedback but not change it.'?></p>
    </div>
    <?php endif?>

    <?php if($cv && $r->cust_email):
        $more=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.cw_table().' WHERE org=%d AND cust_email=%s AND id<>%d',$org,$r->cust_email,$r->id));
        if($more):?>
    <div class="card mini-card" data-reveal style="--d:.08s"><p><?=cwt_icon('history',17)?><span><b><?=$more?></b> more from this customer</span></p><a href="<?=esc_url(cw_app_url('feedback',0,['q'=>$r->cust_name?:$r->cust_email]))?>">See them</a></div>
    <?php endif; endif?>

    <?php if(cw_can('feedback.delete')):?>
    <form method="post" class="danger-zone" data-confirm="Delete this feedback for good? It also leaves the dashboard numbers.">
        <?php cwt_nonce('fb_delete')?>
        <input type="hidden" name="item_id" value="<?=$r->id?>">
        <button class="link-btn danger" type="submit"><?=cwt_icon('trash-2',15)?>Delete feedback</button>
    </form>
    <?php endif?>
</aside>
</div>
