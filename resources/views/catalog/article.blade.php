@extends('catalog.layout', ['pageType' => 'article'])
@php use App\Support\Cms; $img = $article->articleImages->first(); $date = ($article->published_at ?? $article->created_at); @endphp
@section('title', $article->seo_title ?: $article->name)
@section('description', $article->seo_description ?: \Illuminate\Support\Str::limit($article->summary, 155))
@section('og_image', $article->og_image ? Cms::img($article->og_image) : ($img ? Cms::img($img->image) : ''))
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><a href="{{ route('articles') }}" class="hide-m">{{ __('Articles') }}</a><span class="sep hide-m">/</span><b>{{ $article->name }}</b>@endsection

@section('content')
<article class="wrap art-page">
    <header class="art-head">
        <div style="display:flex;gap:8px;flex-wrap:wrap" class="rv">@foreach ($article->tags as $t)<a class="chip" href="{{ route('articles', ['tag' => $t->slug]) }}">{{ $t->name }}</a>@endforeach @if ($article->article_status != 1)<span class="chip">{{ __('Draft') }}</span>@endif</div>
        <h1 class="rv d1">{{ $article->name }}</h1>
        <p class="lede rv d2">{{ $article->summary }}</p>
        <p class="muted rv d2" style="font-size:14px">{{ $date?->translatedFormat('j F Y') }}</p>
    </header>
    @if ($img)<figure class="art-cover rv"><img src="{{ Cms::img($img->image) }}" alt="" width="1600" height="900" fetchpriority="high"></figure>@endif
    <div class="prose art-body rv">{!! Cms::clean($article->description) !!}</div>
    @foreach ($article->articleVideos as $v)
        @php $vid = Cms::video($v->youtube_url); @endphp
        @if ($vid && $vid['kind'] === 'file')<video class="art-video" src="{{ $vid['src'] }}" controls preload="metadata"></video>
        @elseif ($vid)<div class="art-video"><iframe src="{{ str_replace('autoplay=1', 'autoplay=0', $vid['src']) }}" title="Video" loading="lazy" allowfullscreen style="width:100%;height:100%;border:0"></iframe></div>@endif
    @endforeach
</article>
@if ($more->isNotEmpty())
<section class="sec"><div class="wrap">
    <div class="sec-head"><span class="eyebrow">{{ __('Keep reading') }}</span></div>
    <div class="grid g3">@foreach ($more as $a) @include('catalog.partials.acard', ['a' => $a]) @endforeach</div>
</div></section>
@endif
@endsection
