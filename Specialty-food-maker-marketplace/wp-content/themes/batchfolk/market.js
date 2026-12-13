(() => {
  const one = (selector, el = document) => el.querySelector(selector);
  const all = (selector, el = document) => [...el.querySelectorAll(selector)];
  const menu = one('nav details'), nav = one('nav'), hamburger = one('.hamburger');
  function toggleMenu(open) {
    nav.classList.toggle('open', open);
    hamburger.setAttribute('aria-expanded', open);
    if (!open) menu.open = false;
  }
  hamburger.onclick = () => toggleMenu(!nav.classList.contains('open'));
  document.addEventListener('click', event => {
    if (!event.target.closest('nav,.hamburger')) toggleMenu(false);
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') toggleMenu(false);
  });

  const hero = one('.hero'), slides = all('.slide'), dots = all('.dots button');
  if (hero) {
    let current = 0, start = 0;
    function show(index) {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === current);
        slide.inert = i !== current;
        slide.setAttribute('aria-hidden', i !== current);
        dots[i].setAttribute('aria-pressed', i === current);
      });
    }
    dots.forEach((button, i) => button.onclick = () => show(i));
    all('.arrows button').forEach((button, i) => button.onclick = () => show(current + (i ? 1 : -1)));
    hero.addEventListener('touchstart', e => start = e.touches[0].clientX, {passive:true});
    hero.addEventListener('touchend', e => {
      const dx = start - e.changedTouches[0].clientX;
      if (Math.abs(dx) > 65) show(current + Math.sign(dx));
    }, {passive:true});
  }

  const storeKey = 'batchfolk:' + one('.brand').pathname;
  let bag = {}, saved = [], timer;
  const basket = one('#basket'), favorites = one('#favorites');
  const toast = one('.toast');
  function notify(message, link) {
    clearTimeout(timer);
    toast.textContent = message;
    if (link) {
      const a = document.createElement('a');
      a.textContent = 'View bag';
      a.href = one('#count').parentElement.href;
      toast.appendChild(a);
    }
    toast.classList.add('on');
    timer = setTimeout(() => toast.classList.remove('on'), 3000);
  }
  function load() {
    try {
      const data = JSON.parse(localStorage.getItem(storeKey)) || {};
      bag = data.bag || {};
      saved = data.saved || [];
    } catch { notify('Browser storage unavailable'); }
  }
  function render() {
    const container = basket || favorites;
    if (container) {
      const cards = all('.card', container);
      let total = 0, count = 0;
      if (basket) {
        const live = new Set(cards.map(card => card.dataset.food));
        Object.keys(bag).forEach(id => { if (!live.has(id)) delete bag[id]; });
      }
      cards.forEach(card => {
        const id = card.dataset.food;
        card.hidden = basket ? !bag[id] : !saved.includes(id);
        if (card.hidden) return;
        count++;
        if (basket) {
          total += Math.round(Number(card.dataset.price)*100) * bag[id];
          one('.add',card).hidden = true;
          if (!one('.quantity',card)) {
            const qty = document.createElement('div');
            qty.className = 'quantity';
            qty.innerHTML = '<button aria-label="Decrease quantity">−</button><span></span><button aria-label="Increase quantity">+</button><button>Remove</button>';
            all('button',qty).forEach((button,i) => button.onclick = () => change(id,[-1,1,-99][i]));
            card.append(qty);
          }
          one('.quantity span',card).textContent = bag[id];
        }
      });
      one('.storage',container).hidden = !count;
      one('.empty',container).hidden = !!count;
      if (basket) {
        one('.checkout').hidden = !count;
        one('#sum').textContent = '$' + (total / 100).toFixed(2);
        if (one('input[name=items]')) one('input[name=items]').value = JSON.stringify(bag);
      }
    }
    one('#count').textContent = Object.values(bag).reduce((a,b)=>a+b,0);
    all('[data-save]').forEach(button => button.setAttribute('aria-pressed',saved.includes(button.dataset.save)));
  }
  function persist() {
    render();
    try { localStorage.setItem(storeKey, JSON.stringify({bag,saved})); }
    catch { notify('Cannot save. Enable browser storage.'); }
  }
  function change(id,delta) {
    bag[id] = Math.min(99,(bag[id] || 0)+delta);
    if (bag[id]<=0) delete bag[id];
    persist();
  }
  all('[data-add]').forEach(button => button.onclick = () => {
    change(button.dataset.add,1);
    notify('Added to bag',true);
  });
  all('[data-save]').forEach(button => button.onclick = () => {
    const id = button.dataset.save;
    if (saved.includes(id)) {
      saved = saved.filter(item=>item!==id);
      notify('Removed from saved foods');
    } else {
      saved.push(id);
      notify('Saved to favorites');
    }
    persist();
  });
  load();
  const url = new URL(location.href);
  if (url.searchParams.has('flash')) {
    if (one('.notice[data-booked]')) bag = {};
    url.searchParams.delete('flash');
    history.replaceState(null,'',url);
  }
  persist();
  window.addEventListener('pageshow',()=>{load();render();});
  window.addEventListener('storage',()=>{load();render();});
})();
