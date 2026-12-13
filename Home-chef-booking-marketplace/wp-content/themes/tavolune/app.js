(() => {
'use strict';
const $ = (q,root=document) => root.querySelector(q);
const all = (q,root=document) => [...root.querySelectorAll(q)];
const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const config = window.tvData;
config.user=Number(config.user);
const dialog = $('dialog'), panel = $('#panel'), search = $('#search'), request = $('#request');
const storageKey = 'tavolune.saved.' + config.home;
const saved = new Set(JSON.parse(localStorage.getItem(storageKey) || '[]'));
let resume = '', draft = {}, dashboard, current, timer;
function notify(text) {
    clearTimeout(timer);
    $('.toast').hidden=false;
    $('.toast').textContent=text;
    timer=setTimeout(()=>$('.toast').hidden=true,2800);
}
function show(title,html) {
    panel.innerHTML='<h2 id="modalTitle">'+esc(title)+'</h2>'+html;
    if (!dialog.open) dialog.showModal();
    dialog.scrollTop=0;
}
function errorMessage(text) {
    if(!dialog.open) return notify(text);
    $('.error',panel)?.remove();
    panel.insertAdjacentHTML('beforeend','<p role="alert" class="error">'+esc(text)+'</p>');
    $('.error',panel).scrollIntoView({block:'nearest'});
}
async function api(op,values={}) {
    const data=values instanceof FormData ? values : new FormData();
    if (!(values instanceof FormData)) Object.entries(values).forEach(([k,v])=>data.set(k,v));
    data.set('action','tv');
    data.set('op',op);
    data.set('nonce',config.nonce);
    const response=await fetch(config.endpoint,{method:'POST',body:data});
    if(!response.ok) throw Error('Please refresh the page and try again.');
    const json=await response.json();
    if(!json.success) throw Error(json.data || 'Unable to save changes.');
    return json.data;
}
function syncSaved(){
    all('[data-save]').forEach(b=>b.setAttribute('aria-pressed',saved.has(b.dataset.save)));
}
syncSaved();
const cards=all('.card');
let cuisine='', guests=0, savedOnly=false, filters={}, city='', date='';
function filterCards(){
    const sorting=$('#sort').value;
    const words=(filters.words || '').trim().toLowerCase();
    const visible=cards.filter(el=>{
        const c=el.dataset;
        el.hidden=!!((savedOnly && !saved.has(c.chef)) || (cuisine && c.cuisine!==cuisine)
            || !c.city.toLowerCase().includes(city.toLowerCase()) || (date && c.busy.split(',').includes(date))
            || Number(c.max)<guests || (filters.price && +c.price>+filters.price)
            || (filters.score && +c.rating<+filters.score) || !el.textContent.toLowerCase().includes(words));
        return !el.hidden;
    });
    if(sorting) visible.sort((a,b)=>sorting==='rating' ? b.dataset.rating-a.dataset.rating :
        (sorting==='low'?1:-1)*(a.dataset.price-b.dataset.price));
    visible.forEach(el=>$('.grid').append(el));
    const extra=[words,filters.price?'Up to $'+filters.price:'',filters.score?filters.score+'+ stars':''].filter(Boolean);
    $('.filters span').textContent=extra.length || '';
    const summary=[city,date,guests?guests+' guests':'',cuisine,...extra].filter(Boolean);
    $('#result-title').textContent=savedOnly?'Saved chefs':summary.length?visible.length+' chef'+(visible.length===1?'':'s'):'Featured chefs';
    $('#summary').hidden=!summary.length && !savedOnly;
    $('#summary span').textContent=summary.join(' · ');
    $('.empty').hidden=visible.length>0;
    $('.empty p').textContent=savedOnly?'Tap the heart on a chef to save their profile on this device.':'Try a different city, date or cuisine.';
    all('button[data-cuisine]').forEach(b=>b.setAttribute('aria-pressed',b.dataset.cuisine===cuisine));
}
function clearFilters(onlySaved=false) {
    savedOnly=onlySaved;
    filters={}; cuisine=''; guests=0; city=''; date='';
    search.reset();
    $('#sort').value='';
    $('#dateText').textContent='Select date';
    $('#party span').textContent='Add guests';
    $('.cuisines').scrollLeft=0;
    filterCards();
}
function browse() {
    $('#explore').scrollIntoView({block:'start'});
}
function resetHash(){
    if(location.hash==='#saved') history.replaceState(null,'',location.pathname+location.search+'#explore');
}
function closePopups() {
    all('.popup').forEach(p=>p.hidden=true);
    $('#party')?.setAttribute('aria-expanded','false');
}
function setGuests(n){
    guests=Math.max(2,n);
    $('.party output').textContent=guests;
    $('#party span').textContent=guests+' guests';
    $('[data-step="-1"]').disabled=guests<=2;
}
function filterPanel() {
    show('Filters',`<form data-op="filter">
        <label>Chef, cuisine or city<input name="words" placeholder="Search chefs" value="${esc(filters.words)}"></label>
        <label>Maximum price per guest ($)<input name="price" type="number" min="1" placeholder="Any price" value="${esc(filters.price)}"></label>
        <label>Minimum rating<select name="score"><option value="">Any rating</option><option value="4.5">4.5 and up</option><option value="4.9">4.9 and up</option><option value="4.95">4.95 and up</option></select></label>
        <div class="row"><button type="button" class="chip" data-act="clear">Clear all</button><button class="btn">Show chefs</button></div>
    </form>`);
    $('[name=score]').value=filters.score||'';
}
if(search){
    const cityInput=$('#city'), places=$('#places');
    const suggest=()=>{
        closePopups();
        all('[data-place]').forEach(b=>b.hidden=!b.dataset.place.toLowerCase().includes(cityInput.value.trim().toLowerCase()));
        places.hidden=!$('[data-place]:not([hidden])');
    };
    cityInput.onfocus=suggest;
    cityInput.onclick=suggest;
    cityInput.oninput=suggest;
    $('#date').onchange=e=>{
        const value=e.target.value;
        $('#dateText').textContent=value?new Date(value+'T12:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}):'Select date';
    };
    $('#party').onclick=()=>{
        const opening=$('.party').hidden;
        closePopups();
        if(opening){
            setGuests(guests);
            $('.party').hidden=false;
            $('#party').setAttribute('aria-expanded','true');
        }
    };
    search.onsubmit=e=>{
        e.preventDefault();
        closePopups(); resetHash();
        savedOnly=false; city=cityInput.value.trim(); date=$('#date').value;
        filterCards(); browse();
    };
    $('#sort').onchange=filterCards;
    if(location.hash==='#saved') { clearFilters(true); browse(); }
    window.addEventListener('hashchange',()=>{clearFilters(location.hash==='#saved');browse()});
    $('.cuisines').addEventListener('wheel',e=>{
        const rail=e.currentTarget;
        if(rail.scrollWidth<=rail.clientWidth || Math.abs(e.deltaX)>Math.abs(e.deltaY)) return;
        if((e.deltaY>0 && rail.scrollLeft+rail.clientWidth<rail.scrollWidth-1) || (e.deltaY<0 && rail.scrollLeft>0)){
            rail.scrollLeft+=e.deltaY; e.preventDefault();
        }
    },{passive:false});
}
function auth(signup=false,chef=false){
    show(signup?'Create your account':'Welcome back',`
    <form data-op="${signup?'signup':'login'}">
    ${signup?`<label>I want to<select name="role"><option value="guest">Book a chef</option><option value="chef" ${chef?'selected':''}>Offer my chef services</option></select></label>
    <label>Full name<input name="name" autocomplete="name" required></label>`:''}
    <label>Email<input name="email" type="email" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" ${signup?'minlength="8" placeholder="At least 8 characters"':''} autocomplete="${signup?'new':'current'}-password" required></label>
    <button class="btn">${signup?'Sign up':'Log in'}</button>
    <small>${signup?'Already a member?':'New to Tavolune?'} <button type="button" class="link" data-act="${signup?'login':'signup'}">${signup?'Log in':'Sign up'}</button></small>
    </form>`);
}
async function provider(){
    if(!config.user) {resume='provider';return auth(true,true)}
    if(config.chef) return loadAccount('listing');
    show('Become a chef','<div class="steps"><p>Set your price, share your menu and receive booking requests. Your profile will be reviewed before it appears in search.</p><button class="btn" data-act="become">Create chef profile</button></div>');
}
const accountTabs=()=>`<div class="tabs"><button class="chip" data-act="inbox">Inbox</button>
    ${config.chef?'<button class="chip" data-act="provider">My listing</button>':''}
    <button class="link" data-act="logout">Log out</button></div>`;
function listing(){
    const p=dashboard.profile||{};
    show('Chef profile',accountTabs()+`
        <p class="muted">${({pending:'Awaiting admin review',publish:'Published',draft:'Draft'})[p.status]||'Set up your listing'}. Changes require approval before your listing is public.</p>
        <form data-op="listing">
        <label>Display name<input name="name" required value="${esc(p.name||dashboard.name)}"></label>
        <div class="row"><label>City<input name="city" required value="${esc(p.city)}" placeholder="City, State"></label>
        <label>Cuisine<select name="cuisine">${$('#cuisineList').innerHTML}</select></label></div>
        <div class="row"><label>USD per guest<input type="number" min="1" name="price" required value="${esc(p.price)}"></label>
        <label>Guest limit<input type="number" min="2" name="max" required value="${esc(p.max)}"></label></div>
        <label>About you<textarea rows="3" required name="bio">${esc(p.bio)}</textarea></label>
        <label>Sample menu<textarea rows="3" required name="menu" placeholder="One dish per line">${esc(p.menu)}</textarea></label>
        <label>Portrait ${p.status?'(optional replacement)':''}<input type="file" accept="image/jpeg,image/webp,image/png" name="portrait" ${p.status?'':'required'}></label>
        <button class="btn">Submit for review</button></form>`);
    if(p.cuisine) $('[name=cuisine]').value=p.cuisine;
}
async function loadAccount(view='inbox',id=0){
    dashboard=await api('dashboard');
    if(view==='listing') return listing();
    if(id) return thread(id);
    show('My account',accountTabs()+'<h3>Bookings & messages</h3><div class="thread-list">'+
        (dashboard.threads.map(t=>`<button data-thread="${t.id}">${threadHead(t)}<small>${esc(t.date||'Message')} · ${esc(t.notes.at(-1).text.slice(0,48))}</small></button>`).join('')||
        '<p class="muted">Booking requests and conversations will appear here.</p>')+'</div>');
}
function threadHead(t) {
    return `<div class="thread-head"><b>${esc(t.chef)}${t.seller?' · '+esc(t.guest):''}</b><span>${esc(t.state)}</span></div>`;
}
function thread(id){
    const t=dashboard.threads.find(item=>item.id===Number(id));
    if(!t) return loadAccount();
    current=t.id;
    let controls='';
    const action=(op,name)=>`<button class="chip" data-state="${op}">${name}</button>`;
    if(t.seller && t.state==='Requested') controls+=action('accept','Accept')+action('decline','Decline');
    if(t.seller && t.state==='Confirmed' && t.date<=config.today) controls+=action('complete','Mark completed');
    if((t.buyer && t.state==='Requested') || t.state==='Confirmed') controls+=action('cancel','Cancel booking');
    if(t.buyer && t.state==='Completed') controls+=t.review?'<small>Review submitted</small>':action('review','Leave a review');
    show('Conversation',`<div class="thread-head"><button data-act="inbox" class="link">← Inbox</button><button data-thread="${t.id}" class="link">Refresh</button></div><br>${threadHead(t)}
        ${t.date?`<p>${esc(t.date)} · ${+t.guests} guests · $${+t.total}</p>`:''}
        <div class="actions">${controls}</div>
        <div class="messages">${t.notes.map(n=>`<p class="${n.mine?'mine':''}">${esc(n.text)}</p>`).join('')}</div>
        <form data-op="reply"><label>Message<textarea name="message" required rows="2"></textarea></label>
        <button class="btn">Send reply</button></form>`);
    $('.messages').scrollTop=$('.messages').scrollHeight;
}
function enquire(){
    if(!config.user){resume='enquire';return auth()}
    show('Message chef',`<form data-op="enquire"><label>Your message<textarea rows="5" name="message" required placeholder="Ask about the menu or a special occasion"></textarea></label><button class="btn">Send message</button></form>`);
}
function total(){
    const form=request.elements;
    form.date.setCustomValidity(form.date.value && request.dataset.busy.split(',').includes(form.date.value)?'This chef is already booked for this date. Choose another date.':'');
    $('.total b').textContent='$'+(request.dataset.price * Math.max(2,form.guests.value)).toLocaleString('en-US');
}
if(request) {
    const params=new URLSearchParams(location.search);
    request.elements.date.value=params.get('dinner')||'';
    request.elements.guests.value=Number(params.get('party'))||2;
    request.oninput=total;
    total();
}
async function submit(e){
    const form=e.target;
    if(form!==request && !form.dataset.op) return;
    e.preventDefault();
    const data=new FormData(form), op=form===request?'request':form.dataset.op;
    if(op==='filter'){filters=Object.fromEntries(data);dialog.close();filterCards();browse();return}
    if(op==='request' && !config.user){
        draft=Object.fromEntries(data);resume='request';return auth();
    }
    if(['request','enquire'].includes(op)) data.set('id',request.dataset.id);
    if(['reply','review'].includes(op)) data.set('id',current);
    const btn=e.submitter;
    if(btn) btn.disabled=true;
    try {
        const result=await api(op,data);
        if(['login','signup'].includes(op)){
            if(!resume && data.get('role')==='chef') resume='provider';
            sessionStorage.setItem('tvReturn',JSON.stringify({resume,draft,path:location.pathname}));
            return location.reload();
        }
        if(op==='listing') return show('Profile submitted','<div class="steps"><p>Your profile is awaiting admin review. You can check its status in My listing.</p><button class="btn" data-act="inbox">My account</button></div>');
        if(op==='review') return show('Thank you','<p>Your review is awaiting admin approval.</p>');
        await loadAccount('thread',op==='reply'?current:result);
    } finally {if(btn) btn.disabled=false}
}
const actions={
    close:()=>dialog.close(),
    login:()=>auth(),signup:()=>auth(true,resume==='provider'),provider,enquire,
    how:()=>show('How it works',`<div class="steps">
        <div><h3>1. Find a chef</h3><p>Choose your city, date and party size. Compare menus, guest reviews and per-person prices.</p></div>
        <div><h3>2. Plan dinner together</h3><p>Message a chef or send a booking request. Agree on a menu, start time, final cost and payment arrangements in your inbox.</p></div>
        <div><h3>3. Welcome your chef</h3><p>Once the chef accepts, check your confirmed booking in My account. After dinner, leave a review.</p></div>
        <a class="btn" data-act="close" href="${esc(config.home)}#explore">Explore chefs</a></div>`),
    nav:()=>$('.mobile[data-act="nav"]').setAttribute('aria-expanded',$('#nav').classList.toggle('open')),
    filters:filterPanel,
    clear:()=>{dialog.close(); resetHash();clearFilters()},
    inbox:()=>loadAccount(),
    logout:async()=>{await api('logout');location.reload()},
    become:async()=>{await api('become');sessionStorage.setItem('tvReturn',JSON.stringify({resume:'provider',path:location.pathname}));location.reload()}
};
async function click(e){
    const b=e.target.closest('button,a');
    const segment=e.target.closest('.segment');
    if(!segment) closePopups();
    else if(!b && !e.target.closest('.popup,label')){
        if(segment.classList.contains('location')) $('#city').focus();
        else if($('#party',segment)) $('#party').click();
        else $('#date').showPicker?.();
    }
    if(e.target===dialog && !e.target.closest('#panel')){
        const r=dialog.getBoundingClientRect();
        if(e.clientX<r.left || e.clientX>r.right || e.clientY<r.top || e.clientY>r.bottom) dialog.close();
    }
    if(b?.dataset.act!=='nav'){
        $('#nav').classList.remove('open');
        $('[data-act=nav]').setAttribute('aria-expanded','false');
    }
    if(!b) return;
    const d=b.dataset;
    if(d.act) return actions[d.act]();
    if(d.save){
        const add=!saved.has(d.save);
        if(add) saved.add(d.save);else saved.delete(d.save);
        localStorage.setItem(storageKey,JSON.stringify([...saved]));
        syncSaved();
        if(savedOnly) filterCards();
        notify(add?'Chef saved':'Chef removed from saved');
    }
    if(b.matches('.saved,nav a.active') && search){
        e.preventDefault();
        history.replaceState(null,'',b.hash);
        clearFilters(b.hash==='#saved');browse();
    }
    if(b.matches('.profile-link')){
        const url=new URL(b.href);
        if(date) url.searchParams.set('dinner',date);else url.searchParams.delete('dinner');
        if(guests) url.searchParams.set('party',guests);else url.searchParams.delete('party');
        b.href=url;
    }
    if(d.cuisine!==undefined){cuisine=d.cuisine;filterCards();b.scrollIntoView({inline:'nearest',block:'nearest'})}
    if(d.place){$('#city').value=d.place;closePopups()}
    if(d.step) setGuests(guests+Number(d.step));
    if(d.thread) return loadAccount('thread',Number(d.thread));
    if(d.state==='review'){
        show('Review your dinner','<form data-op="review"><label>Rating<select name="stars">'+[5,4,3,2,1].map(n=>'<option value="'+n+'">'+n+' / 5</option>').join('')+'</select></label><label>Your review<textarea name="message" required></textarea></label><button class="btn">Submit for review</button></form>');
    }else if(d.state){
        if(d.state==='cancel' && !confirm('Cancel this booking?')) return;
        b.disabled=true;
        try{await api(d.state,{id:current});await loadAccount('thread',current)}
        finally{b.disabled=false}
    }
}
document.addEventListener('click',e=>click(e).catch(err=>errorMessage(err.message)));
document.addEventListener('submit',e=>submit(e).catch(err=>errorMessage(err.message)));
document.addEventListener('keydown',e=>{if(e.key==='Escape')closePopups()});
document.addEventListener('focusin',e=>{
    if(!e.target.closest('.segment.location'))$('#places')?.setAttribute('hidden','');
    if(!e.target.closest('.party,#party')){
        $('.party')?.setAttribute('hidden','');
        $('#party')?.setAttribute('aria-expanded','false');
    }
});
dialog.addEventListener('close',()=>{resume='';draft={}});
const pending=JSON.parse(sessionStorage.getItem('tvReturn')||'null');
if(pending && config.user && pending.path===location.pathname){
    sessionStorage.removeItem('tvReturn');
    if(pending.resume==='request' && request){
        for(const [k,v] of Object.entries(pending.draft)) request.elements[k].value=v;
        total();request.scrollIntoView({block:'center'});notify('Signed in. Review your request and send it.');
    }else if(pending.resume==='provider') provider().catch(err=>errorMessage(err.message));
    else if(pending.resume==='enquire') enquire();
    else notify('Signed in');
}
})();
