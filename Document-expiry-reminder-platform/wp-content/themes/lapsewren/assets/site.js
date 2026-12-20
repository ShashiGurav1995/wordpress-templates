/* Lapsewren marketing site: reveals, hero sequence, demos and free tools. No dependencies. */
(function(){
'use strict';
var d=document,root=d.documentElement;
var $=function(s,c){return (c||d).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s))};
var still=window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
var later=function(fn,ms){return setTimeout(fn,still?0:ms)};
var pad=function(n){return (n<10?'0':'')+n};
var esc=function(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})};
var download=function(name,text,type){
    var a=d.createElement('a');
    a.href=URL.createObjectURL(new Blob([text],{type:type||'text/csv'}));
    a.download=name;d.body.appendChild(a);a.click();
    setTimeout(function(){URL.revokeObjectURL(a.href);a.remove()},500);
};
var csvCell=function(v){v=String(v==null?'':v);if(/^[=+\-@\t\r]/.test(v))v="'"+v;return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v};
var fmt=function(dt,o){return dt.toLocaleDateString(undefined,o||{month:'short',day:'numeric',year:'numeric'})};
var parseYmd=function(s){var m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(s||'');return m?new Date(+m[1],m[2]-1,+m[3]):null};
var today=function(){var t=new Date();t.setHours(0,0,0,0);return t};
var addDays=function(dt,n){var x=new Date(dt);x.setDate(x.getDate()+n);return x};
var daysBetween=function(a,b){return Math.round((b-a)/864e5)};
var ymd=function(dt){return dt.getFullYear()+'-'+pad(dt.getMonth()+1)+'-'+pad(dt.getDate())};
window.LW={$:$,$$:$$,still:still,esc:esc,download:download,csvCell:csvCell};

/* Words in the hero heading slide up once fonts are ready. */
var ready=function(){root.classList.add('ready')};
if(d.fonts && d.fonts.ready){d.fonts.ready.then(function(){requestAnimationFrame(ready)});setTimeout(ready,900)}else ready();

/* Reveal on scroll: anything with data-reveal, plus rings, bars and the spreadsheet morph. */
var watched='[data-reveal],.morph,.ring,.life,.bars';
if('IntersectionObserver' in window && !still){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{rootMargin:'0px 0px -8% 0px',threshold:.12});
    $$(watched).forEach(function(el){io.observe(el)});
}else $$(watched).forEach(function(el){el.classList.add('in')});
$$('[data-reveal-group]').forEach(function(g){$$('[data-reveal]',g).forEach(function(el,i){if(!el.style.getPropertyValue('--i'))el.style.setProperty('--i',i%4)})});

/* Count-ups: numbers that roll to their value when seen. */
var countUp=function(el,to,suffix){
    if(still){el.textContent=to+(suffix||'');return}
    var t0=null,from=0,dur=900;
    var step=function(t){t0=t0||t;var p=Math.min(1,(t-t0)/dur);p=1-Math.pow(1-p,3);el.textContent=Math.round(from+(to-from)*p)+(suffix||'');if(p<1)requestAnimationFrame(step)};
    requestAnimationFrame(step);
};
window.LW.countUp=countUp;

/* Header shadow and mobile menu. */
var head=$('[data-head]');
if(head){var onScroll=function(){head.classList.toggle('scrolled',scrollY>8)};addEventListener('scroll',onScroll,{passive:true});onScroll()}
var menu=$('[data-menu]');
if(menu){
    var nav=$('#nav');
    menu.addEventListener('click',function(){var open=menu.getAttribute('aria-expanded')!=='true';menu.setAttribute('aria-expanded',open);nav.classList.toggle('open',open)});
    d.addEventListener('keydown',function(e){if(e.key==='Escape' && nav.classList.contains('open')){menu.click();menu.focus()}});
}

