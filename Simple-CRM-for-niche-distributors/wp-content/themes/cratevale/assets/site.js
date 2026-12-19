const nav = document.querySelector('#nav');
const toggle = document.querySelector('.menu');
function closeMenus() {
  nav?.classList.remove('open');
  toggle?.setAttribute('aria-expanded', 'false');
  nav?.querySelectorAll('details').forEach(menu => menu.open = false);
}
toggle?.addEventListener('click', () => {
  toggle.setAttribute('aria-expanded', String(nav.classList.toggle('open')));
});
document.addEventListener('click', e => {
  if (!e.target.closest('.menu, #nav') || e.target.closest('#nav a')) closeMenus();
  nav?.querySelectorAll('details').forEach(menu => {
    if (!menu.contains(e.target)) menu.open = false;
  });
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenus(); });

const tour = document.querySelector('#tour');
if (tour) {
  const panels = [...tour.querySelectorAll('.panel')];
  function present(id, scroll) {
    if (!panels.some(panel => panel.id === id)) id = 'pipeline';
    panels.forEach(panel => panel.hidden = panel.id !== id);
    tour.querySelectorAll('[data-tour]').forEach(a => a.setAttribute('aria-pressed', String(a.dataset.tour === id)));
    if (scroll) tour.scrollIntoView({block:'start'});
  }
  const hash = location.hash.slice(1);
  present(hash, false);
  if (panels.some(p => p.id === hash)) window.addEventListener('load', () => present(hash,true));
  document.querySelectorAll('[data-tour]').forEach(link => link.addEventListener('click', e => {
    e.preventDefault();
    present(link.dataset.tour, true);
    history.replaceState(null,'','#'+link.dataset.tour);
  }));
}

const search = document.querySelector('[data-search]');
const stage = document.querySelector('[data-filter]');
function filterSales() {
  const needle = search.value.trim().toLowerCase();
  const rows = document.querySelectorAll('a.record');
  let count = 0;
  rows.forEach(row => {
    row.hidden = !row.textContent.toLowerCase().includes(needle) ||
      Boolean(stage?.value && row.dataset.stage !== stage.value);
    if (!row.hidden) count++;
  });
  document.querySelector('.empty').hidden = count > 0;
}
if (search) {
  search.addEventListener('input', filterSales);
  stage?.addEventListener('change', filterSales);
  filterSales();
}
document.querySelectorAll('[data-confirm]').forEach(form => {
  form.addEventListener('submit', e => {
    if (!window.confirm(form.dataset.confirm)) e.preventDefault();
  });
});
document.querySelector('[data-copy]')?.addEventListener('click', async e => {
  const button = e.currentTarget;
  const link = document.querySelector('#invite');
  try {
    await navigator.clipboard.writeText(link.value);
    button.textContent = 'Link copied';
  } catch {
    link.select();
    button.textContent = 'Copy the selected link';
  }
});
document.querySelector('[name=customer]')?.addEventListener('change', e => {
  const match = [...e.target.list.options].find(opt => opt.value === e.target.value);
  if (match) e.target.form.elements.contact.value = match.dataset.contact;
});
if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
  const reveal = new IntersectionObserver(entries => entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    entry.target.animate([{opacity:0,transform:'translateY(18px)'},{opacity:1,transform:'none'}],
      {duration:480,easing:'ease-out'});
    reveal.unobserve(entry.target);
  }), {threshold:.1});
  document.querySelectorAll('.example,.faq,.tour .center,.plan,.stats').forEach(el => reveal.observe(el));
}
