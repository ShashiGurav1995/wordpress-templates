<?php defined('ABSPATH') || exit;
global $cm_item;
$item=$cm_item;
?>
<div class="wrap account">
    <div class="account-sheet receipt">
        <span class="holes"><i></i><i></i></span>
        <h1>Checkout</h1>
        <?php if(!$item):?>
            <p>There is nothing to pay for here. The item may have been removed, or the link is incomplete.</p>
            <a class="btn btn-ink" href="<?=esc_url(cm_url('worksheets'))?>">Browse worksheets</a>
        <?php elseif(!empty($item['expired'])):?>
            <p>The <?=CM_HOLD_MINUTES?>-minute hold on this session ran out, so the time was released.</p>
            <a class="btn btn-pencil" href="<?=esc_url(cm_teacher_url($item['teacher']).'#book')?>">Pick a time again</a>
        <?php elseif(!empty($item['done'])):?>
            <p class="buy-state"><?=cmt_icon('circle-check',18)?>Paid. <?=esc_html($item['label'])?> is on your desk.</p>
            <a class="btn btn-pencil" href="<?=esc_url($item['kind']==='unit'?get_permalink($item['id']):cm_url('desk'))?>"><?=$item['kind']==='unit'?'Open the unit':'Go to my desk'?></a>
        <?php else:?>
            <dl class="receipt-lines">
                <div><dt><?=esc_html($item['label'])?></dt><dd><?=esc_html(cm_money($item['amount']))?></dd></div>
                <?php if($item['teacher']):?><div class="muted"><dt><?=esc_html(cm_name($item['teacher']))?> receives</dt><dd><?=esc_html(cm_money((int)round($item['amount']*CM_SHARE)))?></dd></div><?php endif;?>
                <div class="total"><dt>Total, in US dollars</dt><dd><?=esc_html(cm_money($item['amount']))?></dd></div>
            </dl>
            <?php if($item['kind']==='session'):?><p class="muted small">Held for you until <?=esc_html(cm_when((int)cm_meta($item['id'],'held_at')+CM_HOLD_MINUTES*MINUTE_IN_SECONDS,'g:i a'))?>.</p><?php endif;?>
            <form method="post">
                <?php wp_nonce_field('cm_checkout','_cm_nonce');cmt_error();?>
                <?php if(cm_demo()):?>
                    <p class="notice-line"><?=cmt_icon('shield-check',18)?>Payments are simulated on this local preview. No card is charged.</p>
                    <button class="btn btn-pencil btn-block">Complete simulated payment</button>
                <?php elseif(cm_stripe_key()):?>
                    <button class="btn btn-pencil btn-block">Pay <?=esc_html(cm_money($item['amount']))?> with card</button>
                    <p class="muted small">You'll pay on Stripe's secure page and come back here.</p>
                <?php else:?><p class="notice-line">Payments are not set up on this site yet.</p><?php endif;?>
            </form>
        <?php endif;?>
    </div>
</div>
