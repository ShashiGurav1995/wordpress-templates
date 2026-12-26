<?php defined('ABSPATH') || exit;
$units=cm_units();
$paid=array_filter($units,fn($u)=>cm_price($u->ID)>0);
$prices=array_map(fn($u)=>cm_price($u->ID),$paid);
$avg=$prices?(int)round(array_sum($prices)/count($prices)):600;
$free=count($units)-count($paid);
$pass=cm_has_pass();
?>
<section class="page-head wrap center-head">
    <h1>Buy the unit you need, or open every unit for a year</h1>
    <p class="lead">No subscription that renews behind your back. Every paid unit has a free sample sheet, and <?=$free?> <?=$free===1?'unit is':'units are'?> free from the start.</p>
</section>
<div class="wrap plans">
    <article class="plan">
        <h2>Free units</h2>
        <p class="plan-price">$0</p>
        <ul class="ticks"><li>Every free unit and every sample sheet</li><li>Answers checked as you hand in</li><li>Progress saved with a free account</li><li>Written answers marked by the teacher</li></ul>
        <a class="btn btn-ghost btn-block" href="<?=esc_url(add_query_arg('price','free',cm_url('worksheets')))?>">Browse free units</a>
    </article>
    <article class="plan">
        <h2>Single unit</h2>
        <p class="plan-price"><?=$prices?esc_html(cm_money(min($prices))).'–'.esc_html(cm_money(max($prices))):'From $4'?> <small>each</small></p>
        <ul class="ticks"><li>Yours to keep, no expiry</li><li>Print as many copies as your class needs</li><li>80% of the price goes to the teacher</li><li>Refund within 14 days if it isn't as described</li></ul>
        <a class="btn btn-ink btn-block" href="<?=esc_url(add_query_arg('price','paid',cm_url('worksheets')))?>">Browse paid units</a>
    </article>
    <article class="plan plan-pass">
        <span class="hand plan-flag">best for classes</span>
        <h2>Classroom Pass</h2>
        <p class="plan-price"><?=esc_html(cm_money(CM_PASS_PRICE))?> <small>for 12 months</small></p>
        <ul class="ticks"><li>Every paid unit, including new ones</li><li>One payment, does not renew by itself</li><li>Progress and marking for every unit</li><li>For one teacher, parent or learner</li></ul>
        <?php if($pass):?><p class="buy-state"><?=cmt_icon('circle-check',18)?>Your pass runs until <?=esc_html(wp_date('j F Y',cm_pass_until()))?>.</p>
        <?php endif;?>
        <a class="btn btn-pencil btn-block" href="<?=esc_url(add_query_arg('item','pass',cm_url('checkout')))?>"><?=$pass?'Add another 12 months':'Get the Classroom Pass'?></a>
    </article>
</div>

<section class="wrap block calc" aria-labelledby="calc-h" data-calc data-avg="<?=$avg?>" data-pass="<?=CM_PASS_PRICE?>">
    <h2 id="calc-h" class="section-h">Which is cheaper for you?</h2>
    <div class="calc-grid">
        <div>
            <label for="calc-n">Paid units you expect to use this year</label>
            <input id="calc-n" type="range" min="1" max="30" value="8">
            <p class="calc-n"><output for="calc-n">8</output> units at about <?=esc_html(cm_money($avg))?> each</p>
        </div>
        <div class="calc-bars" aria-live="polite">
            <div class="cbar"><span class="cbar-l">Single units</span><span class="cbar-track"><span class="cbar-fill" data-single></span></span><strong data-single-v></strong></div>
            <div class="cbar pass"><span class="cbar-l">Classroom Pass</span><span class="cbar-track"><span class="cbar-fill" data-pass-bar></span></span><strong><?=esc_html(cm_money(CM_PASS_PRICE))?></strong></div>
            <p class="calc-say hand" data-say></p>
        </div>
    </div>
</section>

<section class="wrap block" aria-labelledby="sess-h">
    <h2 id="sess-h" class="section-h">Session prices</h2>
    <p>Teachers set their own price for a <?=CM_SESSION_MINUTES?>-minute session. You pay when you book, and you can cancel for a full refund up to 24 hours before.</p>
    <table class="data-table"><thead><tr><th scope="col">Teacher</th><th scope="col">Teaches</th><th scope="col">30 minutes</th></tr></thead><tbody>
    <?php foreach(cm_teachers() as $t):if(!cm_rate($t->ID))continue;?><tr><th scope="row"><a href="<?=esc_url(cm_teacher_url($t->ID))?>"><?=esc_html($t->display_name)?></a></th><td><?=esc_html(cm_umeta($t->ID,'subjects',''))?></td><td><?=esc_html(cm_money(cm_rate($t->ID)))?></td></tr><?php endforeach;?>
    </tbody></table>
</section>

<section class="wrap block faq" aria-labelledby="faq-h">
    <h2 id="faq-h" class="section-h">Questions about paying</h2>
    <?php foreach(cmt_faq() as [$q,$a]):?><details><summary><?=esc_html($q)?></summary><p><?=esc_html($a)?></p></details><?php endforeach;?>
</section>
