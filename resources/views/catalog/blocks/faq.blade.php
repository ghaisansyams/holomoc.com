@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? ''])
<div class="faq">
    @foreach ($b['items'] ?? [] as $i => $f)
        <details class="rv" @if ($i === 0) open @endif><summary>{{ $f['q'] }}{{ \App\Support\Icon::svg('plus', 20) }}</summary><div class="a">{{ $f['a'] }}</div></details>
    @endforeach
</div>
