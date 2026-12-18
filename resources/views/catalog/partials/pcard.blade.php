@php
    $sec = $p->category->section;
    $art = $p->coverUrl();
    $url = $p->url();
    $venues = config('holomoc.venues');
@endphp
<article class="card lift holo-b pcard rv" data-goal="{{ implode(' ', $p->tags['goal'] ?? []) }}">
    <div class="art">
        <img src="{{ $art }}" alt="{{ $p->name }}" loading="lazy" width="800" height="520">
        @if ($p->publish_status !== 'published')<span class="tagk" style="left:auto;right:12px">{{ __('Draft') }}</span>@endif
        <span class="tagk">{{ $p->category->name }}</span>
    </div>
    <div class="body">
        <h3><a class="stretch" href="{{ $url }}">{{ $p->name }}</a></h3>
        <p class="tl">{{ $p->tagline ?: \Illuminate\Support\Str::limit($p->summary, 90) }}</p>
        <div class="tags">@foreach (array_slice($p->tags['venue'] ?? [], 0, 2) as $v)<span class="tag">{{ __($venues[$v] ?? $v) }}</span>@endforeach</div>
        <div class="foot">
            <span class="more">{{ __('Explore') }} {{ \App\Support\Icon::svg('arrow', 16) }}</span>
        </div>
    </div>
</article>
