/**
 * Panforge demo art: one scene per product SKU, plus journal covers.
 */
'use strict';

const { Art, knife, skillet, cylinder, floorShadow, leaf, bean, beanDefs, scatter, STEEL, WOOD, INK, f } = require('./lib');

const BG = {
	knives: '#dde3de',
	sharpening: '#e3dfd6',
	cookware: '#e7ddd3',
	bakeware: '#e2e0da',
	prep: '#e5ded0',
	measure: '#dae3e4',
	pasta: '#ebe2cf',
	coffee: '#dde0e5',
	kits: '#e8dbcf',
};

/** Place a knife diagonally across the frame. */
function knifeScene(seed, o, extras = '') {
	const a = new Art(1200, 1200, BG.knives, seed);
	const total = o.L + o.hl;
	const sc = o.scale || 1;
	a.add(extras);
	a.add(`<g transform="translate(600 ${o.cy || 610}) rotate(${o.rot || -32}) scale(${sc}) translate(${f(-total / 2)} ${f(-o.H / 2)})" filter="url(#shadow)">${knife(a, o)}</g>`);
	return a;
}

/* ------------------------------------------------------------------ */
/* Whetstone (3/4 block)                                               */
/* ------------------------------------------------------------------ */
function stoneBlock(a, x, y, w, d, layers) {
	// Iso-ish block: top face (w × d skewed), front face stacked by layers [{h, top, side}].
	const sk = d * 0.55;
	let s = '';
	let yy = y;
	const tot = layers.reduce((n, l) => n + l.h, 0);
	// front face from top down
	for (const l of layers) {
		s += `<path d="M${x} ${yy} L${x + w} ${yy} L${x + w} ${yy + l.h} L${x} ${yy + l.h} Z" fill="${a.lg([[0, l.side[0]], [1, l.side[1]]], 0, 0, 1, 0)}"/>`;
		s += `<path d="M${x + w} ${yy} L${x + w + sk} ${yy - d} L${x + w + sk} ${yy - d + l.h} L${x + w} ${yy + l.h} Z" fill="${l.side[1]}" opacity=".85"/>`;
		yy += l.h;
	}
	const t = layers[0];
	s += `<path d="M${x} ${y} L${x + sk} ${y - d} L${x + w + sk} ${y - d} L${x + w} ${y} Z" fill="${a.lg([[0, t.top[0]], [1, t.top[1]]], 0, 0, 1, 1)}"/>`;
	s += `<path d="M${x} ${y} L${x + sk} ${y - d} L${x + w + sk} ${y - d} L${x + w} ${y} Z" fill="#000" filter="url(#rough)" opacity=".12"/>`;
	s += `<path d="M${x} ${y} L${x + w} ${y} L${x + w + sk} ${y - d} M${x + w} ${y} L${x + w} ${y + tot}" stroke="#fff" stroke-opacity=".35" stroke-width="2" fill="none"/>`;
	return s;
}

/* ------------------------------------------------------------------ */
/* Scenes                                                              */
/* ------------------------------------------------------------------ */
const S = {};

S['PF-KNF-GYU210'] = () => knifeScene(11, { type: 'gyuto', L: 760, H: 170, hl: 330, hh: 92, hy: 6, finish: 'damascus', handle: 'wa', wood: 'ho', scale: 0.96 });
S['PF-KNF-SAN165'] = () => knifeScene(12, { type: 'santoku', L: 640, H: 190, hl: 320, hh: 92, hy: 8, finish: 'kurouchi', handle: 'wa', wood: 'chestnut', rot: -28 });
S['PF-KNF-DE20'] = () => knifeScene(13, { type: 'gyuto', L: 720, H: 175, hl: 330, hh: 96, hy: 4, finish: 'stainless', handle: 'western', bolster: true, scale: 0.9, rot: -30 });
S['PF-KNF-PET135'] = () => {
	const lemon = `<g transform="translate(860 330)" filter="url(#shadow)"><circle r="120" fill="#e9c443"/><circle r="104" fill="#f6e7a6"/><g stroke="#f1d36b" stroke-width="10">${Array.from({ length: 10 }, (_, i) => { const t = (i / 10) * Math.PI * 2; return `<line x1="0" y1="0" x2="${f(Math.cos(t) * 92)}" y2="${f(Math.sin(t) * 92)}"/>`; }).join('')}</g><circle r="14" fill="#f8efc6"/></g>`;
	return knifeScene(14, { type: 'gyuto', L: 520, H: 108, hl: 300, hh: 76, hy: 2, finish: 'damascus', handle: 'wa', wood: 'walnut', rot: -24, cy: 690 }, lemon);
};
S['PF-KNF-BRD24'] = () => {
	const a = new Art(1200, 1200, BG.knives, 15);
	// A rustic loaf behind the knife.
	a.add(`<g transform="translate(470 420) rotate(-12)" filter="url(#shadow)"><ellipse rx="300" ry="170" fill="${a.rg([[0, '#d79a55'], [0.7, '#a8652f'], [1, '#7a4420']], 0.4, 0.35, 0.7)}"/>${[-150, -50, 50, 150].map((x) => `<path d="M${x - 50} -90 Q${x} -20 ${x + 40} 90" stroke="#f0d3a0" stroke-width="22" stroke-linecap="round" fill="none" opacity=".85"/>`).join('')}<ellipse rx="300" ry="170" fill="#000" filter="url(#rough)" opacity=".12"/></g>`);
	const o = { type: 'bread', L: 800, H: 120, hl: 310, hh: 90, hy: 15, finish: 'stainless', handle: 'western', bolster: false };
	a.add(`<g transform="translate(640 800) rotate(-16) scale(.86) translate(${-(o.L + o.hl) / 2} -60)" filter="url(#shadow)">${knife(a, o)}</g>`);
	return a;
};
S['PF-KNF-NAK165'] = () => {
	const leaves = [leaf(190, 900, 1.1, -20), leaf(260, 960, 0.9, 30), leaf(980, 250, 1, 150, '#6f8f5c')].join('');
	return knifeScene(16, { type: 'nakiri', L: 600, H: 230, hl: 320, hh: 96, hy: 10, finish: 'kurouchi', handle: 'wa', wood: 'ho', rot: -26 }, leaves);
};

