/* Replyfern: marketing site, guide tools and shared helpers. No dependencies. */
(function(){
'use strict';
var $=function(s,r){return (r||document).querySelector(s)};
var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};
var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var DAY=86400,WARN=7200;

function windowLabel(left){
    if(left<=0)return 'Window closed';
    var h=Math.floor(left/3600),m=Math.floor(left%3600/60);
    return h?h+'h '+m+'m left':m+'m left';
}
// Mirrors rft_ring(): the ring empties over 24 hours and turns amber in the last two.
function setRing(ring,left){
    if(!ring)return;
    ring.style.setProperty('--f',Math.max(0,Math.min(1,left/DAY)).toFixed(3));
    ring.classList.remove('r-ok','r-low','r-end','r-closed');
    ring.classList.add(left<=0?'r-closed':left<=WARN?'r-end':left<=6*3600?'r-low':'r-ok');
}
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function copyText(text,btn){
    var done=function(){
        if(!btn)return;
        var span=btn.querySelector('span')||btn,was=span.textContent;
        span.textContent='Copied';
        setTimeout(function(){span.textContent=was},1600);
    };
    if(navigator.clipboard&&window.isSecureContext)navigator.clipboard.writeText(text).then(done,function(){fallback(text);done()});
    else{fallback(text);done()}
}
function fallback(text){
    var t=document.createElement('textarea');t.value=text;t.setAttribute('readonly','');t.style.position='fixed';t.style.opacity='0';
    document.body.appendChild(t);t.select();try{document.execCommand('copy')}catch(e){}document.body.removeChild(t);
}
window.RF={windowLabel:windowLabel,setRing:setRing,esc:esc,copy:copyText,reduce:reduce};

/* Header */
var head=$('[data-head]');
if(head){
    var onScroll=function(){head.classList.toggle('scrolled',window.scrollY>8)};
    onScroll();window.addEventListener('scroll',onScroll,{passive:true});
}
var menu=$('[data-menu]'),nav=$('#nav');
if(menu&&nav){
    menu.addEventListener('click',function(){
        var open=nav.classList.toggle('open');
        menu.setAttribute('aria-expanded',open?'true':'false');
    });
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&nav.classList.contains('open')){nav.classList.remove('open');menu.setAttribute('aria-expanded','false');menu.focus()}});
}

/* Forms that ask first, copy boxes, secrets shown on focus */
document.addEventListener('submit',function(e){
    var f=e.target;
    if(f.matches&&f.matches('[data-confirm]')&&!window.confirm(f.getAttribute('data-confirm'))){e.preventDefault();return}
    // One submit per form, so a double click doesn't send a reply twice.
    if(f.dataset.sent){e.preventDefault();return}
    if(f.method&&f.method.toLowerCase()==='post'){
        f.dataset.sent='1';
        setTimeout(function(){delete f.dataset.sent},4000);
    }
},true);
document.addEventListener('click',function(e){
    var b=e.target.closest('[data-copy]');
    if(!b)return;
    var box=b.closest('.copy-box'),src=box&&box.querySelector('[data-copy-src]');
    if(src)copyText(src.value,b);
});
$$('[data-reveal]').forEach(function(i){
    i.addEventListener('focus',function(){i.type='text';i.select()});
    i.addEventListener('blur',function(){i.type='password'});
});

/* Hero: one orchestrated sequence. A message arrives, is routed, assigned, answered with a quick reply, resolved and rated. */
var stage=$('[data-hero]');
if(stage){
    var items=$$('[data-s]',stage),typer=$('[data-type]',stage),replay=$('[data-replay]',stage),timers=[];
    var show=function(n){items.forEach(function(el){if(+el.getAttribute('data-s')<=n)el.classList.add('in')})};
    var finish=function(){stage.classList.remove('qr');if(typer){typer.classList.remove('typing');typer.textContent='Write a reply'}show(9);if(replay)replay.hidden=false};
    var run=function(){
        timers.forEach(clearTimeout);timers=[];
        if(replay)replay.hidden=true;
        items.forEach(function(el){el.classList.remove('in')});
        stage.classList.add('armed');
        if(typer){typer.textContent='';typer.classList.remove('typing')}
        var at=function(ms,fn){timers.push(setTimeout(fn,ms))};
        at(500,function(){show(1)});
        at(1500,function(){show(2)});
        at(2700,function(){show(3)});
        at(3700,function(){
            show(4);if(!typer)return;
            typer.classList.add('typing');
            var word='/book';
            word.split('').forEach(function(ch,i){at(i*140,function(){typer.textContent+=ch;if(i===0)stage.classList.add('qr')})});
        });
        at(5000,function(){stage.classList.remove('qr');if(typer){typer.textContent='';}show(5)});
        at(6300,function(){show(6)});
        at(7400,function(){show(7);if(typer)typer.classList.remove('typing')});
        at(8200,finish);
    };
    if(reduce)finish();
    else if('IntersectionObserver' in window){
        stage.classList.add('armed');
        var io=new IntersectionObserver(function(es){if(es[0].isIntersecting){io.disconnect();run()}},{threshold:.35});
        io.observe(stage);
    }else finish();
    if(replay)replay.addEventListener('click',run);
}

