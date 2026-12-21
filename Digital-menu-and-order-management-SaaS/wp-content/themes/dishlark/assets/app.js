const params = new URLSearchParams(location.search);
const app = $('#app');
const modal = $('#modal');
const html = value => String(value ?? '').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const money = cents => '$'+(cents/100).toFixed(2);
const fields = form => Object.fromEntries(new FormData(form));
const isDemo = DL.page === 'demo';
const publicKey = {restaurant:params.get('restaurant') || '',key:params.get('key') || ''};
const nextStage = {New:'Preparing',Preparing:'Ready',Ready:'Served'};
const stageLabel = {New:'Accept order',Preparing:'Mark ready',Ready:'Mark served'};
let cycle = params.get('cycle') === 'yearly' ? 'yearly':'monthly';

async function request(op,data={}) {
    const response = await fetch(DL.endpoint,{
        method:'POST',
        body:new URLSearchParams({...data,action:'dishlark',nonce:DL.nonce,op})
    });
    const result = await response.json();
    if (!result.success) throw new Error(result.data || 'Something went wrong. Please reload.');
    return result.data;
}
function bindForm(form,callback) {
    form.addEventListener('submit',async event=>{
        event.preventDefault();
        const button = $('button:not([type="button"])',form);
        const error = $('.error',form);
        if (button.disabled) return;
        error.textContent='';
        button.disabled=true;
        try { await callback(fields(form)); }
        catch(err) { error.textContent=err.message; }
        finally {button.disabled=false;}
    });
}
function fail(err) {
    app.innerHTML='<div class="panel"><h2>Couldn’t open this page</h2><p>'+html(err.message)+'</p><button class="btn small" onclick="location.reload()">Reload</button></div>';
}
function popup(title,body,action,callback) {
    modal.innerHTML=`<button class="dismiss" aria-label="Close">×</button><h2 id="dialog-title">${html(title)}</h2>
    <form>${body}<p role="alert" class="error"></p><button class="btn">${action}</button></form>`;
    modal.setAttribute('aria-labelledby','dialog-title');
    $('.dismiss',modal).onclick=()=>modal.close();
    bindForm($('form',modal),callback);
    if(!modal.open) modal.showModal();
}
function updatePrices(value) {
    cycle = value;
    $$('[data-cycle]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.cycle===cycle)));
    $$('.price').forEach(el=>el.innerHTML='$'+el.dataset[cycle]+'<small> / '+(cycle==='yearly'?'year':'month')+'</small>');
    $$('a[data-plan]').forEach(el=>{
        const url = new URL(el.href);
        url.searchParams.set('cycle',cycle);
        el.href = url.toString();
    });
}
if (DL.page==='pricing') {
    $$('[data-cycle]').forEach(b=>b.onclick=()=>updatePrices(b.dataset.cycle));
    updatePrices(cycle);
}
if ($('#auth')) bindForm($('#auth'),async data=>{
    await request(DL.page,{...data, invite:params.get('invite') || ''});
    const target = new URL(DL.routes.dashboard);
    if (params.get('plan')) {
        target.searchParams.set('plan',params.get('plan'));
        target.searchParams.set('cycle',cycle);
    }
    location.assign(target);
});
if ($('#workspace')) bindForm($('#workspace'),async data=>{
    await request('create_workspace',data);
    location.reload();
});

const samples = [
    ['Rigatoni Rosa','Tomato, basil and parmesan',1600,'rigatoni.webp'],
    ['Margherita','Mozzarella, olive oil and basil',1400,'pizza.jpg'],
    ['Garden bowl','Avocado, tomato and greens',1200,'salad.jpg'],
    ['Lemon Soda','Fresh lemon, mint and sparkling water',500,'lemon.jpg']
].map(([name,details,price,file],i)=>({name,details,price,photo:DL.assets+file,id:String(i+1),available:1}));
function thumb(dish) {
    return dish.photo ? `<img class="thumb" src="${html(dish.photo)}" alt="" referrerpolicy="no-referrer">` :
        `<span class="thumb initial">${html(dish.name.charAt(0))}</span>`;
}
function receipt(items) {
    return items.map(item=>`<div class="row"><span>${item.qty} × ${html(item.name)}</span><strong>${money(item.price*item.qty)}</strong></div>`).join('');
}
async function guestMenu() {
    const menu = isDemo ? {name:'Rosa Kitchen', dishes:samples} : await request('public_menu',publicKey);
    const cart = {};
    let seat = isDemo ? '08':'';
    function showCart() {
        const items = menu.dishes.filter(d=>cart[d.id]).map(d=>({...d,qty:cart[d.id]}));
        const total = items.reduce((sum,d)=>sum+d.qty*d.price,0);
        const jump=$('#jump');
        jump.hidden=!items.length;
        jump.textContent='View order · '+money(total);
        $('#cart').innerHTML = `<h2>Your order</h2>${items.length ? `<div class="receipt">${receipt(items)}</div>
            <div class="row"><strong>Total</strong><strong>${money(total)}</strong></div>
            <form><label>Table number or pickup name<input required maxlength="50" name="seat" value="${html(seat)}"></label>
            <p class="muted">${isDemo?'Sample order only. No payment needed.':'Pay at the restaurant.'}</p>
            <p role="alert" class="error"></p><button class="btn">${isDemo?'Send demo order':'Place order'}</button></form>` :
            '<p>Choose a dish to get started.</p>'}`;
        if (!items.length) return;
        const form = $('#cart form');
        form.seat.oninput=()=>seat=form.seat.value;
        bindForm(form, async data=>{
            const result = isDemo ? {id:108} : await request('order',{...publicKey,...data,cart:JSON.stringify(cart),total});
            if (isDemo) {
                demoKitchen({id:result.id,seat:data.seat,total,items,status:'New',created:Math.floor(Date.now()/1000)});
            } else {
                app.innerHTML=`<div class="panel success"><div class="eyebrow">Order #${result.id}</div><h1>Order sent!</h1>
                <p>The kitchen has your order for ${html(data.seat)}. Please pay at the restaurant.</p>
                <div class="receipt">${receipt(items)}</div><h3>Total ${money(total)}</h3><button class="btn small">Back to menu</button></div>`;
                $('button',app).onclick=()=>guestMenu().catch(fail);
            }
            window.scrollTo(0,0);
        });
    }
    app.innerHTML=`<div class="eyebrow">${isDemo?'Interactive demo · Guest view':'Order from the menu'}</div>
        <h1>${html(menu.name)}</h1><p>${isDemo?'Choose a dish and send a sample ticket to try the kitchen view.':'Add dishes to your order, then enter your table or name.'}</p>
        <div class="shop"><div class="catalog">${menu.dishes.map(d=>`
            <article class="dish panel">${thumb(d)}<div><h3>${html(d.name)}</h3><p>${html(d.details)}</p><strong>${money(d.price)}</strong></div>
            <div class="qty" data-id="${d.id}"><button aria-label="Remove one ${html(d.name)}" disabled>−</button><b>0</b><button aria-label="Add ${html(d.name)}">+</button></div></article>`).join('') ||
            '<p class="panel">There are no dishes available right now.</p>'}</div>
        <aside class="panel" id="cart"></aside></div><a class="btn small" id="jump" hidden href="#cart"></a>`;
    const jump=$('#jump');
    if('IntersectionObserver' in window) {
        const observer=new IntersectionObserver(([entry])=>jump.classList.toggle('in-view',entry.isIntersecting));
        observer.observe($('#cart'));
    }
    $$('.qty').forEach(q=>{
        const id = q.dataset.id;
        const [minus,plus] = $$('button',q);
        const change = delta=>{
            const value = (cart[id] || 0)+delta;
            if (value) cart[id]=value; else delete cart[id];
            $('b',q).textContent=value;
            minus.disabled=value===0;
            plus.disabled=value>=50;
            showCart();
        };
        minus.onclick=()=>change(-1);
        plus.onclick=()=>change(1);
    });
    showCart();
}
function orderCard(order,demo=false) {
    const status = order.status;
    const time = new Date(Number(order.created)*1000).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
    return `<article class="panel order" data-order="${order.id}">
    <div class="row"><small>#${order.id} · ${time}</small><strong class="status">${status}</strong></div>
    <h3>Table / pickup · ${html(order.seat)}</h3>
    <div class="receipt">${receipt(order.items)}</div>
    <div class="row"><strong>Total</strong><strong>${money(order.total)}</strong></div>
    ${nextStage[status]?`<div class="row"><button class="btn small" data-advance>${stageLabel[status]}</button>
    ${demo?'':'<button class="quiet" data-cancel>Cancel</button>'}</div>`:''}</article>`;
}
function demoKitchen(order) {
    app.innerHTML=`<div class="eyebrow">Interactive demo · Kitchen view</div>
    <h1>${order.status==='Served'?'Order served!':'Kitchen tickets'}</h1>
    <p>${order.status==='Served'?'Your team can now take the next order.':'Advance the order as the kitchen prepares and serves it.'}</p>
    <div class="demo-flow">${orderCard(order,true)}
    <div><h3>Order progress</h3>${['New','Preparing','Ready','Served'].map((stage,i)=>`<p class="${stage===order.status?'current':''}">${i+1}. ${stage}</p>`).join('')}
    <a class="link" href="${DL.routes.demo}">Restart demo</a></div></div>`;
    const advance = $('[data-advance]');
    if(advance) advance.onclick=()=>{order.status=nextStage[order.status];demoKitchen(order);};
}
if (isDemo || DL.page==='menu') guestMenu().catch(fail);
if (DL.page==='dashboard' && app) initDashboard().catch(fail);

async function initDashboard() {
    let data = await request('load');
    let tab = params.has('plan') && data.role==='Owner'?'Billing':'Orders';
    let filter = 'Active';
    let version = 0;
    const isOwner = ()=>data.role==='Owner';
    const canEdit = ()=>data.role!=='Kitchen';
    const dishById = id=>data.dishes.find(d=>String(d.id)===String(id));
    const orderById = id=>data.orders.find(o=>String(o.id)===String(id));
    if (!params.has('cycle') && data.subscription) cycle = data.subscription.cycle;
    function render() {
        const tabs=['Orders','Menu',...(isOwner()?['Team','Billing']:[])];
        app.innerHTML=`<div class="eyebrow">${html(data.role)} workspace</div>
            <div class="row top"><h1>${html(data.name)}</h1><button class="btn small" id="share">Share QR menu</button></div>
            <div class="tabs">${tabs.map(t=>`<button data-tab="${t}" aria-pressed="${tab===t}">${t}</button>`).join('')}</div>
            <div id="content"></div>`;
        if(tab==='Orders') orders();
        if(tab==='Menu') dishes();
        if(tab==='Team') team();
        if(tab==='Billing') billing();
    }
    async function save(op,fields,message) {
        version++;
        data=await request(op,fields);
        version++;
        modal.close();
        if (data.checkout) return location.assign(data.checkout);
        render();
        toast(message);
    }
    function orders() {
        const active = data.orders.filter(o=>nextStage[o.status]);
        const served = data.orders.filter(o=>o.status==='Served' && Number(o.created)>=data.dayStart);
        const total = served.reduce((n,o)=>n+Number(o.total),0);
        const list = filter==='Active'?active:data.orders.filter(o=>!nextStage[o.status]);
        $('#content').innerHTML=`<div class="metrics">
            <div><span>Open orders</span><h2>${active.length}</h2></div>
            <div><span>Served today</span><h2>${served.length}</h2></div>
            <div><span>Served total today</span><h2>${money(total)}</h2></div></div>
            <div class="row section-head"><h2>Kitchen tickets</h2><div class="switch">${['Active','Closed today'].map(t=>`<button data-filter="${t}" aria-pressed="${t===filter}">${t}</button>`).join('')}</div></div>
            <div class="board">${list.map(o=>orderCard(o)).join('')}</div>
            ${list.length?'':`<div class="panel empty">${filter==='Active' && !data.dishes.length && canEdit()?
            '<h3>Start with your first dish</h3><p>Add a dish to make your QR menu ready for orders.</p><button class="btn small" data-tab="Menu">Build menu</button>':
            '<h3>No tickets here yet</h3><p>This board checks for new orders automatically.</p>'}</div>`}`;
    }
    function dishes() {
        $('#content').innerHTML=`<div class="row section-head"><h2>Menu items (${data.dishes.length})</h2>
        ${canEdit()?'<button class="btn small" data-edit="">+ Add dish</button>':''}</div>
        <div class="catalog">${data.dishes.map(d=>`<article class="dish panel">${thumb(d)}
        <div><h3>${html(d.name)}</h3><p>${html(d.details)}</p><strong>${money(d.price)} · ${+d.available?'Available':'Sold out'}</strong></div>
        ${canEdit()?`<div class="controls"><button class="link" data-edit="${d.id}">Edit</button><button class="quiet" data-delete="${d.id}">Delete</button></div>`:''}</article>`).join('') ||
        '<div class="empty panel"><h3>No dishes yet</h3><p>Menu items will appear here.</p></div>'}</div>`;
    }
    function editDish(id) {
        const d=dishById(id) || {available:1};
        popup(id?'Edit dish':'Add dish',`
            <label>Dish name<input name="name" value="${html(d.name)}" required maxlength="100"></label>
            <label>Description<input name="details" value="${html(d.details)}" maxlength="250"></label>
            <label>Price (USD)<input name="price" type="number" step="0.01" min="0.01" max="9999" value="${id?d.price/100:''}" required></label>
            <label>Photo URL (optional)<input type="url" name="photo" placeholder="https://…" maxlength="500" value="${html(d.photo)}"></label>
            <label class="inline"><input type="checkbox" name="available" value="1" ${+d.available?'checked':''}> Available to order</label>`,
            'Save dish',values=>save('save_dish',{id,...values},'Menu updated'));
    }
    const roleOptions = current=>['Kitchen','Manager'].map(r=>`<option ${r===current?'selected':''}>${r}</option>`).join('');
    function team() {
        $('#content').innerHTML=`<div class="row section-head"><h2>Team · ${data.team.length} of ${DL.plans[data.subscription.plan].seats} seats</h2>
            <button class="btn small" id="invite">Invite member</button></div>
            <p>Kitchen staff manage orders. Managers can also edit the menu. Only owners can manage team access and billing.</p>
            <div class="catalog members">${data.team.map(m=>`<div class="row panel"><div><h3>${html(m.name)}</h3><p>${html(m.email)}</p></div>
            ${m.role==='Owner'?'<b>Owner</b>':`<div class="controls"><button class="link" data-role="${m.id}">${m.role} · Edit</button>
                <button class="quiet" data-remove="${m.id}">Remove</button></div>`}</div>`).join('')}</div>
            <button class="link" id="rename">Rename workspace</button>`;
    }
    function billing() {
        const s=data.subscription;
        $('#content').innerHTML=`<h2>Subscription</h2>
        <p>Current plan · ${DL.plans[s.plan].name} (${s.status==='free'?'free':s.cycle+' preview'}). Paid plans are in preview mode. No charges will be made.</p>
        <div class="switch">${['monthly','yearly'].map(c=>`<button data-cycle="${c}">${c==='monthly'?'Monthly':'Yearly'}</button>`).join('')}</div>
        <div class="steps">${Object.entries(DL.plans).map(([key,p])=>`<article><h3>${p.name}</h3>
            <div class="price" data-monthly="${p.price}" data-yearly="${p.annual}"></div>
            <p>${p.seats} seats · ${p.dishes} dishes</p>
            <button class="btn small" data-plan="${key}">${key==='starter'?'Choose Starter':'Preview '+p.name}</button></article>`).join('')}</div>`;
        updatePrices(cycle);
    }
    function share() {
        const svg = qrCode(data.url);
        const download = 'data:image/svg+xml;charset=utf-8,'+encodeURIComponent(svg);
        popup('Share your menu',`<div class="share-qr">${svg}</div><p>Guests can scan this code or open the link to place an order.</p>
            <input aria-label="Menu link" value="${html(data.url)}" readonly>
            <div class="row"><a class="link" href="${html(data.url)}" target="_blank" rel="noopener">Open menu</a>
            <a class="link" href="${download}" download="dishlark-menu.svg">Download QR</a></div>`,'Copy menu link',copy);
    }
    async function copy() {
        const input=$('input[readonly]',modal);
        input.select();
        try {await navigator.clipboard.writeText(input.value);}
        catch {if(!document.execCommand('copy')) throw new Error('Copy the selected link manually.');}
        modal.close();toast('Link copied');
    }
    function invite() {
        popup('Invite a team member',`<label>Email address<input type="email" name="email" required></label>
            <label>Role<select name="role">${roleOptions()}</select></label>
            <p>Share a private link with a new user. The link expires after 48 hours.</p>`,'Create invite link',async values=>{
                const url=await request('invite',values);
                popup('Invite link ready',`<p>Share this link with ${html(values.email)} to join as ${values.role}.</p><input readonly aria-label="Invitation link" value="${html(url)}">`,'Copy invite link',copy);
            });
    }
    app.addEventListener('click',async event=>{
        const button=event.target.closest('button');
        if(!button) return;
        const d=button.dataset;
        const order=orderById(button.closest('[data-order]')?.dataset.order);
        try {
            if(d.tab){
                tab=d.tab;
                render();
                if (tab==='Team' || tab==='Menu') {
                    const current = ++version;
                    const fresh = await request('load');
                    if(current===version && tab===d.tab && !modal.open) {
                        data=fresh;
                        if (!isOwner() && tab==='Team') tab='Orders';
                        render();
                    }
                }
            }
            if(d.filter){filter=d.filter;orders();}
            if(d.edit!==undefined) editDish(d.edit);
            if(d.delete) popup('Delete dish?',`<p>Remove ${html(dishById(d.delete).name)} from the menu? Existing orders will keep their original details.</p>`,'Delete dish',()=>save('delete_dish',{id:d.delete},'Dish deleted'));
            if(order && d.advance!==undefined) {
                button.disabled=true;
                await save('status',{id:order.id,from:order.status,status:nextStage[order.status]},'Order updated');
            }
            if(order && d.cancel!==undefined) popup('Cancel order #'+order.id+'?','<p>This will close the ticket.</p>','Cancel order',()=>save('status',{id:order.id,from:order.status,status:'Cancelled'},'Order cancelled'));
            if(button.id==='share') share();
            if(button.id==='invite') invite();
            if(button.id==='rename') popup('Rename workspace',`<label>Restaurant name<input name="restaurant" value="${html(data.name)}" maxlength="100" required></label>`,'Save name',v=>save('rename',v,'Workspace updated'));
            if(d.role) {
                const member=data.team.find(m=>String(m.id)===d.role);
                popup('Change permissions',`<label>${html(member.name)}<select name="role">${roleOptions(member.role)}</select></label>`,'Save role',v=>save('role',{...v,id:d.role},'Role updated'));
            }
            if(d.remove) popup('Remove team member?','<p>This user will lose access to this workspace.</p>','Remove member',()=>save('remove',{id:d.remove},'Team member removed'));
            if(d.cycle) updatePrices(d.cycle);
            if(d.plan) popup('Choose '+DL.plans[d.plan].name,`<p>Apply ${cycle} limits to this workspace? No payment will be taken.</p>`,'Confirm plan',()=>save('billing',{plan:d.plan,cycle},'Plan updated'));
        } catch(err) {toast(err.message);button.disabled=false;}
    });
    render();
    const plan = params.get('plan');
    if (tab==='Billing' && Object.hasOwn(DL.plans,plan) && plan!=='starter') {
        $('[data-plan="'+plan+'"]').click();
        history.replaceState(null,'',DL.routes.dashboard);
    }
    let polling=false;
    const poll = setInterval(async()=>{
        if (polling || document.hidden || modal.open) return;
        polling=true;
        const current=version;
        try{
            const fresh=await request('poll');
            if (current!==version || modal.open) return;
            const incoming=fresh.filter(o=>o.status==='New' && !orderById(o.id));
            if(incoming.length) toast('New order · '+incoming.map(o=>'#'+o.id).join(', '));
            if (JSON.stringify(fresh)!==JSON.stringify(data.orders)) {
                data.orders=fresh;
                if(tab==='Orders') orders();
            }
        }catch(err){toast('Updates paused. '+err.message);}
        finally{polling=false;}
    },6000);
    window.addEventListener('pagehide',()=>clearInterval(poll),{once:true});
    window.addEventListener('pageshow',e=>{if(e.persisted)location.reload();});
}
