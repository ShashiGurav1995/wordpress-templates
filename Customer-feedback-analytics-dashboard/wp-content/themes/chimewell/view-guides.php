<?php defined('ABSPATH') || exit;
$key=cwt_view()==='guide'?cwt_guide_key():'';
if(!$key): ?>
<section class="wrap page-pad">
    <header class="sec-head center page-head">
        <p class="eyebrow" data-reveal>Guides and free tools</p>
        <h1 class="h-page"><?=cwt_words('Measure feedback *the right way*, then act on it')?></h1>
        <p class="lead" data-reveal>Plain-language guides for small business owners, each with a calculator or writer that works right on the page. No sign-up.</p>
    </header>
    <div class="guide-cards">
        <?php $i=0; foreach(CW_GUIDES as $slug=>$g):?>
        <a class="guide-card" href="<?=esc_url(cw_url('guides/'.$slug))?>" data-reveal style="--d:<?=($i++)*80?>ms">
            <span class="f-ico"><?=cwt_icon($g['icon'],24)?></span>
            <span class="gc-tool"><?=esc_html($g['short'])?></span>
            <h2><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="gc-more"><?=(int)$g['minutes']?> min read<?=cwt_icon('arrow-right',16)?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=CW_GUIDES[$key];
$sources=[
    'nps-calculator'=>[['Reichheld, F. "The One Number You Need to Grow." Harvard Business Review, December 2003','https://hbr.org/2003/12/the-one-number-you-need-to-grow'],['Bain & Company: Measuring your Net Promoter Score','https://www.netpromotersystem.com/about/measuring-your-net-promoter-score/']],
    'csat-score'=>[['American Customer Satisfaction Index (ACSI): national satisfaction benchmarks by industry','https://www.theacsi.org/'],['Bain & Company: how NPS differs from satisfaction measures','https://www.netpromotersystem.com/about/measuring-your-net-promoter-score/']],
    'survey-sample-size'=>[['NIST/SEMATECH e-Handbook of Statistical Methods','https://www.itl.nist.gov/div898/handbook/'],['Cochran, W. G. Sampling Techniques, 3rd edition. Wiley, 1977','']],
    'reply-to-negative-feedback'=>[['FTC: The Consumer Reviews and Testimonials Rule, questions and answers','https://www.ftc.gov/business-guidance/resources/consumer-reviews-testimonials-rule-questions-answers'],['FTC: Final rule banning fake reviews and testimonials (August 2024)','https://www.ftc.gov/news-events/news/press-releases/2024/08/federal-trade-commission-announces-final-rule-banning-fake-reviews-testimonials'],['HHS: Dental practice pays $10,000 over patient information in review replies (2019)','https://www.hhs.gov/hipaa/for-professionals/compliance-enforcement/agreements/elite/index.html']],
];
?>
<article class="wrap page-pad guide">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(cw_url('guides'))?>">Guides</a><?=cwt_icon('chevron-right',14)?><span><?=esc_html($g['short'])?></span></nav>
    <header class="guide-head">
        <p class="eyebrow" data-reveal><?=cwt_icon($g['icon'],16)?><?=esc_html($g['short'])?> · <?=(int)$g['minutes']?> min read</p>
        <h1 class="h-page" data-reveal><?=esc_html($g['title'])?></h1>
        <p class="lead" data-reveal><?=esc_html($g['desc'])?></p>
    </header>
    <div class="guide-grid">
    <div class="prose">
