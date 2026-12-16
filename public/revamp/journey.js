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

/* What we are: the logo turns in 3D as the page scrolls past it. */
(() => {
  const stage = document.querySelector('[data-turn]');
  if (!stage || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  let queued = false;
  const draw = () => {
    queued = false;
    const r = stage.parentElement.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, (innerHeight - r.top) / (innerHeight + r.height)));
    stage.style.setProperty('--ry', ((p - 0.5) * 86).toFixed(2) + 'deg');
    stage.style.setProperty('--rx', ((0.5 - p) * 30).toFixed(2) + 'deg');
  };
  const ask = () => { if (!queued) { queued = true; requestAnimationFrame(draw); } };
  addEventListener('scroll', ask, { passive: true });
  addEventListener('resize', ask);
  draw();
})();

/* Future initiatives: the gallery moves with a swipe, a trackpad, a mouse drag, the arrow buttons or the arrow keys. */
(() => {
  const root = document.querySelector('[data-carousel]');
  if (!root) return;
  const track = root.querySelector('[data-carousel-track]');
  const prev = root.querySelector('[data-carousel-prev]');
  const next = root.querySelector('[data-carousel-next]');
  const bar = root.querySelector('[data-carousel-bar]');
  const count = root.querySelector('[data-carousel-count]');
  const step = () => {
    const items = track.children;
    return items.length > 1 ? items[1].offsetLeft - items[0].offsetLeft : track.clientWidth;
  };
  const update = () => {
    const max = track.scrollWidth - track.clientWidth;
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft >= max - 2;
    if (bar) {
      bar.style.width = Math.min(100, track.clientWidth / track.scrollWidth * 100) + '%';
      bar.style.transform = 'translateX(' + (track.scrollLeft / track.clientWidth * 100) + '%)';
    }
    if (count) {
      const n = [...track.children].filter((c) => !c.classList.contains('pf-end')).length;
      const at = track.scrollLeft >= max - 2 && max > 0 ? n : Math.min(n, Math.round(track.scrollLeft / step()) + 1);
      count.textContent = String(at).padStart(2, '0') + ' / ' + String(n).padStart(2, '0');
    }
  };
  const go = (direction) => track.scrollBy({ left: direction * step(), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
  prev.addEventListener('click', () => go(-1));
  next.addEventListener('click', () => go(1));
  track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
  track.addEventListener('keydown', (e) => {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    e.preventDefault();
    go(e.key === 'ArrowRight' ? 1 : -1);
  });
  /* drag with a mouse (touch screens already swipe by themselves) */
  let from = null;
  track.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0 || e.target.closest('button, a')) return;
    from = { x: e.clientX, left: track.scrollLeft };
    track.classList.add('is-drag');
    track.setPointerCapture(e.pointerId);
  });
  track.addEventListener('pointermove', (e) => { if (from) track.scrollLeft = from.left - (e.clientX - from.x); });
  const drop = () => { from = null; track.classList.remove('is-drag'); };
  track.addEventListener('pointerup', drop);
  track.addEventListener('pointercancel', drop);
  addEventListener('resize', update);
  addEventListener('load', update);
  update();
  const pop = root.querySelector('[data-zoom-pop]');
  if (pop && pop.showModal) {
    root.querySelectorAll('[data-zoom]').forEach((b) => b.addEventListener('click', () => {
      pop.querySelector('img').src = b.dataset.src;
      pop.querySelector('p').textContent = b.dataset.caption;
      pop.showModal();
    }));
    pop.addEventListener('click', (e) => { if (e.target === pop || e.target.closest('button')) pop.close(); });
  }
})();

/* Our Journey: the section stays on screen while the page scrolls and the timeline moves sideways with it.
   Nothing blocks the scroll; each year takes a fixed stretch of scrolling and the cards follow close behind.
   With reduced motion or on a very short screen the years are swiped sideways instead. */
