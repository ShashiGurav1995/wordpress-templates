(() => {
const root=document.getElementById('ledger');
const {page,today,mark}=window.grove;
const sample=page!=='dashboard';
const dayMs=86400000;
const dateAt=(n)=>new Date(Date.parse(today)+n*dayMs).toISOString().slice(0,10);
const shortDate=d=>new Date(d+'T00:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric'});
const money=n=>(n/100).toLocaleString('en-US',{style:'currency',currency:'USD'});
const esc=s=>String(s).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const icons={
 dashboard:'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
 transactions:'M3 7h18l-4-4 M21 17H3l4 4',
 forecast:'M3 4v16h18 M6 14l5-5 4 3 6-7 M16 5h5v5',
 alerts:'M4 17h16l-2-4V9a6 6 0 0 0-12 0v4z M10 20q2 3 4 0',
 team:'M15 21v-2q0-5-6-5t-6 5v2 M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M17 4q6 3 0 7 M18 15q4 1 4 6',
 settings:'M9 3h6l.6 2.5 2 1.2 2.5-.4 2 4.4L20 12l.1 2 1.6 2-2.7 4-2.5-.8-1.5.8-.6 2H9l-.7-2.4-2-1-2.3.4-2-4 1.7-2-.1-2L2 9l2.4-4 2.1.7L8.4 5z M15.5 12a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0',
 billing:'M2 5h20v14H2z M2 10h20 M6 15h3',
 wallet:'M20 8V5H5a2 2 0 0 0 0 4h16v11H5q-2 0-2-2V7 M21 13h-5v3h5',
 in:'M18 6 6 18M6 7v11h11',out:'M6 18 18 6 M7 6h11v11',
 calendar:'M4 5h16v16H4z M4 10h16 M8 3v4 M16 3v4',
 down:'m6 9 6 6 6-6',plus:'M12 5v14M5 12h14',close:'M5 5l14 14M5 19 19 5',
 collapse:'M3 4h18v16H3zM9 4v16',edit:'M4 16 17 3l4 4L8 20l-5 1zM14 6l4 4',
 building:'M3 21h18M5 21V4h10v17M15 10h5v11M9 8h2M9 12h2M9 16h2'
};
const icon=k=>'<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'+icons[k]+'"/></svg>';
const chip=k=>'<span class="chip '+k+'">'+icon(k)+'</span>';
const signed=e=>e.kind==='in'?e.amount:-e.amount;
function preview(){
 const entries=[];
 function add(title,amount,day,status='paid'){
  entries.push({id:String(entries.length+1),date:dateAt(day),title,amount:Math.abs(amount)*100,kind:amount>0?'in':'out',status});
 }
 const income=[1200,1750,1400,2150,1900,2900,2400,3600,2750,3150,4100,3550,4950,3950,5600];
 const expense=[650,900,1150,850,1400,950,1550,1280,1900,1200,1450,2200,1650,1800,1200];
 for(let i=0;i<15;i++){
  add(['Studio Retainer','Maple & Co.','Web design','Cedar Studio','Acme Inc.'][i%5],income[i],2*i-28);
  add(['Office supplies','Cloud hosting','Payroll','Marketing','Studio rent'][i%5],-expense[i],2*i-29);
 }
 add('Project deposits',39750,-40);add('Operating costs',-21600,-46);
 add('Northwind Co.',4200,1,'pending');add('Office rent',-1850,3,'pending');
 add('Studio payroll',-3640,7,'pending');add('Design retainer',5800,12,'pending');
 add('Print materials',-920,19,'pending');add('Harbor Labs',2600,-2,'pending');
 return {name:'Oak & Co.',user:'Alex Morgan',role:'owner',plan:'free',threshold:500000,entries,
  opening:4825000-entries.filter(e=>e.status==='paid').reduce((a,e)=>a+signed(e),0),
  members:[{id:1,name:'Alex Morgan',role:'owner'},{id:2,name:'Sam Rivera',role:'editor'}]};
}
let state=sample?preview():grove.state;
if(!state){root.innerHTML='<p class="panel">This account has no active workspace. Contact your workspace owner.</p>';return}
const tabs={dashboard:'Dashboard',transactions:'Transactions',forecast:'Forecast',alerts:'Alerts',team:'Team',billing:'Billing',settings:'Settings'};
const hashTab=()=>Object.hasOwn(tabs,location.hash.slice(1)) ? location.hash.slice(1) : 'dashboard';
let tab=hashTab(),period=30,filter='all',collapsed=false,busy=false;
const dialog=document.createElement('dialog');
document.body.append(dialog);
const owner=()=>state.role==='owner';
const editable=()=>state.role!=='viewer';
const amountField=(key,title,value='',min='0')=>`<label>${title}<input type="number" step=".01" min="${min}" max="999999999.99" required name="${key}" value="${value}" placeholder="0.00"></label>`;
const act=(key,text,cls='solid')=>`<button class="${cls}" data-act="${key}">${text}</button>`;
const newEntry=()=>editable()?act('new',icon('plus')+'Add transaction'):'<small>Read only</small>';
function calc(){
 const entries=[...state.entries].sort((a,b)=>b.date.localeCompare(a.date));
 const paid=entries.filter(e=>e.status==='paid');
 const pending=entries.filter(e=>e.status==='pending').reverse();
 const sum=rows=>rows.reduce((n,e)=>n+signed(e),0);
 const balance=state.opening+sum(paid);
 const projected=pending.filter(e=>e.date<=dateAt(30));
 let next=balance;
 const future=projected.map(e=>({...e,after:next+=signed(e)}));
 const overdue=pending.filter(e=>e.date<today);
 const low=balance<state.threshold || future.some(e=>e.after<state.threshold);
 const bins=Array.from({length:Math.min(period,15)},()=>[0,0,0]);
 const previous=[0,0,0],current=[balance,0,0];
 for(const e of paid){
  const age=Math.round((Date.parse(today)-Date.parse(e.date))/dayMs);
  const index=e.kind==='in'?1:2;
  if(age>=0 && age<period){
   const bin=bins[bins.length-1-Math.floor(age*bins.length/period)];
   bin[index]+=e.amount;current[index]+=e.amount;
  }else if(age>=period && age<2*period) previous[index]+=e.amount;
 }
 let running=previous[0]=balance-current[1]+current[2];
 bins.forEach(bin=>bin[0]=running+=bin[1]-bin[2]);
 return {entries,pending,balance,overdue,low,current,previous,future,next,series:current.map((_,i)=>bins.map(bin=>bin[i]))};
}
function curve(data,width,height,max,min=0){
 const points=data.map((v,i)=>[i*width/(data.length-1),height-(v-min)*height/(max-min||1)]);
 return points.reduce((s,[x,y],i)=>{
  if(!i)return 'M0 '+y;
  const [a,b]=points[i-1],mid=(x+a)/2;
  return s+' C'+mid+' '+b+' '+mid+' '+y+' '+x+' '+y;
 },'');
}
function graph(path,w,h,key){
 return `<defs><linearGradient id="g${key}" x2="0" y2="1"><stop stop-color="currentColor" stop-opacity=".22"/><stop offset="1" stop-color="currentColor" stop-opacity=".01"/></linearGradient></defs>
 <path d="${path} V${h} H0Z" fill="url(#g${key})"/><path d="${path}" class="stroke"/>`;
}
function stats(d){
 return '<div class="stats">'+['Cash balance','Cash in','Cash out'].map((title,i)=>{
  const key=['wallet','in','out'][i],data=d.series[i];
  const diff=d.current[i]-d.previous[i];
  const percent=d.previous[i]?Math.abs(diff*100/d.previous[i]).toFixed(1)+'%':'';
  const line=curve(data,110,35,Math.max(...data),Math.min(...data));
  return `<div class="box stat ${key}"><div>${chip(key)}${title}</div><b>${money(d.current[i])}</b>
  <div><span class="delta ${diff*(i===2?-1:1)<0?'negative':''}" title="Change from previous ${period} days">${percent ? (diff>0?'↑ ':diff<0?'↓ ':'')+percent : '—'}</span>
  <svg class="spark" viewBox="0 -3 110 43" preserveAspectRatio="none">${graph(line,110,40,i)}</svg></div></div>`;
 }).join('')+'</div>';
}
function chart(d){
 const max=Math.max(10000,Math.ceil(Math.max(...d.series[1],...d.series[2])/40000)*40000);
 const tick=v=>'$'+(v>=100000?v/100000+'k':v/100);
 return `<section class="box chart"><div class="row"><h3>Cash flow overview</h3><small><i></i>Cash in <i></i>Cash out</small></div>
 <div class="plot">${[4,3,2,1,0].map(i=>'<div><span>'+tick(max*i/4)+'</span></div>').join('')}
 <svg viewBox="0 0 500 175" preserveAspectRatio="none" aria-label="Cash in and out over the last ${period} days">
 ${[1,2].map(i=>'<g class="'+(i===1?'income':'expense')+'">'+graph(curve(d.series[i],500,175,max),500,175,'c'+i)+'</g>').join('')}</svg></div>
 <div class="axis">${[1,.75,.5,.25,0].map(i=>'<span>'+shortDate(dateAt(-Math.round(i*(period-1))))+'</span>').join('')}</div></section>`;
}
function rows(list,empty='No transactions yet.',forecast=false){
 return list.map(e=>`<button class="entry" data-act="entry" data-id="${esc(e.id)}">${chip(e.kind)}<span>${esc(e.title)}<small>${shortDate(e.date)} · ${e.status==='paid'?'Paid':e.date<today?'Overdue':'Pending'}</small></span><b class="${e.kind}">${e.kind==='in'?'+':'−'}${money(e.amount)}${forecast?'<small>Balance '+money(e.after)+'</small>':''}</b></button>`).join('')||'<p class="empty">'+empty+'</p>';
}
function content(d){
 if(tab==='dashboard')return stats(d)+`<div class="overview">${chart(d)}<section class="box"><div class="row"><h3>Upcoming</h3>${act('pending','View all','link')}</div>
 ${rows(d.pending.filter(e=>e.date>=today).slice(0,3),'No upcoming payments.')}</section></div>
 <section class="box"><div class="row"><h3>Recent transactions</h3>${act('transactions','View all','link')}</div>${rows(d.entries.filter(e=>e.status==='paid').slice(0,3),'Add your first transaction to start tracking cash flow.')}</section>`;
 if(tab==='transactions')return `<section class="box"><div class="filters">${['all','in','out','pending','paid'].map((f,i)=>act('filter-'+f,['All','Cash in','Cash out','Pending','Paid'][i],filter===f?'solid':'plain')).join('')}</div>${rows(d.entries.filter(e=>filter==='all'||filter===e.kind||filter===e.status),'No matching transactions.')}</section>`;
 if(tab==='forecast')return `<section class="box"><h3>Projected balance in 30 days</h3><h2>${money(d.next)}</h2><p>Starting from ${money(d.balance)} today, including overdue payments and all pending transactions through ${shortDate(dateAt(30))}.</p>${rows(d.future,'Add pending income or expenses to see your forecast.',true)}</section>`;
 if(tab==='alerts')return `<section class="box"><h3>Balance alerts</h3><p>${d.low?'Your current or projected balance falls below ':'Your balance stays at or above '}${money(state.threshold)} over the next 30 days.</p>${act('forecast','See forecast →','link')}</section><section class="box"><h3>Overdue payments</h3>${rows(d.overdue,'You’re all caught up.')}</section>`;
 if(tab==='team')return `<section class="box"><h3>${esc(state.name)} · ${state.members.length} of ${state.plan==='growth'?15:3} seats</h3><p>Owners manage settings, members and billing. Editors can change transactions. Viewers can read them.</p>
 ${state.members.map(m=>`<div class="row member"><b>${esc(m.name)}</b>${owner()&&m.role!=='owner'?`<select aria-label="Role for ${esc(m.name)}" data-member="${m.id}"><option ${m.role==='editor'?'selected':''}>editor</option><option ${m.role==='viewer'?'selected':''}>viewer</option><option value="remove">Remove access</option></select>`:m.role}</div>`).join('')}
 ${owner()?(sample?'<p>Invite people from a registered workspace.</p>':act('invite','Invite member')+act('revoke','Revoke open invitations','plain')):''}</section>`;
 if(tab==='billing')return `<section class="box"><h3>Current plan · ${state.plan==='free'?'Free':'Growth'}</h3><p>Free includes 3 seats. Growth includes 15 seats for $29 per month, billed per workspace in USD.</p>${!owner()?'Only the owner can manage billing.':sample?'<a class="solid" href="'+grove.signup+'">Open your workspace</a>':state.configured?act('billing',state.subscribed?'Manage subscription':'Upgrade with Stripe'):'Paid upgrades are unavailable until Stripe is configured.'}</section>`;
 return `<form class="box options" data-form="settings"><h3>Workspace settings</h3><fieldset ${owner()?'':'disabled'}><label>Business name<input name="name" required maxlength="60" value="${esc(state.name)}"></label>${amountField('opening','Opening balance (USD)',state.opening/100,-999999999.99)}${amountField('threshold','Low balance alert (USD)',state.threshold/100)}<button class="solid">Save changes</button></fieldset></form>`;
}
function render(){
 const d=calc(),count=d.overdue.length+Number(d.low);
 root.className=collapsed?'compact':'';
 root.innerHTML=`<aside><div class="row"><button class="brand" data-act="dashboard"><img alt="" src="${mark}">Floatgrove</button>${act('collapse',icon('collapse')+'<span class="sr">Toggle sidebar</span>','link')}</div>
 <button class="org" data-act="settings">${icon('building')}<span>${esc(state.name)}</span>${icon('down')}</button>
 <div class="links">${Object.keys(tabs).map(k=>`<button data-act="${k}" class="${k===tab?'active':''}" title="${tabs[k]}">${icon(k)}<span>${tabs[k]}</span>${k==='alerts'&&count?'<small>'+count+'</small>':''}</button>`).join('')}</div>
 <div class="profile"><b>${esc(state.user.slice(0,1))}</b><span>${esc(state.user)}<small>${state.role}</small></span></div></aside>
 <div class="workspace"><div class="row heading"><h2>${tabs[tab]}</h2>
 ${tab==='dashboard'?`<label class="date">${icon('calendar')}Last ${period} days${icon('down')}<select aria-label="Dashboard date range" id="period">${[7,30,90].map(n=>'<option value="'+n+'" '+(n===period?'selected':'')+'>Last '+n+' days</option>').join('')}</select></label>`:''}
 ${['dashboard','transactions','forecast','alerts'].includes(tab)?newEntry():''}</div>${content(d)}</div>`;
 const links=root.querySelector('.links'),active=links.querySelector('.active');
 if(links.scrollWidth>links.clientWidth)links.scrollLeft=active.offsetLeft-links.offsetLeft-12;
}
function go(k){
 tab=k;
 if(page!=='home')history.replaceState(null,'','#'+k);
 render();
 if(root.getBoundingClientRect().top<0)root.scrollIntoView({block:'start'});
}
function modal(title,inner){
 dialog.innerHTML='<div class="row"><h3>'+title+'</h3>'+act('close',icon('close')+'<span class="sr">Close</span>','link')+'</div>'+inner;
 if(!dialog.open)dialog.showModal();
}
function entry(e){
 const edit=!!e;
 if(!edit)e={title:'',date:today,status:'paid',kind:'in',amount:0};
 modal(edit?'Transaction details':'Add transaction',`<form data-form="save"><fieldset ${editable()?'':'disabled'}>
 <input type="hidden" name="id" value="${esc(e.id||'')}">
 <label>Description<input name="title" value="${esc(e.title)}" maxlength="90" required placeholder="e.g. Client invoice"></label>
 <label>Type<select name="kind"><option value="in">Cash in</option><option value="out" ${e.kind==='out'?'selected':''}>Cash out</option></select></label>
 ${amountField('amount','Amount (USD)',e.amount/100||'',0.01)}
 <label>Payment or due date<input type="date" name="date" required value="${e.date}"></label>
 <label>Status<select name="status"><option value="paid">Paid</option><option value="pending" ${e.status==='pending'?'selected':''}>Pending</option></select></label>
 <div class="row"><button class="solid">${edit?'Save changes':'Save transaction'}</button>${edit?'<button class="link error" type="button" data-act="delete">Delete</button>':''}</div>
 </fieldset></form>`);
}
function notify(msg){
 const note=document.createElement('div');
 note.className='toast';note.role='status';note.textContent=msg;
 (dialog.open?dialog:document.body).append(note);setTimeout(()=>note.remove(),4000);
}
async function submit(action,data={}){
 if(busy)return;
 busy=true;
 const target=dialog.open?dialog:root;
 target.setAttribute('aria-busy','true');
 try{
  if(sample){
   if(action==='save'){
    state.entries=state.entries.filter(e=>e.id!==data.id);
    state.entries.push({...data,id:data.id||String(Date.now())});
   }else if(action==='delete')state.entries=state.entries.filter(e=>e.id!==data.id);
   else if(action==='settings')Object.assign(state,data);
   else if(action==='member'){
    if(data.role==='remove')state.members=state.members.filter(m=>m.id!=data.id);
    else state.members.find(m=>m.id==data.id).role=data.role;
   }
  }else{
   const response=await fetch(grove.api,{method:'POST',headers:{'Content-Type':'application/json','X-WP-Nonce':grove.nonce},body:JSON.stringify({action,revision:state.revision,...data})});
   const json=await response.json();
   if(!response.ok)throw new Error(json.message||'Please reload and try again.');
   if(json.url){location.assign(json.url);return}
   state=json.state;
   if(json.link){
    modal('Invitation ready','<p>Share this private, single-use link with a new member. It expires in 24 hours.</p><input aria-label="Invitation link" readonly value="'+esc(json.link)+'">'+act('copy','Copy link'));
    return;
   }
  }
  dialog.close();render();notify(sample?'Demo updated · resets on reload':'Changes saved');
 }catch(err){notify(err.message);if(!dialog.open)render()}
 finally{busy=false;target.removeAttribute('aria-busy')}
}
function handle(e){
 if(busy)return;
 const button=e.target.closest('[data-act]');
 if(!button)return;
 const k=button.dataset.act;
 if(Object.hasOwn(tabs,k)){filter='all';go(k)}
 else if(k==='new')entry();
 else if(k==='entry')entry(state.entries.find(t=>t.id===button.dataset.id));
 else if(k==='close')dialog.close();
 else if(k==='collapse'){collapsed=!collapsed;render()}
 else if(k==='pending'){filter='pending';go('transactions')}
 else if(k.startsWith('filter-')){filter=k.slice(7);render()}
 else if(k==='delete'&&confirm('Delete this transaction?'))submit('delete',{id:dialog.querySelector('[name=id]').value});
 else if(k==='invite')modal('Invite a member','<form data-form="invite"><label>Role<select name="role"><option value="viewer">Viewer</option><option value="editor">Editor</option></select></label><button class="solid">Create invitation link</button></form>');
 else if(k==='copy'){
  const input=dialog.querySelector('input');input.select();
  navigator.clipboard?.writeText(input.value).then(()=>notify('Link copied')).catch(()=>notify('Copy the selected link'));
 }
 else if(k==='revoke'&&confirm('Invalidate all open invitations?'))submit(k);
 else if(k==='billing')submit(k);
}
for(const container of [root,dialog]){
 container.addEventListener('click',handle);
 container.addEventListener('submit',ev=>{
  ev.preventDefault();
  const data=Object.fromEntries(new FormData(ev.target));
  for(const key of ['opening','threshold','amount'])if(key in data)data[key]=Math.round(Number(data[key])*100);
  if(data.status==='paid'&&data.date>today)return notify('Use Pending for future payments.');
  if(['title','name'].some(k=>k in data&&!data[k].trim()))return notify('Please enter a name.');
  submit(ev.target.dataset.form,data);
 });
}
root.addEventListener('change',e=>{
 const el=e.target;
 if(el.id==='period'){period=Number(el.value);render()}
 if(el.dataset.member){
  if(el.value==='remove'&&!confirm('Remove this member’s access?'))return render();
  submit('member',{role:el.value,id:el.dataset.member});
 }
});
dialog.addEventListener('change',e=>{
 if(e.target.name==='date'&&e.target.value>today)dialog.querySelector('[name=status]').value='pending';
});
window.addEventListener('hashchange',()=>{tab=hashTab();render()});
render();
})();
