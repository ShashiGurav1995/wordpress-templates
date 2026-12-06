/**
 * Panforge demo art: shared drawing helpers.
 * Every image is an SVG drawn on a 1200 × 1200 (or 1600 × 1000) canvas, lit from the top-left.
 */
'use strict';

let uid = 0;
const id = (p) => `${p}${++uid}`;

/** Seeded PRNG so textures are stable between builds. */
function rng(seed) {
	let a = seed >>> 0;
	return () => {
		a |= 0; a = (a + 0x6d2b79f5) | 0;
		let t = Math.imul(a ^ (a >>> 15), 1 | a);
		t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
		return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
	};
}

const INK = '#22201d';

class Art {
	constructor(w = 1200, h = 1200, bg = '#e4e8e4', seed = 1) {
		this.w = w; this.h = h; this.bg = bg;
		this.defs = [];
		this.body = [];
		this.r = rng(seed);
	}
	def(s) { this.defs.push(s); }
	add(s) { this.body.push(s); return this; }
	/** Linear gradient; coords in objectBoundingBox unless user=true. */
	lg(stops, x1 = 0, y1 = 0, x2 = 0, y2 = 1, user = false) {
		const g = id('lg');
		this.def(`<linearGradient id="${g}" x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}"${user ? ' gradientUnits="userSpaceOnUse"' : ''}>${stopTags(stops)}</linearGradient>`);
		return `url(#${g})`;
	}
	rg(stops, cx = 0.5, cy = 0.5, r = 0.5, fx = null, fy = null, user = false) {
		const g = id('rg');
		this.def(`<radialGradient id="${g}" cx="${cx}" cy="${cy}" r="${r}"${fx !== null ? ` fx="${fx}" fy="${fy}"` : ''}${user ? ' gradientUnits="userSpaceOnUse"' : ''}>${stopTags(stops)}</radialGradient>`);
		return `url(#${g})`;
	}
	clip(shape) {
		const c = id('cp');
		this.def(`<clipPath id="${c}">${shape}</clipPath>`);
		return `url(#${c})`;
	}
	toString() {
		const { w, h, bg } = this;
		const light = this.rg([[0, '#ffffff', 0.55], [1, '#ffffff', 0]], 0.28, 0.2, 0.75);
		const vig = this.rg([[0.55, INK, 0], [1, INK, 0.13]], 0.5, 0.45, 0.78);
		return `<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}" viewBox="0 0 ${w} ${h}">
<defs>
<filter id="shadow" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur in="SourceAlpha" stdDeviation="20"/><feOffset dx="22" dy="30" result="b"/><feComponentTransfer><feFuncA type="linear" slope=".32"/></feComponentTransfer><feMerge><feMergeNode/><feMergeNode in="SourceGraphic"/></feMerge></filter>
<filter id="shadowS" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur in="SourceAlpha" stdDeviation="7"/><feOffset dx="7" dy="10" result="b"/><feComponentTransfer><feFuncA type="linear" slope=".3"/></feComponentTransfer><feMerge><feMergeNode/><feMergeNode in="SourceGraphic"/></feMerge></filter>
<filter id="blur" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="18"/></filter>
<filter id="grain" x="0" y="0" width="100%" height="100%"><feTurbulence type="fractalNoise" baseFrequency=".85" numOctaves="2" seed="7"/><feColorMatrix values="0 0 0 0 .13  0 0 0 0 .12  0 0 0 0 .11  0 0 0 .9 0"/></filter>
<filter id="rough" x="0" y="0" width="100%" height="100%"><feTurbulence type="fractalNoise" baseFrequency=".35" numOctaves="3" seed="3"/><feColorMatrix values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 .55 0"/><feComposite in2="SourceGraphic" operator="in"/></filter>
${this.defs.join('\n')}
</defs>
<rect width="${w}" height="${h}" fill="${bg}"/>
<rect width="${w}" height="${h}" fill="${light}"/>
${this.body.join('\n')}
<rect width="${w}" height="${h}" fill="${vig}"/>
<rect width="${w}" height="${h}" filter="url(#grain)" opacity=".07"/>
</svg>`;
	}
}

