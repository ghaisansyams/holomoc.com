@if ($photo)
    <figure class="phead-photo rv d2">
        <img src="{{ $photo['src'] }}" alt="{{ $photo['name'] }}" width="1600" height="1000" fetchpriority="high">
    </figure>
@else
    <div class="phead-scene rv d2" aria-hidden="true">{!! \App\Support\Scene3d::render($kind) !!}</div>
@endif