/* How it works: the step being read lights up its card. */
var steps=$$('[data-how-step]'),cards=$$('[data-how-card]');
if(steps.length&&cards.length){
    var activate=function(n){
        steps.forEach(function(s){s.classList.toggle('on',s.getAttribute('data-how-step')===n)});
        cards.forEach(function(c){c.classList.toggle('on',c.getAttribute('data-how-card')===n)});
    };
    activate('1');
    if('IntersectionObserver' in window){
        var hio=new IntersectionObserver(function(es){
            es.forEach(function(e){if(e.isIntersecting)activate(e.target.getAttribute('data-how-step'))});
        },{rootMargin:'-45% 0px -45% 0px'});
        steps.forEach(function(s){hio.observe(s)});
    }
    steps.forEach(function(s){s.addEventListener('click',function(){activate(s.getAttribute('data-how-step'))})});
}

/* What can you send right now? */
var tryIn=$('[data-try]');
if(tryIn){
    var tryUpdate=function(){
        var h=+tryIn.value,left=Math.max(0,(24-h)*3600);
        $('[data-try-h]').textContent=h;
        $('[data-try-left]').textContent=left?windowLabel(left)+' to reply freely':'Window closed '+(h-24)+'h ago';
        setRing($('[data-try-ring] .ring'),left);
        $('[data-try-open]').hidden=!left;
        $('[data-try-shut]').hidden=!!left;
        $('[data-try-box]').classList.toggle('try-box-end',left>0&&left<=WARN);
    };
    tryIn.addEventListener('input',tryUpdate);tryUpdate();
}

/* Tabs */
$$('[data-tabs]').forEach(function(t){
    var tabs=$$('[role=tab]',t);
    var pick=function(tab,focus){
        tabs.forEach(function(x){
            var on=x===tab;
            x.setAttribute('aria-selected',on?'true':'false');x.tabIndex=on?0:-1;
            var p=document.getElementById(x.getAttribute('aria-controls'));if(p)p.classList.toggle('on',on);
        });
        if(focus)tab.focus();
    };
    tabs.forEach(function(tab,i){
        tab.addEventListener('click',function(){pick(tab)});
        tab.addEventListener('keydown',function(e){
            var k=e.key,n=k==='ArrowRight'?i+1:k==='ArrowLeft'?i-1:k==='Home'?0:k==='End'?tabs.length-1:null;
            if(n===null)return;
            e.preventDefault();pick(tabs[(n+tabs.length)%tabs.length],true);
        });
    });
});

/* Monthly or yearly prices */
var cycle='month';
function applyCycle(c){
    cycle=c;
    $$('[data-cycle]').forEach(function(b){b.setAttribute('aria-pressed',b.getAttribute('data-cycle')===c?'true':'false')});
    $$('.price b[data-month]').forEach(function(b){b.querySelector('span').textContent=b.getAttribute(c==='year'?'data-year':'data-month')});
    $$('[data-cycle-note]').forEach(function(n){n.textContent=c==='year'?'billed yearly':'billed monthly'});
    $$('[data-cycle-input]').forEach(function(i){i.value=c});
    finder();
}
$$('[data-cycle]').forEach(function(b){b.addEventListener('click',function(){applyCycle(b.getAttribute('data-cycle'))})});

