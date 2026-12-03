@php
    $items = $related;
    if (($b['mode'] ?? 'auto') === 'manual' && !empty($b['products'])) {
        $items = \App\Models\Product::query()->when(\App\Support\Cms::previewing(), fn ($q) => $q->where('status', 1), fn ($q) => $q->live())
            ->whereIn('slug', $b['products'])->where('id', '!=', $product->id)->with(['category.section', 'images'])->get();
    }
@endphp
@if ($items->isNotEmpty())
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? ''])
<div class="grid g3">@foreach ($items as $p) @include('catalog.partials.pcard', ['p' => $p]) @endforeach</div>
@endif
