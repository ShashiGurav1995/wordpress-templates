(()=>{
'use strict';
const $=(s,r=document)=>r.querySelector(s);
const $$=(s,r=document)=>[...r.querySelectorAll(s)];
const motion=matchMedia('(prefers-reduced-motion: reduce)');
let calm=motion.matches;
motion.addEventListener('change',()=>{calm=motion.matches;});
const pad=n=>String(n).padStart(2,'0');
const ymd=d=>d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate());
const parse=s=>{const m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(s||'');return m?new Date(+m[1],m[2]-1,+m[3]):null};
const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const label=d=>months[d.getMonth()]+' '+d.getDate()+', '+d.getFullYear();
// Adds months, clamping to the end of a shorter month (Jan 31 + 1 month = Feb 28), as the server does.
const addMonths=(d,m)=>{const t=new Date(d.getFullYear(),d.getMonth()+m,1);const last=new Date(t.getFullYear(),t.getMonth()+1,0).getDate();t.setDate(Math.min(d.getDate(),last));return t};
const days=(a,b)=>Math.round((b-a)/864e5);
window.Drillwren={addMonths,parse,ymd,label,get calm(){return calm;}};

/* Header */
const head=$('[data-head]');
if(head){const f=()=>head.classList.toggle('scrolled',scrollY>8);f();addEventListener('scroll',f,{passive:true})}
const menu=$('[data-menu]');
if(menu){const nav=$('#'+menu.getAttribute('aria-controls'));menu.addEventListener('click',()=>{const o=nav.classList.toggle('open');menu.setAttribute('aria-expanded',o)});
    document.addEventListener('keydown',e=>{if(e.key==='Escape' && nav.classList.contains('open')){nav.classList.remove('open');menu.setAttribute('aria-expanded','false');menu.focus()}})}

/* Small helpers wired by attribute */
document.addEventListener('click',e=>{
    const t=e.target.closest('[data-print],[data-copy],[data-open],[data-close]');
    if(!t)return;
    if(t.hasAttribute('data-print')){e.preventDefault();print()}
    if(t.hasAttribute('data-copy')){
        const src=t.parentElement.querySelector('[data-copy-src]');if(!src)return;
        const done=()=>{if(t.classList.contains('done'))return;const old=t.innerHTML;t.classList.add('done');t.textContent='Copied';setTimeout(()=>{t.classList.remove('done');t.innerHTML=old},1600)};
        (navigator.clipboard?navigator.clipboard.writeText(src.value):Promise.reject()).then(done,()=>{src.select();document.execCommand('copy');done()});
    }
    if(t.hasAttribute('data-open')){const p=document.getElementById(t.dataset.open);if(p){p.hidden=false;p.scrollIntoView({behavior:calm?'auto':'smooth',block:'start'});const f=p.querySelector('input:not([type=hidden]),select,textarea');f&&setTimeout(()=>f.focus({preventScroll:true}),calm?0:350)}}
    if(t.hasAttribute('data-close')){const p=document.getElementById(t.dataset.close);if(p)p.hidden=true}
});
document.addEventListener('submit',e=>{const f=e.target.closest('[data-confirm]');if(f && !confirm(f.dataset.confirm))e.preventDefault()},true);
$$('[data-autosubmit]').forEach(f=>f.addEventListener('change',()=>f.requestSubmit?f.requestSubmit():f.submit()));

/* Count up a number */
const count=(el,to,ms=900)=>{
    if(calm){el.textContent=to;return}
    const from=+el.textContent.replace(/\D/g,'')||0, t0=performance.now();
    if(from===to){el.textContent=to;return}
    const step=t=>{const k=calm?1:Math.min(1,(t-t0)/ms),e=1-Math.pow(1-k,3);el.textContent=Math.round(from+(to-from)*e);if(k<1)requestAnimationFrame(step)};
    requestAnimationFrame(step);
};
window.Drillwren.count=count;

/* Reveal, rings and bars when they scroll into view */
const rings=$$('.ring[data-ring]'), bars=$$('[data-bars],.bar');
if(!calm){rings.forEach(r=>{r.classList.add('pre');const b=r.querySelector('[data-count]');if(b)b.textContent='0'});$$('[data-bars]').forEach(b=>b.classList.add('pre'))}
const io=new IntersectionObserver(es=>es.forEach(en=>{
    if(!en.isIntersecting)return;
    const el=en.target;io.unobserve(el);
    el.classList.add('in');
    if(el.matches('.ring[data-ring]')){requestAnimationFrame(()=>el.classList.remove('pre'));const b=el.querySelector('[data-count]');b&&count(b,+b.dataset.count,1200)}
    if(el.matches('[data-bars]'))requestAnimationFrame(()=>el.classList.remove('pre'));
    if(el.matches('.stat [data-count],.stat>b[data-count]'))count(el,+el.dataset.count);
}),{rootMargin:'0px 0px -8% 0px',threshold:.1});
$$('.reveal').forEach((el,i)=>{if(!el.style.getPropertyValue('--i'))el.style.setProperty('--i',i%4);io.observe(el)});
rings.forEach(r=>io.observe(r));
$$('[data-bars]').forEach(b=>io.observe(b));
$$('.stat>b[data-count]').forEach(b=>{if(!calm)b.textContent='0';io.observe(b)});

/* Hero: an expiring forklift card gets an alert, a booking, a renewal and a stamp */
const hero=$('[data-hero]');
if(hero){
    const rate=$('[data-hero-rate]',hero),chip=$('[data-hero-chip]',hero),note=$('[data-hero-note]',hero);
    const base={chip:chip.textContent,cls:chip.className,note:note.textContent};
    let timers=[];
    const at=(ms,fn)=>timers.push(setTimeout(fn,ms));
    const reset=()=>{timers.forEach(clearTimeout);timers=[];hero.classList.remove('s1','s2','s3','s4','s5');chip.textContent=base.chip;chip.className=base.cls;note.textContent=base.note;rate.textContent='92'};
    const finish=()=>{hero.classList.add('go','s4','s5');chip.textContent='Valid';chip.className='chip st-valid sm';note.textContent='Forklift operator, renewed';rate.textContent='100'};
    const play=()=>{
        reset();
        if(calm){finish();return;}
        hero.classList.add('go');
        at(900,()=>hero.classList.add('s1'));
        at(2300,()=>hero.classList.add('s2'));
        at(3300,()=>{hero.classList.add('s3');chip.textContent='Booked';chip.className='chip st-pending sm'});
        at(4800,()=>{hero.classList.remove('s1','s2','s3');hero.classList.add('s4');chip.textContent='Valid';chip.className='chip st-valid sm';note.textContent='Forklift operator, renewed'});
        at(5600,()=>{hero.classList.add('s5');count(rate,100,700)});
    };
    motion.addEventListener('change',()=>{if(calm){reset();finish();}});
    if(calm)finish();
    else{const ho=new IntersectionObserver(es=>{if(es[0].isIntersecting){ho.disconnect();play()}},{threshold:.35});ho.observe(hero)}
    $('[data-replay]',hero)?.addEventListener('click',()=>calm?finish():play());
}

/* How it works: the step in view drives the stage */
const how=$('[data-how]');
if(how){
    const steps=$$('[data-step]',how),screens=$$('[data-screen]',how);
    const show=n=>{steps.forEach(s=>s.classList.toggle('on',s.dataset.step==n));screens.forEach(s=>s.classList.toggle('on',s.dataset.screen==n))};
    show(0);
    const so=new IntersectionObserver(es=>es.forEach(en=>{if(en.isIntersecting)show(en.target.dataset.step)}),{rootMargin:'-45% 0px -45% 0px'});
    steps.forEach(s=>{so.observe(s);s.addEventListener('click',()=>show(s.dataset.step))});
}

/* Look-ahead matrix */
const ahead=$('[data-ahead]');
if(ahead){
    const range=$('[data-ahead-range]',ahead),cells=$$('.cell[data-days]',ahead),warn=+$('[data-ahead-grid]',ahead).dataset.warn||30;
    const out=k=>$('[data-ahead-'+k+']',ahead);
    const today=new Date();
    const paint=()=>{
        const off=+range.value;let ok=0,exp=0,bad=0;
        cells.forEach(c=>{
            const d=+c.dataset.days;
            const left=d===0?-1:d-off;
            const st=left<0?'expired':(left<=warn?'expiring':'valid');
            if(!c.classList.contains('st-'+st)){c.classList.remove('st-valid','st-expiring','st-expired');c.classList.add('st-'+st)}
            c.title=d===0?'Never done, overdue':(left<0?'Expired '+(-left)+' days ago':'Expires in '+left+' days');
            st==='expired'?bad++:(ok++,st==='expiring'&&exp++);
        });
        const when=new Date(today);when.setDate(when.getDate()+off);
        out('label').textContent=off===0?'today':(off<60?'in '+off+' days':months[when.getMonth()]+' '+when.getFullYear());
        out('rate').textContent=Math.floor(ok/cells.length*100);out('exp').textContent=exp;out('bad').textContent=bad;
    };
    range.addEventListener('input',paint);paint();
}

/* Tabs */
$$('[data-tabs]').forEach(t=>{
    const tabs=$$('[role=tab]',t);
    const sel=b=>{tabs.forEach(x=>{const on=x===b;x.setAttribute('aria-selected',on);x.tabIndex=on?0:-1;document.getElementById(x.getAttribute('aria-controls')).classList.toggle('on',on)})};
    tabs.forEach((b,i)=>{b.addEventListener('click',()=>sel(b));b.addEventListener('keydown',e=>{const d=e.key==='ArrowRight'?1:e.key==='ArrowLeft'?-1:0;if(d){const n=tabs[(i+d+tabs.length)%tabs.length];sel(n);n.focus()}})});
});

/* Monthly / yearly toggle */
$$('[data-cycle]').forEach(b=>b.addEventListener('click',()=>{
    const c=b.dataset.cycle;
    $$('[data-cycle]').forEach(x=>x.setAttribute('aria-pressed',x.dataset.cycle===c));
    $$('.price b[data-month]').forEach(p=>{
        const s=p.querySelector('span'),v=p.dataset[c];
        if(calm){s.textContent=v;return}
        s.classList.add('flip');setTimeout(()=>{s.textContent=v;s.classList.remove('flip')},180);
    });
    $$('[data-cycle-note]').forEach(n=>n.textContent=c==='year'?'billed yearly':'billed monthly');
    $$('[data-cycle-input]').forEach(i=>i.value=c);
    document.dispatchEvent(new CustomEvent('dw:cycle',{detail:c}));
}));

/* Plan finder */
const finder=$('[data-finder]');
if(finder){
    const plans={starter:{n:'Starter',p:0,y:0,people:15,seats:2,sites:1},team:{n:'Team',p:49,y:39,people:75,seats:10,sites:3},business:{n:'Business',p:129,y:103,people:300,seats:40,sites:1e9}};
    const v=k=>{const i=$('[data-f="'+k+'"]',finder);return i.type==='checkbox'?i.checked:+i.value};
    let cycle='month',last='';
    const run=()=>{
        ['people','seats','sites'].forEach(k=>$('[data-f-out="'+k+'"]',finder).textContent=v(k)+(k==='people'&&v(k)>=400?'+':''));
        let pick='starter';
        if(v('people')>15||v('seats')>2||v('sites')>1||v('sessions')||v('self')||v('passport'))pick='team';
        if(v('people')>75||v('seats')>10||v('sites')>3||v('custom'))pick='business';
        const p=plans[pick],big=v('people')>300;
        $('[data-f-plan]',finder).textContent=big?'Business, or talk to us':p.n;
        $('[data-f-price]',finder).textContent=p.p?'$'+(cycle==='year'?p.y:p.p)+' a month for the workspace'+(cycle==='year'?', billed yearly':''):'Free for up to 15 people';
        const cta=$('[data-f-cta]',finder);cta.textContent=p.p?'Start a 14-day trial':'Start free';cta.href=cta.href.replace(/([?&])plan=[^&]*/,'$1').replace(/[?&]$/,'')+(cta.href.includes('?')?'&':'?')+'plan='+pick;
        if(pick!==last){last=pick;const f=$('[data-f-plan]',finder);f.classList.remove('bump');void f.offsetWidth;f.classList.add('bump');
            $$('.plan[data-plan]').forEach(c=>{c.classList.toggle('current',c.dataset.plan===pick);if(c.dataset.plan===pick && !calm){c.classList.remove('bump');void c.offsetWidth;c.classList.add('bump')}})}
    };
    finder.addEventListener('input',run);
    document.addEventListener('dw:cycle',e=>{cycle=e.detail;run()});
    run();
}

/* Review filter */
const filt=$('[data-filter]');
if(filt){
    const items=$$('[data-filter-items] [data-ind]');
    filt.addEventListener('click',e=>{
        const b=e.target.closest('button[data-f]');if(!b)return;
        $$('button',filt).forEach(x=>x.setAttribute('aria-pressed',x===b));
        items.forEach(i=>i.hidden=!!b.dataset.f && i.dataset.ind!==b.dataset.f);
        const u=new URL(location);b.dataset.f?u.searchParams.set('industry',b.dataset.f):u.searchParams.delete('industry');history.replaceState(null,'',u);
    });
}

/* Calendar files */
const ics=(title,startUtc,mins,where,desc)=>{
    const end=new Date(startUtc.getTime()+mins*6e4);
    const f=d=>d.toISOString().replace(/[-:]/g,'').replace(/\.\d{3}/,'');
    const esc=s=>String(s||'').replace(/([,;\\])/g,'\\$1').replace(/\n/g,'\\n');
    return ['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Drillwren//EN','BEGIN:VEVENT','UID:'+Date.now()+'@drillwren','DTSTAMP:'+f(new Date()),'DTSTART:'+f(startUtc),'DTEND:'+f(end),'SUMMARY:'+esc(title),where?'LOCATION:'+esc(where):'',desc?'DESCRIPTION:'+esc(desc):'','END:VEVENT','END:VCALENDAR'].filter(Boolean).join('\r\n');
};
const download=(name,text,type='text/calendar')=>{const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([text],{type}));a.download=name;document.body.appendChild(a);a.click();setTimeout(()=>{URL.revokeObjectURL(a.href);a.remove()},500)};
window.Drillwren.ics=ics;window.Drillwren.download=download;
document.addEventListener('click',e=>{
    const a=e.target.closest('[data-ics-link],a[data-ics-start]');if(!a)return;
    e.preventDefault();
    if(a.dataset.icsStart){const m=/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})/.exec(a.dataset.icsStart);const d=new Date(+m[1],m[2]-1,+m[3],+m[4],+m[5]);download('training-session.ics',ics(a.dataset.icsTitle,d,+a.dataset.icsMins||60,a.dataset.icsWhere,'Training session booked with Drillwren'));return}
    const box=a.closest('[data-ics]');const s=box.dataset.ics;
    const d=new Date(Date.UTC(+s.slice(0,4),+s.slice(4,6)-1,+s.slice(6,8),+s.slice(9,11),+s.slice(11,13)));
    download('drillwren-demo.ics',ics('Drillwren demo',d,+box.dataset.icsMins||30,'Video call','We\'ll set up your courses and first expiry alerts together.'));
});

