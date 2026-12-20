<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Compare ways to keep operating procedures</h1>
        <p class="lead">Most operations teams keep their procedures in one of three places before they look for something like Sopwren. Here is how they compare. We describe categories, not named products, because every product in a category differs a little.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="table-scroll">
            <table class="ftable compare">
                <thead><tr><th scope="col">What you need</th><?php foreach(SWT_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===3?' class="us"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(SWT_COMPARE as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===3?' class="us"':''?>><?=swt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section tinted">
    <div class="wrap cols3">
        <article>
            <h2 class="h-card"><?=swt_icon('folder-tree',20)?>Binders and shared drives</h2>
            <p>Free and familiar. It works until there are three copies of the same procedure, the laminated one on the wall is two versions behind, and nobody can say who read the new one.</p>
            <p><b>Good fit if</b> you have a handful of procedures that rarely change.</p>
        </article>
        <article>
            <h2 class="h-card"><?=swt_icon('book-open',20)?>General-purpose wikis</h2>
            <p>Great for writing anything, and everyone sees the latest page. But a change goes live the moment it's saved, there's no sign-off, and pages quietly age because nothing reminds anyone to check them.</p>
            <p><b>Good fit if</b> your knowledge is mostly reference and nobody has to prove they read it.</p>
        </article>
        <article>
            <h2 class="h-card"><?=swt_icon('shield-check',20)?>Training platforms</h2>
            <p>Courses, quizzes and certificates. They track completion well, but they're built for courses rather than the 12-step checklist someone opens at 5 a.m., and updating one step means rebuilding a module.</p>
            <p><b>Good fit if</b> you run formal training programs with assessments.</p>
        </article>
    </div>
</section>
<section class="section">
    <div class="wrap narrow">
        <h2 class="h-sec">Moving to Sopwren</h2>
        <ol class="steps-list">
            <li><b>List what you have.</b> Every procedure, checklist and policy, wherever it lives today, with who owns it.</li>
            <li><b>Make one space per part of the business</b>, such as kitchen, front of house and safety, each with a lead who reviews changes.</li>
            <li><b>Rewrite the important ones as steps.</b> Start with anything that can hurt someone. The <a href="<?=esc_url(sw_url('guides/how-to-write-an-sop'))?>">SOP builder</a> helps.</li>
            <li><b>Set review dates by risk</b>: safety monthly or quarterly, the rest twice a year or yearly. See the <a href="<?=esc_url(sw_url('guides/sop-review-schedule'))?>">review schedule planner</a>.</li>
            <li><b>Make the critical ones required reading</b>, invite the team, and take the old binder off the wall.</li>
        </ol>
        <p class="actions"><a class="btn primary" href="<?=esc_url(sw_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(sw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
