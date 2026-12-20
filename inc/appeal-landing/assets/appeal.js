/* Blackstone Charity — Appeal Landing template */
(function () {
  'use strict';

  var root = document.getElementById('bsa');
  if (!root) return;
  root.classList.add('bsa-js');

  var $ = function (s, c) { return (c || root).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || root).querySelectorAll(s)); };
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Hero slideshow (fade + slow zoom, 5s) ---------- */
  (function () {
    var slides = $$('.bsa-hero__bg');
    var dots = $$('.bsa-hero__dots button');
    if (slides.length < 2) return;
    var idx = 0, timer = null;

    function go(n) {
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === idx);
        if (i === idx) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current');
      });
    }
    function start() {
      if (reduceMotion) return;
      clearInterval(timer);
      timer = setInterval(function () { go(idx + 1); }, 5000);
    }
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); start(); }); });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) clearInterval(timer); else start();
    });
    start();
  })();

  /* ---------- Donation box ----------
     Donate link → {base}?amount=1000&type=contribute
                   {base}?amount=20000&type=full&location=Bangladesh   */
  var donateBox = $('.bsa-donate');
  (function () {
    if (!donateBox) return;
    var currency = donateBox.getAttribute('data-currency') || '£';
    var btn = $('.bsa-donate__go', donateBox);
    var totalEl = $('.bsa-donate__total', donateBox);
    var custom = $('.bsa-custom input', donateBox);
    var customWrap = $('.bsa-custom', donateBox);
    var base = btn.getAttribute('data-base');
    var firstLoc = $('.bsa-loc', donateBox);

    var mode = 'contribute';
    var state = {
      contribute: parseFloat(btn.getAttribute('data-default')) || 0,
      full: firstLoc ? parseFloat(firstLoc.getAttribute('data-amount')) : 0,
      location: firstLoc ? firstLoc.getAttribute('data-location') : ''
    };

    function fmt(n) {
      return currency + Number(n).toLocaleString('en-GB', { maximumFractionDigits: 2 });
    }
    function buildUrl() {
      var url;
      try { url = new URL(base, window.location.href); } catch (e) { return base; }
      url.searchParams.set('amount', state[mode]);
      url.searchParams.set('type', mode);
      if (mode === 'full' && state.location) url.searchParams.set('location', state.location);
      else url.searchParams.delete('location');
      return url.toString();
    }
    function render() {
      totalEl.textContent = state[mode] > 0 ? fmt(state[mode]) : '';
      btn.href = buildUrl();
    }
    function pick(list, el) { list.forEach(function (b) { b.classList.toggle('is-active', b === el); }); }

    var tabs = $$('.bsa-donate__tabs button', donateBox);
    function setMode(m) {
      mode = m;
      tabs.forEach(function (t) {
        var on = t.getAttribute('data-mode') === m;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      $$('.bsa-donate__panel', donateBox).forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== m; });
      render();
    }
    tabs.forEach(function (t) { t.addEventListener('click', function () { setMode(t.getAttribute('data-mode')); }); });

    var amountBtns = $$('.bsa-amount', donateBox);
    amountBtns.forEach(function (b) {
      b.addEventListener('click', function () {
        pick(amountBtns, b);
        custom.value = '';
        customWrap.classList.remove('is-error');
        state.contribute = parseFloat(b.getAttribute('data-amount'));
        render();
      });
    });
    custom.addEventListener('input', function () {
      pick(amountBtns, null);
      customWrap.classList.remove('is-error');
      state.contribute = Math.max(0, Math.floor(parseFloat(custom.value) || 0));
      render();
    });

    var locBtns = $$('.bsa-loc', donateBox);
    locBtns.forEach(function (b) {
      b.addEventListener('click', function () {
        pick(locBtns, b);
        state.full = parseFloat(b.getAttribute('data-amount'));
        state.location = b.getAttribute('data-location');
        render();
      });
    });

    btn.addEventListener('click', function (e) {
      if (!(state[mode] > 0)) {
        e.preventDefault();
        customWrap.classList.add('is-error');
        custom.focus();
      }
    });

    // Project cards → select that option in the box and scroll to it
    $$('[data-quick]').forEach(function (q) {
      q.addEventListener('click', function () {
        var i = parseInt(q.getAttribute('data-quick'), 10);
        setMode('full');
        if (locBtns[i]) locBtns[i].click();
        donateBox.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
      });
    });

    render();
  })();

  /* ---------- Video (loads YouTube on click) ---------- */
  $$('.bsa-video[data-yt]').forEach(function (v) {
    var poster = $('.bsa-video__poster', v);
    poster.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(v.getAttribute('data-yt')) + '?autoplay=1&rel=0';
      f.title = poster.getAttribute('aria-label') || 'Video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true;
      v.innerHTML = '';
      v.appendChild(f);
    });
  });

  /* ---------- How it works: carousel (arrows + dots, every screen size) ---------- */
  (function () {
    var track = $('.bsa-steps__grid');
    var wrap = $('.bsa-steps__dots');
    if (!track || !wrap) return;
    var cards = $$('.bsa-step', track);
    var prev = $('.bsa-steps__btn--prev'), next = $('.bsa-steps__btn--next');
    var behavior = reduceMotion ? 'auto' : 'smooth';
    var dots = [], step = 1, positions = 1;

    function measure() {
      step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
      if (step <= 0) step = track.clientWidth || 1;
      var cs = getComputedStyle(track);
      var inner = track.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
      var gap = parseFloat(cs.columnGap) || 0;
      var visible = Math.max(1, Math.round((inner + gap) / step));
      positions = Math.max(1, cards.length - visible + 1);
    }

    function goTo(i) { track.scrollTo({ left: i * step, behavior: behavior }); }

    function buildDots() {
      while (wrap.firstChild) wrap.removeChild(wrap.firstChild);
      dots = [];
      wrap.hidden = positions < 2;
      for (var i = 0; i < positions; i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Go to slide ' + (i + 1) + ' of ' + positions);
        b.addEventListener('click', goTo.bind(null, i));
        wrap.appendChild(b);
        dots.push(b);
      }
    }

    function update() {
      var max = track.scrollWidth - track.clientWidth;
      var idx = max > 0 && track.scrollLeft >= max - 4 ? positions - 1 : Math.round(track.scrollLeft / step);
      idx = Math.min(Math.max(idx, 0), positions - 1);
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === idx);
        if (i === idx) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current');
      });
      if (prev) prev.disabled = track.scrollLeft <= 4;
      if (next) next.disabled = max <= 0 || track.scrollLeft >= max - 4;
    }

    function setup() { measure(); buildDots(); update(); }

    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step, behavior: behavior }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: step, behavior: behavior }); });

    var ticking = false;
    track.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () { ticking = false; update(); });
    }, { passive: true });

    var rt;
    window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(setup, 150); });
    setup();
  })();

  /* ---------- Gallery tabs + slider + lightbox ---------- */
  (function () {
    var track = $('.bsa-slider__track');
    if (!track) return;
    var slides = $$('.bsa-slide', track);
    var gtabs = $$('.bsa-gtabs button');
    var visible = function () { return slides.filter(function (s) { return !s.hidden; }); };

    gtabs.forEach(function (t) {
      t.addEventListener('click', function () {
        var stage = t.getAttribute('data-stage');
        gtabs.forEach(function (x) {
          x.classList.toggle('is-active', x === t);
          x.setAttribute('aria-selected', x === t ? 'true' : 'false');
        });
        var n = 0;
        slides.forEach(function (s) {
          var on = s.getAttribute('data-stage') === stage;
          s.hidden = !on;
          if (on) { s.style.animationDelay = (n++ * 60) + 'ms'; s.style.animationName = 'none'; void s.offsetWidth; s.style.animationName = ''; }
        });
        track.scrollLeft = 0;
      });
    });

    var prev = $('.bsa-slider__btn--prev'), next = $('.bsa-slider__btn--next');
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }); });

    var lb = $('.bsa-lightbox');
    var lbImg = $('img', lb), lbCap = $('.bsa-lightbox__cap', lb);
    var list = [], cur = 0, lastFocus = null;

    function show() {
      var s = list[cur];
      lbImg.src = s.getAttribute('data-full');
      lbImg.alt = s.getAttribute('data-alt') || '';
      lbCap.textContent = s.getAttribute('data-alt') || '';
    }
    function open(s) {
      list = visible(); cur = list.indexOf(s); lastFocus = s;
      show(); lb.hidden = false; document.documentElement.style.overflow = 'hidden';
      $('.bsa-lightbox__close', lb).focus();
    }
    function close() {
      lb.hidden = true; document.documentElement.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    }
    function step(d) { cur = (cur + d + list.length) % list.length; show(); }

    slides.forEach(function (s) { s.addEventListener('click', function () { open(s); }); });
    $('.bsa-lightbox__close', lb).addEventListener('click', close);
    $('.bsa-lightbox__nav--prev', lb).addEventListener('click', function () { step(-1); });
    $('.bsa-lightbox__nav--next', lb).addEventListener('click', function () { step(1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
  })();

  /* ---------- Sticky mobile bar + reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    var sticky = $('.bsa-sticky');
    if (sticky && donateBox) {
      new IntersectionObserver(function (entries) {
        var e = entries[0];
        sticky.classList.toggle('is-visible', !e.isIntersecting && e.boundingClientRect.top < 0);
      }).observe(donateBox);
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    $$('.bsa-reveal').forEach(function (el) { io.observe(el); });
  } else {
    $$('.bsa-reveal').forEach(function (el) { el.classList.add('is-in'); });
  }

  // Keep in-page "#donate" links clear of a sticky site header
  $$('a[href="#donate"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (!donateBox) return;
      e.preventDefault();
      donateBox.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
    });
  });
})();
