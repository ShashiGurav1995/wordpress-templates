(()=>{
 const one=s=>document.querySelector(s);
 const menu=one('#menu'),nav=one('#nav'),user=one('#user');
 function showNav(open){
   menu.setAttribute('aria-expanded',String(open));
   nav.classList.toggle('open',open);
 }
 menu.onclick=()=>showNav(!nav.classList.contains('open'));
 document.addEventListener('click',e=>{
   if(!menu.contains(e.target)&&!nav.contains(e.target))showNav(false);
   if(!user.contains(e.target))user.open=false;
 });
 document.addEventListener('keydown',e=>{
   if(e.key==='Escape'){
     if(nav.classList.contains('open'))menu.focus();
     else if(user.open)user.querySelector('summary').focus();
     showNav(false);
     user.open=false;
   }
 });
 let timer;
 function toast(msg){
   const box=one('#toast');box.textContent=msg;box.classList.add('show');
   clearTimeout(timer);timer=setTimeout(()=>box.classList.remove('show'),2200);
 }
 const more=one('#more');
 if(more){
   const results=one('.results .grid');
   const all=[...results.children,...more.content.querySelectorAll('article')];
   const empty=one('.results p')||document.createElement('p');
   if(!empty.textContent){empty.className='box';empty.textContent='No stories match. Try another topic.'}
   const limit=document.body.classList.contains('view-home')?4:all.length;
   document.querySelectorAll('[data-topic]').forEach(link=>link.onclick=e=>{
     if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
     e.preventDefault();
     document.querySelectorAll('[data-topic]').forEach(a=>a.removeAttribute('aria-current'));
     link.setAttribute('aria-current','true');
     const topic=link.dataset.topic;
     const matches=all.filter(el=>!topic||el.dataset.genre===topic).sort((a,b)=>
       Number(a.querySelector('[name=course]').value)-Number(b.querySelector('[name=course]').value));
     results.replaceChildren(...matches.slice(0,limit));
     if(matches.length)empty.remove();else results.after(empty);
     history.replaceState(null,'',link.href.split('#')[0]);
   });
 }
 document.addEventListener('submit',async e=>{
   const form=e.target;
   if(!form.matches('.favorite'))return;
   e.preventDefault();
   const data=new FormData(form),btn=form.querySelector('button');
   btn.disabled=true;data.set('async','1');
   try{
     const res=await fetch(location.href,{method:'POST',body:data});
     const json=await res.json();if(!json.success)throw Error();
     btn.setAttribute('aria-pressed',String(json.data));
     toast(json.data?'Added to favorites':'Removed from favorites');
     if(!json.data&&document.body.classList.contains('view-favorites'))location.reload();
   }catch{toast('Please refresh and try again.')}
   finally{btn.disabled=false}
 });
 const copy=one('.copy'),listen=one('#listen');
 if(copy){
   let size=0;
   one('#resize').onclick=()=>{
     size=(size+1)%3;copy.style.fontSize=['','24px','28px'][size];
     toast(['Regular text','Large text','Extra large text'][size]);
   };
   if('speechSynthesis' in window){
     const synth=window.speechSynthesis;
     listen.hidden=false;
     const label=listen.querySelector('span');
     let speaking=false;
     function reset(){speaking=false;label.textContent='Listen'}
     listen.onclick=()=>{
       if(speaking){synth.cancel();reset();return}
       const voice=new SpeechSynthesisUtterance(copy.innerText);
       voice.lang='en-US';voice.rate=.87;
       voice.onend=reset;
       voice.onerror=e=>{reset();if(!['interrupted','canceled'].includes(e.error))toast('No reading voice available on this device.')};
       label.textContent='Stop';speaking=true;synth.speak(voice);
     };
     window.addEventListener('pagehide',()=>{synth.cancel();reset()});
   }
 }
 const win=one('.win');
 if(win&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
   for(let i=0;i<36;i++){
     let piece=document.createElement('i');piece.className='confetti';
     piece.style.left=Math.random()*100+'%';
     piece.style.animationDelay=Math.random()*.7+'s';
     piece.style.background=['#ffbf26','#14b388','#fa8067','#ba94f2'][i%4];
     win.append(piece);piece.onanimationend=()=>piece.remove();
   }
 }
})();
