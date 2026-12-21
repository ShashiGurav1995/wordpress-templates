<?php defined('ABSPATH') || exit;
$tick=rft_ticks('read');
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="h-hero">One WhatsApp number. The whole team answering it.</h1>
            <p class="lead">Replyfern is the shared inbox for businesses whose customers write on WhatsApp. Every message goes to the right person, gets an answer before the 24-hour window closes, and ends with a rating, so nothing waits on one phone at the front desk.</p>
            <p class="actions"><a class="btn primary big" href="<?=esc_url(rf_url('signup'))?>">Start free</a> <a class="btn ghost big" href="<?=esc_url(rf_url('book-a-demo'))?>"><?=rft_icon('calendar-check',19)?>Book a demo</a></p>
            <p class="small-print">Free for 3 teammates and 1 number. 14-day Growth trial, no card needed.</p>
        </div>
        <div class="stage" data-hero aria-label="Example: a customer message is routed, assigned, answered with a quick reply, resolved and rated" role="img">
            <div class="st-list">
                <p class="st-head"><b>Inbox</b><span>Open</span></p>
                <div class="st-row st-new" data-s="1"><?=rft_avatar('Ana Ruiz',34)?><span><b>Ana Ruiz</b><small>Do you have anything Saturday…</small></span><i class="dot"></i></div>
                <div class="st-row"><?=rft_avatar('Marcus Bell',34)?><span><b>Marcus Bell</b><small>Is there parking near you?</small></span><?=rft_ring(19*3600,22,false)?></div>
                <div class="st-row"><?=rft_avatar('Jade Thompson',34)?><span><b>Jade Thompson</b><small>Wednesday 4:30 works</small></span><?=rft_ring(5400,22,false)?></div>
                <div class="st-row dim"><?=rft_avatar('Rosa Martinez',34)?><span><b>Rosa Martinez</b><small>Perfect, thank you so much</small></span><span class="mini-ok"><?=rft_icon('circle-check',16)?></span></div>
            </div>
            <div class="st-thread">
                <div class="st-top">
                    <?=rft_avatar('Ana Ruiz',36)?>
                    <span class="st-who"><b>Ana Ruiz</b><small>+1 512 555 0101</small></span>
                    <span class="ib st-ib" style="--ib:#1F8F5F" data-s="2">Bookings</span>
                    <span class="st-assignee" data-s="3"><?=rft_avatar('Leah Park',26)?><small>Leah</small></span>
                    <span class="st-ring" data-s="2"><?=rft_ring(24*3600,30,false)?><small>24h</small></span>
                </div>
                <div class="st-msgs">
                    <div data-s="2"><?=rft_bubble('Hi! Do you have anything Saturday morning for a cut and gloss?','in','9:41')?></div>
                    <p class="st-sys" data-s="2"><?=rft_icon('route',14)?>Routed to Bookings by the word "Saturday"</p>
                    <p class="st-sys" data-s="3"><?=rft_icon('user-round-plus',14)?>Assigned to Leah automatically</p>
                    <div data-s="5"><?=rft_bubble('Hi Ana, this is Leah. Saturday we have 10:30 am or 12 pm with Mia. Which one suits you?','out','9:43 '.$tick)?></div>
                    <p class="st-sys good" data-s="5"><?=rft_icon('timer',14)?>First reply in 2 minutes</p>
                    <div data-s="6"><?=rft_bubble('10:30 please!','in','9:44')?></div>
                    <p class="st-sys good" data-s="7"><?=rft_icon('star',14)?>Resolved. Ana rated it 5 out of 5</p>
                </div>
                <div class="st-compose" data-s="4">
                    <span class="st-qr" data-s="4"><b>/book</b> Booking slots</span>
                    <span class="st-type" data-type>/book</span>
                    <span class="st-send"><?=rft_icon('send-horizontal',17)?></span>
                </div>
            </div>
            <button class="replay" type="button" data-replay hidden><?=rft_icon('rotate-ccw',16)?>Play again</button>
        </div>
    </div>
</section>

<section class="strip">
    <div class="wrap strip-row">
        <p><b>The phone at the front desk</b> answers when someone picks it up. Messages get read and forgotten, two people answer the same customer, and nobody knows what was promised yesterday.</p>
        <p><b>Replyfern</b> puts that number in a shared inbox. Each conversation has one owner, a clock, and the notes the next person needs.</p>
    </div>
</section>