function stopTags(stops) {
	return stops.map(([o, c, a = 1]) => `<stop offset="${o}" stop-color="${c}"${a !== 1 ? ` stop-opacity="${a}"` : ''}/>`).join('');
}

const f = (n) => Math.round(n * 10) / 10;

/* ------------------------------------------------------------------ */
/* Palettes                                                            */
/* ------------------------------------------------------------------ */
const STEEL = [[0, '#7c848b'], [0.14, '#b4bbc1'], [0.46, '#eceff1'], [0.78, '#cdd2d6'], [1, '#a7afb5']];
const STEEL_H = (a) => a.lg(STEEL, 0, 0, 0, 1);
const WOOD = {
	ho: ['#9c7b4e', '#c9a873', '#e0c592'],
	chestnut: ['#5c3a20', '#8a5a33', '#a8754a'],
	walnut: ['#3a2618', '#5a3a24', '#7a5236'],
	olive: ['#7a6a4a', '#b39c6e', '#d4c194'],
	beech: ['#c49a62', '#dcb886', '#ecd3a8'],
	maple: ['#cfae7c', '#e6cda0', '#f2e2c2'],
};

/* ------------------------------------------------------------------ */
/* Knives                                                              */
/* ------------------------------------------------------------------ */
function bladePath(type, L, H) {
	switch (type) {
		case 'santoku':
			return `M0 ${f(0.9 * H)} C${f(0.1 * L)} ${f(0.55 * H)} ${f(0.28 * L)} ${f(0.04 * H)} ${f(0.55 * L)} ${f(0.015 * H)} L${L} 0 L${L} ${H} L${f(0.3 * L)} ${H} C${f(0.14 * L)} ${H} ${f(0.05 * L)} ${f(0.98 * H)} 0 ${f(0.9 * H)} Z`;
		case 'nakiri':
			return `M${f(0.015 * L)} ${f(0.03 * H)} Q${f(0.015 * L)} 0 ${f(0.04 * L)} 0 L${L} 0 L${L} ${H} L${f(0.03 * L)} ${H} Q0 ${H} 0 ${f(0.9 * H)} Z`;
		case 'bread':
			return `M0 ${f(0.55 * H)} C0 ${f(0.12 * H)} ${f(0.04 * L)} 0 ${f(0.1 * L)} 0 L${L} 0 L${L} ${H} L${f(0.07 * L)} ${H} C${f(0.025 * L)} ${H} 0 ${f(0.85 * H)} 0 ${f(0.55 * H)} Z`;
		default: // gyuto / petty / chef
			return `M0 ${f(0.4 * H)} C${f(0.12 * L)} ${f(0.17 * H)} ${f(0.26 * L)} ${f(0.05 * H)} ${f(0.42 * L)} ${f(0.025 * H)} L${L} 0 L${L} ${H} L${f(0.46 * L)} ${H} C${f(0.2 * L)} ${H} ${f(0.07 * L)} ${f(0.8 * H)} 0 ${f(0.4 * H)} Z`;
	}
}

/**
 * Knife lying flat, tip at local x=0, spine at y=0. Returns an SVG group string.
 * o: { type, L, H, hl, hh, hy, finish: stainless|damascus|kurouchi|carbon, handle: wa|western, wood, bolster }
 */
