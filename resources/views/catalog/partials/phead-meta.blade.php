<div class="phead-meta rv d3">
    @foreach ($stats as $st)
        <div class="phead-stat"><b>{{ $st['n'] }}</b><span>{{ $st['label'] }}</span></div>
    @endforeach
    <div class="phead-cta">
        <a class="btn btn-p btn-s" href="{{ $primary['href'] }}">{{ $primary['label'] }}</a>
        @if (!empty($secondary))<a class="btn btn-g btn-s" href="{{ $secondary['href'] }}">{{ $secondary['label'] }}</a>@endif
    </div>
</div>
