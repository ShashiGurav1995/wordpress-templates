/* Chalkmoth front end. Everything works without it; this adds the hero demo, filters that apply on change,
 * the pricing calculator and the question preview in the teacher studio. */
(function(){
  'use strict';
  document.documentElement.classList.add('js');
  var $=function(s,r){return (r||document).querySelector(s)};
  var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};

  // Mobile menu
  var toggle=$('.menu-toggle'),nav=$('#site-nav');
  if(toggle&&nav){
    toggle.addEventListener('click',function(){
      var open=nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded',open?'true':'false');
    });
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&nav.classList.contains('is-open')){nav.classList.remove('is-open');toggle.setAttribute('aria-expanded','false');toggle.focus();}});
  }

  // Toasts: dismiss, and let success messages fade on their own
  $$('.toast').forEach(function(t){
    var close=function(){t.classList.add('is-out');setTimeout(function(){t.remove()},320)};
    var x=$('.toast-x',t);if(x)x.addEventListener('click',close);
    if(!t.classList.contains('toast-error'))setTimeout(close,6000);
  });
  if(window.history&&location.search.indexOf('done=')>-1){
    var u=new URL(location.href);u.searchParams.delete('done');history.replaceState(null,'',u.pathname+u.search+u.hash);
  }

  // Hero demo question
  var demo=$('[data-demo]');
  if(demo){
    var note=$('.demo-note',demo);
    $$('.demo-options button',demo).forEach(function(b){
      b.addEventListener('click',function(){
        if(demo.classList.contains('is-right'))return;
        if(b.getAttribute('data-ok')==='1'){
          b.classList.add('is-right');demo.classList.add('is-right');
          b.setAttribute('aria-pressed','true');
          note.textContent='Correct. 1/2 splits the line into two equal parts. Real worksheets save this mark to your desk.';
        }else{
          b.classList.remove('is-wrong');void b.offsetWidth;b.classList.add('is-wrong');
          note.textContent='Not quite. Hint: the halfway point splits the line into two equal parts.';
        }
      });
    });
  }

  // Catalogue filters apply as soon as they change
  $$('form[data-autosubmit]').forEach(function(f){
    f.addEventListener('change',function(e){if(e.target.name!=='find')f.submit();});
  });

  // Print, confirm and focus helpers
  $$('[data-print]').forEach(function(b){b.addEventListener('click',function(){window.print()})});
  $$('[data-confirm]').forEach(function(b){b.addEventListener('click',function(e){if(!confirm(b.getAttribute('data-confirm')))e.preventDefault();});});
  if(location.hash==='#result'){var r=$('#result');if(r)r.focus({preventScroll:false});}

  // Pricing: single units against the Classroom Pass
  var calc=$('[data-calc]');
  if(calc){
    var avg=+calc.getAttribute('data-avg'),pass=+calc.getAttribute('data-pass');
    var range=$('input[type=range]',calc),out=$('output',calc),fill=$('[data-single]',calc),val=$('[data-single-v]',calc),pbar=$('[data-pass-bar]',calc),say=$('[data-say]',calc);
    var money=function(c){return '$'+(c/100).toFixed(c%100?2:0)};
    var last='';
    var draw=function(){
      var n=+range.value,single=n*avg,max=Math.max(single,pass)*1.1;
      out.textContent=n;val.textContent=money(single);
      fill.style.width=(100*single/max)+'%';pbar.style.width=(100*pass/max)+'%';
      var text=single>pass?'The pass saves you '+money(single-pass):(single===pass?'Same price either way':'Single units save you '+money(pass-single));
      if(text!==last){say.textContent=text;say.classList.remove('bump');void say.offsetWidth;say.classList.add('bump');last=text;}
    };
    range.addEventListener('input',draw);draw();
  }

  // Studio: preview questions as the teacher types them
  var area=$('[data-qpreview]'),prev=$('[data-qpreview-out]');
  if(area&&prev){
    var parse=function(text){
      var out=[],cur=null;
      text.split(/\r?\n/).forEach(function(line){
        line=line.trim();if(!line)return;
        var m=line[0],body=line.slice(1).trim();
        if(m==='?'){if(cur)out.push(cur);cur={q:body,t:'',o:[],a:''};return;}
        if(!cur)return;
        if(m==='*'||m==='+'){cur.t='choice';cur.o.push(body);if(m==='+')cur.a=body;}
        else if(m==='='){cur.t='blank';cur.a=body;}
        else if(m==='~'){cur.t='response';}
        else cur.q+=' '+line;
      });
      if(cur)out.push(cur);return out;
    };
    var render=function(){
      prev.innerHTML='';
      parse(area.value).forEach(function(q,i){
        var p=document.createElement('p'),ok=(q.t==='choice'&&q.o.length>1&&q.a)||(q.t==='blank'&&q.a)||q.t==='response';
        p.className=ok?'':'bad';
        var kind={choice:'choice, answer: '+q.a,blank:'fill-in, accepts: '+q.a,response:'written answer, you mark it'}[q.t]||'';
        p.textContent=(i+1)+'. '+q.q+(ok?'  ('+kind+')':'  (needs choices with a + answer, an = answer, or ~)');
        prev.appendChild(p);
      });
    };
    area.addEventListener('input',render);render();
  }
})();
