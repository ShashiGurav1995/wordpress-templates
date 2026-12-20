<?php
defined('ABSPATH') || exit;

/* Copy for /compare/<slug>/ and /for/<slug>/. Slugs must match pfl_topics() in the plugin. */
function pft_compare_topics(){
    return [
        'email-and-drives'=>[
            'title'=>'Proofloft vs email and shared drives for client approvals',
            'meta'=>'Why creative agencies move client reviews out of email threads and shared drive folders, and what changes when every version and approval lives on one page.',
            'h1'=>'Proofloft vs email and shared drives',
            'them'=>'Email and shared drives',
            'lede'=>'Email is free and every client already has it. That is why most agencies start there, and why "final_v7_REALLY-final.pdf" exists.',
            'rows'=>[
                ['Which version is current','One page per piece of work, versions numbered in order','Whatever attachment is newest in a long thread'],
                ['Where feedback lives','Comments pinned to the exact spot on the version they were about','Scattered across replies, forwards and phone notes'],
                ['Approval record','Who approved which version, and when, kept for good','An email that says "looks good!", somewhere'],
                ['Client access','Clients see only their company\'s work','Anyone with the link, often for ever'],
                ['Chasing','Alerts and due dates nudge the right person','Your account manager, by hand'],
                ['Cost','From $29 a month, clients free','Free, plus the hours spent chasing'],
            ],
            'fine'=>['A one-off job for a single client with one round of feedback.','Sending a contract or an invoice, which needs no version history.'],
            'breaks'=>['Two or more rounds of changes, where people reply to the wrong version.','Several people on the client side giving feedback that contradicts each other.','Proving later who approved what, when a print run or a launch goes wrong.'],
            'faq'=>[['Can clients still reply by email?','Every alert links straight to the proof, so clients go from email to the work in one click. Their feedback is then recorded against the right version.'],['Do clients need to install anything?','No. Proofloft runs in the browser. Clients set a password from their invitation and see only their own work.']],
        ],
        'project-boards'=>[
            'title'=>'Proofloft vs general project boards for agency client reviews',
            'meta'=>'General project management boards are built for your team. Here is how a client portal for creative agencies differs when the client needs to review and approve work.',
            'h1'=>'Proofloft vs general project boards',
            'them'=>'General project boards',
            'lede'=>'Project boards are excellent for running your team\'s week. They\'re harder to hand to a client who just wants to see the work and say yes.',
            'rows'=>[
                ['Built for','Agencies showing work to clients','Teams tracking their own tasks'],
                ['What clients see','Their work, two buttons: approve or ask for changes','Boards, columns, tasks and settings to learn'],
                ['Feedback on visuals','Pin a comment on the image, per version','Text comments on a task card'],
                ['Pricing for clients','Clients are free on every plan','Clients usually need a seat or a guest licence'],
                ['Approvals','A recorded state with version and timestamp','A status column someone remembers to move'],
                ['Setup','Add a client, a project, upload work','Design a workflow, statuses and permissions first'],
            ],
            'fine'=>['Planning sprints, resourcing and internal tasks.','Clients who are themselves heavy users of the same tool.'],
            'breaks'=>['Clients who log in twice a month and get lost in the interface.','Paying for client seats on a per-user plan.','Visual feedback, where "top left" in a comment means nothing.'],
            'faq'=>[['Can we keep our project board?','Yes. Many agencies keep their board for internal planning and use Proofloft only for what the client sees and signs off.'],['Does Proofloft have tasks?','Each proof has an owner, a due date and a status, which covers the client-facing work. It isn\'t a full task manager, on purpose.']],
        ],
        'spreadsheets'=>[
            'title'=>'Proofloft vs approval spreadsheets for creative work',
            'meta'=>'Tracking creative approvals in a spreadsheet works until the second round of changes. See how a client portal keeps versions, comments and sign-off together.',
            'h1'=>'Proofloft vs approval spreadsheets',
            'them'=>'Approval spreadsheets',
            'lede'=>'A shared sheet with a row per deliverable and an "Approved?" column is a sensible first fix. Then the work itself lives somewhere else.',
            'rows'=>[
                ['The work and its status','On the same page','Status in the sheet, the file in another tool'],
                ['History','Every version and comment, in order','The latest value in a cell'],
                ['Permissions','Roles: owner, account manager, creative, client','Whoever has the sheet link can edit everything'],
                ['Reminders','Due-soon and overdue alerts','Conditional formatting and good intentions'],
                ['Reporting','Dashboard and a CSV export of approvals','Filters and pivot tables you maintain'],
            ],
            'fine'=>['A short list of deliverables with one approver.','Internal tracking that clients never see.'],
            'breaks'=>['Clients editing the wrong row, or the whole sheet.','Linking each row to the right file and the right version.','Knowing who changed a status and why.'],
            'faq'=>[['Can we export to a spreadsheet?','Yes. Studio and Agency plans export every proof, version and approval to CSV.']],
        ],
    ];
}

