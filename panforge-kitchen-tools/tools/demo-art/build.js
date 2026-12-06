/**
 * Build Panforge demo images.
 *
 *   node build.js            # all images
 *   node build.js PF-PAN-CS28 carbon-steel-vs-stainless-knives   # only these
 *
 * Writes SVG to ./out, renders PNG with headless Chrome, then JPEG (via PHP GD) into
 * wp-content/plugins/panforge-core/assets/demo/{products,posts}/.
 */
'use strict';

const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');
const { S, POSTS } = require('./scenes');

const ROOT = path.resolve(__dirname, '..', '..');
const DEST = path.join(ROOT, 'panforge', 'wp-content', 'plugins', 'panforge-core', 'assets', 'demo');
const OUT = path.join(__dirname, 'out');
const CHROME = process.env.CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const PHP = process.env.PHP || 'C:/wamp64/bin/php/php8.2.36/php.exe';

const only = process.argv.slice(2);
fs.mkdirSync(OUT, { recursive: true });

const jobs = [
	...Object.entries(S).map(([k, fn]) => ({ key: k, fn, dir: 'products' })),
	...Object.entries(POSTS).map(([k, fn]) => ({ key: k, fn, dir: 'posts' })),
].filter((j) => !only.length || only.includes(j.key));

for (const j of jobs) {
	const art = j.fn();
	const svgFile = path.join(OUT, `${j.key}.svg`);
	const htmlFile = path.join(OUT, `${j.key}.html`);
	const pngFile = path.join(OUT, `${j.key}.png`);
	fs.writeFileSync(svgFile, art.toString());
	fs.writeFileSync(htmlFile, `<!doctype html><html><head><style>html,body{margin:0;padding:0;overflow:hidden;background:#fff}svg{display:block}</style></head><body>${art.toString()}</body></html>`);
	execFileSync(CHROME, [
		'--headless=new', '--disable-gpu', '--hide-scrollbars', '--force-device-scale-factor=1',
		`--user-data-dir=${path.join(OUT, '.chrome')}`,
		`--window-size=${art.w},${art.h}`, `--screenshot=${pngFile}`, 'file:///' + htmlFile.replace(/\\/g, '/'),
	], { stdio: 'ignore' });
	const dest = path.join(DEST, j.dir);
	fs.mkdirSync(dest, { recursive: true });
	execFileSync(PHP, [path.join(__dirname, 'to-jpeg.php'), pngFile, path.join(dest, `${j.key}.jpg`), String(art.w), String(art.h)], { stdio: 'inherit' });
	console.log(`✓ ${j.dir}/${j.key}.jpg`);
}
