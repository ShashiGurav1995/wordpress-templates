/* Dayglint: site-wide behaviour and motion. No dependencies. */
(() => {
'use strict';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
const wait = ms => new Promise(r => setTimeout(r, ms));
const ease = t => 1 - Math.pow(1 - t, 3);

/* Reveal on scroll. With reduced motion, everything is shown at once. */
$$('[data-stagger]').forEach(el => Array.from(el.children).forEach((c, i) => { if (!c.style.getPropertyValue('--i')) c.style.setProperty('--i', i); }));
const revealTargets = $$('[data-reveal],[data-words],[data-stagger],.rings,.month');
const show = el => el.classList.add('in');
if (calm || !('IntersectionObserver' in window)) revealTargets.forEach(show);
else {
    const io = new IntersectionObserver(entries => entries.forEach(e => { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealTargets.forEach(el => io.observe(el));
}
const auth = $('.auth');
if (auth) requestAnimationFrame(() => auth.classList.add('in'));

/* Count-up numbers. */
const countUp = el => {
    if (el.dataset.counted) return;
    el.dataset.counted = '1';
    const to = parseFloat(el.dataset.count);
    if (isNaN(to)) return;
    const dec = (el.dataset.count.split('.')[1] || '').length;
    if (calm) { el.textContent = to.toFixed(dec); return; }
    const t0 = performance.now(), dur = 1400;
    const step = now => {
        const p = Math.min(1, (now - t0) / dur);
        el.textContent = (to * ease(p)).toFixed(dec);
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
};
const counters = $$('[data-count]');
if (counters.length) {
    if (!('IntersectionObserver' in window)) counters.forEach(countUp);
    else {
        const cio = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { countUp(e.target); cio.unobserve(e.target); } }), { threshold: 0.4 });
        counters.forEach(c => cio.observe(c));
    }
}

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
    menuBtn.addEventListener('click', () => {
        const open = menuBtn.getAttribute('aria-expanded') !== 'true';
        menuBtn.setAttribute('aria-expanded', open);
        nav.classList.toggle('open', open);
    });
    const closeMenu = () => {
        menuBtn.setAttribute('aria-expanded', 'false');
        nav.classList.remove('open');
        $$('details',nav).forEach(d => d.open = false);
    };
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && nav.classList.contains('open') && !$('details[open]',nav)) {
            closeMenu();
            menuBtn.focus();
        }
    });
    document.addEventListener('click', e => { if (!head.contains(e.target)) closeMenu(); });
    head.addEventListener('focusout', e => { if (e.relatedTarget && !head.contains(e.relatedTarget)) closeMenu(); });
    $$('a', nav).forEach(a => a.addEventListener('click', closeMenu));
}

/* Browse a seven-day window of fictional shifts without touching a real workspace. */
const preview = $('[data-overview]');
if (preview) {
    const reset = $('[data-today]', preview);
    const week = $$('.preview-week button', preview);
    const people = $$('.preview-person', preview);
    const base = Date.parse(reset.dataset.today + 'T12:00:00Z');
    // Use UTC throughout to keep adjacent dates stable across daylight saving changes.
    const day = index => new Date(base + index * 86400000);
    const format = (index, options) => day(index).toLocaleDateString('en-US', { timeZone:'UTC', ...options });
    const short = index => format(index, {month:'short', day:'numeric'});
    const full = index => format(index, {weekday:'long', month:'long', day:'numeric'});
    let selected = 0, center = 0;
    const showDay = index => {
        selected = index;
        if (Math.abs(selected - center) > 3) center = selected;
        reset.textContent = format(selected, {month:'short',day:'numeric',year:'numeric'});
        $('[data-day-label]',preview).textContent = full(selected);
        week.forEach((btn,i) => {
            const date = center + i - 3;
            btn.setAttribute('aria-pressed',String(date === selected));
            btn.setAttribute('aria-label',full(date));
            $('span',btn).textContent = format(date,{weekday:'short'});
            $('b',btn).textContent = day(date).getUTCDate();
        });
        const cycle = [ ['in','9:02 AM'], ['in','8:45 AM'], ['vacation','2 days'], ['in','8:58 AM'], ['sick','1 day'], ['out','4:30 PM'], ['in','9:05 AM'] ];
        const away = ((Math.floor(selected / 2) + 2) % people.length + people.length) % people.length;
        people.forEach((row,i) => {
            let [state,detail] = cycle[((selected + i) % cycle.length + cycle.length) % cycle.length];
            if (i === away) [state,detail] = cycle[2];
            else if (state === 'vacation') [state,detail] = cycle[1];
            $('.roster-state',row).textContent = detail;
            $$('.roster-tags span',row).forEach(tag => tag.hidden = !tag.classList.contains('rs-' + state));
        });
        const start = Math.floor(selected / 2) * 2;
        $('[data-notice]',preview).textContent = $('b',people[away]).textContent + ' · ' + short(start) + ' – ' + short(start + 1);
        if (!calm) $('.roster',preview).animate([{opacity:.55,transform:'translateY(4px)'},{opacity:1,transform:'none'}],{duration:240});
    };
    week.forEach((btn,i) => btn.addEventListener('click',() => showDay(center + i - 3)));
    $$('[data-shift]',preview).forEach(btn => btn.addEventListener('click',() => showDay(selected + Number(btn.dataset.shift))));
    reset.addEventListener('click',() => { center = 0; showDay(0); });
}