/* Demo scheduler */
const sched=$('[data-sched]');
if(sched){
    const daysB=$$('.cal-day.open',sched),sets=$$('[data-times]',sched),lab=$('[data-sched-label]',sched);
    const pickDay=d=>{daysB.forEach(b=>b.setAttribute('aria-pressed',b.dataset.day===d));sets.forEach(s=>{const on=s.dataset.times===d;s.classList.toggle('on',on);if(!on)$$('input',s).forEach(i=>{i.checked=false})})};
    daysB.forEach(b=>b.addEventListener('click',()=>{pickDay(b.dataset.day);const f=$('[data-times="'+b.dataset.day+'"] input',sched);f&&f.focus({preventScroll:true})}));
    const checked=$('input[name=slot]:checked',sched);
    pickDay(checked?checked.value.split('|')[0]:(daysB[0]&&daysB[0].dataset.day));
    sched.addEventListener('change',e=>{if(e.target.name==='slot'){const t=e.target.nextElementSibling.textContent,d=e.target.closest('fieldset').querySelector('legend').textContent;lab.textContent='Book '+d+', '+t}});
}

/* Guide tool: training matrix builder (all in the browser) */
const mb=$('[data-mbuild]');
if(mb){
    const KEY='drillwren-matrix';
    let st;try{st=JSON.parse(localStorage.getItem(KEY))}catch(e){}
    st=st&&st.pos?st:{pos:['Supervisor','Forklift operator','Picker packer','Driver'],courses:[{n:'Forklift operator',r:36},{n:'First aid, CPR and AED',r:24},{n:'Fire extinguisher use',r:12},{n:'Defensive driving',r:24}],need:{'0-0':1,'1-0':1,'0-1':1,'0-2':1,'1-2':1,'2-2':1,'3-2':1,'3-3':1}};
    const renewTxt=m=>m?(m%12===0?(m===12?'Every year':'Every '+m/12+' years'):'Every '+m+' months'):'Once';
    const table=$('[data-mb-table]',mb),sum=$('[data-mb-sum]',mb);
    const save=()=>{try{localStorage.setItem(KEY,JSON.stringify(st))}catch(e){}};
    const esc=s=>s.replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    let fresh=-1;
    const draw=()=>{
        let h='<thead><tr><th scope="col">Position</th>'+st.courses.map((c,j)=>'<th scope="col">'+esc(c.n)+'<small>'+renewTxt(c.r)+'</small><button type="button" class="x" data-rmc="'+j+'" aria-label="Remove '+esc(c.n)+'">&times;</button></th>').join('')+'<th scope="col">Courses</th></tr></thead><tbody>';
        st.pos.forEach((p,i)=>{let n=0;h+='<tr'+(i===fresh?' class="new"':'')+'><th scope="row">'+esc(p)+' <button type="button" class="x" data-rmp="'+i+'" aria-label="Remove '+esc(p)+'">&times;</button></th>'+st.courses.map((c,j)=>{const on=st.need[i+'-'+j];n+=on?1:0;return '<td><input type="checkbox" data-c="'+i+'-'+j+'"'+(on?' checked':'')+' aria-label="'+esc(p)+' needs '+esc(c.n)+'"></td>'}).join('')+'<td><b>'+n+'</b></td></tr>'});
        table.innerHTML=h+'</tbody>';fresh=-1;
        const total=Object.values(st.need).filter(Boolean).length;
        sum.textContent=st.pos.length+' positions, '+st.courses.length+' courses, '+total+' requirements. Saved in this browser only.';
        save();
    };
    // Removing a row or column shifts the indexes in the "need" map.
    const remap=(fn)=>{const n={};Object.keys(st.need).forEach(k=>{const[i,j]=k.split('-').map(Number);const r=fn(i,j);if(r)n[r]=1});st.need=n};
    table.addEventListener('change',e=>{const k=e.target.dataset.c;if(k){e.target.checked?st.need[k]=1:delete st.need[k];const row=e.target.closest('tr');row.lastElementChild.firstChild.textContent=row.querySelectorAll('input:checked').length;save();sum.textContent=sum.textContent.replace(/\d+ requirements/,Object.keys(st.need).length+' requirements')}});
    table.addEventListener('click',e=>{
        const p=e.target.dataset.rmp,c=e.target.dataset.rmc;
        if(p!==undefined){st.pos.splice(+p,1);remap((i,j)=>i==p?null:(i>p?i-1:i)+'-'+j);draw()}
        if(c!==undefined){st.courses.splice(+c,1);remap((i,j)=>j==c?null:i+'-'+(j>c?j-1:j));draw()}
    });
    const addP=()=>{const i=$('[data-mb-pos-in]',mb),v=i.value.trim();if(!v)return i.focus();st.pos.push(v.slice(0,40));fresh=st.pos.length-1;i.value='';draw();i.focus()};
    const addC=()=>{const i=$('[data-mb-course-in]',mb),v=i.value.trim();if(!v)return i.focus();st.courses.push({n:v.slice(0,50),r:+$('[data-mb-renew]',mb).value});i.value='';draw();i.focus()};
    $('[data-mb-pos-add]',mb).addEventListener('click',addP);$('[data-mb-course-add]',mb).addEventListener('click',addC);
    $('[data-mb-pos-in]',mb).addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();addP()}});
    $('[data-mb-course-in]',mb).addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();addC()}});
    $('[data-mb-print]',mb).addEventListener('click',()=>print());
    $('[data-mb-csv]',mb).addEventListener('click',()=>{
        const q=s=>'"'+String(s).replace(/"/g,'""').replace(/^([=+\-@])/,"'$1")+'"';
        const rows=[['Position',...st.courses.map(c=>c.n+' ('+renewTxt(c.r)+')')].map(q).join(',')];
        st.pos.forEach((p,i)=>rows.push([q(p),...st.courses.map((c,j)=>st.need[i+'-'+j]?'"Required"':'""')].join(',')));
        download('training-matrix.csv','\ufeff'+rows.join('\r\n'),'text/csv');
    });
    draw();
}

