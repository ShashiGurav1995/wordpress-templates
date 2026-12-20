/* Tendlark marketing and shared page behaviour. No dependencies. */
(function(){
'use strict';
var d=document,root=d.documentElement;
var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var fine=window.matchMedia('(pointer: fine)').matches;
function $(s,c){return (c||d).querySelector(s);}
function $$(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s));}
function clamp(v,a,b){return Math.max(a,Math.min(b,v));}

/* Header shadow and mobile menu */
var header=$('.header');
if(header){
    var onScroll=function(){header.classList.toggle('scrolled',window.scrollY>8);};
    onScroll();window.addEventListener('scroll',onScroll,{passive:true});
}
var navBtn=$('#nav-toggle'),nav=$('#nav');
if(navBtn&&nav){
    navBtn.addEventListener('click',function(){
        var open=!nav.classList.contains('open');
        nav.classList.toggle('open',open);navBtn.setAttribute('aria-expanded',open);
    });
    d.addEventListener('keydown',function(e){if(e.key==='Escape'&&nav.classList.contains('open')){nav.classList.remove('open');navBtn.setAttribute('aria-expanded','false');navBtn.focus();}});
    $$('a',nav).forEach(function(a){a.addEventListener('click',function(){nav.classList.remove('open');navBtn.setAttribute('aria-expanded','false');});});
}

/* Split headings into words that rise in */
$$('.split').forEach(function(el){
    var i=0;
    (function walk(node){
        Array.prototype.slice.call(node.childNodes).forEach(function(n){
            if(n.nodeType===3){
                var frag=d.createDocumentFragment();
                n.textContent.split(/(\s+)/).forEach(function(part){
                    if(!part)return;
                    if(/^\s+$/.test(part)){frag.appendChild(d.createTextNode(part));return;}
                    var w=d.createElement('span');w.className='w';
                    var s=d.createElement('span');s.textContent=part;s.style.setProperty('--wi',i++);
                    w.appendChild(s);frag.appendChild(w);
                });
                node.replaceChild(frag,n);
            }else if(n.nodeType===1&&!n.classList.contains('w')){walk(n);}
        });
    })(el);
});

/* Reveal on scroll: .reveal, .split, bento tiles, tables */
var revealables=$$('.reveal,.split,.tile,.vs-table,.draw,.anatomy-mock,[data-reveal]');
if('IntersectionObserver' in window&&!reduce){
    var io=new IntersectionObserver(function(entries){
        entries.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});
    },{rootMargin:'0px 0px -8% 0px',threshold:.12});
    revealables.forEach(function(el){io.observe(el);});
}else{
    revealables.forEach(function(el){el.classList.add('in');});
}

/* Rotating words */
$$('.rotator-words').forEach(function(box){
    var words=$$('b',box),k=0;
    if(words.length<2)return;
    words[0].classList.add('on');
    if(reduce)return;
    setInterval(function(){
        if(d.hidden)return;
        var cur=words[k];k=(k+1)%words.length;var next=words[k];
        cur.classList.remove('on');cur.classList.add('out');
        next.classList.remove('out');next.classList.add('on');
        setTimeout(function(){cur.classList.remove('out');},700);
    },2400);
});

/* Counters */
function countUp(el){
    var to=parseFloat(el.getAttribute('data-count'))||0,dec=parseInt(el.getAttribute('data-decimals')||'0',10);
    if(reduce){el.textContent=to.toFixed(dec);return;}
    var t0=null,dur=1400;
    function step(t){
        if(!t0)t0=t;
        var p=clamp((t-t0)/dur,0,1),e=1-Math.pow(1-p,3);
        el.textContent=(to*e).toFixed(dec);
        if(p<1)requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}
var counters=$$('[data-count]');
if('IntersectionObserver' in window){
    var co=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){countUp(e.target);co.unobserve(e.target);}});},{threshold:.5});
    counters.forEach(function(c){co.observe(c);});
}else counters.forEach(function(c){c.textContent=c.getAttribute('data-count');});

