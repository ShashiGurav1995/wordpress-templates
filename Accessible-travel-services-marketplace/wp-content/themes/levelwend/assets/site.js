/* Levelwend front end. Every feature works without this file; it adds the access profile, saved and
   compared services, the live booking quote and the motion. */
(() => {
    'use strict';
    const $ = (s, root = document) => root.querySelector(s);
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];
    const LVW = window.LVW || {features: {}, units: {}};
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const store = {
        get(key, fallback) {
            try { return JSON.parse(localStorage.getItem('levelwend:' + key)) ?? fallback; } catch { return fallback; }
        },
        set(key, value) {
            try { localStorage.setItem('levelwend:' + key, JSON.stringify(value)); } catch { /* private mode */ }
        },
    };
    const money = n => '£' + (Number.isInteger(n) ? n.toLocaleString('en-GB') : n.toLocaleString('en-GB', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    const isoDay = s => new Date(s + 'T00:00:00Z');
    const addDays = (s, n) => { const d = isoDay(s); d.setUTCDate(d.getUTCDate() + n); return d.toISOString().slice(0, 10); };
    const dayLabel = s => isoDay(s).toLocaleDateString('en-GB', {weekday: 'short', day: 'numeric', month: 'short', timeZone: 'UTC'});

    /* Navigation */
    const toggle = $('#toggle'), nav = $('#nav');
    if (toggle && nav) {
        const close = () => { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); };
        toggle.addEventListener('click', () => {
            const open = !nav.classList.contains('open');
            nav.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', String(open));
            if (open) nav.querySelector('a')?.focus();
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { close(); toggle.focus(); } });
        document.addEventListener('click', e => { if (!nav.contains(e.target) && !toggle.contains(e.target)) close(); });
    }

    /* Confirmations and auto-submitting selects */
    document.addEventListener('submit', e => {
        const msg = e.submitter?.dataset.confirm || e.target.dataset.confirm;
        if (msg && !confirm(msg)) e.preventDefault();
    });
    $$('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.requestSubmit ? el.form.requestSubmit() : el.form.submit()));

    /* Access-needs popover in the hero search */
    $$('[data-needs-pop]').forEach(pop => {
        const label = $('[data-needs-label]', pop);
        const update = () => {
            const ticked = $$('input:checked', pop).map(i => LVW.features[i.value] || i.value);
            label.textContent = ticked.length === 0 ? 'Any' : ticked.length === 1 ? ticked[0] : ticked.length + ' needs';
        };
        pop.addEventListener('change', update);
        document.addEventListener('click', e => { if (pop.open && !pop.contains(e.target)) pop.open = false; });
        pop.addEventListener('keydown', e => { if (e.key === 'Escape' && pop.open) { pop.open = false; $('summary', pop).focus(); } });
        const profile = store.get('profile', {needs: [], width: 0});
        $$('input', pop).forEach(i => { i.checked = profile.needs.includes(i.value); });
        update();
    });

    /* Filter sheet on small screens */
    const filters = $('#filters'), openFilters = $('#open-filters');
    if (filters && openFilters) {
        const setOpen = open => {
            filters.classList.toggle('open', open);
            document.body.classList.toggle('sheet-open', open);
            openFilters.setAttribute('aria-expanded', String(open));
            if (open) $('[data-close]', filters).focus(); else openFilters.focus();
        };
        openFilters.addEventListener('click', () => setOpen(true));
        $('[data-close]', filters).addEventListener('click', () => setOpen(false));
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && filters.classList.contains('open')) setOpen(false); });
        document.addEventListener('click', e => { if (filters.classList.contains('open') && e.target === document.body) setOpen(false); });
    }

    /* Saved services */
    let saved = store.get('saved', []).map(Number);
    const savedLink = $('.saved-link');
    const renderSaved = () => {
        $$('[data-save]').forEach(b => b.setAttribute('aria-pressed', String(saved.includes(+b.dataset.save))));
        if (savedLink) {
            if (saved.length) savedLink.dataset.n = saved.length; else delete savedLink.dataset.n;
            savedLink.setAttribute('aria-label', 'Saved services' + (saved.length ? ', ' + saved.length : ''));
        }
        const list = $('.saved-list');
        if (list) {
            let shown = 0;
            $$('.card', list).forEach(c => { const on = saved.includes(+c.dataset.id); c.hidden = !on; shown += on; });
            $('.empty', list).hidden = shown > 0;
        }
    };
    document.addEventListener('click', e => {
        const b = e.target.closest('[data-save]');
        if (!b) return;
        const id = +b.dataset.save;
        saved = saved.includes(id) ? saved.filter(x => x !== id) : [...saved, id];
        store.set('saved', saved);
        renderSaved();
    });
    renderSaved();

    /* Compare tray: up to three services */
    let compare = store.get('compare', []).filter(x => x && x.id);
    const tray = $('#compare-tray');
    const renderCompare = note => {
        $$('[data-compare]').forEach(b => b.setAttribute('aria-pressed', String(compare.some(x => x.id === +b.dataset.compare))));
        if (!tray) return;
        tray.hidden = compare.length === 0;
        document.body.classList.toggle('tray-open', compare.length > 0);
        const items = $('#tray-items');
        items.replaceChildren(...compare.map(x => {
            const div = document.createElement('div');
            div.className = 'tray-item';
            const img = document.createElement('img');
            img.src = x.img; img.alt = ''; img.width = 52; img.height = 40;
            const span = document.createElement('span');
            span.textContent = x.title;
            const rm = document.createElement('button');
            rm.type = 'button'; rm.dataset.uncompare = x.id;
            rm.setAttribute('aria-label', 'Remove ' + x.title + ' from comparison');
            rm.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';
            div.append(img, span, rm);
            return div;
        }));
        const go = $('#tray-go');
        go.href = LVW.compare + (LVW.compare.includes('?') ? '&' : '?') + 'ids=' + compare.map(x => x.id).join(',');
        const ready = compare.length >= 2;
        go.setAttribute('aria-disabled', String(!ready));
        $('#tray-text').textContent = note || (ready ? compare.length + ' services ready to compare.' : 'Choose one more service to compare.');
    };
    document.addEventListener('click', e => {
        const add = e.target.closest('[data-compare]');
        const rm = e.target.closest('[data-uncompare]');
        if (add) {
            const id = +add.dataset.compare;
            if (compare.some(x => x.id === id)) compare = compare.filter(x => x.id !== id);
            else if (compare.length >= 3) { renderCompare('You can compare up to three. Remove one first.'); return; }
            else compare.push({id, title: add.dataset.title, img: add.dataset.img});
        } else if (rm) compare = compare.filter(x => x.id !== +rm.dataset.uncompare);
        else if (e.target.closest('#tray-clear')) compare = [];
        else if (e.target.closest('#tray-go[aria-disabled=true]')) { e.preventDefault(); return; }
        else return;
        store.set('compare', compare);
        renderCompare();
    });
    renderCompare();

    /* Count-ups and scroll reveals */
    const countUp = el => {
        const target = parseFloat(el.dataset.count);
        const decimals = +(el.dataset.decimals || 0);
        if (still || !isFinite(target) || target === 0) return;
        const start = performance.now(), dur = 900;
        const frame = t => {
            const k = Math.min(1, (t - start) / dur), eased = 1 - Math.pow(1 - k, 3);
            el.textContent = (target * eased).toFixed(decimals);
            if (k < 1) requestAnimationFrame(frame);
        };
        requestAnimationFrame(frame);
    };
    const reveal = el => {
        el.classList.add('in');
        $$('[data-count]', el).forEach(countUp);
        if (el.matches('[data-count]')) countUp(el);
    };
    const watched = $$('[data-reveal], [data-count]:not([data-reveal] [data-count])');
    if ('IntersectionObserver' in window && !still) {
        const io = new IntersectionObserver(entries => entries.forEach(en => {
            if (en.isIntersecting) { reveal(en.target); io.unobserve(en.target); }
        }), {rootMargin: '0px 0px -8% 0px', threshold: .12});
        watched.forEach(el => io.observe(el));
    } else watched.forEach(el => el.classList.add('in'));

    /* Hero: the door-width label counts up once the rider reaches the door */
    const doorCount = $('[data-count-to]');
    if (doorCount && !still) {
        const target = +doorCount.dataset.countTo;
        doorCount.textContent = '0';
        setTimeout(() => {
            const start = performance.now();
            const frame = t => {
                const k = Math.min(1, (t - start) / 800);
                doorCount.textContent = Math.round(target * (1 - Math.pow(1 - k, 3)));
                if (k < 1) requestAnimationFrame(frame);
            };
            requestAnimationFrame(frame);
        }, 3100);
    }

    /* Access profile: needs plus wheelchair width, matched against every service */
    const profile = store.get('profile', {needs: [], width: 0});
    const fits = (features, door, p = profile) => p.needs.every(n => features.includes(n)) && (!p.width || !door || door >= p.width);
    const missing = (features, door, p = profile) => {
        const out = p.needs.filter(n => !features.includes(n)).map(n => LVW.features[n] || n);
        if (p.width && door && door < p.width) out.push('a ' + door + ' cm door, narrower than your ' + p.width + ' cm');
        return out;
    };
    const hasProfile = p => p.needs.length > 0 || p.width > 0;

    const finder = $('#fit');
    if (finder) {
        const data = JSON.parse($('#fit-data').textContent);
        const width = $('#fit-width'), out = $('#fit-width-out'), count = $('#fit-count');
        const ring = $('.ring-wrap'), link = $('#fit-link');
        const chips = $$('.need', finder);
        chips.forEach(c => c.setAttribute('aria-pressed', String(profile.needs.includes(c.dataset.need))));
        width.value = profile.width || 0;
        const update = () => {
            const w = +width.value >= 40 ? +width.value : 0;
            const p = {needs: chips.filter(c => c.getAttribute('aria-pressed') === 'true').map(c => c.dataset.need), width: w};
            out.textContent = w ? w + ' cm' : 'No wheelchair';
            width.setAttribute('aria-valuetext', w ? w + ' centimetres' : 'No wheelchair');
            const ok = data.filter(s => fits(s.f, s.d, p));
            const ids = new Set(ok.map(s => s.id));
            $$('#fit-thumbs li').forEach(li => li.classList.toggle('off', !ids.has(+li.dataset.id)));
            count.textContent = ok.length;
            const pct = data.length ? ok.length / data.length * 100 : 0;
            ring.style.setProperty('--p', pct.toFixed(1));
            ring.classList.toggle('low', pct < 34);
            const q = new URLSearchParams();
            if (p.needs.length) q.set('needs', p.needs.join(','));
            if (w) q.set('width', w);
            link.href = link.dataset.base + (q.toString() ? (link.dataset.base.includes('?') ? '&' : '?') + q : '');
            Object.assign(profile, p);
            store.set('profile', p);
        };
        chips.forEach(c => c.addEventListener('click', () => { c.setAttribute('aria-pressed', String(c.getAttribute('aria-pressed') !== 'true')); update(); }));
        width.addEventListener('input', update);
        update();
    }

    /* Mark cards and the service page against the profile */
    const markFit = () => {
        if (!hasProfile(profile)) return;
        $$('.card[data-features]').forEach(card => {
            const badge = $('.fit-badge', card);
            if (!badge) return;
            const f = card.dataset.features ? card.dataset.features.split(',') : [], d = +card.dataset.door;
            const miss = missing(f, d);
            badge.hidden = false;
            badge.className = 'fit-badge ' + (miss.length ? 'miss' : 'ok');
            badge.textContent = miss.length ? 'Doesn’t list: ' + miss.join(', ') : '✓ Fits your access profile';
        });
        const svc = $('.service[data-features]'), note = $('[data-fit-note]');
        if (svc && note) {
            const miss = missing(svc.dataset.features ? svc.dataset.features.split(',') : [], +svc.dataset.door);
            note.hidden = false;
            note.className = 'fit-note ' + (miss.length ? 'miss' : 'ok');
            note.textContent = miss.length ? 'Check before booking. This service doesn’t list: ' + miss.join(', ') + '.' : '✓ This service lists everything in your access profile.';
        }
    };
    if (!finder) markFit();

    const apply = $('[data-apply-profile]');
    if (apply && hasProfile(profile)) {
        const q = new URLSearchParams(location.search);
        if (!q.get('needs') && !q.get('width') && !q.getAll('needs[]').length) {
            apply.hidden = false;
            apply.addEventListener('click', () => {
                if (profile.needs.length) q.set('needs', profile.needs.join(','));
                if (profile.width) q.set('width', profile.width);
                location.search = q.toString();
            });
        }
    }

    /* The account access-profile form is the source of truth for signed-in travellers */
    const needsForm = $('[data-needs-form]');
    if (needsForm) {
        const sync = () => store.set('profile', {
            needs: $$('input[name="needs[]"]:checked', needsForm).map(i => i.value),
            width: (w => w >= 40 && w <= 120 ? w : 0)(+needsForm.elements.width.value || 0),
        });
        sync();
        needsForm.addEventListener('submit', sync);
    }

    /* Booking card: calendar, quantity and a live total */
    const book = $('#book-form');
    if (book) {
        const price = +book.dataset.price, unit = book.dataset.unit, range = book.dataset.range === '1';
        const free = JSON.parse(book.dataset.free || '{}');
        const date = book.elements.date, qty = book.elements.qty;
        const submit = $('#book-submit');
        const flat = unit === 'trip' || unit === 'plan';
        const word = n => n === 1 ? book.dataset.word : book.dataset.words;
        const stepButtons = $$('[data-step]', book);
        const days = $$('.calendar .day');
        let lastTotal = null;

        const span = () => {
            if (!date.value) return [];
            const n = range ? Math.max(1, +qty.value || 1) : 1;
            return Array.from({length: n}, (_, i) => addDays(date.value, i));
        };
        const problem = () => {
            const n = +qty.value || 1;
            if (qty.type === 'number' && (n < +qty.min || n > +qty.max)) return 'Choose between ' + qty.min + ' and ' + qty.max + '.';
            for (const d of span()) {
                if (!(d in free)) continue; // beyond the calendar shown; the server checks it
                if (free[d] < 0) return range ? dayLabel(d) + ' isn’t open. Every ' + (unit === 'night' ? 'night of your stay' : 'day of your hire') + ' needs to be.' : dayLabel(d) + ' isn’t open. Choose an open date.';
                const need = unit === 'person' ? n : 1;
                if (free[d] < need) return free[d] ? 'Only ' + free[d] + (unit === 'person' ? ' place' + (free[d] > 1 ? 's' : '') : '') + ' left on ' + dayLabel(d) + '.' : dayLabel(d) + ' is fully booked.';
            }
            return '';
        };
        const update = () => {
            const n = Math.max(1, +qty.value || 1);
            const total = flat ? price : price * n;
            $('#q-line').textContent = flat ? money(price) + ' per ' + word(1) : money(price) + ' × ' + n + ' ' + word(n);
            $('#q-sub').textContent = money(total);
            const s = span();
            $('#q-span').textContent = !s.length ? '' : unit === 'night' ? dayLabel(s[0]) + ' to ' + dayLabel(addDays(s[s.length - 1], 1)) + ' (check-out)'
                : range && s.length > 1 ? dayLabel(s[0]) + ' to ' + dayLabel(s[s.length - 1]) : dayLabel(s[0]);
            const totalEl = $('#q-total');
            totalEl.textContent = money(total);
            if (lastTotal !== null && lastTotal !== total && !still) { totalEl.classList.remove('bump'); void totalEl.offsetWidth; totalEl.classList.add('bump'); }
            lastTotal = total;
            const warn = $('#q-warn'), msg = problem();
            warn.hidden = !msg;
            warn.textContent = msg;
            if (submit) submit.disabled = !!msg;
            stepButtons.forEach(b => { b.disabled = (+b.dataset.step < 0 && n <= +qty.min) || (+b.dataset.step > 0 && n >= +qty.max); });
            const inSpan = new Set(s);
            days.forEach(d => {
                d.setAttribute('aria-pressed', String(d.dataset.day === date.value));
                d.classList.toggle('in-span', range && inSpan.has(d.dataset.day) && d.dataset.day !== date.value);
            });
        };
        days.forEach(d => d.addEventListener('click', () => {
            date.value = d.dataset.day;
            update();
            if (matchMedia('(max-width: 1080px)').matches) $('#book').scrollIntoView({behavior: still ? 'auto' : 'smooth', block: 'start'});
        }));
        stepButtons.forEach(b => b.addEventListener('click', () => {
            qty.value = Math.min(+qty.max, Math.max(+qty.min, (+qty.value || 1) + +b.dataset.step));
            update();
        }));
        book.addEventListener('input', update);
        update();
    }

    const askToggle = $('[data-toggle-ask]'), askForm = $('#ask-form');
    if (askToggle && askForm) {
        const open = () => {
            askForm.hidden = false;
            askToggle.setAttribute('aria-expanded', 'true');
            (askForm.querySelector('textarea') || askForm.querySelector('a'))?.focus();
        };
        askToggle.addEventListener('click', () => {
            if (askForm.hidden) open();
            else { askForm.hidden = true; askToggle.setAttribute('aria-expanded', 'false'); }
        });
        $$('[data-open-ask]').forEach(a => a.addEventListener('click', e => {
            e.preventDefault();
            $('#ask').scrollIntoView({behavior: still ? 'auto' : 'smooth', block: 'center'});
            open();
        }));
    }

    const jump = $('[data-jump]'), bookCard = $('#book');
    if (jump && bookCard && 'IntersectionObserver' in window) {
        new IntersectionObserver(([en]) => jump.classList.toggle('show', !en.isIntersecting && en.boundingClientRect.top > 0), {threshold: 0})
            .observe(bookCard);
    }

    /* Provider service form: show only the fields that apply to the chosen unit */
    const svcForm = $('[data-service-form]');
    if (svcForm) {
        const select = $('[data-unit-select]', svcForm);
        const update = () => {
            const unit = select.selectedOptions[0]?.dataset.unit || 'night';
            $$('[data-units]', svcForm).forEach(el => {
                const on = el.dataset.units.split(' ').includes(unit);
                el.hidden = !on;
                $$('input, select, textarea', el).forEach(i => { i.disabled = !on; });
                if (el.matches('input, select, textarea')) el.disabled = !on;
            });
            const u = LVW.units[unit];
            if (u) {
                $$('[data-unit-word]', svcForm).forEach(s => { s.textContent = u[0]; });
                $$('[data-cap-word]', svcForm).forEach(s => { s.textContent = u[2]; });
            }
        };
        select.addEventListener('change', update);
        update();
    }

    /* Earnings estimate on the provider guide */
    const cPrice = $('#c-price'), cUnits = $('#c-units');
    if (cPrice && cUnits) {
        const update = () => {
            $('#o-price').textContent = money(+cPrice.value);
            $('#o-units').textContent = cUnits.value;
            $('#c-total').textContent = money(+cPrice.value * +cUnits.value);
        };
        cPrice.addEventListener('input', update);
        cUnits.addEventListener('input', update);
        update();
    }
})();
