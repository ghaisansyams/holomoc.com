@php use App\Support\Art; use App\Support\Cms; use App\Support\Icon; use App\Support\Microsite; $kind = Art::kindFor($section->slug); $items = $b['items'] ?? []; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="uc-list">
    @foreach ($items as $i => $u)
        <article class="uc rv">
            <div class="uc-text">
                <span class="uc-n">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}<i>/ {{ str_pad((string) count($items), 2, '0', STR_PAD_LEFT) }}</i></span>
                @if (!empty($u['tag']))<span class="tag" style="justify-self:start">{{ $u['tag'] }}</span>@endif
                <h3>{{ $u['title'] }}</h3>
                @if (!empty($u['text']))<p class="uc-lede">{{ $u['text'] }}</p>@endif
                <p class="uc-extra">{{ trim($u['extra'] ?? '') ?: Microsite::LOREM }}</p>
                <a class="uc-go" href="{{ route('inquiry', ['product' => $product->slug]) }}">{{ __('Ask about this setup') }} {{ Icon::svg('arrow', 16) }}</a>
            </div>
            <figure class="uc-img"><img src="{{ Cms::img($u['image'] ?? '', Art::url($kind, $product->slug . '-use-' . $i, 'card')) }}" alt="" loading="lazy" width="800" height="520"></figure>
        </article>
    @endforeach
</div>