/* Hero timeline: patient books on the phone, block lands, a booking is dragged to another practitioner, reminders go out. */
var stage=$('#hero-stage');
if(stage){
    var live=$('[data-live]',stage);
    var steps=['s-tap','s-booked','s-new','s-t1','s-grab','s-move','s-drop','s-t2','s-t3'];
    var timers=[];
    function clear(){timers.forEach(clearTimeout);timers=[];}
    function at(ms,fn){timers.push(setTimeout(fn,ms));}
    function run(){
        clear();
        stage.classList.remove.apply(stage.classList,steps.concat(['s-reset']));
        if(live)live.textContent='23';
        void stage.offsetWidth;
        stage.classList.add('play');
        at(1400,function(){stage.classList.add('s-tap');});
        at(2300,function(){stage.classList.add('s-booked');});
        at(3300,function(){stage.classList.add('s-new','s-t1');if(live)live.textContent='24';});
        at(5200,function(){stage.classList.add('s-grab');});
        at(5800,function(){stage.classList.add('s-move');});
        at(6900,function(){stage.classList.add('s-drop');stage.classList.remove('s-grab');});
        at(7300,function(){stage.classList.add('s-t2');});
        at(8900,function(){stage.classList.add('s-t3');});
        at(12600,function(){stage.classList.add('s-reset');});
        at(13300,function(){stage.classList.remove('play');run();});
    }
    if(reduce){stage.classList.add('play','s-booked','s-new','s-t1');}
    else if('IntersectionObserver' in window){
        var running=false;
        new IntersectionObserver(function(es){
            es.forEach(function(e){
                if(e.isIntersecting&&!running){running=true;run();}
                else if(!e.isIntersecting&&running){running=false;clear();}
            });
        },{threshold:.25}).observe(stage);
    }else run();

    /* Pointer depth on the hero frames */
    if(fine&&!reduce){
        var layers=$$('.depth',stage);
        stage.addEventListener('pointermove',function(e){
            var r=stage.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
            layers.forEach(function(l){var k=parseFloat(l.getAttribute('data-depth'))||10;l.style.transform='rotateY('+(x*k*.6)+'deg) rotateX('+(-y*k*.5)+'deg) translate3d('+(x*k)+'px,'+(y*k)+'px,0)';});
        });
        stage.addEventListener('pointerleave',function(){layers.forEach(function(l){l.style.transform='';});});
    }
}

/* Scroll-linked effects: chaos to calm, workflow progress, parallax */
var scrubs=$$('[data-scrub]'),parallax=$$('[data-speed]'),story=$('.story-steps'),storyBar=$('.story-progress');
var ticking=false;
function frame(){
    ticking=false;
    var vh=window.innerHeight;
    scrubs.forEach(function(el){
        var r=el.getBoundingClientRect();
        var p=clamp((vh*.85-r.top)/(r.height*.9+vh*.25),0,1);
        el.style.setProperty('--p',p.toFixed(3));
    });
    if(!reduce)parallax.forEach(function(el){
        var r=el.getBoundingClientRect();
        if(r.bottom<-200||r.top>vh+200)return;
        var off=(r.top+r.height/2-vh/2)*(parseFloat(el.getAttribute('data-speed'))||0);
        el.style.transform='translate3d(0,'+off.toFixed(1)+'px,0)';
    });
    if(story&&storyBar){
        var sr=story.getBoundingClientRect();
        storyBar.style.setProperty('--sp',clamp((vh/2-sr.top)/sr.height,0,1).toFixed(3));
    }
}
function queue(){if(!ticking){ticking=true;requestAnimationFrame(frame);}}
if(scrubs.length||parallax.length||story){
    window.addEventListener('scroll',queue,{passive:true});window.addEventListener('resize',queue);frame();
}
if(reduce)scrubs.forEach(function(el){el.style.setProperty('--p','1');});

/* Workflow story: the step in the middle of the screen drives the device */
var device=$('.story-device'),storySteps=$$('.story-step');
if(device&&storySteps.length){
    var setStep=function(n){
        device.setAttribute('data-step',n);
        storySteps.forEach(function(s){s.classList.toggle('on',s.getAttribute('data-step')===String(n));});
    };
    setStep(0);
    if('IntersectionObserver' in window){
        var so=new IntersectionObserver(function(es){
            es.forEach(function(e){if(e.isIntersecting)setStep(e.target.getAttribute('data-step'));});
        },{rootMargin:'-45% 0px -45% 0px'});
        storySteps.forEach(function(s){so.observe(s);});
    }
}

/* Spotlight cards and magnetic buttons */
if(fine){
    $$('.spot').forEach(function(el){
        el.addEventListener('pointermove',function(e){
            var r=el.getBoundingClientRect();
            el.style.setProperty('--sx',(e.clientX-r.left)+'px');el.style.setProperty('--sy',(e.clientY-r.top)+'px');
        });
    });
    $$('.btn-primary').forEach(function(b){
        b.addEventListener('pointermove',function(e){
            var r=b.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;
            b.style.setProperty('--mx',x+'px');b.style.setProperty('--my',y+'px');
            if(!reduce&&b.classList.contains('btn-lg'))b.style.transform='translate('+((x-r.width/2)*.12).toFixed(1)+'px,'+((y-r.height/2)*.2).toFixed(1)+'px)';
        });
        b.addEventListener('pointerleave',function(){b.style.transform='';});
    });
}

/* Roles matrix tabs */
$$('.role-tabs').forEach(function(tabs){
    var scope=tabs.closest('section')||d,matrix=$('.matrix[data-active]',scope),buttons=$$('.role-tab',tabs);
    function pick(btn,focus){
        var role=btn.getAttribute('data-role');
        buttons.forEach(function(b){var on=b===btn;b.setAttribute('aria-selected',on);b.tabIndex=on?0:-1;});
        if(matrix)matrix.setAttribute('data-active',role);
        $$('[data-role-note]',scope).forEach(function(n){n.hidden=n.getAttribute('data-role-note')!==role;});
        if(focus)btn.focus();
    }
    buttons.forEach(function(b,i){
        b.tabIndex=b.getAttribute('aria-selected')==='true'?0:-1;
        b.addEventListener('click',function(){pick(b);});
        b.addEventListener('keydown',function(e){
            var k=e.key==='ArrowRight'?1:e.key==='ArrowLeft'?-1:0;
            if(k){e.preventDefault();pick(buttons[(i+k+buttons.length)%buttons.length],true);}
        });
    });
});

