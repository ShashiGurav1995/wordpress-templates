/* Nibloom: the learner, instructor and team app. Loaded after site.js, which provides window.nb. */
(()=>{
'use strict';
const {$,$$,calm}=window.nb;

/* ---------- Petal burst: the app's one celebration effect ---------- */
const fx=$('[data-fx]');
const colors=['#E8457A','#F6B93B','#5FCB94','#4A6CF7','#FDE3EC'];
const burst=(x,y,count=26,spread=1)=>{
    if(calm||!fx)return;
    for(let i=0;i<count;i++){
        const p=document.createElement('i'),a=Math.random()*Math.PI*2,d=(80+Math.random()*180)*spread;
        p.style.cssText=`left:${x}px;top:${y}px;background:${colors[i%colors.length]};--x:${Math.cos(a)*d}px;--y:${Math.sin(a)*d+120*spread}px;--r:${Math.random()*720-360}deg;--d:${1.1+Math.random()*.9}s`;
        fx.appendChild(p);setTimeout(()=>p.remove(),2200);
    }
};
const burstFrom=(el,count,spread)=>{const r=el.getBoundingClientRect();burst(r.left+r.width/2,r.top+r.height/2,count,spread);};
window.nb.burst=burst;

/* ---------- Side menu and lesson list on small screens ---------- */
const side=$('[data-side]'),opener=$('[data-side-open]');
const sideOpen=o=>{if(!side)return;side.classList.toggle('open',o);opener&&opener.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':'';};
opener&&opener.addEventListener('click',()=>sideOpen(true));
$$('[data-side-close]').forEach(b=>b.addEventListener('click',()=>sideOpen(false)));
const curric=$('[data-curric]'),ct=$('[data-curric-toggle]');
if(curric&&ct){
    ct.addEventListener('click',e=>{e.stopPropagation();const o=!curric.classList.contains('open');curric.classList.toggle('open',o);ct.setAttribute('aria-expanded',o);});
    document.addEventListener('click',e=>{if(curric.classList.contains('open')&&!curric.contains(e.target)){curric.classList.remove('open');ct.setAttribute('aria-expanded','false');}});
}
addEventListener('keydown',e=>{
    if(e.key==='Escape'){sideOpen(false);curric&&curric.classList.remove('open');$$('details.me[open]').forEach(d=>d.open=false);}
    if(e.key==='/'&&!e.target.closest('input,textarea,select,[contenteditable]')){const q=$('#q');if(q){e.preventDefault();q.focus();}}
});
document.addEventListener('click',e=>{$$('details.me[open]').forEach(d=>{if(!d.contains(e.target))d.open=false;});});

/* ---------- Toasts ---------- */
const toast=$('[data-toast]');
// The success key the server sent, read before the URL is tidied below.
const done=new URLSearchParams(location.search).get('done');
if(toast){
    const hide=()=>{toast.classList.add('out');setTimeout(()=>toast.remove(),400);};
    $('[data-toast-close]',toast)?.addEventListener('click',hide);
    setTimeout(hide,5200);
}
// Drop ?done= so a reload doesn't repeat the message.
if(done!==null){const u=new URL(location.href);u.searchParams.delete('done');history.replaceState(null,'',u.pathname+u.search+u.hash);}

/* ---------- Lesson viewer ---------- */
const celebrate=$('[data-celebrate]');
if(celebrate){
    setTimeout(()=>{burst(innerWidth/2,innerHeight/3,60,1.6);setTimeout(()=>burst(innerWidth*.25,innerHeight/2,30),300);setTimeout(()=>burst(innerWidth*.75,innerHeight/2,30),550);},300);
}
const result=$('[data-q-result]');
if(result&&result.classList.contains('pass'))setTimeout(()=>burstFrom($('.qr-score',result),34,1.1),500);
$$('[data-quiz] .q-opt input').forEach(i=>i.addEventListener('change',()=>{
    const opt=i.closest('.q-opt');opt.classList.remove('picked');void opt.offsetWidth;opt.classList.add('picked');
}));
const qf=$('[data-q-form]');
if(qf){
    qf.addEventListener('submit',e=>{
        const missing=$$('fieldset.q',qf).find(f=>!$('input:checked',f));
        if(missing){e.preventDefault();missing.scrollIntoView({behavior:calm?'auto':'smooth',block:'center'});missing.animate&&missing.animate([{transform:'translateX(-6px)'},{transform:'translateX(6px)'},{transform:'none'}],{duration:300});}
    });
}
$$('[data-complete]').forEach(f=>f.addEventListener('submit',e=>{
    if(calm||f.dataset.sent)return;e.preventDefault();f.dataset.sent=1;
    const b=$('button',f);burstFrom(b,28);b.disabled=true;setTimeout(()=>f.submit(),480);
}));
// The current lesson's link stays in view in the curriculum.
$('.cl.on')?.scrollIntoView({block:'nearest'});

/* ---------- Notes save as you type ---------- */
$$('[data-note]').forEach(f=>{
    const ta=$('textarea',f),state=$('[data-note-state]',f);let t=0,last=ta.value;
    const save=async()=>{
        if(ta.value===last)return;
        const body=new FormData(f);body.set('ajax','1');state.textContent='Saving…';state.classList.remove('saved');
        try{
            const r=await fetch(f.action||location.href,{method:'POST',body,credentials:'same-origin'});
            const j=await r.json();
            if(j&&j.success){last=ta.value;state.textContent='Saved at '+j.data.saved;state.classList.add('saved');}
            else state.textContent='Not saved. Use the button.';
        }catch(_){state.textContent='Not saved. Use the button.';}
    };
    ta.addEventListener('input',()=>{clearTimeout(t);state.textContent='';t=setTimeout(save,1200);});
    ta.addEventListener('blur',()=>{clearTimeout(t);save();});
    f.addEventListener('submit',e=>{e.preventDefault();clearTimeout(t);save();});
});

/* ---------- Office hours: pick a day, then a time ---------- */
$$('[data-slots]').forEach(f=>{
    const sync=()=>{
        const d=$('[data-day]:checked',f);if(!d)return;
        $$('[data-times]',f).forEach(row=>{
            const on=row.dataset.times===d.value;row.hidden=!on;
            $$('input',row).forEach((i,k)=>{i.disabled=!on;if(!on)i.checked=false;});
            if(on&&!$('input:checked',row)){const first=$('input',row);first&&(first.checked=true);}
        });
    };
    $$('[data-day]',f).forEach(d=>d.addEventListener('change',sync));sync();
});

/* ---------- Lesson editor ---------- */
const ed=$('[data-editor]');
if(ed){
    const types=$$('[data-type]',ed);
    const sync=()=>{
        const t=(types.find(x=>x.checked)||types[0]).value;
        $$('[data-for]',ed).forEach(s=>{s.hidden=!s.dataset.for.split(' ').includes(t);});
        $$('[data-label-slides]',ed).forEach(x=>x.hidden=t!=='slides');
        $$('[data-label-reading]',ed).forEach(x=>x.hidden=!['reading','video'].includes(t));
        $$('[data-label-assignment]',ed).forEach(x=>x.hidden=t!=='assignment');
    };
    types.forEach(x=>x.addEventListener('change',sync));sync();
    const qb=$('[data-qb]',ed);
    const renumber=()=>$$('[data-qb-item]',qb).forEach((it,i)=>{
        $('[data-qb-n]',it).textContent=i+1;
        $$('[name]',it).forEach(el=>{el.name=el.name.replace(/\[\d+\]/,'['+i+']');});
        $('[data-qb-remove]',it).hidden=$$('[data-qb-item]',qb).length<2;
    });
    $('[data-qb-add]',ed)?.addEventListener('click',()=>{
        const items=$$('[data-qb-item]',qb),c=items[items.length-1].cloneNode(true);
        $$('input,textarea',c).forEach(x=>x.value='');
        qb.appendChild(c);renumber();$('input',c).focus();
    });
    qb&&qb.addEventListener('click',e=>{const b=e.target.closest('[data-qb-remove]');if(!b)return;b.closest('[data-qb-item]').remove();renumber();});
    qb&&renumber();
}

/* ---------- Small helpers ---------- */
$$('[data-autosubmit]').forEach(s=>s.addEventListener('change',()=>s.form.submit()));
$$('[data-confirm]').forEach(b=>b.addEventListener('click',e=>{if(!confirm(b.dataset.confirm))e.preventDefault();}));
$$('[data-assign]').forEach(f=>{
    const list=$('[data-who-list]',f);
    const sync=()=>{const some=$('[data-who]:checked',f)?.value==='some';list.hidden=!some;};
    $$('[data-who]',f).forEach(r=>r.addEventListener('change',sync));sync();
});
// A form that is on its way shouldn't be sent twice by an impatient second click.
$$('form[method=post]').forEach(f=>f.addEventListener('submit',e=>{
    if(e.defaultPrevented||f.matches('[data-note]'))return;
    const b=e.submitter||$('button[type=submit]',f);
    if(b){setTimeout(()=>{b.disabled=true;b.dataset.busy=1;},0);}
}));
// Coming back with the browser's Back button shouldn't leave buttons switched off.
addEventListener('pageshow',e=>{if(e.persisted)$$('button[data-busy]').forEach(b=>{b.disabled=false;delete b.dataset.busy;});});
// Welcome bursts for the moments that are worth one.
if(['enrolled','bought','trial','plus','team_created','joined'].includes(done))setTimeout(()=>burst(innerWidth-120,innerHeight-60,30,1),400);
})();
