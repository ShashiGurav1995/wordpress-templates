document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.mobile-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  var searchToggle = document.querySelector('.search-toggle');
  var searchPanel = document.querySelector('.search-panel');
  if (searchToggle && searchPanel) {
    searchToggle.addEventListener('click', function () {
      var open = searchPanel.classList.toggle('is-open');
      searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      searchPanel.setAttribute('aria-hidden', open ? 'false' : 'true');
      if (open) searchPanel.querySelector('input[type="search"]').focus();
    });
  }
  if (toggle && nav) {
    function closeMenu() {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    }
    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        closeMenu();
        toggle.focus();
      }
    });
  }

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.body.classList.add('motion-ready');
  var reveal = document.querySelectorAll('.section, .fit-section, .review-section, .newsletter, .benefit-strip');
  if (!('IntersectionObserver' in window)) { reveal.forEach(function (element) { element.classList.add('is-revealed'); }); return; }
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { entry.target.classList.add('is-revealed'); observer.unobserve(entry.target); }
    });
  }, { threshold: 0.13 });
  reveal.forEach(function (element) { observer.observe(element); });

  if (window.matchMedia('(pointer:fine)').matches) document.querySelectorAll('.category, .product-card, .guide').forEach(function (card) {
    card.addEventListener('mousemove', function (event) {
      var bounds = card.getBoundingClientRect();
      card.style.setProperty('--tilt-x', ((event.clientX - bounds.left) / bounds.width * 8 - 4).toFixed(2) + 'deg');
      card.style.setProperty('--tilt-y', ((bounds.top + bounds.height / 2 - event.clientY) / bounds.height * 7).toFixed(2) + 'deg');
    });
    card.addEventListener('mouseleave', function () { card.style.setProperty('--tilt-x', '0deg'); card.style.setProperty('--tilt-y', '0deg'); });
  });
});
