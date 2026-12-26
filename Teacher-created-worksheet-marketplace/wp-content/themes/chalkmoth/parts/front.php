<?php defined('ABSPATH') || exit;
$units=cm_units();
$teachers=cm_teachers();
$reviews=cm_reviews(['numberposts'=>3]);
$subjects=get_terms(['taxonomy'=>'cm_subject','hide_empty'=>true]);
$sheet_total=0;foreach($units as $u)$sheet_total+=count(cm_sheets($u->ID));
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1>Worksheets a real teacher already used in class.</h1>
            <p class="lead">Every unit on Chalkmoth was written by a classroom teacher and tried with real students. Work through it online and get answers checked as you hand in, or print it for your class.</p>
            <form class="hero-search" action="<?=esc_url(cm_url('worksheets'))?>" role="search">
                <label for="hero-find" class="sr">Search worksheets</label>
                <?=cmt_icon('search',20)?>
                <input id="hero-find" name="find" placeholder="Try fractions, phonics or lab sheets" autocomplete="off">
                <button class="btn btn-pencil">Find worksheets</button>
            </form>
            <ul class="hero-facts">
                <li><strong><?=$sheet_total?></strong> worksheets in <?=count($units)?> units</li>
                <li><strong><?=count(array_filter($teachers,fn($x)=>cm_rate($x->ID)&&cm_slots($x->ID)))?></strong> teachers taking sessions</li>
                <li><strong>80%</strong> of every sale goes to the teacher</li>
            </ul>
        </div>
        <div class="hero-sheet-wrap">
            <div class="hero-sheet" data-demo>
                <span class="holes"><i></i><i></i><i></i></span>
                <div class="sheet-name"><span>Name</span><span class="hand" data-write="You">You</span><span>Date</span><span class="hand"><?=esc_html(wp_date('M j'))?></span></div>
                <p class="sheet-kicker">Fractions on a number line, sheet 1</p>
                <p class="sheet-q"><span class="qnum">1.</span> Which fraction sits exactly halfway between 0 and 1?</p>
                <svg class="number-line" viewBox="0 0 320 54" aria-hidden="true"><line x1="14" y1="30" x2="306" y2="30"/><line x1="14" y1="20" x2="14" y2="40"/><line x1="160" y1="22" x2="160" y2="38" class="tick-mid"/><line x1="306" y1="20" x2="306" y2="40"/><text x="14" y="52">0</text><text x="306" y="52">1</text><circle cx="160" cy="30" r="7" class="dot"/></svg>
                <div class="demo-options" role="group" aria-label="Choose an answer">
                    <button type="button" data-ok="0">1/4</button>
                    <button type="button" data-ok="1">1/2</button>
                    <button type="button" data-ok="0">3/4</button>
                </div>
                <p class="demo-note" aria-live="polite">Tap an answer. This is how every interactive worksheet checks your work.</p>
                <svg class="red-tick" viewBox="0 0 80 60" aria-hidden="true"><path d="M8 32 L28 52 L72 6"/></svg>
                <span class="hand red-score" aria-hidden="true">1/1</span>
            </div>
            <div class="hero-under one"></div><div class="hero-under two"></div>
            <img class="hero-moth" src="<?=esc_url(cmt_asset('mark.svg'))?>" width="64" height="64" alt="">
        </div>
    </div>
</section>

<section class="shelf-tabs wrap" aria-labelledby="subjects-h">
    <h2 id="subjects-h" class="section-h">Pick a subject</h2>
    <ul class="dividers">
        <?php foreach($subjects as $t):?>
        <li style="--h:<?=CMT_HUES[$t->slug]??212?>"><a href="<?=esc_url(get_term_link($t))?>"><span class="tab-ear"></span><?=cmt_motif($t->slug)?><strong><?=esc_html($t->name)?></strong><span class="muted"><?=(int)$t->count?> <?=$t->count===1?'unit':'units'?></span></a></li>
        <?php endforeach;?>
    </ul>
</section>

<section class="wrap block" aria-labelledby="new-h">
    <div class="block-head"><h2 id="new-h" class="section-h">New on the shelf</h2><a class="text-link" href="<?=esc_url(cm_url('worksheets'))?>">See all worksheets</a></div>
    <div class="unit-grid"><?php foreach(array_slice($units,0,8) as $u)cmt_card($u);?></div>
</section>

