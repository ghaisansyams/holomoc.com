@php use App\Support\Cms; use App\Support\Icon; $items = array_values(array_filter($b['items'] ?? [], fn ($g) => !empty($g['image']))); $video = Cms::video($b['video_url'] ?? ''); @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
@if ($video)
<div class="keyvis rv" style="margin-bottom:16px"><img src="{{ $items ? Cms::img($items[0]['image']) : $product->coverUrl('wide') }}" alt="" loading="lazy" width="1600" height="900"><button class="playbtn" data-video="{{ $video['src'] }}" data-kind="{{ $video['kind'] }}" aria-label="{{ __('Play video') }}">{{ Icon::svg('play', 26) }}</button></div>
@endif
<div class="gal gal-{{ $b['layout'] ?? 'grid' }}">
    @foreach ($items as $i => $g)
        <figure class="rv d{{ $i % 3 }}"><a href="{{ Cms::img($g['image']) }}" data-lightbox="{{ $b['id'] ?? 'g' }}" data-cap="{{ $g['caption'] ?? '' }}"><img src="{{ Cms::img($g['image']) }}" alt="{{ $g['caption'] ?? '' }}" loading="lazy" width="800" height="520"></a>@if (!empty($g['caption']))<figcaption>{{ $g['caption'] }}</figcaption>@endif</figure>
    @endforeach
</div>
