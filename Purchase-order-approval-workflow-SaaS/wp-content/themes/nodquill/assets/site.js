/* Nodquill marketing site: header, hero sequence, how it works, route tryer, plans, demo scheduler and the guide tools. */
(function(){
'use strict';
var $=function(s,r){return (r||document).querySelector(s);};
var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s));};
var still=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var money=function(n){return '$'+Number(n||0).toLocaleString('en-US',{minimumFractionDigits:Number(n)%1?2:0,maximumFractionDigits:2});};
var money2=function(n){return '$'+Number(n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});};
var esc=function(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});};
var num=function(v){var n=parseFloat(String(v).replace(/[^0-9.\-]/g,''));return isFinite(n)?n:0;};
var X='<svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
window.NQ={$:$,$$:$$,money:money,money2:money2,esc:esc,num:num,X:X,still:still};

/* Header */
var head=$('[data-head]');
if(head){
    var onScroll=function(){head.classList.toggle('scrolled',window.scrollY>8);};
    onScroll();window.addEventListener('scroll',onScroll,{passive:true});
    var menu=$('[data-menu]'),nav=$('#nav');
    if(menu&&nav){
        menu.addEventListener('click',function(){
            var open=nav.classList.toggle('open');
            menu.setAttribute('aria-expanded',open?'true':'false');
        });
        document.addEventListener('keydown',function(e){if(e.key==='Escape'&&nav.classList.contains('open')){nav.classList.remove('open');menu.setAttribute('aria-expanded','false');menu.focus();}});
    }
}

/* Generic: print, copy, confirm */
document.addEventListener('click',function(e){
    var p=e.target.closest('[data-print]');
    if(p){e.preventDefault();window.print();return;}
    var c=e.target.closest('[data-copy]');
    if(c){
        var src=c.parentNode.querySelector('[data-copy-src]');
        if(!src)return;
        var done=function(){var t=c.lastChild.textContent;c.lastChild.textContent='Copied';setTimeout(function(){c.lastChild.textContent=t;},1600);};
        if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(src.value).then(done,function(){src.select();});}
        else{src.select();try{document.execCommand('copy');done();}catch(err){}}
    }
});
document.addEventListener('submit',function(e){
    var f=e.target.closest('[data-confirm]');
    if(f&&!window.confirm(f.getAttribute('data-confirm')))e.preventDefault();
},true);

/* Hero: a purchase order moves from draft to sent */
var pad=$('[data-hero]');
if(pad){
    var chip=$('[data-chip]',pad),totalEl=$('[data-total]',pad),timers=[],raf=0;
    var total=num(totalEl.getAttribute('data-total'));
    var lines=$$('.ln',pad).length;
    var setChip=function(cls,text){chip.className='chip '+cls;chip.textContent=text;};
    var finalState=function(){
        for(var i=1;i<=8;i++)pad.classList.add('s'+i);
        pad.classList.add('done');setChip('st-issued','Sent');totalEl.textContent=money2(total);
    };
    var count=function(){
        var t0=performance.now(),dur=900;
        var step=function(t){var k=Math.min(1,(t-t0)/dur);k=1-Math.pow(1-k,3);totalEl.textContent=money2(total*k);if(k<1)raf=requestAnimationFrame(step);};
        raf=requestAnimationFrame(step);
    };
    var play=function(){
        timers.forEach(clearTimeout);timers=[];cancelAnimationFrame(raf);
        pad.className='pad';setChip('st-draft','Draft');totalEl.textContent=money2(0);
        void pad.offsetWidth;
        var at=function(ms,fn){timers.push(setTimeout(fn,ms));};
        var t=250;
        at(t,function(){pad.classList.add('s1');});
        t+=lines*280+450;
        at(t,function(){pad.classList.add('s2');count();});
        t+=1100;
        at(t,function(){pad.classList.add('s3');setChip('st-pending','Waiting for approval');});
        t+=900;
        at(t,function(){pad.classList.add('s4');});
        t+=1400;
        at(t,function(){pad.classList.add('s5');});
        t+=1300;
        at(t,function(){pad.classList.add('s6');});
        t+=700;
        at(t,function(){pad.classList.add('s7');setChip('st-approved','Approved');});
        t+=1300;
        at(t,function(){pad.classList.add('s8');setChip('st-issued','Sent');});
        t+=900;
        at(t,function(){pad.classList.add('done');});
    };
    if(still)finalState();else play();
    var rp=$('[data-replay]',pad);
    if(rp)rp.addEventListener('click',function(){if(still)return;play();});
}

