(() => {
  const one = (selector, root = document) => root.querySelector(selector);
  const all = (selector, root = document) => [...root.querySelectorAll(selector)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const auth = one('#auth');
  const toggle = one('#toggle');
  const nav = one('#nav');
  function mobileMenu(open) {
    toggle?.setAttribute('aria-expanded', String(open));
    nav?.classList.toggle('expanded', open);
    if (open) one('a',nav)?.focus();
  }
  function showAuth(mode) {
    const login = mode === 'login';
    auth.classList.toggle('logging', login);
    one('h2', auth).textContent = login ? 'Welcome back' : mode === 'host' ? 'Provide services on Roambrio' : 'Join Roambrio';
    one('[name=op]', auth).value = login ? 'login' : 'signup';
    one('[name=name]', auth).disabled = login;
    one('[value=host]', auth).checked = mode === 'host';
    one('[value=guest]', auth).checked = mode !== 'host';
    const pass = one('[name=password]', auth);
    pass.minLength = login ? 1 : 10;
    pass.placeholder = login ? 'Password' : 'At least 10 characters';
    pass.autocomplete = login ? 'current-password' : 'new-password';
    one('.btn', auth).textContent = login ? 'Log in' : 'Create account';
    const form = one('.booking');
    if (form) {
      one('[name=return_date]', auth).value = form.elements.day.value;
      one('[name=return_guests]', auth).value = form.elements.guests.value;
    }
    if(!auth.open)auth.showModal();
    one(login ? '[name=email]' : '[name=name]', auth).focus();
  }
  document.addEventListener('click', e => {
    const el = e.target;
    if (el.closest('#toggle')) mobileMenu(!nav.classList.contains('expanded'));
    else if (!el.closest('.nav') || el.closest('[data-auth]')) mobileMenu(false);
    all('details[open]').forEach(d => { if (!d.contains(el)) d.open = false; });
    const btn = el.closest('button');
    if (btn?.hasAttribute('data-auth')) showAuth(btn.dataset.auth);
    if (btn?.dataset.dialog) document.getElementById(btn.dataset.dialog).showModal();
    if (btn?.hasAttribute('data-close')) btn.closest('dialog').close();
    if (btn?.hasAttribute('data-dismiss')) btn.parentElement.remove();
    if (el.matches('dialog')) {
      const box = el.getBoundingClientRect();
      if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) el.close();
    }
    if (btn?.dataset.save) {
      const id = btn.dataset.save;
      if (saved.has(id)) saved.delete(id); else saved.add(id);
      try { localStorage.setItem('roambrio.saved', JSON.stringify([...saved])); } catch {}
      syncSaved();
    }
  });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;

    if(nav?.classList.contains('expanded')) toggle.focus();
    mobileMenu(false);
    all('details[open]').forEach(d => d.open = false);
  });
  const date = one('.date input');
  if (date) {
    date.addEventListener('click', () => { try { date.showPicker(); } catch {} });
    const displayDate = () => {
      one('.date small').textContent = date.value ? new Date(date.value + 'T12:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : 'Select date';
    };
    date.addEventListener('change', displayDate);
    displayDate();
  }
  const finder = one('.finder');
  finder?.addEventListener('invalid', e => {
    const modal = e.target.closest('dialog');
    if (modal && !modal.open) modal.showModal();
  },true);
  for (const group of ['features[]','days[]']) {
    const inputs = all('input[name="'+group+'"]');
    if (!inputs.length) continue;
    const validate = () => inputs[0].setCustomValidity(inputs.some(input => input.checked) ? '' :
      (group==='features[]'?'Select at least one access feature.':'Select at least one available weekday.'));
    inputs.forEach(input => input.addEventListener('change',validate));
    validate();
  }
  finder?.addEventListener('formdata', e => {
    for (const [name,value] of [...e.formData]) if (!value) e.formData.delete(name);
  });
  let saved = new Set();
  function syncSaved() {
    all('[data-save]').forEach(b => b.setAttribute('aria-pressed', String(saved.has(b.dataset.save))));
    one('.saved')?.classList.toggle('filled', !!saved.size);
    const shelf = one('[data-saved]');
    if (shelf) {
      all('.card', shelf).forEach(c => c.hidden = !saved.has(c.dataset.item));
      one('.empty', shelf).hidden = !!one('.card:not([hidden])', shelf);
    }
  }
  function loadSaved() {
    try { saved = new Set(JSON.parse(localStorage.getItem('roambrio.saved') || '[]')); } catch {}
    syncSaved();
  }
  loadSaved();
  window.addEventListener('pageshow', loadSaved);
  window.addEventListener('storage', loadSaved);
  const booking = one('.booking');
  if (booking) {
    const guests = booking.elements.guests, when = booking.elements.day;
    const info = one('.availability',booking);
    const refresh = () => {
      const count = +guests.value;
      one('.total strong',booking).textContent = '€' + (+booking.dataset.price*count).toLocaleString('en-US');
      guests.setCustomValidity('');
      if (info.dataset.date === when.value && when.value) {
        const left = +info.dataset.slots;
        info.textContent = left ? left + (left===1?' spot':' spots') + ' left on this date.' : 'Unavailable on this date. Try another day.';
        if (left<count) guests.setCustomValidity('Choose a smaller group or a different date.');
      }
    };
    when.addEventListener('change',async()=>{
      const selected = when.value;
      info.dataset.date = '';
      refresh();
      info.textContent = 'Pick a date to request a booking.';
      if (!selected || !when.validity.valid) return;
      info.textContent = 'Checking availability…';
      const url = new URL(booking.dataset.spots);
      url.searchParams.set('date', selected);
      try {
        const r = await fetch(url,{cache:'no-store'});
        if (!r.ok) throw Error('Unavailable');
        const {spots} = await r.json();
        if (when.value !== selected) return;
        info.dataset.date = selected;
        info.dataset.slots = spots;
        refresh();
      } catch {
        if (when.value === selected) info.textContent='Availability will be checked on submission.';
      }
    });
    guests.addEventListener('change',refresh);
    booking.addEventListener('click',e=>{
      const btn = e.target.closest('[name=kind]');
      if (!btn) return;
      when.required = btn.value === 'book';
      booking.elements.message.required = !when.required;
    });
    refresh();
  }
  const categories=one('.categories');
  const selectedCategory=one('.categories .active');
  if(selectedCategory) categories.scrollLeft=selectedCategory.offsetLeft-(categories.clientWidth-selectedCategory.offsetWidth)/2;
  const messages = one('.messages');
  if (messages) messages.scrollTop = messages.scrollHeight;
  if (!reduce.matches && 'IntersectionObserver' in window) {
    const reveal = new IntersectionObserver(entries => {
      let index = 0;
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        reveal.unobserve(entry.target);
        entry.target.animate([
          {opacity:0,transform:'translateY(24px)',clipPath:'inset(0 0 12% round 16px)'},
          {opacity:1,transform:'none',clipPath:'inset(0 0 0 round 0px)'}
        ], {duration:680,delay:(index++ % 4)*70,easing:'cubic-bezier(.22,.75,.24,1)',fill:'backwards'});
      }
    },{rootMargin:'0px 0px 70px'});
    all('.card,.towns a,.host-cta,.price-row,.reviews blockquote').forEach(card=>reveal.observe(card));
  }
})();