/* How it works: the phone follows the step in view. */
const phone = $('[data-phone]');
const steps = $$('[data-step]');
if (phone && steps.length) {
    const prog = $('[data-progress]');
    const pnum = $('[data-phone-num]', phone);
    let counted = false;
    const setStage = n => {
        phone.dataset.stage = n;
        steps.forEach(s => s.classList.toggle('on', +s.dataset.step === n));
        if (prog) prog.style.setProperty('--p', n / steps.length * 100 + '%');
        if (n === 3 && pnum && !counted) {
            counted = true;
            let v = 15;
            const tick = () => { if (v > 13) { v--; pnum.textContent = v; setTimeout(tick, 380); } };
            calm ? (pnum.textContent = 13) : setTimeout(tick, 500);
        }
    };
    setStage(1);
    if ('IntersectionObserver' in window) {
        const sio = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) setStage(+e.target.dataset.step); }), { rootMargin: '-45% 0px -45% 0px' });
        steps.forEach(s => sio.observe(s));
    }
}

/* Pointer effects: tilt, spotlight, magnetic buttons. Only for a mouse, and never with reduced motion. */
if (finePointer && !calm) {
    $$('[data-tilt]').forEach(el => {
        const wrap = el.parentElement;
        wrap.addEventListener('pointermove', e => {
            const r = wrap.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
            el.style.transform = `rotateY(${x * 7}deg) rotateX(${-y * 6}deg)`;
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
            el.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.18}px,${(e.clientY - r.top - r.height / 2) * 0.28}px)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });
}

/* Parallax on the photo stack. */
const para = $$('[data-parallax]');
if (para.length && !calm) {
    let ticking = false;
    const update = () => {
        ticking = false;
        para.forEach(el => {
            const r = el.getBoundingClientRect();
            const off = (r.top + r.height / 2 - innerHeight / 2) * parseFloat(el.dataset.parallax);
            el.style.translate = `0 ${off.toFixed(1)}px`;
        });
    };
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
}

/* Clock faces show the real time; the kiosk teaser shows the real time too. */
const faces = $$('.clock-face').filter(f => !f.closest('.phone'));
const nowTimes = $$('[data-nowtime]');
if (faces.length || nowTimes.length) {
    const tick = () => {
        const d = new Date();
        const s = d.getSeconds(), m = d.getMinutes() + s / 60, h = (d.getHours() % 12) + m / 60;
        faces.forEach(f => { f.style.setProperty('--h', h * 30 + 'deg'); f.style.setProperty('--m', m * 6 + 'deg'); f.style.setProperty('--s', s * 6 + 'deg'); });
        nowTimes.forEach(t => { t.textContent = (d.getHours() % 12 || 12) + ':' + String(d.getMinutes()).padStart(2, '0'); });
    };
    tick();
    setInterval(tick, 1000);
}

