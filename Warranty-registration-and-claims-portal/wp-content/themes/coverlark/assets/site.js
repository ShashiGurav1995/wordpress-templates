(()=>{
'use strict';
const $=s=>document.querySelector(s), all=s=>document.querySelectorAll(s);
const nav=$('#links'), toggle=$('.hamburger');
function collapse(){
  nav.classList.remove('open');
  toggle.setAttribute('aria-expanded','false');
  all('#links details').forEach(d=>d.open=false);
}
if(nav){
  toggle.onclick=()=>{
    const open=nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded',String(open));
  };
  document.addEventListener('click',e=>{
    if(toggle.contains(e.target))return;
    if(!nav.contains(e.target)||e.target.closest('a')) collapse();
    else all('#links details').forEach(d=>{if(!d.contains(e.target))d.open=false});
  });
  document.addEventListener('keydown',e=>{if(e.key==='Escape')collapse()});
  const tour=$('#tour'), form=$('#demo');
  let stage,issue;
  function show(n){
    stage=n;
    $('#step').textContent=n===3?'Complete':(n+1)+' of 3';
    $('#tour-title').textContent=['Register a product','Submit a claim','Review the claim','Claim approved'][n];
    form.hidden=n===3;
    $('#finish').hidden=n!==3;
    $('#next').textContent=['Register warranty','Submit claim','Approve claim',''][n];
    const region=$('#demo-content');
    region.innerHTML=[
      '<p>Start with a customer’s purchase. Register these headphones for two years of warranty coverage.</p>',
      '<label>What went wrong?<input name="issue" required maxlength="160" value="The left earcup stopped working."></label>',
      '<p>Coverage verified · 2 years remaining</p><p><b>Customer report</b></p><p style="overflow-wrap:anywhere"></p>',
      ''
    ][n];
    if(n===2)region.lastElementChild.textContent=issue;
    if(n>0)(n===3?$("#again"):$('#next')).focus({preventScroll:true});
  }
  all('[data-tour]').forEach(b=>b.onclick=e=>{e.preventDefault();show(0);tour.showModal()});
  $('.close').onclick=()=>tour.close();
  $('#again').onclick=()=>show(0);
  form.onsubmit=e=>{e.preventDefault();if(stage===1) issue=form.elements.issue.value;show(stage+1)};
}
all('form[data-confirm]').forEach(f=>f.onsubmit=()=>confirm(f.dataset.confirm));
all('[data-copy]').forEach(b=>b.onclick=async()=>{
  const input=b.previousElementSibling;
  input.select();
  try{await navigator.clipboard.writeText(input.value);b.textContent='Copied'}catch{b.textContent='Select and copy'}
});
const search=$('#find'), filter=$('#filter');
function find(){
  let matches=0;
  all('[data-row]').forEach(r=>{
    r.hidden=!(r.textContent.toLowerCase().includes(search.value.toLowerCase().trim())&&(!filter.value||r.dataset.row===filter.value));
    if(!r.hidden)matches++;
  });
  $('#no-results').hidden=matches>0;
}
if(search){search.oninput=find;filter.onchange=find;find()}
if('IntersectionObserver' in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
  const obs=new IntersectionObserver(items=>items.forEach(i=>{
    if(i.isIntersecting){
      i.target.animate([{opacity:.25,transform:'translateY(25px)'},{opacity:1,transform:'none'}],{duration:550,easing:'ease-out'});
      obs.unobserve(i.target);
    }
  }));
  all('.reveal').forEach(el=>obs.observe(el));
}
})();
