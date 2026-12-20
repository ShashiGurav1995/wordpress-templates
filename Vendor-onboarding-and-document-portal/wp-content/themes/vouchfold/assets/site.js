/* Vouchfold: site-wide behaviour and motion. No dependencies. */
(() => {
'use strict';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
const wait = ms => new Promise(r => setTimeout(r, ms));
const ease = t => 1 - Math.pow(1 - t, 3);
const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
const io = (els, fn, opts) => {
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) { els.forEach(fn); return; }
    const o = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { fn(e.target); o.unobserve(e.target); } }), opts);
    els.forEach(el => o.observe(el));
};

/* Reveal on scroll. With reduced motion, everything is shown at once. */
$$('[data-stagger]').forEach(el => Array.from(el.children).forEach((c, i) => { if (!c.style.getPropertyValue('--i')) c.style.setProperty('--i', i); }));
const revealTargets = $$('[data-reveal],[data-words],[data-stagger],.ring,.mark');
const show = el => el.classList.add('in');
if (calm) revealTargets.forEach(show);
else io(revealTargets, show, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
const auth = $('.auth');
if (auth) requestAnimationFrame(() => auth.classList.add('in'));

/* Count-up numbers. */
const countUp = el => {
    const to = parseFloat(el.dataset.count);
    if (isNaN(to)) return;
    if (calm) { el.textContent = to; return; }
    const t0 = performance.now(), dur = 1300;
    const step = now => {
        const p = Math.min(1, (now - t0) / dur);
        el.textContent = Math.round(to * ease(p));
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
};
io($$('[data-count]'), countUp, { threshold: 0.4 });

/* Header shadow and mobile menu. */
const head = $('[data-head]');
if (head) {
    const onScroll = () => head.classList.toggle('scrolled', scrollY > 8);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}
const menuBtn = $('[data-menu]');
if (menuBtn) {
    const nav = document.getElementById(menuBtn.getAttribute('aria-controls'));
    const setMenu = open => { menuBtn.setAttribute('aria-expanded', open); nav.classList.toggle('open', open); };
    menuBtn.addEventListener('click', () => setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { setMenu(false); menuBtn.focus(); } });
    document.addEventListener('click', e => { if (!head.contains(e.target)) setMenu(false); });
    $$('a', nav).forEach(a => a.addEventListener('click', () => setMenu(false)));
}

/* Hero: a vendor packet fills itself in, a reviewer approves it, and the seal stamps down. */
const hero = $('[data-hero]');
if (hero) {
    const items = $$('[data-pk]', hero);
    const ring = $('[data-hero-ring]', hero), pct = $('[data-hero-pct]', hero);
    const fly = $('[data-fly]', hero), cursor = $('[data-cursor]', hero);
    const approve = $('[data-approve]', hero), stamp = $('[data-stamp]', hero);
    const toast = $('[data-hero-toast]', hero), replay = $('[data-replay]', hero);
    const chips = $$('[data-chip]', hero);
    let running = false, shown = 0;
    const setPct = to => {
        const from = shown; shown = to;
        if (calm) { ring.style.setProperty('--p', to); pct.textContent = to; return; }
        const t0 = performance.now();
        const step = now => {
            const p = Math.min(1, (now - t0) / 600), v = Math.round(from + (to - from) * ease(p));
            ring.style.setProperty('--p', v); pct.textContent = v;
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    const reset = () => {
        items.forEach(i => i.dataset.s = '0');
        hero.classList.remove('approved', 'pressing');
        chips.forEach(c => c.classList.remove('on'));
        toast.classList.remove('on');
        shown = 0; ring.style.setProperty('--p', 0); pct.textContent = '0';
        replay.hidden = true;
    };
    const final = () => {
        items.forEach(i => i.dataset.s = '2');
        ring.style.setProperty('--p', 100); pct.textContent = '100';
        hero.classList.add('approved');
        chips.forEach(c => c.classList.add('on'));
        toast.classList.add('on');
    };
    const flyTo = async el => {
        const s = hero.getBoundingClientRect(), r = el.getBoundingClientRect();
        fly.style.setProperty('--x', (r.right - s.left - 70) + 'px');
        fly.style.setProperty('--y', (r.top - s.top + 6) + 'px');
        fly.classList.remove('go'); void fly.offsetWidth; fly.classList.add('go');
        await wait(560);
    };
    const moveCursor = async (el, dx = 0.5, dy = 0.5) => {
        const s = hero.getBoundingClientRect(), r = el.getBoundingClientRect();
        cursor.style.translate = `${r.left - s.left + r.width * dx}px ${r.top - s.top + r.height * dy}px`;
        cursor.classList.add('on');
        await wait(700);
    };
    const play = async () => {
        if (running) return;
        running = true;
        reset();
        await wait(500);
        const steps = [18, 36, 55, 74, 100];
        for (const [i, it] of items.entries()) {
            if (it.classList.contains('sign')) it.dataset.s = '1';
            else if (i > 0) await flyTo(it);
            it.dataset.s = '1';
            setPct(steps[i]);
            await wait(it.classList.contains('sign') ? 1300 : 520);
        }
        chips[0] && chips[0].classList.add('on');
        await wait(500);
        for (const it of items) { it.dataset.s = '2'; await wait(170); }
        await moveCursor(approve, 0.55, 0.6);
        hero.classList.add('pressing');
        await wait(220);
        hero.classList.remove('pressing');
        hero.classList.add('approved');
        cursor.classList.remove('on');
        await wait(650);
        toast.classList.add('on');
        chips[1] && chips[1].classList.add('on');
        await wait(4200);
        replay.hidden = false;
        running = false;
    };
    replay.addEventListener('click', play);
    if (calm) { final(); replay.hidden = true; }
    else io([hero], play, { threshold: 0.35 });
}

/* Marquees pause when hidden; with reduced motion they become scrollable rows. */
$$('[data-marquee]').forEach(m => {
    if (calm) { m.classList.add('still'); return; }
    if ('IntersectionObserver' in window) new IntersectionObserver(es => m.classList.toggle('paused', !es[0].isIntersecting)).observe(m);
});

/* The old way: loose emails drift into a tidy folder. */
io($$('[data-mess]'), el => el.classList.add('sorted'), { threshold: 0.5 });

/* How it works: the phone follows the step in view. */
const phone = $('[data-phone]');
const steps = $$('[data-step]');
if (phone && steps.length) {
    const prog = $('[data-progress]');
    const setStage = n => {
        phone.dataset.stage = n;
        steps.forEach(s => s.classList.toggle('on', +s.dataset.step === n));
        if (prog) prog.style.setProperty('--p', n / steps.length * 100 + '%');
    };
    setStage(1);
    if ('IntersectionObserver' in window) {
        const sio = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) setStage(+e.target.dataset.step); }), { rootMargin: '-45% 0px -45% 0px' });
        steps.forEach(s => sio.observe(s));
    }
}