/* How it works: the step nearest the middle of the screen drives the stage */
var how=$('[data-how]');
if(how){
    var steps=$$('[data-step]',how),screens=$$('.screen',how);
    var show=function(i){
        steps.forEach(function(s,k){s.classList.toggle('on',k===i);});
        screens.forEach(function(s,k){s.classList.toggle('on',k===i);});
    };
    show(0);
    if('IntersectionObserver' in window){
        var io=new IntersectionObserver(function(es){
            es.forEach(function(e){if(e.isIntersecting)show(+e.target.getAttribute('data-step'));});
        },{rootMargin:'-45% 0px -45% 0px'});
        steps.forEach(function(s){io.observe(s);});
    }
}

/* Budgets: bars fill once, when they come into view */
var board=$('.budget-board');
if(board){
    if(still||!('IntersectionObserver' in window))board.classList.add('in');
    else{
        var bo=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){board.classList.add('in');bo.disconnect();}});},{threshold:.4});
        bo.observe(board);
    }
}

/* Route tryer on the homepage, with the sample brewery's rules */
var routeList=function(ol,steps,emptyText){
    ol.innerHTML='';
    if(!steps.length){
        ol.innerHTML='<li class="auto" style="--i:0"><span class="n">&#10003;</span><b>'+esc(emptyText)+'</b></li>';
        return;
    }
    steps.forEach(function(s,i){
        ol.insertAdjacentHTML('beforeend','<li style="--i:'+i+'"><span class="n">'+(i+1)+'</span><b>'+esc(s.name)+'</b><small>'+esc(s.who)+'</small></li>');
    });
};
NQ.routeList=routeList;
var tryer=$('[data-tryer]');
if(tryer){
    var heads={Brewing:'Priya Natarajan',Taproom:'Rosa Delgado',Marketing:'Rosa Delgado',Facilities:'Marcus Bell'};
    var rules=[{name:'Department head',min:500,who:'head'},{name:'Finance review',min:2500,who:'Marcus Bell'},{name:'Owner sign-off',min:10000,who:'Rosa Delgado'}];
    var amt=$('[data-t-amount]',tryer),dept=$('[data-t-dept]',tryer),range=$('[data-t-range]',tryer),out=$('[data-t-route]',tryer);
    var last='';
    var draw=function(){
        var a=num(amt.value),d=dept.value;
        var steps=rules.filter(function(r){return a>=r.min;}).map(function(r){return {name:r.name,who:r.who==='head'?heads[d]+', '+d+' head':r.who};});
        var key=JSON.stringify(steps);
        if(key===last)return;last=key;
        routeList(out,steps,'Approved automatically, under $500');
    };
    amt.addEventListener('input',function(){range.value=amt.value;draw();});
    range.addEventListener('input',function(){amt.value=range.value;draw();});
    dept.addEventListener('change',draw);
    draw();
}