(() => {
  const root = document.querySelector('[data-journey]');
  if (!root) return;
  const pin = root.querySelector('.jn-pin');
  const view = root.querySelector('[data-journey-view]');
  const track = root.querySelector('[data-journey-track]');
  const bar = root.querySelector('[data-journey-bar]');
  const stops = [...track.children];
  const still = matchMedia('(prefers-reduced-motion: reduce)');
  const last = stops.length - 1;
  const STEP = 500;         // pixels of scrolling from one stop to the next: higher is heavier
  const SOFT = 0.12;        // share of the gap closed each frame, about 0.3 s to catch up at 60 Hz: lower is heavier
  let top = 0, distance = 1, offsets = [], x = 0, progress = 0, current = -1, running = false, pinned = false;

  const target = () => {
    if (!pinned) {
      const max = view.scrollWidth - view.clientWidth;
      return max > 0 ? view.scrollLeft / max : 0;
    }
    return Math.min(1, Math.max(0, (top - root.getBoundingClientRect().top) / distance));
  };
  const mark = (index) => {
    if (index === current) return;
    current = index;
    stops.forEach((s, i) => {
      s.classList.toggle('is-past', i < index);
      s.classList.toggle('is-now', i === index);
    });
  };
  /* one continuous line: it leaves 01 and reaches each dot in turn */
  const clamp = (v) => Math.min(1, Math.max(0, v));
  const draw = (p) => {
    const at = p * last;
    stops.forEach((s, i) => {
      // the first and last stops only own half a segment
      const fill = i === 0 ? at * 2 : i === last ? (at - last + 0.5) * 2 : at - i + 0.5;
      s.style.setProperty('--fill', clamp(fill).toFixed(4));
      s.classList.toggle('is-reached', at >= i - 0.02);
    });
  };
  /* where the track sits for a given progress: gliding from one centred card to the next */
  const place = (p) => {
    const at = p * last, i = Math.min(last - 1, Math.floor(at));
    return last > 0 ? offsets[i] + (offsets[i + 1] - offsets[i]) * (at - i) : 0;
  };

  const frame = () => {
    const goal = target();
    progress = pinned ? progress + (goal - progress) * SOFT : goal;
    if (Math.abs(goal - progress) < 0.0004) progress = goal;
    mark(Math.round(progress * last));
    bar.style.transform = 'scaleX(' + progress + ')';
    draw(progress);
    if (pinned) {
      x = place(progress);
      track.style.transform = 'translate3d(' + -x + 'px, 0, 0)';
    }
    if (progress !== goal) requestAnimationFrame(frame); else running = false;
  };
  const ask = () => { if (!running) { running = true; requestAnimationFrame(frame); } };

  const measure = () => {
    root.classList.remove('is-pinned');
    root.style.height = '';
    track.style.transform = '';
    const header = document.querySelector('.topbar');
    top = header ? header.offsetHeight : 0;
    root.style.setProperty('--jn-top', top + 'px');
    root.style.setProperty('--jn-h', (innerHeight - top) + 'px');
    pinned = !still.matches && innerHeight >= 520 && last > 0;
    if (pinned) {
      root.classList.add('is-pinned');
      // pin only if one screen can hold the whole card, otherwise the text would be cut off
      if (pin.scrollHeight > pin.clientHeight + 4) { pinned = false; root.classList.remove('is-pinned'); }
    }
    if (pinned) {
      view.scrollLeft = 0;
      const max = Math.max(0, track.scrollWidth - view.clientWidth);
      offsets = stops.map((c) => Math.min(max, Math.max(0, c.offsetLeft - track.offsetLeft + c.offsetWidth / 2 - view.clientWidth / 2)));
      distance = last * STEP;
      root.style.height = (pin.offsetHeight + distance) + 'px';
      progress = target();
    }
    current = -1;
    running = false;
    ask();
  };

  addEventListener('scroll', ask, { passive: true });
  view.addEventListener('scroll', ask, { passive: true });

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
