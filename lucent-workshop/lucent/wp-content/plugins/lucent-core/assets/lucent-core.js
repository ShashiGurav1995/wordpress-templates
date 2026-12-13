document.addEventListener('DOMContentLoaded', () => {
    const sessions = document.querySelector('.js-lucent-session');
    const seats = document.querySelector('.js-lucent-seats');
    if (!sessions || !seats) return;
    const refresh = () => {
        const left = Number(sessions.selectedOptions[0]?.dataset.left);
        for (const option of seats.options) option.disabled = Number(option.value) > left;
        if (seats.selectedOptions[0]?.disabled) seats.selectedIndex = 0;
    };
    sessions.addEventListener('change', refresh);
    document.querySelectorAll('.js-lucent-pick').forEach(link => {
        link.addEventListener('click', event => {
            const first = [...sessions.options].find(o => o.parentElement.dataset.workshop === link.dataset.workshop && !o.disabled);
            if (!first) return;
            event.preventDefault();
            sessions.value = first.value;
            refresh();
            sessions.focus();
        });
    });
    refresh();
});
