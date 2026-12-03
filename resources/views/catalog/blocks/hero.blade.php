@php
    use App\Support\Cms; use App\Support\Icon;
    $layout = $b['layout'] ?? 'stack';
    $img = Cms::img($b['image'] ?? '', $product->coverUrl('wide'));
    $video = Cms::video($b['video_url'] ?? '');
    $hl = array_values(array_filter($b['highlights'] ?? [], fn ($h) => trim($h['value'] ?? '') !== ''));
@endphp
<div class="hero-{{ $layout }}">
<div class="hero-text">
    <div style="display:flex;gap:8px;flex-wrap:wrap" class="rv"><span class="chip">{{ $section->name }}</span><span class="chip">{{ $category->name }}</span></div>
    <h1 class="rv d1">{{ $b['title'] ?: $product->name }}</h1>
    @if (!empty($b['tagline']))<p class="tagline rv d1">{{ $b['tagline'] }}</p>@elseif ($product->tagline)<p class="tagline rv d1">{{ $product->tagline }}</p>@endif
    <p class="lede rv d2">{{ $b['text'] ?: $product->summary }}</p>
    <div class="cta rv d2">
        <a class="btn btn-p" href="{{ route('inquiry', ['product' => $product->slug]) }}">{{ __($b['cta_label'] ?: 'Request a quote') }} {{ Icon::svg('arrow', 18) }}</a>
        <button class="btn btn-g" {!! $addAttrs !!}>{{ Icon::svg('plus', 18) }}<span class="lbl2">{{ __('Add to shortlist') }}</span></button>
    </div>
</div>
<div class="keyvis rv d3">
    <img src="{{ $img }}" alt="{{ __('Key visual of :name', ['name' => $product->name]) }}" width="1600" height="900" fetchpriority="high">
    @if ($video)<button class="playbtn" data-video="{{ $video['src'] }}" data-kind="{{ $video['kind'] }}" aria-label="{{ __('Play video') }}">{{ Icon::svg('play', 26) }}</button>@endif
</div>
</div>
@if ($hl)
<div class="hl rv">@foreach ($hl as $h)<div class="card"><b>{{ $h['value'] }}</b><span>{{ $h['label'] }}</span></div>@endforeach</div>
@endif
@if (!empty($b['badges']))<div class="badges rv">@foreach ($b['badges'] as $x)<span class="chip">{{ Icon::svg('check', 14) }}{{ $x }}</span>@endforeach</div>@endif
