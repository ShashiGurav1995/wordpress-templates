const $=(selector,parent=document)=>parent.querySelector(selector);
const $$=(selector,parent=document)=>[...parent.querySelectorAll(selector)];
let timer;
function notify(message){
    $('#notice').textContent=message;
    $('#notice').classList.add('show');
    clearTimeout(timer);
    timer=setTimeout(()=>$('#notice').classList.remove('show'),4800);
}
async function api(op,data={}){
    const res=await fetch(PIP.endpoint,{method:'POST',body:new URLSearchParams({...data,op,action:'bolipip',nonce:PIP.nonce})});
    const json=await res.json();
    if(!json.success)throw Error(json.data||'Reload the page and try again.');
    return json.data;
}
function bind(form,fn){
    form.addEventListener('submit',async e=>{
        e.preventDefault();
        const button=$('button:not([type=button])',form);
        if(button.disabled)return;
        button.disabled=true;
        const error=$('.error',form);
        error.textContent='';
        try{await fn(Object.fromEntries(new FormData(form)));}
        catch(e){error.textContent=e.message;error.scrollIntoView({block:'center'});}
        finally{button.disabled=false;}
    });
}
const toggle=$('.nav-toggle');
const dropdown=$('.dropdown');
toggle.onclick=()=>toggle.setAttribute('aria-expanded',String(toggle.getAttribute('aria-expanded')!=='true'));
function closeNav(){
    dropdown.open=false;
    toggle.setAttribute('aria-expanded','false');
}
document.addEventListener('click',e=>{
    if(!e.target.closest('.top')||e.target.closest('nav a'))closeNav();
    if(!dropdown.contains(e.target))dropdown.open=false;
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeNav();});
const track=$('.track');
if(track){
    $$('[data-dir]').forEach(btn=>btn.onclick=()=>{
        const end=track.scrollWidth-track.clientWidth;
        const dir=Number(btn.dataset.dir);
        const step=track.children[1]?track.children[1].offsetLeft-track.children[0].offsetLeft:0;
        if(dir===1&&track.scrollLeft>=end-2)track.scrollTo({left:0});
        else if(dir===-1&&track.scrollLeft<=2)track.scrollTo({left:end});
        else track.scrollBy({left:dir*step*2});
    });
    if(track.scrollWidth<=track.clientWidth)$$('[data-dir]').forEach(b=>b.hidden=true);
}
if('IntersectionObserver' in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
    const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{
        if(entry.isIntersecting){entry.target.classList.remove('pending');observer.unobserve(entry.target);}
    }),{rootMargin:'0px 0px 45px'});
    $$('.reveal').forEach(el=>{el.classList.add('pending');observer.observe(el);});
}
if($('#search'))$('#search').oninput=e=>{
    const q=e.target.value.trim().toLowerCase();
    $$('[data-match]').forEach(el=>el.hidden=!el.dataset.match.toLowerCase().includes(q));
    $('#no-results').hidden=!!$('[data-match]:not([hidden])');
};
let audio;
function speak(button){
    if(!window.speechSynthesis){notify('Use the written pronunciation guide on this device.');return;}
    const lang=button.dataset.lang;
    const voice=speechSynthesis.getVoices().find(v=>v.lang.split(/[-_]/)[0]===lang);
    if(!voice){notify('No matching voice on this device. Follow the written pronunciation guide.');return;}
    const utterance=new SpeechSynthesisUtterance(button.dataset.speech);
    utterance.voice=voice;utterance.lang=voice.lang;utterance.rate=.83;
    utterance.onend=utterance.onerror=()=>button.classList.remove('playing');
    button.classList.add('playing');speechSynthesis.speak(utterance);
}
if(window.speechSynthesis&&$('.speaker'))speechSynthesis.getVoices();
$$('.speaker').forEach(button=>button.onclick=()=>{
    audio?.pause();window.speechSynthesis?.cancel();
    $$('.playing').forEach(b=>b.classList.remove('playing'));
    if(!button.dataset.audio){speak(button);return;}
    audio=new Audio(button.dataset.audio);button.classList.add('playing');
    audio.onended=()=>button.classList.remove('playing');
    audio.play().catch(()=>{button.classList.remove('playing');speak(button);});
});
const pendingKey='bolipipQuiz';
const quiz=$('#quiz');
if(quiz){
    const study=$('#study'),result=$('#result');
    $('#take').onclick=()=>{study.hidden=true;quiz.hidden=false;quiz.scrollIntoView({block:'start'});};
    $('#review').onclick=()=>{quiz.hidden=true;study.hidden=false;result.hidden=true;study.scrollIntoView();};
    $('#retry').onclick=()=>{
        quiz.reset();result.hidden=true;
        $$('fieldset',quiz).forEach(field=>{field.disabled=false;field.classList.remove('correct','wrong');});
        $$('[data-feedback]').forEach(p=>p.textContent='');
        $('button[type=submit]',quiz).hidden=false;
        quiz.scrollIntoView();
    };
    bind(quiz,async values=>{
        const grade=await api('grade',values);
        if(!grade.saved){try{sessionStorage.setItem(pendingKey,JSON.stringify(values));}catch{}}
        grade.results.forEach((item,i)=>{
            const feedback=$('[data-feedback="'+i+'"]');
            const field=feedback.closest('fieldset');
            field.disabled=true;
            field.classList.add(item.right?'correct':'wrong');
            feedback.textContent=item.right?'Correct!':'Answer: '+item.meaning;
        });
        $('button[type=submit]',quiz).hidden=true;
        const pass=grade.score>=2;
        $('h2',result).textContent=grade.score+'/3 · '+(pass?'Lesson complete!':'Keep practising');
        $('.next',result).hidden=!pass;
        $('#result-copy').textContent=(pass?'Great work. ':'Get at least two right to complete this lesson. ')+(grade.saved?'Your best score is saved.':'');
        result.hidden=false;$('h2',result).focus({preventScroll:true});result.scrollIntoView({block:'center'});
    });
}
if($('#account'))bind($('#account'),async data=>{
    await api(PIP.page,data);
    const next=new URLSearchParams(location.search).get('next');
    location.assign(PIP.routes[['studio','pricing'].includes(next)?next:'my-learning']);
});
if(PIP.logged&&PIP.page==='my-learning'){
    const pending=sessionStorage.getItem(pendingKey);
    if(pending)api('grade',JSON.parse(pending)).then(()=>{
        sessionStorage.removeItem(pendingKey);location.reload();
    }).catch(e=>{sessionStorage.removeItem(pendingKey);notify(e.message);});
}
$$('[data-payment]').forEach(button=>button.onclick=async()=>{
    button.disabled=true;
    try{const res=await api(button.dataset.payment);location.assign(res?.url||PIP.routes['my-learning']);}
    catch(e){notify(e.message);button.disabled=false;}
});
