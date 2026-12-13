<?php
defined('ABSPATH') || exit;
$offers=gsw_live_offers();
$month=gsw_months()[0];
$count_by=array_count_values(array_map(fn($p)=>gsw_meta($p,'style'),$offers));
$open=array_values(array_filter($offers,fn($p)=>gsw_slots_left((int)$p->post_author,$month)>0));
usort($open,fn($a,$b)=>(float)gsw_rating($b->ID)[0]<=>(float)gsw_rating($a->ID)[0]);
$artists=gsw_live_artists();
usort($artists,fn($a,$b)=>(float)gsw_artist_rating($b)[0]<=>(float)gsw_artist_rating($a)[0]);
$example=['sketch'=>[70,5,1,'Clean pencil sketch'],'colour'=>[160,10,1,'Flat colour study'],'finished'=>[320,21,2,'Fully painted, 11 × 14 in']];
?>
<section class="hero"><div class="wrap hero-grid">
    <div class="hero-copy">
        <h1>Commission original art from independent artists</h1>
        <p class="lede">Pet portraits, house portraits, family scenes and characters. See what a sketch, a colour study and a finished piece cost, book a slot in the artist’s month, and approve the sketch before they paint.</p>
        <form class="hero-search" role="search" action="<?=esc_url(gsw_url('commissions'))?>">
            <label class="field grow"><span>What would you like made?</span><input type="search" name="q" placeholder="Our dog Juno, a watercolour of the lake house…"></label>
            <label class="field"><span>Style</span><select name="style"><option value="">Any style</option><?php foreach(GSW_STYLES as $k=>[$label]):?><option value="<?=esc_attr($k)?>"><?=esc_html($label)?></option><?php endforeach?></select></label>
            <button class="btn blue"><?=gst_icon('search',18)?>Find artists</button>
        </form>
        <p class="hero-facts"><span><?=gst_icon('badge-check',16)?>Every listing reviewed by a moderator</span><span><?=gst_icon('hand-heart',16)?>Hand-made, no generative AI</span></p>
    </div>
    <figure class="hero-sheet" data-play>
        <?php gst_sheet(gst_asset('hero.webp'),$example,'','','Example commission of a sleeping cat')?>
        <figcaption>How artists price a commission: one picture at three stages. <span class="muted">Example image: Cat Nap by Henriëtte Ronner-Knip, public domain.</span></figcaption>
    </figure>
</div></section>

<section class="section wrap">
    <div class="head"><h2>Choose a style</h2><a class="text-link" href="<?=esc_url(gsw_url('commissions'))?>">All commissions</a></div>
    <ul class="swatches">
    <?php foreach(GSW_STYLES as $k=>[$label,$icon]):?>
        <li><a href="<?=esc_url(gsw_url('commissions',['style'=>$k]))?>" style="--pig:<?=esc_attr(gst_pigment($k))?>"><span class="blob" aria-hidden="true"><?=gst_icon($icon,22)?></span><b><?=esc_html($label)?></b><small><?=(int)($count_by[$k]??0)?> listing<?=($count_by[$k]??0)===1?'':'s'?></small></a></li>
    <?php endforeach?>
    </ul>
</section>

<?php if($open):?>
<section class="section wrap">
    <div class="head"><div><h2>Slots open in <?=esc_html(gsw_month_label($month,true))?></h2><p class="muted">These artists can still start a commission this month.</p></div><a class="text-link" href="<?=esc_url(gsw_url('commissions',['open'=>1]))?>">See all with open slots</a></div>
    <div class="grid"><?php foreach(array_slice($open,0,8) as $i=>$p)gst_card($p,$i)?></div>
</section>
<?php endif?>

<section class="section steps-band"><div class="wrap">
    <h2>How a commission works</h2>
    <ol class="steps">
        <li><?=gst_icon('palette',24)?><h3>Choose a tier and send your references</h3><p>Pick sketch, colour study or finished piece, add any extras, and upload a photo. You see the total before you send.</p></li>
        <li><?=gst_icon('calendar',24)?><h3>Hold a slot</h3><p>Your request holds a slot in the month you choose. The artist accepts and invoices a 50% deposit.</p></li>
        <li><?=gst_icon('pencil',24)?><h3>Approve the sketch</h3><p>The artist shares a sketch in your messages. Ask for changes now, while they’re easy.</p></li>
        <li><?=gst_icon('image',24)?><h3>Get the artwork</h3><p>Accept the finished piece or ask for a revision, then pay the balance and leave a review.</p></li>
    </ol>
</div></section>

<?php
$rows=[];
foreach(GSW_STYLES as $k=>[$label]){
    $set=array_filter($offers,fn($p)=>gsw_meta($p,'style')===$k);
    $s=gst_spread(array_map('gsw_from',$set));
    $f=gst_spread(array_map(fn($p)=>gsw_tiers($p)['finished'][0]??0,$set));
    if($s)$rows[$k]=[$label,$s,$f];
}
$ceil=max(1,...array_values(array_map(fn($r)=>$r[2]['high']??$r[1]['high'],$rows?:[[0,['high'=>1],null]])));
if($rows):?>
<section class="section wrap">
    <div class="head"><div><h2>What commissions cost</h2><p class="muted">Typical starting price and finished-piece price by style, from live listings.</p></div><a class="text-link" href="<?=esc_url(gsw_url('prices'))?>">Full price guide</a></div>
    <div class="market" data-reveal>
    <?php foreach($rows as $k=>[$label,$s,$f]):?>
        <a class="market-row" href="<?=esc_url(gsw_url('commissions',['style'=>$k]))?>" style="--pig:<?=esc_attr(gst_pigment($k))?>">
            <span class="market-label"><?=esc_html($label)?></span>
            <span class="range" aria-hidden="true"><i style="--a:<?=round($s['mid']/$ceil*100,1)?>%;--b:<?=round(($f['mid']??$s['mid'])/$ceil*100,1)?>%"></i></span>
            <span class="market-num">From <b><?=esc_html(gsw_money($s['mid']))?></b><?php if($f):?>, finished <b><?=esc_html(gsw_money($f['mid']))?></b><?php endif?></span>
        </a>
    <?php endforeach?>
    </div>
</section>
<?php endif?>

<?php if($artists):?>
<section class="section wrap">
    <div class="head"><h2>Artists taking commissions</h2><a class="text-link" href="<?=esc_url(gsw_url('artists'))?>">All artists</a></div>
    <div class="artist-grid"><?php foreach(array_slice($artists,0,4) as $a)gst_artist_card($a)?></div>
</section>
<section class="section wrap">
    <div class="head"><h2>From clients</h2><a class="text-link" href="<?=esc_url(gsw_url('reviews'))?>">All reviews</a></div>
    <?php gst_reviews_list(0,3)?>
</section>
<?php endif?>

<section class="section wrap">
    <div class="cta-band">
        <img src="<?=esc_url(gst_asset('studio.webp'))?>" width="560" height="384" alt="A painter’s studio with an easel by the window" loading="lazy">
        <div>
            <h2>Take commissions without the spreadsheet</h2>
            <p>Set your tiers and how many slots you take each month. Requests arrive with reference images, the deposit and balance are worked out for you, and the sketch, delivery and revisions all happen in one conversation.</p>
            <a class="btn blue" href="<?=esc_url(gsw_url('sell'))?>">Open commissions</a>
        </div>
    </div>
</section>
