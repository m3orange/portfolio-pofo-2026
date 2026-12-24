/* Hinge Menu + Featured Work submenu — vanilla JS */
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
    if (!open) root.querySelectorAll('.hinge__has-sub').forEach(function (it) {
      it.classList.remove('is-expanded');
      it.querySelector('.hinge__sub-toggle').setAttribute('aria-expanded', 'false');
    });
  }

  measure(); setOpen(false);
  window.addEventListener('resize', measure);
  // Re-measure whenever the menu's height changes (e.g. the Work sublist opens)
  if ('ResizeObserver' in window) new ResizeObserver(measure).observe(menu);
  btn.addEventListener('click', function () { setOpen(!root.classList.contains('is-open')); });
  catcher.addEventListener('click', function () { setOpen(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.classList.contains('is-open')) { setOpen(false); btn.focus(); }
  });
  root.querySelectorAll('.hinge__links a').forEach(function (a) {
    a.addEventListener('click', function () { setOpen(false); });
  });

  // Work submenu: open/close the project list
  root.querySelectorAll('.hinge__sub-toggle').forEach(function (t) {
    var item = t.closest('.hinge__has-sub');
    t.addEventListener('click', function () {
      var open = !item.classList.contains('is-expanded');
      item.classList.toggle('is-expanded', open);
      t.setAttribute('aria-expanded', String(open));
      if (!open) hidePreview();
    });
  });

  // Hover preview: shows only the hovered project's image, and follows the cursor up and down (desktop)
  var preview = root.querySelector('.hinge__preview');
  var previewImg = preview && preview.querySelector('img');
  var subList = root.querySelector('.hinge__sublinks');
  var OFFSET_X = 48;               // gap between the list and the image
  var EASE = 0.18;                 // 0.05 = floaty, 0.3 = snappy
  var cur = { x: 0, y: 0 }, target = { x: 0, y: 0 }, raf = null;
  function hidePreview() { if (preview) preview.classList.remove('is-visible'); }
  function tick() {
    cur.x += (target.x - cur.x) * EASE;
    cur.y += (target.y - cur.y) * EASE;
    preview.style.setProperty('--px', cur.x + 'px');
    preview.style.setProperty('--py', cur.y + 'px');
    raf = (Math.abs(target.x - cur.x) > 0.5 || Math.abs(target.y - cur.y) > 0.5) ? requestAnimationFrame(tick) : null;
  }
  function moveTo(clientX, clientY, jump) {
    var box = preview.parentElement.getBoundingClientRect();
    // sits just right of the longest project name, so it never covers the list
    var maxRight = 0;
    root.querySelectorAll('.hinge__sublink').forEach(function (l) { maxRight = Math.max(maxRight, l.getBoundingClientRect().right); });
    target.x = maxRight - box.left + OFFSET_X;
    target.y = clientY - box.top - preview.offsetHeight / 2;   // image centered on the cursor line
    if (jump) { cur.x = target.x; cur.y = target.y; }
    if (!raf) raf = requestAnimationFrame(tick);
  }
  root.querySelectorAll('.hinge__sublink').forEach(function (a) {
    var src = a.getAttribute('data-preview');
    new Image().src = src;                                  // preload
    a.addEventListener('mouseenter', function (e) {
      if (!preview) return;
      var wasHidden = !preview.classList.contains('is-visible');
      previewImg.src = src;
      moveTo(e.clientX, e.clientY, wasHidden);              // first hover: appear right at the cursor
      preview.classList.add('is-visible');
    });
    a.addEventListener('focus', function () {               // keyboard: place it beside the link
      if (!preview) return;
      var r = a.getBoundingClientRect();
      previewImg.src = src;
      moveTo(r.right, r.top + r.height / 2, true);
      preview.classList.add('is-visible');
    });
  });
  if (subList) {
    subList.addEventListener('mousemove', function (e) { if (preview) moveTo(e.clientX, e.clientY); });
    subList.addEventListener('mouseleave', hidePreview);
    subList.addEventListener('focusout', hidePreview);
  }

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