S['PF-SHP-WS1060'] = () => {
	const a = new Art(1200, 1200, BG.sharpening, 21);
	// Bamboo base.
	a.add(`<g transform="translate(-20 -10) scale(1.3) translate(-140 -170)"><g filter="url(#shadow)">${stoneBlock(a, 250, 720, 620, 220, [{ h: 70, top: ['#d8b27a', '#b98d55'], side: ['#c9a06a', '#9c7444'] }])}</g>`);
	a.add(`<g filter="url(#shadowS)">${stoneBlock(a, 300, 660, 520, 170, [
		{ h: 52, top: ['#f3eee3', '#ddd5c5'], side: ['#efe9dc', '#cfc6b4'] },
		{ h: 60, top: ['#5d7f9b', '#3f6380'], side: ['#5e7f99', '#3b5c77'] },
	])}</g>`);
	a.add([[440, 548, 9], [520, 575, 6], [660, 540, 8], [700, 600, 5], [780, 560, 7]].map(([x, y, r]) => `<ellipse cx="${x}" cy="${y}" rx="${r * 1.6}" ry="${r}" fill="#ffffff" opacity=".6"/>`).join('') + '</g>');
	return a;
};
S['PF-SHP-HONE'] = () => {
	const a = new Art(1200, 1200, BG.sharpening, 22);
	const rod = a.lg([[0, '#cfcac0'], [0.4, '#fbf9f4'], [0.7, '#e6e1d6'], [1, '#bdb6a9']], 0, 0, 0, 1);
	const grip = a.lg([[0, '#0f0e0d'], [0.4, '#3d3a37'], [1, '#0f0e0d']], 0, 0, 0, 1);
	a.add(`<g transform="translate(600 600) rotate(-35) scale(1.12)" filter="url(#shadow)">
<rect x="-470" y="-30" width="600" height="60" rx="30" fill="${rod}"/>
<rect x="128" y="-60" width="26" height="120" rx="10" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/>
<path d="M154 -34 L420 -40 Q470 -38 470 0 Q470 38 420 40 L154 34 Z" fill="${grip}"/>
<circle cx="440" cy="0" r="10" fill="#9aa2a8"/>
<path d="M-450 -8 L110 -8" stroke="#fff" stroke-width="5" opacity=".7"/></g>`);
	return a;
};
S['PF-SHP-FLAT'] = () => {
	const a = new Art(1200, 1200, BG.sharpening, 23);
	let dots = '';
	for (let x = -330; x <= 330; x += 30) for (let y = -110; y <= 110; y += 30) dots += `<circle cx="${x}" cy="${y}" r="4.5" fill="#6d757c" opacity=".6"/>`;
	a.add(`<g transform="translate(600 610) rotate(-18)" filter="url(#shadow)">
<rect x="-380" y="-150" width="760" height="300" rx="14" fill="${a.lg([[0, '#edf0f2'], [0.5, '#b7bec4'], [1, '#8d959c']], 0, 0, 1, 1)}" stroke="${INK}" stroke-opacity=".3" stroke-width="2"/>
<rect x="-350" y="-125" width="700" height="250" rx="6" fill="${a.lg([[0, '#9aa2a9'], [1, '#6e767d']], 0, 0, 1, 1)}"/>
<rect x="-350" y="-125" width="700" height="250" rx="6" fill="#000" filter="url(#rough)" opacity=".25"/>${dots}
<path d="M-370 -140 L370 -140" stroke="#fff" stroke-width="4" opacity=".6"/></g>`);
	a.add(`<g transform="translate(330 960) rotate(-8)"><rect x="-70" y="-8" width="140" height="16" rx="3" fill="#e3c16e"/><path d="M70 -8 L100 0 L70 8 Z" fill="#e8cfa0"/><path d="M92 -2 L100 0 L92 2 Z" fill="${INK}"/></g>`);
	return a;
};
S['PF-SHP-MAG45'] = () => {
	const a = new Art(1200, 1200, '#d9d7d2', 24);
	// Wall tiles.
	let tiles = '';
	for (let y = 0; y < 1200; y += 150) for (let x = (y / 150) % 2 ? -150 : 0; x < 1200; x += 300) tiles += `<rect x="${x + 4}" y="${y + 4}" width="292" height="142" rx="4" fill="#efece6" stroke="#cbc6bd" stroke-width="3"/>`;
	a.add(tiles);
	a.add(`<g filter="url(#shadow)"><rect x="140" y="250" width="920" height="120" rx="16" fill="${a.lg([[0, '#7a5236'], [0.45, '#5a3a24'], [1, '#3a2618']], 0, 0, 0, 1)}"/>${[0, 1, 2, 3, 4].map((i) => `<path d="M160 ${280 + i * 16} C400 ${272 + i * 18} 700 ${290 + i * 14} 1040 ${278 + i * 16}" stroke="#2c1c11" stroke-width="2" fill="none" opacity=".5"/>`).join('')}</g>`);
	const ks = [
		{ x: 270, o: { type: 'gyuto', L: 520, H: 120, hl: 240, hh: 70, hy: 6, finish: 'damascus', handle: 'wa', wood: 'ho' } },
		{ x: 520, o: { type: 'santoku', L: 440, H: 140, hl: 230, hh: 70, hy: 8, finish: 'kurouchi', handle: 'wa', wood: 'chestnut' } },
		{ x: 760, o: { type: 'gyuto', L: 380, H: 90, hl: 220, hh: 62, hy: 2, finish: 'damascus', handle: 'wa', wood: 'walnut' } },
		{ x: 960, o: { type: 'bread', L: 520, H: 92, hl: 230, hh: 70, hy: 8, finish: 'stainless', handle: 'western' } },
	];
	for (const k of ks) a.add(`<g transform="translate(${k.x} ${k.o.L + k.o.hl - 70 + 230}) rotate(-90)" filter="url(#shadowS)">${knife(a, k.o)}</g>`);
	return a;
};

