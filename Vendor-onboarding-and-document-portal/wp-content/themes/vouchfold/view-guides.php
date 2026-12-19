<?php defined('ABSPATH') || exit;
$key=vft_view()==='guide'?vft_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Guides</p>
        <h1 class="h-page" data-words><?=vft_words('Vendor onboarding guides and *free tools*')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Plain answers for the owner, bookkeeper or office manager who sets up vendors alongside everything else. Each guide comes with a tool you can use right away.</p>
    </div>
</section>
<section class="wrap guide-cards big" data-stagger>
    <?php foreach(VF_GUIDES as $slug=>$g):?>
    <a class="g-card fold" href="<?=esc_url(vf_url('guides/'.$slug))?>">
        <span class="g-ico"><?=vft_icon($g['icon'],22)?></span>
        <b><?=esc_html($g['title'])?></b>
        <small><?=esc_html($g['desc'])?></small>
        <span class="link-arrow">Read the guide<?=vft_icon('arrow-right',16)?></span>
    </a>
    <?php endforeach?>
</section>
<?php return; endif;
$g=VF_GUIDES[$key];
$sources=VF_GUIDE_SOURCES[$key]??[];
?>
<article class="guide">
    <header class="page-hero">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(vf_url('guides'))?>">Guides</a><?=vft_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page" data-words><?=vft_words($g['title'])?></h1>
            <p class="lead" data-reveal style="--d:.3s"><?=esc_html($g['desc'])?></p>
            <p class="updated" data-reveal style="--d:.4s"><?=vft_icon('history',15)?>Updated <?=esc_html(get_the_modified_date('F Y'))?></p>
        </div>
    </header>
    <div class="wrap narrow prose">
<?php if($key==='vendor-onboarding-checklist'):?>
        <div class="tool checklist-tool" data-checklist data-reveal>
            <div class="tool-in">
                <p class="tool-h">What kind of vendor?</p>
                <div class="seg" role="radiogroup" aria-label="Vendor type">
                    <?php foreach(VF_PACKETS as $k=>$p):?>
                    <label><input type="radio" name="ck_type" value="<?=esc_attr($k)?>" data-items="<?=esc_attr(implode(',',$p['items']))?>" <?=checked($k,'supplier',false)?>><span><?=esc_html($p['name'])?></span></label>
                    <?php endforeach?>
                </div>
                <p class="tool-h">Documents and agreements</p>
                <div class="ck-items">
                    <?php foreach(VF_DOC_TYPES as $k=>$t):?>
                    <label class="ck"><input type="checkbox" value="<?=esc_attr($k)?>" data-ck="<?=esc_attr($t['label'])?>" data-hint="<?=esc_attr($t['hint'])?>" data-exp="<?=$t['expires']?1:0?>"<?=in_array($k,VF_PACKETS['supplier']['items'],true)?' checked':''?>><span><?=vft_icon($t['icon'],16)?><?=esc_html($t['label'])?><?php if($t['expires']):?><em>expires</em><?php endif?></span></label>
                    <?php endforeach?>
                </div>
            </div>
            <div class="tool-out">
                <div class="ck-list" data-ck-out tabindex="0" aria-live="polite"></div>
                <button type="button" class="btn primary" data-copy="[data-ck-out]"><?=vft_icon('copy',17)?><span>Copy the checklist</span></button>
            </div>
        </div>
        <h2>What to collect before the first payment</h2>
        <p>A vendor file has two halves: who the vendor is and how to pay them, and the documents that prove they can do the work. Get both before the first purchase order, not after the first invoice.</p>
        <h3>1. Company and payment details</h3>
        <ul>
            <li><b>Legal name and any trade name (DBA).</b> The legal name is what goes on tax forms. It should match the W-9 exactly.</li>
            <li><b>Type of business.</b> LLC, corporation, partnership or sole proprietor. It affects whether you send a 1099 (see the <a href="<?=esc_url(vf_url('guides/w9-and-1099'))?>">W-9 and 1099 guide</a>).</li>
            <li><b>Address, phone and the email for remittance advice.</b> Remittance should go to accounts receivable, not the salesperson.</li>
            <li><b>Bank details.</b> The bank name, the nine-digit routing number and the account number, backed up by a bank letter or voided check. A routing number has a built-in check digit, so a typo can usually be caught before the first payment fails.</li>
        </ul>
        <h3>2. Documents</h3>
        <ul>
            <li><b>Form W-9</b> from US vendors, or <b>Form W-8BEN or W-8BEN-E</b> from vendors outside the US.</li>
            <li><b>Certificate of insurance</b> for anyone who comes on site, handles your goods or could cause damage. See <a href="<?=esc_url(vf_url('guides/certificate-of-insurance'))?>">how to check one</a>.</li>
            <li><b>Licenses</b> for regulated trades, such as electricians, plumbers and pest control.</li>
            <li><b>Industry documents</b>, like a food safety certificate for food suppliers, a safety program for on-site crews or a security questionnaire for software that will see your data.</li>
            <li><b>Agreements</b>: an NDA, a supplier code of conduct or your standard terms, signed by someone who can sign for the vendor.</li>
        </ul>
        <h2>Protect the bank details</h2>
        <p>Fake "we've changed banks" emails are one of the most common ways small businesses lose money. The FBI's advice is to confirm requests for new vendors and changes to vendor payment information by phone, using a number you already had, not one from the email, and to have a second person sign off.</p>
        <p>In Vouchfold, a vendor's details lock once they send them for review, so changing a bank account means your team reopens the setup. Only the last four digits of the account and taxpayer ID are kept, and whoever invited a vendor can't also give the final approval.</p>
        <h2>Keep it short</h2>
        <p>Every extra item slows the vendor down. Ask for what you will actually check, mark the rest optional, and use a different checklist for each kind of vendor instead of one long list for everyone.</p>
