(() => {
 const $ = (s,root=document) => root.querySelector(s);
 const all = (s,root=document) => [...root.querySelectorAll(s)];
 const reduced = matchMedia('(prefers-reduced-motion: reduce)');
 const nav = $('#nav'), toggle = $('#toggle'), menu = $('details.browse');
 function toggleNav(open){
   nav.classList.toggle('active',open);
   toggle.setAttribute('aria-expanded',open);
 }
 toggle.addEventListener('click',()=>toggleNav(!nav.classList.contains('active')));
 document.addEventListener('click',e=>{
    if(!menu.contains(e.target))menu.open=false;
    if(!nav.contains(e.target) && !toggle.contains(e.target))toggleNav(false);
 });
 document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){menu.open=false;toggleNav(false);}
 });
 all('[data-open]').forEach(b=>b.onclick=()=>document.getElementById(b.dataset.open).showModal());
 all('dialog').forEach(d=>{
    $('[data-close]',d).onclick=()=>d.close();
    d.addEventListener('click',e=>{if(e.target===d && !d.matches(':hover'))d.close()});
 });
 all('.shelf').forEach(s=>{
    const track=$('.track',s), prev=$('.prev',s), next=$('.next',s);
    const update=()=>{
        prev.disabled=track.scrollLeft<2;
        next.disabled=track.scrollLeft+track.clientWidth>=track.scrollWidth-2;
        prev.hidden=next.hidden=track.scrollWidth<=track.clientWidth;
    };
    for(const b of [prev,next]) b.onclick=()=>{
        const step=$('.card',track).getBoundingClientRect().width+parseFloat(getComputedStyle(track).gap);
        track.scrollBy({left:(b===prev?-1:1)*step*Math.max(1,Math.round(track.clientWidth/step)),behavior:reduced.matches?'instant':'smooth'});
    };
    track.addEventListener('scroll',update,{passive:true});
    new ResizeObserver(update).observe(track);
    update();
 });
 const strip=$('.scroll');
 if(strip){
    const fade=()=>strip.classList.toggle('end',strip.scrollLeft+strip.clientWidth>=strip.scrollWidth-2);
    strip.addEventListener('scroll',fade,{passive:true});
    new ResizeObserver(fade).observe(strip);
    const active=$('[aria-current]',strip);
    if(active)strip.scrollLeft=active.offsetLeft-strip.offsetLeft-(strip.clientWidth-active.clientWidth)/2;
    fade();
 }
 window.addEventListener('pageshow',e=>{if(e.persisted){try{saved=JSON.parse(localStorage.getItem(storage)||'[]');sync()}catch{}}});
 const storage='lotfold-saved-'+$('.logo').pathname;
 let saved=[];
 try{saved=JSON.parse(localStorage.getItem(storage)||'[]');if(!Array.isArray(saved))saved=[];}catch{}
 function sync(){
    $('.saved i').hidden=!saved.length;
    all('[data-save]').forEach(b=>{
        b.setAttribute('aria-pressed',saved.includes(b.dataset.save));
    });
    const list=$('#saved-lots');
    if(list){
        all('[data-lot]',list).forEach(c=>c.hidden=!saved.includes(c.dataset.lot));
        $('.empty',list).hidden=!!$('.card:not([hidden])',list);
    }
 }
 let timer;
 all('[data-save]').forEach(b=>b.onclick=()=>{
    const id=b.dataset.save, remove=saved.includes(id);
    saved=remove?saved.filter(x=>x!==id):saved.concat(id);
    const toast=$('#toast');
    toast.textContent=remove?'Removed from saved lots':'Lot saved';
    try{localStorage.setItem(storage,JSON.stringify(saved));}catch{toast.textContent='Browser storage unavailable';}
    toast.classList.add('show');
    clearTimeout(timer);
    timer=setTimeout(()=>toast.classList.remove('show'),1800);
    sync();
 });
 sync();
 if(!reduced.matches && 'IntersectionObserver' in window){
    const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
       if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target);}
    }),{threshold:.06});
    all('.reveal').forEach(el=>{el.classList.add('waiting');observer.observe(el)});
 }
 all('[data-reserve]').forEach(btn=>btn.onclick=()=>{
    const msg=btn.form.elements.body;
    msg.required=btn.value==='enquire';
 });
})();