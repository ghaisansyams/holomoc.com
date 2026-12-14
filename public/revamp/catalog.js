/* Holomoc catalog — behaviour. Vanilla JS, no build step. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const root = document.documentElement;
  const store = {
    get: (k, d) => { try { const v = localStorage.getItem(k); return v === null ? d : JSON.parse(v); } catch { return d; } },
    set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} },
  };
  const T = (s) => (window.__T && window.__T[s]) || s;
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const icon = (d) => `<svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">${d}</svg>`;
  const I = { x: icon('<path d="M6 6l12 12M18 6L6 18"/>'), arrow: icon('<path d="M5 12h14M13 6l6 6-6 6"/>') };

  /* ---------- toast ---------- */
  const toastEl = $('#toast');
  let toastT;
  const toast = (msg) => {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('on');
    clearTimeout(toastT);
    toastT = setTimeout(() => toastEl.classList.remove('on'), 2400);
  };

  /* ---------- theme ---------- */
  const setTheme = (t) => { root.dataset.theme = t; store.set('holomoc.theme', t); $$('[data-theme-toggle]').forEach((b) => b.setAttribute('aria-pressed', t === 'light')); };
  $$('[data-theme-toggle]').forEach((b) => {
    b.setAttribute('aria-pressed', root.dataset.theme === 'light');
    b.addEventListener('click', () => setTheme(root.dataset.theme === 'light' ? 'dark' : 'light'));
  });

  /* ---------- sidebar: drawer, rail, accordions ---------- */
  const body = document.body;
  const scrim = $('#scrim');
  const closeAll = () => {
    body.classList.remove('nav-open');
    $('#drawer')?.classList.remove('on');
    scrim?.classList.remove('on');
    $('#menuBtn')?.setAttribute('aria-expanded', 'false');
  };
  $('#menuBtn')?.addEventListener('click', () => {
    body.classList.add('nav-open'); scrim.classList.add('on'); $('#menuBtn').setAttribute('aria-expanded', 'true');
  });
  scrim?.addEventListener('click', closeAll);
  $$('[data-close-nav]').forEach((b) => b.addEventListener('click', closeAll));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });

  const page = root.dataset.page;
  const pref = store.get('holomoc.rail', null);
  const wantRail = pref === null ? page === 'product' : pref;
  const applyRail = (on) => { root.classList.toggle('is-rail', on); $('#collapseBtn')?.setAttribute('aria-expanded', String(!on)); };
  applyRail(wantRail);
  $('#collapseBtn')?.addEventListener('click', () => { const on = !root.classList.contains('is-rail'); applyRail(on); store.set('holomoc.rail', on); });

  $$('[data-acc]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const li = btn.closest('li');
      const open = !li.classList.contains('is-open');
      li.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open);
    });
  });

  /* ---------- reveal ---------- */
  const rvs = $$('.rv');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    rvs.forEach((el) => io.observe(el));
  } else rvs.forEach((el) => el.classList.add('in'));

  /* ---------- counters ---------- */
  $$('[data-count]').forEach((el) => {
    const to = parseFloat(el.dataset.count);
    const suffix = el.dataset.suffix || '';
    const run = () => {
      const t0 = performance.now();
      const tick = (t) => {
        const p = Math.min(1, (t - t0) / 1200);
        el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + suffix;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const o = new IntersectionObserver((es) => { if (es[0].isIntersecting) { run(); o.disconnect(); } });
      o.observe(el);
    } else el.textContent = to + suffix;
  });

  /* ---------- marquee: duplicate content for a seamless loop ---------- */
  $$('.marq-track').forEach((t) => { t.innerHTML += t.innerHTML; });

  /* ---------- shortlist (quote basket) ---------- */
  const KEY = 'holomoc.shortlist';
  const getList = () => store.get(KEY, []);
  const saveList = (l) => { store.set(KEY, l); render(); };
  const drawer = $('#drawer');
  function render() {
    const l = getList();
    $$('[data-shortlist-count]').forEach((b) => { b.textContent = l.length; b.hidden = !l.length; });
    $$('[data-add]').forEach((b) => {
      const on = l.some((x) => x.slug === b.dataset.add);
      b.setAttribute('aria-pressed', on);
      const lab = b.querySelector('.lbl2');
      if (lab) lab.textContent = on ? T('In shortlist') : T('Add to shortlist');
      b.classList.toggle('is-on', on && b.classList.contains('btn'));
      b.title = on ? T('Remove from shortlist') : T('Add to shortlist');
    });
    const list = $('#drawerList');
    if (list) {
      list.innerHTML = l.length
        ? l.map((x) => `<div class="qitem"><img src="${esc(x.art)}" alt=""><div><b>${esc(x.name)}</b><small>${esc(x.note || T('Standard configuration'))}</small></div><button data-rm="${esc(x.slug)}" aria-label="${esc(T('Remove'))} ${esc(x.name)}">${I.x}</button></div>`).join('')
        : '<p class="muted" style="padding:24px 4px">' + esc(T('Your shortlist is empty. Tap the + on any solution to collect it here, then request one quote for everything.')) + '</p>';
      $('#drawerGo')?.toggleAttribute('hidden', !l.length);
    }
    renderQuote();
  }
  document.addEventListener('click', (e) => {
    const add = e.target.closest('[data-add]');
    if (add) {
      e.preventDefault(); e.stopPropagation();
      const l = getList();
      const i = l.findIndex((x) => x.slug === add.dataset.add);
      if (i >= 0) { l.splice(i, 1); toast(T('Removed from shortlist')); }
      else { l.push({ slug: add.dataset.add, name: add.dataset.name, art: add.dataset.art, url: add.dataset.url, note: cfgNote(add) }); toast(T('Added to shortlist')); }
      saveList(l);
      return;
    }
    const rm = e.target.closest('[data-rm]');
    if (rm) { saveList(getList().filter((x) => x.slug !== rm.dataset.rm)); return; }
    if (e.target.closest('[data-open-drawer]')) { drawer.classList.add('on'); scrim.classList.add('on'); drawer.querySelector('button')?.focus(); }
    if (e.target.closest('[data-close-drawer]')) closeAll();
  });
  // product page: configurator note travels with the shortlist entry
  const cfgNote = (btn) => {
    const sel = $$('[data-cfg][aria-pressed="true"]').map((c) => c.dataset.cfg);
    return btn.hasAttribute('data-with-cfg') && sel.length ? sel.join(', ') : '';
  };
  $$('[data-cfg]').forEach((c) => c.addEventListener('click', () => {
    c.setAttribute('aria-pressed', c.getAttribute('aria-pressed') !== 'true');
    const n = $$('[data-cfg][aria-pressed="true"]').length;
    const out = $('#cfgCount'); if (out) out.textContent = n;
    // keep an already-shortlisted entry in sync
    const slug = $('[data-with-cfg]')?.dataset.add;
    const l = getList(); const it = l.find((x) => x.slug === slug);
    if (it) { it.note = cfgNote($('[data-with-cfg]')); store.set(KEY, l); render(); }
  }));

  /* ---------- quote form (contact page) ---------- */
  const quoteBox = $('#quoteItems');
  function renderQuote() {
    if (!quoteBox) return;
    const l = getList();
    quoteBox.innerHTML = l.length
      ? l.map((x) => `<div class="qitem"><img src="${esc(x.art)}" alt=""><div><b>${esc(x.name)}</b><small>${esc(x.note || T('Standard configuration'))}</small></div><button type="button" data-rm="${esc(x.slug)}" aria-label="${esc(T('Remove'))} ${esc(x.name)}">${I.x}</button></div>`).join('')
      : '<p class="muted" style="font-size:14px">' + esc(T('No solutions selected yet.')) + ' ' + esc(T('Tap + on a product to add it, or just describe your idea below.')) + '</p>';
  }
  const form = $('#inquiryForm');
  if (form) {
    const pre = form.dataset.product;
    if (pre) {
      const l = getList();
      if (!l.some((x) => x.slug === pre)) { l.push({ slug: pre, name: form.dataset.productName, art: form.dataset.productArt, url: '', note: '' }); store.set(KEY, l); }
    }
    /* services dropdown: each choice becomes a coloured chip inside the field, added to the right in the order picked */
    const ms = form.querySelector('[data-ms]');
    if (ms) {
      const empty = ms.querySelector('[data-ms-empty]');
      const chips = ms.querySelector('[data-ms-chips]');
      const boxes = $$('input[type=checkbox]', ms);
      let order = [];
      const paint = () => {
        order = order.filter((i) => boxes[i].checked);
        boxes.forEach((b, i) => { if (b.checked && !order.includes(i)) order.push(i); });
        empty.hidden = order.length > 0;
        chips.innerHTML = order.map((i) => `<span class="svc-chip c${i % 10}" data-ms-off="${i}" title="${esc(chips.dataset.remove)}">${esc(boxes[i].nextElementSibling.textContent)}${I.x}</span>`).join('');
      };
      ms.addEventListener('change', paint);
      chips.addEventListener('click', (e) => {
        const chip = e.target.closest('[data-ms-off]');
        if (!chip) return;
        e.preventDefault();                       // removing a chip must not open or close the list
        e.stopPropagation();
        boxes[+chip.dataset.msOff].checked = false;
        paint();
      });
      document.addEventListener('click', (e) => { if (ms.open && !ms.contains(e.target)) ms.open = false; });
      ms.addEventListener('keydown', (e) => { if (e.key === 'Escape' && ms.open) { ms.open = false; ms.querySelector('summary').focus(); } });
      paint();
    }
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('[type=submit]');
      $$('.err', form).forEach((x) => (x.textContent = ''));
      const fd = new FormData(form);
      const items = getList();
      let msg = (fd.get('message') || '').toString().trim();
      const services = fd.getAll('services[]');
      if (msg && services.length) msg += '\n\nAsking about:\n' + services.map((x) => '- ' + x).join('\n');
      if (items.length) {
        msg += '\n\nSolutions of interest:\n' + items.map((x, i) => `${i + 1}. ${x.name}${x.note ? ' (' + x.note + ')' : ''}`).join('\n');
      }
      const payload = new FormData();
      payload.set('name', fd.get('name')); payload.set('email', fd.get('email')); payload.set('phone_number', fd.get('phone_number')); payload.set('message', msg);
      if (items.length === 1 && items[0].slug) payload.set('product', items[0].slug);
      btn.disabled = true; btn.textContent = T('Sending…');
      try {
        const r = await fetch(form.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content, Accept: 'application/json' }, body: payload });
        const j = await r.json();
        if (r.status === 422) { Object.entries(j.errors || {}).forEach(([k, v]) => { const el = form.querySelector(`[data-err="${k}"]`); if (el) el.textContent = v[0]; }); throw new Error('validation'); }
        if (!j.success) throw new Error('fail');
        form.hidden = true; $('#okBox').classList.add('show'); $('#okWa').href = j.url;
        store.set(KEY, []); render();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } catch (err) {
        btn.disabled = false; btn.textContent = T('Send request');
        if (err.message !== 'validation') toast(T('Could not send. Please try again.'));
      }
    });
  }

  /* ---------- search (⌘S on Mac, Ctrl S on Windows and Linux) ---------- */
  const dlg = $('#search');
  if (dlg) {
    const data = window.__SEARCH || [];
    const input = $('#sq'); const list = $('#slist');
    let sel = 0; let shown = [];
    const draw = () => {
      const q = input.value.trim().toLowerCase();
      shown = (q ? data.filter((d) => (d.t + ' ' + d.s + ' ' + d.g).toLowerCase().includes(q)) : data).slice(0, 12);
      sel = 0;
      list.innerHTML = shown.length
        ? shown.map((d, i) => `<a class="s-item" role="option" id="so${i}" aria-selected="${i === 0}" href="${esc(d.u)}"><img src="${esc(d.a)}" alt=""><div><b>${esc(d.t)}</b><small>${esc(d.g)}</small></div></a>`).join('')
        : `<div class="s-empty">${esc(T('Nothing found for'))} “${esc(input.value)}”. ${esc(T('Try “kiosk”, “projection” or “AI”.'))}</div>`;
    };
    const mark = () => $$('.s-item', list).forEach((el, i) => { el.setAttribute('aria-selected', i === sel); if (i === sel) el.scrollIntoView({ block: 'nearest' }); });
    const open = () => { closeAll(); dlg.showModal(); input.value = ''; draw(); input.focus(); };
    // The label follows the visitor's keyboard: Command on a Mac, Ctrl everywhere else.
    const isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent || '');
    const keyLabel = isMac ? '⌘S' : 'Ctrl S';
    $$('[data-search-kbd]').forEach((k) => { k.textContent = keyLabel; });
    $$('[data-search-hint]').forEach((h) => { h.textContent = h.textContent.replace('⌘S', keyLabel); });
    $$('[data-open-search]').forEach((b) => b.addEventListener('click', open));
    document.addEventListener('keydown', (e) => {
      if ((isMac ? e.metaKey : e.ctrlKey) && !e.altKey && !e.shiftKey && e.key.toLowerCase() === 's') { e.preventDefault(); dlg.open ? dlg.close() : open(); }
      else if (e.key === '/' && !/INPUT|TEXTAREA/.test(document.activeElement.tagName) && !dlg.open) { e.preventDefault(); open(); }
    });
    input.addEventListener('input', draw);
    input.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(shown.length - 1, sel + 1); mark(); }
      if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(0, sel - 1); mark(); }
      if (e.key === 'Enter' && shown[sel]) { location.href = shown[sel].u; }
    });
    dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
  }

  /* ---------- solution finder (home) ---------- */
  const finder = $('#finder');
  if (finder) {
    const all = window.__FINDER || [];
    const st = { goal: 'attract', venue: 'event' };
    const out = $('#finderOut');
    const run = () => {
      let hits = all.filter((p) => p.goal.includes(st.goal) && p.venue.includes(st.venue));
      if (hits.length < 3) hits = hits.concat(all.filter((p) => !hits.includes(p) && (p.goal.includes(st.goal) || p.venue.includes(st.venue)))).slice(0, 3);
      hits = hits.slice(0, 6);
      out.innerHTML = hits.length
        ? hits.map((p) => `<a class="card lift holo-b fcard" href="${esc(p.url)}"><img src="${esc(p.art)}" alt="" loading="lazy"><div><b>${esc(p.name)}</b><span>${esc(p.group)}</span></div></a>`).join('')
        : '<p class="finder-empty">' + esc(T('No exact match.')) + ' <a href="/inquiry" style="color:var(--accent-text);text-decoration:underline">' + esc(T('Tell us about your project')) + '</a> ' + esc(T('and we will shape one.')) + '</p>';
    };
    $$('[data-fq]', finder).forEach((b) => b.addEventListener('click', () => {
      st[b.dataset.fq] = b.dataset.v;
      $$(`[data-fq="${b.dataset.fq}"]`, finder).forEach((x) => x.setAttribute('aria-pressed', x === b));
      run();
    }));
    run();
  }

  /* ---------- category filter ---------- */
  const filterBar = $('[data-filter-bar]');
  if (filterBar) {
    const cards = $$('[data-goal]');
    const state = { goal: 'all' };
    const apply = () => {
      let n = 0;
      cards.forEach((c) => { const ok = state.goal === 'all' || c.dataset.goal.split(' ').includes(state.goal); c.hidden = !ok; if (ok) n++; });
      $('#emptyFilter').hidden = n > 0;
    };
    $$('[data-f]', filterBar).forEach((b) => b.addEventListener('click', () => {
      state.goal = b.dataset.f;
      $$('[data-f]', filterBar).forEach((x) => x.setAttribute('aria-pressed', x === b));
      apply();
    }));
  }

  /* ---------- product microsite ---------- */
  const tabs = $$('[role=tab]');
  tabs.forEach((t) => t.addEventListener('click', () => {
    tabs.forEach((x) => { x.setAttribute('aria-selected', x === t); $('#' + x.getAttribute('aria-controls')).hidden = x !== t; });
  }));
  $$('[data-eng]').forEach((b) => b.addEventListener('click', () => {
    $$('[data-eng]').forEach((x) => x.setAttribute('aria-pressed', x === b));
    const mode = b.dataset.eng;
    const mult = { purchase: 1, rental: 0.3, managed: 0.08 }[mode];
    const unit = { purchase: null, rental: 'per event, up to 3 days', managed: 'per month, 12-month term' }[mode];
    $$('[data-base]').forEach((p) => {
      const base = parseFloat(p.dataset.base);
      const v = Math.max(1, Math.round(base * mult));
      p.textContent = 'Rp ' + v.toLocaleString('id-ID') + ' jt';
      const u = p.parentElement.querySelector('.unit'); if (u) u.textContent = unit || u.dataset.def;
    });
  }));
  const links = $$('.toc a, .msbar a');
  if (links.length) {
    const ids = [...new Set(links.map((a) => a.getAttribute('href').slice(1)))];
    const secs = ids.map((id) => document.getElementById(id)).filter(Boolean);
    const bar = $('.toc-bar'); const toc = $('.toc');
    const setActive = (id) => {
      links.forEach((a) => a.classList.toggle('is-active', a.getAttribute('href') === '#' + id));
      const a = $('.toc a.is-active');
      if (a && bar) { bar.style.top = a.offsetTop + 4 + 'px'; bar.style.height = a.offsetHeight - 8 + 'px'; }
      const m = $('.msbar a.is-active'); const mb = $('.msbar');
      if (m && mb) mb.scrollTo({ left: m.offsetLeft - mb.clientWidth / 2 + m.clientWidth / 2, behavior: 'smooth' });
    };
    const spy = () => {
      let cur = secs[0];
      for (const s of secs) if (s.getBoundingClientRect().top <= 140) cur = s;
      if (cur) setActive(cur.id);
    };
    addEventListener('scroll', spy, { passive: true }); spy();
  }

  /* ---------- what we do: one open item at a time, keyboard friendly ---------- */
  $$('[data-svx]').forEach((box) => {
    const rows = $$('.svx-row', box);
    const open = (i, focus) => {
      rows.forEach((r, k) => {
        const on = k === i;
        r.setAttribute('aria-expanded', on ? 'true' : 'false');
        const panel = document.getElementById(r.getAttribute('aria-controls'));
        if (panel) panel.hidden = !on;
      });
      if (focus) rows[i].focus();
    };
    const wide = matchMedia('(min-width: 901px) and (hover: hover)');
    rows.forEach((r, i) => {
      r.addEventListener('click', () => open(i));
      r.addEventListener('mouseenter', () => { if (wide.matches) open(i); });
      r.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') { e.preventDefault(); open((i + 1) % rows.length, true); }
        if (e.key === 'ArrowUp') { e.preventDefault(); open((i - 1 + rows.length) % rows.length, true); }
      });
    });
  });

  /* ---------- all products: section tabs and live search ---------- */
  (() => {
    const root = $('[data-allp]');
    if (!root) return;
    const items = $$('.allp-item', root);
    const tabs = $$('[data-sectab]', root);
    const q = $('[data-allp-q]', root);
    const out = $('[data-allp-count]', root);
    const none = $('[data-allp-empty]', root);
    let sec = 'all';
    const apply = () => {
      const term = q.value.trim().toLowerCase();
      let n = 0;
      items.forEach((el) => {
        const ok = (sec === 'all' || el.dataset.sec === sec) && (!term || el.dataset.q.includes(term));
        el.hidden = !ok;
        if (ok) n++;
      });
      out.textContent = n;
      none.hidden = n > 0;
    };
    const pick = (slug) => {
      sec = tabs.some((t) => t.dataset.sectab === slug) ? slug : 'all';
      tabs.forEach((t) => t.setAttribute('aria-pressed', t.dataset.sectab === sec ? 'true' : 'false'));
      apply();
    };
    tabs.forEach((t) => t.addEventListener('click', () => {
      pick(t.dataset.sectab);
      history.replaceState(null, '', sec === 'all' ? location.pathname : '#' + sec);
    }));
    q.addEventListener('input', apply);
    pick(location.hash.slice(1));
  })();

  /* ---------- language: one English source, the other nine languages translated automatically in the browser ---------- */
  (() => {
    const box = $('[data-langsel]');
    if (!box) return;
    const btn = $('[data-langsel-btn]', box);
    const menu = $('.langsel-m', box);
    const opts = $$('[data-lang]', box);
    const host = location.hostname;
    const named = host.indexOf('.') > 0 && !/^[\d.]+$/.test(host);
    const current = () => { const m = document.cookie.match(/(?:^|; )googtrans=([^;]*)/); return m ? (decodeURIComponent(m[1]).split('/')[2] || 'en') : 'en'; };
    const write = (v, days) => {
      const exp = days ? '; max-age=' + days * 86400 : '; max-age=0';
      document.cookie = 'googtrans=' + v + '; path=/' + exp;
      if (named) document.cookie = 'googtrans=' + v + '; path=/; domain=.' + host.replace(/^www\./, '') + exp;
    };
    const show = (code) => {
      const cur = opts.find((o) => o.dataset.lang === code) || opts[0];
      opts.forEach((o) => o.setAttribute('aria-selected', o === cur ? 'true' : 'false'));
      $('[data-langsel-flag]', box).src = cur.dataset.flag;
      $('[data-langsel-code]', box).textContent = cur.dataset.short;
    };
    const engine = () => window.holoLang;
    const toggle = (open) => {
      menu.hidden = !open;
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) (menu.querySelector('[aria-selected="true"]') || opts[0]).focus();
    };
    show(current());
    /* warm the translator while the menu is open, so picking a language answers at once */
    const warm = () => engine() && engine().load();
    (window.requestIdleCallback || ((f) => setTimeout(f, 1500)))(() => setTimeout(warm, 800));
    btn.addEventListener('pointerenter', warm);
    btn.addEventListener('focus', warm);
    btn.addEventListener('click', () => { warm(); toggle(menu.hidden); });
    opts.forEach((o) => o.addEventListener('click', () => {
      const c = o.dataset.lang;
      toggle(false);
      if (c === current()) return;
      if (c === 'en') { write('', 0); location.reload(); return; }
      write('/en/' + c, 365);
      show(c);
      if (engine()) engine().apply(c, (ok) => { if (!ok) location.reload(); });
      else location.reload();
    }));
    box.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !menu.hidden) { toggle(false); btn.focus(); }
      const i = opts.indexOf(document.activeElement);
      if (i < 0) return;
      if (e.key === 'ArrowDown') { e.preventDefault(); opts[(i + 1) % opts.length].focus(); }
      if (e.key === 'ArrowUp') { e.preventDefault(); opts[(i - 1 + opts.length) % opts.length].focus(); }
    });
    document.addEventListener('click', (e) => { if (!menu.hidden && !box.contains(e.target)) toggle(false); });
  })();

  render();
})();

/* account menu: close on outside click and Escape */
(function () {
  var acc = document.querySelector('[data-account]');
  if (!acc) return;
  document.addEventListener('click', function (e) { if (!acc.contains(e.target)) acc.open = false; });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && acc.open) { acc.open = false; acc.querySelector('summary').focus(); }
  });
})();