/* Tabs */
$$('[data-tabs]').forEach(function(box){
    var tabs=$$('[role=tab]',box);
    var pick=function(t,focus){
        tabs.forEach(function(x){
            var on=x===t;
            x.setAttribute('aria-selected',on?'true':'false');x.tabIndex=on?0:-1;
            var p=document.getElementById(x.getAttribute('aria-controls'));
            if(p)p.classList.toggle('on',on);
        });
        if(focus)t.focus();
    };
    tabs.forEach(function(t,i){
        t.addEventListener('click',function(){pick(t);});
        t.addEventListener('keydown',function(e){
            var k={ArrowRight:1,ArrowLeft:-1}[e.key];
            if(e.key==='Home')k=-i;if(e.key==='End')k=tabs.length-1-i;
            if(k===undefined)return;
            e.preventDefault();pick(tabs[(i+k+tabs.length)%tabs.length],true);
        });
    });
});

/* Monthly or yearly prices */
$$('.cycle').forEach(function(box){
    $$('[data-cycle]',box).forEach(function(b){
        b.addEventListener('click',function(){
            var c=b.getAttribute('data-cycle');
            $$('[data-cycle]',box).forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false');});
            $$('[data-plans] b[data-month]').forEach(function(p){
                var s=p.querySelector('span');
                s.textContent=p.getAttribute('data-'+c);
                if(!still){p.classList.remove('flip');void p.offsetWidth;p.classList.add('flip');}
            });
            $$('[data-cycle-note]').forEach(function(n){n.textContent=c==='year'?'billed yearly':'billed monthly';});
            $$('[data-cycle-input]').forEach(function(i){i.value=c;});
        });
    });
});

/* Plan finder on the pricing page */
var finder=$('[data-finder]');
if(finder){
    var f=function(k){return $('[data-f="'+k+'"]',finder);};
    var names={starter:'Starter',team:'Team',business:'Business'};
    var prices={starter:'Free for up to 3 teammates',team:'$39 a month for the workspace',business:'$99 a month for the workspace'};
    var cta=$('[data-f-cta]',finder),planEl=$('[data-f-plan]',finder),base=cta.getAttribute('href');
    var prev='';
    var pick=function(){
        var seats=+f('seats').value,pos=+f('pos').value;
        $('[data-f-out="seats"]',finder).textContent=seats;
        $('[data-f-out="pos"]',finder).textContent=pos;
        var p='starter';
        if(seats>3||pos>20||f('steps').checked||f('budgets').checked)p='team';
        if(seats>15||f('delegate').checked)p='business';
        planEl.textContent=names[p];
        $('[data-f-price]',finder).textContent=seats>60?prices.business+', talk to us above 60 people':prices[p];
        cta.textContent=p==='starter'?'Start free':'Start with '+names[p];
        cta.href=base+(base.indexOf('?')<0?'?':'&')+'plan='+p;
        $$('[data-plans] [data-plan]').forEach(function(c){c.classList.toggle('pick',c.getAttribute('data-plan')===p);});
        if(p!==prev&&prev&&!still){planEl.classList.remove('bump');void planEl.offsetWidth;planEl.classList.add('bump');}
        prev=p;
    };
    $$('[data-f]',finder).forEach(function(i){i.addEventListener('input',pick);i.addEventListener('change',pick);});
    pick();
}

/* Review filter */
var filter=$('[data-filter]');
if(filter){
    var items=$$('[data-filter-items] [data-ind]');
    $$('button',filter).forEach(function(b){
        b.addEventListener('click',function(){
            var v=b.getAttribute('data-f');
            $$('button',filter).forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false');});
            items.forEach(function(it){it.hidden=!!v&&it.getAttribute('data-ind')!==v;});
            var u=new URL(location.href);
            if(v)u.searchParams.set('industry',v);else u.searchParams.delete('industry');
            history.replaceState(null,'',u);
        });
    });
}

