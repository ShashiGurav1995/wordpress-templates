/* Nibloom: public pages. Everything here is an enhancement: forms and links work without it. */
(()=>{
'use strict';
const $=(s,r=document)=>r.querySelector(s);
const $$=(s,r=document)=>Array.from(r.querySelectorAll(s));
const motion=matchMedia('(prefers-reduced-motion: reduce)');
let calm=motion.matches;
motion.addEventListener('change',()=>{calm=motion.matches;});
const money=n=>'$'+Math.round(n).toLocaleString('en-US');
window.nb={$, $$, get calm(){return calm;}, money};

/* ---------- Reveal on scroll, blooms, count-up ---------- */
const countUp=el=>{
    if(el.dataset.counted)return;el.dataset.counted=1;
    const to=parseFloat(el.dataset.count);if(isNaN(to))return;
    if(calm||to===0){el.textContent=to;return;}
    const dec=(String(el.dataset.count).split('.')[1]||'').length,t0=performance.now(),dur=1100;
    const step=t=>{const p=calm?1:Math.min(1,(t-t0)/dur),e=1-Math.pow(1-p,3);el.textContent=(to*e).toFixed(dec);if(p<1)requestAnimationFrame(step);};
    requestAnimationFrame(step);
};
$$('[data-stagger]').forEach(g=>Array.from(g.children).forEach((c,i)=>c.style.setProperty('--n',i%6)));
if(!('IntersectionObserver' in window))document.documentElement.classList.remove('js');
const seen=('IntersectionObserver' in window)?new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting)return;
    const el=e.target;el.classList.add('in');seen.unobserve(el);
    if(el.matches('[data-count]'))countUp(el);
    $$('[data-count]',el).forEach(countUp);
}),{rootMargin:'0px 0px -8% 0px',threshold:.08}):{observe(){}};
$$('[data-reveal],[data-stagger],[data-bloom],.foot-garden,[data-count]').forEach(el=>seen.observe(el));
// Anything already on screen at load shows straight away, without waiting for a scroll.
requestAnimationFrame(()=>$$('[data-reveal],[data-stagger],[data-bloom]').forEach(el=>{const r=el.getBoundingClientRect();if(r.top<innerHeight&&r.bottom>0)el.classList.add('in');}));

/* ---------- Header ---------- */
const head=$('[data-head]');
if(head){const on=()=>head.classList.toggle('scrolled',scrollY>8);on();addEventListener('scroll',on,{passive:true});}
const menu=$('[data-menu]'),nav=$('#nav');
if(menu&&nav){
    menu.addEventListener('click',()=>{const open=!nav.classList.contains('open');nav.classList.toggle('open',open);menu.setAttribute('aria-expanded',open);});
    const drop=$('.nav-drop',nav);
    drop&&drop.firstElementChild.addEventListener('click',e=>{if(innerWidth<=960&&!drop.classList.contains('open')){e.preventDefault();drop.classList.add('open');}});
    addEventListener('keydown',e=>{if(e.key==='Escape'&&nav.classList.contains('open')){nav.classList.remove('open');menu.setAttribute('aria-expanded','false');menu.focus();}});
}

/* ---------- Range inputs: coloured fill ---------- */
const fill=r=>r.style.setProperty('--fill',((r.value-r.min)/(r.max-r.min)*100)+'%');
$$('input[type=range]').forEach(r=>{fill(r);r.addEventListener('input',()=>fill(r));});
const bump=el=>{if(calm||!el)return;el.classList.remove('bump');void el.offsetWidth;el.classList.add('bump');};

/* ---------- Hero: a lesson finished, played as a timeline ---------- */
const hero=$('[data-hero]');
if(hero){
    const bloomTxt=$('[data-hero-bloom]',hero),streak=$('[data-hero-streak]',hero),petals=$$('.f-bloom .petal',hero),pct=$('.f-bloom .bloom-pct b',hero);
    const times=[600,1500,1600,1500,1300,1500];let timer=0,step=0;
    const set=n=>{
        hero.dataset.step=n;
        const done=n>=6;
        bloomTxt&&(bloomTxt.textContent=(done?6:5)+' of 6 lessons');
        streak&&(streak.textContent=done?6:5);
        petals[5]&&petals[5].classList.toggle('on',done);
        pct&&(pct.textContent=done?100:83);
    };
    const play=()=>{clearTimeout(timer);if(calm){set(6);return;}step=0;set(0);const go=()=>{step++;set(step);if(step<6)timer=setTimeout(go,times[step]);};timer=setTimeout(go,times[0]);};
    motion.addEventListener('change',()=>{if(calm){clearTimeout(timer);set(6);}});
    if(calm||!('IntersectionObserver' in window))set(6);
    else{const io=new IntersectionObserver(es=>{if(es[0].isIntersecting){io.disconnect();play();}},{threshold:.3});io.observe(hero);}
    $('[data-hero-replay]',hero)?.addEventListener('click',play);
}

