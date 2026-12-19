/* Tallyloop: marketing pages and shared behaviour. No dependencies. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = n => Math.round(n).toLocaleString('en-US');
  const money = (n, cents) => (n < 0 ? '-$' : '$') + Math.abs(n).toLocaleString('en-US', { minimumFractionDigits: cents ? 2 : 0, maximumFractionDigits: cents ? 2 : 0 });
  const ease = t => 1 - Math.pow(1 - t, 3);
  const wait = ms => new Promise(r => setTimeout(r, still ? 0 : ms));
  const restart = (el, cls) => { el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); };

  // Animate a number inside an element. fmtFn turns the current value into text.
  function tween(el, from, to, ms, fmtFn) {
    if (still || ms <= 0) { el.textContent = fmtFn(to); return; }
    const t0 = performance.now();
    const step = now => {
      const p = Math.min(1, (now - t0) / ms);
      el.textContent = fmtFn(from + (to - from) * ease(p));
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }

  // One observer adds "in-view" (or "in" for reveal groups) the first time an element scrolls into view.
  const seen = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add(e.target.classList.contains('reveal') ? 'in' : 'in-view');
      e.target.dispatchEvent(new CustomEvent('tl:seen'));
      seen.unobserve(e.target);
    });
  }, { threshold: 0.25 });
  const watch = el => still ? (el.classList.add(el.classList.contains('reveal') ? 'in' : 'in-view'), el.dispatchEvent(new CustomEvent('tl:seen'))) : seen.observe(el);

  /* Header and menu */
  const head = $('[data-head]');
  if (head) {
    const onScroll = () => head.classList.toggle('scrolled', scrollY > 8);
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }
  const menuBtn = $('[data-menu]');
  if (menuBtn) {
    const nav = document.getElementById(menuBtn.getAttribute('aria-controls'));
    menuBtn.addEventListener('click', () => {
      const open = menuBtn.getAttribute('aria-expanded') !== 'true';
      menuBtn.setAttribute('aria-expanded', open); nav.classList.toggle('open', open);
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { menuBtn.click(); menuBtn.focus(); } });
  }

  /* Hero headline: words rise in one after another */
  const hero = $('.h-hero');
  if (hero && !still) {
    const words = hero.textContent.trim().split(/\s+/);
    hero.setAttribute('aria-label', hero.textContent.trim());
    hero.innerHTML = words.map((w, i) => `<span class="w" aria-hidden="true" style="--w:${i}">${w.replace(/[&<>]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]))}</span>`).join(' ');
  }

  /* The renewal ring: twelve months fill in, tonight's receipts arrive, one card fails and recovers */
  const ring = $('[data-ring]');
  if (ring) {
    const segs = $$('[data-seg]', ring);
    const dot = $('[data-ring-dot]', ring);
    const mrr = $('[data-ring-mrr]', ring);
    const delta = $('[data-ring-delta]', ring);
    const receipts = $$('[data-receipt]', ring);
    const failing = receipts.find(r => r.dataset.receipt === 'failed');
    const target = parseInt(mrr.textContent.replace(/\D/g, ''), 10) || 0;
    const last = segs[segs.length - 1];
    const play = async () => {
      segs.forEach((s, i) => s.style.setProperty('--k', still ? 0 : i));
      receipts.forEach(r => r.classList.add('wait'));
      delta.classList.add('wait');
      if (failing) {
        failing.classList.add('is-failing');
        $('[data-receipt-state]', failing).textContent = 'Card declined';
      }
      ring.classList.add('go');
      tween(mrr, 0, target, 1900, v => '$' + fmt(v));
      // The dot travels around the ring in step with the segments.
      if (!still && dot) {
        dot.style.opacity = 1;
        const t0 = performance.now(), dur = segs.length * 160 + 300;
        const move = now => {
          const p = Math.min(1, (now - t0) / dur);
          const a = (-90 + 360 * ease(p) * (11 * 30 + 27.8) / 360) * Math.PI / 180;
          dot.setAttribute('cx', (160 + 124 * Math.cos(a)).toFixed(2));
          dot.setAttribute('cy', (160 + 124 * Math.sin(a)).toFixed(2));
          if (p < 1) requestAnimationFrame(move);
        };
        requestAnimationFrame(move);
      }
      await wait(50);
      receipts.forEach(r => r.classList.remove('wait'));
      await wait(2300);
      if (failing) {
        last.classList.add('fail');
        await wait(1500);
        failing.classList.remove('is-failing');
        $('[data-receipt-state]', failing).textContent = 'Recovered on retry';
        last.classList.remove('fail');
      }
      delta.classList.remove('wait');
      if (!still) last.classList.add('now');
    };
    play();
  }

  /* Magnetic primary button on the hero */
  if (!still && matchMedia('(pointer: fine)').matches) {
    $$('.magnet').forEach(b => {
      b.addEventListener('pointermove', e => {
        const r = b.getBoundingClientRect();
        b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.22}px, ${(e.clientY - r.top - r.height / 2) * 0.3}px)`;
      });
      b.addEventListener('pointerleave', () => { b.style.transform = ''; });
    });
  }

  /* The loop: the sticky dial follows whichever step is in the middle of the screen */
  const dial = $('[data-dial]');
  if (dial) {
    const steps = $$('[data-step]');
    const nodes = $$('[data-node]', dial);
    const fill = $('.dial-fill', dial);
    const title = $('[data-dial-title]', dial), text = $('[data-dial-text]', dial);
    const card = title.parentElement;
    let cur = 0;
    const setStage = n => {
      if (n === cur) return;
      cur = n;
      const li = steps[n - 1];
      dial.dataset.stage = n;
      fill.style.strokeDashoffset = 100 - n * 20;
      nodes.forEach((g, i) => { g.classList.toggle('on', i < n); g.classList.toggle('cur', i === n - 1); });
      steps.forEach(s => s.classList.toggle('on', s === li));
      title.textContent = li.dataset.title; text.textContent = li.dataset.text;
      restart(card, 'swap');
    };
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) setStage(+e.target.dataset.step); });
    }, { rootMargin: '-45% 0px -45% 0px' });
    steps.forEach(s => io.observe(s));
    setStage(1);
  }

  /* Things that animate once on arrival */
  $$('[data-water], [data-stamp], [data-draw], .cta-mark').forEach(watch);
  $$('.auto-sec .recipe').forEach((r, i) => { r.style.setProperty('--i', i); r.classList.remove('on'); });
  const autoList = $('.auto-sec .recipes');
  if (autoList) {
    autoList.addEventListener('tl:seen', async () => {
      const items = $$('.recipe', autoList);
      items.forEach(r => r.classList.add('in'));
      await wait(500);
      for (const r of items) { r.classList.add('on'); await wait(220); }
    });
    watch(autoList);
  }
  // Groups of cards come in with a short stagger.
  ['.plans .plan', '.quotes .quote', '.calc-links a', '.cards-3 .note-card'].forEach(sel => {
    $$(sel).forEach((el, i) => { el.classList.add('reveal'); el.style.setProperty('--d', i % 6); watch(el); });
  });

  /* Count-up numbers on the dashboard */
  $$('[data-count-scope] [data-count]').forEach(el => {
    const to = parseFloat(el.dataset.count) || 0;
    const pre = el.dataset.prefix || '';
    const abs = el.hasAttribute('data-abs');
    tween(el, 0, abs ? Math.abs(to) : to, 1200, v => pre + fmt(v));
  });

  /* Homepage demo board: run one night of billing and move the cards */
  const board = $('[data-board]');
  const runBtn = $('[data-board-run]');
  if (board && runBtn) {
    const original = board.innerHTML;
    const log = $('[data-board-log]');
    const label = $('span', runBtn);
    const plan = [
      ['t1', 'active', 'Converted, paid $48', 'Tandem Bikes: trial ended, card charged, now active.'],
      ['r1', 'active', 'Renewed, INV-1190 paid', 'Larkspur Health: renewed and paid $399.'],
      ['p1', 'active', 'Recovered on retry', 'Orchard & Vale: retry on day 5 went through. $60 MRR saved.'],
      ['p2', 'canceled', 'Canceled after last retry', 'Northfield Vet: last retry declined. Canceled and counted as involuntary churn.'],
    ];
    const counts = () => $$('.bcol', board).forEach(c => { $('[data-count]', c).textContent = $$('.bcard', c).length; });
    const move = (card, col) => {
      const dest = $(`.bcol[data-col="${col}"] .bcards`, board);
      if (card.parentElement === dest) return;
      const first = card.getBoundingClientRect();
      dest.prepend(card);
      if (still) return;
      const lastR = card.getBoundingClientRect();
      card.animate([
        { transform: `translate(${first.left - lastR.left}px, ${first.top - lastR.top}px) rotate(-3deg)`, boxShadow: '0 20px 40px -12px rgba(20,33,61,.45)' },
        { transform: 'none', boxShadow: '0 1px 2px rgba(20,33,61,.08)' },
      ], { duration: 650, easing: 'cubic-bezier(.2,.8,.2,1)' });
    };
    let state = 'ready';
    runBtn.addEventListener('click', async () => {
      if (state === 'running') return;
      if (state === 'done') {
        board.innerHTML = original; log.textContent = ''; label.textContent = "Run tonight's billing"; state = 'ready';
        return;
      }
      state = 'running'; runBtn.disabled = true;
      for (const [key, col, note, msg] of plan) {
        const card = $(`[data-card="${key}"]`, board);
        if (!card) continue;
        move(card, col);
        $('[data-note]', card).textContent = note;
        restart(card, 'flash');
        counts();
        log.textContent = msg;
        await wait(1100);
      }
      log.textContent = 'Done. 3 renewals collected, 1 recovered, 1 canceled after the last retry.';
      label.textContent = 'Reset the board';
      runBtn.disabled = false; state = 'done';
    });
  }

  /* Monthly and yearly price toggle */
  $$('.cycle').forEach(group => {
    const scope = group.closest('section, main') || document;
    group.addEventListener('click', e => {
      const btn = e.target.closest('[data-cycle]');
      if (!btn) return;
      const cycle = btn.dataset.cycle;
      $$('[data-cycle]', group).forEach(b => b.setAttribute('aria-pressed', b === btn));
      $$('[data-month]', scope).forEach(b => {
        const per = +b.dataset[cycle];
        $('span', b).textContent = per;
        restart(b, 'flip');
        const note = $('[data-cycle-note]', b.closest('.price'));
        if (note) note.textContent = cycle === 'year' ? `billed yearly, $${fmt(per * 12)}` : 'billed monthly';
      });
      $$('[data-cycle-input]', scope).forEach(i => { i.value = cycle; });
    });
  });

  /* Review filter */
  $$('[data-filter-scope]').forEach(scope => {
    scope.addEventListener('click', e => {
      const btn = e.target.closest('[data-filter]');
      if (!btn) return;
      const kind = btn.dataset.filter;
      $$('[data-filter]', scope).forEach(b => b.setAttribute('aria-pressed', b === btn));
      $$('[data-kind]', scope).forEach((f, i) => {
        const show = !kind || f.dataset.kind === kind;
        f.hidden = !show;
        if (show && !still) f.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 400, delay: i * 40, easing: 'ease-out', fill: 'backwards' });
      });
    });
  });

  /* Demo booking: show the open times for the chosen day */
  $$('[data-book]').forEach(form => {
    const show = () => {
      const day = $('input[name="demo_date"]:checked', form);
      $$('.time-group', form).forEach(g => g.classList.toggle('show', !!day && g.dataset.day === day.value));
      $$('input[name="demo_time"]', form).forEach(t => { if (!day || t.dataset.for !== day.value) t.checked = false; });
    };
    form.addEventListener('change', e => { if (e.target.name === 'demo_date') show(); });
    show();
  });

  /* Small form helpers */
  $$('[data-pass-toggle]').forEach(b => b.addEventListener('click', () => {
    const input = b.parentElement.querySelector('input');
    const on = input.type === 'password';
    input.type = on ? 'text' : 'password';
    b.setAttribute('aria-pressed', on);
    b.setAttribute('aria-label', on ? 'Hide password' : 'Show password');
  }));
  document.addEventListener('submit', e => {
    const msg = e.target.dataset && e.target.dataset.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
  });
  $$('[data-autosubmit]').forEach(f => f.addEventListener('change', () => f.requestSubmit ? f.requestSubmit() : f.submit()));
  $$('[data-copy]').forEach(b => b.addEventListener('click', async () => {
    const src = b.closest('.copy-row, form, section').querySelector('[data-copy-src]');
    const label = $('span', b);
    const was = label.dataset.was || (label.dataset.was = label.textContent);
    try { await navigator.clipboard.writeText(src.value); } catch {
      // Older browsers and plain-http pages: copy through a temporary text area.
      const t = document.createElement('textarea'); t.value = src.value; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.append(t); t.select(); document.execCommand('copy'); t.remove();
    }
    b.classList.add('copied'); label.textContent = 'Copied';
    setTimeout(() => { b.classList.remove('copied'); label.textContent = was; }, 1800);
  }));

  /* Quick answers helper (bottom right) */
  const helper = $('[data-helper]');
  if (helper) {
    const btn = $('[data-helper-toggle]', helper);
    const panel = document.getElementById(btn.getAttribute('aria-controls'));
    const log = $('[data-helper-log]', helper);
    const body = $('.helper-body', helper);
    const toggle = open => {
      helper.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); panel.hidden = !open;
      if (open) $('[data-helper-q]', helper).focus();
    };
    btn.addEventListener('click', () => toggle(panel.hidden));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) { toggle(false); btn.focus(); } });
    helper.addEventListener('click', async e => {
      const q = e.target.closest('[data-helper-q]');
      if (!q) return;
      const answer = $(`template[data-helper-a="${q.dataset.helperQ}"]`, helper).content.textContent;
      const mine = document.createElement('p'); mine.className = 'bubble me'; mine.textContent = q.textContent;
      log.append(mine);
      const typing = document.createElement('p'); typing.className = 'bubble typing'; typing.innerHTML = '<i></i><i></i><i></i>'; typing.setAttribute('aria-hidden', 'true');
      log.append(typing); body.scrollTop = body.scrollHeight;
      await wait(650);
      typing.remove();
      const reply = document.createElement('p'); reply.className = 'bubble'; reply.textContent = answer;
      log.append(reply); body.scrollTop = body.scrollHeight;
    });
  }

  /* Metric calculators */
  const pct = (n, d = 1) => isFinite(n) ? n.toFixed(d) + '%' : '–';
  const calcs = {
    mrr: v => {
      const mrr = (v.monthly_customers * v.monthly_price + v.yearly_customers * v.yearly_price / 12) * (1 - v.discount / 100);
      const n = v.monthly_customers + v.yearly_customers;
      return { mrr: money(mrr), arr: money(mrr * 12), arpa: n ? money(mrr / n, true) : '–' };
    },
    churn: v => {
      const c = v.customers_start ? v.customers_lost / v.customers_start : NaN;
      const r = v.mrr_start ? v.mrr_lost / v.mrr_start : NaN;
      return { customer_churn: pct(c * 100, 2), revenue_churn: pct(r * 100, 2), yearly_keep: isFinite(c) ? pct(Math.pow(1 - Math.min(c, 1), 12) * 100) : '–' };
    },
    ltv: v => {
      const gm = v.arpa * v.margin / 100, ch = v.churn / 100;
      const ltv = ch > 0 ? gm / ch : NaN;
      return {
        ltv: isFinite(ltv) ? money(ltv) : 'No churn, no limit',
        ratio: isFinite(ltv) && v.cac > 0 ? (ltv / v.cac).toFixed(1) + ' : 1' : '–',
        payback: gm > 0 ? (v.cac / gm).toFixed(1) + ' months' : '–',
      };
    },
    nrr: v => {
      const end = v.start_mrr + v.expansion - v.contraction - v.churned;
      return {
        nrr: v.start_mrr ? pct(end / v.start_mrr * 100) : '–',
        grr: v.start_mrr ? pct(Math.min(100, (v.start_mrr - v.contraction - v.churned) / v.start_mrr * 100)) : '–',
        end_mrr: money(end),
      };
    },
    dunning: v => {
      const risk = v.mrr * v.fail_rate / 100;
      return { at_risk: money(risk), recovered: money(risk * v.recovery / 100 * 12), lost: money(risk * (1 - v.recovery / 100) * 12) };
    },
  };
  $$('[data-calc]').forEach(form => {
    const fn = calcs[form.dataset.calc];
    if (!fn) return;
    const outs = $$('[data-out]', form.parentElement);
    const run = animate => {
      const v = {};
      $$('input', form).forEach(i => { v[i.name] = Math.max(0, parseFloat(i.value) || 0); });
      const res = fn(v);
      outs.forEach(o => {
        const next = res[o.dataset.out] ?? '–';
        if (o.textContent !== next) { o.textContent = next; if (animate && !still) restart(o, 'ticked'); }
      });
    };
    form.addEventListener('input', () => run(true));
    run(false);
  });

  /* App chrome: toast, sidebar, bell */
  const toast = $('[data-toast]');
  if (toast) {
    const hide = () => { toast.classList.add('out'); setTimeout(() => toast.remove(), 450); };
    $('[data-toast-close]', toast).addEventListener('click', hide);
    setTimeout(hide, 6000);
    const url = new URL(location.href);
    if (url.searchParams.has('done')) { url.searchParams.delete('done'); history.replaceState(null, '', url); }
  }
  const sideBtn = $('[data-side-toggle]');
  if (sideBtn) {
    const side = $('[data-side]');
    const set = open => { side.classList.toggle('open', open); sideBtn.setAttribute('aria-expanded', open); };
    sideBtn.addEventListener('click', e => { e.stopPropagation(); set(!side.classList.contains('open')); });
    document.addEventListener('click', e => { if (side.classList.contains('open') && !side.contains(e.target)) set(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
  }
  const bell = $('[data-bell]');
  if (bell) {
    if ($('[data-unread]', bell) && !still) setTimeout(() => bell.classList.add('ring'), 900);
    document.addEventListener('click', e => { if (bell.open && !bell.contains(e.target)) bell.open = false; });
  }
})();
