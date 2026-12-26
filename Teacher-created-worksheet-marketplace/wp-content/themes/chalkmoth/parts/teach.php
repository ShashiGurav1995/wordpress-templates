<?php defined('ABSPATH') || exit;
$uid=get_current_user_id();
$apply=$uid?cm_umeta($uid,'apply',[]):[];
$state=$apply['state']??'';
?>
<section class="board teach-hero">
    <div class="wrap board-grid">
        <div>
            <h1>Sell the worksheets you already use</h1>
            <p>Turn your tried-and-tested sheets into units that check answers online and print cleanly. Keep 80% of every sale, mark written answers in your studio, and take paid sessions at your own price.</p>
            <?php if(cm_is_teacher()):?><a class="btn btn-pencil" href="<?=esc_url(cm_url('studio'))?>">Open your studio</a>
            <?php elseif(!$uid):?><a class="btn btn-pencil" href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(cm_url('teach').'#apply'),cm_url('signup')))?>">Create an account to apply</a><?php else:?><a class="btn btn-pencil" href="#apply">Apply to teach</a><?php endif;?>
        </div>
        <div class="chalk-sheet" aria-hidden="true">
            <p class="hand">? What is 7 × 8?</p><p class="hand">* 54</p><p class="hand">+ 56</p><p class="hand">= …</p><p class="hand chalk-note">you write this, learners see a worksheet</p>
        </div>
    </div>
</section>
<section class="wrap block how" aria-labelledby="steps-h">
    <h2 id="steps-h" class="section-h">From your sheet to a published unit</h2>
    <ol class="steps">
        <li><span class="step-n">1</span><h3>Apply with a short profile</h3><p>Tell us what you teach and who you teach. A moderator replies within two working days.</p></li>
        <li><span class="step-n">2</span><h3>Build a unit in the studio</h3><p>Paste your instructions, then write questions in plain text: a question mark starts one, a plus marks the right choice.</p></li>
        <li><span class="step-n">3</span><h3>Send it for review</h3><p>A moderator checks the unit works and matches its description, then publishes it.</p></li>
        <li><span class="step-n">4</span><h3>Mark, teach and get paid</h3><p>Mark written answers, set the hours you take sessions, and see each sale and your 80% share.</p></li>
    </ol>
</section>
<section id="apply" class="wrap block apply" aria-labelledby="apply-h">
    <h2 id="apply-h" class="section-h">Apply to teach</h2>
    <?php if(cm_is_teacher()):?><p>You're an approved teacher. <a href="<?=esc_url(cm_url('studio'))?>">Go to your studio</a>.</p>
    <?php elseif(!$uid):?><p><a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(cm_url('teach').'#apply'),cm_url('signup')))?>">Create a free account</a> or <a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(cm_url('teach').'#apply'),cm_url('login')))?>">log in</a> to apply.</p>
    <?php elseif($state==='waiting'):?><p class="buy-state"><?=cmt_icon('clock',18)?>Your application was sent on <?=esc_html(wp_date('j F',(int)$apply['at']))?>. A moderator will reply by email.</p>
    <?php else:?>
        <?php if($state==='declined'):?><p class="notice-line"><?=cmt_icon('message-square',18)?>Your last application was declined<?=!empty($apply['note'])?': '.esc_html($apply['note']):''?>. You can update it and apply again.</p><?php endif;?>
        <form method="post" class="stack-form narrow">
            <?php cm_form('apply');cmt_error();?>
            <label>Headline<input name="cm_headline" maxlength="90" required value="<?=esc_attr(cm_umeta($uid,'headline',''))?>" placeholder="Grade 5 teacher, eight years, maths and science"></label>
            <label>Subjects you teach<input name="cm_subjects" maxlength="120" required value="<?=esc_attr(cm_umeta($uid,'subjects',''))?>" placeholder="Math, science"></label>
            <label>About you and your worksheets<textarea name="cm_bio" rows="6" minlength="60" maxlength="1500" required><?=esc_textarea(cm_umeta($uid,'bio',''))?></textarea></label>
            <button class="btn btn-pencil">Send application</button>
        </form>
    <?php endif;?>
</section>
