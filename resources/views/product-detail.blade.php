@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('product', [
                        'section' => $product->category->section->slug,
                        'category' => $product->category->slug
                    ]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a> {{ $product->category->section->name }} / {{ $product->category->name }}
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Index</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('product', [
                                'section' => $product->category->section->slug,
                                'category' => $product->category->slug
                            ]) }}">
                                Product
                            </a>
                        </li>
                        <li class="breadcrumb-item">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section id="content-types">
        <div class="row">
            <div class="col-12">
                <div class="card">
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
                                        @foreach ($product->images as $image)
                                            <img src="{{ asset('storage/' . $image->image) }}"
                                                alt="{{ $product->name }}">
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h4 class="card-title mb-4">{{ $product->name }}</h4>
                                    <a href="{{ route('quote', [
                                        'product' => $product->slug
                                    ]) }}" class="btn btn-primary rounded-pill px-4">
                                        Free Quote
                                    </a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="card-text">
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