(()=>{
const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
const calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine=matchMedia('(hover: hover) and (pointer: fine)').matches;

/* Reveal on scroll: .reveal, split headings, charts and anything that animates when seen. */
const seen=new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting)return;
    e.target.classList.add('in');
    $$('[data-count]',e.target).forEach(count);
    if(e.target.matches('[data-count]'))count(e.target);
    seen.unobserve(e.target);
}),{threshold:.15,rootMargin:'0px 0px -6% 0px'});
$$('.reveal,.split,.chart,.saw,.window,.feature-ui,.stat,.kpi-card,[data-count]').forEach(el=>seen.observe(el));

/* Count-up numbers: data-count, optional data-prefix, data-suffix, data-decimals (value is ×10^decimals). */
function count(el){
    if(el.dataset.done)return;
    el.dataset.done=1;
    const dec=+(el.dataset.decimals||0), target=+el.dataset.count/Math.pow(10,dec);
    const fmt=v=>(el.dataset.prefix||'')+v.toLocaleString(undefined,{minimumFractionDigits:dec,maximumFractionDigits:dec})+(el.dataset.suffix||'');
    if(calm){el.textContent=fmt(target);return;}
    const t0=performance.now(), dur=1400+Math.min(800,target/10);
    const tick=t=>{const k=Math.min(1,(t-t0)/dur), e=1-Math.pow(2,-10*k);el.textContent=fmt(dec?+(target*e).toFixed(dec):Math.round(target*e));if(k<1)requestAnimationFrame(tick);};
    requestAnimationFrame(tick);
}

/* Header shadow and reading progress. */
const header=$('.header'), bar=$('.progress');
const onScroll=()=>{
    const y=scrollY;
    header?.classList.toggle('scrolled',y>8);
    if(bar){const h=document.documentElement.scrollHeight-innerHeight;bar.style.setProperty('--p',h>0?(y/h).toFixed(4):0);}
};
addEventListener('scroll',onScroll,{passive:true});onScroll();

/* Mobile menu. */
const toggle=$('#toggle'), nav=$('#nav');
toggle?.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',open);});

/* Workspace sidebar on small screens. */
const sideBtn=$('.side-toggle'), side=$('#side'), scrim=$('.scrim');
const setSide=open=>{side?.classList.toggle('open',open);if(scrim)scrim.hidden=!open;sideBtn?.setAttribute('aria-expanded',open);};
sideBtn?.addEventListener('click',()=>setSide(!side.classList.contains('open')));
scrim?.addEventListener('click',()=>setSide(false));
addEventListener('keydown',e=>{if(e.key==='Escape')setSide(false);});

if(!calm && fine){
    /* Hero parallax: floating products drift against the pointer. */
    const stage=$('[data-parallax]');
    if(stage){
        const floats=$$('[data-depth]',stage);
        addEventListener('pointermove',e=>{
            const x=e.clientX/innerWidth-.5, y=e.clientY/innerHeight-.5;
            floats.forEach(f=>{const d=+f.dataset.depth;f.style.setProperty('--px',(x*d).toFixed(1)+'px');f.style.setProperty('--py',(y*d).toFixed(1)+'px');});
        },{passive:true});
    }
    /* 3D tilt and spotlight. */
    $$('.tilt').forEach(el=>{
        el.addEventListener('pointermove',e=>{
            const r=el.getBoundingClientRect(), x=(e.clientX-r.left)/r.width, y=(e.clientY-r.top)/r.height;
            const max=el.classList.contains('window')?5:7;
            el.style.setProperty('--ry',((x-.5)*max).toFixed(2)+'deg');
            el.style.setProperty('--rx',((.5-y)*max).toFixed(2)+'deg');
            el.style.setProperty('--mx',(x*100).toFixed(1)+'%');el.style.setProperty('--my',(y*100).toFixed(1)+'%');
        });
        el.addEventListener('pointerleave',()=>{el.style.setProperty('--rx','0deg');el.style.setProperty('--ry','0deg');});
    });
    /* Magnetic buttons. */
    $$('.magnetic').forEach(b=>{
        b.addEventListener('pointermove',e=>{const r=b.getBoundingClientRect();b.style.transform=`translate(${(e.clientX-r.left-r.width/2)*.18}px,${(e.clientY-r.top-r.height/2)*.28}px)`;});
        b.addEventListener('pointerleave',()=>{b.style.transform='';});
    });
}