/* Kiosk tile: someone taps their PIN. */
$$('[data-pinpad]').forEach(pad => {
    if (calm) { $$('.pin-dots i', pad).forEach(i => i.classList.add('on')); pad.classList.add('ok'); return; }
    const dots = $$('.pin-dots i', pad);
    let busy = false, visible = false;
    const loop = async () => {
        if (busy || !visible) return;
        busy = true;
        for (const [i, k] of ['4', '8', '2', '6'].entries()) {
            const key = $(`[data-k="${k}"]`, pad);
            key && key.classList.add('press');
            dots[i] && dots[i].classList.add('on');
            await wait(180);
            key && key.classList.remove('press');
            await wait(170);
        }
        pad.classList.add('ok');
        await wait(2400);
        pad.classList.remove('ok');
        dots.forEach(d => d.classList.remove('on'));
        await wait(900);
        busy = false;
        loop();
    };
    new IntersectionObserver(es => { visible = es[0].isIntersecting; if (visible) loop(); }, { threshold: 0.5 }).observe(pad);
});

/* CSV tile types itself out once. */
$$('pre[data-type]').forEach(pre => {
    if (calm) return;
    const text = pre.textContent;
    const box = pre.getBoundingClientRect();
    pre.style.minHeight = box.height + 'px';
    pre.textContent = '';
    const io = new IntersectionObserver(async es => {
        if (!es[0].isIntersecting) return;
        io.disconnect();
        pre.classList.add('typing');
        for (let i = 0; i <= text.length; i += 2) { pre.textContent = text.slice(0, i); await wait(16); }
        pre.textContent = text;
        pre.classList.remove('typing');
    }, { threshold: 0.6 });
    io.observe(pre);
});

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

/* Price calculator on the pricing page. */
function calc() {
    const plans = JSON.parse(calcEl.dataset.priceCalc);
    const range = $('[data-calc-range]', calcEl);
    const n = +range.value;
    $('[data-calc-people]', calcEl).textContent = n;
    let best = '';
    Object.entries(plans).forEach(([k, p]) => {
        const box = $(`[data-plan="${k}"]`, calcEl);
        const total = $('[data-calc-total]', box), note = $('[data-calc-note]', box);
        const fits = n <= p.people;
        box.classList.toggle('na', !fits);
        if (!fits) { total.textContent = '—'; note.textContent = 'up to ' + p.people + ' people'; return; }
        if (!best) best = k;
        const per = cycle === 'year' ? p.year : p.month;
        const month = per * n;
        total.textContent = month ? '$' + (Math.round(month * 100) / 100).toLocaleString('en-US', { minimumFractionDigits: month % 1 ? 2 : 0, maximumFractionDigits: 2 }) : '$0';
        note.textContent = !month ? 'free, for good' : (cycle === 'year' ? 'a month, $' + (Math.round(month * 12 * 100) / 100).toLocaleString('en-US') + ' billed yearly' : 'a month');
    });
    $$('[data-plan]', calcEl).forEach(b => b.classList.toggle('best', b.dataset.plan === best));
}
if (calcEl) { $('[data-calc-range]', calcEl).addEventListener('input', calc); calc(); }

/* Review filter with FLIP: cards glide to their new places. */
const scope = $('[data-filter-scope]');
if (scope) {
    const grid = $('[data-flip]', scope);
    const cards = $$('.q-card', grid);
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

/* Demo booking: pick a day, see that day's times. */
const booker = $('[data-booker]');
if (booker) {
    const sync = () => {
        const day = $('input[name="demo_date"]:checked', booker);
        const d = day ? day.value : '';
        $$('.time-group', booker).forEach(g => g.classList.toggle('on', g.dataset.day === d));
        $$('input[name="demo_time"]', booker).forEach(i => { if (i.dataset.for !== d) i.checked = false; });
    };
    $$('input[name="demo_date"]', booker).forEach(i => i.addEventListener('change', sync));
    sync();
    booker.addEventListener('submit', e => {
        if (!$('input[name="demo_time"]:checked', booker)) {
            e.preventDefault();
            const g = $('.time-group.on', booker) || $('.times', booker);
            g.scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'center' });
            g.animate && g.animate([{ transform: 'translateX(-6px)' }, { transform: 'translateX(6px)' }, { transform: 'none' }], { duration: 300 });
        }
    });
}

