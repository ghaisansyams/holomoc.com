@php
    use App\Support\Icon;
    $parts = \App\Support\Prose::parts($html ?? '');
@endphp
@if ($parts)
<div class="rich">
    @foreach ($parts as $i => $p)
        @switch($p['type'])
            @case('lede')
                <p class="rich-lede rv">{!! $p['html'] !!}</p>
                @break
            @case('p')
                <p class="rich-p rv">{!! $p['html'] !!}</p>
                @break
            @case('callout')
                <p class="rich-call rv">{!! strip_tags($p['html']) !!}</p>
                @break
            @case('head')
                @php $next = $parts[$i + 1] ?? null; @endphp
                <div class="rich-hd rv">
                    <h3>{!! strip_tags($p['html']) !!}</h3>
                    @if ($next && $next['type'] === 'list')<span class="rich-ct">{{ str_pad((string) count($next['items']), 2, '0', STR_PAD_LEFT) }}</span>@endif
                </div>
                @break
            @case('list')
                <ol class="rich-list">
                    @foreach ($p['items'] as $n => $item)
                        <li class="rv d{{ $n % 4 }}"><span class="rich-n">{{ str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) }}</span><span class="rich-t">{!! $item !!}</span></li>
                    @endforeach
                </ol>
                @break
            @case('outcome')
                <div class="rich-out rv">
                    <span class="rich-ok" aria-hidden="true">{{ Icon::svg('check', 22) }}</span>
                    <div>
                        <h3>{!! strip_tags($p['title']) !!}</h3>
                        @foreach ($p['paras'] as $para)<p>{!! $para !!}</p>@endforeach
                    </div>
                </div>
                @break
        @endswitch
    @endforeach
</div>
@endif
