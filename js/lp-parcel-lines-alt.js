(() => {
  'use strict';
  const base = (window.BT_LP_ALT_CONFIG && window.BT_LP_ALT_CONFIG.assetBase) ? window.BT_LP_ALT_CONFIG.assetBase : '';
  const labels = ['Close-Up Overhead', 'Wide-Angle Overhead', 'North View', 'South View', 'East View', 'West View'];
  const slugs = ['close-up-overhead', 'wide-angle-overhead', 'north-view', 'south-view', 'east-view', 'west-view'];
  const props = [
    { dir: 'tx', name: 'Robertson County, TX', ac: '41 acres' },
    { dir: 'ca', name: 'El Dorado County, CA', ac: '1 acre' },
    { dir: 'ks', name: 'Clay County, KS', ac: '0.5 acre' },
  ];
  let p = 0, i = 0;
  const $ = id => document.getElementById(id);
  const src = (a, b, small) => `${base}${props[a].dir}/${slugs[b]}${small ? '-sm' : ''}.webp`;

  function thumbs() {
    [...$('thumbs').children].forEach((b, k) => {
      b.querySelector('img').src = src(p, k, true);
    });
  }

  function render() {
    $('main').src = src(p, i, false);
    $('main').alt = labels[i];
    $('cap').innerHTML = `<i>0${i + 1} / 06</i> · ${labels[i]}`;
    $('ptitle').textContent = props[p].name;
    $('pmeta').textContent = `${props[p].ac} · official county GIS boundary · 6-image set`;
    [...$('tabs').children].forEach((t, k) => t.classList.toggle('on', k === p));
    [...$('thumbs').children].forEach((t, k) => t.classList.toggle('on', k === i));
    thumbs();
  }

  props.forEach((x, k) => {
    const b = document.createElement('button');
    b.className = 'tab';
    b.innerHTML = `${x.name}<small>${x.ac}</small>`;
    b.onclick = () => { p = k; i = 0; render(); };
    $('tabs').append(b);
  });

  labels.forEach((l, k) => {
    const b = document.createElement('button');
    b.innerHTML = `<img loading="lazy" alt=""><span>0${k + 1} ${l}</span>`;
    b.onclick = () => { i = k; render(); };
    $('thumbs').append(b);
  });

  $('prev').onclick = () => { i = (i + 5) % 6; render(); };
  $('next').onclick = () => { i = (i + 1) % 6; render(); };
  render();

  const io = new IntersectionObserver(e => e.forEach(x => {
    if (x.isIntersecting) {
      x.target.classList.add('in');
      io.unobserve(x.target);
    }
  }), { threshold: 0.15 });
  document.querySelectorAll('.rv').forEach((e, k) => {
    e.style.transitionDelay = (k % 3) * 90 + 'ms';
    io.observe(e);
  });
  addEventListener('scroll', () => $('nav').classList.toggle('solid', scrollY > 40));
})();