function knife(a, o) {
	const { type = 'gyuto', L, H, hl, hh, hy = -0.04 * H, finish = 'stainless', handle = 'wa', wood = 'ho', bolster = false } = o;
	const p = bladePath(type, L, H);
	const cp = a.clip(`<path d="${p}"/>`);
	const bevel = type === 'bread' ? 0.22 * H : 0.2 * H;
	const face = {
		stainless: STEEL,
		damascus: [[0, '#6f777e'], [0.18, '#a3aab0'], [0.5, '#d6dade'], [0.8, '#bfc5ca'], [1, '#9ea6ac']],
		carbon: [[0, '#7d8082'], [0.2, '#aeb1b2'], [0.55, '#dcdcda'], [0.85, '#c3c4c2'], [1, '#a3a6a6']],
		kurouchi: [[0, '#8a8d8f'], [0.3, '#b9bcbd'], [0.6, '#e2e3e2'], [1, '#b6b9ba']],
	}[finish];
	const faceFill = a.lg(face, 0, 0, 0, H, true);
	const bevelFill = a.lg([[0, '#dfe3e6'], [0.6, '#f8fafb'], [1, '#ffffff']], 0, H - bevel, 0, H, true);
	let g = `<g clip-path="${cp}"><path d="${p}" fill="${bevelFill}"/><path d="${p}" transform="translate(0 ${-bevel})" fill="${faceFill}"/>`;

	if (finish === 'damascus') {
		let lines = '';
		for (let i = 0; i < 16; i++) {
			const base = (i / 15) * (H - bevel) * 1.05;
			const amp = 6 + a.r() * 10, fr = 0.012 + a.r() * 0.01, ph = a.r() * 6;
			let d = '';
			for (let x = 0; x <= L; x += 14) d += `${x ? 'L' : 'M'}${x} ${f(base + amp * Math.sin(x * fr + ph) + 4 * Math.sin(x * 0.05 + ph * 2))}`;
			lines += `<path d="${d}" fill="none" stroke="${i % 2 ? '#f6f8f9' : '#59616a'}" stroke-width="${i % 2 ? 3 : 2.2}" opacity="${i % 2 ? 0.55 : 0.4}"/>`;
		}
		g += `<g transform="translate(0 ${-bevel})" clip-path="${cp}"><g transform="translate(0 ${bevel})">${lines}</g></g>`;
		g += `<path d="${p}" transform="translate(0 ${-bevel})" fill="none" stroke="#8b939a" stroke-width="2" opacity=".6"/>`;
	}
	if (finish === 'kurouchi') {
		let d = `M0 -10 L${L} -10 L${L} ${f(0.5 * H)}`;
		for (let x = L; x >= 0; x -= 18) d += ` L${x} ${f(0.44 * H + Math.sin(x * 0.04) * 6 + (a.r() - 0.5) * 9)}`;
		d += ' Z';
		g += `<path d="${d}" fill="#2c2a28"/><path d="${d}" fill="#4a4642" filter="url(#rough)" opacity=".9"/>`;
	}
	// Shinogi / bevel line and a polished edge.
	g += `<path d="${p}" transform="translate(0 ${-bevel})" fill="none" stroke="#ffffff" stroke-width="2.5" opacity=".7"/>`;
	g += '</g>';
	if (type === 'bread') {
		let s = `M${f(0.06 * L)} ${H}`;
		for (let x = 0.06 * L; x < L - 20; x += 26) s += ` q13 -9 26 0`;
		g += `<path d="${s}" fill="none" stroke="#9aa2a8" stroke-width="3"/>`;
	}
	g += `<path d="${p}" fill="none" stroke="${INK}" stroke-opacity=".35" stroke-width="2"/>`;
	g += `<path d="M${f(0.42 * L)} 2 L${L} 1" stroke="#ffffff" stroke-width="2" opacity=".5"/>`;

	// Handle.
	let h = '';
	if (handle === 'wa') {
		const fl = 0.15 * hl;
		const w = WOOD[wood];
		const wf = a.lg([[0, w[0]], [0.2, w[1]], [0.24, w[2]], [0.5, w[2]], [0.74, w[1]], [0.78, w[0]], [1, w[0]]], 0, hy, 0, hy + hh, true);
		const hf = a.lg([[0, '#0f0e0d'], [0.3, '#3a3532'], [0.55, '#2a2624'], [1, '#0f0e0d']], 0, hy, 0, hy + hh, true);
		h += `<rect x="${L - 4}" y="${f(hy + hh * 0.38)}" width="10" height="${f(hh * 0.24)}" fill="#7b8389"/>`;
		h += `<rect x="${L + 4}" y="${f(hy)}" width="${f(fl)}" height="${f(hh)}" rx="${f(hh * 0.12)}" fill="${hf}"/>`;
		h += `<rect x="${f(L + fl)}" y="${f(hy)}" width="${f(hl - fl)}" height="${f(hh)}" rx="${f(hh * 0.2)}" fill="${wf}"/>`;
		let grain = '';
		for (let i = 0; i < 6; i++) {
			const yy = hy + hh * (0.15 + i * 0.14);
			grain += `<path d="M${f(L + fl + 10)} ${f(yy)} C${f(L + fl + hl * 0.3)} ${f(yy + (a.r() - 0.5) * 10)} ${f(L + hl * 0.7)} ${f(yy + (a.r() - 0.5) * 10)} ${f(L + hl - 12)} ${f(yy + (a.r() - 0.5) * 6)}" fill="none" stroke="${w[0]}" stroke-width="1.6" opacity=".45"/>`;
		}
		h += grain + `<rect x="${f(L + fl)}" y="${f(hy)}" width="${f(hl - fl)}" height="${f(hh)}" rx="${f(hh * 0.2)}" fill="none" stroke="${INK}" stroke-opacity=".35" stroke-width="2"/>`;
	} else {
		const hf = a.lg([[0, '#0d0c0c'], [0.25, '#2f2d2c'], [0.45, '#3c3a38'], [0.7, '#1c1b1a'], [1, '#0b0a0a']], 0, hy, 0, hy + hh, true);
		const hp = `M${L} ${f(hy + hh * 0.02)} C${f(L + hl * 0.4)} ${f(hy - hh * 0.04)} ${f(L + hl * 0.75)} ${f(hy + hh * 0.02)} ${f(L + hl * 0.93)} ${f(hy - hh * 0.03)} Q${f(L + hl)} ${f(hy + hh * 0.3)} ${f(L + hl * 0.97)} ${f(hy + hh * 0.98)} C${f(L + hl * 0.7)} ${f(hy + hh * 1.06)} ${f(L + hl * 0.4)} ${f(hy + hh * 0.96)} ${L} ${f(hy + hh)} Z`;
		h += `<path d="${hp}" fill="${hf}" stroke="${INK}" stroke-opacity=".5" stroke-width="2"/>`;
		h += `<path d="M${L + 8} ${f(hy + hh * 0.5)} L${f(L + hl * 0.95)} ${f(hy + hh * 0.5)}" stroke="#9aa2a8" stroke-width="3" opacity=".7"/>`;
		for (const t of [0.28, 0.55, 0.8]) {
			const cx = L + hl * t, cy = hy + hh * 0.5;
			h += `<circle cx="${f(cx)}" cy="${f(cy)}" r="${f(hh * 0.11)}" fill="${a.rg([[0, '#ffffff'], [0.5, '#c9ced2'], [1, '#7c848b']], 0.35, 0.35, 0.7)}" stroke="#4b4f53" stroke-width="1.5"/>`;
		}
		if (bolster) {
			const bf = a.lg(STEEL, 0, hy, 0, H * 1.05, true);
			h += `<path d="M${f(L - 16)} ${f(hy)} L${L + 22} ${f(hy - 2)} L${L + 22} ${f(hy + hh + 2)} Q${L + 10} ${f(H * 1.04)} ${f(L - 12)} ${f(H * 1.03)} Z" fill="${bf}" stroke="${INK}" stroke-opacity=".35" stroke-width="2"/>`;
		}
	}
	return `<g>${g}${h}</g>`;
}