/* Routing tile: the digits check themselves one by one. */
$$('[data-routing]').forEach(el => {
    const digits = el.textContent.trim().split('');
    el.innerHTML = digits.map((d, i) => `<i style="--i:${i}">${esc(d)}</i>`).join('');
    io([el], () => el.parentElement.classList.add('on'), { threshold: 0.6 });
});

/* Kickoff tile: one slot gets picked, then another. */
$$('[data-slots]').forEach(box => {
    const s = $$('span', box);
    if (calm) { s[2].classList.add('pick'); return; }
    let i = 0, vis = false;
    const loop = async () => {
        while (vis) {
            s.forEach(x => x.classList.remove('pick'));
            s[i % s.length].classList.add('pick');
            i += 2;
            await wait(1800);
        }
    };
    if ('IntersectionObserver' in window) new IntersectionObserver(es => { const was = vis; vis = es[0].isIntersecting; if (vis && !was) loop(); }, { threshold: 0.4 }).observe(box);
});

/* Alerts tile: newest alert drops in at the top. */
$$('[data-feed]').forEach(list => {
    if (calm) return;
    let vis = false;
    const loop = async () => {
        while (vis) {
            await wait(2600);
            const last = list.lastElementChild;
            last.classList.add('drop');
            list.prepend(last);
            await wait(30);
            last.classList.remove('drop');
        }
    };
    if ('IntersectionObserver' in window) new IntersectionObserver(es => { const was = vis; vis = es[0].isIntersecting; if (vis && !was) loop(); }, { threshold: 0.4 }).observe(list);
});

