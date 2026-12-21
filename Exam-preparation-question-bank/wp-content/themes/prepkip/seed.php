<?php
defined('ABSPATH') || exit;

function pk_install(){
    if(get_option('pk_seeded')) return;
    pk_types();
    $author=get_current_user_id()?: (get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0]??0);
    foreach(['courses'=>'Courses','question-bank'=>'Exam preparation question bank','progress'=>'My progress','account'=>'Learner account','pricing'=>'Pricing','compare'=>'Compare practice plans','instructors'=>'For instructors'] as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_author'=>$author,'post_status'=>'publish','post_title'=>$title,'post_name'=>$slug]);
    }
    $lessons=[
['SAT','Math','Linear equations',
'To find the value of a variable, undo each operation in reverse order. Keep the equation balanced by applying the same operation to both sides.

For example, take 4x + 7 = 23. Subtract 7 from both sides to get 4x = 16. Divide both sides by 4 to find x = 4.

Check your work by putting 4 back into the original equation. Since 4 × 4 + 7 = 23, the solution works.',
'If 3x + 5 = 20, what is the value of x? | 3 | 5 | 7 | 10 | B | Subtract 5 from each side to get 3x = 15. Divide by 3 to get x = 5.
Solve for y when 2y − 8 = 10. | 1 | 2 | 8 | 9 | D | Add 8 to get 2y = 18, then divide by 2.
If 5(x + 2) = 30, what is x? | 4 | 6 | 8 | 10 | A | Divide by 5 to get x + 2 = 6. Subtract 2 to get 4.
If 7x = 4x + 21, what is x? | 3 | 4 | 7 | 21 | C | Subtract 4x. That leaves 3x = 21, so x = 7.
A ride costs $4 plus $2 per mile. How many miles cost $18? | 6 | 7 | 8 | 9 | B | Subtract the $4 base fare from $18. The remaining $14 buys 7 miles.'],
['ACT','Math','Ratios and rates',
'A ratio describes relative amounts. If there are 2 red pens for every 3 blue pens, there are 5 parts altogether. For 20 pens, each part represents 20 ÷ 5 = 4 pens. That gives 8 red and 12 blue.

A unit rate compares an amount with one unit. For 90 miles in 2 hours, divide 90 by 2 to get 45 miles per hour. Write down the units so you know which way to divide.',
'Which ratio is equivalent to 6 to 9? | 1 to 3 | 2 to 3 | 3 to 2 | 4 to 5 | B | Divide both terms by 3 to get 2 to 3.
A runner covers 12 km in 80 minutes. How far in 20 minutes at that pace? | 2 km | 4 km | 6 km | 3 km | D | A quarter of the time means a quarter of the distance.
Tea and milk are mixed in a 4 to 1 ratio. How much milk is in 250 ml? | 50 ml | 60 ml | 100 ml | 125 ml | A | Milk accounts for one of five equal parts. Divide 250 by 5.
Three notebooks cost $9. How much do eight cost at the same rate? | $18 | $21 | $24 | $27 | C | Each notebook costs $3. Multiply by 8.
A map uses 2 cm for 15 km. What distance does 6 cm represent? | 30 km | 45 km | 60 km | 90 km | B | Multiply both sides of the scale by 3.'],
['GRE','Verbal','Context clues',
'Predict the missing idea before looking at the options. Words such as although and despite signal a contrast. A phrase after a dash can restate the idea in simpler language.

Consider this sentence. “Although her first draft was dense, her revision was ___.” The contrast calls for something easy to follow, so clear would fit. Test the full sentence with each option.',
'Though usually reserved, Jo was unusually ___ at the party. | quiet | cautious | outgoing | shy | C | Though signals a contrast with reserved. Outgoing fits.
The instructions were so ___ that nobody knew where to begin. | clear | ambiguous | simple | direct | B | Uncertainty suggests more than one possible reading.
The editor cut every redundant line, leaving a ___ report. | concise | lengthy | repetitive | verbose | A | Removing unnecessary words makes a report concise.
Unlike his impulsive partner, Lee was ___. | hasty | rash | restless | deliberate | D | Deliberate describes someone who considers a decision carefully.
The claim was ___ by three independent studies that confirmed it. | refuted | ignored | supported | doubted | C | Confirmed points to evidence in favor of the claim.'],
['IELTS','Reading','True, false or not given',
'Work with the information on the page alone. Choose True if the passage supports every part of the claim. Choose False when it contradicts a detail. Choose Not given when the text leaves the point open.

For example, “The shop opens at eight on Fridays” gives no opening time for Saturdays. A claim that the shop opens at nine on Fridays would be false.',
'“The library opens at 9 am every day.” It opens at 9 on Sundays. | True | False | Not given | A | Every day includes Sunday.
“Visitors may use the garden.” The garden is free to enter. | True | False | Not given | C | The sentence says nothing about fees.
“The final train leaves at six.” Another train leaves at seven the same evening. | True | False | Not given | B | Final rules out a later departure.
“Some students cycle to class.” Most students cycle to class. | True | False | Not given | C | Some does not establish a majority.
“Only staff can enter the room.” Visitors cannot enter the room. | True | False | Not given | A | Access is restricted to staff.'],
['GMAT','Quantitative','Percentage change',
'Divide the change by the original amount to find the rate of change. A move from 40 to 50 is a gain of 10. Divide 10 by 40 to get 0.25, or 25%.

For repeated changes, multiply the factors. A 20% rise followed by a 20% drop gives 1.2 × 0.8 = 0.96. You finish at 96% of the original amount.',
'An item rises from $80 to $100. What is the percentage increase? | 20% | 25% | 40% | 80% | B | The $20 gain is one quarter of $80.
A $60 coat is reduced by 15%. What is the sale price? | $45 | $49 | $51 | $55 | C | Subtract 0.15 × 60 = 9 from 60.
Sales double. What is the percentage increase? | 50% | 100% | 150% | 200% | B | The increase equals the entire original amount.
After a 10% increase a fee is $110. What was the original fee? | $100 | $99 | $90 | $101 | A | Divide 110 by 1.1 to get the original fee.
A price rises 10% and then falls 10%. What is the net change? | No change | 10% less | 1% more | 1% less | D | Multiply 1.1 by 0.9 to get 0.99.'],
['TOEFL','Writing','Transitions',
'Decide how the second sentence relates to the first. However introduces contrast. Therefore introduces a result. Similarly marks a parallel. For instance introduces an example.

Read the pair without the transition. If the second event happened because of the first, try a result word. Check that the cause runs in the right direction.',
'It rained all night. ___, the field was flooded. | However | Instead | Therefore | Likewise | C | Flooding is a result of the rain.
We expected delays. ___, the flight was early. | However | Therefore | Similarly | Also | A | Early arrival contrasts with the expectation.
Many birds migrate. ___, swallows fly south in autumn. | Instead | For example | Thus | However | B | Swallows illustrate the general claim.
The room is quiet. ___, it has plenty of light. | Instead | Yet | In addition | Despite this | C | A second positive feature adds to the first.
Ali took the bus. ___, Gia traveled by bus too. | Conversely | Similarly | Instead | Therefore | B | The two travelers made parallel choices.'],
['SAT','Writing','Subject and verb agreement',
'Find the main subject before choosing a verb. Cross out interrupting phrases in your mind. In “The box of pencils is open,” the box is the subject, so the verb is singular.

Two subjects joined by and usually need a plural verb. Words like each and everyone take singular verbs.',
'The list of names ___ on the desk. | are | is | were | be | B | The subject list is singular.
Each of the runners ___ a number. | have | are | has | were | C | Each requires a singular verb.
My sister and I ___ early every day. | arrive | arrives | arriving | has arrived | A | Two people form a plural subject.
The keys to the cabinet ___ missing. | is | was | has | are | D | Keys is plural. The cabinet does not control the verb.
Everyone in the clubs ___ a vote. | get | gets | getting | have | B | Everyone takes the singular verb gets.',true],
['GRE','Quantitative','Averages and medians',
'Add the values and divide by the number of observations to find the arithmetic mean. Multiply a known mean by the count to recover the total.

For the median, first sort the values. Choose the middle value for an odd count. For an even count, take the mean of the two middle values. A very large outlier usually changes the mean more than the median.',
'What is the median of 9, 1, 3, 7 and 5? | 3 | 5 | 7 | 9 | B | Sort the numbers to get 1, 3, 5, 7, 9. The middle one is 5.
Four scores average 12. What is their sum? | 3 | 16 | 48 | 60 | C | Multiply the mean by the count.
What is the median of 10, 2, 8 and 4? | 6 | 4 | 8 | 7 | A | The middle values are 4 and 8. Their average is 6.
Three scores average 10. Two are 8 and 9. What is the third? | 10 | 11 | 12 | 13 | D | The total is 30. Subtract 17.
What is the mean of 2, 3 and 10? | 3 | 5 | 6 | 7 | B | Divide the sum, 15, by the count, 3.',true]
    ];
    foreach($lessons as $i=>$lesson){
        [$exam,$subject,$title,$content,$questions]=$lesson;
        wp_insert_post(['post_type'=>'pk_course','post_author'=>$author,'post_status'=>'publish','menu_order'=>$i,'post_title'=>$title,
            'post_name'=>sanitize_title("$exam-$title"),'post_content'=>$content,
            'meta_input'=>['_pk_exam'=>$exam,'_pk_subject'=>$subject,'_pk_questions'=>$questions,'_pk_plus'=>intval($lesson[5]??false)]]);
    }
    update_option('pk_seeded',1);
    flush_rewrite_rules();
}
add_action('after_switch_theme','pk_install');