/* Hero: a due DOT card gets a reminder, the driver uploads, the row turns green. */
var hero=$('[data-hero]');
if(hero){
    var row=$('.r-main',hero),pill=row && $('.pill',row),daysEl=row && $('[data-days]',row),score=$('[data-score]',hero),ring=$('.ring',hero);
    var start=pill?pill.innerHTML:'',startCls=pill?pill.className:'',timers=[];
    var reset=function(){
        timers.forEach(clearTimeout);timers=[];
        hero.className='hero-stage';
        if(pill){pill.className=startCls;pill.innerHTML=start}
        if(score)score.textContent='94%';
        if(ring){ring.style.setProperty('--p',94);$('b',ring).innerHTML='94<small>%</small>'}
    };
    var at=function(ms,fn){timers.push(setTimeout(fn,still?0:ms))};
    var play=function(){
        reset();
        requestAnimationFrame(function(){hero.classList.add('play')});
        at(1300,function(){hero.classList.add('s1')});
        at(1500,function(){
            if(!daysEl || still)return;
            var n=+daysEl.textContent,goal=12,tick=function(){if(n>goal){n--;var e=$('[data-days]',pill);if(e)e.textContent=n;timers.push(setTimeout(tick,110))}};tick();
        });
        at(2000,function(){hero.classList.add('s2')});
        at(3300,function(){hero.classList.add('s3')});
        at(4800,function(){
            hero.classList.add('s4');
            if(pill){pill.className='pill st-valid';pill.innerHTML='Renewed, 1,096 days left'}
            if(score)countUp(score,97,'%');
            if(ring){ring.style.setProperty('--p',97);$('b',ring).innerHTML='97<small>%</small>'}
        });
        at(5600,function(){hero.classList.add('done')});
    };
    if(still){hero.classList.add('play','s1','s2','s3','s4','done');if(pill){pill.className='pill st-valid';pill.innerHTML='Renewed, 1,096 days left'}}
    else if('IntersectionObserver' in window){
        var ho=new IntersectionObserver(function(es){if(es[0].isIntersecting){ho.disconnect();setTimeout(play,500)}},{threshold:.3});ho.observe(hero);
    }else play();
    var rp=$('[data-replay]',hero);if(rp)rp.addEventListener('click',play);
}

/* How it works: the sticky device shows the screen for the step in view. */
var how=$('[data-how]');
if(how){
    var steps=$$('[data-step]',how),screens=$$('.screen',how);
    var show=function(i){steps.forEach(function(s,j){s.classList.toggle('on',j===i)});screens.forEach(function(s,j){s.classList.toggle('on',j===i)})};
    show(0);
    if('IntersectionObserver' in window){
        var so=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)show(+e.target.getAttribute('data-step'))})},{rootMargin:'-45% 0px -45% 0px'});
        steps.forEach(function(s){so.observe(s)});
    }
}

/* Rule builder: the sentence writes the email and moves the pin. */
var b=$('[data-builder]');
if(b){
    var pick=function(k){return $('[data-b="'+k+'"]',b)};
    var out=function(k){return $('[data-b-'+k+']',b)};
    var render=function(){
        var sel=pick('scope'),opt=sel.options[sel.selectedIndex],days=+pick('days').value,who=pick('who').value;
        var holder=opt.getAttribute('data-hold'),doc=opt.getAttribute('data-doc'),first=holder.split(' ')[0];
        var owner='Maya Okafor';
        var to=who==='holder'?holder+' (holder)':who==='owner'?owner+' (owner)':owner+' and '+holder;
        var hi=who==='owner'?'Maya':who==='both'?'Maya and '+first:first;
        var when=new Date();when.setDate(when.getDate()+120-days);
        out('to').textContent=to;
        out('subj').textContent=(who==='owner'?doc:'Your '+doc.charAt(0).toLowerCase()+doc.slice(1))+' expires in '+days+' days';
        out('body').textContent='Hi '+hi+', this is a reminder that '+(who==='owner'?doc.charAt(0).toLowerCase()+doc.slice(1):'your '+doc.charAt(0).toLowerCase()+doc.slice(1))+' expires in '+days+' days. '+(who==='owner'?'Open it in Lapsewren to start the renewal or send the holder an upload link.':'When you have the renewed copy, upload it with this link. No account needed.');
        var pin=out('pin');pin.style.setProperty('--x',Math.max(4,100-days/120*100)+'%');
        out('date').textContent='Sends '+fmt(when,{month:'short',day:'numeric'});
        var mail=$('.b-mail',b);mail.classList.remove('flash');void mail.offsetWidth;mail.classList.add('flash');
    };
    $$('select',b).forEach(function(s){s.addEventListener('change',render)});
    render();
}

