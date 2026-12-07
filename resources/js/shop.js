/* ViroLiving shop: cart drawer, add to bag, product gallery, checkout totals. */
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const csrf = () => $('meta[name="csrf-token"]')?.content;
const cartUrl = document.body.dataset.cartUrl;
const idr = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

async function post(url, data) {
  const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf(), Accept: 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
  const json = await res.json().catch(() => ({}));
  if (!res.ok) throw json;
  return json;
}

/* ---------------------------------------------------------------- drawer */
const drawer = $('#cart-drawer');
function render(json) {
  $$('[data-cart-count]').forEach((el) => { el.textContent = json.count || ''; el.dataset.n = json.count; });
  const btn = $('.cart-btn'); btn?.classList.add('is-bump'); setTimeout(() => btn?.classList.remove('is-bump'), 400);
  if (!drawer) return;
  const body = $('[data-cart-body]', drawer);
  body.innerHTML = json.html;
  const tpl = $('template[data-foot]', body);
  $('[data-cart-foot]', drawer).innerHTML = tpl ? tpl.innerHTML : '';
  tpl?.remove();
}
function openDrawer() {
  if (!drawer) return (location.href = cartUrl);
  drawer.classList.add('is-open'); drawer.setAttribute('aria-hidden', 'false');
  document.documentElement.style.overflow = 'hidden';
  window.__lenis?.stop?.();
}
function closeDrawer() {
  drawer?.classList.remove('is-open'); drawer?.setAttribute('aria-hidden', 'true');
  document.documentElement.style.overflow = '';
  window.__lenis?.start?.();
}
async function loadCart() {
  const res = await fetch(cartUrl, { headers: { Accept: 'application/json' } });
  render(await res.json());
}
$$('[data-cart-open]').forEach((a) => a.addEventListener('click', async (e) => {
  if (!drawer || $('[data-cart-page]')) return;
  e.preventDefault(); openDrawer(); await loadCart();
}));
$$('[data-cart-close]').forEach((b) => b.addEventListener('click', closeDrawer));
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawer(); });

/* ---------------------------------------------------------------- toast */
const toast = $('.toast');
let tt;
function say(msg, link = true) {
  if (!toast) return;
  toast.innerHTML = '';
  toast.append(document.createTextNode('✓ ' + msg));
  if (link) { const a = document.createElement('a'); a.href = cartUrl; a.textContent = document.documentElement.lang === 'id' ? 'Lihat' : 'View'; a.addEventListener('click', (e) => { e.preventDefault(); openDrawer(); loadCart(); }); toast.append(a); }
  toast.classList.add('is-on'); clearTimeout(tt); tt = setTimeout(() => toast.classList.remove('is-on'), 3200);
}

/* ---------------------------------------------------------------- add to bag */
async function add(data, trigger) {
  trigger?.setAttribute('aria-busy', 'true');
  try {
    const json = await post('/cart/add', data);
    render(json);
    if (window.matchMedia('(min-width: 761px)').matches) { openDrawer(); } else { say(json.message); }
  } catch (err) {
    say(err?.message || 'Error', false);
  } finally { trigger?.removeAttribute('aria-busy'); }
}
document.addEventListener('click', (e) => {
  const b = e.target.closest('[data-add]');
  if (!b) return;
  e.preventDefault();
  add({ product_id: +b.dataset.add, qty: 1, colour: b.dataset.colour || null }, b);
});
const form = $('[data-add-form]');
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    add({ product_id: +fd.get('product_id'), qty: +fd.get('qty') || 1, colour: fd.get('colour') }, form.querySelector('[type=submit]'));
  });
  const priceEl = $('[data-line-total]', form);
  const unit = priceEl ? +priceEl.textContent.replace(/\D/g, '') : 0;
  const qty = $('[data-qty] input', form);
  const sync = () => { if (priceEl) priceEl.textContent = idr(unit * Math.max(1, +qty.value || 1)); };
  $$('[data-qty] [data-step]', form).forEach((b) => b.addEventListener('click', () => { qty.value = Math.min(99, Math.max(1, (+qty.value || 1) + +b.dataset.step)); sync(); }));
  qty?.addEventListener('input', sync);
  $$('input[name="colour"]', form).forEach((r) => r.addEventListener('change', () => { const l = $('[data-colour-label]'); if (l) l.textContent = r.value; }));
  // sticky mobile buy bar
  const bar = $('[data-buybar]');
  if (bar) {
    const io = new IntersectionObserver(([en]) => bar.classList.toggle('is-on', !en.isIntersecting && en.boundingClientRect.top < 0));
    io.observe(form);
    $('[data-buybar-add]', bar)?.addEventListener('click', () => form.requestSubmit());
  }
}

