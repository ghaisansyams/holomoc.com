<nav class="msbar" aria-label="{{ __('Sections') }}">
    @foreach ($items as $i => [$id, $label])<a href="#{{ $id }}"><i>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</i>{{ $label }}</a>@endforeach
</nav>