S['PF-PAN-CS28'] = () => {
	const a = new Art(1200, 1200, BG.cookware, 31);
	a.add(skillet(a, { cx: 470, cy: 560, r: 330, ang: -30, kind: 'carbon', bg: BG.cookware }));
	return a;
};
S['PF-PAN-CI26'] = () => {
	const a = new Art(1200, 1200, BG.cookware, 32);
	a.add(skillet(a, { cx: 520, cy: 600, r: 320, ang: -28, kind: 'castiron', handleLen: 260, bg: BG.cookware }));
	a.add([leaf(860, 980, 1.2, -30, '#5d7a4e'), leaf(930, 1000, 0.9, 40, '#6f8f5c'), leaf(170, 230, 1, 120, '#6f8f5c')].join(''));
	return a;
};
S['PF-PAN-DO52'] = () => {
	const a = new Art(1200, 1200, BG.cookware, 33);
	const en = a.lg([[0, '#6d8f6f'], [0.5, '#46664a'], [1, '#2c4430']], 0, 0, 1, 0);
	a.add(floorShadow(620, 900, 420, 70, 0.35));
	a.add(`<g>${cylinder(a, { cx: 600, top: 520, w: 720, hgt: 330, ry: 120, body: en })}
<path d="M240 600 q-80 0 -80 60 q0 60 80 60" fill="none" stroke="#3b5a40" stroke-width="40" stroke-linecap="round"/>
<path d="M960 600 q80 0 80 60 q0 60 -80 60" fill="none" stroke="#2c4430" stroke-width="40" stroke-linecap="round"/>
<ellipse cx="600" cy="520" rx="372" ry="128" fill="#26392a"/>
<path d="M240 520 Q240 330 600 320 Q960 330 960 520 Q960 640 600 640 Q240 640 240 520 Z" fill="${a.rg([[0, '#8fb092'], [0.45, '#55785a'], [1, '#2e4632']], 0.38, 0.25, 0.8)}"/>
<path d="M300 470 Q360 360 560 345" stroke="#fff" stroke-width="10" fill="none" stroke-linecap="round" opacity=".35"/>
<ellipse cx="600" cy="352" rx="70" ry="26" fill="#8a6a2c"/><path d="M530 350 L530 300 Q600 268 670 300 L670 350 Z" fill="${a.lg([[0, '#f0d28a'], [0.5, '#d9a441'], [1, '#8a6a2c']], 0, 0, 1, 0)}"/><ellipse cx="600" cy="300" rx="70" ry="26" fill="${a.rg([[0, '#fbe7b0'], [1, '#c48e2e']], 0.4, 0.4, 0.7)}"/>
<path d="M260 700 Q600 800 940 700" stroke="#ffffff" stroke-width="8" fill="none" opacity=".18"/></g>`);
	return a;
};
S['PF-PAN-TP28'] = () => {
	const a = new Art(1200, 1200, BG.cookware, 34);
	a.add(skillet(a, { cx: 470, cy: 650, r: 310, ang: -20, kind: 'bare', handleLen: 330, bg: BG.cookware }));
	// Brushed rings on the floor.
	a.add(`<g transform="translate(470 650)" opacity=".25">${[60, 110, 160, 200].map((r) => `<circle r="${r}" fill="none" stroke="#ffffff" stroke-width="2"/>`).join('')}</g>`);
	// Glass lid.
	a.add(`<g transform="translate(860 300)" filter="url(#shadow)"><circle r="250" fill="${a.lg([[0, '#f4f6f7'], [0.5, '#aab2b8'], [1, '#7c848b']], 0, 0, 1, 1)}"/><circle r="228" fill="#c9d4da" opacity=".55"/><circle r="228" fill="${a.rg([[0, '#ffffff', 0.5], [1, '#ffffff', 0]], 0.35, 0.3, 0.6)}"/><path d="M-70 -14 Q0 -60 70 -14 L70 14 Q0 -30 -70 14 Z" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/></g>`);
	return a;
};
S['PF-PAN-CU18'] = () => {
	const a = new Art(1200, 1200, BG.cookware, 35);
	const cu = a.lg([[0, '#6e3517'], [0.18, '#b8572b'], [0.4, '#f0a774'], [0.55, '#d77a45'], [0.85, '#8e4220'], [1, '#5a2a12']], 0, 0, 1, 0);
	let dents = '';
	for (let i = 0; i < 220; i++) {
		const x = 315 + a.r() * 450, y = 600 + a.r() * 330;
		const lit = a.r() > 0.4;
		dents += `<ellipse cx="${f(x)}" cy="${f(y)}" rx="${f(7 + a.r() * 7)}" ry="${f(5 + a.r() * 4)}" fill="${lit ? '#ffd9b5' : '#6e3517'}" opacity="${f(lit ? 0.18 + a.r() * 0.18 : 0.1 + a.r() * 0.1)}"/>`;
	}
	a.add(floorShadow(560, 960, 300, 50, 0.35));
	a.add(`<g transform="translate(560 0)"><path d="M180 610 L560 360" stroke="#2b2826" stroke-width="44" stroke-linecap="round"/><path d="M180 600 L560 350" stroke="#55504b" stroke-width="10" stroke-linecap="round" opacity=".6"/><circle cx="545" cy="362" r="12" fill="${BG.cookware}"/></g>`);
	a.add(`<g>${cylinder(a, { cx: 540, top: 600, w: 470, hgt: 330, ry: 80, body: cu })}</g>`);
	a.add(`<g clip-path="${a.clip('<path d="M305 600 L305 930 A235 80 0 0 0 775 930 L775 600 Z"/>')}">${dents}</g>`);
	a.add(`<rect x="410" y="640" width="46" height="330" fill="#fff" opacity=".28"/><rect x="470" y="650" width="14" height="320" fill="#fff" opacity=".2"/><path d="M305 870 L305 930 A235 80 0 0 0 775 930 L775 870 A235 80 0 0 1 305 870 Z" fill="#3a1a0a" opacity=".25"/><ellipse cx="540" cy="600" rx="235" ry="80" fill="#d68a5a"/><ellipse cx="540" cy="603" rx="221" ry="72" fill="${a.lg([[0, '#6f777d'], [0.6, '#c3c9cd'], [1, '#eef0f2']], 0, 0, 0, 1)}"/>`);
	a.add(`<path d="M748 640 L790 600 L800 690 L760 720 Z" fill="#2b2826"/><circle cx="770" cy="640" r="8" fill="#9aa2a8"/><circle cx="776" cy="680" r="8" fill="#9aa2a8"/>`);
	return a;
};

