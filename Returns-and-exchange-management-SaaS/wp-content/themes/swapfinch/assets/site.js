const menu=document.querySelector('#toggle'),nav=document.querySelector('#nav');
function dismiss(keep){
  nav?.querySelectorAll('details').forEach(el=>{if(el!==keep)el.open=false});
  if(!keep){
    nav?.classList.remove('open');
    menu?.setAttribute('aria-expanded','false');
  }
}
menu?.addEventListener('click',()=>menu.setAttribute('aria-expanded',nav.classList.toggle('open')));
document.addEventListener('click',e=>{
  if(!menu?.contains(e.target))dismiss(e.target.closest('nav summary')?.parentNode);
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')dismiss()});
const auth=document.querySelector('.auth');
auth?.addEventListener('submit',()=>{auth.setAttribute('aria-busy','true');auth.querySelector('button').disabled=true});
window.addEventListener('pageshow',()=>{if(auth){auth.removeAttribute('aria-busy');auth.querySelector('button').disabled=false}});
if('IntersectionObserver' in window){
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
    if(entry.isIntersecting){
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  }));
  document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
}
