const burger = document.querySelector('.burger');
burger?.addEventListener('click', event => {
    const open = burger.getAttribute('aria-expanded') === 'false';
    burger.setAttribute('aria-expanded', open);
    document.querySelector('nav').classList.toggle('open', open);
    if (open && event.detail === 0) document.querySelector('#menu a')?.focus();
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && burger?.getAttribute('aria-expanded') === 'true') {
        burger.click();
        burger.focus();
    }
});
document.querySelector('nav')?.addEventListener('click', () => {
    if (burger.getAttribute('aria-expanded') === 'true') burger.click();
});

const finder = document.querySelector('.finder');
if (finder) {
    const input = finder.querySelector('input');
    const results = finder.querySelector('#suggestions');
    function suggest(show) {
        const query = input.value.trim().toLowerCase();
        results.querySelectorAll('a').forEach(link => {
            link.style.display = link.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
        results.hidden = !show || !results.querySelector('a:not([style*="none"])');
        input.setAttribute('aria-expanded', String(!results.hidden));
    }
    for (const e of ['focus','input','click']) input.addEventListener(e, () => suggest(true));
    finder.addEventListener('focusout', e => {if (!finder.contains(e.relatedTarget)) suggest(false);});
    finder.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !results.hidden) {
            // Native search clearing would fire input and reopen the suggestions.
            e.preventDefault();
            if (results.contains(e.target)) input.focus();
            suggest(false);
        }
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const links = [...results.querySelectorAll('a')].filter(a => a.style.display !== 'none');
            links[(links.indexOf(document.activeElement)+1)%links.length]?.focus();
        }
    });
}

// A short fingerpicking exercise. A filtered delay loop models a vibrating string.
const sample = document.querySelector('.sample');
let audio, timer;
function stopSample(){
    clearTimeout(timer);
    audio?.close();
    audio = null;
    sample.setAttribute('aria-pressed','false');
    sample.setAttribute('aria-label','Play acoustic guitar sample');
    sample.querySelector('small').textContent = 'Lesson preview';
}
sample?.addEventListener('click', () => {
    if (audio) return stopSample();
    audio = new AudioContext();
    sample.setAttribute('aria-pressed','true');
    sample.setAttribute('aria-label','Stop acoustic guitar sample');
    sample.querySelector('small').textContent = 'E minor picking';
    const rate = audio.sampleRate;
    const notes = [82.41,196,246.94,329.63,123.47,196,246.94,329.63];
    [...notes,...notes].forEach((freq,i) => {
        const buf = audio.createBuffer(1,rate*2,rate);
        const data = buf.getChannelData(0);
        const len = Math.round(rate/freq - .5);
        for(let j=0;j<len;j++) data[j]=(Math.random()-.5)*.75;
        for(let j=len;j<data.length;j++) data[j]=.496*(data[j-len]+(data[j-len-1]||0));
        const voice = audio.createBufferSource();
        const filter = audio.createBiquadFilter();
        filter.frequency.value=1600;
        voice.buffer=buf;
        voice.connect(filter).connect(audio.destination);
        voice.start(audio.currentTime + i*.48);
    });
    timer = setTimeout(stopSample,9200);
});
document.querySelectorAll('[data-day]').forEach(btn=>btn.addEventListener('click',()=>{
    document.querySelectorAll('[data-day]').forEach(b=>b.setAttribute('aria-pressed',String(b===btn)));
    document.querySelectorAll('[data-slots]').forEach(group=>{
        group.hidden=group.dataset.slots!==btn.dataset.day;
        group.querySelectorAll('input').forEach(input=>input.disabled=group.hidden);
    });
}));
if('IntersectionObserver' in window){
    const observer = new IntersectionObserver(entries=>entries.forEach(entry=>{
        if(entry.isIntersecting){entry.target.classList.add('revealed');observer.unobserve(entry.target);}
    }),{threshold:.06});
    document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
}
