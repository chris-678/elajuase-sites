/* Elajuase Atelier proof slice — reveal, lights-down, countdown, magnification lightbox. Vanilla JS. */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Reveal on scroll */
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.1 });
  document.querySelectorAll('.rv').forEach(function (el) { if (reduce) el.classList.add('in'); else io.observe(el); });

  /* Lights down (Noir focus mode) */
  var KEY = 'ej-lights-down';
  function applyLights(on) {
    document.body.classList.toggle('lights-down', on);
    document.querySelectorAll('#lightsToggle,#lightsToggle2').forEach(function (b) {
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.textContent = on ? 'Lights up' : 'Lights down';
    });
    try { localStorage.setItem(KEY, on ? '1' : '0'); } catch (e) {}
  }
  var saved = false;
  try { saved = localStorage.getItem(KEY) === '1'; } catch (e) {}
  if (saved) applyLights(true);
  document.querySelectorAll('#lightsToggle,#lightsToggle2').forEach(function (b) {
    b.addEventListener('click', function () { applyLights(!document.body.classList.contains('lights-down')); });
  });

  /* Viewing-room countdown */
  document.querySelectorAll('[data-room-end]').forEach(function (el) {
    var end = new Date(el.getAttribute('data-room-end') + 'T23:59:59');
    function tick() {
      var ms = end - new Date();
      if (ms < 0) ms = 0;
      var d = Math.floor(ms / 864e5), h = Math.floor(ms % 864e5 / 36e5);
      var de = el.querySelector('[data-cd="d"]'), he = el.querySelector('[data-cd="h"]');
      if (de) de.textContent = String(d).padStart(2, '0');
      if (he) he.textContent = String(h).padStart(2, '0');
    }
    tick(); setInterval(tick, 60000);
  });

  /* Magnification lightbox */
  var views = window.EJ_VIEWS || [];
  var lb = document.getElementById('lightbox');
  if (!lb || !views.length) return;
  var img = document.getElementById('lbImg');
  var stage = document.getElementById('lbStage');
  var idx = 0, zoomed = false, tx = 0, ty = 0, dragging = false, sx = 0, sy = 0;
  var stageImg = document.getElementById('stageImg');
  var viewCount = document.getElementById('viewCount');

  function setTransform() { img.style.transform = 'translate(' + tx + 'px,' + ty + 'px) scale(' + (zoomed ? 2.2 : 1) + ')'; }
  function show(i) {
    idx = (i + views.length) % views.length;
    img.src = views[idx].full || views[idx].stage;
    img.alt = views[idx].alt || '';
    zoomed = false; tx = 0; ty = 0; img.classList.remove('zoomed'); setTransform();
    if (viewCount) viewCount.textContent = (idx + 1) + ' / ' + views.length;
    document.querySelectorAll('.thumbs button').forEach(function (b, j) { b.classList.toggle('on', j === idx); });
    if (stageImg && views[idx].stage) stageImg.src = views[idx].stage;
  }
  function open(i) { show(i || 0); lb.classList.add('open'); document.body.style.overflow = 'hidden'; document.getElementById('lbClose').focus(); }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; }

  var mat = document.getElementById('stageMat');
  if (mat) {
    mat.addEventListener('click', function () { open(idx); });
    mat.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(idx); } });
  }
  var mag = document.getElementById('magnifyBtn');
  if (mag) mag.addEventListener('click', function () { open(idx); });
  document.querySelectorAll('.thumbs button').forEach(function (b) {
    b.addEventListener('click', function () { show(parseInt(b.getAttribute('data-view'), 10)); });
  });
  document.getElementById('lbClose').addEventListener('click', close);
  document.getElementById('lbNext').addEventListener('click', function () { show(idx + 1); });
  document.getElementById('lbPrev').addEventListener('click', function () { show(idx - 1); });
  document.getElementById('lbZoom').addEventListener('click', function () { zoomed = !zoomed; if (!zoomed) { tx = 0; ty = 0; } img.classList.toggle('zoomed', zoomed); setTransform(); });
  img.addEventListener('click', function () { if (!dragging) { zoomed = !zoomed; if (!zoomed) { tx = 0; ty = 0; } img.classList.toggle('zoomed', zoomed); setTransform(); } });
  stage.addEventListener('pointerdown', function (e) { if (!zoomed) return; dragging = true; sx = e.clientX - tx; sy = e.clientY - ty; stage.setPointerCapture(e.pointerId); });
  stage.addEventListener('pointermove', function (e) { if (!dragging) return; tx = e.clientX - sx; ty = e.clientY - sy; setTransform(); });
  stage.addEventListener('pointerup', function () { setTimeout(function () { dragging = false; }, 50); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') show(idx + 1);
    if (e.key === 'ArrowLeft') show(idx - 1);
  });
  lb.addEventListener('click', function (e) { if (e.target === lb || e.target === stage) close(); });
})();

/* Stage A: filters auto-submit + grid/list toggle */
(function () {
  var form = document.getElementById('worksFilters');
  if (form) {
    form.querySelectorAll('select').forEach(function (s) {
      s.addEventListener('change', function () { form.submit(); });
    });
  }
  var grid = document.getElementById('worksGrid');
  var bG = document.getElementById('viewGrid'), bL = document.getElementById('viewList');
  if (grid && bG && bL) {
    function setView(list) {
      grid.classList.toggle('list-view', list);
      bG.classList.toggle('on', !list); bL.classList.toggle('on', list);
      bG.setAttribute('aria-pressed', list ? 'false' : 'true');
      bL.setAttribute('aria-pressed', list ? 'true' : 'false');
      try { localStorage.setItem('ej-works-view', list ? 'list' : 'grid'); } catch (e) {}
    }
    var saved = null;
    try { saved = localStorage.getItem('ej-works-view'); } catch (e) {}
    if (saved === 'list') setView(true);
    bG.addEventListener('click', function () { setView(false); });
    bL.addEventListener('click', function () { setView(true); });
  }
})();
