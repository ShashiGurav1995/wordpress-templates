/* Proofloft theme: motion and small interactions. No dependencies. */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(pointer: fine)').matches;

  /* Split headings into words that rise in one after another. */
  $$('[data-split]').forEach(el => {
    let i = 0;
    const walk = node => {
      [...node.childNodes].forEach(n => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(part => {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.append(part); return; }
            const w = document.createElement('span'); w.className = 'w';
            const inner = document.createElement('span'); inner.textContent = part; inner.style.setProperty('--i', i++);
            w.append(inner); frag.append(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) walk(n);
      });
    };
    walk(el);
  });

  /* Footer wordmark letters. */
  $$('[data-letters]').forEach(el => {
    el.innerHTML = [...el.textContent].map((c, i) => `<span style="--i:${i}">${c}</span>`).join('');
    el.setAttribute('data-reveal-plain', '');
  });

  /* Reveal on scroll. */
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add(e.target.hasAttribute('data-split') ? 'is-split' : 'is-in');
      if (e.target.hasAttribute('data-count')) count(e.target);
      io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: .12 });
  $$('[data-reveal],[data-split],[data-letters],[data-count]').forEach(el => io.observe(el));

  /* Count-up numbers. */
  function count(el) {
    const to = parseFloat(el.dataset.count) || 0, pre = el.dataset.prefix || '';
    if (reduce || to === 0) { el.textContent = pre + to; return; }
    const t0 = performance.now(), dur = 1200;
    const tick = t => {
      const p = Math.min(1, (t - t0) / dur), v = Math.round(to * (1 - Math.pow(1 - p, 3)));
      el.textContent = pre + v;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  /* Header state, scroll progress, marquee speed and parallax: one rAF loop. */
  const head = $('[data-head]'), bar = $('.progress span'), marquee = $('.marquee-track');
  const para = $$('[data-parallax]');
  const steps = $('[data-steps]');
  let lastY = scrollY, speed = 1, ticking = false;
  let line = null;
  if (steps) {
    const p = $('.how-line path', steps);
    if (p) { line = p.cloneNode(); p.after(line); }
  }
  const onScroll = () => {
    const y = scrollY, h = document.documentElement.scrollHeight - innerHeight;
    if (head) head.classList.toggle('scrolled', y > 8);
    if (bar) bar.style.setProperty('--p', h > 0 ? (y / h).toFixed(4) : 0);
    if (!reduce) {
      const v = Math.abs(y - lastY);
      speed += ((1 + Math.min(v / 6, 5)) - speed) * .2;
      if (marquee) marquee.style.setProperty('--speed', speed.toFixed(2));
      para.forEach(img => {
        const r = img.parentElement.getBoundingClientRect();
        if (r.bottom < 0 || r.top > innerHeight) return;
        const k = (r.top + r.height / 2 - innerHeight / 2) / innerHeight;
        img.style.setProperty('--py', `${(-k * 10 - 6).toFixed(2)}%`);
      });
    }
    if (steps) {
      const r = steps.getBoundingClientRect();
      const p = Math.max(0, Math.min(1, (innerHeight * .6 - r.top) / r.height));
      if (line) line.style.strokeDashoffset = 1 - p;
      $$('[data-step]', steps).forEach(s => {
        const sr = s.getBoundingClientRect();
        s.classList.toggle('on', reduce || sr.top < innerHeight * .65);
      });
    }
    lastY = y; ticking = false;
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  if (!reduce) setInterval(() => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, 120);
  onScroll();

  /* Mobile nav. */
  const menuBtn = $('[data-menu]'), nav = $('#site-nav');
  if (menuBtn && nav) menuBtn.addEventListener('click', () => {
    const open = menuBtn.getAttribute('aria-expanded') !== 'true';
    menuBtn.setAttribute('aria-expanded', open); nav.classList.toggle('open', open);
  });

  /* Tilt and spotlight cards. */
  if (fine && !reduce) $$('[data-tilt]').forEach(card => {
    card.addEventListener('pointermove', e => {
      const r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      card.style.setProperty('--mx', `${x * 100}%`); card.style.setProperty('--my', `${y * 100}%`);
      card.style.transform = `perspective(900px) rotateX(${(.5 - y) * 6}deg) rotateY(${(x - .5) * 8}deg) translateY(-4px)`;
    });
    card.addEventListener('pointerleave', () => { card.style.transform = ''; });
  });

  /* Magnetic buttons. */
  if (fine && !reduce) $$('[data-magnetic]').forEach(b => {
    b.addEventListener('pointermove', e => {
      const r = b.getBoundingClientRect();
      b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * .18}px,${(e.clientY - r.top - r.height / 2) * .3}px)`;
    });
    b.addEventListener('pointerleave', () => { b.style.transform = ''; });
  });

  /* Hero: a review round that plays itself while visible. */
  const mock = $('[data-mock]');
  if (mock) {
    const typed = $('.typed', mock), text = typed ? typed.dataset.typed : '';
    const go = $('.mbtn-go', mock), cursor = $('.cursor', mock);
    const timeline = [[0, 1400], [1, 1300], [2, 2600], [3, 2200], [4, 1300], [5, 2600], [6, 1200]];
    let step = 0, timer = null, visible = false, typer = null;
    const setPhase = n => {
      mock.dataset.phase = n;
      if (n === 1 && cursor) setTimeout(() => cursor.classList.add('tap'), 1000);
      if (n === 2 && typed) {
        typed.textContent = ''; let k = 0; clearInterval(typer);
        typer = setInterval(() => { typed.textContent = text.slice(0, ++k); if (k >= text.length) clearInterval(typer); }, 28);
      }
      if (n === 3 && cursor) cursor.classList.remove('tap');
      if (n === 4 && go) setTimeout(() => { go.classList.add('press'); cursor && cursor.classList.add('tap'); }, 1050);
      if (n === 5 && go) setTimeout(() => go.classList.remove('press'), 250);
      if (n === 0) { if (typed) typed.textContent = ''; cursor && cursor.classList.remove('tap'); }
    };
    const run = () => {
      const [ph, dur] = timeline[step];
      setPhase(ph);
      step = (step + 1) % timeline.length;
      timer = setTimeout(() => visible && run(), dur);
    };
    if (reduce) { mock.dataset.phase = 6; if (typed) typed.textContent = text; }
    else new IntersectionObserver(([e]) => {
      visible = e.isIntersecting;
      clearTimeout(timer);
      if (visible) run();
    }, { threshold: .3 }).observe(mock);
  }

  /* Role switcher with a sliding ink bar. */
  $$('[data-roles]').forEach(box => {
    const tabs = $$('[role=tab]', box), ink = $('.roles-ink', box);
    const pick = (t, focus) => {
      tabs.forEach((x, i) => {
        const on = x === t;
        x.setAttribute('aria-selected', on); x.tabIndex = on ? 0 : -1;
        const panel = document.getElementById(x.getAttribute('aria-controls'));
        if (on) {
          if (ink) ink.style.setProperty('--t', i);
          panel.hidden = false;
          panel.classList.add('enter');
          const ons = $$('li.on', panel); ons.forEach(li => li.classList.remove('on'));
          requestAnimationFrame(() => requestAnimationFrame(() => { panel.classList.remove('enter'); ons.forEach(li => li.classList.add('on')); }));
        } else panel.hidden = true;
      });
      if (focus) t.focus();
    };
    tabs.forEach((t, i) => {
      t.tabIndex = i ? -1 : 0;
      t.addEventListener('click', () => pick(t));
      t.addEventListener('keydown', e => {
        const d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (d) { e.preventDefault(); pick(tabs[(i + d + tabs.length) % tabs.length], true); }
      });
    });
  });

  /* Monthly / yearly switch with rolling prices. */
  $$('[data-cycle]').forEach(sw => {
    const scope = sw.closest('section,.panel') || document;
    const btns = $$('button', sw);
    const set = c => {
      sw.dataset.on = c;
      btns.forEach(b => b.setAttribute('aria-checked', b.dataset.c === c));
      $$('[data-month][data-year]', scope).forEach(el => {
        const v = el.dataset[c]; if (el.textContent === v) return;
        el.textContent = v;
        if (el.classList.contains('num') && !reduce) { el.classList.remove('roll'); void el.offsetWidth; el.classList.add('roll'); }
      });
      $$('[data-cycle-input]', scope).forEach(i => { i.value = c; });
    };
    btns.forEach(b => b.addEventListener('click', () => set(b.dataset.c)));
    const cur = btns.find(b => b.getAttribute('aria-checked') === 'true');
    if (cur) sw.dataset.on = cur.dataset.c;
  });

  /* Confirm destructive buttons. */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-confirm]');
    if (b && !confirm(b.dataset.confirm)) e.preventDefault();
  });

  /* Copy invitation links. */
  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-copy]'); if (!b) return;
    try { await navigator.clipboard.writeText(b.dataset.copy); const t = b.innerHTML; b.textContent = 'Copied'; setTimeout(() => { b.innerHTML = t; }, 1600); }
    catch { prompt('Copy this invitation link:', b.dataset.copy); }
  });

  /* App: sidebar on small screens. */
  const side = $('#app-side'), sideBtn = $('[data-side]'), scrim = $('[data-side-scrim]');
  if (side && sideBtn) {
    const toggle = open => { side.classList.toggle('open', open); sideBtn.setAttribute('aria-expanded', open); };
    sideBtn.addEventListener('click', () => toggle(!side.classList.contains('open')));
    scrim && scrim.addEventListener('click', () => toggle(false));
    addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
  }

  /* Toasts dismiss themselves. */
  $$('[data-toast]').forEach(t => {
    const close = () => { t.classList.add('out'); setTimeout(() => t.remove(), 400); };
    $('[data-dismiss]', t)?.addEventListener('click', close);
    setTimeout(close, 6000);
  });

  /* Auto-submit filters. */
  $$('[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form.submit()));

  /* File drop zones show the chosen file. */
  $$('[data-drop]').forEach(d => {
    const input = $('input', d), label = $('b', d);
    ['dragenter', 'dragover'].forEach(ev => d.addEventListener(ev, () => d.classList.add('over')));
    ['dragleave', 'drop'].forEach(ev => d.addEventListener(ev, () => d.classList.remove('over')));
    input.addEventListener('change', () => {
      const f = input.files[0];
      if (f) { label.textContent = f.name; d.classList.add('has'); }
    });
  });

  /* Role pickers reveal the client-company select and the role note. */
  const notesEl = $('#role-notes'); const notes = notesEl ? JSON.parse(notesEl.textContent) : {};
  $$('[data-role-select]').forEach(sel => {
    const form = sel.closest('form');
    const sync = () => {
      const isClient = sel.value === 'client';
      const field = $('[data-client-field]', form); if (field) field.hidden = !isClient;
      const cs = $('[data-client-select]', form); if (cs && !field) cs.hidden = !isClient;
      const note = $('[data-role-note]', form); if (note) note.textContent = notes[sel.value] || '';
    };
    sel.addEventListener('change', sync); sync();
  });

  /* Proof viewer: click to pin a comment; hover a comment to light its pin. */
  const canvas = $('[data-canvas][data-pinnable]'), cform = $('[data-comment-form]');
  if (canvas && cform) {
    const ghost = $('.pin-new', canvas), hint = $('[data-pin-hint]', cform);
    const px = $('[name=pin_x]', cform), py = $('[name=pin_y]', cform), ta = $('textarea', cform);
    canvas.addEventListener('click', e => {
      if (e.target.closest('.pin:not(.pin-new)')) return;
      const r = $('img', canvas).getBoundingClientRect();
      const x = ((e.clientX - r.left) / r.width) * 100, y = ((e.clientY - r.top) / r.height) * 100;
      if (x < 0 || x > 100 || y < 0 || y > 100) return;
      px.value = x.toFixed(1); py.value = y.toFixed(1);
      ghost.hidden = false; ghost.style.setProperty('--x', x + '%'); ghost.style.setProperty('--y', y + '%');
      ghost.style.animation = 'none'; void ghost.offsetWidth; ghost.style.animation = '';
      hint.hidden = false; ta.focus({ preventScroll: true });
      ta.scrollIntoView({ block: 'nearest', behavior: reduce ? 'auto' : 'smooth' });
    });
    $('[data-unpin]', cform)?.addEventListener('click', () => { px.value = py.value = ''; ghost.hidden = true; hint.hidden = true; });
  }
  $$('[data-pin-ref]').forEach(m => {
    const pin = document.querySelector(`[data-pin="${m.dataset.pinRef}"]`); if (!pin) return;
    m.addEventListener('pointerenter', () => pin.classList.add('hot'));
    m.addEventListener('pointerleave', () => pin.classList.remove('hot'));
    pin.addEventListener('pointerenter', () => m.classList.add('hot'));
    pin.addEventListener('pointerleave', () => m.classList.remove('hot'));
  });
  const thread = $('.msgs'); if (thread) thread.scrollTop = thread.scrollHeight;
})();
