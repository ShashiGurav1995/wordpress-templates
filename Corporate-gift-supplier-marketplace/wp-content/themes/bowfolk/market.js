(() => {
  const find = selector => document.querySelector(selector);
  const nav = find('#links');
  const menu = find('button[aria-controls="links"]');
  const browse = find('.browse');
  const closeMenu = () => {
    nav.classList.remove('open');
    menu.setAttribute('aria-expanded','false');
    browse.open = false;
  };
  menu.addEventListener('click', () => {
    menu.setAttribute('aria-expanded',String(nav.classList.toggle('open')));
  });
  document.addEventListener('click', e => {
    if (!browse.contains(e.target)) browse.open = false;
    if (!nav.contains(e.target) && !menu.contains(e.target)) closeMenu();
    const opener = e.target.closest('[data-open]');
    if (opener) {
      const dialog = document.getElementById(opener.dataset.open);
      for (const key of ['q','qty','budget']) {
        const input = find('.search [name="' + key + '"]');
        if (input) dialog.querySelector('[name="' + key + '"]').value = input.value;
      }
      dialog.showModal();
    }
    if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
    const confirm = e.target.closest('[data-confirm]');
    if (confirm && !window.confirm(confirm.dataset.confirm)) e.preventDefault();
  });
  document.addEventListener('keydown',e => { if(e.key === 'Escape') closeMenu(); });
  document.querySelectorAll('.search,dialog form').forEach(form => {
    form.addEventListener('formdata',e => {
      for (const [k,v] of [...e.formData]) if (!v) e.formData.delete(k);
    });
  });
  const active = find('.cats [aria-current]');
  if (active) active.parentElement.scrollLeft = active.offsetLeft - active.parentElement.offsetLeft - 24;
  const business = find('#business');
  if (business) {
    const sync = () => {
      business.hidden = !find('[name="role"][value="seller"]').checked;
      business.querySelectorAll('input,textarea').forEach(f => f.required = !business.hidden);
    };
    document.querySelectorAll('[name="role"]').forEach(input => input.addEventListener('change',sync));
    sync();
  }
  const quantity = find('[data-price]');
  if (quantity) quantity.addEventListener('input',() => {
    find('#estimate').textContent = new Intl.NumberFormat('en-US',{style:'currency',currency:'USD'}).format(quantity.value * quantity.dataset.price);
  });
  const key = 'bowfolk.saved.' + find('.logo').pathname;
  let saved = new Set();
  try { saved = new Set(JSON.parse(localStorage.getItem(key) || '[]')); } catch {}
  const listing = find('#saved-list');
  const compare = find('#compare');
  function showSaved() {
    find('.saved').classList.toggle('marked',saved.size>0);
    const ids = [];
    document.querySelectorAll('[data-save]').forEach(b => {
      const on = saved.has(b.dataset.save);
      b.setAttribute('aria-pressed', String(on));
      if (listing) b.closest('.card').hidden = !on;
      if (on) ids.push(b.dataset.save);
    });
    if (listing) {
      listing.querySelector('.empty').hidden = !!ids.length;
      compare.hidden = ids.length < 2;
      const link = new URL(compare.href);
      link.searchParams.set('items',ids.join(','));
      compare.href = link;
    }
  }
  document.querySelectorAll('[data-save]').forEach(b => b.addEventListener('click',() => {
    const id = b.dataset.save;
    if(saved.has(id)) saved.delete(id); else saved.add(id);
    try { localStorage.setItem(key,JSON.stringify([...saved])); } catch { window.alert('Allow browser storage to keep your saved gifts.'); }
    showSaved();
  }));
  window.addEventListener('pageshow',() => {
    try { saved = new Set(JSON.parse(localStorage.getItem(key) || '[]')); } catch {}
    showSaved();
  });
  showSaved();
})();
