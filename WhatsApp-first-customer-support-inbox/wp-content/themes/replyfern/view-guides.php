<?php defined('ABSPATH') || exit;
$key=rft_view()==='guide'?rft_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">WhatsApp customer support guides</h1>
        <p class="lead">Practical guides for small teams answering customers on WhatsApp, each with a free tool you can use without an account.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap guide-grid">
        <?php foreach(RF_GUIDES as $slug=>$g):?>
        <a class="guide-card" href="<?=esc_url(rf_url('guides/'.$slug))?>">
            <span class="gc-ico"><?=rft_icon($g['icon'],24)?></span>
            <h2 class="h-card"><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="gc-tool"><?=rft_icon('wrench',15)?>Free tool: <?=esc_html($g['tool'])?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=RF_GUIDES[$key];
?>
<article class="guide">
    <header class="page-hero guide-hero">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(rf_url('guides'))?>">Guides</a><?=rft_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page"><?=esc_html($g['title'])?></h1>
            <p class="lead"><?=esc_html($g['desc'])?></p>
            <p class="small-print">Updated <?=esc_html(get_the_modified_date('F Y'))?>. WhatsApp's rules change from time to time; check Meta's current WhatsApp Business documentation before relying on a detail.</p>
        </div>
    </header>
<?php if($key==='whatsapp-24-hour-window'):?>
    <div class="wrap narrow prose">
        <h2>The rule in one sentence</h2>
        <p>When a customer messages your business on WhatsApp, a 24-hour customer service window opens. Inside it you can send any reply: free text, photos, a price list. Once 24 hours pass since <em>their</em> last message, you can only send a message template that WhatsApp has approved, until they write again and the window reopens.</p>
        <p>The window is measured from the customer's last message, not yours. Replying doesn't extend it. Every new message from the customer starts a fresh 24 hours.</p>
    </div>
    <section class="wrap tool" id="tool">
        <div class="tool-card window-calc" data-wcalc>
            <h2 class="h-card"><?=rft_icon('timer',20)?>Reply window calculator</h2>
            <div class="two">
                <label>The customer's last message<input type="datetime-local" data-wc-at></label>
                <label>Your first-response target<select data-wc-sla><option value="15">15 minutes</option><option value="60" selected>1 hour</option><option value="240">4 hours</option></select></label>
            </div>
            <div class="wc-out" aria-live="polite">
                <span data-wc-ring><?=rft_ring(24*3600,64,false)?></span>
                <div><p class="wc-big" data-wc-left>24h 0m left</p><p data-wc-close>The window closes at</p><p data-wc-can></p></div>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
        <h2>What you can send, and when</h2>
        <table class="list">
            <thead><tr><th>Situation</th><th>Free-form reply</th><th>Approved template</th></tr></thead>
            <tbody>
                <tr><td>Customer wrote in the last 24 hours</td><td>Yes</td><td>Yes</td></tr>
                <tr><td>Customer last wrote more than 24 hours ago</td><td>No</td><td>Yes</td></tr>
                <tr><td>Customer has never messaged you</td><td>No</td><td>Yes, if they agreed to hear from you</td></tr>
                <tr><td>Customer replied STOP to your marketing</td><td>Inside a window, yes</td><td>Utility only, not marketing</td></tr>
            </tbody>
        </table>
        <h2>Templates, briefly</h2>
        <p>A template is a message you write once and submit for approval, with placeholders such as <code>{{1}}</code> for the parts that change. WhatsApp sorts them into categories: <b>utility</b> for confirmations, reminders and updates on something the customer asked for; <b>marketing</b> for offers and announcements; and <b>authentication</b> for one-time codes. Templates are usually where per-message charges apply, so check your provider's rates.</p>
        <h2>How support teams work with the window</h2>
        <ol>
            <li><b>Answer the first message fast.</b> Most conversations end inside the window if the first reply comes within the hour. That's why a first-response target matters more on WhatsApp than on email.</li>
            <li><b>Ask the question that unblocks you early.</b> "Which day suits you?" while the window is open is worth more than a perfect answer the next afternoon.</li>
            <li><b>Watch the windows that are closing.</b> If you promised to come back to someone, the window can close before you do. A two-hour warning gives the assignee time to send the answer.</li>
            <li><b>Keep a follow-up template approved.</b> Something like "Hi {{1}}, it's {{2}} following up on your message. Reply here and we'll pick it up." reopens the conversation as soon as they answer.</li>
            <li><b>Don't use utility templates for offers.</b> Templates in the wrong category are often rejected or reclassified.</li>
        </ol>
        <h2>How Replyfern handles it</h2>
        <p>Every conversation shows a ring that empties over the 24 hours, amber in the last two. The assignee gets an alert before it closes. When it has closed, the reply box switches to approved templates, and marketing templates are blocked for anyone who opted out.</p>
        <p class="actions"><a class="btn primary" href="<?=esc_url(rf_url('signup'))?>">Try it free</a> <a class="btn ghost" href="<?=esc_url(rf_url('guides/whatsapp-quick-replies'))?>">Next: quick reply examples</a></p>
    </div>