/* Demo scheduler */
var sched=$('[data-sched]');
if(sched){
    var days=$$('.cal-day.open',sched),label=$('[data-sched-label]',sched),submit=label?label.closest('button'):null;
    var setLabel=function(){
        var r=$('input[name=slot]:checked',sched);
        if(!r){label.textContent='Book the demo';return;}
        var fs=r.closest('fieldset');
        label.textContent='Book '+fs.querySelector('legend').textContent+' at '+r.nextElementSibling.textContent;
    };
    var openDay=function(d,keep){
        days.forEach(function(x){var on=x===d;x.classList.toggle('sel',on);x.setAttribute('aria-pressed',on?'true':'false');});
        var ymd=d.getAttribute('data-day');
        $$('[data-times]',sched).forEach(function(fs){
            var on=fs.getAttribute('data-times')===ymd;
            fs.classList.toggle('on',on);
            if(!on&&!keep)$$('input',fs).forEach(function(i){i.checked=false;});
        });
        setLabel();
    };
    days.forEach(function(d){d.addEventListener('click',function(){openDay(d);var first=$('[data-times="'+d.getAttribute('data-day')+'"] input',sched);if(first&&window.innerWidth<640)first.focus();});});
    sched.addEventListener('change',function(e){if(e.target.name==='slot')setLabel();});
    var checked=$('input[name=slot]:checked',sched);
    var start=checked?$('.cal-day[data-day="'+checked.closest('[data-times]').getAttribute('data-times')+'"]',sched):days[0];
    if(start)openDay(start,true);
    sched.addEventListener('submit',function(){if(submit){submit.disabled=true;label.textContent='Booking';}});
}
var booked=$('[data-ics]');
if(booked){
    var link=$('[data-ics-link]',booked),s=booked.getAttribute('data-ics');
    var d=new Date(Date.UTC(+s.slice(0,4),+s.slice(4,6)-1,+s.slice(6,8),+s.slice(9,11),+s.slice(11,13)));
    var e2=new Date(d.getTime()+25*60000);
    var fmt=function(x){return x.toISOString().replace(/[-:]/g,'').replace(/\.\d{3}/,'');};
    var ics=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Nodquill//Demo//EN','BEGIN:VEVENT','UID:'+s+'-demo@nodquill','DTSTAMP:'+fmt(new Date()),'DTSTART:'+fmt(d),'DTEND:'+fmt(e2),'SUMMARY:Nodquill walkthrough','DESCRIPTION:25-minute demo. The video link arrives by email the day before.','END:VEVENT','END:VCALENDAR'].join('\r\n');
    link.href='data:text/calendar;charset=utf-8,'+encodeURIComponent(ics);
    link.setAttribute('download','nodquill-demo.ics');
}

/* Guide tool: approval matrix builder */
var mx=$('[data-matrix]');
if(mx){
    var rows=$('[data-mx-rows]',mx),amount=$('[data-mx-amount]',mx),mxOut=$('[data-mx-route]',mx);
    var addRow=function(n,m,w,anim){
        var r=document.createElement('div');r.className='mx-row';
        if(!anim)r.style.animation='none';
        r.innerHTML='<label>Step<input data-k="name" value="'+esc(n)+'"></label><label>From<span class="money-in"><span>$</span><input type="number" min="0" step="50" data-k="min" value="'+esc(m)+'"></span></label><label>Who signs<input data-k="who" value="'+esc(w)+'"></label><button type="button" class="icon-btn" aria-label="Remove this level">'+X+'</button>';
        rows.appendChild(r);
        return r;
    };
    var read=function(){
        return $$('.mx-row',rows).map(function(r){return {name:$('[data-k=name]',r).value.trim()||'Approval',min:num($('[data-k=min]',r).value),who:$('[data-k=who]',r).value.trim()};}).sort(function(a,b){return a.min-b.min;});
    };
    var mxDraw=function(){
        var a=num(amount.value);
        var list=read();
        var low=list.length?list[0].min:0;
        routeList(mxOut,list.filter(function(s){return a>=s.min;}),list.length?'No approval needed under '+money(low):'Add a level to see the route');
    };
    addRow('Department head',500,'Head of the department');
    addRow('Finance review',2500,'Finance lead or bookkeeper');
    addRow('Owner sign-off',10000,'Owner');
    rows.addEventListener('input',mxDraw);
    rows.addEventListener('click',function(e){var b=e.target.closest('.icon-btn');if(b){b.closest('.mx-row').remove();mxDraw();}});
    amount.addEventListener('input',mxDraw);
    $('[data-mx-add]',mx).addEventListener('click',function(){var last=read().pop();var r=addRow('New step',last?last.min*2:500,'',true);$('input',r).select();mxDraw();});
    $('[data-mx-csv]',mx).addEventListener('click',function(){
        var q=function(v){v=String(v);if(/^[=+\-@]/.test(v))v="'"+v;return '"'+v.replace(/"/g,'""')+'"';};
        var csv='Step,From amount,Approver\r\n'+read().map(function(s){return [q(s.name),s.min,q(s.who)].join(',');}).join('\r\n');
        var a=document.createElement('a');
        a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv'}));a.download='approval-matrix.csv';
        document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove();},500);
    });
    mxDraw();
}

