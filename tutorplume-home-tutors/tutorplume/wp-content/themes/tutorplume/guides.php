<section class="guide-title stack">
<?php if(is_page('booking')): ?>
<h1>Book a verified home tutor</h1>
<p>From the first question to the first lesson, here’s how Tutorplume works in London.</p>
<?php elseif(is_page('tutor-prices')): ?>
<h1>Compare home tutor prices</h1>
<p>Compare hourly rates for one-to-one lessons in London. Select a tutor to see their approach and request a time.</p>
<?php else: ?>
<h1>Home tutor reviews</h1>
<p>Read family feedback about lessons in London. Families can leave one review per completed booking.</p>
<?php endif; ?>
</section>
<?php if(is_page('booking')): ?>
<div class="steps">
<?php foreach([
['Maths','Find a tutor','Choose a subject, area and learning level. Compare rates and read reviews before you decide. Administrators check each tutor’s identity and qualification before listing.'],
['Languages','Talk through your goals','Create a family account to ask a question or suggest a lesson time. Your tutor can reply through Bookings & messages.'],
['English','Request a time','Pick a one-hour slot in the next four weeks. Look in your inbox for confirmation. Agree on the exact meeting details privately with the tutor.'],
['Exam prep','After the lesson','Pay the agreed price directly to your tutor. Once the tutor marks the lesson complete, you can leave a review for moderation.']
] as $i=>[$icon,$title,$text]): ?>
<article class="stack panel"><?=pl_subject($icon)?><h3><?=$i+1?>. <?=esc_html($title)?></h3><p><?=esc_html($text)?></p></article>
<?php endforeach; ?>
</div>
<div class="center"><a class="btn" href="<?=pl_link()?>">Find tutors <?=pl_icon('arrow')?></a></div>
<?php elseif(is_page('tutor-prices')): ?>
<div class="table-wrap">
<table><thead><tr><th>Tutor</th><th>Subject</th><th>Area</th><th>Experience</th><th>Rating</th><th>Per hour</th></tr></thead><tbody>
<?php $list=tp_listings(); usort($list,fn($a,$b)=>tp_meta($a->ID,'price')<=>tp_meta($b->ID,'price'));
foreach($list as $t):$id=$t->ID; ?>
<tr><td><a class="line" href="<?=esc_url(get_permalink($id))?>"><img width="48" height="48" src="<?=pl_img($id)?>" alt=""><?=esc_html($t->post_title)?></a></td>
<td><?=esc_html(tp_meta($id,'subject'))?></td><td><?=esc_html(tp_meta($id,'area'))?></td><td><?=(int)tp_meta($id,'years')?> years</td><td><?php pl_stars($id); ?></td><td><strong>£<?=(int)tp_meta($id,'price')?></strong></td></tr>
<?php endforeach;?>
</tbody></table></div>
<?php if(!$list) echo '<p>No verified tutors yet.</p>'; ?>
<?php else: ?>
<div class="review-list">
<?php foreach(tp_reviews() as $r) pl_review($r,true);
if(!tp_reviews()) echo '<p>No reviews yet.</p>'; ?>
</div>
<?php endif;?>
