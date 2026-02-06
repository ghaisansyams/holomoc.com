@extends('layouts.user')
@section('title', $game->name)

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<style>
    .game-media-gallery {
        width: 100%;
        position: relative;
    }

    .media-main-viewer {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #000;
        position: relative;
        overflow: hidden;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .media-main-viewer img,
    .media-main-viewer iframe {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .media-main-viewer .video-thumbnail {
        position: relative;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .media-main-viewer .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .media-main-viewer .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80px;
        height: 80px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        z-index: 10;
    }

    .media-main-viewer .play-button::after {
        content: '';
        width: 0;
        height: 0;
        border-left: 25px solid #fff;
        border-top: 15px solid transparent;
        border-bottom: 15px solid transparent;
        margin-left: 5px;
    }

    .media-main-viewer .video-thumbnail:hover .play-button {
        background: rgba(255, 0, 0, 0.9);
        transform: translate(-50%, -50%) scale(1.1);
    }

    .media-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        background: rgba(0, 0, 0, 0.5);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .media-nav-arrow:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .media-nav-arrow.prev {
        left: 0;
    }

    .media-nav-arrow.next {
        right: 0;
    }

    .media-thumbnails {
        position: relative;
        padding: 0;
    }

    .media-thumbnails .swiper {
        width: 100%;
    }

    .media-thumbnails .swiper-slide {
        width: 116px !important;
        height: 65px;
        cursor: pointer;
        border: 2px solid transparent;
        border-radius: 2px;
        overflow: hidden;
        transition: all 0.3s;
        opacity: 0.6;
        position: relative;
    }

    .media-thumbnails .swiper-slide:hover {
        opacity: 1;
        border-color: #fff;
    }

    .media-thumbnails .swiper-slide.active {
        opacity: 1;
        border-color: #435ebe;
    }

    .media-thumbnails .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .media-thumbnails .swiper-slide.video::after {
        content: '';
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 20px;
        height: 20px;
        background-size: contain;
        z-index: 2;
    }

    .thumb-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        background: rgba(0, 0, 0, 0.7);
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border-radius: 2px;
    }

    .thumb-nav-arrow:hover {
        background: rgba(0, 0, 0, 0.9);
    }

    .thumb-nav-arrow.prev {
        left: 0;
    }

    .thumb-nav-arrow.next {
        right: 0;
    }

    .thumb-nav-arrow:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    .fullscreen-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 40px;
        height: 40px;
        background: rgba(0, 0, 0, 0.5);
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border-radius: 2px;
    }

    .fullscreen-btn:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    @media (max-width: 768px) {
        .media-thumbnails .swiper-slide {
            width: 90px !important;
            height: 50px;
        }

        .media-nav-arrow {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
    }

    .media-main-viewer .media-nav-arrow {
        display: none !important;
    }

    .media-main-viewer .fullscreen-btn {
        display: none !important;
    }

    .media-thumbnails .swiper-wrapper {
        width: 100%;
    }

    .image-fullscreen-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 36px;
        height: 36px;
        background: rgba(0,0,0,.6);
        border: none;
        color: #fff;
        font-size: 18px;
        cursor: pointer;
        z-index: 9999;
        border-radius: 4px;
        display: none;
    }

    .image-fullscreen-btn:hover {
        background: rgba(0,0,0,.85);
    }

    :fullscreen .image-fullscreen-btn {
        display: flex;
    }
</style>
@endpush

