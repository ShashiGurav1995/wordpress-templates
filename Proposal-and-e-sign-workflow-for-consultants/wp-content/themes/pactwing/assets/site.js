'use strict';
(() => {
  const one = (s, root=document) => root.querySelector(s);
  const all = (s, root=document) => [...root.querySelectorAll(s)];
  const nav = one('#primary'), hamburger = one('.hamb');
  const toggleNav = (open) => {
    nav?.classList.toggle('opened',open);
    hamburger?.setAttribute('aria-expanded', String(open));
  };
  const closeMenus = (except) => all('#primary details').forEach(el => {
    if(el !== except) el.open=false;
  });
  hamburger?.addEventListener('click',()=>toggleNav(!nav.classList.contains('opened')));
  document.addEventListener('click',e=>{
    closeMenus(e.target.closest('#primary details'));
    if(e.target.closest('#primary a') || !e.target.closest('.top')) {
      toggleNav(false);
      closeMenus();
    }
  });
  document.addEventListener('keydown',e=>{
    if(e.key==='Escape'){closeMenus();toggleNav(false);}
  });
  if('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion:reduce)').matches){
    const observer=new IntersectionObserver(items=>items.forEach(item=>{
      if(item.isIntersecting){item.target.classList.add('arrived');observer.unobserve(item.target);}
    }));
    all('.reveal').forEach(el=>{el.classList.add('waiting');observer.observe(el);});
  }
  const dialog=one('#tour');
  if(dialog){
    const form=one('#sample'), fields=form.elements;
    let step=0;
    const client=one('.sample-client');
    const scopes={
      'Brand Strategy':one('.sample-scope').textContent,
      'Growth Consulting':'Three growth planning sessions and a 90-day customer acquisition plan.',
      'Operations Audit':'Review five internal processes and deliver a report on potential improvements.',
      'Market Research':'Interview ten buyers and deliver a market opportunity report within six weeks.'
    };
    all('[data-project]').forEach(button=>{
      const row=button.cloneNode(true);
      row.type='button';
      row.textContent=button.dataset.project+' · '+button.dataset.client+' · '+button.dataset.fee;
      one('#sample-rows').append(row);
    });
    function show(n){
      step=n;
      all('section',form).forEach((el,i)=>{
        el.hidden=i!==n;
        all('input',el).forEach(input=>input.disabled=i!==n);
      });
      const summary=fields.title.value+' · $'+Number(fields.fee.value).toLocaleString('en-US')+' · '+client.textContent;
      all('.sample-summary').forEach(el=>el.textContent=summary);
      all('.script',form).forEach(el=>el.textContent=fields.signature.value);
      one('#signed-by').textContent=fields.signature.value;
      one('.back').hidden=n===0;
      one('.back').textContent=n>=3?'Start over':'Back';
      one('.next').textContent=['Review proposal','Open as client','Sign proposal'][n]||'';
      one('.next').hidden=n>=3;
      one('.actions a',form).hidden=n<3;
      if(!dialog.open) dialog.showModal();
      one('h2',all('section',form)[n]).setAttribute('tabindex','-1');
      one('h2',all('section',form)[n]).focus();
    }
    all('[data-demo]').forEach(btn=>btn.addEventListener('click',()=>{
      form.reset();
      client.textContent=btn.dataset.client||'Layers';
      if(btn.dataset.project){
        fields.title.value=btn.dataset.project;
        fields.fee.value=btn.dataset.fee.replace(/[^0-9]/g,'');
      }
      all('.sample-scope').forEach(el=>el.textContent=scopes[fields.title.value]);
      show(Number(btn.dataset.demo));
    }));
    one('.close').onclick=()=>dialog.close();
    dialog.onclick=e=>{if(e.target===dialog && !dialog.matches(':hover'))dialog.close();};
    form.onsubmit=e=>{e.preventDefault();if(step<3)show(step+1);};
    fields.signature.oninput=()=>one('.script',form).textContent=fields.signature.value;
    one('.back').onclick=()=>show(step>=3?0:step-1);
    one('.range').onclick=()=>{
      const period=one('.range span');
      period.textContent=period.textContent==='Last 30 days'?'Last 7 days':'Last 30 days';
      all('[data-week]').forEach(el=>{
        [el.dataset.week,el.textContent]=[el.textContent,el.dataset.week];
      });
    };
  }
  all('[data-copy]').forEach(btn=>btn.onclick=async()=>{
    const input=btn.previousElementSibling;
    input.select();
    try{
      await navigator.clipboard.writeText(input.value);
      btn.textContent='Copied';
    }catch{
      btn.textContent=document.execCommand('copy')?'Copied':'Select and copy';
    }
    setTimeout(()=>btn.textContent='Copy link',2200);
  });
  all('[data-confirm]').forEach(btn=>btn.onclick=e=>{if(!confirm(btn.dataset.confirm))e.preventDefault();});
  one('[data-print]')?.addEventListener('click',()=>window.print());
  one('[data-sign]')?.addEventListener('input',e=>one('.script').textContent=e.target.value);
  function filter(){
    const text=one('#filter').value.toLowerCase(), status=one('#status').value;
    const rows=all('.proposal-row');
    rows.forEach(row=>row.hidden=(!row.textContent.toLowerCase().includes(text) || !!status && status!==row.dataset.status));
    if(rows.length)one('#no-results').hidden=rows.some(r=>!r.hidden);
  }
  one('#filter')?.addEventListener('input',filter);
  one('#status')?.addEventListener('change',filter);
})();