/* CSV tile types itself out once. */
$$('pre[data-type]').forEach(pre => {
    if (calm) return;
    const text = pre.textContent;
    pre.style.minHeight = pre.getBoundingClientRect().height + 'px';
    pre.textContent = '';
    io([pre], async () => {
        pre.classList.add('typing');
        for (let i = 0; i <= text.length; i += 3) { pre.textContent = text.slice(0, i); await wait(14); }
        pre.textContent = text;
        pre.classList.remove('typing');
    }, { threshold: 0.6 });
});

/* Pointer effects: tilt, spotlight, magnetic buttons. Only for a mouse, and never with reduced motion. */
if (finePointer && !calm) {
    $$('[data-tilt]').forEach(el => {
        const wrap = el.parentElement;
        wrap.addEventListener('pointermove', e => {
            const r = wrap.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
            el.style.transform = `rotateY(${x * 6}deg) rotateX(${-y * 5}deg)`;
        });
        wrap.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });
    $$('.spot').forEach(el => el.addEventListener('pointermove', e => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', e.clientX - r.left + 'px');
        el.style.setProperty('--my', e.clientY - r.top + 'px');
    }));
    $$('.magnet').forEach(el => {
        el.addEventListener('pointermove', e => {
            const r = el.getBoundingClientRect();
            el.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.16}px,${(e.clientY - r.top - r.height / 2) * 0.26}px)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });
}

/* Parallax on the photos. */
const para = $$('[data-parallax]');
if (para.length && !calm) {
    let ticking = false;
    const update = () => {
        ticking = false;
        para.forEach(el => {
            const r = el.getBoundingClientRect();
            if (r.bottom < -200 || r.top > innerHeight + 200) return;
            el.style.translate = `0 ${((r.top + r.height / 2 - innerHeight / 2) * parseFloat(el.dataset.parallax)).toFixed(1)}px`;
        });
    };
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
}

/* Billing cycle: every toggle on the page stays in step, prices flip, plan forms submit the cycle. */
let cycle = 'month';
const calcEl = $('[data-price-calc]');
const setCycle = c => {
    cycle = c;
    $$('[data-cycle]').forEach(b => b.setAttribute('aria-pressed', b.dataset.cycle === c));
    $$('.price b[data-month]').forEach(b => {
        const span = $('span', b);
        if (!span) return;
        const v = c === 'year' ? b.dataset.year : b.dataset.month;
        if (calm) { span.textContent = v; return; }
        span.classList.add('flip');
        setTimeout(() => { span.textContent = v; span.classList.remove('flip'); }, 170);
    });
    $$('[data-cycle-note]').forEach(n => { n.textContent = c === 'year' ? 'billed yearly' : 'billed monthly'; });
    $$('[data-cycle-input]').forEach(i => { i.value = c; });
    if (calcEl) calc();
};
$$('[data-cycle]').forEach(b => b.addEventListener('click', () => setCycle(b.dataset.cycle)));

/* Which plan fits: the cheapest plan that holds the vendors, teammates and reminders asked for. */
function calc() {
    const plans = JSON.parse(calcEl.dataset.priceCalc);
    const vendors = +$('[data-calc-range="vendors"]', calcEl).value;
    const seats = +$('[data-calc-range="seats"]', calcEl).value;
    const remind = $('[data-calc-remind]', calcEl).checked;
    $('[data-calc-vendors]', calcEl).textContent = vendors >= 400 ? '400+' : vendors;
    $('[data-calc-seats]', calcEl).textContent = seats;
    const fits = Object.entries(plans).filter(([, p]) => (!p.vendors || vendors <= p.vendors) && seats <= p.seats && (!remind || p.reminders));
    const [key, p] = fits.length ? fits[0] : Object.entries(plans).pop();
    const per = cycle === 'year' ? p.year : p.month;
    const fmt = n => '$' + (Math.round(n * 100) / 100).toLocaleString('en-US', { minimumFractionDigits: n % 1 ? 2 : 0, maximumFractionDigits: 2 });
    const planEl = $('[data-calc-plan]', calcEl), total = $('[data-calc-total]', calcEl);
    if (planEl.textContent !== p.name && !calm) { planEl.classList.remove('bump'); void planEl.offsetWidth; planEl.classList.add('bump'); }
    planEl.textContent = p.name;
    total.textContent = per ? fmt(per) : '$0';
    $('[data-calc-note]', calcEl).textContent = !per ? 'free, for good' : (cycle === 'year' ? 'a month, ' + fmt(per * 12) + ' billed yearly' : 'a month, billed monthly');
    $('[data-calc-per]', calcEl).textContent = per ? 'About ' + fmt(per / vendors) + ' a vendor each month' : 'Vendors are always free';
    const why = [];
    if (key !== 'starter') {
        if (vendors > plans.starter.vendors) why.push('more than ' + plans.starter.vendors + ' vendors');
        if (seats > plans.starter.seats) why.push('more than ' + plans.starter.seats + ' teammates');
        if (remind) why.push('reminder emails');
    }
    $('[data-calc-why]', calcEl).textContent = why.length ? 'Because you want ' + why.join(', ') + '.' : '';
    calcEl.dataset.best = key;
}
if (calcEl) { calcEl.addEventListener('input', calc); calcEl.addEventListener('change', calc); calc(); }

