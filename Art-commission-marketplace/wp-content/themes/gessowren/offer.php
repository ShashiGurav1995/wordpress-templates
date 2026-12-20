<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$artist=(int)$p->post_author;
$uid=get_current_user_id();
$mine=$uid===$artist;
$tiers=gsw_tiers($p);
$first=array_key_last($tiers);
$selected=isset($tiers[gsw_query('tier')])?gsw_query('tier'):$first;
$months=gsw_months();
$open_month='';
foreach($months as $ym)if(gsw_slots_left($artist,$ym)){$open_month=$ym;break;}
$closed=!gsw_slots_total($artist);
$formats=(array)gsw_meta($p,'formats');
$fees=array_combine($formats,array_map(fn($f)=>GSW_FORMATS[$f][1],$formats));
$extra=(float)gsw_meta($p,'extra');
$commercial=(float)gsw_meta($p,'commercial');
$credit=gsw_meta($p,'credit');
?>
<div class="wrap section offer">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(gsw_url('commissions'))?>">Commissions</a><?=gst_icon('chevron-right',14)?><a href="<?=esc_url(gsw_url('commissions',['style'=>gsw_meta($p,'style')]))?>"><?=esc_html(gsw_style($p))?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=gst_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<header class="offer-head">
    <h1><?=esc_html($p->post_title)?></h1>
    <p class="offer-by">
        <a class="by" href="<?=esc_url(get_author_posts_url($artist))?>"><?=gst_avatar($artist,32)?><?=esc_html(gsw_studio($artist))?></a>
        <span><?=esc_html(gsw_umeta($artist,'city').', '.gsw_umeta($artist,'country'))?></span>
        <?php gst_stars($p->ID)?>
        <?php if(gsw_umeta($artist,'verified')):?><span class="checked"><?=gst_icon('badge-check',15)?>Portfolio checked</span><?php endif?>
        <span class="checked quiet"><?=gst_icon('hand-heart',15)?>Hand-made, no generative AI</span>
    </p>
