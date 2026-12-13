(() => {
  const one = (s, el = document) => el.querySelector(s);
  const all = (s, el = document) => Array.from(el.querySelectorAll(s));
  const motion = matchMedia('(prefers-reduced-motion: no-preference)');
  const animate = (node, frames, duration, delay = 0) => {
    if (motion.matches && node.animate) node.animate(frames, {duration, delay, easing:'cubic-bezier(.21,.76,.22,1)', fill:'backwards'});
  };
  const menu = one('.hamburger');
  if ('IntersectionObserver' in window && motion.matches) {
    const reveal = new IntersectionObserver(entries=>{
      for(const entry of entries) if(entry.isIntersecting){
        const node=entry.target;
        reveal.unobserve(node);
        const n=Array.from(node.parentElement.children).indexOf(node);
        animate(node,[{opacity:.74, transform:'perspective(850px) translateY(26px) rotateX(-5deg)'},{opacity:1,transform:'none'}],580,(n%4)*65);
      }
    },{threshold:.08});
    all('.steps .panel,.review,.guide-banner,.booking,.profile-intro,.thread').forEach(el=>reveal.observe(el));
  }
  menu?.addEventListener('click', () => menu.setAttribute('aria-expanded', one('#menu').classList.toggle('open')));
  document.addEventListener('keydown', e => {
    if(e.key==='Escape' && menu) {
      one('#menu').classList.remove('open');
      menu.setAttribute('aria-expanded','false');
    }
  });
  const hero = one('.hero'), art = one('.art');
  if (hero && motion.matches) {
    hero.addEventListener('pointermove', e => {
      const box = hero.getBoundingClientRect();
      art.style.setProperty('--mx', (e.clientX-box.left-box.width/2)*.02+'px');
      art.style.setProperty('--my', (e.clientY-box.top-box.height/2)*.045+'px');
    });
    let frame = false;
    window.addEventListener('scroll', () => {
      if(frame || !motion.matches) return;
      frame = true;
      requestAnimationFrame(() => {
        art.style.setProperty('--depth', Math.min(14, window.scrollY*.045)+'px');
        frame=false;
      });
    }, {passive:true});
  }
  let saved = [];
  const storageKey = 'tutorplume:saved:'+one('.brand').pathname;
  try { saved = JSON.parse(localStorage.getItem(storageKey) || '[]'); } catch {}
  let timer;
  const toast = msg => {
    const box=one('.toast');
    box.hidden=false;
    box.textContent=msg;
    clearTimeout(timer);
    timer=setTimeout(()=>box.hidden=true,2400);
  };
  const directory=one('.directory');
  const shortlist=directory?.dataset.saved==='1';
  let refresh;
  all('[data-save]').forEach(button => {
    const id = button.dataset.save;
    button.setAttribute('aria-pressed', saved.includes(id));
    button.addEventListener('click', () => {
      const add=!saved.includes(id);
      saved=add?[...saved,id]:saved.filter(x=>x!==id);
      try {localStorage.setItem(storageKey,JSON.stringify(saved));} catch {toast('Device storage is disabled');return;}
      button.setAttribute('aria-pressed',add);
      toast(add?'Tutor saved':'Removed from saved tutors');
      if(shortlist) refresh();
    });
  });
  const forms=all('.lesson-form');
  if(forms.length){
    const key='tp-draft:'+location.pathname;
    try {
      if(!document.body.classList.contains('logged-in')){
        forms.forEach(form=>form.addEventListener('submit',()=>{
          const draft={time:Date.now()};
          for(const field of ['mode','date','hour','message']) draft[field]=form.elements[field]?.value;
          sessionStorage.setItem(key,JSON.stringify(draft));
        }));
      }else{
        const draft=JSON.parse(sessionStorage.getItem(key));
        sessionStorage.removeItem(key);
        if(draft && Date.now()-draft.time<15*60*1000){
          const form=forms.find(f=>f.elements.mode.value===draft.mode);
          for(const field of ['date','hour','message']) if(form.elements[field]) form.elements[field].value=draft[field];
          if(form.closest('details')) form.closest('details').open=true;
          form.scrollIntoView({block:'center'});
          toast('Review your request before sending');
        }
      }
    }catch{}
    const busy=JSON.parse(one('.booking').dataset.busy);
    const {date,hour}=forms[0].elements;
    const updateHours=()=>{
      for(const option of hour.options) option.disabled=(busy[date.value]||[]).includes(Number(option.value));
      if(!hour.value || hour.selectedOptions[0].disabled) hour.value=one('option:enabled',hour)?.value||'';
    };
    for(const option of date.options) option.disabled=Array.from(hour.options).every(h=>(busy[option.value]||[]).includes(Number(h.value)));
    if(!date.value || date.selectedOptions[0].disabled) date.value=one('option:enabled',date)?.value||'';
    if(!date.value){
      forms[0].hidden=true;
      forms[0].insertAdjacentHTML('beforebegin','<p>No available times in the next four weeks. Send an enquiry to discuss dates.</p>');
    }
    date.onchange=updateHours;
    updateHours();
  }
  if (!directory) return;
  const dialog=one('#filters'), filters=one('form',dialog), search=one('.search');
  const grid=one('.cards'), cards=all('.card'), buttons=all('[data-subject]');
  const [prev,next]=all('.pager button'), expand=one('.all');
  const url=new URL(location.href);
  let subject=url.searchParams.get('subject')||'', query=url.searchParams.get('q')||'';
  let page=0, expanded=false, matched=[], direction=0;
  if (search) search.elements.q.value=query;
  for (const field of filters.elements) {
    if (field.name && url.searchParams.has(field.name)) field.value=url.searchParams.get(field.name);
  }
  const size=()=>getComputedStyle(grid).gridTemplateColumns.split(' ').length===3?3:4;
  const draw=()=>{
    const per=size(), pages=Math.ceil(matched.length/per);
    if(page>=pages) page=0;
    const shown=expanded?matched:matched.slice(page*per,page*per+per);
    cards.forEach(c=>c.hidden=!shown.includes(c));
    shown.forEach((c,i)=>{
      grid.append(c);
      animate(c,[{opacity:direction ? .32 : .74,transform:'translate('+direction*35+'px,12px) scale(.976)'},{opacity:1,transform:'none'}],460,50*i);
    });
    one('.empty').hidden=!!matched.length;
    one('.pager').hidden=pages<2 || expanded;
    expand.hidden=pages<2;
    expand.firstChild.nodeValue=expanded?'Show fewer tutors ':'Show all tutors ';
    expand.querySelector('svg').style.rotate=expanded?'180deg':'';
    direction=0;
  };
  refresh=(push=false)=>{
    const f=Object.fromEntries(new FormData(filters));
    if(search) search.elements.area.value=f.area;
    buttons.forEach(b=>b.setAttribute('aria-pressed',b.dataset.subject===subject));
    const count=Object.values(f).filter(Boolean).length;
    one('.filter span').textContent=count?'('+count+')':'';
    matched=cards.filter(card=>{
      const d=card.dataset;
      return (!shortlist || saved.includes(one('.save',card).dataset.save))
        && (!subject || d.sub===subject)
        && (!query || query.trim().toLowerCase().split(/\s+/).every(part=>d.key.toLowerCase().includes(part)))
        && (!f.area || d.area===f.area)
        && (!f.level || d.level===f.level)
        && (!f.price || Number(d.price)<=Number(f.price))
        && (!f.rating || Number(d.rating)>=Number(f.rating))
        && (!f.days || d.days.split(',').includes(f.days));
    });
    if(f.sort==='low') matched.sort((a,b)=>a.dataset.price-b.dataset.price);
    if(f.sort==='high') matched.sort((a,b)=>b.dataset.rating-a.dataset.rating);
    one('.heading h2').textContent=count||subject||query?matched.length+' '+(subject?subject+' ':'')+(matched.length===1?'tutor':'tutors'):shortlist?'Your shortlist':'Featured tutors';
    page=0;
    expanded=false;
    if(push){
      for(const [key,val] of Object.entries({...f,subject,q:query})){
        if(val) url.searchParams.set(key,val); else url.searchParams.delete(key);
      }
      history.replaceState(null,'',url);
    }
    draw();
  };
  buttons.forEach(b=>b.addEventListener('click',()=>{
    subject=b.dataset.subject;
    query='';
    if(search) search.elements.q.value='';
    b.scrollIntoView({block:'nearest',inline:'nearest'});
    refresh(true);
  }));
  search?.addEventListener('submit',e=>{
    e.preventDefault();
    subject='';
    query=search.elements.q.value.trim();
    filters.elements.area.value=search.elements.area.value;
    refresh(true);
    directory.scrollIntoView({block:'start'});
  });
  let snapshot;
  one('.filter').onclick=()=>{
    snapshot=Object.fromEntries(new FormData(filters));
    dialog.showModal();
  };
  one('.close').onclick=()=>dialog.close('cancel');
  dialog.addEventListener('cancel',()=>dialog.returnValue='cancel');
  dialog.addEventListener('close',()=>{
    if(dialog.returnValue!=='apply') for(const [key,val] of Object.entries(snapshot)) filters.elements[key].value=val;
  });
  filters.onsubmit=e=>{e.preventDefault();dialog.close('apply');refresh(true);};
  prev.onclick=()=>{direction=-1;page=(page+Math.ceil(matched.length/size())-1)%Math.ceil(matched.length/size());draw();};
  next.onclick=()=>{direction=1;page++;draw();};
  expand.onclick=()=>{expanded=!expanded;page=0;draw();if(!expanded)directory.scrollIntoView();};
  refresh();
  for(const width of [950,740]) matchMedia('(max-width:'+width+'px)').addEventListener('change',draw);
})();
