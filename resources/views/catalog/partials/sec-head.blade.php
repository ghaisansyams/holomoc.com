@if (!empty($b['title']) || !empty($b['eyebrow']))
<div class="sec-head">
    @if (!empty($b['eyebrow']))<span class="eyebrow">{{ $b['eyebrow'] }}</span>@endif
    @if (!empty($b['title']))<h2 class="h-2">{{ $b['title'] }}</h2>@endif
    @if (!empty($b['text']))<p class="lede">{{ $b['text'] }}</p>@endif
</div>
@endif
