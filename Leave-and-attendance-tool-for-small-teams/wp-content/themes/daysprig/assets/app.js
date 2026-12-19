/* Daysprig app: live request preview, running clock timers and the kiosk keypad. */
(() => {
'use strict';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Running shift timers: start from the server's figure and count up. */
const timers = $$('[data-clocktimer]');
if (timers.length) {
    const t0 = Date.now();
    const base = timers.map(t => { const m = t.textContent.match(/(\d+)h\s*(\d+)m/); return m ? +m[1] * 60 + +m[2] : 0; });
    const fmt = m => Math.floor(m / 60) + 'h ' + String(m % 60).padStart(2, '0') + 'm';
    setInterval(() => {
        const add = Math.floor((Date.now() - t0) / 60000);
        timers.forEach((t, i) => { t.textContent = fmt(base[i] + add); });
    }, 15000);
}

/* Leave request: days, balance after, holidays skipped and who else is off, as you type. */
const form = $('[data-reqform]');
if (form) {
    const cfg = JSON.parse(form.dataset.reqform);
    const DOW = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const from = $('[data-rf-from]', form), to = $('[data-rf-to]', form), forSel = $('[data-rf-for]', form);
    const halfWrap = $('[data-rf-halfwrap]', form), halfNote = $('[data-rf-halfnote]', form);
    const out = k => $(`[data-rf-${k}]`, form);
    const parse = s => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || ''); return m ? new Date(Date.UTC(+m[1], +m[2] - 1, +m[3])) : null; };
    const key = d => d.toISOString().slice(0, 10);
    const label = d => DOW[d.getUTCDay()] + ', ' + MON[d.getUTCMonth()] + ' ' + d.getUTCDate();
    const short = s => { const d = parse(s); return d ? MON[d.getUTCMonth()] + ' ' + d.getUTCDate() : ''; };
    const isWork = d => cfg.workDays.includes(DOW[d.getUTCDay()]) && !cfg.holidays[key(d)];
    const n = v => (Math.round(v * 10) / 10).toString();
    const daysLabel = v => n(v) + (Math.abs(v) === 1 ? ' day' : ' days');
    const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    let lastDays = null;

    const run = () => {
        const who = forSel ? +forSel.value : cfg.me;
        const typeEl = $('input[name="leave_type"]:checked', form);
        const type = typeEl ? typeEl.value : '';
        const t = cfg.types[type] || { label: 'Leave', approval: true, color: '#1F6B4A' };
        let a = parse(from.value), b = parse(to.value);
        if (a && (!b || b < a)) { b = a; to.value = from.value; }
        if (a) to.min = from.value;
        const single = a && b && key(a) === key(b);
        // Half days only make sense for one day.
        halfWrap.classList.toggle('disabled', !single);
        if (!single) { const full = $('input[name="half_day"][value=""]', halfWrap); if (full) full.checked = true; }
        halfNote.hidden = !!single;
        const half = ($('input[name="half_day"]:checked', halfWrap) || {}).value || '';
        const notes = [];
        let days = 0;
        const hols = [];
        const workKeys = [];
        if (a && b) {
            for (let d = new Date(a); d <= b; d.setUTCDate(d.getUTCDate() + 1)) {
                const k = key(d);
                if (cfg.holidays[k]) hols.push(cfg.holidays[k] + ' (' + short(k) + ')');
                if (isWork(d)) { days++; workKeys.push(k); }
            }
            if (single && half && days) days = 0.5;
        }
        const year = a ? a.getUTCFullYear() : new Date().getFullYear();
        const yearBal = ((cfg.balances[who] || {})[year]) || null;
        // Balance on each type card for the chosen person and year.
        $$('[data-tc-bal]', form).forEach(s => {
            const v = yearBal ? yearBal[s.dataset.tcBal] : undefined;
            s.textContent = v === null ? 'No limit' : (v === undefined ? '' : daysLabel(v) + ' available');
        });
        const daysEl = out('days');
        daysEl.textContent = a ? n(days) : '–';
        out('dayslabel').textContent = days === 1 ? 'working day' : 'working days';
        if (lastDays !== null && lastDays !== days && !calm) { daysEl.classList.remove('bump'); void daysEl.offsetWidth; daysEl.classList.add('bump'); setTimeout(() => daysEl.classList.remove('bump'), 250); }
        lastDays = days;
        out('range').textContent = a ? (single ? label(a) + (half ? (half === 'am' ? ', morning' : ', afternoon') : '') : label(a) + ' to ' + label(b)) : 'Pick your dates';

        const avail = yearBal ? yearBal[type] : undefined;
        const balWrap = out('balwrap'), meter = out('meter'), after = out('after');
        balWrap.style.setProperty('--c', t.color);
        meter.style.setProperty('--c', t.color);
        if (avail === null || avail === undefined) {
            out('avail').textContent = avail === null ? 'No limit' : '–';
            after.textContent = avail === null ? 'No limit' : '–';
            after.classList.remove('neg');
            meter.style.setProperty('--p', '0%');
            meter.classList.remove('over');
        } else {
            const left = avail - days;
            out('avail').textContent = daysLabel(avail);
            after.textContent = daysLabel(left);
            after.classList.toggle('neg', left < 0);
            meter.style.setProperty('--p', Math.min(100, avail > 0 ? days / avail * 100 : (days ? 100 : 0)) + '%');
            meter.classList.toggle('over', left < 0);
            if (left < 0) notes.push(['bad', 'That\'s ' + daysLabel(-left) + ' more ' + t.label.toLowerCase() + ' than is available. Pick fewer days or another type.']);
        }
        if (a && b && a.getUTCFullYear() !== b.getUTCFullYear()) notes.push(['bad', 'A request can\'t run into a new year. Split it into two requests.']);
        if (a && !days) notes.push(['warn', 'Those dates are all days off or holidays, so there\'s nothing to request.']);
        if (hols.length) notes.push(['', 'Skips ' + hols.join(', ') + '.']);
        if (who !== cfg.me) notes.push(['', 'You\'re logging this for someone else, so it\'s approved straight away and they get an alert.']);
        else if (!t.approval) notes.push(['', t.label + ' doesn\'t need approval. It\'s logged as soon as you send it.']);

        // Everyone else off on those working days, and the coverage rule.
        const othersEl = out('others');
        const overlap = a && b ? cfg.others.filter(o => o.start <= key(b) && o.end >= key(a)) : [];
        const mine = overlap.filter(o => o.who === who);
        if (mine.length) notes.push(['bad', (who === cfg.me ? 'You already have' : 'They already have') + ' leave between ' + short(mine[0].start) + ' and ' + short(mine[0].end) + '.']);
        const rest = overlap.filter(o => o.who !== who);
        if (cfg.maxOff > 0 && rest.length) {
            const busy = workKeys.filter(k => new Set(rest.filter(o => o.state === 'approved' && o.start <= k && o.end >= k).map(o => o.who)).size >= cfg.maxOff);
            if (busy.length) notes.push(['warn', 'Your coverage limit of ' + cfg.maxOff + ' off at once is already reached on ' + busy.slice(0, 3).map(short).join(', ') + (busy.length > 3 ? '…' : '') + '. An approver will need to override it.']);
        }
        othersEl.innerHTML = rest.length ? rest.slice(0, 6).map(o => {
            const tt = cfg.types[o.type] || { label: 'Leave', color: '#69737F' };
            return `<li style="--c:${esc(tt.color)}"><i></i><span>${esc(o.name)} · ${esc(tt.label)} <em>${esc(short(o.start))}${o.end !== o.start ? '–' + esc(short(o.end)) : ''}${o.state === 'pending' ? ', pending' : ''}</em></span></li>`;
        }).join('') + (rest.length > 6 ? `<li class="muted">and ${rest.length - 6} more</li>` : '') : '<li class="muted">Nobody yet.</li>';
        out('notes').innerHTML = notes.map(([c, txt]) => `<li class="${c}">${esc(txt)}</li>`).join('');
        const sub = $('[data-rf-submit] span', form);
        if (sub && !form.querySelector('input[name="leave_id"]')) sub.textContent = who !== cfg.me || !t.approval ? 'Log leave' : 'Send request';
    };
    form.addEventListener('input', run);
    form.addEventListener('change', run);
    run();
}