/* Review filter with FLIP: cards glide to their new places. */
const scope = $('[data-filter-scope]');
if (scope) {
    const grid = $('[data-flip]', scope);
    const cards = $$('[data-ind]', grid);
    $$('[data-filter]', scope).forEach(btn => btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        $$('[data-filter]', scope).forEach(b => b.setAttribute('aria-pressed', b === btn));
        const first = new Map(cards.map(c => [c, c.getBoundingClientRect()]));
        const wasHidden = new Set(cards.filter(c => c.classList.contains('gone')));
        cards.forEach(c => { c.classList.toggle('gone', !!f && c.dataset.ind !== f); c.classList.add('in'); });
        if (calm || !grid.animate) return;
        cards.forEach(c => {
            if (c.classList.contains('gone')) return;
            const last = c.getBoundingClientRect();
            if (wasHidden.has(c)) { c.animate([{ opacity: 0, transform: 'scale(.92)' }, { opacity: 1, transform: 'none' }], { duration: 420, easing: 'cubic-bezier(.22,1,.36,1)' }); return; }
            const a = first.get(c);
            const dx = a.left - last.left, dy = a.top - last.top;
            if (dx || dy) c.animate([{ transform: `translate(${dx}px,${dy}px)` }, { transform: 'none' }], { duration: 520, easing: 'cubic-bezier(.22,1,.36,1)' });
        });
    }));
}

/* Day-then-time pickers (demo booking and kickoff calls): pick a day, see that day's times. */
$$('[data-booker]').forEach(booker => {
    const dayName = $('.day-chips input', booker)?.name, timeName = $('.times input', booker)?.name;
    if (!dayName) return;
    const sync = () => {
        const day = $(`input[name="${dayName}"]:checked`, booker);
        const d = day ? day.value : '';
        $$('.time-group', booker).forEach(g => g.classList.toggle('on', g.dataset.day === d));
        $$(`input[name="${timeName}"]`, booker).forEach(i => { if (i.dataset.for !== d) i.checked = false; });
    };
    $$(`input[name="${dayName}"]`, booker).forEach(i => i.addEventListener('change', sync));
    sync();
    booker.addEventListener('submit', e => {
        if (!$(`input[name="${timeName}"]:checked`, booker)) {
            e.preventDefault();
            const g = $('.time-group.on', booker) || $('.times', booker);
            g.scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'center' });
            g.animate && g.animate([{ transform: 'translateX(-6px)' }, { transform: 'translateX(6px)' }, { transform: 'none' }], { duration: 300 });
        }
    });
});

