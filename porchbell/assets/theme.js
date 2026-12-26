/* Ring the bell: it swings, chimes softly, and the next lesson is ticked. */
(function () {
	var d = document, box = d.querySelector('[data-day]');
	if (box) {
		var b = box.querySelector('[data-ring]'), li = [].slice.call(box.querySelectorAll('.slate li')), say = box.querySelector('[data-say]'), n = 0, ac;
		var swing = function () { b.classList.remove('is-ringing'); void b.offsetWidth; b.classList.add('is-ringing'); };
		var chime = function () {
			var A = window.AudioContext || window.webkitAudioContext; if (!A) { return; } ac = ac || new A(); var t = ac.currentTime;
			[[880, 0.09, 1.6], [1760, 0.05, 1.1], [2640, 0.025, 0.7]].forEach(function (x) { var o = ac.createOscillator(), g = ac.createGain(); o.frequency.value = x[0]; g.gain.setValueAtTime(x[1], t); g.gain.exponentialRampToValueAtTime(0.0001, t + x[2]); o.connect(g).connect(ac.destination); o.start(t); o.stop(t + x[2]); });
		};
		b.addEventListener('click', function () {
			if (n >= li.length) { n = 0; li.forEach(function (x) { x.classList.remove('is-done'); }); } else { li[n++].classList.add('is-done'); }
			say.textContent = n === li.length ? say.dataset.out : say.dataset.left.replace('%', li.length - n); swing(); chime();
		});
		if (!window.pblCalm) { setTimeout(swing, 700); }
	}
	var a = d.querySelector('[data-ages]');
	if (a) { var pick = function () { var v = a.querySelector(':checked').value; a.querySelectorAll('[data-age]').forEach(function (x) { x.hidden = x.dataset.age !== v; }); }; a.addEventListener('change', pick); pick(); }
})();
