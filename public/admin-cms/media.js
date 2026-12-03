/* Holomoc CMS media library: grid, upload, alt text, replace, delete. Also the picker dialog used by editors. */
(function () {
  'use strict';
  var csrf = document.querySelector('meta[name="csrf-token"]').content;
  var el = function (tag, cls, html) { var e = document.createElement(tag); if (cls) e.className = cls; if (html != null) e.innerHTML = html; return e; };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var base = document.querySelector('meta[name="media-base"]');
  base = base ? base.content : '/admin/media';

  function api(url, opt) {
    opt = opt || {}; opt.headers = Object.assign({ 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, opt.headers || {});
    return fetch(url, opt).then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error((j.message || (j.errors && Object.values(j.errors)[0][0])) || 'Request failed'); return j; }); });
  }
  function human(n) { return n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB'; }

  function Library(root, opts) {
    var self = this; this.opts = opts || {}; this.root = root; this.type = ''; this.q = ''; this.page = 1;
    root.innerHTML = '';
    var bar = el('div', 'ml-bar');
    this.search = el('input', 'form-control form-control-sm'); this.search.type = 'search'; this.search.placeholder = 'Search file name or alt text…';
    this.filter = el('select', 'form-select form-select-sm');
    [['', 'All types'], ['image', 'Images'], ['video', 'Videos'], ['embed', 'Video embeds']].forEach(function (o) { var op = el('option', '', o[1]); op.value = o[0]; self.filter.appendChild(op); });
    var up = el('label', 'btn btn-sm btn-primary mb-0', 'Upload files'); this.file = el('input'); this.file.type = 'file'; this.file.multiple = true; this.file.hidden = true;
    this.file.accept = 'image/jpeg,image/png,image/webp,image/gif,image/svg+xml,video/mp4,video/webm'; up.appendChild(this.file);
    var emb = el('button', 'btn btn-sm btn-outline-primary', 'Add video link'); emb.type = 'button';
    bar.appendChild(this.search); bar.appendChild(this.filter); bar.appendChild(up); bar.appendChild(emb);
    this.status = el('div', 'ml-status small text-muted'); this.grid = el('div', 'ml-grid'); this.more = el('button', 'btn btn-sm btn-outline-secondary mt-3', 'Load more'); this.more.type = 'button'; this.more.hidden = true;
    root.appendChild(bar); root.appendChild(this.status); root.appendChild(this.grid); root.appendChild(this.more);
    var t; this.search.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { self.q = self.search.value; self.load(true); }, 250); });
    this.filter.addEventListener('change', function () { self.type = self.filter.value; self.load(true); });
    this.more.addEventListener('click', function () { self.page++; self.load(false); });
    this.file.addEventListener('change', function () { self.upload([].slice.call(self.file.files)); self.file.value = ''; });
    emb.addEventListener('click', function () {
      var u = prompt('Paste a YouTube or Vimeo link'); if (!u) return;
      api(base + '/embed', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ url: u }) }).then(function () { self.load(true); }).catch(function (e) { alert(e.message); });
    });
    root.addEventListener('dragover', function (e) { e.preventDefault(); root.classList.add('drop'); });
    root.addEventListener('dragleave', function () { root.classList.remove('drop'); });
    root.addEventListener('drop', function (e) { e.preventDefault(); root.classList.remove('drop'); self.upload([].slice.call(e.dataTransfer.files)); });
    this.load(true);
  }
  Library.prototype.upload = function (files) {
    var self = this; if (!files.length) return;
    self.status.textContent = 'Uploading ' + files.length + ' file(s)…';
    var fd = new FormData(); files.forEach(function (f) { fd.append('files[]', f); });
    api(base, { method: 'POST', body: fd }).then(function (j) {
      self.status.textContent = j.data.length + ' uploaded' + (j.skipped ? ' (' + j.skipped + ' already in the library)' : '') + '.'; self.load(true);
    }).catch(function (e) { self.status.textContent = ''; alert(e.message); });
  };
  Library.prototype.load = function (reset) {
    var self = this; if (reset) { self.page = 1; self.grid.innerHTML = ''; }
    api(base + '/list?page=' + self.page + '&type=' + encodeURIComponent(self.type) + '&q=' + encodeURIComponent(self.q)).then(function (j) {
      j.data.forEach(function (m) { self.grid.appendChild(self.tile(m)); });
      if (reset && !j.data.length) self.grid.innerHTML = '<div class="text-muted p-4">Nothing here yet. Upload a file to get started.</div>';
      self.more.hidden = !j.next; if (!self.status.textContent.match(/uploaded/)) self.status.textContent = j.total + ' file(s)';
    });
  };
  Library.prototype.tile = function (m) {
    var self = this, t = el('div', 'ml-tile'); t.tabIndex = 0;
    var th = el('div', 'ml-th');
    if (m.type === 'image') th.innerHTML = '<img loading="lazy" alt="">', th.firstChild.src = m.thumb_src || m.src; else th.innerHTML = '<span class="ml-ic">' + (m.type === 'video' ? 'VIDEO' : 'LINK') + '</span>';
    var nm = el('div', 'ml-nm', esc(m.original_name || m.url || ('#' + m.id)));
    var meta = el('div', 'ml-meta', (m.width ? m.width + '×' + m.height + ' · ' : '') + (m.size ? human(m.size) : (m.type === 'embed' ? 'embed' : '')));
    t.appendChild(th); t.appendChild(nm); t.appendChild(meta);
    if (!m.alt && m.type === 'image') t.appendChild(el('span', 'ml-noalt', 'No alt text'));
    function act() { if (self.opts.onPick) self.opts.onPick(m); else self.edit(m, t); }
    t.addEventListener('click', act); t.addEventListener('keydown', function (e) { if (e.key === 'Enter') act(); });
    if (self.opts.onPick) { var ed = el('button', 'ml-edit', 'Details'); ed.type = 'button'; ed.addEventListener('click', function (e) { e.stopPropagation(); self.edit(m, t); }); t.appendChild(ed); }
    return t;
  };
  Library.prototype.edit = function (m, tile) {
    var self = this, d = el('dialog', 'ml-dlg');
    d.innerHTML = '<form method="dialog" class="ml-form"><div class="ml-prev"></div><div class="ml-fields">' +
      '<h5>' + esc(m.original_name || m.url) + '</h5><div class="small text-muted mb-2">' + esc(m.mime || '') + (m.size ? ' · ' + human(m.size) : '') + '</div>' +
      '<label class="form-label">Alt text <small class="text-muted">(describe the image for screen readers)</small></label><input class="form-control mb-2" name="alt" maxlength="190">' +
      '<label class="form-label">Folder / label</label><input class="form-control mb-2" name="folder" maxlength="80">' +
      '<label class="form-label">Public URL</label><input class="form-control mb-2" readonly>' +
      '<div class="ml-used small mb-2 text-muted">Checking where it is used…</div>' +
      '<div class="d-flex gap-2 flex-wrap"><button class="btn btn-primary btn-sm" value="save">Save</button>' +
      '<label class="btn btn-outline-secondary btn-sm mb-0">Replace file<input type="file" hidden></label>' +
      '<button class="btn btn-outline-danger btn-sm" value="delete">Delete</button><button class="btn btn-link btn-sm" value="close">Close</button></div></div></form>';
    var prev = d.querySelector('.ml-prev');
    if (m.type === 'image') prev.innerHTML = '<img alt="">', prev.firstChild.src = m.src; else if (m.type === 'video') prev.innerHTML = '<video controls preload="metadata"></video>', prev.firstChild.src = m.src; else prev.innerHTML = '<a target="_blank" rel="noopener">' + esc(m.url) + '</a>', prev.firstChild.href = m.url;
    d.querySelector('[name=alt]').value = m.alt || ''; d.querySelector('[name=folder]').value = m.folder || '';
    d.querySelector('[readonly]').value = m.src || m.url || '';
    document.body.appendChild(d); d.showModal();
    api(base + '/' + m.id).then(function (j) { d.querySelector('.ml-used').textContent = j.usages.length ? 'Used in: ' + j.usages.join(', ') : 'Not used anywhere yet.'; d._used = j.usages.length; });
    d.addEventListener('close', function () { d.remove(); });
    d.querySelector('button[value=save]').addEventListener('click', function (e) {
      e.preventDefault();
      api(base + '/' + m.id, { method: 'PATCH', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ alt: d.querySelector('[name=alt]').value, folder: d.querySelector('[name=folder]').value }) })
        .then(function () { d.close(); self.load(true); }).catch(function (er) { alert(er.message); });
    });
    d.querySelector('input[type=file]').addEventListener('change', function (e) {
      var fd = new FormData(); fd.append('file', e.target.files[0]);
      api(base + '/' + m.id + '/replace', { method: 'POST', body: fd }).then(function () { d.close(); self.load(true); }).catch(function (er) { alert(er.message); });
    });
    d.querySelector('button[value=delete]').addEventListener('click', function (e) {
      e.preventDefault();
      var warn = d._used ? 'This file is used in ' + d._used + ' place(s). Deleting it leaves those spots empty. Delete anyway?' : 'Delete this file permanently?';
      if (!confirm(warn)) return;
      api(base + '/' + m.id + '?force=1', { method: 'DELETE' }).then(function () { d.close(); self.load(true); }).catch(function (er) { alert(er.message); });
    });
    d.querySelector('button[value=close]').addEventListener('click', function () { d.close(); });
  };

  window.CmsMedia = {
    mount: function (root) { return new Library(root, {}); },
    pick: function (cb) {
      var d = el('dialog', 'ml-pick'); d.innerHTML = '<div class="ml-pick-h"><b>Choose from the media library</b><button type="button" class="btn-close" aria-label="Close"></button></div><div class="ml-pick-b"></div>';
      document.body.appendChild(d); d.showModal();
      new Library(d.querySelector('.ml-pick-b'), { onPick: function (m) { d.close(); cb(m); } });
      d.querySelector('.btn-close').addEventListener('click', function () { d.close(); });
      d.addEventListener('close', function () { d.remove(); });
    }
  };
})();