/* Tabs (industries), with arrow-key support. */
$$('[data-tabs]').forEach(function(t){
    var tabs=$$('[role=tab]',t);
    var go=function(tab,focus){
        tabs.forEach(function(x){var on=x===tab;x.setAttribute('aria-selected',on);x.tabIndex=on?0:-1;$('#'+x.getAttribute('aria-controls')).classList.toggle('on',on)});
        if(focus)tab.focus();
    };
    tabs.forEach(function(tab,i){
        tab.addEventListener('click',function(){go(tab)});
        tab.addEventListener('keydown',function(e){
            var n=e.key==='ArrowRight'?i+1:e.key==='ArrowLeft'?i-1:e.key==='Home'?0:e.key==='End'?tabs.length-1:null;
            if(n===null)return;e.preventDefault();go(tabs[(n+tabs.length)%tabs.length],true);
        });
    });
});

/* Monthly or yearly prices. */
$$('.cycle').forEach(function(c){
    var scope=d;
    c.addEventListener('click',function(e){
        var btn=e.target.closest('[data-cycle]');if(!btn)return;
        var cy=btn.getAttribute('data-cycle');
        $$('[data-cycle]',c).forEach(function(x){x.setAttribute('aria-pressed',x===btn)});
        $$('[data-month]',scope).forEach(function(p){
            var v=p.getAttribute(cy==='year'?'data-year':'data-month'),span=$('span',p);
            p.classList.remove('flip');void p.offsetWidth;p.classList.add('flip');
            later(function(){span.textContent=v},150);
        });
        $$('[data-cycle-note]',scope).forEach(function(n){n.textContent=cy==='year'?'billed yearly':'billed monthly'});
        $$('[data-cycle-input]',scope).forEach(function(i){i.value=cy});
        $$('a[href*="signup"]',scope).forEach(function(a){try{var u=new URL(a.href);if(u.searchParams.get('plan')){u.searchParams.set('cycle',cy);a.href=u.toString()}}catch(_){}});
    });
});

/* Plan finder. */
var f=$('[data-finder]');
if(f){
    var plans=window.LW_PLANS||{free:{name:'Free',price:0,docs:25,seats:2},team:{name:'Team',price:29,docs:500,seats:10},business:{name:'Business',price:79,docs:0,seats:50}};
    var cards=$$('[data-plans] [data-plan]');
    var fin=function(){
        var docs=+$('[data-f=docs]',f).value,seats=+$('[data-f=seats]',f).value,holder=$('[data-f=holder]',f).checked,digest=$('[data-f=digest]',f).checked;
        $('[data-f-out=docs]',f).textContent=docs>=800?'800+':docs;
        $('[data-f-out=seats]',f).textContent=seats;
        var k='free';
        if(docs>25||seats>2||holder)k='team';
        if(docs>500||seats>10||digest)k='business';
        var p=plans[k],pl=$('[data-f-plan]',f);
        if(pl.textContent!==p.name){pl.classList.remove('bump');void pl.offsetWidth;pl.classList.add('bump')}
        pl.textContent=p.name;
        $('[data-f-price]',f).textContent=p.price?'$'+p.price+' a month for the workspace':'Free, no card needed';
        var cta=$('[data-f-cta]',f);cta.textContent=k==='free'?'Start free':'Start with '+p.name;
        try{var u=new URL(cta.href);u.searchParams.set('plan',k);cta.href=u.toString()}catch(_){}
        cards.forEach(function(c){c.classList.toggle('pick',c.getAttribute('data-plan')===k)});
    };
    $$('[data-f]',f).forEach(function(i){i.addEventListener('input',fin)});
    fin();
}

