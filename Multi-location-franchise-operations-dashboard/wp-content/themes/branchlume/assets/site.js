(() => {
'use strict';
const menu=document.querySelector('#mobile-menu');
const nav=document.querySelector('#navigation');
const close=()=>{
    nav?.classList.remove('open');
    menu?.setAttribute('aria-expanded','false');
};
menu?.addEventListener('click',()=>menu.setAttribute('aria-expanded',nav.classList.toggle('open')));
document.addEventListener('click',e=>{
    for (const item of document.querySelectorAll('nav details')) {
        if (!item.contains(e.target) || e.target.closest('a')) item.open=false;
    }
    if(!e.target.closest('#mobile-menu, #navigation summary')) close();
});
document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){
        close();
        for (const item of document.querySelectorAll('nav details')) item.open=false;
    }
});
for(const button of document.querySelectorAll('[data-copy]')){
    button.onclick=async()=>{
        const input=button.previousElementSibling;
        input.select();
        try{await navigator.clipboard.writeText(input.value);button.textContent='Copied'}
        catch{button.textContent='Select & copy'}
    };
}
for (const form of document.querySelectorAll('[data-confirm]')) form.onsubmit=()=>confirm(form.dataset.confirm);
for (const role of document.querySelectorAll('select[name=role]')){
    const location=role.form.querySelector('select[name=location]');
    role.onchange=()=>location.closest('label').hidden=role.value==='Manager';
    role.onchange();
}
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        for(const entry of entries) if(entry.isIntersecting){
            observer.unobserve(entry.target);
            entry.target.animate([{opacity:0,transform:'translateY(18px)'},{opacity:1,transform:'none'}],{duration:460,easing:'ease-out'});
        }
    });
    document.querySelectorAll('.cards article,.faq details,.end h2').forEach(el=>observer.observe(el));
}
})();
