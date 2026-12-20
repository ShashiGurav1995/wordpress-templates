<?php
defined('ABSPATH') || exit;
$offers=gsw_live_offers();
$month=gsw_months()[0];

if(is_page('artists')):
    $style=array_key_exists(gsw_query('style'),GSW_STYLES)?gsw_query('style'):'';
    $country=in_array(gsw_query('country'),GSW_COUNTRIES,true)?gsw_query('country'):'';
    $open=gsw_query('open')==='1';
    $artists=array_values(array_filter(gsw_live_artists(),function($uid) use ($style,$country,$open,$month){
        if($country && gsw_umeta($uid,'country')!==$country)return false;
        if($open && !gsw_slots_left($uid,$month))return false;
        if($style && !array_filter(gsw_artist_offers($uid,'publish'),fn($p)=>gsw_meta($p,'style')===$style))return false;
        return true;
    }));
    usort($artists,fn($a,$b)=>[!gsw_slots_left($a,$month),-(float)gsw_artist_rating($a)[0]]<=>[!gsw_slots_left($b,$month),-(float)gsw_artist_rating($b)[0]]);
?>
<div class="wrap section">
    <div class="browse-head"><div><h1>Find an artist</h1><p class="muted"><?=count($artists)?> artist<?=count($artists)===1?'':'s'?> taking commissions<?=$country?' in '.esc_html($country):''?>. Artists who can start this month come first.</p></div></div>
    <form class="inline-filters" action="<?=esc_url(gsw_url('artists'))?>">
        <label class="field">Style<select name="style" data-autosubmit><option value="">Any style</option><?php foreach(GSW_STYLES as $k=>[$label]):?><option value="<?=esc_attr($k)?>" <?php selected($k,$style)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
        <label class="field">Based in<select name="country" data-autosubmit><option value="">Anywhere</option><?php foreach(GSW_COUNTRIES as $c):?><option <?php selected($c,$country)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
        <label class="switch"><input type="checkbox" name="open" value="1" <?php checked($open)?> data-autosubmit><span>Slots open in <?=esc_html(gsw_month_label($month,true))?></span></label>
        <noscript><button class="btn line">Apply</button></noscript>
    </form>
    <?php if($artists):?><div class="artist-grid"><?php foreach($artists as $a)gst_artist_card($a)?></div>
    <?php else:?><div class="panel empty"><h2>No artists match</h2><p>Try another style or country.</p><a class="btn line" href="<?=esc_url(gsw_url('artists'))?>">Show all artists</a></div><?php endif?>
</div>

<?php elseif(is_page('prices')):
    $rows=[];
    foreach(GSW_STYLES as $k=>[$label]){
        $set=array_values(array_filter($offers,fn($p)=>gsw_meta($p,'style')===$k));
        if(!$set)continue;
        $tier=[];
        foreach(array_keys(GSW_TIERS) as $t)$tier[$t]=gst_spread(array_map(fn($p)=>gsw_tiers($p)[$t][0]??0,$set));
        $days=gst_spread(array_map(fn($p)=>gsw_tiers($p)['finished'][1]??gsw_fastest($p),$set));
        $rows[$k]=['label'=>$label,'from'=>gst_spread(array_map('gsw_from',$set)),'tier'=>$tier,'days'=>$days,'n'=>count($set)];
    }
    $all_high=max(1,...array_values(array_map(fn($r)=>max(array_map(fn($s)=>$s['high']??0,$r['tier'])),$rows?:[['tier'=>[['high'=>1]]]])));
    $extra=gst_spread(array_map(fn($p)=>gsw_meta($p,'extra'),$offers));
    $licence=gst_spread(array_map(fn($p)=>gsw_meta($p,'commercial'),$offers));
    $tier_all=[];
    foreach(array_keys(GSW_TIERS) as $t)$tier_all[$t]=gst_spread(array_map(fn($p)=>gsw_tiers($p)[$t][0]??0,$offers));