/* ---------- How it works ---------- */
const steps=$$('[data-how]');
if(steps.length){
    const panels=$$('[data-hv]');let cur=0,auto=0;
    const show=i=>{cur=i;steps.forEach((s,k)=>s.classList.toggle('on',k===i));panels.forEach((p,k)=>p.classList.toggle('on',k===i));};
    const box=steps[0].closest('.how');
    const loop=()=>{
        clearInterval(auto);
        if(!calm&&!box.matches(':hover, :focus-within'))auto=setInterval(()=>show((cur+1)%steps.length),4200);
    };
    motion.addEventListener('change',loop);
    steps.forEach((s,i)=>{s.tabIndex=0;s.setAttribute('role','button');s.addEventListener('click',()=>{show(i);loop();});s.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();show(i);loop();}});});
    box.addEventListener('mouseenter',()=>clearInterval(auto));box.addEventListener('mouseleave',loop);
    box.addEventListener('focusin',()=>clearInterval(auto));
    box.addEventListener('focusout',()=>requestAnimationFrame(loop));
    show(0);loop();
}

/* ---------- Planner ---------- */
const planner=$('[data-planner]');
if(planner){
    const avg=parseFloat(planner.dataset.avg)||45,mi=$('[data-in=min]',planner),di=$('[data-in=days]',planner);
    const cells=$$('.po-week',planner).map(w=>$$('i',w));
    const run=()=>{
        const m=+mi.value,d=+di.value,month=Math.round(m*d*4.3),courses=month/avg;
        $('[data-out=min]',planner).textContent=m;$('[data-out=days]',planner).textContent=d;
        const c=$('[data-out=courses]',planner);c.textContent=courses.toFixed(1);bump(c);
        const every=courses>0?Math.max(1,Math.round(30/courses)):0;
        $('[data-out=note]',planner).textContent=`That's ${month} minutes a month: `+(courses>=1?`a certificate every ${every} day${every===1?'':'s'}.`:`your first certificate in about ${Math.ceil(avg/(m*d)*7)} days.`);
        // Learning days light up from Monday, staggered week by week.
        cells.forEach((w,wi)=>w.forEach((x,k)=>{const on=k<d;if(x.classList.contains('on')!==on){x.style.transitionDelay=calm?'0s':(wi*60+k*25)+'ms';x.classList.toggle('on',on);}}));
    };
    mi.addEventListener('input',run);di.addEventListener('input',run);run();
}

/* ---------- Billing cycle: every toggle on the page moves together ---------- */
let cycle='year';
const setCycle=c=>{
    cycle=c;
    $$('[data-cycle]').forEach(b=>b.setAttribute('aria-pressed',b.dataset.cycle===c));
    $$('[data-plans] b[data-month]').forEach(b=>{
        const span=b.querySelector('span'),v=b.dataset[c];if(!span||span.textContent===v)return;
        b.classList.add('flip');setTimeout(()=>{span.textContent=v;b.classList.remove('flip');},calm?0:180);
    });
    $$('[data-cycle-note]').forEach(n=>{const b=n.closest('.plan').querySelector('b[data-month]');n.textContent=c==='year'?`billed $${b.dataset.year*12} yearly`:'billed monthly, cancel any time';});
    document.dispatchEvent(new CustomEvent('nb:cycle'));
};
$$('[data-cycle]').forEach(b=>b.addEventListener('click',()=>setCycle(b.dataset.cycle)));