S['PF-BAK-SHEET2'] = () => {
	const a = new Art(1200, 1200, BG.bakeware, 41);
	const tray = (x, y, rot, veg) => {
		let s = `<g transform="translate(${x} ${y}) rotate(${rot})" filter="url(#shadow)"><rect x="-400" y="-280" width="800" height="560" rx="30" fill="${a.lg([[0, '#eef0f1'], [0.5, '#b9bfc4'], [1, '#868e95']], 0, 0, 1, 1)}"/><rect x="-372" y="-252" width="744" height="504" rx="16" fill="${a.lg([[0, '#9ea6ad'], [1, '#c2c8cc']], 0, 0, 1, 1)}"/><rect x="-372" y="-252" width="744" height="504" rx="16" fill="#000" filter="url(#rough)" opacity=".18"/><path d="M-380 -266 L380 -266" stroke="#fff" stroke-width="6" opacity=".6"/>`;
		if (veg) {
			let v = '';
			for (let i = 0; i < 26; i++) {
				const vx = -320 + a.r() * 640, vy = -200 + a.r() * 400, k = a.r();
				if (k < 0.35) v += `<g transform="translate(${f(vx)} ${f(vy)}) rotate(${f(a.r() * 180)})"><path d="M-46 -20 Q0 -36 46 -20 L36 22 Q0 30 -36 22 Z" fill="#d9a554"/><path d="M-40 -18 Q0 -32 40 -18" stroke="#8a5a26" stroke-width="8" fill="none"/></g>`;
				else if (k < 0.6) v += `<circle cx="${f(vx)}" cy="${f(vy)}" r="26" fill="#c23b2a"/><circle cx="${f(vx - 8)}" cy="${f(vy - 9)}" r="7" fill="#fff" opacity=".45"/>`;
				else v += `<g transform="translate(${f(vx)} ${f(vy)})">${[[-14, -8], [10, -12], [0, 8], [16, 10], [-12, 12]].map(([dx, dy]) => `<circle cx="${dx}" cy="${dy}" r="15" fill="#4f7a3d"/>`).join('')}<circle cx="-4" cy="-4" r="7" fill="#7ea362"/></g>`;
			}
			s += `<g filter="url(#shadowS)">${v}</g>`;
		}
		return s + '</g>';
	};
	a.add(tray(560, 520, -10, false));
	a.add(tray(640, 680, -4, true));
	return a;
};
S['PF-BAK-PIE24'] = () => {
	const a = new Art(1200, 1200, BG.bakeware, 42);
	const R = 400, n = 22;
	let d = '';
	for (let i = 0; i <= 200; i++) {
		const t = (i / 200) * Math.PI * 2, r = R + 16 * Math.cos(n * t);
		d += `${i ? 'L' : 'M'}${f(Math.cos(t) * r)} ${f(Math.sin(t) * r)}`;
	}
	const inner = a.clip('<circle r="300"/>');
	let lattice = '';
	for (let i = -4; i <= 4; i++) {
		lattice += `<rect x="${i * 70 - 22}" y="-320" width="44" height="640" rx="16" fill="#e2a95e" stroke="#a8692f" stroke-width="3"/>`;
	}
	let lattice2 = '';
	for (let i = -4; i <= 4; i++) lattice2 += `<rect x="-320" y="${i * 70 - 22}" width="640" height="44" rx="16" fill="#e8b26a" stroke="#a8692f" stroke-width="3"/>`;
	a.add(`<g transform="translate(600 600)" filter="url(#shadow)"><path d="${d}Z" fill="${a.lg([[0, '#fbf7ef'], [0.6, '#e8dfcf'], [1, '#c9bda8']], 0, 0, 1, 1)}"/><circle r="340" fill="${a.lg([[0, '#d9cdb8'], [1, '#f6f0e4']], 0, 0, 1, 1)}"/>
<circle r="300" fill="#8a1f2e"/><circle r="300" fill="${a.rg([[0, '#c23a4a'], [1, '#5a0f1c']], 0.4, 0.4, 0.7)}"/>
<g clip-path="${inner}" transform="rotate(20)">${lattice}${lattice2}</g>
<circle r="304" fill="none" stroke="#d9984f" stroke-width="30"/>${Array.from({ length: 36 }, (_, i) => { const t = (i / 36) * Math.PI * 2; return `<ellipse cx="${f(Math.cos(t) * 304)}" cy="${f(Math.sin(t) * 304)}" rx="14" ry="22" transform="rotate(${f((t * 180) / Math.PI)} ${f(Math.cos(t) * 304)} ${f(Math.sin(t) * 304)})" fill="#e7ad62" stroke="#a8692f" stroke-width="2"/>`; }).join('')}
<circle r="300" fill="#000" filter="url(#rough)" opacity=".1"/></g>`);
	return a;
};
S['PF-BAK-STEEL'] = () => {
	const a = new Art(1200, 1200, BG.bakeware, 43);
	let spots = '';
	for (let i = 0; i < 40; i++) {
		const t = a.r() * Math.PI * 2, r = 300 + a.r() * 28;
		spots += `<circle cx="${f(Math.cos(t) * r)}" cy="${f(Math.sin(t) * r)}" r="${f(6 + a.r() * 10)}" fill="#2a160b" opacity=".85"/>`;
	}
	let cheese = '';
	for (const [cx, cy, rx] of [[-150, -120, 54], [40, -170, 46], [170, -40, 58], [-20, 10, 50], [-170, 60, 44], [110, 140, 56], [-60, 170, 48], [200, 120, 34], [-210, -20, 30]]) {
		cheese += `<path d="M${cx - rx} ${cy} C${cx - rx} ${cy - rx * 0.9} ${cx + rx * 0.8} ${cy - rx * 1.05} ${cx + rx} ${cy - 6} C${cx + rx * 1.1} ${cy + rx * 0.8} ${cx - rx * 0.6} ${cy + rx * 0.95} ${cx - rx} ${cy} Z" fill="#fbf4e2"/><ellipse cx="${cx + 10}" cy="${cy - 4}" rx="${rx * 0.4}" ry="${rx * 0.25}" fill="#eec27a" opacity=".5"/>`;
	}
	a.add(`<g transform="translate(600 610) rotate(-6)" filter="url(#shadow)"><rect x="-470" y="-430" width="940" height="860" rx="18" fill="${a.lg([[0, '#4b4d50'], [0.5, '#2a2b2d'], [1, '#141516']], 0, 0, 1, 1)}"/><rect x="-470" y="-430" width="940" height="860" rx="18" fill="#000" filter="url(#rough)" opacity=".3"/><path d="M-450 -415 L450 -415" stroke="#fff" stroke-width="4" opacity=".25"/>
<g filter="url(#shadowS)"><circle r="340" fill="${a.rg([[0.75, '#e0a35a'], [0.9, '#c47a35'], [1, '#8a4a1e']], 0.5, 0.5, 0.5)}"/><circle r="282" fill="${a.rg([[0, '#d8452e'], [1, '#a8281a']], 0.45, 0.4, 0.7)}"/>${spots}${cheese}${[[-90, -60, 20], [60, 90, -40], [120, -110, 70], [-40, 150, 120]].map(([x, y, r]) => leaf(x, y, 0.75, r, '#3f7a3a')).join('')}</g></g>`);
	return a;
};