/* Guide tool: three-way match checker */
var mt=$('[data-match]');
if(mt){
    var mrows=$('[data-m-rows]',mt),tol=$('[data-m-tol]',mt),sum=$('[data-m-sum]',mt);
    var keys=['item','pq','pp','rq','iq','ip'];
    var mAdd=function(v){
        var tr=document.createElement('tr');
        tr.innerHTML=keys.map(function(k,i){return '<td><input '+(i?'type="number" min="0" step="any" ':'')+'data-k="'+k+'" value="'+esc(v[i])+'" aria-label="'+['Item','PO quantity','PO price','Received quantity','Invoiced quantity','Invoiced price'][i]+'"></td>';}).join('')+'<td class="m-res"></td><td><button type="button" class="icon-btn" aria-label="Remove line">'+X+'</button></td>';
        mrows.appendChild(tr);
    };
    var mCheck=function(){
        var t=num(tol.value)/100,held=0,diff=0,n=0;
        $$('tr',mrows).forEach(function(tr){
            var g=function(k){return num($('[data-k='+k+']',tr).value);};
            var res=$('.m-res',tr),why=[];
            if(g('iq')>g('rq'))why.push('billed for '+(g('iq')-g('rq'))+' not received');
            if(g('pp')>0&&Math.abs(g('ip')-g('pp'))>g('pp')*t)why.push('price '+(g('ip')>g('pp')?'up':'down')+' '+Math.round(Math.abs(g('ip')-g('pp'))/g('pp')*1000)/10+'%');
            n++;
            var over=g('iq')*g('ip')-Math.min(g('iq'),g('rq'))*g('pp');
            if(why.length){held++;diff+=over;res.className='m-res hold';res.textContent='Hold: '+why.join(', ');}
            else{res.className='m-res ok';res.textContent='Matches';}
        });
        sum.textContent=!n?'Add a line to check it.':held?held+' of '+n+' lines need a look before you pay. Difference on held lines: '+money2(diff)+'.':'All '+n+' lines match within '+tol.value+'%. Fine to pay.';
    };
    mAdd(['Base malt, 55 lb sack',40,48,40,40,48]);
    mAdd(['Crystal 60L, 50 lb sack',6,62,4,6,62]);
    mAdd(['Shipping',1,85,1,1,95]);
    mrows.addEventListener('input',mCheck);
    mrows.addEventListener('click',function(e){var b=e.target.closest('.icon-btn');if(b){b.closest('tr').remove();mCheck();}});
    tol.addEventListener('input',mCheck);
    $('[data-m-add]',mt).addEventListener('click',function(){mAdd(['',1,0,1,1,0]);$('tr:last-child input',mrows).focus();mCheck();});
    mCheck();
}

