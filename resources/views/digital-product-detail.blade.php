@extends('layouts.user')
@section('title', $digitalProduct->name)
@section('meta_description', Str::limit(strip_tags($digitalProduct->summary), 155))

@php
    $firstImage = $digitalProduct->images->first();
    $ogImage = $firstImage ? asset('storage/' . $firstImage->image) : 'https://holomoc.com/img/holomoc-og.png';
@endphp

@section('og_image', $ogImage)

@push('style')
<link rel="stylesheet" href="{{ asset('css/img-gallery.css') }}">
<style>
    .thumb-3d-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        color: #e2e8f0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        gap: 4px;
        flex-direction: column;
    }
    .thumb-3d-placeholder svg {
        width: 20px;
        height: 20px;
        opacity: 0.85;
    }
    .embed-3d-wrapper {
        width: 100%;
        height: 100%;
        position: relative;
    }
    .embed-3d-wrapper iframe {
        width: 100% !important;
        height: 100% !important;
        border: none;
        position: absolute;
        top: 0;
        left: 0;
    }
    .sketchfab-embed-wrapper {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
    }
</style>
@endpush

@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('digital-products') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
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

                                        if ($digitalProduct->embed_url) {
                                            $allMedia[] = [
                                                'type' => '3d',
                                                'embed' => $digitalProduct->embed_url,
                                            ];
                                        }

                                        foreach ($digitalProduct->images as $image) {
                                            $allMedia[] = [
                                                'type' => 'image',
                                                'url' => asset('storage/' . $image->image)
                                            ];
                                        }
                                    @endphp

                                    @if (count($allMedia) > 0)
                                        @if ($allMedia[0]['type'] === '3d')
                                            <div class="embed-3d-wrapper" id="mainEmbed3d">
                                                {!! $allMedia[0]['embed'] !!}
                                            </div>
                                        @else
                                            <img src="{{ $allMedia[0]['url'] }}" alt="{{ $digitalProduct->name }}">
                                        @endif
                                    @endif

                                    <button class="image-fullscreen-btn" id="imageFullscreenBtn"
                                        style="{{ (count($allMedia) > 0 && $allMedia[0]['type'] === '3d') ? 'display:none;' : '' }}">
                                        ⛶
                                    </button>
                                </div>

                                @if(count($allMedia) > 1)
                                <div class="media-thumbnails-wrapper">
                                    <button class="thumb-nav-arrow prev" id="thumbPrev">‹</button>
                                    <button class="thumb-nav-arrow next" id="thumbNext">›</button>

                                    <div class="media-thumbnails" id="mediaThumbnails">
                                        @foreach ($allMedia as $index => $media)
                                            <div class="media-thumbnail-item {{ $media['type'] }} {{ $index === 0 ? 'active' : '' }}"
                                                data-index="{{ $index }}"
                                                data-type="{{ $media['type'] }}">
                                                @if ($media['type'] === '3d')
                                                    <div class="thumb-3d-placeholder">
                                                        <span class="fs-3">3D</span>
                                                    </div>
                                                @else
                                                    <img src="{{ $media['url'] }}" alt="{{ $digitalProduct->name }}">
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>

                            <div class="card-text">
                                <h1 class="card-title mb-4">{{ $digitalProduct->name }}</h1>
                                <p class="mb-4">{{ $digitalProduct->summary }}</p>
                                <h4 class="mb-4">Rp {{ number_format((int) $digitalProduct->price, 0, ',', '.') }}</h4>
                                <div class="mb-4">
                                    @auth
                                        @if ($hasPurchased)
                                            <a href="{{ $digitalProduct->download_url }}"
                                                class="btn btn-primary rounded-pill px-4" target="_blank">
                                                Download
                                            </a>
                                        @endif
                                        <a href="{{ route('digital-product-checkout', ['digital-product' => $digitalProduct->slug]) }}"
                                            class="btn btn-primary rounded-pill px-4">
                                            Order
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4">
                                            Order
                                        </a>
                                    @endauth
                                </div>
                                <div class="tinymce-content">
                                    {!! request()->isSecure()
                                        ? preg_replace('/(src|href)=["\']?(http:\/\/|\/\/)/i', '$1="https://', $digitalProduct->description)
                                        : $digitalProduct->description
                                    !!}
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
<script>
    window.productMediaData = @json($allMedia ?? []);

    window.media3dEmbeds = {
        @foreach($allMedia as $index => $media)
            @if($media['type'] === '3d')
                {{ $index }}: @json($media['embed']),
            @endif
        @endforeach
    };
</script>
<script src="{{ asset('js/img-gallery.js') }}"></script>

<script>
    (function () {
        const mainViewer = document.getElementById('mainViewer');
        const thumbnails = document.getElementById('mediaThumbnails');
        const mediaData  = window.productMediaData  || [];
        const embeds3d   = window.media3dEmbeds     || {};

        if (!mainViewer || !thumbnails) return;

        function renderMain(index) {
            const media = mediaData[index];
            if (!media) return;

            if (media.type === '3d') {
                mainViewer.innerHTML =
                    '<div class="embed-3d-wrapper">' + (embeds3d[index] || '') + '</div>' +
                    '<button class="image-fullscreen-btn" id="imageFullscreenBtn" style="display:none">⛶</button>';

            } else if (media.type === 'image') {
                mainViewer.innerHTML =
                    '<img src="' + media.url + '" alt="">' +
                    '<button class="image-fullscreen-btn" id="imageFullscreenBtn">⛶</button>';

                const btn = mainViewer.querySelector('.image-fullscreen-btn');
                const img = mainViewer.querySelector('img');
                if (btn && img) {
                    btn.addEventListener('click', function () {
                        if (!document.fullscreenElement) {
                            img.requestFullscreen && img.requestFullscreen();
                        } else {
                            document.exitFullscreen && document.exitFullscreen();
                        }
                    });
                }
            }
        }

        thumbnails.addEventListener('click', function (e) {
            const item = e.target.closest('.media-thumbnail-item');
            if (!item) return;

            e.stopImmediatePropagation();
            e.preventDefault();

            const index = parseInt(item.dataset.index, 10);

            thumbnails.querySelectorAll('.media-thumbnail-item')
                .forEach(t => t.classList.remove('active'));
            item.classList.add('active');

            renderMain(index);

        }, true);

    })();
</script>
@endpush