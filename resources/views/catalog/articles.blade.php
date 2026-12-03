@extends('catalog.layout', ['pageType' => 'articles'])
@php use App\Support\Icon; @endphp
@section('title', __('Articles'))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ __('Articles') }}</b>@endsection

@section('content')
<header class="phead"><div class="wrap">
    <span class="eyebrow rv">{{ __('Articles') }}</span>
    <h1 class="rv d1">{{ __('Notes from the studio.') }}</h1>
    <p class="lede rv d2">{{ __('Stories, explainers and behind the scenes looks at immersive media, AI and interactive experiences.') }}</p>
</div></header>
<div class="wrap" style="padding-top:20px">
    @if ($tags->isNotEmpty())
        <div class="filters" role="group" aria-label="{{ __('Filter by topic') }}">
            <span class="muted" style="font-size:13px;margin-right:6px">{{ __('Topic') }}</span>
            <a class="chip" href="{{ route('articles') }}" aria-pressed="{{ $tag ? 'false' : 'true' }}">{{ __('All') }}</a>
            @foreach ($tags as $t)<a class="chip" href="{{ route('articles', ['tag' => $t->slug]) }}" aria-pressed="{{ $tag === $t->slug ? 'true' : 'false' }}">{{ $t->name }}</a>@endforeach
        </div>
    @endif
    @if ($articles->count())
        <div class="grid g3">@foreach ($articles as $a) @include('catalog.partials.acard', ['a' => $a]) @endforeach</div>
        @if ($articles->hasPages())
            <nav class="pager" aria-label="{{ __('Pagination') }}">
                @if ($articles->onFirstPage())<span class="chip" aria-disabled="true">{{ __('Previous') }}</span>@else<a class="chip" href="{{ $articles->previousPageUrl() }}" rel="prev">{{ __('Previous') }}</a>@endif
                <span class="muted" style="font-size:14px">{{ __('Page :current of :last', ['current' => $articles->currentPage(), 'last' => $articles->lastPage()]) }}</span>
                @if ($articles->hasMorePages())<a class="chip" href="{{ $articles->nextPageUrl() }}" rel="next">{{ __('Next') }}</a>@else<span class="chip" aria-disabled="true">{{ __('Next') }}</span>@endif
            </nav>
        @endif
    @else
        <div class="empty">{{ __('No articles have been published yet.') }}</div>
    @endif
</div>
<div style="height:56px"></div>
@endsection
