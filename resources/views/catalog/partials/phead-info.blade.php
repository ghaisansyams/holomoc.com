<div class="phead-info rv d3">
    <p class="pi-hook">{{ $hook }}</p>
    @if (!empty($tiles))
        <div class="pi-tiles" role="list">
            @foreach ($tiles as $t)
                <a class="pi-tile" role="listitem" href="{{ $t['href'] }}">
                    <span class="pi-thumb">@if (!empty($t['img']))<img src="{{ $t['img'] }}" alt="" loading="lazy" width="120" height="120">@else{{ \App\Support\Icon::svg('layers', 22) }}@endif</span>
                    <span class="pi-txt">@php [$main, $extra] = array_pad(explode(' (', $t['name'], 2), 2, null); @endphp<b>{{ $main }}</b>@if ($extra !== null)<b class="sub">({{ $extra }}</b>@endif<i>{{ $t['hint'] }} {{ \App\Support\Icon::svg('arrow', 13) }}</i></span>
                </a>
            @endforeach
        </div>
    @endif
    <div class="phead-cta">
        <a class="btn btn-p btn-s" href="{{ $primary['href'] }}">{{ $primary['label'] }} {{ \App\Support\Icon::svg('arrow', 16) }}</a>
        @if (!empty($secondary))<a class="btn btn-g btn-s" href="{{ $secondary['href'] }}">{{ $secondary['label'] }}</a>@endif
    </div>
</div>