<section class="section how" id="how">
    <div class="wrap">
        <h2 class="h-sec">How it works</h2>
        <p class="lead narrow-l">Your customers keep messaging the number they already know. Behind it, five things happen.</p>
        <div class="how-grid">
            <ol class="how-steps" data-how>
                <li data-how-step="1"><h3>Connect your number</h3><p>Add your WhatsApp Business number and choose which inbox new conversations go to. Until it's connected, a simulator plays the customer so you can set up and train first.</p></li>
                <li data-how-step="2"><h3>Messages land in the right inbox</h3><p>A word like "book", "price" or "order" routes the conversation to Bookings, Sales or Orders. On Scale, it's also assigned to whoever has the fewest open chats.</p></li>
                <li data-how-step="3"><h3>Reply while the window is open</h3><p>Type <kbd>/</kbd> for quick replies with the customer's name filled in. The ring shows how long you have left to reply freely, and turns amber two hours before it closes.</p></li>
                <li data-how-step="4"><h3>Hand over with a note</h3><p>Assign it to the stylist, the technician or the manager. Leave an internal note and @mention them. The customer only ever sees the replies.</p></li>
                <li data-how-step="5"><h3>Resolve it and ask for a rating</h3><p>Resolving sends a one-tap rating request. Reports show your first-response times, what you met your target on, and how customers rated each person.</p></li>
            </ol>
            <div class="how-stage" aria-hidden="true">
                <div class="how-card on" data-how-card="1">
                    <p class="hc-title"><?=rft_icon('smartphone',18)?>Front desk</p>
                    <p class="hc-big">+1 512 555 0142</p>
                    <p class="hc-line"><span class="chip st-open">Connected</span><span>New conversations go to</span><span class="ib" style="--ib:#5B3FD6">Questions</span></p>
                </div>
                <div class="how-card" data-how-card="2">
                    <p class="hc-title"><?=rft_icon('route',18)?>Routing</p>
                    <ul class="hc-rules"><li><code>book, appointment, cancel</code><?=rft_icon('arrow-right',16)?><span class="ib" style="--ib:#1F8F5F">Bookings</span></li><li><code>order, stock, gift card</code><?=rft_icon('arrow-right',16)?><span class="ib" style="--ib:#C98212">Orders</span></li><li><code>anything else</code><?=rft_icon('arrow-right',16)?><span class="ib" style="--ib:#5B3FD6">Questions</span></li></ul>
                </div>
                <div class="how-card" data-how-card="3">
                    <div class="hc-qr"><p><b>/hours</b> Opening hours</p><p><b>/book</b> Booking link</p><p><b>/prices</b> Price list</p></div>
                    <p class="hc-line"><?=rft_ring(7200,30,false)?><span>2h 0m left to reply freely</span></p>
                </div>
                <div class="how-card" data-how-card="4">
                    <div class="bub b-note"><p><b>@Mia</b> can you do a toner redo Thursday at 11? She's not happy with the color.</p><span class="bub-meta">Omar, internal note</span></div>
                    <p class="hc-line"><?=rft_avatar('Mia Torres',26)?><span>Assigned to Mia</span></p>
                </div>
                <div class="how-card" data-how-card="5">
                    <p class="hc-title"><?=rft_icon('gauge',18)?>This week</p>
                    <div class="hc-stats"><p><b>4m</b><small>median first reply</small></p><p><b>93%</b><small>inside the 15-minute target</small></p><p><b>4.7</b><small>average rating</small></p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section window-try" id="window">
    <div class="wrap try-grid">
        <div>
            <h2 class="h-sec">What can you send right now?</h2>
            <p>WhatsApp lets a business send any reply for 24 hours after the customer's last message. After that, only a template WhatsApp has approved, until they write again. Replyfern keeps the clock on every conversation so nobody finds out by getting an error.</p>
            <label class="try-slider"><span>Hours since the customer's last message: <b data-try-h>3</b></span>
                <input type="range" min="0" max="36" step="1" value="3" data-try>
            </label>
            <p class="small-print">Drag it past 22 and past 24 to see the box change.</p>
        </div>
        <div class="try-phone" data-try-box>
            <div class="tp-head"><?=rft_avatar('Emily Chen',32)?><span><b>Emily Chen</b><small data-try-left>21h left to reply freely</small></span><span data-try-ring><?=rft_ring(21*3600,34,false)?></span></div>
            <?=rft_bubble('How much is a balayage and how long does it take?','in','Customer')?>
            <div class="tp-compose open" data-try-open>
                <p class="tp-label"><?=rft_icon('message-circle-reply',16)?>Reply freely</p>
                <p class="tp-field">Hi Emily! Balayage starts at $180 and takes about 3 hours…</p>
            </div>
            <div class="tp-compose shut" data-try-shut hidden>
                <p class="tp-label"><?=rft_icon('lock-keyhole',16)?>Window closed: send an approved template</p>
                <p class="tp-tpl"><b>follow_up</b> Hi Emily, it's Leah from Marigold Lane following up on your message…</p>
                <p class="tp-tpl"><b>appointment_reminder</b> Hi Emily, a reminder of your…</p>
            </div>
        </div>
    </div>