<?php elseif($key==='w9-and-1099'):?>
        <div class="tool nec-tool" data-nec data-reveal>
            <div class="tool-in">
                <label>Year the payments were made<select data-n-year><option value="2025">2025</option><option value="2026" selected>2026</option></select></label>
                <label>Total paid to this vendor that year<span class="money"><span>$</span><input type="number" min="0" step="50" value="1500" data-n-paid inputmode="decimal"></span></label>
                <label>What the vendor is<select data-n-kind>
                    <option value="person">Sole proprietor, freelancer or single-member LLC</option>
                    <option value="partnership">Partnership or multi-member LLC</option>
                    <option value="corp">Corporation (C or S)</option>
                    <option value="lawyer">Law firm, paid for legal services</option>
                </select></label>
                <label>Paid for<select data-n-for><option value="services">Services</option><option value="goods">Goods only</option></select></label>
                <label class="check"><input type="checkbox" data-n-card> Paid only by credit card or a payment app</label>
            </div>
            <div class="tool-out">
                <p class="nec-answer" data-n-out aria-live="polite"></p>
                <p class="sub" data-n-why></p>
            </div>
        </div>
        <p class="small-note">A quick rule of thumb based on the IRS instructions for Form 1099-NEC, not tax advice. Check the instructions or ask your accountant for anything unusual.</p>
        <h2>When to ask for a W-9</h2>
        <p>Ask every US vendor for a Form W-9 before you pay them for the first time. It gives you their legal name, type of business, address and taxpayer identification number (TIN): an EIN for most businesses, or a Social Security number for some sole proprietors. You keep the W-9 on file. It isn't sent to the IRS.</p>
        <p>Getting it up front matters because chasing a W-9 in January, when the vendor has no reason to answer quickly, is much harder than asking before their first invoice is paid.</p>
        <h2>The 1099-NEC threshold went up for 2026</h2>
        <p>Form 1099-NEC reports nonemployee compensation, which is payment for services by someone who isn't your employee. The threshold depends on when you paid:</p>
        <div class="table-wrap" data-reveal><table class="plain">
            <thead><tr><th>Payments made in</th><th>File a 1099-NEC when you paid the vendor at least</th></tr></thead>
            <tbody>
                <tr><th scope="row">2025 (forms filed in early 2026)</th><td>$600</td></tr>
                <tr><th scope="row">2026 (forms filed in early 2027)</th><td>$2,000</td></tr>
                <tr><th scope="row">2027 and later</th><td>$2,000, adjusted for inflation each year</td></tr>
            </tbody>
        </table></div>
        <p>The change comes from section 70433 of Public Law 119-21, which raised the general reporting threshold in section 6041(a) of the tax code for payments made after December 31, 2025.</p>
        <h3>Who usually gets one</h3>
        <ul>
            <li><b>Usually yes:</b> sole proprietors, freelancers, single-member LLCs and partnerships paid for services.</li>
            <li><b>Usually no:</b> corporations, including S corporations. The big exception is legal services: payments to a law firm for legal work are reported even if the firm is a corporation.</li>
            <li><b>Not on a 1099-NEC:</b> payments for goods only, and payments made by credit card or a payment app, which the card company or payment app reports instead.</li>
        </ul>
        <p>Forms 1099-NEC go to the vendor and to the IRS by January 31.</p>
        <h2>If a vendor won't give you a TIN</h2>
        <p>If a vendor doesn't give you a taxpayer ID, you may have to start backup withholding: keeping back 24% of what you pay them and sending it to the IRS. Most vendors would rather fill in the form. Asking for the W-9 before the first payment avoids the argument.</p>
        <h2>Vendors outside the US</h2>
        <p>Foreign vendors don't fill in a W-9. A foreign individual gives you Form W-8BEN, and a foreign business gives you Form W-8BEN-E. Like the W-9, it stays in your files. A W-8BEN generally stays valid until the last day of the third calendar year after the year it was signed, unless something on it changes, so it needs renewing. That's why Vouchfold treats it as a document with an expiry date.</p>
        <h2>How Vouchfold helps</h2>
        <p>Every checklist can ask for a W-9 or W-8. Vendors upload it in their portal, the reviewer confirms it, and the vendor's tax ID type and last four digits go on their record. When it's time to file, export approved vendors with a "Track 1099" column for your accounting software.</p>