/* ---------------------------------------------------------------- line items (drawer + cart page) */
let lineTimer;
document.addEventListener('click', (e) => {
  const line = e.target.closest('[data-line]');
  if (!line) return;
  const input = $('[data-line-qty]', line);
  if (e.target.closest('[data-line-step]')) { input.value = Math.max(0, (+input.value || 0) + +e.target.closest('[data-line-step]').dataset.lineStep); queue(line, input.value); }
  if (e.target.closest('[data-line-remove]')) { queue(line, 0, 0); }
});
document.addEventListener('change', (e) => { const line = e.target.closest('[data-line]'); if (line && e.target.matches('[data-line-qty]')) queue(line, e.target.value); });
function queue(line, qty, wait = 350) {
  clearTimeout(lineTimer);
  lineTimer = setTimeout(async () => {
    const json = await post('/cart/update', { key: line.dataset.line, qty: +qty });
    if ($('[data-cart-page]')) { location.reload(); return; }
    render(json);
  }, wait);
}

/* ---------------------------------------------------------------- product gallery */
const gal = $('[data-gallery]');
if (gal) {
  const main = $('.gallery__main img', gal);
  $$('.gallery__thumbs button', gal).forEach((b) => b.addEventListener('click', () => {
    $$('.gallery__thumbs button', gal).forEach((x) => x.setAttribute('aria-current', 'false'));
    b.setAttribute('aria-current', 'true');
    main.style.opacity = 0;
    setTimeout(() => { main.src = b.dataset.src; main.alt = b.dataset.alt; main.onload = () => (main.style.opacity = 1); }, 180);
  }));
}

/* ---------------------------------------------------------------- checkout totals */
const co = $('[data-checkout]');
if (co) {
  const sub = +co.dataset.subtotal, free = +co.dataset.free;
  const shipOut = $('[data-ship-out]', co), totOut = $('[data-total-out]', co);
  const country = $('[data-country]', co);
  const zones = $$('input[name="shipping_zone"]', co);
  const calc = () => {
    const z = zones.find((r) => r.checked);
    if (!z) return;
    const intl = z.dataset.intl === '1';
    const rate = !intl && sub >= free ? 0 : +z.dataset.rate;
    shipOut.textContent = rate ? idr(rate) : shipOut.dataset.freeLabel;
    shipOut.classList.toggle('free', !rate);
    totOut.textContent = idr(sub + rate);
  };
  const syncCountry = () => {
    const intl = country.value !== 'ID';
    zones.forEach((r) => { const isIntl = r.dataset.intl === '1'; r.closest('label').style.display = intl === isIntl ? '' : 'none'; if (intl && isIntl) r.checked = true; });
    if (!intl && zones.find((r) => r.checked)?.dataset.intl === '1') zones[0].checked = true;
    calc();
  };
  zones.forEach((r) => r.addEventListener('change', calc));
  country?.addEventListener('change', syncCountry);
  syncCountry();
  co.addEventListener('submit', () => { const b = $('[type=submit]', co); b.disabled = true; b.style.opacity = .7; });
}

/* ---------------------------------------------------------------- Midtrans Snap */
$$('[data-snap]').forEach((b) => b.addEventListener('click', () => {
  if (window.snap) window.snap.pay(b.dataset.snap, { onSuccess: () => location.reload(), onPending: () => location.reload() });
}));
const autoSnap = $('[data-snap]');
if (autoSnap && !sessionStorage.getItem('snap-' + autoSnap.dataset.snap)) {
  sessionStorage.setItem('snap-' + autoSnap.dataset.snap, '1');
  window.addEventListener('load', () => setTimeout(() => autoSnap.click(), 400));
}
