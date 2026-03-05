@extends('layouts.user')
@section('title', $product->name)
@section('meta_description', Str::limit(strip_tags($product->summary), 155))

@php
    $metaKeywords = $product->category->name;
    $firstImage = $product->images->first();
    $ogImage = $firstImage ? asset('storage/' . $firstImage->image) : 'https://holomoc.com/img/holomoc-og.png';
@endphp

@section('meta_keywords', $metaKeywords)
@section('og_image', $ogImage)

@push('style')
<link rel="stylesheet" href="{{ asset('css/img-gallery.css') }}">
@endpush

@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('products', [
                        'section' => $product->category->section->slug,
                        'category' => $product->category->slug
                    ]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">{{ $category->section->slug }}</li>
                        <li class="breadcrumb-item">{{ $category->slug }}</li>
                        <li class="breadcrumb-item">{{ $product->name }}</li>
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
                            <div class="game-media-gallery mb-4">
                                <div class="media-main-viewer" id="mainViewer">
                                    @php
                                        $allMedia = [];

                                        foreach ($product->images as $image) {
                                            $allMedia[] = [
                                                'type' => 'image',
                                                'url' => asset('storage/' . $image->image)
                                            ];
                                        }
                                    @endphp

                                    @if (count($allMedia) > 0)
                                        <img src="{{ $allMedia[0]['url'] }}" alt="{{ $product->name }}">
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
                                                data-type="{{ $media['type'] }}">
                                                <img src="{{ $media['url'] }}" alt="{{ $product->name }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>

                            <div class="card-text">
                                <h1 class="card-title mb-4">{{ $product->name }}</h1>
                                <p class="mb-4">{{ $product->summary }}</p>
                                <div class="mb-4">
                                    <a href="{{ route('inquiry', ['product' => $product->slug]) }}"
                                        class="btn btn-primary rounded-pill px-4">
                                        Free Quote
                                    </a>
                                </div>
                                <h4 class="mb-3">Description:</h4>
                                <div class="tinymce-content">
                                    {!! request()->isSecure()
                                        ? preg_replace('/(src|href)=["\']?(http:\/\/|\/\/)/i', '$1="https://', $product->description)
                                        : $product->description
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
</script>
<script src="{{ asset('js/img-gallery.js') }}"></script>
@endpush