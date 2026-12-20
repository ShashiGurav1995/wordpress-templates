/* Sopwren marketing site: header, hero sequence, how it works, tabs, plans, demo scheduler and the guide tools. */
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
window.SW={$:$,$$:$$,money:money,money2:money2,esc:esc,num:num,X:X,still:still};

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

/* Hero: a procedure is edited, reviewed, published as version 4 and signed by the team */
var binder=$('[data-hero]');
if(binder){
    var timers=[],typed=$('.typed',binder),full=typed?typed.getAttribute('data-typed'):'',readsEl=$('[data-reads]',binder);
    var avs=$$('.reads-av li',binder),total=avs.length;
    var at=function(ms,fn){timers.push(setTimeout(fn,ms));};
    var stage=function(n){binder.setAttribute('data-stage',n);};
    var finalState=function(){stage(6);binder.classList.add('done');if(typed)typed.textContent=full;readsEl.textContent=total;avs.forEach(function(a){a.classList.add('ok');});};
    var play=function(){
        timers.forEach(clearTimeout);timers=[];
        binder.classList.remove('done');stage(0);
        avs.forEach(function(a){a.classList.remove('ok');});readsEl.textContent='0';
        if(typed)typed.textContent='';
        var t=700;
        at(t,function(){stage(1);});
        t+=650;
        // Type the new step a few characters at a time.
        for(var i=1;i<=full.length;i++){(function(k){at(t+k*34,function(){typed.textContent=full.slice(0,k);});})(i);}
        t+=full.length*34+500;
        at(t,function(){stage(2);});
        t+=1500;
        at(t,function(){stage(3);});
        t+=1300;
        at(t,function(){stage(4);});
        t+=500;
        avs.forEach(function(a,k){at(t+k*360,function(){a.classList.add('ok');readsEl.textContent=k+1;});});
        t+=total*360+500;
        at(t,function(){stage(5);});
        t+=900;
        at(t,function(){stage(6);binder.classList.add('done');});
    };
    if(still)finalState();
    else if('IntersectionObserver' in window){
        var started=false,ho=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting&&!started){started=true;play();ho.disconnect();}});},{threshold:.35});
        ho.observe(binder);
    }else play();
    var rp=$('[data-replay]',binder);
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

