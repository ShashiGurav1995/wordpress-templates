/* Chimewell: marketing pages, plus reveal and count-up animations shared with the app. No dependencies. */
(function(){
'use strict';
var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var $=function(s,el){return (el||document).querySelector(s);};
var $$=function(s,el){return Array.prototype.slice.call((el||document).querySelectorAll(s));};
var fmt=function(n){return Math.round(n).toLocaleString('en-US');};

/* Header: shadow once scrolled, and the mobile menu. */
var head=$('[data-head]');
if(head){
    var onScroll=function(){head.classList.toggle('scrolled',window.scrollY>8);};
    onScroll();window.addEventListener('scroll',onScroll,{passive:true});
    var btn=$('[data-menu]'),nav=$('#nav');
    if(btn&&nav){
        btn.addEventListener('click',function(){
            var open=!nav.classList.contains('open');
            nav.classList.toggle('open',open);btn.setAttribute('aria-expanded',open?'true':'false');
        });
        $$('a',nav).forEach(function(a){a.addEventListener('click',function(){nav.classList.remove('open');btn.setAttribute('aria-expanded','false');});});
        document.addEventListener('keydown',function(e){if(e.key==='Escape'&&nav.classList.contains('open')){nav.classList.remove('open');btn.setAttribute('aria-expanded','false');btn.focus();}});
    }
}

/* Count-up numbers: <b data-count="42">. */
function countUp(el){
    if(el.dataset.counted)return;el.dataset.counted='1';
    var to=parseFloat(el.dataset.count);if(isNaN(to))return;
    if(reduce){el.textContent=fmt(to);return;}
    var start=null,dur=Math.min(1600,600+Math.abs(to)*4);
    var step=function(t){
        if(start===null)start=t;
        var p=Math.min(1,(t-start)/dur),e=1-Math.pow(1-p,3);
        el.textContent=fmt(to*e);
        if(p<1)requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

/* Reveal on scroll. Elements get .in once, which also starts the chart, bar and count animations inside them. */
var revealables=$$('[data-reveal],[data-draw]');
var show=function(el){el.classList.add('in');$$('[data-count]',el).forEach(countUp);if(el.matches('[data-count]'))countUp(el);};
if(reduce||!('IntersectionObserver' in window)){
    revealables.forEach(show);$$('[data-count]').forEach(countUp);
}else{
    var io=new IntersectionObserver(function(entries){
        entries.forEach(function(en){if(en.isIntersecting){show(en.target);io.unobserve(en.target);}});
    },{rootMargin:'0px 0px -8% 0px',threshold:.08});
    revealables.forEach(function(el){io.observe(el);});
    var cio=new IntersectionObserver(function(entries){
        entries.forEach(function(en){if(en.isIntersecting){countUp(en.target);cio.unobserve(en.target);}});
    },{threshold:.4});
    $$('[data-count]').forEach(function(el){if(!el.closest('[data-reveal]'))cio.observe(el);});
}

/* Gauges share one shape: an arc filled to (NPS+100)/2 and a needle from -90deg to 90deg. */
function setGauge(svg,nps){
    if(!svg)return;
    var fill=$('[data-gauge-fill]',svg)||$('.g-fill',svg),needle=$('[data-gauge-needle]',svg)||$('.g-needle',svg);
    var v=Math.max(-100,Math.min(100,nps));
    if(fill)fill.style.setProperty('--v',((v+100)/2).toFixed(1));
    if(needle)needle.style.setProperty('--deg',((v+100)/200*180-90).toFixed(1)+'deg');
    svg.classList.toggle('low',v<0);svg.classList.toggle('mid',v>=0&&v<30);
}

/* Hero: a small dashboard that fills with comments, tags them, moves the NPS needle and rings for unhappy customers. */
var live=$('[data-live]');
if(live){
    var feed=[];try{feed=JSON.parse(live.dataset.feed||'[]');}catch(e){}
    var list=$('[data-live-list]',live),gauge=$('.gauge',live),npsEl=$('[data-nps]',live),countEl=$('[data-count-live]',live),posEl=$('[data-pos]',live);
    var barPos=$('[data-bar-pos]',live),barNeg=$('[data-bar-neg]',live),bell=$('[data-live-bell]',live),bellN=$('[data-live-count]',live),toast=$('[data-live-toast]',live);
    var st={prom:52,det:14,n:100,total:412,pos:251,neg:74,alerts:0},idx=0,timer=null,visible=true;
    var esc=function(s){var d=document.createElement('div');d.textContent=s;return d.innerHTML;};
    var sentiment=function(m){return m>0?['pos','Positive','M8 14s1.5 2 4 2 4-2 4-2']:(m<0?['neg','Negative','M16 16s-1.5-2-4-2-4 2-4 2']:['neu','Neutral','M8 15h8']);};
    var render=function(){
        var nps=Math.round((st.prom-st.det)/st.n*100);
        setGauge(gauge,nps);if(npsEl)npsEl.textContent=nps;
        if(countEl)countEl.textContent=fmt(st.total);
        var pp=Math.round(st.pos/st.total*100),np=Math.round(st.neg/st.total*100);
        if(posEl)posEl.textContent=pp;if(barPos)barPos.style.width=pp+'%';if(barNeg)barNeg.style.width=np+'%';
    };
    var card=function(it,tagged){
        var s=sentiment(it.m),seg=it.k==='nps'?(it.s>=9?'promoter':(it.s>=7?'passive':'detractor')):(it.s>=5?'promoter':(it.s>=3?'passive':'detractor'));
        var el=document.createElement('div');
        el.className='lf-card'+(seg==='detractor'?' bad':'')+(tagged?' tagged':'');
        el.innerHTML='<p class="lf-top"><span class="score s-'+seg+'"><b>'+it.s+'</b><small>/'+(it.k==='nps'?10:5)+'</small></span><span class="lf-location">'+esc(it.l)+' · just now</span>'
            +'<span class="senti se-'+s[0]+'"><svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="'+s[2]+'"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/></svg><span>'+s[1]+'</span></span></p>'
            +'<p class="lf-text">'+esc(it.c)+'</p><p class="lf-tags">'+it.t.map(function(t){return '<span class="chip" style="--c:'+t[1]+'">'+esc(t[0])+'</span>';}).join('')+'</p>';
        return el;
    };
    var bump=function(it){
        it.t.forEach(function(t){
            $$('[data-topic-bar]',live).forEach(function(b){
                if(b.dataset.topicBar.split(' ')[0]===t[0].split(' ')[0]){
                    var v=Math.min(96,parseFloat(getComputedStyle(b).getPropertyValue('--v'))+6);
                    b.style.setProperty('--v',v+'%');b.classList.add('bump');setTimeout(function(){b.classList.remove('bump');},900);
                }
            });
        });
    };
    var alertOut=function(text){
        st.alerts++;bell.classList.add('has','ring');bellN.textContent=st.alerts;
        setTimeout(function(){bell.classList.remove('ring');},1100);
        $('span',toast).textContent=text;toast.classList.add('show');
        setTimeout(function(){toast.classList.remove('show');},2800);
    };
    var next=function(){
        if(!feed.length)return;
        var it=feed[idx%feed.length];idx++;
        var el=card(it,false);list.insertBefore(el,list.firstChild);
        while(list.children.length>4)list.removeChild(list.lastChild);
        setTimeout(function(){
            el.classList.add('tagged');
            st.total++;st.n+=it.k==='nps'?1:0;
            if(it.k==='nps'){if(it.s>=9)st.prom++;else if(it.s<=6)st.det++;}
            if(it.m>0)st.pos++;if(it.m<0)st.neg++;
            render();bump(it);
            if(it.alert)setTimeout(function(){alertOut(it.alert);},500);
        },750);
    };
    var loop=function(){clearInterval(timer);timer=setInterval(function(){if(visible&&!document.hidden)next();},2900);};
    render();
    if(reduce){feed.slice(0,3).reverse().forEach(function(it){list.insertBefore(card(it,true),list.firstChild);});}
    else{
        setTimeout(next,900);loop();
        if('IntersectionObserver' in window)new IntersectionObserver(function(e){visible=e[0].isIntersecting;}).observe(live);
    }
}

/* Monthly / yearly price toggle, shared by every plan grid on the page and the Billing forms. */
var cycles=$$('[data-cycle]');
if(cycles.length){
    var setCycle=function(c){
        cycles.forEach(function(b){b.setAttribute('aria-pressed',b.dataset.cycle===c?'true':'false');});
        $$('.price b[data-month]').forEach(function(b){
            var span=$('span',b),v=c==='year'?b.dataset.year:b.dataset.month;
            if(span.textContent===v)return;
            span.classList.remove('flip');void span.offsetWidth;span.classList.add('flip');
            setTimeout(function(){span.textContent=v;},140);
            var note=$('[data-cycle-note]',b.parentNode);
            if(note)note.textContent=c==='year'?'billed $'+fmt(parseFloat(b.dataset.year)*12)+' yearly':'billed monthly';
        });
        $$('[data-cycle-input]').forEach(function(i){i.value=c;});
    };
    cycles.forEach(function(b){b.addEventListener('click',function(){setCycle(b.dataset.cycle);});});
}

/* Pricing: which plan fits? */
var calc=$('[data-plan-calc]');
if(calc){
    var plans=[['Starter',150,3,0],['Growth',2500,10,39],['Scale',15000,30,99]];
    var inputs={};$$('[data-in]',calc).forEach(function(i){inputs[i.dataset.in]=i;});
    var out=function(k,v){var o=$('[data-out="'+k+'"]',calc);if(o)o.textContent=v;};
    var run=function(){
        var v={};for(var k in inputs)v[k]=parseFloat(inputs[k].value);
        out('cust',fmt(v.cust));out('loc',v.loc);out('ask',v.ask+'%');out('rate',v.rate+'%');out('seats',v.seats);
        var n=Math.round(v.cust*v.loc*30*v.ask/100*v.rate/100),pick=null;
        for(var i=0;i<plans.length;i++)if(n<=plans[i][1]&&v.seats<=plans[i][2]){pick=plans[i];break;}
        var nEl=$('[data-calc-n]',calc);nEl.textContent=fmt(n);
        var why=$('[data-calc-why]',calc),plan=$('[data-calc-plan]',calc),price=$('[data-calc-price]',calc);
        if(pick){
            plan.textContent=pick[0];price.textContent=pick[3]?'at $'+pick[3]+' a month':'for free';
            why.textContent=pick[0]==='Starter'?'Up to 150 responses and 3 teammates a month cost nothing.':'Includes '+fmt(pick[1])+' responses and '+pick[2]+' teammates a month, for the whole workspace.';
        }else{
            plan.textContent='Scale';price.textContent='and talk to us';
            why.textContent='That is more than 15,000 responses or 30 teammates a month. Book a demo and we will size a plan with you.';
        }
        var box=$('.calc-out',calc);box.classList.remove('flash');void box.offsetWidth;box.classList.add('flash');
    };
    for(var k in inputs)inputs[k].addEventListener('input',run);
    run();
}

/* Book a demo: the time slots follow the chosen day. */
var demo=$('[data-demo]');
if(demo){
    var slots=$('[data-slots]',demo),tpl=$('template[data-slot-tpl]',demo);
    var fill=function(r){
        var times=[];try{times=JSON.parse(r.dataset.times||'[]');}catch(e){}
        slots.innerHTML='';
        var frag=tpl.content.cloneNode(true),k=0;
        $$('.slot',frag).forEach(function(s){
            if(times.indexOf(s.dataset.t)<0)return;
            s.style.setProperty('--k',k++);
            var inp=$('input',s);if(inp.value===slots.dataset.selected)inp.checked=true;
            slots.appendChild(s);
        });
        if(!k)slots.innerHTML='<p class="small">That day just filled up. Pick another.</p>';
        else if(!$('input:checked',slots))$('input',slots).required=true;
    };
    $$('input[name=demo_day]',demo).forEach(function(r){r.addEventListener('change',function(){fill(r);});});
    var checked=$('input[name=demo_day]:checked',demo);if(checked)fill(checked);
}

/* Guide tools */
$$('[data-tool]').forEach(function(tool){
    var type=tool.dataset.tool,o=function(k){return $('[data-out="'+k+'"]',tool);};
    var setNum=function(el,v){if(!el)return;if(el.textContent!==String(v)){el.textContent=v;el.classList.remove('bump');void el.offsetWidth;el.classList.add('bump');}};
    var num=function(el){var v=parseFloat(el.value);return isNaN(v)||v<0?0:v;};
    var run;
    if(type==='nps'){
        var mode='counts';
        $$('[data-tab]',tool).forEach(function(t){t.addEventListener('click',function(){
            mode=t.dataset.tab;
            $$('[data-tab]',tool).forEach(function(x){x.setAttribute('aria-selected',x===t?'true':'false');});
            $$('[data-pane]',tool).forEach(function(p){p.hidden=p.dataset.pane!==mode;});
            run();
        });});
        run=function(){
            var p=0,a=0,d=0;
            if(mode==='counts'){p=num($('[data-n=p]',tool));a=num($('[data-n=a]',tool));d=num($('[data-n=d]',tool));}
            else{(($('[data-scores]',tool).value||'').match(/\d+/g)||[]).forEach(function(x){x=parseInt(x,10);if(x>10)return;if(x>=9)p++;else if(x>=7)a++;else d++;});}
            var n=p+a+d,nps=n?Math.round((p-d)/n*100):0;
            setNum(o('nps'),n?nps:'–');setGauge($('.gauge',tool),n?nps:0);
            $$('[data-w]',tool).forEach(function(i){var v={p:p,a:a,d:d}[i.dataset.w];i.style.width=(n?v/n*100:0)+'%';});
            o('explain').textContent=n?Math.round(p/n*100)+'% promoters minus '+Math.round(d/n*100)+'% detractors, from '+fmt(n)+' answers.'+(n<50?' With fewer than 50 answers, treat it as a rough guide.':''):'Enter some answers to see the score.';
        };
    }
    if(type==='csat'){
        run=function(){
            var c={},t=0,max=1;
            $$('[data-c]',tool).forEach(function(i){c[i.dataset.c]=num(i);t+=c[i.dataset.c];max=Math.max(max,c[i.dataset.c]);});
            $$('[data-bar]',tool).forEach(function(b){b.style.setProperty('--w',(c[b.dataset.bar]/max*100)+'%');});
            var sat=(c[4]||0)+(c[5]||0),v=t?Math.round(sat/t*100):0,avg=0;
            for(var s=1;s<=5;s++)avg+=s*(c[s]||0);
            setNum(o('csat'),t?v:'–');
            o('explain').textContent=t?fmt(sat)+' of '+fmt(t)+' customers answered 4 or 5. The average score is '+(avg/t).toFixed(2)+' out of 5.':'Enter some answers to see the score.';
        };
    }
    if(type==='sample'){
        run=function(){
            var N=Math.max(1,num($('[data-s=pop]',tool))),e=parseFloat($('[data-s=moe]',tool).value)/100,z=parseFloat($('[data-s=conf]',tool).value);
            var n0=z*z*.25/(e*e),n=Math.ceil(n0/(1+(n0-1)/N)),conf=$('[data-s=conf]',tool).selectedOptions[0].textContent;
            setNum(o('n'),fmt(Math.min(n,N)));
            o('explain').textContent='To be '+conf+' sure a share like "% satisfied" is within ±'+Math.round(e*100)+' points of the truth for '+fmt(N)+' customers. NPS swings about twice as much, so ask for more if you can.';
            var h=Math.min(N,Math.max(1,num($('[data-s=have]',tool)))),fpc=N>1?Math.sqrt((N-h)/(N-1)):0,m=z*Math.sqrt(.25/h)*fpc*100;
            o('have').textContent='With '+fmt(h)+' responses your margin of error is about ±'+m.toFixed(1)+' points.';
        };
    }
    if(type==='reply'){
        run=function(){
            var v={};$$('[data-r]',tool).forEach(function(i){v[i.dataset.r]=i.value.trim();});
            var lines=['Hi '+(v.name||'there')+',','Thank you for telling us about '+(v.what||'your visit')+'. I\'m sorry. That\'s not what we want anyone to experience.'];
            if(v.fix)lines.push(v.fix.replace(/\.?$/,'.')+' You helped us spot it.');
            if(v.offer)lines.push(v.offer);
            lines.push('If anything else comes up, reply to this email. It comes straight to me.');
            lines.push(v.sign||'');
            o('reply').textContent=lines.join('\n\n');
        };
        var copyBtn=$('[data-copy-reply]',tool);
        copyBtn.addEventListener('click',function(){
            var t=o('reply').textContent;
            (navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).catch(function(){var a=document.createElement('textarea');a.value=t;document.body.appendChild(a);a.select();document.execCommand('copy');a.remove();})
            .finally(function(){var old=copyBtn.lastChild.textContent;copyBtn.lastChild.textContent='Copied';setTimeout(function(){copyBtn.lastChild.textContent=old;},1500);});
        });
    }
    if(run){$$('input,select,textarea',tool).forEach(function(i){i.addEventListener('input',run);});run();}
});

/* Reviews: filter by industry. */
var rf=$('[data-review-filter]');
if(rf){
    var btns=$$('button',rf);
    btns.forEach(function(b){b.addEventListener('click',function(){
        btns.forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false');});
        $$('[data-review-list] .quote').forEach(function(q){
            var hide=b.dataset.f!=='all'&&q.dataset.ind!==b.dataset.f;
            q.classList.toggle('hide',hide);
            if(!hide){q.classList.add('in');q.animate&&!reduce&&q.animate([{opacity:0,transform:'translateY(10px)'},{opacity:1,transform:'none'}],{duration:350,easing:'ease-out'});}
        });
    });});
}

/* Passwords: show/hide and a simple strength meter. */
$$('[data-show-pass]').forEach(function(b){
    b.addEventListener('click',function(){
        var i=b.parentNode.querySelector('input');var show=i.type==='password';
        i.type=show?'text':'password';b.setAttribute('aria-label',show?'Hide password':'Show password');
    });
});
$$('input[data-pass],input[data-meter]').forEach(function(i){
    var label=i.closest('label'),bar=label&&$('.meter i',label),txt=label&&$('[data-meter-text]',label);
    if(!bar)return;
    i.addEventListener('input',function(){
        var v=i.value,s=0;
        if(v.length>=10)s++;if(v.length>=14)s++;if(/[A-Z]/.test(v)&&/[a-z]/.test(v))s++;if(/\d/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
        if(v.length<10)s=Math.min(s,1);
        var c=['var(--berry)','var(--berry)','var(--citrus)','var(--citrus)','var(--leaf)','var(--leaf)'][s];
        bar.style.setProperty('--p',(v?Math.max(12,s/5*100):0)+'%');bar.style.setProperty('--c',c);
        if(txt)txt.textContent=!v?'At least 10 characters.':(v.length<10?(10-v.length)+' more characters':['Weak','Weak','Okay','Good','Strong','Very strong'][s]);
    });
});
})();
