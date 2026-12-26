/* Try a card on the home page, deal your own, and see the daily load. */
(function () {
	var d = document, t = d.querySelector('[data-try]');
	if (t) {
		var cards = JSON.parse(t.dataset.try), S = JSON.parse(t.dataset.str), big = t.querySelector('[data-card]'), f = t.querySelector('[data-f]'), b = t.querySelector('[data-b]'), acts = t.querySelector('[data-acts]'), say = t.querySelector('[data-say]'), i = 0, boxes = [1, 1, 2, 2, 3, 4, 5], open = false, busy = false;
		var mk = function (text, k, fn) { var x = d.createElement('button'); x.type = 'button'; x.textContent = text; x.setAttribute('data-' + k, ''); x.addEventListener('click', fn); return x; };
		var front = function (focus) { open = false; big.classList.remove('is-flipped'); f.textContent = cards[i][0]; b.textContent = cards[i][1]; f.removeAttribute('aria-hidden'); b.setAttribute('aria-hidden', 'true'); acts.replaceChildren(mk(S.flip, 'flip', flip)); if (focus) { acts.firstChild.focus({ preventScroll: true }); } };
		var flip = function () { if (open || busy) { return; } open = true; big.classList.add('is-flipped'); f.setAttribute('aria-hidden', 'true'); b.removeAttribute('aria-hidden'); say.textContent = cards[i][1]; acts.replaceChildren(mk(S.no, 'no', function () { mark(false); }), mk(S.yes, 'yes', function () { mark(true); })); acts.lastChild.focus({ preventScroll: true }); };
		var tally = function () { t.querySelectorAll('[data-tin]').forEach(function (li) { li.querySelector('[data-n]').textContent = boxes.filter(function (x) { return x === +li.dataset.tin; }).length; }); };
		var mark = function (ok) {
			if (busy) { return; } boxes[i] = ok ? Math.min(5, boxes[i] + 1) : 1; var tin = t.querySelector('[data-tin="' + boxes[i] + '"]'), A = big.getBoundingClientRect(), T = tin.getBoundingClientRect(); say.textContent = ok ? S.up.replace('%', boxes[i]) : S.down;
			var after = function () { tally(); tin.classList.remove('hop'); void tin.offsetWidth; tin.classList.add('hop'); i = (i + 1) % cards.length; big.style.transition = 'none'; busy = false; front(true); void big.offsetWidth; big.style.transition = ''; };
			if (window.cdmCalm || !big.animate) { after(); return; }
			busy = true; big.animate([{ transform: 'rotateY(180deg)' }, { transform: 'translate(' + ((T.left + T.width / 2 - A.left - A.width / 2) * .5) + 'px,-60px) rotateY(180deg) scale(.6)', offset: .45 }, { transform: 'translate(' + (T.left + T.width / 2 - A.left - A.width / 2) + 'px,' + (T.top - A.top - A.height / 2 + 26) + 'px) rotateY(180deg) scale(.13)' }], { duration: 560, easing: 'ease-in' }).onfinish = after;
		};
		big.addEventListener('click', flip); acts.querySelector('[data-flip]').addEventListener('click', flip); tally();
	}
	var own = d.querySelector('[data-own]'), ul = d.querySelector('[data-dealt]');
	if (own) {
		var was = [], deal = function () { var rows = own.value.split('\n').map(function (l) { return l.split(/\||\t/).map(function (x) { return x.trim(); }); }).filter(function (c) { return c[0] && c[1]; }).slice(-4); ul.replaceChildren.apply(ul, rows.map(function (c) { var li = d.createElement('li'), a = d.createElement('b'), s = d.createElement('span'); a.textContent = c[0]; s.textContent = c[1]; li.append(a, s); if (was.indexOf(c[0]) < 0) { li.className = 'new'; } return li; })); was = rows.map(function (c) { return c[0]; }); };
		own.addEventListener('input', deal); deal();
	}
	var ld = d.querySelector('[data-load]');
	if (ld) { var r = ld.querySelector('input'), nf = new Intl.NumberFormat(ld.dataset.locale), go = function () { var n = +r.value; ld.querySelector('[data-new]').textContent = n; ld.querySelector('[data-min]').textContent = Math.round(n * 7 * 8 / 60); ld.querySelector('[data-all]').textContent = nf.format(n * 90); }; r.addEventListener('input', go); ld.addEventListener('submit', function (e) { e.preventDefault(); }); go(); }
})();
