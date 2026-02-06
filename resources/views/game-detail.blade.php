@extends('layouts.user')
@section('title', $game->name)

@push('style')
<link rel="stylesheet" href="{{ asset('css/img-vid-gallery.css') }}">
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
                        <li class="breadcrumb-item">{{ $game->name }}</li>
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

                                        @if(count($allMedia) > 1)
                                        <div class="media-thumbnails-wrapper">
                                            <button class="thumb-nav-arrow prev" id="thumbPrev">‹</button>
                                            <button class="thumb-nav-arrow next" id="thumbNext">›</button>
                                            
                                            <div class="media-thumbnails" id="mediaThumbnails">
                                                @foreach ($allMedia as $index => $media)
                                                    <div class="media-thumbnail-item {{ $media['type'] }} {{ $index === 0 ? 'active' : '' }}" 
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
                                        @endif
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
                                          <a href="{{ route('game-rent', ['game' => $game->slug]) }}" 
                                            class="btn btn-warning rounded-pill px-4">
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
<script>
  window.productMediaData = @json($allMedia ?? []);
</script>
<script src="{{ asset('js/img-vid-gallery.js') }}"></script>  
@endpush