/* How it works: the step in the middle of the screen drives the sticky visual. */
const steps=$$('.step'), panes=$$('.pane');
if(steps.length){
    const show=i=>{steps.forEach((s,j)=>s.classList.toggle('active',j===i));panes.forEach((p,j)=>p.classList.toggle('active',j===i));$$('.chart',panes[i]).forEach(c=>c.classList.add('in'));};
    show(0);
    const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)show(+e.target.dataset.step);}),{rootMargin:'-45% 0px -45% 0px'});
    steps.forEach(s=>io.observe(s));
}

/* Tabs with a sliding ink and arrow-key support. */
$$('[data-tabs]').forEach(box=>{
    const tabs=$$('[role=tab]',box), ink=$('.tab-ink',box);
    const place=t=>{if(!ink)return;ink.style.setProperty('--x',t.offsetLeft+'px');ink.style.setProperty('--w',t.offsetWidth+'px');};
    const select=t=>{
        tabs.forEach(x=>{const on=x===t;x.setAttribute('aria-selected',on);x.tabIndex=on?0:-1;$('#'+x.getAttribute('aria-controls')).hidden=!on;});
        place(t);
    };
    tabs.forEach((t,i)=>{
        t.addEventListener('click',()=>select(t));
        t.addEventListener('keydown',e=>{
            const k={ArrowRight:1,ArrowLeft:-1}[e.key];
            if(k){e.preventDefault();const n=tabs[(i+k+tabs.length)%tabs.length];select(n);n.focus();}
        });
    });
    const cur=tabs.find(t=>t.getAttribute('aria-selected')==='true')||tabs[0];
    requestAnimationFrame(()=>place(cur));
    addEventListener('resize',()=>place(tabs.find(t=>t.getAttribute('aria-selected')==='true')));
});

/* Monthly / yearly switch: flips prices and the cycle sent with plan forms. */
$$('[data-cycle]').forEach(box=>{
    const sw=$('button',box);
    sw.addEventListener('click',()=>{
        const year=sw.getAttribute('aria-checked')!=='true';
        sw.setAttribute('aria-checked',year);
        $$('[data-month]').forEach(el=>{
            el.classList.remove('flip');void el.offsetWidth;el.classList.add('flip');
            setTimeout(()=>{el.textContent=year?el.dataset.year:el.dataset.month;},calm?0:220);
        });
        $$('[data-cycle-input]').forEach(i=>i.value=year?'year':'month');
    });
});

/* Review rail: drag to scroll with a mouse. */
$$('[data-rail]').forEach(r=>{
    let down=false,x0=0,s0=0;
    r.addEventListener('pointerdown',e=>{if(e.pointerType!=='mouse')return;down=true;x0=e.clientX;s0=r.scrollLeft;r.classList.add('dragging');});
    addEventListener('pointerup',()=>{down=false;r.classList.remove('dragging');});
    r.addEventListener('pointermove',e=>{if(down)r.scrollLeft=s0-(e.clientX-x0);});
});

/* Setup-call days. */
const days=$$('.day');
days.forEach(d=>d.addEventListener('click',()=>{
    days.forEach(x=>{const on=x===d;x.setAttribute('aria-selected',on);$('#'+CSS.escape(x.getAttribute('aria-controls'))).hidden=!on;});
}));
const checked=$('.times input:checked');
if(checked){const fs=checked.closest('.times');days.find(d=>d.getAttribute('aria-controls')===fs.id)?.click();}

