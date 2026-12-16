@extends('layouts.admin')
@section('title', 'Dashboard')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
@section('content')
<div class="page-title mb-3"><h3>Dashboard</h3><p class="text-subtitle text-muted">Live numbers from the database.</p></div>
<section class="section">
    <div class="row">
        @php
            $cards = [
                ['Products', $stats['products'], route('admin.product.index'), $stats['published'] . ' published · ' . $stats['drafts'] . ' draft'],
                ['Categories', $stats['categories'], route('admin.category.index'), $stats['sections'] . ' sections'],
                ['Articles', $stats['articles'], route('admin.article.index'), $stats['articles_published'] . ' published'],
                ['Media files', $stats['media'], route('admin.media.index'), 'in the library'],
                ['Inquiries', $stats['inquiries'], route('admin.inquiry.index'), 'received'],
            ];
        @endphp
        @foreach ($cards as [$label, $n, $url, $sub])
            <div class="col-6 col-lg-4 col-xl mb-3"><a href="{{ $url }}" class="card stat-card text-decoration-none h-100 mb-0"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="v">{{ $n }}</div><div class="small text-muted">{{ $sub }}</div></div></a></div>
        @endforeach
    </div>
    <div class="row">
        <div class="col-12 col-xl-7"><div class="card"><div class="card-header"><h5 class="card-title mb-0">Recent updates</h5></div><div class="card-body">
            @forelse ($recent as $r)
                <a href="{{ $r['url'] }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none">
                    <span><span class="badge bg-secondary me-2">{{ $r['type'] }}</span>{{ $r['title'] }} @if ($r['draft'])<span class="badge bg-warning text-dark ms-1">Unpublished</span>@endif</span>
                    <small class="text-muted">{{ $r['at']?->diffForHumans() }}</small>
                </a>
            @empty
                <p class="text-muted mb-0">Nothing has been created yet. Start with <a href="{{ route('admin.product.index') }}">a product</a> or <a href="{{ route('admin.cms.edit', 'home') }}">the homepage</a>.</p>
            @endforelse
        </div></div></div>
        <div class="col-12 col-xl-5"><div class="card"><div class="card-header"><h5 class="card-title mb-0">Needs attention</h5></div><div class="card-body">
            @forelse ($attention as $a)
                <a href="{{ $a['url'] }}" class="d-flex align-items-center gap-3 py-2 border-bottom text-decoration-none"><span class="badge bg-warning text-dark" style="min-width:34px">{{ $a['n'] }}</span><span>{{ $a['text'] }}</span></a>
            @empty
                <p class="text-muted mb-0">Everything is published and complete.</p>
            @endforelse
        </div></div>
        <div class="card"><div class="card-header"><h5 class="card-title mb-0">Edit the website</h5></div><div class="card-body d-grid gap-2">
            <a class="btn btn-outline-primary" href="{{ route('admin.cms.edit', 'home') }}">Homepage</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.cms.edit', 'nav') }}">Navigation</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.cms.edit', 'brand') }}">Site &amp; brand</a>
            <a class="btn btn-outline-secondary" href="{{ route('cms-preview', ['mode' => 'on', 'to' => '/']) }}" target="_blank">Preview drafts on the site</a>
        </div></div></div>
    </div>
</section>
@endsection
