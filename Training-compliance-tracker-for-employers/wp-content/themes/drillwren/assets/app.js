(()=>{
'use strict';
const $=(s,r=document)=>r.querySelector(s);
const $$=(s,r=document)=>[...r.querySelectorAll(s)];
const D=window.Drillwren||{};
const calm=D.calm;

/* Side menu on small screens */
const side=$('[data-side]');
if(side){
    const btn=$('[data-side-open]');
    const set=o=>{side.classList.toggle('open',o);btn&&btn.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':'';if(o)side.querySelector('a,button')?.focus()};
    btn&&btn.addEventListener('click',()=>set(true));
    $$('[data-side-close]').forEach(b=>b.addEventListener('click',()=>{set(false);btn&&btn.focus()}));
    document.addEventListener('keydown',e=>{if(e.key==='Escape' && side.classList.contains('open')){set(false);btn&&btn.focus()}});
}

/* Account menu closes on outside click */
document.addEventListener('click',e=>{$$('details.me[open]').forEach(d=>{if(!d.contains(e.target))d.open=false})});

/* Toast: leave after a few seconds and clean the URL */
const toast=$('[data-toast]');
if(toast){
    const go=()=>{toast.classList.add('out');setTimeout(()=>toast.remove(),400)};
    $('[data-toast-close]',toast)?.addEventListener('click',go);
    setTimeout(go,5200);
    const u=new URL(location);if(u.searchParams.has('done')){u.searchParams.delete('done');history.replaceState(null,'',u.pathname+u.search+u.hash)}
}

/* "/" focuses search */
const q=$('.top-search input');
document.addEventListener('keydown',e=>{
    if(e.key!=='/' || !q || e.ctrlKey || e.metaKey)return;
    const t=e.target;if(t.closest('input,textarea,select,[contenteditable]'))return;
    e.preventDefault();q.focus();q.select();
});

/* Record form: work out the expiry from the course's renewal interval */
$$('[data-record-form]').forEach(f=>{
    const course=$('[data-renew-src]',f),done=$('[data-done]',f),exp=$('[data-expires]',f),note=$('[data-renew-note]',f),never=$('input[name=no_expiry]',f);
    if(!course||!done||!exp)return;
    let touched=!!exp.value;
    exp.addEventListener('input',()=>{touched=!!exp.value});
    const calc=()=>{
        const opt=course.selectedOptions[0],m=opt?+opt.dataset.renew:0,d=D.parse&&D.parse(done.value);
        if(note)note.textContent=opt&&opt.value?(m?'Renews every '+(m%12?m+' months':m/12===1?'year':m/12+' years'):'This course never expires'):'Worked out from the course';
        if(touched || !d)return;
        if(!opt||!opt.value){exp.value='';return}
        exp.value=m?D.ymd(D.addMonths(d,m)):'';
        exp.classList.remove('flash');void exp.offsetWidth;exp.classList.add('flash');
    };
    course.addEventListener('change',()=>{touched=false;calc()});
    done.addEventListener('change',calc);done.addEventListener('input',calc);
    never&&never.addEventListener('change',()=>{exp.disabled=never.checked});
    calc();
});

/* Drop zone: show the file chosen or dropped */
$$('[data-drop]').forEach(z=>{
    const input=$('[data-file]',z),name=$('[data-file-name]',z),orig=name?name.textContent:'';
    const show=()=>{const f=input.files[0];z.classList.toggle('has',!!f);if(name)name.textContent=f?f.name+' ('+Math.max(1,Math.round(f.size/1024))+' KB)':orig};
    input.addEventListener('change',show);
    ['dragenter','dragover'].forEach(ev=>z.addEventListener(ev,e=>{e.preventDefault();z.classList.add('over')}));
    ['dragleave','drop'].forEach(ev=>z.addEventListener(ev,()=>z.classList.remove('over')));
    z.addEventListener('drop',e=>{e.preventDefault();if(e.dataTransfer.files.length){input.files=e.dataTransfer.files;show()}});
});

/* Roster paste: count lines as you type */
const roster=$('[data-roster]'),rc=$('[data-roster-count]');
if(roster&&rc){const f=()=>{const n=roster.value.split(/\n/).filter(l=>l.trim()).length;rc.textContent=n?n+' '+(n===1?'person':'people')+' to import':''};roster.addEventListener('input',f);f()}

/* Sites and positions lists */
$$('[data-name-list]').forEach(list=>{
    const card=list.parentElement,tpl=$('[data-name-tpl]',card),add=$('[data-name-add]',card),max=+list.dataset.max||0;
    const sync=()=>{if(add)add.hidden=!!max && list.children.length>=max};
    add&&add.addEventListener('click',()=>{list.appendChild(tpl.content.cloneNode(true));list.lastElementChild.querySelector('input').focus();sync()});
    list.addEventListener('click',e=>{const b=e.target.closest('[data-name-remove]');if(b && !b.disabled && list.children.length>1){b.closest('li').remove();sync()}});
    sync();
});

/* Workspace color previews straight away */
$$('[data-swatch]').forEach(r=>r.addEventListener('change',()=>document.body.style.setProperty('--brand',r.value)));

/* Accept: stamp the card before the form posts */
document.addEventListener('submit',e=>{
    const b=e.submitter;if(!b || !b.hasAttribute('data-stamp') || calm || e.defaultPrevented)return;
    const card=b.closest('.review-card,.attendance');if(!card || card.dataset.sent)return;
    e.preventDefault();card.dataset.sent='1';
    const s=document.createElement('span');s.className='stamp in';s.setAttribute('aria-hidden','true');s.textContent=b.closest('.attendance')?'Renewed':'Accepted';
    s.style.cssText='position:absolute;right:24px;top:24px;transform:rotate(-12deg)';
    card.style.position='relative';card.appendChild(s);
    s.animate([{transform:'rotate(-12deg) scale(2.4)',opacity:0},{transform:'rotate(-12deg) scale(1)',opacity:1}],{duration:380,easing:'cubic-bezier(.34,1.56,.64,1)'});
    setTimeout(()=>{const f=b.form;const h=document.createElement('input');h.type='hidden';h.name=b.name||'_';h.value=b.value||'';if(b.name)f.appendChild(h);f.submit()},520);
});

/* Highlight the requirement named in the URL hash */
if(location.hash && /^#c\d+$/.test(location.hash)){const el=document.getElementById(location.hash.slice(1));el&&el.scrollIntoView({block:'center'})}
})();
