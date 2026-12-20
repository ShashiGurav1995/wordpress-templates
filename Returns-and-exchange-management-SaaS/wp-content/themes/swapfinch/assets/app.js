// Swapfinch workspace
(() => {
'use strict';
const app = document.querySelector('#app');
const {page, state, signup, api, nonce} = window.finch;
const sample = page !== 'dashboard';
const channels = ['Shopify','WooCommerce','Amazon','Etsy','eBay','Other'];
const reasons = ['Wrong size','Changed mind','Damaged item','Wrong item','Not as described','Other'];
const next = {
  New:['New','Approved','Declined'], Approved:['Approved','Received','Declined'],
  Received:['Received','Completed'], Declined:['Declined','New'], Completed:['Completed']
};
const sections = {overview:'Overview',requests:'All requests',exchanges:'Exchanges',alerts:'Alerts',team:'Team',billing:'Billing',settings:'Settings'};
const now = () => Math.floor(Date.now()/1000);
const date = time => new Date(time*1000).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
const cash = cents => (cents/100).toLocaleString('en-US',{style:'currency',currency:'USD'});
const html = x => String(x??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const icon = name => {
 const paths = {
  overview:'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
  requests:'M3 5h18v15H3z M3 13h5l2 3h4l2-3h5',
  exchanges:'M2 7h19l-5-5M22 17H3l5 5',
  alerts:'M4 17h16l-2-4V9a6 6 0 0 0-12 0v4z M10 20q2 3 4 0',
  billing:'M2 5h20v14H2z M2 10h20 M6 15h3',
  team:'M15 21v-2q0-5-6-5t-6 5v2 M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0 M17 4q6 3 0 7 M18 15q4 1 4 6',
  settings:'M3 6h3m4 0h11M3 18h9m4 0h5M10 6a2 2 0 1 1-4 0 2 2 0 1 1 4 0M16 18a2 2 0 1 1-4 0 2 2 0 1 1 4 0',
  plus:'M5 12h14M12 5v14',close:'M5 5l14 14M5 19 19 5',download:'M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5',
  store:'M4 11v10h16V11M2 10l3-7h14l3 7q-2 4-5 0-3 4-5 0-3 4-5 0-3 4-5 0M9 21v-6h6v6',
  arrow:'m9 6 6 6-6 6',search:'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0m-2 5 6 6'
 };
 return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'+paths[name]+'"/></svg>';
};
function demo(){
 const records=[
 ['Mia Chen','Cotton crewneck','Exchange','New',64,2,'Crewneck · Medium'],
 ['Isaac Bell','Canvas tote','Refund','Approved',39,52],
 ['Sofia Lopez','Trail sneakers','Exchange','Received',120,13,'Sneakers · Size 8'],
 ['Theo Grant','Corduroy cap','Refund','New',32,53],
 ['Riley Jones','Denim jacket','Exchange','Completed',118,59,'Jacket · Large'],
 ['Leah Patel','Linen shirt','Refund','Completed',79,86],
 ['Nina Reed','Classic hoodie','Exchange','Completed',85,104,'Hoodie · Small'],
 ['Kai Martin','Ribbed sweater','Exchange','Approved',72,23,'Sweater · Navy'],
 ['Max Rose','Travel pouch','Refund','Declined',26,112],
 ['Leo Carter','Everyday tee','Exchange','Completed',34,129,'Everyday tee · Large']
 ];
 return {name:'Maple Goods',user:'Jordan Lee',role:'owner',hours:48,plan:'free',next:1053,pendingInvites:0,
  members:[{id:1,name:'Jordan Lee',role:'owner'},{id:2,name:'Taylor Park',role:'agent'}],
  requests:records.map(([customerName,product,type,status,value,hours,replacement=''],i)=>{
   const changed=now()-hours*3600;
   const steps=status==='Declined'?['New','Declined']:['New','Approved','Received','Completed'].slice(0,['New','Approved','Received','Completed'].indexOf(status)+1);
   const history=steps.map((status,j)=>({status,at:changed-(steps.length-j-1)*3600,by:'Jordan Lee'}));
   return {id:String(1052-i),order:String(1052-i),customerName,email:customerName.toLowerCase().replace(' ','.')+'@example.test',product,type,status,amount:value*100,channel:channels[i%5],replacement,reason:type==='Exchange'?'Wrong size':'Changed mind',created:history[0].at,changed,notes:'',history};
  })};
}
let space = sample?demo():state;
if(!space){app.innerHTML='<p class="panel">No active workspace. Contact the store owner for access.</p>';return}
const modal = document.createElement('dialog');
modal.id='finch-dialog';
modal.setAttribute('aria-labelledby','dialog-title');
document.body.append(modal);
const owner = () => space.role==='owner';
const canEdit = () => space.role!=='viewer';
const open = r => !['Completed','Declined'].includes(r.status);
const overdue = r => open(r) && now()-r.changed >= space.hours*3600;
const readHash = () => Object.hasOwn(sections,location.hash.slice(1))?location.hash.slice(1):'overview';
let tab=readHash(),query='',channel='',status='',busy=false;
const button = (action,text,cls='secondary')=>`<button type="button" class="${cls}" data-action="${action}">${text}</button>`;
const options = (list,value) => list.map(v=>`<option ${String(v)===String(value)?'selected':''}>${html(v)}</option>`).join('');
const select = (name,label,list,value) => `<label>${label}<select name="${name}">${options(list,value)}</select></label>`;
const field = (name,label,value='',extra='') => `<label>${label}<input name="${name}" value="${html(value)}" maxlength="110" required ${extra}></label>`;
const heading = text => '<h2>'+text+'</h2>';
const newButton = () => canEdit()?button('new',icon('plus')+'New request','primary'):'<small>Read-only access</small>';
const orderNumber = r => '#'+r.order.replace(/^#/,'');
function filtered(){
 return space.requests.filter(r=>{
  if(tab==='alerts'&&!overdue(r) || tab==='exchanges'&&r.type!=='Exchange')return false;
  if(status&&status!==r.status || channel&&channel!==r.channel)return false;
  return [orderNumber(r),r.customerName,r.email,r.product,r.replacement,'RMA-'+r.id].join(' ').toLowerCase().includes(query.trim().toLowerCase());
 }).sort((a,b)=>tab==='alerts'?a.changed-b.changed:b.created-a.created||b.id-a.id);
}
function listing(){
 const list=filtered();
 if(!list.length)return '<div class="empty">'+(query||status||channel?'No matching requests.':tab==='alerts'?'No overdue requests.':tab==='exchanges'?'No exchanges yet.':'No returns yet. Add a request to get started.')+'</div>';
 const rows=tab==='overview'?list.slice(0,5):list;
 return `<div class="request-grid column-titles"><span>Order</span><span>Customer</span><span>Item</span><span>Resolution</span><span>Value</span><span>Status</span><span></span></div>`+
 rows.map(r=>`<button class="request-grid record" data-action="edit" data-id="${r.id}">
 <span>${html(orderNumber(r))}<small>${html(r.channel)}</small></span>
 <span>${html(r.customerName)}</span><span>${html(r.product)}</span>
 <span>${r.type}</span><span>${cash(r.amount)}</span>
 <span><b class="badge ${r.status}">${r.status}</b>${overdue(r)?'<small class="late">Overdue</small>':''}</span>${icon('arrow')}</button>`).join('');
}
function overview(){
 const requests=space.requests;
 const completed=requests.filter(r=>r.type==='Exchange'&&r.status==='Completed');
 const stats=[['Open requests',requests.filter(open).length],['Awaiting review',requests.filter(r=>r.status==='New').length],['Completed exchanges',completed.length],['Exchange value',cash(completed.reduce((sum,r)=>sum+r.amount,0))]];
 return `<div class="metrics">${stats.map(([label,value])=>'<div>'+label+'<b>'+value+'</b></div>').join('')}</div>
 <div class="spread"><h3>Recent requests</h3>${button('requests','View all →','link')}</div>${listing()}`;
}
function queue(){
 return `${tab==='alerts'?'<p>Open requests with no status change for at least '+space.hours+' hours. Oldest first.</p>':''}
 <div class="filters">
 <label>${icon('search')}<input type="search" aria-label="Search orders" placeholder="Search orders, items or customers" value="${html(query)}"></label>
 <select aria-label="Status" id="filter-status"><option value="">All statuses</option>${options(Object.keys(next),status)}</select>
 <select aria-label="Channel" id="filter-channel"><option value="">All channels</option>${options(channels,channel)}</select>
 ${button('export',icon('download')+'Export CSV')}</div>
 <div id="results">${listing()}</div>`;
}
function team(){
 return `<p>Owners manage the workspace and billing. Agents can manage requests. Viewers have read-only access.</p>
 <h3>${space.members.length} of ${space.plan==='growth'?15:3} seats filled</h3>
 ${space.members.map(m=>`<div class="spread member"><strong>${html(m.name)}</strong>${owner()&&m.role!=='owner'?
 `<select aria-label="Role for ${html(m.name)}" data-member="${m.id}">${options(['agent','viewer'],m.role)}<option value="remove">Remove access</option></select>`:m.role}</div>`).join('')}
 ${!owner()?'':sample?'<p>Invitations are available in a registered workspace.</p>':button('invite','Invite member','primary')+(space.pendingInvites?button('revoke','Revoke invitations ('+space.pendingInvites+')'):'')}`;
}
function billing(){
 const action=sample?'<a class="primary" href="'+signup+'">Open your workspace</a>':!owner()?'Only owners manage billing.':space.configured?button('billing-link',space.subscribed?'Manage subscription':'Upgrade with Stripe','primary'):'Paid upgrades are unavailable until Stripe is configured.';
 return `<p>Current plan</p><h3>${space.plan==='free'?'Free · 3 seats':'Growth · 15 seats'}</h3><p>Free includes all request features. Growth increases the number of team members for $29 USD per month per workspace.</p>${action}`;
}
function settings(){
 return `<form data-save="settings"><fieldset ${owner()?'':'disabled'}>${field('name','Store name',space.name)}${select('hours','Show overdue alerts after (hours)',[12,24,48,72,168],space.hours)}<button class="primary">Save settings</button></fieldset></form>`;
}
function render(){
 const n=space.requests.filter(overdue).length;
 const content=({overview,requests:queue,exchanges:queue,alerts:queue,team,billing,settings})[tab];
 app.innerHTML=`<div class="workspace-bar"><strong>${icon('store')}${html(space.name)}</strong><span>${html(space.user)} · ${space.role}</span></div>
 <div class="tabs">${Object.entries(sections).map(([key,title])=>button(key,icon(key)+title+(key==='alerts'&&n?'<b>'+n+'</b>':''),tab===key?'selected':'')).join('')}</div>
 <div class="desk"><div class="spread">${heading(tab==='overview'?'Returns overview':sections[tab])}${['overview','requests','exchanges','alerts'].includes(tab)?newButton():''}</div>${content()}</div>`;
 const tabs=app.querySelector('.tabs');
 if(tabs.scrollWidth>tabs.clientWidth)tabs.scrollLeft=tabs.querySelector('.selected').offsetLeft-14;
}
function go(to){
 tab=to;query=channel=status='';
 if(page!=='home')history.replaceState(null,'','#'+tab);
 render();
 if(app.getBoundingClientRect().top<0)app.scrollIntoView({block:'start'});
}
function show(title,content){
 modal.innerHTML=`<div class="spread"><h3 id="dialog-title">${title}</h3><button type="button" data-action="close" aria-label="Close dialog">${icon('close')}</button></div>${content}`;
 if(!modal.open)modal.showModal();
}
function requestForm(item){
 const r=item||{type:tab==='exchanges'?'Exchange':'Refund',status:'New'};
 const history=item?r.history.map(step=>html(step.status)+' · '+html(step.by)+' · '+date(step.at)).join('<br>'):'';
 show(item?'Request RMA-'+r.id:'New return request',`<form data-save="save"><fieldset ${canEdit()?'':'disabled'}>
 <input type="hidden" name="id" value="${r.id||''}">
 <div class="pair">${field('order','Order number',r.order)}${select('channel','Sales channel',channels,r.channel)}</div>
 <div class="pair">${field('customerName','Customer name',r.customerName)}${field('email','Customer email',r.email,'type="email"')}</div>
 <div class="pair">${field('product','Returned item',r.product)}${field('amount','Item value (USD)',item?r.amount/100:'','type="number" min="0" max="999999999.99" step=".01"')}</div>
 <div class="pair">${select('reason','Return reason',reasons,r.reason)}${select('type','Resolution',['Refund','Exchange'],r.type)}</div>
 ${field('replacement','Replacement item or size',r.replacement)}
 <label>Notes<textarea maxlength="800" name="notes" rows="2">${html(r.notes)}</textarea></label>
 ${item?select('status','Status',next[r.status],r.status):'<input type="hidden" name="status" value="New">'}
 ${history?'<details><summary>Status history</summary><p>'+history+'</p></details>':''}
 <small>This record tracks your team’s work. Issue refunds and ship replacements through your store.</small>
 ${canEdit()?'<div class="spread"><button class="primary">'+(item?'Save changes':'Create request')+'</button>'+(item?button('delete','Delete request','danger'):'')+'</div>':''}
 </fieldset></form>`);
 syncReplacement();
}
function syncReplacement(){
 const input=modal.querySelector('[name=replacement]');
 input.disabled=modal.querySelector('[name=type]').value!=='Exchange';
 input.parentElement.hidden=input.disabled;
}
function notice(message){
 const el=document.createElement('div');
 el.className='toast';el.setAttribute('role','status');el.textContent=message;
 (modal.open?modal:document.body).append(el);
 setTimeout(()=>el.remove(),4200);
}
function updateSample(action,data){
 if(action==='save'){
  const previous=space.requests.find(r=>r.id===data.id);
  const record={...data,id:data.id||String(space.next++),created:previous?.created||now(),history:previous?.history||[]};
  record.changed=previous?.status===data.status?previous.changed:now();
  if(previous?.status!==data.status)record.history.push({status:data.status,at:now(),by:space.user});
  space.requests=space.requests.filter(r=>r.id!==data.id).concat(record);
 }else if(action==='delete')space.requests=space.requests.filter(r=>r.id!==data.id);
 else if(action==='settings')Object.assign(space,data);
 else if(action==='member'){
  if(data.role==='remove')space.members=space.members.filter(m=>m.id!=data.id);
  else space.members.find(m=>m.id==data.id).role=data.role;
 }
}
async function save(action,data={}){
 if(busy)return;
 const target=modal.open?modal:app;
 busy=true;
 target.setAttribute('aria-busy','true');
 try{
  if(sample)updateSample(action,data);
  else{
   const response=await fetch(api,{method:'POST',headers:{'Content-Type':'application/json','X-WP-Nonce':nonce},body:JSON.stringify({action,revision:space.revision,...data})});
   const answer=await response.json();
   if(!response.ok)throw new Error(answer.message||'Reload the page and try again.');
   if(answer.url){location.assign(answer.url);return}
   space=answer.state;
   if(answer.link){
    render();
    show('Invite a teammate','<p>Share this single-use link privately with a new member. It expires after 24 hours.</p><input readonly aria-label="Invitation link" value="'+html(answer.link)+'">'+button('copy','Copy link','primary'));
    return;
   }
  }
  modal.close();
  if(action==='save'&&!data.id){query=channel=status='';if(tab==='alerts'||tab==='exchanges'&&data.type==='Refund')tab='requests'}
  goAfterChange();
  notice(sample?'Demo updated · resets on reload':'Changes saved');
 }catch(err){notice(err.message);if(!modal.open)render()}
 finally{busy=false;target.removeAttribute('aria-busy')}
}
function goAfterChange(){
 if(page!=='home')history.replaceState(null,'','#'+tab);
 render();
}
function exportRequests(){
 const list=filtered();
 if(!list.length)return notice('No matching requests to export.');
 const columns=['id','order','channel','customerName','email','product','amount','reason','type','replacement','status','notes','created'];
 const quote=value=>{
  let text=String(value??'');
  if(/^\s*[=+@-]/.test(text))text="'"+text;
  return '"'+text.replaceAll('"','""')+'"';
 };
 const csv=[columns.join(','),...list.map(r=>columns.map(k=>quote(k==='amount'?(r.amount/100).toFixed(2):k==='created'?date(r.created):r[k])).join(','))].join('\r\n');
 const link=document.createElement('a');
 link.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv;charset=utf-8'}));
 link.download='swapfinch-'+tab+'.csv';link.click();
 setTimeout(()=>URL.revokeObjectURL(link.href),1500);
}
function click(e){
 if(busy)return;
 const el=e.target.closest('[data-action]');
 if(!el)return;
 const action=el.dataset.action;
 if(Object.hasOwn(sections,action))go(action);
 else if(action==='new')requestForm();
 else if(action==='edit')requestForm(space.requests.find(r=>r.id===el.dataset.id));
 else if(action==='close')modal.close();
 else if(action==='delete'&&confirm('Permanently delete this request?'))save('delete',{id:modal.querySelector('[name=id]').value});
 else if(action==='invite')show('Invite a teammate','<form data-save="invite">'+select('role','Role',['viewer','agent'],'viewer')+'<button class="primary">Create invitation link</button></form>');
 else if(action==='copy'){
  const input=modal.querySelector('input');
  input.select();
  navigator.clipboard?.writeText(input.value).then(()=>notice('Link copied')).catch(()=>notice('Copy the selected link.'));
 }
 else if(action==='revoke'&&confirm('Invalidate all unused invitations?'))save('revoke');
 else if(action==='billing-link')save('billing');
 else if(action==='export')exportRequests();
}
for(const container of [app,modal]){
 container.addEventListener('click',click);
 container.addEventListener('submit',e=>{
  e.preventDefault();
  const data=Object.fromEntries(new FormData(e.target));
  for(const key of ['name','order','customerName','product','replacement'])if(key in data&&!data[key].trim())return notice('Please complete all required fields.');
  if('amount' in data)data.amount=Math.round(Number(data.amount)*100);
  if('hours' in data)data.hours=Number(data.hours);
  save(e.target.dataset.save,data);
 });
}
modal.addEventListener('change',e=>{if(e.target.name==='type')syncReplacement()});
app.addEventListener('input',e=>{
 if(e.target.type==='search'){
  query=e.target.value;
  app.querySelector('#results').innerHTML=listing();
 }
});
app.addEventListener('change',e=>{
 const el=e.target;
 if(el.id==='filter-status'||el.id==='filter-channel'){
  if(el.id==='filter-status')status=el.value;else channel=el.value;
  app.querySelector('#results').innerHTML=listing();
 }else if(el.dataset.member){
  if(el.value==='remove'&&!confirm('Remove workspace access for this member?'))return render();
  save('member',{id:el.dataset.member,role:el.value});
 }
});
window.addEventListener('hashchange',()=>go(readHash()));
render();
})();