</section>

<section class="section features">
    <div class="wrap">
        <h2 class="h-sec">Everything the inbox needs, nothing it doesn't</h2>
        <ul class="feat-list">
            <li><?=rft_icon('user-round-plus',22)?><h3>Assignment</h3><p>Take a new chat, hand it to a teammate, or let Scale assign by workload. One owner per conversation, always.</p></li>
            <li><?=rft_icon('at-sign',22)?><h3>Internal notes</h3><p>Notes and @mentions sit in the thread, shaded so nobody mistakes them for a reply.</p></li>
            <li><?=rft_icon('message-circle-reply',22)?><h3>Quick replies</h3><p>Type <kbd>/</kbd> and pick one. The customer's name, your name and the business fill themselves in.</p></li>
            <li><?=rft_icon('file-badge',22)?><h3>Templates</h3><p>Write, submit and track approval. Marketing templates are blocked for anyone who replied STOP.</p></li>
            <li><?=rft_icon('clock-alert',22)?><h3>Response targets</h3><p>Set 5 minutes or 4 hours. The assignee and supervisors are alerted the moment a customer waits too long.</p></li>
            <li><?=rft_icon('moon',22)?><h3>Business hours</h3><p>Outside your hours, customers get your away reply once, and the clock waits for the morning.</p></li>
            <li><?=rft_icon('star',22)?><h3>Ratings</h3><p>Resolving asks for a 1 to 5 rating. The reply is recorded, not reopened as a new question.</p></li>
            <li><?=rft_icon('chart-line',22)?><h3>Reports</h3><p>Median and slowest first replies, target met, volume by hour and ratings by person.</p></li>
            <li><?=rft_icon('contact',22)?><h3>Contacts</h3><p>Every customer's number, notes, tags and opt-out status, with block for the spammers.</p></li>
        </ul>
    </div>
</section>

<section class="section industries">
    <div class="wrap">
        <h2 class="h-sec">Made for businesses whose customers text</h2>
        <div class="tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Industries">
                <?php $i=0;foreach(RFT_INDUSTRIES as $k=>[$label,$ic]):?>
                <button role="tab" id="t-<?=$k?>" aria-controls="p-<?=$k?>" aria-selected="<?=$i===0?'true':'false'?>" tabindex="<?=$i===0?'0':'-1'?>"><?=rft_icon($ic,18)?><?=esc_html($label)?></button>
                <?php $i++;endforeach?>
            </div>
            <?php $i=0;foreach(RFT_INDUSTRIES as $k=>[$label,$ic,$text,$tags]):?>
            <div class="tab-panel<?=$i===0?' on':''?>" role="tabpanel" id="p-<?=$k?>" aria-labelledby="t-<?=$k?>" tabindex="0">
                <p><?=esc_html($text)?></p>
                <p class="tag-row"><?php foreach($tags as $t):?><span class="tag"><?=esc_html($t)?></span><?php endforeach?></p>
            </div>
            <?php $i++;endforeach?>
        </div>
    </div>
</section>

<section class="section pricing-home">
    <div class="wrap">
        <div class="sec-head"><h2 class="h-sec">One price for the workspace</h2><?php rft_cycle_toggle()?></div>
        <p class="lead narrow-l">Not per seat, so adding the Saturday temp doesn't change the bill.</p>
        <?php rft_plan_cards()?>
        <p class="center"><a href="<?=esc_url(rf_url('pricing'))?>">Compare every feature and find your plan</a></p>
    </div>
</section>

<section class="section quotes">
    <div class="wrap">
        <h2 class="h-sec">From the businesses using it</h2>
        <div class="quote-row">
            <?php foreach([0,4,5] as $i):[$n,$role,,$place,$text]=RFT_REVIEWS[$i];?>
            <figure class="quote"><blockquote><p><?=esc_html($text)?></p></blockquote><figcaption><?=rft_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($place)?></small></span></figcaption></figure>
            <?php endforeach?>
        </div>
        <p class="small-print">Sample reviews written for this template. <a href="<?=esc_url(rf_url('reviews'))?>">Read all reviews</a></p>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <h2 class="h-sec">Questions</h2>
        <?php rft_faq()?>
    </div>
</section>

<section class="cta-end">
    <div class="wrap cta-row">
        <div><h2 class="h-sec">Take the WhatsApp phone off the front desk.</h2><p>Set up an inbox in ten minutes. The simulator lets you try it before you connect a number.</p></div>
        <p class="actions"><a class="btn primary big" href="<?=esc_url(rf_url('signup'))?>">Start free</a> <a class="btn light big" href="<?=esc_url(rf_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
