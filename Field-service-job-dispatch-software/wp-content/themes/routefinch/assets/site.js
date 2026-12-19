(() => {
'use strict';
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = selector => [...document.querySelectorAll(selector)];
const nav = $('#navigation');
const menuToggle = $('button[aria-controls="navigation"]');
menuToggle?.addEventListener('click', event => {
    event.currentTarget.setAttribute('aria-expanded', nav.classList.toggle('open'));
});
function hideMenus(except) {
    for (const item of $$('nav details')) if (item !== except) item.open = false;
}
document.addEventListener('click', e => {
    hideMenus(e.target.closest('summary')?.parentElement);
    if (!e.target.closest('.mobile, nav summary')) {
        nav?.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
    }
});
document.addEventListener('keydown',e => {
    if (e.key === 'Escape') {
        hideMenus();
        if (nav?.classList.contains('open')) menuToggle.click();
    }
});
const trades = {
    HVAC:['AC repair','Filter replacement','Furnace inspection'],
    Plumbing:['Leak repair','Drain cleaning','Faucet install'],
    Electrical:['Outlet repair','Panel inspection','Light fitting'],
    Landscaping:['Lawn care','Hedge trimming','Tree planting'],
    Cleaning:['Home cleaning','Carpet cleaning','Move-out clean'],
    Handyman:['Door repair','Mount shelves','Drywall patch']
};
function selectTrade() {
    if (!$('#workflow')) return;
    const trade=Object.keys(trades).find(key => '#'+key.toLowerCase() === location.hash);
    if (!trade) return;
    $$('.example-job strong').forEach((el,i) => el.textContent=trades[trade][i]);
    $('#trade-copy').textContent=trade+' · Today’s schedule';
    $('#workflow').scrollIntoView();
}
window.addEventListener('hashchange',selectTrade);
$$('[data-trade]').forEach(a=>a.addEventListener('click',()=>{if(a.hash===location.hash) selectTrade()}));
selectTrade();
$$('[data-step]').forEach((btn,i) => btn.onclick=()=>{
    $$('[data-step]').forEach(b=>b.setAttribute('aria-pressed',b===btn));
    const chip=$('.example-job .status');
    chip.textContent=['Booked','Assigned','Completed'][i];
    chip.classList.toggle('booked', i===0);
    if(!matchMedia('(prefers-reduced-motion: reduce)').matches) chip.animate([{transform:'scale(.8)'},{transform:'scale(1)'}],{duration:300});
});
const dialog=$('#tour');
if(dialog){
    const slides=[
        ['Book a service visit','A customer requests an AC repair through your booking link. Review the time and address before assigning the visit.','Booked','10:00 AM · 284 Oak Street','Assign Alex'],
        ['Send the job to Alex','Alex gets an alert with the visit details. Only the assigned technician and your office can see this job.','Assigned','Alex Rivera · 10:00 AM','Start trip'],
        ['Check progress','Alex marks the job en route from a phone. The dispatch board shows the new status when the office refreshes.','En route','Alex Rivera · 284 Oak Street','Arrive'],
        ['Log the visit','At the address, Alex marks the job on site. The office knows the visit is underway.','On site','Alex Rivera · On location','Complete job'],
        ['Close out the job','The visit moves to completed jobs. Your team can look up the customer, visit time and job notes later.','Completed','Alex Rivera · Visit complete','Finish']
    ];
    let index=0;
    function renderTour(){
        const [title,copy,state,line,action]=slides[index];
        $('#tour-title').textContent=title;
        $('#tour-copy').textContent=copy;
        $('#counter').textContent=(index+1)+' / '+slides.length;
        $('#back').disabled=index===0;
        $('#forward').textContent=action;
        $('.tour-demo').innerHTML='<div class="board"><div class="bar"><h3>AC repair</h3><span class="status">'+state+'</span></div><div class="meta">'+line+'</div></div>';
    }
    $$('[data-tour]').forEach(b=>b.onclick=()=>{index=0;renderTour();dialog.showModal()});
    $('[data-close]').onclick=()=>dialog.close();
    $('#forward').onclick=()=>{if(++index===slides.length)dialog.close();else renderTour()};
    $('#back').onclick=()=>{index--;renderTour()};
}
$$('[data-copy]').forEach(b=>b.onclick=async()=>{
    const input=b.previousElementSibling;
    input.select();
    try {await navigator.clipboard.writeText(input.value); b.textContent='Copied';}
    catch {b.textContent='Select & copy'}
});
$$('[data-confirm]').forEach(form=>form.onsubmit=()=>confirm(form.dataset.confirm));

if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            observer.unobserve(entry.target);
            entry.target.animate(
                [{ opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'none' }],
                { duration: 450, easing: 'ease-out' }
            );
        }
    }, { threshold: 0.1 });
    $$('.steps button, .example, .faq details, .plans article').forEach(el=>observer.observe(el));
}
})();