?>
<div class="wrap section prices">
    <header class="page-head">
        <h1>How much does an art commission cost?</h1>
        <p class="lede">Prices from <?=count($offers)?> live listings on Gessowren, in US dollars. Each bar runs from the cheapest to the most expensive listing in a style. The mark shows the typical price, the median.</p>
    </header>
    <?php if($rows):?>
    <div class="tier-summary" data-reveal>
        <?php foreach($tier_all as $t=>$s):if(!$s)continue;?>
        <div class="tier-stat t-<?=esc_attr($t)?>"><span class="note"><?=esc_html(GSW_TIERS[$t][0])?></span><b data-count="<?=esc_attr(round($s['mid']))?>" data-prefix="$"><?=esc_html(gsw_money($s['mid']))?></b><small>typical, <?=esc_html(gsw_money($s['low']).' to '.gsw_money($s['high']))?></small></div>
        <?php endforeach?>
    </div>
    <div class="price-table" data-reveal>
        <div class="pt-row pt-head" aria-hidden="true"><span>Style</span><span>Sketch, colour study and finished piece</span><span>Typical finished turnaround</span></div>
        <?php foreach($rows as $k=>$r):?>
        <section class="pt-row" style="--pig:<?=esc_attr(gst_pigment($k))?>">
            <h2><a href="<?=esc_url(gsw_url('commissions',['style'=>$k]))?>"><?=esc_html($r['label'])?></a><small><?=(int)$r['n']?> listing<?=$r['n']===1?'':'s'?></small></h2>
            <div class="bars">
            <?php foreach($r['tier'] as $t=>$s):if(!$s)continue;?>
                <div class="pbar t-<?=esc_attr($t)?>"><span class="bar-label"><?=esc_html(GSW_TIERS[$t][0])?></span>
                    <span class="track"><i style="--lo:<?=round($s['low']/$all_high*100,1)?>%;--hi:<?=round($s['high']/$all_high*100,1)?>%;--mid:<?=round($s['mid']/$all_high*100,1)?>%"></i></span>
                    <span class="bar-num"><?=esc_html(gst_range_label($s))?></span></div>
            <?php endforeach?>
            </div>
            <p class="pt-days"><?=$r['days']?esc_html(round($r['days']['mid']).' days'):'–'?></p>
        </section>
        <?php endforeach?>
    </div>
    <?php else:?><div class="panel empty"><h2>No listings yet</h2><p>The price guide fills in as artists list commissions.</p></div><?php endif?>
    <section class="section">
        <h2>What changes the price</h2>
        <div class="factors">
            <div><h3><?=gst_icon('users',20)?>More subjects</h3><p>Each extra person or pet adds <?=$extra?esc_html(gst_range_label($extra).', typically '.gsw_money($extra['mid'])):'a set amount'?>. Some listings are for one subject only.</p></div>
            <div><h3><?=gst_icon('briefcase',20)?>Commercial use</h3><p>Using the art on products, covers or ads needs a commercial licence: <?=$licence?esc_html(gst_range_label($licence).' on listings that offer one'):'offered by some artists'?>. Personal use is always included.</p></div>
            <div><h3><?=gst_icon('hourglass',20)?>Rush</h3><p>A rush adds <?=(int)(GSW_RUSH*100)?>% and cuts the turnaround by about the same. Not every artist offers it.</p></div>
            <div><h3><?=gst_icon('printer',20)?>Prints and originals</h3><p>A digital file is included. An archival print adds <?=esc_html(gsw_money(GSW_FORMATS['print'][1]))?> shipping, and a shipped original <?=esc_html(gsw_money(GSW_FORMATS['original'][1]))?>.</p></div>
            <div><h3><?=gst_icon('frame',20)?>Size and medium</h3><p>Oil and pastel on larger supports cost the most and take the longest. Ink and graphite sketches are the quickest way to start.</p></div>
        </div>
    </section>