/* Reviews filter. */
var rf=$('[data-filter]');
if(rf){
    var items=$$('[data-filter-items] [data-ind]');
    rf.addEventListener('click',function(e){
        var btn=e.target.closest('[data-f]');if(!btn)return;
        var k=btn.getAttribute('data-f');
        $$('[data-f]',rf).forEach(function(x){x.setAttribute('aria-pressed',x===btn)});
        items.forEach(function(it,i){
            var on=!k||it.getAttribute('data-ind')===k;
            it.hidden=!on;
            if(on){it.classList.remove('in');it.style.setProperty('--i',i%3);requestAnimationFrame(function(){it.classList.add('in')})}
        });
        try{var u=new URL(location.href);if(k)u.searchParams.set('industry',k);else u.searchParams.delete('industry');history.replaceState(null,'',u)}catch(_){}
    });
}

/* Demo scheduler: day, then time, then details. */
var sc=$('[data-sched]');
if(sc){
    var days=$$('.cal-day.open',sc),sets=$$('[data-times]',sc),label=$('[data-sched-label]',sc);
    var pickDay=function(btn){
        var day=btn.getAttribute('data-day');
        days.forEach(function(x){x.classList.toggle('sel',x===btn);x.setAttribute('aria-pressed',x===btn)});
        sets.forEach(function(s){var on=s.getAttribute('data-times')===day;s.classList.toggle('on',on);if(!on)$$('input',s).forEach(function(i){i.checked=false})});
        updateLabel();
    };
    var updateLabel=function(){
        var c=$('input[name=slot]:checked',sc);
        if(!c){label.textContent='Book the demo';return}
        var parts=c.value.split('|'),dt=parseYmd(parts[0]);
        label.textContent='Book '+fmt(dt,{weekday:'short',month:'short',day:'numeric'})+', '+c.nextElementSibling.textContent;
    };
    days.forEach(function(x){x.addEventListener('click',function(){pickDay(x)})});
    sc.addEventListener('change',function(e){if(e.target.name==='slot')updateLabel()});
    var checked=$('input[name=slot]:checked',sc);
    var first=checked?$('[data-day="'+checked.value.split('|')[0]+'"]',sc):days[0];
    if(first)pickDay(first);
    if(checked)checked.checked=true,updateLabel();
}
var ics=$('[data-ics]');
if(ics){
    var link=$('[data-ics-link]',ics);
    link.addEventListener('click',function(e){
        e.preventDefault();
        var dt=ics.getAttribute('data-date').replace(/-/g,''),tm=ics.getAttribute('data-time').replace(':','')+'00',tz=ics.getAttribute('data-tz');
        var h=+tm.slice(0,2),m=+tm.slice(2,4)+25,endH=h+Math.floor(m/60),endM=m%60;
        var end=pad(endH)+pad(endM)+'00';
        var stamp=new Date().toISOString().replace(/[-:]/g,'').replace(/\.\d+/,'');
        var tzp=/^[A-Za-z_]+\/[A-Za-z_]+/.test(tz)?';TZID='+tz:'';
        var body=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Lapsewren//Demo//EN','BEGIN:VEVENT','UID:demo-'+dt+tm+'@lapsewren','DTSTAMP:'+stamp,'DTSTART'+tzp+':'+dt+'T'+tm,'DTEND'+tzp+':'+dt+'T'+end,'SUMMARY:Lapsewren product walkthrough','DESCRIPTION:We send the video link by email before the call.','END:VEVENT','END:VCALENDAR'].join('\r\n');
        download('lapsewren-demo.ics',body,'text/calendar');
    });
}