/* Guide tool: onboarding checklist builder. */
const ckTool = $('[data-checklist]');
if (ckTool) {
    const out = $('[data-ck-out]', ckTool);
    const boxes = $$('[data-ck]', ckTool);
    const render = () => {
        const on = boxes.filter(b => b.checked);
        out.innerHTML = '<h3>New vendor checklist</h3><ol><li><b>Company and payment details</b><span>Legal name, type of business, taxpayer ID, address, remittance email, bank name, routing and account number.</span></li>'
            + on.map(b => `<li><b>${esc(b.dataset.ck)}</b><span>${esc(b.dataset.hint)}${b.dataset.exp === '1' ? ' Note the expiry date.' : ''}</span></li>`).join('') + '</ol>';
        if (!calm) out.animate([{ opacity: .6 }, { opacity: 1 }], { duration: 220 });
    };
    $$('input[name="ck_type"]', ckTool).forEach(r => r.addEventListener('change', () => {
        const want = r.dataset.items.split(',');
        boxes.forEach(b => { b.checked = want.includes(b.value); });
        render();
    }));
    boxes.forEach(b => b.addEventListener('change', render));
    render();
}

/* Guide tool: does this vendor need a 1099-NEC? */
const nec = $('[data-nec]');
if (nec) {
    const g = k => $(`[data-n-${k}]`, nec);
    const run = () => {
        const year = +g('year').value, paid = Math.max(0, +g('paid').value || 0), kind = g('kind').value, what = g('for').value, card = g('card').checked;
        const limit = year >= 2026 ? 2000 : 600;
        let yes = false, why = '';
        if (card) why = 'Payments by card or payment app are reported by the card company or app on Form 1099-K, not by you.';
        else if (what === 'goods') why = 'Payments for goods alone don\'t go on a 1099-NEC.';
        else if (kind === 'corp') why = 'Corporations usually don\'t get a 1099-NEC for services. The exception is legal services.';
        else if (paid < limit) why = `You paid less than the $${limit.toLocaleString('en-US')} threshold for ${year} payments.`;
        else { yes = true; why = `You paid at least $${limit.toLocaleString('en-US')} for services in ${year}${kind === 'lawyer' ? ', and legal services are reported even when the firm is a corporation' : ''}. File by January 31, ${year + 1}.`; }
        const out = g('out');
        out.textContent = yes ? 'Yes, file a 1099-NEC' : 'No 1099-NEC needed';
        out.classList.toggle('yes', yes);
        g('why').textContent = why + ' Either way, keep their W-9 on file.';
        if (!calm) { out.classList.remove('bump'); void out.offsetWidth; out.classList.add('bump'); }
    };
    nec.addEventListener('input', run); nec.addEventListener('change', run);
    run();
}

/* Guide tool: certificate of insurance renewal planner. */
const coi = $('[data-coi]');
if (coi) {
    const exp = $('[data-c-exp]', coi), lead = $('[data-c-lead]', coi), out = $('[data-c-out]', coi);
    const MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const DOW = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const fmt = d => DOW[d.getUTCDay()] + ' ' + MON[d.getUTCMonth()] + ' ' + d.getUTCDate() + ', ' + d.getUTCFullYear();
    const run = () => {
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(exp.value);
        if (!m) { out.innerHTML = '<li>Pick the expiry date.</li>'; return; }
        const e = new Date(Date.UTC(+m[1], +m[2] - 1, +m[3]));
        const n = Math.min(90, Math.max(7, +lead.value || 30));
        const at = k => new Date(e.getTime() - k * 86400000);
        const today = new Date(); const t = Date.UTC(today.getFullYear(), today.getMonth(), today.getDate());
        const rows = [[at(n), 'Ask the vendor for the renewed certificate'], [at(Math.round(n / 2)), 'Follow up if it hasn\'t arrived'], [at(7), 'Last call: tell the team who manages the work'], [e, 'Certificate expires. Pause new work until the renewal is in.']];
        out.innerHTML = rows.map(([d, txt]) => `<li class="${d.getTime() < t ? 'past' : ''}"><b>${fmt(d)}</b><span>${esc(txt)}</span></li>`).join('');
        if (!calm) $$('li', out).forEach((li, i) => li.animate([{ opacity: 0, transform: 'translateX(-8px)' }, { opacity: 1, transform: 'none' }], { duration: 300, delay: i * 60, fill: 'backwards' }));
    };
    exp.addEventListener('input', run); lead.addEventListener('input', run);
    run();
}

