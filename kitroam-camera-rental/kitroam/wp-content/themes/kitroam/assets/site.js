(() => {
    const one = (selector, root = document) => root.querySelector(selector);
    const all = (selector, root = document) => [...root.querySelectorAll(selector)];
    const nav = one('#menu');
    const toggle = one('#hamburger');
    toggle.onclick = () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open'));
    document.addEventListener('click', e => {
        all('details[open]').filter(el => !el.contains(e.target)).forEach(el => el.open = false);
        if (!e.target.closest('.navbar')) {
            nav.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            all('details[open]').forEach(el => el.open = false);
            nav.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
    all('[data-modal]').forEach(btn => btn.onclick = () => {
        const dialog = document.getElementById(btn.dataset.modal);
        const search = one('.searchbar');
        ['gear','city','from','until'].forEach(name => one('[name="'+name+'"]',dialog).value = search.elements[name].value);
        dialog.showModal();
        one('[name=from]',dialog).dispatchEvent(new Event('change'));
    });
    all('dialog').forEach(el => {
        one('[data-close]',el).onclick = () => el.close();
        el.onclick = e => {
            if (e.target === el) {
                const b = el.getBoundingClientRect();
                if (e.clientX < b.left || e.clientX > b.right || e.clientY < b.top || e.clientY > b.bottom) el.close();
            }
        };
    });
    all('form').forEach(form => {
        const {from, until} = form.elements;
        if (!from || !until) return;
        const pop = one('.date-menu', form);
        const output = one('output',form);
        const min = from.min;
        const label = el => el.valueAsDate.toLocaleDateString('en-US',{month:'short',day:'numeric',timeZone:'UTC'});
        function update() {
            until.min = from.value || min;
            if (until.value && until.value < from.value) until.value = '';
            const days = 1 + (until.valueAsNumber - from.valueAsNumber) / 86400000;
            if (pop) one('[data-dates]',form).textContent = days ? label(from)+' – '+label(until) : 'Add dates';
            if (output) output.textContent = days ? days+' day'+(days>1?'s':'')+' × $'+form.dataset.rate+' = $'+(days*form.dataset.rate)+' total' : 'Select dates to see your rental total.';
        }
        from.onchange = until.onchange = update;
        update();
        if (pop) {
            one('[data-clear]',pop).onclick = () => { from.value = until.value = ''; update(); };
            one('[data-done]',pop).onclick = () => {
                if (from.value && !until.value) until.value = from.value;
                update();
                pop.open = false;
            };
        }
        form.addEventListener('submit', e => {
            const booking = e.submitter?.value === 'booking';
            if (e.submitter?.value === 'enquiry') return;
            if ((booking || from.value || until.value) && (!from.value || !until.value)) {
                e.preventDefault();
                if (pop) pop.open = true;
                const field = !from.value ? from : until;
                field.setCustomValidity('Choose a date');
                field.reportValidity();
                field.setCustomValidity('');
            }
        });
    });
    const key = 'kitroam.favorites';
    let saved = [];
    try { saved = JSON.parse(localStorage.getItem(key) || '[]'); } catch {}
    function refresh() {
        all('[data-save]').forEach(button => {
            const active = saved.includes(button.dataset.save);
            button.setAttribute('aria-pressed', active);
            button.setAttribute('aria-label', active ? 'Remove from saved gear' : 'Save gear');
        });
        const favorites = one('#favorites');
        if (favorites) {
            all('[data-gear]', favorites).forEach(el => el.hidden = !saved.includes(el.dataset.gear));
            favorites.hidden = !one('[data-gear]:not([hidden])', favorites);
            one('#none-saved').hidden = !favorites.hidden;
        }
        one('.saved-link').classList.toggle('has-saved',saved.length>0);
    }
    let timer;
    all('[data-save]').forEach(btn => btn.onclick = () => {
        const id = btn.dataset.save;
        const remove = saved.includes(id);
        saved = remove ? saved.filter(v => v !== id) : [...saved,id];
        const toast = one('.toast');
        toast.textContent = remove ? 'Removed from saved gear' : 'Saved on this device';
        try { localStorage.setItem(key, JSON.stringify(saved)); } catch { toast.textContent = 'Device storage unavailable'; }
        refresh();
        toast.classList.add('visible');
        clearTimeout(timer);
        timer = setTimeout(() => toast.classList.remove('visible'),2000);
    });
    refresh();
})();