/* ---------- Calculators ---------- */
const plusCalc=$('[data-calc-plus]');
if(plusCalc){
    const n=$('[data-in=n]',plusCalc),avg=+plusCalc.dataset.avg,mo=+plusCalc.dataset.month,yr=+plusCalc.dataset.year;
    const run=()=>{
        const k=+n.value,buy=k*avg,plus=cycle==='year'?yr*12:mo*12,max=Math.max(buy,plus);
        $('[data-out=n]',plusCalc).textContent=k;
        $('[data-out=buy]',plusCalc).textContent=money(buy);
        $('[data-out=plus]',plusCalc).textContent=money(plus);
        $('[data-out=plus]',plusCalc).previousElementSibling.textContent=cycle==='year'?'Plus, billed yearly':'Plus, paid monthly for a year';
        const bb=$('[data-bar=buy]',plusCalc),bp=$('[data-bar=plus]',plusCalc);
        bb.style.width=(buy/max*100)+'%';bp.style.width=(plus/max*100)+'%';
        bb.classList.toggle('win',buy<plus);bp.classList.toggle('win',plus<=buy);
        const v=$('[data-out=verdict]',plusCalc);
        v.textContent=buy<plus?`Buy them one at a time. You'd save ${money(plus-buy)}.`:`Plus saves you ${money(buy-plus)} a year.`;
        bump(v);
    };
    n.addEventListener('input',run);document.addEventListener('nb:cycle',run);run();
}
$$('[data-calc-team]').forEach(box=>{
    const seats=$('[data-in=seats]',box),mo=+box.dataset.month,yr=+box.dataset.year,pub=box.hasAttribute('data-min');
    const cyc=()=>{const r=$('[data-in=cycle]:checked',box)||$('select[data-in=cycle]',box);return r?r.value:cycle;};
    const run=()=>{
        const s=Math.max(1,parseInt(seats.value,10)||0),c=cyc(),total=s*(c==='year'?yr*12:mo);
        const out=$('[data-out=seats]',box);out&&(out.textContent=s);
        const t=$('[data-out=total]',box);t.textContent=money(total);bump(t);
        $('[data-out=per]',box).textContent=(c==='year'?'a year':'a month')+(pub?` for ${s} people`:'');
        const cmp=$('[data-out=compare]',box);
        cmp&&(cmp.textContent=c==='year'?`That's ${money(total/12)} a month, or ${money(yr)} per person.`:`Switch to yearly and pay ${money(s*yr*12)} a year, saving ${money(s*(mo-yr)*12)}.`);
    };
    box.addEventListener('input',run);box.addEventListener('change',run);document.addEventListener('nb:cycle',run);run();
});
const teach=$('[data-calc-teach]');
if(teach){
    const share=+teach.dataset.share,rate=+teach.dataset.rate,get=k=>+$(`[data-in=${k}]`,teach).value;
    const run=()=>{
        const p=get('price'),s=get('sales'),l=get('pass'),direct=p*s*share,mins=l*60*rate;
        $('[data-out=price]',teach).textContent=money(p);$('[data-out=sales]',teach).textContent=s;$('[data-out=pass]',teach).textContent=l;
        $('[data-out=direct]',teach).textContent=money(direct);$('[data-out=minutes]',teach).textContent=money(mins);
        const t=$('[data-out=total]',teach);t.textContent=money(direct+mins);bump(t);
    };
    teach.addEventListener('input',run);run();
}

