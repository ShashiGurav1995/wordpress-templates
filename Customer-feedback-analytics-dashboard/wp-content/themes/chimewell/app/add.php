<?php defined('ABSPATH') || exit;
$kind=cw_old('kind','nps');
$score=cw_old('score');
$locs=cw_locations($org);
$max=(int)cw_limit($org,'responses');
$left=$max?max(0,$max-cw_month_responses($org)):null;
$csv_ok=cw_limit($org,'csv');
$sample="date,score,comment,name,email,channel,location\n".cw_now()->modify('-3 days')->format('Y-m-d').",4,\"Lovely staff, but the wait for a table was long\",Ana P.,,review,".($locs[0]??'Main Street')."\n".cw_now()->modify('-2 days')->format('Y-m-d').",2,\"Ordered online and the package arrived damaged\",,,review,\n";
?>
<div class="add-grid">
<section class="card add-card" data-reveal>
    <h2><?=cwt_icon('message-square-plus',20)?>Add one piece of feedback</h2>
    <p class="muted">For a phone call, a comment card or something said at the counter. It's tagged the moment you save it.</p>
    <?php if($left===0):?><p class="form-error" role="alert"><?=cwt_icon('triangle-alert',18)?><span>This month's <?=number_format($max)?> responses are used up. <a href="<?=esc_url(cw_app_url('billing'))?>">Upgrade</a> to add more.</span></p><?php endif?>
    <?php cwt_error('fb_add')?>
    <form method="post" class="add-form" data-analyze-form>
        <?php cwt_nonce('fb_add')?>
        <fieldset class="kind-pick">
            <legend>What kind of feedback?</legend>
            <?php foreach(CW_KINDS as $k=>$l):?><label><input type="radio" name="kind" value="<?=$k?>" <?=checked($kind,$k,false)?> data-kind><span><?=cwt_icon(['nps'=>'gauge','csat'=>'smile','text'=>'message-square-text'][$k],18)?><?=esc_html($l)?></span></label><?php endforeach?>
        </fieldset>
        <fieldset class="score-pick" data-score-for="nps" <?=$kind!=='nps'?'hidden':''?>>
            <legend>Score <span class="muted">How likely are they to recommend you?</span></legend>
            <div class="nps-row"><?php for($i=0;$i<=10;$i++):?><label class="<?=$i<=6?'n-d':($i<=8?'n-p':'n-r')?>"><input type="radio" name="score" value="<?=$i?>" <?=$kind==='nps' && $score===(string)$i?'checked':''?>><span><?=$i?></span></label><?php endfor?></div>
            <p class="scale-ends"><span>Not at all likely</span><span>Extremely likely</span></p>
        </fieldset>
        <fieldset class="score-pick" data-score-for="csat" <?=$kind!=='csat'?'hidden':''?>>
            <legend>Score <span class="muted">How satisfied were they?</span></legend>
            <div class="csat-pick"><?php foreach([1=>'Very unhappy',2=>'Unhappy',3=>'Okay',4=>'Happy',5=>'Very happy'] as $i=>$l):?><label class="c-<?=$i?>"><input type="radio" name="score" value="<?=$i?>" <?=$kind==='csat' && $score===(string)$i?'checked':''?>><span><b><?=$i?></b><small><?=$l?></small></span></label><?php endforeach?></div>
        </fieldset>
        <label class="field"><span>What did they say?</span><textarea name="comment" rows="5" maxlength="5000" data-analyze placeholder="Type it in their words, e.g. “Waited 25 minutes for a latte and nobody said sorry.”"><?=esc_textarea(cw_old_text('comment'))?></textarea></label>
        <div class="analyze-preview" data-analyze-out aria-live="polite">
            <p class="muted small"><?=cwt_icon('sparkles',15)?>Start typing to see how it will be tagged.</p>
        </div>
        <div class="field-row">
            <label class="field"><span>Channel</span><select name="channel"><?php foreach(CW_CHANNELS as $k=>[$l]):?><option value="<?=$k?>" <?=selected(cw_old('channel','phone'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <?php if($locs):?><label class="field"><span>Location</span><select name="location"><option value="">Not tied to one</option><?php foreach($locs as $l):?><option <?=selected(cw_old('location'),$l,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label><?php endif?>
            <label class="field"><span>Received</span><input type="date" name="received" value="<?=esc_attr(cw_old('received',cw_today()))?>" max="<?=esc_attr(cw_today())?>"></label>
        </div>
        <div class="field-row">
            <label class="field"><span>Customer name <em>optional</em></span><input type="text" name="cust_name" maxlength="120" value="<?=esc_attr(cw_old('cust_name'))?>" autocomplete="off"></label>
            <label class="field"><span>Customer email <em>optional</em></span><input type="email" name="cust_email" maxlength="190" value="<?=esc_attr(cw_old('cust_email'))?>" autocomplete="off"></label>
        </div>
        <div class="form-foot">
            <?php if(cw_can('feedback.triage_own')):?><label class="check"><input type="checkbox" name="assign_me" value="1" <?=checked(cw_old('assign_me','1'),'1',false)?>><span>Assign it to me</span></label><?php endif?>
            <button class="btn primary" type="submit" <?=$left===0?'disabled':''?>><?=cwt_icon('check',18)?>Save and tag</button>
        </div>
    </form>
</section>

<aside class="add-side">
    <section class="card import-card" data-reveal style="--d:.06s">
        <h2><?=cwt_icon('file-up',20)?>Import a CSV</h2>
        <p class="muted">Bring in online reviews, a stack of typed-up comment cards or answers from another survey tool.</p>
        <?php if(!cw_can('reports.export')):?>
            <p class="lock-note"><?=cwt_icon('lock',16)?>Your role can't import files. Ask an owner, admin or analyst.</p>
        <?php elseif(!$csv_ok):?>
            <p class="lock-note"><?=cwt_icon('lock',16)?>CSV import is on Growth and Scale.</p>
            <a class="btn ghost wide" href="<?=esc_url(cw_app_url('billing'))?>">See plans</a>
        <?php else:?>
            <?php cwt_error('fb_import')?>
            <form method="post" enctype="multipart/form-data" class="import-form">
                <?php cwt_nonce('fb_import')?>
                <label class="drop" data-drop-file>
                    <input type="file" name="csv" accept=".csv,text/csv" required>
                    <span class="drop-ico"><?=cwt_icon('upload',24)?></span>
                    <span data-file-name><b>Choose a file</b> or drop it here</span>
                    <small>CSV, up to 2 MB and 2,000 rows</small>
                </label>
                <div class="field-row">
                    <label class="field"><span>Scores are</span><select name="default_kind"><option value="csat">1 to 5 stars</option><option value="nps">0 to 10</option></select></label>
                    <label class="field"><span>Channel</span><select name="channel"><?php foreach(CW_CHANNELS as $k=>[$l]):?><option value="<?=$k?>" <?=selected('review',$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                </div>
                <button class="btn primary wide" type="submit"><?=cwt_icon('file-up',17)?>Import and tag</button>
            </form>
            <details class="cols-help">
                <summary>Which columns are read?</summary>
                <ul>
                    <li><b>comment</b> or <b>score</b>, at least one</li>
                    <li>Use <b>date</b> for the date received, for example 2026-04-01. Blank dates use today. Invalid and future dates are skipped.</li>
                    <li><b>name</b>, <b>email</b>, <b>location</b>, <b>channel</b>, and <b>type</b> (nps, csat or text)</li>
                </ul>
                <p>Headings like “Review”, “Rating” or “Store” are understood too.</p>
            </details>
            <a class="small" download="chimewell-sample.csv" href="data:text/csv;charset=utf-8,<?=rawurlencode($sample)?>"><?=cwt_icon('download',14)?>Download a sample file</a>
        <?php endif?>
    </section>
    <?php if($max):?>
    <section class="card mini-card" data-reveal style="--d:.1s">
        <p><?=cwt_icon('gauge',17)?><span><b><?=number_format((int)$left)?></b> of <?=number_format($max)?> responses left this month</span></p>
    </section>
    <?php endif?>
    <section class="card tip-card" data-reveal style="--d:.14s">
        <h3>Collect it automatically</h3>
        <p>A survey link gathers scores from receipts, texts and emails without anyone typing.</p>
        <a href="<?=esc_url(cw_app_url('surveys'))?>">Open survey links<?=cwt_icon('arrow-right',15)?></a>
    </section>
</aside>
</div>
