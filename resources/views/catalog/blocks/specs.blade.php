@php $groups = array_values(array_filter($b['groups'] ?? [], fn ($g) => !empty($g['rows']))); $k = $b['id'] ?? 'x'; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
@if (count($groups) > 1)
<div class="tabs rv" role="tablist" aria-label="{{ __('Specification groups') }}">
    @foreach ($groups as $i => $g)<button role="tab" id="tab-{{ $k }}-{{ $i }}" aria-controls="spec-{{ $k }}-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $g['group'] }}</button>@endforeach
</div>
@endif
@foreach ($groups as $i => $g)
    <dl class="card spec rv" id="spec-{{ $k }}-{{ $i }}" @if (count($groups) > 1) role="tabpanel" aria-labelledby="tab-{{ $k }}-{{ $i }}" @endif @if ($i) hidden @endif>
        @foreach ($g['rows'] as $r)<div><dt>{{ $r['label'] }}</dt><dd>{{ $r['value'] }}</dd></div>@endforeach
    </dl>
@endforeach
