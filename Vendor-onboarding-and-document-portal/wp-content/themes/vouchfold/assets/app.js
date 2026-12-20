/* Vouchfold app and vendor portal: live checks, drop zones, signatures, the invite preview and the approval stamp. */
(() => {
'use strict';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

/* Routing numbers carry a check digit: 3·d1 + 7·d2 + d3 + 3·d4 … must be a multiple of 10. */
const routingOk = r => /^\d{9}$/.test(r) && [3, 7, 1, 3, 7, 1, 3, 7, 1].reduce((s, w, i) => s + w * +r[i], 0) % 10 === 0;
const profile = $('[data-portal-profile]');
if (profile) {
    const rin = $('[data-routing-input]', profile), rst = $('[data-routing-state]', profile);
    const country = $('[data-country]', profile);
    const checkRouting = () => {
        const v = rin.value.replace(/\D/g, '');
        rst.className = 'routing-ok';
        if (v.length < 9) { rst.textContent = ''; rin.setCustomValidity(''); return; }
        const ok = routingOk(v);
        rst.classList.add(ok ? 'good' : 'bad');
        rst.textContent = ok ? 'Checks out' : 'Check this number';
        rin.setCustomValidity(ok || country.value !== 'US' ? '' : 'That routing number doesn\'t check out. Look at the nine digits at the bottom left of a check.');
    };
    const syncCountry = () => {
        const us = country.value === 'US';
        $$('[data-us-only]', profile).forEach(el => { el.hidden = !us; });
        rin.required = us && !rin.placeholder;
        checkRouting();
    };
    rin.addEventListener('input', checkRouting);
    country.addEventListener('change', syncCountry);
    syncCountry();
    const a1 = $('[data-acct]', profile), a2 = $('[data-acct2]', profile), msg = $('[data-acct-match]', profile);
    const match = () => {
        const x = a1.value.replace(/\D/g, ''), y = a2.value.replace(/\D/g, '');
        a2.required = !!x || a1.required;
        if (!y) { msg.textContent = ''; a2.setCustomValidity(''); return; }
        const ok = x === y;
        msg.textContent = ok ? 'Numbers match' : 'Numbers don\'t match yet';
        msg.className = ok ? 'good' : 'bad';
        a2.setCustomValidity(ok ? '' : 'The two account numbers don\'t match.');
    };
    a1.addEventListener('input', match); a2.addEventListener('input', match);
}

/* Drop zones: drag a file in or pick one, see its name, catch big files before they upload. */
const sizeLabel = b => b >= 1048576 ? (Math.round(b / 104857.6) / 10) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
$$('[data-dropzone]').forEach(form => {
    const input = $('[data-dz-input]', form), name = $('[data-dz-name]', form), target = $('.dz-target', form);
    const max = +form.dataset.max || 0;
    const ok = /\.(pdf|jpe?g|png|docx|xlsx)$/i;
    const pick = () => {
        const f = input.files[0];
        form.classList.remove('bad', 'has');
        input.setCustomValidity('');
        if (!f) { name.textContent = ''; return; }
        let err = '';
        if (!ok.test(f.name)) err = 'Upload a PDF, a JPG or PNG photo, or a Word or Excel file.';
        else if (max && f.size > max) err = 'That file is ' + sizeLabel(f.size) + '. The limit is ' + sizeLabel(max) + '.';
        name.textContent = err || f.name + ' · ' + sizeLabel(f.size);
        form.classList.add(err ? 'bad' : 'has');
        input.setCustomValidity(err);
    };
    input.addEventListener('change', pick);
    ['dragenter', 'dragover'].forEach(ev => target.addEventListener(ev, e => { e.preventDefault(); form.classList.add('over'); }));
    ['dragleave', 'dragend', 'drop'].forEach(ev => target.addEventListener(ev, () => form.classList.remove('over')));
    target.addEventListener('drop', e => {
        e.preventDefault();
        if (!e.dataTransfer.files.length) return;
        const dt = new DataTransfer();
        dt.items.add(e.dataTransfer.files[0]);
        input.files = dt.files;
        pick();
    });
    form.addEventListener('submit', e => {
        if (!input.files.length || !input.checkValidity()) return;
        form.classList.add('sending');
        const btn = $('[data-dz-submit]', form);
        if (btn) btn.disabled = true;
        if (e.defaultPrevented) { form.classList.remove('sending'); if (btn) btn.disabled = false; }
    });
});

/* Signature: the typed name appears as a signature as you type. */
$$('[data-sign]').forEach(f => {
    const inp = $('[data-sign-name]', f), out = $('[data-sign-preview]', f);
    inp.addEventListener('input', () => {
        out.textContent = inp.value;
        if (!calm) { out.classList.remove('ink'); void out.offsetWidth; out.classList.add('ink'); }
    });
});

/* Invite a vendor: the email preview follows the form. */
const inv = $('[data-invite]');
const card = $('[data-preview]');
if (inv && card) {
    const packets = JSON.parse(card.dataset.preview);
    const outs = k => $$(`[data-pv-out="${k}"]`, card);
    const fall = { company: 'your company', contact: 'there', email: 'the vendor\'s email' };
    const fmtDate = v => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v); return m ? new Date(Date.UTC(+m[1], +m[2] - 1, +m[3])).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', timeZone: 'UTC' }) : ''; };
    const run = () => {
        $$('[data-pv]', inv).forEach(i => {
            const k = i.dataset.pv;
            let v = i.value.trim();
            if (k === 'due') { v = fmtDate(v); $('[data-pv-due-line]', card).hidden = !v; }
            if (k === 'msg') { const m = outs('msg')[0]; m.hidden = !v; m.textContent = v; return; }
            if (k === 'contact') v = v.split(' ')[0];
            outs(k).forEach(o => { o.textContent = v || fall[k] || ''; });
        });
        const p = $('input[name="packet_key"]:checked', inv);
        const list = p ? packets[p.value] || [] : [];
        $('[data-pv-items]', card).innerHTML = '<li>Company and bank details</li>' + list.map(it => `<li>${esc(it.label)}${it.sign ? ' (sign in the portal)' : ''}${it.req ? '' : ' (optional)'}</li>`).join('');
    };
    inv.addEventListener('input', run);
    inv.addEventListener('change', e => { run(); if (e.target.matches('[data-packet]') && !calm) card.animate([{ transform: 'translateY(4px)', opacity: .7 }, { transform: 'none', opacity: 1 }], { duration: 260 }); });
    run();
}

/* Ask for another document: the name field only for "Something else". */
$$('[data-add-item]').forEach(f => {
    const sel = $('[data-item-type]', f);
    const sync = () => $$('[data-custom-only]', f).forEach(el => { el.hidden = sel.value !== 'custom'; });
    sel.addEventListener('change', sync);
    sync();
});

/* Checklist editor: rows light up when switched on. */
$$('[data-pk-row]').forEach(row => {
    const t = $('[data-pk-toggle]', row);
    t.addEventListener('change', () => row.classList.toggle('on', t.checked));
});

/* Team invite: show what the chosen role can do. */
const rolePick = $('[data-role-pick]'), roleOut = $('[data-role-desc-out]');
if (rolePick && roleOut) {
    const sync = () => { roleOut.textContent = rolePick.selectedOptions[0].dataset.roleDesc; };
    rolePick.addEventListener('change', sync);
    sync();
}

/* Review: reject needs a note, approve needs an expiry date when there is one. */
$$('[data-review]').forEach(f => f.addEventListener('submit', e => {
    const which = e.submitter && e.submitter.value;
    const note = $('input[name="review_note"]', f), exp = $('input[name="expires_on"]', f);
    if (which === 'reject' && note.value.trim().length < 4) { e.preventDefault(); note.focus(); note.setCustomValidity('Say what\'s wrong so the vendor can fix it.'); note.reportValidity(); note.addEventListener('input', () => note.setCustomValidity(''), { once: true }); }
    if (which === 'approve' && exp && !exp.value) { e.preventDefault(); exp.focus(); exp.setCustomValidity('Enter the expiry date shown on the document.'); exp.reportValidity(); exp.addEventListener('input', () => exp.setCustomValidity(''), { once: true }); }
}));

/* The approval stamp after a vendor is approved. */
const big = $('[data-big-stamp]');
if (big) {
    if (calm) big.remove();
    else { requestAnimationFrame(() => big.classList.add('go')); setTimeout(() => big.remove(), 2200); }
}

/* The bell gives a small shake when there's something new. */
const bell = $('[data-bell] summary');
if (bell && $('[data-unread]', bell) && !calm) setTimeout(() => bell.classList.add('shake'), 900);

/* App side menu on small screens. */
const sideBtn = $('[data-side-toggle]'), side = $('[data-side]');
if (sideBtn && side) {
    const set = open => { side.classList.toggle('open', open); document.body.classList.toggle('side-open', open); sideBtn.setAttribute('aria-expanded', open); };
    sideBtn.addEventListener('click', () => set(!side.classList.contains('open')));
    document.addEventListener('click', e => { if (side.classList.contains('open') && !side.contains(e.target) && !sideBtn.contains(e.target)) set(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
}

/* Popovers built on <details>: close on outside click or Escape. */
document.addEventListener('click', e => {
    $$('details[open].bell, details[open].row-edit').forEach(d => { if (!d.contains(e.target)) d.open = false; });
});
document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    $$('details[open].bell, details[open].row-edit').forEach(d => { d.open = false; $('summary', d).focus(); });
});
})();
