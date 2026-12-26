document.addEventListener('DOMContentLoaded',()=>{
 const one=s=>document.querySelector(s);
 const search=one('.search input');
 const compact=matchMedia('(max-width:540px)');
 function placeholder(){search.placeholder=compact.matches?'Search courses...':'Search courses, assessments...'}
 compact.addEventListener('change',placeholder);placeholder();
 const menus=document.querySelectorAll('.menus details');
 const toggle=open=>{
   if(!open && !document.body.classList.contains('open'))return;
   document.body.classList.toggle('open',open);
   one('.hamb').setAttribute('aria-expanded',String(open));
   if(open)one('.brand').focus();
   else if(one('#sidebar').contains(document.activeElement))one('.hamb').focus();
 };
 one('.hamb').onclick=()=>toggle(true);
 one('.shade').onclick=()=>toggle(false);
 document.addEventListener('keydown',e=>{
   if(e.key==='Escape'){
     toggle(false);
     menus.forEach(m=>m.open=false);
   }
   if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){
     e.preventDefault();one('.search input').focus();
   }
 });
 document.addEventListener('click',e=>menus.forEach(m=>{if(!m.contains(e.target))m.open=false}));
 const bell=one('.bell');
 if(sessionStorage.getItem('sv-read'))bell.classList.add('read');
 bell.ontoggle=()=>{if(bell.open){bell.classList.add('read');sessionStorage.setItem('sv-read','1')}};
 let timer;
 function toast(msg){
   const node=one('#toast');node.textContent=msg;node.classList.add('show');
   clearTimeout(timer);timer=setTimeout(()=>node.classList.remove('show'),2300);
 }
 document.querySelectorAll('.save').forEach(form=>form.onsubmit=async e=>{
   e.preventDefault();
   const data=new FormData(form), btn=form.querySelector('button');
   data.set('async','1');btn.disabled=true;
   try{
     const res=await fetch(location.href,{method:'POST',body:data});
     const json=await res.json();if(!json.success)throw Error();
     btn.setAttribute('aria-pressed',json.data);
     toast(json.data?'Course saved':'Removed from saved courses');
     if(!json.data&&document.body.classList.contains('sv-saved'))location.reload();
   }catch{toast('Could not save. Refresh and try again.')}
   finally{btn.disabled=false}
 });
 document.querySelectorAll('.print').forEach(btn=>btn.onclick=()=>{
   btn.parentElement.classList.add('printing');window.print();btn.parentElement.classList.remove('printing');
 });
});