/* Plan finder. Limits match RF_PLANS. */
var fRoot=$('[data-finder]');
function finder(){
    if(!fRoot)return;
    var v=function(k){var i=$('[data-f="'+k+'"]',fRoot);return i.type==='checkbox'?i.checked:+i.value};
    $$('[data-f-out]',fRoot).forEach(function(o){o.textContent=v(o.getAttribute('data-f-out'))});
    var seats=v('seats'),nums=v('numbers'),plan,price,href=fRoot.querySelector('[data-f-cta]');
    if(seats>30||nums>5){plan='Scale, and talk to us';price='Above 30 teammates or 5 numbers, book a demo and we\'ll size it with you.'}
    else if(v('auto')||v('hook')||seats>10||nums>2){plan='Scale';price='$'+(cycle==='year'?79:99)+' a month for the workspace'}
    else if(v('reports')||seats>3||nums>1){plan='Growth';price='$'+(cycle==='year'?31:39)+' a month for the workspace'}
    else{plan='Starter';price='Free for up to 3 teammates'}
    var out=$('[data-f-plan]',fRoot);
    if(out.textContent!==plan){out.textContent=plan;if(!reduce){out.classList.remove('bump');void out.offsetWidth;out.classList.add('bump')}}
    $('[data-f-price]',fRoot).textContent=price+(plan!=='Starter'&&plan.indexOf('talk')<0?(cycle==='year'?', billed yearly':', billed monthly'):'');
    var base=href.getAttribute('href').split('?')[0];
    if(plan.indexOf('talk')>=0){href.textContent='Book a demo';href.href=base.replace(/signup\/?$/,'book-a-demo/')}
    else{href.textContent=plan==='Starter'?'Start free':'Start the 14-day trial';href.href=base.replace(/book-a-demo\/?$/,'signup/')+(plan==='Starter'?'':'?plan='+plan.toLowerCase())}
}
if(fRoot){$$('[data-f]',fRoot).forEach(function(i){i.addEventListener('input',finder)});finder()}

/* Review filter */
var filter=$('[data-filter]');
if(filter){
    $$('button',filter).forEach(function(b){
        b.addEventListener('click',function(){
            var f=b.getAttribute('data-f');
            $$('button',filter).forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false')});
            $$('[data-filter-items] [data-ind]').forEach(function(r){r.hidden=!!f&&r.getAttribute('data-ind')!==f});
            var u=new URL(location.href);if(f)u.searchParams.set('industry',f);else u.searchParams.delete('industry');
            history.replaceState(null,'',u);
        });
    });
}

/* Demo scheduler */
var sched=$('[data-sched]');
if(sched){
    var days=$$('.cal-day.open',sched),sets=$$('[data-times]',sched),label=$('[data-sched-label]',sched);
    var hint=document.createElement('p');hint.className='pick-day';hint.textContent='Pick a day to see open times.';
    $('.sched-times',sched).appendChild(hint);
    var pickDay=function(d,focus){
        days.forEach(function(x){x.setAttribute('aria-pressed',x===d?'true':'false')});
        sets.forEach(function(s){
            var on=s.getAttribute('data-times')===d.getAttribute('data-day');
            s.classList.toggle('on',on);
            if(!on)$$('input',s).forEach(function(i){i.checked=false});
        });
        hint.hidden=true;
        updateLabel();
        if(focus){var r=$('[data-times="'+d.getAttribute('data-day')+'"] input',sched);if(r)r.focus()}
    };
    var updateLabel=function(){
        var c=$('input[name=slot]:checked',sched);
        if(!label)return;
        if(!c){label.textContent='Book the demo';return}
        var set=c.closest('[data-times]');
        label.textContent='Book '+set.querySelector('legend').textContent.replace(/^(\w+), /,function(m,w){return w.slice(0,3)+', '})+' at '+c.nextElementSibling.textContent;
    };
    days.forEach(function(d){d.addEventListener('click',function(){pickDay(d,true)})});
    sched.addEventListener('change',updateLabel);
    var pre=$('input[name=slot]:checked',sched);
    var preDay=pre&&$('.cal-day[data-day="'+pre.closest('[data-times]').getAttribute('data-times')+'"]',sched);
    if(preDay)pickDay(preDay);else if(days[0])pickDay(days[0]);
}
var booked=$('[data-ics]');
if(booked){
    var link=$('[data-ics-link]',booked);
    link.addEventListener('click',function(e){
        e.preventDefault();
        var s=booked.getAttribute('data-ics'),d=new Date(Date.UTC(+s.slice(0,4),+s.slice(4,6)-1,+s.slice(6,8),+s.slice(9,11),+s.slice(11,13)));
        var end=new Date(d.getTime()+20*60000).toISOString().replace(/[-:]/g,'').replace(/\.\d{3}/,'');
        var ics=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Replyfern//Demo//EN','BEGIN:VEVENT','UID:'+s+'-demo@replyfern','DTSTAMP:'+new Date().toISOString().replace(/[-:]/g,'').replace(/\.\d{3}/,''),
            'DTSTART:'+s,'DTEND:'+end,'SUMMARY:Replyfern demo','DESCRIPTION:20-minute walkthrough. The video link arrives by email the day before.','END:VEVENT','END:VCALENDAR'].join('\r\n');
        var a=document.createElement('a');a.href=URL.createObjectURL(new Blob([ics],{type:'text/calendar'}));a.download='replyfern-demo.ics';
        document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove()},500);
    });
}

