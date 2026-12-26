const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
let toastTimer;
function toast(message) {
    const box = $('#toast');
    clearTimeout(toastTimer);
    box.textContent = message;
    box.classList.add('show');
    toastTimer = setTimeout(() => box.classList.remove('show'), 4200);
}
function qrCode(url) {
    const qr = qrcode(0,'M');
    qr.addData(url);
    qr.make();
    return qr.createSvgTag({cellSize:6,margin:12,scalable:true});
}
const toggle = $('.toggle');
function closeMenus() {
    $$('.dropdown').forEach(d => d.open = false);
    toggle?.setAttribute('aria-expanded','false');
}
toggle?.addEventListener('click', () => {
    toggle.setAttribute('aria-expanded',String(toggle.getAttribute('aria-expanded') !== 'true'));
});
document.addEventListener('click', e => {
    if (!e.target.closest('.site-head') || e.target.closest('nav a')) closeMenus();
    $$('.dropdown').forEach(d => { if (!d.contains(e.target)) d.open=false; });
});
document.addEventListener('keydown',e => { if(e.key==='Escape') closeMenus(); });
if ($('#demo-qr')) {
    $('#demo-qr').innerHTML = qrCode(DL.routes.demo);
    const ticket = $('.ticket');
    const button = $('#accept');
    const states = ['New order','Preparing','Ready','Served'];
    const labels = ['Accept order','Mark ready','Mark served','Reset demo'];
    let index = 0;
    button.addEventListener('click', () => {
        index = (index+1)%states.length;
        $('.status',ticket).innerHTML = '<i></i>'+states[index];
        button.firstChild.textContent = labels[index]+' ';
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            ticket.animate([{scale:'1'},{scale:'1.05'},{scale:'1'}],{duration:350});
        }
    });
}
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries=>entries.forEach(entry=>{
        if(entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    }),{rootMargin:'0px 0px 50px 0px'});
    $$('.reveal').forEach(el=>{el.classList.add('waiting'); observer.observe(el);});
}