<?php elseif($key==='whatsapp-quick-replies'):
    $ex=[
        'Greeting and hours'=>[['/hi','Hi {name}, thanks for messaging {business}. This is {agent}. How can I help?'],['/hours','We\'re open Tuesday to Saturday, 9 am to 7 pm. Message any time and we\'ll reply when we open.'],['/closed','We\'re closed today for a staff day and back tomorrow at 9. We\'ll answer first thing.'],['/where','We\'re at 214 Marigold Lane, next to the bakery. Free parking is behind the building.']],
        'Bookings'=>[['/book','You can see every open slot and book here: [link]. Or tell me the day and time and I\'ll check.'],['/confirm','You\'re booked for [service] on [day] at [time]. Reply here if anything changes.'],['/late','Thanks for letting us know. If you\'re more than 15 minutes late we may need to shorten the visit or move it.'],['/cancel','No problem, that\'s cancelled. Would you like another time?']],
        'Orders and stock'=>[['/status','Your order [number] left us on [day]. Here\'s the tracking link: [link].'],['/stock','That one\'s out of stock. More arrives on [day], and I can message you when it\'s in.'],['/returns','You can return unused items within 30 days. Bring them in with the receipt, or reply here and we\'ll send a label.'],['/collect','Your order is ready to collect at the desk. Bring the order number or your name.']],
        'Problems'=>[['/sorry','I\'m sorry about that, {name}. Can you send a photo so we can see what happened?'],['/escalate','I\'ve passed this to our manager, who will reply here today.'],['/refund','The refund is on its way and should reach your card in 5 to 10 working days.'],['/photo','Thanks for the photo. Give me ten minutes to check with the team.']],
        'Closing'=>[['/thanks','Glad we could help, {name}. Message us here any time.'],['/review','If you have a minute, a review helps a small business a lot: [link]. Thank you!'],['/anything','Is there anything else I can help with today?'],['/bye','Have a lovely day, {name}.']],
    ];?>
    <div class="wrap narrow prose">
        <h2>Quick replies and templates are different things</h2>
        <p>A <b>quick reply</b> is a saved answer your team inserts while the 24-hour window is open. It's yours to change any time. A <b>template</b> is a message WhatsApp approves before you can use it, and it's the only thing you can send after the window has closed. Most teams need 15 to 30 quick replies and 3 to 6 templates.</p>
        <h2>What makes a good quick reply</h2>
        <ul>
            <li><b>Answer one question.</b> If it needs a scroll on a phone, it's two quick replies.</li>
            <li><b>Use their name and yours.</b> "Hi Ana, this is Leah" reads like a person even when it's saved text.</li>
            <li><b>End with the next step.</b> A question or a link, so the customer knows what to do.</li>
            <li><b>Keep the shortcut guessable.</b> /prices beats /pl2.</li>
        </ul>
    </div>
    <section class="wrap tool" id="tool">
        <div class="tool-card qr-builder" data-qrb>
            <h2 class="h-card"><?=rft_icon('message-circle-reply',20)?>Quick reply builder</h2>
            <div class="two">
                <div class="form">
                    <label>Shortcut<input data-qrb-short value="/book" maxlength="21"></label>
                    <label><span>Reply <small>{name}, {agent} and {business} fill in. {{1}} makes it a template.</small></span><textarea rows="5" data-qrb-text>Hi {name}, this is {agent} at {business}. You can see every open slot and book here: example.com/book. Or tell me the day and time and I'll check for you.</textarea></label>
                    <div class="two"><label>Customer<input data-qrb-name value="Ana"></label><label>Agent<input data-qrb-agent value="Leah"></label></div>
                    <label>Business<input data-qrb-biz value="Marigold Lane"></label>
                </div>
                <div class="qrb-out">
                    <div class="try-phone small"><div class="bub b-out"><p data-qrb-preview></p><span class="bub-meta">9:41 <?=rft_ticks('read')?></span></div></div>
                    <ul class="tpl-checks" data-qrb-checks aria-live="polite"></ul>
                    <p class="actions"><button class="btn ghost small" type="button" data-qrb-copy><?=rft_icon('copy',15)?><span>Copy the text</span></button></p>
                </div>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
        <h2>24 quick reply examples</h2>
        <p>Replace the parts in square brackets with your own. The parts in braces fill themselves in on Replyfern.</p>
        <?php foreach($ex as $h=>$rows):?>
        <h3><?=esc_html($h)?></h3>
        <ul class="ex-list"><?php foreach($rows as [$s,$t]):?><li><code><?=esc_html($s)?></code><span><?=esc_html($t)?></span></li><?php endforeach?></ul>
        <?php endforeach?>
        <h2>Three templates worth getting approved first</h2>
        <ol>
            <li><b>A follow-up</b> (utility): "Hi {{1}}, it's {{2}} from [business] following up on your message. Reply here and we'll pick it up." It reopens any conversation whose window closed before you answered.</li>
            <li><b>A reminder</b> (utility): "Hi {{1}}, a reminder of your {{2}} on {{3}}. Reply YES to confirm, or message us to change it."</li>
            <li><b>An update</b> (utility): "Hi {{1}}, your order {{2}} is ready to collect." Add a marketing template only when you have opted-in customers and an offer.</li>
        </ol>
        <p class="actions"><a class="btn primary" href="<?=esc_url(rf_url('signup'))?>">Set them up free</a> <a class="btn ghost" href="<?=esc_url(rf_url('guides/whatsapp-response-time'))?>">Next: response times and staffing</a></p>
    </div>
