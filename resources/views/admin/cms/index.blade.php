@extends('layouts.admin')
@section('title', 'Site content')
@section('content')
<div class="page-title mb-3"><h3>Site content</h3><p class="text-subtitle text-muted">Edit what visitors see. Changes stay in draft until you publish them.</p></div>
<section class="section"><div class="row">
@foreach ($docs as $key => [$name, $blurb])
    @php $row = $rows[$key] ?? null; $dirty = $row?->hasUnpublishedChanges(); @endphp
    <div class="col-12 col-md-6 col-xl-4"><div class="card h-100"><div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $name }}</h5>
        <p class="text-muted">{{ $blurb }}</p>
        <p class="small mb-3">
            @if (!$row || (!$row->published && !$row->draft))<span class="dot"></span>Using built-in defaults
            @elseif ($dirty)<span class="dot dirty"></span>Unpublished changes
            @elseif ($row->published)<span class="dot live"></span>Published {{ $row->published_at?->diffForHumans() }}
            @else<span class="dot"></span>Draft only @endif
        </p>
        @php $idRow = $idRows[$key . ':id'] ?? null; @endphp
        @unless (config('holomoc.auto_translate'))<p class="small mb-3 text-muted">Indonesian version: @if ($idRow?->published)published @elseif ($idRow)draft only @else<em>not written yet, visitors see English</em>@endif</p>@endunless
        <div class="d-flex gap-2 mt-auto flex-wrap">
            <a class="btn btn-primary" href="{{ route('admin.cms.edit', $key) }}">Edit in English</a>
        @unless (config('holomoc.auto_translate'))<a class="btn btn-outline-primary" href="{{ route('admin.cms.edit', [$key, 'lang' => 'id']) }}">Edit in Indonesian</a>@endunless
        </div>
    </div></div></div>
@endforeach
</div></section>
@endsection
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