/* ---------- Catalogue: instant filters with a FLIP shuffle ---------- */
const form=$('[data-filters]');
if(form){
    const grid=$('[data-grid]'),cards=$$('[data-card]',grid),sortSel=$('[data-sort]'),empty=$('[data-empty]'),active=$('[data-active]');
    const shown=$('[data-count-shown]'),word=$('[data-count-word]'),toggle=$('[data-f-toggle]'),panel=$('#f-panel');
    const lengths={short:[0,29],medium:[30,60],long:[61,1e6]};
    const val=n=>{const el=form.querySelector(`[name=${n}]:checked`)||form.querySelector(`[name=${n}]:not([type=radio]):not([type=checkbox])`);return el?el.value:'';};
    const labelOf=n=>{const el=form.querySelector(`[name=${n}]:checked`);return el?el.nextElementSibling.textContent.trim():'';};
    const apply=(animate=true)=>{
        const q=(form.q.value||'').toLowerCase().trim().split(/\s+/).filter(Boolean);
        const topic=val('topic'),len=val('length'),level=val('level'),price=val('price'),rated=form.rated&&form.rated.checked,sort=sortSel?sortSel.value:'popular';
        const first=new Map(cards.map(c=>[c,c.getBoundingClientRect()]));
        let n=0;
        cards.forEach(c=>{
            const d=c.dataset,m=+d.min;
            const ok=(!topic||d.topic===topic)&&(!level||d.level===level)&&(!len||(m>=lengths[len][0]&&m<=lengths[len][1]))&&(!price||(price==='free')===(d.free==='1'))&&(!rated||+d.rating>=4)&&q.every(w=>d.text.includes(w));
            c.hidden=!ok;if(ok)n++;
        });
        const key={popular:c=>-c.dataset.pop,rating:c=>-c.dataset.rating,new:c=>-c.dataset.date,short:c=>+c.dataset.min}[sort]||(c=>-c.dataset.pop);
        cards.slice().sort((a,b)=>key(a)-key(b)).forEach(c=>grid.appendChild(c));
        shown.textContent=n;word.textContent=n===1?'course':'courses';
        empty.hidden=n>0;
        // Chips for what's switched on, each one a quick way to undo it.
        active.innerHTML='';
        [['topic',topic],['length',len],['level',level],['price',price]].forEach(([k,v])=>{if(v)chip(labelOf(k),()=>{form.querySelector(`[name=${k}][value=""]`).checked=true;apply();});});
        if(rated)chip('Rated 4 and up',()=>{form.rated.checked=false;apply();});
        if(q.length)chip('“'+form.q.value.trim()+'”',()=>{form.q.value='';apply();});
        // The URL keeps the filters, so a filtered list can be shared or bookmarked.
        const p=new URLSearchParams();
        if(form.q.value.trim())p.set('q',form.q.value.trim());
        [['topic',topic],['length',len],['level',level],['price',price]].forEach(([k,v])=>v&&p.set(k,v));
        if(rated)p.set('rated','4');if(sort!=='popular')p.set('sort',sort);
        history.replaceState(null,'',location.pathname+(p.toString()?'?'+p:''));
        if(!animate||calm)return;
        cards.forEach(c=>{
            if(c.hidden)return;const a=first.get(c),b=c.getBoundingClientRect();
            if(!a||!a.width){c.animate([{opacity:0,transform:'scale(.9)'},{opacity:1,transform:'none'}],{duration:380,easing:'cubic-bezier(.2,.7,.2,1)'});return;}
            const dx=a.left-b.left,dy=a.top-b.top;if(dx||dy)c.animate([{transform:`translate(${dx}px,${dy}px)`},{transform:'none'}],{duration:480,easing:'cubic-bezier(.2,.7,.2,1)'});
        });
    };
    const chip=(text,undo)=>{const b=document.createElement('button');b.type='button';b.innerHTML=text.replace(/[<>&]/g,'')+' <span aria-hidden="true">×</span>';b.setAttribute('aria-label','Remove filter: '+text);b.addEventListener('click',undo);active.appendChild(b);};
    let t=0;
    form.addEventListener('change',()=>apply());
    form.q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(()=>apply(),180);});
    form.addEventListener('submit',e=>{e.preventDefault();apply();});
    sortSel&&sortSel.addEventListener('change',()=>apply());
    $('[data-clear]')?.addEventListener('click',e=>{e.preventDefault();form.reset();$$('input[value=""]',form).forEach(i=>i.checked=true);form.q.value='';if(form.rated)form.rated.checked=false;apply();});
    toggle&&toggle.addEventListener('click',()=>{const o=!panel.classList.contains('open');panel.classList.toggle('open',o);toggle.setAttribute('aria-expanded',o);});
    apply(false);
}

/* ---------- Course page: preview dialogs, more reviews, sticky buy bar ---------- */
$$('[data-preview]').forEach(b=>b.addEventListener('click',()=>{const d=document.getElementById(b.dataset.preview);d&&d.showModal&&d.showModal();}));
$$('dialog.preview').forEach(d=>{
    d.addEventListener('click',e=>{if(e.target===d||e.target.closest('[data-close]'))d.close();});
    d.addEventListener('close',()=>{const v=$('.video iframe',d);if(v)v.remove(),$('[data-video-play]',d)&&($('[data-video-play]',d).hidden=false);});
});
$('[data-more-reviews]')?.addEventListener('click',e=>{const r=$('.revs');r&&r.classList.add('all');e.currentTarget.remove();});
const buy=$('.buy'),bar=$('.mobile-buy');
if(buy&&bar&&'IntersectionObserver' in window){
    const io=new IntersectionObserver(es=>bar.classList.toggle('show',!es[0].isIntersecting&&es[0].boundingClientRect.top<0));io.observe(buy);
    $('[data-scroll-buy]',bar)?.addEventListener('click',e=>{e.preventDefault();buy.scrollIntoView({behavior:calm?'auto':'smooth',block:'center'});});
}

