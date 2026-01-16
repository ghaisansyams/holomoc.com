@extends('layouts.app')
@section('title', 'Product')
@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    {{ $category->section->name }}
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Index</a></li>
                        <li class="breadcrumb-item">Product</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section id="content-types">
        <div class="row">
            @foreach ($products as $product)
                <div class="col-xl-4 col-md-6 col-sm-12 d-flex">
                    <div class="card">
                        <div class="card-content d-flex flex-column h-100">
                            
                            <div class="image-1x1">
                                <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                                    alt="{{ $product->name }}" class="img card-img-top">
                            </div>

                            <div class="card-body d-flex align-items-center">
                                <div class="card-title">
                                    {{ $product->name }}
                                </div>
                            </div>

                            <a href="{{ route('product-detail', [
                                'section' => $product->category->section->slug,
                                'category' => $product->category->slug,
                                'slug' => $product->slug,
                            ]) }}" class="stretched-link"></a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection