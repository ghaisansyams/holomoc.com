@extends('layouts.user')
@section('title', 'Product')
@section('content')
<div class="p-5">
    <div class="page-heading mb-0">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>{{ $category->name }}</h3>
                    <p class="text-subtitle text-muted"></p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">{{ $category->section->name }}</li>
                            <li class="breadcrumb-item"></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section>
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-xl-4 col-md-6 col-sm-12 d-flex">
                        <div class="card mb-0">
                            <div class="card-content d-flex flex-column h-100">
                                <div class="image-1x1">
                                    <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                                        alt="{{ $product->name }}" class="img card-img-top">
                                </div>

                                <div class="card-body d-flex">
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
</div>
@endsection