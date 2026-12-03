@php $img = $a->articleImages->first(); $url = route('article-detail', $a->slug); @endphp
<article class="card lift holo-b pcard rv">
    <div class="art">
        @if ($img)<img src="{{ \App\Support\Cms::img($img->image) }}" alt="" loading="lazy" width="800" height="520">
        @else<img src="{{ \App\Support\Art::url('other', 'article-' . $a->slug, 'card') }}" alt="" loading="lazy" width="800" height="520">@endif
        @if ($a->article_status != 1)<span class="tagk">{{ __('Draft') }}</span>@endif
    </div>
    <div class="body">
        <h3><a class="stretch" href="{{ $url }}">{{ $a->name }}</a></h3>
        <p class="tl">{{ \Illuminate\Support\Str::limit($a->summary, 120) }}</p>
        <div class="foot"><span class="more">{{ __('Read') }} {{ \App\Support\Icon::svg('arrow', 16) }}</span><span class="muted" style="font-size:13px">{{ ($a->published_at ?? $a->created_at)?->translatedFormat('j M Y') }}</span></div>
    </div>
</article>
