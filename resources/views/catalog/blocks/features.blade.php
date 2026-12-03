@php $lay = $b['layout'] ?? 'grid3'; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid {{ $lay === 'grid2' ? 'g2' : ($lay === 'list' ? 'g1 feat-list' : 'g3') }}">
    @foreach ($b['items'] ?? [] as $i => $f)
        <div class="card feat holo-b rv d{{ $i % 3 }}"><span class="fi">{{ \App\Support\Icon::svg($f['icon'] ?: 'check', 20) }}</span><h3>{{ $f['title'] }}</h3><p>{{ $f['text'] }}</p></div>
    @endforeach
</div>
