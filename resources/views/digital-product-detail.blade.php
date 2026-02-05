@extends('layouts.user')
@section('title', $digitalProduct->name)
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
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">history</li>
                        <li class="breadcrumb-item">digital-products</li>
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
                                    <div class="fotorama mb-4 mb-md-0"
                                        data-nav="thumbs"
                                        data-width="100%"
                                        data-ratio="1/1"
                                        data-fit="cover"
                                        data-allowfullscreen="true"
                                        data-transition="crossfade"
                                        data-loop="true"
                                        data-autoplay="true"
                                        >
                                        @foreach ($digitalProduct->images as $image)
                                            <img src="{{ asset('storage/' . $image->image) }}"
                                                alt="{{ $digitalProduct->name }}">
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    @if ($digitalProduct->embed_url)
                                        <div class="sketchfab-container mb-4">
                                            {!! $digitalProduct->embed_url !!}
                                        </div>
                                    @endif

                                    <h3 class="card-title mb-4">{{ $digitalProduct->name }}</h3>
                                    <p class="mb-4">{{ $digitalProduct->summary }}</p>
                                    <h4 class="mb-4">Rp {{ number_format((int) $digitalProduct->price, 0, ',', '.') }}</h4>
                                    @auth
                                        @if ($hasPurchased)
                                            <a href="{{ $digitalProduct->download_url }}"
                                              class="btn btn-primary rounded-pill px-4" target="_blank">
                                                Download
                                            </a>
                                        @else
                                            <a href="{{ route('digital-product-checkout', ['digital-product' => $digitalProduct->slug]) }}"
                                              class="btn btn-primary rounded-pill px-4">
                                                Get
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                          class="btn btn-primary rounded-pill px-4">
                                            Get
                                        </a>
                                    @endauth
                                </div>
                            </div>
                            <div class="row">
                                <div class="card-text">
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
        </div>
    </section>
</div>
@endsection