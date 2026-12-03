@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid g3">
    @foreach ($b['items'] ?? [] as $i => $r)
        <div class="card req rv d{{ $i % 3 }}"><h3 class="h-3" style="font-size:1.05rem">{{ $r['title'] }}</h3><ul>@foreach ($r['rows'] ?? [] as $row)<li>{{ \App\Support\Icon::svg('check', 16) }}<span>{{ $row }}</span></li>@endforeach</ul></div>
    @endforeach
</div>
@if (!empty($b['timeline']))<div class="tl-row rv" aria-label="{{ __('Typical timeline') }}">@foreach ($b['timeline'] as $t)<div><b>{{ $t['phase'] }}</b><span>{{ $t['duration'] }}</span></div>@endforeach</div>@endif