function pft_for_topics(){
    return [
        'branding-studios'=>[
            'title'=>'Client portal for branding studios: logo and identity approvals',
            'meta'=>'Run logo rounds, identity systems and packaging approvals in one branded client portal. Pinned feedback per version and a clear record of sign-off.',
            'h1'=>'A client portal for branding studios',
            'photo'=>['moodboard.webp','Colorful sticky notes grouped on a moodboard during a branding workshop'],
            'lede'=>'Identity work moves through rounds: directions, refinements, the system, the files. Proofloft keeps every round on one page so the client always knows where things stand.',
            'pains'=>['Three directions sent as one PDF, and feedback mixing them up.','Stakeholders on the client side contradicting each other.','"Can we see the version from two weeks ago?"'],
            'flow'=>[['Directions','Upload each direction as its own proof so feedback never crosses over.'],['Refinement','Clients pin comments on the exact letterform or color they mean.'],['Sign-off','The approved version is recorded with a name and a date, ready for the guidelines.']],
            'faq'=>[['Can several people at the client review?','Yes. Invite as many client contacts as you like; they\'re free and see only their company\'s work.'],['Can we show a brand presentation as a PDF?','Yes. Upload PDFs up to 8 MB, or link to a hosted deck.']],
        ],
        'web-design-agencies'=>[
            'title'=>'Client portal for web design agencies: wireframe and design approvals',
            'meta'=>'Share wireframes, page designs and staging links with clients, collect pinned feedback and get approvals before you build. A client portal made for web agencies.',
            'h1'=>'A client portal for web design agencies',
            'photo'=>['wireframe.webp','A hand-drawn website wireframe in a notebook next to a green marker and a mouse'],
            'lede'=>'Web projects stall between design and build, waiting on a yes. Proofloft gives every wireframe, page design and staging link a clear owner, a due date and an approval.',
            'pains'=>['Feedback arriving after the page is already built.','Staging links shared in chat and lost.','Nobody sure which homepage design was signed off.'],
            'flow'=>[['Wireframes','Upload sketches or exports. Clients comment on structure before anything is designed.'],['Page designs','Each template is its own proof with numbered versions.'],['Staging links','Share a link as a version, so build review sits beside the design that was approved.']],
            'faq'=>[['Can clients comment on a live staging site?','Share the staging URL as a version. Clients comment in the thread, and pinned comments work on uploaded screenshots.']],
        ],
        'video-production'=>[
            'title'=>'Client portal for video production companies: cut and storyboard reviews',
            'meta'=>'Share storyboards, call sheets and rough cuts with clients, keep notes per cut, and record which cut was approved. A client portal built for video production.',
            'h1'=>'A client portal for video production companies',
            'photo'=>['filmset.webp','A small film crew setting up lights and a camera in a dining room'],
            'lede'=>'From treatment to final grade, video goes through more rounds than almost any creative work. Proofloft keeps each cut and its notes together, in order.',
            'pains'=>['Timecoded notes in five different emails.','Approving the rough cut, then reopening it at the fine cut.','Producers chasing sign-off before the deadline.'],
            'flow'=>[['Pre-production','Treatments, storyboards and call sheets as proofs the client approves.'],['Cuts','Share each cut as a link or an MP4 up to 8 MB, with notes attached to that cut.'],['Delivery','The approved cut is on record, with the name and date of the person who approved it.']],
            'faq'=>[['Can we upload full-length video?','Uploads are capped at 8 MB to keep the portal fast. Share longer cuts as a link to your video host; the notes still live in Proofloft.']],
        ],
        'marketing-agencies'=>[
            'title'=>'Client portal for marketing agencies: campaign asset approvals',
            'meta'=>'Get social posts, ads, emails and landing pages approved faster. One client portal for every campaign asset, with roles, alerts and an approval audit trail.',
            'h1'=>'A client portal for marketing agencies',
            'photo'=>['whiteboard.webp','A designer sketching a campaign plan across a large whiteboard'],
            'lede'=>'Campaigns mean volume: dozens of assets, several approvers and fixed launch dates. Proofloft turns that into a dashboard of what\'s waiting, what\'s late and what\'s approved.',
            'pains'=>['Fifty assets and no idea which ones are signed off.','Legal, brand and product all approving in different places.','Launch dates slipping on one late approval.'],
            'flow'=>[['Plan','One project per campaign, one proof per asset, each with a due date.'],['Review','Clients approve or ask for changes; overdue items surface on the dashboard.'],['Report','Export every approval to CSV for the client\'s records.']],
            'faq'=>[['Can approvals be audited later?','Every approval records the version, the person and the time. Studio and Agency plans export it all to CSV.']],
        ],
    ];
}