<?php elseif($key==='certificate-of-insurance'):?>
        <div class="tool coi-tool" data-coi data-reveal>
            <div class="tool-in">
                <label>Expiry date on the certificate<input type="date" value="<?=esc_attr(vf_now()->modify('+75 days')->format('Y-m-d'))?>" data-c-exp></label>
                <label>Ask for the renewal this many days ahead<input type="number" min="7" max="90" value="30" data-c-lead></label>
            </div>
            <div class="tool-out">
                <ol class="coi-plan" data-c-out aria-live="polite"></ol>
            </div>
        </div>
        <h2>What a certificate of insurance is</h2>
        <p>A certificate of insurance (COI) is a one-page summary of a vendor's insurance policies, issued by their insurance agent or broker. In the US, most use the ACORD 25 form, "Certificate of Liability Insurance". It says, in capital letters at the top, that it's issued for information only and gives the certificate holder no rights. It shows what the vendor had on the day it was issued; it doesn't change the policies.</p>
        <h2>Eight things to check</h2>
        <ol class="coi-checks">
            <li><b>The insured is your vendor.</b> The name should match the vendor's legal name on their W-9, not a parent company or a different business.</li>
            <li><b>The dates cover the work.</b> Each policy line has its own effective and expiry date. Note the earliest expiry; that's when you need a renewal.</li>
            <li><b>The right kinds of coverage.</b> General liability for most vendors; commercial auto for anyone driving to your sites; workers' compensation for anyone with employees on your premises; an umbrella policy if your contract asks for higher limits.</li>
            <li><b>Limits meet your requirement.</b> Compare "each occurrence" and "general aggregate" with what your contract or landlord requires.</li>
            <li><b>You are the certificate holder.</b> Your business name and address should be in the certificate holder box at the bottom left.</li>
            <li><b>Additional insured, if you need it.</b> If your contract requires you to be an additional insured, the certificate only reports it. The policy itself must include you, usually through an endorsement, so ask for a copy of the endorsement.</li>
            <li><b>Waiver of subrogation, if your contract asks for one.</b> It's a box on each policy line.</li>
            <li><b>The producer is real.</b> The producer is the agent or broker who issued it. If anything looks off, call the producer at a number you look up yourself and confirm the policy is active.</li>
        </ol>
        <h2>Keep it current</h2>
        <p>Most general liability policies renew once a year, so a certificate on file goes stale quietly. Use the planner above to set reminders, or let Vouchfold do it: when a reviewer approves a certificate, they confirm the expiry date. Vouchfold alerts your team before it runs out and, on Growth and Scale, emails the vendor a link to upload the renewal.</p>
