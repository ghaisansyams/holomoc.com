@extends('layouts.index')
@section('title', 'Home')
@section('content')
<div class="page-heading">
    <section class="col-md-10 mx-auto">
        <div class="text-muted fw-light small" style="margin-bottom: 70px;">{!! nl2br($setting->description) !!}</div>
        <div style="margin-bottom: 80px;">
            <img src="{{ Storage::url($setting->description_image) }}" class="w-100 img-fluid" alt="">
        </div>
        <div class="mb-5 fs-4">PRODUCT</div>
        <div class="row g-3" style="margin-bottom: 80px;">
            @foreach ($products as $product)
                <div class="col-12 col-md-6 d-flex">
                    <div class="card rounded-3 h-100 mb-0 w-100">
                        <div class="image-1x1 rounded-top-3" style="height:300px; overflow:hidden;">
                            @if($product->images->isNotEmpty())
                                <img src="{{ Storage::url($product->images->first()->image) }}" class="" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <img src="{{ asset('bg.png') }}" class="" style="width:100%; height:100%; object-fit:cover;">
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="fs-5 fw-bold text-success mb-2">{{ $product->name }}</div>
                            <div class="text-muted fw-light mb-4 small">{{ \Illuminate\Support\Str::limit($product->product_summary, 100, '...') }}</div>
                            <div class="text-end">
                                <a href="{{ route('product-detail', [
                                    'section' => $product->category->section->slug,
                                    'category' => $product->category->slug,
                                    'slug' => $product->slug,
                                ]) }}" class="text-muted fw-light small mt-auto">See More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mb-5 fs-4">SERVICES</div>
        <div class="row g-3" style="margin-bottom: 80px;">
            @foreach ($services as $service)
                <div class="col-12 col-md-3 d-flex">
                    <div class="card rounded-3 h-100 mb-0">
                        <div class="card-body">
                            <div class="fw-bold text-success mb-2">{{ $service->title }}</div>
                            <div class="text-muted fw-light small">{{ \Illuminate\Support\Str::limit($service->description, 100, '...') }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mb-5 fs-4 text-center">PARTNERSHIP</div>
        <div class="partnership-slider" style="margin-bottom: 80px;">
            @foreach ($partnerships as $partnership)
                <div>
                    <img src="{{ Storage::url($partnership->logo) }}">
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.partnership-slider').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            dots: false,
            infinite: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    });
</script>
@endpush