</div>
<?php
elseif(is_page('compare')):
    $ids=array_slice(array_unique(array_filter(array_map('intval',explode(',',gsw_query('ids'))))),0,3);
    $picked=array_values(array_filter(array_map('get_post',$ids),fn($p)=>$p && $p->post_type==='gsw_offer' && $p->post_status==='publish'));
?>
<div class="wrap section compare-page">
    <header class="page-head"><h1>Compare artists and prices</h1>
    <p class="lede">Put up to three listings side by side, or scan every artist in a style. Tap Compare on any listing to add it.</p></header>
    <?php if(count($picked)>=2):?>
    <div class="side-by-side">
        <?php
        $rowsdef=[
            'Artist'=>fn($p)=>'<a class="text-link" href="'.esc_url(get_author_posts_url($p->post_author)).'">'.esc_html(gsw_studio((int)$p->post_author)).'</a>',
            'Style and medium'=>fn($p)=>esc_html(gsw_style($p).', '.gsw_meta($p,'medium')),
            'Sketch'=>fn($p)=>isset(gsw_tiers($p)['sketch'])?esc_html(gsw_money(gsw_tiers($p)['sketch'][0]).' in '.gsw_tiers($p)['sketch'][1].' days'):'–',
            'Colour study'=>fn($p)=>isset(gsw_tiers($p)['colour'])?esc_html(gsw_money(gsw_tiers($p)['colour'][0]).' in '.gsw_tiers($p)['colour'][1].' days'):'–',
            'Finished piece'=>fn($p)=>isset(gsw_tiers($p)['finished'])?esc_html(gsw_money(gsw_tiers($p)['finished'][0]).' in '.gsw_tiers($p)['finished'][1].' days'):'–',
            'Revisions on top tier'=>fn($p)=>esc_html((string)(($t=gsw_tiers($p))?end($t)[2]:0)),
            'Extra subject'=>fn($p)=>(float)gsw_meta($p,'extra')?esc_html(gsw_money(gsw_meta($p,'extra'))):'One subject only',
            'Commercial licence'=>fn($p)=>(float)gsw_meta($p,'commercial')?esc_html(gsw_money(gsw_meta($p,'commercial'))):'Not offered',
            'You’ll receive'=>fn($p)=>implode('<br>',array_map(fn($f)=>esc_html(GSW_FORMATS[$f][0]),(array)gsw_meta($p,'formats'))),
            'Open slots'=>fn($p)=>esc_html(($n=gsw_slots_left((int)$p->post_author,gsw_months()[0]))?$n.' in '.gsw_month_label(gsw_months()[0],true):(($next=gsw_next_open((int)$p->post_author))?'Next: '.gsw_month_label($next,true):'Booked up')),
            'Rating'=>function($p){ob_start();gst_stars($p->ID);return ob_get_clean();},
        ];?>
        <table class="sbs">
            <caption class="sr">Side-by-side comparison of <?=count($picked)?> listings</caption>
            <thead><tr><td></td><?php foreach($picked as $p):?><th scope="col"><a class="sbs-img" href="<?=esc_url(get_permalink($p))?>"><span class="mat"><img src="<?=esc_url(gsw_media($p))?>" alt="" width="300" height="230"></span><b><?=esc_html($p->post_title)?></b></a></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach($rowsdef as $label=>$fn):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach($picked as $p):?><td><?=$fn($p)?></td><?php endforeach?></tr><?php endforeach?>
            <tr class="sbs-go"><td></td><?php foreach($picked as $p):?><td><a class="btn blue wide" href="<?=esc_url(get_permalink($p).'#request')?>">Choose this artist</a></td><?php endforeach?></tr>
            </tbody>
        </table>
    </div>
    <?php else:?><p class="notice" role="status"><?=gst_icon('info',18)?>Pick two or three listings with the Compare button to see them side by side. Below, every listing is grouped by style.</p><?php endif?>
    <?php foreach(GSW_STYLES as $k=>[$label]):
        $set=array_values(array_filter($offers,fn($p)=>gsw_meta($p,'style')===$k));
        if(!$set)continue;
        usort($set,fn($a,$b)=>gsw_from($a)<=>gsw_from($b));?>
    <section class="section">
        <h2><?=esc_html($label)?></h2>
        <div class="table-wrap"><table class="compare-table">
            <thead><tr><th scope="col">Listing</th><th scope="col">From</th><th scope="col">Finished piece</th><th scope="col">Fastest</th><th scope="col">Open in <?=esc_html(gsw_month_label($month,true))?></th><th scope="col">Rating</th></tr></thead>
            <tbody><?php foreach($set as $p):$t=gsw_tiers($p);?>
            <tr><th scope="row"><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><small><?=esc_html(gsw_studio((int)$p->post_author).', '.gsw_meta($p,'medium'))?></small></th>
                <td><?=esc_html(gsw_money(gsw_from($p)))?></td><td><?=isset($t['finished'])?esc_html(gsw_money($t['finished'][0])):'–'?></td><td><?=gsw_fastest($p)?> days</td>
                <td><?=gsw_slots_left((int)$p->post_author,$month)?></td><td><?php gst_stars($p->ID)?></td></tr>
            <?php endforeach?></tbody>
        </table></div>
    </section>
    <?php endforeach?>
