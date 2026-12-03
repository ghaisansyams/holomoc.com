<div class="blk-h rv">
    @if (!empty($idx) || !empty($label))<span class="idx">{{ $idx }} / {{ $label }}</span>@endif
    @if (!empty($title))<h2>{{ $title }}</h2>@endif
    @if (!empty($lede))<p class="muted">{{ $lede }}</p>@endif
</div>
