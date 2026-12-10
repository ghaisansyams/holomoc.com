/* About Us: every block fades in as it enters the screen and fades out as it leaves, following the scroll both ways. */
(() => {
  const items = [...document.querySelectorAll('[data-fade]')];
  if (!items.length || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const clamp = (v) => Math.min(1, Math.max(0, v));
  let queued = false;
  const draw = () => {
    queued = false;
    const header = document.querySelector('.topbar');
    const top = header ? header.offsetHeight : 0, bottom = innerHeight;
    const atEnd = scrollY + innerHeight >= document.documentElement.scrollHeight - 4;
    items.forEach((el) => {
      const r = el.getBoundingClientRect();
      const span = Math.max(1, Math.min(r.height, 220));
      const enter = atEnd ? 1 : clamp((bottom - r.top) / span);          // coming up from below
      const leave = r.top < top ? clamp((r.bottom - top) / span) : 1;    // sliding under the header
      el.style.opacity = (enter * leave).toFixed(3);
      el.style.translate = '0 ' + ((1 - enter) * 36 - (1 - leave) * 24).toFixed(1) + 'px';
    });
  };
  const ask = () => { if (!queued) { queued = true; requestAnimationFrame(draw); } };
  addEventListener('scroll', ask, { passive: true });
  addEventListener('resize', ask);
  addEventListener('load', ask);
  draw();
})();

/* Our Journey: when the section reaches the top of the screen the page holds there, and every swipe or scroll gesture
   moves exactly one year, however hard it is. Past the last year (or before the first) the page carries on.
   With reduced motion or on a very short screen nothing is held: the years are swiped sideways instead. */
(() => {
  const root = document.querySelector('[data-journey]');
  if (!root) return;
  const html = document.documentElement;
  const pin = root.querySelector('.jn-pin');
  const view = root.querySelector('[data-journey-view]');
  const track = root.querySelector('[data-journey-track]');
  const bar = root.querySelector('[data-journey-bar]');
  const stops = [...track.children];
  const still = matchMedia('(prefers-reduced-motion: reduce)');
  const last = stops.length - 1;
  let top = 0, index = 0, locked = false, stepped = false, prevY = scrollY;
  let ready = true, steppedAt = 0, quiet = 0, wheel = 0, from = null;

  const start = () => Math.round(root.getBoundingClientRect().top + scrollY - top);
  const jump = (y) => scrollTo({ top: y, behavior: 'instant' });

  const show = (i) => {
    index = Math.min(last, Math.max(0, i));
    stops.forEach((s, n) => {
      s.classList.toggle('is-past', n < index);
      s.classList.toggle('is-now', n === index);
    });
    bar.style.transform = 'scaleX(' + (last ? index / last : 1) + ')';
    if (!stepped) return;
    const card = stops[index];
    const max = Math.max(0, track.scrollWidth - view.clientWidth);
    const x = Math.min(max, Math.max(0, card.offsetLeft - track.offsetLeft + card.offsetWidth / 2 - view.clientWidth / 2));
    track.style.transform = 'translate3d(' + -x + 'px, 0, 0)';
  };

  const hold = (i) => {
    locked = true;
    from = null;                 // a finger already moving does not count as the next step
    ready = false; wheel = 0; steppedAt = Date.now();
    clearTimeout(quiet); quiet = setTimeout(() => { ready = true; }, 260);
    html.classList.add('jn-locked');
    jump(start());
    show(i);
  };
  const release = (direction) => {
    locked = false;
    html.classList.remove('jn-locked');
    const y = direction > 0 ? start() + root.offsetHeight : Math.max(0, start() - innerHeight * 0.9);
    prevY = start();
    scrollTo({ top: y, behavior: 'smooth' });
  };
  const step = (direction) => {
    steppedAt = Date.now();
    const next = index + direction;
    if (next < 0 || next > last) release(direction); else show(next);
  };

  /* catch the section as it passes the top, from above or from below, however fast the page is moving */
  addEventListener('scroll', () => {
    const y = scrollY;
    if (locked) { if (Math.abs(y - start()) > 1) jump(start()); return; }
    if (stepped) {
      const s = start();
      if (prevY < s - 1 && y >= s - 1) { prevY = s; hold(0); return; }
      if (prevY > s + 1 && y <= s + 1) { prevY = s; hold(last); return; }
    }
    prevY = y;
  }, { passive: true });

  const elsewhere = (e) => e.target.closest && e.target.closest('.hc, .side, .drawer, dialog, [role="dialog"]');

  addEventListener('wheel', (e) => {
    if (!locked || elsewhere(e)) return;
    e.preventDefault();
    clearTimeout(quiet);
    quiet = setTimeout(() => { ready = true; wheel = 0; }, 180);       // one trackpad flick = one step
    if (!ready && Date.now() - steppedAt > 1100) ready = true;          // a wheel that keeps turning still moves on
    if (!ready) return;
    wheel += Math.abs(e.deltaY) > Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
    if (Math.abs(wheel) < 12) return;
    const direction = Math.sign(wheel);
    ready = false; wheel = 0;
    step(direction);
  }, { passive: false });

  addEventListener('touchstart', (e) => {
    from = locked && !elsewhere(e) ? { x: e.touches[0].clientX, y: e.touches[0].clientY } : null;
  }, { passive: true });
  addEventListener('touchmove', (e) => { if (locked && !elsewhere(e) && e.cancelable) e.preventDefault(); }, { passive: false });
  addEventListener('touchend', (e) => {
    if (!locked || !from) return;
    const dx = from.x - e.changedTouches[0].clientX, dy = from.y - e.changedTouches[0].clientY;
    const d = Math.abs(dy) > Math.abs(dx) ? dy : dx;
    from = null;
    if (Math.abs(d) > 30 && Date.now() - steppedAt > 320) step(Math.sign(d));
  }, { passive: true });

  addEventListener('keydown', (e) => {
    if (!locked || elsewhere(e) || /INPUT|TEXTAREA|SELECT/.test(e.target.tagName)) return;
    if (e.key === 'Escape') { release(1); return; }
    const direction = ['ArrowDown', 'ArrowRight', 'PageDown', ' '].includes(e.key) ? 1 : ['ArrowUp', 'ArrowLeft', 'PageUp'].includes(e.key) ? -1 : 0;
    if (!direction || (e.key === ' ' && e.target.tagName === 'BUTTON')) return;
    e.preventDefault();
    if (!e.repeat) step(direction);
  });

  /* swiping sideways when the page is not held */
  view.addEventListener('scroll', () => {
    if (stepped) { view.scrollLeft = 0; return; }
    const max = view.scrollWidth - view.clientWidth;
    show(max > 0 ? Math.round(view.scrollLeft / max * last) : 0);
  }, { passive: true });

  /* tap or click a photo to see it large */
  const pop = root.querySelector('[data-journey-pop]');
  if (pop && pop.showModal) {
    root.querySelectorAll('[data-journey-zoom]').forEach((b) => b.addEventListener('click', () => {
      pop.querySelector('img').src = b.querySelector('img').src;
      pop.querySelector('p').textContent = b.dataset.caption;
      pop.showModal();
    }));
    pop.addEventListener('click', (e) => { if (e.target === pop || e.target.closest('button')) pop.close(); });
  }

  const measure = () => {
    const header = document.querySelector('.topbar');
    top = header ? header.offsetHeight : 0;
    root.style.setProperty('--jn-top', top + 'px');
    root.style.setProperty('--jn-h', (innerHeight - top) + 'px');
    stepped = !still.matches && innerHeight >= 520;
    root.classList.toggle('is-stepped', stepped);
    if (stepped && pin.scrollHeight > pin.clientHeight + 4) { stepped = false; root.classList.remove('is-stepped'); }
    if (!stepped) { track.style.transform = ''; if (locked) { locked = false; html.classList.remove('jn-locked'); } }
    else view.scrollLeft = 0;
    show(index);
    if (locked) jump(start()); else prevY = scrollY;
  };
  let width = innerWidth, height = innerHeight;
  addEventListener('resize', () => {
    // phones resize while scrolling (address bar): only a real change needs a new measure
    if (innerWidth === width && Math.abs(innerHeight - height) < 140) return;
    width = innerWidth; height = innerHeight; measure();
  });
  addEventListener('load', measure);
  still.addEventListener && still.addEventListener('change', measure);
  let seen = view.clientWidth;
  new ResizeObserver(() => { if (view.clientWidth !== seen) { seen = view.clientWidth; measure(); } }).observe(view);
  measure();
})();
