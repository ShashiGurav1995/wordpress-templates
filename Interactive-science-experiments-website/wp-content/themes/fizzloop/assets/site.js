(() => {
    const get = s => document.querySelector(s);
    const burger = get('.burger');
    const subjects = get('#subjects');
    const toggle = get('.dropdown button');
    function closeTopics(){
        if (!toggle) return;
        subjects.hidden = true;
        toggle.setAttribute('aria-expanded','false');
    }
    toggle?.addEventListener('click',()=>{
        subjects.hidden = !subjects.hidden;
        toggle.setAttribute('aria-expanded',String(!subjects.hidden));
    });
    document.addEventListener('click',e=>{
        if(!e.target.closest('.dropdown')) closeTopics();
    });
    document.addEventListener('keydown',e=>{
        if(e.key==='Escape') {
            closeTopics();
            if(get('nav.open')) {
                burger.click();
                burger.focus();
            } else if (subjects?.contains(document.activeElement)) toggle.focus();
        }
    });
    burger?.addEventListener('click',event=>{
        const open = get('nav').classList.toggle('open');
        burger.setAttribute('aria-expanded',String(open));
        if(open && event.detail===0) get('nav button, nav a')?.focus();
    });
    const guide = get('#guide');
    get('[data-guide]')?.addEventListener('click',()=>guide.showModal());
    get('#guide .close')?.addEventListener('click',()=>guide.close());
    guide?.addEventListener('click',e=>{if(e.target===guide) guide.close();});

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries=>{
            for(const entry of entries) if(entry.isIntersecting){
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        },{threshold:.06});
        document.querySelectorAll('.reveal').forEach(section=>observer.observe(section));
    }

    async function submit(data){
        const res=await fetch(Fizzloop.ajax,{method:'POST',body:new URLSearchParams({
            action:'fz_learn',nonce:Fizzloop.nonce,...data
        })});
        const result=await res.json();
        if(!result.success) throw new Error(result.data || 'Reload this page and try again.');
        return result.data;
    }
    let timer;
    function announce(text){
        clearTimeout(timer);
        get('#flash').textContent=text;
        timer=setTimeout(()=>get('#flash').textContent='',2400);
    }
    document.querySelectorAll('button.save').forEach(button=>button.addEventListener('click',async()=>{
        button.disabled=true;
        try {
            const save=button.getAttribute('aria-pressed')!=='true';
            const result=await submit({lab:button.dataset.id,op:'save',value:save?'1':'0'});
            button.setAttribute('aria-pressed',String(result.saved));
            button.setAttribute('aria-label',result.saved?'Remove saved lab':'Save lab');
            announce(result.saved?'Saved to My lab':'Removed from saved labs');
            if(!result.saved && button.closest('#saved-list')){
                button.closest('article').remove();
                if(!get('#saved-list article')) get('#saved-list').textContent='No saved labs yet.';
            }
        } catch(err){announce(err.message);}
        finally{button.disabled=false;}
    }));
    document.querySelectorAll('form.quiz').forEach(form=>form.addEventListener('submit',async e=>{
        e.preventDefault();
        const button=form.querySelector('button');
        const feedback=form.querySelector('.feedback');
        button.disabled=true;
        try {
            const result=await submit({lab:form.dataset.id,op:form.dataset.op,answer:new FormData(form).get('answer')});
            feedback.classList.toggle('error',!result.correct);
            feedback.textContent=result.message;
            if(result.correct) form.querySelector('.done').textContent='Passed';
        } catch(err){feedback.textContent=err.message;}
        finally{button.disabled=false;}
    }));
})();
