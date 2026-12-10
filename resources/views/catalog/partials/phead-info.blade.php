<div class="phead-info rv d3">
    <p class="pi-hook">{{ $hook }}</p>
    @if (!empty($primary) || !empty($secondary))
        <div class="phead-cta">
            @if (!empty($primary))<a class="btn btn-p btn-s" href="{{ $primary['href'] }}">{{ $primary['label'] }} {{ \App\Support\Icon::svg('arrow', 16) }}</a>@endif
            @if (!empty($secondary))<a class="btn btn-g btn-s" href="{{ $secondary['href'] }}">{{ $secondary['label'] }}</a>@endif
        </div>
    @endif
</div>
