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
  }
  function closePickers(except) {
    all('.choices').forEach(menu => {
      if (menu === except) return;
      menu.hidden = true;
      one('.pick', menu.parentElement).setAttribute('aria-expanded', 'false');
    });
  }
  function showAuth(mode) {
    const login = mode === 'login';
    auth.classList.toggle('logging', login);
    one('h2', auth).textContent = login ? 'Welcome back' : mode === 'host' ? 'Host on Outlark' : 'Join Outlark';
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
    auth.showModal();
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
    if (btn?.dataset.count) {
      updateGuests(Number(btn.dataset.count));
      return;
    }
    if (btn?.dataset.pick) {
      const menu = one('.choices', btn.parentElement);
      closePickers(menu);
      menu.hidden = !menu.hidden;
      btn.setAttribute('aria-expanded', String(!menu.hidden));
      if (!menu.hidden && menu.getBoundingClientRect().bottom > innerHeight) menu.scrollIntoView({block:'nearest',behavior:reduce.matches?'instant':'smooth'});
    } else {
      if (btn?.hasAttribute('data-value')) {
        const field = btn.closest('.field');
        one('input', field).value = btn.dataset.value;
        one('small', field).textContent = btn.dataset.caption || btn.dataset.value;
        one('.pick', field).focus();
      }
      closePickers();
    }
    if (btn?.dataset.slide) changeSlide(+btn.dataset.slide);
    if (btn?.dataset.save) {
      const id = btn.dataset.save;
      if (saved.has(id)) saved.delete(id); else saved.add(id);
      try { localStorage.setItem('outlark.saved', JSON.stringify([...saved])); } catch {}
      syncSaved();
    }
  });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    closePickers();
    mobileMenu(false);
    all('details[open]').forEach(d => d.open = false);
  });
  function updateGuests(diff) {
    const field = one('.who');
    if (!field) return;
    const hidden = one('input',field);
    const n = Math.min(30,Math.max(0,Number(hidden.value || 0)+diff)) || 0;
    hidden.value = n || '';
    one('output',field).textContent = n;
    one('small',field).textContent = n ? n + (n === 1?' guest':' guests') : 'Add guests';
    one('[data-count="-1"]',field).disabled = !n;
    one('[data-count="1"]',field).disabled = n===30;
  }
  updateGuests(0);
  const date = one('.date input');
  if (date) {
    date.addEventListener('click', () => { try { date.showPicker(); } catch {} });
    const displayDate = () => {
      one('.date small').textContent = date.value ? new Date(date.value + 'T12:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : 'Add date';
    };
    date.addEventListener('change', displayDate);
    displayDate();
  }
  const finder = one('.finder');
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
    try { saved = new Set(JSON.parse(localStorage.getItem('outlark.saved') || '[]')); } catch {}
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
  const slides = all('.scene img');
  const hero = one('.hero');
  let current = 0;
  function changeSlide(direction) {
    current = (current + direction + slides.length) % slides.length;
    slides.forEach((image,i) => {
      image.classList.toggle('current', i === current);
      image.setAttribute('aria-hidden', String(i !== current));
    });
    const city = slides[current].dataset.city;
    one('.numbers strong').textContent = '0' + (current+1);
    one('.numbers i').style.setProperty('--progress',(current+1)/slides.length*100+'%');
    one('#city-title').textContent = city;
    one('.where input').value = city;
    one('.where small').textContent = city+', Portugal';
    if (!reduce.matches) {
      one('.intro h1').animate([{opacity:0,transform:'translateX(26px)'},{opacity:1,transform:'none'}],{duration:590,easing:'cubic-bezier(.15,.7,.25,1)'});
      one('.mark path').animate([{strokeDashoffset:240},{strokeDashoffset:0}],{duration:740,delay:160,fill:'backwards'});
    }
  }
  if (hero) {
    let start, target=0, x=0, raf=0;
    function motion(){
      raf=0;
      if (reduce.matches) return;
      const box=hero.getBoundingClientRect();
      const y=Math.min(95,Math.max(0,-box.top)*.22);
      x+=(target-x)*.085;
      hero.style.setProperty('--px',x+'px');
      hero.style.setProperty('--py',y+'px');
      if (Math.abs(target-x)>.06) raf=requestAnimationFrame(motion);
    }
    function enqueue(){if (!raf) raf=requestAnimationFrame(motion);}
    window.addEventListener('scroll',enqueue,{passive:true});
    hero.addEventListener('pointermove',e=>{
      if (e.pointerType!=='mouse') return;
      target=(.5-e.clientX/innerWidth)*14;
      enqueue();
    });
    hero.addEventListener('pointerleave',()=>{target=0;enqueue()});
    hero.addEventListener('touchstart',e=>{start=e.target.closest('form')?null:e.touches[0]}, {passive:true});
    hero.addEventListener('touchend', e=>{
      if (!start) return;
      const dx=start.clientX-e.changedTouches[0].clientX;
      if (Math.abs(dx)>60 && Math.abs(dx)>Math.abs(start.clientY-e.changedTouches[0].clientY)*1.5)changeSlide(Math.sign(dx));
    });
  }
  const active = one('.categories .active');
  if (active) active.parentElement.scrollLeft = active.offsetLeft - innerWidth / 2;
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
