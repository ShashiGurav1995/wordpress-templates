document.addEventListener('DOMContentLoaded', () => {
    const date = document.getElementById('mm-b-date');
    const time = document.getElementById('mm-b-time');
    if (!date || !time) return;
    const fallback = time.innerHTML;
    date.addEventListener('change', async () => {
        const day = date.value;
        time.innerHTML = fallback;
        if (!day) return;
        const endpoint = new URL(MMC.slots);
        endpoint.searchParams.set('date', day);
        time.replaceChildren(new Option(MMC.loading, ''));
        try {
            const response = await fetch(endpoint);
            if (!response.ok) throw new Error();
            const { slots } = await response.json();
            if (day !== date.value) return;
            const open = slots.filter(slot => slot.available);
            time.replaceChildren(new Option(open.length ? 'Choose a time' : MMC.none, ''));
            open.forEach(slot => time.add(new Option(slot.label, slot.time)));
        } catch {
            if (day === date.value) time.innerHTML = fallback;
        }
    });
});
