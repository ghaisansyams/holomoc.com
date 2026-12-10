<div class="phead-info rv d3">
    <p class="pi-hook">{{ $hook }}</p>
    <div class="phead-cta">
        <a class="btn btn-p btn-s" href="{{ $primary['href'] }}">{{ $primary['label'] }} {{ \App\Support\Icon::svg('arrow', 16) }}</a>
        @if (!empty($secondary))<a class="btn btn-g btn-s" href="{{ $secondary['href'] }}">{{ $secondary['label'] }}</a>@endif
    </div>
</div>
