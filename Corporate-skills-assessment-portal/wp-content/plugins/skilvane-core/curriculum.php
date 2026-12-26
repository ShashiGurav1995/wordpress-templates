<?php
defined('ABSPATH') || exit;

// Each question contains the prompt, three choices, the correct choice (1-based), and feedback.
return [
'analytics'=>['Data Analytics Fundamentals','Data & Analytics','Intermediate',false,
'Turn a spreadsheet into a recommendation your team can act on.',[
['Define the decision','Start with a choice someone actually needs to make. A support lead deciding whether to add weekend cover needs more than the total number of tickets. They need to know when the queue grows and how long customers wait.','Write a question naming a decision, an owner and a time window.'],
['Pick a useful metric','A raw count often reflects the size of the group. To compare repeat contacts across teams, divide repeat cases by all cases in the same period. Describe which cases qualify before you compare rates.','Team A has 8 repeats in 80 cases. Team B has 12 in 200. Which has the higher rate?'],
['Set the grain','Grain means what one row represents. If a ticket appears in five message rows, counting rows counts messages. Count distinct ticket IDs for requests. Keep a separate table of tickets if you need to sum ticket costs.','Write down what a row represents in a meeting attendance log. How would you count unique meetings?'],
['Check missing values','A blank response time might indicate an unanswered request. Replacing it with zero makes the team look faster. Report the unanswered share separately and state how many closed requests the average covers.','Draft a note for a report with 8 missing values in 100 records.'],
['Group comparable records','Compare the same channels and hours over matching periods. If one office handles mostly phone calls, overall response time is a poor way to compare it with an email desk. Start by splitting the data by channel.','Choose two groups you could fairly compare in your own work.'],
['Summarize a distribution','Sort the values before choosing the middle one. For 1, 2, 3, 4 and 90 minutes, the median is 3 while the mean is 20. A typical customer and the person waiting longest had different experiences. Show both.','Find the median of 4, 6, 8, 10 and 72. What would the mean hide?'],
['Visualizing data effectively','Choose the chart from the question. A line shows change through time. Bars compare categories from a common zero. A scatterplot shows how two measures vary together. Give each chart a title that states what the reader should notice.','A service desk received 42, 38, 45 and 67 requests over four weeks. Sketch a line chart and write a takeaway. Include the units and flag the final increase.'],
['Compare changes','A response rate rising from 40% to 50% gains 10 percentage points. Relative to its starting value the gain is 10 divided by 40, or 25%. Label the units to prevent readers from confusing the two.','Explain the change from 60% to 75% in both ways.'],
['Check competing explanations','A faster queue after a new shift starts is encouraging. It could also reflect fewer incoming tickets. Compare volumes and look for a similar team without the new shift before attributing the change to staffing.','Name another reason ticket volume could fall during a trial.'],
['Present a recommendation','Lead with the action, give one supporting number and name the uncertainty. For example, trial Saturday cover for four weeks because median weekend wait is twice the weekday wait. Monitor demand and cost per resolved case.','Write a three-sentence recommendation and define when you would revisit it.']],
[
['One row per message. How do you count support tickets?','Count rows','Count distinct ticket IDs','Sum message lengths',2,'Several messages can refer to one ticket.'],
['Which chart best shows weekly demand over six months?','Line chart','Pie chart','Single total',1,'Connecting ordered observations makes the trend visible.'],
['A rate climbs from 40% to 50%. How large is the relative increase?','10%','50%','25%',3,'Divide the gain of 10 by the starting rate of 40.']]],
'chat'=>['Effective Communication','Communication','Beginner',false,
'Make clear requests, listen for gaps and close the loop with a written decision.',[
['Lead with a request','State the action and deadline first. “Please approve the new schedule by Thursday at noon” lets the reader act. Follow with the reason and a link to the relevant version.','Rewrite “Any thoughts on this?” for a colleague who needs to approve a budget.'],
['Listen for constraints','When a teammate says the deadline feels tight, ask which part is uncertain. Reflect their answer in your own words and pause for correction before suggesting a solution.','Write one open question that could reveal a dependency.'],
['Close the loop','Finish a discussion with the decision, the person responsible and the check-in date. Post the summary where everyone involved can correct a misunderstanding.','Turn meeting notes into a two-line handoff with a named owner.']],
[
['Which message makes the next action clear?','Thoughts?','Please review section 2 by noon','An update is attached',2,'A clear action includes scope and timing.'],
['A colleague is worried about timing. What helps first?','Ask what could delay them','Repeat the deadline','Offer overtime',1,'Understand the constraint before choosing a fix.'],
['What belongs in a handoff?','Every comment','Only the project name','Decision, owner and due date',3,'Ownership and timing make follow-up possible.']]],
'sheets'=>['Excel for Business','Data & Analytics','Intermediate',false,
'Build a small sales report using formulas, filters and a pivot table.',[
['Prepare the sheet','Give each column one heading and each order one row. Remove subtotal rows before creating a table. Keep amounts numeric so that sums and sorting work consistently.','Create three rows with Region, Units and Price as column headings.'],
['Control references','Multiply units by price with =B2*C2. Copy down to change row numbers automatically. If all rows use the discount in F1, use =B2*C2*(1-$F$1) to keep the discount fixed.','Copy the discount formula to row 3 and check which references changed.'],
['Summarize by region','Add a Revenue column. Insert a pivot table with Region in Rows and Revenue in Values. Choose Sum and compare the grand total against the source table. Refresh after adding orders.','Move Region to Columns and describe what changed about the totals.']],
[
['Which reference stays fixed when copied?','F1','$F$1','F$1',2,'Both the column and row need dollar signs.'],
['Where does Revenue go to calculate totals in a pivot table?','Values','Rows','Filters',1,'Values aggregates the selected field.'],
['New sales are missing from a report. What should you check first?','Font size','Cell color','Source range and refresh status',3,'A pivot needs current source data.']]],
'tasks'=>['Project Management Basics','Management','Beginner',false,
'Plan a deliverable, uncover dependencies and keep a project on track.',[
['Define done','Turn broad goals into an observable result. “Publish a help page with five tested answers and support lead approval” gives everyone a way to check the work.','Write an acceptance criterion for a new starter handbook.'],
['Sequence the work','A dependency is something that must happen before another task can proceed. Map writing, review and publishing in order. Assign one owner to each handoff.','Which tasks could run alongside writing without blocking review?'],
['Report risk early','Describe the risk, its effect and an action. If the reviewer is unavailable, name a backup and decide when to ask them. Track the next check-in with the project owner.','Draft a risk update for a supplier who may miss a shipment.']],
[
['What is a measurable outcome?','Improve onboarding','Publish five approved guides','Try harder',2,'A count and a completion condition can be checked.'],
['Review must finish before release. What is review?','A dependency','A budget','A goal metric',1,'Release depends on the review finishing.'],
['A supplier may be late. Which update is useful?','No change','We are busy','Possible two-day delay, backup contacted today',3,'Impact and action help the team plan.']]],
'voice'=>['Presenting with Confidence','Communication','Intermediate',false,
'Build a concise presentation around one decision and rehearse the difficult questions.',[
['Open with the decision','Tell the room what you want to decide. If the goal is funding, name the amount and the outcome before explaining the history.','Write a one-sentence opening for a training proposal.'],
['Show the evidence','Choose one piece of evidence per slide. Use a title that describes your finding and label the source and time window. Let the audience read before speaking.','Reduce a crowded slide to a single finding.'],
['Handle questions','Repeat a difficult question in plain language. If data is missing, explain what you can verify now and agree a time to follow up with the rest.','Rehearse answering a question you cannot yet resolve.']],
[
['What should the opening clarify?','The decision','Your biography','The slide count',1,'Orient the audience to the outcome.'],
['What makes evidence easier to interpret?','More colors','A clear finding with source and dates','Unlabeled charts',2,'Context lets readers evaluate the claim.'],
['A figure is missing. What should you do?','Guess','Ignore the question','Agree a follow-up time',3,'A specific follow-up maintains trust.']]],
'award'=>['Coaching for Managers','Leadership','Advanced',true,
'Run a practical coaching conversation and follow up on agreed goals.',[
['Agree a goal','Ask the teammate to describe a behavior they want to change. Narrow it to one upcoming situation and agree how you will recognize improvement.','Write a goal for facilitating the next team meeting.'],
['Give specific feedback','Name the situation, the observable behavior and its impact. “When you summarized the tradeoffs, the team made a decision in ten minutes” identifies what to repeat.','Rewrite “great job” as an observation and its impact.'],
['Follow up','Invite the learner to choose a small experiment. Schedule a review and agree what evidence they will bring. Begin the review by asking what they learned.','Set a review date and choose one piece of evidence.']],
[
['A useful goal describes what?','An observable behavior','A personality label','An aspiration only',1,'Behaviors can be practiced.'],
['Which feedback is specific?','Good job','The recap helped us decide','Be better',2,'The recap is linked to an impact.'],
['What helps sustain learning?','An annual reminder','A generic score','A scheduled review of an experiment',3,'A review connects practice to evidence.']]],
'ai'=>['AI for Everyday Work','Technology','Beginner',true,
'Draft useful prompts, review outputs and build a repeatable workflow.',[
['Describe the task','Give the tool a purpose, an audience and a format. Ask for three agenda items for a short check-in using a fictional project brief.','Draft a prompt with a clear length limit.'],
['Check the draft','Compare dates, names and claims with the original brief. A confident sentence may contain an unsupported detail. Remove that detail or ask the owner to confirm it.','List three checks before sharing a generated agenda.'],
['Save the process','Keep a reusable prompt with placeholders and a review checklist. Test it on another fictional brief before adding it to your team library.','Create a template with audience and time placeholders.']],
[
['What guides an agenda draft?','A vague request','Audience and format','No context',2,'Constraints shape the draft.'],
['How should a date be verified?','Check the brief','Trust the wording','Ask for a longer reply',1,'The original brief is the reference.'],
['What makes the workflow reusable?','A screenshot','A single answer','Template and checklist',3,'A template supports repeated tasks.']]]
];
