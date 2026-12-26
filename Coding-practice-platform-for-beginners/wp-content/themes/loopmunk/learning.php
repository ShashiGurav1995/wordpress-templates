<?php defined('ABSPATH') || exit;
if(in_array($slug,['courses','practice'])):
    $practice=$slug==='practice';?>
    <section class="wrap section catalog">
        <div class="intro"><h1><?=$practice?'Practice challenges':'Explore courses'?></h1>
        <p><?=$practice?'Pick a quick coding task or test your knowledge with a quiz.':'Choose a subject and start with the basics. No experience needed.'?></p></div>
        <div class="filters">
            <label><?=lm_icon('search',19)?><input id="find" type="search" aria-label="Search" placeholder="<?=$practice?'Search challenges':'Search courses'?>"></label>
            <select id="topic" aria-label="Subject"><option value="">All subjects</option><?php foreach(array_unique(array_map(fn($c)=>lm_field($c->ID,'topic'),$all)) as $topic)if($topic!=='')echo '<option>'.esc_html($topic).'</option>';?></select>
            <select id="access" aria-label="Access"><option value="">All plans</option><option>Free</option><option>Plus</option></select>
        </div>
        <?php if(!$practice):?>
            <div class="cards"><?php foreach($all as $c)lm_card($c);?></div>
        <?php else:?>
            <div class="grid2 practice">
            <?php foreach($all as $c):?>
                <article class="panel" data-topic="<?=esc_attr(lm_field($c->ID,'topic'))?>" data-access="<?=lm_field($c->ID,'plus')?'Plus':'Free'?>">
                    <h3><a href="<?=esc_url(get_permalink($c))?>"><?=esc_html($c->post_title)?></a><?php if(lm_field($c->ID,'plus')):?><span class="plus">Plus</span><?php endif;?></h3>
                    <?php lm_rows($c);?>
                </article>
            <?php endforeach;?></div>
        <?php endif;?>
        <div class="panel" id="no-results" <?=count($all)?'hidden':''?>>No matches. <button id="reset" class="link">Clear filters</button></div>
    </section>
<?php else:
    $view=is_singular('lm_lesson');
    $cid=$view?(int)get_post_field('post_parent',$id):$id;
    if(!lm_valid_course($cid)){echo '<div class="wrap section">Course unavailable.</div>';return;}
    $course=get_post($cid);
    $units=lm_lessons($cid);
    [$count,$done,$minutes,$first]=lm_stats($cid);
    $has=lm_access($cid);
    if(!$view||!$has):?>
    <section class="wrap section">
        <a class="link back" href="<?=lm_url('courses')?>"><?=lm_icon('arrow-left',18)?> All courses</a>
        <div class="split">
            <div>
                <div class="intro"><h1><?=esc_html($course->post_title)?></h1><p><?=esc_html(lm_field($cid,'intro'))?></p></div>
                <div class="stats"><span><?=lm_icon('chart-no-axes-column',18)?> Beginner</span><span><?=lm_icon('book-open',17)?> <?=$count?> lessons</span><span><?=lm_icon('clock',17)?> <?=$minutes?> min</span></div>
                <h2 class="unit-title">Course content</h2>
                <?php lm_rows($course);?>
            </div>
            <aside class="card course-summary">
                <?php lm_art($cid);?>
                <div class="card-body">
                    <h3><?=$has?($done?'Your progress':'Ready to start?'):'Unlock with Plus'?></h3>
                    <?php if($has&&$count):lm_bar($count,$done);?>
                    <a class="btn" href="<?=esc_url(get_permalink($first))?>"><?=$done?($done===$count?'Review course':'Continue learning'):'Start course'?> <?=lm_icon('arrow-right')?></a>
                    <?php elseif(!$has):?><p>Get every lesson and quiz in this course with a one-time Plus purchase.</p><a class="btn" href="<?=lm_url('pricing')?>">See pricing <?=lm_icon('arrow-right')?></a>
                    <?php else:?><p>Lessons are coming soon.</p><?php endif;?>
                </div>
            </aside>
        </div>
    </section>
    <?php else:
        $idx=array_search($id,wp_list_pluck($units,'ID'),true);
        $options=array_filter(array_map('trim',explode("\n",lm_field($id,'options'))),'strlen');
        $after=$done+(in_array($id,lm_records(),true)?0:1);
        $pc=round($after*100/max(1,$count));
        $next=$units[$idx+1]??null;
        $code=lm_field($id,'code');
        $inline=!$options&&str_contains($code,'___');
        ?>
    <section class="soft"><div class="wrap lesson section">
        <a class="link back" href="<?=esc_url(get_permalink($cid))?>"><?=lm_icon('arrow-left',18)?> <?=esc_html($course->post_title)?></a>
        <div class="split">
            <article class="panel exercise">
                <div class="level"><?=$options?'Quiz':'Lesson'?> <?=$idx+1?> of <?=$count?> &nbsp;·&nbsp; <?=absint(lm_field($id,'minutes'))?> min</div>
                <h1><?=esc_html(get_the_title($id))?></h1>
                <p><?=nl2br(esc_html(lm_field($id,'intro')))?></p>
                <form id="answer" data-id="<?=$id?>" data-percent="<?=$pc?>" data-progress="<?=$after?> of <?=$count?> complete · <?=$pc?>%">
                    <h3 id="task"><?=esc_html(lm_field($id,'task'))?></h3>
                    <?php if($code!==''):?><div class="editor"><div class="editor-head"><?=lm_icon('code-xml',17)?> <?=esc_html($course->post_title)?></div>
                    <pre><code><?php if($inline):
                        [$before,$rest]=explode('___',$code,2);
                        echo esc_html($before);?><input name="answer" aria-label="Missing code" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="100" required placeholder="___"><?php echo esc_html($rest);
                    else:echo esc_html($code);endif;?></code></pre></div><?php endif;?>
                    <?php if($options):?><div role="radiogroup" aria-labelledby="task" class="choices">
                    <?php foreach($options as $choice):?><label><input type="radio" name="answer" required value="<?=esc_attr($choice)?>"><?=esc_html($choice)?></label><?php endforeach;?></div>
                    <?php elseif(!$inline):?><input name="answer" aria-label="Answer" required autocomplete="off"><?php endif;?>
                    <div id="feedback" role="status" hidden><strong></strong><p></p></div>
                    <button class="btn" id="check"><?=lm_icon('check')?> Check answer</button>
                    <a class="btn" id="next" hidden href="<?=esc_url($next?get_permalink($next):($member?lm_url('progress'):lm_url('signup')))?>"><?=$next?'Next lesson':($member?'View progress':'Save your progress')?> <?=lm_icon('arrow-right')?></a>
                </form>
            </article>
            <aside class="panel outline"><h3>Course progress</h3><?php lm_bar($count,$done);lm_rows($course,$id);?>
            <?php if(!$member):?><p><a class="link" href="<?=lm_url('signup')?>">Sign up free</a> to keep your progress.</p><?php endif;?></aside>
        </div>
    </div></section>
    <?php endif;
endif;?>