<?php if($key==='nps-calculator'): ?>
        <h2>The question</h2>
        <p>Net Promoter Score comes from one question, first published by Fred Reichheld in 2003: <em>"How likely is it that you would recommend [business] to a friend or colleague?"</em> Customers answer on a scale from 0 (not at all likely) to 10 (extremely likely).</p>
        <h2>The formula</h2>
        <ul>
            <li><b>Promoters</b> answer 9 or 10. They come back and bring friends.</li>
            <li><b>Passives</b> answer 7 or 8. Satisfied, but easy to lose to a competitor.</li>
            <li><b>Detractors</b> answer 0 to 6. Unhappy enough to tell others.</li>
        </ul>
        <p class="formula">NPS = % promoters − % detractors</p>
        <p>The score runs from −100 (everyone is a detractor) to +100 (everyone is a promoter). Passives count in the total but not in either percentage.</p>
        <p><b>Example.</b> A bakery gets 200 answers: 120 promoters, 50 passives and 30 detractors. That's 60% promoters and 15% detractors, so NPS = 60 − 15 = <b>45</b>.</p>
        <h2>Mistakes that make the number lie</h2>
        <ul>
            <li><b>Averaging the scores.</b> An average of 7.9 tells you nothing about how many people are about to leave. Always count the three groups.</li>
            <li><b>Reading small samples.</b> With 30 answers, two unhappy customers move the score by about 7 points. Look at the trend over weeks, and see the <a href="<?=esc_url(cw_url('guides/survey-sample-size'))?>">sample size guide</a>.</li>
            <li><b>Comparing different moments.</b> A survey sent right after a visit scores differently from one sent a month later. Compare like with like.</li>
            <li><b>Ignoring the comment.</b> The score tells you how many; the follow-up "What's the main reason for your score?" tells you why.</li>
        </ul>
        <h2>What actually moves NPS</h2>
        <p>Detractors move it most. A detractor who becomes a promoter moves the score twice as much as a passive who does, because it lowers the detractor share as well as raising the promoter share. Reply to every detractor within a day, fix the topic they mention most, and the number follows.</p>
        <p class="small">Net Promoter, NPS and Net Promoter Score are trademarks of Bain &amp; Company, Inc., NICE Systems, Inc. and Fred Reichheld.</p>
<?php elseif($key==='csat-score'): ?>
        <h2>What CSAT measures</h2>
        <p>Customer satisfaction (CSAT) asks how a specific moment went: a visit, an order, a repair, a support chat. Where NPS measures loyalty to the business as a whole, CSAT is best right after an interaction, while the customer still remembers it.</p>
        <h2>The question and the scale</h2>
        <p><em>"How satisfied were you with [your visit today]?"</em></p>
        <p>1 Very dissatisfied · 2 Dissatisfied · 3 Neutral · 4 Satisfied · 5 Very satisfied</p>
        <h2>The formula</h2>
        <p class="formula">CSAT = (number of 4s and 5s ÷ all answers) × 100</p>
        <p><b>Example.</b> A clinic gets 80 answers after appointments: 42 fives, 22 fours, 9 threes, 4 twos and 3 ones. That's 64 satisfied out of 80, so CSAT = <b>80%</b>. The average score is 4.2.</p>
        <p>Report the percentage, not just the average. "80% of patients were satisfied" is clear to everyone; "4.2 out of 5" hides how many people had a bad time.</p>
        <h2>Getting honest answers</h2>
        <ul>
            <li><b>Send it within an hour or two.</b> Same day beats next week.</li>
            <li><b>One question, one comment box.</b> Each extra question loses respondents.</li>
            <li><b>Ask everyone, not just the happy ones.</b> Choosing who gets the survey makes the score meaningless.</li>
            <li><b>Change the follow-up by score.</b> Ask a 5 "What did we get right?" and a 2 "What went wrong?" Chimewell's survey page does this for you.</li>
        </ul>
        <h2>How does my score compare?</h2>
        <p>National studies such as the American Customer Satisfaction Index publish satisfaction by industry, but they use their own 0 to 100 method, so don't compare those numbers directly with a 1 to 5 CSAT. The comparison that matters most is your own score this month against last month, and one location against another.</p>
<?php elseif($key==='survey-sample-size'): ?>
        <h2>Why the number of responses matters</h2>
        <p>If 60 out of 100 customers are satisfied, the true share among all your customers is probably close to 60%, but not exactly. The <b>margin of error</b> says how close: "60%, give or take 10 points" means the real figure is very likely between 50% and 70%.</p>
        <h2>The formula</h2>
        <p>For a satisfaction share (like CSAT), the standard sample size at a confidence level <i>z</i> and margin <i>e</i> is:</p>
        <p class="formula">n₀ = z² × p × (1 − p) ÷ e²</p>
        <p>Use p = 0.5 if you don't know the share yet; it gives the largest, safest number. z is 1.645 for 90% confidence, 1.96 for 95% and 2.576 for 99%. Small businesses don't have endless customers, so correct for your customer count N:</p>
        <p class="formula">n = n₀ ÷ (1 + (n₀ − 1) ÷ N)</p>
        <p><b>Example.</b> A salon with 500 regular clients wants ±5 points at 95% confidence. n₀ = 1.96² × 0.25 ÷ 0.05² ≈ 384. Corrected: 384 ÷ (1 + 383 ÷ 500) ≈ <b>218 responses</b>. With 2,000 clients, it's about 323.</p>
        <h2>NPS needs more responses</h2>
        <p>NPS subtracts two percentages, so it swings more than a single share. For a typical mix of 50% promoters and 20% detractors, the margin is about <b>±15 points with 100 responses</b> and about <b>±8 with 400</b>. A 5-point move in a month of 80 responses is usually noise; a 15-point move over several weeks is real.</p>
        <h2>Practical rules</h2>
        <ul>
            <li>Don't report a score from fewer than 30 responses. Show the comments instead.</li>
            <li>Compare periods long enough to have 100 or more responses each.</li>
            <li>Ask everyone the same way. A big sample from only your happiest customers is still wrong.</li>
        </ul>
