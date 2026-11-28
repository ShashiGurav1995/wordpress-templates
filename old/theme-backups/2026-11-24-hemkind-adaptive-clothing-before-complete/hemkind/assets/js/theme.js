/**
 * Hemkind theme interactions. No dependencies.
 */
(function () {
  'use strict';

  var data = window.hemkindData || { compareUrl: '/compare/', maxCompare: 4, i18n: {} };
  var t = function (key, fallback) { return (data.i18n && data.i18n[key]) || fallback; };
  var root = document.documentElement;
  var store = {
    get: function (key, fallback) {
      try { var v = localStorage.getItem(key); return v ? JSON.parse(v) : fallback; } catch (e) { return fallback; }
    },
    set: function (key, value) {
      try { localStorage.setItem(key, JSON.stringify(value)); } catch (e) { /* storage unavailable */ }
    }
  };

  /* ------------------------------------------------------------------
   * Header panels (search, accessibility)
   * ---------------------------------------------------------------- */
  var panelToggles = document.querySelectorAll('.panel-toggle');

  function closePanels(except) {
    panelToggles.forEach(function (btn) {
      var panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (panel && panel !== except) {
        panel.hidden = true;
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  panelToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (!panel) return;
      var open = panel.hidden;
      closePanels(panel);
      panel.hidden = !open;
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        var focusable = panel.querySelector('input[type="search"], button, a');
        if (focusable) focusable.focus();
      }
    });
  });

  /* ------------------------------------------------------------------
   * Accessibility preferences
   * ---------------------------------------------------------------- */
  var prefs = store.get('hemkindA11y', {});

  function applyPrefs() {
    ['hk-text-large', 'hk-text-xl'].forEach(function (c) { root.classList.remove(c); });
    if (prefs.text) root.classList.add('hk-text-' + prefs.text);
    root.classList.toggle('hk-contrast', !!prefs.contrast);
    root.classList.toggle('hk-underline', !!prefs.links);
    root.classList.toggle('hk-reduce-motion', !!prefs.motion);

    document.querySelectorAll('[data-a11y]').forEach(function (btn) {
      var key = btn.getAttribute('data-a11y');
      var pressed = key === 'text' ? (prefs.text || '') === btn.getAttribute('data-value') : !!prefs[key];
      btn.setAttribute('aria-pressed', pressed ? 'true' : 'false');
    });
    store.set('hemkindA11y', prefs);
  }

  document.querySelectorAll('[data-a11y]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var key = btn.getAttribute('data-a11y');
      if (key === 'text') {
        prefs.text = btn.getAttribute('data-value') || '';
      } else {
        prefs[key] = !prefs[key];
      }
      applyPrefs();
    });
  });

  var reset = document.querySelector('[data-a11y-reset]');
  if (reset) {
    reset.addEventListener('click', function () { prefs = {}; applyPrefs(); });
  }
  applyPrefs();

  /* ------------------------------------------------------------------
   * Drawers (mobile navigation + mobile filters) share one scrim
   * ---------------------------------------------------------------- */
  var scrim = document.querySelector('.nav-scrim');
  var lastTrigger = null;

  function openDrawer(drawer, trigger) {
    lastTrigger = trigger || null;
    drawer.hidden = false;
    drawer.classList.add('is-open');
    if (scrim) scrim.hidden = false;
    document.body.classList.add('has-drawer');
    if (trigger) trigger.setAttribute('aria-expanded', 'true');
    var first = drawer.querySelector('button, a, input');
    if (first) first.focus();
  }

  function closeDrawers() {
    document.querySelectorAll('.mobile-nav.is-open, .shop-sidebar.is-open').forEach(function (d) {
      d.classList.remove('is-open');
      if (d.classList.contains('mobile-nav')) d.hidden = true;
    });
    if (scrim) scrim.hidden = true;
    document.body.classList.remove('has-drawer');
    document.querySelectorAll('.menu-toggle, .filter-open').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    if (lastTrigger) { lastTrigger.focus(); lastTrigger = null; }
  }

  var menuToggle = document.querySelector('.menu-toggle');
  var mobileNav = document.getElementById('mobile-nav');
  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', function () { openDrawer(mobileNav, menuToggle); });
    var menuClose = mobileNav.querySelector('.menu-close');
    if (menuClose) menuClose.addEventListener('click', closeDrawers);
    mobileNav.querySelectorAll('a[href*="#"]').forEach(function (a) { a.addEventListener('click', closeDrawers); });
  }

  var filters = document.getElementById('hk-filters');
  if (filters) {
    document.querySelectorAll('.filter-open').forEach(function (btn) {
      btn.addEventListener('click', function () { openDrawer(filters, btn); });
    });
    var filterClose = filters.querySelector('.filter-close');
    if (filterClose) filterClose.addEventListener('click', closeDrawers);
  }

  if (scrim) scrim.addEventListener('click', closeDrawers);

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (document.body.classList.contains('has-drawer')) {
      closeDrawers();
    } else {
      var openToggle = document.querySelector('.panel-toggle[aria-expanded="true"]');
      closePanels(null);
      if (openToggle) openToggle.focus();
    }
  });

  // Keep the filter URL clean: drop empty price inputs before submitting.
  document.querySelectorAll('.hk-filters').forEach(function (form) {
    form.addEventListener('submit', function () {
      form.querySelectorAll('input[type="number"]').forEach(function (input) {
        if (input.value === '') input.disabled = true;
      });
    });
  });

  /* ------------------------------------------------------------------
   * Compare tray
   * ---------------------------------------------------------------- */
  var tray = document.querySelector('.compare-tray');
  var compareList = store.get('hemkindCompare', []);
  var max = parseInt(data.maxCompare, 10) || 4;

  function compareHref() {
    var ids = compareList.map(function (p) { return p.id; }).join(',');
    var base = data.compareUrl || '/compare/';
    return base + (base.indexOf('?') > -1 ? '&' : '?') + 'compare=' + ids;
  }

  function escapeHtml(s) {
    var div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  function renderCompare() {
    store.set('hemkindCompare', compareList);
    var ids = compareList.map(function (p) { return String(p.id); });

    document.querySelectorAll('.hk-compare-toggle').forEach(function (btn) {
      var on = ids.indexOf(btn.getAttribute('data-compare-id')) > -1;
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
      var label = btn.querySelector('span');
      if (label) label.textContent = on ? t('added', 'Added to compare') : t('compare', 'Compare');
    });

    if (!tray) return;
    if (!compareList.length) { tray.hidden = true; tray.innerHTML = ''; return; }

    var items = compareList.map(function (p) {
      return '<li><span>' + escapeHtml(p.name) + '</span><button type="button" class="compare-remove" data-remove="' + p.id + '" aria-label="Remove ' + escapeHtml(p.name) + '">&times;</button></li>';
    }).join('');

    tray.innerHTML =
      '<div class="compare-tray-inner">' +
        '<p class="compare-tray-count"><strong>' + compareList.length + '/' + max + '</strong> ' + t('selected', 'selected') + '</p>' +
        '<ul>' + items + '</ul>' +
        '<div class="compare-tray-actions">' +
          '<button type="button" class="button button--small" data-compare-clear>' + t('clear', 'Clear') + '</button>' +
          (compareList.length > 1 ? '<a class="button button--small button--accent" href="' + compareHref() + '">' + t('compareNow', 'Compare now') + '</a>' : '') +
        '</div>' +
      '</div>';
    tray.hidden = false;
  }

  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('.hk-compare-toggle');
    if (toggle) {
      var id = toggle.getAttribute('data-compare-id');
      var idx = compareList.findIndex(function (p) { return String(p.id) === id; });
      if (idx > -1) {
        compareList.splice(idx, 1);
      } else if (compareList.length >= max) {
        window.alert(t('maxReached', 'You can compare up to 4 items.'));
        return;
      } else {
        compareList.push({ id: parseInt(id, 10), name: toggle.getAttribute('data-compare-name') || '' });
      }
      renderCompare();
      return;
    }

    var remove = e.target.closest('[data-remove]');
    if (remove) {
      compareList = compareList.filter(function (p) { return String(p.id) !== remove.getAttribute('data-remove'); });
      renderCompare();
      return;
    }

    var clear = e.target.closest('[data-compare-clear]');
    if (clear) {
      compareList = [];
      renderCompare();
      if (/[?&]compare=/.test(window.location.search)) {
        window.location.href = data.compareUrl;
      }
    }
  });

  renderCompare();

  /* ------------------------------------------------------------------
   * Newsletter fallback (until an email provider is connected)
   * ---------------------------------------------------------------- */
  document.querySelectorAll('[data-hk-newsletter]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = form.querySelector('.newsletter-msg');
      if (msg) msg.textContent = 'Thanks for your interest — sign-ups open soon.';
      form.reset();
    });
  });

  /* ------------------------------------------------------------------
   * Header shadow once the page scrolls
   * ---------------------------------------------------------------- */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
})();
