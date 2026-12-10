@extends('layouts.admin')
@section('title', $product->name . ' · Microsite')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
@section('content')
<div class="page-title mb-3">
    <h3>{{ $product->name }}</h3>
    <p class="text-subtitle text-muted">{{ $product->category?->section?->name }} / {{ $product->category?->name }} · <a href="{{ route('admin.product.index') }}">back to products</a></p>
</div>
@if (count($langs) > 1)
<ul class="nav nav-pills mb-3">
    @foreach ($langs as $code => $label)
        <li class="nav-item"><a class="nav-link {{ $lang === $code ? 'active' : '' }}" href="{{ route('admin.product.microsite', [$product, 'lang' => $code]) }}">{{ $label }}</a></li>
    @endforeach
    @unless (config('holomoc.auto_translate'))
    <li class="nav-item ms-auto"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.translations.index', ['tab' => 'products']) }}">Translate name, summary and SEO</a></li>
    @endunless
</ul>
@endif
@if ($lang !== 'en')
    <div class="alert alert-info py-2">You are editing the {{ $langs[$lang] }} sections of this page. Until you save here, {{ $langs[$lang] }} visitors see the English sections.</div>
@endif
<div class="cms-bar" id="bar">
    <div class="state" id="state"></div>
    <button class="btn btn-sm btn-outline-secondary" id="btnDiscard" type="button">Discard draft</button>
    <button class="btn btn-sm btn-outline-primary" id="btnPreview" type="button">Preview draft</button>
    <button class="btn btn-sm btn-primary" id="btnPublish" type="button">Publish changes</button>
</div>

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabSections" type="button">Page sections</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSettings" type="button">Product settings &amp; SEO</button></li>
</ul>
<div class="tab-content">
<div class="tab-pane fade show active" id="tabSections">
    <div class="card"><div class="card-body">
        <p class="text-muted small">Each product tells its own story. Drag sections to reorder, switch them off to hide them, or add new ones. The default outline follows the client's product-page template: hero, concept &amp; workflow, features, tech &amp; spec, use cases, custom &amp; config, requirements, pricing, FAQ, related. Sections marked <span class="badge bg-warning text-dark">Placeholder</span> still hold sample text.</p>
        <div id="editor"></div>
    </div></div>