/* Kiosk: tap four digits, it submits itself. */
const kiosk = $('[data-kiosk]');
if (kiosk) {
    const pad = $('[data-kpad]', kiosk);
    const pin = pad && $('[data-kpin]', pad);
    const dots = pad ? $$('.k-dots i', pad) : [];
    const paint = () => dots.forEach((d, i) => d.classList.toggle('on', i < pin.value.length));
    const press = k => {
        if (!pin || pad.dataset.busy) return;
        if (k === 'clear') pin.value = '';
        else if (k === 'back') pin.value = pin.value.slice(0, -1);
        else if (/^\d$/.test(k) && pin.value.length < 4) pin.value += k;
        paint();
        if (pin.value.length === 4) {
            pad.dataset.busy = '1';
            setTimeout(() => pad.requestSubmit ? pad.requestSubmit() : pad.submit(), calm ? 0 : 220);
        }
    };
    if (pad) {
        $$('[data-key]', pad).forEach(b => b.addEventListener('click', () => {
            press(b.dataset.key);
            if (!calm) { b.classList.add('press'); setTimeout(() => b.classList.remove('press'), 140); }
        }));
        document.addEventListener('keydown', e => {
            if (/^\d$/.test(e.key)) press(e.key);
            else if (e.key === 'Backspace') press('back');
            else if (e.key === 'Escape') press('clear');
        });
        if ($('.k-err', kiosk)) { const k = $('.k-dots', pad); k.classList.add('bad'); setTimeout(() => k.classList.remove('bad'), 600); }
    }
    // After a greeting, go back to a clean keypad for the next person.
    if ($('[data-kmsg]', kiosk)) setTimeout(() => location.replace(location.pathname), 7000);
    // The clock keeps time from the server's reading, so it shows the workplace's time zone.
    const clock = $('[data-kclock]', kiosk);
    if (clock) {
        const m = clock.textContent.trim().match(/(\d+):(\d+)\s*(am|pm)/i);
        if (m) {
            let start = (+m[1] % 12 + (m[3].toLowerCase() === 'pm' ? 12 : 0)) * 60 + +m[2];
            const t0 = Date.now(), sec0 = new Date().getSeconds();
            const draw = () => {
                const mins = (start + Math.floor((Date.now() - t0) / 1000 + sec0) / 60 | 0) % 1440;
                const h = Math.floor(mins / 60), mm = mins % 60;
                clock.innerHTML = (h % 12 || 12) + ':' + String(mm).padStart(2, '0') + '<small>' + (h < 12 ? 'am' : 'pm') + '</small>';
            };
            setInterval(draw, 5000);
        }
    }
}
})();
