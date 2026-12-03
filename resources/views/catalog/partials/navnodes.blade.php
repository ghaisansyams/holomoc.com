@foreach ($nodes as $n)
    @if (isset($n['heading']))
        <li class="grp" role="presentation">{{ $n['heading'] }}</li>
    @elseif (!empty($n['children']))
        <li class="{{ $n['open'] || $n['active'] ? 'is-open' : '' }}">
            <button class="nv {{ $n['open'] || $n['active'] ? 'is-active' : '' }}" data-acc data-href="{{ $n['href'] }}" aria-expanded="{{ $n['open'] || $n['active'] ? 'true' : 'false' }}" title="{{ $n['label'] }}">
                {{ \App\Support\Icon::svg($n['icon'] ?: 'layers') }}<span class="lbl">{{ $n['label'] }}</span><span class="chev">{{ \App\Support\Icon::svg('chevron', 16) }}</span>
            </button>
            <div class="sub"><div>
                <a href="{{ $n['href'] }}" class="{{ $n['active'] ? 'is-active' : '' }}">{{ __('All :name', ['name' => $n['label']]) }}</a>
                @foreach ($n['children'] as $c)
                    <a href="{{ $c['href'] }}" class="{{ $c['active'] ? 'is-active' : '' }}" @if ($c['external']) target="_blank" rel="noopener" @endif>{{ $c['label'] }}@if (!empty($c['count']))<span class="count">{{ $c['count'] }}</span>@endif</a>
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