/* Guide tool: reply window calculator */
var wc=$('[data-wcalc]');
if(wc){
    var at=$('[data-wc-at]',wc),sla=$('[data-wc-sla]',wc);
    var pad=function(n){return String(n).padStart(2,'0')};
    var now=new Date(Date.now()-3*3600000);
    at.value=now.getFullYear()+'-'+pad(now.getMonth()+1)+'-'+pad(now.getDate())+'T'+pad(now.getHours())+':'+pad(now.getMinutes());
    var fmt=function(d){return d.toLocaleString(undefined,{weekday:'short',month:'short',day:'numeric',hour:'numeric',minute:'2-digit'})};
    var calc=function(){
        var t=new Date(at.value);if(isNaN(t))return;
        var close=new Date(t.getTime()+DAY*1000),left=Math.round((close-Date.now())/1000),due=new Date(t.getTime()+(+sla.value)*60000);
        setRing($('[data-wc-ring] .ring',wc),left);
        var out=$('.wc-out',wc);out.classList.toggle('wc-end',left>0&&left<=WARN);out.classList.toggle('wc-closed',left<=0);
        $('[data-wc-left]',wc).textContent=left>DAY?'The window opens when they write':windowLabel(left);
        $('[data-wc-close]',wc).textContent=(left>0?'The window closes ':'The window closed ')+fmt(close)+'.';
        $('[data-wc-can]',wc).textContent=left>0
            ?'You can send any reply until then. To meet your target, the first answer was due by '+fmt(due)+'.'
            :'Only an approved template can go out now. When they reply, a new 24 hours starts.';
    };
    at.addEventListener('input',calc);sla.addEventListener('change',calc);calc();setInterval(calc,30000);
}

/* Guide tool: quick reply builder */
var qrb=$('[data-qrb]');
if(qrb){
    var q=function(k){return $('[data-qrb-'+k+']',qrb)};
    var build=function(){
        var text=q('text').value,sh=q('short').value.trim();
        var filled=text.replace(/\{name\}/g,q('name').value||'there').replace(/\{agent\}/g,q('agent').value||'Leah').replace(/\{business\}/g,q('biz').value||'your business');
        q('preview').textContent=filled||'Your reply shows here.';
        var checks=[],words=text.trim().split(/\s+/).filter(Boolean).length;
        checks.push(/^\/[a-z0-9_-]{2,20}$/i.test(sh)?['ok','The shortcut '+sh+' is easy to type.']:['bad','Start the shortcut with / and use 2 to 20 letters or numbers.']);
        checks.push(/\{name\}/.test(text)?['ok','Uses the customer\'s name.']:['warn','Add {name} so it reads like a person wrote it.']);
        checks.push(words<=60?['ok',words+' words, short enough to read on a phone.']:['warn',words+' words. Over 60 often means two quick replies.']);
        checks.push(/[?]|https?:|\[link\]|\.com/.test(text)?['ok','Ends with a next step: a question or a link.']:['warn','Ask a question or add a link so the customer knows what to do next.']);
        if(/\{\{\d+\}\}/.test(text))checks.push(['warn','{{1}} is template syntax. Quick replies use {name}, {agent} and {business}.']);
        q('checks').innerHTML=checks.map(function(c){return '<li class="'+c[0]+'">'+esc(c[1])+'</li>'}).join('');
    };
    $$('input,textarea',qrb).forEach(function(i){i.addEventListener('input',build)});
    q('copy').addEventListener('click',function(){copyText(q('text').value,q('copy'))});
    build();
}

/* Guide tool: staffing planner */
var staff=$('[data-staff]');
if(staff){
    var sv=function(k){return +$('[data-st="'+k+'"]',staff).value};
    var plan=function(){
        $$('[data-st-out]',staff).forEach(function(o){o.textContent=sv(o.getAttribute('data-st-out'))});
        var work=sv('convs')*sv('mins')/60,share=sv('share')/100;
        var peak=Math.max(1,Math.ceil(sv('convs')*sv('peak')/100*sv('mins')/60/share*1.25));
        var avg=Math.max(1,Math.ceil(work/sv('hours')/share*1.25));
        $('[data-st-people]',staff).textContent=peak;
        $('[data-st-word]',staff).textContent=peak===1?'person':'people';
        $('[data-st-avg]',staff).textContent=avg;
        $('[data-st-load]',staff).textContent='About '+(Math.round(work*10)/10)+' hours of WhatsApp work a day across the team.';
    };
    $$('[data-st]',staff).forEach(function(i){i.addEventListener('input',plan)});plan();
}
})();