/* Guide tool: expiry date calculator */
const xc=$('[data-expcalc]');
if(xc){
    const g=k=>$('[data-x="'+k+'"]',xc),o=k=>$('[data-x-'+k+']',xc);
    const done=g('done');if(!done.value){const d=new Date();d.setMonth(d.getMonth()-20);done.value=ymd(d)}
    done.max=ymd(new Date());
    const run=()=>{
        const custom=g('course').value==='0';o('custom').hidden=!custom;
        const m=custom?Math.max(1,Math.min(120,+g('months').value||12)):+g('course').value;
        const d=parse(done.value);if(!d)return;
        const exp=addMonths(d,m),today=new Date();today.setHours(0,0,0,0);
        const warn=+g('warn').value,start=new Date(exp);start.setDate(start.getDate()-warn);
        const left=days(today,exp),span=days(d,exp);
        const b=o('exp');b.textContent=label(exp);b.classList.remove('flash');void b.offsetWidth;b.classList.add('flash');
        const st=left<0?['expired','Expired']:(left<=warn?['expiring','Book the renewal now']:['valid','Valid']);
        const chip=o('chip');chip.className='chip st-'+st[0];chip.textContent=st[1];
        const pct=x=>Math.max(0,Math.min(100,x/span*100))+'%';
        o('bar').style.width=pct(days(d,today));o('today').style.left=pct(days(d,today));o('warnmark').style.left=pct(span-warn);
        o('from').textContent='Completed '+label(d);o('to').textContent='Expires '+label(exp);
        o('note').innerHTML=left<0?'This expired <b>'+(-left)+' days ago</b>. Anyone doing this work needs retraining before their next shift.':(left<=warn?'It expires in <b>'+left+' days</b>. Book the renewal this week.':'Start booking the renewal on <b>'+label(start)+'</b>, '+warn+' days before it expires. That\'s '+days(today,start)+' days from today.');
        o('ics').dataset.start=ymd(start<today?today:start);
    };
    xc.addEventListener('input',run);xc.addEventListener('change',run);run();
    o('ics').addEventListener('click',e=>{e.preventDefault();const d=parse(o('ics').dataset.start);d.setHours(9);download('training-renewal.ics',ics('Book training renewal: '+g('course').selectedOptions[0].textContent.split(',')[0],d,30,'','Expires '+o('exp').textContent+'. Made with the Drillwren expiry calculator.'))});
}

