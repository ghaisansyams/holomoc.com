@php use App\Support\Cms; use App\Support\Icon; use App\Support\Microsite; $items = array_values(array_filter($b['items'] ?? [], fn ($g) => !empty($g['image']))); $video = Cms::video($b['video_url'] ?? ''); $gid = $b['id'] ?? 'g'; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="gal-split">
    <div class="gal-side rv">
        <p class="gal-extra">{{ trim($b['extra'] ?? '') ?: Microsite::LOREM }}</p>
        <div class="gal-stat"><b>{{ str_pad((string) count($items), 2, '0', STR_PAD_LEFT) }}</b><span>{{ count($items) === 1 ? __('Photo') : __('Photos') }}</span></div>
        @if ($items)
        <ol class="gal-caps points">@foreach (array_slice($items, 0, 4) as $i => $g)<li><span class="pt-n">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span><span class="pt-t">{{ trim($g['caption'] ?? '') ?: 'Lorem ipsum dolor sit' }}</span></li>@endforeach</ol>
        <a class="btn btn-g btn-s" href="{{ Cms::img($items[0]['image']) }}" data-lightbox="{{ $gid }}" data-cap="{{ $items[0]['caption'] ?? '' }}">{{ __('View full size') }} {{ Icon::svg('arrow', 16) }}</a>
        @endif
    </div>
    <div class="gal-main">
        @if ($video)
        <div class="keyvis rv" style="margin-bottom:14px"><img src="{{ $items ? Cms::img($items[0]['image']) : $product->coverUrl('wide') }}" alt="" loading="lazy" width="1600" height="900"><button class="playbtn" data-video="{{ $video['src'] }}" data-kind="{{ $video['kind'] }}" aria-label="{{ __('Play video') }}">{{ Icon::svg('play', 26) }}</button></div>
        @endif
        <div class="gal gal-{{ $b['layout'] ?? 'grid' }}">
            @foreach ($items as $i => $g)
                <figure class="rv d{{ $i % 3 }}"><a href="{{ Cms::img($g['image']) }}" data-lightbox="{{ $gid }}" data-cap="{{ $g['caption'] ?? '' }}"><img src="{{ Cms::img($g['image']) }}" alt="{{ $g['caption'] ?? '' }}" loading="lazy" width="800" height="533"></a>@if (!empty($g['caption']))<figcaption>{{ $g['caption'] }}</figcaption>@endif</figure>
            @endforeach
        </div>
    </div>
</div>
