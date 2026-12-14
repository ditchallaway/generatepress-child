(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const assetBase = (window.BT_LP_CONFIG && window.BT_LP_CONFIG.assetBase) ? window.BT_LP_CONFIG.assetBase : 'assets/';

  const yrEl = document.getElementById('yr');
  if (yrEl) yrEl.textContent = new Date().getFullYear();

  /* ---------- generic reveal-on-scroll ---------- */
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.18, rootMargin: '0px 0px -6% 0px' });
  $$('.reveal, .free__shape').forEach(el => io.observe(el));

  /* ---------- hero: cycle through the three example properties ---------- */
  const props = {
    tx: { label: 'Robertson County, TX', acres: '41 acres' },
    ca: { label: 'El Dorado County, CA', acres: '1 acre' },
    ks: { label: 'Clay County, KS', acres: '0.5 acre' },
  };
  const order = ['tx', 'ca', 'ks'];
  const mainImgs = $$('.hv__main .hv__img');
  const insetImgs = $$('.hv__inset .hv__img');
  const bar = $('#hv-bar'), lab = $('#hv-label'), ac = $('#hv-acres');
  const HERO_MS = 5200;
  let hi = 0, hStart = performance.now(), hRaf;

  function heroShow(i) {
    hi = i;
    mainImgs.forEach((m, n) => m.classList.toggle('is-on', n === i));
    insetImgs.forEach((m, n) => m.classList.toggle('is-on', n === i));
    lab.textContent = props[order[i]].label;
    ac.textContent = props[order[i]].acres;
    hStart = performance.now();
  }
  function heroTick(now) {
    const p = Math.min(1, (now - hStart) / HERO_MS);
    bar.style.width = (p * 100) + '%';
    if (p >= 1) heroShow((hi + 1) % order.length);
    hRaf = requestAnimationFrame(heroTick);
  }
  if (!reduce) {
    hRaf = requestAnimationFrame(heroTick);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) cancelAnimationFrame(hRaf);
      else { hStart = performance.now(); hRaf = requestAnimationFrame(heroTick); }
    });
  } else { bar.style.width = '100%'; }

  /* ---------- the six-view walkthrough ---------- */
  const steps = $$('#steps .step');
  const stage = $('.stage');
  const frame = $('#stage-frame');
  const imgs = [$('#img-a'), $('#img-b')];
  const viewLabel = $('#stage-view'), count = $('#stage-count');
  const dots = $$('#dots i');
  const tabs = $$('.tab');
  const core = $('#compass-core');
  const dirText = $$('#compass text');
  let prop = 'tx', view = 0, front = 0;

  const src = (slug, small) => `${assetBase}${prop}/${slug}${small ? '-sm' : ''}.webp`;
  const setImg = (el, slug) => {
    el.src = src(slug);
    el.srcset = `${src(slug, true)} 720w, ${src(slug)} 1440w`;
    el.sizes = '(max-width: 900px) 100vw, 60vw';
  };

  function render(first) {
    const s = steps[view];
    const slug = s.dataset.slug;
    const back = first ? front : 1 - front;
    setImg(imgs[back], slug);
    const show = () => {
      imgs[back].classList.add('is-on');
      imgs[front].classList.remove('is-on');
      front = back;
    };
    if (imgs[back].complete && imgs[back].naturalWidth) show();
    else imgs[back].onload = show;
    imgs[back].alt = `${props[prop].label}, ${props[prop].acres}: ${s.dataset.name} with parcel line`;

    viewLabel.textContent = s.dataset.name;
    viewLabel.classList.remove('bump'); void viewLabel.offsetWidth; viewLabel.classList.add('bump');
    count.textContent = `${String(view + 1).padStart(2, '0')} / 06`;
    steps.forEach((st, i) => st.classList.toggle('is-active', i === view));
    dots.forEach((d, i) => { d.classList.toggle('on', i === view); d.classList.toggle('done', i < view); });
    const dir = s.dataset.dir;
    core.classList.toggle('on', dir === 'top');
    dirText.forEach(t => t.classList.toggle('on', t.dataset.d === dir));
  }

  /* preload the other frames so scrolling never waits on the network */
  function preload(p) {
    steps.forEach(s => { const i = new Image(); i.src = `${assetBase}${p}/${s.dataset.slug}.webp`; });
  }
  const idle = window.requestIdleCallback || (f => setTimeout(f, 600));
  idle(() => { ['tx', 'ca', 'ks'].forEach(preload); });

  /* which step owns the screen? choose the step crossing a reference line */
  let ticking = false;
  function onScroll() {
    if (ticking) return; ticking = true;
    requestAnimationFrame(() => {
      ticking = false;
      const stacked = innerWidth <= 900;
      const ref = stacked ? stage.getBoundingClientRect().bottom + innerHeight * 0.18 : innerHeight * 0.5;
      let best = view, bestD = Infinity;
      steps.forEach((s, i) => {
        const r = s.getBoundingClientRect();
        const d = ref >= r.top && ref <= r.bottom ? 0 : Math.min(Math.abs(ref - r.top), Math.abs(ref - r.bottom));
        if (d < bestD) { bestD = d; best = i; }
      });
      if (best !== view) { view = best; render(); }
      flowProgress();
    });
  }

  /* property tabs */
  tabs.forEach(t => t.addEventListener('click', () => {
    if (t.dataset.prop === prop) return;
    prop = t.dataset.prop;
    tabs.forEach(x => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on); });
    render();
  }));

  /* ---------- how it works: rail fills as you scroll ---------- */
  const flow = $('#flow'), flowSteps = $$('.flow__step');
  function flowProgress() {
    const r = flow.getBoundingClientRect();
    const start = innerHeight * 0.85, end = innerHeight * 0.4;
    const p = Math.max(0, Math.min(1, (start - r.top) / (start - end + r.height * 0.55)));
    flow.style.setProperty('--p', p.toFixed(3));
    flowSteps.forEach((s, i) => s.classList.toggle('lit', p >= i / (flowSteps.length - 1) - 0.02));
  }

  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', onScroll);
  render(true);
  onScroll();

  /* keyboard: arrow keys on tabs */
  $('.tabs').addEventListener('keydown', (e) => {
    if (!['ArrowLeft', 'ArrowRight'].includes(e.key)) return;
    const i = tabs.findIndex(t => t.classList.contains('is-active'));
    const n = (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
    tabs[n].click(); tabs[n].focus();
  });
})();
