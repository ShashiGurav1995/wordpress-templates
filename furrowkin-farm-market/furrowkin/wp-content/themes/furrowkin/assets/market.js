(() => {
  const one = selector => document.querySelector(selector);
  const all = selector => [...document.querySelectorAll(selector)];
  const menu = one('#menu');
  if (!menu) return;
  const mobile = matchMedia('(max-width: 940px)');
  const nav = one('#navigation');
  const tools = one('.tools');
  const sell = one('.sell');
  const signin = one('.signin');
  function placeLinks() {
    if (mobile.matches) {
      if (sell) nav.append(sell);
      if (signin) nav.append(signin);
    } else {
      if (sell) tools.prepend(sell);
      if (signin) tools.insertBefore(signin, tools.querySelector('.btn'));
    }
  }
  placeLinks();
  mobile.addEventListener('change',placeLinks);
  function toggleNav(show) {
    menu.setAttribute('aria-expanded',show);
    nav.classList.toggle('show',show);
  }
  menu.onclick = () => toggleNav(!nav.classList.contains('show'));
  document.addEventListener('click',e => { if (!e.target.closest('.site')) toggleNav(false); });
  document.addEventListener('keydown',e => { if(e.key==='Escape') toggleNav(false); });
  all('[data-open]').forEach(b => b.onclick = () => document.getElementById(b.dataset.open).showModal());
  all('[data-close]').forEach(b => b.onclick = () => b.closest('dialog').close());
  const photos = all('.scene');
  let index = 0;
  all('[data-step]').forEach(b => b.onclick = () => {
    index = (index + Number(b.dataset.step) + photos.length) % photos.length;
    photos.forEach((img,i) => img.classList.toggle('active',i===index));
    all('.slide-controls i').forEach((dot,i) => dot.classList.toggle('active',i===index));
  });
  const sort = one('[name="sort"]');
  if (sort) sort.onchange = () => sort.form.requestSubmit();
  const active = one('.categories [aria-current]');
  if (active) active.parentNode.scrollLeft = active.offsetLeft - active.parentNode.clientWidth/2 + active.offsetWidth/2;
  const qty = one('[data-cents]');
  if(qty) {
    const date = qty.form.elements.date;
    const storageKey = 'furrowkin:pickup:' + location.pathname;
    function updateTotal() {
      one('#total').textContent = '$' + (Number(qty.value)*Number(qty.dataset.cents)/100).toFixed(2);
    }
    qty.oninput = updateTotal;
    try {
      const selection = JSON.parse(sessionStorage.getItem(storageKey));
      if(selection && [...date.options].some(o=>o.value===selection.date)){
        date.value = selection.date;
        qty.value = selection.qty;
        updateTotal();
      }
      sessionStorage.removeItem(storageKey);
      qty.form.querySelectorAll('a').forEach(link => link.onclick = () => {
        if (qty.validity.valid) sessionStorage.setItem(storageKey, JSON.stringify({date:date.value,qty:qty.value}));
      });
    } catch {}
  }
  all('[name="role"]').forEach(field => field.onchange = () => {
    one('#farm-name').hidden = field.value !== 'seller';
    one('#farm-name input').required = field.value === 'seller';
  });
  const cfg = one('#saved-config').dataset;
  const account = Number(cfg.user);
  const key = 'furrowkin:saved:' + cfg.home;
  let saved = JSON.parse(cfg.items);
  if(!account) {
    try { saved = JSON.parse(localStorage.getItem(key) || '[]'); } catch {}
  }
  function sync() {
    one('.favorites i').hidden = !saved.length;
    const savedPage = one('#saved-items');
    all('[data-item]').forEach(button => {
      const liked = saved.includes(Number(button.dataset.item));
      button.setAttribute('aria-pressed',String(liked));
      if(savedPage) button.closest('.product').hidden = !liked;
    });
    if(savedPage) one('#no-saved').hidden = !!one('#saved-items .product:not([hidden]), #saved-items .empty');
  }
  let timer;
  function toast(text) {
    const node = one('.toast');
    node.textContent = text;
    node.hidden = false;
    clearTimeout(timer);
    timer = setTimeout(() => node.hidden = true,2500);
  }
  all('[data-item]').forEach(button => button.onclick = async () => {
    const id = Number(button.dataset.item);
    button.disabled = true;
    try {
      let liked = !saved.includes(id);
      if(account) {
        const body = new URLSearchParams({intent:'save',token:cfg.token,item:id,ajax:1});
        const result = await (await fetch(cfg.home,{method:'POST',body})).json();
        if(!result.success) throw Error();
        liked = result.data.saved;
      }
      const next = saved.filter(item => item!==id);
      if(liked) next.push(id);
      if(!account) localStorage.setItem(key,JSON.stringify(next));
      saved = next;
      sync();
      toast(liked?'Added to saved items':'Removed from saved items');
    } catch { toast('Could not update saved items. Please refresh.'); }
    finally { button.disabled=false; }
  });
  sync();
})();