/* PTO accrual calculator. */
const acc = $('[data-accrual]');
if (acc) {
    const days = $('[data-a-days]', acc), hours = $('[data-a-hours]', acc), freq = $('[data-a-freq]', acc);
    const out = $('[data-a-out]', acc), yr = $('[data-a-year]', acc), hr = $('[data-a-hourly]', acc);
    const run = () => {
        const d = Math.max(0, +days.value || 0), h = Math.max(0, +hours.value || 0), f = Math.max(1, +freq.value || 26);
        const year = d * h;
        out.textContent = (year / f).toFixed(2);
        yr.textContent = +year.toFixed(2);
        hr.textContent = (year / 2080).toFixed(4);
        if (!calm) { out.classList.remove('bump'); void out.offsetWidth; out.classList.add('bump'); setTimeout(() => out.classList.remove('bump'), 250); }
    };
    [days, hours, freq].forEach(i => i.addEventListener('input', run));
    run();
}

/* Leave policy builder. */
const pol = $('[data-policy]');
if (pol) {
    $$('[data-p]', pol).forEach(inp => inp.addEventListener('input', () => {
        const v = inp.value.trim() || (inp.type === 'number' ? '0' : 'Your business');
        $$(`[data-v="${inp.dataset.p}"]`, pol).forEach(s => {
            s.textContent = v;
            if (!calm) { s.classList.add('flash'); setTimeout(() => s.classList.remove('flash'), 450); }
        });
    }));
    const btn = $('[data-copy-policy]', pol);
    btn && btn.addEventListener('click', () => copyText($('[data-policy-text]', pol).innerText, btn));
}

/* Copy helpers. */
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
    if (b) { e.preventDefault(); copyText(b.dataset.copy, b); }
});
$$('[data-select]').forEach(i => i.addEventListener('focus', () => i.select()));

/* Show or hide a password. */
$$('[data-pass-toggle]').forEach(b => b.addEventListener('click', () => {
    const inp = b.parentElement.querySelector('input');
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    b.setAttribute('aria-pressed', show);
    const sr = $('.sr', b);
    if (sr) sr.textContent = show ? 'Hide password' : 'Show password';
}));

/* Toasts close themselves. */
$$('[data-toast]').forEach(t => {
    const close = () => { t.classList.add('out'); setTimeout(() => t.remove(), 400); };
    const btn = $('[data-toast-close]', t);
    btn && btn.addEventListener('click', close);
    if (!t.classList.contains('bad')) setTimeout(close, 6000);
    // Drop ?done= so a refresh doesn't show it again.
    if (history.replaceState && location.search.includes('done=')) {
        const u = new URL(location.href);
        u.searchParams.delete('done');
        history.replaceState(null, '', u.pathname + (u.search || '') + u.hash);
    }
});

/* App side menu on small screens. */
const sideBtn = $('[data-side-toggle]'), side = $('[data-side]');
if (sideBtn && side) {
    const set = open => { side.classList.toggle('open', open); document.body.classList.toggle('side-open', open); sideBtn.setAttribute('aria-expanded', open); };
    sideBtn.addEventListener('click', () => set(!side.classList.contains('open')));
    document.addEventListener('click', e => { if (side.classList.contains('open') && !side.contains(e.target) && !sideBtn.contains(e.target)) set(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
}

/* Popovers built on <details>: close on outside click or Escape. */
document.addEventListener('click', e => {
    $$('details[open].bell, details[open].row-edit, details[open].nav-drop').forEach(d => { if (!d.contains(e.target)) d.open = false; });
});
document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    $$('details[open].bell, details[open].row-edit, details[open].nav-drop').forEach(d => { d.open = false; $('summary', d).focus(); });
});

/* Confirm before destructive actions; submit filters on change. */
document.addEventListener('submit', e => {
    const f = e.target.closest('form[data-confirm]');
    if (f && !confirm(f.dataset.confirm)) e.preventDefault();
});
$$('form[data-autosubmit]').forEach(f => f.addEventListener('change', () => f.requestSubmit ? f.requestSubmit() : f.submit()));

/* Forms: stop double submits. */
document.addEventListener('submit', e => {
    if (e.defaultPrevented) return;
    const f = e.target;
    if (f.method.toLowerCase() !== 'post') return;
    if (f.dataset.sent) { e.preventDefault(); return; }
    f.dataset.sent = '1';
    setTimeout(() => { delete f.dataset.sent; }, 4000);
});
})();
