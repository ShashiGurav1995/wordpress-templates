(() => {
    const $ = selector => document.querySelector(selector);
    const $$ = selector => [...document.querySelectorAll(selector)];
    function toggle(button, active) {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        button.setAttribute('aria-expanded', String(active));
        if (panel.id === 'primary') panel.classList.toggle('open', active);
        else panel.hidden = !active;
    }
    const menus = [$('#hamburger'), $('#toggle-courses')];
    menus.forEach(btn => btn.addEventListener('click', () => toggle(btn, btn.getAttribute('aria-expanded') !== 'true')));
    document.addEventListener('click', e => {
        if (!e.target.closest('.dropdown')) toggle(menus[1], false);
        if (!e.target.closest('.nav')) toggle(menus[0], false);
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') menus.forEach(btn => toggle(btn, false));
    });
    const notify = text => {
        const toast = $('#toast');
        toast.hidden = false;
        toast.textContent = text;
        clearTimeout(notify.timeout);
        notify.timeout = setTimeout(() => toast.hidden = true, 3400);
    };
    async function post(action, data) {
        const r = await fetch(loopmunk.ajax, {
            method:'POST', body:new URLSearchParams({ action, nonce:loopmunk.nonce, ...data })
        });
        const result = await r.json();
        if (!result.success) throw Error(result.data || 'Refresh the page and try again.');
        return result.data;
    }
    $$('[data-save]').forEach(btn => btn.addEventListener('click', async () => {
        if (!loopmunk.member) {
            location.assign(loopmunk.signup+'?save='+btn.dataset.save);
            return;
        }
        btn.disabled = true;
        try {
            const saved = await post('lm_save',{course:btn.dataset.save});
            $$('[data-save="'+btn.dataset.save+'"]').forEach(other => other.setAttribute('aria-pressed', String(saved)));
            notify(saved ? 'Course saved to My learning.' : 'Course removed from saved courses.');
            if ($('#saved')) {
                const existing = $('#saved [data-save="'+btn.dataset.save+'"]');
                if (saved && !existing) {
                    const copy = btn.closest('.card').cloneNode(true);
                    copy.querySelector('[data-save]').addEventListener('click', () => btn.click());
                    $('#saved').append(copy);
                } else if (!saved) existing?.closest('.card').remove();
                $('#no-saved').hidden = Boolean($('#saved .card'));
            }
        } catch (e) {notify(e.message)}
        btn.disabled = false;
    }));
    const filters = $$('.filters input, .filters select');
    function filter() {
        const items = $$('[data-topic]');
        const query = $('#find').value.trim().toLowerCase();
        items.forEach(item => {
            const rows = [...item.querySelectorAll('.lesson-row')];
            const courseMatch = item.querySelector('h3').textContent.toLowerCase().includes(query);
            rows.forEach(row => row.hidden = !courseMatch && !row.textContent.toLowerCase().includes(query));
            item.hidden = !((courseMatch || rows.some(row => !row.hidden))
                && (!$('#topic').value || item.dataset.topic === $('#topic').value)
                && (!$('#access').value || item.dataset.access === $('#access').value));
        });
        $('#no-results').hidden = items.some(item => !item.hidden);
    }
    filters.forEach(el => el.addEventListener('input',filter));
    $('#reset')?.addEventListener('click',() => {filters.forEach(el => el.value = '');filter()});
    const form = $('#answer');
    form?.addEventListener('submit', async event => {
        event.preventDefault();
        const btn = $('#check');
        const answer = new FormData(form).get('answer');
        if (!answer.trim()) return;
        btn.disabled = true;
        try {
            const result = await post('lm_mark', {answer, lesson:form.dataset.id});
            $('#feedback').hidden = false;
            $('#feedback').classList.toggle('success', result.correct);
            $('#feedback strong').textContent = result.correct ? 'Correct! Well done.' : 'Try again';
            $('#feedback p').textContent = result.message;
            if (result.correct) {
                btn.hidden = true;
                $('#next').hidden = false;
                $('#next').focus({preventScroll:true});
                $$('#answer input').forEach(input => input.disabled = true);
                $('.selected')?.classList.add('passed');
                const bar = $('.bar span');
                if (bar) {
                    bar.style.width = form.dataset.percent+'%';
                    $('.bar + small').textContent = form.dataset.progress;
                }
                if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    for (let n=0;n<14;n++) {
                        const bit = document.createElement('i');
                        bit.className='confetti';
                        bit.style.backgroundColor=['#f3b415','#2360ee','#0cbb80','#965fee'][n%4];
                        $('#feedback').append(bit);
                        bit.animate([{transform:'translate(0,0)'},{transform:'translate('+ (Math.random()*260-130)+'px,-'+ (Math.random()*110+28)+'px) rotate(200deg)',opacity:0}],{duration:680+Math.random()*380,easing:'ease-out'}).onfinish=()=>bit.remove();
                    }
                }
            }
            $('#feedback').scrollIntoView({block:'nearest'});
        } catch (e) {notify(e.message)}
        btn.disabled = false;
    });
})();