/* ------------------------------------------------------------------ */
/* Round cookware seen from above                                      */
/* ------------------------------------------------------------------ */
function skillet(a, o) {
	const { cx, cy, r, ang = -25, kind = 'carbon', handleLen = r * 1.15, bg = '#e8e2da' } = o;
	const pal = kind === 'castiron'
		? { rim: ['#5a5550', '#2a2725', '#151312'], wall: ['#0e0d0c', '#2a2725', '#4a4540'], floor: ['#3a3633', '#221f1d', '#161413'] }
		: kind === 'bare'
			? { rim: ['#f1f3f4', '#aeb5ba', '#7c848b'], wall: ['#6f777d', '#b7bdc2', '#e9ecee'], floor: ['#d8dcdf', '#b9bfc4', '#9aa2a8'] }
			: kind === 'bronze'
				? { rim: ['#d9b48a', '#8f6a46', '#4a3523'], wall: ['#3a2a1d', '#7d5a3b', '#b8895c'], floor: ['#a57b52', '#7a5536', '#5a3d27'] }
				: { rim: ['#6a6f78', '#2f3238', '#17181b'], wall: ['#101113', '#2b2e33', '#4e535c'], floor: ['#3b3e45', '#25272c', '#1a1b1e'] };
	const rim = a.lg([[0, pal.rim[0]], [0.5, pal.rim[1]], [1, pal.rim[2]]], 0.15, 0.1, 0.85, 0.9);
	const wall = a.lg([[0, pal.wall[0]], [0.5, pal.wall[1]], [1, pal.wall[2]]], 0.2, 0.15, 0.8, 0.85);
	const floor = a.lg([[0, pal.floor[0]], [0.55, pal.floor[1]], [1, pal.floor[2]]], 0.2, 0.15, 0.8, 0.9);
	let s = `<g transform="translate(${cx} ${cy}) rotate(${ang})" filter="url(#shadow)">`;
	// Handle.
	if (kind === 'castiron') {
		const hf = a.lg([[0, '#4a4540'], [0.45, '#2a2725'], [1, '#121110']], 0, 0, 0, 1);
		s += `<path d="M${f(r * 0.8)} ${f(-r * 0.2)} L${f(r + handleLen)} ${f(-r * 0.12)} Q${f(r + handleLen + r * 0.14)} 0 ${f(r + handleLen)} ${f(r * 0.12)} L${f(r * 0.8)} ${f(r * 0.2)} Z" fill="${hf}"/>`;
		s += `<circle cx="${f(r + handleLen * 0.88)}" cy="0" r="${f(r * 0.055)}" fill="${bg}" stroke="#0e0d0c" stroke-width="4"/>`;
		s += `<path d="M${f(-r * 0.86)} ${f(-r * 0.3)} Q${f(-r * 1.28)} ${f(-r * 0.24)} ${f(-r * 1.28)} 0 Q${f(-r * 1.28)} ${f(r * 0.24)} ${f(-r * 0.86)} ${f(r * 0.3)} Z" fill="${hf}"/>`;
		s += `<path d="M${f(-r * 0.98)} ${f(-r * 0.16)} Q${f(-r * 1.14)} 0 ${f(-r * 0.98)} ${f(r * 0.16)}" fill="none" stroke="${bg}" stroke-width="${f(r * 0.06)}" stroke-linecap="round" opacity=".9"/>`;
	} else {
		const hf = a.lg(kind === 'bronze' ? [[0, '#5a4231'], [0.5, '#a07a55'], [1, '#4a3424']] : [[0, '#3a3d42'], [0.45, '#8b9097'], [0.55, '#5d6168'], [1, '#202226']], 0, 0, 0, 1);
		s += `<path d="M${f(r * 0.82)} ${f(-r * 0.13)} C${f(r * 1.25)} ${f(-r * 0.09)} ${f(r + handleLen * 0.8)} ${f(-r * 0.075)} ${f(r + handleLen)} ${f(-r * 0.08)} Q${f(r + handleLen + r * 0.09)} 0 ${f(r + handleLen)} ${f(r * 0.08)} C${f(r + handleLen * 0.8)} ${f(r * 0.075)} ${f(r * 1.25)} ${f(r * 0.09)} ${f(r * 0.82)} ${f(r * 0.13)} Z" fill="${hf}"/>`;
		s += `<circle cx="${f(r + handleLen * 0.9)}" cy="0" r="${f(r * 0.035)}" fill="${bg}" stroke="#18191c" stroke-width="3"/>`;
	}
	s += `<circle r="${r}" fill="${rim}"/>`;
	s += `<circle r="${f(r * 0.93)}" fill="${wall}"/>`;
	s += `<circle r="${f(r * 0.74)}" fill="${floor}"/>`;
	if (kind === 'carbon') {
		s += `<circle r="${f(r * 0.74)}" fill="${a.rg([[0, '#c08a52', 0.28], [0.6, '#5b6b8a', 0.18], [1, '#000000', 0]], 0.45, 0.45, 0.6)}"/>`;
	}
	if (kind === 'castiron') {
		s += `<circle r="${f(r * 0.74)}" fill="#3a3633" filter="url(#rough)" opacity=".35"/>`;
		for (const sgn of [-1, 1]) s += `<path d="M${f(-r * 0.12)} ${f(sgn * r * 0.995)} Q0 ${f(sgn * r * 1.07)} ${f(r * 0.12)} ${f(sgn * r * 0.995)}" fill="${rim}"/>`;
	}
	if (kind !== 'castiron') {
		for (const sgn of [-1, 1]) s += `<circle cx="${f(r * 0.86)}" cy="${f(sgn * r * 0.065)}" r="${f(r * 0.026)}" fill="${a.rg([[0, '#d2d6da'], [1, '#4b4f55']], 0.35, 0.35, 0.7)}"/>`;
	}
	s += `<path d="M${f(-r * 0.68)} ${f(-r * 0.52)} A${f(r * 0.965)} ${f(r * 0.965)} 0 0 1 ${f(r * 0.1)} ${f(-r * 0.96)}" fill="none" stroke="#ffffff" stroke-width="${f(r * 0.03)}" stroke-linecap="round" opacity=".45"/>`;
	s += `<ellipse cx="${f(-r * 0.25)}" cy="${f(-r * 0.25)}" rx="${f(r * 0.32)}" ry="${f(r * 0.16)}" transform="rotate(-40 ${f(-r * 0.25)} ${f(-r * 0.25)})" fill="#ffffff" opacity=".07"/>`;
	s += '</g>';
	return s;
}