<?php else:?>
        <div class="tool email-tool" data-mail data-reveal>
            <div class="tool-in">
                <label>Your business<input value="Juniper &amp; Rye" data-m="biz" maxlength="60"></label>
                <label>Vendor contact's first name<input value="Lena" data-m="name" maxlength="40"></label>
                <label>Your name<input value="Hannah" data-m="me" maxlength="40"></label>
                <label>Finish by<input type="date" value="<?=esc_attr(vf_now()->modify('+10 days')->format('Y-m-d'))?>" data-m="due"></label>
                <p class="tool-h">What you need</p>
                <div class="ck-items compact">
                    <?php foreach(['w9','coi','license','bank','nda','code'] as $k):?>
                    <label class="ck"><input type="checkbox" data-m-doc="<?=esc_attr(VF_DOC_TYPES[$k]['label'])?>"<?=in_array($k,['w9','coi','bank'],true)?' checked':''?>><span><?=esc_html(VF_DOC_TYPES[$k]['label'])?></span></label>
                    <?php endforeach?>
                </div>
                <label class="check"><input type="checkbox" data-m-kick checked> Offer a kickoff call</label>
            </div>
            <div class="tool-out">
                <div class="mail-preview" data-m-out tabindex="0" aria-live="polite"></div>
                <button type="button" class="btn primary" data-copy="[data-m-out]"><?=vft_icon('copy',17)?><span>Copy the email</span></button>
            </div>
        </div>
        <h2>What makes a good onboarding email</h2>
        <p>The vendor wants to get paid; you want their paperwork. A good first email makes it easy to say yes in one sitting.</p>
        <ul>
            <li><b>Say why in the first line.</b> "We're setting you up as a vendor so we can pay you" gets opened. "Vendor compliance documentation request" gets filed.</li>
            <li><b>List exactly what you need.</b> Name each document. "Insurance" is vague; "a certificate of insurance listing us as certificate holder" isn't.</li>
            <li><b>Give a date.</b> A specific day, tied to something real, like the first delivery or the first invoice.</li>
            <li><b>Never ask for bank details by email.</b> Email is where payment fraud starts. Send a secure link instead, and tell the vendor you'll never ask them to change bank details by email.</li>
            <li><b>Sign it as a person.</b> A name and a phone number get answers faster than a shared inbox.</li>
        </ul>
        <h2>Follow up without nagging</h2>
        <p>One reminder every few days, up to three, is plenty. Vouchfold sends these for you on Growth and Scale, every four days and no more than three times, and stops as soon as the vendor sends everything.</p>
<?php endif?>
        <?php if($sources):?>
        <aside class="sources">
            <h2>Sources</h2>
            <ul><?php foreach($sources as [$label,$url]):?><li><a href="<?=esc_url($url)?>" rel="noopener"><?=esc_html($label)?></a></li><?php endforeach?></ul>
            <p class="small-note">General information for US businesses, not tax, legal or insurance advice. Rules change, so check the source or ask your accountant, lawyer or broker before relying on it.</p>
        </aside>
        <?php endif?>
        <div class="guide-cta fold" data-reveal>
            <h2>Let Vouchfold collect it for you</h2>
            <p>One private link per vendor for details, documents, signatures and a kickoff call, with review and expiry reminders. Free for up to 15 vendors.</p>
            <a class="btn primary" href="<?=esc_url(vf_url('signup'))?>">Start free</a>
        </div>
        <nav class="more-guides" aria-label="More guides">
            <h2>More guides</h2>
            <?php foreach(VF_GUIDES as $slug=>$o): if($slug===$key)continue;?><a href="<?=esc_url(vf_url('guides/'.$slug))?>"><?=vft_icon($o['icon'],18)?><?=esc_html($o['title'])?></a><?php endforeach?>
        </nav>
    </div>
</article>
