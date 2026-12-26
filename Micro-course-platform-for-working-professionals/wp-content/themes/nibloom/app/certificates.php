<?php defined('ABSPATH') || exit;
$fin=array_values(array_filter(nb_enrollments($uid),fn($e)=>nb_meta($e,'finished') && nb_meta($e,'cert')));
usort($fin,fn($a,$b)=>strcmp((string)nb_meta($b,'finished'),(string)nb_meta($a,'finished')));
?>
<div class="page-head"><div><h1 class="h-app">Certificates</h1><p class="muted">Each one has a public link anyone can use to check it. Add them to LinkedIn or your CV.</p></div></div>
<?php if(!$fin):?>
<div class="empty big"><?=nbt_bloom(2,6,96,'#E8457A',false)?><h2 class="h-sub">Your first certificate is one course away</h2><p>Finish every lesson and pass the quizzes. Most courses take under an hour.</p><a class="btn bloom" href="<?=esc_url(nb_app_url())?>">Continue learning</a></div>
<?php else:?>
<div class="cert-grid">
    <?php foreach($fin as $e):$c=nb_get_course((int)nb_meta($e,'course'));$code=nb_meta($e,'cert');?>
    <article class="cert-card" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($c)))?>" data-reveal>
        <div class="cc-top"><?=nbt_mark(28)?><small>Certificate of completion</small><span class="cc-bloom"><?=nbt_bloom(6,6,44,nbt_topic_color(nb_topic($c)),false)?></span></div>
        <h2><?=esc_html(nb_name($c->ID))?></h2>
        <p class="muted small"><?=esc_html(nb_user_name($c->post_author))?> · <?=esc_html(nb_minutes_label(nb_course_minutes($c)))?> · finished <?=esc_html(nb_date_label(nb_meta($e,'finished')))?></p>
        <p class="cc-code"><?=nbt_icon('shield-check',15)?><?=esc_html($code)?></p>
        <div class="cc-actions">
            <a class="btn ink sm" href="<?=esc_url(nb_cert_url($code))?>">Open</a>
            <button class="btn ghost sm" type="button" data-copy="<?=esc_attr(nb_cert_url($code))?>"><?=nbt_icon('copy',15)?>Copy link</button>
        </div>
    </article>
    <?php endforeach?>
</div>
<?php endif?>