/* Guide tool: purchase order generator */
var pg=$('[data-pogen]');
if(pg){
    var prows=$('[data-pg-rows]',pg),prev=$('[data-pg-preview]',pg);
    var v=function(k){return $('[data-pg="'+k+'"]',pg).value;};
    var need=$('[data-pg="need"]',pg);
    if(!need.value){var dd=new Date(Date.now()+14*864e5);need.value=dd.toISOString().slice(0,10);}
    var pAdd=function(d,q,p){
        var tr=document.createElement('tr');
        tr.innerHTML='<td><input data-k="d" value="'+esc(d)+'" aria-label="Description"></td><td><input type="number" min="0" step="any" data-k="q" value="'+esc(q)+'" aria-label="Quantity"></td><td><input type="number" min="0" step="any" data-k="p" value="'+esc(p)+'" aria-label="Unit price"></td><td class="num" data-k="a"></td><td><button type="button" class="icon-btn" aria-label="Remove line">'+X+'</button></td>';
        prows.appendChild(tr);
    };
    var pDraw=function(){
        var sub=0,body='';
        $$('tr',prows).forEach(function(tr){
            var d=$('[data-k=d]',tr).value,q=num($('[data-k=q]',tr).value),p=num($('[data-k=p]',tr).value),a=q*p;
            sub+=a;$('[data-k=a]',tr).textContent=money2(a);
            if(d||a)body+='<tr><td>'+esc(d)+'</td><td class="num">'+q+'</td><td class="num">'+money2(p)+'</td><td class="num">'+money2(a)+'</td></tr>';
        });
        var tax=sub*num(v('tax'))/100,ship=num(v('ship')),tot=sub+tax+ship;
        var nd=v('need')?new Date(v('need')+'T12:00:00').toLocaleDateString('en-US',{month:'long',day:'numeric',year:'numeric'}):'';
        prev.innerHTML='<div class="po-doc-head"><div><p class="po-from">'+esc(v('from'))+'</p></div><div class="po-id"><h1>Purchase order</h1><p class="po-no">'+esc(v('no'))+'</p><p>'+new Date().toLocaleDateString('en-US',{month:'long',day:'numeric',year:'numeric'})+'</p></div></div>'
            +'<div class="po-parties"><div><h2>Vendor</h2><p>'+esc(v('to'))+'</p></div><div><h2>Needed by</h2><p>'+esc(nd)+'</p></div><div><h2>Payment terms</h2><p>'+esc(v('terms'))+'</p></div></div>'
            +'<table class="po-lines"><thead><tr><th>Description</th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Amount</th></tr></thead><tbody>'+body+'</tbody>'
            +'<tfoot><tr><th colspan="3">Subtotal</th><td class="num">'+money2(sub)+'</td></tr>'+(tax?'<tr><th colspan="3">Sales tax '+esc(v('tax'))+'%</th><td class="num">'+money2(tax)+'</td></tr>':'')+(ship?'<tr><th colspan="3">Shipping</th><td class="num">'+money2(ship)+'</td></tr>':'')+'<tr class="grand"><th colspan="3">Total</th><td class="num">'+money2(tot)+'</td></tr></tfoot></table>'
            +'<div class="po-sign"><p><span class="sig">&nbsp;</span><small>Approved by</small></p><p><span class="sig">&nbsp;</span><small>Date</small></p></div>';
    };
    pAdd('Nonic pint glass, case of 24',8,74);
    pAdd('Etching, per glass',192,1.25);
    pg.addEventListener('input',pDraw);
    pg.addEventListener('change',pDraw);
    prows.addEventListener('click',function(e){var b=e.target.closest('.icon-btn');if(b){b.closest('tr').remove();pDraw();}});
    $('[data-pg-add]',pg).addEventListener('click',function(){pAdd('',1,0);$('tr:last-child input',prows).focus();pDraw();});
    $('[data-pg-print]',pg).addEventListener('click',function(){
        document.body.classList.add('print-pg');window.print();
        setTimeout(function(){document.body.classList.remove('print-pg');},500);
    });
    window.addEventListener('afterprint',function(){document.body.classList.remove('print-pg');});
    pDraw();
}
})();
