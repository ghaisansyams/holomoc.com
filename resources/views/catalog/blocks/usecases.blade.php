@php use App\Support\Art; use App\Support\Cms; $kind = Art::kindFor($section->slug); @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid {{ ($b['layout'] ?? '') === 'grid3' ? 'g3' : 'g2' }}">
    @foreach ($b['items'] ?? [] as $i => $u)
        <article class="card use lift holo-b rv d{{ $i % 2 }}">
            <img src="{{ Cms::img($u['image'] ?? '', Art::url($kind, $product->slug . '-use-' . $i, 'card')) }}" alt="" loading="lazy" width="800" height="520">
            <div class="b">@if (!empty($u['tag']))<span class="tag" style="justify-self:start">{{ $u['tag'] }}</span>@endif<h3>{{ $u['title'] }}</h3>@if (!empty($u['text']))<p>{{ $u['text'] }}</p>@endif</div>
        </article>
    @endforeach
</div>