/* Monthly / yearly toggle */
$$('[data-cycle]').forEach(function(cycle){
    var opts=$$('[data-cycle-set]',cycle);
    opts.forEach(function(o){
        o.addEventListener('click',function(){
            var c=o.getAttribute('data-cycle-set');
            opts.forEach(function(x){x.setAttribute('aria-pressed',x===o);});
            cycle.classList.toggle('year',c==='year');
            $$('[data-plans]').forEach(function(p){
                if(p.getAttribute('data-showing')===c)return;
                p.setAttribute('data-showing',c);
                $$('.amt[data-month]',p).forEach(function(a){
                    a.classList.remove('roll');void a.offsetWidth;
                    a.textContent=a.getAttribute('data-'+c);
                    if(!reduce)a.classList.add('roll');
                });
            });
            $$('[data-cycle-input]').forEach(function(i){i.value=c;});
        });
    });
});

/* No-show calculator */
$$('[data-calc]').forEach(function(form){
    var money=function(n){return '$'+Math.round(n).toLocaleString('en-US');};
    function update(){
        var v={};
        $$('input[type=range]',form).forEach(function(r){
            v[r.name]=parseFloat(r.value);
            r.style.setProperty('--fill',((r.value-r.min)/(r.max-r.min)*100)+'%');
            var o=$('[data-out="'+r.name+'"]',form);
            if(o)o.textContent=(o.getAttribute('data-prefix')||'')+r.value+(o.getAttribute('data-suffix')||'');
        });
        var lost=v.appts*52/12*(v.rate/100)*v.fee,kept=lost*(v.win/100);
        var l=$('[data-result="lost"]',form),k=$('[data-result="kept"]',form);
        if(l)l.textContent=money(lost);if(k)k.textContent=money(kept);
    }
    form.addEventListener('input',update);update();
});

/* Password reveal and strength */
$$('.pw-toggle').forEach(function(b){
    b.addEventListener('click',function(){
        var i=b.parentNode.querySelector('input');var show=i.type==='password';
        i.type=show?'text':'password';b.setAttribute('aria-label',show?'Hide password':'Show password');b.classList.toggle('on',show);
    });
});
$$('[data-strength]').forEach(function(i){
    var field=i.closest('.field'),meter=field&&$('.meter',field);
    if(!meter)return;
    i.addEventListener('input',function(){
        var v=i.value,s=0;
        if(v.length>=10)s++;if(v.length>=14)s++;if(/[A-Z]/.test(v)&&/[a-z]/.test(v))s++;if(/\d/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
        var colors=['#C2413B','#C2413B','#E0723D','#FFB13D','#13A08A','#0B5C55'];
        meter.firstElementChild.style.setProperty('--w',(v?Math.max(12,s/5*100):0)+'%');
        meter.firstElementChild.style.setProperty('--c',colors[s]);
    });
});

/* Time zone guess for sign-up */
$$('select[data-tz]').forEach(function(sel){
    try{
        var tz=Intl.DateTimeFormat().resolvedOptions().timeZone;
        if(tz&&!sel.dataset.touched&&$$('option',sel).some(function(o){return o.value===tz;}))sel.value=tz;
    }catch(e){}
});

/* Confirmations, auto-submit, copy */
d.addEventListener('submit',function(e){
    var f=e.target,msg=f.getAttribute&&f.getAttribute('data-confirm');
    if(msg&&!window.confirm(msg))e.preventDefault();
},true);
$$('[data-autosubmit]').forEach(function(el){
    el.addEventListener('change',function(){var f=el.form;if(f){if(f.requestSubmit)f.requestSubmit();else f.submit();}});
});
$$('[data-copy]').forEach(function(b){
    b.addEventListener('click',function(){
        var text=b.getAttribute('data-copy'),label=$('span',b),old=label?label.textContent:'';
        var done=function(){if(label){label.textContent='Copied';setTimeout(function(){label.textContent=old;},1600);}};
        if(navigator.clipboard)navigator.clipboard.writeText(text).then(done,function(){window.prompt('Copy this link',text);});
        else window.prompt('Copy this link',text);
    });
});

/* Booking page: choosing a time reveals the details form */
var details=$('#details');
if(details){
    var label=$('[data-picked]',details);
    $$('input[name="slot"]').forEach(function(r){
        r.addEventListener('change',function(){
            if(label)label.textContent=r.getAttribute('data-label')||'this time';
            if(details.hasAttribute('data-hidden')){
                details.removeAttribute('data-hidden');details.classList.add('show');
                var first=$('input:not([type=hidden]):not(.hp input)',details);
                details.scrollIntoView({behavior:reduce?'auto':'smooth',block:'start'});
                if(first)setTimeout(function(){first.focus({preventScroll:true});},reduce?0:450);
            }
            var steps=$$('.book-steps li');
            if(steps.length>=3){steps[1].className='done';steps[2].className='on';}
        });
    });
}
})();
