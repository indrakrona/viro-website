import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isDesktop = () => window.matchMedia('(min-width: 901px)').matches;
document.documentElement.classList.remove('no-js');

/* ---------------------------------------------------------------- smooth scroll */
let lenis = null;
if (!reduced) {
  lenis = new Lenis({ lerp: 0.09, wheelMultiplier: 1, smoothWheel: true });
  window.__lenis = lenis;
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
}
const scrollTo = (target) => (lenis ? lenis.scrollTo(target, { offset: -80 }) : document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' }));
$$('a[href^="#"]').forEach((a) => a.addEventListener('click', (e) => { const h = a.getAttribute('href'); if (h.length > 1 && $(h)) { e.preventDefault(); scrollTo(h); } }));

/* ---------------------------------------------------------------- preloader */
const pre = $('.preloader');
function startPage() { document.body.classList.add('is-ready'); heroIntro(); }
if (pre) {
  const seen = sessionStorage.getItem('viroliving-pre');
  if (seen || reduced) { pre.remove(); startPage(); }
  else {
    sessionStorage.setItem('viroliving-pre', '1');
    drawWeave($('.preloader__weave'), { mode: 'full', W: 14, stroke: '#7D9849', animate: true, duration: 1.1 });
    window.addEventListener('load', () => setTimeout(() => { pre.classList.add('is-done'); setTimeout(() => pre.remove(), 1100); startPage(); }, 900));
    setTimeout(() => { if (document.body.contains(pre)) { pre.classList.add('is-done'); startPage(); } }, 3500);
  }
} else { startPage(); }

/* ---------------------------------------------------------------- header */
const header = $('.site-header');
const hasHero = document.body.dataset.hero === '1';
let lastY = 0;
function onScroll() {
  const y = window.scrollY;
  if (!header) return;
  header.classList.toggle('is-scrolled', y > 40);
  document.body.classList.toggle('is-past-top', y > 40);
  header.classList.toggle('is-hero', hasHero && y <= 40);
  const menuOpen = document.body.classList.contains('menu-is-open');
  header.classList.toggle('is-hidden', !menuOpen && y > 400 && y > lastY + 4);
  if (y < lastY - 4) header.classList.remove('is-hidden');
  lastY = y;
}
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

/* ---------------------------------------------------------------- menu */
const menu = $('#site-menu');
$$('[data-menu-toggle]').forEach((b) => b.addEventListener('click', () => {
  const open = !menu.classList.contains('is-open');
  menu.classList.toggle('is-open', open);
  header.classList.toggle('menu-open', open);
  document.body.classList.toggle('menu-is-open', open);
  b.setAttribute('aria-expanded', open);
  menu.setAttribute('aria-hidden', !open);
  open ? lenis?.stop() : lenis?.start();
}));
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { if (menu?.classList.contains('is-open')) $('[data-menu-toggle]').click(); closeSearch(); closeLightbox(); } });

