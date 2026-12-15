<div class="plans" data-plans data-showing="month">
<?php $i=0; foreach(TL_PLANS as $key=>$p): $hot=$key==='clinic';?>
    <article class="plan spot reveal<?=$hot?' plan-hot':''?>" style="--i:<?=$i++?>">
        <?php if($hot):?><span class="plan-flag">Most clinics start here</span><?php endif?>
        <h3><?=esc_html($p['label'])?></h3>
        <p class="plan-blurb"><?=esc_html($p['blurb'])?></p>
        <p class="price" aria-live="polite">
            <span class="cur">$</span><span class="amt" data-month="<?=(int)$p['month']?>" data-year="<?=(int)round($p['month']*10/12)?>"><?=(int)$p['month']?></span>
            <span class="per">/ month<small class="per-year"> billed yearly at $<?=number_format($p['month']*10)?></small></span>
        </p>
        <ul><?php foreach($p['points'] as $pt):?><li><?=tt_icon('check',16)?><?=esc_html($pt)?></li><?php endforeach?></ul>
        <a class="btn <?=$hot?'btn-primary':'btn-outline'?> magnetic" href="<?=esc_url(tl_url('signup',['plan'=>$key]))?>"><span>Start free trial</span><?=tt_icon('arrow-right',17)?></a>
    </article>
<?php endforeach?>
</div>
<p class="plans-note reveal">Every trial runs on the Clinic plan for 14 days. Pick any plan when it ends. Prices in US dollars, excluding tax.</p>