<?php else: ?>
        <h2>Why the reply matters more than the complaint</h2>
        <p>A customer who complains is giving you a second chance. A quick, human reply often turns a detractor into a regular, and on public review sites every future customer reads how you answered.</p>
        <h2>The five-part reply</h2>
        <ol>
            <li><b>Thank them by name.</b> "Thank you for telling us, Dev." They didn't have to.</li>
            <li><b>Apologise for the specific thing.</b> "I'm sorry your mobile order sat on the counter for 20 minutes." Not "for any inconvenience."</li>
            <li><b>Say what you're changing.</b> "We've added a second person on the bar from 7 to 9." This is what makes it believable.</li>
            <li><b>Make it right.</b> A refund, a redo or a drink on you, offered with no strings attached.</li>
            <li><b>Sign with your real name</b> and a way to reach you directly.</li>
        </ol>
        <h2>Do and don't</h2>
        <ul>
            <li><b>Reply within one business day.</b> Chimewell's low-score alert tells you the moment one arrives.</li>
            <li><b>Don't argue in public.</b> Even if they're wrong, take the details offline: "I'd like to hear more; my email is below."</li>
            <li><b>Never trade a gift for a better review.</b> Since October 2024 the FTC's rule on consumer reviews bans offering anything in return for a review that says something positive (or negative). Making it right is fine; asking them to change their rating in return is not.</li>
            <li><b>Clinics and dentists: never confirm someone is a patient in a public reply.</b> US regulators have fined practices for revealing patient details while answering online reviews. Say "We'd like to talk; please call our office manager" and nothing about the visit.</li>
        </ul>
        <h2>Examples</h2>
        <p><b>Café, slow service:</b> "Hi Ava, thank you for telling us, and I'm sorry you waited 15 minutes for a drip coffee at Division. That's too long. We've moved a second barista onto weekday mornings. Your next coffee is on us; just show this email. Maya, owner."</p>
        <p><b>Home services, late technician:</b> "Hi Mr. Patel, I'm sorry our technician arrived two hours late without a call. We now text an arrival window the morning of every visit. I've taken the call-out fee off your invoice. Ben Carter, owner, 555-0142."</p>
<?php endif ?>
        <h2 class="src-h">Sources</h2>
        <ul class="sources">
            <?php foreach($sources[$key] as [$label,$url]):?><li><?=$url?'<a href="'.esc_url($url).'" rel="noopener" target="_blank">'.esc_html($label).cwt_icon('external-link',13).'</a>':esc_html($label)?></li><?php endforeach?>
        </ul>
        <p class="small">This guide is general information, not legal advice.</p>
    </div>
    <aside class="tool" data-reveal>
<?php if($key==='nps-calculator'): ?>
        <div class="tool-card" data-tool="nps">
            <h2><?=cwt_icon('gauge',20)?>NPS calculator</h2>
            <div class="tool-tabs" role="tablist"><button type="button" role="tab" aria-selected="true" data-tab="counts">Type counts</button><button type="button" role="tab" aria-selected="false" data-tab="paste">Paste scores</button></div>
            <div data-pane="counts">
                <label>Promoters (9–10)<input type="number" min="0" value="120" data-n="p"></label>
                <label>Passives (7–8)<input type="number" min="0" value="50" data-n="a"></label>
                <label>Detractors (0–6)<input type="number" min="0" value="30" data-n="d"></label>
            </div>
            <div data-pane="paste" hidden>
                <label>Scores from 0 to 10, separated by commas, spaces or new lines<textarea rows="5" data-scores placeholder="10, 9, 7, 3, 10, 8 ..."></textarea></label>
            </div>
            <div class="tool-out" aria-live="polite">
                <svg class="gauge big" viewBox="0 0 120 70" aria-hidden="true"><path class="g-track" d="M10 62a50 50 0 0 1 100 0" pathLength="100"/><path class="g-fill" d="M10 62a50 50 0 0 1 100 0" pathLength="100" data-gauge-fill/><g class="g-needle" data-gauge-needle><line x1="60" y1="62" x2="60" y2="22"/><circle cx="60" cy="62" r="5"/></g></svg>
                <p class="big-num"><b data-out="nps">45</b><span>NPS</span></p>
                <div class="seg-bar"><i class="sp" data-w="p"></i><i class="sa" data-w="a"></i><i class="sd" data-w="d"></i></div>
                <p class="small" data-out="explain"></p>
            </div>
        </div>
