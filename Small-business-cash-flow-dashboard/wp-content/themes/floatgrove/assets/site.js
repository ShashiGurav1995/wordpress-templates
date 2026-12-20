const menu = document.querySelector('#menu');
const navigation = document.querySelector('#navigation');
document.querySelector('.auth')?.addEventListener('submit', e=>{
  e.target.setAttribute('aria-busy','true');
  e.target.querySelector('button').disabled=true;
});
window.addEventListener('pageshow',()=>{
  document.querySelector('.auth')?.removeAttribute('aria-busy');
  const button=document.querySelector('.auth button');
  if(button)button.disabled=false;
});
function closeMenus(except) {
  document.querySelectorAll('nav details').forEach(el => {
    if (el !== except) el.open = false;
  });
  if (!except) {
    navigation?.classList.remove('open');
    menu?.setAttribute('aria-expanded','false');
  }
}
menu?.addEventListener('click', () => menu.setAttribute('aria-expanded',navigation.classList.toggle('open')));
document.addEventListener('click', e => {
  if (!menu?.contains(e.target)) closeMenus(e.target.closest('nav summary')?.parentElement);
});
document.addEventListener('keydown',e=>{if(e.key==='Escape') closeMenus()});
if ('IntersectionObserver' in window) {
  const reveal = new IntersectionObserver(items=>items.forEach(item=>{
    if (item.isIntersecting) {
      item.target.classList.add('seen');
      reveal.unobserve(item.target);
    }
  }));
  document.querySelectorAll('.below').forEach(el=>reveal.observe(el));
}