/* Small form helpers. */
$$('[data-reveal-pw]').forEach(b=>b.addEventListener('click',()=>{
    const i=b.previousElementSibling, show=i.type==='password';
    i.type=show?'text':'password';b.setAttribute('aria-label',show?'Hide password':'Show password');
}));
$$('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault();}));
$$('[data-autosubmit]').forEach(s=>s.addEventListener('change',()=>s.form.submit()));
$$('[data-all]').forEach(a=>a.addEventListener('change',()=>$$('input[name="pick[]"]',a.closest('form')).forEach(c=>c.checked=a.checked)));
$$('[data-copy]').forEach(b=>b.addEventListener('click',async()=>{
    try{await navigator.clipboard.writeText(b.dataset.copy);b.setAttribute('aria-label','Link copied');b.classList.add('copied');setTimeout(()=>b.setAttribute('aria-label','Copy invitation link'),2000);}catch(e){prompt('Copy this invitation link',b.dataset.copy);}
}));
$$('form').forEach(f=>f.addEventListener('submit',()=>{
    const btn=f.querySelector('button:not([type=button])');
    if(btn && !f.dataset.confirm)setTimeout(()=>btn.setAttribute('aria-busy','true'),0);
}));

/* Reorder point calculator. */
const calc=$('[data-calc]');
if(calc){
    const form=$('form',calc), out=k=>$(`[data-out="${k}"]`,calc);
    const line=$('.calc-line',calc), area=$('.calc-area',calc), rop=$('.rop-line',calc), ss=$('.ss-line',calc);
    const W=[40,626], H=[20,230];
    const run=()=>{
        const v=n=>Math.max(0,parseFloat(form.elements[n].value)||0);
        const weekly=v('weekly'), sigma=v('sigma'), lead=Math.max(1,v('lead')), cycle=Math.max(1,v('cycle')), onhand=v('onhand'), pack=Math.max(1,v('pack'));
        const z=parseFloat(form.querySelector('[name=z]:checked').value);
        const L=lead/7, R=cycle/7, daily=weekly/7;
        const safety=Math.ceil(z*sigma*Math.sqrt(L)), point=Math.ceil(weekly*L+safety);
        const need=weekly*(L+R)+safety-onhand, qty=onhand<=point&&need>0?Math.ceil(need/pack)*pack:0;
        const orderQty=Math.max(pack,Math.ceil((weekly*(L+R)+safety-point+weekly*L)/pack)*pack);
        out('rop').textContent=point.toLocaleString();
        out('safety').textContent=safety.toLocaleString();
        out('order').textContent=qty?qty.toLocaleString():'Not yet';
        out('ordertext').textContent=qty?'units, rounded to case pack':'stock is above the reorder point';
        out('cover').textContent=daily>0?Math.floor(onhand/daily).toLocaleString():'∞';
        out('explain').textContent=weekly>0
            ?`Over ${lead} days you will sell about ${Math.round(weekly*L)} units. Keeping ${safety} as safety stock means reordering when stock falls to ${point}. `+(qty?`You are at ${onhand}, so order ${qty} now.`:`At ${onhand} on hand you will reach it in about ${Math.max(0,Math.floor((onhand-point)/daily))} days.`)
            :'Enter weekly sales to see your numbers.';
        // Simulate 70 days: sell the average daily, order at the reorder point, receive after the lead time.
        let stock=onhand, pipe=[], pts=[], max=Math.max(onhand,point+orderQty,10);
        for(let d=0;d<=70;d++){
            pipe=pipe.filter(o=>{if(o.at===d){stock+=o.q;return false;}return true;});
            const pos=stock+pipe.reduce((s,o)=>s+o.q,0);
            if(pos<=point && daily>0)pipe.push({at:d+lead,q:qty&&d===0?qty:orderQty});
            pts.push(stock);max=Math.max(max,stock);
            stock=Math.max(0,stock-daily);
        }
        const X=i=>W[0]+(W[1]-W[0])*i/70, Y=s=>H[1]-(H[1]-H[0])*s/(max*1.1);
        const d=pts.map((s,i)=>(i?'L':'M')+X(i).toFixed(1)+' '+Y(s).toFixed(1)).join(' ');
        line.setAttribute('d',d);
        area.setAttribute('d',d+` L${W[1]} ${H[1]} L${W[0]} ${H[1]} Z`);
        [[rop,point],[ss,safety]].forEach(([l,val])=>{const y=Y(val).toFixed(1);l.setAttribute('y1',y);l.setAttribute('y2',y);});
    };
    form.addEventListener('input',run);run();
}
})();