</div>

<?php elseif(is_page('reviews')):
    $all=gsw_reviews();
    $dist=array_fill(1,5,0);
    foreach($all as $r)$dist[(int)gsw_meta($r,'stars')]=($dist[(int)gsw_meta($r,'stars')]??0)+1;
    $n=0;$sum=0;
    foreach($offers as $p){[$s,$c]=gsw_rating($p->ID);if($c){$n+=$c;$sum+=$c*(float)$s;}}
?>
<div class="wrap section">
    <header class="page-head"><h1>Art commission reviews</h1>
    <p class="lede">Only clients with a completed commission can review it, once, and a moderator approves every review before it appears.</p></header>
    <?php if($all):?>
    <div class="review-summary" data-reveal>
        <p class="big-score"><b><?=$n?esc_html(number_format($sum/$n,1)):'New'?></b><span>average from <?=(int)$n?> ratings</span></p>
        <div class="dist"><?php foreach(range(5,1) as $s):$w=count($all)?round($dist[$s]/count($all)*100):0;?><div><span><?=$s?> star<?=$s>1?'s':''?></span><span class="track"><i style="--w:<?=$w?>%"></i></span><span><?=(int)$dist[$s]?></span></div><?php endforeach?></div>
    </div>
    <?php endif?>
    <?php gst_reviews_list()?>
</div>

<?php elseif(is_page('how-it-works')):?>
<div class="wrap section how">
    <header class="page-head"><h1>How commissioning works</h1>
    <p class="lede">A commission on Gessowren is one conversation between you and the artist, from your first reference photo to the finished piece. Here’s what happens, in order.</p></header>
    <ol class="steps long">
        <li><?=gst_icon('palette',24)?><h2>Choose a listing and a tier</h2><p>Every listing has up to three tiers: a sketch, a colour study and a finished piece. Each lists its price, turnaround and how many revisions are included. Add extra subjects, a commercial licence or a rush, and choose how you’d like to receive it.</p></li>
        <li><?=gst_icon('calendar',24)?><h2>Send your request and hold a slot</h2><p>Artists take a set number of commissions each month. Your request holds one slot in the month you choose, with your description and a reference photo. Nothing is charged yet.</p></li>
        <li><?=gst_icon('hand-coins',24)?><h2>The artist accepts and invoices a deposit</h2><p>If the artist accepts, they send an invoice for half the total. If they decline, or you withdraw before they accept, the slot opens again straight away.</p></li>
        <li><?=gst_icon('pencil',24)?><h2>Approve the sketch</h2><p>The artist shares a sketch in your conversation. Approve it, or reply with changes. It’s the easiest moment to move a pose or swap a background.</p></li>
        <li><?=gst_icon('image',24)?><h2>Receive the artwork</h2><p>The artist delivers a preview of the finished piece. Accept it, or ask for a revision while you have some left. Then pay the balance, and the artist sends the file or ships the original.</p></li>
        <li><?=gst_icon('star',24)?><h2>Leave a review</h2><p>Once the commission is complete, you can review it. Reviews are checked by a moderator before they appear.</p></li>
    </ol>
    <section class="section faq">
        <h2>Questions</h2>
        <?php foreach(gst_faq() as [$q,$a]):?><details><summary><?=esc_html($q)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?>
    </section>
    <p><a class="btn blue" href="<?=esc_url(gsw_url('commissions'))?>">Browse commissions</a></p>
