@extends('layouts.app')
@section('title', 'Index')
@push('styles')
<style>
    .product-slider .slick-track {
        display: flex !important;
        margin-bottom: 2rem;
    }
    
    .product-slider .slick-slide {
        height: inherit !important;
        display: flex !important;
    }
    
    .product-slider .slick-slide > div {
        width: 100%;
        height: 100%;
        display: flex !important;
    }
    
    .product-slider .px-2 {
        height: 100%;
        display: flex !important;
    }
    
    .product-slider .card {
        width: 100%;
    }
    
    .product-slider .slick-dots {
        bottom: -50px;
        margin-bottom: 50px;
    }
    
    .product-slider {
        margin-bottom: 50px;
    }
    
    .card-title {
        font-size: 1rem;
        line-height: 1.3;
        min-height: 2.6em;
        max-height: 2.6em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        margin-bottom: 0.5rem;
    }
    
    .card-text {
        font-size: 0.875rem;
        line-height: 1.4;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    
    .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
</style>
@endpush
@section('hero')
<div class="page-heading mb-0">
	<div 
		class="text-center mb-5 d-flex align-items-center"
		style="
			min-height: 100vh;
			background-image: linear-gradient(
				rgba(0,0,0,0.45),
				rgba(0,0,0,0.45)
			), url('{{ asset('bg.png') }}');
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			color: #fff;
		"
	>
	<div class="container">
		<div class="fs-1 fw-bold mb-4">
			We listen, We design, We build
		</div>

		<div class="mb-5 col-md-6 mx-auto">
			Aesthetics and functionality in interior design, integrated with technology to solve problems in intuitive and futuristic spaces, Holomoc present with happiness.
		</div>

		<div>
			<a href="" class="btn btn-primary">
				View Works
			</a>
		</div>
	</div>
</div>
<div class="col-12 col-md-8 fs-3 fw-bold mb-3 mx-auto text-center">
	<div>Product</div>
</div>
@endsection
@section('content')
<div class="page-heading">
    <section>
        <div class="px-5">
            <div class="product-slider">
                @foreach ($products as $product)
                <div class="px-2">
                    <div class="card h-100">
                        <div class="card-content d-flex flex-column h-100">
                            <div class="image-1x1">
                                <img src="{{ asset('storage/' . $product->images->first()->image) }}" alt="{{ $product->name }}" class="img card-img-top">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="card-title">{{ $product->name }}</div>
                                <p class="card-text flex-grow-1">{{ $product->product_summary }}</p>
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
        </div>
    </section>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function () {
        $('.product-slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: true,
            dots: true,
            adaptiveHeight: false,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        adaptiveHeight: false
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        adaptiveHeight: false
                    }
                }
            ]
        });
    });
</script>
@endpush