/** Upright cylinder in a gentle 3/4 view (saucepans, ovens, grinders). Returns body + interior. */
function cylinder(a, o) {
	const { cx, top, w, hgt, ry = w * 0.16, body, rimFill, inside, stroke = INK } = o;
	const x0 = cx - w / 2, x1 = cx + w / 2, bot = top + hgt;
	let s = `<path d="M${f(x0)} ${f(top)} L${f(x0)} ${f(bot)} A${f(w / 2)} ${f(ry)} 0 0 0 ${f(x1)} ${f(bot)} L${f(x1)} ${f(top)} Z" fill="${body}" stroke="${stroke}" stroke-opacity=".3" stroke-width="2"/>`;
	if (rimFill) s += `<ellipse cx="${cx}" cy="${top}" rx="${f(w / 2)}" ry="${f(ry)}" fill="${rimFill}"/>`;
	if (inside) s += `<ellipse cx="${cx}" cy="${f(top + 2)}" rx="${f(w / 2 - 12)}" ry="${f(ry - 6)}" fill="${inside}"/>`;
	return s;
}

/** Soft contact shadow for upright objects. */
function floorShadow(cx, cy, rx, ry, op = 0.28) {
	return `<ellipse cx="${cx}" cy="${cy}" rx="${rx}" ry="${ry}" fill="${INK}" opacity="${op}" filter="url(#blur)"/>`;
}

