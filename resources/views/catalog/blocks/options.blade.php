@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
<div class="grid g3">
    @foreach ($b['options'] ?? [] as $i => $o)
        <div class="card opt rv d{{ $i % 3 }}">
            <span class="fi" style="width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--surface2);border:1px solid var(--line);color:var(--accent-text)">{{ \App\Support\Icon::svg(['sliders', 'cpu', 'layers'][$i % 3], 20) }}</span>
            <h3>{{ $o['title'] }}</h3><p>{{ $o['text'] }}</p>
            @if (!empty($o['choices']))<div class="row">@foreach ($o['choices'] as $c)<button class="chip" data-cfg="{{ $c }}" aria-pressed="false">{{ $c }}</button>@endforeach</div>@endif
        </div>
    @endforeach
</div>
<div class="card cfg-bar rv">
    <p><b id="cfgCount">0</b> {{ __('options selected. They travel with your quote request.') }}</p>
    <button class="btn btn-p btn-s" {!! $addAttrs !!}>{{ \App\Support\Icon::svg('plus', 16) }}<span class="lbl2">{{ __('Add to shortlist') }}</span></button>
</div>
