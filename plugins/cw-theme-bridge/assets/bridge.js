/* All contact CTAs route to the working booking calendar. */
(function () {
  'use strict';
  document.addEventListener('click', function (event) {
    const link = event.target.closest('a[href]');
    if (!link) return;
    let target;
    try { target = new URL(link.href, window.location.href); } catch (e) { return; }
    if (target.origin !== window.location.origin) return;
    if (target.hash !== '#kontakt' && target.hash !== '#formular') return;
    const home = new URL('/', window.location.origin);
    // On internal pages, navigate to the homepage calendar.
    if (window.location.pathname.replace(/\/$/, '') !== home.pathname.replace(/\/$/, '')) {
      event.preventDefault();
      window.location.assign(home.href + '#formular');
      return;
    }
    const calendar = document.getElementById('formular');
    if (!calendar) return;
    event.preventDefault();
    // Let the mobile menu close before the second scroll measures the header.
    if (!link.matches('header .menu-cta')) event.stopImmediatePropagation();
    if (window.history.replaceState) window.history.replaceState(null, '', '#formular');
    const scroll = function () {
      const head = document.querySelector('body > header');
      const offset = head ? head.getBoundingClientRect().height + 12 : 90;
      window.scrollTo({top: Math.max(0, calendar.getBoundingClientRect().top + window.scrollY - offset), behavior: 'instant'});
    };
    scroll();
    window.requestAnimationFrame(scroll);
  }, true);
})();
