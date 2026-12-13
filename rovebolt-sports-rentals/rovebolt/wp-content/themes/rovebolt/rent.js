(() => {
  const one=(q,el=document)=>el.querySelector(q);
  const all=(q,el=document)=>Array.from(el.querySelectorAll(q));
  const menu=one('.mobile');
  menu?.addEventListener('click',()=>menu.setAttribute('aria-expanded',one('.nav').classList.toggle('open')));
  document.addEventListener('keydown',e=>{
    if(menu && e.key==='Escape'){
      one('.nav').classList.remove('open');
      menu.setAttribute('aria-expanded','false');
    }
  });
  const reduce=matchMedia('(prefers-reduced-motion:reduce)');
  const storage='rovebolt:'+one('.brand').pathname;
  let saved=[],refresh,timer;
  try{saved=JSON.parse(localStorage.getItem(storage)||'[]');}catch{}
  const toast=message=>{
    const box=one('.toast');
    box.textContent=message;
    box.hidden=false;
    clearTimeout(timer);
    timer=setTimeout(()=>box.hidden=true,2400);
  };
  all('[data-save]').forEach(button=>{
    const id=button.dataset.save;
    button.setAttribute('aria-pressed',saved.includes(id));
    button.onclick=()=>{
      const add=!saved.includes(id);
      saved=add?[...saved,id]:saved.filter(x=>x!==id);
      try{localStorage.setItem(storage,JSON.stringify(saved));}catch{toast('Browser storage unavailable');return;}
      button.setAttribute('aria-pressed',add);
      toast(add?'Added to saved gear':'Removed from saved gear');
      if(one('[data-shortlist="1"]')) refresh();
    };
  });
  const url=new URL(location.href);
  const get=k=>url.searchParams.get(k)||'';
  const days=(a,b)=>1+(Date.parse(b)-Date.parse(a))/86400000;
  const short=date=>new Date(date+'T12:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric'});
  function dates(form,gear){
    const {pickup:a,return_on:b}=form.elements;
    const busy=gear?JSON.parse(gear.dataset.busy):[];
    const update=()=>{
      b.min=a.value||a.min;
      if(b.value && b.value<b.min) b.value=b.min;
      const n=days(a.value,b.value);
      const conflict=busy.some(x=>x>=a.value && x<=b.value);
      const error=n>30?'Choose up to 30 days.':conflict?'These dates overlap an existing rental.':'';
      b.setCustomValidity(error);
      if(gear) one('output',gear).textContent=error||(n>0?n+' day'+(n===1?'':'s')+' · $'+(n*Number(gear.dataset.rate)).toLocaleString('en-US')+' total':'Choose both dates for your total.');
    };
    a.value=get('pickup');
    b.value=get('return_on');
    a.oninput=b.oninput=update;
    update();
    return update;
  }
  const booking=one('.booking');
  if(booking && one('.request',booking)){
    const form=one('.request',booking);
    const update=dates(form,booking);
    const key='draft:'+location.pathname;
    try{
      if(!document.body.classList.contains('logged-in')){
        all('form',booking).forEach(f=>f.addEventListener('submit',()=>{
          const {mode,pickup,return_on,message}=f.elements;
          sessionStorage.setItem(key,JSON.stringify({mode:mode.value,pickup:pickup?.value,return_on:return_on?.value,message:message.value,at:Date.now()}));
        }));
      }else{
        const draft=JSON.parse(sessionStorage.getItem(key));
        sessionStorage.removeItem(key);
        if(draft && Date.now()-draft.at<900000){
          const f=draft.mode==='book'?form:one('details form',booking);
          for(const k of ['pickup','return_on','message']) if(f.elements[k]) f.elements[k].value=draft[k];
          update();
          if(f.closest('details')) f.closest('details').open=true;
          f.scrollIntoView({block:'center'});
          toast('Review your request before sending');
        }
      }
    }catch{}
  }
  const directory=one('.directory');
  if(!directory) return;
  const shortlist=directory.dataset.shortlist==='1';
  const search=one('.finder'),grid=one('.cards');
  const cards=all('.card'),more=one('.more');
  const state={};
  for(const name of ['q','sport','area','price','rating','sort','condition','pickup','return_on']) state[name]=get(name);
  let expanded=false;
  function modal(selector,trigger,handler){
    const dialog=one(selector);
    if(!dialog) return;
    const form=one('form',dialog);
    const change=selector==='#dates'?dates(form):null;
    one(trigger).onclick=()=>{
      if(search){
        state.q=search.elements.q.value.trim();
        state.area=search.elements.area.value;
      }
      for(const f of form.elements) if(f.name) f.value=state[f.name]||'';
      change?.();
      dialog.showModal();
    };
    one('.close',form).onclick=()=>dialog.close();
    form.onsubmit=e=>{
      e.preventDefault();
      Object.assign(state,Object.fromEntries(new FormData(form)));
      dialog.close();
      handler();
    };
    if(change) form.onreset=e=>{
      e.preventDefault();
      form.elements.pickup.value=form.elements.return_on.value='';
      change();
      form.elements.pickup.required=form.elements.return_on.required=false;
      form.requestSubmit();
      form.elements.pickup.required=form.elements.return_on.required=true;
    };
  }
  modal('#filter','.filter',()=>refresh(true));
  modal('#dates','.dates',()=>refresh(true));
  if(search) search.onsubmit=e=>{
    e.preventDefault();
    state.q=search.elements.q.value.trim();
    state.area=search.elements.area.value;
    state.sport='';
    refresh(true);
    directory.scrollIntoView();
  };
  all('[data-cat]').forEach(b=>b.onclick=()=>{
    state.sport=b.dataset.cat;
    state.q='';
    b.scrollIntoView({block:'nearest',inline:'nearest'});
    refresh(true);
  });
  refresh=(push=false,keep=false)=>{
    if(!keep) expanded=false;
    const s=state;
    if(search){
      search.elements.q.value=s.q;
      search.elements.area.value=s.area;
      one('.dates small').textContent=s.pickup && s.return_on?short(s.pickup)+' – '+short(s.return_on):'Add dates';
    }
    all('[data-cat]').forEach(btn=>btn.setAttribute('aria-pressed',btn.dataset.cat===s.sport));
    const count=[s.area,s.condition,s.price,s.rating,s.sort].filter(Boolean).length;
    one('.filter span').textContent=count?'('+count+')':'';
    const matches=cards.filter(c=>{
      const d=c.dataset;
      const desc=(d.sport+' '+one('h3',c).textContent).toLowerCase();
      return (!shortlist||saved.includes(one('.save',c).dataset.save))
        && (!s.sport||d.sport===s.sport)
        && (!s.area||d.area===s.area)
        && (!s.condition||d.condition===s.condition)
        && (!s.price||Number(d.price)<=Number(s.price))
        && (!s.rating||Number(d.rating)>=Number(s.rating))
        && (!s.pickup||!s.return_on||!JSON.parse(d.busy).some(x=>x>=s.pickup&&x<=s.return_on))
        && s.q.toLowerCase().split(/\s+/).every(word=>desc.includes(word.replace(/s$/,'')));
    });
    if(s.sort==='low') matches.sort((a,b)=>a.dataset.price-b.dataset.price);
    if(s.sort==='high') matches.sort((a,b)=>b.dataset.rating-a.dataset.rating);
    const filtered=count||s.q||s.sport||s.pickup;
    one('.heading h2').textContent=filtered?matches.length+' '+(s.sport?s.sport.toLowerCase()+' ':'')+(matches.length===1?'rental':'rentals'):shortlist?'Your favorites':expanded?'All rentals':'Popular rentals';
    const limit=matchMedia('(min-width:741px) and (max-width:940px)').matches?6:8;
    const shown=expanded?matches:matches.slice(0,limit);
    cards.forEach(c=>c.hidden=!shown.includes(c));
    shown.forEach((c,i)=>{
      grid.append(c);
      const link=one('a',c),detail=new URL(link.href);
      for(const key of ['pickup','return_on']) s[key]?detail.searchParams.set(key,s[key]):detail.searchParams.delete(key);
      link.href=detail;
      if(!reduce.matches && c.animate) c.animate([{opacity:.78,transform:'translateY(14px)'},{opacity:1,transform:'none'}],{duration:350,delay:i*34,fill:'backwards',easing:'ease-out'});
    });
    more.hidden=matches.length<=limit;
    more.firstChild.nodeValue=expanded?'Show less ':'View all ';
    one('.empty').hidden=!!matches.length;
    if(push){
      for(const [key,val] of Object.entries(s)) val?url.searchParams.set(key,val):url.searchParams.delete(key);
      history.replaceState(null,'',url);
    }
  };
  more.onclick=()=>{expanded=!expanded;refresh(false,true);directory.scrollIntoView();};
  refresh();
})();
