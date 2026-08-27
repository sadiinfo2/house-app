/* ভাড়াখাতা — small progressive-enhancement helpers */
(function () {
  var root = document.documentElement;

  /* ---- theme toggle (remembers choice per browser) ---- */
  try {
    var saved = localStorage.getItem('vk-theme');
    if (saved === 'light' || saved === 'dark') root.setAttribute('data-theme', saved);
  } catch (e) {}

  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('[data-toggle-theme]');
    if (!t) return;
    var cur = root.getAttribute('data-theme');
    if (!cur) cur = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    var next = cur === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('vk-theme', next); } catch (e) {}
  });

  /* ---- mobile sidebar for the app shell ---- */
  document.addEventListener('click', function (ev) {
    var openBtn = ev.target.closest('[data-menu-toggle]');
    var shell = document.querySelector('.shell');
    if (openBtn && shell) { shell.classList.toggle('nav-open'); return; }
    if (shell && shell.classList.contains('nav-open') && !ev.target.closest('.side') && !ev.target.closest('[data-menu-toggle]')) {
      shell.classList.remove('nav-open');
    }
  });

  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- scroll reveal ---- */
  var items = document.querySelectorAll('.reveal');
  if (reduce || !('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.14 });
    items.forEach(function (el) { io.observe(el); });
  }

  /* ---- animate bar charts into view ---- */
  document.querySelectorAll('.bars').forEach(function (bars) {
    function grow() {
      bars.querySelectorAll('.bar__fill').forEach(function (f) {
        if (reduce) { f.style.height = f.dataset.h; return; }
        f.style.height = '0%';
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { f.style.height = f.dataset.h; });
        });
      });
    }
    if (!('IntersectionObserver' in window)) { grow(); return; }
    var bo = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { grow(); bo.disconnect(); } });
    }, { threshold: 0.35 });
    bo.observe(bars);
  });

  /* ---- hero slider ---- */
  document.querySelectorAll('[data-slider]').forEach(function (root) {
    var track = root.querySelector('.slider__track');
    var slides = [].slice.call(root.querySelectorAll('.slide'));
    var dots = [].slice.call(root.querySelectorAll('[data-slider-dot]'));
    if (!track || slides.length < 2) return;

    var idx = 0;
    var timer = null;
    var delay = parseInt(root.getAttribute('data-autoplay'), 10);
    var canAuto = delay > 0 && !reduce;

    function render() {
      track.style.transform = 'translateX(' + (-idx * 100) + '%)';
      dots.forEach(function (d, di) { d.setAttribute('aria-current', di === idx ? 'true' : 'false'); });
    }
    function go(n) { idx = (n + slides.length) % slides.length; render(); }
    function next() { go(idx + 1); }
    function prev() { go(idx - 1); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function start() { stop(); if (canAuto) timer = setInterval(next, delay); }

    var nextBtn = root.querySelector('[data-slider-next]');
    var prevBtn = root.querySelector('[data-slider-prev]');
    if (nextBtn) nextBtn.addEventListener('click', function () { next(); start(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { prev(); start(); });
    dots.forEach(function (d) {
      d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-slider-dot'), 10)); start(); });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);

    root.setAttribute('tabindex', '0');
    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { next(); start(); }
      else if (e.key === 'ArrowLeft') { prev(); start(); }
    });

    var x0 = null;
    root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) { dx < 0 ? next() : prev(); start(); }
      x0 = null;
    });

    render();
    start();
  });
})();