/* Guide tool: audit readiness checklist */
const au=$('[data-audit]');
if(au){
    const boxes=$$('input[type=checkbox]',au),ring=$('.ring',au),fg=$('.ring-fg',ring),num=$('[data-count]',ring);
    const total=boxes.reduce((s,b)=>s+ +b.dataset.w,0),C=+fg.style.getPropertyValue('--c')||276.46;
    const KEY='drillwren-audit';
    try{(JSON.parse(localStorage.getItem(KEY))||[]).forEach(i=>boxes[i]&&(boxes[i].checked=true))}catch(e){}
    const run=()=>{
        const got=boxes.reduce((s,b)=>s+(b.checked?+b.dataset.w:0),0),pct=Math.round(got/total*100);
        ring.classList.remove('pre','ring-good','ring-warn','ring-bad');ring.classList.add(pct>=90?'ring-good':pct>=60?'ring-warn':'ring-bad');
        fg.style.strokeDashoffset=C*(1-pct/100);num.dataset.count=pct;count(num,pct,600);
        const crit=boxes.filter(b=>!b.checked && b.dataset.w==='3').length;
        $('[data-audit-verdict]',au).textContent=pct>=90?'Ready for an audit':crit?crit+' critical gap'+(crit>1?'s':'')+' to close first':pct>=60?'Nearly there':'Plenty to fix, start at the top';
        const fix=boxes.filter(b=>!b.checked).sort((a,b)=>b.dataset.w-a.dataset.w).slice(0,5);
        $('[data-audit-fix]',au).innerHTML=fix.map(b=>'<li>'+b.dataset.fix.replace(/</g,'&lt;')+'</li>').join('');
        try{localStorage.setItem(KEY,JSON.stringify(boxes.map((b,i)=>b.checked?i:-1).filter(i=>i>=0)))}catch(e){}
    };
    au.addEventListener('change',run);run();
}
})();
