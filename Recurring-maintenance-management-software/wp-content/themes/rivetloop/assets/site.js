const one = (selector, parent=document) => parent.querySelector(selector);
const all = (selector, parent=document) => [...parent.querySelectorAll(selector)];
const menu = one('.mobile');
menu?.addEventListener('click', () => menu.setAttribute('aria-expanded', one('nav').classList.toggle('open')));
function closeMenus(target) {
  all('nav details').forEach(item => { if (!item.contains(target)) item.open=false; });
  if(menu && !target?.closest('.mobile, nav summary')) {
    menu.setAttribute('aria-expanded','false');
    one('nav').classList.remove('open');
  }
}
document.addEventListener('click',e => closeMenus(e.target));
document.addEventListener('keydown',e => { if(e.key==='Escape') closeMenus(null); });
if('IntersectionObserver' in window){
  const observer = new IntersectionObserver(entries=>entries.forEach(entry=>{
    if(entry.isIntersecting) {
      entry.target.classList.remove('waiting');
      observer.unobserve(entry.target);
    }
  }));
  all('.reveal').forEach(node=>{node.classList.add('waiting');observer.observe(node)});
}
all('[data-confirm]').forEach(form=>form.addEventListener('submit',e=>{
  if(!confirm(form.dataset.confirm)) e.preventDefault();
}));
all('[data-dialog]').forEach(btn=>btn.addEventListener('click',()=>{
  const dialog=document.getElementById(btn.dataset.dialog);
  dialog.showModal();
}));
all('dialog .close').forEach(btn=>btn.addEventListener('click',()=>btn.closest('dialog').close()));
one('#search')?.addEventListener('input',e=>{
  const value=e.target.value.trim().toLowerCase();
  all('.job').forEach(row=>row.hidden=!row.textContent.toLowerCase().includes(value));
  one('#no-results').hidden=!!one('.job:not([hidden])');
});
one('#copy')?.addEventListener('click',async e=>{
  const input=one('#invite-link');
  input.select();
  try {await navigator.clipboard.writeText(input.value); e.target.textContent='Copied';}
  catch {e.target.textContent='Select and copy';}
});
one('#tour-action')?.addEventListener('click',e=>{
  const done=one('.demo').classList.toggle('done');
  e.currentTarget.textContent=done?'Reset demo':'Mark complete';
  one('#next-date').textContent=done?'July 15':'June 15';
  one('#tour-status').textContent=done?'Completed June 15 · The next visit is scheduled.':'Due today · June 15';
  one('#tour-title').textContent=done?'Next visit':'Today’s job';
});