<?php elseif($key==='csat-score'): ?>
        <div class="tool-card" data-tool="csat">
            <h2><?=cwt_icon('smile',20)?>CSAT calculator</h2>
            <?php foreach([5=>42,4=>22,3=>9,2=>4,1=>3] as $s=>$v):?>
                <label class="csat-row"><span><?=$s?> <?=esc_html(['','Very dissatisfied','Dissatisfied','Neutral','Satisfied','Very satisfied'][$s])?></span><input type="number" min="0" value="<?=$v?>" data-c="<?=$s?>"><i data-bar="<?=$s?>"></i></label>
            <?php endforeach?>
            <div class="tool-out" aria-live="polite">
                <p class="big-num"><b data-out="csat">80</b><span>% satisfied</span></p>
                <p class="small" data-out="explain"></p>
            </div>
        </div>
<?php elseif($key==='survey-sample-size'): ?>
        <div class="tool-card" data-tool="sample">
            <h2><?=cwt_icon('target',20)?>Sample size calculator</h2>
            <label>Customers you could ask<input type="number" min="1" value="500" data-s="pop"></label>
            <label>Margin of error, ± points<select data-s="moe"><?php foreach([3,5,7,10] as $m):?><option <?=$m===5?'selected':''?>><?=$m?></option><?php endforeach?></select></label>
            <label>Confidence<select data-s="conf"><option value="1.645">90%</option><option value="1.96" selected>95%</option><option value="2.576">99%</option></select></label>
            <div class="tool-out" aria-live="polite">
                <p class="big-num"><b data-out="n">218</b><span>responses needed</span></p>
                <p class="small" data-out="explain"></p>
            </div>
            <hr>
            <label>Already have this many responses?<input type="number" min="1" value="100" data-s="have"></label>
            <p class="small" data-out="have"></p>
        </div>
<?php else: ?>
        <div class="tool-card" data-tool="reply">
            <h2><?=cwt_icon('reply',20)?>Reply writer</h2>
            <label>Customer's first name<input value="Dev" data-r="name"></label>
            <label>What went wrong<input value="your mobile order sat on the counter for 20 minutes" data-r="what"></label>
            <label>What you're changing<input value="We've added a second person on the bar from 7 to 9" data-r="fix"></label>
            <label>How you'll make it right<select data-r="offer"><option value="Your next drink is on us; just show this email.">A free next visit</option><option value="I've refunded your order in full.">A refund</option><option value="We'd love to redo it for you, at no charge.">A redo</option><option value="">Nothing extra</option></select></label>
            <label>Your name and role<input value="Maya, owner" data-r="sign"></label>
            <div class="tool-out reply-out"><p data-out="reply"></p><button class="btn ghost" type="button" data-copy-reply><?=cwt_icon('copy',16)?>Copy reply</button></div>
        </div>
<?php endif ?>
        <div class="tool-cta"><p>Chimewell does this math on every response, by location and over time.</p><a class="btn primary wide" href="<?=esc_url(cw_url('signup'))?>">Start free</a></div>
    </aside>
    </div>
    <nav class="more-guides" aria-label="More guides">
        <h2>More guides</h2>
        <div class="guide-cards small-cards">
        <?php foreach(CW_GUIDES as $slug=>$o): if($slug===$key)continue;?>
            <a class="guide-card" href="<?=esc_url(cw_url('guides/'.$slug))?>"><span class="f-ico"><?=cwt_icon($o['icon'],20)?></span><h3><?=esc_html($o['title'])?></h3></a>
        <?php endforeach?>
        </div>
    </nav>
</article>
