const menu = document.getElementById('site-menu');
const burger = document.querySelector('.burger');
const scrim = document.querySelector('.scrim');
function setMenu(open) {
  menu.dataset.open = open;
  burger.setAttribute('aria-expanded', open);
  burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  scrim.hidden = !open;
}
burger.addEventListener('click', () => setMenu(menu.dataset.open !== 'true'));
scrim.addEventListener('click', () => setMenu(false));
menu.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setMenu(false); });

document.querySelectorAll('[data-tab]').forEach((el) => el.addEventListener('click', () => {
  const tab = el.dataset.tab;
  document.querySelectorAll('[data-panel]').forEach((p) => { p.hidden = p.dataset.panel !== tab; });
  document.querySelectorAll('.tabs [data-tab]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.tab === tab));
  updateNav();
}));

const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

// every YouTube video plays in the pop-up; the iframe is created on open and removed on close so the video stops
const modal = document.querySelector('.vmodal');
const vframe = modal.querySelector('.vframe');
const openVideo = (id, title) => {
  const f = document.createElement('iframe');
  f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&playsinline=1';
  f.title = title;
  f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
  f.allowFullscreen = true;
  f.referrerPolicy = 'strict-origin-when-cross-origin';
  vframe.replaceChildren(f);
  modal.showModal();
};
document.querySelectorAll('[data-video]').forEach((a) => a.addEventListener('click', (e) => {
  e.preventDefault();
  openVideo(a.dataset.video, a.getAttribute('aria-label'));
}));
modal.querySelector('.vclose').addEventListener('click', () => modal.close());
modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
modal.addEventListener('close', () => { if (!modal.open) vframe.replaceChildren(); });

// pictures marked data-youtube get a big play button over them that opens the video in the pop-up
document.querySelectorAll('img[data-youtube]').forEach((img) => {
  const watch = img.parentElement.querySelector(':scope > a[data-video]');
  const box = document.createElement('button');
  box.type = 'button';
  box.className = 'vbg';
  box.style.cssText = img.style.cssText;
  box.style.transform = '';
  box.style.background = '#1C1D5C url(' + img.getAttribute('src') + ') center / cover';
  box.setAttribute('aria-label', watch ? watch.getAttribute('aria-label') : 'Play video');
  box.innerHTML = '<span class="vplay" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 12 12"><path d="M3.5 1.5v9l7-4.5z" fill="currentColor"></path></svg></span>';
  if (watch) watch.style.display = 'none';
  img.replaceWith(box);
  box.addEventListener('click', () => openVideo(img.dataset.youtube, box.getAttribute('aria-label')));
});

// key numbers count up the first time they come into view
const fmt = new Intl.NumberFormat('en-IN');
const counter = new IntersectionObserver((entries) => entries.forEach((e) => {
  if (!e.isIntersecting) return;
  counter.unobserve(e.target);
  const el = e.target, end = +el.dataset.count, suffix = el.dataset.suffix, t0 = performance.now();
  const tick = (now) => {
    const p = Math.min((now - t0) / 1600, 1);
    el.textContent = fmt.format(Math.round(end * (1 - Math.pow(1 - p, 3)))) + suffix;
    if (p < 1) requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
}), { threshold: 0.6 });
if (!still) document.querySelectorAll('[data-count]').forEach((el) => counter.observe(el));

// project carousel: arrow buttons, arrow keys, and auto-scroll that pauses for the user
const projects = document.getElementById('projects');
const carouselNav = document.querySelector('.carousel-nav');
const track = () => document.querySelector('[data-panel]:not([hidden]) .track');
let lastUser = 0, hovering = false;
function step(dir) {
  const t = track();
  if (!t || t.scrollWidth <= t.clientWidth + 4) return;
  const by = t.querySelector('article').offsetWidth + 24;
  const behavior = still ? 'auto' : 'smooth';
  if (dir > 0 && t.scrollLeft + t.clientWidth >= t.scrollWidth - 4) t.scrollTo({ left: 0, behavior });
  else if (dir < 0 && t.scrollLeft <= 4) t.scrollTo({ left: t.scrollWidth, behavior });
  else t.scrollBy({ left: dir * by, behavior });
}
function updateNav() {
  if (!carouselNav) return;
  const t = track();
  carouselNav.hidden = !t || t.scrollWidth <= t.clientWidth + 4;
}
// the carousel only exists on the home page
if (projects) {
carouselNav.addEventListener('click', (e) => {
  const b = e.target.closest('[data-step]');
  if (b) { lastUser = Date.now(); step(+b.dataset.step); }
});
document.addEventListener('keydown', (e) => {
  if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
  if (e.target.closest && e.target.closest('input, select, textarea')) return;
  const r = projects.getBoundingClientRect();
  if (r.top > innerHeight || r.bottom < 0) return;
  e.preventDefault();
  lastUser = Date.now();
  step(e.key === 'ArrowRight' ? 1 : -1);
});
projects.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') hovering = true; });
projects.addEventListener('pointerleave', () => { hovering = false; });
projects.addEventListener('pointerdown', () => { lastUser = Date.now(); });
addEventListener('resize', updateNav);
updateNav();
if (!still) setInterval(() => {
  const r = projects.getBoundingClientRect();
  if (hovering || modal.open || document.hidden || Date.now() - lastUser < 6000 || r.top > innerHeight || r.bottom < 0) return;
  if (projects.querySelector(':focus-visible')) return;
  step(1);
}, 3500);
}

// links from other pages, e.g. index.php?tab=completed#projects, open that projects tab
const startTab = new URLSearchParams(location.search).get('tab');
const startButton = [...document.querySelectorAll('.tabs [data-tab]')].find((b) => b.dataset.tab === startTab);
if (startButton) startButton.click();

// enquiry form: checks each field, sends without leaving the page, then shows the thank-you card
const enquiryForm = document.querySelector('form[data-enquiry]');
if (enquiryForm) {
  enquiryForm.noValidate = true; // these messages replace the browser's own pop-ups
  const sendButton = enquiryForm.querySelector('.eq-send');
  const alertBox = enquiryForm.querySelector('.eq-alert');
  // the same checks as enquiry_errors() in includes/enquiry.php: keep the two in step
  const checks = {
    name: (el) => (el.value.trim().length >= 2 ? '' : 'Please enter your name.'),
    phone: (el) => {
      const v = el.value.trim();
      const digits = v.replace(/\D/g, '').length;
      if (!v) return 'Please enter your phone number.';
      return /^\+?[0-9 ()-]+$/.test(v) && digits >= 10 && digits <= 15 ? '' : 'Please enter a valid phone number, e.g. +91 98765 43210.';
    },
    email: (el) => {
      const v = el.value.trim();
      if (!v) return 'Please enter your email address.';
      return /^[^\s@]+@[^\s@.]+(\.[^\s@.]+)+$/.test(v) ? '' : 'Please enter a valid email address, e.g. name@example.com.';
    },
    consent: (el) => (el.checked ? '' : 'Please agree to the terms to send your enquiry.'),
  };
  const fieldEl = (name) => enquiryForm.elements[name];
  const showError = (name, message) => {
    const el = fieldEl(name);
    document.getElementById(el.getAttribute('aria-describedby')).textContent = message;
    if (message) el.setAttribute('aria-invalid', 'true');
    else el.removeAttribute('aria-invalid');
  };
  const check = (name) => {
    const message = checks[name](fieldEl(name));
    showError(name, message);
    return !message;
  };
  // bring the first field to fix to the middle of the screen, clear of the sticky header
  const goTo = (name) => {
    const el = fieldEl(name);
    el.focus({ preventScroll: true });
    el.scrollIntoView({ block: 'center', behavior: still ? 'auto' : 'smooth' });
  };
  Object.keys(checks).forEach((name) => {
    const el = fieldEl(name);
    // check when the visitor leaves a field they typed in, then again as they type, so the message clears once it's right
    el.addEventListener('blur', () => { if (el.type !== 'checkbox' && el.value.trim()) check(name); });
    el.addEventListener('input', () => { if (el.hasAttribute('aria-invalid')) check(name); });
    el.addEventListener('change', () => { if (el.type === 'checkbox') check(name); });
  });

  const setBusy = (busy) => {
    sendButton.disabled = busy;
    sendButton.setAttribute('aria-busy', busy);
    sendButton.querySelector('.eq-label').textContent = busy ? 'Sending…' : 'Send enquiry';
  };
  const showThanks = () => {
    const card = document.getElementById('enquiry-done').content.firstElementChild.cloneNode(true);
    card.style.minHeight = enquiryForm.offsetHeight + 'px'; // same height as the form, so the page doesn't jump
    const swap = () => { enquiryForm.replaceWith(card); card.focus({ preventScroll: true }); };
    if (still) return swap();
    enquiryForm.classList.add('is-leaving');
    setTimeout(swap, 250);
  };

  enquiryForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (sendButton.disabled) return;
    alertBox.hidden = true;
    const wrong = Object.keys(checks).filter((name) => !check(name));
    if (wrong.length) { goTo(wrong[0]); return; }
    setBusy(true);
    try {
      const res = await fetch(enquiryForm.action, { method: 'POST', body: new FormData(enquiryForm), headers: { Accept: 'application/json' } });
      const reply = await res.json();
      if (reply.status === 'sent') return showThanks();
      if (reply.status === 'invalid') {
        Object.keys(checks).forEach((name) => showError(name, reply.errors[name] || ''));
        const first = Object.keys(checks).find((name) => reply.errors[name]);
        if (first) goTo(first);
      } else {
        alertBox.hidden = false;
      }
    } catch {
      alertBox.hidden = false;
    }
    setBusy(false);
  });
  addEventListener('pageshow', () => setBusy(false));
}
