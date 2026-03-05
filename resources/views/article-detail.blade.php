@extends('layouts.user')
@section('title', $article->name)
@section('meta_description', Str::limit(strip_tags($article->summary), 155))

@php
    $metaKeywords = $article->tags->pluck('name')->implode(', ');
    $firstImage = $article->articleImages->first();
    $ogImage = $firstImage ? asset('storage/' . $firstImage->image) : 'https://holomoc.com/img/holomoc-og.png';
@endphp

@section('meta_keywords', $metaKeywords)
@section('og_image', $ogImage)

@push('style')
<link rel="stylesheet" href="{{ asset('css/img-vid-gallery.css') }}">
@endpush

@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('articles') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first"></div>
        </div>
    </div>
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card mb-0">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="game-media-gallery mb-4">
                                <div class="media-main-viewer" id="mainViewer">
                                    @php
                                        $allMedia = [];

                                        foreach ($article->articleVideos as $video) {
                                            $videoUrl = $video->youtube_url;
                                            $videoId = '';

                                            if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $videoUrl, $matches)) {
                                                $videoId = $matches[1];
                                            } elseif (preg_match('/youtu\.be\/([^\&\?\/]+)/', $videoUrl, $matches)) {
                                                $videoId = $matches[1];
                                            } elseif (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $videoUrl, $matches)) {
                                                $videoId = $matches[1];
                                            }

                                            if ($videoId) {
                                                $allMedia[] = [
                                                    'type' => 'video',
                                                    'id' => $videoId,
                                                    'embed' => 'https://www.youtube.com/embed/' . $videoId,
                                                    'thumb' => 'https://img.youtube.com/vi/' . $videoId . '/maxresdefault.jpg',
                                                ];
                                            }
                                        }

                                        foreach ($article->articleImages as $image) {
                                            $allMedia[] = [
                                                'type' => 'image',
                                                'url' => asset('storage/' . $image->image),
                                            ];
                                        }
                                    @endphp

                                    @if (count($allMedia) > 0)
                                        @if ($allMedia[0]['type'] === 'video')
                                            <div class="video-thumbnail" data-video-id="{{ $allMedia[0]['id'] }}"
                                                data-embed="{{ $allMedia[0]['embed'] }}">
                                                <img src="{{ $allMedia[0]['thumb'] }}" alt="{{ $article->name }}">
                                                <div class="play-button"></div>
                                            </div>
                                        @else
                                            <img src="{{ $allMedia[0]['url'] }}" alt="{{ $article->name }}">
                                        @endif
                                    @endif

                                    <button class="image-fullscreen-btn" id="imageFullscreenBtn">⛶</button>
                                </div>

                                @if (count($allMedia) > 1)
                                    <div class="media-thumbnails-wrapper">
                                        <button class="thumb-nav-arrow prev" id="thumbPrev">‹</button>
                                        <button class="thumb-nav-arrow next" id="thumbNext">›</button>

                                        <div class="media-thumbnails" id="mediaThumbnails">
                                            @foreach ($allMedia as $index => $media)
                                                <div class="media-thumbnail-item {{ $media['type'] }} {{ $index === 0 ? 'active' : '' }}"
                                                    data-index="{{ $index }}"
                                                    data-type="{{ $media['type'] }}"
                                                    @if ($media['type'] === 'video')
                                                        data-video-id="{{ $media['id'] }}"
                                                        data-embed="{{ $media['embed'] }}"
                                                    @endif>
                                                    <img src="{{ $media['type'] === 'video' ? $media['thumb'] : $media['url'] }}"
                                                        alt="{{ $article->name }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="card-text">
                                <h1 class="card-title mb-3">{{ $article->name }}</h1>

                                <p class="mb-4 text-muted">{{ $article->summary }}</p>

                                <div class="tinymce-content mb-5">
                                    {!! request()->isSecure()
                                        ? preg_replace('/(src|href)=["\']?(http:\/\/|\/\/)/i', '$1="https://', $article->description)
                                        : $article->description
                                    !!}
                                </div>

                                <h4 class="mb-4">Tags:</h4>

                                @if ($article->tags->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($article->tags as $tag)
                                            <a href="{{ route('articles') }}?tag={{ $tag->slug }}"
                                                class="badge bg-secondary text-decoration-none">
                                                {{ $tag->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('script')
<script>
    window.productMediaData = @json($allMedia ?? []);
</script>
<script src="{{ asset('js/img-vid-gallery.js') }}"></script>
@endpush