S['PF-PRP-BRD45'] = () => {
	const a = new Art(1200, 1200, BG.prep, 51);
	let tiles = '';
	const tw = 70, th = 56;
	for (let x = -420; x < 420; x += tw) for (let y = -280; y < 280; y += th) {
		const tone = ['#e8cfa2', '#dcbc87', '#efdcb6', '#d3ad74', '#e3c592'][Math.floor(a.r() * 5)];
		const ox = x + a.r() * tw, oy = y + (a.r() > 0.5 ? th + 30 : -30);
		tiles += `<g clip-path="${a.clip(`<rect x="${x}" y="${y}" width="${tw}" height="${th}"/>`)}"><rect x="${x}" y="${y}" width="${tw}" height="${th}" fill="${tone}"/>${[30, 50, 70, 90].map((r) => `<circle cx="${f(ox)}" cy="${f(oy)}" r="${r}" fill="none" stroke="#b98e55" stroke-width="1.5" opacity=".45"/>`).join('')}</g>`;
	}
	a.add(`<g transform="translate(600 600) rotate(-8)" filter="url(#shadow)"><rect x="-430" y="-290" width="860" height="610" rx="22" fill="#9c7444"/><g clip-path="${a.clip('<rect x="-420" y="-280" width="840" height="560" rx="18"/>')}">${tiles}</g><rect x="-385" y="-245" width="770" height="490" rx="24" fill="none" stroke="#b98e55" stroke-width="12" opacity=".55"/><rect x="-420" y="-280" width="840" height="560" rx="18" fill="none" stroke="#fff" stroke-opacity=".25" stroke-width="3"/></g>`);
	return a;
};
S['PF-PRP-MAND'] = () => {
	const a = new Art(1200, 1200, BG.prep, 52);
	let slices = '';
	for (let i = 0; i < 9; i++) {
		const x = 760 + i * 34, y = 860 - i * 14;
		slices += `<g transform="translate(${x} ${y})" filter="url(#shadowS)"><circle r="62" fill="#3f6b2f"/><circle r="55" fill="#d9e8b5"/><circle r="30" fill="#c6dc98"/>${[0, 1, 2, 3, 4, 5].map((k) => `<ellipse cx="${f(Math.cos(k) * 18)}" cy="${f(Math.sin(k) * 18)}" rx="5" ry="3" fill="#f3f6dd"/>`).join('')}</g>`;
	}
	a.add(`<g transform="translate(520 520) rotate(-30)" filter="url(#shadow)"><rect x="-430" y="-130" width="860" height="260" rx="40" fill="${a.lg([[0, '#f3f4f2'], [1, '#c9ccc9']], 0, 0, 0, 1)}"/><rect x="-380" y="-100" width="760" height="200" rx="14" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/>${Array.from({ length: 22 }, (_, i) => `<path d="M${-370 + i * 34} -96 L${-370 + i * 34} 96" stroke="#fff" stroke-width="2" opacity=".35"/>`).join('')}<path d="M-60 -100 L60 100" stroke="#2c3034" stroke-width="16"/><path d="M-52 -100 L68 100" stroke="#fff" stroke-width="3" opacity=".8"/><circle cx="330" cy="150" r="44" fill="#2b2b2b"/><circle cx="330" cy="150" r="30" fill="#4a4a4a"/><path d="M330 120 L330 140" stroke="#d9a441" stroke-width="6"/></g>`);
	a.add(slices);
	return a;
};
S['PF-PRP-RASP'] = () => {
	const a = new Art(1200, 1200, BG.prep, 53);
	let teeth = '';
	for (let x = -360; x < 160; x += 14) for (let y = -26; y <= 26; y += 13) teeth += `<path d="M${x + (y % 26 ? 7 : 0)} ${y} l6 -4" stroke="#5e666c" stroke-width="2.5"/>`;
	a.add(`<g transform="translate(860 330)" filter="url(#shadow)"><circle r="150" fill="${a.rg([[0, '#fff1a0'], [0.6, '#f0cf3c'], [1, '#c99a12']], 0.38, 0.35, 0.7)}"/><circle r="150" fill="#000" filter="url(#rough)" opacity=".12"/></g>`);
	a.add(scatter(a, 70, [640, 470, 300, 200], (x, y, k) => `<path d="M${f(x)} ${f(y)} q8 -6 16 0" stroke="#e6bf22" stroke-width="5" fill="none" stroke-linecap="round" transform="rotate(${f(k * 360)} ${f(x)} ${f(y)})"/>`));
	a.add(`<g transform="translate(520 700) rotate(-35)" filter="url(#shadow)"><rect x="-380" y="-40" width="560" height="80" rx="10" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/>${teeth}<path d="M180 -32 L430 -30 Q470 -28 470 0 Q470 28 430 30 L180 32 Z" fill="${a.lg([[0, '#111'], [0.4, '#3d3a37'], [1, '#111']], 0, 0, 0, 1)}"/><circle cx="440" cy="0" r="10" fill="${BG.prep}"/></g>`);
	return a;
};
S['PF-PRP-FISH'] = () => {
	const a = new Art(1200, 1200, BG.prep, 54);
	const slots = [0, 1, 2, 3, 4].map((i) => `<rect x="${-300 + i * 44}" y="-80" width="22" height="160" rx="11" fill="${BG.prep}"/>`).join('');
	a.add(`<g transform="translate(600 610) rotate(-38)" filter="url(#shadow)"><path d="M-380 -110 L-110 -96 L-70 -20 L200 -12 L200 12 L-70 20 L-110 96 L-420 110 Q-440 0 -380 -110 Z" fill="${a.lg(STEEL, 0, 0, 0, 1)}" stroke="${INK}" stroke-opacity=".3" stroke-width="2"/>${slots}<path d="M200 -28 L470 -32 Q510 -30 510 0 Q510 30 470 32 L200 28 Z" fill="${a.lg([[0, '#3a2618'], [0.45, '#7a5236'], [1, '#3a2618']], 0, 0, 0, 1)}"/><circle cx="260" cy="0" r="8" fill="#c9ced2"/><circle cx="420" cy="0" r="8" fill="#c9ced2"/></g>`);
	return a;
};
S['PF-PRP-TONG'] = () => {
	const a = new Art(1200, 1200, BG.prep, 55);
	const arm = (rot) => `<g transform="rotate(${rot})"><path d="M0 -26 L700 -40 Q760 -40 770 0 Q760 40 700 40 L0 26 Z" fill="${a.lg(STEEL, 0, 0, 0, 1)}" stroke="${INK}" stroke-opacity=".3" stroke-width="2"/><path d="M40 -10 L680 -18" stroke="#fff" stroke-width="5" opacity=".6"/>${[0, 1, 2, 3].map((k) => `<path d="M${700 - k * 26} -36 L${700 - k * 26} 36" stroke="#6f777d" stroke-width="5"/>`).join('')}<path d="M80 -24 L300 -28 L300 28 L80 24 Z" fill="#2c2b2a"/></g>`;
	a.add(`<g transform="translate(200 820) rotate(-34)" filter="url(#shadow)">${arm(-4.5)}${arm(4.5)}<circle cx="-10" cy="0" r="62" fill="none" stroke="#8d959c" stroke-width="18"/><rect x="-40" y="-44" width="60" height="88" rx="14" fill="${a.lg(STEEL, 0, 0, 1, 0)}"/></g>`);
	return a;
};