/* ------------------------------------------------------------------ */
/* Small props                                                         */
/* ------------------------------------------------------------------ */
function leaf(x, y, s, rot, col = '#5f7f55') {
	return `<g transform="translate(${f(x)} ${f(y)}) rotate(${f(rot)}) scale(${s})"><path d="M0 0 C20 -18 60 -18 80 0 C60 18 20 18 0 0 Z" fill="${col}"/><path d="M4 0 L74 0" stroke="#ffffff" stroke-opacity=".35" stroke-width="2"/></g>`;
}
function bean(x, y, s, rot) {
	return `<g transform="translate(${f(x)} ${f(y)}) rotate(${f(rot)}) scale(${s})" filter="url(#shadowS)"><ellipse rx="22" ry="15" fill="#4a2c1a"/><ellipse rx="22" ry="15" fill="url(#beanHi)"/><path d="M-18 0 C-6 -6 6 6 18 0" stroke="#1e110a" stroke-width="3" fill="none"/></g>`;
}
function beanDefs(a) {
	a.def('<radialGradient id="beanHi" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#a0704a" stop-opacity=".9"/><stop offset="1" stop-color="#2a170c" stop-opacity="0"/></radialGradient>');
}
function scatter(a, n, box, fn) {
	let s = '';
	for (let i = 0; i < n; i++) s += fn(box[0] + a.r() * box[2], box[1] + a.r() * box[3], a.r());
	return s;
}

module.exports = { Art, knife, skillet, cylinder, floorShadow, leaf, bean, beanDefs, scatter, STEEL, STEEL_H, WOOD, INK, f, rng };
