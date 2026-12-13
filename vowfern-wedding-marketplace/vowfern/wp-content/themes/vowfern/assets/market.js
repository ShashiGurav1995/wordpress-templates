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
    one('h2', auth).textContent = login ? 'Welcome back' : mode === 'provider' ? 'List your business' : 'Join Vowfern';
    one('[name=op]', auth).value = login ? 'login' : 'signup';
    one('[name=name]', auth).disabled = login;
    one('[value=provider]', auth).checked = mode === 'provider';
    one('[value=couple]', auth).checked = mode !== 'provider';
    const pass = one('[name=password]', auth);
    pass.minLength = login ? 1 : 10;
    pass.placeholder = login ? 'Password' : 'At least 10 characters';
    pass.autocomplete = login ? 'current-password' : 'new-password';
    one('.btn', auth).textContent = login ? 'Log in' : 'Create account';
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
      try { localStorage.setItem('vowfern.saved', JSON.stringify([...saved])); } catch {}
      syncSaved();
    }
  });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    closePickers();
    mobileMenu(false);
    all('details[open]').forEach(d => d.open = false);
  });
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
    try { saved = new Set(JSON.parse(localStorage.getItem('vowfern.saved') || '[]')); } catch {}
    syncSaved();
  }
  loadSaved();
  window.addEventListener('pageshow', loadSaved);
  window.addEventListener('storage', loadSaved);
  const slides = all('.scenery img');
  let current = 0;
  function changeSlide(direction) {
    current = (current + direction + slides.length) % slides.length;
    slides.forEach((image,i) => {
      image.classList.toggle('current', i === current);
      image.setAttribute('aria-hidden', String(i !== current));
    });
    all('.dots i').forEach((dot,i) => dot.classList.toggle('on', i === current));
    const place = one('#place');
    place.textContent = slides[current].dataset.location;
    if (!reduce.matches) place.animate([{opacity:0,transform:'translateY(5px)'}, {opacity:1,transform:'none'}],{duration:500});
  }
  const hero = one('.hero');
  if (hero) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking || reduce.matches) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = Math.min(75, Math.max(0, -hero.getBoundingClientRect().top) * .21);
        hero.style.setProperty('--shift', y + 'px');
        ticking = false;
      });
    }, {passive:true});
    let start;
    hero.addEventListener('touchstart', e => { start = e.target.closest('form') ? null : e.touches[0]; }, {passive:true});
    hero.addEventListener('touchend', e => {
      if (!start) return;
      const dx = start.clientX - e.changedTouches[0].clientX;
      if (Math.abs(dx)>60 && Math.abs(dx)>Math.abs(start.clientY-e.changedTouches[0].clientY)*1.5) changeSlide(Math.sign(dx));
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
    all('.card,.promo,.price-row,.reviews blockquote').forEach(card=>reveal.observe(card));
  }
})();
