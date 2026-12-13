(() => {
    const all = selector => [...document.querySelectorAll(selector)];
    const slides = all('.slide');
    const tabs = all('.dots button');
    let current = 0;
    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.hidden = current !== i;
            tabs[i].setAttribute('aria-pressed', String(current === i));
        });
    }
    tabs.forEach((tab, i) => tab.onclick = () => show(i));
    all('.arrows button').forEach((button, i) => button.onclick = () => show(current + (i ? 1 : -1)));
    const menus = all('.categories details');
    document.addEventListener('click', event => menus.forEach(menu => {
        if (!menu.contains(event.target)) menu.open = false;
    }));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') menus.forEach(menu => menu.open = false);
    });
    const key = 'rovefold.saved.' + document.querySelector('.brand').href;
    let saved = [];
    try { saved = JSON.parse(localStorage.getItem(key) || '[]'); } catch {}
    const buttons = all('.save');
    function refresh() {
        buttons.forEach(button => {
            const card = button.closest('[data-piece]');
            const active = saved.includes(card.dataset.piece);
            button.setAttribute('aria-pressed', String(active));
            if (card.closest('.saved')) card.hidden = !active;
        });
        const empty = document.querySelector('.saved .empty');
        if (empty) empty.hidden = !!document.querySelector('.saved .piece:not([hidden])');
    }
    let timer;
    buttons.forEach(button => button.onclick = () => {
        const id = button.closest('[data-piece]').dataset.piece;
        saved = saved.includes(id) ? saved.filter(x => x !== id) : [...saved, id];
        const toast = document.querySelector('.toast');
        toast.textContent = saved.includes(id) ? 'Saved to your favorites' : 'Removed from saved pieces';
        try { localStorage.setItem(key, JSON.stringify(saved)); } catch { toast.textContent = 'Browser storage unavailable'; }
        toast.hidden = false;
        clearTimeout(timer);
        timer = setTimeout(() => toast.hidden = true, 1800);
        refresh();
    });
    refresh();
    const role = document.querySelector('select[name=role]');
    if (role) {
        role.onchange = () => {
            const fields = document.querySelector('.shop-fields');
            fields.hidden = role.value !== 'seller';
            fields.querySelectorAll('input,textarea').forEach(field => field.disabled = fields.hidden);
        };
        role.onchange();
    }
    const ask = document.querySelector('[data-ask]');
    if (ask) ask.onclick = () => {
        const input = ask.form.elements.message;
        if (!input.value.trim()) {
            input.setCustomValidity('Write a question for the seller.');
            input.reportValidity();
            input.oninput = () => input.setCustomValidity('');
            return;
        }
        const form = document.querySelector('input[value="ask"]').form;
        form.elements.message.value = input.value;
        form.requestSubmit();
    };
})();
