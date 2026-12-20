<?php defined('ABSPATH') || exit;
$survey=cw_survey_by_token();
if(!$survey)status_header(404);
$org=$survey?(int)cw_meta($survey,'org'):0;
$kind=$survey?(string)cw_meta($survey,'kind'):'nps';
$closed=$survey?cw_survey_closed($survey):'';
$thanks=cw_query('thanks');
$brand=$org && cw_limit($org,'branding');
$color=$brand?(sanitize_hex_color((string)cw_oset($org,'color','#0F6E6A'))?:'#0F6E6A'):'#0F6E6A';
$pre=cw_old('score',cw_query('score'));
$faces=[1=>['frown','Very dissatisfied'],2=>['frown','Dissatisfied'],3=>['meh','Neutral'],4=>['smile','Satisfied'],5=>['smile','Very satisfied']];
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body class="survey-body" style="--brand:<?=esc_attr($color)?>">
<main class="survey" id="main">
    <?php if(!$survey):?>
        <div class="sv-card center"><span class="sv-ico"><?=cwt_icon('link',28)?></span><h1>This survey link isn't valid</h1><p>It may have been replaced with a new one. Thanks for wanting to share your thoughts.</p></div>
    <?php elseif($thanks!==''):?>
        <div class="sv-card center sv-thanks" data-thanks="<?=esc_attr($thanks)?>">
            <div class="burst" aria-hidden="true"><?php for($i=0;$i<14;$i++):?><i style="--i:<?=$i?>"></i><?php endfor?></div>
            <span class="sv-ico ok"><?=cwt_icon('check',30)?></span>
            <h1><?=$thanks==='detractor'?'Thank you for being honest':'Thank you!'?></h1>
            <p><?=esc_html((string)cw_meta($survey,'thanks'))?></p>
            <?php if($thanks==='detractor'):?><p class="muted">We read every low score the same day. If you left an email, expect to hear from a real person.</p><?php endif?>
            <p class="sv-org"><?=esc_html(cw_name($org))?></p>
        </div>
    <?php elseif($closed):?>
        <div class="sv-card center"><span class="sv-ico"><?=cwt_icon('clock',28)?></span><h1><?=esc_html(cw_name($org))?></h1><p><?=esc_html($closed)?></p></div>
    <?php else:?>
        <form method="post" class="sv-card" data-survey="<?=esc_attr($kind)?>">
            <?php cwt_nonce('survey_submit')?>
            <p class="sv-org"><?=esc_html(cw_name($org))?><?php if(cw_meta($survey,'location')):?> · <?=esc_html((string)cw_meta($survey,'location'))?><?php endif?></p>
            <h1 id="q"><?=esc_html((string)cw_meta($survey,'question'))?></h1>
            <?php cwt_error('survey_submit')?>
            <?php if($kind==='nps'):?>
                <div class="nps-scale" role="radiogroup" aria-labelledby="q">
                    <?php for($i=0;$i<=10;$i++):?><label class="n-<?=$i<=6?'d':($i<=8?'p':'r')?>"><input type="radio" name="score" value="<?=$i?>" <?=$pre!=='' && (int)$pre===$i?'checked':''?> required><span><?=$i?></span></label><?php endfor?>
                </div>
                <p class="scale-ends"><span>Not at all likely</span><span>Extremely likely</span></p>
            <?php else:?>
                <div class="csat-scale" role="radiogroup" aria-labelledby="q">
                    <?php foreach($faces as $i=>[$ico,$lab]):?><label class="c-<?=$i?>"><input type="radio" name="score" value="<?=$i?>" <?=$pre!=='' && (int)$pre===$i?'checked':''?> required><span><?=cwt_icon($ico,30)?><small><?=esc_html($lab)?></small></span></label><?php endforeach?>
                </div>
            <?php endif?>
            <div class="sv-more" data-more>
                <label><span data-follow data-default="<?=esc_attr((string)cw_meta($survey,'followup'))?>"><?=esc_html((string)cw_meta($survey,'followup'))?></span>
                    <textarea name="comment" rows="4" maxlength="3000" placeholder="Type as much or as little as you like"><?=esc_textarea(cw_old_text('comment'))?></textarea></label>
                <?php if(cw_meta($survey,'ask_email')):?>
                <div class="two">
                    <label>Name <span class="opt">Optional</span><input name="cust_name" autocomplete="name" value="<?=esc_attr(cw_old('cust_name'))?>"></label>
                    <label>Email, if you'd like a reply <span class="opt">Optional</span><input type="email" name="cust_email" autocomplete="email" value="<?=esc_attr(cw_old('cust_email'))?>"></label>
                </div>
                <?php endif?>
                <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                <button class="btn sv-btn big wide" type="submit">Send feedback<?=cwt_icon('send',18)?></button>
            </div>
            <p class="sv-privacy"><?=cwt_icon('lock',13)?>Only <?=esc_html(cw_name($org))?> sees your answer.</p>
        </form>
    <?php endif?>
    <?php if(!$brand):?><p class="powered"><a href="<?=esc_url(home_url('/'))?>"><?=cwt_mark(18)?>Feedback by Chimewell</a></p><?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
