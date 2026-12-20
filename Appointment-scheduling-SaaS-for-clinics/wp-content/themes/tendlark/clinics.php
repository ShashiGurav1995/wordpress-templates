<?php
$specs=tt_specialties();
$topic=tt_topic();
if($topic && ($s=$specs[$topic]??null)):
$services=TL_DEFAULT_SERVICES[$topic]??[];
$faq=[
    ['Can I change the sample services?','Yes. New '.strtolower($s['label']).' workspaces start with the services below, and you can rename, reprice, remove or add services at any time.'],
    ['How long does set-up take?','Most clinics are taking online bookings the same afternoon: add your team, check their hours, and share your booking link.'],
    ['Does it work for one practitioner?','Yes. The Starter plan is built for a solo practitioner, with a front-desk login for whoever answers the phone.'],
];
?>
<section class="page-hero spec-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b1"></i><i class="blob b3"></i></div>
    <div class="wrap spec-hero-grid">
        <div>
            <nav class="crumbs reveal" aria-label="Breadcrumb"><a href="<?=esc_url(home_url('/'))?>">Home</a><?=tt_icon('chevron-right',14)?><a href="<?=esc_url(tl_url('clinics'))?>">Clinics</a><?=tt_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($s['label'])?></span></nav>
            <h1 class="split"><?=esc_html($s['h1'])?></h1>
            <p class="lede reveal" style="--i:2"><?=esc_html($s['intro'])?></p>
            <div class="hero-cta reveal" style="--i:3"><?=tt_cta()?><a class="btn btn-ghost" href="<?=esc_url(tl_url('pricing'))?>"><span>See pricing</span></a></div>
        </div>
        <figure class="spec-photo reveal parallax" data-speed="-0.05"><img src="<?=esc_url(tt_asset($s['photo']))?>" width="1024" height="683" alt="<?=esc_attr($s['photo_alt'])?>"></figure>
    </div>
</section>
<section class="section pt0">
    <div class="wrap">
        <div class="pain-grid">
        <?php foreach($s['pains'] as $i=>[$t,$d]):?><article class="pain spot reveal" style="--i:<?=$i?>"><span class="pain-n">0<?=$i+1?></span><h2 class="h3"><?=esc_html($t)?></h2><p><?=esc_html($d)?></p></article><?php endforeach?>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap menu-grid">
        <div>
            <p class="eyebrow reveal">Ready on day one</p>
            <h2 class="split">A <?=esc_html(strtolower($s['label']))?> service menu, <em>pre-filled.</em></h2>
            <p class="reveal" style="--i:2">New workspaces start with these services. Change anything in a minute.</p>
            <h3 class="h4 reveal">Booking rules clinics like yours often use</h3>
            <ul class="ticks"><?php foreach($s['rules'] as $i=>$r):?><li class="reveal" style="--i:<?=$i?>"><?=tt_icon('circle-check',18)?><?=esc_html($r)?></li><?php endforeach?></ul>
        </div>
        <div class="svc-menu reveal">
            <?php foreach($services as $i=>[$t,$d,$p]):?>
            <div class="svc-line" style="--i:<?=$i?>;--c:<?=TL_COLORS[$i%count(TL_COLORS)]?>"><i></i><span><b><?=esc_html($t)?></b><small><?=esc_html(tl_duration_label($d))?></small></span><em><?=esc_html(tl_money($p))?></em></div>
            <?php endforeach?>
            <p class="muted small">Example prices. You set your own.</p>
        </div>
    </div>
</section>
<section class="section faq-sec">
    <div class="wrap narrow">
        <div class="section-head center"><h2 class="split">Questions from <em><?=esc_html(strtolower($s['label']))?> clinics.</em></h2></div>
        <?php tt_faq($faq)?>
        <h2 class="h3">Other clinic types</h2>
        <div class="link-cards"><?php foreach($specs as $slug=>$o): if($slug===$topic)continue;?><a class="link-card spot" href="<?=esc_url(tl_url('clinics/'.$slug))?>"><?=tt_icon($o['icon'],20)?><span><?=esc_html($o['label'])?></span><?=tt_icon('arrow-up-right',16)?></a><?php endforeach?></div>
    </div>
</section>
<?php else:?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b2"></i><i class="blob b3"></i></div>
    <div class="wrap narrow center">
        <p class="eyebrow reveal">Clinics</p>
        <h1 class="split">Scheduling software <em>by clinic type.</em></h1>
        <p class="lede reveal" style="--i:2">The calendar is the same. The services, rules and rhythm of the day aren't. Pick yours to see how Tendlark is set up for it.</p>
    </div>
</section>
<section class="section pt0">
    <div class="wrap spec-grid">
        <?php $i=0; foreach($specs as $slug=>$s):?>
        <a class="spec spot reveal" style="--i:<?=$i++?>" href="<?=esc_url(tl_url('clinics/'.$slug))?>">
            <span class="spec-ic"><?=tt_icon($s['icon'],22)?></span>
            <h2 class="h3"><?=esc_html($s['label'])?></h2>
            <p><?=esc_html($s['intro'])?></p>
            <span class="more">See how it works<?=tt_icon('arrow-right',16)?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php endif;
