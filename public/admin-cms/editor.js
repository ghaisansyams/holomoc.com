/* Holomoc CMS: schema-driven editor. One renderer powers the homepage, navigation, brand and microsite builders.
   Field spec: k key, t type, l label, h help, o options, f sub-fields, tk row-title key, d default row, show/hide [siblingKey, values]. */
(function () {
  'use strict';
  var el = function (tag, cls, html) { var e = document.createElement(tag); if (cls) e.className = cls; if (html != null) e.innerHTML = html; return e; };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var clone = function (o) { return JSON.parse(JSON.stringify(o)); };
  var uid = 0;

  function mediaUrl(v) { return !v ? '' : (/^(https?:)?\/\//.test(v) || v[0] === '/') ? v : '/storage/' + v; }

  function Editor(opts) {
    var self = this;
    this.o = opts; this.data = opts.data || {}; this.defs = opts.defs || {};
    this.ctx = opts.ctx || {};
    this.listeners = [];
    this.root = opts.root;
    this.root.innerHTML = '';
    this.renderFields(opts.schema, this.data, this.root);
  }
  Editor.prototype.changed = function () { this.o.onChange && this.o.onChange(this.data); };

  Editor.prototype.renderFields = function (specs, obj, box, depth) {
    var self = this, items = [];
    specs.forEach(function (f) {
      var w = el('div', 'cf ft-' + f.t);
      var fieldEl = self.field(f, obj, w, depth || 0);
      if (fieldEl === false) return;
      box.appendChild(w);
      items.push({ w: w, f: f });
    });
    function cond() {
      items.forEach(function (it) {
        var f = it.f, vis = true;
        if (f.show) vis = [].concat(f.show[1]).indexOf(String(obj[f.show[0]])) > -1;
        if (f.hide) vis = vis && [].concat(f.hide[1]).indexOf(String(obj[f.hide[0]])) < 0;
        it.w.hidden = !vis;
      });
    }
    cond();
    box.addEventListener('cms:input', function (e) { if (e.target === box || true) cond(); });
    return cond;
  };

  function label(f, w, forId) {
    if (f.l) { var l = el('label', 'form-label', esc(f.l)); if (forId) l.htmlFor = forId; w.appendChild(l); }
  }
  function help(f, w) { if (f.h) w.appendChild(el('div', 'form-text', esc(f.h))); }

  Editor.prototype.field = function (f, obj, w, depth) {
    var self = this, id = 'cf' + (++uid), k = f.k;
    function set(v) { obj[k] = v; w.dispatchEvent(new CustomEvent('cms:input', { bubbles: true })); self.changed(); }
    var cur = obj[k];
    switch (f.t) {
      case 'text': case 'url': case 'number': {
        label(f, w, id);
        var i = el('input', 'form-control'); i.id = id; i.type = f.t === 'number' ? 'number' : 'text'; i.value = cur == null ? '' : cur; i.maxLength = 500;
        if (f.t === 'url') i.placeholder = 'https://…  or  /page';
        i.addEventListener('input', function () { set(f.t === 'number' ? Number(i.value) : i.value); });
        w.appendChild(i); help(f, w); break;
      }
      case 'textarea': {
        label(f, w, id);
        var t = el('textarea', 'form-control'); t.id = id; t.rows = 3; t.value = cur || '';
        t.addEventListener('input', function () { set(t.value); });
        w.appendChild(t); help(f, w); break;
      }
      case 'lines': {
        label(f, w, id);
        var tl = el('textarea', 'form-control'); tl.id = id; tl.rows = 3; tl.value = (cur || []).join('\n');
        tl.addEventListener('input', function () { set(tl.value.split('\n').map(function (s) { return s.trim(); }).filter(Boolean)); });
        w.appendChild(tl); help(f, w); break;
      }
      case 'html': {
        label(f, w); w.appendChild(self.html(cur || '', set)); help(f, w); break;
      }
      case 'select': {
        label(f, w, id);
        var s = el('select', 'form-select'); s.id = id;
        Object.keys(f.o).forEach(function (v) { var op = el('option', '', esc(f.o[v])); op.value = v; if (String(cur) === v) op.selected = true; s.appendChild(op); });
        s.addEventListener('change', function () { set(s.value); });
        w.appendChild(s); help(f, w); break;
      }
      case 'icon': {
        label(f, w, id);
        var si = el('select', 'form-select'); si.id = id;
        (self.ctx.icons || []).forEach(function (v) { var op = el('option', '', esc(v)); op.value = v; if (cur === v) op.selected = true; si.appendChild(op); });
        si.addEventListener('change', function () { set(si.value); });
        w.appendChild(si); break;
      }
      case 'toggle': {
        w.className += ' form-check form-switch';
        var c = el('input', 'form-check-input'); c.type = 'checkbox'; c.id = id; c.checked = !!cur; c.setAttribute('role', 'switch');
        c.addEventListener('change', function () { set(c.checked); });
        var l = el('label', 'form-check-label', esc(f.l)); l.htmlFor = id;
        w.appendChild(c); w.appendChild(l); help(f, w); break;
      }
      case 'color': {
        label(f, w, id);
        var row = el('div', 'd-flex gap-2 align-items-center');
        var ci = el('input', 'form-control form-control-color'); ci.type = 'color'; ci.id = id; ci.value = /^#[0-9a-f]{6}$/i.test(cur || '') ? cur : '#2563eb';
        var tx = el('input', 'form-control'); tx.style.maxWidth = '130px'; tx.value = cur || ''; tx.placeholder = 'inherit';
        var clr = el('button', 'btn btn-sm btn-outline-secondary', 'Clear'); clr.type = 'button';
        ci.addEventListener('input', function () { tx.value = ci.value; set(ci.value); });
        tx.addEventListener('input', function () { if (/^#[0-9a-f]{6}$/i.test(tx.value)) { ci.value = tx.value; set(tx.value); } else if (!tx.value) set(''); });
        clr.addEventListener('click', function () { tx.value = ''; set(''); });
        row.appendChild(ci); row.appendChild(tx); row.appendChild(clr); w.appendChild(row); help(f, w); break;
      }
      case 'media': {
        label(f, w); w.appendChild(self.media(cur, set)); help(f, w); break;
      }
      case 'products': {
        label(f, w); w.appendChild(self.products(cur || [], set)); help(f, w); break;
      }
      case 'ref': {
        label(f, w, id);
        var sr = el('select', 'form-select'); sr.id = id;
        function fill() {
          var type = obj.type, opts = (self.ctx.refs || {})[type] || {};
          sr.innerHTML = ''; var blank = el('option', '', '— choose —'); blank.value = ''; sr.appendChild(blank);
          Object.keys(opts).forEach(function (v) { var op = el('option', '', esc(opts[v])); op.value = v; if (obj.ref === v) op.selected = true; sr.appendChild(op); });
        }
        fill(); sr.addEventListener('change', function () { set(sr.value); });
        w.appendChild(sr);
        // the options depend on the sibling "type" field: refill when a sibling changes
        setTimeout(function () { w.parentNode && w.parentNode.addEventListener('cms:input', function (e) { if (e.target !== sr && !sr.contains(e.target)) fill(); }); }, 0);
        break;
      }
      case 'group': {
        var fs = el('fieldset', 'cf-group'); if (f.l) fs.appendChild(el('legend', '', esc(f.l)));
        if (!obj[k] || typeof obj[k] !== 'object') obj[k] = {};
        self.renderFields(f.f, obj[k], fs, depth + 1);
        fs.addEventListener('cms:input', function () { self.changed(); });
        w.appendChild(fs); break;
      }
      case 'list': { self.list(f, obj, w, depth); break; }
      case 'blocks': { self.blocks(f, obj, w); break; }
      default: return false;
    }
  };

  Editor.prototype.html = function (val, set) {
    var box = el('div', 'cf-html');
    var bar = el('div', 'cf-bar');
    [['B', 'bold', 'Bold'], ['I', 'italic', 'Italic'], ['• List', 'insertUnorderedList', 'Bulleted list'], ['1. List', 'insertOrderedList', 'Numbered list'], ['H', 'h3', 'Heading'], ['Link', 'link', 'Link'], ['Clear', 'removeFormat', 'Clear formatting']].forEach(function (b) {
      var bt = el('button', 'btn btn-sm btn-outline-secondary', esc(b[0])); bt.type = 'button'; bt.title = b[2];
      bt.addEventListener('mousedown', function (e) { e.preventDefault(); });
      bt.addEventListener('click', function () {
        if (b[1] === 'link') { var u = prompt('Link address (https://…)'); if (u && /^(https?:\/\/|mailto:|\/|#)/i.test(u)) document.execCommand('createLink', false, u); }
        else if (b[1] === 'h3') document.execCommand('formatBlock', false, 'h3');
        else document.execCommand(b[1], false, null);
        set(ed.innerHTML);
      });
      bar.appendChild(bt);
    });
    var ed = el('div', 'form-control cf-ed'); ed.contentEditable = 'true'; ed.innerHTML = val;
    ed.addEventListener('input', function () { set(ed.innerHTML); });
    ed.addEventListener('paste', function (e) { e.preventDefault(); var t = (e.clipboardData || window.clipboardData).getData('text/plain'); document.execCommand('insertText', false, t); });
    box.appendChild(bar); box.appendChild(ed); return box;
  };

  Editor.prototype.media = function (val, set) {
    var box = el('div', 'cf-media');
    function draw() {
      box.innerHTML = '';
      var th = el('div', 'cf-thumb');
      if (val) { var im = el('img'); im.src = mediaUrl(val); im.alt = ''; im.onerror = function () { th.innerHTML = '<span>' + esc(val) + '</span>'; }; th.appendChild(im); } else th.innerHTML = '<span>No file</span>';
      var pick = el('button', 'btn btn-sm btn-primary', val ? 'Change' : 'Choose'); pick.type = 'button';
      pick.addEventListener('click', function () { window.CmsMedia.pick(function (m) { val = m.path || m.url; set(val); draw(); }); });
      box.appendChild(th); var col = el('div', 'd-grid gap-1'); col.appendChild(pick);
      if (val) { var rm = el('button', 'btn btn-sm btn-outline-secondary', 'Remove'); rm.type = 'button'; rm.addEventListener('click', function () { val = ''; set(''); draw(); }); col.appendChild(rm); }
      box.appendChild(col);
    }
    draw(); return box;
  };

  Editor.prototype.products = function (val, set) {
    var self = this, box = el('div', 'cf-products');
    var q = el('input', 'form-control form-control-sm mb-2'); q.placeholder = 'Filter products…';
    var list = el('div', 'cf-plist');
    function draw() {
      var term = q.value.toLowerCase(); list.innerHTML = '';
      (self.ctx.products || []).forEach(function (p) {
        if (term && (p.name + ' ' + p.group).toLowerCase().indexOf(term) < 0) return;
        var lab = el('label', 'cf-pi'); var c = el('input'); c.type = 'checkbox'; c.checked = val.indexOf(p.slug) > -1;
        c.addEventListener('change', function () { val = val.filter(function (s) { return s !== p.slug; }); if (c.checked) val.push(p.slug); set(val.slice()); });
        lab.appendChild(c); lab.appendChild(el('span', '', esc(p.name) + ' <small>' + esc(p.group) + '</small>')); list.appendChild(lab);
      });
      if (!list.children.length) list.innerHTML = '<div class="text-muted small p-2">No products found.</div>';
    }
    q.addEventListener('input', draw); draw();
    box.appendChild(q); box.appendChild(list);
    var sel = el('div', 'form-text', val.length ? val.length + ' selected' : 'None selected: the site picks automatically.');
    box.addEventListener('change', function () { sel.textContent = val.length ? val.length + ' selected' : 'None selected: the site picks automatically.'; });
    box.appendChild(sel); return box;
  };

  function confirmDo(msg, ok) {
    if (window.Swal) Swal.fire({ title: msg, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#dc3545' }).then(function (r) { if (r.isConfirmed) ok(); });
    else if (confirm(msg)) ok();
  }

  Editor.prototype.list = function (f, obj, w, depth) {
    var self = this;
    var sub = f.f === '@nav' ? self.defs.nav : f.f;
    if (!Array.isArray(obj[f.k])) obj[f.k] = [];
    var rows = obj[f.k];
    var head = el('div', 'cl-head'); head.appendChild(el('span', 'form-label m-0', esc(f.l)));
    var count = el('span', 'badge bg-secondary ms-2', rows.length); head.firstChild.appendChild(count);
    var ul = el('div', 'cl-list');
    function title(row, i) {
      var v = row[f.tk || 'title'];
      if (f.f === '@nav' && !(v && String(v).trim())) v = ((self.ctx.refs || {})[row.type] || {})[row.ref] || (row.type === 'sections' ? 'New sections (automatic)' : '');
      return (v && String(v).trim()) || (f.l ? f.l.replace(/s$/, '') : 'Item') + ' ' + (i + 1);
    }
    function build() {
      ul.innerHTML = ''; count.textContent = rows.length;
      rows.forEach(function (row, i) {
        var r = el('div', 'cl-row' + (depth ? ' nested' : ''));
        var h = el('div', 'cl-rh');
        h.innerHTML = '<span class="cl-grip" title="Drag to reorder">⋮⋮</span><button type="button" class="cl-t"></button>';
        var tt = h.querySelector('.cl-t'); tt.textContent = title(row, i);
        var del = el('button', 'btn btn-sm btn-outline-danger', 'Remove'); del.type = 'button';
        del.addEventListener('click', function () { confirmDo('Remove "' + title(row, i) + '"?', function () { rows.splice(rows.indexOf(row), 1); build(); self.changed(); }); });
        if (f.f === '@nav') {
          var sw = el('label', 'form-check form-switch m-0 cb-on'); var cb = el('input', 'form-check-input'); cb.type = 'checkbox'; cb.checked = row.visible !== false;
          r.classList.toggle('off', row.visible === false);
          cb.addEventListener('change', function () {
            row.visible = cb.checked; r.classList.toggle('off', !cb.checked);
            if (built) { body.innerHTML = ''; self.renderFields(sub, row, body, depth + 1); }
            self.changed();
          });
          sw.appendChild(cb); sw.appendChild(el('span', 'small', 'Visible')); h.appendChild(sw);
        }
        h.appendChild(del);
        var body = el('div', 'cl-rb'); body.hidden = true;
        var built = false;
        tt.addEventListener('click', function () { body.hidden = !body.hidden; if (!built) { built = true; self.renderFields(sub, row, body, depth + 1); } });
        body.addEventListener('cms:input', function () { tt.textContent = title(row, i); });
        r.appendChild(h); r.appendChild(body); ul.appendChild(r);
        r._row = row;
      });
      if (!rows.length) ul.appendChild(el('div', 'cl-empty', 'Nothing here yet.'));
    }
    build();
    if (window.Sortable) Sortable.create(ul, { handle: '.cl-grip', animation: 150, draggable: '.cl-row', onEnd: function () {
      var order = [].map.call(ul.querySelectorAll('.cl-row'), function (n) { return n._row; });
      rows.splice(0, rows.length); order.forEach(function (x) { rows.push(x); }); build(); self.changed();
    } });
    var add = el('button', 'btn btn-sm btn-outline-primary mt-2', '+ Add'); add.type = 'button';
    add.addEventListener('click', function () {
      if (f.max && rows.length >= f.max) { alert('At most ' + f.max + ' items.'); return; }
      rows.push(clone(f.d || {})); build(); self.changed();
      var last = ul.querySelector('.cl-row:last-child .cl-t'); last && last.click();
    });
    w.appendChild(head); w.appendChild(ul); w.appendChild(add);
  };

  Editor.prototype.blocks = function (f, obj, w) {
    var self = this, on = f.on || 'enabled';
    if (!Array.isArray(obj[f.k])) obj[f.k] = [];
    var rows = obj[f.k], ul = el('div', 'cl-list cb-list');
    w.appendChild(el('label', 'form-label', esc(f.l)));
    function build(openId) {
      ul.innerHTML = '';
      rows.forEach(function (b) {
        var T = f.types[b.type] || { label: b.type, fields: [] };
        var r = el('div', 'cl-row cb-row' + (b[on] === false ? ' off' : '')); r._row = b;
        var h = el('div', 'cl-rh');
        h.innerHTML = '<span class="cl-grip" title="Drag to reorder">⋮⋮</span><button type="button" class="cl-t"><b>' + esc(T.label) + '</b> <small class="text-muted"></small></button>';
        var sm = h.querySelector('small');
        function sub() { sm.textContent = b.nav_label ? '· ' + b.nav_label : (b.title ? '· ' + b.title : ''); }
        sub();
        if (b.placeholder) h.querySelector('.cl-t').appendChild(el('span', 'badge bg-warning text-dark ms-2', 'Placeholder'));
        var tg = el('label', 'form-check form-switch m-0 cb-on'); var ci = el('input', 'form-check-input'); ci.type = 'checkbox'; ci.checked = b[on] !== false;
        ci.addEventListener('change', function () { b[on] = ci.checked; r.classList.toggle('off', !ci.checked); self.changed(); });
        tg.appendChild(ci); tg.appendChild(el('span', 'small', on === 'visible' ? 'Visible' : 'On')); h.appendChild(tg);
        if (!f.fixed) {
          var dup = el('button', 'btn btn-sm btn-outline-secondary', 'Duplicate'); dup.type = 'button';
          dup.addEventListener('click', function () { var c = clone(b); c.id = 'b' + Math.random().toString(36).slice(2, 8); rows.splice(rows.indexOf(b) + 1, 0, c); build(c.id); self.changed(); });
          var del = el('button', 'btn btn-sm btn-outline-danger', 'Delete'); del.type = 'button';
          del.addEventListener('click', function () { confirmDo('Delete the "' + T.label + '" section? You can still discard the draft to get it back.', function () { rows.splice(rows.indexOf(b), 1); build(); self.changed(); }); });
          h.appendChild(dup); h.appendChild(del);
        }
        var body = el('div', 'cl-rb'); body.hidden = b.id !== openId; var built = false;
        function open() { if (built) return; built = true;
          if (b.placeholder) {
            var fin = el('div', 'alert alert-warning py-2 small d-flex justify-content-between align-items-center', '<span>This section still holds placeholder text. Replace it, then mark it final.</span>');
            var mk = el('button', 'btn btn-sm btn-warning', 'Mark as final'); mk.type = 'button';
            mk.addEventListener('click', function () { b.placeholder = false; fin.remove(); var bd = h.querySelector('.badge'); bd && bd.remove(); self.changed(); });
            fin.appendChild(mk); body.appendChild(fin);
          }
          self.renderFields(T.fields, b, body, 1);
          if ((f.common || []).length) {
            var det = el('details', 'cb-common'); det.appendChild(el('summary', '', 'Section settings: navigation, background, accent, animation'));
            var inner = el('div', 'p-2'); self.renderFields(f.common, b, inner, 1); det.appendChild(inner); body.appendChild(det);
          }
        }
        h.querySelector('.cl-t').addEventListener('click', function () { body.hidden = !body.hidden; open(); });
        body.addEventListener('cms:input', sub);
        if (!body.hidden) open();
        r.appendChild(h); r.appendChild(body); ul.appendChild(r);
      });
      if (!rows.length) ul.appendChild(el('div', 'cl-empty', 'No sections yet. Add one below.'));
    }
    build();
    if (window.Sortable) Sortable.create(ul, { handle: '.cl-grip', animation: 150, draggable: '.cb-row', onEnd: function () {
      var order = [].map.call(ul.querySelectorAll('.cb-row'), function (n) { return n._row; });
      rows.splice(0, rows.length); order.forEach(function (x) { rows.push(x); }); self.changed();
    } });
    w.appendChild(ul);
    if (!f.fixed) {
      var bar = el('div', 'd-flex gap-2 mt-2 align-items-center flex-wrap');
      var sel = el('select', 'form-select form-select-sm'); sel.style.maxWidth = '260px';
      Object.keys(f.types).forEach(function (t) { var op = el('option', '', esc(f.types[t].label)); op.value = t; sel.appendChild(op); });
      var add = el('button', 'btn btn-sm btn-primary', '+ Add section'); add.type = 'button';
      add.addEventListener('click', function () { var nb = self.defaultBlock(f, sel.value); rows.push(nb); build(nb.id); self.changed(); });
      bar.appendChild(sel); bar.appendChild(add); w.appendChild(bar);
    }
  };

  /** Blank block for a type, built from its field specs (used by "+ Add section"). */
  Editor.prototype.defaultBlock = function (f, type) {
    var b = { id: 'b' + Math.random().toString(36).slice(2, 8), type: type, enabled: true, bg: 'default', accent: '', animation: 'rise', title_style: 'default', nav_label: f.types[type].label };
    f.types[type].fields.concat(f.common || []).forEach(function (x) {
      if (b[x.k] !== undefined && x.k !== 'nav_label') return;
      if (x.k === 'nav_label') return;
      b[x.k] = ({ list: [], lines: [], products: [], toggle: false })[x.t] || (x.o ? Object.keys(x.o)[0] : '');
    });
    return b;
  };
  window.CmsEditor = Editor;
})();
