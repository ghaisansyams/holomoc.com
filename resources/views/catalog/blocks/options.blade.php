@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid g3">
    @foreach ($b['options'] ?? [] as $i => $o)
        <div class="card opt rv d{{ $i % 3 }}">
            <span class="fi" style="width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--surface2);border:1px solid var(--line);color:var(--accent-text)">{{ \App\Support\Icon::svg(['sliders', 'cpu', 'layers'][$i % 3], 20) }}</span>
            <h3>{{ $o['title'] }}</h3><p>{{ $o['text'] }}</p>
            @if (!empty($o['choices']))<div class="row">@foreach ($o['choices'] as $c)<span class="chip">{{ $c }}</span>@endforeach</div>@endif
        </div>
    @endforeach
</div>