@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('games') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">games</li>
                        <li class="breadcrumb-item"></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card mb-0">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="game-media-gallery mb-4 mb-md-0">
                                        <div class="media-main-viewer" id="mainViewer">
                                            @php
                                                $allMedia = [];
                                                
                                                foreach ($game->gameVideos as $video) {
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
                                                            'thumb' => 'https://img.youtube.com/vi/' . $videoId . '/maxresdefault.jpg'
                                                        ];
                                                    }
                                                }
                                                
                                                foreach ($game->gameImages as $image) {
                                                    $allMedia[] = [
                                                        'type' => 'image',
                                                        'url' => asset('storage/' . $image->image)
                                                    ];
                                                }
                                            @endphp

                                            @if (count($allMedia) > 0)
                                                @if ($allMedia[0]['type'] === 'video')
                                                    <div class="video-thumbnail" data-video-id="{{ $allMedia[0]['id'] }}" data-embed="{{ $allMedia[0]['embed'] }}">
                                                        <img src="{{ $allMedia[0]['thumb'] }}" alt="{{ $game->name }}">
                                                        <div class="play-button"></div>
                                                    </div>
                                                @else
                                                    <img src="{{ $allMedia[0]['url'] }}" alt="{{ $game->name }}">
                                                @endif
                                            @endif

                                            <button class="image-fullscreen-btn" id="imageFullscreenBtn">⛶</button>
                                        </div>

                                        <div class="media-thumbnails">
                                            <button class="thumb-nav-arrow prev" id="thumbPrev">‹</button>
                                            <button class="thumb-nav-arrow next" id="thumbNext">›</button>
                                            
                                            <div class="swiper" id="thumbsSwiper">
                                                <div class="swiper-wrapper">
                                                    @foreach ($allMedia as $index => $media)
                                                        <div class="swiper-slide {{ $media['type'] }} {{ $index === 0 ? 'active' : '' }}" 
                                                             data-index="{{ $index }}"
                                                             data-type="{{ $media['type'] }}"
                                                             @if($media['type'] === 'video')
                                                                data-video-id="{{ $media['id'] }}"
                                                                data-embed="{{ $media['embed'] }}"
                                                             @endif
                                                        >
                                                            <img src="{{ $media['type'] === 'video' ? $media['thumb'] : $media['url'] }}" 
                                                                 alt="{{ $game->name }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h4 class="card-title mb-4">{{ $game->name }}</h4>
                                    <p class="mb-4">{{ $game->summary }}</p>
                                    <h4 class="mb-4">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</h4>
                                    <div class="">
                                      @auth
                                          @if ($hasPurchased)
                                              <a href="{{ $game->download_url }}"
                                                class="btn btn-primary rounded-pill px-4" target="_blank">
                                                  Download
                                              </a>
                                          @else
                                              <a href="{{ route('game-checkout', ['game' => $game->slug]) }}"
                                                class="btn btn-primary rounded-pill px-4">
                                                  Get
                                              </a>
                                          @endif
                                          <a href="{{ route('game-rent', [
                                              'game' => $game->slug
                                          ]) }}" class="btn btn-warning rounded-pill px-4">
                                              Rent
                                          </a>
                                      @else
                                          <a href="{{ route('login') }}"
                                            class="btn btn-primary rounded-pill px-4">
                                              Get
                                          </a>
                                          <a href="{{ route('login') }}"
                                            class="btn btn-warning rounded-pill px-4">
                                              Rent
                                          </a>
                                      @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="card-text">
                                    <div class="tinymce-content">
                                        {!! request()->isSecure()
                                            ? preg_replace('/(src|href)=["\']?(http:\/\/|\/\/)/i', '$1="https://', $game->description)
                                            : $game->description
                                        !!}
                                    </div>
                                </div>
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
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
$(document).ready(function() {
    let currentIndex = 0;
    const mediaData = @json($allMedia ?? []);
    
    const thumbsSwiper = new Swiper('#thumbsSwiper', {
        slidesPerView: 5,
        spaceBetween: 10,

        loop: true,
        loopedSlides: mediaData.length,

        freeMode: false,
        slidesPerGroup: 1,
        slideToClickedSlide: true,

        centerInsufficientSlides: true,
    });

    function updateMainViewer(index) {
        const $mainViewer = $('#mainViewer');
        const media = mediaData[index];

        $mainViewer.find('iframe, .video-thumbnail, > img').remove();
        $('#imageFullscreenBtn').hide();

        if (media.type === 'image') {
            const $img = $(`<img src="${media.url}" class="main-image">`);
            $mainViewer.prepend($img);
            $('#imageFullscreenBtn').show();
        } else {
            $mainViewer.prepend(`
                <div class="video-thumbnail" data-embed="${media.embed}">
                    <img src="${media.thumb}">
                    <div class="play-button"></div>
                </div>
            `);
        }

        currentIndex = index;
        
        $('.media-thumbnails .swiper-slide').removeClass('active');
        $(`.media-thumbnails .swiper-slide[data-index="${index}"]`).addClass('active');
        
        thumbsSwiper.slideToLoop(index);
    }

    $('#imageFullscreenBtn').on('click', function () {
        const viewer = document.getElementById('mainViewer');

        if (!document.fullscreenElement) {
            viewer.requestFullscreen();
            $(this).text('✕');
        } else {
            document.exitFullscreen();
            $(this).text('⛶');
        }
    });

    $(document).on('click', '.media-thumbnails .swiper-slide', function() {
        const index = $(this).data('index');
        updateMainViewer(index);
    });

    $(document).on('click', '.video-thumbnail', function() {
        const embedUrl = $(this).data('embed');
        const $container = $(this).parent();
        
        $(this).remove();
        
        const $iframe = $(`
            <iframe 
                src="${embedUrl}?autoplay=1&rel=0" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen
                style="width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
            </iframe>
        `);
        
        $container.append($iframe);
    });

    $('#mainPrev').click(function() {
        const newIndex = currentIndex > 0 ? currentIndex - 1 : mediaData.length - 1;
        updateMainViewer(newIndex);
    });

    $('#mainNext').click(function() {
        const newIndex = currentIndex < mediaData.length - 1 ? currentIndex + 1 : 0;
        updateMainViewer(newIndex);
    });

    $('#thumbPrev').click(function() {
        const newIndex = currentIndex > 0 ? currentIndex - 1 : mediaData.length - 1;
        updateMainViewer(newIndex);
        
        // Update active state thumbnails
        $('.media-thumbnails .swiper-slide').removeClass('active');
        $(`.media-thumbnails .swiper-slide[data-index="${newIndex}"]`).addClass('active');
    });

    $('#thumbNext').click(function() {
        const newIndex = currentIndex < mediaData.length - 1 ? currentIndex + 1 : 0;
        updateMainViewer(newIndex);
        
        // Update active state thumbnails
        $('.media-thumbnails .swiper-slide').removeClass('active');
        $(`.media-thumbnails .swiper-slide[data-index="${newIndex}"]`).addClass('active');
    });

    $('#fullscreenBtn').click(function() {
        const element = document.getElementById('mainViewer');
        if (element.requestFullscreen) {
            element.requestFullscreen();
        } else if (element.webkitRequestFullscreen) {
            element.webkitRequestFullscreen();
        } else if (element.msRequestFullscreen) {
            element.msRequestFullscreen();
        }
    });

    $(document).keydown(function(e) {
        if (e.keyCode === 37) {
            $('#mainPrev').click();
        } else if (e.keyCode === 39) {
            $('#mainNext').click();
        }
    });
});
</script>
@endpush