/* Guide tool: onboarding email template. */
const mail = $('[data-mail]');
if (mail) {
    const out = $('[data-m-out]', mail);
    const val = k => ($(`[data-m="${k}"]`, mail).value || '').trim();
    const run = () => {
        const biz = val('biz') || 'our business', name = val('name') || 'there', me = val('me') || 'The team';
        const docs = $$('[data-m-doc]', mail).filter(c => c.checked).map(c => c.dataset.mDoc);
        const due = val('due');
        let dueTxt = '';
        if (due) { const [y, m, d] = due.split('-').map(Number); dueTxt = new Date(Date.UTC(y, m - 1, d)).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', timeZone: 'UTC' }); }
        const kick = $('[data-m-kick]', mail).checked;
        out.innerHTML = `<p><b>Subject:</b> Setting you up as a vendor with ${esc(biz)}</p><p>Hi ${esc(name)},</p>`
            + `<p>We're looking forward to working with you. Before your first order and payment, we need a few details and documents. It takes about ten minutes.</p>`
            + `<p>Please use this secure link to send them: [your portal link]</p>`
            + (docs.length ? `<p>What we need:</p><ul>${docs.map(d => `<li>${esc(d)}</li>`).join('')}<li>Your company details and the bank account for payments</li></ul>` : '')
            + (dueTxt ? `<p>Could you finish by ${esc(dueTxt)}?</p>` : '')
            + (kick ? `<p>You can also book a short kickoff call with us from the same page.</p>` : '')
            + `<p>We'll never ask you to change bank details by email. If you ever get an email like that from us, call me first.</p>`
            + `<p>Thanks,<br>${esc(me)}<br>${esc(biz)}</p>`;
    };
    mail.addEventListener('input', run); mail.addEventListener('change', run);
    run();
}

/* Copy helpers. data-copy is either text or a selector for an element whose text is copied. */
function copyText(text, btn) {
    const done = () => {
        const label = $('span', btn) || btn;
        const old = label.textContent;
        label.textContent = 'Copied';
        btn.classList.add('copied');
        setTimeout(() => { label.textContent = old; btn.classList.remove('copied'); }, 1800);
    };
    if (navigator.clipboard && isSecureContext) navigator.clipboard.writeText(text).then(done, () => fallback(text) && done());
    else if (fallback(text)) done();
}
function fallback(text) {
    const ta = document.createElement('textarea');
    ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    ta.remove();
    return ok;
}
document.addEventListener('click', e => {
    const b = e.target.closest('[data-copy]');
    if (!b) return;
    e.preventDefault();
    const v = b.dataset.copy;
    const target = v.startsWith('[') ? $(v) : null;
    copyText(target ? target.innerText : v, b);
});

/* Show or hide a password. */
$$('[data-pass-toggle]').forEach(b => b.addEventListener('click', () => {
    const inp = b.parentElement.querySelector('input');
    const showIt = inp.type === 'password';
    inp.type = showIt ? 'text' : 'password';
    b.setAttribute('aria-pressed', showIt);
    const sr = $('.sr', b);
    if (sr) sr.textContent = showIt ? 'Hide password' : 'Show password';
}));

/* Toasts close themselves. */
$$('[data-toast]').forEach(t => {
    const close = () => { t.classList.add('out'); setTimeout(() => t.remove(), 400); };
    const btn = $('[data-toast-close]', t);
    btn && btn.addEventListener('click', close);
    setTimeout(close, 6500);
    // Drop ?done= so a refresh doesn't show it again.
    if (history.replaceState && location.search.includes('done=')) {
        const u = new URL(location.href);
        u.searchParams.delete('done');
        history.replaceState(null, '', u.pathname + (u.search || '') + u.hash);
    }
});

/* Confirm before destructive actions; submit filters on change; stop double submits. */
document.addEventListener('submit', e => {
    const f = e.target.closest('form[data-confirm]');
    if (f && !confirm(f.dataset.confirm)) e.preventDefault();
});
$$('form[data-autosubmit]').forEach(f => f.addEventListener('change', () => f.requestSubmit ? f.requestSubmit() : f.submit()));
document.addEventListener('submit', e => {
    if (e.defaultPrevented) return;
    const f = e.target;
    if (f.method.toLowerCase() !== 'post') return;
    if (f.dataset.sent) { e.preventDefault(); return; }
    f.dataset.sent = '1';
    setTimeout(() => { delete f.dataset.sent; }, 4000);
});
})();