/* ---------- Slides and video (course previews and the lesson viewer) ---------- */
const slides=root=>{
    const cards=$$('[data-slide]',root),dots=$$('.slide-dots i',root),prev=$('[data-prev]',root),next=$('[data-next]',root),n=$('[data-slide-n]',root);
    let i=0;
    const go=k=>{
        if(k<0||k>=cards.length||k===i)return;
        cards[i].classList.remove('on');cards[i].classList.toggle('out',k>i);
        const old=cards[i];setTimeout(()=>old.classList.remove('out'),600);
        i=k;cards[i].classList.add('on');
        dots.forEach((d,j)=>d.classList.toggle('on',j===i));
        n&&(n.textContent=i+1);prev.disabled=i===0;next.disabled=i===cards.length-1;
        root.dispatchEvent(new CustomEvent('nb:slide',{detail:{i,last:i===cards.length-1},bubbles:true}));
    };
    prev.addEventListener('click',()=>go(i-1));next.addEventListener('click',()=>go(i+1));
    next.disabled=cards.length<2;
    root.tabIndex=-1;
    root.addEventListener('keydown',e=>{if(e.key==='ArrowRight')go(i+1);if(e.key==='ArrowLeft')go(i-1);});
    let x0=null;
    root.addEventListener('touchstart',e=>{x0=e.touches[0].clientX;},{passive:true});
    root.addEventListener('touchend',e=>{if(x0===null)return;const dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>40)go(i+(dx<0?1:-1));x0=null;});
};
$$('[data-slides]').forEach(slides);
// A plain arrow key moves the slides of the lesson on screen, unless the reader is typing.
addEventListener('keydown',e=>{
    if(!['ArrowRight','ArrowLeft'].includes(e.key)||e.target.closest('input,textarea,select,[contenteditable]'))return;
    const open=$('dialog[open] [data-slides]')||(!$('dialog[open]')&&$('.lesson [data-slides]'));
    if(open&&!open.contains(e.target))$(e.key==='ArrowRight'?'[data-next]':'[data-prev]',open).click();
});
$$('[data-video-play]').forEach(b=>b.addEventListener('click',()=>{
    const box=b.closest('[data-video]'),src=box.dataset.video;if(!src)return;
    const f=document.createElement('iframe');
    f.src=src+(src.includes('?')?'&':'?')+'autoplay=1';f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';f.allowFullscreen=true;f.title='Lesson video';f.loading='lazy';
    b.hidden=true;box.appendChild(f);
}));

/* ---------- Reviews page filter ---------- */
const rf=$('[data-rev-filter]');
if(rf){
    rf.addEventListener('click',e=>{
        const a=e.target.closest('a[data-topic]');if(!a)return;e.preventDefault();
        const t=a.dataset.topic;
        $$('a',rf).forEach(x=>x.toggleAttribute('aria-current',x===a));
        $$('[data-rev-topic]').forEach(r=>{r.hidden=!!t&&r.dataset.revTopic!==t;if(!r.hidden&&!calm)r.animate([{opacity:0,transform:'translateY(10px)'},{opacity:1,transform:'none'}],{duration:350});});
        history.replaceState(null,'',a.href);
    });
}

/* ---------- Copy links ---------- */
$$('[data-copy]').forEach(b=>b.addEventListener('click',async()=>{
    const label=b.innerHTML;
    try{await navigator.clipboard.writeText(b.dataset.copy);b.lastChild.textContent='Copied';}
    catch(_){prompt('Copy this link',b.dataset.copy);return;}
    setTimeout(()=>{b.innerHTML=label;},1800);
}));

/* ---------- Sign-up role picker ---------- */
const roles=$$('[data-role]');
if(roles.length){
    const show=()=>{const r=(roles.find(x=>x.checked)||roles[0]).value;$$('[data-role-show]').forEach(f=>{f.hidden=!f.dataset.roleShow.split(' ').includes(r);});
        const h=$('.auth-main .h-page');h&&(h.textContent={learn:'Join Nibloom free',teach:'Start teaching on Nibloom',team:'Start a team on Nibloom'}[r]);};
    roles.forEach(r=>r.addEventListener('change',show));show();
}
})();
