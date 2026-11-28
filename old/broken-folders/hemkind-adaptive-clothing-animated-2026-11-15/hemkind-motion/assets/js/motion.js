/**
 * Hemkind Motion — animation engine (no dependencies; jQuery only used to hear WooCommerce's added_to_cart).
 *
 * Runs only while <html> has `hk-motion` (set before first paint when motion is allowed).
 * Turning on "Reduce motion" (display panel) or the OS setting stops every loop live and reveals all content.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var reduceMQ = window.matchMedia('(prefers-reduced-motion: reduce)');
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var L = window.hemkindMotion || { pause: 'Pause', play: 'Play', view: 'View', shop: 'Shop' };

  var on = false;
  var initialised = false;
  var revealIO, drawIO, countIO;
  var rafTick = 0;
  var lastY = window.scrollY;
  var velocity = 0;
  var lastSkew = 0;
  var scrollTicking = false;
  var scrubs = [];
  var depths = [];
  var header = document.querySelector('.site-header');
  var zip, cursor, threads, marquee;

  function allowed() { return !reduceMQ.matches && !root.classList.contains('hk-reduce-motion'); }
  function all(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
  function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

  /* ------------------------------------------------------------------
   * Reveal choreography: [selector, variant]
   * ---------------------------------------------------------------- */
  var GROUPS = [
    ['.hero h1', 'hero-split'],
    ['.section-title, .page-title, .page-hero h1, .shop-hero h1, .not-found h1', 'split'],
    ['.eyebrow:not(.eyebrow--pill)', 'scr'],
    ['.trust-list li, .help-strip-list li', 'slide'],
    ['.need-card', 'unfold'],
    ['.cat-card', 'spin'],
    ['.hk-card, .woocommerce ul.products li.product', 'drop'],
    ['.steps', 'line'],
    ['.steps li', 'stitch'],
    ['.closure-card', 'snap'],
    ['.review-card, .plan', 'flip'],
    ['.value', 'pop'],
    ['.newsletter, .booking-promo-art, .page-hero-grid, .shop-hero-grid, .compare-empty, .review-empty, .rating-summary', 'iris'],
    ['.closure-meter, .rating-bars .bar i, .hk-ship-track span', 'grow'],
    ['.booking-promo-copy, .split > div:first-child, .section-intro, .price-row, .hk-table tbody tr, .review-item, .aside-card, .form-card, .hk-faq details, .post-card, .status-list li, .rating-bars li, .hk-filter-group, .need-pills a, .footer-grid > div, .hk-adaptive-summary, .hk-assurance, .woocommerce-tabs, .cart_totals, .woocommerce-checkout #order_review, .hk-empty', 'rise']
  ];

  function prepareReveals() {
    GROUPS.forEach(function (group) {
      all(group[0]).forEach(function (el) {
        if (el.hasAttribute('data-reveal') || el.closest('.hk-intro, .mobile-nav, .header-panel')) return;
        var type = group[1];
        var siblings = el.parentNode ? el.parentNode.children : [];
        var index = Array.prototype.indexOf.call(siblings, el);

        if (type === 'hero-split') {
          split(el);
          el.setAttribute('data-reveal', 'split');
          el.classList.add('is-in'); // timed purely by CSS (after the intro)
          return;
        }
        el.setAttribute('data-reveal', type);
        el.style.setProperty('--d', (Math.min(Math.max(index, 0), 9) * 0.075).toFixed(3) + 's');
        if (type === 'drop') el.style.setProperty('--r', (Math.random() * 12 - 6).toFixed(1) + 'deg');
        if (type === 'snap') el.setAttribute('data-side', index % 2 ? 'r' : 'l');
        if (type === 'split') split(el);
        revealIO.observe(el);
      });
    });
  }

  function reveal(el) {
    el.classList.add('is-in');
    if (el.getAttribute('data-reveal') === 'scr') scramble(el);
    all('.hk-draw:not(.hk-draw-go)', el).forEach(function (svg) {
      svg.classList.add('hk-draw-go');
      drawIO.unobserve(svg);
    });
  }

  /* Split a heading's text into masked words (keeps real words for screen readers). */
  function split(el) {
    if (el.getAttribute('data-split')) return;
    el.setAttribute('data-split', '1');
    var i = 0;
    Array.prototype.slice.call(el.childNodes).forEach(function (node) {
      if (node.nodeType !== 3 || !node.nodeValue.trim()) return;
      var frag = document.createDocumentFragment();
      node.nodeValue.split(/(\s+)/).forEach(function (part) {
        if (!part) return;
        if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
        var outer = document.createElement('span');
        var inner = document.createElement('span');
        outer.className = 'hk-w';
        inner.className = 'hk-wi';
        inner.style.setProperty('--i', i++);
        inner.textContent = part;
        outer.appendChild(inner);
        frag.appendChild(outer);
      });
      node.parentNode.replaceChild(frag, node);
    });
    el.classList.add('hk-split');
  }

  /* Decoder-style scramble for eyebrow labels; the real text stays in a screen-reader span. */
  var GLYPHS = 'ABCDEFGHJKLMNPQRSTUVWXYZ+×✦';
  function scramble(el) {
    if (el.getAttribute('data-scr') || el.children.length) return;
    var text = el.textContent;
    if (!text.trim()) return;
    el.setAttribute('data-scr', '1');
    el.textContent = '';
    var sr = document.createElement('span');
    sr.className = 'screen-reader-text';
    sr.textContent = text;
    var vis = document.createElement('span');
    vis.setAttribute('aria-hidden', 'true');
    el.appendChild(sr);
    el.appendChild(vis);
    var start = performance.now();
    var dur = 650 + text.length * 22;
    (function step(now) {
      var p = clamp((now - start) / dur, 0, 1);
      var out = '';
      for (var i = 0; i < text.length; i++) {
        var ch = text.charAt(i);
        out += (ch === ' ' || i / text.length < p) ? ch : GLYPHS.charAt((Math.random() * GLYPHS.length) | 0);
      }
      vis.textContent = out;
      if (p < 1 && on) requestAnimationFrame(step); else vis.textContent = text;
    })(start);
  }

  /* Count numbers up from zero (first number in the element's text). */
  function countUp(el) {
    if (el.getAttribute('data-counted')) return;
    el.setAttribute('data-counted', '1');
    var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    var node;
    while ((node = walker.nextNode())) { if (/\d/.test(node.nodeValue)) break; }
    if (!node) return;
    var m = node.nodeValue.match(/\d+(?:[.,]\d+)?/);
    if (!m) return;
    var raw = m[0];
    var sep = raw.indexOf(',') > -1 ? ',' : '.';
    var dec = (raw.split(/[.,]/)[1] || '').length;
    var target = parseFloat(raw.replace(',', '.'));
    var before = node.nodeValue.slice(0, m.index);
    var after = node.nodeValue.slice(m.index + raw.length);
    var start = performance.now();
    (function step(now) {
      var p = clamp((now - start) / 1500, 0, 1);
      var eased = 1 - Math.pow(1 - p, 4);
      node.nodeValue = before + (target * eased).toFixed(dec).replace('.', sep) + after;
      if (p < 1 && on) requestAnimationFrame(step); else node.nodeValue = before + raw + after;
    })(start);
  }

  /* ------------------------------------------------------------------
   * Stitch-drawn SVG illustrations
   * ---------------------------------------------------------------- */
  function prepDraw(svg) {
    if (svg.getAttribute('data-draw')) return;
    svg.setAttribute('data-draw', '1');
    svg.classList.add('hk-draw');
    var k = 0;
    all('path, rect, circle, ellipse', svg).forEach(function (el) {
      var fill = (el.getAttribute('fill') || '').toLowerCase();
      var stroke = el.getAttribute('stroke');
      if (fill === '#f2a65a') { el.classList.add('hk-acc'); el.style.setProperty('--k', k++); return; }
      if (!stroke || stroke === 'none') return;
      if (el.getAttribute('stroke-dasharray')) { el.classList.add('hk-st'); return; }
      var len = 800;
      try { len = Math.ceil(el.getTotalLength()) + 4; } catch (e) { /* keep default */ }
      el.style.setProperty('--len', len);
      el.classList.add('hk-ln');
    });
    drawIO.observe(svg);
  }

  /* ------------------------------------------------------------------
   * Scroll: zipper progress, header tuck, scrubbed bands, parallax, velocity
   * ---------------------------------------------------------------- */
  function buildZip() {
    zip = document.createElement('div');
    zip.className = 'hk-zip-progress';
    zip.setAttribute('aria-hidden', 'true');
    zip.innerHTML = '<span class="track"></span><span class="fill"></span><span class="pull"></span>';
    document.body.appendChild(zip);
  }

  function onScroll() {
    if (!on || scrollTicking) return;
    scrollTicking = true;
    requestAnimationFrame(updateScroll);
  }

  function updateScroll() {
    scrollTicking = false;
    if (!on) return;
    var y = window.scrollY;
    var dy = y - lastY;
    var vh = window.innerHeight;
    lastY = y;
    velocity = velocity * 0.5 + dy * 0.5;
    if (dy !== 0 && marquee) marquee.dir = dy > 0 ? -1 : 1;

    var max = document.documentElement.scrollHeight - vh;
    if (zip) zip.style.setProperty('--sp', max > 0 ? (y / max).toFixed(4) : 0);

    if (header) {
      var busy = header.contains(document.activeElement) || document.querySelector('.panel-toggle[aria-expanded="true"]') || document.body.classList.contains('has-drawer');
      if (y > 260 && dy > 6 && !busy) header.classList.add('is-tucked');
      else if (dy < -6 || y < 260 || busy) header.classList.remove('is-tucked');
    }

    scrubs.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      el.style.setProperty('--p', clamp((vh - r.top) / (vh * 0.55), 0, 1).toFixed(3));
    });

    depths.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.bottom < -200 || r.top > vh + 200) return;
      var centre = (r.top + r.height / 2 - vh / 2) / vh;
      el.style.setProperty('--sy', (centre * parseFloat(el.getAttribute('data-depth')) * -100).toFixed(1));
    });

    var heroArt = document.querySelector('.hero-art');
    if (heroArt) heroArt.style.setProperty('--sy', Math.min(y, 900).toFixed(0));
  }

  /* ------------------------------------------------------------------
   * One rAF loop: velocity skew, marquee, cursor
   * ---------------------------------------------------------------- */
  function tick() {
    velocity *= 0.9;
    if (Math.abs(velocity) < 0.02) velocity = 0;
    var skew = clamp(velocity * 0.1, -3.5, 3.5);
    if (Math.abs(skew - lastSkew) > 0.01) {
      root.style.setProperty('--vskew', skew.toFixed(2) + 'deg');
      lastSkew = skew;
    }
    if (marquee) marquee.step();
    if (cursor) cursor.step();
    rafTick = requestAnimationFrame(tick);
  }

  /* Feature marquee: endless, follows scroll direction, speeds up and leans with scroll velocity. */
  function buildMarquee() {
    var el = document.querySelector('.hk-marquee');
    if (!el) return null;
    var track = el.querySelector('.hk-marquee-track');
    var list = track.querySelector('.hk-marquee-list');
    var btn = el.querySelector('.hk-marquee-toggle');
    if (!track.querySelector('[aria-hidden="true"]')) {
      for (var i = 0; i < 2; i++) {
        var clone = list.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        track.appendChild(clone);
      }
    }
    var api = { x: 0, dir: -1, paused: false, hover: false, visible: true };
    var io = new IntersectionObserver(function (entries) { api.visible = entries[0].isIntersecting; });
    io.observe(el);
    el.addEventListener('pointerenter', function () { api.hover = true; });
    el.addEventListener('pointerleave', function () { api.hover = false; });
    el.addEventListener('focusin', function () { api.hover = true; });
    el.addEventListener('focusout', function () { api.hover = false; });
    if (btn) {
      btn.hidden = false;
      btn.addEventListener('click', function () {
        api.paused = !api.paused;
        btn.setAttribute('aria-pressed', api.paused ? 'true' : 'false');
        btn.textContent = api.paused ? L.play : L.pause;
      });
    }
    api.step = function () {
      if (api.paused || api.hover || !api.visible) return;
      var w = list.offsetWidth;
      if (!w) return;
      api.x += api.dir * (0.7 + Math.min(9, Math.abs(velocity) * 0.12));
      if (api.x <= -w) api.x += w;
      if (api.x > 0) api.x -= w;
      track.style.transform = 'translate3d(' + api.x.toFixed(2) + 'px,0,0) skewX(' + clamp(-velocity * 0.25, -14, 14).toFixed(2) + 'deg)';
    };
    api.reset = function () { track.style.transform = ''; if (btn) btn.hidden = true; };
    return api;
  }

  /* Cursor ring that lags behind the pointer and changes on interactive targets. */
  function buildCursor() {
    if (!finePointer) return null;
    var el = document.createElement('div');
    el.className = 'hk-cursor is-out';
    el.setAttribute('aria-hidden', 'true');
    document.body.appendChild(el);
    var api = { x: -100, y: -100, tx: -100, ty: -100, el: el };
    api.step = function () {
      api.x += (api.tx - api.x) * 0.2;
      api.y += (api.ty - api.y) * 0.2;
      el.style.transform = 'translate3d(' + api.x.toFixed(1) + 'px,' + api.y.toFixed(1) + 'px,0)';
    };
    api.destroy = function () { el.remove(); };
    return api;
  }

  /* Hero "threads": flowing sine-wave stitches on a canvas behind the hero, bent by the pointer. */
  function buildThreads() {
    var host = document.querySelector('.hero-grid');
    if (!host || !window.HTMLCanvasElement) return null;
    var canvas = document.createElement('canvas');
    canvas.className = 'hk-threads';
    canvas.setAttribute('aria-hidden', 'true');
    host.insertBefore(canvas, host.firstChild);
    var ctx = canvas.getContext('2d');
    var dpr = Math.min(2, window.devicePixelRatio || 1);
    var w = 0, h = 0, t = 0, raf = 0, visible = true, mx = 0.5, my = 0.5;
    var lines = window.innerWidth < 700 ? 6 : 10;
    var colors = ['rgba(19,48,58,.16)', 'rgba(242,166,90,.6)', 'rgba(168,64,42,.22)', 'rgba(46,107,107,.24)', 'rgba(255,255,255,.75)'];

    function size() {
      var r = host.getBoundingClientRect();
      w = r.width; h = r.height;
      canvas.width = Math.round(w * dpr);
      canvas.height = Math.round(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    function frame() {
      t += 0.0075;
      ctx.clearRect(0, 0, w, h);
      for (var i = 0; i < lines; i++) {
        var base = h * (0.12 + i * (0.8 / lines));
        var amp = 18 + i * 5 + (my - 0.5) * 70;
        ctx.beginPath();
        ctx.setLineDash(i % 3 === 0 ? [9, 11] : []);
        ctx.lineDashOffset = -t * 160;
        ctx.strokeStyle = colors[i % colors.length];
        ctx.lineWidth = i % 3 === 0 ? 2.2 : 1.4;
        for (var x = 0; x <= w + 16; x += 16) {
          var y = base
            + Math.sin(x * 0.0042 + t * (1 + i * 0.13) + i) * amp
            + Math.sin(x * 0.012 - t * 2.1 + i * 1.7) * amp * 0.22
            + (mx - 0.5) * (x / w - 0.5) * 110;
          if (x === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
        }
        ctx.stroke();
      }
      raf = requestAnimationFrame(frame);
    }
    function play() { if (!raf && visible && !document.hidden) raf = requestAnimationFrame(frame); }
    function pause() { cancelAnimationFrame(raf); raf = 0; }

    var ro = window.ResizeObserver ? new ResizeObserver(size) : null;
    if (ro) ro.observe(host); else window.addEventListener('resize', size);
    var io = new IntersectionObserver(function (e) { visible = e[0].isIntersecting; if (visible) play(); else pause(); });
    io.observe(host);
    host.addEventListener('pointermove', function (e) {
      var r = host.getBoundingClientRect();
      mx = (e.clientX - r.left) / r.width;
      my = (e.clientY - r.top) / r.height;
    });
    size();
    play();
    return {
      play: play,
      pause: pause,
      destroy: function () { pause(); if (ro) ro.disconnect(); io.disconnect(); canvas.remove(); }
    };
  }

  /* ------------------------------------------------------------------
   * Pointer: spotlight, magnetic buttons, cursor states, hero parallax
   * ---------------------------------------------------------------- */
  var SPOT = '.need-card, .plan, .closure-card, .aside-card, .trust-list li';
  var MAGNET = '.button, .icon-button, .hk-compare-toggle, .hk-marquee-toggle';
  var VIEW = '.hk-card-media, .hk-thumb, .cat-art, .woocommerce-product-gallery';
  var HOVER = 'a, button, [role="button"], input, select, textarea, label, summary';
  var magnetEl = null;

  function onPointerMove(e) {
    if (!on || e.pointerType === 'touch') return;
    var t = e.target;
    if (!t || !t.closest) return;

    var spot = t.closest(SPOT);
    if (spot) {
      var sr = spot.getBoundingClientRect();
      spot.style.setProperty('--mx', (e.clientX - sr.left).toFixed(0) + 'px');
      spot.style.setProperty('--my', (e.clientY - sr.top).toFixed(0) + 'px');
    }

    if (finePointer) {
      var mag = t.closest(MAGNET);
      if (mag !== magnetEl) { if (magnetEl) magnetEl.style.translate = ''; magnetEl = mag; }
      if (mag) {
        var r = mag.getBoundingClientRect();
        var dx = e.clientX - (r.left + r.width / 2);
        var dy = e.clientY - (r.top + r.height / 2);
        mag.style.translate = clamp(dx * 0.28, -12, 12).toFixed(1) + 'px ' + clamp(dy * 0.38, -9, 9).toFixed(1) + 'px';
      }
    }

    if (cursor) {
      cursor.tx = e.clientX;
      cursor.ty = e.clientY;
      var el = cursor.el;
      el.classList.remove('is-out');
      var view = t.closest(VIEW);
      if (view) {
        el.classList.add('is-view');
        el.classList.remove('is-hover');
        el.setAttribute('data-label', view.classList.contains('cat-art') ? L.shop : L.view);
      } else {
        el.classList.remove('is-view');
        el.classList.toggle('is-hover', !!t.closest(HOVER));
      }
    }

    var hero = t.closest('.hero-grid');
    var art = document.querySelector('.hero-art');
    if (hero && art) {
      var hr = hero.getBoundingClientRect();
      art.style.setProperty('--px', (((e.clientX - hr.left) / hr.width) * 2 - 1).toFixed(3));
      art.style.setProperty('--py', (((e.clientY - hr.top) / hr.height) * 2 - 1).toFixed(3));
    }
  }

  function onPointerDown(e) {
    if (!on) return;
    if (cursor) cursor.el.classList.add('is-down');
    var btn = e.target.closest && e.target.closest('.button, .woocommerce a.button, .woocommerce button.button');
    if (!btn) return;
    var r = btn.getBoundingClientRect();
    var dot = document.createElement('span');
    dot.className = 'hk-ripple';
    dot.style.left = (e.clientX - r.left) + 'px';
    dot.style.top = (e.clientY - r.top) + 'px';
    btn.appendChild(dot);
    setTimeout(function () { dot.remove(); }, 800);
  }

  /* Fabric ripple on product images (SVG displacement filter). */
  function buildRippleFilter() {
    if (document.getElementById('hk-ripple')) return;
    var holder = document.createElement('div');
    holder.innerHTML = '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><filter id="hk-ripple" x="-5%" y="-5%" width="110%" height="110%"><feTurbulence type="fractalNoise" baseFrequency="0.008 0.035" numOctaves="2" seed="4" result="n"/><feDisplacementMap in="SourceGraphic" in2="n" scale="0" xChannelSelector="R" yChannelSelector="G"/></filter></svg>';
    document.body.appendChild(holder.firstChild);
  }
  var rippleRaf = 0;
  function ripple(media) {
    if (!on) return;
    var map = document.querySelector('#hk-ripple feDisplacementMap');
    if (!map) return;
    cancelAnimationFrame(rippleRaf);
    all('.is-rippling').forEach(function (m) { m.classList.remove('is-rippling'); });
    media.classList.add('is-rippling');
    var start = performance.now();
    (function step(now) {
      var p = clamp((now - start) / 950, 0, 1);
      map.setAttribute('scale', (Math.sin(p * Math.PI) * 26).toFixed(2));
      if (p < 1) rippleRaf = requestAnimationFrame(step); else media.classList.remove('is-rippling');
    })(start);
  }
  function onPointerOver(e) {
    if (!on || !finePointer || !e.target.closest) return;
    var media = e.target.closest('.hk-card-media, .hk-thumb');
    if (media && !(e.relatedTarget && media.contains(e.relatedTarget))) ripple(media);
  }

  /* ------------------------------------------------------------------
   * Add to cart: magnet flies along an arc into the bag, then a thread burst
   * ---------------------------------------------------------------- */
  function burst(x, y) {
    var colors = ['#F2A65A', '#A8402A', '#2E6B6B', '#13303A'];
    for (var i = 0; i < 14; i++) {
      var s = document.createElement('span');
      s.className = 'hk-spark';
      s.style.left = x + 'px';
      s.style.top = y + 'px';
      s.style.background = colors[i % colors.length];
      document.body.appendChild(s);
      var a = (i / 14) * Math.PI * 2;
      var d = 34 + Math.random() * 30;
      var anim = s.animate([
        { transform: 'rotate(' + (a + Math.PI / 2) + 'rad) translateY(0) scaleY(1)', opacity: 1 },
        { transform: 'rotate(' + (a + Math.PI / 2) + 'rad) translateY(' + -d + 'px) scaleY(.2)', opacity: 0 }
      ], { duration: 700 + Math.random() * 250, easing: 'cubic-bezier(.16,1,.3,1)' });
      anim.onfinish = (function (node) { return function () { node.remove(); }; })(s);
    }
  }

  function flyToCart(button) {
    var cart = document.querySelector('.cart-link');
    if (!on || !button || !cart || !Element.prototype.animate) return;
    if (header) header.classList.remove('is-tucked');
    var a = button.getBoundingClientRect();
    var b = cart.getBoundingClientRect();
    var sx = a.left + a.width / 2, sy = a.top + a.height / 2;
    var ex = b.left + b.width / 2, ey = b.top + b.height / 2;
    var cx = (sx + ex) / 2, cy = Math.min(sy, ey) - 180;
    var dot = document.createElement('span');
    dot.className = 'hk-fly';
    document.body.appendChild(dot);
    var frames = [];
    for (var i = 0; i <= 16; i++) {
      var t = i / 16;
      var x = (1 - t) * (1 - t) * sx + 2 * (1 - t) * t * cx + t * t * ex;
      var y = (1 - t) * (1 - t) * sy + 2 * (1 - t) * t * cy + t * t * ey;
      frames.push({ transform: 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px) scale(' + (1.2 - t * 0.6).toFixed(2) + ')' });
    }
    dot.animate(frames, { duration: 950, easing: 'cubic-bezier(.45,0,.55,1)' }).onfinish = function () {
      dot.remove();
      cart.classList.remove('is-bump');
      void cart.offsetWidth;
      cart.classList.add('is-bump');
      burst(ex, ey);
    };
  }

  /* ------------------------------------------------------------------
   * Lifecycle
   * ---------------------------------------------------------------- */
  function initOnce() {
    initialised = true;

    revealIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { reveal(entry.target); revealIO.unobserve(entry.target); }
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -6% 0px' });

    drawIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('hk-draw-go'); drawIO.unobserve(entry.target); }
      });
    }, { threshold: 0.25 });

    countIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { countUp(entry.target); countIO.unobserve(entry.target); }
      });
    }, { threshold: 0.6 });

    prepareReveals();
    all('.hk-illustration').forEach(prepDraw);
    // Above-the-fold art is timed by CSS (after the intro), so it shouldn't wait on the observer —
    // hero cards start off-screen in their deal-in animation and can slip past it.
    all('.hero .hk-draw, .hk-single-art .hk-draw').forEach(function (svg) {
      svg.classList.add('hk-draw-go');
      drawIO.unobserve(svg);
    });
    all('.rating-big, .trust-list strong, .hk-ease b, .rating-ease').forEach(function (el) { countIO.observe(el); });

    scrubs = all('.section--ink, .section--sage, .section--cream, .help-strip');
    scrubs.forEach(function (el) { el.setAttribute('data-scrub', ''); });
    depths = all('.page-hero-art, .shop-hero-art, .booking-promo-art .hk-illustration, .not-found-art');
    depths.forEach(function (el) { el.setAttribute('data-depth', el.classList.contains('hk-illustration') ? '0.4' : '0.6'); });

    buildRippleFilter();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    document.addEventListener('pointermove', onPointerMove, { passive: true });
    document.addEventListener('pointerdown', onPointerDown, { passive: true });
    document.addEventListener('pointerup', function () { if (cursor) cursor.el.classList.remove('is-down'); }, { passive: true });
    document.addEventListener('pointerover', onPointerOver, { passive: true });
    document.documentElement.addEventListener('pointerleave', function () { if (cursor) cursor.el.classList.add('is-out'); });
    if (header) header.addEventListener('focusin', function () { header.classList.remove('is-tucked'); });
    document.addEventListener('visibilitychange', function () {
      if (!threads) return;
      if (document.hidden) threads.pause(); else threads.play();
    });
    window.addEventListener('beforeprint', revealEverything);

    if (window.jQuery) {
      window.jQuery(document.body).on('added_to_cart', function (event, fragments, hash, $button) {
        flyToCart($button && $button[0]);
      });
    }

    var intro = document.querySelector('.hk-intro');
    if (intro) {
      var removeIntro = function () { if (intro && intro.parentNode) intro.parentNode.removeChild(intro); intro = null; };
      intro.addEventListener('click', removeIntro);
      setTimeout(removeIntro, 2400);
    }
  }

  function revealEverything() {
    all('[data-reveal]').forEach(function (el) { el.classList.add('is-in'); });
    all('.hk-draw').forEach(function (el) { el.classList.add('hk-draw-go'); });
  }

  function start() {
    if (on) return;
    on = true;
    root.classList.add('hk-motion');
    if (!initialised) initOnce();
    if (!zip) buildZip();
    if (!marquee) marquee = buildMarquee();
    if (!cursor) cursor = buildCursor();
    if (!threads) threads = buildThreads();
    if (!rafTick) rafTick = requestAnimationFrame(tick);
    lastY = window.scrollY;
    updateScroll();
  }

  function stop() {
    if (!on && initialised) return;
    on = false;
    root.classList.remove('hk-motion');
    cancelAnimationFrame(rafTick);
    rafTick = 0;
    root.style.removeProperty('--vskew');
    if (zip) { zip.remove(); zip = null; }
    if (cursor) { cursor.destroy(); cursor = null; }
    if (threads) { threads.destroy(); threads = null; }
    if (marquee) { marquee.reset(); marquee = null; }
    if (magnetEl) { magnetEl.style.translate = ''; magnetEl = null; }
    if (header) header.classList.remove('is-tucked');
    var intro = document.querySelector('.hk-intro');
    if (intro) intro.remove();
    if (initialised) revealEverything();
  }

  function sync() { if (allowed()) start(); else stop(); }

  // React live to the display panel's "Reduce motion" toggle and to OS changes.
  new MutationObserver(function () {
    var want = allowed();
    if (want !== on) sync();
  }).observe(root, { attributes: true, attributeFilter: ['class'] });
  if (reduceMQ.addEventListener) reduceMQ.addEventListener('change', sync);
  else if (reduceMQ.addListener) reduceMQ.addListener(sync);

  if (!('IntersectionObserver' in window)) {
    root.classList.remove('hk-motion');
    return;
  }
  sync();
})();