/* Password eye and strength meter. */
$$('[data-eye]').forEach(function(btn){
    btn.addEventListener('click',function(){
        var i=btn.previousElementSibling,show=i.type==='password';
        i.type=show?'text':'password';btn.setAttribute('aria-label',show?'Hide password':'Show password');btn.setAttribute('aria-pressed',show);
    });
});
var pw=$('[data-pass]'),meter=$('[data-meter]');
if(pw && meter){
    pw.addEventListener('input',function(){
        var v=pw.value,s=0;
        if(v.length>=10)s++;if(v.length>=14)s++;if(/[A-Z]/.test(v) && /[a-z]/.test(v))s++;if(/\d/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
        meter.style.width=(v?Math.max(12,s*20):0)+'%';
        meter.style.background=s<2?'var(--st-expired)':s<4?'var(--st-due)':'var(--st-valid)';
    });
}

/* Help launcher: searchable answers. */
var hp=$('[data-helper]');
if(hp){
    var tg=$('[data-helper-toggle]',hp),panel=$('#'+tg.getAttribute('aria-controls')),q=$('[data-helper-search]',hp),list=$$('[data-helper-list] details',hp),none=$('[data-helper-none]',hp);
    var set=function(open){tg.setAttribute('aria-expanded',open);panel.hidden=!open;if(open)setTimeout(function(){q.focus()},50)};
    tg.addEventListener('click',function(){set(panel.hidden)});
    d.addEventListener('keydown',function(e){if(e.key==='Escape' && !panel.hidden){set(false);tg.focus()}});
    d.addEventListener('click',function(e){if(!panel.hidden && !hp.contains(e.target))set(false)});
    q.addEventListener('input',function(){
        var t=q.value.trim().toLowerCase(),n=0;
        list.forEach(function(x){var on=!t||x.textContent.toLowerCase().indexOf(t)>-1;x.hidden=!on;if(on)n++;if(t && on && n===1)x.open=true});
        none.hidden=n>0;
    });
}

/* Copy buttons (formula tool). */
d.addEventListener('click',function(e){
    var c=e.target.closest('.copy-btn');if(!c)return;
    var code=c.parentNode.querySelector('code');if(!code)return;
    var done=function(){var t=c.lastChild.textContent;c.lastChild.textContent='Copied';setTimeout(function(){c.lastChild.textContent=t},1500)};
    if(navigator.clipboard)navigator.clipboard.writeText(code.textContent).then(done,done);else done();
});

/* Guide tool: reminder schedule. */
var ts=$('[data-tool=schedule]');
if(ts){
    var tf=function(k){return $('[data-t='+k+']',ts)};
    var dIn=tf('date');
    if(!dIn.value)dIn.value=ymd(addDays(today(),150));
    var tsr=function(){
        var exp=parseYmd(dIn.value),outEl=$('[data-t-out]',ts),note=$('[data-t-note]',ts);
        if(!exp){outEl.innerHTML='';note.textContent='Pick the expiry date.';return}
        var ds=tf('days').value.split(/[^0-9]+/).filter(Boolean).map(Number).filter(function(n){return n<=730});
        ds=ds.filter(function(n,i){return ds.indexOf(n)===i}).sort(function(a,b){return b-a}).slice(0,6);
        var t0=today(),html='',missed=0;
        ds.concat([0]).filter(function(n,i,a){return a.indexOf(n)===i}).forEach(function(n,i){
            var when=addDays(exp,-n),past=when<t0;if(past)missed++;
            html+='<li style="--i:'+i+'"><span class="pill '+(n===0?'st-expired':n<=7?'st-critical':n<=30?'st-due':'st-valid')+'">'+(n===0?'Expiry day':n+' days before')+'</span><span><b>'+fmt(when,{weekday:'short',month:'short',day:'numeric',year:'numeric'})+'</b>'+(past?' <span class="warn">already passed</span>':'')+'</span><span class="when">'+(past?'':'in '+daysBetween(t0,when)+' days')+'</span></li>';
        });
        outEl.innerHTML=html;
        var left=daysBetween(t0,exp);
        note.textContent=left<0?'This document already expired '+(-left)+' days ago. Renew it before anything else.':missed?missed+' of these dates already passed. Send that reminder today.':'The first reminder goes out '+daysBetween(t0,addDays(exp,-(ds[0]||0)))+' days from today.';
    };
    tf('type').addEventListener('change',function(){tf('days').value=tf('type').value.replace(/,/g,', ');tsr()});
    ['date','days'].forEach(function(k){tf(k).addEventListener('input',tsr)});
    tsr();
}

/* Guide tool: certification matrix. */
var tm=$('[data-tool=matrix]');
if(tm){
    var form=$('[data-m-form]',tm),outM=$('[data-m-out]',tm),key='lw-matrix';
    var t0=today();
    var ex=function(n){return ymd(addDays(t0,n))};
    var rows;
    try{rows=JSON.parse(localStorage.getItem(key)||'null')}catch(_){rows=null}
    if(!Array.isArray(rows))rows=[
        {name:'Dana Ruiz',cert:'CPR and first aid',date:ex(5)},{name:'Dana Ruiz',cert:'Food handler card',date:ex(240)},
        {name:'Carl Jensen',cert:'DOT medical card',date:ex(14)},{name:'Carl Jensen',cert:"Driver's license",date:ex(700)},
        {name:'Theo Lindqvist',cert:'Forklift evaluation',date:ex(-3)},{name:'Theo Lindqvist',cert:'CPR and first aid',date:ex(410)},
        {name:'Priya Natarajan',cert:'CPR and first aid',date:ex(48)},{name:'Priya Natarajan',cert:'Food handler card',date:ex(22)}
    ];
    var save=function(){try{localStorage.setItem(key,JSON.stringify(rows))}catch(_){}};
    var cls=function(n){return n<0?'st-expired':n<=7?'st-critical':n<=30?'st-due':'st-valid'};
    var draw=function(){
        var people=[],certs=[];
        rows.forEach(function(r){if(people.indexOf(r.name)<0)people.push(r.name);if(certs.indexOf(r.cert)<0)certs.push(r.cert)});
        if(!rows.length){outM.innerHTML='<p class="tool-note">Add a person and a certificate to start the matrix.</p>';return}
        var h='<table class="matrix"><thead><tr><th scope="col">Person</th>'+certs.map(function(c){return '<th scope="col">'+esc(c)+'</th>'}).join('')+'<th><span class="sr">Remove</span></th></tr></thead><tbody>';
        people.forEach(function(p){
            h+='<tr><th scope="row">'+esc(p)+'</th>';
            certs.forEach(function(c){
                var r=null;rows.forEach(function(x){if(x.name===p && x.cert===c)r=x});
                if(!r){h+='<td class="none"><span>Not held</span></td>';return}
                var n=daysBetween(t0,parseYmd(r.date));
                h+='<td><span class="pill '+cls(n)+'" title="'+esc(fmt(parseYmd(r.date)))+'">'+(n<0?'Expired':n===0?'Today':n+' days')+'</span></td>';
            });
            h+='<td><button type="button" data-m-del="'+esc(p)+'" aria-label="Remove '+esc(p)+'">&times;</button></td></tr>';
        });
        outM.innerHTML=h+'</tbody></table>';
    };
    form.addEventListener('submit',function(e){
        e.preventDefault();
        var v=function(k){return $('[data-m='+k+']',form).value.trim()};
        if(!v('name')||!v('cert')||!parseYmd(v('date')))return;
        rows=rows.filter(function(r){return !(r.name===v('name') && r.cert===v('cert'))});
        rows.push({name:v('name'),cert:v('cert'),date:v('date')});
        save();draw();form.reset();$('[data-m=name]',form).focus();
    });
    outM.addEventListener('click',function(e){var x=e.target.closest('[data-m-del]');if(!x)return;var p=x.getAttribute('data-m-del');rows=rows.filter(function(r){return r.name!==p});save();draw()});
    $('[data-m-clear]',tm).addEventListener('click',function(){rows=[];save();draw()});
    $('[data-m-csv]',tm).addEventListener('click',function(){
        var lines=['title,holder,type,expires'];
        rows.forEach(function(r){lines.push([r.name+': '+r.cert,r.name,r.cert,r.date].map(csvCell).join(','))});
        download('certification-matrix.csv',lines.join('\r\n')+'\r\n');
    });
    draw();
}

/* Guide tool: spreadsheet formulas. */
var tx=$('[data-tool=formula]');
if(tx){
    var xv=function(k){return $('[data-x='+k+']',tx)};
    var xr=function(){
        var col=(xv('col').value.replace(/[^A-Za-z]/g,'').toUpperCase()||'D').slice(0,2),row=Math.max(2,+xv('row').value||2),w=Math.max(1,Math.min(365,+xv('window').value||30));
        xv('col').value=col;
        var c=col+row,app=xv('app').value;
        var items=[
            ['Days left','=IF('+c+'="","",'+c+'-TODAY())','Put this in a new column and fill it down. Negative numbers have already expired.'],
            ['Status','=IF('+c+'="","",IF('+c+'<TODAY(),"Expired",IF('+c+'-TODAY()<='+w+',"Due soon","Valid")))','Shows Expired, Due soon (within '+w+' days) or Valid.'],
            ['Highlight rule: expired','=AND($'+c+'<>"",$'+c+'<TODAY())',app==='excel'?'Home, Conditional Formatting, New Rule, "Use a formula". Pick a red fill.':'Format, Conditional formatting, "Custom formula is". Pick a red fill.'],
            ['Highlight rule: due soon','=AND($'+c+'>=TODAY(),$'+c+'-TODAY()<='+w+')',app==='excel'?'Add a second rule with an amber fill. Apply both to the whole data range.':'Add another rule with an amber fill, applied to the whole data range.'],
            ['Count due soon','=COUNTIFS('+col+':'+col+',">="&TODAY(),'+col+':'+col+',"<="&TODAY()+'+w+')','One number for the top of the sheet.']
        ];
        $('[data-x-out]',tx).innerHTML=items.map(function(it,i){return '<div class="formula" style="--i:'+i+'"><b>'+esc(it[0])+'</b><code>'+esc(it[1])+'</code><small>'+esc(it[2])+'</small><button class="copy-btn" type="button"><span>Copy</span></button></div>'}).join('');
    };
    $$('[data-x]',tx).forEach(function(i){i.addEventListener('input',xr)});
    $('[data-x-csv]',tx).addEventListener('click',function(){
        var t=today(),r=[['title','holder','type','expires','owner'],['General liability policy','','insurance',ymd(addDays(t,61)),''],['CPR and first aid: Dana Ruiz','Dana Ruiz','cpr',ymd(addDays(t,5)),''],['Vehicle registration: Van 07','','vehicle_reg',ymd(addDays(t,40)),''],['Health permit','','permit',ymd(addDays(t,190)),'']];
        download('lapsewren-starter.csv',r.map(function(x){return x.map(csvCell).join(',')}).join('\r\n')+'\r\n');
    });
    xr();
}

/* Brand mark: hop once more on hover is CSS; give the footer mark a chirp when seen. */
$$('.site-foot .mark,.cta-wren .mark').forEach(function(m){m.classList.add('hop')});
})();