</header>
<div class="offer-grid">
<div class="offer-main">
    <figure class="hero-art">
        <div class="mat big"><img src="<?=esc_url(gsw_media($p))?>" width="900" height="700" alt="<?=esc_attr('Example of '.mb_strtolower($p->post_title).' by '.gsw_studio($artist))?>"></div>
        <?php if($credit):?><figcaption>Sample listing. Example image: <?=esc_html($credit)?></figcaption><?php endif?>
    </figure>

    <section class="tier-pick" aria-labelledby="tiers-h">
        <h2 id="tiers-h">Choose a tier</h2>
        <p class="muted">The same commission at each stage. Prices are for one subject.</p>
        <?php
        // The panes belong to the request form through the form attribute, so they work without JavaScript.
        ob_start();
        gst_sheet(gsw_media($p),$tiers,'tier',$selected,$p->post_title);
        echo str_replace('type="radio" name="tier"','type="radio" form="request-form" name="tier"',ob_get_clean());
        ?>
    </section>

    <section class="about-offer">
        <h2>About this commission</h2>
        <p><?=nl2br(esc_html($p->post_content))?></p>
        <dl class="facts">
            <div><dt>Medium</dt><dd><?=esc_html(gsw_meta($p,'medium'))?></dd></div>
            <div><dt>Size</dt><dd><?=esc_html(gsw_meta($p,'size'))?></dd></div>
            <div><dt>You’ll receive</dt><dd><?=implode('<br>',array_map(fn($f)=>esc_html(GSW_FORMATS[$f][0]),$formats))?></dd></div>
            <div><dt>Extra subjects</dt><dd><?=$extra?esc_html(gsw_money($extra).' each, up to '.GSW_MAX_SUBJECTS.' in total'):'One subject per commission'?></dd></div>
            <div><dt>Commercial licence</dt><dd><?=$commercial?esc_html(gsw_money($commercial)):'Personal use only'?></dd></div>
            <div><dt>Rush</dt><dd><?=gsw_meta($p,'rush')?'Available: '.(int)(GSW_RUSH*100).'% more, about '.(int)(GSW_RUSH*100).'% faster':'Not offered'?></dd></div>
        </dl>
        <?php if(gsw_umeta($artist,'will') || gsw_umeta($artist,'wont')):?>
        <div class="will">
            <div><h3><?=gst_icon('check',18)?>Will draw</h3><p><?=esc_html(gsw_umeta($artist,'will'))?></p></div>
            <div><h3><?=gst_icon('ban',18)?>Won’t draw</h3><p><?=esc_html(gsw_umeta($artist,'wont'))?></p></div>
        </div>
        <?php endif?>
    </section>

    <section class="artist-box">
        <a class="by big" href="<?=esc_url(get_author_posts_url($artist))?>"><?=gst_avatar($artist,64)?><span><b><?=esc_html(gsw_studio($artist))?></b><small><?=esc_html(get_the_author_meta('display_name',$artist))?>, taking commissions since <?=esc_html(gsw_umeta($artist,'since'))?></small></span></a>
        <p><?=esc_html(gsw_umeta($artist,'bio'))?></p>
        <p class="muted">Usually replies <?=esc_html(gsw_umeta($artist,'reply')?:'within a day')?>. Works in <?=esc_html(mb_strtolower(implode(', ',(array)gsw_umeta($artist,'media'))))?>.</p>
    </section>

    <section id="reviews">
        <?php [$score,$n]=gsw_rating($p->ID);?>
        <h2>Reviews <?php if($n):?><span class="muted"><?=esc_html($score)?> out of 5 from <?=(int)$n?></span><?php endif?></h2>
        <?php gst_reviews_list($p->ID)?>
    </section>

    <?php if($uid && !$mine):?>
    <details class="report"><summary><?=gst_icon('flag',15)?>Report this listing</summary>
        <form method="post" class="stack"><?php gst_nonce('report')?><input type="hidden" name="offer" value="<?=(int)$p->ID?>">
            <label>Reason<select name="reason"><?php foreach(gsw_report_reasons() as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>Details (optional)<textarea name="details" rows="2" maxlength="1500" placeholder="Links to the original work help us act quickly"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<aside class="request" id="request">
<form method="post" enctype="multipart/form-data" class="request-card" id="request-form"
    data-tiers="<?=esc_attr(wp_json_encode(array_map(fn($t)=>['price'=>(float)$t[0],'days'=>(int)$t[1],'rev'=>(int)$t[2]],$tiers)))?>"
    data-extra="<?=esc_attr($extra)?>" data-commercial="<?=esc_attr($commercial)?>" data-fees="<?=esc_attr(wp_json_encode($fees))?>"
    data-rush="<?=esc_attr(GSW_RUSH)?>" data-deposit="<?=esc_attr(GSW_DEPOSIT)?>">
    <?php gst_nonce('request')?><input type="hidden" name="offer" value="<?=(int)$p->ID?>">
    <div class="chosen" aria-live="polite">
        <span class="chosen-name" id="q-tier"><?=esc_html(GSW_TIERS[$selected][0])?></span>
        <b class="chosen-price" id="q-total"><?=esc_html(gsw_money($tiers[$selected][0]))?></b>
        <span class="muted" id="q-days"><?=(int)$tiers[$selected][1]?> days of work, <?=(int)$tiers[$selected][2]?> revisions</span>
    </div>
    <noscript><p class="fine">Choose a tier on the commission sheet.</p></noscript>
    <?php if($extra):?>
    <div class="row-field"><span>Subjects<small><?=esc_html(gsw_money($extra))?> for each extra person or pet</small></span>
        <span class="stepper"><button type="button" data-step="-1" aria-label="One fewer subject"><?=gst_icon('minus',16)?></button><input type="number" name="subjects" value="1" min="1" max="<?=GSW_MAX_SUBJECTS?>" aria-label="Subjects"><button type="button" data-step="1" aria-label="One more subject"><?=gst_icon('plus',16)?></button></span></div>
    <?php else:?><input type="hidden" name="subjects" value="1"><?php endif?>
    <fieldset class="formats"><legend>You’ll receive</legend>
        <?php foreach($formats as $i=>$fk):?><label class="opt"><input type="radio" name="format" value="<?=esc_attr($fk)?>" <?php checked($i,0)?>><span><?=esc_html(GSW_FORMATS[$fk][0])?><small><?=GSW_FORMATS[$fk][1]?esc_html('+'.gsw_money(GSW_FORMATS[$fk][1]).' shipping'):'Included'?></small></span></label><?php endforeach?>
    </fieldset>
    <?php if($commercial || gsw_meta($p,'rush')):?>
    <fieldset class="addons"><legend>Add-ons</legend>
        <?php if($commercial):?><label class="check"><input type="checkbox" name="commercial" value="1"><span>Commercial licence <small>+<?=esc_html(gsw_money($commercial))?></small></span></label><?php endif?>
        <?php if(gsw_meta($p,'rush')):?><label class="check"><input type="checkbox" name="rush" value="1"><span>Rush <small>+<?=(int)(GSW_RUSH*100)?>%, finished sooner</small></span></label><?php endif?>
    </fieldset>
    <?php endif?>
    <fieldset class="months"><legend>Slot</legend>
        <?php if($closed):?><p class="warn">This artist has closed commissions for now.</p><?php endif?>
        <?php foreach($months as $ym):$left=gsw_slots_left($artist,$ym);$total=gsw_slots_total($artist);?>
        <label class="month <?=$left?'':'full'?>"><input type="radio" name="month" value="<?=esc_attr($ym)?>" <?php checked($ym,$open_month)?> <?=$left?'':'disabled'?>>
            <span><b><?=esc_html(gsw_month_label($ym,true))?></b>
            <span class="well-row" aria-hidden="true"><?php for($i=0;$i<min($total,12);$i++):?><i class="<?=$i<$left?'open':''?>"></i><?php endfor?></span>
            <small><?=$left?esc_html($left.' of '.$total.' open'):'Booked up'?></small></span></label>
        <?php endforeach?>
    </fieldset>
    <?php if($uid):?>
    <label class="brief">What should the artist make?<textarea name="message" rows="4" required minlength="20" maxlength="2000" placeholder="Who or what is in it, the mood, colours you love, anything that must be included"></textarea></label>
    <label class="upload"><?=gst_icon('upload',18)?><span>Reference photo (optional)<small>JPG, PNG or WebP up to 5 MB. Share more in messages.</small></span><input type="file" name="reference" accept="image/jpeg,image/png,image/webp"></label>
    <?php else:?>
    <p class="fine">Log in or sign up to write your brief and attach a reference photo.</p>
    <?php endif?>
    <dl class="quote">
        <div><dt id="q-line">Tier</dt><dd id="q-base"><?=esc_html(gsw_money($tiers[$selected][0]))?></dd></div>
        <div id="q-extra-row" hidden><dt>Extra subjects</dt><dd id="q-extra"></dd></div>
        <div id="q-licence-row" hidden><dt>Commercial licence</dt><dd id="q-licence"></dd></div>
        <div id="q-rush-row" hidden><dt>Rush</dt><dd id="q-rush"></dd></div>
        <div><dt>Shipping</dt><dd id="q-fee">Included</dd></div>
        <div class="total"><dt>Total</dt><dd id="q-sum"><?=esc_html(gsw_money($tiers[$selected][0]))?></dd></div>
        <div class="deposit"><dt>Deposit when accepted</dt><dd id="q-deposit"><?=esc_html(gsw_money($tiers[$selected][0]*GSW_DEPOSIT))?></dd></div>
    </dl>
    <?php if($mine):?><p class="fine">This is your listing. Clients see this form here.</p>
    <?php elseif(!$uid):?>
    <a class="btn blue wide" href="<?=esc_url(gsw_url('join',['return_id'=>$p->ID]))?>">Sign up to request</a>
    <p class="fine">Already have an account? <a class="text-link" href="<?=esc_url(gsw_url('login',['return_id'=>$p->ID]))?>">Log in</a></p>
    <?php else:?>
    <button class="btn blue wide" id="submit-request" <?=$open_month?'':'disabled'?>>Send request and hold slot</button>
    <p class="fine">Nothing is charged now. If the artist accepts, they invoice the deposit. You approve the sketch before they finish.</p>
    <?php endif?>
</form>
<?php if($uid && !$mine):?>
<details class="ask"><summary><?=gst_icon('message-circle',16)?>Ask <?=esc_html(gsw_studio($artist))?> a question first</summary>
    <form method="post" class="stack"><?php gst_nonce('enquire')?><input type="hidden" name="offer" value="<?=(int)$p->ID?>">
        <label class="sr" for="ask-msg">Your question</label><textarea id="ask-msg" name="message" rows="3" required maxlength="2000" placeholder="Can you paint two dogs and a cat? Do you ship to Australia?"></textarea>
        <button class="btn line">Send question</button></form>
</details>
<?php endif?>
</aside>
</div>

<?php
$more=array_values(array_filter(gsw_live_offers(),fn($o)=>$o->ID!==$p->ID && (int)$o->post_author===$artist));
$similar=array_values(array_filter(gsw_live_offers(),fn($o)=>$o->ID!==$p->ID && (int)$o->post_author!==$artist && gsw_meta($o,'style')===gsw_meta($p,'style')));
if($more):?>
<section class="section"><div class="head"><h2>More from <?=esc_html(gsw_studio($artist))?></h2></div><div class="grid"><?php foreach(array_slice($more,0,4) as $i=>$o)gst_card($o,$i+4)?></div></section>
<?php endif; if($similar):?>
<section class="section"><div class="head"><h2>Other <?=esc_html(mb_strtolower(gsw_style($p)))?></h2><a class="text-link" href="<?=esc_url(gsw_url('compare',['ids'=>implode(',',array_merge([$p->ID],wp_list_pluck(array_slice($similar,0,2),'ID')))]))?>">Compare side by side</a></div><div class="grid"><?php foreach(array_slice($similar,0,4) as $i=>$o)gst_card($o,$i+4)?></div></section>
<?php endif?>
</div>
<?php if(!$mine):?><a class="jump only-mobile" href="#request" data-jump><span>From <b><?=esc_html(gsw_money(gsw_from($p)))?></b></span><span class="btn blue">Request</span></a><?php endif?>
