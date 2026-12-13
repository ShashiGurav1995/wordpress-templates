document.addEventListener('DOMContentLoaded', () => {
    const date = document.getElementById('mm_session_date');
    const time = document.getElementById('mm_time_slot');
    if (!date || !time) return;
    const fallback = time.innerHTML;
    date.addEventListener('change', async () => {
        const day = date.value;
        time.innerHTML = fallback;
        if (!day) return;
        const endpoint = new URL(mmcSwap.slotsUrl);
        endpoint.searchParams.set('date', day);
        time.replaceChildren(new Option('Checking times', ''));
        try {
            const response = await fetch(endpoint);
            if (!response.ok) throw new Error();
            const { slots } = await response.json();
            if (day !== date.value) return;
            const open = slots.filter(slot => slot.available);
            time.replaceChildren(new Option(open.length ? 'Choose a time' : 'No times available', ''));
            open.forEach(slot => time.add(new Option(slot.label, slot.time)));
        } catch {
            if (day === date.value) time.innerHTML = fallback;
        }
    });
});

