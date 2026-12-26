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
})();
(()=>{
 const cal=document.querySelector('#calendar');if(!cal)return;
 const week=document.querySelector('#week'),modal=document.querySelector('#demo'),box=modal.querySelector('div');
 const names=['Camera kit','Prime lens','Tripod','Travel case'], codes=['CAM-001','LEN-002','TRI-003','CAS-004'];
 const today=new Date();let offset=0;
 const date=i=>{const d=new Date(today);d.setDate(d.getDate()+i-(today.getDay()+6)%7);return d};
 const fmt=i=>date(i).toLocaleDateString('en-US',{month:'short',day:'numeric'});
 const records=[[0,0,2,'Maya Chen',47,0],[0,4,2,'Alex Morgan',11,1],[1,1,3,'James Wilson',60,2],[1,5,2,'Olivia Cole',32,3],[2,0,2,'Sarah Lee',44,1],[2,3,3,'Max Harris',12,0],[3,2,3,'Emily Jones',5,3]];
 function draw(){
  document.querySelector('#month').textContent=date(offset+3).toLocaleDateString('en-US',{month:'long',year:'numeric'});
  week.innerHTML='<div class="date">Equipment</div>';
  for(let i=offset;i<offset+7;i++){const d=date(i);week.innerHTML+='<div class="date '+(d.toDateString()===today.toDateString()?'current':'')+'">'+d.toLocaleDateString('en-US',{weekday:'short'})+' <b>'+d.getDate()+'</b></div>'}
  names.forEach((name,n)=>{
   week.insertAdjacentHTML('beforeend','<div class="item" style="grid-area:'+(n+2)+'/1"><span class="thumb t'+n+'"></span><b>'+name+'<small>'+codes[n]+'</small></b></div>');
   for(let i=2;i<=8;i++)week.insertAdjacentHTML('beforeend','<div style="grid-area:'+(n+2)+'/'+i+'"></div>');
  });
  records.forEach(rec=>{
    const [n,start,len,person,img,color]=rec;
    if(start<offset||start>=offset+7)return;
    const btn=document.createElement('button');
    btn.className='slot s'+color;btn.style.gridArea=(n+2)+'/'+(start-offset+2)+'/auto/span '+len;
    btn.innerHTML='<img alt="" src="'+cal.dataset.images+img+'.jpg">'+person;
    btn.onclick=()=>{
      box.innerHTML='<h3>'+names[n]+'</h3><p>'+person+' · '+fmt(start)+' – '+fmt(start+len-1)+'</p><button class="btn">Remove sample booking</button>';
      box.querySelector('button').onclick=()=>{records.splice(records.indexOf(rec),1);modal.close();draw()};modal.showModal()
    };week.append(btn);
  })
 }
 cal.querySelector('.prev').onclick=()=>{offset-=7;draw()};
 cal.querySelector('.next').onclick=()=>{offset+=7;draw()};
 cal.querySelector('.today').onclick=()=>{offset=0;draw()};
 modal.querySelector('.close').onclick=()=>modal.close();
 cal.querySelector('.new').onclick=()=>{
  box.innerHTML='<h3>New sample booking</h3><form class="stack"><label>Equipment<select name="gear">'+names.map((n,i)=>'<option value="'+i+'">'+n+'</option>').join('')+'</select></label><label>Day<select name="day">'+Array.from({length:7},(_,i)=>'<option value="'+(offset+i)+'">'+fmt(offset+i)+'</option>').join('')+'</select></label><small>One day · This preview resets on refresh.</small><span role="alert"></span><button class="btn">Reserve for me</button></form>';
  box.querySelector('form').onsubmit=e=>{
    e.preventDefault();const n=+e.target.gear.value,d=+e.target.day.value;
    if(records.some(([a,b,c])=>a===n&&b<=d&&b+c>d)){box.querySelector('[role]').textContent='Already booked. Pick another day.';return}
    records.push([n,d,1,'You',32,2]);draw();modal.close()
  };modal.showModal()
 };draw()
})();