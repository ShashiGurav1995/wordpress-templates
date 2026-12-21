const $=(selector,root=document)=>root.querySelector(selector);
const $$=(selector,root=document)=>[...root.querySelectorAll(selector)];
const params=new URLSearchParams(location.search);
const escapeHTML=(value)=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const icon=name=>`<svg class="ico" aria-hidden="true"><use href="${RIDGE.assets}icons.svg#${name}"/></svg>`;
const formData=form=>Object.fromEntries(new FormData(form));
let toastTimer;
function toast(message){
    $('#toast').textContent=message;
    $('#toast').classList.add('visible');
    clearTimeout(toastTimer);
    toastTimer=setTimeout(()=>$('#toast').classList.remove('visible'),4200);
}
const toggle=$('#nav-toggle');
toggle?.addEventListener('click',()=>toggle.setAttribute('aria-expanded',String(toggle.getAttribute('aria-expanded')!=='true')));
function dismissMenus(event){
    if(!event || !event.target.closest('.site-header') || event.target.closest('nav a')) toggle?.setAttribute('aria-expanded','false');
    $$('#main-nav details').forEach(el=>{if(!event || !el.contains(event.target) || event.target.closest('a'))el.open=false;});
}
document.addEventListener('click',dismissMenus);
document.addEventListener('keydown',e=>{if(e.key==='Escape')dismissMenus();});
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches){
    const observer=new IntersectionObserver(entries=>{
        entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.remove('pending');observer.unobserve(entry.target);}});
    },{rootMargin:'0px 0px 60px'});
    $$('.reveal').forEach(el=>{el.classList.add('pending');observer.observe(el);});
}
async function api(op,values={}){
    const response=await fetch(RIDGE.endpoint,{method:'POST',body:new URLSearchParams({...values,op,action:'ridge',nonce:RIDGE.nonce})});
    const result=await response.json();
    if (!result.success)throw new Error(result.data||'Request failed. Reload and try again.');
    return result.data;
}
function bindForm(form,submit){
    form.addEventListener('submit',async event=>{
        event.preventDefault();
        const button=$('button:not([type=button])',form);
        const error=$('.error',form);
        if(button.disabled)return;
        button.disabled=true;
        error.textContent='';
        try{await submit(formData(form));}
        catch(err){error.textContent=err.message;}
        finally{button.disabled=false;}
    });
}
let cycle=params.get('cycle')==='yearly'?'yearly':'monthly';
function updatePrices(period){
    cycle=period;
    $$('[data-cycle]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.cycle===cycle)));
    $$('.price').forEach(el=>el.innerHTML='$'+el.dataset[cycle]+'<small> / '+(cycle==='monthly'?'month':'year')+'</small>');
    $$('a[data-plan]').forEach(a=>{
        const url=new URL(a.href);
        url.searchParams.set('cycle',cycle);
        a.href=url.href;
    });
}
if(RIDGE.page==='pricing'){
    $$('[data-cycle]').forEach(btn=>btn.onclick=()=>updatePrices(btn.dataset.cycle));
    updatePrices(cycle);
}
const account=$('#account');
if(account)bindForm(account,async data=>{
    await api(account.dataset.op,{...data,invite:params.get('invite')||''});
    const url=new URL(RIDGE.routes.dashboard);
    if(params.has('plan')){
        url.searchParams.set('plan',params.get('plan'));
        url.searchParams.set('cycle',cycle);
    }
    location.assign(url);
});