<?php else:?>
    <div class="wrap narrow prose">
        <h2>What customers expect</h2>
        <p>WhatsApp feels like texting a friend, so customers expect an answer in minutes, not the next day. You don't have to be instant, but you do have to be predictable: say your hours, send an away reply outside them, and answer the first message quickly even if the full answer takes longer.</p>
        <h2>Setting a first-response target you can keep</h2>
        <ul>
            <li><b>15 minutes</b> suits a front desk or shop with someone always near the inbox.</li>
            <li><b>1 hour</b> suits most small teams where answering WhatsApp is one job among several.</li>
            <li><b>4 hours</b> is the outer limit before conversations start to run into the 24-hour window.</li>
        </ul>
        <p>Measure the median, but watch the slowest one in ten. The median says how it usually goes; the slowest tenth says who is getting a bad experience.</p>
    </div>
    <section class="wrap tool" id="tool">
        <div class="tool-card staffing" data-staff>
            <h2 class="h-card"><?=rft_icon('gauge',20)?>Staffing planner</h2>
            <div class="two">
                <div class="form">
                    <label><span>New conversations a day: <b data-st-out="convs">60</b></span><input type="range" min="5" max="600" step="5" value="60" data-st="convs"></label>
                    <label><span>Minutes of work per conversation: <b data-st-out="mins">6</b></span><input type="range" min="1" max="30" value="6" data-st="mins"></label>
                    <label><span>Hours open a day: <b data-st-out="hours">10</b></span><input type="range" min="4" max="24" value="10" data-st="hours"></label>
                    <label><span>Share arriving in the busiest hour: <b data-st-out="peak">18</b>%</span><input type="range" min="10" max="40" value="18" data-st="peak"></label>
                    <label><span>Time each person spends on WhatsApp: <b data-st-out="share">50</b>%</span><input type="range" min="20" max="100" step="5" value="50" data-st="share"></label>
                </div>
                <div class="st-out" aria-live="polite">
                    <p class="wc-big"><span data-st-people>2</span> <span data-st-word>people</span></p>
                    <p>in the busiest hour, and <b data-st-avg>1</b> on average.</p>
                    <p data-st-load class="sub"></p>
                    <p class="sub small">The planner adds 25% headroom so a short burst doesn't break your target. It's a planning estimate, not a schedule.</p>
                </div>
            </div>
        </div>
    </section>
    <div class="wrap narrow prose">
        <h2>Five ways to answer faster without hiring</h2>
        <ol>
            <li><b>Assign every conversation.</b> Unowned messages wait longest because everyone assumes someone else has them.</li>
            <li><b>Route by words.</b> "Book", "order" and "refund" can go straight to the people who handle them.</li>
            <li><b>Use quick replies for the top ten questions.</b> Hours, prices, parking and booking links are usually most of the volume.</li>
            <li><b>Send an away reply outside your hours.</b> It doesn't count as an answer, but it stops "hello??" follow-ups.</li>
            <li><b>Alert before, not after.</b> A target alert to the assignee and a supervisor means a missed reply gets noticed in minutes.</li>
        </ol>
        <p class="actions"><a class="btn primary" href="<?=esc_url(rf_url('signup'))?>">Track your response times free</a> <a class="btn ghost" href="<?=esc_url(rf_url('guides/whatsapp-24-hour-window'))?>">Read about the 24-hour window</a></p>
    </div>
<?php endif?>
</article>