</div>

<?php elseif(is_page('sell')):?>
<div class="wrap section sell">
    <div class="cta-band tall">
        <img src="<?=esc_url(gst_asset('studio.webp'))?>" width="560" height="384" alt="A painter’s studio with an easel by the window">
        <div>
            <h1>Open commissions on Gessowren</h1>
            <p class="lede">List what you make as a sketch, a colour study and a finished piece. Set how many commissions you take each month, and requests arrive with references, a price and a slot already agreed.</p>
            <a class="btn blue" href="<?=esc_url(is_user_logged_in()?gsw_url('account',['tab'=>gsw_is_artist()?'listings':'sell']):gsw_url('join',['role'=>'artist']))?>">Create an artist account</a>
        </div>
    </div>
    <section class="section calc-band">
        <div>
            <h2>Estimate a month of commissions</h2>
            <p class="muted">Before materials and any payment fees. Gessowren doesn’t take a cut in this first version.</p>
        </div>
        <form class="calc" id="calc" onsubmit="return false">
            <label>Commissions a month <output id="o-slots">6</output><input type="range" id="c-slots" min="1" max="20" value="6"></label>
            <label>Average price <output id="o-price">$240</output><input type="range" id="c-price" min="40" max="1200" step="10" value="240"></label>
            <label>Materials and shipping per piece <output id="o-cost">$25</output><input type="range" id="c-cost" min="0" max="200" step="5" value="25"></label>
            <p class="calc-out"><span>About</span><b id="c-net">$1,290</b><span id="c-detail">a month if every slot is filled</span></p>
        </form>
    </section>
    <section class="section">
        <h2>What moderators check</h2>
        <div class="factors">
            <div><h3><?=gst_icon('badge-check',20)?>Your portfolio</h3><p>We look at the portfolio or social profile you link to and check the examples on your listings are in the same hand.</p></div>
            <div><h3><?=gst_icon('hand-heart',20)?>No generative AI</h3><p>Every listing confirms the artwork is made by you, without generative AI. Listings that break this are hidden.</p></div>
            <div><h3><?=gst_icon('layers',20)?>Clear tiers</h3><p>Each tier must say what’s included, how long it takes and how many revisions come with it.</p></div>
            <div><h3><?=gst_icon('shield-check',20)?>Fair reviews</h3><p>Only clients who completed a commission can review it, and we read every review before it’s published.</p></div>
        </div>
    </section>
</div>

<?php elseif(is_singular() && !is_404()):the_post();?>
<article class="wrap section prose">
    <h1><?php the_title()?></h1>
    <?php the_content()?>
</article>

<?php else:?>
<div class="wrap section page-head">
    <h1>That page isn’t here</h1>
    <p class="lede">It may have moved, or the listing may be paused. Browse open commissions instead.</p>
    <p><a class="btn blue" href="<?=esc_url(gsw_url('commissions'))?>">Browse commissions</a> <a class="btn line" href="<?=esc_url(gsw_url('artists'))?>">Find an artist</a></p>
</div>
<?php endif;