/* Homepage: write a step, mark a warning */
var ts=$('[data-trysteps]');
if(ts){
    var list=$('[data-ts-list]',ts),form=$('[data-ts-add]',ts),input=$('input',form);
    var warnBtn=$('.ts-warn',ts).cloneNode(true);
    list.addEventListener('click',function(e){
        var b=e.target.closest('.ts-warn');if(!b)return;
        var on=!b.classList.contains('on');
        b.classList.toggle('on',on);b.setAttribute('aria-pressed',on?'true':'false');
        b.closest('li').classList.toggle('w',on);
    });
    $$('.ts-warn.on',list).forEach(function(b){b.closest('li').classList.add('w');});
    form.addEventListener('submit',function(e){
        e.preventDefault();
        var v=input.value.trim()||input.placeholder;
        if($$('li',list).length>=7)list.removeChild(list.firstElementChild);
        var li=document.createElement('li');
        var span=document.createElement('span');span.textContent=v;
        var b=warnBtn.cloneNode(true);b.classList.remove('on');b.setAttribute('aria-pressed','false');
        li.appendChild(span);li.appendChild(b);
        if(!still)li.className='enter';
        list.appendChild(li);input.value='';input.focus();
    });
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
    var prices={starter:'Free for up to 5 teammates',team:'$49 a month for the workspace',business:'$129 a month for the workspace'};
    var cta=$('[data-f-cta]',finder),planEl=$('[data-f-plan]',finder),base=cta.getAttribute('href');
    var prev='';
    var pick=function(){
        var seats=+f('seats').value,docs=+f('docs').value;
        $('[data-f-out="seats"]',finder).textContent=seats;
        $('[data-f-out="docs"]',finder).textContent=docs;
        var p='starter';
        if(seats>5||docs>50||f('reads').checked)p='team';
        if(seats>25||f('share').checked)p='business';
        planEl.textContent=names[p];
        $('[data-f-price]',finder).textContent=seats>100?prices.business+', talk to us above 100 people':prices[p];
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
    var ics=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Sopwren//Demo//EN','BEGIN:VEVENT','UID:'+s+'-demo@sopwren','DTSTAMP:'+fmt(new Date()),'DTSTART:'+fmt(d),'DTEND:'+fmt(e2),'SUMMARY:Sopwren walkthrough','DESCRIPTION:25-minute demo. The video link arrives by email the day before.','END:VEVENT','END:VCALENDAR'].join('\r\n');
    link.href='data:text/calendar;charset=utf-8,'+encodeURIComponent(ics);
    link.setAttribute('download','sopwren-demo.ics');
}

var download=function(name,rows){
    var csv=rows.map(function(r){return r.map(function(c){c=String(c==null?'':c);if(/^[=+\-@]/.test(c))c="'"+c;return /[",\n]/.test(c)?'"'+c.replace(/"/g,'""')+'"':c;}).join(',');}).join('\r\n');
    var a=document.createElement('a');
    a.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv'}));a.download=name;
    document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove();},500);
};
var printPart=function(el){
    document.body.classList.add('print-part');el.classList.add('print-me');
    window.print();
    setTimeout(function(){document.body.classList.remove('print-part');el.classList.remove('print-me');},400);
};
var WARN='<svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
var UP='<svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>';

/* Guide tool: SOP builder */
var sb=$('[data-sopb]');
if(sb){
    var sbList=$('[data-sb-steps]',sb),sbPrev=$('[data-sb-preview]',sb);
    var sbSeed=[['Turn off the fryers and let the oil cool.',0],['Never move hot oil. Wait at least two hours.',1],['Wipe and sanitize every prep surface.',0],['Log the fridge and freezer temperatures on the sheet.',0],['Take the bins out and lock the back door.',0]];
    var sbRow=function(t,w){
        var li=document.createElement('li');li.className='sb-row'+(w?' w':'');
        li.innerHTML='<label class="sr">Step</label><input value="'+esc(t)+'" maxlength="200" placeholder="One action, starting with a verb"><button type="button" class="icon-btn sb-w" aria-pressed="'+(w?'true':'false')+'" title="Warning">'+WARN+'<span class="sr">Warning</span></button><button type="button" class="icon-btn sb-up" aria-label="Move up">'+UP+'</button><button type="button" class="icon-btn sb-x" aria-label="Remove step">'+X+'</button>';
        sbList.appendChild(li);
    };
    var sbRender=function(){
        var v=function(k){return $('[data-sb="'+k+'"]',sb).value;};
        var rev=$('[data-sb="review"]',sb);
        var steps=$$('.sb-row',sbList).map(function(li){return {t:$('input',li).value.trim(),w:li.classList.contains('w')};}).filter(function(s){return s.t;});
        sbPrev.innerHTML='<p class="sb-p-head"><b>'+esc(v('title')||'Untitled procedure')+'</b><span>Owner: '+esc(v('owner'))+'. Review: '+esc(rev.options[rev.selectedIndex].text.toLowerCase())+'.</span></p>'+
            (v('when')?'<p class="sb-p-when"><b>When:</b> '+esc(v('when'))+'</p>':'')+
            '<ol class="steps">'+steps.map(function(s){return '<li'+(s.w?' class="warn"':'')+'>'+(s.w?'<span class="warn-tag">'+WARN+'Warning</span>':'')+'<span class="step-t">'+esc(s.t)+'</span></li>';}).join('')+'</ol>';
    };
    sbSeed.forEach(function(s){sbRow(s[0],s[1]);});
    sb.addEventListener('input',sbRender);sb.addEventListener('change',sbRender);
    sbList.addEventListener('click',function(e){
        var li=e.target.closest('.sb-row');if(!li)return;
        if(e.target.closest('.sb-x')){li.remove();}
        else if(e.target.closest('.sb-up')&&li.previousElementSibling){sbList.insertBefore(li,li.previousElementSibling);}
        else if(e.target.closest('.sb-w')){var on=li.classList.toggle('w');e.target.closest('.sb-w').setAttribute('aria-pressed',on?'true':'false');}
        else return;
        sbRender();
    });
    $('[data-sb-add]',sb).addEventListener('click',function(){sbRow('',0);$('.sb-row:last-child input',sbList).focus();sbRender();});
    $('[data-sb-print]',sb).addEventListener('click',function(){printPart(sbPrev);});
    sbRender();
}

/* Guide tool: review schedule planner */
var pl=$('[data-planner]');
if(pl){
    var plRows=$('[data-pl-rows]',pl),chart=$('[data-pl-chart]',pl);
    var iv={30:'Every month',90:'Every 3 months',180:'Every 6 months',365:'Every year'};
    var today=new Date();today.setHours(0,0,0,0);
    var ago=function(d){var x=new Date(today);x.setDate(x.getDate()-d);return x.toISOString().slice(0,10);};
    var seed=[['Fire extinguisher monthly check',30,ago(20)],['Chemical spill response',90,ago(80)],['Lockout for ironers',90,ago(100)],['Opening checklist',180,ago(150)],['Closing checklist',180,ago(150)],['Allergen handling',90,ago(30)],['New starter first day',365,ago(200)],['Holiday schedule policy',365,ago(330)]];
    var addRow=function(n,i,d){
        var tr=document.createElement('tr');
        tr.innerHTML='<td><input aria-label="Document" value="'+esc(n)+'" data-n></td><td><select aria-label="Review" data-i>'+Object.keys(iv).map(function(k){return '<option value="'+k+'"'+(+k===i?' selected':'')+'>'+iv[k]+'</option>';}).join('')+'</select></td><td><input type="date" aria-label="Last reviewed" value="'+d+'" data-d></td><td data-next></td><td><button type="button" class="icon-btn" data-x aria-label="Remove">'+X+'</button></td>';
        plRows.appendChild(tr);
    };
    var dates=function(){
        return $$('tr',plRows).map(function(tr){
            var last=$('[data-d]',tr).value?new Date($('[data-d]',tr).value+'T00:00:00'):new Date(today);
            var step=+$('[data-i]',tr).value,next=new Date(last);next.setDate(next.getDate()+step);
            var all=[],x=new Date(next),end=new Date(today);end.setFullYear(end.getFullYear()+1);
            while(x<end){all.push(new Date(x));x.setDate(x.getDate()+step);}
            return {tr:tr,name:$('[data-n]',tr).value||'Untitled',step:step,next:next,all:all};
        });
    };
    var fmt=function(d){return d.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});};
    var draw=function(){
        var ds=dates(),months=[];
        for(var m=0;m<12;m++){var d=new Date(today.getFullYear(),today.getMonth()+m,1);months.push({label:d.toLocaleDateString('en-US',{month:'short'}),y:d.getFullYear(),m:d.getMonth(),n:0,overdue:0});}
        var over=0;
        ds.forEach(function(r){
            var late=r.next<today;if(late)over++;
            var cell=$('[data-next]',r.tr);cell.textContent=late?'Overdue since '+fmt(r.next):fmt(r.next);cell.classList.toggle('late',late);
            r.all.forEach(function(d){
                if(d<today){months[0].n++;return;}
                months.forEach(function(mo){if(mo.y===d.getFullYear()&&mo.m===d.getMonth())mo.n++;});
            });
        });
        var max=Math.max.apply(null,months.map(function(m){return m.n;}).concat([1]));
        var avg=months.reduce(function(a,m){return a+m.n;},0)/12;
        chart.innerHTML='<p class="pl-sum">'+(over?'<b class="late">'+over+' overdue.</b> ':'')+'About '+Math.round(avg*10)/10+' reviews a month. '+(max>avg*2&&max>2?'Busiest month has '+max+'. Move some first review dates to spread the load.':'The load is fairly even.')+'</p><div class="pl-bars">'+months.map(function(m){return '<span class="'+(m.n>avg*2&&m.n>2?'hot':'')+'" style="--h:'+(m.n/max*100)+'%"><i></i><b>'+m.n+'</b><small>'+m.label+'</small></span>';}).join('')+'</div>';
    };
    seed.forEach(function(s){addRow(s[0],s[1],s[2]);});
    pl.addEventListener('input',draw);pl.addEventListener('change',draw);
    plRows.addEventListener('click',function(e){var b=e.target.closest('[data-x]');if(b){b.closest('tr').remove();draw();}});
    $('[data-pl-add]',pl).addEventListener('click',function(){addRow('',180,today.toISOString().slice(0,10));$('tr:last-child [data-n]',plRows).focus();draw();});
    $('[data-pl-csv]',pl).addEventListener('click',function(){
        var rows=[['document','review_interval','next_review','later_reviews_in_12_months']];
        dates().forEach(function(r){rows.push([r.name,iv[r.step],r.next.toISOString().slice(0,10),r.all.slice(1).map(function(d){return d.toISOString().slice(0,10);}).join(' ')]);});
        download('sop-review-schedule.csv',rows);
    });
    draw();
}

/* Guide tool: onboarding checklist builder */
var ob=$('[data-onb]');
if(ob){
    var common={d1:['Tour: exits, first aid, eyewash and assembly point','Meet their buddy and their lead','Hand out keys, badge, uniform and protective equipment','Read and sign: incident reporting and emergency procedures'],w1:['Shadow their buddy on each core task','Do each core task with their buddy watching','Ten-minute check-in at the end of the week'],d30:['Runs their core tasks alone','Lead signs off each core task','Flags anything in the procedures that didn\'t match what they were taught']};
    var roles={
        floor:{d1:['Read and sign: chemical handling and lockout'],w1:['Start-up and shutdown of each machine they run','Cleaning procedure for their area'],d30:['Covers a start-up shift with the lead on site']},
        driver:{d1:['Read and sign: truck loading and cash handling','Ride along on a full route'],w1:['Pre-trip inspection with the route lead','Drive the route with a senior driver as passenger'],d30:['Drives two routes alone','End-of-day cash reconciles every day for a week']},
        front:{d1:['Read and sign: customer data and payments','Phone and email logins set up'],w1:['Handles calls with a teammate listening','Learns the account codes and missed-pickup procedure'],d30:['Handles a complaint end to end','Raises a credit within their limit']},
        lead:{d1:['Read and sign: incident response and lockout','Keys and alarm codes'],w1:['Runs a shift handover with the current lead','Learns how to review and publish a procedure change'],d30:['Owns a space in the knowledge base','Runs a review of two procedures in their area']}
    };
    var groups=$('[data-ob-groups]',ob),sel=$('[data-ob-role]',ob);
    var titles={d1:'Day one',w1:'First week',d30:'By day thirty'};
    var build=function(){
        var r=roles[sel.value];
        groups.innerHTML=Object.keys(titles).map(function(k){
            return '<section class="ob-group" data-g="'+k+'"><h3>'+titles[k]+'</h3><ul>'+common[k].concat(r[k]).map(function(t){return '<li><label class="check"><input type="checkbox"><span contenteditable="true" spellcheck="true">'+esc(t)+'</span></label></li>';}).join('')+'</ul><form class="ob-add"><label class="sr">Add to '+titles[k]+'</label><input placeholder="Add an item" maxlength="120"><button class="btn ghost small" type="submit">Add</button></form></section>';
        }).join('');
    };
    groups.addEventListener('submit',function(e){
        e.preventDefault();
        var f=e.target,i=$('input',f),v=i.value.trim();if(!v)return;
        var li=document.createElement('li');li.innerHTML='<label class="check"><input type="checkbox"><span contenteditable="true">'+esc(v)+'</span></label>';
        f.previousElementSibling.appendChild(li);i.value='';
    });
    sel.addEventListener('change',build);
    $('[data-ob-print]',ob).addEventListener('click',function(){
        var who=$('[data-ob-name]',ob).value;groups.setAttribute('data-who',who+', '+sel.options[sel.selectedIndex].text);printPart(groups);
    });
    $('[data-ob-csv]',ob).addEventListener('click',function(){
        var rows=[['when','item','done']];
        $$('.ob-group',groups).forEach(function(g){$$('li',g).forEach(function(li){rows.push([titles[g.getAttribute('data-g')],$('span',li).textContent.trim(),$('input',li).checked?'yes':'no']);});});
        download('onboarding-checklist.csv',rows);
    });
    build();
}

})();
