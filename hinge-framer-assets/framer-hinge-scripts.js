
(function () {
  var root = document.getElementById('hinge');
  var menu = root.querySelector('.hinge__menu');
  var btn = root.querySelector('.hinge__toggle');
  var catcher = root.querySelector('.hinge__catch');

  // The page drops by exactly the menu's height, so it fits any screen size.
  function measure() {
    var h = root.clientHeight;
    root.style.setProperty('--h-persp', (h * 1.4) + 'px');        // same ratio as the original
    root.style.setProperty('--h-drop', (menu.offsetHeight - 5) + 'px');
  }

  function setOpen(open) {
    root.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', String(open));
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menu.inert = !open;
  }

  measure(); setOpen(false);
  window.addEventListener('resize', measure);
  btn.addEventListener('click', function () { setOpen(!root.classList.contains('is-open')); });
  catcher.addEventListener('click', function () { setOpen(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('is-open')) { setOpen(false); btn.focus(); }
  });
  root.querySelectorAll('.hinge__links a').forEach(function (a) {
    a.addEventListener('click', function () { setOpen(false); });
  });

  // Language switch: slide the pill to the chosen button
  var langBtns = root.querySelectorAll('.hinge__lang button');
  var pill = root.querySelector('.hinge__lang-pill');
  langBtns.forEach(function (b, i) {
    b.addEventListener('click', function () {
      langBtns.forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      pill.style.transform = 'translateX(' + (i * 52) + 'px)';
    });
  });
})();
