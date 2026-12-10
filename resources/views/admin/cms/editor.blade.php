@extends('layouts.admin')
@section('title', $title)
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
@section('content')
<div class="page-title mb-3">
    <h3>{{ $title }}</h3>
    <p class="text-subtitle text-muted">{{ $blurb }}</p>
</div>
@if (count($langs) > 1)
<ul class="nav nav-pills mb-3">
    @foreach ($langs as $code => $label)
        <li class="nav-item"><a class="nav-link {{ $lang === $code ? 'active' : '' }}" href="{{ route('admin.cms.edit', [$key, 'lang' => $code]) }}">{{ $label }}</a></li>
    @endforeach
</ul>
@endif
@if ($state['fallback'])
    <div class="alert alert-info py-2">No {{ $langs[$lang] }} version has been saved yet, so visitors currently see the English one. The fields below start from the built in {{ $langs[$lang] }} text. Edit and publish to create it.</div>
@endif
<div class="cms-bar" id="bar">
    <div class="state" id="state"></div>
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.cms.index') }}">All content</a>
    <button class="btn btn-sm btn-outline-secondary" id="btnDiscard" type="button">Discard draft</button>
    <button class="btn btn-sm btn-outline-secondary" id="btnUnpub" type="button">Unpublish</button>
    <button class="btn btn-sm btn-outline-primary" id="btnPreview" type="button">Preview draft</button>
    <button class="btn btn-sm btn-primary" id="btnPublish" type="button">Publish</button>
</div>
<section class="section"><div class="card"><div class="card-body"><div id="editor"></div></div></div></section>
@endsection
@push('script')
<script src="{{ asset('vendor/Sortable.min.js') }}"></script>
<script src="{{ asset('admin-cms/editor.js') }}"></script>
<script src="{{ asset('admin-cms/media.js') }}"></script>
<script>
(function () {
  var key = @json($key), csrf = document.querySelector('meta[name=csrf-token]').content, lang = @json($lang), base = @json(url('/admin/cms')) + '/' + key;
  var state = @json($state), data = @json($data), saving = false, timer = null, pending = false, unsaved = false;
  var $ = function (id) { return document.getElementById(id); };
  function post(path, body) {
    return fetch(base + path + '?lang=' + lang, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(body || {}) })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || 'Could not save'); return j; }); });
  }
  function draw(msg) {
    var s = state;
    $('state').innerHTML = '<span class="dot ' + (s.dirty ? 'dirty' : (s.live ? 'live' : '')) + '"></span>' +
      (msg || (s.dirty ? 'Unpublished changes' : (s.live ? 'Published ' + (s.published_at || '') : 'Not published: the site uses built-in defaults'))) +
      (s.saved_at && !msg ? ' · draft saved ' + s.saved_at : '');
    $('btnPublish').disabled = !s.dirty; $('btnDiscard').disabled = !s.dirty; $('btnUnpub').disabled = !s.live;
  }
  function save() {
    if (saving) { pending = true; return Promise.resolve(); }
    saving = true; timer = null; unsaved = false; draw('Saving draft…');
    return post('/save', { data: data }).then(function (j) { state = j.state; draw(); })
      .catch(function (e) { unsaved = true; draw('Not saved: ' + e.message); })
      .then(function () { saving = false; if (pending) { pending = false; return save(); } });
  }
  var ed = new CmsEditor({ root: $('editor'), schema: @json($schema), data: data, defs: @json($defs), ctx: @json($ctx),
    onChange: function () { unsaved = true; state.dirty = true; draw('Unsaved changes…'); clearTimeout(timer); timer = setTimeout(save, 900); } });
  draw();
  $('btnPublish').onclick = function () {
    clearTimeout(timer);
    save().then(function () { return post('/publish'); }).then(function (j) { state = j.state; draw(); }).catch(function (e) { alert(e.message); });
  };
  $('btnPreview').onclick = function () { clearTimeout(timer); var w = window.open('', '_blank'); save().then(function () { w.location = @json($previewUrl); }); };
  $('btnDiscard').onclick = function () {
    if (!confirm('Throw away all unpublished changes and go back to the published version?')) return;
    post('/discard').then(function () { location.reload(); });
  };
  $('btnUnpub').onclick = function () {
    if (!confirm('Unpublish? Visitors will see the built-in defaults until you publish again. Your draft is kept.')) return;
    post('/unpublish').then(function (j) { state = j.state; state.dirty = true; draw(); });
  };
  window.addEventListener('beforeunload', function (e) { if (saving || timer || unsaved) { e.preventDefault(); e.returnValue = ''; } });
})();
</script>
@endpush
