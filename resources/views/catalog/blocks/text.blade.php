@php use App\Support\Cms; $img = !empty($b['image']) ? Cms::img($b['image']) : null; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? ''])
<div class="{{ $img ? 'story-split' : '' }}">@include('catalog.partials.rich', ['html' => $b['body'] ?? ''])@if ($img)<figure class="story-img rv"><img src="{{ $img }}" alt="" loading="lazy" width="1200" height="800"></figure>@endif</div>