</div>
<div class="tab-pane fade" id="tabSettings">
<form id="settings" class="card"><div class="card-body">
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ $product->name }}" required maxlength="255"></div>
        <div class="col-md-6"><label class="form-label">URL slug</label><input class="form-control" name="slug" value="{{ $product->slug }}" required maxlength="120" pattern="[a-z0-9]+(-[a-z0-9]+)*"><div class="form-text">Lowercase letters, numbers and hyphens. Changing it changes the public address.</div></div>
        <div class="col-md-6"><label class="form-label">Category</label>
            <select class="form-select" name="category_id">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $product->category_id)>{{ $c->section->name }} / {{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Visibility</label>
            <select class="form-select" name="publish_status"><option value="published" @selected($product->publish_status === 'published')>Published: visible on the website</option><option value="draft" @selected($product->publish_status === 'draft')>Draft: hidden from visitors</option></select></div>
        <div class="col-12"><label class="form-label">Hook / tagline</label><input class="form-control" name="tagline" value="{{ $product->tagline }}" maxlength="200"></div>
        <div class="col-12"><label class="form-label">Short summary <small class="text-muted">(cards, search, default SEO description)</small></label><textarea class="form-control" name="summary" rows="2" maxlength="255" required>{{ $product->summary }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Accent colour <small class="text-muted">(this product's microsite)</small></label>
            <div class="d-flex gap-2"><input type="color" class="form-control form-control-color" id="accentPick" value="{{ $product->accent ?: '#2563eb' }}"><input class="form-control" name="accent" id="accentTxt" value="{{ $product->accent }}" placeholder="inherit brand colour" pattern="#[0-9a-fA-F]{6}"></div></div>
        <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="featured" value="1" id="feat" @checked($product->featured)><label class="form-check-label" for="feat">Featured on the homepage</label></div></div>
        <div class="col-md-6"><label class="form-label">Goals it serves <small class="text-muted">(solution finder)</small></label>
            @foreach ($goals as $k => $l)<div class="form-check"><input class="form-check-input" type="checkbox" name="goal[]" value="{{ $k }}" id="g{{ $k }}" @checked(in_array($k, $product->tags['goal'] ?? []))><label class="form-check-label" for="g{{ $k }}">{{ $l }}</label></div>@endforeach</div>
        <div class="col-md-6"><label class="form-label">Venues <small class="text-muted">(solution finder)</small></label>
            @foreach ($venues as $k => $l)<div class="form-check"><input class="form-check-input" type="checkbox" name="venue[]" value="{{ $k }}" id="v{{ $k }}" @checked(in_array($k, $product->tags['venue'] ?? []))><label class="form-check-label" for="v{{ $k }}">{{ $l }}</label></div>@endforeach</div>
        <div class="col-12"><hr><h6>SEO</h6></div>
        <div class="col-md-6"><label class="form-label">SEO title</label><input class="form-control" name="seo_title" value="{{ $product->seo_title }}" maxlength="160" placeholder="{{ $product->name }}"></div>
        <div class="col-md-6"><label class="form-label">Share image</label><div id="ogPicker"></div><input type="hidden" name="og_image" value="{{ $product->og_image }}"></div>
        <div class="col-12"><label class="form-label">SEO description</label><textarea class="form-control" name="seo_description" rows="2" maxlength="320">{{ $product->seo_description }}</textarea></div>
    </div>
    <div class="mt-3 d-flex gap-2 align-items-center"><button class="btn btn-primary" type="submit">Save settings</button><span id="settingsMsg" class="small"></span></div>
</div></form>
<p class="text-muted small mt-3">Images, descriptions and the quick edit form stay on the <a href="{{ route('admin.product.index') }}">product list</a>. Settings on this tab apply immediately; page sections use the draft and publish flow above.</p>
</div>
</div>
@endsection
@push('script')
<script src="{{ asset('vendor/Sortable.min.js') }}"></script>
<script src="{{ asset('admin-cms/editor.js') }}"></script>
<script src="{{ asset('admin-cms/media.js') }}"></script>
<script>
(function () {
  var csrf = document.querySelector('meta[name=csrf-token]').content, root = @json(url('/admin/product/' . $product->id)), lang = @json($lang);
  var state = @json($state), data = @json($data), saving = false, timer = null, pending = false, unsaved = false;
  var $ = function (id) { return document.getElementById(id); };
  function post(path, body) {
    return fetch(root + path + (path.indexOf('/settings') === 0 ? '' : '?lang=' + lang), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(body || {}) })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || (j.errors && Object.values(j.errors)[0][0]) || 'Request failed'); return j; }); });
  }
  function draw(msg) {
    $('state').innerHTML = '<span class="dot ' + (state.dirty ? 'dirty' : (state.live ? 'live' : '')) + '"></span>' +
      (msg || (state.live ? 'Product is visible' : 'Product is a hidden draft') + (state.dirty ? ' · unpublished page changes' : ' · page content is published'));
    $('btnPublish').disabled = !state.dirty; $('btnDiscard').disabled = !state.dirty;
  }
  function save() {
    if (saving) { pending = true; return Promise.resolve(); }
    saving = true; timer = null; unsaved = false; draw('Saving draft…');
    return post('/microsite/save', { data: data }).then(function (j) { state = j.state; draw(); })
      .catch(function (e) { unsaved = true; draw('Not saved: ' + e.message); })
      .then(function () { saving = false; if (pending) { pending = false; return save(); } });
  }
  new CmsEditor({ root: $('editor'), schema: [{ k: 'blocks', t: 'blocks', l: 'Sections', types: @json($schema['types']), common: @json($schema['common']) }], data: data, defs: {}, ctx: @json($ctx),
    onChange: function () { unsaved = true; state.dirty = true; draw('Unsaved changes…'); clearTimeout(timer); timer = setTimeout(save, 900); } });
  draw();
  $('btnPublish').onclick = function () { clearTimeout(timer); save().then(function () { return post('/microsite/publish'); }).then(function (j) { state = j.state; draw(); }).catch(function (e) { alert(e.message); }); };
  $('btnPreview').onclick = function () { clearTimeout(timer); var w = window.open('', '_blank'); save().then(function () { w.location = @json($previewUrl); }); };
  $('btnDiscard').onclick = function () { if (confirm('Throw away all unpublished page changes and go back to the published version?')) post('/microsite/discard').then(function () { location.reload(); }); };
  window.addEventListener('beforeunload', function (e) { if (saving || timer || unsaved) { e.preventDefault(); e.returnValue = ''; } });

  // settings tab
  var og = { v: document.querySelector('[name=og_image]').value };
  var ogBox = $('ogPicker'); var ed = new CmsEditor({ root: ogBox, schema: [{ k: 'og', t: 'media', l: '' }], data: { og: og.v }, defs: {}, ctx: {}, onChange: function (d) { document.querySelector('[name=og_image]').value = d.og || ''; } });
  var pick = $('accentPick'), txt = $('accentTxt');
  pick.oninput = function () { txt.value = pick.value; }; txt.oninput = function () { if (/^#[0-9a-f]{6}$/i.test(txt.value)) pick.value = txt.value; };
  $('settings').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = new FormData(e.target), body = { goal: f.getAll('goal[]'), venue: f.getAll('venue[]'), featured: !!f.get('featured') };
    ['name', 'slug', 'category_id', 'tagline', 'summary', 'publish_status', 'accent', 'seo_title', 'seo_description', 'og_image'].forEach(function (k) { body[k] = f.get(k); });
    $('settingsMsg').textContent = 'Saving…';
    post('/settings', body).then(function (j) { state = Object.assign(state, j.state); draw(); $('settingsMsg').textContent = 'Saved.'; })
      .catch(function (er) { $('settingsMsg').textContent = er.message; });
  });
})();
</script>
@endpush