S['PF-MSR-THERM'] = () => {
	const a = new Art(1200, 1200, BG.measure, 61);
	a.add(`<g transform="translate(470 700) rotate(-28) scale(1.3)" filter="url(#shadow)"><path d="M150 -11 L640 -5 L690 0 L640 5 L150 11 Z" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/><rect x="-300" y="-110" width="470" height="220" rx="80" fill="${a.lg([[0, '#d65a49'], [0.5, '#b3322b'], [1, '#7d1f1a']], 0, 0, 0, 1)}"/><rect x="-220" y="-62" width="250" height="124" rx="18" fill="#1c2522"/><rect x="-210" y="-52" width="230" height="104" rx="12" fill="${a.lg([[0, '#d6e8dc'], [1, '#b9d2c4']], 0, 0, 0, 1)}"/><text x="-95" y="26" font-family="Consolas, 'Courier New', monospace" font-size="78" font-weight="700" text-anchor="middle" fill="#1c2522">57.2</text><circle cx="100" cy="0" r="30" fill="#f3ece2" opacity=".9"/><path d="M-280 -80 Q-150 -112 120 -96" stroke="#fff" stroke-width="8" fill="none" opacity=".3" stroke-linecap="round"/></g>`);
	return a;
};
S['PF-MSR-SCALE'] = () => {
	const a = new Art(1200, 1200, BG.measure, 62);
	beanDefs(a);
	a.add(`<g transform="translate(600 620) rotate(-8)" filter="url(#shadow)"><rect x="-370" y="-370" width="740" height="740" rx="60" fill="${a.lg([[0, '#3b3e42'], [1, '#17181a']], 0, 0, 1, 1)}"/><rect x="-340" y="-340" width="680" height="560" rx="36" fill="${a.lg([[0, '#f1f3f4'], [0.5, '#c4cacf'], [1, '#9aa2a8']], 0, 0, 1, 1)}"/>${Array.from({ length: 30 }, (_, i) => `<path d="M-330 ${-330 + i * 18} L330 ${-330 + i * 18}" stroke="#fff" stroke-width="1.5" opacity=".3"/>`).join('')}<rect x="-200" y="250" width="290" height="90" rx="12" fill="#0d1210"/><text x="70" y="318" font-family="Consolas, 'Courier New', monospace" font-size="64" font-weight="700" text-anchor="end" fill="#9fe0b9">18.0</text><text x="80" y="318" font-family="Consolas, monospace" font-size="34" fill="#9fe0b9">g</text><circle cx="180" cy="295" r="22" fill="#5b5f63"/><circle cx="260" cy="295" r="22" fill="#5b5f63"/></g>`);
	a.add(scatter(a, 26, [430, 360, 330, 260], (x, y, k) => bean(x, y, 1.2, k * 360)));
	return a;
};
S['PF-MSR-PROBE'] = () => {
	const a = new Art(1200, 1200, BG.measure, 63);
	const cable = (cx, cy, rx, ry, col) => `<ellipse cx="${cx}" cy="${cy}" rx="${rx}" ry="${ry}" fill="none" stroke="${col}" stroke-width="14"/><ellipse cx="${cx}" cy="${cy}" rx="${rx}" ry="${ry}" fill="none" stroke="#fff" stroke-width="3" stroke-dasharray="6 8" opacity=".5"/>`;
	a.add(`<g filter="url(#shadowS)">${cable(760, 760, 250, 170, '#8d959c')}${cable(780, 740, 210, 140, '#a4abb1')}${cable(400, 820, 180, 110, '#8d959c')}</g>`);
	const probe = (x, y, rot) => `<g transform="translate(${x} ${y}) rotate(${rot})" filter="url(#shadowS)"><path d="M0 -4 L300 -2 L330 0 L300 2 L0 4 Z" fill="${a.lg(STEEL, 0, 0, 0, 1)}"/><rect x="-90" y="-22" width="100" height="44" rx="12" fill="#2d2f31"/></g>`;
	a.add(probe(860, 930, -20) + probe(520, 960, 12));
	a.add(`<g transform="translate(470 450) rotate(-10)" filter="url(#shadow)"><rect x="-260" y="-210" width="520" height="420" rx="60" fill="${a.lg([[0, '#3d4044'], [1, '#191a1c']], 0, 0, 1, 1)}"/><rect x="-210" y="-160" width="420" height="230" rx="18" fill="#0d1210"/><text x="-110" y="-30" font-family="Consolas, monospace" font-size="80" font-weight="700" text-anchor="middle" fill="#ffb36b">54°</text><text x="110" y="-30" font-family="Consolas, monospace" font-size="80" font-weight="700" text-anchor="middle" fill="#9fe0b9">121°</text><path d="M-190 20 L190 20" stroke="#2c3a33" stroke-width="3"/><text x="-110" y="52" font-family="Consolas, monospace" font-size="26" text-anchor="middle" fill="#6d7f75">MEAT</text><text x="110" y="52" font-family="Consolas, monospace" font-size="26" text-anchor="middle" fill="#6d7f75">OVEN</text><circle cx="-120" cy="140" r="30" fill="#b3322b"/><circle cx="0" cy="140" r="30" fill="#55595d"/><circle cx="120" cy="140" r="30" fill="#55595d"/></g>`);
	return a;
};

