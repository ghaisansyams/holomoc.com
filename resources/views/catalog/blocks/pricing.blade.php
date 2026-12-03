@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid g3">
    @foreach ($b['tiers'] ?? [] as $i => $t)
        <div class="card tier holo-b {{ !empty($t['highlight']) ? 'hot is-hot' : '' }} rv d{{ $i % 3 }}">
            @if (!empty($t['highlight']))<span class="flag">{{ __('Recommended') }}</span>@endif
            <h3>{{ $t['name'] }}</h3>
            <div class="price">{{ $t['price'] }}</div>
            @if (!empty($t['unit']))<div class="unit">{{ $t['unit'] }}</div>@endif
            @if (!empty($t['desc']))<p class="desc">{{ $t['desc'] }}</p>@endif
            @if (!empty($t['features']))<ul>@foreach ($t['features'] as $f)<li>{{ \App\Support\Icon::svg('check', 16) }}<span>{{ $f }}</span></li>@endforeach</ul>@endif
            <a class="btn {{ !empty($t['highlight']) ? 'btn-p' : 'btn-g' }}" href="{{ route('inquiry', ['product' => $product->slug]) }}">{{ __('Request a quote') }}</a>
        </div>
    @endforeach
</div>
@if (!empty($b['note']))<p class="note">{{ $b['note'] }}</p>@endif
