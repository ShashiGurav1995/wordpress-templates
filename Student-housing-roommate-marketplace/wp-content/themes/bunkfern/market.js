(() => {
  'use strict';
  const one = (s, el = document) => el.querySelector(s);
  const all = (s, el = document) => Array.from(el.querySelectorAll(s));
  const motion = matchMedia('(prefers-reduced-motion: no-preference)');
  const ease = 'cubic-bezier(.2,.8,.2,1)';
  const animate = (node, frames, duration, delay = 0) => motion.matches && node.animate ? node.animate(frames, {duration, delay, easing: ease, fill: 'backwards'}) : null;
  const money = n => '$' + Math.round(n).toLocaleString('en-US');
  const store = {
    get(key, fallback) { try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; } },
    set(key, val) { try { localStorage.setItem(key, JSON.stringify(val)); return true; } catch { return false; } }
  };
  const base = (one('.brand')?.pathname || '/');
  let toastTimer;
  const toast = msg => {
    const box = one('.toast');
    if (!box) return;
    box.textContent = msg;
    box.hidden = false;
    box.classList.remove('show');
    void box.offsetWidth;
    box.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { box.classList.remove('show'); setTimeout(() => box.hidden = true, 300); }, 2600);
  };

  /* Header: menu and scrolled state */
  const menu = one('.hamburger'), nav = one('#menu'), top = one('.top');
  const closeMenu = () => { nav?.classList.remove('open'); menu?.setAttribute('aria-expanded', 'false'); };
  menu?.addEventListener('click', () => menu.setAttribute('aria-expanded', nav.classList.toggle('open')));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
  nav?.addEventListener('click', e => { if (e.target.closest('a')) closeMenu(); });
  const onScroll = () => top?.classList.toggle('scrolled', scrollY > 8);
  addEventListener('scroll', onScroll, {passive: true});
  onScroll();

  /* Scroll reveal with stagger, counters and bars */
  const countUp = el => {
    const target = parseFloat(el.dataset.count), dec = Number(el.dataset.decimals || 0);
    if (!motion.matches || !isFinite(target) || target === 0) return;
    const start = performance.now(), dur = 1100;
    const tick = now => {
      const t = Math.min(1, (now - start) / dur), v = target * (1 - Math.pow(1 - t, 3));
      el.textContent = v.toFixed(dec);
      if (t < 1) requestAnimationFrame(tick); else el.textContent = target.toFixed(dec);
    };
    requestAnimationFrame(tick);
  };
  const revealSel = '.step,.promise-grid article,.review,.guide-card,.hood,.facts>div,.flow-step,.timeline article,.stats>div,.kpis>div,.bar-row,.host-card,.score-board,.estimator,.earn-copy,.faq-list details,.safety,.perks li,.host-stats>div,.thread,.section-head';
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        const el = entry.target;
        io.unobserve(el);
        el.classList.add('in');
        all('[data-count]', el).concat(el.matches('[data-count]') ? [el] : []).forEach(countUp);
      }
    }, {threshold: .12, rootMargin: '0px 0px -40px 0px'});
    all(revealSel).forEach(el => {
      const i = Array.from(el.parentElement.children).indexOf(el);
      el.style.setProperty('--d', (i % 6) * 70 + 'ms');
      el.classList.add('reveal');
      io.observe(el);
    });
    all('.host-stats [data-count]').forEach(el => io.observe(el));
  } else all(revealSel).forEach(el => el.classList.add('in'));

  /* Saved rooms */
  const savedKey = 'bunkfern:saved:' + base;
  let saved = store.get(savedKey, []).map(String);
  const savedCount = () => {
    const c = one('.saved-link .count');
    if (c) { c.hidden = !saved.length; c.textContent = saved.length; }
    all('.saved-total').forEach(el => el.textContent = saved.length);
  };
  savedCount();
  let refresh = () => {};
  all('[data-save]').forEach(btn => btn.setAttribute('aria-pressed', saved.includes(btn.dataset.save)));
  document.addEventListener('click', e => {
    const btn = e.target.closest('[data-save]');
    if (!btn) return;
    e.preventDefault();
    const id = btn.dataset.save, add = !saved.includes(id);
    const next = add ? [...saved, id] : saved.filter(x => x !== id);
    if (!store.set(savedKey, next)) { toast('Device storage is turned off'); return; }
    saved = next;
    all('[data-save="' + id + '"]').forEach(b => b.setAttribute('aria-pressed', add));
    if (add) { btn.classList.remove('pop'); void btn.offsetWidth; btn.classList.add('pop'); }
    toast(add ? 'Saved to your shortlist' : 'Removed from saved rooms');
    savedCount();
    refresh();
    compareRows();
  });

  /* Vibe match */
  const vibeKey = 'bunkfern:vibe:' + base;
  let vibe = store.get(vibeKey, null);
  if (!Array.isArray(vibe) || new URLSearchParams(location.search).get('notice') === 'profile') vibe = (document.body.dataset.habits || '').split(',').filter(Boolean);
  if (new URLSearchParams(location.search).get('notice') === 'profile') store.set(vibeKey, vibe);
  const matchOf = habits => {
    if (!vibe.length) return null;
    const h = (habits || '').split(',');
    return Math.round(vibe.filter(v => h.includes(v)).length / vibe.length * 100);
  };
  const paintVibe = () => {
    all('[data-vibe]').forEach(b => b.setAttribute('aria-pressed', vibe.includes(b.dataset.vibe)));
    all('.card').forEach(card => {
      const m = matchOf(card.dataset.habits), badge = one('.match', card);
      card.dataset.match = m ?? -1;
      if (!badge) return;
      badge.hidden = m === null;
      if (m !== null) { badge.style.setProperty('--p', m); one('b', badge).textContent = m + '%'; badge.setAttribute('title', m + '% vibe match'); }
    });
    const house = one('.household');
    if (house) {
      const m = matchOf(house.dataset.habits), meter = one('.match-meter', house);
      all('[data-habit]', house).forEach(c => c.classList.toggle('hit', vibe.includes(c.dataset.habit)));
      meter.hidden = m === null;
      one('.vibe-hint', house).hidden = m !== null;
      if (m !== null) { one('.ring', meter).style.setProperty('--p', m); one('b', meter).textContent = m + '%'; }
    }
    all('.compare-table tr[data-id]').forEach(row => { const m = matchOf(row.dataset.habits); one('.vibe-cell', row).textContent = m === null ? 'Set your vibe' : m + '%'; });
  };
  all('[data-vibe]').forEach(btn => btn.addEventListener('click', () => {
    const k = btn.dataset.vibe;
    vibe = vibe.includes(k) ? vibe.filter(x => x !== k) : [...vibe, k];
    store.set(vibeKey, vibe);
    paintVibe();
    if (!btn.closest('dialog')) refresh();
  }));
  paintVibe();

  /* Card photo cycling on hover */
  all('.card').forEach(card => {
    const imgs = all('.photo img', card), dots = all('.dots i', card);
    if (imgs.length < 2) return;
    let i = 0, timer;
    const show = n => { i = n % imgs.length; imgs.forEach((im, k) => im.classList.toggle('on', k === i)); dots.forEach((d, k) => d.classList.toggle('on', k === i)); };
    show(0);
    card.addEventListener('pointerenter', () => { if (motion.matches) timer = setInterval(() => show(i + 1), 1900); });
    card.addEventListener('pointerleave', () => { clearInterval(timer); show(0); });
  });

  /* Tabs with sliding indicator */
  all('[role=tablist]').forEach(list => {
    const tabs = all('[role=tab]', list), ink = one('i', list);
    const place = tab => { if (ink) { ink.style.setProperty('--x', tab.offsetLeft + 'px'); ink.style.setProperty('--w', tab.offsetWidth + 'px'); } };
    const select = (tab, focus) => {
      tabs.forEach(t => {
        const on = t === tab, panel = document.getElementById(t.getAttribute('aria-controls'));
        t.setAttribute('aria-selected', on);
        t.tabIndex = on ? 0 : -1;
        if (panel) {
          panel.hidden = !on;
          if (on) animate(panel, [{opacity: 0, transform: 'translateY(10px)'}, {opacity: 1, transform: 'none'}], 380);
          if (on) all('.reveal', panel).forEach(el => el.classList.add('in'));
        }
      });
      place(tab);
      if (focus) tab.focus();
    };
    tabs.forEach((t, k) => {
      t.addEventListener('click', () => select(t));
      t.addEventListener('keydown', e => {
        const d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (d) { e.preventDefault(); select(tabs[(k + d + tabs.length) % tabs.length], true); }
      });
    });
    const current = tabs.find(t => t.getAttribute('aria-selected') === 'true') || tabs[0];
    tabs.forEach(t => t.tabIndex = t === current ? 0 : -1);
    requestAnimationFrame(() => place(current));
    addEventListener('resize', () => place(tabs.find(t => t.getAttribute('aria-selected') === 'true')));
  });

  /* Range outputs */
  const paintRange = r => {
    const out = one('output', r.closest('label'));
    if (!out) return;
    if (r.name === 'budget') out.textContent = Number(r.value) >= Number(r.max) ? 'Any' : money(r.value);
    else out.textContent = out.hasAttribute('data-money') ? money(r.value) : r.value;
    r.style.setProperty('--fill', ((r.value - r.min) / (r.max - r.min) * 100) + '%');
  };
  all('input[type=range]').forEach(r => { r.addEventListener('input', () => paintRange(r)); paintRange(r); });

  /* Host earnings estimator */
  const est = one('[data-estimate-out]');
  if (est) {
    let shown = 10800, anim;
    const calc = () => {
      const target = Number(one('[data-estimate=rent]').value) * Number(one('[data-estimate=months]').value);
      cancelAnimationFrame(anim);
      const from = shown, t0 = performance.now();
      const step = now => {
        const t = motion.matches ? Math.min(1, (now - t0) / 450) : 1;
        shown = from + (target - from) * (1 - Math.pow(1 - t, 3));
        est.textContent = money(shown);
        if (t < 1) anim = requestAnimationFrame(step);
      };
      anim = requestAnimationFrame(step);
    };
    all('[data-estimate]').forEach(r => r.addEventListener('input', calc));
  }

  const lightbox = one('.lightbox');
  if (lightbox) {
    const photos = all('.gallery img');
    const full = one('img', lightbox);
    let current = 0;
    const display = index => {
      current = (index + photos.length) % photos.length;
      full.src = photos[current].src;
      full.alt = photos[current].alt;
      one('.photo-count', lightbox).textContent = (current + 1) + ' of ' + photos.length;
      animate(full, [{opacity: .5}, {opacity: 1}], 260);
    };
    const show = index => { display(index); lightbox.showModal(); };
    photos.forEach((photo,i) => photo.closest('button').addEventListener('click', () => show(i)));
    one('.expand-photos').addEventListener('click', () => show(0));
    one('.close', lightbox).addEventListener('click', () => lightbox.close());
    one('.next', lightbox)?.addEventListener('click', () => display(current + 1));
    one('.prev', lightbox)?.addEventListener('click', () => display(current - 1));
    lightbox.addEventListener('keydown', e => {
      if (e.key === 'ArrowRight') display(current + 1);
      if (e.key === 'ArrowLeft') display(current - 1);
    });
    let startX;
    full.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, {passive:true});
    full.addEventListener('touchend', e => {
      const dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) display(current + (dx > 0 ? -1 : 1));
    });
  }

  /* Share */
  one('.share')?.addEventListener('click', async e => {
    const url = e.currentTarget.dataset.url;
    try {
      if (navigator.share) await navigator.share({title: document.title, url});
      else { await navigator.clipboard.writeText(url); toast('Link copied'); }
    } catch {}
  });

  /* Booking panel */
  const openEditor = () => {
    if (!['#introduce', '#list-room'].includes(location.hash)) return;
    const editor = document.getElementById(location.hash.slice(1));
    if (editor) { editor.open = true; editor.scrollIntoView(); }
  };
  addEventListener('hashchange', openEditor);
  openEditor();
  const booking = one('.booking');
  if (new URLSearchParams(location.search).has('ask')) one('#t-ask')?.click();
  if (booking) {
    const forms = all('.request-form', booking);
    const draftKey = 'bunkfern:draft:' + location.pathname;
    const fields = ['date', 'hour', 'format', 'movein', 'months', 'message'];
    try {
      if (!document.body.classList.contains('logged-in')) {
        forms.forEach(f => f.addEventListener('submit', () => {
          const d = {time: Date.now(), mode: f.elements.mode.value};
          fields.forEach(k => { if (f.elements[k]) d[k] = f.elements[k].value; });
          sessionStorage.setItem(draftKey, JSON.stringify(d));
        }));
      } else {
        const d = JSON.parse(sessionStorage.getItem(draftKey) || 'null');
        sessionStorage.removeItem(draftKey);
        const f = d && Date.now() - d.time < 15 * 60 * 1000 && forms.find(x => x.elements.mode.value === d.mode);
        if (f) {
          fields.forEach(k => {
            const el = f.elements[k];
            if (!el || d[k] == null) return;
            if (el instanceof RadioNodeList) all('input', f).filter(i => i.name === k).forEach(i => i.checked = i.value === d[k]);
            else el.value = d[k];
          });
          const panel = f.closest('[role=tabpanel]');
          one('[aria-controls="' + panel.id + '"]')?.click();
          booking.scrollIntoView({block: 'center'});
          toast('Check your request, then send it');
        }
      }
    } catch {}
    const view = forms.find(f => f.elements.mode.value === 'viewing');
    if (view) {
      const busy = JSON.parse(booking.dataset.busy || '{}'), {date, hour} = view.elements;
      const sync = () => {
        for (const o of hour.options) o.disabled = (busy[date.value] || []).includes(Number(o.value));
        if (!hour.value || hour.selectedOptions[0]?.disabled) hour.value = one('option:enabled', hour)?.value || '';
      };
      for (const o of date.options) o.disabled = Array.from(hour.options).every(h => (busy[o.value] || []).includes(Number(h.value)));
      if (!date.value || date.selectedOptions[0]?.disabled) date.value = one('option:enabled', date)?.value || '';
      if (!date.value) { view.hidden = true; view.insertAdjacentHTML('beforebegin', '<p class="notice soft">No viewing times in the next three weeks. Ask the host about other dates.</p>'); }
      date.addEventListener('change', sync);
      sync();
    }
    const res = forms.find(f => f.elements.mode.value === 'reserve');
    if (res) {
      const rent = Number(booking.dataset.rent);
      const update = () => {
        const m = Number(res.elements.months.value);
        one('[data-months]', res).textContent = m;
        const total = one('[data-total]', res);
        total.textContent = money(rent * m);
        animate(total, [{transform: 'scale(1.14)', color: '#245BFA'}, {transform: 'none'}], 380);
      };
      res.elements.months.addEventListener('change', update);
      update();
    }
  }
  one('.mobile-book a')?.addEventListener('click', e => { e.preventDefault(); one('#t-view')?.click(); one('#book').scrollIntoView({behavior: motion.matches ? 'smooth' : 'auto', block: 'start'}); });

  /* Inbox filter and reply box */
  const inbox = all('.inbox-filter button');
  inbox.forEach(b => b.addEventListener('click', () => {
    inbox.forEach(x => x.setAttribute('aria-pressed', x === b));
    all('.thread').forEach(t => t.hidden = !!b.dataset.kind && t.dataset.kind !== b.dataset.kind);
  }));
  all('.reply-form textarea').forEach(t => {
    const grow = () => { t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight, 180) + 'px'; };
    t.addEventListener('input', grow);
    t.addEventListener('keydown', e => { if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) t.form.requestSubmit(); });
  });
  all('.thread[open] .messages').forEach(m => m.scrollTop = m.scrollHeight);
  all('.thread').forEach(t => t.addEventListener('toggle', () => { if (t.open) { const m = one('.messages', t); m.scrollTop = m.scrollHeight; } }));

  /* Compare table */
  function compareRows() {
    const table = one('.compare-table');
    if (!table) return;
    let shown = 0;
    all('tr[data-id]', table).forEach(r => { r.hidden = !saved.includes(r.dataset.id); if (!r.hidden) shown++; });
    table.hidden = !shown;
    one('.compare-empty').hidden = !!shown;
  }
  compareRows();

  const people = one('.people');
  if (people) {
    const grid = one('.people-grid', people);
    const cards = all('.person', people);
    const fields = all('select', people);
    refresh = () => {
      const visible = cards.filter(c => {
        const d = c.dataset;
        const score = matchOf(d.habits);
        d.match = score ?? 0;
        one('.percent', c).textContent = score === null ? '' : score + '% match';
        all('[data-habit]', c).forEach(h => h.classList.toggle('hit', vibe.includes(h.dataset.habit)));
        c.hidden = fields.some(f => f.value && (f.name === 'budget'
          ? Number(d.budget) > Number(f.value) : d[f.name] !== f.value));
        return !c.hidden;
      });
      visible.sort((a,b) => b.dataset.match - a.dataset.match);
      visible.forEach((c,i) => {
        grid.append(c);
        animate(c, [{opacity:.5, transform:'translateY(8px)'}, {opacity:1, transform:'none'}], 340, Math.min(i,5)*40);
      });
      one('.person-count', people).textContent = visible.length + (visible.length === 1 ? ' result' : ' results');
      one('.people-empty').hidden = !!visible.length;
    };
    fields.forEach(f => f.addEventListener('change', refresh));
    one('[data-reset-people]').addEventListener('click', () => {
      fields.forEach(f => f.value = '');
      vibe = [];
      store.set(vibeKey, vibe);
      paintVibe();
      refresh();
    });
    refresh();
  }

  /* Directory filtering */
  const directory = one('.directory');
  if (!directory) return;
  const shortlist = directory.dataset.saved === '1';
  const dialog = one('#filters'), form = one('#filter-form'), grid = one('.cards', directory);
  const cards = all('.card', grid), types = all('[data-type]', directory), more = one('.more', directory);
  const search = one('.search');
  const url = new URL(location.href);
  const displayDate = () => {
    const date = search.elements.movein.valueAsDate;
    one('.move-value', search).textContent = date
      ? date.toLocaleDateString('en-US', {month:'short',day:'numeric',year:'numeric',timeZone:'UTC'})
      : 'Any date';
  };
  search?.elements.movein.addEventListener('change', displayDate);
  const syncSearch = s => {
    if (!search) return;
    for (const field of ['campus', 'movein', 'budget']) {
      const input = search.elements[field];
      if (field === 'budget' && s.budget && !Array.from(input.options).some(o => o.value === s.budget))
        input.add(new Option('Up to ' + money(s.budget), s.budget));
      input.value = s[field] || '';
    }
    displayDate();
  };
  const per = 8;
  let type = url.searchParams.get('type') || '', limit = shortlist ? Infinity : per;
  const setField = (name, value) => {
    const els = all('[name="' + name + '"]', form).concat(all('[form="filter-form"][name="' + name + '"]'));
    els.forEach(el => {
      if (el.type === 'checkbox') el.checked = (value || '').split(',').includes(el.value);
      else el.value = value ?? '';
      if (el.type === 'range') { if (!value) el.value = el.max; paintRange(el); }
    });
  };
  for (const k of ['area', 'campus', 'term', 'housemates', 'budget', 'movein', 'open', 'sort']) if (url.searchParams.has(k)) setField(k, url.searchParams.get(k));
  if (url.searchParams.has('perk')) setField('perk', url.searchParams.get('perk'));
  const state = () => {
    const fd = new FormData(form), s = {};
    for (const [k, v] of fd) if (v !== '') s[k] = s[k] ? s[k] + ',' + v : v;
    if (Number(s.budget) >= Number(one('[name=budget]', form).max)) delete s.budget;
    return s;
  };
  const sorters = {
    low: (a, b) => a.dataset.rent - b.dataset.rent,
    high: (a, b) => b.dataset.rent - a.dataset.rent,
    rating: (a, b) => b.dataset.rating - a.dataset.rating,
    soon: (a, b) => a.dataset.available.localeCompare(b.dataset.available),
    near: (a, b) => a.dataset.minutes - b.dataset.minutes,
    match: (a, b) => b.dataset.match - a.dataset.match || a.dataset.rent - b.dataset.rent,
  };
  const draw = (matched, animateIn) => {
    const first = new Map(cards.filter(c => !c.hidden).map(c => [c, c.getBoundingClientRect()]));
    const visible = matched.slice(0, limit);
    cards.forEach(c => c.hidden = !visible.includes(c));
    visible.forEach(c => grid.append(c));
    cards.filter(c => c.hidden).forEach(c => grid.append(c));
    if (animateIn && motion.matches) visible.forEach((c, i) => {
      const was = first.get(c), now = c.getBoundingClientRect();
      if (was) c.animate([{transform: `translate(${was.left - now.left}px,${was.top - now.top}px)`}, {transform: 'none'}], {duration: 520, easing: ease});
      else c.animate([{opacity: 0, transform: 'translateY(18px) scale(.97)'}, {opacity: 1, transform: 'none'}], {duration: 480, delay: 40 * Math.min(i, 8), easing: ease, fill: 'backwards'});
    });
    one('.empty', directory).hidden = !!matched.length;
    more.hidden = matched.length <= limit;
  };
  refresh = (push = false, animateIn = true) => {
    const s = state();
    syncSearch(s);
    types.forEach(b => b.setAttribute('aria-pressed', b.dataset.type === type));
    const active = Object.keys(s).filter(k => k !== 'sort').length;
    const badge = one('.filter-open .badge-count');
    badge.hidden = !active;
    badge.textContent = active;
    const perks = (s.perk || '').split(',').filter(Boolean);
    let matched = cards.filter(c => {
      const d = c.dataset;
      return (!shortlist || saved.includes(d.id))
        && (!type || d.type === type)
        && (!s.area || d.area === s.area)
        && (!s.campus || d.campus === s.campus)
        && (!s.term || d.term === s.term)
        && (!s.budget || Number(d.rent) <= Number(s.budget))
        && (!s.movein || d.available <= s.movein)
        && (!s.open || d.taken !== '1')
        && (s.housemates === undefined || s.housemates === '' || (s.housemates === '0' ? d.housemates === '0' : Number(d.housemates) <= Number(s.housemates)))
        && perks.every(p => d.perks.split(',').includes(p));
    });
    if (sorters[s.sort]) matched.sort(sorters[s.sort]);
    else matched.sort((a, b) => a.dataset.taken - b.dataset.taken);
    const n = matched.length, filtered = active || type;
    one('.heading', directory).classList.toggle('sr', !filtered);
    one('.clear-search', directory).hidden = !filtered;
    one('.heading h2', directory).textContent = filtered ? n + ' ' + (type ? type.toLowerCase() : 'room') + (n === 1 ? '' : 's') + ' found' : shortlist ? 'Your saved rooms' : 'Rooms near campus';
    one('.result-note', directory).textContent = vibe.length ? 'Vibe match shown on each room' : '';
    if (push) {
      for (const k of ['type', 'area', 'campus', 'term', 'housemates', 'budget', 'movein', 'open', 'sort', 'perk']) {
        const v = k === 'type' ? type : s[k];
        if (v) url.searchParams.set(k, v); else url.searchParams.delete(k);
      }
      history.replaceState(null, '', url);
    }
    draw(matched, animateIn);
  };
  types.forEach(b => b.addEventListener('click', () => { type = b.dataset.type; limit = shortlist ? Infinity : per; refresh(true); }));
  one('[name=sort][form=filter-form]').addEventListener('change', () => refresh(true));
  more.addEventListener('click', () => { limit += per; refresh(false); });
  let snapshot, previousVibe;
  one('.filter-open').addEventListener('click', () => { snapshot = new FormData(form); previousVibe = [...vibe]; dialog.returnValue = 'cancel'; dialog.showModal(); });
  one('.close', dialog).addEventListener('click', () => dialog.close('cancel'));
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close('cancel'); });
  dialog.addEventListener('close', () => {
    if (dialog.returnValue === 'apply') { limit = shortlist ? Infinity : per; refresh(true); return; }
    if (!snapshot) return;
    vibe = previousVibe;
    store.set(vibeKey, vibe);
    paintVibe();
    const keep = {};
    for (const [k, v] of snapshot) keep[k] = keep[k] ? keep[k] + ',' + v : v;
    for (const k of ['area', 'campus', 'term', 'housemates', 'budget', 'movein', 'open', 'perk']) setField(k, keep[k] ?? '');
  });
  form.addEventListener('reset', () => {
    vibe = [];
    store.set(vibeKey, vibe);
    paintVibe();
    setTimeout(() => all('input[type=range]', form).forEach(paintRange));
  });
  one('.clear-search', directory).addEventListener('click', () => resetFilters());
  const resetFilters = () => {
    form.reset(); type = ''; setField('sort', ''); refresh(true);
  };
  one('.reset-all', directory).addEventListener('click', () => {
    if (shortlist && !saved.length) { location.href = base + '#results'; return; }
    resetFilters();
  });
  search?.addEventListener('submit', e => {
    e.preventDefault();
    setField('campus', search.elements.campus.value);
    setField('movein', search.elements.movein.value);
    setField('budget', search.elements.budget.value);
    limit = per;
    refresh(true);
    directory.scrollIntoView({behavior: motion.matches ? 'smooth' : 'auto'});
  });
  refresh(false, false);
})();