S['PF-PST-BOARD'] = () => {
	const a = new Art(1200, 1200, BG.pasta, 71);
	a.def('<filter id="soften"><feGaussianBlur stdDeviation="4"/></filter>');
	let grain = '';
	for (let i = 0; i < 26; i++) {
		const y = -380 + i * 30 + a.r() * 10;
		grain += `<path d="M-520 ${f(y)} C-200 ${f(y + (a.r() - 0.5) * 30)} 200 ${f(y + (a.r() - 0.5) * 30)} 520 ${f(y)}" stroke="#b98e55" stroke-width="2" fill="none" opacity=".35"/>`;
	}
	let flour = '';
	for (let i = 0; i < 60; i++) {
		const t = a.r() * Math.PI * 2, r = 150 + a.r() * 120;
		flour += `<circle cx="${f(Math.cos(t) * r)}" cy="${f(Math.sin(t) * r * 0.8)}" r="${f(18 + a.r() * 30)}" fill="#fbf8f0"/>`;
	}
	a.add(`<g transform="translate(600 600) rotate(-6)" filter="url(#shadow)"><rect x="-520" y="-400" width="1040" height="800" rx="12" fill="${a.lg([[0, '#efd6aa'], [1, '#d6b27c']], 0, 0, 1, 1)}"/>${grain}<rect x="-520" y="-400" width="1040" height="800" rx="12" fill="none" stroke="#a87f4a" stroke-width="4"/></g>`);
	a.add(`<g transform="translate(520 600)"><g filter="url(#shadowS)"><g filter="url(#soften)">${flour}</g><ellipse rx="150" ry="120" fill="#f1ead8"/></g><ellipse rx="125" ry="98" fill="#e8dcc0"/><circle cx="-38" cy="-12" r="44" fill="${a.rg([[0, '#ffd166'], [1, '#f29e0c']], 0.4, 0.35, 0.7)}"/><circle cx="40" cy="20" r="42" fill="${a.rg([[0, '#ffd166'], [1, '#f29e0c']], 0.4, 0.35, 0.7)}"/><circle cx="-50" cy="-24" r="9" fill="#fff" opacity=".6"/><circle cx="28" cy="8" r="9" fill="#fff" opacity=".6"/></g>`);
	a.add(`<g transform="translate(620 780) rotate(-24)" filter="url(#shadow)"><rect x="-640" y="-26" width="1280" height="52" rx="26" fill="${a.lg([[0, '#b8915a'], [0.4, '#f1dcb2'], [1, '#a9824e']], 0, 0, 0, 1)}"/></g>`);
	return a;
};
S['PF-PST-BRASS'] = () => {
	const a = new Art(1200, 1200, BG.pasta, 72);
	const brass = a.lg([[0, '#f6dc94'], [0.5, '#d9a441'], [1, '#8a6a2c']], 0, 0, 1, 1);
	const fluted = (R, n, amp) => {
		let d = '';
		for (let i = 0; i <= 160; i++) { const t = (i / 160) * Math.PI * 2, r = R + amp * Math.cos(n * t); d += `${i ? 'L' : 'M'}${f(Math.cos(t) * r)} ${f(Math.sin(t) * r)}`; }
		return d + 'Z';
	};
	const knob = a.rg([[0, '#d4c194'], [0.6, '#9c8458'], [1, '#6a5838']], 0.38, 0.35, 0.7);
	let rav = '';
	for (let i = 0; i < 6; i++) {
		const x = 640 + (i % 3) * 170, y = 640 + Math.floor(i / 3) * 170;
		rav += `<g transform="translate(${x} ${y}) rotate(${f((a.r() - 0.5) * 14)})" filter="url(#shadowS)"><path d="${fluted(72, 18, 5)}" fill="#f2dc9e" transform="scale(1 1)"/><rect x="-62" y="-62" width="124" height="124" rx="6" fill="none"/><circle r="44" fill="#f7e8b8"/><circle cx="-12" cy="-12" r="12" fill="#fff" opacity=".5"/></g>`;
	}
	a.add(scatter(a, 120, [80, 80, 1040, 1040], (x, y, k) => `<circle cx="${f(x)}" cy="${f(y)}" r="${f(1 + k * 2.5)}" fill="#f6efdd" opacity=".9"/>`));
	a.add(rav);
	a.add(`<g transform="translate(330 360)" filter="url(#shadow)"><path d="${fluted(150, 26, 7)}" fill="${brass}"/><circle r="120" fill="${a.lg([[0, '#e8c46a'], [1, '#a37e30']], 0, 0, 1, 1)}"/><circle r="62" fill="${knob}"/></g>`);
	a.add(`<g transform="translate(330 760)" filter="url(#shadow)"><rect x="-130" y="-130" width="260" height="260" rx="10" fill="${brass}"/><rect x="-112" y="-112" width="224" height="224" rx="6" fill="${a.lg([[0, '#e8c46a'], [1, '#a37e30']], 0, 0, 1, 1)}"/><circle r="58" fill="${knob}"/></g>`);
	a.add(`<g transform="translate(860 300) rotate(30)" filter="url(#shadow)"><rect x="40" y="-24" width="330" height="48" rx="24" fill="${a.lg([[0, '#6a5838'], [0.45, '#c8b282'], [1, '#6a5838']], 0, 0, 0, 1)}"/><rect x="-10" y="-10" width="60" height="20" fill="${brass}"/><circle r="92" fill="none" stroke="${brass}" stroke-width="22"/><path d="${fluted(100, 30, 6)}" fill="none" stroke="#8a6a2c" stroke-width="4"/><circle r="22" fill="${brass}"/></g>`);
	return a;
};
S['PF-PST-GARG'] = () => {
	const a = new Art(1200, 1200, BG.pasta, 73);
	let ridges = '';
	for (let x = -300; x <= 300; x += 16) ridges += `<path d="M${x} -150 L${x} 150" stroke="#a87f4a" stroke-width="4" opacity=".7"/><path d="M${x + 5} -150 L${x + 5} 150" stroke="#fff3d6" stroke-width="3" opacity=".6"/>`;
	a.add(`<g transform="translate(560 520) rotate(-14)" filter="url(#shadow)"><rect x="-320" y="-170" width="640" height="340" rx="16" fill="${a.lg([[0, '#efd6aa'], [1, '#d0a970']], 0, 0, 1, 1)}"/>${ridges}<path d="M320 -40 L520 -30 Q560 0 520 30 L320 40 Z" fill="${a.lg([[0, '#c49a62'], [0.5, '#ecd3a8'], [1, '#b08650']], 0, 0, 0, 1)}"/></g>`);
	a.add(`<g transform="translate(520 840) rotate(10)" filter="url(#shadow)"><rect x="-360" y="-16" width="720" height="32" rx="16" fill="${a.lg([[0, '#b8915a'], [0.4, '#f1dcb2'], [1, '#a9824e']], 0, 0, 0, 1)}"/></g>`);
	let pasta = '';
	for (let i = 0; i < 7; i++) {
		const x = 220 + a.r() * 760, y = 940 + a.r() * 160 - (i % 2) * 40;
		pasta += `<g transform="translate(${f(x)} ${f(y)}) rotate(${f(a.r() * 90 - 45)})" filter="url(#shadowS)"><path d="M-60 -20 L40 -34 L64 22 L-40 34 Z" fill="#f2cf6a"/>${[0, 1, 2, 3, 4, 5].map((k) => `<path d="M${-48 + k * 18} -26 L${-30 + k * 18} 30" stroke="#d9a441" stroke-width="3"/>`).join('')}</g>`;
	}
	a.add(pasta);
	return a;
};

S['PF-COF-KETTLE'] = () => {
	const a = new Art(1200, 1200, BG.coffee, 81);
	const body = a.lg([[0, '#7c848b'], [0.25, '#e9ecee'], [0.4, '#ffffff'], [0.6, '#c9ced2'], [1, '#6f777d']], 0, 0, 1, 0);
	a.add(floorShadow(600, 930, 330, 50, 0.4));
	a.add(`<path d="M420 760 C330 760 300 600 240 420 C225 380 200 360 170 360" fill="none" stroke="#7c848b" stroke-width="34" stroke-linecap="round"/><path d="M420 760 C330 760 300 600 240 420 C225 380 200 360 170 360" fill="none" stroke="#e1e5e8" stroke-width="12" stroke-linecap="round" opacity=".9"/>`);
	a.add(`<path d="M800 520 C960 520 990 760 830 840" fill="none" stroke="#1e1d1c" stroke-width="44" stroke-linecap="round"/>`);
	a.add(`<path d="M400 500 L800 500 L860 900 Q600 940 340 900 Z" fill="${body}" stroke="${INK}" stroke-opacity=".3" stroke-width="2"/><ellipse cx="600" cy="500" rx="200" ry="34" fill="#aeb5bb"/><path d="M430 500 Q600 380 770 500" fill="${a.lg([[0, '#9aa2a8'], [0.4, '#f4f6f7'], [1, '#8d959c']], 0, 0, 1, 0)}"/>`);
	a.add(`<circle cx="600" cy="430" r="42" fill="#f4f6f7" stroke="#4b4f53" stroke-width="6"/><path d="M600 430 L620 404" stroke="#b3322b" stroke-width="5" stroke-linecap="round"/><path d="M570 446 A36 36 0 0 1 630 446" stroke="#22201d" stroke-width="2" fill="none" stroke-dasharray="3 5"/>`);
	a.add(`<path d="M470 540 L440 860" stroke="#fff" stroke-width="18" opacity=".55" stroke-linecap="round"/>`);
	a.add(`<g fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" opacity=".6"><path d="M160 300 c-30 -40 30 -60 0 -110"/><path d="M200 290 c-30 -40 30 -60 0 -110"/></g>`);
	return a;
};
S['PF-COF-GRIND'] = () => {
	const a = new Art(1200, 1200, BG.coffee, 82);
	beanDefs(a);
	const st = a.lg([[0, '#6f777d'], [0.25, '#d6dade'], [0.4, '#ffffff'], [0.65, '#b7bdc2'], [1, '#5e666c']], 0, 0, 1, 0);
	let knurl = '';
	for (let x = 470; x < 730; x += 12) knurl += `<path d="M${x} 560 L${x + 10} 640" stroke="#4b5257" stroke-width="3" opacity=".5"/>`;
	a.add(floorShadow(600, 980, 230, 40, 0.4));
	a.add(`<g>${cylinder(a, { cx: 600, top: 400, w: 280, hgt: 560, ry: 36, body: st })}${knurl}<ellipse cx="600" cy="400" rx="140" ry="36" fill="${a.lg([[0, '#f4f6f7'], [1, '#9aa2a8']], 0, 0, 1, 1)}"/><rect x="584" y="330" width="32" height="70" fill="#5e666c"/><path d="M600 340 L860 260" stroke="#3b3f43" stroke-width="26" stroke-linecap="round"/><ellipse cx="880" cy="250" rx="40" ry="56" fill="${a.lg([[0, '#3a2618'], [0.45, '#8a5a33'], [1, '#3a2618']], 0, 0, 1, 0)}"/><path d="M470 700 L730 700" stroke="#3b3f43" stroke-width="6" opacity=".6"/></g>`);
	a.add(scatter(a, 22, [160, 860, 900, 220], (x, y, k) => bean(x, y, 1.15, k * 360)));
	return a;
};

