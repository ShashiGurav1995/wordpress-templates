document.addEventListener('DOMContentLoaded', function () {
  var menuToggle = document.querySelector('.js-menu-toggle');
  var mobileNav = document.querySelector('.js-mobile-nav');
  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', function () {
      var isOpen = mobileNav.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }
  var searchToggle = document.querySelector('.js-search-toggle');
  var search = document.querySelector('.js-search');
  if (searchToggle && search) {
    searchToggle.addEventListener('click', function () {
      var opening = search.hidden;
      search.hidden = !opening;
      if (opening) search.querySelector('input[type="search"]').focus();
    });
  }
});
