@extends('layouts.admin')
@section('title', 'Translations')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">
<style>
    .tr-row { border: 1px solid rgba(255,255,255,.12); border-radius: 10px; padding: 14px 16px; margin-bottom: 12px; }
    .tr-row .en { font-size: 13px; opacity: .75; margin-bottom: 8px; white-space: pre-line; max-height: 5.4em; overflow: hidden; }
    .tr-row label { font-size: 12px; font-weight: 600; margin: 8px 0 3px; display: block; }
    .tr-row .st { font-size: 12px; }
</style>
@endpush
@section('content')
<div class="page-title mb-3"><h3>Translations</h3><p class="text-subtitle text-muted">Write the Indonesian version of names, summaries and descriptions. Anything left empty stays in English for Indonesian visitors. Page sections of a product are translated in its Microsite builder, and site pages under Site content.</p></div>

<ul class="nav nav-pills mb-3">
    @foreach ($tabs as $t => [, $label])
        <li class="nav-item"><a class="nav-link {{ $tab === $t ? 'active' : '' }}" href="{{ route('admin.translations.index', ['tab' => $t]) }}">{{ $label }} <span class="badge bg-secondary ms-1">{{ $counts[$t]['done'] }}/{{ $counts[$t]['total'] }}</span></a></li>
    @endforeach
</ul>

<section class="section">
@forelse ($rows as $row)
    @php $tr = $row->translationsFor($locale); @endphp
    <div class="tr-row" data-type="{{ $tab }}" data-id="{{ $row->id }}">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <b>{{ $row->name }}</b>
            <span class="st text-muted">{{ $tr ? 'Indonesian saved' : 'English only' }}</span>
        </div>
        @foreach ($fields as $key => [$label, $kind])
            <label>{{ $label }} <span class="text-muted fw-normal">(English: {{ \Illuminate\Support\Str::limit(strip_tags((string) $row->getRawOriginal($key)), 70) ?: 'empty' }})</span></label>
            @if ($kind === 'text')
                <input class="form-control form-control-sm" data-f="{{ $key }}" value="{{ $tr[$key] ?? '' }}">
            @else
                <textarea class="form-control form-control-sm" data-f="{{ $key }}" rows="{{ $kind === 'html' ? 5 : 2 }}">{{ $tr[$key] ?? '' }}</textarea>
            @endif
        @endforeach
        <div class="mt-3 d-flex gap-2 align-items-center"><button type="button" class="btn btn-sm btn-primary save">Save Indonesian</button><span class="msg small"></span></div>
    </div>
@empty
    <p class="text-muted">Nothing to translate here yet.</p>
@endforelse
</section>
@endsection
@push('script')
<script>
document.querySelectorAll('.tr-row .save').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var row = btn.closest('.tr-row'), fields = {}, msg = row.querySelector('.msg');
        row.querySelectorAll('[data-f]').forEach(function (el) { fields[el.dataset.f] = el.value; });
        msg.textContent = 'Saving…';
        fetch('{{ url('/admin/translations') }}/' + row.dataset.type + '/' + row.dataset.id, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ fields: fields })
        }).then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || 'Could not save'); return j; }); })
          .then(function (j) { msg.textContent = 'Saved.'; row.querySelector('.st').textContent = j.done ? 'Indonesian saved' : 'English only'; })
          .catch(function (e) { msg.textContent = e.message; });
    });
});
</script>
@endpush