S['PF-KIT-KNIFE'] = () => {
	const a = new Art(1200, 1200, BG.kits, 91);
	a.add(`<g transform="translate(600 600) rotate(-6)" filter="url(#shadow)"><rect x="-480" y="-420" width="960" height="840" rx="14" fill="${a.lg([[0, '#d6b17d'], [1, '#b28854']], 0, 0, 1, 1)}"/><rect x="-440" y="-380" width="880" height="760" rx="8" fill="#2b2826"/><rect x="-440" y="-380" width="880" height="760" rx="8" fill="#000" filter="url(#rough)" opacity=".3"/>
<g transform="translate(-380 -300) scale(.68)">${knife(a, { type: 'gyuto', L: 760, H: 170, hl: 330, hh: 92, hy: 6, finish: 'damascus', handle: 'wa', wood: 'ho' })}</g>
<g transform="translate(-260 40)">${stoneBlock(a, 0, 120, 420, 120, [{ h: 40, top: ['#f3eee3', '#ddd5c5'], side: ['#efe9dc', '#cfc6b4'] }, { h: 44, top: ['#5d7f9b', '#3f6380'], side: ['#5e7f99', '#3b5c77'] }])}</g>
<g transform="translate(-380 330)"><rect x="0" y="-16" width="560" height="32" rx="16" fill="${a.lg([[0, '#cfcac0'], [0.4, '#fbf9f4'], [1, '#bdb6a9']], 0, 0, 0, 1)}"/><path d="M560 -24 L760 -28 Q790 0 760 28 L560 24 Z" fill="#1c1a19"/></g>
<rect x="250" y="-120" width="150" height="200" rx="8" fill="#f3ece2"/><path d="M270 -80 L380 -80 M270 -50 L380 -50 M270 -20 L350 -20" stroke="#b8572b" stroke-width="6"/><circle cx="325" cy="40" r="22" fill="none" stroke="#22201d" stroke-width="4"/></g>`);
	return a;
};
S['PF-KIT-CARBON'] = () => {
	const a = new Art(1200, 1200, BG.kits, 92);
	a.add(skillet(a, { cx: 450, cy: 480, r: 270, ang: -18, kind: 'carbon', bg: BG.kits }));
	let mail = '';
	for (let x = 0; x < 9; x++) for (let y = 0; y < 7; y++) mail += `<circle cx="${x * 26 + (y % 2) * 13}" cy="${y * 22}" r="12" fill="none" stroke="${a.lg(STEEL, 0, 0, 1, 1)}" stroke-width="5"/>`;
	a.add(`<g transform="translate(220 860) rotate(-10)" filter="url(#shadowS)">${mail}</g>`);
	a.add(`<g transform="translate(830 880)" filter="url(#shadow)"><circle r="140" fill="${a.lg([[0, '#f1f3f4'], [1, '#8d959c']], 0, 0, 1, 1)}"/><circle r="120" fill="#e8d9b0"/><circle r="84" fill="#d9a441"/><path d="M-50 -10 L50 -10 M-40 18 L40 18" stroke="#22201d" stroke-width="8"/></g>`);
	a.add(`<g transform="translate(900 360) rotate(24)" filter="url(#shadowS)"><rect x="-70" y="-180" width="140" height="360" rx="20" fill="#e7dfd1"/>${Array.from({ length: 12 }, (_, i) => `<path d="M-70 ${-170 + i * 30} L70 ${-170 + i * 30}" stroke="#cfc4b0" stroke-width="3"/>`).join('')}<path d="M-70 -150 L70 -150" stroke="#b8572b" stroke-width="10"/></g>`);
	return a;
};

/* ------------------------------------------------------------------ */
/* Journal covers (1600 × 1000)                                        */
/* ------------------------------------------------------------------ */
const POSTS = {};
POSTS['carbon-steel-vs-stainless-knives'] = () => {
	const a = new Art(1600, 1000, '#dfe4df', 101);
	a.add(`<rect x="800" width="800" height="1000" fill="#2b2a28" opacity=".88"/>`);
	const k1 = { type: 'gyuto', L: 720, H: 170, hl: 320, hh: 90, hy: 6, finish: 'kurouchi', handle: 'wa', wood: 'chestnut' };
	const k2 = { type: 'gyuto', L: 720, H: 170, hl: 320, hh: 92, hy: 4, finish: 'stainless', handle: 'western', bolster: true };
	a.add(`<g transform="translate(420 520) rotate(-60) scale(.72) translate(-520 -85)" filter="url(#shadow)">${knife(a, k1)}</g>`);
	a.add(`<g transform="translate(1180 480) rotate(-60) scale(.72) translate(-520 -85)" filter="url(#shadow)">${knife(a, k2)}</g>`);
	return a;
};
POSTS['how-to-season-a-carbon-steel-pan'] = () => {
	const a = new Art(1600, 1000, '#2b2a28', 102);
	['bare', 'bronze', 'carbon'].forEach((k, i) => a.add(skillet(a, { cx: 300 + i * 480, cy: 470, r: 190, ang: 90, kind: k, handleLen: 220, bg: '#2b2a28' })));
	return a;
};
POSTS['whetstone-grits-explained'] = () => {
	const a = new Art(1600, 1000, '#e3dfd6', 103);
	const st = [
		{ top: ['#6f6f6c', '#4a4a48'], side: ['#5c5c5a', '#3c3c3a'] },
		{ top: ['#d9894e', '#b8652e'], side: ['#c97a42', '#9c5424'] },
		{ top: ['#f3eee3', '#ddd5c5'], side: ['#efe9dc', '#cfc6b4'] },
	];
	st.forEach((s, i) => {
		a.add(`<g filter="url(#shadow)">${stoneBlock(a, 140 + i * 470, 640, 300, 160, [{ h: 70, top: s.top, side: s.side }, { h: 40, top: ['#d8b27a', '#b98d55'], side: ['#c9a06a', '#9c7444'] }])}</g>`);
		a.add(`<text x="${330 + i * 470}" y="${830}" font-family="Consolas, 'Courier New', monospace" font-size="54" font-weight="700" text-anchor="middle" fill="#22201d">#${[400, 1000, 6000][i]}</text>`);
	});
	return a;
};

module.exports = { S, POSTS };
