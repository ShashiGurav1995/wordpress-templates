(() => {
  const $ = (s, root=document) => root.querySelector(s);
  const all = (s, root=document) => [...root.querySelectorAll(s)];
  const on = (s, fn) => $(s)?.addEventListener('click',fn);
  const nav = $('#nav');
  function closeMenu() {
    nav?.classList.remove('open');
    $('.menu')?.setAttribute('aria-expanded','false');
  }
  on('.menu', e=>e.currentTarget.setAttribute('aria-expanded',nav.classList.toggle('open')));
  document.addEventListener('click', e=>{
    for (const drop of all('.dropdown')) {
      const open=drop.contains(e.target) && !drop.classList.contains('open');
      drop.classList.toggle('open',open);
      $('button',drop).setAttribute('aria-expanded',open);
    }
    if ((!e.target.closest('nav,.menu')) || e.target.closest('nav a')) closeMenu();
  });
  document.addEventListener('keydown',e=>{
    if (e.key==='Escape') {
      closeMenu();
      for (const d of all('.dropdown.open')) {
        d.classList.remove('open');
        $('button',d).setAttribute('aria-expanded',false);
      }
    }
  });
  if ('IntersectionObserver' in window) {
    const observer=new IntersectionObserver(entries=>{
      for(const e of entries) if(e.isIntersecting){
        e.target.classList.add('reveal'); observer.unobserve(e.target);
      }
    });
    all('.grid article, .split, .closing h2').forEach(el=>observer.observe(el));
  }
  all('[data-confirm]').forEach(btn=>btn.onclick=()=>confirm(btn.dataset.confirm));
  all('[data-copy]').forEach(btn=>btn.onclick=async()=>{
    const field=document.getElementById(btn.dataset.copy);
    field.select();
    try { await navigator.clipboard.writeText(field.value); btn.textContent='Copied'; }
    catch { btn.textContent=document.execCommand('copy')?'Copied':'Select and copy'; }
  });
  all('[data-period]').forEach(btn=>btn.onclick=()=>{
    all('[data-period]').forEach(b=>b.setAttribute('aria-pressed',b===btn));
    const year=btn.dataset.period==='year';
    all('[data-price]').forEach(el=>{
      el.textContent='$'+el.dataset[year?'annual':'price'];
    });
    all('[data-cost]').forEach(el=>el.textContent=year?'Billed annually at $'+el.dataset.cost:'Billed monthly');
    all('[name=period]').forEach(el=>el.value=btn.dataset.period);
    all('[data-plan-link]').forEach(el=>{ const url=new URL(el.href); url.searchParams.set('period',btn.dataset.period); el.href=url; });
  });
  if (!$('#inbox')) return;
  const sample=$('.sample'), rows=all('.row',sample), letter=$('.letter'), field=$('#sample-reply');
  const query=$('.filters input'), filter=$('.filters select'), message=$('.sample-msg');
  const items=rows.map(r=>JSON.parse(r.dataset.record));
  const drafts=items.map(item=>item[7]==='New'?'':item[6]);
  let selected=0, rating=0, source='';
  function show(i) {
    selected=i;
    const [name,,platform,,time,body,,state]=items[i];
    rows.forEach((r,n)=>r.classList.toggle('chosen',i===n));
    const avatar=$('.avatar',rows[i]).cloneNode(true);
    const brand=$('.badge',avatar);brand.remove();brand.width=14;brand.height=14;
    letter.innerHTML='<div class="author"><div><strong>'+name+'</strong><small>'+brand.outerHTML+platform+' · '+time+'</small></div><span class="tag '+(state==='New'?'':'done')+'">'+({New:'Needs reply',Drafts:'Draft',Approvals:'In review',Replied:'Replied'})[state]+'</span></div>'+$('.stars',rows[i]).outerHTML+'<p>'+body+'</p>';
    $('.author',letter).prepend(avatar);
    field.value=drafts[i];
    field.readOnly=state==='Replied';
    $('.suggest').hidden=field.readOnly;
    $('.save').textContent=({New:'Save draft',Drafts:'Request approval',Approvals:'Mark replied',Replied:'Reset example'})[state];
    message.textContent='Interactive preview · Changes stay on this page';
    $('.reading').scrollTop=0;
  }
  function refresh() {
    $('.summary').hidden=true;
    $('.reading').hidden=$('.feed').hidden=false;
    sample.classList.remove('detail');
    let first=-1;
    items.forEach(([name,,platform,stars,,body,,state],i)=>{
      const ok=(!source||source===platform) && (!rating||stars===rating) &&
        (filter.selectedIndex===0||state===filter.value) && (name+body).toLowerCase().includes(query.value.trim().toLowerCase());
      rows[i].hidden=!ok;
      if(ok&&first===-1)first=i;
    });
    $('.none').hidden=first!==-1;
    $('.reading').hidden=first===-1;
    if(first!==-1)show(first);
    $('.rows').scrollTop=0;
  }
  function summary(alerts) {
    sample.classList.remove('detail');
    $('.reading').hidden=$('.feed').hidden=true;
    const pane=$('.summary');pane.hidden=false;
    pane.innerHTML=alerts?'<h3>Inbox alerts</h3>'+items.slice(0,4).map(i=>'<p>'+i[2]+' · '+i[0]+' left a '+i[3]+'-star review · '+i[4]+'</p>').join(''):
      '<h3>Overview</h3>'+['New','Drafts','Approvals','Replied'].map(s=>'<p>'+s+' · '+items.filter(i=>i[7]===s).length+'</p>').join('');
    const back=document.createElement('button'); back.textContent='← Review inbox';back.onclick=()=>$('.sample aside button').click();pane.prepend(back);
  }
  rows.forEach((r,i)=>r.onclick=()=>{show(i);sample.classList.add('detail')});
  on('.mobile-back',()=>sample.classList.remove('detail'));
  all('.sample aside button').forEach(btn=>btn.onclick=()=>{
    all('.sample aside button').forEach(b=>b.classList.toggle('on',b===btn));
    source=btn.dataset.source||'';
    const folder=btn.dataset.folder;
    filter.value=folder&&folder!=='Review inbox'&&folder!=='Overview'?folder:'All reviews';
    query.value='';query.hidden=true;filter.hidden=false;rating=0;
    $('.ratings').hidden=true;
    $('.inbox-top strong').textContent=folder||source;
    if (folder==='Overview')summary(false);else refresh();
  });
  on('.alerts',()=>$('.summary').hidden?summary(true):refresh());
  on('.find',()=>{
    query.hidden=!query.hidden;filter.hidden=!query.hidden;
    query.value='';refresh();if(!query.hidden)query.focus();
  });
  on('.filters button',()=>$('.ratings').hidden=!$('.ratings').hidden);
  all('[data-rating]').forEach(b=>b.onclick=()=>{
    rating=+b.dataset.rating;refresh();
    all('[data-rating]').forEach(t=>t.classList.toggle('on',t===b));
  });
  query.oninput=refresh;
  filter.onchange=()=>{source='';$('.inbox-top strong').textContent='Review inbox';all('.sample aside button').forEach(b=>b.classList.toggle('on',b.dataset.folder==='Review inbox'));refresh()};
  field.oninput=()=>drafts[selected]=field.value;
  on('.suggest',()=>{field.value=drafts[selected]=items[selected][6];field.focus()});
  on('.save',()=>{
    if(!field.value.trim()){field.focus();message.textContent='Write a reply or use the suggestion first.';return}
    const item=items[selected];
    item[7]=({New:'Drafts',Drafts:'Approvals',Approvals:'Replied',Replied:'New'})[item[7]];
    if(item[7]==='New')drafts[selected]='';
    if(filter.selectedIndex!==0)refresh();else show(selected);
    message.textContent='Preview updated. No reply has been posted.';
  });
  show(0);
  const tour=$('#tour');
  let step=0;
  function render(){
    const [heading,desc,example]=[
      ['Add a review','Paste the customer’s review and the link to the original post. Assign it to someone on your team.',items[0][5]],
      ['Draft a reply','Write a response that mentions a detail from the review. A manager can check it before it goes public.',items[0][6]],
      ['Post and track','Copy the approved reply to the original review site. Mark it as replied so the whole team knows it’s done.','Sarah Mitchell · Google · Replied ✓']
    ][step];
    $('.tour-content').innerHTML='<span class="eyebrow">Product tour</span><h3>'+heading+'</h3><p>'+desc+'</p><article><b>'+['Sarah Mitchell · Google','Your reply','Review inbox'][step]+'</b><p>'+example+'</p></article>';
    $('.progress').textContent=(step+1)+' / 3';
    $('.back').style.visibility=step?'visible':'hidden';
    $('.next').textContent=step===2?'Try the inbox':'Next →';
  }
  on('[data-tour]',()=>{step=0;render();tour.showModal()});
  on('.close',()=>tour.close());
  on('.back',()=>{step--;render()});
  on('.next',()=>{if(step===2){tour.close();$('#inbox').scrollIntoView()}else{step++;render()}});
})();