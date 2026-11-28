document.addEventListener('DOMContentLoaded',function(){
/* Header search panel */
var st=document.querySelector('.search-toggle'),sp=document.getElementById('site-search');
if(st&&sp){
	var setOpen=function(open){sp.hidden=!open;st.setAttribute('aria-expanded',open?'true':'false');document.body.classList.toggle('search-open',open);if(open){var i=sp.querySelector('input[type=search]');if(i)setTimeout(function(){i.focus();},30);}};
	st.addEventListener('click',function(){setOpen(sp.hidden);});
	document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!sp.hidden){setOpen(false);st.focus();}});
}
if(window.matchMedia('(prefers-reduced-motion: reduce)').matches||!('IntersectionObserver' in window))return;
/* Scroll reveals. Inline styles are dropped afterwards so the CSS hover lifts still work. */
var observer=new IntersectionObserver(function(entries){entries.forEach(function(e){if(e.isIntersecting){var t=e.target;t.classList.add('is-revealed');t.style.opacity='1';t.style.transform='none';observer.unobserve(t);setTimeout(function(){t.style.removeProperty('opacity');t.style.removeProperty('transform');t.style.removeProperty('transition');},1000);}});},{threshold:.14});
document.querySelectorAll('.section-head,.product-card,.review,.journal-card,.llp-card,.concierge-steps li,.page-intro,.post-card').forEach(function(el,i){var d=((i%4)*0.07).toFixed(2)+'s';el.style.opacity='0';el.style.transform='translateY(30px) rotate('+(i%2?1:-1)+'deg)';el.style.transition='opacity .7s ease '+d+',transform .7s cubic-bezier(.2,.8,.2,1) '+d;observer.observe(el);});
});