<section class="wrap block how" aria-labelledby="how-h">
    <h2 id="how-h" class="section-h">How a unit works</h2>
    <ol class="steps">
        <li><span class="step-n">1</span><h3>Try the sample sheet</h3><p>Every paid unit has a free first worksheet. Free units are open from the start.</p></li>
        <li><span class="step-n">2</span><h3>Hand in online or print</h3><p>Choice and fill-in answers are checked the moment you hand in, with a hint when something is wrong.</p></li>
        <li><span class="step-n">3</span><h3>Get marked by the teacher</h3><p>Written answers go to the teacher who wrote the unit. Their note shows on your desk.</p></li>
        <li><span class="step-n">4</span><h3>Book a session if you're stuck</h3><p>Pick a 30-minute slot with the teacher and work through it together.</p></li>
    </ol>
</section>

<section class="board" aria-labelledby="teach-h">
    <div class="wrap board-grid">
        <div>
            <h2 id="teach-h">You already wrote the worksheets. Get paid for them.</h2>
            <p>Upload the sheets you use every week, add questions that mark themselves, and keep 80% of each sale. Mark written answers in your studio, set the hours you take sessions, and see who is working through your units.</p>
            <div class="board-actions"><a class="btn btn-pencil" href="<?=esc_url(cm_url('teach'))?>">Sell your worksheets</a><a class="btn btn-chalk" href="<?=esc_url(cm_url('compare'))?>">Compare your options</a></div>
        </div>
        <dl class="chalk-sums">
            <div><dt>A $6 unit, 40 sales a term</dt><dd>$192 to you</dd></div>
            <div><dt>Six 30-minute sessions at $25</dt><dd>$120 to you</dd></div>
            <div><dt>Listing a unit</dt><dd>Free</dd></div>
        </dl>
    </div>
</section>

<section class="wrap block" aria-labelledby="teachers-h">
    <div class="block-head"><h2 id="teachers-h" class="section-h">The teachers behind the sheets</h2><a class="text-link" href="<?=esc_url(cm_url('teachers'))?>">Book a session</a></div>
    <div class="teacher-row">
    <?php foreach(array_slice($teachers,0,4) as $t):[$avg,$n]=cm_teacher_rating($t->ID);?>
        <a class="teacher-chip" href="<?=esc_url(cm_teacher_url($t->ID))?>">
            <?=cmt_avatar($t->ID)?>
            <span><strong><?=esc_html($t->display_name)?></strong><span class="muted"><?=esc_html(cm_umeta($t->ID,'headline',''))?></span>
            <span class="chip-meta"><?php if($n):?><?=cmt_stars($avg,13)?> <?=number_format($avg,1)?><?php endif;?><?php if(cm_rate($t->ID)):?> <b><?=esc_html(cm_money(cm_rate($t->ID)))?></b> a session<?php endif;?></span></span>
        </a>
    <?php endforeach;?>
    </div>
</section>

<?php if($reviews):?>
<section class="wrap block" aria-labelledby="rev-h">
    <div class="block-head"><h2 id="rev-h" class="section-h">From people who finished a sheet</h2><a class="text-link" href="<?=esc_url(cm_url('reviews'))?>">Read all reviews</a></div>
    <div class="notes">
    <?php foreach($reviews as $r):?>
        <figure class="note">
            <?=cmt_stars((int)cm_meta($r->ID,'stars'))?>
            <blockquote><?=esc_html($r->post_content)?></blockquote>
            <figcaption><?=esc_html(cm_name($r->post_author))?>, <?=esc_html(cm_meta($r->ID,'role'))?>, on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></figcaption>
        </figure>
    <?php endforeach;?>
    </div>
</section>
<?php endif;?>

<section class="wrap block price-strip" aria-labelledby="price-h">
    <h2 id="price-h" class="section-h">Pay for one unit, or open them all</h2>
    <div class="price-pair">
        <div><h3>Single units</h3><p class="big">$4 to $8</p><p>Yours to keep, with progress and marking. Free sample sheet first.</p></div>
        <div class="pass"><h3>Classroom Pass</h3><p class="big"><?=esc_html(cm_money(CM_PASS_PRICE))?> <small>for 12 months</small></p><p>Every paid unit for a year. One payment, no auto-renewal.</p></div>
    </div>
    <a class="btn btn-ink" href="<?=esc_url(cm_url('pricing'))?>">See pricing</a>
</section>