/* ---------------------------------------------------------------- search */
const sov = $('.search-ov');
function closeSearch() { if (sov?.classList.contains('is-open')) { sov.classList.remove('is-open'); lenis?.start(); } }
$$('[data-search-open]').forEach((b) => b.addEventListener('click', () => { sov.classList.add('is-open'); lenis?.stop(); setTimeout(() => $('input', sov).focus(), 50); }));
sov?.addEventListener('click', (e) => { if (e.target === sov) closeSearch(); });
let st;
$('input', sov || document.createElement('div'))?.addEventListener('input', (e) => {
  clearTimeout(st);
  const q = e.target.value.trim();
  const box = $('.search-ov__results');
  if (q.length < 2) { box.innerHTML = ''; return; }
  st = setTimeout(async () => {
    const r = await fetch(`${sov.dataset.endpoint}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' } });
    const items = await r.json();
    box.innerHTML = items.length ? items.map((i) => `<a class="result" href="${i.url}">${i.img ? `<img src="${i.img}" alt="">` : '<span class="ph"></span>'}<span><small>${i.kind}</small><b>${i.title}</b></span></a>`).join('') : `<p class="muted">${sov.dataset.none.replace(':q', q)}</p>`;
  }, 220);
});

/* ---------------------------------------------------------------- weave supergraphic */
// Planks 2W×W / W×2W at lattice (a+2b, a−2b)·W, three strips each (design system: Weave).
function drawWeave(el, opts = {}) {
  if (!el) return;
  const mode = opts.mode || el.dataset.mode || 'corner';
  const W = +(opts.W || el.dataset.w || 13);
  const deg = +(opts.deg ?? el.dataset.deg ?? (mode === 'step' ? 0 : 45));
  const stroke = opts.stroke || el.dataset.stroke || '#B98A58';
  const w = el.clientWidth || 600, h = el.clientHeight || 400;
  const keep = {
    full: () => true,
    corner: (x, y) => x > w * 0.42 - y * 0.25,
    right: (x) => x > w * 0.35,
    left: (x) => x < w * 0.6,
    band: (x, y) => y > h * 0.1 && y < h * 0.9,
    step: (x, y) => y > h * 1.05 - x * 0.75,
    top: (x, y) => y < h * 0.45,
    bottom: (x, y) => y > h * 0.55,
  }[mode] || (() => true);
  const r = deg * Math.PI / 180, c = Math.cos(r), s = Math.sin(r);
  const ns = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
  svg.setAttribute('aria-hidden', 'true');
  svg.setAttribute('preserveAspectRatio', 'xMidYMid slice');
  const g = document.createElementNS(ns, 'g');
  g.setAttribute('fill', 'none'); g.setAttribute('stroke', stroke); g.setAttribute('stroke-width', '1');
  g.setAttribute('transform', `rotate(${deg})`);
  const planks = [];
  const R = Math.ceil((w + h) / W / 2) + 4;
  for (let a = -R * 2; a < R * 2; a++) for (let b = -R; b < R; b++) {
    const x = (a + 2 * b) * W, y = (a - 2 * b) * W;
    for (const [k, X, Y] of [['H', x, y], ['V', x, y + W]]) {
      const pw = k === 'H' ? 2 * W : W, ph = k === 'H' ? W : 2 * W, cx = X + pw / 2, cy = Y + ph / 2;
      const sx = cx * c - cy * s, sy = cx * s + cy * c;
      if (sx < -W * 2 || sy < -W * 2 || sx > w + W * 2 || sy > h + W * 2 || !keep(sx, sy)) continue;
      let d = `M${X} ${Y}h${pw}v${ph}h${-pw}Z`;
      for (const i of [1, 2]) d += k === 'H' ? `M${X} ${Y + ph * i / 3}h${pw}` : `M${X + pw * i / 3} ${Y}v${ph}`;
      const p = document.createElementNS(ns, 'path');
      p.setAttribute('d', d);
      p.setAttribute('vector-effect', 'non-scaling-stroke');
      planks.push({ p, sx, sy });
      g.appendChild(p);
    }
  }
  svg.appendChild(g);
  el.innerHTML = '';
  el.appendChild(svg);
  if ((opts.animate ?? el.dataset.animate !== 'false') && !reduced) {
    const ox = mode === 'corner' || mode === 'right' ? w : mode === 'left' ? 0 : w / 2;
    const oy = mode === 'bottom' || mode === 'step' ? h : mode === 'top' ? 0 : h / 2;
    planks.forEach((pl) => { pl.dist = Math.hypot(pl.sx - ox, pl.sy - oy); });
    const maxD = Math.max(...planks.map((pl) => pl.dist), 1);
    gsap.set(planks.map((pl) => pl.p), { opacity: 0 });
    const run = () => planks.forEach((pl) => gsap.to(pl.p, { opacity: 1, duration: 0.6, delay: (pl.dist / maxD) * (opts.duration || 1.6), ease: 'power2.out' }));
    if (opts.immediate || opts.mode === 'full') run();
    else ScrollTrigger.create({ trigger: el, start: 'top 85%', once: true, onEnter: run });
  }
}
$$('[data-weave]').forEach((el) => drawWeave(el));
let rz;
window.addEventListener('resize', () => { clearTimeout(rz); rz = setTimeout(() => $$('[data-weave]').forEach((el) => drawWeave(el, { animate: false })), 300); });

/* ---------------------------------------------------------------- text splitting */
function splitWords(el, cls = 'line-mask') {
  if (el.dataset.splitDone) return [];
  el.dataset.splitDone = '1';
  const out = [];
  const walk = (node) => {
    [...node.childNodes].forEach((n) => {
      if (n.nodeType === 3) {
        const frag = document.createDocumentFragment();
        n.textContent.split(/(\s+)/).forEach((part) => {
          if (!part) return;
          if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
          const outer = document.createElement('span'); outer.className = cls;
          const inner = document.createElement('span'); inner.textContent = part;
          outer.appendChild(inner); frag.appendChild(outer); out.push(inner);
        });
        n.replaceWith(frag);
      } else if (n.nodeType === 1 && n.tagName !== 'BR') walk(n);
    });
  };
  walk(el);
  return out;
}

function heroIntro() {
  const hero = $('.hero, .brand-hero, .page-intro');
  if (!hero || reduced) return;
  const title = $('[data-split]', hero);
  if (title) {
    const words = splitWords(title);
    gsap.fromTo(words, { yPercent: 110 }, { yPercent: 0, duration: 1.3, ease: 'expo.out', stagger: 0.06, delay: 0.15 });
  }
  gsap.from($$('[data-hero-fade]', hero), { opacity: 0, y: 24, duration: 1.2, ease: 'expo.out', stagger: 0.1, delay: 0.6 });
}

$$('[data-split]').forEach((el) => {
  if (el.closest('.hero, .brand-hero, .page-intro') || reduced) return;
  const words = splitWords(el);
  gsap.fromTo(words, { yPercent: 110 }, { yPercent: 0, duration: 1.2, ease: 'expo.out', stagger: 0.04, scrollTrigger: { trigger: el, start: 'top 85%' } });
});

/* statement: words light up as you scroll */
$$('[data-statement]').forEach((el) => {
  if (reduced) return;
  const words = splitWords(el, 'w');
  gsap.to(words.map((w) => w.parentElement), { opacity: 1, stagger: 0.08, ease: 'none', scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: true } });
});

/* ---------------------------------------------------------------- parallax */
if (!reduced) {
  $$('.hero__media, .brand-hero__media').forEach((m) => {
    gsap.to(m, { yPercent: 18, ease: 'none', scrollTrigger: { trigger: m.parentElement, start: 'top top', end: 'bottom top', scrub: true } });
    const img = $('img, video', m);
    if (img) gsap.fromTo(img, { scale: 1.18 }, { scale: 1.04, duration: 2.4, ease: 'expo.out' });
  });
  $$('[data-parallax]').forEach((el) => {
    const speed = parseFloat(el.dataset.parallax) || 12;
    gsap.fromTo(el, { yPercent: -speed }, { yPercent: speed, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
  $$('[data-float]').forEach((el) => {
    const speed = parseFloat(el.dataset.float) || 60;
    gsap.fromTo(el, { y: speed }, { y: -speed, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
}

/* ---------------------------------------------------------------- reveals */
const io = new IntersectionObserver((entries) => entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -10% 0px' });
$$('[data-reveal], .reveal-img').forEach((el) => io.observe(el));
$$('[data-stagger]').forEach((wrap) => [...wrap.children].forEach((c, i) => { c.setAttribute('data-reveal', ''); c.style.setProperty('--d', `${(i % 6) * 0.08}s`); io.observe(c); }));

/* ---------------------------------------------------------------- stats */
$$('[data-count]').forEach((el) => {
  const end = parseFloat(el.dataset.count);
  const dec = (el.dataset.count.split('.')[1] || '').length;
  const obj = { v: 0 };
  ScrollTrigger.create({ trigger: el, start: 'top 85%', once: true, onEnter: () => gsap.to(obj, { v: end, duration: reduced ? 0 : 2.2, ease: 'power3.out', onUpdate: () => { el.textContent = (end >= 1900 && end <= 2100 && !dec) ? String(Math.round(obj.v)) : obj.v.toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec }); } }) });
});

/* ---------------------------------------------------------------- ecosystem pin */
$$('.eco').forEach((eco) => {
  const pin = $('.eco__pin', eco), slides = $$('.eco-slide', eco), bg = $('.eco__bg', eco);
  const title = $('.eco__title', eco), role = $('.eco__role', eco), count = $('.eco__count', eco), stage = $('.eco__stage', eco);
  if (!slides.length) return;
  const set = (i) => {
    slides.forEach((s, k) => {
      const on = k === i;
      s.classList.toggle('is-active', on);
      gsap.to(s, { opacity: on ? 1 : 0, duration: 0.7, ease: 'power2.out' });
      const im = $('.eco-slide__img img', s);
      if (on && im) gsap.fromTo(im, { scale: 1.16 }, { scale: 1.02, duration: 1.6, ease: 'expo.out' });
    });
    const s = slides[i];
    bg.style.backgroundColor = s.dataset.bg;
    stage.classList.toggle('eco-dark', s.dataset.dark === '1');
    if (title) title.innerHTML = s.dataset.title;
    if (role) role.textContent = s.dataset.role;
    if (count) { $('em', count).textContent = String(i + 1).padStart(2, '0'); count.style.setProperty('--p', (i + 1) / slides.length); }
  };
  set(0);
  if (!isDesktop() || reduced) { slides.forEach((s) => { s.style.opacity = 1; s.classList.add('is-active'); }); return; }
  let cur = 0;
  ScrollTrigger.create({
    trigger: pin, start: 'top top', end: () => `+=${window.innerHeight * (slides.length - 0.2)}`, pin: true, scrub: true,
    onUpdate: (self) => { const i = Math.min(slides.length - 1, Math.floor(self.progress * slides.length)); if (i !== cur) { cur = i; set(i); } },
  });
});

/* value chain */
$$('.chain').forEach((ch) => { const l = $('.chain__line', ch); if (l && !reduced) gsap.to(l, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: ch, start: 'top 75%', end: 'bottom 50%', scrub: true } }); });

/* ---------------------------------------------------------------- horizontal scroll */
$$('.hscroll').forEach((sec) => {
  const track = $('.hscroll__track', sec), bar = $('.hscroll__progress b', sec);
  if (!track || reduced || window.matchMedia('(max-width: 760px)').matches) return;
  const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
  gsap.to(track, {
    x: () => -dist(), ease: 'none',
    scrollTrigger: { trigger: sec, start: 'top top', end: () => `+=${dist()}`, pin: true, scrub: 0.6, invalidateOnRefresh: true, onUpdate: (s) => bar && (bar.style.transform = `scaleX(${s.progress})`) },
  });
  $$('.hcard__img img', sec).forEach((img) => gsap.fromTo(img, { xPercent: -6 }, { xPercent: 6, ease: 'none', scrollTrigger: { trigger: sec, start: 'top top', end: () => `+=${dist()}`, scrub: true } }));
});

/* ---------------------------------------------------------------- cursor + magnetic */
const cursor = $('.cursor');
if (cursor && window.matchMedia('(hover: hover)').matches) {
  const xTo = gsap.quickTo(cursor, 'x', { duration: 0.35, ease: 'power3' }), yTo = gsap.quickTo(cursor, 'y', { duration: 0.35, ease: 'power3' });
  window.addEventListener('mousemove', (e) => { xTo(e.clientX); yTo(e.clientY); });
  document.addEventListener('mouseover', (e) => {
    const t = e.target.closest('[data-cursor]');
    if (t) { cursor.textContent = t.dataset.cursor; cursor.classList.add('is-on'); } else cursor.classList.remove('is-on');
  });
  $$('.btn, .icon-btn').forEach((b) => {
    b.addEventListener('mousemove', (e) => { const r = b.getBoundingClientRect(); gsap.to(b, { x: (e.clientX - r.left - r.width / 2) * 0.18, y: (e.clientY - r.top - r.height / 2) * 0.25, duration: 0.6, ease: 'power3' }); });
    b.addEventListener('mouseleave', () => gsap.to(b, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, .4)' }));
  });
}

/* ---------------------------------------------------------------- lightbox */
const lb = $('.lightbox');
let lbItems = [], lbI = 0;
function showLb(i) { lbI = (i + lbItems.length) % lbItems.length; const it = lbItems[lbI]; $('img', lb).src = it.href; $('img', lb).alt = it.alt; $('.lightbox__cap', lb).textContent = it.cap || ''; }
function closeLightbox() { if (lb?.classList.contains('is-open')) { lb.classList.remove('is-open'); lenis?.start(); } }
document.addEventListener('click', (e) => {
  const a = e.target.closest('[data-lightbox]');
  if (!a || !lb) return;
  e.preventDefault();
  const group = a.dataset.lightbox;
  lbItems = $$(`[data-lightbox="${group}"]`).map((x) => ({ href: x.getAttribute('href'), alt: $('img', x)?.alt || '', cap: x.dataset.caption }));
  showLb(lbItems.findIndex((x) => x.href === a.getAttribute('href')));
  lb.classList.add('is-open'); lenis?.stop();
});
lb && ($('.lb-close', lb).onclick = closeLightbox, $('.lb-prev', lb).onclick = () => showLb(lbI - 1), $('.lb-next', lb).onclick = () => showLb(lbI + 1));
document.addEventListener('keydown', (e) => { if (lb?.classList.contains('is-open')) { if (e.key === 'ArrowRight') showLb(lbI + 1); if (e.key === 'ArrowLeft') showLb(lbI - 1); } });

/* ---------------------------------------------------------------- video embeds */
$$('[data-video]').forEach((v) => v.addEventListener('click', () => {
  const url = v.dataset.video;
  let src = null;
  const yt = url.match(/(?:youtu\.be\/|v=|shorts\/|embed\/)([\w-]{11})/);
  const vm = url.match(/vimeo\.com\/(\d+)/);
  if (yt) src = `https://www.youtube-nocookie.com/embed/${yt[1]}?autoplay=1&rel=0`;
  else if (vm) src = `https://player.vimeo.com/video/${vm[1]}?autoplay=1`;
  if (src) v.innerHTML = `<iframe src="${src}" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Video"></iframe>`;
  else v.innerHTML = `<video src="${url}" controls autoplay playsinline></video>`;
}, { once: true }));

/* ---------------------------------------------------------------- project filters + map */
const pf = $('[data-project-filter]');
if (pf) {
  const items = $$('[data-project]');
  const state = { sector: 'all', brand: 'all' };
  const apply = () => {
    items.forEach((it) => {
      const ok = (state.sector === 'all' || it.dataset.sector === state.sector) && (state.brand === 'all' || (it.dataset.brands || '').split(' ').includes(state.brand));
      it.classList.toggle('is-hidden-filter', !ok);
    });
    ScrollTrigger.refresh();
    window.dispatchEvent(new CustomEvent('projects:filter', { detail: state }));
  };
  $$('[data-filter]', pf).forEach((b) => b.addEventListener('click', () => {
    const [k, v] = b.dataset.filter.split(':');
    state[k] = v;
    $$(`[data-filter^="${k}:"]`, pf).forEach((x) => x.setAttribute('aria-pressed', x === b));
    apply();
  }));
  const mapEl = $('#project-map'), gridEl = $('#project-grid');
  let map = null;
  $$('[data-view]').forEach((b) => b.addEventListener('click', async () => {
    $$('[data-view]').forEach((x) => x.setAttribute('aria-pressed', x === b));
    const showMap = b.dataset.view === 'map';
    mapEl.hidden = !showMap; gridEl.hidden = showMap;
    if (showMap && !map) {
      const L = (await import('leaflet')).default;
      await import('leaflet/dist/leaflet.css');
      map = L.map(mapEl, { scrollWheelZoom: false, worldCopyJump: true }).setView([5, 100], 3);
      L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; OpenStreetMap, &copy; CARTO', maxZoom: 18 }).addTo(map);
      const icon = L.divIcon({ className: '', html: '<span class="map-pin"></span>', iconSize: [18, 18] });
      const pts = [];
      items.forEach((it) => {
        if (!it.dataset.lat) return;
        const ll = [+it.dataset.lat, +it.dataset.lng];
        pts.push(ll);
        L.marker(ll, { icon }).addTo(map).bindPopup(`<a class="map-pop" href="${it.getAttribute('href')}">${it.dataset.img ? `<img src="${it.dataset.img}" alt="">` : ''}<b>${it.dataset.title}</b><span>${it.dataset.loc}</span></a>`);
      });
      if (pts.length) map.fitBounds(pts, { padding: [40, 40] });
    }
    if (map) setTimeout(() => map.invalidateSize(), 50);
    ScrollTrigger.refresh();
  }));
}

/* ---------------------------------------------------------------- forms */
$$('form[data-ajax]').forEach((form) => form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = $('button[type="submit"]', form);
  const label = btn?.innerHTML;
  $$('.err', form).forEach((x) => x.remove());
  if (btn) { btn.disabled = true; btn.innerHTML = btn.dataset.sending || '…'; }
  try {
    const r = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content }, body: new FormData(form) });
    const data = await r.json();
    if (r.ok) {
      const done = $(form.dataset.done);
      if (done) { done.hidden = false; $('[data-name]', done) && ($('[data-name]', done).textContent = data.name || ''); form.hidden = true; scrollTo(form.dataset.done); }
      else { form.reset(); const ok = document.createElement('p'); ok.className = 'small'; ok.textContent = form.dataset.ok || 'Thank you.'; form.after(ok); }
    } else if (data.errors) {
      Object.entries(data.errors).forEach(([k, msgs]) => {
        const f = form.querySelector(`[name="${k}"], [name="${k}[]"]`);
        const holder = f?.closest('.field, .check') || form;
        const p = document.createElement('span'); p.className = 'err'; p.textContent = msgs[0]; holder.appendChild(p);
      });
    }
  } catch (err) { alert(form.dataset.error || 'Error'); }
  if (btn) { btn.disabled = false; btn.innerHTML = label; }
}));

/* ---------------------------------------------------------------- utm capture for enquiries */
const params = new URLSearchParams(location.search);
['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach((k) => { if (params.get(k)) sessionStorage.setItem(k, params.get(k)); });
$$('form[data-utm]').forEach((f) => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach((k) => { const v = sessionStorage.getItem(k); if (v) { const i = document.createElement('input'); i.type = 'hidden'; i.name = k; i.value = v; f.appendChild(i); } }));

window.addEventListener('load', () => ScrollTrigger.refresh());
