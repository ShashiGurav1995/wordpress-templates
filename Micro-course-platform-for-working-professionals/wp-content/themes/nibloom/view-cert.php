<?php defined('ABSPATH') || exit;
/* A certificate's public page: anyone with the link can check it. Not indexed. */
$e=nb_cert_enrollment(get_query_var('nb_cert'));
if(!$e)status_header(404);
$course=$e?nb_get_course((int)nb_meta($e,'course')):null;
$uid=$e?(int)nb_meta($e,'user'):0;
$mine=$uid && $uid===get_current_user_id();
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-cert')?>>
<main class="cert-page">
    <?php if(!$e || !$course):?>
        <div class="cert-missing"><?=nbt_mark(56)?><h1 class="h-page">We couldn't find that certificate</h1><p>Check the link. Certificate codes are 12 letters and numbers.</p><a class="btn ink" href="<?=esc_url(home_url('/'))?>">Go to Nibloom</a></div>
    <?php else:
        $finished=(string)nb_meta($e,'finished');
        $code=(string)nb_meta($e,'cert');
        $li=add_query_arg(['startTask'=>'CERTIFICATION_NAME','name'=>nb_name($course->ID),'organizationName'=>'Nibloom','issueYear'=>nb_date_label($finished,'Y'),'issueMonth'=>nb_date_label($finished,'n'),'certUrl'=>nb_cert_url($code),'certId'=>$code],'https://www.linkedin.com/profile/add');?>
    <div class="cert-tools">
        <a class="brand" href="<?=esc_url(home_url('/'))?>"><?=nbt_mark(30)?><span>Nibloom</span></a>
        <span class="verified"><?=nbt_icon('shield-check',18)?>Verified certificate</span>
        <?php if($mine):?><a class="btn ghost sm" href="<?=esc_url(nb_app_url('certificates'))?>">My certificates</a><?php endif?>
    </div>
    <article class="certificate" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($course)))?>">
        <div class="cert-border" aria-hidden="true"></div>
        <div class="cert-corner" aria-hidden="true"><?=nbt_bloom(6,6,120,nbt_topic_color(nb_topic($course)),false)?></div>
        <header><?=nbt_mark(44)?><span>Nibloom</span></header>
        <p class="c-label">Certificate of completion</p>
        <p class="c-this">This certifies that</p>
        <h1 class="c-name"><?=esc_html(nb_user_name($uid))?></h1>
        <p class="c-this">completed the micro-course</p>
        <h2 class="c-course"><?=esc_html(nb_name($course->ID))?></h2>
        <p class="c-meta"><?=count(nb_lessons($course))?> lessons · <?=esc_html(nb_minutes_label(nb_course_minutes($course)))?> · <?=esc_html(NB_LEVELS[nb_level($course)])?> · <?=esc_html(NB_TOPICS[nb_topic($course)][0])?></p>
        <?php if($o=nb_outcomes($course)):?><ul class="c-out"><?php foreach(array_slice($o,0,4) as $x):?><li><?=nbt_icon('check',15)?><?=esc_html($x)?></li><?php endforeach?></ul><?php endif?>
        <footer>
            <div><b><?=esc_html(nb_user_name($course->post_author))?></b><small>Instructor</small></div>
            <div><b><?=esc_html(nb_date_label($finished,'F j, Y'))?></b><small>Completed</small></div>
            <div><b><?=esc_html($code)?></b><small>Certificate ID</small></div>
        </footer>
        <span class="c-stamp" aria-hidden="true">Verified</span>
    </article>
    <div class="cert-actions">
        <p>Anyone with this link can check this certificate: <code><?=esc_html(nb_cert_url($code))?></code></p>
        <p class="actions">
            <button class="btn ink" type="button" data-copy="<?=esc_attr(nb_cert_url($code))?>"><?=nbt_icon('copy',17)?>Copy link</button>
            <a class="btn ghost" href="<?=esc_url($li)?>" rel="noopener" target="_blank"><?=nbt_icon('external-link',17)?>Add to LinkedIn</a>
            <button class="btn ghost" type="button" onclick="window.print()"><?=nbt_icon('download',17)?>Print or save as PDF</button>
        </p>
        <p class="muted small"><a href="<?=esc_url(nb_course_url($course))?>">About this course</a></p>
    </div>
    <?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
