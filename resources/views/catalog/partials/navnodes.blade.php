@foreach ($nodes as $n)
    @if (isset($n['heading']))
        <li class="grp" role="presentation">{{ $n['heading'] }}</li>
    @elseif (!empty($n['children']))
        @php
            $isOpen = $n['open'] || $n['active'];
            $subId = 'sub-' . \Illuminate\Support\Str::slug($n['label']) . '-' . $loop->index;
            // A category named like its section would list the same name twice: the section link above already covers it.
            $kids = array_values(array_filter($n['children'], fn ($c) => mb_strtolower(trim($c['label'])) !== mb_strtolower(trim($n['label']))));
        @endphp
        <li class="has-sub {{ $isOpen ? 'is-open' : '' }}">
            <a class="nv {{ $n['active'] ? 'is-active' : '' }}" href="{{ $n['href'] }}" title="{{ $n['label'] }}">
                {{ \App\Support\Icon::svg($n['icon'] ?: 'layers') }}<span class="lbl">{{ $n['label'] }}</span>
            </a>
            @if ($kids)
            <button type="button" class="acc-t" data-acc aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="{{ $subId }}" aria-label="{{ __('Show categories of :name', ['name' => $n['label']]) }}">
                <span class="chev">{{ \App\Support\Icon::svg('chevron', 16) }}</span>
            </button>
            @endif
            <div class="sub" id="{{ $subId }}"><div>
                @foreach ($kids as $c)
                    <a href="{{ $c['href'] }}" class="{{ $c['active'] ? 'is-active' : '' }}" @if ($c['external']) target="_blank" rel="noopener" @endif>@php [$main, $extra] = array_pad(explode(' (', $c['label'], 2), 2, null); @endphp<span>{{ $main }}@if ($extra !== null)<br>({{ $extra }}@endif</span>@if (!empty($c['count']))<span class="count">{{ $c['count'] }}</span>@endif</a>
                    @foreach ($c['children'] ?? [] as $g)
                        <a href="{{ $g['href'] }}" class="{{ $g['active'] ? 'is-active' : '' }}" style="padding-left:62px">{{ $g['label'] }}</a>
                    @endforeach
                @endforeach
            </div></div>
        </li>
    @else
        <li><a class="nv {{ $n['active'] ? 'is-active' : '' }}" href="{{ $n['href'] }}" title="{{ $n['label'] }}" @if ($n['external']) target="_blank" rel="noopener" @endif>{{ \App\Support\Icon::svg($n['icon'] ?: 'arrow-ur') }}<span class="lbl">{{ $n['label'] }}</span></a></li>
    @endif
@endforeach
