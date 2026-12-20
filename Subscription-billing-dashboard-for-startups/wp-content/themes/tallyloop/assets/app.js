/* Recurveil app screens: subscription form preview, unsaved-change warnings, automation switches. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const money = n => '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const bump = el => { if (still) return; el.classList.remove('ticked'); void el.offsetWidth; el.classList.add('ticked'); };

  /* New or edited subscription: live price preview */
  const form = $('[data-sub-form]');
  if (form) {
    const plans = JSON.parse(form.dataset.plans || '{}');
    const pick = $('[data-cust-pick]', form);
    const fresh = $('[data-new-cust]', form);
    const q = $('[data-q]', form), d = $('[data-d]', form), t = $('[data-t]', form);
    const amt = $('[data-pv-amt]', form), per = $('[data-pv-per]', form), mrr = $('[data-pv-mrr]', form);
    const when = $('[data-pv-when] span', form);
    const defaultWhen = when ? when.textContent : '';
    const isNew = !form.querySelector('input[name="sub_id"]');

    const syncCustomer = () => {
      if (!pick || !fresh) return;
      const on = pick.value === 'new';
      fresh.hidden = !on;
      ['new_cust_name', 'new_cust_email'].forEach(n => { const i = form.elements[n]; if (i) i.required = on; });
      if (on && !still) fresh.animate([{ opacity: 0, transform: 'translateY(-6px)' }, { opacity: 1, transform: 'none' }], { duration: 300, easing: 'ease-out' });
    };
    const update = () => {
      const radio = $('input[name="plan_id"]:checked', form);
      const plan = radio && plans[radio.value];
      if (!plan) return;
      const qty = Math.max(1, parseInt(q.value, 10) || 1);
      const off = Math.min(100, Math.max(0, parseFloat(d.value) || 0));
      const total = Math.round(plan.price * qty * (1 - off / 100) * 100) / 100;
      const monthly = plan.interval === 'year' ? total / 12 : total;
      const a = money(total), m = money(Math.round(monthly * 100) / 100);
      if (amt.textContent !== a) { amt.textContent = a; bump(amt); }
      per.textContent = plan.interval === 'year' ? 'per year' : 'per month';
      if (mrr.textContent !== m) { mrr.textContent = m; bump(mrr); }
      if (isNew && when) {
        if (t && t.checked && plan.trial > 0) {
          const end = new Date(); end.setDate(end.getDate() + plan.trial);
          when.textContent = `Free for ${plan.trial} days. The first invoice is issued on ${end.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}.`;
        } else when.textContent = defaultWhen;
      }
    };
    form.addEventListener('input', update);
    form.addEventListener('change', e => { if (e.target === pick) syncCustomer(); update(); });
    syncCustomer(); update();
  }

  /* Automations page: the switch and its sentence light up together */
  $$('.app-recipes .sw-input').forEach(input => {
    input.addEventListener('change', () => input.closest('.recipe').classList.toggle('on', input.checked));
  });

  /* Forms that warn before leaving with unsaved changes */
  $$('form[data-dirty]').forEach(f => {
    const note = $('[data-dirty-note]', f);
    const bar = $('.save-bar', f);
    let dirty = false, sending = false;
    const mark = () => {
      if (dirty) return;
      dirty = true;
      if (note) note.hidden = false;
      if (bar) bar.classList.add('dirty');
    };
    f.addEventListener('input', mark);
    f.addEventListener('change', mark);
    f.addEventListener('submit', () => { sending = true; });
    addEventListener('beforeunload', e => { if (dirty && !sending) { e.preventDefault(); e.returnValue = ''; } });
  });
})();
