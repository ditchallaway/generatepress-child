(() => {
  document.documentElement.classList.add('js');
  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const assetBase = (window.READYPLAT_CONFIG && window.READYPLAT_CONFIG.assetBase)
    ? window.READYPLAT_CONFIG.assetBase
    : '';
  // Respect data-saver / slow connections: skip speculative image preloading
  const conn = navigator.connection || {};
  const lightData = conn.saveData || /(^|-)2g$/.test(conn.effectiveType || '');

  // Year
  const yearEl = $('#year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  // Scroll reveal
  const revealEls = $$('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  let pauseHero = () => {};
  let resumeHero = () => {};

  // Hero slider: auto-cycles through example properties; pills switch manually
  const INTERVAL = 5000;
  const slider = $('#hero-slider');
  const btns = $$('.hero-switch-btn');
  const img = $('#hero-preview-img');
  const label = $('#hero-sample-label');
  const caption = $('#hero-sample-caption');
  const progress = $('#hero-progress');
  const modalOpen = () => !!document.querySelector('#lightbox-modal.is-open');

  if (slider && btns.length && img) {
    let current = 0;
    let timer = null;

    const pauseBtn = $('#hero-pause-btn');
    const pauseText = $('.hero-card__pause-text');
    let userPaused = reduceMotion; // reduced-motion users start paused
    let focusInside = false;

    // Preload slide images so switching is instant (skipped on data saver)
    if (!lightData) btns.forEach((b) => { const p = new Image(); p.src = b.dataset.heroSrc; });

    const show = (idx) => {
      current = (idx + btns.length) % btns.length;
      const btn = btns[current];
      btns.forEach((b) => { const on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', String(on)); });
      img.style.opacity = '0.35';
      setTimeout(() => {
        img.src = btn.dataset.heroSrc;
        label.textContent = btn.dataset.heroLabel;
        caption.textContent = btn.dataset.heroCaption;
        img.alt = `Parcel line image example: ${btn.dataset.heroCaption}`;
        img.style.opacity = '1';
      }, 120);
    };

    const restartProgress = () => {
      if (!progress) return;
      progress.style.setProperty('--hero-interval', `${INTERVAL}ms`);
      progress.classList.remove('is-running');
      void progress.offsetWidth; // reflow to restart animation
      progress.classList.add('is-running');
    };

    const start = () => {
      if (userPaused || hovering || focusInside || document.hidden || modalOpen()) return;
      stop();
      restartProgress();
      timer = setInterval(() => { show(current + 1); restartProgress(); }, INTERVAL);
    };
    const stop = () => {
      clearInterval(timer);
      timer = null;
      if (progress) progress.classList.remove('is-running');
    };

    pauseHero = stop;
    resumeHero = start;

    let hovering = false;
    const syncPauseBtn = () => {
      if (!pauseBtn) return;
      pauseBtn.setAttribute('aria-pressed', String(userPaused));
      pauseText.textContent = userPaused ? 'Play' : 'Pause';
      pauseBtn.setAttribute('aria-label', userPaused ? 'Play example slideshow' : 'Pause example slideshow');
    };
    syncPauseBtn();
    if (pauseBtn) pauseBtn.addEventListener('click', () => { userPaused = !userPaused; syncPauseBtn(); userPaused ? stop() : start(); });
    // Picking an example manually stops the auto-advance so it doesn't move out from under the user
    btns.forEach((btn, i) => btn.addEventListener('click', () => { show(i); userPaused = true; syncPauseBtn(); stop(); }));
    slider.addEventListener('mouseenter', () => { hovering = true; stop(); });
    slider.addEventListener('mouseleave', () => { hovering = false; start(); });
    slider.addEventListener('focusin', () => { focusInside = true; stop(); });
    slider.addEventListener('focusout', (e) => { if (!slider.contains(e.relatedTarget)) { focusInside = false; start(); } });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    start();
  }

  // Lightbox (shared by hero zoom, 360° stage, and package thumbnails)
  const modal = $('#lightbox-modal');
  const lbImg = $('#lightbox-img');
  const lbCaption = $('#lightbox-caption');
  const lbClose = modal ? $('.modal__close', modal) : null;
  let returnFocus = null;
  const openLightbox = (src, alt, captionText) => {
    if (!modal || !lbImg) return;
    returnFocus = document.activeElement;
    lbImg.src = src;
    lbImg.alt = alt || '';
    if (lbCaption) lbCaption.textContent = captionText || '';
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    pauseHero();
    if (lbClose) lbClose.focus();
  };
  const close = () => {
    if (!modal || !modal.classList.contains('is-open')) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (returnFocus && returnFocus.focus) returnFocus.focus({ preventScroll: true });
    resumeHero();
  };
  const zoomBtn = $('#hero-zoom-btn');
  if (zoomBtn && img) zoomBtn.addEventListener('click', () => openLightbox(img.src, img.alt, caption.textContent));
  $$('.thumb-btn').forEach((btn) => {
    const thumb = $('img', btn);
    btn.addEventListener('click', () => openLightbox(btn.dataset.lightboxSrc || thumb.src, btn.dataset.lightboxCaption || thumb.alt, btn.dataset.lightboxCaption || thumb.alt));
  });
  $$('[data-close-lightbox]').forEach((el) => el.addEventListener('click', close));
  window.addEventListener('keydown', (e) => {
    if (!modalOpen()) return;
    if (e.key === 'Escape') close();
    if (e.key === 'Tab' && lbClose) { e.preventDefault(); lbClose.focus(); } // only one focusable control: keep focus in the dialog
  });

  // What You Get: scroll-driven six-view walkthrough (adapted from parcel-lines)
  (() => {
    const steps = $$('#shot-steps .shot-step');
    const stage = $('.shots .stage');
    if (!steps.length || !stage) return;

    const PROPS = {
      lake: { dir: 'Parcel_291365000', label: 'Lakefront Lot', acres: '0.4 acres' },
      farm: { dir: 'Parcel_J37000584040000', label: 'Riverfront Farmland', acres: '263.8 acres' },
      coastal: { dir: 'Parcel_4240100166', label: 'Coastal Tract', acres: '5.3 acres' },
      island: { dir: 'island', label: 'Private Lake Island', acres: '3.3 acres' },
      ca: { dir: 'El-Dorado-County-California-1acres', label: 'Lake Tahoe, CA', acres: '1 acre' },
    };
    const imgs = [$('#img-a'), $('#img-b')];
    const stageFrame = $('#stage-frame');
    const viewLabel = $('#stage-view');
    const count = $('#stage-count');
    const dots = $$('#shot-dots i');
    const tabs = $$('.shot-tab');
    const core = $('#compass-core');
    const dirText = $$('#compass text');
    let prop = 'lake';
    let view = 0;
    let front = 0;

    const src = (p, file) => `${assetBase}example-images/${PROPS[p].dir}/${file}.png`;

    const render = (first) => {
      const s = steps[view];
      const back = first ? front : 1 - front;
      const el = imgs[back];
      const swap = () => {
        el.classList.add('is-on');
        if (!first) imgs[front].classList.remove('is-on');
        front = back;
      };
      el.onload = null;
      el.src = src(prop, s.dataset.file);
      el.alt = `${PROPS[prop].label}, ${PROPS[prop].acres}: ${s.dataset.name} with parcel line`;
      if (el.complete && el.naturalWidth) swap();
      else el.onload = swap;

      viewLabel.textContent = s.dataset.name;
      if (!reduceMotion) {
        viewLabel.classList.remove('bump');
        void viewLabel.offsetWidth;
        viewLabel.classList.add('bump');
      }
      count.textContent = `${String(view + 1).padStart(2, '0')} / 06`;
      steps.forEach((st, i) => st.classList.toggle('is-active', i === view));
      dots.forEach((d, i) => { d.classList.toggle('on', i === view); d.classList.toggle('done', i < view); });
      const dir = s.dataset.dir;
      core.classList.toggle('on', dir === 'top');
      dirText.forEach((t) => t.classList.toggle('on', t.dataset.d === dir));
    };

    if (stageFrame) {
      const openStage = () => {
        const s = steps[view];
        const p = PROPS[prop];
        openLightbox(src(prop, s.dataset.file), `${p.label}, ${p.acres}: ${s.dataset.name}`, `${p.label} (${p.acres}) — ${s.dataset.name}`);
      };
      stageFrame.addEventListener('click', openStage);
      stageFrame.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openStage(); }
      });
    }

    // Preload only the selected property's six frames (the full set is ~70 MB, too much for phones on data)
    const idle = window.requestIdleCallback || ((f) => setTimeout(f, 600));
    const preloaded = new Set();
    const preload = (p) => {
      if (lightData || preloaded.has(p)) return;
      preloaded.add(p);
      idle(() => steps.forEach((s) => { const i = new Image(); i.src = src(p, s.dataset.file); }));
    };
    preload(prop);

    // Pick the step crossing a reference line on screen
    let ticking = false;
    const onScroll = () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        ticking = false;
        const stacked = window.innerWidth <= 900;
        const ref = stacked ? stage.getBoundingClientRect().bottom + window.innerHeight * 0.18 : window.innerHeight * 0.5;
        let best = view;
        let bestD = Infinity;
        steps.forEach((s, i) => {
          const r = s.getBoundingClientRect();
          const d = ref >= r.top && ref <= r.bottom ? 0 : Math.min(Math.abs(ref - r.top), Math.abs(ref - r.bottom));
          if (d < bestD) { bestD = d; best = i; }
        });
        if (best !== view) { view = best; render(); }
      });
    };

    tabs.forEach((t) => t.addEventListener('click', () => {
      if (t.dataset.prop === prop) return;
      prop = t.dataset.prop;
      preload(prop);
      tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', String(on)); });
      render();
    }));

    const shotTabs = $('.shot-tabs');
    if (shotTabs) {
      shotTabs.addEventListener('keydown', (e) => {
        if (!['ArrowLeft', 'ArrowRight'].includes(e.key)) return;
        const i = tabs.findIndex((t) => t.classList.contains('is-active'));
        const n = (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
        tabs[n].click();
        tabs[n].focus();
      });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    render(true);
    onScroll();
  })();

  // Overview page: interactive Overhead Example Viewer (#overview-viewer)
  (() => {
    const viewer = $('#overview-viewer');
    const propBtns = $$('.ov-prop-btn', viewer || document);
    const zoomBtns = $$('.ov-zoom-btn', viewer || document);
    const ovImg = $('#overview-img');
    const ovLabel = $('#overview-sample-label');
    const ovCaption = $('#overview-sample-caption');
    const ovZoomBtn = $('#overview-zoom-btn');
    if (!viewer || !ovImg || !propBtns.length || !zoomBtns.length) return;

    let activeProp = propBtns.find((b) => b.classList.contains('is-active')) || propBtns[0];
    let activeZoom = zoomBtns.find((b) => b.classList.contains('is-active')) || zoomBtns[0];

    const preloadProp = (propBtn) => {
      if (lightData || !propBtn) return;
      zoomBtns.forEach((zb) => {
        const pre = new Image();
        pre.src = `${assetBase}example-images/${propBtn.dataset.dir}/${zb.dataset.file}.png`;
      });
    };

    const sync = () => {
      const dir = activeProp.dataset.dir;
      const file = activeZoom.dataset.file;
      const zoomLabel = activeZoom.dataset.zoomLabel || activeZoom.textContent.trim();
      const nextSrc = `${assetBase}example-images/${dir}/${file}.png`;

      ovImg.style.opacity = '0.35';
      setTimeout(() => {
        ovImg.src = nextSrc;
        ovImg.alt = `${activeProp.dataset.label} — ${zoomLabel}`;
        if (ovLabel) ovLabel.textContent = zoomLabel;
        if (ovCaption) ovCaption.textContent = `${activeProp.dataset.caption} (${zoomLabel})`;
        ovImg.style.opacity = '1';
      }, 100);
    };

    propBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (btn === activeProp) return;
        activeProp = btn;
        propBtns.forEach((b) => {
          const on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-pressed', String(on));
        });
        preloadProp(activeProp);
        sync();
      });
    });

    zoomBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (btn === activeZoom) return;
        activeZoom = btn;
        zoomBtns.forEach((b) => {
          const on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-pressed', String(on));
        });
        sync();
      });
    });

    if (ovZoomBtn) {
      ovZoomBtn.addEventListener('click', () => {
        openLightbox(ovImg.src, ovImg.alt, ovCaption ? ovCaption.textContent : '');
      });
    }

    preloadProp(activeProp);
  })();
})();
